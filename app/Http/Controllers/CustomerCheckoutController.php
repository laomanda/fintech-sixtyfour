<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerCheckoutController extends Controller
{
    /**
     * Ambil cart aktif untuk session customer (guest).
     */
    protected function getCartForSession(Request $request): ?Cart
    {
        $sessionId = $request->session()->getId();

        return Cart::with('items.product')
            ->whereNull('user_id')        // khusus guest/customer
            ->where('session_id', $sessionId)
            ->where('status', 'aktif')
            ->first();
    }

    /**
     * Halaman checkout customer.
     */
    public function showCheckout(Request $request)
    {
        $cart = $this->getCartForSession($request);

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        return view('customer.checkout', [
            'cart'  => $cart,
            'items' => $cart->items,
        ]);
    }

    /**
     * Proses checkout customer → simpan ke transactions & transaction_items.
     */
    public function processCheckout(Request $request)
    {
        $cart = $this->getCartForSession($request);

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $data = $request->validate([
            'customer_nama'      => ['required', 'string', 'max:100'],
            'customer_no_hp'     => ['required', 'string', 'max:20'],
            'metode_pembayaran'  => ['required', 'in:cash,qris'],
        ]);

        $total = $cart->items->sum('subtotal');

        // pilih kasir default untuk transaksi customer (online)
        $kasir = User::where('role', 'kasir')->first();

        if (!$kasir) {
            $kasir = User::where('role', 'admin')->first();
        }

        if (!$kasir) {
            abort(500, 'Tidak ada user kasir/admin untuk mencatat transaksi.');
        }

        $kodeTransaksi = $this->generateKodeTransaksi();

        $transaksi = null;

        DB::transaction(function () use ($cart, $kasir, $data, $total, $kodeTransaksi, &$transaksi, $request) {
            // simpan ke tabel transactions (sesuai migration)
            $transaksi = Transaction::create([
                'kode_transaksi'    => $kodeTransaksi,
                'kasir_id'          => $kasir->id,
                'customer_nama'     => $data['customer_nama'],
                'customer_no_hp'    => $data['customer_no_hp'],
                'total'             => $total,
                'metode_pembayaran' => $data['metode_pembayaran'], // cash / qris
                'status'            => 'selesai',
            ]);

            // simpan item ke transaction_items + update stok products
            foreach ($cart->items as $item) {
                TransactionItem::create([
                    'transaction_id' => $transaksi->id,
                    'product_id'     => $item->product_id,
                    'qty'            => $item->qty,
                    'harga'          => $item->harga,
                    'subtotal'       => $item->subtotal,
                ]);

                $product = Product::lockForUpdate()->find($item->product_id);
                if ($product) {
                    $stokBaru = $product->stok - $item->qty;
                    if ($stokBaru < 0) {
                        abort(422, 'Stok produk ' . $product->nama . ' tidak mencukupi.');
                    }

                    $product->update([
                        'stok' => $stokBaru,
                    ]);
                }
            }

            // tutup cart
            $cart->update([
                'status' => 'checkout',
            ]);

            // hapus item di cart
            $cart->items()->delete();

            // catat activity log pakai user kasir default
            ActivityLog::create([
                'user_id'    => $kasir->id,
                'aksi'       => 'customer_checkout',
                'deskripsi'  => 'Customer melakukan transaksi online ' . $transaksi->kode_transaksi,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return redirect()->route('customer.checkout.success', $transaksi->id)
            ->with('success', 'Pesanan kamu sudah tercatat.');
    }

    /**
     * Halaman sukses / ringkasan transaksi customer.
     */
    public function success($id)
    {
        $transaksi = Transaction::with(['items.product', 'kasir'])->findOrFail($id);

        return view('customer.checkout-success', [
            'transaksi' => $transaksi,
        ]);
    }

    /**
     * Generate kode transaksi (TRX-YYYYMMDD-xxxx).
     */
    protected function generateKodeTransaksi(): string
    {
        $prefix = 'TRX-' . now()->format('Ymd') . '-';

        $last = Transaction::whereDate('created_at', now()->toDateString())
            ->orderByDesc('id')
            ->first();

        $nextNumber = $last ? ($last->id + 1) : 1;

        return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
