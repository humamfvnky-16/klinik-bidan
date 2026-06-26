{{-- resources/views/admin/reports/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Laporan')
@section('page-title', 'Laporan & Statistik')

@section('content')

{{-- Filter Periode --}}
<div class="bg-white rounded-xl border border-gray-200 p-5 mb-6">
    <form method="GET" class="flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Dari Tanggal</label>
            <input type="date" name="dari" value="{{ $dari }}"
                   class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Sampai Tanggal</label>
            <input type="date" name="sampai" value="{{ $sampai }}"
                   class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
        </div>
        <button type="submit"
                class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
            Tampilkan
        </button>
        {{-- Shortcut periode --}}
        <div class="flex gap-2 ml-2">
            @foreach([
                ['label' => 'Hari Ini',    'dari' => now()->toDateString(),                     'sampai' => now()->toDateString()],
                ['label' => 'Minggu Ini',  'dari' => now()->startOfWeek()->toDateString(),       'sampai' => now()->toDateString()],
                ['label' => 'Bulan Ini',   'dari' => now()->startOfMonth()->toDateString(),      'sampai' => now()->toDateString()],
                ['label' => 'Tahun Ini',   'dari' => now()->startOfYear()->toDateString(),       'sampai' => now()->toDateString()],
            ] as $sc)
            <a href="?dari={{ $sc['dari'] }}&sampai={{ $sc['sampai'] }}"
               class="text-xs px-3 py-2 border border-gray-200 rounded-lg text-gray-500 hover:bg-gray-50 transition
                      {{ $dari === $sc['dari'] && $sampai === $sc['sampai'] ? 'bg-pink-50 border-pink-200 text-pink-600' : '' }}">
                {{ $sc['label'] }}
            </a>
            @endforeach
        </div>
    </form>
</div>

{{-- Stats Cards --}}
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
    @php
    $cards = [
        ['label' => 'Pasien Baru',    'value' => $stats['total_pasien'],     'icon' => '👥', 'color' => 'pink'],
        ['label' => 'Kehamilan',      'value' => $stats['total_kehamilan'],  'icon' => '🤱', 'color' => 'purple'],
        ['label' => 'Persalinan',     'value' => $stats['total_persalinan'], 'icon' => '👶', 'color' => 'blue'],
        ['label' => 'Imunisasi',      'value' => $stats['total_imunisasi'],  'icon' => '💉', 'color' => 'green'],
        ['label' => 'Pendapatan',     'value' => 'Rp ' . number_format($stats['total_pendapatan'] / 1000000, 1) . 'Jt', 'icon' => '💰', 'color' => 'teal'],
    ];
    $colorMap = [
        'pink'   => 'bg-pink-50 text-pink-600',
        'purple' => 'bg-purple-50 text-purple-600',
        'blue'   => 'bg-blue-50 text-blue-600',
        'green'  => 'bg-green-50 text-green-600',
        'teal'   => 'bg-teal-50 text-teal-600',
    ];
    @endphp

    @foreach($cards as $card)
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <div class="w-10 h-10 rounded-lg {{ $colorMap[$card['color']] }} flex items-center justify-center text-xl mb-3">
            {{ $card['icon'] }}
        </div>
        <p class="text-xl font-bold text-gray-800">{{ $card['value'] }}</p>
        <p class="text-xs text-gray-400 mt-0.5">{{ $card['label'] }}</p>
    </div>
    @endforeach
</div>

{{-- Pendapatan per Metode --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Pendapatan per Metode</h3>
        @php
        $metodLabel = ['tunai' => '💵 Tunai', 'midtrans' => '💳 Midtrans', 'qris' => '📱 QRIS', 'transfer' => '🏦 Transfer', 'bpjs' => '🏥 BPJS'];
        $totalPendapatan = $stats['pendapatan_per_metode']->sum();
        @endphp
        @forelse($stats['pendapatan_per_metode'] as $metode => $total)
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-3 flex-1">
                <span class="text-sm text-gray-600">{{ $metodLabel[$metode] ?? ucfirst($metode) }}</span>
                <div class="flex-1 bg-gray-100 rounded-full h-2 mx-2">
                    <div class="bg-pink-400 h-2 rounded-full"
                         style="width: {{ $totalPendapatan > 0 ? ($total / $totalPendapatan * 100) : 0 }}%"></div>
                </div>
            </div>
            <span class="text-sm font-semibold text-gray-800">
                Rp {{ number_format($total, 0, ',', '.') }}
            </span>
        </div>
        @empty
        <p class="text-sm text-gray-400 text-center py-4">Tidak ada data pembayaran.</p>
        @endforelse
    </div>

    {{-- Grafik kunjungan --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Kunjungan Harian</h3>
        @if($grafikKunjungan->count() > 0)
        @php
        $maxVal = $grafikKunjungan->max('total') ?: 1;
        @endphp
        <div class="flex items-end gap-1 h-32">
            @foreach($grafikKunjungan->take(30) as $tgl => $data)
            <div class="flex-1 flex flex-col items-center gap-1">
                <div class="w-full bg-pink-400 rounded-t"
                     style="height: {{ ($data->total / $maxVal * 100) }}%; min-height: 4px;"
                     title="{{ $tgl }}: {{ $data->total }} kunjungan"></div>
            </div>
            @endforeach
        </div>
        <div class="flex justify-between mt-2 text-xs text-gray-400">
            <span>{{ $dari }}</span>
            <span>{{ $sampai }}</span>
        </div>
        @else
        <p class="text-sm text-gray-400 text-center py-10">Tidak ada data kunjungan.</p>
        @endif
    </div>
</div>

{{-- Export Panel --}}
<div class="bg-white rounded-xl border border-gray-200 p-5">
    <h3 class="font-semibold text-gray-800 mb-4">Export Laporan</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        @php
        $exportItems = [
            ['type' => 'pasien',    'icon' => '👥', 'label' => 'Laporan Pasien',    'desc' => 'Data seluruh pasien terdaftar'],
            ['type' => 'keuangan',  'icon' => '💰', 'label' => 'Laporan Keuangan',  'desc' => 'Invoice, pembayaran & ringkasan metode'],
            ['type' => 'kehamilan', 'icon' => '🤱', 'label' => 'Laporan Kehamilan', 'desc' => 'Data ANC & monitoring kehamilan'],
            ['type' => 'imunisasi', 'icon' => '💉', 'label' => 'Laporan Imunisasi', 'desc' => 'Riwayat imunisasi bayi & jadwal'],
        ];
        @endphp

        @foreach($exportItems as $item)
        <div class="border border-gray-200 rounded-xl p-4">
            <div class="flex items-center gap-3 mb-3">
                <span class="text-2xl">{{ $item['icon'] }}</span>
                <div>
                    <p class="font-medium text-gray-800 text-sm">{{ $item['label'] }}</p>
                    <p class="text-xs text-gray-400">{{ $item['desc'] }}</p>
                </div>
            </div>
            <form method="GET" action="{{ route('admin.reports.export', $item['type']) }}">
                <input type="hidden" name="dari" value="{{ $dari }}">
                <input type="hidden" name="sampai" value="{{ $sampai }}">
                <div class="flex gap-2">
                    <button type="submit" name="format" value="excel"
                            class="flex-1 bg-green-50 hover:bg-green-100 text-green-700 py-1.5 rounded-lg text-xs font-medium transition border border-green-200">
                        📊 Excel
                    </button>
                    <button type="submit" name="format" value="pdf"
                            class="flex-1 bg-red-50 hover:bg-red-100 text-red-700 py-1.5 rounded-lg text-xs font-medium transition border border-red-200">
                        📄 PDF
                    </button>
                </div>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endsection