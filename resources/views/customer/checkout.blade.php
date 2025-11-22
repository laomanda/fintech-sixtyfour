@extends('layouts.landing')

@section('title', 'Checkout | Kantin donaTea')

@section('content')
    @php
        $totalItems = $items->sum('qty');
        $totalHarga = $items->sum('subtotal');
    @endphp

    {{-- HERO CHECKOUT --}}
    <section
        class="relative mt-20 md:mt-24 bg-sky-50 border-b border-slate-200/70 py-14 md:py-18 overflow-hidden">

        {{-- bubble aksen --}}
        <div class="pointer-events-none absolute -top-20 right-8 h-40 w-40 rounded-full bg-pink-200/50 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-4 h-52 w-52 rounded-full bg-sky-200/60 blur-3xl"></div>

        <div class="relative z-10 mx-auto max-w-6xl px-4 sm:px-6 flex flex-col gap-4">
            <span
                class="inline-flex items-center gap-2 self-start rounded-full border border-sky-100 bg-white/90 px-4 py-1.5 text-[11px] font-semibold tracking-[0.25em] uppercase text-pink-500 shadow-sm">
                <i class="fa-solid fa-receipt text-[10px]"></i>
                <span>Checkout Customer</span>
            </span>

            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
                <div class="space-y-2 max-w-xl">
                    <h1 class="text-2xl md:text-3xl lg:text-4xl font-semibold text-slate-900 leading-snug">
                        Konfirmasi pesananmu sebelum pembayaran
                    </h1>
                    <p class="text-sm md:text-base text-slate-600">
                        Cek kembali item, jumlah, dan data penerima. Pesanan akan diproses setelah pembayaran terkonfirmasi
                        oleh kasir kantin.
                    </p>
                </div>

                @if ($totalItems > 0)
                    <div
                        class="mt-1 flex flex-col items-start lg:items-end gap-2 text-xs md:text-sm text-slate-500">
                        <div
                            class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 border border-slate-100 shadow-sm">
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-pink-100 text-pink-500">
                                <i class="fa-solid fa-bag-shopping text-[11px]"></i>
                            </span>
                            <span>
                                <span class="font-semibold text-slate-800">{{ $totalItems }}</span> item dalam checkout
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-500">
                            Total sementara:
                            <span class="font-semibold text-slate-800">
                                Rp{{ number_format($totalHarga, 0, ',', '.') }}
                            </span>
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- KONTEN CHECKOUT --}}
    <section class="bg-white py-14 md:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 grid gap-10 lg:grid-cols-[1.7fr,1fr]">

            {{-- LIST ITEM --}}
            <div class="space-y-4">
                @forelse ($items as $item)
                    @php
                        $product = $item->product;
                        $thumb = optional($product->images->sortBy('urutan')->first())->path;
                    @endphp

                    <article
                        class="rounded-3xl border border-slate-100 bg-white px-4 py-4 md:px-6 md:py-5 shadow-[0_18px_45px_rgba(15,23,42,0.06)] flex gap-4">

                        <div class="h-20 w-20 rounded-2xl bg-slate-100 overflow-hidden flex-shrink-0">
                            <img src="{{ $thumb ? asset($thumb) : asset('assets/menu-placeholder.jpg') }}"
                                 alt="{{ $product->nama }}"
                                 class="h-full w-full object-cover">
                        </div>

                        <div class="flex-1 flex flex-col justify-between gap-2">
                            <div>
                                <p class="text-base md:text-lg font-semibold text-slate-900">
                                    {{ $product->nama }}
                                </p>
                                <p class="text-[11px] md:text-xs text-slate-500 mt-0.5">
                                    Qty {{ $item->qty }} •
                                    Rp{{ number_format($item->harga, 0, ',', '.') }} / porsi
                                </p>
                            </div>

                            <p class="text-sm text-slate-500 line-clamp-2">
                                {{ $product->deskripsi_singkat ?? 'Menu favorit dengan bahan segar pilihan.' }}
                            </p>
                        </div>

                        <div class="flex flex-col items-end justify-between gap-2">
                            <p class="text-base md:text-lg font-bold text-pink-500 whitespace-nowrap">
                                Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                            </p>
                            <a href="{{ route('customer.cart.index') }}"
                               class="text-[11px] text-slate-400 hover:text-pink-500 flex items-center gap-1">
                                <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                                Ubah di keranjang
                            </a>
                        </div>
                    </article>
                @empty
                    <div
                        class="rounded-3xl border border-slate-100 bg-slate-50 px-8 py-10 text-center shadow-[0_18px_45px_rgba(15,23,42,0.05)] space-y-4">
                        <span
                            class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-white text-pink-500 text-2xl shadow-md">
                            <i class="fa-solid fa-bag-shopping"></i>
                        </span>
                        <p class="text-base md:text-lg font-semibold text-slate-900">
                            Belum ada item untuk di-checkout.
                        </p>
                        <p class="text-sm text-slate-500 max-w-xl mx-auto">
                            Silakan kembali ke katalog dan tambahkan menu ke keranjang sebelum melanjutkan ke checkout.
                        </p>
                        <a href="{{ route('produk.list') }}"
                           class="inline-flex items-center gap-2 rounded-full bg-pink-500 px-5 py-2.5 text-sm font-semibold text-white shadow-md hover:bg-pink-600 transition">
                            <i class="fa-solid fa-mug-hot text-xs"></i>
                            Lihat Katalog
                        </a>
                    </div>
                @endforelse
            </div>

            {{-- FORM DATA & METODE BAYAR --}}
            <form action="{{ route('customer.checkout.process') }}" method="POST"
                  x-data="{ metode: '{{ old('metode_pembayaran', 'cash') }}' }"
                  class="rounded-[32px] border border-slate-100 bg-white p-6 md:p-7 shadow-[0_24px_60px_rgba(15,23,42,0.10)] space-y-6">
                @csrf

                {{-- HEADER KECIL --}}
                <div class="space-y-1">
                    <p class="text-[11px] font-semibold tracking-[0.28em] uppercase text-pink-500">
                        Detail pemesan
                    </p>
                    <h2 class="text-lg md:text-xl font-semibold text-slate-900">
                        Informasi penerima & pembayaran
                    </h2>
                </div>

                {{-- NAMA --}}
                <div class="space-y-1.5">
                    <label class="text-[11px] font-semibold uppercase tracking-[0.28em] text-slate-500">
                        Nama penerima
                    </label>
                    <input type="text" name="customer_nama" value="{{ old('customer_nama') }}" required
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800
                                  focus:border-pink-400 focus:ring-2 focus:ring-pink-300/50 transition">
                    @error('customer_nama')
                        <p class="text-xs text-rose-500 mt-0.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- NO HP --}}
                <div class="space-y-1.5">
                    <label class="text-[11px] font-semibold uppercase tracking-[0.28em] text-slate-500">
                        Nomor HP
                    </label>
                    <input type="text" name="customer_no_hp" value="{{ old('customer_no_hp') }}" required
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800
                                  focus:border-pink-400 focus:ring-2 focus:ring-pink-300/50 transition">
                    @error('customer_no_hp')
                        <p class="text-xs text-rose-500 mt-0.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- METODE PEMBAYARAN --}}
                <div class="space-y-2.5">
                    <label class="text-[11px] font-semibold uppercase tracking-[0.28em] text-slate-500">
                        Metode pembayaran
                    </label>
                    <div class="grid grid-cols-2 gap-3">
                        {{-- CASH --}}
                        <label
                            class="flex items-center gap-3 rounded-2xl border px-4 py-3 text-sm font-semibold cursor-pointer transition-all"
                            :class="metode === 'cash'
                                ? 'border-pink-400 bg-pink-50 text-pink-600 shadow-sm'
                                : 'border-slate-200 bg-slate-50 text-slate-700'">
                            <input type="radio" name="metode_pembayaran" value="cash" class="hidden" x-model="metode">
                            <span
                                class="flex h-7 w-7 items-center justify-center rounded-full bg-white/80 border border-slate-200">
                                <i class="fa-solid fa-money-bill-wave text-xs"></i>
                            </span>
                            <span>Cash</span>
                        </label>

                        {{-- QRIS --}}
                        <label
                            class="flex items-center gap-3 rounded-2xl border px-4 py-3 text-sm font-semibold cursor-pointer transition-all"
                            :class="metode === 'qris'
                                ? 'border-pink-400 bg-pink-50 text-pink-600 shadow-sm'
                                : 'border-slate-200 bg-slate-50 text-slate-700'">
                            <input type="radio" name="metode_pembayaran" value="qris" class="hidden" x-model="metode">
                            <span
                                class="flex h-7 w-7 items-center justify-center rounded-full bg-white/80 border border-slate-200">
                                <i class="fa-solid fa-qrcode text-xs"></i>
                            </span>
                            <span>QRIS</span>
                        </label>
                    </div>
                    @error('metode_pembayaran')
                        <p class="text-xs text-rose-500 mt-0.5">{{ $message }}</p>
                    @enderror
                </div>

                <hr class="border-slate-200/70">

                {{-- RINGKASAN TOTAL --}}
                <div class="space-y-3 text-sm text-slate-600">
                    <div class="flex items-center justify-between">
                        <span>Subtotal ({{ $totalItems }} menu)</span>
                        <span class="font-medium">
                            Rp{{ number_format($totalHarga, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Biaya layanan</span>
                        <span>Rp0</span>
                    </div>
                    <div class="flex items-center justify-between text-base font-semibold text-slate-900 pt-1">
                        <span>Total bayar</span>
                        <span class="text-pink-500">
                            Rp{{ number_format($totalHarga, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                {{-- AKSI --}}
                <div class="space-y-3 pt-1">
                    <button type="submit"
                            class="w-full rounded-full bg-pink-500 px-6 py-3 text-sm font-semibold text-white shadow-md hover:bg-pink-600 hover:shadow-lg transition
                                   {{ $totalItems == 0 ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}">
                        Konfirmasi Pembayaran
                    </button>

                    <a href="{{ route('customer.cart.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:border-pink-500 hover:text-pink-500 transition w-full">
                        <i class="fa-solid fa-arrow-left text-xs"></i>
                        Kembali ke Keranjang
                    </a>
                </div>

                {{-- INFO --}}
                <div class="rounded-2xl bg-slate-50 border border-slate-200 px-4 py-3 text-[11px] text-slate-500 flex gap-2">
                    <i class="fa-solid fa-circle-info mt-0.5 text-pink-500"></i>
                    <p>
                        Setelah pembayaran dilakukan, pantau status pesanan di dashboard atau konfirmasi ke kasir.
                        Pesanan dapat diambil saat status berubah menjadi
                        <span class="font-semibold text-pink-500">"Siap diambil"</span>.
                    </p>
                </div>
            </form>
        </div>
    </section>
@endsection
