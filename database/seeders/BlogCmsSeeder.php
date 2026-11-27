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
            'hero_title' => 'Stories from the World of Watches',
            'hero_description' => '<p>Buying guides, care tips and the craftsmanship behind every timepiece.</p>',
            'hero_category_title' => 'Popular:',
            'blogs_title' => 'Explore Topics',
            'meta_title' => 'Blog',
            'meta_description' => 'Watch guides, care tips and news.',
        ]);
    }
}
