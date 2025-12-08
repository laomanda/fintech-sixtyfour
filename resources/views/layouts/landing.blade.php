<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kantin Sehat DonaTea')</title>
    <link rel="icon" href="{{ asset('assets/IconBrandDT.jpeg') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Pacifico&display=swap"
        rel="stylesheet">

    {{-- CSS Libraries --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
    <link rel="stylesheet" href="https://unpkg.com/swiper@9/swiper-bundle.min.css" />

    {{-- CSRF --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Tailwind (via Vite) --}}
    @vite(['resources/css/app.css'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
        }

        /* Testimonial Scroll Animation */
        @keyframes testimonialScroll {
            0% {
                transform: translateY(0);
            }

            100% {
                transform: translateY(-50%);
            }
        }

        .testimonial-scroller {
            animation: testimonialScroll 30s linear infinite;
        }

        .testimonial-scroller:hover {
            animation-play-state: paused;
        }

        /* Gallery Scroll Animation */
        @keyframes galleryScroll {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .gallery-scroller-horizontal {
            display: inline-flex;
            animation: galleryScroll 40s linear infinite;
            will-change: transform;
        }

        .gallery-scroller-horizontal:hover {
            animation-play-state: paused;
        }

        /* Navbar Floating Effect */
        .navbar-floating {
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        /* Logo Float Animation */
        @keyframes logoFloat {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-5px) rotate(2deg);
            }
        }

        .logo-animate {
            animation: logoFloat 3s ease-in-out infinite;
        }

        /* Navigation Item Hover Effect */
        .nav-item {
            position: relative;
            overflow: hidden;
        }

        .nav-item::before {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, #ec4899, transparent);
            transform: translateX(-50%);
            transition: width 0.3s ease;
        }

        .nav-item:hover::before {
            width: 100%;
        }

        /* Cart Badge Pulse */
        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        .cart-badge {
            animation: pulse 2s ease-in-out infinite;
        }

        .nav-link {
            position: relative;
            display: inline-flex;
            align-items: center;
        }

        /* garis bawah */
        .nav-link::after {
            content: "";
            position: absolute;
            left: 1rem;
            /* sejajar teks (bukan icon) */
            right: 1rem;
            bottom: 0.35rem;
            height: 2px;
            border-radius: 999px;
            background: linear-gradient(90deg, #f97373, #ec4899);
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.25s ease-out;
        }

        /* saat hover / focus */
        .nav-link:hover::after,
        .nav-link:focus-visible::after {
            transform: scaleX(1);
        }

        /* Mobile Menu Slide Animation */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mobile-menu-item {
            animation: slideDown 0.3s ease-out forwards;
        }

        .mobile-menu-item:nth-child(1) {
            animation-delay: 0.05s;
        }

        .mobile-menu-item:nth-child(2) {
            animation-delay: 0.1s;
        }

        .mobile-menu-item:nth-child(3) {
            animation-delay: 0.15s;
        }

        .mobile-menu-item:nth-child(4) {
            animation-delay: 0.2s;
        }

        .mobile-menu-item:nth-child(5) {
            animation-delay: 0.25s;
        }

        .mobile-menu-item:nth-child(6) {
            animation-delay: 0.3s;
        }

        /* Custom Scrollbar - Soft Jelly Style */
        ::-webkit-scrollbar {
            width: 12px;
            height: 12px;
        }

        ::-webkit-scrollbar-track {
            background-color: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background-color: rgba(137, 207, 240, 0.6);
            border-radius: 20px;
            border: 4px solid transparent;
            background-clip: content-box;
        }

        ::-webkit-scrollbar-thumb:hover {
            background-color: rgba(137, 207, 240, 0.9);
            border: 4px solid transparent;
            background-clip: content-box;
        }

        /* Line Progress Animation */
        @keyframes lineProgress {
            from {
                transform: scaleX(0);
            }

            to {
                transform: scaleX(1);
            }
        }

        /* Elegant Wave Shapes for Footer */
        .footer-wave-svg {
            width: 120%;
            height: 140%;
            /* Fill the footer, slightly taller to prevent clipping */
            transform-origin: center bottom;
            opacity: 0.98;
            top: -18%;
            left: 50%;
            transform: translateX(-50%);
        }


        /* layered horizontal float for depth - more amplitude for stronger wave effect */
        @keyframes waveFloatA {
            0% {
                transform: translate3d(-2.5%, 0px, 0) rotate(0.01deg);
            }

            50% {
                transform: translate3d(2.5%, 8px, 0) rotate(-0.01deg);
            }

            100% {
                transform: translate3d(-2.5%, 0px, 0) rotate(0.01deg);
            }
        }

        @keyframes waveFloatB {
            0% {
                transform: translate3d(3.6%, 0px, 0);
            }

            50% {
                transform: translate3d(-3.6%, -6px, 0);
            }

            100% {
                transform: translate3d(3.6%, 0px, 0);
            }
        }

        /* a gentle vertical slow easing for the top highlight */
        @keyframes waveFloatC {
            0% {
                transform: translate3d(0px, 0px, 0);
            }

            50% {
                transform: translate3d(0px, 3px, 0);
            }

            100% {
                transform: translate3d(0px, 0px, 0);
            }
        }

        /* By default waves are static. To enable animation add .footer-waves-animate to the parent */
        .wave-a,
        .wave-b,
        .wave-c,
        .wave-d {
            animation: none !important;
            transform: none !important;
        }

        .wave-softening {
            filter: blur(3px) saturate(120%);
            opacity: 0.88;
        }

        /* Optional animation toggle and reduced-motion handling */
        .footer-waves-animate .wave-a {
            animation: waveFloatA 26s cubic-bezier(.22, .88, .3, .97) infinite;
        }

        .footer-waves-animate .wave-b {
            animation: waveFloatB 34s cubic-bezier(.22, .88, .3, .97) infinite;
        }

        .footer-waves-animate .wave-c {
            animation: waveFloatC 16s cubic-bezier(.22, .88, .3, .97) infinite;
        }

        .footer-waves-animate .wave-d {
            animation: waveFloatA 40s cubic-bezier(.22, .88, .3, .97) infinite;
        }

        @media (prefers-reduced-motion: reduce) {

            .footer-waves-animate .wave-a,
            .footer-waves-animate .wave-b,
            .footer-waves-animate .wave-c,
            .footer-waves-animate .wave-d {
                animation: none !important;
            }
        }

        /* Mobile adjustments */
        @media (max-width: 640px) {
            .footer-wave-svg {
                width: 220%;
                height: 260%;
                top: -36%;
            }
        }

        /* Luxury footer base (very subtle pastel gradient) */
        .luxury-footer {
            background-image: linear-gradient(180deg, rgba(255, 255, 255, 0.98) 0%, rgba(246, 252, 255, 0.95) 20%, rgba(255, 244, 251, 0.92) 50%);
        }

        /* Overlay to help text contrast and make the wave look 'tucked' in */
        .luxury-footer::before {
            content: '';
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: -5;
            /* kept above the SVG which is -10 */
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.82) 0%, rgba(255, 255, 255, 0.75) 16%, rgba(255, 255, 255, 0.34) 32%, rgba(255, 255, 255, 0.0) 60%);
        }

        /* thin border on top of footer for visual separation */
        .luxury-footer .footer-top-border {
            position: absolute;
            left: 8%;
            right: 8%;
            top: 14%;
            height: 1px;
            background: rgba(255, 255, 255, 0.6);
            z-index: 5;
            pointer-events: none;
            mix-blend-mode: normal;
        }
    </style>

    @stack('head')
</head>

<body class="min-h-screen bg-slate-50 text-slate-700 antialiased">
    <x-ui.flash />

    {{-- NAVBAR CREATIVE & ELEGANT --}}
    <header x-data="{ scrolled: false, mobileOpen: false }" @scroll.window="scrolled = window.scrollY > 20" class="fixed inset-x-0 top-0 z-50">

        {{-- Main Navbar Container --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6 py-3 md:py-4">
            <div class="navbar-floating rounded-3xl border transition-all duration-300"
                :class="scrolled
                    ?
                    'bg-sky-50/85 border-slate-200 shadow-xl' :
                    'bg-sky-100/60 border-sky-100/30 shadow-md'">

                <div class="flex items-center justify-between px-4 md:px-6 py-2.5 md:py-3">

                    {{-- Logo Section --}}
                    <a href="{{ url('/') }}" class="group flex items-center gap-3 md:gap-3.5">
                        <div class="relative flex items-center justify-center">
                            <img src="{{ asset('assets/IconBrandDT-removebg-preview.png') }}" alt="Logo Kantin donaTea"
                                class="h-9 md:h-11 w-auto object-contain">
                        </div>
                    </a>


                    {{-- Desktop Navigation --}}
                    <nav class="hidden lg:flex items-center gap-1.5">
                        <a href="{{ route('home') }}#home"
                            class="nav-link px-4 py-2 text-sm font-semibold text-slate-700 hover:text-pink-500 transition">
                            <i class="fa-solid fa-house-chimney text-xs mr-2"></i>
                            <span>Beranda</span>
                        </a>

                        <a href="{{ route('home') }}#produk"
                            class="nav-link px-4 py-2 text-sm font-semibold text-slate-700 hover:text-pink-500 transition">
                            <i class="fa-solid fa-utensils text-xs mr-2"></i>
                            <span>Menu</span>
                        </a>

                        <a href="{{ route('home') }}#gallery"
                            class="nav-link px-4 py-2 text-sm font-semibold text-slate-700 hover:text-pink-500 transition">
                            <i class="fa-solid fa-images text-xs mr-2"></i>
                            <span>Galeri</span>
                        </a>

                        <a href="{{ route('home') }}#langkah"
                            class="nav-link px-4 py-2 text-sm font-semibold text-slate-700 hover:text-pink-500 transition">
                            <i class="fa-solid fa-list-check text-xs mr-2"></i>
                            <span>Cara Pesan</span>
                        </a>
                    </nav>

                    {{-- Desktop Actions --}}
                    <div class="hidden md:flex items-center gap-3">

                        {{-- Time display (smaller) --}}
                        <div
                            class="hidden xl:flex flex-col items-end px-3 py-1.5
                            rounded-lg bg-white/60 border border-white/70 shadow-sm">
                            <span id="nav-time" class="text-xs font-semibold text-slate-900"></span>
                            <span id="nav-date" class="text-[10px] text-slate-500"></span>
                        </div>

                        {{-- Cart Button --}}
                        <a href="{{ route('customer.cart.index') }}"
                            class="relative flex h-10 w-10 items-center justify-center rounded-xl bg-white border border-pink-200
                          text-pink-600 hover:bg-pink-500 hover:text-white hover:scale-110 transition shadow-sm">
                            <i class="fa-solid fa-bag-shopping text-sm"></i>
                        </a>

                        {{-- Login / Dashboard --}}
                        @auth
                            <a href="{{ route('home') }}"
                                class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2
                              text-sm font-bold text-white hover:bg-slate-800 hover:scale-[1.03] transition shadow-md">
                                <i class="fa-solid fa-gauge-high text-xs"></i>
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="inline-flex items-center gap-2 rounded-xl bg-pink-500 px-5 py-2
                              text-sm font-bold text-white hover:bg-pink-600 hover:scale-[1.05] transition shadow-md">
                                <i class="fa-solid fa-right-to-bracket text-xs"></i>
                                Login
                            </a>
                        @endauth
                    </div>

                    {{-- Mobile Toggle --}}
                    <button @click="mobileOpen = !mobileOpen"
                        class="md:hidden flex h-10 w-10 items-center justify-center rounded-xl border
                       transition-all duration-300"
                        :class="mobileOpen
                            ?
                            'bg-pink-500 border-pink-500 text-white rotate-90' :
                            'bg-white border-slate-200 text-slate-700'">
                        <i class="fa-solid text-base" :class="mobileOpen ? 'fa-xmark' : 'fa-bars'"></i>
                    </button>

                </div>

                {{-- Mobile Menu Dropdown --}}
                <div x-show="mobileOpen" x-cloak x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2" @click.away="mobileOpen = false"
                    class="md:hidden border-t border-sky-200/50 mt-2 pt-3 pb-2 px-4">
                    <nav class="flex flex-col gap-1">
                        <a href="{{ route('home') }}#home" @click="mobileOpen = false"
                            class="mobile-menu-item flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-white/80 hover:text-pink-500 transition">
                            <i class="fa-solid fa-house-chimney text-xs"></i>
                            <span>Home</span>
                        </a>

                        <a href="{{ route('home') }}#produk" @click="mobileOpen = false"
                            class="mobile-menu-item flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-white/80 hover:text-pink-500 transition">
                            <i class="fa-solid fa-utensils text-xs"></i>
                            <span>Menu</span>
                        </a>

                        <a href="{{ route('home') }}#gallery" @click="mobileOpen = false"
                            class="mobile-menu-item flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-white/80 hover:text-pink-500 transition">
                            <i class="fa-solid fa-images text-xs"></i>
                            <span>Galeri</span>
                        </a>

                        <a href="{{ route('home') }}#langkah" @click="mobileOpen = false"
                            class="mobile-menu-item flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-white/80 hover:text-pink-500 transition">
                            <i class="fa-solid fa-list-check text-xs"></i>
                            <span>Cara Pesan</span>
                        </a>

                        <div class="mobile-menu-item border-t border-sky-200/50 mt-2 pt-3 flex flex-col gap-2">
                            {{-- Mobile Cart Button --}}
                            <a href="{{ route('customer.cart.index') }}" @click="mobileOpen = false"
                                class="flex items-center justify-center gap-2 rounded-xl bg-white border border-pink-200 px-4 py-2.5
                          text-sm font-semibold text-pink-600 hover:bg-pink-500 hover:text-white transition shadow-sm">
                                <i class="fa-solid fa-bag-shopping text-sm"></i>
                                <span>Keranjang</span>
                            </a>

                            {{-- Mobile Login / Dashboard --}}
                            @auth
                                <a href="{{ route('home') }}" @click="mobileOpen = false"
                                    class="flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5
                              text-sm font-bold text-white hover:bg-slate-800 transition shadow-md">
                                    <i class="fa-solid fa-gauge-high text-xs"></i>
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" @click="mobileOpen = false"
                                    class="flex items-center justify-center gap-2 rounded-xl bg-pink-500 px-4 py-2.5
                              text-sm font-bold text-white hover:bg-pink-600 transition shadow-md">
                                    <i class="fa-solid fa-right-to-bracket text-xs"></i>
                                    Login
                                </a>
                            @endauth
                        </div>
                    </nav>
                </div>

            </div>
        </div>

    </header>

    {{-- CONTENT --}}
    <main class="pt-24 md:pt-28 min-h-screen bg-sky-200/30">
        @yield('content')
    </main>

    {{-- FOOTER MODERN & ELEGANT WITH WAVE BACKGROUND --}}
{{-- FOOTER MODERN & ELEGANT WITH WAVE BACKGROUND --}}
<footer class="relative bg-gradient-to-b from-white to-slate-50 overflow-hidden">
    {{-- Wave Background SVG (Behind All Content) --}}
    <div class="absolute inset-0 w-full h-full pointer-events-none">
        <svg class="absolute bottom-0 left-0 w-full h-full" viewBox="0 0 1440 320" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                {{-- Soft Shadow Filter --}}
                <filter id="wave-shadow" x="-50%" y="-50%" width="200%" height="200%">
                    <feGaussianBlur in="SourceAlpha" stdDeviation="10"/>
                    <feOffset dx="0" dy="-4" result="offsetblur"/>
                    <feComponentTransfer>
                        <feFuncA type="linear" slope="0.06"/>
                    </feComponentTransfer>
                    <feMerge>
                        <feMergeNode/>
                        <feMergeNode in="SourceGraphic"/>
                    </feMerge>
                </filter>
            </defs>

            {{-- Wave Layer 1 (Bottom - Pink) --}}
            <path fill="#fce7f3" fill-opacity="0.8"
                  d="M0,160 C240,190 480,210 720,200 C960,190 1200,170 1440,180 L1440,320 L0,320 Z">
                <animate attributeName="d"
                         dur="20s"
                         repeatCount="indefinite"
                         values="M0,160 C240,190 480,210 720,200 C960,190 1200,170 1440,180 L1440,320 L0,320 Z;
                                 M0,170 C240,180 480,190 720,185 C960,180 1200,185 1440,175 L1440,320 L0,320 Z;
                                 M0,160 C240,190 480,210 720,200 C960,190 1200,170 1440,180 L1440,320 L0,320 Z"/>
            </path>

            {{-- Wave Layer 2 (Middle - Purple) --}}
            <path fill="#e9d5ff" fill-opacity="0.7"
                  d="M0,200 C300,230 600,250 900,240 C1200,230 1350,215 1440,220 L1440,320 L0,320 Z">
                <animate attributeName="d"
                         dur="16s"
                         repeatCount="indefinite"
                         values="M0,200 C300,230 600,250 900,240 C1200,230 1350,215 1440,220 L1440,320 L0,320 Z;
                                 M0,210 C300,220 600,230 900,225 C1200,220 1350,225 1440,215 L1440,320 L0,320 Z;
                                 M0,200 C300,230 600,250 900,240 C1200,230 1350,215 1440,220 L1440,320 L0,320 Z"/>
            </path>

            {{-- Wave Layer 3 (Top - Sky Blue with Shadow) --}}
            <path fill="#dbeafe" fill-opacity="0.6"
                  filter="url(#wave-shadow)"
                  d="M0,240 C360,270 720,290 1080,280 C1260,275 1350,265 1440,260 L1440,320 L0,320 Z">
                <animate attributeName="d"
                         dur="12s"
                         repeatCount="indefinite"
                         values="M0,240 C360,270 720,290 1080,280 C1260,275 1350,265 1440,260 L1440,320 L0,320 Z;
                                 M0,250 C360,260 720,270 1080,265 C1260,260 1350,270 1440,255 L1440,320 L0,320 Z;
                                 M0,240 C360,270 720,290 1080,280 C1260,275 1350,265 1440,260 L1440,320 L0,320 Z"/>
            </path>
        </svg>
    </div>

    {{-- Content Container (Above Wave Background) --}}
    <div class="mx-auto max-w-6xl px-4 sm:px-6 py-16 relative z-10">
        <div class="grid gap-12 md:grid-cols-4 mb-12">
            {{-- Brand --}}
            <div class="md:col-span-2">
                <div class="flex items-center gap-3 mb-6">
                    <div class="flex h-12 items-center justify-center px-4 overflow-hidden">
                        <img src="{{ asset('assets/IconBrandDT-removebg-preview.png') }}" alt="Logo DonaTea"
                            class="h-8 md:h-9 w-auto object-contain drop-shadow-md">
                    </div>
                    <div>
                        <p class="text-[10px] font-bold tracking-[0.25em] uppercase text-slate-400">
                            KANTIN SEHAT
                        </p>
                        <p class="text-xl font-bold text-slate-900" style="font-family: 'Pacifico','Poppins',cursive;">
                            DonaTea
                        </p>
                    </div>
                </div>
                <p class="text-sm text-slate-600 max-w-md leading-relaxed mb-6">
                    Kantin digital modern di lingkungan SMKN 64 Jakarta. Pesan minuman dan makanan favoritmu dengan
                    cara yang praktis, higienis, dan cashless.
                </p>
                <div class="flex gap-3">
                    <a href="https://www.instagram.com/dona.ttea?igsh=MTZrenZpbTZueXBuNA=="
                        class="flex h-11 w-11 items-center justify-center rounded-xl bg-white border-2 border-slate-200 text-slate-600 hover:bg-pink-500 hover:border-pink-500 hover:text-white hover:scale-110 hover:shadow-lg transition-all duration-300">
                        <i class="fa-brands fa-instagram text-lg"></i>
                    </a>
                    <a href="#"
                        class="flex h-11 w-11 items-center justify-center rounded-xl bg-white border-2 border-slate-200 text-slate-600 hover:bg-emerald-500 hover:border-emerald-500 hover:text-white hover:scale-110 hover:shadow-lg transition-all duration-300">
                        <i class="fa-brands fa-whatsapp text-lg"></i>
                    </a>
                </div>
            </div>

            {{-- Tautan --}}
            <div>
                <h4 class="text-base font-bold text-slate-900 mb-5 relative inline-block">
                    Tautan
                    <span class="absolute bottom-0 left-0 w-12 h-1 bg-pink-400 rounded-full"></span>
                </h4>
                <ul class="space-y-3 text-sm text-slate-600">
                    <li>
                        <a href="#home"
                            class="flex items-center gap-2 hover:text-pink-500 hover:translate-x-1 transition-all duration-200 group">
                            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 group-hover:text-pink-500 transition-colors"></i>
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="#produk"
                            class="flex items-center gap-2 hover:text-pink-500 hover:translate-x-1 transition-all duration-200 group">
                            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 group-hover:text-pink-500 transition-colors"></i>
                            Menu Favorit
                        </a>
                    </li>
                    <li>
                        <a href="#langkah"
                            class="flex items-center gap-2 hover:text-pink-500 hover:translate-x-1 transition-all duration-200 group">
                            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 group-hover:text-pink-500 transition-colors"></i>
                            Cara Pesan
                        </a>
                    </li>
                    <li>
                        <a href="#gallery"
                            class="flex items-center gap-2 hover:text-pink-500 hover:translate-x-1 transition-all duration-200 group">
                            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 group-hover:text-pink-500 transition-colors"></i>
                            Galeri
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Kontak --}}
            <div>
                <h4 class="text-base font-bold text-slate-900 mb-5 relative inline-block">
                    Kontak
                    <span class="absolute bottom-0 left-0 w-12 h-1 bg-sky-400 rounded-full"></span>
                </h4>
                <ul class="space-y-4 text-sm text-slate-600">
                    <li class="flex items-start gap-3">
                        <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-white border-2 border-slate-200 flex items-center justify-center hover:border-pink-400 transition-colors">
                            <i class="fa-solid fa-location-dot text-pink-500 text-sm"></i>
                        </div>
                        <span class="pt-1">SMKN 64 Jakarta, Lantai 1 Area Kantin</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-white border-2 border-slate-200 flex items-center justify-center hover:border-pink-400 transition-colors">
                            <i class="fa-solid fa-envelope text-pink-500 text-sm"></i>
                        </div>
                        <span>halo@donatea.sch.id</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Footer Bottom --}}
        <div class="pt-8 border-t-2 border-slate-200 flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <p class="flex items-center gap-2">
                &copy; {{ date('Y') }} <span class="font-semibold text-slate-700">DonaTea Canteen</span>. All rights reserved.
            </p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-pink-500 transition-colors duration-200 relative group">
                    Kebijakan Privasi
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-pink-500 group-hover:w-full transition-all duration-300 rounded-full"></span>
                </a>
                <a href="#" class="hover:text-pink-500 transition-colors duration-200 relative group">
                    Syarat & Ketentuan
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-pink-500 group-hover:w-full transition-all duration-300 rounded-full"></span>
                </a>
            </div>
        </div>
    </div>
</footer>

    {{-- FLOATING WHATSAPP --}}
    <a href="https://wa.me/62895321205351?text=Halo%20Kak,%20saya%20ingin%20tanya%20tentang%20Kantin%20DonaTea."
        target="_blank" rel="noopener" class="group fixed z-40 bottom-6 right-6">

        {{-- Glow Effect --}}
        <span
            class="absolute inset-0 -m-1 rounded-full bg-emerald-400/40 blur-sm opacity-70 group-hover:opacity-90 transition-opacity duration-200 pointer-events-none animate-ping"></span>

        {{-- Main Button --}}
        <div
            class="relative flex items-center gap-2 rounded-full bg-emerald-500 px-4 py-3 shadow-[0_12px_30px_rgba(16,185,129,0.55)] text-white text-sm font-semibold hover:bg-emerald-600 hover:shadow-[0_16px_40px_rgba(16,185,129,0.65)] hover:scale-110 transition-all duration-300">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-emerald-500 text-xl">
                <i class="fa-brands fa-whatsapp"></i>
            </span>
            <span class="hidden sm:inline leading-tight pr-1">
                <span class="block text-[11px] font-normal text-emerald-100">Butuh bantuan?</span>
                <span class="block font-bold">Chat WhatsApp</span>
            </span>
        </div>
    </a>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="https://unpkg.com/swiper@9/swiper-bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Initialize AOS
            if (window.AOS) {
                AOS.init({
                    duration: 800,
                    offset: 80,
                    once: true
                });
            }

            // Live Time Update
            const hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const bulanIndo = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

            function updateNavbarTime() {
                const now = new Date();

                const dayName = hariIndo[now.getDay()];
                const date = String(now.getDate()).padStart(2, '0');
                const monthName = bulanIndo[now.getMonth()];

                const jam = String(now.getHours()).padStart(2, '0');
                const menit = String(now.getMinutes()).padStart(2, '0');

                const dateEl = document.getElementById('nav-date');
                const timeEl = document.getElementById('nav-time');

                if (dateEl) {
                    dateEl.textContent = `${dayName}, ${date} ${monthName}`;
                }
                if (timeEl) {
                    timeEl.textContent = `${jam}:${menit} WIB`;
                }
            }

            // Update immediately and every minute
            updateNavbarTime();
            setInterval(updateNavbarTime, 60000);
        });
    </script>

    @stack('scripts')
</body>

</html>
