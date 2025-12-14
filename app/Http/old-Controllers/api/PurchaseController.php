<?php

namespace App\Http\Controllers\api;

use App\Models\TaxRate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserDetail;
use App\Models\Category;
use App\Models\Product;
use App\Models\Purchases;
use App\Models\PurchaseInvoice;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PurchaseController extends Controller
{
    public function purchase_order(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vendor_id' => 'required',
            'status' => 'required',
            'vendor_phone' => 'nullable|numeric',
            'discount' => 'nullable|numeric',
            'shipping' => 'required|numeric',
            'grand_total' => 'required|numeric',
            'products' => 'required|array|min:1',
            'products.*.id' => 'required',
            'products.*.category_id' => 'required',
            'products.*.price' => 'required|numeric|min:0',
            'products.*.quantity' => 'required|numeric|min:1',
            'products.*.total' => 'required|numeric|min:0',
            'taxes' => 'nullable|array',
            'taxes.*.id' => 'required|numeric',
            'taxes.*.name' => 'required|string',
            'taxes.*.rate' => 'required|numeric',
            'taxes.*.amount' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();

            // ✅ Generate a unique invoice number
            do {
                $invoice_number = 'INV-' . mt_rand(10000000, 99999999);
            } while (PurchaseInvoice::where('invoice_number', $invoice_number)->exists());

            // ✅ Check and insert vendor
            if (!is_numeric($request->vendor_id)) {
                // Check if phone already exists
                $vendorPhone = $request->vendor_phone;
 
                if ($vendorPhone !== null && $vendorPhone !== '') {
                    // Check if phone already exists
                    $existingVendor = User::where('phone', $vendorPhone)->first();
 
                    if ($existingVendor) {
                        return response()->json([
                            'success' => false,
                            'message' => 'A vendor with this phone number already exists.',
                        ], 409);
                    }
                }
                $vendor = User::create([
                    'name' => $request->vendor_id,
                    'phone' => $request->vendor_phone ?? null,
                    'role' => 'vendor',
                    'status' => $request->status,
                ]);
                $vendor_id = $vendor->id;

                // ✅ Create UserDetail record after user is created
                UserDetail::create([
                    'user_id' => $vendor_id,
                    'address' => '', // adjust if you collect address info
                    'city' => '',
                    'state' => '',
                    'country' => '',
                    'pincode' => '',
                ]);
            } else {
                $vendor_id = $request->vendor_id;
            }

            // ✅ Process Products
            $processedProducts = [];
            foreach ($request->products as $product) {
                if (!is_numeric($product['category_id'])) {
                    $category = Category::create(['name' => $product['category_id']]);
                    $category_id = $category->id;
                } else {
                    $category_id = $product['category_id'];
                }

                if (!is_numeric($product['id'])) {
                    do {
                        $sku = mt_rand(10000000, 99999999);
                    } while (Product::where('SKU', $sku)->exists());

                    $newProduct = Product::create([
                        'name' => $product['id'],
                        'category_id' => $category_id,
                        'price' => $product['price'],
                        'quantity' => $product['quantity'],
                        'vendor_id' => $vendor_id,
                        'availablility' => 'in_stock',
                        'status' => 'active',
                        'SKU' => $sku,
                    ]);
                    $product_id = $newProduct->id;
                } else {
                    $existingProduct = Product::find($product['id']);
                    if ($existingProduct) {
                        $existingProduct->update([
                            'price' => $product['price'],
                            'quantity' => $existingProduct->quantity + $product['quantity'],
                            'category_id' => $category_id,
                        ]);
                        $product_id = $existingProduct->id;
                    }
                }

                $processedProducts[] = [
                    'product_id' => $product_id,
                    'price' => $product['price'],
                    'quantity' => $product['quantity'],
                    'total' => $product['total'],
                ];
            }

            // ✅ Store purchase invoice
            $purchaseInvoice = PurchaseInvoice::create([
                'invoice_number' => $invoice_number,
                'vendor_id' => $vendor_id,
                'products' => json_encode($processedProducts),
                'total_amount' => collect($processedProducts)->sum('total'),
                'discount' => $request->discount ?? 0,
                'shipping' => $request->shipping,
                'grand_total' => $request->grand_total,
                'status' => $request->status,
                'taxes' => json_encode($request->taxes),
            ]);

            // ✅ Store each product in the purchases table
            foreach ($processedProducts as $item) {
                Purchases::create([
                    'invoice_id' => $purchaseInvoice->id, // Link to purchase invoice
                    'item' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'amount_total' => $item['total'],
                    'vendor_id' => $vendor_id,
                    'purchase_status' => $request->status,
                    'payment_status' => 'unpaid',
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Purchase invoice and purchase records created successfully!',
                'invoice_number' => $invoice_number,
                'purchase_id' => $purchaseInvoice->id, // ✅ Add this line
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function purchase_list(Request $request)
    {
        $query = DB::table('purchase_invoice')
            ->join('purchases', function ($join) {
                $join->on('purchase_invoice.id', '=', 'purchases.invoice_id')
                    ->where('purchases.isDeleted', '=', 0); // ✅ Only non-deleted purchases
            })
            ->join('users', 'purchases.vendor_id', '=', 'users.id')
            ->join('products', 'purchases.item', '=', 'products.id')
            ->select(
                'purchase_invoice.id',
                'users.name as vendor_name',
                'purchase_invoice.invoice_number',
                'purchase_invoice.grand_total',
                'purchases.purchase_status',
                'purchases.payment_status',
                'purchases.created_at as date',
                DB::raw("GROUP_CONCAT(products.name SEPARATOR ', ') as product_names"),
                DB::raw("GROUP_CONCAT(purchases.price SEPARATOR ', ') as product_prices"),
                DB::raw("GROUP_CONCAT(purchases.quantity SEPARATOR ', ') as product_quantities")
            )
            ->where('purchase_invoice.isDeleted', '=', 0); // ✅ Only non-deleted invoices

        if ($request->has('date') && !empty($request->date)) {
            $query->whereDate('purchases.created_at', $request->date);
        }

        $purchases = $query
            ->groupBy(
                'purchase_invoice.id',
                'users.name',
                'purchase_invoice.invoice_number',
                'purchase_invoice.grand_total',
                'purchases.purchase_status',
                'purchases.payment_status',
                'purchases.created_at'
            )
            ->orderBy('purchase_invoice.id', 'desc')
            ->get();

        // Fetch currency settings from DB
        $settings = DB::table('settings')->first();
        $currencySymbol = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        return response()->json([
            'success' => true,
            'currency_symbol' => $currencySymbol,
            'currency_position' => $currencyPosition,
            'data' => $purchases
        ]);
    }

    public function showPurchase($id)
    {
        try {
            $purchase = DB::table('purchases')
                ->join('products', 'purchases.item', '=', 'products.id')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->join('users', 'purchases.vendor_id', '=', 'users.id')
                ->join('purchase_invoice', 'purchases.invoice_id', '=', 'purchase_invoice.id')
                ->where('purchases.invoice_id', $id)
                ->select(
                    'purchases.vendor_id',
                    'purchases.payment_status',
                    'users.phone as vendor_phone',
                    'purchase_invoice.shipping',
                    'purchase_invoice.status',
                    'purchase_invoice.taxes', // ✅ Fetch taxes as JSON
                    DB::raw("GROUP_CONCAT(products.id ORDER BY products.id SEPARATOR ', ') as product_ids"),
                    DB::raw("GROUP_CONCAT(products.name ORDER BY products.id SEPARATOR ', ') as product_names"),
                    DB::raw("GROUP_CONCAT(products.price ORDER BY products.id SEPARATOR ', ') as product_prices"),
                    DB::raw("GROUP_CONCAT(purchases.quantity ORDER BY products.id SEPARATOR ', ') as product_quantities"),
                    DB::raw("GROUP_CONCAT(categories.id ORDER BY products.id SEPARATOR ', ') as category_ids"),
                    DB::raw("GROUP_CONCAT(categories.name ORDER BY products.id SEPARATOR ', ') as category_names"),
                    DB::raw("SUM(purchases.price * purchases.quantity) as total_amount"),
                    DB::raw("(SUM(purchases.price * purchases.quantity) + purchase_invoice.shipping) as grand_total")
                )
                ->groupBy(
                    'purchases.vendor_id',
                    'purchases.payment_status',
                    'users.phone',
                    'purchase_invoice.shipping',
                    'purchase_invoice.status',
                    'purchase_invoice.taxes' // ✅ Include taxes in grouping
                )
                ->first();

            if (!$purchase) {
                return response()->json([
                    'success' => false,
                    'message' => 'Purchase not found',
                ], 404);
            }

            // ✅ Decode taxes from JSON format
            $taxes = json_decode($purchase->taxes, true) ?? [];

            return response()->json([
                'success' => true,
                'data' => $purchase,
                'taxes' => $taxes, // ✅ Send taxes to the frontend
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function purchase_update(Request $request, $invoice_id)
    {
        $validator = Validator::make($request->all(), [
            'vendor_id' => 'required',
            'status' => 'required',
            'payment_status' => 'nullable',
            'vendor_phone' => 'nullable|numeric',
            'discount' => 'nullable|numeric',
            'shipping' => 'required|numeric',
            'grand_total' => 'required|numeric',
            'taxes' => 'nullable|array',
            'taxes.*.id' => 'nullable',
            'taxes.*.rate' => 'nullable|numeric|min:0',
            'products' => 'required|array|min:1',
            'products.*.id' => 'required',
            'products.*.category_id' => 'required',
            'products.*.price' => 'required|numeric|min:0',
            'products.*.quantity' => 'required|numeric|min:1',
            'products.*.total' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();

            $purchaseInvoice = PurchaseInvoice::where('id', $invoice_id)->first();
            if (!$purchaseInvoice) {
                return response()->json([
                    'success' => false,
                    'message' => 'Purchase invoice not found',
                ], 404);
            }

            $vendor_id = $request->vendor_id;
            $oldPurchases = Purchases::where('invoice_id', $invoice_id)->get();
            $oldQuantities = $oldPurchases->pluck('quantity', 'item')->toArray();

            $processedProducts = [];
            foreach ($request->products as $product) {
                // Handle Category
                if (!is_numeric($product['category_id'])) {
                    $category = Category::create(['name' => $product['category_id']]);
                    $category_id = $category->id;
                } else {
                    $category_id = $product['category_id'];
                }

                // Handle Product
                if (!is_numeric($product['id'])) {
                    do {
                        $sku = mt_rand(10000000, 99999999);
                    } while (Product::where('SKU', $sku)->exists());

                    $newProduct = Product::create([
                        'name' => $product['id'],
                        'category_id' => $category_id,
                        'price' => $product['price'],
                        'quantity' => $product['quantity'],
                        'vendor_id' => $vendor_id,
                        'availablility' => 'in_stock',
                        'status' => 'active',
                        'SKU' => $sku,
                    ]);

                    $product_id = $newProduct->id;
                } else {
                    $existingProduct = Product::find($product['id']);
                    if ($existingProduct) {
                        $oldQuantity = $oldQuantities[$product['id']] ?? 0;
                        $newQuantity = $product['quantity'];
                        $quantityChange = $newQuantity - $oldQuantity;

                        if ($quantityChange > 0) {
                            $existingProduct->increment('quantity', $quantityChange);
                        } elseif ($quantityChange < 0) {
                            $existingProduct->decrement('quantity', abs($quantityChange));
                        }

                        $existingProduct->update([
                            'price' => $product['price'],
                            'category_id' => $category_id,
                        ]);
                        $product_id = $existingProduct->id;
                    }
                }

                Purchases::updateOrCreate(
                    ['invoice_id' => $invoice_id, 'item' => $product_id],
                    [
                        'quantity' => $product['quantity'],
                        'price' => $product['price'],
                        'amount_total' => $product['total'],
                        'vendor_id' => $vendor_id,
                        'purchase_status' => $request->status,
                        'payment_status' => $request->payment_status,
                    ]
                );

                $processedProducts[] = [
                    'product_id' => $product_id,
                    'price' => $product['price'],
                    'quantity' => $product['quantity'],
                    'total' => $product['total'],
                ];
            }

            // Handle Taxes (safely if nullable)
            $totalTaxAmount = 0;
            $taxData = [];

            if ($request->has('taxes') && is_array($request->taxes)) {
                foreach ($request->taxes as $tax) {
                    $rate = $tax['rate'] ?? 0;
                    $taxAmount = (collect($processedProducts)->sum('total') * $rate) / 100;
                    $totalTaxAmount += $taxAmount;
                    $taxData[] = [
                        'tax_id' => $tax['id'] ?? null,
                        'rate' => $rate,
                        'amount' => $taxAmount,
                    ];
                }
            }

            $purchaseInvoice->update([
                'products' => json_encode($processedProducts),
                'total_amount' => collect($processedProducts)->sum('total'),
                'discount' => $request->discount ?? 0,
                'shipping' => $request->shipping,
                'taxes' => json_encode($taxData),
                'grand_total' => $request->grand_total + $totalTaxAmount,
                'status' => $request->status,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Purchase order updated successfully!',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function fetch_purchase_report(Request $request)
    {
        $query = Purchases::with(['vendor', 'product'])
            ->where('purchase_status', 'completed')
            ->where('isDeleted', 0);

        // Apply filter
        $now = Carbon::now();
        switch ($request->filter) {
            case 'this_week':
                $query->whereBetween('created_at', [$now->startOfWeek(), $now->endOfWeek()]);
                break;

            case 'this_month':
                $query->whereMonth('created_at', $now->month)
                    ->whereYear('created_at', $now->year);
                break;

            case 'last_6_months':
                $query->whereBetween('created_at', [$now->copy()->subMonths(6)->startOfMonth(), $now->endOfMonth()]);
                break;

            case 'this_year':
                $query->whereYear('created_at', $now->year);
                break;

            case 'previous_year':
                $query->whereYear('created_at', $now->year - 1);
                break;

            default:
                // No filter or use from_date/to_date logic
                if ($request->from_date && $request->to_date) {
                    $query->whereBetween('created_at', [$request->from_date, $request->to_date]);
                }
                break;
        }

        $purchases = $query->latest()->get();

        $settings = DB::table('settings')->first();
        $currencySymbol = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        return response()->json([
            'purchases' => $purchases,
            'currencySymbol' => $currencySymbol,
            'currencyPosition' => $currencyPosition,
        ]);
    }
    // Delete purchase order
    public function purchase_delete(Request $request)
    {
        try {
            DB::beginTransaction(); // Start transaction

            // Find the purchase invoice
            $purchase = PurchaseInvoice::find($request->id);
            if (!$purchase) {
                return response()->json(['success' => false, 'message' => 'Purchase order not found.'], 404);
            }

            // Check if all related purchases have status 'completed'
            $nonCompletedCount = Purchases::where('invoice_id', $request->id)
                ->where('purchase_status', '!=', 'completed')
                ->where('isDeleted', 0)
                ->count();

            if ($nonCompletedCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete. This purchases are not completed.'
                ]);
            }

            // Soft delete purchases
            Purchases::where('invoice_id', $request->id)
                ->where('purchase_status', 'completed')
                ->update(['isDeleted' => 1]);

            // Soft delete the purchase invoice
            $purchase->isDeleted = 1;
            $purchase->save();

            DB::commit(); // Commit transaction

            return response()->json([
                'success' => true,
                'message' => 'Purchase order deleted successfully.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback on error
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function index(Request $request)
    {
        $query = Purchases::with(['vendor', 'product']);

        // Filters
        if ($request->from_date && $request->to_date) {
            $query->whereBetween('created_at', [$request->from_date, $request->to_date]);
        }

        if ($request->vendor_id) {
            $query->where('vendor_id', $request->vendor_id);
        }

        $purchases = $query->latest()->get();
        $vendors = \App\Models\User::where('role', 'vendor')->get();

        return view('purchase.purchasereport', compact('purchases', 'vendors'));
    }
}
