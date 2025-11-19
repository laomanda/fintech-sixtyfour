@extends('layouts.app')

@section('title', 'Galeri Landing | Kantin donaTea')
@section('page-title', 'Galeri Landing')
@section('page-subtitle', 'Kelola foto yang tampil pada landing page')

@section('content')
    <div class="rounded-3xl border border-latte-200 bg-white p-6 shadow-soft space-y-6">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <p class="text-sm text-cocoa-400">Tampilkan suasana kantin terbaikmu.</p>
            <a href="{{ route('admin.galeri.create') }}"
               class="inline-flex items-center gap-2 rounded-full bg-primary px-4 py-2 text-sm font-semibold text-white shadow-soft">
                <i class="fa-solid fa-plus"></i> Tambah foto
            </a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($items as $item)
                <div class="rounded-[28px] border border-latte-200 bg-white shadow-soft overflow-hidden flex flex-col">
                    <div class="h-44 bg-latte-100">
                        <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}" class="h-full w-full object-cover">
                    </div>
                    <div class="p-4 flex-1 flex flex-col gap-2">
                        <div class="flex items-center justify-between text-xs uppercase tracking-[0.3em] text-cocoa-400">
                            <span>#{{ $item->urutan }}</span>
                            <span class="{{ $item->is_active ? 'text-greenbrand-DEFAULT' : 'text-redbrand-DEFAULT' }}">
                                {{ $item->is_active ? 'Aktif' : 'Arsip' }}
                            </span>
                        </div>
                        <h3 class="font-semibold text-cocoa-600">{{ $item->judul }}</h3>
                        <p class="text-sm text-cocoa-400 line-clamp-2">{{ $item->deskripsi_singkat }}</p>
                        <div class="mt-auto flex gap-2 pt-2">
                            <a href="{{ route('admin.galeri.edit', $item) }}"
                               class="flex-1 rounded-full border border-latte-200 px-3 py-2 text-xs font-semibold text-cocoa-500 hover:border-primary hover:text-primary transition text-center">
                                Edit
                            </a>
                            <form action="{{ route('admin.galeri.destroy', $item) }}" method="POST"
                                  onsubmit="return confirm('Hapus foto ini?')" class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-full rounded-full border border-red-200 px-3 py-2 text-xs font-semibold text-red-500 hover:bg-red-50 transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div>
            {{ $items->links() }}
        </div>
    </div>
@endsection

