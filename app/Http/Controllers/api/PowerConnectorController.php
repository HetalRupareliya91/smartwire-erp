<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\PowerConnector;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PowerConnectorController extends Controller
{
    public function storePowerConnector(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $validator = Validator::make($request->all(), [
            'power_connector_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('power_connectors', 'power_connector_name')
                    ->where(fn($q) => $q->where('isDeleted', 0))
            ],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        if (!empty($request->sub_admin_id)) {
            $userId = $request->sub_admin_id;
        }

        $connector = PowerConnector::create([
            'power_connector_name' => $request->power_connector_name,
            'created_by' => $createdBy ?? $userId,
            'isDeleted'  => 0,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Power Connector added successfully.',
            'data' => $connector
        ], 200);
    }

    public function getAllPowerConnector(Request $request)
    {
        $user      = Auth::guard('api')->user();
        $role      = $user->role;
        $userId    = $user->id;
        $createdBy = $user->created_by;

        $selectedSubAdminId = $request->query('selectedSubAdminId') ?? $userId;

        $query = PowerConnector::where('isDeleted', 0);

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

    public function updatePowerConnector(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'power_connector_name' =>
                'required|string|max:255|unique:power_connectors,power_connector_name,' . $id,
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $connector = PowerConnector::find($id);

        if (!$connector || $connector->isDeleted) {
            return response()->json(['status' => false, 'message' => 'Power Connector not found'], 404);
        }

        $connector->update([
            'power_connector_name' => $request->power_connector_name
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Power Connector updated successfully.',
            'data' => $connector
        ]);
    }

    public function destroyPowerConnector($id)
    {
        $connector = PowerConnector::find($id);

        if (!$connector || $connector->isDeleted) {
            return response()->json(['status' => false, 'message' => 'Power Connector not found'], 404);
        }

        // Check if any product is using this power connector
        $isUsedInProducts = Product::where('power_id', $id)->where('isDeleted', 0)->exists();

        if ($isUsedInProducts) {
            return response()->json([
                'status' => false,
                'message' => 'This power connector is associated with products and cannot be deleted.'
            ], 409); // 409 Conflict
        }

        $connector->update(['isDeleted' => 1]);

        return response()->json([
            'status' => true,
            'message' => 'Power Connector deleted successfully.'
        ]);
    }
}
