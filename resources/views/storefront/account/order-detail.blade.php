<x-layout :title="'Order #'.$order->order_number">
    <div class="container pb-5">
        <div class="page-head">
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('account.orders') }}">Orders</a></li>
                    <li class="breadcrumb-item active" aria-current="page">#{{ $order->order_number }}</li>
                </ol>
            </nav>
            <div class="d-flex flex-wrap align-items-center gap-3">
                <h1 class="mono" style="font-family: var(--f-display);">Order #{{ $order->order_number }}</h1>
                <x-status-pill :status="$order->order_status" />
            </div>
            <p>Placed {{ $order->created_at->format('M d, Y \a\t g:i A') }}</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="panel">
                    <div class="panel-head"><h2>Items</h2></div>
                    <div class="panel-body flush">
                        @include('storefront.partials.order-items', ['order' => $order])
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="panel">
                    <div class="panel-head"><h2>Details</h2></div>
                    <div class="panel-body">
                        <dl class="kv" style="grid-template-columns: 1fr;">
                            <div><dt>Payment</dt><dd><x-status-pill :status="$order->payment_status" /> <span class="ms-1">{{ $order->payment_method === 'cod' ? 'Cash on delivery' : ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span></dd></div>
                            <div><dt>Contact</dt><dd>{{ $order->customer_email }}<br>{{ $order->customer_phone }}</dd></div>
                            <div><dt>Ship to</dt><dd style="white-space: pre-line;">{{ $order->customer_name }}
{{ $order->shipping_address }}</dd></div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
