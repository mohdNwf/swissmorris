<?php

namespace Database\Seeders;

use App\Models\ProductCms;
use Illuminate\Database\Seeder;

class ProductCmsSeeder extends Seeder
{
    public function run(): void
    {
        if (ProductCms::exists()) {
            return;
        }

        ProductCms::create([
            'banner_title' => 'Luxury Watches',
            'banner_image' => 'assets/images/product/banner.png',
            'banner_image_alt' => 'Luxury watches collection',
            'meta_title' => 'Buy Luxury Watches Online',
            'meta_description' => 'Explore our collection of luxury watches from the world\'s finest brands.',
        ]);
    }
}
