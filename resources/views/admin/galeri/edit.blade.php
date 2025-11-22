@extends('layouts.app')

@section('title', 'Edit Galeri | Kantin donaTea')
@section('page-title', 'Edit Foto Galeri')
@section('page-subtitle', 'Perbarui detail foto dan status tampilnya')

@section('content')
    <form action="{{ route('admin.galeri.update', $item) }}" method="POST" enctype="multipart/form-data"
          class="space-y-6 rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft">
        @csrf
        @method('PUT')

        {{-- Header kecil --}}
        <div class="space-y-1">
            <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">
                Edit Foto Galeri
            </p>
            <p class="text-xs text-slate-500">
                Perbarui judul, deskripsi, urutan, atau ganti foto jika diperlukan.
            </p>
        </div>

        {{-- Judul & Tipe --}}
        <div class="grid gap-5 md:grid-cols-2">
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">Judul</label>
                <input type="text"
                       name="judul"
                       value="{{ old('judul', $item->judul) }}"
                       required
                       class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800
                              focus:border-sky-500 focus:ring-sky-500">
                @error('judul') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">Tipe</label>
                <input type="text"
                       name="tipe"
                       value="{{ old('tipe', $item->tipe) }}"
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
                   value="{{ old('deskripsi_singkat', $item->deskripsi_singkat) }}"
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
                       value="{{ old('urutan', $item->urutan) }}"
                       min="0"
                       class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800
                              focus:border-sky-500 focus:ring-sky-500">
                <p class="text-[11px] text-slate-400">
                    Usahakan angka <span class="font-semibold">tidak sama</span> dengan foto lain agar urutan jelas.
                </p>
                @error('urutan') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">Status</label>
                <select name="is_active"
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800
                               focus:border-sky-500 focus:ring-sky-500">
                    <option value="1" {{ old('is_active', $item->is_active) == 1 ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('is_active', $item->is_active) == 0 ? 'selected' : '' }}>Arsip</option>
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
                       data-gallery-input
                       class="w-full rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-4 py-6 text-sm text-slate-500
                              file:mr-3 file:rounded-full file:border-0 file:bg-sky-500 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white
                              hover:border-sky-400 focus:border-sky-500 focus:ring-sky-500">
                <p class="text-[11px] text-slate-400">
                    Biarkan kosong jika tidak ingin mengganti foto.
                </p>
                @error('gambar') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Preview box --}}
            @php
                $currentImage = asset($item->gambar);
            @endphp
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-3 inline-flex items-center gap-3">
                <div
                    class="flex h-20 w-28 items-center justify-center overflow-hidden rounded-xl bg-slate-100 text-slate-300"
                >
                    <img data-gallery-preview
                         src="{{ $currentImage }}"
                         data-original="{{ $currentImage }}"
                         class="h-full w-full object-cover"
                         alt="Preview foto galeri">
                </div>
                <div class="space-y-1">
                    <p class="text-xs font-semibold text-slate-700">
                        Preview Foto
                    </p>
                    <p class="text-[11px] text-slate-500">
                        Saat memilih file baru, preview akan berubah otomatis.
                    </p>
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
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.querySelector('[data-gallery-input]');
        const img   = document.querySelector('[data-gallery-preview]');

        if (!input || !img) return;

        const original = img.dataset.original || '';

        input.addEventListener('change', (e) => {
            const file = e.target.files && e.target.files[0];
            if (!file) {
                if (original) img.src = original;
                return;
            }

            const reader = new FileReader();
            reader.onload = (ev) => {
                img.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush
