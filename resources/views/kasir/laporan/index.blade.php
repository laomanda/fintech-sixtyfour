@extends('layouts.app')

@section('title', 'Laporan Kasir | Kantin donaTea')
@section('page-title', 'Laporan Kasir')
@section('page-subtitle', 'Pantau performa transaksi pribadi')

@section('content')
    <div class="space-y-8">
        <form method="GET" class="rounded-[28px] border border-latte-200 bg-white p-6 shadow-soft grid gap-4 md:grid-cols-5">
            <div>
                <label class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ $filter['tanggal_mulai'] }}"
                       class="mt-1 w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-2.5 focus:border-primary focus:ring-primary">
            </div>
            <div>
                <label class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ $filter['tanggal_selesai'] }}"
                       class="mt-1 w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-2.5 focus:border-primary focus:ring-primary">
            </div>
            <div>
                <label class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Metode</label>
                <select name="metode_pembayaran"
                        class="mt-1 w-full rounded-2xl border border-latte-200 bg-latte-50 px-4 py-2.5 focus:border-primary focus:ring-primary">
                    <option value="">Semua</option>
                    <option value="cash" {{ $filter['metode_pembayaran'] === 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="qris" {{ $filter['metode_pembayaran'] === 'qris' ? 'selected' : '' }}>QRIS</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit"
                        class="w-full rounded-full bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-soft hover:bg-primary-dark transition">
                    Terapkan
                </button>
            </div>
            <div class="flex items-end">
                <a href="{{ route('kasir.laporan.print', array_merge($filter, ['format' => 'pdf'])) }}" target="_blank"
                   class="w-full rounded-full border-2 border-primary bg-white px-4 py-2.5 text-sm font-semibold text-primary shadow-soft hover:bg-primary hover:text-white transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-file-pdf"></i> Print PDF
                </a>
            </div>
        </form>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-2xl border border-latte-200 bg-white p-5 shadow-soft">
                <p class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Total Transaksi</p>
                <p class="mt-3 text-3xl font-display text-cocoa-600">{{ $summary['total_transaksi'] }}</p>
                <p class="text-xs text-cocoa-400">Periode terpilih</p>
            </div>
            <div class="rounded-2xl border border-latte-200 bg-white p-5 shadow-soft">
                <p class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Total Omzet</p>
                <p class="mt-3 text-3xl font-display text-primary">Rp{{ number_format($summary['total_omzet'], 0, ',', '.') }}</p>
                <p class="text-xs text-cocoa-400">Semua metode</p>
            </div>
            <div class="rounded-2xl border border-latte-200 bg-white p-5 shadow-soft">
                <p class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Rata-rata</p>
                <p class="mt-3 text-3xl font-display text-cocoa-600">
                    Rp{{ $summary['total_transaksi'] ? number_format($summary['total_omzet'] / $summary['total_transaksi'], 0, ',', '.') : 0 }}
                </p>
                <p class="text-xs text-cocoa-400">Per transaksi</p>
            </div>
        </div>

        <div class="rounded-[32px] border border-latte-200 bg-white p-6 shadow-soft">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-[0.3em] text-primary">Tren omzet</p>
                    <p class="text-sm text-cocoa-400">Periode {{ $filter['tanggal_mulai'] }} s/d {{ $filter['tanggal_selesai'] }}</p>
                </div>
                <span class="text-xs text-cocoa-400">Auto-update tiap filter</span>
            </div>
            <canvas id="kasirReportChart" class="mt-6 h-64"></canvas>
        </div>

        <div class="rounded-[32px] border border-latte-200 bg-white p-6 shadow-soft">
            <div class="flex items-center justify-between mb-4">
                <p class="text-xs uppercase tracking-[0.3em] text-primary">Detail transaksi</p>
                <span class="text-xs text-cocoa-400">{{ $transaksi->total() }} data</span>
            </div>

            @if($transaksi->isEmpty())
                <div class="rounded-2xl border border-dashed border-latte-200 bg-latte-50 px-6 py-10 text-center text-cocoa-400">
                    Belum ada transaksi pada periode ini.
                </div>
            @else
                <div class="overflow-x-auto rounded-2xl border border-latte-200">
                    <table class="min-w-full divide-y divide-latte-200 text-sm">
                        <thead class="bg-latte-50 text-xs uppercase tracking-[0.2em] text-cocoa-400">
                        <tr>
                            <th class="px-4 py-3 text-left">Tanggal</th>
                            <th class="px-4 py-3 text-left">Kode</th>
                            <th class="px-4 py-3 text-left">Pelanggan</th>
                            <th class="px-4 py-3 text-center">Metode</th>
                            <th class="px-4 py-3 text-right">Total</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-latte-100 text-cocoa-600">
                        @foreach($transaksi as $row)
                            <tr>
                                <td class="px-4 py-3 text-sm text-cocoa-400">{{ $row->created_at->format('d M Y H:i') }}</td>
                                <td class="px-4 py-3 font-semibold text-cocoa-600">#{{ $row->kode_transaksi }}</td>
                                <td class="px-4 py-3">{{ $row->customer_nama }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $row->metode_pembayaran === 'qris' ? 'bg-primary/10 text-primary' : 'bg-latte-100 text-cocoa-600' }}">
                                        {{ strtoupper($row->metode_pembayaran) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-semibold text-primary">
                                    Rp{{ number_format($row->total, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $transaksi->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('kasirReportChart')
        if (!ctx) return

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Omzet',
                    data: @json($chartValues),
                    borderColor: '#C47A45',
                    backgroundColor: 'rgba(196, 122, 69, 0.12)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 3,
                    pointRadius: 3,
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    x: {
                        ticks: { color: '#94a3b8' },
                        grid: { display: false }
                    },
                    y: {
                        ticks: {
                            color: '#94a3b8',
                            callback: value => 'Rp' + Intl.NumberFormat('id-ID').format(value)
                        },
                        grid: { color: '#f1f5f9' }
                    }
                }
            }
        })
    })
</script>
@endpush

