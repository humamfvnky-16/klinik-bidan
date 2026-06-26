@extends('layouts.admin')

@section('title', 'Edit Kehamilan')
@section('page-title', 'Edit Kehamilan')

@section('content')
<div class="max-w-3xl space-y-4">
    <form method="POST" action="{{ route('admin.pregnancies.update', $pregnancy) }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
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
                @foreach($patients as $p)
                    <option value="{{ $p->id }}" @selected(old('patient_id', $pregnancy->patient_id) == $p->id)>
                        {{ $p->no_rm_formatted }} · {{ $p->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">HPHT</label>
                <input type="date" name="hpht" value="{{ old('hpht', $pregnancy->hpht?->toDateString()) }}" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">HPL</label>
                <input type="date" name="hpl" value="{{ old('hpl', $pregnancy->hpl?->toDateString()) }}" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">GPA (opsional)</label>
                <input name="gpa" value="{{ old('gpa', $pregnancy->gpa) }}" placeholder="G2P1A0"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Risiko</label>
                <select name="risiko" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                    @foreach(['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('risiko', $pregnancy->risiko) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                    @foreach(['aktif' => 'Aktif', 'selesai' => 'Selesai', 'keguguran' => 'Keguguran'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('status', $pregnancy->status) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (opsional)</label>
                <textarea name="catatan" rows="3"
                          class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">{{ old('catatan', $pregnancy->catatan) }}</textarea>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.pregnancies.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
            <button class="bg-pink-500 hover:bg-pink-600 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                Simpan
            </button>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.pregnancies.destroy', $pregnancy) }}" onsubmit="return confirm('Hapus data kehamilan ini?')"
          class="bg-white rounded-xl border border-gray-200 p-5 flex items-center justify-between">
        @csrf
        @method('DELETE')
        <p class="text-sm text-gray-600">Hapus data ini akan memindahkannya ke arsip.</p>
        <button class="text-sm text-red-500 hover:text-red-700">Hapus</button>
    </form>
</div>
@endsection
