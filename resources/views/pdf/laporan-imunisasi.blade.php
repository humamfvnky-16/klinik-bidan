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
        <div class="klinik-sub">Laporan Imunisasi</div>
    </div>
    <div class="report-title">
        <h2>LAPORAN IMUNISASI</h2>
        <p>Dicetak: {{ now()->format('d M Y, H:i') }}</p>
    </div>
</div>

<div class="content">
    <div class="filter-info">
        Periode: {{ \Carbon\Carbon::parse($dari)->format('d M Y') }} — {{ \Carbon\Carbon::parse($sampai)->format('d M Y') }}
        · Total data: {{ $immunizations->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pasien</th>
                <th>No. RM</th>
                <th>Bayi</th>
                <th>Vaksin</th>
                <th>Dosis</th>
            </tr>
        </thead>
        <tbody>
            @foreach($immunizations as $im)
            <tr>
                <td>{{ $im->tgl_imunisasi?->format('d/m/Y') }}</td>
                <td>{{ $im->baby->delivery->pregnancy->patient->nama }}</td>
                <td>{{ $im->baby->delivery->pregnancy->patient->no_rm_formatted }}</td>
                <td>{{ $im->baby->nama ?: '-' }} ({{ $im->baby->jenis_kelamin }})</td>
                <td>{{ $im->jenis_vaksin }}</td>
                <td style="text-align:center">{{ $im->dosis_ke }}</td>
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
