<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $couponCode = session('coupon_code');
        $coupon = null;
        $discount = 0;

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon && $coupon->isValid()) {
                $subtotal = array_sum(array_map(fn ($item) => (float) $item['price'] * (int) $item['quantity'], $cart));
                if ($subtotal >= (float) $coupon->min_order) {
                    $discount = $coupon->calculateDiscount($subtotal);
                }
            } else {
                session()->forget(['coupon_code', 'coupon_discount']);
            }
        }

        $subtotal = array_sum(array_map(fn ($item) => (float) $item['price'] * (int) $item['quantity'], $cart));
        $shippingFee = (float) \App\Models\StoreSetting::getValue('shipping_fee', 0);
        $total = max(0, $subtotal - $discount) + $shippingFee;

        return view('storefront.cart', compact('cart', 'subtotal', 'discount', 'shippingFee', 'total', 'coupon'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'options' => 'nullable|array',
        ]);

        $product = \App\Models\Product::findOrFail($validated['product_id']);

        if ($product->stock < $validated['quantity']) {
            return back()->with('error', 'Not enough stock available.');
        }

        $cart = session('cart', []);

        $validated['options'] = array_filter($validated['options'] ?? [], fn ($v) => $v !== null && $v !== '') ?: null;

        // URL-safe key: the raw options JSON contains braces that break route() generation.
        $key = $validated['product_id'].'-'.($validated['options'] ? substr(md5(json_encode($validated['options'])), 0, 12) : 'base');

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $validated['quantity'];
        } else {
            $cart[$key] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => (float) $product->price,
                'sale_price' => $product->sale_price ? (float) $product->sale_price : null,
                'thumbnail' => $product->thumbnail,
                'quantity' => (int) $validated['quantity'],
                'options' => $validated['options'] ?? null,
            ];
        }

        session(['cart' => $cart]);

        return back()->with('success', $product->name.' added to cart.');
    }

    public function update(Request $request, string $key)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session('cart', []);

        if (! isset($cart[$key])) {
            return back()->with('error', 'Item not found in cart.');
        }

        $product = \App\Models\Product::find($cart[$key]['product_id']);
        if ($product && $product->stock < $validated['quantity']) {
            return back()->with('error', 'Not enough stock available.');
        }

        $cart[$key]['quantity'] = (int) $validated['quantity'];
        session(['cart' => $cart]);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(string $key)
    {
        $cart = session('cart', []);
        unset($cart[$key]);
        session(['cart' => $cart]);

        return back()->with('success', 'Item removed from cart.');
    }

    public function applyCoupon(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string',
        ]);

        $coupon = Coupon::where('code', strtoupper($validated['code']))->first();

        if (! $coupon || ! $coupon->isValid()) {
            return back()->with('error', 'Invalid or expired coupon code.');
        }

        $cart = session('cart', []);
        $subtotal = array_sum(array_map(fn ($item) => (float) $item['price'] * (int) $item['quantity'], $cart));

        if ($subtotal < (float) $coupon->min_order) {
            return back()->with('error', 'Minimum order of '.number_format($coupon->min_order, 2).' required for this coupon.');
        }

        session(['coupon_code' => $coupon->code]);

        return back()->with('success', 'Coupon applied successfully.');
    }

    public function removeCoupon()
    {
        session()->forget(['coupon_code']);
        return back()->with('success', 'Coupon removed.');
    }

    public function clear()
    {
        session()->forget(['cart', 'coupon_code']);
        return back()->with('success', 'Cart cleared.');
    }
}
