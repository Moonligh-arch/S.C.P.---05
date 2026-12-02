<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            CourierSeeder::class,
            UserSeeder::class,
            ShippingMethodSeeder::class,
            KatalogSeeder::class,
            SpesifikasiSeeder::class,
        ]);
    }
}
