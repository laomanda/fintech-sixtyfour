<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->nama }} - Food Fafa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-orange-50">

    <!-- Navbar -->
    <nav class="bg-white shadow-md fixed w-full top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <img src="{{ asset('images/logo.png') }}" alt="Food Fafa Logo" class="h-10 w-10">
                    <span class="text-2xl font-bold text-orange-600">Food Fafa</span>
                </div>

                <!-- Menu Desktop -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('landing.index') }}" class="text-gray-700 hover:text-orange-600 transition">Beranda</a>
                    <a href="{{ route('landing.index') }}#produk" class="text-gray-700 hover:text-orange-600 transition">Produk</a>
                    <a href="{{ route('landing.index') }}#galeri" class="text-gray-700 hover:text-orange-600 transition">Galeri</a>
                    <a href="{{ route('landing.index') }}#tentang" class="text-gray-700 hover:text-orange-600 transition">Tentang Kami</a>
                    <a href="{{ route('landing.index') }}#kontak" class="text-gray-700 hover:text-orange-600 transition">Kontak</a>
                    <a href="{{ route('login') }}" class="bg-orange-600 text-white px-6 py-2 rounded-full hover:bg-orange-700 transition">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button class="md:hidden text-gray-700" id="mobile-menu-btn">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div class="hidden md:hidden pb-4" id="mobile-menu">
                <a href="{{ route('landing.index') }}" class="block py-2 text-gray-700 hover:text-orange-600">Beranda</a>
                <a href="{{ route('landing.index') }}#produk" class="block py-2 text-gray-700 hover:text-orange-600">Produk</a>
                <a href="{{ route('landing.index') }}#galeri" class="block py-2 text-gray-700 hover:text-orange-600">Galeri</a>
                <a href="{{ route('landing.index') }}#tentang" class="block py-2 text-gray-700 hover:text-orange-600">Tentang Kami</a>
                <a href="{{ route('landing.index') }}#kontak" class="block py-2 text-gray-700 hover:text-orange-600">Kontak</a>
                <a href="{{ route('login') }}" class="block py-2 text-orange-600 font-semibold">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Breadcrumb -->
    <div class="pt-24 pb-4 bg-white">
        <div class="container mx-auto px-4">
            <nav class="flex text-gray-600 text-sm">
                <a href="{{ route('landing.index') }}" class="hover:text-orange-600 transition">
                    <i class="fas fa-home mr-1"></i>Beranda
                </a>
                <span class="mx-2">/</span>
                <a href="{{ route('landing.index') }}#produk" class="hover:text-orange-600 transition">Produk</a>
                <span class="mx-2">/</span>
                <span class="text-orange-600 font-semibold">{{ $product->nama }}</span>
            </nav>
        </div>
    </div>

    <!-- Product Detail Section -->
    <section class="py-8 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Product Images -->
                <div>
                    <!-- Main Image -->
                    <div class="mb-4 bg-gray-100 rounded-lg overflow-hidden">
                        <img id="mainImage"
                             src="{{ $images->first() ? asset('images/products/' . $images->first()->foto) : asset('images/products/' . $product->foto) }}"
                             alt="{{ $product->nama }}"
                             class="w-full h-96 object-cover">
                    </div>

                    <!-- Thumbnail Images -->
                    @if($images->count() > 0)
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($images as $img)
                        <div class="cursor-pointer border-2 border-transparent hover:border-orange-600 rounded-lg overflow-hidden transition"
                             onclick="changeImage('{{ asset('images/products/' . $img->foto) }}', this)">
                            <img src="{{ asset('images/products/' . $img->foto) }}"
                                 alt="{{ $product->nama }}"
                                 class="w-full h-20 object-cover">
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div>
                    <!-- Product Title & Rating -->
                    <h1 class="text-4xl font-bold text-gray-800 mb-3">{{ $product->nama }}</h1>

                    <div class="flex items-center gap-4 mb-4">
                        @if($product->rating)
                        <div class="flex items-center">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($product->rating))
                                    <i class="fas fa-star text-yellow-400"></i>
                                @elseif($i - 0.5 <= $product->rating)
                                    <i class="fas fa-star-half-alt text-yellow-400"></i>
                                @else
                                    <i class="far fa-star text-yellow-400"></i>
                                @endif
                            @endfor
                            <span class="ml-2 text-gray-700 font-semibold">{{ number_format($product->rating, 1) }}</span>
                            <span class="ml-2 text-gray-500">({{ $reviews->count() }} ulasan)</span>
                        </div>
                        @endif

                        @if($product->terjual)
                        <div class="text-gray-600">
                            <i class="fas fa-shopping-bag mr-1"></i>
                            {{ number_format($product->terjual) }} Terjual
                        </div>
                        @endif
                    </div>

                    <!-- Price -->
                    <div class="bg-orange-50 rounded-lg p-4 mb-6">
                        <div class="flex items-baseline gap-3">
                            @if($product->harga_coret)
                            <span class="text-gray-400 line-through text-xl">
                                Rp {{ number_format($product->harga_coret, 0, ',', '.') }}
                            </span>
                            <span class="bg-red-500 text-white px-2 py-1 rounded text-sm font-semibold">
                                {{ round((($product->harga_coret - $product->harga) / $product->harga_coret) * 100) }}%
                            </span>
                            @endif
                        </div>
                        <div class="text-4xl font-bold text-orange-600">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </div>
                    </div>

                    <!-- Stock Status -->
                    <div class="mb-6">
                        @if($product->stok > 0)
                        <div class="flex items-center text-green-600">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span class="font-semibold">Stok Tersedia ({{ $product->stok }} unit)</span>
                        </div>
                        @else
                        <div class="flex items-center text-red-600">
                            <i class="fas fa-times-circle mr-2"></i>
                            <span class="font-semibold">Stok Habis</span>
                        </div>
                        @endif
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-3">Deskripsi Produk</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $product->deskripsi }}</p>
                    </div>

                    <!-- Product Details -->
                    @if($product->kategori || $product->berat)
                    <div class="border-t border-b border-gray-200 py-4 mb-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-3">Detail Produk</h3>
                        <div class="grid grid-cols-2 gap-4">
                            @if($product->kategori)
                            <div>
                                <span class="text-gray-500">Kategori:</span>
                                <span class="text-gray-800 font-semibold ml-2">{{ $product->kategori }}</span>
                            </div>
                            @endif
                            @if($product->berat)
                            <div>
                                <span class="text-gray-500">Berat:</span>
                                <span class="text-gray-800 font-semibold ml-2">{{ $product->berat }} gram</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Quantity Selector -->
                    <div class="mb-6">
                        <label class="text-gray-700 font-semibold mb-2 block">Jumlah Pesanan</label>
                        <div class="flex items-center gap-3">
                            <button onclick="decreaseQty()" class="bg-gray-200 hover:bg-gray-300 w-10 h-10 rounded-lg transition">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" id="quantity" value="1" min="1" max="{{ $product->stok }}"
                                   class="w-20 text-center border-2 border-gray-300 rounded-lg py-2 font-semibold">
                            <button onclick="increaseQty()" class="bg-gray-200 hover:bg-gray-300 w-10 h-10 rounded-lg transition">
                                <i class="fas fa-plus"></i>
                            </button>
                            <span class="text-gray-500 ml-2">Stok: {{ $product->stok }}</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-4">
                        <button class="flex-1 bg-orange-600 text-white py-4 rounded-lg hover:bg-orange-700 transition font-semibold text-lg"
                                @if($product->stok <= 0) disabled @endif>
                            <i class="fas fa-shopping-cart mr-2"></i>Tambah ke Keranjang
                        </button>
                        <button class="flex-1 bg-green-600 text-white py-4 rounded-lg hover:bg-green-700 transition font-semibold text-lg"
                                @if($product->stok <= 0) disabled @endif>
                            <i class="fas fa-bolt mr-2"></i>Beli Sekarang
                        </button>
                        <button class="bg-white border-2 border-orange-600 text-orange-600 px-6 py-4 rounded-lg hover:bg-orange-50 transition">
                            <i class="far fa-heart text-2xl"></i>
                        </button>
                    </div>

                    <!-- Share Buttons -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <span class="text-gray-700 font-semibold mr-4">Bagikan:</span>
                        <div class="inline-flex gap-2">
                            <a href="https://wa.me/?text={{ urlencode($product->nama . ' - ' . request()->url()) }}"
                               target="_blank"
                               class="bg-green-500 text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-green-600 transition">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                               target="_blank"
                               class="bg-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-blue-700 transition">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($product->nama) }}&url={{ urlencode(request()->url()) }}"
                               target="_blank"
                               class="bg-sky-500 text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-sky-600 transition">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <button onclick="copyLink()" class="bg-gray-600 text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-gray-700 transition">
                                <i class="fas fa-link"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section class="py-12 bg-orange-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-800 mb-8">
                <i class="fas fa-star text-yellow-400 mr-2"></i>Ulasan Pelanggan
            </h2>

            @if($reviews->count() > 0)
            <!-- Rating Summary -->
            <div class="bg-white rounded-lg p-6 mb-8">
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <div class="text-center">
                        <div class="text-6xl font-bold text-orange-600 mb-2">{{ number_format($product->rating, 1) }}</div>
                        <div class="flex justify-center text-yellow-400 text-2xl mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($product->rating))
                                    <i class="fas fa-star"></i>
                                @elseif($i - 0.5 <= $product->rating)
                                    <i class="fas fa-star-half-alt"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                        <p class="text-gray-600">{{ $reviews->count() }} Ulasan</p>
                    </div>

                    <div class="flex-1 w-full">
                        @php
                            $ratingCounts = $reviews->groupBy('rating')->map->count();
                        @endphp
                        @for($i = 5; $i >= 1; $i--)
                        <div class="flex items-center gap-3 mb-2">
                            <span class="text-gray-600 w-8">{{ $i }} <i class="fas fa-star text-yellow-400 text-xs"></i></span>
                            <div class="flex-1 bg-gray-200 rounded-full h-3">
                                <div class="bg-orange-600 h-3 rounded-full"
                                     style="width: {{ $reviews->count() > 0 ? ($ratingCounts->get($i, 0) / $reviews->count() * 100) : 0 }}%"></div>
                            </div>
                            <span class="text-gray-600 w-12 text-right">{{ $ratingCounts->get($i, 0) }}</span>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>

            <!-- Reviews List -->
            <div class="space-y-4">
                @foreach($reviews as $review)
                <div class="bg-white rounded-lg p-6 shadow-sm">
                    <div class="flex items-start gap-4">
                        <img src="{{ $review->user->foto ? asset('images/users/' . $review->user->foto) : asset('images/default-avatar.png') }}"
                             alt="{{ $review->user->name }}"
                             class="w-12 h-12 rounded-full object-cover">

                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <h4 class="font-semibold text-gray-800">{{ $review->user->name }}</h4>
                                    <div class="flex items-center gap-2">
                                        <div class="flex text-yellow-400">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $review->rating)
                                                    <i class="fas fa-star"></i>
                                                @else
                                                    <i class="far fa-star"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <span class="text-gray-500 text-sm">{{ $review->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                @if($review->verified_purchase)
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                    <i class="fas fa-check-circle mr-1"></i>Pembeli
                                </span>
                                @endif
                            </div>

                            <p class="text-gray-700 mb-3">{{ $review->komentar }}</p>

                            @if($review->foto)
                            <div class="flex gap-2 mb-3">
                                @foreach(json_decode($review->foto) as $foto)
                                <img src="{{ asset('images/reviews/' . $foto) }}"
                                     alt="Review photo"
                                     class="w-20 h-20 object-cover rounded-lg cursor-pointer hover:opacity-80 transition"
                                     onclick="openImageModal('{{ asset('images/reviews/' . $foto) }}')">
                                @endforeach
                            </div>
                            @endif

                            @if($review->balasan)
                            <div class="bg-orange-50 rounded-lg p-4 mt-3 border-l-4 border-orange-600">
                                <div class="flex items-center gap-2 mb-2">
                                    <i class="fas fa-store text-orange-600"></i>
                                    <span class="font-semibold text-gray-800">Balasan Penjual</span>
                                </div>
                                <p class="text-gray-700">{{ $review->balasan }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            @if($reviews->count() >= 5)
            <div class="text-center mt-8">
                <button class="bg-white text-orange-600 border-2 border-orange-600 px-8 py-3 rounded-lg hover:bg-orange-50 transition">
                    Lihat Semua Ulasan <i class="fas fa-arrow-down ml-2"></i>
                </button>
            </div>
            @endif

            @else
            <div class="bg-white rounded-lg p-12 text-center">
                <i class="fas fa-comments text-6xl text-gray-300 mb-4"></i>
                <p class="text-xl text-gray-500">Belum ada ulasan untuk produk ini</p>
                <p class="text-gray-400 mt-2">Jadilah yang pertama memberikan ulasan!</p>
            </div>
            @endif
        </div>
    </section>

    <!-- Related Products -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-800 mb-8">Produk Terkait</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                <!-- Placeholder untuk produk terkait -->
                @for($i = 1; $i <= 5; $i++)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                    <div class="relative h-40 bg-gray-200">
                        <img src="{{ asset('images/products/related-' . $i . '.jpg') }}" alt="Produk Terkait" class="w-full h-full object-cover">
                    </div>
                    <div class="p-3">
                        <h3 class="text-sm font-semibold text-gray-800 mb-1 truncate">Produk Terkait {{ $i }}</h3>
                        <div class="text-lg font-bold text-orange-600 mb-2">Rp 50.000</div>
                        <div class="flex items-center text-xs text-gray-600">
                            <i class="fas fa-star text-yellow-400 mr-1"></i>
                            <span>4.5</span>
                            <span class="mx-1">|</span>
                            <span>100 Terjual</span>
                        </div>
                    </div>
                </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <img src="{{ asset('images/logo-white.png') }}" alt="Food Fafa" class="h-10 w-10">
                        <span class="text-2xl font-bold">Food Fafa</span>
                    </div>
                    <p class="text-gray-400">Hidangan berkualitas dengan cita rasa istimewa untuk keluarga Indonesia.</p>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4">Menu Cepat</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('landing.index') }}" class="text-gray-400 hover:text-orange-400 transition">Beranda</a></li>
                        <li><a href="{{ route('landing.index') }}#produk" class="text-gray-400 hover:text-orange-400 transition">Produk</a></li>
                        <li><a href="{{ route('landing.index') }}#galeri" class="text-gray-400 hover:text-orange-400 transition">Galeri</a></li>
                        <li><a href="{{ route('landing.index') }}#tentang" class="text-gray-400 hover:text-orange-400 transition">Tentang Kami</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4">Layanan</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-orange-400 transition">Cara Pemesanan</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-orange-400 transition">Kebijakan Privasi</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-orange-400 transition">Syarat & Ketentuan</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-orange-400 transition">FAQ</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4">Hubungi Kami</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-phone mr-2 text-orange-400"></i>+62 812-3456-7890</li>
                        <li><i class="fas fa-envelope mr-2 text-orange-400"></i>info@foodfafa.com</li>
                        <li><i class="fas fa-map-marker-alt mr-2 text-orange-400"></i>Jakarta, Indonesia</li>
                    </ul>
                    <div class="flex space-x-3 mt-4">
                        <a href="#" class="bg-gray-700 w-10 h-10 rounded-full flex items-center justify-center hover:bg-orange-600 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="bg-gray-700 w-10 h-10 rounded-full flex items-center justify-center hover:bg-orange-600 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="bg-gray-700 w-10 h-10 rounded-full flex items-center justify-center hover:bg-orange-600 transition">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 Food Fafa. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/6281234567890?text=Halo,%20saya%20tertarik%20dengan%20{{ urlencode($product->nama) }}"
       target="_blank"
       class="fixed bottom-6 right-6 bg-green-500 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg hover:bg-green-600 transition z-50">
        <i class="fab fa-whatsapp text-3xl"></i>
    </a>

    <!-- Image Modal -->
    <div id="imageModal" class="hidden fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center p-4" onclick="closeImageModal()">
        <button class="absolute top-4 right-4 text-white text-4xl hover:text-orange-400 transition" onclick="closeImageModal()">
            <i class="fas fa-times"></i>
        </button>
        <img id="modalImage" src="" alt="Review Image" class="max-w-full max-h-full rounded-lg">
    </div>

    <!-- Scripts -->
    <script>
        // Mobile Menu Toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Quantity Functions
        function increaseQty() {
            const input = document.getElementById('quantity');
            const max = parseInt(input.getAttribute('max'));
            const current = parseInt(input.value);
            if (current < max) {
                input.value = current + 1;
            }
        }

        function decreaseQty() {
            const input = document.getElementById('quantity');
            const current = parseInt(input.value);
            if (current > 1) {
                input.value = current - 1;
            }
        }

        // Change Main Image
        function changeImage(src, element) {
            document.getElementById('mainImage').src = src;

            // Remove border from all thumbnails
            document.querySelectorAll('.grid.grid-cols-4 > div').forEach(div => {
                div.classList.remove('border-orange-600');
                div.classList.add('border-transparent');
            });

            // Add border to clicked thumbnail
            element.classList.remove('border-transparent');
            element.classList.add('border-orange-600');
        }

        // Copy Link Function
        function copyLink() {
            navigator.clipboard.writeText(window.location.href);
            alert('Link berhasil disalin!');
        }

        // Image Modal Functions
        function openImageModal(src) {
            document.getElementById('modalImage').src = src;
            document.getElementById('imageModal').classList.remove('hidden');
        }

        function closeImageModal() {
            document.getElementById('imageModal').classList.add('hidden');
        }

        // Prevent quantity input from exceeding max
        document.getElementById('quantity').addEventListener('input', function() {
            const max = parseInt(this.getAttribute('max'));
            const min = parseInt(this.getAttribute('min'));
            let value = parseInt(this.value);

            if (value > max) this.value = max;
            if (value < min) this.value = min;
        });
    </script>
</body>
</html>
