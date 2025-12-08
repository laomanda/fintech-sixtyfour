<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        $cart = $this->getCartForSession($request);
        // Load items agar data segar
        $items = $cart->items;

        return view('customer.cart.index', [
            'cart'  => $cart,
            'items' => $items,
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

        // hitung reserved qty oleh carts selain session ini (agar tidak double-count milik kita)
        $sessionId = $request->session()->getId();
        $reservedByOthers = CartItem::whereHas('cart', function ($q) use ($sessionId) {
            $q->where('status', 'aktif')
                ->where('session_id', '!=', $sessionId);
        })->where('product_id', $product->id)->sum('qty');

        $availableForAdd = max(0, $product->stok - $reservedByOthers);

        if ($qty > $availableForAdd) {
            return redirect()->back()->with('error', 'Stok produk tidak mencukupi.');
        }

        $harga    = $product->harga;      // kolom 'harga' dari migration products
        $subtotal = $harga * $qty;

        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();
        // Wrap add/update in a DB transaction and re-check reserved amount to reduce race condition windows
        try {
            DB::transaction(function () use ($cart, $product, $qty, $harga, $subtotal, $request) {
                // recompute reserved by others to ensure fresh data in transaction
                $sessionId = $request->session()->getId();
                $reservedByOthersLocal = CartItem::whereHas('cart', function ($q) use ($sessionId) {
                    $q->where('status', 'aktif')
                        ->where('session_id', '!=', $sessionId);
                })->where('product_id', $product->id)->sum('qty');

                $itemLocal = CartItem::where('cart_id', $cart->id)
                    ->where('product_id', $product->id)
                    ->first();

                if ($itemLocal) {
                    $newQty = $itemLocal->qty + $qty;

                    if ($newQty > $product->stok - $reservedByOthersLocal) {
                        throw new \Exception('Stok produk tidak mencukupi.');
                    }

                    $itemLocal->update([
                        'qty'      => $newQty,
                        'harga'    => $harga,
                        'subtotal' => $harga * $newQty,
                    ]);
                } else {
                    if ($qty > $product->stok - $reservedByOthersLocal) {
                        throw new \Exception('Stok produk tidak mencukupi.');
                    }

                    CartItem::create([
                        'cart_id'    => $cart->id,
                        'product_id' => $product->id,
                        'qty'        => $qty,
                        'harga'      => $harga,
                        'subtotal'   => $subtotal,
                    ]);
                }
            });
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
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

        if ($item->cart_id !== $cart->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:0'],
        ]);

        $item->loadMissing('product');

        // Logic cek stok (sama seperti sebelumnya)
        if ($data['qty'] > 0 && $item->product) {
            $sessionId = $request->session()->getId();
            $reservedByOthers = CartItem::whereHas('cart', function ($q) use ($sessionId) {
                $q->where('status', 'aktif')->where('session_id', '!=', $sessionId);
            })->where('product_id', $item->product->id)->sum('qty');

            if ($data['qty'] > $item->product->stok - $reservedByOthers) {
                // Return Error JSON jika Ajax
                if ($request->wantsJson()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Stok produk tidak mencukupi.',
                        'current_qty' => $item->qty
                    ], 422);
                }
                return redirect()->back()->with('error', 'Stok produk tidak mencukupi.');
            }
        }

        // Jika qty 0, hapus
        if ($data['qty'] == 0) {
            $item->delete();
            $message = 'Item dihapus dari keranjang.';
        } else {
            $item->update([
                'qty'      => $data['qty'],
                'subtotal' => $item->harga * $data['qty'],
            ]);
            $message = 'Keranjang diperbarui.';
        }

        // RESPONS JSON UNTUK AJAX
        if ($request->wantsJson()) {
            $totals = $this->getCartTotals($cart);

            return response()->json(array_merge($totals, [
                'status' => 'success',
                'message' => $message,
                // Data spesifik item ini
                'item_subtotal' => 'Rp' . number_format($item->harga * $data['qty'], 0, ',', '.'),
                'removed' => $data['qty'] == 0
            ]));
        }

        return redirect()->route('customer.cart.index')->with('success', $message);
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

        if ($request->wantsJson()) {
            $totals = $this->getCartTotals($cart);
            return response()->json(array_merge($totals, [
                'status' => 'success',
                'message' => 'Item dihapus dari keranjang.'
            ]));
        }

        return redirect()->route('customer.cart.index')->with('success', 'Item dihapus dari keranjang.');
    }

    /**
     * Kosongkan cart.
     */
    public function clear(Request $request)
    {
        $cart = $this->getCartForSession($request);
        $cart->items()->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Keranjang dikosongkan.',
                'totalItems' => 0,
                'totalHargaFmt' => 'Rp0'
            ]);
        }

        return redirect()->route('customer.cart.index')->with('success', 'Keranjang dikosongkan.');
    }

    private function getCartTotals(Cart $cart)
    {
        // Pastikan relasi items ter-refresh
        $cart->load('items');

        $totalItems = $cart->items->sum('qty');
        $totalHarga = $cart->items->sum('subtotal');

        return [
            'totalItems' => $totalItems,
            'totalHargaRaw' => $totalHarga,
            'totalHargaFmt' => 'Rp' . number_format($totalHarga, 0, ',', '.'),
        ];
    }
}
