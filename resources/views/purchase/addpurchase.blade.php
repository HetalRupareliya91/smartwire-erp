@extends('layout.app')

@section('title', 'Add Purchase')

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

        .gst-header .header-title {
            min-width: 140px;
            font-weight: bold;
            margin: 0;
            font-size: 18px;
            color: #444;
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
            display: block;
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .custom-radio-label:hover input[type="radio"] {
            border-color: #5a50cc;
        }

        .custom-radio-label:hover {
            color: #0056b3;
        }

        .manage_btn {
            color: #fff;
            background: #1b2850;
        }

        .manage_btn:hover {
            color: #e6e4e4ff;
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
            #vendor_name, #vendor_name + .select2-container {
                    width: 308px !important;
                }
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
 
    </style>

    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Add Purchase</h4>
            </div>
            <div class="gst-header">

            <label class="custom-radio-label">
                <input type="radio" name="gst_option" id="without_gst" value="without" checked />
                Without GST
            </label>

            <label class="custom-radio-label">
                <input type="radio" name="gst_option" id="with_gst" value="with" />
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

                    <div class="col-lg-6 col-sm-12 col-12">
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
                    <div class="col-lg-6 col-sm-12 d-none">
                        <div class="form-group">
                            <label>Vendor Phone</label>
                            <input type="number" id="vendor_phone" name="phone" class="form-control"
                                placeholder="Enter Phone">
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
                                <select id="product_name" name="product_name[]" class="form-control select2 product-select"
                                    disabled>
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
                                    placeholder="Enter Price" min="0" step="any"
                                    oninput="if(this.value < 0) this.value = 0">
                                <span class="error text-danger"></span>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-5 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Product Quantity</label>
                                <input type="number" name="quantity[]" class="form-control quantity-input"
                                    placeholder="Enter Quantity" value="1" min="0"
                                    oninput="if(this.value < 0) this.value = 0">
                                <span class="error text-danger"></span>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-5 col-sm-12 col-12">
                            <div class="form-group">
                                <label>Total Amount</label>
                                <input type="text" name="total[]" class="form-control total-input" placeholder="0"
                                    readonly>
                            </div>
                        </div>
                        <div class="col-xl-1 col-lg-2 col-sm-12 add-row-btn">
                            <button type="button" class="btn btn-success add-row">+</button>
                        </div>
                    </div>
                    <div id="form-container"></div>
                </div>

                <div class="row">
                    <div class="col-lg-2 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Bill No.</label>
                            <input type="text" name="bill_no" id="bill_no" class="form-control" placeholder="Bill No"
                                min="0">
                            <span class="error text-danger"></span>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Discount %</label>
                            <input type="number" name="discount" id="discount" class="form-control" placeholder="0.00"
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
                            <input type="number" name="shipping" id="shipping" class="form-control"
                                placeholder="0.00" min="0">
                            <span class="error text-danger"></span>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Purchase Status</label>
                            <select name="status" class="form-control">
                                <option value="">Choose Status</option>
                                <option value="completed">Completed</option>
                                <option value="partially">partially</option>
                                <option value="pending">Pending</option>
                            </select>
                            <span class="error text-danger"></span>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-12 col-lg-2 col-6">
                        <div class="form-group">
                            <label>Payment Mode</label>
                            <select name="payment_mode" id="payment_mode" class="form-control">
                                <option value="">Select Payment Mode</option>
                                <option value="pending">Pending</option>
                                <option value="cash">Cash</option>
                                <option value="online">Online</option>
                                <option value="cashonline">Cash + Online</option>
                                <option value="cheque">Cheque</option>
                            </select>
                            <div class="text-danger error-payment_mode"></div>
                        </div>
                    </div>

                    <div class="col-md-2 col-sm-12 col-lg-2 col-6 d-none" id="paid_type_container">
                        <div class="form-group">
                            <label>Paid Type</label>
                            <select id="paid_type" name="paid_type" class="form-control">
                                <option value="">Select Paid Type</option>
                                <option value="full">Fully Paid</option>
                                <option value="partial">Partially Paid</option>
                            </select>
                            <div class="text-danger error-paid_type"></div>
                        </div>
                    </div>

                    <div class="col-md-2 col-sm-12 col-lg-2 col-6 d-none" id="cash_amount_input_container">
                        <div class="form-group">
                            <label>Cash Amount</label>
                            <input type="number" id="cash_amount_input" name="cash_amount" class="form-control"
                                placeholder="Enter Cash Amount">
                            <span class="text-danger error-cash-amount" id="cash_amount_error"></span>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-12 col-lg-2 col-6 d-none" id="amount_input_container">
                        <div class="form-group">
                            <label>Amount</label>
                            <input type="number" id="amount_input" name="amount" class="form-control"
                                placeholder="Enter Amount">
                            <span class="text-danger error-cash-amount" id="amount_error"></span>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-12 col-lg-2 col-6 d-none" id="upi_amount_input_container">
                        <div class="form-group">
                            <label>Online Amount</label>
                            <input type="number" id="upi_amount_input" name="upi_amount" class="form-control"
                                placeholder="Enter Online Amount">
                            <span class="text-danger error-upi-amount" id="upi_amount_error"></span>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-12 col-lg-2 col-6 d-none" id="pending_amount_container">
                        <div class="form-group">
                            <label>Pending Amount</label>
                            <input type="text" id="pending_amount" name="pending_amount" class="form-control"
                                readonly>
                            <span id="pending_error" style="color:red; font-size:12px;"></span>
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

                                <div id="gst-section" style="display:none;">
                                    @foreach ($taxes as $tax)
                                        <li class="tax-line" data-tax-name="{{ strtoupper($tax->tax_name) }}">
                                            <h4>{{ $tax->tax_name }}</h4>
                                            <h5 style="color: green;">
                                                @if ($currencyPosition === 'right')
                                                    <span class="tax-amount" data-id="{{ $tax->id }}"
                                                        data-rate="{{ $tax->tax_rate }}"
                                                        data-tax-name="{{ strtoupper($tax->tax_name) }}">0.00</span>{{ $currencySymbol }}
                                                @else
                                                    {{ $currencySymbol }}<span class="tax-amount"
                                                        data-id="{{ $tax->id }}"
                                                        data-rate="{{ $tax->tax_rate }}"
                                                        data-tax-name="{{ strtoupper($tax->tax_name) }}">0.00</span>
                                                @endif
                                                ({{ $tax->tax_rate }}%)
                                            </h5>
                                        </li>
                                    @endforeach
                                </div>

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
    </script>
    <script>
        $(document).ready(function() {
            var authToken = localStorage.getItem("authToken");
            // Initialize Select2
            $(".vendor-select,.product-select,.category-select").select2({
            });
            //  $(".select2, .category-select").select2({
            //     tags: true,
            // });
            let invalid = false;

            $('#upi_amount_input').on('keyup input', function() {
                let value = parseFloat($(this).val());
                let $errorSpan = $('#upi_amount_error');

                if (!isNaN(value) && value < 0) {
                    invalid = true;
                    $errorSpan.text('Negative amount is not valid');
                } else {
                    invalid = false;
                    $errorSpan.text('');
                }
            });
            $('#amount_input').on('keyup input', function() {
                let value = parseFloat($(this).val());
                let $errorSpan = $('#amount_error');

                if (!isNaN(value) && value < 0) {
                    invalid = true;
                    $errorSpan.text('Negative amount is not valid');
                } else {
                    invalid = false;
                    $errorSpan.text('');
                }
            });
            $('#cash_amount_input').on('keyup input', function() {
                let value = parseFloat($(this).val());
                let $errorSpan = $('#cash_amount_error');

                if (!isNaN(value) && value < 0) {
                    invalid = true;
                    $errorSpan.text('Negative amount is not valid');
                } else {
                    invalid = false;
                    $errorSpan.text('');
                }
            });

            $('#payment_mode').prop('disabled', true);

            // Watch for changes in the payable amount field
            const target = document.getElementById('grand-total');

            const observer = new MutationObserver(() => {
                let amount = parseFloat($('#grand-total').text());
                if (!isNaN(amount) && amount > 0) {
                    $('#payment_mode').prop('disabled', false);
                } else {
                    $('#payment_mode').val('').prop('disabled', true);
                }
            });

            observer.observe(target, {
                childList: true,
                characterData: true,
                subtree: true
            });

            // $("#payment_mode").change(function() {
            //     const selectedMode = $(this).val();

            //     // Reset all
            //     $("#paid_type").val("");
            //     $("#amount_input").val("");
            //     $("#cash_amount_input").val("");
            //     $("#upi_amount_input").val("");
            //     $("#pending_amount").val("");
            //     $("#amount_error").text("");
            //     $("#cash_amount_error").text("");
            //     $("#upi_amount_error").text("");

            //     if (selectedMode === "cash" || selectedMode === "online" || selectedMode === "cashonline" ||
            //         selectedMode === "cheque" ||
            //         selectedMode === "pending") {
            //         $("#paid_type_container").removeClass("d-none");
            //         $("#emi_container").addClass("d-none");
            //     } else {
            //         $("#paid_type_container, #method_container, #amount_input_container, #cash_amount_input_container, #upi_amount_input_container, #pending_amount_container, #emi_container")
            //             .addClass("d-none");
            //     }

            //     if (selectedMode === "emi") {
            //         $("#emi_container").removeClass("d-none").show();
            //     }

            //     // Hide all specific inputs initially
            //     $("#cash_amount_input_container").addClass("d-none");
            //     $("#upi_amount_input_container").addClass("d-none");
            //     $("#amount_input_container").addClass("d-none");
            //     $("#pending_amount_container").addClass("d-none");
            // });

            $("#payment_mode").change(function () {
                const selectedMode = $(this).val();

                // Reset fields & errors
                $("#paid_type").val("");
                $("#amount_input, #cash_amount_input, #upi_amount_input, #pending_amount").val("");
                $(".error-paid_type, #amount_error, #cash_amount_error, #upi_amount_error, #pending_error").text("");

                // Hide everything by default
                // $("#paid_type_container,
                // #amount_input_container,
                // #cash_amount_input_container,
                // #upi_amount_input_container,
                // #pending_amount_container")
                // .addClass("d-none");

                // 🔴 IMPORTANT: remove required attributes
                $("#paid_type, #amount_input, #cash_amount_input, #upi_amount_input, #pending_amount")
                    .prop("required", false);

                // Hide all containers by default
                $("#paid_type_container, #amount_input_container, #cash_amount_input_container, #upi_amount_input_container, #pending_amount_container")
                    .addClass("d-none");

                // ✅ CASE: PAYMENT MODE = PENDING
                if (selectedMode === "pending") {
                    // Hide everything and return
                    $("#paid_type_container").addClass("d-none");
                    return;
                }

                // ✅ Other payment modes → show Paid Type
                if (["cash", "online", "cashonline", "cheque"].includes(selectedMode)) {
                    $("#paid_type_container").removeClass("d-none");
                }
            });

            $("#paid_type").change(function() {
                const type = $(this).val();
                const selectedMode = $("#payment_mode").val();

                // Clear all fields and errors
                $("#amount_input, #cash_amount_input, #upi_amount_input, #pending_amount").val("");
                $("#cash_amount_error, #upi_amount_error, #amount_error").text("");

                // Hide all input containers first
                $("#amount_input_container, #pending_amount_container, #cash_amount_input_container, #upi_amount_input_container")
                    .addClass("d-none");

                // Remove required attributes initially
                $("#amount_input, #cash_amount_input, #upi_amount_input, #pending_amount").prop("required",
                    false);

                if (type === "full") {
                    invalid1 = false;
                    if (selectedMode === "cash") {
                        $("#amount_input_container").removeClass("d-none");
                        $("#amount_input").prop("required", true);

                    } else if (selectedMode === "online") {
                        $("#amount_input_container").removeClass("d-none");
                        $("#amount_input").prop("required", true);
                    } else if (selectedMode === "cheque") {
                        // For cheque, no additional fields needed
                    } else if (selectedMode === "cashonline") {
                        // Show both if cash + online
                        $("#cash_amount_input_container").removeClass("d-none");
                        $("#upi_amount_input_container").removeClass("d-none");

                        $("#cash_amount_input").prop("required", true);
                        $("#upi_amount_input").prop("required", true);
                    }

                } else if (type === "partial") {
                    if (selectedMode === "cash" || selectedMode === "online" || selectedMode === "cheque") {
                        // Normal partial
                        $("#amount_input_container").removeClass("d-none");
                        $("#pending_amount_container").removeClass("d-none");

                        $("#amount_input").prop("required", true);
                        $("#pending_amount").prop("required", true);

                    } else if (selectedMode === "cashonline") {
                        // Partial with cash + online
                        $("#cash_amount_input_container").removeClass("d-none");
                        $("#upi_amount_input_container").removeClass("d-none");
                        $("#pending_amount_container").removeClass("d-none");

                        $("#cash_amount_input").prop("required", true);
                        $("#upi_amount_input").prop("required", true);
                        $("#pending_amount").prop("required", true);
                    }
                }
            });

            $("#amount_input").on("input", function() {
                const partialPaid = parseFloat($(this).val()) || 0;
                const payable = parseFloat($("#grand-total").text().replace(/[^\d.-]/g, '')) || 0;
                const pending = payable - partialPaid;

                $("#pending_amount").val(pending > 0 ? pending.toFixed(2) : "0.00");
            });
            let invalid1 = false;
            $("#cash_amount_input, #upi_amount_input").on("input", function() {
                const cashPaid = parseFloat($("#cash_amount_input").val()) || 0;
                const onlinePaid = parseFloat($("#upi_amount_input").val()) || 0;
                const payable = parseFloat($("#grand-total").text().replace(/[^\d.-]/g, '')) || 0;

                const totalPaid = cashPaid + onlinePaid;
                const pending = payable - totalPaid;

                // Update pending field
                $("#pending_amount").val(pending >= 0 ? pending.toFixed(2) : "0.00");


                // Validation
                if (pending < 0 || isNaN(pending)) {
                    invalid1 = true;
                    $("#pending_error").text("Enter correct amount cash + online"); // <-- your error span
                } else {
                    invalid1 = false;
                    $("#pending_error").text("");
                }
            });

            $("#amount_input").on("input", function() {
                const cashPaid = parseFloat($("#amount_input").val()) || 0;

                const payable = parseFloat($("#grand-total").text().replace(/[^\d.-]/g, '')) || 0;

                const totalPaid = cashPaid;
                const pending = payable - totalPaid;

                // Update pending field
                $("#pending_amount").val(pending > 0 ? pending.toFixed(2) : "0.00");

                // Validation
                if (pending <= 0 || isNaN(pending)) {
                    invalid1 = true;
                    $("#pending_error").text(
                        "Cannot enter more than payable amount"); // <-- your error span
                } else {
                    invalid1 = false;
                    $("#pending_error").text("");
                }
            });

            function validateFullPayment() {
                const payable = parseFloat($("#grand-total").text().replace(/[^\d.-]/g, '')) || 0;
                const cash = parseFloat($("#cash_amount_input").val()) || 0;
                const upi = parseFloat($("#upi_amount_input").val()) || 0;
                const total = cash + upi;

                // Clear previous messages
                $("#cash_amount_error").text("");
                $("#upi_amount_error").text("");

                if ($("#paid_type").val() === "full") {
                    if (total !== payable) {
                        const msg = `Cash + UPI must equal payable amount (₹${payable})`;
                        $("#cash_amount_error").text(msg);
                        $("#upi_amount_error").text(msg);
                        return false;
                    }
                }

                return true;
            }


            // Bind validation on input
            $("#cash_amount_input, #upi_amount_input").on("input", function() {
                validateFullPayment();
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
                                                        <select name="product_name[]" class="form-control select2 product-select" disabled>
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
                                                        <input type="number" name="quantity[]" class="form-control quantity-input" placeholder="Enter Quantity" value="1" min="0" oninput="if(this.value < 0) this.value = 0">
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

            // Update Vendor Phone when Vendor is selected
            $("#vendor_name").on("change", function() {
                let phone = $(this).find(":selected").data("phone");
                $("#vendor_phone").val(phone ? phone : "");
            });



            // Update Product Price when selecting a Product
            $(document).ready(function() {

                $('.category-select').on('change', function() {
                    var selectedCategory = $(this).val();
                    var $productDropdown = $(this).closest('.form-row').find('.product-select');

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
                        $productDropdown.closest('.form-group').find('.error').text('');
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
                const applicableTaxNames = getApplicableTaxNames();

                $(".tax-line").each(function() {
                    const taxName = String($(this).data("tax-name") || "")
                        .trim()
                        .toUpperCase();
                    const shouldShow = applicableTaxNames.includes(taxName);

                    $(this).toggle(shouldShow);
                    if (!shouldShow) {
                        $(this).find(".tax-amount").text("0.00");
                    }
                });
            }

            $('input[name="gst_option"]').on('change', function() {
                syncGstTaxModeUI();
                updateVisibleTaxLines();
                calculateTotal(discountInputMode);
            });

            $('input[name="gst_tax_mode"]').on('change', function() {
                updateVisibleTaxLines();
                calculateTotal(discountInputMode);
            });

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

                let totalTaxAmount = 0;
                if ($('#with_gst').is(':checked')) {
                    updateVisibleTaxLines();
                    $('#gst-section').show();
                    $(".tax-amount").each(function() {
                        let taxName = String($(this).data("tax-name") || "")
                            .trim()
                            .toUpperCase();

                        if (!getApplicableTaxNames().includes(taxName)) {
                            $(this).text('0.00');
                            return;
                        }

                        let taxRate = parseFloat($(this).data("rate")) || 0;
                        let taxAmount = (afterDiscount * taxRate) / 100;
                        totalTaxAmount += taxAmount;
                        $(this).text(taxAmount.toFixed(2));
                    });
                } else {
                    $('#gst-section').hide();
                    $(".tax-amount").text('0.00');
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
                    totalAmount: totalAmount,
                    discount: discountPercent,
                    discountPer: discountPercent,
                    discountAmount: discountAmount,
                    taxAmount: totalTaxAmount,
                    shipping: shipping,
                    rounding: roundingAmount,
                    grandTotal: roundedGrandTotal,
                    calculatedGrandTotal: calculatedGrandTotal,
                };
            }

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

            // Form Validation
            function validateForm() {
                let isValid = true;

                // Clear previous errors
                $(".error").text("");

                // Validate Vendor
                if ($("#vendor_name").val() === "") {
                    $("#vendor_name").closest(".form-group").find(".error").text("Vendor is required.");
                    isValid = false;
                }
                // if ($("#vendor_phone").val().trim() === "") {
                //     $("#vendor_phone").closest(".form-group").find(".error").text("Phone number is required.");
                //     isValid = false;
                // }

                // Validate Product Fields
                $(".form-row").each(function() {
                    let productSelect = $(this).find(".product-select");
                    let categorySelect = $(this).find(".category-select");
                    let priceInput = $(this).find(".price-input");
                    let quantityInput = $(this).find(".quantity-input");

                    if (productSelect.val() === "") {
                        productSelect.closest(".form-group").find(".error").text("Product is required.");
                        isValid = false;
                    }
                    if (categorySelect.val() === "") {
                        categorySelect.closest(".form-group").find(".error").text("Category is required.");
                        isValid = false;
                    }
                    if (priceInput.val().trim() === "" || parseFloat(priceInput.val()) <= 0) {
                        priceInput.closest(".form-group").find(".error").text("Valid price is required.");
                        isValid = false;
                    }
                    if (quantityInput.val().trim() === "" || parseInt(quantityInput.val()) <= 0) {
                        quantityInput.closest(".form-group").find(".error").text(
                            "Valid quantity is required.");
                        isValid = false;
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

                // Validate Payment Mode when grand total > 0
                let grandTotal = parseFloat($('#grand-total').text()) || 0;
                if (grandTotal > 0 && $('#payment_mode').val() !== 'pending') {

                    if ($('#payment_mode').val() === "") {
                        $('.error-payment_mode').text('Payment mode is required.');
                        isValid = false;
                    } else {
                        $('.error-payment_mode').text('');

                        // Validate Paid Type
                        if ($('#paid_type').val() === "") {
                            $('.error-paid_type').text('Paid type is required.');
                            isValid = false;
                        } else {
                            $('.error-paid_type').text('');

                            let paymentMode = $('#payment_mode').val();
                            let paidType = $('#paid_type').val();

                            // Validate amounts based on payment mode and paid type
                            if (paidType === 'full') {
                                if (paymentMode === 'cash') {
                                    // For cash full payment, validate amount field
                                    let amount = parseFloat($('#amount_input').val()) || 0;
                                    if (amount <= 0) {
                                        $('#amount_error').text('Amount is required for full payment.');
                                        isValid = false;
                                    } else if (amount !== grandTotal) {
                                        $('#amount_error').text('Amount must equal the grand total for full payment.');
                                        isValid = false;
                                    } else {
                                        $('#amount_error').text('');
                                    }
                                } else if (paymentMode === 'online') {
                                    // For online full payment, validate amount field
                                    let amount = parseFloat($('#amount_input').val()) || 0;
                                    if (amount <= 0) {
                                        $('#amount_error').text('Amount is required for full payment.');
                                        isValid = false;
                                    } else if (amount !== grandTotal) {
                                        $('#amount_error').text('Amount must equal the grand total for full payment.');
                                        isValid = false;
                                    } else {
                                        $('#amount_error').text('');
                                    }
                                } else if (paymentMode === 'cashonline') {
                                    // For cash + online full payment, validate both fields
                                    let cashAmount = parseFloat($('#cash_amount_input').val()) || 0;
                                    let upiAmount = parseFloat($('#upi_amount_input').val()) || 0;
                                    let totalAmount = cashAmount + upiAmount;

                                    if (cashAmount <= 0) {
                                        $('#cash_amount_error').text('Cash amount is required for full payment.');
                                        isValid = false;
                                    } else if (upiAmount <= 0) {
                                        $('#upi_amount_error').text('Online amount is required for full payment.');
                                        isValid = false;
                                    } else if (totalAmount !== grandTotal) {
                                        $('#cash_amount_error').text('Cash + Online amount must equal the grand total for full payment.');
                                        $('#upi_amount_error').text('Cash + Online amount must equal the grand total for full payment.');
                                        isValid = false;
                                    } else {
                                        $('#cash_amount_error').text('');
                                        $('#upi_amount_error').text('');
                                    }
                                } else if (paymentMode === 'cheque') {
                                    // For cheque payment, no additional validation needed for full payment
                                }
                            } else if (paidType === 'partial') {
                                if (paymentMode === 'cash' || paymentMode === 'online' || paymentMode === 'cheque') {
                                    // For partial cash/online/cheque payment, validate amount field
                                    let amount = parseFloat($('#amount_input').val()) || 0;
                                    if (amount <= 0) {
                                        $('#amount_error').text('Amount is required for partial payment.');
                                        isValid = false;
                                    } else if (amount >= grandTotal) {
                                        $('#amount_error').text('Amount must be less than the grand total for partial payment.');
                                        isValid = false;
                                    } else {
                                        $('#amount_error').text('');
                                    }
                                } else if (paymentMode === 'cashonline') {
                                    // For partial cash + online payment, validate both fields
                                    let cashAmount = parseFloat($('#cash_amount_input').val()) || 0;
                                    let upiAmount = parseFloat($('#upi_amount_input').val()) || 0;
                                    let totalAmount = cashAmount + upiAmount;

                                    if (cashAmount <= 0 && upiAmount <= 0) {
                                        $('#cash_amount_error').text('Either cash or online amount is required for partial payment.');
                                        $('#upi_amount_error').text('Either cash or online amount is required for partial payment.');
                                        isValid = false;
                                    } else if (totalAmount >= grandTotal) {
                                        $('#cash_amount_error').text('Total amount must be less than the grand total for partial payment.');
                                        $('#upi_amount_error').text('Total amount must be less than the grand total for partial payment.');
                                        isValid = false;
                                    } else {
                                        $('#cash_amount_error').text('');
                                        $('#upi_amount_error').text('');
                                    }
                                }
                            }
                        }
                    }
                }

                return isValid;
            }

            // Submit Form via AJAX
            $(".btn-submit").click(function(e) {
                e.preventDefault();

                // First validate the form
                if (!validateForm()) {
                    return;
                }

                // Show confirmation dialog after validation passes
                Swal.fire({
                    title: 'Confirm Purchase Submission',
                    text: 'Are you sure you want to submit this purchase?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#2f198a',
                    cancelButtonColor: '#ff9f43',
                    confirmButtonText: 'Yes, Submit!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Proceed with the original submission logic
                        submitPurchase();
                    }
                });
            });

            // Extract the original submission logic into a separate function
            function submitPurchase() {
                let $btn = $(".btn-submit");
                let originalContent = $btn.html();

                // Show spinner and disable button
                $btn.html(
                    '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving...'
                ).css("pointer-events", "none");

                let formData = calculateTotal();
                formData.vendor_id = $("#vendor_name").val();
                formData.vendor_phone = $("#vendor_phone").val();
                formData.status = $("select[name='status']").val();

                // Collect tax details
                let taxes = [];
                let gstOption = $("input[name='gst_option']:checked").val();
                let gstTaxMode = getGstTaxMode();
                let applicableTaxNames = getApplicableTaxNames();

                if (gstOption === "with") {
                    $(".tax-amount").each(function() {
                        let taxName = String($(this).data("tax-name") || "")
                            .trim()
                            .toUpperCase();

                        if (!applicableTaxNames.includes(taxName)) {
                            return;
                        }

                        let taxItem = {
                            id: $(this).data("id"),
                            name: taxName,
                            rate: $(this).data("rate"),
                            amount: parseFloat($(this).text())
                        };
                        taxes.push(taxItem);
                    });
                }
                const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
                // Get GST option (radio)
                let gst_option = $("input[name='gst_option']:checked").val();
                // Get payment details
                let bill_no = $("#bill_no").val();
                let payment_mode = $("#payment_mode").val();
                let paid_type = $("#paid_type").val();
                let cash_amount = $("#cash_amount_input").val();
                let upi_amount = $("#upi_amount_input").val();
                let amount = null;

                if (paid_type === 'full') {
                    amount = formData.grandTotal;
                } else {
                    amount = $("#amount_input").val();
                }

                console.log(amount);
                console.log(paid_type);
                console.log(formData.grandTotal);
                let remaining_amount = $("#pending_amount").val();

                $.ajax({
                    url: "/api/purchase_order",
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        "Authorization": "Bearer " + authToken,
                    },
                    contentType: "application/json",
                    data: JSON.stringify({
                        vendor_id: formData.vendor_id,
                        vendor_phone: formData.vendor_phone,
                        status: formData.status,
                        discount: formData.discount,
                        discount_per: formData.discountPer,
                        discount_amount: formData.discountAmount,
                        shipping: formData.shipping,
                        rounding: formData.rounding,
                        grand_total: formData.grandTotal,
                        products: formData.products,
                        taxes: taxes,
                        gst_option: gst_option,
                        gst_tax_mode: gstTaxMode,
                        payment_mode: payment_mode,
                        bill_no: bill_no,
                        paid_type: paid_type,
                        cash_amount: cash_amount,
                        upi_amount: upi_amount,
                        amount: amount,
                        remaining_amount: remaining_amount,
                        selectedSubAdminId: selectedSubAdminId
                    }),
                    success: function(response) {
                        $btn.html(originalContent).css("pointer-events", "auto");

                        const purchaseId = response.purchase_id;

                        if (response.success) {
                            Swal.fire({
                                title: "Success",
                                text: response.message,
                                icon: "success",
                                confirmButtonText: "OK",
                                confirmButtonColor: "#2f198a" // Set custom button color
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Open the PDF in a new tab
                                    window.open("/purchase/invoice/pdf/" + purchaseId,
                                        "_blank");

                                    // Redirect to purchase view page
                                    window.location.href = "/print-purchase/" +
                                        purchaseId;
                                }
                            });
                        } else {
                            alert("Error: " + response.message);
                        }
                    },
                    error: function(xhr) {
                        $btn.html(originalContent).css("pointer-events", "auto");

                        // Clear previous errors
                        $(".error").text("");

                        if (xhr.status === 422 && xhr.responseJSON.errors) {

                            let errors = xhr.responseJSON.errors;

                            // Bill No error
                            if (errors.bill_no) {
                                $("#bill_no")
                                    .closest(".form-group")
                                    .find(".error")
                                    .text(errors.bill_no[0]);
                            }

                            // Vendor error
                            if (errors.vendor_id) {
                                $("#vendor_name")
                                    .closest(".form-group")
                                    .find(".error")
                                    .text(errors.vendor_id[0]);
                            }

                            // Status error
                            if (errors.status) {
                                $("select[name='status']")
                                    .closest(".form-group")
                                    .find(".error")
                                    .text(errors.status[0]);
                            }

                            return;
                        }

                        // Handle validation errors
                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            let errors = xhr.responseJSON.errors;

                            // Clear previous errors
                            $(".error").text("");
                            $(".error-payment_mode").text("");
                            $(".error-paid_type").text("");
                            $("#amount_error").text("");
                            $("#cash_amount_error").text("");
                            $("#upi_amount_error").text("");

                            // Display validation errors
                            if (errors.payment_mode) {
                                $(".error-payment_mode").text(errors.payment_mode[0]);
                            }

                            if (errors.paid_type) {
                                $(".error-paid_type").text(errors.paid_type[0]);
                            }

                            if (errors.amount) {
                                $("#amount_error").text(errors.amount[0]);
                            }

                            if (errors.cash_amount) {
                                $("#cash_amount_error").text(errors.cash_amount[0]);
                            }

                            if (errors.upi_amount) {
                                $("#upi_amount_error").text(errors.upi_amount[0]);
                            }

                            // Also show other field errors
                            if (errors.bill_no) {
                                $("#bill_no").closest(".form-group").find(".error").text(errors.bill_no[0]);
                            }

                            if (errors.vendor_id) {
                                $("#vendor_name").closest(".form-group").find(".error").text(errors.vendor_id[0]);
                            }

                            if (errors.status) {
                                $("select[name='status']").closest(".form-group").find(".error").text(errors.status[0]);
                            }
                        } else {
                            // Fallback error popup
                            Swal.fire({
                                title: "Error",
                                text: xhr.responseJSON?.message || "Something went wrong",
                                icon: "error"
                            });
                        }
                    }
                });
            }

            syncGstTaxModeUI();
            updateVisibleTaxLines();
        });
    </script>
@endpush
