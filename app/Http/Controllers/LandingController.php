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
            ->with(['images' => function ($q) {
                $q->orderBy('urutan');
            }])
            ->withAvg(['reviews as reviews_avg_rating' => function ($q) {
                $q->where('is_approved', true);
            }], 'rating')
            ->withCount(['reviews as reviews_count' => function ($q) {
                $q->where('is_approved', true);
            }])
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('reviews_count')
            ->take(8)
            ->get();

        $galleries = Gallery::where('is_active', true)
            ->orderBy('urutan')
            ->take(8)
            ->get();

        $stats = [
            'total_products'      => Product::where('status_aktif', true)->count(),
            'transactions_week'   => Transaction::where('status', 'selesai')
                ->where('created_at', '>=', now()->subWeek())
                ->count(),
            'avg_rating'          => (float) Review::where('is_approved', true)->avg('rating'),
            'total_reviews'       => Review::where('is_approved', true)->count(),
        ];

        return view('landing.index', [
            'favoriteProducts' => $favoriteProducts,
            'galleries'        => $galleries,
            'stats'            => $stats,
        ]);
    }

    public function productList()
    {
        $products = Product::where('status_aktif', true)
            ->with(['images' => function ($q) {
                $q->orderBy('urutan');
            }])
            ->withAvg(['reviews as reviews_avg_rating' => function ($q) {
                $q->where('is_approved', true);
            }], 'rating')
            ->withCount(['reviews as reviews_count' => function ($q) {
                $q->where('is_approved', true);
            }])
            ->latest('updated_at')
            ->paginate(12);

        return view('landing.produk-grid', [
            'products' => $products,
        ]);
    }

    /**
     * Detail produk (sebelum pesan).
     */
    public function showProduct($id)
    {
        $product = Product::with(['images' => function ($q) {
                $q->orderBy('urutan');
            }, 'reviews' => function ($q) {
                $q->where('is_approved', true)
                  ->orderByDesc('created_at');
            }])
            ->where('status_aktif', true)
            ->findOrFail($id);

        return view('landing.produk-detail', [
            'product' => $product,
            'images'  => $product->images,
            'reviews' => $product->reviews,
        ]);
    }
}
