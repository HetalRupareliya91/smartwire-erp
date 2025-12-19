<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Size;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SizeController extends Controller
{
    /**
     * Store Size
     */
    public function storeSize(Request $request)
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
                'message' => 'Unauthorized. Only sub-admin can create Size.'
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
            'size_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('sizes', 'size_name')->where(function ($q) use ($subAdminId) {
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

        $size = Size::create([
            'size_name' => $request->size_name,
            'created_by' => $subAdminId,
            'isDeleted'  => 0,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Size added successfully.',
            'data'    => $size,
        ], 200);
    }

    /**
     * Get All Sizes (Only for sub-admin branch)
     */
    public function getAllSizes(Request $request)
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
                'message' => 'Unauthorized. Only sub-admin can access Size.',
                'data'    => []
            ], 403);
        }

        $sizes = Size::where('isDeleted', 0)
            ->where('created_by', $subAdminId)
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $sizes
        ], 200);
    }

    /**
     * Update Size
     */
    public function updateSize(Request $request, $id)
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
                    'message' => 'Unauthorized. Only sub-admin can update Size.'
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'size_name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('sizes', 'size_name')->ignore($id)->where(function ($q) use ($subAdminId) {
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

            $size = Size::find($id);

            if (!$size || $size->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Size not found.'
                ], 404);
            }

            // Check if size belongs to this sub-admin branch
            if ($size->created_by != $subAdminId) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthorized. You can only update Sizes from your branch.'
                ], 403);
            }

            $size->update([
                'size_name' => $request->size_name,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Size updated successfully.',
                'data'    => $size
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to update Size.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete Size (Soft Delete)
     */
    public function destroySize(Request $request, $id)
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
                    'message' => 'Unauthorized. Only sub-admin can delete Size.'
                ], 403);
            }

            $size = Size::find($id);

            if (!$size || $size->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Size not found.'
                ], 404);
            }

            // Check if size belongs to this sub-admin branch
            if ($size->created_by != $subAdminId) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthorized. You can only delete Sizes from your branch.'
                ], 403);
            }

            $size->update(['isDeleted' => 1]);

            return response()->json([
                'status'  => true,
                'message' => 'Size deleted successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete Size.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
