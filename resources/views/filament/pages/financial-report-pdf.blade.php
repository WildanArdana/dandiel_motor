<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan</title>
    <style>
        body { font-family: 'sans-serif'; color: #333; }
        .container { padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; }
        .header p { margin: 5px 0; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 12px;}
        th { background-color: #f2f2f2; }
        .total-summary { margin-top: 20px; padding: 15px; background-color: #f9f9f9; border: 1px solid #eee; }
        .total-summary p { margin: 5px 0; font-size: 14px; }
        .total-summary .profit { font-weight: bold; color: #28a745; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Laporan Keuangan</h1>
            <p>Dealer Motor Anda</p>
            <p>Periode: {{ $period }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Motor</th>
                    <th>Harga Jual</th>
                    <th>Keuntungan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $transaction)
                    @php
                        $profit = $transaction->final_price - $transaction->motorcycle->cost_price;
                    @endphp
                    <tr>
                        <td>{{ $transaction->created_at->format('d M Y') }}</td>
                        <td>{{ $transaction->customer->name }}</td>
                        <td>{{ $transaction->motorcycle->brand }} {{ $transaction->motorcycle->model }}</td>
                        <td>Rp {{ number_format($transaction->final_price, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($profit, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center;">Tidak ada data transaksi pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="total-summary">
            <h3>Ringkasan</h3>
            <p>Total Pendapatan: <strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong></p>
            <p class="profit">Total Keuntungan: Rp {{ number_format($totalProfit, 0, ',', '.') }}</p>
        </div>
    </div>
</body>
</html>