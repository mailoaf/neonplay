<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            'store_name' => 'Neon Play Rental',
            'store_email' => 'contact@neonplay.com',
            'store_phone' => '+62 812-3456-7890',
            'store_address' => 'Jl. Cyberpunk No. 2077, Neo City',
            'tax_rate' => '10',
            'delivery_fee' => '15000',
            'bank_name' => 'BANK BCA',
            'bank_account' => '1234567890',
            'bank_holder' => 'NEON PLAY ADMIN',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
