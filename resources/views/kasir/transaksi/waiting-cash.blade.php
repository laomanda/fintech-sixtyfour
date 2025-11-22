@extends('layouts.app')

@section('title', 'Pembayaran Tunai | Kasir')
@section('page-title', 'Menunggu Pembayaran Cash')
@section('page-subtitle', 'Pesanan yang belum dibayarkan pelanggan')

@section('content')
    <div class="rounded-[32px] border border-latte-200 bg-white p-6 shadow-soft space-y-6">
        <div class="flex items-center justify-between">
            <p class="text-sm text-cocoa-400">Total {{ $pesanan->total() }} pesanan</p>
        </div>

        @if($pesanan->isEmpty())
            <div class="rounded-3xl border border-dashed border-latte-200 bg-latte-50 px-6 py-12 text-center text-cocoa-400">
                Belum ada pesanan cash yang menunggu pembayaran.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-latte-200 text-sm">
                    <thead class="bg-latte-50 text-xs uppercase tracking-[0.25em] text-cocoa-400">
                    <tr>
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Pelanggan</th>
                        <th class="px-4 py-3 text-left">Total</th>
                        <th class="px-4 py-3 text-left">Waktu</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-latte-100 text-cocoa-600">
                    @foreach($pesanan as $order)
                        <tr>
                            <td class="px-4 py-4 font-semibold text-cocoa-700">{{ $order->kode_transaksi }}</td>
                            <td class="px-4 py-4">
                                <p class="font-semibold text-cocoa-700">{{ $order->customer_nama }}</p>
                                <p class="text-xs text-cocoa-400">{{ $order->customer_no_hp }}</p>
                            </td>
                            <td class="px-4 py-4 font-semibold text-primary">Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                            <td class="px-4 py-4 text-sm text-cocoa-500">{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Button Print --}}
                                    <a href="{{ route('kasir.transaksi.print', $order->id) }}?format=print" target="_blank"
                                       class="inline-flex items-center gap-1.5 rounded-full bg-slate-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-slate-700 transition">
                                        <i class="fa-solid fa-print text-[10px]"></i>
                                        Print
                                    </a>

                                    {{-- Button Batal --}}
                                    <form action="{{ route('kasir.payment.cancel-cash', $order->id) }}" method="POST"
                                          data-confirm="Batalkan pesanan ini? Tindakan ini tidak dapat dibatalkan."
                                          data-confirm-title="Batalkan Pesanan"
                                          data-confirm-text="Ya, Batalkan"
                                          data-cancel-text="Tidak"
                                          data-confirm-type="warning"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-full bg-red-500 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-red-600 transition">
                                            <i class="fa-solid fa-xmark text-[10px]"></i>
                                            Batal
                                        </button>
                                    </form>

                                    {{-- Button Bayar --}}
                                    @php
                                        // Ensure items are loaded
                                        $order->loadMissing('items.product');
                                        $orderItems = $order->items->map(function($item) {
                                            return [
                                                'nama' => $item->product->nama ?? ($item->product_id ?? 'Produk'),
                                                'qty' => (int) ($item->qty ?? 0),
                                                'harga' => (float) ($item->harga ?? 0),
                                                'subtotal' => (float) ($item->subtotal ?? 0)
                                            ];
                                        })->values()->toArray();
                                    @endphp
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

            <div>
                {{ $pesanan->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Pembayaran Cash --}}
    <div x-data="paymentModalData()" 
         x-show="show"
         x-cloak
         @keydown.escape.window="closeModal()"
         class="fixed inset-0 z-50 items-center justify-center bg-black/50 backdrop-blur-sm"
         :style="show ? 'display: flex;' : 'display: none;'">
        <div class="relative mx-4 w-full max-w-2xl rounded-3xl bg-white shadow-2xl"
             @click.stop
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95">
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
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="border-b border-slate-200">
                                    <tr>
                                        <th class="px-3 py-2 text-left text-xs font-semibold text-slate-600">Menu</th>
                                        <th class="px-3 py-2 text-center text-xs font-semibold text-slate-600">Qty</th>
                                        <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">Harga Satuan</th>
                                        <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <template x-for="(item, index) in items" :key="index">
                                        <tr class="hover:bg-slate-50">
                                            <td class="px-3 py-2.5 font-medium text-slate-900" x-text="item.nama || 'Produk'"></td>
                                            <td class="px-3 py-2.5 text-center text-slate-600" x-text="item.qty || 0"></td>
                                            <td class="px-3 py-2.5 text-right text-slate-600" x-text="formatCurrency(item.harga || 0)"></td>
                                            <td class="px-3 py-2.5 text-right font-semibold text-slate-900" x-text="formatCurrency(item.subtotal || 0)"></td>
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
                    <div class="flex items-center justify-between rounded-2xl border-2 border-primary bg-primary/5 px-4 py-3">
                        <span class="text-base font-semibold text-slate-900">Total Pembayaran</span>
                        <span class="text-xl font-bold text-primary" x-text="formatCurrency(total)"></span>
                    </div>

                    {{-- Form Pembayaran --}}
                    <form :action="formAction" method="POST" id="paymentForm">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label for="jumlah_bayar" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Jumlah Bayar
                                </label>
                                <input type="number" 
                                       x-model.number="jumlahBayar"
                                       @input="updateKembalian()"
                                       name="jumlah_bayar" 
                                       min="0" 
                                       step="100"
                                       class="w-full rounded-2xl border-2 border-slate-200 bg-white px-4 py-3 text-lg font-semibold text-slate-900 focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                                       placeholder="0"
                                       required>
                            </div>

                            <div>
                                <label for="kembalian" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Kembalian
                                </label>
                                <div class="relative">
                                    <input type="text" 
                                           :value="formatCurrency(kembalian)"
                                           :class="kembalian >= 0 ? 'border-emerald-500 bg-emerald-50 text-emerald-700' : 'border-red-200 bg-red-50 text-red-600'"
                                           readonly
                                           class="w-full rounded-2xl border-2 px-4 py-3 text-lg font-bold transition"
                                           placeholder="Rp 0">
                                    <div class="absolute right-4 top-1/2 -translate-y-1/2">
                                        <i :class="kembalian >= 0 ? 'fa-solid fa-circle-check text-emerald-500' : 'fa-solid fa-circle-exclamation text-red-500'"
                                           class="text-lg"></i>
                                    </div>
                                </div>
                                <p x-show="kembalian < 0" class="mt-1 text-xs text-red-600">
                                    Jumlah bayar kurang dari total pembayaran
                                </p>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Footer Actions --}}
                <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-4">
                    <button type="button" @click="closeModal()"
                            class="rounded-full border border-slate-300 bg-white px-6 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Tutup
                    </button>
                    <button type="button" 
                            @click="submitPayment()"
                            :disabled="kembalian < 0"
                            :class="kembalian >= 0 ? 'bg-primary hover:bg-primary-dark' : 'bg-slate-300 cursor-not-allowed'"
                            class="rounded-full px-6 py-2.5 text-sm font-semibold text-white shadow-soft transition">
                        Konfirmasi Pembayaran
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function paymentModalData() {
            return {
                show: false,
                transactionId: null,
                kodeTransaksi: '',
                total: 0,
                jumlahBayar: 0,
                kembalian: 0,
                items: [],
                formAction: '',

                openModal(transactionId, kodeTransaksi, total, items) {
                    // Ensure items is an array
                    if (!Array.isArray(items)) {
                        console.error('Items is not an array:', items);
                        items = [];
                    }
                    
                    this.transactionId = transactionId;
                    this.kodeTransaksi = kodeTransaksi;
                    this.total = parseFloat(total) || 0;
                    this.items = items;
                    this.jumlahBayar = this.total;
                    this.formAction = `/kasir/payment/confirm-cash/${transactionId}`;
                    this.updateKembalian();
                    this.show = true;
                    
                    // Debug log
                    console.log('Modal opened with items:', this.items);
                    console.log('Total:', this.total);
                    
                    // Focus on input after modal opens
                    this.$nextTick(() => {
                        const input = this.$el.querySelector('input[name="jumlah_bayar"]');
                        if (input) {
                            input.focus();
                            input.select();
                        }
                    });
                },

                closeModal() {
                    this.show = false;
                    this.transactionId = null;
                    this.kodeTransaksi = '';
                    this.total = 0;
                    this.jumlahBayar = 0;
                    this.kembalian = 0;
                    this.items = [];
                },

                updateKembalian() {
                    this.kembalian = this.jumlahBayar - this.total;
                },

                submitPayment() {
                    if (this.kembalian < 0) {
                        // Tampilkan error menggunakan flash message style
                        this.showError('Jumlah bayar tidak boleh kurang dari total pembayaran!');
                        return;
                    }

                    // Gunakan modal konfirmasi
                    const modal = document.getElementById('confirmModal');
                    let modalData = null;
                    
                    if (modal) {
                        if (modal._x_dataStack && modal._x_dataStack[0]) {
                            modalData = modal._x_dataStack[0];
                        } else if (modal.__x) {
                            modalData = modal.__x.$data;
                        }
                    }
                    
                    if (modalData && typeof modalData.open === 'function') {
                        modalData.open({
                            title: 'Konfirmasi Pembayaran',
                            message: 'Konfirmasi pembayaran untuk transaksi ini?',
                            confirmText: 'Ya, Konfirmasi',
                            cancelText: 'Batal',
                            type: 'info',
                            formElement: document.getElementById('paymentForm')
                        });
                    } else {
                        // Fallback ke confirm biasa
                        if (confirm('Konfirmasi pembayaran untuk transaksi ini?')) {
                            document.getElementById('paymentForm').submit();
                        }
                    }
                },

                showError(message) {
                    // Buat elemen flash message sementara
                    const flashDiv = document.createElement('div');
                    flashDiv.className = 'fixed z-50 bottom-4 right-4 max-w-sm rounded-2xl border border-red-200 bg-red-50 shadow-soft px-4 py-3';
                    flashDiv.innerHTML = `
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5">
                                <div class="w-7 h-7 rounded-full bg-red-500/10 grid place-items-center">
                                    <i class="fa-solid fa-circle-exclamation text-xs text-red-800"></i>
                                </div>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-red-800 mb-0.5">Terjadi Kesalahan</p>
                                <p class="text-xs text-red-800 leading-relaxed">${message}</p>
                            </div>
                            <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-600 transition text-xs">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    `;
                    document.body.appendChild(flashDiv);
                    setTimeout(() => flashDiv.remove(), 5000);
                },

                printStruk(format = 'print') {
                    const url = `/kasir/transaksi/${this.transactionId}/print?format=${format}&jumlah_bayar=${this.jumlahBayar}`;
                    window.open(url, '_blank');
                },

                formatCurrency(amount) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(amount));
                }
            };
        }

        function openPaymentModal(transactionId, kodeTransaksi, total, items) {
            // Wait for Alpine to be ready
            if (typeof Alpine === 'undefined') {
                console.error('Alpine.js is not loaded');
                setTimeout(() => openPaymentModal(transactionId, kodeTransaksi, total, items), 100);
                return;
            }

            // Parse items if it's a string
            if (typeof items === 'string') {
                try {
                    items = JSON.parse(items);
                } catch (e) {
                    console.error('Error parsing items:', e);
                    items = [];
                }
            }

            // Ensure items is an array
            if (!Array.isArray(items)) {
                console.error('Items is not an array:', items);
                items = [];
            }

            console.log('openPaymentModal called with:', { transactionId, kodeTransaksi, total, itemsCount: items.length, items });

            // Find the modal element
            const modal = document.querySelector('[x-data*="paymentModalData"]');
            if (modal) {
                // Wait a bit for Alpine to initialize if needed
                setTimeout(() => {
                    // Get Alpine component instance
                    let component = null;
                    if (typeof Alpine.$data === 'function') {
                        component = Alpine.$data(modal);
                    } else if (modal._x_dataStack && modal._x_dataStack[0]) {
                        component = modal._x_dataStack[0];
                    }

                    if (component && typeof component.openModal === 'function') {
                        console.log('Calling openModal on component');
                        component.openModal(transactionId, kodeTransaksi, total, items);
                    } else {
                        console.error('Component or openModal not found', { component, modal });
                    }
                }, 50);
            } else {
                console.error('Modal element not found');
            }
        }

        // Event listener for bayar buttons
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.btn-bayar').forEach(button => {
                button.addEventListener('click', function() {
                    const transactionId = parseInt(this.getAttribute('data-transaction-id'));
                    const kodeTransaksi = this.getAttribute('data-kode-transaksi');
                    const total = parseFloat(this.getAttribute('data-total'));
                    const itemsEncoded = this.getAttribute('data-items');
                    
                    let items = [];
                    try {
                        if (itemsEncoded) {
                            // Decode from base64 first
                            const itemsJson = atob(itemsEncoded);
                            items = JSON.parse(itemsJson);
                            // Ensure it's an array
                            if (!Array.isArray(items)) {
                                console.error('Parsed items is not an array:', items);
                                items = [];
                            }
                        }
                    } catch (e) {
                        console.error('Error parsing items:', e);
                        console.error('Encoded data:', itemsEncoded);
                        items = [];
                    }
                    
                    console.log('Opening modal with:', { transactionId, kodeTransaksi, total, itemsCount: items.length, items });
                    openPaymentModal(transactionId, kodeTransaksi, total, items);
                });
            });
        });
    </script>
    @endpush
@endsection

