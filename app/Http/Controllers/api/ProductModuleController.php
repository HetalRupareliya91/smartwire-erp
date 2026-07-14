<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\ProductModule;
use App\Models\ProductMaterial;
use Illuminate\Http\Request;

class ProductModuleController extends Controller
{
    // Get all product modules
    public function getAllProductModule(Request $request)
    {
        try {
            $query = ProductModule::where('isDeleted', false);

            $productModules = $query->with('material')->get();

            // Add material name to response
            $productModules = $productModules->map(function ($module) {
                $module->material_name = $module->material ? $module->material->name : 'N/A';
                return $module;
            });

            return response()->json([
                'status' => true,
                'data' => $productModules,
                'message' => 'Product modules fetched successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error fetching product modules: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check if module names already exist for a given material
     */
    private function validateModuleNamesForMaterial($names, $materialId, $excludeModuleId = null)
    {
        $errors = [];
        
        // Get all existing product modules for this material (excluding current one if updating)
        $query = ProductModule::where('material_id', $materialId)
            ->where('isDeleted', false);
        
        if ($excludeModuleId) {
            $query->where('id', '!=', $excludeModuleId);
        }
        
        $existingModules = $query->get();
        
        // Flatten all existing module names from all records
        $existingNames = [];
        foreach ($existingModules as $module) {
            if (is_array($module->name)) {
                $existingNames = array_merge($existingNames, $module->name);
            } else {
                $existingNames[] = $module->name;
            }
        }
        
        // Convert to lowercase for case-insensitive comparison
        $existingNamesLower = array_map('strtolower', $existingNames);
        
        // Check each submitted name
        foreach ($names as $name) {
            if (in_array(strtolower($name), $existingNamesLower)) {
                $errors[] = "Module name '{$name}' already exists for this material.";
            }
        }
        
        return $errors;
    }

    // Add product module
    public function addProductModule(Request $request)
    {
        try {
            $request->validate([
                'material_id' => 'required|exists:product_materials,id',
                'name' => 'required|json',
                'type' => 'nullable|string|max:255'
            ]);

            $names = json_decode($request->name, true);
            
            // Validate that name array is not empty
            if (!is_array($names) || count($names) === 0) {
                return response()->json([
                    'status' => false,
                    'errors' => ['name' => ['Module name is necessary']],
                    'message' => 'Validation failed'
                ], 422);
            }

            // Validate that module names don't already exist for this material
            $duplicateErrors = $this->validateModuleNamesForMaterial($names, $request->material_id);
            if (!empty($duplicateErrors)) {
                return response()->json([
                    'status' => false,
                    'errors' => ['name' => $duplicateErrors],
                    'message' => 'Validation failed'
                ], 422);
            }

            // Remove duplicates from the submitted names (case-insensitive)
            $uniqueNames = [];
            $seenNames = [];
            foreach ($names as $name) {
                $nameLower = strtolower(trim($name));
                if (!in_array($nameLower, $seenNames)) {
                    $uniqueNames[] = trim($name);
                    $seenNames[] = $nameLower;
                }
            }

            $productModule = ProductModule::create([
                'material_id' => $request->material_id,
                'branch_id' => $request->selectedSubAdminId,
                'name' => $uniqueNames,
                'type' => $request->type,
                'isDeleted' => false
            ]);

            return response()->json([
                'status' => true,
                'data' => $productModule,
                'message' => 'Product module added successfully'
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
                'message' => 'Error adding product module: ' . $e->getMessage()
            ], 500);
        }
    }

    // Update product module
    public function updateProductModule(Request $request, $id)
    {
        try {
            $request->validate([
                'material_id' => 'required|exists:product_materials,id',
                'name' => 'required|json',
                'type' => 'nullable|string|max:255'
            ]);

            $names = json_decode($request->name, true);
            
            // Validate that name array is not empty
            if (!is_array($names) || count($names) === 0) {
                return response()->json([
                    'status' => false,
                    'errors' => ['name' => ['Module name is necessary']],
                    'message' => 'Validation failed'
                ], 422);
            }

            $productModule = ProductModule::findOrFail($id);

            // Validate that module names don't already exist for this material (excluding current record)
            $duplicateErrors = $this->validateModuleNamesForMaterial($names, $request->material_id, $id);
            if (!empty($duplicateErrors)) {
                return response()->json([
                    'status' => false,
                    'errors' => ['name' => $duplicateErrors],
                    'message' => 'Validation failed'
                ], 422);
            }

            // Remove duplicates from the submitted names (case-insensitive)
            $uniqueNames = [];
            $seenNames = [];
            foreach ($names as $name) {
                $nameLower = strtolower(trim($name));
                if (!in_array($nameLower, $seenNames)) {
                    $uniqueNames[] = trim($name);
                    $seenNames[] = $nameLower;
                }
            }

            $productModule->update([
                'material_id' => $request->material_id,
                'name' => $uniqueNames,
                'type' => $request->type
            ]);

            return response()->json([
                'status' => true,
                'data' => $productModule,
                'message' => 'Product module updated successfully'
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
                'message' => 'Product module not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error updating product module: ' . $e->getMessage()
            ], 500);
        }
    }

    // Delete product module
    public function deleteProductModule(Request $request, $id)
    {
        try {
            $productModule = ProductModule::findOrFail($id);
            $productModule->update(['isDeleted' => true]);

            return response()->json([
                'status' => true,
                'message' => 'Product module deleted successfully'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Product module not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error deleting product module: ' . $e->getMessage()
            ], 500);
        }
    }
}

