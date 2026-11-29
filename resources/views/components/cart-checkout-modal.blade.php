<!-- Pop-Up Modal Keranjang Belanja & Checkout -->
<div x-cloak x-show="isCheckoutOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-gray-900/60 backdrop-blur-sm overflow-y-auto"
    @keydown.escape.window="isCheckoutOpen = false">
    <!-- Kontainer Utama Pop-Up -->
    <div @click.away="isCheckoutOpen = false" x-show="isCheckoutOpen" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-4" x-data="{
            shippingMethod: 'ambil_sendiri',
            paymentMethod: 'midtrans',
            ojolProvider: 'Gojek',
            deliveryAddress: '',
            get shippingCost() {
                return this.shippingMethod === 'kurir_toko' ? 10000 : 0;
            },
            get cartSubtotal() {
                return (this.cart || []).reduce((sum, item) => sum + (Number(item.harga_retail) * Number(item.qty)), 0);
            },
            get grandTotal() {
                return this.cartSubtotal + this.shippingCost;
            }
        }"
        class="relative w-full max-w-4xl bg-white rounded-3xl border border-gray-200/90 shadow-2xl overflow-hidden my-auto">
        <!-- Header Pop-Up -->
        <div class="px-6 sm:px-8 py-5 bg-white border-b border-gray-200/80 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div
                    class="w-10 h-10 rounded-2xl bg-[#F1BC36]/20 text-amber-800 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-gray-900 tracking-tight">
                        Keranjang &amp; Checkout Pesanan
                    </h2>
                    <p class="text-xs text-gray-500">
                        Atur jumlah bungkus keripik dan pilih metode pengiriman Anda
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span x-show="cartTotalQty > 0"
                    class="hidden sm:inline-flex items-center px-3 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-bold">
                    <span x-text="cartTotalQty"></span>&nbsp;Item Dipilih
                </span>
                <button @click="isCheckoutOpen = false" type="button"
                    class="p-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-900 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- KONDISI 1: KERANJANG KOSONG (EMPTY STATE) -->
        <template x-if="!cart || cart.length === 0">
            <div class="px-6 py-14 sm:py-16 text-center bg-gray-50/40">
                <div
                    class="w-20 h-20 mx-auto mb-5 rounded-3xl bg-amber-50 border border-amber-200/80 flex items-center justify-center text-amber-600 shadow-xs">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>

                <h3 class="text-xl sm:text-2xl font-extrabold text-gray-900 mb-2">
                    Belum Ada Keripik di Keranjang Anda
                </h3>
                <p class="text-sm text-gray-600 max-w-md mx-auto leading-relaxed mb-7">
                    Kotak belanja Anda masih kosong. Yuk, pilih varian keripik favorit Anda langsung dari etalase katalog!
                </p>

                <button @click="isCheckoutOpen = false" type="button"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-bold text-sm shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Mulai Pilih Kripik</span>
                </button>
            </div>
        </template>

        <!-- KONDISI 2: TERDAPAT BARANG DI KERANJANG / CHECKOUT -->
        <template x-if="cart && cart.length > 0">
            <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12">
                @csrf

                <!-- Hidden Inputs untuk Dikirim ke Controller Laravel -->
                <input type="hidden" name="jenis_pengiriman" :value="shippingMethod">
                <input type="hidden" name="metode_pembayaran" :value="paymentMethod">
                <template x-for="(item, idx) in cart" :key="item.id_produk">
                    <div>
                        <input type="hidden" :name="`items[${idx}][id_produk]`" :value="item.id_produk">
                        <input type="hidden" :name="`items[${idx}][jumlah_beli]`" :value="item.qty">
                    </div>
                </template>

                <!-- Kolom Kiri: Daftar Kotak Barang yang Dimasukkan -->
                <div
                    class="lg:col-span-7 p-6 sm:p-7 border-b lg:border-b-0 lg:border-r border-gray-200/80 bg-gray-50/50">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-gray-500">
                            Daftar Camilan Dipilih
                        </span>
                        <button type="button" @click="cart = []; saveCart();"
                            class="text-xs font-semibold text-red-600 hover:text-red-700 transition">
                            Kosongkan Semua
                        </button>
                    </div>

                    <div class="space-y-3 max-h-[410px] overflow-y-auto pr-1">
                        <template x-for="item in cart" :key="item.id_produk">
                            <div
                                class="bg-white rounded-2xl p-3.5 sm:p-4 border border-gray-200/90 shadow-2xs flex items-center justify-between gap-3.5 hover:border-amber-300 transition">

                                <!-- Gambar & Info Produk -->
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <img :src="item.gambar || '{{ asset('images/lado.png') }}'" :alt="item.nama_produk"
                                        class="w-16 h-16 sm:w-18 sm:h-18 rounded-xl object-cover border border-gray-100 shrink-0">

                                    <div class="min-w-0">
                                        <h4 class="text-sm font-bold text-gray-900 truncate" x-text="item.nama_produk"></h4>
                                        <p class="text-xs text-gray-500 mt-0.5">
                                            Harga: <span class="font-semibold text-gray-700"
                                                x-text="formatRupiah(item.harga_retail)"></span>
                                        </p>
                                        <p class="text-xs font-extrabold text-amber-700 mt-1"
                                            x-text="'Subtotal: ' + formatRupiah(Number(item.harga_retail) * Number(item.qty))">
                                        </p>
                                    </div>
                                </div>

                                <!-- Kontrol Tombol Tambah, Kurang & Hapus -->
                                <div class="flex flex-col items-end gap-2 shrink-0">
                                    <button type="button"
                                        @click="removeFromCart(item.id_produk)"
                                        title="Hapus produk"
                                        class="text-gray-400 hover:text-red-600 p-1 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>

                                    <div
                                        class="inline-flex items-center bg-gray-100 rounded-xl p-1 border border-gray-200/80">
                                        <button type="button"
                                            @click="updateCartQty(item.id_produk, -1)"
                                            class="w-7 h-7 rounded-lg bg-white hover:bg-gray-200 text-gray-800 font-bold text-sm flex items-center justify-center shadow-2xs transition">
                                            −
                                        </button>
                                        <span class="w-8 text-center text-xs font-extrabold text-gray-900"
                                            x-text="item.qty"></span>
                                        <button type="button"
                                            @click="updateCartQty(item.id_produk, 1)"
                                            class="w-7 h-7 rounded-lg bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-bold text-sm flex items-center justify-center shadow-2xs transition">
                                            +
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Kolom Kanan: Opsi Pengiriman, Pembayaran & Ringkasan Checkout -->
                <div class="lg:col-span-5 p-6 sm:p-7 bg-white flex flex-col justify-between space-y-5">
                    <div class="space-y-4">
                        <!-- Pilihan Metode Pengiriman -->
                        <div>
                            <label class="block text-xs font-extrabold uppercase tracking-wider text-gray-500 mb-2">
                                Metode Pengiriman
                            </label>
                            <div class="grid grid-cols-3 gap-2 text-xs">
                                <button type="button" @click="shippingMethod = 'ambil_sendiri'"
                                    :class="shippingMethod === 'ambil_sendiri' ?
                                        'border-[#F1BC36] bg-amber-50/80 text-gray-950 font-bold ring-1 ring-[#F1BC36]' :
                                        'border-gray-200 text-gray-600 hover:bg-gray-50'"
                                    class="p-2.5 rounded-xl border text-center transition">
                                    <span class="block">Ambil Sendiri</span>
                                    <span class="block text-[10px] text-emerald-700 font-semibold mt-0.5">Gratis (Rp 0)</span>
                                </button>

                                <button type="button" @click="shippingMethod = 'kurir_toko'"
                                    :class="shippingMethod === 'kurir_toko' ?
                                        'border-[#F1BC36] bg-amber-50/80 text-gray-950 font-bold ring-1 ring-[#F1BC36]' :
                                        'border-gray-200 text-gray-600 hover:bg-gray-50'"
                                    class="p-2.5 rounded-xl border text-center transition">
                                    <span class="block">Kurir Toko</span>
                                    <span class="block text-[10px] text-gray-500 mt-0.5">Rp 10.000</span>
                                </button>

                                <button type="button" @click="shippingMethod = 'ojol_manual'"
                                    :class="shippingMethod === 'ojol_manual' ?
                                        'border-[#F1BC36] bg-amber-50/80 text-gray-950 font-bold ring-1 ring-[#F1BC36]' :
                                        'border-gray-200 text-gray-600 hover:bg-gray-50'"
                                    class="p-2.5 rounded-xl border text-center transition">
                                    <span class="block">Ojek Online</span>
                                    <span class="block text-[10px] text-gray-500 mt-0.5">Bayar Driver</span>
                                </button>
                            </div>
                        </div>

                        <!-- Input Alamat / Armada Ojol jika bukan Ambil Sendiri -->
                        <div x-show="shippingMethod !== 'ambil_sendiri'" x-transition class="space-y-2.5">
                            <div x-show="shippingMethod === 'ojol_manual'">
                                <label class="block text-[11px] font-bold text-gray-700 mb-1">Pilih Armada Ojol</label>
                                <select name="armada_ojol" x-model="ojolProvider"
                                    class="w-full text-xs rounded-xl border-gray-200 bg-gray-50 focus:border-[#F1BC36] focus:ring-[#F1BC36]">
                                    <option value="Gojek">Gojek (GoSend)</option>
                                    <option value="Grab">Grab (GrabExpress)</option>
                                    <option value="Maxim">Maxim Delivery</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-gray-700 mb-1">Alamat Pengantaran
                                    (Pekanbaru)</label>
                                <textarea name="alamat_pengiriman" x-model="deliveryAddress" rows="2"
                                    :required="shippingMethod !== 'ambil_sendiri'" placeholder="Masukkan alamat lengkap / patokan jalan..."
                                    class="w-full text-xs rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:border-[#F1BC36] focus:ring-[#F1BC36]"></textarea>
                            </div>
                        </div>

                        <!-- Pilihan Metode Pembayaran -->
                        <div>
                            <label class="block text-xs font-extrabold uppercase tracking-wider text-gray-500 mb-2">
                                Metode Pembayaran
                            </label>
                            <select x-model="paymentMethod"
                                class="w-full text-xs font-semibold rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:border-[#F1BC36] focus:ring-[#F1BC36] py-2.5">
                                <option value="midtrans">Midtrans Otomatis (QRIS / Virtual Account / E-Wallet)</option>
                                <option value="transfer_manual">Transfer Bank / QRIS Manual</option>
                                <option value="cod">Bayar di Tempat / Tunai (COD)</option>
                            </select>
                        </div>

                        <!-- Rincian Tagihan -->
                        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200/80 space-y-2 text-xs">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal Produk (<span x-text="cartTotalQty"></span> bungkus)</span>
                                <span class="font-semibold text-gray-900"
                                    x-text="formatRupiah(cartSubtotal)"></span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Ongkos Kirim</span>
                                <span class="font-semibold text-gray-900"
                                    x-text="shippingMethod === 'ojol_manual' ? 'Bayar ke Driver' : (shippingCost === 0 ? 'Gratis' : formatRupiah(shippingCost))">
                                </span>
                            </div>
                            <div class="pt-2 border-t border-gray-200 flex justify-between items-center">
                                <span class="font-bold text-gray-900 text-sm">Total Bayar</span>
                                <span class="font-black text-lg text-gray-950"
                                    x-text="formatRupiah(grandTotal)"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Eksekusi Checkout -->
                    <div class="pt-1">
                        @auth
                            <button type="submit"
                                class="w-full py-3.5 px-5 rounded-2xl bg-[#F1BC36] hover:bg-[#dfa61f] text-gray-950 font-extrabold text-sm shadow-md hover:shadow-lg transition flex items-center justify-center gap-2">
                                <span>Buat Pesanan Sekarang</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                        @else
                            <a href="{{ route('login') }}"
                                class="w-full py-3.5 px-5 rounded-2xl bg-gray-900 hover:bg-gray-800 text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2">
                                <span>Masuk untuk Melanjutkan Checkout</span>
                            </a>
                        @endauth
                    </div>
                </div>
            </form>
        </template>
    </div>
</div>
