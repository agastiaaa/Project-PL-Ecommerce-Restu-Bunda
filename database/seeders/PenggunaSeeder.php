<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        // 1. Akun Owner / Admin Utama (Keluarga Restu Bunda & Tim Mahasiswa)
        $owners = [
            [
                'id_role' => 1,
                'nama_lengkap' => 'Owner Restu Bunda',
                'email' => 'owner.restubunda@gmail.com',
                'kata_sandi' => $password,
                'no_hp' => '081234567890',
            ],
            [
                'id_role' => 1,
                'nama_lengkap' => 'Agastia Arya Putra',
                'email' => 'agastiaaryaputra@gmail.com',
                'kata_sandi' => $password,
                'no_hp' => '081200000001',
            ],
            [
                'id_role' => 1,
                'nama_lengkap' => 'Muhammad Abib Muhaimin',
                'email' => 'abibmuhaimin@gmail.com',
                'kata_sandi' => $password,
                'no_hp' => '081200000002',
            ],
            [
                'id_role' => 1,
                'nama_lengkap' => 'Rahmad Juniko',
                'email' => 'rahmadjuniko@gmail.com',
                'kata_sandi' => $password,
                'no_hp' => '081200000003',
            ],
        ];

        foreach ($owners as $owner) {
            User::updateOrCreate(['email' => $owner['email']], $owner);
        }

        // 2. Akun Mitra Warung
        $mitras = [
            [
                'id_role' => 2,
                'nama_lengkap' => 'Pak Budi (Warung Berkah)',
                'email' => 'warungberkah@gmail.com',
                'kata_sandi' => $password,
                'no_hp' => '081398765432',
            ],
            [
                'id_role' => 2,
                'nama_lengkap' => 'Bu Siti (Toko Riau Mandiri)',
                'email' => 'tokoriau@gmail.com',
                'kata_sandi' => $password,
                'no_hp' => '081211223344',
            ],
        ];

        foreach ($mitras as $mitra) {
            User::updateOrCreate(['email' => $mitra['email']], $mitra);
        }

        // 3. Akun Pelanggan (B2C)
        $pelanggans = [
            [
                'id_role' => 3,
                'nama_lengkap' => 'Rian Pelanggan',
                'email' => 'rianpelanggan@gmail.com',
                'kata_sandi' => $password,
                'no_hp' => '085277889900',
            ],
        ];

        foreach ($pelanggans as $pelanggan) {
            User::updateOrCreate(['email' => $pelanggan['email']], $pelanggan);
        }
    }
}
