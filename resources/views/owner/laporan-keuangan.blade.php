<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Laporan Keuangan | Restu Bunda Snack</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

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
    $transaksiB2CCollection = collect($laporanB2C ?? []);
    $transaksiB2BCollection = collect($laporanB2B ?? []);

    $totalOmzetB2C = $transaksiB2CCollection->sum('total_bayar');
    $totalSetoranB2B = $transaksiB2BCollection->sum('total_setoran_owner');
    $totalKomisiMitra = $transaksiB2BCollection->sum('total_komisi_mitra');
    $totalPendapatanUsaha = $totalOmzetB2C + $totalSetoranB2B;

    $persenB2C = $totalPendapatanUsaha > 0 ? round(($totalOmzetB2C / $totalPendapatanUsaha) * 100, 1) : 0;
    $persenB2B = $totalPendapatanUsaha > 0 ? round(($totalSetoranB2B / $totalPendapatanUsaha) * 100, 1) : 0;

    $gabunganTransaksi = collect();

    foreach ($transaksiB2CCollection as $b2c) {
        $gabunganTransaksi->push([
            'tanggal' => $b2c->created_at,
            'kode' => $b2c->kode_pesanan,
            'kanal' => 'B2C',
            'pihak' => $b2c->pengguna?->nama_lengkap ?? 'Pelanggan Retail',
            'keterangan' => 'Penjualan Retail (' . str_replace('_', ' ', $b2c->jenis_pengiriman ?? 'retail') . ')',
            'nominal_masuk' => (float) ($b2c->total_bayar ?? 0),
            'komisi_mitra' => 0,
        ]);
    }

    foreach ($transaksiB2BCollection as $b2b) {
        $gabunganTransaksi->push([
            'tanggal' => $b2b->updated_at ?? $b2b->created_at,
            'kode' => $b2b->kode_nota,
            'kanal' => 'B2B',
            'pihak' => $b2b->tokoMitra?->nama_toko ?? 'Warung Mitra',
            'keterangan' => 'Setoran Konsinyasi Titip Jual',
            'nominal_masuk' => (float) ($b2b->total_setoran_owner ?? 0),
            'komisi_mitra' => (float) ($b2b->total_komisi_mitra ?? 0),
        ]);
    }

    $gabunganTransaksi = $gabunganTransaksi->sortByDesc('tanggal')->values();
@endphp

<body class="bg-[#F1F1F1] text-gray-800 antialiased selection:bg-[#F1BC36] selection:text-black min-h-screen"
    x-data="laporanKeuanganUI()">

    <div class="flex flex-col lg:flex-row min-h-screen lg:h-screen lg:overflow-hidden">

        <!-- SIDEBAR OWNER -->
        <aside
            class="w-full lg:w-72 bg-white text-gray-950 flex flex-col justify-between shrink-0 shadow-lg lg:h-screen z-30">
            <div>
                <div class="p-4 border-b border-black/10 flex items-center justify-between">
                    <a href="{{ url('/') }}" class="flex items-center group shrink-0">
                        <img src="{{ asset('images/logo1.png') }}" alt="Logo Restu Bunda Snack"
                            class="h-8 sm:h-9 w-auto object-contain group-hover:scale-105 transition-transform duration-200">
                    </a>

                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button"
                        class="lg:hidden p-2 rounded-xl bg-black/10">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </button>
                </div>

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
                        class="w-full flex items-center gap-3 px-3.5 py-2 rounded-2xl text-xs text-gray-950 hover:bg-black/10 font-semibold transition">
                        <span class="text-base">🛒</span>
                        <span>Pesanan Retail B2C</span>
                    </a>

                    <a href="{{ route('owner.titip-jual-b2b') }}"
                        class="w-full flex items-center gap-3 px-3.5 py-2 rounded-2xl text-xs text-gray-950 hover:bg-black/10 font-semibold transition">
                        <span class="text-base">🤝</span>
                        <span>Titip Jual Mitra (B2B)</span>
                    </a>

                    <a href="{{ route('owner.kelola-mitra') }}"
                        class="w-full flex items-center gap-3 px-3.5 py-2 rounded-2xl text-xs text-gray-950 hover:bg-black/10 font-semibold transition">
                        <span class="text-base">🗺️</span>
                        <span>Kelola Mitra &amp; Peta</span>
                    </a>

                    <a href="{{ route('owner.laporan-keuangan') }}"
                        class="w-full flex items-center justify-between px-3.5 py-2 rounded-2xl text-xs bg-gray-950 text-white font-bold shadow-md transition">
                        <div class="flex items-center gap-3">
                            <span class="text-base">📑</span>
                            <span>Laporan Keuangan</span>
                        </div>
                        <span class="text-[10px] px-2 py-0.5 rounded-full font-black bg-[#F1BC36] text-black">
                            Rekap
                        </span>
                    </a>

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

            <!-- Profile & Logout -->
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

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 lg:overflow-y-auto">

            <!-- Top Header & Action Ekspor -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-8">
                <div>
                    <div class="flex items-center gap-2 text-xs text-gray-500 font-medium mb-1">
                        <span>Portal Pengelola</span>
                        <span>›</span>
                        <span class="text-amber-800 font-semibold">Laporan Keuangan</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                        Rekapitulasi Keuangan &amp; Arus Kas Usaha
                    </h1>
                </div>

                <!-- Tombol Ekspor CSV & PDF -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ Route::has('owner.laporan.csv') ? route('owner.laporan.csv', request()->query()) : url('/owner/laporan-keuangan/export-csv?' . http_build_query(request()->query())) }}"
                        class="px-4 py-2.5 rounded-xl bg-white hover:bg-gray-50 text-gray-900 border border-gray-200 font-bold text-xs shadow-2xs transition flex items-center gap-1.5">
                        <span>📊</span>
                        <span>Ekspor .CSV</span>
                    </a>

                    <a href="{{ Route::has('owner.laporan.pdf') ? route('owner.laporan.pdf', request()->query()) : url('/owner/laporan-keuangan/export-pdf?' . http_build_query(request()->query())) }}"
                        target="_blank"
                        class="px-4 py-2.5 rounded-xl bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-bold text-xs shadow-xs transition flex items-center gap-1.5">
                        <span>📄</span>
                        <span>Cetak Laporan PDF</span>
                    </a>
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

            <!-- FILTER PERIODE TANGGAL (GET Request untuk Controller) -->
            <div class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm mb-8">
                <form method="GET"
                    action="{{ Route::has('owner.laporan-keuangan') ? route('owner.laporan-keuangan') : url('/owner/laporan-keuangan') }}"
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end text-xs">
                    <div>
                        <label for="start_date" class="block font-bold text-gray-700 mb-1">Dari Tanggal</label>
                        <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}"
                            class="w-full rounded-xl border border-gray-200 bg-[#F1F1F1]/70 px-3.5 py-2.5 focus:bg-white focus:border-[#F1BC36] focus:ring-2 focus:ring-[#F1BC36]/30 outline-none transition">
                    </div>

                    <div>
                        <label for="end_date" class="block font-bold text-gray-700 mb-1">Sampai Tanggal</label>
                        <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}"
                            class="w-full rounded-xl border border-gray-200 bg-[#F1F1F1]/70 px-3.5 py-2.5 focus:bg-white focus:border-[#F1BC36] focus:ring-2 focus:ring-[#F1BC36]/30 outline-none transition">
                    </div>

                    <div class="flex items-center gap-2 lg:col-span-2">
                        <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-gray-950 hover:bg-gray-800 text-white font-bold transition">
                            Terapkan Periode
                        </button>

                        @if (request()->has('start_date') || request()->has('end_date'))
                            <a href="{{ Route::has('owner.laporan-keuangan') ? route('owner.laporan-keuangan') : url('/owner/laporan-keuangan') }}"
                                class="px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold transition">
                                Reset Filter
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- 1. RINGKASAN METRIK FINANSIAL -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                <!-- Card 1: Total Pendapatan Gabungan -->
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Total Pemasukan
                                Usaha</span>
                            <span class="p-2 rounded-xl bg-amber-50 text-amber-700 text-base">💰</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            Rp {{ number_format($totalPendapatanUsaha, 0, ',', '.') }}
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Omzet B2C + Setoran B2B</span>
                        <strong class="text-amber-800">{{ $gabunganTransaksi->count() }} Trx</strong>
                    </div>
                </div>

                <!-- Card 2: Omzet Retail B2C -->
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Omzet Retail
                                (B2C)</span>
                            <span class="p-2 rounded-xl bg-blue-50 text-blue-700 text-base">🛒</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            Rp {{ number_format($totalOmzetB2C, 0, ',', '.') }}
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Pesanan Lunas &amp; Selesai</span>
                        <strong class="text-blue-700">{{ $transaksiB2CCollection->count() }} Order</strong>
                    </div>
                </div>

                <!-- Card 3: Setoran Konsinyasi B2B -->
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Setoran Mitra
                                (B2B)</span>
                            <span class="p-2 rounded-xl bg-emerald-50 text-emerald-700 text-base">🧾</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            Rp {{ number_format($totalSetoranB2B, 0, ',', '.') }}
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Nota Konsinyasi Selesai</span>
                        <strong class="text-emerald-700">{{ $transaksiB2BCollection->count() }} Nota</strong>
                    </div>
                </div>

                <!-- Card 4: Total Komisi Warung Mitra -->
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Komisi
                                Warung Mitra</span>
                            <span class="p-2 rounded-xl bg-purple-50 text-purple-700 text-base">🤝</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            Rp {{ number_format($totalKomisiMitra, 0, ',', '.') }}
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Bagi Hasil Margin Warung</span>
                        <strong class="text-purple-700">Mitra B2B</strong>
                    </div>
                </div>
            </div>

            <!-- 2. PROPORSI KONTRIBUSI KANAL PENDAPATAN -->
            <div class="bg-white rounded-3xl p-6 border border-gray-200/90 shadow-sm mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                    <div>
                        <h2 class="text-base font-extrabold text-gray-900">
                            Proporsi Pemasukan Dual-Channel (B2C vs B2B)
                        </h2>
                        <p class="text-xs text-gray-500">
                            Perbandingan kontribusi penjualan retail langsung terhadap setoran konsinyasi warung mitra.
                        </p>
                    </div>
                    <div class="flex items-center gap-4 text-xs font-bold">
                        <span class="inline-flex items-center gap-1.5 text-gray-800">
                            <span class="w-3 h-3 rounded-full bg-[#F1BC36]"></span>
                            Retail B2C ({{ $persenB2C }}%)
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-gray-800">
                            <span class="w-3 h-3 rounded-full bg-gray-950"></span>
                            Konsinyasi B2B ({{ $persenB2B }}%)
                        </span>
                    </div>
                </div>

                <div class="w-full h-4 rounded-full bg-gray-100 overflow-hidden flex">
                    <div class="bg-[#F1BC36] h-full transition-all duration-500" style="width: {{ $persenB2C }}%">
                    </div>
                    <div class="bg-gray-950 h-full transition-all duration-500" style="width: {{ $persenB2B }}%">
                    </div>
                </div>
            </div>

            <!-- 3. TABEL RINCIAN TRANSAKSI KEUANGAN -->
            <div class="bg-white rounded-3xl p-6 border border-gray-200/90 shadow-sm">
                <div
                    class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-gray-100 mb-5">
                    <div>
                        <h2 class="text-lg font-extrabold text-gray-900">
                            Rincian Arus Kas &amp; Jurnal Pemasukan
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Daftar seluruh transaksi retail B2C berstatus selesai dan nota titip jual B2B yang telah
                            direkonsiliasi.
                        </p>
                    </div>

                    <!-- Tab Filter Kanal -->
                    <div class="flex flex-wrap items-center gap-1.5 text-[11px] font-bold">
                        <button type="button" @click="activeChannel = 'semua'"
                            :class="activeChannel === 'semua' ? 'bg-gray-950 text-white' :
                                'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1.5 rounded-xl transition">
                            Semua Pemasukan ({{ $gabunganTransaksi->count() }})
                        </button>
                        <button type="button" @click="activeChannel = 'B2C'"
                            :class="activeChannel === 'B2C' ? 'bg-[#F1BC36] text-gray-950' :
                                'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1.5 rounded-xl transition">
                            Retail B2C ({{ $transaksiB2CCollection->count() }})
                        </button>
                        <button type="button" @click="activeChannel = 'B2B'"
                            :class="activeChannel === 'B2B' ? 'bg-emerald-600 text-white' :
                                'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1.5 rounded-xl transition">
                            Konsinyasi B2B ({{ $transaksiB2BCollection->count() }})
                        </button>
                    </div>
                </div>

                <!-- Bar Pencarian -->
                <div class="mb-6">
                    <input type="text" x-model="searchQuery"
                        placeholder="Cari nomor order, kode nota, nama pelanggan, atau nama warung mitra..."
                        class="w-full text-xs rounded-xl border border-gray-200 bg-[#F1F1F1]/70 px-3.5 py-2.5 focus:bg-white focus:border-[#F1BC36] focus:ring-2 focus:ring-[#F1BC36]/30 outline-none transition">
                </div>

                @if ($gabunganTransaksi->isEmpty())
                    <div class="py-14 text-center text-xs text-gray-500">
                        <div class="text-4xl mb-2">📑</div>
                        <p class="font-bold text-gray-800 text-sm">Belum Ada Data Transaksi Keuangan</p>
                        <p class="mt-1 max-w-md mx-auto">
                            Transaksi pesanan retail B2C yang telah selesai dan nota konsinyasi B2B yang telah lunas
                            akan otomatis direkap pada tabel laporan ini.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr
                                    class="text-[11px] font-extrabold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                    <th class="py-3 px-3">Tanggal</th>
                                    <th class="py-3 px-3">Kode Referensi</th>
                                    <th class="py-3 px-3">Kanal</th>
                                    <th class="py-3 px-3">Pelanggan / Warung Mitra</th>
                                    <th class="py-3 px-3">Keterangan</th>
                                    <th class="py-3 px-3 text-right">Komisi Mitra</th>
                                    <th class="py-3 px-3 text-right">Pemasukan Bersih Usaha</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 font-medium text-gray-700">
                                @foreach ($gabunganTransaksi as $row)
                                    @php
                                        $searchText = strtolower(
                                            ($row['kode'] ?? '') .
                                                ' ' .
                                                ($row['pihak'] ?? '') .
                                                ' ' .
                                                ($row['keterangan'] ?? ''),
                                        );
                                    @endphp
                                    <tr class="hover:bg-gray-50/70 transition"
                                        x-show="matchRow('{{ $row['kanal'] }}', '{{ addslashes($searchText) }}')">
                                        <td class="py-3.5 px-3 text-gray-500 whitespace-nowrap">
                                            {{ $row['tanggal'] ? \Carbon\Carbon::parse($row['tanggal'])->format('d M Y, H:i') : '-' }}
                                        </td>
                                        <td class="py-3.5 px-3 font-black text-gray-900">
                                            #{{ $row['kode'] }}
                                        </td>
                                        <td class="py-3.5 px-3">
                                            <span
                                                class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                                {{ $row['kanal'] === 'B2C' ? 'bg-amber-100 text-amber-900' : 'bg-emerald-100 text-emerald-800' }}">
                                                {{ $row['kanal'] }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-3 font-extrabold text-gray-900">
                                            {{ $row['pihak'] }}
                                        </td>
                                        <td class="py-3.5 px-3 text-gray-600">
                                            {{ $row['keterangan'] }}
                                        </td>
                                        <td class="py-3.5 px-3 text-right font-semibold text-purple-700">
                                            @if ($row['komisi_mitra'] > 0)
                                                Rp {{ number_format($row['komisi_mitra'], 0, ',', '.') }}
                                            @else
                                                <span class="text-gray-300">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-3 text-right font-black text-gray-950">
                                            Rp {{ number_format($row['nominal_masuk'], 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="border-t-2 border-gray-200 bg-gray-50/80 font-extrabold text-gray-900">
                                    <td colspan="5"
                                        class="py-3.5 px-3 text-right uppercase text-[11px] tracking-wider">
                                        Total Akumulasi Periode Terpilih
                                    </td>
                                    <td class="py-3.5 px-3 text-right text-purple-800">
                                        Rp {{ number_format($totalKomisiMitra, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-3 text-right text-base font-black text-gray-950">
                                        Rp {{ number_format($totalPendapatanUsaha, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>

        </main>
    </div>

    <script>
        function laporanKeuanganUI() {
            return {
                mobileMenuOpen: false,
                activeChannel: 'semua',
                searchQuery: '',

                matchRow(channel, searchableText) {
                    const channelMatch = this.activeChannel === 'semua' || channel === this.activeChannel;
                    const query = this.searchQuery.trim().toLowerCase();
                    const textMatch = query === '' || searchableText.includes(query);
                    return channelMatch && textMatch;
                }
            };
        }
    </script>
</body>

</html>
