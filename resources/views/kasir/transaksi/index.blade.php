@extends('layouts.app')

@section('title', 'Riwayat Transaksi | Kantin donaTea')
@section('page-title', 'Riwayat Transaksi')
@section('page-subtitle', 'Filter transaksi yang pernah kamu proses')

@section('content')
    <div class="space-y-8">

        {{-- FILTER BAR --}}
        <form method="GET"
              class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft grid gap-4 md:grid-cols-4">
            {{-- Tanggal mulai --}}
            <div class="space-y-2">
                <label class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-500">
                    Tanggal Mulai
                </label>
                <input type="date" name="tanggal_mulai" value="{{ $tanggal_mulai }}"
                       class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-primary focus:ring-primary/30">
            </div>

            {{-- Tanggal selesai --}}
            <div class="space-y-2">
                <label class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-500">
                    Tanggal Selesai
                </label>
                <input type="date" name="tanggal_selesai" value="{{ $tanggal_selesai }}"
                       class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-primary focus:ring-primary/30">
            </div>

            {{-- Metode bayar --}}
            <div class="space-y-2">
                <label class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-500">
                    Metode
                </label>
                <select name="metode_pembayaran"
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-primary focus:ring-primary/30">
                    <option value="">Semua</option>
                    <option value="cash" {{ ($metode_pembayaran ?? '') === 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="qris" {{ ($metode_pembayaran ?? '') === 'qris' ? 'selected' : '' }}>QRIS</option>
                </select>
            </div>

            {{-- Pencarian kode / nama --}}
            <div class="space-y-2">
                <label class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-500">
                    Cari
                </label>
                <div class="relative">
                    <input type="text" name="q" value="{{ $q ?? '' }}"
                           placeholder="Kode / nama pembeli"
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 pl-9 text-sm text-slate-800 focus:border-primary focus:ring-primary/30">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                </div>
            </div>

            {{-- Tombol --}}
            <div class="md:col-span-4 flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('kasir.transaksi.index') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    <i class="fa-solid fa-rotate-left text-[11px]"></i>
                    Reset
                </a>
                <button
                    class="inline-flex items-center gap-2 rounded-full bg-primary px-6 py-2.5 text-xs font-semibold text-white shadow-soft hover:bg-primary-dark">
                    <i class="fa-solid fa-filter text-[11px]"></i>
                    Terapkan Filter
                </button>
            </div>
        </form>

        {{-- SUMMARY CARDS --}}
        <section class="grid gap-4 md:grid-cols-3">
            {{-- Total transaksi --}}
            <article
                class="rounded-3xl border border-sky-100 bg-sky-50/70 p-5 shadow-soft flex flex-col gap-2">
                <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-sky-600">
                    Total Transaksi
                </p>
                <p class="text-3xl font-display font-semibold text-slate-900">
                    {{ $totalTransaksi }}
                </p>
                <p class="text-xs text-slate-600">
                    Dalam rentang
                    <span class="font-semibold text-slate-800">
                        {{ \Carbon\Carbon::parse($tanggal_mulai)->format('d M Y') }}
                        –
                        {{ \Carbon\Carbon::parse($tanggal_selesai)->format('d M Y') }}
                    </span>
                </p>
            </article>

            {{-- Total omzet --}}
            <article
                class="rounded-3xl border border-emerald-100 bg-emerald-50/70 p-5 shadow-soft flex flex-col gap-2">
                <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-emerald-600">
                    Total Omzet
                </p>
                <p class="text-3xl font-display font-semibold text-emerald-700">
                    Rp{{ number_format($totalOmzet, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-600">
                    Rata-rata / transaksi:
                    <span class="font-semibold text-slate-800">
                        Rp{{ $totalTransaksi > 0 ? number_format($totalOmzet / $totalTransaksi, 0, ',', '.') : 0 }}
                    </span>
                </p>
            </article>

            {{-- Breakdown metode --}}
            <article
                class="rounded-3xl border border-indigo-100 bg-indigo-50/70 p-5 shadow-soft flex flex-col gap-3">
                <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-indigo-600">
                    Metode Pembayaran
                </p>
                <div class="space-y-2 text-xs text-slate-700">
                    <div class="flex items-center justify-between rounded-2xl bg-white/60 px-3 py-2">
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 text-[11px]">
                                <i class="fa-solid fa-money-bill-1-wave"></i>
                            </span>
                            <span class="font-semibold">Cash</span>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold">
                                Rp{{ number_format($totalCash, 0, ',', '.') }}
                            </p>
                            <p class="text-[11px] text-slate-500">
                                {{ $totalOmzet > 0 ? number_format($totalCash / max($totalOmzet,1) * 100, 1) : 0 }}%
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between rounded-2xl bg-white/60 px-3 py-2">
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-sky-50 text-sky-600 text-[11px]">
                                <i class="fa-solid fa-qrcode"></i>
                            </span>
                            <span class="font-semibold">QRIS</span>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold">
                                Rp{{ number_format($totalQris, 0, ',', '.') }}
                            </p>
                            <p class="text-[11px] text-slate-500">
                                {{ $totalOmzet > 0 ? number_format($totalQris / max($totalOmzet,1) * 100, 1) : 0 }}%
                            </p>
                        </div>
                    </div>
                </div>
            </article>
        </section>

        {{-- TABEL RIWAYAT --}}
        <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft">
            <div class="overflow-x-auto rounded-2xl border border-slate-100 bg-slate-50/60">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-[0.2em] text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Pembeli</th>
                        <th class="px-4 py-3 text-left">Pembayaran</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($transaksi as $trx)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-4 py-4 align-top text-sm text-slate-600">
                                <p class="font-medium text-slate-900">
                                    {{ $trx->created_at->format('d M Y') }}
                                </p>
                                <p class="text-[11px] text-slate-400">
                                    {{ $trx->created_at->format('H:i') }} WIB
                                </p>
                            </td>
                            <td class="px-4 py-4 align-top font-semibold text-slate-900">
                                #{{ $trx->kode_transaksi ?? $trx->id }}
                            </td>
                            <td class="px-4 py-4 align-top">
                                <p class="text-sm font-semibold text-slate-900">
                                    {{ $trx->customer_nama ?? 'Tanpa nama' }}
                                </p>
                                @if($trx->customer_no_hp)
                                    <p class="text-[11px] text-slate-500">
                                        {{ $trx->customer_no_hp }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-4 py-4 align-top">
                                @php
                                    $method = strtolower($trx->metode_pembayaran);
                                    $badgeClass = $method === 'qris'
                                        ? 'bg-sky-50 text-sky-600 border-sky-100'
                                        : 'bg-amber-50 text-amber-600 border-amber-100';
                                @endphp
                                <span class="inline-flex items-center gap-1 rounded-full border px-3 py-1 text-[11px] font-semibold {{ $badgeClass }}">
                                    @if($method === 'qris')
                                        <i class="fa-solid fa-qrcode text-[10px]"></i> QRIS
                                    @else
                                        <i class="fa-solid fa-money-bill-1-wave text-[10px]"></i> Cash
                                    @endif
                                </span>
                            </td>
                            <td class="px-4 py-4 align-top text-right">
                                <p class="text-sm font-semibold text-emerald-600">
                                    Rp{{ number_format($trx->total, 0, ',', '.') }}
                                </p>
                            </td>
                            <td class="px-4 py-4 align-top text-right">
                                <div class="inline-flex gap-2">
                                    <a href="{{ route('kasir.transaksi.show', $trx) }}"
                                       class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 hover:border-primary hover:text-primary transition">
                                        Detail
                                    </a>
                                    <a href="{{ route('kasir.transaksi.print', $trx) }}"
                                       target="_blank"
                                       class="rounded-full border border-slate-200 bg-slate-800 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-900 transition">
                                        Cetak
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-sm text-slate-500">
                                Belum ada transaksi untuk filter ini.
                            </td>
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
