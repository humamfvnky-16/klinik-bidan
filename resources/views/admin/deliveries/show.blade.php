@extends('layouts.admin')

@section('title', 'Detail Persalinan')
@section('page-title', 'Detail Persalinan')

@section('header-actions')
    <a href="{{ route('admin.deliveries.edit', $delivery) }}"
       class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm px-4 py-2 rounded-lg transition">
        Edit
    </a>
@endsection

@section('content')
@php $baby = $delivery->babies->first(); @endphp
<div class="max-w-4xl space-y-4">
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-gray-400">Pasien</p>
                <p class="text-xl font-bold text-gray-800">{{ $delivery->pregnancy->patient->nama }}</p>
                <p class="text-sm text-gray-500">{{ $delivery->pregnancy->patient->no_rm_formatted }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-400">Tanggal Persalinan</p>
                <p class="text-lg font-semibold text-gray-800">{{ $delivery->tgl_persalinan?->format('d M Y H:i') }}</p>
                <p class="text-sm text-gray-500 uppercase">{{ $delivery->jenis }} · {{ $delivery->kondisi_ibu }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">Komplikasi</p>
                <p class="text-sm text-gray-700 whitespace-pre-line">{{ $delivery->komplikasi ?: '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">Tindakan</p>
                <p class="text-sm text-gray-700 whitespace-pre-line">{{ $delivery->tindakan ?: '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4 md:col-span-2">
                <p class="text-xs text-gray-400 mb-1">Catatan</p>
                <p class="text-sm text-gray-700 whitespace-pre-line">{{ $delivery->catatan ?: '-' }}</p>
            </div>
        </div>

        <div class="border-t border-gray-100 mt-6 pt-6">
            <h3 class="font-semibold text-gray-800 mb-4">Data Bayi</h3>
            @if($baby)
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-xs text-gray-400 mb-1">Nama</p>
                        <p class="text-sm font-medium text-gray-800">{{ $baby->nama ?: '-' }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-xs text-gray-400 mb-1">JK</p>
                        <p class="text-sm font-medium text-gray-800">{{ $baby->jenis_kelamin }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-xs text-gray-400 mb-1">Berat</p>
                        <p class="text-sm font-medium text-gray-800">{{ $baby->berat_lahir }} kg</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-xs text-gray-400 mb-1">Panjang</p>
                        <p class="text-sm font-medium text-gray-800">{{ $baby->panjang_lahir }} cm</p>
                    </div>
                </div>
            @else
                <p class="text-sm text-gray-400">Data bayi tidak tersedia.</p>
            @endif
        </div>

        <div class="flex items-center justify-between mt-6">
            <a href="{{ route('admin.patients.show', $delivery->pregnancy->patient) }}" class="text-sm text-pink-600 hover:text-pink-700">Lihat Pasien</a>
            <form method="POST" action="{{ route('admin.deliveries.destroy', $delivery) }}" onsubmit="return confirm('Hapus data persalinan ini?')">
                @csrf
                @method('DELETE')
                <button class="text-sm text-red-500 hover:text-red-700">Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection
