<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\QuantityType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;


class QuantityTypeController extends Controller
{
    // public  function getAllQuantityTypes(Request $request)
    // {
    //     $quantityTypes = QuantityType::where('isDeleted', 0)
    //         ->orderBy('id', 'DESC')
    //         ->get();

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Quantity Type List',
    //         'data' => $quantityTypes
    //     ]);
    // }
    public function getAllQuantityTypes(Request $request)
    {
        $user = Auth::guard('api')->user();
        $role = $user->role;
        $userId = $user->id;
        $createdBy = $user->created_by;

        // Get selected SubAdmin ID (from query string)
        $selectedSubAdminId = $request->query('selectedSubAdminId') ?? $userId;

        // Base Query
        $query = QuantityType::where('isDeleted', 0);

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

        // Fetch Quantity Types
        $quantityTypes = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status'  => true,
            'message' => 'Quantity Type List',
            'data'    => $quantityTypes
        ], 200);
    }

    // public function addQuantityType(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'quantity_type' => [
    //             'required',
    //             'string',
    //             'max:255',
    //             function ($attribute, $value, $fail) {
    //                 if (QuantityType::where('quantity_type', $value)->where('isDeleted', 0)->exists()) {
    //                     $fail('This quantity type already exists.');
    //                 }
    //             }
    //         ]

    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status' => false,
    //             'errors' => $validator->errors()
    //         ], 422);
    //     }

    //     QuantityType::create([
    //         'quantity_type' => $request->quantity_type,
    //         'created_by' => Auth::id() ?? 0
    //     ]);

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Quantity Type added successfully.'
    //     ]);
    // }
    public function addQuantityType(Request $request)
    {
        // dd($request->all());
        $user = Auth::guard('api')->user();
        $role = $user->role;
        $userId = $user->id;
        $createdBy = $user->created_by;

        // Validate input
        $validator = Validator::make($request->all(), [
            'quantity_type' => [
                'required',
                'string',
                'max:255',
                Rule::unique('quantity_types', 'quantity_type')->where(function ($q) {
                    return $q->where('isDeleted', 0);
                }),
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // If admin selects sub-admin
        if (!empty($request->sub_admin_id)) {
            $userId = $request->sub_admin_id;
        }

        // dd($userId);
        // Create Quantity Type
        $quantityType = QuantityType::create([
            'quantity_type' => $request->quantity_type,
            'created_by'    => $createdBy ?? $userId,
            'isDeleted'     => 0,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Quantity Type added successfully.',
            'quantityType' => $quantityType,
        ], 200);
    }

    public function updateQuantityType(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'quantity_type' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('quantity_types', 'quantity_type')
                        ->ignore($id)
                        ->where(function ($q) {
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

            $quantityType = QuantityType::find($id);

            if (!$quantityType || $quantityType->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Quantity Type not found.'
                ], 404);
            }

            $quantityType->update([
                'quantity_type' => $request->quantity_type,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Quantity Type updated successfully.',
                'data'    => $quantityType
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to update Quantity Type.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }


    // Soft Delete
    public function deleteQuantityType($id)
    {
        try {
            $quantityType = QuantityType::find($id);

            if (!$quantityType || $quantityType->isDeleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Quantity Type not found.'
                ], 404);
            }

            // Check if any product is using this quantity type
            $isUsedInProducts = Product::where('quantity_type_id', $id)->where('isDeleted', 0)->exists();

            if ($isUsedInProducts) {
                return response()->json([
                    'status' => false,
                    'message' => 'This quantity type is associated with products and cannot be deleted.'
                ], 409); // 409 Conflict
            }

            $quantityType->update(['isDeleted' => 1]);

            return response()->json([
                'status'  => true,
                'message' => 'Quantity Type deleted successfully.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete Quantity Type.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
