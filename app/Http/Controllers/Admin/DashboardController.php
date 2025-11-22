<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\TransactionItem;
use App\Models\Review;
use App\Models\Transaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Dashboard untuk admin.
     */
    public function index()
    {
        $totalProduk = Product::count();
        $totalStok = Product::sum('stok');
        $totalTransaksi = Transaction::count();
        $totalUlasan = Review::count();
        $avgRating = Review::avg('rating') ?? 0;

        $latestReview = Review::with('product')
            ->latest('created_at')
            ->first();

        $today = now()->toDateString();
        $transaksiHariIni = Transaction::whereDate('created_at', $today)->count();
        $omzetHariIni = Transaction::whereDate('created_at', $today)->sum('total');

        $transaksiTerbaru = Transaction::with('kasir')
            ->orderByDesc('created_at')
            ->take(4)
            ->get();

        $produkStokRendah = Product::where('stok', '<=', 5)
            ->orderBy('stok')
            ->take(10)
            ->get();

        $chartLabels = [];
        $chartValues = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $label = $month->translatedFormat('M Y');
            $chartLabels[] = $label;

            $start = $month->copy()->startOfMonth();
            $end = $month->copy()->endOfMonth();

            $total = Transaction::whereBetween('created_at', [$start, $end])->sum('total');
            $chartValues[] = (float) $total;
        }

        $topProducts = TransactionItem::selectRaw('product_id, SUM(qty) as total_terjual')
            ->groupBy('product_id')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->with('product') // pastikan relasi ke Product ada
            ->get()
            ->map(function ($item) {
                return (object) [
                    'nama' => $item->product->nama ?? '-',
                    'harga' => $item->product->harga ?? 0,
                    'total_terjual' => $item->total_terjual,
                ];
            });

        return view('admin.dashboard', [
            'totalProduk' => $totalProduk,
            'totalStok' => $totalStok,
            'totalTransaksi' => $totalTransaksi,
            'totalUlasan' => $totalUlasan,
            'avgRating' => $avgRating,
            'latestReview' => $latestReview,
            'transaksiHariIni' => $transaksiHariIni,
            'omzetHariIni' => $omzetHariIni,
            'transaksiTerbaru' => $transaksiTerbaru,
            'produkStokRendah' => $produkStokRendah,
            'chartLabels' => $chartLabels,
            'chartValues' => $chartValues,
            'topProducts' => $topProducts ?? null, 
        ]);
    }
}
