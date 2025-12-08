@extends('layouts.landing')

@section('title', 'Pesanan Berhasil | Kantin donaTea')

@section('content')
    {{-- HERO SUCCESS --}}
    <section class="relative bg-sky-50 border-b border-slate-200/70 py-16 md:py-20 overflow-hidden">
        {{-- bubble aksen --}}
        <div class="pointer-events-none absolute -top-24 right-8 h-40 w-40 rounded-full bg-pink-200/55 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 left-4 h-56 w-56 rounded-full bg-sky-200/60 blur-3xl"></div>

        <div class="relative z-10 mx-auto max-w-3xl px-4 sm:px-6 text-center space-y-6">
            <span
                class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 text-2xl shadow-md">
                <i class="fa-solid fa-circle-check"></i>
            </span>

            <div class="space-y-2">
                <p class="text-[11px] font-semibold tracking-[0.28em] uppercase text-emerald-500">
                    Pesanan Berhasil
                </p>
                <h1 class="text-2xl md:text-3xl lg:text-4xl font-semibold text-slate-900">
                    Pesananmu sudah tercatat di kantin
                </h1>
                <p class="text-sm md:text-base text-slate-600 max-w-xl mx-auto">
                    Tunjukkan kode transaksi di bawah ini kepada kasir saat mengambil pesanan.
                    Simpan atau screenshot halaman ini supaya tidak hilang.
                </p>
            </div>

            {{-- Kode transaksi + copy --}}
            <div x-data="{ copied: false }" class="flex flex-col items-center gap-2">
                <div
                    class="inline-flex items-center gap-3 rounded-full bg-white px-5 py-2 border border-slate-200 shadow-[0_16px_40px_rgba(15,23,42,0.08)]">
                    <span class="text-xs font-semibold tracking-[0.26em] uppercase text-slate-400">
                        Kode Transaksi
                    </span>
                    <span class="text-base md:text-lg font-bold text-pink-500">
                        {{ $transaksi->kode_transaksi }}
                    </span>
                </div>

                <button type="button"
                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white/80 px-4 py-1.5 text-[11px] font-semibold text-slate-600 hover:border-pink-400 hover:text-pink-500 transition"
                        @click="navigator.clipboard.writeText('{{ $transaksi->kode_transaksi }}'); copied = true; setTimeout(() => copied = false, 2000);">
                    <i class="fa-solid fa-copy text-[10px]"></i>
                    Salin kode transaksi
                </button>

                <span x-show="copied" x-transition
                      class="text-[11px] text-emerald-500 font-medium">
                    Kode berhasil disalin ✔
                </span>
            </div>
        </div>
    </section>

    {{-- DETAIL RINGKASAN --}}
    <section class="bg-white py-14 md:py-16">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 space-y-8">

            {{-- Kartu ringkasan --}}
            <div
                class="rounded-[32px] border border-slate-100 bg-white shadow-[0_22px_55px_rgba(15,23,42,0.08)] p-6 md:p-7 space-y-5">

                {{-- header ringkasan --}}
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="space-y-1">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-pink-500">
                            Ringkasan pesanan
                        </p>
                        <p class="text-base md:text-lg font-semibold text-slate-900">
                            {{ $transaksi->customer_nama }}
                        </p>
                        <p class="text-sm text-slate-500">
                            {{ $transaksi->customer_no_hp }}
                        </p>
                    </div>

                    <div class="text-right space-y-1">
                        <p class="text-[11px] uppercase tracking-[0.3em] text-slate-400">
                            Total bayar
                        </p>
                        <p class="text-2xl md:text-3xl font-semibold text-pink-500">
                            Rp{{ number_format($transaksi->total, 0, ',', '.') }}
                        </p>
                        <p class="text-[11px] font-medium text-slate-500">
                            {{ strtoupper($transaksi->metode_pembayaran) }}
                        </p>
                    </div>
                </div>

                {{-- daftar item --}}
                <div class="border border-dashed border-slate-200 rounded-2xl p-4 md:p-5 space-y-3 bg-slate-50/40">
                    @foreach ($transaksi->items as $item)
                        <div class="flex items-center justify-between text-sm text-slate-600">
                            <div>
                                <p class="font-semibold text-slate-900">
                                    {{ $item->product->nama ?? 'Produk' }}
                                </p>
                                <p class="text-[11px] text-slate-500">
                                    {{ $item->qty }} ×
                                    Rp{{ number_format($item->harga, 0, ',', '.') }}
                                </p>
                            </div>
                            <p class="font-semibold text-pink-500">
                                Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                            </p>
                        </div>
                    @endforeach
                </div>

                {{-- status info --}}
                <div
                    class="rounded-2xl bg-sky-50 border border-sky-100 px-4 py-3 text-xs md:text-sm text-slate-600 flex gap-3 items-start">
                    <span
                        class="mt-0.5 flex h-6 w-6 items-center justify-center rounded-full bg-white text-pink-500 border border-slate-200 text-[11px]">
                        <i class="fa-solid fa-circle-info"></i>
                    </span>
                    <p>
                        Status pesanan saat ini:
                        <span class="font-semibold text-pink-500">
                            {{ strtoupper($transaksi->order_status ?? 'PENDING') }}
                        </span>.
                        Tunjukkan <span class="font-semibold">kode transaksi</span> ke kasir saat melakukan pembayaran
                        atau pengambilan menu. Ikuti instruksi dari petugas kantin jika ada perubahan.
                    </p>
                </div>
            </div>

            {{-- CTA bawah --}}
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('produk.list') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-full bg-pink-500 px-6 py-3 text-sm font-semibold text-white shadow-md hover:bg-pink-600 hover:shadow-lg transition">
                    <i class="fa-solid fa-basket-shopping text-xs"></i>
                    Pesan lagi
                </a>

                <a href="{{ route('home') }}#ulasan"
                   class="inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-700 hover:border-pink-500 hover:text-pink-500 transition">
                    <i class="fa-solid fa-star text-xs"></i>
                    Lihat ulasan pelanggan
                </a>

                <a href="{{ route('customer.cart.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-700 hover:border-slate-400 transition">
                    <i class="fa-solid fa-bag-shopping text-xs"></i>
                    Kembali ke keranjang
                </a>
            </div>
        </div>
    </section>

    @push('scripts')
    <script>
        // Polling untuk check status transaksi setiap 3 detik
        // Jika status berubah menjadi dibatalkan, redirect ke halaman gagal
        let pollInterval = null;
        let pollCount = 0;
        const maxPollCount = 100; // Maksimal 100 kali polling (5 menit jika 3 detik per polling)

        function checkTransactionStatus() {
            pollCount++;
            
            // Stop polling setelah maksimal
            if (pollCount > maxPollCount) {
                if (pollInterval) {
                    clearInterval(pollInterval);
                    pollInterval = null;
                }
                return;
            }

            fetch('{{ route("customer.checkout.success", $transaksi->id) }}', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                credentials: 'same-origin'
            })
            .then(response => {
                // Check jika response adalah JSON
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
                    return response.json();
                } else {
                    // Jika bukan JSON, berarti redirect terjadi
                    // Laravel akan return redirect response
                    return response.text().then(() => {
                        // Jika redirect, reload halaman untuk follow redirect
                        window.location.reload();
                    });
                }
            })
            .then(data => {
                if (data && data.redirect) {
                    // Redirect ke halaman gagal
                    window.location.href = data.redirect;
                } else if (data && data.status === 'dibatalkan') {
                    // Status dibatalkan, redirect ke halaman gagal
                    window.location.href = '{{ route("customer.checkout.failed", $transaksi->id) }}';
                } else if (data && data.status === 'selesai') {
                    // Status selesai, redirect ke halaman complete
                    window.location.href = '{{ route("customer.checkout.success", $transaksi->id) }}';
                }
            })
            .catch(error => {
                console.error('Error checking transaction status:', error);
            });
        }

        // Mulai polling setelah halaman load
        document.addEventListener('DOMContentLoaded', function() {
            // Mulai polling setiap 3 detik
            pollInterval = setInterval(checkTransactionStatus, 3000);
        });

        // Stop polling saat user meninggalkan halaman
        window.addEventListener('beforeunload', function() {
            if (pollInterval) {
                clearInterval(pollInterval);
            }
        });
    </script>
    @endpush
@endsection
