<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Shape;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ShapeController extends Controller
{
    /**
     * Store Shape
     */
    public function storeShape(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $validator = Validator::make($request->all(), [
            'shape_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('shapes', 'shape_name')->where(function ($q) {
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

        $shape = Shape::create([
            'shape_name' => $request->shape_name,
            'created_by' => $createdBy ?? $userId,
            'isDeleted'  => 0,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Shape added successfully.',
            'data'    => $shape,
        ], 200);
    }

    /**
     * Get All Shapes
     */
    public function getAllShape(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $selectedSubAdminId = $request->query('selectedSubAdminId') ?? $userId;

        $query = Shape::where('isDeleted', 0);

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

        $shapes = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'data'   => $shapes
        ], 200);
    }

    /**
     * Update Shape
     */
    public function updateShape(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'shape_name' => 'required|string|max:255|unique:shapes,shape_name,' . $id,
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $shape = Shape::find($id);

            if (!$shape || $shape->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Shape not found.'
                ], 404);
            }

            $shape->update([
                'shape_name' => $request->shape_name,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Shape updated successfully.',
                'data'    => $shape
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to update Shape.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete Shape (Soft Delete)
     */
    public function destroyShape($id)
    {
        try {
            $shape = Shape::find($id);

            if (!$shape || $shape->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Shape not found.'
                ], 404);
            }

            // Check if any product is using this shape
            $isUsedInProducts = Product::where('shape_id', $id)->where('isDeleted', 0)->exists();

            if ($isUsedInProducts) {
                return response()->json([
                    'status' => false,
                    'message' => 'This shape is associated with products and cannot be deleted.'
                ], 409); // 409 Conflict
            }

            $shape->update(['isDeleted' => 1]);

            return response()->json([
                'status'  => true,
                'message' => 'Shape deleted successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete Shape.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
