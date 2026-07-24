@php
    $user = auth()->user();
@endphp
@php
    $subAdminId = session('selectedSubAdminId');
    $role = Auth::user()->role;
    // dd($role);
@endphp

<style>
    /* Reset and general spacing */
    .sidebar .sidebar-menu ul {
        list-style: none !important;
    }
    .sidebar .sidebar-menu li {
        list-style-type: none !important;
    }
    .sidebar .sidebar-menu {
        padding: 15px !important;
    }
    .sidebar-search {
        margin-bottom: 15px;
    }
    #sidebar-module-search {
        border-radius: 6px;
        padding: 10px 14px;
        border: 1px solid #d1d5db;
        width: 100%;
        background-color: #fff;
        font-size: 14px;
    }
    #sidebar-module-search:focus {
        border-color: #9ca3af;
        outline: none;
    }

    /* Remove uneven gaps between groups */
    .sidebar .sidebar-menu > ul > li {
        margin-bottom: 5px !important; 
    }

    /* Level 1: Top Category (ERP, CRM, etc.) */
    .sidebar .sidebar-menu > ul > li > a {
        padding: 10px 15px !important;
        position: relative;
        color: #212b36;
        display: flex;
        align-items: center;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-weight: 600;
        background-color: transparent;
    }
    .sidebar .sidebar-menu > ul > li > a i {
        font-size: 18px;
        margin-right: 10px;
        width: 20px;
        text-align: center;
    }
    .sidebar .sidebar-menu > ul > li > a span:first-of-type {
        flex: 1;
    }
    .sidebar .sidebar-menu > ul > li > a .menu-arrow {
        position: relative !important;
        right: auto;
        top: auto;
    }
    .sidebar .sidebar-menu > ul > li > a:hover,
    .sidebar .sidebar-menu > ul > li.submenu.open > a {
        background-color: rgba(27, 40, 80, 0.05);
        color: #1b2850 !important;
    }
    .sidebar .sidebar-menu > ul > li > a:hover i,
    .sidebar .sidebar-menu > ul > li.submenu.open > a i,
    .sidebar .sidebar-menu > ul > li > a:hover span,
    .sidebar .sidebar-menu > ul > li.submenu.open > a span {
        color: #1b2850 !important;
    }

    /* Active Dashboard style */
    .sidebar .sidebar-menu > ul > li.active > a {
        background-color: #2F198A !important;
        color: #fff !important;
    }
    .sidebar .sidebar-menu > ul > li.active > a i, 
    .sidebar .sidebar-menu > ul > li.active > a span {
        color: #fff !important;
    }

    /* Level 2: Sub-modules (Products, Sales & Bills, etc.) */
    .sidebar-menu ul ul {
        padding-left: 0;
        margin-top: 5px;
        background-color: transparent !important;
    }
    .sidebar .sidebar-menu > ul > li > ul > li {
        margin-bottom: 2px !important;
    }
    .sidebar .sidebar-menu > ul > li > ul > li > a {
        padding: 8px 15px 8px 30px !important; 
        font-size: 14.5px;
        font-weight: 500;
        color: #495057;
        display: flex;
        align-items: center;
        border-radius: 6px;
        transition: all 0.3s ease;
    }
    .sidebar .sidebar-menu > ul > li > ul > li > a i {
        font-size: 15px;
        margin-right: 10px;
        width: 18px;
        text-align: center;
    }
    .sidebar .sidebar-menu > ul > li > ul > li > a span:first-of-type {
        flex: 1;
    }
    .sidebar .sidebar-menu > ul > li > ul > li > a:hover {
        background-color: rgba(27, 40, 80, 0.05);
        color: #1b2850 !important;
    }
    .sidebar .sidebar-menu > ul > li > ul > li > a:hover i,
    .sidebar .sidebar-menu > ul > li > ul > li > a:hover span {
        color: #1b2850 !important;
    }
    /* Active / Open state for Level 2 */
    .sidebar .sidebar-menu > ul > li > ul > li.submenu.open > a {
        background-color: #1b2850 !important;
        color: #fff !important;
    }
    .sidebar .sidebar-menu > ul > li > ul > li.submenu.open > a i,
    .sidebar .sidebar-menu > ul > li > ul > li.submenu.open > a span {
        color: #fff !important;
    }

    /* Level 3: Final Links (All Products, New Product, etc.) */
    .sidebar .sidebar-menu > ul > li > ul > li > ul {
        padding-left: 0;
        margin-top: 2px;
        list-style: none !important;
    }
    .sidebar .sidebar-menu > ul > li > ul > li > ul > li {
        margin-bottom: 2px !important;
        list-style-type: none !important;
    }
    .sidebar .sidebar-menu > ul > li > ul > li > ul > li > a {
        padding: 7px 15px 7px 55px !important;
        font-size: 13.5px;
        font-weight: 400;
        color: #6c757d;
        display: block;
        position: relative;
        border-radius: 6px;
        transition: all 0.3s ease;
    }
    /* Circle bullet for 3rd level */
    .sidebar .sidebar-menu > ul > li > ul > li > ul > li > a::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        border: 1px solid #adb5bd;
        background-color: transparent;
        position: absolute;
        left: 36px;
        top: 50%;
        transform: translateY(-50%);
        transition: all 0.3s ease;
    }
    
    /* Hide theme's default big dot bullet */
    .sidebar .sidebar-menu > ul > li.submenu ul li a::after {
        display: none !important;
        content: none !important;
    }

    .sidebar .sidebar-menu > ul > li > ul > li > ul > li > a:hover {
        color: #1b2850 !important;
        background-color: rgba(27, 40, 80, 0.03);
    }
    .sidebar .sidebar-menu > ul > li > ul > li > ul > li > a:hover::before {
        background-color: #1b2850 !important;
        border-color: #1b2850 !important;
    }
    .sidebar .sidebar-menu > ul > li > ul > li > ul > li > a.active {
        color: #1b2850;
        font-weight: 500;
    }
    .sidebar .sidebar-menu > ul > li > ul > li > ul > li > a.active::before {
        background-color: #1b2850 !important;
        border-color: #1b2850 !important;
    }
</style>

<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            
            <div class="sidebar-search">
                <input type="text" id="sidebar-module-search" class="form-control" placeholder="Search Menu...">
            </div>

            <ul>
                {{-- Dashboard --}}
                @if (app('hasPermission')(0, 'view'))
                    <li class="{{ request()->routeIs('auth.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('auth.dashboard') }}">
                            <i class="fas fa-th-large"></i>
                            <span>Dashboard</span> 
                        </a>
                    </li>
                @endif
                
                {{-- ERP --}}
                @if (
                    app('hasPermission')(1, 'view') || app('hasPermission')(1, 'add') || app('hasPermission')(8, 'view') ||
                    app('hasPermission')(2, 'view') || app('hasPermission')(2, 'add') ||
                    app('hasPermission')(3, 'view') || app('hasPermission')(3, 'add') ||
                    app('hasPermission')(10, 'view') || app('hasPermission')(10, 'add') ||
                    app('hasPermission')(17, 'view')
                )
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <i class="fas fa-industry"></i>
                        <span>ERP</span> 
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        {{-- Products --}}
                        @if (app('hasPermission')(1, 'view') || app('hasPermission')(1, 'add'))
                            <li class="submenu">
                                <a href="javascript:void(0);"><i class="fas fa-box"></i><span>Products</span> <span class="menu-arrow"></span></a>
                                <ul>
                                    @if (app('hasPermission')(1, 'view'))
                                        <li><a href="{{ route('product.list') }}">All Products</a></li>
                                    @endif
                                    @if (app('hasPermission')(1, 'add'))
                                        <li><a href="{{ route('product.add') }}">New Product</a></li>
                                    @endif
                                </ul>
                            </li>
                        @endif

                        {{-- Catalog Setup --}}
                        @if (app('hasPermission')(8, 'view'))
                            <li class="submenu">
                                <a href="javascript:void(0);"><i class="fas fa-tags"></i><span>Catalog Setup</span> <span class="menu-arrow"></span></a>
                                <ul>
                                    <li><a href="{{ route('category.list') }}">All Categories</a></li>
                                    <li><a href="{{ route('category.add') }}">New Category</a></li>
                                    <li><a href="{{ route('brand.list') }}">All Brands</a></li>
                                    <li><a href="{{ route('brand.add') }}">New Brand</a></li>
                                    
                                    @if ($subAdminId == 1 && $role == 'admin')
                                        <li><a href="{{route('quantity_type.quantity')}}">Quantity Type</a></li>
                                        <li><a href="{{ route('shape.all_shape') }}">All Shape</a></li>
                                        <li><a href="{{ route('watt.all_watt') }}">All Watt</a></li>
                                        <li><a href="{{ route('body_colour.all_body_colour') }}">All Body Color</a></li>
                                        <li><a href="{{ route('power_connector.all_power_connector') }}">All Power Connector</a></li>
                                        <li><a href="{{ route('surge.all_surge') }}">All Surge</a></li>
                                        <li><a href="{{ route('temperature.all_temperature') }}">All CCT</a></li>
                                        <li><a href="{{ route('reflector_color.all_reflector_color') }}">All Reflector Color</a></li>
                                        <li><a href="{{ route('load.all_load') }}">All Load</a></li>
                                        <li><a href="{{ route('size.all_size') }}">All Size</a></li>
                                        <li><a href="{{ route('voltage.all_voltage') }}">All Voltage</a></li>
                                        <li><a href="{{ route('lense.all_lense') }}">All Lense</a></li>
                                        <li><a href="{{ route('connectivity.all_connectivity') }}">All Connectivity</a></li>
                                        <li><a href="{{ route('amp.all_amp') }}">All AMP</a></li>
                                        <li><a href="{{ route('labour_item.all_labour_item') }}">All Labour Items</a></li>
                                        <li><a href="{{ route('product-material.index') }}">All Product Materials</a></li>
                                        <li><a href="{{ route('product-module.index') }}">All Product Modules</a></li>
                                        <li><a href="{{ route('product.import') }}">Import Products</a></li>
                                    @endif
                                    
                                    @if (($role == 'sub-admin') || ($role == 'admin' && $subAdminId && $subAdminId != 1))
                                        <li><a href="{{ route('size.all_size') }}">All Size</a></li>
                                        <li><a href="{{ route('color.all_color') }}">All Color</a></li>
                                        <li><a href="{{ route('material.all_material') }}">All Material</a></li>
                                        <li><a href="{{ route('product_type.all_product_type') }}">All Product Type</a></li>
                                    @endif
                                </ul>
                            </li>
                        @endif

                        {{-- Sales and Orders --}}
                        @if (app('hasPermission')(2, 'view') || app('hasPermission')(2, 'add'))
                            <li class="submenu">
                                <a href="javascript:void(0);"><i class="fas fa-file-invoice-dollar"></i><span>Sales and Orders</span> <span class="menu-arrow"></span></a>
                                <ul>
                                    @if (app('hasPermission')(2, 'view'))
                                        <li><a href="{{ route('sales.list') }}">All Sales and Orders</a></li>
                                    @endif
                                    @if (app('hasPermission')(2, 'add'))
                                        <li><a href="{{ route('sales.add', ['new_bill' => 1]) }}">New Sales</a></li>
                                    @endif
                                </ul>
                            </li>
                        @endif

                        {{-- Purchases --}}
                        @if (app('hasPermission')(3, 'view') || app('hasPermission')(3, 'add'))
                            <li class="submenu">
                                <a href="javascript:void(0);"><i class="fas fa-shopping-basket"></i><span>Purchases</span> <span class="menu-arrow"></span></a>
                                <ul>
                                    @if (app('hasPermission')(3, 'view'))
                                        <li><a href="{{ route('purchase.lists') }}">All Purchases</a></li>
                                    @endif
                                    @if (app('hasPermission')(3, 'add'))
                                        <li><a href="{{ route('purchase.add') }}">New Purchase</a></li>
                                    @endif
                                </ul>
                            </li>
                        @endif

                        {{-- Vendors --}}
                        @if (app('hasPermission')(10, 'view') || app('hasPermission')(10, 'add'))
                            <li class="submenu">
                                <a href="javascript:void(0);"><i class="fas fa-handshake"></i><span>Vendors</span> <span class="menu-arrow"></span></a>
                                <ul>
                                    @if (app('hasPermission')(10, 'view'))
                                        <li><a href="{{ route('vendor.list') }}">All Vendors</a></li>
                                    @endif
                                    @if (app('hasPermission')(10, 'add'))
                                        <li><a href="{{ route('vendor.add') }}">New Vendor</a></li>
                                    @endif
                                </ul>
                            </li>
                        @endif

                        {{-- Manage Inventory --}}
                        @if (app('hasPermission')(17, 'view'))
                            <li>
                                <a href="{{ route('inventory.list') }}"><i class="fas fa-warehouse"></i><span>Manage Inventory</span></a>
                            </li>
                        @endif

                        {{-- Returns --}}
                        @if (
                            (app('hasPermission')(2, 'add') && app('hasPermission')(2, 'edit')) ||
                            (app('hasPermission')(3, 'add') && app('hasPermission')(3, 'edit'))
                        )
                            <li class="submenu">
                                <a href="javascript:void(0);"><i class="fas fa-undo"></i><span>Returns</span> <span class="menu-arrow"></span></a>
                                <ul>
                                    @if (app('hasPermission')(2, 'add') && app('hasPermission')(2, 'edit'))
                                        <li><a href="{{ route('salesreturn.add') }}">Sales Return</a></li>
                                    @endif
                                    @if (app('hasPermission')(3, 'add') && app('hasPermission')(3, 'edit'))
                                        <li><a href="{{ route('purchasereturn.add') }}">Purchase Return</a></li>
                                    @endif
                                </ul>
                            </li>
                        @endif
                    </ul>
                </li>
                @endif
                
                {{-- CRM --}}
                @if (app('hasPermission')(9, 'view') || app('hasPermission')(9, 'add'))
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <i class="fas fa-users"></i>
                        <span>CRM</span> 
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        {{-- Customers --}}
                        @if (app('hasPermission')(9, 'view') || app('hasPermission')(9, 'add'))
                            <li class="submenu">
                                <a href="javascript:void(0);"><i class="fas fa-users"></i><span>Customers</span> <span class="menu-arrow"></span></a>
                                <ul>
                                    @if (app('hasPermission')(9, 'view'))
                                        <li><a href="{{ route('customer.list') }}">All Customers</a></li>
                                    @endif
                                    @if (app('hasPermission')(9, 'add'))
                                        <li><a href="{{ route('customer.add') }}">New Customer</a></li>
                                    @endif
                                </ul>
                            </li>
                        @endif
                    </ul>
                </li>
                @endif
                
                {{-- Accounting --}}
                @if (
                    app('hasPermission')(16, 'view') || 
                    app('hasPermission')(5, 'view') || app('hasPermission')(5, 'add') || 
                    app('hasPermission')(2, 'view') || app('hasPermission')(3, 'view')
                )
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <i class="fas fa-file-invoice-dollar"></i>
                        <span>Accounting</span> 
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        {{-- Manage Accounting --}}
                        @if (app('hasPermission')(16, 'view'))
                            <li class="submenu">
                                <a href="javascript:void(0);"><i class="fas fa-calculator"></i><span>Manage Accounting</span> <span class="menu-arrow"></span></a>
                                <ul>
                                    <li><a href="{{ route('account_ledger.add') }}">Account Ledger</a></li>
                                    <li><a href="{{ route('income-statement.index') }}">Income Statement</a></li>
                                    <li><a href="{{ route('accounting.balance-sheet') }}">Balance Sheet</a></li>
                                </ul>
                            </li>
                        @endif

                        {{-- Expenses --}}
                        @if (app('hasPermission')(5, 'view') || app('hasPermission')(5, 'add'))
                            <li class="submenu">
                                <a href="javascript:void(0);"><i class="fas fa-money-bill-wave"></i><span>Expenses</span> <span class="menu-arrow"></span></a>
                                <ul>
                                    @if (app('hasPermission')(5, 'view'))
                                        <li><a href="{{ route('expense.list') }}">All Expenses</a></li>
                                        <li><a href="{{ route('expensetype.list') }}">All Expense Type</a></li>
                                    @endif
                                    @if (app('hasPermission')(5, 'add'))
                                        <li><a href="{{ route('expense.add') }}">New Expense</a></li>
                                    @endif
                                </ul>
                            </li>
                        @endif

                        {{-- Reports --}}
                        @if (app('hasPermission')(2, 'view') || app('hasPermission')(3, 'view') || app('hasPermission')(5, 'view'))
                            <li class="submenu">
                                <a href="javascript:void(0);"><i class="fas fa-chart-pie"></i><span>Reports</span> <span class="menu-arrow"></span></a>
                                <ul>
                                    @if (app('hasPermission')(2, 'view'))
                                        <li><a href="{{ route('sales.report') }}">Sales Report</a></li>
                                    @endif
                                    @if (app('hasPermission')(3, 'view'))
                                        <li><a href="{{ route('purchase.report') }}">Purchase Report</a></li>
                                    @endif
                                    @if (app('hasPermission')(5, 'view'))
                                        <li><a href="{{ route('expense.report') }}">Expenses Report</a></li>
                                    @endif
                                </ul>
                            </li>
                        @endif
                    </ul>
                </li>
                @endif
                
                {{-- HR --}}
                @php
                    $canViewAttendance = app('hasPermission')(26, 'view');
                    $showHR = app('hasPermission')(8, 'view');
                @endphp
                @if ($showHR)
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <i class="fas fa-user-tie"></i>
                        <span>HR</span> 
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        @if (app('hasPermission')(8, 'view'))
                            <li class="submenu">
                                <a href="javascript:void(0);"><i class="fas fa-users-cog"></i><span>Staff</span> <span class="menu-arrow"></span></a>
                                <ul>
                                    <li><a href="{{ route('staff.list') }}">All Staff</a></li>
                                    <li><a href="{{ route('staff.add') }}">New Staff</a></li>
                                </ul>
                            </li>
                        @endif
                    </ul>
                </li>
                @endif

                {{-- My Workspace (Staff Role Specific) --}}
                @if (auth()->user()->role === 'staff')
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <i class="fas fa-briefcase"></i>
                        <span>My Workspace</span> 
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        @if ($canViewAttendance)
                            <li>
                                <a href="{{ route('attendance.list') }}">
                                    <i class="fas fa-clock"></i><span>Attendance</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
                @endif
                
                {{-- Settings --}}
                @if (app('hasPermission')(14, 'view') || app('hasPermission')(15, 'view'))
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span> 
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        @if (app('hasPermission')(14, 'view'))
                            <li><a href="{{ route('setting.generalsettings') }}"><i class="fas fa-store"></i><span>Shop Settings</span></a></li>
                        @endif
                          @if (in_array(auth()->user()->role, ['admin', 'sub-admin']))
                                <li><a href="{{ route('plans.myplan') }}"><i class="fas fa-clipboard-list"></i><span>My Plan Details</span></a></li>
                            @endif
                        @if (app('hasPermission')(15, 'view'))
                            <li><a href="{{ route('auth.taxrates') }}"><i class="fas fa-percent"></i><span>Tax Rates</span></a></li>
                        @endif
                    </ul>
                </li>
                @endif
            </ul>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById('sidebar-module-search');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const filter = this.value.toLowerCase();
                
                if(!filter) {
                    document.querySelectorAll('#sidebar-menu li').forEach(li => li.style.display = '');
                    return;
                }

                document.querySelectorAll('#sidebar-menu li').forEach(li => li.style.display = 'none');

                document.querySelectorAll('#sidebar-menu a').forEach(function(link) {
                    const text = link.textContent || link.innerText;
                    if (text.toLowerCase().indexOf(filter) > -1) {
                        // Show ancestors
                        let parent = link.parentElement;
                        while (parent && parent.id !== 'sidebar-menu') {
                            if (parent.tagName === 'LI') {
                                parent.style.display = '';
                            }
                            parent = parent.parentElement;
                        }
                        // Show descendants
                        link.parentElement.querySelectorAll('li').forEach(li => li.style.display = '');
                    }
                });
            });
        }
    });
</script>
