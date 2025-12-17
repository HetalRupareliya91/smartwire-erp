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

        .invoice-box table td {
            white-space: nowrap;
        }

        /* Adjust columns for mobile, keep same layout */
        @media (max-width: 767px) {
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
            <div class="page-btn">
                <div class="row">
                    <div class="col-auto">
                        <a href="javascript:void(0);" id="showDeliveryChallan" class="btn btn-added" style="padding: 10px;">
                            <i class="fas fa-download"></i>
                        </a>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('sales.list') }}" class="btn btn-added">
                             Back
                        </a>
                    </div>
                </div>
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
                        <button type="submit" class="btn btn-submit text-white" style="background-color: #ff9f43;" id="submitDeliveryBtn">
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
            var authToken = localStorage.getItem("authToken");
            const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");

            let salse_id = $("#selse_id").val();

            if (salse_id) {
                fetchsalseDetails(salse_id);
            }

            // Select All functionality - only select enabled checkboxes
            $('#selectAll').on('change', function() {
                $('input[name="selected_products[]"]:not(:disabled)').prop('checked', this.checked);
                updateSubtotal(); // Update subtotal when selecting all
                updateDeliveryStatusIndicator(); // Update delivery status indicator
            });

            // Handle individual checkbox changes
            $(document).on('change', 'input[name="selected_products[]"]', function() {
                // Only update subtotal if the checkbox is not disabled
                if (!$(this).is(':disabled')) {
                    updateSubtotal(); // Update subtotal when individual checkbox changes
                }
                // Update delivery status indicator
                updateDeliveryStatusIndicator();
            });

            // Handle delivery quantity changes
            $(document).on('input', '.deliver-qty', function() {
                updateSubtotal();
                // Update delivery status indicator
                updateDeliveryStatusIndicator();
            });

            function formatCurrency(amount, symbol = '₹', position = 'left') {
                amount = parseFloat(amount).toFixed(2);
                return position === 'left' ? `${symbol}${amount}` : `${amount}${symbol}`;
            }

            function updateSubtotal() {
                let subtotal = 0;
                let totalItems = 0;
                
                // Get currency settings from the page
                let currencySymbol = '₹';
                let currencyPosition = 'left';
                
                // Try to get currency settings from data attributes (more reliable)
                const subtotalContainer = $('.total-order').first();
                if (subtotalContainer.length > 0) {
                    const symbol = subtotalContainer.data('currency-symbol');
                    const position = subtotalContainer.data('currency-position');
                    
                    if (symbol) currencySymbol = symbol;
                    if (position) currencyPosition = position;
                } else {
                    // Fallback to parsing from existing elements
                    const subtotalElement = $('.subtotal-amount').first();
                    if (subtotalElement.length > 0) {
                        const text = subtotalElement.text();
                        if (text.startsWith('₹')) {
                            currencySymbol = '₹';
                            currencyPosition = 'left';
                        } else if (text.endsWith('₹')) {
                            currencySymbol = '₹';
                            currencyPosition = 'right';
                        }
                    }
                }
                
                // Calculate subtotal based on delivery quantities
                $('input[name^="deliver_qty"]').each(function() {
                    const nameAttr = $(this).attr('name');
                    const match = nameAttr.match(/\[(\d+)\]/);
                    if (match) {
                        const productId = match[1];
                        const deliveryQty = parseFloat($(this).val()) || 0;
                        
                        // Extract price from data attribute
                        const price = parseFloat($(this).data('product-price')) || 0;
                        
                        // Calculate product subtotal
                        const productSubtotal = deliveryQty * price;
                        const formattedProductSubtotal = formatCurrency(productSubtotal, currencySymbol, currencyPosition);
                        
                        // Update individual product subtotal
                        $(`.product-subtotal-${productId}`).text(formattedProductSubtotal);
                        
                        // Only include in total subtotal if checkbox is checked and not disabled
                        const checkbox = $(`input[name="selected_products[]"][value="${productId}"]`);
                        const isDisabled = $(this).is(':disabled');
                        
                        // Include in total if checkbox is checked and not disabled
                        if (checkbox.is(':checked') && !isDisabled) {
                            subtotal += productSubtotal;
                            totalItems += deliveryQty;
                        }
                        // If it's a fully delivered product (disabled), don't include in total even if checkbox is checked
                        else if (isDisabled) {
                            // Don't add to total
                        }
                    }
                });
                
                // Update the total subtotal display
                $('.total-items').text(totalItems);
                $('.subtotal-amount').text(formatCurrency(subtotal, currencySymbol, currencyPosition));
                
                // Get discount percentage from the page
                let discountPercentage = 0;
                const discountElement = $('.discount-amount').first();
                if (discountElement.length > 0) {
                    // Get discount percentage from data attribute (more reliable)
                    discountPercentage = parseFloat(discountElement.data('discount-percentage')) || 0;
                    
                    // Fallback to parsing from text if data attribute is not available
                    if (discountPercentage === 0) {
                        const discountText = discountElement.text();
                        const discountMatch = discountText.match(/([0-9.]+)%/);
                        if (discountMatch) {
                            discountPercentage = parseFloat(discountMatch[1]) || 0;
                        }
                    }
                }
                
                // Calculate discount amount
                const discountAmount = subtotal * (discountPercentage / 100);
                
                // Calculate after discount amount
                const afterDiscount = subtotal - discountAmount;
                
                // Update discount display
                const formattedDiscountAmount = formatCurrency(discountAmount, currencySymbol, currencyPosition);
                $('.discount-amount').html(`${discountPercentage}%<br>(${formattedDiscountAmount})`);
                
                // Update after discount display
                const formattedAfterDiscount = formatCurrency(afterDiscount, currencySymbol, currencyPosition);
                $('.after-discount-amount').text(formattedAfterDiscount);
                
                // Get tax information from the page
                let totalTax = 0;
                $('.tax-amount').each(function() {
                    // Get tax rate from data attribute (more reliable)
                    let taxRate = parseFloat($(this).data('tax-rate')) || 0;
                    
                    // Fallback to parsing from text if data attribute is not available
                    if (taxRate === 0) {
                        const taxText = $(this).text();
                        const taxMatch = taxText.match(/([0-9.]+)%/);
                        if (taxMatch) {
                            taxRate = parseFloat(taxMatch[1]) || 0;
                        }
                    }
                    
                    const taxAmount = afterDiscount * (taxRate / 100);
                    const formattedTaxAmount = formatCurrency(taxAmount, currencySymbol, currencyPosition);
                    
                    // Update tax display
                    $(this).html(`${taxRate}%<br>(${formattedTaxAmount})`);
                    totalTax += taxAmount;
                });
                
                // Calculate final total
                const finalTotal = afterDiscount + totalTax;
                
                // Update final total display
                const formattedFinalTotal = formatCurrency(finalTotal, currencySymbol, currencyPosition);
                $('.total-amount').text(formattedFinalTotal);
            }

            function updateDeliveryStatusIndicator() {
                // Count total products and delivered products
                let totalProducts = 0;
                let deliveredProducts = 0;
                
                // Loop through all product rows
                $('input[name^="deliver_qty"]').each(function() {
                    const isDisabled = $(this).is(':disabled');
                    totalProducts++;
                    
                    if (isDisabled) {
                        deliveredProducts++;
                    }
                });
                
                // Update the delivery status indicator with simplified format
                const statusIndicator = $('#deliveryStatusIndicator');
                
                if (totalProducts === 0) {
                    statusIndicator.html('<span style="color: black;">Status:</span> <span style="color: #6c757d;">No products found</span>');
                } else if (deliveredProducts === totalProducts) {
                    statusIndicator.html('<span style="color: black;">Status:</span> <span style="color: #28a745;">Delivered</span>');
                } else if (deliveredProducts > 0) {
                    statusIndicator.html('<span style="color: black;">Status:</span> <span style="color: #ffc107;">Partially Delivered</span>');
                } else {
                    statusIndicator.html('<span style="color: black;">Status:</span> <span style="color: #dc3545;">Pending</span>');
                }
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
                        const dateStr = response.order_items[0].date;
                        const dateObj = new Date(dateStr);

                        // Options for the formatter
                        const options = {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit',
                            hour12: true
                        };

                        // Using Intl.DateTimeFormat
                        // const formattedDate = new Intl.DateTimeFormat('en-GB', options).format(dateObj);
                        // if (response.error) {
                        //     console.error(response.error);
                        //     return;
                        // }

                        const sale = response.sales;
                        // console.log(sale.user.gst_number);
                        const company_info = response.company_info;



                        // Update customer and invoice info
                        $(".customer-name").text(sale.user_name || "walk-in-customer");
                        $(".customer-phone").text(sale.user_phone || "N/A");
                        $(".invoice-id").text(sale.order_number);
                        $(".payment-status").text(sale.payment_status.charAt(0).toUpperCase() + sale
                            .payment_status.slice(1));
                        $(".order-status").text("Completed"); // or dynamically from status if available

                        // Populate product rows
                        const items = sale.order_items;
                        let productRows = `
                                    <tr class="top">
                                        <td colspan="7" style="padding: 5px;vertical-align: top;">
                                            <table style="width: 100%;line-height: inherit;text-align: left;" class="product-list">
                                                <tbody>
                                                    <tr>
                                                        <td style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px">
                                                            <font style="vertical-align: inherit;margin-bottom:25px;">
                                                                <font style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px; ">Customer Info</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;" class="customer-name">${sale.user_name || "walk-in-customer"}</font>
                                                            </font><br>

                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;" class="customer-phone">${sale.user_phone || "N/A"}</font>
                                                            </font><br>

                                                             <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;" class="gst-no">
                                                                    <strong>GST No:</strong> ${sale.user.gst_number || "--"}
                                                                </font>
                                                            </font><br>

                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;" class="pan-no">
                                                                    <strong>PAN No:</strong> ${sale.user.pan_number || "--"}
                                                                </font>
                                                            </font><br>

                                                        </td>
                                                       <td style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px">
                                                            <font style="vertical-align: inherit;margin-bottom:25px;">
                                                                <font style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px; ">Company Info</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;"> ${company_info.name || "DGT"} </font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;"> ${company_info.email || ""}</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;">${company_info.phone || ""}</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;"> ${company_info.address || ""}</font>
                                                            </font><br>
                                                        </td>
                                                        <td style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px">
                                                            <font style="vertical-align: inherit;margin-bottom:25px;">
                                                                <font style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px; ">Order Info</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;"> Order Number  </font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;"> Order Date  </font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;"> Payment Status</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;">Payment Method</font>
                                                            </font><br>
                                                        </td>
                                                        <td style="padding:5px;vertical-align:top;text-align:right;padding-bottom:20px">
                                                            <font style="vertical-align: inherit;margin-bottom:25px;">
                                                                <font style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px; ">&nbsp;</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;" class="invoice-id">#${sale.order_number}</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;" class="invoice-id">${sale.created_at}</font>
                                                            </font><br>
                                                            <font style="vertical-align: inherit;">
                                                                <font style="vertical-align: inherit;font-size: 14px;color:#2E7D32;font-weight: 400;" class="payment-status">${sale.payment_status.charAt(0).toUpperCase() + sale.payment_status.slice(1)}</font>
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
                                    <tr class="heading " style="background: #F3F2F7;">
                                        <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; ">
                                            <input type="checkbox" id="selectAllHeader" /> Select All
                                        </td>
                                        <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; ">
                                            Product Name
                                        </td>
                                        <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; ">
                                            Ordered QTY
                                        </td>
                                        <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; ">
                                            Deliver QTY
                                        </td>
                                        <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; ">
                                            Price
                                        </td>
                                        <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; ">
                                            Discount
                                        </td>
                                        <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; ">
                                            Item Subtotal
                                        </td>
                                    </tr>`;
                        
                        // Track if all products are fully delivered
                        let allProductsDelivered = true;
                        let displayedProducts = 0;
                        
                        items.forEach((item, index) => {
                            const product = item.product;
                            const taxAmount =
                                0; // You can calculate tax if required from tax_ids
                            const discount = sale.discount || 0;
                            
                            // Check if product is fully delivered
                            const orderedQuantity = parseFloat(item.quantity);
                            const deliveredQuantity = parseFloat(item.delivered_quantity || 0);
                            const isFullyDelivered = deliveredQuantity >= orderedQuantity;
                            
                            // If not fully delivered, we still have products to deliver
                            if (!isFullyDelivered) {
                                allProductsDelivered = false;
                            }
                            
                            // Always display products, even fully delivered ones
                            displayedProducts++;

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

                            const unitPrice = formatCurrency(item.price, response
                                .currency_symbol, response.currency_position);
                            const totalAmount = formatCurrency(item.total_amount, response
                                .currency_symbol, response.currency_position);


                            // Calculate initial subtotal for this product
                            const initialDeliveryQty = isFullyDelivered ? 0 : (item.quantity - deliveredQuantity);
                            const productSubtotal = initialDeliveryQty * item.price;
                            const formattedProductSubtotal = formatCurrency(productSubtotal, response.currency_symbol, response.currency_position);
                            
                            // let orderSubtotal = 0;
                            // Build product name with all attributes
                            let productNameWithAttributes = product.name || 'N/A';
                            
                            if (product.quantity_type) {
                                productNameWithAttributes += ' ' + product.quantity_type.quantity_type;
                            }
                            
                            if (product.shape) {
                                productNameWithAttributes += ' ' + product.shape.shape_name;
                            }
                            
                            if (product.body_color) {
                                productNameWithAttributes += ' ' + product.body_color.color_name;
                            }
                            
                            if (product.power_connector) {
                                productNameWithAttributes += ' ' + product.power_connector.power_connector_name;
                            }
                            
                            if (product.surge) {
                                productNameWithAttributes += ' ' + product.surge.surge_name;
                            }
                            
                            if (product.temparature) {
                                productNameWithAttributes += ' ' + product.temparature.temparature_name;
                            }
                            
                            if (product.size) {
                                productNameWithAttributes += ' ' + product.size.size_name;
                            }
                            
                            productRows += `
                                <tr class="details" style="border-bottom:1px solid #E9ECEF; ${isFullyDelivered ? 'background-color: #f0f8ff;' : ''}">
                                    <td style="padding: 10px; vertical-align: top;">
                                        <input class="mt-2" type="checkbox" name="selected_products[]" value="${item.id}" ${isFullyDelivered ? 'checked disabled' : ''} />
                                        <input type="hidden" name="product_ids[]" value="${item.id}" />
                                        ${isFullyDelivered ? '<span style="color: blue; font-weight: bold;">✓</span>' : ''}
                                    </td>
                                   <td style="padding: 10px; vertical-align: top;">
                                        <a href="/product-view/${product.id}" class="d-flex align-items-center text-decoration-none text-dark">
                                            <img src="${imagePath}" alt="img" class="me-2" style="width:40px; height:40px;">
                                            ${productNameWithAttributes}
                                        </a>
                                    </td>
                                    <td style="padding: 10px;vertical-align: top;">${item.quantity}</td>
                                    <td style="padding: 10px;vertical-align: top;">
                                        <input type="number" name="deliver_qty[${item.id}]" 
                                               value="${initialDeliveryQty}" 
                                               min="0" 
                                               max="${item.quantity - deliveredQuantity}" 
                                               class="form-control deliver-qty" 
                                               style="width: 80px;" 
                                               data-product-price="${item.price}"
                                               data-product-id="${item.id}"
                                               ${isFullyDelivered ? 'disabled' : ''} />
                                    </td>
                                    <td style="padding: 10px;vertical-align: top;">${unitPrice}</td>
                                    <td style="padding: 10px;vertical-align: top;">${discount}%</td>
                                    <td style="padding: 10px;vertical-align: top;" class="product-subtotal-${item.id}">${formattedProductSubtotal}</td>
                                </tr>`;
                        });
                        
                        // If all products are delivered, hide the form
                        if (allProductsDelivered && displayedProducts > 0) {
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
                        
                        // Add existing deliveries section
                        productRows += `
                            <tr>
                                <td colspan="7" style="padding: 10px;">
                                    <h4 class="mb-2">Previous Deliveries</h4>
                                    <div id="previous-deliveries" style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 0; border-radius: 4px; background-color: #f9f9f9;">Loading previous deliveries...</div>
                                </td>
                            </tr>`;
                        
                        $("#product-details").html(productRows);

                        // Load previous deliveries
                        loadPreviousDeliveries(salse_id);

                        // Initialize subtotal
                        updateSubtotal();

                        // Select All functionality for header checkbox - only select enabled checkboxes
                        $('#selectAllHeader').on('change', function() {
                            $('input[name="selected_products[]"]:not(:disabled)').prop('checked', this.checked);
                            updateSubtotal(); // Update subtotal when selecting all
                        });
                        
                        // Update delivery status indicator
                        updateDeliveryStatusIndicator();
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching sales details:", error);
                    }
                });
            }

            function loadPreviousDeliveries(orderId) {
                $.ajax({
                    url: `/api/deliveries/${orderId}`,
                    type: "GET",
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        if (response.status && response.deliveries.length > 0) {
                            let deliveryHtml = '<table style="width: 100%; border-collapse: collapse; margin-bottom: 0;">';
                            deliveryHtml += '<thead style="background-color: #f3f2f7;"><tr><th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;">Product</th><th style="padding: 10px; text-align: right; border-bottom: 1px solid #ddd;">Delivered Qty</th><th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;">Date</th></tr></thead>';
                            deliveryHtml += '<tbody>';
                            
                            response.deliveries.forEach((delivery, index) => {
                                // Alternate row colors for better readability
                                const rowStyle = index % 2 === 0 ? 'background-color: #fff;' : 'background-color: #f8f9fa;';
                                deliveryHtml += `
                                    <tr style="${rowStyle}">
                                        <td style="padding: 8px; vertical-align: top;">${delivery.product_name || 'N/A'}</td>
                                        <td style="padding: 8px; vertical-align: top; text-align: right;">${delivery.delivered_quantity}</td>
                                        <td style="padding: 8px; vertical-align: top;">${delivery.delivered_at}</td>
                                    </tr>`;
                            });
                            
                            deliveryHtml += '</tbody></table>';
                            $('#previous-deliveries').html(deliveryHtml);
                            
                            // Scroll to the bottom of the previous deliveries container
                            const container = $('#previous-deliveries');
                            container.scrollTop(container[0].scrollHeight);
                        } else {
                            $('#previous-deliveries').html('<p style="margin: 0; padding: 10px; text-align: center; color: #666;">No previous deliveries found for this order.</p>');
                        }
                        
                        // Update delivery status indicator
                        updateDeliveryStatusIndicator();
                    },
                    error: function(xhr, status, error) {
                        $('#previous-deliveries').html('<p style="margin: 0; padding: 10px; text-align: center; color: #666;">Error loading previous deliveries.</p>');
                        console.error("Error loading deliveries:", error);
                        // Update delivery status indicator
                        updateDeliveryStatusIndicator();
                    }
                });
            }

            // Form submission
            $('#deliveryForm').on('submit', function(e) {
                e.preventDefault();
                
                // Show button loader
                $('#buttonText').hide();
                $('#buttonLoader').show();
                $('#submitDeliveryBtn').prop('disabled', true);
                
                // Get selected products (excluding disabled ones)
                let selectedProducts = [];
                $('input[name="selected_products[]"]:checked:not(:disabled)').each(function() {
                    selectedProducts.push($(this).val());
                });

                if (selectedProducts.length === 0) {
                    // Hide button loader
                    $('#buttonText').show();
                    $('#buttonLoader').hide();
                    $('#submitDeliveryBtn').prop('disabled', false);
                    
                    // Show SweetAlert error message
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Products Selected',
                        text: 'Please select at least one product to deliver.',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                // Get delivery quantities
                let deliveryData = {};
                selectedProducts.forEach(function(productId) {
                    let qty = $(`input[name="deliver_qty[${productId}]"]`).val();
                    deliveryData[productId] = qty;
                });

                // Submit the form
                $.ajax({
                    url: '/api/delivery',
                    method: 'POST',
                    data: {
                        order_id: $('#order_id').val(),
                        selected_products: selectedProducts,
                        delivery_quantities: deliveryData,
                        _token: $('input[name="_token"]').val()
                    },
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        if (response.status) {
                            // Hide button loader
                            $('#buttonText').show();
                            $('#buttonLoader').hide();
                            $('#submitDeliveryBtn').prop('disabled', false);
                            
                            // Show SweetAlert success message
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: 'Delivery recorded successfully!',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = "{{ route('sales.list') }}";
                                }
                            });
                        } else {
                            // Hide button loader
                            $('#buttonText').show();
                            $('#buttonLoader').hide();
                            $('#submitDeliveryBtn').prop('disabled', false);
                            
                            // Show SweetAlert error message
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message,
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr) {
                        // Hide button loader
                        $('#buttonText').show();
                        $('#buttonLoader').hide();
                        $('#submitDeliveryBtn').prop('disabled', false);
                        
                        // Show SweetAlert error message
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred while processing the delivery.',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });
            
            // Handle Show Delivery Challan button click
            $('#showDeliveryChallan').on('click', function(e) {
                e.preventDefault();
                const orderId = $('#order_id').val();
                if (orderId) {
                    // Open delivery challan in a new tab/window
                    window.open(`/sales/delivery/challan/${orderId}`, '_blank');
                }
            });
        });
    </script>
@endpush