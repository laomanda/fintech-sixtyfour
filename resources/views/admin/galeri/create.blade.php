@extends('layouts.app')

@section('title', 'Tambah Galeri | Kantin donaTea')
@section('page-title', 'Foto Baru')
@section('page-subtitle', 'Tampilkan dokumentasi terbaik di landing page')

@section('content')
    <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data"
          class="space-y-6 rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft">
        @csrf

        {{-- Header kecil --}}
        <div class="space-y-1">
            <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">
                Form Foto Galeri
            </p>
            <p class="text-xs text-slate-500">
                Isi judul, deskripsi singkat, dan atur posisi tampil di landing page.
            </p>
        </div>

        {{-- Judul & Tipe --}}
        <div class="grid gap-5 md:grid-cols-2">
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">Judul</label>
                <input type="text"
                       name="judul"
                       value="{{ old('judul') }}"
                       required
                       class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800
                              focus:border-sky-500 focus:ring-sky-500">
                @error('judul') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">Tipe</label>
                <input type="text"
                       name="tipe"
                       value="{{ old('tipe') }}"
                       placeholder="event / suasana"
                       class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800
                              focus:border-sky-500 focus:ring-sky-500">
                @error('tipe') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Deskripsi singkat --}}
        <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-700">Deskripsi Singkat</label>
            <input type="text"
                   name="deskripsi_singkat"
                   value="{{ old('deskripsi_singkat') }}"
                   class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800
                          focus:border-sky-500 focus:ring-sky-500">
            @error('deskripsi_singkat') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        {{-- Urutan & Status --}}
        <div class="grid gap-5 md:grid-cols-2">
            <div class="space-y-1.5">
                <label class="text-sm font-semibold text-slate-700">Urutan tampil</label>
                <input type="number"
                       name="urutan"
                       value="{{ old('urutan', 0) }}"
                       min="0"
                       class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800
                              focus:border-sky-500 focus:ring-sky-500">
                <p class="text-[11px] text-slate-400">
                    Angka lebih kecil tampil lebih dulu. Disarankan <span class="font-semibold">unik</span> untuk tiap foto.
                </p>
                @error('urutan') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">Status</label>
                <select name="is_active"
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800
                               focus:border-sky-500 focus:ring-sky-500">
                    <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Arsip</option>
                </select>
                @error('is_active') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Foto + Preview --}}
        <div class="space-y-3">
            <div class="space-y-1.5">
                <label class="text-sm font-semibold text-slate-700">Foto</label>
                <input type="file"
                       name="gambar"
                       accept="image/*"
                       required
                       data-gallery-input
                       class="w-full rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-4 py-6 text-sm text-slate-500
                              file:mr-3 file:rounded-full file:border-0 file:bg-sky-500 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white
                              hover:border-sky-400 focus:border-sky-500 focus:ring-sky-500">
                @error('gambar') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                <p class="text-[11px] text-slate-400">
                    Rekomendasi rasio 4:3 atau 16:9, ukuran maksimal 1–2 MB.
                </p>
            </div>

            {{-- Preview box --}}
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-3 inline-flex items-center gap-3">
                <div
                    class="flex h-20 w-28 items-center justify-center overflow-hidden rounded-xl bg-slate-100 text-slate-300"
                >
                    <img data-gallery-preview class="hidden h-full w-full object-cover" alt="Preview foto galeri">
                    <span data-gallery-placeholder class="text-xs">Preview foto akan muncul di sini</span>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.galeri.index') }}"
               class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-2.5
                      text-sm font-semibold text-slate-600 hover:border-sky-400 hover:text-sky-500 transition-all">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                <span>Batal</span>
            </a>
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-sky-500 px-6 py-2.5 text-sm font-semibold
                           text-white shadow-soft hover:bg-sky-600 transition-all">
                <i class="fa-solid fa-floppy-disk text-xs"></i>
                <span>Simpan Foto</span>
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.querySelector('[data-gallery-input]');
        const img   = document.querySelector('[data-gallery-preview]');
        const ph    = document.querySelector('[data-gallery-placeholder]');

        if (!input || !img || !ph) return;

        input.addEventListener('change', (e) => {
            const file = e.target.files && e.target.files[0];
            if (!file) {
                img.src = '';
                img.classList.add('hidden');
                ph.classList.remove('hidden');
                return;
            }

            const reader = new FileReader();
            reader.onload = (ev) => {
                img.src = ev.target.result;
                img.classList.remove('hidden');
                ph.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush
