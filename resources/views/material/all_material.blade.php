@extends('layout.app')

@section('title', 'Material Master')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Materials</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addMaterialBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">
                New Material
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Material Name</th>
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
<div class="modal fade" id="materialModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="materialForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="materialModalLabel">Add Material</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="material_id">
                    <div class="form-group mb-3">
                        <label>Material Name</label>
                        <input type="text" name="material_name" id="material_name" class="form-control" placeholder="Enter material name">
                        <span class="text-danger small" id="material_name_error"></span>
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

    fetchMaterials();

    // Fetch Materials
    function fetchMaterials() {
        $.ajax({
            url: "/api/get-all-material",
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
                    response.data.forEach(material => {
                        let createdAt = material.created_at ? material.created_at.split("T")[0] : 'N/A';

                        rows.push([
                            `<span>${material.material_name}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-material"
                                data-id="${material.id}"
                                data-name="${material.material_name}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-material" data-id="${material.id}">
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
                    Swal.fire("Unauthorized", "Only sub-admin can access Material.", "error");
                } else {
                    Swal.fire("Error", "Failed to load Materials", "error");
                }
            }
        });
    }

    // Add Material
    $('#addMaterialBtn').click(function () {
        $('#materialForm')[0].reset();
        $('#material_id').val('');
        $('#material_name_error').text('');
        $('#materialModalLabel').text('Add Material');
        $('#materialModal').modal('show');
    });

    // Edit Material
    $(document).on('click', '.edit-material', function () {
        $('#material_id').val($(this).data('id'));
        $('#material_name').val($(this).data('name'));
        $('#material_name_error').text('');
        $('#materialModalLabel').text('Edit Material');
        $('#materialModal').modal('show');
    });

    // Save / Update Material
    $('#materialForm').submit(function (e) {
        e.preventDefault();

        $('#material_name_error').text('');
        let materialId = $('#material_id').val();

        let formData = new FormData(this);
        
        // Add selectedSubAdminId to formData if it exists
        if (savedId) {
            formData.append('selectedSubAdminId', savedId);
        }

        let apiUrl = materialId ? `/api/update-material/${materialId}` : `/api/add-material`;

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
                    $('#materialModal').modal('hide');
                    fetchMaterials();
                } else {
                    Swal.fire("Error!", response.message, "error");
                }
            },
            error: function (xhr) {
                if (xhr.status === 403) {
                    Swal.fire("Unauthorized", xhr.responseJSON.message || "Only sub-admin can perform this action.", "error");
                } else if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors.material_name) {
                        $('#material_name_error').text(errors.material_name[0]);
                    }
                } else {
                    Swal.fire("Error!", "Something went wrong", "error");
                }
            }
        });
    });

    // Delete Material
    $(document).on('click', '.delete-material', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the material!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#ff9f43",
            confirmButtonText: "Yes, delete it!",
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-material/${id}`,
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
                            fetchMaterials();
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
                            confirmButtonColor: "#ff9f43"
                        });
                    }
                });
            }
        });
    });

});
</script>
@endpush

