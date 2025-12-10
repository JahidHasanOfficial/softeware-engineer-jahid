<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::create([
            'site_title' => 'Portfolio Pro',
            'tagline' => 'Professional Portfolio Website',
            'primary_email' => 'contact@example.com',
            'phone' => '+1234567890',
            'timezone' => 'Asia/Dhaka',
            'footer_text' => '© 2025 Portfolio Pro. All rights reserved.',
        ]);
    }
}

