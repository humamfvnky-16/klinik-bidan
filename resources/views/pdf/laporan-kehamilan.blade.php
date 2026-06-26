{{-- resources/views/pdf/laporan-kehamilan.blade.php --}}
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
    .summary-grid { display: flex; gap: 10px; margin-bottom: 14px; }
    .summary-card { flex: 1; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 10px; text-align: center; }
    .summary-card .val { font-size: 20px; font-weight: bold; color: #ec4899; }
    .summary-card .lbl { font-size: 9px; color: #6b7280; margin-top: 2px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #ec4899; color: white; padding: 7px 8px; text-align: left; font-size: 10px; }
    td { padding: 6px 8px; border-bottom: 1px solid #f3f4f6; font-size: 10px; }
    tr:nth-child(even) td { background: #fdf2f8; }
    .badge { display: inline-block; padding: 2px 7px; border-radius: 10px; font-size: 9px; font-weight: bold; }
    .risiko-rendah { background: #dcfce7; color: #15803d; }
    .risiko-sedang { background: #fef9c3; color: #a16207; }
    .risiko-tinggi { background: #fee2e2; color: #b91c1c; }
    .footer { margin-top: 20px; padding-top: 10px; border-top: 1px solid #e5e7eb; display: flex; justify-content: space-between; font-size: 9px; color: #9ca3af; }
</style>
</head>
<body>

<div class="header">
    <div>
        <div class="klinik-name">🏥 Klinik Bidan</div>
        <div class="klinik-sub">Jl. Kesehatan No. 1 · Telp. 021-12345678</div>
    </div>
    <div class="report-title">
        <h2>LAPORAN KEHAMILAN</h2>
        <p>Dicetak: {{ now()->format('d M Y, H:i') }}</p>
    </div>
</div>

<div class="content">
    <div class="filter-info">
        Periode: {{ \Carbon\Carbon::parse($dari)->format('d M Y') }} — {{ \Carbon\Carbon::parse($sampai)->format('d M Y') }}
        · Total data: {{ $pregnancies->count() }} kehamilan
    </div>

    <div class="summary-grid">
        <div class="summary-card">
            <div class="val">{{ $pregnancies->where('status', 'aktif')->count() }}</div>
            <div class="lbl">Aktif</div>
        </div>
        <div class="summary-card">
            <div class="val">{{ $pregnancies->where('status', 'selesai')->count() }}</div>
            <div class="lbl">Selesai</div>
        </div>
        <div class="summary-card">
            <div class="val">{{ $pregnancies->where('risiko', 'tinggi')->count() }}</div>
            <div class="lbl">Risiko Tinggi</div>
        </div>
        <div class="summary-card">
            <div class="val">{{ $pregnancies->where('risiko', 'sedang')->count() }}</div>
            <div class="lbl">Risiko Sedang</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama Ibu</th>
                <th>No. RM</th>
                <th>HPHT</th>
                <th>HPL</th>
                <th>GPA</th>
                <th>Risiko</th>
                <th>Status</th>
                <th>Jml Periksa</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pregnancies as $p)
            <tr>
                <td>{{ $p->patient->nama }}</td>
                <td>{{ $p->patient->no_rm_formatted }}</td>
                <td>{{ $p->hpht->format('d/m/Y') }}</td>
                <td>{{ $p->hpl->format('d/m/Y') }}</td>
                <td>{{ $p->gpa ?? '-' }}</td>
                <td>
                    <span class="badge risiko-{{ $p->risiko }}">
                        {{ ucfirst($p->risiko) }}
                    </span>
                </td>
                <td>{{ ucfirst($p->status) }}</td>
                <td style="text-align:center">{{ $p->examinations->count() }}</td>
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