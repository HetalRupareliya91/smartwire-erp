<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Load;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class LoadController extends Controller
{
    /**
     * Store Load
     */
    public function storeLoad(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $validator = Validator::make($request->all(), [
            'load_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('loads', 'load_name')->where(function ($q) {
                    return $q->where('isDeleted', 0);
                })
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        if (!empty($request->sub_admin_id)) {
            $userId = $request->sub_admin_id;
        }

        $load = Load::create([
            'load_name' => $request->load_name,
            'created_by' => $createdBy ?? $userId,
            'isDeleted'  => 0,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Load added successfully.',
            'data'    => $load,
        ], 200);
    }

    /**
     * Get All Loads
     */
    public function getAllLoad(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $selectedSubAdminId = $request->query('selectedSubAdminId') ?? $userId;

        $query = Load::where('isDeleted', 0);

        if ($role === 'sub-admin') {
            $query->where('created_by', $userId);
        } elseif ($role === 'admin' && !empty($selectedSubAdminId)) {
            $subAdmin = User::find($selectedSubAdminId);
            if ($subAdmin) {
                $query->where('created_by', $subAdmin->id);
            }
        } elseif ($role === 'staff') {
            $query->where('created_by', $createdBy);
        }

        $loads = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'data'   => $loads
        ], 200);
    }

    /**
     * Update Load
     */
    public function updateLoad(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'load_name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('loads', 'load_name')->ignore($id)->where(function ($q) {
                        return $q->where('isDeleted', 0);
                    })
                ],
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $load = Load::find($id);

            if (!$load || $load->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Load not found.'
                ], 404);
            }

            $load->update([
                'load_name' => $request->load_name,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Load updated successfully.',
                'data'    => $load
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to update Load.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete Load (Soft Delete)
     */
    public function destroyLoad($id)
    {
        try {
            $load = Load::find($id);

            if (!$load || $load->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Load not found.'
                ], 404);
            }

            // Check if any product is using this load
            $isUsedInProducts = Product::where('load_id', $id)->where('isDeleted', 0)->exists();

            if ($isUsedInProducts) {
                return response()->json([
                    'status' => false,
                    'message' => 'This load is associated with products and cannot be deleted.'
                ], 409); // 409 Conflict
            }

            $load->update(['isDeleted' => 1]);

            return response()->json([
                'status'  => true,
                'message' => 'Load deleted successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete Load.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}

