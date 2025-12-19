<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SizeController extends Controller
{
    public function index(Request $request){
        $user = Auth::user();
        $role = $user->role;
        $userId = $user->id;
        $subAdminId = session('selectedSubAdminId');

        // Determine branch_id based on role
        // For sub-admin: use their own id (which acts as branch_id via created_by)
        // For admin: use selectedSubAdminId from session if available, otherwise use their id
        $branchId = null;
        if ($role === 'sub-admin') {
            $branchId = $userId;
        } elseif ($role === 'admin') {
            $branchId = $subAdminId ?? $userId;
        } else {
            // For other roles (staff, etc.), use their branch_id or id
            $branchId = $user->branch_id ?? $userId;
        }

        // Both admin and sub-admin can access, data will be filtered by branch_id via API
        return view('size.all_size', compact('branchId', 'role'));
    }
}
