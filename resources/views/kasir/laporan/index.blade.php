@extends('layouts.app')

@section('title', 'Laporan Kasir | Kantin donaTea')
@section('page-title', 'Laporan Kasir')
@section('page-subtitle', 'Pantau performa transaksi yang kamu proses')

@section('content')
    <div class="space-y-6">

        {{-- FILTER BAR - Clean Design --}}
        <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-soft">
            <form method="GET">
                <div class="mb-6 flex items-center gap-3 border-b border-slate-100 pb-4">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-primary/10">
                        <i class="fa-solid fa-filter text-primary"></i>
                    </span>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Filter Laporan</h3>
                        <p class="text-xs text-slate-500">Sesuaikan periode dan metode pembayaran</p>
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-5">
                    <div>
                        <label class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-600">
                            Tanggal Mulai
                        </label>
                        <input type="date" name="tanggal_mulai" value="{{ $filter['tanggal_mulai'] }}"
                               class="w-full rounded-2xl border-2 border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-800 transition focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/20">
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-600">
                            Tanggal Selesai
                        </label>
                        <input type="date" name="tanggal_selesai" value="{{ $filter['tanggal_selesai'] }}"
                               class="w-full rounded-2xl border-2 border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-800 transition focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/20">
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-600">
                            Metode Pembayaran
                        </label>
                        <select name="metode_pembayaran"
                                class="w-full rounded-2xl border-2 border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-800 transition focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/20">
                            <option value="">Semua Metode</option>
                            <option value="cash" {{ $filter['metode_pembayaran'] === 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="qris" {{ $filter['metode_pembayaran'] === 'qris' ? 'selected' : '' }}>QRIS</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-600">
                            Urutkan Berdasarkan
                        </label>
                        <select name="sort"
                                class="w-full rounded-2xl border-2 border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-800 transition focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/20">
                            <option value="tanggal_desc" {{ $filter['sort'] === 'tanggal_desc' ? 'selected' : '' }}>Terbaru dulu</option>
                            <option value="tanggal_asc" {{ $filter['sort'] === 'tanggal_asc' ? 'selected' : '' }}>Terlama dulu</option>
                            <option value="total_desc" {{ $filter['sort'] === 'total_desc' ? 'selected' : '' }}>Nominal terbesar</option>
                            <option value="total_asc" {{ $filter['sort'] === 'total_asc' ? 'selected' : '' }}>Nominal terkecil</option>
                        </select>
                    </div>

                    <div class="flex items-end gap-2">
                        <button type="submit"
                                class="group flex-1 rounded-2xl bg-primary px-5 py-3 text-sm font-bold text-white shadow-soft transition hover:bg-primary-dark">
                            <span class="flex items-center justify-center gap-2">
                                <i class="fa-solid fa-magnifying-glass text-xs"></i>
                                Terapkan
                            </span>
                        </button>
                        <a href="{{ route('kasir.laporan.print', array_merge($filter, ['format' => 'pdf'])) }}" target="_blank"
                           class="hidden md:flex items-center justify-center gap-2 rounded-2xl border-2 border-primary bg-white px-5 py-3 text-sm font-bold text-primary transition hover:bg-primary hover:text-white">
                            <i class="fa-solid fa-file-pdf text-sm"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- SUMMARY CARDS - Clean Design --}}
        <section class="grid gap-5 md:grid-cols-4">
            {{-- Total Transaksi --}}
            <article class="rounded-3xl border-2 border-sky-200 bg-sky-50 p-6 shadow-soft transition hover:shadow-lg">
                <div class="mb-4 flex items-center justify-between">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-500 shadow-sm">
                        <i class="fa-solid fa-receipt text-lg text-white"></i>
                    </span>
                    <span class="rounded-full bg-sky-100 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-sky-700">
                        Transaksi
                    </span>
                </div>
                <p class="mb-1 text-4xl font-black text-slate-900">
                    {{ $summary['total_transaksi'] }}
                </p>
                <p class="text-xs font-medium text-slate-600">
                    {{ \Carbon\Carbon::parse($filter['tanggal_mulai'])->format('d M') }} -
                    {{ \Carbon\Carbon::parse($filter['tanggal_selesai'])->format('d M Y') }}
                </p>
            </article>

            {{-- Total Omzet --}}
            <article class="rounded-3xl border-2 border-emerald-200 bg-emerald-50 p-6 shadow-soft transition hover:shadow-lg">
                <div class="mb-4 flex items-center justify-between">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-500 shadow-sm">
                        <i class="fa-solid fa-money-bill-wave text-lg text-white"></i>
                    </span>
                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-700">
                        Omzet
                    </span>
                </div>
                <p class="mb-1 text-3xl font-black text-emerald-700">
                    Rp{{ number_format($summary['total_omzet'], 0, ',', '.') }}
                </p>
                <p class="text-xs font-medium text-slate-600">
                    Semua metode pembayaran
                </p>
            </article>

            {{-- Rata-rata per transaksi --}}
            <article class="rounded-3xl border-2 border-amber-200 bg-amber-50 p-6 shadow-soft transition hover:shadow-lg">
                <div class="mb-4 flex items-center justify-between">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-500 shadow-sm">
                        <i class="fa-solid fa-scale-balanced text-lg text-white"></i>
                    </span>
                    <span class="rounded-full bg-amber-100 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-amber-700">
                        Rata-rata
                    </span>
                </div>
                <p class="mb-1 text-3xl font-black text-slate-900">
                    Rp{{ $summary['total_transaksi'] ? number_format($summary['total_omzet'] / $summary['total_transaksi'], 0, ',', '.') : 0 }}
                </p>
                <p class="text-xs font-medium text-slate-600">
                    Per transaksi
                </p>
            </article>

            {{-- Metode Cash vs QRIS --}}
            <article class="rounded-3xl border-2 border-indigo-200 bg-indigo-50 p-6 shadow-soft transition hover:shadow-lg">
                <div class="mb-4 flex items-center justify-between">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-500 shadow-sm">
                        <i class="fa-solid fa-chart-pie text-lg text-white"></i>
                    </span>
                    <span class="rounded-full bg-indigo-100 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-indigo-700">
                        Metode
                    </span>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center justify-between rounded-2xl bg-white border border-emerald-100 p-3">
                        <div class="flex items-center gap-2">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-500">
                                <i class="fa-solid fa-money-bill-wave text-xs text-white"></i>
                            </span>
                            <span class="text-sm font-bold text-slate-900">Cash</span>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-medium text-slate-500">{{ $summary['count_cash'] }} trx</p>
                            <p class="text-sm font-bold text-emerald-700">Rp{{ number_format($summary['total_cash'], 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl bg-white border border-primary/20 p-3">
                        <div class="flex items-center gap-2">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-primary">
                                <i class="fa-solid fa-qrcode text-xs text-white"></i>
                            </span>
                            <span class="text-sm font-bold text-slate-900">QRIS</span>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-medium text-slate-500">{{ $summary['count_qris'] }} trx</p>
                            <p class="text-sm font-bold text-primary">Rp{{ number_format($summary['total_qris'], 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </article>
        </section>

        {{-- CHART - Clean Design --}}
        <section class="rounded-3xl border border-slate-200 bg-white p-8 shadow-soft">
            <div class="mb-6 flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary shadow-sm">
                        <i class="fa-solid fa-chart-line text-lg text-white"></i>
                    </span>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Tren Omzet Harian</h3>
                        <p class="text-xs text-slate-500">Grafik otomatis menyesuaikan filter</p>
                    </div>
                </div>
                <div class="inline-flex items-center gap-2 rounded-full border-2 border-primary/20 bg-primary/5 px-4 py-2">
                    <i class="fa-regular fa-calendar text-sm text-primary"></i>
                    <span class="text-xs font-bold text-primary">
                        {{ \Carbon\Carbon::parse($filter['tanggal_mulai'])->format('d M') }} -
                        {{ \Carbon\Carbon::parse($filter['tanggal_selesai'])->format('d M Y') }}
                    </span>
                </div>
            </div>
            <div class="rounded-2xl bg-slate-50 p-6">
                <canvas id="kasirReportChart" class="h-72"></canvas>
            </div>
        </section>

        {{-- DETAIL TABLE - Clean Design --}}
        <section class="rounded-3xl border border-slate-200 bg-white p-8 shadow-soft">
            <div class="mb-6 flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-800 shadow-sm">
                        <i class="fa-solid fa-list text-lg text-white"></i>
                    </span>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Detail Transaksi</h3>
                        <p class="text-xs text-slate-500">{{ $transaksi->total() }} transaksi ditemukan</p>
                    </div>
                </div>
            </div>

            @if($transaksi->isEmpty())
                <div class="mx-auto max-w-md rounded-3xl border-2 border-dashed border-slate-200 bg-slate-50 p-12 text-center">
                    <span class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100">
                        <i class="fa-solid fa-inbox text-2xl text-slate-400"></i>
                    </span>
                    <p class="mb-2 text-base font-bold text-slate-800">
                        Belum ada transaksi
                    </p>
                    <p class="text-sm text-slate-500">
                        Tidak ada data transaksi pada periode yang dipilih.<br>
                        Coba sesuaikan filter tanggal atau metode pembayaran.
                    </p>
                </div>
            @else
                <div class="overflow-hidden rounded-2xl border border-slate-200">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-700">
                                    Tanggal & Waktu
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-700">
                                    Kode Transaksi
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-700">
                                    Pelanggan
                                </th>
                                <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider text-slate-700">
                                    Metode
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-700">
                                    Total
                                </th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($transaksi as $row)
                                <tr class="transition hover:bg-slate-50">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100">
                                                <i class="fa-regular fa-clock text-sm text-slate-600"></i>
                                            </span>
                                            <div>
                                                <p class="text-sm font-semibold text-slate-900">
                                                    {{ $row->created_at->format('d M Y') }}
                                                </p>
                                                <p class="text-xs text-slate-500">
                                                    {{ $row->created_at->format('H:i') }} WIB
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-2 rounded-xl bg-slate-100 px-3 py-1.5">
                                            <i class="fa-solid fa-hashtag text-xs text-slate-500"></i>
                                            <span class="text-sm font-bold text-slate-900">{{ $row->kode_transaksi }}</span>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-medium text-slate-900">
                                            {{ $row->customer_nama ?? '-' }}
                                        </p>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @php $isQris = $row->metode_pembayaran === 'qris'; @endphp
                                        <span class="inline-flex items-center gap-2 rounded-xl border-2 px-4 py-2 text-xs font-bold
                                            {{ $isQris ? 'border-primary bg-primary/10 text-primary' : 'border-emerald-500 bg-emerald-50 text-emerald-700' }}">
                                            <i class="fa-solid {{ $isQris ? 'fa-qrcode' : 'fa-money-bill-wave' }} text-sm"></i>
                                            {{ strtoupper($row->metode_pembayaran) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <p class="text-lg font-bold text-primary">
                                            Rp{{ number_format($row->total, 0, ',', '.') }}
                                        </p>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-6">
                    {{ $transaksi->appends(request()->all())->links() }}
                </div>
            @endif
        </section>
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
                    label: 'Omzet Harian',
                    data: @json($chartValues),
                    borderColor: '#67B2D8',
                    backgroundColor: 'rgba(103, 178, 216, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 5,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#67B2D8',
                    pointBorderWidth: 3,
                    pointHoverRadius: 7,
                    pointHoverBackgroundColor: '#67B2D8',
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleColor: '#fff',
                        titleFont: { size: 14, weight: 'bold' },
                        bodyColor: '#fff',
                        bodyFont: { size: 13 },
                        borderColor: '#67B2D8',
                        borderWidth: 2,
                        displayColors: false,
                        callbacks: {
                            label: context => 'Rp' + Intl.NumberFormat('id-ID').format(context.parsed.y)
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#64748b',
                            font: { size: 12, weight: '600' }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#e2e8f0',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#64748b',
                            font: { size: 12, weight: '600' },
                            callback: value => 'Rp' + Intl.NumberFormat('id-ID').format(value)
                        }
                    }
                }
            }
        })
    })
</script>
@endpush
