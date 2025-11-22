<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kasir | Kantin donaTea</title>
    <style>
        @media print {
            @page { margin: 15mm; size: A4; }
            body { margin: 0; padding: 0; }
            .no-print { display: none !important; }
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            font-size: 12px; 
            line-height: 1.6; 
            color: #1e293b;
            background: white;
            padding: 20px;
        }
        .header { 
            text-align: center; 
            margin-bottom: 24px; 
            padding-bottom: 16px; 
            border-bottom: 2px solid #cbd5e1; 
        }
        .header h1 { 
            font-size: 24px; 
            font-weight: bold; 
            margin-bottom: 4px; 
            color: #1e293b;
        }
        .header p { 
            font-size: 11px; 
            color: #64748b; 
        }
        .info { 
            margin-bottom: 20px; 
            padding: 12px; 
            background: #f8fafc; 
            border-radius: 8px;
            border-left: 4px solid #C47A45;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .info p { 
            margin: 4px 0; 
            font-size: 11px;
        }
        .info strong { 
            font-weight: 600; 
            color: #475569;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 20px; 
            font-size: 11px;
        }
        thead { 
            background: #f1f5f9; 
        }
        th { 
            text-align: left; 
            padding: 10px 8px; 
            font-size: 10px; 
            font-weight: 600; 
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #cbd5e1; 
            color: #475569;
        }
        th.text-center { text-align: center; }
        th.text-right { text-align: right; }
        td { 
            padding: 10px 8px; 
            font-size: 11px; 
            border-bottom: 1px solid #e2e8f0; 
            color: #1e293b;
        }
        td.text-center { text-align: center; }
        td.text-right { text-align: right; }
        tbody tr:hover {
            background: #f8fafc;
        }
        .summary { 
            margin-top: 24px; 
            padding-top: 16px; 
            border-top: 2px solid #1e293b; 
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-top: 12px;
        }
        .summary-item {
            text-align: right;
        }
        .summary-label { 
            font-size: 11px; 
            font-weight: 500;
            color: #64748b;
            margin-bottom: 4px;
        }
        .summary-value { 
            font-size: 16px; 
            font-weight: bold; 
            color: #1e293b;
        }
        .summary-total {
            text-align: right;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #cbd5e1;
        }
        .summary-total-label {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 4px;
        }
        .summary-total-value {
            font-size: 20px;
            font-weight: bold;
            color: #C47A45;
        }
        .footer { 
            text-align: center; 
            margin-top: 32px; 
            padding-top: 16px; 
            border-top: 1px dashed #cbd5e1; 
            font-size: 10px; 
            color: #64748b; 
        }
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .badge-cash {
            background: #f1f5f9;
            color: #475569;
        }
        .badge-qris {
            background: #F4D6BA;
            color: #9E5830;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN KASIR</h1>
        <p>Kantin donaTea</p>
    </div>

    <div class="info">
        <div class="info-grid">
            <div>
                <p><strong>Kasir:</strong> {{ $kasir->nama }}</p>
                <p><strong>Email:</strong> {{ $kasir->email }}</p>
            </div>
            <div>
                <p><strong>Periode:</strong> {{ date('d M Y', strtotime($filter['tanggal_mulai'])) }} s/d {{ date('d M Y', strtotime($filter['tanggal_selesai'])) }}</p>
                <p><strong>Metode:</strong> {{ $filter['metode_pembayaran'] ? strtoupper($filter['metode_pembayaran']) : 'Semua' }}</p>
            </div>
        </div>
        <p style="margin-top: 8px;"><strong>Dicetak pada:</strong> {{ now()->format('d M Y H:i:s') }}</p>
    </div>

    @if($transaksi->isEmpty())
        <div style="text-align: center; padding: 40px; color: #64748b;">
            <p>Tidak ada transaksi pada periode ini.</p>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Tanggal & Waktu</th>
                    <th>Kode Transaksi</th>
                    <th>Pelanggan</th>
                    <th class="text-center">Metode</th>
                    <th class="text-right">Total</th>
                    <th class="text-right">Jumlah Bayar</th>
                    <th class="text-right">Kembalian</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi as $trx)
                    <tr>
                        <td>{{ $trx->created_at->format('d M Y H:i') }}</td>
                        <td style="font-weight: 600;">#{{ $trx->kode_transaksi ?? $trx->id }}</td>
                        <td>{{ $trx->customer_nama }}</td>
                        <td class="text-center">
                            <span class="badge {{ $trx->metode_pembayaran === 'qris' ? 'badge-qris' : 'badge-cash' }}">
                                {{ strtoupper($trx->metode_pembayaran) }}
                            </span>
                        </td>
                        <td class="text-right" style="font-weight: 600;">Rp{{ number_format($trx->total, 0, ',', '.') }}</td>
                        <td class="text-right">
                            @if($trx->metode_pembayaran === 'cash' && isset($trx->jumlah_bayar))
                                Rp{{ number_format($trx->jumlah_bayar, 0, ',', '.') }}
                            @else
                                <span style="color: #94a3b8;">-</span>
                            @endif
                        </td>
                        <td class="text-right">
                            @if($trx->metode_pembayaran === 'cash' && isset($trx->kembalian))
                                <span style="font-weight: 600; color: #059669;">Rp{{ number_format($trx->kembalian, 0, ',', '.') }}</span>
                            @else
                                <span style="color: #94a3b8;">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <div class="summary-grid">
                <div class="summary-item">
                    <div class="summary-label">Total Transaksi</div>
                    <div class="summary-value">{{ $totalTransaksi }}</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Rata-rata per Transaksi</div>
                    <div class="summary-value">
                        Rp{{ $totalTransaksi ? number_format($totalOmzet / $totalTransaksi, 0, ',', '.') : 0 }}
                    </div>
                </div>
            </div>
            @if(isset($totalKembalian) && $totalKembalian > 0)
            <div class="summary-item" style="text-align: right; margin-top: 12px; padding-top: 12px; border-top: 1px solid #cbd5e1;">
                <div class="summary-label">Total Kembalian (Cash)</div>
                <div class="summary-value" style="color: #059669;">Rp{{ number_format($totalKembalian, 0, ',', '.') }}</div>
            </div>
            @endif
            <div class="summary-total">
                <div class="summary-total-label">TOTAL OMZET</div>
                <div class="summary-total-value">Rp{{ number_format($totalOmzet, 0, ',', '.') }}</div>
            </div>
        </div>
    @endif

    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis dari sistem Kantin donaTea</p>
        <p>kantindonatea@gmail.com</p>
    </div>

    @if(!isset($format) || $format !== 'pdf')
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
    @endif
</body>
</html>

