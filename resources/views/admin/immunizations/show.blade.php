@extends('layouts.admin')

@section('title', 'Detail Imunisasi')
@section('page-title', 'Detail Imunisasi')

@section('header-actions')
    <a href="{{ route('admin.immunizations.edit', $immunization) }}"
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
                <p class="text-xl font-bold text-gray-800">{{ $immunization->baby->delivery->pregnancy->patient->nama }}</p>
                <p class="text-sm text-gray-500">{{ $immunization->baby->delivery->pregnancy->patient->no_rm_formatted }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-400">Tanggal Imunisasi</p>
                <p class="text-lg font-semibold text-gray-800">{{ $immunization->tgl_imunisasi?->format('d M Y') }}</p>
                <p class="text-sm text-gray-500">Dicatat oleh: {{ $immunization->admin?->name ?? '-' }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">Bayi</p>
                <p class="text-sm font-medium text-gray-800">{{ $immunization->baby->nama ?: 'Bayi' }}</p>
                <p class="text-xs text-gray-400">JK: {{ $immunization->baby->jenis_kelamin }} · BB: {{ $immunization->baby->berat_lahir }}kg</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">Vaksin</p>
                <p class="text-sm font-medium text-gray-800">{{ $immunization->jenis_vaksin }}</p>
                <p class="text-xs text-gray-400">Dosis: {{ $immunization->dosis_ke }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">Jadwal Berikutnya</p>
                <p class="text-sm text-gray-700">{{ $immunization->jadwal_berikutnya?->format('d M Y') ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">No Batch</p>
                <p class="text-sm text-gray-700">{{ $immunization->no_batch ?: '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4 md:col-span-2">
                <p class="text-xs text-gray-400 mb-1">Catatan</p>
                <p class="text-sm text-gray-700 whitespace-pre-line">{{ $immunization->catatan ?: '-' }}</p>
            </div>
        </div>

        <div class="flex items-center justify-between mt-6">
            <a href="{{ route('admin.patients.show', $immunization->baby->delivery->pregnancy->patient) }}" class="text-sm text-pink-600 hover:text-pink-700">Lihat Pasien</a>
            <form method="POST" action="{{ route('admin.immunizations.destroy', $immunization) }}" onsubmit="return confirm('Hapus data imunisasi ini?')">
                @csrf
                @method('DELETE')
                <button class="text-sm text-red-500 hover:text-red-700">Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection
