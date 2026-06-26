@extends('layouts.admin')

@section('title', 'Edit Jadwal')
@section('page-title', 'Edit Appointment')

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.appointments.update', $appointment) }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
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
                    <option value="{{ $patient->id }}"
                        @selected(old('patient_id', $appointment->patient_id) == $patient->id)>
                        {{ $patient->no_rm_formatted }} · {{ $patient->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                <input type="date" name="tgl_appointment" value="{{ old('tgl_appointment', $appointment->tgl_appointment?->toDateString()) }}" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jam</label>
                <input type="time" name="jam_appointment" value="{{ old('jam_appointment', $appointment->jam_appointment) }}" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Keperluan</label>
            <input name="keperluan" value="{{ old('keperluan', $appointment->keperluan) }}" required
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (opsional)</label>
            <textarea name="catatan" rows="3"
                      class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">{{ old('catatan', $appointment->catatan) }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.appointments.show', $appointment) }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
            <button class="bg-pink-500 hover:bg-pink-600 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
