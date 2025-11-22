@extends('layouts.app')

@section('title', 'Laporan Penjualan | Kantin donaTea')
@section('page-title', 'Laporan Penjualan')
@section('page-subtitle', 'Filter transaksi dan unduh ringkasannya')

@section('content')
    <div class="space-y-8">

        {{-- FILTER BAR --}}
        <section class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft space-y-5">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div class="space-y-1">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">
                        Filter Laporan
                    </p>
                    <p class="text-xs text-slate-500">
                        Pilih rentang tanggal, kasir, dan metode pembayaran untuk melihat ringkasan penjualan.
                    </p>
                </div>
                <div class="hidden text-xs text-slate-400 md:block">
                    <span>Data ditampilkan dalam bentuk tabel dan bisa dicetak sebagai PDF.</span>
                </div>
            </div>

            <form method="GET" class="grid gap-4 md:grid-cols-4 items-end">
                {{-- Tanggal mulai --}}
                <div class="space-y-1.5">
                    <label class="text-[11px] font-semibold uppercase tracking-[0.25em] text-slate-500">
                        Mulai
                    </label>
                    <input type="date" name="tanggal_mulai" value="{{ $filter['tanggal_mulai'] }}"
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800
                                  focus:border-sky-500 focus:ring-sky-500">
                </div>

                {{-- Tanggal selesai --}}
                <div class="space-y-1.5">
                    <label class="text-[11px] font-semibold uppercase tracking-[0.25em] text-slate-500">
                        Selesai
                    </label>
                    <input type="date" name="tanggal_selesai" value="{{ $filter['tanggal_selesai'] }}"
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800
                                  focus:border-sky-500 focus:ring-sky-500">
                </div>

                {{-- Kasir --}}
                <div class="space-y-1.5">
                    <label class="text-[11px] font-semibold uppercase tracking-[0.25em] text-slate-500">
                        Kasir
                    </label>
                    <select name="kasir_id"
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800
                                   focus:border-sky-500 focus:ring-sky-500">
                        <option value="">Semua kasir</option>
                        @foreach ($daftarKasir as $kasir)
                            <option value="{{ $kasir->id }}" {{ $filter['kasir_id'] == $kasir->id ? 'selected' : '' }}>
                                {{ $kasir->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Metode --}}
                <div class="space-y-2">
                    <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Metode</label>
                    <select name="metode_pembayaran"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-sky-500 focus:ring-sky-500">
                        <option value="">Semua metode</option>
                        <option value="cash" {{ $filter['metode_pembayaran'] === 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="qris" {{ $filter['metode_pembayaran'] === 'qris' ? 'selected' : '' }}>QRIS</option>
                    </select>
                </div>                

                {{-- Actions --}}
                <div class="md:col-span-4 flex flex-wrap gap-3 pt-2">
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-full bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white shadow-soft hover:bg-sky-600 transition-all">
                        <i class="fa-solid fa-filter text-xs"></i>
                        <span>Terapkan</span>
                    </button>

                    <a href="{{ route('admin.laporan.index') }}"
                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 hover:border-slate-300 hover:text-slate-800 transition-all">
                        <i class="fa-solid fa-rotate-left text-xs"></i>
                        <span>Reset</span>
                    </a>

                    <a href="{{ route('admin.laporan.print', request()->all()) }}" target="_blank"
                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:border-emerald-400 hover:text-emerald-600 transition-all">
                        <i class="fa-solid fa-print text-xs"></i>
                        <span>Cetak PDF</span>
                    </a>
                </div>
            </form>
        </section>

        {{-- SUMMARY CARDS --}}
<section class="grid gap-4 md:grid-cols-2">
    {{-- Total Transaksi --}}
    <article
        class="relative rounded-3xl border border-sky-100 bg-sky-50/80 p-5 shadow-soft flex flex-col gap-2 overflow-hidden">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-sky-600/90">
                    Total Transaksi
                </p>
                <p class="mt-1 text-3xl font-display font-semibold text-slate-900">
                    {{ $totalTransaksi }}
                </p>
            </div>
            <div
                class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white/80 text-sky-500 shadow-sm">
                <i class="fa-solid fa-receipt text-lg"></i>
            </div>
        </div>

        <p class="mt-1 text-xs text-slate-600">
            Dalam rentang
            <span class="font-medium text-slate-800">
                {{ $filter['tanggal_mulai'] ? \Carbon\Carbon::parse($filter['tanggal_mulai'])->format('d M Y') : '-' }}
                –
                {{ $filter['tanggal_selesai'] ? \Carbon\Carbon::parse($filter['tanggal_selesai'])->format('d M Y') : '-' }}
            </span>
        </p>

        <span class="pointer-events-none absolute inset-x-0 bottom-0 h-1 bg-sky-200/80"></span>
    </article>

    {{-- Total Omzet --}}
    <article
        class="relative rounded-3xl border border-emerald-100 bg-emerald-50/80 p-5 shadow-soft flex flex-col gap-2 overflow-hidden">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-emerald-600/90">
                    Total Omzet
                </p>
                <p class="mt-1 text-3xl font-display font-semibold text-emerald-600">
                    Rp{{ number_format($totalOmzet, 0, ',', '.') }}
                </p>
            </div>
            <div
                class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white/80 text-emerald-500 shadow-sm">
                <i class="fa-solid fa-coins text-lg"></i>
            </div>
        </div>

        <p class="mt-1 text-xs text-slate-600">
            Gunakan tombol
            <span class="font-semibold text-slate-800">Cetak PDF</span>
            untuk arsip & laporan keuangan.
        </p>

        <span class="pointer-events-none absolute inset-x-0 bottom-0 h-1 bg-emerald-200/80"></span>
    </article>
</section>


        {{-- TABLE DATA --}}
        <section class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft space-y-4">
            <div class="flex items-center justify-between gap-3">
                <p class="text-sm font-semibold text-slate-800">
                    Detail transaksi
                </p>
                <p class="text-xs text-slate-400">
                    Menampilkan {{ $transaksi->count() }} dari {{ $transaksi->total() }} transaksi
                </p>
            </div>

            <div class="overflow-x-auto rounded-2xl border border-slate-100">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80 text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-400">
                        <tr>
                            <th class="px-4 py-3 text-left">Tanggal</th>
                            <th class="px-4 py-3 text-left">Kasir</th>
                            <th class="px-4 py-3 text-left">Metode</th>
                            <th class="px-4 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-slate-700">
                        @forelse($transaksi as $trx)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                {{-- Tanggal + kode --}}
                                <td class="px-4 py-3 align-top">
                                    <p class="text-sm font-semibold text-slate-900">
                                        {{ $trx->created_at->format('d M Y H:i') }}
                                    </p>
                                    <p class="text-[11px] text-slate-400">
                                        #{{ $trx->kode ?? $trx->id }}
                                    </p>
                                </td>

                                {{-- Kasir --}}
                                <td class="px-4 py-3 align-top text-sm">
                                    {{ $trx->kasir->nama ?? 'Online' }}
                                </td>

                                {{-- Metode --}}
                                <td class="px-4 py-4">
                                    @php
                                        $method = $trx->metode_pembayaran;
                                
                                        $methodLabel = match ($method) {
                                            'cash' => 'Cash',
                                            'qris' => 'QRIS',
                                            default => ucfirst($method ?? '-'),
                                        };
                                
                                        $methodClass = match ($method) {
                                            'cash' => 'bg-amber-50 text-amber-700 border border-amber-100',
                                            'qris' => 'bg-emerald-50 text-emerald-700 border border-emerald-100',
                                            default => 'bg-slate-50 text-slate-500 border border-slate-100',
                                        };
                                    @endphp
                                
                                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $methodClass }}">
                                        {{ $methodLabel }}
                                    </span>
                                </td>                                

                                {{-- Total --}}
                                <td class="px-4 py-3 align-top text-right">
                                    <p class="text-sm font-semibold text-sky-600">
                                        Rp{{ number_format($trx->total, 0, ',', '.') }}
                                    </p>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-sm text-slate-400">
                                    Tidak ada data untuk filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="pt-2">
                {{ $transaksi->appends(request()->all())->links() }}
            </div>
        </section>
    </div>
@endsection
