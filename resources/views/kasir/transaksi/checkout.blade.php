@extends('layouts.app')

@section('title', 'Checkout Kasir | Kantin donaTea')
@section('page-title', 'Checkout Pesanan')
@section('page-subtitle', 'Masukkan data pelanggan sebelum konfirmasi')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[1.7fr,1fr]">
        <div class="space-y-4">
            @foreach($items as $item)
                @php $product = $item->product; @endphp
                <div class="rounded-[28px] border border-latte-200 bg-white p-5 shadow-soft flex items-center gap-4">
                    <div class="h-20 w-20 rounded-2xl overflow-hidden bg-latte-100">
                        <img src="{{ optional($product->images->first())->path ?? asset('assets/menu-placeholder.jpg') }}"
                             alt="{{ $product->nama }}" class="h-full w-full object-cover">
                    </div>
                    <div class="flex-1">
                        <p class="font-display text-lg text-cocoa-600">{{ $product->nama }}</p>
                        <p class="text-xs text-cocoa-400">Rp{{ number_format($item->harga, 0, ',', '.') }} x {{ $item->qty }}</p>
                    </div>
                    <p class="text-lg font-semibold text-primary">
                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                    </p>
                </div>
            @endforeach
        </div>

        <form action="{{ route('kasir.transaksi.store') }}" method="POST"
              class="rounded-[32px] border border-latte-200 bg-white p-6 shadow-soft space-y-4">
            @csrf
            <div class="space-y-2">
                <label class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Nama pelanggan</label>
                <input type="text" name="customer_nama" value="{{ old('customer_nama') }}" required
                       class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
            </div>
            <div class="space-y-2">
                <label class="text-xs uppercase tracking-[0.3em] text-cocoa-400">No HP</label>
                <input type="text" name="customer_no_hp" value="{{ old('customer_no_hp') }}" required
                       class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
            </div>
            <div class="space-y-2">
                <label class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Metode bayar</label>
                <div class="flex gap-3">
                    <label class="flex-1 rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 text-sm font-semibold text-cocoa-600">
                        <input type="radio" name="metode_pembayaran" value="cash" class="mr-2" {{ old('metode_pembayaran') !== 'qris' ? 'checked' : '' }}>
                        Cash
                    </label>
                    <label class="flex-1 rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 text-sm font-semibold text-cocoa-600">
                        <input type="radio" name="metode_pembayaran" value="qris" class="mr-2" {{ old('metode_pembayaran') === 'qris' ? 'checked' : '' }}>
                        QRIS
                    </label>
                </div>
            </div>
            <hr class="border-latte-200">
            <div class="flex items-center justify-between">
                <span class="text-sm text-cocoa-400">Total</span>
                <span class="text-2xl font-display text-primary">
                    Rp{{ number_format($items->sum('subtotal'), 0, ',', '.') }}
                </span>
            </div>
            <button type="submit"
                    class="w-full rounded-full bg-primary px-6 py-3 text-sm font-semibold text-white shadow-soft hover:bg-primary-dark transition">
                Proses Pembayaran
            </button>
        </form>
    </div>
@endsection

