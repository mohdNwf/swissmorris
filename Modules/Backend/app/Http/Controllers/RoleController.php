<?php

namespace Modules\Backend\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Backend\Helpers\RoleHelper;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    protected $roleHelper;

    public function __construct(RoleHelper $roleHelper)
    {
        $this->roleHelper = $roleHelper;
    }

    public function index()
    {
        return view('backend::roles.index');
    }

    public function data(Request $request)
    {
        $roles = $this->roleHelper->all();

        return DataTables::of($roles)
            ->addIndexColumn()
            // Name: first 50 characters, full name in a tooltip when cut
            ->editColumn('name', function ($role) {
                return '<span>'.limit_text(ucfirst((string) $role->name), 50).'</span>';
            })
            ->addColumn('permissions', function ($role) {
                return $role->permissions->count().' '.'Permissions';
            })
            ->addColumn('options', function ($role) {
                $html = '<div class="d-flex align-items-center justify-content-center flex-nowrap gap-2">';
                $html .= '<a href="'.route('admin.roles.edit', encrypt($role->id)).'" class="btn btn-sm btn-light border text-primary py-1 px-2 fs-12px" style="border-radius: 6px;" data-bs-toggle="tooltip" title="'.'Edit'.'"><i class="bi bi-pencil-square"></i></a>';
                if ($role->name !== 'administrator') {
                    $html .= '<form action="'.route('admin.roles.destroy', encrypt($role->id)).'" method="POST" class="d-inline">'.csrf_field().method_field('DELETE');
                    // Opens the shared confirm modal (roles/index.js), which submits this DELETE form
                    $html .= '<button type="button" class="btn btn-sm btn-light border text-danger py-1 px-2 fs-12px js-role-delete" style="border-radius: 6px;" data-bs-toggle="tooltip" title="'.'Delete'.'" aria-label="Delete"><i class="bi bi-trash3"></i></button></form>';
                }
                $html .= '</div>';

                return $html;
            })
            ->rawColumns(['name', 'options'])
            ->make(true);
    }

    public function create()
    {
        $permissions = Permission::orderBy('group_name')->get();

        return view('backend::roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:roles,name',
        ], [
            'name.max' => 'The role name may not be greater than 50 characters.',
        ]);

        $role = $this->roleHelper->store($request);
        if ($role) {
            return redirect()
                ->route('admin.roles.index')
                ->with('success', 'Role created successfully!');
        }

        return redirect()->back()->with('error', 'Something went wrong');
    }

    public function edit($id)
    {
        $permissions = Permission::orderBy('group_name')->get();
        $role = $this->roleHelper->get($id);

        return view('backend::roles.edit', compact('permissions', 'role'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ], [
            'name.max' => 'The role name may not be greater than 100 characters.',
        ]);

        $role = $this->roleHelper->update($request, $id);
        if ($role) {
            return redirect()->route('admin.roles.index')->with('success', 'Role updated successfully');
        }

        return redirect()->back()->with('error', 'Something went wrong');
    }

    public function destroy($id)
    {
        $deleted = $this->roleHelper->delete($id);
        if ($deleted) {
            return redirect()->route('admin.roles.index')->with('success', 'Role deleted successfully');
        }

        return redirect()->back()->with('error', 'Failed to delete role (may be administrator)');
    }
}
