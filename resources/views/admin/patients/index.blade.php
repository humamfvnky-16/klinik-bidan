@extends('layouts.admin')

@section('title', 'Data Pasien')
@section('page-title', 'Data Pasien')

@section('header-actions')
    <a href="{{ route('admin.patients.create') }}"
       class="bg-pink-500 hover:bg-pink-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition flex items-center gap-2">
        + Pasien Baru
    </a>
@endsection

@section('content')
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    {{-- Search & Filter --}}
    <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row gap-3">
        <form method="GET" class="flex gap-3 flex-1">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama, No. RM, NIK..."
                   class="border border-gray-200 rounded-lg px-4 py-2 text-sm flex-1 focus:outline-none focus:ring-2 focus:ring-pink-300">
            <select name="status" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none">
                <option value="">Semua Status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
            <button type="submit" class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg text-sm font-medium transition">Cari</button>
        </form>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">No. RM</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Nama Pasien</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">NIK</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Telepon</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Umur</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">BPJS</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($patients as $patient)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3">
                        <span class="font-mono text-xs bg-gray-100 px-2 py-1 rounded">{{ $patient->no_rm_formatted }}</span>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            @if($patient->foto)
                                <img src="{{ Storage::url($patient->foto) }}" class="w-8 h-8 rounded-full object-cover">
                            @else
                                <div class="w-8 h-8 rounded-full bg-pink-100 flex items-center justify-center text-pink-600 font-semibold text-xs">
                                    {{ substr($patient->nama, 0, 1) }}
                                </div>
                            @endif
                            <div>
                                <p class="font-medium text-gray-800">{{ $patient->nama }}</p>
                                <p class="text-xs text-gray-400">{{ $patient->tempat_lahir }}, {{ $patient->tgl_lahir->format('d M Y') }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-gray-500 font-mono text-xs">{{ $patient->nik ?? '-' }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $patient->phone ?? '-' }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $patient->umur }} th</td>
                    <td class="px-5 py-3">
                        @if($patient->is_bpjs)
                            <span class="bg-blue-50 text-blue-600 text-xs px-2 py-1 rounded-full">BPJS</span>
                        @else
                            <span class="text-gray-400 text-xs">Umum</span>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-1 rounded-full {{ $patient->is_active ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-500' }}">
                            {{ $patient->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.patients.show', $patient) }}"
                               class="text-xs text-pink-500 hover:text-pink-700 font-medium">Detail</a>
                            <a href="{{ route('admin.patients.edit', $patient) }}"
                               class="text-xs text-gray-500 hover:text-gray-700">Edit</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-5 py-12 text-center text-gray-400 text-sm">
                        Belum ada data pasien.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($patients->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $patients->links() }}
    </div>
    @endif
</div>
@endsection