@extends('layouts.landing')

@section('title', 'Pesanan Selesai | Kantin donaTea')

@section('content')
    {{-- HERO PESANAN SELESAI --}}
    <section class="relative bg-sky-50 border-b border-slate-200/70 py-16 md:py-20 overflow-hidden">
        {{-- bubble aksen --}}
        <div class="pointer-events-none absolute -top-24 left-1/4 h-56 w-56 rounded-full bg-pink-200/50 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 right-0 h-72 w-72 rounded-full bg-sky-200/55 blur-[180px]"></div>

        <div class="relative z-10 mx-auto max-w-3xl px-4 sm:px-6 text-center space-y-6">
            {{-- icon success --}}
            <div class="relative inline-flex h-20 w-20 items-center justify-center rounded-full bg-white shadow-[0_18px_45px_rgba(15,23,42,0.15)]">
                <span class="absolute inset-0 rounded-full border-2 border-emerald-400/60"></span>
                <i class="fa-solid fa-check text-2xl text-emerald-500"></i>
            </div>

            <div class="space-y-2">
                <p class="text-[11px] font-semibold tracking-[0.28em] uppercase text-emerald-500">
                    Pesanan selesai
                </p>
                <h1 class="text-2xl md:text-3xl lg:text-4xl font-semibold text-slate-900">
                    Pesananmu sudah dikonfirmasi kasir
                </h1>
                <p class="text-sm md:text-base text-slate-600 max-w-xl mx-auto">
                    Pembayaran sudah diverifikasi dan pesanan siap diproses di kantin.
                    Tunjukkan kode pesanan di bawah ini saat mengambil di loket yang ditentukan.
                </p>
            </div>

            {{-- kode pesanan --}}
            <div class="inline-flex flex-col items-center gap-1 rounded-3xl bg-white px-8 py-4 shadow-[0_20px_55px_rgba(15,23,42,0.12)] border border-slate-100">
                <p class="text-[11px] uppercase tracking-[0.32em] text-slate-400">
                    Kode Pesanan
                </p>
                <p class="text-2xl md:text-3xl font-semibold text-pink-500">
                    {{ $transaksi->kode_transaksi }}
                </p>
            </div>
        </div>
    </section>

    {{-- RINGKASAN & ITEM --}}
    <section class="bg-white py-14 md:py-16">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 space-y-8">

            {{-- Kartu ringkasan --}}
            <div class="rounded-[32px] border border-slate-100 bg-white p-6 md:p-7 shadow-[0_22px_55px_rgba(15,23,42,0.08)] space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="space-y-1">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-pink-500">
                            Pelanggan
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
                        <p class="text-2xl md:text-3xl font-semibold text-pink-500">
                            Rp{{ number_format($transaksi->total, 0, ',', '.') }}
                        </p>
                        <p class="text-[11px] font-medium text-slate-500">
                            {{ strtoupper($transaksi->metode_pembayaran) }}
                        </p>
                    </div>
                </div>

                {{-- daftar item --}}
                <div class="grid gap-3 text-sm text-slate-600">
                    @foreach ($transaksi->items as $item)
                        <div
                            class="flex items-center justify-between border-b border-dashed border-slate-200 pb-2 last:border-0 last:pb-0">
                            <div>
                                <p class="font-semibold text-slate-900">
                                    {{ $item->product->nama ?? 'Produk' }}
                                </p>
                                <p class="text-[11px] text-slate-500">
                                    {{ $item->qty }} ×
                                    Rp{{ number_format($item->harga, 0, ',', '.') }}
                                </p>
                            </div>
                            <p class="font-semibold text-pink-500">
                                Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- CTA bawah --}}
            <div class="flex flex-wrap gap-3 justify-center">
                <a href="{{ route('produk.list') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-full bg-pink-500 px-6 py-3 text-sm font-semibold text-white shadow-md hover:bg-pink-600 hover:shadow-lg transition">
                    <i class="fa-solid fa-basket-shopping text-xs"></i>
                    Pesan menu lain
                </a>
                <a href="{{ route('home') }}#produk"
                   class="inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-700 hover:border-pink-500 hover:text-pink-500 transition">
                    Kembali ke beranda
                </a>
            </div>
        </div>
    </section>
@endsection
