<?php

namespace Database\Seeders;

use App\Models\ShippingMethod;
use Illuminate\Database\Seeder;

class ShippingMethodSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['service_name' => 'JNE Reguler', 'shipping_cost' => 15000, 'estimated_days' => 3],
            ['service_name' => 'SiCepat BEST', 'shipping_cost' => 20000, 'estimated_days' => 2],
        ] as $method) {
            ShippingMethod::updateOrCreate(
                ['service_name' => $method['service_name']],
                $method + ['is_active' => true]
            );
        }
    }
}
