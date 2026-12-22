<x-layout title="My orders">
    <div class="container pb-5">
        <div class="page-head d-flex justify-content-between align-items-end flex-wrap gap-2">
            <div>
                <div class="eyebrow mb-1">Account</div>
                <h1>Order history</h1>
            </div>
            <a href="{{ route('shop') }}" class="link-underline small">Continue shopping</a>
        </div>

        @if($orders->count())
            <div class="panel">
                <div class="table-responsive">
                    <table class="table table-admin table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th class="text-end">Total</th>
                                <th class="text-end"><span class="visually-hidden">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td><a href="{{ route('account.order.show', $order) }}" class="primary mono">#{{ $order->order_number }}</a></td>
                                    <td>{{ $order->created_at->format('M d, Y') }}</td>
                                    <td><x-status-pill :status="$order->order_status" /></td>
                                    <td><x-status-pill :status="$order->payment_status" /></td>
                                    <td class="text-end">Rs. {{ number_format($order->total, 0) }}</td>
                                    <td class="text-end"><a href="{{ route('account.order.show', $order) }}" class="btn btn-outline-secondary btn-sm">View</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @if($orders->hasPages())
                <div class="pagination-wrap">{{ $orders->links('pagination::bootstrap-5') }}</div>
            @endif
        @else
            <div class="empty-state">
                <i class="bi bi-receipt"></i>
                <h2>No orders yet</h2>
                <p>When you place an order, it will appear here.</p>
                <a href="{{ route('shop') }}" class="btn btn-primary">Start Shopping</a>
            </div>
        @endif
    </div>
</x-layout>
