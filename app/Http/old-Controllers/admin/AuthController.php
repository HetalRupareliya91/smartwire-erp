<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Purchases;
use App\Models\Order;
use App\Models\Expense;
use App\Models\User;
use App\Models\PurchaseInvoice;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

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
    public function dashboard()
    {
        $currentYear = Carbon::now()->year;
        $previousYear = $currentYear - 1;

        $currentMonth = Carbon::now()->month;

        $salesChartThisMonth = $this->getSalesDataByMonth($currentMonth);
        $purchaseChartThisMonth = $this->getPurchaseDataByMonth($currentMonth);

        $salesChartthisyear = $this->getSalesDataByYear($currentYear);
        $salesChartpreviousyear = $this->getSalesDataByYear($previousYear);



        $purchaseChartthisyear = $this->getPurchaseDataByYear($currentYear);
        $purchaseChartpreviousyear = $this->getPurchaseDataByYear($previousYear);

        $totalPurchaseAmount = PurchaseInvoice::where('isDeleted', '!=', 1)->sum('grand_total');
        $totalSalesAmount = Order::where('isDeleted', '!=', 1)->sum('total_amount');
        $totalExpenseAmount = Expense::where('isDeleted', '!=', 1)->sum('amount');

        $customerCount = User::where('role', 'customer')->where('isDeleted', '!=', 1)->count();
        $vendorCount = User::where('role', 'vendor')->where('isDeleted', '!=', 1)->count();
        $purchaseInvoiceCount = PurchaseInvoice::where('isDeleted', '!=', 1)->count();
        $salesInvoiceCount = Order::where('isDeleted', '!=', 1)->count();

        $recentProducts = Product::where('isDeleted', '!=', 1)->latest()->take(4)->get();

        $latestSales = DB::table('order_items')
            ->join('products', function ($join) {
                $join->on('order_items.product_id', '=', 'products.id')
                    ->where('products.isDeleted', '!=', 1);
            })
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', function ($join) {
                $join->on('order_items.order_id', '=', 'orders.id')
                    ->where('orders.isDeleted', '!=', 1);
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
            ->orderBy('order_items.created_at', 'desc') // ✅ This uses order_items.created_at
            ->limit(4)
            ->get();

        $latestPurchases = DB::table('purchases as pur')
            ->leftJoin('products as pr', function ($join) {
                $join->on('pr.id', '=', 'pur.item')
                    ->where('pr.isDeleted', '!=', 1);
            })
            ->leftJoin('purchase_invoice as pi', function ($join) {
                $join->on('pi.id', '=', 'pur.invoice_id')
                    ->where('pi.isDeleted', '!=', 1);
            })
            ->leftJoin('brands as br', 'pr.brand_id', '=', 'br.id')
            ->leftJoin('categories as cat', 'pr.category_id', '=', 'cat.id')
            ->where('pur.isDeleted', '!=', 1)
            ->select(
                'pi.id as invoice_id',
                'pur.created_at as purchase_date', // ✅ uses pur.created_at
                'pr.id as product_id', // 👈 Add this line
                'pr.name as product_name',
                'pr.SKU as product_code',
                'pr.images',
                'cat.name as category_name',
                'br.name as brand_name',
                'pur.amount_total',
                'pi.invoice_number',
                'pi.grand_total'
            )
            ->orderBy('pur.created_at', 'desc') // ✅ Uses purchases.created_at
            ->limit(4)
            ->get();

        $salesData = DB::table('order_items')
            ->join('orders', function ($join) {
                $join->on('order_items.order_id', '=', 'orders.id')
                    ->where('orders.isDeleted', '!=', 1);
            })
            ->where('order_items.isDeleted', '!=', 1) // ✅ added
            ->select(DB::raw("MONTH(order_items.created_at) as month"), DB::raw("SUM(order_items.total_amount) as total"))
            ->groupBy(DB::raw("MONTH(order_items.created_at)"))
            ->pluck('total', 'month')
            ->toArray();

        $purchasesData = DB::table('purchases')
            ->leftJoin('purchase_invoice', function ($join) {
                $join->on('purchase_invoice.id', '=', 'purchases.invoice_id')
                    ->where('purchase_invoice.isDeleted', '!=', 1);
            })
            ->where('purchases.isDeleted', '!=', 1)
            ->select(DB::raw("MONTH(purchases.created_at) as month"), DB::raw("SUM(purchases.amount_total) as total"))
            ->groupBy(DB::raw("MONTH(purchases.created_at)"))
            ->pluck('total', 'month')
            ->toArray();

        $salesChart = [];
        $purchaseChart = [];
        for ($m = 1; $m <= 12; $m++) {
            $salesChart[] = (float) ($salesData[$m] ?? 0);
            $purchaseChart[] = (float) ($purchasesData[$m] ?? 0);
        }

        $settings = DB::table('settings')->first();
        $currencySymbol = $settings->currency_symbol ?? '₹';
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

    private function getSalesDataByMonth($month)
    {
        $salesData = DB::table('order_items')
            ->join('orders', function ($join) {
                $join->on('order_items.order_id', '=', 'orders.id')
                    ->where('orders.isDeleted', '!=', 1);
            })
            ->whereMonth('orders.created_at', $month) // ✅ Use orders.created_at here
            ->where('order_items.isDeleted', '!=', 1)
            ->select(DB::raw("DAY(orders.created_at) as day"), DB::raw("SUM(order_items.total_amount) as total"))
            ->groupBy(DB::raw("DAY(orders.created_at)")) // ✅ Group by orders.created_at
            ->pluck('total', 'day')
            ->toArray();

        // Build 31-day array
        $chartData = [];
        for ($d = 1; $d <= 31; $d++) {
            $chartData[] = (float) ($salesData[$d] ?? 0);
        }
        return $chartData;
    }


    private function getPurchaseDataByMonth($month)
    {
        $purchaseData = DB::table('purchases')
            ->join('purchase_invoice', function ($join) {
                $join->on('purchase_invoice.id', '=', 'purchases.invoice_id')
                    ->where('purchase_invoice.isDeleted', '!=', 1);
            })
            ->whereMonth('purchases.created_at', $month)
            ->where('purchases.isDeleted', '!=', 1)
            ->select(DB::raw("DAY(purchases.created_at) as day"), DB::raw("SUM(purchases.amount_total) as total"))
            ->groupBy(DB::raw("DAY(purchases.created_at)"))
            ->pluck('total', 'day')
            ->toArray();

        $chartData = [];
        for ($d = 1; $d <= 31; $d++) {
            $chartData[] = (float) ($purchaseData[$d] ?? 0);
        }
        return $chartData;
    }



    private function getSalesDataByYear($year)
    {
        $salesData = DB::table('order_items')
            ->join('orders', function ($join) {
                $join->on('order_items.order_id', '=', 'orders.id')
                    ->where('orders.isDeleted', '!=', 1);
            })
            ->whereYear('orders.created_at', $year) // ✅ Use orders.created_at
            ->where('order_items.isDeleted', '!=', 1)
            ->select(DB::raw("MONTH(orders.created_at) as month"), DB::raw("SUM(order_items.total_amount) as total"))
            ->groupBy(DB::raw("MONTH(orders.created_at)")) // ✅ Group by orders.created_at
            ->pluck('total', 'month')
            ->toArray();

        $chart = [];
        for ($m = 1; $m <= 12; $m++) {
            $chart[] = (float) ($salesData[$m] ?? 0);
        }
        return $chart;
    }

    private function getPurchaseDataByYear($year)
    {
        $purchaseData = DB::table('purchases')
            ->whereYear('created_at', $year)
            ->select(DB::raw("MONTH(created_at) as month"), DB::raw("SUM(amount_total) as total"))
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
        $user = auth()->user(); // Get the logged-in user
        $role = $user->role;

        $settings = DB::table('settings')->first();
        $currencySymbol = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        $formatCurrency = function ($amount) use ($currencySymbol, $currencyPosition) {
            return $currencyPosition === 'left'
                ? $currencySymbol . number_format($amount, 2)
                : number_format($amount, 2) . $currencySymbol;
        };

        $results = [];

        // ✅ Customers (admin, sales-manager, inventory-manager)
        if (in_array($role, ['admin', 'sales-manager', 'inventory-manager'])) {
            $results['users'] = User::where('role', 'customer')
                ->where(function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                        ->orWhere('email', 'LIKE', "%{$query}%");
                })
                ->take(10)
                ->get(['id', 'name', 'email', 'profile_image', 'role'])
                ->map(function ($user) {
                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'profile_image' => $user->profile_image
                            ? env('ImagePath') . 'storage/' . $user->profile_image
                            : env('ImagePath') . 'admin/assets/img/customer/default.jpg',
                        'role' => $user->role,
                    ];
                });
        }

        // ✅ Vendors (admin, purchase-manager, inventory-manager)
        if (in_array($role, ['admin', 'purchase-manager', 'inventory-manager'])) {
            $results['vendors'] = User::where('role', 'vendor')
                ->where(function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                        ->orWhere('email', 'LIKE', "%{$query}%");
                })
                ->take(10)
                ->get(['id', 'name', 'email', 'profile_image', 'role'])
                ->map(function ($user) {
                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'profile_image' => $user->profile_image
                            ? env('ImagePath') . 'storage/' . $user->profile_image
                            : env('ImagePath') . 'admin/assets/img/customer/default.jpg',
                        'role' => $user->role,
                    ];
                });
        }

        // ✅ Products (admin, purchase-manager, inventory-manager)
        if (in_array($role, ['admin', 'purchase-manager', 'inventory-manager'])) {
            $results['products'] = Product::where('name', 'LIKE', "%{$query}%")
                ->take(10)
                ->get(['id', 'name', 'price', 'images', 'category_id'])
                ->map(function ($product) use ($formatCurrency) {
                    $imageFileName = null;
                    if (!empty($product->images)) {
                        $imagesArray = json_decode($product->images, true);
                        if (is_array($imagesArray) && count($imagesArray) > 0) {
                            $imageFileName = $imagesArray[0];
                        }
                    }
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => $formatCurrency($product->price),
                        'category_id' => $product->category_id,
                        'image' => $imageFileName
                            ? env('ImagePath') . 'storage/' . $imageFileName
                            : env('ImagePath') . 'admin/assets/img/product/noimage.png',
                    ];
                });
        }

        // ✅ Orders (admin, sales-manager, inventory-manager)
        if (in_array($role, ['admin', 'sales-manager', 'inventory-manager'])) {
            $results['orders'] = Order::with('user:id,name')
                ->where('order_number', 'LIKE', "%{$query}%")
                ->orWhereHas('user', function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%");
                })
                ->take(10)
                ->get(['id', 'order_number', 'user_id', 'total_amount', 'payment_status'])
                ->map(function ($order) use ($formatCurrency) {
                    return [
                        'id' => $order->id,
                        'order_number' => $order->order_number,
                        'total_amount' => $formatCurrency($order->total_amount),
                        'payment_status' => $order->payment_status,
                        'user_name' => $order->user->name ?? 'N/A',
                    ];
                });
        }

        return response()->json($results);
    }
}
