@extends('layouts.app')

@section('title', 'Tambah User | Kantin donaTea')
@section('page-title', 'User Baru')
@section('page-subtitle', 'Tambahkan akun admin atau kasir baru')

@section('content')
    <form action="{{ route('admin.user.store') }}" method="POST"
        class="space-y-6 rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft">
        @csrf

        {{-- Header form --}}
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-800">Informasi User Baru</p>
                <p class="text-xs text-slate-500">Lengkapi data user yang akan ditambahkan.</p>
            </div>
            <a href="{{ route('admin.user.index') }}"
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
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama" value="{{ old('nama') }}" required
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500"
                    placeholder="Contoh: John Doe">
                @error('nama')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">
                    Email <span class="text-red-500">*</span>
                </label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500"
                    placeholder="Contoh: john@example.com">
                @error('email')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">
                    Password <span class="text-red-500">*</span>
                </label>
                <input type="password" name="password" required
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500"
                    placeholder="Minimal 6 karakter">
                @error('password')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">
                    Konfirmasi Password <span class="text-red-500">*</span>
                </label>
                <input type="password" name="password_confirmation" required
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500"
                    placeholder="Ulangi password">
            </div>

            {{-- Role --}}
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">
                    Role <span class="text-red-500">*</span>
                </label>
                <select name="role" required
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500">
                    <option value="">Pilih Role</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="kasir" {{ old('role') === 'kasir' ? 'selected' : '' }}>Kasir</option>
                </select>
                @error('role')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-wrap gap-3 pt-2">
            <a href="{{ route('admin.user.index') }}"
                class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 hover:border-sky-400 hover:text-sky-500 transition-all">
                <i class="fa-solid fa-arrow-left-long text-xs"></i>
                <span>Batal</span>
            </a>
            <button type="submit"
                class="inline-flex items-center gap-2 rounded-full bg-emerald-500 px-6 py-2.5 text-sm font-semibold text-white shadow-soft hover:bg-emerald-600 transition-all">
                <i class="fa-solid fa-check text-xs"></i>
                <span>Simpan User</span>
            </button>
        </div>
    </form>
@endsection

