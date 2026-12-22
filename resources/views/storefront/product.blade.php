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
            <div class="col-lg-7">
                <div class="pdp-gallery">
                    <div class="media">
                        @if($gallery->isNotEmpty())
                            <img src="{{ \App\Support\Media::url($gallery->first()) }}" id="mainImage" alt="{{ $product->name }}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                        @endif
                        <span class="media-fallback" aria-hidden="true"><i class="bi bi-image"></i></span>
                        @if(! $inStock)
                            <div class="tags position-absolute top-0 start-0 m-3" style="z-index:2"><span class="tag tag-soldout">Out of stock</span></div>
                        @elseif($product->isOnSale())
                            <div class="tags position-absolute top-0 start-0 m-3" style="z-index:2"><span class="tag tag-sale">Sale</span></div>
                        @endif
                    </div>

                    @if($gallery->count() > 1)
                        <div class="thumbs" role="list" aria-label="Product images">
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
            <div class="col-lg-5">
                <div class="buybox">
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

                    <div class="price-row">
                        <span class="now {{ $product->isOnSale() ? 'on-sale' : '' }}">Rs. {{ number_format($product->effective_price, 0) }}</span>
                        @if($product->isOnSale())
                            <span class="was"><span class="visually-hidden">Was </span>Rs. {{ number_format($product->price, 0) }}</span>
                            @if($savePct > 0)<span class="save">Save {{ $savePct }}%</span>@endif
                        @endif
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

                    <form action="{{ route('cart.add') }}" method="POST" id="addToCartForm" data-require-options>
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

                        <div class="buy-actions">
                            <div class="qty-stepper" data-qty>
                                <button type="button" data-step="-1" aria-label="Decrease quantity"><i class="bi bi-dash"></i></button>
                                <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ max(1, $product->stock) }}" inputmode="numeric" aria-label="Quantity" @disabled(! $inStock)>
                                <button type="button" data-step="1" aria-label="Increase quantity"><i class="bi bi-plus"></i></button>
                            </div>
                            @if($inStock)
                                <button class="btn btn-primary" type="submit">Add to Cart</button>
                            @else
                                <button class="btn btn-primary" type="button" disabled>Out of Stock</button>
                            @endif
                        </div>
                    </form>

                    <ul class="pdp-perks">
                        <li><i class="bi bi-truck"></i>{{ $shippingFee > 0 ? 'Flat-rate shipping Rs. '.number_format($shippingFee, 0) : 'Free shipping' }}</li>
                        <li><i class="bi bi-cash-stack"></i>Pay on delivery or by bank transfer</li>
                    </ul>

                    <div class="pdp-meta">
                        @if($product->description)
                            <details open>
                                <summary>Description <i class="bi bi-chevron-down"></i></summary>
                                <div class="body">{{ $product->description }}</div>
                            </details>
                        @endif
                        @if(count($options))
                            <details>
                                <summary>Specifications <i class="bi bi-chevron-down"></i></summary>
                                <div class="body" style="white-space: normal;">
                                    <dl class="kv">
                                        @foreach($options as $optionName => $optionValues)
                                            <div>
                                                <dt>{{ $optionName }}</dt>
                                                <dd>{{ is_array($optionValues) ? implode(', ', $optionValues) : $optionValues }}</dd>
                                            </div>
                                        @endforeach
                                    </dl>
                                </div>
                            </details>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
