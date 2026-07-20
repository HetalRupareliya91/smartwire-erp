@extends('layout.app')

@section('title', 'Branch List')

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

        @media (min-width: 769px) {
            table.datanew thead th,
            table.datanew tbody td {
                display: table-cell !important;
            }
            /* Hide the Details toggle column on desktop */
            table.datanew thead th.details-column,
            table.datanew tbody td.details-col {
                display: none !important;
            }
        }

        @media screen and (max-width: 768px) {
            .table-scroll-top {
                display: none !important;
            }

            .table-responsive {
                overflow-x: hidden !important;
            }

            table.datanew thead th:nth-child(n+3):not(.details-column),
            table.datanew tbody td:nth-child(n+3):not(.details-col) {
                display: none !important;
            }

            table.datanew tbody td:first-child {
                width: 100% !important;
            }

            table.datanew thead th.details-column,
            table.datanew tbody td.details-col {
                display: table-cell !important;
                text-align: center;
                vertical-align: top !important;
                padding-top: 15px !important;
                width: 50px !important;
                min-width: 50px !important;
            }

            .toggle-details i {
                font-size: 18px;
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

            div.dataTables_wrapper div.dataTables_length {
                text-align: left;
                margin-top: 15px;
                margin-bottom: 10px;
            }

            div.dataTables_wrapper div.dataTables_length label {
                display: flex !important;
                align-items: center;
                gap: 5px;
                white-space: nowrap;
                font-size: 13px;
            }

            div.dataTables_wrapper div.dataTables_length select {
                width: auto !important;
                display: inline-block !important;
                padding: 4px 8px;
            }

            .dataTables_filter {
                text-align: left !important;
            }
        }
    </style>
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>All Branches</h4>

            </div>
            <div class="page-btn">
                <a href="{{ route('subbranch.add') }}" class="btn btn-added btn-sm">
                    <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" alt="img">
                    New Branch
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
                                <th>Branch Name</th>
                                <th class="details-column">Details</th>
                                <th>Branch Role</th>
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
        $(document).ready(function() {
            var authToken = localStorage.getItem("authToken");
            const imagePath = "{{ env('ImagePath') }}";
            fetchCustomers(); // Call function on page load

            function fetchCustomers() {
                $.ajax({
                    url: "/api/getAllSubbranch",
                    type: "GET",
                    dataType: "json",
                    beforeSend: function() {
                        $(".datanew tbody").html(
                            '<tr><td colspan="8" class="text-center">Loading...</td></tr>');
                    },
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        if (response.status && response.data.length > 0) {
                            let customers = response.data;
                            let tableBody = "";

                            function capitalizeFirstLetter(str) {
                                if (!str) return 'N/A';
                                return str.charAt(0).toUpperCase() + str.slice(1);
                            }

                            $.each(customers, function(index, customer) {
                                let collapseId = `details-${customer.id}`;
                                let role = capitalizeFirstLetter(customer.role) || 'N/A';
                                let phone = customer.phone || 'N/A';
                                let email = customer.email || 'N/A';
                                let country = capitalizeFirstLetter(customer.user_detail?.country) || 'N/A';
                                let city = capitalizeFirstLetter(customer.user_detail?.city) || 'N/A';
                                let actions = `
                                    <a class="me-3" href="/view-subbranch/${customer.id}">
                                        <img src="{{ env('ImagePath') }}admin/assets/img/icons/eye.svg" alt="View">
                                    </a>
                                    <a class="me-3" href="/edit-subbranch/${customer.id}">
                                        <img src="{{ env('ImagePath') }}admin/assets/img/icons/edit.svg" alt="Edit">
                                    </a>
                                    <a class="me-3 confirm-text delete-btn" href="javascript:void(0);" data-id="${customer.id}">
                                        <img src="{{ env('ImagePath') }}admin/assets/img/icons/delete.svg" alt="Delete">
                                    </a>
                                `;
                                let mobileDetails = `
                                    <div class="collapse d-md-none mt-2" id="${collapseId}">
                                        <div class="card-body p-2" style="background-color: transparent;">
                                            <p class="mb-1"><strong>Branch Role:</strong> ${role}</p>
                                            <p class="mb-1"><strong>Phone:</strong> ${phone}</p>
                                            <p class="mb-1"><strong>Email:</strong> ${email}</p>
                                            <p class="mb-1"><strong>Country:</strong> ${country}</p>
                                            <p class="mb-1"><strong>City:</strong> ${city}</p>
                                            <div class="mt-2">
                                                ${actions}
                                            </div>
                                        </div>
                                    </div>
                                `;

                                tableBody += `
        <tr>
            <td>
                <div style="display: flex; align-items: center;">
                    <a href="/view-subbranch/${customer.id}" class="product-img mb-1">
                        <img src="${customer.profile_image ? imagePath + '/storage/' + customer.profile_image : imagePath + 'admin/assets/img/customer/customer5.jpg'}"
                            alt="Product"
                            style="width: 50px; height: auto;"
                        >
                    </a>
                    <a href="/view-subbranch/${customer.id}" style="color: #1b2850; font-weight: 500; text-align: left; margin-left: 8px; word-wrap: break-word; word-break: break-word; white-space: normal; max-width: 250px; display: inline-block; text-decoration: none;">
                        ${capitalizeFirstLetter(customer.name)}
                    </a>
                </div>
                ${mobileDetails}
            </td>
            <td class="details-col">
                <a href="#${collapseId}" class="toggle-details d-md-none" data-bs-toggle="collapse">
                    <i class="fas fa-plus-circle" style="color:#2f198a;"></i>
                </a>
            </td>
            <td>${role}</td>
            <td>${phone}</td>
            <td>${email}</td>
            <td>${country}</td>
            <td>${city}</td>
            <td>
                ${actions}
            </td>
        </tr>
    `;
                            });


                            // Destroy existing DataTable if exists
                            if ($.fn.DataTable.isDataTable(".datanew")) {
                                $(".datanew").DataTable().clear().destroy();
                            }

                            // Append new rows
                            $(".datanew tbody").html(tableBody);

                            // Reinitialize DataTable
                            $(".datanew").DataTable({
                                responsive: false,
                                autoWidth: false,
                                pageLength: 10,
                                ordering: false,
                                searching: true,
                                paging: true,
                                destroy: true,
                                dom: '<"top"f>rt<"bottom d-flex flex-column flex-md-row justify-content-between align-items-center mt-3"lp><"clear">',
                                language: {
                                    searchPlaceholder: " ",
                                    search: "Search:",
                                    emptyTable: "No branch found.",
                                    zeroRecords: "No branch record found.",
                                },
                            }).draw();

                            // Top scrollbar sync (optional)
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
                            $(".datanew tbody").html(
                                '<tr><td colspan="8" class="text-center">No branches found.</td></tr>'
                                );
                        }
                    },
                    error: function() {
                        $(".datanew tbody").html(
                            '<tr><td colspan="8" class="text-center text-danger">Error loading data.</td></tr>'
                            );
                    },
                });
            }


            // Handle Delete
            $(document).on("click", ".delete-btn", function() {
                let customerId = $(this).data("id");

                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#ff9f43", // Confirm button color (orange)
                    cancelButtonColor: "#6c757d", // Cancel button color (gray)
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/api/deleteSubbranch/${customerId}`,
                            type: "POST",
                            headers: {
                                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                                    "content"),
                                "Authorization": "Bearer " + authToken,
                            },
                            success: function(response) {
                                Swal.fire({
                                    title: response.status ? "Deleted!" :
                                        "Notice",
                                    text: response.message,
                                    icon: response.status ? "success" : "info",
                                    confirmButtonColor: "#ff9f43",
                                    confirmButtonText: "OK"
                                });

                                if (response.status) {
                                    fetchCustomers
                                (); // refresh only if deleted successfully
                                }
                            },
                            error: function(xhr) {
                                let errorMessage = "Something went wrong.";
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMessage = xhr.responseJSON.message;
                                }

                                Swal.fire({
                                    title: "Error!",
                                    text: errorMessage,
                                    icon: "error",
                                    confirmButtonColor: "#ff9f43",
                                    confirmButtonText: "OK"
                                });
                            },
                        });
                    }
                });
            });

            // Toggle + / − icon color on click
            $(document).on('click', '.toggle-details', function() {
                let icon = $(this).find('i');
                if (icon.hasClass('fa-plus-circle')) {
                    icon.removeClass('fa-plus-circle').addClass('fa-minus-circle').css('color', '#dc3545');
                } else {
                    icon.removeClass('fa-minus-circle').addClass('fa-plus-circle').css('color', '#2f198a');
                }
            });

        });
    </script>
@endpush
