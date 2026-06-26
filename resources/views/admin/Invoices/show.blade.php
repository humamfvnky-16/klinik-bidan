@extends('layouts.admin')
@section('title', 'Detail Invoice')
@section('page-title', 'Detail Invoice')

@section('header-actions')
    <a href="{{ route('admin.invoices.pdf', $invoice) }}"
       class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm px-4 py-2 rounded-lg transition flex items-center gap-2">
        ⬇ Download PDF
    </a>
@endsection

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-4">
        <div class="flex items-start justify-between mb-6">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <h2 class="text-xl font-bold text-gray-800">{{ $invoice->no_invoice }}</h2>
                    @php $statusInfo = $invoice->status_label; @endphp
                    <span class="text-xs px-2 py-1 rounded-full font-medium
                        {{ $statusInfo['color'] === 'green' ? 'bg-green-50 text-green-600' :
                           ($statusInfo['color'] === 'yellow' ? 'bg-yellow-50 text-yellow-600' :
                           ($statusInfo['color'] === 'red' ? 'bg-red-50 text-red-500' : 'bg-gray-50 text-gray-500')) }}">
                        {{ $statusInfo['label'] }}
                    </span>
                </div>
                <p class="text-sm text-gray-500">Dibuat: {{ $invoice->created_at->format('d M Y, H:i') }}</p>
                @if($invoice->due_date)
                <p class="text-sm text-gray-500">Jatuh tempo: {{ $invoice->due_date->format('d M Y') }}</p>
                @endif
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-400">Total Tagihan</p>
                <p class="text-3xl font-bold text-gray-800">Rp {{ number_format($invoice->total, 0, ',', '.') }}</p>
                @if($invoice->sisa_tagihan > 0)
                <p class="text-sm text-red-500">Sisa: Rp {{ number_format($invoice->sisa_tagihan, 0, ',', '.') }}</p>
                @endif
            </div>
        </div>

        <div class="bg-gray-50 rounded-lg p-4 mb-5">
            <p class="text-xs text-gray-400 mb-1">Pasien</p>
            <p class="font-semibold text-gray-800">{{ $invoice->patient->nama }}</p>
            <p class="text-sm text-gray-500">{{ $invoice->patient->no_rm_formatted }} · {{ $invoice->patient->phone }}</p>
        </div>

        <table class="w-full text-sm mb-4">
            <thead>
                <tr class="border-b border-gray-200">
                    <th class="text-left py-2 text-xs text-gray-500 font-medium">Layanan</th>
                    <th class="text-center py-2 text-xs text-gray-500 font-medium">Qty</th>
                    <th class="text-right py-2 text-xs text-gray-500 font-medium">Harga</th>
                    <th class="text-right py-2 text-xs text-gray-500 font-medium">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($invoice->items as $item)
                <tr>
                    <td class="py-2.5 text-gray-800">{{ $item['nama'] }}</td>
                    <td class="py-2.5 text-center text-gray-600">{{ $item['qty'] }}</td>
                    <td class="py-2.5 text-right text-gray-600">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                    <td class="py-2.5 text-right font-medium text-gray-800">
                        Rp {{ number_format($item['qty'] * $item['harga'], 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="border-t border-gray-200">
                @if($invoice->diskon > 0)
                <tr>
                    <td colspan="3" class="py-2 text-right text-sm text-gray-500">Diskon</td>
                    <td class="py-2 text-right text-sm text-green-600">-Rp {{ number_format($invoice->diskon, 0, ',', '.') }}</td>
                </tr>
                @endif
                <tr>
                    <td colspan="3" class="py-2 text-right font-semibold text-gray-800">Total</td>
                    <td class="py-2 text-right font-bold text-gray-800 text-base">
                        Rp {{ number_format($invoice->total, 0, ',', '.') }}
                    </td>
                </tr>
                <tr>
                    <td colspan="3" class="py-2 text-right text-sm text-gray-500">Sudah Dibayar</td>
                    <td class="py-2 text-right text-sm text-green-600">
                        Rp {{ number_format($invoice->total_bayar, 0, ',', '.') }}
                    </td>
                </tr>
                @if($invoice->sisa_tagihan > 0)
                <tr class="bg-red-50">
                    <td colspan="3" class="py-2 text-right font-semibold text-red-600 rounded-l-lg">Sisa Tagihan</td>
                    <td class="py-2 text-right font-bold text-red-600 rounded-r-lg">
                        Rp {{ number_format($invoice->sisa_tagihan, 0, ',', '.') }}
                    </td>
                </tr>
                @endif
            </tfoot>
        </table>
    </div>

    @if($invoice->payments->count() > 0)
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-4">
        <h3 class="font-semibold text-gray-800 mb-3">Riwayat Pembayaran</h3>
        <div class="space-y-2">
            @foreach($invoice->payments as $payments)
            <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-sm">
                        {{ $payments->metode === 'tunai' ? '💵' : ($payments->metode === 'midtrans' ? '💳' : '📱') }}
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-800 capitalize">{{ $payments->metode }}</p>
                        <p class="text-xs text-gray-400">{{ $payments->tgl_bayar?->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-semibold text-green-600">
                        Rp {{ number_format($payments->jumlah_bayar, 0, ',', '.') }}
                    </p>
                    <span class="text-xs px-2 py-0.5 rounded-full
                        {{ $payments->status === 'sukses' ? 'bg-green-50 text-green-600' :
                           ($payments->status === 'pending' ? 'bg-yellow-50 text-yellow-600' : 'bg-red-50 text-red-500') }}">
                        {{ ucfirst($payments->status) }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($invoice->status !== 'lunas' && $invoice->status !== 'batal')
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Proses Pembayaran</h3>

        <form method="POST" action="{{ route('admin.invoices.bayar-tunai', $invoice) }}" class="mb-4">
            @csrf
            <div class="flex gap-3">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Bayar (Tunai)</label>
                    <input type="number" name="jumlah_bayar"
                           value="{{ $invoice->sisa_tagihan }}"
                           min="1" max="{{ $invoice->sisa_tagihan }}"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                </div>
                <div class="flex items-end">
                    <button type="submit"
                            class="bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-lg text-sm font-medium transition">
                        💵 Bayar Tunai
                    </button>
                </div>
            </div>
        </form>

        @if($snapToken)
        <div class="border-t border-gray-100 pt-4">
            <p class="text-sm text-gray-500 mb-3">Atau bayar via Transfer / QRIS / E-Wallet:</p>
            <button id="pay-button"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-2 rounded-lg text-sm font-medium transition">
                💳 Bayar Online (Midtrans)
            </button>
        </div>
        @endif
    </div>
    @endif
</div>
@endsection

@push('scripts')
@if($snapToken)
<script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
document.getElementById('pay-button').addEventListener('click', function() {
    snap.pay('{{ $snapToken }}', {
        onSuccess: function(result) {
            alert('Pembayaran berhasil!');
            window.location.reload();
        },
        onPending: function(result) {
            alert('Menunggu konfirmasi pembayaran...');
        },
        onError: function(result) {
            alert('Pembayaran gagal. Silakan coba lagi.');
        },
        onClose: function() {
        }
    });
});
</script>
@endif
@endpush
