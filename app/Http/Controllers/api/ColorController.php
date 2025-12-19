<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Color;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ColorController extends Controller
{
    /**
     * Store Color
     */
    public function storeColor(Request $request)
    {
        $authUser = Auth::guard('api')->user();
        $role = $authUser->role;
        $authUserId = $authUser->id;

        // Determine which sub-admin branch this belongs to
        $subAdminId = null;
        if ($role === 'admin' && !empty($request->selectedSubAdminId)) {
            $subAdminId = $request->selectedSubAdminId;
        } elseif ($role === 'sub-admin') {
            $subAdminId = $authUserId;
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Unauthorized. Only sub-admin can create Color.'
            ], 403);
        }

        // Verify the sub-admin user exists
        $subAdminUser = User::find($subAdminId);
        if (!$subAdminUser) {
            return response()->json([
                'status'  => false,
                'message' => 'Sub-admin branch not found.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'color_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('colors', 'color_name')->where(function ($q) use ($subAdminId) {
                    return $q->where('isDeleted', 0)->where('created_by', $subAdminId);
                })
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $color = Color::create([
            'color_name' => $request->color_name,
            'created_by' => $subAdminId,
            'isDeleted'  => 0,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Color added successfully.',
            'data'    => $color,
        ], 200);
    }

    /**
     * Get All Colors (Only for sub-admin branch)
     */
    public function getAllColor(Request $request)
    {
        $authUser = Auth::guard('api')->user();
        $role = $authUser->role;
        $authUserId = $authUser->id;

        // Determine which sub-admin branch to filter by
        $subAdminId = null;
        if ($role === 'admin' && !empty($request->selectedSubAdminId)) {
            $subAdminId = $request->selectedSubAdminId;
        } elseif ($role === 'sub-admin') {
            $subAdminId = $authUserId;
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Unauthorized. Only sub-admin can access Color.',
                'data'    => []
            ], 403);
        }

        $colors = Color::where('isDeleted', 0)
            ->where('created_by', $subAdminId)
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $colors
        ], 200);
    }

    /**
     * Update Color
     */
    public function updateColor(Request $request, $id)
    {
        try {
            $authUser = Auth::guard('api')->user();
            $role = $authUser->role;
            $authUserId = $authUser->id;

            // Determine which sub-admin branch this belongs to
            $subAdminId = null;
            if ($role === 'admin' && !empty($request->selectedSubAdminId)) {
                $subAdminId = $request->selectedSubAdminId;
            } elseif ($role === 'sub-admin') {
                $subAdminId = $authUserId;
            } else {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthorized. Only sub-admin can update Color.'
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'color_name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('colors', 'color_name')->ignore($id)->where(function ($q) use ($subAdminId) {
                        return $q->where('isDeleted', 0)->where('created_by', $subAdminId);
                    })
                ],
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $color = Color::find($id);

            if (!$color || $color->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Color not found.'
                ], 404);
            }

            // Check if color belongs to this sub-admin branch
            if ($color->created_by != $subAdminId) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthorized. You can only update Colors from your branch.'
                ], 403);
            }

            $color->update([
                'color_name' => $request->color_name,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Color updated successfully.',
                'data'    => $color
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to update Color.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete Color (Soft Delete)
     */
    public function destroyColor(Request $request, $id)
    {
        try {
            $authUser = Auth::guard('api')->user();
            $role = $authUser->role;
            $authUserId = $authUser->id;

            // Determine which sub-admin branch this belongs to
            $subAdminId = null;
            if ($role === 'admin' && !empty($request->selectedSubAdminId)) {
                $subAdminId = $request->selectedSubAdminId;
            } elseif ($role === 'sub-admin') {
                $subAdminId = $authUserId;
            } else {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthorized. Only sub-admin can delete Color.'
                ], 403);
            }

            $color = Color::find($id);

            if (!$color || $color->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Color not found.'
                ], 404);
            }

            // Check if color belongs to this sub-admin branch
            if ($color->created_by != $subAdminId) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthorized. You can only delete Colors from your branch.'
                ], 403);
            }

            // Check if any product is using this color (if color_id exists in products table)
            // Note: This check will work if products table has color_id column
            $isUsedInProducts = false;
            if (Schema::hasColumn('products', 'color_id')) {
                $isUsedInProducts = Product::where('color_id', $id)->where('isDeleted', 0)->exists();
            }

            if ($isUsedInProducts) {
                return response()->json([
                    'status' => false,
                    'message' => 'This color is associated with products and cannot be deleted.'
                ], 409); // 409 Conflict
            }

            $color->update(['isDeleted' => 1]);

            return response()->json([
                'status'  => true,
                'message' => 'Color deleted successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete Color.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}

