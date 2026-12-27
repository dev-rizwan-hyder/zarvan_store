<x-admin :title="$customer->name">
    <div class="admin-page-head">
        <div>
            <a href="{{ route('admin.customers.index') }}" class="back"><i class="bi bi-arrow-left"></i>Customers</a>
            <h1>{{ $customer->name }}</h1>
            <p>Joined {{ $customer->created_at->format('M d, Y') }}</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="panel">
                <div class="panel-head"><h2>Profile</h2></div>
                <div class="panel-body">
                    <dl class="kv" style="grid-template-columns: 1fr;">
                        <div><dt>Email</dt><dd><a href="mailto:{{ $customer->email }}" class="link-underline">{{ $customer->email }}</a></dd></div>
                        <div><dt>Phone</dt><dd>{{ $customer->phone ?: '—' }}</dd></div>
                        <div><dt>Address</dt><dd style="white-space: pre-line;">{{ $customer->address ?: '—' }}</dd></div>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="panel">
                <div class="panel-head">
                    <h2>Orders</h2>
                    <span class="sub small text-muted num">{{ number_format($orders->total()) }} total</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-admin table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th class="num">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td><a href="{{ route('admin.orders.show', $order) }}" class="primary mono">#{{ $order->order_number }}</a></td>
                                    <td>{{ $order->created_at->format('M d, Y') }}</td>
                                    <td><x-status-pill :status="$order->order_status" /></td>
                                    <td><x-status-pill :status="$order->payment_status" /></td>
                                    <td class="num">SAR {{ number_format($order->total, 0) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="table-empty">No orders placed yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($orders->hasPages())
                    <div class="panel-foot">{{ $orders->links('pagination::bootstrap-5') }}</div>
                @endif
            </div>
        </div>
    </div>
</x-admin>
