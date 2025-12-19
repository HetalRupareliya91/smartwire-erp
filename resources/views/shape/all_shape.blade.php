@extends('layout.app')

@section('title', 'Shape Master')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Shapes</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addShapeBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">
                New Shape
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Shape Name</th>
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
<div class="modal fade" id="shapeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="shapeForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="shapeModalLabel">Add Shape</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="shape_id">
                    <div class="form-group mb-3">
                        <label>Shape Name</label>
                        <input type="text" name="shape_name" id="shape_name" class="form-control" placeholder="Enter shape name">
                        <span class="text-danger small" id="shape_name_error"></span>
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

    let url = "/api/get-all-shape";
    if (selectedSubAdminId) url += `?selectedSubAdminId=${selectedSubAdminId}`;

    fetchShapes();

    // Fetch Shapes
    function fetchShapes() {
        $.ajax({
            url: url,
            type: "GET",
            headers: {
                "Authorization": "Bearer " + authToken
            },
            success: function (response) {
                if (response.status) {
                    let rows = [];
                    response.data.forEach(shape => {
                        let createdAt = shape.created_at ? shape.created_at.split("T")[0] : 'N/A';

                        rows.push([
                            `<span>${shape.shape_name}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-shape"
                                data-id="${shape.id}"
                                data-name="${shape.shape_name}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-shape" data-id="${shape.id}">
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

    // Add Shape
    $('#addShapeBtn').click(function () {
        $('#shapeForm')[0].reset();
        $('#shape_id').val('');
        $('#shape_name_error').text('');
        $('#shapeModalLabel').text('Add Shape');
        $('#shapeModal').modal('show');
    });

    // Edit Shape
    $(document).on('click', '.edit-shape', function () {
        $('#shape_id').val($(this).data('id'));
        $('#shape_name').val($(this).data('name'));
        $('#shape_name_error').text('');
        $('#shapeModalLabel').text('Edit Shape');
        $('#shapeModal').modal('show');
    });

    // Save / Update Shape
    $('#shapeForm').submit(function (e) {
        e.preventDefault();

        $('#shape_name_error').text('');
        let shapeId = $('#shape_id').val();

        let formData = new FormData(this);
        if (selectedSubAdminId) {
            formData.append("sub_admin_id", selectedSubAdminId);
        }

        let apiUrl = shapeId ? `/api/update-shape/${shapeId}` : `/api/add-shape`;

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
                    $('#shapeModal').modal('hide');
                    fetchShapes();
                } else {
                    Swal.fire("Error!", response.message, "error");
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors.shape_name) {
                        $('#shape_name_error').text(errors.shape_name[0]);
                    }
                } else {
                    Swal.fire("Error!", "Something went wrong", "error");
                }
            }
        });
    });

    // Delete Shape
    $(document).on('click', '.delete-shape', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the shape!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#2f198a",
            confirmButtonText: "Yes, delete it!",
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-shape/${id}`,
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
                            fetchShapes();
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
