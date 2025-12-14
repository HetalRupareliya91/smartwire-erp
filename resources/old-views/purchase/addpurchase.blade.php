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
</style>
@php
$vendors = App\Models\User::where('role', 'vendor')
->where('isDeleted', 0) // Only non-deleted vendors
->get();
$taxes = App\Models\TaxRate::where('status', 'active')->get();
$products = App\Models\Product::where('isDeleted', 0)->get();
$categories = App\Models\Category::where('isDeleted', 0)->get();
$settings = \DB::table('settings')->first();
$currencySymbol = $settings->currency_symbol ?? '₹';
$currencyPosition = $settings->currency_position ?? 'left';
$productsArray = $products->map(function ($product) {
return [
'id' => $product->id,
'name' => $product->name,
'category_id' => $product->category_id,
'price' => $product->price,
];
});
$productsJson = json_encode($productsArray);
@endphp
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Add Purchase</h4>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-lg-6 col-sm-12">
                    <div class="form-group">
                        <label>Vendor Name</label>
                        <select id="vendor_name" name="vendor_id" class="form-control select2">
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
            <div class="mt-2">
                <div class="row form-row">

                        <div class="col-lg-3 col-sm-12 col-6">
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
                        <div class="col-lg-2 col-sm-12 col-6">
                            <div class="form-group">
                                <label>Product Name</label>
                                <select id="product_name" name="product_name[]" class="form-control select2 product-select"
                                    disabled>
                                    <option value="">Product Name</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" data-price="{{ $product->price }}"
                                            data-category="{{ $product->category_id }}">
                                            {{ $product->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <span class="error text-danger"></span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-12 col-6">
                            <div class="form-group">
                                <label>Product Price</label>
                                <input type="number" name="price[]" class="form-control price-input"
                                    placeholder="Enter Price" min="0">
                                <span class="error text-danger"></span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-12 col-6">
                            <div class="form-group">
                                <label>Product Quantity</label>
                                <input type="number" name="quantity[]" class="form-control quantity-input"
                                    placeholder="Enter Quantity" value="0" min="0">
                                <span class="error text-danger"></span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-12 col-12">
                            <div class="form-group">
                                <label>Total Amount</label>
                                <input type="text" name="total[]" class="form-control total-input" placeholder="0" readonly>
                            </div>
                        </div>
                        <div class="col-lg-1 col-sm-12 add-row-btn">
                            <button type="button" class="btn btn-success add-row">+</button>
                        </div>
                    </div>

                    <!-- Placeholder for additional rows -->
                    <div id="form-container"></div>
                </div>

                <div class="row">
                    <!-- <div class="col-lg-3 col-sm-6 col-12">
                                                                                <div class="form-group">
                                                                                    <label>Discount</label>
                                                                                    <input type="number" name="discount" id="discount" class="form-control" placeholder="0.00%">
                                                                                    <span class="error text-danger"></span>
                                                                                </div>
                                                                            </div> -->
                    <div class="col-lg-3 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Shipping</label>
                            <input type="number" name="shipping" id="shipping" class="form-control" placeholder="0.00"
                                min="0">
                            <span class="error text-danger"></span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-12">
                        <div class="form-group">
                            <label>Purchase Status</label>
                            <select name="status" class="form-control">
                                <option value="">Choose Status</option>
                                <option value="completed">Completed</option>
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
                                        @if($currencyPosition === 'right')
                                            <span id="total-product-amount">0.00</span>{{ $currencySymbol }}
                                        @else
                                            {{ $currencySymbol }}<span id="total-product-amount">0.00</span>
                                        @endif
                                    </h5>
                                </li>

                                @foreach ($taxes as $tax)
                                    <li>
                                        <h4>{{ $tax->tax_name }}</h4>
                                        <h5 style="color: green;">
                                            @if($currencyPosition === 'right')
                                                <span class="tax-amount" data-id="{{ $tax->id }}"
                                                    data-rate="{{ $tax->tax_rate }}">0.00</span>{{ $currencySymbol }}
                                            @else
                                                {{ $currencySymbol }}<span class="tax-amount" data-id="{{ $tax->id }}"
                                                    data-rate="{{ $tax->tax_rate }}">0.00</span>
                                            @endif
                                            ({{ $tax->tax_rate }}%)
                                        </h5>
                                    </li>
                                @endforeach

                                <li>
                                    <h4>Shipping</h4>
                                    <h5 style="color: green;">
                                        @if($currencyPosition === 'right')
                                            <span id="shipping-amount">0.00</span>{{ $currencySymbol }}
                                        @else
                                            {{ $currencySymbol }}<span id="shipping-amount">0.00</span>
                                        @endif
                                    </h5>
                                </li>

                                <li class="total">
                                    <h4>Grand Total</h4>
                                    <h5 style="color: green;">
                                        @if($currencyPosition === 'right')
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
        $(document).ready(function () {
            var authToken = localStorage.getItem("authToken");
            // Initialize Select2
            $(".select2, .category-select").select2({
                tags: true,
            });

            // Add new form row dynamically
            $(document).on("click", ".add-row", function () {
                let row = `
                                            <div class="row form-row">

                                                <div class="col-lg-3 col-sm-12 col-6">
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
                                                <div class="col-lg-2 col-sm-12 col-6">
                                                    <div class="form-group">
                                                        <label>Product Name</label>
                                                        <select name="product_name[]" class="form-control select2 product-select" disabled>
                                                            <option value="">Product Name</option>
                                                            @foreach ($products as $product)
                                                                <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-category="{{ $product->category_id }}">{{ $product->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <span class="error text-danger"></span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-sm-12 col-6">
                                                    <div class="form-group">
                                                        <label>Product Price</label>
                                                        <input type="number" name="price[]" class="form-control price-input" placeholder="Enter Price" min="0">
                                                        <span class="error text-danger"></span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-sm-12 col-6">
                                                    <div class="form-group">
                                                        <label>Product Quantity</label>
                                                        <input type="number" name="quantity[]" class="form-control quantity-input" placeholder="Enter Quantity" value="0" min="0">
                                                        <span class="error text-danger"></span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-sm-12 col-12">
                                                    <div class="form-group">
                                                        <label>Total Amount</label>
                                                        <input type="text" name="total[]" class="form-control total-input" placeholder="0" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-sm-12 add-row-btn">
                                                    <button type="button" class="btn btn-danger remove-row">-</button>
                                                </div>
                                            </div>`;

                let newRow = $(row).appendTo("#form-container");

                // Reinitialize Select2 for dynamically added elements
                newRow.find(".select2, .category-select").select2({
                    tags: true
                });
            });

            // Remove form row dynamically
            $(document).on("click", ".remove-row", function () {
                $(this).closest(".form-row").remove();
                calculateTotal();
            });

            // Update Vendor Phone when Vendor is selected
            $("#vendor_name").on("change", function () {
                let phone = $(this).find(":selected").data("phone");
                $("#vendor_phone").val(phone ? phone : "");
            });



            // Update Product Price when selecting a Product
            $(document).ready(function () {

                $('.category-select').on('change', function () {
                    var selectedCategory = $(this).val();
                    var $productDropdown = $(this).closest('.col-lg-3, .col-sm-12').siblings().find('.product-select');

                    // Clear current options
                    $productDropdown.empty();

                    if (selectedCategory) {
                        // Enable dropdown when category is selected
                        $productDropdown.prop('disabled', false);

                        // Add default placeholder
                        $productDropdown.append('<option value="">Product Name</option>');

                        // Filter products by category
                        var filteredProducts = products.filter(p => p.category_id == selectedCategory);

                        filteredProducts.forEach(function (product) {
                            $productDropdown.append(`<option value="${product.id}" data-price="${product.price}">${product.name}</option>`);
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

            $(document).on("change", ".product-select", function () {
                let selectedOption = $(this).find("option:selected");
                let price = selectedOption.data("price") || 0;
                let categoryId = selectedOption.data("category") || ""; // Get category ID

                let row = $(this).closest(".form-row");

                // Set price in input field
                row.find(".price-input").val(parseInt(price)).trigger("input");

            });

            $(document).ready(function () {
                // Delegated change event for category-select
                $(document).on('change', '.category-select', function () {
                    var selectedCategory = $(this).val();

                    var $row = $(this).closest('.form-row'); // find the row of this select
                    var $productDropdown = $row.find('.product-select');

                    // Clear current options
                    $productDropdown.empty();

                    if (selectedCategory) {
                        $productDropdown.prop('disabled', false);

                        $productDropdown.append('<option value="">Product Name</option>');

                        // Filter products by category
                        var filteredProducts = products.filter(p => p.category_id == selectedCategory);

                        filteredProducts.forEach(function (product) {
                            $productDropdown.append(`<option value="${product.id}" data-price="${product.price}">${product.name}</option>`);
                        });
                    } else {
                        $productDropdown.prop('disabled', true);
                        $productDropdown.append('<option value="">Product Name</option>');
                    }

                    // Refresh Select2
                    $productDropdown.select2('destroy').select2();
                });

                // Delegated change event for product-select
                $(document).on('change', '.product-select', function () {
                    let selectedOption = $(this).find("option:selected");
                    let price = selectedOption.data("price") || 0;

                    let $row = $(this).closest('.form-row');
                    $row.find(".price-input").val(parseInt(price)).trigger("input");
                });
            });

        // Calculate Total when Price or Quantity is updated
        $(document).on("input", ".price-input, .quantity-input", function() {
            let row = $(this).closest(".form-row");
            let price = parseFloat(row.find(".price-input").val()) || 0;
            let quantity = parseInt(row.find(".quantity-input").val()) || 0;
            let total = price * quantity;
            row.find(".total-input").val(total.toFixed(2));
            calculateTotal();
        });

        function calculateTotal() {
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

            // **Update Total Product Amount**
            $("#total-product-amount").text(totalAmount.toFixed(2));

            let discountPercent = parseFloat($("#discount").val()) || 0;
            let discountAmount = (totalAmount * discountPercent) / 100;
            let shipping = parseFloat($("#shipping").val()) || 0;

            // **Calculate Multiple Taxes**
            let totalTaxAmount = 0;
            $(".tax-amount").each(function() {
                let taxRate = parseFloat($(this).data("rate")) || 0;
                let taxAmount = (totalAmount * taxRate) / 100;
                totalTaxAmount += taxAmount;
                $(this).text(taxAmount.toFixed(2)); // Update UI
            });

            let grandTotal = totalAmount + shipping - discountAmount + totalTaxAmount;

            $("#grand-total").text(grandTotal.toFixed(2));
            $("#shipping-amount").text(shipping.toFixed(2));

            return {
                products: products,
                totalProductAmount: totalAmount,
                totalAmount: totalAmount,
                discount: discountPercent,
                discountAmount: discountAmount,
                taxAmount: totalTaxAmount,
                shipping: shipping,
                grandTotal: grandTotal,
            };
        }

        // Update calculation when any relevant input changes
        $(document).on("input", "#discount, #shipping, .price-input, .quantity-input", function() {
            calculateTotal();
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
                    quantityInput.closest(".form-group").find(".error").text("Valid quantity is required.");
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
                $("select[name='status']").closest(".form-group").find(".error").text("Please select a status.");
                isValid = false;
            }

            return isValid;
        }

        // Submit Form via AJAX
        $(".btn-submit").click(function(e) {
            e.preventDefault();

            let $btn = $(this);
            let originalContent = $btn.html();

            // Show spinner and disable button
            $btn.html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving...').css("pointer-events", "none");

            if (!validateForm()) {
                $btn.html(originalContent).css("pointer-events", "auto");
                return;
            }

            let formData = calculateTotal();
            formData.vendor_id = $("#vendor_name").val();
            formData.vendor_phone = $("#vendor_phone").val();
            formData.status = $("select[name='status']").val();

            // Collect tax details
            let taxes = [];
            $(".tax-amount").each(function() {
                let taxItem = {
                    id: $(this).data("id"), // Tax ID
                    name: $(this).closest("li").find("h4").text(), // Tax Name
                    rate: $(this).data("rate"), // Tax Rate
                    amount: parseFloat($(this).text()) // Tax Amount
                };
                taxes.push(taxItem);
            });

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
                    shipping: formData.shipping,
                    grand_total: formData.grandTotal,
                    products: formData.products,
                    taxes: taxes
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
                            confirmButtonColor: "#ff9f43" // Set custom button color
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Open the PDF in a new tab
                                window.open("/purchase/invoice/pdf/" + purchaseId, "_blank");

                                // Redirect to purchase view page
                                window.location.href = "/print-purchase/" + purchaseId;
                            }
                        });
                    } else {
                        alert("Error: " + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    $btn.html(originalContent).css("pointer-events", "auto");
                    $(".error").text(""); // Clear previous

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        let message = xhr.responseJSON.message;

                        if (message.includes("phone number")) {
                            $("#vendor_phone").closest(".form-group").find(".error").text(message);
                        } else {
                            Swal.fire({
                                title: "Error",
                                text: message,
                                icon: "error",
                                confirmButtonText: "OK"
                            });
                        }
                    } else {
                        alert("Something went wrong!");
                    }

                    console.error(xhr.responseText); // For debugging
                }

            });
        });
    });
</script>
@endpush