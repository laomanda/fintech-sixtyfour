@props([
    'icon' => null,
    'label',
    'href' => '#',
    'active' => false,
])

@php
    // Logika Class:
    // 1. Base: Layout dasar, font, dan transisi.
    // 2. Active: Background tipis (primary/10), teks warna primary, ada shadow halus.
    // 3. Inactive: Teks abu-abu, saat hover background jadi abu tipis dan geser ke kanan dikit.
    $classes = $active
        ? 'bg-primary/10 text-primary font-semibold shadow-sm translate-x-1'
        : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 hover:translate-x-1 transition-all duration-300 ease-in-out';
@endphp

<a href="{{ $href }}" class="group relative flex items-center gap-3 px-4 py-3 rounded-xl text-sm mb-1 {{ $classes }}">

    {{-- Aksen Garis di Kiri (Hanya muncul saat Active) --}}
    @if($active)
        <span class="absolute left-0 top-1/2 -translate-y-1/2 h-8 w-1 rounded-r-full bg-primary"></span>
    @endif

    {{-- Icon dengan lebar tetap agar teks sejajar rapi --}}
    @if ($icon)
        <span class="flex w-6 justify-center items-center text-lg transition-colors duration-300 {{ $active ? 'text-primary' : 'text-slate-400 group-hover:text-primary' }}">
            <i class="fa-solid {{ $icon }}"></i>
        </span>
    @endif

    <span class="tracking-wide">{{ $label }}</span>
</a>
