<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Beranda — Restu Bunda Snack | Kripik Sanjai Khas Minang</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html {
            scroll-behavior: smooth;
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
                <div class="grid grid-cols-1 lg:grid-cols-12 items-center">

                    <!-- Kolom Kiri: Headline, Teks Pengantar & Tombol Aksi -->
                    <div class="lg:col-span-7 p-7 sm:p-10 lg:p-14 relative z-10 reveal-scroll">
                        <div
                            class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-50 border border-amber-200/80 text-amber-800 text-xs font-bold tracking-wide mb-5">
                            <span class="w-2 h-2 rounded-full bg-[#F1BC36]"></span>
                            <span>Camilan Otentik Pekanbaru &amp; Sumatera Barat</span>
                        </div>

                        <h1
                            class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight leading-[1.15] mb-5">
                            Renyah Gurih Kripik Sanjai <span class="text-amber-600">Restu Bunda Snack</span>
                        </h1>

                        <p class="text-sm sm:text-base lg:text-lg text-gray-600 leading-relaxed max-w-xl mb-8">
                            Teks contoh pengantar singkat mengenai kelezatan olahan singkong pilihan yang diiris tipis,
                            digoreng renyah, dan dibalut racikan bumbu balado rumahan tanpa bahan pengawet. Cocok untuk
                            teman santai maupun buah tangan keluarga.
                        </p>

                        <!-- Tombol CTA Utama -->
                        <div class="flex flex-wrap items-center gap-3.5">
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

                        <!-- Ringkasan Singkat di Bawah Tombol -->
                        <div class="mt-8 pt-6 border-t border-gray-100 grid grid-cols-3 gap-4 max-w-md">
                            <div>
                                <p class="text-lg sm:text-xl font-black text-gray-900">100%</p>
                                <p class="text-xs text-gray-500">Cabai Merah Asli</p>
                            </div>
                            <div>
                                <p class="text-lg sm:text-xl font-black text-gray-900">Rp 10rb</p>
                                <p class="text-xs text-gray-500">Harga Mulai Dari</p>
                            </div>
                            <div>
                                <p class="text-lg sm:text-xl font-black text-gray-900">Setiap Hari</p>
                                <p class="text-xs text-gray-500">Produksi Segar</p>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Visual Produk Unggulan -->
                    <div
                        class="lg:col-span-5 p-6 sm:p-8 lg:p-10 bg-gradient-to-br from-amber-50/70 via-gray-50 to-amber-100/40 h-full flex items-center justify-center relative reveal-scroll reveal-delay-100">
                        <div class="relative w-full max-w-md">
                            <div
                                class="rounded-3xl overflow-hidden shadow-xl border-4 border-white aspect-[4/3] lg:aspect-square">
                                <img src="{{ asset('images/lado.png') }}"
                                    alt="Kripik Sanjai Balado Restu Bunda Snack"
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

        <!-- AREA SECTION SELANJUTNYA (SECTION 3 - 6) AKAN DITAMBAHKAN DI SINI -->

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
