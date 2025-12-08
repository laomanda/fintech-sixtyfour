<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LaporanController extends Controller
{
    /**
     * Laporan khusus kasir (hanya transaksi milik kasir login).
     */
    public function index(Request $request)
    {
        $kasir = $request->user();

        // Default: 7 hari terakhir
        $tanggalMulai   = $request->input('tanggal_mulai', now()->subDays(6)->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', now()->toDateString());
        $metode         = $request->input('metode_pembayaran');
        $sort           = $request->input('sort', 'tanggal_desc'); // <— TAMBAHAN

        $query = Transaction::where('kasir_id', $kasir->id)
            ->whereDate('created_at', '>=', $tanggalMulai)
            ->whereDate('created_at', '<=', $tanggalSelesai)
            ->where('order_status', '!=', 'dibatalkan');

        if ($metode) {
            $query->where('metode_pembayaran', $metode);
        }

        // ==== SUMMARY ====
        $baseQuery = clone $query;

        $totalTransaksi = (clone $baseQuery)->count();
        $totalOmzet     = (clone $baseQuery)->sum('total');

        // breakdown metode (buat card Cash vs QRIS)
        $cashQuery = (clone $baseQuery)->where('metode_pembayaran', 'cash');
        $qrisQuery = (clone $baseQuery)->where('metode_pembayaran', 'qris');

        $summary = [
            'total_transaksi' => $totalTransaksi,
            'total_omzet'     => (int) $totalOmzet,
            'count_cash'      => $cashQuery->count(),
            'total_cash'      => (int) $cashQuery->sum('total'),
            'count_qris'      => $qrisQuery->count(),
            'total_qris'      => (int) $qrisQuery->sum('total'),
        ];

        // ==== SORTING TABEL ====
        switch ($sort) {
            case 'tanggal_asc':
                $query->orderBy('created_at', 'asc');
                break;
            case 'total_desc':
                $query->orderBy('total', 'desc');
                break;
            case 'total_asc':
                $query->orderBy('total', 'asc');
                break;
            default: // 'tanggal_desc'
                $query->orderBy('created_at', 'desc');
                break;
        }

        $transaksi = $query->paginate(15)->withQueryString();

        // ==== DATA CHART ====
        $chartRaw = (clone $baseQuery)
            ->selectRaw('DATE(created_at) as tanggal, SUM(total) as total')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->keyBy('tanggal');

        $period = collect();
        $start  = Carbon::createFromFormat('Y-m-d', $tanggalMulai);
        $end    = Carbon::createFromFormat('Y-m-d', $tanggalSelesai);

        while ($start->lte($end)) {
            $period->push($start->copy());
            $start->addDay();
        }

        $chartLabels = $period->map(fn($date) => $date->translatedFormat('d M'));
        $chartValues = $period->map(function ($date) use ($chartRaw) {
            return (int) ($chartRaw->get($date->toDateString())->total ?? 0);
        });

        return view('kasir.laporan.index', [
            'transaksi'   => $transaksi,
            'summary'     => $summary,
            'filter'      => [
                'tanggal_mulai'     => $tanggalMulai,
                'tanggal_selesai'   => $tanggalSelesai,
                'metode_pembayaran' => $metode,
                'sort'              => $sort,          // <— PENTING
            ],
            'chartLabels' => $chartLabels,
            'chartValues' => $chartValues,
        ]);
    }

    /**
     * PRINT laporan kasir (PDF/Print view).
     */
    public function print(Request $request)
    {
        $kasir = $request->user();

        $tanggalMulai   = $request->input('tanggal_mulai', now()->subDays(6)->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', now()->toDateString());
        $metode         = $request->input('metode_pembayaran');

        $query = Transaction::where('kasir_id', $kasir->id)
            ->whereDate('created_at', '>=', $tanggalMulai)
            ->whereDate('created_at', '<=', $tanggalSelesai)
            ->where('order_status', '!=', 'dibatalkan'); // Jangan tampilkan transaksi yang dibatalkan

        if ($metode) {
            $query->where('metode_pembayaran', $metode);
        }

        $transaksi = $query->orderBy('created_at')->get();

        // Tambahkan data jumlah_bayar dan kembalian untuk transaksi cash
        $transaksi->transform(function ($trx) {
            if ($trx->metode_pembayaran === 'cash') {
                // Cek session untuk data pembayaran
                $lastPayment = session('last_payment_' . $trx->id);
                if ($lastPayment) {
                    $trx->jumlah_bayar = $lastPayment['jumlah_bayar'] ?? $trx->total;
                    $trx->kembalian = $lastPayment['kembalian'] ?? 0;
                } else {
                    // Default jika tidak ada di session
                    $trx->jumlah_bayar = $trx->total;
                    $trx->kembalian = 0;
                }
            } else {
                $trx->jumlah_bayar = null;
                $trx->kembalian = null;
            }
            return $trx;
        });

        $totalTransaksi = $transaksi->count();
        $totalOmzet     = $transaksi->sum('total');

        // Hitung total kembalian untuk transaksi cash
        $totalKembalian = $transaksi->where('metode_pembayaran', 'cash')->sum('kembalian');

        $filter = [
            'tanggal_mulai'    => $tanggalMulai,
            'tanggal_selesai'  => $tanggalSelesai,
            'metode_pembayaran' => $metode,
        ];

        // Cek apakah request PDF
        $format = $request->input('format', 'print'); // 'print' atau 'pdf'

        if ($format === 'pdf') {
            return $this->generatePdf($transaksi, $totalTransaksi, $totalOmzet, $totalKembalian, $filter, $kasir);
        }

        return view('kasir.laporan.print', [
            'transaksi'      => $transaksi,
            'totalTransaksi' => $totalTransaksi,
            'totalOmzet'     => $totalOmzet,
            'totalKembalian' => $totalKembalian,
            'filter'         => $filter,
            'kasir'          => $kasir,
        ]);
    }

    /**
     * Generate PDF laporan kasir.
     */
    protected function generatePdf($transaksi, $totalTransaksi, $totalOmzet, $totalKembalian, $filter, $kasir)
    {
        $html = view('kasir.laporan.print', [
            'transaksi'      => $transaksi,
            'totalTransaksi' => $totalTransaksi,
            'totalOmzet'     => $totalOmzet,
            'totalKembalian' => $totalKembalian,
            'filter'         => $filter,
            'kasir'          => $kasir,
            'format'         => 'pdf', // Flag untuk PDF
        ])->render();

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);

        // Set paper size: A4
        $dompdf->setPaper('A4', 'portrait');

        $dompdf->render();

        $filename = 'Laporan-Kasir-' . $kasir->nama . '-' . now()->format('YmdHis') . '.pdf';

        return $dompdf->stream($filename, ['Attachment' => false]);
    }
}
