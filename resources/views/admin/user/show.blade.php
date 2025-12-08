@extends('layouts.app')

@section('title', 'Detail User | Kantin donaTea')
@section('page-title', 'Detail User')
@section('page-subtitle', 'Informasi lengkap user')

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex flex-col gap-4 rounded-3xl border border-slate-100 bg-white/95 p-5 shadow-soft md:flex-row md:items-center md:justify-between">
            <div class="space-y-1">
                <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">
                    Informasi User
                </p>
                <p class="text-sm text-slate-600">
                    Detail lengkap user: <span class="font-semibold text-slate-800">{{ $user->nama }}</span>
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.user.edit', $user) }}"
                    class="inline-flex items-center gap-2 rounded-full bg-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-soft hover:bg-sky-600 transition-all">
                    <i class="fa-solid fa-edit"></i>
                    <span>Edit User</span>
                </a>
                <a href="{{ route('admin.user.index') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-600 hover:border-sky-400 hover:text-sky-500 transition-all">
                    <i class="fa-solid fa-arrow-left-long text-xs"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        {{-- Info User --}}
        <div class="grid gap-6 md:grid-cols-2">
            {{-- Data Dasar --}}
            <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft">
                <h3 class="mb-4 text-sm font-semibold text-slate-800">Data Dasar</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">Nama</p>
                        <p class="mt-1 text-base font-semibold text-slate-900">{{ $user->nama }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">Email</p>
                        <p class="mt-1 text-base text-slate-700">{{ $user->email }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">Role</p>
                        @php
                            $roleClass = $user->role === 'admin'
                                ? 'bg-purple-50 text-purple-600 border-purple-100'
                                : 'bg-emerald-50 text-emerald-600 border-emerald-100';
                        @endphp
                        <span class="mt-1 inline-flex items-center gap-1 rounded-full border px-3 py-1 text-sm font-semibold {{ $roleClass }}">
                            @if ($user->role === 'admin')
                                <i class="fa-solid fa-user-shield text-xs"></i> Admin
                            @else
                                <i class="fa-solid fa-cash-register text-xs"></i> Kasir
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            {{-- Statistik --}}
            <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft">
                <h3 class="mb-4 text-sm font-semibold text-slate-800">Statistik</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">Total Transaksi</p>
                        <p class="mt-1 text-2xl font-semibold text-slate-900">{{ $user->transactions->count() }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">Aktivitas Log</p>
                        <p class="mt-1 text-2xl font-semibold text-slate-900">{{ $user->activityLogs->count() }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-400">Dibuat</p>
                        <p class="mt-1 text-sm text-slate-700">{{ $user->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

