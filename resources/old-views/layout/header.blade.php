@php
$settings = App\Models\Setting::first();
$admin = App\Models\User::where('role', 'admin')->first();
@endphp
<style>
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
</style>
<div class="header">

    <div class="header-left active">
        <a href="{{ route('auth.dashboard') }}" class="logo">
            <img src="{{ !empty($settings) && !empty($settings->logo) ? asset('storage/' . $settings->logo) : 'https://fableadtechnolabs.com/static/media/250x150%20(1).b3f5a4db48c7770366ef.webp' }}"
                alt="" style="max-width: 80% !important;" class="logo-view">
        </a>
        <a href="{{ route('auth.dashboard') }}" class="logo-small">
            <img src="{{ !empty($settings) && !empty($settings->favicon) ? asset('storage/' . $settings->favicon) : 'https://fableadtechnolabs.com/favicon-192x192.webp' }}"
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

            <!-- Search Field Container -->
            <div class="header-search d-flex align-items-center position-relative me-3 search-view">
                <!-- Search Icon -->
                <img src="{{ url('admin/assets/img/icons/search.svg') }}" alt="Search"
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
            <a href="/add-sales" class="btn btn-sm d-flex align-items-center justify-content-center me-3"
                style="height: 38px; background-color: #ff9f43; color: white;">
                + New Order
            </a>
        </div>



        <li class="nav-item dropdown has-arrow main-drop">
            <a href="javascript:void(0);" class="dropdown-toggle nav-link userset" data-bs-toggle="dropdown">
                <span class="user-img"><img
                        src="{{ !empty($admin) && !empty($admin->profile_image) ? asset('storage/' . $admin->profile_image) : '/admin/assets/img/customer/customer5.jpg' }}"
                        alt="">
                    <span class="status online"></span></span>
            </a>
            <div class="dropdown-menu menu-drop-user">
                <div class="profilename">
                    <div class="profileset">
                        <span class="user-img">
                            <img src="{{ !empty($admin) && !empty($admin->profile_image) ? asset('storage/' . $admin->profile_image) : '/admin/assets/img/customer/customer5.jpg' }}"
                                alt="">
                        </span>
                        <span class="status online"></span></span>
                        <div class="profilesets">
                            <h6>Admin</h6>
                            <h5>Admin</h5>
                        </div>
                    </div>
                    <hr class="m-0">
                    <a class="dropdown-item" href="{{route('auth.profile')}}"> <i class="me-2" data-feather="user"></i>
                        My Profile</a>
                    <a class="dropdown-item" href="{{route('setting.generalsettings')}}"><i class="me-2"
                            data-feather="settings"></i>Settings</a>
                    <hr class="m-0">
                    <a class="dropdown-item logout pb-0" href="{{ route('logout') }}"><img
                            src="{{ url('admin/assets/img/icons/log-out.svg') }}" class="me-2" alt="img">Logout</a>
                </div>
            </div>
        </li>
    </ul>


    <div class="dropdown mobile-user-menu">
        <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
            aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
        <div class="dropdown-menu dropdown-menu-right">
            <a class="dropdown-item" href="{{route('auth.profile')}}">My Profile</a>
            <a class="dropdown-item" href="{{route('setting.generalsettings')}}">Settings</a>
            <a class="dropdown-item" href="{{ route('logout') }}">Logout</a>
        </div>
    </div>

</div>
@push('js')
<script>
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
                    if (data.users && data.users.length > 0) {
                        hasResults = true;
                        resultBox.innerHTML += `<div class="list-group-item fw-bold">Customers</div>`;
                        data.users.forEach(user => {
                            const profileUrl = `/${user.role === 'vendor' ? 'vendor-view' : 'customer-view'}/${user.id}`;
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


                    // Products section
                    if (data.products && data.products.length > 0) {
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
                    if (data.orders && data.orders.length > 0) {
                        hasResults = true;
                        resultBox.innerHTML += `<div class="list-group-item fw-bold mt-2">Orders</div>`;
                        data.orders.forEach(order => {
                            resultBox.innerHTML += `
                                                <a href="/sales-details/${order.id}" class="list-group-item d-flex flex-column">
                                                    <div class="d-flex align-items-center mb-1">
                                                        <img src="/admin/assets/img/icons/cart.svg" width="20" height="20" class="me-2" alt="cart">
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
                })
                .catch(error => {
                    console.error('Error fetching search results:', error);
                    resultBox.style.display = 'none';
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
</script>
@endpush