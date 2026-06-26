<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Klinik Bidan') — Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50 font-sans antialiased">

{{-- Sidebar --}}
<div class="flex h-screen overflow-hidden">
    <aside class="hidden md:flex md:flex-col w-64 bg-white border-r border-gray-200 shrink-0">
        {{-- Logo --}}
        <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-100">
            <div class="w-9 h-9 bg-pink-500 rounded-xl flex items-center justify-center text-white font-bold text-lg">K</div>
            <div>
                <p class="font-semibold text-gray-800 text-sm leading-tight">Klinik Bidan</p>
                <p class="text-xs text-gray-400">Manajemen Klinik</p>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            @php
                $nav = [
                    ['route' => 'admin.patients.index',      'icon' => '👥', 'label' => 'Pasien'],
                    ['route' => 'admin.pregnancies.index',   'icon' => '🤰', 'label' => 'Kehamilan'],
                    ['route' => 'admin.appointments.index',  'icon' => '📅', 'label' => 'Jadwal'],
                    ['route' => 'admin.queues.index',        'icon' => '🔢', 'label' => 'Antrean'],
                    ['route' => 'admin.examinations.index',  'icon' => '🩺', 'label' => 'Pemeriksaan ANC'],
                    ['route' => 'admin.deliveries.index',    'icon' => '🤱', 'label' => 'Persalinan'],
                    ['route' => 'admin.immunizations.index', 'icon' => '💉', 'label' => 'Imunisasi'],
                    ['route' => 'admin.invoices.index',      'icon' => '🧾', 'label' => 'Pembayaran'],
                    ['route' => 'admin.reports.index',       'icon' => '📊', 'label' => 'Laporan'],
                ];
            @endphp

            @foreach($nav as $item)
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition
                      {{ request()->routeIs($item['route']) ? 'bg-pink-50 text-pink-600 font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="text-base">{{ $item['icon'] }}</span>
                {{ $item['label'] }}
            </a>
            @endforeach

            @if(auth()->user()->isSuperAdmin())
            <div class="pt-3 border-t border-gray-100 mt-3">
                <p class="px-3 text-xs text-gray-400 uppercase tracking-wider mb-1">Super Admin</p>
                <a href="{{ route('super-admin.users.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">
                    <span>⚙️</span> Kelola User
                </a>
                <a href="{{ route('super-admin.audit-log') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">
                    <span>📋</span> Audit Log
                </a>
            </div>
            @endif
        </nav>

        {{-- User info --}}
        <div class="px-4 py-4 border-t border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-pink-100 flex items-center justify-center text-pink-600 font-semibold text-sm">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400 capitalize">{{ auth()->user()->getRoleNames()->first() }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-gray-400 hover:text-gray-600 text-xs">Keluar</button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main content --}}
    <div class="flex-1 flex flex-col overflow-hidden">
        {{-- Topbar --}}
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between shrink-0">
            <div>
                <h1 class="text-lg font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                <p class="text-xs text-gray-400">{{ now()->isoFormat('dddd, D MMMM Y') }}</p>
            </div>
            <div class="flex items-center gap-3">
                @yield('header-actions')
            </div>
        </header>

        {{-- Flash messages --}}
        @if(session('success'))
        <div class="mx-6 mt-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
            <span>✓</span> {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="mx-6 mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
            <span>✗</span> {{ session('error') }}
        </div>
        @endif

        {{-- Page content --}}
        <main class="flex-1 overflow-y-auto p-6">
            @yield('content')
        </main>
    </div>
</div>

@livewireScripts
@stack('scripts')
</body>
</html>
