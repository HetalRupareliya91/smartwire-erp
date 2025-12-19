@extends('layout.app')

@section('title', 'CCT Master')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All CCT</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addTempBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1">
                New CCT
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>CCT Name</th>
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
<div class="modal fade" id="tempModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="tempForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="tempModalLabel">Add CCT</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="temp_id">
                    <div class="form-group mb-3">
                        <label>CCT Name</label>
                        <input type="text" name="temparature_name" id="temparature_name"
                               class="form-control" placeholder="Enter CCT">
                        <span class="text-danger small" id="temp_error"></span>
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

    let url = "/api/get-all-temperature";
    if (selectedSubAdminId) url += `?selectedSubAdminId=${selectedSubAdminId}`;

    fetchTemps();

    function fetchTemps() {
        $.ajax({
            url: url,
            type: "GET",
            headers: { "Authorization": "Bearer " + authToken },
            success: function (res) {
                let rows = [];
                if (res.status) {
                    res.data.forEach(item => {
                        rows.push([
                            item.temparature_name,
                            item.created_at.split('T')[0],
                            `
                            <a href="javascript:void(0)" class="me-2 edit-temp"
                               data-id="${item.id}"
                               data-name="${item.temparature_name}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-temp" data-id="${item.id}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/delete.svg' }}">
                            </a>`
                        ]);
                    });
                }
                table.clear().rows.add(rows).draw();
            }
        });
    }

    $('#addTempBtn').click(function () {
        $('#tempForm')[0].reset();
        $('#temp_id').val('');
        $('#temp_error').text('');
        $('#tempModal').modal('show');
    });

    $(document).on('click', '.edit-temp', function () {
        $('#temp_id').val($(this).data('id'));
        $('#temparature_name').val($(this).data('name'));
        $('#temp_error').text('');
        $('#tempModal').modal('show');
    });

    $('#tempForm').submit(function (e) {
        e.preventDefault();

        let id = $('#temp_id').val();
        let formData = new FormData(this);

        if (selectedSubAdminId) {
            formData.append('sub_admin_id', selectedSubAdminId);
        }

        let apiUrl = id ? `/api/update-temperature/${id}` : `/api/add-temperature`;

        $.ajax({
            url: apiUrl,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: { "Authorization": "Bearer " + authToken },
            success: function (res) {
                Swal.fire("Success!", res.message, "success");
                $('#tempModal').modal('hide');
                fetchTemps();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    $('#temp_error').text(xhr.responseJSON.errors.temparature_name[0]);
                }
            }
        });
    });

    $(document).on('click', '.delete-temp', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            confirmButtonColor: "#2f198a"
        }).then(res => {
            if (res.isConfirmed) {
                $.ajax({
                    url: `/api/delete-temperature/${id}`,
                    type: "POST",
                    headers: { "Authorization": "Bearer " + authToken },
                    success: function (res) {
                        if (res.status) {
                            Swal.fire({
                                title: "Deleted!",
                                text: res.message,
                                icon: "success",
                                confirmButtonColor: "#2f198a"
                            });
                            fetchTemps();
                        } else {
                            Swal.fire({
                                title: "Error!",
                                text: res.message,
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
