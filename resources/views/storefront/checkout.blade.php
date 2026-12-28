<x-layout title="Checkout">
    <div class="container">
        <div class="page-head">
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('cart') }}">Cart</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                </ol>
            </nav>
            <h1>Checkout</h1>
        </div>

        <div class="row g-4 g-lg-5 pb-5">
            <div class="col-lg-7">
                @if($errors->any())
                    <div class="alert alert-danger mb-4" role="alert">
                        Please check the highlighted fields.
                    </div>
                @endif

                <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm" novalidate>
                    @csrf

                    <section class="checkout-section">
                        <h2><span class="step-num">1</span> Contact</h2>
                        @guest
                            <p class="small text-muted mb-3">Have an account? <a href="{{ route('login') }}" class="link-underline">Sign in</a></p>
                        @endguest
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="customer_email">Email <span class="req">*</span></label>
                                <input type="email" name="customer_email" id="customer_email" class="form-control @error('customer_email') is-invalid @enderror" value="{{ old('customer_email', $customerEmail) }}" autocomplete="email" required>
                                @error('customer_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="customer_phone">Phone <span class="req">*</span></label>
                                <input type="tel" name="customer_phone" id="customer_phone" class="form-control @error('customer_phone') is-invalid @enderror" value="{{ old('customer_phone', $customerPhone) }}" autocomplete="tel" required>
                                @error('customer_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </section>

                    <section class="checkout-section">
                        <h2><span class="step-num">2</span> Shipping address</h2>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label" for="customer_name">Full name <span class="req">*</span></label>
                                <input type="text" name="customer_name" id="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name', $customerName) }}" autocomplete="name" required>
                                @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="shipping_address">Address <span class="req">*</span></label>
                                <textarea name="shipping_address" id="shipping_address" class="form-control @error('shipping_address') is-invalid @enderror" rows="3" autocomplete="street-address" placeholder="Street, apartment, city, postal code" required>{{ old('shipping_address', $shippingAddress) }}</textarea>
                                @error('shipping_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </section>

                    <section class="checkout-section">
                        <h2><span class="step-num">3</span> Payment</h2>
                        @php $pm = old('payment_method', 'cod'); @endphp
                        <label class="pay-option" for="pm_cod">
                            <input class="form-check-input" type="radio" name="payment_method" id="pm_cod" value="cod" @checked($pm === 'cod')>
                            <span><strong>Cash on delivery</strong><span>Pay in cash when your order arrives.</span></span>
                        </label>
                        <label class="pay-option" for="pm_bank">
                            <input class="form-check-input" type="radio" name="payment_method" id="pm_bank" value="bank_transfer" @checked($pm === 'bank_transfer')>
                            <span><strong>Bank transfer (Alrajhi Bank)</strong><span>Transfer directly to our Alrajhi Bank account or scan the QR code.</span></span>
                        </label>

                        <div id="bankDetailsBox" class="mt-3 p-3 rounded border bg-light {{ $pm === 'bank_transfer' ? '' : 'd-none' }}">
                            <div class="row g-3 align-items-center">
                                <div class="col-sm-7">
                                    <div class="small text-uppercase fw-bold text-primary mb-2">Alrajhi Bank Transfer Details</div>
                                    <dl class="mb-0 small">
                                        <div class="mb-1"><dt class="d-inline text-muted">Bank Name:</dt> <dd class="d-inline fw-semibold">Alrajhi Bank</dd></div>
                                        <div class="mb-1"><dt class="d-inline text-muted">Account Holder:</dt> <dd class="d-inline fw-semibold">Faisal khan Sarwar Khan</dd></div>
                                        <div class="mb-1"><dt class="d-inline text-muted">Account Number:</dt> <dd class="d-inline font-monospace fw-semibold">077010010006088062098</dd></div>
                                        <div><dt class="d-inline text-muted">IBAN:</dt> <dd class="d-inline font-monospace fw-semibold">SA48 8000 0856 6080 1806 2098</dd></div>
                                    </dl>
                                </div>
                                <div class="col-sm-5 text-center">
                                    <img src="{{ asset('images/store/alrajhi-qr.png') }}" alt="Alrajhi Bank QR Code — Faisal Khan Sarwar Khan" class="img-fluid rounded border bg-white p-1" style="max-width: 150px;">
                                    <div class="small text-muted mt-1">Scan to pay</div>
                                </div>
                            </div>
                        </div>

                        @error('payment_method')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                    </section>

                    <div class="d-flex flex-column-reverse flex-sm-row justify-content-between align-items-sm-center gap-3">
                        <a href="{{ route('cart') }}" class="link-underline small"><i class="bi bi-arrow-left me-1"></i>Return to cart</a>
                        <button class="btn btn-primary btn-lg px-5" type="submit">Place Order</button>
                    </div>
                </form>
            </div>

            <div class="col-lg-5">
                <div class="summary summary-sticky">
                    <h2>Order Summary</h2>
                    <ul class="summary-items">
                        @foreach($cart as $item)
                            @php $unit = $item['sale_price'] ?? $item['price']; @endphp
                            <li>
                                @include('storefront.partials.media', [
                                    'path' => $item['thumbnail'] ?? null,
                                    'alt' => '',
                                    'overlay' => '<span class="qty-badge">'.(int) $item['quantity'].'</span>',
                                ])
                                <div>
                                    <div class="n">{{ $item['name'] }}</div>
                                    @if(! empty($item['options']))
                                        <div class="o">{{ collect($item['options'])->filter(fn ($v) => $v !== null && $v !== '')->map(fn ($v) => is_array($v) ? implode(', ', $v) : $v)->implode(' / ') }}</div>
                                    @endif
                                </div>
                                <div class="p">SAR {{ number_format($unit * $item['quantity'], 0) }}</div>
                            </li>
                        @endforeach
                    </ul>

                    <div class="summary-row"><span>Subtotal</span><span class="val">SAR {{ number_format($subtotal, 0) }}</span></div>
                    @if($discount > 0)
                        <div class="summary-row discount">
                            <span>Discount @if($coupon)<code class="ms-1 small text-muted">{{ $coupon->code }}</code>@endif</span>
                            <span class="val">−SAR {{ number_format($discount, 0) }}</span>
                        </div>
                    @endif
                    <div class="summary-row"><span>Shipping</span><span class="val">{{ $shippingFee > 0 ? 'SAR '.number_format($shippingFee, 0) : 'Free' }}</span></div>

                    @if(! $coupon)
                        <form action="{{ route('cart.coupon.apply') }}" method="POST" class="coupon-form">
                            @csrf
                            <label for="coupon" class="visually-hidden">Coupon code</label>
                            <input type="text" name="code" id="coupon" class="form-control form-control-sm" placeholder="Coupon code" autocomplete="off">
                            <button class="btn btn-outline-secondary btn-sm" type="submit">Apply</button>
                        </form>
                        @error('code')<div class="text-danger small mb-3" style="margin-top:-10px">{{ $message }}</div>@enderror
                    @endif

                    <div class="summary-row total"><span>Total</span><span class="val">SAR {{ number_format($total, 0) }}</span></div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
