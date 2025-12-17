@extends('layout.app')

@section('title', 'Shop Settings')

@section('content')
<style>
    @media screen and (max-width: 768px) {
            .form-group {
                margin-bottom: 15px !important
            }
            .image-upload input[type=file] {
                height: 115px !important;
            }
        }
</style>
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Shop Setting</h4>
                
            </div>
            <div class="page-btn">
                <a href="{{route('auth.profile')}}" class="btn btn-added">View Profile</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-3 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Shop Name<span class="manitory">*</span></label>
                            <input type="text" id="shop_name" placeholder="Enter Title">
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Shop Email<span class="manitory">*</span></label>
                            <input type="text" id="email" placeholder="Enter email">
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Shop Phone<span class="manitory">*</span></label>
                            <input type="text" id="phone" placeholder="Enter Phone">
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-6">
                        <div class="form-group">
                            <label>GST Number</label>
                            <input type="text" id="gst_num" placeholder="Enter GST Number">
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <div class="form-group">
                            <label>Shop Address<span class="manitory">*</span></label>
                            <textarea id="address" placeholder="Enter Address" rows="3" class="form-control"></textarea>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-sm-12 col-6">
                        <div class="form-group">
                            <label>Shop Currency Symbol <span class="manitory">*</span></label>
                            <select id="currency_symbol" class="form-select">
                                <option value="₹" selected>₹ (Indian Rupee)</option>
                                <option value="$">$ (US Dollar)</option>
                                <option value="€">€ (Euro)</option>
                                <option value="£">£ (British Pound)</option>
                                <option value="¥">¥ (Japanese Yen)</option>
                                <option value="₩">₩ (South Korean Won)</option>
                                <option value="₽">₽ (Russian Ruble)</option>
                                <option value="₺">₺ (Turkish Lira)</option>
                                <option value="₫">₫ (Vietnamese Dong)</option>
                                <option value="฿">฿ (Thai Baht)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-12 col-6">
                        <div class="form-group">
                            <label for="currency_position" class="form-label">
                                Currency Symbol Position
                            </label>
                            <select class="form-select" id="currency_position" name="currency_position" required>
                                
                                <option value="left">Left (e.g. ₹100 or $100)</option>
                                <option value="right">Right (e.g. 100₹ or 100$)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-lg-12 col-6">
                        <div class="form-group">
                            <label>Shop Logo</label>
                            <div class="image-upload">
                                <input type="file" id="logo" accept="image/*">
                                <div class="image-uploads">
                                    <img src="admin/assets/img/icons/upload.svg" alt="img">
                                    <h4>Drag and drop a file to upload</h4>
                                </div>
                            </div>
                            <img id="logo_preview" src="" alt="Logo Preview"
                                style="display:none; max-width: 100px; margin-top: 10px;">
                        </div>
                    </div>

                    <div class="col-lg-12 col-6">
                        <div class="form-group">
                            <label>Shop Favicon</label>
                            <div class="image-upload">
                                <input type="file" id="favicon" accept="image/*">
                                <div class="image-uploads">
                                    <img src="admin/assets/img/icons/upload.svg" alt="img">
                                    <h4>Drag and drop a file to upload</h4>
                                </div>
                            </div>
                            <img id="favicon_preview" src="" alt="Favicon Preview"
                                style="display:none; max-width: 50px; margin-top: 10px;">
                        </div>
                    </div>

                    <!-- Document Settings in Row -->
                    <div class="row mt-4">
                        <!-- Sales Settings -->
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="enable_sales_thank_you" name="enable_sales_thank_you">
                                <label class="form-check-label h5" for="enable_sales_thank_you">Sales</label>
                            </div>
                            <div class="form-group mt-2">
                                <textarea id="sales_thank_you_message" class="form-control" rows="3" placeholder="Enter thank you message for sales"></textarea>
                            </div>
                        </div>

                        <!-- Quotation Settings -->
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="enable_quotation_thank_you" name="enable_quotation_thank_you">
                                <label class="form-check-label h5" for="enable_quotation_thank_you">Quotation</label>
                            </div>
                            <div class="form-group mt-2">
                                <textarea id="quotation_thank_you_message" class="form-control" rows="3" placeholder="Enter thank you message for quotation"></textarea>
                            </div>
                        </div>

                        <!-- Invoice Settings -->
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="enable_invoice_thank_you" name="enable_invoice_thank_you">
                                <label class="form-check-label h5" for="enable_invoice_thank_you">Invoice</label>
                            </div>
                            <div class="form-group mt-2">
                                <textarea id="invoice_thank_you_message" class="form-control" rows="3" placeholder="Enter thank you message for invoice"></textarea>
                            </div>
                        </div>

                        <!-- Delivery Settings -->
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="enable_delivery_thank_you" name="enable_delivery_thank_you">
                                <label class="form-check-label h5" for="enable_delivery_thank_you">Delivery</label>
                            </div>
                            <div class="form-group mt-2">
                                <textarea id="delivery_thank_you_message" class="form-control" rows="3" placeholder="Enter thank you message for delivery"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <a href="javascript:void(0);" class="btn btn-submit me-2">Submit</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function () {
            var authToken = localStorage.getItem("authToken");

            // Load General Settings Data
            function loadGeneralSettings() {
                $.ajax({
                    url: "{{ route('general-settings.show') }}",
                    type: "GET",
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    success: function (response) {
                        console.log(response.settings.currency_position);

                        $("#shop_name").val(response.settings.name);
                        $("#gst_num").val(response.settings.gst_num);
                        $("#email").val(response.settings.email);
                        $("#phone").val(response.settings.phone);
                        $("#address").val(response.settings.address);
                        if (response.settings.currency_position) {
                            $("#currency_position").val(response.settings.currency_position).trigger("change");
                        }
                        $("#currency_symbol").val(response.settings.currency_symbol);

                        // Thank You Messages
                        if (response.settings.enable_sales_thank_you === 1) {
                            $("#enable_sales_thank_you").prop("checked", true);
                        }
                        $("#sales_thank_you_message").val(response.settings.sales_thank_you_message || '');
                        
                        if (response.settings.enable_quotation_thank_you === 1) {
                            $("#enable_quotation_thank_you").prop("checked", true);
                        }
                        $("#quotation_thank_you_message").val(response.settings.quotation_thank_you_message || '');
                        
                        if (response.settings.enable_invoice_thank_you === 1) {
                            $("#enable_invoice_thank_you").prop("checked", true);
                        }
                        $("#invoice_thank_you_message").val(response.settings.invoice_thank_you_message || '');
                        
                        if (response.settings.enable_delivery_thank_you === 1) {
                            $("#enable_delivery_thank_you").prop("checked", true);
                        }
                        $("#delivery_thank_you_message").val(response.settings.delivery_thank_you_message || '');

                        if (response.settings.logo) {
                            $("#logo_preview").attr("src", '/storage/' + response.settings.logo).show();
                        }
                        if (response.settings.favicon) {
                            $("#favicon_preview").attr("src", '/storage/' + response.settings.favicon).show();
                        }
                    }
                });
            }

            loadGeneralSettings(); // Load on page load

            // Show Image Preview
            function previewImage(input, previewId) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        $(previewId).attr("src", e.target.result).show();
                    };
                    reader.readAsDataURL(input.files[0]);
                }
            }

            $("#logo").change(function () {
                previewImage(this, "#logo_preview");
            });

            $("#favicon").change(function () {
                previewImage(this, "#favicon_preview");
            });

            // Update General Settings
            $(".btn-submit").on("click", function (e) {
                e.preventDefault(); // prevent form submission if there are errors

                $(".text-danger").remove(); // clear previous errors

                let hasError = false;

                const fields = [
                    { id: "shop_name", name: "Shop Name" },
                    { id: "email", name: "Email" },
                    { id: "phone", name: "Phone" },
                    { id: "address", name: "Address" },
                    { id: "currency_position", name: "Currency Position" },
                    { id: "currency_symbol", name: "Currency Symbol" },
                ];

                // Validate each required field
                fields.forEach(field => {
                    const value = $("#" + field.id).val();
                    if (!value) {
                        $("#" + field.id)
                            .after(`<div class="text-danger mt-1">${field.name} is required</div>`);
                        hasError = true;
                    }
                });

                // Check if logo and favicon are selected (optional: remove this if not mandatory)
                let logo = $("#logo")[0].files[0];
                let favicon = $("#favicon")[0].files[0];

                if (hasError) return; // stop submission if errors found

                // Prepare FormData
                let formData = new FormData();
                formData.append("shop_name", $("#shop_name").val());
                formData.append("gst_num", $("#gst_num").val());
                formData.append("email", $("#email").val());
                formData.append("phone", $("#phone").val());
                formData.append("address", $("#address").val());
                formData.append("currency_position", $("#currency_position").val());
                formData.append("currency_symbol", $("#currency_symbol").val());
                
                // Thank You Messages
                formData.append("enable_sales_thank_you", $("#enable_sales_thank_you").is(":checked") ? 1 : 0);
                formData.append("sales_thank_you_message", $("#sales_thank_you_message").val());
                formData.append("enable_quotation_thank_you", $("#enable_quotation_thank_you").is(":checked") ? 1 : 0);
                formData.append("quotation_thank_you_message", $("#quotation_thank_you_message").val());
                formData.append("enable_invoice_thank_you", $("#enable_invoice_thank_you").is(":checked") ? 1 : 0);
                formData.append("invoice_thank_you_message", $("#invoice_thank_you_message").val());
                formData.append("enable_delivery_thank_you", $("#enable_delivery_thank_you").is(":checked") ? 1 : 0);
                formData.append("delivery_thank_you_message", $("#delivery_thank_you_message").val());
                
                if (logo) formData.append("logo", logo);
                if (favicon) formData.append("favicon", favicon);
                formData.append("_token", "{{ csrf_token() }}");

                // Send AJAX
                $.ajax({
                    url: "{{ route('general-settings.update') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    success: function (response) {
                        Swal.fire({
                            title: "Success!",
                            text: response.message,
                            icon: "success",
                            confirmButtonText: "OK",
                            confirmButtonColor: "#ff9f43",
                        }).then(() => {
                            window.location.reload();
                        });
                    },
                    error: function (xhr) {
                        Swal.fire("Error!", xhr.responseJSON.message, "error");
                    }
                });
            });

        });
    </script>

@endpush