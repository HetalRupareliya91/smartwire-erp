@extends('layout.app')

@section('title', 'Message Templates')

@section('content')
<style>
    #DataTables_Table_0_info {
        float: left;
    }

    .table-scroll-top {
        display: none;
    }

    .input-groupicon.me-2.dateFilterclass {
        width: 105px !important;
    }

    @media screen and (max-width: 768px) {
        .table-scroll-top {
            display: block;
        }
    }
</style>

@if (session('success'))
<div class="alert alert-success" id="success-message">
    {{ session('success') }}
</div>

<style>
    .fade-out {
        opacity: 1;
        transition: opacity 0.5s ease-out;
    }

    .fade-out.hidden {
        opacity: 0;
    }
</style>

<script>
    setTimeout(function() {
        let alert = document.getElementById('success-message');
        if (alert) {
            alert.classList.add('hidden');
            setTimeout(function() {
                alert.style.display = 'none';
            }, 500);
        }
    }, 4000);
</script>
@endif

@if (session('error'))
<div class="alert alert-danger" id="error-message">
    {{ session('error') }}
</div>

<script>
    setTimeout(function() {
        let alert = document.getElementById('error-message');
        if (alert) {
            alert.classList.add('hidden');
            setTimeout(function() {
                alert.style.display = 'none';
            }, 500);
        }
    }, 4000);
</script>
@endif

<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Message Templates</h4>
        </div>
        <div class="page-btn">
            @if (app('hasPermission')(3, 'add'))
            <a href="{{ route('message_template.template') }}" class="btn btn-sm btn-added">
                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" alt="img">New Template
            </a>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-top mb-3">
                <div class="align-items-center d-flex flex-wrap gap-0 justify-content-end w-100">
                    <!-- Search -->
                    <!-- <div class="align-items-center d-flex me-2 me-auto search-set">
                            <div class="search-path"></div>
                            <div class="search-input">
                                <input type="text" id="search-input" placeholder="Search templates..." class="form-control form-control-sm">
                                <a class="btn btn-searchset">
                                    <img src="{{ env('ImagePath') . 'admin/assets/img/icons/search-white.svg' }}" alt="img">
                                </a>
                            </div>
                        </div> -->

                    <!-- Template Type Filter -->
                    <!-- <div class="input-groupicon me-2">
                            <select id="filter-type" class="form-control form-control-sm">
                                <option value="">All Types</option>
                                @foreach($templateTypes as $type)
                                    <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                                @endforeach
                            </select>
                        </div> -->

                    <!-- Export Buttons -->
                    <!-- <div class="d-flex align-items-center gap-2">
                            <button id="exportExcel" class="btn btn-sm btn-success">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </button>
                            <button id="exportPdf" class="btn btn-sm btn-danger">
                                <i class="fas fa-file-pdf"></i> Export PDF
                            </button>
                        </div> -->
                </div>
            </div>

            <!-- Orders Table -->
            <div class="table-scroll-top"
                style="overflow-x: auto; overflow-y: hidden; height: 20px; margin-bottom: 5px;">
                <div style="height: 1px;"></div>
            </div>

            <div class="table-responsive mt-3" style="overflow-x: auto;">
                <table class="table datanew" id="template-table" style="max-width: 2000px;">
                    <thead>
                        <tr>
                            <!-- <th>#</th> -->
                            <th>Template Type</th>
                            <th>Title</th>
                            <th>Message Preview</th>
                            <!-- <th>Created By</th> -->
                            <th>Created At</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- JS will populate this -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this template? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="previewModalLabel">Template Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6 id="previewTitle"></h6>
                <p><strong>Type:</strong> <span id="previewType"></span></p>
                <hr>
                <div id="previewContent" class="border p-3 rounded bg-light"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    $(document).ready(function() {

        let authToken = localStorage.getItem("authToken");
        const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");

        // Initialize DataTable
        function initDataTable(data) {
            if ($.fn.DataTable.isDataTable('#template-table')) {
                $('#template-table').DataTable().destroy();
            }

            const table = $('#template-table').DataTable({
                data: data,
                order: [
                    [0, 'desc']
                ],
                columns: [
                    // {
                    //     data: 'id'
                    // },
                    {
                        data: 'template_type'
                    },
                    {
                        data: 'title'
                    },
                    {
                        data: 'message_body',
                        render: function(data, type, row) {
                            // Strip HTML tags for preview
                            const plainText = data ? data.replace(/<[^>]*>/g, '') : '';
                            const preview = plainText.length > 100 ? plainText.substring(0, 100) + '...' : plainText;
                            return `<a href="#" class="preview-template" data-id="${row.id}" data-bs-toggle="modal" data-bs-target="#previewModal">${preview}</a>`;
                        }
                    },
                    // {
                    //     data: 'created_by',
                    //     render: function(data, type, row) {
                    //         return row.created_by || 'N/A';
                    //     }
                    // },
                    {
                        data: 'created_at',
                        render: function(data) {
                            return formatDate(data);
                        }
                    },
                    {
                        data: 'is_active',
                        render: function(data) {
                            return data === true || data === 1 || data === '1' ?
                                '<span class="badges bg-lightgreen">Active</span>' :
                                '<span class="badges bg-lightred">Inactive</span>';
                        }
                    },
                    {
                        data: 'id',
                        render: function(data, type, row) {
                            let buttons = '';

                            //View button
                            buttons += `
                                     <a href="/detail-message-template/${data}" class="me-2" title="View">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                            <path d="M12 5C7 5 2.73 8.11 1 12C2.73 15.89 7 19 12 19C17 19 21.27 15.89 23 12C21.27 8.11 17 5 12 5Z" stroke="#092C4C" stroke-width="2"/>
                                            <circle cx="12" cy="12" r="3" stroke="#092C4C" stroke-width="2"/>
                                        </svg>
                                    </a>
                                `;

                            // Edit button
                            buttons += `
                                <a href="/edit-message-template/${data}" class="me-2" title="Edit">
                                    <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M15.045 5.401C15.423 5.023 15.631 4.521 15.631 3.987C15.631 3.453 15.423 2.951 15.045 2.573L13.459 0.987001C13.081 0.609001 12.579 0.401001 12.045 0.401001C11.511 0.401001 11.009 0.609001 10.632 0.986001L0 11.585V16H4.413L15.045 5.401ZM12.045 2.401L13.632 3.986L12.042 5.57L10.456 3.985L12.045 2.401ZM2 14V12.415L9.04 5.397L10.626 6.983L3.587 14H2ZM0 18H16V20H0V18Z" fill="#092C4C"></path>
                                    </svg>
                                </a>`;

                            // Delete button
                            buttons += `
                                <a href="javascript:void(0);" class="delete-template me-2" data-id="${data}" title="Delete">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5 20C5 20.5304 5.21071 21.0391 5.58579 21.4142C5.96086 21.7893 6.46957 22 7 22H17C17.5304 22 18.0391 21.7893 18.4142 21.4142C18.7893 21.0391 19 20.5304 19 20V8H21V6H17V4C17 3.46957 16.7893 2.96086 16.4142 2.58579C16.0391 2.21071 15.5304 2 15 2H9C8.46957 2 7.96086 2.21071 7.58579 2.58579C7.21071 2.96086 7 3.46957 7 4V6H3V8H5V20ZM9 4H15V6H9V4ZM8 8H17V20H7V8H8Z" fill="#092C4C"/>
                                        <path d="M9 10H11V18H9V10ZM13 10H15V18H13V10Z" fill="#092C4C"/>
                                    </svg>
                                </a>`;

                            // Toggle status button
                            // const isActive = row.is_active === true || row.is_active === 1 || row.is_active === '1';
                            // buttons += `
                            //     <a href="javascript:void(0);" class="toggle-status" data-id="${data}" data-status="${isActive ? 'active' : 'inactive'}" title="${isActive ? 'Deactivate' : 'Activate'}">
                            //         <i class="fas ${isActive ? 'fa-toggle-on text-success' : 'fa-toggle-off text-secondary'}" style="font-size: 18px;"></i>
                            //     </a>`;

                            return buttons;
                        }
                    }
                ],
                responsive: true,
                autoWidth: false,
                pageLength: 10,
                ordering: true,
                searching: true,
                language: {
                    searchPlaceholder: "Search templates...",
                    search: ""
                },
                initComplete: function() {
                    // Scroll sync setup
                    const topScroll = document.querySelector('.table-scroll-top');
                    const tableResponsive = document.querySelector('.table-responsive');
                    const tableEl = document.getElementById('template-table');

                    if (topScroll && tableEl) {
                        // Wait a bit for table to fully render
                        setTimeout(() => {
                            topScroll.querySelector('div').style.width = tableEl.scrollWidth + 'px';

                            topScroll.onscroll = () => {
                                tableResponsive.scrollLeft = topScroll.scrollLeft;
                            };
                            tableResponsive.onscroll = () => {
                                topScroll.scrollLeft = tableResponsive.scrollLeft;
                            };
                        }, 100);
                    }
                }
            });

            return table;
        }

        // Format date
        function formatDate(dateStr) {
            if (!dateStr) return 'N/A';
            try {
                const d = new Date(dateStr);
                if (isNaN(d.getTime())) return dateStr; // Return original if invalid date

                const day = String(d.getDate()).padStart(2, '0');
                const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                const month = months[d.getMonth()];
                const year = d.getFullYear();
                let hours = d.getHours();
                const minutes = String(d.getMinutes()).padStart(2, '0');
                const ampm = hours >= 12 ? 'PM' : 'AM';
                hours = hours % 12 || 12;
                return `${day}-${month}-${year} ${hours}:${minutes} ${ampm}`;
            } catch (e) {
                return dateStr;
            }
        }

        // Load templates
        function loadTemplates() {
            $.ajax({
                url: "/api/message-templates",
                type: "GET",
                headers: {
                    "Authorization": "Bearer " + authToken
                },
                data: {
                    selectedSubAdminId: selectedSubAdminId || null
                },
                success: function(response) {
                    console.log("API Response:", response); // Debug log

                    // Check for both 'status' and 'success' properties
                    if ((response.status === true || response.success === true) && Array.isArray(response.data)) {
                        const table = initDataTable(response.data);
                        console.log("DataTable initialized with", response.data.length, "records");
                    } else {
                        console.error("Invalid API response structure:", response);
                        Swal.fire('Error', 'Invalid data format received from server', 'error');
                    }
                },
                error: function(xhr) {
                    console.error('Error loading templates:', xhr.responseText);
                    Swal.fire('Error', 'Failed to load templates', 'error');
                }
            });
        }

        // Initialize
        loadTemplates();

        $(document).on('click', '.delete-template', function() {
            let templateId = $(this).data('id');

            Swal.fire({
                title: "Are you sure?",
                text: "This will permanently delete the message template!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                confirmButtonColor: "#ff9f43"
            }).then((result) => {
                if (result.isConfirmed) {

                    $.ajax({
                        url: "/api/message-template/delete/" + templateId,
                        type: "POST",
                        headers: {
                            "Authorization": "Bearer " + authToken,
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            Swal.fire("Deleted!", response.message, "success");
                            loadTemplates(); // reload list
                        },
                        error: function() {
                            Swal.fire("Error", "Failed to delete template", "error");
                        }
                    });

                }
            });
        });

        $(document).on('click', '.view-template', function() {

            const templateId = $(this).data('id');

            $.ajax({
                // url: "/detail-message-template",
                url: "/detail-message-template/" + templateId,
                type: "GET",
                headers: {
                    "Authorization": "Bearer " + authToken
                },
                success: function(response) {

                    if (response.status === true || response.success === true) {

                        const t = response.data;

                        $('#viewTemplateType').text(t.template_type || '-');
                        $('#viewTemplateTitle').text(t.title || '-');
                        $('#viewTemplateBody').html(t.message_body || 'No content');

                        $('#viewTemplateModal').modal('show');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Failed to load template', 'error');
                }
            });
        });


        // Toggle status
        // $(document).on('click', '.toggle-status', function() {
        //     const templateId = $(this).data('id');
        //     const currentStatus = $(this).data('status');
        //     const newStatus = currentStatus === 'active' ? 'inactive' : 'active';

        //     $.ajax({
        //         url: "/api/message-template/toggle-status/" + templateId,
        //         type: "POST",
        //         headers: {
        //             "Authorization": "Bearer " + authToken,
        //             'X-CSRF-TOKEN': "{{ csrf_token() }}"
        //         },
        //         data: { status: newStatus },
        //         success: function(response) {
        //             if (response.status === true || response.success === true) {
        //                 loadTemplates();
        //             } else {
        //                 Swal.fire('Error', response.message || 'Status update failed', 'error');
        //             }
        //         },
        //         error: function() {
        //             Swal.fire('Error', 'Failed to update status', 'error');
        //         }
        //     });
        // });

        // Preview template
        $(document).on('click', '.preview-template', function(e) {
            e.preventDefault();
            const templateId = $(this).data('id');

            $.ajax({
                url: "/api/message-template/" + templateId,
                type: "GET",
                headers: {
                    "Authorization": "Bearer " + authToken
                },
                success: function(response) {
                    if (response.status === true || response.success === true) {
                        const template = response.data;
                        $('#previewTitle').text(template.title);
                        $('#previewType').text(template.template_type);
                        $('#previewContent').html(template.message_body || 'No content');
                    }
                },
                error: function() {
                    $('#previewContent').html('<p class="text-danger">Failed to load template</p>');
                }
            });
        });

        // Add search functionality if you uncomment the search input
        $(document).on('keyup', '#search-input', function() {
            const table = $('#template-table').DataTable();
            if (table) {
                table.search($(this).val()).draw();
            }
        });

        $('.btn-searchset').on('click', function() {
            const table = $('#template-table').DataTable();
            if (table) {
                table.search($('#search-input').val()).draw();
            }
        });
    });
</script>
@endpush