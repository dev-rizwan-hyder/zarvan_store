<x-layout title="Order confirmed">
    <div class="container pb-5">
        <div class="confirm-head">
            <span class="check"><i class="bi bi-check2"></i></span>
            <div class="eyebrow mb-2">Order <span class="mono">#{{ $order->order_number }}</span></div>
            <h1>Thank you, {{ \Illuminate\Support\Str::of($order->customer_name)->before(' ') }}.</h1>
            <p class="text-muted mb-0">Your order has been received. Keep your order number for reference.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="panel">
                    <div class="panel-head"><h2>Order details</h2><span class="small text-muted">{{ $order->created_at->format('M d, Y · g:i A') }}</span></div>
                    <div class="panel-body">
                        <dl class="kv">
                            <div><dt>Status</dt><dd><x-status-pill :status="$order->order_status" /></dd></div>
                            <div><dt>Payment</dt><dd><x-status-pill :status="$order->payment_status" /></dd></div>
                            <div><dt>Method</dt><dd>{{ $order->payment_method === 'cod' ? 'Cash on delivery' : ucfirst(str_replace('_', ' ', $order->payment_method)) }}</dd></div>
                            <div><dt>Contact</dt><dd>{{ $order->customer_phone }}</dd></div>
                        </dl>
                        <hr class="my-4">
                        <dl class="kv">
                            <div><dt>Ship to</dt><dd style="white-space: pre-line;">{{ $order->customer_name }}
{{ $order->shipping_address }}</dd></div>
                        </dl>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head"><h2>Items</h2></div>
                    <div class="panel-body flush">
                        @include('storefront.partials.order-items', ['order' => $order])
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="summary summary-sticky">
                    <h2>What's next</h2>
                    <p class="small text-muted">We'll prepare your order and update its status as it ships.</p>
                    <a href="{{ route('shop') }}" class="btn btn-primary w-100 mb-2">Continue Shopping</a>
                    @auth
                        <a href="{{ route('account.orders') }}" class="btn btn-outline-secondary w-100">View My Orders</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-layout>
