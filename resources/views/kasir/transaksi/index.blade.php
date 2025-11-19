@extends('layouts.app')

@section('title', 'Riwayat Transaksi | Kantin donaTea')
@section('page-title', 'Riwayat Transaksi')
@section('page-subtitle', 'Filter transaksi yang pernah kamu proses')

@section('content')
    <div class="space-y-6">
        <form method="GET" class="rounded-3xl border border-latte-200 bg-white p-6 shadow-soft grid gap-4 md:grid-cols-3">
            <div class="space-y-2">
                <label class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ $tanggal_mulai }}"
                       class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
            </div>
            <div class="space-y-2">
                <label class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ $tanggal_selesai }}"
                       class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
            </div>
            <div class="flex items-end">
                <button class="rounded-full bg-primary px-6 py-3 text-sm font-semibold text-white shadow-soft">Filter</button>
            </div>
        </form>

        <div class="rounded-3xl border border-latte-200 bg-white p-6 shadow-soft">
            <div class="overflow-x-auto rounded-2xl border border-latte-200">
                <table class="min-w-full divide-y divide-latte-200 text-sm">
                    <thead class="bg-latte-50 text-xs uppercase tracking-[0.2em] text-cocoa-400">
                    <tr>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Pembeli</th>
                        <th class="px-4 py-3 text-left">Pembayaran</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-latte-100 text-cocoa-600">
                    @forelse($transaksi as $trx)
                        <tr>
                            <td class="px-4 py-4">{{ $trx->created_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-4 font-semibold">{{ $trx->kode_transaksi ?? $trx->id }}</td>
                            <td class="px-4 py-4">
                                <p class="font-semibold">{{ $trx->customer_nama }}</p>
                                <p class="text-xs text-cocoa-400">{{ $trx->customer_no_hp }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-latte-100 px-3 py-1 text-xs font-semibold text-cocoa-600">
                                    {{ strtoupper($trx->metode_pembayaran) }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right font-semibold text-primary">
                                Rp{{ number_format($trx->total, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4 text-right">
                                <div class="inline-flex gap-2">
                                    <a href="{{ route('kasir.transaksi.show', $trx) }}"
                                       class="rounded-full border border-latte-200 px-3 py-1 text-xs font-semibold text-cocoa-500 hover:border-primary hover:text-primary transition">
                                        Detail
                                    </a>
                                    <a href="{{ route('kasir.transaksi.print', $trx) }}" target="_blank"
                                       class="rounded-full border border-latte-200 px-3 py-1 text-xs font-semibold text-cocoa-500 hover:border-primary hover:text-primary transition">
                                        Cetak
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-4 text-center text-cocoa-400">Belum ada transaksi.</td>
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

