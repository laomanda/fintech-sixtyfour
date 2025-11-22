@props([
    'id' => 'confirmModal',
])

<div
    id="confirmModal"
    x-data="confirmModal()"
    x-show="show"
    x-transition:enter="ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
    style="display: none;"
    @keydown.escape.window="close()"
>
    <div
        x-show="show"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.away="close()"
        x-bind:class="modalClass"
    >
        {{-- Header --}}
        <div x-bind:class="headerClass">
            <div x-bind:class="iconClass">
                <i x-bind:class="iconInnerClass"></i>
            </div>
            <div class="flex-1">
                <h3 class="text-lg font-semibold text-slate-900" x-text="title"></h3>
            </div>
            <button
                type="button"
                @click="close()"
                class="text-slate-400 hover:text-slate-600 transition"
            >
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        {{-- Body --}}
        <div class="px-6 py-5">
            <p class="text-sm text-slate-600 leading-relaxed" x-text="message"></p>
        </div>

        {{-- Footer --}}
        <div x-bind:class="footerClass">
            <button
                type="button"
                @click="close()"
                class="rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition"
                x-text="cancelText"
            ></button>
            <button
                type="button"
                @click="confirm()"
                x-bind:class="buttonClass"
                x-text="confirmText"
            ></button>
        </div>
    </div>
</div>

<script>
    // Global function untuk akses modal dari mana saja
    window.openConfirmModal = function(options) {
        const modal = document.getElementById('confirmModal');
        if (!modal) return;
        
        // Coba berbagai cara akses
        let modalData = null;
        if (modal._x_dataStack && modal._x_dataStack[0]) {
            modalData = modal._x_dataStack[0];
        } else if (modal.__x && modal.__x.$data) {
            modalData = modal.__x.$data;
        }
        
        if (modalData && typeof modalData.open === 'function') {
            modalData.open(options);
        }
    };
    
    // Pastikan function tersedia setelah Alpine ready
    document.addEventListener('alpine:init', () => {
        window.openConfirmModal = function(options) {
            const modal = document.getElementById('confirmModal');
            if (!modal) return;
            
            let modalData = null;
            if (modal._x_dataStack && modal._x_dataStack[0]) {
                modalData = modal._x_dataStack[0];
            } else if (modal.__x && modal.__x.$data) {
                modalData = modal.__x.$data;
            }
            
            if (modalData && typeof modalData.open === 'function') {
                modalData.open(options);
            }
        };
    });
</script>
