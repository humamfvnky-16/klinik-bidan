<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Pasien') — Klinik Bidan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased">

{{-- Mobile-first layout --}}
<div class="min-h-screen pb-20">
    {{-- Header --}}
    <header class="bg-white border-b border-gray-200 sticky top-0 z-10">
        <div class="max-w-3xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-pink-500 rounded-lg flex items-center justify-center text-white font-bold text-sm">K</div>
                <span class="font-semibold text-gray-800 text-sm">Klinik Bidan</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-xs text-gray-400 hover:text-gray-600">Keluar</button>
            </form>
        </div>
    </header>

    {{-- Flash --}}
    @if(session('success'))
    <div class="max-w-3xl mx-auto px-4 mt-3">
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
            ✓ {{ session('success') }}
        </div>
    </div>
    @endif

    {{-- Content --}}
    <main class="max-w-3xl mx-auto px-4 py-4">
        @yield('content')
    </main>
</div>

{{-- Bottom Nav --}}
<nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-10">
    <div class="max-w-3xl mx-auto flex justify-around py-2">
        @php
        $navItems = [
            ['route' => 'pasien.dashboard',           'icon' => '🏠', 'label' => 'Home'],
            ['route' => 'pasien.appointments.index',   'icon' => '📅', 'label' => 'Jadwal'],
            ['route' => 'pasien.riwayat',              'icon' => '📋', 'label' => 'Riwayat'],
            ['route' => 'pasien.imunisasi',            'icon' => '💉', 'label' => 'Imunisasi'],
            ['route' => 'pasien.tagihan',              'icon' => '🧾', 'label' => 'Tagihan'],
        ];
        @endphp
        @foreach($navItems as $item)
        <a href="{{ route($item['route']) }}"
           class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-lg
                  {{ request()->routeIs($item['route']) ? 'text-pink-500' : 'text-gray-400' }}">
            <span class="text-xl leading-none">{{ $item['icon'] }}</span>
            <span class="text-[10px]">{{ $item['label'] }}</span>
        </a>
        @endforeach
    </div>
</nav>

@stack('scripts')
</body>
</html>