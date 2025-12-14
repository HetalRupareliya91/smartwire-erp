@extends('layout.app')

@section('title', 'Customer List')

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
                <h4>Customer List</h4>

            </div>
            <div class="page-btn">
                <a href="{{ route('customer.add') }}" class="btn btn-added btn-sm">
                    <img src="admin/assets/img/icons/plus.svg" alt="img"> New Customer
                </a>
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

                                <th>Customer Name</th>
                                <th>Phone</th>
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
        $(document).ready(function () {
            var authToken = localStorage.getItem("authToken");

            fetchCustomers(); // Call function on page load

            function fetchCustomers() {
                $.ajax({
                    url: "/api/getAllCustomer",
                    type: "GET",
                    dataType: "json",
                    beforeSend: function () {
                        $(".datanew tbody").html('<tr><td colspan="8" class="text-center">Loading...</td></tr>');
                    },
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function (response) {
                        if (response.status) {
                            let customers = response.data;
                            let tableBody = "";


                            $.each(customers, function (index, customer) {
                                console.log(customer.country);
                                tableBody += `
                                    <tr>

                                        
                                        <td class="productimgname">
                                            <a
                                                href="/customer-view/${customer.id}"
                                                style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: inherit;"
                                            >
                                                <p class="product-img mb-0" style="margin: 0;">
                                                <img
                                                    src="${customer.profile_image ? '/storage/' + customer.profile_image : 'admin/assets/img/customer/customer5.jpg'}"
                                                    alt="Product"
                                                    style="width: 50px; height: auto;"
                                                >
                                                </p>
                                                <p style="margin: 0;">${customer.name}</p>
                                            </a>
                                            </td>

                                        <td>${customer.phone || 'N/A'}</td>
                                        <td>${customer.email || 'N/A'}</td>
                                        <td>${customer.country || 'N/A'}</td>
                                        <td>${customer.city || 'N/A'}</td>
                                        <td>
                                            <a class="me-3" href="/customer-view/${customer.id}">
                                                <img src="admin/assets/img/icons/eye.svg" alt="img">
                                            </a>
                                            <a class="me-3" href="/edit-customer/${customer.id}">
                                                <img src="admin/assets/img/icons/edit.svg" alt="Edit">
                                            </a>
                                            <a class="me-3 confirm-text delete-btn" href="javascript:void(0);" data-id="${customer.id}">
                                                <img src="admin/assets/img/icons/delete.svg" alt="Delete">
                                            </a>
                                        </td>
                                    </tr>
                                `;
                            });

                            // Destroy existing DataTable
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
                                    searchPlaceholder: " ",
                                    search: "Search:",
                                    emptyTable: "No customer found.",
                                    zeroRecords: "No customer record found.",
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
                            $(".datanew tbody").html('<tr><td colspan="8" class="text-center">No customers found.</td></tr>');
                        }
                    },
                    error: function () {
                        $(".datanew tbody").html('<tr><td colspan="8" class="text-center text-danger">Error loading data.</td></tr>');
                    },
                });
            }

            // Handle Delete
            $(document).on("click", ".delete-btn", function () {
                let customerId = $(this).data("id");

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
                            url: `/api/deleteCustomer/${customerId}`,
                            type: "POST",
                            headers: {
                                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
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
                                fetchCustomers(); // Refresh the table after deletion
                            },
                            error: function (xhr) {
                                let errorMessage = "Failed to delete customer.";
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

        });
    </script>
@endpush