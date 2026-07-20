@extends('layout.app')

@section('title', ' Purchase Return')

@section('content')
<style>
    /* ── Default: show table, hide cards (desktop) ── */
    .return-table-wrapper {
        display: block;
    }
    .return-cards-wrapper {
        display: none;
    }

    /* ── Mobile: hide table, show cards ── */
    @media screen and (max-width: 768px) {
        .form-group {
            margin-bottom: 15px !important;
        }
        .return-table-wrapper {
            display: none !important;
        }
        .return-cards-wrapper {
            display: block !important;
        }
    }

    @media screen and (min-width: 769px) and (max-width: 1280px) {
        td.productimgname a {
            display: flex !important;
            align-items: flex-start !important;
        }
        span.pro_purhcaes {
            min-width: 0;
            white-space: normal !important;
            word-break: break-word !important;
            overflow-wrap: anywhere !important;
        }
        .category-word-break {
            min-width: 0;
            max-width: 160px;
            white-space: normal !important;
            word-break: break-word !important;
            overflow-wrap: anywhere !important;
        }
    }

    @media screen and (min-width: 1281px) {
        td.productimgname a {
            display: flex !important;
            align-items: flex-start !important;
        }
        td.productimgname {
            max-width: 520px;
        }
        span.pro_purhcaes {
            min-width: 0;
            white-space: normal !important;
            word-break: break-word !important;
            overflow-wrap: anywhere !important;
        }
        .category-word-break {
            min-width: 0;
            max-width: 220px;
            white-space: normal !important;
            word-break: break-word !important;
            overflow-wrap: anywhere !important;
        }
    }

    /* ── Card styles ── */
    .return-product-card {
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 14px;
        margin-bottom: 14px;
        background: #fff;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06);
    }
    .return-product-card .card-product-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f0f0f0;
        text-decoration: none;
        color: inherit;
    }
    .return-product-card .card-product-header img {
        width: 52px;
        height: 52px;
        object-fit: cover;
        border-radius: 6px;
        flex-shrink: 0;
    }
    .return-product-card .card-product-header .product-title {
        font-weight: 600;
        font-size: 14px;
        color: #1b2850;
        line-height: 1.4;
    }
    .return-product-card .card-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        font-size: 13px;
        border-bottom: 1px solid #f9f9f9;
    }
    .return-product-card .card-row .card-label {
        color: #6b7280;
        font-weight: 500;
    }
    .return-product-card .card-row .card-value {
        font-weight: 600;
        color: #1b2850;
    }
    .return-product-card .card-row .card-value input.form-control {
        width: 90px;
        text-align: right;
        display: inline-block;
        padding: 4px 8px;
    }
    .return-product-card .card-subtotal {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 2px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        font-size: 14px;
        font-weight: 700;
        color: #2f198a;
    }
</style>

<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Create Purchase Return</h4>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <!-- Invoice Number Select -->
                <div class="col-lg-6 col-sm-6 col-6">
                    <div class="form-group">
                        <label>Invoice Number</label>
                        <select class="form-control select2 invoice_id" name="invoice_id" id="invoice_id" required>
                            <option value="">Select Invoice Number</option>
                            @foreach ($invoices as $invoice)
                            <option value="{{ $invoice->id }}">{{ $invoice->invoice_number }}</option>
                            @endforeach
                        </select>

                    </div>
                </div>

                <!-- Vendor Name Input -->
                <div class="col-lg-6 col-sm-6 col-6">
                    <div class="form-group">
                        <label>Vendor Name</label>
                        <input type="text" name="vendor_name" id="vendor_name" class="form-control"
                            placeholder="Vendor Name" readonly>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="return-table-wrapper table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Category </th>
                                <th>Grand Total (₹)</th>
                                <th>QTY </th>
                                <th>Sub Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- rows injected by JS -->
                        </tbody>
                    </table>
                </div>
                <!-- Mobile card layout -->
                <div class="return-cards-wrapper" id="purchase-cards-body"></div>
            </div>
            <div class="row">
                <div class="col-lg-12 float-md-right">
                    <div class="total-order" id="tax-details">
                        <ul>
                            <li id="subtotal-row">
                                <h4>Sub Total</h4>
                                <h5>
                                    @if ($currencyPosition === 'left')
                                    {{ $currencySymbol }} <span id="subtotal">0.00</span>
                                    @else
                                    <span id="subtotal">0.00</span> {{ $currencySymbol }}
                                    @endif
                                </h5>
                            </li>

                            <li id="discount-row">
                                <h4>Discount (<span id="discount-percentage">0.00</span>%)</h4>
                                <h5>
                                    @if ($currencyPosition === 'left')
                                    {{ $currencySymbol }} <span id="discount-amount">0.00</span>
                                    @else
                                    <span id="discount-amount">0.00</span> {{ $currencySymbol }}
                                    @endif
                                </h5>
                            </li>

                            <li id="shipping-row">
                                <h4>Shipping</h4>
                                <h5>
                                    @if ($currencyPosition === 'left')
                                    {{ $currencySymbol }} <span id="shipping">0.00</span>
                                    @else
                                    <span id="shipping">0.00</span> {{ $currencySymbol }}
                                    @endif
                                </h5>
                            </li>

                            <li class="total" id="grand-total-row">
                                <h4>Grand Total</h4>
                                <h5>
                                    @if ($currencyPosition === 'left')
                                    {{ $currencySymbol }} <span id="grand-total">0.00</span>
                                    @else
                                    <span id="grand-total">0.00</span> {{ $currencySymbol }}
                                    @endif
                                </h5>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <a href="javascript:void(0);" class="btn btn-submit me-2">Submit</a>
                    <a href="{{ route('purchase.lists') }}" class="btn btn-cancel">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('js')
<script>
    $(document).ready(function() {
        $('.invoice_id').select2({ 
            placeholder: "Select Invoice Number",
            allowClear: true,
            width: '100%' // Ensures it fits the container
        });
    });
</script>

<script>
    let currentTaxDetails = [];
    let currentDiscountPercent = 0;
    let currentRounding = 0;

    let currencySymbol = '₹';
    let currencyPosition = 'left';
            var authToken = localStorage.getItem("authToken");

    $('#invoice_id').on('change', function() {
        let invoiceId = $(this).val();
        if (invoiceId) {
            $.ajax({
                url: '{{ url("api/get-vendor-name") }}/' + invoiceId,
                type: 'GET',
                headers: {
                        "Authorization": "Bearer " + authToken,
                },
                success: function(response) {
                    $('#vendor_name').val(response.vendor_name || '');
                }
            });

            $.ajax({
                url: '{{ url("api/get-invoice-products") }}/' + invoiceId,
                type: 'GET',
                headers: {
                        "Authorization": "Bearer " + authToken,
                },
                success: function(response) {
                    currentTaxDetails = response.taxDetails; // store globally
                    currencySymbol = response.currencySymbol;
                    currencyPosition = response.currencyPosition;
                    currentDiscountPercent = parseFloat(response.totals.discount_per) || 0;
                    currentRounding = parseFloat(response.totals.rounding) || 0;
                    updateProductTable(response.products);
                    updateTaxDetails(currentTaxDetails);
                    updateTotals(response.totals);
                }
            });
        } else {
            $('#vendor_name').val('');
            clearProductTable();
        }
    });

    function formatCurrency(amount) {
        amount = parseFloat(amount).toFixed(2);
        return currencyPosition === 'left' ?
            `${currencySymbol} ${amount}` :
            `${amount} ${currencySymbol}`;
    }

    function parseNumber(value) {
        const normalizedValue = value === undefined || value === null ? 0 : value;
        return parseFloat(normalizedValue.toString().replace(/,/g, '')) || 0;
    }

    function updateProductTable(products) {
        let tableBody = '';
        let cardsHtml = '';

        products.forEach((item, index) => {
            const cleanSubtotal = parseFloat((item.subtotal + '').replace(/,/g, '')) || 0;
            const cleanPrice = parseFloat((item.price + '').replace(/,/g, '')) || 0;

            // ── Desktop table row ──
            tableBody += `
                <tr data-purchase-id="${item.purchase_id}" data-product-id="${item.product_id}">
                    <td class="productimgname">
                        <a href="/product-view/${item.product_id}" style="display: flex; align-items: center; text-decoration: none; color: inherit;">
                            <img src="${item.image}" alt="${item.product_name}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; margin-right: 10px;">
                            <span class="pro_purhcaes">${item.product_name || 'N/A'}</span>
                        </a>
                    </td>
                    <td class="category-word-break">${item.category}</td>
                    <td class="price">${cleanPrice}</td>
                    <td>
                        <input type="number" class="form-control quantity-input" style="width: 80px;" step="1" min="0" max="${item.quantity}" value="${item.quantity}" />
                    </td>
                    <td class="subtotal">${formatCurrency(cleanSubtotal)}</td>
                </tr>`;

            // ── Mobile card ──
            cardsHtml += `
                <div class="return-product-card" data-purchase-id="${item.purchase_id}" data-product-id="${item.product_id}">
                    <a href="/product-view/${item.product_id}" class="card-product-header">
                        <img src="${item.image}" alt="${item.product_name}">
                        <span class="product-title">${item.product_name || 'N/A'}</span>
                    </a>
                    <div class="card-row">
                        <span class="card-label">Category</span>
                        <span class="card-value">${item.category}</span>
                    </div>
                    <div class="card-row">
                        <span class="card-label">Price</span>
                        <span class="card-value">${formatCurrency(cleanPrice)}</span>
                    </div>
                    <div class="card-row">
                        <span class="card-label">Return Qty</span>
                        <span class="card-value">
                            <input type="number" class="form-control quantity-input card-qty-input" style="width:90px;text-align:right;" step="1" min="0" max="${item.quantity}" value="${item.quantity}" data-purchase-id="${item.purchase_id}" data-product-id="${item.product_id}" />
                        </span>
                    </div>
                    <div class="card-subtotal">
                        <span>Subtotal</span>
                        <span class="card-subtotal-value">${formatCurrency(cleanSubtotal)}</span>
                    </div>
                </div>`;
        });

        $('table tbody').html(tableBody);
        $('#purchase-cards-body').html(cardsHtml);
        attachQuantityListeners();
    }

    function attachQuantityListeners() {
        // Desktop table qty inputs
        $('table tbody .quantity-input').off('input').on('input', function() {
            recalcFromTable();
        });

        // Mobile card qty inputs — sync to table row then recalc
        $(document).off('input.purchaseCardSync').on('input.purchaseCardSync', '.card-qty-input', function() {
            const purchaseId = $(this).data('purchase-id');
            const productId  = $(this).data('product-id');
            const val = $(this).val();
            const price = parseFloat($(`table tbody tr[data-purchase-id="${purchaseId}"][data-product-id="${productId}"] .price`).text()) || 0;
            const lineTotal = price * (parseInt(val) || 0);

            // Mirror to table row
            $(`table tbody tr[data-purchase-id="${purchaseId}"][data-product-id="${productId}"] .quantity-input`).val(val);

            // Update card subtotal
            $(this).closest('.return-product-card').find('.card-subtotal-value').text(formatCurrency(lineTotal.toFixed(2)));

            recalcFromTable();
        });
    }

    function recalcFromTable() {
        let subtotal = 0;
        $('table tbody tr').each(function() {
            const $row = $(this);
            const quantity = parseInt($row.find('.quantity-input').val()) || 0;
            $row.next(".quantity-error").remove();
            $row.find(".quantity-error1").remove();

            if (quantity < 0) {
                $row.val(0);
                $row.after('<small class="text-danger quantity-error">Quantity cannot be negative.</small>');
            }
            const price = parseFloat($row.find('.price').text()) || 0;
            const itemSubtotal = price * quantity;

            $row.find('.subtotal').text(formatCurrency(itemSubtotal));
            subtotal += itemSubtotal;
        });

        const discountAmount = (subtotal * currentDiscountPercent) / 100;
        const taxableAmount = Math.max(0, subtotal - discountAmount);

        let taxDetails = currentTaxDetails.map(tax => {
            const taxRate = parseNumber(tax.rate);
            const taxAmount = (taxableAmount * taxRate) / 100;
            return { name: tax.name, rate: taxRate, amount: taxAmount.toFixed(2) };
        });

        updateTaxDetails(taxDetails);

        const taxTotal = taxDetails.reduce((sum, t) => sum + parseFloat(t.amount), 0);
        const shipping = parseNumber($('#shipping').text());
        const grandTotal = taxableAmount + taxTotal + shipping + currentRounding;

        updateTotals({
            subtotal: subtotal.toFixed(2),
            discount_per: currentDiscountPercent.toFixed(2),
            discount_amount: discountAmount.toFixed(2),
            taxes: taxTotal.toFixed(2),
            shipping: shipping.toFixed(2),
            rounding: currentRounding.toFixed(2),
            grand_total: grandTotal.toFixed(2)
        });
    }

    function updateTaxDetails(taxDetails) {
        $('.total-order ul li.tax-row').remove();

        let taxHtml = '';
        taxDetails.forEach(tax => {
            taxHtml += `
                                <li class="tax-row">
                                    <h4>${tax.name} (${tax.rate}%)</h4>
                                    <h5>${formatCurrency(tax.amount)}</h5>
                                </li>`;
        });

        $('#discount-row').after(taxHtml);
    }

    // function updateTotals(totals) {
    //     $('.total-order li').each(function() {
    //         const label = $(this).find('h4').text().trim();
    //         switch (label) {
    //             case 'Sub Total':
    //                 $(this).find('h5').text(formatCurrency(totals.subtotal));
    //                 break;
    //             case 'Shipping':
    //                 $(this).find('h5').text(formatCurrency(totals.shipping));
    //                 break;
    //             case 'Grand Total':
    //                 $(this).find('h5').text(formatCurrency(totals.grand_total));
    //                 break;
    //         }
    //     });
    // }
    function updateTotals(totals) {
        const subtotal = parseNumber(totals.subtotal);
        const shipping = parseNumber(totals.shipping);
        const discountPer = parseNumber(totals.discount_per);
        const discountAmount = parseNumber(totals.discount_amount);
        const grandTotal = parseNumber(totals.grand_total);

        $('#subtotal').text(subtotal.toFixed(2));
        $('#shipping').text(shipping.toFixed(2));
        $('#discount-percentage').text(discountPer.toFixed(2));
        $('#discount-amount').text(discountAmount.toFixed(2));
        $('#grand-total').text(grandTotal.toFixed(2));
    }

    function clearProductTable() {
        $('table tbody').html('');
        $('#purchase-cards-body').html('');
        currentTaxDetails = [];
        currentDiscountPercent = 0;
        currentRounding = 0;
        updateTotals({
            subtotal: '0.00',
            discount_per: '0.00',
            discount_amount: '0.00',
            taxes: '0.00',
            shipping: '0.00',
            rounding: '0.00',
            grand_total: '0.00'
        });
        $('.total-order ul li.tax-row').remove();
    }

    $('.btn-submit').on('click', function() {
        let updates = [];
         let hasNegative = false; 

        $('table tbody tr').each(function() {
            const $row = $(this);
            const purchaseId = $row.data('purchase-id');
            const productId = $row.data('product-id');
            const quantity = parseInt($row.find('.quantity-input').val()) || 0;

            // Check for negative quantity
            if (quantity < 0) {
                hasNegative = true;

                // Show error message under this input (only once)
                if ($row.find(".quantity-error1").length === 0) {
                    $row.find('.quantity-input').after('<small class="text-danger quantity-error1">Quantity cannot be negative.</small>');
                }
            } else {
                $row.find(".quantity-error1").remove(); // remove error if fixed
            }

            // if (purchaseId && productId && quantity > 0) {
            if (purchaseId && productId && !isNaN(quantity)) {
                updates.push({
                    purchase_id: purchaseId,
                    product_id: productId,
                    quantity: quantity
                });
            }
        });

        if (hasNegative) {
            Swal.fire({
                title: 'Invalid Quantity!',
                text: 'One or more quantities are negative. Please correct them before saving.',
                icon: 'error',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
            return; // ❌ stop ajax
        }

        if (updates.length === 0) {
            Swal.fire({
                title: 'Warning!',
                text: 'Please select purchase data.',
                icon: 'warning',
                confirmButtonColor: '#ff9f43',
                confirmButtonText: 'OK'
            });
            return;
        }

        $.ajax({
            url: '{{ url("api/update-quantity") }}',
            method: 'POST',
            headers: {
                        "Authorization": "Bearer " + authToken,
            },
            data: {
                _token: '{{ csrf_token() }}',
                updates: updates
            },
            success: function(res) {
                if (res.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: 'Quantities updated successfully!',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Failed',
                        text: 'Failed to update quantities.',
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while updating quantities.',
                });
            }
        });
    });
</script>

@endpush
