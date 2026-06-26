<div class="relative">
    <input
        type="text"
        wire:model.live.debounce.300ms="search"
        placeholder="Cari nama, No. RM, atau NIK..."
        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300"
    >

    @if($showResults)
    <div class="absolute z-50 top-full mt-1 left-0 right-0 bg-white border border-gray-200 rounded-lg shadow-lg overflow-hidden">
        @forelse($patients as $patient)
        <button
            type="button"
            wire:click="selectPatient('{{ $patient->id }}', '{{ $patient->nama }}')"
            class="w-full text-left px-4 py-3 hover:bg-pink-50 transition flex items-center gap-3 border-b border-gray-50 last:border-0">
            <div class="w-8 h-8 rounded-full bg-pink-100 flex items-center justify-center text-pink-600 text-xs font-bold shrink-0">
                {{ substr($patient->nama, 0, 1) }}
            </div>
            <div>
                <p class="text-sm font-medium text-gray-800">{{ $patient->nama }}</p>
                <p class="text-xs text-gray-400">{{ $patient->no_rm_formatted }} · {{ $patient->phone }}</p>
            </div>
        </button>
        @empty
        <div class="px-4 py-3 text-sm text-gray-400 text-center">Pasien tidak ditemukan.</div>
        @endforelse
    </div>
    @endif
</div>