@extends('layout.app')
 
@section('title', 'Product Module Master')
 
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Product Modules</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addProductModuleBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">
                New Product Module
            </button>
        </div>
    </div>
 
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Material</th>
                            <th>Module Name</th>
                            <!-- <th>Type</th> -->
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
 
<!-- Add/Edit Modal -->
<div class="modal fade" id="productModuleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="productModuleForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="productModuleModalLabel">Add Product Module</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">x</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="product_module_id">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label>Material</label>
                                <select name="material_id" id="material_id" class="form-control">
                                    <option value="">Select Material</option>
                                </select>
                                <span class="text-danger small" id="material_id_error"></span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <!-- <div class="form-group mb-3">
                                <label>Type</label>
                                <input type="text" name="type" id="module_type" class="form-control" placeholder="e.g., Acrylic, Glass, Socket">
                                <span class="text-danger small" id="module_type_error"></span>
                            </div> -->
                            <div class="form-group mb-1">
                                <label>Module Names</label>
                                <div id="moduleNamesContainer">
                                    <div class="d-flex mb-2 gap-2 module-name-row">
                                        <input type="text" name="name[]" class="form-control module-name-input flex-grow-1" placeholder="Enter module name">
                                        <button type="button" class="btn btn-success add-module-name-btn" style="width: 40px; border-radius: 4px; font-weight: bold;">+</button>
                                    </div>
                                </div>
                                <span class="text-danger small" id="name_error"></span>
                            </div>
                        </div>
                    </div>
                   
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm" id="saveModuleBtn">
                        <span class="spinner-border spinner-border-sm d-none" id="saveModuleSpinner" role="status" aria-hidden="true"></span>
                        <span id="saveModuleText">Save</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
 
@push('js')
<script>
$(document).ready(function () {
 
    var authToken = localStorage.getItem("authToken");
    const savedId = localStorage.getItem('selectedSubAdminId');
    var table = $('.datanew').DataTable();
 
    loadMaterials();
    fetchProductModules();
 
    // Load Materials dropdown
    function loadMaterials() {
        $.ajax({
            url: "/api/get-all-product-material",
            type: "GET",
            headers: {
                "Authorization": "Bearer " + authToken
            },
            success: function (response) {
                if (response.status && response.data) {
                    let options = '<option value="">Select Material</option>';
                    response.data.forEach(material => {
                        options += `<option value="${material.id}">${material.name}</option>`;
                    });
                    $('#material_id').html(options);
                }
            }
        });
    }
 
    // Fetch Product Modules
    function fetchProductModules() {
        $.ajax({
            url: "/api/get-all-product-module",
            type: "GET",
            data: {
                selectedSubAdminId: savedId
            },
            headers: {
                "Authorization": "Bearer " + authToken
            },
            success: function (response) {
                if (response.status) {
                    let rows = [];
                    response.data.forEach(productModule => {
                        let createdAt = productModule.created_at ? productModule.created_at.split("T")[0] : 'N/A';
                        let moduleNames = Array.isArray(productModule.name) ? productModule.name.join(', ') : productModule.name;
 
                        rows.push([
                            `<span>${productModule.material_name || 'N/A'}</span>`,
                            `<span>${moduleNames}</span>`,
                            // `<span>${productModule.type || 'N/A'}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-product-module"
                                data-id="${productModule.id}"
                                data-material-id="${productModule.material_id}"
                                data-names='${JSON.stringify(productModule.name)}'
                                data-type="${productModule.type || ''}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-product-module" data-id="${productModule.id}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/delete.svg' }}">
                            </a>
                            `
                        ]);
                    });
 
                    table.clear().rows.add(rows).draw();
                } else {
                    table.clear().draw();
                    if (response.message) {
                        Swal.fire("Info", response.message, "info");
                    }
                }
            },
            error: function (xhr) {
                if (xhr.status === 403) {
                    Swal.fire("Unauthorized", "Only sub-admin can access Product Module.", "error");
                } else {
                    Swal.fire("Error", "Failed to load Product Modules", "error");
                }
            }
        });
    }
 
    // Add another module name input
    $(document).on('click', '.add-module-name-btn', function () {
        let newInput = `
            <div class="d-flex mb-2 gap-2 module-name-row">
                <input type="text" name="name[]" class="form-control module-name-input flex-grow-1" placeholder="Enter module name">
                <button type="button" class="btn btn-danger remove-module-name" style="width: 40px; border-radius: 4px; font-weight: bold;">x</button>
            </div>
        `;
        $('#moduleNamesContainer').append(newInput);
    });
 
    // Remove module name input
    $(document).on('click', '.remove-module-name', function () {
        $(this).closest('.module-name-row').remove();
    });
 
    // Add Product Module
    $('#addProductModuleBtn').click(function () {
        $('#productModuleForm')[0].reset();
        $('#product_module_id').val('');
        $('#moduleNamesContainer').html(`
            <div class="d-flex mb-2 gap-2 module-name-row">
                <input type="text" name="name[]" class="form-control module-name-input flex-grow-1" placeholder="Enter module name">
                <button type="button" class="btn btn-success add-module-name-btn" style="width: 40px; border-radius: 4px; font-weight: bold;">+</button>
            </div>
        `);
        $('#material_id_error').text('');
        $('#name_error').text('');
        $('#module_type_error').text('');
        $('#productModuleModalLabel').text('Add Product Module');
        $('#productModuleModal').modal('show');
    });
 
    // Edit Product Module
    $(document).on('click', '.edit-product-module', function () {
        $('#product_module_id').val($(this).data('id'));
        $('#material_id').val($(this).data('material-id'));
        $('#module_type').val($(this).data('type'));
       
        try {
            let names = JSON.parse($(this).attr('data-names'));
            let namesHtml = '';
            names.forEach((name, index) => {
                if(index === 0) {
                    namesHtml += `
                        <div class="d-flex mb-2 gap-2 module-name-row">
                            <input type="text" name="name[]" class="form-control module-name-input flex-grow-1" value="${name}">
                            <button type="button" class="btn btn-success add-module-name-btn" style="width: 40px; border-radius: 4px; font-weight: bold;">+</button>
                        </div>
                    `;
                } else {
                    namesHtml += `
                        <div class="d-flex mb-2 gap-2 module-name-row">
                            <input type="text" name="name[]" class="form-control module-name-input flex-grow-1" value="${name}">
                            <button type="button" class="btn btn-danger remove-module-name" style="width: 40px; border-radius: 4px; font-weight: bold;">x</button>
                        </div>
                    `;
                }
            });
            $('#moduleNamesContainer').html(namesHtml);
        } catch(e) {
            console.error('Error parsing names:', e);
            $('#moduleNamesContainer').html(`
                <div class="d-flex mb-2 gap-2 module-name-row">
                    <input type="text" name="name[]" class="form-control module-name-input flex-grow-1" placeholder="Enter module name">
                    <button type="button" class="btn btn-success add-module-name-btn" style="width: 40px; border-radius: 4px; font-weight: bold;">+</button>
                </div>
            `);
        }
       
        $('#material_id_error').text('');
        $('#name_error').text('');
        $('#module_type_error').text('');
        $('#productModuleModalLabel').text('Edit Product Module');
        $('#productModuleModal').modal('show');
    });
 
    // Save / Update Product Module
    $('#productModuleForm').submit(function (e) {
        e.preventDefault();
 
        $('#saveModuleBtn').prop('disabled', true);
        $('#saveModuleSpinner').removeClass('d-none');
        $('#saveModuleText').text('Saving...');
 
        $('#material_id_error').text('');
        $('#name_error').text('');
        $('#module_type_error').text('');
       
        let productModuleId = $('#product_module_id').val();
        let names = [];
       
        $('.module-name-input').each(function () {
            if ($(this).val().trim() !== '') {
                names.push($(this).val().trim());
            }
        });
 
        // Validate that at least one module name is provided
        if (names.length === 0) {
            $('#name_error').text('Module name is necessary');
            return false;
        }
 
        let formData = new FormData(this);
        formData.delete('name[]');
        formData.append('name', JSON.stringify(names));
 
        // Add selectedSubAdminId to formData if it exists
        if (savedId) {
            formData.append('selectedSubAdminId', savedId);
        }
 
        let apiUrl = productModuleId ? `/api/update-product-module/${productModuleId}` : `/api/add-product-module`;
 
        $.ajax({
            url: apiUrl,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                "Authorization": "Bearer " + authToken
            },
            success: function (response) {
                if (response.status) {
                    Swal.fire("Success!", response.message, "success");
                    $('#productModuleModal').modal('hide');
                    fetchProductModules();
                } else {
                    Swal.fire("Error!", response.message, "error");
                }
            },
            error: function (xhr) {
                if (xhr.status === 403) {
                    Swal.fire("Unauthorized", xhr.responseJSON.message || "Only sub-admin can perform this action.", "error");
                } else if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors.material_id) {
                        $('#material_id_error').text(errors.material_id[0]);
                    }
                    if (errors.name) {
                        // Handle both single error string and array of errors
                        if (Array.isArray(errors.name)) {
                            $('#name_error').text(errors.name.join(' '));
                        } else {
                            $('#name_error').text(errors.name[0]);
                        }
                    }
                    if (errors.type) {
                        $('#module_type_error').text(errors.type[0]);
                    }
                } else {
                    Swal.fire("Error!", "Something went wrong", "error");
                }
            },
            complete: function() {
                $('#saveModuleBtn').prop('disabled', false);
                $('#saveModuleSpinner').addClass('d-none');
                $('#saveModuleText').text('Save');
            }
        });
    });
 
    // Delete Product Module
    $(document).on('click', '.delete-product-module', function () {
        let id = $(this).data('id');
 
        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the product module!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#2f198a",
            confirmButtonText: "Yes, delete it!",
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-product-module/${id}`,
                    type: "POST",
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    data: {
                        selectedSubAdminId: savedId
                    },
                    success: function (response) {
                        if (response.status) {
                            Swal.fire("Deleted!", response.message, "success");
                            fetchProductModules();
                        } else {
                            Swal.fire("Error!", response.message, "error");
                        }
                    },
                    error: function (xhr) {
                        let message = "Something went wrong!";
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            title: xhr.status === 403 ? "Unauthorized" : "Error!",
                            text: message,
                            icon: "error",
                            confirmButtonColor: "#2f198a"
                        });
                    }
                });
            }
        });
    });
 
});
</script>
@endpush
 
 