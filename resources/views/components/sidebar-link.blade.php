@props([
    'icon' => null,
    'label',
    'href' => '#',
    'active' => false,
    'badge' => null,
])

@php
    $baseClasses = 'menu-slide group relative flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-medium transition-all duration-200';
    
    $activeClasses = $active
        ? 'bg-secondary-100 text-gray-500 shadow-md'
        : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900';
@endphp

<a href="{{ $href }}" class="{{ $baseClasses }} {{ $activeClasses }}">

    {{-- Circle Icon Indicator (Apple Style) --}}
    @if ($icon)
        <span class="relative flex h-9 w-9 flex-shrink-0 items-center justify-center">
            {{-- Background Circle --}}
            <span class="absolute inset-0 rounded-full transition-all duration-200
                {{ $active 
                    ? 'bg-pink-500 shadow-lg shadow-pink-500/50' 
                    : 'bg-slate-100 group-hover:bg-pink-50' }}">
            </span>
            
            {{-- Icon --}}
            <i class="fa-solid {{ $icon }} relative text-base transition-all duration-200
                {{ $active 
                    ? 'text-white' 
                    : 'text-slate-500 group-hover:text-pink-500' }}"></i>
        </span>
    @endif

    {{-- Label --}}
    <span class="flex-1 truncate text-[13px] font-semibold tracking-wide transition-colors duration-200">
        {{ $label }}
    </span>

    {{-- Badge (Optional) --}}
    @if ($badge)
        <span class="flex h-6 min-w-[24px] items-center justify-center rounded-full px-2 text-[10px] font-bold transition-all duration-200
            {{ $active 
                ? 'bg-white text-slate-900' 
                : 'bg-slate-100 text-slate-600 group-hover:bg-pink-500 group-hover:text-white' }}">
            {{ $badge }}
        </span>
    @endif

    {{-- Arrow Indicator --}}
    <i class="fa-solid text-[10px] transition-all duration-200
        {{ $active 
            ? 'text-white/70' 
            : 'text-slate-300 group-hover:text-pink-400' }}"></i>
</a>