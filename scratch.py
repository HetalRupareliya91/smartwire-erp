import re

file_path = r'e:\xampp8.1\htdocs\smartwire-erp\resources\views\layout\sidebar.blade.php'

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

new_css = '''<style>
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
</style>'''

content = re.sub(r'<style>.*?</style>', new_css, content, flags=re.DOTALL)

replacements = {
    r'<a href="javascript:void\(0\);"><span>Products</span>': r'<a href="javascript:void(0);"><i class="fas fa-box"></i><span>Products</span>',
    r'<a href="javascript:void\(0\);"><span>Catalog Setup</span>': r'<a href="javascript:void(0);"><i class="fas fa-tags"></i><span>Catalog Setup</span>',
    r'<a href="javascript:void\(0\);"><span>Sales and Orders</span>': r'<a href="javascript:void(0);"><i class="fas fa-file-invoice-dollar"></i><span>Sales and Orders</span>',
    r'<a href="javascript:void\(0\);"><span>Purchases</span>': r'<a href="javascript:void(0);"><i class="fas fa-shopping-basket"></i><span>Purchases</span>',
    r'<a href="javascript:void\(0\);"><span>Vendors</span>': r'<a href="javascript:void(0);"><i class="fas fa-handshake"></i><span>Vendors</span>',
    r'<a href="{{ route\(\'inventory\.list\'\) }}"><span>Manage Inventory</span>': r'<a href="{{ route(\'inventory.list\') }}"><i class="fas fa-warehouse"></i><span>Manage Inventory</span>',
    r'<a href="javascript:void\(0\);"><span>Returns</span>': r'<a href="javascript:void(0);"><i class="fas fa-undo"></i><span>Returns</span>',
    r'<a href="javascript:void\(0\);"><span>Customers</span>': r'<a href="javascript:void(0);"><i class="fas fa-users"></i><span>Customers</span>',
    r'<a href="javascript:void\(0\);"><span>Manage Accounting</span>': r'<a href="javascript:void(0);"><i class="fas fa-calculator"></i><span>Manage Accounting</span>',
    r'<a href="javascript:void\(0\);"><span>Expenses</span>': r'<a href="javascript:void(0);"><i class="fas fa-money-bill-wave"></i><span>Expenses</span>',
    r'<a href="javascript:void\(0\);"><span>Reports</span>': r'<a href="javascript:void(0);"><i class="fas fa-chart-pie"></i><span>Reports</span>',
    r'<a href="javascript:void\(0\);"><span>Staff</span>': r'<a href="javascript:void(0);"><i class="fas fa-users-cog"></i><span>Staff</span>',
    r'<a href="{{ route\(\'attendance\.list\'\) }}">\s*<span>Attendance</span>': r'<a href="{{ route(\'attendance.list\') }}">\n                                    <i class="fas fa-clock"></i><span>Attendance</span>',
    r'<li><a href="{{ route\(\'setting\.generalsettings\'\) }}">Shop Settings</a></li>': r'<li><a href="{{ route(\'setting.generalsettings\') }}"><i class="fas fa-store"></i><span>Shop Settings</span></a></li>',
    r'<li><a href="{{ route\(\'auth\.taxrates\'\) }}">Tax Rates</a></li>': r'<li><a href="{{ route(\'auth.taxrates\') }}"><i class="fas fa-percent"></i><span>Tax Rates</span></a></li>',
}

for pattern, repl in replacements.items():
    content = re.sub(pattern, repl, content)

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)

print('Done')
