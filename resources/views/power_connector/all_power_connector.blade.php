@extends('layout.app')

@section('title', 'Power Connector Master')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Power Connectors</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addPowerConnectorBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">
                New Power Connector
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Power Connector Name</th>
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
<div class="modal fade" id="powerConnectorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="powerConnectorForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="powerConnectorModalLabel">Add Power Connector</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="power_connector_id">
                    <div class="form-group mb-3">
                        <label>Power Connector Name</label>
                        <input type="text" name="power_connector_name" id="power_connector_name"
                               class="form-control" placeholder="Enter power connector name">
                        <span class="text-danger small" id="power_connector_name_error"></span>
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

    let url = "/api/get-all-power-connector";
    if (selectedSubAdminId) url += `?selectedSubAdminId=${selectedSubAdminId}`;

    fetchPowerConnectors();

    function fetchPowerConnectors() {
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
                            `<span>${item.power_connector_name}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-power-connector"
                                data-id="${item.id}"
                                data-name="${item.power_connector_name}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-power-connector" data-id="${item.id}">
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

    $('#addPowerConnectorBtn').click(function () {
        $('#powerConnectorForm')[0].reset();
        $('#power_connector_id').val('');
        $('#power_connector_name_error').text('');
        $('#powerConnectorModalLabel').text('Add Power Connector');
        $('#powerConnectorModal').modal('show');
    });

    $(document).on('click', '.edit-power-connector', function () {
        $('#power_connector_id').val($(this).data('id'));
        $('#power_connector_name').val($(this).data('name'));
        $('#power_connector_name_error').text('');
        $('#powerConnectorModalLabel').text('Edit Power Connector');
        $('#powerConnectorModal').modal('show');
    });

    $('#powerConnectorForm').submit(function (e) {
        e.preventDefault();

        $('#power_connector_name_error').text('');
        let id = $('#power_connector_id').val();

        let formData = new FormData(this);
        if (selectedSubAdminId) {
            formData.append("sub_admin_id", selectedSubAdminId);
        }

        let apiUrl = id ? `/api/update-power-connector/${id}` : `/api/add-power-connector`;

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
                    $('#powerConnectorModal').modal('hide');
                    fetchPowerConnectors();
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors.power_connector_name) {
                        $('#power_connector_name_error').text(errors.power_connector_name[0]);
                    }
                }
            }
        });
    });

    $(document).on('click', '.delete-power-connector', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the power connector!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            confirmButtonColor: "#ff9f43"
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-power-connector/${id}`,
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
                            fetchPowerConnectors();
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
