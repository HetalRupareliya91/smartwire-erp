<?php

// namespace App\Http\Controllers;
namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
// use PDF;
use App\Models\Purchases;
use App\Models\Product;
use App\Models\User;
use App\Models\Setting;
use App\Models\TaxRate;
use App\Models\PurchaseInvoice;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;


class PurchaseController extends Controller
{
    public function purchase_list(Request $request)
    {
        return view('purchase/purchaselist');
    }
    public function add_purchase(Request $request)
    {
        return view('purchase/addpurchase');
    }
    public function edit_purchase(Request $request)
    {
        return view('purchase/editpurchase');
    }
    public function purchase_order_report(Request $request)
    {
        return view('purchase/purchaseorderreport');
    }
    public function import_purchase(Request $request)
    {
        return view('purchase/importpurchase');
    }
    // public function purchase_report(Request $request)
    // {
    //     $query = Purchases::with(['vendor', 'product']);

    //     // Filters
    //     if ($request->from_date && $request->to_date) {
    //         $query->whereBetween('created_at', [$request->from_date, $request->to_date]);
    //     }

    //     if ($request->vendor_id) {
    //         $query->where('vendor_id', $request->vendor_id);
    //     }

    //     $purchases = $query->latest()->get();
    //     $vendors = User::where('role', 'vendor')->get();

    //     return view('purchase.purchasereport', compact('purchases', 'vendors'));
    // }
    public function purchase_report(Request $request)
    {
        return view('purchase.purchasereport');
    }

    public function purchase_invoice(Request $request)
    {
        return view('purchase/purchase_invoice');
    }


    public function printPurchase(Request $request, $id)
    {
        $invoice = PurchaseInvoice::find($id);

        if (!$invoice) {
            return redirect()->route('purchase.lists')->with('error', 'Purchase invoice not found.');
        }

        // Properly decode taxes (double decode if needed)
        if (!empty($invoice->taxes) && is_string($invoice->taxes)) {
            $firstDecode = json_decode($invoice->taxes, true);
            $invoice->taxes = is_string($firstDecode) ? json_decode($firstDecode, true) : $firstDecode;
        }

        $vendor = User::where('id', $invoice->vendor_id)
            ->where('role', 'vendor')
            ->first();

        $productsData = json_decode($invoice->products, true);
        $productIds = collect($productsData)->pluck('product_id')->unique()->toArray();
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        foreach ($productsData as &$item) {
            $product = $products->get($item['product_id']);
            $item['product_name'] = $product ? $product->name : 'Unknown Product';

            $images = $product && $product->images ? json_decode($product->images, true) : [];
            $item['product_image'] = !empty($images)
                ? asset('storage/' . $images[0])
                : asset('/admin/assets/img/product/noimage.png');
        }
        if (!empty($invoice->taxes) && is_string($invoice->taxes)) {
            $firstDecode = json_decode($invoice->taxes, true);
            $invoice->taxes = is_string($firstDecode) ? json_decode($firstDecode, true) : $firstDecode;
        }


        $invoice->products = $productsData;
        $compenyinfo = Setting::first();

        // Get currency settings
        $currencySymbol = $compenyinfo->currency_symbol ?? '₹';
        $currencyPosition = $compenyinfo->currency_position ?? 'left';

        return view('purchase.purchase_invoice', compact('invoice', 'vendor', 'compenyinfo', 'currencySymbol', 'currencyPosition'));
    }
    public function purchase_invoice_pdf($id)
    {
        $invoice = PurchaseInvoice::find($id);
        $setting = Setting::first();

        if (!$invoice) {
            return redirect()->route('purchase.lists')->with('error', 'Purchase invoice not found.');
        }

        // Fetch vendor info (replace with actual relation if exists)
        $vendor = $invoice->vendor ?? [
            'name' => 'Unknown Vendor',
            'email' => '',
            'phone' => '',
            'address' => '',
        ];

        // Fetch purchase items
        $purchaseItems = Purchases::where('invoice_id', $invoice->id)->get();

        // Subtotal
        $subtotal = $purchaseItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        // Discount
        $discountPercent = $invoice->discount ?? 0;
        $discountAmount = ($discountPercent / 100) * $subtotal;
        $afterDiscount = $subtotal - $discountAmount;

        // Shipping
        $shipping = $invoice->shipping ?? 0;

        // Taxes (decode JSON if stored as array)
        $taxRates = json_decode($invoice->taxes, true) ?? [];
        $taxDetails = [];
        foreach ($taxRates as $tax) {
            $taxAmount = ($tax['rate'] / 100) * $afterDiscount;
            $taxDetails[] = [
                'name' => $tax['name'],
                'rate' => $tax['rate'],
                'amount' => $taxAmount,
                'formatted_amount' => $setting->currency_position === 'right'
                    ? number_format($taxAmount, 2) . $setting->currency_symbol
                    : $setting->currency_symbol . number_format($taxAmount, 2),
            ];
        }

        // Grand Total
        $grandTotal = $afterDiscount + $shipping + collect($taxDetails)->sum('amount');

        // Format currency helper
        $formatCurrency = fn($amt) => $setting->currency_position === 'right'
            ? number_format($amt, 2) . $setting->currency_symbol
            : $setting->currency_symbol . number_format($amt, 2);

        $pdfData = [
            'invoice' => $invoice,
            'vendor' => $vendor,
            'purchaseItems' => $purchaseItems,
            'setting' => $setting,
            'subtotal' => $formatCurrency($subtotal),
            'discount' => $invoice->discount,
            'discountAmount' => $formatCurrency($discountAmount),
            'afterDiscount' => $formatCurrency($afterDiscount),
            'shipping' => $formatCurrency($shipping),
            'taxDetails' => $taxDetails,
            'grandTotal' => $formatCurrency($grandTotal),
        ];

        $pdf = PDF::loadView('purchase.purchase-invoice-pdf', $pdfData);
        return $pdf->stream('purchase_invoice_' . $id . '.pdf');
    }

    public function purchases_report($ids)
    {
        $idsArray = explode(',', $ids);
        $purchases = Purchases::with('product.category', 'invoice')->whereIn('id', $idsArray)->get();

        if ($purchases->isEmpty()) {
            return redirect()->route('purchase.report')->with('error', 'No purchase data found.');
        }

        $settings = Setting::first();
        $subtotal = $purchases->sum('amount_total');

        // Calculate total tax
        $taxRates = TaxRate::where('status', 'active')->get();
        $taxDetails = [];
        $totalTaxAmount = 0;

        foreach ($taxRates as $tax) {
            $amount = $subtotal * ($tax->tax_rate / 100);
            $taxDetails[] = [
                'name' => $tax->tax_name,
                'rate' => $tax->tax_rate,
                'amount' => $amount,
            ];
            $totalTaxAmount += $amount;
        }

        // Get total shipping from all unique invoices
        $invoiceIds = [];
        $shipping = 0;
        foreach ($purchases as $purchase) {
            if ($purchase->invoice && !in_array($purchase->invoice->id, $invoiceIds)) {
                $invoiceIds[] = $purchase->invoice->id;
                $shipping += $purchase->invoice->shipping;
            }
        }

        $totalAmount = $subtotal + $totalTaxAmount + $shipping;

        $compenyinfo = Setting::first();

        // Get currency settings
        $currencySymbol = $compenyinfo->currency_symbol ?? '₹';
        $currencyPosition = $compenyinfo->currency_position ?? 'left';

        return view('purchase.purchase_report', compact(
            'purchases',
            'settings',
            'subtotal',
            'taxDetails',
            'shipping',
            'totalTaxAmount',
            'totalAmount',
            'currencySymbol',
            'currencyPosition',
        ));
    }
    public function purchaseDetails()
    {
        return view('purchase.purchase-details');
    }
    public function getPurchaseDetails(Request $request, $id)
    {
        $invoice = PurchaseInvoice::findOrFail($id);

        // Properly decode taxes (double decode if needed)
        if (!empty($invoice->taxes) && is_string($invoice->taxes)) {
            $invoice->taxes = json_decode($invoice->taxes, true);
        }
        $vendor = User::where('id', $invoice->vendor_id)
            ->where('role', 'vendor')
            ->first();

        $productsData = json_decode($invoice->products, true);
        $productIds = collect($productsData)->pluck('product_id')->unique()->toArray();
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        foreach ($productsData as &$item) {
            $product = $products->get($item['product_id']);
            $item['product_name'] = $product ? $product->name : 'Unknown Product';

            $images = $product && $product->images ? json_decode($product->images, true) : [];
            $item['product_image'] = !empty($images)
                ? asset('storage/' . $images[0])
                : asset('/admin/assets/img/product/noimage.png');
        }

        $invoice->products = $productsData;
        $compenyinfo = Setting::first();

        // Get currency settings
        $currencySymbol = $compenyinfo->currency_symbol ?? '₹';
        $currencyPosition = $compenyinfo->currency_position ?? 'left';

        return view('purchase.purchase-details', compact('invoice', 'vendor', 'compenyinfo', 'currencySymbol', 'currencyPosition'));
    }
}
