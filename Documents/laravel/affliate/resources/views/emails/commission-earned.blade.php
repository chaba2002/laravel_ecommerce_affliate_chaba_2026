{{-- resources/views/emails/commission-earned.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Commission Earned - Leafellow</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 8px; overflow: hidden;">
        
        <div style="background: #10b981; color: white; padding: 25px; text-align: center;">
            <h1 style="margin: 0;">🎉 Commission Yako!</h1>
        </div>

        <div style="padding: 30px;">
            <h2>Hongera {{ $affiliate->name }}!</h2>
            <p>Umeipata commission kutokana na order iliyofanywa kupitia referral link yako.</p>

            <div style="background: #f0fdf4; border: 2px solid #10b981; border-radius: 8px; padding: 20px; text-align: center; margin: 25px 0;">
                <h3 style="margin: 0; color: #15803d;">Tsh {{ number_format($commission->amount) }}</h3>
                <p style="margin: 5px 0 0; color: #166534;">Commission Earned</p>
            </div>

            <table style="width: 100%; margin: 20px 0;">
                <tr>
                    <td><strong>Order Number:</strong></td>
                    <td>{{ $commission->order->order_number }}</td>
                </tr>
                <tr>
                    <td><strong>Customer:</strong></td>
                    <td>{{ $commission->customer->name ?? 'Mteja' }}</td>
                </tr>
                <tr>
                    <td><strong>Percentage:</strong></td>
                    <td>{{ $commission->percentage }}%</td>
                </tr>
                <tr>
                    <td><strong>Date:</strong></td>
                    <td>{{ $commission->created_at->format('d M Y') }}</td>
                </tr>
            </table>

            <p style="margin-top: 30px;">Pesa yako inaendelea kukusanyika kwenye akaunti yako ya affiliate. Unaweza kuiomba wakati wowote unapofikia kiwango cha chini.</p>

            <a href="{{ route('affiliate.dashboard') }}" 
               style="display: inline-block; background: #10b981; color: white; padding: 12px 25px; text-decoration: none; border-radius: 6px; margin-top: 20px;">
                Angalia Dashboard
            </a>
        </div>

        <div style="background: #f1f1f1; padding: 15px; text-align: center; font-size: 12px; color: #777;">
            Asante kwa kuwa sehemu ya Leafellow Affiliate Program!
        </div>
    </div>
</body>
</html>