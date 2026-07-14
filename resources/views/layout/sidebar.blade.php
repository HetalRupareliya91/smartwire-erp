@php
    $user = auth()->user();
@endphp
@php
    $subAdminId = session('selectedSubAdminId');
    $role = Auth::user()->role;
    // dd($role);
@endphp

<style>
    .sidebar .sidebar-menu>ul>li>a {
        padding: 5px 15px !important;
        position: relative;
        color: #212b36;
        display: flex;
        align-items: center;
    }
    .sidebar .sidebar-menu>ul>li>a span:first-of-type {
        flex: 1;
    }
    
    .sidebar .sidebar-menu>ul>li>a .menu-arrow {
        position: relative !important;
        right: auto;
        top: auto;
    }
    
    .sidebar .sidebar-menu>ul>li {
        margin-bottom: 2px !important;
    }
    .sidebar .sidebar-menu {
    padding: 10px !important;
}
</style>

<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                {{-- Dashboard --}}
                @if (app('hasPermission')(0, 'view'))
                    <li>
                        <a href="{{ route('auth.dashboard') }}"><img
                                src="{{ env('ImagePath') . '/admin/assets/img/icons/dashboard.svg' }}"
                                alt="img"><span>
                                Dashboard</span> </a>
                    </li>
                @endif
                {{-- Products --}}
                @if (app('hasPermission')(1, 'view') || app('hasPermission')(1, 'add'))
                    <li class="submenu">
                        <a href="javascript:void(0);"><img
                                src="{{ env('ImagePath') . '/admin/assets/img/icons/product.svg' }}"
                                alt="img"><span>
                                Products</span> <span class="menu-arrow"></span></a>
                        <ul>
                            @if (app('hasPermission')(1, 'view'))
                                <li><a href="{{ route('product.list') }}">All Products</a></li>
                            @endif
                            @if (app('hasPermission')(1, 'add'))
                                <li><a href="{{ route('product.add') }}">New Product</a></li>
                            @endif
                            @if (app('hasPermission')(8, 'view'))
                                <li><a href="{{ route('category.list') }}">All Categories</a></li>
                                <li><a href="{{ route('category.add') }}">New Category</a></li>
                                <li><a href="{{ route('brand.list') }}">All Brands</a></li>
                                <li><a href="{{ route('brand.add') }}">New Brand</a></li>

                            @endif
                           @if ($subAdminId == 1  &&  $role == 'admin')
                            @if (app('hasPermission')(8, 'view'))
                                <li><a href="{{route('quantity_type.quantity')}}">Quantity Type</a></li>
                                <li><a href="{{ route('shape.all_shape') }}">All Shape</a></li>
                                <!-- <li><a href="{{ route('category.add') }}">New Shape</a></li> -->
                                <li><a href="{{ route('watt.all_watt') }}">All Watt</a></li>
                                <!-- <li><a href="{{ route('category.add') }}">New Watt</a></li> -->
                                <li><a href="{{ route('body_colour.all_body_colour') }}">All Body Color</a></li>
                                <!-- <li><a href="{{ route('category.add') }}">New Body Color</a></li> -->
                                <li><a href="{{ route('power_connector.all_power_connector') }}">All Power Connector</a></li>
                                <!-- <li><a href="{{ route('category.add') }}">New Power Connector</a></li> -->
                                <li><a href="{{ route('surge.all_surge') }}">All Surge</a></li>
                                <!-- <li><a href="{{ route('category.add') }}">New Surge</a></li> -->
                                <li><a href="{{ route('temperature.all_temperature') }}">All CCT    </a></li>
                                <!-- <li><a href="{{ route('category.add') }}">New Temparature</a></li> -->
                                <li><a href="{{ route('reflector_color.all_reflector_color') }}">All Reflector Color</a></li>
                                <!-- <li><a href="{{ route('category.add') }}">New Reflector Color</a></li> -->
                                <li><a href="{{ route('load.all_load') }}">All Load</a></li>
                                <li><a href="{{ route('size.all_size') }}">All Size</a></li>
                                <!-- <li><a href="{{ route('category.add') }}">New Load</a></li> -->
                                <li><a href="{{ route('voltage.all_voltage') }}">All Voltage</a></li>
                                <!-- <li><a href="{{ route('category.add') }}">New Voltage</a></li> -->
                                <li><a href="{{ route('lense.all_lense') }}">All Lense</a></li>
                                <!-- <li><a href="{{ route('category.add') }}">New Lense</a></li> -->
                                <li><a href="{{ route('connectivity.all_connectivity') }}">All Connectivity</a></li>
                                <!-- <li><a href="{{ route('category.add') }}">New Connectivity</a></li> -->
                                <li><a href="{{ route('amp.all_amp') }}">All AMP</a></li>
                                <!-- <li><a href="{{ route('category.add') }}">New AMP</a></li> -->
                                <li><a href="{{ route('labour_item.all_labour_item') }}">All Labour Items</a></li>
                                <li><a href="{{ route('product-material.index') }}">All Product Materials</a></li>
                                <li><a href="{{ route('product-module.index') }}">All Product Modules</a></li>
                                <!-- <li><a href="{{ route('category.add') }}">New Labour Items</a></li> -->
                                <li><a href="{{ route('product.import') }}">Import Products</a></li>
                            @endif
                            @endif
                            @if (($role == 'sub-admin') || ($role == 'admin' && $subAdminId && $subAdminId != 1))
                            @if (app('hasPermission')(8, 'view'))
                                <li><a href="{{ route('size.all_size') }}">All Size</a></li>
                                <!-- <li><a href="{{ route('category.add') }}">New Size</a></li> -->
                                <li><a href="{{ route('color.all_color') }}">All Color</a></li>
                                <!-- <li><a href="{{ route('category.add') }}">New Color</a></li> -->
                                <li><a href="{{ route('material.all_material') }}">All Material</a></li>
                                <!-- <li><a href="{{ route('category.add') }}">New Material</a></li> -->
                                <li><a href="{{ route('product_type.all_product_type') }}">All Product Type</a></li>
                                <!-- <li><a href="{{ route('category.add') }}">New Product Type</a></li> -->
                            @endif
                            @endif
                        </ul>
                    </li>
                @endif
                {{-- Sales and Orders --}}
                @if (app('hasPermission')(2, 'view') || app('hasPermission')(2, 'add'))
                    <li class="submenu">
                        <a href="javascript:void(0);"><img
                                src="{{ env('ImagePath') . '/admin/assets/img/icons/sales1.svg' }}"
                                alt="img"><span> Sales and Orders</span> <span class="menu-arrow"></span></a>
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
                {{-- Quotation --}}
                {{-- @if (app('hasPermission')(2, 'view') || app('hasPermission')(2, 'add'))
                    <li class="submenu">
                        <a href="javascript:void(0);"><img
                                src="{{ env('ImagePath') . '/admin/assets/img/icons/sales1.svg' }}"
                                alt="img"><span> Quotation</span> <span class="menu-arrow"></span></a>
                        <ul>
                            @if (app('hasPermission')(2, 'view'))
                                <li><a href="{{ route('quotation.list') }}">All Quotations</a></li>
                            @endif
                            @if (app('hasPermission')(2, 'add'))
                                <li><a href="{{ route('quotation.add') }}">New Quotation</a></li>
                            @endif
                        </ul>
                    </li>
                @endif --}}
                {{-- Purchases --}}
                @if (app('hasPermission')(3, 'view') || app('hasPermission')(3, 'add'))
                    <li class="submenu">
                        <a href="javascript:void(0);"><img
                                src="{{ env('ImagePath') . '/admin/assets/img/icons/purchase1.svg' }}"
                                alt="img"><span>Purchases</span> <span class="menu-arrow"></span></a>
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
                @if (app('hasPermission')(17, 'view'))
                    <li>
                        <a href="{{ route('inventory.list') }}">
                            <i class="fa fa-book"></i>
                            <span>Manage Inventory</span>
                        </a>
                    </li>
                @endif
                @if (app('hasPermission')(16, 'view'))
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <img src="{{ env('ImagePath') . '/admin/assets/img/icons/purchase1.svg' }}" alt="img">
                            <span>Manage Accounting</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            @if (app('hasPermission')(16, 'view'))
                                <li><a href="{{ route('account_ledger.add') }}">Account Ledger</a></li>
                            @endif

                            @if (app('hasPermission')(16, 'view'))
                                <li><a href="{{ route('income-statement.index') }}">Income Statement</a></li>
                            @endif
                            @if (app('hasPermission')(16, 'view'))
                                <li><a href="{{ route('accounting.balance-sheet') }}">Balance Sheet</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                {{-- Invoices --}}
                {{-- @if (app('hasPermission')(4, 'view') || app('hasPermission')(4, 'add'))
                    <li class="submenu">
                        <a href="javascript:void(0);"><img
                                src="{{ env('ImagePath') . '/admin/assets/img/icons/purchase1.svg' }}"
                                alt="img"><span>Invoices</span> <span class="menu-arrow"></span></a>
                        <ul>
                            @if (app('hasPermission')(4, 'view'))
                                <li><a href="{{ route('custom_invoice.lists') }}">All Invoices</a></li>
                            @endif
                            @if (app('hasPermission')(4, 'add'))
                                <li><a href="{{ route('custom_invoice.add') }}">New Invoice</a></li>
                            @endif
                        </ul>
                    </li>
                @endif --}}
                {{-- Expenses --}}
                @if (app('hasPermission')(5, 'view') || app('hasPermission')(5, 'add'))
                    <li class="submenu">
                        <a href="javascript:void(0);"><img
                                src="{{ env('ImagePath') . '/admin/assets/img/icons/expense1.svg' }}"
                                alt="img"><span>
                                Expenses</span> <span class="menu-arrow"></span></a>
                        <ul>
                            @if (app('hasPermission')(5, 'view'))
                                <li><a href="{{ route('expense.list') }}">All Expenses</a></li>
                            @endif
                            @if (app('hasPermission')(5, 'add'))
                                <li><a href="{{ route('expense.add') }}">New Expense</a></li>
                            @endif
                            @if (app('hasPermission')(5, 'view'))
                                <li><a href="{{ route('expensetype.list') }}">All Expense Type</a></li>
                            @endif
                        </ul>
                    </li>
                @endif
                {{-- Returns --}}
                @if (
                    (app('hasPermission')(2, 'add') && app('hasPermission')(2, 'edit')) ||
                        (app('hasPermission')(3, 'add') && app('hasPermission')(3, 'edit')))
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <img src="{{ env('ImagePath') . '/admin/assets/img/icons/return1.svg' }}" alt="img">
                            <span>Returns</span> <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            {{-- Sales Return: show only if user has add & edit permission on module 2 --}}
                            @if (app('hasPermission')(2, 'add') && app('hasPermission')(2, 'edit'))
                                <li><a href="{{ route('salesreturn.add') }}">Sales Return</a></li>
                            @endif

                            {{-- Purchase Return: show only if user has add & edit permission on module 3 --}}
                            @if (app('hasPermission')(3, 'add') && app('hasPermission')(3, 'edit'))
                                <li><a href="{{ route('purchasereturn.add') }}">Purchase Return</a></li>
                            @endif
                        </ul>
                    </li>
                @endif
                {{-- Quotes --}}

                @php

                    $canViewAttendance = app('hasPermission')(26, 'view');

                @endphp

                @if (auth()->user()->role === 'staff')

                    @if ($canViewAttendance)
                        @if ($canViewAttendance)
                            {{-- ✅ Only Attendance permission → show directly --}}
                            {{-- <li>
                                <a href="{{ route('attendance.list') }}">
                                    <i class="fa fa-clock"></i><span> Attendance</span>
                                </a>
                            </li> --}}
                        @endif
                    @endif
                @endif

                {{-- Staff --}}
                @if (app('hasPermission')(8, 'view'))
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <img src="{{ env('ImagePath') . '/admin/assets/img/icons/users1.svg' }}" alt="img">
                            <span> Staff</span> <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><a href="{{ route('staff.list') }}">All Staff</a></li>
                            <li><a href="{{ route('staff.add') }}">New Staff</a></li>
                            {{-- <li><a href="{{ route('attendance.list') }}">Attendance</a></li> --}}
                            {{-- <li><a href="{{ route('salary.list') }}">Salary</a></li> --}}
                        </ul>
                    </li>
                @endif
                <!-- <li class="submenu">
                        <a href="javascript:void(0);"><i class="fa fa-calendar-check"></i><span> Appointment</span>
                            <span class="menu-arrow"></span></a>
                        <ul>
                            @if (app('hasPermission')(17, 'view'))
<li><a href="{{ route('appointments.index') }}">All Appointment</a></li>
@endif
                            @if (app('hasPermission')(17, 'add'))
<li><a href="{{ route('appointments.create') }}">New Appointment</a></li>
@endif
                        </ul>
                    </li> -->

                {{-- @if (auth()->user()->role === 'admin')

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="fa fa-money-bill-wave"></i>
                            <span>Advance Pay</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            @if (app('hasPermission')(23, 'view'))
                                <li><a href="{{ route('advance_pay.index') }}">All Advance Pay</a></li>
                            @endif
                            @if (app('hasPermission')(23, 'add'))
                                <li><a href="{{ route('advance_pay.create') }}">New Advance Pay</a></li>
                            @endif
                        </ul>
                    </li>
                @endif --}}
                {{-- Customers --}}
                @if (app('hasPermission')(9, 'view') || app('hasPermission')(9, 'add'))
                    <li class="submenu">
                        <a href="javascript:void(0);"><img
                                src="{{ env('ImagePath') . '/admin/assets/img/icons/users1.svg' }}"
                                alt="img"><span> Customers</span> <span class="menu-arrow"></span></a>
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
                {{-- Vendors --}}
                @if (app('hasPermission')(10, 'view') || app('hasPermission')(10, 'add'))
                    <li class="submenu">
                        <a href="javascript:void(0);"><img
                                src="{{ env('ImagePath') . '/admin/assets/img/icons/users1.svg' }}"
                                alt="img"><span> Vendors</span> <span class="menu-arrow"></span></a>
                        <ul>
                            @if (app('hasPermission')(10, 'view'))
                                <li><a href="{{ route('vendor.list') }}">All Vendors</a></li>
                            @endif
                            @if (app('hasPermission')(10, 'add'))
                                <li><a href="{{ route('vendor.add') }}">New Vendor </a></li>
                            @endif
                        </ul>
                    </li>
                @endif
                {{-- GST Reports --}}
                {{-- @if (app('hasPermission')(20, 'view'))
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <img src="{{ env('ImagePath').'/admin/assets/img/icons/time.svg' }}" alt="img">
                        <span> GST Reports</span> <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        @if (app('hasPermission')(20, 'view'))
                        <li><a href="{{ route('gst.reports.purchase') }}">GST Purchase Report</a></li>
                        @endif
                        @if (app('hasPermission')(20, 'view'))
                        <li><a href="{{ route('gst.reports.sales') }}">GST Sales Report</a></li>
                        @endif
                    </ul>
                </li>
                @endif --}}
                {{-- Reports --}}
                @if (app('hasPermission')(2, 'view') || app('hasPermission')(3, 'view') || app('hasPermission')(5, 'view'))
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <img src="{{ env('ImagePath') . '/admin/assets/img/icons/time.svg' }}" alt="img">
                            <span> Reports</span> <span class="menu-arrow"></span>
                        </a>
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

                {{-- Settings --}}
                @if (app('hasPermission')(14, 'view') || app('hasPermission')(15, 'view'))
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <img src="{{ env('ImagePath') . '/admin/assets/img/icons/settings.svg' }}"
                                alt="img">
                            <span> Settings</span> <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            @if (app('hasPermission')(14, 'view'))
                                <li><a href="{{ route('setting.generalsettings') }}">Shop Settings</a></li>
                            @endif
                            @if (app('hasPermission')(15, 'view'))
                                <li><a href="{{ route('auth.taxrates') }}">Tax Rates</a></li>
                                <!-- <li><a href="{{ route('message_template.all_message_template') }}">All Message Template</a></li>                                    -->
                                <!-- <li><a href="{{ route('message_template.template') }}">Message Template</a></li> -->
                            @endif
                        </ul>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</div>
