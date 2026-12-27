<x-admin title="Settings">
    <div class="admin-page-head">
        <div>
            <h1>Store settings</h1>
            <p>Shown across the storefront, checkout and invoices.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8">
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="panel">
                @csrf
                <div class="form-section">
                    <h2 class="form-section-title">General</h2>
                    <p class="form-section-desc">Store name appears in the header, footer and browser tab.</p>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label" for="store_name">Store name <span class="req">*</span></label>
                            <input type="text" name="store_name" id="store_name" class="form-control @error('store_name') is-invalid @enderror" value="{{ old('store_name', $settings['store_name'] ?? 'ZARVAN') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="currency_symbol">Currency symbol <span class="req">*</span></label>
                            <input type="text" name="currency_symbol" id="currency_symbol" class="form-control @error('currency_symbol') is-invalid @enderror" value="{{ old('currency_symbol', $settings['currency_symbol'] ?? '$') }}" required>
                        </div>
                    </div>
                </div>
                <div class="form-section">
                    <h2 class="form-section-title">Shipping</h2>
                    <p class="form-section-desc">A flat fee added to every order. Set to 0 for free shipping.</p>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label" for="shipping_fee">Flat shipping fee <span class="req">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rs.</span>
                                <input type="number" step="0.01" min="0" name="shipping_fee" id="shipping_fee" class="form-control num @error('shipping_fee') is-invalid @enderror" value="{{ old('shipping_fee', $settings['shipping_fee'] ?? 0) }}" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="free_shipping_over">Free shipping over</label>
                            <div class="input-group">
                                <span class="input-group-text">Rs.</span>
                                <input type="number" step="1" min="0" name="free_shipping_over" id="free_shipping_over" class="form-control num @error('free_shipping_over') is-invalid @enderror" value="{{ old('free_shipping_over', $settings['free_shipping_over'] ?? 5000) }}" placeholder="0 = disabled">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-section">
                    <h2 class="form-section-title">Contact</h2>
                    <p class="form-section-desc">Shown in the footer and on invoices.</p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="contact_email">Email</label>
                            <input type="email" name="contact_email" id="contact_email" class="form-control @error('contact_email') is-invalid @enderror" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="contact_phone">Phone</label>
                            <input type="text" name="contact_phone" id="contact_phone" class="form-control @error('contact_phone') is-invalid @enderror" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="address">Address</label>
                            <textarea name="address" id="address" class="form-control" rows="3">{{ old('address', $settings['address'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="form-section">
                    <h2 class="form-section-title">Homepage Hero &amp; Marquee</h2>
                    <p class="form-section-desc">Control the hero headline, CTA, background image, and ticker strip.</p>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label" for="hero_eyebrow">Season Tag</label>
                            <input type="text" name="hero_eyebrow" id="hero_eyebrow" class="form-control" value="{{ old('hero_eyebrow', $settings['hero_eyebrow'] ?? 'COLLECTION 2026') }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" for="hero_title">Hero Headline</label>
                            <input type="text" name="hero_title" id="hero_title" class="form-control" value="{{ old('hero_title', $settings['hero_title'] ?? 'Objects of Modern Form.') }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" for="hero_subtitle">Hero Subtitle</label>
                            <input type="text" name="hero_subtitle" id="hero_subtitle" class="form-control" value="{{ old('hero_subtitle', $settings['hero_subtitle'] ?? 'Architectural essentials across tech, apparel, and living.') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="hero_cta">CTA Label</label>
                            <input type="text" name="hero_cta" id="hero_cta" class="form-control" value="{{ old('hero_cta', $settings['hero_cta'] ?? 'Explore Collection') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="hero_image">Hero Background Image</label>
                            <input type="file" name="hero_image" id="hero_image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="marquee_text">Marquee Ticker Text</label>
                            <input type="text" name="marquee_text" id="marquee_text" class="form-control" value="{{ old('marquee_text', $settings['marquee_text'] ?? 'ZARVAN • MULTI-CATEGORY FLAGSHIP • EXPRESS SHIPPING • NEW ARRIVALS • USE CODE WELCOME10 •') }}">
                        </div>
                    </div>
                </div>
                <div class="form-section">
                    <h2 class="form-section-title">Promo Lookbook Banner</h2>
                    <p class="form-section-desc">Shown on the dark split spotlight section.</p>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label" for="promo_eyebrow">Promo Kicker</label>
                            <input type="text" name="promo_eyebrow" id="promo_eyebrow" class="form-control" value="{{ old('promo_eyebrow', $settings['promo_eyebrow'] ?? 'Private Invitation') }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" for="promo_title">Promo Headline</label>
                            <input type="text" name="promo_title" id="promo_title" class="form-control" value="{{ old('promo_title', $settings['promo_title'] ?? 'Ten percent off your first order.') }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" for="promo_subtitle">Promo Description</label>
                            <input type="text" name="promo_subtitle" id="promo_subtitle" class="form-control" value="{{ old('promo_subtitle', $settings['promo_subtitle'] ?? 'Experience the flagship collection across electronics, tailored apparel, and architectural homeware.') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="promo_code">Promo Code</label>
                            <input type="text" name="promo_code" id="promo_code" class="form-control" value="{{ old('promo_code', $settings['promo_code'] ?? 'WELCOME10') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="promo_image">Promo Banner Image</label>
                            <input type="file" name="promo_image" id="promo_image" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="form-actions">
                    <button class="btn btn-primary btn-sm" type="submit">Save settings</button>
                </div>
            </form>
        </div>
    </div>
</x-admin>
