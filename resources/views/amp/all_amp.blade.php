@extends('layout.app')

@section('title', 'AMP Master')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All AMPs</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addAmpBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">
                New AMP
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>AMP Name</th>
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
<div class="modal fade" id="ampModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="ampForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="ampModalLabel">Add AMP</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="amp_id">
                    <div class="form-group mb-3">
                        <label>AMP Name</label>
                        <input type="text" name="amp_name" id="amp_name" class="form-control" placeholder="Enter AMP name">
                        <span class="text-danger small" id="amp_name_error"></span>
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

    let url = "/api/get-all-amp";
    if (selectedSubAdminId) url += `?selectedSubAdminId=${selectedSubAdminId}`;

    fetchAmps();

    // Fetch Amps
    function fetchAmps() {
        $.ajax({
            url: url,
            type: "GET",
            headers: {
                "Authorization": "Bearer " + authToken
            },
            success: function (response) {
                if (response.status) {
                    let rows = [];
                    response.data.forEach(amp => {
                        let createdAt = amp.created_at ? amp.created_at.split("T")[0] : 'N/A';

                        rows.push([
                            `<span>${amp.amp_name}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-amp"
                                data-id="${amp.id}"
                                data-name="${amp.amp_name}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-amp" data-id="${amp.id}">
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

    // Add Amp
    $('#addAmpBtn').click(function () {
        $('#ampForm')[0].reset();
        $('#amp_id').val('');
        $('#amp_name_error').text('');
        $('#ampModalLabel').text('Add AMP');
        $('#ampModal').modal('show');
    });

    // Edit Amp
    $(document).on('click', '.edit-amp', function () {
        $('#amp_id').val($(this).data('id'));
        $('#amp_name').val($(this).data('name'));
        $('#amp_name_error').text('');
        $('#ampModalLabel').text('Edit AMP');
        $('#ampModal').modal('show');
    });

    // Save / Update Amp
    $('#ampForm').submit(function (e) {
        e.preventDefault();

        $('#amp_name_error').text('');
        let ampId = $('#amp_id').val();

        let formData = new FormData(this);
        if (selectedSubAdminId) {
            formData.append("sub_admin_id", selectedSubAdminId);
        }

        let apiUrl = ampId ? `/api/update-amp/${ampId}` : `/api/add-amp`;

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
                    $('#ampModal').modal('hide');
                    fetchAmps();
                } else {
                    Swal.fire("Error!", response.message, "error");
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors.amp_name) {
                        $('#amp_name_error').text(errors.amp_name[0]);
                    }
                } else {
                    Swal.fire("Error!", "Something went wrong", "error");
                }
            }
        });
    });

    // Delete Amp
    $(document).on('click', '.delete-amp', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the AMP!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#2f198a",
            confirmButtonText: "Yes, delete it!",
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-amp/${id}`,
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
                                confirmButtonColor: "#2f198a"
                            });
                            fetchAmps();
                        } else {
                            Swal.fire({
                                title: "Error!",
                                text: response.message,
                                icon: "error",
                                confirmButtonColor: "#2f198a"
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

