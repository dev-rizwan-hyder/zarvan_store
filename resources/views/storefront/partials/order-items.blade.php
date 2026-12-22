{{-- @param \App\Models\Order $order --}}
<div class="table-responsive">
    <table class="line-items">
        <thead>
            <tr>
                <th>Item</th>
                <th class="text-end">Price</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                @php $opts = is_array($item->selected_options) ? array_filter($item->selected_options, fn ($v) => $v !== null && $v !== '') : []; @endphp
                <tr>
                    <td>
                        <div class="fw-medium">{{ $item->product_name }}</div>
                        @if($opts)
                            <div class="opts">{{ collect($opts)->map(fn ($v, $k) => $k.': '.(is_array($v) ? implode(', ', $v) : $v))->implode(' / ') }}</div>
                        @endif
                    </td>
                    <td class="text-end">Rs. {{ number_format($item->unit_price, 0) }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-end">Rs. {{ number_format($item->line_total, 0) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-end text-muted">Subtotal</td>
                <td class="text-end">Rs. {{ number_format($order->subtotal, 0) }}</td>
            </tr>
            @if((float) $order->discount > 0)
                <tr>
                    <td colspan="3" class="text-end text-muted">Discount</td>
                    <td class="text-end text-success">−Rs. {{ number_format($order->discount, 0) }}</td>
                </tr>
            @endif
            <tr>
                <td colspan="3" class="text-end text-muted">Shipping</td>
                <td class="text-end">Rs. {{ number_format($order->shipping_fee, 0) }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-end fw-semibold">Total</td>
                <td class="text-end fw-semibold">Rs. {{ number_format($order->total, 0) }}</td>
            </tr>
        </tfoot>
    </table>
</div>
