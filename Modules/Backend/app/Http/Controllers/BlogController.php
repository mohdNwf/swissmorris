<?php

namespace Modules\Backend\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Modules\Backend\Http\Requests\Blog\BlogStoreRequest;
use Modules\Backend\Http\Requests\Blog\BlogUpdateRequest;
use Yajra\DataTables\Facades\DataTables;

class BlogController extends Controller
{
    public function index()
    {
        // For the Category filter (inactive ones too: their blogs still exist)
        $categories = BlogCategory::orderBy('title')->get(['id', 'title']);

        return view('backend::blog.index', compact('categories'));
    }

    public function data(Request $request)
    {

        $query = Blog::with('category')->latest()->datatable();

        // Status filter (active / inactive); "all" or empty shows everything
        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'], true)) {
            $query->where('status', $request->status);
        }

        // Category filter; "all" or empty shows every category
        if ($request->filled('category_id') && $request->category_id !== 'all') {
            $query->where('blog_category_id', (int) $request->category_id);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('thumbnail', function ($blog) {
                $image = $blog->thumbnail_image ? getImage($blog->thumbnail_image) : asset('assets/images/default/no-image.png');

                return '<img class="img-fluid rounded object-fit-cover" width="45" height="45" src="'.$image.'" alt="thumbnail" />';
            })
            ->addColumn('category', function ($blog) {
                return $blog->category ? limit_text($blog->category->title, 50) : '-';
            })
            ->addColumn('status', function ($blog) {
                $status = $blog->status == 'active' ? 'checked' : '';

                return '
                    <label class="status-pill-toggle">
                        <input type="checkbox" role="switch" onchange="actionTo(\''.route('admin.status.update', ['model' => 'Blog', 'id' => $blog->id]).'\')" '.$status.'>
                        <span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Active</span><span class="status-pill-toggle__text status-pill-toggle__text--off">Inactive</span><span class="status-pill-toggle__knob"></span></span></label>
                    
                ';
            })
            ->addColumn('action', function ($blog) {
                $editUrl = route('admin.blog.edit', $blog->id);
                $deleteUrl = route('admin.blog.delete', $blog->id);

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
            ->rawColumns(['thumbnail', 'category', 'status', 'action'])
            ->make(true);
    }

    public function create()
    {
        $categories = BlogCategory::active()->get();

        return view('backend::blog.create', compact('categories'));
    }

    public function store(BlogStoreRequest $request)
    {
        $data = $request->validated();

        $uploads = Blog::handleImageUploads(
            $request,
            Blog::fileFields(),
            (new Blog)->fileDirectory()
        );

        Blog::create(array_merge($data, $uploads));

        return redirect(route('admin.blog.index'))->with('success', 'Blog added successfully');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        $categories = BlogCategory::active()->get();

        return view('backend::blog.edit', compact('blog', 'categories'));
    }

    public function update(BlogUpdateRequest $request, $id)
    {
        $blog = Blog::findOrFail($id);
        $data = $request->validated();

        $uploads = Blog::handleImageUploads(
            $request,
            Blog::fileFields(),
            (new Blog)->fileDirectory(),
            $blog
        );

        $blog->update(array_merge($data, $uploads));

        return redirect(route('admin.blog.index'))->with('success', 'Blog updated successfully');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        $blog->delete();

        return redirect()->back()->with('success', 'Blog deleted successfully');
    }

    public function status($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->status = $blog->status == 'active' ? 'inactive' : 'active';
        $blog->save();

        return redirect()->back()->with('success', 'Status updated successfully');
    }
}
