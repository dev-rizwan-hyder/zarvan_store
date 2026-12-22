@php $coupon = $coupon ?? null; @endphp
<x-admin :title="$coupon ? 'Edit coupon' : 'Add coupon'">
    <div class="admin-page-head">
        <div>
            <a href="{{ route('admin.coupons.index') }}" class="back"><i class="bi bi-arrow-left"></i> Coupons</a>
            <h1>{{ $coupon ? $coupon->code : 'Add coupon' }}</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8">
            <form action="{{ $coupon ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}" method="POST" class="panel">
                @csrf
                @if($coupon) @method('PUT') @endif
                <div class="form-section">
                    <h2 class="form-section-title">Discount</h2>
                    <p class="form-section-desc">Codes are saved in uppercase.</p>
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label" for="code">Code <span class="req">*</span></label>
                            <input type="text" name="code" id="code" class="form-control mono text-uppercase @error('code') is-invalid @enderror" value="{{ old('code', $coupon?->code ?? '') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="type">Type <span class="req">*</span></label>
                            @php $type = old('type', $coupon?->type ?? 'fixed'); @endphp
                            <select name="type" id="type" class="form-select" required>
                                <option value="fixed" @selected($type === 'fixed')>Fixed amount ($)</option>
                                <option value="percent" @selected($type === 'percent')>Percentage (%)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="value">Value <span class="req">*</span></label>
                            <input type="number" step="0.01" min="0" name="value" id="value" class="form-control num @error('value') is-invalid @enderror" value="{{ old('value', $coupon?->value ?? '') }}" required>
                        </div>
                    </div>
                </div>
                <div class="form-section">
                    <h2 class="form-section-title">Limits</h2>
                    <p class="form-section-desc">Leave empty for no limit.</p>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label" for="min_order">Minimum order</label>
                            <div class="input-group">
                                <span class="input-group-text">Rs.</span>
                                <input type="number" step="0.01" min="0" name="min_order" id="min_order" class="form-control num @error('min_order') is-invalid @enderror" value="{{ old('min_order', $coupon?->min_order ?? 0) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="max_uses">Max uses</label>
                            <input type="number" min="1" name="max_uses" id="max_uses" class="form-control num @error('max_uses') is-invalid @enderror" value="{{ old('max_uses', $coupon?->max_uses ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="expires_at">Expires</label>
                            <input type="datetime-local" name="expires_at" id="expires_at" class="form-control @error('expires_at') is-invalid @enderror" value="{{ old('expires_at', $coupon?->expires_at?->format('Y-m-d\TH:i') ?? '') }}">
                        </div>
                    </div>
                </div>
                <div class="form-section">
                    <div class="form-check form-switch">
                        <input type="hidden" name="is_active" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1" @checked(old('is_active', $coupon?->is_active ?? true))>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                    @if($coupon)
                        <div class="form-hint mt-2 num">Used {{ $coupon->used_count }} {{ \Illuminate\Support\Str::plural('time', $coupon->used_count) }}.</div>
                    @endif
                </div>
                <div class="form-actions">
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary btn-sm">Cancel</a>
                    <button class="btn btn-primary btn-sm" type="submit">{{ $coupon ? 'Save changes' : 'Create coupon' }}</button>
                </div>
            </form>
        </div>
    </div>
</x-admin>
