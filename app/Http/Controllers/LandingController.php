<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Gallery;
use App\Models\Review;
use App\Models\Transaction;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Halaman landing (home).
     */
    public function index()
    {
        $favoriteProducts = Product::where('status_aktif', true)
            ->with([
                'images' => function ($q) {
                    $q->orderBy('urutan');
                }
            ])
            ->withAvg([
                'reviews as reviews_avg_rating' => function ($q) {
                    $q->where('is_approved', true);
                }
            ], 'rating')
            ->withCount([
                'reviews as reviews_count' => function ($q) {
                    $q->where('is_approved', true);
                }
            ])
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('reviews_count')
            ->take(8)
            ->get();

        $galleries = Gallery::where('is_active', true)
            ->orderBy('urutan')
            ->take(8)
            ->get();

        $stats = [
            'total_products' => Product::where('status_aktif', true)->count(),
            'transactions_week' => Transaction::where('status', 'selesai')
                ->where('created_at', '>=', now()->subWeek())
                ->count(),
            'avg_rating' => (float) Review::where('is_approved', true)->avg('rating'),
            'total_reviews' => Review::where('is_approved', true)->count(),
        ];

        return view('landing.index', [
            'favoriteProducts' => $favoriteProducts,
            'galleries' => $galleries,
            'stats' => $stats,
        ]);
    }

    public function productList(Request $request)
    {
        $search = $request->input('search');

        $products = Product::query()
            ->where('status_aktif', true)
            ->when($search, function ($q) use ($search) {
                $q->where(function ($query) use ($search) {
                    $query->where('nama', 'like', "%{$search}%")
                        ->orWhere('deskripsi_singkat', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->with([
                'images' => function ($q) {
                    $q->orderBy('urutan');
                }
            ])
            ->withAvg([
                'reviews as reviews_avg_rating' => function ($q) {
                    $q->where('is_approved', true);
                }
            ], 'rating')
            ->withCount([
                'reviews as reviews_count' => function ($q) {
                    $q->where('is_approved', true);
                }
            ])
            ->latest('updated_at')
            ->paginate(12)
            ->appends(['search' => $search]); // keep query on pagination

        // Get latest products for hero section
        $latestProducts = Product::where('status_aktif', true)
            ->with([
                'images' => function ($q) {
                    $q->orderBy('urutan');
                }
            ])
            ->withAvg([
                'reviews as reviews_avg_rating' => function ($q) {
                    $q->where('is_approved', true);
                }
            ], 'rating')
            ->latest('updated_at')
            ->take(2)
            ->get();

        return view('landing.produk-grid', [
            'products' => $products,
            'search' => $search,
            'latestProducts' => $latestProducts,
        ]);
    }

    /**
     * Detail produk (sebelum pesan).
     */
    public function showProduct($id)
    {
        $product = Product::with([
            'images' => function ($q) {
                $q->orderBy('urutan');
            },
            'reviews' => function ($q) {
                $q->where('is_approved', true)
                    ->orderByDesc('created_at');
            }
        ])
            ->where('status_aktif', true)
            ->findOrFail($id);

        // Hitung reserved quantity di semua cart aktif (termasuk cart session sendiri)
        $reserved = \App\Models\CartItem::whereHas('cart', function ($q) {
            $q->where('status', 'aktif');
        })->where('product_id', $product->id)->sum('qty');

        // Available stock that can still be added/checked out (cannot be negative)
        $availableStock = max(0, $product->stok - $reserved);

        $reviews = $product->reviews;

        // Hitung average rating
        $averageRating = $reviews->count() > 0
            ? (float) $reviews->avg('rating')
            : 0.0;

        // Hitung rating counts per bintang
        $ratingCounts = $reviews->groupBy('rating')->map->count();

        return view('landing.produk-detail', [
            'product' => $product,
            'images' => $product->images,
            'reviews' => $reviews,
            'averageRating' => $averageRating,
            'ratingCounts' => $ratingCounts,
            'availableStock' => $availableStock,
        ]);
    }

    /**
     * Return product availability (JSON) — used by client to refresh stock in real time.
     */
    public function availability($id)
    {
        $product = Product::findOrFail($id);

        $reserved = \App\Models\CartItem::whereHas('cart', function ($q) {
            $q->where('status', 'aktif');
        })->where('product_id', $product->id)->sum('qty');

        $availableStock = max(0, $product->stok - $reserved);

        return response()->json([
            'available' => $availableStock,
            'stok' => $product->stok,
            'reserved' => $reserved,
        ]);
    }
}
