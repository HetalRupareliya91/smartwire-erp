@extends('layout.app')

@section('title', 'Lense Master')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Lenses</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addLenseBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">
                New Lense
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Lense Name</th>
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
<div class="modal fade" id="lenseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="lenseForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="lenseModalLabel">Add Lense</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="lense_id">
                    <div class="form-group mb-3">
                        <label>Lense Name</label>
                        <input type="text" name="lense_name" id="lense_name" class="form-control" placeholder="Enter lense name">
                        <span class="text-danger small" id="lense_name_error"></span>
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

    let url = "/api/get-all-lense";
    if (selectedSubAdminId) url += `?selectedSubAdminId=${selectedSubAdminId}`;

    fetchLenses();

    // Fetch Lenses
    function fetchLenses() {
        $.ajax({
            url: url,
            type: "GET",
            headers: {
                "Authorization": "Bearer " + authToken
            },
            success: function (response) {
                if (response.status) {
                    let rows = [];
                    response.data.forEach(lense => {
                        let createdAt = lense.created_at ? lense.created_at.split("T")[0] : 'N/A';

                        rows.push([
                            `<span>${lense.lense_name}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-lense"
                                data-id="${lense.id}"
                                data-name="${lense.lense_name}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-lense" data-id="${lense.id}">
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

    // Add Lense
    $('#addLenseBtn').click(function () {
        $('#lenseForm')[0].reset();
        $('#lense_id').val('');
        $('#lense_name_error').text('');
        $('#lenseModalLabel').text('Add Lense');
        $('#lenseModal').modal('show');
    });

    // Edit Lense
    $(document).on('click', '.edit-lense', function () {
        $('#lense_id').val($(this).data('id'));
        $('#lense_name').val($(this).data('name'));
        $('#lense_name_error').text('');
        $('#lenseModalLabel').text('Edit Lense');
        $('#lenseModal').modal('show');
    });

    // Save / Update Lense
    $('#lenseForm').submit(function (e) {
        e.preventDefault();

        $('#lense_name_error').text('');
        let lenseId = $('#lense_id').val();

        let formData = new FormData(this);
        if (selectedSubAdminId) {
            formData.append("sub_admin_id", selectedSubAdminId);
        }

        let apiUrl = lenseId ? `/api/update-lense/${lenseId}` : `/api/add-lense`;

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
                    $('#lenseModal').modal('hide');
                    fetchLenses();
                } else {
                    Swal.fire("Error!", response.message, "error");
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors.lense_name) {
                        $('#lense_name_error').text(errors.lense_name[0]);
                    }
                } else {
                    Swal.fire("Error!", "Something went wrong", "error");
                }
            }
        });
    });

    // Delete Lense
    $(document).on('click', '.delete-lense', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the lense!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#ff9f43",
            confirmButtonText: "Yes, delete it!",
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-lense/${id}`,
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
                            fetchLenses();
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

