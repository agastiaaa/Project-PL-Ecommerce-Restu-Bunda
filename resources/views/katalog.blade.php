<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Katalog Snack | Restu Bunda Snack</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Leaflet CSS for Maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        #mitra-map {
            height: 360px;
            border-radius: 1rem;
            z-index: 10;
        }
    </style>
</head>

<body class="bg-[#F1F1F1] text-gray-800 antialiased selection:bg-[#F1BC36] selection:text-black" x-data="catalogApp()"
    x-init="initData()">

    <!-- Toast Notification -->
    <div x-cloak x-show="toast.show" x-transition
        class="fixed bottom-6 right-6 z-50 flex items-center gap-3 bg-gray-900 text-white px-5 py-3 rounded-xl shadow-2xl border border-gray-700">
        <div class="w-8 h-8 rounded-full bg-[#F1BC36] text-black font-bold flex items-center justify-center text-sm">
            ✓
        </div>
        <div>
            <p class="font-semibold text-sm" x-text="toast.title"></p>
            <p class="text-xs text-gray-300" x-text="toast.message"></p>
        </div>
    </div>

    <x-navbar />

    @if (session('checkout_success'))
        <div x-data="{ show: true }" x-show="show" x-cloak class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div
                class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-950 text-xs flex items-center justify-between gap-3 shadow-2xs">
                <div class="flex items-center gap-2">
                    <span class="font-extrabold">✓</span>
                    <span class="font-semibold">{{ session('checkout_success') }}</span>
                </div>
                <button @click="show = false"
                    class="text-emerald-700 hover:text-emerald-950 font-bold px-1">&times;</button>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div x-data="{ show: true }" x-show="show" x-cloak class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div
                class="p-3.5 rounded-2xl bg-red-50 border border-red-300 text-red-900 text-xs flex items-center justify-between gap-3 shadow-2xs">
                <span class="font-semibold">{{ $errors->first() }}</span>
                <button @click="show = false" class="text-red-700 hover:text-red-950 font-bold px-1">&times;</button>
            </div>
        </div>
    @endif

    @auth
        @if (Auth::user()->isOwner())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div
                    class="p-3.5 rounded-2xl bg-amber-50 border border-amber-300 text-amber-950 text-xs flex items-center gap-3 shadow-2xs">
                    <span class="text-base">ℹ️</span>
                    <div>
                        <strong class="font-extrabold">Pemberitahuan Akun Owner:</strong>
                        <span>Halaman katalog ini dikhususkan bagi pembeli (Pelanggan &amp; Mitra Toko yang ingin
                            berbelanja).
                            Halaman ini tidak memuat tombol kontrol manajemen toko.</span>
                    </div>
                </div>
            </div>
        @endif
    @endauth

    <!-- Main Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" id="katalog">

        <!-- Breadcrumbs & Badges -->
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <nav class="flex items-center gap-2 text-xs text-gray-500 font-medium">
                <a href="{{ route('home') }}" class="hover:text-black transition">Beranda</a>
                <span>›</span>
                <span class="text-amber-800 font-semibold bg-amber-100/70 px-2 py-0.5 rounded-md">
                    Katalog Snack
                </span>
            </nav>

            <span
                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-gray-200 text-gray-700 text-xs font-semibold shadow-xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Buka Sekarang (08.00 - 21.00 WIB)
            </span>
        </div>

        <!-- Catalog Header Banner -->
        <div class="bg-white rounded-3xl mb-10 border border-gray-200 shadow-sm relative overflow-hidden">
            <div class="relative flex flex-col lg:flex-row items-center min-h-[260px] lg:min-h-[300px]">
                <div class="relative z-20 w-full lg:w-[60%] p-6 sm:p-10 lg:p-12">
                    <h1
                        class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-800 tracking-tight leading-tight mb-3">
                        Katalog Snack
                    </h1>
                    <p class="text-base sm:text-lg text-gray-600 leading-relaxed max-w-xl">
                        Pilih varian keripik favoritmu dan langsung checkout tanpa menunggu lama.
                    </p>
                </div>

                <div
                    class="relative lg:absolute lg:inset-y-0 lg:right-0 z-10 w-full lg:w-[48%] h-56 sm:h-64 lg:h-full overflow-hidden">
                    <img src="{{ asset('images/lado.png') }}" alt="Kripik Sanjai Balado Restu Bunda"
                        class="w-full h-full object-cover object-center">
                    <div
                        class="hidden lg:block absolute inset-0 bg-gradient-to-r from-white via-white/10 to-transparent pointer-events-none">
                    </div>
                    <div
                        class="lg:hidden absolute inset-0 bg-gradient-to-b from-white via-white/35 to-transparent pointer-events-none">
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Grid: Sidebar Filter + Product Cards -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

            <!-- Sidebar Filter -->
            <aside class="lg:col-span-1 space-y-5">
                <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-2xs space-y-5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-extrabold text-gray-900">Filter Produk</h2>
                        <button @click="resetFilters()" type="button"
                            class="text-xs font-semibold text-amber-700 hover:underline">Reset</button>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">Urutkan</label>
                        <select x-model="sortBy"
                            class="w-full text-xs rounded-xl border-gray-200 bg-gray-50 focus:border-[#F1BC36] focus:ring-[#F1BC36]">
                            <option value="latest">Terbaru</option>
                            <option value="price_asc">Harga Terendah</option>
                            <option value="price_desc">Harga Tertinggi</option>
                            <option value="name_asc">Nama A - Z</option>
                            <option value="stock_desc">Stok Terbanyak</option>
                        </select>
                    </div>

                    <div>
                        <div class="flex justify-between text-xs font-bold text-gray-700 mb-2">
                            <span>Harga Maksimal</span>
                            <span x-text="formatRupiah(maxPrice)"></span>
                        </div>
                        <input type="range" :min="minPriceAvailable" :max="maxPriceAvailable" step="1000"
                            x-model="maxPrice" class="w-full accent-[#F1BC36]">
                    </div>

                    <label class="flex items-center gap-2 text-xs font-semibold text-gray-700 cursor-pointer">
                        <input type="checkbox" x-model="onlyInStock"
                            class="rounded border-gray-300 text-[#F1BC36] focus:ring-[#F1BC36]">
                        Hanya produk tersedia
                    </label>
                </div>

                <!-- Kartu Promo Sidebar -->
                <div class="bg-amber-50 border border-amber-200/90 rounded-2xl p-5 shadow-2xs space-y-3">
                    <span
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#F1BC36] text-gray-950 text-[10px] font-extrabold uppercase tracking-wide">
                        Promo Paket Hemat
                    </span>
                    <h3 class="text-sm font-extrabold text-gray-900">Beli 4 Bungkus Lebih Hemat</h3>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Nikmati potongan spesial &amp; kemasan aman untuk pembelian paket oleh-oleh keluarga.
                    </p>
                    <a href="#promo"
                        class="inline-flex items-center justify-center w-full py-2.5 px-4 rounded-xl bg-gray-900 hover:bg-gray-800 text-white text-xs font-bold transition">
                        Lihat Detail Promo →
                    </a>
                </div>
            </aside>

            <!-- Product Grid (100% Dinamis dari Database) -->
            <section class="lg:col-span-3 space-y-4">
                <!-- Bar Jumlah Produk -->
                <div
                    class="bg-white rounded-2xl border border-gray-200 px-4 py-3 flex flex-wrap items-center justify-between gap-2 shadow-2xs text-xs">
                    <div class="flex items-center gap-2 text-gray-600">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#F1BC36]"></span>
                        <span>
                            Menampilkan <strong class="text-gray-900" x-text="filteredProducts.length"></strong>
                            dari <strong class="text-gray-900" x-text="products.length"></strong> varian snack
                        </span>
                    </div>
                    <span class="text-[11px] text-gray-400 font-medium">Harga &amp; stok sinkron langsung dari
                        gudang</span>
                </div>
                <div x-show="filteredProducts.length === 0"
                    class="bg-white rounded-3xl border border-gray-200 p-12 text-center shadow-2xs">
                    <div
                        class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-amber-50 border border-amber-200 flex items-center justify-center text-2xl">
                        📦
                    </div>
                    <h3 class="text-lg font-extrabold text-gray-900 mb-2">Belum Ada Produk Tersedia</h3>
                    <p class="text-sm text-gray-500 max-w-md mx-auto">
                        Produk akan tampil otomatis di sini setelah diinput oleh Owner melalui Dashboard.
                    </p>
                </div>

                <div x-show="filteredProducts.length > 0"
                    class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    <template x-for="item in filteredProducts" :key="item.id_produk">
                        <div
                            class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-2xs hover:shadow-md transition flex flex-col justify-between">
                            <div>
                                <div class="h-44 bg-gray-100 overflow-hidden relative">
                                    <img :src="item.gambar ? `/storage/${item.gambar}` : '{{ asset('images/lado.png') }}'"
                                        :alt="item.nama_produk" class="w-full h-full object-cover">
                                    <span x-show="item.stok_gudang <= 0"
                                        class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-red-600 text-white text-[10px] font-bold uppercase">
                                        Habis
                                    </span>
                                </div>
                                <div class="p-4">
                                    <h3 class="text-sm font-extrabold text-gray-900 mb-1" x-text="item.nama_produk">
                                    </h3>
                                    <p class="text-xs text-gray-500 line-clamp-2 mb-3"
                                        x-text="item.deskripsi || 'Keripik renyah khas Restu Bunda Snack.'"></p>
                                    <p class="text-[11px] font-semibold text-gray-500">
                                        Stok: <span class="text-gray-800" x-text="item.stok_gudang"></span> bungkus
                                    </p>
                                </div>
                            </div>

                            <div class="px-4 pb-4 pt-2 border-t border-gray-100 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-base font-black text-gray-950"
                                        x-text="formatRupiah(item.harga_retail)"></span>
                                    <div class="inline-flex items-center bg-gray-100 rounded-lg p-0.5">
                                        <button type="button" @click="decrementItem(item.id_produk)"
                                            class="w-6 h-6 rounded-md bg-white text-gray-800 font-bold text-xs">−</button>
                                        <span class="w-7 text-center text-xs font-bold"
                                            x-text="getItemQty(item.id_produk)"></span>
                                        <button type="button" @click="incrementItem(item.id_produk)"
                                            class="w-6 h-6 rounded-md bg-[#F1BC36] text-gray-950 font-bold text-xs">+</button>
                                    </div>
                                </div>

                                <button type="button" @click="addToCart(item)" :disabled="item.stok_gudang <= 0"
                                    :class="item.stok_gudang <= 0 ? 'bg-gray-200 text-gray-500 cursor-not-allowed' :
                                        'bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950'"
                                    class="w-full py-2.5 rounded-xl font-bold text-xs transition shadow-2xs">
                                    + Tambah ke Keranjang
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </section>
        </div>

        <!-- Section Promo Hemat -->
        <section id="promo"
            class="mt-14 bg-white rounded-3xl border border-amber-200/90 p-6 sm:p-8 shadow-sm relative overflow-hidden">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="space-y-2 max-w-2xl">
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-extrabold">
                        🎁 Promo Hemat Restu Bunda
                    </span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900">
                        Paket Oleh-Oleh &amp; Pembelian Grosir Mitra
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Pesan langsung dari katalog untuk pengiriman cepat area Pekanbaru, atau daftar sebagai Mitra
                        Toko untuk mendapatkan harga khusus konsinyasi.
                    </p>
                </div>
                <a href="#katalog"
                    class="shrink-0 inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-extrabold text-xs sm:text-sm shadow-sm transition">
                    Pilih Varian Sekarang ↑
                </a>
            </div>
        </section>

        <!-- Peta Lokasi Mitra -->
        <section id="mitra-peta" class="mt-14 bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-sm">
            <div class="mb-5">
                <h2 class="text-xl font-extrabold text-gray-900">Lokasi Toko Utama &amp; Mitra Resmi</h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">
                    Temukan titik penjualan resmi Restu Bunda Snack di wilayah Pekanbaru dan sekitarnya.
                </p>
            </div>
            <div id="mitra-map"></div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-[#ffff] text-gray-600 mt-16 border-t border-gray-300/80">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-xs">
            <!-- Brand & Deskripsi -->
            <div class="space-y-3">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <img src="{{ asset('images/logo1.png') }}" alt="Restu Bunda Snack"
                        class="h-9 w-auto object-contain">
                </a>
                <p class="text-gray-600 leading-relaxed">
                    Sentra oleh-oleh Kripik Sanjai Khas Minang di Pekanbaru. Renyah, higienis, tanpa pengawet, dan
                    diracik dari cabai merah asli.
                </p>
            </div>

            <!-- Navigasi -->
            <div>
                <h3 class="text-gray-900 font-bold uppercase tracking-wider mb-3 text-[11px]">Navigasi</h3>
                <ul class="space-y-2 font-medium">
                    <li><a href="{{ route('home') }}" class="hover:text-amber-700 transition">Beranda</a></li>
                    <li><a href="{{ route('katalog') }}" class="hover:text-amber-700 transition">Katalog Snack</a>
                    </li>
                    <li><a href="#promo" class="hover:text-amber-700 transition">Promo Hemat</a></li>
                    <li><a href="#mitra-peta" class="hover:text-amber-700 transition">Lokasi Mitra Toko</a></li>
                    <li><a href="{{ route('home') }}#tentang" class="hover:text-amber-700 transition">Tentang
                            Kami</a></li>
                </ul>
            </div>

            <!-- Akun & Layanan -->
            <div>
                <h3 class="text-gray-900 font-bold uppercase tracking-wider mb-3 text-[11px]">Akun &amp; Layanan</h3>
                <ul class="space-y-2 font-medium">
                    @auth
                        <li><a href="{{ route('profile.edit') }}" class="hover:text-amber-700 transition">Edit Profil</a>
                        </li>
                        <li><button type="button" @click="isCartOpen = true"
                                class="hover:text-amber-700 transition">Keranjang Belanja</button></li>
                    @else
                        <li><a href="{{ route('login') }}" class="hover:text-amber-700 transition">Masuk Akun</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-amber-700 transition">Daftar Pelanggan
                                Baru</a></li>
                    @endauth
                    <li><a href="#mitra-peta" class="hover:text-amber-700 transition">Pendaftaran Mitra Konsinyasi</a>
                    </li>
                    <li><a href="{{ route('home') }}#kontak" class="hover:text-amber-700 transition">Bantuan &amp;
                            FAQ</a></li>
                </ul>
            </div>

            <!-- Kontak & Jam Operasional -->
            <div>
                <h3 class="text-gray-900 font-bold uppercase tracking-wider mb-3 text-[11px]">Kontak &amp; Toko</h3>
                <ul class="space-y-2 text-gray-600 font-medium">
                    <li>Jl. Tuanku Tambusai No. 88, Pekanbaru</li>
                    <li>Buka Setiap Hari: 08.00 – 21.00 WIB</li>
                    <li><a href="https://wa.me/6281234567890" target="_blank" rel="noopener"
                            class="hover:text-amber-700 transition">WhatsApp: +62 812-3456-7890</a></li>
                    <li><a href="mailto:owner.restubunda@gmail.com"
                            class="hover:text-amber-700 transition">owner.restubunda@gmail.com</a></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-300/80">
            <div
                class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-gray-500">
                <span>&copy; {{ date('Y') }} Restu Bunda Snack. Seluruh hak cipta dilindungi.</span>
                <div class="flex items-center gap-4 font-semibold text-gray-600">
                    <a href="{{ route('home') }}" class="hover:text-gray-900 transition">Beranda</a>
                    <a href="{{ route('katalog') }}" class="hover:text-gray-900 transition">Katalog</a>
                    <a href="#promo" class="hover:text-gray-900 transition">Promo</a>
                    <a href="#mitra-peta" class="hover:text-gray-900 transition">Peta Mitra</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Slide-Over Shopping Cart Drawer -->
    <div x-cloak x-show="isCartOpen" class="fixed inset-0 z-50 overflow-hidden">
        <div x-show="isCartOpen" x-transition.opacity @click="isCartOpen = false"
            class="fixed inset-0 bg-gray-900/50 backdrop-blur-xs"></div>

        <div class="fixed inset-y-0 right-0 max-w-md w-full flex pl-10">
            <div x-show="isCartOpen" x-transition:enter="transform transition ease-in-out duration-300"
                x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition ease-in-out duration-200"
                x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                class="w-full bg-white shadow-2xl flex flex-col">
                <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
                    <h2 class="text-base font-extrabold text-gray-900">Keranjang Belanja</h2>
                    <button @click="isCartOpen = false" type="button"
                        class="text-gray-400 hover:text-gray-600 p-1">✕</button>
                </div>

                <div class="flex-1 overflow-y-auto p-6 space-y-3">
                    <template x-if="cart.length === 0">
                        <p class="text-sm text-gray-500 text-center py-12">Keranjang Anda masih kosong.</p>
                    </template>

                    <template x-for="item in cart" :key="item.id_produk">
                        <div class="p-3.5 rounded-2xl border border-gray-200 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <h4 class="text-sm font-bold text-gray-900 truncate" x-text="item.nama_produk"></h4>
                                <p class="text-xs text-gray-500" x-text="formatRupiah(item.harga_retail)"></p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" @click="updateCartQty(item.id_produk, -1)"
                                    class="w-7 h-7 rounded-lg bg-gray-100 font-bold text-xs">−</button>
                                <span class="text-xs font-bold w-5 text-center" x-text="item.qty"></span>
                                <button type="button" @click="updateCartQty(item.id_produk, 1)"
                                    class="w-7 h-7 rounded-lg bg-[#F1BC36] font-bold text-xs">+</button>
                                <button type="button" @click="removeFromCart(item.id_produk)"
                                    class="text-red-500 text-xs font-bold ml-1">Hapus</button>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="p-6 border-t border-gray-200 bg-gray-50 space-y-3">
                    <div class="flex justify-between text-xs text-gray-600">
                        <span>Total Item</span>
                        <span class="font-bold text-gray-900" x-text="cartTotalQty + ' bungkus'"></span>
                    </div>
                    <div class="flex justify-between text-sm font-extrabold text-gray-900">
                        <span>Subtotal</span>
                        <span x-text="formatRupiah(cartTotalPrice)"></span>
                    </div>
                    <button type="button" @click="proceedToCheckout()" :disabled="cart.length === 0"
                        :class="cart.length === 0 ? 'opacity-50 cursor-not-allowed bg-gray-300 text-gray-600' :
                            'bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950'"
                        class="w-full py-3 rounded-xl font-extrabold text-sm shadow-sm transition">
                        Lanjut ke Pembayaran &amp; Checkout →
                    </button>
                </div>
            </div>
        </div>
    </div>

    <x-cart-checkout-modal />

    <!-- Pop-Up Wajib Login/Register Sebelum Tambah Barang & Checkout -->
    <div x-cloak x-show="isAuthPromptOpen" x-transition.opacity @keydown.escape.window="isAuthPromptOpen = false"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-sm">
        <div @click.away="isAuthPromptOpen = false" x-show="isAuthPromptOpen" x-transition
            class="relative w-full max-w-md bg-white rounded-3xl border border-gray-200 shadow-2xl p-6 sm:p-8 text-center">
            <button @click="isAuthPromptOpen = false" type="button"
                class="absolute top-4 right-4 p-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div
                class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-[#F1BC36]/20 text-amber-800 flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>

            <h3 class="text-lg font-extrabold text-gray-900 mb-2">Masuk untuk Mulai Belanja</h3>
            <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-6">
                Silakan masuk atau daftar akun terlebih dahulu untuk menambahkan keripik ke keranjang dan melanjutkan
                checkout.
            </p>

            <div class="flex flex-col sm:flex-row gap-2.5">
                <a href="{{ route('login') }}"
                    class="flex-1 py-3 px-4 rounded-xl bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-bold text-sm shadow-sm transition">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                    class="flex-1 py-3 px-4 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold text-sm transition">
                    Daftar Akun
                </a>
            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        function catalogApp() {
            return {
                products: @js($produk),
                tokoMitra: @js($tokoMitra),
                searchQuery: '',
                maxPrice: 50000,
                minPriceAvailable: 0,
                maxPriceAvailable: 50000,
                onlyInStock: false,
                sortBy: 'latest',
                itemQtyMap: {},
                cart: [],
                isCartOpen: false,
                isCheckoutOpen: false,
                isAuthPromptOpen: false,
                isAuthenticated: @js(Auth::check()),
                toast: {
                    show: false,
                    title: '',
                    message: ''
                },

                initData() {
                    const urlQuery = new URLSearchParams(window.location.search).get('q');
                    if (urlQuery) {
                        this.searchQuery = urlQuery;
                    }

                    if (this.products && this.products.length > 0) {
                        const prices = this.products.map(p => parseFloat(p.harga_retail) || 0);
                        this.minPriceAvailable = Math.min(...prices);
                        this.maxPriceAvailable = Math.max(...prices);
                        this.maxPrice = this.maxPriceAvailable;

                        this.products.forEach(p => {
                            this.itemQtyMap[p.id_produk] = 1;
                        });
                    }

                    @if (session('checkout_success'))
                        localStorage.removeItem('rb_cart');
                        this.cart = [];
                    @else
                        const savedCart = localStorage.getItem('rb_cart');
                        if (savedCart) {
                            try {
                                this.cart = JSON.parse(savedCart);
                            } catch (e) {
                                this.cart = [];
                            }
                        }
                    @endif

                    this.$nextTick(() => {
                        this.initMap();
                    });
                },

                initMap() {
                    const mapElement = document.getElementById('mitra-map');
                    if (!mapElement || typeof L === 'undefined') return;

                    const map = L.map('mitra-map').setView([0.507068, 101.447779], 12);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 18,
                        attribution: '© OpenStreetMap'
                    }).addTo(map);

                    const mainStoreIcon = L.divIcon({
                        className: 'custom-icon',
                        html: `<div style="background-color:#F1BC36; border:3px solid #000; border-radius:50%; width:32px; height:32px; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:12px;">RB</div>`,
                        iconSize: [32, 32],
                        iconAnchor: [16, 16]
                    });

                    L.marker([0.507068, 101.447779], {
                            icon: mainStoreIcon
                        })
                        .addTo(map)
                        .bindPopup(
                            '<strong>Restu Bunda Snack (Toko Utama)</strong><br>Jl. Tuanku Tambusai No. 88, Pekanbaru')
                        .openPopup();

                    this.tokoMitra.forEach(toko => {
                        if (toko.latitude && toko.longitude) {
                            const partnerIcon = L.divIcon({
                                className: 'custom-icon',
                                html: `<div style="background-color:#3b82f6; border:2px solid #fff; border-radius:50%; width:26px; height:26px; display:flex; align-items:center; justify-content:center; font-size:10px; color:#fff;">🏬</div>`,
                                iconSize: [26, 26],
                                iconAnchor: [13, 13]
                            });

                            L.marker([toko.latitude, toko.longitude], {
                                    icon: partnerIcon
                                })
                                .addTo(map)
                                .bindPopup(`<strong>${toko.nama_toko}</strong><br>${toko.alamat}`);
                        }
                    });
                },

                get filteredProducts() {
                    if (!this.products || this.products.length === 0) return [];

                    return this.products.filter(p => {
                        if (this.searchQuery.trim() !== '') {
                            const q = this.searchQuery.toLowerCase();
                            if (!(p.nama_produk || '').toLowerCase().includes(q)) return false;
                        }
                        if (parseFloat(p.harga_retail) > this.maxPrice) return false;
                        if (this.onlyInStock && p.stok_gudang <= 0) return false;
                        return true;
                    }).sort((a, b) => {
                        if (this.sortBy === 'price_asc') return parseFloat(a.harga_retail) - parseFloat(b
                            .harga_retail);
                        if (this.sortBy === 'price_desc') return parseFloat(b.harga_retail) - parseFloat(a
                            .harga_retail);
                        if (this.sortBy === 'name_asc') return (a.nama_produk || '').localeCompare(b
                            .nama_produk || '');
                        if (this.sortBy === 'stock_desc') return (b.stok_gudang || 0) - (a.stok_gudang || 0);
                        return (b.id_produk || 0) - (a.id_produk || 0);
                    });
                },

                getItemQty(id) {
                    return this.itemQtyMap[id] || 1;
                },

                incrementItem(id) {
                    this.itemQtyMap[id] = (this.itemQtyMap[id] || 1) + 1;
                },

                decrementItem(id) {
                    if ((this.itemQtyMap[id] || 1) > 1) {
                        this.itemQtyMap[id]--;
                    }
                },

                addToCart(product) {
                    if (!this.isAuthenticated) {
                        this.isAuthPromptOpen = true;
                        return;
                    }

                    const qty = this.getItemQty(product.id_produk);
                    const existingIndex = this.cart.findIndex(i => i.id_produk === product.id_produk);

                    if (existingIndex > -1) {
                        this.cart[existingIndex].qty += qty;
                    } else {
                        this.cart.push({
                            id_produk: product.id_produk,
                            nama_produk: product.nama_produk,
                            harga_retail: parseFloat(product.harga_retail),
                            gambar: product.gambar ? `/storage/${product.gambar}` : null,
                            qty: qty
                        });
                    }

                    this.saveCart();
                    this.toastMessage('Ditambahkan ke Keranjang', `${qty}x ${product.nama_produk} berhasil dimasukkan.`);
                },

                updateCartQty(id, delta) {
                    const idx = this.cart.findIndex(i => i.id_produk === id);
                    if (idx > -1) {
                        this.cart[idx].qty += delta;
                        if (this.cart[idx].qty <= 0) {
                            this.cart.splice(idx, 1);
                        }
                        this.saveCart();
                    }
                },

                removeFromCart(id) {
                    this.cart = this.cart.filter(i => i.id_produk !== id);
                    this.saveCart();
                },

                saveCart() {
                    localStorage.setItem('rb_cart', JSON.stringify(this.cart));
                },

                get cartTotalQty() {
                    return this.cart.reduce((sum, item) => sum + item.qty, 0);
                },

                get cartTotalPrice() {
                    return this.cart.reduce((sum, item) => sum + (item.harga_retail * item.qty), 0);
                },

                formatRupiah(amount) {
                    return new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        minimumFractionDigits: 0
                    }).format(amount || 0);
                },

                resetFilters() {
                    this.searchQuery = '';
                    this.maxPrice = this.maxPriceAvailable;
                    this.onlyInStock = false;
                    this.sortBy = 'latest';
                },

                toastMessage(title, message) {
                    this.toast.title = title;
                    this.toast.message = message;
                    this.toast.show = true;
                    setTimeout(() => {
                        this.toast.show = false;
                    }, 3500);
                },

                proceedToCheckout() {
                    if (!this.isAuthenticated) {
                        this.isCartOpen = false;
                        this.isAuthPromptOpen = true;
                        return;
                    }
                    if (this.cart.length === 0) return;
                    this.isCartOpen = false;
                    this.isCheckoutOpen = true;
                }
            };
        }
    </script>
</body>

</html>
