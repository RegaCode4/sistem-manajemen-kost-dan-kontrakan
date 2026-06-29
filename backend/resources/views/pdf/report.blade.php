<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        * { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        h1 { font-size: 20px; margin: 0; }
        h2 { font-size: 14px; margin-top: 20px; }
        .muted { color: #6b7280; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid #e5e7eb; }
        .right { text-align: right; }
        .header { border-bottom: 2px solid #1f2937; padding-bottom: 12px; margin-bottom: 8px; }
        .total-row td { font-weight: bold; border-top: 2px solid #1f2937; }
    </style>
</head>
<body>
    @php($rp = fn ($v) => 'Rp '.number_format((float) $v, 0, ',', '.'))
    <div class="header">
        <h1>{{ $settings['property_name'] }}</h1>
        <div class="muted">Laporan Keuangan</div>
        <div class="muted">Periode: {{ $from->format('d M Y') }} – {{ $to->format('d M Y') }}</div>
    </div>

    <h2>Ringkasan</h2>
    <table>
        <tr><td>Pendapatan Sewa</td><td class="right">{{ $rp($summary['rent_income']) }}</td></tr>
        <tr><td>Pendapatan Deposit</td><td class="right">{{ $rp($summary['deposit_income']) }}</td></tr>
        <tr><td>Total Pendapatan</td><td class="right">{{ $rp($summary['total_income']) }}</td></tr>
        <tr><td>Total Pengeluaran</td><td class="right">{{ $rp($summary['expenses']) }}</td></tr>
        <tr class="total-row"><td>Laba Bersih</td><td class="right">{{ $rp($summary['net_profit']) }}</td></tr>
    </table>

    <h2>Pengeluaran per Kategori</h2>
    <table>
        <thead><tr><th>Kategori</th><th class="right">Jumlah</th></tr></thead>
        <tbody>
            @forelse ($expensesByCategory as $row)
                <tr><td>{{ $row['category'] }}</td><td class="right">{{ $rp($row['total']) }}</td></tr>
            @empty
                <tr><td colspan="2">Tidak ada pengeluaran.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
