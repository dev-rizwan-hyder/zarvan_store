<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Order Received</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f6f9;font-family:Inter,Arial,Helvetica,sans-serif;color:#111827;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f4f6f9;padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background-color:#ffffff;border:1px solid #e5e7eb;border-radius:10px;overflow:hidden;">
                    <tr>
                        <td style="background-color:#111827;padding:22px 28px;color:#ffffff;">
                            <div style="font-size:12px;text-transform:uppercase;letter-spacing:0.08em;color:#fbbf24;font-weight:700;">New Order Alert</div>
                            <div style="font-size:20px;font-weight:700;margin-top:4px;">{{ $order->order_number }} &middot; {{ $currency }} {{ number_format((float) $order->total, 0) }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:26px 28px;">
                            <p style="margin:0 0 18px;font-size:14px;color:#374151;line-height:1.5;">
                                A new order was just placed on <strong>{{ $storeName }}</strong>.
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;margin-bottom:20px;">
                                <tr>
                                    <td style="padding:14px 16px;font-size:13px;color:#111827;line-height:1.7;">
                                        <strong>Customer:</strong> {{ $order->customer_name }}<br>
                                        <strong>Email:</strong> <a href="mailto:{{ $order->customer_email }}" style="color:#2563eb;text-decoration:none;">{{ $order->customer_email }}</a><br>
                                        <strong>Phone:</strong> {{ $order->customer_phone }}<br>
                                        <strong>Address:</strong> {{ $order->shipping_address }}<br>
                                        <strong>Payment Method:</strong> {{ $order->payment_method === 'bank_transfer' ? 'Alrajhi Bank Transfer' : 'Cash on Delivery' }}
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;margin-bottom:16px;">
                                <thead>
                                    <tr>
                                        <th align="left" style="padding:8px 0;border-bottom:2px solid #e5e7eb;font-size:12px;text-transform:uppercase;color:#6b7280;">Item</th>
                                        <th align="center" style="padding:8px;border-bottom:2px solid #e5e7eb;font-size:12px;text-transform:uppercase;color:#6b7280;">Qty</th>
                                        <th align="right" style="padding:8px 0;border-bottom:2px solid #e5e7eb;font-size:12px;text-transform:uppercase;color:#6b7280;">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td style="padding:10px 0;border-bottom:1px solid #f3f4f6;font-size:14px;color:#111827;">
                                                <strong>{{ $item->product_name }}</strong>
                                                @if(!empty($item->selected_options) && is_array($item->selected_options))
                                                    <div style="font-size:12px;color:#6b7280;">
                                                        @foreach($item->selected_options as $optKey => $optVal)
                                                            {{ $optKey }}: {{ $optVal }}@if(! $loop->last) &middot; @endif
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </td>
                                            <td align="center" style="padding:10px 8px;border-bottom:1px solid #f3f4f6;font-size:14px;">{{ $item->quantity }}</td>
                                            <td align="right" style="padding:10px 0;border-bottom:1px solid #f3f4f6;font-size:14px;font-weight:600;white-space:nowrap;">{{ $currency }} {{ number_format((float) $item->line_total, 0) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="font-size:14px;color:#374151;margin-bottom:22px;">
                                <tr>
                                    <td style="padding:3px 0;">Subtotal</td>
                                    <td align="right" style="padding:3px 0;">{{ $currency }} {{ number_format((float) $order->subtotal, 0) }}</td>
                                </tr>
                                @if((float) $order->discount > 0)
                                    <tr>
                                        <td style="padding:3px 0;color:#059669;">Discount</td>
                                        <td align="right" style="padding:3px 0;color:#059669;">-{{ $currency }} {{ number_format((float) $order->discount, 0) }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td style="padding:3px 0;">Shipping</td>
                                    <td align="right" style="padding:3px 0;">{{ (float) $order->shipping_fee > 0 ? $currency.' '.number_format((float) $order->shipping_fee, 0) : 'Free' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0 0;border-top:2px solid #111827;font-size:16px;font-weight:700;color:#111827;">Total</td>
                                    <td align="right" style="padding:8px 0 0;border-top:2px solid #111827;font-size:16px;font-weight:700;color:#111827;">{{ $currency }} {{ number_format((float) $order->total, 0) }}</td>
                                </tr>
                            </table>

                            <div style="text-align:center;">
                                <a href="{{ route('admin.orders.show', $order) }}" style="display:inline-block;background-color:#111827;color:#ffffff;text-decoration:none;font-size:14px;font-weight:600;padding:12px 24px;border-radius:6px;">Open Order in Admin</a>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
