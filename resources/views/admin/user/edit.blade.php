@extends('layouts.app')

@section('title', 'Edit User | Kantin donaTea')
@section('page-title', 'Edit User')
@section('page-subtitle', 'Ubah informasi user')

@section('content')
    <form action="{{ route('admin.user.update', $user) }}" method="POST"
        class="space-y-6 rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft">
        @csrf
        @method('PUT')

        {{-- Header form --}}
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-800">Edit Informasi User</p>
                <p class="text-xs text-slate-500">Ubah data user yang dipilih.</p>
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
                <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required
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
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500"
                    placeholder="Contoh: john@example.com">
                @error('email')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">
                    Password Baru (opsional)
                </label>
                <input type="password" name="password"
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500"
                    placeholder="Kosongkan jika tidak ingin mengubah">
                <p class="text-xs text-slate-500">Biarkan kosong jika tidak ingin mengubah password.</p>
                @error('password')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">
                    Konfirmasi Password Baru
                </label>
                <input type="password" name="password_confirmation"
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500"
                    placeholder="Ulangi password baru">
            </div>

            {{-- Role --}}
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">
                    Role <span class="text-red-500">*</span>
                </label>
                <select name="role" required
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-sky-500 focus:ring-sky-500">
                    <option value="">Pilih Role</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="kasir" {{ old('role', $user->role) === 'kasir' ? 'selected' : '' }}>Kasir</option>
                </select>
                @error('role')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Info tambahan --}}
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
            <p class="text-xs font-semibold text-slate-600 mb-2">Informasi Akun</p>
            <div class="grid gap-2 text-xs text-slate-600 md:grid-cols-2">
                <div>
                    <span class="font-semibold">Dibuat:</span>
                    <span>{{ $user->created_at->format('d M Y H:i') }}</span>
                </div>
                <div>
                    <span class="font-semibold">Terakhir diupdate:</span>
                    <span>{{ $user->updated_at->format('d M Y H:i') }}</span>
                </div>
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
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>
@endsection

