<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Seed akun admin default
        $this->call(AdminSeeder::class);
        $this->call(CourierSeeder::class);
        $this->call(ShippingMethodSeeder::class);

        // Seed data katalog (merek, kategori, produk, varian, spesifikasi)
        $this->call(KatalogSeeder::class);
        $this->call(SpesifikasiSeeder::class);
    }
}
