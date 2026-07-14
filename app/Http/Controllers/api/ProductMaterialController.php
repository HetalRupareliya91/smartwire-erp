<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\ProductMaterial;
use Illuminate\Http\Request;

class ProductMaterialController extends Controller
{
    // Get all product materials
    public function getAllProductMaterial(Request $request)
    {
        try {
            $query = ProductMaterial::where('isDeleted', false);

            $productMaterials = $query->get();

            return response()->json([
                'status' => true,
                'data' => $productMaterials,
                'message' => 'Product materials fetched successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error fetching product materials: ' . $e->getMessage()
            ], 500);
        }
    }

    // Add product material
    public function addProductMaterial(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255'
            ]);

            $productMaterial = ProductMaterial::create([
                'name' => $request->name,
                'branch_id' => $request->selectedSubAdminId,
                'isDeleted' => false
            ]);

            return response()->json([
                'status' => true,
                'data' => $productMaterial,
                'message' => 'Product material added successfully'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->errors(),
                'message' => 'Validation failed'
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error adding product material: ' . $e->getMessage()
            ], 500);
        }
    }

    // Update product material
    public function updateProductMaterial(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255'
            ]);

            $productMaterial = ProductMaterial::findOrFail($id);
            $productMaterial->update([
                'name' => $request->name
            ]);

            return response()->json([
                'status' => true,
                'data' => $productMaterial,
                'message' => 'Product material updated successfully'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->errors(),
                'message' => 'Validation failed'
            ], 422);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Product material not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error updating product material: ' . $e->getMessage()
            ], 500);
        }
    }

    // Delete product material
    public function deleteProductMaterial(Request $request, $id)
    {
        try {
            $productMaterial = ProductMaterial::findOrFail($id);
            $productMaterial->update(['isDeleted' => true]);

            return response()->json([
                'status' => true,
                'message' => 'Product material deleted successfully'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Product material not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error deleting product material: ' . $e->getMessage()
            ], 500);
        }
    }
}

