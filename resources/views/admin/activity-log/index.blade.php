@extends('layouts.app')

@section('title', 'Activity Logs | Kantin donaTea')
@section('page-title', 'Activity Logs')
@section('page-subtitle', 'Audit trail semua aksi penting di sistem')

@section('content')
    <section class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft space-y-5">

        {{-- Header / Meta --}}
        <header class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">
                    Ringkasan Log
                </p>
                <p class="text-sm text-slate-500">
                    Menampilkan histori aktivitas terbaru di aplikasi kantin.
                </p>
            </div>
            <div class="flex flex-wrap gap-2 text-xs text-slate-500">
                <span class="inline-flex items-center gap-2 rounded-full bg-slate-50 px-3 py-1 border border-slate-100">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    <span>Login / Logout</span>
                </span>
                <span class="inline-flex items-center gap-2 rounded-full bg-slate-50 px-3 py-1 border border-slate-100">
                    <span class="h-2 w-2 rounded-full bg-sky-500"></span>
                    <span>Kasir & Transaksi</span>
                </span>
                <span class="inline-flex items-center gap-2 rounded-full bg-slate-50 px-3 py-1 border border-slate-100">
                    <span class="h-2 w-2 rounded-full bg-violet-500"></span>
                    <span>Produk & Stok</span>
                </span>
            </div>
        </header>

        {{-- Tabel Log --}}
        <div class="overflow-x-auto rounded-2xl border border-slate-100">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-[0.20em] text-slate-400">
                    <tr>
                        <th class="px-4 py-3 text-left">Waktu</th>
                        <th class="px-4 py-3 text-left">User</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                        <th class="px-4 py-3 text-left">Detail</th>
                        <th class="px-4 py-3 text-left">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-slate-600">
                    @forelse($logs as $log)
                        @php
                            $aksi = $log->aksi;

                            // mapping warna aksi
                            $aksiColor = match (true) {
                                str_starts_with($aksi, 'login') || str_starts_with($aksi, 'logout') =>
                                    'bg-emerald-50 text-emerald-700 border border-emerald-100',
                                str_starts_with($aksi, 'kasir_') || str_starts_with($aksi, 'transaksi_') =>
                                    'bg-sky-50 text-sky-700 border border-sky-100',
                                str_starts_with($aksi, 'produk') || str_starts_with($aksi, 'stok') =>
                                    'bg-violet-50 text-violet-700 border border-violet-100',
                                str_starts_with($aksi, 'laporan') =>
                                    'bg-amber-50 text-amber-700 border border-amber-100',
                                default =>
                                    'bg-slate-50 text-slate-600 border border-slate-100',
                            };

                            // label lebih rapi (opsional, kalau mau bisa diubah)
                            $aksiLabel = str_replace('_', ' ', $aksi);
                            $aksiLabel = ucwords($aksiLabel);
                        @endphp

                        <tr class="hover:bg-slate-50/80 transition-colors">
                            {{-- Waktu --}}
                            <td class="px-4 py-3 align-top">
                                <p class="font-semibold text-slate-900">
                                    {{ $log->created_at->format('d M Y H:i') }}
                                </p>
                                <p class="text-xs text-slate-400">
                                    {{ $log->created_at->diffForHumans() }}
                                </p>
                            </td>

                            {{-- User --}}
                            <td class="px-4 py-3 align-top">
                                <p class="text-sm font-medium text-slate-800">
                                    {{ $log->user->nama ?? 'Guest' }}
                                </p>
                                @if($log->user?->role)
                                    <p class="text-[11px] text-slate-400 capitalize">
                                        {{ $log->user->role }}
                                    </p>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="px-4 py-3 align-top">
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-[11px] font-semibold {{ $aksiColor }}">
                                    {{ $aksiLabel }}
                                </span>
                            </td>

                            {{-- Detail --}}
                            <td class="px-4 py-3 align-top text-sm text-slate-600">
                                <p class="line-clamp-2 md:line-clamp-3">
                                    {{ $log->deskripsi }}
                                </p>
                            </td>

                            {{-- IP --}}
                            <td class="px-4 py-3 align-top text-xs text-slate-500">
                                <span class="inline-flex items-center rounded-full bg-slate-50 px-3 py-1 border border-slate-100">
                                    {{ $log->ip_address ?? '-' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-sm text-slate-400">
                                Belum ada activity log yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <footer class="flex items-center justify-between gap-3 text-xs text-slate-400">
            <div>
                Menampilkan
                <span class="font-semibold text-slate-600">{{ $logs->firstItem() ?? 0 }}</span>
                –
                <span class="font-semibold text-slate-600">{{ $logs->lastItem() ?? 0 }}</span>
                dari
                <span class="font-semibold text-slate-600">{{ $logs->total() }}</span>
                log
            </div>
            <div>
                {{ $logs->links() }}
            </div>
        </footer>
    </section>
@endsection
