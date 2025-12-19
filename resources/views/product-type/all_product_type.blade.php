@extends('layout.app')

@section('title', 'Product Type Master')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Product Types</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addProductTypeBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">
                New Product Type
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Product Type Name</th>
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
<div class="modal fade" id="productTypeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="productTypeForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="productTypeModalLabel">Add Product Type</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="product_type_id">
                    <div class="form-group mb-3">
                        <label>Product Type Name</label>
                        <input type="text" name="product_type_name" id="product_type_name" class="form-control" placeholder="Enter product type name">
                        <span class="text-danger small" id="product_type_name_error"></span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm">Save</button>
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
    console.log(savedId);
    var table = $('.datanew').DataTable();

    fetchProductTypes();

    // Fetch Product Types
    function fetchProductTypes() {
        $.ajax({
            url: "/api/get-all-product-type",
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
                    response.data.forEach(productType => {
                        let createdAt = productType.created_at ? productType.created_at.split("T")[0] : 'N/A';

                        rows.push([
                            `<span>${productType.product_type_name}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-product-type"
                                data-id="${productType.id}"
                                data-name="${productType.product_type_name}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-product-type" data-id="${productType.id}">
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
                    Swal.fire("Unauthorized", "Only sub-admin can access Product Type.", "error");
                } else {
                    Swal.fire("Error", "Failed to load Product Types", "error");
                }
            }
        });
    }

    // Add Product Type
    $('#addProductTypeBtn').click(function () {
        $('#productTypeForm')[0].reset();
        $('#product_type_id').val('');
        $('#product_type_name_error').text('');
        $('#productTypeModalLabel').text('Add Product Type');
        $('#productTypeModal').modal('show');
    });

    // Edit Product Type
    $(document).on('click', '.edit-product-type', function () {
        $('#product_type_id').val($(this).data('id'));
        $('#product_type_name').val($(this).data('name'));
        $('#product_type_name_error').text('');
        $('#productTypeModalLabel').text('Edit Product Type');
        $('#productTypeModal').modal('show');
    });

    // Save / Update Product Type
    $('#productTypeForm').submit(function (e) {
        e.preventDefault();

        $('#product_type_name_error').text('');
        let productTypeId = $('#product_type_id').val();

        let formData = new FormData(this);

        // Add selectedSubAdminId to formData if it exists
        if (savedId) {
            formData.append('selectedSubAdminId', savedId);
        }

        let apiUrl = productTypeId ? `/api/update-product-type/${productTypeId}` : `/api/add-product-type`;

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
                    $('#productTypeModal').modal('hide');
                    fetchProductTypes();
                } else {
                    Swal.fire("Error!", response.message, "error");
                }
            },
            error: function (xhr) {
                if (xhr.status === 403) {
                    Swal.fire("Unauthorized", xhr.responseJSON.message || "Only sub-admin can perform this action.", "error");
                } else if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors.product_type_name) {
                        $('#product_type_name_error').text(errors.product_type_name[0]);
                    }
                } else {
                    Swal.fire("Error!", "Something went wrong", "error");
                }
            }
        });
    });

    // Delete Product Type
    $(document).on('click', '.delete-product-type', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the product type!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#2f198a",
            confirmButtonText: "Yes, delete it!",
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-product-type/${id}`,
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
                            fetchProductTypes();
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

