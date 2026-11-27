<?php

namespace Modules\Backend\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Modules\Backend\Http\Requests\User\StoreUserRequest;
use Modules\Backend\Http\Requests\User\UpdateUserRequest;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of the users based on type.
     */
    public function index($type)
    {
        return view("backend::users.{$type}.index");
    }

    public function adminData(Request $request)
    {
        $query = User::where('role', 'admin')->latest();

        if ($request->filled('search_term')) {
            $search = $request->search_term;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('role') && $request->role !== 'all') {
            $query->role($request->role);
        }

        if ($request->filled('email')) {
            $query->where('email', 'like', "%{$request->email}%");
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('user', function ($user) {
                $image = $user->image ? getImage($user->image) : getImage(null);

                // Name: first 50 characters, full name in a tooltip when cut
                $nameHtml = limit_text($user->name, 50);

                return '
                    <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                        <div class="dAdmin_profile_img">
                            <img class="img-fluid rounded-circle object-fit-cover" width="45" height="45" src="'.$image.'" />
                        </div>
                        <div class="ms-1">
                            <p>'.$nameHtml.'</p>
                        </div>
                    </div>
                ';
            })
            ->addColumn('email', function ($user) {
                return '<div class="dAdmin_info_name min-w-150px"><p>'.htmlspecialchars($user->email ?? 'N/A').'</p></div>';
            })
            ->addColumn('role', function ($user) {
                $roleName = $user->getRoleNames()->first() ?? 'N/A';

                return '<div class="dAdmin_info_name min-w-150px"><p>'.htmlspecialchars(ucfirst($roleName)).'</p></div>';
            })
            ->addColumn('status', function ($user) {
                if ($user->isRoot()) {
                    return '<label class="status-pill-toggle" title="Root Super Admin status cannot be deactivated"><input type="checkbox" role="switch" checked disabled><span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Active</span><span class="status-pill-toggle__text status-pill-toggle__text--off">Inactive</span><span class="status-pill-toggle__knob"></span></span></label>';
                }
                $status = $user->status == 1 ? 'checked' : '';

                return '
                    <label class="status-pill-toggle">
                        <input type="checkbox" role="switch" onchange="actionTo(\''.route('admin.status.update', ['model' => 'User', 'id' => bin2hex(encrypt($user->id))]).'\')" '.$status.'>
                        <span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Active</span><span class="status-pill-toggle__text status-pill-toggle__text--off">Inactive</span><span class="status-pill-toggle__knob"></span></span></label>
                    
                ';
            })
            ->addColumn('action', function ($user) {
                $editUrl = route('admin.admins.edit', bin2hex(encrypt($user->id)));
                $deleteUrl = route('admin.admins.delete', bin2hex(encrypt($user->id)));
                if ($user->isRoot()) {
                    return '
                        <div class="d-flex gap-2 justify-content-center flex-nowrap">
                            <a href="'.$editUrl.'" class="btn btn-sm btn-outline-primary" style="font-size: 11px;" title="Edit" data-bs-toggle="tooltip">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-secondary opacity-50" style="font-size: 11px; cursor: not-allowed;" title="Root Super Admin cannot be deleted" disabled>
                                <i class="bi bi-shield-lock"></i>
                            </button>
                        </div>
                    ';
                }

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
            ->rawColumns(['user', 'email', 'role', 'status', 'action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new user.
     */
    public function create($type)
    {
        $roles = [];
        if ($type === 'admin') {
            $roles = Role::where('guard_name', 'web')->get();
        }

        return view("backend::users.{$type}.create", compact('roles'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(StoreUserRequest $request, $type)
    {
        $userData = $request->validated();
        $userData['role'] = $type;
        $userData['status'] = $userData['status'] ?? 1;

        $uploads = User::handleImageUploads($request, ['photo'], 'users');
        if (isset($uploads['photo'])) {
            $userData['image'] = $uploads['photo'];
        }

        $user = User::create($userData);
        $user->syncUserRole($request->role_id, $type);

        return redirect()->route($type == 'admin' ? 'admin.admins.index' : 'admin.student.index')->with('success', ucfirst($type).' created successfully.');
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit($id, $type)
    {
        $id = (ctype_xdigit($id) && strlen($id) % 2 === 0) ? decrypt(hex2bin($id)) : decrypt($id);
        $user = User::findOrFail($id);

        $roles = [];
        if ($type === 'admin') {
            $roles = Role::where('guard_name', 'web')->get();
        }

        // Match the variables expected by the views
        if ($type === 'admin') {
            return view("backend::users.{$type}.edit", ['admin' => $user, 'roles' => $roles]);
        } else {
            return view("backend::users.{$type}.edit", ['student' => $user, 'user' => $user, 'roles' => $roles]);
        }
    }

    /**
     * Update the specified user in storage.
     */
    public function update(UpdateUserRequest $request, $id, $type)
    {
        $id = (ctype_xdigit($id) && strlen($id) % 2 === 0) ? decrypt(hex2bin($id)) : decrypt($id);
        $user = User::findOrFail($id);
        $userData = $request->validated();
        $userData['status'] = $userData['status'] ?? 1;

        if (empty($userData['password'])) {
            unset($userData['password']);
        }

        $uploads = User::handleImageUploads($request, ['photo'], 'users', clone $user);
        if (isset($uploads['photo'])) {
            $userData['image'] = $uploads['photo'];
        }

        $user->update($userData);
        $user->syncUserRole($request->role_id, $type);

        return redirect()->route($type == 'admin' ? 'admin.admins.index' : 'admin.student.index')->with('success', ucfirst($type).' updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy($id, $type)
    {
        $id = (ctype_xdigit($id) && strlen($id) % 2 === 0) ? decrypt(hex2bin($id)) : decrypt($id);
        $user = User::findOrFail($id);

        if ($user->isRoot()) {
            return redirect()->route($type == 'admin' ? 'admin.admins.index' : 'admin.student.index')->with('error', 'The Root Super Admin user cannot be deleted.');
        }

        $user->deleteFileIfExists($user->image);

        $user->delete();

        return redirect()->route($type == 'admin' ? 'admin.admins.index' : 'admin.student.index')->with('success', ucfirst($type).' deleted successfully.');
    }
}
