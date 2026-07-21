<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Order;
use App\Models\Product;
use App\Models\PurchaseInvoice;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function signin()
    {

        return view('signin');
    }
    public function forgetpassword()
    {

        return view('forgetpassword');
    }
    public function subadmin_session(Request $request)
    {
        // dd($request->all());
        $subAdminId = $request->input('subAdminId');


        session()->put('selectedSubAdminId', $request->subAdminId);

        return response()->json(['status' => 'success']);
    }

    public function dashboard()
    {
        $user               = auth()->user();
        $selectedSubAdminId = session('selectedSubAdminId');

        // ✅ Decide BranchID based on role/session
        if (! empty($selectedSubAdminId)) {
            $BranchID = $selectedSubAdminId;
        } elseif ($user->role === 'staff' && $user->branch_id) {
            $BranchID = $user->branch_id;
        } else {
            $BranchID = $user->id;
        }

        $currentYear  = Carbon::now()->year;
        $previousYear = $currentYear - 1;
        $currentMonth = Carbon::now()->month;

        // ✅ Charts
        $salesChartThisMonth    = $this->getSalesDataByMonth($currentMonth, $BranchID);
        $purchaseChartThisMonth = $this->getPurchaseDataByMonth($currentMonth, $BranchID);

        $salesChartthisyear     = $this->getSalesDataByYear($currentYear, $BranchID);
        $salesChartpreviousyear = $this->getSalesDataByYear($previousYear, $BranchID);

        $purchaseChartthisyear     = $this->getPurchaseDataByYear($currentYear, $BranchID);
        $purchaseChartpreviousyear = $this->getPurchaseDataByYear($previousYear, $BranchID);

        // ✅ Totals (branch-wise)
        $totalPurchaseAmount = PurchaseInvoice::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->sum('grand_total');

        $totalSalesAmount = Order::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->sum('total_amount');

        $totalExpenseAmount = Expense::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->sum('amount');

        // ✅ Counts
        $customerCount = User::where('role', 'customer')
            ->where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->count();

        $vendorCount = User::where('role', 'vendor')
            ->where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->count();

        $purchaseInvoiceCount = PurchaseInvoice::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->count();

        $salesInvoiceCount = Order::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->where('quotation_status', 'sales')
            ->count();

        $quotationCount = Order::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->whereIn('quotation_status', ['quotation', 'home_quotation'])
            ->count();

        // ✅ Sales Status Counts
        $salesCompletedCount = Order::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->where('quotation_status', 'sales')
            ->whereIn('payment_status', ['completed', 'paid', 'Completed', 'Paid'])
            ->count();

        $salesPartiallyPaidCount = Order::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->where('quotation_status', 'sales')
            ->whereIn('payment_status', ['partial', 'partially', 'Partial'])
            ->count();

        $salesPendingCount = Order::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->where('quotation_status', 'sales')
            ->whereIn('payment_status', ['unpaid', 'pending', 'Unpaid', 'Pending', null, ''])
            ->count();

        $salesThisMonthCount = Order::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->where('quotation_status', 'sales')
            ->whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->count();

        // ✅ Purchases Status Counts
        $purchaseThisMonthCount = PurchaseInvoice::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->count();

        $allPurchasesQuery = DB::table('purchase_invoice as pi')
            ->leftJoin('purchases as p', 'pi.id', '=', 'p.invoice_id')
            ->where('pi.isDeleted', '!=', 1)
            ->where('pi.branch_id', $BranchID)
            ->select('pi.id', 'p.payment_status')
            ->get();
            
        $purchaseCompletedCount = 0;
        $purchasePartiallyPaidCount = 0;
        $purchasePendingCount = 0;
        
        $processedInvoices = [];
        foreach ($allPurchasesQuery as $row) {
            if (in_array($row->id, $processedInvoices)) continue;
            $processedInvoices[] = $row->id;
            
            $status = strtolower($row->payment_status ?? 'pending');
            if (in_array($status, ['paid', 'completed'])) {
                $purchaseCompletedCount++;
            } elseif (in_array($status, ['partial', 'partially', 'partially paid'])) {
                $purchasePartiallyPaidCount++;
            } else {
                $purchasePendingCount++;
            }
        }


        // ✅ Recent products (branch-wise)
        $recentProducts = Product::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->latest()
            ->take(4)
            ->get();

        // ✅ Latest Sales - Show orders with customer name instead of product
        $latestSales = DB::table('orders')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id')
            ->where('orders.isDeleted', '!=', 1)
            ->where('orders.branch_id', '=', $BranchID)
            ->select(
                'orders.id as order_id',
                'orders.order_number',
                'orders.created_at as order_date',
                'orders.total_amount',
                'orders.payment_method',
                'users.name as customer_name',
                'users.phone as customer_phone'
            )
            ->orderBy('orders.created_at', 'desc')
            ->limit(4)
            ->get();

        // ✅ Latest Purchases
        // $latestPurchases = DB::table('purchases as pur')
        //     ->leftJoin('products as pr', function ($join) {
        //         $join->on('pr.id', '=', 'pur.item')
        //             ->where('pr.isDeleted', '!=', 1);
        //     })
        //     ->leftJoin('purchase_invoice as pi', function ($join) use ($BranchID) {
        //         $join->on('pi.id', '=', 'pur.invoice_id')
        //             ->where('pi.isDeleted', '!=', 1)
        //             ->where('pi.branch_id', '=', $BranchID);
        //     })
        //     ->leftJoin('brands as br', 'pr.brand_id', '=', 'br.id')
        //     ->leftJoin('categories as cat', 'pr.category_id', '=', 'cat.id')
        //     ->where('pur.isDeleted', '!=', 1)
        //     ->select(
        //         'pi.id as invoice_id',
        //         'pur.created_at as purchase_date',
        //         'pr.id as product_id',
        //         'pr.name as product_name',
        //         'pr.SKU as product_code',
        //         'pr.images',
        //         'cat.name as category_name',
        //         'br.name as brand_name',
        //         'pur.amount_total',
        //         'pi.invoice_number',
        //         'pi.grand_total'
        //     )
        //     ->orderBy('pur.created_at', 'desc')
        //     ->limit(4)
        //     ->get();
        // ✅ Latest Purchases - Show purchase invoices with vendor name instead of product
        $latestPurchases = DB::table('purchase_invoice as pi')
            ->leftJoin('users', 'pi.vendor_id', '=', 'users.id')
            ->where('pi.isDeleted', '!=', 1)
            ->where('pi.branch_id', '=', $BranchID)
            ->select(
                'pi.id as invoice_id',
                'pi.invoice_number',
                'pi.created_at as purchase_date',
                'pi.grand_total',
                'users.name as vendor_name',
                'users.phone as vendor_phone'
            )
            ->orderBy('pi.created_at', 'desc')
            ->limit(4)
            ->get();

        // ✅ Monthly Sales Chart
        $salesData = DB::table('order_items')
            ->join('orders', function ($join) use ($BranchID) {
                $join->on('order_items.order_id', '=', 'orders.id')
                    ->where('orders.isDeleted', '!=', 1)
                    ->where('orders.branch_id', '=', $BranchID);
            })
            ->where('order_items.isDeleted', '!=', 1)
            ->select(DB::raw("MONTH(order_items.created_at) as month"), DB::raw("SUM(order_items.total_amount) as total"))
            ->groupBy(DB::raw("MONTH(order_items.created_at)"))
            ->pluck('total', 'month')
            ->toArray();

        // ✅ Monthly Purchase Chart
        $purchasesData = DB::table('purchases')
            ->leftJoin('purchase_invoice', function ($join) use ($BranchID) {
                $join->on('purchase_invoice.id', '=', 'purchases.invoice_id')
                    ->where('purchase_invoice.isDeleted', '!=', 1)
                    ->where('purchase_invoice.branch_id', '=', $BranchID);
            })
            ->where('purchases.isDeleted', '!=', 1)
            ->select(DB::raw("MONTH(purchases.created_at) as month"), DB::raw("SUM(purchases.amount_total) as total"))
            ->groupBy(DB::raw("MONTH(purchases.created_at)"))
            ->pluck('total', 'month')
            ->toArray();

        $salesChart    = [];
        $purchaseChart = [];
        for ($m = 1; $m <= 12; $m++) {
            $salesChart[]    = (float) ($salesData[$m] ?? 0);
            $purchaseChart[] = (float) ($purchasesData[$m] ?? 0);
        }

        // ✅ Branch-specific settings
        $settings         = DB::table('settings')->where('branch_id', $BranchID)->first();
        $currencySymbol   = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        return view('index', compact(
            'totalPurchaseAmount',
            'totalSalesAmount',
            'totalExpenseAmount',
            'customerCount',
            'vendorCount',
            'purchaseInvoiceCount',
            'salesInvoiceCount',
            'quotationCount',
            'recentProducts',
            'latestSales',
            'latestPurchases',
            'salesChart',
            'purchaseChart',
            'currencySymbol',
            'currencyPosition',
            'salesChartthisyear',
            'salesChartpreviousyear',
            'purchaseChartthisyear',
            'purchaseChartpreviousyear',
            'salesChartThisMonth',
            'purchaseChartThisMonth',
            'salesThisMonthCount',
            'salesCompletedCount',
            'salesPartiallyPaidCount',
            'salesPendingCount',
            'purchaseThisMonthCount',
            'purchaseCompletedCount',
            'purchasePartiallyPaidCount',
            'purchasePendingCount',
        ));
    }

    // private function getSalesDataByMonth($month, $BranchID)
    // {
    //     $salesData = DB::table('order_items')
    //         ->join('orders', function ($join) use ($BranchID) {
    //             $join->on('order_items.order_id', '=', 'orders.id')
    //                 ->where('orders.isDeleted', '!=', 1)
    //                 ->where('orders.branch_id', '=', $BranchID);
    //         })
    //         ->whereMonth('orders.created_at', $month)
    //         ->where('order_items.isDeleted', '!=', 1)
    //         ->select(
    //             DB::raw("DAY(orders.created_at) as day"),
    //             DB::raw("SUM(order_items.total_amount) as total")
    //         )
    //         ->groupBy(DB::raw("DAY(orders.created_at)"))
    //         ->pluck('total', 'day')
    //         ->toArray();

    //     $chartData = [];
    //     for ($d = 1; $d <= 31; $d++) {
    //         $chartData[] = (float) ($salesData[$d] ?? 0);
    //     }
    //     return $chartData;
    // }

    // private function getPurchaseDataByMonth($month, $BranchID)
    // {
    //     $purchaseData = DB::table('purchases')
    //         ->join('purchase_invoice', function ($join) use ($BranchID) {
    //             $join->on('purchase_invoice.id', '=', 'purchases.invoice_id')
    //                 ->where('purchase_invoice.isDeleted', '!=', 1)
    //                 ->where('purchase_invoice.branch_id', '=', $BranchID);
    //         })
    //         ->whereMonth('purchases.created_at', $month)
    //         ->where('purchases.isDeleted', '!=', 1)
    //         ->select(
    //             DB::raw("DAY(purchases.created_at) as day"),
    //             DB::raw("SUM(purchases.amount_total) as total")
    //         )
    //         ->groupBy(DB::raw("DAY(purchases.created_at)"))
    //         ->pluck('total', 'day')
    //         ->toArray();

    //     $chartData = [];
    //     for ($d = 1; $d <= 31; $d++) {
    //         $chartData[] = (float) ($purchaseData[$d] ?? 0);
    //     }
    //     return $chartData;
    // }

    // private function getSalesDataByYear($year, $BranchID)
    // {
    //     $salesData = DB::table('order_items')
    //         ->join('orders', function ($join) use ($BranchID) {
    //             $join->on('order_items.order_id', '=', 'orders.id')
    //                 ->where('orders.isDeleted', '!=', 1)
    //                 ->where('orders.branch_id', '=', $BranchID);
    //         })
    //         ->whereYear('orders.created_at', $year)
    //         ->where('order_items.isDeleted', '!=', 1)
    //         ->select(
    //             DB::raw("MONTH(orders.created_at) as month"),
    //             DB::raw("SUM(order_items.total_amount) as total")
    //         )
    //         ->groupBy(DB::raw("MONTH(orders.created_at)"))
    //         ->pluck('total', 'month')
    //         ->toArray();

    //     $chart = [];
    //     for ($m = 1; $m <= 12; $m++) {
    //         $chart[] = (float) ($salesData[$m] ?? 0);
    //     }
    //     return $chart;
    // }

    // private function getPurchaseDataByYear($year, $BranchID)
    // {
    //     $purchaseData = DB::table('purchases')
    //         ->join('purchase_invoice', function ($join) use ($BranchID) {
    //             $join->on('purchase_invoice.id', '=', 'purchases.invoice_id')
    //                 ->where('purchase_invoice.isDeleted', '!=', 1)
    //                 ->where('purchase_invoice.branch_id', '=', $BranchID);
    //         })
    //         ->whereYear('purchases.created_at', $year)
    //         ->where('purchases.isDeleted', '!=', 1)
    //         ->select(
    //             DB::raw("MONTH(purchases.created_at) as month"),
    //             DB::raw("SUM(purchases.amount_total) as total")
    //         )
    //         ->groupBy(DB::raw("MONTH(purchases.created_at)"))
    //         ->pluck('total', 'month')
    //         ->toArray();

    //     $chart = [];
    //     for ($m = 1; $m <= 12; $m++) {
    //         $chart[] = (float) ($purchaseData[$m] ?? 0);
    //     }
    //     return $chart;
    // }
    private function getSalesDataByMonth($month, $BranchID)
    {
        $salesData = DB::table('orders')
            ->whereMonth('created_at', $month)
            ->where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->select(
                DB::raw("DAY(created_at) as day"),
                DB::raw("SUM(total_amount) as total")
            )
            ->groupBy(DB::raw("DAY(created_at)"))
            ->pluck('total', 'day')
            ->toArray();

        $chartData = [];
        for ($d = 1; $d <= 31; $d++) {
            $chartData[] = (float) ($salesData[$d] ?? 0);
        }
        return $chartData;
    }

    private function getPurchaseDataByMonth($month, $BranchID)
    {
        $purchaseData = DB::table('purchase_invoice')
            ->whereMonth('created_at', $month)
            ->where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->select(
                DB::raw("DAY(created_at) as day"),
                DB::raw("SUM(grand_total) as total")
            )
            ->groupBy(DB::raw("DAY(created_at)"))
            ->pluck('total', 'day')
            ->toArray();

        $chartData = [];
        for ($d = 1; $d <= 31; $d++) {
            $chartData[] = (float) ($purchaseData[$d] ?? 0);
        }
        return $chartData;
    }

    private function getSalesDataByYear($year, $BranchID)
    {
        $salesData = DB::table('orders')
            ->whereYear('created_at', $year)
            ->where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->select(
                DB::raw("MONTH(created_at) as month"),
                DB::raw("SUM(total_amount) as total")
            )
            ->groupBy(DB::raw("MONTH(created_at)"))
            ->pluck('total', 'month')
            ->toArray();

        $chart = [];
        for ($m = 1; $m <= 12; $m++) {
            $chart[] = (float) ($salesData[$m] ?? 0);
        }
        return $chart;
    }

    private function getPurchaseDataByYear($year, $BranchID)
    {
        $purchaseData = DB::table('purchase_invoice')
            ->whereYear('created_at', $year)
            ->where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->select(
                DB::raw("MONTH(created_at) as month"),
                DB::raw("SUM(grand_total) as total")
            )
            ->groupBy(DB::raw("MONTH(created_at)"))
            ->pluck('total', 'month')
            ->toArray();

        $chart = [];
        for ($m = 1; $m <= 12; $m++) {
            $chart[] = (float) ($purchaseData[$m] ?? 0);
        }
        return $chart;
    }
    public function profile()
    {
        $user = auth()->user();
        return view('profile', compact('user'));
    }
    public function taxrates()
    {

        return view('taxrates');
    }
    public function currency()
    {
        return view('currency');
    }
    public function ajaxSearch(Request $request)
    {
        $query = $request->get('query');

        $settings         = DB::table('settings')->first();
        $currencySymbol   = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        // Search users with role customer or vendor
        $users = User::where('name', 'LIKE', "%{$query}%")
            ->whereIn('role', ['customer', 'vendor'])
            ->take(10)
            ->get(['id', 'name', 'email', 'profile_image', 'role']);

        // Search products by name, product_code, and all attribute names
        $products = Product::where('name', 'LIKE', "%{$query}%")
            ->orWhere('product_code', 'LIKE', "%{$query}%")
            ->orWhere('frame_color', 'LIKE', "%{$query}%")
            ->orWhere('frame_material', 'LIKE', "%{$query}%")
            ->orWhereHas('quantityType', function ($q) use ($query) {
                $q->where('quantity_type', 'LIKE', "%{$query}%");
            })
            ->orWhereHas('shape', function ($q) use ($query) {
                $q->where('shape_name', 'LIKE', "%{$query}%");
            })
            ->orWhereHas('watt', function ($q) use ($query) {
                $q->where('wattname', 'LIKE', "%{$query}%");
            })
            ->orWhereHas('bodyColor', function ($q) use ($query) {
                $q->where('color_name', 'LIKE', "%{$query}%");
            })
            ->orWhereHas('powerConnector', function ($q) use ($query) {
                $q->where('power_connector_name', 'LIKE', "%{$query}%");
            })
            ->orWhereHas('surge', function ($q) use ($query) {
                $q->where('surge_name', 'LIKE', "%{$query}%");
            })
            ->orWhereHas('temparature', function ($q) use ($query) {
                $q->where('temparature_name', 'LIKE', "%{$query}%");
            })
            ->orWhereHas('size', function ($q) use ($query) {
                $q->where('size_name', 'LIKE', "%{$query}%");
            })
            ->orWhereHas('brand', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%");
            })
            ->with([
                'brand',
                'shape',
                'watt',
                'bodyColor',
                'powerConnector',
                'surge',
                'temparature',
                'size',
                'quantityType',
                'reflectorColor',
                'loadMaster',
                'voltage',
                'lense',
                'connectivity',
                'amp'
            ])
            ->take(10)
            ->get();
        // dd($products);
        // Search orders by order number or customer name
        $orders = Order::with('user:id,name')
            ->where('order_number', 'LIKE', "%{$query}%")
            ->orWhereHas('user', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%");
            })
            ->take(10)
            ->get(['id', 'order_number', 'user_id', 'total_amount', 'payment_status']);

        // Search purchase invoices
        $purchaseInvoices = PurchaseInvoice::where('invoice_number', 'LIKE', "%{$query}%")
            ->take(10)
            ->get(['id', 'invoice_number', 'grand_total']);

        // Helper to format amount
        $formatCurrency = function ($amount) use ($currencySymbol, $currencyPosition) {
            return $currencyPosition === 'left'
                ? $currencySymbol . number_format($amount, 2)
                : number_format($amount, 2) . $currencySymbol;
        };

        $results = [
            'users'             => $users->map(function ($user) {
                return [
                    'id'            => $user->id,
                    'name'          => $user->name,
                    'email'         => $user->email,
                    'profile_image' => $user->profile_image
                        ? asset(env('ImagePath') . 'storage/' . $user->profile_image)
                        : asset(env('ImagePath') . 'admin/assets/img/customer/default.jpg'),
                    'role'          => $user->role,
                ];
            }),
            'products'          => $products->map(function ($product) use ($formatCurrency) {
                $imageFileName = null;
                if (! empty($product->images)) {
                    $imagesArray = json_decode($product->images, true);
                    if (is_array($imagesArray) && count($imagesArray) > 0) {
                        $imageFileName = $imagesArray[0];
                    }
                }
                return [
                    'id'                  => $product->id,
                    'name'                => $product->name,
                    'product_code'        => $product->product_code,
                    'full_name'           => $product->full_name, // Use model's full_name attribute
                    'frame_color'         => $product->frame_color,
                    'frame_material'      => $product->frame_material,
                    'price'               => $formatCurrency($product->price), // formatted price
                    'category_id'         => $product->category_id,
                    'stock'               => $product->quantity, // Include stock information
                    'quantity_type'       => $product->quantityType ? $product->quantityType->quantity_type : null,
                    'shape_name'          => $product->shape ? $product->shape->shape_name : null,
                    'watt_name'           => $product->watt ? $product->watt->wattname : null,
                    'body_color_name'     => $product->bodyColor ? $product->bodyColor->color_name : null,
                    'power_connector_name' => $product->powerConnector ? $product->powerConnector->power_connector_name : null,
                    'surge_name'          => $product->surge ? $product->surge->surge_name : null,
                    'size_name'           => $product->size ? $product->size->size_name : null,
                    'temparature_name'    => $product->temparature ? $product->temparature->temparature_name : null,
                    'image'               => $imageFileName ? asset(env('ImagePath') . 'storage/' . $imageFileName) : asset(env('ImagePath') . 'admin/assets/img/product/noimage.png'),
                ];
            }),
            'orders'            => $orders->map(function ($order) use ($formatCurrency) {
                return [
                    'id'             => $order->id,
                    'order_number'   => $order->order_number,
                    'total_amount'   => $formatCurrency($order->total_amount), // formatted total
                    'payment_status' => $order->payment_status,
                    'user_name'      => $order->user ? $order->user->name : 'N/A',
                ];
            }),
            'purchase_invoices' => $purchaseInvoices->map(function ($invoice) use ($formatCurrency) {
                return [
                    'id'             => $invoice->id,
                    'invoice_number' => $invoice->invoice_number,
                    'grand_total'    => $formatCurrency($invoice->grand_total),
                ];
            }),
        ];

        return response()->json($results);
    }

}
