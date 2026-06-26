@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Admin')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-xs text-gray-400">Pasien Hari Ini</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['pasien_hari_ini'] ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-xs text-gray-400">Total Pasien</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_pasien'] ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-xs text-gray-400">Ibu Hamil Aktif</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['ibu_hamil_aktif'] ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-xs text-gray-400">Pendapatan Hari Ini</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">Rp {{ number_format($stats['pendapatan_hari_ini'] ?? 0, 0, ',', '.') }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Akses Cepat</h3>
        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('admin.patients.create') }}" class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                <p class="text-sm font-medium text-gray-800">+ Pasien Baru</p>
                <p class="text-xs text-gray-400 mt-1">Daftarkan pasien</p>
            </a>
            <a href="{{ route('admin.appointments.create') }}" class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                <p class="text-sm font-medium text-gray-800">+ Jadwal</p>
                <p class="text-xs text-gray-400 mt-1">Buat appointment</p>
            </a>
            <a href="{{ route('admin.invoices.create') }}" class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                <p class="text-sm font-medium text-gray-800">+ Invoice</p>
                <p class="text-xs text-gray-400 mt-1">Buat tagihan</p>
            </a>
            <a href="{{ route('admin.queues.index') }}" class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                <p class="text-sm font-medium text-gray-800">Antrean</p>
                <p class="text-xs text-gray-400 mt-1">Kelola antrean</p>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Panduan Singkat</h3>
        <div class="space-y-2 text-sm text-gray-600">
            <p>1. Buat pasien atau pastikan pasien sudah terdaftar.</p>
            <p>2. Buat appointment untuk hari ini / mendatang.</p>
            <p>3. Dari appointment hari ini, kelola antrean.</p>
            <p>4. Buat invoice dan catat pembayaran tunai atau Midtrans.</p>
        </div>
    </div>
</div>
@endsection
