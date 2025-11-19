<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kantin Sehat donaTea')</title>
    <link rel="icon" href="{{ asset('assets/icon.jpg') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- CSS Libraries --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
    <link rel="stylesheet" href="https://unpkg.com/swiper@9/swiper-bundle.min.css" />

    @vite(['resources/css/app.css'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
    @stack('head')
</head>
<body class="bg-latte-50 font-sans text-slate-700 antialiased selection:bg-primary selection:text-white">

    {{-- NAVBAR STICKY WITH SCROLL EFFECT --}}
    <header x-data="{ scrolled: false, mobileOpen: false }"
            @scroll.window="scrolled = (window.pageYOffset > 20)"
            class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
            :class="scrolled ? 'bg-latte-50/90 backdrop-blur-md shadow-sm py-3' : 'bg-latte-50 py-4'">

        <div class="mx-auto flex max-w-7xl items-center justify-between px-6">

            {{-- Logo Slot (Ganti dengan Logo Lu) --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <div class="h-11 w-11 rounded-2xl overflow-hidden border border-latte-200 bg-white flex items-center justify-center transition-all duration-300 group-hover:scale-105 group-hover:border-primary">
                    {{-- Ganti src ini dengan logo lu --}}
                    <img src="{{ asset('assets/logo-kantin.png') }}" alt="Logo Kantin donaTea" class="h-full w-full object-contain">
                </div>
                <div class="leading-tight">
                    <p class="text-[10px] font-semibold tracking-[0.20em] text-slate-400 uppercase">Kantin Digital</p>
                    <p class="font-display text-xl font-bold text-slate-900">donaTea Canteen</p>
                </div>
            </a>

            {{-- Desktop Menu (Home & Produk saja) --}}
            <nav class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}#home"
                   class="relative text-sm font-medium text-cocoa-500 hover:text-primary transition-all duration-300 group">
                    Home
                    <span class="absolute -bottom-1 left-0 h-0.5 w-0 rounded-full bg-primary transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="{{ route('home') }}#produk"
                   class="relative text-sm font-medium text-cocoa-500 hover:text-primary transition-all duration-300 group">
                    Produk
                    <span class="absolute -bottom-1 left-0 h-0.5 w-0 rounded-full bg-primary transition-all duration-300 group-hover:w-full"></span>
                </a>
            </nav>

            {{-- Actions --}}
            <div class="hidden md:flex items-center gap-4">
                <a href="{{ route('customer.cart.index') }}"
                   class="relative flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-600 hover:bg-primary hover:text-white transition-all duration-300">
                    <i class="fa-solid fa-bag-shopping text-sm"></i>
                </a>

                @auth
                    <a href="{{ route('home') }}"
                       class="rounded-full bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white shadow-md hover:bg-slate-800 hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-full bg-primary px-6 py-2.5 text-sm font-semibold text-white shadow-md hover:bg-primary-dark hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5">
                        Login
                    </a>
                @endauth
            </div>

            {{-- Mobile Toggle --}}
            <button @click="mobileOpen = !mobileOpen"
                    class="text-slate-800 md:hidden text-2xl transition-transform duration-300"
                    :class="mobileOpen ? 'rotate-90' : ''">
                <i class="fa-solid" :class="mobileOpen ? 'fa-xmark' : 'fa-bars-staggered'"></i>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileOpen" x-collapse x-cloak class="border-t border-slate-100 bg-white md:hidden shadow-lg">
            <nav class="flex flex-col p-6 space-y-4 text-center">
                <a href="{{ route('home') }}#home" @click="mobileOpen=false"
                   class="text-cocoa-600 hover:text-primary font-medium transition-all duration-300">
                    Home
                </a>
                <a href="{{ route('home') }}#produk" @click="mobileOpen=false"
                   class="text-cocoa-600 hover:text-primary font-medium transition-all duration-300">
                    Produk
                </a>
                <hr class="border-slate-100">
                <div class="flex justify-center gap-4 pt-2">
                    <a href="{{ route('login') }}"
                       class="w-full rounded-xl bg-primary py-3 text-white font-semibold shadow-md hover:bg-primary-dark transition-all duration-300 hover:-translate-y-0.5">
                        Masuk
                    </a>
                </div>
            </nav>
        </div>
    </header>

    {{-- CONTENT SLOT --}}
    <main class="pt-24 min-h-screen">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="relative mt-20 overflow-hidden bg-slate-50 pt-16 pb-8 border-t border-slate-100">
        <div class="absolute top-0 left-0 -translate-x-1/2 -translate-y-1/2 h-64 w-64 rounded-full bg-primary/5 blur-3xl"></div>

        <div class="mx-auto max-w-7xl px-6 relative z-10">
            <div class="grid gap-12 md:grid-cols-4 mb-12">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-white">
                            <i class="fa-solid fa-utensils text-sm"></i>
                        </div>
                        <span class="font-display text-2xl font-bold text-slate-800">donaTea.</span>
                    </div>
                    <p class="max-w-md text-slate-500 leading-relaxed text-sm">
                        Kantin digital modern untuk lingkungan sekolah. Pesan lebih cepat, makanan lebih sehat, pembayaran lebih aman.
                    </p>
                    <div class="mt-6 flex gap-3">
                        <a href="#"
                           class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-slate-400 shadow-sm hover:bg-primary hover:text-white transition-all duration-300">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="#"
                           class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-slate-400 shadow-sm hover:bg-primary hover:text-white transition-all duration-300">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="mb-6 font-display text-lg font-semibold text-slate-800">Tautan</h4>
                    <ul class="space-y-3 text-sm text-slate-500">
                        <li><a href="#home" class="hover:text-primary transition-all duration-300">Beranda</a></li>
                        <li><a href="#produk" class="hover:text-primary transition-all duration-300">Menu Favorit</a></li>
                        <li><a href="#langkah" class="hover:text-primary transition-all duration-300">Cara Pesan</a></li>
                        <li><a href="#produk" class="hover:text-primary transition-all duration-300">Produk Lengkap</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="mb-6 font-display text-lg font-semibold text-slate-800">Kontak</h4>
                    <ul class="space-y-4 text-sm text-slate-500">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot mt-1 text-primary"></i>
                            <span>SMKN 64 Jakarta, Lantai 1 Area Kantin</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-envelope text-primary"></i>
                            <span>halo@kantinrainbow.sch.id</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-slate-200 pt-8 text-center md:flex md:justify-between md:text-left">
                <p class="text-sm text-slate-400">
                    &copy; {{ date('Y') }} Kantin Rainbow. Dibangun dengan <span class="text-red-400">❤</span>.
                </p>
                <div class="mt-4 flex justify-center gap-6 text-sm text-slate-400 md:mt-0">
                    <a href="#" class="hover:text-slate-600 transition-all duration-300">Privacy</a>
                    <a href="#" class="hover:text-slate-600 transition-all duration-300">Terms</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="https://unpkg.com/swiper@9/swiper-bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            AOS.init({ duration: 800, offset: 80, once: true });
        });
    </script>

    @stack('scripts')
</body>
</html>
