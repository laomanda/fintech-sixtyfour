@extends('layouts.app')

@section('title', 'Pergerakan Stok | Kantin donaTea')
@section('page-title', 'Pergerakan Stok')
@section('page-subtitle', 'Catat penyesuaian stok secara transparan')

@section('content')
    <div class="rounded-3xl border border-latte-200 bg-white p-6 shadow-soft space-y-6">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <p class="text-sm text-cocoa-400">Histori stok terbaru akan muncul pertama kali.</p>
            <a href="{{ route('admin.stok.create') }}"
               class="inline-flex items-center gap-2 rounded-full bg-primary px-4 py-2 text-sm font-semibold text-white shadow-soft">
                <i class="fa-solid fa-plus"></i> Catat pergerakan
            </a>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-latte-200">
            <table class="min-w-full divide-y divide-latte-200 text-sm">
                <thead class="bg-latte-50 text-xs uppercase tracking-[0.2em] text-cocoa-400">
                <tr>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                    <th class="px-4 py-3 text-left">Produk</th>
                    <th class="px-4 py-3 text-center">Tipe</th>
                    <th class="px-4 py-3 text-center">Jumlah</th>
                    <th class="px-4 py-3 text-left">Catatan</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-latte-100 text-cocoa-600">
                @foreach($items as $item)
                    <tr>
                        <td class="px-4 py-4">
                            <p class="font-semibold">{{ $item->created_at->format('d M Y H:i') }}</p>
                            <p class="text-xs text-cocoa-400">{{ $item->user->nama ?? 'Sistem' }}</p>
                        </td>
                        <td class="px-4 py-4">
                            {{ $item->product->nama ?? '-' }}
                        </td>
                        <td class="px-4 py-4 text-center">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                {{ $item->tipe === 'restok' ? 'bg-greenbrand-soft text-greenbrand-DEFAULT' : 'bg-redbrand-soft text-redbrand-DEFAULT' }}">
                                {{ ucfirst($item->tipe) }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-center font-semibold {{ $item->jumlah >= 0 ? 'text-greenbrand-DEFAULT' : 'text-redbrand-DEFAULT' }}">
                            {{ $item->jumlah }}
                        </td>
                        <td class="px-4 py-4 text-sm text-cocoa-500">
                            {{ $item->keterangan ?? '-' }}
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div>
            {{ $items->links() }}
        </div>
    </div>
@endsection

