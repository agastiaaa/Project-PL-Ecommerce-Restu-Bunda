<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Kelola Mitra &amp; Peta Sebaran | Restu Bunda Snack</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Leaflet.js CSS -->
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

        .leaflet-popup-content-wrapper {
            border-radius: 16px;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

@php
    $mitraCollection = collect($daftarMitra ?? []);
    $akunMitraCollection = collect($akunMitraTersedia ?? []);
    $terpetakanCount = $mitraCollection->filter(fn($m) => !is_null($m->latitude) && !is_null($m->longitude))->count();
    $notaAktifTotal = $mitraCollection->sum(fn($m) => $m->titip_jual_aktif_count ?? 0);

    $mitraMapPayload = $mitraCollection
        ->filter(fn($m) => !is_null($m->latitude) && !is_null($m->longitude))
        ->map(function ($m) {
            return [
                'id_toko_mitra' => $m->id_toko_mitra,
                'nama_toko' => $m->nama_toko,
                'pemilik' => $m->pengguna?->nama_lengkap ?? 'Pemilik Warung',
                'no_hp' => $m->pengguna?->no_hp ?? '-',
                'alamat' => $m->alamat,
                'latitude' => (float) $m->latitude,
                'longitude' => (float) $m->longitude,
            ];
        })
        ->values();
@endphp

<body class="bg-[#F1F1F1] text-gray-800 antialiased selection:bg-[#F1BC36] selection:text-black min-h-screen"
    x-data="kelolaMitraUI({{ $mitraMapPayload->toJson() }})">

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
                        class="w-full flex items-center justify-between px-3.5 py-2 rounded-2xl text-xs bg-gray-950 text-white font-bold shadow-md transition">
                        <div class="flex items-center gap-3">
                            <span class="text-base">🗺️</span>
                            <span>Kelola Mitra &amp; Peta</span>
                        </div>
                        <span class="text-[10px] px-2 py-0.5 rounded-full font-black bg-[#F1BC36] text-black">
                            {{ $mitraCollection->count() }}
                        </span>
                    </a>

                    <a href="{{ route('owner.laporan-keuangan') }}"
                        class="w-full flex items-center justify-between px-3.5 py-2 rounded-2xl text-xs text-gray-950 hover:bg-black/10 font-semibold transition">
                        <div class="flex items-center gap-3">
                            <span class="text-base">📑</span>
                            <span>Laporan Keuangan</span>
                        </div>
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

            <!-- Top Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <div class="flex items-center gap-2 text-xs text-gray-500 font-medium mb-1">
                        <span>Portal Pengelola</span>
                        <span>›</span>
                        <span class="text-amber-800 font-semibold">Kelola Mitra &amp; Peta Sebaran</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                        Jaringan Warung Mitra &amp; Peta Lokasi
                    </h1>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button" @click="openAddModal()"
                        class="px-4 py-2.5 rounded-xl bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-bold text-xs shadow-xs transition flex items-center gap-1.5">
                        <span>+ Tambah Warung Mitra</span>
                    </button>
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
                    <p class="font-bold mb-1">Terjadi kesalahan pada data warung mitra:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-gray-700">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 1. RINGKASAN METRIK JARINGAN MITRA -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Total Warung
                                Mitra</span>
                            <span class="p-2 rounded-xl bg-amber-50 text-amber-700 text-base">🏬</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            {{ $mitraCollection->count() }} Toko
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Status Kemitraan</span>
                        <strong class="text-amber-800">Aktif B2B</strong>
                    </div>
                </div>

                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Titik
                                Terpetakan</span>
                            <span class="p-2 rounded-xl bg-emerald-50 text-emerald-700 text-base">📍</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            {{ $terpetakanCount }} Titik
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Koordinat GPS</span>
                        <strong class="text-emerald-700">Leaflet Maps</strong>
                    </div>
                </div>

                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Akun Role
                                Mitra</span>
                            <span class="p-2 rounded-xl bg-blue-50 text-blue-700 text-base">👤</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            {{ $akunMitraCollection->count() }} Akun
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Siap Ditautkan</span>
                        <strong class="text-blue-700">User Mitra</strong>
                    </div>
                </div>

                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Wilayah
                                Distribusi</span>
                            <span class="p-2 rounded-xl bg-purple-50 text-purple-700 text-base">🧭</span>
                        </div>
                        <h2 class="text-xl font-black text-gray-900 tracking-tight">
                            Pekanbaru
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Nota Berjalan</span>
                        <strong class="text-purple-700">{{ $notaAktifTotal }} Nota</strong>
                    </div>
                </div>
            </div>

            <!-- 2. PETA INTERAKTIF SEBARAN MITRA (LEAFLET.JS) -->
            <div class="bg-white rounded-3xl p-6 border border-gray-200/90 shadow-sm mb-8">
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-gray-100 mb-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-lg font-extrabold text-gray-900">
                                Peta Sebaran Warung Mitra (Pekanbaru)
                            </h2>
                            <span
                                class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800">
                                Leaflet.js
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Klik penanda lokasi pada peta untuk melihat detail alamat warung, kontak pemilik, dan
                            pintasan navigasi rute pengiriman stok.
                        </p>
                    </div>

                    <div class="flex items-center gap-3 text-[11px] font-bold">
                        <span
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-900">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#F1BC36] border border-gray-900"></span>
                            Outlet Utama
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-50 text-blue-900">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                            Warung Mitra ({{ $terpetakanCount }})
                        </span>
                        <button type="button" @click="resetMapView()"
                            class="px-3 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-800 transition">
                            Reset Peta
                        </button>
                    </div>
                </div>

                <div class="relative rounded-2xl overflow-hidden border border-gray-200 z-10">
                    <div id="mitraMainMap" class="w-full h-80 sm:h-96 bg-gray-100"></div>
                </div>
            </div>

            <!-- 3. TABEL DATA WARUNG MITRA -->
            <div class="bg-white rounded-3xl p-6 border border-gray-200/90 shadow-sm">
                <div
                    class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-gray-100 mb-5">
                    <div>
                        <h2 class="text-lg font-extrabold text-gray-900">
                            Daftar Warung Mitra Terdaftar
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Kelola profil warung rekanan, akun pemilik mitra, serta koordinat titik pengantaran.
                        </p>
                    </div>

                    <div class="w-full md:w-80">
                        <input type="text" x-model="searchQuery"
                            placeholder="Cari nama warung, pemilik, atau alamat..."
                            class="w-full text-xs rounded-xl border border-gray-200 bg-[#F1F1F1]/70 px-3.5 py-2.5 focus:bg-white focus:border-[#F1BC36] focus:ring-2 focus:ring-[#F1BC36]/30 outline-none transition">
                    </div>
                </div>

                @if ($mitraCollection->isEmpty())
                    <div class="py-14 text-center text-xs text-gray-500">
                        <div class="text-4xl mb-2">🗺️</div>
                        <p class="font-bold text-gray-800 text-sm">Belum Ada Warung Mitra Terdaftar</p>
                        <p class="mt-1 max-w-md mx-auto">
                            Klik tombol <strong>"+ Tambah Warung Mitra"</strong> di kanan atas untuk mendaftarkan
                            warung rekanan dan menandai titik lokasinya di peta.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr
                                    class="text-[11px] font-extrabold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                    <th class="py-3 px-3">No</th>
                                    <th class="py-3 px-3">Nama Warung / Toko</th>
                                    <th class="py-3 px-3">Pemilik &amp; Kontak</th>
                                    <th class="py-3 px-3">Alamat Lengkap</th>
                                    <th class="py-3 px-3">Koordinat GPS</th>
                                    <th class="py-3 px-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 font-medium text-gray-700">
                                @foreach ($mitraCollection as $idx => $mitra)
                                    @php
                                        $searchText = strtolower(
                                            ($mitra->nama_toko ?? '') .
                                                ' ' .
                                                ($mitra->pengguna?->nama_lengkap ?? '') .
                                                ' ' .
                                                ($mitra->alamat ?? ''),
                                        );
                                        $hasCoords = !is_null($mitra->latitude) && !is_null($mitra->longitude);
                                    @endphp
                                    <tr class="hover:bg-gray-50/70 transition"
                                        x-show="matchRow('{{ addslashes($searchText) }}')">
                                        <td class="py-3.5 px-3 font-bold text-gray-400 align-top">{{ $idx + 1 }}
                                        </td>

                                        <td class="py-3.5 px-3 align-top">
                                            <span
                                                class="font-extrabold text-gray-900 text-sm block">{{ $mitra->nama_toko }}</span>
                                            <span class="text-[10px] text-gray-400">
                                                ID Mitra:
                                                #MT-{{ str_pad($mitra->id_toko_mitra, 3, '0', STR_PAD_LEFT) }}
                                            </span>
                                        </td>

                                        <td class="py-3.5 px-3 align-top">
                                            <span
                                                class="font-bold text-gray-900 block">{{ $mitra->pengguna?->nama_lengkap ?? 'Belum Ditautkan' }}</span>
                                            <span
                                                class="text-[11px] text-gray-500">{{ $mitra->pengguna?->no_hp ?? '-' }}</span>
                                        </td>

                                        <td class="py-3.5 px-3 align-top max-w-xs">
                                            <p class="text-xs text-gray-700 leading-relaxed">{{ $mitra->alamat }}</p>
                                        </td>

                                        <td class="py-3.5 px-3 align-top">
                                            @if ($hasCoords)
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold">
                                                    {{ number_format((float) $mitra->latitude, 5) }},
                                                    {{ number_format((float) $mitra->longitude, 5) }}
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-lg bg-gray-100 text-gray-500 text-[10px] font-bold">
                                                    Belum ditandai
                                                </span>
                                            @endif
                                        </td>

                                        <td class="py-3.5 px-3 align-top text-right space-x-1 whitespace-nowrap">
                                            @if ($hasCoords)
                                                <button type="button"
                                                    @click="focusMitraOnMap({{ (float) $mitra->latitude }}, {{ (float) $mitra->longitude }}, {{ $mitra->id_toko_mitra }})"
                                                    class="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-[11px] transition">
                                                    Fokus Peta
                                                </button>
                                            @endif

                                            <button type="button" @click="openEditModal({{ json_encode($mitra) }})"
                                                class="px-2.5 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold text-[11px] transition">
                                                Edit
                                            </button>

                                            <form
                                                action="{{ Route::has('owner.mitra.destroy') ? route('owner.mitra.destroy', $mitra->id_toko_mitra) : url('/owner/mitra/' . $mitra->id_toko_mitra) }}"
                                                method="POST" class="inline"
                                                onsubmit="return confirm('Yakin ingin menghapus warung mitra {{ addslashes($mitra->nama_toko) }}?')">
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

        </main>
    </div>

    <!-- MODAL 1: TAMBAH WARUNG MITRA BARU -->
    <div x-cloak x-show="openModalAdd" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-xs transition-opacity" @click="openModalAdd = false">
        </div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-lg bg-white rounded-3xl p-6 shadow-2xl border border-gray-100 z-10">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                    <div>
                        <h3 class="font-extrabold text-base text-gray-900">Tambah Warung Mitra Baru</h3>
                        <p class="text-[11px] text-gray-500">Klik pada peta mini untuk menentukan titik lokasi warung.
                        </p>
                    </div>
                    <button type="button" @click="openModalAdd = false"
                        class="text-gray-400 hover:text-gray-600 p-1">✕</button>
                </div>

                <form
                    action="{{ Route::has('owner.mitra.store') ? route('owner.mitra.store') : url('/owner/mitra') }}"
                    method="POST" class="space-y-3 text-xs">
                    @csrf

                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Akun Pemilik Mitra (Role Mitra)</label>
                        <select name="id_pengguna" required
                            class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:ring-2 focus:ring-[#F1BC36]">
                            <option value="" disabled selected>-- Pilih Akun Pengguna Mitra --</option>
                            @foreach ($akunMitraCollection as $akun)
                                <option value="{{ $akun->id_pengguna }}">
                                    {{ $akun->nama_lengkap }} ({{ $akun->email }})
                                </option>
                            @endforeach
                        </select>
                        @if ($akunMitraCollection->isEmpty())
                            <p class="text-[10px] text-amber-700 mt-1">
                                Belum ada akun terdaftar dengan role Mitra yang tersedia.
                            </p>
                        @endif
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Nama Warung / Toko Mitra</label>
                        <input type="text" name="nama_toko" required placeholder="Contoh: Warung Harian Berkah"
                            class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:ring-2 focus:ring-[#F1BC36]">
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Alamat Lengkap Warung</label>
                        <textarea name="alamat" rows="2" required placeholder="Jalan, kelurahan, dan patokan lokasi warung..."
                            class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:ring-2 focus:ring-[#F1BC36]"></textarea>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Tandai Titik Lokasi di Peta</label>
                        <div class="rounded-2xl overflow-hidden border border-gray-200 mb-2">
                            <div id="addMitraPickerMap" class="w-full h-48 bg-gray-100"></div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1">Latitude</label>
                                <input type="text" name="latitude" x-model="addForm.latitude" required
                                    placeholder="0.507100"
                                    class="w-full text-xs rounded-xl border border-gray-200 bg-gray-50 p-2 focus:ring-2 focus:ring-[#F1BC36]">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1">Longitude</label>
                                <input type="text" name="longitude" x-model="addForm.longitude" required
                                    placeholder="101.447800"
                                    class="w-full text-xs rounded-xl border border-gray-200 bg-gray-50 p-2 focus:ring-2 focus:ring-[#F1BC36]">
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-2">
                        <button type="button" @click="openModalAdd = false"
                            class="px-4 py-2 bg-gray-100 rounded-xl font-bold text-gray-600">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-bold rounded-xl shadow-xs">
                            Simpan Warung Mitra
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 2: EDIT DATA & LOKASI WARUNG MITRA -->
    <div x-cloak x-show="openModalEdit" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-xs transition-opacity" @click="openModalEdit = false">
        </div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-lg bg-white rounded-3xl p-6 shadow-2xl border border-gray-100 z-10">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                    <div>
                        <h3 class="font-extrabold text-base text-gray-900">Perbarui Data Warung Mitra</h3>
                        <p class="text-[11px] text-gray-500">Geser atau klik peta untuk memperbarui koordinat lokasi.
                        </p>
                    </div>
                    <button type="button" @click="openModalEdit = false"
                        class="text-gray-400 hover:text-gray-600 p-1">✕</button>
                </div>

                <form :action="'/owner/mitra/' + editForm.id_toko_mitra" method="POST" class="space-y-3 text-xs">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Nama Warung / Toko Mitra</label>
                        <input type="text" name="nama_toko" x-model="editForm.nama_toko" required
                            class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:ring-2 focus:ring-[#F1BC36]">
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Alamat Lengkap Warung</label>
                        <textarea name="alamat" rows="2" x-model="editForm.alamat" required
                            class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:ring-2 focus:ring-[#F1BC36]"></textarea>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Perbarui Titik Lokasi di Peta</label>
                        <div class="rounded-2xl overflow-hidden border border-gray-200 mb-2">
                            <div id="editMitraPickerMap" class="w-full h-48 bg-gray-100"></div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1">Latitude</label>
                                <input type="text" name="latitude" x-model="editForm.latitude" required
                                    class="w-full text-xs rounded-xl border border-gray-200 bg-gray-50 p-2 focus:ring-2 focus:ring-[#F1BC36]">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1">Longitude</label>
                                <input type="text" name="longitude" x-model="editForm.longitude" required
                                    class="w-full text-xs rounded-xl border border-gray-200 bg-gray-50 p-2 focus:ring-2 focus:ring-[#F1BC36]">
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-2">
                        <button type="button" @click="openModalEdit = false"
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

    <!-- Leaflet.js Script -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        function kelolaMitraUI(initialMitraList = []) {
            const pekanbaruCenter = [0.5071, 101.4478];

            return {
                mobileMenuOpen: false,
                searchQuery: '',
                openModalAdd: false,
                openModalEdit: false,
                mitraList: initialMitraList,
                mainMap: null,
                markersById: {},
                addPickerMap: null,
                addPickerMarker: null,
                editPickerMap: null,
                editPickerMarker: null,
                addForm: {
                    latitude: '0.507100',
                    longitude: '101.447800'
                },
                editForm: {
                    id_toko_mitra: '',
                    nama_toko: '',
                    alamat: '',
                    latitude: '',
                    longitude: ''
                },

                init() {
                    this.$nextTick(() => {
                        this.initMainMap();
                    });
                },

                createCustomPin(colorHex, labelText) {
                    return L.divIcon({
                        className: 'custom-mitra-pin',
                        html: `<div style="background:${colorHex};color:#111827;border:2px solid #111827;border-radius:9999px;padding:2px 8px;font-size:10px;font-weight:800;white-space:nowrap;box-shadow:0 4px 10px rgba(0,0,0,0.2);">${labelText}</div>`,
                        iconSize: [null, null],
                        iconAnchor: [20, 14]
                    });
                },

                initMainMap() {
                    const mapEl = document.getElementById('mitraMainMap');
                    if (!mapEl || typeof L === 'undefined') return;

                    this.mainMap = L.map('mitraMainMap').setView(pekanbaruCenter, 12);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap'
                    }).addTo(this.mainMap);

                    L.marker(pekanbaruCenter, {
                        icon: this.createCustomPin('#F1BC36', 'Outlet Utama')
                    }).addTo(this.mainMap).bindPopup(
                        `<div class="text-xs"><strong class="text-gray-900">Restu Bunda Snack (Pusat)</strong><br><span class="text-gray-500">Kota Pekanbaru, Riau</span></div>`
                    );

                    const bounds = [pekanbaruCenter];

                    this.mitraList.forEach((m) => {
                        const latLng = [m.latitude, m.longitude];
                        const marker = L.marker(latLng, {
                            icon: this.createCustomPin('#93C5FD', m.nama_toko)
                        }).addTo(this.mainMap);

                        marker.bindPopup(`
                            <div class="text-xs space-y-1">
                                <strong class="text-gray-900 block text-sm">${m.nama_toko}</strong>
                                <span class="text-gray-600 block">Pemilik: ${m.pemilik} (${m.no_hp})</span>
                                <span class="text-gray-500 block">${m.alamat}</span>
                                <a href="https://www.google.com/maps/search/?api=1&query=${m.latitude},${m.longitude}"
                                   target="_blank"
                                   class="inline-block mt-1 px-2.5 py-1 rounded-lg bg-[#F1BC36] text-gray-950 font-bold text-[10px]">
                                   Buka Google Maps →
                                </a>
                            </div>
                        `);

                        this.markersById[m.id_toko_mitra] = marker;
                        bounds.push(latLng);
                    });

                    if (bounds.length > 1) {
                        this.mainMap.fitBounds(bounds, {
                            padding: [40, 40],
                            maxZoom: 14
                        });
                    }
                },

                resetMapView() {
                    if (!this.mainMap) return;
                    this.mainMap.setView(pekanbaruCenter, 12);
                },

                focusMitraOnMap(lat, lng, idMitra) {
                    if (!this.mainMap) return;
                    document.getElementById('mitraMainMap').scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    this.mainMap.setView([lat, lng], 16);
                    if (this.markersById[idMitra]) {
                        this.markersById[idMitra].openPopup();
                    }
                },

                matchRow(searchableText) {
                    const query = this.searchQuery.trim().toLowerCase();
                    return query === '' || searchableText.includes(query);
                },

                openAddModal() {
                    this.addForm = {
                        latitude: '0.507100',
                        longitude: '101.447800'
                    };
                    this.openModalAdd = true;

                    this.$nextTick(() => {
                        setTimeout(() => {
                            if (!this.addPickerMap) {
                                this.addPickerMap = L.map('addMitraPickerMap').setView(pekanbaruCenter, 13);
                                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                    maxZoom: 19
                                }).addTo(this.addPickerMap);

                                this.addPickerMarker = L.marker(pekanbaruCenter, {
                                    draggable: true
                                }).addTo(this.addPickerMap);

                                this.addPickerMarker.on('dragend', (e) => {
                                    const pos = e.target.getLatLng();
                                    this.addForm.latitude = pos.lat.toFixed(6);
                                    this.addForm.longitude = pos.lng.toFixed(6);
                                });

                                this.addPickerMap.on('click', (e) => {
                                    this.addPickerMarker.setLatLng(e.latlng);
                                    this.addForm.latitude = e.latlng.lat.toFixed(6);
                                    this.addForm.longitude = e.latlng.lng.toFixed(6);
                                });
                            } else {
                                this.addPickerMap.setView(pekanbaruCenter, 13);
                                this.addPickerMarker.setLatLng(pekanbaruCenter);
                            }
                            this.addPickerMap.invalidateSize();
                        }, 150);
                    });
                },

                openEditModal(mitra) {
                    const lat = mitra.latitude ? parseFloat(mitra.latitude) : pekanbaruCenter[0];
                    const lng = mitra.longitude ? parseFloat(mitra.longitude) : pekanbaruCenter[1];

                    this.editForm = {
                        id_toko_mitra: mitra.id_toko_mitra,
                        nama_toko: mitra.nama_toko,
                        alamat: mitra.alamat,
                        latitude: lat.toFixed(6),
                        longitude: lng.toFixed(6)
                    };
                    this.openModalEdit = true;

                    this.$nextTick(() => {
                        setTimeout(() => {
                            const targetLatLng = [lat, lng];
                            if (!this.editPickerMap) {
                                this.editPickerMap = L.map('editMitraPickerMap').setView(targetLatLng, 15);
                                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                    maxZoom: 19
                                }).addTo(this.editPickerMap);

                                this.editPickerMarker = L.marker(targetLatLng, {
                                    draggable: true
                                }).addTo(this.editPickerMap);

                                this.editPickerMarker.on('dragend', (e) => {
                                    const pos = e.target.getLatLng();
                                    this.editForm.latitude = pos.lat.toFixed(6);
                                    this.editForm.longitude = pos.lng.toFixed(6);
                                });

                                this.editPickerMap.on('click', (e) => {
                                    this.editPickerMarker.setLatLng(e.latlng);
                                    this.editForm.latitude = e.latlng.lat.toFixed(6);
                                    this.editForm.longitude = e.latlng.lng.toFixed(6);
                                });
                            } else {
                                this.editPickerMap.setView(targetLatLng, 15);
                                this.editPickerMarker.setLatLng(targetLatLng);
                            }
                            this.editPickerMap.invalidateSize();
                        }, 150);
                    });
                }
            };
        }
    </script>
</body>

</html>
