@extends('layout.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $role = auth()->user()->role ?? '';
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
            box-shadow: 0 0 10px rgba(0,0,0,0.02);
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
            @if (in_array($role, ['inventory-manager', 'sales-manager', 'admin', 'sub-admin']))
                <div class="col-lg-6 col-sm-12 col-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #2f198a; color: white;">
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
                        <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #2f198a; color: white;">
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


            @if (in_array($role, ['inventory-manager', 'sales-manager', 'admin', 'sub-admin']))
                <!-- Latest Sales -->
                <div class="col-md-6">
                    <div class="card mb-0">
                        <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #2f198a; color: white;">
                            <h4 class="card-title mb-0 text-white">Latest Sales</h4>
                            <a href="{{ route('sales.list') }}" class="btn btn-sm btn-light" style="color: #2f198a;">View All</a>
                        </div>
                        <div class="card-body">
                            {{-- Desktop table (hidden on mobile) --}}
                            <div class="table-responsive dataview d-none d-md-block">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Order Id</th>
                                            <th>Customer Name</th>
                                            <th>Grand Total</th>
                                            <th>Sale Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($latestSales as $index => $item)
                                            <tr>
                                                <td>
                                                    <a href="/sales-details/{{ $item->order_id }}">
                                                        {{ $item->order_number ?? '' }}
                                                    </a>
                                                </td>
                                                <td>
                                                    <span style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block; max-width: 250px;">
                                                        {{ $item->customer_name ?? 'Walk-in Customer' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if ($currencyPosition === 'left'){{ $currencySymbol }}@endif
                                                    {{ number_format($item->total_amount ?? 0, 2) }}
                                                    @if ($currencyPosition === 'right'){{ $currencySymbol }}@endif
                                                </td>
                                                <td>{{ Carbon::parse($item->order_date)->format('d F Y h:i A') }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">No sales records found</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{-- Mobile card list (visible only on mobile) --}}
                            <div class="d-md-none">
                                <div class="mobile-list-header d-flex justify-content-between px-2 py-2 mb-1"
                                    style="background:#f5f5f5; border-radius:6px; font-weight:600; font-size:13px;">
                                    <span>Order ID</span>
                                    <span>Details</span>
                                </div>
                                @forelse ($latestSales as $index => $item)
                                    <div class="mobile-sale-card" style="border-bottom:1px solid #eee; padding: 10px 4px;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div style="font-size:12px; color:#888; margin-bottom:2px;">
                                                    {{ $item->customer_name ?? 'Walk-in Customer' }}
                                                </div>
                                                <div style="font-size:14px; font-weight:600;">
                                                    <a href="/sales-details/{{ $item->order_id }}" style="color:inherit; text-decoration:none;">
                                                        {{ $item->order_number ?? 'N/A' }}
                                                    </a>
                                                </div>
                                            </div>
                                            <button class="btn btn-sm mobile-expand-btn"
                                                style="background:#2F198A; color:#fff; border-radius:50%; width:32px; height:32px; padding:0; font-size:18px; line-height:1; flex-shrink:0;"
                                                data-target="sale-detail-{{ $index }}"
                                                onclick="toggleMobileDetail(this)">+</button>
                                        </div>
                                        <div id="sale-detail-{{ $index }}" style="display:none; margin-top:8px; font-size:13px; color:#555; padding-left:4px;">
                                            <div><strong>Grand Total:</strong>
                                                @if ($currencyPosition === 'left'){{ $currencySymbol }}@endif
                                                {{ number_format($item->total_amount ?? 0, 2) }}
                                                @if ($currencyPosition === 'right'){{ $currencySymbol }}@endif
                                            </div>
                                            <div><strong>Sale Date:</strong> {{ Carbon::parse($item->order_date)->format('d F Y h:i A') }}</div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center text-muted py-3">No sales records found</div>
                                @endforelse
                            </div>

                        </div>
                    </div>
                </div>
            @endif
            @if (in_array($role, ['inventory-manager', 'purchase-manager', 'admin', 'sub-admin']))

                <!-- Latest Purchases -->
                <div class="col-md-6">
                    <div class="card mb-0">
                        <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #2f198a; color: white;">
                            <h4 class="card-title mb-0 text-white">Latest Purchases</h4>
                            <a href="{{ route('purchase.lists') }}" class="btn btn-sm btn-light" style="color: #2f198a;">View All</a>
                        </div>
                        <div class="card-body">
                            {{-- Desktop table (hidden on mobile) --}}
                            <div class="table-responsive dataview d-none d-md-block">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Purchase Id</th>
                                            <th>Vendor Name</th>
                                            <th>Grand Total</th>
                                            <th>Purchase Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($latestPurchases as $index => $item)
                                            <tr>
                                                <td>
                                                    <a href="/print-purchase/{{ $item->invoice_id }}" style="text-decoration: none;">
                                                        {{ $item->invoice_number }}
                                                    </a>
                                                </td>
                                                <td>
                                                    <span style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block; max-width: 250px;">
                                                        {{ $item->vendor_name ?? 'N/A' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if ($currencyPosition === 'left'){{ $currencySymbol }}@endif
                                                    {{ number_format($item->grand_total ?? 0, 2) }}
                                                    @if ($currencyPosition === 'right'){{ $currencySymbol }}@endif
                                                </td>
                                                <td>{{ \Carbon\Carbon::parse($item->purchase_date)->format('d F Y h:i A') }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">No purchase records found</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{-- Mobile card list (visible only on mobile) --}}
                            <div class="d-md-none">
                                <div class="mobile-list-header d-flex justify-content-between px-2 py-2 mb-1"
                                    style="background:#f5f5f5; border-radius:6px; font-weight:600; font-size:13px;">
                                    <span>Purchase ID</span>
                                    <span>Details</span>
                                </div>
                                @forelse ($latestPurchases as $index => $item)
                                    <div class="mobile-purchase-card" style="border-bottom:1px solid #eee; padding: 10px 4px;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div style="font-size:12px; color:#888; margin-bottom:2px;">
                                                    {{ $item->vendor_name ?? 'N/A' }}
                                                </div>
                                                <div style="font-size:14px; font-weight:600;">
                                                    <a href="/print-purchase/{{ $item->invoice_id }}" style="color:inherit; text-decoration:none;">
                                                        {{ $item->invoice_number }}
                                                    </a>
                                                </div>
                                            </div>
                                            <button class="btn btn-sm mobile-expand-btn"
                                                style="background:#2F198A; color:#fff; border-radius:50%; width:32px; height:32px; padding:0; font-size:18px; line-height:1; flex-shrink:0;"
                                                data-target="purchase-detail-{{ $index }}"
                                                onclick="toggleMobileDetail(this)">+</button>
                                        </div>
                                        <div id="purchase-detail-{{ $index }}" style="display:none; margin-top:8px; font-size:13px; color:#555; padding-left:4px;">
                                            <div><strong>Grand Total:</strong>
                                                @if ($currencyPosition === 'left'){{ $currencySymbol }}@endif
                                                {{ number_format($item->grand_total ?? 0, 2) }}
                                                @if ($currencyPosition === 'right'){{ $currencySymbol }}@endif
                                            </div>
                                            <div><strong>Purchase Date:</strong> {{ \Carbon\Carbon::parse($item->purchase_date)->format('d F Y h:i A') }}</div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center text-muted py-3">No purchase records found</div>
                                @endforelse
                            </div>

                        </div>
                    </div>
                </div>

            @endif
        </div>
    </div>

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

        function renderChart(containerId, label, data, barColor, isMonthly = true) {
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
                bars: {
                    show: true,
                    barWidth: 0.3, // ✅ adjusted for tight spacing
                    align: "center",
                    fillColor: barColor
                },
                color: barColor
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
        });
    </script>
@endpush
