@extends('layouts.app')

@section('title', 'Cart Kasir | Kantin donaTea')
@section('page-title', 'Cart Kasir')
@section('page-subtitle', 'Rakit pesanan pelanggan dengan cepat')

@section('content')
    @php
        $totalItems = $items->sum('qty');
        $totalHarga = $items->sum('subtotal');
    @endphp

    <div class="space-y-6">
        {{-- Quick Add --}}
        <div class="rounded-3xl border border-latte-200 bg-white p-6 shadow-soft">
            <form action="{{ route('kasir.cart.add', 0) }}" method="POST" class="grid gap-4 md:grid-cols-[2fr,1fr,auto] items-end" id="kasir-add-form">
                @csrf
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-cocoa-600">Pilih Produk</label>
                    <select id="kasir-product-select"
                            class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
                        <option value="">-- pilih produk --</option>
                        @foreach($produk as $p)
                            <option value="{{ $p->id }}" data-route="{{ route('kasir.cart.add', $p->id) }}">
                                {{ $p->nama }} — Rp{{ number_format($p->harga, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-cocoa-600">Jumlah</label>
                    <input type="number" name="qty" value="1" min="1" required
                           class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
                </div>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-full bg-primary px-6 py-3 text-sm font-semibold text-white shadow-soft">
                    <i class="fa-solid fa-plus"></i> Tambah
                </button>
            </form>
        </div>

        <div class="grid gap-6 lg:grid-cols-[2fr,1fr]">
            {{-- Items --}}
            <div class="space-y-4">
                @forelse($items as $item)
                    @php $product = $item->product; @endphp
                    <div class="rounded-[28px] border border-latte-200 bg-white p-5 shadow-soft flex flex-col gap-4">
                        <div class="flex gap-4">
                            <div class="h-20 w-20 rounded-2xl overflow-hidden bg-latte-100">
                                <img src="{{ optional($product->images->first())->path ?? asset('assets/menu-placeholder.jpg') }}"
                                     alt="{{ $product->nama }}" class="h-full w-full object-cover">
                            </div>
                            <div class="flex-1">
                                <p class="font-display text-xl text-cocoa-600">{{ $product->nama }}</p>
                                <p class="text-sm text-cocoa-400">{{ $product->deskripsi_singkat }}</p>
                            </div>
                            <form action="{{ route('kasir.cart.item.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus item ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-600">
                                    <i class="fa-solid fa-circle-xmark text-lg"></i>
                                </button>
                            </form>
                        </div>

                        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                            <form action="{{ route('kasir.cart.item.update', $item) }}" method="POST" class="inline-flex items-center gap-3">
                                @csrf
                                @method('PATCH')
                                <span class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Qty</span>
                                <div class="flex items-center rounded-full border border-latte-200 bg-latte-50">
                                    <button type="button" class="px-3 text-cocoa-500 font-semibold qty-minus">-</button>
                                    <input type="number" name="qty" value="{{ $item->qty }}" min="0"
                                           class="w-14 border-0 bg-transparent text-center text-cocoa-600 font-semibold focus:ring-0 qty-input">
                                    <button type="button" class="px-3 text-cocoa-500 font-semibold qty-plus">+</button>
                                </div>
                            </form>
                            <div class="text-right">
                                <p class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Subtotal</p>
                                <p class="text-xl font-bold text-primary">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-[32px] border border-latte-200 bg-latte-50 px-6 py-10 text-center text-cocoa-400">
                        Belum ada item. Tambahkan produk di atas untuk mulai memproses pesanan.
                    </div>
                @endforelse
            </div>

            {{-- Summary --}}
            <div class="rounded-[32px] border border-latte-200 bg-white p-6 shadow-soft space-y-4">
                <div class="space-y-2">
                    <p class="text-xs uppercase tracking-[0.3em] text-primary">Ringkasan</p>
                    <h2 class="font-display text-2xl text-cocoa-600">Total</h2>
                </div>
                <div class="flex items-center justify-between text-sm text-cocoa-500">
                    <span>{{ $totalItems }} item</span>
                    <span>Rp{{ number_format($totalHarga, 0, ',', '.') }}</span>
                </div>
                <form action="{{ route('kasir.cart.clear') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full rounded-full border border-latte-200 px-5 py-3 text-sm font-semibold text-cocoa-500 hover:border-red-300 hover:text-red-500 transition"
                            {{ $items->isEmpty() ? 'disabled' : '' }}>
                        Kosongkan Cart
                    </button>
                </form>
                <a href="{{ route('kasir.transaksi.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-full bg-primary px-5 py-3 text-sm font-semibold text-white shadow-soft hover:bg-primary-dark transition w-full {{ $items->isEmpty() ? 'pointer-events-none opacity-50' : '' }}">
                    Lanjutkan Checkout
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const select = document.getElementById('kasir-product-select')
        const form = document.getElementById('kasir-add-form')
        if (select && form) {
            select.addEventListener('change', () => {
                const route = select.selectedOptions[0]?.dataset.route
                if (route) {
                    form.action = route
                }
            })
        }

        document.querySelectorAll('.qty-minus').forEach(btn => {
            btn.addEventListener('click', () => {
                const input = btn.parentElement.querySelector('.qty-input')
                input.stepDown()
                input.form.submit()
            })
        })
        document.querySelectorAll('.qty-plus').forEach(btn => {
            btn.addEventListener('click', () => {
                const input = btn.parentElement.querySelector('.qty-input')
                input.stepUp()
                input.form.submit()
            })
        })
    })
</script>
@endpush

