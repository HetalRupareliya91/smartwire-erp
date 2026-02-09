@extends('layout.app')

@section('title', 'Delivery')

@section('content')
    <style>
        .total-order ul li h5 {
            font-size: 12px;
        }

        .invoice-box {
            overflow-x: auto;
        }

        .invoice-box table {
            width: 100%;
            border-collapse: collapse;
        }


        /* Product Name Column - Allow Wrapping */
        .invoice-box table tbody tr.details td:nth-child(2) {
            white-space: normal !important;
            word-wrap: break-word;
            word-break: break-word;
            max-width: 300px;
        }

        .invoice-box table tbody tr.details td:nth-child(2) a {
            word-wrap: break-word;
            word-break: break-word;
            white-space: normal;
            max-width: 100%;
        }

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
            .invoice-box table tr.heading td:nth-child(2),
            .invoice-box table tr.details td:nth-child(2) {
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
                <h4>Delivery</h4>

            </div>
            <div class="page-btn d-flex">
                <a href="{{ route('sales.details', $view_id) }}" class="btn btn-primary me-2">
                    <i class="fa fa-file"></i> Details
                </a>
                <a href="{{ route('sales.invoice', $view_id) }}" class="btn btn-info me-2" style="color: white !important;">
                    <i class="fa fa-file"></i> Invoice
                </a>
                <a href="{{ route('sales.invoice.pdf', $view_id) }}" target="_blank" class="btn btn-danger me-2">
                    <i class="fa fa-file-pdf"></i> Print Invoice
                </a>
                <a href="javascript:void(0);" id="showDeliveryChallan" class="btn btn-success me-2" title="Delivery Challan" style="display: inline-flex; align-items: center; gap: 5px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 2H14L18 6V22H6V2Z" stroke="currentColor" stroke-width="2"/>
                        <path d="M14 2V6H18" stroke="currentColor" stroke-width="2"/>
                        <path d="M12 10V16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M9 13L12 16L15 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Delivery Challan
                </a>
                <a href="{{ route('sales.list') }}" class="btn btn-added">
                    Back
                </a>
            </div>
        </div>
        <form id="deliveryForm" action="/api/delivery" method="POST">
            @csrf
            <input type="hidden" name="order_id" id="order_id" value="{{ $view_id }}">
            <div class="card">
                <div class="card-body">
                    <div id="deliveryStatusIndicator" class="text-end" style="font-size: 14px;">
                        <!-- Delivery status will be populated here by JavaScript -->
                    </div>
                    <input type="hidden" name="selse_id" id="selse_id" value="{{ $view_id }}">

                    <div class="invoice-box table-height"
                        style="max-width: 1600px;width:100%;overflow: auto;margin:15px auto;padding: 0;font-size: 14px;line-height: 24px;color: #555;">
                        <table cellpadding="0" cellspacing="0" style="width: 100%;line-height: inherit;text-align: left;">
                            <tbody id="product-details">
                                <tr class="top">
                                    <td colspan="7" style="padding: 5px;vertical-align: top;">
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
                                                                style="vertical-align: inherit;font-size: 14px;font-weight: 400;"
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
                                                                Order Info</font>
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
                                <tr class="heading " style="background: #F3F2F7;">
                                    <td
                                        style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; ">
                                        <input type="checkbox" id="selectAll" /> Select All
                                    </td>
                                    <td
                                        style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; ">
                                        Product Name
                                    </td>
                                    <td
                                        style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; ">
                                        Ordered QTY
                                    </td>
                                    <td
                                        style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; ">
                                        Deliver QTY
                                    </td>
                                    <td
                                        style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; ">
                                        Price
                                    </td>
                                    <td
                                        style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; ">
                                        Discount
                                    </td>
                                    <td
                                        style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; ">
                                        Subtotal
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="row">
                            <div class="col-lg-6 table_view">
                                <div class="total-order w-100 max-widthauto m-auto mb-4">
                                </div>
                            </div>
                            @php
                                $subtotal = $totalAmount;
                                $discountPercentage = $sales->discount ?? 0;
                                $discountAmount = ($subtotal * $discountPercentage) / 100;

                                // ✅ Apply discount before tax
                                $taxableAmount = $subtotal - $discountAmount;

                                $taxDetails = [];
                                $totalTaxAmount = 0;

                                foreach ($taxes as $tax) {
                                    $taxAmount = ($taxableAmount * $tax->tax_rate) / 100;
                                    $taxDetails[] = [
                                        'name' => $tax->tax_name,
                                        'rate' => $tax->tax_rate,
                                        'amount' => $taxAmount,
                                    ];
                                    $totalTaxAmount += $taxAmount;
                                }

                                $finalTotal = $taxableAmount + $totalTaxAmount;
                            @endphp

                            <div class="col-lg-6">
                                <div class="total-order w-100 max-widthauto m-auto mb-4" data-currency-symbol="{{ $currencySymbol }}" data-currency-position="{{ $currencyPosition }}">
                                    <ul>
                                        <li>
                                            <h4>Subtotal (<span class="total-items">{{ array_sum(array_column($sales->order_items->toArray(), 'quantity')) }}</span> items)</h4>
                                            <h5 class="subtotal-amount">
                                                @if ($currencyPosition === 'left')
                                                    {{ $currencySymbol }}{{ number_format($subtotal, 2) }}
                                                @else
                                                    {{ number_format($subtotal, 2) }}{{ $currencySymbol }}
                                                @endif
                                            </h5>
                                        </li>

                                        <li>
                                            <h4>Discount</h4>
                                            <h5 class="discount-amount" data-discount-percentage="{{ $discountPercentage }}">
                                                {{ $discountPercentage }}%
                                                <br>
                                                (
                                                @if ($currencyPosition === 'left')
                                                    {{ $currencySymbol }}{{ number_format($discountAmount, 2) }}
                                                @else
                                                    {{ number_format($discountAmount, 2) }}{{ $currencySymbol }}
                                                @endif
                                                )
                                            </h5>
                                        </li>

                                        <li>
                                            <h4>After Discount</h4>
                                            <h5 class="after-discount-amount">
                                                @if ($currencyPosition === 'left')
                                                    {{ $currencySymbol }}{{ number_format($subtotal - $discountAmount, 2) }}
                                                @else
                                                    {{ number_format($subtotal - $discountAmount, 2) }}{{ $currencySymbol }}
                                                @endif
                                            </h5>
                                        </li>


                                        @if (isset($sales->gst_option) && $sales->gst_option === 'with_gst')

                                            @foreach ($taxDetails as $tax)
                                                <li>
                                                    <h4>{{ $tax['name'] }} Tax</h4>
                                                    <h5 class="tax-amount" data-tax-rate="{{ $tax['rate'] }}">
                                                        {{ $tax['rate'] }}%
                                                        <br>
                                                        (@if ($currencyPosition === 'left')
                                                            {{ $currencySymbol }}{{ number_format($tax['amount'], 2) }}
                                                        @else
                                                            {{ number_format($tax['amount'], 2) }}{{ $currencySymbol }}
                                                        @endif)
                                                    </h5>
                                                </li>
                                            @endforeach
                                        @endif

                                        <li class="total">
                                            <h4>Total</h4>
                                            <h5 class="total-amount">
                                                @if ($currencyPosition === 'left')
                                                    {{ $currencySymbol }}{{ number_format($finalTotal, 2) }}
                                                @else
                                                    {{ number_format($finalTotal, 2) }}{{ $currencySymbol }}
                                                @endif
                                            </h5>
                                        </li>

                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div id="deliveryFormActions" class="text-end mt-3">
                        <button type="submit" class="btn btn-submit text-white" style="background-color: #2f198a;" id="submitDeliveryBtn">
                            <span id="buttonText">Submit Delivery</span>
                            <span id="buttonLoader" style="display: none;">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                Processing...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
@push('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush
@push('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
$(document).ready(function() {
    const authToken = localStorage.getItem("authToken");
    const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
    const sales_id = $("#selse_id").val();

    // DOM Elements cache
    const $document = $(document);
    const $deliveryForm = $('#deliveryForm');
    const $productDetails = $("#product-details");
    const $selectAll = $('#selectAll');
    const $selectAllHeader = $('#selectAllHeader');
    const $deliveryStatusIndicator = $('#deliveryStatusIndicator');
    const $buttonText = $('#buttonText');
    const $buttonLoader = $('#buttonLoader');
    const $submitDeliveryBtn = $('#submitDeliveryBtn');
    const $showDeliveryChallan = $('#showDeliveryChallan');

    // Initialize - FIXED: Correct function name
    if (sales_id) {
        fetchSalesDetails(sales_id); // FIXED: Changed from fetchsalseDetails to fetchSalesDetails
    }

    // Event Delegation
    $selectAll.on('change', handleSelectAll);
    $selectAllHeader.on('change', handleSelectAll);
    $document.on('change', 'input[name="selected_products[]"]', handleCheckboxChange);
    $document.on('input', '.deliver-qty', handleQtyChange);
    $deliveryForm.on('submit', handleFormSubmit);
    $showDeliveryChallan.on('click', handleShowChallan);

    // Functions
    function handleSelectAll() {
        const isChecked = $(this).prop('checked');
        $('input[name="selected_products[]"]:not(:disabled)').prop('checked', isChecked);
        updateSubtotal();
        updateDeliveryStatusIndicator();
    }

    function handleCheckboxChange() {
        if (!$(this).is(':disabled')) {
            updateSubtotal();
        }
        updateDeliveryStatusIndicator();
    }

    function handleQtyChange() {
        updateSubtotal();
        updateDeliveryStatusIndicator();
    }

    function formatCurrency(amount, symbol = '₹', position = 'left') {
        return position === 'left'
            ? `${symbol}${parseFloat(amount).toFixed(2)}`
            : `${parseFloat(amount).toFixed(2)}${symbol}`;
    }

    function updateSubtotal() {
        let subtotal = 0;
        let totalItems = 0;

        // Get currency settings
        const $subtotalContainer = $('.total-order').first();
        let currencySymbol = '₹';
        let currencyPosition = 'left';

        if ($subtotalContainer.length) {
            currencySymbol = $subtotalContainer.data('currency-symbol') || currencySymbol;
            currencyPosition = $subtotalContainer.data('currency-position') || currencyPosition;
        } else {
            const $subtotalElement = $('.subtotal-amount').first();
            const text = $subtotalElement.text();
            if (text.endsWith('₹')) {
                currencySymbol = '₹';
                currencyPosition = 'right';
            }
        }

        // Calculate subtotal
        $('input[name^="deliver_qty"]').each(function() {
            const $input = $(this);
            const nameAttr = $input.attr('name');
            const match = nameAttr.match(/\[(\d+)\]/);

            if (match) {
                const productId = match[1];
                const deliveryQty = parseFloat($input.val()) || 0;
                const price = parseFloat($input.data('product-price')) || 0;
                const productSubtotal = deliveryQty * price;

                // Update product subtotal
                $(`.product-subtotal-${productId}`).text(
                    formatCurrency(productSubtotal, currencySymbol, currencyPosition)
                );

                // Add to total if checked and not disabled
                const $checkbox = $(`input[name="selected_products[]"][value="${productId}"]`);
                if ($checkbox.is(':checked') && !$input.is(':disabled')) {
                    subtotal += productSubtotal;
                    totalItems += deliveryQty;
                }
            }
        });

        // Update displays
        $('.total-items').text(totalItems);
        $('.subtotal-amount').text(formatCurrency(subtotal, currencySymbol, currencyPosition));

        // Calculate discount
        const $discountElement = $('.discount-amount').first();
        let discountPercentage = $discountElement.data('discount-percentage') || 0;

        if (!discountPercentage) {
            const discountMatch = $discountElement.text().match(/([0-9.]+)%/);
            discountPercentage = discountMatch ? parseFloat(discountMatch[1]) : 0;
        }

        const discountAmount = subtotal * (discountPercentage / 100);
        const afterDiscount = subtotal - discountAmount;

        $('.discount-amount').html(
            `${discountPercentage}%<br>(${formatCurrency(discountAmount, currencySymbol, currencyPosition)})`
        );
        $('.after-discount-amount').text(formatCurrency(afterDiscount, currencySymbol, currencyPosition));

        // Calculate tax
        let totalTax = 0;
        $('.tax-amount').each(function() {
            const $taxElement = $(this);
            let taxRate = $taxElement.data('tax-rate') || 0;

            if (!taxRate) {
                const taxMatch = $taxElement.text().match(/([0-9.]+)%/);
                taxRate = taxMatch ? parseFloat(taxMatch[1]) : 0;
            }

            const taxAmount = afterDiscount * (taxRate / 100);
            totalTax += taxAmount;

            $taxElement.html(
                `${taxRate}%<br>(${formatCurrency(taxAmount, currencySymbol, currencyPosition)})`
            );
        });

        // Update final total
        const finalTotal = afterDiscount + totalTax;
        $('.total-amount').text(formatCurrency(finalTotal, currencySymbol, currencyPosition));
    }

    function updateDeliveryStatusIndicator() {
        const $deliveryInputs = $('input[name^="deliver_qty"]');
        const totalProducts = $deliveryInputs.length;
        let deliveredProducts = 0;

        $deliveryInputs.each(function() {
            if ($(this).is(':disabled')) deliveredProducts++;
        });

        let statusHtml = '<span style="color: black;">Status:</span> ';

        if (totalProducts === 0) {
            statusHtml += '<span style="color: #6c757d;">No products found</span>';
        } else if (deliveredProducts === totalProducts) {
            statusHtml += '<span style="color: #28a745;">Delivered</span>';
        } else if (deliveredProducts > 0) {
            statusHtml += '<span style="color: #ffc107;">Partially Delivered</span>';
        } else {
            statusHtml += '<span style="color: #dc3545;">Pending</span>';
        }

        $deliveryStatusIndicator.html(statusHtml);
    }

    function fetchSalesDetails(salesId)
    {
        // Fetching sales details for ID: salesId
        $.ajax({
            url: `/api/getsalseById/${salesId}`,
            type: "GET",
            dataType: "json",
            data: { selectedSubAdminId },
            headers: { "Authorization": "Bearer " + authToken },
            success: function(response) {
                // Sales details response handling
                if (!response.sales) {
                    console.error('No sales data in response');
                    return;
                }

                const sale = response.sales;
                const companyInfo = response.company_info;
                const items = sale.order_items;

                // Extract only date (YYYY-MM-DD)
                let dateStr = sale.created_at;
                if (dateStr) {
                    dateStr = dateStr.split(' ')[0];
                }
                sale.formatted_date = dateStr;

                // Update customer info
                updateCustomerInfo(sale, companyInfo);

                // Build product table
                const productRows = buildProductRows(sale, items, response);
                $productDetails.html(productRows);

                // Sales details loaded successfully
                // Load previous deliveries
                loadPreviousDeliveries(salesId);

                // Initialize UI
                updateSubtotal();
                updateDeliveryStatusIndicator();

                // Re-bind selectAllHeader since it's newly created
                $('#selectAllHeader').off('change').on('change', handleSelectAll);
            },
            error: function(xhr, status, error) {
                console.error("Error fetching sales details:", error);
                console.error("Status:", status);
                console.error("XHR:", xhr);
            }
        });
    }

    function updateCustomerInfo(sale, companyInfo) {
        const customerName = sale.user_name || "walk-in-customer";
        const customerPhone = sale.user_phone || "N/A";
        const paymentStatus = sale.payment_status.charAt(0).toUpperCase() + sale.payment_status.slice(1);

        $(".customer-name").text(customerName);
        $(".customer-phone").text(customerPhone);
        $(".invoice-id").text(sale.order_number);
        $(".payment-status").text(paymentStatus);
        $(".order-status").text("Completed");

        // Update GST/PAN if available
        if (sale.user && sale.user.gst_number) {
            $('.gst-no').html(`<strong>GST No:</strong> ${sale.user.gst_number}`);
        }
        if (sale.user && sale.user.pan_number) {
            $('.pan-no').html(`<strong>PAN No:</strong> ${sale.user.pan_number}`);
        }
    }

    function buildProductRows(sale, items, response) {
        let productRows = createCustomerAndOrderRows(sale, response.company_info);
        let allProductsDelivered = true;

        items.forEach((item) => {
            const orderedQty = parseFloat(item.quantity);
            const deliveredQty = parseFloat(item.delivered_quantity || 0);
            const isFullyDelivered = deliveredQty >= orderedQty;

            if (!isFullyDelivered) allProductsDelivered = false;

            productRows += createProductRow(item, sale, response, isFullyDelivered);
        });

        // Add delivery status row
        if (allProductsDelivered && items.length > 0) {
            $('#deliveryFormActions').hide();
            productRows += `
                <tr>
                    <td colspan="7" style="padding: 20px; text-align: center; color: green; font-weight: bold;">
                        All products have been delivered!
                    </td>
                </tr>`;
        } else {
            $('#deliveryFormActions').show();
        }

        // Add previous deliveries section
        productRows += `
            <tr>
                <td colspan="7" style="padding: 10px;">
                    <h4 class="mb-2">Previous Deliveries</h4>
                    <div id="previous-deliveries" style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 0; border-radius: 4px; background-color: #f9f9f9;">
                        Loading previous deliveries...
                    </div>
                </td>
            </tr>`;

        return productRows;
    }

    function createCustomerAndOrderRows(sale, companyInfo) {
        const paymentStatus = sale.payment_status.charAt(0).toUpperCase() + sale.payment_status.slice(1);

        return `
            <tr class="top">
                <td colspan="7" style="padding: 5px;vertical-align: top;">
                    <table style="width: 100%;line-height: inherit;text-align: left;" class="product-list">
                        <tbody>
                            <tr>
                                <td style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px; width: 30%; white-space: normal;">
                                    <font style="vertical-align: inherit;margin-bottom:25px;">
                                        <font style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px;">Customer Info</font>
                                    </font><br>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;word-wrap: break-word;word-break: break-word;white-space: normal;max-width: 100%;" class="customer-name">${sale.user_name || "walk-in-customer"}</font>
                                    </font><br>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;word-wrap: break-word;word-break: break-word;white-space: normal;max-width: 100%;" class="customer-address">${sale.user_address || "N/A"}</font>
                                    </font><br>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;" class="customer-phone">${sale.user_phone || "N/A"}</font>
                                    </font><br>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;" class="gst-no">
                                            <strong>GST No:</strong> ${sale.user && sale.user.gst_number ? sale.user.gst_number : "N/A"}
                                        </font>
                                    </font><br>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;" class="pan-no">
                                            <strong>PAN No:</strong> ${sale.user && sale.user.pan_number ? sale.user.pan_number : "N/A"}
                                        </font>
                                    </font><br>
                                </td>
                                <td style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px; width: 30%; white-space: normal;">
                                    <font style="vertical-align: inherit;margin-bottom:25px;">
                                        <font style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px;">Company Info</font>
                                    </font><br>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;word-wrap: break-word;word-break: break-word;white-space: normal;max-width: 100%;">${companyInfo.name || "DGT"}</font>
                                    </font><br>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;word-wrap: break-word;word-break: break-word;white-space: normal;max-width: 100%;">${companyInfo.email || ""}</font>
                                    </font><br>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;">${companyInfo.phone || ""}</font>
                                    </font><br>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;word-wrap: break-word;word-break: break-word;white-space: normal;max-width: 100%;">${companyInfo.address || ""}</font>
                                    </font><br>
                                </td>
                                <td style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px; width: 20%;">
                                    <font style="vertical-align: inherit;margin-bottom:25px;">
                                        <font style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px;">Order Info</font>
                                    </font><br>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;">Order Number</font>
                                    </font><br>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;">Order Date</font>
                                    </font><br>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;">Payment Status</font>
                                    </font><br>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;">Payment Method</font>
                                    </font><br>
                                </td>
                                <td style="padding:5px;vertical-align:top;text-align:right;padding-bottom:20px; width: 20%;">
                                    <font style="vertical-align: inherit;margin-bottom:25px;">
                                        <font style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px;">&nbsp;</font>
                                    </font><br>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;" class="invoice-id">#${sale.order_number}</font>
                                    </font><br>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;" class="invoice-id">${sale.formatted_date}</font>
                                    </font><br>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;font-size: 14px;color:#2E7D32;font-weight: 400;" class="payment-status">${paymentStatus}</font>
                                    </font><br>
                                    <font style="vertical-align: inherit;">
                                        <font style="text-transform: capitalize; vertical-align: inherit;font-size: 14px;color:#2E7D32;font-weight: 400;" class="order-method">${sale.payment_method}</font>
                                    </font><br>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr class="heading" style="background: #F3F2F7;">
                <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px;">
                    <input type="checkbox" id="selectAllHeader" /> Select All
                </td>
                <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px;">
                    Product Name
                </td>
                <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px;">
                    Ordered QTY
                </td>
                <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px;">
                    Deliver QTY
                </td>
                <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px;">
                    Price
                </td>
                <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px;">
                    Discount
                </td>
                <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px;">
                    Item Subtotal
                </td>
            </tr>`;
    }

    function createProductRow(item, sale, response, isFullyDelivered) {
        const product = item.product;
        const orderedQty = parseFloat(item.quantity);
        const deliveredQty = parseFloat(item.delivered_quantity || 0);
        const initialDeliveryQty = isFullyDelivered ? 0 : (orderedQty - deliveredQty);
        const productSubtotal = initialDeliveryQty * item.price;

        const unitPrice = formatCurrency(item.price, response.currency_symbol, response.currency_position);
        const formattedProductSubtotal = formatCurrency(productSubtotal, response.currency_symbol, response.currency_position);
        const productNameDisplay = product.full_name || product.name || 'N/A';
        const imagePath = getProductImage(product);

        return `
            <tr class="details" style="border-bottom:1px solid #E9ECEF; ${isFullyDelivered ? 'background-color: #f0f8ff;' : ''}">
                <td style="padding: 10px; vertical-align: top;">
                    <input class="mt-2" type="checkbox" name="selected_products[]" value="${item.id}" ${isFullyDelivered ? 'checked disabled' : ''} />
                    <input type="hidden" name="product_ids[]" value="${item.id}" />
                    ${isFullyDelivered ? '<span style="color: blue; font-weight: bold;">✓</span>' : ''}
                </td>
                <td style="padding: 10px; vertical-align: top; white-space: normal; word-wrap: break-word; word-break: break-word; max-width: 300px;">
                    <a href="/product-view/${product.id}" class="d-flex align-items-center text-decoration-none text-dark" style="word-wrap: break-word; word-break: break-word; white-space: normal;">
                        <img src="${imagePath}" alt="img" class="me-2" style="width:40px; height:40px; flex-shrink: 0;">
                        <span style="word-wrap: break-word; word-break: break-word; white-space: normal;">${productNameDisplay}</span>
                    </a>
                </td>
                <td style="padding: 10px;vertical-align: top;">${item.quantity}</td>
                <td style="padding: 10px;vertical-align: top;">
                    <input type="number" name="deliver_qty[${item.id}]" 
                           value="${initialDeliveryQty}" 
                           min="0" 
                           max="${orderedQty - deliveredQty}" 
                           class="form-control deliver-qty" 
                           style="width: 80px;" 
                           data-product-price="${item.price}"
                           data-product-id="${item.id}"
                           ${isFullyDelivered ? 'disabled' : ''} />
                </td>
                <td style="padding: 10px;vertical-align: top;">${unitPrice}</td>
                <td style="padding: 10px;vertical-align: top;">${sale.discount || 0}%</td>
                <td style="padding: 10px;vertical-align: top;" class="product-subtotal-${item.id}">${formattedProductSubtotal}</td>
            </tr>`;
    }

    function getProductImage(product) {
        const imageBasePath = '{{ env('ImagePath') }}';
        let imagePath = `${imageBasePath}/admin/assets/img/product/noimage.png`;

        try {
            const images = JSON.parse(product.images);
            if (Array.isArray(images) && images.length > 0 && images[0]) {
                imagePath = `${imageBasePath}/storage/${images[0]}`;
            }
        } catch (e) {
            // Use default image
        }

        return imagePath;
    }

    function loadPreviousDeliveries(orderId)
    {
        // Loading previous deliveries
        // Loading previous deliveries for order: orderId
        $.ajax({
            url: `/api/deliveries/${orderId}`,
            type: "GET",
            headers: { "Authorization": "Bearer " + authToken },
            success: function(response) {
                // Previous deliveries response handling
                const $container = $('#previous-deliveries');

                if (response.status && response.deliveries && response.deliveries.length > 0) {
                    let deliveryHtml = '<table style="width: 100%; border-collapse: collapse; margin-bottom: 0;">';
                    deliveryHtml += '<thead style="background-color: #f3f2f7;"><tr><th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;">Product</th><th style="padding: 10px; text-align: right; border-bottom: 1px solid #ddd;">Delivered Qty</th><th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;">Date</th></tr></thead>';
                    deliveryHtml += '<tbody>';

                    response.deliveries.forEach((delivery, index) => {
                        const rowStyle = index % 2 === 0 ? 'background-color: #fff;' : 'background-color: #f8f9fa;';
                        const productNameDisplay = delivery.product_full_name || delivery.product_name || 'N/A';

                        deliveryHtml += `
                            <tr style="${rowStyle}">
                                <td style="padding: 8px; vertical-align: top;">${productNameDisplay}</td>
                                <td style="padding: 8px; vertical-align: top; text-align: right;">${delivery.delivered_quantity}</td>
                                <td style="padding: 8px; vertical-align: top;">${delivery.delivered_at}</td>
                            </tr>`;
                    });

                    deliveryHtml += '</tbody></table>';
                    $container.html(deliveryHtml);
                    $container.scrollTop($container[0].scrollHeight);
                } else {
                    $container.html('<p style="margin: 0; padding: 10px; text-align: center; color: #666;">No previous deliveries found for this order.</p>');
                }

                updateDeliveryStatusIndicator();
            },
            error: function(xhr, status, error) {
                console.error("Error loading deliveries:", error);
                console.error("Status:", status);
                console.error("XHR:", xhr);
                $('#previous-deliveries').html('<p style="margin: 0; padding: 10px; text-align: center; color: #666;">Error loading previous deliveries.</p>');
                updateDeliveryStatusIndicator();
            }
        });
    }

    function handleFormSubmit(e) {
        e.preventDefault();

        const selectedProducts = getSelectedProducts();

        if (selectedProducts.length === 0) {
            showAlert('warning', 'No Products Selected', 'Please select at least one product to deliver.');
            return;
        }

        showConfirmationDialog();
    }

    function getSelectedProducts() {
        const selectedProducts = [];
        $('input[name="selected_products[]"]:checked:not(:disabled)').each(function() {
            selectedProducts.push($(this).val());
        });
        return selectedProducts;
    }

    function showConfirmationDialog() {
        Swal.fire({
            title: 'Confirm Delivery Submission',
            text: 'Are you sure you want to submit this delivery?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2f198a',
            cancelButtonColor: '#ff9f43',
            confirmButtonText: 'Yes, Submit!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                submitDelivery();
            }
        });
    }

    function submitDelivery() {
        // Show loading state
        $buttonText.hide();
        $buttonLoader.show();
        $submitDeliveryBtn.prop('disabled', true);

        const selectedProducts = getSelectedProducts();

        if (selectedProducts.length === 0) {
            resetButtonState();
            showAlert('warning', 'No Products Selected', 'Please select at least one product to deliver.');
            return;
        }

        // Prepare delivery data
        const deliveryData = {};
        selectedProducts.forEach(function(productId) {
            deliveryData[productId] = $(`input[name="deliver_qty[${productId}]"]`).val();
        });

        // Submit data
        $.ajax({
            url: '/api/delivery',
            method: 'POST',
            data: {
                order_id: $('#order_id').val(),
                selected_products: selectedProducts,
                delivery_quantities: deliveryData,
                _token: $('input[name="_token"]').val()
            },
            headers: { "Authorization": "Bearer " + authToken },
            success: function(response) {
                resetButtonState();

                if (response.status) {
                    showAlert('success', 'Success!', 'Delivery recorded successfully!', true, true);
                } else {
                    showAlert('error', 'Error', response.message);
                }
            },
            error: function(xhr) {
                resetButtonState();
                showAlert('error', 'Error', 'An error occurred while processing the delivery.');
            }
        });
    }

    function resetButtonState() {
        $buttonText.show();
        $buttonLoader.hide();
        $submitDeliveryBtn.prop('disabled', false);
    }

    function showAlert(icon, title, text, redirect = false, showPdf = false) {
        Swal.fire({
            icon: icon,
            title: title,
            text: text,
            confirmButtonText: 'OK',
            confirmButtonColor: '#2f198a'
        }).then((result) => {
            if (result.isConfirmed) {
                if (showPdf) {
                    const orderId = $('#order_id').val();
                    if (orderId) {
                        window.open(`/sales/delivery/challan/pdf/${orderId}`, '_blank');
                    }
                }
                if (redirect) {
                    window.location.href = "{{ route('sales.list') }}";
                }
            }
        });
    }

    function handleShowChallan(e) {
        e.preventDefault();
        const orderId = $('#order_id').val();
        if (orderId) {
            window.open(`/sales/delivery/challan/pdf/${orderId}`, '_blank');
        }
    }
});
</script>

@endpush
