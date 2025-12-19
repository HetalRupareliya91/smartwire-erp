@extends('layout.app')

@section('title', 'Body Color Master')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Body Colors</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addBodyColorBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">
                New Body Color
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
<div class="modal fade" id="bodyColorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="bodyColorForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="bodyColorModalLabel">Add Body Color</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="body_color_id">

                    <div class="form-group mb-3">
                        <label>Color Name</label>
                        <input type="text" name="color_name" id="color_name"
                               class="form-control" placeholder="Enter body color">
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

    let authToken = localStorage.getItem("authToken");
    const selectedSubAdminId = localStorage.getItem('selectedSubAdminId');

    let table = $('.datanew').DataTable();

    let url = "/api/get-all-body-color";
    if (selectedSubAdminId) {
        url += `?selectedSubAdminId=${selectedSubAdminId}`;
    }

    fetchBodyColors();

    function fetchBodyColors() {
        $.ajax({
            url: url,
            type: "GET",
            headers: { "Authorization": "Bearer " + authToken },
            success: function (response) {
                if (response.status) {
                    let rows = [];
                    response.data.forEach(item => {
                        let createdAt = item.created_at ? item.created_at.split("T")[0] : 'N/A';

                        rows.push([
                            `<span>${item.color_name}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-body-color"
                               data-id="${item.id}"
                               data-name="${item.color_name}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-body-color"
                               data-id="${item.id}">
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

    // Add
    $('#addBodyColorBtn').click(function () {
        $('#bodyColorForm')[0].reset();
        $('#body_color_id').val('');
        $('#color_name_error').text('');
        $('#bodyColorModalLabel').text('Add Body Color');
        $('#bodyColorModal').modal('show');
    });

    // Edit
    $(document).on('click', '.edit-body-color', function () {
        $('#body_color_id').val($(this).data('id'));
        $('#color_name').val($(this).data('name'));
        $('#color_name_error').text('');
        $('#bodyColorModalLabel').text('Edit Body Color');
        $('#bodyColorModal').modal('show');
    });

    // Save / Update
    $('#bodyColorForm').submit(function (e) {
        e.preventDefault();

        $('#color_name_error').text('');
        let id = $('#body_color_id').val();

        let formData = new FormData(this);
        if (selectedSubAdminId) {
            formData.append("sub_admin_id", selectedSubAdminId);
        }

        let apiUrl = id
            ? `/api/update-body-color/${id}`
            : `/api/add-body-color`;

        $.ajax({
            url: apiUrl,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: { "Authorization": "Bearer " + authToken },
            success: function (response) {
                if (response.status) {
                    Swal.fire("Success!", response.message, "success");
                    $('#bodyColorModal').modal('hide');
                    fetchBodyColors();
                } else {
                    Swal.fire("Error!", response.message, "error");
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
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

    // Delete
    $(document).on('click', '.delete-body-color', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the body color!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            confirmButtonColor: "#ff9f43"
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-body-color/${id}`,
                    type: "POST",
                    headers: { "Authorization": "Bearer " + authToken },
                    success: function (response) {
                        if (response.status) {
                            Swal.fire({
                                title: "Deleted!",
                                text: response.message,
                                icon: "success",
                                confirmButtonColor: "#ff9f43"
                            });
                            fetchBodyColors();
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
