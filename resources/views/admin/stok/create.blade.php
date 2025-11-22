@extends('layouts.app')

@section('title', 'Catat Pergerakan Stok | Kantin donaTea')
@section('page-title', 'Pergerakan Stok Baru')
@section('page-subtitle', 'Pastikan stok fisik dan sistem selalu sinkron')

@section('content')
    <form action="{{ route('admin.stok.store') }}" method="POST"
          class="space-y-6 rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft">
        @csrf

        {{-- Header kecil --}}
        <div class="flex flex-col gap-1 mb-2">
            <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">
                Form Pergerakan Stok
            </p>
            <p class="text-xs text-slate-500">
                Gunakan untuk mencatat restok, koreksi selisih, atau retur produk.
            </p>
        </div>

        {{-- Produk --}}
        <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-700">
                Produk
                <span class="text-red-500">*</span>
            </label>
            <select name="product_id" required
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700
                           focus:border-sky-500 focus:ring-sky-500">
                <option value="">Pilih produk</option>
                @foreach($produk as $p)
                    <option value="{{ $p->id }}" {{ old('product_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->nama }} (stok: {{ $p->stok }})
                    </option>
                @endforeach
            </select>
            @error('product_id') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            {{-- Tipe pergerakan --}}
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">
                    Tipe Pergerakan
                    <span class="text-red-500">*</span>
                </label>
                <select name="tipe" required
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700
                               focus:border-sky-500 focus:ring-sky-500">
                    <option value="restok" {{ old('tipe') === 'restok' ? 'selected' : '' }}>
                        Restok (+) • tambah stok baru
                    </option>
                    <option value="koreksi" {{ old('tipe') === 'koreksi' ? 'selected' : '' }}>
                        Koreksi (-) • selisih stok fisik
                    </option>
                    <option value="retur" {{ old('tipe') === 'retur' ? 'selected' : '' }}>
                        Retur (-) • barang rusak / dikembalikan
                    </option>
                </select>
                @error('tipe') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Jumlah --}}
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">
                    Jumlah
                    <span class="text-red-500">*</span>
                </label>
                <input type="number"
                       name="jumlah"
                       value="{{ old('jumlah') }}"
                       min="1"
                       required
                       class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700
                              focus:border-sky-500 focus:ring-sky-500">
                <p class="text-[11px] text-slate-400 mt-1">
                    Masukkan angka positif. Sistem akan mengatur (+/-) sesuai tipe pergerakan.
                </p>
                @error('jumlah') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Keterangan --}}
        <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-700">
                Keterangan
            </label>
            <textarea name="keterangan"
                      rows="4"
                      class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700
                             focus:border-sky-500 focus:ring-sky-500"
                      placeholder="Contoh: Restok dari supplier A, koreksi karena stok fisik berbeda, retur karena kemasan rusak, dll.">{{ old('keterangan') }}</textarea>
        </div>

        {{-- Actions --}}
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.stok.index') }}"
               class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-2.5
                      text-sm font-semibold text-slate-600 hover:border-sky-400 hover:text-sky-500 transition-all">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                <span>Kembali</span>
            </a>
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-sky-500 px-6 py-2.5 text-sm font-semibold
                           text-white shadow-soft hover:bg-sky-600 transition-all">
                <i class="fa-solid fa-floppy-disk text-xs"></i>
                <span>Simpan Catatan</span>
            </button>
        </div>
    </form>
@endsection
