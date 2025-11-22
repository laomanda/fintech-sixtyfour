<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman Tidak Ditemukan - DonaTea</title>

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('assets/IconBrandDT.jpeg') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Pacifico&display=swap"
        rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2Pk0v0d2dbkC1QIqvGNy91aau8lMUf6FZpGNrw6dYdS5mWnhKc7k/J+DdQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- Vite (Tailwind + JS minimal) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="min-h-screen bg-slate-50 font-[Poppins,sans-serif] text-slate-700 antialiased flex items-center justify-center px-4">

    <main class="w-full max-w-md">
        {{-- Kartu utama --}}
        <section class="bg-white rounded-2xl shadow-md border border-slate-100 px-6 py-7 md:px-8 md:py-9">
            {{-- Logo + brand --}}
            <div class="flex items-center justify-center gap-3 mb-6">
                <div
                    class="flex items-center justify-center h-12 px-3 ">
                    <img src="{{ asset('assets/IconBrandDT.jpeg') }}" alt="Logo DonaTea"
                        class="h-10 w-auto object-contain">
                </div>
                <div class="text-left">
                    <p class="text-[11px] font-semibold tracking-[0.22em] text-slate-500">
                        DonaTea
                    </p>
                    <p class="text-xs text-pink-500" style="font-family: 'Pacifico', cursive;">
                        Fresh drink, happy mood.
                    </p>
                </div>
            </div>

            {{-- Kode 404 --}}
            <div class="mb-4">
                <p class="text-[11px] font-semibold tracking-[0.25em] uppercase text-slate-400">
                    Error code
                </p>
                <p class="text-5xl font-extrabold text-pink-500 leading-none">
                    404
                </p>
            </div>

            {{-- Judul & deskripsi --}}
            <h1 class="text-base md:text-lg font-semibold text-slate-900 mb-2">
                Halaman tidak ditemukan
            </h1>
            <p class="text-sm text-slate-500 leading-relaxed mb-6">
                Sepertinya alamat yang kamu buka tidak tersedia.
                Coba kembali ke beranda atau balik ke halaman sebelumnya.
            </p>

            {{-- Tombol aksi (pure Tailwind) --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-center">
                {{-- Kembali ke beranda --}}
                <a href="{{ route('home') }}"
                    class="inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-full bg-pink-500 px-6 py-3 text-xs font-semibold text-white shadow-sm hover:bg-pink-600 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                    <i class="fa-solid fa-house"></i>
                    <span>Kembali ke Beranda</span>
                </a>

                {{-- Halaman sebelumnya --}}
                <button type="button" onclick="window.history.back()"
                    class="inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-6 py-3 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-all duration-200">
                    <i class="fa-solid fa-arrow-left-long"></i>
                    <span>Halaman sebelumnya</span>
                </button>
            </div>
        </section>

        <p class="mt-5 text-center text-[11px] text-slate-400">
            &copy; {{ date('Y') }} DonaTea &mdash; Page not found
        </p>
    </main>
</body>

</html>
