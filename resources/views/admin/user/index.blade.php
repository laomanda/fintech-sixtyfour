@extends('layouts.app')

@section('title', 'Manajemen User | Kantin donaTea')
@section('page-title', 'Manajemen User')
@section('page-subtitle', 'Kelola akun admin dan kasir')

@section('content')
    <div class="space-y-6">

        {{-- TOP: HEADER + AKSI CEPAT --}}
        <div
            class="flex flex-col gap-4 rounded-3xl border border-slate-100 bg-white/95 p-5 shadow-soft md:flex-row md:items-center md:justify-between">
            <div class="space-y-1">
                <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">
                    Daftar User
                </p>
                <p class="text-sm text-slate-600">
                    Total <span class="font-semibold text-slate-800">{{ $totalUsers }}</span> user tercatat di sistem.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.user.create') }}"
                    class="inline-flex items-center gap-2 rounded-full bg-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-soft hover:bg-sky-600 transition-all">
                    <i class="fa-solid fa-plus"></i>
                    <span>User baru</span>
                </a>
            </div>
        </div>

        {{-- STATISTIK KECIL --}}
        <section class="grid gap-4 md:grid-cols-3">
            {{-- Total User --}}
            <article class="rounded-2xl bg-sky-50 border border-sky-100 p-4 shadow-soft flex flex-col gap-2">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-sky-600">
                            Total User
                        </p>
                        <p class="mt-1 text-2xl font-display font-semibold text-slate-900">
                            {{ $totalUsers }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-sky-500 shadow-sm">
                        <i class="fa-solid fa-users text-lg"></i>
                    </div>
                </div>
            </article>

            {{-- Admin --}}
            <article class="rounded-2xl bg-purple-50 border border-purple-100 p-4 shadow-soft flex flex-col gap-2">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-purple-600">
                            Admin
                        </p>
                        <p class="mt-1 text-2xl font-display font-semibold text-slate-900">
                            {{ $totalAdmin }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-purple-500 shadow-sm">
                        <i class="fa-solid fa-user-shield text-lg"></i>
                    </div>
                </div>
            </article>

            {{-- Kasir --}}
            <article class="rounded-2xl bg-emerald-50 border border-emerald-100 p-4 shadow-soft flex flex-col gap-2">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-emerald-600">
                            Kasir
                        </p>
                        <p class="mt-1 text-2xl font-display font-semibold text-slate-900">
                            {{ $totalKasir }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-emerald-500 shadow-sm">
                        <i class="fa-solid fa-cash-register text-lg"></i>
                    </div>
                </div>
            </article>
        </section>

        {{-- FILTER & SEARCH --}}
        <form method="GET" class="rounded-3xl border border-slate-100 bg-white/95 p-5 shadow-soft">
            <div class="grid gap-4 md:grid-cols-3">
                <div class="space-y-2">
                    <label class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-500">
                        Cari User
                    </label>
                    <div class="relative">
                        <input type="text" name="q" value="{{ $q }}"
                            placeholder="Nama atau email"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 pl-9 text-sm text-slate-800 focus:border-primary focus:ring-primary/30">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </span>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-500">
                        Filter Role
                    </label>
                    <select name="role"
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-primary focus:ring-primary/30">
                        <option value="">Semua Role</option>
                        <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="kasir" {{ $role === 'kasir' ? 'selected' : '' }}>Kasir</option>
                    </select>
                </div>

                <div class="flex items-end gap-3">
                    <a href="{{ route('admin.user.index') }}"
                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-3 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        <i class="fa-solid fa-rotate-left text-[11px]"></i>
                        Reset
                    </a>
                    <button
                        class="inline-flex items-center gap-2 rounded-full bg-primary px-6 py-3 text-xs font-semibold text-white shadow-soft hover:bg-primary-dark">
                        <i class="fa-solid fa-filter text-[11px]"></i>
                        Terapkan
                    </button>
                </div>
            </div>
        </form>

        {{-- LIST USER --}}
        <section class="rounded-3xl border border-slate-100 bg-white/95 p-5 shadow-soft">
            @if ($users->isEmpty())
                <div class="flex flex-col items-center justify-center gap-3 py-10 text-center">
                    <span
                        class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-slate-50 text-slate-400 text-2xl shadow-soft">
                        <i class="fa-solid fa-users"></i>
                    </span>
                    <p class="text-sm font-semibold text-slate-800">
                        Belum ada user yang terdaftar.
                    </p>
                    <p class="text-xs text-slate-500 max-w-md">
                        Tambahkan user baru untuk mulai mengelola sistem.
                    </p>
                    <a href="{{ route('admin.user.create') }}"
                        class="mt-2 inline-flex items-center gap-2 rounded-full bg-sky-500 px-4 py-2 text-xs font-semibold text-white shadow-soft hover:bg-sky-600 transition-all">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah user pertama</span>
                    </a>
                </div>
            @else
                <div class="overflow-x-auto rounded-2xl border border-slate-100 bg-slate-50/60">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-[0.2em] text-slate-500">
                            <tr>
                                <th class="px-4 py-3 text-left">Nama</th>
                                <th class="px-4 py-3 text-left">Email</th>
                                <th class="px-4 py-3 text-center">Role</th>
                                <th class="px-4 py-3 text-left">Tanggal Dibuat</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($users as $user)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-4 py-4 align-top">
                                        <p class="text-sm font-semibold text-slate-900">
                                            {{ $user->nama }}
                                        </p>
                                    </td>
                                    <td class="px-4 py-4 align-top">
                                        <p class="text-sm text-slate-600">
                                            {{ $user->email }}
                                        </p>
                                    </td>
                                    <td class="px-4 py-4 align-top text-center">
                                        @php
                                            $roleClass = $user->role === 'admin'
                                                ? 'bg-purple-50 text-purple-600 border-purple-100'
                                                : 'bg-emerald-50 text-emerald-600 border-emerald-100';
                                        @endphp
                                        <span
                                            class="inline-flex items-center gap-1 rounded-full border px-3 py-1 text-[11px] font-semibold {{ $roleClass }}">
                                            @if ($user->role === 'admin')
                                                <i class="fa-solid fa-user-shield text-[10px]"></i> Admin
                                            @else
                                                <i class="fa-solid fa-cash-register text-[10px]"></i> Kasir
                                            @endif
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 align-top text-sm text-slate-600">
                                        {{ $user->created_at->format('d M Y') }}
                                    </td>
                                    <td class="px-4 py-4 align-top text-right">
                                        <div class="inline-flex gap-2">
                                            <a href="{{ route('admin.user.edit', $user) }}"
                                                class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 hover:border-primary hover:text-primary transition">
                                                <i class="fa-solid fa-edit text-[10px]"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.user.destroy', $user) }}" method="POST"
                                                data-confirm="Hapus user ini? Tindakan ini tidak dapat dibatalkan."
                                                data-confirm-title="Hapus User"
                                                data-confirm-text="Ya, Hapus"
                                                data-cancel-text="Batal"
                                                data-confirm-type="danger"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="rounded-full border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-500 hover:bg-red-50 transition">
                                                    <i class="fa-solid fa-trash text-[10px]"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-6">
                    {{ $users->appends(request()->all())->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection

