@extends('layouts.app')

@section('title', 'Manajemen Produk | Kantin donaTea')
@section('page-title', 'Manajemen Produk')
@section('page-subtitle', 'Tambah, ubah dan arsipkan menu favorit')

@section('content')
    <div class="space-y-6">

        {{-- TOP: HEADER + AKSI CEPAT --}}
        <div
            class="flex flex-col gap-4 rounded-3xl border border-slate-100 bg-white/95 p-5 shadow-soft md:flex-row md:items-center md:justify-between">
            <div class="space-y-1">
                <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">
                    Daftar Produk
                </p>
                <p class="text-sm text-slate-600">
                    Total <span class="font-semibold text-slate-800">{{ $totalProduk }}</span> produk tercatat di sistem.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.produk.create') }}"
                    class="inline-flex items-center gap-2 rounded-full bg-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-soft hover:bg-sky-600 transition-all">
                    <i class="fa-solid fa-plus"></i>
                    <span>Produk baru</span>
                </a>
            </div>
        </div>

        {{-- STATISTIK KECIL --}}
        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            {{-- Produk aktif --}}
            <article class="rounded-2xl bg-sky-50 border border-sky-100 p-4 shadow-soft flex flex-col gap-2">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-sky-600">
                            Produk Aktif
                        </p>
                        <p class="mt-1 text-2xl font-display font-semibold text-slate-900">
                            {{ $totalAktif }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-sky-500 shadow-sm">
                        <i class="fa-solid fa-utensils text-lg"></i>
                    </div>
                </div>
                <p class="text-xs text-slate-600">
                    Produk yang tampil di katalog pelanggan.
                </p>
            </article>

            {{-- Produk nonaktif --}}
            <article class="rounded-2xl bg-slate-50 border border-slate-100 p-4 shadow-soft flex flex-col gap-2">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-slate-500">
                            Produk Nonaktif
                        </p>
                        <p class="mt-1 text-2xl font-display font-semibold text-slate-900">
                            {{ $totalNonaktif }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-slate-500 shadow-sm">
                        <i class="fa-solid fa-eye-slash text-lg"></i>
                    </div>
                </div>
                <p class="text-xs text-slate-600">
                    Produk yang disembunyikan sementara dari katalog.
                </p>
            </article>

            {{-- Total stok --}}
            <article class="rounded-2xl bg-emerald-50 border border-emerald-100 p-4 shadow-soft flex flex-col gap-2">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-emerald-600">
                            Total Stok
                        </p>
                        <p class="mt-1 text-2xl font-display font-semibold text-slate-900">
                            {{ number_format($totalStok) }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-emerald-500 shadow-sm">
                        <i class="fa-solid fa-boxes-stacked text-lg"></i>
                    </div>
                </div>
                <p class="text-xs text-slate-600">
                    Akumulasi stok seluruh produk.
                </p>
            </article>

            {{-- Info stok tipis + rata2 harga --}}
            <article class="rounded-2xl bg-pink-50 border border-pink-100 p-4 shadow-soft flex flex-col gap-3">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-pink-600">
                            Stok Tipis
                        </p>
                        <p class="mt-1 text-2xl font-display font-semibold text-slate-900">
                            {{ $stokTipis }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-pink-500 shadow-sm">
                        <i class="fa-solid fa-triangle-exclamation text-lg"></i>
                    </div>
                </div>
                <p class="text-xs text-slate-600">
                    Produk dengan stok &le; 5 unit.
                </p>
                <p class="text-[11px] text-slate-500">
                    Rata-rata harga menu:
                    <span class="font-semibold text-slate-800">
                        Rp{{ number_format($avgHarga, 0, ',', '.') }}
                    </span>
                </p>
            </article>
        </section>

        {{-- LIST PRODUK (CARD VIEW) --}}
        <section class="rounded-3xl border border-slate-100 bg-white/95 p-5 shadow-soft">
            @if ($produk->isEmpty())
                <div class="flex flex-col items-center justify-center gap-3 py-10 text-center">
                    <span
                        class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-slate-50 text-slate-400 text-2xl shadow-soft">
                        <i class="fa-solid fa-box-open"></i>
                    </span>
                    <p class="text-sm font-semibold text-slate-800">
                        Belum ada produk yang terdaftar.
                    </p>
                    <p class="text-xs text-slate-500 max-w-md">
                        Tambahkan produk baru untuk mulai mengisi katalog menu kantin.
                    </p>
                    <a href="{{ route('admin.produk.create') }}"
                        class="mt-2 inline-flex items-center gap-2 rounded-full bg-sky-500 px-4 py-2 text-xs font-semibold text-white shadow-soft hover:bg-sky-600 transition-all">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah produk pertama</span>
                    </a>
                </div>
            @else
                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($produk as $item)
                        @php
                            $rawPath = optional($item->images->first())->path;

                            // Kalau di DB disimpan "storage/products/xxx.jpg"
                            $image = $rawPath ? asset($rawPath) : asset('assets/menu-placeholder.jpg');

                            if ($item->stok === 0) {
                                $stokBg = 'bg-red-50';
                                $stokText = 'text-red-600';
                                $stokLabel = 'Habis';
                            } elseif ($item->stok <= 5) {
                                $stokBg = 'bg-amber-50';
                                $stokText = 'text-amber-600';
                                $stokLabel = 'Menipis';
                            } else {
                                $stokBg = 'bg-emerald-50';
                                $stokText = 'text-emerald-600';
                                $stokLabel = 'Aman';
                            }

                            $rating = $item->reviews_avg_rating ?? 0;
                            $reviewsCount = $item->reviews_count ?? 0;
                        @endphp


                        <article
                            class="flex h-full flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm hover:shadow-md transition-shadow">
                            {{-- Gambar --}}
                            <div class="relative h-40 w-full overflow-hidden bg-slate-100">
                                <img src="{{ $image }}" alt="{{ $item->nama }}"
                                    class="h-full w-full object-cover transition-transform duration-500 hover:scale-105">

                                <div class="absolute left-3 top-3 flex gap-2">
                                    <span
                                        class="inline-flex items-center rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-semibold text-slate-700 shadow-sm">
                                        Rp{{ number_format($item->harga, 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="absolute right-3 top-3 flex flex-col items-end gap-2">
                                    <span
                                        class="inline-flex items-center rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $item->status_aktif ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-500' }}">
                                        <i class="fa-solid fa-circle text-[6px] mr-1"></i>
                                        {{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>

                                <div class="absolute inset-x-3 bottom-3 flex items-center justify-between text-[11px]">
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 font-medium {{ $stokBg }} {{ $stokText }}">
                                        <i class="fa-solid fa-box text-[10px]"></i>
                                        <span>{{ $stokLabel }} • {{ $item->stok }} pcs</span>
                                    </span>

                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-medium text-slate-600 shadow-sm">
                                        <i class="fa-solid fa-star text-amber-400"></i>
                                        @if ($reviewsCount > 0)
                                            <span>{{ number_format($rating, 1) }} ({{ $reviewsCount }})</span>
                                        @else
                                            <span>Belum ada ulasan</span>
                                        @endif
                                    </span>
                                </div>
                            </div>

                            {{-- Info --}}
                            <div class="flex flex-1 flex-col gap-2 p-4">
                                <div class="space-y-1">
                                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-400">
                                        Menu Kantin
                                    </p>
                                    <h2 class="text-sm font-semibold text-slate-900">
                                        {{ $item->nama }}
                                    </h2>
                                    @if ($item->deskripsi_singkat)
                                        <p class="text-xs text-slate-500 truncate">
                                            {{ $item->deskripsi_singkat }}
                                        </p>
                                    @endif
                                </div>

                                <div class="mt-auto flex items-center justify-between pt-2">
                                    <p class="text-xs text-slate-500">
                                        ID: <span class="font-mono text-[11px] text-slate-700">{{ $item->id }}</span>
                                    </p>
                                    <div class="flex gap-2">
                                        <a href="{{ route('admin.produk.edit', $item) }}"
                                            class="inline-flex items-center gap-1 rounded-full border border-slate-200 px-3 py-1.5 text-[11px] font-semibold text-slate-700 hover:border-sky-400 hover:text-sky-500 transition-all">
                                            <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                                            <span>Edit</span>
                                        </a>
                                        <form action="{{ route('admin.produk.destroy', $item) }}" method="POST"
                                            data-confirm="Hapus produk ini?"
                                            data-confirm-title="Hapus Produk"
                                            data-confirm-text="Ya, Hapus"
                                            data-cancel-text="Batal"
                                            data-confirm-type="danger">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center gap-1 rounded-full border border-red-200 px-3 py-1.5 text-[11px] font-semibold text-red-500 hover:bg-red-50 transition-all">
                                                <i class="fa-solid fa-trash text-[10px]"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-6">
                    {{ $produk->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
