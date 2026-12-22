@php $category = $category ?? null; @endphp
<x-admin :title="$category ? 'Edit category' : 'Add category'">
    <div class="admin-page-head">
        <div>
            <a href="{{ route('admin.categories.index') }}" class="back"><i class="bi bi-arrow-left"></i> Categories</a>
            <h1>{{ $category ? $category->name : 'Add category' }}</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8">
            <form action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="panel">
                @csrf
                @if($category) @method('PUT') @endif
                <div class="form-section">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label" for="name">Name <span class="req">*</span></label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category?->name ?? '') }}" required>
                            <div class="form-hint mt-1">The URL slug is generated from the name.</div>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label" for="parent_id">Parent</label>
                            <select name="parent_id" id="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                                <option value="">None (top level)</option>
                                @foreach($parents as $parent)
                                    @continue($category && $parent->id === $category->id)
                                    <option value="{{ $parent->id }}" @selected((string) old('parent_id', $category?->parent_id) === (string) $parent->id)>{{ $parent->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-section">
                    <h2 class="form-section-title">Image</h2>
                    <p class="form-section-desc">Used on the homepage category tiles. Square images work best.</p>
                    <div class="d-flex align-items-center gap-3">
                        @if($category?->image)
                            <img src="{{ \App\Support\Media::url($category->image) }}" onerror="this.remove()" class="preview-img" alt="Current image">
                        @endif
                        <input type="file" name="image" class="form-control form-control-sm @error('image') is-invalid @enderror" accept="image/*" aria-label="Image">
                    </div>
                </div>
                <div class="form-section">
                    <div class="form-check form-switch">
                        <input type="hidden" name="is_active" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1" @checked(old('is_active', $category?->is_active ?? true))>
                        <label class="form-check-label" for="is_active">Visible in store</label>
                    </div>
                </div>
                <div class="form-actions">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-sm">Cancel</a>
                    <button class="btn btn-primary btn-sm" type="submit">{{ $category ? 'Save changes' : 'Create category' }}</button>
                </div>
            </form>
        </div>
    </div>
</x-admin>
