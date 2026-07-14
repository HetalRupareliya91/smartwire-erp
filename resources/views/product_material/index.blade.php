@extends('layout.app')

@section('title', 'Product Material Master')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Product Materials</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addProductMaterialBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">
                New Product Material
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Product Material Name</th>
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
<div class="modal fade" id="productMaterialModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="productMaterialForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="productMaterialModalLabel">Add Product Material</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="product_material_id">
                    <div class="form-group mb-3">
                        <label>Product Material Name</label>
                        <input type="text" name="name" id="product_material_name" class="form-control" placeholder="Enter product material name">
                        <span class="text-danger small" id="product_material_name_error"></span>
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
    var table = $('.datanew').DataTable();

    fetchProductMaterials();

    // Fetch Product Materials
    function fetchProductMaterials() {
        $.ajax({
            url: "/api/get-all-product-material",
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
                    response.data.forEach(productMaterial => {
                        let createdAt = productMaterial.created_at ? productMaterial.created_at.split("T")[0] : 'N/A';

                        rows.push([
                            `<span>${productMaterial.name}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-product-material"
                                data-id="${productMaterial.id}"
                                data-name="${productMaterial.name}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-product-material" data-id="${productMaterial.id}">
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
                    Swal.fire("Unauthorized", "Only sub-admin can access Product Material.", "error");
                } else {
                    Swal.fire("Error", "Failed to load Product Materials", "error");
                }
            }
        });
    }

    // Add Product Material
    $('#addProductMaterialBtn').click(function () {
        $('#productMaterialForm')[0].reset();
        $('#product_material_id').val('');
        $('#product_material_name_error').text('');
        $('#productMaterialModalLabel').text('Add Product Material');
        $('#productMaterialModal').modal('show');
    });

    // Edit Product Material
    $(document).on('click', '.edit-product-material', function () {
        $('#product_material_id').val($(this).data('id'));
        $('#product_material_name').val($(this).data('name'));
        $('#product_material_name_error').text('');
        $('#productMaterialModalLabel').text('Edit Product Material');
        $('#productMaterialModal').modal('show');
    });

    // Save / Update Product Material
    $('#productMaterialForm').submit(function (e) {
        e.preventDefault();

        $('#product_material_name_error').text('');
        let productMaterialId = $('#product_material_id').val();

        let formData = new FormData(this);

        // Add selectedSubAdminId to formData if it exists
        if (savedId) {
            formData.append('selectedSubAdminId', savedId);
        }

        let apiUrl = productMaterialId ? `/api/update-product-material/${productMaterialId}` : `/api/add-product-material`;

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
                    $('#productMaterialModal').modal('hide');
                    fetchProductMaterials();
                } else {
                    Swal.fire("Error!", response.message, "error");
                }
            },
            error: function (xhr) {
                if (xhr.status === 403) {
                    Swal.fire("Unauthorized", xhr.responseJSON.message || "Only sub-admin can perform this action.", "error");
                } else if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors.name) {
                        $('#product_material_name_error').text(errors.name[0]);
                    }
                } else {
                    Swal.fire("Error!", "Something went wrong", "error");
                }
            }
        });
    });

    // Delete Product Material
    $(document).on('click', '.delete-product-material', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the product material!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#2f198a",
            confirmButtonText: "Yes, delete it!",
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-product-material/${id}`,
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
                            fetchProductMaterials();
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
