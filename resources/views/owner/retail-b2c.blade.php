<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pesanan Retail B2C | Restu Bunda Snack</title>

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

@php
    $pesananCollection = collect($daftarPesanan ?? []);
    $menungguBayarCount = $pesananCollection->where('status_bayar', 'menunggu_pembayaran')->count();
    $diprosesCount = $pesananCollection->where('status_bayar', 'diproses')->count();
    $selesaiCollection = $pesananCollection->where('status_bayar', 'selesai');
    $selesaiCount = $selesaiCollection->count();
    $totalOmzetB2C = $selesaiCollection->sum('total_bayar');
    $dibatalkanCollection = collect($riwayatRollback ?? $pesananCollection->where('status_bayar', 'dibatalkan'));
    $dibatalkanCount = $dibatalkanCollection->count();
@endphp

<body class="bg-[#F1F1F1] text-gray-800 antialiased selection:bg-[#F1BC36] selection:text-black min-h-screen"
    x-data="retailB2CUI()">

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
                        class="w-full flex items-center gap-3 px-3.5 py-2 rounded-2xl text-xs text-gray-950 hover:bg-black/10 font-semibold transition">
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
                        class="w-full flex items-center justify-between px-3.5 py-2 rounded-2xl text-xs bg-gray-950 text-white font-bold shadow-md transition">
                        <div class="flex items-center gap-3">
                            <span class="text-base">🛒</span>
                            <span>Pesanan Retail B2C</span>
                        </div>
                        @if ($menungguBayarCount + $diprosesCount > 0)
                            <span class="text-[10px] px-2 py-0.5 rounded-full font-black bg-[#F1BC36] text-black">
                                {{ $menungguBayarCount + $diprosesCount }}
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

        <!-- MAIN CONTENT (Canvas: #F1F1F1) -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 lg:overflow-y-auto">

            <!-- Top Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <div class="flex items-center gap-2 text-xs text-gray-500 font-medium mb-1">
                        <span>Portal Pengelola</span>
                        <span>›</span>
                        <span class="text-amber-800 font-semibold">Pesanan Retail B2C</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                        Kelola Pesanan Retail (B2C)
                    </h1>
                </div>

                <div class="flex items-center gap-3">
                    <div
                        class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white border border-gray-200 text-xs font-semibold shadow-2xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Outlet Buka (08.00 - 21.00 WIB)</span>
                    </div>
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
                    <p class="font-bold mb-1">Terjadi kesalahan pada proses pesanan:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-gray-700">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 1. RINGKASAN METRIK PESANAN RETAIL B2C -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                <!-- Card 1: Menunggu Pembayaran -->
                <div class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Menunggu
                                Bayar</span>
                            <span class="p-2 rounded-xl bg-amber-50 text-amber-700 text-base">⏳</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            {{ $menungguBayarCount }} Pesanan
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Verifikasi &amp; Pembayaran</span>
                        <strong class="text-amber-700">Pending</strong>
                    </div>
                </div>

                <!-- Card 2: Sedang Diproses / Dikirim -->
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Sedang
                                Diproses</span>
                            <span class="p-2 rounded-xl bg-blue-50 text-blue-700 text-base">🛵</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            {{ $diprosesCount }} Pesanan
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Pengemasan &amp; Kurir</span>
                        <strong class="text-blue-700">Aktif</strong>
                    </div>
                </div>

                <!-- Card 3: Pesanan Selesai & Omzet -->
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Transaksi
                                Selesai</span>
                            <span class="p-2 rounded-xl bg-emerald-50 text-emerald-700 text-base">✅</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            Rp {{ number_format($totalOmzetB2C, 0, ',', '.') }}
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Total Pesanan Lunas</span>
                        <strong class="text-emerald-700">{{ $selesaiCount }} Selesai</strong>
                    </div>
                </div>

                <!-- Card 4: Dibatalkan & Rollback -->
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Dibatalkan /
                                Rollback</span>
                            <span class="p-2 rounded-xl bg-red-50 text-red-700 text-base">↩️</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            {{ $dibatalkanCount }} Pesanan
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Restorasi Stok Gudang</span>
                        <strong class="text-red-600">Otomatis</strong>
                    </div>
                </div>
            </div>

            <!-- 2. DAFTAR TRANSAKSI PESANAN RETAIL B2C -->
            <div class="bg-white rounded-3xl p-6 border border-gray-200/90 shadow-sm mb-8">
                <div
                    class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-gray-100 mb-5">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-lg font-extrabold text-gray-900">
                                Daftar Pesanan Pelanggan (B2C)
                            </h2>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#F1BC36]/30 text-amber-900">
                                {{ $pesananCollection->count() }} Total
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Verifikasi pembayaran manual, perbarui status pengiriman, atau batalkan pesanan untuk
                            mengembalikan stok otomatis ke gudang.
                        </p>
                    </div>

                    <!-- Filter Status UI -->
                    <div class="flex flex-wrap items-center gap-1.5 text-[11px] font-bold">
                        <button type="button" @click="filterStatus = 'semua'"
                            :class="filterStatus === 'semua' ? 'bg-gray-950 text-white' :
                                'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1.5 rounded-xl transition">
                            Semua
                        </button>
                        <button type="button" @click="filterStatus = 'menunggu_pembayaran'"
                            :class="filterStatus === 'menunggu_pembayaran' ? 'bg-[#F1BC36] text-gray-950' :
                                'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1.5 rounded-xl transition">
                            Menunggu Bayar ({{ $menungguBayarCount }})
                        </button>
                        <button type="button" @click="filterStatus = 'diproses'"
                            :class="filterStatus === 'diproses' ? 'bg-blue-600 text-white' :
                                'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1.5 rounded-xl transition">
                            Diproses ({{ $diprosesCount }})
                        </button>
                        <button type="button" @click="filterStatus = 'selesai'"
                            :class="filterStatus === 'selesai' ? 'bg-emerald-600 text-white' :
                                'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1.5 rounded-xl transition">
                            Selesai ({{ $selesaiCount }})
                        </button>
                        <button type="button" @click="filterStatus = 'dibatalkan'"
                            :class="filterStatus === 'dibatalkan' ? 'bg-red-600 text-white' :
                                'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1.5 rounded-xl transition">
                            Dibatalkan ({{ $dibatalkanCount }})
                        </button>
                    </div>
                </div>

                <!-- Bar Pencarian & Filter Metode Kirim -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6">
                    <div class="sm:col-span-2">
                        <input type="text" x-model="searchQuery"
                            placeholder="Cari kode pesanan (contoh: RB-...) atau nama pelanggan..."
                            class="w-full text-xs rounded-xl border border-gray-200 bg-[#F1F1F1]/70 px-3.5 py-2.5 focus:bg-white focus:border-[#F1BC36] focus:ring-2 focus:ring-[#F1BC36]/30 outline-none transition">
                    </div>
                    <div>
                        <select x-model="filterPengiriman"
                            class="w-full text-xs rounded-xl border border-gray-200 bg-[#F1F1F1]/70 px-3.5 py-2.5 focus:bg-white focus:border-[#F1BC36] focus:ring-2 focus:ring-[#F1BC36]/30 outline-none transition font-semibold text-gray-700">
                            <option value="semua">Semua Metode Pengiriman</option>
                            <option value="ambil_sendiri">Ambil Sendiri (Self-Pickup)</option>
                            <option value="kurir_toko">Kurir Internal Toko</option>
                            <option value="ojol_manual">Ojek Online (Ojol)</option>
                        </select>
                    </div>
                </div>

                @if ($pesananCollection->isEmpty())
                    <!-- Empty State Murni saat Belum Ada Data Pesanan dari Database -->
                    <div class="py-14 text-center text-xs text-gray-500">
                        <div class="text-4xl mb-2">🛒</div>
                        <p class="font-bold text-gray-800 text-sm">Belum Ada Pesanan Retail Masuk</p>
                        <p class="mt-1 max-w-sm mx-auto">
                            Pesanan yang dibuat oleh pelanggan melalui halaman katalog dan checkout akan tampil secara
                            otomatis di tabel ini.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr
                                    class="text-[11px] font-extrabold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                    <th class="py-3 px-3">No. Order &amp; Waktu</th>
                                    <th class="py-3 px-3">Pelanggan</th>
                                    <th class="py-3 px-3">Item Keripik</th>
                                    <th class="py-3 px-3">Total &amp; Pembayaran</th>
                                    <th class="py-3 px-3">Pengiriman</th>
                                    <th class="py-3 px-3">Status</th>
                                    <th class="py-3 px-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 font-medium text-gray-700">
                                @foreach ($pesananCollection as $order)
                                    @php
                                        $kodeLower = strtolower($order->kode_pesanan ?? '');
                                        $namaLower = strtolower($order->pengguna?->nama_lengkap ?? 'pembeli umum');
                                        $buktiPath = $order->bukti_bayar ?? ($order->bukti_pembayaran ?? null);
                                    @endphp
                                    <tr class="hover:bg-gray-50/70 transition"
                                        x-show="matchRow('{{ $order->status_bayar }}', '{{ $order->jenis_pengiriman }}', '{{ $kodeLower }} {{ $namaLower }}')">
                                        <td class="py-3.5 px-3 align-top">
                                            <span
                                                class="font-black text-gray-900 block text-xs">#{{ $order->kode_pesanan }}</span>
                                            <span
                                                class="text-[10px] text-gray-400">{{ $order->created_at ? $order->created_at->format('d M Y, H:i') . ' WIB' : '-' }}</span>
                                        </td>

                                        <td class="py-3.5 px-3 align-top">
                                            <span
                                                class="font-extrabold text-gray-900 block">{{ $order->pengguna?->nama_lengkap ?? 'Pembeli Umum' }}</span>
                                            <span
                                                class="text-[10px] text-gray-500 block">{{ $order->pengguna?->no_hp ?? '-' }}</span>
                                            @if (!empty($order->alamat_pengiriman))
                                                <span
                                                    class="text-[10px] text-gray-400 block mt-0.5 max-w-[180px] truncate"
                                                    title="{{ $order->alamat_pengiriman }}">
                                                    📍 {{ $order->alamat_pengiriman }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="py-3.5 px-3 align-top">
                                            @forelse ($order->detailPesanan ?? [] as $item)
                                                <div class="text-[11px] text-gray-800">
                                                    • {{ $item->produk?->nama_produk ?? 'Varian Keripik' }}
                                                    (<strong>{{ $item->jumlah_beli }}x</strong>)
                                                </div>
                                            @empty
                                                <span class="text-[11px] text-gray-400">-</span>
                                            @endforelse
                                        </td>

                                        <td class="py-3.5 px-3 align-top">
                                            <span class="font-extrabold text-gray-950 block">
                                                Rp {{ number_format($order->total_bayar, 0, ',', '.') }}
                                            </span>
                                            @if (!empty($order->metode_pembayaran))
                                                <span
                                                    class="inline-block mt-1 px-2 py-0.5 rounded bg-gray-100 text-gray-700 text-[10px] font-bold uppercase">
                                                    {{ str_replace('_', ' ', $order->metode_pembayaran) }}
                                                </span>
                                            @endif
                                            @if (!empty($buktiPath))
                                                <button type="button"
                                                    @click="openProofModal('{{ $order->kode_pesanan }}', '{{ asset('storage/' . $buktiPath) }}', {{ $order->id_pesanan }}, '{{ $order->status_bayar }}')"
                                                    class="mt-1 inline-flex items-center gap-1 px-2 py-0.5 rounded bg-amber-100 hover:bg-amber-200 text-amber-900 text-[10px] font-extrabold transition">
                                                    <span>🧾 Cek Bukti Bayar</span>
                                                </button>
                                            @endif
                                        </td>

                                        <td class="py-3.5 px-3 align-top">
                                            <span
                                                class="px-2 py-1 rounded-lg text-[10px] font-extrabold uppercase inline-block
                                                {{ $order->jenis_pengiriman === 'ambil_sendiri' ? 'bg-gray-100 text-gray-700' : ($order->jenis_pengiriman === 'kurir_toko' ? 'bg-amber-100 text-amber-900' : 'bg-emerald-100 text-emerald-900') }}">
                                                {{ str_replace('_', ' ', $order->jenis_pengiriman) }}
                                            </span>
                                        </td>

                                        <td class="py-3.5 px-3 align-top">
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                                {{ $order->status_bayar === 'selesai' ? 'bg-emerald-100 text-emerald-800' : ($order->status_bayar === 'diproses' ? 'bg-blue-100 text-blue-800' : ($order->status_bayar === 'dibatalkan' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800')) }}">
                                                {{ str_replace('_', ' ', $order->status_bayar) }}
                                            </span>
                                            @if (!empty($order->alasan_batal))
                                                <span
                                                    class="block text-[10px] text-red-500 mt-1 max-w-[140px] leading-snug"
                                                    title="{{ $order->alasan_batal }}">
                                                    Alasan: {{ $order->alasan_batal }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="py-3.5 px-3 align-top text-right space-x-1 whitespace-nowrap">
                                            @if ($order->status_bayar === 'menunggu_pembayaran')
                                                <form action="{{ route('owner.pesanan.status', $order->id_pesanan) }}"
                                                    method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status_bayar" value="diproses">
                                                    <button type="submit"
                                                        class="px-2.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold text-[10px] transition">
                                                        Verifikasi &amp; Proses
                                                    </button>
                                                </form>
                                            @elseif ($order->status_bayar === 'diproses')
                                                <form action="{{ route('owner.pesanan.status', $order->id_pesanan) }}"
                                                    method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status_bayar" value="selesai">
                                                    <button type="submit"
                                                        class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[10px] transition">
                                                        Selesaikan
                                                    </button>
                                                </form>
                                            @endif

                                            @if ($order->status_bayar !== 'dibatalkan' && $order->status_bayar !== 'selesai')
                                                <button type="button"
                                                    @click="openCancelModal({{ json_encode($order) }})"
                                                    class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-bold text-[10px] transition">
                                                    Batal &amp; Rollback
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

            <!-- 3. LOG AUDIT & RIWAYAT ROLLBACK STOK OTOMATIS -->
            <div class="bg-white rounded-3xl p-6 border border-gray-200/90 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                    <div class="flex items-center gap-2">
                        <span class="text-base">🕒</span>
                        <h3 class="text-sm font-extrabold text-gray-900">
                            Log Audit &amp; Riwayat Rollback Stok Otomatis
                        </h3>
                    </div>
                    <span class="text-[10px] font-semibold text-gray-400">State Pattern Terintegrasi</span>
                </div>

                @if ($dibatalkanCollection->isEmpty())
                    <p class="text-xs text-gray-400 py-4 text-center">
                        Belum ada aktivitas pembatalan pesanan maupun pengembalian (rollback) stok otomatis.
                    </p>
                @else
                    <div class="space-y-3">
                        @foreach ($dibatalkanCollection as $batal)
                            <div class="p-3.5 rounded-2xl bg-red-50/50 border border-red-200 text-xs">
                                <div class="flex items-center justify-between mb-1">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-red-600"></span>
                                        <strong class="text-red-950 font-bold">Rollback Pesanan
                                            #{{ $batal->kode_pesanan }}</strong>
                                        <span
                                            class="text-[10px] font-black uppercase px-2 py-0.5 rounded bg-red-200 text-red-900">Dibatalkan</span>
                                    </div>
                                    <span
                                        class="text-[10px] text-gray-400">{{ $batal->updated_at ? $batal->updated_at->diffForHumans() : '' }}</span>
                                </div>
                                <p class="text-gray-600 text-xs leading-relaxed">
                                    Alasan: <em>"{{ $batal->alasan_batal ?? 'Dibatalkan' }}"</em>.
                                    Sistem telah mengembalikan stok produk ke gudang utama secara otomatis.
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </main>
    </div>

    <!-- MODAL 1: CEK BUKTI PEMBAYARAN MANUAL -->
    <div x-cloak x-show="openModalProof" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-xs transition-opacity" @click="openModalProof = false">
        </div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-md bg-white rounded-3xl p-6 shadow-2xl border border-gray-100 z-10">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                    <div>
                        <h3 class="font-extrabold text-base text-gray-900">Bukti Pembayaran Pelanggan</h3>
                        <p class="text-[11px] text-gray-500">Order <strong class="text-gray-900"
                                x-text="'#' + activeProof.kode_pesanan"></strong></p>
                    </div>
                    <button type="button" @click="openModalProof = false"
                        class="text-gray-400 hover:text-gray-600 p-1">✕</button>
                </div>

                <div
                    class="rounded-2xl overflow-hidden bg-gray-100 border border-gray-200 mb-4 flex items-center justify-center max-h-96">
                    <img :src="activeProof.image_url" alt="Bukti Pembayaran"
                        class="w-full h-auto max-h-96 object-contain">
                </div>

                <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-2 text-xs">
                    <button type="button" @click="openModalProof = false"
                        class="px-4 py-2 bg-gray-100 rounded-xl font-bold text-gray-600">
                        Tutup
                    </button>

                    <template x-if="activeProof.status_bayar === 'menunggu_pembayaran'">
                        <form :action="'/owner/pesanan/' + activeProof.id_pesanan + '/status'" method="POST"
                            class="inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status_bayar" value="diproses">
                            <button type="submit"
                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-xs">
                                Verifikasi &amp; Proses Pesanan
                            </button>
                        </form>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 2: PEMBATALAN PESANAN DENGAN ROLLBACK STOK -->
    <div x-cloak x-show="openModalCancelOrder" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-xs transition-opacity"
            @click="openModalCancelOrder = false"></div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-md bg-white rounded-3xl p-6 shadow-2xl border border-gray-100 z-10">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-3">
                    <div class="flex items-center gap-2">
                        <span class="text-base text-red-600">⚠️</span>
                        <h3 class="font-extrabold text-base text-gray-900">Batalkan Pesanan &amp; Rollback Stok</h3>
                    </div>
                    <button type="button" @click="openModalCancelOrder = false"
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
                            placeholder="Contoh: Stok keripik fisik rusak saat pengecekan, bukti transfer tidak valid, atau permintaan pembeli."
                            class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:ring-2 focus:ring-red-500"></textarea>
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-2">
                        <button type="button" @click="openModalCancelOrder = false"
                            class="px-4 py-2 bg-gray-100 rounded-xl font-bold text-gray-600">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl shadow-xs">
                            Konfirmasi Pembatalan &amp; Rollback
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Alpine.js Murni untuk Kontrol Filter Tampilan & Modal -->
    <script>
        function retailB2CUI() {
            return {
                mobileMenuOpen: false,
                filterStatus: 'semua',
                filterPengiriman: 'semua',
                searchQuery: '',
                openModalProof: false,
                openModalCancelOrder: false,
                activeProof: {
                    id_pesanan: '',
                    kode_pesanan: '',
                    image_url: '',
                    status_bayar: ''
                },
                activeCancelOrder: {
                    id_pesanan: '',
                    kode_pesanan: ''
                },

                matchRow(status, pengiriman, searchableText) {
                    const statusMatch = this.filterStatus === 'semua' || status === this.filterStatus;
                    const shippingMatch = this.filterPengiriman === 'semua' || pengiriman === this.filterPengiriman;
                    const query = this.searchQuery.trim().toLowerCase();
                    const textMatch = query === '' || searchableText.includes(query);
                    return statusMatch && shippingMatch && textMatch;
                },

                openProofModal(kodePesanan, imageUrl, idPesanan, statusBayar) {
                    this.activeProof = {
                        id_pesanan: idPesanan,
                        kode_pesanan: kodePesanan,
                        image_url: imageUrl,
                        status_bayar: statusBayar
                    };
                    this.openModalProof = true;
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
