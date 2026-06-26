@extends('layouts.admin')

@section('title', 'Imunisasi')
@section('page-title', 'Data Imunisasi')

@section('header-actions')
    <a href="{{ route('admin.immunizations.create') }}"
       class="bg-pink-500 hover:bg-pink-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
        + Imunisasi
    </a>
@endsection

@section('content')
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Tanggal</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Bayi</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Pasien</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Vaksin</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Dosis</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($immunizations as $immunization)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3 text-gray-700">{{ $immunization->tgl_imunisasi?->format('d M Y') }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $immunization->baby->nama ?: '-' }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $immunization->baby->delivery->pregnancy->patient->nama }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $immunization->jenis_vaksin }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $immunization->dosis_ke }}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.immunizations.show', $immunization) }}" class="text-xs text-pink-500 hover:text-pink-700 font-medium">Detail</a>
                                <a href="{{ route('admin.immunizations.edit', $immunization) }}" class="text-xs text-gray-500 hover:text-gray-700">Edit</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-gray-400 text-sm">
                            Belum ada data imunisasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($immunizations->hasPages())
        <div class="px-5 py-4 border-t border-gray-100">
            {{ $immunizations->links() }}
        </div>
    @endif
</div>
@endsection
