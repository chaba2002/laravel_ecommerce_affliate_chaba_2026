{{-- resources/views/emails/withdrawal-approved.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Withdrawal Approved - Leafellow</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 8px; overflow: hidden;">
        
        <div style="background: #1e40af; color: white; padding: 25px; text-align: center;">
            <h1 style="margin: 0;">Withdrawal Yako Imeidhinishwa</h1>
        </div>

        <div style="padding: 30px;">
            <h2>Hongera {{ $withdrawal->affiliate->name }}!</h2>
            
            <div style="background: #eff6ff; padding: 20px; border-radius: 8px; margin: 20px 0;">
                <h3 style="margin: 0; color: #1e40af;">Tsh {{ number_format($withdrawal->amount) }}</h3>
                <p style="margin: 8px 0 0;">Imeidhinishwa na kutumwa</p>
            </div>

            <table style="width: 100%;">
                <tr>
                    <td><strong>Method:</strong></td>
                    <td>{{ strtoupper($withdrawal->method) }}</td>
                </tr>
                <tr>
                    <td><strong>Account Number:</strong></td>
                    <td>{{ $withdrawal->account_number }}</td>
                </tr>
                <tr>
                    <td><strong>Processed On:</strong></td>
                    <td>{{ $withdrawal->processed_at->format('d M Y H:i') }}</td>
                </tr>
            </table>

            <p style="margin-top: 30px; color: #444;">
                Pesa yako imetumwa. Kama haijafika ndani ya masaa 24, wasiliana nasi.
            </p>

            <a href="{{ route('affiliate.withdrawals') }}" 
               style="display: inline-block; background: #1e40af; color: white; padding: 12px 25px; text-decoration: none; border-radius: 6px;">
                Angalia Historia
            </a>
        </div>

        <div style="background: #f1f1f1; padding: 15px; text-align: center; font-size: 12px; color: #777;">
            Leafellow Affiliate Team
        </div>
    </div>
</body>
</html>