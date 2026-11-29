<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@scp05.com'],
            [
                'name' => 'Admin SCP-05',
                'password' => 'password',
                'role' => User::ROLE_ADMIN,
                'telepon' => '081234567890',
            ]
        );
    }
}
