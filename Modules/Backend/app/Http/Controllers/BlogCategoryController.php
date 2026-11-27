<?php

namespace Modules\Backend\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Modules\Backend\Http\Requests\BlogCategory\BlogCategoryStoreRequest;
use Modules\Backend\Http\Requests\BlogCategory\BlogCategoryUpdateRequest;
use Yajra\DataTables\Facades\DataTables;

class BlogCategoryController extends Controller
{
    // Sent back after a modal save: close #ajaxModal and redraw the table on its current page.
    private const CLOSE_MODAL_AND_RELOAD = "bootstrap.Modal.getInstance(document.getElementById('ajaxModal')).hide(); $('#blog-category-table').DataTable().ajax.reload(null, false);";

    public function index()
    {
        return view('backend::blog-category.index');
    }

    public function data(Request $request)
    {
        // Same order as the drag sorting; newest first on ties
        $query = BlogCategory::query()->orderBy('sort_order', 'asc')->orderByDesc('id')->datatable();

        // Status filter (active / inactive); "all" or empty shows everything
        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'], true)) {
            $query->where('status', $request->status);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('title', function ($blogCategory) {
                return limit_text($blogCategory->title, 70);
            })
            ->addColumn('status', function ($blogCategory) {
                $status = $blogCategory->status == 'active' ? 'checked' : '';

                return '
                    <label class="status-pill-toggle">
                        <input type="checkbox" role="switch" onchange="actionTo(\''.route('admin.status.update', ['model' => 'BlogCategory', 'id' => $blogCategory->id]).'\')" '.$status.'>
                        <span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Active</span><span class="status-pill-toggle__text status-pill-toggle__text--off">Inactive</span><span class="status-pill-toggle__knob"></span></span></label>
                    
                ';
            })
            ->addColumn('action', function ($blogCategory) {
                $editUrl = route('admin.blog-category.edit', $blogCategory->id);
                $deleteUrl = route('admin.blog-category.delete', $blogCategory->id);

                return '
                    <div class="d-flex gap-2 justify-content-center flex-nowrap">
                        <a href="javascript:void(0);" onclick="ajaxModal(\''.$editUrl.'\', \'Edit Blog Category\', \'\')" class="btn btn-sm btn-outline-primary" style="font-size: 11px;" data-bs-toggle="tooltip" title="Edit" aria-label="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <a href="javascript:void(0);" onclick="confirmModal(\''.$deleteUrl.'\')" class="btn btn-sm btn-outline-danger" style="font-size: 11px;" data-bs-toggle="tooltip" title="Delete" aria-label="Delete">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                ';
            })
            ->setRowId(function ($blogCategory) {
                return 'row_'.$blogCategory->id;
            })
            ->setRowAttr([
                'class' => 'sortable-row',
                'style' => 'cursor: move;',
            ])
            ->rawColumns(['title', 'status', 'action'])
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
            BlogCategory::where('id', (int) $id)->update(['sort_order' => $start + $index + 1]);
        }

        return response()->json(['success' => true]);
    }

    public function create()
    {
        return view('backend::blog-category.form');
    }

    public function store(BlogCategoryStoreRequest $request)
    {
        BlogCategory::create($request->validated() + [
            'status' => $request->status,
            'sort_order' => (int) BlogCategory::max('sort_order') + 1, // new categories go to the end
        ]);

        return response()->json([
            'success' => 'Blog category added successfully',
            'functionCall' => self::CLOSE_MODAL_AND_RELOAD,
        ]);
    }

    public function edit($id)
    {
        $category = BlogCategory::findOrFail($id);

        return view('backend::blog-category.form', compact('category'));
    }

    public function update(BlogCategoryUpdateRequest $request, $id)
    {
        $category = BlogCategory::findOrFail($id);
        $category->update($request->validated() + ['status' => $request->status]);

        return response()->json([
            'success' => 'Blog category updated successfully',
            'functionCall' => self::CLOSE_MODAL_AND_RELOAD,
        ]);
    }

    public function destroy($id)
    {
        $category = BlogCategory::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', 'Blog category deleted successfully');
    }

    public function status($id)
    {
        $category = BlogCategory::findOrFail($id);
        $category->status = $category->status == 'active' ? 'inactive' : 'active';
        $category->save();

        return redirect()->back()->with('success', 'Status updated successfully');
    }
}
