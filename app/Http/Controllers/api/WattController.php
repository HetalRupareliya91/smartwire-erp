<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Watt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class WattController extends Controller
{
    /**
     * Store Watt
     */
    public function storeWatt(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $validator = Validator::make($request->all(), [
            'wattname' => [
                'required',
                'string',
                'max:255',
                Rule::unique('watts', 'wattname')->where(function ($q) {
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

        $watt = Watt::create([
            'wattname'   => $request->wattname,
            'created_by'=> $createdBy ?? $userId,
            'isDeleted' => 0,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Watt added successfully.',
            'data'    => $watt,
        ], 200);
    }

    /**
     * Get All Watts
     */
    public function getAllWatt(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $selectedSubAdminId = $request->query('selectedSubAdminId') ?? $userId;

        $query = Watt::where('isDeleted', 0);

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

        $watts = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'data'   => $watts
        ], 200);
    }

    /**
     * Update Watt
     */
    public function updateWatt(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'wattname' => 'required|string|max:255|unique:watts,wattname,' . $id,
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $watt = Watt::find($id);

            if (!$watt || $watt->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Watt not found.'
                ], 404);
            }

            $watt->update([
                'wattname' => $request->wattname,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Watt updated successfully.',
                'data'    => $watt
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to update Watt.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete Watt (Soft Delete)
     */
    public function destroyWatt($id)
    {
        try {
            $watt = Watt::find($id);

            if (!$watt || $watt->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Watt not found.'
                ], 404);
            }

            // Check if any product is using this watt
            $isUsedInProducts = Product::where('watt_id', $id)->where('isDeleted', 0)->exists();

            if ($isUsedInProducts) {
                return response()->json([
                    'status' => false,
                    'message' => 'This watt is associated with products and cannot be deleted.'
                ], 409); // 409 Conflict
            }

            $watt->update(['isDeleted' => 1]);

            return response()->json([
                'status'  => true,
                'message' => 'Watt deleted successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete Watt.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
