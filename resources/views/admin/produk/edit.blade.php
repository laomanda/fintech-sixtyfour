@extends('layouts.app')

@section('title', 'Edit Produk | Kantin donaTea')
@section('page-title', 'Edit Produk')
@section('page-subtitle', 'Perbarui informasi menu')

@section('content')
    <form action="{{ route('admin.produk.update', $product) }}" method="POST" enctype="multipart/form-data"
          class="space-y-6 rounded-3xl border border-latte-200 bg-white p-6 shadow-soft">
        @csrf
        @method('PUT')

        <div class="grid gap-5 md:grid-cols-2">
            <div class="space-y-2">
                <label class="text-sm font-semibold text-cocoa-600">Nama Produk</label>
                <input type="text" name="nama" value="{{ old('nama', $product->nama) }}" required
                       class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-semibold text-cocoa-600">Harga (Rp)</label>
                <input type="number" name="harga" value="{{ old('harga', $product->harga) }}" min="0" required
                       class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-semibold text-cocoa-600">Stok</label>
                <input type="number" name="stok" value="{{ old('stok', $product->stok) }}" min="0" required
                       class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-semibold text-cocoa-600">Status</label>
                <select name="status_aktif"
                        class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
                    <option value="1" {{ old('status_aktif', $product->status_aktif) == 1 ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status_aktif', $product->status_aktif) == 0 ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-semibold text-cocoa-600">Deskripsi Singkat</label>
            <input type="text" name="deskripsi_singkat" value="{{ old('deskripsi_singkat', $product->deskripsi_singkat) }}"
                   class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
        </div>

        <div class="space-y-2">
            <label class="text-sm font-semibold text-cocoa-600">Deskripsi Lengkap</label>
            <textarea name="deskripsi" rows="5"
                      class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">{{ old('deskripsi', $product->deskripsi) }}</textarea>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-semibold text-cocoa-600">Foto Produk (maks 3)</label>
            <input type="file" name="images[]" accept="image/*" multiple
                   class="w-full rounded-2xl border border-dashed border-latte-300 bg-latte-50 px-4 py-6 text-sm text-cocoa-400 focus:border-primary focus:ring-primary">
            <p class="text-xs text-cocoa-400">Upload baru akan menggantikan foto lama.</p>
            <div class="flex gap-3">
                @foreach($product->images as $image)
                    <img src="{{ asset($image->path) }}" alt="{{ $product->nama }}" class="h-20 w-20 rounded-xl object-cover border border-latte-200">
                @endforeach
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.produk.index') }}"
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

