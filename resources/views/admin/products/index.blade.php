<x-admin title="Products">
    <div class="admin-page-head">
        <div>
            <h1>Products</h1>
            <p class="num">{{ number_format($products->total()) }} total</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add product</a>
    </div>

    <div class="panel">
        <form method="GET" class="filter-bar">
            <div class="search-field">
                <i class="bi bi-search"></i>
                <input type="search" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Search name or SKU" aria-label="Search products">
            </div>
            <select name="category" class="form-select form-select-sm" aria-label="Category" data-autosubmit>
                <option value="">All categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected((string) request('category') === (string) $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-secondary btn-sm" type="submit">Filter</button>
            @if(request()->filled('search') || request()->filled('category'))
                <a href="{{ route('admin.products.index') }}" class="btn-text ms-1">Reset</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-admin table-hover align-middle">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>SKU</th>
                        <th class="num">Price</th>
                        <th class="num">Stock</th>
                        <th>Status</th>
                        <th class="text-end"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="thumb-sm">
                                        @if($product->thumbnail)
                                            <img src="{{ \App\Support\Media::url($product->thumbnail) }}" alt="" onerror="this.remove()">
                                        @endif
                                        <span class="media-fallback"><i class="bi bi-image"></i></span>
                                    </span>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="primary">{{ $product->name }}</a>
                                </div>
                            </td>
                            <td>{{ $product->category->name ?? '—' }}</td>
                            <td><code>{{ $product->sku }}</code></td>
                            <td class="num">
                                @if($product->sale_price)
                                    <div>Rs. {{ number_format($product->sale_price, 0) }}</div>
                                    <div class="sub text-decoration-line-through">Rs. {{ number_format($product->price, 0) }}</div>
                                @else
                                    Rs. {{ number_format($product->price, 0) }}
                                @endif
                            </td>
                            <td class="num">
                                <span class="{{ $product->stock == 0 ? 'text-danger' : ($product->stock <= 5 ? 'text-warning' : '') }}">{{ number_format($product->stock) }}</span>
                            </td>
                            <td><x-status-pill :status="$product->is_active ? 'active' : 'draft'" :label="$product->is_active ? 'Active' : 'Inactive'" /></td>
                            <td class="text-end">
                                <div class="row-actions">
                                    <a href="{{ route('product', $product->slug) }}" class="btn btn-outline-secondary btn-sm btn-icon" target="_blank" rel="noopener" title="View in store" aria-label="View {{ $product->name }} in store"><i class="bi bi-box-arrow-up-right"></i></a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" data-confirm="Delete {{ $product->name }}? This cannot be undone.">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm btn-icon" type="submit" title="Delete" aria-label="Delete {{ $product->name }}"><i class="bi bi-trash3"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="table-empty">No products found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
            <div class="panel-foot">{{ $products->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</x-admin>
