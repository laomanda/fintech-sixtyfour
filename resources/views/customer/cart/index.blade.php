@extends('layouts.landing')
@section('title', 'Keranjang Pesanan | Kantin donaTea')

@section('content')
@php
    $totalItems = $items->sum('qty');
    $totalHarga = $items->sum('subtotal');
@endphp

{{-- ============================= --}}
{{-- HERO SECTION --}}
{{-- ============================= --}}
<section class="relative bg-sky-50 border-b border-slate-200/70 py-16 overflow-hidden">

    {{-- Bubble Aksen --}}
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-20 right-12 h-40 w-40 rounded-full bg-pink-200/40 blur-[120px]"></div>
        <div class="absolute -bottom-12 left-16 h-48 w-48 rounded-full bg-sky-200/50 blur-[130px]"></div>
    </div>

    <div class="relative z-10 mx-auto max-w-6xl px-6 flex flex-col gap-3">
        <span class="text-[11px] font-semibold uppercase tracking-[0.32em] text-pink-500">
            Keranjang donaTea
        </span>

        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-semibold text-slate-900 leading-tight">
                    Ringkasan pesananmu
                </h1>
                <p class="text-slate-500 max-w-lg">
                    Pastikan semua menu sudah sesuai sebelum lanjut ke pembayaran.
                </p>
            </div>

            @if($items->count())
                <p class="text-sm text-slate-800 bg-sky-300/80 border rounded-lg p-3">
                    <span class="font-semibold text-slate-600">{{ $totalItems }}</span> Item total
                </p>
            @endif
        </div>
    </div>
</section>

{{-- ============================= --}}
{{-- CONTENT SECTION --}}
{{-- ============================= --}}
<section class="bg-white py-16">
    <div class="mx-auto max-w-6xl px-6 lg:px-8 grid gap-8 lg:grid-cols-[1.7fr,1fr]">

        {{-- ============================= --}}
        {{-- BAGIAN KIRI: ITEMS --}}
        {{-- ============================= --}}
        <div class="space-y-5">

            {{-- EMPTY STATE --}}
            @if($items->isEmpty())
                <div class="rounded-3xl border border-slate-200 bg-slate-50 px-8 py-12 text-center shadow-md space-y-4">
                    <span class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-white text-pink-500 text-2xl shadow">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </span>
                    <p class="text-lg font-semibold text-slate-800">Keranjangmu masih kosong</p>
                    <p class="text-sm text-slate-500 max-w-xl mx-auto">
                        Jelajahi katalog dan pilih menu favoritmu.
                    </p>

                    <div class="flex justify-center gap-3 pt-3">
                        <a href="{{ route('produk.list') }}"
                           class="inline-flex items-center gap-2 rounded-full bg-pink-500 text-white px-5 py-3 text-sm font-semibold shadow hover:bg-pink-600 transition">
                            <i class="fa-solid fa-mug-hot text-xs"></i>
                            Lihat Produk
                        </a>
                        <a href="{{ route('home') }}#ulasan"
                           class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 hover:border-pink-500 hover:text-pink-500 transition">
                            <i class="fa-solid fa-star text-xs"></i>
                            Baca Ulasan
                        </a>
                    </div>
                </div>
            @else

                {{-- LIST OF ITEMS --}}
                @foreach($items as $item)
                @php $product = $item->product; @endphp

                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-md flex flex-col gap-4">

                    {{-- TOP ROW --}}
                    <div class="flex gap-4">

                        {{-- Thumbnail --}}
                        <div class="h-24 w-24 rounded-2xl bg-slate-100 overflow-hidden">
                            <img src="{{ optional($product->images->first())->path ?? asset('assets/menu-placeholder.jpg') }}"
                                 class="h-full w-full object-cover">
                        </div>

                        {{-- Info --}}
                        <div class="flex-1">
                            <a href="{{ route('produk.show', $product->id) }}" class="group flex items-center gap-2">
                                <h3 class="text-lg font-semibold text-slate-900 group-hover:text-pink-500 transition">
                                    {{ $product->nama }}
                                </h3>
                                <i class="fa-solid fa-arrow-up-right-from-square text-xs text-slate-400"></i>
                            </a>

                            <p class="text-sm text-slate-500 mt-1 line-clamp-2">
                                {{ $product->deskripsi_singkat ?? 'Menu favorit dengan bahan segar.' }}
                            </p>
                        </div>

                        {{-- Delete --}}
                        <form action="{{ route('customer.cart.item.destroy', $item->id) }}" method="POST"
                              data-confirm="Hapus item ini dari keranjang?"
                              data-confirm-title="Hapus Item"
                              data-confirm-text="Ya, Hapus"
                              data-cancel-text="Batal"
                              data-confirm-type="danger">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-slate-300 hover:text-red-500 transition" title="Hapus">
                                <i class="fa-regular fa-circle-xmark text-lg"></i>
                            </button>
                        </form>

                    </div>

                    {{-- BOTTOM ROW --}}
                    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">

                        {{-- Quantity --}}
                        <form action="{{ route('customer.cart.item.update', $item->id) }}"
                              method="POST"
                              class="inline-flex items-center gap-3">
                            @csrf @method('PATCH')

                            <span class="text-xs uppercase tracking-[0.25em] text-slate-400">Jumlah</span>

                            <div class="flex items-center rounded-full border border-slate-200 bg-slate-50">
                                <button type="button"
                                        class="px-4 text-slate-600 font-bold"
                                        onclick="this.nextElementSibling.stepDown();this.nextElementSibling.dispatchEvent(new Event('change'))">-</button>

                                <input type="number" min="0" name="qty"
                                       value="{{ $item->qty }}"
                                       class="w-14 bg-transparent border-0 text-center text-slate-700 font-semibold focus:ring-0"
                                       onchange="this.form.submit()">

                                <button type="button"
                                        class="px-4 text-slate-600 font-bold"
                                        onclick="this.previousElementSibling.stepUp();this.previousElementSibling.dispatchEvent(new Event('change'))">+</button>
                            </div>
                        </form>

                        {{-- Subtotal --}}
                        <div class="text-right md:text-left">
                            <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Subtotal</p>
                            <p class="text-xl font-bold text-pink-500">
                                Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                            </p>
                        </div>

                    </div>
                </div>

                @endforeach
            @endif
        </div>

        {{-- ============================= --}}
        {{-- BAGIAN KANAN: SUMMARY --}}
        {{-- ============================= --}}
        <div class="rounded-3xl border border-slate-200 bg-white px-6 py-8 shadow-xl space-y-6">

            <div class="space-y-1">
                <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-pink-500">Ringkasan</p>
                <h2 class="text-2xl font-semibold text-slate-900">Total Pembayaran</h2>
            </div>

            <div class="space-y-4 text-sm text-slate-500">
                <div class="flex items-center justify-between">
                    <span>{{ $totalItems }} item</span>
                    <span>Rp{{ number_format($totalHarga, 0, ',', '.') }}</span>
                </div>

                <div class="flex items-center justify-between">
                    <span>Biaya layanan</span>
                    <span>Rp0</span>
                </div>

                <hr class="border-slate-200">

                <div class="flex items-center justify-between text-lg font-bold text-slate-800">
                    <span>Total</span>
                    <span>Rp{{ number_format($totalHarga, 0, ',', '.') }}</span>
                </div>
            </div>

            {{-- Clear Cart --}}
            <form action="{{ route('customer.cart.clear') }}" method="POST">
                @csrf @method('DELETE')
                <button class="w-full rounded-full border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-600 hover:border-red-400 hover:text-red-500 transition
                    {{ $items->isEmpty() ? 'opacity-40 pointer-events-none' : '' }}">
                    Kosongkan Keranjang
                </button>
            </form>

            {{-- Checkout --}}
            <a href="{{ route('customer.checkout.show') }}"
               class="inline-flex items-center justify-center gap-2 rounded-full bg-pink-500 px-5 py-3 text-sm font-semibold text-white shadow hover:bg-pink-600 transition w-full
                      {{ $items->isEmpty() ? 'opacity-50 pointer-events-none' : '' }}">
                Lanjutkan ke Checkout
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>

            <div class="rounded-2xl bg-slate-50 border border-slate-200 px-4 py-3 text-xs text-slate-500">
                Pesanan dapat diambil setelah status berubah menjadi
                <span class="font-semibold text-pink-500">"Siap diambil"</span>.
            </div>
        </div>

    </div>
</section>

@endsection
