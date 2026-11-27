<?php

namespace Modules\Backend\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Backend\Http\Requests\Product\ProductRequest;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    public function index()
    {
        $brands = Brand::sorted()->get(['id', 'title']);

        return view('backend::product.index', compact('brands'));
    }

    public function data(Request $request)
    {
        $query = Product::query()->with('brand')->select('products.*');

        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'], true)) {
            $query->where('status', $request->status);
        }
        if ($request->filled('brand_id') && $request->brand_id !== 'all') {
            $query->where('brand_id', (int) $request->brand_id);
        }
        if ($request->filled('gender') && array_key_exists($request->gender, Product::GENDERS)) {
            $query->where('gender', $request->gender);
        }
        if ($request->filled('stock_status') && array_key_exists($request->stock_status, Product::STOCK_STATUSES)) {
            $query->where('stock_status', $request->stock_status);
        }
        if ($request->filled('featured') && in_array($request->featured, ['1', '0'], true)) {
            $query->where('is_featured', $request->featured === '1');
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('thumbnail', function ($product) {
                $image = $product->thumbnail_image ? getImage($product->thumbnail_image) : asset('assets/images/default/no-image.png');

                return '<img class="img-fluid rounded object-fit-contain bg-light" width="50" height="50" src="'.$image.'" alt="'.e($product->thumbnail_image_alt ?: $product->name).'" />';
            })
            ->editColumn('name', function ($product) {
                $featured = $product->is_featured
                    ? ' <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle ms-1" title="Featured"><i class="bi bi-star-fill"></i></span>'
                    : '';
                $ref = $product->reference_number
                    ? '<div class="text-muted fs-12px">Ref: '.e($product->reference_number).'</div>'
                    : '';

                return '<div class="fw-semibold">'.e(limit_text($product->name, 45)).$featured.'</div>'.$ref;
            })
            ->addColumn('brand', fn ($product) => e($product->brand->title ?? '-'))
            ->editColumn('gender', fn ($product) => Product::GENDERS[$product->gender] ?? '-')
            ->editColumn('price', function ($product) {
                if ($product->has_offer) {
                    return '<div class="fw-semibold text-nowrap">'.e(currency($product->offer_price)).'</div>'
                        .'<del class="text-muted fs-12px text-nowrap">'.e(currency($product->price)).'</del>';
                }

                return '<div class="fw-semibold text-nowrap">'.e(currency($product->price)).'</div>';
            })
            ->editColumn('stock_status', function ($product) {
                return $product->stock_status === 'in_stock'
                    ? '<span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">In Stock</span>'
                    : '<span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle">Out of Stock</span>';
            })
            ->addColumn('status', function ($product) {
                $checked = $product->status == 'active' ? 'checked' : '';

                return '
                    <label class="status-pill-toggle">
                        <input type="checkbox" role="switch" onchange="actionTo(\''.route('admin.status.update', ['model' => 'Product', 'id' => $product->id]).'\')" '.$checked.'>
                        <span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Active</span><span class="status-pill-toggle__text status-pill-toggle__text--off">Inactive</span><span class="status-pill-toggle__knob"></span></span></label>
                ';
            })
            ->addColumn('action', function ($product) {
                $editUrl = route('admin.product.edit', $product->id);
                $deleteUrl = route('admin.product.delete', $product->id);

                return '
                    <div class="d-flex gap-2 justify-content-center flex-nowrap">
                        <a href="'.$editUrl.'" class="btn btn-sm btn-outline-primary" style="font-size: 11px;" data-bs-toggle="tooltip" title="Edit" aria-label="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <a href="javascript:void(0);" onclick="confirmModal(\''.$deleteUrl.'\')" class="btn btn-sm btn-outline-danger" style="font-size: 11px;" data-bs-toggle="tooltip" title="Delete" aria-label="Delete">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                ';
            })
            ->filterColumn('name', function ($query, $keyword) {
                $query->where(fn ($q) => $q->where('products.name', 'like', "%{$keyword}%")
                    ->orWhere('products.reference_number', 'like', "%{$keyword}%"));
            })
            ->filterColumn('brand', function ($query, $keyword) {
                $query->whereHas('brand', fn ($q) => $q->where('title', 'like', "%{$keyword}%"));
            })
            ->orderColumn('brand', function ($query, $order) {
                $query->orderBy(Brand::select('title')->whereColumn('brands.id', 'products.brand_id'), $order);
            })
            ->rawColumns(['thumbnail', 'name', 'price', 'stock_status', 'status', 'action'])
            ->make(true);
    }

    public function create()
    {
        return view('backend::product.create', $this->formData());
    }

    public function store(ProductRequest $request)
    {
        DB::transaction(function () use ($request) {
            $product = Product::create(array_merge(
                $this->productData($request),
                Product::handleImageUploads($request, Product::fileFields(), (new Product)->fileDirectory()),
                ['images' => $this->uploadGallery($request)],
            ));

            $product->attributeValues()->sync($request->attributeValueIds());
        });

        return redirect()->route('admin.product.index')->with('success', 'Product added successfully');
    }

    public function edit($id)
    {
        $product = Product::with('attributeValues')->findOrFail($id);

        return view('backend::product.edit', $this->formData($product));
    }

    public function update(ProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);

        // Gallery: drop the images ticked for removal, then append new uploads
        $remove = array_intersect($request->input('remove_images', []), $product->images ?? []);
        $gallery = array_values(array_diff($product->images ?? [], $remove));
        $gallery = array_merge($gallery, $this->uploadGallery($request));

        DB::transaction(function () use ($request, $product, $gallery) {
            $product->update(array_merge(
                $this->productData($request),
                Product::handleImageUploads($request, Product::fileFields(), $product->fileDirectory(), $product),
                ['images' => $gallery],
            ));

            $product->attributeValues()->sync($request->attributeValueIds());
        });

        foreach ($remove as $path) {
            $product->deleteFileIfExists($path);
        }

        return redirect()->route('admin.product.index')->with('success', 'Product updated successfully');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Product deleted successfully');
    }

    /**
     * Brands and every attribute with its values for the create / edit selects.
     * Inactive values stay listed only when this product already uses them.
     */
    private function formData(?Product $product = null): array
    {
        $selectedIds = $product ? $product->attributeValues->pluck('id')->all() : [];

        $attributes = Attribute::sorted()
            ->with(['values' => fn ($q) => $q->where(fn ($q) => $q->where('status', 'active')->orWhereIn('id', $selectedIds))])
            ->get();

        $brands = Brand::sorted()
            ->where(fn ($q) => $q->where('status', 'active')->when($product?->brand_id, fn ($q, $id) => $q->orWhere('id', $id)))
            ->get(['id', 'title']);

        return compact('product', 'attributes', 'brands', 'selectedIds');
    }

    private function productData(ProductRequest $request): array
    {
        return $request->safe()->except(['thumbnail_image', 'images', 'remove_images', 'attributes']);
    }

    private function uploadGallery(ProductRequest $request): array
    {
        $paths = [];
        foreach ($request->file('images', []) as $file) {
            $paths[] = (new Product)->uploadFile($file, (new Product)->fileDirectory().'/gallery');
        }

        return $paths;
    }
}
