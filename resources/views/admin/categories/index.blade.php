<x-admin title="Categories">
    <div class="admin-page-head">
        <div>
            <h1>Categories</h1>
            <p class="num">{{ $categories->count() }} top-level, {{ $categories->sum(fn ($c) => $c->children->count()) }} subcategories</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add category</a>
    </div>

    <div class="panel">
        <div class="table-responsive">
            <table class="table table-admin table-hover align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th class="num">Products</th>
                        <th>Status</th>
                        <th class="text-end"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $root)
                        @foreach(collect([$root])->concat($root->children) as $category)
                            @php $isChild = $category->id !== $root->id; @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3" style="{{ $isChild ? 'padding-left: 28px;' : '' }}">
                                        @if($isChild)<i class="bi bi-arrow-return-right text-muted small"></i>@endif
                                        <span class="thumb-sm">
                                            @if($category->image)
                                                <img src="{{ \App\Support\Media::url($category->image) }}" alt="" onerror="this.remove()">
                                            @endif
                                            <span class="media-fallback"><i class="bi bi-folder2"></i></span>
                                        </span>
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="primary">{{ $category->name }}</a>
                                    </div>
                                </td>
                                <td><code>{{ $category->slug }}</code></td>
                                <td class="num">{{ $category->products()->count() }}</td>
                                <td>
                                    <form action="{{ route('admin.categories.toggle', $category) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="pill-btn" type="submit" title="Click to {{ $category->is_active ? 'deactivate' : 'activate' }}">
                                            <x-status-pill :status="$category->is_active ? 'active' : 'inactive'" :label="$category->is_active ? 'Active' : 'Inactive'" />
                                        </button>
                                    </form>
                                </td>
                                <td class="text-end">
                                    <div class="row-actions">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" data-confirm="Delete {{ $category->name }}?">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm btn-icon" type="submit" aria-label="Delete {{ $category->name }}"><i class="bi bi-trash3"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @empty
                        <tr><td colspan="5" class="table-empty">No categories yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin>
