<?php

namespace Database\Seeders;

use App\Models\BlogCms;
use Illuminate\Database\Seeder;

class BlogCmsSeeder extends Seeder
{
    public function run(): void
    {
        if (BlogCms::exists()) {
            return;
        }

        BlogCms::create([
            'hero_banner_image' => 'assets/images/blog/banner.png', // upload in Admin → CMS Pages → Blog Page
            'hero_banner_image_alt' => 'Luxury watches on display',
            'hero_title' => 'Stories from the World of Watches',
            'hero_description' => '<p>Buying guides, care tips and the craftsmanship behind every timepiece.</p>',
            'blogs_title' => 'Explore Topics',
            'meta_title' => 'Blog',
            'meta_description' => 'Watch guides, care tips and news.',
        ]);
    }
}
