<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * List produk.
     */
    public function index(Request $request)
    {
        // Query utama produk (pakai card, jadi kita butuh foto & meta)
        $produk = Product::with(['images'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->orderBy('nama')
            ->paginate(12);

        // Statistik untuk top section
        $totalProduk = Product::count();
        $totalAktif = Product::where('status_aktif', true)->count();
        $totalNonaktif = Product::where('status_aktif', false)->count();
        $totalStok = Product::sum('stok');
        $stokTipis = Product::where('stok', '<=', 5)->count();
        $avgHarga = Product::avg('harga') ?? 0;

        return view('admin.produk.index', compact(
            'produk',
            'totalProduk',
            'totalAktif',
            'totalNonaktif',
            'totalStok',
            'stokTipis',
            'avgHarga',
        ));
    }

    /**
     * Form tambah produk.
     */
    public function create()
    {
        return view('admin.produk.create');
    }

    /**
     * Simpan produk baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'status_aktif' => ['required', 'boolean'],
            'images' => ['nullable', 'array', 'max:3'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data['slug'] = Str::slug($data['nama']) . '-' . Str::random(4);

        $product = Product::create([
            'nama' => $data['nama'],
            'slug' => $data['slug'],
            'deskripsi_singkat' => $data['deskripsi_singkat'] ?? null,
            'deskripsi' => $data['deskripsi'] ?? null,
            'harga' => $data['harga'],
            'stok' => $data['stok'],
            'status_aktif' => $data['status_aktif'],
        ]);

        if (!empty($data['images'])) {
            $urutan = 1;
            foreach ($data['images'] as $file) {
                $path = $file->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => 'storage/' . $path,
                    'urutan' => $urutan++,
                ]);
            }
        }

        // Activity log
        ActivityLog::create([
            'user_id' => $request->user()->id ?? null,
            'aksi' => 'produk_create',
            'deskripsi' => 'Menambahkan produk baru: ' . $product->nama,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Form edit produk.
     */
    public function edit(Product $product)
    {
        $product->load('images');

        return view('admin.produk.edit', compact('product'));
    }

    /**
     * Update produk.
     */
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'status_aktif' => ['required', 'boolean'],
            'images' => ['nullable', 'array', 'max:3'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $product->update([
            'nama' => $data['nama'],
            'deskripsi_singkat' => $data['deskripsi_singkat'] ?? null,
            'deskripsi' => $data['deskripsi'] ?? null,
            'harga' => $data['harga'],
            'stok' => $data['stok'],
            'status_aktif' => $data['status_aktif'],
        ]);

        if (!empty($data['images'])) {
            foreach ($product->images as $img) {
                if ($img->path && str_starts_with($img->path, 'storage/')) {
                    $relativePath = str_replace('storage/', '', $img->path);
                    Storage::disk('public')->delete($relativePath);
                }
                $img->delete();
            }

            $urutan = 1;
            foreach ($data['images'] as $file) {
                $path = $file->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => 'storage/' . $path,
                    'urutan' => $urutan++,
                ]);
            }
        }

        // Activity log
        ActivityLog::create([
            'user_id' => $request->user()->id ?? null,
            'aksi' => 'produk_update',
            'deskripsi' => 'Mengubah data produk: ' . $product->nama,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Hapus produk.
     */
    public function destroy(Request $request, Product $product)
    {
        $product->load('images');

        $namaProduk = $product->nama;

        foreach ($product->images as $img) {
            if ($img->path && str_starts_with($img->path, 'storage/')) {
                $relativePath = str_replace('storage/', '', $img->path);
                Storage::disk('public')->delete($relativePath);
            }
            $img->delete();
        }

        $product->delete();

        // Activity log
        ActivityLog::create([
            'user_id' => $request->user()->id ?? null,
            'aksi' => 'produk_delete',
            'deskripsi' => 'Menghapus produk: ' . $namaProduk,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
