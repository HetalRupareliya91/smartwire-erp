@extends('layout.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $role = auth()->user()->role ?? '';
        
        // Plan Expiration Check
        $userPlan = auth()->user()->plan_id ? \App\Models\Plan::find(auth()->user()->plan_id) : null;
        $showPlanWarning = false;
        $planDaysRemaining = 0;
        $planName = '';
        $planExpireDate = '';

        if ($userPlan && $userPlan->end_date) {
            $endDate = \Carbon\Carbon::parse($userPlan->end_date)->startOfDay();
            $now = now()->timezone('Asia/Kolkata')->startOfDay();
            
            if ($endDate->greaterThanOrEqualTo($now)) {
                $planDaysRemaining = (int) $now->diffInDays($endDate); 
                
                if ($planDaysRemaining <= 30) {
                    // Check if it has been shown in this login session
                    if (!session('plan_warning_shown_session')) {
                        $showPlanWarning = true;
                        session(['plan_warning_shown_session' => true]);
                    }
                    $planName = $userPlan->name ?? 'Basic';
                    $planExpireDate = $endDate->format('j F Y');
                }
            }
        }
    @endphp
    <style>
        .color_box {
            display: block;
            width: 100%;
            text-decoration: none;
            color: inherit;
        }

        /* New White Card Styles */
        .white-dash-card {
            background: #fff !important;
            border: 1px solid #e2e5e8;
            box-shadow: 0 0 10px hsla(0, 0%, 0%, 0.02);
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .white-dash-card .dash-counts h4 {
            color: #1f1f1f !important;
            font-weight: 700;
        }
        .white-dash-card .dash-counts h5 {
            color: #6c757d !important;
            font-size: 13px;
        }
        .white-dash-card .dash-imgs {
            border-radius: 50%;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .white-dash-card .dash-imgs svg {
            width: 20px !important;
            height: 20px !important;
        }

        @media screen and (min-width: 768px) and (max-width: 991.98px) {
            .tablet-summary-card {
                width: 33.333333%;
            }

            .tablet-summary-card .dash-widget {
                display: flex;
                align-items: center;
                height: 100%;
                margin-bottom: 18px;
                padding: 18px 16px;
            }

            .tablet-summary-card .dash-widgetcontent {
                margin-left: 14px;
                min-width: 0;
            }

            .tablet-summary-card .dash-widgetcontent h5 {
                font-size: 14px !important;
                line-height: 1.35;
            }

            .tablet-summary-card .dash-widgetcontent h6 {
                font-size: 11px !important;
                line-height: 1.35;
            }

            .tablet-stat-card {
                width: 50%;
            }

            .tablet-stat-card:nth-child(4),
            .tablet-stat-card:nth-child(5) {
                margin-top: 10px;
            }

            .tablet-stat-card .dash-count {
                min-height: 102px !important;
                margin: 0 0 18px !important;
                padding: 18px;
            }

            .tablet-stat-card .dash-count h4 {
                font-size: 18px !important;
            }

            .tablet-stat-card .dash-count h5 {
                font-size: 12px !important;
            }

            .dash-count .dash-imgs svg {
                width: 40px !important;
                height: 36px !important;
            }

            .dash-counts h5 {
                font-size: 12px !important;
            }
        }

        @media screen and (max-width: 767px) {

            .tablet-summary-card {
                display: flex;
                padding-left: 6px;
                padding-right: 6px;
            }

            .tablet-summary-card>a {
                display: flex;
                width: 100%;
            }

            .dash-widget {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: flex-start;
                width: 100%;
                /* min-height: 168px; */
                margin-bottom: 15px !important;
                text-align: center;
                padding: 12px 10px !important;
            }

            .col-4 {
                display: flex;
                justify-content: center;

            }

            .dash-widgetcontent {
                margin-left: 0 !important;
                width: 100% !important;
            }

            .dash-widgetcontent h5 {
                margin-top: .5rem !important;
                font-size: 13px !important;
                line-height: 1.35 !important;
                word-break: break-word;
            }

            .dash-widgetcontent h6 {
                font-size: 10px !important;
                line-height: 1.45 !important;
                margin-bottom: 0 !important;
            }

            .dash-count {
                min-height: 90px !important;
                margin: 0 0 15px !important;
                padding: 15px;
            }

            .dash-widgetimg {
                flex-shrink: 0;
            }

            .dash-counts h5 {
                font-size: 10.5px !important;
            }

            .dash-count .dash-imgs svg {
                width: 37px !important;
                height: 37px !important;
            }

            .dash-count h4 {
                font-size: 19px !important;
            }

            .table-responsive {
                font-size: 12px !important;
            }
        }
        .card .card-header {
    /* border-bottom: 0;
    background: 0 0; */
    padding: 10px !important;
        }
        
        /* Latest Sales & Purchases Redesign */
        .latest-card-wrapper {
            border: 1px solid #e2e5e8;
            border-radius: 8px;
            background: #fff;
            margin-bottom: 20px;
        }
        .latest-card-header {
            background-color: #2f198a;
            color: white;
            border-radius: 6px 6px 0 0;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .latest-card-header h4 {
            color: white;
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }
        .latest-card-header .btn-view-all {
            background-color: white;
            color: #2f198a;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 4px;
            text-decoration: none;
        }
        .latest-card-body {
            padding: 20px;
        }
        .dark-volume-card {
            background-color: #2c333f;
            color: white;
            border-radius: 8px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .dark-volume-card .volume-title {
            color: #f55a5a;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }
        .dark-volume-card .volume-amount {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }
        .dark-volume-card .icon-wrapper {
            background-color: #2f198a;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .dark-volume-card .icon-wrapper i, .dark-volume-card .icon-wrapper svg {
            color: white;
            font-size: 20px;
        }
        .stats-grid {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }
        .stat-box {
            flex: 1;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .stat-box.orange-border {
            border-color: #e2e5e8;
        }
        .stat-box .stat-title {
            color: #888;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        .stat-box .stat-value {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            margin: 0;
        }
        .stat-box .icon-wrapper {
            background-color: #fff4ec;
            color: #e67e22;
            border-radius: 6px;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .stat-box .icon-wrapper.green {
            background-color: #eaf9f0;
            color: #28c76f;
        }
        .stat-box .icon-wrapper.blue {
            background-color: #ebf2ff;
            color: #7367f0;
        }
        .progress-section {
            margin-bottom: 25px;
        }
        .progress-item {
            margin-bottom: 15px;
        }
        .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .progress-label .count-percent {
            font-weight: 700;
        }
        .progress-label.completed { color: #333; }
        .progress-label.completed .count-percent { color: #28c76f; }
        .progress-label.partial { color: #333; }
        .progress-label.partial .count-percent { color: #007bff; }
        .progress-label.pending { color: #333; }
        .progress-label.pending .count-percent { color: #e67e22; }
        .progress-bar-custom {
            height: 6px;
            border-radius: 3px;
            background-color: #eee;
            overflow: hidden;
        }
        .progress-bar-fill {
            height: 100%;
            border-radius: 3px;
        }
        .progress-bar-fill.completed { background-color: #28c76f; }
        .progress-bar-fill.partial { background-color: #007bff; }
        .progress-bar-fill.pending { background-color: #e67e22; }
        
        .latest-transaction {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .transaction-info .name {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
        }
        .transaction-info .details {
            font-size: 12px;
            color: #888;
        }
        .transaction-amount .amount {
            font-size: 15px;
            font-weight: 700;
            color: #333;
            text-align: right;
            margin-bottom: 4px;
        }
        .transaction-amount .status {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            text-align: right;
        }
        .transaction-amount .status.completed { color: #28c76f; }
        .transaction-amount .status.partial { color: #007bff; }
        .transaction-amount .status.pending { color: #e67e22; }
        .card-footer-note {
            font-size: 12px;
            color: #888;
            display: flex;
            align-items: center;
            gap: 8px;
            border-top: 1px solid #eee;
            padding-top: 12px;
        }
    </style>

    <div class="content">
        <div class="row">
            @if (in_array($role, ['inventory-manager', 'admin', 'sub-admin']))
                <div class="col-lg-4 col-sm-6 col-4 tablet-summary-card">
                    <a href="{{ route('purchase.lists') }}">
                        <div class="dash-widget">
                            <div class="dash-widgetimg">
                                <span><img src="{{ env('ImagePath') . 'admin/assets/img/icons/dash1.svg' }}"
                                        alt="img"></span>
                            </div>
                            <div class="dash-widgetcontent">
                                <h5>
                                    @if ($currencyPosition === 'left')
                                        {{ $currencySymbol }}
                                    @endif
                                    <span class="counters" data-count="{{ $totalPurchaseAmount }}">
                                        {{ number_format($totalPurchaseAmount, 2) }}
                                    </span>
                                    @if ($currencyPosition === 'right')
                                        {{ $currencySymbol }}
                                    @endif
                                </h5>
                                <h6>Total Purchase Amount</h6>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
            @if (in_array($role, ['inventory-manager', 'admin', 'sub-admin']))
                <div class="col-lg-4 col-sm-6 col-4 tablet-summary-card">
                    <a href="{{ route('sales.list') }}">
                        <div class="dash-widget dash1">
                            <div class="dash-widgetimg">
                                <span><img src="{{ env('ImagePath') . 'admin/assets/img/icons/dash2.svg' }}"
                                        alt="img"></span>
                            </div>
                            <div class="dash-widgetcontent">
                                <h5>
                                    @if ($currencyPosition === 'left')
                                        {{ $currencySymbol }}
                                    @endif
                                    <span class="counters" data-count="{{ $totalSalesAmount }}">
                                        {{ number_format($totalSalesAmount, 2) }}</span>
                                    @if ($currencyPosition === 'right')
                                        {{ $currencySymbol }}
                                    @endif
                                </h5>
                                <h6>Total Sales Amount</h6>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
            @if (in_array($role, ['inventory-manager', 'admin', 'sub-admin']))
                <div class="col-lg-4 col-sm-6 col-4 tablet-summary-card">
                    <a href="{{ route('expense.list') }}">
                        <div class="dash-widget dash2">
                            <div class="dash-widgetimg">
                                <span><img src="{{ env('ImagePath') . 'admin/assets/img/icons/dash3.svg' }}"
                                        alt="img"></span>
                            </div>
                            <div class="dash-widgetcontent">
                                <h5>
                                    @if ($currencyPosition === 'left')
                                        {{ $currencySymbol }}
                                    @endif
                                    <span class="counters"
                                        data-count="{{ $totalExpenseAmount }}">{{ number_format($totalExpenseAmount, 2) }}</span>
                                    @if ($currencyPosition === 'right')
                                        {{ $currencySymbol }}
                                    @endif
                                </h5>
                                <h6>Total Expense Amount</h6>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
            @if (in_array($role, ['sales-manager']))
                <div @class([
                    'col-lg-3 col-sm-6 col-6 d-flex tablet-stat-card' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex tablet-stat-card' => $role === 'sales-manager',
                ])>
                    <a href="{{ route('sales.list') }}" class="color_box box4">
                        <div class="dash-count das1">
                            <div class="dash-counts">
                                <h4>
                                    @if ($currencyPosition === 'left')
                                        {{ $currencySymbol }}
                                    @endif
                                    <span class="counters"
                                        data-count="{{ $totalSalesAmount }}">{{ number_format($totalSalesAmount, 2) }}</span>
                                    @if ($currencyPosition === 'right')
                                        {{ $currencySymbol }}
                                    @endif
                                </h4>
                                <h5>Total Sales Amount</h5>
                            </div>
                            <div class="dash-imgs">
                                <i data-feather="user-check"></i>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
            @if (in_array($role, ['purchase-manager']))
                <div @class([
                    'col-lg-3 col-sm-6 col-6 d-flex tablet-stat-card' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex tablet-stat-card' => $role === 'purchase-manager',
                ])>
                    <a href="{{ route('purchase.lists') }}" class="color_box box1">
                        <div class="dash-count das3">
                            <div class="dash-counts">
                                <h4>
                                    @if ($currencyPosition === 'left')
                                        {{ $currencySymbol }}
                                    @endif
                                    <span class="counters" data-count="{{ $totalPurchaseAmount }}">
                                        {{ number_format($totalPurchaseAmount, 2) }}
                                    </span>
                                    @if ($currencyPosition === 'right')
                                        {{ $currencySymbol }}
                                    @endif
                                </h4>
                                <h5>Total Purchase Amount</h5>
                            </div>
                            <div class="dash-imgs">
                                <i data-feather="file"></i>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
            @if (in_array($role, ['inventory-manager', 'sales-manager', 'admin', 'sub-admin']))
                <div @class([
                    'col-xl col-lg-4 col-sm-6 col-6 d-flex tablet-stat-card' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex tablet-stat-card' => $role === 'sales-manager',
                ])>
                    <a href="{{ route('sales.list') }}" class="color_box box1">
                        <div class="dash-count white-dash-card">
                            <div class="dash-counts">
                                <h4>{{ $salesInvoiceCount }}</h4>
                                <h5>Sales Invoice</h5>
                            </div>
                            <div class="dash-imgs" style="background-color: rgba(40, 199, 111, 0.12); color: #28c76f;">
                                <i data-feather="file"></i>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
            @if (in_array($role, ['inventory-manager', 'purchase-manager', 'admin', 'sub-admin']))
                <div @class([
                    'col-xl col-lg-4 col-sm-6 col-6 d-flex tablet-stat-card' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex tablet-stat-card' => $role === 'purchase-manager',
                ])>
                    <a href="{{ route('purchase.lists') }}" class="color_box box2">
                        <div class="dash-count white-dash-card">
                            <div class="dash-counts">
                                <h4>{{ $purchaseInvoiceCount }}</h4>
                                <h5>Purchase Invoice</h5>
                            </div>
                            <div class="dash-imgs" style="background-color: rgba(94, 88, 115, 0.12); color: #5e5873;">
                                <i data-feather="file-text"></i>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
            @if (in_array($role, ['inventory-manager', 'sales-manager', 'admin', 'sub-admin']))
                <div @class([
                    'col-xl col-lg-4 col-sm-6 col-6 d-flex tablet-stat-card' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex tablet-stat-card' => $role === 'sales-manager',
                ])>
                    <a href="{{ route('sales.list') }}" class="color_box box5">
                        <div class="dash-count white-dash-card">
                            <div class="dash-counts">
                                <h4>{{ $quotationCount ?? 0 }}</h4>
                                <h5>Total Quotations</h5>
                            </div>
                            <div class="dash-imgs" style="background-color: rgba(255, 159, 67, 0.12); color: #ff9f43;">
                                <i data-feather="file"></i>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
            @if (in_array($role, ['inventory-manager', 'sales-manager', 'admin', 'sub-admin']))
                <div @class([
                    'col-xl col-lg-4 col-sm-6 col-6 d-flex tablet-stat-card' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex tablet-stat-card' => $role === 'sales-manager',
                ])>
                    <a href="{{ route('customer.list') }}" class="color_box box3" >
                        <div class="dash-count white-dash-card">
                            <div class="dash-counts">
                                <h4>{{ $customerCount }}</h4>
                                <h5>Customers</h5>
                            </div>
                            <div class="dash-imgs" style="background-color: rgba(255, 159, 67, 0.12); color: #ff9f43;">
                                <i data-feather="users"></i>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
            @if (in_array($role, ['inventory-manager', 'purchase-manager', 'admin', 'sub-admin']))
                <div @class([
                    'col-xl col-lg-4 col-sm-6 col-6 d-flex tablet-stat-card' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex tablet-stat-card' => $role === 'purchase-manager',
                ])>
                    <a href="{{ route('vendor.list') }}" class="color_box box4">
                        <div class="dash-count white-dash-card">
                            <div class="dash-counts">
                                <h4>{{ $vendorCount }}</h4>
                                <h5>Vendors</h5>
                            </div>
                            <div class="dash-imgs" style="background-color: rgba(0, 207, 232, 0.12); color: #00cfe8;">
                                <i data-feather="user-check"></i>
                            </div>
                        </div>
                    </a>
                </div>
            @endif

        </div>


        @php
            use Carbon\Carbon;
            $currentYear = Carbon::now()->year;
            $previousYear = $currentYear - 1;
        @endphp

        <div class="row">
          

            @php
                $salesTotal = $salesCompletedCount + $salesPartiallyPaidCount + $salesPendingCount;
                $salesTotal = $salesTotal > 0 ? $salesTotal : 1;
                $salesCompletedPercent = round(($salesCompletedCount / $salesTotal) * 100);
                $salesPartiallyPaidPercent = round(($salesPartiallyPaidCount / $salesTotal) * 100);
                $salesPendingPercent = round(($salesPendingCount / $salesTotal) * 100);
                
                $purchaseTotal = $purchaseCompletedCount + $purchasePartiallyPaidCount + $purchasePendingCount;
                $purchaseTotal = $purchaseTotal > 0 ? $purchaseTotal : 1;
                $purchaseCompletedPercent = round(($purchaseCompletedCount / $purchaseTotal) * 100);
                $purchasePartiallyPaidPercent = round(($purchasePartiallyPaidCount / $purchaseTotal) * 100);
                $purchasePendingPercent = round(($purchasePendingCount / $purchaseTotal) * 100);
            @endphp

            @if (in_array($role, ['inventory-manager', 'sales-manager', 'admin', 'sub-admin']))
                <!-- Latest Sales -->
                <div class="col-md-6">
                    <div class="latest-card-wrapper">
                        <div class="latest-card-header">
                            <h4>Latest Sales</h4>
                            <a href="{{ route('sales.list') }}" class="btn-view-all">View All</a>
                        </div>
                        <div class="latest-card-body">
                            <div class="dark-volume-card">
                                <div>
                                    <div class="volume-title">Total Sales Volume</div>
                                    <div class="volume-amount">
                                        @if ($currencyPosition === 'left'){{ $currencySymbol }}@endif{{ number_format($totalSalesAmount, 2) }}@if ($currencyPosition === 'right'){{ $currencySymbol }}@endif
                                    </div>
                                </div>
                                <div class="icon-wrapper">
                                    <i data-feather="trending-up"></i>
                                </div>
                            </div>
                            
                            <div class="stats-grid">
                                <div class="stat-box">
                                    <div>
                                        <div class="stat-title">Total Orders</div>
                                        <div class="stat-value">{{ $salesInvoiceCount }}</div>
                                    </div>
                                    <div class="icon-wrapper">
                                        <i data-feather="box"></i>
                                    </div>
                                </div>
                                <div class="stat-box orange-border">
                                    <div>
                                        <div class="stat-title">This Month</div>
                                        <div class="stat-value">{{ $salesThisMonthCount }}</div>
                                    </div>
                                    <div class="icon-wrapper green">
                                        <i data-feather="calendar"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="progress-section">
                                <div class="progress-item">
                                    <div class="progress-label completed">
                                        <span>Completed</span>
                                        <span class="count-percent">{{ $salesCompletedCount }} ({{ $salesCompletedPercent }}%)</span>
                                    </div>
                                    <div class="progress-bar-custom">
                                        <div class="progress-bar-fill completed" style="width: {{ $salesCompletedPercent }}%"></div>
                                    </div>
                                </div>
                                <div class="progress-item">
                                    <div class="progress-label partial">
                                        <span>Partially Paid</span>
                                        <span class="count-percent">{{ $salesPartiallyPaidCount }} ({{ $salesPartiallyPaidPercent }}%)</span>
                                    </div>
                                    <div class="progress-bar-custom">
                                        <div class="progress-bar-fill partial" style="width: {{ $salesPartiallyPaidPercent }}%"></div>
                                    </div>
                                </div>
                                <div class="progress-item">
                                    <div class="progress-label pending">
                                        <span>Pending</span>
                                        <span class="count-percent">{{ $salesPendingCount }} ({{ $salesPendingPercent }}%)</span>
                                    </div>
                                    <div class="progress-bar-custom">
                                        <div class="progress-bar-fill pending" style="width: {{ $salesPendingPercent }}%"></div>
                                    </div>
                                </div>
                            </div>
                            
                            @if(count($latestSales) > 0)
                                @php $item = $latestSales[0]; @endphp
                                <div class="latest-transaction">
                                    <div class="transaction-info">
                                        <div class="name">{{ $item->customer_name ?? 'Walk-in Customer' }}</div>
                                        <div class="details">{{ $item->order_number ?? '' }} • {{ \Carbon\Carbon::parse($item->order_date)->format('d M, Y') }}</div>
                                    </div>
                                    <div class="transaction-amount">
                                        <div class="amount">
                                            @if ($currencyPosition === 'left'){{ $currencySymbol }}@endif{{ number_format($item->total_amount ?? 0, 2) }}@if ($currencyPosition === 'right'){{ $currencySymbol }}@endif
                                        </div>
                                        @php
                                            $statusClass = 'pending';
                                            $statusText = 'Pending';
                                            $s = strtolower($item->payment_status ?? '');
                                            if (in_array($s, ['completed', 'paid'])) {
                                                $statusClass = 'completed';
                                                $statusText = 'Completed';
                                            } elseif (in_array($s, ['partial', 'partially', 'partially paid'])) {
                                                $statusClass = 'partial';
                                                $statusText = 'Partially Paid';
                                            }
                                        @endphp
                                        <div class="status {{ $statusClass }}">{{ $statusText }}</div>
                                    </div>
                                </div>
                            @endif
                            
                            <div class="card-footer-note">
                                <i data-feather="info" style="width: 14px; height: 14px;"></i>
                                Overview is based on all visible sales and their statuses.
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if (in_array($role, ['inventory-manager', 'purchase-manager', 'admin', 'sub-admin']))
                <!-- Latest Purchases -->
                <div class="col-md-6">
                    <div class="latest-card-wrapper" style="border-color: #fff; border: 1px solid #e2e5e8; box-shadow: 0 0 10px rgba(0,0,0,0.02);">
                        <div class="latest-card-header" style="background-color: #2f198a;">
                            <h4>Latest Purchases</h4>
                            <a href="{{ route('purchase.lists') }}" class="btn-view-all">View All</a>
                        </div>
                        <div class="latest-card-body">
                            <div class="dark-volume-card">
                                <div>
                                    <div class="volume-title">Total Purchase Volume</div>
                                    <div class="volume-amount">
                                        @if ($currencyPosition === 'left'){{ $currencySymbol }}@endif{{ number_format($totalPurchaseAmount, 2) }}@if ($currencyPosition === 'right'){{ $currencySymbol }}@endif
                                    </div>
                                </div>
                                <div class="icon-wrapper">
                                    <i data-feather="shopping-cart"></i>
                                </div>
                            </div>
                            
                            <div class="stats-grid">
                                <div class="stat-box orange-border">
                                    <div>
                                        <div class="stat-title">Total Purchases</div>
                                        <div class="stat-value">{{ $purchaseInvoiceCount }}</div>
                                    </div>
                                    <div class="icon-wrapper">
                                        <i data-feather="package"></i>
                                    </div>
                                </div>
                                <div class="stat-box">
                                    <div>
                                        <div class="stat-title">This Month</div>
                                        <div class="stat-value">{{ $purchaseThisMonthCount }}</div>
                                    </div>
                                    <div class="icon-wrapper blue">
                                        <i data-feather="calendar"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="progress-section">
                                <div class="progress-item">
                                    <div class="progress-label completed">
                                        <span>Completed</span>
                                        <span class="count-percent">{{ $purchaseCompletedCount }} ({{ $purchaseCompletedPercent }}%)</span>
                                    </div>
                                    <div class="progress-bar-custom">
                                        <div class="progress-bar-fill completed" style="width: {{ $purchaseCompletedPercent }}%"></div>
                                    </div>
                                </div>
                                <div class="progress-item">
                                    <div class="progress-label partial">
                                        <span>Partially Paid</span>
                                        <span class="count-percent">{{ $purchasePartiallyPaidCount }} ({{ $purchasePartiallyPaidPercent }}%)</span>
                                    </div>
                                    <div class="progress-bar-custom">
                                        <div class="progress-bar-fill partial" style="width: {{ $purchasePartiallyPaidPercent }}%"></div>
                                    </div>
                                </div>
                                <div class="progress-item">
                                    <div class="progress-label pending">
                                        <span>Pending</span>
                                        <span class="count-percent">{{ $purchasePendingCount }} ({{ $purchasePendingPercent }}%)</span>
                                    </div>
                                    <div class="progress-bar-custom">
                                        <div class="progress-bar-fill pending" style="width: {{ $purchasePendingPercent }}%"></div>
                                    </div>
                                </div>
                            </div>
                            
                            @if(count($latestPurchases) > 0)
                                @php $item = $latestPurchases[0]; @endphp
                                <div class="latest-transaction">
                                    <div class="transaction-info">
                                        <div class="name">{{ $item->vendor_name ?? 'N/A' }}</div>
                                        <div class="details">{{ $item->invoice_number }} • {{ \Carbon\Carbon::parse($item->purchase_date)->format('d M, Y') }}</div>
                                    </div>
                                    <div class="transaction-amount">
                                        <div class="amount">
                                            @if ($currencyPosition === 'left'){{ $currencySymbol }}@endif{{ number_format($item->grand_total ?? 0, 2) }}@if ($currencyPosition === 'right'){{ $currencySymbol }}@endif
                                        </div>
                                        @php
                                            $statusClass = 'pending';
                                            $statusText = 'Pending';
                                            $s = strtolower($item->payment_status ?? '');
                                            if (in_array($s, ['paid', 'completed'])) {
                                                $statusClass = 'completed';
                                                $statusText = 'Completed';
                                            } elseif (in_array($s, ['partial', 'partially', 'partially paid'])) {
                                                $statusClass = 'partial';
                                                $statusText = 'Partially Paid';
                                            }
                                        @endphp
                                        <div class="status {{ $statusClass }}">{{ $statusText }}</div>
                                    </div>
                                </div>
                            @endif
                            
                            <div class="card-footer-note">
                                <i data-feather="info" style="width: 14px; height: 14px;"></i>
                                Overview is based on all visible purchases and their statuses.
                            </div>
                        </div>
                    </div>
                </div>
            @endif

              @if (in_array($role, ['inventory-manager', 'sales-manager', 'admin', 'sub-admin']))
                <div class="col-lg-6 col-sm-12 col-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #2f198a; color: white; border-radius: 6px 6px 0 0;">
                            <div class="card-title mb-0 text-white">Sales</div>
                            <div>
                                <select class="form-select form-select-sm" id="salesYearSelect" style="width: auto;">
                                    <option value="month">This month ({{ date('F') }})</option>
                                    <option value="{{ $previousYear }}">Previous year ({{ $previousYear }})</option>
                                    <option value="{{ $currentYear }}" selected>This year ({{ $currentYear }})</option>
                                </select>
                            </div>
                        </div>
                        <div class="card-body chart-set">
                            <div class="h-250" style="width: 100%;" id="saleschart"></div>
                        </div>
                    </div>
                </div>
            @endif
            @if (in_array($role, ['inventory-manager', 'purchase-manager', 'admin', 'sub-admin']))
                <div class="col-lg-6 col-sm-12 col-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #2f198a; color: white; border-radius: 6px 6px 0 0;">
                            <div class="card-title mb-0 text-white">Purchases</div>
                            <div>
                                <select class="form-select form-select-sm" id="purchaseYearSelect" style="width: auto;">
                                    <option value="month">This month ({{ date('F') }})</option>
                                    <option value="{{ $previousYear }}">Previous year ({{ $previousYear }})</option>
                                    <option value="{{ $currentYear }}" selected>This year ({{ $currentYear }})</option>
                                </select>
                            </div>
                        </div>
                        <div class="card-body chart-set">
                            <div class="h-250" style="width: 100%;" id="purchasechart"></div>
                        </div>
                    </div>
                </div>
            @endif

        </div>

        <div class="row mt-4">
            @if (in_array($role, ['inventory-manager', 'sales-manager', 'admin', 'sub-admin']))
                <div class="col-lg-6 col-sm-12 col-12 d-flex">
                    <div class="card flex-fill" style="border: 1px solid #e2e5e8; box-shadow: 0 0 10px rgba(0,0,0,0.02); border-radius: 8px;">
                        <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #2f198a; color: white; border-radius: 8px 8px 0 0; padding: 10px 20px !important;">
                            <h5 class="card-title mb-0 text-white" style="font-size: 16px;">Recent Sales</h5>
                            <a href="{{ route('sales.list') }}" class="btn btn-sm" style="background-color: white; color: #2f198a; font-weight: 600; padding: 1px 12px; border-radius: 4px;">View All</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" style="font-size: 13px;">
                                    <thead style="background-color: #f8f9fa;">
                                        <tr>
                                            <th style="font-weight: 600; padding: 15px 20px; border-bottom: 1px solid #f1f1f1;">Order ID</th>
                                            <th style="font-weight: 600; padding: 15px 20px; border-bottom: 1px solid #f1f1f1;">Customer Name</th>
                                            <th style="font-weight: 600; padding: 15px 20px; border-bottom: 1px solid #f1f1f1;">Grand Total</th>
                                            <th style="font-weight: 600; padding: 15px 20px; border-bottom: 1px solid #f1f1f1;">Sale Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($latestSales as $sale)
                                        <tr>
                                            <td style="padding: 15px 20px; border-bottom: 1px solid #f1f1f1; color: #555;">{{ $sale->order_number }}</td>
                                            <td style="padding: 15px 20px; border-bottom: 1px solid #f1f1f1; font-weight: 500;">{{ $sale->customer_name ?? 'Walk-in Customer' }}</td>
                                            <td style="padding: 15px 20px; border-bottom: 1px solid #f1f1f1; font-weight: 600;">@if ($currencyPosition === 'left'){{ $currencySymbol }}@endif{{ number_format($sale->total_amount ?? 0, 2) }}@if ($currencyPosition === 'right'){{ $currencySymbol }}@endif</td>
                                            <td style="padding: 15px 20px; border-bottom: 1px solid #f1f1f1; color: #777;">{{ \Carbon\Carbon::parse($sale->order_date)->format('d F Y') }}</td>
                                        </tr>
                                        @endforeach
                                        @if(count($latestSales) == 0)
                                        <tr>
                                            <td colspan="4" class="text-center" style="padding: 20px; color: #888;">No recent sales found</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (in_array($role, ['inventory-manager', 'purchase-manager', 'admin', 'sub-admin']))
                <div class="col-lg-6 col-sm-12 col-12 d-flex">
                    <div class="card flex-fill" style="border: 1px solid #e2e5e8; box-shadow: 0 0 10px rgba(0,0,0,0.02); border-radius: 8px;">
                        <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #2f198a; color: white; border-radius: 8px 8px 0 0; padding: 10px 20px !important;">
                            <h5 class="card-title mb-0 text-white" style="font-size: 16px;">Recent Purchases</h5>
                            <a href="{{ route('purchase.lists') }}" class="btn btn-sm" style="background-color: white; color: #2f198a; font-weight: 600; padding: 1px 12px; border-radius: 4px;">View All</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" style="font-size: 13px;">
                                    <thead style="background-color: #f8f9fa;">
                                        <tr>
                                            <th style="font-weight: 600; padding: 15px 20px; border-bottom: 1px solid #f1f1f1;">Bill No</th>
                                            <th style="font-weight: 600; padding: 15px 20px; border-bottom: 1px solid #f1f1f1;">Vendor Name</th>
                                            <th style="font-weight: 600; padding: 15px 20px; border-bottom: 1px solid #f1f1f1;">Grand Total</th>
                                            <th style="font-weight: 600; padding: 15px 20px; border-bottom: 1px solid #f1f1f1;">Purchase Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($latestPurchases as $purchase)
                                        <tr>
                                            <td style="padding: 15px 20px; border-bottom: 1px solid #f1f1f1; color: #555;">{{ $purchase->invoice_number }}</td>
                                            <td style="padding: 15px 20px; border-bottom: 1px solid #f1f1f1; font-weight: 500;">{{ $purchase->vendor_name ?? 'N/A' }}</td>
                                            <td style="padding: 15px 20px; border-bottom: 1px solid #f1f1f1; font-weight: 600;">@if ($currencyPosition === 'left'){{ $currencySymbol }}@endif{{ number_format($purchase->grand_total ?? 0, 2) }}@if ($currencyPosition === 'right'){{ $currencySymbol }}@endif</td>
                                            <td style="padding: 15px 20px; border-bottom: 1px solid #f1f1f1; color: #777;">{{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d F Y') }}</td>
                                        </tr>
                                        @endforeach
                                        @if(count($latestPurchases) == 0)
                                        <tr>
                                            <td colspan="4" class="text-center" style="padding: 20px; color: #888;">No recent purchases found</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @if(isset($showPlanWarning) && $showPlanWarning)
    <!-- Plan Expiration Warning Modal -->
    <div class="modal fade" id="planWarningModal" tabindex="-1" aria-labelledby="planWarningModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1); position: relative;">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="position: absolute; right: 15px; top: 15px; z-index: 10;">x</button>
                <div class="modal-body p-4 text-center">
                    <div style="background-color: #ff6b6b; color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 24px; font-weight: bold;">
                        !
                    </div>
                    
                    <h3 style="font-weight: 700; color: #333; margin-bottom: 15px;">Plan Expiration Warning</h3>
                    
                    <p style="color: #666; font-size: 15px; margin-bottom: 25px;">
                        Your subscription plan will expire in <strong>{{ $planDaysRemaining }} days</strong>. Please renew it to avoid interruption in service.
                    </p>
                    
                    <div style="background-color: #f8f9fa; border-radius: 10px; padding: 20px; text-align: left; margin-bottom: 20px; border-left: 5px solid #82d8c3;">
                        <div class="d-flex justify-content-between mb-2">
                            <span style="color: #555; font-weight: 500;">Plan:</span>
                            <span style="color: #ff6b6b; font-weight: 700;">{{ $planName }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span style="color: #555; font-weight: 500;">Expires On:</span>
                            <span style="color: #ff6b6b; font-weight: 700;">{{ $planExpireDate }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span style="color: #555; font-weight: 500;">Days Remaining:</span>
                            <span style="color: #ff6b6b; font-weight: 700;">{{ $planDaysRemaining }} days</span>
                        </div>
                    </div>
                    
                    <div style="text-align: left; margin-bottom: 10px;">
                        <h5 style="color: #f39c12; font-weight: 700; margin-bottom: 10px;">Contact us to Renew:</h5>
                        <div style="color: #666; font-size: 14px; margin-bottom: 5px;">
                            <i class="fas fa-phone-alt me-2" style="color: #888;"></i> +91 9824734531
                        </div>
                        <div style="color: #666; font-size: 14px;">
                            <i class="fas fa-envelope me-2" style="color: #888;"></i> info@fableadtechnolabs.com
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

@endsection

@push('js')
    <script>
        function toggleMobileDetail(btn) {
            const targetId = btn.getAttribute('data-target');
            const detail = document.getElementById(targetId);
            if (!detail) return;
            const isOpen = detail.style.display !== 'none';
            detail.style.display = isOpen ? 'none' : 'block';
            btn.textContent = isOpen ? '+' : '−';
        }
    </script>
    <script>
        const currentYear = {{ $currentYear }};
        const previousYear = {{ $previousYear }};
        const salesThisMonth = @json($salesChartThisMonth);
        const purchaseThisMonth = @json($purchaseChartThisMonth);

        const salesChartData = {
            [currentYear]: @json($salesChartthisyear),
            [previousYear]: @json($salesChartpreviousyear),
            'thisMonth': salesThisMonth
        };

        const purchaseChartData = {
            [currentYear]: @json($purchaseChartthisyear),
            [previousYear]: @json($purchaseChartpreviousyear),
            'thisMonth': purchaseThisMonth
        };

        // ✅ Updated chart options
        const options = {
            grid: {
                borderWidth: 1,
                borderColor: 'rgba(67, 87, 133, .09)',
                hoverable: true
            },
            xaxis: {
                ticks: [], // dynamically set below
                tickColor: 'rgba(67, 87, 133, .09)',
                font: {
                    color: '#8e9cad',
                    size: 9
                },
                autoscaleMargin: 0.02
            },
            yaxis: {
                tickColor: 'rgba(67, 87, 133, .09)',
                font: {
                    color: '#8e9cad',
                    size: 10
                }
            },
            legend: {
                show: true,
                position: "nw"
            },
            tooltip: true,
            tooltipOpts: {
                content: "%s: %y",
                shifts: {
                    x: 10,
                    y: 20
                },
                defaultTheme: false
            }
        };

        // ✅ Fixed: Tick generator for day labels 1–31
        function getDayTicks(length) {
            return Array.from({
                length
            }, (_, i) => [i, (i + 1).toString()]);
        }

        // Optional: Only show every 2nd or 5th tick (use if labels are still crowded)
        // function getDayTicks(length) {
        //     return Array.from({ length }, (_, i) => [i, (i + 1).toString()])
        //         .filter(([, label]) => parseInt(label) % 2 === 1); // odd days only
        // }

        function renderChart(containerId, label, data, chartColor, isMonthly = true) {
            const series = data.map((val, idx) => [idx, val]);

            options.xaxis.ticks = isMonthly ? [
                    [0, 'Jan'],
                    [1, 'Feb'],
                    [2, 'Mar'],
                    [3, 'Apr'],
                    [4, 'May'],
                    [5, 'Jun'],
                    [6, 'Jul'],
                    [7, 'Aug'],
                    [8, 'Sep'],
                    [9, 'Oct'],
                    [10, 'Nov'],
                    [11, 'Dec']
                ] :
                getDayTicks(data.length); // ✅ this ensures 1–31 labels

            $.plot(containerId, [{
                label,
                data: series,
                lines: {
                    show: true,
                    lineWidth: 2,
                    fill: true,
                    fillColor: { colors: [{ opacity: 0.05 }, { opacity: 0.3 }] }
                },
                points: {
                    show: true,
                    radius: 4,
                    lineWidth: 2,
                    fill: true,
                    fillColor: "#ffffff"
                },
                color: chartColor
            }], options);
        }

        // $(document).ready(function () {
        //     renderChart('#saleschart', 'Sales', salesChartData[currentYear], '#44c4fa');
        //     renderChart('#purchasechart', 'Purchases', purchaseChartData[currentYear], '#fa6c7c');

        //     $('#salesYearSelect').on('change', function () {
        //         const year = $(this).val();
        //         if (year === 'month') {
        //             renderChart('#saleschart', 'Sales (This Month)', salesChartData['thisMonth'], '#44c4fa', false);
        //         } else {
        //             renderChart('#saleschart', 'Sales', salesChartData[year], '#44c4fa');
        //         }
        //     });

        //     $('#purchaseYearSelect').on('change', function () {
        //         const year = $(this).val();
        //         if (year === 'month') {
        //             renderChart('#purchasechart', 'Purchases (This Month)', purchaseChartData['thisMonth'], '#fa6c7c', false);
        //         } else {
        //             renderChart('#purchasechart', 'Purchases', purchaseChartData[year], '#fa6c7c');
        //         }
        //     });
        // });

        $(document).ready(function() {
            @if (in_array($role, ['inventory-manager', 'sales-manager', 'admin', 'sub-admin']))
                renderChart('#saleschart', 'Sales', salesChartData[currentYear], '#44c4fa');
                $('#salesYearSelect').on('change', function() {
                    const year = $(this).val();
                    if (year === 'month') {
                        renderChart('#saleschart', 'Sales (This Month)', salesChartData['thisMonth'],
                            '#44c4fa', false);
                    } else {
                        renderChart('#saleschart', 'Sales', salesChartData[year], '#44c4fa');
                    }
                });
            @endif

            @if (in_array($role, ['inventory-manager', 'purchase-manager', 'admin', 'sub-admin']))
                renderChart('#purchasechart', 'Purchases', purchaseChartData[currentYear], '#fa6c7c');
                $('#purchaseYearSelect').on('change', function() {
                    const year = $(this).val();
                    if (year === 'month') {
                        renderChart('#purchasechart', 'Purchases (This Month)', purchaseChartData[
                            'thisMonth'], '#fa6c7c', false);
                    } else {
                        renderChart('#purchasechart', 'Purchases', purchaseChartData[year], '#fa6c7c');
                    }
                });
            @endif

        });
    </script>
    <script>
        $(document).ready(function() {
            var authToken = localStorage.getItem("authToken");
            const selectedSubAdminId = localStorage.getItem('selectedSubAdminId');
            let url = "{{ url('/api/dashboard-api') }}";

            if (selectedSubAdminId) {
                url += `?selectedSubAdminId=${selectedSubAdminId}`;
            }
            $.ajax({
                url: url,
                method: "GET",
                headers: {
                    "Authorization": "Bearer " + authToken,
                },
                dataType: "json",
                success: function(response) {
                    console.log("Branch:", response.branch_id);
                    if (response.status) {
                        console.log(response.data);

                        // Example: Update totals
                        $('#totalPurchase').text(response.data.totals.purchase);
                        $('#totalSales').text(response.data.totals.sales);
                        $('#totalExpense').text(response.data.totals.expense);
                    }
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });

            // Show Plan Warning Popup
            @if(isset($showPlanWarning) && $showPlanWarning)
                var myModal = new bootstrap.Modal(document.getElementById('planWarningModal'), {
                    keyboard: false,
                    backdrop: 'static'
                });
                myModal.show();
                
                // Automatically hide after 5 seconds
                setTimeout(function() {
                    myModal.hide();
                }, 5000);
            @endif
        });
    </script>
@endpush
