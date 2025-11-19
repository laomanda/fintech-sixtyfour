<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Halaman laporan + filter.
     */
    public function index(Request $request)
    {
        $tanggalMulai   = $request->input('tanggal_mulai', now()->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', now()->toDateString());
        $kasirId        = $request->input('kasir_id');
        $metode         = $request->input('metode_pembayaran');

        $query = Transaction::with('kasir')
            ->whereDate('created_at', '>=', $tanggalMulai)
            ->whereDate('created_at', '<=', $tanggalSelesai);

        if ($kasirId) {
            $query->where('kasir_id', $kasirId);
        }

        if ($metode) {
            $query->where('metode_pembayaran', $metode);
        }

        $transaksi = (clone $query)
            ->orderByDesc('created_at')
            ->paginate(20);

        $totalTransaksi = $query->count();
        $totalOmzet     = (clone $query)->sum('total');

        $daftarKasir = User::where('role', 'kasir')
            ->orderBy('nama')
            ->get();

        return view('admin.laporan.index', [
            'transaksi'      => $transaksi,
            'totalTransaksi' => $totalTransaksi,
            'totalOmzet'     => $totalOmzet,
            'daftarKasir'    => $daftarKasir,
            'filter'         => [
                'tanggal_mulai'    => $tanggalMulai,
                'tanggal_selesai'  => $tanggalSelesai,
                'kasir_id'         => $kasirId,
                'metode_pembayaran'=> $metode,
            ],
        ]);
    }

    /**
     * PRINT laporan (tanpa paginate, full list sesuai filter).
     */
    public function print(Request $request)
    {
        $tanggalMulai   = $request->input('tanggal_mulai', now()->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', now()->toDateString());
        $kasirId        = $request->input('kasir_id');
        $metode         = $request->input('metode_pembayaran');

        $query = Transaction::with('kasir')
            ->whereDate('created_at', '>=', $tanggalMulai)
            ->whereDate('created_at', '<=', $tanggalSelesai);

        if ($kasirId) {
            $query->where('kasir_id', $kasirId);
        }

        if ($metode) {
            $query->where('metode_pembayaran', $metode);
        }

        $transaksi = $query->orderBy('created_at')->get();

        $totalTransaksi = $transaksi->count();
        $totalOmzet     = $transaksi->sum('total');

        // Activity log
        ActivityLog::create([
            'user_id'    => $request->user()->id ?? null,
            'aksi'       => 'laporan_print',
            'deskripsi'  => sprintf(
                'Mencetak laporan penjualan periode %s s/d %s, kasir_id: %s, metode: %s',
                $tanggalMulai,
                $tanggalSelesai,
                $kasirId ?? '-',
                $metode ?? '-'
            ),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return view('admin.laporan.print', [
            'transaksi'      => $transaksi,
            'totalTransaksi' => $totalTransaksi,
            'totalOmzet'     => $totalOmzet,
            'filter'         => [
                'tanggal_mulai'    => $tanggalMulai,
                'tanggal_selesai'  => $tanggalSelesai,
                'kasir_id'         => $kasirId,
                'metode_pembayaran'=> $metode,
            ],
        ]);
    }
}
