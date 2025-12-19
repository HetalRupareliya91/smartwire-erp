@extends('layout.app')

@section('title', 'Color Master')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Colors</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addColorBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">
                New Color
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Color Name</th>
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
<div class="modal fade" id="colorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="colorForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="colorModalLabel">Add Color</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="color_id">
                    <div class="form-group mb-3">
                        <label>Color Name</label>
                        <input type="text" name="color_name" id="color_name" class="form-control" placeholder="Enter color name">
                        <span class="text-danger small" id="color_name_error"></span>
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

    fetchColors();

    // Fetch Colors
    function fetchColors() {
        $.ajax({
            url: "/api/get-all-color",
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
                    response.data.forEach(color => {
                        let createdAt = color.created_at ? color.created_at.split("T")[0] : 'N/A';

                        rows.push([
                            `<span>${color.color_name}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-color"
                                data-id="${color.id}"
                                data-name="${color.color_name}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-color" data-id="${color.id}">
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
                    Swal.fire("Unauthorized", "Only sub-admin can access Color.", "error");
                } else {
                    Swal.fire("Error", "Failed to load Colors", "error");
                }
            }
        });
    }

    // Add Color
    $('#addColorBtn').click(function () {
        $('#colorForm')[0].reset();
        $('#color_id').val('');
        $('#color_name_error').text('');
        $('#colorModalLabel').text('Add Color');
        $('#colorModal').modal('show');
    });

    // Edit Color
    $(document).on('click', '.edit-color', function () {
        $('#color_id').val($(this).data('id'));
        $('#color_name').val($(this).data('name'));
        $('#color_name_error').text('');
        $('#colorModalLabel').text('Edit Color');
        $('#colorModal').modal('show');
    });

    // Save / Update Color
    $('#colorForm').submit(function (e) {
        e.preventDefault();

        $('#color_name_error').text('');
        let colorId = $('#color_id').val();

        let formData = new FormData(this);
        
        // Add selectedSubAdminId to formData if it exists
        if (savedId) {
            formData.append('selectedSubAdminId', savedId);
        }

        let apiUrl = colorId ? `/api/update-color/${colorId}` : `/api/add-color`;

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
                    $('#colorModal').modal('hide');
                    fetchColors();
                } else {
                    Swal.fire("Error!", response.message, "error");
                }
            },
            error: function (xhr) {
                if (xhr.status === 403) {
                    Swal.fire("Unauthorized", xhr.responseJSON.message || "Only sub-admin can perform this action.", "error");
                } else if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors.color_name) {
                        $('#color_name_error').text(errors.color_name[0]);
                    }
                } else {
                    Swal.fire("Error!", "Something went wrong", "error");
                }
            }
        });
    });

    // Delete Color
    $(document).on('click', '.delete-color', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the color!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#ff9f43",
            confirmButtonText: "Yes, delete it!",
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-color/${id}`,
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
                            fetchColors();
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

