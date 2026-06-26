<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Arial, sans-serif; font-size: 11px; color: #1f2937; }
    .header { padding: 16px 20px; border-bottom: 2px solid #ec4899; display: flex; justify-content: space-between; align-items: center; }
    .klinik-name { font-size: 16px; font-weight: bold; color: #ec4899; }
    .klinik-sub { font-size: 10px; color: #6b7280; margin-top: 2px; }
    .report-title { text-align: right; }
    .report-title h2 { font-size: 14px; font-weight: bold; }
    .report-title p { font-size: 10px; color: #6b7280; }
    .content { padding: 16px 20px; }
    .filter-info { background: #fdf2f8; border: 1px solid #fbcfe8; border-radius: 6px; padding: 8px 12px; margin-bottom: 14px; font-size: 10px; color: #be185d; }
    .summary { display: flex; gap: 10px; margin-bottom: 14px; }
    .card { flex: 1; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 10px; text-align: center; }
    .card .val { font-size: 16px; font-weight: bold; color: #111827; }
    .card .lbl { font-size: 9px; color: #6b7280; margin-top: 2px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #ec4899; color: white; padding: 7px 8px; text-align: left; font-size: 10px; }
    td { padding: 6px 8px; border-bottom: 1px solid #f3f4f6; font-size: 10px; }
    tr:nth-child(even) td { background: #fdf2f8; }
    .footer { margin-top: 20px; padding-top: 10px; border-top: 1px solid #e5e7eb; display: flex; justify-content: space-between; font-size: 9px; color: #9ca3af; }
</style>
</head>
<body>

<div class="header">
    <div>
        <div class="klinik-name">🏥 Klinik Bidan</div>
        <div class="klinik-sub">Laporan Keuangan</div>
    </div>
    <div class="report-title">
        <h2>LAPORAN KEUANGAN</h2>
        <p>Dicetak: {{ now()->format('d M Y, H:i') }}</p>
    </div>
</div>

<div class="content">
    <div class="filter-info">
        Periode: {{ \Carbon\Carbon::parse($dari)->format('d M Y') }} — {{ \Carbon\Carbon::parse($sampai)->format('d M Y') }}
        · Total invoice: {{ $invoices->count() }}
    </div>

    <div class="summary">
        <div class="card">
            <div class="val">Rp {{ number_format($summary['total_tagihan'] ?? 0, 0, ',', '.') }}</div>
            <div class="lbl">Total Tagihan</div>
        </div>
        <div class="card">
            <div class="val">Rp {{ number_format($summary['total_lunas'] ?? 0, 0, ',', '.') }}</div>
            <div class="lbl">Total Lunas</div>
        </div>
        <div class="card">
            <div class="val">Rp {{ number_format($summary['total_pending'] ?? 0, 0, ',', '.') }}</div>
            <div class="lbl">Total Pending</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>No Invoice</th>
                <th>Pasien</th>
                <th>Status</th>
                <th style="text-align:right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoices as $inv)
            <tr>
                <td>{{ $inv->created_at->format('d/m/Y') }}</td>
                <td>{{ $inv->no_invoice }}</td>
                <td>{{ $inv->patient->nama }}</td>
                <td>{{ $inv->status_label['label'] }}</td>
                <td style="text-align:right">Rp {{ number_format($inv->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="footer" style="padding: 0 20px 16px;">
    <span>Klinik Bidan — Sistem Manajemen Klinik</span>
    <span>Dicetak oleh: {{ auth()->user()->name }}</span>
</div>

</body>
</html>
