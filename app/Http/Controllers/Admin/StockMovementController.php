<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function index()
    {
        $items = StockMovement::with(['product', 'user'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.stok.index', compact('items'));
    }

    public function create()
    {
        $produk = Product::orderBy('nama')->get();

        return view('admin.stok.create', compact('produk'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'tipe'       => ['required', 'in:restok,koreksi,retur'],
            'jumlah'     => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $user = $request->user();
        $stockMovement = null;

        DB::transaction(function () use ($data, $user, &$stockMovement) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);

            $jumlah = (int) $data['jumlah'];

            if ($data['tipe'] === 'restok') {
                $delta = $jumlah; // tambah stok
            } else {
                $delta = -$jumlah; // koreksi / retur → kurangi
            }

            $stokBaru = $product->stok + $delta;

            if ($stokBaru < 0) {
                abort(422, 'Stok tidak boleh kurang dari 0.');
            }

            $product->update([
                'stok' => $stokBaru,
            ]);

            $stockMovement = StockMovement::create([
                'product_id'  => $product->id,
                'tipe'        => $data['tipe'],
                'jumlah'      => $delta,
                'keterangan'  => $data['keterangan'] ?? null,
                'dibuat_oleh' => $user?->id,
            ]);
        });

        // Activity log
        ActivityLog::create([
            'user_id'    => $request->user()->id ?? null,
            'aksi'       => 'stok_movement',
            'deskripsi'  => sprintf(
                'Perubahan stok (%s) untuk produk ID %d, jumlah: %d',
                $stockMovement->tipe ?? $data['tipe'],
                $stockMovement->product_id ?? $data['product_id'],
                $stockMovement->jumlah ?? $data['jumlah']
            ),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.stok.index')
            ->with('success', 'Pergerakan stok berhasil dicatat.');
    }
}
