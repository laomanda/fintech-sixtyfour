@extends('layouts.app')

@section('title', 'Verifikasi QRIS | Kasir')
@section('page-title', 'Menunggu Verifikasi QRIS')
@section('page-subtitle', 'Pesanan QRIS yang belum dikonfirmasi kasir')

@section('content')
    <div class="rounded-[32px] border border-latte-200 bg-white p-6 shadow-soft space-y-6">
        <div class="flex items-center justify-between">
            <p class="text-sm text-cocoa-400">Total {{ $pesanan->total() }} pesanan</p>
        </div>

        @if($pesanan->isEmpty())
            <div class="rounded-3xl border border-dashed border-latte-200 bg-latte-50 px-6 py-12 text-center text-cocoa-400">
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
                    <tbody class="divide-y divide-latte-100 text-cocoa-600">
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

            <div>
                {{ $pesanan->links() }}
            </div>
        @endif
    </div>
@endsection

