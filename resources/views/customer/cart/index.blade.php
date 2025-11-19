@extends('layouts.landing')

@section('title', 'Keranjang Pesanan | Kantin donaTea')

@section('content')
    @php
        $totalItems = $items->sum('qty');
        $totalHarga = $items->sum('subtotal');
    @endphp

    {{-- Hero --}}
    <section class="relative bg-latte-100 border-b border-latte-200/70 py-16">
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute inset-y-0 right-12 h-40 w-40 rounded-full bg-primary-soft/40 blur-[120px]"></div>
            <div class="absolute -bottom-10 left-10 h-48 w-48 rounded-full bg-yellowbrand-soft/50 blur-[140px]"></div>
        </div>

        <div class="relative z-10 mx-auto max-w-6xl px-6 flex flex-col gap-3">
            <span class="text-[11px] font-semibold uppercase tracking-[0.3em] text-primary">
                Keranjang donaTea
            </span>
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
                <div>
                    <h1 class="font-display text-3xl lg:text-4xl text-cocoa-600">Ringkasan pesananmu</h1>
                    <p class="text-cocoa-400">
                        Pastikan jumlah dan catatan sudah sesuai sebelum melanjutkan ke pembayaran.
                    </p>
                </div>
                @if($items->count())
                    <div class="text-sm text-cocoa-400">
                        <span class="font-semibold text-cocoa-600">{{ $totalItems }}</span> item dalam keranjang
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Cart Content --}}
    <section class="bg-white py-16">
        <div class="mx-auto max-w-6xl px-6 lg:px-8 grid gap-8 lg:grid-cols-[1.7fr,0.9fr]">
            {{-- Items --}}
            <div class="space-y-4">
                @if($items->isEmpty())
                    <div class="rounded-[32px] border border-latte-200 bg-latte-50 px-8 py-12 text-center shadow-soft space-y-4">
                        <span class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-white text-primary text-2xl shadow-soft">
                            <i class="fa-solid fa-bag-shopping"></i>
                        </span>
                        <p class="text-lg font-semibold text-cocoa-600">Keranjangmu masih kosong</p>
                        <p class="text-sm text-cocoa-400 max-w-xl mx-auto">
                            Jelajahi katalog produk untuk menambahkan menu favorit. Kamu bisa memesan jauh sebelum jam istirahat.
                        </p>
                        <div class="flex justify-center gap-3">
                            <a href="{{ route('produk.list') }}"
                               class="inline-flex items-center gap-2 rounded-full bg-primary px-5 py-3 text-sm font-semibold text-white shadow-soft hover:bg-primary-dark transition">
                                <i class="fa-solid fa-mug-hot"></i>
                                Lihat Produk
                            </a>
                            <a href="{{ route('home') }}#ulasan"
                               class="inline-flex items-center gap-2 rounded-full border border-latte-200 px-5 py-3 text-sm font-semibold text-cocoa-500 hover:border-primary hover:text-primary transition">
                                <i class="fa-solid fa-star"></i>
                                Baca Ulasan
                            </a>
                        </div>
                    </div>
                @else
                    @foreach($items as $item)
                        @php $product = $item->product; @endphp
                        <div class="rounded-[28px] border border-latte-200 bg-white px-4 py-4 md:px-6 md:py-5 shadow-soft flex flex-col gap-4">
                            <div class="flex gap-4">
                                <div class="h-24 w-24 rounded-2xl bg-latte-100 overflow-hidden flex-shrink-0">
                                    <img
                                        src="{{ optional($product->images->first())->path ?? asset('assets/menu-placeholder.jpg') }}"
                                        alt="{{ $product->nama }}"
                                        class="h-full w-full object-cover">
                                </div>
                                <div class="flex-1">
                                    <a href="{{ route('produk.show', $product->id) }}" class="flex items-center gap-2">
                                        <h3 class="font-display text-xl text-cocoa-600">{{ $product->nama }}</h3>
                                        <i class="fa-solid fa-arrow-up-right-from-square text-xs text-cocoa-300"></i>
                                    </a>
                                    <p class="text-sm text-cocoa-400 mt-1 line-clamp-2">
                                        {{ $product->deskripsi_singkat ?? 'Menu favorit dengan bahan segar.' }}
                                    </p>
                                </div>
                                <form action="{{ route('customer.cart.item.destroy', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-cocoa-300 hover:text-red-500 transition"
                                            title="Hapus dari keranjang">
                                        <i class="fa-regular fa-circle-xmark text-lg"></i>
                                    </button>
                                </form>
                            </div>

                            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                                <form action="{{ route('customer.cart.item.update', $item->id) }}" method="POST" class="inline-flex items-center gap-3">
                                    @csrf
                                    @method('PATCH')
                                    <span class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Jumlah</span>
                                    <div class="flex items-center rounded-full border border-latte-200 bg-latte-50">
                                        <button type="button" class="px-3 text-cocoa-500 font-semibold"
                                                onclick="this.nextElementSibling.stepDown();this.nextElementSibling.dispatchEvent(new Event('change'))">-</button>
                                        <input type="number" name="qty" value="{{ $item->qty }}" min="0"
                                               class="w-12 border-0 bg-transparent text-center text-cocoa-600 font-semibold focus:ring-0"
                                               onchange="this.form.submit()">
                                        <button type="button" class="px-3 text-cocoa-500 font-semibold"
                                                onclick="this.previousElementSibling.stepUp();this.previousElementSibling.dispatchEvent(new Event('change'))">+</button>
                                    </div>
                                </form>

                                <div class="text-right md:text-left">
                                    <p class="text-xs uppercase tracking-[0.4em] text-cocoa-400">Subtotal</p>
                                    <p class="text-xl font-bold text-primary">
                                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- Summary --}}
            <div class="rounded-[32px] border border-latte-200 bg-white px-6 py-8 shadow-[0_25px_60px_rgba(15,23,42,0.08)] space-y-5">
                <div class="space-y-1">
                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-primary">Ringkasan</p>
                    <h2 class="font-display text-2xl text-cocoa-600">Total Pembayaran</h2>
                </div>
                <div class="space-y-4 text-sm text-cocoa-400">
                    <div class="flex items-center justify-between">
                        <span>{{ $totalItems }} item</span>
                        <span>Rp{{ number_format($totalHarga, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Biaya layanan</span>
                        <span>Rp0</span>
                    </div>
                    <hr class="border-latte-200">
                    <div class="flex items-center justify-between text-base font-semibold text-cocoa-600">
                        <span>Total</span>
                        <span>Rp{{ number_format($totalHarga, 0, ',', '.') }}</span>
                    </div>
                </div>

                <form action="{{ route('customer.cart.clear') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full rounded-full border border-latte-200 px-5 py-3 text-sm font-semibold text-cocoa-500 hover:border-red-400 hover:text-red-500 transition"
                            {{ $items->isEmpty() ? 'disabled' : '' }}>
                        Kosongkan Keranjang
                    </button>
                </form>

                <a href="{{ route('customer.checkout.show') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-full bg-primary px-5 py-3 text-sm font-semibold text-white shadow-soft hover:bg-primary-dark transition w-full {{ $items->isEmpty() ? 'pointer-events-none opacity-50' : '' }}">
                    Lanjutkan ke Checkout
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>

                <div class="rounded-2xl bg-latte-50 border border-latte-200 px-4 py-3 text-xs text-cocoa-400">
                    <p>Pesanan dapat diambil setelah status berubah menjadi <span class="font-semibold text-primary">"Siap diambil"</span>.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

