<x-admin title="Coupons">
    <div class="admin-page-head">
        <div>
            <h1>Coupons</h1>
            <p class="num">{{ number_format($coupons->total()) }} total</p>
        </div>
        <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add coupon</a>
    </div>

    <div class="panel">
        <div class="table-responsive">
            <table class="table table-admin table-hover align-middle">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Discount</th>
                        <th class="num">Min. order</th>
                        <th class="num">Uses</th>
                        <th>Expires</th>
                        <th>Status</th>
                        <th class="text-end"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coupons as $coupon)
                        @php
                            $expired = $coupon->expires_at && $coupon->expires_at->isPast();
                            $exhausted = $coupon->max_uses && $coupon->used_count >= $coupon->max_uses;
                            [$st, $lbl] = ! $coupon->is_active ? ['inactive', 'Inactive'] : ($expired ? ['expired', 'Expired'] : ($exhausted ? ['inactive', 'Used up'] : ['active', 'Active']));
                        @endphp
                        <tr>
                            <td><a href="{{ route('admin.coupons.edit', $coupon) }}" class="primary mono">{{ $coupon->code }}</a></td>
                            <td class="num text-start">{{ $coupon->type === 'percent' ? rtrim(rtrim(number_format($coupon->value, 2), '0'), '.').'% off' : 'Rs. '.number_format($coupon->value, 0).' off' }}</td>
                            <td class="num">{{ (float) $coupon->min_order > 0 ? 'Rs. '.number_format($coupon->min_order, 0) : '—' }}</td>
                            <td class="num">{{ $coupon->used_count }}<span class="text-muted">{{ $coupon->max_uses ? ' / '.$coupon->max_uses : '' }}</span></td>
                            <td class="text-nowrap">{{ $coupon->expires_at ? $coupon->expires_at->format('M d, Y') : '—' }}</td>
                            <td><x-status-pill :status="$st" :label="$lbl" /></td>
                            <td class="text-end">
                                <div class="row-actions">
                                    <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
                                    <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" data-confirm="Delete coupon {{ $coupon->code }}?">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm btn-icon" type="submit" aria-label="Delete {{ $coupon->code }}"><i class="bi bi-trash3"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="table-empty">No coupons yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($coupons->hasPages())
            <div class="panel-foot">{{ $coupons->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</x-admin>
