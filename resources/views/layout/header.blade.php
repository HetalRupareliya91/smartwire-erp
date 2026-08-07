@php
$settings = App\Models\Setting::first();
$admin = App\Models\User::where('role', 'admin')->first();
@endphp
<style>
    .select2-container--default .select2-selection--single .select2-selection__clear{
        display: none;
    }
    .web_button {
        width: 25px;
        height: 24px;
        cursor: pointer;
        display: flex;
        align-items: center;
    }

    .bar-icon span {
        display: block;
        height: 3px;
        width: 100%;
        background-color: #333;
        margin: 3px 0;
        transition: all 0.3s ease;
    }

    .search-view {
        width: 465px;
    }

    @media (max-width: 991px) {
        .web_button {
            display: none;
        }
    }

    @media (max-width: 983px) and (min-width: 575px) {
        .logo-view {
            float: left;
            margin-left: 3rem;
        }

        .search-view {
            width: 366px;
        }
    }

    div#subBranchContainer {
        width: 200px !important;
    }

    @media (max-width: 991px) {
        /* Hide the desktop branch container on mobile — it will appear in the mobile menu instead */
        #subBranchContainer {
            display: none !important;
        }
    }

    /* Mobile header branch select */
    @media (max-width: 991px) {
        #subBranchContainer {
            display: none !important;
        }

        #mobileBranchSelectWrapper {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1000;
        }

        @media (max-width: 767px) {
            #mobileBranchSelectWrapper {
                right: 45px; /* Leave room for the 3-dots menu on phones */
                width: 100px;
            }
        }

        @media (min-width: 768px) and (max-width: 991px) {
            #mobileBranchSelectWrapper {
                right: auto;
                left: 300px; /* targeted area for iPads */
                width: 150px;
            }
        }

        #mobileBranchSelectWrapper select {
            width: 100%;
            font-size: 11px;
            height: 28px;
            padding: 0 6px;
            border: 1px solid #d0d5e8;
            border-radius: 6px;
            background-color: #f4f5fb;
            color: #1b2850;
            font-weight: 500;
            outline: none;
            cursor: pointer;
            -webkit-appearance: auto;
            appearance: auto;
        }
        
        /* Force hide any select2 generated elements for the mobile select */
        #mobileBranchSelectWrapper .select2-container {
            display: none !important;
        }

        /* Move logo to the left side proper align */
        .header .header-left {
            position: absolute !important;
            left: 70px !important; /* Space for hamburger menu */
            top: 0;
            width: auto !important;
            display: flex !important;
            align-items: center !important;
            height: 100%;
            justify-content: flex-start;
            border: none !important; /* Remove the vertical center line */
        }

        .header .header-left .logo img {
            width: 110px !important;
            float: left !important;
            margin: 0 !important;
        }
    }

    @media (min-width: 992px) {
        #mobileBranchSelectWrapper {
            display: none !important;
        }
    }
</style>
@php
$user = auth()->user();
$userPlan = $user->plan_id ? \App\Models\Plan::find($user->plan_id) : null;
$planDaysRemaining = 0;
$planName = '';
$planExpireDate = '';

if ($userPlan && $userPlan->end_date) {
    $endDate = \Carbon\Carbon::parse($userPlan->end_date)->startOfDay();
    $now = \Carbon\Carbon::now()->startOfDay();
    $planDaysRemaining = $now->diffInDays($endDate, false); 
    
    $planName = $userPlan->name ?? 'Unknown';
    $planExpireDate = $endDate->format('d-m-Y');
}
@endphp

<div class="header">

    <div class="header-left active">
        <a href="{{ route('auth.dashboard') }}" class="logo">
            <img src="{{ !empty($settings) && !empty($settings->logo) ? env('ImagePath').'/storage/' . $settings->logo : 'https://fableadtechnolabs.com/static/media/250x150%20(1).b3f5a4db48c7770366ef.webp' }}"
                alt="" style="max-width: 80% !important;" class="logo-view">
        </a>
        <a href="{{ route('auth.dashboard') }}" class="logo-small">
            <img src="{{ !empty($settings) && !empty($settings->favicon) ? env('ImagePath').'/storage/' . $settings->favicon : 'https://fableadtechnolabs.com/favicon-192x192.webp' }}"
                alt="">
        </a>

        <!-- <a id="toggle_btn" href="javascript:void(0);">
        </a> -->
        <div id="toggle_btn1" class="web_button">
            <span class="bar-icon">
                <span></span>
                <span></span>
                <span></span>
            </span>
        </div>
    </div>

    <a id="mobile_btn" class="mobile_btn" href="#sidebar">
        <span class="bar-icon">
            <span></span>
            <span></span>
            <span></span>
        </span>
    </a>

    <ul class="nav user-menu">
        <div class="d-flex align-items-center">
            @if($userPlan)
            <div class="me-3 d-none d-lg-block">
                <a href="{{ route('plans.myplan') }}" class="text-decoration-none">
                    <div class="border rounded px-3 py-1 d-flex align-items-center bg-white shadow-sm" style=" height: 38px;">
                        <div class="me-2 d-flex align-items-center justify-content-center" style="color: #f39c12; font-size: 14px; width: 24px; height: 24px; background-color: #fdf5e0; border-radius: 50%;">
                            <i class="fas fa-crown"></i>
                        </div>
                        <div class="me-2 text-start">
                            <div style="font-weight: 700; color: #333; font-size: 12px; line-height: 1.2;">{{ $planName }}</div>
                            <div style="font-size: 10px; color: #777; line-height: 1.2;">Expires: {{ $planExpireDate }}</div>
                        </div>
                        @if($planDaysRemaining <= 30)
                        <span class="badge ms-1" style="background-color: #f39c12; color: #fff; font-size: 9px; padding: 4px 6px;">Expiring Soon</span>
                        @endif
                    </div>
                </a>
            </div>
            @endif
            @if(in_array($user->role, ['admin']))
            <div class="me-3" id="subBranchContainer" style="display: none;">
                <div class="d-flex align-items-center">
                    <select id="subBrandSelect" class="form-select form-select-sm" style="width: 300px;">

                    </select>
                    <div id="currentSelection" class="ms-2 text-muted d-none" style="font-size: 12px;"></div>
                </div>
            </div>
            @endif
            <!-- Search Field Container -->
            <div class="header-search d-flex align-items-center position-relative me-3 search-view">
                <!-- Search Icon -->
                <img src="{{ env('ImagePath').'/admin/assets/img/icons/search.svg' }}" alt="Search"
                    style="position: absolute; left: 12px; width: 18px; height: 18px; z-index: 10; opacity: 0.6;">

                <!-- Input Field -->
                <input type="text" id="customerSearch" class="form-control form-control-sm rounded px-3 ps-5"
                    placeholder="Search..." autocomplete="off" style="height: 38px; font-size: 14px;">

                <!-- Search Results -->
                <div id="searchResults" class="list-group bg-white position-absolute rounded shadow mt-1 w-100"
                    style="z-index: 1050; max-height: 300px; overflow-y: auto; display: none; top: 100%; left: 0;">
                </div>
            </div>

            <!-- New Order Button -->
            @if(in_array($user->role, ['sales-manager', 'inventory-manager', 'admin']))
            <div class="dropdown me-3">
                <a href="#" class="btn btn-sm d-flex align-items-center justify-content-center dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="height: 38px; background-color: #2f198a; color: white;">
                    + New Order
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow" style="border: none; border-radius: 8px; min-width: 200px; padding: 8px 0;">
                    <li>
                        <a class="dropdown-item d-flex align-items-center py-2" href="{{ route('sales.add', ['sale_type' => 'sales']) }}">
                            <i class="fas fa-shopping-cart me-3" style="color: #0090ff; font-size: 16px; width: 20px; text-align: center;"></i>
                            <span style="font-weight: 500; font-size: 14px; color: #333;">New Sales</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center py-2" href="{{ route('sales.add', ['sale_type' => 'quotation']) }}">
                            <i class="fas fa-file-alt me-3" style="color: #ff9f43; font-size: 16px; width: 20px; text-align: center;"></i>
                            <span style="font-weight: 500; font-size: 14px; color: #333;">New Quotation</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center py-2" href="{{ route('quotation.add', ['sale_type' => 'home_quotation']) }}">
                            <i class="fas fa-home me-3" style="color: #28a745; font-size: 16px; width: 20px; text-align: center;"></i>
                            <span style="font-weight: 500; font-size: 14px; color: #333;">Home Automation</span>
                        </a>
                    </li>
                </ul>
                 
            </div>
            @endif

            <!-- New Purchase Button -->
            @if (app('hasPermission')(3, 'add'))
            <div class="me-3">
                <a href="{{ route('purchase.add') }}" class="btn btn-sm d-flex align-items-center justify-content-center" style="height: 38px; background-color: #2f198a; color: white;">
                    + New Purchase
                </a>
            </div>
            @endif
        </div>



        <li class="nav-item dropdown has-arrow main-drop">
            <a href="javascript:void(0);" class="dropdown-toggle nav-link userset" data-bs-toggle="dropdown">
                <span class="user-img"><img
                        src="{{ !empty($admin) && !empty($admin->profile_image) ? env('ImagePath').'/storage/' . $admin->profile_image : env('ImagePath').'/admin/assets/img/customer/customer5.jpg' }}"
                        alt="">
                    <span class="status online"></span></span>
            </a>
            <div class="dropdown-menu menu-drop-user">
                <div class="profilename">
                    <div class="profileset">
                        <span class="user-img">
                            <img src="{{ !empty($user->profile_image) ? env('ImagePath').'/storage/' . $user->profile_image : env('ImagePath').'/admin/assets/img/customer/customer5.jpg' }}" alt="">
                        </span>
                        <span class="status online"></span>
                        <div class="profilesets">
                            <h6>{{ $user->name ?? 'User' }}</h6>
                            <h5>{{ ucfirst($user->role ?? 'user') }}</h5>
                        </div>
                    </div>
                    <hr class="m-0">
                    <a class="dropdown-item" href="{{ route('auth.profile') }}">
                        <i class="me-2" data-feather="user"></i> My Profile
                    </a>
                    @if($user->role === 'admin')
                    <a class="dropdown-item" href="{{ route('setting.generalsettings') }}">
                        <i class="me-2" data-feather="settings"></i> Settings
                    </a>
                    <a class="dropdown-item new_branch" href="{{route('subbranch.list')}}"><i class="me-2"
                            data-feather="settings"></i>My Branch</a>

                    @endif
                    <hr class="m-0">
                    <a class="dropdown-item logout pb-0" href="{{ route('logout') }}">
                        <img src="{{ env('ImagePath').'/admin/assets/img/icons/log-out.svg' }}" class="me-2" alt="img"> Logout
                    </a>
                </div>

            </div>
        </li>
    </ul>


    <!-- Mobile-only inline branch select (shown in header between logo and ⋮) -->
    @if(in_array($user->role, ['admin']))
    <div id="mobileBranchSelectWrapper">
        <select id="subBrandSelectMobileHeader" style="">
            <option value="">Main Branch</option>
        </select>
    </div>
    @endif

    <div class="dropdown mobile-user-menu">
        <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
            aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
        <div class="dropdown-menu dropdown-menu-right">
            @if(in_array($user->role, ['admin']))
            {{-- Branch select moved to inline mobile header --}}
            @endif
            <a class="dropdown-item" href="{{route('auth.profile')}}">My Profile</a>
            @if($user->role === 'admin')
            <a class="dropdown-item" href="{{route('setting.generalsettings')}}">Settings</a>
            <a class="dropdown-item new_branch" href="{{route('subbranch.list')}}">My Branch</a>
            @endif
            <a class="dropdown-item" href="{{ route('logout') }}">Logout</a>
        </div>
    </div>

</div>
@push('js')
<script>
    const currentUserRole = "{{ auth()->user()->role }}";
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('customerSearch');
        const resultBox = document.getElementById('searchResults');


        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('customerSearch');
            const resultBox = document.getElementById('searchResults');

            searchInput.addEventListener('input', function() {
                const query = this.value.trim();

                if (query.length < 1) {
                    resultBox.style.display = 'none';
                    return;
                }

                fetch(`/search-users?query=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        resultBox.innerHTML = '';
                        let hasResults = false;

                        // Users section
                        if (data.users?.length > 0) {
                            hasResults = true;
                            resultBox.innerHTML += `<div class="list-group-item fw-bold">Users</div>`;
                            data.users.forEach(user => {
                                const profileUrl = user.role === 'customer' ? `/customer-view/${user.id}` : `/vendor-view/${user.id}`;
                                resultBox.innerHTML += `
                                    <a href="${profileUrl}" class="list-group-item d-flex align-items-center">
                                        <img src="${user.profile_image}" alt="User Image" class="rounded-circle me-2" style="width:30px; height:30px;">
                                        <div>
                                            <strong>${user.name ?? 'N/A'}</strong><br>
                                            <small>${user.email ?? 'N/A'} (${user.role})</small>
                                        </div>
                                    </a>
                                `;
                            });
                        }

                        // Products section
                        if (data.products?.length > 0) {
                            hasResults = true;
                            resultBox.innerHTML += `<div class="list-group-item fw-bold mt-2">Products</div>`;
                            data.products.forEach(product => {
                                resultBox.innerHTML += `
                                    <a href="/product-view/${product.id}" class="list-group-item d-flex align-items-center">
                                        <img src="${product.image}" alt="Product Image" class="rounded me-2" style="width:30px; height:30px; object-fit: cover;">
                                        <div>
                                            <strong>${product.name ?? 'N/A'}</strong><br>
                                            <small>Price: ${product.price ?? 'N/A'}</small>
                                        </div>
                                    </a>
                                `;
                            });
                        }

                        // Orders section
                        if (data.orders?.length > 0) {
                            hasResults = true;
                            resultBox.innerHTML += `<div class="list-group-item fw-bold mt-2">Orders</div>`;
                            data.orders.forEach(order => {
                                resultBox.innerHTML += `
                                    <a href="/sales-details/${order.id}" class="list-group-item d-flex flex-column">
                                        <div class="d-flex align-items-center mb-1">
                                            <img src="{{ env('ImagePath') . '/admin/assets/img/icons/cart.svg'}}" width="20" height="20" class="me-2" alt="cart">
                                            <strong>Order #: ${order.order_number ?? 'N/A'}</strong>
                                        </div>
                                        <div>
                                            <small>Customer: ${order.user_name ?? 'N/A'}</small><br>
                                            <small>Total: ${order.total_amount ?? 'N/A'}</small> |
                                            <small>Status: ${order.payment_status ?? 'N/A'}</small>
                                        </div>
                                    </a>
                                `;
                            });
                        }

                        // Purchase Invoices section
                        if (data.purchase_invoices?.length > 0) {
                            hasResults = true;
                            resultBox.innerHTML += `<div class="list-group-item fw-bold mt-2">Purchase Invoices</div>`;
                            data.purchase_invoices.forEach(invoice => {
                                resultBox.innerHTML += `
                                    <a href="/purchase-view/${invoice.id}" class="list-group-item d-flex flex-column">
                                        <div class="d-flex align-items-center mb-1">
                                            <img src="{{ env('ImagePath') . '/admin/assets/img/icons/purchase.svg'}}" width="20" height="20" class="me-2" alt="purchase">
                                            <strong>Invoice #: ${invoice.invoice_number ?? 'N/A'}</strong>
                                        </div>
                                        <div>
                                            <small>Total: ${invoice.grand_total ?? 'N/A'}</small>
                                        </div>
                                    </a>
                                `;
                            });
                        }

                        if (!hasResults) {
                            resultBox.innerHTML = '<div class="list-group-item">No results found</div>';
                        }

                        resultBox.style.display = 'block';
                    })
                    .catch(error => {
                        console.error('Search error:', error);
                        resultBox.innerHTML = '<div class="list-group-item">Error loading search results</div>';
                        resultBox.style.display = 'block';
                    });
            });

        });

        searchInput.addEventListener('input', function() {
            const query = this.value.trim();

            if (query.length < 1) {
                resultBox.style.display = 'none';
                return;
            }

            fetch(`/search-users?query=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    resultBox.innerHTML = '';
                    let hasResults = false;

                    // ✅ Customers section
                    if (['admin', 'sales-manager', 'inventory-manager'].includes(currentUserRole) && data.users?.length > 0) {
                        hasResults = true;
                        resultBox.innerHTML += `<div class="list-group-item fw-bold">Customers</div>`;
                        data.users.forEach(user => {
                            const profileUrl = `/customer-view/${user.id}`;
                            resultBox.innerHTML += `
                    <a href="${profileUrl}" class="list-group-item d-flex align-items-center">
                        <img src="${user.profile_image}" alt="User Image" class="rounded-circle me-2" style="width:30px; height:30px;">
                        <div>
                            <strong>${user.name ?? 'N/A'}</strong><br>
                            <small>${user.email ?? 'N/A'}</small>
                        </div>
                    </a>
                `;
                        });
                    }

                    // ✅ Vendors section
                    if (['admin', 'purchase-manager', 'inventory-manager'].includes(currentUserRole) && data.vendors?.length > 0) {
                        hasResults = true;
                        resultBox.innerHTML += `<div class="list-group-item fw-bold mt-2">Vendors</div>`;
                        data.vendors.forEach(vendor => {
                            const vendorUrl = `/vendor-view/${vendor.id}`;
                            resultBox.innerHTML += `
                    <a href="${vendorUrl}" class="list-group-item d-flex align-items-center">
                        <img src="${vendor.profile_image}" alt="Vendor Image" class="rounded-circle me-2" style="width:30px; height:30px;">
                        <div>
                            <strong>${vendor.name ?? 'N/A'}</strong><br>
                            <small>${vendor.email ?? 'N/A'}</small>
                        </div>
                    </a>
                `;
                        });
                    }

                    // ✅ Products section
                    if (['admin', 'purchase-manager', 'inventory-manager'].includes(currentUserRole) && data.products?.length > 0) {
                        hasResults = true;
                        resultBox.innerHTML += `<div class="list-group-item fw-bold mt-2">Products</div>`;
                        data.products.forEach(product => {
                            resultBox.innerHTML += `
                    <a href="/product-view/${product.id}" class="list-group-item d-flex align-items-center">
                        <img src="${product.image}" alt="Product Image" class="rounded me-2" style="width:30px; height:30px; object-fit: cover;">
                        <div>
                            <strong>${product.name ?? 'N/A'}</strong><br>
                            <small>Price: ${product.price ?? 'N/A'}</small>
                        </div>
                    </a>
                `;
                        });
                    }

                    // ✅ Orders section
                    if (['admin', 'sales-manager', 'inventory-manager'].includes(currentUserRole) && data.orders?.length > 0) {
                        hasResults = true;
                        resultBox.innerHTML += `<div class="list-group-item fw-bold mt-2">Orders</div>`;
                        data.orders.forEach(order => {
                            resultBox.innerHTML += `
                    <a href="/sales-details/${order.id}" class="list-group-item d-flex flex-column">
                        <div class="d-flex align-items-center mb-1">
                            <img src="{{ env('ImagePath') . '/admin/assets/img/icons/cart.svg'}}" width="20" height="20" class="me-2" alt="cart">
                            <strong>Order #: ${order.order_number ?? 'N/A'}</strong>
                        </div>
                        <div>
                            <small>Customer Name: ${order.user_name ?? 'N/A'}</small><br>
                            <small>Total Amount: ${order.total_amount ?? 'N/A'}</small> |
                            <small>Status: ${order.payment_status ?? 'N/A'}</small>
                        </div>
                    </a>
                `;
                        });
                    }

                    if (!hasResults) {
                        resultBox.innerHTML = '<div class="list-group-item">No results found</div>';
                    }

                    resultBox.style.display = 'block';
                });


        });

        // Optional: Hide dropdown on outside click
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !resultBox.contains(e.target)) {
                resultBox.style.display = 'none';
            }
        });


    });

    $(document).on('mouseover', function(e) {
        e.stopPropagation();

        // Check if mini-sidebar mode is active and toggle button is visible
        if ($('body').hasClass('mini-sidebar') && $('#toggle_btn1').is(':visible')) {
            const isInsideSidebar = $(e.target).closest('.sidebar, .header-left').length;

            if (isInsideSidebar) {
                $('body').addClass('expand-menu');
                $('.subdrop + ul').slideDown();
            } else {
                $('body').removeClass('expand-menu');
                $('.subdrop + ul').slideUp();
            }

            return false;
        }
    });

    $(document).on('click', '#toggle_btn1', function() {
        const body = $('body');

        if (body.hasClass('mini-sidebar')) {
            body.removeClass('mini-sidebar');
            $(this).addClass('active');
            $('.subdrop + ul').slideDown();
            localStorage.setItem('screenModeNightTokenState', 'night');

            setTimeout(function() {
                body.removeClass('mini-sidebar');
                $('.header-left').addClass('active');
            }, 100);
        } else {
            body.addClass('mini-sidebar');
            $(this).removeClass('active');
            $('.subdrop + ul').slideUp();
            localStorage.removeItem('screenModeNightTokenState');

            setTimeout(function() {
                body.addClass('mini-sidebar');
                $('.header-left').removeClass('active');
            }, 100);
        }

        return false;
    });

    // Ensure dropdown is visible and has Main Branch before fetching
    (function initializeBranchDropdown() {
        const isMobile = window.innerWidth <= 991;
        const container = document.getElementById('subBranchContainer');
        const select = document.getElementById('subBrandSelect');
        // Only show desktop container on non-mobile
        if (container && !isMobile) {
            container.style.display = 'block';
        }
        if (select) {
            // Reset and add Main Branch immediately
            select.innerHTML = "";
            const mainOption = document.createElement('option');
            mainOption.value = "";
            mainOption.textContent = 'Main Branch';
            select.appendChild(mainOption);
            // Init Select2 early (idempotent)
            if (!isMobile && window.$ && $.fn && $.fn.select2) {
                $('#subBrandSelect').select2({ placeholder: 'Select a branch', allowClear: true });
            }
        }
    })();

    // Wait for DOM and jQuery to be ready before loading sub-admin list
    (function() {
        function loadSubAdminList() {
            const isMobile = window.innerWidth <= 991;
            const select = document.getElementById("subBrandSelect");
            const mobileSelect = document.getElementById("subBrandSelectMobileHeader");
            const container = document.getElementById('subBranchContainer');

            // Check if elements exist
            if (!select || !container) {
                console.warn('Sub-admin select elements not found');
                return;
            }

            fetch('/api/get_subadmin', {
                    headers: {
                        "Authorization": "Bearer " + localStorage.getItem("authToken")
                    }
                })
                .then(res => {
                    if (!res.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return res.json();
                })
                .then(response => {
                    if (!response) {
                        console.warn('No response from /api/get_subadmin');
                        return;
                    }
                    if (response.status === false) {
                        console.warn('API status false', response);
                        return;
                    }

                    // Build options list
                    const options = [{ value: '', text: 'Main Branch' }];
                    (response.data || []).forEach(function(item) {
                        options.push({ value: item.id, text: item.name });
                    });

                    // Populate desktop select (only show container on non-mobile)
                    select.innerHTML = "";
                    if (!isMobile) {
                        container.style.display = 'block';
                    }
                    options.forEach(function(opt) {
                        const o = document.createElement("option");
                        o.value = opt.value;
                        o.textContent = opt.text;
                        select.appendChild(o);
                    });

                    // Populate mobile select (inside mobile-user-menu dropdown)
                    if (mobileSelect) {
                        mobileSelect.innerHTML = "";
                        options.forEach(function(opt) {
                            const o = document.createElement("option");
                            o.value = opt.value;
                            o.textContent = opt.text;
                            mobileSelect.appendChild(o);
                        });
                        
                        // Destroy select2 if some global script applied it
                        setTimeout(function() {
                            if (typeof $ !== 'undefined' && $(mobileSelect).hasClass('select2-hidden-accessible')) {
                                $(mobileSelect).select2('destroy');
                                $(mobileSelect).show();
                            }
                        }, 500);
                    }

                    // Initialize Select2 for desktop only
                    if (typeof $ !== 'undefined' && $.fn && $.fn.select2) {
                        $('#subBrandSelect').select2({
                            placeholder: 'Select a branch',
                            allowClear: true
                        });

                        // Restore saved selection
                        const savedId = localStorage.getItem('selectedSubAdminId');
                        if (savedId) {
                            const exists = (response.data || []).some(function(item) {
                                return String(item.id) === String(savedId);
                            });
                            if (exists) {
                                $('#subBrandSelect').val(savedId).trigger('change.select2');
                                if (mobileSelect) mobileSelect.value = savedId;
                                setTimeout(function() {
                                    if (typeof loadFilteredDashboardData === 'function') {
                                        loadFilteredDashboardData(savedId);
                                    }
                                }, 300);
                            } else {
                                if (typeof $ !== 'undefined' && $.post) {
                                    $.post('/clear-subadmin-session', {
                                        _token: $('meta[name="csrf-token"]').attr('content')
                                    }, function() {
                                        console.log('Session cleared');
                                        localStorage.removeItem('selectedSubAdminId');
                                    });
                                }
                            }
                        } else {
                            $('#subBrandSelect').val("").trigger('change.select2');
                        }
                    } else {
                        setTimeout(loadSubAdminList, 100);
                    }
                })
                .catch(function(error) {
                    console.error('Failed to load sub-admin list:', error);
                });
        }

        // Try to load immediately if DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', loadSubAdminList);
        } else {
            setTimeout(loadSubAdminList, 100);
        }
    })();


    $('#subBrandSelect').on('change', function() {
        const selectedId = $(this).val();
        const selectedText = $(this).find('option:selected').text() || '';
        $('#currentSelection').text(selectedId ? ('Selected: ' + selectedText) : '');
        if (selectedId) {
            localStorage.setItem('selectedSubAdminId', selectedId);
            $.post('/set-subadmin-session', {
                _token: $('meta[name="csrf-token"]').attr('content'),
                subAdminId: selectedId
            }, function() {
                window.location.href = "{{ route('auth.dashboard') }}";
            });
        } else if (selectedText === "Main Branch") {
            $.post('/clear-subadmin-session', {
                _token: $('meta[name="csrf-token"]').attr('content')
            }, function() {
                localStorage.removeItem('selectedSubAdminId');
                window.location.href = '/dashboard';
            });
        }
    });

    // Mobile inline header branch select handler
    document.addEventListener('DOMContentLoaded', function() {
        const mobileSelect = document.getElementById('subBrandSelectMobileHeader');
        if (mobileSelect) {
            mobileSelect.addEventListener('change', function() {
                const selectedId = this.value;
                const selectedText = this.options[this.selectedIndex].text || '';
                if (selectedId) {
                    localStorage.setItem('selectedSubAdminId', selectedId);
                    fetch('/set-subadmin-session', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: '_token=' + encodeURIComponent(document.querySelector('meta[name="csrf-token"]').getAttribute('content')) + '&subAdminId=' + encodeURIComponent(selectedId)
                    }).then(function() {
                        window.location.href = "{{ route('auth.dashboard') }}";
                    });
                } else if (selectedText === 'Main Branch') {
                    fetch('/clear-subadmin-session', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: '_token=' + encodeURIComponent(document.querySelector('meta[name="csrf-token"]').getAttribute('content'))
                    }).then(function() {
                        localStorage.removeItem('selectedSubAdminId');
                        window.location.href = '/dashboard';
                    });
                }
            });
        }
    });
</script>
<style>
        @media only screen and (max-width: 767px) {
            .select2-container {
                min-width: unset !important;
            }
        }

        /* iPhone SE */
        @media screen and (max-width: 340px) {
            .select2-container {
                width: 123px !important;
            }
        }

        @media screen and (min-width: 341px) and (max-width: 374px) {
            .select2-container {
                width: 140px !important;
            }
        }

        /* iPhone XR / iPhone 11 */
        @media screen and (min-width: 375px) and (max-width: 390px) {
            .select2-container {
                width: 145px !important;
            }
        }

        /* iPhone XR / iPhone 11 */
        @media screen and (min-width: 391px) and (max-width: 420px) {
            .select2-container {
                width: 165px !important;
            }
        }

        /* iPhone XR / iPhone 11 */
        @media screen and (min-width: 430px) and (max-width: 480px) {
            .select2-container {
                width: 175px !important;
            }
        }

        @media screen and (min-width: 768px) and (max-width: 819px) {
            .select2-container {
                min-width: auto !important;
            }

            .select2-container {
                width: 340px !important;
            }
        }

        @media screen and (min-width: 820px) and (max-width: 1023px) {
            .select2-container {
                min-width: auto !important;
            }

            .select2-container {
                width: 368px !important;
            }

            .header-new-order-button {
                display: none !important;
            }

            #toggle_btn1 {
                display: none !important;
            }


            .header-search {
                display: none !important;
            }

            .header-search-container {
                display: none !important;
            }

            .logo-view {
                float: none;
            }
        }

        @media screen and (width: 768px) and (height: 1024px) {
            .header-new-order-button {
                display: none !important;
            }

            .header-search {
                display: none !important;
            }

            .header-search-container {
                display: none !important;
            }

            .logo-view {
                float: none;
            }

            #toggle_btn1 {
                display: none !important;
            }
        }


        @media screen and (width: 1024px) and (height: 1366px) {
            .select2-container {
                min-width: auto !important;
            }

            .select2-container {
                width: 151px !important;
            }

            /* .header .header-left {
            width: 78px !important;
           } */
            /* .web_button{
            position: absolute;
            z-index: 9999;
           }


           #toggle_btn1  {
            display: none !important;
           }
           .header .mobile_btn {
            display: block !important;
           }
    */
            /* .header-search{
            display: none !important;
           }
           .header-search-container{
            display: none !important;
           } */
            .search-view {
                width: 250px !important;
            }

            .logo-view {
                float: none;
                /* display: none !important; */
            }

            /* .header-new-order-button{
            display: none !important;
           } */
            .mini-sidebar .header-left .logo-small {
                display: none !important;
            }
        }

        @media screen and (width: 540px) and (height: 720px) {
            .select2-container {
                min-width: auto !important;
            }

            .select2-container {
                width: 225px !important;
            }
        }

        @media screen and (width: 1024px) and (height: 600px) {
            .select2-container {
                min-width: auto !important;
            }

            .select2-container {
                width: 155px !important;
            }

            /* .header .header-left {
            width: 78px !important;
           } */
            .web_button {
                position: absolute;
                z-index: 9999;
            }

            .search-view {
                width: 285px !important;
            }

            .logo-view {
                float: none;
                /* display: none !important; */
            }

            .mini-sidebar .header-left .logo-small {
                display: none !important;
            }

            div#toggle_btn1 {
                position: relative !important;
            }
        }

        @media screen and (width: 1280px) and (height: 800px) {
            .select2-container {
                min-width: auto !important;
            }

            .select2-container {
                width: 215px !important;
            }

            /* .header .header-left {
            width: 78px !important;
           } */

            .web_button {
                position: absolute;
                z-index: 9999;
            }
        }

        .search-view {
            width: 250px !important;
        }

        .logo-view {
            float: none;
            /* display: none !important; */
        }

        .mini-sidebar .header-left .logo-small {
            display: none !important;
        }

        div#toggle_btn1 {
            position: relative !important;
        }
    </style>
@endpush
