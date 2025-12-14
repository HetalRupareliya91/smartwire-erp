@extends('layout.app')

@section('title', 'Category List')

@section('content')
    @if (session('error'))
        <div class="alert alert-danger" id="error-message">
            {{ session('error') }}
        </div>

        <style>
            .fade-out {
                opacity: 1;
                transition: opacity 0.5s ease-out;
            }

            .fade-out.hidden {
                opacity: 0;
            }

            @media (max-width: 767.98px) {
                .table-top .search-set {
                    display: flex;
                    justify-content: flex-start !important;
                    /* Align to left */
                    width: 100%;
                }

                .table-top .search-input {
                    margin-left: 0 !important;
                }
            }
        </style>

        <script>
            setTimeout(function() {
                let alert = document.getElementById('error-message');
                if (alert) {
                    alert.classList.add('hidden'); // Triggers the fade-out transition
                    // Remove the element from DOM after fadeout (optional)
                    setTimeout(function() {
                        alert.style.display = 'none';
                    }, 500); // match the CSS transition duration (0.5s)
                }
            }, 4000);
        </script>
    @endif
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>All Categories</h4>
                <!-- <h6>View/Search product Category</h6> -->
            </div>
            <div class="page-btn">
                    <a href="{{ route('category.add') }}" class="btn btn-sm btn-added">
                        <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" class="me-1" alt="img">New
                        Category
                    </a>
               
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="mb-2">
                    <div class="search-set d-flex justify-content-md-start justify-content-start w-100">
                        <div class="search-path"></div>
                        <div class="search-input">
                            <a class="btn btn-searchset">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/search-white.svg' }}" alt="img">
                            </a>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table  datanew">
                        <thead>
                            <tr>
                                <!-- <th>
                                    <label class="checkboxs">
                                        <input type="checkbox" id="select-all">
                                        <span class="checkmarks"></span>
                                    </label>
                                </th> -->
                                <th>Category name</th>
                                <th>Created At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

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
            var table = $('.datanew').DataTable(); // Initialize DataTable
            const selectedSubAdminId = localStorage.getItem('selectedSubAdminId');
            let url = "/api/getAllCategory";
            if (selectedSubAdminId) {
                url += `?selectedSubAdminId=${selectedSubAdminId}`;
            }
            fetchCategorys(); // Call function to load data

            function fetchCategorys() {
                $.ajax({
                    url: url, // Your API route
                    type: "GET",
                    dataType: "json",
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        if (response.status) {
                            let categories = response.data;
                            let tableBody = [];
                            // Function to capitalize first letter of each word
                            function capitalizeWords(str) {
                                if (!str || str.trim() === '') return 'N/A';
                                return str.replace(/\b\w/g, function(char) {
                                    return char.toUpperCase();
                                });
                            }

                            categories.forEach((category) => {
                                let createdAt = category.created_at ? category.created_at.split(
                                    "T")[0] : "N/A"; // Handle null values

                                tableBody.push([
                                    `<a href="javascript:void(0);" class="d-flex align-items-center">
                                    <img src="${category.image ? '{{ env('ImagePath') . 'storage/' }}' + category.image : '{{ env('ImagePath') . '/admin/assets/img/product/noimage.png' }}'}" 
                                        alt="product" 
                                        style="width: 40px; height: 40px; object-fit: cover; border-radius: 5px; margin-right: 10px;">
                                      <span class="category-name" style="white-space: normal;">${capitalizeWords(category.name)}</span>

                                </a>`,
                                    createdAt,
                                    `
                                
                                    
                                <a class="me-3 edit-category" href="/edit-category/${category.id}">
                                    <img src="{{ env('ImagePath') . '/admin/assets/img/icons/edit.svg' }}" alt="img">
                                </a>
                             
                                
                                <a class="me-3 confirm-text delete-category" data-id="${category.id}" href="javascript:void(0);">
                                    <img src="{{ env('ImagePath') . '/admin/assets/img/icons/delete.svg' }}" alt="img">
                                </a>
                                
                                
                                `
                                ]);
                            });

                            table.clear().rows.add(tableBody).draw(); // Properly format rows
                        } else {
                            table.clear().draw();
                            $(".datanew tbody").html(
                                '<tr><td colspan="5">No categories found</td></tr>');
                        }
                    },
                    error: function(xhr) {
                        console.log("Error:", xhr);
                    },
                });
            }
        });



        $(document).on('click', '.delete-category', function() {
            var categoryId = $(this).data('id'); // Get product ID
            var authToken = localStorage.getItem("authToken");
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
                        url: `/api/deleteCategory/${categoryId}`, // Adjust based on your route
                        type: 'POST',
                        headers: {
                            "Authorization": "Bearer " + authToken,
                        },
                        data: {
                            _token: $('meta[name="csrf-token"]').attr(
                                'content') // CSRF token for security
                        },
                        success: function(response) {
                            if (response.status) {
                                // Swal.fire("Deleted!", response.message, "success");
                                Swal.fire({
                                    title: "Deleted!",
                                    text: response.message,
                                    icon: "success",
                                    confirmButtonColor: "#ff9f43", // Custom OK button color
                                    confirmButtonText: "OK"
                                });
                                $(`.delete-category[data-id="${categoryId}"]`).closest('tr')
                                    .remove(); // Remove row from table
                            } else {
                                Swal.fire("Error!", response.message, "error");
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
                                confirmButtonColor: "#ff9f43", // Custom OK button color
                                confirmButtonText: "OK"
                            });
                        }
                    });
                }
            });
        });
    </script>
@endpush
