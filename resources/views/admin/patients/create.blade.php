@extends('layouts.admin')

@section('title', 'Pasien Baru')
@section('page-title', 'Tambah Pasien')

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('admin.patients.store') }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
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

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                <input name="nama" value="{{ old('nama') }}" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">NIK (opsional)</label>
                <input name="nik" value="{{ old('nik') }}" maxlength="16"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" value="{{ old('tgl_lahir') }}" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                <select name="jenis_kelamin" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                    <option value="P" @selected(old('jenis_kelamin', 'P') === 'P')>Perempuan</option>
                    <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Telepon (opsional)</label>
                <input name="phone" value="{{ old('phone') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Akun Pasien (opsional)</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat (opsional)</label>
                <textarea name="alamat" rows="3"
                          class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">{{ old('alamat') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Gol. Darah (opsional)</label>
                <select name="gol_darah"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                    <option value="">-</option>
                    @foreach(['A','B','AB','O','-'] as $gd)
                        <option value="{{ $gd }}" @selected(old('gol_darah') === $gd)>{{ $gd }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-3 pt-6">
                <input type="hidden" name="is_bpjs" value="0">
                <input type="checkbox" name="is_bpjs" value="1" @checked(old('is_bpjs')) class="rounded border-gray-300 text-pink-500 focus:ring-pink-300">
                <label class="text-sm text-gray-700">Menggunakan BPJS</label>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No. BPJS (opsional)</label>
                <input name="no_bpjs" value="{{ old('no_bpjs') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Suami (opsional)</label>
                <input name="nama_suami" value="{{ old('nama_suami') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir (opsional)</label>
                <input name="tempat_lahir" value="{{ old('tempat_lahir') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Foto (opsional)</label>
                <input type="file" name="foto" accept="image/*"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white">
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.patients.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
            <button class="bg-pink-500 hover:bg-pink-600 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
