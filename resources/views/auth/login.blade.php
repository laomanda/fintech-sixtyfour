@extends('layouts.landing')

@section('title', 'Masuk Akun | Kantin donaTea')

@section('content')
    <section class="relative py-24 bg-sky-50">
        {{-- bubble lembut --}}
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute -top-10 right-16 h-40 w-40 rounded-full bg-sky-200/50 blur-[120px]"></div>
            <div class="absolute bottom-0 left-8 h-52 w-52 rounded-full bg-pink-200/45 blur-[140px]"></div>
        </div>

        <div class="mx-auto max-w-5xl px-6 relative z-10">
            <div class="grid gap-10 lg:grid-cols-2 items-center">

                {{-- KIRI: Brand + copy, konsisten tanpa gradient --}}
                <div
                    class="hidden lg:flex flex-col gap-6 bg-white/90 rounded-[32px] border border-slate-100 shadow-[0_30px_80px_rgba(15,23,42,0.10)] p-8 lg:p-10">

                    {{-- Brand card --}}
                    <div class="relative overflow-hidden rounded-3xl bg-sky-50 border border-sky-100 p-5">
                        <div class="absolute -top-6 -right-4 h-16 w-16 rounded-full bg-sky-200/60 blur-2xl"></div>
                        <div class="absolute -bottom-6 -left-6 h-20 w-20 rounded-full bg-pink-200/50 blur-2xl"></div>

                        <div class="relative z-10 flex items-center gap-4">
                            <div
                                class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white overflow-hidden">
                                <img src="{{ asset('assets/IconBrandDT.jpeg') }}"
                                     alt="Logo Kantin donaTea"
                                     class="h-14 w-14 object-contain">
                            </div>
                            <div class="text-left">
                                <p class="text-[11px] font-semibold tracking-[0.26em] uppercase text-slate-400">
                                    Kantin Digital
                                </p>
                                <p class="text-lg font-semibold text-slate-900">
                                    <span class="text-lg font-semibold text-pink-500" style="font-family: 'Pacifico','Poppins',cursive;">DonaTea</span> Kantin
                                </p>
                                <p class="text-xs text-slate-500 mt-1">
                                    Fresh drink, happy mood, transaksi cashless.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Headline + deskripsi --}}
                    <div class="space-y-3">
                        <span class="text-xs font-semibold tracking-[0.3em] uppercase text-pink-500">
                            Selamat datang
                        </span>
                        <h1 class="font-semibold text-3xl lg:text-4xl text-slate-900 leading-tight">
                            Masuk untuk mengelola kantin digitalmu.
                        </h1>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Admin dapat mengatur menu, stok, dan laporan transaksi harian.
                            Kasir bisa memproses pesanan dengan cepat dan rapi langsung dari dashboard.
                        </p>
                    </div>
                </div>

                {{-- KANAN: Form login --}}
                <div
                    class="rounded-[32px] bg-white border border-slate-100 shadow-[0_30px_80px_rgba(15,23,42,0.10)] p-8 lg:p-9">
                    <h2 class="text-2xl font-semibold text-slate-900 mb-2">
                        Masuk ke dashboard
                    </h2>
                    <p class="text-sm text-slate-500 mb-6">
                        Gunakan email dan password yang sudah terdaftar oleh pengelola kantin.
                    </p>

                    <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
                        @csrf

                        {{-- Email --}}
                        <div class="space-y-2">
                            <label for="email" class="text-sm font-medium text-slate-700">Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-pink-400 focus:ring-2 focus:ring-pink-300/50"
                                placeholder="nama@gmail.com"
                                required>
                            @error('email')
                                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="space-y-2">
                            <label for="password" class="text-sm font-medium text-slate-700">Password</label>
                            <div class="relative">
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-pink-400 focus:ring-2 focus:ring-pink-300/50 pr-10"
                                    placeholder="********"
                                    required>
                                <button type="button" id="toggle-password" aria-label="Tampilkan kata sandi" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600">
                                    <i class="fa-regular fa-eye" id="toggle-password-icon"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Remember + bantuan --}}
                        <div class="flex items-center justify-between text-sm text-slate-500">
                            <label class="inline-flex items-center gap-2">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    class="rounded border-slate-300 text-pink-500 focus:ring-pink-400">
                                <span>Ingat saya</span>
                            </label>
                            <span class="text-[11px] md:text-xs">
                                Butuh bantuan? Hubungi admin kantin.
                            </span>
                        </div>

                        {{-- Tombol login --}}
                        <button
                            type="submit"
                            class="w-full rounded-full bg-pink-500 py-3 text-sm font-semibold text-white shadow-md hover:bg-pink-600 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                            Masuk Sekarang
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>
@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggle = document.getElementById('toggle-password');
            const input = document.getElementById('password');
            const icon = document.getElementById('toggle-password-icon');
            if (!toggle || !input || !icon) return;

            toggle.addEventListener('click', function() {
                const isHidden = input.getAttribute('type') === 'password';
                input.setAttribute('type', isHidden ? 'text' : 'password');
                // Toggle icon
                if (isHidden) {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                    toggle.setAttribute('aria-label', 'Sembunyikan kata sandi');
                } else {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                    toggle.setAttribute('aria-label', 'Tampilkan kata sandi');
                }
            });
        });
    </script>
@endpush
