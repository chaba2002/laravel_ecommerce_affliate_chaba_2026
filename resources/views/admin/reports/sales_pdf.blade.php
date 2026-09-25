<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ripoti ya Mauzo {{ $year }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            font-size: 13px;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #28a745;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            color: #111;
            font-size: 22px;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #666;
        }
        .meta-info {
            margin-bottom: 20px;
            font-size: 12px;
        }
        /* Summary Cards kama Grid ya Kawaida */
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .summary-box {
            border: 1px solid #ddd;
            padding: 15px;
            text-align: center;
            background: #f9f9f9;
        }
        .summary-title {
            font-size: 11px;
            text-transform: uppercase;
            color: #777;
            margin-bottom: 5px;
        }
        .summary-value {
            font-size: 16px;
            font-weight: bold;
            color: #28a745;
        }
        /* Main Report Table */
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .report-table th {
            background-color: #28a745;
            color: white;
            text-align: left;
            padding: 10px;
            font-weight: bold;
        }
        .report-table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .report-table tr:nth-child(even) {
            background-color: #fcfcfc;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
    </style>
</head>
<body>

<div class="pdf-header" style="text-align: center; margin-bottom: 20px;">
    <h2 style="font-weight: bold; margin-bottom: 5px;">{{ strtoupper($siteName) }} - RIPOTI YA MAUZO</h2>
    <p style="color: #6c757d; margin-top: 0;">Imezalishwa mnamo: {{ date('d M Y H:i') }}</p>
    <hr style="border: 0; border-top: 1px solid #ccc;">
</div>

    <div class="meta-info">
        <strong>Imezalishwa mnamo:</strong> {{ date('d M Y H:i') }}<br>
        <strong>Aina ya Ripoti:</strong> Muhtasari wa Mauzo ya Kila Mwezi
    </div>

    <table class="summary-table">
        <tr>
            <td class="summary-box" style="width: 33.3%;">
                <div class="summary-title">Jumla ya Mauzo</div>
                <div class="summary-value">Tsh {{ number_format($totalSales) }}</div>
            </td>
            <td class="summary-box" style="width: 33.3%;">
                <div class="summary-title">Jumla ya Orders</div>
                <div class="summary-value">{{ number_format($totalOrders) }}</div>
            </td>
            <td class="summary-box" style="width: 33.3%;">
                <div class="summary-title">Jumla ya Komisheni</div>
                <div class="summary-value">Tsh {{ number_format($totalCommissionPaid) }}</div>
            </td>
        </tr>
    </table>

    <h3 style="border-left: 4px solid #28a745; padding-left: 8px; margin-bottom: 15px;">Mchanganuo wa Kila Mwezi</h3>

    <table class="report-table">
        <thead>
            <tr>
                <th>Mwezi</th>
                <th class="text-right">Idadi ya Orders</th>
                <th class="text-right">Jumla ya Mauzo (Tsh)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($monthlySales as $sales)
                <tr>
                    <td>{{ $sales->month }}</td>
                    <td class="text-right">{{ number_format($sales->total_orders) }}</td>
                    <td class="text-right">Tsh {{ number_format($sales->total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        © {{ date('Y') }}  Ripoti hii imetengenezwa kiotomatiki kutoka kwenye mfumo.
    </div>

</body>
</html>