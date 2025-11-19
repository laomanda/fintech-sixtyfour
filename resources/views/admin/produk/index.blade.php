@extends('layouts.app')

@section('title', 'Manajemen Produk | Kantin donaTea')
@section('page-title', 'Manajemen Produk')
@section('page-subtitle', 'Tambah, ubah dan arsipkan menu favorit')

@section('content')
    <div class="rounded-3xl border border-latte-200 bg-white p-6 shadow-soft">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <p class="text-sm text-cocoa-400">Total {{ $produk->total() }} produk aktif.</p>
            </div>
            <a href="{{ route('admin.produk.create') }}"
               class="inline-flex items-center gap-2 rounded-full bg-primary px-4 py-2 text-sm font-semibold text-white shadow-soft">
                <i class="fa-solid fa-plus"></i> Produk baru
            </a>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-latte-200">
            <table class="min-w-full divide-y divide-latte-200 text-sm">
                <thead class="bg-latte-50 text-xs uppercase tracking-[0.2em] text-cocoa-400">
                <tr>
                    <th class="px-4 py-3 text-left">Produk</th>
                    <th class="px-4 py-3 text-right">Harga</th>
                    <th class="px-4 py-3 text-center">Stok</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-latte-100 text-cocoa-600">
                @foreach($produk as $item)
                    <tr class="hover:bg-latte-50/60">
                        <td class="px-4 py-4">
                            <p class="font-semibold">{{ $item->nama }}</p>
                            <p class="text-xs text-cocoa-400 line-clamp-1">{{ $item->deskripsi_singkat }}</p>
                        </td>
                        <td class="px-4 py-4 text-right font-semibold text-primary">
                            Rp{{ number_format($item->harga, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-4 text-center">
                            <span class="rounded-full bg-latte-100 px-3 py-1 text-xs font-semibold text-cocoa-600">
                                {{ $item->stok }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                {{ $item->status_aktif ? 'bg-greenbrand-soft text-greenbrand-DEFAULT' : 'bg-redbrand-soft text-redbrand-DEFAULT' }}">
                                {{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-right">
                            <div class="inline-flex gap-2">
                                <a href="{{ route('admin.produk.edit', $item) }}"
                                   class="rounded-full border border-latte-200 px-3 py-1 text-xs font-semibold text-cocoa-500 hover:border-primary hover:text-primary transition">
                                    Edit
                                </a>
                                <form action="{{ route('admin.produk.destroy', $item) }}" method="POST"
                                      onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-full border border-red-200 px-3 py-1 text-xs font-semibold text-red-500 hover:bg-red-50 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $produk->links() }}
        </div>
    </div>
@endsection

