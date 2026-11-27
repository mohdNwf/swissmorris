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
            'header_logo_alt' => config('app.name'),
            'contact_number' => '+1 000 000 0000',
            'alternate_number' => null,
            'header_button_text' => 'Shop Now',
            'header_button_link' => '/',
            'footer_logo_alt' => config('app.name'),
            'brand_title' => 'Our Brands',
            'latest_product_title' => 'Latest Watches',
        ]);
    }
}
