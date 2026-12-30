<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Mail\NewOrderAdminMail;
use App\Mail\OrderConfirmationMail;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    private function cartSubtotal(array $cart): float
    {
        return array_sum(array_map(
            fn ($item) => (float) ($item['sale_price'] ?? $item['price']) * (int) $item['quantity'],
            $cart
        ));
    }

    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect('/cart')->with('error', 'Your cart is empty.');
        }

        $subtotal = $this->cartSubtotal($cart);
        $couponCode = session('coupon_code');
        $coupon = null;
        $discount = 0;

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon && $coupon->isValid() && $subtotal >= (float) $coupon->min_order) {
                $discount = $coupon->calculateDiscount($subtotal);
            }
        }

        $baseShipping = (float) StoreSetting::getValue('shipping_fee', 0);
        $freeOver = (float) StoreSetting::getValue('free_shipping_over', 500);
        $shippingFee = ($baseShipping > 0 && $freeOver > 0 && $subtotal >= $freeOver) ? 0.0 : $baseShipping;
        $total = max(0, $subtotal - $discount) + $shippingFee;

        $user = auth()->user();
        $customerName = $user ? $user->name : old('customer_name');
        $customerEmail = $user ? $user->email : old('customer_email');
        $customerPhone = $user ? $user->phone : old('customer_phone');
        $shippingAddress = $user ? $user->address : old('shipping_address');

        return view('storefront.checkout', compact(
            'cart', 'subtotal', 'discount', 'shippingFee', 'total',
            'coupon', 'customerName', 'customerEmail', 'customerPhone', 'shippingAddress'
        ));
    }

    public function store(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect('/cart')->with('error', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'payment_method' => 'required|in:cod,bank_transfer',
        ]);

        $subtotal = $this->cartSubtotal($cart);
        $couponCode = session('coupon_code');
        $coupon = null;
        $discount = 0;

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon && $coupon->isValid() && $subtotal >= (float) $coupon->min_order) {
                $discount = $coupon->calculateDiscount($subtotal);
            }
        }

        $baseShipping = (float) StoreSetting::getValue('shipping_fee', 0);
        $freeOver = (float) StoreSetting::getValue('free_shipping_over', 500);
        $shippingFee = ($baseShipping > 0 && $freeOver > 0 && $subtotal >= $freeOver) ? 0.0 : $baseShipping;
        $total = max(0, $subtotal - $discount) + $shippingFee;

        $orderNumber = strtoupper('ORD-'.Str::random(10));
        $placedOrder = null;

        try {
            DB::transaction(function () use ($validated, $cart, $subtotal, $coupon, $discount, $shippingFee, $total, $orderNumber, &$placedOrder) {
                $order = Order::create([
                    'order_number' => $orderNumber,
                    'user_id' => auth()->id(),
                    'customer_name' => $validated['customer_name'],
                    'customer_email' => $validated['customer_email'],
                    'customer_phone' => $validated['customer_phone'],
                    'shipping_address' => $validated['shipping_address'],
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'shipping_fee' => $shippingFee,
                    'total' => $total,
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => 'unpaid',
                    'order_status' => 'pending',
                ]);

                foreach ($cart as $item) {
                    $product = Product::where('id', $item['product_id'])->lockForUpdate()->first();

                    if (! $product || ! $product->is_active || $product->stock < $item['quantity']) {
                        throw new \RuntimeException('Insufficient stock for '.$item['name'].'.');
                    }

                    $product->decrement('stock', $item['quantity']);

                    $resolved = $product->resolvePrice($item['options'] ?? []);
                    $unitPrice = $resolved['effective_price'];

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $item['name'],
                        'unit_price' => $unitPrice,
                        'quantity' => $item['quantity'],
                        'selected_options' => $item['options'],
                        'line_total' => $unitPrice * (int) $item['quantity'],
                    ]);
                }

                if ($coupon) {
                    $coupon->increment('used_count');
                }

                $placedOrder = $order;
            });
        } catch (\RuntimeException $e) {
            return redirect('/cart')->with('error', $e->getMessage());
        }

        if ($placedOrder) {
            $placedOrder->load('items');

            try {
                Mail::to($placedOrder->customer_email)->send(new OrderConfirmationMail($placedOrder));
            } catch (\Throwable $e) {
                Log::error('Customer order confirmation email failed', [
                    'order' => $placedOrder->order_number,
                    'email' => $placedOrder->customer_email,
                    'error' => $e->getMessage(),
                ]);
            }

            $adminEmail = config('mail.admin_address')
                ?: StoreSetting::getValue('contact_email')
                ?: config('mail.from.address');

            if ($adminEmail && filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
                try {
                    Mail::to($adminEmail)->send(new NewOrderAdminMail($placedOrder));
                } catch (\Throwable $e) {
                    Log::error('Admin order notification email failed', [
                        'order' => $placedOrder->order_number,
                        'email' => $adminEmail,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }

        session()->forget(['cart', 'coupon_code']);

        return redirect()->route('order.success', $orderNumber)->with('success', 'Order placed successfully!');
    }
}
