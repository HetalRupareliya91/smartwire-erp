@extends('layout.app')

@section('title', isset($sales) ? ($sales->quotation_status == 'quotation' ? 'Quotation Details' : ($sales->quotation_status == 'home_quotation' ? 'Home Automation Details' : 'Sales Details')) : 'Sales Details')

@section('content')
    <style>
        .total-order ul li h5 {
            font-size: 12px;
        }

        .invoice-box {
            overflow-x: auto;
        }

        .customer-name {
            word-wrap: break-word;
            word-break: break-word;
            white-space: normal;
            max-width: 100%;
        }

        .invoice-box table {
            width: 100%;
            border-collapse: collapse;
        }

        /* .invoice-box table td {
            white-space: nowrap;
        } */

        /* Adjust columns for mobile, keep same layout */
        @media (max-width: 767px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start !important;
            }

            .page-btn {
                display: grid !important;
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 5px !important;
                width: 100% !important;
                margin-top: 10px !important;
            }

            .page-btn a,
            .page-btn button {
                margin: 0 !important;
                padding: 8px 2px !important;
                font-size: 11px !important;
                display: flex !important;
                align-items: center;
                justify-content: center;
                text-align: center;
                width: 100% !important;
                white-space: normal !important;
                line-height: 1.1;
            }

            .row {
                display: flex;
                flex-wrap: wrap;
            }

            .col-lg-6.table_view {
                flex: 0 0 50%;
                max-width: 50%;
            }

            .col-lg-6.total-order {
                flex: 0 0 100%;
                max-width: 100%;
            }

            .invoice-box,
            .invoice-box table,
            .invoice-box td,
            .invoice-box h4,
            .invoice-box h5 {
                font-size: 12px;
                line-height: 1.2;
            }

            /* Ensure Product Name column has enough space on mobile */
            .invoice-box table tr.heading td:first-child,
            .invoice-box table tr.details td:first-child {
                min-width: 200px !important;
            }

            font {
                line-height: 22px !important;
            }
        }
    </style>
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>
                    {{ $sales->quotation_status == 'quotation' ? 'Quotation Details' : ($sales->quotation_status == 'home_quotation' ? 'Home Automation Details' : 'Sale Details') }}
                </h4>


            </div>
            <div class="page-btn d-flex">
                
                <a href="{{ route('sales.edit', $view_id) }}" class="btn btn-primary me-2">
                    <i class="fa fa-edit"></i> Edit
                </a>
                
                <a href="{{ route('sales.invoice', $view_id) }}" class="btn btn-primary me-2">
                    <i class="fa fa-file"></i> {{ $sales->quotation_status == 'quotation' ? 'Quotation Invoice' : ($sales->quotation_status == 'home_quotation' ? 'Home Automation Invoice' : 'Invoice') }}
                </a>
                <a href="{{ route('sales.invoice.pdf', $view_id) }}" target="_blank" class="btn btn-danger me-2">
                    <i class="fa fa-file-pdf"></i> Print
                </a>
                @if (isset($sales) && $sales->quotation_status && $sales->quotation_status !== 'quotation' && $sales->quotation_status !== 'home_quotation')
                <a href="{{ route('sales.delivery', $view_id) }}" class="btn btn-info me-2" title="Delivery" style="display: inline-flex; align-items: center; gap: 5px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3 5H15V15H3V5Z" stroke="currentColor" stroke-width="2"/>
                        <path d="M15 8H19L22 11V15H15V8Z" stroke="currentColor" stroke-width="2"/>
                        <circle cx="7" cy="17" r="2" stroke="currentColor" stroke-width="2"/>
                        <circle cx="17" cy="17" r="2" stroke="currentColor" stroke-width="2"/>
                    </svg>
                    Delivery
                </a>
                <a href="#" class="btn btn-success me-2 showDeliveryChallan" data-order-id="{{ $view_id }}" title="Delivery Challan" style="display: inline-flex; align-items: center; gap: 5px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 2H14L18 6V22H6V2Z" stroke="currentColor" stroke-width="2"/>
                        <path d="M14 2V6H18" stroke="currentColor" stroke-width="2"/>
                        <path d="M12 10V16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M9 13L12 16L15 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Delivery Challan
                </a>
                @endif
                <a href="{{ route('sales.list') }}" class="btn btn-added">
                    Back
                </a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <input type="hidden" name="selse_id" id="selse_id" value="{{ $view_id }}">

                <div class="invoice-box table-height"
                    style="max-width: 1600px;width:100%;overflow: auto;margin:15px auto;padding: 0;font-size: 14px;line-height: 24px;color: #555;">
                    <table cellpadding="0" cellspacing="0" style="width: 100%;line-height: inherit;text-align: left;">
                        <tbody id="product-details">
                            <tr class="top">
                                <td colspan="6" style="padding: 5px;vertical-align: top;">
                                    <table style="width: 100%;line-height: inherit;text-align: left;" class="product-list">
                                        <tbody>
                                            <tr>
                                                <td
                                                    style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px">
                                                    <font style="vertical-align: inherit;margin-bottom:25px;">
                                                        <font
                                                            style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px; ">
                                                            Customer Info</font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font
                                                            style="vertical-align: inherit;font-size: 14px;font-weight: 400;word-wrap: break-word;word-break: break-word;white-space: normal;max-width: 100%;"
                                                            class="customer-name"> walk-in-customer</font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font
                                                            style="vertical-align: inherit;font-size: 14px;font-weight: 400;">
                                                            <a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                                                data-cfemail="3a4d5b565117535417594f494e55575f487a5f425b574a565f14595557">[email&#160;protected]</a>
                                                        </font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font
                                                            style="vertical-align: inherit;font-size: 14px;font-weight: 400;"
                                                            class="customer-phone"> 123456780</font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font
                                                            style="vertical-align: inherit;font-size: 14px;font-weight: 400;">
                                                            N45 , Dhaka</font>
                                                    </font><br>
                                                </td>
                                                <td
                                                    style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px">
                                                    <font style="vertical-align: inherit;margin-bottom:25px;">
                                                        <font
                                                            style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px; ">
                                                            Company Info</font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font
                                                            style="vertical-align: inherit;font-size: 14px;font-weight: 400;">
                                                            ${company_info.name || "DGT"} </font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font
                                                            style="vertical-align: inherit;font-size: 14px;font-weight: 400;">
                                                            ${company_info.email || ""}</font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font
                                                            style="vertical-align: inherit;font-size: 14px;font-weight: 400;">
                                                            ${company_info.phone || ""}</font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font
                                                            style="vertical-align: inherit;font-size: 14px;font-weight: 400;">
                                                            ${company_info.address || ""}</font>
                                                    </font><br>
                                                </td>
                                                <td
                                                    style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px">
                                                    <font style="vertical-align: inherit;margin-bottom:25px;">
                                                        <font
                                                            style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px; ">
                                                            Invoice Info</font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font
                                                            style="vertical-align: inherit;font-size: 14px;font-weight: 400;">
                                                            Order Number </font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font
                                                            style="vertical-align: inherit;font-size: 14px;font-weight: 400;">
                                                            Payment Status</font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font
                                                            style="vertical-align: inherit;font-size: 14px;font-weight: 400;">
                                                            Payment Methods</font>
                                                    </font><br>
                                                </td>
                                                <td
                                                    style="padding:5px;vertical-align:top;text-align:right;padding-bottom:20px">
                                                    <font style="vertical-align: inherit;margin-bottom:25px;">
                                                        <font
                                                            style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px; ">
                                                            &nbsp;</font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font
                                                            style="vertical-align: inherit;font-size: 14px;font-weight: 400;"
                                                            class="invoice-id">SL0101 </font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font
                                                            style="vertical-align: inherit;font-size: 14px;color:#2E7D32;font-weight: 400;"
                                                            class="payment-status"> Paid</font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font
                                                            style="vertical-align: inherit;font-size: 14px;color:#2E7D32;font-weight: 400;"
                                                            class="order-status"> Completed</font>
                                                    </font><br>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            <!-- Product header will be dynamically generated by JavaScript only if products exist -->

                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="row">
                        <div class="col-lg-6 table_view">
                            <div class="total-order w-100 max-widthauto m-auto mb-4" id="order-configuration-content">
                            </div>
                        </div>
                        @php
                            // 1. Calculate labor cost
                            $labourCost = 0;
                            if (isset($labourItems) && $labourItems->isNotEmpty()) {
                                foreach ($labourItems as $item) {
                                    $labourCost += ($item->qty ?? 0) * ($item->price ?? 0);
                                }
                            }

                            // 2. Products Subtotal
                            $productsSubtotal = $totalAmount;

                            // 3. Discount Percentage & Amount (on Products only)
                            $discountAmount = $sales->discount_amount ?? 0;
                            $discountPercentage = $productsSubtotal > 0 ? ($discountAmount / $productsSubtotal) * 100 : 0;
                            $discountPercentage = round($discountPercentage, 2);

                            // 5. Products After Discount
                            $productsAfterDiscount = $productsSubtotal - $discountAmount;

                            // 6. Taxes (calculated on products after discount)
                            $taxDetails = [];
                            $totalTaxAmount = 0;

                            if ($sales->gst_option !== 'without_gst') {
                                foreach ($taxes as $tax) {
                                    $taxAmount = ($productsAfterDiscount * $tax->tax_rate) / 100;
                                    $taxDetails[] = [
                                        'name'   => $tax->tax_name,
                                        'rate'   => $tax->tax_rate,
                                        'amount' => $taxAmount,
                                    ];
                                    $totalTaxAmount += $taxAmount;
                                }
                            }

                            // 7. Final total calculation
                            $shippingCharge = ($sales->shipping ?? 0);
                            $finalTotal = $productsAfterDiscount + $labourCost + $shippingCharge + $totalTaxAmount;
                        @endphp

                        <div class="col-lg-6">
                            <div class="total-order w-100 max-widthauto m-auto mb-4">
                                <ul>
                                    <li>
                                        <h4>Subtotal (Products)</h4>
                                        <h5>
                                            @if ($currencyPosition === 'left')
                                                {{ $currencySymbol }}{{ number_format($productsSubtotal, 2) }}
                                            @else
                                                {{ number_format($productsSubtotal, 2) }}{{ $currencySymbol }}
                                            @endif
                                        </h5>
                                    </li>

                                    <li>
                                        <h4>Discount Amount</h4>
                                        <h5>
                                            <!-- {{ $discountPercentage }}% -->
                                            
                                            @if ($currencyPosition === 'left')
                                                {{ $currencySymbol }}{{ number_format($discountAmount, 2) }}
                                            @else
                                                {{ number_format($discountAmount, 2) }}{{ $currencySymbol }}
                                            @endif
                                            
                                        </h5>
                                    </li>

                                    <li>
                                        <h4>Price After Discount</h4>
                                        <h5>
                                            @if ($currencyPosition === 'left')
                                                {{ $currencySymbol }}{{ number_format($productsAfterDiscount, 2) }}
                                            @else
                                                {{ number_format($productsAfterDiscount, 2) }}{{ $currencySymbol }}
                                            @endif
                                        </h5>
                                    </li>

                                    

                                    @if (isset($sales->gst_option) && $sales->gst_option === 'with_gst')
                                        @foreach ($taxDetails as $tax)
                                            <li>
                                                <h4>{{ $tax['name'] }} Tax</h4>
                                                <h5>
                                                    {{ $tax['rate'] }}%
                                                    (@if ($currencyPosition === 'left')
                                                        {{ $currencySymbol }}{{ number_format($tax['amount'], 2) }}
                                                    @else
                                                        {{ number_format($tax['amount'], 2) }}{{ $currencySymbol }}
                                                    @endif)
                                                </h5>
                                            </li>
                                        @endforeach
                                    @endif
<li>
                                        <h4>Labour Cost</h4>
                                        <h5>
                                            @if ($currencyPosition === 'left')
                                                {{ $currencySymbol }}{{ number_format($labourCost, 2) }}
                                            @else
                                                {{ number_format($labourCost, 2) }}{{ $currencySymbol }}
                                            @endif
                                        </h5>
                                    </li>

                                    <li>
                                        <h4>Shipping</h4>
                                        <h5>
                                            @if ($currencyPosition === 'left')
                                                {{ $currencySymbol }}{{ number_format($shippingCharge, 2) }}
                                            @else
                                                {{ number_format($shippingCharge, 2) }}{{ $currencySymbol }}
                                            @endif
                                        </h5>
                                    </li>
                                    <li class="total">
                                        <h4>Grand Total</h4>
                                        <h5>
                                            @if ($currencyPosition === 'left')
                                                {{ $currencySymbol }}{{ number_format($finalTotal, 2) }}
                                            @else
                                                {{ number_format($finalTotal, 2) }}{{ $currencySymbol }}
                                            @endif
                                        </h5>
                                    </li>

                                    <li style="border-top:1px dashed #ddd; padding-top:10px;">
                                        <h4 style="color:#2E7D32;">Paid Amount</h4>
                                        <h5 id="paidAmountText" style="color:#2E7D32;font-weight:600;">
                                            ₹0.00
                                        </h5>
                                    </li>

                                    <li>
                                        <h4 style="color:#C62828;">Pending Amount</h4>
                                        <h5 id="pendingAmountText" style="color:#C62828;font-weight:600;">
                                            ₹0.00
                                        </h5>
                                    </li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
    <script>
        $(document).ready(function() {
            var authToken = localStorage.getItem("authToken");
            const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");

            let salse_id = $("#selse_id").val();

            if (salse_id) {
                fetchsalseDetails(salse_id);
            }

            function formatCurrency(amount, symbol = '₹', position = 'left') {
                amount = parseFloat(amount).toFixed(2);
                return position === 'left' ? `${symbol}${amount}` : `${amount}${symbol}`;
            }

            function fetchsalseDetails(salse_id) {
                $.ajax({
                    url: `/api/getsalseById/${salse_id}`,
                    type: "GET",
                    dataType: "json",
                    data: {
                        selectedSubAdminId: selectedSubAdminId // ✅ fixed object syntax
                    },
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        // Get date from sale created_at, otherwise fallback to order_items
                        let dateStr = null;
                        if (response.sales && response.sales.created_at) {
                            dateStr = response.sales.created_at;
                        } else if (response.order_items && response.order_items.length > 0 && response.order_items[0].date) {
                            dateStr = response.order_items[0].date;
                        }

                        // Extract only date (YYYY-MM-DD)
                        if (dateStr) {
                            dateStr = dateStr.split(' ')[0];
                        }

                        // Options for the formatter (not used but kept for reference)
                        const options = {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit',
                            hour12: true
                        };

                        const sale = response.sales;
                        // console.log(sale.user.gst_number);
                        const company_info = response.company_info || {};

                        // Debug logs
                        console.log('Full Response:', response);
                        console.log('Company Info:', company_info);
                        console.log('Labour Items:', response.labour_items);
                        console.log('Labour Items Type:', typeof response.labour_items);
                        console.log('Labour Items Length:', response.labour_items ? response.labour_items.length : 0);

                        // Update customer and invoice info
                        $(".customer-name").text(sale.user_name || "walk-in-customer");
                        $(".customer-phone").text(sale.user_phone || "N/A");
                        $(".invoice-id").text(sale.order_number);
                        $(".payment-status").text(sale.payment_status.charAt(0).toUpperCase() + sale
                            .payment_status.slice(1));
                        $(".order-status").text("Completed"); // or dynamically from status if available
                        const paidAmount = formatCurrency(
                                sale.paid_amount ?? 0,
                                response.currency_symbol,
                                response.currency_position
                            );

                            const pendingAmount = formatCurrency(
                                sale.pending_amount ?? 0,
                                response.currency_symbol,
                                response.currency_position
                            );
                            
                            $("#paidAmountText").text(paidAmount);
                            $("#pendingAmountText").text(pendingAmount);
                        // Populate product rows
                        const items = sale.order_items || [];
                        let productRows = `
                                    <tr class="top">
                                        <td colspan="6" style="padding: 5px;vertical-align: top;">
                                            <table style="width: 100%;line-height: inherit;text-align: left;" class="product-list">
                                                <tbody>
                                                    <tr>
                                                        <td style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px; width: 30%; white-space: normal;">
                                                            <font style="vertical-align: inherit;margin-bottom:25px;">
                                                                <font style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px; ">Customer Info</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;word-wrap: break-word;word-break: break-word;white-space: normal;max-width: 100%;" class="customer-name">${sale.user_name || "walk-in-customer"}</font>
                                                            </font><br>

                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;" class="customer-phone">${sale.user_phone || "N/A"}</font>
                                                            </font><br>

                                                             <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;" class="gst-no">
                                                                    <strong>GST No:</strong> ${sale.user.gst_number || "N/A"}
                                                                </font>
                                                            </font><br>

                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;" class="pan-no">
                                                                    <strong>PAN No:</strong> ${sale.user.pan_number || "N/A"}
                                                                </font>
                                                            </font><br>

                                                        </td>
                                                       <td style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px; width: 30%; white-space: normal;">
                                                            <font style="vertical-align: inherit;margin-bottom:25px;">
                                                                <font style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px; ">Company Info</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;word-wrap: break-word;word-break: break-word;white-space: normal;max-width: 100%;">${company_info ? (company_info.name || "DGT") : "DGT"}</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;word-wrap: break-word;word-break: break-word;white-space: normal;max-width: 100%;">${company_info ? (company_info.email || "") : ""}</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;">${company_info ? (company_info.phone || "") : ""}</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;word-wrap: break-word;word-break: break-word;white-space: normal;max-width: 100%;">${company_info ? (company_info.address || "") : ""}</font>
                                                            </font><br>
                                                        </td>
                                                        <td style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px; width: 20%;">
                                                            <font style="vertical-align: inherit;margin-bottom:25px;">
                                                                <font style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px; ">${sale.quotation_status === 'quotation' ? 'Quotation Info' : (sale.quotation_status === 'home_quotation' ? 'Home Automation Info' : 'Order Info')}</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;"> ${sale.quotation_status === 'quotation' ? 'Quotation Number' : (sale.quotation_status === 'home_quotation' ? 'Home Automation Number' : 'Order Number')}  </font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;"> ${sale.quotation_status === 'quotation' ? 'Quotation Date' : (sale.quotation_status === 'home_quotation' ? 'Home Automation Date' : 'Order Date')}  </font>
                                                            </font><br>
                                                            ${(sale.quotation_status !== 'quotation' && sale.quotation_status !== 'home_quotation') ? `
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;"> Payment Status</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;">Payment Method</font>
                                                            </font><br>` : ''}
                                                        </td>
                                                        <td style="padding:5px;vertical-align:top;text-align:right;padding-bottom:20px; width: 20%;">
                                                            <font style="vertical-align: inherit;margin-bottom:25px;">
                                                                <font style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px; ">&nbsp;</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;" class="invoice-id">${sale.order_number}</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;" class="invoice-id">${dateStr}</font>
                                                            </font><br>
                                                            ${(sale.quotation_status !== 'quotation' && sale.quotation_status !== 'home_quotation') ? `
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;color:#2E7D32;font-weight: 400;" class="payment-status">${sale.payment_status.charAt(0).toUpperCase() + sale.payment_status.slice(1)}</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="text-transform: capitalize; vertical-align: inherit;font-size: 14px;color:#2E7D32;font-weight: 400;" class="order-method">${sale.payment_method}</font>
                                                            </font><br>` : ''}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>`;

                        // Check if GST should be applied
                        const showTaxes = sale.gst_option === 'with_gst';

                        // Only show product header if products exist
                        if (items && items.length > 0) {
                            // Generate header row based on GST option
                            if (showTaxes) {
                                productRows += `
                                        <tr class="heading " style="background: #F3F2F7;">
                                            <td style="padding: 8px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; ">
                                                Product Name
                                            </td>
                                            <td style="padding: 8px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; text-align: center; width: 8%;">
                                                QTY
                                            </td>
                                            <td style="padding: 8px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; text-align: right; width: 12%;">
                                                Price
                                            </td>
                                            <td style="padding: 8px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; text-align: center; width: 10%;">
                                                Discount
                                            </td>
                                            <td style="padding: 8px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; text-align: center; width: 10%;">
                                                TAX
                                            </td>
                                            <td style="padding: 8px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; text-align: right; width: 15%;">
                                                Subtotal
                                            </td>
                                        </tr>`;
                            } else {
                                productRows += `
                                        <tr class="heading " style="background: #F3F2F7;">
                                            <td style="padding: 8px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; ">
                                                Product Name
                                            </td>
                                            <td style="padding: 8px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; text-align: center; width: 8%;">
                                                QTY
                                            </td>
                                            <td style="padding: 8px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; text-align: right; width: 15%;">
                                                Price
                                            </td>
                                            <td style="padding: 8px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; text-align: right; width: 15%;">
                                                Subtotal
                                            </td>
                                            <td style="padding: 8px;"></td>
                                            <td style="padding: 8px;"></td>
                                        </tr>`;
                            }

                            items.forEach((item) => {
                            const product = item.product;
                            let productName = product.full_name || product.name || 'Product';
                            const hasConfig = product.configuration_json ? true : false;
                            const nameIsGeneric = (product.name || '').trim().toLowerCase() === 'custom product';
                            if ((sale.quotation_status === 'home_quotation' || hasConfig || nameIsGeneric) && nameIsGeneric) {
                                let parts = [];
                                let seriesName = product.category ? product.category.name : '';
                                if (seriesName) parts.push(seriesName.replace(/\s*Series\s*/i, ''));
                                if (product.frame_material) parts.push(product.frame_material);
                                if (product.module) parts.push(product.module);
                                if (product.socket) parts.push(product.socket);
                                if (product.frame_color) parts.push(product.frame_color);
                                
                                if (parts.length > 0) {
                                    productName = parts.join('  ');
                                }
                            }
                            const taxAmount =
                                0; // You can calculate tax if required from tax_ids
                            const discount = sale.discount || 0;

                            let imagePath = '';
                            let imageBasePath = '{{ env('ImagePath') }}';

                            try {
                                const images = JSON.parse(product.images);

                                if (Array.isArray(images) && images.length > 0 && images[0]) {
                                    imagePath = `${imageBasePath}/storage/${images[0]}`;
                                } else {
                                    imagePath =
                                        `${imageBasePath}/admin/assets/img/product/noimage.png`;
                                }
                            } catch (e) {
                                imagePath =
                                    `${imageBasePath}/admin/assets/img/product/noimage.png`; // fallback
                            }
                            
                            // Use product.svg icon for Home Automation items specifically
                            if (sale.quotation_status === 'home_quotation') {
                                imagePath = `{{ asset('admin/assets/img/icons/product.svg') }}`;
                            }

                            const unitPrice = formatCurrency(item.price, response
                                .currency_symbol, response.currency_position);
                            const totalAmount = formatCurrency(item.total_amount, response
                                .currency_symbol, response.currency_position);


                            // Check if GST should be applied
                            const showTaxes = sale.gst_option === 'with_gst';

                            // Configuration details will be shown globally at the bottom
                            let configDetailsHTML = '';
                            if (sale.quotation_status === 'home_quotation' || hasConfig || product.name === 'Custom Product') {
                                let discPerc = item.discount || 0;
                                let discAmt = item.discount_amount || 0;
                                if (discPerc > 0 || discAmt > 0) {
                                    configDetailsHTML += `<div style="font-size: 12px; color: #28c76f; margin-top: 5px; font-weight: 500;">Disc: ${discPerc}% (Amt: ${formatCurrency(discAmt, response.currency_symbol, response.currency_position)})</div>`;
                                }
                                
                                const configMap = {
                                    conf_switches_6a: '6A SW',
                                    conf_switches_16a: '16A SW',
                                    conf_switch_2way: 'TW SW',
                                    conf_switches_heavy: 'HV SW',
                                    conf_switches_curtain: 'Curtain SW',
                                    conf_switch_dimmer_2: '2DIM SW',
                                    conf_socket_6a: '6A SK',
                                    conf_socket_16a: '16A SK',
                                    conf_fan_reg: 'Fan Regulator',
                                    conf_door_bell: 'Door Bell',
                                    conf_scene_ctrl: 'SC',
                                    conf_panel_color: 'Panel Color',
                                    conf_frame_color: 'Frame Color',
                                    conf_icon_color: 'Icon Color',
                                    conf_door_lock: 'Digital Door Lock',
                                    conf_room: 'Room',
                                    conf_location_in_room: 'Location',
                                    conf_custom_icon: 'Custom Icon',
                                    conf_technology: 'Technology',
                                    conf_curtain_motor: 'Curtain Motor',
                                    conf_curtain_type: 'Type',
                                    conf_curtain_capacity: 'Capacity',
                                    conf_curtain_track_type: 'Curtain Track Type',
                                    conf_track_size: 'Track Size'
                                };
                                const details = [];
                                
                                let prodConfig = {};
                                try {
                                    if (product.configuration_json) {
                                        prodConfig = typeof product.configuration_json === 'string' ? JSON.parse(product.configuration_json) : product.configuration_json;
                                    }
                                } catch(e) {}
                                
                                const keyMapping = {
                                    conf_switches_6a: 'switches_6a',
                                    conf_switches_16a: 'switches_16a',
                                    conf_switch_2way: 'switches_2way',
                                    conf_switches_heavy: 'switches_heavy',
                                    conf_switches_curtain: 'switches_curtain',
                                    conf_switch_dimmer_2: 'switch_dimmer_2',
                                    conf_socket_6a: 'socket_6a',
                                    conf_socket_16a: 'socket_16a',
                                    conf_fan_reg: 'fan_reg',
                                    conf_door_bell: 'door_bell',
                                    conf_scene_ctrl: 'scene_ctrl',
                                    conf_panel_color: 'panel_color',
                                    conf_frame_color: 'frame_color',
                                    conf_icon_color: 'icon_color',
                                    conf_door_lock: 'door_lock',
                                    conf_room: 'room',
                                    conf_location_in_room: 'location_in_room',
                                    conf_custom_icon: 'custom_icon',
                                    conf_technology: 'technology',
                                    conf_curtain_motor: 'curtain_motor',
                                    conf_curtain_type: 'curtain_type',
                                    conf_curtain_capacity: 'curtain_capacity',
                                    conf_curtain_track_type: 'curtain_track_type',
                                    conf_track_size: 'track_size'
                                };
                                
                                for (const [key, label] of Object.entries(configMap)) {
                                    let val = item[key];
                                    if (val === undefined || val === null || val === '') {
                                        val = prodConfig[keyMapping[key]];
                                    }
                                    if (val && val !== '0' && val !== 0 && val !== 'No' && val !== 'DC') {
                                        details.push(`<b>${label}:</b> ${val}`);
                                    }
                                }
                                
                                if (item.is_wifi) {
                                    details.push(`<b>Wifi:</b> ${item.wifi_price || 1275}`);
                                }
                                if (details.length > 0) {
                                    configDetailsHTML += `<div style="font-size: 11px; color: #666; margin-top: 4px; line-height: 1.4; white-space: normal; word-break: break-word;">${details.join(' | ')}</div>`;
                                }
                            }

                            // Generate product row with conditional tax display
                            let productRow = `
                                <tr class="details" style="border-bottom:1px solid #E9ECEF;">
                                   <td style="padding: 10px; vertical-align: top;">
                                        <div class="d-flex align-items-start text-decoration-none text-dark">
                                            ${sale.quotation_status !== 'home_quotation' ? `<img src="${imagePath}" alt="img" class="me-2" style="width:40px; height:40px; object-fit: cover; border-radius: 4px;">` : ''}
                                            <div style="display: flex; flex-direction: column;">
                                                <a href="/product-view/${product.id}" class="text-dark"><strong>${productName}</strong></a>
                                                ${configDetailsHTML}
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 10px;vertical-align: top;text-align: center;">${item.quantity}</td>
                                    <td style="padding: 10px;vertical-align: top;text-align: right;">${unitPrice}</td>`;

                            // Add tax and subtotal columns if GST is enabled
                            if (showTaxes) {
                                // Calculate discount and tax for this item
                                const itemDiscount = 0; // You might need to adjust this based on your discount logic
                                const itemTax = 0; // You might need to adjust this based on your tax logic

                                productRow += `
                                    <td style="padding: 10px;vertical-align: top;text-align: center;">${itemDiscount}%</td>
                                    <td style="padding: 10px;vertical-align: top;text-align: center;">${itemTax}%</td>
                                    <td style="padding: 10px;vertical-align: top;text-align: right;">${totalAmount}</td>`;
                            } else {
                                productRow += `
                                    <td style="padding: 10px;vertical-align: top;text-align: right;">${totalAmount}</td>
                                    <td style="padding: 10px;"></td>
                                    <td style="padding: 10px;"></td>`;
                            }

                            productRow += `</tr>`;

                            productRows += productRow;
                            });
                        }

                        // Add labour items if they exist
                        if (response.labour_items && Array.isArray(response.labour_items) && response.labour_items.length > 0) {
                            // Determine colspan based on product table structure (main table is 6 columns)
                            const mainTableColspan = 6;

                            productRows += `
                                <tr class="heading">
                                    <td colspan="${mainTableColspan}" style="padding: 10px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; text-align: center; border-top: 2px solid #E9ECEF;">
                                        LABOUR ITEMS
                                    </td>
                                </tr>
                                <tr class="heading" style="background: #F3F2F7;">
                                    <td style="padding: 8px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; ">
                                        Labour Item
                                    </td>
                                    <td style="padding: 8px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; text-align: right; width: 15%;">
                                        Price
                                    </td>
                                    <td style="padding: 8px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; text-align: center; width: 10%;">
                                        QTY
                                    </td>
                                    <td style="padding: 8px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; text-align: right; width: 15%;">
                                        Total
                                    </td>
                                    <td style="padding: 8px;"></td>
                                    <td style="padding: 8px;"></td>
                                </tr>`;

                            response.labour_items.forEach((item, index) => {
                                // Handle both object and array formats
                                const labourItemName = (item.labour_item && item.labour_item.item_name)
                                    || (item.labourItem && item.labourItem.item_name)
                                    || 'Labour Item';
                                const qty = item.qty || item.quantity || 0;
                                const price = item.price || 0;
                                const unitPrice = formatCurrency(price, response.currency_symbol, response.currency_position);
                                const totalAmount = formatCurrency(qty * price, response.currency_symbol, response.currency_position);

                                productRows += `
                                    <tr class="details" style="border-bottom:1px solid #E9ECEF;">
                                        <td style="padding: 10px; vertical-align: top;">
                                            ${labourItemName}
                                        </td>
                                        <td style="padding: 10px;vertical-align: top;text-align: right;">${unitPrice}</td>
                                        <td style="padding: 10px;vertical-align: top;text-align: center;">${qty}</td>
                                        <td style="padding: 10px;vertical-align: top;text-align: right;">${totalAmount}</td>
                                        <td style="padding: 10px;"></td>
                                        <td style="padding: 10px;"></td>
                                    </tr>`;
                            });
                        }

                        $("#product-details").html(productRows);
                        
                        // Render Global Configuration at the bottom left
                        let globalConfigDetails = [];
                        const mapping = {
                            'switches_6a': 'Switches (6A)',
                            'switches_16a': 'Switches (16A)',
                            'switch_2way': '2Way Switch',
                            'switches_heavy': 'HV Switches',
                            'switches_curtain': 'Curtain Switches',
                            'switch_dimmer_2': '2 Dimmer Switch',
                            'socket_6a': 'Socket (6A)',
                            'socket_16a': 'Socket (16A)',
                            'fan_reg': 'Fan Regulator',
                            'door_bell': 'Door Bell',
                            'scene_controller': 'Scene Ctrl',
                            'scene_ctrl': 'Scene Ctrl',
                            'panel_color': 'Panel Color',
                            'frame_color': 'Frame Color',
                            'digital_door_lock': 'Digital Door Lock',
                            'door_lock': 'Digital Door Lock',
                            'room': 'Room',
                            'location_room': 'Location in Room',
                            'location_in_room': 'Location in Room',
                            'custom_icon': 'Custom Icon',
                            'technology': 'Technology'
                        };

                        let globalConfigSource = response.quotation_configuration;
                        
                        // If no quotation configuration, fallback to the first item's configuration if it exists
                        if (!globalConfigSource && items && items.length > 0 && items[0].product && items[0].product.configuration_json) {
                            try {
                                let parsed = JSON.parse(items[0].product.configuration_json);
                                if (parsed && Object.keys(parsed).length > 0) {
                                    globalConfigSource = parsed;
                                }
                            } catch (e) {}
                        }

                        if (globalConfigSource) {
                            for (const [key, label] of Object.entries(mapping)) {
                                if (globalConfigSource[key] !== null && globalConfigSource[key] !== undefined && globalConfigSource[key] !== '') {
                                    globalConfigDetails.push(`${label}: ${globalConfigSource[key]}`);
                                }
                            }
                        }

                        // if (globalConfigDetails.length > 0 && sale.quotation_status !== 'quotation') {
                        //     $("#order-configuration-content").html(`
                        //         <div style="font-size: 12px; color: #555; background: #f8f9fa; padding: 15px; border-radius: 6px; line-height: 1.8;">
                        //          ${globalConfigDetails.join(' | ')}
                        //         </div>
                        //     `);
                        // } else {
                        //     $("#order-configuration-content").empty();
                        // }
                        $("#order-configuration-content").empty();

                        // Update delivery buttons visibility based on quotation_status
                        updateDeliveryButtons(sale.quotation_status);
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching sales details:", error);
                    }
                });
            }

            // Function to update delivery buttons visibility
            function updateDeliveryButtons(quotationStatus) {
                const deliveryBtn = $('.page-btn').find('a[href*="/delivery/"]').not('.showDeliveryChallan');
                const deliveryChallanBtn = $('.page-btn').find('.showDeliveryChallan');

                if (quotationStatus && quotationStatus !== 'quotation') {
                    deliveryBtn.show();
                    deliveryChallanBtn.show();
                } else {
                    deliveryBtn.hide();
                    deliveryChallanBtn.hide();
                }
            }

            // Delivery Challan button click handler
            $(document).on('click', '.showDeliveryChallan', function(e) {
                e.preventDefault();
                const orderId = $(this).data('order-id') || $("#selse_id").val();
                if (orderId) {
                    window.open(`/sales/delivery/challan/pdf/${orderId}`, '_blank');
                }
            });
        });
    </script>
@endpush
