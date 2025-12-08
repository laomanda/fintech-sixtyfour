@extends('layouts.landing')

@section('title', 'Kantin donaTea | Modern Healthy Food')

@section('content')

    {{-- HERO SECTION --}}
    <section id="home" class="relative overflow-hidden pt-24 pb-16 lg:pt-28 lg:pb-20 border-b border-slate-100"
        style="
        background-color: #f8fafc;
        background-attachment: fixed;
        background-image:
            radial-gradient(circle at top left, rgba(244, 114, 182, 0.22), transparent 55%),
            radial-gradient(circle at bottom right, rgba(56, 189, 248, 0.22), transparent 55%);
    ">

        @php
            $heroSlides = collect($galleries ?? [])
                ->take(3)
                ->map(function ($item) {
                    return [
                        'image' => $item->gambar,
                        'title' => $item->judul,
                        'caption' => $item->deskripsi_singkat ?? 'Suasana kantin modern yang bersih.',
                    ];
                });

            $fallbackSlides = collect([
                [
                    'image' => asset('assets/Section-Hero.jpeg'),
                    'title' => 'Pengambilan tertib',
                    'caption' => 'Siswa tinggal ambil sesuai nomor tanpa perlu antre.',
                ],
                [
                    'image' =>
                        'https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?auto=format&fit=crop&w=900&q=80',
                    'title' => 'Menu sehat harian',
                    'caption' => 'Chef kantin menyiapkan menu bergizi dan higienis.',
                ],
                [
                    'image' =>
                        'https://images.unsplash.com/photo-1498654896293-37aacf113fd9?auto=format&fit=crop&w=900&q=80',
                    'title' => 'Pembayaran cashless',
                    'caption' => 'QRIS dan saldo siswa siap dipakai di setiap loket.',
                ],
            ]);

            if ($heroSlides->count() < 3) {
                $heroSlides = $heroSlides->concat($fallbackSlides)->take(3);
            }
        @endphp

        <div class="mx-auto max-w-6xl px-4 sm:px-6 relative z-10">
            <div class="grid gap-10 lg:gap-12 lg:grid-cols-2 items-center">

                {{-- Hero Text --}}
                <div data-aos="fade-right" class="space-y-7">
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-1.5 shadow-sm border border-slate-200 text-[11px] font-semibold tracking-[0.18em] text-slate-500 uppercase">
                        <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse"></span>
                        <span>Kantin sehat • SMKN 64 Jakarta</span>
                    </span>

                    <div class="space-y-4">
                        <p class="text-xs font-semibold tracking-[0.3em] text-pink-500 uppercase">
                            Kantin
                            <span class="normal-case text-2xl md:text-3xl text-pink-500"
                                style="font-family: 'Pacifico','Poppins',cursive;">
                                donaTea
                            </span>
                        </p>

                        <h1
                            class="font-semibold text-[2.2rem] sm:text-[2.6rem] lg:text-[3rem] leading-tight text-slate-900">
                            Disajikan segar, khusus untuk sekolah.
                        </h1>

                        <p class="text-sm md:text-base text-slate-600 max-w-xl">
                            Pilih menu favorit dari kelas, bayar cashless, dan ambil saat status pesanan sudah siap.
                            Waktu istirahat jadi tenang, antrean lebih tertata.
                        </p>
                    </div>

                    {{-- Quick Actions --}}
                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('produk.list') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-pink-500 px-6 py-3 text-sm font-semibold text-white shadow-md hover:bg-pink-600 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                            <i class="fa-solid fa-cart-shopping text-sm"></i>
                            <span>Order Sekarang</span>
                        </a>
                        <a href="#langkah"
                            class="inline-flex items-center justify-center gap-2 rounded-full border bg-sky-400 text-white px-6 py-3 text-sm font-semibold hover:bg-sky-500 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                            <i class="fa-solid fa-diagram-project text-sm"></i>
                            <span>Cara Kerja Kami</span>
                        </a>

                    </div>

                    {{-- Mini Stats --}}
                    <div class="grid grid-cols-3 gap-3 pt-4 max-w-md text-sm">
                        {{-- Total Menu --}}
                        <div class="rounded-2xl bg-pink-50 px-4 py-3 shadow-sm border border-pink-100 flex flex-col gap-1">
                            <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-pink-500">
                                Total Menu
                            </span>
                            <span class="text-lg font-semibold text-pink-700">
                                {{ $stats['total_products'] ?? 0 }}+
                            </span>
                            <span class="text-[11px] text-pink-700/70">
                                Varian sehat tiap minggu
                            </span>
                        </div>

                        {{-- Halal --}}
                        <div class="rounded-2xl bg-sky-50 px-4 py-3 shadow-sm border border-sky-100 flex flex-col gap-1">
                            <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-sky-500">
                                Keamanan
                            </span>
                            <span class="text-lg font-semibold text-sky-700">
                                100% Halal
                            </span>
                            <span class="text-[11px] text-sky-700/70">
                                Diawasi kantin sekolah
                            </span>
                        </div>

                        {{-- Cashless --}}
                        <div
                            class="rounded-2xl bg-indigo-50 px-4 py-3 shadow-sm border border-indigo-100 flex flex-col gap-1">
                            <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-indigo-500">
                                Pembayaran
                            </span>
                            <span class="text-lg font-semibold text-indigo-700">
                                Cashless
                            </span>
                            <span class="text-[11px] text-indigo-700/70">
                                QRIS & Cash
                            </span>
                        </div>
                    </div>

                </div>

                {{-- Hero Slideshow (3 Foto) --}}
                <div data-aos="fade-left">
                    <div class="relative" data-hero-slider>
                        <div class="rounded-3xl bg-white border border-slate-100 shadow-xl p-4 sm:p-5">
                            <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-slate-100">
                                @foreach ($heroSlides as $index => $slide)
                                    <div class="hero-slide absolute inset-0 flex flex-col {{ $index === 0 ? 'opacity-100 scale-100' : 'opacity-0 scale-95 pointer-events-none' }}"
                                        data-index="{{ $index }}">
                                        <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] }}"
                                            class="h-full w-full object-cover rounded-2xl">
                                        <div
                                            class="absolute inset-x-4 bottom-4 rounded-2xl bg-white/95 px-4 py-3 shadow-md text-slate-600">
                                            <p
                                                class="text-[10px] font-semibold uppercase tracking-[0.22em] text-pink-500 mb-1">
                                                {{ sprintf('Gallery %02d', $index + 1) }}
                                            </p>
                                            <p class="text-sm font-semibold text-slate-900">
                                                {{ $slide['title'] }}
                                            </p>
                                            <p class="text-[11px] text-slate-500">
                                                {{ $slide['caption'] }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-4 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-2 w-32">
                                    @foreach ($heroSlides as $index => $slide)
                                        <span
                                            class="hero-indicator-bar h-1.5 flex-1 rounded-full bg-slate-200 overflow-hidden">
                                            <span
                                                class="block h-full bg-pink-500 hero-indicator-fill origin-left {{ $index === 0 ? 'scale-x-100' : 'scale-x-0' }}"></span>
                                        </span>
                                    @endforeach
                                </div>
                                <p
                                    class="text-[11px] font-medium text-slate-400 uppercase tracking-[0.3em] hidden sm:block">
                                    Kantin
                                    <span class="normal-case text-lg tracking-normal ml-1"
                                        style="font-family: 'Pacifico','Poppins',cursive;">
                                        donaTea
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- SECTION: TENTANG KAMI --}}
    <section class="relative py-16 md:py-20 overflow-hidden"
        style="
        background-color: #f8fafc;
        background-attachment: fixed;
        background-image:
            radial-gradient(circle at top left, rgba(244, 114, 182, 0.22), transparent 55%),
            radial-gradient(circle at bottom right, rgba(56, 189, 248, 0.22), transparent 55%);
    ">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 grid gap-10 lg:grid-cols-2 items-center">
            <div data-aos="fade-right">
                <p class="text-xs font-semibold tracking-[0.20em] uppercase text-pink-500 mb-2">
                    Tentang
                    <span class="normal-case text-2xl md:text-3xl text-pink-500"
                        style="font-family: 'Pacifico','Poppins',cursive;">
                        donaTea
                    </span>
                </p>
                <h2 class="text-2xl md:text-3xl font-semibold text-slate-900 mb-4">
                    Istirahat lebih tenang, antrean berkurang, gizi tetap terkontrol.
                </h2>
                <p class="text-sm md:text-base text-slate-600 mb-3">
                    Kantin donaTea dirancang untuk mendukung aktivitas belajar di sekolah.
                    Sistem pemesanan online membantu siswa dan guru mengatur waktu istirahat dengan lebih baik,
                    tanpa khawatir kehabisan makanan.
                </p>
                <p class="text-sm md:text-base text-slate-600">
                    Setiap menu diseleksi agar ramah kantong siswa, tetap mengutamakan kebersihan, dan disajikan
                    dengan proses yang terdata rapi melalui website.
                </p>
            </div>

            <div data-aos="fade-left" class="grid grid-cols-2 gap-4">
                {{-- Transaksi per minggu --}}
                <div class="rounded-2xl bg-sky-50 border border-sky-100 px-5 py-4 shadow-md">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-sky-600">
                        Transaksi per minggu
                    </span><br>
                    <span class="mt-2 text-2xl font-bold text-sky-800">
                        {{ number_format($stats['transactions_week'] ?? 0) }}
                    </span>
                    <span class="mt-1 text-[11px] text-sky-700/70">
                        Tanpa antre panjang.
                    </span>
                </div>

                {{-- Menu sehat tersedia --}}
                <div class="rounded-2xl bg-emerald-50 border border-emerald-100 px-5 py-4 shadow-md">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-emerald-600">
                        Menu sehat tersedia
                    </span><br>
                    <span class="mt-2 text-2xl font-bold text-emerald-800">
                        {{ $stats['total_products'] ?? 0 }}+
                    </span>
                    <span class="mt-1 text-[11px] text-emerald-700/70">
                        Minuman dan makanan.
                    </span>
                </div>

                {{-- Waktu ambil rata-rata --}}
                <div class="rounded-2xl bg-indigo-50 border border-indigo-100 px-5 py-4 shadow-md">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-indigo-600">
                        Waktu ambil rata-rata
                    </span><br>
                    <span class="mt-2 text-2xl font-bold text-indigo-800">
                        &lt; 3 mnt
                    </span>
                    <span class="mt-1 text-[11px] text-indigo-700/70">
                        Berbasis nomor pesanan.
                    </span>
                </div>

                {{-- Kepuasan siswa --}}
                <div class="rounded-2xl bg-pink-50 border border-pink-100 px-5 py-4 shadow-md">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-pink-500">
                        Kepuasan siswa
                    </span><br>
                    <span class="mt-2 text-2xl font-bold text-emerald-600">
                        {{ number_format($stats['avg_rating'] ?? 0, 1) }}
                    </span>
                    <span class="mt-1 text-[11px] text-pink-700/70">
                        Rating rata-rata dari {{ $stats['total_reviews'] ?? 0 }} ulasan.
                    </span>
                </div>
            </div>

        </div>
    </section>

    {{-- SECTION: MENGAPA MEMILIH KAMI --}}
    <section class="relative py-16 md:py-20 overflow-hidden"
        style="
        background-color: #f8fafc;
        background-attachment: fixed;
        background-image:
            radial-gradient(circle at top left, rgba(244, 114, 182, 0.22), transparent 55%),
            radial-gradient(circle at bottom right, rgba(56, 189, 248, 0.22), transparent 55%);
    ">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-10" data-aos="fade-up">
                <p class="text-xs font-semibold tracking-[0.20em] uppercase text-pink-500">
                    Mengapa Memilih Kantin <span class="normal-case text-2xl md:text-3xl text-pink-500"
                        style="font-family: 'Pacifico','Poppins',cursive;">
                        DonaTea
                    </span>?
                </p>
                <h2 class="mt-3 text-2xl md:text-3xl font-semibold text-slate-900">
                    Nyaman, terkontrol, dan cocok untuk ritme sekolah modern.
                </h2>
                <p class="mt-3 text-sm md:text-base text-slate-600">
                    Bukan cuma soal makan, tapi kenyamanan dan pengalaman istirahat yang lebih tertata.
                </p>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                <div data-aos="fade-up"
                    class="rounded-2xl bg-white border border-slate-100 p-6 shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-200">
                    <div class="h-11 w-11 rounded-2xl bg-pink-50 flex items-center justify-center text-pink-500 mb-3">
                        <i class="fa-solid fa-shield-heart text-sm"></i>
                    </div>
                    <h3 class="font-semibold text-slate-900 mb-2 text-base">Lebih Higienis</h3>
                    <p class="text-sm text-slate-600">
                        Pemesanan tercatat dalam sistem, meminimalkan kerumunan di depan etalase dan kontak langsung dengan
                        uang tunai.
                    </p>
                </div>

                <div data-aos="fade-up" data-aos-delay="100"
                    class="rounded-2xl bg-white border border-slate-100 p-6 shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-200">
                    <div
                        class="h-11 w-11 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600 mb-3">
                        <i class="fa-solid fa-list-check text-sm"></i>
                    </div>
                    <h3 class="font-semibold text-slate-900 mb-2 text-base">Menu Terencana</h3>
                    <p class="text-sm text-slate-600">
                        Menu bisa disesuaikan per hari atau per tema (sehat, hemat, spesial ujian) sehingga lebih terarah
                        dan mudah dipantau.
                    </p>
                </div>

                <div data-aos="fade-up" data-aos-delay="200"
                    class="rounded-2xl bg-white border border-slate-100 p-6 shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-200">
                    <div class="h-11 w-11 rounded-2xl bg-yellow-50 flex items-center justify-center text-yellow-600 mb-3">
                        <i class="fa-solid fa-chart-line text-sm"></i>
                    </div>
                    <h3 class="font-semibold text-slate-900 mb-2 text-base">Laporan Rapi</h3>
                    <p class="text-sm text-slate-600">
                        Setiap transaksi tercatat sehingga memudahkan kantin, sekolah, dan orang tua untuk memantau
                        pengeluaran.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION: MENU FAVORIT --}}
    <section id="produk" class="relative py-16 md:py-20 overflow-hidden border-y border-slate-100"
        style="
        background-color: #f8fafc;
        background-attachment: fixed;
        background-image:
            radial-gradient(circle at top left, rgba(244, 114, 182, 0.22), transparent 55%),
            radial-gradient(circle at bottom right, rgba(56, 189, 248, 0.22), transparent 55%);
    ">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 relative z-10">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
                <div data-aos="fade-right">
                    <p class="text-xs font-semibold tracking-[0.20em] uppercase text-pink-500">
                        Menu Tersedia
                    </p>
                    <h2 class="mt-2 text-2xl md:text-3xl font-semibold text-slate-900">
                        Berbagai pilihan menu yang siap kamu pesan.
                    </h2>
                    <p class="mt-2 text-sm text-slate-600 max-w-md">
                        Daftar menu yang saat ini tersedia di kantin. Pilih makanan dan minuman sesuai selera,
                        tetap mengenyangkan dan lebih sehat untuk menemani waktu istirahatmu.
                    </p>
                </div>

                <div data-aos="fade-left">
                    <a href="{{ route('produk.list') }}"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 hover:text-pink-500 transition-all duration-200">
                        Lihat semua produk
                        <i class="fa-solid fa-arrow-right-long text-xs"></i>
                    </a>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($favoriteProducts ?? [] as $product)
                    <div data-aos="fade-up"
                        class="group relative bg-white rounded-2xl p-3 shadow-md hover:shadow-xl transition-all duration-200 hover:-translate-y-1 border border-slate-100">
                        <div class="relative h-52 w-full overflow-hidden rounded-xl bg-slate-50">
                            <img src="{{ optional($product->images->first())->path ?? asset('assets/menu-placeholder.jpg') }}"
                                alt="{{ $product->nama }}"
                                class="h-full w-full object-cover transition-all duration-500 group-hover:scale-105">

                            {{-- Badge stok --}}
                            <div class="absolute top-3 left-3">
                                @if ($product->stok <= 5)
                                    <span
                                        class="px-2.5 py-1 rounded-full bg-red-500 text-white text-[10px] font-semibold uppercase shadow-sm">
                                        Tersisa {{ $product->stok }}
                                    </span>
                                @else
                                    <span
                                        class="px-2.5 py-1 rounded-full bg-green-600 text-white text-[10px] font-semibold uppercase shadow-sm">
                                        Tersedia
                                    </span>
                                @endif
                            </div>

                            {{-- Overlay: hanya tombol tambah ke keranjang --}}
                            <div
                                class="absolute inset-x-0 bottom-0 p-3 opacity-0 translate-y-3 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                                <form action="{{ route('customer.cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="w-full rounded-full bg-slate-900 py-2.5 text-xs font-semibold text-white shadow-md
           hover:bg-pink-500 transition-all duration-200
           disabled:bg-slate-200 disabled:text-slate-500 disabled:shadow-none disabled:cursor-not-allowed"
                                        @if ($product->stok < 1) disabled @endif>
                                        <i class="fa-solid fa-cart-plus mr-1"></i>
                                        @if ($product->stok < 1)
                                            Stok Habis
                                        @else
                                            Tambah ke Keranjang
                                        @endif
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Info + tombol detail di bawah --}}
                        <div class="p-2 pt-3">
                            <div class="flex justify-between items-start gap-2 mb-1.5">
                                <div>
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400 mb-0.5">
                                        Menu Sehat
                                    </p>
                                    <h3 class="text-base font-semibold text-slate-900 line-clamp-1 group-hover:text-pink-500 transition-all duration-200"
                                        style="font-family: 'Poppins'; letter-spacing: 0.5px;">
                                        <a href="{{ route('produk.show', $product->id) }}">
                                            {{ $product->nama }}
                                        </a>
                                    </h3>
                                </div>
                                <p class="text-sm font-bold text-pink-500 whitespace-nowrap">
                                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="flex items-center gap-1 text-[11px] text-slate-500">
                                <i class="fa-solid fa-star text-yellow-400 text-xs"></i>
                                @if (($product->reviews_count ?? 0) > 0)
                                    <span class="font-semibold text-slate-700">
                                        {{ number_format($product->reviews_avg_rating ?? 0, 1) }}
                                    </span>
                                    <span>({{ $product->reviews_count }} ulasan)</span>
                                @else
                                    <span class="text-[11px] text-slate-500">Belum ada ulasan</span>
                                @endif
                            </div>

                            {{-- Tombol detail di bawah card --}}
                            <a href="{{ route('produk.show', $product->id) }}"
                                class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-full border border-pink-500 bg-white py-2 text-xs font-semibold text-pink-500 shadow-sm hover:bg-pink-500 hover:text-white transition-all duration-200">
                                <i class="fa-solid fa-eye"></i>
                                <span>Lihat Detail</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div
                            class="rounded-2xl bg-slate-50 px-8 py-10 text-center border border-slate-100 shadow-md flex flex-col items-center gap-4">
                            <span
                                class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-white text-pink-500 text-2xl shadow-md">
                                <i class="fa-solid fa-box-open"></i>
                            </span>
                            <div class="space-y-2">
                                <p class="text-base font-semibold text-slate-900">Belum ada menu favorit yang ditampilkan.
                                </p>
                                <p class="text-sm text-slate-500 max-w-md mx-auto">
                                    Tambahkan produk di dashboard admin agar pengunjung bisa melihat highlight menu terbaik.
                                </p>
                            </div>
                            <a href="#gallery"
                                class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-5 py-2.5 text-sm font-medium text-slate-700 hover:border-pink-500 hover:text-pink-500 transition">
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
                'name' => 'Raihan, Kelas XII RPL',
                'subtitle' => 'Sering pesan bekal sebelum jam pertama.',
                'quote' =>
                    '“Enak banget karena nggak perlu lari ke kantin duluan. Tinggal pesan dari kelas, pas istirahat tinggal ambil sesuai nomor.”',
                'delay' => 0,
            ],
            [
                'name' => 'Bu Nita, Guru Matematika',
                'subtitle' => 'Memantau pola jajan siswa lebih mudah.',
                'quote' =>
                    '“Dengan sistem kantin digital, kami bisa mengarahkan siswa untuk memilih menu yang lebih sehat tanpa mengganggu kenyamanan mereka.”',
                'delay' => 100,
            ],
            [
                'name' => 'Orang Tua Siswa',
                'subtitle' => 'Nyaman karena transaksi tercatat rapi.',
                'quote' =>
                    '“Anak tetap bisa jajan, tapi kami tahu uangnya dipakai untuk apa. Sistem seperti ini membantu kami sebagai orang tua merasa lebih tenang.”',
                'delay' => 200,
            ],
            [
                'name' => 'Juna',
                'subtitle' => 'Makanan nya Gacor-Gacor',
                'quote' => '“Enak kali bah Mie Ayam 😋.”',
                'delay' => 200,
            ],
        ];
    @endphp

    <section id="ulasan" class="relative py-16 md:py-20 overflow-hidden"
        style="
        background-color: #f8fafc;
        background-attachment: fixed;
        background-image:
            radial-gradient(circle at top left, rgba(244, 114, 182, 0.22), transparent 55%),
            radial-gradient(circle at bottom right, rgba(56, 189, 248, 0.22), transparent 55%);
    ">
        {{-- bubble aksen tambahan --}}
        <div class="pointer-events-none absolute -top-10 left-10 h-32 w-32 rounded-full bg-pink-200/40 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-16 right-6 h-40 w-40 rounded-full bg-sky-200/40 blur-3xl"></div>

        <div class="relative mx-auto max-w-6xl px-4 sm:px-6">
            <div class="grid gap-10 md:grid-cols-[minmax(0,1.1fr)_minmax(0,1.2fr)] items-start">
                {{-- KIRI: judul + deskripsi --}}
                <div data-aos="fade-right">
                    <p class="text-xs font-semibold tracking-[0.20em] uppercase text-pink-500">
                        Ulasan Siswa &amp; Guru
                    </p>
                    <h2 class="mt-3 text-2xl md:text-3xl font-semibold text-slate-900">
                        Mereka yang sudah mencoba Kantin DonaTea.
                    </h2>
                    <p class="mt-3 text-sm md:text-base text-slate-600 max-w-xl">
                        Beberapa testimoni terpilih dari siswa, guru, dan orang tua yang sudah merasakan
                        kemudahan kantin digital. Bantu yang lain lebih yakin untuk ikut mencoba.
                    </p>

                    <div
                        class="mt-6 inline-flex items-center gap-3 rounded-full bg-white/95 px-4 py-2 shadow-soft border border-slate-100/70">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-sky-100 text-sky-500">
                            <i class="fa-solid fa-comment-dots text-xs"></i>
                        </span>
                        <div class="leading-tight">
                            <p class="text-xs font-semibold text-slate-800">Testimoni pilihan</p>
                            <p class="text-[11px] text-slate-400">Dipilih dari perasaan pelanggan yang sebenarnya.</p>
                        </div>
                    </div>
                </div>

                {{-- KANAN: panel glass + kolom testimoni auto-scroll --}}
                <div class="relative" data-aos="fade-left">
                    {{-- glass panel full kolom --}}
                    <div
                        class="absolute inset-0 rounded-3xl bg-white/75 backdrop-blur-md shadow-[0_24px_60px_rgba(15,23,42,0.18)]">
                    </div>

                    <div class="relative h-[360px] md:h-[420px] overflow-hidden">

                        <div class="testimonial-scroller pl-9 pr-3 md:pl-11 md:pr-4 space-y-4">
                            {{-- duplikat 2x untuk scroll mulus tak berujung --}}
                            @foreach (range(1, 2) as $loopIndex)
                                @foreach ($testimonialCards as $card)
                                    <article
                                        class="relative rounded-2xl border border-slate-200/70 bg-white/95 px-4 py-4 pr-6 shadow-md flex items-start gap-3">
                                        {{-- avatar --}}
                                        <div class="flex-shrink-0 mt-1">
                                            <div
                                                class="h-10 w-10 rounded-full bg-sky-100 flex items-center justify-center text-sky-500">
                                                <i class="fa-solid fa-user text-sm"></i>
                                            </div>
                                        </div>

                                        <div class="flex-1">
                                            <div class="flex items-start justify-between gap-3">
                                                <div>
                                                    <p class="text-sm font-semibold text-slate-900">
                                                        {{ $card['name'] }}
                                                    </p>
                                                    <p class="text-[11px] text-slate-400">
                                                        {{ $card['subtitle'] }}
                                                    </p>
                                                </div>
                                                <div class="flex items-center gap-0.5 text-[10px] text-yellow-400 mt-1">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <i class="fa-solid fa-star"></i>
                                                    @endfor
                                                </div>
                                            </div>

                                            <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                                                {{ $card['quote'] }}
                                            </p>

                                            <p class="mt-3 text-[11px] text-pink-500 flex items-center gap-1">
                                                <i class="fa-solid fa-circle text-[4px]"></i>
                                                <span>Pengguna Kantin DonaTea</span>
                                            </p>
                                        </div>

                                        <span class="absolute right-4 top-4 text-pink-400/20">
                                            <i class="fa-solid fa-quote-right text-lg"></i>
                                        </span>
                                    </article>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CSS Styles --}}
    <style>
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

        /* Smooth transition untuk text overlay */
        .gallery-overlay {
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
            transform: translateY(0);
        }

        /* Gradient overlay untuk readability */
        .gallery-gradient {
            background: linear-gradient(to top, rgba(0, 0, 0, 0.7) 0%, rgba(0, 0, 0, 0.3) 50%, transparent 100%);
        }
    </style>

    {{-- Gallery Section --}}
    <section id="gallery" class="relative py-16 md:py-20 overflow-hidden"
        style="
    background-color: #f8fafc;
    background-attachment: fixed;
    background-image:
        radial-gradient(circle at top left, rgba(244, 114, 182, 0.22), transparent 55%),
        radial-gradient(circle at bottom right, rgba(56, 189, 248, 0.22), transparent 55%);
    ">
        {{-- Accent bubbles --}}
        <div class="pointer-events-none absolute -top-10 left-8 h-28 w-28 rounded-full bg-pink-200/40 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-16 right-10 h-36 w-36 rounded-full bg-sky-200/40 blur-3xl"></div>

        <div class="relative z-10 mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="mb-8 md:mb-10 text-center" data-aos="fade-up">
                <p class="text-xs font-semibold tracking-[0.20em] uppercase text-pink-500">
                    Suasana Kantin
                </p>
                <h2 class="mt-2 text-2xl md:text-3xl font-semibold text-slate-900">
                    Galeri Kantin <span class="normal-case text-2xl md:text-3xl text-pink-500"
                        style="font-family: 'Pacifico','Poppins',cursive;">
                        DonaTea
                    </span>
                </h2>
                <p class="mt-3 text-sm md:text-base text-slate-600 max-w-xl mx-auto">
                    Beberapa momen ketika kantin berjalan, dari jam istirahat sampai sesi khusus event sekolah.
                </p>
            </div>

            @php
                $galleryItems = collect($galleries ?? [])->take(10);
                $hasGallery = $galleryItems->isNotEmpty();
            @endphp

            @if ($hasGallery)
                <div class="mt-4 md:mt-6" data-aos="fade-up" data-aos-delay="100">
                    <div
                        class="relative overflow-hidden rounded-3xl bg-white/80 border border-slate-100 shadow-[0_20px_50px_rgba(15,23,42,0.08)] px-1 py-4 md:px-2">

                        {{-- Wrapper untuk infinite scroll --}}
                        <div class="overflow-hidden">
                            <div class="gallery-scroller-horizontal">
                                {{-- Duplikat 2x untuk seamless loop --}}
                                @foreach (range(1, 2) as $loopIndex)
                                    @foreach ($galleryItems as $item)
                                        <div class="flex-shrink-0 w-[240px] sm:w-[270px] md:w-[310px] px-2 md:px-3">
                                            <div
                                                class="gallery-item group relative h-[220px] sm:h-[240px] md:h-[260px] overflow-hidden rounded-2xl bg-slate-100 border border-slate-100 shadow-md hover:shadow-xl transition-all duration-300">

                                                {{-- Image --}}
                                                <img src="{{ $item->gambar }}" alt="{{ $item->judul }}"
                                                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">

                                                {{-- Gradient overlay untuk readability --}}
                                                <div class="gallery-gradient absolute inset-0 pointer-events-none"></div>

                                                {{-- Text overlay - lebih compact dan tidak terlalu menutupi --}}
                                                <div class="gallery-overlay absolute inset-x-0 bottom-0 p-3">
                                                    <div
                                                        class="rounded-xl bg-black/50 backdrop-blur-md px-3 py-2.5 border border-white/10">
                                                        <h3 class="text-sm font-semibold text-white line-clamp-1 mb-0.5">
                                                            {{ $item->judul }}
                                                        </h3>
                                                        <p class="text-[11px] text-slate-200/90 line-clamp-1">
                                                            {{ $item->deskripsi_singkat }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endforeach
                            </div>
                        </div>

                        {{-- Pause indicator --}}
                        <div
                            class="absolute bottom-2 left-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-black/60 backdrop-blur-sm text-[10px] font-medium text-white">
                                <i class="fa-solid fa-pause text-[9px]"></i>
                                Hover untuk jeda
                            </span>
                        </div>
                    </div>
                </div>
            @else
                <div class="mt-4 md:mt-6" data-aos="fade-up" data-aos-delay="100">
                    <div
                        class="mx-auto flex max-w-4xl flex-col items-center gap-4 rounded-3xl border border-slate-100 bg-white px-6 py-10 md:px-10 md:py-12 shadow-[0_20px_50px_rgba(15,23,42,0.08)] text-center">
                        <span
                            class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-pink-50 text-pink-500 text-2xl shadow-md">
                            <i class="fa-solid fa-camera"></i>
                        </span>
                        <p class="text-base font-semibold text-slate-900">
                            Belum ada foto galeri yang diunggah.
                        </p>
                        <p class="max-w-2xl text-sm text-slate-500">
                            Tambahkan dokumentasi kegiatan melalui menu galeri di dashboard admin untuk membuat pengunjung
                            lebih percaya.
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- SECTION: LANGKAH PEMESANAN --}}
    <section id="langkah" class="relative py-20 md:py-24 overflow-hidden"
        style="
        background-color: #f8fafc;
        background-attachment: fixed;
        background-image:
            radial-gradient(circle at top left, rgba(244, 114, 182, 0.25), transparent 52%),
            radial-gradient(circle at bottom right, rgba(56, 189, 248, 0.25), transparent 52%);
    ">
        {{-- Decorative Elements --}}
        <div class="absolute top-0 left-0 w-full h-full pointer-events-none overflow-hidden">
            {{-- Floating circles --}}
            <div class="absolute top-20 left-[5%] w-72 h-72 rounded-full bg-pink-200/30 opacity-60 blur-3xl"></div>
            <div class="absolute bottom-20 right-[10%] w-80 h-80 rounded-full bg-sky-200/30 opacity-60 blur-3xl"></div>
            <div
                class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 rounded-full bg-violet-200/20 opacity-40 blur-3xl">
            </div>

            {{-- Decorative lines --}}
            <svg class="absolute top-0 right-0 w-1/3 h-full opacity-5" viewBox="0 0 200 400">
                <path d="M0,0 Q100,100 0,200 T0,400" stroke="currentColor" stroke-width="2" fill="none"
                    class="text-slate-400" />
                <path d="M50,0 Q150,100 50,200 T50,400" stroke="currentColor" stroke-width="2" fill="none"
                    class="text-slate-400" />
            </svg>
        </div>

        <div class="mx-auto max-w-6xl px-4 sm:px-6 relative z-10">
            {{-- Header Section --}}
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 mb-16">
                <div data-aos="fade-right" class="max-w-xl">
                    <div class="inline-flex items-center gap-2 mb-4">
                        <div class="h-px w-8 bg-pink-500"></div>
                        <p class="text-xs font-semibold tracking-[0.25em] uppercase text-pink-500">
                            Cara Pesan
                        </p>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4 leading-tight">
                        3 Langkah Sederhana<br />
                        <span class="text-pink-500">Sampai Makanan Siap</span>
                    </h2>
                    <p class="text-base text-slate-600 leading-relaxed">
                        Alur dibuat singkat supaya siswa tetap fokus belajar dan tidak kehilangan waktu istirahat hanya
                        untuk antre.
                    </p>
                </div>
                <div data-aos="fade-left">
                    <a href="{{ route('produk.list') }}"
                        class="group inline-flex items-center gap-3 rounded-full bg-slate-900 px-8 py-4 text-sm font-semibold text-white shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
                        Mulai Pesan Sekarang
                        <i
                            class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform duration-300"></i>
                    </a>
                </div>
            </div>

            {{-- Steps Container --}}
            <div class="relative">
                {{-- Connection Line --}}
                <div class="hidden md:block absolute top-24 left-0 right-0 h-0.5 bg-slate-200" data-aos="fade"
                    data-aos-delay="300">
                    <div class="absolute inset-0 bg-pink-500 origin-left"
                        style="animation: lineProgress 2s ease-out forwards;"></div>
                </div>

                <div class="grid gap-8 md:grid-cols-3 relative">
                    {{-- Step 1 --}}
                    <div data-aos="fade-up" data-aos-delay="100" class="group relative">
                        {{-- Card --}}
                        <div
                            class="relative rounded-3xl border-2 border-slate-100 bg-white p-8 hover:border-pink-200 transition-all duration-300 hover:shadow-2xl h-full">
                            {{-- Number Badge --}}
                            <div class="absolute -top-6 left-8 flex items-center gap-3">
                                <div
                                    class="flex items-center justify-center w-12 h-12 rounded-full bg-pink-500 text-white font-bold text-lg shadow-lg group-hover:scale-110 transition-transform duration-300">
                                    01
                                </div>
                                <span
                                    class="inline-flex items-center gap-2 rounded-full bg-white border-2 border-pink-100 px-4 py-1.5 text-[10px] font-bold tracking-[0.2em] uppercase text-pink-600 shadow-md">
                                    Langkah Pertama
                                </span>
                            </div>

                            {{-- Icon --}}
                            <div class="flex justify-end mb-6 mt-4">
                                <div
                                    class="h-16 w-16 rounded-2xl bg-pink-50 text-pink-500 flex items-center justify-center group-hover:rotate-6 transition-transform duration-300">
                                    <i class="fa-solid fa-user text-2xl"></i>
                                </div>
                            </div>

                            {{-- Content --}}
                            <h3 class="text-xl font-bold text-slate-900 mb-3 leading-tight">
                                Buka Halaman<br />Kantin Digital
                            </h3>
                            <p class="text-sm text-slate-600 leading-relaxed mb-6">
                                Akses halaman kantin melalui browser HP atau laptop sebelum jam istirahat dimulai.
                            </p>

                            {{-- Details --}}
                            <div class="space-y-3">
                                <div class="flex items-start gap-3 group/item">
                                    <div
                                        class="flex-shrink-0 w-5 h-5 rounded-full bg-pink-100 flex items-center justify-center mt-0.5">
                                        <i class="fa-solid fa-check text-pink-500 text-[10px]"></i>
                                    </div>
                                    <span class="text-xs text-slate-600 leading-relaxed">Login dengan akun sekolah atau
                                        gunakan akun orang tua</span>
                                </div>
                                <div class="flex items-start gap-3 group/item">
                                    <div
                                        class="flex-shrink-0 w-5 h-5 rounded-full bg-pink-100 flex items-center justify-center mt-0.5">
                                        <i class="fa-solid fa-check text-pink-500 text-[10px]"></i>
                                    </div>
                                    <span class="text-xs text-slate-600 leading-relaxed">Aktifkan notifikasi WhatsApp untuk
                                        pengingat slot pemesanan</span>
                                </div>
                            </div>

                            {{-- Decorative corner --}}
                            <div class="absolute bottom-0 right-0 w-24 h-24 opacity-5">
                                <svg viewBox="0 0 100 100" fill="currentColor" class="text-pink-500">
                                    <circle cx="80" cy="80" r="40" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Step 2 --}}
                    <div data-aos="fade-up" data-aos-delay="200" class="group relative">
                        {{-- Card --}}
                        <div
                            class="relative rounded-3xl border-2 border-slate-100 bg-white p-8 hover:border-emerald-200 transition-all duration-300 hover:shadow-2xl h-full">
                            {{-- Number Badge --}}
                            <div class="absolute -top-6 left-8 flex items-center gap-3">
                                <div
                                    class="flex items-center justify-center w-12 h-12 rounded-full bg-emerald-500 text-white font-bold text-lg shadow-lg group-hover:scale-110 transition-transform duration-300">
                                    02
                                </div>
                                <span
                                    class="inline-flex items-center gap-2 rounded-full bg-white border-2 border-emerald-100 px-4 py-1.5 text-[10px] font-bold tracking-[0.2em] uppercase text-emerald-600 shadow-md">
                                    Langkah Kedua
                                </span>
                            </div>

                            {{-- Icon --}}
                            <div class="flex justify-end mb-6 mt-4">
                                <div
                                    class="h-16 w-16 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:rotate-6 transition-transform duration-300">
                                    <i class="fa-solid fa-utensils text-2xl"></i>
                                </div>
                            </div>

                            {{-- Content --}}
                            <h3 class="text-xl font-bold text-slate-900 mb-3 leading-tight">
                                Pilih Menu &<br />Atur Pesanan
                            </h3>
                            <p class="text-sm text-slate-600 leading-relaxed mb-6">
                                Jelajahi menu, pilih produk sesuai selera, atur jumlah, lalu masukkan ke keranjang sebelum
                                jam istirahat.
                            </p>

                            {{-- Details --}}
                            <div class="space-y-3">
                                <div class="flex items-start gap-3 group/item">
                                    <div
                                        class="flex-shrink-0 w-5 h-5 rounded-full bg-emerald-100 flex items-center justify-center mt-0.5">
                                        <i class="fa-solid fa-check text-emerald-600 text-[10px]"></i>
                                    </div>
                                    <span class="text-xs text-slate-600 leading-relaxed">Saring menu sesuai kategori
                                        favorit atau kebutuhan gizi</span>
                                </div>
                                <div class="flex items-start gap-3 group/item">
                                    <div
                                        class="flex-shrink-0 w-5 h-5 rounded-full bg-emerald-100 flex items-center justify-center mt-0.5">
                                        <i class="fa-solid fa-check text-emerald-600 text-[10px]"></i>
                                    </div>
                                    <span class="text-xs text-slate-600 leading-relaxed">Tambahkan catatan alergi atau
                                        level pedas supaya koki siap</span>
                                </div>
                            </div>

                            {{-- Decorative corner --}}
                            <div class="absolute bottom-0 right-0 w-24 h-24 opacity-5">
                                <svg viewBox="0 0 100 100" fill="currentColor" class="text-emerald-500">
                                    <circle cx="80" cy="80" r="40" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Step 3 --}}
                    <div data-aos="fade-up" data-aos-delay="300" class="group relative">
                        {{-- Card --}}
                        <div
                            class="relative rounded-3xl border-2 border-slate-100 bg-white p-8 hover:border-amber-200 transition-all duration-300 hover:shadow-2xl h-full">
                            {{-- Number Badge --}}
                            <div class="absolute -top-6 left-8 flex items-center gap-3">
                                <div
                                    class="flex items-center justify-center w-12 h-12 rounded-full bg-amber-500 text-white font-bold text-lg shadow-lg group-hover:scale-110 transition-transform duration-300">
                                    03
                                </div>
                                <span
                                    class="inline-flex items-center gap-2 rounded-full bg-white border-2 border-amber-100 px-4 py-1.5 text-[10px] font-bold tracking-[0.2em] uppercase text-amber-600 shadow-md">
                                    Langkah Ketiga
                                </span>
                            </div>

                            {{-- Icon --}}
                            <div class="flex justify-end mb-6 mt-4">
                                <div
                                    class="h-16 w-16 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center group-hover:rotate-6 transition-transform duration-300">
                                    <i class="fa-solid fa-bag-shopping text-2xl"></i>
                                </div>
                            </div>

                            {{-- Content --}}
                            <h3 class="text-xl font-bold text-slate-900 mb-3 leading-tight">
                                Bayar & Ambil<br />Sesuai Nomor
                            </h3>
                            <p class="text-sm text-slate-600 leading-relaxed mb-6">
                                Selesaikan pembayaran (tunai atau cashless), lalu ambil pesanan di loket sesuai nomor
                                antrian ketika status sudah "siap".
                            </p>

                            {{-- Details --}}
                            <div class="space-y-3">
                                <div class="flex items-start gap-3 group/item">
                                    <div
                                        class="flex-shrink-0 w-5 h-5 rounded-full bg-amber-100 flex items-center justify-center mt-0.5">
                                        <i class="fa-solid fa-check text-amber-500 text-[10px]"></i>
                                    </div>
                                    <span class="text-xs text-slate-600 leading-relaxed">Gunakan QRIS, saldo siswa, atau
                                        tunai di loket khusus pickup</span>
                                </div>
                                <div class="flex items-start gap-3 group/item">
                                    <div
                                        class="flex-shrink-0 w-5 h-5 rounded-full bg-amber-100 flex items-center justify-center mt-0.5">
                                        <i class="fa-solid fa-check text-amber-500 text-[10px]"></i>
                                    </div>
                                    <span class="text-xs text-slate-600 leading-relaxed">Cek layar antrian dan ambil sesuai
                                        nomor agar tetap tertib</span>
                                </div>
                            </div>

                            {{-- Decorative corner --}}
                            <div class="absolute bottom-0 right-0 w-24 h-24 opacity-5">
                                <svg viewBox="0 0 100 100" fill="currentColor" class="text-amber-500">
                                    <circle cx="80" cy="80" r="40" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bottom CTA --}}
            <div data-aos="fade-up" data-aos-delay="400" class="mt-16 text-center">
                <div
                    class="inline-flex flex-col sm:flex-row items-center gap-4 p-6 rounded-2xl bg-slate-50 border-2 border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-pink-100 flex items-center justify-center">
                            <i class="fa-solid fa-clock text-pink-500 text-lg"></i>
                        </div>
                        <div class="text-left">
                            <p class="text-sm font-semibold text-slate-900">Proses cepat & efisien</p>
                            <p class="text-xs text-slate-600">Hemat waktu hingga 70% dibanding antre manual</p>
                        </div>
                    </div>
                    <div class="hidden sm:block w-px h-12 bg-slate-200"></div>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-emerald-100 flex items-center justify-center">
                            <i class="fa-solid fa-shield-halved text-emerald-600 text-lg"></i>
                        </div>
                        <div class="text-left">
                            <p class="text-sm font-semibold text-slate-900">Aman & terpercaya</p>
                            <p class="text-xs text-slate-600">Data pesanan tersimpan dengan enkripsi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        // HERO SLIDER 3 FOTO (AUTO 5 DETIK + BAR)
        document.addEventListener('DOMContentLoaded', function() {
            const sliderWrapper = document.querySelector('[data-hero-slider]');
            const slides = sliderWrapper ? Array.from(sliderWrapper.querySelectorAll('.hero-slide')) : [];
            const fills = sliderWrapper ? Array.from(sliderWrapper.querySelectorAll('.hero-indicator-fill')) : [];
            const indicators = sliderWrapper ? Array.from(sliderWrapper.querySelectorAll('.hero-indicator-bar')) :
            [];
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
                    fill.style.transition = i === index ?
                        `transform ${intervalMs}ms linear` :
                        'transform 200ms ease';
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
