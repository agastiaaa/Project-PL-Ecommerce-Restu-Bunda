<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <title>Beranda — Restu Bunda Snack | Kripik Sanjai Khas Minang</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .font-heading {
            font-family: 'Outfit', sans-serif;
        }

        /* Animasi Halus Saat Halaman Digulir (Smooth Scroll Reveal) */
        .reveal-scroll {
            opacity: 0;
            transform: translateY(26px);
            transition: opacity 0.8s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.8s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }

        .reveal-scroll.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-delay-100 {
            transition-delay: 100ms;
        }

        .reveal-delay-200 {
            transition-delay: 200ms;
        }

        .reveal-delay-300 {
            transition-delay: 300ms;
        }
    </style>
</head>

<body x-data="{
    searchQuery: '',
    isCartOpen: false,
    cartTotalQty: 0,
    initCartBadge() {
        try {
            const saved = JSON.parse(localStorage.getItem('rb_cart') || '[]');
            this.cartTotalQty = saved.reduce((total, item) => total + (Number(item.qty) || 0), 0);
        } catch (e) {
            this.cartTotalQty = 0;
        }
    }
}" x-init="initCartBadge()"
    class="min-h-screen flex flex-col bg-gray-50/70 text-gray-800 antialiased selection:bg-[#F1BC36]/30 selection:text-gray-950">

    <x-navbar />

    <!-- Konten Utama Halaman Landing Page -->
    <main class="flex-1">

        <!-- ===================================================================== -->
        <!-- SECTION 1: HERO SECTION (SAMPUL UTAMA LANDING PAGE)                   -->
        <!-- ===================================================================== -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-10 pb-12">
            <div class="bg-white rounded-3xl border border-gray-200/90 shadow-sm overflow-hidden relative">
                <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">

                    <!-- Kolom Kiri: Headline, Logo Tengah, Deskripsi & Tombol CTA -->
                    <div
                        class="lg:col-span-7 p-7 sm:p-10 lg:p-14 relative z-10 reveal-scroll text-center flex flex-col items-center justify-center">
                        <h1
                            class="font-heading text-3xl sm:text-4xl lg:text-[44px] font-extrabold text-gray-900 tracking-tight leading-[1.15] mb-6">
                            Renyah Gurih Kripik Sanjai
                            <span class="sr-only">Restu Bunda Snack</span>
                            <img src="{{ asset('images/logo1.png') }}" alt="Restu Bunda Snack"
                                class="mx-auto mt-5 sm:mt-6 h-16 sm:h-20 lg:h-24 w-auto object-contain">
                        </h1>

                        <p
                            class="text-sm sm:text-base lg:text-[17px] text-gray-600 leading-relaxed max-w-xl mx-auto mb-8">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Veritatis modi expedita natus
                            distinctio consequatur nisi amet quis ut, corrupti veniam dolorum, beatae repellendus
                            asperiores inventore voluptatem, suscipit tempore dolorem vitae ipsam autem. Accusamus,
                            porro itaque?
                        </p>

                        <!-- Tombol CTA Utama -->
                        <div class="flex flex-wrap items-center justify-center gap-3.5">
                            <a href="{{ url('/katalog') }}"
                                class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-2xl bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-extrabold text-sm shadow-sm hover:shadow transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                                <span>Jelajahi Katalog Snack</span>
                            </a>

                            <a href="#tentang"
                                class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-white hover:bg-gray-50 text-gray-800 border border-gray-300 font-bold text-sm transition-all">
                                <span>Kenali Usaha Kami</span>
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Visual Produk Unggulan (lado.jpg) -->
                    <div
                        class="lg:col-span-5 p-6 sm:p-8 lg:p-10 bg-gradient-to-br from-amber-50/70 via-gray-50 to-amber-100/40 flex items-center justify-center relative">
                        <div class="relative w-full max-w-md">
                            <div
                                class="rounded-3xl overflow-hidden shadow-xl border-4 border-white aspect-[4/3] lg:aspect-square">
                                <img src="{{ asset('images/lado.png') }}" alt="Kripik Sanjai Balado Restu Bunda Snack"
                                    class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                            </div>

                            <!-- Kartu Melayang Kecil (Floating Info Badge) -->
                            <div
                                class="mt-4 sm:mt-0 sm:absolute sm:-bottom-4 sm:-left-4 bg-white/95 backdrop-blur-sm px-4 py-3 rounded-2xl shadow-lg border border-gray-200/80 flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-extrabold text-gray-900">Varian Terlaris</p>
                                    <p class="text-[11px] text-gray-500">Sanjai Balado Merah &amp; Lidi Pedas</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- SECTION 2: PROFIL SINGKAT USAHA (CERITA DAPUR RESTU BUNDA)            -->
        <!-- ===================================================================== -->
        <section id="tentang" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 scroll-mt-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

                <!-- Kolom Kiri: Kartu Sorotan Visual & Nilai Usaha -->
                <div class="lg:col-span-5 reveal-scroll">
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-200/90 shadow-sm space-y-5">
                        <div class="relative rounded-2xl overflow-hidden h-56 sm:h-64 border border-gray-100">
                            <img src="{{ asset('images/lado.png') }}" alt="Proses Dapur Restu Bunda Snack"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-gray-900/65 via-transparent to-transparent flex items-end p-5">
                                <span
                                    class="text-white text-xs font-bold tracking-wide uppercase bg-black/40 backdrop-blur-xs px-3 py-1.5 rounded-lg border border-white/15">
                                    Dapur Produksi • Pekanbaru
                                </span>
                            </div>
                        </div>

                        <!-- 2 Kartu Kecil di Bawah Gambar -->
                        <div class="grid grid-cols-2 gap-3.5">
                            <div
                                class="p-4 rounded-2xl bg-gray-50 border border-gray-200/70 hover:border-amber-300 transition-colors">
                                <div
                                    class="w-8 h-8 rounded-lg bg-[#F1BC36]/25 text-amber-800 flex items-center justify-center mb-2.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <p class="text-xs font-extrabold text-gray-900">Pesan Langsung</p>
                                <p class="text-[11px] text-gray-500 mt-0.5">Belanja retail praktis antar ke rumah</p>
                            </div>

                            <div
                                class="p-4 rounded-2xl bg-gray-50 border border-gray-200/70 hover:border-amber-300 transition-colors">
                                <div
                                    class="w-8 h-8 rounded-lg bg-[#F1BC36]/25 text-amber-800 flex items-center justify-center mb-2.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <p class="text-xs font-extrabold text-gray-900">Jaringan Mitra</p>
                                <p class="text-[11px] text-gray-500 mt-0.5">Sistem titip jual warung &amp; toko</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Narasi Profil Singkat Usaha -->
                <div class="lg:col-span-7 space-y-5 reveal-scroll reveal-delay-100">
                    <span
                        class="inline-block px-3.5 py-1.5 rounded-full bg-amber-100/80 text-amber-900 text-xs font-bold uppercase tracking-wider">
                        Profil Usaha Kami
                    </span>

                    <h2
                        class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-gray-900 tracking-tight leading-snug">
                        Menjaga Cita Rasa Tradisional dalam Setiap Kemasan Renyah
                    </h2>

                    <p class="text-sm sm:text-base text-gray-600 leading-relaxed">
                        Paragraf contoh pertama mengenai awal mula berdirinya usaha kuliner keluarga Restu Bunda Snack.
                        Berawal dari resep racikan bumbu balado khas Minang yang diolah secara higienis, kami
                        berkomitmen menghadirkan camilan keripik singkong yang selalu renyah, tidak berminyak, dan pas
                        di lidah semua kalangan.
                    </p>

                    <p class="text-sm sm:text-base text-gray-600 leading-relaxed">
                        Paragraf contoh kedua mengenai pengembangan distribusi usaha kami di Kota Pekanbaru. Selain
                        melayani pembelian langsung bagi penikmat camilan dan pencari oleh-oleh, Restu Bunda Snack juga
                        bermitra dengan puluhan warung serta toko kelontong lokal melalui pencatatan titip jual yang
                        modern dan transparan.
                    </p>

                    <!-- Daftar Poin Singkat -->
                    <div
                        class="pt-2 grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs sm:text-sm font-semibold text-gray-800">
                        <div class="flex items-center gap-2.5">
                            <span
                                class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <span>Bahan baku singkong segar pilihan</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span
                                class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <span>Tanpa pemanis &amp; pengawet buatan</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span
                                class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <span>Kemasan rapat menjaga kerenyahan</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span
                                class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <span>Tersedia kemasan ekonomis &amp; oleh-oleh</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- SECTION 3: KEUNGGULAN PRODUK & JAMINAN KUALITAS                       -->
        <!-- ===================================================================== -->
        <section id="keunggulan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
            <!-- Header Section 3 -->
            <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-12 reveal-scroll">
                <span
                    class="inline-block px-3.5 py-1.5 rounded-full bg-amber-100/80 text-amber-900 text-xs font-bold uppercase tracking-wider mb-3">
                    Keunggulan Produk
                </span>
                <h2
                    class="font-heading text-2xl sm:text-3xl lg:text-4xl font-extrabold text-gray-900 tracking-tight mb-3">
                    Kenapa Memilih Camilan Restu Bunda?
                </h2>
                <p class="text-sm sm:text-base text-gray-600 leading-relaxed">
                    Setiap bungkus keripik diolah dengan standar kebersihan dapur rumahan untuk menjaga keaslian rasa
                    dan kerenyahan di setiap gigitan.
                </p>
            </div>

            <!-- Grid 4 Kartu Keunggulan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">

                <!-- Kartu 1 -->
                <div
                    class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-200/90 shadow-sm hover:border-amber-300 hover:-translate-y-1 transition-all duration-300 reveal-scroll">
                    <div
                        class="w-12 h-12 rounded-2xl bg-[#F1BC36]/20 text-amber-800 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z" />
                        </svg>
                    </div>
                    <h3 class="font-heading text-lg font-extrabold text-gray-900 mb-2">
                        Bumbu Balado Asli
                    </h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Diracik dari cabai merah segar dan rempah pilihan tanpa campuran pewarna maupun pengawet
                        sintetis.
                    </p>
                </div>

                <!-- Kartu 2 -->
                <div
                    class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-200/90 shadow-sm hover:border-amber-300 hover:-translate-y-1 transition-all duration-300 reveal-scroll reveal-delay-100">
                    <div
                        class="w-12 h-12 rounded-2xl bg-[#F1BC36]/20 text-amber-800 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                    </div>
                    <h3 class="font-heading text-lg font-extrabold text-gray-900 mb-2">
                        Renyah Tahan Lama
                    </h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Irisan singkong tipis yang digoreng pada suhu pas sehingga terasa garing, ringan, dan tidak
                        berminyak.
                    </p>
                </div>

                <!-- Kartu 3 -->
                <div
                    class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-200/90 shadow-sm hover:border-amber-300 hover:-translate-y-1 transition-all duration-300 reveal-scroll reveal-delay-200">
                    <div
                        class="w-12 h-12 rounded-2xl bg-[#F1BC36]/20 text-amber-800 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                    </div>
                    <h3 class="font-heading text-lg font-extrabold text-gray-900 mb-2">
                        Harga Ramah Kantong
                    </h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Tersedia pilihan kemasan praktis mulai Rp 10.000 hingga Rp 15.000 untuk camilan harian maupun
                        oleh-oleh.
                    </p>
                </div>

                <!-- Kartu 4 -->
                <div
                    class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-200/90 shadow-sm hover:border-amber-300 hover:-translate-y-1 transition-all duration-300 reveal-scroll reveal-delay-300">
                    <div
                        class="w-12 h-12 rounded-2xl bg-[#F1BC36]/20 text-amber-800 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="font-heading text-lg font-extrabold text-gray-900 mb-2">
                        Kemasan Rapat &amp; Higienis
                    </h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Dikemas rapat segera setelah penirisan selesai agar kualitas rasa tetap terjaga hingga sampai ke
                        tangan Anda.
                    </p>
                </div>

            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- SECTION 4: CUPLIKAN PRODUK TERLARIS (BEST SELLER PREVIEW)             -->
        <!-- ===================================================================== -->
        <section id="produk-terlaris" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
            <!-- Header Section 4 -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 reveal-scroll">
                <div>
                    <span
                        class="inline-block px-3.5 py-1.5 rounded-full bg-amber-100/80 text-amber-900 text-xs font-bold uppercase tracking-wider mb-3">
                        Cuplikan Etalase
                    </span>
                    <h2
                        class="font-heading text-2xl sm:text-3xl lg:text-4xl font-extrabold text-gray-900 tracking-tight">
                        Varian Produk Terlaris Kami
                    </h2>
                </div>
                <p class="text-sm text-gray-600 max-w-md leading-relaxed">
                    Intip beberapa varian keripik favorit pelanggan di Pekanbaru sebelum memilih seluruh koleksi rasa di
                    halaman katalog.
                </p>
            </div>

            <!-- Grid 4 Kartu Produk Terlaris -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">

                <!-- Produk 1 -->
                <div
                    class="bg-white rounded-3xl border border-gray-200/90 shadow-sm overflow-hidden flex flex-col justify-between group hover:border-amber-300 hover:shadow-md transition-all duration-300 reveal-scroll">
                    <div>
                        <div class="relative h-48 overflow-hidden bg-gray-100">
                            <img src="{{ asset('images/lado.png') }}" alt="Kripik Sanjai Balado Merah"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span
                                class="absolute top-3 left-3 px-3 py-1 rounded-full bg-[#F1BC36] text-gray-950 text-[11px] font-extrabold shadow-xs">
                                Terlaris #1
                            </span>
                            <span
                                class="absolute top-3 right-3 px-2.5 py-1 rounded-lg bg-white/90 backdrop-blur-xs text-gray-800 text-[11px] font-bold">
                                Varian 15k
                            </span>
                        </div>
                        <div class="p-5">
                            <h3 class="font-heading text-base sm:text-lg font-extrabold text-gray-900 mb-1.5">
                                Kripik Sanjai Balado Merah
                            </h3>
                            <p class="text-xs text-gray-600 leading-relaxed">
                                Irisan singkong bulat renyah dengan balutan sambal balado merah manis pedas khas Minang.
                            </p>
                        </div>
                    </div>

                    <div class="px-5 pb-5 pt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                        <div>
                            <span class="block text-[10px] text-gray-400 uppercase font-semibold">Harga Satuan</span>
                            <span class="font-heading text-lg font-black text-gray-900">Rp 15.000</span>
                        </div>
                        <a href="{{ route('katalog') }}"
                            class="px-3.5 py-2 rounded-xl bg-gray-100 hover:bg-[#F1BC36] text-gray-900 font-bold text-xs transition-colors">
                            Pesan
                        </a>
                    </div>
                </div>

                <!-- Produk 2 -->
                <div
                    class="bg-white rounded-3xl border border-gray-200/90 shadow-sm overflow-hidden flex flex-col justify-between group hover:border-amber-300 hover:shadow-md transition-all duration-300 reveal-scroll reveal-delay-100">
                    <div>
                        <div class="relative h-48 overflow-hidden bg-gray-100">
                            <img src="{{ asset('images/lado.png') }}" alt="Sanjai Lidi Pedas"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span
                                class="absolute top-3 left-3 px-3 py-1 rounded-full bg-gray-900 text-white text-[11px] font-bold shadow-xs">
                                Favorit
                            </span>
                            <span
                                class="absolute top-3 right-3 px-2.5 py-1 rounded-lg bg-white/90 backdrop-blur-xs text-gray-800 text-[11px] font-bold">
                                Varian 15k
                            </span>
                        </div>
                        <div class="p-5">
                            <h3 class="font-heading text-base sm:text-lg font-extrabold text-gray-900 mb-1.5">
                                Sanjai Lidi Pedas
                            </h3>
                            <p class="text-xs text-gray-600 leading-relaxed">
                                Potongan singkong memanjang seukuran lidi yang ekstra garing dengan bumbu pedas gurih.
                            </p>
                        </div>
                    </div>

                    <div class="px-5 pb-5 pt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                        <div>
                            <span class="block text-[10px] text-gray-400 uppercase font-semibold">Harga Satuan</span>
                            <span class="font-heading text-lg font-black text-gray-900">Rp 15.000</span>
                        </div>
                        <a href="{{ route('katalog') }}"
                            class="px-3.5 py-2 rounded-xl bg-gray-100 hover:bg-[#F1BC36] text-gray-900 font-bold text-xs transition-colors">
                            Pesan
                        </a>
                    </div>
                </div>

                <!-- Produk 3 -->
                <div
                    class="bg-white rounded-3xl border border-gray-200/90 shadow-sm overflow-hidden flex flex-col justify-between group hover:border-amber-300 hover:shadow-md transition-all duration-300 reveal-scroll reveal-delay-200">
                    <div>
                        <div class="relative h-48 overflow-hidden bg-gray-100">
                            <img src="{{ asset('images/lado.png') }}" alt="Stik Singkong Balado"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span
                                class="absolute top-3 left-3 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">
                                Praktis
                            </span>
                            <span
                                class="absolute top-3 right-3 px-2.5 py-1 rounded-lg bg-white/90 backdrop-blur-xs text-gray-800 text-[11px] font-bold">
                                Varian 10k
                            </span>
                        </div>
                        <div class="p-5">
                            <h3 class="font-heading text-base sm:text-lg font-extrabold text-gray-900 mb-1.5">
                                Stik Singkong Balado
                            </h3>
                            <p class="text-xs text-gray-600 leading-relaxed">
                                Camilan stik renyah berbumbu balado gurih dalam kemasan ekonomis pas untuk teman santai.
                            </p>
                        </div>
                    </div>

                    <div class="px-5 pb-5 pt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                        <div>
                            <span class="block text-[10px] text-gray-400 uppercase font-semibold">Harga Satuan</span>
                            <span class="font-heading text-lg font-black text-gray-900">Rp 10.000</span>
                        </div>
                        <a href="{{ route('katalog') }}"
                            class="px-3.5 py-2 rounded-xl bg-gray-100 hover:bg-[#F1BC36] text-gray-900 font-bold text-xs transition-colors">
                            Pesan
                        </a>
                    </div>
                </div>

                <!-- Produk 4 -->
                <div
                    class="bg-white rounded-3xl border border-gray-200/90 shadow-sm overflow-hidden flex flex-col justify-between group hover:border-amber-300 hover:shadow-md transition-all duration-300 reveal-scroll reveal-delay-300">
                    <div>
                        <div class="relative h-48 overflow-hidden bg-gray-100">
                            <img src="{{ asset('images/lado.png') }}" alt="Kripik Tempe Gurih"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span
                                class="absolute top-3 left-3 px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold">
                                Renyah
                            </span>
                            <span
                                class="absolute top-3 right-3 px-2.5 py-1 rounded-lg bg-white/90 backdrop-blur-xs text-gray-800 text-[11px] font-bold">
                                Varian 10k
                            </span>
                        </div>
                        <div class="p-5">
                            <h3 class="font-heading text-base sm:text-lg font-extrabold text-gray-900 mb-1.5">
                                Kripik Tempe Gurih
                            </h3>
                            <p class="text-xs text-gray-600 leading-relaxed">
                                Keripik tempe tipis berbalut tepung bumbu rempah gurih dengan aroma daun jeruk segar.
                            </p>
                        </div>
                    </div>

                    <div class="px-5 pb-5 pt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                        <div>
                            <span class="block text-[10px] text-gray-400 uppercase font-semibold">Harga Satuan</span>
                            <span class="font-heading text-lg font-black text-gray-900">Rp 10.000</span>
                        </div>
                        <a href="{{ route('katalog') }}"
                            class="px-3.5 py-2 rounded-xl bg-gray-100 hover:bg-[#F1BC36] text-gray-900 font-bold text-xs transition-colors">
                            Pesan
                        </a>
                    </div>
                </div>

            </div>

            <!-- Tombol Besar Menuju Halaman Katalog Lengkap -->
            <div class="mt-10 text-center reveal-scroll">
                <a href="{{ route('katalog') }}"
                    class="inline-flex items-center gap-2.5 px-7 py-4 rounded-2xl bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-extrabold text-sm shadow-sm hover:shadow transition-all">
                    <span>Lihat Semua Varian di Katalog</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </section>
    </main>

    <!-- Script Observer untuk Animasi Smooth Scroll Reveal -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const revealElements = document.querySelectorAll('.reveal-scroll');

            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -40px 0px'
            });

            revealElements.forEach(el => observer.observe(el));
        });
    </script>

</body>

</html>
