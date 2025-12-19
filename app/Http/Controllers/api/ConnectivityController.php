<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Connectivity;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ConnectivityController extends Controller
{
    /**
     * Store Connectivity
     */
    public function storeConnectivity(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $validator = Validator::make($request->all(), [
            'connectivity_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('connectivities', 'connectivity_name')->where(function ($q) {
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

        $connectivity = Connectivity::create([
            'connectivity_name' => $request->connectivity_name,
            'created_by' => $createdBy ?? $userId,
            'isDeleted'  => 0,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Connectivity added successfully.',
            'data'    => $connectivity,
        ], 200);
    }

    /**
     * Get All Connectivities
     */
    public function getAllConnectivity(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $selectedSubAdminId = $request->query('selectedSubAdminId') ?? $userId;

        $query = Connectivity::where('isDeleted', 0);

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

        $connectivities = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'data'   => $connectivities
        ], 200);
    }

    /**
     * Update Connectivity
     */
    public function updateConnectivity(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'connectivity_name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('connectivities', 'connectivity_name')->ignore($id)->where(function ($q) {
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

            $connectivity = Connectivity::find($id);

            if (!$connectivity || $connectivity->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Connectivity not found.'
                ], 404);
            }

            $connectivity->update([
                'connectivity_name' => $request->connectivity_name,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Connectivity updated successfully.',
                'data'    => $connectivity
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to update Connectivity.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete Connectivity (Soft Delete)
     */
    public function destroyConnectivity($id)
    {
        try {
            $connectivity = Connectivity::find($id);

            if (!$connectivity || $connectivity->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Connectivity not found.'
                ], 404);
            }

            // Check if any product is using this connectivity
            $isUsedInProducts = Product::where('connectivity_id', $id)->where('isDeleted', 0)->exists();

            if ($isUsedInProducts) {
                return response()->json([
                    'status' => false,
                    'message' => 'This connectivity is associated with products and cannot be deleted.'
                ], 409); // 409 Conflict
            }

            $connectivity->update(['isDeleted' => 1]);

            return response()->json([
                'status'  => true,
                'message' => 'Connectivity deleted successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete Connectivity.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}

