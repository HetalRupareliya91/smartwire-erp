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

        @media screen and (min-width: 768px) and (max-width: 1400px) {
            .dash-count .dash-imgs svg {
                width: 40px !important;
                height: 36px !important;
            }

            .dash-widgetcontent h6 {
                font-size: 10px !important;
            }

            .dash-counts h5 {
                font-size: 10.5px !important;
            }

            .dash-count {
                min-height: 90px !important;
                margin: 0 0 15px !important;
                padding: 17px;
            }
        }

        @media screen and (max-width: 767px) {

            .dash-widget {
                display: flex;
                flex-direction: column;
                align-items: center;
                margin-bottom: 15px !important;
                text-align: center;
                padding: 12px 20px !important;
            }

            .col-4 {
                display: flex;
                justify-content: center;

            }

            .dash-widgetcontent {
                margin-left: 0 !important;
                width: 68px !important;
            }

            .dash-widgetcontent h5 {
                margin-top: .5rem !important;
                font-size: 13px !important;
            }

            .dash-widgetcontent h6 {
                font-size: 10px !important;
            }

            .dash-count {
                min-height: 90px !important;
                margin: 0 0 15px !important;
                padding: 15px;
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
                <div class="col-lg-4 col-sm-6 col-4">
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
                <div class="col-lg-4 col-sm-6 col-4">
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
                <div class="col-lg-4 col-sm-6 col-4">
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
                    'col-lg-3 col-sm-6 col-6 d-flex' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex' => $role === 'sales-manager',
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
                    'col-lg-3 col-sm-6 col-6 d-flex' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex' => $role === 'purchase-manager',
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
                    'col-lg-3 col-sm-6 col-6 d-flex' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex' => $role === 'sales-manager',
                ])>
                    <a href="{{ route('sales.list') }}" class="color_box box1">
                        <div class="dash-count das3">
                            <div class="dash-counts">
                                <h4>{{ $salesInvoiceCount }}</h4>
                                <h5>Sales Invoice</h5>
                            </div>
                            <div class="dash-imgs">
                                <i data-feather="file"></i>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
            @if (in_array($role, ['inventory-manager', 'purchase-manager', 'admin', 'sub-admin']))
                <div @class([
                    'col-lg-3 col-sm-6 col-6 d-flex' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex' => $role === 'purchase-manager',
                ])>
                    <a href="{{ route('purchase.lists') }}" class="color_box box2">
                        <div class="dash-count das2">
                            <div class="dash-counts">
                                <h4>{{ $purchaseInvoiceCount }}</h4>
                                <h5>Purchase Invoice</h5>
                            </div>
                            <div class="dash-imgs">
                                <i data-feather="file-text"></i>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
            @if (in_array($role, ['inventory-manager', 'sales-manager', 'admin', 'sub-admin']))
                <div @class([
                    'col-lg-3 col-sm-6 col-6 d-flex' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex' => $role === 'sales-manager',
                ])>
                    <a href="{{ route('customer.list') }}" class="color_box box3">
                        <div class="dash-count">
                            <div class="dash-counts">
                                <h4>{{ $customerCount }}</h4>
                                <h5>Customers</h5>
                            </div>
                            <div class="dash-imgs">
                                <i data-feather="user"></i>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
            @if (in_array($role, ['inventory-manager', 'purchase-manager', 'admin', 'sub-admin']))
                <div @class([
                    'col-lg-3 col-sm-6 col-6 d-flex' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex' => $role === 'purchase-manager',
                ])>
                    <a href="{{ route('vendor.list') }}" class="color_box box4">
                        <div class="dash-count das1">
                            <div class="dash-counts">
                                <h4>{{ $vendorCount }}</h4>
                                <h5>Vendors</h5>
                            </div>
                            <div class="dash-imgs">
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
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="card-title mb-0">Sales</div>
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
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="card-title mb-0">Purchases</div>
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
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="card-title mb-0">Latest Sales</h4>
                                <a href="{{ route('sales.list') }}" class="btn btn-sm btn-primary">View All</a>
                            </div>
                            <div class="table-responsive dataview">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Order Id</th>
                                            <th>Product Name</th>
                                            <th>Grand Total</th>
                                            <th>Sale Date</th>
                                        </tr>
                                    </thead>
                                    {{-- <tbody>
                                        @foreach ($latestSales as $index => $item)
                                            <tr>
                                                <!-- <td>{{ $item->order_number }}</td>-->
                                                <td><a href="/sales-details/{{ $item->order_id }}"
                                                        class="">{{ $item->order_number ?? '' }}</a></td>
                                                <td class="productimgname">
                                                    @php
                                                        $images = json_decode($item->images, true);
                                                        $imagePath = !empty($images) && isset($images[0])
                                                            ? env('ImagePath') . 'storage/' . $images[0]
                                                            : env('ImagePath') . '/admin/assets/img/product/noimage.png';
                                                    @endphp

                                                    <a href="/product-view/{{ $item->product_id }}"
                                                        class="d-flex align-items-center"
                                                        style="max-width: 250px; text-decoration: none; color: inherit;">
                                                        <img src="{{ asset($imagePath) }}" alt="Product Image"
                                                            style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; margin-right: 10px; flex-shrink: 0;">
                                                        <span
                                                            style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; flex: 1;">
                                                            {{ $item->product_name ?? 'N/A' }}
                                                        </span>
                                                    </a>
                                                </td>


                                                <td>
                                                    @if ($currencyPosition === 'left'){{ $currencySymbol }}@endif{{ number_format($item->total_amount ?? 0, 2) }}@if ($currencyPosition === 'right'){{ $currencySymbol }}@endif
                                                </td>
                                                <td>{{ Carbon::parse($item->order_date)->format('d F Y h:i A') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody> --}}
                                    <tbody>
                                        @forelse ($latestSales as $index => $item)
                                            <tr>
                                                <td>
                                                    <a href="/sales-details/{{ $item->order_id }}" class="">
                                                        {{ $item->order_number ?? '' }}
                                                    </a>
                                                </td>
                                                <td class="productimgname">
                                                    @php
                                                        $images = json_decode($item->images, true);
                                                        $imagePath =
                                                            !empty($images) && isset($images[0])
                                                                ? env('ImagePath') . 'storage/' . $images[0]
                                                                : env('ImagePath') .
                                                                    '/admin/assets/img/product/noimage.png';
                                                    @endphp

                                                    <a href="/product-view/{{ $item->product_id }}"
                                                        class="d-flex align-items-center"
                                                        style="max-width: 250px; text-decoration: none; color: inherit;">
                                                        <img src="{{ asset($imagePath) }}" alt="Product Image"
                                                            style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; margin-right: 10px; flex-shrink: 0;">
                                                        <span
                                                            style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; flex: 1;">
                                                            {{ $item->product_name ?? 'N/A' }}
                                                        </span>
                                                    </a>
                                                </td>
                                                <td>
                                                    @if ($currencyPosition === 'left')
                                                        {{ $currencySymbol }}
                                                    @endif
                                                    {{ number_format($item->total_amount ?? 0, 2) }}
                                                    @if ($currencyPosition === 'right')
                                                        {{ $currencySymbol }}
                                                    @endif
                                                </td>
                                                <td>{{ Carbon::parse($item->order_date)->format('d F Y h:i A') }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">No sales records found
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if (in_array($role, ['inventory-manager', 'purchase-manager', 'admin', 'sub-admin']))

                <!-- Latest Purchases -->
                <div class="col-md-6">
                    <div class="card mb-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="card-title mb-0">Latest Purchases</h4>
                                <a href="{{ route('purchase.lists') }}" class="btn btn-sm btn-primary">View All</a>
                            </div>
                            <div class="table-responsive dataview">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Purchase Id</th>
                                            <th>Product Name</th>
                                            <th>Grand Total</th>
                                            <th>Purchase Date</th>
                                        </tr>
                                    </thead>
                                    {{-- <tbody>
                                        @foreach ($latestPurchases as $index => $item)
                                            <tr>
                                                <!-- <td>{{ $item->invoice_number }}</td> -->
                                                <td>
                                                    <a href="/print-purchase/{{ $item->invoice_id }}" class=""
                                                        style="text-decoration: none;">
                                                        {{ $item->invoice_number }}
                                                    </a>
                                                </td>

                                                <td class="productimgname">
                                                    @php
                                                        $images = json_decode($item->images, true);
                                                        $imagePath = !empty($images[0])
                                                            ? env('ImagePath') . 'storage/' . $images[0]
                                                            : env('ImagePath') . 'admin/assets/img/product/noimage.png';
                                                    @endphp

                                                    <a href="/product-view/{{ $item->product_id }}"
                                                        style="display: flex; align-items: center; max-width: 250px; text-decoration: none; color: inherit;">
                                                        <img src="{{ asset($imagePath) }}" alt="Product Image"
                                                            style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; margin-right: 10px; flex-shrink: 0;">
                                                        <span
                                                            style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; flex: 1;">
                                                            {{ $item->product_name ?? 'N/A' }}
                                                        </span>
                                                    </a>
                                                </td>


                                                <td>
                                                    @if ($currencyPosition === 'left')
                                                        {{ $currencySymbol }}
                                                        @endif{{ number_format($item->grand_total ?? 0, 2) }}@if ($currencyPosition === 'right')
                                                            {{ $currencySymbol }}
                                                        @endif
                                                </td>
                                                <td>{{ \Carbon\Carbon::parse($item->purchase_date)->format('d F Y h:i A') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody> --}}
                                    <tbody>
                                        @forelse ($latestPurchases as $index => $item)
                                            <tr>
                                                <td>
                                                    <a href="/print-purchase/{{ $item->invoice_id }}"
                                                        style="text-decoration: none;">
                                                        {{ $item->invoice_number }}
                                                    </a>
                                                </td>
                                                <td class="productimgname">
                                                    @php
                                                        $images = json_decode($item->images, true);
                                                        $imagePath = !empty($images[0])
                                                            ? env('ImagePath') . 'storage/' . $images[0]
                                                            : env('ImagePath') . 'admin/assets/img/product/noimage.png';
                                                    @endphp

                                                    <a href="/product-view/{{ $item->product_id }}"
                                                        style="display: flex; align-items: center; max-width: 250px; text-decoration: none; color: inherit;">
                                                        <img src="{{ asset($imagePath) }}" alt="Product Image"
                                                            style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; margin-right: 10px; flex-shrink: 0;">
                                                        <span
                                                            style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; flex: 1;">
                                                            {{ $item->product_name ?? 'N/A' }}
                                                        </span>
                                                    </a>
                                                </td>
                                                <td>
                                                    @if ($currencyPosition === 'left')
                                                        {{ $currencySymbol }}
                                                    @endif
                                                    {{ number_format($item->grand_total ?? 0, 2) }}
                                                    @if ($currencyPosition === 'right')
                                                        {{ $currencySymbol }}
                                                    @endif
                                                </td>
                                                <td>{{ \Carbon\Carbon::parse($item->purchase_date)->format('d F Y h:i A') }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">No purchase records
                                                    found</td>
                                            </tr>
                                        @endforelse
                                    </tbody>

                                </table>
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
