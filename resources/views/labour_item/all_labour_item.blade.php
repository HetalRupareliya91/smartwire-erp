@extends('layout.app')

@section('title', 'Labour Items')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Labour Items</h4>
        </div>
        <div class="page-btn">
            <button class="btn btn-sm btn-added" id="addLabourItemBtn">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">
                New Labour Item
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Price</th>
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
<div class="modal fade" id="labourItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="labourItemForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="labourItemModalLabel">Add Labour Item</h5>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="labour_item_id">

                    <div class="form-group mb-3">
                        <label>Item Name</label>
                        <input type="text" name="item_name" id="item_name" class="form-control" placeholder="Enter item name">
                        <span class="text-danger" id="item_name_error"></span>
                    </div>

                    <div class="form-group mb-3">
                        <label>Price</label>
                        <input type="number" name="price" id="price" class="form-control" placeholder="Enter price">
                        <span class="text-danger" id="price_error"></span>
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
    let url = "/api/get-all-labour-items";
    if (selectedSubAdminId) url += `?selectedSubAdminId=${selectedSubAdminId}`;

    fetchLabourItems();

    // Fetch Labour Items
    function fetchLabourItems() {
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
                    response.data.forEach(item => {
                        let createdAt = item.created_at ? item.created_at.split("T")[0] : "N/A";
                        rows.push([
                            `<span>${item.item_name}</span>`,
                            `₹ ${parseFloat(item.price).toFixed(2)}`,
                            createdAt,
                            `
                            <a href="javascript:void(0)" class="me-2 edit-labour-item"
                                data-id="${item.id}"
                                data-name="${item.item_name}"
                                data-price="${item.price}">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit.svg' }}">
                            </a>
                            <a href="javascript:void(0)" class="delete-labour-item" data-id="${item.id}">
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

    // Add
    $('#addLabourItemBtn').click(function() {
        $('#labourItemForm')[0].reset();
        $('#labour_item_id').val('');
        $('#item_name_error').text('');
        $('#price_error').text('');
        $('#labourItemModalLabel').text('Add Labour Item');
        $('#labourItemModal').modal('show');
    });

    // Edit
    $(document).on('click', '.edit-labour-item', function() {
        $('#labour_item_id').val($(this).data('id'));
        $('#item_name').val($(this).data('name'));
        $('#price').val($(this).data('price'));
        $('#item_name_error').text('');
        $('#price_error').text('');
        $('#labourItemModalLabel').text('Edit Labour Item');
        $('#labourItemModal').modal('show');
    });

    // Save
    $('#labourItemForm').on('submit', function(e) {
        e.preventDefault();
        $('#item_name_error').text('');
        $('#price_error').text('');

        let id = $('#labour_item_id').val();
        let formData = new FormData(this);

        if (selectedSubAdminId) {
            formData.append("sub_admin_id", selectedSubAdminId);
        }

        let apiUrl = id ? `/api/update-labour-item/${id}` : "/api/add-labour-item";

        $.ajax({
            url: apiUrl,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                "Authorization": "Bearer " + authToken
            },
            success: function(response) {
                Swal.fire("Success!", response.message, "success");
                $('#labourItemModal').modal('hide');
                fetchLabourItems();
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors.item_name) $('#item_name_error').text(errors.item_name[0]);
                    if (errors.price) $('#price_error').text(errors.price[0]);
                }
            }
        });
    });

    // Delete
    $(document).on('click', '.delete-labour-item', function() {
        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "This will permanently delete the labour item!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            confirmButtonColor: "#ff9f43"
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/delete-labour-item/${id}`,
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
                            fetchLabourItems();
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
