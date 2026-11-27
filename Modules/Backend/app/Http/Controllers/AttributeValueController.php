<?php

namespace Modules\Backend\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

/**
 * Masters → Product Attributes: the options of each product filter group.
 */
class AttributeValueController extends Controller
{
    // Sent back after a modal save: close #ajaxModal and redraw the table on its current page.
    private const CLOSE_MODAL_AND_RELOAD = "bootstrap.Modal.getInstance(document.getElementById('ajaxModal')).hide(); $('#attribute-value-table').DataTable().ajax.reload(null, false);";

    public function redirectToFirst()
    {
        $first = Attribute::sorted()->first();
        abort_unless($first, 404, 'No product attributes found. Run: php artisan db:seed --class=AttributeSeeder');

        return redirect()->route('admin.attribute.index', $first->code);
    }

    public function index(Attribute $attribute)
    {
        $attributes = Attribute::sorted()->withCount('values')->get();

        return view('backend::attribute.index', compact('attribute', 'attributes'));
    }

    public function data(Request $request, Attribute $attribute)
    {
        $query = $attribute->values()->withCount('products')->getQuery();

        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'], true)) {
            $query->where('status', $request->status);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('value', fn ($value) => e(limit_text($value->value, 60)))
            ->editColumn('sort_order', fn ($value) => '<span class="badge bg-secondary">'.(int) $value->sort_order.'</span>')
            ->editColumn('products_count', fn ($value) => '<span class="badge bg-light text-dark border">'.(int) $value->products_count.'</span>')
            ->addColumn('status', function ($value) {
                $checked = $value->status == 'active' ? 'checked' : '';

                return '
                    <label class="status-pill-toggle">
                        <input type="checkbox" role="switch" onchange="actionTo(\''.route('admin.status.update', ['model' => 'AttributeValue', 'id' => $value->id]).'\')" '.$checked.'>
                        <span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Active</span><span class="status-pill-toggle__text status-pill-toggle__text--off">Inactive</span><span class="status-pill-toggle__knob"></span></span></label>
                ';
            })
            ->addColumn('action', function ($value) use ($attribute) {
                $editUrl = route('admin.attribute.edit', [$attribute->code, $value->id]);
                $deleteUrl = route('admin.attribute.delete', [$attribute->code, $value->id]);

                return '
                    <div class="d-flex gap-2 justify-content-center flex-nowrap">
                        <a href="javascript:void(0);" onclick="ajaxModal(\''.$editUrl.'\', \'Edit Value\', \'\')" class="btn btn-sm btn-outline-primary" style="font-size: 11px;" data-bs-toggle="tooltip" title="Edit" aria-label="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <a href="javascript:void(0);" onclick="confirmModal(\''.$deleteUrl.'\')" class="btn btn-sm btn-outline-danger" style="font-size: 11px;" data-bs-toggle="tooltip" title="Delete" aria-label="Delete">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                ';
            })
            ->setRowId(fn ($value) => 'row_'.$value->id)
            ->setRowAttr(['class' => 'sortable-row', 'style' => 'cursor: move;'])
            ->rawColumns(['value', 'sort_order', 'products_count', 'status', 'action'])
            ->make(true);
    }

    public function updateSortOrder(Request $request, Attribute $attribute)
    {
        $ids = $request->input('ids');
        if (! is_array($ids)) {
            return response()->json(['success' => false], 400);
        }

        $start = max(0, (int) $request->input('start', 0));
        foreach (array_values($ids) as $index => $id) {
            $attribute->values()->where('id', (int) $id)->update(['sort_order' => $start + $index + 1]);
        }

        return response()->json(['success' => true]);
    }

    public function create(Attribute $attribute)
    {
        return view('backend::attribute.form', compact('attribute'));
    }

    public function store(Request $request, Attribute $attribute)
    {
        $attribute->values()->create($this->validated($request, $attribute));

        return response()->json([
            'success' => 'Value added successfully',
            'functionCall' => self::CLOSE_MODAL_AND_RELOAD,
        ]);
    }

    public function edit(Attribute $attribute, $id)
    {
        $value = $attribute->values()->findOrFail($id);

        return view('backend::attribute.form', compact('attribute', 'value'));
    }

    public function update(Request $request, Attribute $attribute, $id)
    {
        $value = $attribute->values()->findOrFail($id);
        $value->update($this->validated($request, $attribute, $value));

        return response()->json([
            'success' => 'Value updated successfully',
            'functionCall' => self::CLOSE_MODAL_AND_RELOAD,
        ]);
    }

    public function destroy(Attribute $attribute, $id)
    {
        $value = $attribute->values()->withCount('products')->findOrFail($id);

        // Deleting would silently remove it from those products: ask to deactivate instead
        if ($value->products_count > 0) {
            return redirect()->back()->with('error', "\"{$value->value}\" is used by {$value->products_count} product(s). Set it to inactive instead, or remove it from those products first.");
        }

        $value->delete();

        return redirect()->back()->with('success', 'Value deleted successfully');
    }

    private function validated(Request $request, Attribute $attribute, ?AttributeValue $value = null): array
    {
        $request->merge(['status' => $request->has('status') ? 'active' : 'inactive']);

        $data = $request->validate([
            'value' => [
                'required', 'string', 'max:255',
                // unique per attribute, compared on the slug ("Black & Red" = "black and red")
                function ($field, $input, $fail) use ($attribute, $value) {
                    $exists = $attribute->values()
                        ->where('slug', AttributeValue::makeSlug((string) $input))
                        ->when($value, fn ($q) => $q->where('id', '!=', $value->id))
                        ->exists();
                    if ($exists) {
                        $fail("This value already exists in {$attribute->name}.");
                    }
                },
            ],
            'sort_order' => 'nullable|integer|min:0',
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ], [
            'value.required' => 'Please enter a value.',
        ]);

        // Sort order left empty on edit: keep the current position
        if ($value && ($data['sort_order'] ?? null) === null) {
            unset($data['sort_order']);
        }

        return $data;
    }
}
