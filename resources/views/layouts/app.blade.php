<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard - Kantin Rainbow')</title>
    <link rel="icon" href="{{ asset('assets/icon.jpg') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    {{-- Libraries Styles --}}
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" />

    @vite(['resources/css/app.css'])

    <style>
        [x-cloak] { display: none !important; }
        /* Custom Scrollbar Elegant */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
    @stack('head')
</head>
<body class="h-full bg-shell font-sans text-slate-600 antialiased selection:bg-primary selection:text-white">

    <div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">

        {{-- SIDEBAR --}}
        <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-white/95 backdrop-blur-sm shadow-soft border-r border-slate-100 transition-transform duration-300 lg:static lg:translate-x-0 flex flex-col"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

            {{-- Brand --}}
            <div class="flex h-20 items-center justify-center border-b border-slate-100 px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-primary-soft text-primary shadow-sm">
                        <i class="fa-solid fa-bowl-food text-xl"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[10px] font-bold tracking-widest uppercase text-slate-400">Kantin</span>
                        <span class="font-display text-xl font-bold text-slate-800 leading-none">Rainbow</span>
                    </div>
                </div>
            </div>

            {{-- Menu Scrollable --}}
            <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-1.5">
                @php $role = auth()->user()?->role; @endphp

                @if ($role === 'admin')
                    <x-sidebar-title>Master Data</x-sidebar-title>
                    <x-sidebar-link icon="fa-gauge-high" :href="route('admin.dashboard')" label="Dashboard" :active="request()->routeIs('admin.dashboard')" />
                    <x-sidebar-link icon="fa-boxes-stacked" :href="route('admin.produk.index')" label="Produk & Menu" :active="request()->routeIs('admin.produk.*')" />
                    <x-sidebar-link icon="fa-boxes-packing" :href="route('admin.stok.index')" label="Stok Bahan" :active="request()->routeIs('admin.stok.*')" />

                    <x-sidebar-title class="mt-6">Content & Log</x-sidebar-title>
                    <x-sidebar-link icon="fa-images" :href="route('admin.galeri.index')" label="Galeri Landing" :active="request()->routeIs('admin.galeri.*')" />
                    <x-sidebar-link icon="fa-file-lines" :href="route('admin.laporan.index')" label="Laporan Keuangan" :active="request()->routeIs('admin.laporan.*')" />
                    <x-sidebar-link icon="fa-user-clock" :href="route('admin.activity-logs.index')" label="Aktivitas User" :active="request()->routeIs('admin.activity-logs.*')" />

                @elseif($role === 'kasir')
                    <x-sidebar-title>Point of Sale</x-sidebar-title>
                    <x-sidebar-link icon="fa-cash-register" :href="route('kasir.dashboard')" label="Kasir Dashboard" :active="request()->routeIs('kasir.dashboard')" />
                    <x-sidebar-link icon="fa-cart-shopping" :href="route('kasir.cart.index')" label="Keranjang Pesanan" :active="request()->routeIs('kasir.cart.*')" />
                    <x-sidebar-link icon="fa-receipt" :href="route('kasir.transaksi.index')" label="Riwayat Transaksi" :active="request()->routeIs('kasir.transaksi.*')" />
                @endif
            </nav>

            {{-- User Footer --}}
            <div class="border-t border-slate-100 bg-slate-50/50 p-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary text-white font-bold shadow-md">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="flex-1 overflow-hidden">
                        <p class="truncate text-sm font-semibold text-slate-800">{{ auth()->user()->name ?? 'User' }}</p>
                        <p class="truncate text-xs font-medium text-slate-500 capitalize">{{ $role ?? 'Guest' }}</p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="group flex h-8 w-8 items-center justify-center rounded-full bg-white text-slate-400 shadow-sm hover:bg-red-50 hover:text-red-500 transition-colors" title="Logout">
                            <i class="fa-solid fa-power-off text-xs"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Overlay Mobile --}}
        <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-slate-900/20 backdrop-blur-sm lg:hidden" @click="sidebarOpen = false"></div>

        {{-- MAIN CONTENT --}}
        <div class="flex flex-1 flex-col overflow-hidden">

            {{-- Topbar --}}
            <header class="flex h-16 items-center justify-between bg-white/80 px-6 backdrop-blur-md shadow-sm z-10">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="text-slate-500 hover:text-primary lg:hidden">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                    <div>
                        <h1 class="font-display text-lg font-semibold text-slate-800">
                            @yield('page-title', 'Overview')
                        </h1>
                        @hasSection('page-subtitle')
                            <p class="text-xs text-slate-400 font-light">@yield('page-subtitle')</p>
                        @endif
                    </div>
                </div>

                {{-- Right Actions --}}
                <div class="flex items-center gap-4">
                    <button class="relative text-slate-400 hover:text-primary transition">
                        <i class="fa-regular fa-bell text-lg"></i>
                        <span class="absolute -top-1 -right-1 h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                    </button>
                </div>
            </header>

            {{-- Content Wrapper --}}
            <main class="flex-1 overflow-y-auto bg-shell p-4 md:p-8">
                <div class="mx-auto max-w-7xl">
                    {{-- Flash Messages with Animation --}}
                    @if (session('success'))
                        <div x-data="{ show: true }" x-show="show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform -translate-y-2" x-transition:enter-end="opacity-100 transform translate-y-0" x-init="setTimeout(() => show = false, 4000)"
                             class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-100 bg-emerald-50/80 px-4 py-3 text-sm text-emerald-700 backdrop-blur-sm shadow-sm">
                            <i class="fa-solid fa-circle-check text-lg"></i>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if (session('error'))
                        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                             class="mb-6 flex items-center gap-3 rounded-2xl border border-red-100 bg-red-50/80 px-4 py-3 text-sm text-red-700 backdrop-blur-sm shadow-sm">
                            <i class="fa-solid fa-circle-exclamation text-lg"></i>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Initialize AOS
        document.addEventListener('DOMContentLoaded', () => {
            AOS.init({ duration: 600, once: true });
        });
    </script>
    @stack('scripts')
</body>
</html>
