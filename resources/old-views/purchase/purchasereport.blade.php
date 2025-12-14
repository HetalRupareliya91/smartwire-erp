@extends('layout.app')

@section('title', 'Purchase Report')

@section('content')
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
            setTimeout(function () {
                let alert = document.getElementById('error-message');
                if (alert) {
                    alert.classList.add('hidden'); // Triggers the fade-out transition
                    // Remove the element from DOM after fadeout (optional)
                    setTimeout(function () {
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
                        <select id="date-filter" class="form-select form-select-sm">
                            <option value="">All Time</option>
                            <option value="this_week">This Week</option>
                            <option value="this_month">This Month</option>
                            <option value="last_6_months">Last 6 Months</option>
                            <option value="this_year">This Year</option>
                            <option value="previous_year">Previous Year</option>
                        </select>
                    </div>
                    <div class="wordset">
                        <ul>
                            <li>
                                <a id="generate-pdf" href="javascript:void(0);" data-bs-toggle="tooltip"
                                    data-bs-placement="top" title="Download PDF">

                                    <button class="btn btn-primary btn-sm">View PDF</button>
                                </a>
                            </li>

                            <!-- <li>
                                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="excel"><img src="admin/assets/img/icons/excel.svg" alt="img"></a>
                                </li>
                                <li>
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
                                <th>Purchased Amount</th>
                                <th>Purchased QTY</th>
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
        document.getElementById('generate-pdf').addEventListener('click', function () {
            let selectedIds = [];
            document.querySelectorAll('input[name="purchase_ids[]"]:checked').forEach(function (checkbox) {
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
    </script>
    <script>
        $(document).ready(function () {
            var authToken = localStorage.getItem("authToken");

            function loadPurchaseReport(filter = '') {
                $.ajax({
                    url: '{{ url("/api/purchase-report-data") }}',
                    type: 'GET',
                    data: {
                        filter: filter
                    },
                    dataType: 'json',
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    success: function (response) {
                        let tbody = '';
                        if (response.purchases.length > 0) {
                            $.each(response.purchases, function (index, purchase) {
                                const image = purchase.product && purchase.product.images ?
                                    JSON.parse(purchase.product.images)[0] :
                                    null;

                                const imageUrl = image ? `{{ asset('/storage/') }}/` + image : `{{ asset('/admin/assets/img/product/noimage.png') }}`;
                                const productName = purchase.product ? purchase.product.name : 'N/A';
                                const amount = parseFloat(purchase.amount_total).toFixed(2);

                                const currency = response.currencyPosition === 'left' ?
                                    response.currencySymbol + amount :
                                    amount + response.currencySymbol;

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
                                <td>${currency}</td>
                                <td>${purchase.quantity}</td>
                            </tr>`;
                            });
                        } else {
                            tbody = `<tr><td colspan="5" class="text-center">No purchases found.</td></tr>`;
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
                            if (response.purchases.length > 0) {
                                $.each(response.purchases, function (index, purchase) {
                                    const image = purchase.product && purchase.product.images ?
                                        JSON.parse(purchase.product.images)[0] :
                                        null;

                                    const imageUrl = image ? `{{ asset('/storage/') }}/` + image : `{{ asset('/admin/assets/img/product/noimage.png') }}`;
                                    const productName = purchase.product ? purchase.product.name : 'N/A';
                                    const amount = parseFloat(purchase.amount_total).toFixed(2);
                                    const currency = response.currencyPosition === 'left' ?
                                        response.currencySymbol + amount :
                                        amount + response.currencySymbol;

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
                                        currency,
                                        purchase.quantity
                                    ]);
                                });
                            } else {
                                table.row.add([
                                    `<td colspan="5" class="text-center">No purchases found.</td>`,
                                    '', '', ''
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
                    error: function () {
                        alert('Failed to load data.');
                    }
                });
            }
            // On filter change
            $('#date-filter').on('change', function () {
                let selectedFilter = $(this).val();
                loadPurchaseReport(selectedFilter);
            });
            loadPurchaseReport();
        });
    </script>
@endsection