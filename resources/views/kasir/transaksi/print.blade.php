<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kasir | Kantin donaTea</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            @page {
                size: A4;
                margin: 1cm;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-white text-slate-800 text-xs font-sans antialiased p-6 mx-auto max-w-[210mm]">

    <!-- HEADER / KOP SURAT -->
    <header class="border-b-2 border-slate-800 pb-4 mb-6">
        <div class="flex justify-between items-end">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-wide uppercase">Kantin donaTea</h1>
                <p class="text-slate-500 mt-1">kantindonatea@gmail.com</p>
            </div>
            <div class="text-right">
                <h2 class="text-lg font-bold text-slate-700 uppercase">Laporan Shift Kasir</h2>
                <p class="text-slate-500">Dicetak: {{ now()->format('d M Y H:i') }}</p>
            </div>
        </div>
    </header>

    <!-- INFORMASI UMUM -->
    <div class="bg-slate-50 border border-slate-200 rounded p-4 mb-6">
        <div class="grid grid-cols-2 gap-4">
            <!-- Kolom Kiri -->
            <div>
                <table class="w-full">
                    <tr>
                        <td class="w-24 text-slate-500 py-1">Nama Kasir</td>
                        <td class="font-semibold text-slate-800">: {{ $kasir->nama }}</td>
                    </tr>
                    <tr>
                        <td class="text-slate-500 py-1">Email</td>
                        <td class="text-slate-800">: {{ $kasir->email }}</td>
                    </tr>
                </table>
            </div>
            <!-- Kolom Kanan -->
            <div>
                <table class="w-full">
                    <tr>
                        <td class="w-24 text-slate-500 py-1">Periode</td>
                        <td class="font-semibold text-slate-800">
                            : {{ date('d M Y', strtotime($filter['tanggal_mulai'])) }} - {{ date('d M Y', strtotime($filter['tanggal_selesai'])) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="text-slate-500 py-1">Filter Metode</td>
                        <td class="text-slate-800">
                            : {{ $filter['metode_pembayaran'] ? strtoupper($filter['metode_pembayaran']) : 'SEMUA' }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    @if($transaksi->isEmpty())
        <div class="text-center py-12 border border-dashed border-slate-300 rounded text-slate-500">
            <p class="text-sm">Tidak ada transaksi pada periode ini.</p>
        </div>
    @else
        <!-- TABEL TRANSAKSI -->
        <div class="mb-6">
            <table class="w-full border-collapse text-[11px]">
                <thead>
                    <tr class="bg-slate-100 border-y border-slate-300 text-slate-600 uppercase tracking-wider">
                        <th class="py-2 px-2 text-left font-bold">Waktu</th>
                        <th class="py-2 px-2 text-left font-bold">Kode / Pelanggan</th>
                        <th class="py-2 px-2 text-center font-bold">Metode</th>
                        <th class="py-2 px-2 text-right font-bold">Total</th>
                        <th class="py-2 px-2 text-right font-bold">Bayar</th>
                        <th class="py-2 px-2 text-right font-bold">Kembali</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($transaksi as $trx)
                        <tr class="hover:bg-slate-50">
                            <td class="py-2 px-2 align-top whitespace-nowrap">
                                {{ $trx->created_at->format('d/m/y H:i') }}
                            </td>
                            <td class="py-2 px-2 align-top">
                                <div class="font-semibold text-slate-700">#{{ $trx->kode_transaksi ?? $trx->id }}</div>
                                <div class="text-slate-500 text-[10px]">{{ $trx->customer_nama }}</div>
                            </td>
                            <td class="py-2 px-2 align-top text-center">
                                <span class="px-2 py-0.5 rounded border text-[10px] font-bold
                                    {{ $trx->metode_pembayaran === 'qris' ? 'bg-orange-50 border-orange-200 text-orange-700' : 'bg-gray-50 border-gray-200 text-gray-600' }}">
                                    {{ strtoupper($trx->metode_pembayaran) }}
                                </span>
                            </td>
                            <td class="py-2 px-2 align-top text-right font-medium text-slate-800">
                                Rp{{ number_format($trx->total, 0, ',', '.') }}
                            </td>
                            <td class="py-2 px-2 align-top text-right text-slate-500">
                                @if($trx->metode_pembayaran === 'cash' && isset($trx->jumlah_bayar))
                                    {{ number_format($trx->jumlah_bayar, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="py-2 px-2 align-top text-right text-slate-500">
                                @if($trx->metode_pembayaran === 'cash' && isset($trx->kembalian))
                                    {{ number_format($trx->kembalian, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- RINGKASAN KEUANGAN -->
        <div class="flex justify-end break-inside-avoid">
            <div class="w-2/3 sm:w-1/2 bg-slate-50 rounded border border-slate-200 p-4">
                <h3 class="font-bold text-slate-700 border-b border-slate-200 pb-2 mb-2 uppercase text-xs">Ringkasan Penjualan</h3>
                
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Jumlah Transaksi</span>
                        <span class="font-semibold">{{ $totalTransaksi }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Rata-rata per Transaksi</span>
                        <span class="font-medium">Rp{{ $totalTransaksi ? number_format($totalOmzet / $totalTransaksi, 0, ',', '.') : 0 }}</span>
                    </div>
                    
                    @if(isset($totalKembalian) && $totalKembalian > 0)
                    <div class="flex justify-between text-emerald-700">
                        <span>Total Uang Kembali (Cash)</span>
                        <span>Rp{{ number_format($totalKembalian, 0, ',', '.') }}</span>
                    </div>
                    @endif

                    <div class="border-t border-slate-300 pt-2 mt-2 flex justify-between items-center">
                        <span class="font-bold text-slate-800 text-sm">TOTAL OMZET</span>
                        <span class="font-bold text-slate-900 text-lg">Rp{{ number_format($totalOmzet, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- KOLOM TANDA TANGAN -->
    <div class="mt-16 grid grid-cols-2 gap-10 text-center break-inside-avoid">
        <div>
            <p class="text-slate-500 mb-16">Dibuat Oleh,</p>
            <div class="border-t border-slate-400 w-2/3 mx-auto pt-2">
                <p class="font-bold text-slate-800">{{ $kasir->nama }}</p>
                <p class="text-[10px] text-slate-500">Kasir Bertugas</p>
            </div>
        </div>
        <div>
            <p class="text-slate-500 mb-16">Mengetahui,</p>
            <div class="border-t border-slate-400 w-2/3 mx-auto pt-2">
                <p class="font-bold text-slate-800">( ..................................... )</p>
                <p class="text-[10px] text-slate-500">Manager / Supervisor</p>
            </div>
        </div>
    </div>

    <!-- SCRIPT PRINT -->
    @if(!isset($format) || $format !== 'pdf')
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
    @endif
</body>
</html>