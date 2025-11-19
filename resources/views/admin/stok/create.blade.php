@extends('layouts.app')

@section('title', 'Catat Pergerakan Stok | Kantin donaTea')
@section('page-title', 'Pergerakan Stok Baru')
@section('page-subtitle', 'Pastikan stok fisik dan sistem selalu sinkron')

@section('content')
    <form action="{{ route('admin.stok.store') }}" method="POST"
          class="space-y-6 rounded-3xl border border-latte-200 bg-white p-6 shadow-soft">
        @csrf

        <div class="space-y-2">
            <label class="text-sm font-semibold text-cocoa-600">Produk</label>
            <select name="product_id" required
                    class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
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
            <div class="space-y-2">
                <label class="text-sm font-semibold text-cocoa-600">Tipe Pergerakan</label>
                <select name="tipe" required
                        class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
                    <option value="restok" {{ old('tipe') === 'restok' ? 'selected' : '' }}>Restok (+)</option>
                    <option value="koreksi" {{ old('tipe') === 'koreksi' ? 'selected' : '' }}>Koreksi (-)</option>
                    <option value="retur" {{ old('tipe') === 'retur' ? 'selected' : '' }}>Retur (-)</option>
                </select>
                @error('tipe') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-semibold text-cocoa-600">Jumlah</label>
                <input type="number" name="jumlah" value="{{ old('jumlah') }}" min="1" required
                       class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">
                @error('jumlah') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-semibold text-cocoa-600">Keterangan</label>
            <textarea name="keterangan" rows="4"
                      class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 focus:border-primary focus:ring-primary">{{ old('keterangan') }}</textarea>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.stok.index') }}"
               class="inline-flex items-center gap-2 rounded-full border border-latte-200 px-5 py-3 text-sm font-semibold text-cocoa-500 hover:border-primary hover:text-primary transition">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-primary px-6 py-3 text-sm font-semibold text-white shadow-soft">
                Simpan Catatan
            </button>
        </div>
    </form>
@endsection

