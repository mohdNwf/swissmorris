<?php

namespace Modules\Frontend\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\LegalDocument;
use App\Models\Product;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use XMLWriter;

/**
 * /sitemap.xml: every public page, built from live data (same visibility rules as the
 * pages themselves). Watches and blogs include their images (Google image sitemap).
 * Cached for an hour.
 */
class SitemapController extends Controller
{
    public function index()
    {
        $xml = Cache::remember('sitemap.xml', now()->addHour(), fn () => $this->build());

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    private function build(): string
    {
        $w = new XMLWriter;
        $w->openMemory();
        $w->setIndent(true);
        $w->startDocument('1.0', 'UTF-8');
        $w->startElement('urlset');
        $w->writeAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $w->writeAttribute('xmlns:image', 'http://www.google.com/schemas/sitemap-image/1.1');

        $latestProduct = Product::active()->max('updated_at');
        $latestBlog = Blog::active()->max('updated_at');

        // Main pages
        $this->url($w, route('frontend.home'), max($latestProduct, $latestBlog), 'daily', '1.0');
        $this->url($w, route('frontend.products.index'), $latestProduct, 'daily', '0.9');
        $this->url($w, route('frontend.blogs.index'), $latestBlog, 'weekly', '0.7');
        $this->url($w, route('frontend.contact_us.index'), null, 'monthly', '0.6');

        // Watches
        Product::active()->latest('updated_at')
            ->get(['id', 'slug', 'thumbnail_image', 'images', 'updated_at'])
            ->each(function ($product) use ($w) {
                $images = collect([$product->thumbnail_image])->merge($product->images ?? [])->filter()->unique()
                    ->map(fn ($path) => ['loc' => getImage($path)]);

                $this->url($w, route('frontend.products.show', $product->slug), $product->updated_at, 'weekly', '0.8', $images->all());
            });

        // Blogs (only in active categories, as on the blog page)
        Blog::active()->whereHas('category', fn ($q) => $q->active())->latest('updated_at')
            ->get(['id', 'title', 'slug', 'thumbnail_image', 'updated_at'])
            ->each(function ($blog) use ($w) {
                $images = $blog->thumbnail_image ? [['loc' => getImage($blog->thumbnail_image)]] : [];

                $this->url($w, route('frontend.blogs.show', $blog->slug), $blog->updated_at, 'monthly', '0.6', $images);
            });

        // Legal documents
        LegalDocument::active()->sorted()->get(['id', 'slug', 'updated_at'])
            ->each(fn ($doc) => $this->url($w, route('frontend.legal.details', $doc->slug), $doc->updated_at, 'yearly', '0.3'));

        $w->endElement();
        $w->endDocument();

        return $w->outputMemory();
    }

    private function url(XMLWriter $w, string $loc, $lastmod, string $changefreq, string $priority, array $images = []): void
    {
        $w->startElement('url');
        $w->writeElement('loc', $loc);
        if ($lastmod) {
            $w->writeElement('lastmod', Carbon::parse($lastmod)->toAtomString());
        }
        $w->writeElement('changefreq', $changefreq);
        $w->writeElement('priority', $priority);

        foreach ($images as $image) {
            $w->startElement('image:image');
            $w->writeElement('image:loc', $image['loc']);
            $w->endElement();
        }

        $w->endElement();
    }
}
