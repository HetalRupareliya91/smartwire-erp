@extends('layout.app')

@section('title', 'Purchase List')

@section('content')
    <style>
        #DataTables_Table_0_info {
            float: left;
        }

        .table-scroll-top {
            display: none;
        }

        .input-groupicon.me-2.dateFilterclass {
            width: 105px !important;
        }

        @media screen and (max-width: 768px) {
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
                margin-right: 0 !important;
            }

            button.btn.btn-sm.btn-primary.me-3.make-payment-btn {
                color: white !important;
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
            table.datanew tbody td:nth-child(8) {
                display: none !important;
            }
        }

        /* Mobile: hide non-essential columns, show Details toggle */
        @media (max-width: 768px) {

            table.datanew thead th:nth-child(n+2),
            table.datanew tbody td:nth-child(n+2) {
                display: none !important;
            }

            /* Show only Invoice and Details columns on mobile */
            table.datanew thead th:first-child,
            table.datanew tbody td:first-child {
                display: table-cell !important;
            }

            table.datanew thead th.details-column,
            table.datanew tbody td:nth-child(8) {
                display: table-cell !important;
                text-align: center;
                vertical-align: top !important;
                padding-top: 15px !important;
                width: 50px;
            }

            .toggle-details i {
                font-size: 18px;
            }

            /* Style for invoice number wrapping */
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

            .invoice-no {
                display: inline-block !important;
                margin-left: 8px !important;
                font-size: 14px !important;
                word-break: break-word !important;
            }

            /* Limit to 2 lines with ellipsis */
            .invoice-no.truncated {
                display: -webkit-box !important;
                -webkit-line-clamp: 2 !important;
                -webkit-box-orient: vertical !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }

            .mobile-vendor-name {
                display: block !important;
                margin-left: 8px !important;
                margin-top: 2px !important;
                font-size: 12px !important;
                color: #8a8a8a !important;
                text-transform: capitalize !important;
                word-break: break-word !important;
                overflow-wrap: break-word !important;
                white-space: normal !important;
                line-height: 1.25 !important;
            }
        }

        /* Tablet specific fixes */
        @media screen and (width: 768px) {
            .table-responsive {
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch !important;
            }

            table.datanew thead th.details-column,
            table.datanew tbody td:nth-child(8) {
                display: table-cell !important;
                vertical-align: top !important;
                padding-top: 15px !important;
                width: 60px !important;
                min-width: 60px !important;
                max-width: 60px !important;
            }

            .toggle-details {
                display: inline-block !important;
                padding: 8px !important;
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
            /* padding: 15px; */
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
            /* border-top: 1px solid #dee2e6; */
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

        button.btn.btn-sm.btn-primary.make-payment-btn {
            color: white !important;
        }

        button.btn.open-history {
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
            display: flex;
            /* justify-content: flex-end; */
        }

        .mobile-actions .make-payment-btn {
            grid-column: span 3;
        }
        @media (max-width: 768px) {

        .vendor-name{
            word-break: break-word !important;
            overflow-wrap: break-word !important;
            white-space: normal !important;
            display:block !important;
            max-width:120px !important;
        }
        }

        /* Tablet range: show export buttons in header, hide from filter row */
        @media (min-width: 768px) and (max-width: 1280px) {
            .d-tablet-inline-flex {
                display: inline-flex !important;
                align-items: center;
                gap: 4px;
            }
            /* Hide the export buttons in the filter toolbar on tablets */
            .col-md-2.col-12.d-flex.justify-content-md-end.gap-2.mb-1 {
                display: none !important;
            }
        }

        /* Outside tablet range: keep header export buttons hidden */
        @media (max-width: 767px), (min-width: 1281px) {
            .d-tablet-inline-flex {
                display: none !important;
            }
        }

        /* Tablet filter section improvements (768px–1024px) */
        @media (min-width: 768px) and (max-width: 1024px) {
            .table-top > .row {
                flex-wrap: wrap !important;
            }

            /* 1. Search box */
            .table-top > .row > div:nth-child(1) {
                flex: 0 0 100% !important;
                max-width: 100% !important;
                margin-bottom: 8px !important;
            }

            /* 2. Totals display */
            .table-top > .row > div:nth-child(2) {
                flex: 0 0 100% !important;
                max-width: 100% !important;
                margin-bottom: 8px !important;
            }

            /* Totals inner row */
            .table-top > .row > div:nth-child(2) > .row {
                display: flex !important;
                flex-wrap: wrap !important;
                gap: 8px 0 !important;
            }
            .table-top > .row > div:nth-child(2) > .row > div:nth-child(1) {
                flex: 0 0 calc(50% - 4px) !important;
                max-width: calc(50% - 4px) !important;
                margin-right: 8px !important;
                padding: 0 !important;
            }
            .table-top > .row > div:nth-child(2) > .row > div:nth-child(2) {
                flex: 0 0 calc(50% - 4px) !important;
                max-width: calc(50% - 4px) !important;
                margin-right: 0 !important;
                padding: 0 !important;
            }
            .table-top > .row > div:nth-child(2) > .row > div:nth-child(3) {
                flex: 0 0 100% !important;
                max-width: 100% !important;
                margin-top: 0 !important;
                padding: 0 !important;
            }

            /* Make text match mobile styling for pending/paid boxes on tablet */
            .table-top > .row > div:nth-child(2) > .row .h-100 span.d-none.d-md-inline {
                display: none !important;
            }
            .table-top > .row > div:nth-child(2) > .row .h-100 span.d-inline.d-md-none {
                display: inline !important;
            }

            /* 3. Month filter */
            .table-top > .row > div:nth-child(3) {
                flex: 0 0 calc(50% - 4px) !important;
                max-width: calc(50% - 4px) !important;
                margin-right: 8px !important;
                margin-bottom: 8px !important;
            }

            /* 4. Year filter */
            .table-top > .row > div:nth-child(4) {
                flex: 0 0 calc(50% - 4px) !important;
                max-width: calc(50% - 4px) !important;
                margin-bottom: 8px !important;
            }

            /* 5. Date filter */
            .table-top > .row > div:nth-child(5) {
                flex: 0 0 100% !important;
                max-width: 100% !important;
                margin-bottom: 8px !important;
            }

            /* 6. Vendor filter */
            .table-top > .row > div:nth-child(6) {
                flex: 0 0 100% !important;
                max-width: 100% !important;
                margin-bottom: 8px !important;
            }

            /* Hide export buttons column (moved to header) */
            .table-top > .row > div:nth-child(7) {
                display: none !important;
            }

            /* Make all inputs/selects full width within their column */
            .table-top .form-control,
            .table-top .form-control-sm,
            .table-top select {
                width: 100% !important;
                min-width: 0 !important;
                font-size: 13px !important;
            }

            /* Total box styling */
            .table-top #filtered-total {
                font-size: 13px !important;
            }

            /* Search input alignment */
            .table-top .search-set {
                margin-right: 0 !important;
                width: 100% !important;
            }

            .table-top .search-input {
                width: 100% !important;
            }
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
        /* Z-Fold / Very small screens specific fixes */
        @media (max-width: 360px) {
            /* #exportAllChallan i, #exportPdf i {
                display: none !important;
            } */
            #exportAllChallan, #exportPdf, .page-btn .btn-added {
                padding: 5px 8px !important;
                font-size: 11px !important;
            }
            .page-btn {
                gap: 4px !important;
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
                <h4>Purchases List</h4>
                <!-- <h6>Manage your purchases</h6> -->
            </div>
            <div class="page-btn d-flex gap-2 align-items-center">
                @if (app('hasPermission')(3, 'add'))
                    <a href="{{ route('purchase.add') }}" class="btn btn-sm btn-added"><img
                            src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" alt="img" class="me-1">
                        Purchases</a>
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

                <div class="table-top mb-3">
                    <div class="row w-100 align-items-center">
                        <!-- Search -->
                        <div class="col-md-2 col-12 d-flex align-items-center mb-1 mb-md-0">
                            <div class="search-set w-100">
                                <div class="search-path"></div>
                                <div class="search-input d-flex align-items-center">
                                    <a class="btn btn-searchset">
                                        <img src="{{ env('ImagePath') . 'admin/assets/img/icons/search-white.svg' }}"
                                            alt="img">
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Totals Filter -->
                        <div class="col-md-auto col-12 mb-1 p-md-0">
                            @if (in_array(auth()->user()->role, ['admin', 'sub-admin']))
                                <div class="row w-100 m-0 align-items-center">
                                    <div class="col-6 col-md-auto p-0 pe-1 pe-md-0 me-md-2 mb-1 mb-md-0">
                                        <div style="color: #dc3545; border: 1px solid #dc3545; background-color: #fff8f8; border-radius: 5px; padding: 4px 8px; font-size: 13px; font-weight: bold; text-align: center; display: flex; align-items: center; justify-content: center; height: 32px;">
                                            <span class="d-none d-md-inline me-1">Total Pending:</span><span class="d-inline d-md-none">Pending:<br></span> <span id="filtered-pending">₹0.00</span>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-auto p-0 ps-1 ps-md-0 me-md-2 mb-1 mb-md-0">
                                        <div style="color: #28a745; border: 1px solid #28a745; background-color: #f8fff9; border-radius: 5px; padding: 4px 8px; font-size: 13px; font-weight: bold; text-align: center; display: flex; align-items: center; justify-content: center; height: 32px;">
                                            <span class="d-none d-md-inline me-1">Total Paid:</span><span class="d-inline d-md-none">Paid:<br></span> <span id="filtered-paid">₹0.00</span>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-auto p-0 mb-1 mb-md-0 me-md-2">
                                        <div style="color: #1b2850; border: 1px solid #0d1b3e; border-radius: 5px; padding: 4px 8px; font-size: 13px; font-weight: bold; text-align: center; display: flex; align-items: center; justify-content: center; height: 32px;">
                                            <span class="me-1">Total:</span> <span style="color: #2f198a" id="filtered-total">₹0.00</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>


                        <!-- Month Filter -->
                        <div class="col-md-2 col-6">
                            <div class="mb-1">
                                <!-- <label for="filter-month" class="form-label">Month</label> -->
                                <select id="filter-month" class="form-control form-control-sm">
                                    <option value="">-- Select Month --</option>
                                    <option value="01">January</option>
                                    <option value="02">February</option>
                                    <option value="03">March</option>
                                    <option value="04">April</option>
                                    <option value="05">May</option>
                                    <option value="06">June</option>
                                    <option value="07">July</option>
                                    <option value="08">August</option>
                                    <option value="09">September</option>
                                    <option value="10">October</option>
                                    <option value="11">November</option>
                                    <option value="12">December</option>
                                </select>
                            </div>
                        </div>

                        <!-- Year Filter -->
                        <div class="col-md-1 col-6">
                            <div class="mb-1">
                                <select id="filter-year" class="form-control form-control-sm">
                                    <option value="">-- Year --</option>
                                </select>
                            </div>
                        </div>

                        <!-- Date -->
                        <div class="col-md-1 col-12">
                            <div class="mb-1">
                                <input type="text" id="filter-date" placeholder="Date"
                                    class="datetimepicker form-control form-control-sm">
                            </div>
                        </div>
                        <div class="col-md-2 col-12">
                            <div class="mb-1">
                                <select id="filter-customer" class="form-control form-control-sm">
                                    <option value="">-- Select Vendor --</option>
                                </select>
                            </div>
                        </div>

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

                <!-- Orders Table -->
                <div class="table-scroll-top"
                    style="overflow-x: auto; overflow-y: hidden; height: 20px; margin-bottom: 5px;">
                    <div style="height: 1px;"></div> <!-- Adjust width to match your table width -->
                </div>

                <div class="table-responsive mt-3" style="overflow-x: auto;">
                    <table class="table datanew" id="order-table" style="max-width: 2000px;">
                        <thead>
                            <tr>
                                <th>Invoice Number</th>
                                <th>Date</th>
                                <th>Vendor Name</th>
                                <th>Grand Total</th>
                                <th>Purchase Status</th>
                                <th>Payment Status</th>
                                <th>Action</th>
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
                                    &times; <!-- This renders an “×” symbol -->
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

                        <!-- Cheque Type Dropdown -->
                        <div class="mb-3 d-none" id="chequeTypeDiv">
                            <label for="chequeTypeSelect" class="form-label">Select Cheque Type</label>
                            <select class="form-select" id="chequeTypeSelect" name="paid_type">
                                <option value="" selected disabled>Select</option>
                                <option value="cheque_fully">Cheque Fully</option>
                                <option value="cheque_partially">Cheque Partially</option>
                            </select>
                            <div class="text-danger" id="chequeTypeError"></div>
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













                        <!-- Cleaned Hidden Inputs (no duplicate name attributes) -->
                        <input type="hidden" id="paymentJobCardId" name="purchase_id">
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
        function formatDate(dateStr) {
            if (!dateStr) return 'N/A';
            const d = new Date(dateStr);
            const day = String(d.getDate()).padStart(2, '0');
            const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct",
                "Nov", "Dec"
            ];
            const month = months[d.getMonth()];
            const year = d.getFullYear();
            return `${day}-${month}-${year}`;
        }

        function badge(text, okClass, warnClass) {
            const positiveStatuses = ['paid', 'completed', 'delivered', 'success'];
            const isPositive = positiveStatuses.includes(String(text).toLowerCase());
            const cls = isPositive ? okClass : warnClass;
            return `<span class="badges ${cls}" style="text-transform:capitalize;">${text}</span>`;
        }

        function actionLinks(o, isMobile = false) {
            let buttons = '';

            // Show "Make Payment" button only if remaining amount > 0
            if (parseFloat(o.remaining_amount) > 0) {
                buttons += `
                            <li><a href="javascript:void(0);"
                                class="dropdown-item make-payment-btn d-flex align-items-center"
                                data-bs-toggle="modal"
                                data-bs-target="#makePaymentModal"
                                data-id="${o.id}"
                                data-amount="${parseFloat(o.remaining_amount).toFixed(2)}"
                                data-method="${o.payment_mode || ''}"
                                data-total-amount="${o.grand_total || 0}"
                                data-remaining-amount="${parseFloat(o.remaining_amount).toFixed(2)}">
                                <i class="fas fa-credit-card text-secondary" style="width: 24px; text-align: center; margin-right: 8px;"></i> Make Payment
                            </a></li>
                        `;
            }

            // Other actions
            buttons += `
                                    <li><a class="dropdown-item open-history d-flex align-items-center" href="javascript:void(0);" data-id="${o.id}">
                                                <i class="fas fa-history text-secondary" style="width: 24px; text-align: center; margin-right: 8px;"></i> History
                                            </a></li>
                                                                            <li><a class="dropdown-item d-flex align-items-center" href="/print-purchase/${o.id}">
                                                                                <i class="fas fa-file-alt text-secondary" style="width: 24px; text-align: center; margin-right: 8px;"></i> Invoice
                                                                            </a></li>`;

            @if (app('hasPermission')(3, 'edit'))
                buttons += `
                            <li><a class="dropdown-item d-flex align-items-center" href="/edit-purchase/${o.id}">
                                <i class="fas fa-edit text-secondary" style="width: 24px; text-align: center; margin-right: 8px;"></i> Edit
                            </a></li>`;
            @endif


            @if (app('hasPermission')(3, 'view'))
                buttons += `
                            <li><a class="dropdown-item d-flex align-items-center" href="javascript:void(0);" onclick="window.open('/purchase/invoice/pdf/' + ${o.id});">
                                <i class="fas fa-print text-secondary" style="width: 24px; text-align: center; margin-right: 8px;"></i> Print Invoice
                            </a></li>
                        `;
            @endif

            @if (app('hasPermission')(3, 'delete'))
                buttons += `
                            <li><a class="dropdown-item confirm-text delete-order d-flex align-items-center text-danger" data-id="${o.id}" href="javascript:void(0);">
                                <i class="fas fa-trash" style="width: 24px; text-align: center; margin-right: 8px;"></i> Delete
                            </a></li>
                        `;
            @endif

            let dropdownWrapper = `
                <div class="dropdown">
                    <button class="btn btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background: transparent; border: 1px solid #ccc; color: #092C4C; padding: 2px 8px; border-radius: 4px;">
                        <i class="fas fa-ellipsis-h"></i> ${isMobile ? 'Actions' : ''}
                    </button>
                    <ul class="dropdown-menu ${isMobile ? '' : 'dropdown-menu-end'}" style="${isMobile ? '' : 'min-width: 150px;'}">
                        ${buttons}
                    </ul>
                </div>
            `;

            if (isMobile) {
                return `<div class="mobile-action-container">
                    <div class="dropdown">
                        <button class="btn btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background: transparent; border: 1px solid #ccc; color: #092C4C; padding: 4px 12px; border-radius: 4px; font-weight: 500;">
                            <i class="fas fa-ellipsis-v me-1"></i> Actions
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            ${buttons}
                        </ul>
                    </div>
                </div>`;
            }
            return `<div class="desktop-actions">${dropdownWrapper}</div>`;
        }

        $(document).ready(function() {
            var table = $('.datanew').DataTable();
            let currentYear = new Date().getFullYear();
            for (let i = 0; i < 4; i++) {
                let year = currentYear - i;
                $("#filter-year").append(`<option value="${year}">${year}</option>`);
            }

            table.one('draw', function() {
                let customers = new Set();

                // Column index 3 → customer name
                table.column(2, {
                    search: 'applied'
                }).data().each(function(d) {
                    // If d is HTML, strip tags → just get text
                    let name = $('<div>').html(d).text().trim();
                    customers.add(name);
                });

                console.log(customers);

                // Populate dropdown
                let $filter = $("#filter-customer");
                $filter.empty().append('<option value="">-- Select Vendor --</option>');
                customers.forEach(function(name) {
                    $filter.append('<option value="' + name + '">' + name + '</option>');
                });
            });


            // ✅ On dropdown change → filter table
            $("#filter-customer").on("change", function() {
                let selectedCustomer = $(this).val();
                if (selectedCustomer) {
                    table.column(2) // column index for customer name
                        .search("^" + selectedCustomer + "$", true, false) // exact match
                        .draw();
                } else {
                    table.column(2).search("").draw(); // clear filter
                }
            });

            function calculateFilteredTotal(dt) {
                let total = 0;

                dt.rows({
                    search: 'applied'
                }).every(function() {
                    const row = this.data();
                    const amountText = row[3]; // column index of amount
                    const rawAmount = parseFloat(amountText.replace(/[^0-9.-]+/g, '')) || 0;
                    total += rawAmount;
                });

                const currencySymbol = "₹";
                const currencyPosition = "left";
                const formattedTotal = currencyPosition === 'right' ?
                    `${total.toFixed(2)}${currencySymbol}` :
                    `${currencySymbol}${total.toFixed(2)}`;

                $('#filtered-total').text(formattedTotal);
            }


            // Month short names
            const monthNames = {
                "01": "Jan",
                "02": "Feb",
                "03": "Mar",
                "04": "Apr",
                "05": "May",
                "06": "Jun",
                "07": "Jul",
                "08": "Aug",
                "09": "Sep",
                "10": "Oct",
                "11": "Nov",
                "12": "Dec"
            };

            // Apply month/year filter whenever dropdown changes
            $("#filter-month, #filter-year").on("change", function() {
                applyMonthYearFilter();
            });

            function applyMonthYearFilter() {
                const selectedMonth = $("#filter-month").val();
                const selectedYear = $("#filter-year").val();

                let regex = "";
                if (selectedMonth && selectedYear) {
                    regex = `${monthNames[selectedMonth]}.*${selectedYear}`;
                } else if (selectedMonth) {
                    regex = `${monthNames[selectedMonth]}`;
                } else if (selectedYear) {
                    regex = `${selectedYear}`;
                }

                console.log("Applied Filter Regex:", regex);

                // Use the DataTable instance
                const dt = $('#order-table').DataTable();
                dt.column(1).search(regex, true, false).draw();

                // Update total after filter
                calculateFilteredTotal(dt);
            }


            // Also recalc total on initial draw
            const dt = $('#order-table').DataTable();
            dt.on('draw', function() {
                calculateFilteredTotal(dt);
            });

            // alert("Purchase List Page Loaded");
            const authToken = localStorage.getItem("authToken");
            const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
            // console.log("Selected Sub Admin ID:", selectedSubAdminId);




            $(document).on('click', '.make-payment-btn', function() {
                let jobCardId = $(this).data('id');
                let totalAmount = $(this).data('total-amount');
                let remainingAmount = $(this).data('remaining-amount');
                let method = $(this).data('method') || '';
                let authToken = localStorage.getItem("authToken");

                // ✅ Fill modal hidden inputs + text spans
                $('#paymentJobCardId').val(jobCardId);
                $('#emiTotal').text(parseFloat(totalAmount).toFixed(2));
                $('#remainingAmountDisplay').text(parseFloat(remainingAmount).toFixed(2));
                $('#remainingAmountHidden').val(remainingAmount);
                $('#paymentMethodHidden').val(method);

                // ✅ Reset payment method dropdown to default
                $('#paymentMethodSelect').val('');

                // ✅ Hide history box initially
                $('#paymentHistoryBox').addClass('d-none');
                $('#paymentHistoryList').html('');

                // ✅ Bind View History button
                $('#viewHistoryBtn').off('click').on('click', function() {
                    $.ajax({
                        url: '/api/purchase/payment-history/' + jobCardId,
                        method: 'GET',
                        headers: {
                            "Authorization": "Bearer " + authToken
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
                                                                                <strong>Date:</strong> ${formatDate(payment.payment_date)}<br>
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

                // ✅ Close history
                $('#closeHistoryBtn').off('click').on('click', function() {
                    $('#paymentHistoryBox').addClass('d-none');
                });
            });

            $('#paymentMethodSelect').on('change', function() {
                let method = $(this).val();

                // Hide all optional sections first
                $('#cashOnlineTypeDiv, #fullyCashOnlineFields, #partialCashOnlineFields, #onlineTypeDiv, #paidTypeDiv, #upiAmountDiv, #partialPaidFields, #fullyPaidFields')
                    .addClass('d-none');

                if (method === 'cash') {
                    $('#paidTypeDiv').removeClass('d-none'); // Show paid type options

                } else if (method === 'online') {
                    $('#onlineTypeDiv').removeClass('d-none'); // Show online type dropdown

                } else if (method === 'cash_online') {
                    $('#cashOnlineTypeDiv').removeClass('d-none'); // Show Cash + Online type dropdown
                } else if (method === 'cheque') {
                    $('#chequeTypeDiv').removeClass('d-none'); // ✅ SHOW CHEQUE TYPE
                }
            });

            // ✅ Handle Paid Type (when Payment Method = Cash)
            // $('#paidTypeSelect').on('change', function() {
            //     let type = $(this).val();
            //     let remaining = parseFloat($('#remainingAmountHidden').val()) || 0;

            //     $('#partialPaidFields, #fullyPaidFields').addClass('d-none');

            //     if (type === 'cash_partially') {
            //         $('#partialPaidFields').removeClass('d-none');
            //         $('#partialAmount').val(''); // clear input
            //         $('#pendingAmount').val(remaining); // show full pending initially

            //         // When user types partial amount → auto update pending
            //         $('#partialAmount').off('input').on('input', function() {
            //             let entered = parseFloat($(this).val()) || 0;
            //             let newPending = Math.max(remaining - entered, 0);
            //             $('#pendingAmount').val(newPending.toFixed(2));
            //         });
            //     } else if (type === 'cash_fully') {
            //         $('#fullyPaidFields').removeClass('d-none');
            //         $('#cashAmount').val(remaining.toFixed(2)).prop('readonly', true);
            //     }
            // });
            $('#paidTypeSelect').on('change', function() {
                let type = $(this).val();
                let remaining = parseFloat($('#remainingAmountHidden').val()) || 0;

                // Hide both sections
                $('#partialPaidFields, #fullyPaidFields').addClass('d-none');

                // Disable all inputs first
                $('#partialPaidFields input, #fullyPaidFields input').prop('disabled', true);

                if (type === 'cash_partially') {
                    // Show partial fields
                    $('#partialPaidFields').removeClass('d-none');
                    $('#partialPaidFields input').prop('disabled', false);

                    // Clear & reset values
                    $('#partialAmount').val('');
                    $('#pendingAmount').val(remaining.toFixed(2));

                    // Remove any full cash amount
                    $('#cashAmount').val('').prop('readonly', false).prop('disabled', true);

                    // Live calculation for pending
                    $('#partialAmount').off('input').on('input', function() {
                        let entered = parseFloat($(this).val()) || 0;
                        let newPending = Math.max(remaining - entered, 0);
                        $('#pendingAmount').val(newPending.toFixed(2));
                    });

                } else if (type === 'cash_fully') {
                    // Show fully fields
                    $('#fullyPaidFields').removeClass('d-none');
                    $('#fullyPaidFields input').prop('disabled', false);

                    // Fill full amount & disable editing
                    $('#cashAmount').val(remaining.toFixed(2)).prop('readonly', true);

                    // Reset partial fields
                    $('#partialAmount, #pendingAmount').val('');
                    $('#partialPaidFields input').prop('disabled', true);
                }
            });


            // ✅ Handle Online Type (when Payment Method = Online)
            $('#onlineTypeSelect').on('change', function() {
                let type = $(this).val();
                let remaining = parseFloat($('#remainingAmountHidden').val()) || 0;

                // Hide both sections
                $('#upiAmountDiv, #partialPaidFields').addClass('d-none');
                // Disable all inputs first
                $('#upiAmountDiv input, #partialPaidFields input').prop('disabled', true);

                if (type === 'online_partially') {
                    // Show partial fields
                    $('#partialPaidFields').removeClass('d-none');
                    $('#partialPaidFields input').prop('disabled', false);

                    // Reset values
                    $('#partialAmount').val('');
                    $('#pendingAmount').val(remaining.toFixed(2));

                    // Clear and disable UPI field
                    $('#upiAmountInput').val('').prop('readonly', false).prop('disabled', true);

                    // Live pending update
                    $('#partialAmount').off('input').on('input', function() {
                        let entered = parseFloat($(this).val()) || 0;
                        let newPending = Math.max(remaining - entered, 0);
                        $('#pendingAmount').val(newPending.toFixed(2));
                    });

                } else if (type === 'online_fully') {
                    // Show fully online section
                    $('#upiAmountDiv').removeClass('d-none');
                    $('#upiAmountDiv input').prop('disabled', false);

                    // Fill with remaining and lock editing
                    $('#upiAmountInput').val(remaining.toFixed(2)).prop('readonly', true);

                    // Reset partial section
                    $('#partialAmount, #pendingAmount').val('');
                    $('#partialPaidFields input').prop('disabled', true);
                }
            });

            // ✅ Handle Cash + Online Type
            $('#cashOnlineTypeSelect').on('change', function() {
                let type = $(this).val();
                let remaining = parseFloat($('#remainingAmountHidden').val()) || 0;

                // Hide both sections
                $('#fullyCashOnlineFields, #partialCashOnlineFields').addClass('d-none');
                // Disable all inputs first
                $('#fullyCashOnlineFields input, #partialCashOnlineFields input').prop('disabled', true);

                if (type === 'cash_online_fully') {
                    // Show fully section
                    $('#fullyCashOnlineFields').removeClass('d-none');
                    $('#fullyCashOnlineFields input').prop('disabled', false);

                    // Reset values
                    $('#cashOnlineFullAmount').val('');
                    $('#upiOnlineFullAmount').val(remaining.toFixed(2));

                    // Live adjustment of online amount
                    $('#cashOnlineFullAmount').off('input').on('input', function() {
                        let cash = parseFloat($(this).val()) || 0;
                        let online = Math.max(remaining - cash, 0);
                        $('#upiOnlineFullAmount').val(online.toFixed(2));
                    });

                    // Disable partial fields
                    $('#partialCashOnlineFields input').prop('disabled', true);

                } else if (type === 'cash_online_partially') {
                    // Show partial section
                    $('#partialCashOnlineFields').removeClass('d-none');
                    $('#partialCashOnlineFields input').prop('disabled', false);

                    // Reset values
                    $('#cashOnlinePartialAmount, #upiOnlinePartialAmount').val('');
                    $('#remainingCashOnlineAmount').val(remaining.toFixed(2));

                    // Live update on cash input
                    $('#cashOnlinePartialAmount').off('input').on('input', function() {
                        let cash = parseFloat($(this).val()) || 0;
                        let newRemaining = Math.max(remaining - cash, 0);
                        $('#remainingCashOnlineAmount').val(newRemaining.toFixed(2));
                    });

                    // Live update on online input
                    $('#upiOnlinePartialAmount').off('input').on('input', function() {
                        let online = parseFloat($(this).val()) || 0;
                        let cash = parseFloat($('#cashOnlinePartialAmount').val()) || 0;
                        let newRemaining = Math.max(remaining - cash - online, 0);
                        $('#remainingCashOnlineAmount').val(newRemaining.toFixed(2));
                    });

                    // Disable fully fields
                    $('#fullyCashOnlineFields input').prop('disabled', true);
                }
            });
            $('#chequeTypeSelect').on('change', function() {
                let type = $(this).val();
                let remaining = parseFloat($('#remainingAmountHidden').val()) || 0;

                // Hide both first
                $('#partialPaidFields, #fullyPaidFields').addClass('d-none');
                $('#partialPaidFields input, #fullyPaidFields input').prop('disabled', true);

                if (type === 'cheque_partially') {
                    $('#partialPaidFields').removeClass('d-none');
                    $('#partialPaidFields input').prop('disabled', false);

                    $('#partialAmount').val('');
                    $('#pendingAmount').val(remaining.toFixed(2));

                    $('#partialAmount').off('input').on('input', function() {
                        let entered = parseFloat($(this).val()) || 0;
                        let newPending = Math.max(remaining - entered, 0);
                        $('#pendingAmount').val(newPending.toFixed(2));
                    });

                } else if (type === 'cheque_fully') {
                    $('#fullyPaidFields').removeClass('d-none');
                    $('#fullyPaidFields input').prop('disabled', false);

                    $('#cashAmount').val(remaining.toFixed(2)).prop('readonly', true);
                    $('#partialAmount, #pendingAmount').val('');
                }
            });

            $('#makePaymentForm').on('submit', function(e) {
                e.preventDefault();


                let isValid = true;


                // Clear all previous errors
                $('.text-danger').text('');

                // Get values
                let paymentMethod = $('#paymentMethodSelect').val();
                let paymentTypeemionly = $('#paymentType').val();
                let paidType = $('#paidTypeSelect').val();
                let onlineType = $('#onlineTypeSelect').val();
                let cashOnlineType = $('#cashOnlineTypeSelect').val();
                let pendingAmount = $('#pendingAmount').val();

                console.log(pendingAmount);
                console.log(onlineType);

                // return false;
                // EMI Validation



                // Payment Method validation


                if (!paymentMethod) {
                    isValid = false;
                    console.log("Validation failed: Payment method not selected");
                    $('#paymentMethodError').text("Please select a payment method.");
                    return false;
                } else {
                    console.log("Payment method selected:", paymentMethod);
                }


                // Cash Payment Validation
                if (paymentMethod === 'cash') {
                    console.log("Cash payment selected");

                    if (!paidType) {
                        isValid = false;
                        console.log("Validation failed: Paid type not selected");
                        $('#paidTypeError').text("Please select paid type.");
                        return false;
                    } else {
                        console.log("Paid type selected:", paidType);
                    }

                    // if (paidType === 'cash_partially') {
                    //     let partialAmount = $('#partialAmount').val();
                    //     console.log("Cash partially selected, amount:", partialAmount);
                    //     if (!partialAmount || parseFloat(partialAmount) <= 0) {
                    //         isValid = false;
                    //         console.log("Validation failed: Invalid partial cash amount");
                    //         $('#partialAmountError').text("Enter a valid partial cash amount.");
                    //         return false;
                    //     } else {
                    //         console.log("Partial cash amount valid");
                    //     }
                    // }
                    if (paidType === 'cash_partially') {
                        let partialAmount = parseFloat($('#partialAmount').val()) || 0;
                        let remainingAmount = parseFloat($('#remainingAmountHidden').val()) || 0;

                        console.log("Cash partially selected, entered amount:", partialAmount, "Remaining:",
                            remainingAmount);

                        if (!partialAmount || isNaN(partialAmount) || partialAmount <= 0) {
                            isValid = false;
                            $('#partialAmountError').text("Enter a valid positive partial cash amount.");
                            return false;
                        }

                        if (partialAmount > remainingAmount) {
                            isValid = false;
                            $('#partialAmountError').text(
                                "Partial cash amount cannot exceed remaining amount (" + remainingAmount
                                .toFixed(2) + ")."
                            );
                            return false;
                        }

                        if (partialAmount < 0) {
                            isValid = false;
                            $('#partialAmountError').text("Amount cannot be negative.");
                            return false;
                        }

                        console.log("Partial cash amount valid");
                    } else {
                        let cashAmount = $('#cashAmount').val();
                        console.log("Cash fully selected, amount:", cashAmount);
                        if (!cashAmount || parseFloat(cashAmount) <= 0) {
                            isValid = false;
                            console.log("Validation failed: Invalid full cash amount");
                            $('#cashAmountError').text("Enter a valid cash amount.");
                            return false;
                        } else {
                            console.log("Full cash amount valid");
                        }
                    }
                }

                // Online Payment Validation
                if (paymentMethod === 'online') {
                    console.log("Online payment selected");

                    if (!onlineType) {
                        isValid = false;
                        console.log("Validation failed: Online type not selected");
                        $('#onlineTypeError').text("Please select online type.");
                        return false;
                    } else {
                        console.log("Online type selected:", onlineType);
                    }

                    let onlineAmount = parseFloat($('#partialAmount').val()) || parseFloat($(
                        '#upiAmountInput').val()) || 0;
                    let remainingAmount = parseFloat($('#remainingAmountHidden').val()) || 0;

                    console.log("Online amount entered:", onlineAmount, "Remaining:", remainingAmount);

                    // ✅ Check 1: Must be a valid positive number
                    if (!onlineAmount || isNaN(onlineAmount) || onlineAmount <= 0) {
                        isValid = false;
                        if (onlineType === 'online_partially') {
                            console.log("Validation failed: Invalid partial online amount");
                            $('#partialAmountError').text("Enter a valid positive online partial amount.");
                        } else {
                            console.log("Validation failed: Invalid full online amount");
                            $('#upiAmountError').text("Enter a valid positive online amount.");
                        }
                        return false;
                    }

                    // ✅ Check 2: Cannot exceed remaining
                    if (onlineType === 'online_partially' && onlineAmount > remainingAmount) {
                        // console.log(onlineType);
                        isValid = false;
                        console.log("Validation failed: Partial online amount exceeds remaining");
                        $('#partialAmountError').text(
                            "Partial online amount cannot exceed remaining amount (" + remainingAmount
                            .toFixed(2) + ")."
                        );
                        return false;
                    }

                    // ✅ Check 3: Cannot be negative
                    if (onlineAmount < 0) {
                        isValid = false;
                        console.log("Validation failed: Negative online amount");
                        $('#partialAmountError').text("Amount cannot be negative.");
                        return false;
                    }

                    console.log("Online amount valid");
                }


                // Cash + Online Validation
                if (paymentMethod === 'cash_online') {
                    console.log("Cash + Online payment selected");

                    if (!cashOnlineType) {
                        isValid = false;
                        console.log("Validation failed: Cash + Online type not selected");
                        $('#cashOnlineTypeError').text("Please select Cash + Online type.");
                        return false;
                    } else {
                        console.log("Cash + Online type selected:", cashOnlineType);
                    }

                    if (cashOnlineType === 'cash_online_fully') {
                        let cashAmt = $('#cashOnlineFullAmount').val();
                        let onlineAmt = $('#upiOnlineFullAmount').val();
                        console.log("Cash+Online fully amounts:", cashAmt, onlineAmt);

                        if (!cashAmt || parseFloat(cashAmt) <= 0 || !onlineAmt || parseFloat(onlineAmt) <=
                            0) {
                            isValid = false;
                            console.log("Validation failed: Invalid fully cash + online amounts");
                            $('#cashOnlineFullAmountError').text("Enter a valid cash amount.");
                            $('#upiOnlineFullAmountError').text("Enter a valid online amount.");
                            return false;
                        } else {
                            console.log("Fully cash + online amounts valid");
                        }
                    }

                    if (cashOnlineType === 'cash_online_partially') {
                        let cashAmt = parseFloat($('#cashOnlinePartialAmount').val()) || 0;
                        let onlineAmt = parseFloat($('#upiOnlinePartialAmount').val()) || 0;

                        // Clean pending amount
                        let rawPending = $('#remainingCashOnlineAmount').val() || "0";
                        rawPending = rawPending.replace(/[₹,]/g, '').trim();
                        let pendingAmt = parseFloat(rawPending) || 0;

                        console.log("Cash+Online partially amounts:", cashAmt, onlineAmt, "Pending:",
                            pendingAmt);

                        // ✅ Check for invalid or negative input
                        if ((cashAmt <= 0 && onlineAmt <= 0)) {
                            isValid = false;
                            console.log("Validation failed: Invalid partially cash + online amounts");
                            $('#cashOnlinePartialAmountError').text("Enter at least one valid amount.");
                            $('#upiOnlinePartialAmountError').text("Enter at least one valid amount.");
                            return false;
                        }

                        if (cashAmt < 0 || onlineAmt < 0) {
                            isValid = false;
                            console.log("Validation failed: Negative amounts are not allowed");
                            $('#cashOnlinePartialAmountError').text("Negative amount not allowed.");
                            $('#upiOnlinePartialAmountError').text("Negative amount not allowed.");
                            return false;
                        }

                        // ✅ Total should not exceed pending amount
                        let total = cashAmt + onlineAmt;
                        console.log("Total payment:", total, "Pending amount:", pendingAmt);

                        if (total > pendingAmt) {
                            isValid = false;
                            console.log("Validation failed: Total exceeds pending amount");
                            $('#cashOnlinePartialAmountError').text(
                                "Total payment cannot exceed pending amount (" + pendingAmt + ").");
                            $('#upiOnlinePartialAmountError').text(
                                "Total payment cannot exceed pending amount (" + pendingAmt + ").");
                            return false;
                        }

                        console.log("Partially cash + online amounts valid");
                    }

                }

                if (paymentMethod === 'cheque') {

                    let chequeType = $('#chequeTypeSelect').val();
                    let remaining = parseFloat($('#remainingAmountHidden').val()) || 0;

                    if (!chequeType) {
                        $('#chequeTypeError').text('Please select cheque type.');
                        return false;
                    }

                    if (chequeType === 'cheque_partially') {
                        let amt = parseFloat($('#partialAmount').val()) || 0;

                        if (amt <= 0 || amt > remaining) {
                            $('#partialAmountError').text('Enter valid cheque amount.');
                            return false;
                        }
                    }
                }



                console.log('done pay');


                if (isValid) {
                    // this.submit(); // submit the form
                }
                let selectedPaymentType = $('#paymentType').val();
                $('#paymentMethodHidden').val(selectedPaymentType);

                if ($("#paymentMethodDiv").hasClass("d-none")) {
                    $("#newEmiHidden").prop("disabled", true).val("");
                }



                let formElement = $(this)[0];
                let formData = new FormData(formElement);

                let submitButton = $(this).find('button[type="submit"]');
                submitButton.prop('disabled', true).text('Processing...');
                if (paymentMethodSelect === 'emi') {
                    let emiTotal = $('#emiTotalCalculated').val();
                    formData.append('emi_paid_value', emiTotal);
                }

                if (selectedPaymentType === 'emi') {
                    let emi_val = $('#emiTotalCalculated').val();
                    formData.append('amount', emi_val);
                }

                $.ajax({
                    url: "{{ route('make-payment.purchase') }}",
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


            function loadPurchases() {
                const rawDate = $('#filter-date').val();
                const [day, month, year] = rawDate ? rawDate.split('-') : [null, null, null];
                const formattedDate = rawDate ? `${year}-${month}-${day}` : '';

                const filters = {
                    date: formattedDate,
                    selectedSubAdminId: selectedSubAdminId || null,
                    vendor_name: $('#filter_inputs input[placeholder="Enter Name"]').val().trim(),
                    reference_no: $('#filter_inputs input[placeholder="Enter Reference No"]').val()
                        .trim(),
                    status: $('#filter_inputs select').val()
                };

                $.ajax({
                    url: "/api/purchase_list",
                    type: "GET",
                    dataType: "json",
                    data: filters,
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    success: res => {
                        const rows = [];

                        if (res.success && Array.isArray(res.data)) {
                            const currencySymbol = res.currency_symbol || '₹';
                            const currencyPosition = res.currency_position || 'left';

                            res.data.forEach(o => {
                                const amount = parseFloat(o.grand_total || 0)
                                    .toFixed(2);
                                const formattedAmount = currencyPosition ===
                                    'right' ?
                                    `${amount}${currencySymbol}` :
                                    `${currencySymbol}${amount}`;

                                // Details toggle for mobile
                                let detailsToggle = `
                                        <a href="#details-${o.id}" class="toggle-details" data-bs-toggle="collapse">
                                            <i class="fas fa-plus-circle" style="color: #2f198a;"></i>
                                        </a>
                                    `;

                                let purchaseDate = formatDate(o.invoice_date || o
                                    .date || o.created_at);
                                let purchaseStatus = badge((o.purchase_status || o
                                        .status || ''), 'bg-lightgreen',
                                    'bg-lightyellow');
                                let paymentStatus = '';

                                // ✅ EXTRA PAID (HIGHEST PRIORITY)
                                if (parseFloat(o.extra_paid) > 0) {
                                    paymentStatus = `
        <span class="badges bg-danger">
            Extra Paid
        </span>`;
                                }

                                // ✅ COMPLETED (only if NO extra)
                                else if (o.payment_status === 'completed') {
                                    paymentStatus = `
        <span class="badges bg-lightgreen">
            Completed
        </span>`;
                                }

                                // ✅ PARTIALLY PAID
                                else if (o.payment_status === 'partially') {
                                    paymentStatus = `
        <span class="badges bg-info">
            Partially Paid
        </span>`;
                                }

                                // ✅ PENDING
                                else {
                                    paymentStatus = `
        <span class="badges bg-warning">
            Pending
        </span>`;
                                }

                                let desktopActions = actionLinks(o, false);
                                let mobileActions = actionLinks(o, true);

                                rows.push([
                                    // Column 1: Invoice Number with collapsible details
                                    `<div style="width: 100%;">
                                            <div style="display: flex; align-items: center;">
                                                <a href="/purchase-view/${o.id}" style="text-decoration: none;">
                                                    <span class="invoice-no truncated">${o.invoice_number || ''}</span>
                                                </a>
                                            </div>
                                            <span class="mobile-vendor-name d-lg-none">${o.vendor_name || ''}</span>
                                            
                                            <!-- Collapsible Details (visible only on mobile) -->
                                            <div class="collapse mt-2 d-lg-none" id="details-${o.id}">
                                                <div class="collapse-details">
                                                    <div class="detail-item">
                                                        <span class="detail-label">Date:</span>
                                                        <span class="detail-value">${purchaseDate}</span>
                                                    </div>
                                                    <div class="detail-item">
                                                        <span class="detail-label">Reference:</span>
                                                        <span class="detail-value">${o.reference_no || 'N/A'}</span>
                                                    </div>
                                                    <div class="detail-item">
                                                        <span class="detail-label">Vendor:</span>
                                                        <span class="detail-value vendor-name" style="text-transform:capitalize;">${o.vendor_name || ''}</span>
                                                    </div>
                                                    <div class="detail-item">
                                                        <span class="detail-label">Total:</span>
                                                        <span class="detail-value">${formattedAmount}</span>
                                                    </div>
                                                    <div class="detail-item">
                                                        <span class="detail-label">Purchase:</span>
                                                        <span class="detail-value">${purchaseStatus}</span>
                                                    </div>
                                                    <div class="detail-item">
                                                        <span class="detail-label">Payment:</span>
                                                        <span class="detail-value">${paymentStatus}</span>
                                                    </div>
                                                    
                                                    ${mobileActions}
                                                </div>
                                            </div>
                                        </div>`,
                                    purchaseDate,
                                    `<span style="text-transform:capitalize;">${o.vendor_name || ''}</span>`,
                                    `<span class="d-none hidden-total">${o.grand_total || 0}</span>` + 
                                    `<span class="d-none hidden-remaining">${o.remaining_amount || 0}</span>` + 
                                    formattedAmount,
                                    purchaseStatus,
                                    paymentStatus,
                                    desktopActions,
                                    detailsToggle
                                ]);
                            });

                            const $tbl = $('#order-table');

                            function updateTotal(dt) {
                                let total = 0;
                                let pending = 0;
                                let paid = 0;
                                dt.rows({
                                    filter: 'applied'
                                }).every(function() {
                                    const totalHtml = this.data()[3];
                                    const $temp = $('<div>').html(totalHtml);
                                    
                                    // Fallback to text parsing if span is missing
                                    let rawTotal = parseFloat($temp.find('.hidden-total').text());
                                    let rawRemaining = parseFloat($temp.find('.hidden-remaining').text());
                                    
                                    if (isNaN(rawTotal)) {
                                        rawTotal = parseFloat(totalHtml.replace(/[^0-9.-]+/g, '')) || 0;
                                    }
                                    if (isNaN(rawRemaining)) {
                                        rawRemaining = 0; // Default if not found
                                    }
                                    
                                    total += rawTotal;
                                    pending += rawRemaining;
                                    paid += (rawTotal - rawRemaining);
                                });

                                const formatMoney = (val) => currencyPosition === 'right' ?
                                    `${val.toFixed(2)}${currencySymbol}` :
                                    `${currencySymbol}${val.toFixed(2)}`;

                                $('#filtered-total').text(formatMoney(total));
                                $('#filtered-pending').text(formatMoney(pending));
                                $('#filtered-paid').text(formatMoney(paid));
                            }

                            if ($.fn.DataTable.isDataTable($tbl)) {
                                const dt = $tbl.DataTable();
                                dt.clear().rows.add(rows).draw();
                                dt.off('draw').on('draw', () => updateTotal(dt));
                                updateTotal(dt);
                            } else {
                                const dt = $tbl.DataTable({
                                    data: rows,
                                    responsive: false,
                                    autoWidth: false,
                                    pageLength: 10,
                                    ordering: true,
                                    searching: true,
                                    language: {
                                        searchPlaceholder: "Search purchases...",
                                        search: ""
                                    }
                                });
                                dt.on('draw', () => updateTotal(dt));
                                updateTotal(dt);
                            }

                            // Scroll sync
                            const topScroll = document.querySelector('.table-scroll-top');
                            const tableResponsive = document.querySelector(
                                '.table-responsive');
                            const table = document.getElementById('order-table');
                            topScroll.querySelector('div').style.width = table.scrollWidth +
                                'px';

                            topScroll.onscroll = () => {
                                tableResponsive.scrollLeft = topScroll.scrollLeft;
                            };
                            tableResponsive.onscroll = () => {
                                topScroll.scrollLeft = tableResponsive.scrollLeft;
                            };
                        }
                    },
                    error: xhr => console.error('purchase_list error:', xhr.responseText)
                });
            }

            // Init
            loadPurchases();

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

            $('#filter-date').on('dp.change', loadPurchases);
            $('.btn-filters').on('click', e => {
                e.preventDefault();
                loadPurchases();
            });
        });


        // Handle delete action
        $(document).on("click", ".delete-order", function() {
            let orderId = $(this).data("id");
            let authToken = localStorage.getItem("authToken");

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#2f198a", // Orange confirm button
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "/api/purchase_delete",
                        type: "POST",
                        data: {
                            id: orderId,
                            _token: "{{ csrf_token() }}"
                        },
                        headers: {
                            "Authorization": "Bearer " + authToken,
                        },
                        success: function(response) {
                            if (response.success || response.status) {
                                Swal.fire({
                                    title: "Deleted!",
                                    text: response.message,
                                    icon: "success",
                                    confirmButtonColor: "#2f198a"
                                }).then(() => {
                                    location
                                        .reload(); // ✅ Reload page after user clicks OK
                                });
                            } else {
                                // ❌ Show backend error if success = false
                                Swal.fire({
                                    title: "Error!",
                                    text: response.message,
                                    icon: "error",
                                    confirmButtonColor: "#2f198a"
                                });
                            }
                        },
                        error: function(xhr) {
                            // Try to show backend message from response JSON
                            let errorMessage = "Something went wrong. Try again.";
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }

                            Swal.fire({
                                title: "Error!",
                                text: errorMessage,
                                icon: "error",
                                confirmButtonColor: "#2f198a"
                            });

                            console.error(xhr.responseText); // For debugging
                        }
                    });
                }
            });
        });

        // Global history modal open
        $(document).on('click', '.open-history', function() {
            const jobCardId = $(this).data('id');
            let authToken = localStorage.getItem("authToken");
            
            $('#globalPaymentHistoryList').html('<li class="list-group-item">Loading...</li>');
            $.ajax({
                url: '/api/purchase/payment-history/' + jobCardId,
                method: 'GET',
                headers: {
                    "Authorization": "Bearer " + authToken
                },
                success: function(response) {

                    const history = response.data || [];
                    const summary = response.summary || {};
                    let html = '';

                    if (history.length === 0) {
                        html = `<li class="list-group-item">No payment history found.</li>`;
                    } else {
                        html = history.map(p => `
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>${formatDate(p.payment_date || p.created_at)}</span>
                <span>
                    <strong>₹${parseFloat(p.payment_amount).toFixed(2)}</strong>
                    (${p.payment_method || '-'})
                </span>
            </li>
        `).join('');
                    }

                    // 🔹 Summary section (same as sales)
                    html += `
        <li class="list-group-item mt-2 bg-light">
            <strong>Purchase Total:</strong>
            ₹${parseFloat(summary.order_total || 0).toFixed(2)}
        </li>

        <li class="list-group-item bg-light">
            <strong>Total Paid:</strong>
            ₹${parseFloat(summary.total_paid || 0).toFixed(2)}
        </li>
    `;

                    if (parseFloat(summary.extra_paid) > 0) {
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
                ₹${parseFloat(summary.remaining || 0).toFixed(2)}
            </li>
        `;
                    }

                    $('#globalPaymentHistoryList').html(html);

                    new bootstrap.Modal(
                        document.getElementById('paymentHistoryModal')
                    ).show();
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
        const topScroll = document.querySelector('.table-scroll-top');
        const tableResponsive = document.querySelector('.table-responsive');
        const table = document.getElementById('order-table');

        // Set top scrollbar inner div width to match table scroll width
        function updateTopScrollbarWidth() {
            const topInnerDiv = topScroll.querySelector('div');
            topInnerDiv.style.width = table.scrollWidth + 'px';
        }

        // Update on load and window resize
        window.addEventListener('load', updateTopScrollbarWidth);
        window.addEventListener('resize', updateTopScrollbarWidth);

        // Sync scrolling
        topScroll.addEventListener('scroll', function() {
            tableResponsive.scrollLeft = topScroll.scrollLeft;
        });
        tableResponsive.addEventListener('scroll', function() {
            topScroll.scrollLeft = tableResponsive.scrollLeft;
        });
        $('#exportAllChallan').click(function() {
            let selectedYear = $('#filter-year').val() || '';
            let selectedMonth = $('#filter-month').val() || '';
            let selectedDate = $('#filter-date').val() || '';
            let selectedVendorId = $('#filter-customer').val() || '';
            const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
            let authToken = localStorage.getItem("authToken");

            let url =
                `/api/export-purchase?year=${selectedYear}&month=${selectedMonth}&date=${selectedDate}&customer_id=${selectedVendorId}&selectedSubAdminId=${selectedSubAdminId}`;

            $.ajax({
                url: url,
                method: "GET",
                headers: {
                    "Authorization": "Bearer " + authToken
                },
                success: function(response) {
                    if (response.status && response.file_url) {
                        // Trigger download
                        const link = document.createElement('a');
                        link.href = response.file_url;
                        link.download = response.file_name; // optional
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

        $('#exportPdf').click(function() {
            let selectedYear = $('#filter-year').val() || '';
            let selectedMonth = $('#filter-month').val() || '';
            let selectedDate = $('#filter-date').val() || '';
            let selectedVendorId = $('#filter-customer').val() || '';
            const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
            let authToken = localStorage.getItem("authToken");

            $.ajax({
                url: `/api/export-purchase-pdf`,
                method: "GET",
                headers: {
                    "Authorization": "Bearer " + authToken
                },
                data: {
                    year: selectedYear,
                    month: selectedMonth,
                    date: selectedDate,
                    customer_id: selectedVendorId,
                    selectedSubAdminId: selectedSubAdminId
                },
                success: function(response) {
                    if (response.status && response.file_url) {
                        // Download the PDF
                        let link = document.createElement('a');
                        link.href = response.file_url;
                        link.download = response.file_name || 'Purchases.pdf';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    } else {
                        alert("PDF generation failed.");
                    }
                },
                error: function(xhr) {
                    console.error(xhr);
                    alert("Failed to generate PDF. Please try again.");
                }
            });
        });

        // Header export buttons (tablet view) delegate to the filter-row buttons
        $('#exportAllChallanHeader').on('click', function() {
            $('#exportAllChallan').trigger('click');
        });

        $('#exportPdfHeader').on('click', function() {
            $('#exportPdf').trigger('click');
        });
    </script>
@endpush
