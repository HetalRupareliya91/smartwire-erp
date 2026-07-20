@extends('layout.app')

@section('title', 'Inventory List')

@section('content')
    <style>
        .sorting_1 {
            /* display: flex !important; */
            /* align-items: center !important;
                                gap: 5px !important; */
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

        .table-scroll-top {
            display: none;
        }

        /* Product name wrapping */
        .product-name-cell {
            white-space: normal;
            word-wrap: break-word;
            max-width: 100px;
        }
        .table tbody tr td {
            width: auto;
        }

        .inventory-date-filter {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .inventory-date-field {
            min-width: 150px;
        }

        .inventory-date-field label {
            display: block;
            margin-bottom: 4px;
        }

        @media screen and (max-width: 768px) {

            table thead th:not(:nth-child(1)):not(:nth-child(2)),
            table tbody td:not(:nth-child(1)):not(:nth-child(2)) {
                display: none !important;
            }

            .table thead th:nth-child(1) {
                width: calc(100% - 56px);
            }

            .table thead th:nth-child(2) {
                width: 56px;
                text-align: center;
            }

            .table tbody tr {
                border-bottom: 1px solid #eceff4;
            }

            .table tbody td:nth-child(1),
            .table tbody td:nth-child(2) {
                display: table-cell !important;
                vertical-align: top;
                padding: 14px 12px;
            }

            .table tbody td:nth-child(1) {
                width: calc(100% - 56px);
            }

            .table tbody td:nth-child(2) {
                width: 56px;
                text-align: center;
            }

            .toggle-details {
                display: inline-flex !important;
                align-items: center;
                justify-content: center;
                width: 32px;
                height: 32px;
                color: #2f198a;
                font-size: 24px;
            }

            .product-name-cell {
                display: block;
                max-width: 100%;
            }

            .mobile-inventory-details {
                margin-top: 16px;
                padding-top: 16px;
                border-top: 1px solid #eceff4;
            }

            .mobile-inventory-detail {
                display: flex;
                justify-content: space-between;
                gap: 16px;
                padding: 10px 0;
                border-bottom: 1px solid #eceff4;
            }

            .mobile-inventory-detail:last-of-type {
                border-bottom: 0;
            }

            .mobile-inventory-label {
                font-weight: 600;
                color: #5b667a;
            }

            .mobile-inventory-value {
                text-align: right;
                color: #0f172a;
            }

            .mobile-inventory-actions {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                padding-top: 16px;
                border-top: 1px solid #eceff4;
                margin-top: 12px;
            }

            .mobile-inventory-actions .btn {
                margin-right: 0 !important;
                font-size: 13px;
                padding: 8px 14px;
            }
        }


        @media screen and (max-width: 768px) {
            .table-scroll-top {
                display: block;
                -webkit-overflow-scrolling: touch !important;
                /* smooth scrolling on iOS */
            }

            select#filterCategory {
                font-size: 12px !important;
            }

            select#filterBrand {
                font-size: 12px !important;
            }

            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch !important;
            }

            .form-control-sm {
                min-height: calc(1.5em + .5rem + 2px);
                padding: .25rem .5rem;
                font-size: 13px !important;
                border-radius: .2rem;
            }

            .search-set {
                margin-right: 1rem !important;
            }

            div#DataTables_Table_0_filter {
                margin-top: 10px !important;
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
                margin-bottom: .1rem !important;
            }

            .dataTables_filter {
                text-align: left !important;
            }
        }

        @media screen and (max-width: 768px) {
            .inventory-date-filter {
                width: 100%;
                justify-content: space-between;
                gap: 10px;
                display: flex;
            }

            .inventory-date-field {
                min-width: 0;
                flex: 1 1 50%;
                width: 50%;
            }

            .inventory-date-field .form-control {
                width: 100%;
                min-width: 0;
                padding-left: 0.35rem;
                padding-right: 0.35rem;
                font-size: 12px !important;
            }

            .inventory-date-field label {
                font-size: 12px;
                margin-bottom: 5px;
            }
            
            div.dataTables_wrapper div.dataTables_length {
                text-align: left;
                margin-top: 15px;
                margin-bottom: 10px;
            }

            div.dataTables_wrapper div.dataTables_length label {
                display: flex !important;
                align-items: center;
                gap: 5px;
                white-space: nowrap;
                font-size: 13px;
            }

            div.dataTables_wrapper div.dataTables_length select {
                width: auto !important;
                display: inline-block !important;
                padding: 4px 8px;
            }
        }

        @media screen and (width: 768px) {
            .table th.d-md-none,
            .table td.d-md-none,
            .table .toggle-details.d-md-none {
                display: table-cell !important;
            }

            .table .toggle-details.d-md-none {
                display: inline-flex !important;
            }

            .table .mobile-inventory-details.d-md-none.show {
                display: block !important;
            }
        }

        .modal-content {
            width: 80% !important;
        }
        @media screen and (max-width: 768px) {

    /* badha buttons hide */
    .dataTables_paginate .pagination li {
        display: none !important;
    }

    /* Previous button */
    .dataTables_paginate .pagination li:first-child {
        display: inline-block !important;
    }

    /* Active/current page */
    .dataTables_paginate .pagination li.active {
        display: inline-block !important;
    }

    /* Ellipsis (...) */
    .dataTables_paginate .pagination li.disabled {
        display: inline-block !important;
    }

    /* Last page before Next */
    .dataTables_paginate .pagination li:nth-last-child(2) {
        display: inline-block !important;
    }

    /* Next button */
    .dataTables_paginate .pagination li:last-child {
        display: inline-block !important;
    }
}
    </style>
    @if (session('error'))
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

    <!-- Quantity History Modal -->
    <div class="modal fade" id="quantityHistoryModal" tabindex="-1" aria-labelledby="quantityHistoryLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="quantityHistoryLabel">Quantity History</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="quantityHistoryContent">
                    <!-- History content will be injected here -->
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>All Inventory</h4>
            </div>
            <div class="page-btn">
                <a href="{{ route('product.add') }}" class="btn btn-sm btn-added"><img
                        src="{{ env('ImagePath') . '/admin/assets/img/icons/plus.svg' }}" alt="img" class="me-1">New
                    Product</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class=" justify-content-between align-items-center">
                    <!-- <div class="search-set d-flex mt-2 mx-2">
                        <div class="search-path"></div>
                        <div class="search-input">
                            <a class="btn btn-searchset">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/search-white.svg' }}"
                                    alt="img">
                            </a>
                        </div>
                    </div> -->

                    <div class="search-set d-flex mt-2 mx-2 mb-2">
                        <div class="inventory-date-filter">
                            <div class="inventory-date-field">
                                <label for="">Start Date</label>
                                <input type="date" id="startDate" class="form-control form-control-sm">
                            </div>
                            <div class="inventory-date-field">
                                <label for="">End Date</label>
                                <input type="date" id="endDate" class="form-control form-control-sm">
                            </div>

                        </div>
                    </div>

                    {{--
                    <div class="row">
                        <div class="col-6 col-md-6 mb-3 px-1">
                            <div class="form-group mb-0">
                                <label for="filterCategory" class="form-label mb-1">Category</label>
                                <select id="filterCategory" class="form-control form-control-sm">
                                    <option value="">All Categories</option>
                                    @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Brand Filter -->
                        <div class="col-6 col-md-6 mb-3 px-1">
                            <div class="form-group mb-0">
                                <label for="filterBrand" class="form-label mb-1">Brand</label>
                                <select id="filterBrand" class="form-control form-control-sm">
                                    <option value="">All Brands</option>
                                    @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    --}}
                </div>
                <!-- <div class="table-scroll-top">
                                        <div></div>
                                    </div> -->
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th class="d-md-none">Details</th>
                                <th>SKU</th>
                                <th>Price</th>
                                <th>Initial Stock</th>
                                <th>Current Stock</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>

                </div>
            </div>
        </div>

    </div>

    <!-- Edit Product Modal -->
    <div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Form will be loaded dynamically -->
                    <form id="editProductForm">
                        <input type="hidden" name="id" id="editProductId">
                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-control" name="name" id="editProductName" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">SKU</label>
                            <input type="text" class="form-control" name="sku" id="editProductSku" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price</label>
                            <input type="number" class="form-control" name="price" id="editProductPrice" readonly>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Initial Stock</label>
                                <input type="number" class="form-control" name="initial_stock" id="editProductinitialStock"
                                    readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Current Stock</label>
                                <input type="number" class="form-control" name="current_stock" id="editProductStock"
                                    readonly>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Stock Update</label>
                            <div>
                                <input type="radio" name="stock_action" id="addStock" value="add">
                                <label for="addStock">Add Quantity</label>

                                <input type="radio" name="stock_action" id="minusStock" value="minus"
                                    class="ms-3">
                                <label for="minusStock">Minus Quantity</label>
                            </div>
                        </div>

                        <!-- Hidden textbox for entering quantity -->
                        <div class="mb-3 d-none" id="stockQuantityBox">
                            <label class="form-label" id="stockQuantityLabel">Quantity</label>
                            <input type="number" class="form-control" name="stock_quantity" id="stockQuantity">
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary me-2">Save Changes</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('js')
    <script>
        $(document).ready(function() {
            var authToken = localStorage.getItem("authToken");
            var table;

            // Listen for changes on startDate and endDate
            $(document).on("change", "#startDate, #endDate", function() {
                let startDate = $("#startDate").val();
                let endDate = $("#endDate").val();
                var subBranchId1 = localStorage.getItem('selectedSubAdminId');

                // Run only if both dates are selected
                if (!startDate || !endDate) {
                    return;
                }

                $.ajax({
                    url: "/api/products/filter",
                    type: "GET",
                    data: {
                        start_date: startDate,
                        end_date: endDate,
                        sub_branch_id: subBranchId1
                    },
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        console.log(response);

                        if (response.inventory && response.inventory.length > 0) {
                            let tableBody = [];

                            response.inventory.forEach(p => {
                                let productName = p.product_name || 'N/A';
                                let sku = p.sku || 'N/A';
                                let initialStock = p.initial_stock ?? 'N/A';
                                let currentStock = p.current_stock ?? 'N/A';
                                let price = p.price || 'N/A';

                                let actionBtns = `
                            <a class="me-3 btn btn-primary" href="/inventory-View/${p.id}" style="color: white;font-size: 13px;">
                                View History
                            </a>
                            <a class="me-3 edit-product btn btn-primary" data-id="${p.id}" href="javascript:void(0);" style="color: white;font-size: 13px;">
                                Add / Edit Stock
                            </a>
                        `;

                                let collapseId = `details-${p.id}`;
                                let mobileDetails = `
                            <div class="collapse mobile-inventory-details d-md-none" id="${collapseId}">
                                <div class="mobile-inventory-detail">
                                    <span class="mobile-inventory-label">SKU:</span>
                                    <span class="mobile-inventory-value">${sku}</span>
                                </div>
                                <div class="mobile-inventory-detail">
                                    <span class="mobile-inventory-label">Price:</span>
                                    <span class="mobile-inventory-value">${price}</span>
                                </div>
                                <div class="mobile-inventory-detail">
                                    <span class="mobile-inventory-label">Initial Stock:</span>
                                    <span class="mobile-inventory-value">${initialStock}</span>
                                </div>
                                <div class="mobile-inventory-detail">
                                    <span class="mobile-inventory-label">Current Stock:</span>
                                    <span class="mobile-inventory-value">${currentStock}</span>
                                </div>
                                <div class="mobile-inventory-actions">
                                    ${actionBtns}
                                </div>
                            </div>
                        `;

                                let detailsColumn = `
                            <a href="#${collapseId}" class="toggle-details d-md-none" data-bs-toggle="collapse">
                                <i class="fas fa-plus-circle" style="color:#2f198a; font-size:18px;"></i>
                            </a>
                        `;

                                tableBody.push([
                                    `<span class="product-name-cell">${productName}</span>${mobileDetails}`, // 0 Product Name with wrapping
                                    detailsColumn, // 1 Details (required)
                                    sku, // 2
                                    price, // 3
                                    initialStock, // 4
                                    currentStock, // 5
                                    actionBtns // 6
                                ]);

                            });

                            table.clear().rows.add(tableBody).draw();
                        } else {
                            table.clear().draw();
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });
            });


            // Capitalize helper
            function capitalizeWords(str) {
                if (!str || str.trim() === '') return 'N/A';
                return str.replace(/\b\w/g, function(char) {
                    return char.toUpperCase();
                });
            }
            const stockBox = $("#stockQuantityBox");
            const stockLabel = $("#stockQuantityLabel");

            $("#addStock").on("change", function() {
                stockBox.removeClass("d-none");
                stockLabel.text("How much to Add?");
            });

            $("#minusStock").on("change", function() {
                stockBox.removeClass("d-none");
                stockLabel.text("How much to Minus?");
            });

            function fetchinventory() {
                var categoryId = $('#filterCategory').val();
                var brandId = $('#filterBrand').val();
                var subBranchId = localStorage.getItem('selectedSubAdminId');

                $.ajax({
                    url: "/api/inventory-list",
                    type: "GET",
                    dataType: "json",
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    data: {
                        category_id: categoryId,
                        brand_id: brandId,
                        sub_branch_id: subBranchId
                    },
                    success: function(response) {


                        if (response.status) {
                            let products = response.inventory || [];
                            let lowStockThreshold = response.lowStockThreshold || 0;
                            let tableBody = [];

                            // $.each(products, function (index, product) {
                            //     console.log(product.current_stock);
                            //     let productName = capitalizeWords(product.product_name || 'N/A');
                            //     let sku = product.sku || 'N/A';
                            //     let price = product.price || 'N/A';
                            //     let initialStock = product.initial_stock ?? 'N/A';
                            //     let currentStock = product.current_stock ?? 'N/A';

                            //     // Show Low Stock badge
                            //     let stockDisplay =
                            //         `<span class="quantity-history" data-id="${product.id}" style="cursor:pointer; border: 1px solid #ececec; padding: 4px 8px; border-radius: 4px; display: inline-block;">${currentStock}</span>`;
                            //     if (currentStock !== 'N/A' && parseInt(currentStock) <= lowStockThreshold) {
                            //         stockDisplay += ` <span class="badge bg-danger ms-1">Low Stock</span>`;
                            //     }

                            //     // Action buttons
                            //     let actionBtns = `
                        //     <a class="me-3 btn btn-primary" href="/inventory-View/${product.id}" style="color: white;font-size: 13px;">
                        //         View History
                        //     </a>
                        //     <a class="me-3 edit-product btn btn-primary" data-id="${product.id}" href="javascript:void(0);" style="color: white;font-size: 13px;">
                        //         Add / Edit Stock
                        //     </a>
                        // `;

                            //     // ✅ Match 6 columns with table header
                            //     tableBody.push([
                            //         productName,
                            //         sku,
                            //         price,
                            //         initialStock,
                            //         stockDisplay,
                            //         actionBtns
                            //     ]);
                            // });

                            $.each(products, function(index, product) {
                                let productName = capitalizeWords(product.product_name ||
                                    'N/A');
                                let sku = product.sku || 'N/A';
                                let price = product.price || 'N/A';
                                let initialStock = product.initial_stock ?? 'N/A';
                                let currentStock = product.current_stock ?? 'N/A';
                                let id = product.id;

                                // Low stock badge
                                let stockDisplay =
                                    `<span class="quantity-history" data-id="${id}" style="cursor:pointer;">${currentStock}</span>`;
                                if (currentStock !== 'N/A' && parseInt(currentStock) <= response
                                    .lowStockThreshold) {
                                    stockDisplay +=
                                        ` <span class="badge bg-danger ms-1">Low Stock</span>`;
                                }

                                // Action buttons
                                let actionBtns = `
        <a class="me-3 btn btn-primary" href="/inventory-View/${id}" style="color: white;font-size: 13px;">View History</a>
        <a class="me-3 edit-product btn btn-primary" data-id="${id}" href="javascript:void(0);" style="color: white;font-size: 13px;">Add / Edit Stock</a>
    `;

                                // collapse ID
                                let collapseId = `details-${id}`;

                                // ✅ Mobile only toggle (+ icon)
                                let mobileDetails = `
        <div class="collapse mobile-inventory-details d-md-none" id="${collapseId}">
            <div class="mobile-inventory-detail">
                <span class="mobile-inventory-label">SKU:</span>
                <span class="mobile-inventory-value">${sku}</span>
            </div>
            <div class="mobile-inventory-detail">
                <span class="mobile-inventory-label">Price:</span>
                <span class="mobile-inventory-value">${price}</span>
            </div>
            <div class="mobile-inventory-detail">
                <span class="mobile-inventory-label">Initial Stock:</span>
                <span class="mobile-inventory-value">${initialStock}</span>
            </div>
            <div class="mobile-inventory-detail">
                <span class="mobile-inventory-label">Current Stock:</span>
                <span class="mobile-inventory-value">${currentStock}</span>
            </div>
            <div class="mobile-inventory-actions">
                ${actionBtns}
            </div>
        </div>
    `;

                                let detailsColumn = `
        <a href="#${collapseId}" class="toggle-details d-md-none" data-bs-toggle="collapse">
            <i class="fas fa-plus-circle" style="color:#2f198a; font-size:18px;"></i>
        </a>
    `;

                                // ✅ Match thead columns exactly (7 columns)
                                tableBody.push([
                                    `<span class="product-name-cell">${productName}</span>${mobileDetails}`, // Product Name with wrapping
                                    detailsColumn, // Details (mobile)
                                    sku,
                                    price,
                                    initialStock,
                                    stockDisplay,
                                    actionBtns
                                ]);
                            });

                            // Populate DataTable
                            table.clear().rows.add(tableBody).draw();
                        } else {
                            table.clear().draw();
                            $(".table tbody").html('<tr><td colspan="6">No inventory found</td></tr>');
                        }
                    },
                    error: function() {
                        alert("Error fetching inventory.");
                    }
                });
            }

            // ✅ Initialize DataTable
            var table = $('.table').DataTable({
                responsive: true,
                searching: true,
                paging: true,
                info: true,
                autoWidth: false,
                ordering: false,
                dom: '<"top"f>rt<"bottom d-flex flex-column flex-md-row justify-content-between align-items-center mt-3"lp><"clear">',
                columnDefs: [{
                        targets: 1,
                        visible: true,
                        className: "d-md-none"
                    } // make Details visible on desktop for alignment
                ]
            });


            // ✅ Load products on page load
            fetchinventory();

            // ✅ Reload when filters change
            $('#filterCategory, #filterBrand').on('change', function() {
                fetchinventory();
            });
            // ✅ Open Edit Modal
            $(document).on("click", ".edit-product", function() {
                var authToken = localStorage.getItem("authToken");
                let productId = $(this).data("id");

                // alert(productId)
                // Fetch product details from API
                $.ajax({
                    url: "/api/products_edit_inventroy/" + productId,
                    type: "GET",
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    success: function(response) {
                        if (response.status) {
                            let product = response.product;
                            console.log(product);

                            // Fill modal fields
                            $("#editProductId").val(product.id);
                            $("#editProductName").val(product.product_name);
                            $("#editProductSku").val(product.sku);
                            $("#editProductPrice").val(product.price);
                            $("#editProductinitialStock").val(product.initial_stock);
                            $("#editProductStock").val(product.current_stock);

                            // Show modal
                            $("#editProductModal").modal("show");
                        } else {
                            alert("Product not found!");
                        }
                    }
                });
            });

            // ✅ Handle Save Changes
            $("#editProductForm").on("submit", function(e) {
                e.preventDefault();

                let productId = $("#editProductId").val();
                const sub_branch_id = localStorage.getItem('selectedSubAdminId');
                var authToken = localStorage.getItem("authToken");
                let stockAction = $("input[name='stock_action']:checked").val(); // 'add' or 'minus'
                let stockQuantity = $("#stockQuantity").val(); // the textbox value
                let formData = {
                    name: $("#editProductName").val(),
                    sku: $("#editProductSku").val(),
                    price: $("#editProductPrice").val(),
                    current_stock: $("#editProductStock").val(),
                    initial_stock: $("#editProductinitialStock").val(),
                    sub_branch_id: sub_branch_id,
                    stock_action: stockAction, // <-- add this
                    stock_quantity: stockQuantity // <-- and this
                };

                $.ajax({
                    url: "/api/inventory_update/" + productId,
                    type: "POST",
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    data: formData,
                    success: function(response) {
                        if (response.status) {
                            $("#editProductModal").modal("hide");
                            fetchinventory(); // refresh table
                        } else {
                            alert("Update failed!");
                        }
                    }
                });
            });

            $(document).on('shown.bs.collapse', '.mobile-inventory-details', function() {
                let toggle = $(`.toggle-details[href="#${this.id}"]`);
                toggle.find('i')
                    .removeClass('fa-plus-circle')
                    .addClass('fa-minus-circle')
                    .css('color', '#dc3545');
            });

            $(document).on('hidden.bs.collapse', '.mobile-inventory-details', function() {
                let toggle = $(`.toggle-details[href="#${this.id}"]`);
                toggle.find('i')
                    .removeClass('fa-minus-circle')
                    .addClass('fa-plus-circle')
                    .css('color', '#2f198a');
            });

        });
    </script>
@endpush
