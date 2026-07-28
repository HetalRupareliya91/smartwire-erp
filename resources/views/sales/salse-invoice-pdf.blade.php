<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Invoice PDF</title>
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
            /* top: 0;
            left: 0; */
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
            margin-top: 0;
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
            <!-- <h3 class="mb-3" style="text-transform: uppercase;">Bill of Supply</h3> -->
            <div style="margin-bottom: 10px; width: 100%; text-align: center;">
                <div style="display: inline-block; width: 49%; text-align: left; vertical-align: top;">
                    <div style="margin-bottom: 8px;">
                        <strong>
                            @if ($sales->quotation_status == 'quotation')
                                QUOTATION NO
                            @elseif ($sales->quotation_status == 'home_quotation')
                                HOME AUTOMATION NO
                            @else
                                INVOICE NO
                            @endif
                            : {{ $sales->order_number ?? '-' }}
                        </strong>
                    </div>
                    <div style="font-size: 11px; color: #555;">
                        <table style="width: auto; border-collapse: collapse;">
                            @if ($sales->quotation_status != 'quotation' && $sales->quotation_status != 'home_quotation')
                            <tr>
                                <td style="width: 110px; padding: 0 0 4px 0; white-space: nowrap;">Order Number</td>
                                <td style="width: 10px; padding: 0 0 4px 0;">:</td>
                                <td style="padding: 0 0 4px 0; white-space: nowrap;">{{ $sales->order_number ?? '-' }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td style="width: 110px; padding: 0 0 4px 0; white-space: nowrap;">
                                    @if ($sales->quotation_status == 'quotation')
                                        Quotation Date
                                    @elseif ($sales->quotation_status == 'home_quotation')
                                        Home Automation Date
                                    @else
                                        Order Date
                                    @endif
                                </td>
                                <td style="width: 10px; padding: 0 0 4px 0;">:</td>
                                <td style="padding: 0 0 4px 0; white-space: nowrap;">{{ !empty($sales->created_at) ? date('d M Y', strtotime($sales->created_at)) : '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div style="display: inline-block; width: 49%; text-align: right; vertical-align: top;">
                    <div style="margin-bottom: 8px;">
                        <strong>GST NO : {{ $setting->gst_num ?? ' -- ' }}</strong>
                    </div>
                    @if($sales->quotation_status != 'quotation' && $sales->quotation_status != 'home_quotation')
                    <div style="font-size: 11px; color: #555;">
                        <table style="width: 100%; border-collapse: collapse; text-align: left; margin-left: auto; width: auto;">
                            <tr>
                                <td style="width: 100px; padding: 0 0 4px 0;">Payment Method</td>
                                <td style="width: 10px; padding: 0 0 4px 0;">:</td>
                                <td style="padding: 0 0 4px 0;">{{ ucfirst($sales->payment_method ?? '-') }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 0 0 4px 0;">Payment Status</td>
                                <td style="padding: 0 0 4px 0;">:</td>
                                <td style="padding: 0 0 4px 0;">{{ ucfirst($sales->payment_status ?? '-') }}</td>
                            </tr>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <table style="width:100%; border-collapse: collapse; font-size: 10px; margin-bottom: 10px;">
            <tr>
                <td
                    style="width:33%; position: relative; padding: 8px 12px; vertical-align: top; background-color: #eaedf0;">
                    <strong style="text-transform: uppercase; display: block; margin-bottom: 8px;">Customer
                        Details:</strong>
                    <table style="width:100%; border-collapse: collapse; font-size: 10px; color: inherit;">
                        <tr>
                            <td style="padding: 0 0 4px 0; width: 50px; vertical-align: top;">Name</td>
                            <td style="padding: 0 0 4px 0; width: 10px; vertical-align: top;">:</td>
                            <td style="text-align: left; padding: 0 0 4px 0; vertical-align: top;">
                                {{ $customer['name'] ?? 'walk-in-customer' }}
                            </td>
                        </tr>
                        @if (!empty($customer['phone']))
                            <tr>
                                <td style="padding: 0 0 4px 0; vertical-align: top;">Phone</td>
                                <td style="padding: 0 0 4px 0; vertical-align: top;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0; vertical-align: top;">{{ $customer['phone'] }}</td>
                            </tr>
                        @endif
                        @if (!empty($customer['email']))
                            <tr>
                                <td style="padding: 0 0 4px 0; vertical-align: top;">Email</td>
                                <td style="padding: 0 0 4px 0; vertical-align: top;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0; vertical-align: top;">{{ $customer['email'] }}</td>
                            </tr>
                        @endif
                        @if (!empty($customer['address']))
                            <tr>
                                <td style="padding: 0 0 4px 0; vertical-align: top;">Address</td>
                                <td style="padding: 0 0 4px 0; vertical-align: top;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0; vertical-align: top;">{{ $customer['address'] }}</td>
                            </tr>
                        @endif
                        @if (!empty($customer['gst_num']))
                            <tr>
                                <td style="padding: 0 0 4px 0; vertical-align: top;">GST</td>
                                <td style="padding: 0 0 4px 0; vertical-align: top;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0; vertical-align: top;">{{ $customer['gst_num'] }}</td>
                            </tr>
                        @endif
                        @if (!empty($customer['pan_num']))
                            <tr>
                                <td style="padding: 0 0 4px 0; vertical-align: top;">PAN</td>
                                <td style="padding: 0 0 4px 0; vertical-align: top;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0; vertical-align: top;">{{ $customer['pan_num'] }}</td>
                            </tr>
                        @endif
                    </table>

                    <!-- Half vertical line -->
                    <div style="position: absolute; right: 0; top: 2%; height: 11%; border-right: 1px solid #2f198a;">
                    </div>
                </td>

                <!-- Vehicle Details -->
                <td
                    style="width:33%; position: relative; padding: 8px 12px; vertical-align: top; background-color: #eaedf0;">
                    <strong style="text-transform: uppercase; display: block; margin-bottom: 8px;">Company
                        Details:</strong>
                    <table style="width:100%; border-collapse: collapse; font-size: 10px; color: inherit;">
                        @if (!empty($setting->name))
                            <tr>
                                <td style="padding: 0 0 4px 0; width: 50px; vertical-align: top;">Name</td>
                                <td style="padding: 0 0 4px 0; width: 10px; vertical-align: top;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0; vertical-align: top;">{{ $setting->name }}</td>
                            </tr>
                        @endif

                        @if (!empty($setting->email))
                            <tr>
                                <td style="padding: 0 0 4px 0; vertical-align: top;">Email</td>
                                <td style="padding: 0 0 4px 0; vertical-align: top;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0; vertical-align: top;">{{ $setting->email }}</td>
                            </tr>
                        @endif

                        @if (!empty($setting->phone))
                            <tr>
                                <td style="padding: 0 0 4px 0; vertical-align: top;">Phone</td>
                                <td style="padding: 0 0 4px 0; vertical-align: top;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0; vertical-align: top;">{{ $setting->phone }}</td>
                            </tr>
                        @endif

                        @if (!empty($setting->address))
                            <tr>
                                <td style="padding: 0 0 4px 0; vertical-align: top;">Address</td>
                                <td style="padding: 0 0 4px 0; vertical-align: top;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0; vertical-align: top;">{{ $setting->address }}</td>
                            </tr>
                        @endif

                        @if (!empty($setting->gst_num))
                            <tr>
                                <td style="padding: 0 0 4px 0; vertical-align: top;">GST</td>
                                <td style="padding: 0 0 4px 0; vertical-align: top;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0; vertical-align: top;">{{ $setting->gst_num }}</td>
                            </tr>
                        @endif
                    </table>

                </td>


                
            </tr>
        </table>


        {{-- Product Table -- Only show if products exist --}}
        @if(isset($orderItems) && $orderItems->isNotEmpty())
        <div class="text-center">
            <h4 style="text-transform: uppercase;">Product</h4>
        </div>

        <table class="table-bordered"
            style="width: 100%; border-collapse: collapse; font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 5px 0 5px 0;">
            <thead>
                <tr style="background-color:#2f198a; color:#fff;">
                    <th style="width:5%; padding: 8px; text-align:center;">Sr No</th>
                    <th style="width:38%; padding: 8px; text-align:left;">Product Name</th>
                    <th style="width:10%; padding: 8px; text-align:right;">Price</th>
                    <th style="width:8%; padding: 8px; text-align:center;">QTY</th>
                    <th style="width:10%; padding: 8px; text-align:right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orderItems as $item)
                    <tr>
                        <td style="text-align:center; padding:8px;">{{ $loop->iteration }}</td>
                        <td style="padding:8px; text-align:left;">
                            @php
                                $images = json_decode($item->product->images ?? '[]');
                                $firstImage = !empty($images) ? $images[0] : null;
                                $base64 = null;

                                if (isset($sales) && $sales->quotation_status == 'home_quotation') {
                                    $imagePath = public_path('admin/assets/img/icons/product.svg');
                                } else if ($firstImage) {
                                    $imagePath = storage_path('app/public/' . $firstImage);
                                } else {
                                    $imagePath = public_path('admin/assets/img/product/noimage.png');
                                }

                                if (file_exists($imagePath)) {
                                    $type = pathinfo($imagePath, PATHINFO_EXTENSION);
                                    $data = file_get_contents($imagePath);
                                    $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                                }
                            @endphp

                            <table style="border-collapse: collapse;">
                                <tr>
                                    @if (!(isset($sales) && $sales->quotation_status == 'home_quotation'))
                                    <td style="padding: 0; vertical-align: middle;">
                                        <img src="{{ $base64 }}" alt="img"
                                            style="width: 85px; height: 85px; object-fit: cover; border-radius: 4px; margin-right: 5px;">
                                    </td>
                                    @endif
                                    <td style="padding: 0 0 0 5px; vertical-align: middle;">
                                        @php
                                            $productName = $item->product->full_name ?? $item->product->name ?? 'Product';
                                            $hasConfig = !empty($item->product->configuration_json);
                                            // Only re-compose name if stored name is the old generic placeholder
                                            $nameIsGeneric = (strcasecmp(trim($item->product->name ?? ''), 'Custom Product') === 0);
                                            if (isset($sales) && ($sales->quotation_status == 'home_quotation' || $hasConfig || $nameIsGeneric) && $nameIsGeneric) {
                                                $parts = [];
                                                $seriesName = $item->product->category->name ?? '';
                                                if (!empty($seriesName)) {
                                                    $parts[] = preg_replace('/\s*Series\s*/i', '', $seriesName);
                                                }
                                                if (!empty($item->product->frame_material)) $parts[] = $item->product->frame_material;
                                                if (!empty($item->product->module)) $parts[] = $item->product->module;
                                                if (!empty($item->product->socket)) $parts[] = $item->product->socket;
                                                if (!empty($item->product->frame_color)) $parts[] = $item->product->frame_color;
                                                
                                                if (count($parts) > 0) {
                                                    $productName = implode('  ', $parts);
                                                }
                                            }
                                        @endphp
                                        <strong>{{ $productName }}</strong>
                                        @if(isset($sales) && ($sales->quotation_status == 'home_quotation' || $hasConfig || $item->product->name == 'Custom Product'))
                                            @if((($item->discount ?? 0) > 0 || ($item->discount_amount ?? 0) > 0))
                                            <div style="font-size: 10px; color: #28c76f; margin-top: 2px; font-weight: bold;">
                                                Disc: {{ (float)($item->discount ?? 0) }}% (Amt: {{ ($setting->currency_position === 'left' ? $setting->currency_symbol : '') . number_format($item->discount_amount ?? 0, 2) . ($setting->currency_position === 'right' ? $setting->currency_symbol : '') }})
                                            </div>
                                            @endif
                                            @php
                                                $configMap = [
                                                    'conf_switches_6a' => '6A SW',
                                                    'conf_switches_16a' => '16A SW',
                                                    'conf_switch_2way' => 'TW SW',
                                                    'conf_switches_heavy' => 'HV SW',
                                                    'conf_switches_curtain' => 'Curtain SW',
                                                    'conf_switch_dimmer_2' => '2DIM SW',
                                                    'conf_socket_6a' => '6A SK',
                                                    'conf_socket_16a' => '16A SK',
                                                    'conf_fan_reg' => 'Fan Regulator',
                                                    'conf_door_bell' => 'Door Bell',
                                                    'conf_scene_ctrl' => 'SC',
                                                    'conf_panel_color' => 'Panel Color',
                                                    'conf_frame_color' => 'Frame Color',
                                                    'conf_icon_color' => 'Icon Color',
                                                    'conf_door_lock' => 'Digital Door Lock',
                                                    'conf_room' => 'Room',
                                                    'conf_location_in_room' => 'Location',
                                                    'conf_custom_icon' => 'Custom Icon',
                                                    'conf_technology' => 'Technology',
                                                    'conf_curtain_motor' => 'Curtain Motor',
                                                    'conf_curtain_type' => 'Type',
                                                    'conf_curtain_capacity' => 'Capacity',
                                                    'conf_curtain_track_type' => 'Curtain Track Type',
                                                    'conf_track_size' => 'Track Size'
                                                ];
                                                $details = [];
                                                
                                                $prodConfig = [];
                                                $confJson = $item->product->configuration_json ?? null;
                                                if (!empty($confJson)) {
                                                    $prodConfig = is_string($confJson) ? json_decode($confJson, true) : $confJson;
                                                }
                                                
                                                $keyMapping = [
                                                    'conf_switches_6a' => 'switches_6a',
                                                    'conf_switches_16a' => 'switches_16a',
                                                    'conf_switch_2way' => 'switches_2way',
                                                    'conf_switches_heavy' => 'switches_heavy',
                                                    'conf_switches_curtain' => 'switches_curtain',
                                                    'conf_switch_dimmer_2' => 'switch_dimmer_2',
                                                    'conf_socket_6a' => 'socket_6a',
                                                    'conf_socket_16a' => 'socket_16a',
                                                    'conf_fan_reg' => 'fan_reg',
                                                    'conf_door_bell' => 'door_bell',
                                                    'conf_scene_ctrl' => 'scene_ctrl',
                                                    'conf_panel_color' => 'panel_color',
                                                    'conf_frame_color' => 'frame_color',
                                                    'conf_icon_color' => 'icon_color',
                                                    'conf_door_lock' => 'door_lock',
                                                    'conf_room' => 'room',
                                                    'conf_location_in_room' => 'location_in_room',
                                                    'conf_custom_icon' => 'custom_icon',
                                                    'conf_technology' => 'technology',
                                                    'conf_curtain_motor' => 'curtain_motor',
                                                    'conf_curtain_type' => 'curtain_type',
                                                    'conf_curtain_capacity' => 'curtain_capacity',
                                                    'conf_curtain_track_type' => 'curtain_track_type',
                                                    'conf_track_size' => 'track_size'
                                                ];
                                                
                                                foreach ($configMap as $key => $label) {
                                                    $val = $item->$key ?? null;
                                                    if ($val === null || $val === '') {
                                                        $prodKey = $keyMapping[$key] ?? '';
                                                        $val = $prodConfig[$prodKey] ?? null;
                                                    }
                                                    
                                                    if ($val !== null && $val !== '' && $val !== '0' && $val !== 0 && $val !== 'No' && $val !== 'DC') {
                                                        $details[] = "{$label}: {$val}";
                                                    }
                                                }
                                                
                                                if ($item->is_wifi) {
                                                    $wifiPrice = $item->wifi_price ?: 1275;
                                                    $details[] = "Wifi: {$wifiPrice}";
                                                }
                                            @endphp
                                            @if(!empty($details))
                                                <div style="font-size: 10px; margin-top: 4px; line-height: 1.4; white-space: normal; word-break: break-word;">
                                                    {!! implode(' | ', $details) !!}
                                                </div>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </td>

                        <td style="padding:8px; text-align:right;">
                            @if ($setting->currency_position === 'right')
                                {{ $item->price }}{{ $setting->currency_symbol }}
                            @else
                                {{ $setting->currency_symbol }}{{ $item->price }}
                            @endif
                        </td>

                        <td style="padding:8px; text-align:center;">
                            {{ $item->quantity }}
                        </td>

                        <td style="padding:8px; text-align:right;">
                            @if ($setting->currency_position === 'right')
                                {{ $item->total_amount }}{{ $setting->currency_symbol }}
                            @else
                                {{ $setting->currency_symbol }}{{ $item->total_amount }}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        {{-- Labour Items Table --}}
        @if(isset($labourItems) && $labourItems->isNotEmpty())
        <div class="text-center" style="margin-top: 5px;">
            <h4 style="text-transform: uppercase;">Labour Items</h4>
        </div>

        <table class="table-bordered"
            style="width: 100%; border-collapse: collapse; font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 5px 0 5px 0;">
            <thead>
                <tr style="background-color:#2f198a; color:#fff;">
                    <th style="width:8%; padding: 8px; text-align:center;">Sr No</th>
                    <th style="width:38%; padding: 8px; text-align:left;">Labour Item</th>
                    <th style="width:10%; padding: 8px; text-align:right;">Price</th>
                    <th style="width:8%; padding: 8px; text-align:center;">QTY</th>
                    <th style="width:10%; padding: 8px; text-align:right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($labourItems as $item)
                    <tr>
                        <td style="text-align:center; padding:8px;">{{ $loop->iteration }}</td>
                        <td style="padding:8px; text-align:left;">
                            {{ $item->labourItem->item_name ?? 'Labour Item' }}
                        </td>
                        <td style="padding:8px; text-align:right;">
                            @if ($setting->currency_position === 'right')
                                {{ number_format((float)($item->price ?? 0), 2) }}{{ $setting->currency_symbol }}
                            @else
                                {{ $setting->currency_symbol }}{{ number_format((float)($item->price ?? 0), 2) }}
                            @endif
                        </td>
                        <td style="padding:8px; text-align:center;">
                            {{ $item->qty ?? 0 }}
                        </td>
                        <td style="padding:8px; text-align:right;">
                            @php
                                $total = ($item->qty ?? 0) * ($item->price ?? 0);
                            @endphp
                            @if ($setting->currency_position === 'right')
                                {{ number_format((float)$total, 2) }}{{ $setting->currency_symbol }}
                            @else
                                {{ $setting->currency_symbol }}{{ number_format((float)$total, 2) }}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        @php
            // 1. Calculate Products Subtotal
            $productsSubtotal = 0;
            if (isset($orderItems) && !empty($orderItems)) {
                foreach ($orderItems as $item) {
                    $productsSubtotal += ($item->total_amount ?? 0);
                }
            }

            // 2. Calculate labor cost
            $labourCost = 0;
            if (isset($labourItems) && $labourItems->isNotEmpty()) {
                foreach ($labourItems as $item) {
                    $labourCost += ($item->qty ?? 0) * ($item->price ?? 0);
                }
            }

            // 3. Discount (on Products only)
            $discountAmount = $sales->discount_amount ?? 0;
            $discountPercentage = $productsSubtotal > 0 ? ($discountAmount / $productsSubtotal) * 100 : 0;
            $discountPercentage = round($discountPercentage, 2);

            // 4. Products After Discount
            $productsAfterDiscount = $productsSubtotal - $discountAmount;

            // 5. Taxes (calculated on products after discount)
            $totalTaxAmount = 0;
            // We use taxDetails1 if available, but we should ensure it reflects the calculation on productsAfterDiscount
            // For the PDF, if it's already calculated in the controller, we might just sum it.
            // But if we want to be safe and match the requested logic exactly:
            if (isset($taxDetails1) && !empty($taxDetails1)) {
                foreach ($taxDetails1 as $key => $tax) {
                    $taxAmount = ($productsAfterDiscount * $tax['rate']) / 100;
                    $taxDetails1[$key]['amount'] = $taxAmount;
                    $taxDetails1[$key]['formatted_amount'] = ($setting->currency_symbol ?? '₹') . number_format($taxAmount, 2);
                    $totalTaxAmount += $taxAmount;
                }
            }

            // 6. Final total
            $shippingCharge = ($sales->shipping ?? 0);
            $grandTotal = $productsAfterDiscount + $labourCost + $shippingCharge + $totalTaxAmount;

            function convertNumberToWords($number)
            {
                $hyphen = '-';
                $conjunction = ' and ';
                $negative = 'negative ';
                $dictionary = [
                    0 => 'zero',
                    1 => 'one',
                    2 => 'two',
                    3 => 'three',
                    4 => 'four',
                    5 => 'five',
                    6 => 'six',
                    7 => 'seven',
                    8 => 'eight',
                    9 => 'nine',
                    10 => 'ten',
                    11 => 'eleven',
                    12 => 'twelve',
                    13 => 'thirteen',
                    14 => 'fourteen',
                    15 => 'fifteen',
                    16 => 'sixteen',
                    17 => 'seventeen',
                    18 => 'eighteen',
                    19 => 'nineteen',
                    20 => 'twenty',
                    30 => 'thirty',
                    40 => 'forty',
                    50 => 'fifty',
                    60 => 'sixty',
                    70 => 'seventy',
                    80 => 'eighty',
                    90 => 'ninety',
                ];

                if (!is_numeric($number)) {
                    return false;
                }

                if ($number < 0) {
                    return $negative . convertNumberToWords(abs($number));
                }

                $string = '';
                if ($number < 21) {
                    $string = $dictionary[$number];
                } elseif ($number < 100) {
                    $tens = ((int) ($number / 10)) * 10;
                    $units = $number % 10;
                    $string = $dictionary[$tens];
                    if ($units) {
                        $string .= $hyphen . $dictionary[$units];
                    }
                } elseif ($number < 1000) {
                    $hundreds = (int) ($number / 100);
                    $remainder = $number % 100;
                    $string = $dictionary[$hundreds] . ' hundred';
                    if ($remainder) {
                        $string .= $conjunction . convertNumberToWords($remainder);
                    }
                } else {
                    $baseUnits = [10000000 => 'crore', 100000 => 'lakh', 1000 => 'thousand'];
                    foreach ($baseUnits as $divisor => $label) {
                        if ($number >= $divisor) {
                            $units = (int) ($number / $divisor);
                            $remainder = $number % $divisor;
                            $string = convertNumberToWords($units) . ' ' . $label;
                            if ($remainder) {
                                $string .= $conjunction . convertNumberToWords($remainder);
                            }
                            break;
                        }
                    }
                }
                return $string;
            }

            // Ensure we have a valid numeric value for amount in words
            $numericValue = is_numeric($grandTotal) ? $grandTotal : 0;

            // Now convert the number to words
            $amountInWords = ucwords(convertNumberToWords((int)$numericValue)) . ' Rupees';

        @endphp
        @php
            $globalConfigDetails = [];
            // 1. Try product JSON
            if (!empty($sales->configuration_json) && $sales->configuration_json !== 'null') {
                $decodedConfig = json_decode($sales->configuration_json, true);
                if (is_array($decodedConfig) && count($decodedConfig) > 0) {
                    $mapping = [
                        'switches_6a' => 'Switches (6A)',
                        'switches_16a' => 'Switches (16A)',
                        'switch_2way' => '2Way Switch',
                        'switches_heavy' => 'HV Switches',
                        'switches_curtain' => 'Curtain Switches',
                        'switch_dimmer_2' => '2 Dimmer Switch',
                        'socket_6a' => 'Socket (6A)',
                        'socket_16a' => 'Socket (16A)',
                        'fan_reg' => 'Fan Regulator',
                        'door_bell' => 'Door Bell',
                        'scene_ctrl' => 'Scene Ctrl',
                        'panel_color' => 'Panel Color',
                        'frame_color' => 'Frame Color',
                        'door_lock' => 'Digital Door Lock',
                        'room' => 'Room',
                        'location_in_room' => 'Location in Room',
                        'custom_icon' => 'Custom Icon',
                        'technology' => 'Technology'
                    ];
                    
                    foreach ($mapping as $key => $label) {
                        if (!empty($decodedConfig[$key])) {
                            $globalConfigDetails[] = $label . ': ' . $decodedConfig[$key];
                        }
                    }
                }
            }
            // 2. Try QuotationConfiguration fallback for old orders
            if (empty($globalConfigDetails) && isset($sales) && $sales->id) {
                $orderConfig = \App\Models\QuotationConfiguration::where('order_id', $sales->id)->first();
                if ($orderConfig) {
                    $mapping = [
                        'switches_6a' => 'Switches (6A)',
                        'switches_16a' => 'Switches (16A)',
                        'switch_2way' => '2Way Switch',
                        'switches_heavy' => 'HV Switches',
                        'switches_curtain' => 'Curtain Switches',
                        'switch_dimmer_2' => '2 Dimmer Switch',
                        'socket_6a' => 'Socket (6A)',
                        'socket_16a' => 'Socket (16A)',
                        'fan_reg' => 'Fan Regulator',
                        'door_bell' => 'Door Bell',
                        'scene_ctrl' => 'Scene Ctrl',
                        'panel_color' => 'Panel Color',
                        'frame_color' => 'Frame Color',
                        'door_lock' => 'Digital Door Lock',
                        'room' => 'Room',
                        'location_in_room' => 'Location in Room',
                        'custom_icon' => 'Custom Icon',
                        'technology' => 'Technology'
                    ];
                    foreach ($mapping as $key => $label) {
                        if (!empty($orderConfig->$key)) {
                            $globalConfigDetails[] = $label . ': ' . $orderConfig->$key;
                        }
                    }
                }
            }
        @endphp
        
        {{-- @if(count($globalConfigDetails) > 0 && isset($sales) && $sales->quotation_status !== 'quotation')
            <div style="margin: 10px 0; padding: 10px; border: 1px solid #ddd; background-color: #f9f9f9; border-radius: 4px; font-size: 11px; color: #333;">
                <!-- <strong style="display: block; margin-bottom: 5px; color: #2f198a; text-transform: uppercase;">Configuration Details:</strong> -->
                {{ implode(' | ', $globalConfigDetails) }}
            </div>
        @endif --}}

         <div class="footer-section">
            <!-- Bank Details + Totals: table layout -->
            <table style="width: 100%; border-collapse: collapse; font-size: 12px; color: #000;">
                <tr>
                    <!-- Bank Details -->
                    <td
                        style="width:50%; border: 1px solid #2f198a; padding: 8px 12px; vertical-align: top; background-color: #eaedf0;">
                        <strong style="display: block; margin-bottom: 8px; text-transform: uppercase;">Bank
                            Details:</strong>
                        <table style="width:100%; border-collapse: collapse; font-size: 11px; color: inherit;">
                            <tr>
                                <td style="padding: 0 0 4px 0; width: 80px;">Bank Name</td>
                                <td style="padding: 0 0 4px 0; width: 10px;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0;">
                                    {{ $setting->bank_name ?? 'N/A' }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 0 0 4px 0;">Branch</td>
                                <td style="padding: 0 0 4px 0;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0;">{{ $setting->branch ?? 'N/A' }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 0 0 4px 0;">A/C No</td>
                                <td style="padding: 0 0 4px 0;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0;">{{ $setting->ac_no ?? 'N/A' }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 0 0 4px 0;">IFSC Code</td>
                                <td style="padding: 0 0 4px 0;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0;">
                                    {{ $setting->ifsc_code ?? 'N/A' }}
                                </td>
                            </tr>
                        </table>
                    </td>

                    <!-- Totals -->
                    <td
                        style="width: 50%; border: 1px solid #2f198a; padding: 8px 12px; vertical-align: top; background-color: #eaedf0;">
                        <table style="width: 100%; font-size: 11px; border-collapse: collapse; color: inherit;">
                            <tr>
                                <td style="padding: 0 0 4px 0; width: 120px;">Subtotal (Products)</td>
                                <td style="padding: 0 0 4px 0; width: 10px;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0;">
                                    {{ $setting->currency_symbol ?? '₹' }}{{ number_format((float)($productsSubtotal ?? 0), 2) }}
                                </td>
                            </tr>

                            <tr>
                                <td style="padding: 0 0 4px 0;">Discount Amount</td>
                                <td style="padding: 0 0 4px 0;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0;">
                                   
                                    {{ $setting->currency_symbol ?? '₹' }}{{ number_format((float)($discountAmount ?? 0), 2) }}
                                </td>
                            </tr>

                            <tr>
                                <td style="padding: 0 0 4px 0;">Price After Discount</td>
                                <td style="padding: 0 0 4px 0;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0;">
                                    {{ $setting->currency_symbol ?? '₹' }}{{ number_format((float)($productsAfterDiscount ?? 0), 2) }}
                                </td>
                            </tr>

                           

                            @if (isset($sales->gst_option) && $sales->gst_option === 'with_gst' && isset($taxDetails1) && !empty($taxDetails1))
                                @foreach ($taxDetails1 as $tax)
                                    <tr>
                                        <td style="padding: 0 0 4px 0;">{{ $tax['name'] }} Tax ({{ $tax['rate'] }}%)</td>
                                        <td style="padding: 0 0 4px 0;">:</td>
                                        <td style="text-align: left; padding: 0 0 4px 0;">
                                            {{ $tax['formatted_amount'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
 <tr>
                                <td style="padding: 0 0 4px 0;">Labour Cost</td>
                                <td style="padding: 0 0 4px 0;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0;">
                                    {{ $setting->currency_symbol ?? '₹' }}{{ number_format((float)$labourCost, 2) }}
                                </td>
                            </tr>

                            @if(isset($sales->shipping) && $sales->shipping > 0)
                            <tr>
                                <td style="padding: 0 0 4px 0;">Shipping Cost</td>
                                <td style="padding: 0 0 4px 0;">:</td>
                                <td style="text-align: left; padding: 0 0 4px 0;">
                                    {{ $setting->currency_symbol ?? '₹' }}{{ number_format((float)($sales->shipping ?? 0), 2) }}
                                </td>
                            </tr>
                            @endif
                            <tr>
                                <td style="padding: 0 0 4px 0;"><strong>Grand Total</strong></td>
                                <td style="padding: 0 0 4px 0;"><strong>:</strong></td>
                                <td style="text-align: left; padding: 0 0 4px 0;"><strong>
                                    {{ $setting->currency_symbol ?? '₹' }}{{ number_format((float)($grandTotal ?? 0), 2) }}
                                </strong></td>
                            </tr>
                        </table>
                    </td>

                </tr>
            </table>

            <table style="width: 100%; border-collapse: collapse; font-size: 11px; color: #000;">
                <tr>
                    <td style="width: 65%; border: 1px solid #2f198a; padding: 8px 12px; vertical-align: middle;">
                        <strong>Amount in Words:</strong> {{ $amountInWords }} Only
                    </td>
                    <td
                        style="width: 35%; border: 1px solid #2f198a; padding: 8px 12px; text-align: right; vertical-align: middle; background-color:#2f198a; color:#fff;">
                        <strong style="font-size: 13px;">Grand Total : {{ $setting->currency_symbol ?? '₹' }}{{ number_format((float)($grandTotal ?? 0), 2) }}</strong>
                    </td>
                </tr>
            </table>

            <table style="width: 100%; border-collapse: collapse; font-size: 11px; color: #000; margin-top: 5px;">
                <tr>
                    <!-- Remarks -->
                    <td style="width: 50%; border: 1px solid #2f198a; padding: 8px 12px; vertical-align: top;">
                        <strong>Remarks :</strong><br>
                        @php
                            $displayRemarks = $sales->remarks ?? '';
                            $configIndex = strpos($displayRemarks, '--- Configuration Details ---');
                            if ($configIndex !== false) {
                                $displayRemarks = trim(substr($displayRemarks, 0, $configIndex));
                            }
                            $displayRemarks = $displayRemarks ?: 'N/A';
                        @endphp
                        <span style="color: #555;">{!! nl2br(e($displayRemarks)) !!}</span>
                    </td>

                    <!-- Authorized Signatory -->
                    <td
                        style="width: 50%; border: 1px solid #2f198a; padding: 8px 12px; text-align: right; vertical-align: top;">
                        <p style="margin: 0;">For, <strong>{{ $setting->name ?? 'SMARTWIRE' }}</strong></p>
                        <br><br><br>
                        <div style="margin-top: 10px;">
                            <hr style="width: 131px; margin-left: 216px; border: 0.5px solid #000;">
                            <strong>Authorized Signatory</strong>
                        </div>
                    </td>
                </tr>
            </table>

            <!-- Invoice Thank You Message -->
            @if(isset($enable_invoice_thank_you) && $enable_invoice_thank_you == 1 && !empty($invoice_thank_you_message))
            <div style="text-align: center; margin-top: 20px;">
                {{-- ✅ Dynamic Title --}}
                <h3 style="color: #2f198a; font-size: 16px; margin-bottom: 5px;">
                    {{ ($sales->quotation_status === 'quotation')
                        ? 'Thank You for Your Interest!'
                        : 'Thank You for Your Purchase!' }}
                </h3>

                {{-- ✅ Message with [name] replacement --}}
                <p style="font-size: 11px; color: #555; margin: 0;">
                    {!! str_replace('[name]', $customer['name'] ?? 'Customer', $invoice_thank_you_message) !!}
                </p>
            </div>
            @endif
        </div>
    </div>

</body>

</html>
