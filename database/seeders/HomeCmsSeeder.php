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
            // Images ship in public/assets/images/home (getImage() falls back to asset())
            'hero_slides' => [
                [
                    'image' => 'assets/images/home/Hero-slide-1.png',
                    'image_alt' => 'Luxury watches',
                    'title' => 'Timeless Elegance',
                    'description' => 'Discover the world\'s finest watchmakers under one roof.',
                    'button_text' => 'Shop Watches',
                    'button_link' => '/watches',
                ],
                [
                    'image' => 'assets/images/home/Hero-slide-2.png',
                    'image_alt' => 'New arrivals',
                    'title' => 'New Arrivals',
                    'description' => 'The latest references from the world\'s leading maisons.',
                    'button_text' => 'Explore',
                    'button_link' => '/watches',
                ],
                [
                    'image' => 'assets/images/home/Hero-slide-3.png',
                    'image_alt' => 'Watch servicing',
                    'title' => 'Expert Servicing',
                    'description' => 'Factory-trained watchmakers for every brand we sell.',
                    'button_text' => 'Contact Us',
                    'button_link' => '/contact-us',
                ],
            ],
            'statistics_background_image' => 'assets/images/home/Stats-background.png',
            'statistics_background_image_alt' => 'Watch boutique interior',
            'new_arrival_pretitle' => 'Just In',
            'new_arrival_title' => 'New Arrivals',
            'new_arrival_button_text' => 'View all',
            'featured_pretitle' => 'Handpicked',
            'featured_title' => 'Featured Watches',
            'featured_button_text' => 'Explore the Collection',
            'brand_pretitle' => 'Our Maisons',
            'brand_title' => 'Shop by Brand',
            'testimonial_pretitle' => 'Testimonials',
            'testimonial_title' => 'What Our Customers Say',
            'blog_pretitle' => 'The Watch Guide',
            'blog_title' => 'Latest Stories',
            'blog_button_text' => 'All articles',
            'statistics' => [
                ['count' => '25+', 'title' => 'Years of Experience'],
                ['count' => '50+', 'title' => 'Luxury Brands'],
                ['count' => '10K+', 'title' => 'Happy Customers'],
            ],
            'shop_image' => 'assets/images/home/Shop-boutique.png',
            'shop_image_alt' => 'Our boutique',
            'shop_title' => 'Visit Our Boutique',
            'shop_location' => 'Your store address',
            'shop_button_text' => 'Book an Appointment',
            'meta_title' => config('app.name'),
        ]);
    }
}
