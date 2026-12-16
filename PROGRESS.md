# Ringkasan Progress Proyek — Restu Bunda Snack E-Commerce

**Stack:** Laravel + Tailwind CSS + Alpine.js + Vite + MySQL (`restu_bunda`)  
**Tema Warna:** `#F1BC36` (Primary Brand) & `#F1F1F1` (Canvas/Secondary) | **Font:** Plus Jakarta Sans

---

## 1. Pekerjaan yang Sudah Diselesaikan

### A. Halaman Publik & Katalog (`home` & `katalog`)

- Mengarahkan route utama `/` ke `resources/views/home.blade.php` (`name: home`) dan `/katalog` ke `resources/views/katalog.blade.php` (`Produk::all()`, `TokoMitra::all()`).
- Menyamakan navbar di `home.blade.php` dan `katalog.blade.php` menggunakan komponen bersama `resources/views/components/navbar.blade.php` dengan `@view-transition { navigation: auto; }` di `resources/css/app.css`.
- Menghapus search bar dan tombol keranjang khusus pada halaman `home.blade.php`.
- Mengembalikan UI `katalog.blade.php`: section **Promo Hemat**, **3 Kartu Jaminan Kualitas**, **Footer 4 kolom** (`bg-[#F1F1F1]`), peta mitra Leaflet.js, filter produk, drawer keranjang (`rb_cart`), serta mengaktifkan modal checkout (`cart-checkout-modal.blade.php`).

### B. Autentikasi, Redirect, & UI Login/Register

- Memperbaiki redirect login pada `AuthenticatedSessionController::store()`:
    - Role `owner` / `mitra` langsung diarahkan ke `route('dashboard')` (`/owner/dashboard`) — bukan `redirect()->intended(...)` agar tidak terbelokkan ke `/`.
    - Role `pelanggan` diarahkan ke `route('katalog')`.
    - Logout `owner` diarahkan ke `login`, non-owner ke `home`.
- Memperbarui tampilan `resources/views/layouts/guest.blade.php`:
    - Membungkus logo _Restu Bunda Snack_ ke dalam header kartu putih yang terhubung langsung (`border-b border-gray-100`) ke kontainer form.
- Memperbarui `resources/views/auth/login.blade.php` dan `resources/views/auth/register.blade.php`:
    - Menambahkan tombol **Kembali** tepat di bawah tombol **Masuk / Daftar** dengan bentuk seragam (`w-full rounded-xl py-2.5 text-sm font-semibold`), background `#F1F1F1`, outline & teks `#F1BC36`, dan target kembali ke halaman terakhir (`url()->previous()`, fallback ke `route('home')`).

### C. Struktur Halaman & Sidebar Panel Owner (6 Halaman)

- Menyesuaikan route setelah 4 file dipindahkan ke `resources/views/owner/` (`dashboard`, `master-produk`, `retail-b2c`, `titip-jual-b2b`) serta 2 halaman baru (`kelola-mitra`, `laporan-keuangan`).
- Mengubah URL dashboard utama menjadi `/owner/dashboard` (`name: dashboard` → `OwnerController@index`).
- Menyamakan sidebar di seluruh **6 halaman owner** agar statis tanpa scroll (`lg:h-screen`, hanya `<main>` yang scroll dengan `lg:overflow-y-auto`) dan seluruh menu saling terhubung.
- Menghapus tombol **+ Tambah Produk Baru** di `owner/dashboard.blade.php` agar halaman utama fokus untuk ringkasan & monitoring.

### D. Backend & UI CRUD `Master Produk & Stok`

- Menjalankan migrasi `database/migrations/2026_11_29_134850_add_gambar_to_produk_table.php` (menambah kolom `gambar` & `deskripsi` ke tabel `produk` MySQL) dan mengaktifkan `php artisan storage:link`.
- Menambahkan `'gambar'` dan `'deskripsi'` ke `$fillable` pada `app/Models/Produk.php`.
- Mengupdate `app/Http/Controllers/OwnerController.php`:
    - Menambah `masterProduk()` untuk mengirim `$daftarProduk` ke `owner.master-produk`.
    - Menambah `validateProdukData()` untuk validasi & penyimpanan upload foto (`foto_produk` → kolom `gambar` di `storage/app/public/produk`).
    - Memperbarui `storeProduk()`, `updateProduk()`, dan `destroyProduk()` agar menghapus foto lama saat diganti/dihapus serta redirect ke `route('owner.master-produk')`.
- Menghubungkan route `GET /owner/master-produk` ke `OwnerController@masterProduk` di dalam grup middleware `auth` & `verified` pada `routes/web.php`.
- Memperbarui `resources/views/owner/master-produk.blade.php`:
    - Sinkronisasi field `gambar` pada tabel dan pratinjau edit modal (sejalan dengan `katalog.blade.php`).
    - Proteksi anti double-submit (`submitting`) pada form tambah produk.
    - Modal konfirmasi hapus produk bertema `#F1BC36` / `#F1F1F1` dengan animasi `x-transition` Alpine.js (menggantikan `confirm()` bawaan browser).
    - Floating alert notifikasi sukses (`session('success')`) dengan animasi dan auto-dismiss.

---

## 2. Daftar File yang Diubah / Ditambahkan

| File                                                                   | Ringkasan Perubahan                                                                                                                 |
| ---------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------- |
| `routes/web.php`                                                       | Route `/`, `/katalog`, `/owner/dashboard`, `owner.master-produk` via `OwnerController@masterProduk`, serta route view owner lainnya |
| `app/Http/Controllers/Auth/AuthenticatedSessionController.php`         | Redirect login `owner`/`mitra` langsung ke `route('dashboard')`                                                                     |
| `app/Http/Controllers/OwnerController.php`                             | Method `masterProduk()`, `validateProdukData()`, upload/hapus `gambar` produk, redirect ke `owner.master-produk`                    |
| `app/Models/Produk.php`                                                | Menambah `'gambar'` dan `'deskripsi'` ke `$fillable`                                                                                |
| `database/migrations/2026_11_29_134850_add_gambar_to_produk_table.php` | Migrasi tambah kolom `gambar` & `deskripsi` pada tabel `produk`                                                                     |
| `resources/views/layouts/guest.blade.php`                              | Header logo terhubung ke kontainer kartu form                                                                                       |
| `resources/views/auth/login.blade.php`                                 | Tombol **Kembali** di bawah tombol **Masuk** (`bg-[#F1F1F1]`, border & teks `#F1BC36`)                                              |
| `resources/views/auth/register.blade.php`                              | Tombol **Kembali** di bawah tombol **Daftar** (`bg-[#F1F1F1]`, border & teks `#F1BC36`)                                             |
| `resources/views/owner/dashboard.blade.php`                            | Sidebar statis 6 menu terhubung, hapus tombol tambah produk                                                                         |
| `resources/views/owner/master-produk.blade.php`                        | Sidebar statis 6 menu, field `gambar`, anti double-submit, modal hapus custom, floating alert sukses                                |
| `resources/views/owner/retail-b2c.blade.php`                           | Sidebar statis 6 menu terhubung                                                                                                     |
| `resources/views/owner/titip-jual-b2b.blade.php`                       | Sidebar statis 6 menu terhubung                                                                                                     |
| `resources/views/owner/kelola-mitra.blade.php`                         | Sidebar statis 6 menu terhubung                                                                                                     |
| `resources/views/owner/laporan-keuangan.blade.php`                     | Sidebar statis 6 menu terhubung                                                                                                     |
| `resources/views/components/navbar.blade.php`                          | Navbar publik bersama `home` & `katalog`                                                                                            |
| `resources/views/home.blade.php` & `resources/views/katalog.blade.php` | Penyesuaian navbar, `rb_cart`, modal checkout, UI promo/jaminan/footer                                                              |

---

## 3. Masalah / Kekurangan yang Masih Tersisa

1. **Dropdown Role pada Register Belum Diproses Backend:**
    - `resources/views/auth/register.blade.php` memiliki pilihan `role` (`pelanggan` / `mitra`), namun `RegisteredUserController::store()` masih meng-hardcode `'id_role' => 3` (`pelanggan`) dan selalu redirect ke `katalog`.
2. **4 Halaman Owner Belum Terhubung ke Controller/Database & Middleware `auth`:**
    - Route `owner.retail-b2c`, `owner.titip-jual-b2b`, `owner.kelola-mitra`, dan `owner.laporan-keuangan` di `routes/web.php` masih me-return view langsung tanpa data dari controller dan berada di luar grup middleware `auth`.
3. **Toggle Status Produk (`Tayang / Disembunyikan`) Belum Persisten:**
    - Toggle pada tabel `owner/master-produk.blade.php` baru mengubah state Alpine lokal (`isTayang`), belum menyimpan kolom status aktif ke database maupun memfilter tampilan di `/katalog`.
4. **Proteksi Role (RBAC Middleware) Belum Ada:**
    - Route `/owner/*` baru dilindungi `auth` & `verified`, belum membatasi akses berdasarkan role (`owner` vs `mitra` vs `pelanggan`).
5. **Halaman Mitra B2B & Fitur Proposal Lanjutan:**
    - `resources/views/mitra/dashboard-mitra.blade.php` belum terhubung ke route/controller, serta fitur proposal lanjutan (QR Code titip jual, cetak bon PDF, Midtrans Snap, AI Chatbot, riwayat pesanan pelanggan) belum diimplementasikan.
6. **PHPUnit Test Bawaan Breeze:**
    - `AuthenticationTest.php` memakai `RefreshDatabase` SQLite in-memory yang belum kompatibel dengan tabel custom `pengguna`.

---

## 4. Langkah Selanjutnya yang Harus Dilakukan

1. **Perbaiki `RegisteredUserController::store()`:** Validasi `role` (`pelanggan` / `mitra`), petakan ke `id_role` yang sesuai, dan arahkan redirect setelah register sesuai role.
2. **Tambahkan Middleware RBAC:** Buat middleware cek role (`owner`, `mitra`, `pelanggan`) dan pindahkan seluruh route `/owner/*` ke dalam grup `auth` + middleware `owner`.
3. **Sambungkan Backend 4 Halaman Owner Lainnya:** Buat method controller di `OwnerController` untuk `retail-b2c`, `titip-jual-b2b`, `kelola-mitra`, dan `laporan-keuangan` (termasuk CRUD mitra, pengelolaan nota konsinyasi, rekap & ekspor laporan).
4. **Persistenkan Toggle Produk (Opsional):** Tambah kolom `is_aktif` di tabel `produk` jika ingin toggle di `master-produk` menyembunyikan produk dari `/katalog`.
5. **Sambungkan Portal Mitra B2B & Riwayat Pesanan Pelanggan:** Hubungkan `mitra/dashboard-mitra.blade.php`, konfirmasi stok titipan/QR, cetak PDF, dan halaman riwayat transaksi pelanggan B2C.
