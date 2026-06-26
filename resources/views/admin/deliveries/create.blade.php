@extends('layouts.admin')

@section('title', 'Persalinan Baru')
@section('page-title', 'Tambah Data Persalinan')

@section('content')
<div class="max-w-3xl">
    @if($pregnancies->count() === 0)
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <p class="text-sm text-gray-600">Belum ada kehamilan aktif. Buat data kehamilan dulu sebelum mencatat persalinan.</p>
            <div class="mt-4">
                <a href="{{ route('admin.pregnancies.create') }}" class="text-sm text-pink-600 hover:text-pink-700">Tambah Kehamilan</a>
            </div>
        </div>
    @else
    <form method="POST" action="{{ route('admin.deliveries.store') }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
        @csrf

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
            <label class="block text-sm font-medium text-gray-700 mb-1">Kehamilan (Aktif)</label>
            <select name="pregnancy_id" required
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                <option value="">Pilih kehamilan</option>
                @foreach($pregnancies as $preg)
                    <option value="{{ $preg->id }}" @selected(old('pregnancy_id') == $preg->id)>
                        {{ $preg->patient->no_rm_formatted }} · {{ $preg->patient->nama }} · HPL {{ $preg->hpl?->format('d M Y') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal & Jam Persalinan</label>
                <input type="datetime-local" name="tgl_persalinan" value="{{ old('tgl_persalinan') }}" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis</label>
                <select name="jenis" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                    @foreach(['normal' => 'Normal', 'sc' => 'SC', 'vakum' => 'Vakum', 'forcep' => 'Forcep'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('jenis', 'normal') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi Ibu</label>
                <select name="kondisi_ibu" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                    @foreach(['baik' => 'Baik', 'sedang' => 'Sedang', 'kritis' => 'Kritis'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('kondisi_ibu', 'baik') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Komplikasi (opsional)</label>
                <textarea name="komplikasi" rows="3"
                          class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">{{ old('komplikasi') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tindakan (opsional)</label>
                <textarea name="tindakan" rows="3"
                          class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">{{ old('tindakan') }}</textarea>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (opsional)</label>
            <textarea name="catatan" rows="3"
                      class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">{{ old('catatan') }}</textarea>
        </div>

        <div class="border-t border-gray-100 pt-5">
            <h3 class="font-semibold text-gray-800 mb-4">Data Bayi</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama (opsional)</label>
                    <input name="baby_nama" value="{{ old('baby_nama') }}"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                    <select name="baby_jenis_kelamin" required
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                        <option value="L" @selected(old('baby_jenis_kelamin') === 'L')>Laki-laki</option>
                        <option value="P" @selected(old('baby_jenis_kelamin', 'P') === 'P')>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Berat Lahir (kg)</label>
                    <input type="number" step="0.01" name="baby_berat_lahir" value="{{ old('baby_berat_lahir') }}" required min="0"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Panjang Lahir (cm)</label>
                    <input type="number" step="0.01" name="baby_panjang_lahir" value="{{ old('baby_panjang_lahir') }}" required min="0"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lingkar Kepala (cm)</label>
                    <input type="number" step="0.01" name="baby_lingkar_kepala" value="{{ old('baby_lingkar_kepala') }}" min="0"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">APGAR 1</label>
                    <input type="number" name="baby_apgar_1" value="{{ old('baby_apgar_1') }}" min="0"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">APGAR 5</label>
                    <input type="number" name="baby_apgar_5" value="{{ old('baby_apgar_5') }}" min="0"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi Bayi</label>
                    <select name="baby_kondisi" required
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                        @foreach(['baik' => 'Baik', 'sedang' => 'Sedang', 'kritis' => 'Kritis'] as $k => $v)
                            <option value="{{ $k }}" @selected(old('baby_kondisi', 'baik') === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.deliveries.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
            <button class="bg-pink-500 hover:bg-pink-600 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                Simpan
            </button>
        </div>
    </form>
    @endif
</div>
@endsection
