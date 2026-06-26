@extends('layouts.admin')

@section('title', 'Edit Pemeriksaan')
@section('page-title', 'Edit Pemeriksaan ANC')

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('admin.examinations.update', $examination) }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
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
            <label class="block text-sm font-medium text-gray-700 mb-1">Pasien</label>
            <select name="patient_id" required
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}" @selected(old('patient_id', $examination->patient_id) == $patient->id)>
                        {{ $patient->no_rm_formatted }} · {{ $patient->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Periksa</label>
                <input type="date" name="tgl_periksa" value="{{ old('tgl_periksa', $examination->tgl_periksa?->toDateString()) }}" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Usia Kehamilan (mg)</label>
                <input type="number" name="usia_kehamilan" value="{{ old('usia_kehamilan', $examination->usia_kehamilan) }}" min="0"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tekanan Darah</label>
                <input name="tekanan_darah" value="{{ old('tekanan_darah', $examination->tekanan_darah) }}" placeholder="120/80"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">BB (kg)</label>
                <input type="number" step="0.01" name="berat_badan" value="{{ old('berat_badan', $examination->berat_badan) }}" min="0"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">TFU (cm)</label>
                <input type="number" step="0.01" name="tinggi_fundus" value="{{ old('tinggi_fundus', $examination->tinggi_fundus) }}" min="0"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">DJJ</label>
                <input type="number" name="djj" value="{{ old('djj', $examination->djj) }}" min="0"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Keluhan</label>
            <textarea name="keluhan" rows="2"
                      class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">{{ old('keluhan', $examination->keluhan) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Assessment</label>
                <textarea name="assessment" rows="3"
                          class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">{{ old('assessment', $examination->assessment) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Plan</label>
                <textarea name="plan" rows="3"
                          class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">{{ old('plan', $examination->plan) }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tindakan</label>
                <textarea name="tindakan" rows="3"
                          class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">{{ old('tindakan', $examination->tindakan) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Obat Diberikan</label>
                <textarea name="obat_diberikan" rows="3"
                          class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">{{ old('obat_diberikan', $examination->obat_diberikan) }}</textarea>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jadwal Kontrol (opsional)</label>
            <input type="date" name="jadwal_kontrol" value="{{ old('jadwal_kontrol', $examination->jadwal_kontrol?->toDateString()) }}"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.examinations.show', $examination) }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
            <button class="bg-pink-500 hover:bg-pink-600 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
