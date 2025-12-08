@extends('layouts.landing')

@section('title', 'Pembayaran QRIS | Kantin donaTea')

@section('content')
    {{-- HERO QRIS --}}
    <section class="relative bg-sky-50 border-b border-slate-200/70 py-16 md:py-20 overflow-hidden">
        {{-- bubble aksen --}}
        <div class="pointer-events-none absolute -top-24 right-6 h-48 w-48 rounded-full bg-pink-200/55 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 left-4 h-60 w-60 rounded-full bg-sky-200/55 blur-[170px]"></div>

        <div class="relative z-10 mx-auto max-w-3xl px-4 sm:px-6 text-center space-y-5">
            <span
                class="inline-flex items-center justify-center rounded-full bg-white/90 border border-slate-100 h-14 w-14 text-pink-500 shadow-[0_16px_40px_rgba(15,23,42,0.12)]">
                <i class="fa-solid fa-qrcode text-lg"></i>
            </span>

            <div class="space-y-2">
                <p class="text-[11px] font-semibold tracking-[0.28em] uppercase text-pink-500">
                    Pembayaran QRIS
                </p>
                <h1 class="text-2xl md:text-3xl lg:text-[2.3rem] font-semibold text-slate-900 leading-snug">
                    Scan QR untuk menyelesaikan pembayaran
                </h1>
                <p class="text-sm md:text-base text-slate-600 max-w-xl mx-auto">
                    Setelah transfer, tekan tombol <span class="font-semibold text-slate-800">“Saya sudah membayar”</span>
                    lalu tunjukkan bukti pembayaran ke kasir untuk verifikasi.
                </p>
            </div>

            <div
                class="inline-flex items-center gap-2 rounded-full bg-white/95 px-6 py-2 text-xs md:text-sm font-semibold text-pink-500 shadow-[0_18px_45px_rgba(15,23,42,0.10)] border border-slate-100">
                <span class="text-slate-500">Kode Pesanan:</span>
                <span>{{ $transaksi->kode_transaksi }}</span>
            </div>
        </div>
    </section>

    {{-- QRIS + RINGKASAN --}}
    <section class="bg-white py-16">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 grid gap-10 lg:grid-cols-[1.25fr,0.95fr]">

            {{-- KARTU QRIS --}}
            <div
                class="rounded-[32px] border border-slate-100 bg-sky-50/60 p-7 md:p-8 shadow-[0_22px_55px_rgba(15,23,42,0.08)] flex flex-col items-center gap-5">
                {{-- gambar QR --}}
                <div
                    class="w-full max-w-sm rounded-[26px] border border-dashed border-pink-300/70 bg-white p-4 shadow-[0_18px_45px_rgba(15,23,42,0.06)]">
                    <img src="{{ asset('assets/Qris-64.jpeg') }}" alt="QRIS"
                        class="w-full max-h-[360px] object-contain rounded-2xl">
                </div>

                {{-- caption QRIS koperasi --}}
                <p class="text-sm font-semibold text-slate-800">
                    QRIS: <span class="text-pink-500">Koperasi 64 Hebat</span>
                </p>

                <p class="text-xs md:text-sm text-slate-500 text-center max-w-md">
                    Pastikan nominal yang kamu bayar sama dengan total pesanan yang tertera di ringkasan.
                    Jika terjadi selisih, segera konfirmasi ke kasir.
                </p>

                @php
                    $paymentStatus = strtolower($transaksi->payment_status ?? 'unpaid');
                @endphp

                <div class="w-full max-w-sm">
                    @if ($paymentStatus === 'unpaid')
                        {{-- TOMBOL HANYA MUNCUL SELAGI STATUS MASIH UNPAID --}}
                        <form action="{{ route('customer.checkout.qris.confirm', $transaksi->id) }}" method="POST"
                            onsubmit="this.querySelector('button').disabled = true;">
                            @csrf
                            <button type="submit"
                                class="w-full rounded-full bg-pink-500 px-6 py-3 text-sm font-semibold text-white shadow-soft
                           hover:bg-pink-600 transition disabled:opacity-60 disabled:cursor-not-allowed">
                                Saya sudah membayar
                            </button>
                        </form>
                    @else
                        {{-- SETELAH DITEKAN & STATUS BERUBAH, TOMBOL HILANG DIGANTI INFO --}}
                        <div
                            class="w-full rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs text-emerald-700">
                            Konfirmasi pembayaran kamu sudah diterima sistem.
                            Silakan tunjukkan bukti transfer ke kasir untuk verifikasi.
                        </div>
                    @endif
                </div>



            </div>

            {{-- RINGKASAN + ITEM --}}
            <div class="space-y-5">
                {{-- Ringkasan pembayaran --}}
                <div
                    class="rounded-3xl border border-slate-100 bg-white p-6 shadow-[0_18px_45px_rgba(15,23,42,0.06)] space-y-4">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-pink-500">
                        Ringkasan Pembayaran
                    </p>

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Total</span>
                        <span class="text-2xl font-semibold text-pink-500">
                            Rp{{ number_format($transaksi->total, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between text-sm text-slate-600">
                        <span>Nama</span>
                        <span class="font-semibold text-slate-900">
                            {{ $transaksi->customer_nama }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between text-sm text-slate-600">
                        <span>Nomor HP</span>
                        <span class="font-semibold text-slate-900">
                            {{ $transaksi->customer_no_hp }}
                        </span>
                    </div>

                    <div class="rounded-2xl bg-sky-50 border border-slate-200/80 p-3 text-[11px] md:text-xs text-slate-600">
                        <p>
                            Status pesanan:
                            <span class="font-semibold text-pink-500">
                                {{ strtoupper($transaksi->order_status ?? 'pending') }}
                            </span>
                            <br>
                            Status pembayaran:
                            <span class="font-semibold text-pink-500">
                                {{ strtoupper($transaksi->payment_status ?? 'unpaid') }}
                            </span>
                        </p>
                    </div>
                </div>

                {{-- Item pesanan --}}
                <div
                    class="rounded-3xl border border-slate-100 bg-white p-6 shadow-[0_18px_45px_rgba(15,23,42,0.06)] space-y-3">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-pink-500 mb-1">
                        Item Pesanan
                    </p>

                    @foreach ($transaksi->items as $item)
                        <div
                            class="flex items-center justify-between text-sm text-slate-600 border-b border-dashed border-slate-200 last:border-0 py-2 last:pb-0">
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

                {{-- Info bawah --}}
                <div class="rounded-2xl bg-amber-50 border border-amber-200/80 p-4 text-xs md:text-sm text-amber-800">
                    Setelah menekan tombol <span class="font-semibold">“Saya sudah membayar”</span>,
                    status akan berubah menjadi <span class="font-semibold">menunggu verifikasi</span>.
                    Tunjukkan bukti transfer ke kasir agar pembayaran dapat dikonfirmasi dan pesanan diproses.
                </div>
            </div>
        </div>
    </section>
@push('scripts')
    <script>
        // Poll order status every 3s to update UI in real time (check for menunggu_verifikasi or selesai)
        let qrisPollInterval = null;
        let qrisPollCount = 0;
        const qrisMaxPoll = 100; // ~5 minutes with 3s interval

        function checkQrisStatus() {
            qrisPollCount++;
            if (qrisPollCount > qrisMaxPoll) {
                if (qrisPollInterval) clearInterval(qrisPollInterval);
                return;
            }

            fetch('{{ route("customer.checkout.success", $transaksi->id) }}', {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                credentials: 'same-origin'
            })
            .then(r => r.json())
            .then(data => {
                if (!data) return;
                if (data.redirect) { window.location.href = data.redirect; return; }

                // Update UI depending on status / payment_status
                const payForm = document.querySelector('form[action*="checkout/qris/"]');
                const payButton = payForm ? payForm.querySelector('button[type="submit"]') : null;
                if (data.status === 'menunggu_verifikasi') {
                    if (payButton) payButton.disabled = true;
                    const msg = document.createElement('div');
                    msg.className = 'w-full rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs text-emerald-700';
                    msg.innerHTML = 'Status pesanan: <strong>Menunggu verifikasi</strong>. Silakan tunjukkan bukti pembayaran ke kasir.';
                    if (payForm && !payForm.__replaced) {
                        payForm.parentNode.replaceChild(msg, payForm);
                        payForm.__replaced = true;
                    }
                } else if (data.status === 'selesai') {
                    // Redirect to success page or full complete page
                    window.location.href = '{{ route("customer.checkout.success", $transaksi->id) }}';
                }
            })
            .catch(() => {});
        }

        document.addEventListener('DOMContentLoaded', function() {
            qrisPollInterval = setInterval(checkQrisStatus, 3000);
            // If Echo available, subscribe to transaction updates and update UI immediately
            if (window.Echo) {
                window.Echo.channel('transactions').listen('TransactionUpdated', (e) => {
                    if (e.id === {{ $transaksi->id }}) {
                        // refresh page UI by running checkQrisStatus once
                        checkQrisStatus();
                    }
                });
            }
        });

        window.addEventListener('beforeunload', function() { if (qrisPollInterval) clearInterval(qrisPollInterval); });
    </script>
@endpush

@endsection
