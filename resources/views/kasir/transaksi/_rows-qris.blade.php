@foreach($pesanan as $order)
    <tr>
        <td class="px-4 py-4 font-semibold text-cocoa-700">{{ $order->kode_transaksi }}</td>
        <td class="px-4 py-4">
            <p class="font-semibold text-cocoa-700">{{ $order->customer_nama }}</p>
            <p class="text-xs text-cocoa-400">{{ $order->customer_no_hp }}</p>
        </td>
        <td class="px-4 py-4 font-semibold text-primary">Rp{{ number_format($order->total, 0, ',', '.') }}</td>
        <td class="px-4 py-4 text-xs">
            <span class="rounded-full bg-amber-50 px-3 py-1 text-amber-600 font-semibold">{{ strtoupper($order->order_status) }}</span>
        </td>
        <td class="px-4 py-4 text-right">
            <form action="{{ route('kasir.payment.confirm-qris', $order->id) }}" method="POST"
                  data-confirm="Verifikasi pembayaran QRIS untuk pesanan ini?"
                  data-confirm-title="Verifikasi Pembayaran"
                  data-confirm-text="Ya, Verifikasi"
                  data-cancel-text="Batal"
                  data-confirm-type="info">
                @csrf
                <button type="submit" class="rounded-full bg-primary px-4 py-2 text-xs font-semibold text-white shadow-soft hover:bg-primary-dark transition">Konfirmasi Pembayaran</button>
            </form>
        </td>
    </tr>
@endforeach
