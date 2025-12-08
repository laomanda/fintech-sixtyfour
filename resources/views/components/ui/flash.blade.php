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

    // Custom key (mis. 'flash') berbentuk ['type' => 'success','message' => '...']
    if (session('flash') && is_array(session('flash'))) {
        $flashes[] = session('flash');
    }

    $colorMap = [
        'success' => [
            'bg'        => 'bg-white',
            'border'    => 'border-emerald-200/60',
            'text'      => 'text-slate-700',
            'iconBg'    => 'bg-emerald-500',
            'iconColor' => 'text-white',
            'icon'      => 'fa-check',
            'titleText' => 'text-emerald-700',
            'shadow'    => 'shadow-emerald-100/50',
        ],
        'error' => [
            'bg'        => 'bg-white',
            'border'    => 'border-red-200/60',
            'text'      => 'text-slate-700',
            'iconBg'    => 'bg-red-500',
            'iconColor' => 'text-white',
            'icon'      => 'fa-xmark',
            'titleText' => 'text-red-700',
            'shadow'    => 'shadow-red-100/50',
        ],
        'warning' => [
            'bg'        => 'bg-white',
            'border'    => 'border-amber-200/60',
            'text'      => 'text-slate-700',
            'iconBg'    => 'bg-amber-500',
            'iconColor' => 'text-white',
            'icon'      => 'fa-exclamation',
            'titleText' => 'text-amber-700',
            'shadow'    => 'shadow-amber-100/50',
        ],
        'info' => [
            'bg'        => 'bg-white',
            'border'    => 'border-blue-200/60',
            'text'      => 'text-slate-700',
            'iconBg'    => 'bg-blue-500',
            'iconColor' => 'text-white',
            'icon'      => 'fa-info',
            'titleText' => 'text-blue-700',
            'shadow'    => 'shadow-blue-100/50',
        ],
    ];
@endphp

@if (count($flashes))
    <div class="fixed z-50 bottom-4 right-4 w-full max-w-[calc(100vw-2rem)] sm:max-w-md pointer-events-none">
        <div class="space-y-3 pointer-events-auto">

            @foreach ($flashes as $flash)
                @php
                    $type   = $flash['type'] ?? 'info';
                    $config = $colorMap[$type] ?? $colorMap['info'];
                @endphp

                <div
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition:enter="transform ease-out duration-300"
                    x-transition:enter-start="translate-x-full opacity-0"
                    x-transition:enter-end="translate-x-0 opacity-100"
                    x-transition:leave="transform ease-in duration-200"
                    x-transition:leave-start="translate-x-0 opacity-100"
                    x-transition:leave-end="translate-x-full opacity-0"
                    x-init="setTimeout(() => show = false, 4500)"
                    class="relative {{ $config['bg'] }} border {{ $config['border'] }}
                           rounded-xl shadow-xl {{ $config['shadow'] }}
                           px-4 py-4 sm:px-5 sm:py-4
                           flex items-start gap-3 sm:gap-4
                           backdrop-blur-sm
                           hover:shadow-2xl transition-shadow duration-200">

                    {{-- Icon Container --}}
                    <div class="flex-shrink-0">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-lg {{ $config['iconBg'] }}
                                    flex items-center justify-center
                                    shadow-sm">
                            <i class="fa-solid {{ $config['icon'] }} text-sm {{ $config['iconColor'] }}"></i>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="flex-1 min-w-0 pt-0.5">
                        @if ($type === 'success')
                            <p class="text-xs font-semibold tracking-wide uppercase {{ $config['titleText'] }} mb-1">
                                Berhasil
                            </p>
                        @elseif ($type === 'error')
                            <p class="text-xs font-semibold tracking-wide uppercase {{ $config['titleText'] }} mb-1">
                                Terjadi Kesalahan
                            </p>
                        @elseif ($type === 'warning')
                            <p class="text-xs font-semibold tracking-wide uppercase {{ $config['titleText'] }} mb-1">
                                Perhatian
                            </p>
                        @else
                            <p class="text-xs font-semibold tracking-wide uppercase {{ $config['titleText'] }} mb-1">
                                Informasi
                            </p>
                        @endif

                        <p class="text-sm {{ $config['text'] }} leading-relaxed pr-2">
                            {{ $flash['message'] }}
                        </p>
                    </div>

                    {{-- Close Button --}}
                    <button
                        type="button"
                        class="flex-shrink-0 w-6 h-6 rounded-md
                               text-slate-400 hover:text-slate-600 hover:bg-slate-100
                               transition-all duration-150
                               flex items-center justify-center
                               -mr-1 -mt-1"
                        @click="show = false"
                        aria-label="Tutup notifikasi">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>

                    {{-- Progress Bar (Optional) --}}
                    <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-slate-200 rounded-b-xl overflow-hidden">
                        <div
                            x-data="{ width: 100 }"
                            x-init="
                                let interval = setInterval(() => {
                                    width -= 2.22;
                                    if (width <= 0) clearInterval(interval);
                                }, 100);
                            "
                            :style="'width: ' + width + '%'"
                            class="{{ $config['iconBg'] }} h-full transition-all duration-100 ease-linear">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
