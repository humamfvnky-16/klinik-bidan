@extends('layouts.admin')

@section('title', 'Pemeriksaan ANC')
@section('page-title', 'Pemeriksaan ANC')

@section('header-actions')
    <a href="{{ route('admin.examinations.create') }}"
       class="bg-pink-500 hover:bg-pink-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
        + Pemeriksaan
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
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Usia</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">TD</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">BB</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($examinations as $examination)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3 text-gray-700">{{ $examination->tgl_periksa?->format('d M Y') }}</td>
                        <td class="px-5 py-3">
                            <p class="font-medium text-gray-800">{{ $examination->patient->nama }}</p>
                            <p class="text-xs text-gray-400">{{ $examination->patient->no_rm_formatted }}</p>
                        </td>
                        <td class="px-5 py-3 text-gray-700">{{ $examination->usia_kehamilan ? $examination->usia_kehamilan . ' mg' : '-' }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $examination->tekanan_darah ?? '-' }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $examination->berat_badan ?? '-' }}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.examinations.show', $examination) }}" class="text-xs text-pink-500 hover:text-pink-700 font-medium">Detail</a>
                                <a href="{{ route('admin.examinations.edit', $examination) }}" class="text-xs text-gray-500 hover:text-gray-700">Edit</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-gray-400 text-sm">
                            Belum ada pemeriksaan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($examinations->hasPages())
        <div class="px-5 py-4 border-t border-gray-100">
            {{ $examinations->links() }}
        </div>
    @endif
</div>
@endsection
