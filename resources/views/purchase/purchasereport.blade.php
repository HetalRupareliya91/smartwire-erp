@extends('layout.app')

@section('title', 'Purchase Report')

@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        #productChart {
            width: 100% !important;
            height: 100% !important;
        }

        .total_expense {
            font-weight: 600;
            color: #1b2850;
            border: 1px solid #1b2850;
            border-radius: 6px;
            background: #f8fafc;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .card {
            border-radius: 10px !important;
            overflow: hidden;
        }

        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e5e7eb;
        }

        .card-body {
            background: #ffffff;
        }

        /* Optional hover animation for aesthetic feel */
        .card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: 0.3s ease;
        }

        /* Wrap long product names */
        .product-name-cell {
            white-space: normal;
            word-wrap: break-word;
            max-width: 300px;
            line-height: 1.4;
        }
        
        /* Responsive table adjustments */
        @media (max-width: 768px) {
            .product-name-cell {
                max-width: 200px;
                font-size: 0.9em;
            }
        }
    </style>


    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Purchase Report</h4>
            </div>
            <div class="total-expense-summary">
                <h5 id="total-expense-amount" class="mb-0 px-3 py-1 mx-3 rounded bg-light total_expense">
                    <!-- Gets updated by JS -->Total:
                </h5>
            </div>
        </div>

        {{-- <div class="chart-container mt-4"> --}}
        <div class="card shadow-sm border-0 mb-4">
            <!-- 🔹 Header Section -->
            <div
                class="card-header bg-white border-bottom d-flex align-items-center justify-content-between flex-wrap py-3 px-4">
                <div class="d-flex align-items-center">
                    <i class="fa-solid fa-chart-column me-2 text-primary fs-5"></i>
                    <h6 class="fw-bold text-secondary mb-0">Top Purchased Products</h6>
                </div>

                <!-- 🔹 Filter Summary (appears dynamically) -->
                <div id="sales-filter-summary"
                    style="display:none;
                background: #f9fafb;
                border: 1px solid #e5e7eb;
                border-radius: 8px;
                padding: 6px 12px;
                font-size: 14px;
                font-weight: 500;
                color: #374151;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                white-space: nowrap;
                box-shadow: 0 1px 3px rgba(0,0,0,0.05);
                transition: all 0.3s ease;">
                </div>
            </div>

            <!-- 🔹 Chart Body -->
            <div class="card-body d-flex align-items-center justify-content-center" style="height: 360px;">
                <canvas id="productChart" style="max-height: 320px; width: 100%;"></canvas>
            </div>
        </div>
        {{-- </div> --}}
        {{-- ✅ Your Existing Table Section --}}
        <div class="card">
            <div class="card-body">
                <div class="table-top">
                    <div class="search-set">
                        <select id="date-filter" class="form-select form-select-sm" style="margin-right:8px;">
                            <option value="">All Time</option>
                            <option value="this_week">This Week</option>
                            <option value="this_month">This Month</option>
                            <option value="last_6_months">Last 6 Months</option>
                            <option value="this_year">This Year</option>
                            <option value="previous_year">Previous Year</option>
                        </select>

                        <select id="month-filter" class="form-select form-select-sm" style="margin-right:8px;">
                            <option value="">All Months</option>
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                            @endfor
                        </select>

                        <select id="year-filter" class="form-select form-select-sm" style="margin-right:8px;">
                            <option value="">All Years</option>
                            @for ($y = date('Y'); $y >= date('Y') - 10; $y--)
                                <option value="{{ $y }}">{{ $y }}</option>
                            @endfor
                        </select>

                        <select id="vendor-filter" class="form-select form-select-sm"
                            style="margin-right:8px; min-width: 180px;">
                            <option value="">All Vendors</option>
                            @isset($vendors)
                                @foreach ($vendors as $vendor)
                                    <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                @endforeach
                            @endisset
                        </select>

                        <select id="category-filter" class="form-select form-select-sm"
                            style="margin-right:8px; min-width: 180px;">
                            <option value="">All Categories</option>
                            @isset($categories)
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>
                    <div class="wordset">
                        <ul>
                            <li>
                                <button class="btn btn-primary btn-sm" id="generate-pdf">
                                    <i class="fa-solid fa-file-pdf"></i> View PDF
                                </button>
                            </li>
                            {{-- <li class="ms-2">
                            <div class="dropdown">
                                <button class="btn btn-outline-primary btn-sm dropdown-toggle" id="gstDropdownBtn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    GST Reports
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="gstDropdownBtn">
                                    <li><a class="dropdown-item" href="{{ url('/gst/gstr-3b') }}" target="_blank">GSTR 3B</a></li>
                                    <li><a class="dropdown-item" href="{{ url('/gst/gstr-1') }}" target="_blank">GSTR 1</a></li>
                                    <li><a class="dropdown-item" href="{{ url('/gst/gstr-2') }}" target="_blank">GSTR2 ( purchase )</a></li>
                                    <li><a class="dropdown-item" href="{{ url('/gst/gstr-9c') }}" target="_blank">GSTR 9C</a></li>
                                    <li><a class="dropdown-item" href="{{ url('/gst/gstr-9') }}" target="_blank">GSTR 9</a></li>
                                    <li><a class="dropdown-item" href="{{ url('/tds') }}" target="_blank">TDS</a></li>
                                </ul>
                            </div>
                            </li> --}}

                        {{-- <li>
                            <a id="export-excel" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" title="Export to CSV">
                                <img src="admin/assets/img/icons/excel.svg" alt="img">
                            </a>
                        </li> --}}
                        </ul>
                    </div>
                </div>

                {{-- ✅ Table --}}
                <div class="table-responsive mt-3">
                    <table class="table datanew1">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="select-all"></th>
                                <th>Product Name</th>
                                <th>Vendor</th>
                                <th>Purchased Amount</th>
                                <th>Quantity</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ Scripts --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            const authToken = localStorage.getItem("authToken");
            const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
            const ImagePath = "{{ env('ImagePath') }}";

            let productChart;

            /** -------------------------------
             * 📦 Load Product-Wise Chart
             * ------------------------------- */
            function loadProductChart(filter = '') {
                $.ajax({
                    url: '{{ url('/api/purchase-product-chart') }}',
                    type: 'GET',
                    data: {
                        filter: filter,
                        month: $('#month-filter').val(),
                        year: $('#year-filter').val(),
                        vendor_id: $('#vendor-filter').val(),
                        category_id: $('#category-filter').val(),
                        selectedSubAdminId: selectedSubAdminId
                    },
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    success: function(response) {
                        $("#noSalesMessage").remove();

                        const labels = response.labels || [];
                        const values = response.totals || [];
                        const grandTotal = response.grand_total || 0;

                        // ✅ Keep only the latest 15 entries
                        if (labels.length > 15) {
                            const startIndex = labels.length - 15;
                            labels = labels.slice(startIndex);
                            values = values.slice(startIndex);
                        }

                        // ✅ Update total
                        $('#total-expense-amount').html(
                            `Total: <span style="color:#ff9f43;">₹${grandTotal.toLocaleString('en-IN', {minimumFractionDigits: 2})}</span>`
                        );

                        // ✅ Update filter summary
                        updatePurchaseSummary(response);
                        if (!response.status || !response.labels || !response.labels.length) {
                            $("#noSalesMessage").remove();
                            $('#productChart').hide();
                            $('#productChart').parent().append(`
                                <div id="noSalesMessage"
                                    style="
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        height: 300px;
                                        width: 100%;
                                        color: #6b7280;
                                        font-size: 16px;
                                        text-align: center;
                                        background: #f9fafb;
                                        border: 1px solid #e5e7eb;
                                        border-radius: 8px;
                                    ">
                                    No Purchase found.
                                </div>
                            `);
                            return;
                        }

                        if (!labels.length) {
                            $('#productChart').hide();
                            return $('#sales-filter-summary').html(
                                '<span style="color:#e74a3b;">No purchases found.</span>').fadeIn(
                                300);
                        }

                        $('#productChart').show();

                        // Destroy previous chart if exists
                        if (window.productChart && typeof window.productChart.destroy === 'function') {
                            window.productChart.destroy();
                        }

                        const ctx = document.getElementById('productChart').getContext('2d');
                        window.productChart = new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: labels,
                                datasets: [{
                                    label: 'Total Quantity Purchased',
                                    data: values,
                                    backgroundColor: [
                                        '#4e73df', '#1cc88a', '#36b9cc',
                                        '#f6c23e', '#e74a3b', '#858796',
                                        '#5a5c69', '#20c997', '#6610f2', '#fd7e14'
                                    ],
                                    borderWidth: 1,
                                    borderRadius: 6,
                                    barThickness: 20, // 🔹 Consistent bar width
                                    maxBarThickness: 30
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        display: false
                                    },
                                    tooltip: {
                                        callbacks: {
                                            title: function(context) {
                                                // Return the full label as the tooltip title
                                                return context[0].label;
                                            },
                                            label: (context) =>
                                                `Quantity: ${context.formattedValue}`
                                        }
                                    }
                                },
                                scales: {
                                    x: {
                                        ticks: {
                                            callback: function(value) {
                                                const label = this.getLabelForValue(value);
                                                // Truncate long labels for better display
                                                if (label.length > 20) {
                                                    return label.substring(0, 20) + '...';
                                                }
                                                return label;
                                            }
                                        },
                                        grid: {
                                            display: false
                                        }
                                    },
                                    y: {
                                        beginAtZero: true,
                                        grid: {
                                            color: '#e5e7eb'
                                        }
                                    }
                                }
                            }
                        });
                    },
                    error: function(xhr) {
                        console.error('Product chart load failed', xhr);
                    }
                });
            }

            function updatePurchaseSummary(response) {
                const vendorText = $('#vendor-filter option:selected').text() || 'All Vendors';
                const categoryText = $('#category-filter option:selected').text() || 'All Categories';
                const monthText = $('#month-filter option:selected').text() || '';
                const yearText = $('#year-filter option:selected').text() || '';

                const hasVendor = $('#vendor-filter').val() !== "";
                const hasCategory = $('#category-filter').val() !== "";
                const hasMonth = $('#month-filter').val() !== "";
                const hasYear = $('#year-filter').val() !== "";

                if (!hasVendor && !hasCategory && !hasMonth && !hasYear) {
                    $('#sales-filter-summary').hide();
                    return;
                }

                let parts = [];
                if (hasVendor) parts.push(`<strong>${vendorText}</strong>`);
                if (hasCategory) parts.push(`in <strong>${categoryText}</strong>`);
                if (hasMonth || hasYear) {
                    let timeText = [];
                    if (hasMonth) timeText.push(monthText);
                    if (hasYear) timeText.push(yearText);
                    parts.push(`at <strong>${timeText.join(' ')}</strong>`);
                }

                $('#sales-filter-summary')
                    .html(`<span>Showing purchases for ${parts.join(' ')}</span>`)
                    .hide()
                    .fadeIn(300);
            }

            /** -------------------------------
             * 📋 Load Table Data (your existing logic)
             * ------------------------------- */
            // 🔹 Initialize DataTable once globally
            let purchaseTable = $('.datanew1').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                responsive: true,
                language: {
                    emptyTable: "No purchases found.",
                    zeroRecords: "No purchase record found.",
                    search: "Search:",
                    searchPlaceholder: ""
                },
                columns: [{
                        data: 'checkbox'
                    },
                    {
                        data: 'product'
                    },
                    {
                        data: 'vendor'
                    },
                    {
                        data: 'amount'
                    },
                    {
                        data: 'quantity'
                    }
                ]
            });

            function loadPurchaseReport(filter = '') {
                $.ajax({
                    url: '{{ url('/api/purchase-report-data') }}',
                    type: 'GET',
                    data: {
                        filter: filter,
                        month: $('#month-filter').val(),
                        year: $('#year-filter').val(),
                        vendor_id: $('#vendor-filter').val(),
                        category_id: $('#category-filter').val(),
                        selectedSubAdminId: selectedSubAdminId
                    },
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    success: function(response) {
                        // 🔹 Transform API data into DataTable format
                        const data = response.data.map(purchase => ({
                            checkbox: `<input type="checkbox" name="purchase_ids[]" value="${purchase.id}">`,
                            // product: purchase.product ? purchase.product.name : 'N/A',
                            product: `<span class="product-name-cell">${purchase.product ? purchase.product.full_name : 'N/A'}</span>`,
                            vendor: purchase.vendor ? purchase.vendor.name : 'N/A',
                            amount: `₹${parseFloat(purchase.amount_total).toFixed(2)}`,
                            quantity: purchase.quantity
                        }));

                        // 🔹 Update DataTable without touching the DOM directly
                        purchaseTable.clear().rows.add(data).draw();
                    },
                    error: function(xhr) {
                        console.error("Failed to load purchase report:", xhr);
                    }
                });
            }
            // 🟢 Global array to store selected purchase IDs across pages
            let allSelectedIds = [];

            // 🔹 Handle "Select All" checkbox across all DataTables pages
            $(document).on('change', '#select-all', function() {
                const table = $('.datanew1').DataTable();
                const isChecked = $(this).is(':checked');

                // ✅ Check or uncheck all checkboxes across all pages
                table.$('input[name="purchase_ids[]"]').prop('checked', isChecked);

                if (isChecked) {
                    // Add all purchase IDs from all pages
                    allSelectedIds = table.$('input[name="purchase_ids[]"]').map(function() {
                        return $(this).val();
                    }).get();
                } else {
                    // Clear selections
                    allSelectedIds = [];
                }

                console.log("✅ All Selected IDs (All Pages):", allSelectedIds);
            });

            // 🔹 Handle individual checkbox selection
            $(document).on('change', 'input[name="purchase_ids[]"]', function() {
                const table = $('.datanew1').DataTable();
                const id = $(this).val();

                if ($(this).is(':checked')) {
                    if (!allSelectedIds.includes(id)) allSelectedIds.push(id);
                } else {
                    allSelectedIds = allSelectedIds.filter(x => x !== id);
                }

                // ✅ Update Select-All checkbox state based on all pages
                const totalCheckboxes = table.$('input[name="purchase_ids[]"]').length;
                const checkedCheckboxes = table.$('input[name="purchase_ids[]"]:checked').length;
                $('#select-all').prop('checked', totalCheckboxes === checkedCheckboxes);

                console.log("🟢 Currently Selected IDs (All Pages):", allSelectedIds);
            });

            /** -------------------------------
             * 🔄 Filters - update chart & table
             * ------------------------------- */
            $('#date-filter, #month-filter, #year-filter, #vendor-filter, #category-filter').on('change',
                function() {
                    const filter = $('#date-filter').val();
                    loadPurchaseReport(filter);
                    loadProductChart(filter);
                });


            // Initial load
            loadPurchaseReport();
            // loadPurchaseChart();
            loadProductChart(); // ✅ Add this line

            // document.getElementById('generate-pdf').addEventListener('click', function() {
            //     let selectedIds = [];
            //     document.querySelectorAll('input[name="purchase_ids[]"]:checked').forEach(function(
            //         checkbox) {
            //         selectedIds.push(checkbox.value);
            //     });

            //     if (selectedIds.length === 0) {
            //         Swal.fire({
            //             icon: 'warning',
            //             title: 'No Selection',
            //             text: 'Please select at least one product to generate the PDF.',
            //             confirmButtonColor: '#ff9f43',
            //             confirmButtonText: 'OK'
            //         });
            //         return;
            //     }

            //     // Construct the URL using slashes
            //     const url = `/purchases/report/${selectedIds.join(',')}`;
            //     window.open(url, '_blank');
            // });
            document.getElementById('generate-pdf').addEventListener('click', function() {
                if (allSelectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Selection',
                        text: 'Please select at least one product to generate the PDF.',
                        confirmButtonColor: '#ff9f43',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                const url = `/purchases/report/${allSelectedIds.join(',')}`;
                window.open(url, '_blank');
            });

        });
    </script>
@endsection
