@extends('layouts.admin')

@section('title', 'Pembayaran')
@section('page-title', 'Invoice & Pembayaran')

@section('header-actions')
    <a href="{{ route('admin.invoices.create') }}"
       class="bg-pink-500 hover:bg-pink-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
        + Invoice
    </a>
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <p class="text-xs text-gray-400">Total Hari Ini</p>
        <p class="text-xl font-bold text-gray-800 mt-1">Rp {{ number_format($summary['total_hari_ini'] ?? 0, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <p class="text-xs text-gray-400">Invoice Lunas (Hari Ini)</p>
        <p class="text-xl font-bold text-gray-800 mt-1">{{ $summary['lunas_hari_ini'] ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <p class="text-xs text-gray-400">Belum Bayar</p>
        <p class="text-xl font-bold text-gray-800 mt-1">{{ $summary['belum_bayar'] ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <p class="text-xs text-gray-400">Pendapatan Bulan Ini</p>
        <p class="text-xl font-bold text-gray-800 mt-1">Rp {{ number_format($summary['pendapatan_bulan'] ?? 0, 0, ',', '.') }}</p>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100">
        <form method="GET" class="flex flex-col md:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari no invoice / nama pasien..."
                   class="border border-gray-200 rounded-lg px-4 py-2 text-sm flex-1 focus:outline-none focus:ring-2 focus:ring-pink-300">
            <select name="status" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none">
                <option value="">Semua Status</option>
                @foreach(['belum_bayar' => 'Belum Bayar', 'sebagian' => 'Sebagian', 'lunas' => 'Lunas', 'batal' => 'Batal'] as $k => $v)
                    <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                @endforeach
            </select>
            <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                   class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none">
            <button class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg text-sm font-medium transition">Filter</button>
            <a href="{{ route('admin.invoices.laporan-harian') }}"
               class="bg-blue-50 hover:bg-blue-100 text-blue-700 px-4 py-2 rounded-lg text-sm font-medium transition border border-blue-200">
                Laporan Harian
            </a>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Invoice</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Pasien</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Total</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Dibuat</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($invoices as $invoice)
                    @php $statusInfo = $invoice->status_label; @endphp
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3">
                            <p class="font-medium text-gray-800">{{ $invoice->no_invoice }}</p>
                            <p class="text-xs text-gray-400">Sisa: Rp {{ number_format($invoice->sisa_tagihan, 0, ',', '.') }}</p>
                        </td>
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
                        <td class="px-5 py-3 text-gray-500">{{ $invoice->created_at->format('d M Y') }}</td>
                        <td class="px-5 py-3">
                            <a href="{{ route('admin.invoices.show', $invoice) }}" class="text-xs text-pink-500 hover:text-pink-700 font-medium">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-gray-400 text-sm">
                            Belum ada invoice.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($invoices->hasPages())
        <div class="px-5 py-4 border-t border-gray-100">
            {{ $invoices->links() }}
        </div>
    @endif
</div>
@endsection
