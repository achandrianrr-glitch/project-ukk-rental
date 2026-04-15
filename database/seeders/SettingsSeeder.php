<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'app_name', 'value' => 'Hiko', 'label' => 'Nama Aplikasi', 'type' => 'text', 'group' => 'general'],
            ['key' => 'app_tagline', 'value' => 'Lengkap. Terpercaya. Siap Mendaki.', 'label' => 'Tagline', 'type' => 'text', 'group' => 'general'],
            ['key' => 'store_address', 'value' => 'Jl. Sumberingin Desa. Wringinsongo', 'label' => 'Alamat Toko', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'store_phone', 'value' => '081234567890', 'label' => 'Telepon Toko', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'store_email', 'value' => 'hikogroup@gmail.com', 'label' => 'Email Toko', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'store_lat', 'value' => '-7.996967768924566', 'label' => 'Latitude', 'type' => 'text', 'group' => 'store'],
            ['key' => 'store_lng', 'value' => '112.74546919689821', 'label' => 'Longitude', 'type' => 'text', 'group' => 'store'],
            ['key' => 'wa_number', 'value' => '6281234567890', 'label' => 'WhatsApp', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'wa_greeting', 'value' => 'Hello Admin Hiko, saya ingin Bertanya & Menyewa.', 'label' => 'Sapaan WhatsApp', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com/xx.axcyl?igsh=MTF6eTUzNjk5cGlsNg', 'label' => 'Instagram', 'type' => 'text', 'group' => 'social'],
            ['key' => 'facebook_url', 'value' => 'https://facebook.com/gearhike', 'label' => 'Facebook', 'type' => 'text', 'group' => 'social'],
            ['key' => 'tiktok_url', 'value' => 'https://tiktok.com/@rianagatha', 'label' => 'TikTok', 'type' => 'text', 'group' => 'social'],
            ['key' => 'opening_hours', 'value' => json_encode(['mon-sun' => '08:00-20:00']), 'label' => 'Jam Operasional', 'type' => 'json', 'group' => 'operational'],
            ['key' => 'late_fee_multiplier', 'value' => '1.5', 'label' => 'Pengali Denda Telat', 'type' => 'number', 'group' => 'operational'],
            ['key' => 'low_stock_threshold', 'value' => '2', 'label' => 'Batas Stok Kritis', 'type' => 'number', 'group' => 'operational'],
            ['key' => 'cart_expire_hours', 'value' => '4', 'label' => 'Kadaluarsa Keranjang', 'type' => 'number', 'group' => 'operational'],
            ['key' => 'bank_name', 'value' => 'Bank BCA', 'label' => 'Nama Bank', 'type' => 'text', 'group' => 'operational'],
            ['key' => 'bank_account', 'value' => '1234567890', 'label' => 'Nomor Rekening', 'type' => 'text', 'group' => 'operational'],
            ['key' => 'bank_holder', 'value' => 'Hiko Outdoor', 'label' => 'Pemilik Rekening', 'type' => 'text', 'group' => 'operational'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
