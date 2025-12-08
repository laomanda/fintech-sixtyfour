@foreach($pesanan as $order)
    @php
        $order->loadMissing('items.product');
        $orderItems = $order->items->map(function($item) {
            return [
                'nama'     => $item->product->nama ?? ($item->product_id ?? 'Produk'),
                'qty'      => (int) ($item->qty ?? 0),
                'harga'    => (float) ($item->harga ?? 0),
                'subtotal' => (float) ($item->subtotal ?? 0),
            ];
        })->values()->toArray();
    @endphp

    <tr class="hover:bg-slate-50/80 transition">
        <td class="px-4 py-4 align-top">
            <p class="text-sm font-semibold text-slate-900">#{{ $order->kode_transaksi }}</p>
            <p class="text-[11px] text-slate-400">Cash</p>
        </td>
        <td class="px-4 py-4 align-top">
            <p class="text-sm font-semibold text-slate-900">{{ $order->customer_nama ?? 'Tanpa nama' }}</p>
            @if($order->customer_no_hp)
                <p class="text-[11px] text-slate-500">{{ $order->customer_no_hp }}</p>
            @endif
        </td>
        <td class="px-4 py-4 align-top text-right">
            <p class="text-sm font-semibold text-emerald-600">Rp{{ number_format($order->total, 0, ',', '.') }}</p>
        </td>
        <td class="px-4 py-4 align-top text-sm text-slate-600">{{ $order->created_at->format('d M Y H:i') }}</td>
        <td class="px-4 py-4 align-top">
            <div class="flex flex-wrap items-center justify-end gap-2">
                <a href="{{ route('kasir.transaksi.print', $order->id) }}?format=print" target="_blank" class="inline-flex items-center gap-1.5 rounded-full bg-slate-700 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-slate-800 transition">
                    <i class="fa-solid fa-print text-[10px]"></i> Print
                </a>
                <form id="cancel-form-{{ $order->id }}" action="{{ route('kasir.payment.cancel-cash', $order->id) }}" method="POST" data-confirm="Batalkan pesanan #{{ $order->kode_transaksi }}? Tindakan ini tidak dapat dibatalkan." data-confirm-title="Batalkan Pesanan" data-confirm-text="Ya, Batalkan" data-cancel-text="Tidak" data-confirm-type="warning" class="inline">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="transaction_id" value="{{ $order->id }}">
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full bg-rose-500 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-rose-600 transition">
                        <i class="fa-solid fa-xmark text-[10px]"></i> Batal
                    </button>
                </form>
                <button type="button" class="btn-bayar inline-flex items-center gap-1.5 rounded-full bg-primary px-3 py-1.5 text-xs font-semibold text-white shadow-soft hover:bg-primary-dark transition" data-transaction-id="{{ $order->id }}" data-kode-transaksi="{{ $order->kode_transaksi }}" data-total="{{ $order->total }}" data-items="{{ base64_encode(json_encode($orderItems)) }}">
                    <i class="fa-solid fa-money-bill-wave text-[10px]"></i> Bayar
                </button>
            </div>
        </td>
    </tr>
@endforeach
