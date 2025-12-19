<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Amp;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AmpController extends Controller
{
    /**
     * Store Amp
     */
    public function storeAmp(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $validator = Validator::make($request->all(), [
            'amp_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('amps', 'amp_name')->where(function ($q) {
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

        $amp = Amp::create([
            'amp_name' => $request->amp_name,
            'created_by' => $createdBy ?? $userId,
            'isDeleted'  => 0,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Amp added successfully.',
            'data'    => $amp,
        ], 200);
    }

    /**
     * Get All Amps
     */
    public function getAllAmp(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $selectedSubAdminId = $request->query('selectedSubAdminId') ?? $userId;

        $query = Amp::where('isDeleted', 0);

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

        $amps = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'data'   => $amps
        ], 200);
    }

    /**
     * Update Amp
     */
    public function updateAmp(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'amp_name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('amps', 'amp_name')->ignore($id)->where(function ($q) {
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

            $amp = Amp::find($id);

            if (!$amp || $amp->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Amp not found.'
                ], 404);
            }

            $amp->update([
                'amp_name' => $request->amp_name,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Amp updated successfully.',
                'data'    => $amp
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to update Amp.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete Amp (Soft Delete)
     */
    public function destroyAmp($id)
    {
        try {
            $amp = Amp::find($id);

            if (!$amp || $amp->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Amp not found.'
                ], 404);
            }

            // Check if any product is using this amp
            $isUsedInProducts = Product::where('amp_id', $id)->where('isDeleted', 0)->exists();

            if ($isUsedInProducts) {
                return response()->json([
                    'status' => false,
                    'message' => 'This amp is associated with products and cannot be deleted.'
                ], 409); // 409 Conflict
            }

            $amp->update(['isDeleted' => 1]);

            return response()->json([
                'status'  => true,
                'message' => 'Amp deleted successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete Amp.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}

