<x-layout>
    @php
        $heroImage = \App\Models\StoreSetting::getValue('hero_image');
        $promoImage = \App\Models\StoreSetting::getValue('promo_image');
        $promoCode = \App\Models\StoreSetting::getValue('promo_code', 'WELCOME10');
        $shippingFeeVal = (float) \App\Models\StoreSetting::getValue('shipping_fee', 250);
        $freeOverVal = (float) \App\Models\StoreSetting::getValue('free_shipping_over', 5000);
    @endphp

    {{-- 1. Hero Split Row (Left Category Sidebar + Center Slider + Right 2 Mini-Promos) --}}
    <section class="techo-hero-band">
        <div class="container">
            <div class="row g-3 align-items-stretch">
                <div class="col-lg-3 d-none d-lg-block">
                    <nav class="cat-sidebar-menu" aria-label="Department links">
                        @foreach($categories as $cat)
                            @php $cnt = $cat->products_count ?: $cat->children->sum('products_count'); @endphp
                            <a href="{{ route('category', $cat->slug) }}">
                                <span><i class="bi bi-chevron-right me-2 small text-primary"></i>{{ $cat->name }}</span>
                                <span class="cat-count num">{{ $cnt }}</span>
                            </a>
                        @endforeach
                        <a href="{{ route('shop') }}" class="fw-semibold text-primary">
                            <span>View All Departments</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </nav>
                </div>

                <div class="col-lg-6">
                    <div id="heroCarousel" class="carousel slide techo-slider" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        </div>
                        <div class="carousel-inner h-100">
                            <div class="carousel-item active techo-slide h-100">
                                <img src="{{ $heroImage ? \App\Support\Media::url($heroImage) : asset('images/store/hero-main.jpg') }}" alt="Flagship Tech &amp; Essentials" fetchpriority="high">
                                <div class="techo-slide-copy">
                                    <span class="techo-slide-tag">Save 10% &middot; Code {{ $promoCode }}</span>
                                    <h1>Next-Gen Tech &amp; Daily Essentials</h1>
                                    <p>Smartphones, creator laptops, apparel, and homeware at transparent SAR pricing.</p>
                                    <a href="{{ route('shop') }}" class="btn btn-primary px-4 py-2 fw-semibold">Shop Now <i class="bi bi-arrow-right ms-1"></i></a>
                                </div>
                            </div>
                            <div class="carousel-item techo-slide h-100">
                                <img src="{{ $promoImage ? \App\Support\Media::url($promoImage) : asset('images/store/promo-banner.jpg') }}" alt="Flash Sale Deals" loading="lazy">
                                <div class="techo-slide-copy">
                                    <span class="techo-slide-tag">Flash Deals</span>
                                    <h2>Up to 15% Off Featured Drops</h2>
                                    <p>Free express delivery on orders over SAR {{ number_format($freeOverVal, 0) }} across Pakistan.</p>
                                    <a href="#flash-deals" class="btn btn-primary px-4 py-2 fw-semibold">Explore Deals <i class="bi bi-arrow-right ms-1"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="mini-promo-stack">
                        <a href="{{ route('category', 'electronics') }}" class="mini-promo-card">
                            <img src="{{ asset('images/store/cat-electronics.jpg') }}" alt="Electronics" loading="lazy">
                            <div class="copy">
                                <span class="kicker">Tech Edit</span>
                                <h3>Smartphones &amp; Laptops</h3>
                                <span class="cta">Shop Electronics</span>
                            </div>
                        </a>
                        <a href="{{ route('category', 'home-kitchen') }}" class="mini-promo-card">
                            <img src="{{ asset('images/store/cat-home.jpg') }}" alt="Home &amp; Kitchen" loading="lazy">
                            <div class="copy">
                                <span class="kicker">Home Studio</span>
                                <h3>Kitchen &amp; Living</h3>
                                <span class="cta">Shop Home</span>
                            </div>
                        </a>
                    </div>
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
