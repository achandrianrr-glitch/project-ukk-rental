<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            ['title' => 'Rental Alat Hiking Lengkap', 'subtitle' => 'Siap mendaki tanpa repot beli alat.', 'sort_order' => 1],
            ['title' => 'Booking Mudah 24 Jam', 'subtitle' => 'Pilih alat, tentukan tanggal, bayar online.', 'sort_order' => 2],
            ['title' => 'Peralatan Bersih & Terawat', 'subtitle' => 'Aman, terpercaya, dan siap pakai.', 'sort_order' => 3],
        ];

        foreach ($banners as $banner) {
            Banner::updateOrCreate(
                ['title' => $banner['title']],
                [
                    'subtitle' => $banner['subtitle'],
                    'is_active' => true,
                    'sort_order' => $banner['sort_order'],
                ]
            );
        }
    }
}
