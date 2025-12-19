@extends('layout.app')

@section('title', 'Voltage Master')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Voltages</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addVoltageBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">
                New Voltage
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Voltage Name</th>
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
<div class="modal fade" id="voltageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="voltageForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="voltageModalLabel">Add Voltage</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="voltage_id">
                    <div class="form-group mb-3">
                        <label>Voltage Name</label>
                        <input type="text" name="voltage_name" id="voltage_name" class="form-control" placeholder="Enter voltage name">
                        <span class="text-danger small" id="voltage_name_error"></span>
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

    let url = "/api/get-all-voltage";
    if (selectedSubAdminId) url += `?selectedSubAdminId=${selectedSubAdminId}`;

    fetchVoltages();

    // Fetch Voltages
    function fetchVoltages() {
        $.ajax({
            url: url,
            type: "GET",
            headers: {
                "Authorization": "Bearer " + authToken
            },
            success: function (response) {
                if (response.status) {
                    let rows = [];
                    response.data.forEach(voltage => {
                        let createdAt = voltage.created_at ? voltage.created_at.split("T")[0] : 'N/A';

                        rows.push([
                            `<span>${voltage.voltage_name}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-voltage"
                                data-id="${voltage.id}"
                                data-name="${voltage.voltage_name}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-voltage" data-id="${voltage.id}">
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

    // Add Voltage
    $('#addVoltageBtn').click(function () {
        $('#voltageForm')[0].reset();
        $('#voltage_id').val('');
        $('#voltage_name_error').text('');
        $('#voltageModalLabel').text('Add Voltage');
        $('#voltageModal').modal('show');
    });

    // Edit Voltage
    $(document).on('click', '.edit-voltage', function () {
        $('#voltage_id').val($(this).data('id'));
        $('#voltage_name').val($(this).data('name'));
        $('#voltage_name_error').text('');
        $('#voltageModalLabel').text('Edit Voltage');
        $('#voltageModal').modal('show');
    });

    // Save / Update Voltage
    $('#voltageForm').submit(function (e) {
        e.preventDefault();

        $('#voltage_name_error').text('');
        let voltageId = $('#voltage_id').val();

        let formData = new FormData(this);
        if (selectedSubAdminId) {
            formData.append("sub_admin_id", selectedSubAdminId);
        }

        let apiUrl = voltageId ? `/api/update-voltage/${voltageId}` : `/api/add-voltage`;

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
                    $('#voltageModal').modal('hide');
                    fetchVoltages();
                } else {
                    Swal.fire("Error!", response.message, "error");
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors.voltage_name) {
                        $('#voltage_name_error').text(errors.voltage_name[0]);
                    }
                } else {
                    Swal.fire("Error!", "Something went wrong", "error");
                }
            }
        });
    });

    // Delete Voltage
    $(document).on('click', '.delete-voltage', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the voltage!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#ff9f43",
            confirmButtonText: "Yes, delete it!",
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-voltage/${id}`,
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
                            fetchVoltages();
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

