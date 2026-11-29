<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['id_role' => 1, 'nama' => 'owner'],
            ['id_role' => 2, 'nama' => 'mitra'],
            ['id_role' => 3, 'nama' => 'pelanggan'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['id_role' => $role['id_role']], $role);
        }
    }
}
