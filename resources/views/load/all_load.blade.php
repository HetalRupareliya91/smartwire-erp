@extends('layout.app')

@section('title', 'Load Master')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Loads</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addLoadBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">
                New Load
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Load Name</th>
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
<div class="modal fade" id="loadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="loadForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="loadModalLabel">Add Load</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="load_id">
                    <div class="form-group mb-3">
                        <label>Load Name</label>
                        <input type="text" name="load_name" id="load_name" class="form-control" placeholder="Enter load name">
                        <span class="text-danger small" id="load_name_error"></span>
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

    let url = "/api/get-all-load";
    if (selectedSubAdminId) url += `?selectedSubAdminId=${selectedSubAdminId}`;

    fetchLoads();

    // Fetch Loads
    function fetchLoads() {
        $.ajax({
            url: url,
            type: "GET",
            headers: {
                "Authorization": "Bearer " + authToken
            },
            success: function (response) {
                if (response.status) {
                    let rows = [];
                    response.data.forEach(load => {
                        let createdAt = load.created_at ? load.created_at.split("T")[0] : 'N/A';

                        rows.push([
                            `<span>${load.load_name}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-load"
                                data-id="${load.id}"
                                data-name="${load.load_name}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-load" data-id="${load.id}">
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

    // Add Load
    $('#addLoadBtn').click(function () {
        $('#loadForm')[0].reset();
        $('#load_id').val('');
        $('#load_name_error').text('');
        $('#loadModalLabel').text('Add Load');
        $('#loadModal').modal('show');
    });

    // Edit Load
    $(document).on('click', '.edit-load', function () {
        $('#load_id').val($(this).data('id'));
        $('#load_name').val($(this).data('name'));
        $('#load_name_error').text('');
        $('#loadModalLabel').text('Edit Load');
        $('#loadModal').modal('show');
    });

    // Save / Update Load
    $('#loadForm').submit(function (e) {
        e.preventDefault();

        $('#load_name_error').text('');
        let loadId = $('#load_id').val();

        let formData = new FormData(this);
        if (selectedSubAdminId) {
            formData.append("sub_admin_id", selectedSubAdminId);
        }

        let apiUrl = loadId ? `/api/update-load/${loadId}` : `/api/add-load`;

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
                    $('#loadModal').modal('hide');
                    fetchLoads();
                } else {
                    Swal.fire("Error!", response.message, "error");
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors.load_name) {
                        $('#load_name_error').text(errors.load_name[0]);
                    }
                } else {
                    Swal.fire("Error!", "Something went wrong", "error");
                }
            }
        });
    });

    // Delete Load
    $(document).on('click', '.delete-load', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the load!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#ff9f43",
            confirmButtonText: "Yes, delete it!",
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-load/${id}`,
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
                            fetchLoads();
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

