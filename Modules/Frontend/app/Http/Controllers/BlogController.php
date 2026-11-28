<?php

namespace Modules\Frontend\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogCms;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $cms = BlogCms::current();

        // Active categories that have at least one active blog, in the admin sort order
        $categories = BlogCategory::active()
            ->withCount(['blogs' => fn ($q) => $q->active()])
            ->having('blogs_count', '>', 0)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        $featured_blog = null;
        $query = Blog::with('category')->active()->whereHas('category', fn ($q) => $q->active());

        // Not filtering and on the first page: the latest blog becomes the featured card
        if (! $request->filled('search') && ! $request->filled('category') && (int) $request->input('page', 1) === 1) {
            $featured_blog = (clone $query)->latest()->first();

            if ($featured_blog) {
                $query->where('id', '!=', $featured_blog->id);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        $blogs = $query->orderBy('sort_order')->orderByDesc('id')->paginate(6)->withQueryString();

        return view('frontend::blog.index', compact('blogs', 'categories', 'cms', 'featured_blog'));
    }

    public function show($slug)
    {
        $blog = Blog::with('category')->active()
            ->whereHas('category', fn ($q) => $q->active())
            ->where('slug', $slug)
            ->firstOrFail();

        $related_blogs = Blog::active()
            ->where('blog_category_id', $blog->blog_category_id)
            ->where('id', '!=', $blog->id)
            ->latest()
            ->take(5)
            ->get();

        return view('frontend::blog.show', compact('blog', 'related_blogs'));
    }
}
