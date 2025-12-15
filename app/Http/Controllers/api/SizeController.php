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
    // Get All Sizes
    public function getAllSizes(Request $request)
    {
        $user = Auth::guard('api')->user();
        $role = $user->role;
        $userId = $user->id;
        $createdBy = $user->created_by;

        $selectedSubAdminId = $request->query('selectedSubAdminId') ?? $userId;

        $query = Size::where('isDeleted', 0);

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

        $sizes = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status'  => true,
            'message' => 'Size List',
            'data'    => $sizes
        ], 200);
    }

    // Add Size
    public function addSize(Request $request)
    {
        $user = Auth::guard('api')->user();
        $userId = $user->id;
        $createdBy = $user->created_by;

        $validator = Validator::make($request->all(), [
            'size_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('sizes', 'size_name')->where(function ($q) {
                    return $q->where('isDeleted', 0);
                }),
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

        $size = Size::create([
            'size_name' => $request->size_name,
            'created_by' => $createdBy ?? $userId,
            'isDeleted' => 0
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Size added successfully.',
            'data' => $size
        ], 200);
    }

    // Update Size
    public function updateSize(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'size_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('sizes', 'size_name')
                    ->ignore($id)
                    ->where(fn($q) => $q->where('isDeleted', 0)),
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
                'status' => false,
                'message' => 'Size not found.'
            ], 404);
        }

        $size->update([
            'size_name' => $request->size_name
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Size updated successfully.',
            'data' => $size
        ], 200);
    }

    // Soft Delete
    public function deleteSize($id)
    {
        $size = Size::find($id);

        if (!$size || $size->isDeleted) {
            return response()->json([
                'status' => false,
                'message' => 'Size not found.'
            ], 404);
        }

        $size->update(['isDeleted' => 1]);

        return response()->json([
            'status' => true,
            'message' => 'Size deleted successfully.'
        ], 200);
    }
}
