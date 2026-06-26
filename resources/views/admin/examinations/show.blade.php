@extends('layouts.admin')

@section('title', 'Detail Pemeriksaan')
@section('page-title', 'Detail Pemeriksaan ANC')

@section('header-actions')
    <a href="{{ route('admin.examinations.edit', $examination) }}"
       class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm px-4 py-2 rounded-lg transition">
        Edit
    </a>
@endsection

@section('content')
<div class="max-w-4xl space-y-4">
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-gray-400">Pasien</p>
                <p class="text-xl font-bold text-gray-800">{{ $examination->patient->nama }}</p>
                <p class="text-sm text-gray-500">{{ $examination->patient->no_rm_formatted }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-400">Tanggal Periksa</p>
                <p class="text-lg font-semibold text-gray-800">{{ $examination->tgl_periksa?->format('d M Y') }}</p>
                <p class="text-sm text-gray-500">Dicatat oleh: {{ $examination->admin?->name ?? '-' }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">Usia (mg)</p>
                <p class="text-sm font-medium text-gray-800">{{ $examination->usia_kehamilan ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">Tekanan Darah</p>
                <p class="text-sm font-medium text-gray-800">{{ $examination->tekanan_darah ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">BB</p>
                <p class="text-sm font-medium text-gray-800">{{ $examination->berat_badan ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">TFU</p>
                <p class="text-sm font-medium text-gray-800">{{ $examination->tinggi_fundus ?? '-' }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">Keluhan</p>
                <p class="text-sm text-gray-700 whitespace-pre-line">{{ $examination->keluhan ?: '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">Jadwal Kontrol</p>
                <p class="text-sm text-gray-700">{{ $examination->jadwal_kontrol?->format('d M Y') ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">Assessment</p>
                <p class="text-sm text-gray-700 whitespace-pre-line">{{ $examination->assessment ?: '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">Plan</p>
                <p class="text-sm text-gray-700 whitespace-pre-line">{{ $examination->plan ?: '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4 md:col-span-2">
                <p class="text-xs text-gray-400 mb-1">Tindakan & Obat</p>
                <p class="text-sm text-gray-700 whitespace-pre-line">{{ trim(($examination->tindakan ?: '') . "\n" . ($examination->obat_diberikan ?: '')) ?: '-' }}</p>
            </div>
        </div>

        <div class="flex items-center justify-between mt-6">
            <a href="{{ route('admin.patients.show', $examination->patient) }}" class="text-sm text-pink-600 hover:text-pink-700">Lihat Pasien</a>
            <form method="POST" action="{{ route('admin.examinations.destroy', $examination) }}" onsubmit="return confirm('Hapus pemeriksaan ini?')">
                @csrf
                @method('DELETE')
                <button class="text-sm text-red-500 hover:text-red-700">Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection
