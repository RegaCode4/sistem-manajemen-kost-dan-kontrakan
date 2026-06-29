<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        * { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        h1 { font-size: 20px; margin: 0; }
        .muted { color: #6b7280; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid #e5e7eb; }
        .right { text-align: right; }
        .header { border-bottom: 2px solid #1f2937; padding-bottom: 12px; margin-bottom: 16px; }
        .total-row td { font-weight: bold; border-top: 2px solid #1f2937; }
        .badge { padding: 2px 8px; border-radius: 4px; background: #f3f4f6; }
    </style>
</head>
<body>
    @php($rp = fn ($v) => 'Rp '.number_format((float) $v, 0, ',', '.'))
    <div class="header">
        <h1>{{ $settings['property_name'] }}</h1>
        <div class="muted">{{ $settings['property_address'] }}</div>
    </div>

    <table style="margin-top:0;">
        <tr>
            <td style="border:none;">
                <strong>INVOICE</strong><br>
                No: {{ $invoice->invoice_number }}<br>
                Periode: {{ $invoice->period_month->format('F Y') }}
            </td>
            <td style="border:none;" class="right">
                Tanggal Terbit: {{ $invoice->created_at->format('d M Y') }}<br>
                Jatuh Tempo: {{ $invoice->due_date->format('d M Y') }}<br>
                Status: <span class="badge">{{ strtoupper($invoice->status) }}</span>
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <td style="border:none;">
                <strong>Ditagihkan kepada:</strong><br>
                {{ $invoice->contract->tenant_name }}<br>
                Kamar {{ $invoice->contract->room->room_code }} ({{ $invoice->contract->room->type }})<br>
                {{ $invoice->contract->phone }}
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Deskripsi</th>
                <th class="right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Sewa kamar {{ $invoice->contract->room->room_code }} — {{ $invoice->period_month->format('F Y') }}</td>
                <td class="right">{{ $rp($invoice->amount) }}</td>
            </tr>
            @if ((float) $invoice->late_fee > 0)
                <tr>
                    <td>Denda keterlambatan</td>
                    <td class="right">{{ $rp($invoice->late_fee) }}</td>
                </tr>
            @endif
            <tr class="total-row">
                <td>Total</td>
                <td class="right">{{ $rp($invoice->totalDue()) }}</td>
            </tr>
            <tr>
                <td>Terbayar</td>
                <td class="right">{{ $rp($invoice->totalPaid()) }}</td>
            </tr>
            <tr>
                <td>Sisa Tagihan</td>
                <td class="right">{{ $rp($invoice->outstanding()) }}</td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top:24px;">
        <strong>Rekening Pembayaran:</strong><br>
        {{ $settings['payment_bank_name'] }} — {{ $settings['payment_account_number'] }}<br>
        a.n. {{ $settings['payment_account_holder'] }}
    </div>

    <div class="muted" style="margin-top:32px;">{{ $settings['invoice_footer'] }}</div>
</body>
</html>
