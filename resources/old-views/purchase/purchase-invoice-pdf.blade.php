<style>
    .invoice_pdf tr td {
        vertical-align: middle;
    }

    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 12px;
    }
</style>
<div class="download_pdf">
    <!-- Left: Logo + Company Name -->
    <div
        style="display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
        <img src="{{ $setting->logo ? storage_path('app/public/' . $setting->logo) : public_path('/admin/assets/img/weblogo.jpeg') }}"
            style="height: 60px; max-width: 120px; object-fit: contain;">

        <div style="margin-left: auto; text-align: right;">
            <h1 style="color: #7367F0; font-size: 28px; margin: 0; font-weight: 600;">INVOICE</h1>

        </div>
    </div>

    <div class="invoice-box table-height"
        style="max-width: 1600px;width:100%;margin:15px auto;padding: 0;font-size: 14px;line-height: 24px;color: #555;">
        <table cellpadding="0" cellspacing="0" style="width: 100%;line-height: inherit;text-align: left;"
            class="invoice_pdf">
            <tbody id="product-details">
                <tr class="top">
                    <td colspan="6" style="padding: 5px;vertical-align: top;">
                        <table style="width: 100%;line-height: inherit;text-align: left;" class="product-list">
                            <tbody>
                                <tr>
                                    <!-- <td style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px">
                                        <font style="vertical-align: inherit;margin-bottom:25px;">
                                            <font
                                                style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px;">
                                                Customer Info</font>
                                        </font><br>
                                        <font>
                                            <font class="customer-name">{{ $vendor->name ?? 'N/A' }}
                                            </font>
                                        </font><br>
                                        <font>
                                            <font>{{ $vendor->email ?? 'N/A' }}</font>
                                        </font><br>
                                        <font>
                                            <font class="customer-phone">
                                                {{ $vendor->phone ?? 'N/A' }}
                                            </font>
                                        </font><br>

                                    </td> -->
                                    <td style="padding:5px; vertical-align:top; text-align:left; padding-bottom:20px">
                                        <font style="vertical-align: inherit; margin-bottom:25px;">
                                            <font style="vertical-align: inherit; font-size:14px; color:#7367F0; font-weight:600; line-height: 35px;">
                                                Vendor Info
                                            </font>
                                        </font><br>

                                        @if (!empty($vendor->name))
                                        <font>
                                            <font class="customer-name">{{ $vendor->name }}</font>
                                        </font><br>
                                        @endif

                                        @if (!empty($vendor->email))
                                        <font>
                                            <font>{{ $vendor->email }}</font>
                                        </font><br>
                                        @endif

                                        @if (!empty($vendor->phone))
                                        <font>
                                            <font class="customer-phone">{{ $vendor->phone }}</font>
                                        </font><br>
                                        @endif
                                    </td>

                                    <td style="padding:5px; vertical-align:top; text-align:left; padding-bottom:20px">
                                        <font style="vertical-align: inherit; margin-bottom:25px;">
                                            <font style="vertical-align: inherit; font-size:14px; color:#7367F0; font-weight:600; line-height: 35px;">
                                                Company Info
                                            </font>
                                        </font><br>

                                        @if (!empty($setting->name))
                                        <font>
                                            <font>{{ $setting->name }}</font>
                                        </font><br>
                                        @endif

                                        @if (!empty($setting->email))
                                        <font>
                                            <font>{{ $setting->email }}</font>
                                        </font><br>
                                        @endif

                                        @if (!empty($setting->phone))
                                        <font>
                                            <font>{{ $setting->phone }}</font>
                                        </font><br>
                                        @endif

                                        @if (!empty($setting->address))
                                        <font>
                                            <font>{{ $setting->address }}</font>
                                        </font><br>
                                        @endif

                                        @if (!empty($setting->gst_num))
                                        <font>
                                            <font>GST: {{ $setting->gst_num }}</font>
                                        </font><br>
                                        @endif
                                    </td>

                                    <td style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px">
                                        <font style="vertical-align: inherit;margin-bottom:25px;">
                                            <font
                                                style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px;">
                                                Invoice Info</font>
                                        </font><br>
                                        <font>
                                            <font>Invoice Number</font>
                                        </font><br>
                                        <font>
                                            <font>Purchase Date</font>
                                        </font><br>
                                        <font>
                                            <font>Payment Status</font>
                                        </font><br>
                                        <font>
                                            <font>Order Status</font>
                                        </font><br>
                                    </td>

                                    <td style="padding:5px;vertical-align:top;text-align:right;padding-bottom:20px">
                                        <font style="vertical-align: inherit;margin-bottom:25px;">
                                            <font
                                                style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px;">
                                                &nbsp;</font>
                                        </font><br>
                                        <font>
                                            <font class="invoice-id">{{ $invoice->invoice_number }}
                                            </font>
                                        </font><br>
                                        <font>
                                            <font class="invoice-id">{{ $invoice->created_at }}
                                            </font>
                                        </font><br>
                                        <font>
                                            <font class="payment-status">
                                                {{ $invoice->paid ? 'Paid' : 'Unpaid' }}
                                            </font>
                                        </font><br>
                                        <font>
                                            <font class="order-status">
                                                {{ ucfirst($invoice->status) }}
                                            </font>
                                        </font><br>
                                    </td>

                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>

                <tr class="heading" style="background: #F3F2F7;">
                    <td
                        style="padding: 10px; vertical-align: middle; font-weight: 600; color: #5E5873; font-size: 14px; width: 50%;">
                        Product Name
                    </td>

                    <td
                        style="padding: 10px; vertical-align: middle; font-weight: 600; color: #5E5873; font-size: 14px; width: 15%; text-align: right;">
                        Price
                    </td>
                    <td
                        style="padding: 10px; vertical-align: middle; font-weight: 600; color: #5E5873; font-size: 14px; width: 15%; text-align: center;">
                        QTY
                    </td>
                    <td
                        style="padding: 10px; vertical-align: middle; font-weight: 600; color: #5E5873; font-size: 14px; width: 20%; text-align: right;">
                        Subtotal
                    </td>
                </tr>

                @foreach($purchaseItems as $item)

                <tr class="details" style="border-bottom: 1px solid #E9ECEF;">
                    <td style="padding: 10px; vertical-align: middle;">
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
                                    <img src="{{ $base64 }}" alt="img"
                                        style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; margin-right: 5px;">
                                </td>
                                <td style="padding: 0 0 0 5px; vertical-align: middle; white-space: nowrap;">
                                    {{ $item->product->name ?? 'Product' }}
                                </td>
                            </tr>
                        </table>
                    </td>


                    <td style="padding: 10px; vertical-align: middle; text-align: right;">
                        @if($setting->currency_position === 'right')
                        {{ $item->price }}{{ $setting->currency_symbol }}
                        @else
                        {{ $setting->currency_symbol }}{{ $item->price }}
                        @endif
                    </td>
                    <td style="padding: 10px; vertical-align: middle; text-align: center;">
                        {{ $item->quantity }}
                    </td>
                    <td style="padding: 10px; vertical-align: middle; text-align: right;">
                        @php
                        $lineTotal = $item->price * $item->quantity;
                        @endphp
                        @if($setting->currency_position === 'right')
                        {{ number_format($lineTotal, 2) }}{{ $setting->currency_symbol }}
                        @else
                        {{ $setting->currency_symbol }}{{ number_format($lineTotal, 2) }}
                        @endif
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <table style="width: 100%; margin: 20px 0;">
        <tr>
            <td style="text-align: right;">
                <table style="width: 300px; margin-left: auto; border-collapse: collapse;">
                    <tr>
                        <td
                            style="padding: 12px 16px; text-align: left; background-color: #f3f2f7; border: 1px solid #e0e0e0;">
                            Subtotal</td>
                        <td style="padding: 12px 16px; text-align: right; border: 1px solid #e0e0e0;">
                            @if($setting->currency_position === 'right')
                            {{ $subtotal }}
                            @else

                            {{ $subtotal }}
                            @endif
                        </td>
                    </tr>
                    @if(!empty($taxDetails))
                    @foreach($taxDetails as $tax)
                    <tr>
                        <td
                            style="padding: 12px 16px; text-align: left; background-color: #f3f2f7; border: 1px solid #e0e0e0;">
                            {{ $tax['name'] ?? '' }} ({{ $tax['rate'] ?? '' }}%)
                        </td>
                        <td style="padding: 12px 16px; text-align: right; border: 1px solid #e0e0e0;">
                            {{ $tax['formatted_amount'] ?? '' }}
                        </td>
                    </tr>
                    @endforeach
                    @endif
                    <tr>
                        <td
                            style="padding: 12px 16px; text-align: left; background-color: #f3f2f7; border: 1px solid #e0e0e0;">
                            Shipping
                        </td>
                        <td style="padding: 12px 16px; text-align: right; border: 1px solid #e0e0e0;">
                            {{ $shipping }}
                        </td>
                    </tr>

                    <tr style="font-weight: bold;">
                        <td
                            style="padding: 12px 16px; text-align: left; background-color: #f3f2f7; border: 1px solid #e0e0e0;">
                            Total</td>
                        <td style="padding: 12px 16px; text-align: right; border: 1px solid #e0e0e0;">
                            @if($setting->currency_position === 'right')
                            {{ $grandTotal}}
                            @else
                            {{ $grandTotal}}
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div style="text-align: center; margin-top: 100px;">
        <h2 style="color: #7367F0; font-size: 24px; margin-bottom: 10px;">Thank You for Your Business!</h2>
        <p style="font-size: 16px; color: #555;">We appreciate your business and hope to serve you again soon.</p>
    </div>
</div>