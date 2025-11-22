<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CustomerCartController extends Controller
{
    /**
     * Ambil / buat cart aktif untuk customer (berdasarkan session_id).
     */
    protected function getCartForSession(Request $request): Cart
    {
        $sessionId = $request->session()->getId();

        $cart = Cart::with(['items.product.images'])
            ->whereNull('user_id')
            ->where('session_id', $sessionId)
            ->where('status', 'aktif')
            ->first();

        if (!$cart) {
            $cart = Cart::create([
                'user_id'    => null,
                'session_id' => $sessionId,
                'status'     => 'aktif',
            ]);

            $cart->load(['items.product.images']);
        }

        return $cart;
    }

    /**
     * Tampilkan keranjang customer.
     */
    public function index(Request $request)
    {
        $cart = $this->getCartForSession($request)->load('items.product.images');

        return view('customer.cart.index', [
            'cart'  => $cart,
            'items' => $cart->items,
        ]);
    }

    /**
     * Tambah produk ke cart (customer).
     */
    public function add(Request $request, $productId)
    {
        $cart = $this->getCartForSession($request);

        $data = $request->validate([
            'qty' => ['nullable', 'integer', 'min:1'],
        ]);

        $product = Product::where('status_aktif', true)->findOrFail($productId);

        $qty      = $data['qty'] ?? 1;

        if ($qty > $product->stok) {
            return redirect()->back()->with('error', 'Stok produk tidak mencukupi.');
        }

        $harga    = $product->harga;      // kolom 'harga' dari migration products
        $subtotal = $harga * $qty;

        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($item) {
            $newQty = $item->qty + $qty;

            if ($newQty > $product->stok) {
                return redirect()->back()->with('error', 'Stok produk tidak mencukupi.');
            }

            $item->update([
                'qty'      => $newQty,
                'harga'    => $harga,
                'subtotal' => $harga * $newQty,
            ]);
        } else {
            CartItem::create([
                'cart_id'    => $cart->id,
                'product_id' => $product->id,
                'qty'        => $qty,
                'harga'      => $harga,
                'subtotal'   => $subtotal,
            ]);
        }

        if ($request->boolean('redirect_checkout')) {
            return redirect()->route('customer.checkout.show');
        }

        return redirect()->back()
            ->with('success', 'Produk ditambahkan ke keranjang.');
    }

    /**
     * Update qty item di cart.
     */
    public function update(Request $request, CartItem $item)
    {
        $cart = $this->getCartForSession($request);

        // pastiin item ini beneran milik cart session ini
        if ($item->cart_id !== $cart->id) {
            abort(403);
        }

        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:0'],
        ]);

        $item->loadMissing('product');

        if ($data['qty'] > 0 && $item->product && $data['qty'] > $item->product->stok) {
            return redirect()->back()->with('error', 'Stok produk tidak mencukupi.');
        }

        if ($data['qty'] == 0) {
            $item->delete();

            return redirect()->route('customer.cart.index')
                ->with('success', 'Item dihapus dari keranjang.');
        }

        $item->update([
            'qty'      => $data['qty'],
            'subtotal' => $item->harga * $data['qty'],
        ]);

        return redirect()->route('customer.cart.index')
            ->with('success', 'Keranjang diperbarui.');
    }

    /**
     * Hapus 1 item dari cart.
     */
    public function destroy(Request $request, CartItem $item)
    {
        $cart = $this->getCartForSession($request);

        if ($item->cart_id !== $cart->id) {
            abort(403);
        }

        $item->delete();

        return redirect()->route('customer.cart.index')
            ->with('success', 'Item dihapus dari keranjang.');
    }

    /**
     * Kosongkan cart.
     */
    public function clear(Request $request)
    {
        $cart = $this->getCartForSession($request);

        $cart->items()->delete();

        return redirect()->route('customer.cart.index')
            ->with('success', 'Keranjang dikosongkan.');
    }
}
