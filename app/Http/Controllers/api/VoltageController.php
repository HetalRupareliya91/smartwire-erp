<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Voltage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class VoltageController extends Controller
{
    /**
     * Store Voltage
     */
    public function storeVoltage(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $validator = Validator::make($request->all(), [
            'voltage_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('voltages', 'voltage_name')->where(function ($q) {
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

        $voltage = Voltage::create([
            'voltage_name' => $request->voltage_name,
            'created_by' => $createdBy ?? $userId,
            'isDeleted'  => 0,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Voltage added successfully.',
            'data'    => $voltage,
        ], 200);
    }

    /**
     * Get All Voltages
     */
    public function getAllVoltage(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $selectedSubAdminId = $request->query('selectedSubAdminId') ?? $userId;

        $query = Voltage::where('isDeleted', 0);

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

        $voltages = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'data'   => $voltages
        ], 200);
    }

    /**
     * Update Voltage
     */
    public function updateVoltage(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'voltage_name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('voltages', 'voltage_name')->ignore($id)->where(function ($q) {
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

            $voltage = Voltage::find($id);

            if (!$voltage || $voltage->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Voltage not found.'
                ], 404);
            }

            $voltage->update([
                'voltage_name' => $request->voltage_name,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Voltage updated successfully.',
                'data'    => $voltage
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to update Voltage.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete Voltage (Soft Delete)
     */
    public function destroyVoltage($id)
    {
        try {
            $voltage = Voltage::find($id);

            if (!$voltage || $voltage->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Voltage not found.'
                ], 404);
            }

            // Check if any product is using this voltage
            $isUsedInProducts = Product::where('voltage_id', $id)->where('isDeleted', 0)->exists();

            if ($isUsedInProducts) {
                return response()->json([
                    'status' => false,
                    'message' => 'This voltage is associated with products and cannot be deleted.'
                ], 409); // 409 Conflict
            }

            $voltage->update(['isDeleted' => 1]);

            return response()->json([
                'status'  => true,
                'message' => 'Voltage deleted successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete Voltage.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}

