@extends('layout.app')

@section('title', 'Sales List')

@section('content')
    <style>
        @media screen and (max-width: 767px) {
            .page-header .page-btn {
                margin-top: 0px !important;
            }

        }

        @media screen and (max-width: 1024px) {
            .table-scroll-top {
                display: block;
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch !important;
            }

            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch !important;
            }

            .search-set {
                margin-right: 1rem !important;
            }
        }

        /* Tablet/Desktop: show all columns normally */
        @media (min-width: 768px) {

            table.datanew thead th,
            table.datanew tbody td {
                display: table-cell !important;
            }

            /* Hide the Details toggle column on desktop */
            table.datanew thead th.details-column,
            table.datanew tbody td:nth-child(12) {
                display: none !important;
            }
        }

        /* Mobile only: hide non-essential columns, show Details toggle */
        @media (max-width: 767px) {

            table.datanew thead th:nth-child(n+2),
            table.datanew tbody td:nth-child(n+2) {
                display: none !important;
            }

            /* Show only Order Number and Details columns on mobile */
            table.datanew thead th:first-child,
            table.datanew tbody td:first-child {
                display: table-cell !important;
            }

            table.datanew thead th.details-column,
            table.datanew tbody td:nth-child(12) {
                display: table-cell !important;
                text-align: center;
                vertical-align: top !important;
                padding-top: 15px !important;
                width: 50px;
            }

            .toggle-details i {
                font-size: 18px;
            }

            /* Style for order number wrapping */
            table.datanew tbody td:first-child {
                display: block !important;
                /* align-items: center !important; */
                width: 100% !important;
                max-width: calc(100vw - 100px) !important;
            }

            table.datanew tbody td:first-child a {
                align-items: center !important;
                text-align: left !important;
                max-width: 100% !important;
                word-wrap: break-word !important;
                word-break: break-word !important;
                overflow-wrap: break-word !important;
                white-space: normal !important;
                line-height: 1.3 !important;
            }

            .order-no {
                display: inline-block !important;
                margin-left: 8px !important;
                font-size: 14px !important;
                word-break: break-word !important;
            }

            .mobile-customer-name {
                display: block;
                margin-bottom: 2px;
                font-size: 12px;
                line-height: 1.2;
                color: #6c757d;
                word-break: break-word;
            }

            table.datanew tbody td:first-child .order-no {
                margin-left: 0 !important;
            }

            /* Limit to 2 lines with ellipsis */
            .order-no.truncated {
                display: -webkit-box !important;
                -webkit-line-clamp: 2 !important;
                -webkit-box-orient: vertical !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }
        }

        /* Mobile specific fixes */
        @media screen and (max-width: 767px) {
            .table-responsive {
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch !important;
            }

            table.datanew thead th.details-column,
            table.datanew tbody td:nth-child(12) {
                display: table-cell !important;
                vertical-align: top !important;
                padding-top: 15px !important;
                width: 60px !important;
                min-width: 60px !important;
                max-width: 60px !important;
            }

            .toggle-details {
                display: inline-block !important;
                /* padding: 8px !important; */
                z-index: 10 !important;
            }

            .toggle-details i {
                font-size: 20px !important;
                width: 24px !important;
                height: 24px !important;
                line-height: 24px !important;
            }
        }

        /* Collapsible details styling */
        .collapse-details {
            margin-top: 10px;
            padding: 10px;
            /* background-color: #f8f9fa; */
            border-radius: 5px;
            width: 100%;
            /* border-left: 3px solid #2f198a; */
        }

        .detail-item {
            display: flex;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .detail-label {
            font-weight: 600;
            min-width: 100px;
            color: #495057;
        }

        .detail-value {
            color: #212529;
            flex: 1;
        }

        .mobile-actions {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #dee2e6;
        }

        .mobile-actions a,
        .mobile-actions button {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            width: 100% !important;
            border-radius: 8px !important;
            background-color: #f8f9fa;
            transition: all 0.3s ease;
            border: 1px solid #dee2e6;
            padding: 0 !important;
            margin: 0 !important;
            white-space: nowrap;
            color: #2f198a;
            font-size: 14px;
            font-weight: 600;
        }

        .mobile-actions a:hover,
        .mobile-actions button:hover {
            background-color: #e9ecef;
            transform: translateY(-2px);
            color: #2f198a;
        }

        .mobile-actions svg,
        .mobile-actions i {
            width: 20px;
            height: 20px;
            margin: 0;
        }

        .mobile-action-container {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #dee2e6;
             /* Align action dropdown to right */
        }

        /* Desktop spacing for action buttons */
        .desktop-actions a,
        .desktop-actions button {
            margin-right: 10px !important;
        }

        .desktop-actions a:last-child,
        .desktop-actions button:last-child {
            margin-right: 0 !important;
        }

        .form-control {
            color: #595b5d !important;
            /* Bootstrap's default placeholder/input text color */
        }

        .form-group {
            margin-bottom: 8px !important;
        }

        /* Mobile: full-width search input */
        @media (max-width: 1024px) {
            .search-set,
            .search-set .search-input,
            .search-set .search-input input[type="search"],
            .dataTables_filter,
            .dataTables_filter label,
            .dataTables_filter input {
                width: 100% !important;
                display: block !important;
            }

            .dataTables_filter {
                text-align: left !important;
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
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>All Sales</h4>
                <!-- <h6>Manage your sales</h6> -->
            </div>
            <div class="page-btn d-flex gap-2 align-items-center">
                @if (app('hasPermission')(2, 'add'))
                    <a href="{{ route('sales.add', ['new_bill' => 1]) }}" class="btn btn-sm btn-added"><img
                            src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" alt="img" class="me-1">New
                        Sales</a>
                @endif
                <button id="exportAllChallan" class="btn btn-sm btn-success">
                    <i class="fas fa-file-excel"></i> Excel
                </button>
                <button id="exportPdf" class="btn btn-sm btn-danger">
                    <i class="fas fa-file-pdf"></i> PDF
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card-body">


                <div class="table-top mb-3 d-block">

                    <!-- Desktop layout: all filters in one row -->
                    <div class="d-none d-lg-flex flex-wrap align-items-center gap-2 w-100">

                        <!-- Search -->
                        <div class="search-set" style="min-width: 180px; flex: 1 1 180px;">
                            <div class="search-input d-flex align-items-center">
                                <a class="btn btn-searchset">
                                    <img src="{{ env('ImagePath') . 'admin/assets/img/icons/search-white.svg' }}" alt="img">
                                </a>
                            </div>
                        </div>

                        <!-- Total (admin/sub-admin only) -->
                        @if (auth()->check() && in_array(auth()->user()->role, ['admin', 'sub-admin']))
                            <div style="color: #dc3545; border: 1px solid #dc3545; background-color: #fff8f8; border-radius: 5px; padding: 5px 10px; font-size: 14px; font-weight: bold; white-space: nowrap;">
                                Total Pending: <span class="filtered-pending" id="filtered-pending-desktop">₹0.00</span>
                            </div>
                            <div style="color: #28a745; border: 1px solid #28a745; background-color: #f8fff9; border-radius: 5px; padding: 5px 10px; font-size: 14px; font-weight: bold; white-space: nowrap;">
                                Total Paid: <span class="filtered-paid" id="filtered-paid-desktop">₹0.00</span>
                            </div>
                            <div style="color: #1b2850; border: 1px solid #0d1b3e; border-radius: 5px; padding: 5px 10px; font-size: 14px; font-weight: bold; white-space: nowrap;">
                                Total: <span style="color: #2f198a" class="filtered-total" id="filtered-total-desktop">₹0.00</span>
                            </div>
                        @endif

                        <!-- Month -->
                        <select id="filter-month" class="form-control form-control-sm" style="min-width: 130px; flex: 1 1 130px;">
                            <option value="">All Months</option>
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}">
                                    {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                                </option>
                            @endfor
                        </select>

                        <!-- Year -->
                        <select id="filter-year" class="form-control form-control-sm" style="min-width: 110px; flex: 1 1 110px;">
                            <option value="">All Years</option>
                            @foreach ($years as $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                        </select>

                        <!-- Date -->
                        <input type="text" id="filter-date" placeholder="Choose Date"
                            class="datetimepicker form-control form-control-sm" style="min-width: 140px; flex: 1 1 140px;">

                        <!-- Customer (admin/sub-admin only) -->
                        @if (auth()->check() && in_array(auth()->user()->role, ['admin', 'sub-admin']))
                            <select id="filter-customer" class="form-control form-control-sm" style="min-width: 150px; flex: 1 1 150px;">
                                <option value="">All Customers</option>
                            </select>
                        @endif

                        <!-- Financial Year -->
                        <select id="filter-financial-year" class="form-control form-control-sm" style="min-width: 140px; flex: 1 1 140px;">
                            <option value="">All Financial Years</option>
                            @foreach ($financialYears as $financialYear)
                                <option value="{{ $financialYear }}"
                                    {{ isset($currentFinancialYear) && $financialYear === $currentFinancialYear ? 'selected' : '' }}>
                                    {{ $financialYear }}
                                </option>
                            @endforeach
                        </select>

                    </div>

                    <!-- Mobile layout: stacked single column -->
                    <div class="d-lg-none d-flex flex-column gap-2 w-100">

                        <!-- Search -->
                        <div class="search-set w-100">
                            <div class="search-input d-flex align-items-center w-100">
                                <a class="btn btn-searchset">
                                    <img src="{{ env('ImagePath') . 'admin/assets/img/icons/search-white.svg' }}" alt="img">
                                </a>
                            </div>
                        </div>

                        <!-- Total (admin/sub-admin only) -->
                        @if (auth()->check() && in_array(auth()->user()->role, ['admin', 'sub-admin']))
                            <div class="d-flex gap-2 w-100">
                                <div style="flex: 1; color: #dc3545; border: 1px solid #dc3545; background-color: #fff8f8; border-radius: 5px; padding: 6px 10px; font-size: 14px; font-weight: bold; text-align: center;">
                                    Pending: <br><span class="filtered-pending" id="filtered-pending-mobile">₹0.00</span>
                                </div>
                                <div style="flex: 1; color: #28a745; border: 1px solid #28a745; background-color: #f8fff9; border-radius: 5px; padding: 6px 10px; font-size: 14px; font-weight: bold; text-align: center;">
                                    Paid: <br><span class="filtered-paid" id="filtered-paid-mobile">₹0.00</span>
                                </div>
                            </div>
                            <div style="color: #1b2850; border: 1px solid #0d1b3e; border-radius: 5px; padding: 6px 10px; font-size: 14px; font-weight: bold; width: 100%; text-align: center;">
                                Total: <span style="color: #2f198a" class="filtered-total" id="filtered-total-mobile">₹0.00</span>
                            </div>
                        @endif

                        <!-- Month + Year side by side -->
                        <div class="d-flex gap-2">
                            <select id="filter-month-m" class="form-control form-control-sm w-50">
                                <option value="">All Months</option>
                                @for ($m = 1; $m <= 12; $m++)
                                    <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}">
                                        {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                                    </option>
                                @endfor
                            </select>
                            <select id="filter-year-m" class="form-control form-control-sm w-50">
                                <option value="">All Years</option>
                                @foreach ($years as $year)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Date -->
                        <input type="text" id="filter-date-m" placeholder="Choose Date"
                            class="datetimepicker form-control form-control-sm w-100">

                        <!-- Customer (admin/sub-admin only) -->
                        @if (auth()->check() && in_array(auth()->user()->role, ['admin', 'sub-admin']))
                            <select id="filter-customer-m" class="form-control form-control-sm w-100">
                                <option value="">All Customers</option>
                            </select>
                        @endif

                        <!-- Financial Year -->
                        <select id="filter-financial-year-m" class="form-control form-control-sm w-100">
                            <option value="">All Financial Years</option>
                            @foreach ($financialYears as $financialYear)
                                <option value="{{ $financialYear }}"
                                    {{ isset($currentFinancialYear) && $financialYear === $currentFinancialYear ? 'selected' : '' }}>
                                    {{ $financialYear }}
                                </option>
                            @endforeach
                        </select>

                    </div>

                </div>

                <!-- Filter Inputs Card -->
                <div class="card" id="filter_inputs">
                    <div class="card-body pb-0">
                        <div class="row">
                            <div class="col-lg-3 col-sm-6 col-12">
                                <div class="form-group">
                                    <input type="text" placeholder="Enter Name" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-12">
                                <div class="form-group">
                                    <input type="text" placeholder="Enter Reference No" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-12">
                                <div class="form-group">
                                    <select class="form-select">
                                        <option>Completed</option>
                                        <option>Paid</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-12">
                                <div class="form-group d-flex justify-content-end">
                                    <a class="btn btn-filters ms-auto">
                                        <img src="admin/assets/img/icons/search-whites.svg" alt="img">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-scroll-top"
                    style="height: 20px; margin-bottom: 5px;">
                    <div style="height: 1px;"></div> <!-- Adjust width to match your table width -->
                </div>
                <!-- Orders Table -->
                <div class="table-responsive mt-3" style="overflow-x: auto;">
                    <table class="table datanew" id="order-table" style="max-width: 2000px;">
                        <thead>
                            <tr>
                                <th>Order Number</th>
                                <th>Order Date</th>
                                <th>Customer Name</th>
                                <th>Quotation/Sales</th>
                                <th>Payment Status</th>
                                <th>Delivery Status</th>
                                <th>Payment Method</th>
                                @if (in_array(auth()->user()->role, ['admin', 'staff']))
                                    <th class="text-center">Approved Status</th>
                                @endif
                                <th>Total</th>
                                <th>Biller</th>
                                <th class="text-center">Action</th>
                                <th class="details-column">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- JS will populate this -->
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
    <form id="makePaymentForm">
        <div class="modal fade" id="makePaymentModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body">

                        <div class="text-end mb-3">
                            <button type="button" class="btn btn-sm btn-cancel text-white" id="viewHistoryBtn">View
                                Payment History</button>
                        </div>

                        <!-- ✅ Payment History Container -->
                        <div id="paymentHistoryBox" class="border p-2 rounded bg-white d-none mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">Payment History</h6>

                                <!-- 👇 Visible Close Button -->
                                <button type="button" class="btn btn-sm btn-danger" id="closeHistoryBtn">
                                    &times; <!-- This renders an "×" symbol -->
                                </button>
                            </div>

                            <ul id="paymentHistoryList" class="list-unstyled mb-0"
                                style="max-height: 200px; overflow-y: auto;">
                                <!-- Populated via JavaScript -->
                            </ul>
                        </div>



                        <div class="border p-2 rounded bg-light">
                            <strong>Total Amount:</strong> ₹<span id="emiTotal"></span><br>
                            <strong>Remaining Amount:</strong> ₹<span id="remainingAmountDisplay">0.00</span>

                        </div>

                        <!-- ✅ View Payment History Button -->



                        <br>

                        <!-- Payment Method -->
                        <div class="mb-3" id="paymentMethodDiv">
                            <label for="paymentMethodSelect" class="form-label">Select Payment Method</label>
                            <select class="form-select" id="paymentMethodSelect" name="payment_method">
                                <option value="" selected disabled>Select</option>
                                <option value="cash">Cash</option>
                                <option value="online">Online</option>
                                <option value="cash_online">Cash + Online</option>
                                <option value="cheque">Cheque</option>
                            </select>
                            <div class="text-danger" id="paymentMethodError"></div>
                        </div>

                        <div class="mb-3 d-none" id="cashOnlineTypeDiv">
                            <label for="cashOnlineTypeSelect" class="form-label">Select Cash + Online Type</label>
                            <select class="form-select" id="cashOnlineTypeSelect" name="cash_online_type">
                                <option value="" selected disabled>Select</option>
                                <option value="cash_online_fully">Cash + Online Fully</option>
                                <option value="cash_online_partially">Cash + Online Partially</option>
                            </select>
                            <div class="text-danger" id="cashOnlineTypeError"></div>
                        </div>

                        <!-- Fully Cash + Online -->
                        <!-- Fully Cash + Online -->
                        <div class="mb-3 d-none" id="fullyCashOnlineFields">
                            <label>Cash Amount</label>
                            <input type="number" id="cashOnlineFullAmount" name="fully_cash_amount"
                                class="form-control" min="0" step="0.01">
                            <div class="text-danger" id="cashOnlineFullAmountError"></div>
                            <label class="mt-2">Online Amount</label>
                            <input type="number" id="upiOnlineFullAmount" name="full_online_amount"
                                class="form-control" readonly>
                            <div class="text-danger" id="upiOnlineFullAmountError"></div>
                        </div>

                        <!-- Partial Cash + Online -->
                        <div class="mb-3 d-none" id="partialCashOnlineFields">
                            <label>Cash Amount</label>
                            <input type="number" id="cashOnlinePartialAmount" name="cash_amount" class="form-control"
                                min="0" step="0.01">
                            <div class="text-danger" id="cashOnlinePartialAmountError"></div>
                            <label class="mt-2">Online Amount</label>
                            <input type="number" id="upiOnlinePartialAmount" name="online_amount" class="form-control"
                                min="0" step="0.01">
                            <div class="text-danger" id="upiOnlinePartialAmountError"></div>
                            <label class="mt-2">Remaining Amount</label>
                            <input type="number" id="remainingCashOnlineAmount" name="remaining_amount"
                                class="form-control" readonly>
                        </div>







                        <div class="mb-3 d-none" id="onlineTypeDiv">
                            <label for="onlineTypeSelect" class="form-label">Select Online Type</label>
                            <select class="form-select" id="onlineTypeSelect" name="online_type">
                                <option value="" selected disabled>Select</option>
                                <option value="online_fully">Online Fully</option>
                                <option value="online_partially">Online Partially</option>
                            </select>
                            <div class="text-danger" id="onlineTypeError"></div>
                        </div>

                        <!-- Paid Type Dropdown (Hidden by default) -->
                        <div class="mb-3 d-none" id="paidTypeDiv">
                            <label for="paidTypeSelect" class="form-label">Paid Type</label>
                            <select class="form-select" id="paidTypeSelect" name="paid_type">
                                <option value="" selected disabled>Select</option>
                                <option value="cash_partially">Cash Partially</option>
                                <option value="cash_fully">Cash Fully</option>
                            </select>
                            <div class="text-danger" id="paidTypeError"></div>
                        </div>

                        <!-- UPI Amount Input -->
                        <div class="mb-3 d-none" id="upiAmountDiv">
                            <label for="upiAmountInput" class="form-label">Online Amount</label>
                            <input type="number" class="form-control" id="upiAmountInput" name="upi_online_amount"
                                readonly>
                            <div class="text-danger" id="upiAmountError"></div>
                        </div>



                        <!-- Partially Paid Fields -->
                        <div class="mb-3 d-none" id="partialPaidFields">
                            <label for="partialAmount" class="form-label">Enter Amount</label>
                            <input type="number" class="form-control mb-2" id="partialAmount" name="amount"
                                min="1" step="0.01">
                            <div class="text-danger" id="partialAmountError"></div>

                            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                                <div style="flex: 1;">
                                    <label for="pendingAmount" class="form-label">Pending Amount</label>
                                    <input type="number" class="form-control" id="pendingAmount"
                                        name="cash_pending_amount" readonly>
                                </div>

                            </div>
                        </div>

                        <!-- Fully Paid Fields -->
                        <div class="mb-3 d-none" id="fullyPaidFields">
                            <label class="form-label">Cash Amount</label>
                            <input type="number" class="form-control" id="cashAmount" name="cashAmount" min="0"
                                step="0.01">
                            <div class="text-danger" id="cashAmountError"></div>
                        </div>

                        <!-- Cheque Type Dropdown -->
                        <div class="mb-3 d-none" id="chequeTypeDiv">
                            <label for="chequeTypeSelect" class="form-label">Select Cheque Type</label>
                            <select class="form-select" id="chequeTypeSelect" name="cheque_type">
                                <option value="" selected disabled>Select</option>
                                <option value="cheque_fully">Cheque Fully</option>
                                <option value="cheque_partially">Cheque Partially</option>
                            </select>
                            <div class="text-danger" id="chequeTypeError"></div>
                        </div>

                        <!-- Fully Cheque Fields -->
                        <div class="mb-3 d-none" id="fullyChequeFields">
                            <label class="form-label">Cheque Amount</label>
                            <input type="number" class="form-control" id="chequeFullAmount" name="cheque_full_amount"
                                min="0" step="0.01" readonly>
                            <div class="text-danger" id="chequeFullAmountError"></div>
                        </div>

                        <!-- Partially Cheque Fields -->
                        <div class="mb-3 d-none" id="partialChequeFields">
                            <label for="chequePartialAmount" class="form-label">Cheque Amount</label>
                            <input type="number" class="form-control mb-2" id="chequePartialAmount"
                                name="cheque_amount" min="1" step="0.01">
                            <div class="text-danger" id="chequePartialAmountError"></div>

                            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                                <div style="flex: 1;">
                                    <label for="chequePendingAmount" class="form-label">Pending Amount</label>
                                    <input type="number" class="form-control" id="chequePendingAmount"
                                        name="cheque_pending_amount" readonly>
                                </div>
                            </div>
                        </div>













                        <!-- Cleaned Hidden Inputs (no duplicate name attributes) -->
                        <input type="hidden" id="paymentJobCardId" name="order_id">
                        <input type="hidden" id="remainingAmountHidden" name="remaining_amount">
                        <input type="hidden" id="paymentMethodHidden" name="payment_type">




                        <div class="text-end">
                            <button type="submit" class="btn btn-submit text-white"
                                style="background-color: #2f198a;">Submit Payment</button>
                            <button type="button" class="btn btn-secondary btn-cancel"
                                data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Approved Status Modal -->
    <div class="modal fade" id="approveStatusModal" tabindex="-1" aria-labelledby="approveStatusLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="approveStatusLabel">Change Approval Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="approveOrderId" value="">
                    <div class="mb-3">
                        <label class="form-label">Select Status:</label>
                        <select class="form-control" id="approveStatusSelect">
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Remarks (Optional):</label>
                        <textarea class="form-control" id="approveRemarks" rows="3" placeholder="Enter remarks..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveApprovalStatus">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Global Payment History Modal -->
    <div class="modal fade" id="paymentHistoryModal" tabindex="-1" aria-labelledby="paymentHistoryLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentHistoryLabel">Payment History</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul id="globalPaymentHistoryList" class="list-group"></ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        const userRole = "{{ auth()->user()->role }}";
        console.log("User Role:", userRole);
    </script>

    <script>
        $(document).ready(function() {
            console.log("Document ready, initializing...");

            var authToken = localStorage.getItem("authToken");
            const selectedSubAdminId = localStorage.getItem('selectedSubAdminId');
            var table = $('.datanew').DataTable({
                responsive: false,
                retrieve: true
            });

            // Global variables
            let currencySymbol = '₹';
            let currencyPosition = 'left';
            let allOrdersData = []; // Store fetched orders for client-side staff filtering

            function formatDateForApi(inputDate) {
                if (!inputDate) return '';

                const trimmedDate = inputDate.trim();
                if (/^\d{2}-\d{2}-\d{4}$/.test(trimmedDate)) {
                    const [day, month, year] = trimmedDate.split('-');
                    return `${year}-${month}-${day}`;
                }

                return trimmedDate;
            }

            // Initialize
            // Ensure DOM is ready before fetching customer list
            setTimeout(function() {
                @if (auth()->check() && in_array(auth()->user()->role, ['admin', 'sub-admin']))
                    if ($('#filter-customer').length > 0 || $('#filter-customer-m').length > 0) {
                        fetchCustomerList();
                    } else {
                        console.error("Customer filter dropdown not found in DOM");
                    }
                @endif
            }, 100);
            fetchOrders();

            // ============================
            // 1. FETCH ORDERS FUNCTION
            // ============================
            function fetchOrders() {
                console.log("Fetching orders...");
                console.log("Auth Token:", authToken ? "Present" : "Missing");
                console.log("SubAdmin ID:", selectedSubAdminId);

                // Read from whichever filter set is visible (desktop vs mobile)
                const isMobile = window.innerWidth < 768;
                const selectedMonth     = isMobile ? ($("#filter-month-m").val() || '') : ($("#filter-month").val() || '');
                const selectedYear      = isMobile ? ($("#filter-year-m").val() || '') : ($("#filter-year").val() || '');
                const selectedDate      = isMobile ? ($("#filter-date-m").val() || '').trim() : ($("#filter-date").val() || '').trim();
                const selectedFinancialYear = isMobile ? ($("#filter-financial-year-m").val() || '') : ($("#filter-financial-year").val() || '');
                const selectedCustomerId    = isMobile ? ($("#filter-customer-m").val() || '') : ($("#filter-customer").val() || '');

                const requestData = {};
                if (selectedSubAdminId) {
                    requestData.selectedSubAdminId = selectedSubAdminId;
                }

                if (selectedFinancialYear) {
                    requestData.financial_year = selectedFinancialYear;
                }
                if (selectedYear) {
                    requestData.year = selectedYear;
                }
                if (selectedMonth) {
                    requestData.month = selectedMonth;
                }
                if (selectedDate) {
                    requestData.date = formatDateForApi(selectedDate);
                }
                if (selectedCustomerId) {
                    requestData.customer_id = selectedCustomerId;
                }

                $.ajax({
                    url: "/api/get_orders",
                    method: "GET",
                    data: requestData,
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        console.log("API Response:", response);

                        if (response.status && response.data) {
                            // Store currency settings
                            currencySymbol = response.currency_symbol || '₹';
                            currencyPosition = response.currency_position || 'left';

                            // Store all orders for filtering
                            allOrdersData = response.data;

                            // Render orders
                            renderOrders(response.data);
                            calculateFilteredTotal();

                            // Setup scroll synchronization
                            setTimeout(() => {
                                setupTableScroll();
                            }, 100);
                        } else {
                            handleNoOrders();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Failed to load orders:", error);
                        console.error("XHR Response:", xhr.responseText);
                        handleNoOrders();
                    }
                });
            }

            // ============================
            // 2. FETCH CUSTOMER LIST FUNCTION
            // ============================
            function fetchCustomerList() {
                @if (auth()->check() && in_array(auth()->user()->role, ['admin', 'sub-admin']))
                    // Check if dropdown exists
                    if ($('#filter-customer').length === 0 && $('#filter-customer-m').length === 0) {
                        console.error("Customer filter dropdown not found in DOM");
                        return;
                    }

                    const requestData = {};
                    if (selectedSubAdminId) {
                        requestData.selectedSubAdminId = selectedSubAdminId;
                    }

                    console.log("Fetching customer list...");
                    console.log("Request data:", requestData);
                    console.log("Auth token present:", authToken ? "Yes" : "No");

                    $.ajax({
                        url: "/api/getAllCustomers",
                        method: "GET",
                        data: requestData,
                        headers: {
                            "Authorization": "Bearer " + authToken,
                        },
                        success: function(response) {
                            console.log("Customer list response:", response);
                            console.log("Selected SubAdmin ID:", selectedSubAdminId);
                            const currentSelectedCustomer = $('#filter-customer').val() || '';
                            if (response.status && response.data) {
                                const customerSelect = $('#filter-customer');
                                customerSelect.empty();
                                customerSelect.append('<option value="">All Customers</option>');

                                const customerSelectM = $('#filter-customer-m');
                                customerSelectM.empty();
                                customerSelectM.append('<option value="">All Customers</option>');

                                if (response.data && response.data.length > 0) {
                                    console.log("Found " + response.data.length + " customers");
                                    response.data.forEach(function(customer) {
                                        const opt = `<option value="${customer.id}">${customer.name}</option>`;
                                        customerSelect.append(opt);
                                        customerSelectM.append(opt);
                                    });
                                    if (currentSelectedCustomer) {
                                        customerSelect.val(currentSelectedCustomer);
                                        customerSelectM.val(currentSelectedCustomer);
                                    }
                                } else {
                                    console.log("No customers found for this branch");
                                    customerSelect.append('<option value="" disabled>No customers found</option>');
                                    customerSelectM.append('<option value="" disabled>No customers found</option>');
                                }
                            } else {
                                console.error("Invalid response format:", response);
                                const customerSelect = $('#filter-customer');
                                customerSelect.empty();
                                customerSelect.append('<option value="">All Customers</option>');
                                customerSelect.append('<option value="" disabled>Error loading customers</option>');
                                const customerSelectM = $('#filter-customer-m');
                                customerSelectM.empty();
                                customerSelectM.append('<option value="">All Customers</option>');
                                customerSelectM.append('<option value="" disabled>Error loading customers</option>');
                            }
                        },
                        error: function(xhr) {
                            console.error("Failed to load customer list:", xhr);
                            console.error("Status:", xhr.status);
                            console.error("Response:", xhr.responseText);
                            const customerSelect = $('#filter-customer');
                            customerSelect.empty();
                            customerSelect.append('<option value="">All Customers</option>');
                            const customerSelectM = $('#filter-customer-m');
                            customerSelectM.empty();
                            customerSelectM.append('<option value="">All Customers</option>');
                            if (xhr.status === 401) {
                                customerSelect.append('<option value="" disabled>Authentication required</option>');
                                customerSelectM.append('<option value="" disabled>Authentication required</option>');
                            } else {
                                customerSelect.append('<option value="" disabled>Failed to load customers</option>');
                                customerSelectM.append('<option value="" disabled>Failed to load customers</option>');
                            }
                        }
                    });
                @endif
            }

            // Refresh customer list when orders are fetched (in case branch changed)
            // This ensures customer list is always in sync with current branch
            const originalFetchOrders = fetchOrders;
            fetchOrders = function() {
                originalFetchOrders();
                // Refresh customer list after orders are loaded to ensure it uses the same branch context
                setTimeout(function() {
                    @if (auth()->check() && in_array(auth()->user()->role, ['admin', 'sub-admin']))
                        fetchCustomerList();
                    @endif
                }, 500);
            };

            // ============================
            // 3. RENDER ORDERS FUNCTION
            // ============================
            function renderOrders(orders) {
                console.log("Rendering orders:", orders.length);

                let tableBody = [];

                orders.forEach(order => {
                    let amount = parseFloat(order.total_amount).toFixed(2);
                    let displayAmount = currencyPosition === 'right' ?
                        amount + currencySymbol :
                        currencySymbol + amount;

                    let actionBtns = ``;

                    // Check if order was created by staff
                    const isCreatedByStaff = order.creator && order.creator.role === 'staff';
                    const approvedStatus = order.approved_status || 'pending';
                    const isApproved = approvedStatus === 'approved';
                    const isPendingOrRejected = approvedStatus === 'pending' || approvedStatus ===
                        'rejected';

                    // Staff users: see all actions only when approved
                    const canStaffSeeAllActions = userRole === 'staff' && isApproved;
                    const canStaffSeeLimitedActions = userRole === 'staff' && isPendingOrRejected;

                    // Admin users: see limited actions only for staff-created orders that are pending/rejected
                    const canAdminSeeLimitedActions = (userRole === 'admin' || userRole === 'sub-admin') &&
                        isCreatedByStaff && isPendingOrRejected;

                    // Determine if all actions should be shown
                    const canShowActions = (userRole === 'admin' || userRole === 'sub-admin') ?
                        (!
                        canAdminSeeLimitedActions) // Admin: show all unless it's staff-created and pending/rejected
                        :
                        (canStaffSeeAllActions); // Staff: show all only when approved

                    // Add Convert to Sales button for quotations (admin only) - only show if approved and created by admin
                    // Check if created by admin (not staff) - only show button if created by admin/sub-admin
                    const isCreatedByAdmin = order.creator && (order.creator.role === 'admin' || order
                        .creator.role === 'sub-admin');
                    if ((order.quotation_status === 'quotation' || order.quotation_status === 'home_quotation') && userRole === 'admin' && isApproved) {
                        actionBtns += `
                            <li><a class="dropdown-item quotation d-flex align-items-center" href="javascript:void(0);" data-quotation-id="${order.id}">
                                <i class="fas fa-exchange-alt text-secondary" style="width: 24px; text-align: center; margin-right: 8px;"></i> Convert to Sales
                            </a></li>
                        `;
                    }

                    // Payment button
                    // if (parseFloat(order.remaining_amount) > 0 && order.quotation_status !== 'quotation') {
                    //     if (canShowActions) {
                    //         actionBtns += `<a href="javascript:void(0);" class="me-3 make-payment-btn" data-bs-toggle="modal" data-bs-target="#makePaymentModal"
                    //                 data-id="${order.id}" data-amount="${order.remaining_amount}" data-method="${order.payment_method || ''}"
                    //                 data-emi-months="${order.remaining_emi_months}" data-emi-duration="${order.emi_duration || 0}"
                    //                 data-total-amount="${order.total_amount || 0}" data-remaining-amount="${order.remaining_amount}"
                    //                 data-remaining-emi-months="${order.remaining_emi_months}" title="Make Payment">
                    //                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#092C4C" viewBox="0 0 24 24">
                    //                     <path d="M21 7H3V5h18v2zm0 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9h18zm-2 4H5v6h14v-6zM8 12h2v2H8v-2zm6 0h2v2h-2v-2z"/>
                    //                 </svg>
                    //             </a>`;
                    //     }
                    // }
                    if (
                        parseFloat(order.remaining_amount) > 0 &&
                        order.quotation_status !== 'quotation' && order.quotation_status !== 'home_quotation'
                    ) {
                        if (canShowActions) {
                            actionBtns += `
                                <li><a href="javascript:void(0);"
                                class="dropdown-item make-payment-btn d-flex align-items-center"
                                data-bs-toggle="modal"
                                data-bs-target="#makePaymentModal"
                                data-id="${order.id}"
                                data-amount="${order.remaining_amount}"
                                data-method="${order.payment_method || ''}"
                                data-total-amount="${order.total_amount || 0}"
                                data-remaining-amount="${order.remaining_amount}">
                                    <i class="fas fa-credit-card text-secondary" style="width: 24px; text-align: center; margin-right: 8px;"></i> Make Payment
                                </a></li>`;
                        }
                    }

                    // Payment History button
                    if (order.quotation_status && order.quotation_status !== 'quotation' && order.quotation_status !== 'home_quotation') {
                        if (canShowActions) {
                            actionBtns += `<li><a class="dropdown-item open-history d-flex align-items-center" href="javascript:void(0);" data-id="${order.id}">
                                                <i class="fas fa-history text-secondary" style="width: 24px; text-align: center; margin-right: 8px;"></i> History
                                            </a></li>`;
                        }
                    }

                    // View Details button
                    @if (app('hasPermission')(2, 'view'))
                        if (canShowActions || canStaffSeeLimitedActions || canAdminSeeLimitedActions) {
                            actionBtns += `<li><a class="dropdown-item d-flex align-items-center" href="/sales-details/${order.id}">
                                    <i class="fas fa-eye text-secondary" style="width: 24px; text-align: center; margin-right: 8px;"></i> View
                                </a></li>`;
                        }
                    @endif

                    // Delivery button
                    if (order.quotation_status && order.quotation_status !== 'quotation' && order.quotation_status !== 'home_quotation') {
                        if (canShowActions) {
                            actionBtns += `<li><a class="dropdown-item d-flex align-items-center" href="/delivery/${order.id}">
                                        <i class="fas fa-truck text-secondary" style="width: 24px; text-align: center; margin-right: 8px;"></i> Delivery
                                    </a></li>`;
                        }
                    }

                    // Delivery Challan button
                    if (order.quotation_status && order.quotation_status !== 'quotation' && order.quotation_status !== 'home_quotation') {
                        if (canShowActions) {
                            actionBtns += `
                                <li><a class="dropdown-item showDeliveryChallan d-flex align-items-center"
                                href="#"
                                data-order-id="${order.id}">
                                    <i class="fas fa-file-invoice text-secondary" style="width: 24px; text-align: center; margin-right: 8px;"></i> Delivery Challan
                                </a></li>`;
                        }
                    }

                    // Edit button
                    // @if (app('hasPermission')(2, 'edit'))
                    //if (order.payment_status !== 'completed') {
                    //    if (!order.has_payment || order.has_payment === 0) {
                    //       if (canShowActions || canStaffSeeLimitedActions || canAdminSeeLimitedActions) {
                    //           actionBtns += `
                //                <a class="me-3" href="/edit-sales/${order.id}">
                //                   <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                //                      <path d="M15.045 5.401C15.423 5.023 15.631 4.521 15.631 3.987C15.631 3.453 15.423 2.951 15.045 2.573L13.459 0.987001C13.081 0.609001 12.579 0.401001 12.045 0.401001C11.511 0.401001 11.009 0.609001 10.632 0.986001L0 11.585V16H4.413L15.045 5.401ZM12.045 2.401L13.632 3.986L12.042 5.57L10.456 3.985L12.045 2.401ZM2 14V12.415L9.04 5.397L10.626 6.983L3.587 14H2ZM0 18H16V20H0V18Z" fill="#092C4C"/>
                //                   </svg>
                //              </a>`;
                    //      }
                    // }
                    // }
                    // @endif

                    // In your renderOrders function in the JavaScript
                    // Replace the edit button section with this:

                    // Edit button
                    // Edit button
                    @if (app('hasPermission')(2, 'edit'))
                        if (canShowActions || canStaffSeeLimitedActions || canAdminSeeLimitedActions) {

                            // ✅ ALWAYS allow edit (even if completed)
                            actionBtns += `
                                <li><a class="dropdown-item d-flex align-items-center" href="/edit-sales/${order.id}">
                                    <i class="fas fa-edit text-secondary" style="width: 24px; text-align: center; margin-right: 8px;"></i> Edit
                                </a></li>`;
                        }
                    @endif


                    // Invoice and Print buttons
                    @if (app('hasPermission')(2, 'view'))
                        if (canShowActions) {
                            actionBtns += `
                                <li><a class="dropdown-item d-flex align-items-center" href="/sales-invoice/${order.id}">
                                    <i class="fas fa-file-alt text-secondary" style="width: 24px; text-align: center; margin-right: 8px;"></i> Invoice
                                </a></li>
                                <li><a class="dropdown-item d-flex align-items-center" href="javascript:void(0);" onclick="window.open('/sales/invoice/pdf/' + ${order.id});">
                                    <i class="fas fa-print text-secondary" style="width: 24px; text-align: center; margin-right: 8px;"></i> Print Invoice
                                </a></li>`;
                        }
                    @endif

                    // Delete button
                    if (
                        (userRole !== 'sales-manager' &&
                            userRole !== 'purchase-manager' &&
                            userRole !== 'inventory-manager') ||
                        userRole === 'staff'
                    ) {
                        @if (app('hasPermission')(2, 'delete'))
                            if (canShowActions || canStaffSeeLimitedActions || canAdminSeeLimitedActions) {
                                actionBtns += `
                                    <li><a class="dropdown-item delete-order d-flex align-items-center text-danger" href="javascript:void(0);" data-id="${order.id}">
                                        <i class="fas fa-trash" style="width: 24px; text-align: center; margin-right: 8px;"></i> Delete
                                    </a></li>
                                `;
                            }
                        @endif
                    }

                    // Format delivery status
                    let deliveryStatusHtml = '';
                    if (order.delivery_status === 'delivered') {
                        deliveryStatusHtml =
                            `<span class="badges bg-lightgreen" style="text-transform: capitalize;">${order.delivery_status || ''}</span>`;
                    } else if (order.delivery_status === 'partially_delivered') {
                        deliveryStatusHtml =
                            `<span class="badges bg-warning" style="text-transform: capitalize;">Partially Delivered</span>`;
                    } else {
                        deliveryStatusHtml =
                            `<span class="badges bg-lightyellow" style="text-transform: capitalize;">${order.delivery_status || 'pending'}</span>`;
                    }

                    // Format payment status
                    // let PaymentStatusHtml = '';
                    // if (order.payment_status === 'completed') {
                    //     PaymentStatusHtml = `<span class="badges bg-lightgreen" style="text-transform: capitalize;">${order.payment_status || ''}</span>`;
                    // } else if (order.payment_status === 'pending') {
                    //     PaymentStatusHtml = `<span class="badges bg-warning" style="text-transform: capitalize;">Pending</span>`;
                    // } else {
                    //     PaymentStatusHtml = `<span class="badges bg-lightyellow" style="text-transform: capitalize;">${order.payment_status || 'pending'}</span>`;
                    // }
                  let PaymentStatusHtml = '';

                    // ✅ EXTRA PAID FIRST (MOST IMPORTANT)
                    if (parseFloat(order.extra_paid) > 0) {
                        PaymentStatusHtml = `
                            <span class="badges bg-danger" style="text-transform: capitalize;">
                                Extra Paid
                            </span>`;
                    }

                    // ✅ COMPLETED (ONLY when NO extra)
                    else if (order.payment_status === 'completed') {
                        PaymentStatusHtml = `
                            <span class="badges bg-lightgreen" style="text-transform: capitalize;">
                                Completed
                            </span>`;
                    }

                    // ✅ PARTIALLY PAID
                    else if (order.payment_status === 'partially') {
                        PaymentStatusHtml = `
                            <span class="badges bg-info" style="text-transform: capitalize;">
                                Partially Paid
                            </span>`;
                    }

                    // ✅ PENDING
                    else {
                        PaymentStatusHtml = `
                            <span class="badges bg-warning" style="text-transform: capitalize;">
                                Pending
                            </span>`;
                    }


                    // Format payment method
                    let PaymentMethosdHtml = '';
                    if (order.payment_method === 'pending') {
                        PaymentMethosdHtml =
                            `<span class="badges bg-warning" style="text-transform: capitalize;">${order.payment_method || ''}</span>`;
                    } else {
                        PaymentMethosdHtml =
                            `<span class="badges bg-lightgreen" style="text-transform: capitalize;">${order.payment_method || 'pending'}</span>`;
                    }

                    // Format quotation status
                    let quotationStatusHtml = '';
                    if (order.quotation_status === 'quotation') {
                        quotationStatusHtml =
                            `<span class="badges bg-lightyellow" style="text-transform: capitalize;">Quotation</span>`;
                    } else if (order.quotation_status === 'home_quotation') {
                        quotationStatusHtml =
                            `<span class="badges bg-lightgreen" style="text-transform: capitalize;">Home Automation</span>`;
                    } else {
                        quotationStatusHtml =
                            `<span class="badges bg-lightgreen" style="text-transform: capitalize;">${order.quotation_status}</span>`;
                    }

                    // Format approved status
                    let approvedStatusHtml = '';
                    if (userRole === 'admin' || userRole === 'staff') {
                        const isCreatedByAdmin = order.creator && (order.creator.role === 'admin' || order
                            .creator.role === 'sub-admin');

                        if (isCreatedByAdmin) {
                            approvedStatusHtml =
                                '<span style="color: #999; display: block; text-align: center;">--</span>';
                        } else {
                            const approvedStatus = order.approved_status || 'pending';
                            let statusClass = '';
                            let statusText = '';
                            const isStatusFinal = approvedStatus === 'approved' || approvedStatus ===
                                'rejected';

                            if (approvedStatus === 'approved') {
                                statusClass = 'bg-lightgreen';
                                statusText = 'Approved';
                            } else if (approvedStatus === 'rejected') {
                                statusClass = 'bg-danger';
                                statusText = 'Rejected';
                            } else {
                                statusClass = 'bg-warning';
                                statusText = 'Pending';
                            }

                            if (userRole === 'admin' && !isStatusFinal) {
                                approvedStatusHtml =
                                    `<span class="badges ${statusClass} approved-status-clickable" style="text-transform: capitalize; cursor: pointer;" data-order-id="${order.id}" data-current-status="${approvedStatus}" title="Click to change status">${statusText}</span>`;
                            } else {
                                approvedStatusHtml =
                                    `<span class="badges ${statusClass}" style="text-transform: capitalize;" title="${isStatusFinal && userRole === 'admin' ? 'Status cannot be changed once approved or rejected' : ''}">${statusText}</span>`;
                            }
                        }
                    }

                    // Build table row array
                    let rowData = [
                        // Column 1: Order Number with collapsible details
                        `<div style="width: 100%;">
                            <div style="display: flex; align-items: center;">
                                <a href="/sales-details/${order.id}" style="text-decoration: none;">
                                    <span class="order-no truncated">${order.order_number || ''}</span>
                                </a>
                            </div>
                            <div class="mobile-customer-name d-lg-none">${order.user?.name || ''}</div>
                            
                            <!-- Collapsible Details (visible only on mobile) -->
                            <div class="collapse mt-2 d-lg-none" id="details-${order.id}">
                                <div class="collapse-details">
                                    <div class="detail-item">
                                        <span class="detail-label">Date:</span>
                                        <span class="detail-value">${order.created_date}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Customer:</span>
                                        <span class="detail-value">${order.user?.name || ''}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Quotation:</span>
                                        <span class="detail-value">${quotationStatusHtml}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Payment:</span>
                                        <span class="detail-value">${PaymentStatusHtml}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Delivery:</span>
                                        <span class="detail-value">${deliveryStatusHtml}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Method:</span>
                                        <span class="detail-value">${PaymentMethosdHtml}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Total:</span>
                                        <span class="detail-value">${displayAmount || '0.00'}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Biller:</span>
                                        <span class="detail-value">${order.biller || 'Admin'}</span>
                                    </div>
                                    
                                    <div class="mobile-action-container mt-3">
                                        <div class="dropdown">
                                            <button class="btn btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background: transparent; border: 1px solid #ccc; color: #092C4C; padding: 4px 12px; border-radius: 4px; font-weight: 500;">
                                                <i class="fas fa-ellipsis-v me-1"></i> Actions
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                ${actionBtns}
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>`,
                        order.created_date,
                        `<div style="word-wrap: break-word; word-break: break-word; white-space: normal; min-width: 150px; max-width: 250px; line-height: 1.4;">${order.user?.name || ''}</div>`,
                        quotationStatusHtml,
                        PaymentStatusHtml,
                        deliveryStatusHtml,
                        PaymentMethosdHtml
                    ];

                    // Add approved status column for admin and staff
                    if (userRole === 'admin' || userRole === 'staff') {
                        rowData.push(`<div class="text-center">${approvedStatusHtml}</div>`);
                    }

                    // Details toggle for mobile
                    let detailsToggle = `
                        <a href="#details-${order.id}" class="toggle-details" data-bs-toggle="collapse">
                            <i class="fas fa-plus-circle" style="color: #2f198a;"></i>
                        </a>
                    `;

                    // Add remaining columns
                    rowData.push(
                        `<span class="d-none hidden-total">${order.total_amount || 0}</span>` +
                        `<span class="d-none hidden-remaining">${order.remaining_amount || 0}</span>` +
                        (displayAmount || '0.00'),
                        order.biller || 'Admin',
                        `<div class="desktop-actions">
                            <div class="dropdown">
                                <button class="btn btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background: transparent; border: 1px solid #ccc; color: #092C4C; padding: 2px 8px; border-radius: 4px;">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" style="min-width: 150px;">
                                    ${actionBtns}
                                </ul>
                            </div>
                        </div>`,
                        detailsToggle
                    );

                    tableBody.push(rowData);
                });

                table.clear().rows.add(tableBody).draw();
                console.log("Orders rendered successfully");
            }

            // ============================
            // 4. HANDLE NO ORDERS
            // ============================
            function handleNoOrders() {
                table.clear().draw();
                const colspan = (userRole === 'admin' || userRole === 'staff') ? '11' : '10';
                $(".datanew tbody").html(`<tr><td colspan="${colspan}">No order found</td></tr>`);
                $('.filtered-total').text('₹0.00');
            }

            // ============================
            // 5. SETUP TABLE SCROLL
            // ============================
            function setupTableScroll() {
                const topScroll = document.querySelector('.table-scroll-top');
                const tableResponsive = document.querySelector('.table-responsive');
                const orderTable = document.getElementById('order-table');

                if (topScroll && tableResponsive && orderTable) {
                    const topInnerDiv = topScroll.querySelector('div');

                    if (topInnerDiv) {
                        topInnerDiv.style.width = orderTable.scrollWidth + 'px';

                        // Avoid duplicate listeners
                        topScroll.onscroll = () => {
                            tableResponsive.scrollLeft = topScroll.scrollLeft;
                        };
                        tableResponsive.onscroll = () => {
                            topScroll.scrollLeft = tableResponsive.scrollLeft;
                        };
                    }
                }
            }

            // ============================
            // 6. CALCULATE FILTERED TOTAL
            // ============================
            function calculateFilteredTotal() {
                let total = 0;
                let totalPending = 0;
                let totalPaid = 0;

                table.rows({
                    filter: 'applied'
                }).every(function() {
                    const row = this.data();
                    const totalHtml = row[row.length - 4] || ''; // Total column HTML
                    
                    const $temp = $('<div>').html(totalHtml);
                    const totalAmount = parseFloat($temp.find('.hidden-total').text()) || 0;
                    const remainingAmount = parseFloat($temp.find('.hidden-remaining').text()) || 0;
                    
                    total += totalAmount;
                    totalPending += remainingAmount;
                    totalPaid += (totalAmount - remainingAmount);
                });

                $('.filtered-total').text(`${currencySymbol}${total.toFixed(2)}`);
                $('.filtered-pending').text(`${currencySymbol}${totalPending.toFixed(2)}`);
                $('.filtered-paid').text(`${currencySymbol}${totalPaid.toFixed(2)}`);
            }

            // ============================
            // 7. CUSTOMER FILTER
            // ============================
            $('#filter-customer, #filter-customer-m').on('change', function() {
                fetchOrders();
            });

            // ============================
            // 8. MONTH/YEAR FILTER
            // ============================
            $("#filter-month, #filter-year, #filter-month-m, #filter-year-m").on("change", function() {
                fetchOrders();
            });

            // Recalculate total after table redraw
            table.on('draw', function() {
                calculateFilteredTotal();
            });

            // ============================
            // 9. DATE FILTER
            // ============================
            $('#filter-date, #filter-date-m').on('dp.change change', function() {
                fetchOrders();
            });

            $('#filter-financial-year, #filter-financial-year-m').on('change', function() {
                fetchOrders();
            });

            function fetchAllOrders() {
                fetchOrders();
            }

            // ============================
            // 10. PAYMENT MODAL HANDLERS
            // ============================
            $(document).on('click', '.make-payment-btn', function() {
                let jobCardId = $(this).data('id');
                let totalAmount = $(this).data('total-amount');
                let remainingAmount = $(this).data('remaining-amount');
                let method = $(this).data('method') || '';

                // Fill modal hidden inputs + text spans
                $('#paymentJobCardId').val(jobCardId);
                $('#emiTotal').text(parseFloat(totalAmount).toFixed(2));
                $('#remainingAmountDisplay').text(parseFloat(remainingAmount).toFixed(2));
                $('#remainingAmountHidden').val(remainingAmount);
                $('#paymentMethodHidden').val(method);

                // Reset payment method dropdown to default
                $('#paymentMethodSelect').val('');

                // Hide history box initially
                $('#paymentHistoryBox').addClass('d-none');
                $('#paymentHistoryList').html('');

                // Bind View History button
                $('#viewHistoryBtn').off('click').on('click', function() {
                    $.ajax({
                        url: '/api/sales/payment-history/' + jobCardId,
                        method: 'GET',
                        headers: {
                            "Authorization": "Bearer " + authToken,
                        },
                        success: function(response) {
                            const history = response.data;

                            if (!history || history.length === 0) {
                                $('#paymentHistoryList').html(
                                    '<li>No payment history found.</li>');
                            } else {
                                let historyHtml = '';
                                history.forEach(function(payment) {
                                    historyHtml += `
                                        <li class="mb-2">
                                            <strong>Amount:</strong> ₹${parseFloat(payment.payment_amount).toFixed(2)}<br>
                                            <strong>Date:</strong> ${payment.payment_date}<br>
                                            <strong>Method:</strong> ${payment.payment_method}<br>
                                            <strong>Payment Type:</strong> ${payment.payment_type ? payment.payment_type : 'N/A'}<br>
                                            ${payment.payment_type === 'emi' ? `<strong>EMI Months:</strong> ${payment.emi_month || 0}<br>` : ''}
                                        </li>
                                        <hr class="my-1"/>
                                    `;
                                });
                                $('#paymentHistoryList').html(historyHtml);
                            }

                            $('#paymentHistoryBox').removeClass('d-none');
                        },
                        error: function() {
                            $('#paymentHistoryList').html(
                                '<li class="text-danger">Failed to load payment history.</li>'
                            );
                            $('#paymentHistoryBox').removeClass('d-none');
                        }
                    });
                });

                // Close history
                $('#closeHistoryBtn').off('click').on('click', function() {
                    $('#paymentHistoryBox').addClass('d-none');
                });
            });

            // Payment method change handler
            $('#paymentMethodSelect').on('change', function() {
                let method = $(this).val();

                // Hide all optional sections first
                $('#cashOnlineTypeDiv, #fullyCashOnlineFields, #partialCashOnlineFields, #onlineTypeDiv, #paidTypeDiv, #upiAmountDiv, #partialPaidFields, #fullyPaidFields, #chequeTypeDiv, #fullyChequeFields, #partialChequeFields')
                    .addClass('d-none');

                if (method === 'cash') {
                    $('#paidTypeDiv').removeClass('d-none');
                } else if (method === 'online') {
                    $('#onlineTypeDiv').removeClass('d-none');
                } else if (method === 'cash_online') {
                    $('#cashOnlineTypeDiv').removeClass('d-none');
                } else if (method === 'cheque') {
                    $('#chequeTypeDiv').removeClass('d-none');
                }
            });

            // Paid Type Handler (Cash)
            $('#paidTypeSelect').on('change', function() {
                let type = $(this).val();
                let remaining = parseFloat($('#remainingAmountHidden').val()) || 0;

                $('#partialPaidFields, #fullyPaidFields').addClass('d-none');
                $('#partialPaidFields input, #fullyPaidFields input').prop('disabled', true);

                if (type === 'cash_partially') {
                    $('#partialPaidFields').removeClass('d-none');
                    $('#partialPaidFields input').prop('disabled', false);
                    $('#partialAmount').val('');
                    $('#pendingAmount').val(remaining.toFixed(2));
                    $('#cashAmount').val('').prop('readonly', false).prop('disabled', true);

                    $('#partialAmount').off('input').on('input', function() {
                        let entered = parseFloat($(this).val()) || 0;
                        let newPending = Math.max(remaining - entered, 0);
                        $('#pendingAmount').val(newPending.toFixed(2));
                    });
                } else if (type === 'cash_fully') {
                    $('#fullyPaidFields').removeClass('d-none');
                    $('#fullyPaidFields input').prop('disabled', false);
                    $('#cashAmount').val(remaining.toFixed(2)).prop('readonly', true);
                    $('#partialAmount, #pendingAmount').val('');
                    $('#partialPaidFields input').prop('disabled', true);
                }
            });

            // Online Type Handler
            $('#onlineTypeSelect').on('change', function() {
                let type = $(this).val();
                let remaining = parseFloat($('#remainingAmountHidden').val()) || 0;

                $('#upiAmountDiv, #partialPaidFields').addClass('d-none');
                $('#upiAmountDiv input, #partialPaidFields input').prop('disabled', true);

                if (type === 'online_partially') {
                    $('#partialPaidFields').removeClass('d-none');
                    $('#partialPaidFields input').prop('disabled', false);
                    $('#partialAmount').val('');
                    $('#pendingAmount').val(remaining.toFixed(2));
                    $('#upiAmountInput').val('').prop('readonly', false).prop('disabled', true);

                    $('#partialAmount').off('input').on('input', function() {
                        let entered = parseFloat($(this).val()) || 0;
                        let newPending = Math.max(remaining - entered, 0);
                        $('#pendingAmount').val(newPending.toFixed(2));
                    });
                } else if (type === 'online_fully') {
                    $('#upiAmountDiv').removeClass('d-none');
                    $('#upiAmountDiv input').prop('disabled', false);
                    $('#upiAmountInput').val(remaining.toFixed(2)).prop('readonly', true);
                    $('#partialAmount, #pendingAmount').val('');
                    $('#partialPaidFields input').prop('disabled', true);
                }
            });

            // Cash + Online Type Handler
            $('#cashOnlineTypeSelect').on('change', function() {
                let type = $(this).val();
                let remaining = parseFloat($('#remainingAmountHidden').val()) || 0;

                $('#fullyCashOnlineFields, #partialCashOnlineFields').addClass('d-none');
                $('#fullyCashOnlineFields input, #partialCashOnlineFields input').prop('disabled', true);

                if (type === 'cash_online_fully') {
                    $('#fullyCashOnlineFields').removeClass('d-none');
                    $('#fullyCashOnlineFields input').prop('disabled', false);
                    $('#cashOnlineFullAmount').val('');
                    $('#upiOnlineFullAmount').val(remaining.toFixed(2));

                    $('#cashOnlineFullAmount').off('input').on('input', function() {
                        let cash = parseFloat($(this).val()) || 0;
                        let online = Math.max(remaining - cash, 0);
                        $('#upiOnlineFullAmount').val(online.toFixed(2));
                    });

                    $('#partialCashOnlineFields input').prop('disabled', true);
                } else if (type === 'cash_online_partially') {
                    $('#partialCashOnlineFields').removeClass('d-none');
                    $('#partialCashOnlineFields input').prop('disabled', false);
                    $('#cashOnlinePartialAmount, #upiOnlinePartialAmount').val('');
                    $('#remainingCashOnlineAmount').val(remaining.toFixed(2));

                    $('#cashOnlinePartialAmount').off('input').on('input', function() {
                        let cash = parseFloat($(this).val()) || 0;
                        let newRemaining = Math.max(remaining - cash, 0);
                        $('#remainingCashOnlineAmount').val(newRemaining.toFixed(2));
                    });

                    $('#upiOnlinePartialAmount').off('input').on('input', function() {
                        let online = parseFloat($(this).val()) || 0;
                        let cash = parseFloat($('#cashOnlinePartialAmount').val()) || 0;
                        let newRemaining = Math.max(remaining - cash - online, 0);
                        $('#remainingCashOnlineAmount').val(newRemaining.toFixed(2));
                    });

                    $('#fullyCashOnlineFields input').prop('disabled', true);
                }
            });

            // Cheque Type Handler
            $('#chequeTypeSelect').on('change', function() {
                let type = $(this).val();
                let remaining = parseFloat($('#remainingAmountHidden').val()) || 0;

                $('#fullyChequeFields, #partialChequeFields').addClass('d-none');
                $('#fullyChequeFields input, #partialChequeFields input').prop('disabled', true);

                if (type === 'cheque_fully') {
                    $('#fullyChequeFields').removeClass('d-none');
                    $('#fullyChequeFields input').prop('disabled', false);
                    $('#chequeFullAmount').val(remaining.toFixed(2)).prop('readonly', true);
                    $('#chequePartialAmount, #chequePendingAmount').val('');
                    $('#partialChequeFields input').prop('disabled', true);
                } else if (type === 'cheque_partially') {
                    $('#partialChequeFields').removeClass('d-none');
                    $('#partialChequeFields input').prop('disabled', false);
                    $('#chequePartialAmount').val('');
                    $('#chequePendingAmount').val(remaining.toFixed(2));
                    $('#chequeFullAmount').val('').prop('readonly', false).prop('disabled', true);

                    $('#chequePartialAmount').off('input').on('input', function() {
                        let entered = parseFloat($(this).val()) || 0;
                        let newPending = Math.max(remaining - entered, 0);
                        $('#chequePendingAmount').val(newPending.toFixed(2));
                    });
                }
            });

            // ============================
            // 11. PAYMENT FORM SUBMIT
            // ============================
            $('#makePaymentForm').on('submit', function(e) {
                e.preventDefault();

                let isValid = true;
                $('.text-danger').text('');

                let paymentMethod = $('#paymentMethodSelect').val();
                let paidType = $('#paidTypeSelect').val();
                let onlineType = $('#onlineTypeSelect').val();
                let cashOnlineType = $('#cashOnlineTypeSelect').val();
                let chequeType = $('#chequeTypeSelect').val();

                if (!paymentMethod) {
                    isValid = false;
                    $('#paymentMethodError').text("Please select a payment method.");
                    return false;
                }

                // Cash Payment Validation
                if (paymentMethod === 'cash') {
                    if (!paidType) {
                        isValid = false;
                        $('#paidTypeError').text("Please select paid type.");
                        return false;
                    }

                    if (paidType === 'cash_partially') {
                        let partialAmount = parseFloat($('#partialAmount').val()) || 0;
                        let remainingAmount = parseFloat($('#remainingAmountHidden').val()) || 0;

                        if (!partialAmount || isNaN(partialAmount) || partialAmount <= 0) {
                            isValid = false;
                            $('#partialAmountError').text("Enter a valid positive partial cash amount.");
                            return false;
                        }

                        if (partialAmount > remainingAmount) {
                            isValid = false;
                            $('#partialAmountError').text(
                                "Partial cash amount cannot exceed remaining amount (" + remainingAmount
                                .toFixed(2) + ").");
                            return false;
                        }

                        if (partialAmount < 0) {
                            isValid = false;
                            $('#partialAmountError').text("Amount cannot be negative.");
                            return false;
                        }
                    } else {
                        let cashAmount = $('#cashAmount').val();
                        if (!cashAmount || parseFloat(cashAmount) <= 0) {
                            isValid = false;
                            $('#cashAmountError').text("Enter a valid cash amount.");
                            return false;
                        }
                    }
                }

                // Online Payment Validation
                if (paymentMethod === 'online') {
                    if (!onlineType) {
                        isValid = false;
                        $('#onlineTypeError').text("Please select online type.");
                        return false;
                    }

                    let onlineAmount = parseFloat($('#partialAmount').val()) || parseFloat($(
                        '#upiAmountInput').val()) || 0;
                    let remainingAmount = parseFloat($('#remainingAmountHidden').val()) || 0;

                    if (!onlineAmount || isNaN(onlineAmount) || onlineAmount <= 0) {
                        isValid = false;
                        if (onlineType === 'online_partially') {
                            $('#partialAmountError').text("Enter a valid positive online partial amount.");
                        } else {
                            $('#upiAmountError').text("Enter a valid positive online amount.");
                        }
                        return false;
                    }

                    if (onlineType === 'online_partially' && onlineAmount > remainingAmount) {
                        isValid = false;
                        $('#partialAmountError').text(
                            "Partial online amount cannot exceed remaining amount (" + remainingAmount
                            .toFixed(2) + ").");
                        return false;
                    }

                    if (onlineAmount < 0) {
                        isValid = false;
                        $('#partialAmountError').text("Amount cannot be negative.");
                        return false;
                    }
                }

                // Cash + Online Validation
                if (paymentMethod === 'cash_online') {
                    if (!cashOnlineType) {
                        isValid = false;
                        $('#cashOnlineTypeError').text("Please select Cash + Online type.");
                        return false;
                    }

                    if (cashOnlineType === 'cash_online_fully') {
                        let cashAmt = $('#cashOnlineFullAmount').val();
                        let onlineAmt = $('#upiOnlineFullAmount').val();

                        if (!cashAmt || parseFloat(cashAmt) <= 0 || !onlineAmt || parseFloat(onlineAmt) <=
                            0) {
                            isValid = false;
                            $('#cashOnlineFullAmountError').text("Enter a valid cash amount.");
                            $('#upiOnlineFullAmountError').text("Enter a valid online amount.");
                            return false;
                        }
                    }

                    if (cashOnlineType === 'cash_online_partially') {
                        let cashAmt = parseFloat($('#cashOnlinePartialAmount').val()) || 0;
                        let onlineAmt = parseFloat($('#upiOnlinePartialAmount').val()) || 0;
                        let rawPending = $('#remainingCashOnlineAmount').val() || "0";
                        rawPending = rawPending.replace(/[₹,]/g, '').trim();
                        let pendingAmt = parseFloat(rawPending) || 0;

                        if ((cashAmt <= 0 && onlineAmt <= 0)) {
                            isValid = false;
                            $('#cashOnlinePartialAmountError').text("Enter at least one valid amount.");
                            $('#upiOnlinePartialAmountError').text("Enter at least one valid amount.");
                            return false;
                        }

                        if (cashAmt < 0 || onlineAmt < 0) {
                            isValid = false;
                            $('#cashOnlinePartialAmountError').text("Negative amount not allowed.");
                            $('#upiOnlinePartialAmountError').text("Negative amount not allowed.");
                            return false;
                        }

                        let total = cashAmt + onlineAmt;
                        if (total > pendingAmt) {
                            isValid = false;
                            $('#cashOnlinePartialAmountError').text(
                                "Total payment cannot exceed pending amount (" + pendingAmt + ").");
                            $('#upiOnlinePartialAmountError').text(
                                "Total payment cannot exceed pending amount (" + pendingAmt + ").");
                            return false;
                        }
                    }
                }

                // Cheque Payment Validation
                if (paymentMethod === 'cheque') {
                    if (!chequeType) {
                        isValid = false;
                        $('#chequeTypeError').text("Please select cheque type.");
                        return false;
                    }

                    if (chequeType === 'cheque_fully') {
                        let chequeAmount = parseFloat($('#chequeFullAmount').val()) || 0;
                        let remainingAmount = parseFloat($('#remainingAmountHidden').val()) || 0;

                        if (!chequeAmount || isNaN(chequeAmount) || chequeAmount <= 0) {
                            isValid = false;
                            $('#chequeFullAmountError').text("Enter a valid cheque amount.");
                            return false;
                        }
                    } else if (chequeType === 'cheque_partially') {
                        let chequePartialAmount = parseFloat($('#chequePartialAmount').val()) || 0;
                        let remainingAmount = parseFloat($('#remainingAmountHidden').val()) || 0;

                        if (!chequePartialAmount || isNaN(chequePartialAmount) || chequePartialAmount <=
                            0) {
                            isValid = false;
                            $('#chequePartialAmountError').text(
                                "Enter a valid positive cheque partial amount.");
                            return false;
                        }

                        if (chequePartialAmount > remainingAmount) {
                            isValid = false;
                            $('#chequePartialAmountError').text(
                                "Cheque partial amount cannot exceed remaining amount (" +
                                remainingAmount.toFixed(2) + ").");
                            return false;
                        }

                        if (chequePartialAmount < 0) {
                            isValid = false;
                            $('#chequePartialAmountError').text("Amount cannot be negative.");
                            return false;
                        }
                    }
                }

                if (!isValid) {
                    return false;
                }

                // Set payment_type based on payment method
                let selectedPaymentType = '';
                if (paymentMethod === 'cash') {
                    selectedPaymentType = paidType;
                } else if (paymentMethod === 'online') {
                    selectedPaymentType = onlineType;
                } else if (paymentMethod === 'cash_online') {
                    selectedPaymentType = cashOnlineType;
                } else if (paymentMethod === 'cheque') {
                    selectedPaymentType = chequeType;
                } else if (paymentMethod === 'emi') {
                    selectedPaymentType = 'emi';
                } else {
                    selectedPaymentType = $('#paymentType').val();
                }

                $('#paymentMethodHidden').val(selectedPaymentType);

                let formElement = $(this)[0];
                let formData = new FormData(formElement);
                let submitButton = $(this).find('button[type="submit"]');
                submitButton.prop('disabled', true).text('Processing...');

                $.ajax({
                    url: "/api/sales/make-payment",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        "Authorization": "Bearer " + authToken
                    },
                    success: function(response) {
                        $('#makePaymentModal').modal('hide');
                        submitButton.prop('disabled', false).text('Submit Payment');
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: 'Payment submitted successfully.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        submitButton.prop('disabled', false).text('Submit Payment');

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            let errorMsg = '';
                            $.each(errors, function(key, value) {
                                errorMsg += value + '\n';
                            });
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: errorMsg
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong. Please try again.'
                            });
                        }
                    }
                });
            });

            // ============================
            // 12. DELETE ORDER HANDLER
            // ============================
            $(document).on('click', '.delete-order', function() {
                var orderId = $(this).data('id');
                var authToken = localStorage.getItem("authToken");

                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#2f198a",
                    cancelButtonColor: "#6c757d",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: 'api/delete/' + orderId,
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                                "Authorization": "Bearer " + authToken,
                            },
                            success: function(response) {
                                if (response.status === true) {
                                    Swal.fire({
                                        title: "Deleted!",
                                        text: response.message,
                                        icon: "success",
                                        confirmButtonColor: '#2f198a',
                                        confirmButtonText: 'OK'
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        title: "Error",
                                        text: response.error,
                                        icon: "error",
                                        confirmButtonColor: '#2f198a',
                                        confirmButtonText: 'OK'
                                    });
                                }
                            },
                            error: function(xhr) {
                                let errorMessage =
                                    "An error occurred while deleting the order";
                                if (xhr.responseJSON && xhr.responseJSON.error) {
                                    errorMessage = xhr.responseJSON.error;
                                }

                                Swal.fire({
                                    title: "Error",
                                    text: errorMessage,
                                    icon: "error",
                                    confirmButtonColor: '#2f198a',
                                    confirmButtonText: 'OK'
                                });
                            }
                        });
                    }
                });
            });

            // ============================
            // 13. EXPORT HANDLERS
            // ============================
            $('#exportPdf').click(function() {
                var authToken = localStorage.getItem("authToken");
                const isMobile = window.innerWidth < 768;
                let selectedYear = isMobile ? ($('#filter-year-m').val() || '') : ($('#filter-year').val() || '');
                let selectedMonth = isMobile ? ($('#filter-month-m').val() || '') : ($('#filter-month').val() || '');
                let selectedDate = isMobile ? ($('#filter-date-m').val() || '') : ($('#filter-date').val() || '');
                let selectedFinancialYear = isMobile ? ($('#filter-financial-year-m').val() || '') : ($('#filter-financial-year').val() || '');
                let selectedCustomerId = isMobile ? ($('#filter-customer-m').val() || '') : ($('#filter-customer').val() || '');
                const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");

                $.ajax({
                    url: `/api/pdf-orders`,
                    type: 'GET',
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    data: {
                        year: selectedYear,
                        month: selectedMonth,
                        date: selectedDate,
                        financial_year: selectedFinancialYear,
                        customerId: selectedCustomerId,
                        selectedSubAdminId: selectedSubAdminId,
                        type: 'pdf'
                    },
                    success: function(response) {
                        if (response.status && response.file_url) {
                            const link = document.createElement('a');
                            link.href = response.file_url;
                            link.download = response.file_name || 'sales_report.pdf';
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                        } else {
                            alert("Failed to generate PDF: " + response.message);
                        }
                    },
                    error: function(xhr) {
                        alert("PDF export failed: " + (xhr.responseJSON?.message ??
                            "Unknown error"));
                    }
                });
            });

            $('#exportAllChallan').click(function() {
                const isMobile = window.innerWidth < 768;
                let selectedYear = isMobile ? ($('#filter-year-m').val() || '') : ($('#filter-year').val() || '');
                let selectedMonth = isMobile ? ($('#filter-month-m').val() || '') : ($('#filter-month').val() || '');
                let selectedDate = isMobile ? ($('#filter-date-m').val() || '') : ($('#filter-date').val() || '');
                let selectedFinancialYear = isMobile ? ($('#filter-financial-year-m').val() || '') : ($('#filter-financial-year').val() || '');
                let selectedVendorId = isMobile ? ($('#filter-customer-m').val() || '') : ($('#filter-customer').val() || '');
                const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
                let authToken = localStorage.getItem("authToken");

                let url =
                    `/api/export-order?year=${selectedYear}&month=${selectedMonth}&date=${selectedDate}&financial_year=${encodeURIComponent(selectedFinancialYear)}&customerId=${selectedVendorId}&selectedSubAdminId=${selectedSubAdminId}`;

                $.ajax({
                    url: url,
                    method: "GET",
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    success: function(response) {
                        if (response.status && response.file_url) {
                            const link = document.createElement('a');
                            link.href = response.file_url;
                            link.download = response.file_name;
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                        } else {
                            alert("Export failed: " + (response.message || "Unknown error"));
                        }
                    },
                    error: function(xhr) {
                        console.error("Export failed:", xhr.responseText);
                        alert("Export failed. Please try again.");
                    }
                });
            });

            // ============================
            // 14. APPROVAL STATUS HANDLERS
            // ============================
            $(document).on('click', '.approved-status-clickable', function() {
                if (userRole !== 'admin') return;

                const orderId = $(this).data('order-id');
                const currentStatus = $(this).data('current-status');

                // Prevent changing status if already approved or rejected
                if (currentStatus === 'approved' || currentStatus === 'rejected') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Cannot Change Status',
                        text: 'Approval status cannot be changed once it is approved or rejected.',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                $('#approveOrderId').val(orderId);
                $('#approveStatusSelect').val(currentStatus);
                $('#approveRemarks').val('');
                $('#approveStatusModal').modal('show');
            });

            // Save approval status
            $('#saveApprovalStatus').on('click', function() {
                const orderId = $('#approveOrderId').val();
                const status = $('#approveStatusSelect').val();
                const remarks = $('#approveRemarks').val();

                if (!orderId) {
                    Swal.fire('Error', 'Order ID is missing', 'error');
                    return;
                }

                $.ajax({
                    url: '/api/orders/' + orderId + '/approve',
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        "Authorization": "Bearer " + localStorage.getItem("authToken")
                    },
                    data: {
                        approved_status: status,
                        remarks: remarks
                    },
                    success: function(response) {
                        if (response.status) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: 'Approval status updated successfully',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                $('#approveStatusModal').modal('hide');
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error', response.message || 'Failed to update status',
                                'error');
                        }
                    },
                    error: function(xhr) {
                        const errorMsg = xhr.responseJSON?.message ||
                            'Failed to update approval status';
                        Swal.fire('Error', errorMsg, 'error');
                    }
                });
            });

            // ============================
            // 15. QUOTATION TO SALES CONVERSION
            // ============================
            $(document).on('click', '.quotation', function() {
                let orderId = $(this).data('quotation-id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to convert this quotation to sales!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, convert it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "/order/quotation/" + orderId,
                            type: "POST",
                            data: {
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(response) {
                                Swal.fire(
                                    'Success!',
                                    response.message,
                                    'success'
                                ).then(() => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                const errorMsg = xhr.responseJSON?.message ||
                                    'Something went wrong.';
                                const safeHtml = $('<div>').text(errorMsg).html().replace(/\n/g, '<br>');
                                Swal.fire({
                                    title: 'Error!',
                                    html: safeHtml,
                                    icon: 'error'
                                });
                            }
                        });
                    }
                });
            });

            // ============================
            // 16. DELIVERY CHALLAN
            // ============================
            $(document).on('click', '.showDeliveryChallan', function(e) {
                e.preventDefault();
                const orderId = $(this).data('order-id');
                window.open(`/sales/delivery/challan/pdf/${orderId}`, '_blank');
            });

            // ============================
            // 17. PAYMENT HISTORY MODAL
            // ============================
            $(document).on('click', '.open-history', function() {
                var authToken = localStorage.getItem("authToken");
                const jobCardId = $(this).data('id');

                $('#globalPaymentHistoryList').html('<li class="list-group-item">Loading...</li>');

                $.ajax({
                    url: '/api/order/payment-history/' + jobCardId,
                    method: 'GET',
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    // success: function(response) {
                    //     const history = response.data || [];
                    //     if (history.length === 0) {
                    //         $('#globalPaymentHistoryList').html(
                    //             '<li class="list-group-item">No payment history found.</li>'
                    //         );
                    //     } else {
                    //         const items = history.map(p => `
                //             <li class="list-group-item d-flex justify-content-between align-items-center">
                //                 <span>Payment Date: ${(p.payment_date || p.created_at)}</span>
                //                 <span><strong>${parseFloat(p.payment_amount || 0).toFixed(2)}</strong> via ${p.payment_method || ''}</span>
                //             </li>
                //         `).join('');
                    //         $('#globalPaymentHistoryList').html(items);
                    //     }
                    //     const modal = new bootstrap.Modal(document.getElementById('paymentHistoryModal'));
                    //     modal.show();
                    // },
                    success: function(response) {

                        const history = response.data || [];
                        const summary = response.summary || {};

                        let html = '';

                        if (history.length === 0) {
                            html = '<li class="list-group-item">No payment history found.</li>';
                        } else {
                            html = history.map(p => `
            <li class="list-group-item d-flex justify-content-between">
                <span>${p.payment_date || p.created_at}</span>
                <span>
                    <strong>₹${parseFloat(p.payment_amount).toFixed(2)}</strong>
                    (${p.payment_method || ''})
                </span>
            </li>
        `).join('');
                        }

                        html += `
        <li class="list-group-item mt-2 bg-light">
            <strong>Order Total:</strong> ₹${parseFloat(summary.order_total).toFixed(2)}
        </li>
        <li class="list-group-item bg-light">
            <strong>Total Paid:</strong> ₹${parseFloat(summary.total_paid).toFixed(2)}
        </li>
    `;

                        if (summary.extra_paid > 0) {
                            html += `
            <li class="list-group-item bg-warning">
                <strong>Extra Paid:</strong>
                ₹${parseFloat(summary.extra_paid).toFixed(2)}
                <span class="text-danger">(Advance / Refund)</span>
            </li>
        `;
                        } else {
                            html += `
            <li class="list-group-item bg-light">
                <strong>Remaining:</strong>
                ₹${parseFloat(summary.remaining).toFixed(2)}
            </li>
        `;
                        }

                        $('#globalPaymentHistoryList').html(html);

                        new bootstrap.Modal(document.getElementById('paymentHistoryModal'))
                            .show();
                    },

                    error: function() {
                        $('#globalPaymentHistoryList').html(
                            '<li class="list-group-item text-danger">Failed to load payment history.</li>'
                        );
                        const modal = new bootstrap.Modal(document.getElementById(
                            'paymentHistoryModal'));
                        modal.show();
                    }
                });
            });

            // Helper function for date filtering (if needed)
            function renderOrdersByDate(data, selectedDate) {
                // Filter and render logic for date-based filtering
                // This would be similar to your existing renderOrders function but with date filtering
                console.log("Rendering orders by date:", selectedDate);
                renderOrders(data.filter(order => {
                    // Add your date filtering logic here
                    return true;
                }));
            }

            console.log("Sales list page initialized successfully");

            // Toggle details icon
            $(document).on('click', '.toggle-details', function() {
                let icon = $(this).find('i');
                if (icon.hasClass('fa-plus-circle')) {
                    icon.removeClass('fa-plus-circle')
                        .addClass('fa-minus-circle')
                        .css('color', 'red');
                } else {
                    icon.removeClass('fa-minus-circle')
                        .addClass('fa-plus-circle')
                        .css('color', '#2f198a');
                }
            });
        });
    </script>
@endpush
