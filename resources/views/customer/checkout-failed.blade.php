@extends('layouts.landing')

@section('title', 'Pesanan Dibatalkan | Kantin donaTea')

@section('content')
    {{-- HERO FAILED --}}
    <section class="relative bg-slate-50 border-b border-slate-200/70 py-16 md:py-20 overflow-hidden">
        {{-- bubble aksen --}}
        <div class="pointer-events-none absolute -top-24 right-8 h-40 w-40 rounded-full bg-rose-200/55 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 left-4 h-56 w-56 rounded-full bg-slate-200/60 blur-3xl"></div>

        <div class="relative z-10 mx-auto max-w-3xl px-4 sm:px-6 text-center space-y-6">
            <span
                class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-rose-100 text-rose-600 text-2xl shadow-md">
                <i class="fa-solid fa-circle-xmark"></i>
            </span>

            <div class="space-y-2">
                <p class="text-[11px] font-semibold tracking-[0.28em] uppercase text-rose-500">
                    Pesanan Dibatalkan
                </p>
                <h1 class="text-2xl md:text-3xl lg:text-4xl font-semibold text-slate-900">
                    Pesananmu telah dibatalkan
                </h1>
                <p class="text-sm md:text-base text-slate-600 max-w-xl mx-auto">
                    Maaf, pesanan dengan kode transaksi di bawah ini telah dibatalkan oleh kasir.
                    Silakan hubungi kasir jika ada pertanyaan atau pesan ulang.
                </p>
            </div>

            {{-- Kode transaksi --}}
            <div class="flex flex-col items-center gap-2">
                <div
                    class="inline-flex items-center gap-3 rounded-full bg-white px-5 py-2 border border-slate-200 shadow-[0_16px_40px_rgba(15,23,42,0.08)]">
                    <span class="text-xs font-semibold tracking-[0.26em] uppercase text-slate-400">
                        Kode Transaksi
                    </span>
                    <span class="text-base md:text-lg font-bold text-rose-500">
                        {{ $transaksi->kode_transaksi }}
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- DETAIL RINGKASAN --}}
    <section class="bg-white py-14 md:py-16">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 space-y-8">

            {{-- Kartu ringkasan --}}
            <div
                class="rounded-[32px] border border-slate-100 bg-white shadow-[0_22px_55px_rgba(15,23,42,0.08)] p-6 md:p-7 space-y-5">

                {{-- header ringkasan --}}
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="space-y-1">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-rose-500">
                            Ringkasan pesanan
                        </p>
                        <p class="text-base md:text-lg font-semibold text-slate-900">
                            {{ $transaksi->customer_nama }}
                        </p>
                        <p class="text-sm text-slate-500">
                            {{ $transaksi->customer_no_hp }}
                        </p>
                    </div>

                    <div class="text-right space-y-1">
                        <p class="text-[11px] uppercase tracking-[0.3em] text-slate-400">
                            Total bayar
                        </p>
                        <p class="text-2xl md:text-3xl font-semibold text-slate-500">
                            Rp{{ number_format($transaksi->total, 0, ',', '.') }}
                        </p>
                        <p class="text-[11px] font-medium text-slate-500">
                            {{ strtoupper($transaksi->metode_pembayaran) }}
                        </p>
                    </div>
                </div>

                {{-- daftar item --}}
                <div class="border border-dashed border-slate-200 rounded-2xl p-4 md:p-5 space-y-3 bg-slate-50/40">
                    @foreach ($transaksi->items as $item)
                        <div class="flex items-center justify-between text-sm text-slate-600">
                            <div>
                                <p class="font-semibold text-slate-900">
                                    {{ $item->product->nama ?? 'Produk' }}
                                </p>
                                <p class="text-[11px] text-slate-500">
                                    {{ $item->qty }} ×
                                    Rp{{ number_format($item->harga, 0, ',', '.') }}
                                </p>
                            </div>
                            <p class="font-semibold text-slate-500">
                                Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                            </p>
                        </div>
                    @endforeach
                </div>

                {{-- status info --}}
                <div
                    class="rounded-2xl bg-rose-50 border border-rose-100 px-4 py-3 text-xs md:text-sm text-slate-600 flex gap-3 items-start">
                    <span
                        class="mt-0.5 flex h-6 w-6 items-center justify-center rounded-full bg-white text-rose-500 border border-rose-200 text-[11px]">
                        <i class="fa-solid fa-circle-exclamation"></i>
                    </span>
                    <p>
                        Status pesanan saat ini:
                        <span class="font-semibold text-rose-500">
                            DIBATALKAN
                        </span>.
                        Pesanan ini telah dibatalkan oleh kasir. Jika Anda merasa ini adalah kesalahan,
                        silakan hubungi kasir atau pesan ulang melalui menu di bawah.
                    </p>
                </div>
            </div>

            {{-- CTA bawah --}}
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('produk.list') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-full bg-pink-500 px-6 py-3 text-sm font-semibold text-white shadow-md hover:bg-pink-600 hover:shadow-lg transition">
                    <i class="fa-solid fa-basket-shopping text-xs"></i>
                    Pesan lagi
                </a>

                <a href="{{ route('home') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-700 hover:border-pink-500 hover:text-pink-500 transition">
                    <i class="fa-solid fa-house-chimney text-xs"></i>
                    Kembali ke beranda
                </a>

                <a href="{{ route('customer.cart.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-700 hover:border-slate-400 transition">
                    <i class="fa-solid fa-bag-shopping text-xs"></i>
                    Lihat keranjang
                </a>
            </div>
        </div>
    </section>
@endsection

