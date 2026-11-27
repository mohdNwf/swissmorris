<?php

namespace Modules\Backend\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Modules\Backend\Http\Requests\Testimonial\TestimonialStoreRequest;
use Modules\Backend\Http\Requests\Testimonial\TestimonialUpdateRequest;
use Yajra\DataTables\Facades\DataTables;

class TestimonialController extends Controller
{
    public function index()
    {
        return view('backend::testimonial.index');
    }

    public function data(Request $request)
    {
        $query = Testimonial::query()->latest()->datatable();

        // Status filter (active / inactive); "all" or empty shows everything
        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'], true)) {
            $query->where('status', $request->status);
        }

        // Rating filter (exact stars, 1–5); "all" or empty shows every rating
        if ($request->filled('rating') && in_array($request->rating, ['1', '2', '3', '4', '5'], true)) {
            $query->where('rating', (int) $request->rating);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('customer', function ($testimonial) {
                $image = $testimonial->image ? getImage($testimonial->image) : asset('assets/images/default/avatar.jpg');
                $designation = $testimonial->designation
                    ? '<small class="text-muted fs-12px">'.e(limit_text($testimonial->designation, 25)).'</small>'
                    : '';

                return '
                    <div class="d-flex align-items-center gap-2">
                        <img class="img-fluid rounded-circle object-fit-cover" width="36" height="36" src="'.$image.'" alt="'.e($testimonial->image_alt ?: $testimonial->name).'" />
                        <div class="text-nowrap">
                            <div class="fw-semibold text-dark fs-14px">'.e(limit_text($testimonial->name, 25)).'</div>
                            '.$designation.'
                        </div>
                    </div>
                ';
            })
            ->filterColumn('customer', function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                        ->orWhere('designation', 'like', "%{$keyword}%");
                });
            })
            ->addColumn('rating', function ($testimonial) {
                $rating = (int) $testimonial->rating;
                $stars = '';
                for ($i = 1; $i <= 5; $i++) {
                    $stars .= $i <= $rating
                        ? '<i class="bi bi-star-fill text-warning"></i> '
                        : '<i class="bi bi-star text-secondary opacity-50"></i> ';
                }

                return '<div class="d-flex align-items-center gap-1 text-nowrap">'.$stars.' <span class="ms-1 fw-medium fs-13px text-dark">('.$rating.'/5)</span></div>';
            })
            ->editColumn('feedback', function ($testimonial) {
                return e(limit_text(trim(str_replace("\u{00A0}", ' ', html_entity_decode(strip_tags($testimonial->feedback), ENT_QUOTES | ENT_HTML5, 'UTF-8'))), 50));
            })
            ->addColumn('status', function ($testimonial) {
                $status = $testimonial->status == 'active' ? 'checked' : '';

                return '
                    <label class="status-pill-toggle">
                        <input type="checkbox" role="switch" onchange="actionTo(\''.route('admin.status.update', ['model' => 'Testimonial', 'id' => $testimonial->id]).'\')" '.$status.'>
                        <span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Active</span><span class="status-pill-toggle__text status-pill-toggle__text--off">Inactive</span><span class="status-pill-toggle__knob"></span></span></label>
                ';
            })
            ->addColumn('action', function ($testimonial) {
                $editUrl = route('admin.testimonial.edit', $testimonial->id);
                $deleteUrl = route('admin.testimonial.delete', $testimonial->id);

                return '
                    <div class="d-flex gap-2 justify-content-center align-items-center flex-nowrap text-nowrap">
                        <a href="'.$editUrl.'" class="btn btn-sm btn-outline-primary" style="font-size: 11px;" data-bs-toggle="tooltip" title="Edit" aria-label="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <a href="javascript:void(0);" onclick="confirmModal(\''.$deleteUrl.'\')" class="btn btn-sm btn-outline-danger" style="font-size: 11px;" data-bs-toggle="tooltip" title="Delete" aria-label="Delete">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                ';
            })
            ->rawColumns(['customer', 'rating', 'feedback', 'status', 'action'])
            ->make(true);
    }

    public function create()
    {
        return view('backend::testimonial.create');
    }

    public function store(TestimonialStoreRequest $request)
    {
        $uploads = Testimonial::handleImageUploads(
            $request,
            Testimonial::fileFields(),
            (new Testimonial)->fileDirectory()
        );

        Testimonial::create(array_merge($request->validated(), $uploads));

        return redirect(route('admin.testimonial.index'))->with('success', 'Testimonial added successfully');
    }

    public function edit($id)
    {
        $testimonial = Testimonial::findOrFail($id);

        return view('backend::testimonial.edit', compact('testimonial'));
    }

    public function update(TestimonialUpdateRequest $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        $uploads = Testimonial::handleImageUploads(
            $request,
            Testimonial::fileFields(),
            $testimonial->fileDirectory(),
            $testimonial
        );

        $testimonial->update(array_merge($request->validated(), $uploads));

        return redirect(route('admin.testimonial.index'))->with('success', 'Testimonial updated successfully');
    }

    public function destroy($id)
    {
        Testimonial::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Testimonial deleted successfully');
    }

    public function status($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->status = $testimonial->status == 'active' ? 'inactive' : 'active';
        $testimonial->save();

        return redirect()->back()->with('success', 'Status updated successfully');
    }
}
