@extends('layouts.admin')

@section('title', 'Laporan Harian')
@section('page-title', 'Laporan Invoice Harian')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="{{ $tanggal }}"
                       class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <button class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                Tampilkan
            </button>
            <a href="{{ route('admin.invoices.index') }}" class="text-sm text-gray-500 hover:text-gray-700 ml-auto">Kembali</a>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-xs text-gray-400">Total Invoice</p>
            <p class="text-xl font-bold text-gray-800 mt-1">{{ $summary['total_invoice'] ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-xs text-gray-400">Total Tagihan</p>
            <p class="text-xl font-bold text-gray-800 mt-1">Rp {{ number_format($summary['total_tagihan'] ?? 0, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-xs text-gray-400">Total Lunas</p>
            <p class="text-xl font-bold text-gray-800 mt-1">Rp {{ number_format($summary['total_lunas'] ?? 0, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-xs text-gray-400">Total Pending</p>
            <p class="text-xl font-bold text-gray-800 mt-1">Rp {{ number_format($summary['total_pending'] ?? 0, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Pendapatan per Metode</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @forelse(($summary['per_metode'] ?? collect()) as $row)
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-xs text-gray-400 mb-1 capitalize">{{ $row->metode }}</p>
                    <p class="text-lg font-bold text-gray-800">Rp {{ number_format($row->total, 0, ',', '.') }}</p>
                </div>
            @empty
                <p class="text-sm text-gray-400">Belum ada pembayaran sukses.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-left">
                        <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Invoice</th>
                        <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Pasien</th>
                        <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Total</th>
                        <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Status</th>
                        <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($invoices as $invoice)
                        @php $statusInfo = $invoice->status_label; @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-3 text-gray-700">{{ $invoice->no_invoice }}</td>
                            <td class="px-5 py-3 text-gray-700">{{ $invoice->patient->nama }}</td>
                            <td class="px-5 py-3 text-gray-700">Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
                            <td class="px-5 py-3">
                                <span class="text-xs px-2 py-1 rounded-full font-medium
                                    {{ $statusInfo['color'] === 'green' ? 'bg-green-50 text-green-600' :
                                       ($statusInfo['color'] === 'yellow' ? 'bg-yellow-50 text-yellow-600' :
                                       ($statusInfo['color'] === 'red' ? 'bg-red-50 text-red-500' : 'bg-gray-50 text-gray-500')) }}">
                                    {{ $statusInfo['label'] }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.invoices.show', $invoice) }}" class="text-xs text-pink-500 hover:text-pink-700 font-medium">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-gray-400 text-sm">
                                Tidak ada invoice pada tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
