@extends('layout.app')
@section('title', 'Account Ledger')
@section('content')
    <div class="content">
        <style>
            #paymentDetails td.product-name {
                white-space: normal;
                word-break: break-word;
                overflow-wrap: anywhere;
            }

            .ledger-mobile-list,
            .ledger-mobile-item,
            .ledger-mobile-body {
                display: none;
            }

            @media (max-width: 767.98px) {
                .ledger-desktop-table {
                    display: none;
                }

                .ledger-mobile-list {
                    display: block;
                    padding: 12px;
                }

                .ledger-mobile-item {
                    display: block;
                    border: 1px solid #e8ecf4;
                    border-radius: 12px;
                    background: #fff;
                    box-shadow: 0 8px 20px rgba(27, 40, 80, 0.08);
                    overflow: hidden;
                }

                .ledger-mobile-item + .ledger-mobile-item {
                    margin-top: 12px;
                }

                .ledger-mobile-toggle {
                    width: 100%;
                    border: 0;
                    background: transparent;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 12px;
                    padding: 14px 16px;
                    text-align: left;
                }

                .ledger-mobile-toggle-label {
                    display: flex;
                    flex-direction: column;
                    gap: 4px;
                    min-width: 0;
                }

                .ledger-mobile-toggle-title {
                    font-size: 12px;
                    font-weight: 600;
                    color: #6c757d;
                    text-transform: uppercase;
                    letter-spacing: 0.04em;
                }

                .ledger-mobile-toggle-value {
                    font-size: 14px;
                    font-weight: 700;
                    color: #1b2850;
                    word-break: break-word;
                }

                .ledger-mobile-icon {
                    flex-shrink: 0;
                    width: 30px;
                    height: 30px;
                    border-radius: 50%;
                    background: #2F198A;
                    color: #fff;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 20px;
                    font-weight: 700;
                    line-height: 1;
                    transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
                }

                .ledger-mobile-toggle[aria-expanded="true"] .ledger-mobile-icon {
                    background: #2F198A;
                    color: #fff;
                    transform: rotate(180deg);
                }

                .ledger-mobile-body {
                    padding: 0 16px 16px;
                    border-top: 1px solid #eef1f6;
                }

                .ledger-mobile-grid {
                    display: grid;
                    gap: 10px;
                    margin-top: 14px;
                }

                .ledger-mobile-field {
                    border: 1px solid #edf1f7;
                    border-radius: 10px;
                    background: #f9fbff;
                    padding: 10px 12px;
                }

                .ledger-mobile-field-label {
                    display: block;
                    font-size: 11px;
                    font-weight: 600;
                    color: #6c757d;
                    text-transform: uppercase;
                    letter-spacing: 0.04em;
                    margin-bottom: 4px;
                }

                .ledger-mobile-field-value {
                    display: block;
                    font-size: 14px;
                    font-weight: 600;
                    color: #1b2850;
                    word-break: break-word;
                }
            }
        </style>
        <div class="page-header">
            <div class="page-title">
                <h4>Account Ledger</h4>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <!-- View PDF & Excel buttons -->
                <div class="d-flex justify-content-end mb-3">
                    <button type="button" class="btn btn-sm me-2 text-white btn-danger" id="viewPdfBtn">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </button>
                    <button type="button" class="btn btn-sm text-white btn-success" id="viewCsvBtn">
                        <i class="fas fa-file-csv"></i> Export Excel
                    </button>
                </div>
                <form id="appointmentForm">
                    <div class="row">
                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Type</label>
                                <select name="type" id="type" class="form-control">
                                    <option value="">Select Type</option>
                                    <option value="customer">Customer</option>
                                    <option value="vendor">Vendor</option>
                                </select>
                            </div>
                        </div>

                        <!-- Customer Dropdown -->
                        <div class="col-lg-3 col-sm-6 col-6" id="customerDropdown" style="display: none;">
                            <div class="form-group">
                                <label>Customer Name</label>
                                <select name="customer_id" id="customer_id" class="form-control select2 Name">
                                    <option value="">Select Customer</option>
                                    <option value="all">All Customers</option>
                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id ?? 'null' }}">
                                            {{ $customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="text-danger error-customer_id"></span>
                            </div>
                        </div>

                        <!-- Vendor Dropdown -->
                        <div class="col-lg-3 col-sm-6 col-6" id="vendorDropdown" style="display: none;">
                            <div class="form-group">
                                <label>Vendor Name</label>
                                <select name="vendor_id" id="vendor_id" class="form-control select2 Name">
                                    <option value="">Select Vendor</option>
                                    <option value="all">All Vendors</option>
                                    @foreach ($vendors as $vendor)
                                        <option value="{{ $vendor->id ?? 'null' }}">
                                            {{ $vendor->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="text-danger error-vendor_id"></span>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Month</label>
                                <select name="month" id="month" class="form-control select2 Name">
                                    <option value="">Select Month</option>
                                    <option value="all">All Months</option> {{-- ✅ Added --}}
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}">
                                            {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                        </option>
                                    @endfor
                                </select>
                                <span class="text-danger error-month"></span>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Year</label>
                                <select name="year" id="year" class="form-control select2 Name">
                                    <option value="">Select Year</option>
                                    @foreach ($years as $year)
                                        <option value="{{ $year }}" {{ $year == now()->year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="text-danger error-year"></span>
                            </div>
                        </div>
                        {{-- <div class="col-lg-2 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Vehicle Number</label>
                                <input type="text" name="vehicle_number" id="vehicle_number" class="form-control">
                                <span class="text-danger error-vehicle_number"></span>
                            </div>
                        </div> --}}
                    </div>
                </form>
                <div id="paymentDetails">
                    <!-- Payment details will be displayed here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Products Modal -->
    <div class="modal fade" id="productsModal" tabindex="-1" role="dialog" aria-labelledby="productsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content border-0 shadow" style="border-radius: 8px;">
                <div class="modal-header bg-white" style="border-bottom: 1px solid #eef1f6;">
                    <h5 class="modal-title" id="productsModalLabel" style="color: #1b2850; font-weight: 700;">Products - <span id="modalInvoiceNo"></span></h5>
                    <button type="button" class="close text-danger border-0 bg-transparent" data-bs-dismiss="modal" aria-label="Close" style="font-size: 1.5rem; font-weight: 700;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 5%;">#</th>
                                    <th>Product</th>
                                    <th style="width: 15%;">Qty</th>
                                    <th style="width: 15%;">Price</th>
                                    <th style="width: 15%;">Total</th>
                                </tr>
                            </thead>
                            <tbody id="modalProductsBody">
                                <!-- Products will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const typeSelect = document.getElementById("type");
            const customerDropdown = document.getElementById("customerDropdown");
            const vendorDropdown = document.getElementById("vendorDropdown");

            typeSelect.addEventListener("change", function() {
                if (this.value === "customer") {
                    customerDropdown.style.display = "block";
                    vendorDropdown.style.display = "none";
                } else if (this.value === "vendor") {
                    vendorDropdown.style.display = "block";
                    customerDropdown.style.display = "none";
                } else {
                    customerDropdown.style.display = "none";
                    vendorDropdown.style.display = "none";
                }
            });

        });
        $(document).ready(function() {
            // localStorage.getItem('selectedSubAdminId');
            console.log(localStorage.getItem("selectedSubAdminId"));


            $('.Name').select2({
                placeholder: 'Select an option',
                width: '100%'
            });

            // Trigger fetch when any filter is changed
            $('#customer_id, #vendor_id, #month, #year').on('change', fetchPayments);
            let debounceTimer;

            // $('#vehicle_number').on('input', function() {
            //     clearTimeout(debounceTimer);
            //     debounceTimer = setTimeout(fetchPayments, 500); // Debounce typing
            // });

            $('#customer_id, #vendor_id').on('change', function() {
                const selectedOption = $(this).find(':selected');
                const subbranchId = selectedOption.data('subbranch-id');

                if (subbranchId) {
                    console.log("Selected Sub Branch ID:", subbranchId);

                    // Optional: store it in localStorage for API calls
                    localStorage.setItem("selectedSubBranchId", subbranchId);
                } else {
                    console.log("No subbranch ID found.");
                    localStorage.removeItem("selectedSubBranchId");
                }
            });

            function fetchPayments() {
                var authToken = localStorage.getItem("authToken");
                var type = $('#type').val(); // customer | vendor
                var selectedId = type === 'customer' ? $('#customer_id').val() : $('#vendor_id').val();
                var month = $('#month').val();
                var year = $('#year').val();
                var selectedId = type === 'customer' ? $('#customer_id').val() : $('#vendor_id').val();
                if (!selectedId) {
                    $('#paymentDetails').html('<div class="text-danger">Please select an option.</div>');
                    return;
                }

                $.ajax({
                    url: '/api/get-payment-details',
                    type: 'GET',
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    data: {
                        type: type, // send this!
                        customer_id: type === 'customer' ? $('#customer_id').val() : null,
                        vendor_id: type === 'vendor' ? $('#vendor_id').val() : null,
                        month: month,
                        year: year,
                        // vehicle_number: vehicleNumber,
                        selectedSubAdminId: localStorage.getItem("selectedSubAdminId")
                    },
                    success: function(response) {
                        displayPaymentDetails(response);
                    },
                    error: function(xhr) {
                        $('#paymentDetails').html(
                            '<div class="text-danger">Failed to fetch payment details.</div>');
                    }
                });
            }

            function displayPaymentDetails(data) {
                const currency = data.settings.currency_symbol || '₹';
                const currencyPosition = data.settings.currency_position || 'left';

                function formatCurrency(amount) {
                    return currencyPosition === 'left' ? `${currency}${amount}` : `${amount}${currency}`;
                }

                function formatDate(dateString) {
                    if (!dateString) return '-';
                    const date = new Date(dateString);
                    return date.toLocaleDateString('en-GB', {
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric'
                    }) + ' ' + date.toLocaleTimeString('en-GB', {
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                }

                function capitalize(str) {
                    if (!str) return '-';
                    return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
                }

                function escapeHtml(value) {
                    return String(value ?? '-')
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#039;');
                }

                // ✅ Common product name extractor (mobile view)
                function getProductNames(order) {
                    if (order.items && order.items.length > 0) {
                        return order.items.map(i => i.product?.name || '-').join(', ');
                    } else if (order.products_with_names && order.products_with_names.length > 0) {
                        return order.products_with_names.map(p => p.product_name || '-').join(', ');
                    }
                    return '-';
                }

                // ✅ Desktop view button and json extractor
                function getProductsJSON(order) {
                    let products = [];
                    if (order.items && order.items.length > 0) {
                        products = order.items.map(i => ({
                            name: i.product?.name || '-',
                            qty: i.quantity || 0,
                            price: i.price || 0,
                            total: i.total_amount || 0
                        }));
                    } else if (order.products_with_names && order.products_with_names.length > 0) {
                        products = order.products_with_names.map(p => ({
                            name: p.product_name || '-',
                            qty: p.quantity || 0,
                            price: p.price || 0,
                            total: p.total || 0
                        }));
                    }
                    return escapeHtml(JSON.stringify(products));
                }

                function getProductCount(order) {
                    if (order.items && order.items.length > 0) {
                        return order.items.length;
                    } else if (order.products_with_names && order.products_with_names.length > 0) {
                        return order.products_with_names.length;
                    }
                    return 0;
                }

                function buildMobileDetails(fields) {
                    return fields.map(function(field) {
                        return `
                            <div class="ledger-mobile-field">
                                <span class="ledger-mobile-field-label">${escapeHtml(field.label)}</span>
                                <span class="ledger-mobile-field-value">${escapeHtml(field.value)}</span>
                            </div>`;
                    }).join('');
                }

                function buildMobileItem(nameValue, invoiceNumber, fields) {
                    return `
                        <div class="ledger-mobile-item">
                            <button type="button" class="ledger-mobile-toggle" aria-expanded="false">
                                <span class="ledger-mobile-toggle-label">
                                    <span class="ledger-mobile-toggle-value">${escapeHtml(nameValue)}</span>
                                    <span class="ledger-mobile-toggle-title" style="margin-top: 4px;">Invoice No. ${escapeHtml(invoiceNumber)}</span>
                                </span>
                                <span class="ledger-mobile-icon">+</span>
                            </button>
                            <div class="ledger-mobile-body" style="display: none;">
                                <div class="ledger-mobile-grid">
                                    ${buildMobileDetails(fields)}
                                </div>
                            </div>
                        </div>`;
                }

                let html = '';

                // === Paid Payments ===
                html += `
    <div class="card shadow mb-4">
        <div class="card-header text-dark">
            <h5 class="mb-0 fw-bold">Paid Payments</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive ledger-desktop-table">
                <table class="table table-bordered table-striped mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Invoice No.</th>
                            <th>Product(s)</th>
                            <th>Total Amount</th>
                            <th>Paid Amount</th>
                            <th>Payment Date</th>
                            <th>Payment Method</th>
                        </tr>
                    </thead>
                    <tbody>`;
                let paidMobileHtml = `<div class="ledger-mobile-list">`;
                let totalPaid = 0;
                if (data.paidPayments.length > 0) {
                    data.paidPayments.forEach(function(payment) {
                        const order = payment.order || payment;
                        const productNames = getProductNames(order);
                        const productCount = getProductCount(order);
                        const productsJson = getProductsJSON(order);
                        const invoiceNumber = order.order_number || order.invoice_number || '-';
                        const totalAmount = formatCurrency(order.total_amount || order.grand_total || 0);
                        const paidAmount = formatCurrency(payment.total_amount || order.amount_total || 0);
                        const paymentDate = payment.payment_date || order.created_at || '-';
                        const paymentMethod = capitalize(payment.payment_method || order.payment_status || '-');
                        const entityName = (order.user && order.user.name) ? order.user.name : (order.vendor_name || '-');

                        html += `
            <tr>
                <td>${invoiceNumber}</td>
                <td>
                    <button type="button" class="btn btn-sm view-products-btn" 
                        style="border: 1px solid orange; color: #1b2850; background: transparent; font-weight: 600;" 
                        data-invoice="${escapeHtml(invoiceNumber)}" 
                        data-products="${productsJson}">
                        View Products (${productCount})
                    </button>
                </td>
                <td>${totalAmount}</td>
                <td>${paidAmount}</td>
                <td>${paymentDate}</td>
                <td>${paymentMethod}</td>
            </tr>`;
                        paidMobileHtml += buildMobileItem(entityName, invoiceNumber, [{
                                label: 'Product(s)',
                                value: productNames
                            },
                            {
                                label: 'Total Amount',
                                value: totalAmount
                            },
                            {
                                label: 'Paid Amount',
                                value: paidAmount
                            },
                            {
                                label: 'Payment Date',
                                value: paymentDate
                            },
                            {
                                label: 'Payment Method',
                                value: paymentMethod
                            }
                        ]);
                        totalPaid += parseFloat(payment.total_amount || order.amount_total || 0);
                    });
                } else {
                    html += `<tr><td colspan="6" class="text-center text-muted">No record available</td></tr>`;
                    paidMobileHtml += `<div class="text-center text-muted py-3">No record available</div>`;
                }
                paidMobileHtml += `</div>`;
                html += `
    </tbody>
    </table>
    </div>
    ${paidMobileHtml}
    <div class="d-flex justify-content-end pe-3 mt-2 mb-2">
        <div style="border: 1px solid #1b2850; border-radius: 5px; padding: 4px 10px; display: inline-block;">
            <span style="font-weight: bold; font-size: 15px; color: #1b2850;">
                Total Paid:
            </span>
            <span style="font-weight: bold; font-size: 15px; color: orange;">
                ${formatCurrency(totalPaid.toFixed(2))}
            </span>
        </div>
    </div>
    </div>`;

                // === Pending Payments ===
                html += `
    <div class="card shadow mb-4">
        <div class="card-header text-dark">
            <h5 class="mb-0 fw-bold">Pending Payments</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive ledger-desktop-table">
                <table class="table table-bordered table-striped mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Invoice No.</th>
                            <th>Product(s)</th>
                            <th>Total Amount</th>
                            <th>Remaining Amount</th>
                        </tr>
                    </thead>
                    <tbody>`;
                let pendingMobileHtml = `<div class="ledger-mobile-list">`;
                let totalPending = 0;
                if (data.pendingPayments.length > 0) {
                    data.pendingPayments.forEach(function(payment) {
                        const order = payment.order || payment;
                        const productNames = getProductNames(order);
                        const productCount = getProductCount(order);
                        const productsJson = getProductsJSON(order);
                        const invoiceNumber = order.order_number || order.invoice_number || payment.invoice_id || '-';
                        const totalAmount = formatCurrency(order.total_amount || order.grand_total || 0);
                        const remainingAmount = formatCurrency(payment.amount_total || order.total_amount || 0);
                        const entityName = (order.user && order.user.name) ? order.user.name : (order.vendor_name || '-');

                        html += `
            <tr>
                <td>${invoiceNumber}</td>
                <td>
                    <button type="button" class="btn btn-sm view-products-btn" 
                        style="border: 1px solid orange; color: #1b2850; background: transparent; font-weight: 600;" 
                        data-invoice="${escapeHtml(invoiceNumber)}" 
                        data-products="${productsJson}">
                        View Products (${productCount})
                    </button>
                </td>
                <td>${totalAmount}</td>
                <td>${remainingAmount}</td>
            </tr>`;
                        pendingMobileHtml += buildMobileItem(entityName, invoiceNumber, [{
                                label: 'Product(s)',
                                value: productNames
                            },
                            {
                                label: 'Total Amount',
                                value: totalAmount
                            },
                            {
                                label: 'Remaining Amount',
                                value: remainingAmount
                            }
                        ]);
                        totalPending += parseFloat(payment.amount_total || order.amount_total || 0);
                    });
                } else {
                    html += `<tr><td colspan="4" class="text-center text-muted">No record available</td></tr>`;
                    pendingMobileHtml += `<div class="text-center text-muted py-3">No record available</div>`;
                }
                pendingMobileHtml += `</div>`;
                html += `
    </tbody>
    </table>
    </div>
    ${pendingMobileHtml}
    <div class="d-flex justify-content-end pe-3 mt-2 mb-2">
        <div style="border: 1px solid #1b2850; border-radius: 5px; padding: 4px 10px; display: inline-block;">
            <span style="font-weight: bold; font-size: 15px; color: #1b2850;">
                Total Pending:
            </span>
            <span style="font-weight: bold; font-size: 15px; color: orange;">
                ${formatCurrency(totalPending.toFixed(2))}
            </span>
        </div>
    </div>
    </div>`;

                $('#paymentDetails').html(html);
            }



            $('#viewCsvBtn').on('click', function() {
                const type = $('#type').val();
                const customer_id = $('#customer_id').val();
                const vendor_id = $('#vendor_id').val();
                const month = $('#month').val();
                const year = $('#year').val();
                // const vehicleNumber = $('#vehicle_number').val().trim();

                if (!type) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing Type',
                        text: 'Please select a type before exporting.',
                    });
                    return;
                }

                if (type === 'customer') {
                    const selectedValue = $('#customer_id').val();
                    if (!selectedValue) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Missing Customer',
                            text: 'Please select a customer before exporting.',
                        });
                        return;
                    }
                    userId = selectedValue === "all" ? "all" : selectedValue.split('|')[0];
                } else if (type === 'vendor') {
                    const selectedValue = $('#vendor_id').val();
                    if (!selectedValue) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Missing Vendor',
                            text: 'Please select a vendor before exporting.',
                        });
                        return;
                    }
                    userId = selectedValue === "all" ? "all" : selectedValue.split('|')[0];
                }

                // const parts = selectedValue.split('|');
                // const userId = parts[0] !== 'null' ? parts[0] : '';
                // const customerName = parts[1] || '';

                const authToken = localStorage.getItem("authToken");
                const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
                console.log(selectedSubAdminId);

                Swal.fire({
                    title: 'Generating Excel...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: '/api/export-account-ledger',
                    method: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + authToken
                    },  
                    data: {
                        type: type,
                        customer_id: customer_id,
                        vendor_id: vendor_id,
                        month: month,
                        year: year,
                        selectedSubAdminId: selectedSubAdminId,
                    },
                    success: function(res) {
                        Swal.close(); // ✅ close the loader
                        if (res.status) {
                            const a = document.createElement('a');
                            a.href = res.file_url;
                            a.download = res.file_name;
                            document.body.appendChild(a);
                            a.click();
                            a.remove();
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    },
                    error: function(err) {
                        Swal.close();
                        Swal.fire('Error', 'Failed to generate Excel file.', 'error');
                        console.error(err);
                    }
                });

            });


            $('#viewPdfBtn').on('click', function() {
                const type = $('#type').val();
                const customer_id = $('#customer_id').val();
                const vendor_id = $('#vendor_id').val();
                const month = $('#month').val();
                const year = $('#year').val();
                const authToken = localStorage.getItem("authToken");
                const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");

                if (!type) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing Type',
                        text: 'Please select a type before exporting.'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Generating PDF...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: '/api/account-ledger/download-pdf',
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + authToken,
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        type: type,
                        customer_id: customer_id,
                        vendor_id: vendor_id,
                        month: month,
                        year: year,
                        selectedSubAdminId: selectedSubAdminId,
                    },
                    success: function(response) {
                        Swal.close();
                        if (response.status && response.file_url) {
                            // ✅ Create temporary link to trigger download
                            const link = document.createElement('a');
                            link.href = response.file_url;
                            link.download = response.file_name || 'account_ledger.pdf';
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Download Failed',
                                text: 'File URL not found in response.'
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        Swal.fire({
                            icon: 'error',
                            title: 'Download Failed',
                            text: 'Failed to generate PDF.'
                        });
                    }
                });
            });

            $(document).on('click', '.ledger-mobile-toggle', function() {
                const $toggle = $(this);
                const $body = $toggle.next('.ledger-mobile-body');
                const $icon = $toggle.find('.ledger-mobile-icon');
                const isExpanded = $toggle.attr('aria-expanded') === 'true';

                $toggle.attr('aria-expanded', String(!isExpanded));
                $icon.text(isExpanded ? '+' : '-');
                $body.stop(true, true).slideToggle(220);
            });

            // View Products Modal
            $(document).on('click', '.view-products-btn', function() {
                const invoiceNo = $(this).data('invoice');
                const productsData = $(this).data('products'); // parsed automatically by jQuery if valid JSON, otherwise string
                
                let products = [];
                if (typeof productsData === 'string') {
                    try {
                        products = JSON.parse(productsData);
                    } catch (e) {
                        console.error('Failed to parse products JSON', e);
                    }
                } else {
                    products = productsData;
                }

                $('#modalInvoiceNo').text(invoiceNo);

                let tbodyHtml = '';
                if (products && products.length > 0) {
                    products.forEach((p, index) => {
                        const price = parseFloat(p.price || 0).toFixed(2);
                        const total = parseFloat(p.total || 0).toFixed(2);
                        tbodyHtml += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${p.name}</td>
                                <td>${p.qty}</td>
                                <td>${price}</td>
                                <td>${total}</td>
                            </tr>
                        `;
                    });
                } else {
                    tbodyHtml = `<tr><td colspan="5" class="text-center text-muted">No products found.</td></tr>`;
                }

                $('#modalProductsBody').html(tbodyHtml);
                const productsModal = new bootstrap.Modal(document.getElementById('productsModal'));
                productsModal.show();
            });

        });
    </script>
@endpush
