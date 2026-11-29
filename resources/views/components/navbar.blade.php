<!-- Shared Navigation Bar (1-Row Responsive Desktop Navbar) -->
<header style="view-transition-name: main-navbar;"
    class="sticky top-0 z-40 bg-white/95 backdrop-blur-md shadow-sm border-b border-gray-200/80 transition-all duration-200">
    <div
        class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 xl:h-20 flex flex-nowrap items-center justify-between gap-4 xl:gap-6">

        <!-- Brand Logo -->
        <a href="{{ route('home') }}" class="flex items-center group shrink-0">
            <img src="{{ asset('images/logo1.png') }}" alt="Logo Restu Bunda Snack"
                class="h-8 sm:h-9 md:h-10 xl:h-11 w-auto object-contain group-hover:scale-105 transition-transform duration-200">
        </a>

        <!-- Navigation Links -->
        <nav
            class="hidden lg:flex items-center gap-1 xl:gap-1.5 font-semibold text-xs xl:text-sm text-gray-700 shrink-0">
            <a href="{{ route('home') }}"
                class="px-3 py-1.5 xl:px-3.5 xl:py-2 rounded-full transition-colors duration-200 whitespace-nowrap {{ request()->routeIs('home') ? 'bg-[#F1BC36] text-gray-950 font-bold shadow-xs hover:bg-[#dfa61f]' : 'hover:text-black hover:bg-gray-100' }}">
                Beranda
            </a>
            <a href="{{ route('katalog') }}"
                class="px-3 py-1.5 xl:px-3.5 xl:py-2 rounded-full transition-colors duration-200 whitespace-nowrap {{ request()->routeIs('katalog') ? 'bg-[#F1BC36] text-gray-950 font-bold shadow-xs hover:bg-[#dfa61f]' : 'hover:text-black hover:bg-gray-100' }}">
                Katalog Snack
            </a>
            <a href="{{ route('katalog') }}#promo"
                class="px-2.5 py-1.5 xl:px-3 xl:py-2 rounded-full hover:text-black hover:bg-gray-100 transition-colors duration-200 whitespace-nowrap">
                Promo Hemat
            </a>
            <a href="{{ route('katalog') }}#mitra-peta"
                class="px-2.5 py-1.5 xl:px-3 xl:py-2 rounded-full hover:text-black hover:bg-gray-100 transition-colors duration-200 whitespace-nowrap">
                Lokasi Mitra Toko
            </a>
            <a href="{{ route('home') }}#tentang"
                class="px-2.5 py-1.5 xl:px-3 xl:py-2 rounded-full hover:text-black hover:bg-gray-100 transition-colors duration-200 whitespace-nowrap">
                Tentang Kami
            </a>
            <a href="{{ route('home') }}#kontak"
                class="px-2.5 py-1.5 xl:px-3 xl:py-2 rounded-full hover:text-black hover:bg-gray-100 transition-colors duration-200 whitespace-nowrap">
                Kontak
            </a>
        </nav>

        <!-- Search Bar, Cart, & User Auth -->
        <div class="flex items-center gap-2 xl:gap-3 shrink-0">
            @if (!request()->routeIs('home'))
                <!-- Search Input Desktop -->
                <form action="{{ route('katalog') }}" method="GET" class="relative hidden lg:block w-36 xl:w-52">
                    <input type="text" name="q" x-model="searchQuery" placeholder="Cari keripik..."
                        class="w-full pl-8 pr-3 py-1.5 bg-gray-100 border-none rounded-xl text-xs font-medium focus:ring-2 focus:ring-[#F1BC36] focus:bg-white transition">
                    <svg class="w-3.5 h-3.5 text-gray-400 absolute left-2.5 top-2.5" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </form>

                <!-- Cart Button with Counter Badge -->
                @if (request()->routeIs('katalog'))
                    <button @click="isCartOpen = true" type="button"
                        class="relative p-2 xl:p-2.5 bg-gray-100 hover:bg-gray-200 rounded-xl text-gray-800 transition flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span x-cloak x-show="cartTotalQty > 0" x-text="cartTotalQty"
                            class="absolute -top-1 -right-1 w-4 h-4 xl:w-5 xl:h-5 rounded-full bg-red-600 text-white font-bold text-[10px] xl:text-[11px] flex items-center justify-center shadow-md">
                        </span>
                    </button>
                @else
                    <a href="{{ route('katalog') }}"
                        class="relative p-2 xl:p-2.5 bg-gray-100 hover:bg-gray-200 rounded-xl text-gray-800 transition flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span x-cloak x-show="cartTotalQty > 0" x-text="cartTotalQty"
                            class="absolute -top-1 -right-1 w-4 h-4 xl:w-5 xl:h-5 rounded-full bg-red-600 text-white font-bold text-[10px] xl:text-[11px] flex items-center justify-center shadow-md">
                        </span>
                    </a>
                @endif
            @endif

            <!-- Auth Buttons or Profile Dropdown -->
            @if (Route::has('login'))
                @auth
                    <div class="relative shrink-0" x-data="{ open: false }">
                        <button @click="open = !open" type="button"
                            class="flex items-center gap-1.5 px-2.5 py-1.5 xl:px-3 xl:py-2 bg-amber-50 hover:bg-amber-100 border border-amber-200 rounded-xl text-xs font-semibold text-gray-800 transition">
                            <span
                                class="w-6 h-6 rounded-full bg-[#F1BC36] text-black font-bold flex items-center justify-center text-xs">
                                {{ strtoupper(substr(Auth::user()->nama_lengkap ?? Auth::user()->name, 0, 1)) }}
                            </span>
                            <span
                                class="hidden sm:inline truncate max-w-[90px] xl:max-w-[120px]">{{ Auth::user()->nama_lengkap ?? Auth::user()->name }}</span>
                            <span
                                class="text-[9px] xl:text-[10px] uppercase px-1.5 py-0.5 rounded font-extrabold 
                                {{ Auth::user()->isOwner() ? 'bg-purple-100 text-purple-800' : (Auth::user()->isMitra() ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800') }}">
                                {{ Auth::user()->role?->nama ?? 'User' }}
                            </span>
                        </button>
                        <div x-show="open" x-cloak @click.away="open = false" x-transition
                            class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-1 z-50 text-xs">
                            <a href="{{ route('profile.edit') }}"
                                class="block px-4 py-2 hover:bg-gray-50 text-gray-700 font-medium">Edit Profil</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left px-4 py-2 hover:bg-red-50 text-red-600 font-medium">Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="flex items-center gap-1.5 xl:gap-2 shrink-0">
                        <a href="{{ route('login') }}"
                            class="text-xs font-semibold text-gray-700 hover:text-black px-2.5 py-1.5 xl:px-3 xl:py-2 rounded-xl transition whitespace-nowrap">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                            class="text-xs font-bold bg-[#F1BC36] text-gray-950 hover:bg-[#dfa61f] px-3 py-1.5 xl:px-4 xl:py-2 rounded-xl shadow-xs transition whitespace-nowrap">
                            Daftar
                        </a>
                    </div>
                @endauth
            @endif
        </div>
    </div>
</header>
