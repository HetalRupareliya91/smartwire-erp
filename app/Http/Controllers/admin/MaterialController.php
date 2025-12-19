<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaterialController extends Controller
{
    public function index(Request $request){
        $user = Auth::user();
        $role = $user->role;
        $subAdminId = session('selectedSubAdminId');

        // Only allow sub-admin or admin viewing a sub-admin branch
        if (!($role === 'sub-admin' || ($role === 'admin' && $subAdminId && $subAdminId != 1))) {
            abort(403, 'Unauthorized action.');
        }
        return view('material.all_material');
    }
}

