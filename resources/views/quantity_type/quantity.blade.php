@extends('layout.app')

@section('title', 'Quantity Type')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Quantity</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addQuantityTypeBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">
                New Quantity Type
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Quantity Type Name</th>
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
<div class="modal fade" id="quantitytypeModal" tabindex="-1" aria-labelledby="qauntitytypeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="quantitytypeForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="qauntitytypeModalLabel">Add Quantity Type</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="quantity_type_id">
                    <div class="form-group mb-3">
                        <label>Quantity Type Name</label>
                        <input type="text" name="quantity_type" id="quantity_type" class="form-control" placeholder="Enter quantity type">
                        <span class="text-danger" id="quantity_type_error"></span>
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
$(document).ready(function() {

    var authToken = localStorage.getItem("authToken");
    var table = $('.datanew').DataTable();
    const selectedSubAdminId = localStorage.getItem('selectedSubAdminId');
    let url = "/api/get-all-quantity-types"; // GET API
    if (selectedSubAdminId) url += `?selectedSubAdminId=${selectedSubAdminId}`;
    // console.log(selectedSubAdminId);
    
    fetchQuantityTypes();

    // Fetch Quantity Types
    function fetchQuantityTypes() {
        $.ajax({
            url: url,
            type: "GET",
            dataType: "json",
            headers: {
                "Authorization": "Bearer " + authToken
            },
            success: function(response) {
                if (response.status) {
                    let rows = [];
                    response.data.forEach(qt => {
                        let createdAt = qt.created_at ? qt.created_at.split("T")[0] : "N/A";
                        rows.push([
                            `<span>${qt.quantity_type}</span>`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-quantity-type"
                                data-id="${qt.id}"
                                data-name="${qt.quantity_type}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}" alt="Edit">
                            </a>
                            <a href="javascript:void(0)" class="delete-quantity-type" data-id="${qt.id}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/delete.svg' }}" alt="Delete">
                            </a>
                            `
                        ]);
                    });

                    table.clear().rows.add(rows).draw();
                } else {
                    table.clear().draw();
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    }

    // Open Modal for Add
    $('#addQuantityTypeBtn').click(function() {
        $('#quantitytypeForm')[0].reset();
        $('#quantity_type_id').val('');
        $('#quantity_type_error').text('');
        $('#qauntitytypeModalLabel').text('Add Quantity Type');
        $('#quantitytypeModal').modal('show');
    });

    // Open Modal for Edit
    $(document).on('click', '.edit-quantity-type', function() {
        $('#quantity_type_id').val($(this).data('id'));
        $('#quantity_type').val($(this).data('name'));
         $('#quantity_type_error').text('');
        $('#qauntitytypeModalLabel').text('Edit Quantity Type');
        $('#quantitytypeModal').modal('show');
    });

    // Save or Update Quantity Type
    $('#quantitytypeForm').on('submit', function(e) {
        e.preventDefault();
        $('#quantity_type_error').text('');

        let id = $('#quantity_type_id').val();
        let formData = new FormData(this);
         if (selectedSubAdminId) {
            formData.append("sub_admin_id", selectedSubAdminId);
        }

        let apiUrl = id ? `/api/update-quantity-type/${id}` : "/api/add-quantity-type";
        let method = "POST";

        $.ajax({
            url: apiUrl,    
            type: method,
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                "Authorization": "Bearer " + authToken
            },
            success: function(response) {
                Swal.fire({
                    title: "Success!",
                    text: response.message,
                    icon: "success",
                    confirmButtonColor: "#ff9f43"
                });
                $('#quantitytypeModal').modal('hide');
                fetchQuantityTypes();
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        $('#' + key + '_error').text(value[0]);
                    });
                } else {
                    Swal.fire("Error!", "Something went wrong!", "error");
                }
            }
        });
    });

    // Delete Quantity Type
    $(document).on('click', '.delete-quantity-type', function() {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the quantity type!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#ff9f43",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Yes, delete it!"
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-quantity-type/${id}`,
                    type: "POST",
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    success: function(response) {
                        if (response.status) {
                            Swal.fire({
                                title: "Deleted!",
                                text: response.message,
                                icon: "success",
                                confirmButtonColor: "#ff9f43"
                            });
                            fetchQuantityTypes();
                        } else {
                            Swal.fire({
                                title: "Error!",
                                text: response.message,
                                icon: "error",
                                confirmButtonColor: "#ff9f43"
                            });
                        }
                    },
                    error: function(xhr) {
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