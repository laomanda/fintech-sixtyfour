<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Dashboard untuk kasir.
     */
    public function index(Request $request)
    {
        $kasir = $request->user();

        $today = now()->toDateString();

        $transaksiHariIni = Transaction::where('kasir_id', $kasir->id)
            ->whereDate('created_at', $today)
            ->get();

        $jumlahTransaksiHariIni = $transaksiHariIni->count();
        $omzetHariIni           = $transaksiHariIni->sum('total');

        $transaksiTerbaru = Transaction::where('kasir_id', $kasir->id)
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        return view('kasir.dashboard', [
            'kasir'                  => $kasir,
            'jumlahTransaksiHariIni' => $jumlahTransaksiHariIni,
            'omzetHariIni'           => $omzetHariIni,
            'transaksiTerbaru'       => $transaksiTerbaru,
        ]);
    }
}
