<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Temparature;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class TemperatureController extends Controller
{
    public function storeTemperature(Request $request)
    {
        $user = Auth::guard('api')->user();
        $userId = $user->id;
        $createdBy = $user->created_by;

        $validator = Validator::make($request->all(), [
            'temparature_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('temparatures', 'temparature_name')
                    ->where(fn($q) => $q->where('isDeleted', 0))
            ],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        if ($request->sub_admin_id) {
            $userId = $request->sub_admin_id;
        }

        $temp = Temparature::create([
            'temparature_name' => $request->temparature_name,
            'created_by' => $createdBy ?? $userId,
            'isDeleted' => 0,
        ]);

        return response()->json(['status' => true, 'message' => 'CCT added successfully.', 'data' => $temp]);
    }

    public function getAllTemperature(Request $request)
    {
        $user = Auth::guard('api')->user();
        $role = $user->role;
        $userId = $user->id;
        $createdBy = $user->created_by;

        $selectedSubAdminId = $request->query('selectedSubAdminId') ?? $userId;

        $query = Temparature::where('isDeleted', 0);

        if ($role === 'sub-admin') {
            $query->where('created_by', $userId);
        } elseif ($role === 'admin') {
            $query->where('created_by', $selectedSubAdminId);
        } elseif ($role === 'staff') {
            $query->where('created_by', $createdBy);
        }

        return response()->json(['status' => true, 'data' => $query->latest()->get()]);
    }

    public function updateTemperature(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'temparature_name' => 'required|string|max:255|unique:temparatures,temparature_name,' . $id,
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $temp = Temparature::find($id);

        if (!$temp || $temp->isDeleted) {
            return response()->json(['status' => false, 'message' => 'CCT not found'], 404);
        }

        $temp->update(['temparature_name' => $request->temparature_name]);

        return response()->json(['status' => true, 'message' => 'CCT updated successfully.']);
    }

    public function destroyTemperature($id)
    {
        $temp = Temparature::find($id);

        if (!$temp || $temp->isDeleted) {
            return response()->json(['status' => false, 'message' => 'Temperature not found'], 404);
        }

        // Check if any product is using this temperature
        $isUsedInProducts = Product::where('temparature_id', $id)->where('isDeleted', 0)->exists();

        if ($isUsedInProducts) {
            return response()->json([
                'status' => false,
                'message' => 'This CCT is associated with products and cannot be deleted.'
            ], 409); // 409 Conflict
        }

        $temp->update(['isDeleted' => 1]);

        return response()->json(['status' => true, 'message' => 'CCT deleted successfully.']);
    }
}
