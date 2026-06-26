@extends('layouts.admin')

@section('title', 'Edit Imunisasi')
@section('page-title', 'Edit Imunisasi')

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('admin.immunizations.update', $immunization) }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
        @csrf
        @method('PUT')

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bayi</label>
            <select name="baby_id" required
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                @foreach($babies as $baby)
                    <option value="{{ $baby->id }}" @selected(old('baby_id', $immunization->baby_id) == $baby->id)>
                        {{ $baby->delivery->pregnancy->patient->no_rm_formatted }} · {{ $baby->delivery->pregnancy->patient->nama }} · {{ $baby->nama ?: 'Bayi' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Vaksin</label>
                <input name="jenis_vaksin" value="{{ old('jenis_vaksin', $immunization->jenis_vaksin) }}" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dosis Ke</label>
                <input type="number" name="dosis_ke" value="{{ old('dosis_ke', $immunization->dosis_ke) }}" min="1"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Imunisasi</label>
                <input type="date" name="tgl_imunisasi" value="{{ old('tgl_imunisasi', $immunization->tgl_imunisasi?->toDateString()) }}" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jadwal Berikutnya (opsional)</label>
                <input type="date" name="jadwal_berikutnya" value="{{ old('jadwal_berikutnya', $immunization->jadwal_berikutnya?->toDateString()) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">No Batch (opsional)</label>
                <input name="no_batch" value="{{ old('no_batch', $immunization->no_batch) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (opsional)</label>
                <textarea name="catatan" rows="3"
                          class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">{{ old('catatan', $immunization->catatan) }}</textarea>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.immunizations.show', $immunization) }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
            <button class="bg-pink-500 hover:bg-pink-600 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
