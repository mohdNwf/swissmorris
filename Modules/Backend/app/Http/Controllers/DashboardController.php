<?php

namespace Modules\Backend\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $metrics = [
            'total_users' => User::count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'new_this_month' => User::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];

        return view('backend::index', compact('metrics'));
    }

    /**
     * Update the status of any given model.
     */
    public function updateStatus($model, $id)
    {
        $modelClass = '\\App\\Models\\'.$model;
        if (! class_exists($modelClass)) {
            return response()->json(['error' => 'Model not found']);
        }

        try {
            $id = (ctype_xdigit($id) && strlen($id) % 2 === 0) ? decrypt(hex2bin($id)) : decrypt($id);
        } catch (\Exception $e) {
            // Keep original ID if it's not encrypted or not valid
        }

        $record = $modelClass::find($id);
        if ($record) {
            if ($record instanceof User && $record->isRoot()) {
                return response()->json(['error' => 'Root Super Admin status cannot be deactivated.'], 403);
            }

            if ($record->status == 'active') {
                $record->status = 'inactive';
            } elseif ($record->status == 'inactive') {
                $record->status = 'active';
            } elseif ($record->status == 1) {
                $record->status = 0;
            } else {
                $record->status = 1;
            }
            $record->save();

            return response()->json(['success' => 'Status updated successfully']);
        }

        return response()->json(['error' => 'Record not found']);
    }
}
