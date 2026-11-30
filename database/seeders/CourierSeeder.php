<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class CourierSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'kurir@scp05.com'],
            [
                'name' => 'Kurir SCP-05',
                'password' => 'password',
                'role' => User::ROLE_KURIR,
                'telepon' => '081234567891',
            ]
        );
    }
}
