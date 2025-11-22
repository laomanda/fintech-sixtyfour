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

        $tanggalMulai   = $request->input('tanggal_mulai', now()->subDays(6)->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', now()->toDateString());
        $metode         = $request->input('metode_pembayaran');

        $query = Transaction::where('kasir_id', $kasir->id)
            ->whereDate('created_at', '>=', $tanggalMulai)
            ->whereDate('created_at', '<=', $tanggalSelesai);

        if ($metode) {
            $query->where('metode_pembayaran', $metode);
        }

        $transaksi = (clone $query)
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $totalTransaksi = (clone $query)->count();
        $totalOmzet     = (clone $query)->sum('total');

        $chartRaw = Transaction::selectRaw('DATE(created_at) as tanggal, SUM(total) as total')
            ->where('kasir_id', $kasir->id)
            ->whereDate('created_at', '>=', $tanggalMulai)
            ->whereDate('created_at', '<=', $tanggalSelesai)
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

        $chartLabels = $period->map(fn ($date) => $date->translatedFormat('d M'));
        $chartValues = $period->map(function ($date) use ($chartRaw) {
            return (int) ($chartRaw->get($date->toDateString())->total ?? 0);
        });

        return view('kasir.laporan.index', [
            'transaksi'      => $transaksi,
            'summary'        => [
                'total_transaksi' => $totalTransaksi,
                'total_omzet'     => $totalOmzet,
            ],
            'filter'         => [
                'tanggal_mulai'    => $tanggalMulai,
                'tanggal_selesai'  => $tanggalSelesai,
                'metode_pembayaran'=> $metode,
            ],
            'chartLabels'    => $chartLabels,
            'chartValues'    => $chartValues,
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
            ->whereDate('created_at', '<=', $tanggalSelesai);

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
            'metode_pembayaran'=> $metode,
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

