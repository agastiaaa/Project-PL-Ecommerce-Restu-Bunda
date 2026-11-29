<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenis_pengiriman' => ['required', 'in:ambil_sendiri,kurir_toko,ojol_manual'],
            'metode_pembayaran' => ['nullable', 'in:midtrans,transfer_manual,cod'],
            'alamat_pengiriman' => ['nullable', 'string', 'max:500'],
            'armada_ojol' => ['nullable', 'string', 'max:50'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_produk' => ['required', 'integer', 'exists:produk,id_produk'],
            'items.*.jumlah_beli' => ['required', 'integer', 'min:1'],
        ]);

        if ($validated['jenis_pengiriman'] !== 'ambil_sendiri' && blank($validated['alamat_pengiriman'] ?? null)) {
            throw ValidationException::withMessages([
                'alamat_pengiriman' => 'Alamat pengantaran wajib diisi untuk pengiriman ini.',
            ]);
        }

        $pesanan = DB::transaction(function () use ($validated) {
            $subtotal = 0;
            $preparedItems = [];

            foreach ($validated['items'] as $item) {
                $produk = Produk::lockForUpdate()->findOrFail($item['id_produk']);
                $qty = (int) $item['jumlah_beli'];

                if ($produk->stok_gudang < $qty) {
                    throw ValidationException::withMessages([
                        'stok' => "Stok {$produk->nama_produk} tidak mencukupi (tersisa {$produk->stok_gudang}).",
                    ]);
                }

                $hargaSatuan = (float) $produk->harga_retail;
                $subtotal += $hargaSatuan * $qty;

                $preparedItems[] = [
                    'produk' => $produk,
                    'jumlah_beli' => $qty,
                    'harga_satuan' => $hargaSatuan,
                ];
            }

            $ongkir = $validated['jenis_pengiriman'] === 'kurir_toko' ? 10000 : 0;
            $totalBayar = $subtotal + $ongkir;

            $statusBayar = ($validated['metode_pembayaran'] ?? 'midtrans') === 'cod'
                ? 'diproses'
                : 'menunggu_pembayaran';

            $pesanan = Pesanan::create([
                'id_pengguna' => Auth::id(),
                'kode_pesanan' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'total_bayar' => $totalBayar,
                'jenis_pengiriman' => $validated['jenis_pengiriman'],
                'status_bayar' => $statusBayar,
            ]);

            foreach ($preparedItems as $row) {
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_produk' => $row['produk']->id_produk,
                    'jumlah_beli' => $row['jumlah_beli'],
                    'harga_satuan' => $row['harga_satuan'],
                ]);

                $row['produk']->decrement('stok_gudang', $row['jumlah_beli']);
            }

            return $pesanan;
        });

        return redirect()->route('katalog')->with(
            'checkout_success',
            "Pesanan {$pesanan->kode_pesanan} berhasil dibuat dengan total Rp " . number_format((float) $pesanan->total_bayar, 0, ',', '.') . '.'
        );
    }
}
