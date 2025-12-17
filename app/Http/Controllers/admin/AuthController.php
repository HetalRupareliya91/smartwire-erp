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
            ->count();

        // ✅ Recent products (branch-wise)
        $recentProducts = Product::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->latest()
            ->take(4)
            ->get();

        // ✅ Latest Sales
        $latestSales = DB::table('order_items')
            ->join('products', function ($join) {
                $join->on('order_items.product_id', '=', 'products.id')
                    ->where('products.isDeleted', '!=', 1);
            })
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', function ($join) use ($BranchID) {
                $join->on('order_items.order_id', '=', 'orders.id')
                    ->where('orders.isDeleted', '!=', 1)
                    ->where('orders.branch_id', '=', $BranchID);
            })
            ->where('order_items.isDeleted', '!=', 1)
            ->select(
                'order_items.*',
                'products.id as product_id',
                'products.SKU as product_code',
                'products.name as product_name',
                'products.images',
                'brands.name as brand_name',
                'categories.name as category_name',
                'orders.id as order_id',
                'orders.created_at as order_date',
                'orders.total_amount',
                'orders.payment_method',
                'orders.order_number'
            )
            ->orderBy('order_items.created_at', 'desc')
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
        $latestPurchases = DB::table('purchases as pur')
            ->leftJoin('products as pr', function ($join) {
                $join->on('pr.id', '=', 'pur.item')
                    ->where('pr.isDeleted', '!=', 1);
            })
            ->leftJoin('purchase_invoice as pi', 'pi.id', '=', 'pur.invoice_id')
            ->leftJoin('brands as br', 'pr.brand_id', '=', 'br.id')
            ->leftJoin('categories as cat', 'pr.category_id', '=', 'cat.id')
            ->where('pur.isDeleted', '!=', 1)
            ->where('pi.isDeleted', '!=', 1)
            ->where('pi.branch_id', '=', $BranchID) // ✅ Apply branch filter here
            ->select(
                'pi.id as invoice_id',
                'pur.created_at as purchase_date',
                'pr.id as product_id',
                'pr.name as product_name',
                'pr.SKU as product_code',
                'pr.images',
                'cat.name as category_name',
                'br.name as brand_name',
                'pur.amount_total',
                'pi.invoice_number',
                'pi.grand_total',
            )
            ->orderBy('pur.created_at', 'desc')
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
        ));
    }

    private function getSalesDataByMonth($month, $BranchID)
    {
        $salesData = DB::table('order_items')
            ->join('orders', function ($join) use ($BranchID) {
                $join->on('order_items.order_id', '=', 'orders.id')
                    ->where('orders.isDeleted', '!=', 1)
                    ->where('orders.branch_id', '=', $BranchID);
            })
            ->whereMonth('orders.created_at', $month)
            ->where('order_items.isDeleted', '!=', 1)
            ->select(
                DB::raw("DAY(orders.created_at) as day"),
                DB::raw("SUM(order_items.total_amount) as total")
            )
            ->groupBy(DB::raw("DAY(orders.created_at)"))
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
        $purchaseData = DB::table('purchases')
            ->join('purchase_invoice', function ($join) use ($BranchID) {
                $join->on('purchase_invoice.id', '=', 'purchases.invoice_id')
                    ->where('purchase_invoice.isDeleted', '!=', 1)
                    ->where('purchase_invoice.branch_id', '=', $BranchID);
            })
            ->whereMonth('purchases.created_at', $month)
            ->where('purchases.isDeleted', '!=', 1)
            ->select(
                DB::raw("DAY(purchases.created_at) as day"),
                DB::raw("SUM(purchases.amount_total) as total")
            )
            ->groupBy(DB::raw("DAY(purchases.created_at)"))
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
        $salesData = DB::table('order_items')
            ->join('orders', function ($join) use ($BranchID) {
                $join->on('order_items.order_id', '=', 'orders.id')
                    ->where('orders.isDeleted', '!=', 1)
                    ->where('orders.branch_id', '=', $BranchID);
            })
            ->whereYear('orders.created_at', $year)
            ->where('order_items.isDeleted', '!=', 1)
            ->select(
                DB::raw("MONTH(orders.created_at) as month"),
                DB::raw("SUM(order_items.total_amount) as total")
            )
            ->groupBy(DB::raw("MONTH(orders.created_at)"))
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
        $purchaseData = DB::table('purchases')
            ->join('purchase_invoice', function ($join) use ($BranchID) {
                $join->on('purchase_invoice.id', '=', 'purchases.invoice_id')
                    ->where('purchase_invoice.isDeleted', '!=', 1)
                    ->where('purchase_invoice.branch_id', '=', $BranchID);
            })
            ->whereYear('purchases.created_at', $year)
            ->where('purchases.isDeleted', '!=', 1)
            ->select(
                DB::raw("MONTH(purchases.created_at) as month"),
                DB::raw("SUM(purchases.amount_total) as total")
            )
            ->groupBy(DB::raw("MONTH(purchases.created_at)"))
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
            ->with([
                'shape:id,shape_name',
                'watt:id,wattname',
                'bodyColor:id,color_name',
                'powerConnector:id,power_connector_name',
                'surge:id,surge_name',
                'temparature:id,temparature_name',
                'size:id,size_name',
                'quantityType:id,quantity_type'
            ])
            ->take(10)
            ->get(['id', 'name', 'price', 'images', 'category_id', 'product_code', 'quantity', 'shape_id', 'watt_id', 'bodycolor_id', 'power_id', 'surge_id', 'temparature_id', 'size_id', 'quantity_type_id']);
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
                // Debug the relationships
                \Log::info('Product relationships', [
                    'product_id' => $product->id,
                    'shape' => $product->shape,
                    'watt' => $product->watt,
                    'bodyColor' => $product->bodyColor,
                    'powerConnector' => $product->powerConnector,
                    'surge' => $product->surge,
                    'temparature' => $product->temparature,
                    'size' => $product->size,
                    'quantityType' => $product->quantityType,
                ]);
                
                // Manually construct the full name with attributes
                $parts = [];
                if ($product->product_code) $parts[] = $product->product_code;
                if ($product->name) $parts[] = $product->name;
                if ($product->quantityType && $product->quantityType->quantity_type) $parts[] = $product->quantityType->quantity_type;
                if ($product->shape && $product->shape->shape_name) $parts[] = $product->shape->shape_name;
                if ($product->watt && $product->watt->wattname) $parts[] = $product->watt->wattname;
                if ($product->bodyColor && $product->bodyColor->color_name) $parts[] = $product->bodyColor->color_name;
                if ($product->powerConnector && $product->powerConnector->power_connector_name) $parts[] = $product->powerConnector->power_connector_name;
                if ($product->surge && $product->surge->surge_name) $parts[] = $product->surge->surge_name;
                if ($product->temparature && $product->temparature->temparature_name) $parts[] = $product->temparature->temparature_name;
                if ($product->size && $product->size->size_name) $parts[] = $product->size->size_name;
                $fullName = implode(' ', $parts);
                
                return [
                    'id'                  => $product->id,
                    'name'                => $product->name,
                    'product_code'        => $product->product_code,
                    'full_name'           => $fullName, // Manually constructed full_name with all attributes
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
