<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard - Kantin DonaTea')</title>
    <link rel="icon" href="{{ asset('assets/IconBrandDT-removebg-preview.png') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600&family=Poppins:wght@300;400;500;600;700&family=Pacifico&display=swap"
        rel="stylesheet">

    {{-- Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    {{-- Libraries --}}
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" />

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@3"></script>
    @vite(['resources/css/app.css'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Inter', 'Poppins', system-ui, -apple-system, sans-serif;
        }

        /* Simple Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        /* Menu Slide Animation */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .menu-slide {
            animation: slideIn 0.25s ease-out forwards;
        }

        /* Notification Pulse */
        @keyframes notifPulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.1);
                opacity: 0.8;
            }
        }

        .notif-pulse {
            animation: notifPulse 2s ease-in-out infinite;
        }

        /* Hide Scrollbar for Sidebar Navigation */
        .sidebar-nav {
            scrollbar-width: none;
            /* Firefox */
            -ms-overflow-style: none;
            /* IE and Edge */
        }

        .sidebar-nav::-webkit-scrollbar {
            display: none;
            /* Chrome, Safari, Opera */
        }
    </style>
    @stack('head')
</head>

<body
    class="h-full bg-slate-50 text-slate-700 antialiased selection:bg-primary selection:text-white">


    <x-ui.flash />
    
    {{-- Define confirmModal function sebelum Alpine load --}}
    <script>
        function confirmModal() {
            return {
                show: false,
                title: 'Konfirmasi',
                message: 'Apakah Anda yakin?',
                confirmText: 'Ya, Lanjutkan',
                cancelText: 'Batal',
                type: 'danger',
                formAction: '',
                formMethod: 'POST',
                formData: null,
                formElement: null,
                typeConfig: {
                    danger: {
                        icon: 'fa-triangle-exclamation',
                        iconBg: 'bg-red-100',
                        iconColor: 'text-red-600',
                        buttonBg: 'bg-red-500 hover:bg-red-600',
                        borderColor: 'border-red-200',
                    },
                    warning: {
                        icon: 'fa-exclamation-triangle',
                        iconBg: 'bg-amber-100',
                        iconColor: 'text-amber-600',
                        buttonBg: 'bg-amber-500 hover:bg-amber-600',
                        borderColor: 'border-amber-200',
                    },
                    info: {
                        icon: 'fa-circle-info',
                        iconBg: 'bg-sky-100',
                        iconColor: 'text-sky-600',
                        buttonBg: 'bg-sky-500 hover:bg-sky-600',
                        borderColor: 'border-sky-200',
                    },
                },
                get currentConfig() {
                    return this.typeConfig[this.type] || this.typeConfig.danger;
                },
                get modalClass() {
                    return 'w-full max-w-md rounded-3xl border ' + this.currentConfig.borderColor + ' bg-white shadow-2xl';
                },
                get headerClass() {
                    return 'flex items-center gap-4 border-b ' + this.currentConfig.borderColor + ' bg-slate-50 px-6 py-4 rounded-t-3xl';
                },
                get iconClass() {
                    return 'flex h-12 w-12 items-center justify-center rounded-full ' + this.currentConfig.iconBg;
                },
                get iconInnerClass() {
                    return 'fa-solid ' + this.currentConfig.icon + ' text-lg ' + this.currentConfig.iconColor;
                },
                get footerClass() {
                    return 'flex items-center justify-end gap-3 border-t ' + this.currentConfig.borderColor + ' bg-slate-50 px-6 py-4 rounded-b-3xl';
                },
                get buttonClass() {
                    return 'rounded-full ' + this.currentConfig.buttonBg + ' px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition';
                },
                open(options = {}) {
                    this.title = options.title || 'Konfirmasi';
                    this.message = options.message || 'Apakah Anda yakin?';
                    this.confirmText = options.confirmText || 'Ya, Lanjutkan';
                    this.cancelText = options.cancelText || 'Batal';
                    this.type = options.type || 'danger';
                    this.formAction = options.action || '';
                    this.formMethod = options.method || 'POST';
                    this.formData = options.data || null;
                    this.formElement = options.formElement || null;
                    this.show = true;
                },
                close() {
                    this.show = false;
                    this.formAction = '';
                    this.formMethod = 'POST';
                    this.formData = null;
                    this.formElement = null;
                },
                confirm() {
                    if (this.formElement) {
                        this.formElement.submit();
                    } else if (this.formAction) {
                        const form = document.createElement('form');
                        form.method = this.formMethod;
                        form.action = this.formAction;
                        
                        const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '_token';
                        const csrfToken = document.querySelector('meta[name="csrf-token"]');
                        csrfInput.value = csrfToken ? csrfToken.getAttribute('content') : '';
                        form.appendChild(csrfInput);
                        
                        if (this.formMethod !== 'GET' && this.formMethod !== 'POST') {
                            const methodInput = document.createElement('input');
                            methodInput.type = 'hidden';
                            methodInput.name = '_method';
                            methodInput.value = this.formMethod;
                            form.appendChild(methodInput);
                        }
                        
                        if (this.formData) {
                            Object.keys(this.formData).forEach(key => {
                                const input = document.createElement('input');
                                input.type = 'hidden';
                                input.name = key;
                                input.value = this.formData[key];
                                form.appendChild(input);
                            });
                        }
                        
                        document.body.appendChild(form);
                        form.submit();
                    }
                    this.close();
                }
            };
        }
    </script>
    
    <x-ui.confirm-modal />

    <div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">

        {{-- SIDEBAR APPLE STYLE --}}
        {{-- SIDEBAR APPLE STYLE --}}
        <aside
            class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-primary-50 border-r border-primary-100/60 shadow-lg
       lg:static lg:translate-x-0 transition-transform duration-300 overflow-hidden"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

            {{-- Brand --}}
            <div class="flex items-center gap-3 px-5 py-6 border-b border-primary-100/70">
                
                <div class="leading-tight">
                    <p class="text-[10px] font-bold tracking-[0.28em] text-primary-dark uppercase">
                        Dashboard Panel
                    </p>
                    <p class="text-xl text-slate-800" style="font-family: 'Pacifico','Poppins',cursive;">
                        DonaTea
                    </p>
                </div>
            </div>

            {{-- Navigation Menu --}}
            <nav class="flex-1 min-h-0 px-3 py-4">
                <div
                    class="sidebar-nav h-full overflow-y-auto space-y-1 rounded-3xl bg-white/95
                   border border-primary-100 shadow-sm px-2 py-3">

                    @php $role = auth()->user()?->role; @endphp

                    @if ($role === 'admin')
                        <x-sidebar-link icon="fa-gauge-high" :href="route('admin.dashboard')" label="Dashboard" :active="request()->routeIs('admin.dashboard')" />

                        <x-sidebar-link icon="fa-boxes-stacked" :href="route('admin.produk.index')" label="Produk & Menu"
                            :active="request()->routeIs('admin.produk.*')" />

                        <x-sidebar-link icon="fa-boxes-packing" :href="route('admin.stok.index')" label="Stok Bahan"
                            :active="request()->routeIs('admin.stok.*')" />

                        <x-sidebar-link icon="fa-images" :href="route('admin.galeri.index')" label="Galeri Landing" :active="request()->routeIs('admin.galeri.*')" />

                        <x-sidebar-link icon="fa-file-lines" :href="route('admin.laporan.index')" label="Laporan Keuangan"
                            :active="request()->routeIs('admin.laporan.*')" />

                        <x-sidebar-link icon="fa-users" :href="route('admin.user.index')" label="Manajemen User"
                            :active="request()->routeIs('admin.user.*')" />

                        <x-sidebar-link icon="fa-user-clock" :href="route('admin.activity-logs.index')" label="Aktivitas User"
                            :active="request()->routeIs('admin.activity-logs.*')" />
                    @elseif ($role === 'kasir')
                        <x-sidebar-link icon="fa-gauge-high" :href="route('kasir.dashboard')" label="Dashboard" :active="request()->routeIs('kasir.dashboard')" />

                        <x-sidebar-link icon="fa-qrcode" :href="route('kasir.payment.waiting-qris')" label="Menunggu QRIS" :active="request()->routeIs('kasir.payment.waiting-qris')" />

                        <x-sidebar-link icon="fa-money-bill-wave" :href="route('kasir.payment.waiting-cash')" label="Menunggu Cash"
                            :active="request()->routeIs('kasir.payment.waiting-cash')" />

                        <x-sidebar-link icon="fa-receipt" :href="route('kasir.transaksi.index')" label="Riwayat Transaksi"
                            :active="request()->routeIs('kasir.transaksi.*')" />

                        <x-sidebar-link icon="fa-file-lines" :href="route('kasir.laporan.index')" label="Laporan Kasir"
                            :active="request()->routeIs('kasir.laporan.*')" />
                    @endif
                </div>
            </nav>

            {{-- User Footer --}}
            <div class="border-t border-primary-100 bg-primary-soft/50 p-4">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-primary text-white font-bold shadow-sm">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <span
                            class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full bg-emerald-500 border-2 border-white"></span>
                    </div>
                    <div class="flex-1 overflow-hidden">
                        <p class="truncate text-sm font-semibold text-slate-800">
                            {{ auth()->user()->name ?? 'User' }}
                        </p>
                        <p class="truncate text-xs font-medium text-slate-500 capitalize">
                            {{ $role ?? 'Guest' }}
                        </p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="group flex h-9 w-9 items-center justify-center rounded-full bg-white text-slate-400 hover:bg-primary-50 hover:text-primary-dark transition-all duration-200 shadow-sm"
                            title="Logout">
                            <i class="fa-solid fa-power-off text-sm"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Mobile Overlay --}}
        <div x-show="sidebarOpen" x-cloak x-transition.opacity
            class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-sm lg:hidden" @click="sidebarOpen = false"></div>

        {{-- MAIN CONTENT --}}
        <div class="flex flex-1 flex-col overflow-hidden">

            {{-- Topbar --}}
            <header
                class="glass-effect flex h-20 items-center justify-between px-6 lg:px-8 border-b border-slate-200/70 shadow-sm z-10">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true"
                        class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-slate-600 hover:bg-pink-500 hover:text-white transition-all duration-200 shadow-sm lg:hidden">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <div>
                        <h1 class="text-xl font-bold text-slate-900">
                            @yield('page-title', 'Overview')
                        </h1>
                        @hasSection('page-subtitle')
                            <p class="text-xs text-slate-500 font-medium mt-0.5">
                                @yield('page-subtitle')
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Right Actions --}}
                <div class="flex items-center gap-3">
                    {{-- Notification --}}
                    <div x-data="{
                        open: false,
                        notifications: @js($headerNotifications ?? []),
                        unreadCount: {{ $unreadNotificationCount ?? 0 }}
                    }" class="relative" @click.outside="open = false">

                        <button @click="open = !open"
                            class="relative flex h-11 w-11 items-center justify-center rounded-xl bg-white text-slate-600 hover:bg-pink-500 hover:text-white transition-all duration-200 shadow-sm"
                            :class="open ? 'bg-pink-500 text-white' : ''">
                            <i class="fa-regular fa-bell text-lg transition-all duration-200"
                                :class="open ? 'fa-solid scale-110' : ''"></i>
                            <span x-show="unreadCount > 0" x-cloak
                                class="notif-pulse absolute -top-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white ring-2 ring-white"
                                x-text="unreadCount > 9 ? '9+' : unreadCount"></span>
                        </button>

                        {{-- Notification Dropdown --}}
                        <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                            class="absolute right-0 mt-3 w-96 rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden z-50">

                            <div class="flex items-center justify-between bg-pink-500 px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-bell text-white text-lg"></i>
                                    <h3 class="text-base font-bold text-white">Notifikasi</h3>
                                </div>
                                @if (auth()->user()?->role === 'admin')
                                    <a href="{{ route('admin.activity-logs.index') }}"
                                        class="text-xs text-white/90 hover:text-white font-semibold flex items-center gap-1">
                                        Lihat Semua
                                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                    </a>
                                @endif
                            </div>

                            <div class="max-h-96 overflow-y-auto">
                                @forelse($headerNotifications ?? [] as $notification)
                                    @php
                                        $isRecent = $notification->created_at->isAfter(now()->subDay());
                                        $iconMap = [
                                            'login' => 'fa-sign-in-alt',
                                            'logout' => 'fa-sign-out-alt',
                                            'kasir_cart_add' => 'fa-cart-plus',
                                            'kasir_cart_update' => 'fa-cart-shopping',
                                            'kasir_cart_remove' => 'fa-trash',
                                            'kasir_transaksi_create' => 'fa-receipt',
                                            'kasir_payment_confirm' => 'fa-money-bill-wave',
                                            'customer_checkout' => 'fa-shopping-cart',
                                            'laporan_print' => 'fa-file-pdf',
                                            'produk' => 'fa-box',
                                            'stok' => 'fa-boxes-stacked',
                                            'default' => 'fa-circle-info',
                                        ];
                                        $icon = $iconMap[$notification->aksi] ?? $iconMap['default'];
                                    @endphp
                                    <div
                                        class="border-b border-slate-100 {{ $isRecent ? 'bg-pink-50/40' : 'bg-white' }} hover:bg-slate-50 transition-colors">
                                        <div class="flex gap-4 px-5 py-4">
                                            <div
                                                class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                                                <i class="fa-solid {{ $icon }} text-sm"></i>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-semibold text-slate-800 line-clamp-2 mb-1">
                                                    {{ $notification->deskripsi }}
                                                </p>
                                                <div class="flex items-center gap-2 text-xs text-slate-500">
                                                    @if ($notification->user)
                                                        <span
                                                            class="font-medium">{{ $notification->user->nama }}</span>
                                                        <span>•</span>
                                                    @endif
                                                    <span>{{ $notification->created_at->diffForHumans() }}</span>
                                                </div>
                                            </div>
                                            @if ($isRecent)
                                                <span
                                                    class="notif-pulse mt-1 h-2.5 w-2.5 rounded-full bg-pink-500"></span>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="px-5 py-12 text-center">
                                        <div
                                            class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-400 mb-3">
                                            <i class="fa-regular fa-bell-slash text-2xl"></i>
                                        </div>
                                        <p class="text-sm font-medium text-slate-600">Tidak ada notifikasi</p>
                                        <p class="text-xs text-slate-400 mt-1">Notifikasi baru akan muncul di sini</p>
                                    </div>
                                @endforelse
                            </div>

                            @if (($headerNotifications ?? [])->count() > 0)
                                <div class="border-t border-slate-100 bg-slate-50 px-5 py-3 text-center">
                                    <p class="text-xs font-medium text-slate-500">
                                        Menampilkan {{ min(($headerNotifications ?? [])->count(), 10) }} notifikasi
                                        terbaru
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- User Mini --}}
                    <div class="hidden md:flex items-center gap-3 pl-3 border-l border-slate-200">
                        <div class="text-right">
                            <p class="text-sm font-bold text-slate-800">
                                {{ data_get(auth()->user(), 'name', 'User') }}
                            </p>
                            <p class="text-xs text-slate-500 capitalize">
                                {{ $role ?? 'Guest' }}
                            </p>
                        </div>
                        <div class="relative">
                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-pink-500 to-pink-600 text-white font-bold shadow-md">
                                {{ strtoupper(substr(data_get(auth()->user(), 'name', 'U'), 0, 1)) }}
                            </div>
                            <span
                                class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full bg-emerald-500 border-2 border-white"></span>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Content --}}
            <main class="flex-1 overflow-y-auto p-6 lg:p-8">
                <div class="mx-auto max-w-7xl">
                    @yield('content')
                </div>
            </main>

            {{-- Footer --}}
            <footer class="glass-effect border-t border-slate-200/70 px-6 py-4">
                <div class="mx-auto max-w-7xl flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                    <p class="text-slate-500">
                        &copy; {{ date('Y') }}
                        <span class="font-bold text-slate-700">DonaTea Canteen</span>. All rights reserved.
                    </p>
                    <a href="mailto:kantindonatea@gmail.com"
                        class="flex items-center gap-2 text-slate-500 hover:text-pink-500 transition-colors font-medium">
                        <i class="fa-solid fa-envelope"></i>
                        kantindonatea@gmail.com
                    </a>
                </div>
            </footer>
        </div>
    </div>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        // Pastikan Alpine ready sebelum setup
        document.addEventListener('alpine:init', () => {
            // Handle form dengan data-confirm menggunakan event delegation
            document.addEventListener('submit', function(e) {
                const form = e.target;
                
                // Skip form yang memiliki data-no-confirm (form ini sudah handle konfirmasi sendiri)
                if (form.hasAttribute('data-no-confirm')) {
                    return;
                }
                
                // Hanya handle form dengan data-confirm
                if (!form.hasAttribute('data-confirm')) {
                    return;
                }
                
                e.preventDefault();
                e.stopPropagation();
                
                const getModalData = () => {
                    const modal = document.getElementById('confirmModal');
                    if (!modal) return null;
                    
                    if (modal._x_dataStack && modal._x_dataStack[0]) {
                        return modal._x_dataStack[0];
                    }
                    if (modal.__x && modal.__x.$data) {
                        return modal.__x.$data;
                    }
                    return null;
                };
                
                const openModal = () => {
                    const modalData = getModalData();
                    
                    if (modalData && typeof modalData.open === 'function') {
                        modalData.open({
                            title: form.dataset.confirmTitle || 'Konfirmasi',
                            message: form.dataset.confirm || 'Apakah Anda yakin?',
                            confirmText: form.dataset.confirmText || 'Ya, Lanjutkan',
                            cancelText: form.dataset.cancelText || 'Batal',
                            type: form.dataset.confirmType || 'danger',
                            formElement: form
                        });
                    } else if (window.openConfirmModal) {
                        window.openConfirmModal({
                            title: form.dataset.confirmTitle || 'Konfirmasi',
                            message: form.dataset.confirm || 'Apakah Anda yakin?',
                            confirmText: form.dataset.confirmText || 'Ya, Lanjutkan',
                            cancelText: form.dataset.cancelText || 'Batal',
                            type: form.dataset.confirmType || 'danger',
                            formElement: form
                        });
                    } else {
                        if (confirm(form.dataset.confirm)) {
                            form.submit();
                        }
                    }
                };
                
                openModal();
                return false;
            }, true);
        });
    </script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.AOS) {
                AOS.init({
                    duration: 600,
                    once: true,
                    offset: 50
                });
            }

            // Handle form dengan data-confirm menggunakan event delegation
            document.addEventListener('submit', function(e) {
                const form = e.target;
                
                // Skip form yang memiliki data-no-confirm (form ini sudah handle konfirmasi sendiri)
                if (form.hasAttribute('data-no-confirm')) {
                    return;
                }
                
                // Hanya handle form dengan data-confirm
                if (!form.hasAttribute('data-confirm')) {
                    return;
                }
                
                e.preventDefault();
                e.stopPropagation();
                
                const getModalData = () => {
                    const modal = document.getElementById('confirmModal');
                    if (!modal) return null;
                    
                    // Coba berbagai cara akses Alpine data
                    if (modal._x_dataStack && modal._x_dataStack[0]) {
                        return modal._x_dataStack[0];
                    }
                    if (modal.__x && modal.__x.$data) {
                        return modal.__x.$data;
                    }
                    return null;
                };
                
                const openModal = () => {
                    const modalData = getModalData();
                    
                    if (modalData && typeof modalData.open === 'function') {
                        modalData.open({
                            title: form.dataset.confirmTitle || 'Konfirmasi',
                            message: form.dataset.confirm || 'Apakah Anda yakin?',
                            confirmText: form.dataset.confirmText || 'Ya, Lanjutkan',
                            cancelText: form.dataset.cancelText || 'Batal',
                            type: form.dataset.confirmType || 'danger',
                            formElement: form
                        });
                    } else if (window.openConfirmModal) {
                        window.openConfirmModal({
                            title: form.dataset.confirmTitle || 'Konfirmasi',
                            message: form.dataset.confirm || 'Apakah Anda yakin?',
                            confirmText: form.dataset.confirmText || 'Ya, Lanjutkan',
                            cancelText: form.dataset.cancelText || 'Batal',
                            type: form.dataset.confirmType || 'danger',
                            formElement: form
                        });
                    } else {
                        // Fallback ke confirm biasa
                        if (confirm(form.dataset.confirm)) {
                            form.submit();
                        }
                    }
                };
                
                // Tunggu Alpine siap jika perlu
                if (document.getElementById('confirmModal')) {
                    // Coba langsung dulu
                    const modalData = getModalData();
                    if (modalData && typeof modalData.open === 'function') {
                        openModal();
                    } else {
                        // Tunggu sebentar untuk Alpine initialize
                        setTimeout(openModal, 50);
                    }
                } else {
                    // Modal belum ada, fallback
                    if (confirm(form.dataset.confirm)) {
                        form.submit();
                    }
                }
                
                return false;
            }, true);
        });
    </script>
    @stack('scripts')
</body>

</html>
