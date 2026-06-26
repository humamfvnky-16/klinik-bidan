<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
    .header { background: #ec4899; color: white; padding: 20px; text-align: center; }
    .header h1 { font-size: 20px; font-weight: bold; }
    .header p { font-size: 11px; opacity: 0.85; margin-top: 2px; }
    .content { padding: 20px; }
    .invoice-info { display: flex; justify-content: space-between; margin-bottom: 20px; }
    .info-box { flex: 1; }
    .info-box h3 { font-size: 10px; text-transform: uppercase; color: #888; margin-bottom: 5px; letter-spacing: 0.5px; }
    .info-box p { font-size: 12px; }
    .info-box .name { font-weight: bold; font-size: 14px; }
    table { width: 100%; border-collapse: collapse; margin: 15px 0; }
    th { background: #f9fafb; text-align: left; padding: 8px; font-size: 10px; text-transform: uppercase; color: #6b7280; border-bottom: 1px solid #e5e7eb; }
    td { padding: 8px; border-bottom: 1px solid #f3f4f6; }
    .text-right { text-align: right; }
    .text-center { text-align: center; }
    .total-row td { font-weight: bold; font-size: 13px; border-top: 2px solid #e5e7eb; }
    .status-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 10px; font-weight: bold; }
    .lunas { background: #dcfce7; color: #16a34a; }
    .belum { background: #fef9c3; color: #ca8a04; }
    .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #9ca3af; border-top: 1px solid #e5e7eb; padding-top: 15px; }
    .divider { border: none; border-top: 1px solid #e5e7eb; margin: 15px 0; }
</style>
</head>
<body>

<div class="header">
    <h1>🏥 Klinik Bidan</h1>
    <p>Jl. Kesehatan No. 1 · Telp. 021-12345678</p>
</div>

<div class="content">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
        <div>
            <p style="font-size: 18px; font-weight: bold; color: #111;">INVOICE</p>
            <p style="color: #6b7280;">{{ $invoice->no_invoice }}</p>
        </div>
        <div style="text-align: right;">
            <span class="status-badge {{ $invoice->status === 'lunas' ? 'lunas' : 'belum' }}">
                {{ strtoupper($invoice->status_label['label']) }}
            </span>
            <p style="margin-top: 5px; color: #6b7280; font-size: 11px;">
                {{ $invoice->created_at->format('d M Y') }}
            </p>
        </div>
    </div>

    <hr class="divider">

    <div class="invoice-info">
        <div class="info-box">
            <h3>Tagihan Kepada</h3>
            <p class="name">{{ $invoice->patient->nama }}</p>
            <p>{{ $invoice->patient->no_rm_formatted }}</p>
            <p>{{ $invoice->patient->phone ?? '-' }}</p>
        </div>
        <div class="info-box" style="text-align: right;">
            <h3>Jatuh Tempo</h3>
            <p>{{ $invoice->due_date?->format('d M Y') ?? '-' }}</p>
            <h3 style="margin-top: 10px;">Dikeluarkan oleh</h3>
            <p>{{ $invoice->admin->name }}</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Layanan</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Harga Satuan</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
            <tr>
                <td>{{ $item['nama'] }}</td>
                <td class="text-center">{{ $item['qty'] }}</td>
                <td class="text-right">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item['qty'] * $item['harga'], 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            @if($invoice->diskon > 0)
            <tr>
                <td colspan="3" class="text-right" style="color: #6b7280;">Diskon</td>
                <td class="text-right" style="color: #16a34a;">-Rp {{ number_format($invoice->diskon, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr class="total-row">
                <td colspan="3" class="text-right">TOTAL</td>
                <td class="text-right" style="color: #ec4899;">Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    @if($invoice->payments->count() > 0)
    <div style="background: #f9fafb; border-radius: 8px; padding: 12px; margin-top: 15px;">
        <p style="font-size: 11px; font-weight: bold; color: #6b7280; margin-bottom: 8px;">RIWAYAT PEMBAYARAN</p>
        @foreach($invoice->payments->where('status', 'sukses') as $payments)
        <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
            <span style="font-size: 11px; text-transform: capitalize;">{{ $payments->metode }} — {{ $payments->tgl_bayar?->format('d M Y') }}</span>
            <span style="font-size: 11px; font-weight: bold; color: #16a34a;">Rp {{ number_format($payments->jumlah_bayar, 0, ',', '.') }}</span>
        </div>
        @endforeach
    </div>
    @endif

    @if($invoice->catatan)
    <div style="margin-top: 15px; padding: 10px; border-left: 3px solid #ec4899; background: #fdf2f8;">
        <p style="font-size: 11px; color: #6b7280;">Catatan: {{ $invoice->catatan }}</p>
    </div>
    @endif
</div>

<div class="footer">
    <p>Terima kasih atas kepercayaan Anda kepada Klinik Bidan kami.</p>
    <p style="margin-top: 3px;">Dokumen ini dicetak secara otomatis oleh sistem.</p>
</div>

</body>
</html>