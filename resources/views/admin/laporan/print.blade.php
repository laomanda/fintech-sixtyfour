<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan | Kantin donaTea</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.3/dist/tailwind.min.css">
</head>
<body class="bg-white text-slate-700 text-sm">
    <div class="max-w-5xl mx-auto py-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-semibold">Laporan Penjualan</h1>
            <p class="text-sm text-slate-500">
                Periode {{ $filter['tanggal_mulai'] }} s/d {{ $filter['tanggal_selesai'] }}
            </p>
        </div>

        <table class="w-full border border-slate-200 text-xs">
            <thead class="bg-slate-100">
            <tr>
                <th class="border border-slate-200 px-2 py-1 text-left">Tanggal</th>
                <th class="border border-slate-200 px-2 py-1 text-left">Kasir</th>
                <th class="border border-slate-200 px-2 py-1 text-left">Metode</th>
                <th class="border border-slate-200 px-2 py-1 text-right">Total</th>
            </tr>
            </thead>
            <tbody>
            @foreach($transaksi as $trx)
                <tr>
                    <td class="border border-slate-200 px-2 py-1">{{ $trx->created_at->format('d M Y H:i') }}</td>
                    <td class="border border-slate-200 px-2 py-1">{{ $trx->kasir->nama ?? 'Online' }}</td>
                    <td class="border border-slate-200 px-2 py-1">{{ ucfirst($trx->metode_pembayaran ?? '-') }}</td>
                    <td class="border border-slate-200 px-2 py-1 text-right">
                        Rp{{ number_format($trx->total, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="mt-6 flex justify-end gap-6 text-sm">
            <div>
                <p class="text-slate-500">Total transaksi</p>
                <p class="font-semibold">{{ $totalTransaksi }}</p>
            </div>
            <div>
                <p class="text-slate-500">Total omzet</p>
                <p class="font-semibold">Rp{{ number_format($totalOmzet, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
    <script>window.print()</script>
</body>
</html>

