<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'nama_produk' => 'Keripik Balado',
                'harga_retail' => 15000,
                'harga_setor' => 12500,
                'komisi_mitra' => 2500,
                'stok_gudang' => 100,
            ],
            [
                'nama_produk' => 'Keripik Roda Gandeng',
                'harga_retail' => 10000,
                'harga_setor' => 8500,
                'komisi_mitra' => 1500,
                'stok_gudang' => 120,
            ],
            [
                'nama_produk' => 'Keripik 88',
                'harga_retail' => 15000,
                'harga_setor' => 12500,
                'komisi_mitra' => 2500,
                'stok_gudang' => 80,
            ],
            [
                'nama_produk' => 'Keripik Seblak',
                'harga_retail' => 10000,
                'harga_setor' => 8500,
                'komisi_mitra' => 1500,
                'stok_gudang' => 90,
            ],
            [
                'nama_produk' => 'Keripik Tempe',
                'harga_retail' => 15000,
                'harga_setor' => 12500,
                'komisi_mitra' => 2500,
                'stok_gudang' => 60,
            ],
            [
                'nama_produk' => 'Pisang Salai',
                'harga_retail' => 15000,
                'harga_setor' => 12500,
                'komisi_mitra' => 2500,
                'stok_gudang' => 75,
            ],
        ];

        foreach ($products as $item) {
            Produk::firstOrCreate(['nama_produk' => $item['nama_produk']], $item);
        }
    }
}
