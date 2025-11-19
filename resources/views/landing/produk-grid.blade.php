@extends('layouts.landing')

@section('title', 'Katalog Produk | Kantin donaTea')

@section('content')
    <section class="relative bg-latte-100 border-b border-latte-200/70 py-20">
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute inset-y-0 right-10 h-40 w-40 rounded-full bg-yellowbrand-soft/60 blur-[140px]"></div>
            <div class="absolute -bottom-8 left-16 h-48 w-48 rounded-full bg-primary-soft/40 blur-[160px]"></div>
        </div>

        <div class="relative z-10 mx-auto max-w-5xl px-6 text-center space-y-5">
            <span class="inline-flex items-center justify-center rounded-full border border-latte-200 bg-white/80 px-4 py-1.5 text-[11px] font-semibold tracking-[0.3em] uppercase text-primary">
                Katalog donaTea
            </span>
            <h1 class="font-display text-4xl text-cocoa-600 leading-tight">
                Temukan menu favoritmu, siap dipesan kapan saja
            </h1>
            <p class="text-cocoa-400 max-w-2xl mx-auto">
                Semua menu disajikan segar dengan pilihan rasa kekinian. Klik salah satu kartu untuk melihat detail,
                informasi gizi, dan ulasan pelanggan.
            </p>
        </div>
    </section>

    <section class="bg-white py-16">
        <div class="mx-auto max-w-6xl px-6 lg:px-8">
            @if($products->isEmpty())
                <div class="rounded-[32px] border border-latte-200 bg-latte-50 px-8 py-12 text-center shadow-soft space-y-4">
                    <span class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-white text-primary text-2xl shadow-soft">
                        <i class="fa-solid fa-burger"></i>
                    </span>
                    <p class="text-lg font-semibold text-cocoa-600">Belum ada produk aktif.</p>
                    <p class="text-sm text-cocoa-400 max-w-2xl mx-auto">
                        Tambahkan menu melalui dashboard admin untuk mulai memamerkan sajian terbaikmu di halaman katalog ini.
                    </p>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($products as $product)
                        <div class="flex h-full flex-col rounded-[32px] border border-latte-200 bg-white p-5 shadow-[0_25px_60px_rgba(15,23,42,0.08)] transition hover:-translate-y-1 hover:shadow-[0_35px_70px_rgba(15,23,42,0.12)]">
                            <div class="relative mb-4 overflow-hidden rounded-3xl bg-latte-100 h-48">
                                <img
                                    src="{{ optional($product->images->first())->path ?? asset('assets/menu-placeholder.jpg') }}"
                                    alt="{{ $product->nama }}"
                                    class="h-full w-full object-cover transition duration-500 hover:scale-105">
                                <span class="absolute right-4 top-4 rounded-full bg-white/90 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.25em] text-primary shadow-soft">
                                    {{ $product->kategori ?? 'Menu' }}
                                </span>
                            </div>

                            <div class="flex items-center gap-1 text-yellow-400 text-sm mb-2">
                                @php $rating = round($product->reviews_avg_rating ?? 0, 1); @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid fa-star {{ $rating >= $i ? '' : 'text-slate-200' }}"></i>
                                @endfor
                                <span class="ml-2 text-xs font-semibold text-cocoa-400">
                                    {{ $rating > 0 ? $rating : 'Baru' }}
                                </span>
                            </div>

            <div class="space-y-2 flex-1">
                <a href="{{ route('produk.show', $product->id) }}" class="block">
                    <h3 class="font-display text-xl text-cocoa-600">
                        {{ $product->nama }}
                    </h3>
                </a>
                <p class="text-sm text-cocoa-400 line-clamp-2">
                    {{ $product->deskripsi_singkat ?? 'Menu favorit dengan bahan segar pilihan.' }}
                </p>
            </div>

            <div class="flex items-center justify-between mt-4">
                <p class="text-xl font-bold text-primary">
                    Rp{{ number_format($product->harga ?? 0, 0, ',', '.') }}
                </p>
                <p class="text-xs text-cocoa-400">
                    {{ $product->reviews_count ?? 0 }} ulasan
                </p>
            </div>

            <div class="mt-5 flex items-center gap-3">
                <a href="{{ route('produk.show', $product->id) }}"
                   class="inline-flex items-center gap-2 rounded-full border border-latte-200 px-4 py-2 text-sm font-semibold text-cocoa-500 hover:border-primary hover:text-primary transition">
                    <i class="fa-regular fa-eye"></i>
                    Detail
                </a>
                <form action="{{ route('customer.cart.add', $product->id) }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-primary/10 text-primary px-4 py-2 text-sm font-semibold hover:bg-primary hover:text-white transition">
                        <i class="fa-solid fa-bag-shopping text-xs"></i>
                        Tambah
                    </button>
                </form>
            </div>
        </div>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection

