<?php

namespace App\Http\Controllers\api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Purchases;
use App\Models\Brand;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Milon\Barcode\DNS1D;

class ProductController extends Controller
{
    public function getAllProduct(Request $request)
    {
        // Retrieve filters from query parameters
        $categoryId = $request->query('category_id');
        $brandId = $request->query('brand_id');

        $query = Product::with(['category', 'brand'])
            ->where('isDeleted', 0) // 👈 Show only products that are NOT deleted
            ->orderBy('id', 'desc');

        // Apply category filter if provided
        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        // Apply brand filter if provided
        if (!empty($brandId)) {
            $query->where('brand_id', $brandId);
        }

        // Get filtered products
        $products = $query->get();

        // Fetch currency settings from your settings table or config
        $settings = DB::table('settings')->first();
        $currencySymbol = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        return response()->json([
            'status' => true,
            'data' => $products,
            'currencySymbol' => $currencySymbol,
            'currencyPosition' => $currencyPosition,
        ], 200);
    }


    public function getProductById($id)
    {
        $product = Product::with(['category', 'brand'])->find($id);
        if ($product) {
            return response()->json(['status' => true, 'product' => $product], 200);
        } else {
            return response()->json(['status' => false, 'error' => 'Product not found'], 404);
        }
    }

    public function createProduct(Request $request)
    {
        // $validator = Validator::make($request->all(), [
        //     'vendor_id' => 'nullable|numeric',
        //     'category_id' => 'required|numeric',
        //     'brand_id' => 'required|numeric',
        //     'name' => 'required|string|max:255',
        //     'description' => 'nullable|string',
        //     'price' => 'required|numeric',
        //     'SKU' => 'required|numeric|unique:products,SKU',
        //     'barcode' => 'nullable|string|max:255|unique:products,barcode', // <-- Add this line
        //     'quantity' => 'required|integer',
        //     'status' => 'required|in:active,inactive',
        //     'availablility' => 'required|in:in_stock,out_stock',
        //     'images' => 'nullable|array', // Must be an array
        //     'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp', // Validate each image
        // ]);
        $validator = Validator::make($request->all(), [
            // 'product_id' => 'required|numeric|exists:products,id',
            'vendor_id' => 'nullable|numeric',
            'category_id' => 'required|numeric',
            'brand_id' => 'nullable|numeric',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'SKU' => 'required|numeric|unique:products,SKU,' . $request->product_id,
            'barcode' => 'nullable|string|max:255|unique:products,barcode', // <-- Add this line
            'quantity' => 'required|integer',
            'status' => 'nullable|in:active,inactive',
            'availablility' => 'nullable|in:in_stock,out_stock',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp',
        ], [], [
            // ATTRIBUTE CUSTOMIZATION HERE
            'category_id' => 'category',
            'brand_id' => 'brand',
            'SKU' => 'SKU',
            // 'product_id' => 'product',
            'availablility' => 'availability',
        ]);

        // dd($request->all());
        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        // Handle image uploads
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('img/product', 'public'); // Save in storage/app/public/img/product
                $imagePaths[] = $path;
            }
        }
        // dd($request->quantity);
        // Create product
        $product = Product::create([
            'vendor_id' => $request->vendor_id ?? 1,
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'SKU' => $request->SKU,
            'barcode' => $request->barcode, // <-- Add this line
            'quantity' => $request->quantity,
            'status' => $request->status,
            // 'availablility' => $request->availablility,
            'availablility' => $request->quantity == 0 ? 'out_stock' : ($request->availablility ?? 'in_stock'),
            'images' => json_encode($imagePaths), // Store as JSON
        ]);

        return response()->json(['status' => true, 'product' => $product], 200);
    }

    public function updateProduct(Request $request)
    {
        // $validator = Validator::make($request->all(), [
        //     'product_id' => 'required|numeric|exists:products,id',
        //     'vendor_id' => 'nullable|numeric',
        //     'category_id' => 'required|numeric',
        //     'brand_id' => 'nullable|numeric',
        //     'name' => 'required|string|max:255',
        //     'description' => 'nullable|string',
        //     'price' => 'required|numeric',
        //     'SKU' => 'nullable|numeric|unique:products,SKU,' . $request->product_id, // Allow same SKU for this product
        //     'quantity' => 'required|integer',
        //     'status' => 'required|in:active,inactive',
        //     'availablility' => 'required|in:in_stock,out_stock',
        //     'images' => 'nullable|array',
        //     'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp',
        // ]);
        $validator = Validator::make($request->all(), [
            // 'product_id' => 'required|numeric|exists:products,id',
            'vendor_id' => 'nullable|numeric',
            'category_id' => 'required|numeric',
            'brand_id' => 'nullable|numeric',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'SKU' => 'required|numeric|unique:products,SKU,' . $request->product_id,
            // 'barcode' => 'nullable|string|max:255|unique:products,barcode', // <-- Add this line
            'barcode' => 'nullable|string|max:255|unique:products,barcode,' . $request->product_id,
            'quantity' => 'required|integer',
            'status' => 'nullable|in:active,inactive',
            'availablility' => 'nullable|in:in_stock,out_stock',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp',
        ], [], [
            // ATTRIBUTE CUSTOMIZATION HERE
            'category_id' => 'category',
            'brand_id' => 'brand',
            'SKU' => 'SKU',
            // 'product_id' => 'product',
            'availablility' => 'availability',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        // Find the product
        $product = Product::find($request->product_id);
        if (!$product) {
            return response()->json(['status' => false, 'message' => 'Product not found'], 404);
        }
        $product = Product::find($request->product_id);
        if (!$product) {
            return response()->json(['status' => false, 'message' => 'Product not found'], 404);
        }

        // Get existing images
        $existingImages = json_decode($product->images, true) ?? [];

        // Handle new image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('img/product', 'public'); // Save image
                $existingImages[] = $path; // Append new image
            }
        }

        // Update product details
        $product->update([
            'vendor_id' => $request->vendor_id ?? 1,
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'SKU' => $request->SKU,
            'barcode' => $request->barcode,
            'quantity' => $request->quantity,
            'status' => $request->status,
            // 'availablility' => $request->availablility,
            'availablility' => $request->quantity == 0 ? 'out_stock' : ($request->availablility ?? 'in_stock'),
            'images' => json_encode($existingImages), // Store updated image list
        ]);

        return response()->json(['status' => true, 'message' => 'Product updated successfully', 'product' => $product], 200);
    }


    public function deleteProduct($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['status' => false, 'error' => 'Product not found'], 404);
        }

        $orderItemExists = OrderItem::where('product_id', $id)->exists();
        $purchaseExists = Purchases::where('item', $id)->exists();

        if ($orderItemExists) {
            return response()->json([
                'status' => false,
                'error' => 'Product is associated with existing orders and cannot be deleted.'
            ], 409);
        }

        if ($purchaseExists) {
            return response()->json([
                'status' => false,
                'error' => 'Product is associated with existing purchases and cannot be deleted.'
            ], 409);
        }

        // Soft delete: mark isDeleted as 1
        $product->isDeleted = 1;
        $product->save();

        return response()->json(['status' => true, 'message' => 'Product deleted successfully'], 200);
    }

    public function removeProductImage(Request $request)
    {
        $product = Product::find($request->product_id);

        if (!$product) {
            return response()->json(["success" => false, "message" => "Product not found"]);
        }

        $images = json_decode($product->images, true);

        // Check if image exists
        if (($key = array_search($request->image, $images)) !== false) {
            // Remove image from storage
            Storage::delete("storage/img/product" . $request->image);

            // Remove image from array and update database
            unset($images[$key]);
            $product->images = json_encode(array_values($images)); // Re-index array
            $product->save();

            return response()->json(["success" => true, "message" => "Image deleted"]);
        }

        return response()->json(["success" => false, "message" => "Image not found"]);
    }

    // public function importProducts(Request $request)
    // {
    //     $request->validate([
    //         'csv_file' => 'required|mimes:csv,txt|max:2048'
    //     ]);

    //     $file = $request->file('csv_file');
    //     $path = $file->getRealPath();
    //     $data = array_map('str_getcsv', file($path));

    //     if (count($data) > 0) {
    //         $header = array_shift($data);

    //         $insertedCount = 0;
    //         $duplicateSKUs = [];

    //         foreach ($data as $row) {
    //             $sku = $row[3];

    //             // Check for existing SKU
    //             if (Product::where('SKU', $sku)->exists()) {
    //                 $duplicateSKUs[] = $sku;
    //                 continue;
    //             }

    //             $category = Category::firstOrCreate(['name' => $row[1]]);
    //             $brand = !empty($row[2]) ? Brand::firstOrCreate(['name' => $row[2]]) : null;

    //             Product::create([
    //                 'name'         => $row[0],
    //                 'category_id'  => $category->id,
    //                 'brand_id'     => $brand?->id,
    //                 'SKU'          => $sku,
    //                 'quantity'     => $row[4],
    //                 'price'        => $row[5],
    //                 'status'       => $row[6],
    //                 'availability' => $row[7],
    //                 'description'  => $row[8] ?? null
    //             ]);

    //             $insertedCount++;
    //         }

    //         if ($insertedCount > 0) {
    //             return response()->json([
    //                 "status" => true,
    //                 "message" => "$insertedCount product(s) imported successfully.",
    //                 "duplicates" => $duplicateSKUs
    //             ]);
    //         } elseif (!empty($duplicateSKUs)) {
    //             return response()->json([
    //                 "status" => false,
    //                 "message" => "All products already exist.",
    //                 "duplicates" => $duplicateSKUs
    //             ]);
    //         } else {
    //             return response()->json([
    //                 "status" => false,
    //                 "message" => "CSV file is empty or invalid."
    //             ]);
    //         }
    //     }

    //     return response()->json([
    //         "status" => false,
    //         "message" => "CSV file is empty!"
    //     ]);
    // }
    public function importProducts(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('csv_file');
        $path = $file->getRealPath();
        $data = array_map('str_getcsv', file($path));

        if (count($data) > 0) {
            $header = array_shift($data);

            $insertedCount = 0;
            $updatedSKUs = [];
            $invalidSKUs = [];

            foreach ($data as $row) {
                $name         = strtolower(trim($row[0] ?? ''));
                $categoryName = strtolower(trim($row[1] ?? ''));
                $brandName    = isset($row[2]) ? strtolower(trim($row[2])) : null;
                $sku          = trim($row[3] ?? '');
                $quantity     = (int) ($row[4] ?? 0);
                $price        = $row[5] ?? 0;
                $status       = strtolower(trim($row[6] ?? 'inactive'));
                $availability = strtolower(trim($row[7] ?? 'out of stock'));
                $description  = isset($row[8]) ? strtolower(trim($row[8])) : null;

                // ❌ Invalid SKU format (must be numeric)
                if (!preg_match('/^\d+$/', $sku)) {
                    $invalidSKUs[] = $sku;
                    continue;
                }

                // ✅ Category and Brand creation
                $category = Category::firstOrCreate(['name' => $categoryName]);
                $brand = $brandName ? Brand::firstOrCreate(['name' => $brandName]) : null;

                // ✅ Check if SKU already exists
                $product = Product::where('SKU', $sku)->first();

                if ($product) {
                    // ✅ Update quantity if exists
                    $product->quantity += $quantity;
                    $product->save();
                    $updatedSKUs[] = $sku;
                } else {
                    // ✅ Insert new product
                    Product::create([
                        'name'         => $name,
                        'category_id'  => $category->id,
                        'brand_id'     => $brand?->id,
                        'SKU'          => $sku,
                        'quantity'     => $quantity,
                        'price'        => $price,
                        'status'       => $status,
                        'availability' => $availability,
                        'description'  => $description
                    ]);
                    $insertedCount++;
                }
            }

            // ✅ Return combined success message
            if ($insertedCount > 0 || count($updatedSKUs) > 0) {
                return response()->json([
                    "status" => true,
                    "message" => $insertedCount > 0
                        ? "$insertedCount product imported successfully."
                        : "Existing product updated with additional quantity.",
                    "updated_skus" => $updatedSKUs,
                    "invalid_skus" => $invalidSKUs
                ]);
            } elseif (!empty($invalidSKUs)) {
                return response()->json([
                    "status" => false,
                    "message" => "No new products imported.",
                    "invalid_skus" => $invalidSKUs
                ]);
            } else {
                return response()->json([
                    "status" => false,
                    "message" => "CSV file is empty or contains invalid data."
                ]);
            }
        }

        return response()->json([
            "status" => false,
            "message" => "CSV file is empty!"
        ]);
    }




    public function getProductDetails($id)
    {
        $product = Product::with(['category', 'brand'])->findOrFail($id);

        // Fetch currency settings
        $settings = DB::table('settings')->first();
        $currencySymbol = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';
        $barcodeGenerator = new DNS1D();
        $barcodeHtml = $barcodeGenerator->getBarcodeHTML($product->barcode, 'C128');

        return response()->json([
            'product' => $product,
            'currencySymbol' => $currencySymbol,
            'currencyPosition' => $currencyPosition,
            'barcode_html' => $barcodeHtml,
        ]);
    }
    public function getQuantityHistory($productId)
    {
        $product = Product::find($productId);
        if (!$product) {
            return response()->json(['status' => false, 'message' => 'Product not found.']);
        }

        $history = [];

        // Initial stock (e.g., when product added)
        $history[] = [
            'type' => 'Added',
            'quantity' => $product->quantity,
            'note' => 'Initial stock on product creation',
            'date' => $product->created_at->format('d-M-Y h:i A')
        ];

        // Sales data (reduce quantity)
        $orderItems = OrderItem::with('order')->where('product_id', $productId)->get();
        foreach ($orderItems as $item) {
            $orderNumber = $item->order ? $item->order->order_number : 'N/A';

            $history[] = [
                'type' => 'Sold',
                'quantity' => $item->quantity,
                'note' => 'Sold in order #' . $orderNumber,
                'date' => $item->created_at->format('d-M-Y h:i A')
            ];
        }


        return response()->json([
            'status' => true,
            'product' => $product->name,
            'history' => $history
        ]);
    }
}
