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


        /* Hide details column + rows on desktop */
        .details-col,
        .details-row {
            display: none;
        }

        /* Mobile-only view adjustments */
        @media screen and (max-width: 767px) {

            p {
                margin-bottom: 5px;
            }

            /* Only show name + details column */
            table.datanew thead th:not(:first-child):not(.details-col),
            table.datanew tbody td:not(:first-child):not(.details-col) {
                display: none;
            }

            /* Show details column */
            .details-col {
                display: table-cell !important;
                width: 60px;
            }

            /* Style expanded rows */
            .details-row {
                display: none;
                background-color: #fafafa;
                border-top: 1px solid #eee;
            }

            .details-row td {
                font-size: 14px;
                line-height: 1.6;
            }

            .toggle-details-btn {
                border-radius: 50%;
                padding: 1px 6px;
            }
        }
    </style>
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>All Customers</h4>

            </div>
            <div class="page-btn">
                @if (app('hasPermission')(9, 'add'))
                    <a href="{{ route('customer.add') }}" class="btn btn-added btn-sm">
                        <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" alt="img"> New Customer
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
                                <th>Customer Name</th>
                                <th>Phone</th>
                                <th>GST Number</th>
                                <th>PAN Number</th>
                                <th>Email</th>
                                <th>Country</th>
                                <th>City</th>
                                <th>Action</th>
                                <th class="details-col">Details</th> <!-- added -->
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
            $(window).on('resize', function () {
                if ($(window).width() > 768) {
                    // Hide all mobile details rows
                    $('.details-row').hide();

                    // Reset all toggle icons to "down" (closed)
                    $('.toggle-details-btn i')
                        .removeClass('fa-chevron-up')
                        .addClass('fa-chevron-down');
                }
            });
            var authToken = localStorage.getItem("authToken");

            const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");


            fetchCustomers(); // Call function on page load

            function fetchCustomers() {
                $.ajax({
                    url: "/api/getAllCustomer",
                    type: "GET",
                    data: { selectedSubAdminId: selectedSubAdminId },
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
                                // Conditionally show delete button based on role
                                let deleteBtn = '';
                                if (
                                    userRole !== 'sales-manager' &&
                                    userRole !== 'purchase-manager' &&
                                    userRole !== 'inventory-manager'
                                ) {
                                    @if (app('hasPermission')(9, 'delete'))
                                        deleteBtn = `
                                                        <a class="me-3 confirm-text delete-btn" href="javascript:void(0);" data-id="${customer.id}">
                                                             <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M5 20C5 20.5304 5.21071 21.0391 5.58579 21.4142C5.96086 21.7893 6.46957 22 7 22H17C17.5304 22 18.0391 21.7893 18.4142 21.4142C18.7893 21.0391 19 20.5304 19 20V8H21V6H17V4C17 3.46957 16.7893 2.96086 16.4142 2.58579C16.0391 2.21071 15.5304 2 15 2H9C8.46957 2 7.96086 2.21071 7.58579 2.58579C7.21071 2.96086 7 3.46957 7 4V6H3V8H5V20ZM9 4H15V6H9V4ZM8 8H17V20H7V8H8Z" fill="#092C4C"></path>
                                                        <path d="M9 10H11V18H9V10ZM13 10H15V18H13V10Z" fill="#092C4C"></path>
                                                    </svg>                                               </a>`;
                                    @endif
                                        }

                                console.log(customer.country);
                                tableBody += `
        <tr class="customer-row" data-id="${customer.id}">
            <td class="productimgname">
                <a href="/customer-view/${customer.id}" style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: inherit;">
                    <p class="product-img mb-0">
                        <img src="${customer.profile_image ? '{{ env('ImagePath') . '/storage/' }}' + customer.profile_image : '{{ env('ImagePath') . 'admin/assets/img/customer/customer5.jpg' }}'}"
                            alt="Product" style="width: 50px; height: auto; border-radius:50%;">
                    </p>
                    <p style="margin: 0;">${customer.name}</p>
                </a>
            </td>
            <td>${customer.phone || 'N/A'}</td>
            <td>${customer.gst_number || 'N/A'}</td>
            <td>${customer.pan_number || 'N/A'}</td>
            <td>${customer.email || 'N/A'}</td>
            <td>${customer.country || 'N/A'}</td>
            <td>${customer.city || 'N/A'}</td>
            <td>
                @if (app('hasPermission')(9, 'view'))
                    <a class="me-3" href="/customer-view/${customer.id}">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M12 9C11.206 9.00524 10.4459 9.32299 9.88447 9.88447C9.32299 10.4459 9.00524 11.206 9 12C9 13.642 10.358 15 12 15C13.641 15 15 13.642 15 12C15 10.359 13.641 9 12 9Z" fill="#092C4C"/> <path d="M12 5C4.36704 5 2.07304 11.617 2.05204 11.684L1.94604 12L2.05105 12.316C2.07305 12.383 4.36704 19 12 19C19.633 19 21.927 12.383 21.948 12.316L22.054 12L21.949 11.684C21.927 11.617 19.633 5 12 5ZM12 17C6.64904 17 4.57604 13.154 4.07404 12C4.57804 10.842 6.65204 7 12 7C17.351 7 19.424 10.846 19.926 12C19.422 13.158 17.348 17 12 17Z" fill="#092C4C"/> </svg>
                    </a>
                @endif
                @if (app('hasPermission')(9, 'edit'))
                    <a class="me-3" href="/edit-customer/${customer.id}">
                        <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M15.045 5.401C15.423 5.023 15.631 4.521 15.631 3.987C15.631 3.453 15.423 2.951 15.045 2.573L13.459 0.987001C13.081 0.609001 12.579 0.401001 12.045 0.401001C11.511 0.401001 11.009 0.609001 10.632 0.986001L0 11.585V16H4.413L15.045 5.401ZM12.045 2.401L13.632 3.986L12.042 5.57L10.456 3.985L12.045 2.401ZM2 14V12.415L9.04 5.397L10.626 6.983L3.587 14H2ZM0 18H16V20H0V18Z" fill="#092C4C"/> </svg>
                    </a>
                @endif
                ${deleteBtn}
            </td>
            <td class="details-col text-center">
                <button class="btn btn-sm btn-outline-secondary toggle-details-btn" data-id="${customer.id}">
                    <i class="fa fa-chevron-down"></i>
                </button>
            </td>
        </tr>

        <!-- Hidden extra row -->
        <tr class="details-row" data-id="${customer.id}" style="display: none; background: #f9f9f9;">
            <td colspan="9" style="padding: 10px 20px;">
                <p><strong>Phone:</strong> ${customer.phone || 'N/A'}</p>
                <p><strong>Email:</strong> ${customer.email || 'N/A'}</p>
                <p><strong>Country:</strong> ${customer.country || 'N/A'}</p>
                <p><strong>City:</strong> ${customer.city || 'N/A'}</p>
                <p><strong>GST:</strong> ${customer.gst_number || 'N/A'}</p>
                <p><strong>PAN:</strong> ${customer.pan_number || 'N/A'}</p>
                <div class="mobile-actions" style="margin-top:10px; display:flex; gap:10px; align-items:center;">
                @if (app('hasPermission')(9, 'view'))
                    <a class="me-3" href="/customer-view/${customer.id}">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 9C11.206 9.00524 10.4459 9.32299 9.88447 9.88447C9.32299 10.4459 9.00524 11.206 9 12C9 13.642 10.358 15 12 15C13.641 15 15 13.642 15 12C15 10.359 13.641 9 12 9Z"
                                fill="#092C4C" />
                            <path d="M12 5C4.36704 5 2.07304 11.617 2.05204 11.684L1.94604 12L2.05105 12.316C2.07305 12.383 4.36704 19 12 19C19.633 19 21.927 12.383 21.948 12.316L22.054 12L21.949 11.684C21.927 11.617 19.633 5 12 5ZM12 17C6.64904 17 4.57604 13.154 4.07404 12C4.57804 10.842 6.65204 7 12 7C17.351 7 19.424 10.846 19.926 12C19.422 13.158 17.348 17 12 17Z"
                                fill="#092C4C" />
                        </svg>
                    </a>
                @endif

                @if (app('hasPermission')(9, 'edit'))
                    <a class="me-3" href="/edit-customer/${customer.id}">
                        <svg width="16" height="20" viewBox="0 0 16 20" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M15.045 5.401C15.423 5.023 15.631 4.521 15.631 3.987C15.631 3.453 15.423 2.951 15.045 2.573L13.459 0.987001C13.081 0.609001 12.579 0.401001 12.045 0.401001C11.511 0.401001 11.009 0.609001 10.632 0.986001L0 11.585V16H4.413L15.045 5.401ZM12.045 2.401L13.632 3.986L12.042 5.57L10.456 3.985L12.045 2.401ZM2 14V12.415L9.04 5.397L10.626 6.983L3.587 14H2ZM0 18H16V20H0V18Z"
                                fill="#092C4C" />
                        </svg>
                    </a>
                @endif

                ${deleteBtn}
            </div>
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

                            $(".datanew tbody tr.details-row").remove();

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

            // Toggle show/hide details on mobile
            $(document).on('click', '.toggle-details-btn', function () {
                const id = $(this).data('id');
                const $detailsRow = $(`.details-row[data-id="${id}"]`);
                const $icon = $(this).find('i');

                if ($detailsRow.is(':visible')) {
                    $detailsRow.slideUp(200);
                    $icon.removeClass('fa-chevron-up').addClass('fa-chevron-down');
                } else {
                    $('.details-row').slideUp(200); // close others
                    $('.toggle-details-btn i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                    $detailsRow.slideDown(200);
                    $icon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
                }
            });


        });

    </script>
@endpush