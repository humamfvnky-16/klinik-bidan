@extends('layouts.pasien')
@section('title', 'Dashboard Pasien')

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Greeting -->
    <div class="bg-gradient-to-r from-pink-400 to-pink-600 rounded-2xl p-6 text-white mb-6">
        <p class="text-pink-100 text-sm mb-1">Selamat datang,</p>
        <h2 class="text-2xl font-bold">{{ $patient->nama }}</h2>
        <p class="text-pink-100 text-sm mt-1">No. RM: {{ $patient->no_rm_formatted }}</p>

        @if($patient->activePregnancy)
        <div class="mt-4 bg-white/20 rounded-xl p-3 backdrop-blur-sm">
            <p class="text-xs text-pink-100">Usia Kehamilan</p>
            <p class="text-xl font-bold">{{ $patient->activePregnancy->usia_kehamilan }} Minggu</p>
            <p class="text-xs text-pink-100">HPL: {{ $patient->activePregnancy->hpl->format('d M Y') }}</p>
        </div>
        @endif
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-gray-200 p-4 text-center">
            <p class="text-2xl font-bold text-pink-500">{{ $jadwalMendatang->count() }}</p>
            <p class="text-xs text-gray-500 mt-1">Jadwal Mendatang</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 text-center">
            <p class="text-2xl font-bold text-blue-500">{{ $riwayatTerakhir->count() }}</p>
            <p class="text-xs text-gray-500 mt-1">Riwayat Periksa</p>
        </div>
        <a href="{{ route('pasien.tagihan') }}" class="bg-white rounded-xl border border-gray-200 p-4 text-center {{ $tagihanBelumBayar > 0 ? 'border-red-200 bg-red-50' : '' }}">
            <p class="text-2xl font-bold {{ $tagihanBelumBayar > 0 ? 'text-red-500' : 'text-green-500' }}">
                {{ $tagihanBelumBayar }}
            </p>
            <p class="text-xs text-gray-500 mt-1">Tagihan Belum Bayar</p>
        </a>
    </div>

    <!-- Jadwal Mendatang -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-4">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">Jadwal Mendatang</h3>
            <a href="{{ route('pasien.appointments.create') }}"
               class="text-xs bg-pink-500 text-white px-3 py-1.5 rounded-lg hover:bg-pink-600 transition">
                + Buat Janji
            </a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($jadwalMendatang as $apt)
            <div class="px-5 py-3 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="text-center bg-pink-50 rounded-lg px-3 py-2 min-w-[52px]">
                        <p class="text-lg font-bold text-pink-600 leading-none">{{ $apt->tgl_appointment->format('d') }}</p>
                        <p class="text-xs text-pink-400">{{ $apt->tgl_appointment->format('M') }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $apt->keperluan }}</p>
                        <p class="text-xs text-gray-400">Pukul {{ \Carbon\Carbon::parse($apt->jam_appointment)->format('H:i') }} WIB</p>
                    </div>
                </div>
                <span class="text-xs px-2 py-1 rounded-full
                    {{ $apt->status === 'dikonfirmasi' ? 'bg-green-50 text-green-600' : 'bg-yellow-50 text-yellow-600' }}">
                    {{ ucfirst($apt->status) }}
                </span>
            </div>
            @empty
            <div class="px-5 py-8 text-center text-gray-400 text-sm">
                Tidak ada jadwal mendatang.
            </div>
            @endforelse
        </div>
    </div>

    <!-- Riwayat Pemeriksaan -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">Riwayat Pemeriksaan</h3>
            <a href="{{ route('pasien.riwayat') }}" class="text-xs text-pink-500 hover:text-pink-700">Lihat semua</a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($riwayatTerakhir as $exam)
            <div class="px-5 py-3 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-800">
                        {{ $exam->assessment ?? 'Pemeriksaan ANC' }}
                    </p>
                    <p class="text-xs text-gray-400">
                        {{ $exam->tgl_periksa->format('d M Y') }}
                        @if($exam->pregnancy) · Usia {{ $exam->usia_kehamilan }} minggu @endif
                    </p>
                </div>
                <a href="{{ route('pasien.hasil.download', $exam) }}"
                   class="text-xs text-blue-500 hover:text-blue-700">⬇ PDF</a>
            </div>
            @empty
            <div class="px-5 py-8 text-center text-gray-400 text-sm">
                Belum ada riwayat pemeriksaan.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection