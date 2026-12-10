<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $headline }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f7f6;font-family:Arial,Helvetica,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f7f6;padding:30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff;border-radius:8px;overflow:hidden;max-width:600px;">
                    <tr>
                        <td style="background-color:#aa1f25;padding:28px 32px;text-align:center;">
                            <h1 style="color:#ffffff;margin:0;font-size:22px;font-weight:700;">Trinity Mabati Factory</h1>
                            <p style="color:#ffffff;margin:6px 0 0;font-size:13px;">{{ $headline }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="color:#374151;font-size:15px;line-height:1.7;margin:0 0 20px;">{{ $summary }}</p>
                            <table width="100%" cellpadding="5" cellspacing="0" style="background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;margin-bottom:20px;">
                                <tr><td style="font-size:14px;color:#6b7280;width:120px;">Order</td><td style="font-size:14px;color:#111827;font-weight:600;">{{ $order->order_code }}</td></tr>
                                <tr><td style="font-size:14px;color:#6b7280;">Customer</td><td style="font-size:14px;color:#111827;">{{ trim(($order->user->first_name ?? '') . ' ' . ($order->user->last_name ?? '')) ?: 'Customer' }}</td></tr>
                                <tr><td style="font-size:14px;color:#6b7280;">Email</td><td style="font-size:14px;color:#111827;">{{ $order->user->email ?? '-' }}</td></tr>
                                <tr><td style="font-size:14px;color:#6b7280;">Phone</td><td style="font-size:14px;color:#111827;">{{ $order->phone ?: '-' }}</td></tr>
                                <tr><td style="font-size:14px;color:#6b7280;">Total</td><td style="font-size:14px;color:#111827;">KES {{ number_format((float) $order->total, 2) }}</td></tr>
                                <tr><td style="font-size:14px;color:#6b7280;">Payment</td><td style="font-size:14px;color:#111827;">{{ ucfirst(str_replace('_', ' ', $order->payment_status ?? 'pending')) }}</td></tr>
                                <tr><td style="font-size:14px;color:#6b7280;">Shipping</td><td style="font-size:14px;color:#111827;">{{ ucfirst(str_replace('_', ' ', $order->shipping_status ?? 'pending')) }}</td></tr>
                            </table>
                            @if (!empty($reason))
                                <p style="color:#991b1b;font-size:14px;line-height:1.7;margin:0 0 20px;"><strong>Details:</strong> {{ $reason }}</p>
                            @endif
                            @if ($order->items && $order->items->count())
                                <table width="100%" cellpadding="8" cellspacing="0" style="border:1px solid #e5e7eb;border-collapse:collapse;margin-bottom:20px;">
                                    <thead><tr style="background-color:#f9fafb;"><th align="left">Product</th><th align="right">Qty</th><th align="right">Price</th></tr></thead>
                                    <tbody>
                                        @foreach ($order->items as $item)
                                            <tr>
                                                <td style="font-size:14px;border-bottom:1px solid #f3f4f6;">{{ $item->product_name }}</td>
                                                <td align="right" style="font-size:14px;border-bottom:1px solid #f3f4f6;">{{ $item->quantity }}</td>
                                                <td align="right" style="font-size:14px;border-bottom:1px solid #f3f4f6;">KES {{ number_format((float) $item->price, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                            <p style="margin:0;text-align:center;">
                                <a href="{{ route('manage.ecommerce.orders.show', $order->id) }}" style="display:inline-block;background-color:#aa1f25;color:#ffffff;font-weight:700;font-size:14px;text-decoration:none;padding:12px 24px;border-radius:8px;">View Order</a>
                            </p>
                        </td>
                    </tr>
                    <tr><td style="background-color:#f9fafb;border-top:1px solid #e5e7eb;padding:16px 32px;text-align:center;"><p style="color:#9ca3af;font-size:12px;margin:0;">&copy; {{ date('Y') }} Trinity Mabati Factory</p></td></tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
