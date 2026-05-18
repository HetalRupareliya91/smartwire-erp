<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Products PDF</title>
    <style>
        @page {
            size: A4;
            margin: 1mm 1mm;
        }
        
        /* Page break for table rows to prevent memory issues */
        tr {
            page-break-inside: avoid;
        }
        
        /* Allow page breaks between table rows for large datasets */
        tbody tr {
            page-break-inside: auto;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px; /* Smaller font to reduce memory */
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
            padding: 2px 4px; /* Reduced padding to save memory */
            font-size: 9px; /* Smaller font size */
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
            width: 95%;
            position: fixed;
            bottom: 45px;
            left: 20px;
            right: 0;
        }
    </style>
</head>

<body>
    {{-- @foreach ($invoices as $invoice) --}}
    <div class="pdf-wrapper">
        <div class="card-body">

            <!-- Header with Logo + Company Info (only once) -->
            <table style="width:100%; margin-bottom: 10px; border-collapse: collapse;">
                <tr>
                    <!-- Logo -->
                    <td style="width: 150px; vertical-align: middle;">
                        @if ($settings && isset($settings->logo) && !empty($settings->logo))
                            @php
                                try {
                                    $logoPath = storage_path('app/public/' . $settings->logo);
                                    if (file_exists($logoPath)) {
                                        $logoData = base64_encode(file_get_contents($logoPath));
                                        $logoMime = mime_content_type($logoPath);
                                        $logoDisplay = true;
                                    } else {
                                        $logoDisplay = false;
                                    }
                                } catch (\Exception $e) {
                                    $logoDisplay = false;
                                }
                            @endphp
                            @if (isset($logoDisplay) && $logoDisplay)
                                <img src="data:{{ $logoMime }};base64,{{ $logoData }}" alt="Company Logo"
                                    style="height: 100px; width: auto;">
                            @endif
                        @endif
                    </td>

                    <!-- Company Info -->
                    <td style="vertical-align: middle; text-align: right; padding-left: 15px;">
                        <h3 style="margin: 0; text-transform: uppercase; font-size: 16px; color: #000;">
                            {{ $settings->name ?? 'Company Name' }}
                        </h3>
                        <small style="text-transform: uppercase; font-size: 14px;">
                            {{ $settings->address ?? 'Address' }}<br>
                            Phone: {{ $settings->phone ?? 'N/A' }} |
                            Email: <span style="text-transform: none;">{{ $settings->email ?? 'N/A' }}</span>
                        </small>
                    </td>
                </tr>
            </table>

            <hr style="height: 2px; background-color: #d7cdcd; border: none; margin-top: 0; margin-bottom: 20px;">

            <!-- Purchase Details (Merged) -->
            <div class="text-center">
                <h4 style="text-transform: uppercase;">Purchase Details</h4>
            </div>
            <table class="table-bordered">
                <thead>
                    <tr>
                        <th style="width:5%; background-color:#2f198a; color:#fff;">Sr No</th>
                        <th style="width:15%; background-color:#2f198a; color:#fff;">Product Name</th>
                        <th style="width:15%; background-color:#2f198a; color:#fff;">SKU</th>
                        <th style="width:10%; background-color:#2f198a; color:#fff;">Barcode</th>
                        <th style="width:20%; background-color:#2f198a; color:#fff;">Category</th>
                        <th style="width:10%; background-color:#2f198a; color:#fff;">Brand</th>
                        <th style="width:10%; background-color:#2f198a; color:#fff;">Quantity</th>
                        <th style="width:10%; background-color:#2f198a; color:#fff;">Price</th>
                        <th style="width:10%; background-color:#2f198a; color:#fff;">Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $index => $product)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="text-left">
                                {{ collect([
                                    $product['product_code'] ?? '',
                                    $product['base_name'] ?? '',
                                    $product['shape_name'] ?? '',
                                    $product['wattname'] ?? '',
                                    $product['color_name'] ?? '',
                                    $product['power_connector_name'] ?? '',
                                    $product['surge_name'] ?? '',
                                    $product['temparature_name'] ?? '',
                                    $product['size_name'] ?? '',
                                    $product['frame_color'] ?? '',
                                    isset($product['frame_material']) ? ucwords($product['frame_material']) : '',
                                    $product['quantity_type'] ?? ''
                                ])->filter()->implode(' ') }}
                            </td>
                            <td class="text-center">{{ $product['SKU'] ?? '' }}</td>
                            <td class="text-center">{{ $product['barcode'] ?? '' }}</td>
                            <td class="text-center">{{ $product['category_name'] ?? '' }}</td>
                            <td class="text-center">{{ $product['brand_name'] ?? '' }}</td>
                            <td class="text-center">{{ $product['quantity'] ?? 0 }}</td>
                            <td class="text-center">{{ number_format($product['price'] ?? 0, 2) }}</td>
                            <td class="text-center">{{ isset($product['created_at']) && $product['created_at'] ? \Carbon\Carbon::parse($product['created_at'])->format('d-m-Y') : '' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
    {{-- @endforeach --}}


</body>

</html>
