@extends('layouts.app')

@section('title', 'Detail Transaksi | Kantin donaTea')
@section('page-title', 'Detail Transaksi')
@section('page-subtitle', $transaksi->kode_transaksi ?? $transaksi->id)

@section('content')
    <div class="space-y-6">
        <div class="rounded-3xl border border-latte-200 bg-white p-6 shadow-soft grid gap-4 md:grid-cols-3 text-sm text-cocoa-500">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Pelanggan</p>
                <p class="text-lg font-semibold text-cocoa-600">{{ $transaksi->customer_nama }}</p>
                <p>{{ $transaksi->customer_no_hp }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Kasir</p>
                <p class="text-lg font-semibold text-cocoa-600">{{ $transaksi->kasir->nama ?? '-' }}</p>
                <p>{{ $transaksi->created_at->format('d M Y H:i') }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Metode</p>
                <p class="text-lg font-semibold text-cocoa-600">{{ strtoupper($transaksi->metode_pembayaran) }}</p>
                <p class="text-primary font-display text-2xl">Rp{{ number_format($transaksi->total, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="rounded-3xl border border-latte-200 bg-white p-6 shadow-soft">
            <div class="overflow-x-auto rounded-2xl border border-latte-200">
                <table class="min-w-full divide-y divide-latte-200 text-sm">
                    <thead class="bg-latte-50 text-xs uppercase tracking-[0.2em] text-cocoa-400">
                    <tr>
                        <th class="px-4 py-3 text-left">Produk</th>
                        <th class="px-4 py-3 text-center">Qty</th>
                        <th class="px-4 py-3 text-right">Harga</th>
                        <th class="px-4 py-3 text-right">Subtotal</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-latte-100 text-cocoa-600">
                    @foreach($transaksi->items as $item)
                        <tr>
                            <td class="px-4 py-3">{{ $item->product->nama ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">{{ $item->qty }}</td>
                            <td class="px-4 py-3 text-right">Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-primary font-semibold">
                                Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6 flex justify-end">
                <a href="{{ route('kasir.transaksi.print', $transaksi) }}" target="_blank"
                   class="inline-flex items-center gap-2 rounded-full border border-latte-200 px-5 py-3 text-sm font-semibold text-cocoa-500 hover:border-primary hover:text-primary transition">
                    <i class="fa-solid fa-print"></i> Cetak Struk
                </a>
            </div>
        </div>
    </div>
@endsection

