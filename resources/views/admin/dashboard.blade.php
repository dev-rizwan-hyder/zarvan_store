<x-admin title="Dashboard">
    <div class="admin-page-head">
        <div>
            <h1>Dashboard</h1>
            <p>{{ now()->format('l, F j') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">View orders</a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add product</a>
        </div>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">
        <div class="col">
            <div class="stat">
                <div class="stat-label">Revenue <i class="bi bi-cash-stack"></i></div>
                <div class="stat-value">Rs. {{ number_format($totalRevenue, 0) }}</div>
                <div class="stat-foot">Paid orders</div>
            </div>
        </div>
        <div class="col">
            <div class="stat">
                <div class="stat-label">Orders <i class="bi bi-receipt"></i></div>
                <div class="stat-value">{{ number_format($totalOrders) }}</div>
                <div class="stat-foot">All time</div>
            </div>
        </div>
        <div class="col">
            <div class="stat">
                <div class="stat-label">Pending <i class="bi bi-hourglass-split"></i></div>
                <div class="stat-value">{{ number_format($pendingOrders) }}</div>
                <div class="stat-foot">@if($pendingOrders)<a href="{{ route('admin.orders.index', ['status' => 'pending']) }}">Review pending</a>@else Nothing to process @endif</div>
            </div>
        </div>
        <div class="col">
            <div class="stat">
                <div class="stat-label">Products <i class="bi bi-box"></i></div>
                <div class="stat-value">{{ number_format($totalProducts) }}</div>
                <div class="stat-foot">In catalog</div>
            </div>
        </div>
        <div class="col">
            <div class="stat">
                <div class="stat-label">Low stock <i class="bi bi-exclamation-triangle"></i></div>
                <div class="stat-value {{ $lowStock ? 'text-warning' : '' }}">{{ number_format($lowStock) }}</div>
                <div class="stat-foot">5 units or fewer</div>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h2>Recent orders</h2>
            <a href="{{ route('admin.orders.index') }}" class="btn-text">View all</a>
        </div>
        <div class="table-responsive">
            <table class="table table-admin table-hover align-middle">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th class="num">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="primary mono">#{{ $order->order_number }}</a></td>
                            <td>
                                <div class="primary">{{ $order->customer_name }}</div>
                                <div class="sub">{{ $order->customer_email }}</div>
                            </td>
                            <td class="text-nowrap">{{ $order->created_at->format('M d, Y') }}</td>
                            <td><x-status-pill :status="$order->order_status" /></td>
                            <td><x-status-pill :status="$order->payment_status" /></td>
                            <td class="num">Rs. {{ number_format($order->total, 0) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="table-empty">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin>
