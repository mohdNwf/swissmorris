<?php

namespace Database\Seeders;

use App\Models\HomeCms;
use Illuminate\Database\Seeder;

class HomeCmsSeeder extends Seeder
{
    public function run(): void
    {
        if (HomeCms::exists()) {
            return;
        }

        HomeCms::create([
            'hero_slides' => [], // slides need images: add them in the admin
            'new_arrival_title' => 'New Arrivals',
            'featured_title' => 'Featured Watches',
            'brand_title' => 'Shop by Brand',
            'blog_pretitle' => 'The Watch Guide',
            'blog_title' => 'Latest Stories',
            'statistics' => [
                ['count' => '25+', 'title' => 'Years of Experience'],
                ['count' => '50+', 'title' => 'Luxury Brands'],
                ['count' => '10K+', 'title' => 'Happy Customers'],
            ],
            'shop_title' => 'Visit Our Boutique',
            'shop_location' => 'Your store address',
            'meta_title' => config('app.name'),
        ]);
    }
}
