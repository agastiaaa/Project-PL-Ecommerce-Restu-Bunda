<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Owner Dashboard & Monitoring | Restu Bunda Snack</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-[#F1F1F1] text-gray-800 antialiased selection:bg-[#F1BC36] selection:text-black min-h-screen"
    x-data="ownerDashboardApp()">

    <div class="flex flex-col lg:flex-row min-h-screen lg:h-screen lg:overflow-hidden">

        <!-- SIDEBAR OWNER -->
        <aside
            class="w-full lg:w-72 bg-white text-gray-950 flex flex-col justify-between shrink-0 shadow-lg lg:h-screen z-30">
            <div>
                <!-- Brand Logo & Header -->
                <div class="p-4 border-b border-black/10 flex items-center justify-between">
                    <a href="{{ url('/') }}" class="flex items-center group shrink-0">
                        <img src="{{ asset('images/logo1.png') }}" alt="Logo Restu Bunda Snack"
                            class="h-8 sm:h-9 w-auto object-contain group-hover:scale-105 transition-transform duration-200">
                    </a>

                    <!-- Mobile Toggle Menu Button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button"
                        class="lg:hidden p-2 rounded-xl bg-black/10">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </button>
                </div>

                <!-- Navigation Links -->
                <nav class="p-3 space-y-1" :class="mobileMenuOpen ? 'block' : 'hidden lg:block'">
                    <p class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-black/50 mb-1">
                        Menu Utama
                    </p>

                    <a href="{{ route('dashboard') }}"
                        class="w-full flex items-center gap-3 px-3.5 py-2 rounded-2xl text-xs bg-gray-950 text-white font-bold shadow-md transition">
                        <span class="text-base">📊</span>
                        <span>Ringkasan &amp; Monitoring</span>
                    </a>

                    <a href="{{ route('owner.master-produk') }}"
                        class="w-full flex items-center justify-between px-3.5 py-2 rounded-2xl text-xs text-gray-950 hover:bg-black/10 font-semibold transition">
                        <div class="flex items-center gap-3">
                            <span class="text-base">📦</span>
                            <span>Master Produk &amp; Stok</span>
                        </div>
                        <span class="text-[10px] px-2 py-0.5 rounded-full font-extrabold bg-black/15 text-black">
                            {{ count($daftarProduk ?? []) }}
                        </span>
                    </a>

                    <a href="{{ route('owner.retail-b2c') }}"
                        class="w-full flex items-center justify-between px-3.5 py-2 rounded-2xl text-xs text-gray-950 hover:bg-black/10 font-semibold transition">
                        <div class="flex items-center gap-3">
                            <span class="text-base">🛒</span>
                            <span>Pesanan Retail B2C</span>
                        </div>
                        @if (($pesananPerluDiprosesCount ?? 0) > 0)
                            <span
                                class="text-[10px] px-2 py-0.5 rounded-full font-black bg-red-600 text-white animate-pulse">
                                {{ $pesananPerluDiprosesCount }} Baru
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('owner.titip-jual-b2b') }}"
                        class="w-full flex items-center gap-3 px-3.5 py-2 rounded-2xl text-xs text-gray-950 hover:bg-black/10 font-semibold transition">
                        <span class="text-base">🤝</span>
                        <span>Titip Jual Mitra (B2B)</span>
                    </a>

                    <a href="{{ route('owner.kelola-mitra') }}"
                        class="w-full flex items-center justify-between px-3.5 py-2 rounded-2xl text-xs text-gray-950 hover:bg-black/10 font-semibold transition">
                        <div class="flex items-center gap-3">
                            <span class="text-base">🗺️</span>
                            <span>Kelola Mitra &amp; Peta</span>
                        </div>
                    </a>

                    <a href="{{ route('owner.laporan-keuangan') }}"
                        class="w-full flex items-center justify-between px-3.5 py-2 rounded-2xl text-xs text-gray-950 hover:bg-black/10 font-semibold transition">
                        <div class="flex items-center gap-3">
                            <span class="text-base">📑</span>
                            <span>Laporan Keuangan</span>
                        </div>
                    </a>

                    <!-- Link Luar: Halaman Publik -->
                    <div class="pt-2.5 mt-2.5 border-t border-black/10">
                        <p class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-black/50 mb-1">
                            Pintasan Toko
                        </p>
                        <a href="{{ route('katalog') }}" target="_blank"
                            class="flex items-center gap-3 px-3.5 py-2 rounded-2xl text-xs font-semibold text-gray-950 hover:bg-black/10 transition">
                            <span class="text-base">🌐</span>
                            <span>Lihat Etalase Publik →</span>
                        </a>
                    </div>
                </nav>
            </div>

            <!-- Profile & Logout (Bottom) -->
            <div class="p-3 border-t border-black/10" :class="mobileMenuOpen ? 'block' : 'hidden lg:block'">
                <div class="flex items-center justify-between gap-2 p-2.5 rounded-2xl bg-black/10">
                    <div class="flex items-center gap-2.5 overflow-hidden">
                        <div
                            class="w-8 h-8 rounded-xl bg-gray-950 text-[#F1BC36] flex items-center justify-center font-bold text-xs shrink-0">
                            {{ Auth::check() ? strtoupper(substr(Auth::user()->nama_lengkap ?? Auth::user()->name, 0, 1)) : 'O' }}
                        </div>
                        <div class="overflow-hidden">
                            <p class="text-xs font-extrabold text-gray-950 truncate leading-tight">
                                {{ Auth::check() ? Auth::user()->nama_lengkap ?? Auth::user()->name : 'Owner' }}
                            </p>
                            <p class="text-[10px] font-semibold text-gray-800 truncate">
                                {{ Auth::check() ? Auth::user()->email : '-' }}
                            </p>
                        </div>
                    </div>

                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                            @csrf
                            <button type="submit" title="Keluar"
                                class="p-2 rounded-xl text-gray-950 hover:bg-red-600 hover:text-white transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </aside>

        <!-- MAIN DASHBOARD CONTENT (Canvas: #F1F1F1) -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 lg:overflow-y-auto">

            <!-- Top Header & Status Bar -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <div class="flex items-center gap-2 text-xs text-gray-500 font-medium mb-1">
                        <span>Portal Pengelola</span>
                        <span>›</span>
                        <span class="text-amber-800 font-semibold">Restu Bunda Snack</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                        Ringkasan Operasional & Monitoring
                    </h1>
                </div>

                <!-- Right Quick Stats & Action -->
                <div class="flex items-center gap-3">
                    <div
                        class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white border border-gray-200 text-xs font-semibold shadow-2xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Outlet Buka (08.00 - 21.00 WIB)</span>
                    </div>

                    {{-- <!-- Button Quick Add Product -->
                    <button @click="openModalAddProduct = true"
                        class="px-4 py-2.5 rounded-xl bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-bold text-xs shadow-xs hover:shadow-md transition flex items-center gap-2">
                        <span class="text-sm">+</span>
                        <span>Input Produk Baru</span>
                    </button> --}}
                </div>
            </div>

            <!-- Flash Notifications -->
            @if (session('success'))
                <div
                    class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-center gap-3 shadow-xs">
                    <span
                        class="w-7 h-7 rounded-full bg-emerald-500 text-white font-bold flex items-center justify-center text-xs">✓</span>
                    <span class="text-xs font-bold">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div
                    class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-900 flex items-center gap-3 shadow-xs">
                    <span
                        class="w-7 h-7 rounded-full bg-red-500 text-white font-bold flex items-center justify-center text-xs">✕</span>
                    <span class="text-xs font-bold">{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-900 text-xs">
                    <p class="font-bold mb-1">Terjadi kesalahan pada input data:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-gray-700">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 1. STAT CARDS / RINGKASAN METRIK (Sesuai Referensi Gambar) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

                <!-- Card 1: Penjualan Retail B2C -->
                <div class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Penjualan Retail
                                (B2C)</span>
                            <span class="p-2 rounded-xl bg-amber-50 text-amber-700 text-base">💰</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Total Transaksi Selesai</span>
                        <strong class="text-gray-900">{{ $totalPesananCount }}</strong>
                    </div>
                </div>

                <!-- Card 2: Mitra Reseller B2B -->
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Warung Mitra
                                Aktif (B2B)</span>
                            <span class="p-2 rounded-xl bg-blue-50 text-blue-700 text-base">🏬</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            {{ $totalMitraCount }} Warung
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Jaringan Distribusi</span>
                        <strong class="text-blue-700">Kota Pekanbaru</strong>
                    </div>
                </div>

                <!-- Card 3: Total Setoran Titip Jual -->
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Setoran
                                Konsinyasi Selesai</span>
                            <span class="p-2 rounded-xl bg-purple-50 text-purple-700 text-base">🧾</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            Rp {{ number_format($totalSetoranKonsinyasi, 0, ',', '.') }}
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Sistem Titip Jual</span>
                        <strong class="text-gray-900">Bagi Hasil Otomatis</strong>
                    </div>
                </div>

                <!-- Card 4: Peringatan Stok Menipis (Critical Alert) -->
                <div class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between"
                    :class="{{ count($stokKritisList) > 0 ? '\'border-red-300 bg-red-50/20\'' : '\'\'' }}">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-red-700 uppercase tracking-wider">⚠️ Peringatan
                                Stok</span>
                            @if (count($stokKritisList) > 0)
                                <span
                                    class="px-2 py-0.5 rounded-full text-[10px] font-black bg-red-600 text-white animate-pulse">
                                    KRITIS
                                </span>
                            @endif
                        </div>
                        @if (count($stokKritisList) > 0)
                            <h2 class="text-xl font-black text-red-600 tracking-tight">
                                {{ count($stokKritisList) }} Varian Menipis
                            </h2>
                            <p class="text-[11px] text-gray-600 mt-1">
                                Stok $\le$ 20 bungkus di gudang. Segera input penambahan stok.
                            </p>
                        @else
                            <h2 class="text-xl font-black text-emerald-600 tracking-tight">
                                Stok Gudang Aman
                            </h2>
                            <p class="text-[11px] text-gray-600 mt-1">
                                Seluruh varian keripik memiliki stok mencukupi.
                            </p>
                        @endif
                    </div>
                    <div class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                        <button @click="currentTab = 'produk'" class="text-amber-800 font-bold hover:underline">
                            Lihat Gudang Stok →
                        </button>
                    </div>
                </div>

            </div>

            <!-- 2. SECTION: MASTER PRODUK & INVENTORI GUDANG (Fitur Penting!) -->
            <div class="bg-white rounded-3xl p-6 border border-gray-200/90 shadow-sm mb-8"
                x-show="currentTab === 'overview' || currentTab === 'produk'">
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-gray-100 mb-6">
                    <div>
                        <h2 class="text-lg font-extrabold text-gray-900">
                            Master Produk & Inventori Gudang
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Kelola varian keripik, stok fisik gudang, harga retail konsumen, dan skema harga titip jual
                            mitra.
                        </p>
                    </div>
                </div>

                @if (count($daftarProduk) === 0)
                    <div class="py-12 text-center text-xs text-gray-500">
                        <div class="text-4xl mb-2">📦</div>
                        <p class="font-bold text-gray-800 text-sm">Belum Ada Produk di Database</p>
                        <p class="mt-1 max-w-sm mx-auto">Buka menu <a href="{{ route('owner.master-produk') }}"
                                class="font-bold text-amber-800 hover:underline">Master Produk &amp; Stok</a> untuk
                            memasukkan varian keripik pertama Anda.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr
                                    class="text-[11px] font-extrabold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                    <th class="py-3 px-3">No</th>
                                    <th class="py-3 px-3">Nama Keripik</th>
                                    <th class="py-3 px-3">Harga Retail (B2C)</th>
                                    <th class="py-3 px-3">Harga Setor (B2B)</th>
                                    <th class="py-3 px-3">Komisi Mitra</th>
                                    <th class="py-3 px-3">Stok Gudang</th>
                                    <th class="py-3 px-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 font-medium text-gray-700">
                                @foreach ($daftarProduk as $idx => $p)
                                    <tr class="hover:bg-gray-50/70 transition">
                                        <td class="py-3.5 px-3 font-bold text-gray-400">{{ $idx + 1 }}</td>
                                        <td class="py-3.5 px-3">
                                            <span
                                                class="font-extrabold text-gray-900 text-sm block">{{ $p->nama_produk }}</span>
                                            <span class="text-[10px] text-gray-400">ID Produk:
                                                #RB-{{ str_pad($p->id_produk, 3, '0', STR_PAD_LEFT) }}</span>
                                        </td>
                                        <td class="py-3.5 px-3 font-extrabold text-gray-950">
                                            Rp {{ number_format($p->harga_retail, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3.5 px-3 font-bold text-blue-700">
                                            Rp {{ number_format($p->harga_setor, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3.5 px-3 font-bold text-emerald-700">
                                            Rp {{ number_format($p->komisi_mitra, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3.5 px-3">
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-black 
                                                {{ $p->stok_gudang > 20 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200 animate-pulse' }}">
                                                {{ $p->stok_gudang }} bungkus
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-3 text-right space-x-1">
                                            <!-- Edit Button -->
                                            <button @click="editProduct({{ json_encode($p) }})"
                                                class="px-2.5 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold text-[11px] transition">
                                                Edit Stok
                                            </button>
                                            <!-- Delete Form -->
                                            <form action="{{ route('owner.produk.destroy', $p->id_produk) }}"
                                                method="POST" class="inline"
                                                onsubmit="return confirm('Yakin ingin menghapus varian {{ $p->nama_produk }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-bold text-[11px] transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- 3. SECTION: DAFTAR TRANSAKSI PESANAN B2C & ROLLBACK STOK (Sesuai Referensi Gambar) -->
            <div class="bg-white rounded-3xl p-6 border border-gray-200/90 shadow-sm mb-8"
                x-show="currentTab === 'overview' || currentTab === 'pesanan'">
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-gray-100 mb-6">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-lg font-extrabold text-gray-900">
                                Daftar Transaksi Pesanan Terkini
                            </h2>
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-[#F1BC36]/30 text-amber-900">
                                {{ count($daftarPesanan) }} Pesanan
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Pantau pesanan retail masuk, verifikasi status pembayaran, serta eksekusi pembatalan dengan
                            rollback stok otomatis.
                        </p>
                    </div>
                </div>

                @if (count($daftarPesanan) === 0)
                    <div class="py-12 text-center text-xs text-gray-500">
                        <div class="text-4xl mb-2">🧾</div>
                        <p class="font-bold text-gray-800 text-sm">Belum Ada Transaksi Pesanan</p>
                        <p class="mt-1">Pesanan yang dibuat oleh pelanggan melalui etalase web akan langsung masuk
                            dan terpantau di tabel ini.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr
                                    class="text-[11px] font-extrabold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                    <th class="py-3 px-3">No. Order & Waktu</th>
                                    <th class="py-3 px-3">Nama Pemesan</th>
                                    <th class="py-3 px-3">Item Keripik</th>
                                    <th class="py-3 px-3">Total Tagihan</th>
                                    <th class="py-3 px-3">Metode Kirim</th>
                                    <th class="py-3 px-3">Status</th>
                                    <th class="py-3 px-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 font-medium text-gray-700">
                                @foreach ($daftarPesanan as $order)
                                    <tr class="hover:bg-gray-50/70 transition">
                                        <td class="py-3.5 px-3">
                                            <span
                                                class="font-black text-gray-900 block text-xs">#{{ $order->kode_pesanan }}</span>
                                            <span
                                                class="text-[10px] text-gray-400">{{ $order->created_at->format('d M Y, H:i') }}
                                                WIB</span>
                                        </td>
                                        <td class="py-3.5 px-3">
                                            <span
                                                class="font-extrabold text-gray-900 block">{{ $order->pengguna?->nama_lengkap ?? 'Pembeli Umum' }}</span>
                                            <span
                                                class="text-[10px] text-gray-400">{{ $order->pengguna?->no_hp ?? '-' }}</span>
                                        </td>
                                        <td class="py-3.5 px-3">
                                            @foreach ($order->detailPesanan as $item)
                                                <div class="text-[11px] text-gray-800">
                                                    • {{ $item->produk?->nama_produk ?? 'Produk' }}
                                                    (<strong>{{ $item->jumlah_beli }}x</strong>)
                                                </div>
                                            @endforeach
                                        </td>
                                        <td class="py-3.5 px-3 font-extrabold text-gray-950">
                                            Rp {{ number_format($order->total_bayar, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3.5 px-3">
                                            <span
                                                class="px-2 py-1 rounded-lg text-[10px] font-extrabold uppercase
                                                {{ $order->jenis_pengiriman === 'ambil_sendiri' ? 'bg-gray-100 text-gray-700' : ($order->jenis_pengiriman === 'kurir_toko' ? 'bg-amber-100 text-amber-900' : 'bg-green-100 text-green-900') }}">
                                                {{ str_replace('_', ' ', $order->jenis_pengiriman) }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-3">
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                                {{ $order->status_bayar === 'selesai' ? 'bg-emerald-100 text-emerald-800' : ($order->status_bayar === 'diproses' ? 'bg-blue-100 text-blue-800' : ($order->status_bayar === 'dibatalkan' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800')) }}">
                                                {{ str_replace('_', ' ', $order->status_bayar) }}
                                            </span>
                                            @if ($order->alasan_batal)
                                                <span
                                                    class="block text-[9px] text-red-500 mt-0.5 truncate max-w-[120px]"
                                                    title="{{ $order->alasan_batal }}">
                                                    Alasan: {{ $order->alasan_batal }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-3 text-right space-x-1">
                                            @if ($order->status_bayar === 'menunggu_pembayaran')
                                                <form action="{{ route('owner.pesanan.status', $order->id_pesanan) }}"
                                                    method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status_bayar" value="diproses">
                                                    <button type="submit"
                                                        class="px-2.5 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold text-[10px] transition">
                                                        Proses
                                                    </button>
                                                </form>
                                            @elseif($order->status_bayar === 'diproses')
                                                <form action="{{ route('owner.pesanan.status', $order->id_pesanan) }}"
                                                    method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status_bayar" value="selesai">
                                                    <button type="submit"
                                                        class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[10px] transition">
                                                        Selesaikan
                                                    </button>
                                                </form>
                                            @endif

                                            @if ($order->status_bayar !== 'dibatalkan' && $order->status_bayar !== 'selesai')
                                                <!-- Tombol Batal & Rollback Stok -->
                                                <button @click="openCancelModal({{ json_encode($order) }})"
                                                    class="px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-bold text-[10px] transition">
                                                    Batal & Rollback
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- 4. SECTION: LOG AUDIT & RIWAYAT ROLLBACK STOK (Sesuai Referensi Gambar) -->
            <div class="bg-white rounded-3xl p-6 border border-gray-200/90 shadow-sm"
                x-show="currentTab === 'overview' || currentTab === 'pesanan'">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                    <div class="flex items-center gap-2">
                        <span class="text-base">🕒</span>
                        <h3 class="text-sm font-extrabold text-gray-900">
                            Log Audit & Riwayat Rollback Stok Otomatis
                        </h3>
                    </div>
                    <span class="text-[10px] font-semibold text-gray-400">Pola State Pattern Terintegrasi</span>
                </div>

                @if (count($riwayatRollback) === 0)
                    <p class="text-xs text-gray-400 py-3 text-center">
                        Belum ada aktivitas pembatalan transaksi ataupun rollback stok.
                    </p>
                @else
                    <div class="space-y-3">
                        @foreach ($riwayatRollback as $batal)
                            <div class="p-3.5 rounded-2xl bg-red-50/50 border border-red-200 text-xs">
                                <div class="flex items-center justify-between mb-1">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-red-600"></span>
                                        <strong class="text-red-950 font-bold">Rollback Transaksi
                                            #{{ $batal->kode_pesanan }}</strong>
                                        <span
                                            class="text-[10px] font-black uppercase px-2 py-0.5 rounded bg-red-200 text-red-900">Dibatalkan</span>
                                    </div>
                                    <span
                                        class="text-[10px] text-gray-400">{{ $batal->updated_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-gray-600 text-xs leading-relaxed">
                                    Alasan: <em>"{{ $batal->alasan_batal }}"</em>.
                                    Sistem telah berhasil me-rollback unit produk ke gudang secara otomatis.
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </main>
    </div>

    <!-- MODAL 1: TAMBAH PRODUK BARU -->
    <div x-cloak x-show="openModalAddProduct" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-xs transition-opacity"
            @click="openModalAddProduct = false"></div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-md bg-white rounded-3xl p-6 shadow-2xl border border-gray-100 z-10">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                    <h3 class="font-extrabold text-base text-gray-900">Input Produk Keripik Baru</h3>
                    <button @click="openModalAddProduct = false"
                        class="text-gray-400 hover:text-gray-600 p-1">✕</button>
                </div>

                <form action="{{ route('owner.produk.store') }}" method="POST" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Nama Produk Keripik</label>
                        <input type="text" name="nama_produk" required
                            placeholder="Contoh: Keripik Sanjai Balado Merah"
                            class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:ring-2 focus:ring-[#F1BC36]">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Harga Retail (Konsumen)</label>
                            <input type="number" name="harga_retail" required placeholder="15000"
                                class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:ring-2 focus:ring-[#F1BC36]">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Stok Awal Gudang</label>
                            <input type="number" name="stok_gudang" required placeholder="100"
                                class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:ring-2 focus:ring-[#F1BC36]">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Harga Setor (Mitra B2B)</label>
                            <input type="number" name="harga_setor" required placeholder="12500"
                                class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:ring-2 focus:ring-[#F1BC36]">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Komisi Mitra Warung</label>
                            <input type="number" name="komisi_mitra" required placeholder="2500"
                                class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:ring-2 focus:ring-[#F1BC36]">
                        </div>
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-2">
                        <button type="button" @click="openModalAddProduct = false"
                            class="px-4 py-2 bg-gray-100 rounded-xl font-bold text-gray-600">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-bold rounded-xl shadow-xs">
                            Simpan ke Gudang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 2: EDIT PRODUK & STOK -->
    <div x-cloak x-show="openModalEditProduct" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-xs transition-opacity"
            @click="openModalEditProduct = false"></div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-md bg-white rounded-3xl p-6 shadow-2xl border border-gray-100 z-10">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                    <h3 class="font-extrabold text-base text-gray-900">Perbarui Produk & Stok</h3>
                    <button @click="openModalEditProduct = false"
                        class="text-gray-400 hover:text-gray-600 p-1">✕</button>
                </div>

                <form :action="'/owner/produk/' + editForm.id_produk" method="POST" class="space-y-3 text-xs">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Nama Produk Keripik</label>
                        <input type="text" name="nama_produk" x-model="editForm.nama_produk" required
                            class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:ring-2 focus:ring-[#F1BC36]">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Harga Retail (Konsumen)</label>
                            <input type="number" name="harga_retail" x-model="editForm.harga_retail" required
                                class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:ring-2 focus:ring-[#F1BC36]">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Stok Gudang (Bungkus)</label>
                            <input type="number" name="stok_gudang" x-model="editForm.stok_gudang" required
                                class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:ring-2 focus:ring-[#F1BC36]">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Harga Setor (B2B)</label>
                            <input type="number" name="harga_setor" x-model="editForm.harga_setor" required
                                class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:ring-2 focus:ring-[#F1BC36]">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Komisi Mitra</label>
                            <input type="number" name="komisi_mitra" x-model="editForm.komisi_mitra" required
                                class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:ring-2 focus:ring-[#F1BC36]">
                        </div>
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-2">
                        <button type="button" @click="openModalEditProduct = false"
                            class="px-4 py-2 bg-gray-100 rounded-xl font-bold text-gray-600">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-bold rounded-xl shadow-xs">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 3: PEMBATALAN PESANAN DENGAN ROLLBACK STOK (STATE PATTERN) -->
    <div x-cloak x-show="openModalCancelOrder" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-xs transition-opacity"
            @click="openModalCancelOrder = false"></div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-md bg-white rounded-3xl p-6 shadow-2xl border border-gray-100 z-10">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-3">
                    <div class="flex items-center gap-2">
                        <span class="text-base text-red-600">⚠️</span>
                        <h3 class="font-extrabold text-base text-gray-900">Batalkan Pesanan & Rollback Stok</h3>
                    </div>
                    <button @click="openModalCancelOrder = false"
                        class="text-gray-400 hover:text-gray-600 p-1">✕</button>
                </div>

                <p class="text-xs text-gray-600 mb-4 leading-relaxed">
                    Pesanan <strong class="text-gray-950" x-text="'#' + activeCancelOrder.kode_pesanan"></strong> akan
                    dibatalkan. Sistem secara otomatis akan <strong>mengembalikan jumlah stok produk ke gudang</strong>
                    secara instan.
                </p>

                <form :action="'/owner/pesanan/' + activeCancelOrder.id_pesanan + '/batal'" method="POST"
                    class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Alasan Pembatalan (Wajib)</label>
                        <textarea name="alasan_batal" rows="3" required
                            placeholder="Contoh: Stok keripik fisik rusak saat pengecekan, atau permintaan pembeli."
                            class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:ring-2 focus:ring-red-500"></textarea>
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-2">
                        <button type="button" @click="openModalCancelOrder = false"
                            class="px-4 py-2 bg-gray-100 rounded-xl font-bold text-gray-600">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl shadow-xs">
                            Konfirmasi Pembatalan & Rollback
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Alpine.js Dashboard App -->
    <script>
        function ownerDashboardApp() {
            return {
                currentTab: 'overview',
                mobileMenuOpen: false,
                openModalAddProduct: false,
                openModalEditProduct: false,
                openModalCancelOrder: false,
                editForm: {
                    id_produk: '',
                    nama_produk: '',
                    harga_retail: '',
                    harga_setor: '',
                    komisi_mitra: '',
                    stok_gudang: ''
                },
                activeCancelOrder: {
                    id_pesanan: '',
                    kode_pesanan: ''
                },

                editProduct(p) {
                    this.editForm = {
                        id_produk: p.id_produk,
                        nama_produk: p.nama_produk,
                        harga_retail: p.harga_retail,
                        harga_setor: p.harga_setor,
                        komisi_mitra: p.komisi_mitra,
                        stok_gudang: p.stok_gudang
                    };
                    this.openModalEditProduct = true;
                },

                openCancelModal(order) {
                    this.activeCancelOrder = order;
                    this.openModalCancelOrder = true;
                }
            };
        }
    </script>
</body>

</html>
