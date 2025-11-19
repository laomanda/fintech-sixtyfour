@extends('layouts.landing')

@section('title', 'Kantin donaTea | Modern Healthy Food')

@section('content')

    {{-- HERO SECTION – PARALLAX + SLIDESHOW FOTO --}}
    <section id="home"
             class="relative overflow-hidden pt-24 pb-20 lg:pt-28 lg:pb-24 bg-latte-100 border-b border-latte-200/70">
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute -top-32 left-1/3 h-72 w-72 rounded-full bg-primary-soft/40 blur-[180px]"></div>
            <div class="absolute bottom-0 right-0 h-64 w-64 rounded-full bg-yellowbrand-soft/60 blur-[120px]"></div>
        </div>

        @php
            $heroSlides = collect($galleries ?? [])
                ->take(3)
                ->map(function ($item) {
                    return [
                        'image'   => $item->gambar,
                        'title'   => $item->judul,
                        'caption' => $item->deskripsi_singkat ?? 'Suasana kantin modern yang bersih.',
                    ];
                });

            $fallbackSlides = collect([
                [
                    'image'   => asset('assets/Section-Hero.jpeg'),
                    'title'   => 'Pengambilan tertib',
                    'caption' => 'Siswa tinggal ambil sesuai nomor tanpa perlu antre.',
                ],
                [
                    'image'   => 'https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?auto=format&fit=crop&w=900&q=80',
                    'title'   => 'Menu sehat harian',
                    'caption' => 'Chef kantin menyiapkan menu bergizi dan higienis.',
                ],
                [
                    'image'   => 'https://images.unsplash.com/photo-1498654896293-37aacf113fd9?auto=format&fit=crop&w=900&q=80',
                    'title'   => 'Pembayaran cashless',
                    'caption' => 'QRIS dan saldo siswa siap dipakai di setiap loket.',
                ],
            ]);

            if ($heroSlides->count() < 3) {
                $heroSlides = $heroSlides->concat($fallbackSlides)->take(3);
            }
        @endphp

        <div class="mx-auto max-w-6xl px-6 relative z-10">
            <div class="grid gap-12 lg:grid-cols-2 items-center">

                {{-- Hero Text --}}
                <div data-aos="fade-right" class="space-y-7">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/80 px-4 py-1.5 shadow-sm border border-latte-200 text-[11px] font-semibold tracking-[0.18em] text-cocoa-500 uppercase">
                        Fresh • Hygienic • On Time
                    </span>

                    <div class="space-y-4">
                        <p class="text-sm font-semibold tracking-[0.3em] uppercase text-primary">Kantin donaTea</p>
                        <h1 class="font-display text-[2.85rem] leading-tight font-bold text-cocoa-600">
                            Freshly served, just for sekolahmu.
                        </h1>
                        <p class="text-base md:text-lg text-cocoa-400 max-w-xl">
                            Pilih menu favorit dari kelas, bayar cashless, dan ambil saat status pesanan sudah siap.
                            Waktu istirahat jadi tenang, antrean lebih tertata.
                        </p>
                    </div>

                    {{-- Quick Actions --}}
                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('produk.list') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-full bg-primary px-6 py-3 text-sm font-semibold text-white shadow-soft hover:bg-primary-dark transition-all duration-300">
                            <i class="fa-solid fa-bowl-food text-sm"></i>
                            Order Sekarang
                        </a>
                        <a href="#langkah"
                           class="inline-flex items-center justify-center gap-2 rounded-full border border-cocoa-300/60 bg-white px-6 py-3 text-sm font-semibold text-cocoa-500 hover:text-primary hover:border-primary transition-all duration-300">
                            <i class="fa-solid fa-mobile-screen-button text-sm"></i>
                            Cara Kerja Kami
                        </a>
                    </div>

                    {{-- Mini Stats --}}
                    <div class="grid grid-cols-3 gap-4 pt-4 max-w-md text-sm">
                        <div class="rounded-2xl bg-white px-4 py-3 shadow-soft border border-white flex flex-col gap-1">
                            <span class="font-semibold text-cocoa-600">
                                {{ ($stats['total_products'] ?? 0) }} Menu
                            </span>
                            <span class="text-[11px] text-cocoa-400">Varian sehat tiap minggu</span>
                        </div>
                        <div class="rounded-2xl bg-white px-4 py-3 shadow-soft border border-white flex flex-col gap-1">
                            <span class="font-semibold text-cocoa-600">100% Halal</span>
                            <span class="text-[11px] text-cocoa-400">Diawasi kantin sekolah</span>
                        </div>
                        <div class="rounded-2xl bg-white px-4 py-3 shadow-soft border border-white flex flex-col gap-1">
                            <span class="font-semibold text-cocoa-600">Cashless</span>
                            <span class="text-[11px] text-cocoa-400">QRIS & saldo siswa</span>
                        </div>
                    </div>
                </div>

                {{-- Hero Slideshow (3 Foto) --}}
                <div data-aos="fade-left">
                    <div class="relative hero-slideshow-wrapper" data-hero-slider>
                        <div class="rounded-[32px] bg-white border border-latte-200 shadow-[0_35px_90px_rgba(74,55,40,0.13)] p-5">
                            <div class="relative aspect-[4/3] overflow-hidden rounded-3xl bg-latte-200/60">
                                @foreach($heroSlides as $index => $slide)
                                    <div class="hero-slide absolute inset-0 flex flex-col {{ $index === 0 ? 'opacity-100 scale-100' : 'opacity-0 scale-95 pointer-events-none' }}"
                                         data-index="{{ $index }}">
                                        <img src="{{ $slide['image'] }}"
                                             alt="{{ $slide['title'] }}"
                                             class="h-full w-full object-cover rounded-3xl">
                                        <div class="absolute inset-x-6 bottom-6 rounded-2xl bg-white/90 px-5 py-4 shadow-soft text-cocoa-500">
                                            <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-primary">
                                                {{ sprintf('Slide %02d', $index + 1) }}
                                            </p>
                                            <p class="font-display text-lg font-semibold text-cocoa-600">
                                                {{ $slide['title'] }}
                                            </p>
                                            <p class="text-xs text-cocoa-400">
                                                {{ $slide['caption'] }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-5 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-2 w-32">
                                    @foreach($heroSlides as $index => $slide)
                                        <span class="hero-indicator-bar h-1.5 flex-1 rounded-full bg-latte-200 overflow-hidden">
                                            <span class="block h-full bg-primary hero-indicator-fill origin-left {{ $index === 0 ? 'scale-x-100' : 'scale-x-0' }}"></span>
                                        </span>
                                    @endforeach
                                </div>
                                <p class="text-xs font-medium text-cocoa-400 uppercase tracking-[0.45em]">Cantik & Higienis</p>
                            </div>
                        </div>

                        
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- SECTION: TENTANG KAMI + STATISTIK (PARALLAX FEEL) --}}
    <section class="relative py-16 md:py-20 bg-slate-50 overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-px bg-slate-100/60"></div>
        <div class="absolute -top-12 right-10 h-48 w-48 rounded-full bg-primary/10 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 h-64 w-64 rounded-full bg-emerald-200/30 blur-[130px]"></div>

        <div class="mx-auto max-w-7xl px-6 grid gap-10 lg:grid-cols-2 items-center relative z-10">
            <div data-aos="fade-right">
                <p class="text-xs font-semibold tracking-[0.20em] uppercase text-primary mb-2">
                    Tentang donaTea
                </p>
                <h2 class="text-2xl md:text-3xl font-display font-bold text-slate-900 mb-4">
                    Istirahat lebih tenang, antrean berkurang, gizi tetap terkontrol.
                </h2>
                <p class="text-sm md:text-base text-slate-600 mb-4">
                    Kantin donaTea dirancang untuk mendukung aktivitas belajar di sekolah.
                    Sistem pemesanan online membantu siswa dan guru mengatur waktu istirahat dengan lebih baik,
                    tanpa khawatir kehabisan makanan.
                </p>
                <p class="text-sm md:text-base text-slate-600">
                    Setiap menu diseleksi agar ramah kantong siswa, tetap mengutamakan kebersihan, dan disajikan
                    dengan proses yang terdata rapi melalui aplikasi.
                </p>
            </div>

            <div data-aos="fade-left" class="grid grid-cols-2 gap-4">
                <div class="group rounded-2xl bg-white/90 backdrop-blur border border-white/60 px-5 py-4 shadow-[0_12px_35px_rgba(15,23,42,0.08)]">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-primary">Transaksi per minggu</span><br>
                    <span class="mt-2 text-2xl font-bold text-slate-900">
                        {{ number_format($stats['transactions_week'] ?? 0) }}
                    </span>
                    <span class="mt-1 text-[11px] text-slate-500">Tanpa antre panjang.</span>
                </div>
                <div class="group rounded-2xl bg-greenbrand-soft/50 border border-greenbrand-soft/60 px-5 py-4 shadow-[0_12px_30px_rgba(16,185,129,0.12)]">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-emerald-600">Menu sehat tersedia</span><br>
                    <span class="mt-2 text-2xl font-bold text-slate-900">
                        {{ $stats['total_products'] ?? 0 }}+
                    </span>
                    <span class="mt-1 text-[11px] text-slate-500">Minuman dan Makanan.</span>
                </div>
                <div class="group rounded-2xl bg-white/90 border border-slate-100 px-5 py-4 shadow-[0_12px_30px_rgba(8,47,73,0.08)]">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-500">Waktu ambil rata-rata</span><br>
                    <span class="mt-2 text-2xl font-bold text-slate-900">&lt; 3 mnt</span>
                    <span class="mt-1 text-[11px] text-slate-500">Berbasis nomor pesanan.</span>
                </div>
                <div class="group rounded-2xl bg-primary-soft/40 border border-primary-soft/60 px-5 py-4 shadow-[0_12px_30px_rgba(79,70,229,0.12)]">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-primary">Kepuasan siswa</span><br>
                    <span class="mt-2 text-2xl font-bold text-emerald-600">
                        {{ number_format($stats['avg_rating'] ?? 0, 1) }}
                    </span>
                    <span class="mt-1 text-[11px] text-slate-500">
                        Rating rata-rata dari {{ $stats['total_reviews'] ?? 0 }} ulasan.
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION: MENGAPA MEMILIH KAMI --}}
    <section class="relative py-18 md:py-20 bg-slate-50 overflow-hidden">
        <div class="absolute inset-x-0 top-8 flex justify-between px-10">
            <div class="h-24 w-24 rounded-full bg-yellow-200/40 blur-3xl"></div>
            <div class="h-24 w-24 rounded-full bg-primary/20 blur-3xl"></div>
        </div>

        <div class="mx-auto max-w-7xl px-6 relative z-10">
            <div class="text-center max-w-2xl mx-auto mb-10" data-aos="fade-up">
                <p class="text-xs font-semibold tracking-[0.20em] uppercase text-primary">
                    Mengapa Memilih Kantin donaTea?
                </p>
                <h2 class="mt-3 text-2xl md:text-3xl font-display font-bold text-slate-900">
                    Nyaman, terkontrol, dan cocok untuk ritme sekolah modern.
                </h2>
                <p class="mt-3 text-sm md:text-base text-slate-600">
                    Bukan cuma soal makan, tapi kenyamanan dan pengalaman istirahat yang lebih tertata.
                </p>
            </div>

            <div class="relative mt-2">
                <div class="hidden md:block absolute left-0 right-0 top-1/2 -translate-y-1/2 px-8 pointer-events-none">
                    <div class="h-[2px] bg-slate-200"></div>
                </div>
                <div class="grid gap-6 md:grid-cols-3 relative z-10">
                <div data-aos="fade-up" class="group relative rounded-2xl bg-white/90 border border-white/70 p-6 shadow-[0_15px_40px_rgba(15,23,42,0.08)] hover:shadow-[0_25px_45px_rgba(15,23,42,0.12)] transition-all duration-300 hover:-translate-y-1">
                    <span class="absolute inset-x-6 top-0 h-1 rounded-full bg-primary-soft"></span>
                    <div class="mt-3 h-12 w-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary">
                        <i class="fa-solid fa-shield-heart text-sm"></i>
                    </div>
                    <h3 class="font-semibold text-slate-900 mb-2 text-base">Lebih Higienis</h3>
                    <p class="text-sm text-slate-600">
                        Pemesanan tercatat dalam sistem, meminimalkan kerumunan di depan etalase dan kontak langsung dengan uang tunai.
                    </p>
                </div>

                <div data-aos="fade-up" data-aos-delay="100"
                     class="group relative rounded-2xl bg-white/90 border border-white/70 p-6 shadow-[0_15px_40px_rgba(16,185,129,0.15)] hover:shadow-[0_25px_45px_rgba(16,185,129,0.25)] transition-all duration-300 hover:-translate-y-1">
                    <span class="absolute inset-x-6 top-0 h-1 rounded-full bg-secondary-soft"></span>
                    <div class="mt-3 h-12 w-12 rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-600">
                        <i class="fa-solid fa-list-check text-sm"></i>
                    </div>
                    <h3 class="font-semibold text-slate-900 mb-2 text-base">Menu Terencana</h3>
                    <p class="text-sm text-slate-600">
                        Menu bisa disesuaikan per hari atau per tema (sehat, hemat, spesial ujian) sehingga lebih terarah dan mudah dipantau.
                    </p>
                </div>

                <div data-aos="fade-up" data-aos-delay="200"
                     class="group relative rounded-2xl bg-white/90 border border-white/70 p-6 shadow-[0_15px_40px_rgba(250,204,21,0.25)] hover:shadow-[0_25px_45px_rgba(250,204,21,0.35)] transition-all duration-300 hover:-translate-y-1">
                    <span class="absolute inset-x-6 top-0 h-1 rounded-full bg-yellowbrand-soft"></span>
                    <div class="mt-3 h-12 w-12 rounded-2xl bg-yellow-100 flex items-center justify-center text-yellow-600">
                        <i class="fa-solid fa-chart-line text-sm"></i>
                    </div>
                    <h3 class="font-semibold text-slate-900 mb-2 text-base">Laporan Rapi</h3>
                    <p class="text-sm text-slate-600">
                        Setiap transaksi tercatat sehingga memudahkan kantin, sekolah, dan orang tua untuk memantau pengeluaran.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION: MENU FAVORIT --}}
    <section id="produk" class="relative py-18 md:py-20 bg-latte-50 border-y border-latte-200/70 overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-28 bg-white/70"></div>
        <div class="absolute -right-16 bottom-6 h-56 w-56 rounded-full bg-yellowbrand-soft/60 blur-[140px]"></div>
        <div class="mx-auto max-w-7xl px-6 relative z-10">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
                <div data-aos="fade-right">
                    <p class="text-xs font-semibold tracking-[0.20em] uppercase text-primary">
                        Menu Favorit Siswa
                    </p>
                    <h2 class="mt-2 text-2xl md:text-3xl font-display font-bold text-slate-900">
                        Pilihan yang paling sering dipesan.
                    </h2>
                    <p class="mt-2 text-sm text-slate-600 max-w-md">
                        Beberapa menu yang hampir tidak pernah absen di jam istirahat. Cocok untuk lapar tapi tetap ingin sehat.
                    </p>
                </div>
                <div data-aos="fade-left">
                    <a href="{{ route('produk.list') }}"
                       class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 hover:text-primary transition-all duration-300">
                        Lihat semua produk
                        <i class="fa-solid fa-arrow-right-long text-xs"></i>
                    </a>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($favoriteProducts ?? [] as $product)
                    <div data-aos="fade-up"
                         class="group relative bg-white rounded-2xl p-3 shadow-[0_20px_45px_rgba(15,23,42,0.08)] hover:shadow-[0_25px_50px_rgba(15,23,42,0.14)] transition-all duration-300 hover:-translate-y-1 border border-white/70">
                        <span class="absolute inset-x-6 top-0 h-1 rounded-full bg-primary-soft opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                        <div class="relative h-52 w-full overflow-hidden rounded-xl bg-slate-50">
                            <img src="{{ optional($product->images->first())->path ?? asset('assets/menu-placeholder.jpg') }}"
                                 alt="{{ $product->nama }}"
                                 class="h-full w-full object-cover transition-all duration-500 group-hover:scale-105">
                            <div class="absolute top-3 left-3">
                                @if($product->stok <= 5)
                                    <span class="px-2.5 py-1 rounded-full bg-red-500 text-white text-[10px] font-semibold uppercase shadow-sm">
                                        Sisa {{ $product->stok }}
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-white text-slate-800 text-[10px] font-semibold uppercase shadow-sm">
                                        Ready
                                    </span>
                                @endif
                            </div>

                            <div class="absolute inset-x-0 bottom-0 p-3 opacity-0 translate-y-3 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                                <form action="{{ route('customer.cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="w-full rounded-xl bg-slate-900 py-2.5 text-xs font-semibold text-white shadow-md hover:bg-primary transition-all duration-300">
                                        <i class="fa-solid fa-cart-plus mr-1"></i> Tambah ke Keranjang
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="p-2 pt-3">
                            <div class="flex justify-between items-start gap-2 mb-1.5">
                                <div>
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400 mb-0.5">
                                        Menu Sehat
                                    </p>
                                    <h3 class="text-sm font-semibold text-slate-900 line-clamp-1 group-hover:text-primary transition-all duration-300">
                                        <a href="{{ route('produk.show', $product->id) }}">
                                            {{ $product->nama }}
                                        </a>
                                    </h3>
                                </div>
                                <p class="text-sm font-bold text-primary whitespace-nowrap">
                                    {{ number_format($product->harga / 1000, 0) }}k
                                </p>
                            </div>
                            <div class="flex items-center gap-1 text-[11px] text-slate-500">
                                <i class="fa-solid fa-star text-yellow-400 text-xs"></i>
                                @if(($product->reviews_count ?? 0) > 0)
                                    <span class="font-semibold text-slate-700">
                                        {{ number_format($product->reviews_avg_rating, 1) }}
                                    </span>
                                    <span>({{ $product->reviews_count }} ulasan)</span>
                                @else
                                    <span class="text-[11px] text-slate-500">Belum ada ulasan</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="rounded-[28px] bg-white px-8 py-10 text-center border border-latte-200 shadow-soft flex flex-col items-center gap-4">
                            <span class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-latte-100 text-primary text-2xl">
                                <i class="fa-solid fa-box-open"></i>
                            </span>
                            <div class="space-y-2">
                                <p class="text-base font-semibold text-cocoa-600">Belum ada menu favorit yang ditampilkan.</p>
                                <p class="text-sm text-cocoa-400 max-w-md mx-auto">
                                    Tambahkan produk di dashboard admin agar pengunjung bisa melihat highlight menu terbaik.
                                </p>
                            </div>
                            <a href="#gallery"
                               class="inline-flex items-center gap-2 rounded-full border border-latte-200 px-5 py-2.5 text-sm font-medium text-cocoa-500 hover:border-primary hover:text-primary transition">
                                Lihat suasana kantin
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- SECTION: ULASAN PELANGGAN --}}
    @php
        $testimonialCards = [
            [
                'name' => 'Aulia, Kelas XI RPL',
                'subtitle' => 'Sering pesan bekal sebelum jam pertama.',
                'quote' => '“Enak banget karena nggak perlu lari ke kantin duluan. Tinggal pesan dari kelas, pas istirahat tinggal ambil sesuai nomor.”',
                'delay' => 0,
            ],
            [
                'name' => 'Bapak Fajar, Guru BK',
                'subtitle' => 'Memantau pola jajan siswa lebih mudah.',
                'quote' => '“Dengan sistem kantin digital, kami bisa mengarahkan siswa untuk memilih menu yang lebih sehat tanpa mengganggu kenyamanan mereka.”',
                'delay' => 100,
            ],
            [
                'name' => 'Orang Tua Siswa',
                'subtitle' => 'Nyaman karena transaksi tercatat rapi.',
                'quote' => '“Anak tetap bisa jajan, tapi kami tahu uangnya dipakai untuk apa. Sistem seperti ini membantu kami sebagai orang tua merasa lebih tenang.”',
                'delay' => 200,
            ],
        ];
    @endphp

    <section id="ulasan" class="relative py-18 md:py-20 bg-slate-50 overflow-hidden">
        <div class="mx-auto max-w-7xl px-6 relative z-10">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
                <div data-aos="fade-right">
                    <p class="text-xs font-semibold tracking-[0.20em] uppercase text-primary">
                        Ulasan Siswa & Guru
                    </p>
                    <h2 class="mt-2 text-2xl md:text-3xl font-display font-bold text-slate-900">
                        Mereka yang sudah mencoba Kantin Rainbow.
                    </h2>
                    <p class="mt-2 text-sm md:text-base text-slate-600 max-w-xl">
                        Beberapa testimoni asli yang sudah diverifikasi dari pengguna kantin digital. Bantu siswa baru merasa lebih yakin untuk ikut mencoba.
                    </p>
                </div>
                <div class="mt-3 md:mt-0 text-sm text-slate-500" data-aos="fade-left">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 shadow-sm border border-slate-100 text-slate-500">
                        <i class="fa-solid fa-comment-dots text-xs text-primary"></i>
                        <span class="font-semibold text-slate-700">Testimoni Pilihan</span>
                    </div>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                @foreach($testimonialCards as $card)
                    <div class="group relative rounded-2xl bg-white/95 border border-white/70 p-5 shadow-[0_20px_45px_rgba(15,23,42,0.12)] hover:shadow-[0_25px_55px_rgba(15,23,42,0.18)] transition-all duration-300 hover:-translate-y-1"
                         data-aos="fade-up"
                         data-aos-delay="{{ $card['delay'] }}">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">
                                    {{ $card['name'] }}
                                </p>
                                <p class="text-[11px] text-slate-400">
                                    {{ $card['subtitle'] }}
                                </p>
                            </div>
                            <div class="flex items-center gap-1 text-xs text-yellow-400">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid fa-star"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            {{ $card['quote'] }}
                        </p>
                        <span class="absolute right-6 top-6 text-yellow-400/40">
                            <i class="fa-solid fa-quote-right text-xl"></i>
                        </span>
                    </div>
                @endforeach
            </div>

            </div>
        </div>
    </section>

    {{-- SECTION: GALERI (SLIDER HORIZONTAL) --}}
    <section id="gallery" class="relative py-16 md:py-20 bg-white border-t border-latte-200/70 overflow-hidden">
        {{-- aksen background atas --}}
        <div class="pointer-events-none absolute inset-x-0 top-0 h-24 bg-latte-100"></div>

        <div class="relative z-10 mx-auto max-w-6xl px-6 lg:px-8">
            {{-- Header --}}
            <div class="mb-8 md:mb-10 text-center" data-aos="fade-up">
                <p class="text-xs font-semibold tracking-[0.20em] uppercase text-primary">
                    Suasana Kantin
                </p>
                <h2 class="mt-2 text-2xl md:text-3xl font-display font-bold text-slate-900">
                    Galeri Kantin donaTea
                </h2>
                <p class="mt-3 text-sm md:text-base text-slate-600 max-w-xl mx-auto">
                    Beberapa momen ketika kantin berjalan, dari jam istirahat sampai sesi khusus event sekolah.
                </p>
            </div>

            @php
                $hasGallery = isset($galleries) && count($galleries);
            @endphp

            {{-- Kalau ADA foto galeri: tampilkan slider --}}
            @if($hasGallery)
                <div class="gallery-swiper relative mt-4 md:mt-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="swiper-wrapper pb-8 md:pb-10">
                        @foreach($galleries as $item)
                            <div class="swiper-slide w-[260px] sm:w-[300px] md:w-[320px]">
                                <div
                                    class="group relative h-[240px] sm:h-[260px] overflow-hidden rounded-2xl bg-slate-100
                                        border border-white/70 shadow-[0_15px_35px_rgba(15,23,42,0.15)]
                                        hover:shadow-[0_25px_45px_rgba(15,23,42,0.20)]
                                        cursor-pointer transition-all duration-300">
                                    <img
                                        src="{{ $item->gambar }}"
                                        alt="{{ $item->judul }}"
                                        class="h-full w-full object-cover transition-all duration-500 group-hover:scale-105">
                                    <div
                                        class="absolute inset-0 bg-black/40 opacity-0 transition-all duration-300 group-hover:opacity-100">
                                    </div>
                                    <div
                                        class="absolute inset-x-0 bottom-0 p-4 translate-y-3 group-hover:translate-y-0 transition-all duration-300">
                                        <h3 class="mb-1 text-sm font-semibold text-white">
                                            {{ $item->judul }}
                                        </h3>
                                        <p class="text-[11px] text-slate-100 line-clamp-2">
                                            {{ $item->deskripsi_singkat }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination swiper --}}
                    <div class="swiper-pagination !bottom-0"></div>
                </div>
            @else
                {{-- Kalau BELUM ada foto: tampilkan empty state yang rapi di tengah --}}
                <div class="mt-4 md:mt-6" data-aos="fade-up" data-aos-delay="100">
                    <div
                        class="mx-auto flex max-w-4xl flex-col items-center gap-4 rounded-[32px] border border-latte-200
                            bg-latte-50 px-6 py-10 md:px-10 md:py-12 shadow-soft text-center">
                        <span
                            class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-white text-primary text-2xl shadow-soft">
                            <i class="fa-solid fa-camera"></i>
                        </span>
                        <p class="text-base font-semibold text-cocoa-600">
                            Belum ada foto galeri yang diunggah.
                        </p>
                        <p class="max-w-2xl text-sm text-cocoa-400">
                            Tambahkan dokumentasi kegiatan melalui menu galeri di dashboard admin
                            untuk membuat pengunjung lebih percaya.
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- SECTION: LANGKAH PEMESANAN (3 LANGKAH) --}}
    <section id="langkah" class="relative py-18 md:py-20 bg-latte-50 border-t border-latte-200/70">
        <div class="mx-auto max-w-7xl px-6">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 mb-10">
                <div data-aos="fade-right" class="max-w-xl">
                    <p class="text-xs font-semibold tracking-[0.20em] uppercase text-primary mb-2">
                        Cara Pesan
                    </p>
                    <h2 class="text-2xl md:text-3xl font-display font-bold text-cocoa-600 mb-3">
                        3 langkah sederhana sampai makanan siap diambil.
                    </h2>
                    <p class="text-sm md:text-base text-cocoa-400">
                        Alur dibuat singkat supaya siswa tetap fokus belajar dan tidak kehilangan waktu istirahat hanya untuk antre.
                    </p>
                </div>
                <div data-aos="fade-left">
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 rounded-full bg-primary px-6 py-3 text-sm font-semibold text-white shadow-md hover:bg-primary-dark hover:shadow-lg transition-all duration-300">
                        Mulai Pesan Sekarang
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                {{-- Step 1 --}}
                <div data-aos="fade-up"
                     class="relative rounded-2xl border border-latte-200 bg-white px-6 py-7 shadow-soft hover:-translate-y-1 transition-all duration-300">
                    <span class="absolute -top-4 left-5 inline-flex items-center gap-2 rounded-full bg-primary-soft px-4 py-1 text-[11px] font-semibold tracking-[0.20em] uppercase text-cocoa-600">
                        Langkah 01
                    </span>
                    <div class="flex items-center justify-between mb-4 pt-2">
                        <div class="h-12 w-12 rounded-2xl bg-primary/15 text-primary flex items-center justify-center">
                            <i class="fa-solid fa-user text-base"></i>
                        </div>
                        <span class="text-3xl font-display font-bold text-latte-200">01</span>
                    </div>
                    <h3 class="text-base font-semibold text-cocoa-600 mb-2">Buka halaman kantin digital</h3>
                    <p class="text-sm text-cocoa-400">
                        Akses halaman kantin melalui browser HP atau laptop sebelum jam istirahat dimulai.
                    </p>
                    <ul class="mt-4 space-y-2 text-xs text-cocoa-500">
                        <li class="flex items-start gap-2">
                            <span class="mt-1 h-1.5 w-1.5 rounded-full bg-primary"></span>
                            <span>Login dengan akun sekolah atau gunakan akun orang tua.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-1 h-1.5 w-1.5 rounded-full bg-primary"></span>
                            <span>Aktifkan notifikasi WhatsApp untuk pengingat slot pemesanan.</span>
                        </li>
                    </ul>
                </div>

                {{-- Step 2 --}}
                <div data-aos="fade-up" data-aos-delay="100"
                     class="relative rounded-2xl border border-latte-200 bg-white px-6 py-7 shadow-soft hover:-translate-y-1 transition-all duration-300">
                    <span class="absolute -top-4 left-5 inline-flex items-center gap-2 rounded-full bg-greenbrand-soft px-4 py-1 text-[11px] font-semibold tracking-[0.20em] uppercase text-cocoa-600">
                        Langkah 02
                    </span>
                    <div class="flex items-center justify-between mb-4 pt-2">
                        <div class="h-12 w-12 rounded-2xl bg-emerald-100/20 text-emerald-300 flex items-center justify-center">
                            <i class="fa-solid fa-utensils text-base"></i>
                        </div>
                        <span class="text-3xl font-display font-bold text-latte-200">02</span>
                    </div>
                    <h3 class="text-base font-semibold text-cocoa-600 mb-2">Pilih menu & atur pesanan</h3>
                    <p class="text-sm text-cocoa-400">
                        Jelajahi menu, pilih produk sesuai selera, atur jumlah, lalu masukkan ke keranjang sebelum jam istirahat.
                    </p>
                    <ul class="mt-4 space-y-2 text-xs text-cocoa-500">
                        <li class="flex items-start gap-2">
                            <span class="mt-1 h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                            <span>Saring menu sesuai kategori favorit atau kebutuhan gizi.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-1 h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                            <span>Tambahkan catatan alergi atau level pedas supaya koki siap.</span>
                        </li>
                    </ul>
                </div>

                {{-- Step 3 --}}
                <div data-aos="fade-up" data-aos-delay="200"
                     class="relative rounded-2xl border border-latte-200 bg-white px-6 py-7 shadow-soft hover:-translate-y-1 transition-all duration-300">
                    <span class="absolute -top-4 left-5 inline-flex items-center gap-2 rounded-full bg-yellowbrand-soft px-4 py-1 text-[11px] font-semibold tracking-[0.20em] uppercase text-cocoa-600">
                        Langkah 03
                    </span>
                    <div class="flex items-center justify-between mb-4 pt-2">
                        <div class="h-12 w-12 rounded-2xl bg-yellow-200/20 text-yellow-300 flex items-center justify-center">
                            <i class="fa-solid fa-bag-shopping text-base"></i>
                        </div>
                        <span class="text-3xl font-display font-bold text-latte-200">03</span>
                    </div>
                    <h3 class="text-base font-semibold text-cocoa-600 mb-2">Bayar & ambil sesuai nomor</h3>
                    <p class="text-sm text-cocoa-400">
                        Selesaikan pembayaran (tunai atau cashless), lalu ambil pesanan di loket sesuai nomor antrian ketika status sudah \"siap\".
                    </p>
                    <ul class="mt-4 space-y-2 text-xs text-cocoa-500">
                        <li class="flex items-start gap-2">
                            <span class="mt-1 h-1.5 w-1.5 rounded-full bg-yellow-300"></span>
                            <span>Gunakan QRIS, saldo siswa, atau tunai di loket khusus pickup.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-1 h-1.5 w-1.5 rounded-full bg-yellow-300"></span>
                            <span>Cek layar antrian dan ambil sesuai nomor agar tetap tertib.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    // HERO SLIDER 3 FOTO (AUTO 5 DETIK + BAR)
    document.addEventListener('DOMContentLoaded', function () {
        const sliderWrapper = document.querySelector('[data-hero-slider]');
        const slides = sliderWrapper ? Array.from(sliderWrapper.querySelectorAll('.hero-slide')) : [];
        const fills = sliderWrapper ? Array.from(sliderWrapper.querySelectorAll('.hero-indicator-fill')) : [];
        const indicators = sliderWrapper ? Array.from(sliderWrapper.querySelectorAll('.hero-indicator-bar')) : [];
        const intervalMs = 5000;
        let current = 0;
        let autoplayId = null;

        const updateSlides = (index) => {
            slides.forEach((slide, i) => {
                slide.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                if (i === index) {
                    slide.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
                    slide.classList.add('opacity-100', 'scale-100');
                } else {
                    slide.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
                    slide.classList.remove('opacity-100', 'scale-100');
                }
            });

            fills.forEach((fill, i) => {
                fill.style.transition = i === index
                    ? `transform ${intervalMs}ms linear`
                    : 'transform 200ms ease';
                fill.style.transform = i === index ? 'scaleX(1)' : 'scaleX(0)';
            });
        };

        const nextSlide = () => {
            current = (current + 1) % slides.length;
            updateSlides(current);
        };

        const startAutoplay = () => {
            if (slides.length <= 1 || autoplayId) return;
            autoplayId = setInterval(nextSlide, intervalMs);
        };

        const stopAutoplay = () => {
            if (!autoplayId) return;
            clearInterval(autoplayId);
            autoplayId = null;
        };

        if (slides.length > 0) {
            updateSlides(current);
            startAutoplay();
        }

        if (sliderWrapper) {
            sliderWrapper.addEventListener('mouseenter', stopAutoplay);
            sliderWrapper.addEventListener('mouseleave', startAutoplay);

            indicators.forEach((indicator, index) => {
                indicator.style.cursor = 'pointer';
                indicator.addEventListener('click', () => {
                    stopAutoplay();
                    current = index;
                    updateSlides(current);
                    startAutoplay();
                });
            });
        }

        // SWIPER UNTUK GALERI
        const swiper = new Swiper('.gallery-swiper', {
            slidesPerView: 1.2,
            spaceBetween: 16,
            centeredSlides: false,
            loop: true,
            autoplay: {
                delay: 3500,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                640: {
                    slidesPerView: 2.2,
                    spaceBetween: 20,
                },
                1024: {
                    slidesPerView: 3.2,
                    spaceBetween: 24,
                },
            },
        });
    });
</script>
@endpush
