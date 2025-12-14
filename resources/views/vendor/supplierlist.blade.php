@extends('layout.app')

@section('title', 'Vendor List')

@section('content')

    <style>
        #DataTables_Table_0_info {
            float: left;
        }
        .table-scroll-top {
            display: none;
        }

        .table-scroll-top {
            overflow-x: auto;
            overflow-y: hidden;
            height: 20px;
            width: 100%;
            margin-bottom: 5px;
        }

        .table-scroll-top div {
            height: 1px;
        }
        @media screen and (max-width: 767px) {
            .table-scroll-top {
                display: block;
            }
            div#DataTables_Table_0_filter {
                margin-top: 10px !important;
            }
            .table-top {
                flex-direction: row;
                margin-bottom: 0 !important;
            }
            .table-top .wordset {
                margin-top: 0 !important;
            }
            .dataTables_length {
                margin-left: .8rem !important;
                margin-bottom: .1rem !important;
            }
            .dataTables_filter {
                text-align: left !important;
            }
        }
    </style>
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>All Vendors</h4>
            </div>
            <div class="page-btn">
                @if (app('hasPermission')(10, 'add'))
                <a href="{{ route('vendor.add') }}" class="btn btn-added btn-sm">
                    <img src="{{ env('ImagePath').'admin/assets/img/icons/plus.svg' }}" alt="img">Add Vendor
                </a>
                @endif
            </div>

        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-scroll-top">
                    <div></div>
                </div>
                <div class="table-responsive">
                    <table class="table datanew">
                        <thead>
                            <tr>

                                <th>Vendor Name</th>
                                <th>Phone</th>
                                <th>GST Number</th>
                                <th>PAN Number</th>
                                <th>Email</th>
                                <th>Country</th>
                                <th>City</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data will be loaded dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('js')
<script>
    const userRole = "{{ auth()->user()->role }}";
</script>

    <script>
        $(document).ready(function () {
            var authToken = localStorage.getItem("authToken");

            const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");

            fetchSuppliers(); // Call function on page load

            function fetchSuppliers() {
                $.ajax({
                    url: "/api/getAllSupplier",
                    type: "GET",
                    data: { selectedSubAdminId: selectedSubAdminId },
                    dataType: "json",
                    beforeSend: function () {
                        $(".datanew tbody").html('<tr><td colspan="7" class="text-center">Loading...</td></tr>');
                    },
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function (response) {
                        if (response.status) {
                            let suppliers = response.data;
                            let tableBody = "";

                            $.each(suppliers, function (index, supplier) {
                                let profileImage = supplier.profile_image ?
                                    '{{ env('ImagePath').'/storage/' }}' + supplier.profile_image :
                                    '{{ env('ImagePath').'admin/assets/img/customer/customer5.jpg' }}';

                                        let deleteBtn = '';
                                if (
                                    userRole !== 'sales-manager' &&
                                    userRole !== 'purchase-manager' &&
                                    userRole !== 'inventory-manager'
                                ) {
                                    @if (app('hasPermission')(10, 'delete'))
                                    deleteBtn = `
                                        <a class="me-3 delete-btn" href="javascript:void(0);" data-id="${supplier.id}">
                                            <img src="{{ env('ImagePath').'admin/assets/img/icons/delete.svg' }}" alt="Delete">
                                        </a>`;
                                    @endif
                                }
                                tableBody += `
                                        <tr>

                                        <td class="productimgname">
                                                <a href="/vendor-view/${supplier.id}" class="product-img" style="display: inline-block;">
                                                    <img src="${profileImage}" alt="Supplier Image" style="width: 50px; height: auto;">
                                                </a>
                                                <a href="/vendor-view/${supplier.id}" style="text-decoration: none; color: inherit;">
                                                    ${supplier.name}
                                                </a>
                                            </td>

                                            <td>${supplier.phone || 'N/A'}</td>
                                            <td>${supplier.gst_number || 'N/A'}</td>
                                            <td>${supplier.pan_number || 'N/A'}</td>
                                            <td>${supplier.email || 'N/A'}</td>
                                            <td>${supplier.country || 'N/A'}</td>
                                            <td>${supplier.city || 'N/A'}</td>
                                            <td>
                                                @if (app('hasPermission')(10, 'view'))
                                            <a class="me-3" href="/vendor-view/${supplier.id}">
                                                <img src="{{ env('ImagePath').'admin/assets/img/icons/eye.svg' }}" alt="img">

                                            </a>
                                            @endif
                                            @if (app('hasPermission')(10, 'edit'))
                                                <a class="me-3" href="/edit-vendor/${supplier.id}">
                                                    <img src="{{ env('ImagePath').'admin/assets/img/icons/edit.svg' }}" alt="Edit">
                                                </a>
                                            @endif
                                                ${deleteBtn}
                                            </td>
                                        </tr>
                                    `;
                            });

                            // Destroy existing DataTable before appending new data
                            if ($.fn.DataTable.isDataTable(".datanew")) {
                                $(".datanew").DataTable().clear().destroy();
                            }

                            // Append new data
                            $(".datanew tbody").html(tableBody);

                            // Reinitialize DataTable
                            $(".datanew").DataTable({
                                responsive: true,
                                autoWidth: false,
                                pageLength: 10,
                                ordering: false,
                                searching: true,
                                paging: true,
                                destroy: true,
                                language: {
                                    searchPlaceholder: "",
                                    search: "Search:",
                                    emptyTable: "No vendor found.",
                                    zeroRecords: "No vendor record found.",
                                },
                            }).draw();

                            // Sync top scrollbar
                            const topScroll = document.querySelector('.table-scroll-top');
                            const tableResponsive = document.querySelector('.table-responsive');
                            const tableElement = document.querySelector('.datanew');

                            if (topScroll && tableResponsive && tableElement) {
                                const topInnerDiv = topScroll.querySelector('div');
                                topInnerDiv.style.width = tableElement.scrollWidth + 'px';

                                topScroll.onscroll = () => {
                                    tableResponsive.scrollLeft = topScroll.scrollLeft;
                                };
                                tableResponsive.onscroll = () => {
                                    topScroll.scrollLeft = tableResponsive.scrollLeft;
                                };
                            }

                        } else {
                            $(".datanew tbody").html('<tr><td colspan="7" class="text-center">No suppliers found.</td></tr>');
                        }
                    },
                    error: function () {
                        $(".datanew tbody").html('<tr><td colspan="7" class="text-center text-danger">Error loading data.</td></tr>');
                    },
                });
            }

            // Handle Delete
            $(document).on("click", ".delete-btn", function () {
                let supplierId = $(this).data("id");

                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    confirmButtonColor: "#ff9f43", // Confirm button color (orange)
                    cancelButtonColor: "#6c757d", // Cancel button color (gray)
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/api/deleteSupplier/${supplierId}`,
                            type: "POST", // Use DELETE method if API supports it
                            headers: {
                                "Authorization": "Bearer " + authToken,
                            },
                            success: function (response) {
                                // Swal.fire("Deleted!", response.message, "success");
                                Swal.fire({
                                    title: "Deleted!",
                                    text: response.message,
                                    icon: "success",
                                    confirmButtonColor: "#ff9f43", // Custom OK button color
                                    confirmButtonText: "OK"
                                });
                                fetchSuppliers(); // Refresh the table after deletion
                            },
                            error: function (xhr) {
                                let errorMessage = "Failed to delete supplier.";
                                if (xhr.responseJSON && xhr.responseJSON.error) {
                                    errorMessage = xhr.responseJSON.error;
                                }
                                Swal.fire({
                                    title: "Error!",
                                    text: errorMessage,
                                    icon: "error",
                                    confirmButtonColor: "#ff9f43", // custom orange color
                                    confirmButtonText: "OK"
                                });
                            },
                        });
                    }
                });
            });

            // Select/Deselect All Checkboxes
            $(document).on("change", "#select-all", function () {
                let isChecked = $(this).prop("checked");
                $(".datanew tbody input[type='checkbox']").prop("checked", isChecked);
            });

        });
    </script>
@endpush