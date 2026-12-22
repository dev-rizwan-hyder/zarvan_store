<x-admin title="Orders">
    @php
        $statuses = ['pending' => 'Pending', 'processing' => 'Processing', 'shipped' => 'Shipped', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'];
        $current = request('status');
    @endphp
    <div class="admin-page-head">
        <div>
            <h1>Orders</h1>
            <p class="num">{{ number_format($orders->total()) }} {{ $current ? strtolower($statuses[$current] ?? $current) : 'total' }}</p>
        </div>
    </div>

    <div class="panel">
        <div class="filter-bar">
            <ul class="nav nav-underline small" style="--bs-nav-link-color: var(--c-muted); --bs-nav-link-hover-color: var(--c-ink); --bs-nav-underline-link-active-color: var(--c-ink); --bs-nav-underline-gap: 1.25rem;">
                <li class="nav-item"><a class="nav-link {{ ! $current ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">All</a></li>
                @foreach($statuses as $val => $lbl)
                    <li class="nav-item"><a class="nav-link {{ $current === $val ? 'active' : '' }}" href="{{ route('admin.orders.index', ['status' => $val]) }}">{{ $lbl }}</a></li>
                @endforeach
            </ul>
        </div>

        <div class="table-responsive">
            <table class="table table-admin table-hover align-middle">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th class="num">Total</th>
                        <th class="text-end"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="primary mono">#{{ $order->order_number }}</a></td>
                            <td class="text-nowrap">{{ $order->created_at->format('M d, Y') }}<div class="sub">{{ $order->created_at->format('g:i A') }}</div></td>
                            <td>
                                <div class="primary">{{ $order->customer_name }}</div>
                                <div class="sub">{{ $order->customer_email }}</div>
                            </td>
                            <td><x-status-pill :status="$order->order_status" /></td>
                            <td>
                                <x-status-pill :status="$order->payment_status" />
                                <div class="sub mt-1">{{ $order->payment_method === 'cod' ? 'COD' : 'Bank transfer' }}</div>
                            </td>
                            <td class="num fw-medium">Rs. {{ number_format($order->total, 0) }}</td>
                            <td class="text-end"><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-secondary btn-sm">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="table-empty">No orders found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="panel-foot">{{ $orders->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</x-admin>
