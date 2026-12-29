<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    private function cartSubtotal(array $cart): float
    {
        return array_sum(array_map(
            fn ($item) => (float) ($item['sale_price'] ?? $item['price']) * (int) $item['quantity'],
            $cart
        ));
    }

    private function productQtyInCart(array $cart, int $productId, ?string $excludeKey = null): int
    {
        $qty = 0;
        foreach ($cart as $k => $item) {
            if ($k !== $excludeKey && (int) ($item['product_id'] ?? 0) === $productId) {
                $qty += (int) ($item['quantity'] ?? 0);
            }
        }
        return $qty;
    }

    public function index()
    {
        $cart = session('cart', []);
        $subtotal = $this->cartSubtotal($cart);
        $couponCode = session('coupon_code');
        $coupon = null;
        $discount = 0;

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon && $coupon->isValid()) {
                if ($subtotal >= (float) $coupon->min_order) {
                    $discount = $coupon->calculateDiscount($subtotal);
                }
            } else {
                session()->forget(['coupon_code', 'coupon_discount']);
            }
        }

        $baseShipping = (float) \App\Models\StoreSetting::getValue('shipping_fee', 0);
        $freeOver = (float) \App\Models\StoreSetting::getValue('free_shipping_over', 500);
        $shippingFee = ($baseShipping > 0 && $freeOver > 0 && $subtotal >= $freeOver) ? 0.0 : $baseShipping;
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

        $product = \App\Models\Product::active()->findOrFail($validated['product_id']);
        $cart = session('cart', []);

        $rawOptions = $validated['options'] ?? [];
        if (is_array($product->attributes) && count($product->attributes) > 0) {
            foreach ($product->attributes as $attrName => $allowedValues) {
                $allowed = is_array($allowedValues) ? $allowedValues : [$allowedValues];
                $picked = $rawOptions[$attrName] ?? null;
                if ($picked === null || $picked === '' || ! in_array($picked, $allowed, true)) {
                    return back()->with('error', 'Please select a valid '.$attrName.'.');
                }
            }
        }

        $inCartQty = $this->productQtyInCart($cart, $product->id);
        if ($product->stock < ($inCartQty + $validated['quantity'])) {
            return back()->with('error', 'Only '.$product->stock.' unit(s) available in stock.');
        }

        $cleanOptions = array_filter($validated['options'] ?? [], fn ($v) => $v !== null && $v !== '');
        ksort($cleanOptions, SORT_NATURAL | SORT_FLAG_CASE);
        $validated['options'] = $cleanOptions ?: null;

        $resolved = $product->resolvePrice($cleanOptions);

        // URL-safe key: the raw options JSON contains braces that break route() generation.
        $key = $validated['product_id'].'-'.($validated['options'] ? substr(md5(json_encode($validated['options'])), 0, 12) : 'base');

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $validated['quantity'];
            $cart[$key]['price'] = $resolved['price'];
            $cart[$key]['sale_price'] = $resolved['sale_price'];
        } else {
            $cart[$key] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => $resolved['price'],
                'sale_price' => $resolved['sale_price'],
                'thumbnail' => $product->thumbnail,
                'quantity' => (int) $validated['quantity'],
                'options' => $validated['options'] ?? null,
            ];
        }

        session(['cart' => $cart]);

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout');
        }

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
        $otherQty = $product ? $this->productQtyInCart($cart, $product->id, $key) : 0;
        if (! $product || ! $product->is_active || $product->stock < ($otherQty + $validated['quantity'])) {
            return back()->with('error', 'Only '.($product ? $product->stock : 0).' unit(s) available in stock.');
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
        $subtotal = $this->cartSubtotal($cart);

        if ($subtotal < (float) $coupon->min_order) {
            return back()->with('error', 'Minimum order of SAR '.number_format($coupon->min_order, 0).' required for this coupon.');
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
