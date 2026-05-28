@extends('layout.app')

@section('title', 'Edit Purchase')

@section('content')
    <style>
        .add-row-btn {
            margin-top: 2rem;
        }

        @media screen and (max-width: 768px) {
            .add-row-btn {
                margin-top: 0;
                margin-bottom: 1rem;
            }

            .add-row {
                width: 100%;
                text-align: center;
            }

            .remove-row {
                width: 100%;
                text-align: center;
            }

            .form-group {
                margin-bottom: 10px !important
            }
        }
         .purchase-items-border {
            border: 1px solid #7A59FF;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 13px;
        }
        @media screen and (min-width: 1200px) and (max-width: 1280px) and (min-height: 720px) and (max-height: 820px) {
            .purchase-form-row .purchase-product-name-col {
                flex: 0 0 14.5%;
                max-width: 14.5%;
            }

            .purchase-form-row .purchase-product-price-col {
                flex: 0 0 18.5%;
                max-width: 18.5%;
            }

            .purchase-form-row .purchase-product-name-col .select2-container,
            .purchase-form-row .purchase-product-name-col .select2-selection--single,
            .purchase-form-row .purchase-product-name-col .form-control {
                width: 100% !important;
            }

            .purchase-form-row .purchase-product-name-col .select2-selection__rendered,
            .purchase-form-row .purchase-product-name-col .form-control,
            .purchase-form-row .purchase-product-price-col .form-control {
                font-size: 11px;
            }
        }

        @media screen and (max-width:768px){
            /* #vendor_name, #vendor_name + .select2-container {
                    width: 308px !important;
                } */
            #category_name, #category_name + .select2-container {
                width: 131px !important;
            }
            #product_name, #product_name + .select2-container {
                width: 131px !important;
            }

            .category-select, .category-select + .select2-container {
                width: 131px !important;
            }
            .product-select, .product-select + .select2-container {
                width: 131px !important;
            }
        }
        .gst-header {
            display: flex;
            align-items: center;
            gap: 25px;
            padding: 12px 20px;
        }

        .gst-tax-type {
            display: none;
            align-items: center;
            gap: 20px;
            padding: 0 20px 12px;
        }

        .custom-radio-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-weight: 600;
            color: #333;
            user-select: none;
            position: relative;
            padding-left: 28px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: color 0.2s ease;
        }

        .custom-radio-label input[type="radio"] {
            appearance: none;
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            border: 2.5px solid #888;
            border-radius: 50%;
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .custom-radio-label input[type="radio"]:checked {
            border-color: #0056b3;
            background-color: #0056b3;
        }

        .custom-radio-label input[type="radio"]:checked::after {
            content: "";
            position: absolute;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: white;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .custom-radio-label:hover {
            color: #0056b3;
        }

        @media (max-width: 600px) {
            .gst-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .gst-tax-type {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
        }
    </style>
    @php
        $user = Auth()->user();
        $branchId = $user->id ?? null;
        $userRole = $user->role ?? '';
        $subAdminId = session('selectedSubAdminId');
        if ($userRole === 'sub-admin') {
            $branchId = $user->id; // sub-admin uses own id
        } elseif ($userRole === 'admin' && !empty($subAdminId)) {
            $branchId = $subAdminId; // admin chooses sub-admin
        } elseif ($userRole === 'staff') {
            $branchId = $user->branch_id; // admin with no sub-admins
        } else {
            $branchId = $user->id; // for other roles, use own id
        }
        $vendors = App\Models\User::where('role', 'vendor')
            ->where('isDeleted', 0) // Only non-deleted vendors
            ->where('branch_id', $branchId) // Filter by branch_id
            ->get();
        $taxes = App\Models\TaxRate::where('status', 'active')
            ->where('isDeleted', 0)
            ->where('branch_id', $branchId)
            ->get();
        $products = App\Models\Product::where('isDeleted', 0)->where('branch_id', $branchId)->get();

        $settings = \DB::table('settings')->where('branch_id', $branchId)->first();
        $currencySymbol = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';
        $productsArray = $products->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->full_name,
                'category_id' => $product->category_id,
                'price' => $product->price,
                'bodycolor_id' => $product->bodycolor_id,
                'shape_id' => $product->shape_id,
                'watt_id' => $product->watt_id,
                'power_id' => $product->power_id,
                'quantity_type_id' => $product->quantity_type_id,
                'size_id' => $product->size_id,
                'surge_id' => $product->surge_id,
                'temparature_id' => $product->temparature_id,
                'watt_id' => $product->watt_id,
                'power_id' => $product->power_id,
            ];
        });
        $productsJson = json_encode($productsArray);
    @endphp
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Edit Purchase</h4>
            </div>
            <div class="gst-header">

                <label class="custom-radio-label">
                    <input type="radio" name="gst_option" id="without_gst" value="without_gst" checked />
                    Without GST
                </label>

                <label class="custom-radio-label">
                    <input type="radio" name="gst_option" id="with_gst" value="with_gst" />
                    With GST
                </label>

            </div>
            <div id="gst-tax-type" class="gst-tax-type">
                <label class="custom-radio-label">
                    <input type="radio" name="gst_tax_mode" id="in_state_gst" value="in_state" checked />
                    In State GST
                </label>
                <label class="custom-radio-label">
                    <input type="radio" name="gst_tax_mode" id="out_state_gst" value="out_state" />
                    Out State GST
                </label>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-4 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Vendor Name</label>
                            <select id="vendor_name" name="vendor_id" class="form-control select2 vendor-select">
                                <option value="">Select Vendor</option>
                                @foreach ($vendors as $vendor)
                                    <option value="{{ $vendor->id }}" data-phone="{{ $vendor->phone }}">
                                        {{ $vendor->name }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="error text-danger"></span>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Invoice Number</label>
                            <input type="text" id="purchase_invoice_no" name="purchase_invoice_no" class="form-control" placeholder="Enter Invoice Number">
                            <span class="error text-danger"></span>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-12 col-12">
                        <div class="form-group">
                            <label>Purchase Date</label>
                            <input type="date" id="purchase_date" name="purchase_date" class="form-control">
                            <span class="error text-danger"></span>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12 d-none">
                        <div class="form-group">
                            <label>Vendor Phone</label>
                            <input type="number" id="vendor_phone" name="phone" class="form-control"
                                placeholder="Enter Phone" readonly>
                            <span class="error text-danger"></span>
                        </div>
                    </div>
                </div>
                <div class="mt-2 purchase-items-border">
                    <div class="row form-row purchase-form-row">
                        <div class="col-xl-3 col-lg-4 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Category Name</label>
                                <select id="category_name" name="category_name[]"
                                    class="form-control select2 category-select">
                                    <option value="">Category Name</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" data-price="{{ $category->price }}">
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="error text-danger"></span>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-4 col-sm-6 col-6 purchase-product-name-col">
                            <div class="form-group">
                                <label>Product Name</label>
                                <select id="product_name" name="product_name[]" class="form-control select2 product-select">
                                    <option value="">Product Name</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" data-price="{{ $product->price }}"
                                            data-category="{{ $product->category_id }}">
                                            {{ $product->full_name }}
                                        </option>
                                    @endforeach
                                </select>

                                <span class="error text-danger"></span>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-4 col-sm-6 col-6 purchase-product-price-col">
                            <div class="form-group">
                                <label>Product Price</label>
                                <input type="number" name="price[]" class="form-control price-input"
                                    placeholder="Enter Price" min="0" step="any" oninput="if(this.value < 0) this.value = 0">
                                <span class="error text-danger"></span>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-5 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Product Quantity</label>
                                <input type="number" name="quantity[]" class="form-control quantity-input"
                                    placeholder="Enter Quantity" value="0" min="0"
                                    oninput="if(this.value < 0) this.value = 0">
                                <span class="error text-danger"></span>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-5 col-sm-12 col-12">
                            <div class="form-group">
                                <label>Total Amount</label>
                                <input type="text" name="total[]" class="form-control total-input" placeholder="0"
                                    min="0" readonly>
                            </div>
                        </div>
                        <div class="col-xl-1 col-lg-2 col-sm-12 add-row-btn">
                            <button type="button" class="btn btn-success add-row">+</button>
                        </div>
                    </div>

                    <!-- Placeholder for additional rows -->
                    <div id="form-container"></div>
                </div>

                <div class="row">
                    <div class="col-lg-2 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Bill No.</label>
                            <input type="number" name="bill_no" id="bill_no" class="form-control" placeholder="Enter Bill No."
                                min="0">
                            <span class="error text-danger"></span>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Discount %</label>
                            <input type="number" name="discount" id="discount" class="form-control" placeholder="0.00%"
                                min="0" max="100" step="0.01">
                            <span class="error text-danger"></span>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Discount Amount</label>
                            <input type="number" name="discount_amount" id="discount_amount" class="form-control"
                                placeholder="0.00" min="0" step="0.01">
                            <span class="error text-danger"></span>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Shipping</label>
                            <input type="number" name="shipping" id="shipping" class="form-control" placeholder="0.00"
                                min="0">
                            <span class="error text-danger"></span>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Purchase Status</label>
                            <select name="purchase_status" id="purchase_status" class="form-control">
                                <option value="">Choose Status</option>
                                <option value="completed">Completed</option>
                                <option value="partially">Partially</option>
                                <option value="pending">Pending</option>
                            </select>
                            <span class="error text-danger"></span>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Payment Status</label>
                            <select name="payment_status" class="form-control payment_status">
                                <option value="">Choose Status</option>
                                <option value="completed">Completed</option>
                                <option value="partially">Partially</option>
                                <option value="pending">Pending</option>
                            </select>
                            <span class="error text-danger"></span>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12 float-md-right">
                        <div class="total-order">
                            <ul>
                                <li>
                                    <h4>Total Product Amount</h4>
                                    <h5 style="color: green;">
                                        @if ($currencyPosition === 'right')
                                            <span id="total-product-amount">0.00</span>{{ $currencySymbol }}
                                        @else
                                            {{ $currencySymbol }}<span id="total-product-amount">0.00</span>
                                        @endif
                                    </h5>
                                </li>
                                <li>
                                    <h4>Discount (<span id="discount-percentage">0.00</span>%)</h4>
                                    <h5 style="color: green;">
                                        @if ($currencyPosition === 'right')
                                            <span id="discount-amount">0.00</span>{{ $currencySymbol }}
                                        @else
                                            {{ $currencySymbol }}<span id="discount-amount">0.00</span>
                                        @endif
                                    </h5>
                                </li>

                                <!-- GST Section -->
                                @foreach ($taxes as $tax)
                                    <li class="tax-section tax-line" data-tax-name="{{ strtoupper($tax->tax_name) }}">
                                        <h4>{{ $tax->tax_name }}</h4>
                                        <h5 style="color: green;">
                                            @if ($currencyPosition === 'right')
                                                <span class="tax-amount" id="tax-{{ $tax->id }}"
                                                    data-rate="{{ $tax->tax_rate }}" data-name="{{ strtoupper($tax->tax_name) }}">0.00</span>{{ $currencySymbol }}
                                            @else
                                                {{ $currencySymbol }}<span class="tax-amount"
                                                    id="tax-{{ $tax->id }}"
                                                    data-rate="{{ $tax->tax_rate }}" data-name="{{ strtoupper($tax->tax_name) }}">0.00</span>
                                            @endif
                                            ({{ $tax->tax_rate }}%)
                                        </h5>
                                    </li>
                                @endforeach

                                <li>
                                    <h4>Shipping</h4>
                                    <h5 style="color: green;">
                                        @if ($currencyPosition === 'right')
                                            <span id="shipping-amount">0.00</span>{{ $currencySymbol }}
                                        @else
                                            {{ $currencySymbol }}<span id="shipping-amount">0.00</span>
                                        @endif
                                    </h5>
                                </li>

                                <li>
                                    <h4>Rounding</h4>
                                    <h5 style="color: green;">
                                        @if ($currencyPosition === 'right')
                                            <span id="rounding-amount">0.00</span>{{ $currencySymbol }}
                                        @else
                                            {{ $currencySymbol }}<span id="rounding-amount">0.00</span>
                                        @endif
                                    </h5>
                                </li>

                                <li class="total">
                                    <h4>Grand Total</h4>
                                    <h5 style="color: green;">
                                        @if ($currencyPosition === 'right')
                                            <span id="grand-total">0.00</span>{{ $currencySymbol }}
                                        @else
                                            {{ $currencySymbol }}<span id="grand-total">0.00</span>
                                        @endif
                                    </h5>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <a href="javascript:void(0);" class="btn btn-submit me-2">Submit</a>
                    <a href="{{ route('purchase.lists') }}" class="btn btn-cancel">Cancel</a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        const products = @json($productsArray);
        const categories = @json($categories);
    </script>
    <script>
        $(document).ready(function() {
            var authToken = localStorage.getItem("authToken");
            // ✅ Extract invoice ID from URL
            let urlSegments = window.location.pathname.split("/");
            let invoiceId = urlSegments[urlSegments.length - 1]; // Get last segment

            if (!isNaN(invoiceId) && invoiceId > 0) {
                loadPurchaseData(invoiceId); // Fetch purchase details
            }


            // Initialize Select2
            // $(".select2, .category-select").select2({
            //     tags: true,
            // });
            $(".vendor-select,.product-select,.category-select").select2({
            });
            // Add new form row dynamically
            $(document).on("click", ".add-row", function() {
                let row = `
                                                                                <div class="row form-row purchase-form-row">

                                                                                    <div class="col-xl-3 col-lg-4 col-sm-6 col-6">
                                                                                        <div class="form-group">
                                                                                            <label>Category Name</label>
                                                                                            <select name="category_name[]" class="form-control category-select">
                                                                                                <option value="">Category Name</option>
                                                                                                @foreach ($categories as $category)
                                                                                                    <option value="{{ $category->id }}" data-price="{{ $category->price }}">{{ $category->name }}</option>
                                                                                                @endforeach
                                                                                            </select>
                                                                                            <span class="error text-danger"></span>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-xl-2 col-lg-4 col-sm-6 col-6 purchase-product-name-col">
                                                                                        <div class="form-group">
                                                                                            <label>Product Name</label>
                                                                                            <select name="product_name[]" class="form-control select2 product-select">
                                                                                                <option value="">Product Name</option>
                                                                                                @foreach ($products as $product)
                                                                                                    <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-category="{{ $product->category_id }}">{{ $product->full_name }}</option>
                                                                                                @endforeach
                                                                                            </select>
                                                                                            <span class="error text-danger"></span>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-xl-2 col-lg-4 col-sm-6 col-6 purchase-product-price-col">
                                                                                        <div class="form-group">
                                                                                            <label>Product Price</label>
                                                                                            <input type="number" name="price[]" class="form-control price-input" placeholder="Enter Price" min="0" step="any" oninput="if(this.value < 0) this.value = 0">
                                                                                            <span class="error text-danger"></span>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-xl-2 col-lg-5 col-sm-6 col-6">
                                                                                        <div class="form-group">
                                                                                            <label>Product Quantity</label>
                                                                                            <input type="number" name="quantity[]" class="form-control quantity-input" placeholder="Enter Quantity" value="0" min="0" oninput="if(this.value < 0) this.value = 0">
                                                                                            <span class="error text-danger"></span>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-xl-2 col-lg-5 col-sm-12 col-12">
                                                                                        <div class="form-group">
                                                                                            <label>Total Amount</label>
                                                                                            <input type="text" name="total[]" class="form-control total-input" placeholder="0" readonly>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-xl-1 col-lg-2 col-sm-12 add-row-btn">
                                                                                        <button type="button" class="btn btn-danger remove-row">-</button>
                                                                                    </div>
                                                                                </div>`;

                let newRow = $(row).appendTo("#form-container");

                // Reinitialize Select2 for dynamically added elements
                newRow.find(".select2, .category-select").select2({
                });

                 // Scroll to the new row
                newRow[0].scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            });

            // Remove form row dynamically
            $(document).on("click", ".remove-row", function() {
                $(this).closest(".form-row").remove();
                calculateTotal();
            });

            $(document).ready(function() {

                $('.category-select').on('change', function() {
                    var selectedCategory = $(this).val();
                    var $productDropdown = $(this).closest('.col-lg-3, .col-sm-12').siblings().find(
                        '.product-select');

                    // Clear current options
                    $productDropdown.empty();

                    if (selectedCategory) {
                        // Enable dropdown when category is selected
                        $productDropdown.prop('disabled', false);

                        // Add default placeholder
                        $productDropdown.append('<option value="">Product Name</option>');

                        // Filter products by category
                        var filteredProducts = products.filter(p => p.category_id ==
                            selectedCategory);

                        if (filteredProducts.length === 0) {
                            $productDropdown.closest('.form-group').find('.error').text(
                                'No products found in this category');
                        } else {
                            $productDropdown.closest('.form-group').find('.error').text('');
                        }

                        filteredProducts.forEach(function(product) {
                            $productDropdown.append(
                                `<option value="${product.id}" data-price="${product.price}">${product.name}</option>`
                            );
                        });
                    } else {
                        // No category selected, disable product dropdown and add placeholder
                        $productDropdown.prop('disabled', true);
                        $productDropdown.append('<option value="">Product Name</option>');
                    }

                    // Refresh Select2
                    $productDropdown.select2('destroy').select2();
                });
            });

            $(document).on("change", ".product-select", function() {
                let selectedOption = $(this).find("option:selected");
                let price = selectedOption.data("price") || 0;
                let categoryId = selectedOption.data("category") || ""; // Get category ID

                let row = $(this).closest(".form-row");

                // Set price in input field
                row.find(".price-input").val(parseFloat(price)).trigger("input");

            });

            $(document).ready(function() {
                // Delegated change event for category-select
                $(document).on('change', '.category-select', function() {
                    var selectedCategory = $(this).val();

                    var $row = $(this).closest('.form-row'); // find the row of this select
                    var $productDropdown = $row.find('.product-select');

                    // Clear current options
                    $productDropdown.empty();

                    if (selectedCategory) {
                        $productDropdown.prop('disabled', false);

                        $productDropdown.append('<option value="">Product Name</option>');

                        // Filter products by category
                        var filteredProducts = products.filter(p => p.category_id ==
                            selectedCategory);

                        if (filteredProducts.length === 0) {
                            $productDropdown.closest('.form-group').find('.error').text(
                                'No products found in this category');
                        } else {
                            $productDropdown.closest('.form-group').find('.error').text('');
                        }

                        filteredProducts.forEach(function(product) {
                            $productDropdown.append(
                                `<option value="${product.id}" data-price="${product.price}">${product.name}</option>`
                            );
                        });
                    } else {
                        $productDropdown.closest('.form-group').find('.error').text('');
                        $productDropdown.prop('disabled', true);
                        $productDropdown.append('<option value="">Product Name</option>');
                    }

                    // Refresh Select2
                    $productDropdown.select2('destroy').select2();
                });

                // Delegated change event for product-select
                $(document).on('change', '.product-select', function() {
                    let selectedOption = $(this).find("option:selected");
                    let price = selectedOption.data("price") || 0;

                    let $row = $(this).closest('.form-row');
                    $row.find(".price-input").val(parseFloat(price)).trigger("input");
                });
            });

            let discountInputMode = "percent";

            function getGstTaxMode() {
                return $("input[name='gst_tax_mode']:checked").val() || "in_state";
            }

            function getApplicableTaxNames() {
                return getGstTaxMode() === "out_state" ? ["IGST"] : ["CGST", "SGST"];
            }

            function syncGstTaxModeUI() {
                const isWithGst = $("#with_gst").is(":checked");

                if (isWithGst) {
                    $("#gst-tax-type").css("display", "flex");
                } else {
                    $("#gst-tax-type").hide();
                    $("#in_state_gst").prop("checked", true);
                }
            }

            function updateVisibleTaxLines() {
                const isWithGst = $("#with_gst").is(":checked");
                const applicableTaxNames = getApplicableTaxNames();

                $(".tax-line").each(function() {
                    const taxName = String($(this).data("tax-name") || "").trim().toUpperCase();
                    const shouldShow = isWithGst && applicableTaxNames.includes(taxName);
                    $(this).toggle(shouldShow);

                    if (!shouldShow) {
                        $(this).find(".tax-amount").text("0.00");
                    }
                });
            }

            $(document).on("input", ".price-input, .quantity-input", function() {
                let row = $(this).closest(".form-row");
                let price = parseFloat(row.find(".price-input").val()) || 0;
                let quantity = parseInt(row.find(".quantity-input").val()) || 0;
                let total = price * quantity;
                row.find(".total-input").val(total.toFixed(2));
                calculateTotal(discountInputMode);
            });

            function calculateTotal(mode = discountInputMode) {
                let totalAmount = 0;
                let products = [];

                $(".form-row").each(function() {
                    let productId = $(this).find(".product-select").val();
                    let categoryId = $(this).find(".category-select").val();
                    let price = parseFloat($(this).find(".price-input").val()) || 0;
                    let quantity = parseInt($(this).find(".quantity-input").val()) || 0;
                    let total = price * quantity;

                    if (productId) {
                        products.push({
                            id: productId,
                            product_id: productId,
                            category_id: categoryId,
                            price: price,
                            quantity: quantity,
                            total: total,
                        });
                    }

                    totalAmount += total;
                    $(this).find(".total-input").val(total.toFixed(2));
                });

                $("#total-product-amount").text(totalAmount.toFixed(2));

                let discountPercent = 0;
                let discountAmount = 0;

                const activeFieldId = document.activeElement ? document.activeElement.id : "";

                if (mode === "amount") {
                    discountAmount = parseFloat($("#discount_amount").val()) || 0;
                    discountAmount = Math.max(0, Math.min(discountAmount, totalAmount));
                    discountPercent = totalAmount > 0 ? (discountAmount / totalAmount) * 100 : 0;
                    $("#discount").val(discountPercent.toFixed(2));
                    if (activeFieldId !== "discount_amount") {
                        $("#discount_amount").val(discountAmount.toFixed(2));
                    }
                } else {
                    discountPercent = parseFloat($("#discount").val()) || 0;
                    discountPercent = Math.max(0, Math.min(discountPercent, 100));
                    discountAmount = (totalAmount * discountPercent) / 100;
                    if (activeFieldId !== "discount") {
                        $("#discount").val(discountPercent.toFixed(2));
                    }
                    $("#discount_amount").val(discountAmount.toFixed(2));
                }

                let afterDiscount = totalAmount - discountAmount;
                let shipping = parseFloat($("#shipping").val()) || 0;

                const gstOption = $('input[name="gst_option"]:checked').val();
                let totalTaxAmount = 0;

                if (gstOption === 'with_gst') {
                    syncGstTaxModeUI();
                    updateVisibleTaxLines();
                    $('.tax-amount').each(function() {
                        const taxName = String($(this).data('name') || '').trim().toUpperCase();
                        if (!getApplicableTaxNames().includes(taxName)) {
                            $(this).text("0.00");
                            return;
                        }

                        const taxRate = parseFloat($(this).data('rate')) || 0;
                        const taxAmount = afterDiscount * (taxRate / 100);
                        $(this).text(taxAmount.toFixed(2));
                        totalTaxAmount += taxAmount;
                    });
                } else {
                    totalTaxAmount = 0;
                    syncGstTaxModeUI();
                    updateVisibleTaxLines();
                }

                let calculatedGrandTotal = afterDiscount + shipping + totalTaxAmount;
                let roundedGrandTotal = Math.round(calculatedGrandTotal);
                let roundingAmount = roundedGrandTotal - calculatedGrandTotal;

                $("#discount-percentage").text(discountPercent.toFixed(2));
                $("#discount-amount").text(discountAmount.toFixed(2));
                $("#shipping-amount").text(shipping.toFixed(2));
                $("#rounding-amount").text(roundingAmount.toFixed(2));
                $("#grand-total").text(roundedGrandTotal.toFixed(2));

                return {
                    products: products,
                    totalProductAmount: totalAmount,
                    discount: discountPercent,
                    discountPer: discountPercent,
                    discountAmount: discountAmount,
                    taxAmount: totalTaxAmount,
                    shipping: shipping,
                    rounding: roundingAmount,
                    grandTotal: roundedGrandTotal,
                    calculatedGrandTotal: calculatedGrandTotal,
                    gstOption: gstOption
                };
            }

            $(document).on('change', 'input[name="gst_option"]', function() {
                syncGstTaxModeUI();
                updateVisibleTaxLines();
                calculateTotal(discountInputMode);
            });

            $(document).on('change', 'input[name="gst_tax_mode"]', function() {
                updateVisibleTaxLines();
                calculateTotal(discountInputMode);
            });

            $(document).on("input", "#discount", function() {
                discountInputMode = "percent";
                calculateTotal(discountInputMode);
            });

            $(document).on("input", "#discount_amount", function() {
                discountInputMode = "amount";
                calculateTotal(discountInputMode);
            });

            $(document).on("input", "#shipping, .price-input, .quantity-input", function() {
                calculateTotal(discountInputMode);
            });
            syncGstTaxModeUI();
            updateVisibleTaxLines();
            calculateTotal(discountInputMode);


            function validateForm() {
                let isValid = true;

                // Clear previous errors
                $(".error").text("");

                // Validate Vendor
                if ($("#vendor_name").val() === "") {
                    $("#vendor_name").closest(".form-group").find(".error").text("Vendor is required.");
                    isValid = false;
                }

                // Validate Product Fields only if category is selected
                $(".form-row").each(function() {
                    let productSelect = $(this).find(".product-select");
                    let categorySelect = $(this).find(".category-select");
                    let priceInput = $(this).find(".price-input");
                    let quantityInput = $(this).find(".quantity-input");

                    let categoryVal = categorySelect.val();

                    // 🌟 If category is selected, validate product, price, and quantity
                    if (categoryVal !== "") {
                        if (productSelect.val() === "") {
                            productSelect.closest(".form-group").find(".error").text(
                                "Product is required.");
                            isValid = false;
                        }
                        if (priceInput.val().trim() === "" || parseFloat(priceInput.val()) <= 0) {
                            priceInput.closest(".form-group").find(".error").text(
                                "Valid price is required.");
                            isValid = false;
                        }
                        if (quantityInput.val().trim() === "" || parseInt(quantityInput.val()) <= 0) {
                            quantityInput.closest(".form-group").find(".error").text(
                                "Valid quantity is required.");
                            isValid = false;
                        }
                    }
                });

                // Validate Discount & Shipping
                let discount = parseFloat($("#discount").val()) || 0;
                let shipping = parseFloat($("#shipping").val()) || 0;

                if (discount < 0 || discount > 100) {
                    $("#discount").closest(".form-group").find(".error").text("Discount must be between 0-100%.");
                    isValid = false;
                }
                if (shipping < 0) {
                    $("#shipping").closest(".form-group").find(".error").text("Shipping cost cannot be negative.");
                    isValid = false;
                }

                // Validate Status
                if ($("select[name='status']").val() === "") {
                    $("select[name='status']").closest(".form-group").find(".error").text(
                        "Please select a status.");
                    isValid = false;
                }

                return isValid;
            }
            // ✅ Function to load purchase data
            function loadPurchaseData(invoiceId) {
                var authToken = localStorage.getItem("authToken");
                const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");

                $.ajax({
                    url: "/api/purchase_get/" + invoiceId,
                    type: "GET",
                    data: {
                        selectedSubAdminId: selectedSubAdminId
                    },
                    dataType: "json",
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        if (response.success) {
                            let taxes = response.taxes; // ✅ Get taxes from API response
                            let data = response.data;
                            let invoice = response.invoice; // ✅ Extract invoice from response

                            $("#vendor_phone").val(data.vendor_phone);

                            let discountPer = parseFloat(invoice.discount_per ?? data.discount ?? 0) || 0;
                            let discountAmount = parseFloat(invoice.discount_amount ?? 0) || 0;
                            let roundingAmount = parseFloat(invoice.rounding ?? 0) || 0;

                            $("#discount").val(discountPer.toFixed(2));
                            $("#discount-percentage").text(discountPer.toFixed(2));
                            $("#discount_amount").val(discountAmount.toFixed(2));
                            $("#discount-amount").text(discountAmount.toFixed(2));

                            // ✅ Set Shipping Cost
                            $("#shipping").val(parseFloat(data.shipping));
                            $("#shipping-amount").text(parseFloat(data.shipping || 0).toFixed(2));
                            $("#rounding-amount").text(roundingAmount.toFixed(2));

                            // ✅ Set Purchase Status
                            $("select[name='status']").val(data.status);

                            // ✅ Set Total Product Amount
                            $("#total-product-amount").text(data.total_amount);

                            // ✅ Set Purchase Date
                            if (data.created_at) {
                                let formattedDate = data.created_at.split(' ')[0];
                                $("#purchase_date").val(formattedDate);
                            }

                            // ✅ Set Purchase Invoice Number
                            $("#purchase_invoice_no").val(invoice.invoice_number ?? data.invoice_number ?? "");

                            // ✅ Set Bill No
                            $("#bill_no").val(invoice.bill_no ?? data.bill_no ?? "");

                            // ✅ Populate vendor details
                            $("#vendor_name").val(data.vendor_id).trigger("change");
                            $(".payment_status").val(data.payment_status).trigger("change");
                            $("#purchase_status").val(data.purchase_status).trigger("change");
                            $("#vendor_phone").val(data.vendor_phone);


                            const normalizedGstOption = (data.gst_option === "with" || data.gst_option === "with_gst") ?
                                "with_gst" :
                                "without_gst";
                            $("input[name='gst_option'][value='" + normalizedGstOption + "']")
                                .prop("checked", true)
                                .trigger("change");

                            let gstTaxMode = data.gst_tax_mode;
                            if (!["in_state", "out_state"].includes(gstTaxMode)) {
                                const taxNames = (taxes || []).map(tax => String(tax.name || "").trim().toUpperCase());
                                const hasIgst = taxNames.includes("IGST");
                                const hasCgstOrSgst = taxNames.includes("CGST") || taxNames.includes("SGST");
                                gstTaxMode = (hasIgst && !hasCgstOrSgst) ? "out_state" : "in_state";
                            }
                            $("input[name='gst_tax_mode'][value='" + gstTaxMode + "']").prop("checked", true);

                            // let totalTaxAmount = 0; // Initialize total tax amount

                            // // ✅ Update tax amounts in the existing Blade template
                            // taxes.forEach(function(tax) {
                            //     let taxRate = parseFloat(tax.rate);
                            //     let taxAmount = (parseFloat(data.total_amount) * taxRate) / 100;
                            //     totalTaxAmount += taxAmount;

                            //     // ✅ Update tax amount in the respective span
                            //     $("#tax-" + tax.id).text(taxAmount.toFixed(2));
                            // });

                            // // ✅ Calculate Grand Total
                            // let grandTotalfinal = parseFloat(data.grand_total) + totalTaxAmount;
                            // $("#grand-total").text(grandTotalfinal.toFixed(2));
                            // ✅ Show Total Product Amount from DB
                            $("#total-product-amount").text(parseFloat(data.total_amount).toFixed(2));

                            // ✅ Show Tax Amounts from DB
                            // ✅ Show Tax Amounts from DB
                            $(".tax-amount").text("0.00");
                            if (normalizedGstOption === "with_gst") {
                                taxes.forEach(function(tax) {
                                    let $el = $("#tax-" + tax.id);
                                    if ($el.length) {
                                        $el.text(parseFloat(tax.amount).toFixed(2));
                                        $el.attr("data-rate", tax.rate); // keep rate synced
                                        $el.attr("data-name", String(tax.name || "").toUpperCase());
                                    }
                                });
                            }

                            syncGstTaxModeUI();
                            updateVisibleTaxLines();


                            // ✅ Show Grand Total from DB (already includes taxes)
                            $("#grand-total").text(parseFloat(data.grand_total).toFixed(2));


                            // ✅ Parse product data from invoice JSON (contains historical prices)
                            let invoiceProducts = [];
                            try {
                                invoiceProducts = JSON.parse(invoice.products);
                            } catch (e) {
                                console.error("Error parsing invoice products", e);
                            }

                            // ✅ Extract category information from data object as fallback/lookup
                            let categoryIds = data.category_ids.split(", ");
                            let categoryNames = data.category_names.split(", ");
                            let productNames = data.product_names.split(", ");

                            // ✅ Clear previous product rows
                            $("#form-container").empty();

                            // ✅ Loop through products & add rows
                            invoiceProducts.forEach(function(item, i) {
                                let productId = item.product_id;
                                // Find product info from the global products array to get the category_id
                                let productInfo = products.find(p => p.id == productId);
                                let categoryId = item.category_id || (productInfo ? productInfo.category_id : null);
                                
                                let price = parseFloat(item.price) || 0;
                                let quantity = parseInt(item.quantity) || 0;

                                let categoryOptions = `<option value="">Category Name</option>`;
                                categories.forEach(cat => {
                                    categoryOptions += `<option value="${cat.id}" ${cat.id == categoryId ? 'selected' : ''}>${cat.name}</option>`;
                                });

                                let productOptions = `<option value="">Product Name</option>`;
                                if (categoryId) {
                                    products.filter(p => p.category_id == categoryId).forEach(p => {
                                        productOptions += `<option value="${p.id}" ${p.id == productId ? 'selected' : ''} data-price="${p.price}">${p.name}</option>`;
                                    });
                                }

                                let rowHtml = `
                                                            <div class="row form-row purchase-form-row">

                                                                <div class="col-xl-3 col-lg-4 col-sm-6 col-6">
                                                                    <div class="form-group">
                                                                        <label>Category Name</label>
                                                                        <select name="category_name[]" class="form-control select2 category-select">
                                                                            ${categoryOptions}
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-xl-2 col-lg-4 col-sm-6 col-6 purchase-product-name-col">
                                                                    <div class="form-group">
                                                                        <label>Product Name</label>
                                                                        <select name="product_name[]" class="form-control select2 product-select">
                                                                            ${productOptions}
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-xl-2 col-lg-4 col-sm-6 col-6 purchase-product-price-col">
                                                                    <div class="form-group">
                                                                        <label>Product Price</label>
                                                                        <input type="number" name="price[]" class="form-control price-input"
                                                                            value="${price}" min="0" step="any" oninput="if(this.value < 0) this.value = 0">
                                                                    </div>
                                                                </div>
                                                                <div class="col-xl-2 col-lg-5 col-sm-6 col-6">
                                                                    <div class="form-group">
                                                                        <label>Product Quantity</label>
                                                                        <input type="number" name="quantity[]" class="form-control quantity-input"
                                                                            value="${quantity}" min="0" oninput="if(this.value < 0) this.value = 0">
                                                                    </div>
                                                                </div>
                                                                <div class="col-xl-2 col-lg-5 col-sm-12 col-12">
                                                                    <div class="form-group">
                                                                        <label>Total Amount</label>
                                                                        <input type="text" name="total[]" class="form-control total-input"
                                                                            value="${(price * quantity).toFixed(2)}" readonly>
                                                                    </div>
                                                                </div>
                                                                 <div class="col-xl-1 col-lg-2 col-sm-12 d-flex align-items-end add-row-btn">
        <button type="button"
            class="btn btn-danger remove-row"
            style="height:36px;width:36px;  margin-bottom: 26px;">
            <img src="{{ env('ImagePath') . 'admin/assets/img/icons/delete.svg' }}" width="14">
        </button>
    </div>

                                                            </div>`;

                                $("#form-container").append(rowHtml);
                            });
                            $(".product-select,.category-select").select2();
                            calculateTotal();

                        } else {
                            Swal.fire("Error!", "Purchase not found!", "error");
                        }
                    },
                    error: function(xhr) {
                        Swal.fire("Error!", "Purchase not found!", "error");
                        // window.location.href = "{{ route('purchase.lists') }}";
                    }
                });
            }

            $(document).on("click", ".btn-submit", function(e) {
                e.preventDefault();

                const $btn = $(this);
                const originalText = $btn.html();

                // Show loader
                $btn.html(
                        '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving...'
                    )
                    .prop('disabled', true);

                if (!validateForm()) {
                    $btn.html(originalText).prop('disabled', false);
                    $btn.html(originalContent).css("pointer-events", "auto");
                    return;
                }
                const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");

                let formData = calculateTotal();
                formData.vendor_id = $("#vendor_name").val();
                formData.purchase_date = $("#purchase_date").val();
                formData.vendor_phone = $("#vendor_phone").val();
                formData.status = $("select[name='status']").val();
                formData.payment_status = $("select[name='payment_status']").val();
                formData.gstTaxMode = getGstTaxMode();

                // ✅ Collect Tax Data
                let taxArray = [];
                const gstOption = $("input[name='gst_option']:checked").val();
                const applicableTaxNames = getApplicableTaxNames();

                if (gstOption === "with_gst") {
                    $(".tax-amount").each(function() {
                        let taxId = $(this).attr("id").split("-")[1];
                        let taxRate = parseFloat($(this).data("rate"));
                        let taxName = String($(this).data("name") || "").trim().toUpperCase();
                        let taxAmount = parseFloat($(this).text());

                        if (!applicableTaxNames.includes(taxName)) {
                            return;
                        }

                        taxArray.push({
                            id: taxId,
                            name: taxName,
                            rate: taxRate,
                            amount: taxAmount,
                        });
                    });
                }

                formData.taxes = taxArray;

                $.ajax({
                    url: "/api/purchase_update/" + invoiceId,
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        "Authorization": "Bearer " + authToken,
                    },
                    contentType: "application/json",
                    data: JSON.stringify({
                        vendor_id: formData.vendor_id,
                        invoice_number: $("#purchase_invoice_no").val(),
                        bill_no: $("#bill_no").val(),
                        purchase_date: formData.purchase_date,
                        vendor_phone: formData.vendor_phone,
                        status: formData.status,
                        payment_status: formData.payment_status,
                        discount: formData.discount,
                        discount_per: formData.discountPer,
                        discount_amount: formData.discountAmount,
                        shipping: formData.shipping,
                        rounding: formData.rounding,
                        grand_total: formData.grandTotal,
                        taxes: formData.taxes,
                        products: formData.products,
                        gst_option: formData.gstOption,
                        gst_tax_mode: formData.gstTaxMode,
                        selectedSubAdminId: selectedSubAdminId
                    }),
                    success: function(response) {
                        // Reset button
                        $btn.html(originalText).prop('disabled', false);

                        if (response.success) {
                            Swal.fire({
                                title: "Success!",
                                text: "Purchase updated successfully!",
                                icon: "success",
                                confirmButtonText: "OK",
                                confirmButtonColor: "#2f198a" // your custom color
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href =
                                        "{{ route('purchase.lists') }}";
                                }
                            });
                        } else {
                            alert("Error: " + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        $btn.html(originalText).prop('disabled', false);
                        $(".error").text("");

                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            const errorMap = {
                                invoice_number: "#purchase_invoice_no",
                                vendor_id: "#vendor_name",
                                purchase_date: "#purchase_date",
                                bill_no: "#bill_no",
                                discount: "#discount",
                                discount_amount: "#discount_amount",
                                shipping: "#shipping",
                                payment_status: "select[name='payment_status']",
                                status: "#purchase_status",
                                purchase_status: "#purchase_status"
                            };

                            Object.keys(xhr.responseJSON.errors).forEach(function(field) {
                                const message = Array.isArray(xhr.responseJSON.errors[field]) ? xhr.responseJSON.errors[field][0] : xhr.responseJSON.errors[field];
                                const selector = errorMap[field] || `[name='${field}']`;
                                const $field = $(selector).first();

                                if ($field.length) {
                                    $field.closest(".form-group").find(".error").text(message);
                                }
                            });

                            return;
                        }

                        console.error(xhr.responseText);
                    }
                });
            });



            // $(document).on("input", ".price-input, .quantity-input", function() {
            //     let value = parseInt($(this).val()) || 0;
            //     if (value < 0) value = 0; // no negatives
            //     $(this).val(value);
            // });

        });
    </script>
@endpush
