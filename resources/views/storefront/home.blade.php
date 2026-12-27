<x-layout>
    @php
        $heroImage = \App\Models\StoreSetting::getValue('hero_image');
        $promoImage = \App\Models\StoreSetting::getValue('promo_image');
        $promoCode = \App\Models\StoreSetting::getValue('promo_code', 'WELCOME10');
        $shippingFeeVal = (float) \App\Models\StoreSetting::getValue('shipping_fee', 250);
        $freeOverVal = (float) \App\Models\StoreSetting::getValue('free_shipping_over', 5000);
    @endphp

    {{-- 1. Techo Layered 3-Slide Hero --}}
    <section class="techo-hero-wrap" data-techo-hero aria-label="Featured collections">
        {{-- Slide 1: Text Left, Product Right --}}
        <div class="techo-slide-item is-active">
            <div class="techo-wm" aria-hidden="true">WISHING</div>
            <div class="container h-100">
                <div class="techo-slide-grid">
                    <div class="techo-fg">
                        <span class="techo-eyebrow">The new tech gift you are</span>
                        <h1 class="techo-title">Wishing For</h1>
                        <p class="techo-sub">is right here &middot; Explore flagship essentials in SAR.</p>
                        <a href="{{ route('shop') }}" class="techo-cta">Shop Now</a>
                    </div>
                    <div class="techo-prod">
                        <img src="{{ $heroImage ? \App\Support\Media::url($heroImage) : asset('images/store/hero-main.jpg') }}" alt="Tech Essentials" fetchpriority="high">
                    </div>
                </div>
            </div>
        </div>

        {{-- Slide 2: Text Center-Left, Angled Product Right --}}
        <div class="techo-slide-item">
            <div class="techo-wm" aria-hidden="true">DESIGN 2026</div>
            <div class="container h-100">
                <div class="techo-slide-grid">
                    <div class="techo-fg techo-fg--center">
                        <span class="techo-eyebrow">New Arrivals</span>
                        <h2 class="techo-title">New Design 2026.</h2>
                        <p class="techo-sub">Next-generation smartphones with precision optics and all-day battery.</p>
                        <a href="{{ route('category', 'electronics') }}" class="techo-cta">Shop Now</a>
                    </div>
                    <div class="techo-prod techo-prod--angled">
                        <img src="{{ asset('images/store/products/phone.jpg') }}" alt="Smartphone X">
                    </div>
                </div>
            </div>
        </div>

        {{-- Slide 3: Product Left, Text Right --}}
        <div class="techo-slide-item slide-left-prod">
            <div class="techo-wm" aria-hidden="true">FLAGSHIP</div>
            <div class="container h-100">
                <div class="techo-slide-grid techo-slide-grid--reverse">
                    <div class="techo-fg">
                        <span class="techo-eyebrow">Flagship Collection</span>
                        <h2 class="techo-title">New Design 2026.</h2>
                        <p class="techo-sub">Ultra-thin creator laptops and studio hardware with free delivery over SAR {{ number_format($freeOverVal, 0) }}.</p>
                        <a href="{{ route('category', 'electronics') }}" class="techo-cta">Shop Now</a>
                    </div>
                    <div class="techo-prod techo-prod--angled-left">
                        <img src="{{ asset('images/store/products/laptop.jpg') }}" alt="Pro Laptop">
                    </div>
                </div>
            </div>
        </div>

        <div class="techo-hero-dots" role="tablist" aria-label="Hero slides">
            <button type="button" class="techo-dot is-active" aria-label="Slide 1" aria-current="true"></button>
            <button type="button" class="techo-dot" aria-label="Slide 2"></button>
            <button type="button" class="techo-dot" aria-label="Slide 3"></button>
        </div>
    </section>

    {{-- 3-Column Promo Mini-Banner Strip Directly Below Hero --}}
    <section class="techo-promo-strip">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="#flash-deals" class="promo-mini-box">
                        <div>
                            <span class="kicker">Hot Promotion</span>
                            <h3>Flash Deals</h3>
                            <span class="link">Save up to 15%</span>
                        </div>
                        <img src="{{ asset('images/store/products/laptop.jpg') }}" alt="Hot Promotion" loading="lazy">
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('category', 'electronics') }}" class="promo-mini-box">
                        <div>
                            <span class="kicker">New Smartphone</span>
                            <h3>Smartphone X</h3>
                            <span class="link">Shop Flagship</span>
                        </div>
                        <img src="{{ asset('images/store/products/phone.jpg') }}" alt="New Smartphone" loading="lazy">
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('shop') }}" class="promo-mini-box">
                        <div>
                            <span class="kicker">Catch Big</span>
                            <h3>Code {{ $promoCode }}</h3>
                            <span class="link">10% Off First Order</span>
                        </div>
                        <img src="{{ asset('images/store/cat-electronics.jpg') }}" alt="Catch Big" loading="lazy">
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. 4-Column Trust / Policy Strip --}}
    <section class="techo-trust">
        <div class="container">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
                <div class="col">
                    <div class="techo-trust-card">
                        <i class="bi bi-truck"></i>
                        <div>
                            <strong>Free Shipping</strong>
                            <span>On orders over SAR {{ number_format($freeOverVal, 0) }}</span>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="techo-trust-card">
                        <i class="bi bi-cash-coin"></i>
                        <div>
                            <strong>Cash on Delivery</strong>
                            <span>Pay securely at your doorstep</span>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="techo-trust-card">
                        <i class="bi bi-arrow-repeat"></i>
                        <div>
                            <strong>Easy Returns</strong>
                            <span>Hassle-free 14-day policy</span>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="techo-trust-card">
                        <i class="bi bi-headset"></i>
                        <div>
                            <strong>24/7 Support</strong>
                            <span>Dedicated customer care</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Shop by Category Horizontal Strip --}}
    @if($categories->isNotEmpty())
        <section class="techo-section">
            <div class="container">
                <div class="techo-sec-head">
                    <h2>Shop by Category</h2>
                    <a href="{{ route('shop') }}" class="text-primary fw-semibold small">View All <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="cat-scroll-row">
                    @foreach($categories as $category)
                        @php $cnt = $category->products_count ?: $category->children->sum('products_count'); @endphp
                        <a href="{{ route('category', $category->slug) }}" class="cat-pill-card">
                            <div class="cat-pill-thumb">
                                @include('storefront.partials.media', ['path' => $category->image, 'alt' => $category->name, 'icon' => 'bi-grid'])
                            </div>
                            <strong>{{ $category->name }}</strong>
                            <span class="num">{{ $cnt }} {{ \Illuminate\Support\Str::plural('item', $cnt) }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 4. Deals of the Day / Flash Sale Row with Live Countdown Timer --}}
    @if($featured->isNotEmpty())
        <section class="techo-section-soft" id="flash-deals">
            <div class="container">
                <div class="techo-sec-head">
                    <div class="d-flex align-items-center flex-wrap gap-3">
                        <h2>Deals of the Day</h2>
                        <div class="countdown-box" data-countdown>
                            <span class="cd-label">Ends in</span>
                            <span class="cd-unit" data-cd-h>08</span>
                            <span>:</span>
                            <span class="cd-unit" data-cd-m>45</span>
                            <span>:</span>
                            <span class="cd-unit" data-cd-s>30</span>
                        </div>
                    </div>
                    <a href="{{ route('shop') }}" class="text-primary fw-semibold small">All Deals <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
                    @foreach($featured->take(4) as $product)
                        <div class="col">
                            @include('storefront.partials.product-card', ['product' => $product, 'showStockBar' => true])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 5. Tabbed Product Carousels (Featured / New Arrivals / Best Sellers) --}}
    <section class="techo-section" id="tabbed-products">
        <div class="container">
            <div class="techo-sec-head">
                <h2>Explore Collection</h2>
                <div class="techo-tabs" role="tablist">
                    <button type="button" class="techo-tab active" data-techo-tab="new" role="tab" aria-selected="true">New Arrivals</button>
                    <button type="button" class="techo-tab" data-techo-tab="featured" role="tab" aria-selected="false">Featured</button>
                    <button type="button" class="techo-tab" data-techo-tab="best" role="tab" aria-selected="false">Best Sellers</button>
                </div>
            </div>

            <div data-techo-pane="new">
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
                    @foreach($latest->take(8) as $product)
                        <div class="col">@include('storefront.partials.product-card', ['product' => $product])</div>
                    @endforeach
                </div>
            </div>
            <div data-techo-pane="featured" class="d-none">
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
                    @foreach($featured->take(8) as $product)
                        <div class="col">@include('storefront.partials.product-card', ['product' => $product])</div>
                    @endforeach
                </div>
            </div>
            <div data-techo-pane="best" class="d-none">
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
                    @foreach($bestSellers->take(8) as $product)
                        <div class="col">@include('storefront.partials.product-card', ['product' => $product])</div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Mid-Page 3 Promo Banners --}}
    <section class="techo-section pt-0">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="{{ route('category', 'electronics') }}" class="promo-trio-card">
                        <img src="{{ asset('images/store/cat-electronics.jpg') }}" alt="Audio &amp; Tech" loading="lazy">
                        <div class="copy">
                            <span class="small text-uppercase fw-bold" style="color:#93C5FD">Audio &amp; Tech</span>
                            <h3>Flagship Devices</h3>
                            <span class="small text-decoration-underline">Shop Now</span>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('category', 'fashion') }}" class="promo-trio-card">
                        <img src="{{ asset('images/store/cat-fashion.jpg') }}" alt="Apparel" loading="lazy">
                        <div class="copy">
                            <span class="small text-uppercase fw-bold" style="color:#93C5FD">Apparel</span>
                            <h3>Everyday Essentials</h3>
                            <span class="small text-decoration-underline">Shop Now</span>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('category', 'groceries') }}" class="promo-trio-card">
                        <img src="{{ asset('images/store/cat-groceries.jpg') }}" alt="Pantry &amp; Fresh" loading="lazy">
                        <div class="copy">
                            <span class="small text-uppercase fw-bold" style="color:#93C5FD">Pantry</span>
                            <h3>Daily Groceries</h3>
                            <span class="small text-decoration-underline">Shop Now</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. Category-Specific Showcase Row --}}
    @if($showcaseCat && $showcaseProducts->isNotEmpty())
        <section class="techo-section-soft">
            <div class="container">
                <div class="techo-sec-head">
                    <h2>{{ $showcaseCat->name }} Showcase</h2>
                    <a href="{{ route('category', $showcaseCat->slug) }}" class="text-primary fw-semibold small">Shop {{ $showcaseCat->name }} <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="row g-3">
                    <div class="col-lg-3">
                        <a href="{{ route('category', $showcaseCat->slug) }}" class="cat-showcase-banner">
                            <img src="{{ $showcaseCat->image ? \App\Support\Media::url($showcaseCat->image) : asset('images/store/cat-electronics.jpg') }}" alt="{{ $showcaseCat->name }}" loading="lazy">
                            <div class="copy">
                                <span class="small text-uppercase fw-bold" style="color:#93C5FD">Department</span>
                                <h3>{{ $showcaseCat->name }}</h3>
                                <span class="btn btn-primary btn-sm">Explore Range</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-9">
                        <div class="row row-cols-2 row-cols-md-4 g-3 h-100">
                            @foreach($showcaseProducts as $product)
                                <div class="col">@include('storefront.partials.product-card', ['product' => $product])</div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 8. Brand Logo Strip --}}
    <section class="brand-strip" aria-label="Featured brands">
        <div class="container">
            <div class="brand-strip-grid">
                <div class="brand-chip">ZARVAN</div>
                <div class="brand-chip">NORDIC</div>
                <div class="brand-chip">ATELIER</div>
                <div class="brand-chip">KINETIC</div>
                <div class="brand-chip">STUDIO</div>
                <div class="brand-chip">ESSENTIAL</div>
            </div>
        </div>
    </section>
</x-layout>
