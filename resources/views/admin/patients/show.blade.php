@extends('layouts.admin')

@section('title', 'Detail Pasien')
@section('page-title', 'Detail Pasien')

@section('header-actions')
    <a href="{{ route('admin.patients.edit', $patient) }}"
       class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm px-4 py-2 rounded-lg transition">
        Edit
    </a>
@endsection

@section('content')
<div class="max-w-5xl space-y-6">
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-start justify-between gap-6">
            <div class="flex items-center gap-4">
                @if($patient->foto)
                    <img src="{{ Storage::url($patient->foto) }}" class="w-16 h-16 rounded-xl object-cover border border-gray-200">
                @else
                    <div class="w-16 h-16 rounded-xl bg-pink-100 flex items-center justify-center text-pink-600 font-semibold text-2xl">
                        {{ substr($patient->nama, 0, 1) }}
                    </div>
                @endif
                <div>
                    <p class="text-sm text-gray-400">{{ $patient->no_rm_formatted }}</p>
                    <h2 class="text-2xl font-bold text-gray-800">{{ $patient->nama }}</h2>
                    <p class="text-sm text-gray-500">{{ $patient->tempat_lahir }}{{ $patient->tempat_lahir ? ',' : '' }} {{ $patient->tgl_lahir->format('d M Y') }} · {{ $patient->umur }} th</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.appointments.create') }}?patient_id={{ $patient->id }}"
                   class="bg-pink-500 hover:bg-pink-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                    + Jadwal
                </a>
                <a href="{{ route('admin.invoices.create') }}?patient_id={{ $patient->id }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                    + Invoice
                </a>
                <a href="{{ route('admin.pregnancies.create') }}?patient_id={{ $patient->id }}"
                   class="bg-purple-500 hover:bg-purple-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                    + Kehamilan
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">Telepon</p>
                <p class="text-sm font-medium text-gray-800">{{ $patient->phone ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">NIK</p>
                <p class="text-sm font-medium text-gray-800">{{ $patient->nik ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-1">BPJS</p>
                <p class="text-sm font-medium text-gray-800">{{ $patient->is_bpjs ? ($patient->no_bpjs ?: 'BPJS') : 'Umum' }}</p>
            </div>
        </div>

        <div class="flex items-center justify-between mt-6">
            <div class="text-sm text-gray-500">
                Akun: {{ $patient->user?->email ?? '-' }}
            </div>
            <form method="POST" action="{{ route('admin.patients.destroy', $patient) }}" onsubmit="return confirm('Hapus pasien ini?')">
                @csrf
                @method('DELETE')
                <button class="text-sm text-red-500 hover:text-red-700">Hapus</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="font-semibold text-gray-800 mb-3">Pemeriksaan Terakhir</h3>
            <div class="space-y-2">
                @forelse($patient->examinations as $ex)
                    <a href="{{ route('admin.examinations.show', $ex) }}" class="block border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition">
                        <p class="text-sm font-medium text-gray-800">{{ $ex->tgl_periksa?->format('d M Y') }}</p>
                        <p class="text-xs text-gray-400">TD: {{ $ex->tekanan_darah ?? '-' }} · BB: {{ $ex->berat_badan ?? '-' }}</p>
                    </a>
                @empty
                    <p class="text-sm text-gray-400">Belum ada pemeriksaan.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="font-semibold text-gray-800 mb-3">Appointment Terakhir</h3>
            <div class="space-y-2">
                @forelse($patient->appointments as $ap)
                    <a href="{{ route('admin.appointments.show', $ap) }}" class="block border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition">
                        <p class="text-sm font-medium text-gray-800">{{ $ap->tgl_appointment?->format('d M Y') }} · {{ $ap->jam_appointment }}</p>
                        <p class="text-xs text-gray-400">{{ $ap->keperluan }} · {{ $ap->status }}</p>
                    </a>
                @empty
                    <p class="text-sm text-gray-400">Belum ada appointment.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="font-semibold text-gray-800 mb-3">Invoice Terakhir</h3>
            <div class="space-y-2">
                @forelse($patient->invoices as $inv)
                    <a href="{{ route('admin.invoices.show', $inv) }}" class="block border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition">
                        <p class="text-sm font-medium text-gray-800">{{ $inv->no_invoice }}</p>
                        <p class="text-xs text-gray-400">Rp {{ number_format($inv->total, 0, ',', '.') }} · {{ $inv->status_label['label'] }}</p>
                    </a>
                @empty
                    <p class="text-sm text-gray-400">Belum ada invoice.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
