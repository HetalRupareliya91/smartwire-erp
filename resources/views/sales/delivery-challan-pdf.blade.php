<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Delivery Challan</title>
    <style>
        @page {
            size: A4;
            margin: 1mm 1mm;
        }

        body {
            font-family: 'DejaVu Sans', 'Helvetica Neue', 'Helvetica', Arial, sans-serif;
            font-size: 12px;
            /* Set base font size here */
            margin: 0;
            padding: 0;
            background: white;
        }

        .pdf-wrapper {
            margin-top: 3mm;
            /* ensures top border is visible */
        }

        .card-body {
            width: 95%;
            min-height: 95%;
            padding: 3mm;
            margin: auto;
            box-sizing: border-box;
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border: 1px solid black;
            font-size: 12px;
        }

        table,
        table td,
        table th {
            font-size: inherit;
            /* Make sure tables inherit the font size */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            /* margin-bottom: 20px; */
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
            width: 100%;
            margin-top: 30px;
            page-break-inside: avoid;
        }

        /* Prevent page breaks after footer */
        .footer-section + * {
            page-break-after: avoid;
        }
    </style>
</head>

<body>

    <div class="card-body">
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
                            style="height: 50px; width: auto;"> {{-- adjust height as needed --}}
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
                    <strong>GST NO : {{ $setting->gst_num ?? ' -- ' }}</strong>
                </div>
            </div>
        </div>

        <table style="width:100%; border-collapse: collapse; font-size: 10px; margin-bottom: 10px;">
            <tr>
                <td
                    style="width:33%; position: relative; padding: 8px 12px; vertical-align: top; background-color: #eaedf0;">
                    <strong style="text-transform: uppercase; display: block; margin-bottom: 1rem;">Customer
                        Details:</strong>
                    <table style="width:100%; border-collapse: collapse; font-size: 10px; color: inherit; table-layout: fixed;">
                        <tr>
                            <td style="padding: 0 0 8px 0; width: 40%;">Name :</td>
                            <td style="text-align: right; padding: 0 0 8px 0; width: 60%; word-wrap: break-word;">
                                {{ $sales->customer_name ?? 'walk-in-customer' }}
                            </td>
                        </tr>
                        @if (!empty($sales->customer_phone))
                            <tr>
                                <td style="padding: 0 0 8px 0; width: 40%;">Phone :</td>
                                <td style="text-align: right; padding: 0 0 8px 0; width: 60%; word-wrap: break-word;">{{ $sales->customer_phone }}</td>
                            </tr>
                        @endif
                        @if (!empty($sales->customer_email))
                            <tr>
                                <td style="padding: 0 0 8px 0; width: 40%;">Email :</td>
                                <td style="text-align: right; padding: 0 0 8px 0; width: 60%; word-wrap: break-word;">{{ $sales->customer_email }}</td>
                            </tr>
                        @endif
                        @if (!empty($sales->customer_address))
                            <tr>
                                <td style="padding: 0 0 8px 0; width: 40%;">Address :</td>
                                <td style="text-align: right; padding: 0 0 8px 0; width: 60%; word-wrap: break-word;">{{ $sales->customer_address }}</td>
                            </tr>
                        @endif
                        @if (!empty($sales->customer_gst_number))
                            <tr>
                                <td style="padding: 0 0 8px 0; width: 40%;">GST No :</td>
                                <td style="text-align: right; padding: 0 0 8px 0; width: 60%; word-wrap: break-word;">{{ $sales->customer_gst_number }}</td>
                            </tr>
                        @endif
                        @if (!empty($sales->customer_pan_number))
                            <tr>
                                <td style="padding: 0 0 8px 0; width: 40%;">PAN No :</td>
                                <td style="text-align: right; padding: 0 0 8px 0; width: 60%; word-wrap: break-word;">{{ $sales->customer_pan_number }}</td>
                            </tr>
                        @endif
                    </table>

                    <!-- Half vertical line -->
                    <div style="position: absolute; right: 0; top: 2%; height: 16%; border-right: 1px solid #2f198a;">
                    </div>
                </td>

                <!-- Company Details -->
                <td
                    style="width:33%; position: relative; padding: 8px 12px; vertical-align: top; background-color: #eaedf0;">
                    <strong style="text-transform: uppercase; display: block; margin-bottom: 1rem;">Company
                        Details:</strong>
                    <table style="width:100%; border-collapse: collapse; font-size: 10px; color: inherit; table-layout: fixed;">
                        @if (!empty($setting->name))
                            <tr>
                                <td style="padding: 0 0 8px 0; width: 40%;">Name :</td>
                                <td style="text-align: right; padding: 0 0 8px 0; width: 60%; word-wrap: break-word;">{{ $setting->name }}</td>
                            </tr>
                        @endif

                        @if (!empty($setting->email))
                            <tr>
                                <td style="padding: 0 0 8px 0; width: 40%;">Email :</td>
                                <td style="text-align: right; padding: 0 0 8px 0; width: 60%; word-wrap: break-word;">{{ $setting->email }}</td>
                            </tr>
                        @endif

                        @if (!empty($setting->phone))
                            <tr>
                                <td style="padding: 0 0 8px 0; width: 40%;">Phone :</td>
                                <td style="text-align: right; padding: 0 0 8px 0; width: 60%; word-wrap: break-word;">{{ $setting->phone }}</td>
                            </tr>
                        @endif

                        @if (!empty($setting->address))
                            <tr>
                                <td style="padding: 0 0 8px 0; width: 40%;">Address :</td>
                                <td style="text-align: right; padding: 0 0 8px 0; width: 60%; word-wrap: break-word;">{{ $setting->address }}</td>
                            </tr>
                        @endif

                        @if (!empty($setting->gst_num))
                            <tr>
                                <td style="padding: 0 0 8px 0; width: 40%;">GST :</td>
                                <td style="text-align: right; padding: 0 0 8px 0; width: 60%; word-wrap: break-word;">{{ $setting->gst_num }}</td>
                            </tr>
                        @endif
                    </table>

                    <div style="position: absolute; right: 0; top: 2%; height: 16%; border-right: 1px solid #2f198a;">
                    </div>
                </td>


                <!-- Order Details -->
                <td
                    style="width:34%; border: 0px solid #dee2e6; padding: 8px 12px; vertical-align: top; background-color: #eaedf0;">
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
                        <tr>
                            <td style="padding: 0 0 8px 0;">Payment Method :</td>
                            <td style="text-align: right; padding: 0 0 8px 0;">{{ ucfirst($sales->payment_method ?? '-') }}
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

        <table class="table-bordered"
            style="width: 100%; border-collapse: collapse; font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 10px 0 20px 0;">
            <thead>
                <tr style="background-color:#2f198a; color:#fff;">
                    <th style="width:10%; padding: 8px; text-align:center;">Sr No</th>
                    <th style="padding: 8px; text-align:left;">Product Name</th>
                    <th style="width:15%; padding: 8px; text-align:center;">Delivered Qty</th>
                    <th style="width:20%; padding: 8px; text-align:center;">Delivery Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($deliveries as $delivery)
                    <tr>
                        <td style="text-align:center; padding:8px;">{{ $loop->iteration }}</td>
                        <td style="padding:8px; text-align:left;">
                            {{ $delivery->product->full_name ?? 'Product' }}
                        </td>
                        <td style="padding:8px; text-align:center;">
                            {{ $delivery->delivered_quantity }}
                        </td>
                        <td style="padding:8px; text-align:center;">
                            {{ !empty($delivery->created_at) ? date('d M Y', strtotime($delivery->created_at)) : '-' }}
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

        <table class="table-bordered"
            style="width: 100%; border-collapse: collapse; font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 10px 0 7px 0;">
            <thead>
                <tr style="background-color:#2f198a; color:#fff;">
                    <th style="width:10%; padding: 8px; text-align:center;">Sr No</th>
                    <th style="padding: 8px; text-align:left;">Product Name</th>
                    <th style="width:15%; padding: 8px; text-align:center;">Ordered Qty</th>
                    <th style="width:15%; padding: 8px; text-align:center;">Delivered Qty</th>
                    <th style="width:15%; padding: 8px; text-align:center;">Pending Qty</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orderItems as $item)
                    <tr>
                        <td style="text-align:center; padding:8px;">{{ $loop->iteration }}</td>
                        <td style="padding:8px; text-align:left;">
                            @php
                                $images = json_decode($item->product->images ?? '[]');
                                $firstImage = !empty($images) && is_array($images) ? $images[0] : null;
                                $base64 = null;

                                if ($firstImage) {
                                    $imagePath = storage_path('app/public/' . $firstImage);
                                    if (file_exists($imagePath)) {
                                        try {
                                            $type = pathinfo($imagePath, PATHINFO_EXTENSION);
                                            $data = file_get_contents($imagePath);
                                            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                                        } catch (Exception $e) {
                                            $base64 = null;
                                        }
                                    }
                                }
                            @endphp

                            @if($base64)
                            <table style="border-collapse: collapse;">
                                <tr>
                                    <td style="padding: 0; vertical-align: middle;">
                                        <img src="{{ $base64 }}" alt="img"
                                            style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; margin-right: 5px;">
                                    </td>
                                    <td style="padding: 0 0 0 5px; vertical-align: middle; white-space: normal; word-wrap: break-word;">
                                        {{ $item->product->full_name ?? $item->product->name ?? 'Product' }}
                                    </td>
                                </tr>
                            </table>
                            @else
                            <span style="white-space: normal; word-wrap: break-word;">
                                {{ $item->product->full_name ?? $item->product->name ?? 'Product' }}
                            </span>
                            @endif
                        </td>

                        <td style="padding:8px; text-align:center;">
                            {{ $item->quantity }}
                        </td>

                        <td style="padding:8px; text-align:center;">
                            {{ $item->delivered_quantity ?? 0 }}
                        </td>

                        <td style="padding:8px; text-align:center;">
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

        <div class="footer-section">
            <!-- Bank Details + Delivery Summary: table layout -->
            <table style="width: 100%; border-collapse: collapse; font-size: 12px; color: #000;">
                <tr>
                    <!-- Bank Details -->
                    <td
                        style="width:50%; border: 1px solid #2f198a; padding: 8px 12px; vertical-align: top; background-color: #eaedf0;">
                        <strong style="display: block; margin-bottom: 1rem; text-transform: uppercase;">Bank
                            Details:</strong>
                        <table style="width:100%; border-collapse: collapse; font-size: 12px; color: inherit;">
                            <tr>
                                <td style="padding: 0 0 5px 0;">Bank Name :</td>
                                <td style="text-align: right; padding: 0 0 5px 0;">
                                    {{ $setting->bank_name ?? 'N/A' }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 0 0 5px 0;">Branch :</td>
                                <td style="text-align: right; padding: 0 0 5px 0;">{{ $setting->branch ?? 'N/A' }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 0 0 5px 0;">A/C No :</td>
                                <td style="text-align: right; padding: 0 0 5px 0;">{{ $setting->ac_no ?? 'N/A' }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 0 0 5px 0;">IFSC Code :</td>
                                <td style="text-align: right; padding: 0 0 5px 0;">
                                    {{ $setting->ifsc_code ?? 'N/A' }}
                                </td>
                            </tr>
                        </table>
                    </td>

                    <!-- Delivery Summary -->
                    <td
                        style="width: 50%; border: 1px solid #2f198a; padding: 8px 12px; vertical-align: top; background-color: #eaedf0;">
                        <strong style="display: block; margin-bottom: 1rem; text-transform: uppercase;">Delivery
                            Summary:</strong>
                        <table style="width: 100%; font-size: 12px; border-collapse: collapse; color: inherit;">
                            <tr>
                                <td style="padding: 0 0 5px 0;">Total Items :</td>
                                <td style="text-align: right; padding: 0 0 5px 0;">
                                    {{ count($orderItems ?? []) }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 0 0 5px 0;">Total Ordered Quantity :</td>
                                <td style="text-align: right; padding: 0 0 5px 0;">
                                    {{ ($orderItems ?? collect())->sum('quantity') }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 0 0 5px 0;">Total Delivered Quantity :</td>
                                <td style="text-align: right; padding: 0 0 5px 0;">
                                    {{ ($orderItems ?? collect())->sum('delivered_quantity') }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 0 0 5px 0;">Total Pending Quantity :</td>
                                <td style="text-align: right; padding: 0 0 5px 0;">
                                    {{ ($orderItems ?? collect())->sum('quantity') - ($orderItems ?? collect())->sum('delivered_quantity') }}
                                </td>
                            </tr>
                        </table>
                    </td>

                </tr>
            </table>

            <table style="width: 100%; border-collapse: collapse; font-size: 12px; color: #000;">
                <tr>
                    <td style="width: 50%; border: 2px solid #dee2e6; padding: 8px 12px; vertical-align: top;">
                        <strong>Remarks :</strong><br>
                        <span>{{ $sales->remarks ?? 'N/A' }}</span>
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
            @if(isset($enable_delivery_thank_you) && $enable_delivery_thank_you == 1 && !empty($delivery_thank_you_message))
            <div style="text-align: center; margin-top: 30px;">
                <h3 style="color: #7367F0; font-size: 16px; margin-bottom: 10px;">Thank You for Your Purchase!</h3>
                <p style="font-size: 12px; color: #555;">
                    Dear {{ $sales->customer_name ?? 'Customer' }},
                    {!! str_replace('[name]', $sales->customer_name ?? 'Customer', $delivery_thank_you_message) !!}
                </p>
            </div>
            @endif
        </div>
    </div>

</body>

</html>
