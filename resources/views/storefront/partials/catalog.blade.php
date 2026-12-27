{{--
    Shared catalog view for /shop and /category/{slug}.
    @param string                         $mode        'shop' | 'category'
    @param \App\Models\Category|null      $category    current category (category mode)
    @param \Illuminate\Pagination\LengthAwarePaginator $products
    @param \Illuminate\Support\Collection $categories  root categories with children
    @param \Illuminate\Http\Request       $request
--}}
@php
    $isCategory = $mode === 'category';
    $activeSlug = $isCategory ? $category->slug : $request->input('category');
    $keep = array_filter($request->only(['search', 'min_price', 'max_price', 'sort']), fn ($v) => $v !== null && $v !== '');

    $catUrl = function (?string $slug) use ($isCategory, $keep) {
        if ($isCategory) {
            return $slug ? route('category', array_merge(['slug' => $slug], $keep)) : route('shop', $keep);
        }
        return route('shop', array_filter(array_merge($keep, ['category' => $slug])));
    };
    $without = fn (array $keys) => url()->current().(($q = http_build_query(array_filter(\Illuminate\Support\Arr::except($request->query(), array_merge($keys, ['page'])), fn ($v) => $v !== null && $v !== ''))) ? '?'.$q : '');

    $activeCategory = null;
    if (! $isCategory && $activeSlug) {
        foreach ($categories as $root) {
            if ($root->slug === $activeSlug) { $activeCategory = $root; break; }
            foreach ($root->children as $child) {
                if ($child->slug === $activeSlug) { $activeCategory = $child; break 2; }
            }
        }
    }

    $chips = [];
    if ($activeCategory) $chips[] = ['label' => $activeCategory->name, 'url' => $without(['category'])];
    if ($request->filled('search')) $chips[] = ['label' => '“'.$request->input('search').'”', 'url' => $without(['search'])];
    if ($request->filled('min_price')) $chips[] = ['label' => 'Min SAR '.number_format((float) $request->input('min_price'), 0), 'url' => $without(['min_price'])];
    if ($request->filled('max_price')) $chips[] = ['label' => 'Max SAR '.number_format((float) $request->input('max_price'), 0), 'url' => $without(['max_price'])];

    $title = $isCategory ? $category->name : ($activeCategory->name ?? ($request->filled('search') ? 'Search results' : 'All Products'));
    $action = $isCategory ? route('category', $category->slug) : route('shop');
    $sort = $request->input('sort', 'newest');
@endphp

<div class="bg-light border-bottom py-4 mb-4">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                @if($isCategory || $activeCategory)
                    <li class="breadcrumb-item"><a href="{{ route('shop') }}">Shop</a></li>
                    @php $crumbCat = $isCategory ? $category : $activeCategory; @endphp
                    @if($crumbCat->parent)
                        <li class="breadcrumb-item"><a href="{{ $catUrl($crumbCat->parent->slug) }}">{{ $crumbCat->parent->name }}</a></li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ $crumbCat->name }}</li>
                @else
                    <li class="breadcrumb-item active" aria-current="page">Shop</li>
                @endif
            </ol>
        </nav>
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3">
            <h1 class="h2 fw-bold mb-0">{{ $title }}</h1>
            <span class="badge bg-white text-dark border num px-3 py-2">{{ $products->total() }} {{ \Illuminate\Support\Str::plural('product', $products->total()) }}</span>
        </div>
    </div>
</div>

<div class="container">

    <div class="row catalog-layout">
        {{-- Filters: static sidebar on desktop, offcanvas on mobile --}}
        <aside class="col-lg-3">
            <div class="offcanvas-lg offcanvas-start filters-offcanvas" tabindex="-1" id="filters" aria-labelledby="filtersLabel">
                <div class="offcanvas-header d-lg-none">
                    <h2 class="h6 mb-0" id="filtersLabel">Filters</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#filters" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body d-block p-lg-0">
                    <div class="filters filters-sticky pe-lg-4">
                        @if($chips)
                            <div class="filter-group">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="filter-title mb-0">Active filters</div>
                                    <a href="{{ $isCategory ? route('category', $category->slug) : route('shop') }}" class="btn-text">Clear all</a>
                                </div>
                                <div class="chips">
                                    @foreach($chips as $chip)
                                        <a href="{{ $chip['url'] }}" class="chip">{{ $chip['label'] }} <i class="bi bi-x-lg" aria-label="Remove"></i></a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="filter-group">
                            <div class="filter-title">Category</div>
                            <ul class="cat-tree">
                                <li><a href="{{ $isCategory ? route('shop', $keep) : $catUrl(null) }}" class="{{ ! $activeSlug ? 'active' : '' }}">All products</a></li>
                                @foreach($categories as $root)
                                    <li>
                                        <a href="{{ $catUrl($root->slug) }}" class="{{ $activeSlug === $root->slug ? 'active' : '' }}">{{ $root->name }}</a>
                                        @if($root->children->isNotEmpty())
                                            <ul>
                                                @foreach($root->children as $child)
                                                    <li><a href="{{ $catUrl($child->slug) }}" class="{{ $activeSlug === $child->slug ? 'active' : '' }}">{{ $child->name }}</a></li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <form method="GET" action="{{ $action }}" class="filter-group">
                            @foreach(\Illuminate\Support\Arr::only($keep, ['search', 'sort']) as $k => $v)
                                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                            @endforeach
                            @if(! $isCategory && $activeSlug)
                                <input type="hidden" name="category" value="{{ $activeSlug }}">
                            @endif
                            <div class="filter-title">Price</div>
                            <div class="price-inputs mb-3">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">SAR</span>
                                    <input type="number" name="min_price" min="0" step="1" class="form-control" value="{{ $request->input('min_price') }}" placeholder="Min" aria-label="Minimum price">
                                </div>
                                <span class="sep">–</span>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">SAR</span>
                                    <input type="number" name="max_price" min="0" step="1" class="form-control" value="{{ $request->input('max_price') }}" placeholder="Max" aria-label="Maximum price">
                                </div>
                            </div>
                            <button class="btn btn-outline-secondary btn-sm w-100" type="submit">Apply</button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <div class="col-lg-9">
            <div class="toolbar bg-white border rounded p-3 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#filters" aria-controls="filters">
                        <i class="bi bi-sliders2 me-1"></i> Filters{{ $chips ? ' ('.count($chips).')' : '' }}
                    </button>
                    <span class="count">
                        <strong>{{ $products->total() }}</strong> {{ \Illuminate\Support\Str::plural('product', $products->total()) }}
                    </span>
                </div>
                <form method="GET" action="{{ $action }}" class="sort-select">
                    @foreach(\Illuminate\Support\Arr::except($keep, ['sort']) as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    @if(! $isCategory && $activeSlug)
                        <input type="hidden" name="category" value="{{ $activeSlug }}">
                    @endif
                    <label for="sort" class="d-none d-sm-inline">Sort by</label>
                    <select name="sort" id="sort" class="form-select form-select-sm" data-autosubmit>
                        <option value="newest" @selected($sort === 'newest')>Newest</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>Price, low to high</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>Price, high to low</option>
                    </select>
                    <noscript><button class="btn btn-sm btn-outline-secondary">Sort</button></noscript>
                </form>
            </div>

            @if($products->count())
                <div class="row row-cols-2 row-cols-md-3 product-grid">
                    @foreach($products as $product)
                        <div class="col">@include('storefront.partials.product-card', ['product' => $product])</div>
                    @endforeach
                </div>

                @if($products->hasPages())
                    <div class="pagination-wrap">
                        {{ $products->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <i class="bi bi-search"></i>
                    <h2>No products match</h2>
                    <p>Try removing a filter or searching for something else.</p>
                    <a href="{{ $isCategory ? route('category', $category->slug) : route('shop') }}" class="btn btn-outline-secondary">Clear filters</a>
                </div>
            @endif
        </div>
    </div>
</div>
