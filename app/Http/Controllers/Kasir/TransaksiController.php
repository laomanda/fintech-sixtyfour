<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Cart;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /**
     * Ambil cart aktif untuk kasir.
     */
    protected function getCartForKasir($kasirId): ?Cart
    {
        return Cart::with('items.product.images')
            ->where('user_id', $kasirId)
            ->where('status', 'aktif')
            ->first();
    }

    /**
     * Halaman checkout transaksi (dari cart).
     */
    public function create(Request $request)
    {
        $kasir = $request->user();
        $cart  = $this->getCartForKasir($kasir->id);

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('kasir.cart.index')
                ->with('error', 'Cart masih kosong.');
        }

        return view('kasir.transaksi.checkout', [
            'kasir'         => $kasir,
            'cart'          => $cart,
            'items'         => $cart->items,
            'qrisImageUrl'  => $this->resolveQrisImageUrl(),
        ]);
    }

    /**
     * Proses simpan transaksi.
     */
    public function store(Request $request)
    {
        $kasir = $request->user();
        $cart  = $this->getCartForKasir($kasir->id);

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('kasir.cart.index')
                ->with('error', 'Cart masih kosong.');
        }

        $data = $request->validate([
            'customer_nama'      => ['required', 'string', 'max:100'],
            'customer_no_hp'     => ['required', 'string', 'max:20'],
            'metode_pembayaran'  => ['required', 'in:cash,qris'],
        ]);

        $total = $cart->items->sum('subtotal');

        $kodeTransaksi = $this->generateKodeTransaksi();

        $transaksi = null;

        try {
            DB::transaction(function () use ($cart, $kasir, $data, $total, $kodeTransaksi, &$transaksi, $request) {
                $transaksi = Transaction::create([
                    'kode_transaksi'    => $kodeTransaksi,
                    'kasir_id'          => $kasir->id,
                    'customer_nama'     => $data['customer_nama'],
                    'customer_no_hp'    => $data['customer_no_hp'],
                    'total'             => $total,
                    'metode_pembayaran' => $data['metode_pembayaran'],
                    'status'            => 'selesai',
                ]);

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

                $cart->update([
                    'status' => 'checkout',
                ]);

                $cart->items()->delete();

                ActivityLog::create([
                    'user_id'    => $kasir->id,
                    'aksi'       => 'buat_transaksi',
                    'deskripsi'  => 'Kasir membuat transaksi ' . $transaksi->kode_transaksi,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);
            });
        } catch (\Exception $e) {
            return redirect()->route('kasir.cart.index')
                ->with('error', $e->getMessage());
        }

        return redirect()->route('kasir.transaksi.show', $transaksi->id)
            ->with('success', 'Transaksi berhasil dibuat.');
    }

    /**
     * Tampilkan detail transaksi / nota.
     */
    public function show(Transaction $transaksi)
    {
        $transaksi->load(['items.product', 'kasir']);

        return view('kasir.transaksi.show', [
            'transaksi' => $transaksi,
        ]);
    }

    /**
     * PRINT STRUK transaksi (PDF atau Print view).
     */
    public function print(Request $request, Transaction $transaksi)
    {
        $transaksi->load(['items.product', 'kasir']);

        // Ambil jumlah bayar dan kembalian dari query parameter, session, atau default ke total
        $jumlah_bayar = $request->input('jumlah_bayar');
        
        // Cek session untuk data pembayaran terakhir
        if (!$jumlah_bayar && session('last_payment_' . $transaksi->id)) {
            $lastPayment = session('last_payment_' . $transaksi->id);
            $jumlah_bayar = $lastPayment['jumlah_bayar'] ?? null;
        }
        
        // Untuk transaksi cash, selalu tampilkan jumlah bayar dan kembalian
        // Default ke total jika tidak ada jumlah_bayar
        if (!$jumlah_bayar) {
            $jumlah_bayar = $transaksi->total;
        }
        
        $jumlah_bayar = (float) $jumlah_bayar;
        $kembalian = $jumlah_bayar - $transaksi->total;

        // Cek apakah request PDF
        $format = $request->input('format', 'print'); // 'print' atau 'pdf'

        if ($format === 'pdf') {
            return $this->generatePdf($transaksi, $jumlah_bayar, $kembalian);
        }

        // Default: return view untuk print
        return view('kasir.transaksi.print', [
            'transaksi' => $transaksi,
            'jumlah_bayar' => $jumlah_bayar,
            'kembalian' => $kembalian,
        ]);
    }

    /**
     * Generate PDF struk transaksi.
     */
    protected function generatePdf(Transaction $transaksi, $jumlah_bayar, $kembalian)
    {
        $transaksi->load(['items.product', 'kasir']);

        $html = view('kasir.transaksi.print', [
            'transaksi' => $transaksi,
            'jumlah_bayar' => $jumlah_bayar,
            'kembalian' => $kembalian,
            'format' => 'pdf', // Flag untuk PDF
        ])->render();

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        
        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        
        // Set paper size: 80mm width (226.77pt), auto height
        $dompdf->setPaper([0, 0, 226.77, 841.89], 'portrait');
        
        $dompdf->render();

        $filename = 'Struk-' . $transaksi->kode_transaksi . '-' . now()->format('YmdHis') . '.pdf';

        return $dompdf->stream($filename, ['Attachment' => false]);
    }

    /**
     * List transaksi kasir.
     */
    public function index(Request $request)
    {
        $kasir = $request->user();

        $tanggalMulai   = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');

        $query = Transaction::where('kasir_id', $kasir->id);

        if ($tanggalMulai) {
            $query->whereDate('created_at', '>=', $tanggalMulai);
        }

        if ($tanggalSelesai) {
            $query->whereDate('created_at', '<=', $tanggalSelesai);
        }

        $transaksi = $query->orderByDesc('created_at')->paginate(20);

        return view('kasir.transaksi.index', [
            'transaksi'      => $transaksi,
            'tanggal_mulai'  => $tanggalMulai,
            'tanggal_selesai'=> $tanggalSelesai,
        ]);
    }

    /**
     * Generate kode transaksi unik.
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
     * Reuseable resolver untuk URL QRIS.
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
