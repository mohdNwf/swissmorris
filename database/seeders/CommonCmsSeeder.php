<?php

namespace Database\Seeders;

use App\Models\CommonCms;
use Illuminate\Database\Seeder;

class CommonCmsSeeder extends Seeder
{
    public function run(): void
    {
        if (CommonCms::exists()) {
            return;
        }

        CommonCms::create([
            'header_logo' => 'assets/images/default/logo-header.png',
            'header_logo_alt' => config('app.name'),
            'contact_number' => '+1 000 000 0000',
            'alternate_number' => null,
            'header_button_text' => 'Shop Now',
            'header_button_link' => '/',
            'footer_logo' => 'assets/images/default/logo-white.png',
            'footer_logo_alt' => config('app.name'),
            'brand_title' => 'Our Brands',
            'latest_product_title' => 'Latest Watches',
            'footer_description' => 'Authentic luxury timepieces from the world\'s finest watchmakers, with expert advice and after-sales care.',
            'footer_contact_title' => 'Get in Touch',
            'footer_phone' => null, // empty = header contact number
            'footer_email' => 'hello@example.com',
            'footer_legal_title' => 'Policies',
            'copyright_text' => null, // empty = "{app name}. All rights reserved."
        ]);
    }
}
