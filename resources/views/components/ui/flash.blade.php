@php
    // Kumpulin semua kemungkinan flash message
    $flashes = [];

    foreach (['success', 'error', 'info', 'warning'] as $type) {
        if (session($type)) {
            $flashes[] = [
                'type'    => $type,
                'message' => session($type),
            ];
        }
    }

    // Kalau mau pakai custom key (mis. 'flash') berbentuk ['type' => 'success','message' => '...']
    if (session('flash') && is_array(session('flash'))) {
        $flashes[] = session('flash');
    }

    $colorMap = [
        'success' => [
            'bg'    => 'bg-emerald-50',
            'border'=> 'border-emerald-200',
            'text'  => 'text-emerald-800',
            'iconBg'=> 'bg-emerald-500/10',
            'icon'  => 'fa-circle-check',
        ],
        'error' => [
            'bg'    => 'bg-red-50',
            'border'=> 'border-red-200',
            'text'  => 'text-red-800',
            'iconBg'=> 'bg-red-500/10',
            'icon'  => 'fa-circle-exclamation',
        ],
        'warning' => [
            'bg'    => 'bg-amber-50',
            'border'=> 'border-amber-200',
            'text'  => 'text-amber-800',
            'iconBg'=> 'bg-amber-500/10',
            'icon'  => 'fa-triangle-exclamation',
        ],
        'info' => [
            'bg'    => 'bg-sky-50',
            'border'=> 'border-sky-200',
            'text'  => 'text-sky-800',
            'iconBg'=> 'bg-sky-500/10',
            'icon'  => 'fa-circle-info',
        ],
    ];
@endphp

@if (count($flashes))
    <div
        class="fixed z-50 bottom-4 right-0 w-full flex justify-end px-4 sm:px-6 pointer-events-none">
        <div class="w-full max-w-sm space-y-2 pointer-events-auto">

            @foreach ($flashes as $flash)
                @php
                    $type = $flash['type'] ?? 'info';
                    $config = $colorMap[$type] ?? $colorMap['info'];
                @endphp

                <div
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition:enter="transform ease-out duration-200"
                    x-transition:enter-start="translate-y-2 opacity-0 scale-95"
                    x-transition:enter-end="translate-y-0 opacity-100 scale-100"
                    x-transition:leave="transform ease-in duration-150"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    x-init="setTimeout(() => show = false, 3800)"
                    class="relative rounded-2xl border {{ $config['border'] }} {{ $config['bg'] }}
                           shadow-soft px-4 py-3 flex items-start gap-3 text-sm">

                    {{-- icon --}}
                    <div class="mt-0.5">
                        <div class="w-7 h-7 rounded-full {{ $config['iconBg'] }} grid place-items-center">
                            <i class="fa-solid {{ $config['icon'] }} text-xs {{ $config['text'] }}"></i>
                        </div>
                    </div>

                    {{-- text --}}
                    <div class="flex-1 min-w-0">
                        @if ($type === 'success')
                            <p class="text-xs font-semibold {{ $config['text'] }} mb-0.5">Berhasil</p>
                        @elseif ($type === 'error')
                            <p class="text-xs font-semibold {{ $config['text'] }} mb-0.5">Terjadi Kesalahan</p>
                        @elseif ($type === 'warning')
                            <p class="text-xs font-semibold {{ $config['text'] }} mb-0.5">Perhatian</p>
                        @else
                            <p class="text-xs font-semibold {{ $config['text'] }} mb-0.5">Info</p>
                        @endif

                        <p class="text-xs {{ $config['text'] }} leading-relaxed">
                            {{ $flash['message'] }}
                        </p>
                    </div>

                    {{-- close --}}
                    <button
                        type="button"
                        class="ml-1 mt-0.5 text-slate-400 hover:text-slate-600 transition text-xs"
                        @click="show = false">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endforeach
        </div>
    </div>
@endif
