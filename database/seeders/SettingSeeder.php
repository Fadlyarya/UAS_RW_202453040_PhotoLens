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
        if (Setting::count() === 0) {
            Setting::create([
                'brand_name' => 'Lensa Studio',
                'phone' => '6281234567890',
                'logo' => null,
                'email' => 'halo@lensastudio.com',
                'address' => 'Jl. Kemang Timur No. 28, Mampang Prapatan, Jakarta Selatan 12730',
                'hours_monday' => 'Tutup (Maintenance Studio)',
                'hours_weekday' => '09.00 – 18.00 WIB',
                'hours_weekend' => '08.00 – 19.00 WIB',
            ]);
        }
    }
}
