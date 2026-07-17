<?php

$filePath = 'e:/xampp8.1/htdocs/smartwire-erp/resources/views/layout/sidebar.blade.php';
$content = file_get_contents($filePath);

$newCss = <<<CSS
<style>
    /* Reset and general spacing */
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
        color: #1b2850;
    }

    /* Active Dashboard style */
    .sidebar .sidebar-menu > ul > li.active > a {
        background-color: #007bff !important;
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
        color: #1b2850;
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
    }
    .sidebar .sidebar-menu > ul > li > ul > li > ul > li {
        margin-bottom: 2px !important;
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
    .sidebar .sidebar-menu > ul > li > ul > li > ul > li > a:hover {
        color: #1b2850;
        background-color: rgba(27, 40, 80, 0.03);
    }
    .sidebar .sidebar-menu > ul > li > ul > li > ul > li > a:hover::before {
        background-color: #1b2850;
        border-color: #1b2850;
    }
    .sidebar .sidebar-menu > ul > li > ul > li > ul > li > a.active {
        color: #1b2850;
        font-weight: 500;
    }
    .sidebar .sidebar-menu > ul > li > ul > li > ul > li > a.active::before {
        background-color: #1b2850;
        border-color: #1b2850;
    }
</style>
CSS;

$content = preg_replace('/<style>.*?<\/style>/s', $newCss, $content);

$replacements = [
    '<a href="javascript:void(0);"><span>Products</span>' => '<a href="javascript:void(0);"><i class="fas fa-box"></i><span>Products</span>',
    '<a href="javascript:void(0);"><span>Catalog Setup</span>' => '<a href="javascript:void(0);"><i class="fas fa-tags"></i><span>Catalog Setup</span>',
    '<a href="javascript:void(0);"><span>Sales and Orders</span>' => '<a href="javascript:void(0);"><i class="fas fa-file-invoice-dollar"></i><span>Sales and Orders</span>',
    '<a href="javascript:void(0);"><span>Purchases</span>' => '<a href="javascript:void(0);"><i class="fas fa-shopping-basket"></i><span>Purchases</span>',
    '<a href="javascript:void(0);"><span>Vendors</span>' => '<a href="javascript:void(0);"><i class="fas fa-handshake"></i><span>Vendors</span>',
    '<a href="{{ route(\'inventory.list\') }}"><span>Manage Inventory</span>' => '<a href="{{ route(\'inventory.list\') }}"><i class="fas fa-warehouse"></i><span>Manage Inventory</span>',
    '<a href="javascript:void(0);"><span>Returns</span>' => '<a href="javascript:void(0);"><i class="fas fa-undo"></i><span>Returns</span>',
    '<a href="javascript:void(0);"><span>Customers</span>' => '<a href="javascript:void(0);"><i class="fas fa-users"></i><span>Customers</span>',
    '<a href="javascript:void(0);"><span>Manage Accounting</span>' => '<a href="javascript:void(0);"><i class="fas fa-calculator"></i><span>Manage Accounting</span>',
    '<a href="javascript:void(0);"><span>Expenses</span>' => '<a href="javascript:void(0);"><i class="fas fa-money-bill-wave"></i><span>Expenses</span>',
    '<a href="javascript:void(0);"><span>Reports</span>' => '<a href="javascript:void(0);"><i class="fas fa-chart-pie"></i><span>Reports</span>',
    '<a href="javascript:void(0);"><span>Staff</span>' => '<a href="javascript:void(0);"><i class="fas fa-users-cog"></i><span>Staff</span>',
    '<a href="{{ route(\'attendance.list\') }}">'."\n                                    ".'<span>Attendance</span>' => '<a href="{{ route(\'attendance.list\') }}">'."\n                                    ".'<i class="fas fa-clock"></i><span>Attendance</span>',
    '<li><a href="{{ route(\'setting.generalsettings\') }}">Shop Settings</a></li>' => '<li><a href="{{ route(\'setting.generalsettings\') }}"><i class="fas fa-store"></i><span>Shop Settings</span></a></li>',
    '<li><a href="{{ route(\'auth.taxrates\') }}">Tax Rates</a></li>' => '<li><a href="{{ route(\'auth.taxrates\') }}"><i class="fas fa-percent"></i><span>Tax Rates</span></a></li>',
];

$content = str_replace(array_keys($replacements), array_values($replacements), $content);

file_put_contents($filePath, $content);

echo "Done\n";
