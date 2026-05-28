@extends('layout.app')

@section('title', 'Product Add')

@section('content')
    @php
        $subAdminId = session('selectedSubAdminId');
        $role = Auth::user()->role;
    @endphp
    <style>
        @media screen and (max-width: 768px) {
            .select2-container {
                width: 0 !important;
            }
        }
    </style>

    <style>
        @media screen and (max-width: 768px) {
            .form-group {
                margin-bottom: 10px !important
            }
            .image-upload .image-uploads h4 {
                font-size: 12px;
                font-weight: 500;
                color: #212b36;
            }
        }
    </style>
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Add Product</h4>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form id="productForm">
                    <div class="row">
                        @if ($subAdminId == 1  &&  $role == 'admin')

                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Product Code</label>
                                <input type="text" name="product_code" id="product_code">
                                <span class="error_product_code text-danger"></span>
                            </div>
                        </div>
                        @endif

                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Product Name</label>
                                <input type="text" name="name" id="name">
                                <span class="error_name text-danger"></span>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Category</label>
                                <select class="select" name="category_id" id="category_id">
                                    <option value="">Choose Category</option>
                                </select>
                                <span class="error_category_id text-danger"></span>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Quantity</label>
                                <input type="number" name="quantity" id="quantity" class="form-control" min="0"
                                    step="1">
                                <span class="error_quantity text-danger"></span>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Price</label>
                                <input type="number" name="price" id="price" class="form-control" min="0"
                                    step="0.01">
                                <span class="error_price text-danger"></span>
                            </div>
                        </div>
                        @if ($subAdminId == 1  &&  $role == 'admin')
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Brand</label>
                                    <select class="select" name="brand_id" id="brand_id">
                                        <option value="">Choose Brand</option>

                                    </select>
                                    <span class="error_brand_id text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>SKU Code</label>
                                    <input type="text" class="form-control" name="SKU" id="SKU">
                                    <span class="error_SKU text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>HSN Code</label>
                                    <input type="text" class="form-control" name="hsn_code" id="hsn_code" placeholder="Enter HSN Code">
                                    <span class="error_hsn_code text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>No of LEDs</label>
                                    <input type="number" name="no_of_leds" id="no_of_leds" class="form-control" min="0"
                                        step="1" placeholder="Enter number of LEDs">
                                    <span class="error_no_of_leds text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Quantity Type</label>
                                    <select class="select" name="quantity_type_id" id="quantity_type_id">
                                        <option value="">Choose Quantity Type</option>
                                        @foreach ($quantityTypes as $quantityType)
                                            <option value="{{ $quantityType->id }}">{{ $quantityType->quantity_type }}</option>
                                        @endforeach
                                    </select>
                                    <span class="error_quantity_type text-danger"></span>
                                </div>
                            </div>


                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Shape</label>
                                    <select class="select" name="shape_id" id="shape_id">
                                        <option value="">Choose Shape</option>
                                        @foreach ($shapes as $shape)
                                            <option value="{{ $shape->id }}">{{ $shape->shape_name }}</option>
                                        @endforeach
                                    </select>


                                    <span class="error_shape_id text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Watt</label>
                                    <select class="select" name="watt_id" id="watt_id">
                                        <option value="">Choose Watt</option>
                                        @foreach ($watts as $watt)
                                            <option value="{{ $watt->id }}">{{ $watt->wattname }}</option>
                                        @endforeach
                                    </select>

                                    <span class="error_watt_id text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Body Color</label>
                                    <select class="select" name="bodycolor_id" id="bodycolor_id">
                                        <option value="">Choose Body Color</option>
                                        @foreach ($bodyColors as $color)
                                            <option value="{{ $color->id }}">{{ $color->color_name }}</option>
                                        @endforeach
                                    </select>

                                    <span class="error_bodycolor_id text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Power Connector</label>
                                    <select class="select" name="power_id" id="power_id">
                                        <option value="">Choose Power Connector</option>
                                        @foreach ($powerConnect as $power)
                                            <option value="{{ $power->id }}">{{ $power->power_connector_name }}</option>
                                        @endforeach
                                    </select>

                                    <span class="error_power_id text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Surge</label>
                                    <select class="select" name="surge_id" id="surge_id">
                                        <option value="">Choose Surge</option>
                                        @foreach ($surges as $surge)
                                            <option value="{{ $surge->id }}">{{ $surge->surge_name }}</option>
                                        @endforeach
                                    </select>

                                    <span class="error_surge_id text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>CCT</label>
                                    <select class="select" name="temparature_id" id="temparature_id">
                                        <option value="">Choose CCT</option>
                                        @foreach ($temps as $temp)
                                            <option value="{{ $temp->id }}">{{ $temp->temparature_name }}</option>
                                        @endforeach
                                    </select>

                                    <span class="error_temparature_id text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Size</label>
                                    <select class="select" name="size_id" id="size_id">
                                        <option value="">Choose Size</option>
                                        @foreach ($sizes as $size)
                                            <option value="{{ $size->id }}">{{ $size->size_name }}</option>
                                        @endforeach
                                    </select>

                                    <span class="error_size_id text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Reflector Color</label>
                                    <select class="select" name="reflector_color_id" id="reflector_color_id">
                                        <option value="">Choose Reflector Color</option>
                                        @foreach ($reflectorColors as $reflectorColor)
                                            <option value="{{ $reflectorColor->id }}">{{ $reflectorColor->reflector_color_name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="error_reflector_color_id text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Load</label>
                                    <select class="select" name="load_id" id="load_id">
                                        <option value="">Choose Load</option>
                                        @foreach ($loads as $load)
                                            <option value="{{ $load->id }}">{{ $load->load_name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="error_load_id text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Voltage</label>
                                    <select class="select" name="voltage_id" id="voltage_id">
                                        <option value="">Choose Voltage</option>
                                        @foreach ($voltages as $voltage)
                                            <option value="{{ $voltage->id }}">{{ $voltage->voltage_name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="error_voltage_id text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Lense</label>
                                    <select class="select" name="lense_id" id="lense_id">
                                        <option value="">Choose Lense</option>
                                        @foreach ($lenses as $lense)
                                            <option value="{{ $lense->id }}">{{ $lense->lense_name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="error_lense_id text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Connectivity</label>
                                    <select class="select" name="connectivity_id" id="connectivity_id">
                                        <option value="">Choose Connectivity</option>
                                        @foreach ($connectivities as $connectivity)
                                            <option value="{{ $connectivity->id }}">{{ $connectivity->connectivity_name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="error_connectivity_id text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>AMP</label>
                                    <select class="select" name="amp_id" id="amp_id">
                                        <option value="">Choose AMP</option>
                                        @foreach ($amps as $amp)
                                            <option value="{{ $amp->id }}">{{ $amp->amp_name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="error_amp_id text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Frame Color</label>
                                    <input type="text" class="form-control" name="frame_color" id="frame_color"
                                        placeholder="Enter Frame Color">
                                    <span class="error_frame_color text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Material</label>
                                    <select class="select" name="frame_material" id="frame_material">
                                        <option value="">Choose Material</option>
                                        <option value="acrylic">Acrylic</option>
                                        <option value="glass">Glass</option>
                                    </select>
                                    <span class="error_frame_material text-danger"></span>
                                </div>
                            </div>
                        @endif

                        @if (($subAdminId != 1 && $role == 'admin') || $role == 'sub-admin')
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Product Type</label>
                                    <select class="select" name="product_type_id" id="product_type_id">
                                        <option value="">Choose Product Type</option>
                                        @foreach ($productTypes as $productType)
                                            <option value="{{ $productType->id }}">{{ $productType->product_type_name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="error_product_type_id text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Material</label>
                                    <select class="select" name="material_id" id="material_id">
                                        <option value="">Choose Material</option>
                                        @foreach ($materials as $material)
                                            <option value="{{ $material->id }}">{{ $material->material_name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="error_material_id text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Color</label>
                                    <select class="select" name="color_id" id="color_id">
                                        <option value="">Choose Color</option>
                                        @foreach ($colors as $color)
                                            <option value="{{ $color->id }}">{{ $color->color_name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="error_color_id text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Size</label>
                                    <select class="select" name="size_id_subadmin" id="size_id_subadmin">
                                        <option value="">Choose Size</option>
                                        @foreach ($sizesSubadmin as $size)
                                            <option value="{{ $size->id }}">{{ $size->size_name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="error_size_id_subadmin text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>SKU Code</label>
                                    <input type="text" class="form-control" name="SKU" id="SKU">
                                    <span class="error_SKU text-danger"></span>
                                </div>
                            </div>
                        @endif

                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label> Status</label>
                                <select class="select" name="status" id="status">
                                    <option value="active">Active</option>
                                    <option value="inactive">DeActive</option>
                                </select>
                                <span class="error_status text-danger"></span>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label> Stock</label>
                                <select class="select" name="availablility" id="availablility" disabled>
                                    <option value="in_stock">In Stock</option>
                                    <option value="out_stock">Out Of Stock</option>
                                </select>
                                <span class="error_availablility text-danger"></span>
                            </div>
                        </div>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const qtyInput = document.getElementById('quantity');

                                if (qtyInput) {
                                    qtyInput.addEventListener('input', function() {
                                        const qty = parseInt(this.value);

                                        // Update using jQuery + Select2
                                        if (!isNaN(qty) && qty === 0) {
                                            $('#availablility').val('out_stock').trigger('change');
                                        } else {
                                            $('#availablility').val('in_stock').trigger('change');
                                        }

                                        console.log("Quantity changed to", qty);
                                    });
                                }
                            });
                        </script>


                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Barcode</label>
                                <input type="text" name="barcode" id="barcode" class="form-control">
                                <span class="error_barcode text-danger"></span>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Description</label>
                                <textarea class="form-control" name="description" id="description" rows="1"></textarea>
                                <span class="error_description text-danger"></span>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label> Product Image</label>
                                <div class="image-upload">
                                    <input type="file" name="images[]" id="images" multiple>
                                    <div class="image-uploads">
                                        <img src="{{ env('ImagePath') . '/admin/assets/img/icons/upload.svg' }}"
                                            alt="img">
                                        <h4>Drag and drop a file to upload</h4>
                                    </div>
                                </div>
                                <div class="image-preview" style="margin-top: 10px;"></div>
                                <span class="error_images text-danger"></span>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <a href="javascript:void(0);" class="btn btn-submit me-2 submit">Submit</a>
                            <a href="{{ route('product.list') }}" class="btn btn-cancel">Cancel</a></br>
                            <span class="success_submit text-danger"></span>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
    <!-- Custom Modal -->
    <div class="modal fade" id="customModal" tabindex="-1" aria-labelledby="customModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="customModalLabel">Add New</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="modalOpen=false;"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="custom_name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="custom_name" placeholder="Enter name">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                        onclick="modalOpen=false;">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveCustomBtn">Save</button>
                </div>
                <span class="text-danger error_model"></span>
            </div>
        </div>
    </div>

@endsection
@push('js')
    <script>
        document.getElementById("images").addEventListener("change", function(event) {
            var files = event.target.files; // Get selected files
            var previewDiv = document.querySelector(".image-preview"); // Select preview div
            previewDiv.innerHTML = ""; // Clear existing previews

            Array.from(files).forEach((file, index) => {
                var reader = new FileReader(); // Create FileReader instance

                reader.onload = function(e) {
                    // Create image container
                    var imageContainer = document.createElement("div");
                    imageContainer.style.position = "relative";
                    imageContainer.style.display = "inline-block";

                    // Create image element
                    var img = document.createElement("img");
                    img.src = e.target.result;
                    img.alt = "Preview";
                    img.style.maxWidth = "100px";
                    img.style.maxHeight = "100px";
                    img.style.borderRadius = "5px";
                    img.style.boxShadow = "2px 2px 10px rgba(0,0,0,0.1)";
                    img.style.marginRight = "5px";

                    // Create remove button
                    var removeBtn = document.createElement("button");
                    removeBtn.innerHTML = "&times;";
                    removeBtn.style.position = "absolute";
                    removeBtn.style.top = "0";
                    removeBtn.style.right = "0";
                    removeBtn.style.background = "red";
                    removeBtn.style.color = "white";
                    removeBtn.style.border = "none";
                    removeBtn.style.borderRadius = "50%";
                    removeBtn.style.width = "20px";
                    removeBtn.style.height = "20px";
                    removeBtn.style.cursor = "pointer";
                    removeBtn.style.display = "flex";
                    removeBtn.style.alignItems = "center";
                    removeBtn.style.justifyContent = "center";
                    removeBtn.style.fontSize = "14px";

                    // Remove image on click
                    removeBtn.addEventListener("click", function() {
                        imageContainer.remove();
                    });

                    // Append elements
                    imageContainer.appendChild(img);
                    imageContainer.appendChild(removeBtn);
                    previewDiv.appendChild(imageContainer);
                };

                reader.readAsDataURL(file); // Read file as Data URL
            });
        });
        $(document).on("input", "#price", function() {
            let value = parseFloat($(this).val());
            let errorSpan = $(".error_price");

            if (value < 0) {
                $(this).val(""); // clear invalid value
                errorSpan.text("Price cannot be negative.");
            } else {
                errorSpan.text(""); // clear error if valid
            }
        });
        $(document).ready(function() {
            $(document).on('click', '.submit', function(e) {
                e.preventDefault();
                const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
                console.log(selectedSubAdminId);
                var $btn = $(this); // cache the button
                var originalText = $btn.html();

                // Show loading text and disable the button
                $btn.html(
                    '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving...'
                ).prop('disabled', true);

                var authToken = localStorage.getItem("authToken");
                let formData = new FormData($('#productForm')[0]);
                if (selectedSubAdminId) {
                    formData.append("sub_admin_id", selectedSubAdminId);
                }
                // Clear error texts
                $('.error_name, .error_category_id, .error_brand_id, .error_SKU, .error_hsn_code, .error_no_of_leds, .error_quantity, .error_price, .error_status, .error_barcode, .error_description, .error_availablility, .error_images, .error_frame_color, .error_frame_material')
                    .text('');

                $.ajax({
                    url: "/api/createProduct",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        // Re-enable and reset the button
                        $btn.html(originalText).prop('disabled', false);

                        if (response.status) {
                            Swal.fire({
                                title: "Success",
                                text: "Product added successfully",
                                icon: "success",
                                confirmButtonText: "OK",
                                confirmButtonColor: "#2f198a"
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href =
                                        "{{ route('product.list') }}";
                                }
                            });
                        }
                    },
                    error: function(xhr) {
                        // Re-enable and reset the button
                        $btn.html(originalText).prop('disabled', false);

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $('.error_name, .error_category_id, .error_brand_id, .error_SKU, .error_hsn_code, .error_no_of_leds, .error_quantity, .error_price, .error_status, .error_description, .error_availablility, .error_images, .error_frame_color, .error_frame_material')
                                .text('');

                            $.each(errors, function(key, value) {
                                let errorKey = key.split('.')[0];
                                let errorMsg = value.join(' ');
                                $('.error_' + errorKey).text(errorMsg);
                            });
                        }
                    }
                });
            });
        });

        $(document).ready(function() {
            const sub_branch_id = localStorage.getItem('selectedSubAdminId');
            var authToken = localStorage.getItem("authToken");

            // 🔹 Fetch Product Types
            // function get_product_type(selectedId = null) {
            //     let url = sub_branch_id ?
            //         `/api/product-type?sub_branch_id=${sub_branch_id}` :
            //         `/api/product-type`;

            //     $.ajax({
            //         url: url,
            //         type: "GET",
            //         headers: {
            //             "Authorization": "Bearer " + authToken,
            //         },
            //         success: function(response) {
            //             if (response.status) {
            //                 let select = $("#product_type_id");
            //                 select.empty().append('<option value="">Choose Product Type</option>');

            //                 $.each(response.data, function(key, item) {
            //                     select.append(
            //                         `<option value="${item.id}">${item.name}</option>`
            //                     );
            //                 });

            //                 if (selectedId) {
            //                     select.val(selectedId).trigger('change');
            //                 }
            //             } else {
            //                 console.warn("No Product Type found.");
            //             }
            //         },
            //         error: function(xhr) {
            //             console.error("Error fetching Product Type:", xhr.responseText);
            //         }
            //     });
            // }

            // 🔹 Fetch Brands
            function get_brand(selectedId = null) {
                let url = sub_branch_id ?
                    `/api/get-brand?sub_branch_id=${sub_branch_id}` :
                    `/api/get-brand`;

                $.ajax({
                    url: url,
                    type: "GET",
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        if (response.status) {
                            let select = $("#brand_id");
                            select.empty().append('<option value="">Choose Brand</option>');

                            $.each(response.data, function(key, item) {
                                select.append(
                                    `<option value="${item.id}">${item.name}</option>`
                                );
                            });

                            if (selectedId) {
                                select.val(selectedId).trigger('change');
                            }
                        } else {
                            console.warn("No Brand found.");
                        }
                    },
                    error: function(xhr) {
                        console.error("Error fetching Brand:", xhr.responseText);
                    }
                });
            }

            // 🔹 Fetch Categories
            function get_category(selectedId = null) {
                let url = sub_branch_id ?
                    `/api/get-category?sub_branch_id=${sub_branch_id}` :
                    `/api/get-category`;

                $.ajax({
                    url: url,
                    type: "GET",
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        if (response.status) {
                            let select = $("#category_id");
                            select.empty().append('<option value="">Choose Category</option>');

                            $.each(response.data, function(key, item) {
                                select.append(
                                    `<option value="${item.id}">${item.name}</option>`
                                );
                            });

                            if (selectedId) {
                                select.val(selectedId).trigger('change');
                            }
                        } else {
                            console.warn("No Category found.");
                        }
                    },
                    error: function(xhr) {
                        console.error("Error fetching Category:", xhr.responseText);
                    }
                });
            }

            // 🔹 Select2 Init
            $('#productForm select').each(function() {
                if ($(this).hasClass('select2-hidden-accessible')) {
                    $(this).select2('destroy');
                }

                $(this).select2({
                    width: '100%',
                    allowClear: true,
                });
            });

            $('#brand_id').select2({
                placeholder: "Select or Add Brand",
                tags: true,
                width: '100%',
                allowClear: true,
            });

            $('#category_id').select2({
                placeholder: "Select or Add Category",
                tags: true,
                width: '100%',
                allowClear: true,
            });

            $('#product_type_id').select2({
                placeholder: "Select or Add Product Type",
                tags: true,
                width: '100%',
                allowClear: true,
            });

            // 🔹 Modal Logic
            let modalOpen = false;
            let currentCustomValue = null;
            let currentType = null;

            // Brand event
            $('#brand_id').on('select2:select', function(e) {
                if (modalOpen) return;

                const data = e.params.data;
                const value = data.id;
                const name = data.text;
                const isCustom = isNaN(parseInt(value));

                if (isCustom) {
                    modalOpen = true;
                    currentCustomValue = value;
                    currentType = "brand";
                    $('#customModalLabel').text("Add New Brand");
                    $('#custom_name').val(name);
                    $('#customModal').modal('show');
                }
            });

            // Category event
            $('#category_id').on('select2:select', function(e) {
                if (modalOpen) return;

                const data = e.params.data;
                const value = data.id;
                const name = data.text;
                const isCustom = isNaN(parseInt(value));

                if (isCustom) {
                    modalOpen = true;
                    currentCustomValue = value;
                    currentType = "category";
                    $('#customModalLabel').text("Add New Category");
                    $('#custom_name').val(name);
                    $('#customModal').modal('show');
                }
            });

            // Product Type event
            $('#product_type_id').on('select2:select', function(e) {
                if (modalOpen) return;

                const data = e.params.data;
                const value = data.id;
                const name = data.text;
                const isCustom = isNaN(parseInt(value));

                if (isCustom) {
                    modalOpen = true;
                    currentCustomValue = value;
                    currentType = "product_type";
                    $('#customModalLabel').text("Add New Product Type");
                    $('#custom_name').val(name);
                    $('#customModal').modal('show');
                }
            });
            // 🔹 Save custom item from modal
            $('#saveCustomBtn').on('click', function() {
                const name = $('#custom_name').val().trim();
                let sub_admin_id = sub_branch_id;

                $(".error_model").text(""); // reset error

                if (name === "") {
                    $(".error_model").text("Please enter a name");
                    return;
                }

                let url = "";
                let targetDropdown = "";
                let postData = {
                    sub_admin_id: sub_admin_id,
                    name: name
                };

                if (currentType === "brand") {
                    url = "api/addBrand";
                    targetDropdown = "#brand_id";
                } else if (currentType === "category") {
                    url = "api/addcategory";
                    targetDropdown = "#category_id";
                }
                //  else if (currentType === "product_type") {
                //     url = "api/product-type-add";
                //     targetDropdown = "#product_type_id";
                //     postData.status = "Active"; // ✅ Default Active
                // }

                // 🔹 Show loader on button
                let btn = $("#saveCustomBtn");
                btn.prop("disabled", true).html("Saving... <i class='fa fa-spinner fa-spin'></i>");

                $.ajax({
                    url: url,
                    type: "POST",
                    data: postData,
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        console.log(response);

                        let id = null;
                        let text = null;
                        let brandData = response.brand ?? response.data ?? null;
                        // ✅ Brand Response
                        // if (currentType === "brand" && response.brand) {
                        //     id = response.brand.id;
                        //     text = response.brand.name;
                        // }
                        if (currentType === "brand" && brandData) {
                            id = brandData.id;
                            text = brandData.name;
                        }

                        // ✅ Category Response
                        else if (currentType === "category" && response.category) {
                            id = response.category.id;
                            text = response.category.name;
                        }
                        // ✅ Product Type Response
                        else if (currentType === "product_type" && response.data) {
                            id = response.data.id;
                            text = response.data.name;
                        }

                        if (!id) {
                            $(".error_model").text("Invalid response format");
                            btn.prop("disabled", false).text("Save");
                            return;
                        }

                        // remove temp option
                        if (currentCustomValue && isNaN(parseInt(currentCustomValue))) {
                            $(targetDropdown).find(`option[value="${currentCustomValue}"]`)
                                .remove();
                        }

                        // add new option
                        if ($(targetDropdown).find(`option[value="${id}"]`).length === 0) {
                            $(targetDropdown).append(new Option(text, id, true, true));
                        }

                        // select new
                        $(targetDropdown).val(id).trigger('change');

                        // refresh dropdowns
                        if (currentType === "brand") {
                            get_brand(id);
                        } else if (currentType === "category") {
                            get_category(id);
                        }
                        //  else if (currentType === "product_type") {
                        //     get_product_type(id);
                        // }

                        // ✅ Success loader reset + modal close
                        btn.prop("disabled", false).text("Save");
                        $('#customModal').modal('hide');
                        modalOpen = false;
                        currentCustomValue = null;
                        currentType = null;
                    },
                    // error: function(xhr) {
                    //     let msg = "Error while saving " + currentType;
                    //     if (xhr.responseJSON && xhr.responseJSON.message) {
                    //         msg = xhr.responseJSON.message;
                    //     }
                    //     $(".error_model").text(msg);

                    //     // reset loader
                    //     btn.prop("disabled", false).text("Save");
                    //     console.error(xhr.responseText);
                    // }
                    error: function(xhr) {
                        let msg = "Error while saving " + currentType;

                        // ✅ Handle Laravel validation errors
                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.errors) {
                                // Take the first validation error from the object
                                let firstKey = Object.keys(xhr.responseJSON.errors)[0];
                                msg = xhr.responseJSON.errors[firstKey][0];
                            } else if (xhr.responseJSON.message) {
                                msg = xhr.responseJSON.message;
                            }
                        }

                        $(".error_model").text(msg);

                        // reset loader
                        btn.prop("disabled", false).text("Save");
                        console.error(xhr.responseText);
                    }

                });
            });




            // Reset flag when modal closes
            $('#customModal').on('hidden.bs.modal', function() {
                modalOpen = false;
                currentCustomValue = null;
                currentType = null;
            });

            // ✅ Page load par call karo
            get_brand();
            get_category();
            // get_product_type();
        });
        $(document).ready(function() {
            const sub_branch_id = localStorage.getItem('selectedSubAdminId');
            var authToken = localStorage.getItem("authToken");

            // 🔹 Fetch Product Types
            // function get_product_type(selectedId = null) {
            //     let url = sub_branch_id ?
            //         `/api/product-type?sub_branch_id=${sub_branch_id}` :
            //         `/api/product-type`;

            //     $.ajax({
            //         url: url,
            //         type: "GET",
            //         headers: {
            //             "Authorization": "Bearer " + authToken,
            //         },
            //         success: function(response) {
            //             if (response.status) {
            //                 let select = $("#product_type_id");
            //                 select.empty().append('<option value="">Choose Product Type</option>');

            //                 $.each(response.data, function(key, item) {
            //                     select.append(
            //                         `<option value="${item.id}">${item.name}</option>`
            //                     );
            //                 });

            //                 if (selectedId) {
            //                     select.val(selectedId).trigger('change');
            //                 }
            //             } else {
            //                 console.warn("No Product Type found.");
            //             }
            //         },
            //         error: function(xhr) {
            //             console.error("Error fetching Product Type:", xhr.responseText);
            //         }
            //     });
            // }

            // 🔹 Fetch Brands
            function get_brand(selectedId = null) {
                let url = sub_branch_id ?
                    `/api/get-brand?sub_branch_id=${sub_branch_id}` :
                    `/api/get-brand`;

                $.ajax({
                    url: url,
                    type: "GET",
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        if (response.status) {
                            let select = $("#brand_id");
                            select.empty().append('<option value="">Choose Brand</option>');

                            $.each(response.data, function(key, item) {
                                select.append(
                                    `<option value="${item.id}">${item.name}</option>`
                                );
                            });

                            if (selectedId) {
                                select.val(selectedId).trigger('change');
                            }
                        } else {
                            console.warn("No Brand found.");
                        }
                    },
                    error: function(xhr) {
                        console.error("Error fetching Brand:", xhr.responseText);
                    }
                });
            }

            // 🔹 Fetch Categories
            function get_category(selectedId = null) {
                let url = sub_branch_id ?
                    `/api/get-category?sub_branch_id=${sub_branch_id}` :
                    `/api/get-category`;

                $.ajax({
                    url: url,
                    type: "GET",
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        if (response.status) {
                            let select = $("#category_id");
                            select.empty().append('<option value="">Choose Category</option>');

                            $.each(response.data, function(key, item) {
                                select.append(
                                    `<option value="${item.id}">${item.name}</option>`
                                );
                            });

                            if (selectedId) {
                                select.val(selectedId).trigger('change');
                            }
                        } else {
                            console.warn("No Category found.");
                        }
                    },
                    error: function(xhr) {
                        console.error("Error fetching Category:", xhr.responseText);
                    }
                });
            }

            // 🔹 Select2 Init
            $('#productForm select').each(function() {
                if ($(this).hasClass('select2-hidden-accessible')) {
                    $(this).select2('destroy');
                }

                $(this).select2({
                    width: '100%',
                    allowClear: true,
                });
            });

            $('#brand_id').select2({
                placeholder: "Select or Add Brand",
                tags: true,
                width: '100%',
                allowClear: true,
            });

            $('#category_id').select2({
                placeholder: "Select or Add Category",
                tags: true,
                width: '100%',
                allowClear: true,
            });

            $('#product_type_id').select2({
                placeholder: "Select or Add Product Type",
                tags: true,
                width: '100%',
                allowClear: true,
            });

            // 🔹 Modal Logic
            let modalOpen = false;
            let currentCustomValue = null;
            let currentType = null;

            function openCustomModal(type, value = null, name = '') {
                modalOpen = true;
                currentType = type; // brand, category, product_type
                currentCustomValue = value; // temporary value if editing
                $('#customModalLabel').text("Add New " + capitalizeFirstLetter(type));
                $('#custom_name').val(name);
                $(".error_model").text('');
                $('#customModal').modal('show');
            }

            // Capitalize helper
            function capitalizeFirstLetter(str) {
                return str.charAt(0).toUpperCase() + str.slice(1);
            }

            // Trigger modal on select2 custom option
            $('#brand_id, #category_id, #product_type_id').on('select2:select', function(e) {
                if (modalOpen) return;

                const data = e.params.data;
                const value = data.id;
                const name = data.text;
                const isCustom = isNaN(parseInt(value));

                if (isCustom) {
                    let type = '';
                    if ($(this).attr('id') === 'brand_id') type = 'brand';
                    else if ($(this).attr('id') === 'category_id') type = 'category';
                    else if ($(this).attr('id') === 'product_type_id') type = 'product_type';

                    openCustomModal(type, value, name);
                }
            });
            // Brand event
            $('#brand_id').on('select2:select', function(e) {
                if (modalOpen) return;

                const data = e.params.data;
                const value = data.id;
                const name = data.text;
                const isCustom = isNaN(parseInt(value));

                if (isCustom) {
                    modalOpen = true;
                    currentCustomValue = value;
                    currentType = "brand";
                    $('#customModalLabel').text("Add New Brand");
                    $('#custom_name').val(name);
                    $('#customModal').modal('show');
                }
            });

            // Category event
            $('#category_id').on('select2:select', function(e) {
                if (modalOpen) return;

                const data = e.params.data;
                const value = data.id;
                const name = data.text;
                const isCustom = isNaN(parseInt(value));

                if (isCustom) {
                    modalOpen = true;
                    currentCustomValue = value;
                    currentType = "category";
                    $('#customModalLabel').text("Add New Category");
                    $('#custom_name').val(name);
                    $('#customModal').modal('show');
                }
            });

            // Product Type event
            $('#product_type_id').on('select2:select', function(e) {
                if (modalOpen) return;

                const data = e.params.data;
                const value = data.id;
                const name = data.text;
                const isCustom = isNaN(parseInt(value));

                if (isCustom) {
                    modalOpen = true;
                    currentCustomValue = value;
                    currentType = "product_type";
                    $('#customModalLabel').text("Add New Product Type");
                    $('#custom_name').val(name);
                    $('#customModal').modal('show');
                }
            });

            // 🔹 Save custom item from modal



            // Reset flag when modal closes
            $('#customModal').on('hidden.bs.modal', function() {
                modalOpen = false;
                currentCustomValue = null;
                currentType = null;
            });

            // ✅ Page load par call karo
            get_brand();
            get_category();
            // get_product_type();
        });
    </script>
@endpush
