<?php

namespace Modules\Frontend\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Brand;
use App\Models\HomeCms;
use App\Models\Product;
use App\Models\Testimonial;

class HomeController extends Controller
{
    /**
     * Home page: every section comes from Admin → CMS Pages → Home Page plus live data.
     */
    public function index()
    {
        $cms = HomeCms::current();

        $newArrivals = Product::active()->with('brand:id,title,slug')->latest()->take(10)->get();

        $featured = Product::active()->featured()->with('brand:id,title,slug')->latest()->take(8)->get();

        $brands = Brand::active()->sorted()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->take(12)
            ->get();

        $testimonials = Testimonial::active()->latest()->take(6)->get();

        $blogs = Blog::active()->with('category')
            ->whereHas('category', fn ($q) => $q->active())
            ->latest()
            ->take(3)
            ->get();

        return view('frontend::home.index', compact('cms', 'newArrivals', 'featured', 'brands', 'testimonials', 'blogs'));
    }
}
