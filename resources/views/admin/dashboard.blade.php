@extends('layouts.app')

@section('title', 'Dashboard Admin | Kantin donaTea')
@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Monitor operasi kantin harian')

@section('content')
    @php
        $avgStokPerProduk = $totalProduk > 0 ? floor($totalStok / $totalProduk) : 0;
        $totalOmzet6Bulan = array_sum($chartValues ?? []);
    @endphp

    <div class="space-y-8">

        {{-- TOP STAT CARDS --}}
        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            {{-- Total Produk --}}
            <article
                class="relative overflow-hidden rounded-2xl bg-sky-50 border border-sky-100 p-4 shadow-soft flex flex-col gap-3">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-sky-500/80">
                            Total Produk
                        </p>
                        <p class="mt-2 text-3xl font-display font-semibold text-slate-900">
                            {{ $totalProduk }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-sky-500 shadow-sm">
                        <i class="fa-solid fa-utensils text-lg"></i>
                    </div>
                </div>
                <p class="text-xs text-slate-600">
                    Varian aktif di katalog.
                </p>
                <p class="mt-1 text-[11px] text-slate-500">
                    Rata-rata stok / menu:
                    <span class="font-semibold text-slate-800">{{ $avgStokPerProduk }} unit</span>
                </p>
            </article>

            {{-- Total Stok --}}
            <article
                class="relative overflow-hidden rounded-2xl bg-emerald-50 border border-emerald-100 p-4 shadow-soft flex flex-col gap-3">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-emerald-600/80">
                            Total Stok
                        </p>
                        <p class="mt-2 text-3xl font-display font-semibold text-slate-900">
                            {{ number_format($totalStok) }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-emerald-500 shadow-sm">
                        <i class="fa-solid fa-boxes-stacked text-lg"></i>
                    </div>
                </div>
                <p class="text-xs text-slate-600">
                    Unit bahan & produk yang siap dijual.
                </p>
            </article>

            {{-- Total Transaksi --}}
            <article
                class="relative overflow-hidden rounded-2xl bg-indigo-50 border border-indigo-100 p-4 shadow-soft flex flex-col gap-3">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-indigo-600/80">
                            Transaksi
                        </p>
                        <p class="mt-2 text-3xl font-display font-semibold text-slate-900">
                            {{ $totalTransaksi }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-indigo-500 shadow-sm">
                        <i class="fa-solid fa-receipt text-lg"></i>
                    </div>
                </div>
                <p class="text-xs text-slate-600">
                    Akumulasi transaksi sejak sistem digunakan.
                </p>
            </article>

            {{-- RATING PELANGGAN --}}
            <article
                class="relative overflow-hidden rounded-2xl bg-pink-50 border border-pink-100 p-4 shadow-soft flex flex-col gap-3">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-pink-500/80">
                            Rating Pelanggan
                        </p>
                        <div class="mt-2 flex items-baseline gap-2">
                            <p class="text-3xl font-display font-semibold text-slate-900">
                                {{ number_format($avgRating ?? 0, 1) }}
                            </p>
                            <span class="text-sm text-slate-500">/ 5.0</span>
                        </div>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-pink-500 shadow-sm">
                        <i class="fa-solid fa-star text-lg"></i>
                    </div>
                </div>

                <p class="text-xs text-slate-600">
                    Berdasarkan <span class="font-semibold">{{ $totalUlasan }}</span> ulasan yang masuk.
                </p>
            </article>
        </section>

        {{-- QUICK ACTIONS --}}
        <section class="rounded-3xl border border-slate-100 bg-white p-6 shadow-soft">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                {{-- Title --}}
                <h2 class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-500">
                    Aksi Cepat
                </h2>

                {{-- Buttons --}}
                <div class="flex flex-wrap gap-2.5">
                    {{-- Produk baru (primary) --}}
                    <a href="{{ route('admin.produk.create') }}"
                        class="inline-flex items-center gap-2 rounded-full bg-sky-500 px-4 py-2.5 text-xs font-semibold text-white shadow-soft hover:bg-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-300 focus:ring-offset-1">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-sky-400/80">
                            <i class="fa-solid fa-plus text-[11px]"></i>
                        </span>
                        <span>Produk baru</span>
                    </a>

                    {{-- Update stok --}}
                    <a href="{{ route('admin.stok.create') }}"
                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs font-semibold text-slate-700 hover:border-sky-400 hover:text-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200 focus:ring-offset-1">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-slate-100">
                            <i class="fa-solid fa-boxes-packing text-[11px]"></i>
                        </span>
                        <span>Update stok</span>
                    </a>

                    {{-- Tambah galeri --}}
                    <a href="{{ route('admin.galeri.create') }}"
                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs font-semibold text-slate-700 hover:border-pink-400 hover:text-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-200 focus:ring-offset-1">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-slate-100">
                            <i class="fa-solid fa-image text-[11px]"></i>
                        </span>
                        <span>Tambah galeri</span>
                    </a>

                    {{-- Laporan --}}
                    <a href="{{ route('admin.laporan.index') }}"
                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs font-semibold text-slate-700 hover:border-indigo-400 hover:text-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:ring-offset-1">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-slate-100">
                            <i class="fa-solid fa-file-lines text-[11px]"></i>
                        </span>
                        <span>Laporan</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- MAIN STATS + SIDEBAR STATS --}}
        <section class="grid gap-6 lg:grid-cols-3">
            {{-- OMZET CHART --}}
            <article class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft lg:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">
                            Omzet 6 bulan terakhir
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            Total: <span class="font-semibold text-slate-800">
                                Rp{{ number_format($totalOmzet6Bulan, 0, ',', '.') }}
                            </span>
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2 text-[11px] text-slate-500">
                        <span class="inline-flex items-center gap-1 rounded-full bg-sky-50 px-3 py-1">
                            <span class="h-2 w-2 rounded-full bg-sky-400"></span>
                            Omzet bulanan
                        </span>
                        <span class="text-xs text-slate-400">
                            Grafik otomatis terupdate setiap transaksi.
                        </span>
                    </div>
                </div>

                <div class="mt-6">
                    <canvas id="omzetChart" class="h-64 w-full"></canvas>
                </div>
            </article>

            {{-- TODAY + LOW STOCK --}}
            <div class="space-y-6">
                {{-- Hari ini --}}
                <article class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft">
                    <div class="flex items-center justify-between">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">
                            Hari ini
                        </p>
                        <span
                            class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-3 py-1 text-[10px] font-medium text-emerald-600">
                            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Live
                        </span>
                    </div>

                    <div class="mt-4 space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-500">Transaksi</p>
                                <p class="text-2xl font-display font-semibold text-slate-900">
                                    {{ $transaksiHariIni }}
                                </p>
                            </div>
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900 text-white shadow-md">
                                <i class="fa-solid fa-receipt text-sm"></i>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-500">Omzet</p>
                                <p class="text-2xl font-display font-semibold text-sky-500">
                                    Rp{{ number_format($omzetHariIni, 0, ',', '.') }}
                                </p>
                            </div>
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-100 text-sky-500 shadow-md">
                                <i class="fa-solid fa-chart-line text-sm"></i>
                            </div>
                        </div>
                    </div>
                </article>

                {{-- Stok tipis --}}
                <article class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">
                            Stok tipis
                        </p>
                        <span class="text-[11px] text-slate-400">
                            ≤ 5 unit
                        </span>
                    </div>

                    <div class="space-y-2 max-h-56 overflow-y-auto">
                        @forelse($produkStokRendah as $produk)
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="flex h-7 w-7 items-center justify-center rounded-full bg-amber-100 text-amber-500 text-xs">
                                        <i class="fa-solid fa-box"></i>
                                    </span>
                                    <p class="text-xs font-medium text-slate-700 line-clamp-1">
                                        {{ $produk->nama }}
                                    </p>
                                </div>
                                <span class="text-xs font-semibold text-red-500">
                                    {{ $produk->stok }}
                                </span>
                            </div>
                        @empty
                            <p class="text-sm text-slate-400">Semua stok aman.</p>
                        @endforelse
                    </div>
                </article>
            </div>
        </section>

        {{-- BOTTOM SECTION: TRANSAKSI TERBARU & CATATAN --}}
        <section class="grid gap-6 lg:grid-cols-2">
            {{-- Transaksi terbaru --}}
            <article class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">
                            Transaksi terbaru
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            10 transaksi terakhir yang tercatat di sistem.
                        </p>
                    </div>
                    <a href="{{ route('admin.laporan.index') }}"
                        class="text-xs font-medium text-sky-500 hover:text-sky-600">
                        Lihat laporan
                    </a>
                </div>

                <div class="space-y-3 max-h-80 overflow-y-auto">
                    @forelse($transaksiTerbaru as $trx)
                        <div
                            class="flex items-center justify-between rounded-2xl border border-slate-100 bg-slate-50/70 px-4 py-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-900 text-white text-xs font-semibold">
                                    {{ strtoupper(substr($trx->kasir->nama ?? 'O', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-800">
                                        #{{ $trx->kode ?? $trx->id }}
                                    </p>
                                    <p class="text-[11px] text-slate-500 truncate">
                                        {{ $trx->kasir->nama ?? 'Online' }} •
                                        {{ $trx->created_at->format('d M Y, H:i') }}
                                    </p>
                                </div>
                            </div>
                            <p class="ml-3 text-sm font-semibold text-sky-500 whitespace-nowrap">
                                Rp{{ number_format($trx->total, 0, ',', '.') }}
                            </p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">
                            Belum ada transaksi.
                        </p>
                    @endforelse
                </div>
            </article>

            {{-- PRODUK TERLARIS --}}
            <article class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft">
                <div class="mb-4 flex items-center justify-between gap-2">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">
                        Produk Terlaris
                    </p>
                    <span
                        class="inline-flex items-center gap-1 rounded-full bg-slate-50 px-3 py-1 text-[10px] font-medium text-slate-500">
                        <i class="fa-solid fa-fire text-xs text-amber-500"></i>
                        <span>Top 5 menu</span>
                    </span>
                </div>

                @forelse($topProducts ?? [] as $product)
                    <div
                        class="flex items-center justify-between gap-3 py-2.5 border-b border-dashed border-slate-100 last:border-0">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-800 truncate">
                                {{ $product->nama }}
                            </p>
                            <p class="text-[11px] text-slate-500">
                                {{ $product->total_terjual }}x terjual
                            </p>
                        </div>
                        <p class="text-sm font-semibold text-sky-500 whitespace-nowrap">
                            Rp{{ number_format($product->harga, 0, ',', '.') }}
                        </p>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center gap-2 py-6 text-center">
                        <span
                            class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-slate-50 text-slate-400">
                            <i class="fa-solid fa-bowl-food"></i>
                        </span>
                        <p class="text-sm text-slate-500">
                            Belum ada data produk terlaris.
                        </p>
                    </div>
                @endforelse
            </article>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('omzetChart');
            if (!ctx) return;

            const chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        label: 'Omzet',
                        data: @json($chartValues),
                        borderColor: '#0ea5e9', // sky-500
                        backgroundColor: 'rgba(56, 189, 248, 0.15)', // sky-400/15
                        tension: 0.4,
                        fill: true,
                        borderWidth: 2.5,
                        pointRadius: 3.5,
                        pointBackgroundColor: '#0ea5e9',
                        pointHoverRadius: 5,
                        pointHitRadius: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15,23,42,0.9)',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: (ctx) => {
                                    const value = ctx.parsed.y || 0;
                                    return ' Rp' + new Intl.NumberFormat('id-ID').format(value);
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                color: '#94a3b8',
                                maxRotation: 0
                            },
                            grid: {
                                display: false
                            }
                        },
                        y: {
                            ticks: {
                                color: '#94a3b8',
                                callback: (v) => 'Rp' + new Intl.NumberFormat('id-ID').format(v)
                            },
                            grid: {
                                color: 'rgba(148,163,184,0.15)',
                                drawBorder: false
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
