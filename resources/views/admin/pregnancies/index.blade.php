@extends('layouts.admin')

@section('title', 'Kehamilan')
@section('page-title', 'Data Kehamilan')

@section('header-actions')
    <a href="{{ route('admin.pregnancies.create') }}"
       class="bg-pink-500 hover:bg-pink-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
        + Kehamilan
    </a>
@endsection

@section('content')
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Pasien</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">HPHT</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">HPL</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Risiko</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pregnancies as $pregnancy)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3">
                            <p class="font-medium text-gray-800">{{ $pregnancy->patient->nama }}</p>
                            <p class="text-xs text-gray-400">{{ $pregnancy->patient->no_rm_formatted }}</p>
                        </td>
                        <td class="px-5 py-3 text-gray-700">{{ $pregnancy->hpht?->format('d M Y') }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $pregnancy->hpl?->format('d M Y') }}</td>
                        <td class="px-5 py-3 text-gray-700 capitalize">{{ $pregnancy->risiko }}</td>
                        <td class="px-5 py-3 text-gray-700 capitalize">{{ $pregnancy->status }}</td>
                        <td class="px-5 py-3">
                            <a href="{{ route('admin.pregnancies.edit', $pregnancy) }}" class="text-xs text-gray-600 hover:text-gray-800">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-gray-400 text-sm">
                            Belum ada data kehamilan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pregnancies->hasPages())
        <div class="px-5 py-4 border-t border-gray-100">
            {{ $pregnancies->links() }}
        </div>
    @endif
</div>
@endsection
