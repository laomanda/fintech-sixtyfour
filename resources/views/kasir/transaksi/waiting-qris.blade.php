@extends('layouts.app')

@section('title', 'Verifikasi QRIS | Kasir')
@section('page-title', 'Menunggu Verifikasi QRIS')
@section('page-subtitle', 'Pesanan QRIS yang belum dikonfirmasi kasir')

@section('content')
    <div class="rounded-[32px] border border-latte-200 bg-white p-6 shadow-soft space-y-6">
        <div class="flex items-center justify-between">
                <p class="text-sm text-cocoa-400">Total <span id="waiting-qris-total">{{ $pesanan->total() }}</span> pesanan</p>
        </div>

        <div id="waiting-qris-list-container">
        @if($pesanan->isEmpty())
            <div id="waiting-qris-empty" class="rounded-3xl border border-dashed border-latte-200 bg-latte-50 px-6 py-12 text-center text-cocoa-400">
                Belum ada pesanan QRIS yang menunggu verifikasi.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-latte-200 text-sm">
                    <thead class="bg-latte-50 text-xs uppercase tracking-[0.25em] text-cocoa-400">
                    <tr>
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Pelanggan</th>
                        <th class="px-4 py-3 text-left">Total</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                    </thead>
                    <tbody id="waiting-qris-tbody" class="divide-y divide-latte-100 text-cocoa-600">
                    @foreach($pesanan as $order)
                        <tr>
                            <td class="px-4 py-4 font-semibold text-cocoa-700">{{ $order->kode_transaksi }}</td>
                            <td class="px-4 py-4">
                                <p class="font-semibold text-cocoa-700">{{ $order->customer_nama }}</p>
                                <p class="text-xs text-cocoa-400">{{ $order->customer_no_hp }}</p>
                            </td>
                            <td class="px-4 py-4 font-semibold text-primary">Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                            <td class="px-4 py-4 text-xs">
                                <span class="rounded-full bg-amber-50 px-3 py-1 text-amber-600 font-semibold">
                                    {{ strtoupper($order->order_status) }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right">
                                <form action="{{ route('kasir.payment.confirm-qris', $order->id) }}" method="POST"
                                      data-confirm="Verifikasi pembayaran QRIS untuk pesanan ini?"
                                      data-confirm-title="Verifikasi Pembayaran"
                                      data-confirm-text="Ya, Verifikasi"
                                      data-cancel-text="Batal"
                                      data-confirm-type="info">
                                    @csrf
                                    <button type="submit"
                                            class="rounded-full bg-primary px-4 py-2 text-xs font-semibold text-white shadow-soft hover:bg-primary-dark transition">
                                        Konfirmasi Pembayaran
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        </div>

            <div>
                {{ $pesanan->links() }}
            </div>
    </div>
    @push('scripts')
        <script>
            function refreshWaitingQris() {
                fetch('{{ route('kasir.payment.waiting-qris.partial') }}', { credentials: 'same-origin', cache: 'no-store' })
                    .then(r => {
                        if (!r.ok) throw new Error('Network response not OK');
                        return r.json();
                    })
                    .then(d => {
                        const tbody = document.getElementById('waiting-qris-tbody');
                        const totalSpan = document.getElementById('waiting-qris-total');
                        // Debugging: log response lengths to verify what we received
                        console.debug('[waiting-qris] total:', d.total, 'rows length:', (d.rows || '').length);

                        const container = document.getElementById('waiting-qris-list-container');
                        if (tbody) {
                            if (d.rows && d.rows.length > 0) {
                                const template = document.createElement('template');
                                template.innerHTML = d.rows.trim();
                                tbody.innerHTML = '';
                                tbody.appendChild(document.importNode(template.content, true));
                            } else {
                                tbody.innerHTML = '';
                                // If tbody emptied, swap back to empty placeholder
                                const container = document.getElementById('waiting-qris-list-container');
                                if (container) {
                                    container.innerHTML = `<div id="waiting-qris-empty" class="rounded-3xl border border-dashed border-latte-200 bg-latte-50 px-6 py-12 text-center text-cocoa-400">Belum ada pesanan QRIS yang menunggu verifikasi.</div>`;
                                }
                            }
                        } else if (container && d.rows && d.rows.length > 0) {
                            // If there was no table (initially empty), inject it with rows
                            const tableHtml = `
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-latte-200 text-sm">
                                        <thead class="bg-latte-50 text-xs uppercase tracking-[0.25em] text-cocoa-400">
                                            <tr>
                                                <th class="px-4 py-3 text-left">Kode</th>
                                                <th class="px-4 py-3 text-left">Pelanggan</th>
                                                <th class="px-4 py-3 text-left">Total</th>
                                                <th class="px-4 py-3 text-left">Status</th>
                                                <th class="px-4 py-3 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="waiting-qris-tbody" class="divide-y divide-latte-100 text-cocoa-600">
                                            ${d.rows}
                                        </tbody>
                                    </table>
                                </div>`;

                            container.innerHTML = tableHtml;
                        }

                        if (totalSpan) totalSpan.textContent = d.total;
                    })
                    .catch(err => {
                        console.warn('[waiting-qris] refresh failed:', err);
                    });
            }

            document.addEventListener('DOMContentLoaded', () => {
                refreshWaitingQris();
                setInterval(refreshWaitingQris, 3000);
                // If Laravel Echo is available, listen for transaction events
                if (window.Echo) {
                    window.Echo.channel('transactions')
                        .listen('TransactionCreated', (e) => {
                            if (e.metode_pembayaran === 'qris') refreshWaitingQris();
                        })
                        .listen('TransactionUpdated', (e) => {
                            if (e.metode_pembayaran === 'qris') refreshWaitingQris();
                        });
                }
            });
        </script>
    @endpush
@endsection

