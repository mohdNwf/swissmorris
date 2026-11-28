<?php

namespace Modules\Frontend\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductCms;
use Illuminate\Http\Request;

/**
 * Watches listing: banner (Product CMS), filters on the left, product grid.
 *
 * Query string (all optional):
 *   q=text  brand[]=slug  gender[]=men  stock=in_stock  min=1000  max=50000
 *   f[movement][]=automatic  f[dial-colour]...  sort=newest|price_asc|price_desc|name
 */
class ProductController extends Controller
{
    public const SORTS = [
        'newest' => 'Newest',
        'price_asc' => 'Price: Low to High',
        'price_desc' => 'Price: High to Low',
        'name' => 'Name: A to Z',
    ];

    public const PER_PAGE = 12;

    public function index(Request $request)
    {
        $cms = ProductCms::current();

        // ---- Filter options: only brands / attribute values that active watches use,
        // so no filter leads to an empty page. Groups with no used values are hidden. ----
        $brands = Brand::active()->sorted()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->get()
            ->filter(fn ($brand) => $brand->products_count > 0);

        $attributes = Attribute::sorted()
            ->with(['values' => fn ($q) => $q->active()->withCount(['products' => fn ($p) => $p->active()])])
            ->get()
            ->each(fn ($attribute) => $attribute->setRelation('values', $attribute->values->filter(fn ($v) => $v->products_count > 0)->values()))
            ->filter(fn ($attribute) => $attribute->values->isNotEmpty())
            ->values();

        $priceBounds = Product::active()
            ->selectRaw('MIN(COALESCE(NULLIF(offer_price, 0), price)) as min_price, MAX(price) as max_price')
            ->first();

        // ---- Selected filters ----
        $selected = [
            'q' => trim((string) $request->input('q', '')),
            'brand' => array_values(array_intersect((array) $request->input('brand', []), $brands->pluck('slug')->all())),
            'gender' => array_values(array_intersect((array) $request->input('gender', []), array_keys(Product::GENDERS))),
            'stock' => array_key_exists($request->input('stock'), Product::STOCK_STATUSES) ? $request->input('stock') : null,
            'min' => is_numeric($request->input('min')) ? max(0, (float) $request->input('min')) : null,
            'max' => is_numeric($request->input('max')) ? max(0, (float) $request->input('max')) : null,
            'f' => [],
            'sort' => array_key_exists($request->input('sort'), self::SORTS) ? $request->input('sort') : 'newest',
        ];

        $attributeIdGroups = [];
        foreach ($attributes as $attribute) {
            $slugs = (array) data_get($request->input('f', []), $attribute->code, []);
            $values = $attribute->values->whereIn('slug', $slugs);
            if ($values->isNotEmpty()) {
                $selected['f'][$attribute->code] = $values->pluck('slug')->all();
                $attributeIdGroups[] = $values->pluck('id')->all();
            }
        }

        // ---- Products ----
        $finalPrice = 'COALESCE(NULLIF(products.offer_price, 0), products.price)';

        $query = Product::active()
            ->with('brand:id,title,slug')
            ->when($selected['q'] !== '', function ($q) use ($selected) {
                $term = $selected['q'];
                $q->where(fn ($w) => $w->where('name', 'like', "%{$term}%")
                    ->orWhere('reference_number', 'like', "%{$term}%")
                    ->orWhereHas('brand', fn ($b) => $b->where('title', 'like', "%{$term}%")));
            })
            ->when($selected['brand'], fn ($q, $slugs) => $q->whereHas('brand', fn ($b) => $b->whereIn('slug', $slugs)))
            ->when($selected['gender'], fn ($q, $genders) => $q->whereIn('gender', $genders))
            ->when($selected['stock'], fn ($q, $stock) => $q->where('stock_status', $stock))
            ->when($selected['min'] !== null, fn ($q) => $q->whereRaw("$finalPrice >= ?", [$selected['min']]))
            ->when($selected['max'] !== null, fn ($q) => $q->whereRaw("$finalPrice <= ?", [$selected['max']]))
            ->withAttributeValues($attributeIdGroups);

        match ($selected['sort']) {
            'price_asc' => $query->orderByRaw("$finalPrice asc"),
            'price_desc' => $query->orderByRaw("$finalPrice desc"),
            'name' => $query->orderBy('name'),
            default => $query->orderByDesc('is_featured')->latest(),
        };

        $products = $query->paginate(self::PER_PAGE)->withQueryString();

        $activeChips = $this->activeChips($selected, $brands, $attributes, $request);

        return view('frontend::products.index', [
            'cms' => $cms,
            'brands' => $brands,
            'attributes' => $attributes,
            'priceBounds' => $priceBounds,
            'selected' => $selected,
            'products' => $products,
            'sorts' => self::SORTS,
            'activeChips' => $activeChips,
        ]);
    }

    /**
     * Watch detail page: gallery, price, enquiry actions, specifications, related watches.
     */
    public function show(string $slug)
    {
        $product = Product::active()
            ->with(['brand:id,title,slug,status', 'attributeValues' => fn ($q) => $q->active()->with('attribute')])
            ->where('slug', $slug)
            ->firstOrFail();

        // Gallery: thumbnail first, then the extra images
        $images = collect([$product->thumbnail_image])->merge($product->images ?? [])->filter()->unique()->values()
            ->map(fn ($path, $i) => [
                'url' => getImage($path),
                'alt' => $i === 0 && $product->thumbnail_image_alt ? $product->thumbnail_image_alt : trim(($product->brand->title ?? '').' '.$product->name).' – view '.($i + 1),
            ]);

        if ($images->isEmpty()) {
            $images->push(['url' => asset('assets/images/default/no-image.png'), 'alt' => $product->name]);
        }

        // Specifications grouped by attribute, in the admin attribute order
        $specs = $product->attributeValues
            ->groupBy('attribute_id')
            ->map(fn ($values) => [
                'name' => $values->first()->attribute->name,
                'code' => $values->first()->attribute->code,
                'sort' => $values->first()->attribute->sort_order,
                'value' => $values->sortBy('sort_order')->pluck('value')->implode(', '),
            ])
            ->sortBy('sort')
            ->values();

        // Related: same brand first, then same gender, newest first
        $related = Product::active()->with('brand:id,title,slug')
            ->where('id', '!=', $product->id)
            ->orderByRaw('CASE WHEN brand_id = ? THEN 0 ELSE 1 END', [$product->brand_id])
            ->orderByRaw('CASE WHEN gender = ? THEN 0 ELSE 1 END', [$product->gender])
            ->latest()
            ->take(4)
            ->get();

        return view('frontend::products.show', compact('product', 'images', 'specs', 'related'));
    }

    /**
     * Chips for the applied filters, each with the URL that removes it.
     */
    private function activeChips(array $selected, $brands, $attributes, Request $request): array
    {
        $chips = [];
        $query = $request->except('page');
        $without = function (string $key, ?string $value = null) use ($query) {
            if ($value === null) {
                unset($query[$key]);
            } else {
                data_set($query, $key, array_values(array_diff((array) data_get($query, $key, []), [$value])));
            }

            return route('frontend.products.index', $query);
        };

        if ($selected['q'] !== '') {
            $chips[] = ['label' => '"'.$selected['q'].'"', 'url' => $without('q')];
        }
        foreach ($selected['brand'] as $slug) {
            $chips[] = ['label' => $brands->firstWhere('slug', $slug)->title ?? $slug, 'url' => $without('brand', $slug)];
        }
        foreach ($selected['gender'] as $gender) {
            $chips[] = ['label' => Product::GENDERS[$gender], 'url' => $without('gender', $gender)];
        }
        if ($selected['stock']) {
            $chips[] = ['label' => Product::STOCK_STATUSES[$selected['stock']], 'url' => $without('stock')];
        }
        if ($selected['min'] !== null || $selected['max'] !== null) {
            $label = ($selected['min'] !== null ? currency($selected['min'], 0) : 'Any').' – '.($selected['max'] !== null ? currency($selected['max'], 0) : 'Any');
            $priceQuery = $query;
            unset($priceQuery['min'], $priceQuery['max']);
            $chips[] = ['label' => $label, 'url' => route('frontend.products.index', $priceQuery)];
        }
        foreach ($selected['f'] as $code => $slugs) {
            $attribute = $attributes->firstWhere('code', $code);
            foreach ($slugs as $slug) {
                $chips[] = [
                    'label' => $attribute->values->firstWhere('slug', $slug)->value ?? $slug,
                    'url' => $without("f.$code", $slug),
                ];
            }
        }

        return $chips;
    }
}
