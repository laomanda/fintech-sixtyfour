@extends('layouts.app')

@section('title', 'Dashboard Kasir | Kantin donaTea')
@section('page-title', 'Dashboard Kasir')
@section('page-subtitle', 'Pantau performa harianmu dengan cepat')

@section('content')
    <div class="space-y-8">

        {{-- TOP STAT CARDS --}}
        <section class="space-y-4">

            {{-- PERFORMA SHIFT (FULL WIDTH, HORIZONTAL) --}}
            <article
                class="relative overflow-hidden rounded-2xl bg-sky-50 border border-sky-100 p-4 md:p-5 shadow-soft flex flex-col gap-4">

                <div class="flex items-start justify-between gap-4">
                    <div class="space-y-1">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-sky-600">
                            Performa Shift
                        </p>
                        <p class="text-xs text-slate-500">
                            Hari ini vs kemarin • {{ $kasir->nama }}
                        </p>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-sky-500 shadow-sm">
                        <i class="fa-solid fa-chart-line text-lg"></i>
                    </div>
                </div>

                {{-- Omzet hari ini vs kemarin --}}
                <div class="grid gap-3 md:grid-cols-2 text-sm">
                    <div class="rounded-2xl bg-white/80 px-4 py-3 flex flex-col gap-1">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-500">
                            Omzet Hari Ini
                        </p>
                        <p class="text-lg md:text-xl font-semibold text-slate-900 break-words">
                            Rp{{ number_format($omzetHariIni, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="rounded-2xl bg-white/80 px-4 py-3 flex flex-col gap-1">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-500">
                            Kemarin
                        </p>
                        <p class="text-lg md:text-xl font-semibold text-slate-900 break-words">
                            Rp{{ number_format($omzetKemarin, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                {{-- Badge perubahan --}}
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    @if (!is_null($persenPerubahan))
                        @if ($persenPerubahan > 0)
                            <span
                                class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-3 py-1 font-semibold text-emerald-600">
                                <i class="fa-solid fa-arrow-trend-up text-[10px]"></i>
                                +{{ number_format($persenPerubahan, 1) }}%
                            </span>
                            <span class="text-slate-600">
                                Lebih tinggi dari kemarin.
                            </span>
                        @elseif($persenPerubahan < 0)
                            <span
                                class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-3 py-1 font-semibold text-rose-600">
                                <i class="fa-solid fa-arrow-trend-down text-[10px]"></i>
                                {{ number_format($persenPerubahan, 1) }}%
                            </span>
                            <span class="text-slate-600">
                                Turun dibanding kemarin.
                            </span>
                        @else
                            <span
                                class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1 font-semibold text-slate-700">
                                = 0%
                            </span>
                            <span class="text-slate-600">
                                Sama dengan kemarin.
                            </span>
                        @endif
                    @else
                        <span
                            class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1 font-semibold text-slate-600">
                            <i class="fa-regular fa-circle-question text-[11px]"></i>
                            Belum ada data pembanding.
                        </span>
                    @endif
                </div>
            </article>

            {{-- 3 CARD DI BAWAHNYA --}}
            <div class="grid gap-4 md:grid-cols-3">

                {{-- Transaksi Hari Ini --}}
                <article
                    class="relative overflow-hidden rounded-2xl bg-emerald-50 border border-emerald-100 p-4 shadow-soft flex flex-col gap-2">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-emerald-600">
                                Transaksi Hari Ini
                            </p>
                            <p class="mt-2 text-3xl font-display font-semibold text-slate-900">
                                {{ $jumlahTransaksiHariIni }}
                            </p>
                        </div>
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-emerald-500 shadow-sm">
                            <i class="fa-solid fa-receipt text-lg"></i>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600">
                        Rata-rata nominal:
                        <span class="font-semibold text-slate-900">
                            Rp{{ number_format($rataNominalHariIni, 0, ',', '.') }}
                        </span>
                    </p>
                </article>

                {{-- Omzet Hari Ini --}}
                <article
                    class="relative overflow-hidden rounded-2xl bg-amber-50 border border-amber-100 p-4 shadow-soft flex flex-col gap-2">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-amber-600">
                                Omzet Hari Ini
                            </p>
                            <p class="mt-2 text-3xl font-display font-semibold text-emerald-700">
                                Rp{{ number_format($omzetHariIni, 0, ',', '.') }}
                            </p>
                        </div>
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-amber-500 shadow-sm">
                            <i class="fa-solid fa-money-bill-wave text-lg"></i>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600">
                        Metode favorit:
                        <span class="font-semibold text-slate-900">
                            @if ($metodeFavoritHariIni === 'qris')
                                QRIS
                            @elseif($metodeFavoritHariIni === 'cash')
                                Cash
                            @else
                                -
                            @endif
                        </span>
                    </p>
                </article>

                {{-- 7 Hari Terakhir --}}
                <article
                    class="relative overflow-hidden rounded-2xl bg-indigo-50 border border-indigo-100 p-4 shadow-soft flex flex-col gap-2">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-indigo-600">
                                7 Hari Terakhir
                            </p>
                            <p class="mt-2 text-2xl font-display font-semibold text-slate-900">
                                {{ $jumlahTransaksi7Hari }} transaksi
                            </p>
                        </div>
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-indigo-500 shadow-sm">
                            <i class="fa-solid fa-chart-line text-lg"></i>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600">
                        Omzet 7 hari:
                        <span class="font-semibold text-slate-900">
                            Rp{{ number_format($totalOmzetMinggu, 0, ',', '.') }}
                        </span>
                    </p>
                </article>

            </div>
        </section>

        {{-- CHART + QUICK ACTION --}}
        <section class="grid gap-6 lg:grid-cols-3">
            {{-- Chart Pendapatan 7 Hari --}}
            <article class="lg:col-span-2 rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-500">
                            Pendapatan 7 Hari Terakhir
                        </p>
                        <p class="text-xs text-slate-500">
                            Grafik omzet harian dari transaksi yang kamu proses.
                        </p>
                    </div>
                </div>
                <canvas id="kasirOmzetChart" class="mt-6 h-64 w-full"></canvas>
            </article>

            {{-- Quick Actions / Ringkasan --}}
            <article class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft flex flex-col gap-4">
                <header class="space-y-1">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-500">
                        Aksi Cepat
                    </p>
                    <p class="text-xs text-slate-500">
                        Langsung menuju halaman yang paling sering dipakai kasir.
                    </p>
                </header>

                <div class="space-y-3">
                    <a href="{{ route('kasir.payment.waiting-cash') }}"
                        class="flex items-center justify-between rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 hover:border-amber-400 hover:bg-amber-50 hover:text-amber-700 transition-all">
                        <span class="flex items-center gap-2">
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-white text-amber-500">
                                <i class="fa-solid fa-money-bill-1-wave"></i>
                            </span>
                            <span>Menunggu Cash</span>
                        </span>
                        <i class="fa-solid fa-chevron-right text-xs opacity-70"></i>
                    </a>

                    <a href="{{ route('kasir.payment.waiting-qris') }}"
                        class="flex items-center justify-between rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 hover:border-sky-400 hover:bg-sky-50 hover:text-sky-700 transition-all">
                        <span class="flex items-center gap-2">
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-white text-sky-500">
                                <i class="fa-solid fa-qrcode"></i>
                            </span>
                            <span>Menunggu QRIS</span>
                        </span>
                        <i class="fa-solid fa-chevron-right text-xs opacity-70"></i>
                    </a>

                    <a href="{{ route('kasir.transaksi.index') }}"
                        class="flex items-center justify-between rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-700 transition-all">
                        <span class="flex items-center gap-2">
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-white text-emerald-500">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                            </span>
                            <span>Riwayat Transaksi</span>
                        </span>
                        <i class="fa-solid fa-chevron-right text-xs opacity-70"></i>
                    </a>
                </div>
            </article>
        </section>

        {{-- TRANSAKSI TERBARU --}}
        <section class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-soft">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between mb-4">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-500">
                        Transaksi Terbaru
                    </p>
                    <p class="text-xs text-slate-500">
                        5 transaksi terakhir yang diproses olehmu.
                    </p>
                </div>
                <a href="{{ route('kasir.transaksi.index') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-700 hover:border-sky-400 hover:text-sky-500 transition-all">
                    <i class="fa-solid fa-list-ul text-[11px]"></i>
                    <span>Lihat semua riwayat</span>
                </a>
            </div>

            <div class="space-y-3">
                @forelse($transaksiTerbaru as $trx)
                    <article
                        class="rounded-2xl border border-slate-100 bg-slate-50/60 px-4 py-3 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">
                                #{{ $trx->kode_transaksi ?? $trx->id }}
                            </p>
                            <p class="text-xs text-slate-500">
                                {{ $trx->created_at->format('d M Y H:i') }}
                            </p>
                        </div>
                        <div class="flex items-center gap-4">
                            <span
                                class="inline-flex items-center rounded-full bg-white px-3 py-1 text-[11px] font-semibold text-slate-600 border border-slate-100">
                                @if ($trx->metode_pembayaran === 'qris')
                                    <i class="fa-solid fa-qrcode mr-1.5 text-sky-500"></i> QRIS
                                @elseif($trx->metode_pembayaran === 'cash')
                                    <i class="fa-solid fa-money-bill-1-wave mr-1.5 text-emerald-500"></i> Cash
                                @else
                                    <i class="fa-solid fa-circle-question mr-1.5 text-slate-400"></i> -
                                @endif
                            </span>
                            <p class="text-sm font-semibold text-emerald-600 whitespace-nowrap">
                                Rp{{ number_format($trx->total, 0, ',', '.') }}
                            </p>
                        </div>
                    </article>
                @empty
                    <p class="text-sm text-slate-400">
                        Belum ada transaksi yang tercatat hari ini.
                    </p>
                @endforelse
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('kasirOmzetChart');
            if (!ctx) return;

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        label: 'Omzet',
                        data: @json($chartValues),
                        borderColor: '#0ea5e9', // sky-500
                        backgroundColor: 'rgba(14,165,233,0.15)', // sky-500/15
                        tension: 0.4,
                        fill: true,
                        borderWidth: 3,
                        pointRadius: 4,
                        pointBackgroundColor: '#0ea5e9',
                        pointBorderWidth: 1,
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(ctx) {
                                    const value = ctx.parsed.y ?? 0;
                                    return ' Rp' + new Intl.NumberFormat('id-ID').format(value);
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                color: '#94a3b8'
                            },
                            grid: {
                                display: false
                            }
                        },
                        y: {
                            ticks: {
                                color: '#94a3b8',
                                callback: function(value) {
                                    return 'Rp' + new Intl.NumberFormat('id-ID').format(value);
                                }
                            },
                            grid: {
                                color: 'rgba(148,163,184,0.15)'
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
