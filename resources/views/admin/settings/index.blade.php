<x-admin title="Settings">
    <div class="admin-page-head">
        <div>
            <h1>Store settings</h1>
            <p>Shown across the storefront, checkout and invoices.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8">
            <form action="{{ route('admin.settings.update') }}" method="POST" class="panel">
                @csrf
                <div class="form-section">
                    <h2 class="form-section-title">General</h2>
                    <p class="form-section-desc">Store name appears in the header, footer and browser tab.</p>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label" for="store_name">Store name <span class="req">*</span></label>
                            <input type="text" name="store_name" id="store_name" class="form-control @error('store_name') is-invalid @enderror" value="{{ old('store_name', $settings['store_name'] ?? 'ZARVAN') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="currency_symbol">Currency symbol <span class="req">*</span></label>
                            <input type="text" name="currency_symbol" id="currency_symbol" class="form-control @error('currency_symbol') is-invalid @enderror" value="{{ old('currency_symbol', $settings['currency_symbol'] ?? '$') }}" required>
                        </div>
                    </div>
                </div>
                <div class="form-section">
                    <h2 class="form-section-title">Shipping</h2>
                    <p class="form-section-desc">A flat fee added to every order. Set to 0 for free shipping.</p>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label" for="shipping_fee">Flat shipping fee <span class="req">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rs.</span>
                                <input type="number" step="0.01" min="0" name="shipping_fee" id="shipping_fee" class="form-control num @error('shipping_fee') is-invalid @enderror" value="{{ old('shipping_fee', $settings['shipping_fee'] ?? 0) }}" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-section">
                    <h2 class="form-section-title">Contact</h2>
                    <p class="form-section-desc">Shown in the footer and on invoices.</p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="contact_email">Email</label>
                            <input type="email" name="contact_email" id="contact_email" class="form-control @error('contact_email') is-invalid @enderror" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="contact_phone">Phone</label>
                            <input type="text" name="contact_phone" id="contact_phone" class="form-control @error('contact_phone') is-invalid @enderror" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="address">Address</label>
                            <textarea name="address" id="address" class="form-control" rows="3">{{ old('address', $settings['address'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="form-actions">
                    <button class="btn btn-primary btn-sm" type="submit">Save settings</button>
                </div>
            </form>
        </div>
    </div>
</x-admin>
