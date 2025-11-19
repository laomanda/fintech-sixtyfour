<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman Tidak Ditemukan - Kantin Rainbow</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    {{-- Tailwind --}}
    @vite(['resources/css/app.css'])
</head>
<body class="relative flex min-h-screen w-full items-center justify-center overflow-hidden bg-shell font-sans text-slate-600 antialiased">

    {{-- 1. BACKGROUND DECORATION (Blobs) --}}
    <div class="absolute top-0 left-0 -translate-x-1/2 -translate-y-1/2 h-96 w-96 rounded-full bg-primary/20 blur-[100px]"></div>
    <div class="absolute bottom-0 right-0 translate-x-1/2 translate-y-1/2 h-96 w-96 rounded-full bg-secondary/20 blur-[100px]"></div>

    {{-- 2. MAIN CONTENT CARD --}}
    <div class="relative z-10 mx-4 w-full max-w-lg text-center">

        {{-- Glass Effect Container --}}
        <div class="rounded-[2.5rem] bg-white/60 backdrop-blur-xl border border-white/50 p-10 shadow-soft md:p-16">

            {{-- Icon Animasi --}}
            <div class="mb-6 animate-bounce">
                <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-red-100 text-redbrand shadow-sm">
                    <i class="fa-solid fa-cookie-bite text-5xl"></i>
                </div>
            </div>

            {{-- Typography --}}
            <h1 class="mb-2 font-display text-8xl font-bold text-primary">
                404
            </h1>

            <h2 class="mb-4 text-2xl font-bold text-slate-800">
                Yah, Makanannya Habis?
            </h2>

            <p class="mb-8 text-slate-500 leading-relaxed">
                Maaf, halaman yang kamu cari sepertinya sudah "dimakan" atau memang tidak tersedia di menu kami.
            </p>

            {{-- Action Buttons --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:justify-center">
                {{-- Tombol Kembali --}}
                <a href="{{ route('home') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary px-6 py-3 text-sm font-bold text-white shadow-lg shadow-primary/30 transition-all hover:bg-primary-dark hover:-translate-y-1">
                    <i class="fa-solid fa-house"></i>
                    Kembali ke Beranda
                </a>

                {{-- Tombol Bantuan (Optional) --}}
                <a href="#" onclick="history.back()"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-6 py-3 text-sm font-bold text-slate-600 shadow-sm border border-slate-200 transition-all hover:bg-slate-50 hover:text-primary">
                    <i class="fa-solid fa-arrow-left"></i>
                    Balik Aja deh
                </a>
            </div>

        </div>

        {{-- Footer Kecil --}}
        <p class="mt-8 text-xs text-slate-400">
            &copy; {{ date('Y') }} Kantin Rainbow. Error Code: 404
        </p>
    </div>

</body>
</html>
