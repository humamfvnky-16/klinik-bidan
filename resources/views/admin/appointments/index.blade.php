@extends('layouts.admin')

@section('title', 'Jadwal')
@section('page-title', 'Jadwal Appointment')

@section('header-actions')
    <a href="{{ route('admin.appointments.create') }}"
       class="bg-pink-500 hover:bg-pink-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
        + Jadwal Baru
    </a>
@endsection

@section('content')
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Tanggal</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Pasien</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Keperluan</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Antrean</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($appointments as $appointment)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3">
                            <p class="font-medium text-gray-800">{{ $appointment->tgl_appointment?->format('d M Y') }}</p>
                            <p class="text-xs text-gray-400">{{ $appointment->jam_appointment }}</p>
                        </td>
                        <td class="px-5 py-3">
                            <p class="font-medium text-gray-800">{{ $appointment->patient->nama }}</p>
                            <p class="text-xs text-gray-400">{{ $appointment->patient->no_rm_formatted }}</p>
                        </td>
                        <td class="px-5 py-3 text-gray-700">{{ $appointment->keperluan }}</td>
                        <td class="px-5 py-3">
                            <span class="text-xs px-2 py-1 rounded-full bg-gray-50 text-gray-600">
                                {{ ucfirst($appointment->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            @if($appointment->queue)
                                <span class="font-mono text-xs bg-pink-50 text-pink-600 px-2 py-1 rounded">{{ $appointment->queue->no_antrian }}</span>
                            @else
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.appointments.show', $appointment) }}" class="text-xs text-pink-500 hover:text-pink-700 font-medium">Detail</a>
                                <a href="{{ route('admin.appointments.edit', $appointment) }}" class="text-xs text-gray-500 hover:text-gray-700">Edit</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-gray-400 text-sm">
                            Belum ada appointment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($appointments->hasPages())
        <div class="px-5 py-4 border-t border-gray-100">
            {{ $appointments->links() }}
        </div>
    @endif
</div>
@endsection
