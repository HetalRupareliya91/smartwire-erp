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
            margin: 0;
            padding: 0;
        }

        .invoice-box {
            max-width: 100%;
            margin: auto;
            padding: 10px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15);
            font-size: 12px;
            line-height: 18px;
            color: #555;
        }

        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: left;
        }

        .invoice-box table td {
            padding: 5px;
            vertical-align: top;
        }

        .invoice-box table tr.top table td {
            padding-bottom: 20px;
        }

        .invoice-box table tr.heading td {
            background: #f3f2f7;
            font-weight: 600;
            color: #5E5873;
            font-size: 14px;
            padding: 10px;
        }

        .invoice-box table tr.item td {
            border-bottom: 1px solid #eee;
        }

        .invoice-box table tr.item.last td {
            border-bottom: none;
        }

        .invoice-box table tr.total td:nth-child(2) {
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .mb-20 {
            margin-bottom: 20px;
        }

        .section-title {
            background: #f3f3f3;
            font-weight: bold;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            z-index: 1000;
        }

        .print-button:hover {
            background-color: #0056b3;
        }

        @media print {
            .print-button {
                display: none;
            }
        }
    </style>
</head>

<body>
    <button class="print-button" onclick="window.print()">Print Challan</button>
    
    <div class="invoice-box">
        <!-- Header -->
        <table style="width:100%; border-collapse:collapse; margin-bottom:5px;">
            <tr>
                <!-- Logo -->
                <td style="width:50%; text-align:left; vertical-align:top;">
                    @if($setting && $setting->logo)
                        <img src="{{ storage_path('app/public/' . $setting->logo) }}" 
                             style="height:60px; max-width:120px;">
                    @else
                        <img src="{{ public_path('/admin/assets/img/weblogo.jpeg') }}" 
                             style="height:60px; max-width:120px;">
                    @endif
                </td>

                <!-- Company Info -->
                <td style="width:50%; text-align:right; vertical-align:top; font-size:13px; line-height:1.4;">
                    <b>{{ $setting->name ?? '' }}</b><br>
                    {{ $setting->address ?? '' }}<br>
                    Phone : {{ $setting->phone ?? '' }} | Email : {{ $setting->email ?? '' }}
                </td>
            </tr>
        </table>

        <!-- Separator line -->
        <hr style="border:0; border-top:1px solid #000; margin:5px 0;">

        <!-- Delivery Challan Title -->
        <div style="text-align:center; font-weight:bold; font-size:16px; margin:5px 0;">
            Delivery Challan
        </div>

        <!-- Challan No / Date -->
        <table style="width:100%; border-collapse:collapse; margin-bottom:10px;">
            <tr>
                <td style="width:50%; text-align:left; font-size:13px; padding:4px;">
                    <b>CHALLAN NO :</b> DC{{ $sales->id ?? '' }}
                </td>
                <td style="width:50%; text-align:right; font-size:13px; padding:4px;">
                    <b>DATE :</b> {{ $sales->created_at ? date('d M Y', strtotime($sales->created_at)) : '' }}
                </td>
            </tr>
        </table>

        <!-- Info Section -->
        <table class="invoice-box" style="width:100%; border-collapse:collapse; border:1px solid #000;">
            <tr>
                <!-- Customer Details -->
                <td style="width:33%; padding:10px; vertical-align:top; border-right:1px solid #000;">
                    <b>Customer Details:</b><br>
                    Name : {{ $sales->customer_name }}<br>
                    Email : {{ $sales->customer_email }}<br>
                    Phone : {{ $sales->customer_phone }}<br>
                    Address : {{ $sales->customer_address }}, {{ $sales->customer_city }}, {{ $sales->customer_country }}<br>
                    GST No : {{ $sales->customer_gst_number }}<br>
                    PAN No : {{ $sales->customer_pan_number }}
                </td>

                <!-- Company Info -->
                <td style="width:33%; padding:10px; vertical-align:top; border-right:1px solid #000;">
                    <b>Company Info:</b><br>
                    {{ $setting->name ?? '' }}<br>
                    {{ $setting->email ?? '' }}<br>
                    {{ $setting->phone ?? '' }}<br>
                    {{ $setting->address ?? '' }}<br>
                    GST : {{ $setting->gst_num ?? '' }}
                </td>

                <!-- Order Info -->
                <td style="width:34%; padding:10px; vertical-align:top;">
                    <b>Order Info:</b><br>
                    Order Number: {{ $sales->order_number ?? '' }}<br>
                    Order Date: {{ $sales->created_at ? date('d M Y', strtotime($sales->created_at)) : '' }}<br>
                    Order Status: {{ ucfirst($sales->status ?? '') }}<br>
                    Payment Status: {{ ucfirst($sales->payment_status ?? 'Pending') }}<br>
                    Payment Method: {{ ucfirst($sales->payment_method ?? 'Pending') }}<br> 
                </td>
            </tr>
        </table>

        <br>

        <!-- Delivery Items Table -->
        <table class="invoice-box">
            <tr class="section-title">
                <td>Sr No</td>
                <td>Product Name</td>
                <td class="center">Ordered QTY</td>
                <td class="center">Delivered QTY</td>
                <td class="center">Pending QTY</td>
                <td class="right">Price</td>
                <td class="right">Subtotal</td>
            </tr>
            @foreach ($orderItems as $i => $item) 
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $item->product->name ?? 'Product' }}</td>
                <td class="center">{{ $item->quantity }}</td>
                <td class="center">{{ $item->delivered_quantity ?? 0 }}</td>
                <td class="center">{{ $item->quantity - ($item->delivered_quantity ?? 0) }}</td>
                <td class="right">
                    @if ($setting->currency_position === 'right')
                        {{ number_format($item->price, 2) }}{{ $setting->currency_symbol }}
                    @else
                        {{ $setting->currency_symbol }}{{ number_format($item->price, 2) }}
                    @endif
                </td>
                <td class="right">
                    @if ($setting->currency_position === 'right')
                        {{ number_format($item->total_amount, 2) }}{{ $setting->currency_symbol }}
                    @else
                        {{ $setting->currency_symbol }}{{ number_format($item->total_amount, 2) }}
                    @endif
                </td>
            </tr>
            @endforeach
        </table>

        <br>

        <!-- Delivery Details Table -->
        @if(count($deliveries) > 0)
        <div style="margin-top: 20px;">
            <h3>Delivery Details</h3>
            <table class="invoice-box">
                <tr class="section-title">
                    <td>Sr No</td>
                    <td>Product Name</td>
                    <td class="center">Delivery Date</td>
                    <td class="center">Delivered By</td>
                    <td class="center">Delivered QTY</td>
                    <td class="right">Status</td>
                </tr>
                @foreach ($deliveries as $i => $delivery) 
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $delivery->product ? $delivery->product->name : 'N/A' }}</td>
                    <td class="center">{{ $delivery->delivered_at ? date('d M Y H:i', strtotime($delivery->delivered_at)) : 'N/A' }}</td>
                    <td class="center">{{ $delivery->delivered_by ?? 'N/A' }}</td>
                    <td class="center">{{ $delivery->delivered_quantity }}</td>
                    <td class="right">{{ ucfirst($delivery->status) }}</td>
                </tr>
                @endforeach
            </table>
        </div>
        @endif

        <br>

        <!-- Totals -->
        <table class="invoice-box" style="width: 300px; margin-left:auto;">
            <tr>
                <td>Subtotal</td>
                <td class="right">
                    @if ($setting->currency_position === 'right')
                        {{ number_format($totalAmount, 2) }}{{ $setting->currency_symbol }}
                    @else
                        {{ $setting->currency_symbol }}{{ number_format($totalAmount, 2) }}
                    @endif
                </td>
            </tr>
            <tr class="section-title">
                <td>Total</td>
                <td class="right">
                    @if ($setting->currency_position === 'right')
                        {{ number_format($totalAmount, 2) }}{{ $setting->currency_symbol }}
                    @else
                        {{ $setting->currency_symbol }}{{ number_format($totalAmount, 2) }}
                    @endif
                </td>
            </tr>
        </table>

        <br>

        <!-- Footer -->
        <table class="no-border" style="width:100%; margin-top:50px;">
            <tr>
                <td>
                    <b>Remarks :</b> {{ $sales->remarks ?? 'N/A' }}
                </td>
                <td class="right">
                    For, {{ $setting->name ?? 'Company' }}<br><br><br>
                    (Authorized Signatory)
                </td>
            </tr>
        </table>
    </div>
</body>

</html>