<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\BodyColor;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class BodyColourController extends Controller
{
    /**
     * Store Body Color
     */
    public function storeBodyColor(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $validator = Validator::make($request->all(), [
            'color_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('body_colors', 'color_name')
                    ->where(fn($q) => $q->where('isDeleted', 0))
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

        $bodyColor = BodyColor::create([
            'color_name' => $request->color_name,
            'created_by'=> $createdBy ?? $userId,
            'isDeleted' => 0,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Body color added successfully.',
            'data'    => $bodyColor
        ]);
    }

    /**
     * Get All Body Colors
     */
    public function getAllBodyColor(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $selectedSubAdminId = $request->query('selectedSubAdminId') ?? $userId;

        $query = BodyColor::where('isDeleted', 0);

        if ($role === 'sub-admin') {
            $query->where('created_by', $userId);
        } elseif ($role === 'admin' && $selectedSubAdminId) {
            $query->where('created_by', $selectedSubAdminId);
        } elseif ($role === 'staff') {
            $query->where('created_by', $createdBy);
        }

        return response()->json([
            'status' => true,
            'data'   => $query->orderBy('id', 'desc')->get()
        ]);
    }

    /**
     * Update Body Color
     */
    public function updateBodyColor(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'color_name' => 'required|string|max:255|unique:body_colors,color_name,' . $id,
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $bodyColor = BodyColor::find($id);

        if (!$bodyColor || $bodyColor->isDeleted) {
            return response()->json([
                'status' => false,
                'message' => 'Body color not found.'
            ], 404);
        }

        $bodyColor->update([
            'color_name' => $request->color_name
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Body color updated successfully.',
            'data' => $bodyColor
        ]);
    }

    /**
     * Delete Body Color (Soft Delete)
     */
    public function destroyBodyColor($id)
    {
        $bodyColor = BodyColor::find($id);

        if (!$bodyColor || $bodyColor->isDeleted) {
            return response()->json([
                'status' => false,
                'message' => 'Body color not found.'
            ], 404);
        }

        // Check if any product is using this body color
        $isUsedInProducts = Product::where('bodycolor_id', $id)->where('isDeleted', 0)->exists();

        if ($isUsedInProducts) {
            return response()->json([
                'status' => false,
                'message' => 'This body color is associated with products and cannot be deleted.'
            ], 409); // 409 Conflict
        }

        $bodyColor->update(['isDeleted' => 1]);

        return response()->json([
            'status' => true,
            'message' => 'Body color deleted successfully.'
        ]);
    }
}
