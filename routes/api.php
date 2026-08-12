<?php

use App\Http\Controllers\api\AdvancePaymentController;
use App\Http\Controllers\api\AppointmentController;
use App\Http\Controllers\api\AttendanceController;
use App\Http\Controllers\api\SalaryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use Laravel\Passport\Http\Controllers\AccessTokenController;

use App\Http\Controllers\api\LoginController;
use App\Http\Controllers\api\ProductController;
use App\Http\Controllers\api\ProfileController;
use App\Http\Controllers\api\CustomerController;
use App\Http\Controllers\api\SupplierController;
use App\Http\Controllers\api\TaxRateController;
use App\Http\Controllers\api\CurrencyController;
use App\Http\Controllers\api\GeneralSettingController;
use App\Http\Controllers\api\PurchaseController;
use App\Http\Controllers\api\CategoryController;
use App\Http\Controllers\api\BrandController;
use App\Http\Controllers\api\SalesController;
use App\Http\Controllers\api\ExpenseController;
use App\Http\Controllers\api\ExpenseTypeController;
use App\Http\Controllers\api\SaleReturnController;
use App\Http\Controllers\api\CustomInvoiceController;
use App\Http\Controllers\api\StaffController;
use App\Http\Controllers\api\GstController;
use App\Http\Controllers\api\TdsController;
use App\Http\Controllers\api\SubBranchController;
use App\Http\Controllers\api\AccountLedgerController;
use App\Http\Controllers\api\InventoryController;
use App\Http\Controllers\api\PurchaseReturnController;
use App\Http\Controllers\api\IncomeSheetController;
use App\Http\Controllers\api\BalanceSheetController;
use App\Http\Controllers\api\QuantityTypeController;
use App\Http\Controllers\api\ShapeController;
use App\Http\Controllers\api\WattController;
use App\Http\Controllers\api\BodyColourController;
use App\Http\Controllers\api\ReflectorColorController;
use App\Http\Controllers\api\LoadController;
use App\Http\Controllers\api\VoltageController;
use App\Http\Controllers\api\LenseController;
use App\Http\Controllers\api\ConnectivityController;
use App\Http\Controllers\api\AmpController;
use App\Http\Controllers\api\ProductTypeController;
use App\Http\Controllers\api\ColorController;
use App\Http\Controllers\api\MaterialController;
use App\Http\Controllers\api\LabourItemController;
use App\Http\Controllers\api\MessageTemplateController;
use App\Http\Controllers\api\PowerConnectorController;
use App\Http\Controllers\api\SizeController;
use App\Http\Controllers\api\SurgeController;
use App\Http\Controllers\api\TemperatureController;
use App\Http\Controllers\api\ProductMaterialController;
use App\Http\Controllers\api\ProductModuleController;
use App\Http\Controllers\api\PlanController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/oauth/token', [AccessTokenController::class, 'issueToken'])
    ->middleware(['throttle', 'passport.client']);
Route::post('/sales/pdf-download', [SalesController::class, 'view_sales_report'])->name('sales.report.html');
// Route::get('sales/report/view-page', [SalesController::class, 'show_sales_report_page']);
Route::post('purchase/report/view', [PurchaseController::class, 'view_purchase_report']);
Route::post('/expense/report/view', [ExpenseController::class, 'view_expense_report']);

Route::post('login', [LoginController::class, 'login'])->name('login');
Route::middleware('auth:api')->get('/dashboard-api', [LoginController::class, 'dashboardApi']);

Route::middleware(['auth.api'])->group(function () {
    Route::get('/sales/invoice/pdf/download/{id}', [SalesController::class, 'salse_invoice_pdf_download'])->name('sales.invoice.pdf.download');
    Route::get('/purchase/invoice/pdf/download/{id}', [PurchaseController::class, 'purchase_invoice_pdf_download'])->name('purchase.invoice.pdf.download');
    Route::get('/custom-invoice/pdf/download/{id}', [CustomInvoiceController::class, 'custom_invoice_pdf_download'])->name('custom_invoice.pdf.download');
    Route::get('/sales/delivery/challan/pdf/download/{id}', [SalesController::class, 'delivery_challan_pdf_download'])->name('sales.delivery.challan.pdf.download');


    // Route::get('/dashboard-api', [LoginController::class, 'dashboardApi']);

    Route::get('logout', [LoginController::class, 'logoutapi'])->name('logout');
    Route::get('getAllProduct', [ProductController::class, 'getAllProduct'])->name('getAllProduct');
    Route::post('createProduct', [ProductController::class, 'createProduct'])->name('createProduct');
    Route::post('/products/create-configured', [ProductController::class, 'createConfiguredProduct'])->name('products.create-configured');
    Route::post('updateProduct', [ProductController::class, 'updateProduct'])->name('updateProduct');
    Route::post('deleteProduct/{id}', [ProductController::class, 'deleteProduct'])->name('deleteProduct');
    Route::post('importProducts', [ProductController::class, 'importProducts'])->name('importProducts');
    Route::post('remove-product-image', [ProductController::class, 'removeProductImage'])->name('removeProductImage');
    Route::get('/product-quantity-history/{productId}', [ProductController::class, 'getQuantityHistory']);
    Route::get('/export-product', [ProductController::class, 'export_product']);
    Route::get('/export-product-pdf', [ProductController::class, 'export_product_pdf']);

    Route::get('income-statement', [IncomeSheetController::class, 'GetAll']);
    Route::get('balance-sheet', [BalanceSheetController::class, 'getBalanceSheet']);

    Route::get('/get-category', [ProductController::class, 'getCategory']);
    Route::get('/get-brand', [ProductController::class, 'getBrand']);
    Route::get('/edit_product/{id}', [ProductController::class, 'edit_product']);

    Route::get('/order-report', [SalesController::class, 'orderReport']);

    //Purchase Return
    Route::get('get-vendor-name/{invoiceId}', [PurchaseReturnController::class, 'getVendorName']);
    Route::get('get-invoice-products/{invoiceId}', [PurchaseReturnController::class, 'getInvoiceProducts']);
    Route::post('update-quantity', [PurchaseReturnController::class, 'updateQuantity']);

    Route::get('getProfile', [ProfileController::class, 'getProfile'])->name('getProfile');
    Route::post('updateProfile', [ProfileController::class, 'updateProfile'])->name('updateProfile');
    Route::get('getProductById/{num:}', [ProductController::class, 'getProductById'])->name('getProductById');
    Route::get('get_subadmin', [ProfileController::class, 'get_subadmin'])->name('get_subadmin');

    Route::post('createCustomer', [CustomerController::class, 'createCustomer'])->name('createCustomer');
    Route::post('deleteCustomer/{num:}', [CustomerController::class, 'deleteCustomer'])->name('deleteCustomer');
    Route::get('/getCustomer/{id}', [CustomerController::class, 'getCustomer'])->name('getCustomer');
    Route::post('/updateCustomer/{id}', [CustomerController::class, 'updateCustomer'])->name('updateCustomer');
    Route::get('getAllCustomer', [CustomerController::class, 'getAllCustomer'])->name('getAllCustomer');
    // Route::get('/customer-view/{id}/data', [CustomerController::class, 'getCustomerData']);
    Route::get('customer/{id}', [CustomerController::class, 'getCustomerProfile']);


    Route::post('createSupplier', [SupplierController::class, 'createSupplier'])->name('createSupplier');
    Route::post('deleteSupplier/{num:}', [SupplierController::class, 'deleteSupplier'])->name('deleteSupplier');
    Route::get('/getSupplier/{id}', [SupplierController::class, 'getSupplier'])->name('getSupplier');
    Route::post('/updateSupplier/{id}', [SupplierController::class, 'updateSupplier'])->name('updateSupplier');
    Route::get('getAllSupplier', [SupplierController::class, 'getAllSupplier'])->name('getAllSupplier');
    Route::get('vendor/{id}', [SupplierController::class, 'getVendorProfile']);

    Route::get('getAllCategory', [CategoryController::class, 'getAllCategory'])->name('getAllCategory');
    Route::post('addcategory', [CategoryController::class, 'addcategory'])->name('addcategory');
    Route::post('deleteCategory/{id}', [CategoryController::class, 'deleteCategory'])->name('deleteCategory');
    Route::post('updatecategory', [CategoryController::class, 'updatecategory'])->name('updatecategory');

    Route::get('getAllBrand', [BrandController::class, 'getAllBrand'])->name('getAllBrand');
    Route::post('addBrand', [BrandController::class, 'addBrand'])->name('addBrand');

    Route::get('/tax-rates', [TaxRateController::class, 'index'])->name('tax-rates.index');
    Route::post('/tax-rates/store', [TaxRateController::class, 'store'])->name('tax-rates.store');
    Route::get('/tax-rates/{id}', [TaxRateController::class, 'edit'])->name('tax-rates.edit');
    Route::post('/tax-rates/update/{id}', [TaxRateController::class, 'update'])->name('tax-rates.update');
    Route::post('/tax-rates/delete/{id}', [TaxRateController::class, 'destroy'])->name('tax-rates.destroy');

    Route::get('/currency', [CurrencyController::class, 'index'])->name('currency.index');
    Route::post('/currency/store', [TaxRateController::class, 'store'])->name('currency.store');
    Route::get('/currency/{id}', [TaxRateController::class, 'edit'])->name('currency.edit');
    Route::post('/currency/update/{id}', [TaxRateController::class, 'update'])->name('currency.update');
    Route::post('/currency/delete/{id}', [TaxRateController::class, 'destroy'])->name('currency.destroy');

    Route::get('/general-settings', [GeneralSettingController::class, 'show'])->name('general-settings.show');
    Route::post('/general-settings/update', [GeneralSettingController::class, 'update'])->name('general-settings.update');
    Route::post('/company-rules/update', [GeneralSettingController::class, 'updateCompanyRules'])->name('general-company-settings.update');

    Route::post('/purchase_order', [PurchaseController::class, 'purchase_order'])->name('purchase_order');
    Route::get('/purchase_list', [PurchaseController::class, 'purchase_list'])->name('purchase_list');
    Route::post('/purchase_delete', [PurchaseController::class, 'purchase_delete'])->name('purchase_delete');
    Route::get('/purchase_get/{id}', [PurchaseController::class, 'showPurchase'])->name('purchase_get');
    Route::post('/purchase_update/{id}', [PurchaseController::class, 'purchase_update'])->name('purchase_update');
    Route::get('/purchase-report-data', [PurchaseController::class, 'fetch_purchase_report']);
    Route::post('/make-payment-purchase', [PurchaseController::class, 'make_payment'])->name('make-payment.purchase');
    Route::get('/purchase/payment-history/{id}', [PurchaseController::class, 'getHistory1'])->name('purchase.payment_history');
    Route::post('/purchase-export-excel', [PurchaseController::class, 'export_purchase_excel']);
    Route::get('/export-purchase', [PurchaseController::class, 'export_purchase']);
    Route::get('/export-purchase-pdf', [PurchaseController::class, 'export_purchase_pdf']);
    Route::post('/purchases/report/export-pdf-api', [PurchaseController::class, 'export_purchases_report_pdf_api'])->name('purchase.reportapi.exportPdf');
    Route::post('/sales/report/export-pdf-api', [SalesController::class, 'export_sales_report_pdf_api'])->name('sale.reportapi.exportPdf');
    Route::post('/expense/report/export-pdf-api', [ExpenseController::class, 'expense_report_pdf_api'])->name('expense.reportapi.exportPdf');
    Route::get('/export-invoice-pdf-api', [CustomInvoiceController::class, 'exportInvoicePDFAPI'])->name('custom_invoice.pdfapi.export');
    Route::get('/export-invoice-excel-api', [CustomInvoiceController::class, 'exportCustom_invoice_api'])->name('custom_invoice.export');

    Route::post('deleteBrand/{id}', [BrandController::class, 'deleteBrand'])->name('deleteBrand');
    Route::post('updateBrand', [BrandController::class, 'updateBrand'])->name('updateBrand');

    Route::get('getProductsByCategory/{id}', [SalesController::class, 'getProductsByCategory'])->name('getProductsByCategory');
    Route::get('searchProducts', [SalesController::class, 'searchProducts'])->name('searchProducts');

    Route::get('/product-view/{id}', [ProductController::class, 'getProductDetails']);
    // Route::get('/edit_product/{id}', [ProductController::class, 'getProductedit']);

    Route::post('order_sale', [SalesController::class, 'order_sale'])->name('order_sale');
    Route::get('get_orders', [SalesController::class, 'get_orders'])->name('get_orders');
    Route::get('getsalseById/{id}', [SalesController::class, 'getsalseById'])->name('getsalseById');
    Route::post('delete/{id}', [SalesController::class, 'delete'])->name('delete');
    Route::post('update_sale', [SalesController::class, 'update_sale'])->name('update_sale');
    Route::get('/orders/filter', [SalesController::class, 'getFilteredOrders']);
    Route::post('/orders/{id}/approve', [SalesController::class, 'updateApprovalStatus'])->name('orders.approve');
    Route::get('/order/payment-history/{id}', [SalesController::class, 'getHistory1'])->name('order.payment_history');
    Route::get('/pdf-orders', [SalesController::class, 'exportOrdersPDF'])->name('pdf.export');
    Route::get('/export-order', [SalesController::class, 'exportOrders']);

    Route::get('/purchase-product-chart', [PurchaseController::class, 'purchaseProductChart']);


    Route::post('/expenses/store', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::get('/expenses/list', [ExpenseController::class, 'getExpenses'])->name('expenses.list');
    Route::post('/expenses/{id}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
    Route::get('/expenses/{id}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
    Route::put('/expenses/{id}', [ExpenseController::class, 'update'])->name('expenses.update');
    Route::get('/expenses/report', [ExpenseController::class, 'getExpensesReport']);

    // Expense-Type
    Route::post('/expense-type/store', [ExpenseTypeController::class, 'store'])->name('expense-type.store');
    Route::get('/expense-types', [ExpenseTypeController::class, 'list']);
    Route::get('/expense-types/{id}', [ExpenseTypeController::class, 'show']);
    Route::put('/expense-types/{id}', [ExpenseTypeController::class, 'update']);
    Route::post('/expenses-type/{id}', [ExpenseTypeController::class, 'destroy'])->name('expenses-type.destroy');

    Route::get('/getSaleDetails/{id}', [SaleReturnController::class, 'getSaleDetails'])->name('getSaleDetails');
    Route::post('/return_sale', [SaleReturnController::class, 'return_sale'])->name('return_sale');

    // GST / GSTR-3B report endpoint
    Route::get('/gstr-3b', [GstController::class, 'gstr3b']);

    Route::post('/customer_invoice/store', [CustomInvoiceController::class, 'store'])->name('/customer_invoice/store');
    Route::get('/custom_invoice_list', [CustomInvoiceController::class, 'list'])->name('/customer_invoice/list');
    Route::post('/custom_invoice_delete', [CustomInvoiceController::class, 'delete'])->name('/customer_invoice/delete');
    Route::get('/edit-invoice/{id}', [CustomInvoiceController::class, 'getInvoiceData']);
    Route::post('/custom-invoice/make-payment', [CustomInvoiceController::class, 'makePaymentSubmit'])->name('custom_invoice.make_payment_submit');

    Route::get('/custom_invoice_get/{id}', [CustomInvoiceController::class, 'get'])->name('/customer_invoice/get');
    Route::post('/custom_invoice_update/{id}', [CustomInvoiceController::class, 'update'])->name('/customer_invoice/update');
    Route::get('/custom_invoice/payment-history/{id}', [CustomInvoiceController::class, 'getHistory1'])->name('custom_invoice.payment_history');

    Route::post('createStaff', [StaffController::class, 'createStaff'])->name('createCustomer');
    Route::post('deleteStaff/{num:}', [StaffController::class, 'deleteStaff'])->name('deleteCustomer');
    Route::get('/getStaff/{id}', [StaffController::class, 'getStaff'])->name('getCustomer');
    Route::post('/updateStaff/{id}', [StaffController::class, 'updateStaff'])->name('updateCustomer');
    Route::get('getAllStaff', [StaffController::class, 'getAllStaff'])->name('getAllCustomer');
    Route::get('getAllCustomers', [SalesController::class, 'getAllCustomers'])->name('sales.getAllCustomers');
    // Route::get('/customer-view/{id}/data', [CustomerController::class, 'getCustomerData']);
    Route::get('staff/{id}', [StaffController::class, 'getStaffProfile']);
    Route::get('modules', [StaffController::class, 'index']);

  // Plans CRUD
        Route::get('/getAllPlans',[PlanController::class, 'getAllPlans'])->name('plans.getAll');
        Route::get('/getPlanById/{id}',[PlanController::class, 'getPlanById'])->name('plans.getById');
        Route::post('/createPlan',[PlanController::class, 'createPlan'])->name('plans.create');
        Route::post('/updatePlan',[PlanController::class, 'updatePlan'])->name('plans.update');
        Route::post('/deletePlan/{id}',[PlanController::class, 'deletePlan'])->name('plans.delete');
        Route::post('/togglePlanStatus/{id}',[PlanController::class, 'togglePlanStatus'])->name('plans.toggleStatus');



    // TDS API (separate module)
    Route::post('/tds/store', [TdsController::class, 'store']);
    Route::get('/tds/list', [TdsController::class, 'list']);
    Route::get('/tds/export', [TdsController::class, 'export']);

    Route::post('createSubbranch', [SubBranchController::class, 'createSubbranch'])->name('createSubbranch');
    Route::post('deleteSubbranch/{num:}', [SubBranchController::class, 'deleteSubbranch'])->name('deleteSubbranch');
    Route::get('/getSubbranch/{id}', [SubBranchController::class, 'getSubbranch'])->name('getSubbranch');
    Route::post('/updateSubbranch', [SubBranchController::class, 'updateSubbranch'])->name('updateSubbranch');
    Route::get('getAllSubbranch', [SubBranchController::class, 'getAllSubbranch'])->name('getAllSubbranch');
    // Route::get('/customer-view/{id}/data', [CustomerController::class, 'getCustomerData']);
    Route::get('subbranch/{id}', [SubBranchController::class, 'getSubbranchProfile']);

    Route::get('/account-ledger', [AccountLedgerController::class, 'getAccountLedger'])->name('account_ledger.list');
    Route::get('/get-payment-details', [AccountLedgerController::class, 'getPaymentDetails'])->name('get.payment.details');
    Route::get('/export-account-ledger', [AccountLedgerController::class, 'exportAccountLedgerExcel']);
    Route::post('/account-ledger/download-pdf', [AccountLedgerController::class, 'downloadAccountLedgerPDF']);


    Route::get('/inventory-list', [InventoryController::class, 'index'])->name('inventory.list');
    Route::get('/products_edit_inventroy/{id}', [InventoryController::class, 'products_edit_inventroy'])->name('inventory.edit');
    Route::post('/inventory_update/{id}', [InventoryController::class, 'inventory_update'])->name('inventory.update');
    Route::get('/getQuantityHistory_inventory/{id}', [InventoryController::class, 'getQuantityHistory_inventory'])->name('inventory.getQuantityHistory_inventory');

    Route::get('/products/filter', [InventoryController::class, 'filter']);

    Route::get('/sales/payment-history/{id}', [SalesController::class, 'getHistory'])->name('sales.payment_history');
    Route::post('/sales/make-payment', [SalesController::class, 'makePaymentSubmit'])->name('sales.make_payment_submit');
    Route::post('/delivery', [SalesController::class, 'processDelivery'])->name('sales.process_delivery');
    Route::get('/deliveries/{orderId}', [SalesController::class, 'getDeliveries'])->name('sales.get_deliveries');


    // Salary
    Route::get('/salaries', [SalaryController::class, 'index']);
    Route::post('/salaries/pay', [SalaryController::class, 'store']);
    Route::put('/salaries/update/{id}', [SalaryController::class, 'update']);
    Route::get('/salaries/years', [SalaryController::class, 'getSalaryYears']);
    Route::get('/staff', [SalaryController::class, 'getActiveStaff']);
    Route::get('/salaries/export', [SalaryController::class, 'export']);
    Route::get('/salaries/pdf', [SalaryController::class, 'generatePDF']);
    // Route::get('/salaries/staff/pdf', [SalaryController::class, 'generateStaffPDF']);
    Route::get('/salaries/staff/pdf', [SalaryController::class, 'generateStaffPDF'])->name('salary.staff_pdf');

    Route::get('/api-attendance', [AttendanceController::class, 'index']);

    //advance pay
    Route::post('/advance-payments/{id}', [AdvancePaymentController::class, 'update']);

    Route::apiResource('advance-payments', AdvancePaymentController::class);
    // routes/api.php
    Route::get('/advance-payment-filters', [AdvancePaymentController::class, 'getFilters']);
    Route::get('/export-advance-payments', [AdvancePaymentController::class, 'exportAdvancePayments'])
        ->name('export.advance-payments');
    Route::get('/advance-history', [SalaryController::class, 'getAdvanceHistory']);



    Route::get('/appointments', [AppointmentController::class, 'getAllAppointments']);
    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::get('/appointments/{id}', [AppointmentController::class, 'show']);
    Route::post('/appointments/{id}', [AppointmentController::class, 'update']);
    Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy']);
    Route::get('/export-appointments', [AppointmentController::class, 'exportAppointments']);

    Route::post('/attendance/store', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('/attendance/filter', [AttendanceController::class, 'filter'])->name('attendance.filter');
    Route::get('/attendance/history', [AttendanceController::class, 'history'])->name('attendance.history');


    //Quantity Type
    Route::post('/add-quantity-type', [QuantityTypeController::class, 'addQuantityType']);
    Route::get('/get-all-quantity-types', [QuantityTypeController::class, 'getAllQuantityTypes']);
    Route::post('/update-quantity-type/{id}', [QuantityTypeController::class, 'updateQuantityType']);
    Route::post('/delete-quantity-type/{id}', [QuantityTypeController::class, 'deleteQuantityType']);

    //shape
    Route::get('/get-all-shape', [ShapeController::class, 'getAllShape']);
    Route::post('/add-shape', [ShapeController::class, 'storeShape']);
    Route::post('/update-shape/{id}', [ShapeController::class, 'updateShape']);
    Route::post('/delete-shape/{id}', [ShapeController::class, 'destroyShape']);

    //Reflector Color
    Route::get('/get-all-reflector-color', [ReflectorColorController::class, 'getAllReflectorColor']);
    Route::post('/add-reflector-color', [ReflectorColorController::class, 'storeReflectorColor']);
    Route::post('/update-reflector-color/{id}', [ReflectorColorController::class, 'updateReflectorColor']);
    Route::post('/delete-reflector-color/{id}', [ReflectorColorController::class, 'destroyReflectorColor']);

    //Load
    Route::get('/get-all-load', [LoadController::class, 'getAllLoad']);
    Route::post('/add-load', [LoadController::class, 'storeLoad']);
    Route::post('/update-load/{id}', [LoadController::class, 'updateLoad']);
    Route::post('/delete-load/{id}', [LoadController::class, 'destroyLoad']);

    //Voltage
    Route::get('/get-all-voltage', [VoltageController::class, 'getAllVoltage']);
    Route::post('/add-voltage', [VoltageController::class, 'storeVoltage']);
    Route::post('/update-voltage/{id}', [VoltageController::class, 'updateVoltage']);
    Route::post('/delete-voltage/{id}', [VoltageController::class, 'destroyVoltage']);

    //Lense
    Route::get('/get-all-lense', [LenseController::class, 'getAllLense']);
    Route::post('/add-lense', [LenseController::class, 'storeLense']);
    Route::post('/update-lense/{id}', [LenseController::class, 'updateLense']);
    Route::post('/delete-lense/{id}', [LenseController::class, 'destroyLense']);

    //Connectivity
    Route::get('/get-all-connectivity', [ConnectivityController::class, 'getAllConnectivity']);
    Route::post('/add-connectivity', [ConnectivityController::class, 'storeConnectivity']);
    Route::post('/update-connectivity/{id}', [ConnectivityController::class, 'updateConnectivity']);
    Route::post('/delete-connectivity/{id}', [ConnectivityController::class, 'destroyConnectivity']);

    //AMP
    Route::get('/get-all-amp', [AmpController::class, 'getAllAmp']);
    Route::post('/add-amp', [AmpController::class, 'storeAmp']);
    Route::post('/update-amp/{id}', [AmpController::class, 'updateAmp']);
    Route::post('/delete-amp/{id}', [AmpController::class, 'destroyAmp']);

    //Product Type
    Route::get('/get-all-product-type', [ProductTypeController::class, 'getAllProductType']);
    Route::post('/add-product-type', [ProductTypeController::class, 'storeProductType']);
    Route::post('/update-product-type/{id}', [ProductTypeController::class, 'updateProductType']);
    Route::post('/delete-product-type/{id}', [ProductTypeController::class, 'destroyProductType']);

    //Color
    Route::get('/get-all-color', [ColorController::class, 'getAllColor']);
    Route::post('/add-color', [ColorController::class, 'storeColor']);
    Route::post('/update-color/{id}', [ColorController::class, 'updateColor']);
    Route::post('/delete-color/{id}', [ColorController::class, 'destroyColor']);

    //Material
    Route::get('/get-all-material', [MaterialController::class, 'getAllMaterial']);
    Route::post('/add-material', [MaterialController::class, 'storeMaterial']);
    Route::post('/update-material/{id}', [MaterialController::class, 'updateMaterial']);
    Route::post('/delete-material/{id}', [MaterialController::class, 'destroyMaterial']);
    //main branch Product Material
    Route::get('/get-all-product-material', [ProductMaterialController::class, 'getAllProductMaterial']);
    Route::post('/add-product-material', [ProductMaterialController::class, 'addProductMaterial']);
    Route::post('/update-product-material/{id}', [ProductMaterialController::class, 'updateProductMaterial']);
    Route::post('/delete-product-material/{id}', [ProductMaterialController::class, 'deleteProductMaterial']);

    Route::get('/get-all-product-module', [ProductModuleController::class, 'getAllProductModule']);
    Route::post('/add-product-module', [ProductModuleController::class, 'addProductModule']);
    Route::post('/update-product-module/{id}', [ProductModuleController::class, 'updateProductModule']);
    Route::post('/delete-product-module/{id}', [ProductModuleController::class, 'deleteProductModule']);
   
    //Watt
    Route::get('/get-all-watt', [WattController::class, 'getAllWatt']);
    Route::post('/add-watt', [WattController::class, 'storeWatt']);
    Route::post('/update-watt/{id}', [WattController::class, 'updateWatt']);
    Route::post('/delete-watt/{id}', [WattController::class, 'destroyWatt']);

    //Body Colour
    Route::get('/get-all-body-color', [BodyColourController::class, 'getAllBodyColor']);
    Route::post('/add-body-color', [BodyColourController::class, 'storeBodyColor']);
    Route::post('/update-body-color/{id}', [BodyColourController::class, 'updateBodyColor']);
    Route::post('/delete-body-color/{id}', [BodyColourController::class, 'destroyBodyColor']);

    //Power Connector
    Route::get('/get-all-power-connector', [PowerConnectorController::class, 'getAllPowerConnector']);
    Route::post('/add-power-connector', [PowerConnectorController::class, 'storePowerConnector']);
    Route::post('/update-power-connector/{id}', [PowerConnectorController::class, 'updatePowerConnector']);
    Route::post('/delete-power-connector/{id}', [PowerConnectorController::class, 'destroyPowerConnector']);

    //Surge
    Route::get('/get-all-surge', [SurgeController::class, 'getAllSurge']);
    Route::post('/add-surge', [SurgeController::class, 'storeSurge']);
    Route::post('/update-surge/{id}', [SurgeController::class, 'updateSurge']);
    Route::post('/delete-surge/{id}', [SurgeController::class, 'destroySurge']);

    //Temperature
    Route::get('/get-all-temperature', [TemperatureController::class, 'getAllTemperature']);
    Route::post('/add-temperature', [TemperatureController::class, 'storeTemperature']);
    Route::post('/update-temperature/{id}', [TemperatureController::class, 'updateTemperature']);
    Route::post('/delete-temperature/{id}', [TemperatureController::class, 'destroyTemperature']);

    //Size
    Route::get('/get-all-sizes', [SizeController::class, 'getAllSizes']);
    Route::post('/add-size', [SizeController::class, 'storeSize']);
    Route::post('/update-size/{id}', [SizeController::class, 'updateSize']);
    Route::post('/delete-size/{id}', [SizeController::class, 'destroySize']);

    //Labour Item
    Route::get('/get-all-labour-items', [LabourItemController::class, 'getAllLabourItems']);
    Route::post('/add-labour-item', [LabourItemController::class, 'addLabourItem']);
    Route::post('/update-labour-item/{id}', [LabourItemController::class, 'updateLabourItem']);
    Route::post('/delete-labour-item/{id}', [LabourItemController::class, 'deleteLabourItem']);

    //Message Template
    Route::post('/add-message-template', [MessageTemplateController::class, 'addMessageTemplate']);
    Route::get('/message-templates', [MessageTemplateController::class, 'getAllMessageTemplates']);
    Route::post('/message-template/delete/{id}', [MessageTemplateController::class, 'deleteMessageTemplate']);
     Route::get('/message-template/{id}', [MessageTemplateController::class, 'getMessageTemplateById']);
    Route::post('/edit-message-template/{id}', [MessageTemplateController::class, 'updateMessageTemplate']);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
