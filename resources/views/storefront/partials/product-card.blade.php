{{-- @param \App\Models\Product $product --}}
@php
    $hasOptions = is_array($product->attributes) && count($product->attributes) > 0;
    $inStock = $product->isInStock();
    $altImage = $product->relationLoaded('images') ? $product->images->first() : null;
    $pct = $product->isOnSale() && (float) $product->price > 0
        ? round((1 - (float) $product->effective_price / (float) $product->price) * 100)
        : 0;
    $showStockBar = $showStockBar ?? false;
    $stockPct = min(100, max(12, (int) round(($product->stock / 60) * 100)));
@endphp
<article class="techo-card">
    <div class="techo-card-media {{ $altImage ? 'has-alt' : '' }}">
        <a href="{{ route('product', $product->slug) }}" class="d-block h-100">
            @include('storefront.partials.media', ['path' => $product->thumbnail, 'alt' => $product->name, 'class' => 'ratio-square'])
            @if($altImage)
                <img src="{{ \App\Support\Media::url($altImage->path) }}" alt="" class="media-alt" loading="lazy" onerror="this.remove()">
            @endif
        </a>

        <div class="techo-badges">
            @if(! $inStock)
                <span class="techo-badge out">Out of stock</span>
            @elseif($product->isOnSale() && $pct > 0)
                <span class="techo-badge sale">-{{ $pct }}%</span>
            @elseif($product->stock <= 15)
                <span class="techo-badge hot">Hot</span>
            @else
                <span class="techo-badge new">New</span>
            @endif
        </div>

        <div class="techo-hover-actions">
            <a href="{{ route('product', $product->slug) }}" class="techo-act-btn" aria-label="Quick view {{ $product->name }}" title="Quick View">
                <i class="bi bi-eye"></i>
            </a>
            <button type="button" class="techo-act-btn" data-wishlist-btn aria-label="Save to wishlist" title="Wishlist">
                <i class="bi bi-heart"></i>
            </button>
        </div>
    </div>

    <div class="techo-card-body">
        @if($product->category)
            <div class="techo-card-cat">{{ $product->category->name }}</div>
        @endif
        <h3 class="techo-card-title"><a href="{{ route('product', $product->slug) }}">{{ $product->name }}</a></h3>
        <div class="techo-stars" aria-label="4.8 out of 5 stars">
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-half"></i>
        </div>

        <div class="techo-price-row">
            <span class="techo-price-now {{ $product->isOnSale() ? 'on-sale' : '' }}">SAR {{ number_format($product->effective_price, 0) }}</span>
            @if($product->isOnSale())
                <span class="techo-price-was"><span class="visually-hidden">Was </span>SAR {{ number_format($product->price, 0) }}</span>
            @endif
        </div>

        @if($showStockBar && $inStock)
            <div class="stock-meter mb-2">
                <div class="stock-meter-bar"><div class="stock-meter-fill" style="width: {{ $stockPct }}%"></div></div>
                <div class="stock-meter-text num">{{ $product->stock }} left in stock</div>
            </div>
        @endif

        @if($inStock)
            @if($hasOptions)
                <a href="{{ route('product', $product->slug) }}" class="techo-add-btn">Select Options</a>
            @else
                <form action="{{ route('cart.add') }}" method="POST" class="m-0">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="techo-add-btn">Add to Cart</button>
                </form>
            @endif
        @else
            <span class="techo-add-btn opacity-50">Out of Stock</span>
        @endif
    </div>
</article>
