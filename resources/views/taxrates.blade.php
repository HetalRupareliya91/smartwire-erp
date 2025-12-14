@extends('layout.app')

@section('title', 'Tax Rates')

@section('content')
    <style>
        #DataTables_Table_0_info {
            float: left;
        }
        @media screen and (max-width: 768px) {
            .table-top {
                flex-direction: row;
                margin-bottom: 0 !important;
            }
            .table-top .wordset {
                margin-top: 0 !important;
            }
            .dataTables_length {
                margin-left: .8rem !important;
                margin-bottom: 1rem !important;
            }
            .dataTables_filter {
                text-align: left !important;
            }
           
            .form-group {
                margin-bottom: 15px !important
            }
        }
    </style>
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Tax Rates</h4>
                
            </div>
            <div class="page-btn">
                @if (app('hasPermission')(15, 'add'))
                <a class="btn btn-added" data-bs-toggle="modal" data-bs-target="#addpayment"><img
                        src="{{env('ImagePath').'admin/assets/img/icons/plus.svg'}}" alt="img" class="me-1">New Tax Rates</a>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table  datanew">
                        <thead>
                            <tr>

                                <th>Tax name</th>
                                <th>Tax (%)</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>


                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>


    <div class="modal fade" id="addpayment" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add TAX </h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label>Tax Name<span class="manitory">*</span></label>
                                <input type="text">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label>Tax Rate(%)<span class="manitory">*</span></label>
                                <input type="text">
                                <small id="taxRateError" class="text-danger d-none">Tax rate cannot be negative.</small>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-0">
                                <label>Status</label>
                                <select class="select">
                                    <option value="active"> Active</option>
                                    <option value="inactive"> DeActive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-submit btn-submit-add">Confirm</button>
                    <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editpayment" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Tax</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label>Tax Name<span class="manitory">*</span></label>
                                <input type="text">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label>Tax Rate(%)<span class="manitory">*</span></label>
                                <input type="text">
                                <small id="taxRateError1" class="text-danger d-none">Tax rate cannot be negative.</small>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-0">
                                <label>Status</label>
                                <select class="select">
                                    <option value="active"> Active</option>
                                    <option value="inactive"> DeActive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-submit btn-submit-edit">Update</button>
                    <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('js')
    <script>
        $(document).ready(function () {
            var authToken = localStorage.getItem("authToken");
             const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
            let url = "{{ route('tax-rates.index') }}";
                if (selectedSubAdminId) {
                    url += "?selectedSubAdminId=" + selectedSubAdminId;
                }
            var table = $("table.datanew").DataTable({ // Initialize DataTable
                searching: true,
                paging: true,
                ordering: true,
                destroy: true // Allow reinitialization
            });
            loadTaxRates(); // Load tax rates when page loads

            function loadTaxRates() {
                $.ajax({
                    url: url,
                    type: "GET",
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    success: function (response) {
                        let tableRows = "";
                        response.taxRates.forEach(function (tax) {
                            let statusBadge = tax.status === "active" ?
                                '<span class="badge bg-success">Active</span>' :
                                '<span class="badge bg-danger">DeActive</span>';

                            tableRows += `
                                    <tr>
                                        <td>${tax.tax_name}</td>
                                        <td>${tax.tax_rate}%</td>
                                        <td>${statusBadge}</td>
                                        <td class="text-end">
                                            @if (app('hasPermission')(15, 'edit'))
                                            <a href="javascript:void(0);" class="edit-tax" data-id="${tax.id}" data-bs-toggle="modal" data-bs-target="#editpayment">
                                                <img src="{{env('ImagePath').'admin/assets/img/icons/edit.svg'}}" alt="Edit">
                                            </a>
                                            @endif
                                            @if (app('hasPermission')(15, 'delete'))
                                            <a href="javascript:void(0);" class="delete-tax mx-3" data-id="${tax.id}">
                                                <img src="{{env('ImagePath').'admin/assets/img/icons/delete.svg'}}" alt="Delete">
                                            </a>
                                            @endif
                                        </td>
                                    </tr>`;
                        });

                        table.destroy();
                        $("table tbody").html(tableRows);
                        table = $("table.datanew").DataTable({
                            searching: true,
                            paging: true,
                            ordering: true
                        });
                    }
                });
            }

            function clearErrors() {
                $(".error-text").remove();
                $("input, select").removeClass("is-invalid");
            }

            function validateForm(modal) {
                clearErrors();
                let isValid = true;

                $(modal).find("input, select").each(function () {
                    let value = $(this).val().trim();
                    let label = $(this).prev("label").text().replace("*", "").trim();

                    if (value === "") {
                        $(this).addClass("is-invalid");
                        $(this).after(`<small class="text-danger error-text">${label} is required.</small>`);
                        isValid = false;
                    }
                });

                return isValid;
            }

            function resetForm(modal) {
                $(modal).find("input[type='text']").val(""); // Clear text inputs
                $(modal).find("select").val("active"); // Reset status to default
                clearErrors(); // Remove error messages
            }

            $(".btn-submit-add").on("click", function () {
                if (!validateForm("#addpayment")) return;

                let taxName = $("#addpayment input[type='text']").eq(0).val();
                let taxRate = $("#addpayment input[type='text']").eq(1).val();
                let taxStatus = $("#addpayment select").val();
                if (taxRate < 0) {
                    $("#taxRateError").removeClass("d-none"); // show error
                    $(this).val(0); // reset to 0
                    return false;
                } else {
                    $("#taxRateError").addClass("d-none"); // hide error
                }
                const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
                $.ajax({
                    url: "{{ route('tax-rates.store') }}",
                    type: "POST",
                    data: {
                        name: taxName,
                        rate: taxRate,
                        status: taxStatus,
                        selectedSubAdminId: selectedSubAdminId,
                        _token: "{{ csrf_token() }}"
                    },
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    success: function (response) {
                        $("#addpayment").modal("hide");
                        resetForm("#addpayment"); // Reset form after success
                        // Swal.fire("Success", response.message, "success");
                        Swal.fire({
                            title: "Success!",
                            text: response.message,
                            icon: "success",
                            confirmButtonText: "OK",
                            confirmButtonColor: "#ff9f43",
                        }).then(() => {
                            // window.location.reload();
                        });
                        loadTaxRates();
                    }
                });
            });

            $(document).on("click", ".edit-tax", function () {
                let taxId = $(this).data("id");
                $.ajax({
                    url: `/api/tax-rates/${taxId}`,
                    type: "GET",
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    success: function (response) {
                        console.log(response.taxRate.status);

                        $("#editpayment input[type='text']").eq(0).val(response.taxRate.tax_name);
                        $("#editpayment input[type='text']").eq(1).val(parseInt(response.taxRate.tax_rate));
                        $("#editpayment select").val(response.taxRate.status.toLowerCase()).trigger("change");
                        $("#editpayment").data("id", taxId);
                    }
                });
            });

            $(".btn-submit-edit").on("click", function () {
                if (!validateForm("#editpayment")) return;

                let taxId = $("#editpayment").data("id");
                let taxName = $("#editpayment input[type='text']").eq(0).val();
                let taxRate = $("#editpayment input[type='text']").eq(1).val();
                let taxStatus = $("#editpayment select").val();

                if (taxRate < 0) {
                    $("#taxRateError1").removeClass("d-none"); // show error
                    $(this).val(0); // reset to 0
                    return false;
                } else {
                    $("#taxRateError1").addClass("d-none"); // hide error
                }

                $.ajax({
                    url: `/api/tax-rates/update/${taxId}`,
                    type: "POST",
                    data: {
                        name: taxName,
                        rate: taxRate,
                        status: taxStatus,
                        _token: "{{ csrf_token() }}"
                    },
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    success: function (response) {
                        $("#editpayment").modal("hide");
                        // Swal.fire("Success", response.message, "success");
                        Swal.fire({
                            title: "Success!",
                            text: response.message,
                            icon: "success",
                            confirmButtonText: "OK",
                            confirmButtonColor: "#ff9f43",
                        }).then(() => {
                            // window.location.href = "/vendor";
                        });
                        loadTaxRates();
                    }
                });
            });

            $(document).on("click", ".delete-tax", function () {
                let taxId = $(this).data("id");

                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#ff9f43", // Orange
                    cancelButtonColor: "#6c757d",  // Gray
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/api/tax-rates/delete/${taxId}`,
                            type: "POST", // or "DELETE" if your Laravel route uses Route::delete
                            data: {
                                _token: "{{ csrf_token() }}",
                            },
                            headers: {
                                "Authorization": "Bearer " + authToken
                            },
                            success: function (response) {
                                Swal.fire({
                                    title: "Deleted!",
                                    text: response.message,
                                    icon: "success",
                                    confirmButtonColor: "#ff9f43",
                                    confirmButtonText: "OK"
                                });
                                loadTaxRates();
                            },
                            error: function (xhr) {
                                let msg = xhr.responseJSON?.error || xhr.responseJSON?.message || "An error occurred.";
                                Swal.fire({
                                    title: "Error!",
                                    text: msg,
                                    icon: "error",
                                    confirmButtonColor: "#d33",
                                    confirmButtonText: "OK"
                                });
                            }
                        });
                    }
                });
            });

            // Reset form when modal is closed
            $("#addpayment, #editpayment").on("hidden.bs.modal", function () {
                resetForm(this);
            });

        });
    </script>
@endpush