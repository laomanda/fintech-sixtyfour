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
                            class="px-4 py-2 text-sm font-semibold text-slate-700 hover:text-pink-500 transition">
                            Home
                        </a>
                        <a href="{{ route('home') }}#produk"
                            class="px-4 py-2 text-sm font-semibold text-slate-700 hover:text-pink-500 transition">
                            Produk
                        </a>
                        <a href="{{ route('home') }}#gallery"
                            class="px-4 py-2 text-sm font-semibold text-slate-700 hover:text-pink-500 transition">
                            Galeri
                        </a>
                        <a href="{{ route('home') }}#langkah"
                            class="px-4 py-2 text-sm font-semibold text-slate-700 hover:text-pink-500 transition">
                            Cara Pesan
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

            </div>
        </div>

    </header>

    {{-- CONTENT --}}
    <main class="pt-24 md:pt-28 min-h-screen bg-sky-200/30">
        @yield('content')
    </main>

    {{-- FOOTER MODERN & ELEGANT --}}
    <footer class="relative border-t-2 border-slate-200 bg-white overflow-hidden">
        {{-- Decorative Elements --}}
        <div class="pointer-events-none absolute -top-10 -left-6 h-24 w-24 rounded-full bg-pink-200/40 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-16 right-0 h-32 w-32 rounded-full bg-sky-200/50 blur-3xl">
        </div>

        <div class="mx-auto max-w-6xl px-4 sm:px-6 py-16 relative z-10">
            <div class="grid gap-12 md:grid-cols-4">
                {{-- Brand --}}
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-6">
                        <div
                            class="flex h-12 items-center justify-center px-4
                             overflow-hidden">
                            <img src="{{ asset('assets/IconBrandDT-removebg-preview.png') }}" alt="Logo DonaTea"
                                class="h-8 md:h-9 w-auto object-contain">
                        </div>
                        <div>
                            <p class="text-[10px] font-bold tracking-[0.25em] uppercase text-slate-400">
                                KANTIN SEHAT
                            </p>
                            <p class="text-xl font-bold text-slate-900">
                                DonaTea
                            </p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-600 max-w-md leading-relaxed mb-6">
                        Kantin digital modern di lingkungan SMKN 64 Jakarta. Pesan minuman dan makanan favoritmu dengan
                        cara yang praktis, higienis, dan cashless.
                    </p>
                    <div class="flex gap-3">
                        <a href="#"
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600 hover:bg-pink-500 hover:text-white hover:scale-110 transition-all duration-300 shadow-md">
                            <i class="fa-brands fa-instagram text-base"></i>
                        </a>
                        <a href="#"
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600 hover:bg-emerald-500 hover:text-white hover:scale-110 transition-all duration-300 shadow-md">
                            <i class="fa-brands fa-whatsapp text-base"></i>
                        </a>
                    </div>
                </div>

                {{-- Tautan --}}
                <div>
                    <h4 class="text-base font-bold text-slate-900 mb-5">
                        Tautan
                    </h4>
                    <ul class="space-y-3 text-sm text-slate-600">
                        <li>
                            <a href="#home"
                                class="flex items-center gap-2 hover:text-pink-500 hover:translate-x-1 transition-all duration-200">
                                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                Beranda
                            </a>
                        </li>
                        <li>
                            <a href="#produk"
                                class="flex items-center gap-2 hover:text-pink-500 hover:translate-x-1 transition-all duration-200">
                                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                Menu Favorit
                            </a>
                        </li>
                        <li>
                            <a href="#langkah"
                                class="flex items-center gap-2 hover:text-pink-500 hover:translate-x-1 transition-all duration-200">
                                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                Cara Pesan
                            </a>
                        </li>
                        <li>
                            <a href="#gallery"
                                class="flex items-center gap-2 hover:text-pink-500 hover:translate-x-1 transition-all duration-200">
                                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                Galeri
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Kontak --}}
                <div>
                    <h4 class="text-base font-bold text-slate-900 mb-5">
                        Kontak
                    </h4>
                    <ul class="space-y-4 text-sm text-slate-600">
                        <li class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-pink-50 flex items-center justify-center">
                                <i class="fa-solid fa-location-dot text-pink-500 text-xs"></i>
                            </div>
                            <span>SMKN 64 Jakarta, Lantai 1 Area Kantin</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-pink-50 flex items-center justify-center">
                                <i class="fa-solid fa-envelope text-pink-500 text-xs"></i>
                            </div>
                            <span>halo@donatea.sch.id</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div
                class="mt-12 pt-8 border-t-2 border-slate-100 flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-slate-500">
                <p class="flex items-center gap-2">
                    &copy; {{ date('Y') }} <span class="font-semibold text-slate-700">DonaTea Canteen</span>. All
                    rights reserved.
                </p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-pink-500 transition-colors duration-200">
                        Kebijakan Privasi
                    </a>
                    <a href="#" class="hover:text-pink-500 transition-colors duration-200">
                        Syarat & Ketentuan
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
