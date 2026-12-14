<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Master Produk &amp; Stok | Restu Bunda Snack</title>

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
    x-data="masterProdukUI()">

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
                        class="w-full flex items-center justify-between px-3.5 py-2 rounded-2xl text-xs bg-gray-950 text-white font-bold shadow-md transition">
                        <div class="flex items-center gap-3">
                            <span class="text-base">📦</span>
                            <span>Master Produk &amp; Stok</span>
                        </div>
                        <span class="text-[10px] px-2 py-0.5 rounded-full font-extrabold bg-[#F1BC36] text-black">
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
                        <span class="text-amber-800 font-semibold">Master Produk &amp; Stok</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                        Master Produk &amp; Inventori Gudang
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

            <!-- Flash Notifications (Animated Alert Toast) -->
            @if (session('success'))
                <div x-data="{ showSuccessAlert: false }"
                    x-init="$nextTick(() => { showSuccessAlert = true }); setTimeout(() => showSuccessAlert = false, 4000)"
                    x-cloak x-show="showSuccessAlert"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-2 sm:translate-y-0 sm:translate-x-4 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0 scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 translate-x-4 scale-95"
                    class="fixed top-5 right-5 z-50 w-[calc(100%-2.5rem)] max-w-sm bg-white border border-gray-200 rounded-2xl p-4 shadow-xl flex items-start gap-3">
                    <span
                        class="w-8 h-8 rounded-xl bg-[#F1BC36]/20 border border-[#F1BC36]/40 text-emerald-600 font-black flex items-center justify-center text-sm shrink-0">✓</span>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-extrabold text-gray-900">Berhasil</p>
                        <p class="text-xs font-medium text-gray-600 mt-0.5 leading-relaxed">{{ session('success') }}</p>
                    </div>
                    <button type="button" @click="showSuccessAlert = false"
                        class="text-gray-400 hover:text-gray-700 text-xs font-bold p-1 shrink-0">✕</button>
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

            <!-- 1. RINGKASAN METRIK INVENTORI (Terikat langsung ke variabel Blade $daftarProduk) -->
            @php
                $produkCollection = collect($daftarProduk ?? []);
                $totalVarian = $produkCollection->count();
                $totalStokGudang = $produkCollection->sum('stok_gudang');
                $jumlahStokKritis = $produkCollection->where('stok_gudang', '<=', 20)->count();
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
                <!-- Card 1: Total Varian -->
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Total Varian
                                Produk</span>
                            <span class="p-2 rounded-xl bg-amber-50 text-amber-700 text-base">🏷️</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            {{ $totalVarian }} Varian
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Etalase Katalog</span>
                        <strong class="text-gray-900">Restu Bunda Snack</strong>
                    </div>
                </div>

                <!-- Card 2: Total Stok Fisik Gudang -->
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Total Stok
                                Gudang</span>
                            <span class="p-2 rounded-xl bg-blue-50 text-blue-700 text-base">📦</span>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
                            {{ number_format($totalStokGudang, 0, ',', '.') }} Bungkus
                        </h2>
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Kesiapan Distribusi</span>
                        <strong class="text-blue-700">B2C &amp; B2B</strong>
                    </div>
                </div>

                <!-- Card 3: Peringatan Stok Menipis -->
                <div
                    class="bg-white rounded-3xl p-5 border shadow-sm flex flex-col justify-between {{ $jumlahStokKritis > 0 ? 'border-red-300 bg-red-50/20' : 'border-gray-200/90' }}">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-red-700 uppercase tracking-wider">⚠️ Peringatan
                                Stok</span>
                            @if ($jumlahStokKritis > 0)
                                <span
                                    class="px-2 py-0.5 rounded-full text-[10px] font-black bg-red-600 text-white animate-pulse">
                                    KRITIS
                                </span>
                            @endif
                        </div>
                        @if ($jumlahStokKritis > 0)
                            <h2 class="text-xl font-black text-red-600 tracking-tight">
                                {{ $jumlahStokKritis }} Varian Menipis
                            </h2>
                        @else
                            <h2 class="text-xl font-black text-emerald-600 tracking-tight">
                                Stok Gudang Aman
                            </h2>
                        @endif
                    </div>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>Batas Aman Gudang</span>
                        <strong class="text-gray-800">&gt; 20 Bungkus</strong>
                    </div>
                </div>
            </div>

            <!-- 2. TABEL MASTER PRODUK & INVENTORI GUDANG -->
            <div class="bg-white rounded-3xl p-6 border border-gray-200/90 shadow-sm">
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-gray-100 mb-6">
                    <div>
                        <h2 class="text-lg font-extrabold text-gray-900">
                            Daftar Master Produk &amp; Stok
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Kelola foto kemasan, varian keripik, stok fisik gudang, harga retail konsumen, dan skema
                            harga titip jual mitra.
                        </p>
                    </div>
                    <button type="button" @click="openAddModal()"
                        class="px-4 py-2.5 bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-bold text-xs rounded-xl transition shadow-2xs flex items-center gap-1.5 self-start sm:self-auto">
                        <span>+ Tambah Produk Baru</span>
                    </button>
                </div>

                @if ($produkCollection->isEmpty())
                    <!-- Empty State Murni saat Database Belum Terisi -->
                    <div class="py-14 text-center text-xs text-gray-500">
                        <div class="text-4xl mb-2">📦</div>
                        <p class="font-bold text-gray-800 text-sm">Belum Ada Produk di Database</p>
                        <p class="mt-1 max-w-sm mx-auto">
                            Klik tombol <strong>"+ Tambah Produk Baru"</strong> di atas untuk memasukkan varian keripik
                            beserta foto kemasannya.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr
                                    class="text-[11px] font-extrabold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                    <th class="py-3 px-3">No</th>
                                    <th class="py-3 px-3">Foto</th>
                                    <th class="py-3 px-3">Nama Keripik</th>
                                    <th class="py-3 px-3">Harga Retail (B2C)</th>
                                    <th class="py-3 px-3">Harga Setor (B2B)</th>
                                    <th class="py-3 px-3">Komisi Mitra</th>
                                    <th class="py-3 px-3">Stok Gudang</th>
                                    <th class="py-3 px-3 text-center">Tayang Katalog</th>
                                    <th class="py-3 px-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 font-medium text-gray-700">
                                @foreach ($produkCollection as $idx => $p)
                                    <tr class="hover:bg-gray-50/70 transition">
                                        <td class="py-3.5 px-3 font-bold text-gray-400">{{ $idx + 1 }}</td>
                                        <td class="py-3.5 px-3">
                                            <div
                                                class="w-12 h-12 rounded-2xl overflow-hidden bg-gray-100 border border-gray-200 flex items-center justify-center shrink-0">
                                                @if (!empty($p->gambar))
                                                    <img src="{{ asset('storage/' . $p->gambar) }}"
                                                        alt="{{ $p->nama_produk }}"
                                                        class="w-full h-full object-cover">
                                                @else
                                                    <span class="text-lg">🍪</span>
                                                @endif
                                            </div>
                                        </td>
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
                                        <td class="py-3.5 px-3 text-center" x-data="{ isTayang: {{ $p->is_aktif ?? true ? 'true' : 'false' }} }">
                                            <button type="button" @click="isTayang = !isTayang"
                                                :title="isTayang ? 'Sembunyikan dari Katalog' : 'Tampilkan ke Katalog'"
                                                :class="isTayang ? 'bg-emerald-500' : 'bg-gray-300'"
                                                class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
                                                <span :class="isTayang ? 'translate-x-5' : 'translate-x-0'"
                                                    class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-xs transition duration-200 ease-in-out">
                                                </span>
                                            </button>
                                            <span class="block text-[10px] font-bold mt-1"
                                                :class="isTayang ? 'text-emerald-700' : 'text-gray-400'"
                                                x-text="isTayang ? 'Tayang' : 'Disembunyikan'">
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-3 text-right space-x-1 whitespace-nowrap">
                                            <!-- Edit Button -->
                                            <button type="button" @click="editProduct({{ json_encode($p) }})"
                                                class="px-2.5 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold text-[11px] transition">
                                                Edit Stok
                                            </button>
                                            <!-- Delete Button (Custom Alert Modal) -->
                                            <button type="button"
                                                @click="confirmDeleteProduct({ id: {{ $p->id_produk }}, nama: {{ json_encode($p->nama_produk) }} })"
                                                class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-bold text-[11px] transition">
                                                Hapus
                                            </button>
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

    <!-- MODAL 1: INPUT PRODUK KERIPIK BARU (DENGAN UPLOAD FOTO PRODUK) -->
    <div x-cloak x-show="openModalAddProduct" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-xs transition-opacity"
            @click="openModalAddProduct = false"></div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-md bg-white rounded-3xl p-6 shadow-2xl border border-gray-100 z-10">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                    <h3 class="font-extrabold text-base text-gray-900">Input Produk Keripik Baru</h3>
                    <button type="button" @click="openModalAddProduct = false"
                        class="text-gray-400 hover:text-gray-600 p-1">✕</button>
                </div>

                <form action="{{ route('owner.produk.store') }}" method="POST" enctype="multipart/form-data"
                    x-data="{ submitting: false }"
                    @submit="if (submitting) { $event.preventDefault(); } else { submitting = true; }"
                    class="space-y-3.5 text-xs">
                    @csrf

                    <!-- Input Foto Produk + Preview UI -->
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Foto Produk Keripik</label>
                        <div
                            class="flex items-center gap-3.5 p-3 rounded-2xl bg-gray-50 border border-dashed border-gray-300">
                            <div
                                class="w-14 h-14 rounded-xl overflow-hidden bg-white border border-gray-200 flex items-center justify-center shrink-0">
                                <template x-if="addPhotoPreview">
                                    <img :src="addPhotoPreview" alt="Preview" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!addPhotoPreview">
                                    <span class="text-xl">📸</span>
                                </template>
                            </div>
                            <div class="flex-1 min-w-0">
                                <input type="file" name="foto_produk" accept="image/*"
                                    @change="previewAddPhoto($event)"
                                    class="block w-full text-xs text-gray-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#F1BC36] file:text-gray-950 hover:file:bg-[#dfa61f] cursor-pointer">
                                <p class="text-[10px] text-gray-400 mt-1">Format JPG, PNG, atau WEBP (maks. 2MB).</p>
                            </div>
                        </div>
                    </div>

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
                        <button type="submit" :disabled="submitting"
                            :class="submitting ? 'opacity-60 cursor-not-allowed' : ''"
                            class="px-4 py-2 bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-bold rounded-xl shadow-xs transition">
                            <span x-text="submitting ? 'Menyimpan...' : 'Simpan ke Gudang'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 2: EDIT PRODUK & STOK (DENGAN GANTI FOTO PRODUK) -->
    <div x-cloak x-show="openModalEditProduct" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-xs transition-opacity"
            @click="openModalEditProduct = false"></div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-md bg-white rounded-3xl p-6 shadow-2xl border border-gray-100 z-10">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                    <h3 class="font-extrabold text-base text-gray-900">Perbarui Produk &amp; Stok</h3>
                    <button type="button" @click="openModalEditProduct = false"
                        class="text-gray-400 hover:text-gray-600 p-1">✕</button>
                </div>

                <form :action="'/owner/produk/' + editForm.id_produk" method="POST" enctype="multipart/form-data"
                    class="space-y-3.5 text-xs">
                    @csrf
                    @method('PUT')

                    <!-- Ganti Foto Produk -->
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Foto Produk Keripik</label>
                        <div
                            class="flex items-center gap-3.5 p-3 rounded-2xl bg-gray-50 border border-dashed border-gray-300">
                            <div
                                class="w-14 h-14 rounded-xl overflow-hidden bg-white border border-gray-200 flex items-center justify-center shrink-0">
                                <template x-if="editPhotoPreview">
                                    <img :src="editPhotoPreview" alt="Preview" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!editPhotoPreview">
                                    <span class="text-xl">📸</span>
                                </template>
                            </div>
                            <div class="flex-1 min-w-0">
                                <input type="file" name="foto_produk" accept="image/*"
                                    @change="previewEditPhoto($event)"
                                    class="block w-full text-xs text-gray-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-gray-900 file:text-white hover:file:bg-gray-800 cursor-pointer">
                                <p class="text-[10px] text-gray-400 mt-1">Kosongkan jika tidak ingin mengubah foto.</p>
                            </div>
                        </div>
                    </div>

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

    <!-- MODAL 3: KONFIRMASI HAPUS PRODUK -->
    <div x-cloak x-show="openModalDeleteProduct" @keydown.escape.window="openModalDeleteProduct = false"
        class="fixed inset-0 z-50 overflow-y-auto">
        <div x-show="openModalDeleteProduct"
            x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-150"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black/50 backdrop-blur-xs" @click="openModalDeleteProduct = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4">
            <div x-show="openModalDeleteProduct"
                x-transition:enter="ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                class="relative w-full max-w-sm bg-white rounded-3xl p-6 shadow-2xl border border-gray-100 z-10 text-center">

                <div
                    class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-[#F1BC36]/20 border border-[#F1BC36]/40 flex items-center justify-center">
                    <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>

                <h3 class="text-base font-extrabold text-gray-900">Hapus Varian Produk?</h3>
                <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">
                    Data dan foto produk berikut akan dihapus permanen dari gudang &amp; katalog:
                </p>

                <div class="mt-3 p-3 rounded-2xl bg-[#F1F1F1] border border-gray-200/80">
                    <p class="text-xs font-extrabold text-gray-900" x-text="deleteTarget.nama"></p>
                    <p class="text-[10px] font-semibold text-gray-500 mt-0.5"
                        x-text="'ID Produk: #RB-' + String(deleteTarget.id).padStart(3, '0')"></p>
                </div>

                <form :action="'/owner/produk/' + deleteTarget.id" method="POST"
                    class="mt-5 flex items-center justify-center gap-2.5 text-xs">
                    @csrf
                    @method('DELETE')
                    <button type="button" @click="openModalDeleteProduct = false"
                        class="flex-1 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="flex-1 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl shadow-xs transition">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Alpine.js Murni untuk Kontrol State UI Modal & Pratinjau Gambar -->
    <script>
        function masterProdukUI() {
            return {
                mobileMenuOpen: false,
                openModalAddProduct: false,
                openModalEditProduct: false,
                openModalDeleteProduct: false,
                addPhotoPreview: null,
                editPhotoPreview: null,
                deleteTarget: {
                    id: '',
                    nama: ''
                },
                editForm: {
                    id_produk: '',
                    nama_produk: '',
                    harga_retail: '',
                    harga_setor: '',
                    komisi_mitra: '',
                    stok_gudang: ''
                },

                openAddModal() {
                    this.addPhotoPreview = null;
                    this.openModalAddProduct = true;
                },

                previewAddPhoto(event) {
                    const file = event.target.files[0];
                    this.addPhotoPreview = file ? URL.createObjectURL(file) : null;
                },

                previewEditPhoto(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.editPhotoPreview = URL.createObjectURL(file);
                    }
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
                    this.editPhotoPreview = p.gambar ? ('/storage/' + p.gambar) : null;
                    this.openModalEditProduct = true;
                },

                confirmDeleteProduct(item) {
                    this.deleteTarget = item;
                    this.openModalDeleteProduct = true;
                }
            };
        }
    </script>
</body>

</html>
