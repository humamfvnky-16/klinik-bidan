@extends('layouts.admin')

@section('title', 'Persalinan')
@section('page-title', 'Data Persalinan')

@section('header-actions')
    <a href="{{ route('admin.deliveries.create') }}"
       class="bg-pink-500 hover:bg-pink-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
        + Persalinan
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
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Jenis</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Bayi</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($deliveries as $delivery)
                    @php $baby = $delivery->babies->first(); @endphp
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3 text-gray-700">{{ $delivery->tgl_persalinan?->format('d M Y H:i') }}</td>
                        <td class="px-5 py-3">
                            <p class="font-medium text-gray-800">{{ $delivery->pregnancy->patient->nama }}</p>
                            <p class="text-xs text-gray-400">{{ $delivery->pregnancy->patient->no_rm_formatted }}</p>
                        </td>
                        <td class="px-5 py-3 text-gray-700 uppercase">{{ $delivery->jenis }}</td>
                        <td class="px-5 py-3 text-gray-700">
                            @if($baby)
                                {{ $baby->nama ?: '-' }} · {{ $baby->jenis_kelamin }} · {{ $baby->berat_lahir }}kg
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.deliveries.show', $delivery) }}" class="text-xs text-pink-500 hover:text-pink-700 font-medium">Detail</a>
                                <a href="{{ route('admin.deliveries.edit', $delivery) }}" class="text-xs text-gray-500 hover:text-gray-700">Edit</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-12 text-center text-gray-400 text-sm">
                            Belum ada data persalinan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($deliveries->hasPages())
        <div class="px-5 py-4 border-t border-gray-100">
            {{ $deliveries->links() }}
        </div>
    @endif
</div>
@endsection
