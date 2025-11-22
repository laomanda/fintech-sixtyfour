@extends('layouts.app')

@section('title', 'Pergerakan Stok | Kantin donaTea')
@section('page-title', 'Pergerakan Stok')
@section('page-subtitle', 'Catat penyesuaian stok secara transparan')

@section('content')
    <section class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft space-y-6">
        {{-- Header + aksi cepat --}}
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div class="space-y-1">
                <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">
                    Histori Stok
                </p>
                <p class="text-sm text-slate-500">
                    Total {{ $items->total() }} catatan pergerakan tercatat di sistem.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.stok.create') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-sky-500 px-4 py-2 text-sm font-semibold
                          text-white shadow-soft hover:bg-sky-600 transition-all">
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span>Catat pergerakan</span>
                </a>
            </div>
        </div>

        {{-- Tabel histori --}}
        <div class="overflow-x-auto rounded-2xl border border-slate-100">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-[0.20em] text-slate-400">
                    <tr>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-left">Produk</th>
                        <th class="px-4 py-3 text-center">Tipe</th>
                        <th class="px-4 py-3 text-center">Jumlah</th>
                        <th class="px-4 py-3 text-left">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-slate-700">
                    @forelse($items as $item)
                        @php
                            $isPlus = $item->tipe === 'restok';
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            {{-- Tanggal + user --}}
                            <td class="px-4 py-4 align-top">
                                <p class="text-sm font-semibold text-slate-800">
                                    {{ $item->created_at->format('d M Y H:i') }}
                                </p>
                                <p class="text-[11px] text-slate-400 mt-1">
                                    {{ $item->user->nama ?? 'Sistem' }}
                                </p>
                            </td>

                            {{-- Produk --}}
                            <td class="px-4 py-4 align-top">
                                <p class="text-sm font-medium text-slate-800">
                                    {{ $item->product->nama ?? '-' }}
                                </p>
                            </td>

                            {{-- Tipe --}}
                            <td class="px-4 py-4 text-center align-top">
                                <span
                                    class="inline-flex items-center justify-center rounded-full px-3 py-1 text-[11px] font-semibold
                                    {{ $isPlus
                                        ? 'bg-emerald-50 text-emerald-600 border border-emerald-100'
                                        : 'bg-rose-50 text-rose-600 border border-rose-100' }}">
                                    @if($item->tipe === 'restok')
                                        <i class="fa-solid fa-arrow-trend-up mr-1"></i>
                                    @else
                                        <i class="fa-solid fa-arrow-trend-down mr-1"></i>
                                    @endif
                                    {{ ucfirst($item->tipe) }}
                                </span>
                            </td>

                            {{-- Jumlah --}}
                            <td class="px-4 py-4 text-center align-top">
                                <span class="text-sm font-semibold
                                    {{ $item->jumlah >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $item->jumlah }}
                                </span>
                            </td>

                            {{-- Keterangan --}}
                            <td class="px-4 py-4 align-top">
                                <p class="text-sm text-slate-600">
                                    {{ $item->keterangan ?? '-' }}
                                </p>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center">
                                <div class="mx-auto max-w-md space-y-3">
                                    <div
                                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-50 text-slate-300">
                                        <i class="fa-solid fa-box-open text-lg"></i>
                                    </div>
                                    <p class="text-sm font-semibold text-slate-800">
                                        Belum ada catatan pergerakan stok.
                                    </p>
                                    <p class="text-sm text-slate-500">
                                        Mulai dengan mencatat restok pertama agar histori stok tercatat dengan rapi.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="pt-2">
            {{ $items->links() }}
        </div>
    </section>
@endsection
