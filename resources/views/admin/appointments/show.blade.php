@extends('layouts.admin')

@section('title', 'Detail Jadwal')
@section('page-title', 'Detail Appointment')

@section('header-actions')
    <a href="{{ route('admin.appointments.edit', $appointment) }}"
       class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm px-4 py-2 rounded-lg transition">
        Edit
    </a>
@endsection

@section('content')
<div class="max-w-3xl space-y-4">
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-gray-400">Pasien</p>
                <p class="text-xl font-bold text-gray-800">{{ $appointment->patient->nama }}</p>
                <p class="text-sm text-gray-500">{{ $appointment->patient->no_rm_formatted }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-400">Jadwal</p>
                <p class="text-lg font-semibold text-gray-800">{{ $appointment->tgl_appointment?->format('d M Y') }}</p>
                <p class="text-sm text-gray-500">{{ $appointment->jam_appointment }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">Keperluan</p>
                <p class="text-sm font-medium text-gray-800">{{ $appointment->keperluan }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">Status</p>
                <p class="text-sm font-medium text-gray-800">{{ ucfirst($appointment->status) }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4 md:col-span-2">
                <p class="text-xs text-gray-400 mb-1">Catatan</p>
                <p class="text-sm text-gray-700">{{ $appointment->catatan ?: '-' }}</p>
            </div>
        </div>

        <div class="flex items-center justify-between mt-6">
            <a href="{{ route('admin.patients.show', $appointment->patient) }}" class="text-sm text-pink-600 hover:text-pink-700">Lihat Pasien</a>
            <form method="POST" action="{{ route('admin.appointments.destroy', $appointment) }}" onsubmit="return confirm('Hapus jadwal ini?')">
                @csrf
                @method('DELETE')
                <button class="text-sm text-red-500 hover:text-red-700">Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection
