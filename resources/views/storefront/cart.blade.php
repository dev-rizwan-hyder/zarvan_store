<x-layout title="Cart">
    @php $itemCount = array_sum(array_map(fn ($i) => (int) $i['quantity'], $cart)); @endphp

    <div class="container">
        <div class="page-head">
            <h1>Cart</h1>
            @if(! empty($cart))
                <p class="num">{{ $itemCount }} {{ \Illuminate\Support\Str::plural('item', $itemCount) }}</p>
            @endif
        </div>

        @if(empty($cart))
            <div class="empty-state mb-5">
                <i class="bi bi-bag"></i>
                <h2>Your cart is empty</h2>
                <p>Items you add will appear here.</p>
                <a href="{{ route('shop') }}" class="btn btn-primary">Continue Shopping</a>
            </div>
        @else
            <div class="row g-4 g-lg-5 pb-5">
                <div class="col-lg-8">
                    <div class="cart-head">
                        <span>Product</span>
                        <span>Quantity</span>
                        <span class="text-end">Total</span>
                    </div>
                    <div class="cart-list">
                        @foreach($cart as $key => $item)
                            @php $unit = $item['sale_price'] ?? $item['price']; @endphp
                            <div class="cart-item">
                                <a href="{{ isset($item['slug']) ? route('product', $item['slug']) : '#' }}" tabindex="-1" aria-hidden="true">
                                    @include('storefront.partials.media', ['path' => $item['thumbnail'] ?? null, 'alt' => ''])
                                </a>
                                <div>
                                    @if(isset($item['slug']))
                                        <a href="{{ route('product', $item['slug']) }}" class="name">{{ $item['name'] }}</a>
                                    @else
                                        <span class="name">{{ $item['name'] }}</span>
                                    @endif
                                    @if(! empty($item['options']))
                                        <div class="opts">{{ collect($item['options'])->filter(fn ($v) => $v !== null && $v !== '')->map(fn ($v, $k) => $k.': '.(is_array($v) ? implode(', ', $v) : $v))->implode(' / ') }}</div>
                                    @endif
                                    <div class="unit">
                                        Rs. {{ number_format($unit, 0) }}
                                        @if(! empty($item['sale_price']))
                                            <span class="text-decoration-line-through ms-1">Rs. {{ number_format($item['price'], 0) }}</span>
                                        @endif
                                    </div>
                                    <form action="{{ route('cart.remove', $key) }}" method="POST" class="mt-2">
                                        @csrf
                                        <button class="btn-text danger" type="submit">Remove</button>
                                    </form>
                                </div>
                                <div class="qty-col">
                                    <form action="{{ route('cart.update', $key) }}" method="POST" class="qty-form" data-qty-form>
                                        @csrf
                                        <div class="qty-stepper sm" data-qty>
                                            <button type="button" data-step="-1" aria-label="Decrease quantity"><i class="bi bi-dash"></i></button>
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" inputmode="numeric" aria-label="Quantity for {{ $item['name'] }}">
                                            <button type="button" data-step="1" aria-label="Increase quantity"><i class="bi bi-plus"></i></button>
                                        </div>
                                        <button class="btn-text update-btn" type="submit">Update</button>
                                        <noscript><button class="btn-text" type="submit">Update</button></noscript>
                                    </form>
                                </div>
                                <div class="line-total">Rs. {{ number_format($unit * $item['quantity'], 0) }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="cart-actions">
                        <a href="{{ route('shop') }}" class="link-underline small"><i class="bi bi-arrow-left me-1"></i>Continue shopping</a>
                        <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Remove all items from your cart?')">
                            @csrf
                            <button class="btn-text danger" type="submit">Clear cart</button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="summary summary-sticky">
                        <h2>Order Summary</h2>
                        <div class="summary-row"><span>Subtotal</span><span class="val">Rs. {{ number_format($subtotal, 0) }}</span></div>
                        @if($discount > 0)
                            <div class="summary-row discount"><span>Discount</span><span class="val">−Rs. {{ number_format($discount, 0) }}</span></div>
                        @endif
                        <div class="summary-row"><span>Shipping</span><span class="val">{{ $shippingFee > 0 ? 'Rs. '.number_format($shippingFee, 0) : 'Free' }}</span></div>

                        @if(! $coupon)
                            <form action="{{ route('cart.coupon.apply') }}" method="POST" class="coupon-form">
                                @csrf
                                <label for="coupon" class="visually-hidden">Coupon code</label>
                                <input type="text" name="code" id="coupon" class="form-control form-control-sm" placeholder="Coupon code" value="{{ old('code') }}" autocomplete="off">
                                <button class="btn btn-outline-secondary btn-sm" type="submit">Apply</button>
                            </form>
                        @else
                            <div class="coupon-applied">
                                <span><i class="bi bi-tag me-1"></i><code>{{ $coupon->code }}</code> applied</span>
                                <form action="{{ route('cart.coupon.remove') }}" method="POST">
                                    @csrf
                                    <button class="btn-text danger" type="submit">Remove</button>
                                </form>
                            </div>
                        @endif

                        <div class="summary-row total"><span>Total</span><span class="val">Rs. {{ number_format($total, 0) }}</span></div>

                        <a href="{{ route('checkout') }}" class="btn btn-primary w-100 mt-3 py-3">@auth Checkout @else Sign in to Checkout @endauth</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-layout>
