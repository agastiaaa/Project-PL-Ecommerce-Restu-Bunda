<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\TitipJual;
use App\Models\TokoMitra;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OwnerController extends Controller
{
    /**
     * Tampilkan Halaman Dashboard Utama Owner
     */
    public function index(): View
    {
        $totalPenjualan = Pesanan::where('status_bayar', 'selesai')->sum('total_bayar');
        $totalPesananCount = Pesanan::count();
        $pesananPerluDiprosesCount = Pesanan::whereIn('status_bayar', ['menunggu_pembayaran', 'diproses'])->count();
        $totalMitraCount = TokoMitra::count();
        $totalSetoranKonsinyasi = TitipJual::where('status_nota', 'selesai')->sum('total_setoran_owner');

        // Peringatan stok kritis (stok <= 20)
        $stokKritisList = Produk::where('stok_gudang', '<=', 20)->get();

        // Daftar Produk Master
        $daftarProduk = Produk::latest('id_produk')->get();

        // Daftar Transaksi Pesanan B2C Terkini
        $daftarPesanan = Pesanan::with(['pengguna', 'detailPesanan.produk'])
            ->latest('id_pesanan')
            ->get();

        // Log Riwayat Rollback / Pembatalan Pesanan
        $riwayatRollback = Pesanan::where('status_bayar', 'dibatalkan')
            ->with(['pengguna', 'detailPesanan.produk'])
            ->latest('updated_at')
            ->take(5)
            ->get();

        return view('owner.dashboard', compact(
            'totalPenjualan',
            'totalPesananCount',
            'pesananPerluDiprosesCount',
            'totalMitraCount',
            'totalSetoranKonsinyasi',
            'stokKritisList',
            'daftarProduk',
            'daftarPesanan',
            'riwayatRollback'
        ));
    }

    /**
     * Tampilkan Halaman Master Produk & Inventori Gudang
     */
    public function masterProduk(): View
    {
        $daftarProduk = Produk::latest('id_produk')->get();

        return view('owner.master-produk', compact('daftarProduk'));
    }

    /**
     * Validasi input produk & simpan foto jika ada
     */
    private function validateProdukData(Request $request, ?Produk $produk = null): array
    {
        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:150'],
            'foto_produk' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'harga_retail' => ['required', 'numeric', 'min:0'],
            'harga_setor' => ['required', 'numeric', 'min:0'],
            'komisi_mitra' => ['required', 'numeric', 'min:0'],
            'stok_gudang' => ['required', 'integer', 'min:0'],
        ]);

        unset($validated['foto_produk']);

        if ($request->hasFile('foto_produk')) {
            if ($produk && $produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $validated['gambar'] = $request->file('foto_produk')->store('produk', 'public');
        }

        return $validated;
    }

    /**
     * Input Produk Baru ke Gudang & Etalase
     */
    public function storeProduk(Request $request): RedirectResponse
    {
        $data = $this->validateProdukData($request);

        Produk::create($data);

        return redirect()->route('owner.master-produk')->with('success', 'Produk "' . $data['nama_produk'] . '" berhasil ditambahkan ke etalase & gudang!');
    }

    /**
     * Update Produk & Stok Gudang
     */
    public function updateProduk(Request $request, Produk $produk): RedirectResponse
    {
        $data = $this->validateProdukData($request, $produk);

        $produk->update($data);

        return redirect()->route('owner.master-produk')->with('success', 'Data produk "' . $produk->nama_produk . '" berhasil diperbarui!');
    }

    /**
     * Hapus Produk
     */
    public function destroyProduk(Produk $produk): RedirectResponse
    {
        $nama = $produk->nama_produk;

        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('owner.master-produk')->with('success', 'Produk "' . $nama . '" berhasil dihapus dari sistem.');
    }

    /**
     * Update Status Transaksi Pesanan (misal ke Diproses atau Selesai)
     */
    public function updateStatusPesanan(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $validated = $request->validate([
            'status_bayar' => ['required', 'in:menunggu_pembayaran,diproses,selesai'],
        ]);

        $pesanan->update([
            'status_bayar' => $validated['status_bayar'],
        ]);

        return redirect()->route('dashboard')->with('success', 'Status pesanan #' . $pesanan->kode_pesanan . ' berhasil diubah menjadi ' . strtoupper($validated['status_bayar']) . '!');
    }

    /**
     * Pembatalan Pesanan oleh Owner dengan Rollback Stok Otomatis (State Pattern & DB::transaction)
     */
    public function batalkanPesanan(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $request->validate([
            'alasan_batal' => ['required', 'string', 'max:500'],
        ]);

        if ($pesanan->status_bayar === 'dibatalkan') {
            return redirect()->route('dashboard')->with('error', 'Pesanan ini sudah dibatalkan sebelumnya.');
        }

        DB::transaction(function () use ($pesanan, $request) {
            // 1. Eksekusi Rollback Stok Otomatis ke Basis Data untuk Setiap Item
            foreach ($pesanan->detailPesanan as $item) {
                if ($item->produk) {
                    $item->produk->increment('stok_gudang', $item->jumlah_beli);
                }
            }

            // 2. Ubah Status Menjadi Dibatalkan dan Catat Alasan
            $pesanan->update([
                'status_bayar' => 'dibatalkan',
                'alasan_batal' => $request->alasan_batal,
            ]);
        });

        return redirect()->route('dashboard')->with('success', 'Pesanan #' . $pesanan->kode_pesanan . ' telah dibatalkan, dan stok seluruh barang telah di-rollback otomatis ke gudang!');
    }
}
