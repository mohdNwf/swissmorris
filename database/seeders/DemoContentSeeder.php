<?php

namespace Database\Seeders;

use App\Models\AttributeValue;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogCms;
use App\Models\Brand;
use App\Models\CommonCms;
use App\Models\Contact;
use App\Models\ContactUsCms;
use App\Models\HomeCms;
use App\Models\Product;
use App\Models\ProductCms;
use App\Models\Testimonial;
use Database\Seeders\Demo\DemoImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Sample store content for development: brands, watches (with specifications and
 * drawn placeholder images), blogs, testimonials, enquiries and CMS images.
 *
 *   php artisan db:seed --class=DemoContentSeeder
 *
 * Safe to re-run: records are matched by name / slug, and CMS fields are only
 * filled where empty. Not part of DatabaseSeeder, so production stays clean.
 */
class DemoContentSeeder extends Seeder
{
    /** Dial / strap colour names (as in AttributeSeeder) => hex for the drawings */
    private const COLOURS = [
        'Black' => '#111827', 'Blue' => '#1e3a8a', 'White' => '#f8fafc', 'Silver' => '#cbd5e1', 'Green' => '#14532d',
        'Grey' => '#6b7280', 'Champagne' => '#e7d3a8', 'Brown' => '#5b3a1e', 'Gold' => '#c9a227', 'Mother of Pearl' => '#eef2f7',
        'Burgundy' => '#6d1a2a', 'Orange' => '#ea580c',
    ];

    private const CASE_HEX = [
        'Stainless Steel' => '#d1d5db', 'Titanium' => '#9ca3af', 'Ceramic' => '#1f2937', 'Rose Gold' => '#e0a98a',
        'Yellow Gold' => '#e3c15b', 'Carbon' => '#374151', 'Bronze' => '#b0793c',
    ];

    public function run(): void
    {
        $this->command?->info('Seeding demo brands, watches, blogs, testimonials and enquiries…');

        $brands = $this->brands();
        $this->products($brands);
        $this->blogs();
        $this->testimonials();
        $this->enquiries();
        $this->cmsImages();

        $this->command?->info('Done: '.Brand::count().' brands, '.Product::count().' watches, '.Blog::count().' blogs, '
            .Testimonial::count().' testimonials, '.Contact::count().' enquiries.');
    }

    // ------------------------------------------------------------------ Brands

    private function brands(): array
    {
        $list = ['Rolex', 'Omega', 'TAG Heuer', 'Longines', 'Tissot', 'Rado', 'IWC Schaffhausen', 'Seiko', 'Tudor', 'Breitling'];

        $brands = [];
        foreach ($list as $i => $title) {
            $brands[$title] = Brand::firstOrCreate(
                ['title' => $title],
                ['image_alt' => $title.' logo', 'sort_order' => $i + 1, 'status' => 'active']
            );
        }

        return $brands;
    }

    // ------------------------------------------------------------------ Products

    private function products(array $brands): void
    {
        // [brand, name, ref, gender, price, offer, movement, dial, case material, strap material, strap colour,
        //  case size, water resistance, watch type, case shape, features, stones, featured]
        $watches = [
            ['Rolex', 'Submariner Date', '126610LN', 'men', 1095000, null, 'Automatic', 'Black', 'Stainless Steel', 'Steel', 'Silver', '41-45 mm', '300', 'Analog', 'Round', ['Date', 'Luminous Hands', 'Screw-Down Crown'], [], true],
            ['Rolex', 'Datejust 36', '126234', 'unisex', 925000, null, 'Automatic', 'Blue', 'Stainless Steel', 'Steel', 'Silver', '36-40 mm', '100', 'Analog', 'Round', ['Date'], [], true],
            ['Rolex', 'Lady-Datejust', '279174', 'women', 845000, null, 'Automatic', 'Mother of Pearl', 'Stainless Steel', 'Steel', 'Two-Tone', '26-30 mm', '100', 'Analog', 'Round', ['Date'], ['Diamond'], false],
            ['Omega', 'Seamaster Diver 300M', '210.30.42.20.03.001', 'men', 545000, 499000, 'Automatic', 'Blue', 'Stainless Steel', 'Steel', 'Silver', '41-45 mm', '300', 'Analog', 'Round', ['Date', 'Luminous Hands'], [], true],
            ['Omega', 'Speedmaster Moonwatch', '310.30.42.50.01.002', 'men', 675000, null, 'Manual Winding', 'Black', 'Stainless Steel', 'Steel', 'Silver', '41-45 mm', '50', 'Analog', 'Round', ['Chronograph', 'Tachymeter', 'Small Seconds'], [], true],
            ['Omega', 'Constellation 29mm', '131.10.29.60.55.001', 'women', 485000, 459000, 'Automatic', 'Mother of Pearl', 'Stainless Steel', 'Steel', 'Silver', '26-30 mm', '50', 'Analog', 'Round', ['Date'], ['Diamond'], false],
            ['TAG Heuer', 'Carrera Chronograph', 'CBN2A1B.BA0643', 'men', 515000, null, 'Automatic', 'Black', 'Stainless Steel', 'Steel', 'Silver', '41-45 mm', '100', 'Analog', 'Round', ['Chronograph', 'Date', 'Tachymeter'], [], false],
            ['TAG Heuer', 'Aquaracer Professional 300', 'WBP201A.BA0632', 'men', 285000, 259000, 'Automatic', 'Blue', 'Stainless Steel', 'Steel', 'Silver', '41-45 mm', '300', 'Analog', 'Round', ['Date', 'Luminous Hands'], [], false],
            ['TAG Heuer', 'Monaco Calibre 11', 'CAW211P.FC6356', 'men', 615000, null, 'Automatic', 'Blue', 'Stainless Steel', 'Leather', 'Blue', '36-40 mm', '100', 'Analog', 'Square', ['Chronograph', 'Date'], [], true],
            ['Longines', 'Master Collection Moonphase', 'L2.909.4.78.3', 'men', 285000, null, 'Automatic', 'Silver', 'Stainless Steel', 'Leather', 'Brown', '41-45 mm', '30', 'Analog', 'Round', ['Moon Phase', 'Chronograph', 'Day-Date'], [], false],
            ['Longines', 'HydroConquest GMT', 'L3.790.4.96.6', 'men', 245000, 229000, 'Automatic', 'Green', 'Stainless Steel', 'Steel', 'Silver', '41-45 mm', '300', 'Analog', 'Round', ['GMT', 'Date'], [], false],
            ['Longines', 'DolceVita', 'L5.255.4.71.6', 'women', 165000, null, 'Quartz', 'Silver', 'Stainless Steel', 'Steel', 'Silver', '26-30 mm', '30', 'Analog', 'Rectangular', [], [], false],
            ['Tissot', 'PRX Powermatic 80', 'T137.407.11.041.00', 'men', 62000, 58500, 'Automatic', 'Blue', 'Stainless Steel', 'Steel', 'Silver', '36-40 mm', '100', 'Analog', 'Round', ['Date'], [], true],
            ['Tissot', 'Seastar 1000 Chronograph', 'T120.417.17.051.00', 'men', 48000, null, 'Quartz', 'Black', 'Stainless Steel', 'Rubber', 'Black', '41-45 mm', '300', 'Analog', 'Round', ['Chronograph', 'Date'], [], false],
            ['Tissot', 'Lovely Square', 'T058.109.33.031.00', 'women', 28500, 25900, 'Quartz', 'White', 'Rose Gold', 'Steel', 'Rose Gold', '10-25 mm', '30', 'Analog', 'Square', [], ['Swarovski Crystal'], false],
            ['Rado', 'Captain Cook High-Tech Ceramic', 'R32144162', 'men', 365000, null, 'Automatic', 'Black', 'Ceramic', 'Ceramic', 'Black', '41-45 mm', '300', 'Analog', 'Round', ['Date'], [], false],
            ['Rado', 'Centrix Diamonds', 'R30941702', 'women', 245300, 229000, 'Quartz', 'Mother of Pearl', 'Ceramic', 'Ceramic', 'White', '26-30 mm', '30', 'Analog', 'Round', [], ['Diamond'], false],
            ['IWC Schaffhausen', 'Portofino Automatic', 'IW356501', 'men', 578000, null, 'Automatic', 'Silver', 'Stainless Steel', 'Leather', 'Black', '36-40 mm', '30', 'Analog', 'Round', ['Date'], [], true],
            ['IWC Schaffhausen', 'Pilot\'s Watch Chronograph', 'IW377709', 'men', 645000, null, 'Automatic', 'Black', 'Stainless Steel', 'Leather', 'Brown', '41-45 mm', '60', 'Analog', 'Round', ['Chronograph', 'Day-Date'], [], false],
            ['Seiko', 'Prospex Alpinist', 'SPB121J1', 'men', 69500, 64900, 'Automatic', 'Green', 'Stainless Steel', 'Leather', 'Brown', '36-40 mm', '200', 'Analog', 'Round', ['Date', 'Luminous Hands'], [], false],
            ['Seiko', 'Astron GPS Solar', 'SSH109J1', 'men', 158000, null, 'Solar Powered', 'Black', 'Titanium', 'Titanium', 'Grey', '41-45 mm', '100', 'Analog-Digital', 'Round', ['World Time', 'Day-Date', 'Power Reserve Indicator'], [], false],
            ['Tudor', 'Black Bay Fifty-Eight', 'M79030B-0001', 'men', 385000, null, 'Automatic', 'Blue', 'Stainless Steel', 'Fabric', 'Blue', '36-40 mm', '200', 'Analog', 'Round', ['Luminous Hands'], [], false],
            ['Breitling', 'Navitimer B01 Chronograph 43', 'AB0138211B1P1', 'men', 815000, 775000, 'Automatic', 'Black', 'Stainless Steel', 'Leather', 'Black', '41-45 mm', '30', 'Analog', 'Round', ['Chronograph', 'Date'], [], true],
            ['Breitling', 'Superocean Automatic 36', 'A17377211C1S1', 'women', 365000, null, 'Automatic', 'Orange', 'Stainless Steel', 'Rubber', 'Orange', '36-40 mm', '300', 'Analog', 'Round', ['Date', 'Luminous Hands'], [], false],
        ];

        $valueId = function (string $code, ?string $value) {
            static $cache = [];
            if ($value === null) {
                return null;
            }

            return $cache[$code][$value] ??= AttributeValue::whereHas('attribute', fn ($q) => $q->where('code', $code))
                ->where('value', $value)->value('id');
        };

        foreach ($watches as $i => [$brand, $name, $ref, $gender, $price, $offer, $movement, $dial, $caseMat, $strapMat, $strapColour, $caseSize, $water, $type, $shape, $features, $stones, $featured]) {
            $slug = Str::slug($brand.' '.$name);
            $product = Product::withTrashed()->where('slug', $slug)->first();

            if (! $product) {
                $thumb = DemoImage::watch(
                    'products/'.$slug.'.jpg',
                    $brand,
                    self::COLOURS[$dial] ?? '#1f2937',
                    self::CASE_HEX[$caseMat] ?? '#d1d5db',
                    self::COLOURS[$strapColour] ?? ($strapColour === 'Two-Tone' ? '#c9a227' : '#334155'),
                    in_array($shape, ['Square', 'Rectangular'], true) ? 'square' : 'round'
                );
                $gallery = [
                    DemoImage::watch('products/'.$slug.'-2.jpg', $brand, self::COLOURS[$dial] ?? '#1f2937', self::CASE_HEX[$caseMat] ?? '#d1d5db', '#1f2937', in_array($shape, ['Square', 'Rectangular'], true) ? 'square' : 'round'),
                ];

                $product = Product::create([
                    'name' => $name,
                    'slug' => $slug,
                    'brand_id' => $brands[$brand]->id,
                    'reference_number' => $ref,
                    'gender' => $gender,
                    'price' => $price,
                    'offer_price' => $offer,
                    'stock_status' => $i % 9 === 8 ? 'out_of_stock' : 'in_stock',
                    'description' => '<p>The '.$brand.' '.$name.' pairs a '.strtolower($dial).' dial with a '
                        .strtolower($caseMat).' case and '.strtolower($movement).' movement. Water resistant to '.$water.' m.</p>'
                        .'<p>Comes with the original box, papers and full manufacturer warranty.</p>',
                    'thumbnail_image' => $thumb,
                    'thumbnail_image_alt' => $brand.' '.$name.' with '.strtolower($dial).' dial',
                    'images' => $gallery,
                    'is_featured' => $featured,
                    'status' => 'active',
                    'meta_title' => $brand.' '.$name.' | '.$ref,
                    'meta_description' => 'Buy the '.$brand.' '.$name.' ('.$ref.') with '.strtolower($dial).' dial.',
                    'created_at' => now()->subDays(count($watches) - $i),
                ]);
            }

            $product->attributeValues()->sync(array_filter([
                $valueId('watch_type', $type),
                $valueId('case_size', $caseSize),
                $valueId('movement', $movement),
                $valueId('case_material', $caseMat),
                $valueId('case_shape', $shape),
                $valueId('dial_colour', $dial),
                $valueId('strap_material', $strapMat),
                $valueId('strap_colour', $strapColour),
                $valueId('water_resistance', $water),
                ...array_map(fn ($f) => $valueId('features', $f), $features),
                ...array_map(fn ($s) => $valueId('precious_stone', $s), $stones),
            ]));
        }
    }

    // ------------------------------------------------------------------ Blogs

    private function blogs(): void
    {
        $posts = [
            'Watch Care' => [
                ['How to Clean Your Watch Without Damaging It', 'Leather, steel or rubber, every strap needs its own routine. Here is how to keep your watch looking new.'],
                ['When Should You Service an Automatic Watch?', 'Most mechanical movements need a full service every five to seven years. Signs it is time, and what happens at the bench.'],
                ['Water Resistance Ratings Explained', '30 m does not mean you can dive to 30 metres. We decode what each rating really allows.'],
            ],
            'Buying Guides' => [
                ['Your First Luxury Watch: A Buyer\'s Guide', 'Budget, size, movement and style. Five questions to answer before you buy.'],
                ['Automatic vs Quartz: Which Is Right for You?', 'Craftsmanship or convenience? We compare accuracy, maintenance and long-term value.'],
                ['Choosing the Right Case Size for Your Wrist', 'From 36 mm to 44 mm, a simple way to find the size that sits perfectly.'],
            ],
            'Brand Stories' => [
                ['The Story Behind the Omega Speedmaster', 'From the racetrack to the Moon: how one chronograph became a legend.'],
                ['Why the Rolex Submariner Still Defines the Dive Watch', 'Seventy years on, the Submariner remains the benchmark. Here is why.'],
            ],
            'Trends' => [
                ['Green Dials Are Everywhere: Here Is Why', 'Once a niche choice, green has become the colour of the decade in watchmaking.'],
                ['The Return of the Integrated Bracelet', 'Sporty, sleek and versatile: the 1970s design that is back in a big way.'],
            ],
        ];
        $palette = ['#0f766e', '#1e3a8a', '#7c2d12', '#334155', '#14532d', '#6d28d9'];

        $n = 0;
        foreach ($posts as $category => $items) {
            $cat = BlogCategory::firstOrCreate(['title' => $category], ['status' => 'active']);

            foreach ($items as [$title, $excerpt]) {
                $slug = Str::slug($title);
                if (Blog::withTrashed()->where('slug', $slug)->exists()) {
                    $n++;

                    continue;
                }

                Blog::create([
                    'blog_category_id' => $cat->id,
                    'title' => $title,
                    'slug' => $slug,
                    'description' => '<p><strong>'.$excerpt.'</strong></p>'
                        .'<h2>Why it matters</h2><p>A fine watch is built to last generations, but only with the right care and the right choice from the start. Our specialists answer this question every day in the boutique.</p>'
                        .'<h2>Our advice</h2><ul><li>Buy from an authorised retailer for full warranty.</li><li>Keep the box and papers safe.</li><li>Have the water resistance checked every year.</li></ul>'
                        .'<p>Visit us or send an enquiry, and our team will be happy to help.</p>',
                    'thumbnail_image' => DemoImage::card('blogs/'.$slug.'.jpg', $title, $palette[$n % count($palette)]),
                    'thumbnail_image_alt' => $title,
                    'banner_image' => DemoImage::banner('blogs/'.$slug.'-banner.jpg', '', 1600, 600),
                    'banner_image_alt' => $title,
                    'author_name' => ['Arjun Mehta', 'Sara Khan', 'Daniel Fernandes'][$n % 3],
                    'author_image' => DemoImage::avatar('authors/author-'.($n % 3).'.png', ['Arjun Mehta', 'Sara Khan', 'Daniel Fernandes'][$n % 3], '#0f766e'),
                    'status' => 'active',
                    'meta_title' => $title,
                    'meta_description' => $excerpt,
                    'created_at' => now()->subDays(30 - $n * 3),
                ]);
                $n++;
            }
        }
    }

    // ------------------------------------------------------------------ Testimonials

    private function testimonials(): void
    {
        $items = [
            ['Rahul Sharma', 'Mumbai', 5, 'Bought my first Omega here. The team explained every detail and the watch arrived beautifully packed. Truly premium service.'],
            ['Priya Nair', 'Bengaluru', 5, 'Genuine products, fair prices and quick replies on WhatsApp. My Longines DolceVita is perfect.'],
            ['Ahmed Al Mansoori', 'Dubai', 4, 'Great collection of Tudor and Breitling. Delivery to Dubai was smooth and fully insured.'],
            ['Neha Kapoor', 'Delhi', 5, 'They resized the bracelet and serviced my father\'s old Rolex. Excellent after-sales care.'],
            ['Vikram Rao', 'Hyderabad', 5, 'Knowledgeable staff who never push you. Helped me choose between the PRX and the Seiko Alpinist.'],
            ['Meera Iyer', 'Chennai', 4, 'Lovely boutique experience. The Rado Centrix I bought for my mother is stunning.'],
        ];
        $colours = ['#0f766e', '#1e3a8a', '#7c2d12', '#6d28d9', '#b45309', '#be123c'];

        foreach ($items as $i => [$name, $city, $rating, $feedback]) {
            if (Testimonial::where('name', $name)->exists()) {
                continue;
            }

            Testimonial::create([
                'name' => $name,
                'designation' => 'Customer, '.$city,
                'image' => DemoImage::avatar('testimonials/'.Str::slug($name).'.png', $name, $colours[$i]),
                'image_alt' => $name,
                'rating' => $rating,
                'feedback' => '<p>'.$feedback.'</p>',
                'status' => 'active',
            ]);
        }
    }

    // ------------------------------------------------------------------ Enquiries

    private function enquiries(): void
    {
        if (Contact::where('email', 'like', '%@demo.test')->exists()) {
            return;
        }

        $products = Product::with('brand')->inRandomOrder()->take(5)->get();
        $items = [
            ['Karan Malhotra', 'karan@demo.test', '91', '9876543210', 'Price Enquiry', 0, 'What is your best price for this watch? Is it available in the boutique?', false, false],
            ['Fatima Sheikh', 'fatima@demo.test', '971', '501234567', 'Product Enquiry', 1, 'Does this come with the original box and papers? Can you ship to Dubai?', true, true],
            ['Rohan Das', 'rohan@demo.test', '91', '9123456780', 'Servicing & Repair', null, 'My automatic watch is running fast by about 20 seconds a day. Can you service it?', true, false],
            ['Ananya Gupta', 'ananya@demo.test', '91', '9988776655', 'Price Enquiry', 2, 'Interested in this model for my husband\'s birthday. Any offers this month?', false, false],
            ['John Mathew', 'john@demo.test', '44', '7700900123', 'Warranty', null, 'I bought a Tissot from you last year and the crown feels loose. Is this covered under warranty?', true, true],
            ['Sneha Reddy', 'sneha@demo.test', '91', '9090909090', 'General Enquiry', null, 'What are your boutique timings on Sundays?', false, false],
            ['Imran Qureshi', 'imran@demo.test', '91', '9812345678', 'Product Enquiry', 3, 'Is this available in a smaller case size?', false, false],
            ['Olivia Brown', 'olivia@demo.test', '1', '2025550147', 'Order Support', null, 'Could you share the tracking details for my order?', true, true],
        ];

        foreach ($items as $i => [$name, $email, $cc, $phone, $topic, $productIndex, $message, $read, $replied]) {
            Contact::create([
                'name' => $name,
                'email' => $email,
                'country_code' => $cc,
                'phone' => $phone,
                'topic' => $topic,
                'product_id' => $productIndex !== null ? $products[$productIndex]?->id : null,
                'message' => $message,
                'has_read' => $read,
                'replied' => $replied,
                'created_at' => now()->subHours(($i + 1) * 9),
            ]);
        }
    }

    // ------------------------------------------------------------------ CMS images

    /**
     * Banner / section images for the CMS pages, only where none is set yet.
     */
    private function cmsImages(): void
    {
        $product = ProductCms::current();
        if (! $product->banner_image) {
            $product->update(['banner_image' => DemoImage::banner('cms/products-banner.jpg', 'WATCHES', 1920, 500), 'banner_image_alt' => 'Luxury watches collection']);
        }

        $blog = BlogCms::current();
        if (! $blog->hero_banner_image) {
            $blog->update(['hero_banner_image' => DemoImage::banner('cms/blog-banner.jpg', 'THE WATCH GUIDE', 1920, 500, '#1e293b', '#0f766e')]);
        }

        $contact = ContactUsCms::current();
        if (! $contact->hero_image) {
            $contact->update(['hero_image' => DemoImage::banner('cms/contact-banner.jpg', 'CONTACT', 1920, 500, '#0b3b36', '#155e75')]);
        }

        $home = HomeCms::current();
        $updates = [];
        if (empty($home->hero_slides)) {
            $updates['hero_slides'] = [
                ['image' => DemoImage::banner('cms/home-slide-1.jpg', 'TIMELESS', 1920, 800), 'image_alt' => 'Luxury watches', 'title' => 'Timeless Elegance', 'description' => 'Discover the world\'s finest watchmakers under one roof.', 'button_text' => 'Shop Watches', 'button_link' => '/watches'],
                ['image' => DemoImage::banner('cms/home-slide-2.jpg', 'NEW ARRIVALS', 1920, 800, '#1e293b', '#334155'), 'image_alt' => 'New arrivals', 'title' => 'New Arrivals', 'description' => 'The latest references from Omega, Tudor and Breitling.', 'button_text' => 'Explore', 'button_link' => '/watches'],
                ['image' => DemoImage::banner('cms/home-slide-3.jpg', 'SERVICE', 1920, 800, '#0b3b36', '#155e75'), 'image_alt' => 'Watch servicing', 'title' => 'Expert Servicing', 'description' => 'Factory-trained watchmakers for every brand we sell.', 'button_text' => 'Contact Us', 'button_link' => '/contact-us'],
            ];
        }
        if (! $home->statistics_background_image) {
            $updates['statistics_background_image'] = DemoImage::banner('cms/statistics-bg.jpg', '', 1920, 600, '#082d29', '#0b3b36');
            $updates['statistics_background_image_alt'] = 'Watch boutique interior';
        }
        if (! $home->shop_image) {
            $updates['shop_image'] = DemoImage::banner('cms/shop.jpg', 'BOUTIQUE', 1200, 800, '#334155', '#0f766e');
            $updates['shop_image_alt'] = 'Our boutique';
        }
        if ($updates) {
            $home->update($updates);
        }

        // Header / footer contact details and social links (only empty fields)
        $common = CommonCms::current();
        $common->update(array_filter([
            'contact_number' => $common->contact_number ?: '+91 87250 28882',
            'alternate_number' => $common->alternate_number ?: '+91 87250 28887',
            'footer_email' => $common->footer_email ?: 'hello@example.com',
            'instagram_link' => $common->instagram_link ?: 'https://instagram.com/',
            'facebook_link' => $common->facebook_link ?: 'https://facebook.com/',
            'youtube_link' => $common->youtube_link ?: 'https://youtube.com/',
        ]));
    }
}
