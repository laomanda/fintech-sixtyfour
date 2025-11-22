@extends('layouts.app')

@section('title', 'Galeri Landing | Kantin donaTea')
@section('page-title', 'Galeri Landing')
@section('page-subtitle', 'Kelola foto yang tampil pada landing page')

@section('content')
    <section class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft space-y-6">
        {{-- Header + tombol tambah --}}
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div class="space-y-1">
                <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">
                    Foto Galeri
                </p>
                <p class="text-sm text-slate-500">
                    Total {{ $items->total() }} foto terdokumentasi untuk landing page.
                </p>
            </div>
            <a href="{{ route('admin.galeri.create') }}"
               class="inline-flex items-center gap-2 rounded-full bg-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-soft hover:bg-sky-600 transition-all">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Tambah foto</span>
            </a>
        </div>

        {{-- Grid cards --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($items as $item)
                <article class="flex flex-col overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-soft">
                    {{-- Foto --}}
                    <div class="h-44 bg-slate-100">
                        <img src="{{ asset($item->gambar) }}"
                             alt="{{ $item->judul }}"
                             class="h-full w-full object-cover">
                    </div>

                    {{-- Content --}}
                    <div class="flex flex-1 flex-col gap-3 p-4">
                        {{-- Top meta --}}
                        <div class="flex items-center justify-between text-[11px] uppercase tracking-[0.25em]">
                            <span class="text-slate-400">#{{ $item->urutan }}</span>
                            @if($item->is_active)
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-3 py-1 text-[10px] font-semibold text-emerald-600 border border-emerald-100">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-slate-50 px-3 py-1 text-[10px] font-semibold text-slate-500 border border-slate-200">
                                    Arsip
                                </span>
                            @endif
                        </div>

                        <div class="space-y-1">
                            <h3 class="text-sm font-semibold text-slate-900 line-clamp-1">
                                {{ $item->judul }}
                            </h3>
                            <p class="text-[11px] font-medium uppercase tracking-[0.18em] text-slate-400">
                                {{ $item->tipe ?: 'Umum' }}
                            </p>
                            <p class="text-sm text-slate-600 line-clamp-2">
                                {{ $item->deskripsi_singkat ?: 'Belum ada deskripsi singkat.' }}
                            </p>
                        </div>

                        {{-- Actions --}}
                        <div class="mt-auto flex gap-2 pt-2">
                            <a href="{{ route('admin.galeri.edit', $item) }}"
                               class="flex-1 rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-semibold
                                      text-slate-600 hover:border-sky-400 hover:text-sky-500 transition-all text-center">
                                Edit
                            </a>
                            <form action="{{ route('admin.galeri.destroy', $item) }}"
                                  method="POST"
                                  class="flex-1"
                                  data-confirm="Hapus foto ini dari galeri?"
                                  data-confirm-title="Hapus Foto"
                                  data-confirm-text="Ya, Hapus"
                                  data-cancel-text="Batal"
                                  data-confirm-type="danger">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-full rounded-full border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold
                                               text-rose-600 hover:bg-rose-100 transition-all">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full">
                    <div class="mx-auto flex max-w-xl flex-col items-center gap-4 rounded-3xl border border-slate-100 bg-slate-50 px-6 py-10 text-center shadow-soft">
                        <span class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-white text-slate-300 shadow-soft">
                            <i class="fa-solid fa-camera text-xl"></i>
                        </span>
                        <p class="text-sm font-semibold text-slate-800">
                            Belum ada foto galeri yang ditambahkan.
                        </p>
                        <p class="text-sm text-slate-500">
                            Tambahkan dokumentasi suasana kantin atau event sekolah agar landing page terasa lebih hidup.
                        </p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="pt-2">
            {{ $items->links() }}
        </div>
    </section>
@endsection
