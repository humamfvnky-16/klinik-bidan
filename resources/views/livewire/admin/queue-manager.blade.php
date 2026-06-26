<div>
    {{-- Sedang dipanggil --}}
    @php $dipanggil = $queues->where('status', 'dipanggil')->first(); @endphp

    @if($dipanggil)
    <div class="mb-6 bg-pink-50 border-2 border-pink-200 rounded-xl px-6 py-5 flex items-center justify-between">
        <div>
            <p class="text-xs text-pink-400 font-medium uppercase tracking-wide mb-1">Sedang Dipanggil</p>
            <p class="text-5xl font-bold text-pink-600 font-mono">{{ $dipanggil->no_antrian }}</p>
            <p class="text-lg text-pink-700 font-medium mt-1">{{ $dipanggil->appointment->patient->nama }}</p>
        </div>
        <div class="flex gap-2">
            <button wire:click="selesai('{{ $dipanggil->id }}')"
                    class="bg-green-500 hover:bg-green-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                ✓ Selesai
            </button>
            <button wire:click="skip('{{ $dipanggil->id }}')"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm px-4 py-2 rounded-lg transition">
                Skip
            </button>
        </div>
    </div>
    @endif

    {{-- List antrean --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">Antrean Hari Ini</h3>
            <span class="text-sm text-gray-400">{{ now()->format('d M Y') }}</span>
        </div>

        <div class="divide-y divide-gray-100">
            @forelse($queues->whereIn('status', ['menunggu', 'dipanggil']) as $queue)
            <div class="flex items-center justify-between px-5 py-3 {{ $queue->status === 'dipanggil' ? 'bg-pink-50' : 'hover:bg-gray-50' }} transition">
                <div class="flex items-center gap-4">
                    <span class="text-2xl font-bold font-mono {{ $queue->status === 'dipanggil' ? 'text-pink-600' : 'text-gray-700' }}">
                        {{ $queue->no_antrian }}
                    </span>
                    <div>
                        <p class="font-medium text-gray-800 text-sm">{{ $queue->appointment->patient->nama }}</p>
                        <p class="text-xs text-gray-400">{{ $queue->appointment->keperluan }} · {{ $queue->appointment->jam_appointment }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs px-2 py-1 rounded-full
                        {{ $queue->status === 'menunggu' ? 'bg-yellow-50 text-yellow-600' : 'bg-pink-50 text-pink-600' }}">
                        {{ ucfirst($queue->status) }}
                    </span>
                    @if($queue->status === 'menunggu')
                    <button wire:click="panggil('{{ $queue->id }}')"
                            class="text-xs bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 rounded-lg transition">
                        Panggil
                    </button>
                    @endif
                </div>
            </div>
            @empty
            <div class="px-5 py-10 text-center text-gray-400 text-sm">
                Tidak ada antrean hari ini.
            </div>
            @endforelse
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-4 mt-4">
        @php
            $menunggu = $queues->where('status', 'menunggu')->count();
            $selesai  = $queues->where('status', 'selesai')->count();
            $total    = $queues->count();
        @endphp
        <div class="bg-yellow-50 rounded-lg p-4 text-center">
            <p class="text-2xl font-bold text-yellow-600">{{ $menunggu }}</p>
            <p class="text-xs text-yellow-500 mt-1">Menunggu</p>
        </div>
        <div class="bg-green-50 rounded-lg p-4 text-center">
            <p class="text-2xl font-bold text-green-600">{{ $selesai }}</p>
            <p class="text-xs text-green-500 mt-1">Selesai</p>
        </div>
        <div class="bg-gray-50 rounded-lg p-4 text-center">
            <p class="text-2xl font-bold text-gray-600">{{ $total }}</p>
            <p class="text-xs text-gray-500 mt-1">Total</p>
        </div>
    </div>
</div>