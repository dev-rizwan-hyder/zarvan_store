@php
    $product = $product ?? null;
    $attrs = old('attributes', $product?->attributes ?? []);
    $attrs = is_array($attrs) ? $attrs : [];
    $optionPrices = old('option_prices', $product?->option_prices ?? []);
    $optionPrices = is_array($optionPrices) ? $optionPrices : [];
@endphp
<x-admin :title="$product ? 'Edit product' : 'Add product'">
    <div class="admin-page-head">
        <div>
            <a href="{{ route('admin.products.index') }}" class="back"><i class="bi bi-arrow-left"></i> Products</a>
            <h1>{{ $product ? $product->name : 'Add product' }}</h1>
        </div>
        @if($product)
            <a href="{{ route('product', $product->slug) }}" class="btn btn-outline-secondary btn-sm" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-1"></i>View in store</a>
        @endif
    </div>

    <form action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
        @csrf
        @if($product) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="panel">
                    <div class="form-section">
                        <h2 class="form-section-title">Details</h2>
                        <p class="form-section-desc">Name, identifiers and the description shown on the product page.</p>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label" for="name">Name <span class="req">*</span></label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product?->name ?? '') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="sku">SKU <span class="req">*</span></label>
                                <input type="text" name="sku" id="sku" class="form-control mono @error('sku') is-invalid @enderror" value="{{ old('sku', $product?->sku ?? '') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="slug">URL slug <span class="req">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">/product/</span>
                                    <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $product?->slug ?? '') }}" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="description">Description</label>
                                <textarea name="description" id="description" class="form-control" rows="5">{{ old('description', $product?->description ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h2 class="form-section-title">Pricing &amp; inventory</h2>
                        <p class="form-section-desc">Leave sale price empty when the product is not discounted.</p>
                        <div class="row g-3">
                            <div class="col-sm-4">
                                <label class="form-label" for="price">Price <span class="req">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">SAR</span>
                                    <input type="number" name="price" id="price" step="0.01" min="0" class="form-control num @error('price') is-invalid @enderror" value="{{ old('price', $product?->price ?? '') }}" required>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label" for="sale_price">Sale price</label>
                                <div class="input-group">
                                    <span class="input-group-text">SAR</span>
                                    <input type="number" name="sale_price" id="sale_price" step="0.01" min="0" class="form-control num @error('sale_price') is-invalid @enderror" value="{{ old('sale_price', $product?->sale_price ?? '') }}">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label" for="stock">Stock <span class="req">*</span></label>
                                <input type="number" name="stock" id="stock" min="0" class="form-control num @error('stock') is-invalid @enderror" value="{{ old('stock', $product?->stock ?? 0) }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-section" data-attr-builder>
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <h2 class="form-section-title">Options</h2>
                                <p class="form-section-desc">Shown as selectable buttons on the product page, e.g. Size: S, M, L.</p>
                            </div>
                            <button type="button" class="btn btn-outline-secondary btn-sm text-nowrap" data-attr-add><i class="bi bi-plus-lg me-1"></i>Add option</button>
                        </div>
                        <div data-attr-rows>
                            @foreach($attrs as $key => $values)
                                <div class="attr-row">
                                    <input type="text" class="form-control form-control-sm" placeholder="Option name" value="{{ $key }}" data-attr-key aria-label="Option name">
                                    <input type="text" class="form-control form-control-sm" placeholder="Values, comma separated" value="{{ is_array($values) ? implode(', ', $values) : $values }}" data-attr-values aria-label="Option values">
                                    <button type="button" class="btn btn-outline-secondary btn-sm btn-icon" data-attr-remove aria-label="Remove option"><i class="bi bi-x-lg"></i></button>
                                </div>
                            @endforeach
                        </div>
                        <template>
                            <div class="attr-row">
                                <input type="text" class="form-control form-control-sm" placeholder="Option name" data-attr-key aria-label="Option name">
                                <input type="text" class="form-control form-control-sm" placeholder="Values, comma separated" data-attr-values aria-label="Option values">
                                <button type="button" class="btn btn-outline-secondary btn-sm btn-icon" data-attr-remove aria-label="Remove option"><i class="bi bi-x-lg"></i></button>
                            </div>
                        </template>

                        <div class="mt-4 pt-3 border-top d-none" data-option-prices-wrap data-option-prices='@json($optionPrices)'>
                            <h3 class="h6 fw-semibold mb-1">Option prices (optional)</h3>
                            <p class="form-section-desc mb-3">Set a separate price for each combination. Leave blank to use the base price above.</p>
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Option combination</th>
                                            <th style="width: 170px;">Price (SAR)</th>
                                            <th style="width: 170px;">Sale price (SAR)</th>
                                        </tr>
                                    </thead>
                                    <tbody data-option-prices-body></tbody>
                                </table>
                            </div>
                            <p class="small text-muted mt-2 mb-0 d-none" data-option-prices-cap>Showing the first 100 combinations.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="panel">
                    <div class="form-section">
                        <h2 class="form-section-title">Status</h2>
                        <div class="form-check form-switch mt-2">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1" @checked(old('is_active', $product?->is_active ?? true))>
                            <label class="form-check-label" for="is_active">Visible in store</label>
                        </div>
                    </div>
                    <div class="form-section">
                        <h2 class="form-section-title">Category <span class="req">*</span></h2>
                        <select name="category_id" class="form-select mt-2 @error('category_id') is-invalid @enderror" required aria-label="Category">
                            <option value="">Select a category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected((string) old('category_id', $product?->category_id) === (string) $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-section">
                        <h2 class="form-section-title">Thumbnail</h2>
                        <p class="form-section-desc">Main image on cards and the product page. Max 2 MB.</p>
                        @if($product?->thumbnail)
                            <img src="{{ \App\Support\Media::url($product->thumbnail) }}" onerror="this.remove()" class="preview-img mb-2" alt="Current thumbnail">
                        @endif
                        <input type="file" name="thumbnail" class="form-control form-control-sm @error('thumbnail') is-invalid @enderror" accept="image/*" aria-label="Thumbnail">
                    </div>
                    <div class="form-section">
                        <h2 class="form-section-title">Gallery</h2>
                        <p class="form-section-desc">Additional images. New uploads are added to the gallery.</p>
                        <input type="file" name="images[]" class="form-control form-control-sm" accept="image/*" multiple aria-label="Gallery images">
                        @if($product && $product->images->count())
                            <ul class="gallery-list">
                                @foreach($product->images as $img)
                                    <li>
                                        <img src="{{ \App\Support\Media::url($img->path) }}" alt="" onerror="this.style.visibility='hidden'">
                                        <button type="submit" form="delete-image-{{ $img->id }}" title="Remove image" aria-label="Remove image"><i class="bi bi-x-lg"></i></button>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pb-4">
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button class="btn btn-primary" type="submit">{{ $product ? 'Save changes' : 'Create product' }}</button>
        </div>
    </form>

    {{-- Image removal forms live outside the product form (forms cannot be nested). --}}
    @if($product)
        @foreach($product->images as $img)
            <form id="delete-image-{{ $img->id }}" action="{{ route('admin.products.images.destroy', [$product, $img]) }}" method="POST" class="d-none" data-confirm="Remove this image?">
                @csrf
            </form>
        @endforeach
    @endif
</x-admin>
