@extends('layout.app')

@section('title', 'Reflector Color Master')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Reflector Colors</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addReflectorColorBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">
                New Reflector Color
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Reflector Color Name</th>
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
<div class="modal fade" id="reflectorColorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="reflectorColorForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="reflectorColorModalLabel">Add Reflector Color</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="reflector_color_id">
                    <div class="form-group mb-3">
                        <label>Reflector Color Name</label>
                        <input type="text" name="reflector_color_name" id="reflector_color_name" class="form-control" placeholder="Enter reflector color name">
                        <span class="text-danger small" id="reflector_color_name_error"></span>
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
    const selectedSubAdminId = localStorage.getItem('selectedSubAdminId');

    var table = $('.datanew').DataTable();

    let url = "/api/get-all-reflector-color";
    if (selectedSubAdminId) url += `?selectedSubAdminId=${selectedSubAdminId}`;

    fetchReflectorColors();

    // Fetch Reflector Colors
    function fetchReflectorColors() {
        $.ajax({
            url: url,
            type: "GET",
            headers: {
                "Authorization": "Bearer " + authToken
            },
            success: function (response) {
                if (response.status) {
                    let rows = [];
                    response.data.forEach(reflectorColor => {
                        let createdAt = reflectorColor.created_at ? reflectorColor.created_at.split("T")[0] : 'N/A';

                        rows.push([
                            `<span>${reflectorColor.reflector_color_name}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-reflector-color"
                                data-id="${reflectorColor.id}"
                                data-name="${reflectorColor.reflector_color_name}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-reflector-color" data-id="${reflectorColor.id}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/delete.svg' }}">
                            </a>
                            `
                        ]);
                    });

                    table.clear().rows.add(rows).draw();
                } else {
                    table.clear().draw();
                }
            }
        });
    }

    // Add Reflector Color
    $('#addReflectorColorBtn').click(function () {
        $('#reflectorColorForm')[0].reset();
        $('#reflector_color_id').val('');
        $('#reflector_color_name_error').text('');
        $('#reflectorColorModalLabel').text('Add Reflector Color');
        $('#reflectorColorModal').modal('show');
    });

    // Edit Reflector Color
    $(document).on('click', '.edit-reflector-color', function () {
        $('#reflector_color_id').val($(this).data('id'));
        $('#reflector_color_name').val($(this).data('name'));
        $('#reflector_color_name_error').text('');
        $('#reflectorColorModalLabel').text('Edit Reflector Color');
        $('#reflectorColorModal').modal('show');
    });

    // Save / Update Reflector Color
    $('#reflectorColorForm').submit(function (e) {
        e.preventDefault();

        $('#reflector_color_name_error').text('');
        let reflectorColorId = $('#reflector_color_id').val();

        let formData = new FormData(this);
        if (selectedSubAdminId) {
            formData.append("sub_admin_id", selectedSubAdminId);
        }

        let apiUrl = reflectorColorId ? `/api/update-reflector-color/${reflectorColorId}` : `/api/add-reflector-color`;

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
                    $('#reflectorColorModal').modal('hide');
                    fetchReflectorColors();
                } else {
                    Swal.fire("Error!", response.message, "error");
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors.reflector_color_name) {
                        $('#reflector_color_name_error').text(errors.reflector_color_name[0]);
                    }
                } else {
                    Swal.fire("Error!", "Something went wrong", "error");
                }
            }
        });
    });

    // Delete Reflector Color
    $(document).on('click', '.delete-reflector-color', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the reflector color!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#ff9f43",
            confirmButtonText: "Yes, delete it!",
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-reflector-color/${id}`,
                    type: "POST",
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    success: function (response) {
                        if (response.status) {
                            Swal.fire({
                                title: "Deleted!",
                                text: response.message,
                                icon: "success",
                                confirmButtonColor: "#ff9f43"
                            });
                            fetchReflectorColors();
                        } else {
                            Swal.fire({
                                title: "Error!",
                                text: response.message,
                                icon: "error",
                                confirmButtonColor: "#ff9f43"
                            });
                        }
                    },
                    error: function (xhr) {
                        let message = "Something went wrong!";
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            title: "Error!",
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

