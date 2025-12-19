@extends('layout.app')

@section('title', 'Size Master')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Sizes</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addSizeBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">
                New Size
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Size Name</th>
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
<div class="modal fade" id="sizeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="sizeForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="sizeModalLabel">Add Size</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="size_id">
                    <div class="form-group mb-3">
                        <label>Size Name</label>
                        <input type="text" name="size_name" id="size_name" class="form-control" placeholder="Enter size name">
                        <span class="text-danger small" id="size_name_error"></span>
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
    const savedId = localStorage.getItem('selectedSubAdminId');
    var table = $('.datanew').DataTable();

    fetchSizes();

    // Fetch Sizes
    function fetchSizes() {
        $.ajax({
            url: "/api/get-all-sizes",
            type: "GET",
            data: {
                selectedSubAdminId: savedId
            },
            headers: {
                "Authorization": "Bearer " + authToken
            },
            success: function (response) {
                if (response.status) {
                    let rows = [];
                    response.data.forEach(size => {
                        let createdAt = size.created_at ? size.created_at.split("T")[0] : 'N/A';

                        rows.push([
                            `<span>${size.size_name}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-size"
                                data-id="${size.id}"
                                data-name="${size.size_name}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-size" data-id="${size.id}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/delete.svg' }}">
                            </a>
                            `
                        ]);
                    });

                    table.clear().rows.add(rows).draw();
                } else {
                    table.clear().draw();
                    if (response.message) {
                        Swal.fire("Info", response.message, "info");
                    }
                }
            },
            error: function (xhr) {
                if (xhr.status === 403) {
                    Swal.fire("Unauthorized", "Only sub-admin can access Size.", "error");
                } else {
                    Swal.fire("Error", "Failed to load Sizes", "error");
                }
            }
        });
    }

    // Add Size
    $('#addSizeBtn').click(function () {
        $('#sizeForm')[0].reset();
        $('#size_id').val('');
        $('#size_name_error').text('');
        $('#sizeModalLabel').text('Add Size');
        $('#sizeModal').modal('show');
    });

    // Edit Size
    $(document).on('click', '.edit-size', function () {
        $('#size_id').val($(this).data('id'));
        $('#size_name').val($(this).data('name'));
        $('#size_name_error').text('');
        $('#sizeModalLabel').text('Edit Size');
        $('#sizeModal').modal('show');
    });

    // Save / Update Size
    $('#sizeForm').submit(function (e) {
        e.preventDefault();

        $('#size_name_error').text('');
        let sizeId = $('#size_id').val();

        let formData = new FormData(this);
        
        // Add selectedSubAdminId to formData if it exists
        if (savedId) {
            formData.append('selectedSubAdminId', savedId);
        }

        let apiUrl = sizeId ? `/api/update-size/${sizeId}` : `/api/add-size`;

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
                    $('#sizeModal').modal('hide');
                    fetchSizes();
                } else {
                    Swal.fire("Error!", response.message, "error");
                }
            },
            error: function (xhr) {
                if (xhr.status === 403) {
                    Swal.fire("Unauthorized", xhr.responseJSON.message || "Only sub-admin can perform this action.", "error");
                } else if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors.size_name) {
                        $('#size_name_error').text(errors.size_name[0]);
                    }
                } else {
                    Swal.fire("Error!", "Something went wrong", "error");
                }
            }
        });
    });

    // Delete Size
    $(document).on('click', '.delete-size', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the size!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#ff9f43",
            confirmButtonText: "Yes, delete it!",
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-size/${id}`,
                    type: "POST",
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    data: {
                        selectedSubAdminId: savedId
                    },
                    success: function (response) {
                        if (response.status) {
                            Swal.fire("Deleted!", response.message, "success");
                            fetchSizes();
                        } else {
                            Swal.fire("Error!", response.message, "error");
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 403) {
                            Swal.fire("Unauthorized", xhr.responseJSON.message || "Only sub-admin can delete Size.", "error");
                        } else {
                            Swal.fire("Error!", "Something went wrong", "error");
                        }
                    }
                });
            }
        });
    });

});
</script>
@endpush

