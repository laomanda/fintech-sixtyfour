@props([
    'icon' => null,
    'subtitle' => null,
])

<div class="mb-6 flex items-center gap-3">
    @if ($icon)
        <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-primary/10 text-primary">
            <i class="fa-solid {{ $icon }} text-lg"></i>
        </div>
    @endif

    <div>

        @if ($subtitle)
            <p class="text-xs text-cocoa-400 mt-0.5">
                {{ $subtitle }}
            </p>
        @endif
    </div>
</div>
