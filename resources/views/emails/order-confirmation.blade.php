{{-- resources/views/emails/order-confirmation.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Confirmation - Leafellow</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 8px; overflow: hidden;">
        
        <!-- Header -->
        <div style="background: #15803d; color: white; padding: 20px; text-align: center;">
            <h1 style="margin: 0;">Leafellow</h1>
            <p style="margin: 5px 0 0;">Order Confirmation</p>
        </div>

        <div style="padding: 30px;">
            <h2 style="color: #15803d;">Asante kwa Order yako!</h2>
            <p>Order yako imepokelewa vizuri.</p>

            <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; margin: 20px 0;">
                <strong>Order Number:</strong> {{ $order->order_number }}<br>
                <strong>Date:</strong> {{ $order->created_at->format('d M Y H:i') }}<br>
                <strong>Total Amount:</strong> Tsh {{ number_format($order->total) }}
            </div>

            <h3>Order Items</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f1f1f1;">
                        <th style="padding: 10px; text-align: left;">Bidhaa</th>
                        <th style="padding: 10px; text-align: center;">Kiasi</th>
                        <th style="padding: 10px; text-align: right;">Jumla</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td style="padding: 10px; border-bottom: 1px solid #eee;">{{ $item->product->name }}</td>
                        <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: center;">{{ $item->quantity }}</td>
                        <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: right;">Tsh {{ number_format($item->total) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <p style="margin-top: 30px;">Tutaendelea kukuarifu kuhusu malipo na uwasilishaji.</p>
            
            <p style="color: #555; margin-top: 30px;">
                Asante kwa kuchagua <strong>Leafellow</strong>!<br>
                Timu ya Leafellow
            </p>
        </div>

        <div style="background: #f1f1f1; padding: 15px; text-align: center; font-size: 12px; color: #777;">
            © {{ date('Y') }} Leafellow. All Rights Reserved.
        </div>
    </div>
</body>
</html>