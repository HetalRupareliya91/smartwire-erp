@extends('layout.app')

@section('title', 'Purchase Report')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" />
<style>
    .dataTables_info {
        float: left;
        padding-right: 15px;
        font-size: 12px;
        color: #5e5873;
        font-weight: 600;
    }

    tbody#purchase-data tr td:nth-child(2) {
        display: flex;
        align-items: center;
    }

    .table-scroll-top {
        display: none;
    }

    .table-scroll-top {
        overflow-x: auto;
        overflow-y: hidden;
        height: 20px;
        width: 100%;
        margin-bottom: 5px;
    }

    .table-scroll-top div {
        height: 1px;
    }

    /* Dropdown fixes for GST menu: closed by default, vertical list, proper alignment */
    .wordset .dropdown-menu { display: none; position: absolute; right: 0; left: auto; flex-direction: column; z-index: 2000; }
    .wordset .dropdown-menu.show { display: block; }
    .wordset .dropdown-menu li { display: block; float: none; }
    .wordset .dropdown-menu .dropdown-item { display: block; white-space: nowrap; }

    @media screen and (max-width: 768px) {
        .table-scroll-top {
            display: block;
        }

        .table-top {
            flex-direction: row;
            margin-bottom: 0 !important;
        }

        .table-top .wordset {
            margin-top: 0 !important;
        }

        .dataTables_length {
            margin-left: .8rem !important;
            margin-bottom: 1rem !important;
        }

        .dataTables_filter {
            text-align: left !important;
        }
    }
</style>
@if(session('error'))
<div class="alert alert-danger" id="error-message">
    {{ session('error') }}
</div>

<style>
    .fade-out {
        opacity: 1;
        transition: opacity 0.5s ease-out;
    }

    .fade-out.hidden {
        opacity: 0;
    }
</style>

<script>
    setTimeout(function() {
        let alert = document.getElementById('error-message');
        if (alert) {
            alert.classList.add('hidden'); // Triggers the fade-out transition
            // Remove the element from DOM after fadeout (optional)
            setTimeout(function() {
                alert.style.display = 'none';
            }, 500); // match the CSS transition duration (0.5s)
        }
    }, 4000);
</script>
@endif
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Purchase Report</h4>

        </div>
    </div>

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
                        <option value="1">January</option>
                        <option value="2">February</option>
                        <option value="3">March</option>
                        <option value="4">April</option>
                        <option value="5">May</option>
                        <option value="6">June</option>
                        <option value="7">July</option>
                        <option value="8">August</option>
                        <option value="9">September</option>
                        <option value="10">October</option>
                        <option value="11">November</option>
                        <option value="12">December</option>
                    </select>
                    <select id="year-filter" class="form-select form-select-sm">
                        <option value="">All Years</option>
                        @for($y = date('Y'); $y >= date('Y') - 10; $y--)
                            <option value="{{ $y }}">{{ $y }}</option>
                        @endfor
                    </select>

                      <select id="vendor-filter" class="form-select form-select-sm" style="margin-right:8px; min-width: 180px;">
                        <option value="">All Vendors</option>
                        @isset($vendors)
                            @foreach($vendors as $vendor)
                                <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                            @endforeach
                        @endisset
                    </select>
                </div>
                <div class="wordset">
                    <ul>
                        <li>
                            <a id="generate-pdf" href="javascript:void(0);" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Download PDF">

                                <button class="btn btn-primary btn-sm"><i class="fa-solid fa-file-pdf"></i> View PDF</button>
                            </a>
                        </li>
                        
                        <li class="ms-2">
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
                        </li>

                        {{-- <li>
                            <a id="export-excel" class="btn btn-primary btn-sm" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" title="Export to CSV">
                                Export Excel
                            </a>
                        </li> --}}
                            <!-- <li>
                                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="print"><img src="admin/assets/img/icons/printer.svg" alt="img"></a>
                                </li> -->
                    </ul>
                </div>
            </div>
            <div class="table-scroll-top">
                <div></div>
            </div>
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>
                                <label class="checkboxs">
                                    <input type="checkbox" id="select-all">
                                    <span class="checkmarks"></span>
                                </label>
                            </th>
                            <th>Product Name</th>
                            <th>Vendor Name</th>
                            <th>Purchased Amount</th>
                            <th>Purchased QTY</th>
                            {{-- <th>CGST</th>
                            <th>SGST</th>
                            <th>Discount</th>
                            <th>Shipping</th>
                            <th>Grand Total</th> --}}
                        </tr>
                    </thead>
                    <tbody id="purchase-data">
                        <!-- Data will be loaded here -->
                    </tbody> 

                </table>
            </div>

        </div>
    </div>

</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    document.getElementById('generate-pdf').addEventListener('click', function() {
        let selectedIds = [];
        document.querySelectorAll('input[name="purchase_ids[]"]:checked').forEach(function(checkbox) {
            selectedIds.push(checkbox.value);
        });

        if (selectedIds.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Selection',
                text: 'Please select at least one product to generate the PDF.',
                confirmButtonColor: '#ff9f43',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Construct the URL using slashes
        const url = `/purchases/report/${selectedIds.join(',')}`;
        window.open(url, '_blank');
    });

    // Excel Export functionality
    document.getElementById('export-excel').addEventListener('click', function() {
        let selectedIds = [];
        document.querySelectorAll('input[name="purchase_ids[]"]:checked').forEach(function(checkbox) {
            selectedIds.push(checkbox.value);
        });

        if (selectedIds.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Selection',
                text: 'Please select at least one purchase to export to Excel.',
                confirmButtonColor: '#ff9f43',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Show loading message
        Swal.fire({
            title: 'Generating CSV...',
            text: 'Please wait while we prepare your CSV file.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Make AJAX call to export Excel
        $.ajax({
            url: '{{ url("/api/purchase-export-excel") }}',
            type: 'POST',
            data: {
                purchase_ids: selectedIds
            },
            headers: {
                "Authorization": "Bearer " + localStorage.getItem("authToken"),
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'CSV Generated!',
                        text: 'Your CSV file has been generated successfully.',
                        confirmButtonColor: '#28a745',
                        confirmButtonText: 'Download'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Download the file
                            const link = document.createElement('a');
                            link.href = response.download_url;
                            link.download = response.filename;
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                        }
                    });
                } else {
                                    Swal.fire({
                    icon: 'error',
                    title: 'Export Failed',
                    text: response.message || 'Failed to generate CSV file.',
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: 'OK'
                });
                }
            },
            error: function(xhr) {
                let errorMessage = 'Failed to generate CSV file.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Export Failed',
                    text: errorMessage,
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: 'OK'
                });
            }
        });
    });
</script>
<script>
    $(document).ready(function() {
        var authToken = localStorage.getItem("authToken");
        const ImagePath = "{{ env('ImagePath') }}";
        const selectedSubAdminId = localStorage.getItem("selectedSubAdminId"); 
        function loadPurchaseReport(filter = '') {
            $.ajax({
                url: '{{ url("/api/purchase-report-data") }}',
                type: 'GET',
                data: {
                    filter: filter,
                    month: $('#month-filter').val(),
                    year: $('#year-filter').val(),
                    vendor_id: $('#vendor-filter').val(),
                    selectedSubAdminId:selectedSubAdminId,
                },
                dataType: 'json',
                headers: {
                    "Authorization": "Bearer " + authToken
                },
                success: function(response) {
                    let tbody = '';
                    if (response.data.length > 0) {
                        $.each(response.data, function(index, purchase) {
                            const image = purchase.product && purchase.product.images ?
                                JSON.parse(purchase.product.images)[0] :
                                null;

                            const imageUrl = image ? ImagePath + 'storage/' + image : ImagePath + 'admin/assets/img/product/noimage.png';
                            const productName = purchase.product ? purchase.product.name : 'N/A';
                            const amount = parseFloat(purchase.amount_total).toFixed(2);

                            const currency = response.currencyPosition === 'left' ?
                                response.currencySymbol + amount :
                                amount + response.currencySymbol;

                            // Format currency for new fields
                            const cgstCurrency = response.currencyPosition === 'left' ?
                                response.currencySymbol + parseFloat(purchase.cgst_amount || 0).toFixed(2) :
                                parseFloat(purchase.cgst_amount || 0).toFixed(2) + response.currencySymbol;
                            
                            const sgstCurrency = response.currencyPosition === 'left' ?
                                response.currencySymbol + parseFloat(purchase.sgst_amount || 0).toFixed(2) :
                                parseFloat(purchase.sgst_amount || 0).toFixed(2) + response.currencySymbol;
                            
                            const discountCurrency = response.currencyPosition === 'left' ?
                                response.currencySymbol + parseFloat(purchase.discount || 0).toFixed(2) :
                                parseFloat(purchase.discount || 0).toFixed(2) + response.currencySymbol;
                            
                            const shippingCurrency = response.currencyPosition === 'left' ?
                                response.currencySymbol + parseFloat(purchase.shipping || 0).toFixed(2) :
                                parseFloat(purchase.shipping || 0).toFixed(2) + response.currencySymbol;
                            
                            const grandTotalCurrency = response.currencyPosition === 'left' ?
                                response.currencySymbol + parseFloat(purchase.grand_total || 0).toFixed(2) :
                                parseFloat(purchase.grand_total || 0).toFixed(2) + response.currencySymbol;


                            tbody += `<tr>
                                <td>
                                    <label class="checkboxs">
                                        <input type="checkbox" name="purchase_ids[]" value="${purchase.id}">
                                        <span class="checkmarks"></span>
                                    </label>
                                </td>
                                <td class="productimgname">
                                    <img src="${imageUrl}" alt="${productName}" width="40" style="border-radius: 4px; object-fit: cover;">
                                    <a href="/product-view/${purchase.product?.id}" style="margin-left: 18px; text-decoration: none; color: #007bff;">
                                        ${productName}
                                    </a>
                                </td>
                                <td>${purchase.vendor ? purchase.vendor.name : 'N/A'}</td>
                                <td>${currency}</td>
                                <td>${purchase.quantity}</td>
                                <td>${cgstCurrency}</td>
                                <td>${sgstCurrency}</td>
                                <td>${discountCurrency}</td>
                                <td>${shippingCurrency}</td>
                                <td>${grandTotalCurrency}</td>
                            </tr>`;
                        });
                    } else {
                        tbody = `<tr>
                            <td></td>
                            <td class="text-center">No purchases found.</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>`;
                    }
                    $(".datanew tbody").html(tbody);

                    $('.datanew').DataTable({
                        destroy: true, // ensures old instance is removed
                        dom: '<"row justify-content-between align-items-center mb-3"' +
                            '<"col-sm-6"l><"col-sm-6 text-end"f>>' + // top row: Show entries + Search
                            'rt' + // table body
                            '<"row justify-content-between align-items-center mt-3"' +
                            '<"col-sm-6"i><"col-sm-6 text-end"p>>', // bottom row: Info + Pagination
                        responsive: true, // optional
                        language: {
                            emptyTable: "No purchases found.",
                            zeroRecords: "No purchase record found.", // 👈 custom message for search results
                            search: "Search:",
                            searchPlaceholder: "" // 👈 optional search placeholder
                        }
                    });

                    if ($.fn.DataTable.isDataTable('.datanew')) {
                        let table = $('.datanew').DataTable();
                        table.clear().draw(); // clear existing rows
                        if (response.data.length > 0) {
                            $.each(response.data, function(index, purchase) {
                                const image = purchase.product && purchase.product.images ?
                                    JSON.parse(purchase.product.images)[0] :
                                    null;

                                const imageUrl = image ? ImagePath + 'storage/' + image : ImagePath + 'admin/assets/img/product/noimage.png';
                                const productName = purchase.product ? purchase.product.name : 'N/A';
                                const amount = parseFloat(purchase.amount_total).toFixed(2);
                                const currency = response.currencyPosition === 'left' ?
                                    response.currencySymbol + amount :
                                    amount + response.currencySymbol;

                                // Format currency for new fields
                                const cgstCurrency = response.currencyPosition === 'left' ?
                                    response.currencySymbol + parseFloat(purchase.cgst_amount || 0).toFixed(2) :
                                    parseFloat(purchase.cgst_amount || 0).toFixed(2) + response.currencySymbol;
                                
                                const sgstCurrency = response.currencyPosition === 'left' ?
                                    response.currencySymbol + parseFloat(purchase.sgst_amount || 0).toFixed(2) :
                                    parseFloat(purchase.sgst_amount || 0).toFixed(2) + response.currencySymbol;
                                
                                const discountCurrency = response.currencyPosition === 'left' ?
                                    response.currencySymbol + parseFloat(purchase.discount || 0).toFixed(2) :
                                    parseFloat(purchase.discount || 0).toFixed(2) + response.currencySymbol;
                                
                                const shippingCurrency = response.currencyPosition === 'left' ?
                                    response.currencySymbol + parseFloat(purchase.shipping || 0).toFixed(2) :
                                    parseFloat(purchase.shipping || 0).toFixed(2) + response.currencySymbol;
                                
                                const grandTotalCurrency = response.currencyPosition === 'left' ?
                                    response.currencySymbol + parseFloat(purchase.grand_total || 0).toFixed(2) :
                                    parseFloat(purchase.grand_total || 0).toFixed(2) + response.currencySymbol;

                                // Add row to DataTable
                                table.row.add([
                                    `<label class="checkboxs">
                        <input type="checkbox" name="purchase_ids[]" value="${purchase.id}">
                        <span class="checkmarks"></span>
                    </label>`,
                                    `<a href="/product-view/${purchase.product?.id}" class="product-img">
                        <img src="${imageUrl}" alt="product" style="width:40px;">
                     </a>
                     <a href="/product-view/${purchase.product?.id}" style="margin-left: 18px;">${productName}</a>`,
                                    purchase.vendor ? purchase.vendor.name : 'N/A',
                                    currency,
                                    purchase.quantity,
                                    cgstCurrency,
                                    sgstCurrency,
                                    discountCurrency,
                                    shippingCurrency,
                                    grandTotalCurrency
                                ]);
                            });
                        } else {
                            table.row.add([
                                '',
                                'No purchases found.',
                                '', '', '', '', '', '', '', ''
                            ]).draw();
                        }

                        table.draw(); // Refresh table
                    } else {
                        // First time initialization
                        $('#purchase-data').html(tbody);
                        $('.datanew').DataTable();
                    }
                    // Sync top scrollbar
                    const topScroll = document.querySelector('.table-scroll-top');
                    const tableResponsive = document.querySelector('.table-responsive');
                    const tableElement = document.querySelector('.datanew');

                    if (topScroll && tableResponsive && tableElement) {
                        const topInnerDiv = topScroll.querySelector('div');
                        topInnerDiv.style.width = tableElement.scrollWidth + 'px';

                        topScroll.onscroll = () => {
                            tableResponsive.scrollLeft = topScroll.scrollLeft;
                        };
                        tableResponsive.onscroll = () => {
                            topScroll.scrollLeft = tableResponsive.scrollLeft;
                        };
                    }
                },
                error: function() {
                    alert('Failed to load data.');
                }
            });
        }
        // On filter change
        $('#date-filter').on('change', function() {
            let selectedFilter = $(this).val();
            loadPurchaseReport(selectedFilter);
        });
        $('#month-filter').on('change', function() {
            loadPurchaseReport($('#date-filter').val());
        });
        $('#year-filter').on('change', function() {
            loadPurchaseReport($('#date-filter').val());
        });
        $('#vendor-filter').on('change', function() {
            loadPurchaseReport($('#date-filter').val());
        });
        // Select All functionality
        $('#select-all').on('change', function() {
            const isChecked = $(this).is(':checked');
            $('input[name="purchase_ids[]"]').prop('checked', isChecked);
        });

        // Update select all when individual checkboxes change
        $(document).on('change', 'input[name="purchase_ids[]"]', function() {
            const totalCheckboxes = $('input[name="purchase_ids[]"]').length;
            const checkedCheckboxes = $('input[name="purchase_ids[]"]:checked').length;
            
            if (checkedCheckboxes === 0) {
                $('#select-all').prop('indeterminate', false).prop('checked', false);
            } else if (checkedCheckboxes === totalCheckboxes) {
                $('#select-all').prop('indeterminate', false).prop('checked', true);
            } else {
                $('#select-all').prop('indeterminate', true);
            }
        });

        loadPurchaseReport();
    });
</script>
@endsection