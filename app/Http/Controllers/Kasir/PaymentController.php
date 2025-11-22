<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function waitingCash()
    {
        $pesanan = Transaction::with(['items.product'])
            ->where('metode_pembayaran', 'cash')
            ->where('payment_status', 'unpaid')
            ->orderByDesc('created_at')
            ->paginate(15);

        // Ensure items are loaded
        $pesanan->getCollection()->transform(function ($transaction) {
            $transaction->loadMissing('items.product');
            return $transaction;
        });

        return view('kasir.transaksi.waiting-cash', [
            'pesanan' => $pesanan,
        ]);
    }

    public function waitingQris()
    {
        $pesanan = Transaction::with('items.product')
            ->where('metode_pembayaran', 'qris')
            ->where('order_status', 'menunggu_verifikasi')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('kasir.transaksi.waiting-qris', [
            'pesanan' => $pesanan,
        ]);
    }

    public function confirmCash(Request $request, Transaction $transaksi)
    {
        if ($transaksi->metode_pembayaran !== 'cash') {
            abort(404);
        }

        $data = $request->validate([
            'jumlah_bayar' => ['required', 'numeric', 'min:' . $transaksi->total],
        ]);

        $kembalian = $data['jumlah_bayar'] - $transaksi->total;

        $transaksi->update([
            'payment_status' => 'paid',
            'order_status'   => 'selesai',
        ]);

        // Store jumlah_bayar and kembalian in session for print
        session([
            'last_payment_' . $transaksi->id => [
                'jumlah_bayar' => $data['jumlah_bayar'],
                'kembalian' => $kembalian,
            ]
        ]);

        return redirect()->back()
            ->with('success', 'Pembayaran cash dikonfirmasi. Kembalian: Rp ' . number_format($kembalian, 0, ',', '.'))
            ->with('print_url', route('kasir.transaksi.print', ['transaksi' => $transaksi->id, 'format' => 'pdf', 'jumlah_bayar' => $data['jumlah_bayar']]));
    }

    public function cancelCash(Request $request, Transaction $transaksi)
    {
        if ($transaksi->metode_pembayaran !== 'cash') {
            abort(404);
        }

        if ($transaksi->payment_status === 'paid') {
            return redirect()->back()
                ->with('error', 'Tidak dapat membatalkan pesanan yang sudah dibayar.');
        }

        $transaksi->update([
            'order_status' => 'dibatalkan',
        ]);

        return redirect()->back()
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function confirmQris(Request $request, Transaction $transaksi)
    {
        if ($transaksi->metode_pembayaran !== 'qris') {
            abort(404);
        }

        $transaksi->update([
            'payment_status' => 'paid',
            'order_status'   => 'selesai',
        ]);

        return redirect()->back()->with('success', 'Pembayaran QRIS berhasil diverifikasi.');
    }
}

