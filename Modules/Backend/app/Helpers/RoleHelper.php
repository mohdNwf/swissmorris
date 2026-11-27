<?php

namespace Modules\Backend\Helpers;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleHelper
{
    public function store($request)
    {
        try {
            $role = Role::create([
                'name' => $request->name,
                'guard_name' => 'web',
            ]);

            if ($request->has('permissions')) {
                $role->syncPermissions($request->permissions);
            }

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function all()
    {
        return Role::latest()->get();
    }

    public function getQuery($request)
    {
        return Role::query()->latest();
    }

    public function get($id)
    {
        return Role::findOrFail(decrypt($id));
    }

    public function update($request, $id)
    {
        try {
            $role = $this->get($id);

            $role->update([
                'name' => $request->name,
                'guard_name' => 'web',
            ]);

            if ($request->has('permissions')) {
                $permissions = Permission::whereIn('name', $request->permissions)
                    ->where('guard_name', 'web')
                    ->get();

                $role->syncPermissions($permissions);
            } else {
                $role->syncPermissions([]);
            }

            app()[PermissionRegistrar::class]->forgetCachedPermissions();

            return true;

        } catch (\Exception $e) {
            return false;
        }
    }

    public function delete($id)
    {
        try {
            $role = Role::find(decrypt($id));

            if ($role->name === 'administrator') {
                return false;
            }
            if ($role) {
                $role->delete();

                return true;
            }
        } catch (\Exception $e) {
            return false;
        }
    }
}
