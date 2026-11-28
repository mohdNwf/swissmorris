<?php

namespace Modules\Backend\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Brand;
use App\Models\Contact;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\User;

class DashboardController extends Controller
{
    /** Days shown in the enquiries chart */
    private const TREND_DAYS = 30;

    /**
     * Store overview: catalogue, enquiries (the store's leads), content and recent activity.
     */
    public function index()
    {
        $monthStart = now()->startOfMonth();
        $lastMonthStart = now()->subMonthNoOverflow()->startOfMonth();

        $enquiriesThisMonth = Contact::where('created_at', '>=', $monthStart)->count();
        $enquiriesLastMonth = Contact::whereBetween('created_at', [$lastMonthStart, $monthStart])->count();

        $metrics = [
            'watches_active' => Product::active()->count(),
            'watches_total' => Product::count(),
            'out_of_stock' => Product::active()->where('stock_status', 'out_of_stock')->count(),
            'featured' => Product::active()->featured()->count(),
            'on_offer' => Product::active()->whereNotNull('offer_price')->count(),

            'enquiries_unread' => Contact::unread()->count(),
            'enquiries_awaiting' => Contact::where('replied', false)->count(),
            'enquiries_total' => Contact::count(),
            'enquiries_month' => $enquiriesThisMonth,
            // % change vs last month (null when there is nothing to compare with)
            'enquiries_change' => $enquiriesLastMonth ? round(($enquiriesThisMonth - $enquiriesLastMonth) / $enquiriesLastMonth * 100) : null,

            'brands' => Brand::where('status', 'active')->count(),
            'blogs' => Blog::active()->count(),
            'testimonials' => Testimonial::where('status', 'active')->count(),
        ];

        // Enquiries per day for the chart (days with none filled with 0)
        $from = now()->subDays(self::TREND_DAYS - 1)->startOfDay();
        $perDay = Contact::where('created_at', '>=', $from)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');
        $trend = collect(range(0, self::TREND_DAYS - 1))->map(function ($i) use ($from, $perDay) {
            $day = $from->copy()->addDays($i);

            return ['label' => $day->format('d M'), 'total' => (int) ($perDay[$day->toDateString()] ?? 0)];
        });

        $byTopic = Contact::selectRaw("COALESCE(topic, 'Other') as topic, COUNT(*) as total")
            ->groupBy('topic')
            ->orderByDesc('total')
            ->pluck('total', 'topic');

        $latestEnquiries = Contact::with('product:id,name,brand_id', 'product.brand:id,title')
            ->latest()
            ->take(7)
            ->get();

        // Watches customers ask about most
        $mostEnquired = Product::with('brand:id,title')
            ->withCount('contacts')
            ->having('contacts_count', '>', 0)
            ->orderByDesc('contacts_count')
            ->take(5)
            ->get(['id', 'name', 'brand_id', 'thumbnail_image', 'price', 'offer_price']);

        $watchesByBrand = Brand::where('status', 'active')
            ->withCount(['products' => fn ($q) => $q->active()])
            ->orderByDesc('products_count')
            ->get(['id', 'title']);

        $outOfStock = Product::active()->with('brand:id,title')
            ->where('stock_status', 'out_of_stock')
            ->latest('updated_at')
            ->take(5)
            ->get(['id', 'name', 'brand_id', 'thumbnail_image']);

        return view('backend::index', compact(
            'metrics', 'trend', 'byTopic', 'latestEnquiries', 'mostEnquired', 'watchesByBrand', 'outOfStock'
        ));
    }

    /**
     * Update the status of any given model.
     */
    public function updateStatus($model, $id)
    {
        $modelClass = '\\App\\Models\\'.$model;
        if (! class_exists($modelClass)) {
            return response()->json(['error' => 'Model not found']);
        }

        try {
            $id = (ctype_xdigit($id) && strlen($id) % 2 === 0) ? decrypt(hex2bin($id)) : decrypt($id);
        } catch (\Exception $e) {
            // Keep original ID if it's not encrypted or not valid
        }

        $record = $modelClass::find($id);
        if ($record) {
            if ($record instanceof User && $record->isRoot()) {
                return response()->json(['error' => 'Root Super Admin status cannot be deactivated.'], 403);
            }

            if ($record->status == 'active') {
                $record->status = 'inactive';
            } elseif ($record->status == 'inactive') {
                $record->status = 'active';
            } elseif ($record->status == 1) {
                $record->status = 0;
            } else {
                $record->status = 1;
            }
            $record->save();

            return response()->json(['success' => 'Status updated successfully']);
        }

        return response()->json(['error' => 'Record not found']);
    }
}
