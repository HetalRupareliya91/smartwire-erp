@extends('layout.app')

@section('title', 'Connectivity Master')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Connectivities</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addConnectivityBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">
                New Connectivity
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Connectivity Name</th>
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
<div class="modal fade" id="connectivityModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="connectivityForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="connectivityModalLabel">Add Connectivity</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="connectivity_id">
                    <div class="form-group mb-3">
                        <label>Connectivity Name</label>
                        <input type="text" name="connectivity_name" id="connectivity_name" class="form-control" placeholder="Enter connectivity name">
                        <span class="text-danger small" id="connectivity_name_error"></span>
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

    let url = "/api/get-all-connectivity";
    if (selectedSubAdminId) url += `?selectedSubAdminId=${selectedSubAdminId}`;

    fetchConnectivities();

    // Fetch Connectivities
    function fetchConnectivities() {
        $.ajax({
            url: url,
            type: "GET",
            headers: {
                "Authorization": "Bearer " + authToken
            },
            success: function (response) {
                if (response.status) {
                    let rows = [];
                    response.data.forEach(connectivity => {
                        let createdAt = connectivity.created_at ? connectivity.created_at.split("T")[0] : 'N/A';

                        rows.push([
                            `<span>${connectivity.connectivity_name}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-connectivity"
                                data-id="${connectivity.id}"
                                data-name="${connectivity.connectivity_name}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-connectivity" data-id="${connectivity.id}">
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

    // Add Connectivity
    $('#addConnectivityBtn').click(function () {
        $('#connectivityForm')[0].reset();
        $('#connectivity_id').val('');
        $('#connectivity_name_error').text('');
        $('#connectivityModalLabel').text('Add Connectivity');
        $('#connectivityModal').modal('show');
    });

    // Edit Connectivity
    $(document).on('click', '.edit-connectivity', function () {
        $('#connectivity_id').val($(this).data('id'));
        $('#connectivity_name').val($(this).data('name'));
        $('#connectivity_name_error').text('');
        $('#connectivityModalLabel').text('Edit Connectivity');
        $('#connectivityModal').modal('show');
    });

    // Save / Update Connectivity
    $('#connectivityForm').submit(function (e) {
        e.preventDefault();

        $('#connectivity_name_error').text('');
        let connectivityId = $('#connectivity_id').val();

        let formData = new FormData(this);
        if (selectedSubAdminId) {
            formData.append("sub_admin_id", selectedSubAdminId);
        }

        let apiUrl = connectivityId ? `/api/update-connectivity/${connectivityId}` : `/api/add-connectivity`;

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
                    $('#connectivityModal').modal('hide');
                    fetchConnectivities();
                } else {
                    Swal.fire("Error!", response.message, "error");
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors.connectivity_name) {
                        $('#connectivity_name_error').text(errors.connectivity_name[0]);
                    }
                } else {
                    Swal.fire("Error!", "Something went wrong", "error");
                }
            }
        });
    });

    // Delete Connectivity
    $(document).on('click', '.delete-connectivity', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the connectivity!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#ff9f43",
            confirmButtonText: "Yes, delete it!",
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-connectivity/${id}`,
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
                            fetchConnectivities();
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

