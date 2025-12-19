<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProductTypeController extends Controller
{
    /**
     * Store Product Type
     */
    public function storeProductType(Request $request)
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
                'message' => 'Unauthorized. Only sub-admin can create Product Type.'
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
            'product_type_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('product_types', 'product_type_name')->where(function ($q) use ($subAdminId) {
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

        $productType = ProductType::create([
            'product_type_name' => $request->product_type_name,
            'created_by' => $subAdminId,
            'isDeleted'  => 0,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Product Type added successfully.',
            'data'    => $productType,
        ], 200);
    }

    /**
     * Get All Product Types (Only for sub-admin branch)
     */
    public function getAllProductType(Request $request)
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
                'message' => 'Unauthorized. Only sub-admin can access Product Type.',
                'data'    => []
            ], 403);
        }

        $productTypes = ProductType::where('isDeleted', 0)
            ->where('created_by', $subAdminId)
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $productTypes
        ], 200);
    }

    /**
     * Update Product Type
     */
    public function updateProductType(Request $request, $id)
    {
        try {
            $authUser = Auth::guard('api')->user();
            $role = $authUser->role;
            $authUserId = $authUser->id;

            // Determine which sub-admin branch this belongs to
            $subAdminId = $request->selectedSubAdminId ?? $authUserId;

            $validator = Validator::make($request->all(), [
                'product_type_name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('product_types', 'product_type_name')->ignore($id)->where(function ($q) use ($subAdminId) {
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

            $productType = ProductType::find($id);

            if (!$productType || $productType->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Product Type not found.'
                ], 404);
            }
            // dd($productType->created_by != $subAdminId);
            // Check if product type belongs to this sub-admin branch
            if ($productType->created_by != $subAdminId) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthorized. You can only update Product Types from your branch.'
                ], 403);
            }

            $productType->update([
                'product_type_name' => $request->product_type_name,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Product Type updated successfully.',
                'data'    => $productType
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to update Product Type.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete Product Type (Soft Delete)
     */
    public function destroyProductType(Request $request, $id)
    {
        try {
            $authUser = Auth::guard('api')->user();
            $role = $authUser->role;
            $authUserId = $authUser->id;

            // Determine which sub-admin branch this belongs to
            $subAdminId = $request->selectedSubAdminId ?? $authUserId;

            $productType = ProductType::find($id);

            if (!$productType || $productType->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Product Type not found.'
                ], 404);
            }

            // Check if product type belongs to this sub-admin branch
            if ($productType->created_by != $subAdminId) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthorized. You can only delete Product Types from your branch.'
                ], 403);
            }

            // Check if any product is using this product type (if product_type_id exists in products table)
            // Note: This check will work if products table has product_type_id column
            $isUsedInProducts = false;
            if (Schema::hasColumn('products', 'product_type_id')) {
                $isUsedInProducts = Product::where('product_type_id', $id)->where('isDeleted', 0)->exists();
            }

            if ($isUsedInProducts) {
                return response()->json([
                    'status' => false,
                    'message' => 'This product type is associated with products and cannot be deleted.'
                ], 409); // 409 Conflict
            }

            $productType->update(['isDeleted' => 1]);

            return response()->json([
                'status'  => true,
                'message' => 'Product Type deleted successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete Product Type.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}

