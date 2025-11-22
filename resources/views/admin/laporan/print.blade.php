<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan | Kantin donaTea</title>
    <!-- Menggunakan Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            /* Memaksa browser mencetak background color (untuk header tabel) */
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            /* Menghilangkan margin default browser saat print */
            @page {
                margin: 0.5cm;
                size: A4;
            }
        }
    </style>
</head>
<body class="bg-white text-slate-800 text-sm font-sans antialiased p-8 max-w-[210mm] mx-auto">
    
    <!-- KOP LAPORAN -->
    <header class="border-b-2 border-slate-800 pb-6 mb-6">
        <div class="flex justify-between items-end">
            <div>
                <h1 class="text-3xl font-bold uppercase tracking-wider text-slate-900">Kantin donaTea</h1>
                <p class="text-xs text-slate-500 mt-1">Laporan Resmi Penjualan</p>
            </div>
            <div class="text-right">
                <h2 class="text-xl font-semibold text-slate-700">LAPORAN PENJUALAN</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Periode: <span class="font-medium text-slate-700">{{ $filter['tanggal_mulai'] }}</span> s/d <span class="font-medium text-slate-700">{{ $filter['tanggal_selesai'] }}</span>
                </p>
            </div>
        </div>
    </header>

    <!-- TABEL DATA -->
    <div class="mb-8">
        <table class="w-full border-collapse text-xs">
            <thead>
                <tr class="bg-slate-100 border-y border-slate-300">
                    <th class="py-3 px-2 text-left font-bold uppercase tracking-wide text-slate-600 w-1/4">Tanggal & Waktu</th>
                    <th class="py-3 px-2 text-left font-bold uppercase tracking-wide text-slate-600 w-1/4">Kasir</th>
                    <th class="py-3 px-2 text-left font-bold uppercase tracking-wide text-slate-600 w-1/4">Metode</th>
                    <th class="py-3 px-2 text-right font-bold uppercase tracking-wide text-slate-600 w-1/4">Total (IDR)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
            @foreach($transaksi as $trx)
                <tr class="hover:bg-slate-50">
                    <td class="py-2 px-2 align-top">
                        {{ $trx->created_at->format('d M Y') }} 
                        <span class="text-slate-400 ml-1 text-[10px]">{{ $trx->created_at->format('H:i') }}</span>
                    </td>
                    <td class="py-2 px-2 align-top">{{ $trx->kasir->nama ?? 'Online/Sistem' }}</td>
                    <td class="py-2 px-2 align-top">
                        <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200 text-xs">
                            {{ ucfirst($trx->metode_pembayaran ?? '-') }}
                        </span>
                    </td>
                    <td class="py-2 px-2 text-right font-medium text-slate-700 align-top">
                        Rp{{ number_format($trx->total, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <!-- RINGKASAN / TOTAL -->
    <div class="flex justify-end mb-12">
        <div class="w-1/2 sm:w-1/3 bg-slate-50 p-4 rounded border border-slate-200">
            <div class="flex justify-between items-center mb-2 border-b border-slate-200 pb-2">
                <span class="text-slate-500">Total Transaksi</span>
                <span class="font-bold text-slate-800">{{ $totalTransaksi }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-lg">Total Omzet</span>
                <span class="font-bold text-slate-900 text-lg">Rp{{ number_format($totalOmzet, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- TANDA TANGAN (Area Formal) -->
    <div class="grid grid-cols-2 gap-8 mt-16 text-center text-xs text-slate-600 break-inside-avoid">
        <div>
            <p class="mb-16">Dibuat Oleh,</p>
            <div class="border-t border-slate-400 w-1/2 mx-auto pt-1">
                <p>Admin / Kasir</p>
            </div>
        </div>
        <div>
            <p class="mb-16">Mengetahui,</p>
            <div class="border-t border-slate-400 w-1/2 mx-auto pt-1">
                <p>Manager / Pemilik</p>
            </div>
        </div>
    </div>

    <!-- Footer Cetak -->
    <div class="fixed bottom-0 left-0 w-full text-center pb-4 text-[10px] text-slate-400 print:block hidden">
        Dicetak otomatis dari Sistem Kantin donaTea
    </div>

    <script>
        window.print();
    </script>
</body>
</html>