<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        // Placeholder contact details: change them in Admin > Pengaturan.
        $defaults = [
            'contact_telegram' => 'pasukanhb_cs',
            'contact_whatsapp' => '6281234567890',
            'contact_email' => 'support@pasukanhb.test',
            'hours_open' => '09:00',
            'hours_close' => '22:00',
            'hours_timezone' => 'GMT+7',
        ];

        foreach ($defaults as $key => $value) {
            Setting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
