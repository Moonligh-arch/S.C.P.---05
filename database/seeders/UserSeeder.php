<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@scp05.test'],
            [
                'name' => 'admin SCP-05',
                'password' => 'admin123',
                'role' => User::ROLE_ADMIN,
                'telepon' => '085117256732',
            ]
        );

        User::updateOrCreate(
            ['email' => 'dhani-jelek@scp05.test'],
            [
                'name' => 'dhani jelek',
                'password' => 'password123',
                'role' => User::ROLE_PEMBELI,
                'telepon' => '085730697764',
                'alamat_pengiriman' => 'sumberejo, unnversitas jember',
                'kota' => 'jember',
                'provinsi' => 'jawa timur',
                'kode_pos' => '68742',
            ]
        );
    }
}
