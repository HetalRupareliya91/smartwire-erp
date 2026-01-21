@extends('layout.app')

@section('title', 'Delivery Challan')

@section('content')
    <style>
        .logo_img {
            max-width: 150px;
            height: auto;
        }

        .invoice-box table {
            width: 100%;
            border-collapse: collapse;
        }


        /* Product Name Column - Allow Wrapping */
        .invoice-box table tbody tr.details td:first-child,
        .invoice-box table tbody tr.details td:nth-child(1) {
            white-space: normal !important;
            word-wrap: break-word;
            word-break: break-word;
            max-width: 300px;
            min-width: 200px;
        }

        .invoice-box table tbody tr.details td:first-child a,
        .invoice-box table tbody tr.details td:nth-child(1) a {
            word-wrap: break-word;
            word-break: break-word;
            white-space: normal;
            max-width: 100%;
        }

        /* Adjust columns for mobile, keep same layout */
        @media (max-width: 767px) {
            .invoice-box {
                overflow-x: auto;
            }

            .card-sales-split {
                flex-direction: row;
            }

            .row {
                display: flex;
                flex-wrap: wrap;
            }

            .col-lg-6.table_view {
                flex: 0 0 50%;
                max-width: 50%;
            }

            .col-lg-6.total-order {
                flex: 0 0 100%;
                max-width: 100%;
            }

            .invoice-box,
            .invoice-box table,
            .invoice-box td,
            .invoice-box h4,
            .invoice-box h5 {
                font-size: 12px;
                line-height: 1.2;
            }

            .logo_img {
                max-width: 130px;
                height: auto;
            }

            font {
                line-height: 22px !important;
            }
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        .fully-delivered {
            background-color: #d4edda;
            color: #155724;
        }

        .partially-delivered {
            background-color: #fff3cd;
            color: #856404;
        }

        .not-delivered {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Delivery Challan</h4>
            </div>

            <div class="page-btn d-flex">
                <a href="{{ route('sales.list') }}" class="btn btn-added mx-3">
                    Back
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <input type="hidden" name="sales_id" id="sales_id" value="{{ $view_id }}">

                <div class="download_pdf">
                    <div class="invoice-box table-height"
                        style="max-width: 1600px;width:100%;margin:15px auto;padding: 0;font-size: 14px;line-height: 24px;color: #555;">
                        <table cellpadding="0" cellspacing="0" style="width: 100%;line-height: inherit;text-align: left;">
                            <tbody id="delivery-details">
                                <!-- Delivery details will be populated by JavaScript -->
                            </tbody>
                        </table>
                    </div>

                    <div class="row">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="total-order w-100 max-widthauto m-auto mb-4">
                                    <!-- Delivery summary will be populated by JavaScript -->
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="total-order w-100 max-widthauto m-auto mb-4">
                                    <ul id="delivery-summary">
                                        <!-- Delivery summary details will be populated by JavaScript -->
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Thank You Message Section -->
                    <div id="thank-you-section" style="text-align: center; margin-top: 50px; display: none;">
                        <h2 id="thank-you-title" style="color: #7367F0; font-size: 24px; margin-bottom: 10px;"></h2>
                        <p id="thank-you-message" style="font-size: 16px; color: #555;"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            var authToken = localStorage.getItem("authToken");
            let sales_id = $("#sales_id").val();
            const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");

            if (sales_id) {
                fetchDeliveryDetails(sales_id);
            }

            function fetchDeliveryDetails(sales_id) {
                $.ajax({
                    url: `/api/getsalseById/${sales_id}`,
                    type: "GET",
                    data: {
                        selectedSubAdminId: selectedSubAdminId
                    },
                    dataType: "json",
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        if (response.error) {
                            console.error(response.error);
                            return;
                        }

                        const sale = response.sales;
                        const company_info = response.company_info;
                        const items = response.order_items;

                        // Generate delivery details HTML
                        let deliveryRows = `
                            <tr class="top">
                                <td colspan="6" style="padding: 5px;vertical-align: top;">
                                    <table style="width: 100%;line-height: inherit;text-align: left;" class="product-list">
                                        <div class="row">
                                            <div class="col-6">
                                                <img src="{{ $setting->logo ? env('ImagePath') . 'storage/' . $setting->logo : env('ImagePath') . '/admin/assets/img/logso.png' }}" 
                                                     alt="logo" class="logo_img">
                                            </div>
                                            <div class="col-6 mt-4" style=" text-align: end; ">
                                                <h1>Delivery Challan</h1>
                                                <h4 class="mt-3">#DC-${sale.order_number}</h4>
                                            </div>
                                        </div>
                                        <hr>
                                        <tbody>
                                            <tr>
                                                <td style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px">
                                                    <font style="vertical-align: inherit; margin-bottom:25px;">
                                                        <font style="vertical-align: inherit; font-size:14px; color:#7367F0; font-weight:600; line-height:35px;">
                                                            Customer Info
                                                        </font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font style="vertical-align: inherit; font-size: 14px; font-weight: 400;" class="customer-name">
                                                            ${sale.customer_name || "walk-in-customer"}
                                                        </font>
                                                    </font><br>
                                                    ${sale.customer_email ? `
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit; font-size: 14px; font-weight: 400;" class="customer-email">
                                                                ${sale.customer_email}
                                                            </font>
                                                        </font><br>` : ''}
                                                    ${sale.customer_address ? `
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit; font-size: 14px; font-weight: 400;" class="customer-address">
                                                                ${sale.customer_address}
                                                            </font>
                                                        </font><br>` : ''}
                                                    ${sale.customer_phone ? `
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit; font-size: 14px; font-weight: 400;" class="customer-phone">
                                                                ${sale.customer_phone}
                                                            </font>
                                                        </font><br>` : ''}
                                                    ${sale.user_gst && sale.user_gst !== 'N/A' ? `
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit; font-size: 14px; font-weight: 400;">
                                                                <strong>GST No :</strong> ${sale.user_gst}
                                                            </font>
                                                        </font><br>` : ''}
                                                    ${sale.user_pan && sale.user_pan !== 'N/A' ? `
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit; font-size: 14px; font-weight: 400;">
                                                                <strong>PAN No :</strong> ${sale.user_pan}
                                                            </font>
                                                        </font><br>` : ''}
                                                </td>

                                                <td style="padding:5px; vertical-align:top; text-align:left; padding-bottom:20px">
                                                    <font style="vertical-align: inherit; margin-bottom:25px;">
                                                        <font style="vertical-align: inherit; font-size:14px; color:#7367F0; font-weight:600; line-height: 35px;">
                                                            Company Info
                                                        </font>
                                                    </font><br>
                                                    ${company_info.name ? `
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit; font-size: 14px; font-weight: 400;">
                                                                ${company_info.name}
                                                            </font>
                                                        </font><br>` : ''}
                                                    ${company_info.email ? `
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit; font-size: 14px; font-weight: 400;">
                                                                ${company_info.email}
                                                            </font>
                                                        </font><br>` : ''}
                                                    ${company_info.phone ? `
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit; font-size: 14px; font-weight: 400;">
                                                                ${company_info.phone}
                                                            </font>
                                                        </font><br>` : ''}
                                                    ${company_info.address ? `
                                                        <font style="vertical-align: inherit;">
                                                            <font style="vertical-align: inherit; font-size: 14px; font-weight: 400;">
                                                                ${company_info.address}
                                                            </font>
                                                        </font><br>` : ''}
                                                </td>

                                                <td style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px">
                                                    <font style="vertical-align: inherit;margin-bottom:25px;">
                                                        <font style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px; ">Order Info</font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;"> Order Number  </font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;"> Order Date  </font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;"> Payment Status</font>
                                                    </font><br>
                                                </td>
                                                <td style="padding:5px;vertical-align:top;text-align:right;padding-bottom:20px">
                                                    <font style="vertical-align: inherit;margin-bottom:25px;">
                                                        <font style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px; ">&nbsp;</font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;" class="invoice-id">#${sale.order_number}</font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font style="vertical-align: inherit;font-size: 14px;font-weight: 400;" class="invoice-id">${sale.created_at}</font>
                                                    </font><br>
                                                    <font style="vertical-align: inherit;">
                                                        <font style="vertical-align: inherit;font-size: 14px;color:#2E7D32;font-weight: 400;" class="payment-status">${sale.payment_status.charAt(0).toUpperCase() + sale.payment_status.slice(1)}</font>
                                                    </font><br>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            <tr class="heading " style="background: #F3F2F7;">
                                <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; ">
                                    Product Name
                                </td>
                                <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; text-align: center;">
                                    Ordered Qty
                                </td>
                                <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; text-align: center;">
                                    Delivered Qty
                                </td>
                                <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; text-align: center;">
                                    Pending Qty
                                </td>
                                <td style="padding: 5px;vertical-align: middle;font-weight: 600;color: #5E5873;font-size: 14px;padding: 10px; text-align: center;">
                                    Status
                                </td>
                            </tr>`;

                        let totalOrdered = 0;
                        let totalDelivered = 0;
                        let totalPending = 0;

                        items.forEach((item) => {
                            const product = item.product;
                            const orderedQty = parseInt(item.quantity) || 0;
                            const deliveredQty = parseInt(item.delivered_quantity) || 0;
                            const pendingQty = orderedQty - deliveredQty;

                            totalOrdered += orderedQty;
                            totalDelivered += deliveredQty;
                            totalPending += pendingQty;

                            // Determine status class and text
                            let statusClass = '';
                            let statusText = '';
                            if (deliveredQty === 0) {
                                statusClass = 'not-delivered';
                                statusText = 'Not Delivered';
                            } else if (pendingQty === 0) {
                                statusClass = 'fully-delivered';
                                statusText = 'Fully Delivered';
                            } else {
                                statusClass = 'partially-delivered';
                                statusText = 'Partially Delivered';
                            }

                            let imagePath = '';
                            let imageBasePath = '{{ env('ImagePath') }}';

                            try {
                                const images = JSON.parse(product.images);
                                if (images && images.length > 0 && images[0]) {
                                    imagePath = `${imageBasePath}/storage/${images[0]}`;
                                } else {
                                    imagePath = `${imageBasePath}/admin/assets/img/product/noimage.png`;
                                }
                            } catch (e) {
                                imagePath = `${imageBasePath}/admin/assets/img/product/noimage.png`;
                            }

                            deliveryRows += `
                                <tr class="details" style="border-bottom:1px solid #E9ECEF;">
                                    <td style="padding: 10px; vertical-align: top; white-space: normal; word-wrap: break-word; word-break: break-word; max-width: 300px;">
                                        <a href="/product-view/${product.id}" class="d-flex align-items-center text-decoration-none text-dark" style="word-wrap: break-word; word-break: break-word; white-space: normal;">
                                            <img src="${imagePath}" alt="img" class="me-2" style="width:40px; height:40px; flex-shrink: 0;">
                                            <span style="word-wrap: break-word; word-break: break-word; white-space: normal;">${product.full_name || product.name}</span>
                                        </a>
                                    </td>
                                    <td style="padding: 10px;vertical-align: top; text-align: center;">${orderedQty}</td>
                                    <td style="padding: 10px;vertical-align: top; text-align: center;">${deliveredQty}</td>
                                    <td style="padding: 10px;vertical-align: top; text-align: center;">${pendingQty}</td>
                                    <td style="padding: 10px;vertical-align: top; text-align: center;">
                                        <span class="status-badge ${statusClass}">${statusText}</span>
                                    </td>
                                </tr>`;
                        });

                        // Generate PDF download button with proper URL
                        deliveryRows += `
                            <tr style="border-top: 2px solid #7367F0;">
                                <td colspan="5" style="padding: 10px; text-align: right;">
                                    <a href="/sales/delivery/challan/pdf/${sales_id}" class="btn btn-primary" target="_blank">
                                        <i class="fas fa-file-pdf"></i> Download PDF
                                    </a>
                                </td>
                            </tr>`;

                        $("#delivery-details").html(deliveryRows);

                        // Populate delivery summary
                        let summaryHtml = `
                            <li>
                                <h4>Total Items</h4>
                                <h5>${items.length}</h5>
                            </li>
                            <li>
                                <h4>Total Ordered Quantity</h4>
                                <h5>${totalOrdered}</h5>
                            </li>
                            <li>
                                <h4>Total Delivered Quantity</h4>
                                <h5>${totalDelivered}</h5>
                            </li>
                            <li>
                                <h4>Total Pending Quantity</h4>
                                <h5>${totalPending}</h5>
                            </li>`;

                        $("#delivery-summary").html(summaryHtml);

                        // ✅ Display Thank You Message based on settings
                        const settings = response.settings;
                        if (settings && settings.enable_delivery_thank_you == 1 && settings.delivery_thank_you_message) {
                            $('#thank-you-title').text('Delivery Challan');
                            // Replace [name] placeholder with actual customer name
                            let thankYouMessage = settings.delivery_thank_you_message;
                            const customerName = sale.customer_name || 'Customer';
                            thankYouMessage = thankYouMessage.replace(/\[name\]/g, customerName);
                            $('#thank-you-message').text(thankYouMessage);
                            $('#thank-you-section').show();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching delivery details:", error);
                    }
                });
            }
        });
    </script>
@endpush
