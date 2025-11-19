@extends('layouts.app')

@section('title', 'Dashboard Admin | Kantin donaTea')
@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Monitor operasi kantin harian')

@section('content')
    <div class="space-y-8">
        {{-- Cards --}}
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-latte-200 bg-white p-4 shadow-soft">
                <p class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Total Produk</p>
                <p class="mt-3 text-3xl font-display text-cocoa-600">{{ $totalProduk }}</p>
                <p class="text-xs text-cocoa-400">Varian aktif di katalog</p>
            </div>
            <div class="rounded-2xl border border-latte-200 bg-white p-4 shadow-soft">
                <p class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Total Stok</p>
                <p class="mt-3 text-3xl font-display text-cocoa-600">{{ number_format($totalStok) }}</p>
                <p class="text-xs text-cocoa-400">Unit tersedia</p>
            </div>
            <div class="rounded-2xl border border-latte-200 bg-white p-4 shadow-soft">
                <p class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Transaksi</p>
                <p class="mt-3 text-3xl font-display text-cocoa-600">{{ $totalTransaksi }}</p>
                <p class="text-xs text-cocoa-400">Sejak mulai digunakan</p>
            </div>
            <div class="rounded-2xl border border-latte-200 bg-white p-4 shadow-soft">
                <p class="text-xs uppercase tracking-[0.3em] text-cocoa-400">Ulasan</p>
                <p class="mt-3 text-3xl font-display text-cocoa-600">{{ $totalUlasan }}</p>
                <p class="text-xs text-cocoa-400">Feedback pelanggan</p>
            </div>
        </div>

        {{-- Quick actions --}}
        <div class="rounded-[32px] border border-latte-200 bg-white p-6 shadow-soft">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs uppercase tracking-[0.3em] text-primary">Aksi cepat</p>
                    <p class="text-sm text-cocoa-400">Keperluan yang paling sering dilakukan admin.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.produk.create') }}"
                       class="inline-flex items-center gap-2 rounded-full bg-primary px-4 py-2 text-xs font-semibold text-white shadow-soft">
                        <i class="fa-solid fa-plus"></i> Produk baru
                    </a>
                    <a href="{{ route('admin.stok.create') }}"
                       class="inline-flex items-center gap-2 rounded-full border border-latte-200 px-4 py-2 text-xs font-semibold text-cocoa-500 hover:border-primary hover:text-primary transition">
                        <i class="fa-solid fa-boxes-packing"></i> Update stok
                    </a>
                    <a href="{{ route('admin.galeri.create') }}"
                       class="inline-flex items-center gap-2 rounded-full border border-latte-200 px-4 py-2 text-xs font-semibold text-cocoa-500 hover:border-primary hover:text-primary transition">
                        <i class="fa-solid fa-image"></i> Tambah galeri
                    </a>
                    <a href="{{ route('admin.laporan.index') }}"
                       class="inline-flex items-center gap-2 rounded-full border border-latte-200 px-4 py-2 text-xs font-semibold text-cocoa-500 hover:border-primary hover:text-primary transition">
                        <i class="fa-solid fa-file-lines"></i> Laporan
                    </a>
                </div>
            </div>
        </div>

        {{-- Live stats --}}
        <div class="grid gap-6 lg:grid-cols-3">
            <div class="rounded-3xl border border-latte-200 bg-white p-6 shadow-soft lg:col-span-2">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-[0.3em] text-primary">Omzet 6 bulan</p>
                        <p class="text-sm text-cocoa-400">Total: Rp{{ number_format(array_sum($chartValues), 0, ',', '.') }}</p>
                    </div>
                    <span class="text-xs text-cocoa-400">Auto-update tiap transaksi</span>
                </div>
                <canvas id="omzetChart" class="mt-6 h-64"></canvas>
            </div>

            <div class="space-y-6">
                <div class="rounded-3xl border border-latte-200 bg-white p-6 shadow-soft">
                    <p class="text-xs uppercase tracking-[0.3em] text-primary">Hari ini</p>
                    <div class="mt-4 space-y-3">
                        <div>
                            <p class="text-sm text-cocoa-400">Transaksi</p>
                            <p class="text-2xl font-display text-cocoa-600">{{ $transaksiHariIni }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-cocoa-400">Omzet</p>
                            <p class="text-2xl font-display text-primary">Rp{{ number_format($omzetHariIni, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
                <div class="rounded-3xl border border-latte-200 bg-white p-6 shadow-soft">
                    <p class="text-xs uppercase tracking-[0.3em] text-primary mb-3">Stok tipis</p>
                    @forelse($produkStokRendah as $produk)
                        <div class="flex items-center justify-between text-sm py-2 border-b border-dashed last:border-0 border-latte-200">
                            <span class="text-cocoa-500">{{ $produk->nama }}</span>
                            <span class="font-semibold text-red-500">{{ $produk->stok }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-cocoa-400">Semua stok aman.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-3xl border border-latte-200 bg-white p-6 shadow-soft">
                <div class="flex items-center justify-between mb-4">
                    <p class="text-xs uppercase tracking-[0.3em] text-primary">Transaksi terbaru</p>
                    <a href="{{ route('admin.laporan.index') }}" class="text-xs text-primary hover:underline">Detail</a>
                </div>
                <div class="space-y-3">
                    @forelse($transaksiTerbaru as $trx)
                        <div class="rounded-2xl border border-latte-200 px-4 py-3 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-cocoa-600">#{{ $trx->kode ?? $trx->id }}</p>
                                <p class="text-xs text-cocoa-400">
                                    {{ $trx->kasir->nama ?? 'Online' }} • {{ $trx->created_at->format('d M H:i') }}
                                </p>
                            </div>
                            <p class="font-semibold text-primary">Rp{{ number_format($trx->total, 0, ',', '.') }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-cocoa-400">Belum ada transaksi.</p>
                    @endforelse
                </div>
            </div>
            <div class="rounded-3xl border border-latte-200 bg-white p-6 shadow-soft">
                <p class="text-xs uppercase tracking-[0.3em] text-primary mb-4">Catatan penting</p>
                <ul class="space-y-3 text-sm text-cocoa-500">
                    <li>• Pastikan stok diupdate setelah restok fisik.</li>
                    <li>• Upload foto galeri baru setelah event sekolah.</li>
                    <li>• Unduh laporan tiap akhir minggu untuk arsip.</li>
                </ul>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('omzetChart')
        if (!ctx) return
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Omzet',
                    data: @json($chartValues),
                    borderColor: '#C47A45',
                    backgroundColor: 'rgba(196, 122, 69, 0.15)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 3,
                    pointRadius: 4,
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: '#94a3b8' }, grid: { display: false } },
                    y: { ticks: { color: '#94a3b8', callback: v => 'Rp' + Intl.NumberFormat('id-ID').format(v) } }
                }
            }
        })
    })
</script>
@endpush

