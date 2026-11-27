<?php

namespace Modules\Backend\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Modules\Backend\Http\Requests\Brand\BrandRequest;
use Yajra\DataTables\Facades\DataTables;

class BrandController extends Controller
{
    public function index()
    {
        return view('backend::brand.index');
    }

    public function data(Request $request)
    {
        // Same order as the drag sorting; newest first on ties
        $query = Brand::query()->sorted();

        // Status filter (active / inactive); "all" or empty shows everything
        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'], true)) {
            $query->where('status', $request->status);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('image', function ($brand) {
                $image = $brand->image ? getImage($brand->image) : asset('assets/images/default/no-image.png');

                return '<img class="img-fluid rounded object-fit-contain bg-light" width="45" height="45" src="'.$image.'" alt="'.e($brand->image_alt ?: $brand->title).'" />';
            })
            ->editColumn('title', function ($brand) {
                return e(limit_text($brand->title, 50));
            })
            ->editColumn('slug', function ($brand) {
                return '<code class="fs-12px">'.e(limit_text($brand->slug, 40)).'</code>';
            })
            ->editColumn('sort_order', function ($brand) {
                return '<span class="badge bg-secondary">'.(int) $brand->sort_order.'</span>';
            })
            ->addColumn('status', function ($brand) {
                $status = $brand->status == 'active' ? 'checked' : '';

                return '
                    <label class="status-pill-toggle">
                        <input type="checkbox" role="switch" onchange="actionTo(\''.route('admin.status.update', ['model' => 'Brand', 'id' => $brand->id]).'\')" '.$status.'>
                        <span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Active</span><span class="status-pill-toggle__text status-pill-toggle__text--off">Inactive</span><span class="status-pill-toggle__knob"></span></span></label>
                ';
            })
            ->addColumn('action', function ($brand) {
                $editUrl = route('admin.brand.edit', $brand->id);
                $deleteUrl = route('admin.brand.delete', $brand->id);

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
            ->setRowId(fn ($brand) => 'row_'.$brand->id)
            ->setRowAttr([
                'class' => 'sortable-row',
                'style' => 'cursor: move;',
            ])
            ->rawColumns(['image', 'slug', 'sort_order', 'status', 'action'])
            ->make(true);
    }

    /**
     * Drag-and-drop sort order. Receives the row ids in their new on-screen order
     * plus the page offset, so dragging on page 2+ keeps numbering after earlier pages.
     */
    public function updateSortOrder(Request $request)
    {
        $ids = $request->input('ids');
        if (! is_array($ids)) {
            return response()->json(['success' => false], 400);
        }

        $start = max(0, (int) $request->input('start', 0));
        foreach (array_values($ids) as $index => $id) {
            Brand::where('id', (int) $id)->update(['sort_order' => $start + $index + 1]);
        }

        return response()->json(['success' => true]);
    }

    public function create()
    {
        return view('backend::brand.create');
    }

    public function store(BrandRequest $request)
    {
        $uploads = Brand::handleImageUploads($request, Brand::fileFields(), (new Brand)->fileDirectory());

        Brand::create(array_merge($request->safe()->except(Brand::fileFields()), $uploads));

        return redirect(route('admin.brand.index'))->with('success', 'Brand added successfully');
    }

    public function edit($id)
    {
        $brand = Brand::findOrFail($id);

        return view('backend::brand.edit', compact('brand'));
    }

    public function update(BrandRequest $request, $id)
    {
        $brand = Brand::findOrFail($id);

        $uploads = Brand::handleImageUploads($request, Brand::fileFields(), $brand->fileDirectory(), $brand);

        $brand->update(array_merge($request->safe()->except(Brand::fileFields()), $uploads));

        return redirect(route('admin.brand.index'))->with('success', 'Brand updated successfully');
    }

    public function destroy($id)
    {
        Brand::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Brand deleted successfully');
    }
}
