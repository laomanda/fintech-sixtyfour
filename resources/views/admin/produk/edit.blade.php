@extends('layouts.app')

@section('title', 'Edit Produk | Kantin donaTea')
@section('page-title', 'Edit Produk')
@section('page-subtitle', 'Perbarui informasi menu yang sudah ada')

@section('content')
    <form action="{{ route('admin.produk.update', $product) }}" method="POST" enctype="multipart/form-data"
        class="space-y-6 rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft">
        @csrf
        @method('PUT')

        {{-- Header form --}}
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-800">Detail Produk</p>
                <p class="text-xs text-slate-500">Sesuaikan nama, harga, stok, dan deskripsinya.</p>
            </div>
            <a href="{{ route('admin.produk.index') }}"
                class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-600 hover:border-sky-400 hover:text-sky-500 transition-all">
                <i class="fa-solid fa-arrow-left-long text-xs"></i>
                <span>Kembali ke daftar</span>
            </a>
        </div>

        {{-- Info utama --}}
        <div class="grid gap-5 md:grid-cols-2">
            {{-- Nama --}}
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">
                    Nama Produk <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama" value="{{ old('nama', $product->nama) }}" required
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500"
                    placeholder="Contoh: Es Teh Lemon Sehat">
                @error('nama')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Harga --}}
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">
                    Harga (Rp) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="harga" value="{{ old('harga', $product->harga) }}" min="0" required
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500"
                    placeholder="Contoh: 8000">
                @error('harga')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Stok --}}
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">
                    Stok <span class="text-red-500">*</span>
                </label>
                <input type="number" name="stok" value="{{ old('stok', $product->stok) }}" min="0" required
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500"
                    placeholder="Jumlah unit tersedia">
                @error('stok')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status --}}
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">
                    Status
                </label>
                <select name="status_aktif"
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500">
                    <option value="1" {{ old('status_aktif', $product->status_aktif) == 1 ? 'selected' : '' }}>Aktif
                    </option>
                    <option value="0" {{ old('status_aktif', $product->status_aktif) == 0 ? 'selected' : '' }}>Nonaktif
                    </option>
                </select>
                @error('status_aktif')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Deskripsi singkat --}}
        <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-700">
                Deskripsi Singkat
            </label>
            <input type="text" name="deskripsi_singkat"
                value="{{ old('deskripsi_singkat', $product->deskripsi_singkat) }}"
                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500"
                placeholder="Kalimat pendek yang muncul di kartu produk">
            @error('deskripsi_singkat')
                <p class="text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Deskripsi lengkap --}}
        <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-700">
                Deskripsi Lengkap
            </label>
            <textarea name="deskripsi" rows="5"
                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500"
                placeholder="Penjelasan detail bahan, ukuran porsi, catatan alergi, dll.">{{ old('deskripsi', $product->deskripsi) }}</textarea>
            @error('deskripsi')
                <p class="text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Foto produk --}}
        <div class="space-y-3">
            <label class="text-sm font-semibold text-slate-700">
                Foto Produk (maks. 3)
            </label>

            {{-- Input file + area upload --}}
            <div
                class="w-full rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-4 py-6 text-sm text-slate-500">
                <input type="file" name="images[]" accept="image/*" multiple data-image-input="product-images"
                    class="w-full text-xs text-slate-500
                   file:mr-3 file:rounded-full file:border-0
                   file:bg-sky-500 file:px-4 file:py-2
                   file:text-xs file:font-semibold file:text-white
                   hover:file:bg-sky-600">
                <p class="mt-2 text-xs text-slate-400">
                    Upload baru akan <span class="font-semibold text-slate-600">menggantikan</span> foto lama.
                    Gunakan rasio persegi atau 4:5 agar rapi di kartu produk.
                </p>
            </div>

            {{-- Preview gambar baru yang dipilih di input (sebelum disimpan) --}}
            <div class="mt-2">
                <p class="text-[11px] font-semibold text-slate-500 mb-1">
                    Preview foto baru (belum tersimpan)
                </p>
                <div class="flex flex-wrap gap-3" data-image-preview="product-images"></div>
            </div>

            {{-- Foto lama yang sudah tersimpan --}}
            @if ($product->images->count())
                <div class="space-y-2 mt-2">
                    <p class="text-[11px] font-semibold text-slate-500">
                        Foto saat ini di sistem
                    </p>
                    <div class="flex flex-wrap gap-3">
                        @foreach ($product->images as $image)
                            @php
                                $rawPath = $image->path;
                                $thumb = $rawPath ? asset($rawPath) : asset('assets/menu-placeholder.jpg');
                            @endphp
                            <div class="h-20 w-20 overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                                <img src="{{ $thumb }}" alt="{{ $product->nama }}"
                                    class="h-full w-full object-cover">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @error('images.*')
                <p class="text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Actions --}}
        <div class="flex flex-wrap gap-3 pt-2">
            <a href="{{ route('admin.produk.index') }}"
                class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 hover:border-sky-400 hover:text-sky-500 transition-all">
                <i class="fa-solid fa-arrow-left-long text-xs"></i>
                <span>Batal</span>
            </a>
            <button type="submit"
                class="inline-flex items-center gap-2 rounded-full bg-sky-500 px-6 py-2.5 text-sm font-semibold text-white shadow-soft hover:bg-sky-600 transition-all">
                <i class="fa-solid fa-floppy-disk text-xs"></i>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>
@endsection
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Support beberapa input kalau nanti ada form lain
        document.querySelectorAll('[data-image-input]').forEach(function (input) {
            const key = input.getAttribute('data-image-input');
            const preview = document.querySelector('[data-image-preview="' + key + '"]');
            if (!preview) return;

            input.addEventListener('change', function (e) {
                const files = Array.from(e.target.files || []);
                preview.innerHTML = '';

                if (!files.length) return;

                files.slice(0, 3).forEach(function (file) {
                    if (!file.type.startsWith('image/')) return;

                    const reader = new FileReader();
                    reader.onload = function (event) {
                        const wrapper = document.createElement('div');
                        wrapper.className =
                            'h-20 w-20 overflow-hidden rounded-xl border border-slate-200 bg-slate-100';

                        const img = document.createElement('img');
                        img.src = event.target.result;
                        img.alt = file.name;
                        img.className = 'h-full w-full object-cover';

                        wrapper.appendChild(img);
                        preview.appendChild(wrapper);
                    };
                    reader.readAsDataURL(file);
                });
            });
        });
    });
</script>
@endpush
