<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Titip Jual Mitra (B2B) | Restu Bunda Snack</title>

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
    $titipJualCollection = collect($daftarTitipJual ?? []);
    $mitraCollection = collect($daftarMitra ?? []);
    $produkCollection = collect($daftarProduk ?? []);

    $menungguKonfirmasiCount = $titipJualCollection->where('status_nota', 'menunggu_konfirmasi')->count();
    $berjalanCount = $titipJualCollection->whereIn('status_nota', ['berjalan', 'aktif', 'dikonfirmasi'])->count();
    $selesaiCollection = $titipJualCollection->where('status_nota', 'selesai');
    $selesaiCount = $selesaiCollection->count();

    $totalSetoranOwner = $selesaiCollection->sum('total_setoran_owner');
    $totalKomisiMitra = $selesaiCollection->sum('total_komisi_mitra');
@endphp

<body class="bg-[#F1F1F1] text-gray-800 antialiased selection:bg-[#F1BC36] selection:text-black min-h-screen"
    x-data="titipJualB2BUI()">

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
                        class="w-full flex items-center gap-3 px-3.5 py-2 rounded-2xl text-xs text-gray-950 hover:bg-black/10 font-semibold transition">
                        <span class="text-base">🛒</span>
                        <span>Pesanan Retail B2C</span>
                    </a>

                    <a href="{{ route('owner.titip-jual-b2b') }}"
                        class="w-full flex items-center justify-between px-3.5 py-2 rounded-2xl text-xs bg-gray-950 text-white font-bold shadow-md transition">
                        <div class="flex items-center gap-3">
                            <span class="text-base">🤝</span>
                            <span>Titip Jual Mitra (B2B)</span>
                        </div>
                        @if ($menungguKonfirmasiCount + $berjalanCount > 0)
                            <span class="text-[10px] px-2 py-0.5 rounded-full font-black bg-[#F1BC36] text-black">
                                {{ $menungguKonfirmasiCount + $berjalanCount }}
                            </span>
                        @endif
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

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 lg:overflow-y-auto">

            <!-- Top Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <div class="flex items-center gap-2 text-xs text-gray-500 font-medium mb-1">
                        <span>Portal Pengelola</span>
                        <span>›</span>
                        <span class="text-amber-800 font-semibold">Titip Jual Mitra (B2B)</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                        Kelola Konsinyasi &amp; Titip Jual Mitra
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
                    <p class="font-bold mb-1">Terjadi kesalahan pada input konsinyasi:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-gray-700">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 1. RINGKASAN METRIK KONSINYASI B2B -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                <!-- Card 1: Nota Berjalan -->
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Nota Titipan
                                Aktif</span>
                            <span class="p-2 rounded-xl bg-amber-50 text-amber-700 text-base">📋</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            {{ $menungguKonfirmasiCount + $berjalanCount }} Nota
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Menunggu Verifikasi QR</span>
                        <strong class="text-amber-700">{{ $menungguKonfirmasiCount }} Nota</strong>
                    </div>
                </div>

                <!-- Card 2: Warung Mitra -->
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Warung Mitra
                                B2B</span>
                            <span class="p-2 rounded-xl bg-blue-50 text-blue-700 text-base">🏬</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            {{ $mitraCollection->count() }} Toko
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Jaringan Titip Jual</span>
                        <strong class="text-blue-700">Mitra Aktif</strong>
                    </div>
                </div>

                <!-- Card 3: Total Setoran Owner -->
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Total Setoran
                                Usaha</span>
                            <span class="p-2 rounded-xl bg-emerald-50 text-emerald-700 text-base">💰</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            Rp {{ number_format($totalSetoranOwner, 0, ',', '.') }}
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Dari {{ $selesaiCount }} Nota Lunas</span>
                        <strong class="text-emerald-700">Hak Owner</strong>
                    </div>
                </div>

                <!-- Card 4: Total Komisi Mitra -->
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Total Komisi
                                Warung</span>
                            <span class="p-2 rounded-xl bg-purple-50 text-purple-700 text-base">🤝</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            Rp {{ number_format($totalKomisiMitra, 0, ',', '.') }}
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Fixed Margin Sharing</span>
                        <strong class="text-purple-700">Hak Mitra</strong>
                    </div>
                </div>
            </div>

            <!-- 2. DAFTAR NOTA TITIP JUAL B2B -->
            <div class="bg-white rounded-3xl p-6 border border-gray-200/90 shadow-sm">
                <div
                    class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-gray-100 mb-5">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-lg font-extrabold text-gray-900">
                                Daftar Nota Konsinyasi Warung Mitra
                            </h2>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#F1BC36]/30 text-amber-900">
                                {{ $titipJualCollection->count() }} Nota
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Input penyetoran stok baru, terbitkan kode QR verifikasi mitra, input sisa stok/retur
                            berkala, dan cetak bon digital PDF.
                        </p>
                    </div>

                    <button type="button" @click="openCreateModal()"
                        class="px-4 py-2.5 bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-bold text-xs rounded-xl transition shadow-2xs flex items-center gap-1.5 self-start lg:self-auto">
                        <span>+ Input Stok Titipan Baru</span>
                    </button>
                </div>

                <!-- Bar Pencarian & Filter Status Nota -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-6">
                    <div class="flex-1">
                        <input type="text" x-model="searchQuery"
                            placeholder="Cari nomor nota (contoh: NOTA-...) atau nama warung mitra..."
                            class="w-full text-xs rounded-xl border border-gray-200 bg-[#F1F1F1]/70 px-3.5 py-2.5 focus:bg-white focus:border-[#F1BC36] focus:ring-2 focus:ring-[#F1BC36]/30 outline-none transition">
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5 text-[11px] font-bold">
                        <button type="button" @click="filterStatus = 'semua'"
                            :class="filterStatus === 'semua' ? 'bg-gray-950 text-white' :
                                'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1.5 rounded-xl transition">
                            Semua
                        </button>
                        <button type="button" @click="filterStatus = 'menunggu_konfirmasi'"
                            :class="filterStatus === 'menunggu_konfirmasi' ? 'bg-[#F1BC36] text-gray-950' :
                                'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1.5 rounded-xl transition">
                            Menunggu QR ({{ $menungguKonfirmasiCount }})
                        </button>
                        <button type="button" @click="filterStatus = 'berjalan'"
                            :class="filterStatus === 'berjalan' ? 'bg-blue-600 text-white' :
                                'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1.5 rounded-xl transition">
                            Berjalan ({{ $berjalanCount }})
                        </button>
                        <button type="button" @click="filterStatus = 'selesai'"
                            :class="filterStatus === 'selesai' ? 'bg-emerald-600 text-white' :
                                'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1.5 rounded-xl transition">
                            Selesai ({{ $selesaiCount }})
                        </button>
                    </div>
                </div>

                @if ($titipJualCollection->isEmpty())
                    <!-- Empty State Murni saat Belum Ada Data Titip Jual -->
                    <div class="py-14 text-center text-xs text-gray-500">
                        <div class="text-4xl mb-2">🤝</div>
                        <p class="font-bold text-gray-800 text-sm">Belum Ada Nota Titip Jual B2B</p>
                        <p class="mt-1 max-w-md mx-auto">
                            Klik tombol <strong>"+ Input Stok Titipan Baru"</strong> di atas untuk mencatat penyetoran
                            keripik ke warung mitra dan menerbitkan kode QR verifikasi.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr
                                    class="text-[11px] font-extrabold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                    <th class="py-3 px-3">Kode Nota &amp; Tanggal</th>
                                    <th class="py-3 px-3">Warung Mitra</th>
                                    <th class="py-3 px-3">Rincian Stok Titipan</th>
                                    <th class="py-3 px-3">Setoran Owner</th>
                                    <th class="py-3 px-3">Komisi Mitra</th>
                                    <th class="py-3 px-3">Status Nota</th>
                                    <th class="py-3 px-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 font-medium text-gray-700">
                                @foreach ($titipJualCollection as $nota)
                                    @php
                                        $kodeLower = strtolower($nota->kode_nota ?? '');
                                        $tokoLower = strtolower($nota->tokoMitra?->nama_toko ?? 'mitra warung');
                                        $details = $nota->detailTitipJual ?? [];
                                    @endphp
                                    <tr class="hover:bg-gray-50/70 transition"
                                        x-show="matchRow('{{ $nota->status_nota }}', '{{ $kodeLower }} {{ $tokoLower }}')">
                                        <td class="py-3.5 px-3 align-top">
                                            <span
                                                class="font-black text-gray-900 block text-xs">#{{ $nota->kode_nota }}</span>
                                            <span
                                                class="text-[10px] text-gray-400">{{ $nota->created_at ? $nota->created_at->format('d M Y, H:i') . ' WIB' : '-' }}</span>
                                        </td>

                                        <td class="py-3.5 px-3 align-top">
                                            <span
                                                class="font-extrabold text-gray-900 block">{{ $nota->tokoMitra?->nama_toko ?? 'Warung Mitra' }}</span>
                                            <span class="text-[10px] text-gray-500 block max-w-[180px] truncate"
                                                title="{{ $nota->tokoMitra?->alamat ?? '' }}">
                                                📍 {{ $nota->tokoMitra?->alamat ?? '-' }}
                                            </span>
                                        </td>

                                        <td class="py-3.5 px-3 align-top">
                                            @forelse ($details as $item)
                                                <div class="text-[11px] text-gray-800 mb-0.5">
                                                    • {{ $item->produk?->nama_produk ?? 'Varian Keripik' }}:
                                                    <strong>{{ $item->stok_awal }} bks</strong>
                                                    @if ($nota->status_nota === 'selesai')
                                                        <span class="text-[10px] text-emerald-700 font-semibold">
                                                            (Laku {{ $item->stok_terjual }}, Sisa
                                                            {{ $item->stok_sisa }}, Retur {{ $item->stok_retur }})
                                                        </span>
                                                    @endif
                                                </div>
                                            @empty
                                                <span class="text-[11px] text-gray-400">-</span>
                                            @endforelse
                                        </td>

                                        <td class="py-3.5 px-3 align-top font-extrabold text-gray-950">
                                            Rp {{ number_format($nota->total_setoran_owner ?? 0, 0, ',', '.') }}
                                        </td>

                                        <td class="py-3.5 px-3 align-top font-bold text-emerald-700">
                                            Rp {{ number_format($nota->total_komisi_mitra ?? 0, 0, ',', '.') }}
                                        </td>

                                        <td class="py-3.5 px-3 align-top">
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                                {{ $nota->status_nota === 'selesai' ? 'bg-emerald-100 text-emerald-800' : (in_array($nota->status_nota, ['berjalan', 'aktif', 'dikonfirmasi']) ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                                                {{ str_replace('_', ' ', $nota->status_nota) }}
                                            </span>
                                        </td>

                                        <td class="py-3.5 px-3 align-top text-right space-x-1 whitespace-nowrap">
                                            <!-- Tombol Tampilkan QR Penyerahan -->
                                            <button type="button"
                                                @click="openQrModal('{{ $nota->kode_nota }}', '{{ addslashes($nota->tokoMitra?->nama_toko ?? 'Warung Mitra') }}', '{{ $nota->qr_code_url ?? '' }}')"
                                                class="px-2.5 py-1.5 rounded-lg bg-gray-900 hover:bg-gray-800 text-white font-bold text-[10px] transition">
                                                QR Nota
                                            </button>

                                            <!-- Tombol Pengecekan Berkala (Sisa Stok & Retur) -->
                                            @if ($nota->status_nota !== 'selesai')
                                                <button type="button"
                                                    @click="openCheckStockModal({{ json_encode($nota) }})"
                                                    class="px-2.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold text-[10px] transition">
                                                    Cek Sisa &amp; Retur
                                                </button>
                                            @endif

                                            <!-- Tombol Cetak Bon Digital PDF -->
                                            <a href="{{ Route::has('owner.titip-jual.pdf') ? route('owner.titip-jual.pdf', $nota->id_titip_jual) : url('/owner/titip-jual/' . $nota->id_titip_jual . '/pdf') }}"
                                                target="_blank"
                                                class="inline-block px-2.5 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-950 font-bold text-[10px] transition">
                                                Bon PDF
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </main>
    </div>

    <!-- MODAL 1: INPUT STOK TITIPAN BARU (MULTI-ITEM) -->
    <div x-cloak x-show="openModalCreate" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-xs transition-opacity" @click="openModalCreate = false">
        </div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-lg bg-white rounded-3xl p-6 shadow-2xl border border-gray-100 z-10">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                    <div>
                        <h3 class="font-extrabold text-base text-gray-900">Input Stok Titipan Baru (B2B)</h3>
                        <p class="text-[11px] text-gray-500">Pilih warung mitra dan daftar keripik yang disetorkan.</p>
                    </div>
                    <button type="button" @click="openModalCreate = false"
                        class="text-gray-400 hover:text-gray-600 p-1">✕</button>
                </div>

                <form
                    action="{{ Route::has('owner.titip-jual.store') ? route('owner.titip-jual.store') : url('/owner/titip-jual') }}"
                    method="POST" class="space-y-4 text-xs">
                    @csrf

                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Pilih Warung Mitra Tujuan</label>
                        <select name="id_toko_mitra" required
                            class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:ring-2 focus:ring-[#F1BC36]">
                            <option value="" disabled selected>-- Pilih Toko / Warung Mitra --</option>
                            @foreach ($mitraCollection as $mitra)
                                <option value="{{ $mitra->id_toko_mitra }}">
                                    {{ $mitra->nama_toko }} — {{ $mitra->alamat }}
                                </option>
                            @endforeach
                        </select>
                        @if ($mitraCollection->isEmpty())
                            <p class="text-[10px] text-amber-700 mt-1">
                                Belum ada warung mitra terdaftar di database.
                            </p>
                        @endif
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="font-bold text-gray-700">Daftar Varian Keripik yang Dititipkan</label>
                            <button type="button" @click="addItemRow()"
                                class="px-2.5 py-1 rounded-lg bg-gray-900 text-white font-bold text-[10px] hover:bg-gray-800 transition">
                                + Tambah Baris Varian
                            </button>
                        </div>

                        <div class="space-y-2.5 max-h-64 overflow-y-auto pr-1">
                            <template x-for="(row, index) in createItems" :key="index">
                                <div
                                    class="grid grid-cols-12 gap-2 items-center p-2.5 rounded-2xl bg-gray-50 border border-gray-200">
                                    <div class="col-span-7">
                                        <select :name="'items[' + index + '][id_produk]'" x-model="row.id_produk"
                                            required
                                            class="w-full text-xs rounded-xl border border-gray-200 bg-white p-2 focus:ring-2 focus:ring-[#F1BC36]">
                                            <option value="" disabled selected>-- Pilih Varian --</option>
                                            @foreach ($produkCollection as $prod)
                                                <option value="{{ $prod->id_produk }}">
                                                    {{ $prod->nama_produk }} (Stok: {{ $prod->stok_gudang }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-span-4">
                                        <input type="number" :name="'items[' + index + '][stok_awal]'"
                                            x-model="row.stok_awal" min="1" required placeholder="Jml (bks)"
                                            class="w-full text-xs rounded-xl border border-gray-200 bg-white p-2 focus:ring-2 focus:ring-[#F1BC36]">
                                    </div>
                                    <div class="col-span-1 text-right">
                                        <button type="button" @click="removeItemRow(index)"
                                            x-show="createItems.length > 1"
                                            class="p-1.5 rounded-lg text-red-500 hover:bg-red-100 font-bold">
                                            ✕
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-2">
                        <button type="button" @click="openModalCreate = false"
                            class="px-4 py-2 bg-gray-100 rounded-xl font-bold text-gray-600">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-bold rounded-xl shadow-xs">
                            Terbitkan Nota &amp; QR
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 2: PENGECEKAN BERKALA (INPUT SISA STOK & RETUR) -->
    <div x-cloak x-show="openModalCheckStock" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-xs transition-opacity"
            @click="openModalCheckStock = false"></div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-xl bg-white rounded-3xl p-6 shadow-2xl border border-gray-100 z-10">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                    <div>
                        <h3 class="font-extrabold text-base text-gray-900">Pengecekan Berkala Sisa Stok &amp; Retur
                        </h3>
                        <p class="text-[11px] text-gray-500">
                            Nota <strong class="text-gray-900" x-text="'#' + activeCheckNota.kode_nota"></strong> —
                            <span x-text="activeCheckNota.nama_toko"></span>
                        </p>
                    </div>
                    <button type="button" @click="openModalCheckStock = false"
                        class="text-gray-400 hover:text-gray-600 p-1">✕</button>
                </div>

                <form :action="'/owner/titip-jual/' + activeCheckNota.id_titip_jual + '/cek-stok'" method="POST"
                    class="space-y-4 text-xs">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-3 max-h-80 overflow-y-auto pr-1">
                        <template x-for="(item, idx) in activeCheckNota.items" :key="idx">
                            <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-200">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-extrabold text-gray-900" x-text="item.nama_produk"></span>
                                    <span class="text-[11px] font-bold text-gray-500">
                                        Titipan Awal: <strong class="text-gray-900"
                                            x-text="item.stok_awal + ' bks'"></strong>
                                    </span>
                                </div>

                                <input type="hidden" :name="'items[' + idx + '][id_detail_titip_jual]'"
                                    :value="item.id_detail_titip_jual">

                                <div class="grid grid-cols-3 gap-2.5">
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-600 mb-1">Stok Sisa di
                                            Warung</label>
                                        <input type="number" :name="'items[' + idx + '][stok_sisa]'"
                                            x-model.number="item.stok_sisa" min="0" :max="item.stok_awal"
                                            required
                                            class="w-full text-xs rounded-xl border border-gray-200 bg-white p-2 focus:ring-2 focus:ring-[#F1BC36]">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-600 mb-1">Stok Retur /
                                            Rusak</label>
                                        <input type="number" :name="'items[' + idx + '][stok_retur]'"
                                            x-model.number="item.stok_retur" min="0" :max="item.stok_awal"
                                            required
                                            class="w-full text-xs rounded-xl border border-gray-200 bg-white p-2 focus:ring-2 focus:ring-[#F1BC36]">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-emerald-700 mb-1">Terjual
                                            (Otomatis)</label>
                                        <div class="w-full text-xs rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 font-black p-2"
                                            x-text="Math.max(0, item.stok_awal - (item.stok_sisa || 0) - (item.stok_retur || 0)) + ' bks'">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-2">
                        <button type="button" @click="openModalCheckStock = false"
                            class="px-4 py-2 bg-gray-100 rounded-xl font-bold text-gray-600">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-bold rounded-xl shadow-xs">
                            Hitung Bagi Hasil &amp; Selesaikan Nota
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 3: TAMPILKAN QR CODE VERIFIKASI MITRA -->
    <div x-cloak x-show="openModalQr" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-xs transition-opacity" @click="openModalQr = false"></div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div
                class="relative w-full max-w-sm bg-white rounded-3xl p-6 shadow-2xl border border-gray-100 z-10 text-center">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4 text-left">
                    <div>
                        <h3 class="font-extrabold text-base text-gray-900">QR Penyerahan Barang</h3>
                        <p class="text-[11px] text-gray-500" x-text="activeQr.nama_toko"></p>
                    </div>
                    <button type="button" @click="openModalQr = false"
                        class="text-gray-400 hover:text-gray-600 p-1">✕</button>
                </div>

                <div
                    class="p-5 rounded-2xl bg-[#F1F1F1] border border-gray-200 flex flex-col items-center justify-center mb-4">
                    <template x-if="activeQr.qr_url">
                        <img :src="activeQr.qr_url" alt="QR Code Nota" class="w-48 h-48 object-contain">
                    </template>
                    <template x-if="!activeQr.qr_url">
                        <div
                            class="w-48 h-48 rounded-2xl bg-white border-2 border-dashed border-gray-300 flex flex-col items-center justify-center p-4">
                            <span class="text-4xl mb-2">📱</span>
                            <span class="text-[11px] font-bold text-gray-700">Kode Verifikasi Nota</span>
                            <span class="text-xs font-black text-gray-950 mt-1"
                                x-text="'#' + activeQr.kode_nota"></span>
                        </div>
                    </template>
                </div>

                <p class="text-xs text-gray-600 mb-4 leading-relaxed">
                    Tunjukkan kode QR <strong class="text-gray-950" x-text="'#' + activeQr.kode_nota"></strong> kepada
                    pemilik warung mitra untuk dipindai sebagai bukti serah terima barang titipan.
                </p>

                <button type="button" @click="openModalQr = false"
                    class="w-full py-2.5 bg-gray-950 hover:bg-gray-800 text-white font-bold text-xs rounded-xl transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        function titipJualB2BUI() {
            return {
                mobileMenuOpen: false,
                filterStatus: 'semua',
                searchQuery: '',
                openModalCreate: false,
                openModalCheckStock: false,
                openModalQr: false,
                createItems: [{
                    id_produk: '',
                    stok_awal: ''
                }],
                activeCheckNota: {
                    id_titip_jual: '',
                    kode_nota: '',
                    nama_toko: '',
                    items: []
                },
                activeQr: {
                    kode_nota: '',
                    nama_toko: '',
                    qr_url: ''
                },

                matchRow(status, searchableText) {
                    const statusMatch = this.filterStatus === 'semua' || status === this.filterStatus;
                    const query = this.searchQuery.trim().toLowerCase();
                    const textMatch = query === '' || searchableText.includes(query);
                    return statusMatch && textMatch;
                },

                openCreateModal() {
                    this.createItems = [{
                        id_produk: '',
                        stok_awal: ''
                    }];
                    this.openModalCreate = true;
                },

                addItemRow() {
                    this.createItems.push({
                        id_produk: '',
                        stok_awal: ''
                    });
                },

                removeItemRow(index) {
                    if (this.createItems.length > 1) {
                        this.createItems.splice(index, 1);
                    }
                },

                openCheckStockModal(nota) {
                    const details = nota.detail_titip_jual || [];
                    this.activeCheckNota = {
                        id_titip_jual: nota.id_titip_jual,
                        kode_nota: nota.kode_nota,
                        nama_toko: nota.toko_mitra ? nota.toko_mitra.nama_toko : 'Warung Mitra',
                        items: details.map(d => ({
                            id_detail_titip_jual: d.id_detail_titip_jual,
                            nama_produk: d.produk ? d.produk.nama_produk : 'Varian Keripik',
                            stok_awal: d.stok_awal,
                            stok_sisa: d.stok_sisa || 0,
                            stok_retur: d.stok_retur || 0
                        }))
                    };
                    this.openModalCheckStock = true;
                },

                openQrModal(kodeNota, namaToko, qrUrl) {
                    this.activeQr = {
                        kode_nota: kodeNota,
                        nama_toko: namaToko,
                        qr_url: qrUrl
                    };
                    this.openModalQr = true;
                }
            };
        }
    </script>
</body>

</html>
