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

        return Cart::with('items.product.images')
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
            'cart'          => $cart,
            'items'         => $cart->items,
            'qrisImageUrl'  => $this->resolveQrisImageUrl(),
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

        try {
            DB::transaction(function () use ($cart, $kasir, $data, $total, $kodeTransaksi, &$transaksi, $request) {
                // simpan ke tabel transactions (sesuai migration)
                $transaksi = Transaction::create([
                    'kode_transaksi'    => $kodeTransaksi,
                    'kasir_id'          => $kasir->id,
                    'customer_nama'     => $data['customer_nama'],
                    'customer_no_hp'    => $data['customer_no_hp'],
                    'total'             => $total,
                    'metode_pembayaran' => $data['metode_pembayaran'], // cash / qris
                    'payment_status'    => 'unpaid',
                    'order_status'      => 'pending',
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
                            throw new \Exception('Stok produk ' . $product->nama . ' tidak mencukupi.');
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
                // broadcast transaction created
                event(new \App\Events\TransactionCreated($transaksi));
            });
        } catch (\Exception $e) {
            return redirect()->route('customer.cart.index')
                ->with('error', $e->getMessage());
        }

        if ($transaksi->metode_pembayaran === 'qris') {
            return redirect()->route('customer.checkout.qris', $transaksi->id)
                ->with('success', 'Pesanan kamu sudah tercatat. Silakan lakukan pembayaran melalui QR berikut.');
        }

        return redirect()->route('customer.checkout.success', $transaksi->id)
            ->with('success', 'Pesanan kamu sudah tercatat. Silakan bayar di kasir.');
    }

    /**
     * Halaman sukses / ringkasan transaksi customer.
     */
    public function success($id)
    {
        $transaksi = Transaction::with(['items.product', 'kasir'])->findOrFail($id);

        // Handle AJAX request untuk polling status
        if (request()->ajax() || request()->wantsJson()) {
            // Jika transaksi dibatalkan, return redirect URL
            if ($transaksi->order_status === 'dibatalkan') {
                return response()->json([
                    'redirect' => route('customer.checkout.failed', $transaksi->id)
                ]);
            }

            // Return status saat ini
            return response()->json([
                'status' => $transaksi->order_status,
                'payment_status' => $transaksi->payment_status,
            ]);
        }

        // Jika transaksi dibatalkan, redirect ke halaman gagal
        if ($transaksi->order_status === 'dibatalkan') {
            return redirect()->route('customer.checkout.failed', $transaksi->id);
        }

        if ($transaksi->order_status === 'selesai') {
            return view('customer.checkout-complete', [
                'transaksi' => $transaksi,
            ]);
        }

        if ($transaksi->metode_pembayaran === 'qris') {
            return redirect()->route('customer.checkout.qris', $transaksi->id)
                ->with('info', 'Silakan lakukan pembayaran melalui QRIS.');
        }

        return view('customer.checkout-success', [
            'transaksi' => $transaksi,
        ]);
    }

    /**
     * Halaman gagal / transaksi dibatalkan customer.
     */
    public function failed($id)
    {
        $transaksi = Transaction::with(['items.product', 'kasir'])->findOrFail($id);

        // Jika transaksi tidak dibatalkan, redirect sesuai status
        if ($transaksi->order_status !== 'dibatalkan') {
            return redirect()->route('customer.checkout.success', $transaksi->id);
        }

        return view('customer.checkout-failed', [
            'transaksi' => $transaksi,
        ]);
    }

    public function showQris($id)
    {
        $transaksi = Transaction::with(['items.product', 'kasir'])->findOrFail($id);

        if ($transaksi->order_status === 'selesai') {
            return view('customer.checkout-complete', [
                'transaksi' => $transaksi,
            ]);
        }

        if ($transaksi->metode_pembayaran !== 'qris') {
            return redirect()->route('customer.checkout.success', $transaksi->id);
        }

        return view('customer.checkout-qris', [
            'transaksi'     => $transaksi,
            'qrisImageUrl'  => $this->resolveQrisImageUrl(),
        ]);
    }

    public function confirmQrisPayment(Request $request, Transaction $transaksi)
    {
        if ($transaksi->metode_pembayaran !== 'qris') {
            abort(404);
        }

        if ($transaksi->order_status === 'selesai') {
            return view('customer.checkout-complete', [
                'transaksi' => $transaksi,
            ]);
        }

        if ($transaksi->order_status === 'pending') {
            $transaksi->update([
                'order_status' => 'menunggu_verifikasi',
            ]);
            // broadcast update to notify kasir rooms
            event(new \App\Events\TransactionUpdated($transaksi));
        }

        return redirect()->route('customer.checkout.qris', $transaksi->id)
            ->with('success', 'Status pesanan berubah menjadi menunggu verifikasi. Silakan tunjukkan bukti ke kasir.');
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

    /**
     * Dapatkan URL gambar QRIS dari konfigurasi / fallback placeholder.
     */
    protected function resolveQrisImageUrl(): string
    {
        $relativePath = config('app.qris_image_path', 'assets/qris.png');
        $absolutePath = public_path($relativePath);

        if ($relativePath && file_exists($absolutePath)) {
            return asset($relativePath);
        }

        return 'https://placehold.co/320x320/F97316/FFFFFF?text=Scan+QRIS';
    }
}
