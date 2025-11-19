@extends('layouts.app')

@section('title', 'Dashboard Kasir | Kantin donaTea')
@section('page-title', 'Dashboard Kasir')
@section('page-subtitle', 'Pantau performa harianmu')

@section('content')
    <div class="space-y-8">
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-latte-200 bg-white p-4 shadow-soft">
                <p class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Kasir</p>
                <p class="mt-3 text-2xl font-display text-cocoa-600">{{ $kasir->nama }}</p>
                <p class="text-xs text-cocoa-400">{{ $kasir->email }}</p>
            </div>

            <div class="rounded-2xl border border-latte-200 bg-white p-4 shadow-soft">
                <p class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Transaksi hari ini</p>
                <p class="mt-3 text-3xl font-display text-cocoa-600">{{ $jumlahTransaksiHariIni }}</p>
                <p class="text-xs text-cocoa-400">Sukses diproses</p>
            </div>

            <div class="rounded-2xl border border-latte-200 bg-white p-4 shadow-soft">
                <p class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Omzet hari ini</p>
                <p class="mt-3 text-3xl font-display text-primary">Rp{{ number_format($omzetHariIni, 0, ',', '.') }}</p>
                <p class="text-xs text-cocoa-400">Semua metode</p>
            </div>

            <div class="rounded-2xl border border-latte-200 bg-white p-4 shadow-soft">
                <p class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Shortcut</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="{{ route('kasir.cart.index') }}" class="rounded-full border border-latte-200 px-3 py-1 text-xs font-semibold text-cocoa-500 hover:border-primary hover:text-primary transition">Cart</a>
                    <a href="{{ route('kasir.transaksi.create') }}" class="rounded-full border border-latte-200 px-3 py-1 text-xs font-semibold text-cocoa-500 hover:border-primary hover:text-primary transition">Checkout</a>
                    <a href="{{ route('kasir.transaksi.index') }}" class="rounded-full border border-latte-200 px-3 py-1 text-xs font-semibold text-cocoa-500 hover:border-primary hover:text-primary transition">Riwayat</a>
                </div>
            </div>
        </div>

        <div class="rounded-3xl border border-latte-200 bg-white p-6 shadow-soft">
            <div class="flex items-center justify-between mb-4">
                <p class="text-xs uppercase tracking-[0.3em] text-primary">Transaksi Terbaru</p>
                <a href="{{ route('kasir.transaksi.index') }}" class="text-xs text-primary hover:underline">Lihat semua</a>
            </div>
            <div class="space-y-3">
                @forelse($transaksiTerbaru as $trx)
                    <div class="rounded-2xl border border-latte-200 px-4 py-3 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-cocoa-600">#{{ $trx->kode_transaksi ?? $trx->id }}</p>
                            <p class="text-xs text-cocoa-400">{{ $trx->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-primary">Rp{{ number_format($trx->total, 0, ',', '.') }}</p>
                            <p class="text-xs text-cocoa-400 uppercase tracking-[0.3em]">{{ $trx->metode_pembayaran }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-cocoa-400">Belum ada transaksi.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

