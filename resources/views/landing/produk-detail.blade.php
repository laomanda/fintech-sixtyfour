@extends('layouts.landing')

@section('title', $product->nama . ' | Kantin donaTea')

@section('content')

<div x-data="{
        qty: {{ ($availableStock ?? $product->stok) > 0 ? 1 : 0 }},
        stok: Number({{ $availableStock ?? $product->stok }}),
        harga: Number({{ $product->harga }}),
        __pollInterval: null,
        lastUpdated: null,
        refresh() {
            // Use same-origin credentials so session-based calculations (if needed) are correct.
            fetch('{{ route('produk.availability', $product->id) }}', { credentials: 'same-origin', cache: 'no-store' })
                .then(r => {
                    if (!r.ok) throw new Error('Network response not OK');
                    return r.json();
                })
                .then(d => {
                    // Normalize value types to Number to avoid string-binary issues in comparisons
                    const newAvailable = Number(d.available ?? d.stok ?? 0);
                    if (!Number.isFinite(newAvailable)) return;
                    // Simple debug log to verify backend response when troubleshooting
                    console.debug('[ProdukAvailability]', 'id: {{ $product->id }}', d);
                    this.stok = newAvailable;
                    // Ensure qty is still valid after stock change
                    const maxAllowed = Math.max(0, this.stok);
                    this.qty = Math.min(this.qty, maxAllowed);
                    if (this.qty === 0 && maxAllowed > 0) this.qty = 1;
                    this.lastUpdated = new Date().toLocaleTimeString();
                })
                .catch(err => {
                    // Keep it silent in production, but log useful debug info
                    console.warn('[ProdukAvailability] fetch failed', err);
                });
        }
    }"
    x-init="function() { this.refresh(); window.addEventListener('pageshow', (e) => { if (e.persisted) this.refresh(); }); window.addEventListener('focus', () => this.refresh()); this.__pollInterval = setInterval(() => this.refresh(), 3000); window.addEventListener('beforeunload', () => clearInterval(this.__pollInterval)); }">

    {{-- HERO DETAIL --}}
    <section class="bg-sky-50 border-b border-slate-200/70 py-14 md:py-16">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 space-y-4">
            {{-- Breadcrumb --}}
            <div class="text-xs sm:text-sm text-slate-500 flex flex-wrap items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-pink-500 transition-colors">Beranda</a>
                <span>/</span>
                <a href="{{ route('produk.list') }}" class="hover:text-pink-500 transition-colors">Produk</a>
                <span>/</span>
                <span class="text-slate-800 font-semibold">{{ $product->nama }}</span>
            </div>

            <div class="flex flex-col gap-3">
                <span
                    class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1 text-[11px] font-semibold tracking-[0.28em] uppercase text-pink-500 border border-slate-200 w-max">
                    Detail Menu
                </span>
                <h1 class="text-2xl md:text-3xl lg:text-4xl font-semibold text-slate-900 leading-snug">
                    {{ $product->nama }}
                </h1>
                <p class="text-sm md:text-base text-slate-600 max-w-2xl">
                    {{ $product->deskripsi_singkat ?? 'Menu favorit dengan bahan segar dan proses higienis.' }}
                </p>

                {{-- ringkasan rating + status --}}
                <div class="flex flex-wrap items-center gap-3 pt-1 text-xs text-slate-500">
                    <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1">
                        <div class="flex items-center gap-1 text-yellow-400">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fa-solid fa-star {{ $averageRating >= $i ? '' : 'text-slate-200' }}"></i>
                            @endfor
                        </div>
                        <span>
                            {{ $averageRating > 0 ? number_format($averageRating, 1) . ' / 5' : 'Belum ada rating' }}
                            · {{ $reviews->count() }} ulasan
                        </span>
                    </div>

                    <template x-if="stok > 0">
                        <div
                            class="inline-flex items-center gap-2 rounded-full border border-emerald-100 bg-emerald-50 px-3 py-1 text-emerald-600">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            <span>Stok tersedia: <span x-text="Math.max(stok - qty, 0)"></span> porsi</span>
                        </div>
                    </template>
                    <template x-if="stok <= 0">
                        <div
                            class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-100 px-3 py-1 text-slate-600">
                            <span class="h-2 w-2 rounded-full bg-slate-500"></span>
                            <span>Stok habis</span>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </section>

    {{-- DETAIL KONTEN --}}
    @php
        $activeImage = optional($images->first())->path
            ? asset(optional($images->first())->path)
            : asset('assets/menu-placeholder.jpg');
    @endphp

    <section class="bg-white py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 grid gap-10 lg:grid-cols-2 items-start">

            {{-- GALERI FOTO --}}
            <div x-data="{ active: '{{ $activeImage }}' }" class="space-y-4">

                {{-- foto utama --}}
                <div
                    class="rounded-3xl bg-slate-100 overflow-hidden shadow-[0_20px_60px_rgba(15,23,42,0.12)] border border-slate-100">
                    <img :src="active" alt="{{ $product->nama }}"
                        class="w-full h-[360px] md:h-[420px] object-cover" loading="lazy">
                </div>

                {{-- thumbnail --}}
                <div class="grid grid-cols-4 gap-3">
                    @forelse($images as $image)
                        @php
                            $thumbPath = $image->path ? asset($image->path) : asset('assets/menu-placeholder.jpg');
                        @endphp
                        <button type="button"
                            class="group rounded-2xl border border-slate-200 overflow-hidden focus:outline-none focus:ring-2 focus:ring-pink-400 bg-white"
                            @click="active = '{{ $thumbPath }}'">
                            <img src="{{ $thumbPath }}" alt="{{ $product->nama }}"
                                class="h-20 w-full object-cover transition duration-300 group-hover:scale-105">
                        </button>
                    @empty
                        <div
                            class="col-span-4 rounded-2xl border border-dashed border-slate-200 p-6 text-center text-slate-400 text-sm bg-slate-50">
                            Belum ada foto produk.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- INFO + AKSI --}}
            <div class="space-y-6">

                {{-- Kartu harga --}}
                <div class="rounded-3xl bg-sky-50 border border-sky-100 p-6 space-y-2 shadow-sm">
                    <p class="text-[11px] uppercase tracking-[0.35em] text-slate-500">Harga</p>
                    <p class="text-3xl md:text-4xl font-semibold text-pink-500">
                        <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(harga * qty)"></span>
                    </p>
                    @if(config('app.debug'))
                        <p class="text-xs text-slate-400 mt-2">
                            <span class="font-mono text-[12px]">stok: </span><span x-text="stok"></span>
                            <span class="mx-2">·</span>
                            <span class="font-mono text-[12px]">reserved?</span>
                            {{-- We don't show reserved in data because we only receive `available` and `stok` from server.
                                If available < stok, it indicates reserved amount. --}}
                            <span class="mx-2">·</span>
                            <small x-text="lastUpdated ? 'last: ' + lastUpdated : 'not yet'" class="text-xs"></small>
                        </p>
                    @endif
                    <p class="text-xs md:text-sm text-slate-500">
                        Satuan: <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(harga)"></span> / porsi
                    </p>
                    <p class="text-xs md:text-sm text-slate-500">
                        <template x-if="stok > 0">
                            Stok tersedia: <span class="font-semibold text-slate-700" x-text="Math.max(stok - qty, 0)"></span> porsi
                        </template>
                        <template x-if="stok <= 0">
                            <span class="font-semibold text-rose-500">Saat ini stok habis</span>
                        </template>
                    </p>
                </div>

                {{-- Deskripsi lengkap --}}
                <div class="space-y-2">
                    <h2 class="text-sm font-semibold text-slate-900 uppercase tracking-[0.25em]">
                        Deskripsi Menu
                    </h2>
                    <p class="text-sm md:text-base text-slate-600 leading-relaxed">
                        {{ $product->deskripsi ?? 'Menu pilihan dengan bahan segar, proses higienis, dan rasa yang dibuat konsisten untuk siswa dan guru.' }}
                    </p>
                </div>

                {{-- Qty + tombol --}}
                <div class="rounded-3xl border border-slate-200 bg-slate-50/80 p-5 shadow-sm space-y-5">

                    {{-- Kontrol jumlah --}}
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-xs uppercase tracking-[0.3em] text-slate-500">
                            Jumlah
                        </span>

                        <div class="flex items-center rounded-full border border-slate-200 bg-white shadow-sm">
                            <button type="button"
                                class="px-4 py-1 text-slate-600 font-semibold text-sm hover:text-pink-500"
                                @click="qty > 1 ? qty-- : qty; refresh()" :disabled="qty <= 1 || stok <= 0"
                                :class="{ 'opacity-50 cursor-not-allowed': qty <= 1 || stok <= 0 }">
                                −
                            </button>
                            <span class="w-12 text-center font-semibold text-slate-800" x-text="qty"></span>
                            <button type="button"
                                class="px-4 py-1 text-slate-600 font-semibold text-sm hover:text-pink-500"
                                @click="qty < stok ? qty++ : qty; refresh()" :disabled="qty >= stok || stok <= 0"
                                :class="{ 'opacity-50 cursor-not-allowed': qty >= stok || stok <= 0 }">
                                +
                            </button>
                        </div>
                    </div>

                    {{-- Tombol aksi --}}
                    <div class="flex flex-col sm:flex-row gap-3">
                        {{-- Tambah ke keranjang --}}
                        <form method="POST" action="{{ route('customer.cart.add', $product->id) }}" class="flex-1">
                            @csrf
                            <input type="hidden" name="qty" :value="qty">
                            <button type="submit" :disabled="stok <= 0 || qty > stok"
                                class="w-full inline-flex items-center justify-center gap-2 rounded-full px-5 py-3 text-sm font-semibold transition-all duration-150"
                                :class="(stok <= 0 || qty > stok) ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : 'bg-pink-500 text-white shadow-md hover:bg-pink-600 hover:-translate-y-0.5 hover:shadow-lg'">
                                <i class="fa-solid fa-cart-plus text-xs"></i>
                                    <span x-text="stok <= 0 ? 'Stok Habis' : 'Tambah ke Keranjang'"></span>
                            </button>
                        </form>

                        {{-- Beli sekarang --}}
                        <form method="POST" action="{{ route('customer.cart.add', $product->id) }}" class="flex-1">
                            @csrf
                            <input type="hidden" name="qty" :value="qty">
                            <input type="hidden" name="redirect_checkout" value="1">
                            <button type="submit" :disabled="stok <= 0 || qty > stok"
                                class="w-full inline-flex items-center justify-center gap-2 rounded-full px-5 py-3 text-sm font-semibold transition-all duration-150"
                                :class="(stok <= 0 || qty > stok) ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : 'border border-pink-500 bg-white text-pink-500 hover:bg-pink-50'">
                                <i class="fa-solid fa-bolt text-xs"></i>
                                <span>Beli Sekarang</span>
                            </button>
                        </form>
                    </div>

                    <div class="flex items-center gap-3 text-[11px] text-slate-500">
                        <i class="fa-solid fa-circle-info text-slate-400"></i>
                        <span>
                            Pesanan dapat diambil setelah status berubah menjadi
                            <span class="font-semibold text-slate-700">"Siap diambil"</span> di layar antrian kantin.
                        </span>
                    </div>
                </div>

                {{-- Bagikan --}}
                <div class="flex flex-wrap items-center gap-3 text-sm text-slate-500" x-data="{ copied: false }">
                    <span class="text-[11px] uppercase tracking-[0.3em] text-slate-500">
                        Bagikan
                    </span>
                    <div class="flex gap-2">
                        <a href="https://wa.me/?text={{ urlencode($product->nama . ' - ' . request()->url()) }}"
                            target="_blank"
                            class="h-9 w-9 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center hover:bg-emerald-100 transition">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                        <a href="https://www.instagram.com/direct/inbox/?text={{ urlencode($product->nama . ' - ' . request()->url()) }}"
                            target="_blank"
                            class="h-9 w-9 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center hover:bg-pink-200 transition">
                            <i class="fa-brands fa-instagram text-base"></i>
                        </a>
                        <button type="button"
                            class="h-9 w-9 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center hover:bg-slate-200 transition"
                            @click="navigator.clipboard.writeText('{{ request()->url() }}'); copied = true; setTimeout(() => copied = false, 2000);">
                            <i class="fa-solid fa-link"></i>
                        </button>
                    </div>
                    <span x-show="copied" x-transition class="text-xs text-emerald-500">
                        Link tersalin ✨
                    </span>
                </div>
            </div>
</div>
        </div>
    </section>

    {{-- RATING & ULASAN --}}
    <section class="bg-slate-50 py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 space-y-10">

            {{-- Ringkasan rating + distribusi --}}
            <div class="flex flex-col md:flex-row md:items-stretch md:justify-between gap-6">
                {{-- kartu besar rating --}}
                <div
                    class="w-full md:w-1/3 rounded-3xl bg-white border border-slate-200 p-6 shadow-sm flex flex-col items-center justify-center text-center space-y-3">
                    <p class="text-[11px] uppercase tracking-[0.35em] text-slate-500">Rating</p>
                    <p class="text-4xl md:text-5xl font-semibold text-pink-500">
                        {{ number_format($averageRating, 1) }}
                    </p>
                    <div class="flex items-center gap-1 text-yellow-400 text-sm">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="fa-solid fa-star {{ $averageRating >= $i ? '' : 'text-slate-200' }}"></i>
                        @endfor
                    </div>
                    <p class="text-xs md:text-sm text-slate-500">
                        dari {{ $reviews->count() }} ulasan yang terverifikasi
                    </p>
                </div>

                {{-- bar distribusi rating --}}
                <div class="flex-1 rounded-3xl bg-white border border-slate-200 p-6 shadow-sm">
                    @for ($i = 5; $i >= 1; $i--)
                        @php
                            $count = $ratingCounts->get($i, 0);
                            $percentage = $reviews->count() ? ($count / $reviews->count()) * 100 : 0;
                        @endphp
                        <div class="flex items-center gap-3 mb-3">
                            <span class="text-xs text-slate-600 w-8">
                                {{ $i }}★
                            </span>
                            <div class="flex-1 h-2.5 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full bg-pink-400" style="width: {{ $percentage }}%">
                                </div>
                            </div>
                            <span class="text-xs text-slate-600 w-10 text-right">
                                {{ $count }}
                            </span>
                        </div>
                    @endfor
                </div>
            </div>

            {{-- List ulasan + form --}}
            <div class="grid gap-6 md:grid-cols-3 items-start">
                {{-- daftar ulasan --}}
                <div x-data="{ show: 5 }" class="md:col-span-2 space-y-4">
                    @foreach($reviews as $index => $review)
                        <div x-show="{{ $index }} < show"
                             class="rounded-3xl border border-latte-200 bg-white p-6 shadow-soft"
                             x-transition>

                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-semibold text-cocoa-600">{{ $review->nama_customer }}</p>
                                    <p class="text-xs text-cocoa-400">{{ $review->created_at->format('d M Y') }}</p>
                                </div>

                                <div class="flex items-center gap-1 text-yellow-400 text-sm">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa-solid fa-star {{ $review->rating >= $i ? '' : 'text-slate-200' }}"></i>
                                    @endfor
                                </div>
                            </div>

                            <p class="mt-4 text-sm text-cocoa-500 leading-relaxed">
                                {{ $review->komentar }}
                            </p>
                        </div>
                    @endforeach

                    {{-- BUTTON LIHAT LEBIH BANYAK --}}
                    <button
                        x-show="show < {{ $reviews->count() }}"
                        @click="show += 5"
                        class="mx-auto block mt-4 rounded-full border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:border-pink-500 hover:text-pink-500 transition">
                        Lihat lebih banyak
                    </button>

                </div>


                {{-- form ulasan --}}
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-[11px] uppercase tracking-[0.35em] text-slate-500 mb-4">
                        Tulis Ulasan
                    </p>
                    <form action="{{ route('produk.review.store', $product->id) }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label class="text-xs font-semibold text-slate-700">
                                Nama
                            </label>
                            <input type="text" name="nama_customer" value="{{ old('nama_customer') }}" required
                                class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 focus:border-pink-400 focus:ring-pink-300/60 focus:ring-2 outline-none transition">
                            @error('nama_customer')
                                <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="text-xs font-semibold text-slate-700">
                                Rating
                            </label>
                            <select name="rating" required
                                class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 focus:border-pink-400 focus:ring-pink-300/60 focus:ring-2 outline-none transition">
                                <option value="">Pilih rating</option>
                                @for ($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>
                                        {{ $i }} - {{ ['Buruk', 'Kurang', 'Cukup', 'Bagus', 'Mantap'][$i - 1] }}
                                    </option>
                                @endfor
                            </select>
                            @error('rating')
                                <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="text-xs font-semibold text-slate-700">
                                Komentar
                            </label>
                            <textarea name="komentar" rows="4" required
                                class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 focus:border-pink-400 focus:ring-pink-300/60 focus:ring-2 outline-none transition">{{ old('komentar') }}</textarea>
                            @error('komentar')
                                <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                            class="w-full rounded-full bg-pink-500 px-5 py-3 text-sm font-semibold text-white shadow-md hover:bg-pink-600 hover:shadow-lg transition">
                            Kirim Ulasan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
