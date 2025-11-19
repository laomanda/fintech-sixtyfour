<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Ambil / buat cart aktif untuk kasir.
     */
    protected function getCartForKasir($kasirId): Cart
    {
        return Cart::firstOrCreate(
            [
                'user_id' => $kasirId,
                'status'  => 'aktif',
            ],
            [
                'session_id' => null,
            ]
        );
    }

    /**
     * Tampilkan cart kasir.
     */
    public function index(Request $request)
    {
        $kasir   = $request->user();
        $cart    = $this->getCartForKasir($kasir->id)->load('items.product');
        $produk  = Product::where('status_aktif', true)
            ->orderBy('nama')
            ->get();

        return view('kasir.cart.index', [
            'cart'   => $cart,
            'items'  => $cart->items,
            'produk' => $produk,
        ]);
    }

    /**
     * Tambah produk ke cart.
     */
    public function add(Request $request, $productId)
    {
        $kasir = $request->user();
        $cart  = $this->getCartForKasir($kasir->id);

        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::where('status_aktif', true)->findOrFail($productId);

        $qty      = $data['qty'];
        $harga    = $product->harga;
        $subtotal = $harga * $qty;

        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($item) {
            $newQty = $item->qty + $qty;
            $item->update([
                'qty'      => $newQty,
                'harga'    => $harga,
                'subtotal' => $harga * $newQty,
            ]);
        } else {
            $item = CartItem::create([
                'cart_id'    => $cart->id,
                'product_id' => $product->id,
                'qty'        => $qty,
                'harga'      => $harga,
                'subtotal'   => $subtotal,
            ]);
        }

        // Activity log
        ActivityLog::create([
            'user_id'    => $kasir->id,
            'aksi'       => 'kasir_cart_add',
            'deskripsi'  => 'Menambahkan produk ke cart: ' . $product->nama . ' (qty: ' . $item->qty . ')',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('kasir.cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke cart.');
    }

    /**
     * Update qty item.
     */
    public function update(Request $request, CartItem $item)
    {
        $kasir = $request->user();
        $cart  = $this->getCartForKasir($kasir->id);

        if ($item->cart_id !== $cart->id) {
            abort(403);
        }

        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:0'],
        ]);

        if ($data['qty'] == 0) {
            $namaProduk = $item->product->nama ?? 'Produk';
            $item->delete();

            ActivityLog::create([
                'user_id'    => $kasir->id,
                'aksi'       => 'kasir_cart_remove',
                'deskripsi'  => 'Menghapus item dari cart: ' . $namaProduk,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return redirect()->route('kasir.cart.index')
                ->with('success', 'Item dihapus dari cart.');
        }

        $item->update([
            'qty'      => $data['qty'],
            'subtotal' => $item->harga * $data['qty'],
        ]);

        ActivityLog::create([
            'user_id'    => $kasir->id,
            'aksi'       => 'kasir_cart_update',
            'deskripsi'  => 'Mengubah qty item cart: ' . ($item->product->nama ?? 'Produk') . ' menjadi ' . $data['qty'],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('kasir.cart.index')
            ->with('success', 'Cart berhasil diperbarui.');
    }

    /**
     * Hapus 1 item dari cart.
     */
    public function destroy(Request $request, CartItem $item)
    {
        $kasir = $request->user();
        $cart  = $this->getCartForKasir($kasir->id);

        if ($item->cart_id !== $cart->id) {
            abort(403);
        }

        $namaProduk = $item->product->nama ?? 'Produk';
        $item->delete();

        ActivityLog::create([
            'user_id'    => $kasir->id,
            'aksi'       => 'kasir_cart_remove',
            'deskripsi'  => 'Menghapus item dari cart: ' . $namaProduk,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('kasir.cart.index')
            ->with('success', 'Item dihapus dari cart.');
    }

    /**
     * Kosongkan cart.
     */
    public function clear(Request $request)
    {
        $kasir = $request->user();
        $cart  = $this->getCartForKasir($kasir->id);

        $cart->items()->delete();

        ActivityLog::create([
            'user_id'    => $kasir->id,
            'aksi'       => 'kasir_cart_clear',
            'deskripsi'  => 'Mengosongkan seluruh cart kasir.',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('kasir.cart.index')
            ->with('success', 'Cart dikosongkan.');
    }
}
