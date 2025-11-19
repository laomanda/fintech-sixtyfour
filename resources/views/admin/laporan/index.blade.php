@extends('layouts.app')

@section('title', 'Laporan Penjualan | Kantin donaTea')
@section('page-title', 'Laporan Penjualan')
@section('page-subtitle', 'Filter transaksi dan unduh ringkasannya')

@section('content')
    <div class="space-y-8">
        <form method="GET" class="rounded-3xl border border-latte-200 bg-white p-6 shadow-soft grid gap-4 md:grid-cols-4">
            <div class="space-y-2">
                <label class="text-xs font-semibold uppercase tracking-[0.3em] text-cocoa-400">Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ $filter['tanggal_mulai'] }}"
                       class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
            </div>
            <div class="space-y-2">
                <label class="text-xs font-semibold uppercase tracking-[0.3em] text-cocoa-400">Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ $filter['tanggal_selesai'] }}"
                       class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
            </div>
            <div class="space-y-2">
                <label class="text-xs font-semibold uppercase tracking-[0.3em] text-cocoa-400">Kasir</label>
                <select name="kasir_id"
                        class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
                    <option value="">Semua kasir</option>
                    @foreach($daftarKasir as $kasir)
                        <option value="{{ $kasir->id }}" {{ $filter['kasir_id'] == $kasir->id ? 'selected' : '' }}>
                            {{ $kasir->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-2">
                <label class="text-xs font-semibold uppercase tracking-[0.3em] text-cocoa-400">Metode</label>
                <select name="metode_pembayaran"
                        class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
                    <option value="">Semua metode</option>
                    <option value="cash" {{ $filter['metode_pembayaran'] === 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="cashless" {{ $filter['metode_pembayaran'] === 'cashless' ? 'selected' : '' }}>Cashless</option>
                </select>
            </div>
            <div class="md:col-span-4 flex gap-3">
                <button class="rounded-full bg-primary px-6 py-3 text-sm font-semibold text-white shadow-soft">Terapkan</button>
                <a href="{{ route('admin.laporan.print', request()->all()) }}" target="_blank"
                   class="inline-flex items-center gap-2 rounded-full border border-latte-200 px-5 py-3 text-sm font-semibold text-cocoa-500 hover:border-primary hover:text-primary transition">
                    <i class="fa-solid fa-print"></i> Cetak PDF
                </a>
            </div>
        </form>

        <div class="grid gap-4 md:grid-cols-2">
            <div class="rounded-3xl border border-latte-200 bg-white p-5 shadow-soft">
                <p class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Transaksi</p>
                <p class="mt-2 text-3xl font-display text-cocoa-600">{{ $totalTransaksi }}</p>
            </div>
            <div class="rounded-3xl border border-latte-200 bg-white p-5 shadow-soft">
                <p class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Omzet</p>
                <p class="mt-2 text-3xl font-display text-primary">Rp{{ number_format($totalOmzet, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="rounded-3xl border border-latte-200 bg-white p-6 shadow-soft">
            <div class="overflow-x-auto rounded-2xl border border-latte-200">
                <table class="min-w-full divide-y divide-latte-200 text-sm">
                    <thead class="bg-latte-50 text-xs uppercase tracking-[0.2em] text-cocoa-400">
                    <tr>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-left">Kasir</th>
                        <th class="px-4 py-3 text-left">Metode</th>
                        <th class="px-4 py-3 text-right">Total</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-latte-100 text-cocoa-600">
                    @forelse($transaksi as $trx)
                        <tr>
                            <td class="px-4 py-4">
                                <p class="font-semibold">{{ $trx->created_at->format('d M Y H:i') }}</p>
                                <p class="text-xs text-cocoa-400">#{{ $trx->kode ?? $trx->id }}</p>
                            </td>
                            <td class="px-4 py-4">{{ $trx->kasir->nama ?? 'Online' }}</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-latte-100 px-3 py-1 text-xs font-semibold text-cocoa-600">
                                    {{ ucfirst($trx->metode_pembayaran ?? '-') }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right font-semibold text-primary">
                                Rp{{ number_format($trx->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-4 text-center text-cocoa-400">Tidak ada data untuk filter ini.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-6">
                {{ $transaksi->appends(request()->all())->links() }}
            </div>
        </div>
    </div>
@endsection

