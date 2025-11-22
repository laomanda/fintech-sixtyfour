<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    /**
     * Dashboard untuk kasir.
     */
    public function index(Request $request)
    {
        $kasir = $request->user();

        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        // Transaksi hari ini
        $transaksiHariIni = Transaction::where('kasir_id', $kasir->id)
            ->whereDate('created_at', $today)
            ->get();

        $jumlahTransaksiHariIni = $transaksiHariIni->count();
        $omzetHariIni = $transaksiHariIni->sum('total');
        
        // Rata-rata nominal transaksi hari ini
        $rataNominalHariIni = $jumlahTransaksiHariIni > 0 
            ? $omzetHariIni / $jumlahTransaksiHariIni 
            : 0;
        
        // Metode pembayaran favorit hari ini
        $metodeFavoritHariIni = $transaksiHariIni
            ->groupBy('metode_pembayaran')
            ->map->count()
            ->sortDesc()
            ->keys()
            ->first() ?? null;

        // Omzet kemarin
        $omzetKemarin = Transaction::where('kasir_id', $kasir->id)
            ->whereDate('created_at', $yesterday)
            ->sum('total');

        // Hitung persentase perubahan (bisa null kalau nggak ada pembanding)
        if ($omzetKemarin > 0) {
            $persenPerubahan = (($omzetHariIni - $omzetKemarin) / $omzetKemarin) * 100;
        } else {
            $persenPerubahan = null;
        }

        // Transaksi terbaru (5 terakhir)
        $transaksiTerbaru = Transaction::where('kasir_id', $kasir->id)
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        // Data untuk chart 7 hari (udah ada di versi lu sebelumnya)
        $weeklyRaw = Transaction::selectRaw('DATE(created_at) as tanggal, SUM(total) as total')
            ->where('kasir_id', $kasir->id)
            ->whereDate('created_at', '>=', now()->subDays(6)->toDateString())
            ->groupBy('tanggal')
            ->get()
            ->keyBy('tanggal');

        $period = collect();
        for ($i = 6; $i >= 0; $i--) {
            $period->push(Carbon::now()->subDays($i));
        }

        $chartLabels = $period->map(fn($date) => $date->translatedFormat('d M'));
        $chartValues = $period->map(fn($date) => (int) ($weeklyRaw->get($date->toDateString())->total ?? 0));
        
        // Data 7 hari terakhir
        $transaksi7Hari = Transaction::where('kasir_id', $kasir->id)
            ->whereDate('created_at', '>=', now()->subDays(6)->toDateString())
            ->get();
        
        $jumlahTransaksi7Hari = $transaksi7Hari->count();
        $totalOmzetMinggu = $transaksi7Hari->sum('total');

        return view('kasir.dashboard', [
            'kasir' => $kasir,
            'jumlahTransaksiHariIni' => $jumlahTransaksiHariIni,
            'omzetHariIni' => $omzetHariIni,
            'rataNominalHariIni' => $rataNominalHariIni,
            'metodeFavoritHariIni' => $metodeFavoritHariIni,
            'omzetKemarin' => $omzetKemarin,
            'persenPerubahan' => $persenPerubahan,
            'transaksiTerbaru' => $transaksiTerbaru,
            'jumlahTransaksi7Hari' => $jumlahTransaksi7Hari,
            'totalOmzetMinggu' => $totalOmzetMinggu,
            'chartLabels' => $chartLabels,
            'chartValues' => $chartValues,
        ]);
    }
}
