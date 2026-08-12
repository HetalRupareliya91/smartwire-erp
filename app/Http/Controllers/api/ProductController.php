<?php
namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductInventory;
use App\Models\Purchases;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Milon\Barcode\DNS1D;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ProductController extends Controller
{
    public function getAllProduct(Request $request)
    {
        $user              = Auth::guard('api')->user();
        $userId            = $user->id;
        $userRole     = $user->role;
        $userBranchId = $user->branch_id;

        $categoryId   = $request->query('category_id');
        $productCode  = $request->query('product_code');
        $subBranchId  = $request->sub_branch_id ?? $userId;

        // Determine branch_id for query
        $branchId = null;
        if ($userRole === 'admin') {
            $branchId = !empty($subBranchId) ? $subBranchId : $userId;
        } elseif ($userRole === 'sub-admin') {
            $branchId = $userId;
        } elseif ($userRole === 'staff') {
            $branchId = $userBranchId ?: $userId;
        } else {
            $branchId = $userId;
        }

        // Ultra-fast mode for Select2 product-code dropdown (avoid loading full products)
        if ($request->query('mode') === 'product_code_options') {
            $term = trim((string) $request->query('term', ''));

            $codes = Product::query()
                ->where('isDeleted', 0)
                ->where('branch_id', $branchId)
                ->whereNotNull('product_code')
                ->where('product_code', '!=', '')
                ->when($term !== '', function ($q) use ($term) {
                    $q->where('product_code', 'LIKE', "%{$term}%");
                })
                ->select('product_code')
                ->distinct()
                ->orderBy('product_code')
                ->limit(50)
                ->pluck('product_code');

            return response()->json([
                'status' => true,
                'data'   => $codes,
            ], 200);
        }

        // Branch-aware settings (small, but avoids wrong currency + keeps logic consistent)
        $settings = DB::table('settings')->where('branch_id', $branchId)->first();
        if (!$settings) {
            $settings = DB::table('settings')->first();
        }
        $lowStockThreshold = $settings->low_stock ?? 0;

        $query = Product::with([
                'category:id,name',
                'brand:id,name',
                'quantityType:id,quantity_type',
                'shape:id,shape_name',
                'watt:id,wattname',
                'bodyColor:id,color_name',
                'powerConnector:id,power_connector_name',
                'surge:id,surge_name',
                'temparature:id,temparature_name',
                'size:id,size_name',
            ])
            ->select([
                'id',
                'branch_id',
                'product_code',
                'name',
                'frame_color',
                'frame_material',
                'SKU',
                'barcode',
                'price',
                'quantity',
                'images',
                'category_id',
                'brand_id',
                'quantity_type_id',
                'shape_id',
                'watt_id',
                'bodycolor_id',
                'power_id',
                'surge_id',
                'temparature_id',
                'size_id',
                'product_type_id',
                'isDeleted',
                'created_at',
            ])
            ->where('isDeleted', 0)
            ->orderBy('id', 'desc');


        // Apply branch filter
        if ($userRole === 'admin') {
            if (! empty($subBranchId)) {
                $query->where('branch_id', $subBranchId);
            }
        } elseif ($userRole === 'sub-admin') {
            $query->where('branch_id', $userId);
        } elseif ($userRole === 'staff') {
            $query->where('branch_id', $userBranchId);

        }
        // Apply category and product code filters
        if (! empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        if (! empty($productCode)) {
            $query->where('product_code', 'LIKE', "%{$productCode}%");
        }

        $products = $query->get();
        // Huge perf win: avoid computing Product::$appends (image_url, full_name) for every row
        $products->each(function ($product) {
            $product->setAppends([]);
            $product->makeHidden(['image_url', 'full_name']);
        });
        // dd($products);
        $currencySymbol   = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        return response()->json([
            'status'            => true,
            'data'              => $products,
            'currencySymbol'    => $currencySymbol,
            'currencyPosition'  => $currencyPosition,
            'lowStockThreshold' => $lowStockThreshold,
        ], 200);
    }

    public function export_product(Request $request)
    {
        $user         = Auth::guard('api')->user();
        $role         = $user->role;
        $userBranchId = $user->branch_id;
        $branch_id    = $user->id;

        if ($role === 'staff' && $userBranchId) {
            $branch_id = $userBranchId;
        } elseif ($role === 'admin' && ! empty($request->selectedSubAdminId)) {
            $branch_id = $request->selectedSubAdminId;
        } else {
            $branch_id = $user->id;
        }

        // ✅ Base query: products of the branch
        $query = DB::table('products')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->leftJoin('shapes', 'products.shape_id', '=', 'shapes.id')
            ->leftJoin('watts', 'products.watt_id', '=', 'watts.id')
            ->leftJoin('body_colors', 'products.bodycolor_id', '=', 'body_colors.id')
            ->leftJoin('power_connectors', 'products.power_id', '=', 'power_connectors.id')
            ->leftJoin('surges', 'products.surge_id', '=', 'surges.id')
            ->leftJoin('temparatures', 'products.temparature_id', '=', 'temparatures.id')
            ->leftJoin('sizes', 'products.size_id', '=', 'sizes.id')
            ->leftJoin('quantity_types', 'products.quantity_type_id', '=', 'quantity_types.id')
            ->select(
                'products.id',
                'products.name as base_name',
                'products.product_code',
                'products.frame_color',
                'products.frame_material',
                'products.SKU',
                'products.barcode',
                'products.price',
                'products.quantity',
                'products.description',
                'categories.name as category_name',
                'brands.name as brand_name',
                'products.created_at',

                // ✅ spec fields
                'shapes.shape_name',
                'watts.wattname',
                'body_colors.color_name',
                'power_connectors.power_connector_name',
                'surges.surge_name',
                'temparatures.temparature_name',
                'sizes.size_name',
                'quantity_types.quantity_type'
            )
            ->where('products.isDeleted', 0)
            ->where('products.branch_id', $branch_id);


        // ✅ Filters
        if ($request->has('category_id') && ! empty($request->category_id)) {
            $query->where('products.category_id', $request->category_id);
        }
        if ($request->has('product_code') && ! empty($request->product_code)) {
            $query->where('products.product_code', 'LIKE', "%{$request->product_code}%");
        }

        $products = $query->orderBy('products.id', 'desc')->get();

        // ✅ Currency settings
        $settings          = DB::table('settings')->where('branch_id', $branch_id)->first();
        $currencySymbolRaw = $settings->currency_symbol ?? '₹';
        $currencySymbol    = trim(html_entity_decode($currencySymbolRaw, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $currencyPosition  = $settings->currency_position ?? 'left';

        // ✅ Create Excel
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();

        // Headers
        $sheet->setCellValue('A1', 'Product Name');
        $sheet->setCellValue('B1', 'SKU');
        $sheet->setCellValue('C1', 'Barcode');
        $sheet->setCellValue('D1', 'Category');
        $sheet->setCellValue('E1', 'Brand');
        $sheet->setCellValue('F1', 'Quantity');
        $sheet->setCellValue('G1', 'Price');
        $sheet->setCellValue('H1', 'Description');
        $sheet->setCellValue('I1', 'Created At');
        $sheet->getStyle('A1:I1')->getFont()->setBold(true);

        // Data rows
        $row = 2;
        foreach ($products as $product) {
            $fullProductName = collect([
                $product->product_code,
                $product->base_name,
                $product->shape_name,
                $product->wattname,
                $product->color_name,
                $product->power_connector_name,
                $product->surge_name,
                $product->temparature_name,
                $product->size_name,
                $product->frame_color,
                $product->frame_material ? ucfirst($product->frame_material) : null,
                $product->quantity_type,
            ])->filter()->implode(' ');

            $sheet->setCellValue('A' . $row, $fullProductName);
            // $sheet->setCellValue('A' . $row, $product->product_name);
            $sheet->setCellValue('B' . $row, $product->SKU);
            $sheet->setCellValue('C' . $row, $product->barcode);
            $sheet->setCellValue('D' . $row, $product->category_name ?? '-');
            $sheet->setCellValue('E' . $row, $product->brand_name ?? '-');
            $sheet->setCellValue('F' . $row, $product->quantity);
            $sheet->setCellValue('G' . $row, $currencyPosition === 'left'
                    ? $currencySymbol . ' ' . $product->price
                    : $product->price . ' ' . $currencySymbol);
            $sheet->setCellValue('H' . $row, $product->description ?? '');
            $sheet->setCellValue('I' . $row, \Carbon\Carbon::parse($product->created_at)->format('Y-m-d'));
            $row++;
        }

        // ✅ Download response
        $writer = new Xlsx($spreadsheet);
        // $fileName = 'Products_' . date('Ymd_His') . '.xlsx';

        // return response()->streamDownload(function () use ($writer) {
        //     $writer->save('php://output');
        // }, $fileName, [
        //     'Content-Type'                  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        //     'Access-Control-Expose-Headers' => 'Content-Disposition',
        // ]);
        $fileName     = 'Products_' . date('Ymd_His') . '.xlsx';
        $relativePath = 'product-exports/' . $fileName;

        \Storage::disk('public')->makeDirectory('product-exports');
        $filePath = storage_path("app/public/{$relativePath}");
        $writer->save($filePath);

        $fileUrl = asset(env('ImagePath') . 'storage/' . $relativePath);

        return response()->json([
            'status'    => true,
            'message'   => 'Product Excel exported successfully.',
            'file_url'  => $fileUrl,
            'file_name' => $fileName,
        ]);
    }

    public function export_product_pdf(Request $request)
    {
        // ✅ Force immediate log write to ensure it's captured
        $logFile = storage_path('logs/laravel.log');
        $logEntry = "\n[" . now()->toDateTimeString() . "] PDF Export Method CALLED\n";
        $logEntry .= "Request: " . json_encode($request->all(), JSON_PRETTY_PRINT) . "\n";
        file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);

        // ✅ Also use Log facade
        try {
            Log::info('PDF Export Method Called', [
                'request_params' => $request->all(),
                'timestamp' => now()->toDateTimeString(),
            ]);
        } catch (\Exception $logError) {
            // If Log fails, write directly
            file_put_contents($logFile, "Log facade failed: " . $logError->getMessage() . "\n", FILE_APPEND | LOCK_EX);
        }

        try {
            // ✅ Set memory limit to unlimited for very large datasets
            ini_set('memory_limit', '-1'); // Unlimited memory
            set_time_limit(600); // 10 minutes for large PDFs

            $user         = Auth::guard('api')->user();

            // ✅ Log user info
            Log::info('PDF Export - User Info', [
                'user_id' => $user->id ?? 'N/A',
                'role' => $user->role ?? 'N/A',
            ]);
            $role         = $user->role;
            $userBranchId = $user->branch_id;
            $branch_id    = $user->id;

            // ✅ Get selectedSubAdminId from request (query parameter or input)
            $selectedSubAdminId = $request->query('selectedSubAdminId') ?? $request->input('selectedSubAdminId');

            if ($role === 'staff' && $userBranchId) {
                $branch_id = $userBranchId;
            } elseif ($role === 'admin' && ! empty($selectedSubAdminId)) {
                $branch_id = $selectedSubAdminId;
            } else {
                $branch_id = $user->id;
            }

            // ✅ Base query: products of the branch (optimized for large datasets)
            $query = DB::table('products')
                ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
                ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
                ->leftJoin('shapes', 'products.shape_id', '=', 'shapes.id')
                ->leftJoin('watts', 'products.watt_id', '=', 'watts.id')
                ->leftJoin('body_colors', 'products.bodycolor_id', '=', 'body_colors.id')
                ->leftJoin('power_connectors', 'products.power_id', '=', 'power_connectors.id')
                ->leftJoin('surges', 'products.surge_id', '=', 'surges.id')
                ->leftJoin('temparatures', 'products.temparature_id', '=', 'temparatures.id')
                ->leftJoin('sizes', 'products.size_id', '=', 'sizes.id')
                ->leftJoin('quantity_types', 'products.quantity_type_id', '=', 'quantity_types.id')
                ->select(
                    'products.id',
                    'products.name as base_name',
                    'products.product_code',
                    'products.frame_color',
                    'products.frame_material',
                    'products.SKU',
                    'products.barcode',
                    'products.price',
                    'products.quantity',
                    'products.description',
                    'categories.name as category_name',
                    'brands.name as brand_name',
                    'products.created_at',
                    'shapes.shape_name',
                    'watts.wattname',
                    'body_colors.color_name',
                    'power_connectors.power_connector_name',
                    'surges.surge_name',
                    'temparatures.temparature_name',
                    'sizes.size_name',
                    'quantity_types.quantity_type'
                )
                ->where('products.isDeleted', 0)
                ->where('products.branch_id', $branch_id);

            // ✅ Filters
            if ($request->has('category_id') && ! empty($request->category_id)) {
                $query->where('products.category_id', $request->category_id);
            }
            if ($request->has('product_code') && ! empty($request->product_code)) {
                $query->where('products.product_code', 'LIKE', "%{$request->product_code}%");
            }

            // ✅ Get total count first
            $totalProducts = $query->count();

            Log::info('PDF Export - Products Count', [
                'count' => $totalProducts,
                'branch_id' => $branch_id,
            ]);

            if ($totalProducts === 0) {
                Log::warning('PDF Export - No Products Found', [
                    'branch_id' => $branch_id,
                    'filters' => [
                        'category_id' => $request->category_id ?? null,
                        'product_code' => $request->product_code ?? null,
                    ],
                ]);
                return response()->json([
                    'status'  => false,
                    'message' => 'No products found to export.',
                ], 404);
            }

            // ✅ Process products using cursor for memory efficiency

            // ✅ Currency settings
            $settings          = DB::table('settings')->where('branch_id', $branch_id)->first();
            $currencySymbolRaw = ($settings && isset($settings->currency_symbol)) ? $settings->currency_symbol : '₹';
            $currencySymbol    = trim(html_entity_decode($currencySymbolRaw, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $currencyPosition  = ($settings && isset($settings->currency_position)) ? $settings->currency_position : 'left';

            // Get user info for PDF
            $userName = $user->name ?? 'N/A';
            $gstNum   = $user->gst_number ?? 'N/A';

            // ✅ Define file name and path
            $fileName     = 'Products_' . date('Ymd_His') . '.pdf';
            $relativePath = 'all-products/' . $fileName;

            // ✅ Ensure directory exists
            if (!Storage::disk('public')->exists('all-products')) {
                Storage::disk('public')->makeDirectory('all-products');
            }

            // ✅ Save file to public disk (stream directly to avoid loading entire PDF in memory)
            $filePath = storage_path("app/public/{$relativePath}");

            // Ensure the directory exists before saving
            $directory = dirname($filePath);
            if (!is_dir($directory)) {
                if (!mkdir($directory, 0755, true)) {
                    throw new \Exception('Failed to create directory: ' . $directory);
                }
            }

            // ✅ Generate PDF with optimized settings
            Log::info('PDF Export - Starting PDF Generation', [
                'file_path' => $filePath,
                'products_count' => $totalProducts,
            ]);

            try {
                // ✅ Clear any previous memory usage
                gc_collect_cycles();

                // ✅ Log memory usage before PDF generation
                $memoryBefore = memory_get_usage(true);
                Log::info('PDF Export - Memory before PDF generation', [
                    'memory_mb' => round($memoryBefore / 1024 / 1024, 2),
                    'total_products' => $totalProducts,
                ]);

                // ✅ Get all products - rebuild query to ensure it's fresh after count()
                $productsQuery = DB::table('products')
                    ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
                    ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
                    ->leftJoin('shapes', 'products.shape_id', '=', 'shapes.id')
                    ->leftJoin('watts', 'products.watt_id', '=', 'watts.id')
                    ->leftJoin('body_colors', 'products.bodycolor_id', '=', 'body_colors.id')
                    ->leftJoin('power_connectors', 'products.power_id', '=', 'power_connectors.id')
                    ->leftJoin('surges', 'products.surge_id', '=', 'surges.id')
                    ->leftJoin('temparatures', 'products.temparature_id', '=', 'temparatures.id')
                    ->leftJoin('sizes', 'products.size_id', '=', 'sizes.id')
                    ->leftJoin('quantity_types', 'products.quantity_type_id', '=', 'quantity_types.id')
                    ->select(
                        'products.id',
                        'products.name as base_name',
                        'products.product_code',
                        'products.frame_color',
                        'products.frame_material',
                        'products.SKU',
                        'products.barcode',
                        'products.price',
                        'products.quantity',
                        'products.description',
                        'categories.name as category_name',
                        'brands.name as brand_name',
                        'products.created_at',
                        'shapes.shape_name',
                        'watts.wattname',
                        'body_colors.color_name',
                        'power_connectors.power_connector_name',
                        'surges.surge_name',
                        'temparatures.temparature_name',
                        'sizes.size_name',
                        'quantity_types.quantity_type'
                    )
                    ->where('products.isDeleted', 0)
                    ->where('products.branch_id', $branch_id);

                // ✅ Apply filters again
                if ($request->has('category_id') && ! empty($request->category_id)) {
                    $productsQuery->where('products.category_id', $request->category_id);
                }
                if ($request->has('product_code') && ! empty($request->product_code)) {
                    $productsQuery->where('products.product_code', 'LIKE', "%{$request->product_code}%");
                }

                // ✅ Get all products and convert to array
                $products = $productsQuery->orderBy('products.id', 'desc')
                    ->get()
                    ->map(function ($product) {
                        return (array) $product;
                    })
                    ->values();

                Log::info('PDF Export - All products loaded', [
                    'count' => $products->count(),
                    'expected_count' => $totalProducts,
                    'memory_mb' => round(memory_get_usage(true) / 1024 / 1024, 2),
                ]);

                // ✅ Verify we have all products
                if ($products->count() !== $totalProducts) {
                    Log::warning('PDF Export - Product count mismatch', [
                        'loaded' => $products->count(),
                        'expected' => $totalProducts,
                    ]);
                }

                // ✅ Generate PDF with optimized settings for large datasets
                $pdf = Pdf::loadView('product.product_pdf', [
                    'products'         => $products,
                    'currencySymbol'   => $currencySymbol,
                    'currencyPosition' => $currencyPosition,
                    'settings'         => $settings,
                    'userName'         => $userName,
                    'gstNum'           => $gstNum,
                ])
                    ->setPaper('A4', 'portrait')
                    ->setOption('isHtml5ParserEnabled', false) // Disable HTML5 parser to save memory
                    ->setOption('isRemoteEnabled', false)
                    ->setOption('enable-font-subsetting', true)
                    ->setOption('dpi', 72) // Lower DPI to reduce memory
                    ->setOption('defaultFont', 'Arial'); // Use simple font

                // Clear products from memory immediately
                unset($products);
                gc_collect_cycles();

                // Save PDF to file
                Log::info('PDF Export - Saving PDF to file', ['file_path' => $filePath]);
                $pdf->save($filePath);

                // ✅ Clear PDF from memory immediately after saving
                unset($pdf);
                gc_collect_cycles();

                Log::info('PDF Export - PDF saved successfully', [
                    'file_path' => $filePath,
                    'memory_after_mb' => round(memory_get_usage(true) / 1024 / 1024, 2),
                ]);
            } catch (\Exception $pdfError) {
                Log::error('PDF Generation Error: ' . $pdfError->getMessage(), [
                    'message' => $pdfError->getMessage(),
                    'file' => $pdfError->getFile(),
                    'line' => $pdfError->getLine(),
                    'trace' => $pdfError->getTraceAsString(),
                ]);
                throw new \Exception('Failed to generate PDF: ' . $pdfError->getMessage());
            }

            // ✅ Verify file was created
            if (!file_exists($filePath)) {
                throw new \Exception('PDF file was not created at: ' . $filePath);
            }

            // ✅ Build file URL - match Excel export pattern exactly
            $imagePath = env('ImagePath', '/');
            $fileUrl = asset($imagePath . 'storage/' . $relativePath);

            // ✅ Also log the generated URL for debugging
            $logFile = storage_path('logs/laravel.log');
            file_put_contents($logFile, "Generated file URL: {$fileUrl}\nFile Path: {$filePath}\nFile Exists: " . (file_exists($filePath) ? 'YES' : 'NO') . "\n", FILE_APPEND | LOCK_EX);

            Log::info('PDF Export - Success', [
                'file_url' => $fileUrl,
                'file_name' => $fileName,
                'file_path' => $filePath,
                'file_exists' => file_exists($filePath),
                'file_size' => file_exists($filePath) ? filesize($filePath) : 0,
            ]);

            // ✅ Clear memory
            unset($products, $pdf);
            gc_collect_cycles();

            // ✅ Return proper JSON response
            return response()->json([
                'status'    => true,
                'message'   => 'Product PDF generated successfully.',
                'file_url'  => $fileUrl,
                'file_name' => $fileName,
            ]);

        } catch (\Exception $e) {
            // ✅ Force write to log file immediately
            $errorMessage = 'Product PDF Export Error: ' . $e->getMessage();
            $errorData = [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all(),
                'timestamp' => now()->toDateTimeString(),
            ];

            Log::error($errorMessage, $errorData);

            // ✅ Also write directly to file to ensure it's logged
            $logFile = storage_path('logs/laravel.log');
            $logEntry = "\n[" . now()->toDateTimeString() . "] local.ERROR: " . $errorMessage . "\n";
            $logEntry .= json_encode($errorData, JSON_PRETTY_PRINT) . "\n";
            file_put_contents($logFile, $logEntry, FILE_APPEND);

            return response()->json([
                'status'  => false,
                'message' => 'Export PDF failed. Please try again.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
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

    // public function createProduct(Request $request)
    // {

    //     $validator = Validator::make($request->all(), [
    //         // 'product_id' => 'required|numeric|exists:products,id',
    //         'vendor_id' => 'nullable|numeric',
    //         'category_id' => 'required|numeric',
    //         'brand_id' => 'nullable|numeric',
    //         'name' => 'required|string|max:255',
    //         'description' => 'nullable|string',
    //         'price' => 'required|numeric',
    //         'SKU' => 'required|numeric|unique:products,SKU,' . $request->product_id,
    //         'barcode' => 'nullable|string|max:255|unique:products,barcode', // <-- Add this line
    //         'quantity' => 'required|integer',
    //         'status' => 'nullable|in:active,inactive',
    //         'availablility' => 'nullable|in:in_stock,out_stock',
    //         'images' => 'nullable|array',
    //         'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp',
    //     ], [], [
    //         // ATTRIBUTE CUSTOMIZATION HERE
    //         'category_id' => 'category',
    //         'brand_id' => 'brand',
    //         'SKU' => 'SKU',
    //         // 'product_id' => 'product',
    //         'availablility' => 'availability',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
    //     }

    //     // Handle image uploads
    //     $imagePaths = [];
    //     if ($request->hasFile('images')) {
    //         foreach ($request->file('images') as $image) {
    //             $path = $image->store('img/product', 'public'); // Save in storage/app/public/img/product
    //             $imagePaths[] = $path;
    //         }
    //     }
    //     // dd($request->quantity);
    //     // Get user role and ID for branch assignment
    //     $user = Auth::guard('api')->user();
    //     $userRole = $user->role ?? '';
    //     $userId = $user->id ?? null;
    //     $StaffBranchId = $user->branch_id ?? null;

    //     // Determine branch_id based on user role
    //     $branchId = null;
    //     if ($userRole === 'sub-admin') {
    //         $branchId = $userId; // Sub-admin's products belong to their branch
    //     } elseif ($userRole === 'admin') {
    //         $branchId = $request->branch_id ?? $userId; // Admin can assign to any branch
    //     } elseif ($userRole === 'Staff')
    //     {
    //         $branchId = $StaffBranchId;
    //     }
    //     // dd($branchId);
    //     if (!empty($request->sub_admin_id)) {
    //         $branchId = $request->sub_admin_id;
    //     }
    //     // Create product
    //     $product = Product::create([
    //         'vendor_id' => $request->vendor_id ?? 1,
    //         'category_id' => $request->category_id,
    //         'brand_id' => $request->brand_id,
    //         'branch_id' => $branchId,
    //         'name' => $request->name,
    //         'description' => $request->description,
    //         'price' => $request->price,
    //         'SKU' => $request->SKU,
    //         'barcode' => $request->barcode, // <-- Add this line
    //         'quantity' => $request->quantity,
    //         'status' => $request->status ?? 'active',
    //         // 'availablility' => $request->availablility,
    //         'availablility' => $request->quantity == 0 ? 'out_stock' : ($request->availablility ?? 'in_stock'),
    //         'images' => json_encode($imagePaths), // Store as JSON
    //     ]);
    //     // dd($product->id);
    //      $productInventory  = ProductInventory::create([
    //             'product_id' => $product->id,
    //             'initial_stock' => $request->quantity,
    //             'current_stock' => $request->quantity,
    //             'branch_id' => $branchId,
    //             'create_by' => $branchId ?? $userId,
    //             'type' => 'Create',
    //             'date'  => now(),
    //         ]);

    //     return response()->json(['status' => true, 'product' => $product], 200);
    // }
    public function createProduct(Request $request)
    {
        // SKU validation: always optional/nullable
        $skuValidation = 'nullable|string|max:255|unique:products,SKU';

        $validator = Validator::make($request->all(), [
            'vendor_id'        => 'nullable|numeric',
            'product_code'        => 'nullable',
            'category_id'      => 'required|numeric',
            'shape_id'         => 'nullable|numeric',
            'watt_id'          => 'nullable|numeric',
            'bodycolor_id'     => 'nullable|numeric',
            'power_id'         => 'nullable|numeric',
            'surge_id'         => 'nullable|numeric',
            'temparature_id'   => 'nullable|numeric',
            'size_id'          => 'nullable|numeric',
            'reflector_color_id' => 'nullable|numeric',
            'load_id'          => 'nullable|numeric',
            'voltage_id'       => 'nullable|numeric',
            'lense_id'         => 'nullable|numeric',
            'connectivity_id'   => 'nullable|numeric',
            'amp_id'           => 'nullable|numeric',
            'frame_color'      => 'nullable|string|max:255',
            'frame_material'   => 'nullable|in:acrylic,glass',
            'quantity_type_id' => 'nullable|numeric',
            'brand_id'         => 'nullable|numeric',
            'product_type_id'  => 'nullable|numeric',
            'color_id'         => 'nullable|numeric',
            'material_id'      => 'nullable|numeric',
            'size_id_subadmin' => 'nullable|numeric',
            'name'             => 'required|string|max:255',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric',
            'SKU'              => $skuValidation,
            'hsn_code'         => 'nullable|string|max:255',
            'no_of_leds'       => 'nullable|integer|min:0',
            'barcode'          => 'nullable|string|max:255|unique:products,barcode',
            'quantity'         => 'required|integer|min:0',
            'status'           => 'nullable|in:active,inactive',
            'availablility'    => 'nullable|in:in_stock,out_stock',
            'images'           => 'nullable|array',
            'images.*'         => 'image|mimes:jpeg,png,jpg,gif,webp',
        ],
            [
                'SKU.unique'   => 'The SKU code has already been taken.',
            ],
            [
                'SKU' => 'SKU code',
            ], [], [
                'category_id'   => 'category',
                'brand_id'      => 'brand',
                'SKU'           => 'SKU',
                'availablility' => 'availability',
                // 'create_by'     => 'create_by'
            ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // ✅ Handle image uploads
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path         = $image->store('img/product', 'public');
                $imagePaths[] = $path;
            }
        }

        // ✅ Get user role and branch logic
        $user          = Auth::guard('api')->user();
        $userRole      = $user->role ?? '';
        $userId        = $user->id ?? null;
        $StaffBranchId = $user->branch_id ?? null;
        $branchId      = null;
        if ($userRole === 'sub-admin') {
            $branchId = $userId; // Sub-admin owns their branch
        } elseif ($userRole === 'admin') {
            $branchId = $request->branch_id ?? $userId;
        } elseif (strtolower($userRole) === 'staff') { // ✅ lowercase check
            $branchId = $StaffBranchId;
        }
        // dd($StaffBranchId);

        // if (! empty($request->sub_admin_id)) {
        //     $branchId = $request->sub_admin_id; // ✅ override if passed
        // }
        if (! empty($request->sub_admin_id) && $userRole !== 'staff') {
            $branchId = $request->sub_admin_id;
        }

        // ✅ Create Product
        $product = Product::create([
            'vendor_id'        => $request->vendor_id ?? 1,
            'category_id'      => $request->category_id,
            'product_code'      => $request->product_code,
            'brand_id'         => $request->brand_id,
            'shape_id'         => $request->shape_id,
            'watt_id'          => $request->watt_id,
            'bodycolor_id'     => $request->bodycolor_id,
            'power_id'         => $request->power_id,
            'surge_id'         => $request->surge_id,
            'temparature_id'   => $request->temparature_id,
            'size_id'          => $request->size_id,
            'reflector_color_id' => $request->reflector_color_id,
            'load_id'          => $request->load_id,
            'voltage_id'       => $request->voltage_id,
            'lense_id'         => $request->lense_id,
            'connectivity_id'   => $request->connectivity_id,
            'amp_id'           => $request->amp_id,
            'frame_color'      => $request->frame_color,
            'frame_material'   => $request->frame_material,
            'quantity_type_id' => $request->quantity_type_id,
            'product_type_id'  => $request->product_type_id,
            'color_id'         => $request->color_id,
            'material_id'      => $request->material_id,
            'size_id_subadmin' => $request->size_id_subadmin,
            'branch_id'        => $branchId,
            'name'             => $request->name,
            'description'      => $request->description,
            'price'            => $request->price,
            'SKU'              => $request->SKU,
            'hsn_code'         => $request->hsn_code,
            'no_of_leds'       => $request->no_of_leds,
            'barcode'          => $request->barcode,
            'quantity'         => $request->quantity,
            'status'           => $request->status ?? 'active',
            'availablility'    => $request->quantity == 0
                ? 'out_stock'
                : ($request->availablility ?? 'in_stock'),
            'images'           => json_encode($imagePaths),
            // 'create_by'     => $userId,
        ]);

        // ✅ Create ProductInventory log
        ProductInventory::create([
            'product_id'    => $product->id,
            'initial_stock' => $request->quantity,
            'current_stock' => $request->quantity,
            'branch_id'     => $branchId,
            'create_by'     => $userId, // ✅ use userId (not branchId, which is confusing)
            'type'          => 'Create',
            'date'          => now(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Product created successfully',
            'product' => $product,
        ], 200);
    }

    public function updateProduct(Request $request)
    {
        // Find the product
        $product = Product::find($request->product_id);

        // SKU validation: always optional/nullable
        $skuValidation = 'nullable|string|max:255|unique:products,SKU,' . $request->product_id . ',id';

        $validator = Validator::make($request->all(), [
            'vendor_id'        => 'nullable|numeric',
            'product_code'        => 'nullable',

            'category_id'      => 'required|numeric',
            'shape_id'         => 'nullable|numeric',
            'watt_id'          => 'nullable|numeric',
            'bodycolor_id'     => 'nullable|numeric',
            'power_id'         => 'nullable|numeric',
            'surge_id'         => 'nullable|numeric',
            'temparature_id'   => 'nullable|numeric',
            'size_id'          => 'nullable|numeric',
            'reflector_color_id' => 'nullable|numeric',
            'load_id'          => 'nullable|numeric',
            'voltage_id'       => 'nullable|numeric',
            'lense_id'         => 'nullable|numeric',
            'connectivity_id'   => 'nullable|numeric',
            'amp_id'           => 'nullable|numeric',
            'frame_color'      => 'nullable|string|max:255',
            'frame_material'   => 'nullable|in:acrylic,glass',
            'quantity_type_id' => 'nullable|numeric',
            'brand_id'         => 'nullable|numeric',
            'product_type_id'  => 'nullable|numeric',
            'color_id'         => 'nullable|numeric',
            'material_id'      => 'nullable|numeric',
            'size_id_subadmin' => 'nullable|numeric',
            'name'             => 'required|string|max:255',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric',
            'SKU'              => $skuValidation,
            'hsn_code'         => 'nullable|string|max:255',
            'no_of_leds'       => 'nullable|integer|min:0',
            'barcode'          => 'nullable|string|max:255|unique:products,barcode,' . $request->product_id . ',id',
            'quantity'         => 'required|integer|min:0',
            'status'           => 'nullable|in:active,inactive',
            'availablility'    => 'nullable|in:in_stock,out_stock',
            'images'           => 'nullable|array',
            'images.*'         => 'image|mimes:jpeg,png,jpg,gif,webp',
        ],
            [
                'SKU.unique'   => 'The SKU code has already been taken.',
            ],
            [
                'SKU' => 'SKU code',
            ], [], [
                'category_id'   => 'category',
                'brand_id'      => 'brand',
                'SKU'           => 'SKU',
                'availablility' => 'availability',
                // 'create_by'     => 'create_by'
            ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        // Product already found above for branch check, verify it exists
        if (! $product) {
            return response()->json(['status' => false, 'message' => 'Product not found'], 404);
        }

        // Get existing images
        $existingImages = json_decode($product->images, true) ?? [];

        // Handle new image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path             = $image->store('img/product', 'public');
                $existingImages[] = $path;
            }
        }

        // Get user role and ID for branch assignment
        $user     = auth()->user();
        $userRole = $user->role ?? '';
        $userId   = $user->id ?? null;

        // Determine branch_id
        $branchId = $product->branch_id;
        if ($userRole === 'sub-admin') {
            $branchId = $userId;
        } elseif ($userRole === 'admin' && $request->has('branch_id')) {
            $branchId = $request->branch_id;
        }

        // Update product
        $product->update([
            'vendor_id'        => $request->vendor_id ?? 1,
            'category_id'      => $request->category_id,
            'product_code'     => $request->product_code,
            'shape_id'         => $request->shape_id,
            'watt_id'          => $request->watt_id,
            'bodycolor_id'     => $request->bodycolor_id,
            'power_id'         => $request->power_id,
            'surge_id'         => $request->surge_id,
            'temparature_id'   => $request->temparature_id,
            'size_id'          => $request->size_id,
            'reflector_color_id' => $request->reflector_color_id,
            'load_id'          => $request->load_id,
            'voltage_id'       => $request->voltage_id,
            'lense_id'         => $request->lense_id,
            'connectivity_id'   => $request->connectivity_id,
            'amp_id'           => $request->amp_id,
            'frame_color'      => $request->frame_color,
            'frame_material'   => $request->frame_material,
            'quantity_type_id' => $request->quantity_type_id,
            'product_type_id'  => $request->product_type_id,
            'color_id'         => $request->color_id,
            'material_id'      => $request->material_id,
            'size_id_subadmin' => $request->size_id_subadmin,
            'brand_id'         => $request->brand_id,
            'branch_id'        => $branchId,
            'name'             => $request->name,
            'description'      => $request->description,
            'price'            => $request->price,
            'SKU'              => $request->SKU,
            'hsn_code'         => $request->hsn_code,
            'no_of_leds'       => $request->no_of_leds,
            'barcode'          => $request->barcode,
            'quantity'         => $request->quantity,
            'status'           => $request->status,
            'availablility'    => $request->quantity == 0 ? 'out_stock' : ($request->availablility ?? 'in_stock'),
            'images'           => json_encode($existingImages),
            'capacity'         => $request->capacity,
            'voltage'          => $request->voltage,
            'warranty'         => $request->warranty,
            'expiry_date'      => $request->expiry_date,
        ]);

        // ✅ Insert into product inventory log
        ProductInventory::create([
            'product_id'    => $product->id,
            'initial_stock' => $request->quantity,
            'current_stock' => $request->quantity,
            'branch_id'     => $branchId,
            'create_by'     => $userId,
            'type'          => 'Edit',
            'date'          => now(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Product updated successfully',
            'product' => $product,
        ], 200);
    }

    public function deleteProduct($id)
    {
        $product = Product::find($id);

        if (! $product) {
            return response()->json(['status' => false, 'error' => 'Product not found'], 404);
        }

        $orderItemExists = OrderItem::where('product_id', $id)->exists();
        $purchaseExists  = Purchases::where('item', $id)->exists();

        if ($orderItemExists) {
            return response()->json([
                'status' => false,
                'error'  => 'Product is associated with existing orders and cannot be deleted.',
            ], 409);
        }

        if ($purchaseExists) {
            return response()->json([
                'status' => false,
                'error'  => 'Product is associated with existing purchases and cannot be deleted.',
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

        if (! $product) {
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

    public function importProducts(Request $request)
    {
        $user     = Auth::guard('api')->user();
        $branchId = $user->id; // User's branch ID

        $request->validate([
            'csv_file' => 'required|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('csv_file');
        $path = $file->getRealPath();
        $data = array_map('str_getcsv', file($path));

        if (count($data) > 0) {
            $header = array_shift($data);

            $insertedCount = 0;
            $updatedSKUs   = [];
            $invalidSKUs   = [];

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

                // ✅ New fields
                $capacity    = isset($row[9]) ? trim($row[9]) : null;
                $voltage     = isset($row[10]) ? trim($row[10]) : null;
                $warranty    = isset($row[11]) ? trim($row[11]) : null;
                $expiry_date = isset($row[12]) ? trim($row[12]) : null;
                $frame_color = isset($row[13]) ? trim($row[13]) : null;
                $frame_material = isset($row[14]) ? trim($row[14]) : null;
                $frame_material = $frame_material ? strtolower($frame_material) : null;
                if (! in_array($frame_material, ['acrylic', 'glass'], true)) {
                    $frame_material = null;
                }

                if ($expiry_date) {
                    try {
                        $expiry_date = \Carbon\Carbon::createFromFormat('m/d/Y', $expiry_date)->format('Y-m-d');
                    } catch (\Exception $e) {
                        $expiry_date = null; // invalid date
                    }
                }

                // ❌ Invalid SKU format
                if (! preg_match('/^\d+$/', $sku)) {
                    $invalidSKUs[] = $sku;
                    continue;
                }

                // ✅ Create or fetch category for the same branch
                $category = Category::firstOrCreate(
                    ['name' => $categoryName, 'branch_id' => $branchId],
                    ['isDeleted' => 0]
                );

                // ✅ Create or fetch brand for the same branch
                $brand = $brandName ? Brand::firstOrCreate(
                    ['name' => $brandName, 'branch_id' => $branchId],
                    ['isDeleted' => 0]
                ) : null;

                // ✅ Check if product with same SKU exists in the same branch
                $product = Product::where('SKU', $sku)
                    ->where('branch_id', $branchId)
                    ->first();

                if ($product) {
                    $product->quantity += $quantity;
                    // Update new fields if needed
                    $product->capacity    = $capacity;
                    $product->voltage     = $voltage;
                    $product->warranty    = $warranty;
                    $product->expiry_date = $expiry_date;
                    $product->frame_color = $frame_color;
                    $product->frame_material = $frame_material;
                    $product->save();
                    $updatedSKUs[] = $sku;
                } else {
                    Product::create([
                        'name'         => $name,
                        'category_id'  => $category->id,
                        'brand_id'     => $brand?->id,
                        'SKU'          => $sku,
                        'quantity'     => $quantity,
                        'price'        => $price,
                        'status'       => $status,
                        'availability' => $availability,
                        'description'  => $description,
                        'branch_id'    => $branchId,
                        // ✅ New fields
                        'capacity'     => $capacity,
                        'voltage'      => $voltage,
                        'warranty'     => $warranty,
                        'expiry_date'  => $expiry_date,
                        'frame_color'  => $frame_color,
                        'frame_material' => $frame_material,
                    ]);
                    $insertedCount++;
                }
            }

            // ✅ Return response
            if ($insertedCount > 0 || count($updatedSKUs) > 0) {
                return response()->json([
                    "status"       => true,
                    "message"      => $insertedCount > 0
                        ? "$insertedCount product(s) imported successfully."
                        : "Existing product(s) updated with additional quantity.",
                    "updated_skus" => $updatedSKUs,
                    "invalid_skus" => $invalidSKUs,
                ]);
            } elseif (! empty($invalidSKUs)) {
                return response()->json([
                    "status"       => false,
                    "message"      => "No new products imported.",
                    "invalid_skus" => $invalidSKUs,
                ]);
            } else {
                return response()->json([
                    "status"  => false,
                    "message" => "CSV file is empty or contains invalid data.",
                ]);
            }
        }

        return response()->json([
            "status"  => false,
            "message" => "CSV file is empty!",
        ]);
    }

    public function getProductDetails(Request $request, $id)
    {
        $user = Auth::guard('api')->user();
        $userId = $user->id;
        $userRole = $user->role;
        $userBranchId = $user->branch_id;

        // Get selectedSubAdminId from request (query parameter)
        $selectedSubAdminId = $request->query('selectedSubAdminId');

        // Determine branch_id for filtering (same logic as getAllProduct)
        $branchId = null;
        if ($userRole === 'admin') {
            // Admin: use selectedSubAdminId if provided, otherwise use userId (Main Branch)
            if (!empty($selectedSubAdminId)) {
                $branchId = $selectedSubAdminId;
            } else {
                // Main Branch: use admin's own id
                $branchId = $userId;
            }
        } elseif ($userRole === 'sub-admin') {
            // Sub-admin: use their own id as branch_id
            $branchId = $userId;
        } elseif ($userRole === 'staff') {
            // Staff: use their branch_id
            $branchId = $userBranchId;
        } else {
            $branchId = $userId;
        }

        $query = Product::with([
            'category',
            'brand',
            'shape',
            'watt',
            'bodyColor',
            'powerConnector',
            'surge',
            'temparature',
            'size',
            'quantityType',
            'productType',
            'material',
            'color',
            'sizeSubadmin',
        ])->where('id', $id)
          ->where('isDeleted', 0);

        // Apply branch filter - always filter by branch_id
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $product = $query->first();

        if (!$product) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found or does not belong to the selected branch.'
            ], 404);
        }

        $settings         = DB::table('settings')->first();
        $currencySymbol   = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        $barcodeGenerator = new DNS1D();
        $barcodeHtml      = null;

        if (! empty($product->barcode)) {
            $barcodeHtml = $barcodeGenerator->getBarcodeHTML($product->barcode, 'C128');
        }

        return response()->json([
            'product'          => $product,
            'currencySymbol'   => $currencySymbol,
            'currencyPosition' => $currencyPosition,
            'barcode_html'     => $barcodeHtml,
        ]);
    }

    public function getQuantityHistory($productId)
    {
        $product = Product::find($productId);
        if (! $product) {
            return response()->json(['status' => false, 'message' => 'Product not found.']);
        }

        $history = [];

        // Initial stock (e.g., when product added)
        $history[] = [
            'type'     => 'Added',
            'quantity' => $product->quantity,
            'note'     => 'Initial stock on product creation',
            'date'     => $product->created_at->format('d-M-Y h:i A'),
        ];

        // Sales data (reduce quantity)
        $orderItems = OrderItem::with('order')->where('product_id', $productId)->get();
        foreach ($orderItems as $item) {
            $orderNumber = $item->order ? $item->order->order_number : 'N/A';

            $history[] = [
                'type'     => 'Sold',
                'quantity' => $item->quantity,
                'note'     => 'Sold in order #' . $orderNumber,
                'date'     => $item->created_at->format('d-M-Y h:i A'),
            ];
        }

        return response()->json([
            'status'  => true,
            'product' => $product->name,
            'history' => $history,
        ]);
    }

    public function getCategory(Request $request)
    {
        $user = Auth::guard('api')->user();

        // Agar request me sub_branch_id aaya hai to use karo, warna logged-in user ka branch_id lo
        $branchId = $request->sub_branch_id ?? $user->id;
        if ($user->role == 'staff') {
            $branchId = $user->branch_id;
        }
        $categories = Category::where('isDeleted', 0)
            ->where('branch_id', $branchId)
            ->get();
        // dd($categories);

        return response()->json([
            'status' => true,
            'data'   => $categories,
        ], 200);
    }

    public function getBrand(Request $request)
    {
        $user = Auth::guard('api')->user();

        // Branch ID decide karna (agar sub_branch_id aaya hai to use karo, otherwise user ka branch_id)
        $branchId = $request->sub_branch_id ?? $user->id;

        // Categories fetch
        if ($user->role == 'staff') {
            $branchId = $user->branch_id;
        }
        $Brands = Brand::where('isDeleted', 0)
            ->where('branch_id', $branchId)
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $Brands,
        ], 200);
    }

    public function edit_product(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        // dd($product);
        return response()->json([
            'status'  => true,
            'product' => $product,
        ]);
    }

    public function createConfiguredProduct(Request $request)
    {
        $user = Auth::guard('api')->user();
        $userData = $user;
        $branchIdToUse = $user->role == 'staff' ? $user->branch_id : ($request->selectedSubAdminId ?? $user->id);

        $validator = Validator::make($request->all(), [
            'price' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }

        $configData = $request->except(['_token', 'selectedSubAdminId']);
        $price = $request->price ?? 0;
        
        $quotationName = isset($configData['quotationName']) && strtolower(trim($configData['quotationName'])) !== 'custom product' ? trim($configData['quotationName']) : '';
        $series = $configData['series'] ?? '';
        $formattedSeries = trim(preg_replace('/\s*Series\s*/i', '', $series));
        $material = $configData['material'] ?? '';
        $moduleVal = $configData['moduleVal'] ?? '';
        $childModule = $configData['childModule'] ?? '';
        $nameParts = array_filter([$quotationName, $formattedSeries, $material, $moduleVal, $childModule]);
        $productNameToUse = !empty($nameParts) ? implode(' ', $nameParts) : 'Custom Product';

        // Include full configuration check to avoid duplicates for same setup
        $configJson = json_encode($configData);

        $existingProductQuery = \App\Models\Product::where('name', $productNameToUse)
            ->where('configuration_json', $configJson)
            ->where('price', $price);
            
        if (!empty($configData['series_id'])) $existingProductQuery->where('category_id', $configData['series_id']);
        if (!empty($configData['material'])) $existingProductQuery->where('frame_material', $configData['material']);
        if (!empty($configData['moduleVal'])) $existingProductQuery->where('module', $configData['moduleVal']);
        if (!empty($configData['socket'])) $existingProductQuery->where('socket', $configData['socket']);
        if (!empty($configData['color'])) $existingProductQuery->where('frame_color', $configData['color']);
        
        $existingProduct = $existingProductQuery->first();

        if ($existingProduct) {
            return response()->json([
                'success' => true,
                'product_id' => $existingProduct->id,
                'name' => $existingProduct->name,
                'price' => $existingProduct->price,
            ]);
        }

        $newProduct = \App\Models\Product::create([
            'name' => $productNameToUse,
            'price' => $price,
            'quantity' => 1000, // Safe default stock for custom items
            'category_id' => $configData['series_id'] ?? null,
            'status' => 1,
            'created_by' => $userData->id ?? null,
            'branch_id' => $branchIdToUse,
            'frame_material' => $configData['material'] ?? null,
            'module' => $configData['moduleVal'] ?? null,
            'socket' => $configData['socket'] ?? null,
            'frame_color' => $configData['color'] ?? null,
            'config_discount_perc' => $configData['discountPerc'] ?? 0,
            'config_discount_amt' => $configData['discountAmt'] ?? 0,
            'configuration_json' => $configJson,
        ]);

        \App\Models\ProductInventory::create([
            'product_id' => $newProduct->id,
            'initial_stock' => 0,
            'current_stock' => 1000,
            'branch_id' => $branchIdToUse,
            'create_by' => $userData->id ?? null,
            'type' => 'Custom Product Created',
            'date' => now(),
        ]);

        return response()->json([
            'success' => true,
            'product_id' => $newProduct->id,
            'name' => $newProduct->name,
            'price' => $newProduct->price,
        ]);
    }

}
