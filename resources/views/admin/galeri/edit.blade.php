@extends('layouts.app')

@section('title', 'Edit Galeri | Kantin donaTea')
@section('page-title', 'Edit Foto Galeri')
@section('page-subtitle', 'Perbarui detail foto')

@section('content')
    <form action="{{ route('admin.galeri.update', $item) }}" method="POST" enctype="multipart/form-data"
          class="space-y-6 rounded-3xl border border-latte-200 bg-white p-6 shadow-soft">
        @csrf
        @method('PUT')

        <div class="grid gap-5 md:grid-cols-2">
            <div class="space-y-2">
                <label class="text-sm font-semibold text-cocoa-600">Judul</label>
                <input type="text" name="judul" value="{{ old('judul', $item->judul) }}" required
                       class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-semibold text-cocoa-600">Tipe</label>
                <input type="text" name="tipe" value="{{ old('tipe', $item->tipe) }}"
                       class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-semibold text-cocoa-600">Deskripsi Singkat</label>
            <input type="text" name="deskripsi_singkat" value="{{ old('deskripsi_singkat', $item->deskripsi_singkat) }}"
                   class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <div class="space-y-2">
                <label class="text-sm font-semibold text-cocoa-600">Urutan</label>
                <input type="number" name="urutan" value="{{ old('urutan', $item->urutan) }}" min="0"
                       class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-semibold text-cocoa-600">Status</label>
                <select name="is_active"
                        class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
                    <option value="1" {{ old('is_active', $item->is_active) == 1 ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('is_active', $item->is_active) == 0 ? 'selected' : '' }}>Arsip</option>
                </select>
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-semibold text-cocoa-600">Foto</label>
            <input type="file" name="gambar" accept="image/*"
                   class="w-full rounded-2xl border border-dashed border-latte-300 bg-latte-50 px-4 py-6 text-sm text-cocoa-400 focus:border-primary focus:ring-primary">
            <p class="text-xs text-cocoa-400">Biarkan kosong jika tidak ingin mengganti foto.</p>
            <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}" class="h-32 w-32 rounded-2xl object-cover border border-latte-200">
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.galeri.index') }}"
               class="inline-flex items-center gap-2 rounded-full border border-latte-200 px-5 py-3 text-sm font-semibold text-cocoa-500 hover:border-primary hover:text-primary transition">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-primary px-6 py-3 text-sm font-semibold text-white shadow-soft">
                Simpan Perubahan
            </button>
        </div>
    </form>
@endsection

