<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f6f9;font-family:Inter,Arial,Helvetica,sans-serif;color:#111827;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f4f6f9;padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background-color:#ffffff;border:1px solid #e5e7eb;border-radius:10px;overflow:hidden;">
                    <tr>
                        <td style="background-color:#111827;padding:24px 28px;color:#ffffff;">
                            <div style="font-size:20px;font-weight:700;letter-spacing:0.02em;">{{ $storeName }}</div>
                            <div style="font-size:13px;color:#d1d5db;margin-top:4px;">Order Confirmation</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <h1 style="margin:0 0 8px;font-size:22px;color:#111827;">Thank you for your order, {{ $order->customer_name }}!</h1>
                            <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#4b5563;">
                                We have received your order <strong style="color:#111827;">{{ $order->order_number }}</strong> and are preparing it for dispatch.
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;margin-bottom:22px;">
                                <tr>
                                    <td style="padding:14px 16px;font-size:13px;color:#374151;line-height:1.6;">
                                        <strong>Order #:</strong> {{ $order->order_number }}<br>
                                        <strong>Payment Method:</strong> {{ $order->payment_method === 'bank_transfer' ? 'Alrajhi Bank Transfer' : 'Cash on Delivery' }}<br>
                                        <strong>Status:</strong> {{ ucfirst($order->order_status) }}<br>
                                        <strong>Shipping Address:</strong> {{ $order->shipping_address }}
                                    </td>
                                </tr>
                            </table>

                            @if($order->payment_method === 'bank_transfer')
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;margin-bottom:22px;">
                                    <tr>
                                        <td style="padding:14px 16px;font-size:13px;color:#1e3a8a;line-height:1.6;">
                                            <strong style="display:block;margin-bottom:4px;">Bank Transfer Details (Alrajhi Bank)</strong>
                                            Account Holder: <strong>Faisal khan Sarwar Khan</strong><br>
                                            Account Number: <strong>077010010006088062098</strong><br>
                                            IBAN: <strong>SA48 8000 0856 6080 1806 2098</strong><br>
                                            <span style="color:#1d4ed8;">Please include order number <strong>{{ $order->order_number }}</strong> as your transfer reference.</span>
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;margin-bottom:18px;">
                                <thead>
                                    <tr>
                                        <th align="left" style="padding:10px 0;border-bottom:2px solid #e5e7eb;font-size:12px;text-transform:uppercase;color:#6b7280;">Item</th>
                                        <th align="center" style="padding:10px 8px;border-bottom:2px solid #e5e7eb;font-size:12px;text-transform:uppercase;color:#6b7280;">Qty</th>
                                        <th align="right" style="padding:10px 0;border-bottom:2px solid #e5e7eb;font-size:12px;text-transform:uppercase;color:#6b7280;">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td style="padding:12px 0;border-bottom:1px solid #f3f4f6;font-size:14px;color:#111827;">
                                                <strong>{{ $item->product_name }}</strong>
                                                @if(!empty($item->selected_options) && is_array($item->selected_options))
                                                    <div style="font-size:12px;color:#6b7280;margin-top:2px;">
                                                        @foreach($item->selected_options as $optKey => $optVal)
                                                            {{ $optKey }}: {{ $optVal }}@if(! $loop->last) &middot; @endif
                                                        @endforeach
                                                    </div>
                                                @endif
                                                <div style="font-size:12px;color:#6b7280;">{{ $currency }} {{ number_format((float) $item->unit_price, 0) }} each</div>
                                            </td>
                                            <td align="center" style="padding:12px 8px;border-bottom:1px solid #f3f4f6;font-size:14px;color:#374151;">{{ $item->quantity }}</td>
                                            <td align="right" style="padding:12px 0;border-bottom:1px solid #f3f4f6;font-size:14px;font-weight:600;color:#111827;white-space:nowrap;">{{ $currency }} {{ number_format((float) $item->line_total, 0) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="font-size:14px;color:#374151;margin-bottom:24px;">
                                <tr>
                                    <td style="padding:4px 0;">Subtotal</td>
                                    <td align="right" style="padding:4px 0;">{{ $currency }} {{ number_format((float) $order->subtotal, 0) }}</td>
                                </tr>
                                @if((float) $order->discount > 0)
                                    <tr>
                                        <td style="padding:4px 0;color:#059669;">Discount</td>
                                        <td align="right" style="padding:4px 0;color:#059669;">-{{ $currency }} {{ number_format((float) $order->discount, 0) }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td style="padding:4px 0;">Shipping</td>
                                    <td align="right" style="padding:4px 0;">{{ (float) $order->shipping_fee > 0 ? $currency.' '.number_format((float) $order->shipping_fee, 0) : 'Free' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0 0;border-top:2px solid #111827;font-size:16px;font-weight:700;color:#111827;">Total</td>
                                    <td align="right" style="padding:10px 0 0;border-top:2px solid #111827;font-size:16px;font-weight:700;color:#111827;">{{ $currency }} {{ number_format((float) $order->total, 0) }}</td>
                                </tr>
                            </table>

                            <div style="text-align:center;margin:24px 0 8px;">
                                <a href="{{ route('order.success', $order->order_number) }}" style="display:inline-block;background-color:#2563eb;color:#ffffff;text-decoration:none;font-size:14px;font-weight:600;padding:12px 24px;border-radius:6px;">View Order Details</a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#f9fafb;border-top:1px solid #e5e7eb;padding:18px 28px;font-size:12px;color:#6b7280;text-align:center;line-height:1.6;">
                            Questions? Reply to this email or contact us at <a href="mailto:{{ $contactEmail }}" style="color:#2563eb;text-decoration:none;">{{ $contactEmail }}</a> &middot; {{ $contactPhone }}<br>
                            &copy; {{ date('Y') }} {{ $storeName }}. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
