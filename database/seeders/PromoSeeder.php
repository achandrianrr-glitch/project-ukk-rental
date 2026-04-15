<?php

namespace Database\Seeders;

use App\Models\Promo;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    public function run(): void
    {
        $promos = [
            [
                'code' => 'HEMAT10',
                'name' => 'Diskon 10%',
                'description' => 'Diskon 10% untuk rental minimum 100 ribu.',
                'type' => 'percentage',
                'value' => 10,
                'min_rental' => 100000,
                'max_discount' => 50000,
                'usage_limit' => 100,
                'limit_per_user' => 1,
            ],
            [
                'code' => 'CAMP50K',
                'name' => 'Potongan 50K',
                'description' => 'Potongan langsung 50 ribu.',
                'type' => 'fixed',
                'value' => 50000,
                'min_rental' => 250000,
                'max_discount' => null,
                'usage_limit' => 50,
                'limit_per_user' => 1,
            ],
        ];

        foreach ($promos as $promo) {
            Promo::updateOrCreate(
                ['code' => $promo['code']],
                [
                    'name' => $promo['name'],
                    'description' => $promo['description'],
                    'type' => $promo['type'],
                    'value' => $promo['value'],
                    'min_rental' => $promo['min_rental'],
                    'max_discount' => $promo['max_discount'],
                    'usage_limit' => $promo['usage_limit'],
                    'used_count' => 0,
                    'limit_per_user' => $promo['limit_per_user'],
                    'is_active' => true,
                    'valid_from' => now()->subDay(),
                    'valid_until' => now()->addMonths(3),
                ]
            );
        }
    }
}
