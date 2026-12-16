<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Dashboard Konsinyasi Mitra | Restu Bunda Snack</title>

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
    $riwayatCollection = collect($daftarTitipJual ?? []);
    $notaMenungguList = $riwayatCollection->where('status_nota', 'menunggu_konfirmasi')->values();

    $notaBerjalan =
        $notaAktif ??
        ($riwayatCollection->whereIn('status_nota', ['berjalan', 'aktif', 'dikonfirmasi'])->first() ??
            $riwayatCollection->first());

    $detailAktif = collect($notaBerjalan?->detailTitipJual ?? []);

    $totalStokAwal = $detailAktif->sum('stok_awal');
    $totalSisaStok = $detailAktif->sum(function ($item) use ($notaBerjalan) {
        if ($notaBerjalan && $notaBerjalan->status_nota === 'selesai') {
            return $item->stok_sisa ?? 0;
        }
        return $item->stok_sisa ?? ($item->stok_awal ?? 0);
    });
    $totalTerjual = $detailAktif->sum('stok_terjual');
    $totalSetoranWajib = $notaBerjalan->total_setoran_owner ?? 0;
    $totalKomisiWarung = $notaBerjalan->total_komisi_mitra ?? 0;

    $akumulasiSetoranSelesai = $riwayatCollection->where('status_nota', 'selesai')->sum('total_setoran_owner');
    $akumulasiKomisiSelesai = $riwayatCollection->where('status_nota', 'selesai')->sum('total_komisi_mitra');
@endphp

<body class="bg-[#F1F1F1] text-gray-800 antialiased selection:bg-[#F1BC36] selection:text-black min-h-screen"
    x-data="mitraDashboardUI()">

    <div class="flex flex-col lg:flex-row min-h-screen lg:h-screen lg:overflow-hidden">

        <!-- SIDEBAR MITRA WARUNG -->
        <aside
            class="w-full lg:w-72 bg-white text-gray-950 flex flex-col justify-between shrink-0 shadow-lg lg:h-screen sticky top-0 z-30">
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
                        Portal Mitra Warung
                    </p>

                    <a href="{{ Route::has('mitra.dashboard-mitra') ? route('mitra.dashboard-mitra') : (Route::has('mitra.dashboard') ? route('mitra.dashboard') : url('/mitra/dashboard-mitra')) }}"
                        class="w-full flex items-center justify-between px-3.5 py-2 rounded-2xl text-xs bg-gray-950 text-white font-bold shadow-md transition">
                        <div class="flex items-center gap-3">
                            <span class="text-base">🏪</span>
                            <span>Dashboard Konsinyasi</span>
                        </div>
                        @if ($notaMenungguList->count() > 0)
                            <span
                                class="text-[10px] px-2 py-0.5 rounded-full font-black bg-[#F1BC36] text-black animate-pulse">
                                {{ $notaMenungguList->count() }} Baru
                            </span>
                        @endif
                    </a>

                    <button type="button" @click="openScanModal()"
                        class="w-full flex items-center gap-3 px-3.5 py-2 rounded-2xl text-xs text-gray-950 hover:bg-black/10 font-semibold transition text-left">
                        <span class="text-base">📷</span>
                        <span>Scan QR Barang Masuk</span>
                    </button>

                    <a href="#riwayat-konsinyasi"
                        class="w-full flex items-center justify-between px-3.5 py-2 rounded-2xl text-xs text-gray-950 hover:bg-black/10 font-semibold transition">
                        <div class="flex items-center gap-3">
                            <span class="text-base">🧾</span>
                            <span>Riwayat Nota &amp; Bon PDF</span>
                        </div>
                        <span class="text-[10px] px-2 py-0.5 rounded-full font-extrabold bg-black/15 text-black">
                            {{ $riwayatCollection->count() }}
                        </span>
                    </a>

                    <div class="pt-2.5 mt-2.5 border-t border-black/10 space-y-1">
                        <p class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-black/50 mb-1">
                            Pintasan Akun
                        </p>
                        <a href="{{ route('katalog') }}" target="_blank"
                            class="flex items-center gap-3 px-3.5 py-2 rounded-2xl text-xs font-semibold text-gray-950 hover:bg-black/10 transition">
                            <span class="text-base">🛍️</span>
                            <span>Lihat Katalog Harga Mitra →</span>
                        </a>
                        @if (Route::has('profile.edit'))
                            <a href="{{ route('profile.edit') }}"
                                class="flex items-center gap-3 px-3.5 py-2 rounded-2xl text-xs font-semibold text-gray-950 hover:bg-black/10 transition">
                                <span class="text-base">⚙️</span>
                                <span>Pengaturan Profil Akun</span>
                            </a>
                        @endif
                    </div>
                </nav>
            </div>

            <!-- Profile & Logout -->
            <div class="p-3 border-t border-black/10" :class="mobileMenuOpen ? 'block' : 'hidden lg:block'">
                <div class="flex items-center justify-between gap-2 p-2.5 rounded-2xl bg-black/10">
                    <div class="flex items-center gap-2.5 overflow-hidden">
                        <div
                            class="w-8 h-8 rounded-xl bg-gray-950 text-[#F1BC36] flex items-center justify-center font-bold text-xs shrink-0">
                            {{ Auth::check() ? strtoupper(substr(Auth::user()->nama_lengkap ?? Auth::user()->name, 0, 1)) : 'M' }}
                        </div>
                        <div class="overflow-hidden">
                            <p class="text-xs font-extrabold text-gray-950 truncate leading-tight">
                                {{ Auth::check() ? Auth::user()->nama_lengkap ?? Auth::user()->name : 'Mitra Warung' }}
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
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div>
                    <div class="flex items-center gap-2 text-xs text-gray-500 font-medium mb-1">
                        <span>Portal Mitra B2B</span>
                        <span>›</span>
                        <span class="text-amber-800 font-semibold">Rekap Konsinyasi Warung</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                        Dashboard Titip Jual Mitra
                    </h1>
                </div>

                <div class="flex items-center gap-2.5">
                    <span
                        class="px-3 py-1.5 rounded-xl bg-white border border-gray-200 text-xs font-extrabold text-gray-900 shadow-2xs">
                        🤝 Mitra Resmi Restu Bunda
                    </span>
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
                    <p class="font-bold mb-1">Terjadi kesalahan pada verifikasi konsinyasi:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-gray-700">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- PERINGATAN JIKA AKUN MITRA BELUM DITAUTKAN KE TOKO OLEH OWNER -->
            @if (empty($tokoMitra))
                <div
                    class="mb-8 p-5 rounded-3xl bg-amber-50 border border-amber-300 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-2xs">
                    <div class="flex items-start gap-3.5">
                        <span
                            class="w-10 h-10 rounded-2xl bg-[#F1BC36] text-gray-950 font-black flex items-center justify-center text-lg shrink-0">
                            ⏳
                        </span>
                        <div>
                            <h2 class="text-sm font-extrabold text-gray-950">
                                Akun Mitra Menunggu Penautan Profil Warung
                            </h2>
                            <p class="text-xs text-gray-700 mt-1 leading-relaxed max-w-2xl">
                                Akun Anda sudah terdaftar dengan hak akses <strong>Mitra</strong>. Admin Restu Bunda
                                Snack sedang menautkan akun ini ke data lokasi warung Anda agar nota titip jual dan
                                kode QR pengiriman dapat muncul otomatis di halaman ini.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- NOTIFIKASI BARANG TITIPAN BARU MENUNGGU KONFIRMASI QR -->
            @if ($notaMenungguList->isNotEmpty())
                <div
                    class="mb-8 p-5 rounded-3xl bg-gray-950 text-white flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-md">
                    <div class="flex items-start gap-3.5">
                        <span
                            class="w-10 h-10 rounded-2xl bg-[#F1BC36] text-gray-950 font-black flex items-center justify-center text-lg shrink-0">
                            📦
                        </span>
                        <div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-[#F1BC36] text-gray-950">
                                    Kiriman Baru
                                </span>
                                <h2 class="text-sm font-extrabold">
                                    {{ $notaMenungguList->count() }} Nota Titipan Menunggu Konfirmasi Penerimaan
                                </h2>
                            </div>
                            <p class="text-xs text-gray-300 mt-1">
                                Pindai kode QR dari tim pengantar Restu Bunda Snack atau masukkan kode nota untuk
                                mengonfirmasi barang masuk ke etalase warung Anda.
                            </p>
                        </div>
                    </div>

                    <button type="button" @click="openScanModal('{{ $notaMenungguList->first()->kode_nota }}')"
                        class="px-4 py-2.5 rounded-xl bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-extrabold text-xs transition shrink-0 self-start md:self-auto">
                        📷 Scan / Konfirmasi Sekarang
                    </button>
                </div>
            @endif

            <!-- 1. KARTU IDENTITAS WARUNG & AKSI CEPAT -->
            <div class="bg-white rounded-3xl p-6 border border-gray-200/90 shadow-sm mb-8">
                <div
                    class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 pb-5 border-b border-gray-100">
                    <div class="flex items-start gap-4">
                        <div
                            class="w-12 h-12 rounded-2xl bg-[#F1BC36]/25 border border-[#F1BC36] text-gray-950 flex items-center justify-center text-2xl shrink-0">
                            🏬
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <span
                                    class="px-2.5 py-0.5 rounded-lg bg-gray-100 text-gray-700 text-[10px] font-extrabold tracking-wider uppercase">
                                    {{ !empty($tokoMitra) ? 'ID MITRA: #MT-' . str_pad($tokoMitra->id_toko_mitra, 3, '0', STR_PAD_LEFT) : 'PROFIL WARUNG BELUM TERTAUT' }}
                                </span>
                                @if ($notaBerjalan)
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase
                                        {{ $notaBerjalan->status_nota === 'selesai' ? 'bg-emerald-100 text-emerald-800' : ($notaBerjalan->status_nota === 'menunggu_konfirmasi' ? 'bg-amber-100 text-amber-900' : 'bg-blue-100 text-blue-800') }}">
                                        Nota #{{ $notaBerjalan->kode_nota }} •
                                        {{ str_replace('_', ' ', $notaBerjalan->status_nota) }}
                                    </span>
                                @endif
                            </div>

                            <h2 class="text-xl font-black text-gray-900">
                                {{ $tokoMitra->nama_toko ?? (Auth::check() ? Auth::user()->nama_lengkap : 'Warung Mitra') }}
                            </h2>
                            <p class="text-xs text-gray-500 mt-0.5">
                                📍
                                {{ $tokoMitra->alamat ?? 'Alamat warung akan tampil setelah profil ditautkan oleh Owner' }}
                                @if (Auth::check() && !empty(Auth::user()->no_hp))
                                    <span class="mx-1.5">•</span> 📞 {{ Auth::user()->no_hp }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Tombol Scan QR Code & Cetak Bon PDF -->
                    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                        <button type="button" @click="openScanModal()"
                            class="px-4 py-2.5 rounded-xl bg-white hover:bg-gray-50 text-gray-950 border border-gray-300 font-extrabold text-xs transition flex items-center gap-2 shadow-2xs">
                            <span>📷</span>
                            <span>Scan QR Code</span>
                        </button>

                        @if ($notaBerjalan)
                            <a href="{{ Route::has('mitra.titip-jual.pdf') ? route('mitra.titip-jual.pdf', $notaBerjalan->id_titip_jual) : url('/mitra/titip-jual/' . $notaBerjalan->id_titip_jual . '/pdf') }}"
                                target="_blank"
                                class="px-4 py-2.5 rounded-xl bg-gray-950 hover:bg-gray-800 text-white font-extrabold text-xs transition flex items-center gap-2 shadow-xs">
                                <span>📄</span>
                                <span>Cetak Bon PDF</span>
                            </a>
                        @else
                            <button type="button" disabled
                                class="px-4 py-2.5 rounded-xl bg-gray-200 text-gray-400 font-bold text-xs cursor-not-allowed flex items-center gap-2">
                                <span>📄</span>
                                <span>Cetak Bon PDF</span>
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Bar Info Periode Konsinyasi Aktif -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-4 text-xs">
                    <div class="p-3 rounded-2xl bg-[#F1F1F1]/70">
                        <span class="text-[10px] font-bold uppercase text-gray-400 block">Kode Nota Aktif</span>
                        <strong class="text-gray-900 font-extrabold mt-0.5 block">
                            {{ $notaBerjalan ? '#' . $notaBerjalan->kode_nota : '-' }}
                        </strong>
                    </div>
                    <div class="p-3 rounded-2xl bg-[#F1F1F1]/70">
                        <span class="text-[10px] font-bold uppercase text-gray-400 block">Tanggal Penyetoran</span>
                        <strong class="text-gray-900 font-extrabold mt-0.5 block">
                            {{ $notaBerjalan && $notaBerjalan->created_at ? $notaBerjalan->created_at->format('d M Y, H:i') . ' WIB' : '-' }}
                        </strong>
                    </div>
                    <div class="p-3 rounded-2xl bg-[#F1F1F1]/70">
                        <span class="text-[10px] font-bold uppercase text-gray-400 block">Status Rekonsiliasi</span>
                        <strong class="text-gray-900 font-extrabold mt-0.5 block uppercase">
                            {{ $notaBerjalan ? str_replace('_', ' ', $notaBerjalan->status_nota) : 'Belum Ada Nota' }}
                        </strong>
                    </div>
                    <div class="p-3 rounded-2xl bg-[#F1F1F1]/70">
                        <span class="text-[10px] font-bold uppercase text-gray-400 block">Akumulasi Komisi Lunas</span>
                        <strong class="text-emerald-700 font-extrabold mt-0.5 block">
                            Rp {{ number_format($akumulasiKomisiSelesai, 0, ',', '.') }}
                        </strong>
                    </div>
                </div>
            </div>

            <!-- 2. EMPAT KARTU METRIK KONSINYASI (STOK AWAL, SISA STOK, TERJUAL, SETORAN WAJIB) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                <!-- Card 1: Stok Awal -->
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Stok Awal
                                Titipan</span>
                            <span class="p-2 rounded-xl bg-amber-50 text-amber-700 text-base">📦</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            {{ number_format($totalStokAwal, 0, ',', '.') }} Bks
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Total Varian SKU</span>
                        <strong class="text-gray-900">{{ $detailAktif->count() }} Varian</strong>
                    </div>
                </div>

                <!-- Card 2: Sisa Stok -->
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Sisa Stok
                                Warung</span>
                            <span class="p-2 rounded-xl bg-blue-50 text-blue-700 text-base">🏷️</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            {{ number_format($totalSisaStok, 0, ',', '.') }} Bks
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Stok di Etalase</span>
                        <strong class="text-blue-700">Tercatat Sistem</strong>
                    </div>
                </div>

                <!-- Card 3: Item Terjual -->
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Item
                                Terjual</span>
                            <span class="p-2 rounded-xl bg-emerald-50 text-emerald-700 text-base">🔥</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            {{ number_format($totalTerjual, 0, ',', '.') }} Bks
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Komisi Nota Ini</span>
                        <strong class="text-emerald-700">Rp
                            {{ number_format($totalKomisiWarung, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <!-- Card 4: Total Setoran Wajib -->
                <div class="bg-white rounded-3xl p-5 border-2 border-gray-950 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-extrabold text-gray-900 uppercase tracking-wider">Total
                                Setoran
                                Wajib</span>
                            <span class="p-2 rounded-xl bg-[#F1BC36]/30 text-amber-900 text-base">💰</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-950 tracking-tight">
                            Rp {{ number_format($totalSetoranWajib, 0, ',', '.') }}
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Hak Setor Restu Bunda</span>
                        <strong class="text-gray-950">Konsinyasi</strong>
                    </div>
                </div>
            </div>

            <!-- 3. TABEL RINCIAN BARANG TITIPAN PER SKU (NOTA AKTIF) -->
            <div class="bg-white rounded-3xl p-6 border border-gray-200/90 shadow-sm mb-8">
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-gray-100 mb-5">
                    <div>
                        <h2 class="text-lg font-extrabold text-gray-900">
                            Rincian Stok Titipan per Varian (SKU)
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Perhitungan otomatis unit terjual, komisi keuntungan warung, dan kewajiban setoran ke Restu
                            Bunda Snack.
                        </p>
                    </div>

                    @if ($notaBerjalan)
                        <span
                            class="px-3 py-1 rounded-xl bg-[#F1BC36]/25 text-amber-950 font-extrabold text-xs self-start sm:self-auto">
                            Nota #{{ $notaBerjalan->kode_nota }}
                        </span>
                    @endif
                </div>

                @if ($detailAktif->isEmpty())
                    <div class="py-12 text-center text-xs text-gray-500">
                        <div class="text-4xl mb-2">🍪</div>
                        <p class="font-bold text-gray-800 text-sm">Belum Ada Rincian Stok Titipan Aktif</p>
                        <p class="mt-1 max-w-md mx-auto">
                            Setelah Admin Restu Bunda Snack menginput penyetoran stok ke warung Anda, rincian varian
                            keripik beserta komisi per bungkus akan tampil di tabel ini.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr
                                    class="text-[11px] font-extrabold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                    <th class="py-3 px-3">SKU &amp; Varian Keripik</th>
                                    <th class="py-3 px-3">Harga Jual / Setor</th>
                                    <th class="py-3 px-3 text-center">Stok Awal</th>
                                    <th class="py-3 px-3 text-center">Sisa Stok</th>
                                    <th class="py-3 px-3 text-center">Retur</th>
                                    <th class="py-3 px-3 text-center">Terjual</th>
                                    <th class="py-3 px-3 text-right">Komisi Warung</th>
                                    <th class="py-3 px-3 text-right">Subtotal Setoran</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 font-medium text-gray-700">
                                @foreach ($detailAktif as $item)
                                    @php
                                        $hargaSetor = $item->produk?->harga_setor ?? 0;
                                        $hargaRetail = $item->produk?->harga_retail ?? 0;
                                        $komisiPerUnit = $item->produk?->komisi_mitra ?? 0;
                                        $terjual = $item->stok_terjual ?? 0;
                                        $sisa =
                                            $notaBerjalan->status_nota === 'selesai'
                                                ? $item->stok_sisa ?? 0
                                                : $item->stok_sisa ?? $item->stok_awal;
                                        $retur = $item->stok_retur ?? 0;
                                        $subSetor = $terjual * $hargaSetor;
                                        $subKomisi = $terjual * $komisiPerUnit;
                                    @endphp
                                    <tr class="hover:bg-gray-50/70 transition">
                                        <td class="py-3.5 px-3">
                                            <span
                                                class="font-extrabold text-gray-900 text-sm block">{{ $item->produk?->nama_produk ?? 'Varian Keripik' }}</span>
                                            <span class="text-[10px] text-gray-400">
                                                SKU-#RB-{{ str_pad($item->id_produk, 3, '0', STR_PAD_LEFT) }}
                                            </span>
                                        </td>

                                        <td class="py-3.5 px-3">
                                            <span class="block text-gray-900 font-bold">
                                                Setor: Rp {{ number_format($hargaSetor, 0, ',', '.') }}
                                            </span>
                                            <span class="text-[10px] text-gray-500">
                                                Eceran: Rp {{ number_format($hargaRetail, 0, ',', '.') }} (Komisi Rp
                                                {{ number_format($komisiPerUnit, 0, ',', '.') }}/bks)
                                            </span>
                                        </td>

                                        <td class="py-3.5 px-3 text-center font-bold text-gray-900">
                                            {{ $item->stok_awal }} bks
                                        </td>

                                        <td class="py-3.5 px-3 text-center font-bold text-blue-700">
                                            {{ $sisa }} bks
                                        </td>

                                        <td class="py-3.5 px-3 text-center font-semibold text-gray-500">
                                            {{ $retur }} bks
                                        </td>

                                        <td class="py-3.5 px-3 text-center">
                                            <span
                                                class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 font-black">
                                                {{ $terjual }} bks
                                            </span>
                                        </td>

                                        <td class="py-3.5 px-3 text-right font-bold text-emerald-700">
                                            Rp {{ number_format($subKomisi, 0, ',', '.') }}
                                        </td>

                                        <td class="py-3.5 px-3 text-right font-black text-gray-950">
                                            Rp {{ number_format($subSetor, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- 4. RIWAYAT NOTA TITIP JUAL & CETAK BON PDF -->
            <div id="riwayat-konsinyasi" class="bg-white rounded-3xl p-6 border border-gray-200/90 shadow-sm">
                <div
                    class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-gray-100 mb-5">
                    <div>
                        <h2 class="text-lg font-extrabold text-gray-900">
                            Riwayat Nota Konsinyasi &amp; Bon Digital PDF
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Arsip seluruh transaksi titip jual warung Anda beserta unduhan nota digital resmi.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5 text-[11px] font-bold">
                        <button type="button" @click="filterStatus = 'semua'"
                            :class="filterStatus === 'semua' ? 'bg-gray-950 text-white' :
                                'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1.5 rounded-xl transition">
                            Semua ({{ $riwayatCollection->count() }})
                        </button>
                        <button type="button" @click="filterStatus = 'menunggu_konfirmasi'"
                            :class="filterStatus === 'menunggu_konfirmasi' ? 'bg-[#F1BC36] text-gray-950' :
                                'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1.5 rounded-xl transition">
                            Menunggu QR ({{ $notaMenungguList->count() }})
                        </button>
                        <button type="button" @click="filterStatus = 'berjalan'"
                            :class="filterStatus === 'berjalan' ? 'bg-blue-600 text-white' :
                                'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1.5 rounded-xl transition">
                            Berjalan
                        </button>
                        <button type="button" @click="filterStatus = 'selesai'"
                            :class="filterStatus === 'selesai' ? 'bg-emerald-600 text-white' :
                                'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1.5 rounded-xl transition">
                            Selesai
                        </button>
                    </div>
                </div>

                <div class="mb-5">
                    <input type="text" x-model="searchQuery"
                        placeholder="Cari berdasarkan kode nota (contoh: NOTA-...)..."
                        class="w-full text-xs rounded-xl border border-gray-200 bg-[#F1F1F1]/70 px-3.5 py-2.5 focus:bg-white focus:border-[#F1BC36] focus:ring-2 focus:ring-[#F1BC36]/30 outline-none transition">
                </div>

                @if ($riwayatCollection->isEmpty())
                    <div class="py-12 text-center text-xs text-gray-500">
                        <div class="text-4xl mb-2">🧾</div>
                        <p class="font-bold text-gray-800 text-sm">Belum Ada Riwayat Nota Titip Jual</p>
                        <p class="mt-1">Semua nota pengiriman stok dan bukti pelunasan konsinyasi akan tersimpan di
                            sini.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr
                                    class="text-[11px] font-extrabold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                    <th class="py-3 px-3">Kode Nota</th>
                                    <th class="py-3 px-3">Tanggal</th>
                                    <th class="py-3 px-3">Total Setoran</th>
                                    <th class="py-3 px-3">Komisi Warung</th>
                                    <th class="py-3 px-3">Status</th>
                                    <th class="py-3 px-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 font-medium text-gray-700">
                                @foreach ($riwayatCollection as $nota)
                                    @php
                                        $kodeLower = strtolower($nota->kode_nota ?? '');
                                    @endphp
                                    <tr class="hover:bg-gray-50/70 transition"
                                        x-show="matchRow('{{ $nota->status_nota }}', '{{ $kodeLower }}')">
                                        <td class="py-3.5 px-3 font-black text-gray-900">
                                            #{{ $nota->kode_nota }}
                                        </td>
                                        <td class="py-3.5 px-3 text-gray-500">
                                            {{ $nota->created_at ? $nota->created_at->format('d M Y, H:i') . ' WIB' : '-' }}
                                        </td>
                                        <td class="py-3.5 px-3 font-extrabold text-gray-950">
                                            Rp {{ number_format($nota->total_setoran_owner ?? 0, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3.5 px-3 font-bold text-emerald-700">
                                            Rp {{ number_format($nota->total_komisi_mitra ?? 0, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3.5 px-3">
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                                {{ $nota->status_nota === 'selesai' ? 'bg-emerald-100 text-emerald-800' : (in_array($nota->status_nota, ['berjalan', 'aktif', 'dikonfirmasi']) ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                                                {{ str_replace('_', ' ', $nota->status_nota) }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-3 text-right space-x-1 whitespace-nowrap">
                                            @if ($nota->status_nota === 'menunggu_konfirmasi')
                                                <button type="button"
                                                    @click="openScanModal('{{ $nota->kode_nota }}')"
                                                    class="px-2.5 py-1.5 rounded-lg bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-bold text-[10px] transition">
                                                    Verifikasi QR
                                                </button>
                                            @endif

                                            <a href="{{ Route::has('mitra.titip-jual.pdf') ? route('mitra.titip-jual.pdf', $nota->id_titip_jual) : url('/mitra/titip-jual/' . $nota->id_titip_jual . '/pdf') }}"
                                                target="_blank"
                                                class="inline-block px-2.5 py-1.5 rounded-lg bg-gray-900 hover:bg-gray-800 text-white font-bold text-[10px] transition">
                                                Cetak Bon PDF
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

    <!-- MODAL SCAN QR CODE & KONFIRMASI PENERIMAAN BARANG MASUK -->
    <div x-cloak x-show="openModalScan" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-xs transition-opacity" @click="closeScanModal()"></div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-md bg-white rounded-3xl p-6 shadow-2xl border border-gray-100 z-10">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                    <div>
                        <h3 class="font-extrabold text-base text-gray-900">Scan QR &amp; Verifikasi Barang Masuk</h3>
                        <p class="text-[11px] text-gray-500">Konfirmasi penerimaan stok titipan dari Restu Bunda Snack.
                        </p>
                    </div>
                    <button type="button" @click="closeScanModal()"
                        class="text-gray-400 hover:text-gray-600 p-1">✕</button>
                </div>

                <!-- Area Kamera QR Scanner -->
                <div class="mb-4">
                    <div id="mitraQrReader"
                        class="w-full rounded-2xl overflow-hidden bg-gray-950 text-white border border-gray-200 min-h-[180px] flex flex-col items-center justify-center p-4 text-center">
                        <template x-if="!scannerActive">
                            <div>
                                <span class="text-3xl block mb-2">📷</span>
                                <p class="text-xs font-bold text-gray-200 mb-2">Pemindai Kamera QR Code</p>
                                <button type="button" @click="startQrScanner()"
                                    class="px-3.5 py-2 rounded-xl bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-extrabold text-xs transition">
                                    Aktifkan Kamera Scanner
                                </button>
                                <p x-show="scannerError" x-text="scannerError"
                                    class="text-[10px] text-red-400 mt-2 max-w-xs"></p>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Form Verifikasi Kode Nota -->
                <form
                    action="{{ Route::has('mitra.konfirmasi-qr') ? route('mitra.konfirmasi-qr') : url('/mitra/konfirmasi-qr') }}"
                    method="POST" class="space-y-3.5 text-xs">
                    @csrf

                    <div>
                        <label for="kode_nota_scan" class="block font-bold text-gray-700 mb-1">
                            Kode Nota Konsinyasi
                        </label>
                        <input type="text" id="kode_nota_scan" name="kode_nota" x-model="scanKodeNota" required
                            placeholder="Hasil scan QR atau ketik kode nota (contoh: NOTA-...)"
                            class="w-full text-xs rounded-xl border border-gray-200 bg-[#F1F1F1] px-3.5 py-2.5 font-bold text-gray-900 focus:bg-white focus:border-[#F1BC36] focus:ring-2 focus:ring-[#F1BC36]/30 outline-none transition">
                    </div>

                    @if ($notaMenungguList->isNotEmpty())
                        <div class="p-3 rounded-2xl bg-amber-50 border border-amber-200">
                            <span class="block text-[10px] font-extrabold uppercase text-amber-900 mb-1.5">
                                Nota Masuk yang Belum Dikonfirmasi:
                            </span>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($notaMenungguList as $pending)
                                    <button type="button" @click="scanKodeNota = '{{ $pending->kode_nota }}'"
                                        class="px-2.5 py-1 rounded-lg bg-white border border-amber-300 hover:bg-[#F1BC36] text-gray-950 font-extrabold text-[11px] transition">
                                        #{{ $pending->kode_nota }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-2">
                        <button type="button" @click="closeScanModal()"
                            class="px-4 py-2 bg-gray-100 rounded-xl font-bold text-gray-600">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-xs">
                            ✓ Konfirmasi Barang Diterima
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Library HTML5-QRCode untuk Scan Kamera -->
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

    <script>
        function mitraDashboardUI() {
            return {
                mobileMenuOpen: false,
                filterStatus: 'semua',
                searchQuery: '',
                openModalScan: false,
                scanKodeNota: '',
                scannerActive: false,
                scannerError: '',
                html5QrInstance: null,

                matchRow(status, searchableText) {
                    const statusMatch = this.filterStatus === 'semua' || status === this.filterStatus;
                    const query = this.searchQuery.trim().toLowerCase();
                    const textMatch = query === '' || searchableText.includes(query);
                    return statusMatch && textMatch;
                },

                openScanModal(defaultKode = '') {
                    this.scanKodeNota = defaultKode;
                    this.scannerError = '';
                    this.openModalScan = true;
                },

                async startQrScanner() {
                    if (typeof Html5Qrcode === 'undefined') {
                        this.scannerError = 'Modul kamera tidak tersedia, silakan masukkan kode nota secara manual.';
                        return;
                    }

                    try {
                        this.scannerError = '';
                        this.scannerActive = true;
                        this.html5QrInstance = new Html5Qrcode('mitraQrReader');

                        await this.html5QrInstance.start({
                                facingMode: 'environment'
                            }, {
                                fps: 10,
                                qrbox: {
                                    width: 200,
                                    height: 200
                                }
                            },
                            (decodedText) => {
                                const cleaned = decodedText.replace(/^#/, '').trim();
                                this.scanKodeNota = cleaned;
                                this.stopQrScanner();
                            },
                            () => {}
                        );
                    } catch (err) {
                        this.scannerActive = false;
                        this.scannerError =
                            'Izin kamera ditolak atau kamera tidak ditemukan. Silakan ketik/pilih kode nota di bawah.';
                    }
                },

                async stopQrScanner() {
                    if (this.html5QrInstance && this.scannerActive) {
                        try {
                            await this.html5QrInstance.stop();
                            this.html5QrInstance.clear();
                        } catch (e) {}
                    }
                    this.scannerActive = false;
                },

                closeScanModal() {
                    this.stopQrScanner();
                    this.openModalScan = false;
                }
            };
        }
    </script>
</body>

</html>
