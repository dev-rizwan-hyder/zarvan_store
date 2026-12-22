@php
    $storeName = \App\Models\StoreSetting::getValue('store_name', 'Store');
    $address = \App\Models\StoreSetting::getValue('address', '');
    $email = \App\Models\StoreSetting::getValue('contact_email', '');
    $phone = \App\Models\StoreSetting::getValue('contact_phone', '');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->order_number }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/store.css') }}?v={{ @filemtime(public_path('css/store.css')) }}" rel="stylesheet">
</head>
<body>
    <div class="invoice">
        <div class="no-print d-flex justify-content-between mb-4">
            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to order</a>
            <button class="btn btn-primary btn-sm" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print</button>
        </div>

        <div class="invoice-head">
            <div>
                <div class="wordmark">{{ $storeName }}</div>
                <div class="muted mt-2 small" style="white-space: pre-line;">{{ $address }}</div>
                <div class="muted small">{{ collect([$email, $phone])->filter()->implode(' · ') }}</div>
            </div>
            <div class="meta">
                <h1>Invoice</h1>
                <div class="small"><span class="muted">Number</span> <span class="mono">{{ $order->order_number }}</span></div>
                <div class="small"><span class="muted">Date</span> {{ $order->created_at->format('M d, Y') }}</div>
                <div class="small"><span class="muted">Payment</span> {{ ucfirst($order->payment_status) }} · {{ $order->payment_method === 'cod' ? 'Cash on delivery' : 'Bank transfer' }}</div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-sm-6">
                <div class="eyebrow mb-2">Bill to</div>
                <div>{{ $order->customer_name }}</div>
                <div class="muted small">{{ $order->customer_email }}<br>{{ $order->customer_phone }}</div>
            </div>
            <div class="col-sm-6 mt-3 mt-sm-0">
                <div class="eyebrow mb-2">Ship to</div>
                <div class="small" style="white-space: pre-line;">{{ $order->shipping_address }}</div>
            </div>
        </div>

        @include('storefront.partials.order-items', ['order' => $order])
    </div>
</body>
</html>
