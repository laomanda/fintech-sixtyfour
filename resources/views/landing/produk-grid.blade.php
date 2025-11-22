@extends('layouts.landing')

@section('title', 'Katalog Produk | Kantin donaTea')

@section('content')

    <style>
        /* Parallax Background Effect */
        .parallax-hero {
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        /* Floating Animation */
        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .float-animation {
            animation: float 6s ease-in-out infinite;
        }

        /* Stagger Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stagger-item {
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }

        .stagger-item:nth-child(1) {
            animation-delay: 0.1s;
        }

        .stagger-item:nth-child(2) {
            animation-delay: 0.2s;
        }

        .stagger-item:nth-child(3) {
            animation-delay: 0.3s;
        }

        .stagger-item:nth-child(4) {
            animation-delay: 0.4s;
        }

        .stagger-item:nth-child(5) {
            animation-delay: 0.5s;
        }

        .stagger-item:nth-child(6) {
            animation-delay: 0.6s;
        }

        /* Bento Grid Style */
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
            grid-auto-flow: dense;
        }

        .bento-item:nth-child(3n) {
            grid-column: span 1;
        }

        @media (min-width: 768px) {
            .bento-item:nth-child(5n) {
                grid-column: span 2;
                grid-row: span 1;
            }
        }

        /* Glassmorphism */
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Pagination Styling */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.5rem;
            height: 2.5rem;
            padding: 0 0.75rem;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.2s;
        }

        .pagination a {
            background: white;
            border: 2px solid #e2e8f0;
            color: #64748b;
            text-decoration: none;
        }

        .pagination a:hover {
            border-color: #ec4899;
            color: #ec4899;
            transform: translateY(-2px);
        }

        .pagination .active span {
            background: #ec4899;
            border-color: #ec4899;
            color: white;
        }

        .pagination .disabled span {
            background: #f1f5f9;
            border-color: #e2e8f0;
            color: #cbd5e1;
            cursor: not-allowed;
        }
    </style>

    {{-- HERO KATALOG – PARALLAX BACKGROUND --}}
    <section class="parallax-hero relative py-32 md:py-40 overflow-hidden"
        style="background-image: url('{{ asset('assets/Section-Hero.jpeg') }}');">

        {{-- Overlay Layer --}}
        {{-- layer gelap tipis biar foto tetap punya depth --}}
        <div class="absolute inset-0 bg-slate-900/20 mix-blend-multiply"></div>

        {{-- layer tint bubble-gum, tapi nggak nutupin foto --}}
        <div class="absolute inset-0 bg-gradient-to-r from-sky-50/65 via-white/20 to-pink-50/70"></div>


        {{-- Decorative Elements --}}
        <div class="absolute top-20 right-10 w-72 h-72 bg-pink-100 rounded-full blur-3xl opacity-30 float-animation"></div>
        <div class="absolute bottom-20 left-10 w-80 h-80 bg-sky-100 rounded-full blur-3xl opacity-40 float-animation"
            style="animation-delay: 1s;"></div>
        <div class="absolute top-1/2 left-1/3 w-64 h-64 bg-violet-100 rounded-full blur-3xl opacity-25 float-animation"
            style="animation-delay: 2s;"></div>

        {{-- Geometric Shapes --}}
        <div class="absolute top-10 left-10 w-20 h-20 border-4 border-pink-200 rounded-xl rotate-12 opacity-20"></div>
        <div class="absolute bottom-20 right-20 w-32 h-32 border-4 border-sky-200 rounded-full opacity-15"></div>
        <div class="absolute top-1/3 right-1/4 w-16 h-16 bg-pink-200 rounded-lg rotate-45 opacity-20"></div>

        <div class="relative z-10 mx-auto max-w-6xl px-6">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                {{-- Left Content --}}
                <div class="space-y-8">
                    {{-- Badge --}}
                    <div class="inline-flex items-center gap-3">
                        <div class="h-px w-12 bg-pink-500"></div>
                        <span
                            class="inline-flex items-center justify-center rounded-full border-2 border-pink-100 bg-white px-5 py-2 text-xs font-bold tracking-[0.25em] uppercase text-pink-500 shadow-lg">
                            Katalog donaTea
                        </span>
                    </div>

                    {{-- Title --}}
                    <div class="space-y-4">
                        <h1 class="font-bold text-4xl md:text-5xl lg:text-6xl leading-tight text-slate-900">
                            Temukan Menu
                            <span class="block text-pink-500">Favoritmu</span>
                        </h1>
                        <p class="text-base md:text-lg text-slate-600 leading-relaxed max-w-lg">
                            Semua menu disajikan segar dengan pilihan rasa kekinian. Telusuri katalog lengkap kami untuk
                            melihat detail, informasi singkat, dan ulasan pelanggan.
                        </p>
                    </div>

                    {{-- Stats Cards --}}
                    <div class="grid grid-cols-2 gap-4 max-w-lg">
                        {{-- Card: Total Menu --}}
                        <div class="rounded-2xl p-5 shadow-xl bg-pink-50 border border-pink-100">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shadow-sm">
                                    <i class="fa-solid fa-burger text-pink-500 text-sm"></i>
                                </div>
                                <span class="text-2xl font-bold text-slate-900">
                                    {{ $products->total() }}
                                </span>
                            </div>
                            <p class="text-xs text-pink-700 font-medium">
                                Menu aktif tersedia
                            </p>
                        </div>

                        {{-- Card: Estimasi Waktu --}}
                        <div class="rounded-2xl p-5 shadow-xl bg-sky-50 border border-sky-100">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shadow-sm">
                                    <i class="fa-solid fa-clock text-sky-500 text-sm"></i>
                                </div>
                                <span class="text-2xl font-bold text-slate-900">
                                    10
                                </span>
                            </div>
                            <p class="text-xs text-sky-700 font-medium">
                                Estimasi menit persiapan
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Right Content - Floating Card Preview --}}
                <div class="hidden lg:block relative">
                    <div class="relative w-full h-96">
                        @if (isset($latestProducts) && $latestProducts->count() > 0)
                            @foreach ($latestProducts as $index => $latestProduct)
                                @php
                                    $rating = round($latestProduct->reviews_avg_rating ?? 0, 1);
                                    $imagePath =
                                        optional($latestProduct->images->first())->path ??
                                        asset('assets/menu-placeholder.jpg');
                                @endphp
                                <div
                                    class="absolute {{ $index === 0 ? 'top-0 right-0 transform rotate-6' : 'bottom-0 left-0 transform -rotate-6' }} w-64 glass-card rounded-3xl p-4 shadow-2xl hover:rotate-0 transition-transform duration-300">
                                    <a href="{{ route('produk.show', $latestProduct->id) }}" class="block">
                                        <div class="w-full h-40 bg-slate-200 rounded-2xl mb-3 overflow-hidden">
                                            <img src="{{ $imagePath }}" class="w-full h-full object-cover"
                                                alt="{{ $latestProduct->nama }}">
                                        </div>
                                        <div class="space-y-2">
                                            <div class="flex items-center gap-1 text-xs">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i
                                                        class="{{ $rating >= $i ? 'fa-solid fa-star text-yellow-400' : 'fa-regular fa-star text-slate-200' }}"></i>
                                                @endfor
                                            </div>
                                            <h4 class="font-bold text-slate-900 line-clamp-1">{{ $latestProduct->nama }}
                                            </h4>
                                            <p class="text-sm font-bold text-pink-500">
                                                Rp {{ number_format($latestProduct->harga ?? 0, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        @else
                            {{-- Fallback jika tidak ada produk --}}
                            <div
                                class="absolute top-0 right-0 w-64 glass-card rounded-3xl p-4 shadow-2xl transform rotate-6 hover:rotate-0 transition-transform duration-300">
                                <div class="w-full h-40 bg-slate-200 rounded-2xl mb-3 overflow-hidden">
                                    <img src="{{ asset('assets/menu-placeholder.svg') }}" class="w-full h-full object-cover"
                                        alt="Menu">
                                </div>
                                <div class="space-y-2">
                                    <div class="flex items-center gap-1 text-yellow-400 text-xs">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <h4 class="font-bold text-slate-900">Menu Terbaru</h4>
                                    <p class="text-sm font-bold text-pink-500">Segera Hadir</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- LISTING PRODUK --}}
    <section class="relative bg-slate-50 py-20 overflow-hidden">
        {{-- Background Pattern --}}
        <div class="absolute inset-0 opacity-5">
            <div class="absolute top-0 left-0 w-full h-full"
                style="background-image: radial-gradient(circle, #e11d48 1px, transparent 1px); background-size: 30px 30px;">
            </div>
        </div>

        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @php
                $currentSearch = request('search');
            @endphp

            {{-- SEARCH SECTION --}}
            <div class="mb-16">
                <div class="max-w-3xl mx-auto">
                    {{-- Search Header --}}
                    <div class="text-center mb-8">
                        <h2 class="text-2xl md:text-3xl font-bold text-slate-900 mb-2">
                            Jelajahi <span class="text-pink-500">Koleksi Menu</span>
                        </h2>
                        <p class="text-sm text-slate-600">Cari menu favorit atau temukan sesuatu yang baru</p>
                    </div>

                    {{-- Search Bar --}}
                    <form action="{{ route('produk.list') }}" method="GET" class="relative">
                        <div class="relative group">
                            <div
                                class="absolute inset-0 bg-pink-500 rounded-full blur-xl opacity-20 group-hover:opacity-30 transition-opacity">
                            </div>
                            <div class="relative flex items-center">
                                <input type="text" name="search" value="{{ $currentSearch }}"
                                    placeholder="Cari menu favoritmu…"
                                    class="w-full h-14 rounded-full border-2 border-slate-200 bg-white pl-6 pr-24 text-sm text-slate-700 placeholder-slate-400 focus:border-pink-400 focus:ring-4 focus:ring-pink-100 transition-all shadow-lg">
                                <button type="submit"
                                    class="absolute right-2 h-10 px-6 rounded-full bg-pink-500 text-white font-semibold text-sm shadow-md hover:bg-pink-600 hover:scale-105 transition-all flex items-center gap-2">
                                    <i class="fa-solid fa-search"></i>
                                    <span class="hidden sm:inline">Cari</span>
                                </button>
                            </div>
                        </div>

                        @if ($currentSearch)
                            <div class="mt-4 text-center">
                                <span
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border-2 border-pink-100 text-sm">
                                    <span class="text-slate-600">Hasil untuk:</span>
                                    <span class="font-bold text-pink-500">"{{ $currentSearch }}"</span>
                                    <a href="{{ route('produk.list') }}" class="ml-2 text-slate-400 hover:text-pink-500">
                                        <i class="fa-solid fa-times"></i>
                                    </a>
                                </span>
                            </div>
                        @endif
                    </form>
                </div>
            </div>

            @if ($products->isEmpty())
                {{-- EMPTY STATE --}}
                <div class="max-w-2xl mx-auto">
                    @if ($currentSearch)
                        {{-- No Search Results --}}
                        <div class="rounded-3xl border-2 border-slate-200 bg-white p-12 text-center shadow-xl space-y-6">
                            <div
                                class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-pink-50 text-pink-500">
                                <i class="fa-solid fa-magnifying-glass-minus text-4xl"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-slate-900 mb-2">
                                    Tidak Ada Hasil
                                </h3>
                                <p class="text-slate-600">
                                    Kami tidak menemukan menu yang sesuai dengan
                                    <span class="font-bold text-pink-500">"{{ $currentSearch }}"</span>
                                </p>
                            </div>
                            <a href="{{ route('produk.list') }}"
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-pink-500 text-white font-semibold hover:bg-pink-600 transition-all">
                                <i class="fa-solid fa-arrow-left"></i>
                                Lihat Semua Menu
                            </a>
                        </div>
                    @else
                        {{-- No Products --}}
                        <div class="rounded-3xl border-2 border-slate-200 bg-white p-12 text-center shadow-xl space-y-6">
                            <div
                                class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-pink-50 text-pink-500">
                                <i class="fa-solid fa-burger text-4xl"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-slate-900 mb-2">
                                    Belum Ada Produk
                                </h3>
                                <p class="text-slate-600">
                                    Tambahkan menu melalui dashboard admin untuk memulai
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            @else
                {{-- INFO BAR --}}
                <div
                    class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-8 p-4 rounded-2xl bg-white border border-slate-200 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-pink-50 flex items-center justify-center">
                            <i class="fa-solid fa-filter text-pink-500"></i>
                        </div>
                        <p class="text-sm text-slate-600">
                            Menampilkan
                            <span class="font-bold text-slate-900">{{ $products->firstItem() }}</span>
                            -
                            <span class="font-bold text-slate-900">{{ $products->lastItem() }}</span>
                            dari
                            <span class="font-bold text-pink-500">{{ $products->total() }}</span>
                            menu
                        </p>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <i class="fa-solid fa-info-circle"></i>
                        <span>Geser untuk melihat lebih banyak</span>
                    </div>
                </div>

                {{-- BENTO GRID PRODUK (foto lebih dominan, konten ringkas) --}}
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($products as $index => $product)
        <article class="stagger-item group h-full">
            <div
                class="relative h-full rounded-2xl border border-slate-200 bg-white overflow-hidden
                       shadow-[0_6px_18px_rgba(15,23,42,0.06)]
                       transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_10px_24px_rgba(15,23,42,0.10)] hover:border-pink-300">

                {{-- FOTO (lebih tinggi, card tetap compact) --}}
                <div class="relative h-48 md:h-52 overflow-hidden bg-slate-100">
                    <img
                        src="{{ optional($product->images->first())->path ?? asset('assets/menu-placeholder.jpg') }}"
                        alt="{{ $product->nama }}"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">

                    {{-- Overlay Gradient --}}
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent
                               opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    </div>

                    {{-- Stock Badge --}}
                    <div class="absolute top-3 left-3">
                        @if (isset($product->stok))
                            @if ($product->stok <= 0)
                                <span
                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-slate-900
                                           text-white text-[10px] font-semibold shadow">
                                    <i class="fa-solid fa-circle-xmark text-[9px]"></i>
                                    Habis
                                </span>
                            @elseif ($product->stok <= 5)
                                <span
                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-red-500
                                           text-white text-[10px] font-semibold shadow animate-pulse">
                                    <i class="fa-solid fa-fire text-[9px]"></i>
                                    Sisa {{ $product->stok }}
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-emerald-500
                                           text-white text-[10px] font-semibold shadow">
                                    <i class="fa-solid fa-circle-check text-[9px]"></i>
                                    Tersedia
                                </span>
                            @endif
                        @endif
                    </div>
                </div>

                {{-- CONTENT (dipersingkat) --}}
                <div class="p-4 space-y-3">
                    {{-- Rating --}}
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-0.5">
                            @php
                                $rating = round($product->reviews_avg_rating ?? 0, 1);
                            @endphp
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fa-solid fa-star text-[11px] {{ $rating >= $i ? 'text-yellow-400' : 'text-slate-200' }}"></i>
                            @endfor
                            <span class="ml-1.5 text-[10px] font-semibold text-slate-700">
                                {{ $rating > 0 ? $rating : 'Baru' }}
                            </span>
                        </div>
                        <span class="text-[10px] text-slate-400">
                            {{ $product->reviews_count ?? 0 }} ulasan
                        </span>
                    </div>

                    {{-- Nama + deskripsi singkat (1 baris) --}}
                    <div>
                        <a href="{{ route('produk.show', $product->id) }}" class="block">
                            <h3
                                class="text-sm md:text-[0.95rem] font-semibold text-slate-900
                                       group-hover:text-pink-500 transition-colors line-clamp-1">
                                {{ $product->nama }}
                            </h3>
                        </a>
                        <p class="text-[11px] text-slate-600 mt-0.5 line-clamp-1">
                            {{ $product->deskripsi_singkat ?? 'Menu favorit dengan bahan segar.' }}
                        </p>
                    </div>

                    {{-- Harga --}}
                    <div class="flex items-center justify-between pt-1 border-t border-slate-100">
                        <div>
                            <p class="text-[10px] text-slate-500 mb-0.5">Harga</p>
                            <p class="text-lg font-bold text-pink-500">
                                Rp {{ number_format($product->harga ?? 0, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    {{-- Aksi --}}
                    <div class="flex items-center gap-2 pt-1">
                        <a href="{{ route('produk.show', $product->id) }}"
                           class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-full
                                  border border-slate-200 text-[11px] font-semibold text-slate-700
                                  hover:border-pink-500 hover:text-pink-500 transition-all">
                            <i class="fa-regular fa-eye text-[11px]"></i>
                            Detail
                        </a>

                        <form action="{{ route('customer.cart.add', $product->id) }}" method="POST" class="flex-1">
                            @csrf
                            <button
                                type="submit"
                                @if (isset($product->stok) && $product->stok <= 0) disabled @endif
                                class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-full
                                       text-[11px] font-semibold transition-all
                                       @if (isset($product->stok) && $product->stok <= 0)
                                           bg-slate-100 text-slate-400 cursor-not-allowed
                                       @else
                                           bg-pink-500 text-white hover:bg-pink-600 hover:scale-105
                                           shadow-md hover:shadow-lg
                                       @endif">
                                <i class="fa-solid fa-bag-shopping text-[11px]"></i>
                                @if (isset($product->stok) && $product->stok <= 0)
                                    Habis
                                @else
                                    Keranjang
                                @endif
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </article>
    @endforeach
</div>


                {{-- PAGINATION --}}
                @if ($products->hasPages())
                    <div class="mt-12 flex justify-center">
                        <div class="flex items-center gap-2">
                            {{ $products->links() }}
                        </div>
                    </div>
                @endif

            @endif
        </div>
    </section>

@endsection
