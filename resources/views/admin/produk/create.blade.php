@extends('layouts.app')

@section('title', 'Tambah Produk | Kantin donaTea')
@section('page-title', 'Produk Baru')
@section('page-subtitle', 'Lengkapi informasi menu yang ingin ditambahkan')

@section('content')
    <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data"
        class="space-y-6 rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft">
        @csrf

        {{-- Header form --}}
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-800">Informasi Produk Baru</p>
                <p class="text-xs text-slate-500">Minimal isi nama, harga, stok, dan status.</p>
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
                <input type="text" name="nama" value="{{ old('nama') }}" required
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500"
                    placeholder="Contoh: Nasi Ayam Geprek">
                @error('nama')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Harga --}}
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">
                    Harga (Rp) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="harga" value="{{ old('harga') }}" min="0" required
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500"
                    placeholder="Contoh: 12000">
                @error('harga')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Stok --}}
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">
                    Stok <span class="text-red-500">*</span>
                </label>
                <input type="number" name="stok" value="{{ old('stok') }}" min="0" required
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500"
                    placeholder="Jumlah unit awal">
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
                    <option value="1" {{ old('status_aktif', 1) == 1 ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status_aktif') == 0 ? 'selected' : '' }}>Nonaktif</option>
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
            <input type="text" name="deskripsi_singkat" value="{{ old('deskripsi_singkat') }}"
                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500"
                placeholder="Contoh: Paket hemat untuk jam istirahat pertama">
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
                placeholder="Tambahkan detail bahan, porsi, catatan alergi, dll.">{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <p class="text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Foto produk --}}
        <div class="space-y-2">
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
                    Rekomendasi: ukuran minimal 800×800px, rasio persegi. Maksimal 3 foto per produk.
                </p>
            </div>

            {{-- Preview gambar baru yang baru dipilih --}}
            <div class="mt-3 flex flex-wrap gap-3" data-image-preview="product-images"></div>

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
                class="inline-flex items-center gap-2 rounded-full bg-emerald-500 px-6 py-2.5 text-sm font-semibold text-white shadow-soft hover:bg-emerald-600 transition-all">
                <i class="fa-solid fa-check text-xs"></i>
                <span>Simpan Produk</span>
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

