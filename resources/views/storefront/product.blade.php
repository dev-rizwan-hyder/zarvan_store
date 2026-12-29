<x-layout :title="$product->name">
    @php
        $gallery = collect();
        if ($product->thumbnail) $gallery->push($product->thumbnail);
        foreach ($product->images as $img) $gallery->push($img->path);
        $gallery = $gallery->unique()->values();
        $options = is_array($product->attributes) ? $product->attributes : [];
        $inStock = $product->isInStock();
        $lowStock = $inStock && $product->stock <= 5;
        $shippingFee = (float) \App\Models\StoreSetting::getValue('shipping_fee', 0);
        $savePct = $product->isOnSale() && (float) $product->price > 0
            ? round((1 - (float) $product->sale_price / (float) $product->price) * 100)
            : 0;
    @endphp

    <div class="container pdp">
        <div class="row g-4 g-lg-5">
            {{-- Gallery --}}
            <div class="col-lg-6">
                <div class="pdp-gallery">
                    <div class="media border rounded bg-light">
                        @if($gallery->isNotEmpty())
                            <img src="{{ \App\Support\Media::url($gallery->first()) }}" id="mainImage" alt="{{ $product->name }}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                        @endif
                        <span class="media-fallback" aria-hidden="true"><i class="bi bi-image"></i></span>
                        @if(! $inStock)
                            <div class="tags position-absolute top-0 start-0 m-3" style="z-index:2"><span class="tag tag-soldout">Out of stock</span></div>
                        @elseif($product->isOnSale())
                            <div class="tags position-absolute top-0 start-0 m-3" style="z-index:2"><span class="tag tag-sale">-{{ $savePct }}%</span></div>
                        @endif
                    </div>

                    @if($gallery->count() > 1)
                        <div class="thumbs mt-3" role="list" aria-label="Product images">
                            @foreach($gallery as $path)
                                <button type="button" class="thumb {{ $loop->first ? 'active' : '' }}" data-src="{{ \App\Support\Media::url($path) }}" aria-label="Show image {{ $loop->iteration }}" role="listitem">
                                    <img src="{{ \App\Support\Media::url($path) }}" alt="" loading="lazy" onerror="this.style.visibility='hidden'">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Buy box --}}
            <div class="col-lg-6">
                <div class="buybox bg-white border rounded p-4">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            @if($product->category)
                                <li class="breadcrumb-item"><a href="{{ route('category', $product->category->slug) }}">{{ $product->category->name }}</a></li>
                            @else
                                <li class="breadcrumb-item"><a href="{{ route('shop') }}">Shop</a></li>
                            @endif
                            <li class="breadcrumb-item active text-truncate" aria-current="page">{{ $product->name }}</li>
                        </ol>
                    </nav>

                    <h1>{{ $product->name }}</h1>
                    @if($product->sku)
                        <div class="sku">SKU <span class="mono">{{ $product->sku }}</span></div>
                    @endif

                    <div class="price-row" data-price-row>
                        <span class="now {{ $product->isOnSale() ? 'on-sale' : '' }}" data-price-now>SAR {{ number_format($product->effective_price, 0) }}</span>
                        <span class="was {{ $product->isOnSale() ? '' : 'd-none' }}" data-price-was><span class="visually-hidden">Was </span>SAR {{ number_format($product->price, 0) }}</span>
                        <span class="save {{ $product->isOnSale() && $savePct > 0 ? '' : 'd-none' }}" data-price-save>Save {{ $savePct }}%</span>
                    </div>

                    <div class="mt-2">
                        @if(! $inStock)
                            <span class="stock stock-out">Out of stock</span>
                        @elseif($lowStock)
                            <span class="stock stock-low">Only {{ $product->stock }} left</span>
                        @else
                            <span class="stock stock-in">In stock</span>
                        @endif
                    </div>

                    <form action="{{ route('cart.add') }}"
                          method="POST"
                          id="addToCartForm"
                          data-require-options
                          data-base-price="{{ (float) $product->price }}"
                          data-base-sale-price="{{ $product->sale_price !== null && (float) $product->sale_price > 0 ? (float) $product->sale_price : '' }}"
                          data-option-prices='@json($product->option_prices ?? (object) [])'>
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        @foreach($options as $optionName => $optionValues)
                            @php $values = is_array($optionValues) ? $optionValues : [$optionValues]; @endphp
                            <div class="option-group" data-option-group>
                                <div class="option-label">
                                    <span>{{ $optionName }}</span>
                                    <span class="chosen" data-chosen>{{ count($values) === 1 ? $values[0] : '' }}</span>
                                </div>
                                <div class="option-list" role="radiogroup" aria-label="{{ $optionName }}">
                                    @foreach($values as $value)
                                        <button type="button"
                                                class="option-btn {{ count($values) === 1 ? 'active' : '' }}"
                                                data-value="{{ $value }}"
                                                role="radio"
                                                aria-checked="{{ count($values) === 1 ? 'true' : 'false' }}">{{ $value }}</button>
                                    @endforeach
                                </div>
                                <input type="hidden" name="options[{{ $optionName }}]" value="{{ count($values) === 1 ? $values[0] : '' }}" class="option-input">
                                <div class="option-error">Select a {{ strtolower($optionName) }}.</div>
                            </div>
                        @endforeach

                        <div class="buy-actions flex-wrap">
                            <div class="qty-stepper" data-qty>
                                <button type="button" data-step="-1" aria-label="Decrease quantity"><i class="bi bi-dash"></i></button>
                                <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ max(1, $product->stock) }}" inputmode="numeric" aria-label="Quantity" @disabled(! $inStock)>
                                <button type="button" data-step="1" aria-label="Increase quantity"><i class="bi bi-plus"></i></button>
                            </div>
                            @if($inStock)
                                <button class="btn btn-primary" type="submit"><i class="bi bi-bag-plus me-2"></i>Add to Cart</button>
                                <button class="btn btn-outline-primary" type="submit" name="buy_now" value="1">Buy Now</button>
                            @else
                                <button class="btn btn-primary" type="button" disabled>Out of Stock</button>
                            @endif
                        </div>
                    </form>

                    <ul class="pdp-perks">
                        <li><i class="bi bi-truck"></i>{{ $shippingFee > 0 ? 'Flat-rate shipping SAR '.number_format($shippingFee, 0).' (Free over SAR 500)' : 'Free shipping' }}</li>
                        <li><i class="bi bi-cash-stack"></i>Cash on delivery &amp; Alrajhi Bank transfer</li>
                        <li><i class="bi bi-shield-check"></i>7-day quality &amp; replacement guarantee</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Tabbed Description / Specifications / Shipping --}}
        <div class="mt-5 bg-white border rounded p-4">
            <div class="pdp-tabs-nav" role="tablist">
                <button type="button" class="active" data-pdp-tab="desc" role="tab" aria-selected="true">Description</button>
                @if(count($options))
                    <button type="button" data-pdp-tab="specs" role="tab" aria-selected="false">Specifications</button>
                @endif
                <button type="button" data-pdp-tab="ship" role="tab" aria-selected="false">Shipping &amp; Returns</button>
            </div>
            <div data-pdp-pane="desc" class="text-secondary" style="line-height:1.7;">
                {{ $product->description ?: 'Crafted for everyday performance and reliability.' }}
            </div>
            @if(count($options))
                <div data-pdp-pane="specs" class="d-none">
                    <dl class="kv">
                        @foreach($options as $optionName => $optionValues)
                            <div>
                                <dt>{{ $optionName }}</dt>
                                <dd>{{ is_array($optionValues) ? implode(', ', $optionValues) : $optionValues }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            @endif
            <div data-pdp-pane="ship" class="d-none text-secondary" style="line-height:1.7;">
                Express nationwide delivery. Orders over SAR 500 ship free; otherwise a flat SAR {{ number_format($shippingFee, 0) }} shipping fee applies. Cash on delivery and Alrajhi Bank transfer are available at checkout.
            </div>
        </div>

        @if(isset($related) && $related->isNotEmpty())
            <section class="mt-5 pt-4 border-top">
                <div class="techo-sec-head">
                    <h2>Related Products</h2>
                    <a href="{{ route('shop') }}" class="text-primary fw-semibold small">View All <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="row row-cols-2 row-cols-md-4 g-3">
                    @foreach($related as $relProduct)
                        <div class="col">@include('storefront.partials.product-card', ['product' => $relProduct])</div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layout>
