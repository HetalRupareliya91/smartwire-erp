<?php
namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Sales_Labour_Items;
use App\Models\TaxRate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SaleReturnController extends Controller
{
    public function getSaleDetails(Request $request, $invoiceNumber)
    {
        $user         = Auth::guard('api')->user();
        $role         = $user->role;
        $userBranchId = $user->id;
        $BranchId     = $user->branch_id;
        $branchIdToUse = $BranchId;

        
        $selectedSubAdminId = $request->query('selectedSubAdminId') ?? $userBranchId;

        if ($role === 'admin' && $selectedSubAdminId) {
            $branchIdToUse = $selectedSubAdminId;
        } elseif ($role === 'sub-admin') {
            $branchIdToUse = $userBranchId; // sub-admin branch
        }
        // dd($selectedSubAdminId);
        $order = Order::where('order_number', $invoiceNumber)->first();

        if (! $order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        // Fetch user manually
        $user = User::find($order->user_id);

        // Decode JSON array of tax IDs
        $taxIds = json_decode($order->tax_id ?? '[]', true);
        if (! is_array($taxIds)) {
            $taxIds = [];
        }

        // Fetch multiple tax records
        // $taxes = TaxRate::whereIn('id', $taxIds)->where('branch_id', $selectedSubAdminId)->where('isDeleted', 0)->get();
        $taxes = TaxRate::whereIn('id', $taxIds)
        ->where('branch_id', $branchIdToUse)
        ->where('isDeleted', 0)
        ->get();

        // Fetch order items and related product info
        $items = OrderItem::where('order_id', $order->id)->get()->map(function ($item) {
            $product   = Product::find($item->product_id);
            $images    = json_decode($product->images ?? '[]', true);
            $imageUrls = $product->image_url ?? [];

            return [
                'id'                => $item->id,
                'product_id'        => $item->product_id, // ✅ Add this
                'product_name'      => $product->full_name ?? 'N/A',
                'product_image'     => $images[0] ?? null,
                'product_image_url' => $imageUrls[0] ?? null,
                'quantity'          => $item->quantity,
                'price'             => $item->price,
            ];
        });

        $labourCost = Sales_Labour_Items::where('order_id', $order->id)
            ->get()
            ->sum(function ($item) {
                return (float) $item->qty * (float) $item->price;
            });

        $orderData = [
            'id'           => $order->id,
            'order_number' => $order->order_number,
            'user_name'    => $user->name ?? 'N/A',
            'user_phone'   => $user->phone ?? '',
            'discount'     => $order->discount ?? 0,
            'shipping'     => (float) ($order->shipping ?? 0),
            'labour_cost'  => (float) $labourCost,
        ];

        $settings         = \DB::table('settings')->where('branch_id', $selectedSubAdminId)->first();
        $currencySymbol   = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        return response()->json([
            'order'             => $orderData,
            'items'             => $items,
            'taxes'             => $taxes,
            'currency_symbol'   => $currencySymbol,
            'currency_position' => $currencyPosition,
        ]);
    }

    public function return_sale(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'products'                 => 'required|array|min:1',
            'products.*.order_item_id' => 'required|exists:order_items,id',
            'products.*.quantity'      => 'required|numeric|min:0',
            'products.*.price'         => 'required|numeric|min:0',
            'products.*.subtotal'      => 'required|numeric|min:0',
            'discount'                 => 'nullable|numeric|min:0|max:100',
            'grand_total'              => 'nullable|numeric|min:0',
            'is_full_return'           => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors'  => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction();
        try {
            $authUser  = Auth::guard('api')->user();
            $createdBy = $authUser->id;

            $productIds = [];
            $quantities = [];
            $productMap = [];
            $order_id   = null;

            foreach ($request->products as $item) {
                $orderItem                          = OrderItem::findOrFail($item['order_item_id']);
                $productIds[]                       = $orderItem->product_id;
                $productMap[$item['order_item_id']] = $orderItem->product_id;
                $quantities[$orderItem->product_id] = $item['quantity'];
                $order_id                           = $orderItem->order_id;
            }

            $products = Product::whereIn('id', $productIds)->get();
            $order    = Order::findOrFail($order_id);
            $oldItems = OrderItem::where('order_id', $order_id)->get();
            $oldQuantities = $oldItems->pluck('quantity', 'product_id')->toArray();

            $requestProductsByOrderItemId = collect($request->products)->keyBy(function ($item) {
                return (int) $item['order_item_id'];
            });

            $isFullOrderReturn = $oldItems->isNotEmpty() && $oldItems->every(function ($oldItem) use ($requestProductsByOrderItemId) {
                $requestItem = $requestProductsByOrderItemId->get((int) $oldItem->id);
                if (! $requestItem) {
                    return false;
                }
                return ((float) ($requestItem['quantity'] ?? 0)) <= 0;
            });

            $subtotal = collect($request->products)->sum(function ($item) {
                return ((float) ($item['quantity'] ?? 0)) * ((float) ($item['price'] ?? 0));
            });

            foreach ($products as $product) {
                $productId = $product->id;
                $newQty    = $quantities[$productId] ?? 0;
                $oldQty    = $oldQuantities[$productId] ?? 0;

                $difference = $newQty - $oldQty;
                if ($difference > 0) {
                    $product->decrement('quantity', $difference);
                } elseif ($difference < 0) {
                    $product->increment('quantity', abs($difference));
                }
            }

            $discount       = $request->discount ?? 0;
            $discountAmount = $subtotal * ($discount / 100);
            $taxableAmount  = $subtotal - $discountAmount;

            $taxIds = json_decode($order->tax_id ?? '[]', true);
            if (! is_array($taxIds)) {
                $taxIds = [];
            }

            $taxRates = TaxRate::whereIn('id', $taxIds)
                ->where('isDeleted', 0)
                ->get();
            $taxJson  = json_encode($taxIds);

            $totalTax = 0;
            foreach ($taxRates as $tax) {
                $totalTax += $taxableAmount * ($tax->tax_rate / 100);
            }

            $labourCost = Sales_Labour_Items::where('order_id', $order->id)
                ->get()
                ->sum(function ($item) {
                    return (float) $item->qty * (float) $item->price;
                });
            $shippingCost = (float) ($order->shipping ?? 0);
            $extraCosts   = $isFullOrderReturn ? 0 : ((float) $labourCost + $shippingCost);
            $grandTotal   = $taxableAmount + $totalTax + $extraCosts;
            $newSubtotal  = $subtotal + ($isFullOrderReturn ? 0 : (float) $labourCost);
            $newShipping  = $isFullOrderReturn ? 0 : $shippingCost;

            // Calculate new remaining_amount
            $oldTotalAmount = $order->total_amount;
            $oldRemaining   = $order->remaining_amount;

            // New remaining: previous remaining minus reduction in total
            $newRemaining = max(0, $oldRemaining - ($oldTotalAmount - $grandTotal));

            // Update order without touching branch_id or created_by
            $order->update([
                'discount'         => $discount,
                'discount_amount'  => $discountAmount,
                'tax_id'           => $taxJson,
                'tax_amount'       => $totalTax,
                'subtotal'         => $newSubtotal,
                'shipping'         => $newShipping,
                'total_amount'     => $grandTotal,
                'remaining_amount' => $newRemaining,
            ]);

            // Replace order items
            OrderItem::where('order_id', $order->id)->delete();
            foreach ($request->products as $item) {
                $productId = $productMap[$item['order_item_id']] ?? null;
                $product   = $products->firstWhere('id', $productId);
                if (! $product) {
                    continue;
                }

                OrderItem::create([
                    'order_id'     => $order->id,
                    'user_id'      => $order->user_id ?? null,
                    'category_id'  => $product->category_id ?? null,
                    'product_id'   => $product->id,
                    'quantity'     => $item['quantity'],
                    'price'        => $item['price'],
                    'total_amount' => ((float) $item['quantity']) * ((float) $item['price']),
                    'created_by'   => $createdBy,
                    'branch_id'    => $product->branch_id ?? null,
                ]);
            }

            if ($isFullOrderReturn) {
                Sales_Labour_Items::where('order_id', $order->id)->delete();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order returned successfully',
                'data'    => $order,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to return sale',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

}
