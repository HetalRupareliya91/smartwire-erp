@extends('layout.app')

@section('title', 'Surge Master')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Surges</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addSurgeBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1">
                New Surge
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Surge Name</th>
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
<div class="modal fade" id="surgeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="surgeForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="surgeModalLabel">Add Surge</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="surge_id">
                    <div class="form-group mb-3">
                        <label>Surge Name</label>
                        <input type="text" name="surge_name" id="surge_name"
                               class="form-control" placeholder="Enter surge name">
                        <span class="text-danger small" id="surge_name_error"></span>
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

    let url = "/api/get-all-surge";
    if (selectedSubAdminId) url += `?selectedSubAdminId=${selectedSubAdminId}`;

    fetchSurges();

    function fetchSurges() {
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
                            `<span>${item.surge_name}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-surge"
                                data-id="${item.id}"
                                data-name="${item.surge_name}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-surge" data-id="${item.id}">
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

    $('#addSurgeBtn').click(function () {
        $('#surgeForm')[0].reset();
        $('#surge_id').val('');
        $('#surge_name_error').text('');
        $('#surgeModalLabel').text('Add Surge');
        $('#surgeModal').modal('show');
    });

    $(document).on('click', '.edit-surge', function () {
        $('#surge_id').val($(this).data('id'));
        $('#surge_name').val($(this).data('name'));
        $('#surge_name_error').text('');
        $('#surgeModalLabel').text('Edit Surge');
        $('#surgeModal').modal('show');
    });

    $('#surgeForm').submit(function (e) {
        e.preventDefault();

        $('#surge_name_error').text('');
        let id = $('#surge_id').val();

        let formData = new FormData(this);
        if (selectedSubAdminId) {
            formData.append("sub_admin_id", selectedSubAdminId);
        }

        let apiUrl = id ? `/api/update-surge/${id}` : `/api/add-surge`;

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
                    $('#surgeModal').modal('hide');
                    fetchSurges();
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors.surge_name) {
                        $('#surge_name_error').text(errors.surge_name[0]);
                    }
                }
            }
        });
    });

    $(document).on('click', '.delete-surge', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the surge!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            confirmButtonColor: "#ff9f43"
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-surge/${id}`,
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
                            fetchSurges();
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
