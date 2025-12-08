<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use App\Models\Transaction;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function waitingCash()
    {
        $pesanan = Transaction::with(['items.product'])
            ->where('metode_pembayaran', 'cash')
            ->where('payment_status', 'unpaid')
            ->where('order_status', '!=', 'dibatalkan') // Jangan tampilkan yang sudah dibatalkan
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

    public function waitingCashPartial(Request $request)
    {
        $pesanan = Transaction::with(['items.product'])
            ->where('metode_pembayaran', 'cash')
            ->where('payment_status', 'unpaid')
            ->where('order_status', '!=', 'dibatalkan')
            ->orderByDesc('created_at')
            ->paginate(15);

        // Ensure items are loaded
        $pesanan->getCollection()->transform(function ($transaction) {
            $transaction->loadMissing('items.product');
            return $transaction;
        });

        $rowsHtml = view('kasir.transaksi._rows-cash', ['pesanan' => $pesanan])->render();

        return response()->json([
            'rows' => $rowsHtml,
            'total' => $pesanan->total(),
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

    public function waitingQrisPartial(Request $request)
    {
        $pesanan = Transaction::with('items.product')
            ->where('metode_pembayaran', 'qris')
            ->where('order_status', 'menunggu_verifikasi')
            ->orderByDesc('created_at')
            ->paginate(15);

        $rowsHtml = view('kasir.transaksi._rows-qris', ['pesanan' => $pesanan])->render();

        return response()->json([
            'rows' => $rowsHtml,
            'total' => $pesanan->total(),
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

            // broadcast update for real-time UI
            event(new \App\Events\TransactionUpdated($transaksi));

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

    public function cancelCash(Request $request, $transaksi)
    {
        try {
            // Ambil transaksi secara eksplisit berdasarkan ID
            $transaksi = Transaction::findOrFail($transaksi);

            // Log untuk debugging
            Log::info('Cancel cash request', [
                'transaction_id' => $transaksi->id,
                'kode_transaksi' => $transaksi->kode_transaksi,
                'metode_pembayaran' => $transaksi->metode_pembayaran,
                'payment_status' => $transaksi->payment_status,
                'order_status' => $transaksi->order_status,
                'request_transaction_id' => $request->input('transaction_id'),
            ]);

            // Validasi tambahan: pastikan transaction_id dari request sama dengan route parameter
            $requestTransactionId = $request->input('transaction_id');
            if ($requestTransactionId && (int)$requestTransactionId !== $transaksi->id) {
                Log::warning('Transaction ID mismatch', [
                    'route_id' => $transaksi->id,
                    'request_id' => $requestTransactionId
                ]);
                abort(400, 'ID transaksi tidak sesuai.');
            }

            // Validasi metode pembayaran
            if ($transaksi->metode_pembayaran !== 'cash') {
                abort(404, 'Transaksi bukan metode cash.');
            }

            // Validasi status pembayaran
            if ($transaksi->payment_status === 'paid') {
                return redirect()->back()
                    ->with('error', 'Tidak dapat membatalkan pesanan yang sudah dibayar.');
            }

            // Validasi status order - cek apakah sudah dibatalkan
            if ($transaksi->order_status === 'dibatalkan') {
                Log::info('Transaction already cancelled', [
                    'transaction_id' => $transaksi->id,
                    'kode_transaksi' => $transaksi->kode_transaksi,
                ]);
                return redirect()->route('kasir.payment.waiting-cash')
                    ->with('info', 'Pesanan #' . $transaksi->kode_transaksi . ' sudah dibatalkan sebelumnya.');
            }

            // Simpan data sebelum update
            $transaksiId = $transaksi->id;
            $kodeTransaksi = $transaksi->kode_transaksi;
            $oldOrderStatus = $transaksi->order_status;

            // Update hanya transaksi ini saja dengan where clause yang sangat spesifik
            // Pastikan hanya update yang belum dibatalkan dan belum dibayar
            $updated = Transaction::where('id', $transaksiId)
                ->where('metode_pembayaran', 'cash')
                ->where('payment_status', '!=', 'paid')
                ->where(function($query) {
                    $query->where('order_status', '!=', 'dibatalkan')
                          ->orWhereNull('order_status');
                })
                ->update([
                    'order_status' => 'dibatalkan',
                ]);

                // broadcast update after cancel
                event(new \App\Events\TransactionUpdated($transaksi));

            Log::info('Transaction update result', [
                'transaction_id' => $transaksiId,
                'kode_transaksi' => $kodeTransaksi,
                'updated_count' => $updated,
                'before_status' => $oldOrderStatus,
                'after_status' => 'dibatalkan',
            ]);

            if ($updated === 0) {
                Log::warning('No transaction updated', [
                    'transaction_id' => $transaksiId,
                    'current_status' => $oldOrderStatus,
                    'payment_status' => $transaksi->payment_status,
                ]);
                return redirect()->back()
                    ->with('error', 'Gagal membatalkan pesanan. Transaksi tidak ditemukan atau sudah dibayar/dibatalkan.');
            }

            // Redirect kembali ke waiting-cash, transaksi yang dibatalkan tidak akan muncul lagi
            return redirect()->route('kasir.payment.waiting-cash')
                ->with('success', 'Pesanan #' . $kodeTransaksi . ' berhasil dibatalkan.');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Transaction not found', [
                'transaction_id' => $transaksi ?? 'unknown',
                'error' => $e->getMessage()
            ]);
            abort(404, 'Transaksi tidak ditemukan.');
        } catch (\Exception $e) {
            Log::error('Error cancelling transaction', [
                'transaction_id' => $transaksi ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat membatalkan pesanan: ' . $e->getMessage());
        }
    }

    public function failedCash()
    {
        $pesanan = Transaction::with(['items.product'])
            ->where('metode_pembayaran', 'cash')
            ->where('order_status', 'dibatalkan')
            ->orderByDesc('created_at')
            ->paginate(15);

        // Ensure items are loaded
        $pesanan->getCollection()->transform(function ($transaction) {
            $transaction->loadMissing('items.product');
            return $transaction;
        });

        return view('kasir.transaksi.failed-cash', [
            'pesanan' => $pesanan,
        ]);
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

        // broadcast update
        event(new \App\Events\TransactionUpdated($transaksi));

        return redirect()->back()->with('success', 'Pembayaran QRIS berhasil diverifikasi.');
    }
}

