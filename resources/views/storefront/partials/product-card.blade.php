{{-- @param \App\Models\Product $product --}}
@php
    $hasOptions = is_array($product->attributes) && count($product->attributes) > 0;
    $inStock = $product->isInStock();
@endphp
<article class="product-card product-card--flagship">
    <div class="product-media-wrap position-relative">
        @include('storefront.partials.media', ['path' => $product->thumbnail, 'alt' => $product->name, 'class' => 'ratio-3x4'])

        @if(! $inStock || $product->isOnSale())
            <div class="tags">
                @if(! $inStock)
                    <span class="tag tag-soldout">Out of stock</span>
                @elseif($product->isOnSale())
                    <span class="tag tag-sale">Sale</span>
                @endif
            </div>
        @endif

        <a href="{{ route('product', $product->slug) }}" class="quick-view-btn" aria-label="Quick view {{ $product->name }}">
            <i class="bi bi-eye"></i>
        </a>

        @if($inStock)
            <div class="quick-add quick-add--glass">
                @if($hasOptions)
                    <a href="{{ route('product', $product->slug) }}" class="btn btn-sm">Choose options</a>
                @else
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button class="btn btn-sm" type="submit">Quick Add to Cart</button>
                    </form>
                @endif
            </div>
        @endif
    </div>

    <div class="info">
        @if($product->category)
            <div class="cat">{{ $product->category->name }}</div>
        @endif
        <h3 class="title"><a href="{{ route('product', $product->slug) }}">{{ $product->name }}</a></h3>
        <div class="price-row">
            <span class="now {{ $product->isOnSale() ? 'on-sale' : '' }}">Rs. {{ number_format($product->effective_price, 0) }}</span>
            @if($product->isOnSale())
                <span class="was"><span class="visually-hidden">Was </span>Rs. {{ number_format($product->price, 0) }}</span>
                @php $pct = (float)$product->price > 0 ? round((1 - (float)$product->effective_price / (float)$product->price) * 100) : 0; @endphp
                @if($pct > 0)<span class="save-pill">-{{ $pct }}%</span>@endif
            @endif
        </div>
    </div>
</article>
