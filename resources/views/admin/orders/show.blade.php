<x-admin :title="'Order #'.$order->order_number">
    <div class="admin-page-head">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="back"><i class="bi bi-arrow-left"></i> Orders</a>
            <div class="d-flex align-items-center flex-wrap gap-2">
                <h1 class="mono" style="font-family: var(--f-display);">#{{ $order->order_number }}</h1>
                <x-status-pill :status="$order->order_status" />
                <x-status-pill :status="$order->payment_status" />
            </div>
            <p>Placed {{ $order->created_at->format('M d, Y \a\t g:i A') }}</p>
        </div>
        <a href="{{ route('admin.orders.invoice', $order) }}" class="btn btn-outline-secondary btn-sm" target="_blank" rel="noopener"><i class="bi bi-printer me-1"></i>Invoice</a>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="panel">
                <div class="panel-head"><h2>Items</h2><span class="sub small text-muted num">{{ $order->items->sum('quantity') }} units</span></div>
                <div class="panel-body flush">
                    @include('storefront.partials.order-items', ['order' => $order])
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="panel">
                <div class="panel-head"><h2>Update status</h2></div>
                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="panel-body">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="order_status">Fulfilment</label>
                        <select name="order_status" id="order_status" class="form-select form-select-sm">
                            @foreach(['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $s)
                                <option value="{{ $s }}" @selected($order->order_status === $s)>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                        <div class="form-hint mt-1">Cancelling returns item quantities to stock.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="payment_status">Payment</label>
                        <select name="payment_status" id="payment_status" class="form-select form-select-sm">
                            @foreach(['unpaid', 'paid', 'refunded'] as $s)
                                <option value="{{ $s }}" @selected($order->payment_status === $s)>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-primary btn-sm w-100" type="submit">Save</button>
                </form>
            </div>

            <div class="panel">
                <div class="panel-head"><h2>Customer</h2></div>
                <div class="panel-body">
                    <dl class="kv" style="grid-template-columns: 1fr;">
                        <div><dt>Contact</dt><dd>{{ $order->customer_name }}<br><a href="mailto:{{ $order->customer_email }}" class="link-underline">{{ $order->customer_email }}</a><br>{{ $order->customer_phone }}</dd></div>
                        <div><dt>Shipping address</dt><dd style="white-space: pre-line;">{{ $order->shipping_address }}</dd></div>
                        <div><dt>Payment method</dt><dd>{{ $order->payment_method === 'cod' ? 'Cash on delivery' : 'Bank transfer' }}</dd></div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</x-admin>
