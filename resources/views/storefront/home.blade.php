<x-layout>
    @php
        $tiles = $categories->take(4);
        $featuredDrop = $featured->first() ?? $latest->first();
        $filterCats = $latest->map(fn ($p) => $p->category?->parent ?? $p->category)->filter()->unique('id')->values();
        $heroEyebrow = \App\Models\StoreSetting::getValue('hero_eyebrow', 'COLLECTION 2026');
        $heroTitle = \App\Models\StoreSetting::getValue('hero_title', 'Objects of Modern Form.');
        $heroSubtitle = \App\Models\StoreSetting::getValue('hero_subtitle', 'Architectural essentials across tech, apparel, and living.');
        $heroCta = \App\Models\StoreSetting::getValue('hero_cta', 'Explore Collection');
        $heroImage = \App\Models\StoreSetting::getValue('hero_image');
        $marqueeText = \App\Models\StoreSetting::getValue('marquee_text', 'ZARVAN • MULTI-CATEGORY FLAGSHIP • EXPRESS SHIPPING • NEW ARRIVALS • USE CODE WELCOME10 •');
        $promoEyebrow = \App\Models\StoreSetting::getValue('promo_eyebrow', 'Private Invitation');
        $promoTitle = \App\Models\StoreSetting::getValue('promo_title', 'Ten percent off your first order.');
        $promoSubtitle = \App\Models\StoreSetting::getValue('promo_subtitle', 'Experience the flagship collection across electronics, tailored apparel, and architectural homeware.');
        $promoCode = \App\Models\StoreSetting::getValue('promo_code', 'WELCOME10');
        $promoImage = \App\Models\StoreSetting::getValue('promo_image');
        $shippingFeeVal = (float) \App\Models\StoreSetting::getValue('shipping_fee', 250);
        $freeOverVal = (float) \App\Models\StoreSetting::getValue('free_shipping_over', 5000);
    @endphp

    {{-- Section 1: Full-Bleed Dark Cinematic Hero --}}
    <section class="cinema-hero">
        <div class="cinema-hero-bg" data-parallax-hero>
            <img src="{{ $heroImage ? \App\Support\Media::url($heroImage) : asset('images/store/hero-main.jpg') }}"
                 alt="ZARVAN flagship collection"
                 fetchpriority="high"
                 width="1600" height="900">
            <div class="cinema-hero-vignette" aria-hidden="true"></div>
        </div>

        <div class="container cinema-hero-inner">
            <div class="cinema-hero-top">
                <span class="season-tag" data-hero-stagger>{{ $heroEyebrow }}</span>
            </div>

            <div class="cinema-hero-center">
                <h1 data-hero-stagger>{{ $heroTitle }}</h1>
                <p data-hero-stagger>{{ $heroSubtitle }}</p>
                <div data-hero-stagger>
                    <a href="{{ route('shop') }}" class="btn-magnetic" data-magnetic>
                        <span>{{ $heroCta }}</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="cinema-hero-bottom">
                @if($featuredDrop)
                    <a href="{{ route('product', $featuredDrop->slug) }}" class="featured-drop" data-hero-stagger>
                        @if($featuredDrop->thumbnail)
                            <img src="{{ \App\Support\Media::url($featuredDrop->thumbnail) }}" alt="{{ $featuredDrop->name }}" width="56" height="56">
                        @endif
                        <div>
                            <span class="drop-kicker">Featured Drop</span>
                            <strong>{{ $featuredDrop->name }}</strong>
                            <span class="drop-price num">Rs. {{ number_format($featuredDrop->effective_price, 0) }}</span>
                        </div>
                        <i class="bi bi-arrow-up-right"></i>
                    </a>
                @endif

                <a href="#bento-categories" class="scroll-cue" aria-label="Scroll to categories">
                    <span>Scroll</span>
                    <span class="scroll-line"></span>
                </a>
            </div>
        </div>
    </section>

    {{-- Section 2: Infinite Animated Brand Marquee --}}
    <div class="brand-marquee" aria-label="Store highlights">
        <div class="marquee-track">
            @for($i = 0; $i < 4; $i++)
                <span>{{ $marqueeText }}</span>
            @endfor
        </div>
    </div>

    {{-- Section 3: Asymmetric Bento Grid for Categories --}}
    @if($tiles->isNotEmpty())
        <section class="section section-ivory" id="bento-categories" data-reveal-section>
            <div class="container">
                <div class="section-head section-head--flagship">
                    <div>
                        <span class="eyebrow">01 &mdash; Departments</span>
                        <h2>Curated Worlds</h2>
                        <p class="section-sub">Explore signature objects across four flagship departments.</p>
                    </div>
                    <a href="{{ route('shop') }}" class="btn-outline-pill">
                        <span>View All</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="bento-grid" data-reveal-grid>
                    @foreach($tiles as $category)
                        @php
                            $itemCount = $category->products_count ?: $category->children()->withCount('products')->get()->sum('products_count');
                        @endphp
                        <a href="{{ route('category', $category->slug) }}"
                           class="bento-tile bento-tile--{{ $loop->iteration }}"
                           data-bento-tilt
                           data-reveal-item>
                            @include('storefront.partials.media', ['path' => $category->image, 'alt' => $category->name, 'icon' => 'bi-grid'])
                            <div class="bento-scrim" aria-hidden="true"></div>
                            <span class="bento-index num">0{{ $loop->iteration }}</span>
                            <div class="bento-content">
                                <span class="bento-count num">{{ $itemCount }} {{ \Illuminate\Support\Str::plural('piece', $itemCount) }}</span>
                                <div class="bento-title-row">
                                    <h3>{{ $category->name }}</h3>
                                    <span class="bento-arrow-btn"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Section 4: Interactive Filterable Product Showcase --}}
    @if($latest->isNotEmpty())
        <section class="section section-stone" id="showcase" data-reveal-section>
            <div class="container">
                <div class="section-head section-head--flagship align-items-md-end flex-wrap gap-3">
                    <div>
                        <span class="eyebrow">02 &mdash; New Arrivals</span>
                        <h2>The Edit</h2>
                        <p class="section-sub">Precision-crafted essentials priced in PKR with nationwide delivery.</p>
                    </div>

                    <div class="filter-tabs" role="tablist" aria-label="Filter products by category">
                        <button type="button" class="filter-tab active" data-filter-tab="all" role="tab" aria-selected="true">All</button>
                        @foreach($filterCats as $fCat)
                            <button type="button" class="filter-tab" data-filter-tab="{{ $fCat->slug }}" role="tab" aria-selected="false">{{ $fCat->name }}</button>
                        @endforeach
                    </div>
                </div>

                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 product-grid" data-reveal-grid data-filter-grid>
                    @foreach($latest as $product)
                        @php $rootSlug = $product->category?->parent?->slug ?? $product->category?->slug ?? 'other'; @endphp
                        <div class="col" data-reveal-item data-product-cat="{{ $rootSlug }}">
                            @include('storefront.partials.product-card', ['product' => $product])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Architectural Pillars Band --}}
    <section class="pillars-band" data-reveal-section>
        <div class="container">
            <div class="pillars-grid">
                <div class="pillar-item" data-reveal-item>
                    <span class="pillar-num">01 / CRAFTSMANSHIP</span>
                    <h3>Architectural Materials</h3>
                    <p>Every piece is selected for enduring form, tactile weight, and daily utility.</p>
                </div>
                <div class="pillar-item" data-reveal-item>
                    <span class="pillar-num">02 / DELIVERY</span>
                    <h3>Express Nationwide</h3>
                    <p>
                        @if($shippingFeeVal > 0 && $freeOverVal > 0)
                            Flat-rate Rs. {{ number_format($shippingFeeVal, 0) }} shipping across Pakistan, complimentary over Rs. {{ number_format($freeOverVal, 0) }}.
                        @elseif($shippingFeeVal > 0)
                            Flat-rate Rs. {{ number_format($shippingFeeVal, 0) }} shipping across Pakistan.
                        @else
                            Complimentary nationwide shipping on every order.
                        @endif
                    </p>
                </div>
                <div class="pillar-item" data-reveal-item>
                    <span class="pillar-num">03 / ASSURANCE</span>
                    <h3>Cash on Delivery</h3>
                    <p>Pay seamlessly at your doorstep or via direct bank transfer with full support.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 5: Dark Editorial Split Lookbook / Promo Spotlight --}}
    <section class="split-lookbook" data-reveal-section>
        <div class="split-lookbook-media" data-parallax-promo>
            <img src="{{ $promoImage ? \App\Support\Media::url($promoImage) : asset('images/store/promo-banner.jpg') }}"
                 alt="ZARVAN luxury studio objects on travertine plinth"
                 loading="lazy"
                 width="2100" height="900">
        </div>
        <div class="split-lookbook-copy">
            <span class="eyebrow">{{ $promoEyebrow }}</span>
            <h2>{{ $promoTitle }}</h2>
            <p>{{ $promoSubtitle }}</p>
            <div class="promo-copy-row">
                @if($promoCode)
                    <button type="button" class="btn-copy-code" data-copy-code="{{ $promoCode }}">
                        <span class="code-label">{{ $promoCode }}</span>
                        <span class="copy-status"><i class="bi bi-copy me-1"></i>Copy code</span>
                    </button>
                @endif
                <a href="{{ route('shop') }}" class="btn-magnetic btn-magnetic--sm">
                    <span>Shop Now</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    @if($latest->isEmpty() && $featured->isEmpty())
        <section class="section">
            <div class="container">
                <div class="empty-state">
                    <i class="bi bi-box"></i>
                    <h2>No products yet</h2>
                    <p>Check back soon.</p>
                </div>
            </div>
        </section>
    @endif
</x-layout>
