<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Surge;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SurgeController extends Controller
{
    public function storeSurge(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $validator = Validator::make($request->all(), [
            'surge_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('surges', 'surge_name')
                    ->where(fn($q) => $q->where('isDeleted', 0))
            ],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        if (!empty($request->sub_admin_id)) {
            $userId = $request->sub_admin_id;
        }

        $surge = Surge::create([
            'surge_name' => $request->surge_name,
            'created_by' => $createdBy ?? $userId,
            'isDeleted'  => 0,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Surge added successfully.',
            'data' => $surge
        ]);
    }

    public function getAllSurge(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $selectedSubAdminId = $request->query('selectedSubAdminId') ?? $userId;

        $query = Surge::where('isDeleted', 0);

        if ($role === 'sub-admin') {
            $query->where('created_by', $userId);
        } elseif ($role === 'admin' && !empty($selectedSubAdminId)) {
            $query->where('created_by', $selectedSubAdminId);
        } elseif ($role === 'staff') {
            $query->where('created_by', $createdBy);
        }

        return response()->json([
            'status' => true,
            'data' => $query->orderBy('id', 'desc')->get()
        ]);
    }

    public function updateSurge(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'surge_name' => 'required|string|max:255|unique:surges,surge_name,' . $id,
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $surge = Surge::find($id);

        if (!$surge || $surge->isDeleted) {
            return response()->json(['status' => false, 'message' => 'Surge not found'], 404);
        }

        $surge->update([
            'surge_name' => $request->surge_name
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Surge updated successfully.',
            'data' => $surge
        ]);
    }

    public function destroySurge($id)
    {
        $surge = Surge::find($id);

        if (!$surge || $surge->isDeleted) {
            return response()->json(['status' => false, 'message' => 'Surge not found'], 404);
        }

        // Check if any product is using this surge
        $isUsedInProducts = Product::where('surge_id', $id)->where('isDeleted', 0)->exists();

        if ($isUsedInProducts) {
            return response()->json([
                'status' => false,
                'message' => 'This surge is associated with products and cannot be deleted.'
            ], 409); // 409 Conflict
        }

        $surge->update(['isDeleted' => 1]);

        return response()->json([
            'status' => true,
            'message' => 'Surge deleted successfully.'
        ]);
    }
}
