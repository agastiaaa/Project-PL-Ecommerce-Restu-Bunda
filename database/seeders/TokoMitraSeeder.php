<?php

namespace Database\Seeders;

use App\Models\TokoMitra;
use App\Models\User;
use Illuminate\Database\Seeder;

class TokoMitraSeeder extends Seeder
{
    public function run(): void
    {
        $userBudi = User::where('email', 'warungberkah@gmail.com')->first();
        $userSiti = User::where('email', 'tokoriau@gmail.com')->first();

        if ($userBudi) {
            TokoMitra::firstOrCreate(
                ['id_pengguna' => $userBudi->id_pengguna],
                [
                    'nama_toko' => 'Warung Berkah Panam',
                    'alamat' => 'Jl. HR. Soebrantas No. 45, Panam, Pekanbaru',
                    'latitude' => 0.47214600,
                    'longitude' => 101.37894200,
                ]
            );
        }

        if ($userSiti) {
            TokoMitra::firstOrCreate(
                ['id_pengguna' => $userSiti->id_pengguna],
                [
                    'nama_toko' => 'Toko Oleh-Oleh Riau Mandiri',
                    'alamat' => 'Jl. Jenderal Sudirman No. 112, Pekanbaru',
                    'latitude' => 0.51862500,
                    'longitude' => 101.44851200,
                ]
            );
        }
    }
}
