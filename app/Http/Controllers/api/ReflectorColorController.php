<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ReflectorColor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ReflectorColorController extends Controller
{
    /**
     * Store Reflector Color
     */
    public function storeReflectorColor(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $validator = Validator::make($request->all(), [
            'reflector_color_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('reflector_colors', 'reflector_color_name')->where(function ($q) {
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

        $reflectorColor = ReflectorColor::create([
            'reflector_color_name' => $request->reflector_color_name,
            'created_by' => $createdBy ?? $userId,
            'isDeleted'  => 0,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Reflector Color added successfully.',
            'data'    => $reflectorColor,
        ], 200);
    }

    /**
     * Get All Reflector Colors
     */
    public function getAllReflectorColor(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $selectedSubAdminId = $request->query('selectedSubAdminId') ?? $userId;

        $query = ReflectorColor::where('isDeleted', 0);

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

        $reflectorColors = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'data'   => $reflectorColors
        ], 200);
    }

    /**
     * Update Reflector Color
     */
    public function updateReflectorColor(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'reflector_color_name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('reflector_colors', 'reflector_color_name')->ignore($id)->where(function ($q) {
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

            $reflectorColor = ReflectorColor::find($id);

            if (!$reflectorColor || $reflectorColor->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Reflector Color not found.'
                ], 404);
            }

            $reflectorColor->update([
                'reflector_color_name' => $request->reflector_color_name,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Reflector Color updated successfully.',
                'data'    => $reflectorColor
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to update Reflector Color.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete Reflector Color (Soft Delete)
     */
    public function destroyReflectorColor($id)
    {
        try {
            $reflectorColor = ReflectorColor::find($id);

            if (!$reflectorColor || $reflectorColor->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Reflector Color not found.'
                ], 404);
            }

            // Check if any product is using this reflector color
            $isUsedInProducts = Product::where('reflector_color_id', $id)->where('isDeleted', 0)->exists();

            if ($isUsedInProducts) {
                return response()->json([
                    'status' => false,
                    'message' => 'This reflector color is associated with products and cannot be deleted.'
                ], 409); // 409 Conflict
            }

            $reflectorColor->update(['isDeleted' => 1]);

            return response()->json([
                'status'  => true,
                'message' => 'Reflector Color deleted successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete Reflector Color.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}

