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
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1">
                New Size
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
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

<!-- Modal -->
<div class="modal fade" id="sizeModal">
    <div class="modal-dialog">
        <form id="sizeForm" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Size</h5>
            </div>
            <div class="modal-body">
                <input type="hidden" id="size_id">
                <label>Size Name</label>
                <input type="text" id="size_name" name="size_name" class="form-control">
                <span class="text-danger" id="size_name_error"></span>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('js')
<script>
$(document).ready(function () {

    var authToken = localStorage.getItem("authToken");
    const selectedSubAdminId = localStorage.getItem('selectedSubAdminId');

    var table = $('.datanew').DataTable();

    let url = "/api/get-all-sizes";
    if (selectedSubAdminId) url += `?selectedSubAdminId=${selectedSubAdminId}`;

    fetchSizes();

    function fetchSizes() {
        $.ajax({
            url: url,
            type: "GET",
            headers: { "Authorization": "Bearer " + authToken },
            success: function (response) {
                if (response.status) {
                    let rows = [];
                    response.data.forEach(item => {
                        let createdAt = item.created_at
                            ? item.created_at.split(' ')[0]
                            : 'N/A';

                        rows.push([
                            `<span>${item.size_name}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-size"
                                data-id="${item.id}"
                                data-name="${item.size_name}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-size"
                               data-id="${item.id}">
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
        let id = $('#size_id').val();

        let formData = new FormData(this);
        if (selectedSubAdminId) {
            formData.append("sub_admin_id", selectedSubAdminId);
        }

        let apiUrl = id
            ? `/api/update-size/${id}`
            : `/api/add-size`;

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
                    $('#sizeModal').modal('hide');
                    fetchSizes();
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors.size_name) {
                        $('#size_name_error').text(errors.size_name[0]);
                    }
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
            confirmButtonText: "Yes, delete it!",
            confirmButtonColor: "#ff9f43"
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-size/${id}`,
                    type: "POST",
                    headers: { "Authorization": "Bearer " + authToken },
                    success: function (response) {
                        Swal.fire("Deleted!", response.message, "success");
                        fetchSizes();
                    }
                });
            }
        });
    });

});
</script>
@endpush

