@extends('layout.app')

@section('title', 'Watt Master')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Watts</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addWattBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">
                New Watt
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Watt Name</th>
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
<div class="modal fade" id="wattModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="wattForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="wattModalLabel">Add Watt</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="watt_id">
                    <div class="form-group mb-3">
                        <label>Watt Name</label>
                        <input type="text" name="wattname" id="wattname" class="form-control" placeholder="Enter watt name">
                        <span class="text-danger small" id="wattname_error"></span>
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

    let url = "/api/get-all-watt";
    if (selectedSubAdminId) url += `?selectedSubAdminId=${selectedSubAdminId}`;

    fetchWatts();

    // Fetch Watts
    function fetchWatts() {
        $.ajax({
            url: url,
            type: "GET",
            headers: {
                "Authorization": "Bearer " + authToken
            },
            success: function (response) {
                if (response.status) {
                    let rows = [];
                    response.data.forEach(watt => {
                        let createdAt = watt.created_at ? watt.created_at.split("T")[0] : 'N/A';

                        rows.push([
                            `<span>${watt.wattname}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-watt"
                                data-id="${watt.id}"
                                data-name="${watt.wattname}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-watt" data-id="${watt.id}">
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

    // Add Watt
    $('#addWattBtn').click(function () {
        $('#wattForm')[0].reset();
        $('#watt_id').val('');
        $('#wattname_error').text('');
        $('#wattModalLabel').text('Add Watt');
        $('#wattModal').modal('show');
    });

    // Edit Watt
    $(document).on('click', '.edit-watt', function () {
        $('#watt_id').val($(this).data('id'));
        $('#wattname').val($(this).data('name'));
        $('#wattname_error').text('');
        $('#wattModalLabel').text('Edit Watt');
        $('#wattModal').modal('show');
    });

    // Save / Update Watt
    $('#wattForm').submit(function (e) {
        e.preventDefault();

        $('#wattname_error').text('');
        let wattId = $('#watt_id').val();

        let formData = new FormData(this);
        if (selectedSubAdminId) {
            formData.append("sub_admin_id", selectedSubAdminId);
        }

        let apiUrl = wattId ? `/api/update-watt/${wattId}` : `/api/add-watt`;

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
                    $('#wattModal').modal('hide');
                    fetchWatts();
                } else {
                    Swal.fire("Error!", response.message, "error");
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors.wattname) {
                        $('#wattname_error').text(errors.wattname[0]);
                    }
                } else {
                    Swal.fire("Error!", "Something went wrong", "error");
                }
            }
        });
    });

    // Delete Watt
    $(document).on('click', '.delete-watt', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the watt!",
            icon: "warning",
            showCancelButton: true,            
            confirmButtonColor: "#ff9f43",
            confirmButtonText: "Yes, delete it!",
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-watt/${id}`,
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
                            fetchWatts();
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
