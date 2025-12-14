<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li>
                    <a href="{{route('auth.dashboard')}}"><img src="{{ url('admin/assets/img/icons/dashboard.svg') }}" alt="img"><span> Dashboard</span> </a>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{ url('admin/assets/img/icons/product.svg') }}" alt="img"><span> Products</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('product.list')}}">All Products</a></li>
                        <li><a href="{{route('product.add')}}">New Product</a></li>
                        <li><a href="{{route('category.list')}}">All Categories</a></li>
                        <li><a href="{{route('category.add')}}">New Category</a></li>
                        <li><a href="{{route('brand.list')}}">All Brands</a></li>
                        <li><a href="{{route('brand.add')}}">New Brand</a></li>
                        <li><a href="{{route('product.import')}}">Import Products</a></li>
                        <!-- <li><a href="{{route('auth.dashboard')}}">Print Barcode</a></li> -->
                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{ url('admin/assets/img/icons/sales1.svg') }}" alt="img"><span> Sales and Orders</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('sales.list')}}">All Sales and Orders</a></li>
                        <li><a href="{{route('sales.add')}}">New Sales</a></li>
                        <!-- <li><a href="{{route('salesreturn.lists')}}">Sales Return List</a></li>
                        <li><a href="{{route('salesreturn.adds')}}">New Sales Return</a></li> -->
                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{ url('admin/assets/img/icons/purchase1.svg') }}" alt="img"><span>Purchases</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('purchase.lists')}}">All Purchases</a></li>
                        <li><a href="{{route('purchase.add')}}">New Purchase</a></li>
                        <!-- <li><a href="{{route('purchase.import')}}">Import Purchase</a></li> -->
                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{ url('admin/assets/img/icons/purchase1.svg') }}" alt="img"><span>Invoices</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('custom_invoice.lists')}}">All Invoices</a></li>
                        <li><a href="{{route('custom_invoice.add')}}">New Invoice</a></li>
                        <!-- <li><a href="{{route('purchase.import')}}">Import Purchase</a></li> -->
                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{ url('admin/assets/img/icons/expense1.svg') }}" alt="img"><span> Expenses</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('expense.list')}}">All Expenses</a></li>
                        <li><a href="{{route('expense.add')}}">New Expense</a></li>
                        <li><a href="{{route('expensetype.list')}}">All Expense Type</a></li>
                        <!-- <li><a href="{{route('expense.category')}}">Expense Category</a></li> -->
                    </ul>
                </li>
                <!-- <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{ url('admin/assets/img/icons/quotation1.svg') }}" alt="img"><span> Quotation</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('quotation.list')}}">Quotation List</a></li>
                        <li><a href="{{route('quotation.add')}}">Add Quotation</a></li>
                    </ul>
                </li> -->

                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{ url('admin/assets/img/icons/return1.svg') }}" alt="img"><span> Returns</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <!-- <li><a href="{{route('salesreturn.list')}}">All Sales Return</a></li> -->
                        <li><a href="{{route('salesreturn.add')}}">Sales Return </a></li>
                        <!-- <li><a href="{{route('purchasereturn.list')}}">All Purchase Return</a></li> -->
                        <li><a href="{{route('purchasereturn.add')}}">Purchase Return </a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{ url('admin/assets/img/icons/users1.svg') }}" alt="img"><span> Customers</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('customer.list')}}">All Customers</a></li>
                        <li><a href="{{route('customer.add')}}">New Customer</a></li>
                        
                    </ul>
                </li>

                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{ url('admin/assets/img/icons/users1.svg') }}" alt="img"><span> Vendors</span> <span class="menu-arrow"></span></a>
                    <ul>
                        
                        <li><a href="{{route('vendor.list')}}">All Vendors</a></li>
                        <li><a href="{{route('vendor.add')}}">New Vendor </a></li>
                    </ul>
                </li>


                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{ url('admin/assets/img/icons/time.svg') }}" alt="img"><span> Reports</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('purchase.report')}}">Purchase Report</a></li>
                        <li><a href="{{route('sales.report')}}">Sales Report</a></li>
                        <li><a href="{{route('expense.report')}}">Expenses Report</a></li>
                        <!-- <li><a href="{{route('purchase.orderreport')}}">Purchase order report</a></li> -->
                        <!-- <li><a href="{{route('inventory.report')}}">Inventory Report</a></li> -->
                        <!-- <li><a href="{{route('invoice.report')}}">Invoice Report</a></li> -->
                        <!-- <li><a href="{{route('vendor.report')}}">Vendor Report</a></li> -->
                        <!-- <li><a href="{{route('customer.report')}}">Customer Report</a></li> -->
                    </ul>
                </li>

                <li class="submenu">
                    <a href="javascript:void(0);"><img src="{{ url('admin/assets/img/icons/settings.svg') }}" alt="img"><span> Settings</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{route('setting.generalsettings')}}">Shop Settings</a></li>
                        <li><a href="{{route('auth.taxrates')}}">Tax Rates</a></li>
                        <!-- <li><a href="{{route('auth.currency')}}">Add New Currency</a></li> -->
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>
