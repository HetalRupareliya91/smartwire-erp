@extends('layout.app')

@section('title', 'Product List')

@section('content')
    @php
        $subAdminId = session('selectedSubAdminId');
        $role = Auth::user()->role;
    @endphp
    <style>
        /* Product Name Wrapping */
        table.datanew tbody td:first-child {
            max-width: 300px;
            word-wrap: break-word;
            word-break: break-word;
            white-space: normal;
        }

        table.datanew tbody td:first-child a {
            word-wrap: break-word;
            word-break: break-word;
            white-space: normal;
            display: inline-block;
            max-width: 100%;
        }

        .sorting_1 {
            display: flex !important;
            align-items: center !important;
            gap: 5px !important;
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


        @media screen and (max-width: 768px) {
            .table-scroll-top {
                display: block;
                -webkit-overflow-scrolling: touch !important;
                /* smooth scrolling on iOS */
            }

            select#filterCategory {
                font-size: 12px !important;
            }



            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch !important;
            }

            .form-control-sm {
                min-height: calc(1.5em + .5rem + 2px);
                padding: 8px !important;
                font-size: 13px !important;
                border-radius: .2rem;
            }

            .search-set {
                margin-right: 1rem !important;
            }
        }

        /* Desktop: show all columns normally */
        @media (min-width: 769px) {

            table.datanew thead th,
            table.datanew tbody td {
                display: table-cell !important;
            }

            /* Hide the Details toggle column on desktop */
            table.datanew thead th.details-column,
            table.datanew tbody td:nth-child(2) {
                display: none !important;
            }
        }

        /* Mobile: hide non-essential columns, show Details toggle */
        @media (max-width: 768px) {

            table.datanew thead th:nth-child(n+3),
            table.datanew tbody td:nth-child(n+3) {
                display: none !important;
            }
             select#filterCategory {
                font-size: 12px !important;
            }

            select#filterCode {
                font-size: 12px !important;
                width: 164px !important;
            }

            table.datanew thead th.details-column,
            table.datanew tbody td:nth-child(2) {
                display: table-cell !important;
                text-align: center;
                vertical-align: middle;
                width: 50px;
            }

            .toggle-details i {
                font-size: 18px;
            }
             #exportAllChallan,
            #exportPdf {
                width: 48% !important;
                flex: 0 0 48% !important;
                max-width: 48% !important;
                min-width: 48% !important;
                margin: 0 !important;
                padding: 6px 0px !important;
                font-size: 13px !important;
            }

            /* Optional: Adjust icon size */
            #exportAllChallan i,
            #exportPdf i {
                font-size: 12px !important;
                margin-right: 4px !important;
            }
            
        }
         @media (min-width: 768px) and (max-width: 1024px) {

   #exportAllChallan,
    #exportPdf {
        width: auto !important;
        flex: unset !important;
        max-width: none !important;
        min-width: auto !important;
        display: inline-flex !important;
        align-items: center;
        gap: 4px;
        padding: 6px 12px !important;
        font-size: 14px !important;
        white-space: nowrap;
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
                <h4>All Products</h4>
                <!--<h6>Manage your products</h6>-->
            </div>
            <div class="page-btn">
                @if (app('hasPermission')(1, 'add'))
                    <a href="{{ route('product.add') }}" class="btn btn-sm btn-added"><img
                            src="{{ env('ImagePath') . '/admin/assets/img/icons/plus.svg' }}" alt="img"
                            class="me-1">New
                        Product</a>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div
                    class="d-flex flex-column flex-md-row justify-content-between align-items-md-center flex-wrap mb-3 gap-2">

                    <!-- Left: Filters -->
                    <div class="d-flex gap-3" style="width: -2%;">
                        <!-- Category Filter -->
                        <div class="form-group mb-0 w-100">
                            <label for="filterCategory" class="form-label mb-1">Category</label>
                            <select id="filterCategory" class="form-control form-control-sm select2-category"
                                style="width: 100%;">
                                <option value="">All Categories</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Code Filter -->
                        @if ($subAdminId == 1 && $role == 'admin')
                            <div class="form-group mb-0 w-100">
                                <label for="filterCode" class="form-label mb-1">Product Code</label>
                                <select id="filterCode" class="form-control form-control-sm select2-product-code"
                                    style="width: 100%;">
                                    <option value="">All Product Codes</option>
                                </select>
                            </div>
                        @endif
                    </div>


                       <!-- Right: Export Buttons -->
                    <div class="d-flex flex-wrap gap-2 col-12 col-md-auto">
                        <button id="exportAllChallan" class="btn btn-sm btn-success col-6 col-md-auto">
                            <i class="fas fa-file-excel me-1"></i> Excel
                        </button>
                        <button id="exportPdf" class="btn btn-sm btn-danger col-6 col-md-auto">
                            <i class="fas fa-file-pdf me-1"></i> PDF
                        </button>
                    </div>
                </div>



                <div class="table-scroll-top">
                    <div></div>
                </div>
                <div class="table-responsive">
                    <table class="table  datanew">
                        <thead>
                            <tr>
                                <!-- <th>
                                                                                                                    <label class="checkboxs">
                                                                                                                        <input type="checkbox" id="select-all">
                                                                                                                        <span class="checkmarks"></span>
                                                                                                                    </label>
                                                                                                                </th> -->
                                <th>Product Name</th>
                                <th class="details-column">Details</th>
                                <th>SKU Code</th>
                                <th>Category </th>
                                @if ($subAdminId == 1 && $role == 'admin')
                                    <th>Brand</th>
                                @endif
                                <th>Price</th>
                                <th>Quantity</th>
                                <!-- <th>Product Type</th> -->
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="productsTableBody">


                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            // Pass PHP variables to JavaScript
            var subAdminId = {{ $subAdminId ?? 0 }};
            var userRole = "{{ $role ?? '' }}";
            var isFirstBranch = (subAdminId == 1 && userRole == 'admin');

            var authToken = localStorage.getItem("authToken");
            var table = $('.datanew').DataTable(); // Initialize DataTable

            // Initialize Select2 for Category filter
            $('#filterCategory').select2({
                placeholder: "Search Category",
                allowClear: true,
                width: '100%',
                minimumInputLength: 0 // Allow showing all options on focus
            });

            // Initialize Select2 for Product Code filter (only for first branch)
            if (isFirstBranch) {
                $('#filterCode').select2({
                    placeholder: "Search Product Code",
                    allowClear: true,
                    width: '100%',
                    ajax: {
                        url: "/api/getAllProduct",
                        type: "GET",
                        dataType: "json",
                        delay: 250,
                        headers: {
                            "Authorization": "Bearer " + authToken
                        },
                        data: function(params) {
                            const subBranchId = localStorage.getItem('selectedSubAdminId');
                            return {
                                product_code: params.term || '', // search term for product code
                                sub_branch_id: subBranchId
                            };
                        },
                        processResults: function(data, params) {
                            if (data.status && data.data) {
                                // Extract unique product codes
                                const productCodes = [];
                                const seenCodes = new Set();
                                const searchTerm = (params.term || '').toLowerCase();

                                data.data.forEach(function(product) {
                                    if (product.product_code && !seenCodes.has(product
                                            .product_code)) {
                                        const code = product.product_code;
                                        // Filter by search term if provided
                                        if (!searchTerm || code.toLowerCase().includes(
                                                searchTerm)) {
                                            seenCodes.add(code);
                                            productCodes.push({
                                                id: code,
                                                text: code
                                            });
                                        }
                                    }
                                });

                                return {
                                    results: productCodes
                                };
                            }
                            return {
                                results: []
                            };
                        },
                        cache: true
                    },
                    minimumInputLength: 0 // Allow showing all options on focus
                });
            }

            // Fetch sub-admins for admin users
            $.ajax({
                    url: "/api/get_subadmin",
                    type: "GET",
                    headers: {
                        "Authorization": "Bearer " + authToken
                    }
                })
                .then(res => res.json())
                .then(response => {
                    if (response.status) {
                        const select = document.getElementById("filterSubBranch");
                        const selectDiv = select.parentElement;
                        const role = response.role;

                        if (role === 'admin') {
                            document.getElementById('subBranchContainer').style.display =
                                'block'; // Show the select
                        }

                        // Add "Show All" option for admin
                        if (role === 'admin') {
                            const showAllOption = document.createElement("option");
                            showAllOption.value = "";
                            showAllOption.textContent = "All Sub-Branches";
                            select.appendChild(showAllOption);
                        }

                        // Populate options
                        response.data.forEach(item => {
                            const option = document.createElement("option");
                            option.value = item.id;
                            option.textContent = item.name;
                            select.appendChild(option);
                        });

                        // Set previous selected ID from localStorage
                        const savedId = localStorage.getItem('selectedSubAdminId');
                        if (savedId && role === 'admin') {
                            const optionExists = response.data.some(item => item.id == savedId);
                            if (optionExists) {
                                $('#filterSubBranch').val(savedId);
                            }
                        }
                    }
                });

            // Define the function FIRST
            function fetchProducts() {
                var categoryId = $('#filterCategory').val();
                var productCode = isFirstBranch ? ($('#filterCode').val() || '') : '';
                // var subBranchId = $('#filterSubBranch').val();
                const subBranchId = localStorage.getItem('selectedSubAdminId');

                // Show loading indicator in table body
                var colspan = isFirstBranch ? 9 : 8;
                $('#productsTableBody').html(`<tr><td colspan="${colspan}" style="text-align: center; padding: 40px;">
                    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 mb-0" style="color: #7367F0; font-weight: 500;">Please wait, loading products...</p>
                </td></tr>`);

                $.ajax({
                    url: "/api/getAllProduct",
                    type: "GET",
                    dataType: "json",
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    data: {
                        category_id: categoryId,
                        product_code: productCode,
                        sub_branch_id: subBranchId
                    },
                    success: function(response) {
                        if (response.status) {
                            let products = response.data;
                            let currencySymbol = response.currencySymbol || '₹';
                            let currencyPosition = response.currencyPosition || 'left';
                            let tableBody = [];

                            let lowStockThreshold = response.lowStockThreshold || 0;


                            // Function to capitalize first letter of each word
                            function capitalizeWords(str) {
                                if (!str || str.trim() === '') return 'N/A';
                                return str.replace(/\b\w/g, function(char) {
                                    return char.toUpperCase();
                                });
                            }

                            function buildFullProductName(product) {
                                let parts = [];

                                if (product.product_code) parts.push(product.product_code);
                                if (product.name) parts.push(product.name);
                                if (product.shape?.shape_name) parts.push(product.shape.shape_name);
                                if (product.watt?.wattname) parts.push(product.watt.wattname);
                                if (product.body_color?.color_name) parts.push(product.body_color
                                    .color_name);
                                if (product.power_connector?.power_connector_name) parts.push(product
                                    .power_connector.power_connector_name);
                                if (product.surge?.surge_name) parts.push(product.surge.surge_name);
                                if (product.temparature?.temparature_name) parts.push(product
                                    .temparature.temparature_name);
                                if (product.size?.size_name) parts.push(product.size.size_name);
                                // if (product.quantity_type?.quantity_type)
                                //         parts.push(product.quantity_type.quantity_type);
                                return parts.join(' ');
                            }

                            $.each(products, function(index, product) {
                                let productFullName = buildFullProductName(product);
                                let sku = product.SKU || 'N/A';
                                let quantity = product.quantity ?? 'N/A';
                                let categoryName = capitalizeWords(product.category ? product
                                    .category.name : "N/A");
                                let brandName = capitalizeWords(product.brand ? product.brand
                                    .name : "N/A");

                                let createdAt = capitalizeWords(product.product_type ? product
                                    .product_type
                                    .name : "N/A");
                                let detailsToggle = `
                                        <a href="#details-${product.id}" class="toggle-details d-md-none" data-bs-toggle="collapse">
                                            <i class="fas fa-plus-circle" style="color: #2f198a;"></i>
                                        </a>
                                    `;


                                let productImage =
                                    '{{ env('ImagePath') . 'admin/assets/img/product/noimage.png' }}';
                                const ImagePath = "{{ env('ImagePath') . 'storage/' }}";
                                if (product.images) {
                                    let imagesArray = typeof product.images === "string" ? JSON
                                        .parse(product.images) : product.images;
                                    if (Array.isArray(imagesArray) && imagesArray.length > 0) {
                                        productImage = `${ImagePath}${imagesArray[0]}`;
                                    }
                                }

                                let formattedPrice = 'N/A';
                                if (product.price !== undefined && product.price !== null &&
                                    product.price !== '') {
                                    if (currencyPosition === 'left') {
                                        formattedPrice = currencySymbol + product.price;
                                    } else {
                                        formattedPrice = product.price + currencySymbol;
                                    }
                                }

                                let quantityDisplay =
                                    `<span class="quantity-history" data-id="${product.id}" style="cursor:pointer; border: 1px solid #ececec; padding: 4px 8px; border-radius: 4px; display: inline-block;">${quantity}</span>`;
                                if (quantity !== 'N/A' && parseInt(quantity) <=
                                    lowStockThreshold) {
                                    quantityDisplay +=
                                        ` <span class="badge bg-danger ms-1">Low Stock</span>`;
                                }

                                // Build table row array conditionally based on branch
                                let rowData = [
                                    `<div style="display: flex; align-items: center;">

                                    <a href="/product-view/${product.id}" class="product-img mb-1">
                                        <img src="${productImage}" alt="product" style="max-width: 60px;">
                                    </a>
                                    <a href="/product-view/${product.id}" style="color: #1b2850; font-weight: 500; text-align: left; margin-left: 8px; word-wrap: break-word; word-break: break-word; white-space: normal; max-width: 250px; display: inline-block;">
                                        ${productFullName}
                                    </a>

                                </div>

                                  <!-- Collapsible Details (visible only on mobile) -->
                                    <div class="collapse mt-2 d-md-none" id="details-${product.id}">
                                        <div class="card card-body p-2 bg-light border">
                                            <p class="mb-1"><strong>SKU:</strong> ${sku}</p>
                                            <p class="mb-1"><strong>Category:</strong> ${categoryName}</p>
                                            ${isFirstBranch ? `<p class="mb-1"><strong>Brand:</strong> ${brandName}</p>` : ''}
                                            <p class="mb-1"><strong>Price:</strong> ${formattedPrice}</p>
                                            <p class="mb-1"><strong>Quantity:</strong> ${quantityDisplay}</p>
                                            <div class="mt-2">
                                                ${`@if (app('hasPermission')(1, 'view'))
                                                                             <a class="me-3 btn btn-sm btn-primary" style="color:white; font-size: 13px;" href="/inventory-View/${product.id}">
                                                                                History
                                                                            </a>
                                                                            @endif
                                                                            @if (app('hasPermission')(1, 'view'))
                                                                            <a class="me-3" href="/product-view/${product.id}">
                                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 9C11.206 9.00524 10.4459 9.32299 9.88447 9.88447C9.32299 10.4459 9.00524 11.206 9 12C9 13.642 10.358 15 12 15C13.641 15 15 13.642 15 12C15 10.359 13.641 9 12 9Z" fill="#092C4C"/>
                                        <path d="M12 5C4.36704 5 2.07304 11.617 2.05204 11.684L1.94604 12L2.05105 12.316C2.07305 12.383 4.36704 19 12 19C19.633 19 21.927 12.383 21.948 12.316L22.054 12L21.949 11.684C21.927 11.617 19.633 5 12 5ZM12 17C6.64904 17 4.57604 13.154 4.07404 12C4.57804 10.842 6.65204 7 12 7C17.351 7 19.424 10.846 19.926 12C19.422 13.158 17.348 17 12 17Z" fill="#092C4C"/>
                                        </svg>
                                                                                </a>
                                                                                @endif
                                                                                @if (app('hasPermission')(1, 'edit'))
                                                                                <a class="me-3" href="/edit-product/${product.id}">
                                                                                    <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M15.045 5.401C15.423 5.023 15.631 4.521 15.631 3.987C15.631 3.453 15.423 2.951 15.045 2.573L13.459 0.987001C13.081 0.609001 12.579 0.401001 12.045 0.401001C11.511 0.401001 11.009 0.609001 10.632 0.986001L0 11.585V16H4.413L15.045 5.401ZM12.045 2.401L13.632 3.986L12.042 5.57L10.456 3.985L12.045 2.401ZM2 14V12.415L9.04 5.397L10.626 6.983L3.587 14H2ZM0 18H16V20H0V18Z" fill="#092C4C"/>
                                        </svg>
                                                                            </a>
                                                                            @endif
                                                                            @if (app('hasPermission')(1, 'delete'))
                                                                            <a class="confirm-text delete-product" data-id="${product.id}" href="javascript:void(0);">
                                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M5 20C5 20.5304 5.21071 21.0391 5.58579 21.4142C5.96086 21.7893 6.46957 22 7 22H17C17.5304 22 18.0391 21.7893 18.4142 21.4142C18.7893 21.0391 19 20.5304 19 20V8H21V6H17V4C17 3.46957 16.7893 2.96086 16.4142 2.58579C16.0391 2.21071 15.5304 2 15 2H9C8.46957 2 7.96086 2.21071 7.58579 2.58579C7.21071 2.96086 7 3.46957 7 4V6H3V8H5V20ZM9 4H15V6H9V4ZM8 8H17V20H7V8H8Z" fill="#092C4C"/>
                                                                        <path d="M9 10H11V18H9V10ZM13 10H15V18H13V10Z" fill="#092C4C"/>
                                                                    </svg>
                                                                            </a>
                                                                            @endif`}
            </div>
        </div>
    </div>`,
                                    detailsToggle,
                                    sku,
                                    categoryName
                                ];

                                // Add brandName only for first branch
                                if (isFirstBranch) {
                                    rowData.push(brandName);
                                }

                                // Add remaining columns
                                rowData.push(
                                    formattedPrice,
                                    quantityDisplay,
                                    `
                                                @if (app('hasPermission')(1, 'view'))
                                                 <a class="me-3 btn btn-sm btn-primary" style="color:white; font-size: 13px;" href="/inventory-View/${product.id}">
                                                    History
                                                </a>
                                                @endif
                                                @if (app('hasPermission')(1, 'view'))
                                                <a class="me-3" href="/product-view/${product.id}">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 9C11.206 9.00524 10.4459 9.32299 9.88447 9.88447C9.32299 10.4459 9.00524 11.206 9 12C9 13.642 10.358 15 12 15C13.641 15 15 13.642 15 12C15 10.359 13.641 9 12 9Z" fill="#092C4C"/>
        <path d="M12 5C4.36704 5 2.07304 11.617 2.05204 11.684L1.94604 12L2.05105 12.316C2.07305 12.383 4.36704 19 12 19C19.633 19 21.927 12.383 21.948 12.316L22.054 12L21.949 11.684C21.927 11.617 19.633 5 12 5ZM12 17C6.64904 17 4.57604 13.154 4.07404 12C4.57804 10.842 6.65204 7 12 7C17.351 7 19.424 10.846 19.926 12C19.422 13.158 17.348 17 12 17Z" fill="#092C4C"/>
        </svg>
                                                </a>
                                                @endif
                                                @if (app('hasPermission')(1, 'edit'))
                                                <a class="me-3" href="/edit-product/${product.id}">
                                                    <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M15.045 5.401C15.423 5.023 15.631 4.521 15.631 3.987C15.631 3.453 15.423 2.951 15.045 2.573L13.459 0.987001C13.081 0.609001 12.579 0.401001 12.045 0.401001C11.511 0.401001 11.009 0.609001 10.632 0.986001L0 11.585V16H4.413L15.045 5.401ZM12.045 2.401L13.632 3.986L12.042 5.57L10.456 3.985L12.045 2.401ZM2 14V12.415L9.04 5.397L10.626 6.983L3.587 14H2ZM0 18H16V20H0V18Z" fill="#092C4C"/>
        </svg>
                                                </a>
                                                @endif
                                                @if (app('hasPermission')(1, 'delete'))
                                                <a class="confirm-text delete-product" data-id="${product.id}" href="javascript:void(0);">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M5 20C5 20.5304 5.21071 21.0391 5.58579 21.4142C5.96086 21.7893 6.46957 22 7 22H17C17.5304 22 18.0391 21.7893 18.4142 21.4142C18.7893 21.0391 19 20.5304 19 20V8H21V6H17V4C17 3.46957 16.7893 2.96086 16.4142 2.58579C16.0391 2.21071 15.5304 2 15 2H9C8.46957 2 7.96086 2.21071 7.58579 2.58579C7.21071 2.96086 7 3.46957 7 4V6H3V8H5V20ZM9 4H15V6H9V4ZM8 8H17V20H7V8H8Z" fill="#092C4C"/>
                                            <path d="M9 10H11V18H9V10ZM13 10H15V18H13V10Z" fill="#092C4C"/>
                                        </svg>
                                                </a>
                                                @endif
                                                `
                                );

                                tableBody.push(rowData);
                            });
                            table.clear().rows.add(tableBody).draw();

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

                        } else {
                            table.clear().draw();
                            var colspan = isFirstBranch ? 9 : 8;
                            $('#productsTableBody').html(`<tr><td colspan="${colspan}" style="text-align: center; padding: 40px; color: #6c757d;">
                                <i class="fas fa-inbox" style="font-size: 48px; color: #dee2e6; margin-bottom: 15px; display: block;"></i>
                                <strong style="font-size: 16px; display: block; margin-bottom: 5px;">No products found</strong>
                                <span style="font-size: 14px;">Try adjusting your filters or check back later.</span>
                            </td></tr>`);
                        }
                    },
                    error: function(xhr, status, error) {
                        var colspan = isFirstBranch ? 9 : 8;
                        var errorMessage = "Error fetching products. Please try again.";
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        table.clear().draw();
                        $('#productsTableBody').html(`<tr><td colspan="${colspan}" style="text-align: center; padding: 40px; color: #dc3545;">
                            <i class="fas fa-exclamation-triangle" style="font-size: 48px; color: #dc3545; margin-bottom: 15px; display: block;"></i>
                            <strong style="font-size: 16px; display: block; margin-bottom: 5px;">Error Loading Products</strong>
                            <span style="font-size: 14px;">${errorMessage}</span>
                        </td></tr>`);

                        console.error("Error fetching products:", error);
                    }
                });
            }
            $(document).on('click', '.quantity-history', function() {
                const productId = $(this).data('id');

                $.ajax({
                    url: `/api/product-quantity-history/${productId}`,
                    type: "GET",
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(res) {
                        if (res.status) {
                            let content = `<h5>${res.product}</h5><ul class="list-group">`;
                            res.history.forEach(item => {
                                content += `
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>${item.type}</strong> - ${item.note}<br>
                                                <small>${item.date}</small>
                                            </div>
                                        <span class="badge bg-${item.type === 'Added' ? 'success' : 'danger'} px-4 py-2 small">${item.quantity}</span>
                                        </li>
                                    `;
                            });
                            content += `</ul>`;
                            $('#quantityHistoryContent').html(content);
                            $('#quantityHistoryModal').modal('show');
                        } else {
                            alert(res.message || "Failed to load quantity history.");
                        }
                    },
                    error: function() {
                        alert("Error fetching quantity history.");
                    }
                });
            });

            // Initial fetch
            fetchProducts();

            // Category filter change event (Select2)
            $('#filterCategory').on('select2:select select2:clear', function() {
                fetchProducts();
            });

            // Sub-branch filter change event
            $('#filterSubBranch').on('keyup change', function() {
                fetchProducts();
            });

            // Product Code filter change event (Select2)
            if (isFirstBranch) {
                $('#filterCode').on('select2:select select2:clear', function() {
                    fetchProducts();
                });
            }

            // Export Excel button click handler
            $('#exportAllChallan').click(function() {
                let selectedCategory = $('#filterCategory').val() || '';
                let selectedCode = isFirstBranch ? ($('#filterCode').val() || '') : '';
                const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
                let authToken = localStorage.getItem("authToken");

                let url =
                    `/api/export-product?category_id=${selectedCategory}&product_code=${selectedCode}&selectedSubAdminId=${selectedSubAdminId}`;

                $.ajax({
                    url: url,
                    method: "GET",
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },

                    beforeSend: function() {
                        Swal.fire({
                            title: "Exporting Excel...",
                            text: "Please wait while we generate your file.",
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading()
                        });
                    },

                    success: function(response) {
                        Swal.close();

                        if (response.status && response.file_url) {
                            Swal.fire({
                                icon: "success",
                                title: "Excel Exported!",
                                text: "Click the button below to download your Excel file.",
                                showConfirmButton: true,
                                confirmButtonText: "Download File"
                            }).then(() => {
                                let link = document.createElement('a');
                                link.href = response.file_url;
                                link.download = response.file_name || "Products.xlsx";
                                document.body.appendChild(link);
                                link.click();
                                document.body.removeChild(link);
                            });
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Export Failed!",
                                text: "Unable to export Excel file. Please try again."
                            });
                        }
                    },

                    error: function(xhr, status, error) {
                        Swal.close();
                        console.error("Export failed:", error);

                        Swal.fire({
                            icon: "error",
                            title: "Error!",
                            text: "Export failed. Please try again."
                        });
                    }
                });
            });

            // Export PDF button click handler
            $('#exportPdf').click(function() {
                let selectedCategory = $('#filterCategory').val() || '';
                let selectedCode = isFirstBranch ? ($('#filterCode').val() || '') : '';
                const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
                let authToken = localStorage.getItem("authToken");

                let url =
                    `/api/export-product-pdf?category_id=${selectedCategory}&product_code=${selectedCode}&selectedSubAdminId=${selectedSubAdminId}`;

                $.ajax({
                    url: url,
                    method: "GET",
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },

                    beforeSend: function() {
                        Swal.fire({
                            title: "Generating PDF...",
                            text: "Please wait",
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading()
                        });
                    },

                    success: function(response) {
                        Swal.close();

                        if (response.status && response.file_url) {
                            Swal.fire({
                                icon: "success",
                                title: "PDF Generated Successfully!",
                                text: "Your product PDF is ready.",
                                showConfirmButton: true,
                                confirmButtonText: "Download PDF"
                            }).then(() => {
                                let link = document.createElement('a');
                                link.href = response.file_url;
                                link.download = response.file_name || "products.pdf";
                                document.body.appendChild(link);
                                link.click();
                                document.body.removeChild(link);
                            });
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Failed!",
                                text: "Could not generate the PDF. Please try again."
                            });
                        }
                    },

                    error: function(xhr, status, error) {
                        Swal.close();
                        console.error("Export PDF failed:", error);

                        Swal.fire({
                            icon: "error",
                            title: "Error!",
                            text: "Export PDF failed. Please try again."
                        });
                    }
                });
            });
        })


        $(document).on('click', '.delete-product', function() {
            var productId = $(this).data('id'); // Get product ID
            var authToken = localStorage.getItem("authToken");
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                confirmButtonColor: "#2f198a", // Confirm button color (orange)
                cancelButtonColor: "#6c757d", // Cancel button color (gray)
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/api/deleteProduct/${productId}`, // Adjust based on your route
                        type: 'POST',
                        headers: {
                            "Authorization": "Bearer " + authToken,
                        },
                        data: {
                            _token: $('meta[name="csrf-token"]').attr(
                                'content') // CSRF token for security
                        },
                        success: function(response) {
                            if (response.status) {
                                Swal.fire({
                                    title: "Deleted!",
                                    text: response.message,
                                    icon: "success",
                                    confirmButtonColor: "#2f198a",
                                    confirmButtonText: "OK"
                                });

                                $(`.delete-product[data-id="${productId}"]`).closest('tr')
                                    .remove();
                            } else {
                                // Use response.error here, fallback to response.message just in case
                                Swal.fire("Error!", response.error || response.message ||
                                    "Unknown error", "error");
                            }
                        },

                        error: function(xhr) {
                            // Parse the JSON error message sent by API in HTTP error response
                            let message = "Something went wrong!";
                            if (xhr.responseJSON && xhr.responseJSON.error) {
                                message = xhr.responseJSON.error;
                            }
                            // Swal.fire("Error!", message, "error");
                            Swal.fire({
                                title: "Error!",
                                text: message,
                                icon: "error",
                                confirmButtonColor: "#2f198a", // custom orange color
                                confirmButtonText: "OK"
                            });

                        }
                    });
                }
            });
        });


        $(document).on('click', '.toggle-details', function() {
            let icon = $(this).find('i');
            if (icon.hasClass('fa-plus-circle')) {
                icon.removeClass('fa-plus-circle')
                    .addClass('fa-minus-circle')
                    .css('color', 'red'); // or any color you want for minus icon
            } else {
                icon.removeClass('fa-minus-circle')
                    .addClass('fa-plus-circle')
                    .css('color', '#2f198a'); // your desired orange color
            }
        });
    </script>
@endpush
