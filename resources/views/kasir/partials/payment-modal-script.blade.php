<script>
    function paymentModalData() {
        return {
            show: false,
            transactionId: null,
            kodeTransaksi: '',
            total: 0,
            jumlahBayar: 0,
            kembalian: 0,
            items: [],
            formAction: '',

            openModal(transactionId, kodeTransaksi, total, items) {
                // Ensure items is an array
                if (!Array.isArray(items)) {
                    console.error('Items is not an array:', items);
                    items = [];
                }

                this.transactionId = transactionId;
                this.kodeTransaksi = kodeTransaksi;
                this.total = parseFloat(total) || 0;
                this.items = items;
                this.jumlahBayar = this.total;
                this.formAction = `/kasir/payment/confirm-cash/${transactionId}`;
                this.updateKembalian();
                this.show = true;

                // Debug log
                console.log('Modal opened with items:', this.items);
                console.log('Total:', this.total);

                // Focus on input after modal opens
                this.$nextTick(() => {
                    const input = this.$el.querySelector('input[name="jumlah_bayar"]');
                    if (input) {
                        input.focus();
                        input.select();
                    }
                });
            },

            closeModal() {
                this.show = false;
                this.transactionId = null;
                this.kodeTransaksi = '';
                this.total = 0;
                this.jumlahBayar = 0;
                this.kembalian = 0;
                this.items = [];
            },

            updateKembalian() {
                this.kembalian = this.jumlahBayar - this.total;
            },

            submitPayment() {
                if (this.kembalian < 0) {
                    // Tampilkan error menggunakan flash message style
                    this.showError('Jumlah bayar tidak boleh kurang dari total pembayaran!');
                    return;
                }

                // Validasi jumlah bayar harus diisi
                if (!this.jumlahBayar || this.jumlahBayar <= 0) {
                    this.showError('Silakan masukkan jumlah bayar!');
                    return;
                }

                // Validasi jumlah bayar harus >= total
                if (this.jumlahBayar < this.total) {
                    this.showError('Jumlah bayar tidak boleh kurang dari total pembayaran!');
                    return;
                }

                // Langsung submit form tanpa popup konfirmasi lagi
                // Karena modal "Detail Pesanan" ini sendiri sudah merupakan konfirmasi
                const form = document.getElementById('paymentForm');
                if (form) {
                    form.submit();
                }
            },

            showError(message) {
                // Buat elemen flash message sementara
                const flashDiv = document.createElement('div');
                flashDiv.className = 'fixed z-50 bottom-4 right-4 max-w-sm rounded-2xl border border-red-200 bg-red-50 shadow-soft px-4 py-3';
                flashDiv.innerHTML = `
                    <div class="flex items-start gap-3">
                        <div class="mt-0.5">
                            <div class="w-7 h-7 rounded-full bg-red-500/10 grid place-items-center">
                                <i class="fa-solid fa-circle-exclamation text-xs text-red-800"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs font-semibold text-red-800 mb-0.5">Terjadi Kesalahan</p>
                            <p class="text-xs text-red-800 leading-relaxed">${message}</p>
                        </div>
                        <button onclick="this.parentElement.parentElement.remove()" class="text-red-400 hover:text-red-600 transition text-xs">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                `;
                document.body.appendChild(flashDiv);
                setTimeout(() => flashDiv.remove(), 5000);
            },

            printStruk(format = 'print') {
                const url = `/kasir/transaksi/${this.transactionId}/print?format=${format}&jumlah_bayar=${this.jumlahBayar}`;
                window.open(url, '_blank');
            },

            formatCurrency(amount) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(amount));
            }
        };
    }

    function openPaymentModal(transactionId, kodeTransaksi, total, items) {
        // Wait for Alpine to be ready
        if (typeof Alpine === 'undefined') {
            console.error('Alpine.js is not loaded');
            setTimeout(() => openPaymentModal(transactionId, kodeTransaksi, total, items), 100);
            return;
        }

        // Parse items if it's a string
        if (typeof items === 'string') {
            try {
                items = JSON.parse(items);
            } catch (e) {
                console.error('Error parsing items:', e);
                items = [];
            }
        }

        // Ensure items is an array
        if (!Array.isArray(items)) {
            console.error('Items is not an array:', items);
            items = [];
        }

        console.log('openPaymentModal called with:', { transactionId, kodeTransaksi, total, itemsCount: items.length, items });

        // Find the modal element
        const modal = document.querySelector('[x-data*="paymentModalData"]');
        if (modal) {
            // Wait a bit for Alpine to initialize if needed
            setTimeout(() => {
                // Get Alpine component instance
                let component = null;
                if (typeof Alpine.$data === 'function') {
                    component = Alpine.$data(modal);
                } else if (modal._x_dataStack && modal._x_dataStack[0]) {
                    component = modal._x_dataStack[0];
                }

                if (component && typeof component.openModal === 'function') {
                    console.log('Calling openModal on component');
                    component.openModal(transactionId, kodeTransaksi, total, items);
                } else {
                    console.error('Component or openModal not found', { component, modal });
                }
            }, 50);
        } else {
            console.error('Modal element not found');
        }
    }

    // Event listener for bayar buttons
    function bindPaymentButtons() {
        document.querySelectorAll('.btn-bayar').forEach(button => {
            // Remove existing listeners
            button.replaceWith(button.cloneNode(true));
        });

        document.querySelectorAll('.btn-bayar').forEach(button => {
            button.addEventListener('click', function() {
                const transactionId = parseInt(this.getAttribute('data-transaction-id'));
                const kodeTransaksi = this.getAttribute('data-kode-transaksi');
                const total = parseFloat(this.getAttribute('data-total'));
                const itemsEncoded = this.getAttribute('data-items');

                let items = [];
                try {
                    if (itemsEncoded) {
                        const itemsJson = atob(itemsEncoded);
                        items = JSON.parse(itemsJson);
                        if (!Array.isArray(items)) items = [];
                    }
                } catch (e) {
                    items = [];
                }
                openPaymentModal(transactionId, kodeTransaksi, total, items);
            });
        });
    }

    // Bind initially
    document.addEventListener('DOMContentLoaded', function() {
        bindPaymentButtons();
    });
</script>

