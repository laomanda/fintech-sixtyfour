@extends('layouts.landing')

@section('title', 'Masuk Akun | Kantin Rainbow')

@section('content')
    <section class="relative py-24 bg-latte-100">
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute -top-10 right-16 h-40 w-40 rounded-full bg-yellowbrand-soft/60 blur-[120px]"></div>
            <div class="absolute bottom-0 left-8 h-52 w-52 rounded-full bg-primary-soft/50 blur-[150px]"></div>
        </div>

        <div class="mx-auto max-w-5xl px-6 relative z-10">
            <div class="grid gap-10 lg:grid-cols-2 items-center">
                <div class="hidden lg:flex flex-col gap-6 bg-white/80 rounded-[32px] border border-latte-200 shadow-[0_35px_90px_rgba(74,55,40,0.12)] p-10">
                    <span class="text-sm font-semibold tracking-[0.3em] uppercase text-primary">Selamat datang</span>
                    <h1 class="font-display text-4xl text-cocoa-600 leading-tight">
                        Masuk untuk mengelola kantin digitalmu.
                    </h1>
                    <p class="text-cocoa-400 leading-relaxed">
                        Admin dapat membuat menu, mengatur stok, dan memantau laporan.
                        Kasir dapat memproses pesanan dan mencetak struk dengan cepat.
                    </p>
                </div>

                <div class="rounded-[32px] bg-white border border-latte-200 shadow-[0_35px_90px_rgba(74,55,40,0.12)] p-8">
                    <h2 class="text-2xl font-display font-semibold text-cocoa-600 mb-2">Masuk ke dashboard</h2>
                    <p class="text-sm text-cocoa-400 mb-6">Gunakan email dan password yang sudah terdaftar.</p>

                    @if (session('error'))
                        <div class="mb-5 rounded-2xl border border-red-100 bg-red-50/80 px-4 py-3 text-sm text-red-600">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
                        @csrf
                        <div class="space-y-2">
                            <label for="email" class="text-sm font-medium text-cocoa-500">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 text-cocoa-600 focus:border-primary focus:ring-primary"
                                   placeholder="nama@gmail.com" required>
                            @error('email')
                                <p class="text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="password" class="text-sm font-medium text-cocoa-500">Password</label>
                            <input type="password" id="password" name="password"
                                   class="w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-3 text-cocoa-600 focus:border-primary focus:ring-primary"
                                   placeholder="********" required>
                            @error('password')
                                <p class="text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between text-sm text-cocoa-400">
                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="remember" class="rounded border-latte-200 text-primary focus:ring-primary">
                                Ingat saya
                            </label>
                            <span>Butuh bantuan? Hubungi admin.</span>
                        </div>

                        <button type="submit"
                                class="w-full rounded-full bg-primary py-3 text-sm font-semibold text-white shadow-soft hover:bg-primary-dark transition">
                            Masuk Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

