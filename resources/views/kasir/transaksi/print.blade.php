<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi | Kantin donaTea</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.3/dist/tailwind.min.css">
</head>
<body class="bg-white text-slate-700 text-sm">
    <div class="max-w-md mx-auto py-6">
        <div class="text-center mb-4">
            <h1 class="text-xl font-semibold">Kantin donaTea</h1>
            <p class="text-xs text-slate-500">Struk Transaksi</p>
        </div>

        <div class="mb-4 text-xs">
            <p>Kode: <strong>{{ $transaksi->kode_transaksi ?? $transaksi->id }}</strong></p>
            <p>Tanggal: {{ $transaksi->created_at->format('d M Y H:i') }}</p>
            <p>Kasir: {{ $transaksi->kasir->nama ?? '-' }}</p>
            <p>Pelanggan: {{ $transaksi->customer_nama }} / {{ $transaksi->customer_no_hp }}</p>
        </div>

        <table class="w-full border border-slate-200 text-xs mb-4">
            <thead class="bg-slate-100">
            <tr>
                <th class="border border-slate-200 px-2 py-1 text-left">Produk</th>
                <th class="border border-slate-200 px-2 py-1 text-center">Qty</th>
                <th class="border border-slate-200 px-2 py-1 text-right">Subtotal</th>
            </tr>
            </thead>
            <tbody>
            @foreach($transaksi->items as $item)
                <tr>
                    <td class="border border-slate-200 px-2 py-1">{{ $item->product->nama ?? '-' }}</td>
                    <td class="border border-slate-200 px-2 py-1 text-center">{{ $item->qty }}</td>
                    <td class="border border-slate-200 px-2 py-1 text-right">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="text-right text-sm font-semibold">
            Total: Rp{{ number_format($transaksi->total, 0, ',', '.') }}
        </div>
    </div>
    <script>window.print()</script>
</body>
</html>

