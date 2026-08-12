<?php
namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentStore;
use App\Models\Product;
use App\Models\ProductInventory;
use App\Models\Sales_Labour_Items;
use App\Models\QuotationConfiguration;
use App\Models\Setting;
use App\Models\TaxRate;
use App\Models\User;
use App\Models\UserDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class SalesController extends Controller
{
    private function normalizeSalesGstOption(?string $gstOption): string
    {
        return in_array($gstOption, ['with', 'with_gst'], true) ? 'with_gst' : 'without_gst';
    }

    private function resolveSalesGstTaxMode(?string $gstTaxMode, array $requestTaxNames = []): string
    {
        if (in_array($gstTaxMode, ['in_state', 'out_state'], true)) {
            return $gstTaxMode;
        }

        $normalizedNames = collect($requestTaxNames)
            ->map(fn($name) => strtoupper(trim((string) $name)))
            ->filter();

        $hasIgst       = $normalizedNames->contains('IGST');
        $hasCgstOrSgst = $normalizedNames->contains('CGST') || $normalizedNames->contains('SGST');

        return ($hasIgst && ! $hasCgstOrSgst) ? 'out_state' : 'in_state';
    }

    private function resolveSalesTaxRateIds(
        int $branchId,
        string $gstOption,
        ?string $gstTaxMode = null,
        array $requestTaxNames = []
    ): array {
        if ($gstOption !== 'with_gst') {
            return [];
        }

        $resolvedMode = $this->resolveSalesGstTaxMode($gstTaxMode, $requestTaxNames);
        $allowedNames = $resolvedMode === 'out_state' ? ['IGST'] : ['CGST', 'SGST'];

        return TaxRate::where('status', 'active')
            ->where('isDeleted', 0)
            ->where('branch_id', $branchId)
            ->get()
            ->filter(function ($tax) use ($allowedNames) {
                $taxName = strtoupper(trim((string) $tax->tax_name));
                return in_array($taxName, $allowedNames, true);
            })
            ->pluck('id')
            ->map(fn($id) => (int) $id)
            ->values()
            ->all();
    }

    private function normalizeFilterDate(?string $date): ?string
    {
        if (! $date) {
            return null;
        }

        $inputDate = trim($date);
        if ($inputDate === '') {
            return null;
        }

        // Convert DD-MM-YYYY to YYYY-MM-DD
        if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $inputDate)) {
            return implode('-', array_reverse(explode('-', $inputDate)));
        }

        return $inputDate;
    }

    private function applyFinancialYearFilter($query, ?string $financialYear): void
    {
        if (empty($financialYear)) {
            return;
        }

        $years = explode('-', (string) $financialYear);
        if (count($years) !== 2) {
            return;
        }

        $startYear = (int) $years[0];
        $endYear   = (int) $years[1];

        if ($endYear !== ($startYear + 1)) {
            return;
        }

        $fyStart = Carbon::create($startYear, 4, 1)->startOfDay();
        $fyEnd   = Carbon::create($endYear, 3, 31)->endOfDay();
        $query->whereBetween('created_at', [$fyStart, $fyEnd]);
    }

    private function applyOrderDateFilters($query, Request $request): void
    {
        if ($request->filled('financial_year')) {
            $this->applyFinancialYearFilter($query, (string) $request->financial_year);
        }

        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }

        if ($request->filled('date')) {
            $formattedDate = $this->normalizeFilterDate((string) $request->date);
            if ($formattedDate) {
                $query->whereDate('created_at', $formattedDate);
            }
        }
    }

    public function getHistory($order_id)
    {
        // $history = PaymentStore::where('order_id', $job_card_id)
        $history = PaymentStore::where('order_id', $order_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => $history,
        ]);
    }
    public function makePaymentSubmit(Request $request)
    {
        // dd($request->all());
        // $user_id = Auth::id();
        $user_id = Auth::guard('api')->user()->id;

        $request->validate([

            'order_id'       => 'nullable|integer',
            'payment_amount' => 'nullable|numeric',
            'payment_date'   => 'nullable|date',
            'payment_type'   => 'nullable|string',
            'emi_month'      => 'nullable|integer',
            'pending_date'   => 'nullable|date',
            'new_emi_value'  => 'nullable',
            'emi_paid_value' => 'nullable|numeric',
        ]);
        // dd($request->all());
        if ($request->filled('order_id')) {
            // Determine payment amount
            $paymentAmount = $request->emi_total_new ?? $request->emi_total ?? $request->amount ?? $request->upi_online_amount ?? 0;

            if ($request->filled('cash_amount') && $request->filled('online_amount')) {
                $paymentAmount = (float) $request->cash_amount + (float) $request->online_amount;
            } elseif ($request->filled('fully_cash_amount') && $request->filled('full_online_amount')) {
                $paymentAmount = (float) $request->fully_cash_amount + (float) $request->full_online_amount;
            } elseif ($request->cashAmount) {
                $paymentAmount = $request->cashAmount;
            } elseif ($request->upi_online_amount) {
                $paymentAmount = $request->upi_online_amount;
            } elseif ($request->emi_monthly) {
                $paymentAmount = $request->emi_monthly;
            } elseif ($request->cheque_amount) {
                $paymentAmount = $request->cheque_amount;
            } elseif ($request->cheque_full_amount) {
                $paymentAmount = $request->cheque_full_amount;
            }

            // Determine payment type
            if (
                in_array($request->paid_type, ['cash_partially']) ||
                in_array($request->online_type, ['online_partially']) ||
                in_array($request->cash_online_type, ['cash_online_partially']) ||
                in_array($request->cheque_type, ['cheque_partially'])
            ) {
                $type = 'partially';
            } elseif (
                in_array($request->paid_type, ['cash_fully']) ||
                in_array($request->online_type, ['online_fully']) ||
                in_array($request->cash_online_type, ['cash_online_fully']) ||
                in_array($request->cheque_type, ['cheque_fully']) ||
                $request->payment_type === 'fully'

            ) {
                $type = 'fully';
            } elseif (
                in_array($request->emi_type, ['emi'])
            ) {
                $type = 'emi';
            } elseif (
                in_array($request->cheque_type, ['cheque_fully', 'cheque_partially'])
            ) {
                $type = str_replace('cheque_', '', $request->cheque_type);
            } else {
                $type = 'fully';
            }

            // Fetch Invoice if exists
            $invoice = $request->order_id ? Order::find($request->order_id) : null;

            // Calculate remaining amount
            $currentRemaining = $invoice->remaining_amount ?? 0;
            $newRemaining     = max(0, $currentRemaining - $paymentAmount);

            if ($request->cash_online_type === 'cash_online_partially' || $request->cash_online_type === 'cash_online_fully') {
                $payments = [];

                // 1️⃣ Handle Cash entry (partially or fully)
                $cashValue = $request->cash_online_type === 'cash_online_partially'
                    ? $request->cash_amount
                    : $request->fully_cash_amount;

                if (! empty($cashValue) && $cashValue > 0) {
                    $cashPayment = PaymentStore::create([
                        'user_id'           => $user_id,
                        'order_id'          => $request->order_id,
                        'custom_invoice_id' => 0,
                        'payment_amount'    => $cashValue,
                        'remaining_amount'  => $newRemaining,
                        'payment_method'    => 'cash',
                        'payment_date'      => \Carbon\Carbon::now(),
                        'payment_type'      => ($request->cash_online_type === 'cash_online_partially') ? 'partially' : 'fully',
                        'cash_amount'       => $cashValue,
                        'upi_amount'        => 0,
                        'emi_month'         => $request->emi_month ?? 1,
                        'isDeleted'         => 0,
                    ]);
                    $payments[] = $cashPayment;
                }

                // 2️⃣ Handle Online entry (partially or fully)
                $onlineValue = $request->cash_online_type === 'cash_online_partially'
                    ? $request->online_amount
                    : $request->full_online_amount;

                if (! empty($onlineValue) && $onlineValue > 0) {
                    $onlinePayment = PaymentStore::create([
                        'user_id'           => $user_id,
                        'order_id'          => $request->order_id,
                        'custom_invoice_id' => 0,
                        'payment_amount'    => $onlineValue,
                        'remaining_amount'  => $newRemaining,
                        'payment_method'    => 'online',
                        'payment_date'      => \Carbon\Carbon::now(),
                        'payment_type'      => ($request->cash_online_type === 'cash_online_partially') ? 'partially' : 'fully',
                        'cash_amount'       => 0,
                        'upi_amount'        => $onlineValue,
                        'emi_month'         => $request->emi_month ?? 1,
                        'isDeleted'         => 0,
                    ]);
                    $payments[] = $onlinePayment;
                }

                $payment = $payments; // return both records as array
            } else {
                // 🟢 Default single payment record for all other cases
                $payment = PaymentStore::create([
                    'user_id'           => $user_id,
                    'order_id'          => $request->order_id,
                    'custom_invoice_id' => 0,
                    'payment_amount'    => $paymentAmount,
                    'remaining_amount'  => $newRemaining,
                    'payment_method'    => $request->payment_method ?? $request->payment_type ?? '',
                    'payment_date'      => \Carbon\Carbon::now(),
                    'payment_type'      => $type,
                    'cash_amount'       => $request->cash_amount,
                    'upi_amount'        => $request->online_amount,
                    'cheque_amount'     => $request->cheque_amount ?? $request->cheque_full_amount ?? null,
                    'emi_month'         => $request->emi_month ?? 1,
                    'isDeleted'         => 0,
                ]);
            }

            // Update invoice
            if ($invoice) {
                // $updateData = ['remaining_amount' => $newRemaining];

                // // ✅ Auto set payment_status when fully paid
                // if ($newRemaining <= 0) {
                //     $updateData['payment_status'] = 'completed';
                // } else {
                //     $updateData['payment_status'] = 'Pending';
                // }
                $updateData  = ['remaining_amount' => $newRemaining];
                $totalAmount = $invoice->total_amount ?? 0;
                // ✅ Auto set payment_status when fully paid
                if ($newRemaining <= 0) {
                    // Fully paid
                    $updateData['payment_status'] = 'completed';

                } elseif ($newRemaining < $totalAmount) {
                    // Some amount paid, still balance remaining
                    $updateData['payment_status'] = 'partially';

                } else {
                    // No payment done
                    $updateData['payment_status'] = 'pending';
                }
                // If new EMI is being set
                if ($request->filled('new_emi_value') && $request->payment_method == 'emi' || $request->filled('emi_paid_value')) {
                    //  dd($request->all());
                    $updateData['payment_method'] = 'EMI';
                    $updateData['emi_duration']   = $request->emi_month_new ?? $request->emi_month;
                    $updateData['emi_months']     = $request->emi_total_new ?? 1;
                } else {
                    // dd($request->filled('emi_paid_value'));
                    // Otherwise, keep the actual payment method (cash, online, cash_online)
                    $method = $request->payment_method ?? $request->payment_type ?? $updateData['payment_method'] ?? 'Cash';

                    // Normalize to proper values
                    if (strtolower($method) === 'online' || strtolower($method) === 'upi') {
                        $method = 'online';
                    } elseif (strtolower($method) === 'cash') {
                        $method = 'cash';
                    } elseif (strtolower($method) === 'emi') {
                        $method = 'emi';
                    } elseif (strtolower($method) === 'cheque') {
                        $method = 'cheque';
                    } elseif (strtolower($method) === 'cash+online' || strtolower($method) === 'cash_online') {
                        $method = 'cash+online';
                    } else {
                        $method = ucfirst($method);
                    }

                    $updateData['payment_method'] = $method;
                }

                if ($request->emi_duration) {
                    $updateData['emi_duration'] = $request->emi_duration;
                }

                // Update next pending date if provided
                if ($request->pending_date) {
                    $updateData['next_pending_date'] = $request->pending_date;
                }

                $invoice->update($updateData);
            }
        }
        return response()->json([
            'status'  => 'success',
            'message' => 'Payment submitted successfully.',
            'data'    => $payment,
        ]);
    }

    // In your controller
    public function getProductsByCategory($categoryId)
    {
        $settings         = DB::table('settings')->first();
        $currencySymbol   = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        $products = Product::with([
            'category',
            'brand',
            'shape',
            'size',
            'surge',
            'temparature',
            'quantityType',
            'bodyColor',
            'watt',
            'powerConnector',
            'reflectorColor',
            'loadMaster',
            'voltage',
            'lense',
            'connectivity',
            'amp',
        ])
            ->where('category_id', $categoryId)
            ->where('isDeleted', 0)
            ->where('status', 'active') // ✅ Only active products
            ->get();
        return response()->json([
            'status'            => true,
            'currency_symbol'   => $currencySymbol,
            'currency_position' => $currencyPosition,
            'data'              => $products->map(function ($product) {
                $data = [
                    'id'            => $product->id,
                    'name'          => $product->name,
                    'full_name'     => $product->full_name, // Include full_name attribute
                    'frame_color'   => $product->frame_color,
                    'frame_material'=> $product->frame_material,
                    'product_code'  => $product->product_code,
                    'price'         => $product->price,
                    'quantity'      => $product->quantity,
                    'image'         => $product->images,
                    'image_url'     => $product->image_url,
                    'category_name' => $product->category ? $product->category->name : null,
                    'categoryId'    => $product->category_id,
                ];

                // Add related names only if they exist
                if ($product->shape) {
                    $data['shape_name'] = $product->shape->shape_name;
                }
                if ($product->size) {
                    $data['size_name'] = $product->size->size_name;
                }
                if ($product->surge) {
                    $data['surge_name'] = $product->surge->surge_name;
                }
                if ($product->temparature) {
                    $data['temparature_name'] = $product->temparature->temparature_name;
                }
                if ($product->quantityType) {
                    $data['quantity_type'] = $product->quantityType->quantity_type;
                }
                if ($product->bodyColor) {
                    $data['body_color_name'] = $product->bodyColor->color_name;
                }
                if ($product->watt) {
                    $data['watt_name'] = $product->watt->wattname;
                }
                if ($product->powerConnector) {
                    $data['power_connector_name'] = $product->powerConnector->power_connector_name;
                }

                return $data;
            }),
        ]);
    }

    public function searchProducts(Request $request)
    {
        $query        = $request->get('query', '');
        $user         = Auth::guard('api')->user();
        $userId       = $user->id;
        $userRole     = $user->role;
        $userBranchId = $user->branch_id;

        $settings         = DB::table('settings')->first();
        $currencySymbol   = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        // Base query - Load all relationships needed for full_name
        $productsQuery = Product::with([
            'category',
            'brand',
            'shape',
            'size',
            'surge',
            'temparature',
            'quantityType',
            'bodyColor',
            'watt',
            'powerConnector',
            'reflectorColor',
            'loadMaster',
            'voltage',
            'lense',
            'connectivity',
            'amp',
        ])
            ->where('isDeleted', 0)
            ->where('status', 'active');

        // Apply branch filter
        if ($userRole === 'admin') {
            if (! empty($request->sub_branch_id)) {
                $productsQuery->where('branch_id', $request->sub_branch_id);
            }
        } elseif ($userRole === 'sub-admin') {
            $productsQuery->where('branch_id', $userId);
        } elseif ($userRole === 'staff') {
            $productsQuery->where('branch_id', $userBranchId);
        }

        // Search by query
        if (! empty($query)) {
            $productsQuery->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('product_code', 'LIKE', "%{$query}%")
                    ->orWhere('frame_color', 'LIKE', "%{$query}%")
                    ->orWhere('frame_material', 'LIKE', "%{$query}%")
                    ->orWhereHas('category', function ($catQuery) use ($query) {
                        $catQuery->where('name', 'LIKE', "%{$query}%");
                    })
                    ->orWhereHas('brand', function ($brandQuery) use ($query) {
                        $brandQuery->where('name', 'LIKE', "%{$query}%");
                    });
            });
        }

        // Order by descending (newest first) and limit to 12 if no query
        $productsQuery->orderBy('id', 'desc');
        if (empty($query)) {
            $productsQuery->limit(12);
        }

        $products = $productsQuery->get();

        return response()->json([
            
            'status'            => true,
            'currency_symbol'   => $currencySymbol,
            'currency_position' => $currencyPosition,
            'data'              => $products->map(function ($product) {
                $data = [
                    'id'            => $product->id,
                    'name'          => $product->name,
                    'full_name'     => $product->full_name, // Include full_name attribute
                    'frame_color'   => $product->frame_color,
                    'frame_material'=> $product->frame_material,
                    'product_code'  => $product->product_code,
                    'price'         => $product->price,
                    'quantity'      => $product->quantity,
                    'image'         => $product->images,
                    'image_url'     => $product->image_url,
                    'category_name' => $product->category ? $product->category->name : null,
                    'categoryId'    => $product->category_id,
                ];

                // Add related names only if they exist
                if ($product->shape) {
                    $data['shape_name'] = $product->shape->shape_name;
                }
                if ($product->size) {
                    $data['size_name'] = $product->size->size_name;
                }
                if ($product->surge) {
                    $data['surge_name'] = $product->surge->surge_name;
                }
                if ($product->temparature) {
                    $data['temparature_name'] = $product->temparature->temparature_name;
                }
                if ($product->quantityType) {
                    $data['quantity_type'] = $product->quantityType->quantity_type;
                }
                if ($product->bodyColor) {
                    $data['body_color_name'] = $product->bodyColor->color_name;
                }
                if ($product->watt) {
                    $data['watt_name'] = $product->watt->wattname;
                }
                if ($product->powerConnector) {
                    $data['power_connector_name'] = $product->powerConnector->power_connector_name;
                }

                return $data;
            }),
        ]);
    }

    // private function getNextOrderNumber($isQuotation = false)
    // {
    //     if ($isQuotation) {

    //         // Get last quotation number (Q-x)
    //         $lastQuotation = Order::where('quotation_status', 'quotation')
    //             ->where('isDeleted', 0)
    //             ->lockForUpdate()
    //             ->orderByDesc('id')
    //             ->value('order_number');

    //         if (!$lastQuotation) {
    //             return 'Q-1';
    //         }

    //         // extract numeric part
    //         $lastNumber = (int) str_replace('Q-', '', $lastQuotation);

    //         return 'Q-' . ($lastNumber + 1);
    //     }

    //     // SALES NUMBERING (normal numbers)
    //     $lastSale = Order::where('quotation_status', 'sales')
    //         ->where('isDeleted', 0)
    //         ->lockForUpdate()
    //         ->max('order_number');

    //     return $lastSale ? ((int)$lastSale + 1) : 27; // your starting number
    // }

    private function getNextOrderNumber($isQuotation = false, $isHomeQuotation = false)
    {
        $today = now();

        // Financial year calculation (April to March)
        if ($today->month >= 4) {
            $startYear = $today->year;
            $endYear = $today->year + 1;
        } else {
            $startYear = $today->year - 1;
            $endYear = $today->year;
        }

        $fyStart = \Carbon\Carbon::create($startYear, 4, 1)->startOfDay();
        $fyEnd   = \Carbon\Carbon::create($endYear, 3, 31)->endOfDay();

        if ($isHomeQuotation) {
            $lastHomeQuotation = Order::where('quotation_status', 'home_quotation')
                ->where('isDeleted', 0)
                ->whereBetween('created_at', [$fyStart, $fyEnd])
                ->lockForUpdate()
                ->orderByDesc('id')
                ->value('order_number');

            if (!$lastHomeQuotation) {
                return 'HQ-000001';
            }

            $lastNumber = (int) str_replace('HQ-', '', $lastHomeQuotation);
            return 'HQ-' . sprintf('%06d', $lastNumber + 1);
        }

        if ($isQuotation) {

            $lastQuotation = Order::where('quotation_status', 'quotation')
                ->where('isDeleted', 0)
                ->whereBetween('created_at', [$fyStart, $fyEnd]) // ✅ FY filter
                ->lockForUpdate()
                ->orderByDesc('id')
                ->value('order_number');

            if (!$lastQuotation) {
                return 'Q-1';
            }

            $lastNumber = (int) str_replace('Q-', '', $lastQuotation);
            return 'Q-' . ($lastNumber + 1);
        }

        // SALES
        $lastSale = Order::where('quotation_status', 'sales')
            ->where('isDeleted', 0)
            ->whereBetween('created_at', [$fyStart, $fyEnd]) // ✅ FY filter
            // ->max('order_number');
            ->whereRaw("order_number REGEXP '^[0-9]+$'")
            ->max(\DB::raw('CAST(order_number AS UNSIGNED)'));

        return $lastSale ? ((int)$lastSale + 1) : 1; // ✅ always start from 1
    }

    public function order_sale(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id'                   => 'nullable|string|max:255',
            'customer_phone'                => 'nullable|string|max:255',
            'payment_method'                => 'required_if:quotation_status,sales|string',
            'subtotal'                      => 'required|numeric|min:0',
            'discount'                      => 'nullable|numeric|min:0',
            'discount_amount'               => 'nullable|numeric|min:0',
            'tax'                           => 'nullable|array',
            'gst_option'                    => 'nullable|string|in:with,without,with_gst,without_gst',
            'gst_tax_mode'                  => 'nullable|string|in:in_state,out_state',
            'items'                         => 'nullable|array',
            'items.*.product_id'            => 'required_with:items',
            'items.*.quantity'              => 'required_with:items|integer|min:1',
            'items.*.price'                 => 'required_with:items|numeric|min:0',
            'items.*.total'                 => 'required_with:items|numeric|min:0',
            'labour_items'                  => 'nullable|array',
            'labour_items.*.labour_item_id' => 'required_with:labour_items|integer|exists:labour_items,id',
            'labour_items.*.qty'            => 'required_with:labour_items|integer|min:1',
            'labour_items.*.price'          => 'required_with:labour_items|numeric|min:0',
            'labour_items.*.total'          => 'required_with:labour_items|numeric|min:0',
            'total'                         => 'required|numeric|min:0',
            'shipping'                      => 'nullable|numeric|min:0',
            'quotation_status'              => 'nullable|string',
            'sale_profit'                   => 'nullable|numeric|min:0',
            'items.*.profit_amt'            => 'nullable|numeric|min:0',
            'order_date'                    => 'nullable|date',
        ]);

        // Custom validation: At least one of items or labour_items must be provided
        $items       = $request->input('items', []);
        $labourItems = $request->input('labour_items', []);

        $hasItems       = ! empty($items) && count($items) > 0;
        $hasLabourItems = ! empty($labourItems) && count($labourItems) > 0;

        if (! $hasItems && ! $hasLabourItems) {
            $validator->errors()->add('items', 'Please select at least one product or labour item');
        }

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction();

        try {
            $userData    = Auth::guard('api')->user();
            $userRole    = $userData->role;
            $isQuotation = ($request->quotation_status === 'quotation');
            $isHomeQuotation = ($request->quotation_status === 'home_quotation');
            $isAnyQuotation = ($isQuotation || $isHomeQuotation);

            // Branch logic
            if ($userRole === 'staff') {
                $branchIdToUse = $userData->branch_id;
            } elseif ($userRole === 'admin' && ! empty($request->selectedSubAdminId)) {
                $branchIdToUse = $request->selectedSubAdminId;
            } else {
                $branchIdToUse = $userData->id;
            }

            // ✅ Stock check ONLY for sales and only if items are provided
            if (! $isAnyQuotation && $request->has('items') && ! empty($request->items)) {
                foreach ($request->items as $item) {
                    $product = Product::find($item['product_id']);
                    if (! $product || $product->quantity < $item['quantity']) {
                        $productName = trim((string) ($product->name ?? ''));
                        if ($productName === '') {
                            $productName = "Product ID {$item['product_id']}";
                        }

                        return response()->json([
                            'status'  => false,
                            'message' => "Stock not available for Product {$productName}. Available qty: " . (int) ($product->quantity ?? 0) . ", required qty: {$item['quantity']}.",
                        ], 400);
                    }
                }
            }

            // Order number
            $orderNumber = $this->getNextOrderNumber($isQuotation, $isHomeQuotation);
            // $orderNumber = $this->getNextOrderNumber();

            $normalizedGstOption = $this->normalizeSalesGstOption($request->gst_option);
            $requestTaxNames     = collect($request->tax ?? [])
                ->map(function ($tax) {
                    $rawName = (string) ($tax['tax_name'] ?? ($tax['name'] ?? ''));
                    $clean   = preg_replace('/\s*\(.*$/', '', $rawName);
                    return strtoupper(trim((string) $clean));
                })
                ->filter()
                ->values()
                ->all();

            $taxIds = $this->resolveSalesTaxRateIds(
                (int) $branchIdToUse,
                $normalizedGstOption,
                $request->gst_tax_mode,
                $requestTaxNames
            );
            $taxJson = json_encode($taxIds);

            // Customer logic
            if (! is_numeric($request->customer_id) && ! empty($request->customer_id)) {
                $customer = User::create([
                    'name'       => $request->customer_id,
                    'phone'      => $request->customer_phone,
                    'role'       => 'customer',
                    'status'     => 1,
                    'branch_id'  => $branchIdToUse,
                    'created_by' => $userData->id,
                ]);

                UserDetail::create(['user_id' => $customer->id]);
                $customer_id = $customer->id;
            } elseif (is_numeric($request->customer_id)) {
                $customer_id = $request->customer_id;
            } else {
                $customer_id = User::where('role', 'customer')
                    ->where('name', 'Default Customer')
                    ->value('id');
            }

            // Payment status
            $payment_status = (! $isAnyQuotation && $request->payment_method !== 'pending') ? 'completed' : 'pending';
            $remainAmount   = $payment_status === 'completed' ? 0 : $request->total;

            // Determine if order should have approved_status (for staff-created sales)
            $approvedStatus = null;
            if ($userRole === 'staff' && ! $isAnyQuotation) {
                $approvedStatus = 'pending'; // Staff-created sales start as pending
            }
            if ($userRole === 'admin' || $userRole === 'sub-admin') {
                $approvedStatus = 'approved';
            } else {
                $approvedStatus = 'pending';
            }
            $remarks = $request->remarks ?? '';
            if ($isQuotation && !empty($request->quotation_name)) {
                $remarks = "Quotation Name: " . $request->quotation_name . "\n" . $remarks;
            }

            $preDiscountSubtotalStore = 0;
            if ($hasItems) {
                foreach ($items as $item) {
                    $itemPrice = $item['price'] ?? 0;
                    $itemQuantity = $item['quantity'] ?? 0;
                    $preDiscountSubtotalStore += ($itemPrice * $itemQuantity);
                }
            }
            $effectiveDiscountPercentStore = $request->discount ?? 0;
            if (($request->quotation_status ?? 'sales') === 'home_quotation' && $preDiscountSubtotalStore > 0) {
                $effectiveDiscountPercentStore = (($request->discount_amount ?? 0) / $preDiscountSubtotalStore) * 100;
            }

            // Create Order
            $order = Order::create([
                'order_number'     => $orderNumber,
                'user_id'          => $customer_id,
                'payment_method'   => $request->payment_method ?? 'pending',
                'shipping'         => $request->shipping ?? 0,
                'discount'         => $effectiveDiscountPercentStore,
                'discount_amount'  => $request->discount_amount ?? 0,
                'tax_id'           => $taxJson,
                'gst_option'       => $normalizedGstOption,
                'total_amount'     => $request->total,
                'remaining_amount' => $remainAmount,
                'payment_status'   => $payment_status,
                'sale_profit'      => $request->sale_profit ?? 0,
                'quotation_status' => $request->quotation_status ?? 'sales',
                'remarks'          => trim($remarks),
                'branch_id'        => $branchIdToUse,
                'created_by'       => $userData->id,
                'approved_status'  => $approvedStatus,
                'is_home_quotation' => $isHomeQuotation ? 1 : 0,
                'configuration_json' => null,
                'created_at'       => $request->order_date ? \Carbon\Carbon::parse($request->order_date) : \Carbon\Carbon::now('Asia/Kolkata'),
            ]);

            // Determine if stock should be deducted now
            // For staff: only deduct if approved_status is 'approved' (but it's pending at creation, so don't deduct)
            // For admin/sub-admin: deduct immediately
            $shouldDeductStock = ! $isAnyQuotation && ($userRole !== 'staff');

            // Items loop - only process if items are provided
            if ($request->has('items') && ! empty($request->items)) {
                foreach ($request->items as $item) {

                    $productId = $item['product_id'];
                    $product = null;

                    if (is_string($productId) && strpos($productId, 'custom_') === 0) {
                        $config = $item['config'] ?? [];

                        $productNameToUse = $item['name'] ?? ($config['quotationName'] ?? 'Custom Product');

                        $existingProductQuery = \App\Models\Product::where('name', $productNameToUse);
                        if (!empty($config['series_id'])) $existingProductQuery->where('category_id', $config['series_id']);
                        if (!empty($config['material'])) $existingProductQuery->where('frame_material', $config['material']);
                        if (!empty($config['moduleVal'])) $existingProductQuery->where('module', $config['moduleVal']);
                        if (!empty($config['socket'])) $existingProductQuery->where('socket', $config['socket']);
                        if (!empty($config['color'])) $existingProductQuery->where('frame_color', $config['color']);
                        $existingProduct = $existingProductQuery->first();

                        if ($existingProduct) {
                            $product = $existingProduct;
                        } else {
                            // Create a new product on the fly for custom configurations
                            $product = \App\Models\Product::create([
                                'name' => $productNameToUse,
                                'price' => $item['price'],
                                'quantity' => $item['quantity'], // default stock matches requested quantity for custom items
                                'category_id' => $config['series_id'] ?? null,
                                'status' => 1,
                                'created_by' => $userData->id ?? null,
                                'branch_id' => $branchIdToUse,
                                'frame_material' => $config['material'] ?? null,
                                'module' => $config['moduleVal'] ?? null,
                                'socket' => $config['socket'] ?? null,
                                'frame_color' => $config['color'] ?? null,
                                'config_discount_perc' => $config['discountPerc'] ?? 0,
                                'config_discount_amt' => $config['discountAmt'] ?? 0,
                                'configuration_json' => json_encode($config['configurationDetails'] ?? []),
                            ]);
                            
                            // Create initial inventory record
                            \App\Models\ProductInventory::create([
                                'product_id' => $product->id,
                                'initial_stock' => 0,
                                'current_stock' => $item['quantity'],
                                'branch_id' => $branchIdToUse,
                                'create_by' => $userData->id ?? null,
                                'type' => 'Custom Product Created',
                                'date' => now(),
                            ]);
                        }
                        $item['product_id'] = $product->id;
                        $productId = $product->id; // Update for OrderItem creation below
                    } else {
                        $product = Product::find($productId);
                    }

                    // ✅ Reduce stock ONLY for sales and only if should deduct
                    if ($shouldDeductStock) {
                        $product->quantity -= $item['quantity'];
                        $product->save();
                    }

                    $categoryId = isset($item['categoryId']) && is_numeric($item['categoryId']) ? $item['categoryId'] : 0;

                    OrderItem::create([
                        'order_id'     => $order->id,
                        'user_id'      => $customer_id,
                        'category_id'     => $categoryId,
                        'product_id'      => $item['product_id'],
                        'quantity'        => $item['quantity'],
                        'price'           => $item['price'],
                        'discount'        => $item['discount'] ?? 0,
                        'discount_amount' => $item['discount_amount'] ?? 0,
                        'profit_amt'      => $item['profit_amt'] ?? 0,
                        'is_wifi'         => $item['is_wifi'] ?? 0,
                        'wifi_price'      => $item['wifi_price'] ?? 0,
                        'total_amount' => (($item['price'] + ($item['profit_amt'] ?? 0) - ($item['discount_amount'] ?? 0)) * $item['quantity']) + (isset($item['is_wifi']) && $item['is_wifi'] ? ($item['wifi_price'] ?? 1275) : 0),
                        'branch_id'    => $branchIdToUse,
                        'created_by'   => $userData->id,
                        'conf_switches_6a'      => $item['config']['switches_6a'] ?? null,
                        'conf_switches_16a'     => $item['config']['switches_16a'] ?? null,
                        'conf_switch_2way'      => $item['config']['switch_2way'] ?? null,
                        'conf_switches_heavy'   => $item['config']['switches_heavy'] ?? null,
                        'conf_switches_curtain' => $item['config']['switches_curtain'] ?? null,
                        'conf_switch_dimmer_2'  => $item['config']['switch_dimmer_2'] ?? null,
                        'conf_socket_6a'        => $item['config']['socket_6a'] ?? null,
                        'conf_socket_16a'       => $item['config']['socket_16a'] ?? null,
                        'conf_fan_reg'          => $item['config']['fan_reg'] ?? null,
                        'conf_door_bell'        => $item['config']['door_bell'] ?? null,
                        'conf_scene_ctrl'       => $item['config']['scene_ctrl'] ?? null,
                        'conf_panel_color'      => $item['config']['panel_color'] ?? null,
                        'conf_frame_color'      => $item['config']['frame_color'] ?? null,
                        'conf_icon_color'       => $item['config']['icon_color'] ?? null,
                        'conf_door_lock'        => $item['config']['door_lock'] ?? null,
                        'conf_room'             => $item['config']['room'] ?? null,
                        'conf_location_in_room' => $item['config']['location_in_room'] ?? null,
                        'conf_custom_icon'      => $item['config']['custom_icon'] ?? null,
                        'conf_technology'       => $item['config']['technology'] ?? null,
                        'conf_curtain_motor'    => $item['config']['curtain_motor'] ?? null,
                        'conf_curtain_type'     => $item['config']['curtain_type'] ?? null,
                        'conf_curtain_capacity' => $item['config']['curtain_capacity'] ?? null,
                        'conf_curtain_track_type'=> $item['config']['curtain_track_type'] ?? null,
                        'conf_track_size'       => $item['config']['track_size'] ?? null,
                    ]);

                    // ✅ Inventory log ONLY for sales and only if stock was deducted
                    if ($shouldDeductStock) {
                        $lastInventory = ProductInventory::where('product_id', $product->id)->latest()->first();

                        ProductInventory::create([
                            'product_id'    => $product->id,
                            'initial_stock' => $lastInventory?->current_stock ?? ($product->quantity + $item['quantity']),
                            'current_stock' => $product->quantity,
                            'branch_id'     => $branchIdToUse,
                            'create_by'     => $userData->id,
                            'type'          => 'Sale',
                            'date'          => now(),
                        ]);
                    }
                }
            }

            // ✅ Insert labour items if any
            if ($request->has('labour_items') && ! empty($request->labour_items)) {
                foreach ($request->labour_items as $labourItem) {
                    Sales_Labour_Items::create([
                        'order_id'       => $order->id,
                        'user_id'        => $userData->id,
                        'labour_item_id' => $labourItem['labour_item_id'],
                        'qty'            => $labourItem['qty'],
                        'price'          => $labourItem['price'],
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ]);
                }
            }

            // ✅ Payment entry ONLY for sales
            if (! $isQuotation && $request->payment_method !== 'pending') {
                PaymentStore::create([
                    'user_id'        => $customer_id,
                    'order_id'       => $order->id,
                    'payment_amount' => $request->total,
                    'payment_date'   => now(),
                    'payment_method' => $request->payment_method,
                    'payment_type'   => 'full',
                    'created_at'     => now(),
                ]);
            }

            // ✅ Insert Configuration details if provided
            if ($request->has('configuration_details') && !empty($request->configuration_details)) {
                $configData = array_merge(
                    ['order_id' => $order->id],
                    $request->configuration_details
                );
                QuotationConfiguration::create($configData);
            }

            DB::commit();

            return response()->json([
                'status'   => true,
                'message'  => 'Order processed successfully',
                'order_id' => $order->id,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e);

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function get_orders(Request $request)
    {
        $user = Auth::guard('api')->user();

        if (! $user) {
            return response()->json([
                'status'  => false,
                'message' => 'Unauthenticated access',
            ], 401);
        }

        $userId = $user->id;
        $role   = $user->role;

        // ✅ Prefer request input over route param
        $selectedSubAdminID = $request->input('selectedSubAdminId');
                                           // print_r();die;
                                           // dd($selectedSubAdminID);
                                           // ✅ Build the query
        $query = Order::select('orders.*') // 👈 ensure created_by is included
            ->with([
                'user:id,name,phone',
                'orderItems:id,order_id',
                'creator:id,name,role',
            ])
            ->where('isDeleted', 0)

        // ✅ COUNT payments (for buttons / permissions)
            ->withCount([
                'payments as has_payment' => function ($q) {
                    $q->where('isDeleted', 0);
                },
            ])

        // ✅ SUM payments (for remaining / extra paid)
            ->withSum([
                'payments as total_paid' => function ($q) {
                    $q->where('isDeleted', 0);
                },
            ], 'payment_amount');

        if ($role === 'sub-admin') {
            $query->where('branch_id', $userId);
        } elseif ($role === 'admin' && $selectedSubAdminID) {
            $query->where('branch_id', $selectedSubAdminID);
        } elseif ($role === 'staff') {
            $query->where('created_by', $userId);
        } else {
            $query->where('branch_id', $userId);
        }

        if ($request->filled('customer_id')) {
            $query->where('user_id', $request->customer_id);
        }

        // ✅ Apply date filter
        $this->applyOrderDateFilters($query, $request);


        // ✅ Apply sorting
        $query->orderBy('id', 'desc');

        // ✅ Now get the results
        $get_orders = $query->get();

        foreach ($get_orders as $order) {

            if ($order->created_by == 1) {
                // Super Admin case
                $order->biller = 'Admin';
            } else {
                // Creator exists
                $order->biller = $order->creator->name ?? 'N/A';
            }
        }

        $get_orders->transform(function ($order) {

            $orderTotal = (float) ($order->total_amount ?? 0);
            $totalPaid  = (float) ($order->total_paid ?? 0);

            // ✅ Remaining
            $remaining = max(0, $orderTotal - $totalPaid);

            // ✅ Extra Paid
            $extraPaid = max(0, $totalPaid - $orderTotal);

            $order->remaining_amount = $remaining;
            $order->extra_paid       = $extraPaid;

            return $order;
        });


        if ($role === 'staff') {
            $userId = $user->branch_id;
        }
        // ✅ Currency settings
        $settings         = DB::table('settings')->where('branch_id', $userId)->first();
        $currencySymbol   = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        // $get_orders->transform(function ($order) {
        //     $order->created_date    = $order->created_at ? $order->created_at->format('Y-m-d') : null;
        //     $order->invoice_pdf_url = url("/sales/invoice/pdf/" . $order->id);
        //     return $order;
        // });

        $get_orders->transform(function ($order) {
            // Convert UTC timestamp to IST and format (Date Only)
            $order->created_date = $order->created_at
                ? $order->created_at->format('d-M-Y')
                : null;

            $order->invoice_pdf_url = url("/sales/invoice/pdf/" . $order->id);
            return $order;
        });

        return response()->json([
            'status'            => true,
            'message'           => 'Orders fetched successfully',
            'currency_symbol'   => $currencySymbol,
            'currency_position' => $currencyPosition,
            'data'              => $get_orders,
        ]);
    }

    public function getAllCustomers(Request $request)
    {
        $user = Auth::guard('api')->user();

        if (! $user) {
            return response()->json([
                'status'  => false,
                'message' => 'Unauthenticated access',
            ], 401);
        }

        $role = $user->role;

        if ($role === 'sub-admin') {
            $branchId = $user->id;
        } elseif ($role === 'admin' && $request->filled('selectedSubAdminId')) {
            $branchId = $request->input('selectedSubAdminId');
        } elseif ($role === 'staff' && ! empty($user->branch_id)) {
            $branchId = $user->branch_id;
        } else {
            $branchId = $user->id;
        }

        $customers = User::select('id', 'name')
            ->where('role', 'customer')
            ->where('isDeleted', 0)
            ->where('branch_id', $branchId)
            ->orderBy('name')
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $customers,
        ]);
    }

    public function get_salse_detail(Request $request)
    {}

    public function getsalseById($id, Request $request)
    {

        $authUser = Auth::guard('api')->user();
        // $subAdminId = session('selectedSubAdminId') ?? $authUser->id;
        $selectedSubAdminID = $request->input('selectedSubAdminId');

        $sales = Order::with(['order_items.product.category', 'user'])->find($id);

        if (! $sales) {
            return response()->json(['status' => false, 'error' => 'Sale not found'], 404);
        }
        $paidAmount = PaymentStore::where('order_id', $sales->id)
            ->where('isDeleted', 0)
            ->sum('payment_amount');
        // dd($paidAmount);

        // ✅ Pending amount comes directly from orders table
        $pendingAmount = $sales->remaining_amount ?? 0;

        // Try multiple fallbacks for companyInfo
        $companyInfo = null;

        // First try: selectedSubAdminID from request
        if ($selectedSubAdminID) {
            $companyInfo = Setting::where('branch_id', $selectedSubAdminID)->first();
        }

        // Second try: sales branch_id
        if (! $companyInfo && $sales->branch_id) {
            $companyInfo = Setting::where('branch_id', $sales->branch_id)->first();
        }

        // Third try: user's branch_id or id
        if (! $companyInfo) {
            if ($authUser->branch_id) {
                $companyInfo = Setting::where('branch_id', $authUser->branch_id)->first();
            } elseif ($authUser->id) {
                $companyInfo = Setting::where('branch_id', $authUser->id)->first();
            }
        }

        $taxIds = json_decode($sales->tax_id, true) ?? [];

        // Fetch labour items directly from sales_labour_items table
        $labourItems = Sales_Labour_Items::where('order_id', $id)
            ->with('labourItem')
            ->get();

        // Calculate tax details
        $taxDetails     = [];
        $totalTaxAmount = 0;

        // Calculate subtotal from order items
        $subtotal = 0;
        foreach ($sales->order_items as $item) {
            $subtotal += $item->price * $item->quantity;
        }

        // Add labour items cost to subtotal
        $labourCost = 0;
        if ($labourItems && $labourItems->isNotEmpty()) {
            foreach ($labourItems as $labourItem) {
                $labourCost += ($labourItem->qty ?? 0) * ($labourItem->price ?? 0);
            }
        }
        $subtotal += $labourCost;

        // Only calculate taxes if GST is enabled
        if ($sales->gst_option === 'with_gst') {
            $taxRates = TaxRate::whereIn('id', $taxIds)
                ->where('isDeleted', 0)
                ->where('status', 'active')
                ->get(['id', 'tax_name', 'tax_rate']);

            // Apply discount
            $discountAmount = $subtotal * ($sales->discount / 100);
            $taxableAmount  = $subtotal - $discountAmount;

            // Calculate tax amounts
            foreach ($taxRates as $tax) {
                $taxAmount     = $taxableAmount * ($tax->tax_rate / 100);
                $taxDetails[]  = [
                    'name'   => $tax->tax_name,
                    'rate'   => $tax->tax_rate,
                    'amount' => $taxAmount,
                ];
                $totalTaxAmount += $taxAmount;
            }
        }
        // ✅ Format created_at to "2025-10-29 11:46 AM" (IST)
        $formattedCreatedAt = $sales->created_at
            ? $sales->created_at->format('Y-m-d h:i A')
            : null;
        // Fetch order items with product & include date
        $orderItems = OrderItem::where('order_id', $id)
            ->with('product.category', 'product.shape', 'product.watt', 'product.bodyColor', 'product.powerConnector', 'product.surge', 'product.temparature', 'product.size', 'product.quantityType')
            ->get()
            ->map(function ($item) {
                return [
                    'id'                 => $item->id,
                    'product'            => $item->product,
                    'quantity'           => $item->quantity,
                    'delivered_quantity' => $item->delivered_quantity,
                    'price'              => $item->price,
                    // 'date'     => $item->created_at, // or your own date column
                    // Add more fields as needed
                    'date'               => $item->created_at
                        ? $item->created_at->timezone('Asia/Kolkata')->format('Y-m-d h:i A')
                        : null,
                ];
            });

        // ✅ Decide thank-you message based on quotation_status
        if ($sales->quotation_status === 'quotation') {
            $enableThankYou  = $companyInfo ? ($companyInfo->enable_quotation_thank_you ?? 0) : 0;
            $thankYouMessage = $companyInfo ? ($companyInfo->quotation_thank_you_message ?? '') : '';
            $thankYouType    = 'quotation';
        } else {
            $enableThankYou  = $companyInfo ? ($companyInfo->enable_sales_thank_you ?? 0) : 0;
            $thankYouMessage = $companyInfo ? ($companyInfo->sales_thank_you_message ?? '') : '';
            $thankYouType    = 'sales';
        }

        return response()->json([
            'status'                    => true,
            'sales'                     => [
                 ...$sales->toArray(),
                'created_at'        => $formattedCreatedAt,
                'user_name'         => $sales->user->name ?? 'walk-in-customer',
                'user_phone'        => $sales->user->phone ?? 'N/A',
                'user_gst'          => $sales->user->gst_number ?? 'N/A',
                'user_pan'          => $sales->user->pan_number ?? 'N/A',
                'quotation_status ' => $sales->quotation_status ?? 'N/A',
                'taxes'             => $taxDetails,
                'paid_amount'       => $paidAmount,
                'pending_amount'    => $pendingAmount,
                'gst_option'        => $sales->gst_option, // Add gst_option to the response
                'total_tax_amount'  => $totalTaxAmount,    // Add total tax amount
            ],
            'order_items'               => $orderItems,
            'quotation_configuration'   => \App\Models\QuotationConfiguration::where('order_id', $sales->id)->first(),
            'labour_items'              => $labourItems && $labourItems->isNotEmpty() ? $labourItems->map(function ($item) {
                return [
                    'id'             => $item->id,
                    'order_id'       => $item->order_id,
                    'user_id'        => $item->user_id,
                    'labour_item_id' => $item->labour_item_id,
                    'qty'            => $item->qty ?? 0,
                    'price'          => $item->price ?? 0,
                    'labourItem'     => $item->labourItem ? [
                        'id'        => $item->labourItem->id,
                        'item_name' => $item->labourItem->item_name ?? 'Labour Item',
                        'price'     => $item->labourItem->price ?? 0,
                    ] : null,
                    'created_at'     => $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : null,
                    'updated_at'     => $item->updated_at ? $item->updated_at->format('Y-m-d H:i:s') : null,
                ];
            })->toArray() : [],
            'company_info'              => $companyInfo ? [
                'id'                => $companyInfo->id,
                'name'              => $companyInfo->name ?? 'DGT',
                'email'             => $companyInfo->email ?? '',
                'phone'             => $companyInfo->phone ?? '',
                'address'           => $companyInfo->address ?? '',
                'currency_symbol'   => $companyInfo->currency_symbol ?? '₹',
                'currency_position' => $companyInfo->currency_position ?? 'left',
            ] : [
                'id'                => null,
                'name'              => 'DGT',
                'email'             => '',
                'phone'             => '',
                'address'           => '',
                'currency_symbol'   => '₹',
                'currency_position' => 'left',
            ],
            'settings'                  => $companyInfo, // Include settings for thank you message
            'currency_symbol'           => $companyInfo ? ($companyInfo->currency_symbol ?? '₹') : '₹',
            'currency_position'         => $companyInfo ? ($companyInfo->currency_position ?? 'left') : 'left',
                                                          // Thank you message data
            'thank_you_type'            => $thankYouType, // sales | quotation
            'invoice_thank_you_message' => $thankYouMessage,
            'enable_invoice_thank_you'  => $enableThankYou,

            'customer_name'             => $sales->user->name ?? 'Customer',
        ], 200);
    }

    public function delete($id)
    {
        // Find the order
        $order = Order::find($id);

        // If order not found, return error
        if (! $order) {
            return response()->json([
                'status' => false,
                'error'  => 'Order not found',
            ], 404);
        }

        // ❌ Prevent deletion if payment is pending (unless it's a quotation or home_quotation)
        if ($order->quotation_status !== 'quotation' && $order->quotation_status !== 'home_quotation') {
            if ($order->payment_status === 'pending') {
                return response()->json([
                    'status' => false,
                    'error'  => 'This order cannot be deleted because its payment status is pending.',
                ], 400);
            }
        }
        // Soft delete: set isDeleted = 1
        $order->isDeleted = 1;
        $order->save();

        // Soft delete related order items
        OrderItem::where('order_id', $order->id)->update(['isDeleted' => 1]);

        $message = 'Order deleted successfully.';
        if ($order->quotation_status === 'home_quotation') {
            $message = 'Home Automation deleted successfully.';
        } elseif ($order->quotation_status === 'quotation') {
            $message = 'Quotation deleted successfully.';
        }

        return response()->json([
            'status'  => true,
            'message' => $message,
        ]);
    }

    public function updateApprovalStatus($id, Request $request)
    {
        $user = Auth::guard('api')->user();

        if (! $user || $user->role !== 'admin') {
            return response()->json([
                'status'  => false,
                'message' => 'Unauthorized. Only admin can update approval status.',
            ], 403);
        }

        $order = Order::find($id);

        if (! $order) {
            return response()->json([
                'status'  => false,
                'message' => 'Order not found',
            ], 404);
        }

        // Prevent changing status if already approved or rejected
        $currentStatus = $order->approved_status ?? 'pending';
        if ($currentStatus === 'approved' || $currentStatus === 'rejected') {
            return response()->json([
                'status'  => false,
                'message' => 'Approval status cannot be changed once it is approved or rejected.',
            ], 400);
        }

        $validated = $request->validate([
            'approved_status' => 'required|in:pending,approved,rejected',
            'remarks'         => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            $oldStatus = $order->approved_status ?? 'pending';
            $newStatus = $validated['approved_status'];

            $order->approved_status = $newStatus;
            if ($request->has('remarks')) {
                $order->remarks = $validated['remarks'];
            }
            $order->save();

            // ✅ Deduct stock when admin approves a staff-created sale
            // Check if order was created by staff and is being approved
            $orderCreator   = User::find($order->created_by);
            $isStaffCreated = $orderCreator && ($orderCreator->role === 'staff');

            if ($isStaffCreated && $newStatus === 'approved' && $oldStatus !== 'approved') {
                // Only deduct stock if converting from pending/rejected to approved
                // and if it's a sale (not quotation)
                if ($order->quotation_status !== 'quotation') {
                    $orderItems = OrderItem::where('order_id', $order->id)->get();

                    foreach ($orderItems as $item) {
                        $product = Product::find($item->product_id);
                        if (! $product) {
                            continue;
                        }

                        // Check stock availability
                        if ($product->quantity < $item->quantity) {
                            DB::rollBack();
                            $productName = trim((string) ($product->name ?? ''));
                            if ($productName === '') {
                                $productName = "Product ID {$item->product_id}";
                            }

                            return response()->json([
                                'status'  => false,
                                'message' => "Stock not available for Product {$productName}. Available qty: {$product->quantity}, required qty: {$item->quantity}.",
                            ], 400);
                        }

                        // Reduce product stock
                        $product->quantity -= $item->quantity;
                        $product->save();

                        // Get last inventory record
                        $lastInventory = ProductInventory::where('product_id', $product->id)->latest()->first();

                        // Insert inventory log
                        ProductInventory::create([
                            'product_id'    => $product->id,
                            'initial_stock' => $lastInventory?->current_stock ?? ($product->quantity + $item->quantity),
                            'current_stock' => $product->quantity,
                            'branch_id'     => $order->branch_id,
                            'create_by'     => $user->id,
                            'type'          => 'Sale',
                            'date'          => now(),
                        ]);
                    }
                }
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Approval status updated successfully',
                'data'    => [
                    'order_id'        => $order->id,
                    'approved_status' => $order->approved_status,
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e);

            return response()->json([
                'status'  => false,
                'message' => 'Failed to update approval status: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update_sale(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'update_id'      => 'required|exists:orders,id',
            'customer_id'    => 'required',
            'customer_phone' => 'nullable|string',
            'product_ids'    => 'required|array',
            'product_ids.*'  => [
                function ($attribute, $value, $fail) {
                    if (is_string($value) && strpos($value, 'custom_') === 0) {
                        return; // Allow custom products
                    }
                    if (!\App\Models\Product::where('id', $value)->exists()) {
                        $fail("The selected $attribute is invalid.");
                    }
                },
            ],
            'quantities'     => 'required|array',
            'quantities.*'   => 'numeric|min:0',
            'prices'         => 'nullable|array',
            'prices.*'       => 'numeric|min:0',
            'discount'       => 'numeric|min:0|max:100',
            'gst_option'     => 'nullable|string|in:with,without,with_gst,without_gst',
            'gst_tax_mode'   => 'nullable|string|in:in_state,out_state',
            // 'payment_method' => 'required|in:cash,debit,scan',
            // 'status' => 'required|in:completed,pending,failed',
            'grand_total'    => 'required|numeric|min:0',
            'sale_profit'    => 'nullable|numeric|min:0',
            'profit_amts'    => 'nullable|array',
            'remarks'        => 'nullable|string|max:500',
            'order_date'     => 'nullable|date',
            // Add validation for labour items
            // 'labour_items'   => 'nullable|array',
            // 'labour_items.*.labour_item_id' => 'required|integer|exists:labour_items,id',
            // 'labour_items.*.qty' => 'required|integer|min:1',
            // 'labour_items.*.price' => 'required|numeric|min:0',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors'  => $validator->errors(),
            ], 422);
        }
        // dd($request->all());
        try {
            DB::beginTransaction();

            
            $userData = Auth::guard('api')->user();
            $userRole = $userData->role;
            if ($userRole == 'staff') {
                $branchIdToUse = $userData->branch_id;
            } elseif (! empty($request->selectedSubAdminId) && $userRole == 'admin') {
                $branchIdToUse = $request->selectedSubAdminId ?? null;
            } else {
                $branchIdToUse = $userData->id;
            }

            // --- Multi-Product Configurator Custom Products Interception ---
            $updatedProductIds = [];
            $updatedQuantities = [];
            $updatedPrices = [];
            $updatedProfitAmts = [];
            $updatedDiscounts = [];
            $updatedDiscountAmts = [];
            
            if ($request->has('product_ids') && is_array($request->product_ids)) {
                foreach ($request->product_ids as $idx => $productId) {
                    $discountPerc = $request->item_discounts[$productId] ?? 0;
                    $discountAmt = $request->item_discount_amounts[$productId] ?? 0;

                    if (is_string($productId) && strpos($productId, 'custom_') === 0) {
                        $config = $request->configuration_details[$productId] ?? [];
                        
                        // Build the full product name the same way the frontend does
                        $quotationName = isset($config['quotationName']) && strtolower(trim($config['quotationName'])) !== 'custom product' ? trim($config['quotationName']) : '';
                        $series = $config['series'] ?? '';
                        $formattedSeries = trim(preg_replace('/\s*Series\s*/i', '', $series));
                        $material = $config['material'] ?? '';
                        $moduleVal = $config['moduleVal'] ?? '';
                        $childModule = $config['childModule'] ?? '';
                        $nameParts = array_filter([$quotationName, $formattedSeries, $material, $moduleVal, $childModule]);
                        $productNameToUse = !empty($nameParts) ? implode(' ', $nameParts) : 'Custom Product';

                        $existingProductQuery = \App\Models\Product::where('name', $productNameToUse);
                        if (!empty($config['series_id'])) $existingProductQuery->where('category_id', $config['series_id']);
                        if (!empty($config['material'])) $existingProductQuery->where('frame_material', $config['material']);
                        if (!empty($config['moduleVal'])) $existingProductQuery->where('module', $config['moduleVal']);
                        if (!empty($config['socket'])) $existingProductQuery->where('socket', $config['socket']);
                        if (!empty($config['color'])) $existingProductQuery->where('frame_color', $config['color']);
                        $existingProduct = $existingProductQuery->first();

                        $qty = $request->quantities[$productId] ?? 1;
                        $price = $request->prices[$productId] ?? 0;
                        $profitAmt = $request->profit_amts[$productId] ?? 0;

                        if ($existingProduct) {
                            $newProductId = $existingProduct->id;
                        } else {
                            $newProduct = \App\Models\Product::create([
                                'name' => $productNameToUse,
                                'price' => $price,
                                'quantity' => $qty, // default stock
                                'category_id' => $config['series_id'] ?? null,
                                'status' => 1,
                                'created_by' => $userData->id ?? null,
                                'branch_id' => $branchIdToUse,
                                'frame_material' => $config['material'] ?? null,
                                'module' => $config['moduleVal'] ?? null,
                                'socket' => $config['socket'] ?? null,
                                'frame_color' => $config['color'] ?? null,
                                'config_discount_perc' => $config['discountPerc'] ?? 0,
                                'config_discount_amt' => $config['discountAmt'] ?? 0,
                                'configuration_json' => json_encode($config),
                            ]);
                            $newProductId = $newProduct->id;

                            // Create initial inventory record
                            \App\Models\ProductInventory::create([
                                'product_id' => $newProductId,
                                'initial_stock' => 0,
                                'current_stock' => $qty,
                                'branch_id' => $branchIdToUse,
                                'create_by' => $userData->id ?? null,
                                'type' => 'Custom Product Created',
                                'date' => now(),
                            ]);
                        }
                        
                        $updatedProductIds[] = $newProductId;
                        $updatedQuantities[$newProductId] = $qty;
                        $updatedPrices[$newProductId] = $price;
                        $updatedProfitAmts[$newProductId] = $profitAmt;
                        $updatedDiscounts[$newProductId] = $discountPerc;
                        $updatedDiscountAmts[$newProductId] = $discountAmt;
                        $updatedConfigs[$newProductId] = $config;
                    } else {
                        $updatedProductIds[] = $productId;
                        $updatedQuantities[$productId] = $request->quantities[$productId] ?? 1;
                        $updatedPrices[$productId] = $request->prices[$productId] ?? 0;
                        $updatedProfitAmts[$productId] = $request->profit_amts[$productId] ?? 0;
                        $updatedDiscounts[$productId] = $discountPerc;
                        $updatedDiscountAmts[$productId] = $discountAmt;
                        
                        $config = $request->configuration_details[$productId] ?? [];
                        $updatedConfigs[$productId] = $config;
                        
                        if (!empty($config)) {
                            $existingProductToUpdate = \App\Models\Product::find($productId);
                            if ($existingProductToUpdate) {
                                $productUpdates = [];
                                $qName = isset($config['quotationName']) && strtolower(trim($config['quotationName'])) !== 'custom product' ? trim($config['quotationName']) : '';
                                $ser = $config['series'] ?? '';
                                $formattedSer = trim(preg_replace('/\s*Series\s*/i', '', $ser));
                                $mat = $config['material'] ?? '';
                                $mod = $config['moduleVal'] ?? '';
                                $childMod = $config['childModule'] ?? '';
                                $nParts = array_filter([$qName, $formattedSer, $mat, $mod, $childMod]);
                                $newProdName = !empty($nParts) ? implode(' ', $nParts) : '';

                                if (!empty($newProdName)) {
                                    $productUpdates['name'] = $newProdName;
                                } elseif (isset($config['quotationName'])) {
                                    $productUpdates['name'] = $config['quotationName'];
                                }
                                if (isset($config['series_id'])) $productUpdates['category_id'] = $config['series_id'];
                                if (isset($config['material'])) $productUpdates['frame_material'] = $config['material'];
                                if (isset($config['moduleVal'])) $productUpdates['module'] = $config['moduleVal'];
                                if (isset($config['socket'])) $productUpdates['socket'] = $config['socket'];
                                if (isset($config['color'])) $productUpdates['frame_color'] = $config['color'];
                                $productUpdates['configuration_json'] = json_encode($config);
                                
                                $existingProductToUpdate->update($productUpdates);
                            }
                        }
                    }
                }
                
                // Replace request data with new mappings
                $request->merge([
                    'product_ids' => $updatedProductIds,
                    'quantities' => $updatedQuantities,
                    'prices' => $updatedPrices,
                    'profit_amts' => $updatedProfitAmts,
                    'item_discounts' => $updatedDiscounts,
                    'item_discount_amounts' => $updatedDiscountAmts,
                    'configuration_details' => $updatedConfigs
                ]);
            }
            // --- End Custom Products Interception ---

            $order = Order::findOrFail($request->update_id);

            // Fetch old order items
            $oldItems      = OrderItem::where('order_id', $order->id)->get();
            $oldQuantities = $oldItems->pluck('quantity', 'product_id')->toArray();
            $isQuotation   = ($request->quotation_status === 'quotation' || $request->quotation_status === 'home_quotation');
            $wasQuotation  = ($order->quotation_status === 'quotation' || $order->quotation_status === 'home_quotation');

            // If sale -> quotation, restore old deducted stock.
            if (! $wasQuotation && $isQuotation) {
                foreach ($oldQuantities as $oldProductId => $oldQty) {
                    if ($oldQty > 0) {
                        $oldProduct = Product::find($oldProductId);
                        if ($oldProduct) {
                            $oldProduct->increment('quantity', $oldQty);
                        }
                    }
                }
            }

            // If quotation -> sale, treat old quantities as zero because quotation doesn't deduct stock.
            if ($wasQuotation && ! $isQuotation) {
                $oldQuantities = [];
            }

            $allProductIds = collect($request->product_ids)
                ->merge(array_keys($oldQuantities))
                ->unique()
                ->values()
                ->all();
            $products = Product::whereIn('id', $allProductIds)->get();
            // dd($oldQuantities);
            // Calculate subtotal & adjust stock
            $subtotal = 0;
            $totalItemDiscountAmt = 0;
            $preDiscountSubtotal = 0;
            foreach ($request->product_ids as $productId) {
                $product = $products->firstWhere('id', $productId);
                if ($product) {
                    $quantity = $request->quantities[$productId] ?? 0;
                    $oldQty   = $oldQuantities[$productId] ?? 0;

                    $difference = $quantity - $oldQty;

                    // Skip stock validation and stock movement for quotations.
                    if (! $isQuotation) {
                        if ($difference > 0 && $product->quantity < $difference) {
                            DB::rollBack();
                            return response()->json([
                                'success' => false,
                                'message' => "Stock Quantity Exceeded. Only {$product->quantity} quantity are available for '{$product->name}'.",
                            ], 422);
                        }

                        if ($difference > 0) {
                            $product->decrement('quantity', $difference);
                        } elseif ($difference < 0) {
                            $product->increment('quantity', abs($difference));
                        }
                    }

                    // Use custom price if provided, otherwise use product price
                    $price = isset($request->prices[$productId]) && $request->prices[$productId] > 0
                        ? $request->prices[$productId]
                        : $product->price;

                    $profitAmt = $request->profit_amts[$productId] ?? 0;

                    $itemDiscountPerc = $request->item_discounts[$productId] ?? 0;
                    
                    if (isset($request->item_discount_amounts[$productId]) && is_numeric($request->item_discount_amounts[$productId])) {
                        $itemDiscountAmt = (float)$request->item_discount_amounts[$productId];
                    } else {
                        $itemDiscountAmt = $price * ($itemDiscountPerc / 100);
                    }
                    
                    $totalItemDiscountAmt += ($itemDiscountAmt * $quantity);
                    
                    $isWifi = !empty($request->is_wifi[$productId]) ? 1 : 0;
                    $wifiPrice = $isWifi ? ($request->wifi_prices[$productId] ?? 1275) : 0;
                    
                    $sellingPrice = $price + $profitAmt;
                    $finalPrice = $sellingPrice - $itemDiscountAmt;
                    $subtotal += ($finalPrice * $quantity) + $wifiPrice;
                    $preDiscountSubtotal += ($sellingPrice * $quantity) + $wifiPrice;
                }
            }

            // Restore stock for products removed from order only in sale -> sale edits.
            if (! $isQuotation && ! $wasQuotation) {
                foreach ($oldQuantities as $oldProductId => $oldQty) {
                    if (! in_array($oldProductId, $request->product_ids)) {
                        $p = Product::find($oldProductId);
                        if ($p) {
                            $p->increment('quantity', $oldQty);

                            // Log inventory for removal
                            $lastInv = ProductInventory::where('product_id', $oldProductId)->orderBy('id', 'desc')->first();
                            ProductInventory::create([
                                'product_id'    => $oldProductId,
                                'initial_stock' => $lastInv ? $lastInv->current_stock : $p->quantity,
                                'current_stock' => $p->quantity,
                                'branch_id'     => $order->branch_id,
                                'create_by'     => Auth::id(),
                                'type'          => 'Update Sale (Product Removed)',
                                'date'          => now(),
                            ]);
                        }
                    }
                }
            }

            $userData = Auth::guard('api')->user();
            $userRole = $userData->role;
            if ($userRole == 'staff') {
                $branchIdToUse = $userData->branch_id;
            } elseif (! empty($request->selectedSubAdminId) && $userRole == 'admin') {
                $branchIdToUse = $request->selectedSubAdminId ?? null;
            } else {
                $branchIdToUse = $userData->id;
            }
            // Tax & discount calculations
            $globalDiscountAmount = $request->has('discount_amount') ? $request->discount_amount : ($subtotal * ($request->discount / 100));
            $discountAmount = $totalItemDiscountAmt + $globalDiscountAmount;
            $taxableAmount  = $subtotal - $globalDiscountAmount;

            $totalTax = 0;
            $taxJson  = null;
            $normalizedGstOption = $this->normalizeSalesGstOption($request->gst_option);
            $requestTaxNames = collect($request->tax ?? [])
                ->map(function ($tax) {
                    $rawName = (string) ($tax['tax_name'] ?? ($tax['name'] ?? ''));
                    $clean   = preg_replace('/\s*\(.*$/', '', $rawName);
                    return strtoupper(trim((string) $clean));
                })
                ->filter()
                ->values()
                ->all();

            // ✅ Only calculate taxes if GST is enabled
            if ($normalizedGstOption === 'with_gst') {
                $taxIds = $this->resolveSalesTaxRateIds(
                    (int) $branchIdToUse,
                    $normalizedGstOption,
                    $request->gst_tax_mode,
                    $requestTaxNames
                );
                $taxRates = TaxRate::whereIn('id', $taxIds)->get();
                $taxJson = json_encode($taxIds);

                $totalTax = 0;
                foreach ($taxRates as $tax) {
                    $totalTax += $taxableAmount * ($tax->tax_rate / 100);
                }
            } else {
                $taxJson = json_encode([]);
            }

            // Add labour items cost to subtotal
            $labourCost = 0;
            if ($request->has('labour_items') && ! empty($request->labour_items)) {
                foreach ($request->labour_items as $labourItem) {
                    $labourCost += $labourItem['qty'] * $labourItem['price'];
                }
            }

            $subtotal += $labourCost;

            // Add shipping cost to grand total
            $shippingCost = $request->shipping ?? 0;
            $grandTotal   = $taxableAmount + $totalTax + $labourCost + $shippingCost;

            // ✅ Calculate total paid amount from payment_store
            $totalPaid = PaymentStore::where('order_id', $order->id)
                ->where('isDeleted', 0)
                ->sum('payment_amount');

            // ✅ Calculate remaining amount
            // $remainingAmount = max(0, $grandTotal - $totalPaid);

            // ✅ Handle overpayment WITHOUT DB column
            if ($totalPaid >= $grandTotal) {
                $remainingAmount = 0;
            } else {
                $remainingAmount = $grandTotal - $totalPaid;
            }

            // ✅ Payment status
            if ($remainingAmount == 0 && $totalPaid > 0) {
                $paymentStatus = 'completed';
            } elseif ($totalPaid > 0) {
                $paymentStatus = 'partially';
            } else {
                $paymentStatus = 'pending';
            }

            // ✅ Auto determine payment status
            if ($remainingAmount == 0 && $totalPaid > 0) {
                $paymentStatus = 'completed';
            } elseif ($totalPaid > 0 && $remainingAmount > 0) {
                $paymentStatus = 'partially';
            } else {
                $paymentStatus = 'pending';
            }

            // If you track payments, subtract paid_amount; if not, just set = grandTotal
            // $remainingAmount = $grandTotal;

            $effectiveDiscountPercent = $request->discount ?? 0;
            if (($request->quotation_status === 'home_quotation' || $request->is_home_quotation == 1) && $preDiscountSubtotal > 0) {
                $effectiveDiscountPercent = ($discountAmount / $preDiscountSubtotal) * 100;
            }

            // Update Order
            $order->update([
                'user_id'          => $request->customer_id,
                'user_phone'       => $request->customer_phone,
                'payment_method'   => $request->payment_method ?? $order->payment_method,
                'shipping'         => $shippingCost,
                'discount'         => $effectiveDiscountPercent,
                'discount_amount'  => $discountAmount,
                'gst_option'       => $normalizedGstOption,
                'tax_id'           => $taxJson,
                'tax_amount'       => $totalTax,
                'subtotal'         => $subtotal,
                'total_amount'     => $grandTotal,
                'remaining_amount' => $remainingAmount,
                'payment_status'   => $request->status ?? $paymentStatus,
                'sale_profit'      => $request->sale_profit ?? 0,
                                                                             // 'payment_status'   => $request->status ?? 'pending',
                'quotation_status' => $request->quotation_status ?? 'sales', // Add quotation_status
                'is_home_quotation'=> $request->has('is_home_quotation') ? $request->is_home_quotation : $order->is_home_quotation,

                'conf_switches_6a' => $request->order_configuration_details['switches_6a'] ?? null,
                'conf_switches_16a' => $request->order_configuration_details['switches_16a'] ?? null,
                'conf_switch_2way' => $request->order_configuration_details['switches_2way'] ?? null,
                'conf_switches_heavy' => $request->order_configuration_details['switches_heavy'] ?? null,
                'conf_switches_curtain' => $request->order_configuration_details['switches_curtain'] ?? null,
                'conf_switch_dimmer_2' => $request->order_configuration_details['switch_dimmer_2'] ?? null,
                'conf_socket_6a' => $request->order_configuration_details['socket_6a'] ?? null,
                'conf_socket_16a' => $request->order_configuration_details['socket_16a'] ?? null,
                'conf_fan_reg' => $request->order_configuration_details['fan_reg'] ?? null,
                'conf_door_bell' => $request->order_configuration_details['door_bell'] ?? null,
                'conf_scene_ctrl' => $request->order_configuration_details['scene_ctrl'] ?? null,
                'conf_panel_color' => $request->order_configuration_details['panel_color'] ?? null,
                'conf_frame_color' => $request->order_configuration_details['frame_color'] ?? null,
                'conf_door_lock' => $request->order_configuration_details['door_lock'] ?? null,
                'conf_room' => $request->order_configuration_details['room'] ?? null,
                'conf_location_in_room' => $request->order_configuration_details['location_in_room'] ?? null,
                'conf_custom_icon' => $request->order_configuration_details['custom_icon'] ?? null,
                'conf_technology' => $request->order_configuration_details['technology'] ?? null,

                'remarks'          => $request->remarks,                     // Add remarks field
                'created_at'       => $request->order_date ? \Carbon\Carbon::parse($request->order_date) : $order->created_at,
            ]);
            // dd($order);
            // Remove order items that are no longer in the order
            $requestedProductIds = $request->product_ids ?? [];
            OrderItem::where('order_id', $order->id)
                ->whereNotIn('product_id', $requestedProductIds)
                ->delete();

            // Remove old labour items
            Sales_Labour_Items::where('order_id', $order->id)->delete();

            // Update or insert order items
            foreach ($request->product_ids as $productId) {
                $product = $products->firstWhere('id', $productId);
                if ($product) {
                    $quantity = $request->quantities[$productId] ?? 0;
                    // Use custom price if provided, otherwise use product price
                    $price = isset($request->prices[$productId]) && $request->prices[$productId] > 0
                        ? $request->prices[$productId]
                        : $product->price;

                    $profitAmt = $request->profit_amts[$productId] ?? 0;
                    $itemDiscountPerc = $request->item_discounts[$productId] ?? 0;
                    
                    if (isset($request->item_discount_amounts[$productId]) && is_numeric($request->item_discount_amounts[$productId])) {
                        $itemDiscountAmt = (float)$request->item_discount_amounts[$productId];
                    } else {
                        $itemDiscountAmt = $price * ($itemDiscountPerc / 100);
                    }
                    
                    $isWifi = !empty($request->is_wifi[$productId]) ? 1 : 0;
                    $wifiPrice = $isWifi ? ($request->wifi_prices[$productId] ?? 1275) : 0;
                    
                    $sellingPrice = $price + $profitAmt;
                    $finalPrice = $sellingPrice - $itemDiscountAmt;
                    $total = ($sellingPrice * $quantity) + $wifiPrice; // Store total_amount without discount

                    $itemConfig = $request->configuration_details[$productId] ?? [];

                    OrderItem::updateOrCreate(
                        [
                            'order_id'   => $order->id,
                            'product_id' => $productId,
                        ],
                        [
                            'user_id'      => $order->user_id ?? null,
                            'category_id'  => $product->category_id ?? null,
                            'quantity'     => $quantity,
                            'price'        => $price,
                            'discount'     => $itemDiscountPerc,
                            'discount_amount' => $itemDiscountAmt,
                            'profit_amt'   => $profitAmt,
                            'total_amount' => $total,
                            'branch_id'    => $branchIdToUse,
                            'created_by'   => $userData->id,
                            
                            'is_wifi'      => $isWifi,
                            'wifi_price'   => $wifiPrice,
                            
                            'conf_switches_6a' => $itemConfig['switches_6a'] ?? null,
                            'conf_switches_16a' => $itemConfig['switches_16a'] ?? null,
                            'conf_switch_2way' => $itemConfig['switches_2way'] ?? null,
                            'conf_switches_heavy' => $itemConfig['switches_heavy'] ?? null,
                            'conf_switches_curtain' => $itemConfig['switches_curtain'] ?? null,
                            'conf_switch_dimmer_2' => $itemConfig['switch_dimmer_2'] ?? null,
                            'conf_socket_6a' => $itemConfig['socket_6a'] ?? null,
                            'conf_socket_16a' => $itemConfig['socket_16a'] ?? null,
                            'conf_fan_reg' => $itemConfig['fan_reg'] ?? null,
                            'conf_door_bell' => $itemConfig['door_bell'] ?? null,
                            'conf_scene_ctrl' => $itemConfig['scene_ctrl'] ?? null,
                            'conf_panel_color' => $itemConfig['panel_color'] ?? null,
                            'conf_frame_color' => $itemConfig['frame_color'] ?? null,
                            'conf_door_lock' => $itemConfig['door_lock'] ?? null,
                            'conf_room' => $itemConfig['room'] ?? null,
                            'conf_location_in_room' => $itemConfig['location_in_room'] ?? null,
                            'conf_custom_icon' => $itemConfig['custom_icon'] ?? null,
                            'conf_technology' => $itemConfig['technology'] ?? null,
                        ]
                    );

                    $lastInventory = ProductInventory::where('product_id', $productId)
                        ->orderBy('id', 'desc')
                        ->first();

                    ProductInventory::create([
                        'product_id'    => $productId,
                        'initial_stock' => $lastInventory ? $lastInventory->initial_stock : $product->quantity,
                        'current_stock' => $product->quantity, // already adjusted above
                        'branch_id'     => $order->branch_id,
                        'create_by'     => Auth::id(),
                        'type'          => 'Update Sale',
                        'date'          => now(),
                    ]);
                }
            }

            // Insert labour items if any
            if ($request->has('labour_items') && ! empty($request->labour_items)) {
                foreach ($request->labour_items as $labourItem) {
                    Sales_Labour_Items::create([
                        'order_id'       => $order->id,
                        'user_id'        => $userData->id,
                        'labour_item_id' => $labourItem['labour_item_id'],
                        'qty'            => $labourItem['qty'],
                        'price'          => $labourItem['price'],
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order updated successfully',
                'data'    => $order,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update order',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
    public function orderReport(Request $request)
    {
        $user = Auth::guard('api')->user();
        if (! $user) {
            return response()->json(['status' => false, 'message' => 'Unauthenticated access'], 401);
        }

        $userId   = $user->id;
        $role     = $user->role;
        $branchId = $user->branch_id;

        $effectiveBranchId = ($role === 'staff')
            ? $branchId
            : ($request->input('selectedSubAdminId') ?? $userId);

        $filter     = $request->query('filter');
        $month      = $request->query('month');
        $year       = $request->query('year');
        $customerId = $request->query('customer_id');
        $categoryId = $request->query('category_id');

        $query = OrderItem::with(['product.category', 'product.brand', 'order'])
            ->whereHas('order', function ($q) use ($filter, $month, $year, $customerId, $role, $effectiveBranchId, $userId) {
                $q->where('isDeleted', 0)
                    ->where('quotation_status', 'sales');

                // ✅ Role-based filtering
                if ($role === 'staff') {
                    $q->where('created_by', $userId);
                } else {
                    $q->where('branch_id', $effectiveBranchId);
                }

                // ✅ Date filters
                if ($filter) {
                    $today = Carbon::today();
                    switch ($filter) {
                        case 'this_week':
                            $q->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                            break;
                        case 'this_month':
                            $q->whereMonth('created_at', $today->month)->whereYear('created_at', $today->year);
                            break;
                        case 'last_6_months':
                            $q->whereBetween('created_at', [Carbon::now()->subMonths(6), Carbon::now()]);
                            break;
                        case 'this_year':
                            $q->whereYear('created_at', $today->year);
                            break;
                        case 'previous_year':
                            $q->whereYear('created_at', Carbon::now()->subYear()->year);
                            break;
                    }
                }

                // ✅ Month filter
                if ($month) {
                    $q->whereMonth('created_at', $month);
                }

                // ✅ Year filter
                if ($year) {
                    $q->whereYear('created_at', $year);
                }

                // ✅ Customer filter
                if ($customerId) {
                    $q->where('user_id', $customerId);
                }

            });

        // ✅ Category filter (via product relation)
        if ($categoryId) {
            $query->whereHas('product', function ($p) use ($categoryId) {
                $p->where('category_id', $categoryId);
            });
        }

        // $orderItems = $query->get()->map(function ($item) {
        //     $product    = $item->product;
        //     $soldQty    = $item->quantity;
        //     $soldAmount = $item->price * $soldQty;

        //     return [
        //         'id'          => $item->id,
        //         'product_id'  => $product->id,
        //         'name'        => $product->name,
        //         'SKU'         => $product->SKU,
        //         'category'    => $product->category->name ?? 'N/A',
        //         'brand'       => $product->brand->name ?? 'N/A',
        //         'sold_qty'    => $soldQty,
        //         'sold_amount' => number_format($soldAmount, 2),
        //         'image'       => 'storage/' . (json_decode($product->images)[0] ?? 'admin/assets/img/product/noimage.png'),
        //     ];
        // });
        $orderItems = $query->get()->map(function ($item) {
            $product    = $item->product;
            $soldQty    = $item->quantity;
            
            // Calculate actual sold amount matching add/update sale logic
            $basePrice = $item->price + $item->profit_amt - $item->discount_amount;
            $rowTotalBeforeGlobal = ($basePrice * $soldQty) + $item->wifi_price;
            
            // Apply global discount proportionally
            $discountPercent = $item->order->discount ?? 0;
            $globalDiscount = $rowTotalBeforeGlobal * ($discountPercent / 100);
            $soldAmount = $rowTotalBeforeGlobal - $globalDiscount;

            // Decode product images
            $decodedImages = json_decode($product->images, true);
            $firstImage    = $decodedImages[0] ?? null;
            $imagePath     = $firstImage ? 'storage/' . $firstImage : 'admin/assets/img/product/noimage.png';

            return [
                'id'          => $item->id,
                'product_id'  => $product->id,
                'name'        => $product->full_name,
                'SKU'         => $product->SKU,
                'category'    => $product->category->name ?? 'N/A',
                'brand'       => $product->brand->name ?? 'N/A',
                'sold_qty'    => $soldQty,
                'sold_amount' => number_format($soldAmount, 2),
                // Simple image path
                'image'       => $imagePath,
                // Uses accessor (returns full URLs)
                'image_url'   => $product->image_url,
            ];
        });
        return response()->json(['status' => true, 'data' => $orderItems]);
    }

    // public function orderReport(Request $request)
    // {
    //     $user = Auth::guard('api')->user();

    //     if (!$user) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Unauthenticated access',
    //         ], 401);
    //     }

    //     $userId  = $user->id;
    //     $role    = $user->role;
    //     $branchId = $user->branch_id;

    //     // ✅ Determine effective branch/sub-admin
    //     if ($role === 'staff') {
    //         $effectiveBranchId = $branchId; // staff belongs to branch_id
    //     } else {
    //         $effectiveBranchId = $request->input('selectedSubAdminId') ?? $userId;
    //     }

    //     // ✅ Fetch branch-specific settings
    //     $settings = DB::table('settings')
    //         ->where('branch_id', $effectiveBranchId)
    //         ->first();

    //     $currencySymbol   = $settings->currency_symbol ?? '₹';
    //     $currencyPosition = $settings->currency_position ?? 'left';

    //     $filter = $request->query('filter');

    //     // ✅ Main Query
    //     $orderItems = OrderItem::with(['product.category', 'product.brand', 'order'])
    //         ->whereHas('order', function ($query) use ($filter, $role, $effectiveBranchId, $userId) {
    //             $query->where('payment_status', 'completed')
    //                 ->where('isDeleted', 0);

    //             // ✅ Role-based filtering
    //             if ($role === 'staff') {
    //                 $query->where('created_by', $userId);
    //             } else {
    //                 $query->where('branch_id', $effectiveBranchId);
    //             }

    //             // ✅ Date range filters
    //             if ($filter) {
    //                 $today = Carbon::today();
    //                 switch ($filter) {
    //                     case 'this_week':
    //                         $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
    //                         break;
    //                     case 'this_month':
    //                         $query->whereMonth('created_at', $today->month)
    //                             ->whereYear('created_at', $today->year);
    //                         break;
    //                     case 'last_6_months':
    //                         $query->whereBetween('created_at', [Carbon::now()->subMonths(6), Carbon::now()]);
    //                         break;
    //                     case 'this_year':
    //                         $query->whereYear('created_at', $today->year);
    //                         break;
    //                     // case 'previous_year':
    //                     //     $query->whereYear('created_at', $today->subYear()->year);
    //                     //     break;
    //                     case 'previous_year':
    //                         $query->whereYear('created_at', Carbon::now()->subYear()->year);
    //                         break;
    //                 }
    //             }
    //         })
    //         ->select('id', 'product_id', 'quantity', 'price', 'order_id')
    //         ->get()
    //         ->map(function ($orderItem) use ($currencySymbol, $currencyPosition) {
    //             $product = $orderItem->product;

    //             $soldQty    = $orderItem->quantity;
    //             $soldAmount = $orderItem->price * $soldQty;
    //             $created_at = optional($orderItem->order)->created_at;

    //             $imageList = json_decode($product->images);
    //             $imagePath = $imageList[0] ?? null;
    //             $imageUrl  = $imagePath ? 'storage/' . $imagePath : 'admin/assets/img/product/noimage.png';

    //             $formattedAmount     = number_format($soldAmount, 2);
    //             $soldAmountFormatted = $currencyPosition === 'left'
    //                 ? $currencySymbol . $formattedAmount
    //                 : $formattedAmount . $currencySymbol;

    //             return [
    //                 'id'          => $orderItem->id,
    //                 'product_id'  => $product->id,
    //                 'name'        => $product->name,
    //                 'SKU'         => $product->SKU,
    //                 'category'    => $product->category->name ?? 'N/A',
    //                 'brand'       => $product->brand->name ?? 'N/D',
    //                 'sold_amount' => $soldAmountFormatted,
    //                 'sold_qty'    => $soldQty,
    //                 'instock_qty' => $product->quantity,
    //                 'image'       => $imageUrl,
    //                 'image_url'   => $product->image_url,
    //                 'created_at'  => $created_at,
    //             ];
    //         });

    //     return response()->json([
    //         'status'           => true,
    //         'data'             => $orderItems,
    //         'currencySymbol'   => $currencySymbol,
    //         'currencyPosition' => $currencyPosition,
    //     ]);
    // }

    // public function getFilteredOrders(Request $request)
    // {
    //     $user = Auth::guard('api')->user();

    //     if (! $user) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Unauthenticated access',
    //         ], 401);
    //     }

    //     $role   = $user->role;
    //     $userId = $user->id;

    //     // If staff, use branch_id instead of own id
    //     if ($role === 'staff') {
    //         $branchId = $user->branch_id;
    //     } elseif ($role === 'admin' && $request->filled('selectedSubAdminId')) {
    //         $branchId = $request->query('selectedSubAdminId');
    //     } else {
    //         $branchId = $userId; // sub-admin or fallback
    //     }

    //     // ✅ Branch-specific settings
    //     $settings         = DB::table('settings')->where('branch_id', $branchId)->first();
    //     $currencySymbol   = $settings->currency_symbol ?? '₹';
    //     $currencyPosition = $settings->currency_position ?? 'left';

    //     try {
    //         $query = Order::with('user')
    //             ->withCount([
    //                 'payments as has_payment' => function ($q) {
    //                     $q->where('isDeleted', 0);
    //                 },
    //             ])
    //             ->where('isDeleted', 0);

    //         // ✅ Always filter by branch
    //         $query->where('branch_id', $branchId);

    //         // ✅ Filter by selected date (format: YYYY-MM-DD)
    //         if ($request->filled('date')) {
    //             $query->whereDate('created_at', $request->date);
    //         }

    //         // ✅ Apply sorting
    //         $orders = $query->orderBy('created_at', 'desc')->get();

    //         // ✅ Add formatted date
    //         $orders->transform(function ($order) {
    //             $order->created_date = optional($order->created_at)->format('Y-m-d');
    //             return $order;
    //         });

    //         return response()->json([
    //             'status'            => true,
    //             'data'              => $orders,
    //             'currency_symbol'   => $currencySymbol,
    //             'currency_position' => $currencyPosition,
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'status'            => false,
    //             'currency_symbol'   => $currencySymbol,
    //             'currency_position' => $currencyPosition,
    //             'message'           => 'Something went wrong',
    //             'error'             => $e->getMessage(),
    //         ], 500);
    //     }
    // }
    public function getFilteredOrders(Request $request)
    {
        $user = Auth::guard('api')->user();

        if (! $user) {
            return response()->json([
                'status'  => false,
                'message' => 'Unauthenticated access',
            ], 401);
        }

        $role   = $user->role;
        $userId = $user->id;

        // Decide branch / owner filter
        if ($role === 'staff') {
            // Staff: only orders they created
            $query = Order::with('user')
                ->withCount([
                    'payments as has_payment' => function ($q) {
                        $q->where('isDeleted', 0);
                    },
                ])
                ->where('isDeleted', 0)
                ->where('created_by', $userId); // ✅ staff-created orders only
        } else {
            // Admin / sub-admin: filter by branch
            $branchId = ($role === 'admin' && $request->filled('selectedSubAdminId'))
                ? $request->query('selectedSubAdminId')
                : $userId;

            $query = Order::with('user')
                ->withCount([
                    'payments as has_payment' => function ($q) {
                        $q->where('isDeleted', 0);
                    },
                ])
                ->where('isDeleted', 0)
                ->where('branch_id', $branchId);
        }

        $customerId = $request->input('customer_id', $request->input('customerId'));
        if (! empty($customerId)) {
            if (is_numeric($customerId)) {
                $query->where('user_id', (int) $customerId);
            } else {
                $query->whereHas('user', fn($q) => $q->where('name', $customerId));
            }
        }

        $this->applyOrderDateFilters($query, $request);

        try {
            $orders = $query->orderBy('created_at', 'desc')->get();

            // Add formatted date
            $orders->transform(function ($order) {
                $order->created_date = optional($order->created_at)->format('d-M-Y');
                return $order;
            });

            // Get branch-specific settings
            $settings         = DB::table('settings')->where('branch_id', $user->branch_id ?? $userId)->first();
            $currencySymbol   = $settings->currency_symbol ?? '₹';
            $currencyPosition = $settings->currency_position ?? 'left';

            return response()->json([
                'status'            => true,
                'data'              => $orders,
                'currency_symbol'   => $currencySymbol,
                'currency_position' => $currencyPosition,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'            => false,
                'message'           => 'Something went wrong',
                'error'             => $e->getMessage(),
                'currency_symbol'   => $currencySymbol ?? '₹',
                'currency_position' => $currencyPosition ?? 'left',
            ], 500);
        }
    }

    // public function getHistory1($order_id)
    // {
    //     $history = PaymentStore::where('order_id', $order_id)
    //         ->orderBy('created_at', 'desc')
    //         ->get();

    //     return response()->json([
    //         'status' => 'success',
    //         'data'   => $history,
    //     ]);
    // }

    public function getHistory1($order_id)
    {
        $history = PaymentStore::where('order_id', $order_id)
            ->orderBy('created_at', 'desc')
            ->get();

        $order = Order::findOrFail($order_id);

        $totalPaid = $history->sum('payment_amount');

        // ✅ Dynamic calculation (NO column)
        $extraPaid = max(0, $totalPaid - $order->total_amount);
        $remaining = max(0, $order->total_amount - $totalPaid);

        return response()->json([
            'status'  => 'success',
            'data'    => $history,
            'summary' => [
                'order_total' => $order->total_amount,
                'total_paid'  => $totalPaid,
                'extra_paid'  => $extraPaid,
                'remaining'   => $remaining,
            ],
        ]);
    }

    public function exportOrders(Request $request)
    {
        // $user = auth()->user();
        $user = Auth::guard('api')->user();

        if (! $user) {
            return response()->json([
                'status'  => false,
                'message' => 'Unauthenticated access',
            ], 401);
        }

        $userId = $user->id;
        $role   = $user->role;
        // $selectedSubAdminId = $request->query('selectedSubAdminId');
        // Sub-admin id (from dropdown or session fallback)
        $selectedSubAdminId = $request->query('selectedSubAdminId') ?? session('selectedSubAdminId') ?? $user->id;

        $settings         = DB::table('settings')->first();
        $currencySymbol   = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        try {
            $query = Order::with(['user:id,name,phone'])
                ->where('isDeleted', 0);
            // ->where('type', 'Sales');

            // 🔹 Year filter
            $this->applyOrderDateFilters($query, $request);

            // 🔹 Customer filter
            if ($request->filled('customerId')) {
                if (is_numeric($request->customerId)) {
                    $query->where('user_id', (int) $request->customerId);
                } else {
                    $query->whereHas('user', function ($q) use ($request) {
                        $q->where('name', $request->customerId);
                    });
                }
            }

            // 🔹 Role wise filter
            if ($role === 'sub-admin') {
                $query->where('branch_id', $userId);
            } elseif ($role === 'admin' && $selectedSubAdminId) {
                $query->where('branch_id', $selectedSubAdminId);
            } elseif ($role === 'staff') {
                $query->where('created_by', $userId);
            } else {
                $query->where('branch_id', $userId);
            }

            $orders = $query->orderBy('created_at', 'desc')->get();

            // Generate Excel same as before...
            $spreadsheet = new Spreadsheet();
            $sheet       = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'Order Number');
            $sheet->setCellValue('B1', 'Date');
            $sheet->setCellValue('C1', 'Customer Name');
            $sheet->setCellValue('D1', 'Total Amount');
            $sheet->setCellValue('E1', 'Remaining Amount');
            $sheet->setCellValue('F1', 'Payment Status');
            $sheet->setCellValue('G1', 'Payment Method');
            $sheet->getStyle('A1:G1')->getFont()->setBold(true);

            $row = 2;
            foreach ($orders as $order) {
                $sheet->setCellValue('A' . $row, $order->order_number ?? 'N/A');
                $sheet->setCellValue('B' . $row, $order->created_at->format('Y-m-d'));
                $sheet->setCellValue('C' . $row, $order->user->name ?? 'N/A');
                $sheet->setCellValue('D' . $row, $order->total_amount ?? 0);
                $sheet->setCellValue('E' . $row, $order->remaining_amount ?? 0);
                $sheet->setCellValue('F' . $row, $order->payment_status ?? 'N/A');
                $sheet->setCellValue('G' . $row, $order->payment_method ?? 'N/A');
                $row++;
            }

            // $writer   = new Xlsx($spreadsheet);
            // $fileName = 'Sales_' . date('Ymd_His') . '.xlsx';

            // return response()->streamDownload(function () use ($writer) {
            //     $writer->save('php://output');
            // }, $fileName, [
            //     'Content-Type'                  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            //     'Access-Control-Expose-Headers' => 'Content-Disposition',
            // ]);

            // Save to public storage
            $writer       = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $filename     = 'Sales_' . date('Ymd_His') . '.xlsx';
            $relativePath = 'exports/' . $filename;

            // Save temporary file
            $temp_file = tempnam(sys_get_temp_dir(), 'excel');
            $writer->save($temp_file);
            \Storage::disk('public')->put($relativePath, file_get_contents($temp_file));
            unlink($temp_file);

            // Generate public URL

            $fileUrl = asset(env('ImagePath') . 'storage/' . $relativePath);

            return response()->json([
                'status'    => true,
                'message'   => 'Sales Excel generated successfully.',
                'file_url'  => $fileUrl,
                'file_name' => $filename,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
    public function salse_invoice_pdf_download($id)
    {
        $view_id    = $id;
        $sales      = Order::find($view_id);
        $authUser   = Auth::guard('api')->user();
        $subAdminId = session('selectedSubAdminId') ?? $authUser->id;
        $setting    = Setting::where('branch_id', $subAdminId)->first();

        if (! $sales) {
            return response()->json([
                'status'  => false,
                'message' => 'Order not found.',
            ], 404);
        }

        // Fetch user data (order belongs to which user)
        $user = $sales->user_id ? User::find($sales->user_id) : null;

        // Helper for currency formatting
        $formatCurrency = function ($amount) use ($setting) {
            $amount = number_format($amount, 2);
            return $setting->currency_position === 'right'
                ? $amount . $setting->currency_symbol
                : $setting->currency_symbol . $amount;
        };

        // ✅ Subtotal
        $orderItems = OrderItem::where('order_id', $view_id)->get();
        $subtotal   = $orderItems->sum('total_amount');

        // ✅ Discount
        $discountPercent = $sales->discount ?? 0;
        $discountAmount  = ($discountPercent / 100) * $subtotal;
        $afterDiscount   = $subtotal - $discountAmount;

        // ✅ Tax calculation
        $taxDetails = [];
        if ($sales->gst_option === 'with_gst') {
            $taxIds = json_decode($sales->tax_id, true) ?? [];
            if (! empty($taxIds)) {
                $taxes = TaxRate::whereIn('id', $taxIds)->get();
                foreach ($taxes as $tax) {
                    $taxAmount    = ($tax->tax_rate / 100) * $afterDiscount;
                    $taxDetails[] = [
                        'name'             => $tax->tax_name,
                        'rate'             => $tax->tax_rate,
                        'amount'           => $taxAmount,
                        'formatted_amount' => $formatCurrency($taxAmount),
                    ];
                }
            }
        }

        // ✅ Final total
        $finalTotal = $afterDiscount + collect($taxDetails)->sum('amount');

        // ✅ Prepare formatted values
        $formattedSubtotal       = $formatCurrency($subtotal);
        $formattedDiscountAmount = $formatCurrency($discountAmount);
        $formattedAfterDiscount  = $formatCurrency($afterDiscount);
        $formattedFinalTotal     = $formatCurrency($finalTotal);

        // ✅ Prepare data for PDF view
        $pdfData = [
            'view_id'                   => $view_id,
            'sales'                     => $sales,
            'setting'                   => $setting,
            'orderItems'                => $orderItems,
            'salesItems'                => $orderItems,
            'customer'                  => [
                'name'    => $user->name ?? 'walk-in-customer',
                'email'   => $user->email ?? '',
                'phone'   => $user->phone ?? '',
                'address' => optional($user->userDetail)->address ?? 'arga',
            ],
            'user'                      => $user ? $user->toArray() : null,
            'subtotal'                  => $formattedSubtotal,
            'discountPercent'           => $discountPercent,
            'discountAmount'            => $formattedDiscountAmount,
            'afterDiscount'             => (float) $afterDiscount,
            'formattedAfterDiscount'    => $formattedAfterDiscount,
            'finalTotal'                => $formattedFinalTotal,
            'taxDetails1'               => $taxDetails,
            'invoice_thank_you_message' => $setting->invoice_thank_you_message ?? '',
            'enable_invoice_thank_you'  => $setting->enable_invoice_thank_you ?? 0,
        ];

        // ✅ Generate PDF
        $pdf = PDF::loadView('sales.salse-invoice-pdf', $pdfData);

        // ✅ Save PDF to storage (public folder)
        $fileName = 'invoice_' . $view_id . '.pdf';
        // $filePath = '/storage/app/public/sales-invoices/' . $fileName;

        // Ensure directory exists
        // if (!file_exists(storage_path('/storage/app/public/sales-invoices/'))) {
        //     mkdir(storage_path('/storage/app/public/sales-invoices/'), 0777, true);
        // }

        $relativePath = 'sales-invoices/' . $fileName;
        \Storage::disk('public')->put($relativePath, $pdf->output());

        // Public URL

        $fileUrl = asset(env('ImagePath') . 'storage/' . $relativePath);

        return response()->json([
            'status'    => true,
            'message'   => 'Sales Invoice PDF generated successfully.',
            'file_url'  => $fileUrl,
            'file_name' => $fileName,
        ]);
    }

    public function delivery_challan_pdf_download($id)
    {
        // Validate the ID parameter
        if (! is_numeric($id) || $id <= 0) {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid delivery challan ID.',
            ], 400);
        }

        $user = Auth::guard('api')->user();

        if (! $user) {
            return response()->json([
                'status'  => false,
                'message' => 'Unauthenticated access',
            ], 401);
        }

        $userId             = $user->id;
        $role               = $user->role;
        $userBranchId       = $user->branch_id;
        $selectedSubAdminId = $userId;

        // 🔹 Decide branch_id based on role
        if ($role === 'staff' && $userBranchId) {
            $branchIdToUse = $userBranchId;
        } elseif ($role === 'admin' && ! empty($selectedSubAdminId)) {
            $branchIdToUse = $selectedSubAdminId;
        } elseif ($role === 'sub-admin') {
            $branchIdToUse = $userId;
        } else {
            $branchIdToUse = $userId;
        }

        // 🔹 Get branch-specific setting
        $setting = Setting::where('branch_id', $branchIdToUse)->first();

        // 🔹 Load sales with order items + products
        $sales = Order::with(['order_items.product', 'deliveries'])->find($id);

        if (! $sales) {
            return response()->json([
                'status'  => false,
                'message' => 'Order not found.',
            ], 404);
        }

        // 🔹 Company info (branch-specific setting)
        $companyInfo = $setting;

        // 🔹 Get taxes (safely handle null/empty tax_id)
        $taxIds = ! empty($sales->tax_id) ? json_decode($sales->tax_id, true) : [];
        $taxes  = ! empty($taxIds)
            ? TaxRate::where('branch_id', $branchIdToUse)
            ->whereIn('id', $taxIds)
            ->where('isDeleted', 0)
            ->get()
            : collect();

        // 🔹 Order items & totals
        $orderItems  = OrderItem::where('order_id', $id)->get();
        $totalAmount = $orderItems->sum('total_amount');

        // 🔹 Get delivery information
        $deliveries = Delivery::where('order_id', $id)->with('product')->get();

        // 🔹 Group deliveries by product for easier display
        $deliverySummary = [];
        foreach ($deliveries as $delivery) {
            $productId = $delivery->product_id;
            if (! isset($deliverySummary[$productId])) {
                $deliverySummary[$productId] = [
                    'product_name'    => $delivery->product ? $delivery->product->name : 'N/A',
                    'total_delivered' => 0,
                    'deliveries'      => [],
                ];
            }
            $deliverySummary[$productId]['total_delivered'] += $delivery->delivered_quantity;
            $deliverySummary[$productId]['deliveries'][]     = $delivery;
        }

        $view_id = $id; // define view_id for blade
        $user    = $sales->user_id ? User::with('userDetail')->find($sales->user_id) : null;

        if ($user) {
            $sales->customer_role       = ucfirst($user->role ?? 'Customer');
            $sales->customer_name       = $user->name ?? 'Walk-in Customer';
            $sales->customer_email      = $user->email ?? '';
            $sales->customer_phone      = $user->phone ?? '';
            $sales->customer_address    = optional($user->userDetail)->address ?? '';
            $sales->customer_city       = optional($user->userDetail)->city ?? '';
            $sales->customer_country    = optional($user->userDetail)->country ?? '';
            $sales->customer_gst_number = $user->gst_number ?? '';
            $sales->customer_pan_number = $user->pan_number ?? '';
        } else {
            // default values if no user is linked
            $sales->customer_role       = 'Customer';
            $sales->customer_name       = 'Walk-in Customer';
            $sales->customer_email      = '';
            $sales->customer_phone      = '';
            $sales->customer_address    = '';
            $sales->customer_city       = '';
            $sales->customer_country    = '';
            $sales->customer_gst_number = '';
            $sales->customer_pan_number = '';
        }

        // Prepare data for view
        $pdfData = [
            'view_id'                    => $id,
            'sales'                      => $sales,
            'setting'                    => $setting,
            'orderItems'                 => $orderItems,
            'taxes'                      => $taxes,
            'totalAmount'                => $totalAmount,
            'companyInfo'                => $companyInfo,
            'currencySymbol'             => $setting->currency_symbol ?? '₹',
            'currencyPosition'           => $setting->currency_position ?? 'left',
            'deliveries'                 => $deliveries,
            'deliverySummary'            => $deliverySummary,
            'delivery_thank_you_message' => $setting->delivery_thank_you_message ?? '',
            'enable_delivery_thank_you'  => $setting->enable_delivery_thank_you ?? 0,
        ];

        // Generate PDF using the new dynamic view
        $pdf = PDF::loadView('sales.delivery-challan-pdf', $pdfData);
        $pdf->setPaper('A4');

        // Save PDF to storage
        $fileName     = 'delivery_challan_' . $id . '.pdf';
        $relativePath = 'delivery-challans/' . $fileName;

        \Storage::disk('public')->put($relativePath, $pdf->output());

        // Public URL
        $fileUrl = asset(env('ImagePath') . 'storage/' . $relativePath);

        return response()->json([
            'status'    => true,
            'message'   => 'Delivery Challan PDF generated successfully.',
            'file_url'  => $fileUrl,
            'file_name' => $fileName,
        ]);
    }

    // public function exportOrdersPDF(Request $request)
    // {
    //     // $user = auth()->user();
    //     $user = Auth::guard('api')->user();

    //     if (! $user) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Unauthenticated access',
    //         ], 401);
    //     }

    //     $userId = $user->id;
    //     $role   = $user->role;

    //     // Sub-admin id (from dropdown or session fallback)
    //     $selectedSubAdminId = $request->query('selectedSubAdminId') ?? session('selectedSubAdminId') ?? $user->id;

    //     // ✅ branch-wise setting
    //     $setting = Setting::where('branch_id', $selectedSubAdminId)->first();

    //     try {
    //         $query = Order::with(['user:id,name,phone'])
    //             ->where('isDeleted', 0);
    //         // ->where('type', 'Sales');

    //         // 🔹 Year filter
    //         if ($request->filled('year')) {
    //             $query->whereYear('created_at', $request->year);
    //         }

    //         // 🔹 Month filter
    //         if ($request->filled('month')) {
    //             $query->whereMonth('created_at', $request->month);
    //         }

    //         // 🔹 Exact Date filter (DD-MM-YYYY or YYYY-MM-DD)
    //         if ($request->filled('date')) {
    //             $inputDate = trim($request->date);
    //             if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $inputDate)) {
    //                 [$day, $month, $year] = explode('-', $inputDate);
    //                 $formattedDate        = "$year-$month-$day";
    //             } else {
    //                 $formattedDate = $inputDate;
    //             }
    //             $query->whereDate('created_at', $formattedDate);
    //         }

    //         // 🔹 Customer filter
    //         if ($request->filled('customerId')) {
    //             $query->whereHas('user', function ($q) use ($request) {
    //                 $q->where('name', $request->customerId);
    //             });
    //         }

    //         if ($role === 'sub-admin') {
    //             $query->where('branch_id', $userId);
    //         } elseif ($role === 'admin' && $selectedSubAdminId) {
    //             $query->where('branch_id', $selectedSubAdminId);
    //         } elseif ($role === 'staff') {
    //             $query->where('created_by', $userId);
    //         } else {
    //             $query->where('branch_id', $userId);
    //         }
    //         // dd( $selectedSubAdminId);

    //         $orders = $query->orderBy('created_at', 'desc')->get();

    //         // ✅ load PDF view
    //         $pdf = Pdf::loadView('sales.orders_pdf', [
    //             'orders'  => $orders,
    //             'setting' => $setting,
    //         ])->setPaper('A4', 'landscape');

    //         return $pdf->download('Sales_' . date('Ymd_His') . '.pdf');
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Something went wrong',
    //             'error'   => $e->getMessage(),
    //         ], 500);
    //     }
    // }
    public function exportOrdersPDF(Request $request)
    {
        $user = Auth::guard('api')->user();

        if (! $user) {
            return response()->json([
                'status'  => false,
                'message' => 'Unauthenticated access',
            ], 401);
        }

        $userId             = $user->id;
        $role               = $user->role;
        $userBranchId       = $user->branch_id;
        $selectedSubAdminId = $request->query('selectedSubAdminId') ?? $userId;

        // 🔹 Fetch branch-wise setting
        // $setting = Setting::where('branch_id', $selectedSubAdminId)->first();
        if ($role === 'staff' && $userBranchId) {
            $branchIdToUse = $userBranchId;
        } elseif ($role === 'admin' && ! empty($selectedSubAdminId)) {
            $branchIdToUse = $selectedSubAdminId;
        } elseif ($role === 'sub-admin') {
            $branchIdToUse = $userId;
        } else {
            $branchIdToUse = $userId;
        }

        // 🔹 Fetch settings branch-wise
        $setting = Setting::where('branch_id', $branchIdToUse)->first();

        try {
            $query = Order::with(['user:id,name,phone'])
                ->where('isDeleted', 0);

            // 🔹 Apply filters
            $this->applyOrderDateFilters($query, $request);
            if ($request->filled('customerId')) {
                if (is_numeric($request->customerId)) {
                    $query->where('user_id', (int) $request->customerId);
                } else {
                    $query->whereHas('user', fn($q) => $q->where('name', $request->customerId));
                }
            }

            // 🔹 Role-based branch filtering
            if ($role === 'sub-admin') {
                $query->where('branch_id', $userId);
            } elseif ($role === 'admin' && $selectedSubAdminId) {
                $query->where('branch_id', $selectedSubAdminId);
            } elseif ($role === 'staff') {
                $query->where('created_by', $userId);
            } else {
                $query->where('branch_id', $userId);
            }

            $orders = $query->orderBy('created_at', 'desc')->get();

            if ($orders->isEmpty()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'No orders found for the given filters.',
                ], 404);
            }

            // 🔹 Generate PDF
            $pdf = Pdf::loadView('sales.orders_pdf', [
                'orders'  => $orders,
                'setting' => $setting,
            ])->setPaper('A4', 'landscape');

            // 🔹 Save PDF to storage
            $fileName     = 'sales_report_' . now()->format('Ymd_His') . '.pdf';
            $relativePath = 'sales-reports/' . $fileName;
            \Storage::disk('public')->put($relativePath, $pdf->output());

            // 🔹 Generate full URL

            $fileUrl = asset(env('ImagePath') . 'storage/' . $relativePath);

            // 🔹 Return JSON response
            return response()->json([
                'status'    => true,
                'message'   => 'Sales report PDF generated successfully.',
                'file_url'  => $fileUrl,
                'file_name' => $fileName,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong while generating PDF.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function export_sales_report_pdf_api(Request $request)
    {
        try {
            $authUser           = Auth::guard('api')->user();
            $selectedSubAdminId = $request->selectedSubAdminId ?? null;

            // 🔹 Determine branch_id based on role
            if ($authUser->role === 'staff' && $authUser->branch_id) {
                $branchIdToUse = $authUser->branch_id;
            } elseif ($authUser->role === 'admin' && ! empty($selectedSubAdminId)) {
                $branchIdToUse = $selectedSubAdminId;
            } else {
                $branchIdToUse = $authUser->id;
            }

            // 🔹 Get all IDs from form-data (ids[] = 1, ids[] = 2, etc.)
            $idsArray = $request->input('ids', []);

            // 🔹 Store all IDs as comma-separated string (for logging/debugging)
            $idsString = implode(',', $idsArray);

            if (empty($idsArray)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'No sales IDs provided.',
                ]);
            }

            // 🔹 Load related models
            $sales = OrderItem::with('product.category', 'invoice', 'user.userDetail')
                ->whereIn('id', $idsArray)
                ->get();

            if ($sales->isEmpty()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'No sales data found.',
                ]);
            }

            // 🔹 Settings and currency info
            $setting          = Setting::where('branch_id', $branchIdToUse)->first();
            $currencySymbol   = $setting->currency_symbol ?? '₹';
            $currencyPosition = $setting->currency_position ?? 'left';

            $subtotal       = $sales->sum('total_amount');
            $discountAmount = 0;

            // 🔹 Discount calculation
            foreach ($sales as $sale) {
                if ($sale->invoice && $sale->invoice->discount) {
                    $discountPercent  = $sale->invoice->discount;
                    $discountAmount  += ($sale->total_amount * $discountPercent) / 100;
                }
            }

            $subtotalAfterDiscount  = $subtotal - $discountAmount;

            // 🔹 Tax calculation
            $taxDetails     = [];
            $totalTaxAmount = 0;

            foreach ($sales as $sale) {
                $rowTaxes       = [];
                $rowTaxAmount   = 0;
                $rowGSTOption   = $sale->invoice->gst_option ?? 'without_gst';
                $rowTaxIds      = $sale->invoice->tax_id ?? '[]';
                $rowTaxIdsArray = json_decode($rowTaxIds, true) ?: [];

                $rowTaxRates = collect();
                if ($rowGSTOption === 'with_gst' && ! empty($rowTaxIdsArray)) {
                    $rowTaxRates = TaxRate::where('status', 'active')
                        ->where('branch_id', $branchIdToUse)
                        ->where('isDeleted', 0)
                        ->whereIn('id', $rowTaxIdsArray)
                        ->get();
                }

                $unitPrice = $sale->price;

                // Apply discount per unit
                if ($sale->invoice && $sale->invoice->discount) {
                    $discountPercent  = $sale->invoice->discount;
                    $unitPrice       -= ($unitPrice * $discountPercent) / 100;
                }

                foreach ($rowTaxRates as $tax) {
                    $taxBase = $unitPrice * $sale->quantity;
                    $amount  = $taxBase * ($tax->tax_rate / 100);

                    $rowTaxes[] = [
                        'name'   => $tax->tax_name,
                        'rate'   => $tax->tax_rate,
                        'amount' => $amount,
                    ];

                    $rowTaxAmount += $amount;

                    if (! isset($taxDetails[$tax->id])) {
                        $taxDetails[$tax->id] = [
                            'name'   => $tax->tax_name,
                            'rate'   => $tax->tax_rate,
                            'amount' => 0,
                        ];
                    }
                    $taxDetails[$tax->id]['amount'] += $amount;
                }

                $sale->rowFinalTotal  = ($unitPrice * $sale->quantity) + $rowTaxAmount;
                $totalTaxAmount      += $rowTaxAmount;
            }

            $totalAmount = $sales->sum('rowFinalTotal');

            // 🔹 Prepare PDF data
            $pdfData = [
                'sales'            => $sales,
                'setting'          => $setting,
                'currencySymbol'   => $currencySymbol,
                'currencyPosition' => $currencyPosition,
                'subtotal'         => $subtotal,
                'discountAmount'   => $discountAmount,
                'taxDetails'       => $taxDetails,
                'totalTaxAmount'   => $totalTaxAmount,
                'totalAmount'      => $totalAmount,
            ];

            // 🔹 Generate PDF
            $pdf = PDF::loadView('sales.sales-invoice-report-pdf', $pdfData)
                ->setPaper('A4', 'portrait')
                ->setOptions([
                    'defaultFont'          => 'DejaVu Sans',
                    'isHtml5ParserEnabled' => true,
                ]);

            // 🔹 Save PDF file in storage
            $fileName     = 'sales_report_' . now()->format('Ymd_His') . '.pdf';
            $relativePath = 'sales-reports/' . $fileName;

            \Storage::disk('public')->put($relativePath, $pdf->output());

            // 🔹 Get full URL
            $fileUrl = asset(env('ImagePath') . 'storage/' . $relativePath);

            return response()->json([
                'status'    => true,
                'message'   => 'Sales Report PDF generated successfully.',
                'file_url'  => $fileUrl,
                'file_name' => $fileName,
                'ids_used'  => $idsString, // 👈 for debug
            ]);

        } catch (\Throwable $e) {
            \Log::error('Sales PDF Error: ' . $e->getMessage());
            return response()->json([
                'status'  => false,
                'message' => 'Failed to generate Sales Report PDF.',
                'error'   => $e->getMessage(),
            ]);
        }
    }

    public function view_sales_report(Request $request)
    {
        try {
            $ids                = $request->input('ids'); // can be array or comma-separated string
            $selectedSubAdminId = $request->input('selectedSubAdminId');

            if (empty($ids)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'No sales selected for report view.',
                ], 400);
            }

            // Convert to array if comma-separated
            $idsArray = is_array($ids) ? $ids : explode(',', $ids);

            // 🔹 Store IDs in a comma-separated string for URL
            $idsString = implode(',', $idsArray);

            // 🔹 Determine branch_id (safe fallback)
            // If user is logged in, we can still read role info
            $authUser = Auth::guard('api')->user();
            if ($authUser) {
                if ($authUser->role === 'staff' && $authUser->branch_id) {
                    $branchIdToUse = $authUser->branch_id;
                } elseif ($authUser->role === 'admin' && ! empty($selectedSubAdminId)) {
                    $branchIdToUse = $selectedSubAdminId;
                } else {
                    $branchIdToUse = $authUser->id;
                }
            } else {
                // 🔹 No authentication — require branch ID from frontend
                if (! empty($selectedSubAdminId)) {
                    $branchIdToUse = $selectedSubAdminId;
                } else {
                    return response()->json([
                        'status'  => false,
                        'message' => 'Branch ID missing (unauthenticated request).',
                    ], 400);
                }
            }

            // ✅ Generate the report URL
            // $reportUrl = url('sales/report/view-page?ids=' . urlencode($idsString) . '&branch=' . $branchIdToUse);
            $reportUrl = url('sales/report/view-page?ids=' . $idsString . '&branch=' . $branchIdToUse);

            return response()->json([
                'status'    => true,
                'message'   => 'Sales report link generated successfully.',
                'view_link' => $reportUrl,
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to generate sales report link.',
                'error'   => $e->getMessage(),
            ]);
        }
    }

    public function processDelivery(Request $request)
    {
        try {
            // Validate the request
            $validated = $request->validate([
                'order_id'            => 'required|exists:orders,id',
                'selected_products'   => 'required|array',
                'delivery_quantities' => 'required|array',
            ]);

            $orderId            = $validated['order_id'];
            $selectedProducts   = $validated['selected_products'];
            $deliveryQuantities = $validated['delivery_quantities'];

            // Get the order
            $order = Order::findOrFail($orderId);

            // Get the authenticated user
            $user        = auth()->user();
            $deliveredBy = $user ? $user->name : 'System';

            // Flag to track if any deliveries were processed
            $deliveriesProcessed = false;

            // Process delivery for each selected product
            foreach ($selectedProducts as $orderItemId) {
                if (isset($deliveryQuantities[$orderItemId])) {
                    $deliveryQty = $deliveryQuantities[$orderItemId];

                    // Skip if delivery quantity is 0
                    if ($deliveryQty <= 0) {
                        continue;
                    }

                    // Get the order item
                    $orderItem = OrderItem::findOrFail($orderItemId);

                    // Create a delivery record
                    $delivery                     = new \App\Models\Delivery();
                    $delivery->order_id           = $orderId;
                    $delivery->order_item_id      = $orderItemId;
                    $delivery->product_id         = $orderItem->product_id;
                    $delivery->delivered_quantity = $deliveryQty;
                    $delivery->ordered_quantity   = $orderItem->quantity;
                    $delivery->delivered_by       = $deliveredBy;
                    $delivery->delivered_at       = now();
                    $delivery->status             = 'delivered';
                    $delivery->save();

                    // Update the delivered quantity in the order item
                    $orderItem->delivered_quantity = $orderItem->delivered_quantity + $deliveryQty;
                    $orderItem->save();

                    // Mark that we processed at least one delivery
                    $deliveriesProcessed = true;

                    // Update product inventory
                    $product = $orderItem->product;
                    if ($product) {
                        // Reduce product quantity by delivered amount
                        $product->decrement('quantity', $deliveryQty);
                        // Optionally log inventory change
                        \Log::info("Inventory reduced for product {$product->id} by {$deliveryQty} units. New quantity: " . ($product->quantity - $deliveryQty));
                    }

                    // Log the delivery
                    \Log::info("Delivered {$deliveryQty} units of product {$orderItem->product_id} for order {$orderId}");
                }
            }

            // Update order delivery status based on delivered quantities
            if ($deliveriesProcessed) {
                // Get all order items for this order
                $orderItems = OrderItem::where('order_id', $orderId)->get();

                // Check if all items are fully delivered
                $allItemsDelivered = true;
                $anyItemDelivered  = false;

                foreach ($orderItems as $item) {
                    // Check if item has been delivered (even partially)
                    if ($item->delivered_quantity > 0) {
                        $anyItemDelivered = true;
                    }

                    // Check if item is fully delivered
                    if ($item->delivered_quantity < $item->quantity) {
                        $allItemsDelivered = false;
                    }
                }

                // Set appropriate delivery status
                if ($allItemsDelivered) {
                    $order->delivery_status = 'delivered';
                } elseif ($anyItemDelivered) {
                    $order->delivery_status = 'partially_delivered';
                } else {
                    $order->delivery_status = 'pending';
                }

                $order->save();
            }

            return response()->json([
                'status'  => true,
                'message' => 'Delivery processed successfully.',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Error processing delivery: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getDeliveries($orderId)
    {
        try {
            // Get all deliveries for this order with product information
            $deliveries = \App\Models\Delivery::where('order_id', $orderId)
                ->with('product')
                ->get()
                ->map(function ($delivery) {
                    // Use the full_name attribute from the Product model
                    $productName = $delivery->product ? ($delivery->product->full_name ?? $delivery->product->name) : 'N/A';

                    return [
                        'id'                 => $delivery->id,
                        'product_name'       => $productName,
                        'product_full_name'  => $delivery->product ? $delivery->product->full_name : null,
                        'delivered_quantity' => $delivery->delivered_quantity,
                        'ordered_quantity'   => $delivery->ordered_quantity,
                        'delivered_by'       => $delivery->delivered_by,
                        'delivered_at'       => $delivery->delivered_at ? $delivery->delivered_at->format('Y-m-d H:i:s') : null,
                        'status'             => $delivery->status,
                    ];
                });

            return response()->json([
                'status'     => true,
                'deliveries' => $deliveries,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Error fetching deliveries: ' . $e->getMessage(),
            ], 500);
        }
    }
}
