<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Delivery Challan</title>
    <style>
        @page {
            size: A4;
            margin: 15mm 10mm 35mm 10mm;
        }

        body {
            font-family: 'DejaVu Sans', 'Helvetica Neue', 'Helvetica', Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
            background: white;
        }

        .pdf-wrapper {
            margin-top: 3mm;
        }

        .card-body {
            width: 95%;
            padding: 3mm;
            margin: auto;
            box-sizing: border-box;
            background: white;
            font-size: 12px;
        }

        table,
        table td,
        table th {
            font-size: inherit;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            margin-bottom: 30px;
        }

        .header-table td {
            padding: 10px;
            border: 1px solid #dee2e6;
            vertical-align: top;
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #dee2e6;
            padding: 4px 8px;
        }

        .table-bordered thead tr {
            background-color: #e9ecf0ff;
            color: #333;
        }

        .table-bordered tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .table-bordered tfoot tr {
            font-weight: bold;
            background-color: #e9ecef;
        }

        .text-end {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .mb-0 {
            margin-bottom: 0;
        }

        h3,
        h4 {
            margin: 0 0 10px 0;
            color: #343a40;
        }

        .invoice-title {
            text-transform: uppercase;
            letter-spacing: 2px;
            border-bottom: 2px solid #e5e7ebff;
            display: inline-block;
            padding-bottom: 5px;
            margin-bottom: 20px;
        }

        .logo-container {
            position: relative;
            min-height: 50px;
            margin-bottom: 10px;
        }

        .logo-container .qr-code {
            height: 60px;
            position: absolute;
        }

        .logo-container .company-logo {
            height: 50px;
            position: absolute;
            top: 0;
            left: 0;
        }

        .logo-container .company-details {
            text-align: center;
        }

        .signature-section img {
            height: 50px;
            margin-top: 5px;
        }

        .signature-section {
            margin-top: 50px;
            text-align: right;
        }

        .footer-section {
            width: 95%;
            margin-top: auto;
            page-break-inside: avoid;
        }
        
        /* Page counter */
        .page-number:before {
            content: "Page " counter(page);
        }
        
        @page {
            counter-increment: page;
            margin-bottom: 25mm;
        }
        
        /* Ensure consistent spacing */
        body {
            margin-bottom: 35mm;
        }
        
        .page-break {
            page-break-after: always;
        }
        
        .auto-page-break {
            page-break-inside: auto;
        }
        
        /* Ensure table rows don't break across pages */
        tr {
            page-break-inside: avoid;
        }
        
        /* Allow tables to break across pages when needed */
        table {
            page-break-inside: auto;
        }
        
        table.auto-page-break tbody tr {
            page-break-inside: avoid;
        }
        
        .content-section {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>
    <div class="card-body">
        <div class="content-wrapper">
            <div class="content-section">
        <table style="width:100%; margin-bottom: 10px; border-collapse: collapse;">
            <tr>
                <td style="width: 50px; vertical-align: top;">
                    @if (isset($setting->logo) && file_exists(storage_path('app/public/' . $setting->logo)))
                        @php
                            $logoPath = storage_path('app/public/' . $setting->logo);
                            $logoData = base64_encode(file_get_contents($logoPath));
                            $logoMime = mime_content_type($logoPath);
                        @endphp
                        <img src="data:{{ $logoMime }};base64,{{ $logoData }}" alt="Company Logo"
                            style="height: 50px; width: auto;">
                    @endif
                </td>
                <td style="vertical-align: middle; padding-left: 15px; text-align: right;">
                    <h3 style="margin: 0; text-transform: uppercase;">{{ $setting->name ?? '' }}</h3>
                    <small style="text-transform: uppercase;">
                        {{ $setting->address ?? '' }}<br>
                        Phone: {{ $setting->phone ?? '' }} |
                        Email: <span style="text-transform: none;">{{ $setting->email ?? '' }}</span>
                    </small>
                </td>
            </tr>
        </table>

        <hr style="height: 2px; background-color: #d7cdcd; border: none; margin-top: 0; margin-bottom: 20px;">

        <div class="text-center mb-1">
            <h3 class="mb-3" style="text-transform: uppercase;">Delivery Challan</h3>
            <div style="margin-bottom: 10px; width: 100%; text-align: center;">
                <div style="display: inline-block; width: 49%; text-align: left;">
                    <strong>CHALLAN NO : DC-{{ $sales->order_number ?? '-' }}</strong>
                </div>
                <div style="display: inline-block; width: 49%; text-align: right;">
                    <strong>DATE : {{ !empty($sales->created_at) ? date('d M Y', strtotime($sales->created_at)) : '-' }}</strong>
                </div>
            </div>
        </div>

        <table style="width:100%; border-collapse: collapse; font-size: 10px; margin-bottom: 10px;">
            <tr>
                <td
                    style="width:50%; position: relative; padding: 8px 12px; vertical-align: top; background-color: #eaedf0;">
                    <strong style="text-transform: uppercase; display: block; margin-bottom: 1rem;">Customer
                        Details:</strong>
                    <table style="width:100%; border-collapse: collapse; font-size: 10px; color: inherit;">
                        <tr>
                            <td style="padding: 0 0 8px 0;">Name :</td>
                            <td style="text-align: right; padding: 0 0 8px 0;">
                                {{ $sales->customer_name ?? 'walk-in-customer' }}
                            </td>
                        </tr>
                        @if (!empty($sales->customer_phone))
                            <tr>
                                <td style="padding: 0 0 8px 0;">Phone :</td>
                                <td style="text-align: right; padding: 0 0 8px 0;">{{ $sales->customer_phone }}</td>
                            </tr>
                        @endif
                        @if (!empty($sales->customer_email))
                            <tr>
                                <td style="padding: 0 0 8px 0;">Email :</td>
                                <td style="text-align: right; padding: 0 0 8px 0;">{{ $sales->customer_email }}</td>
                            </tr>
                        @endif
                        @if (!empty($sales->customer_address))
                            <tr>
                                <td style="padding: 0 0 8px 0;">Address :</td>
                                <td style="text-align: right; padding: 0 0 8px 0;">{{ $sales->customer_address }}</td>
                            </tr>
                        @endif
                    </table>
                </td>

                <td
                    style="width:50%; border: 0px solid #dee2e6; padding: 8px 12px; vertical-align: top; background-color: #eaedf0;">
                    <strong style="text-transform: uppercase; display: block; margin-bottom: 1rem;">Order
                        Details:</strong>
                    <table style="width:100%; border-collapse: collapse; font-size: 10px; color: inherit;">
                        <tr>
                            <td style="padding: 0 0 8px 0;">Order Number :</td>
                            <td style="text-align: right; padding: 0 0 8px 0;">{{ $sales->order_number ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 0 0 8px 0;">Order Date :</td>
                            <td style="text-align: right; padding: 0 0 8px 0;">
                                {{ !empty($sales->created_at) ? date('d M Y', strtotime($sales->created_at)) : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 0 0 8px 0;">Payment Status :</td>
                            <td style="text-align: right; padding: 0 0 8px 0;">{{ ucfirst($sales->payment_status ?? '-') }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- Delivered items Section -->
        @if(!empty($deliveries) && $deliveries->count() > 0)
        <div class="text-center">
            <h4 style="text-transform: uppercase;">Delivered Items</h4>
        </div>

        <table class="table-bordered auto-page-break"
            style="width: 100%; border-collapse: collapse; font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 10px 0 20px 0;">
            <thead>
                <tr style="background-color:#2f198a; color:#fff;">
                    <th style="width:10%; padding: 5px; text-align:center;">Sr No</th>
                    <th style="padding: 5px; text-align:left;">Product Name</th>
                    <th style="width:15%; padding: 5px; text-align:center;">Delivered Qty</th>
                    <th style="width:20%; padding: 5px; text-align:center;">Delivery Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($deliveries as $delivery)
                    <tr>
                        <td style="text-align:center; padding:5px;">{{ $loop->iteration }}</td>
                        <td style="padding: 0 0 0 5px; vertical-align: middle; white-space: normal; word-wrap: break-word; word-break: break-word; max-width: 200px;">
                            {{ $delivery->product->full_name ?? 'Product' }}
                        </td>
                        <td style="padding:5px; text-align:center;">
                            {{ $delivery->delivered_quantity }}
                        </td>
                        <td style="padding:5px; text-align:center;">
                            {{ !empty($delivery->created_at) ? date('d M Y, h:i a', strtotime($delivery->created_at)) : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center; padding:8px;">No delivered items found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @endif

        <div class="text-center">
            <h4 style="text-transform: uppercase;">Pending Delivery Items</h4>
        </div>

        <table class="table-bordered auto-page-break"
            style="width: 100%; border-collapse: collapse; font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 10px 0 7px 0;">
            <thead>
                <tr style="background-color:#2f198a; color:#fff;">
                    <th style="width:10%; padding: 5px; text-align:center;">Sr No</th>
                    <th style="padding: 5px; text-align:left;">Product Name</th>
                    <th style="width:15%; padding: 5px; text-align:center;">Ordered Qty</th>
                    <th style="width:15%; padding: 5px; text-align:center;">Delivered Qty</th>
                    <th style="width:15%; padding: 5px; text-align:center;">Pending Qty</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orderItems as $item)
                    <tr>
                        <td style="text-align:center; padding:5px;">{{ $loop->iteration }}</td>
                        <td style="padding:5px; text-align:left;">
                            @php
                                $images = json_decode($item->product->images ?? '[]');
                                $firstImage = !empty($images) ? $images[0] : null;
                                $base64 = null;

                                if ($firstImage) {
                                    $imagePath = storage_path('app/public/' . $firstImage);
                                } else {
                                    $imagePath = public_path('admin/assets/img/product/product1.jpg');
                                }

                                if (file_exists($imagePath)) {
                                    $type = pathinfo($imagePath, PATHINFO_EXTENSION);
                                    $data = file_get_contents($imagePath);
                                    $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                                }
                            @endphp

                            <table style="border-collapse: collapse;">
                                <tr>
                                    <td style="padding: 0; vertical-align: middle;">
                                        @if($base64)
                                            <img src="{{ $base64 }}" alt="img"
                                                style="width: 30px; height: 30px; object-fit: cover; border-radius: 4px; margin-right: 5px;">
                                        @endif
                                    </td>
                                    <td style="padding: 0 0 0 5px; vertical-align: middle; white-space: normal; word-wrap: break-word; word-break: break-word; max-width: 200px;">
                                        {{ $item->product->full_name ?? $item->product->name ?? 'Product' }}
                                    </td>
                                </tr>
                            </table>
                        </td>

                        <td style="padding:5px; text-align:center;">
                            {{ $item->quantity }}
                        </td>

                        <td style="padding:5px; text-align:center;">
                            {{ $item->delivered_quantity ?? 0 }}
                        </td>

                        <td style="padding:5px; text-align:center;">
                            {{ ($item->quantity - ($item->delivered_quantity ?? 0)) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:8px;">No Pending Delivery Items available</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Dynamic page break for large datasets -->
        @if(count($deliveries) > 8)
            <div style="page-break-before: always;"></div>
        @elseif(count($orderItems) > 12)
            <div style="page-break-before: always;"></div>
        @endif

        <div class="footer-section">
            <table style="width: 100%; border-collapse: collapse; margin-top: 30px; font-size: 12px; color: #000;">
                <tr>
                    <td
                        style="width:100%; border: 1px solid #2f198a; padding: 8px 12px; vertical-align: top; background-color: #eaedf0;">
                        <strong style="display: block; margin-bottom: 1rem; text-transform: uppercase;">Delivery
                            Summary:</strong>
                        <table style="width:100%; border-collapse: collapse; font-size: 12px; color: inherit;">
                            <tr>
                                <td style="padding: 0 0 5px 0;">Total Items :</td>
                                <td style="text-align: right; padding: 0 0 5px 0;">
                                    {{ count($orderItems) }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 0 0 5px 0;">Total Ordered Quantity :</td>
                                <td style="text-align: right; padding: 0 0 5px 0;">
                                    {{ $orderItems->sum('quantity') }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 0 0 5px 0;">Total Delivered Quantity :</td>
                                <td style="text-align: right; padding: 0 0 5px 0;">
                                    {{ $orderItems->sum('delivered_quantity') }}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <table style="width: 100%; border-collapse: collapse; font-size: 12px; color: #000; margin-top: 20px;">
                <tr>
                    <td style="width: 50%; border: 2px solid #dee2e6; padding: 8px 12px; vertical-align: top;">
                        <strong>Remarks :</strong><br>
                        <span>{{ 'N/A' }}</span>
                    </td>
                    <td
                        style="width: 50%; border: 2px solid #dee2e6; padding: 8px 12px; text-align: right; vertical-align: top;">
                        <p style="margin: 0;">For, {{ $sales->customer_name ?? 'Customer' }}</p>
                        <br><br><br>
                        <p style="margin: 0;">(Authorized Signatory)</p>
                    </td>
                </tr>
            </table>

            <!-- Delivery Thank You Message -->
            <div style="text-align: center; margin-top: 30px;">
            @if(isset($enable_delivery_thank_you) && $enable_delivery_thank_you == 1 && !empty($delivery_thank_you_message))
                <h3 style="color: #7367F0; font-size: 16px; margin-bottom: 10px;">Thank You for Your Purchase!</h3>
                <p style="font-size: 12px; color: #555;">{!! str_replace('[name]', $sales->customer_name ?? 'Customer', $delivery_thank_you_message) !!}</p>
            @else
                <h3 style="color: #7367F0; font-size: 16px; margin-bottom: 10px;">Thank You for Your Purchase!</h3>
            @endif
            </div>
            
            <!-- Page Number -->
            <div style="text-align: center; margin-top: 20px; font-size: 10px; color: #666;">
                <span class="page-number"></span>
            </div>
        </div>
    </div>
    </div>
</div>
</body>

</html>
