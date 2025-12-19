<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Lense;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class LenseController extends Controller
{
    /**
     * Store Lense
     */
    public function storeLense(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $validator = Validator::make($request->all(), [
            'lense_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('lenses', 'lense_name')->where(function ($q) {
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

        $lense = Lense::create([
            'lense_name' => $request->lense_name,
            'created_by' => $createdBy ?? $userId,
            'isDeleted'  => 0,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Lense added successfully.',
            'data'    => $lense,
        ], 200);
    }

    /**
     * Get All Lenses
     */
    public function getAllLense(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $selectedSubAdminId = $request->query('selectedSubAdminId') ?? $userId;

        $query = Lense::where('isDeleted', 0);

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

        $lenses = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'data'   => $lenses
        ], 200);
    }

    /**
     * Update Lense
     */
    public function updateLense(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'lense_name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('lenses', 'lense_name')->ignore($id)->where(function ($q) {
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

            $lense = Lense::find($id);

            if (!$lense || $lense->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Lense not found.'
                ], 404);
            }

            $lense->update([
                'lense_name' => $request->lense_name,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Lense updated successfully.',
                'data'    => $lense
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to update Lense.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete Lense (Soft Delete)
     */
    public function destroyLense($id)
    {
        try {
            $lense = Lense::find($id);

            if (!$lense || $lense->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Lense not found.'
                ], 404);
            }

            // Check if any product is using this lense
            $isUsedInProducts = Product::where('lense_id', $id)->where('isDeleted', 0)->exists();

            if ($isUsedInProducts) {
                return response()->json([
                    'status' => false,
                    'message' => 'This lense is associated with products and cannot be deleted.'
                ], 409); // 409 Conflict
            }

            $lense->update(['isDeleted' => 1]);

            return response()->json([
                'status'  => true,
                'message' => 'Lense deleted successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete Lense.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}

