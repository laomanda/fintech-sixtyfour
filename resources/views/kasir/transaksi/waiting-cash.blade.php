@extends('layouts.app')

@section('title', 'Pembayaran Tunai | Kasir')
@section('page-title', 'Menunggu Pembayaran Cash')
@section('page-subtitle', 'Pesanan yang belum dilunasi pelanggan di kasir')

@section('content')
    <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft space-y-6">

        {{-- Header + summary --}}
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div class="space-y-1">
                <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-500">
                    Antrian Pembayaran Cash
                </p>
                <p class="text-sm text-slate-500">
                    Gunakan tombol <span class="font-semibold text-slate-700">Bayar</span> untuk membuka detail dan
                    menghitung kembalian.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <div
                    class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-semibold text-emerald-700 border border-emerald-100">
                    <i class="fa-solid fa-money-bill-wave text-sm"></i>
                    <span>Total antrian: <span id="waiting-cash-total">{{ $pesanan->total() }}</span></span>
                </div>
            </div>
        </div>

        {{-- Content List --}}
        <div id="waiting-cash-list-container">
            @if ($pesanan->isEmpty())
                {{-- Empty state --}}
                <div id="waiting-cash-empty"
                    class="mx-auto flex max-w-md flex-col items-center gap-4 rounded-3xl border border-dashed border-slate-200 bg-slate-50 px-6 py-10 text-center">
                    <span
                        class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-emerald-500 shadow-sm">
                        <i class="fa-solid fa-cash-register text-2xl"></i>
                    </span>
                    <div class="space-y-1">
                        <p class="text-sm font-semibold text-slate-800">
                            Belum ada pesanan cash yang menunggu pembayaran
                        </p>
                        <p class="text-xs text-slate-500">
                            Saat pesanan dibuat dengan metode cash, sistem akan menaruhnya di sini sampai kasir melunasi
                            atau membatalkan.
                        </p>
                    </div>
                </div>
            @else
                {{-- Table --}}
                <div class="overflow-x-auto rounded-2xl border border-slate-100 bg-slate-50/60">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-[0.25em] text-slate-500">
                            <tr>
                                <th class="px-4 py-3 text-left">Kode</th>
                                <th class="px-4 py-3 text-left">Pelanggan</th>
                                <th class="px-4 py-3 text-right">Total</th>
                                <th class="px-4 py-3 text-left">Waktu</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="waiting-cash-tbody" class="divide-y divide-slate-100 bg-white">
                            @foreach ($pesanan as $order)
                                @php
                                    $order->loadMissing('items.product');
                                    $orderItems = $order->items
                                        ->map(function ($item) {
                                            return [
                                                'nama' =>
                                                    $item->product->nama ?? ($item->product_id ?? 'Produk'),
                                                'qty' => (int) ($item->qty ?? 0),
                                                'harga' => (float) ($item->harga ?? 0),
                                                'subtotal' => (float) ($item->subtotal ?? 0),
                                            ];
                                        })
                                        ->values()
                                        ->toArray();
                                @endphp

                                <tr class="hover:bg-slate-50/80 transition">
                                    {{-- Kode --}}
                                    <td class="px-4 py-4 align-top">
                                        <p class="text-sm font-semibold text-slate-900">
                                            #{{ $order->kode_transaksi }}
                                        </p>
                                        <p class="text-[11px] text-slate-400">
                                            Cash
                                        </p>
                                    </td>

                                    {{-- Pelanggan --}}
                                    <td class="px-4 py-4 align-top">
                                        <p class="text-sm font-semibold text-slate-900">
                                            {{ $order->customer_nama ?? 'Tanpa nama' }}
                                        </p>
                                        @if ($order->customer_no_hp)
                                            <p class="text-[11px] text-slate-500">
                                                {{ $order->customer_no_hp }}
                                            </p>
                                        @endif
                                    </td>

                                    {{-- Total --}}
                                    <td class="px-4 py-4 align-top text-right">
                                        <p class="text-sm font-semibold text-emerald-600">
                                            Rp{{ number_format($order->total, 0, ',', '.') }}
                                        </p>
                                    </td>

                                    {{-- Waktu --}}
                                    <td class="px-4 py-4 align-top text-sm text-slate-600">
                                        {{ $order->created_at->format('d M Y H:i') }}
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="px-4 py-4 align-top">
                                        <div class="flex flex-wrap items-center justify-end gap-2">
                                            {{-- Print --}}
                                            <a href="{{ route('kasir.transaksi.print', $order->id) }}?format=print"
                                                target="_blank"
                                                class="inline-flex items-center gap-1.5 rounded-full bg-slate-700 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-slate-800 transition">
                                                <i class="fa-solid fa-print text-[10px]"></i>
                                                Print
                                            </a>

                                            {{-- Batal --}}
                                            <form id="cancel-form-{{ $order->id }}"
                                                action="{{ route('kasir.payment.cancel-cash', $order->id) }}"
                                                method="POST"
                                                data-confirm="Batalkan pesanan #{{ $order->kode_transaksi }}? Tindakan ini tidak dapat dibatalkan."
                                                data-confirm-title="Batalkan Pesanan" data-confirm-text="Ya, Batalkan"
                                                data-cancel-text="Tidak" data-confirm-type="warning" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="transaction_id" value="{{ $order->id }}">
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1.5 rounded-full bg-rose-500 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-rose-600 transition">
                                                    <i class="fa-solid fa-xmark text-[10px]"></i>
                                                    Batal
                                                </button>
                                            </form>

                                            {{-- Bayar (buka modal) --}}
                                            <button type="button"
                                                class="btn-bayar inline-flex items-center gap-1.5 rounded-full bg-primary px-3 py-1.5 text-xs font-semibold text-white shadow-soft hover:bg-primary-dark transition"
                                                data-transaction-id="{{ $order->id }}"
                                                data-kode-transaksi="{{ $order->kode_transaksi }}"
                                                data-total="{{ $order->total }}"
                                                data-items="{{ base64_encode(json_encode($orderItems)) }}">
                                                <i class="fa-solid fa-money-bill-wave text-[10px]"></i>
                                                Bayar
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Pagination --}}
        <div class="pt-2">
            {{ $pesanan->links() }}
        </div>

    </div>
    {{-- End of Content Div --}}

    {{-- MODAL PEMBAYARAN CASH --}}
    <div x-data="paymentModalData()" x-show="show" x-cloak @keydown.escape.window="closeModal()" @click.self="closeModal()"
        class="fixed inset-0 z-[999] flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">

        {{-- Modal Content --}}
        <div class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-3xl bg-white shadow-2xl" @click.stop
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">

            <div class="p-6">
                {{-- Header --}}
                <div class="mb-6 flex items-center justify-between border-b border-slate-200 pb-4">
                    <div>
                        <h3 class="text-xl font-bold text-slate-900">Detail Pembayaran</h3>
                        <p class="text-sm text-slate-500" x-text="kodeTransaksi"></p>
                    </div>
                    <button type="button" @click="closeModal()"
                        class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 transition">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                {{-- Detail Transaksi --}}
                <div class="mb-6 space-y-4">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <h4 class="mb-3 text-sm font-semibold text-slate-900">Detail Pesanan</h4>
                        <div class="max-h-48 overflow-y-auto pr-2">
                            <table class="w-full text-sm">
                                <thead class="sticky top-0 border-b border-slate-200 bg-slate-50">
                                    <tr>
                                        <th class="px-3 py-2 text-left text-xs font-semibold text-slate-600">Menu</th>
                                        <th class="px-3 py-2 text-center text-xs font-semibold text-slate-600">Qty
                                        </th>
                                        <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">Harga
                                        </th>
                                        <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">Subtotal
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <template x-for="(item, index) in items" :key="index">
                                        <tr class="hover:bg-slate-50">
                                            <td class="px-3 py-2.5 font-medium text-slate-900"
                                                x-text="item.nama || 'Produk'"></td>
                                            <td class="px-3 py-2.5 text-center text-slate-600"
                                                x-text="item.qty || 0"></td>
                                            <td class="px-3 py-2.5 text-right text-slate-600"
                                                x-text="formatCurrency(item.harga || 0)"></td>
                                            <td class="px-3 py-2.5 text-right font-semibold text-slate-900"
                                                x-text="formatCurrency(item.subtotal || 0)"></td>
                                        </tr>
                                    </template>
                                    <tr x-show="items.length === 0">
                                        <td colspan="4" class="px-3 py-4 text-center text-sm text-slate-500">
                                            Tidak ada item
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Total --}}
                    <div
                        class="flex items-center justify-between rounded-2xl border-2 border-primary bg-primary/5 px-4 py-3">
                        <span class="text-base font-semibold text-slate-900">Total Pembayaran</span>
                        <span class="text-xl font-bold text-primary" x-text="formatCurrency(total)"></span>
                    </div>

                    {{-- Form Pembayaran --}}
                    <form :action="formAction" method="POST" id="paymentForm" data-no-confirm="true">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                    Jumlah Bayar
                                </label>
                                <input type="number" x-model.number="jumlahBayar" @input="updateKembalian()"
                                    name="jumlah_bayar" min="0" step="100"
                                    class="w-full rounded-2xl border-2 border-slate-200 bg-white px-4 py-3 text-lg font-semibold text-slate-900 focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                                    placeholder="0" required>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                    Kembalian
                                </label>
                                <div class="relative">
                                    <input type="text" :value="formatCurrency(kembalian)"
                                        :class="kembalian >= 0 ?
                                            'border-emerald-500 bg-emerald-50 text-emerald-700' :
                                            'border-rose-200 bg-rose-50 text-rose-600'"
                                        readonly
                                        class="w-full rounded-2xl border-2 px-4 py-3 text-lg font-bold transition"
                                        placeholder="Rp 0">
                                    <div class="absolute right-4 top-1/2 -translate-y-1/2">
                                        <i :class="kembalian >= 0 ?
                                            'fa-solid fa-circle-check text-emerald-500' :
                                            'fa-solid fa-circle-exclamation text-rose-500'"
                                            class="text-lg"></i>
                                    </div>
                                </div>
                                <p x-show="kembalian < 0" class="mt-1 text-xs text-rose-600">
                                    Jumlah bayar kurang dari total pembayaran.
                                </p>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Footer --}}
                <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-4">
                    <button type="button" @click="closeModal()"
                        class="rounded-full border border-slate-300 bg-white px-6 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Tutup
                    </button>
                    <button type="button" @click="submitPayment()" :disabled="kembalian < 0"
                        :class="kembalian >= 0 ? 'bg-primary hover:bg-primary-dark' :
                            'bg-slate-300 cursor-not-allowed'"
                        class="rounded-full px-6 py-2.5 text-sm font-semibold text-white shadow-soft transition">
                        Konfirmasi Pembayaran
                    </button>
                </div>
            </div>
        </div>
    </div>


    @push('styles')
        <style>
            div[x-data*="paymentModalData"]:not([style*="display: none"]) {
                display: flex !important;
            }
        </style>
    @endpush

    @push('scripts')
        {{-- Include Modal Script Helper --}}
        {!! view('kasir.partials.payment-modal-script') !!}

        <script>
            // Polling untuk refresh pesanan cash setiap 3 detik
            function refreshWaitingCash() {
                fetch('{{ route('kasir.payment.waiting-cash.partial') }}', {
                        credentials: 'same-origin',
                        cache: 'no-store'
                    })
                    .then(r => {
                        if (!r.ok) throw new Error('Network response not OK');
                        return r.json();
                    })
                    .then(d => {
                        const tbody = document.getElementById('waiting-cash-tbody');
                        const totalSpan = document.getElementById('waiting-cash-total');
                        const container = document.getElementById('waiting-cash-list-container');

                        // Update Total Label
                        if (totalSpan) totalSpan.textContent = d.total;

                        // Case 1: If there are new rows and the table exists
                        if (tbody && d.rows && d.rows.length > 0) {
                            const template = document.createElement('template');
                            template.innerHTML = d.rows.trim();
                            tbody.innerHTML = '';
                            tbody.appendChild(document.importNode(template.content, true));
                        }
                        // Case 2: Table exists but rows are empty -> Show Empty State
                        else if (tbody && (!d.rows || d.rows.length === 0)) {
                            if (container) {
                                container.innerHTML = `
                                <div id="waiting-cash-empty" class="mx-auto flex max-w-md flex-col items-center gap-4 rounded-3xl border border-dashed border-slate-200 bg-slate-50 px-6 py-10 text-center">
                                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-emerald-500 shadow-sm">
                                        <i class="fa-solid fa-cash-register text-2xl"></i>
                                    </span>
                                    <div class="space-y-1">
                                        <p class="text-sm font-semibold text-slate-800">
                                            Belum ada pesanan cash yang menunggu pembayaran
                                        </p>
                                        <p class="text-xs text-slate-500">
                                            Saat pesanan dibuat dengan metode cash, sistem akan menaruhnya di sini sampai kasir melunasi atau membatalkan.
                                        </p>
                                    </div>
                                </div>`;
                            }
                        }
                        // Case 3: Empty State was showing, but now there are rows -> Rebuild Table
                        else if (!tbody && d.rows && d.rows.length > 0) {
                            if (container) {
                                const tableHtml = `
                                <div class="overflow-x-auto rounded-2xl border border-slate-100 bg-slate-50/60">
                                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                                        <thead class="bg-slate-50 text-xs uppercase tracking-[0.25em] text-slate-500">
                                            <tr>
                                                <th class="px-4 py-3 text-left">Kode</th>
                                                <th class="px-4 py-3 text-left">Pelanggan</th>
                                                <th class="px-4 py-3 text-right">Total</th>
                                                <th class="px-4 py-3 text-left">Waktu</th>
                                                <th class="px-4 py-3 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="waiting-cash-tbody" class="divide-y divide-slate-100 bg-white">
                                            ${d.rows}
                                        </tbody>
                                    </table>
                                </div>`;
                                container.innerHTML = tableHtml;
                            }
                        }

                        // Re-bind listeners for the modal button in new rows
                        if (typeof bindPaymentButtons === 'function') bindPaymentButtons();
                    })
                    .catch(err => {
                        console.warn('[waiting-cash] refresh failed:', err);
                    });
            }

            document.addEventListener('DOMContentLoaded', () => {
                refreshWaitingCash();
                setInterval(refreshWaitingCash, 3000); // Polling every 3s

                // Listen for WebSockets (if using Laravel Reverb/Pusher)
                if (window.Echo) {
                    window.Echo.channel('transactions')
                        .listen('TransactionCreated', (e) => {
                            if (e.metode_pembayaran === 'cash') refreshWaitingCash();
                        })
                        .listen('TransactionUpdated', (e) => {
                            if (e.metode_pembayaran === 'cash') refreshWaitingCash();
                        });
                }
            });
        </script>
    @endpush
@endsection
