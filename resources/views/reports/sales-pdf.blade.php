<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { color: #3b82f6; margin: 0; }
        .summary { width: 100%; margin-bottom: 30px; border-collapse: collapse; }
        .summary td { padding: 10px; border: 1px solid #ddd; }
        .summary .label { font-weight: bold; background-color: #f9fafb; width: 150px; }
        .table { width: 100%; border-collapse: collapse; }
        .table th { background-color: #3b82f6; color: white; padding: 10px; text-align: left; }
        .table td { padding: 10px; border-bottom: 1px solid #eee; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer { margin-top: 50px; text-align: center; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SALES REPORT</h1>
        <p>Period: {{ $startDate }} to {{ $endDate }} ({{ ucfirst($period) }})</p>
    </div>

    <table class="summary">
        <tr>
            <td class="label">Total Turnover</td>
            <td class="text-right">Rp {{ number_format($totalTurnover, 0, ',', '.') }}</td>
            <td class="label">Total Orders</td>
            <td class="text-right">{{ number_format($totalOrders) }}</td>
        </tr>
        <tr>
            <td class="label">Total Gross Profit</td>
            <td class="text-right" style="color: #059669; font-weight: bold;">Rp {{ number_format($totalProfit, 0, ',', '.') }}</td>
            <td class="label">Avg. Margin</td>
            <td class="text-right">{{ $totalTurnover > 0 ? number_format(($totalProfit / $totalTurnover) * 100, 1) : 0 }}%</td>
        </tr>
    </table>

    <table class="table">
        <thead>
            <tr>
                <th>Period</th>
                <th class="text-center">Orders</th>
                <th class="text-right">Turnover</th>
                <th class="text-right">Gross Profit</th>
                <th class="text-right">Margin</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reportData as $row)
            <tr>
                <td>{{ $row['label'] }}</td>
                <td class="text-center">{{ number_format($row['order_count']) }}</td>
                <td class="text-right">Rp {{ number_format($row['turnover'], 0, ',', '.') }}</td>
                <td class="text-right" style="color: #059669;">Rp {{ number_format($row['profit'], 0, ',', '.') }}</td>
                <td class="text-right">{{ $row['turnover'] > 0 ? number_format(($row['profit'] / $row['turnover']) * 100, 1) : 0 }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Generated on {{ now()->format('F d, Y H:i') }}
    </div>
</body>
</html>
