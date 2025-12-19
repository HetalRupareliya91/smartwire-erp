<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    /**
     * Store Material
     */
    public function storeMaterial(Request $request)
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
                'message' => 'Unauthorized. Only sub-admin can create Material.'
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
            'material_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('materials', 'material_name')->where(function ($q) use ($subAdminId) {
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

        $material = Material::create([
            'material_name' => $request->material_name,
            'created_by' => $subAdminId,
            'isDeleted'  => 0,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Material added successfully.',
            'data'    => $material,
        ], 200);
    }

    /**
     * Get All Materials (Only for sub-admin branch)
     */
    public function getAllMaterial(Request $request)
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
                'message' => 'Unauthorized. Only sub-admin can access Material.',
                'data'    => []
            ], 403);
        }

        $materials = Material::where('isDeleted', 0)
            ->where('created_by', $subAdminId)
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $materials
        ], 200);
    }

    /**
     * Update Material
     */
    public function updateMaterial(Request $request, $id)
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
                    'message' => 'Unauthorized. Only sub-admin can update Material.'
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'material_name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('materials', 'material_name')->ignore($id)->where(function ($q) use ($subAdminId) {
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

            $material = Material::find($id);

            if (!$material || $material->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Material not found.'
                ], 404);
            }

            // Check if material belongs to this sub-admin branch
            if ($material->created_by != $subAdminId) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthorized. You can only update Materials from your branch.'
                ], 403);
            }

            $material->update([
                'material_name' => $request->material_name,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Material updated successfully.',
                'data'    => $material
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to update Material.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete Material (Soft Delete)
     */
    public function destroyMaterial(Request $request, $id)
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
                    'message' => 'Unauthorized. Only sub-admin can delete Material.'
                ], 403);
            }

            $material = Material::find($id);

            if (!$material || $material->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Material not found.'
                ], 404);
            }

            // Check if material belongs to this sub-admin branch
            if ($material->created_by != $subAdminId) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthorized. You can only delete Materials from your branch.'
                ], 403);
            }

            // Check if any product is using this material (if material_id exists in products table)
            // Note: This check will work if products table has material_id column
            $isUsedInProducts = false;
            if (Schema::hasColumn('products', 'material_id')) {
                $isUsedInProducts = Product::where('material_id', $id)->where('isDeleted', 0)->exists();
            }

            if ($isUsedInProducts) {
                return response()->json([
                    'status' => false,
                    'message' => 'This material is associated with products and cannot be deleted.'
                ], 409); // 409 Conflict
            }

            $material->update(['isDeleted' => 1]);

            return response()->json([
                'status'  => true,
                'message' => 'Material deleted successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete Material.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}

