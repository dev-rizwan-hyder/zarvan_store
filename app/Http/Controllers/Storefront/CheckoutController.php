<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect('/cart')->with('error', 'Your cart is empty.');
        }

        $subtotal = array_sum(array_map(fn ($item) => (float) $item['price'] * (int) $item['quantity'], $cart));
        $couponCode = session('coupon_code');
        $coupon = null;
        $discount = 0;

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon && $coupon->isValid() && $subtotal >= (float) $coupon->min_order) {
                $discount = $coupon->calculateDiscount($subtotal);
            }
        }

        $shippingFee = (float) StoreSetting::getValue('shipping_fee', 0);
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

        $subtotal = array_sum(array_map(fn ($item) => (float) $item['price'] * (int) $item['quantity'], $cart));
        $couponCode = session('coupon_code');
        $coupon = null;
        $discount = 0;

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon && $coupon->isValid() && $subtotal >= (float) $coupon->min_order) {
                $discount = $coupon->calculateDiscount($subtotal);
            }
        }

        $shippingFee = (float) StoreSetting::getValue('shipping_fee', 0);
        $total = max(0, $subtotal - $discount) + $shippingFee;

        $orderNumber = strtoupper('ORD-'.Str::random(10));

        DB::transaction(function () use ($validated, $cart, $subtotal, $coupon, $discount, $shippingFee, $total, $orderNumber) {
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
                'payment_status' => $validated['payment_method'] === 'cod' ? 'unpaid' : 'unpaid',
                'order_status' => 'pending',
            ]);

            foreach ($cart as $item) {
                $product = Product::where('id', $item['product_id'])->lockForUpdate()->first();

                if (! $product || $product->stock < $item['quantity']) {
                    throw new \Exception('Insufficient stock for '.$item['name']);
                }

                $product->decrement('stock', $item['quantity']);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $item['name'],
                    'unit_price' => $item['sale_price'] ?? $item['price'],
                    'quantity' => $item['quantity'],
                    'selected_options' => $item['options'],
                    'line_total' => (float) ($item['sale_price'] ?? $item['price']) * (int) $item['quantity'],
                ]);
            }

            if ($coupon) {
                $coupon->increment('used_count');
            }
        });

        session()->forget(['cart', 'coupon_code']);

        return redirect()->route('order.success', $orderNumber)->with('success', 'Order placed successfully!');
    }
}
