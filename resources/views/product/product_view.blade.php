@extends('layout.app')

@section('title', 'Product View')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
 @php
        $subAdminId = session('selectedSubAdminId');
        $role = Auth::user()->role;
    @endphp
<style>
    .product-gallery {
        border: 1px solid #dee2e6;
        border-radius: 10px;
        overflow: hidden;
    }

    .product-main-img {
        height: 400px;
        object-fit: contain;
        width: 100%;
        background-color: #f8f9fa;
        padding: 10px;
    }

    .product-gallery .carousel {
        border-radius: 8px;
        overflow: hidden;
    }

    .product-gallery .carousel-control-prev,
    .product-gallery .carousel-control-next {
        background-color: rgba(0, 0, 0, 0.3);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        top: 50%;
        transform: translateY(-50%);
    }

    .product-gallery .carousel-control-prev {
        left: 10px;
    }

    .product-gallery .carousel-control-next {
        right: 10px;
    }

    .product-thumb-img {
        height: 60px;
        object-fit: cover;
        cursor: pointer;
        border: 2px solid transparent;
    }

    .product-thumb-img:hover {
        border-color: #0d6efd;
    }

    .scrollable-product-content {
        max-height: 500px;
        overflow: hidden;
        position: relative;
    }

    @media (max-width: 767.98px) {
        .col-md-7 {
            margin-left: 10px;
        }

        .col-md-5 {
            margin-left: 8px;
        }

        .bg-white.p-3.rounded.border {
            margin-bottom: 12px;
        }
    }

    /* Barcode container wrapper for layout */
    .product-barcode .barcode-wrapper {
        width: 100%;
        max-width: 300px;
        margin: 0 auto;
        text-align: center;
    }

    /* Make sure SVG or IMG inside barcode scales well */
    .product-barcode svg,
    .product-barcode img {
        width: 100%;
        height: auto;
        display: block;
        margin: 0 auto;
    }

    /* Optional: improve spacing for barcode text */
    .product-barcode .text-muted {
        margin-top: 0.5rem;
    }

    /* Optional: Responsive tweaks for smaller screens */
    @media (max-width: 576px) {
        .product-barcode {
            width: 100%;
            overflow-x: auto;
            /* Enables horizontal scroll if needed */
            padding: 0 10px;
            /* Adds some padding on small screens */
            text-align: center;
        }

        /* Barcode SVG or image scales responsively */
        .product-barcode svg,
        .product-barcode img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        /* Barcode label (like PRD388788907KK) spacing */
        .product-barcode .text-muted {
            margin-top: 0.5rem;
            word-break: break-word;
            /* Wrap long barcode text */
            font-size: 14px;
        }

    }
</style>

<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Product Details</h4>
            <!-- <h6>Full details of a product</h6> -->
        </div>
        <div class="page-btn">
            <a href="{{ route('product.list') }}" class="btn btn-added">
                Back
            </a>
        </div>
    </div>


    <div class="card shadow-sm border-0">
        <div class="card-body ">
            <div class="row align-items-start" id="product-details">

                <!-- Product Images -->



            </div>
        </div>
    </div>
</div>


@endsection

@push('js')
<script>
    // Wait for jQuery and DOM to be ready
    $(document).ready(function() {
        // Ensure jQuery is available
        if (typeof $ === 'undefined') {
            console.error('jQuery is not loaded');
            return;
        }
        var authToken = localStorage.getItem("authToken");
        var selectedSubAdminId = localStorage.getItem("selectedSubAdminId");

        let productId = "{{ $view_id }}";

        // Function to load product details
        function loadProductDetails() {
            // Get current selectedSubAdminId from localStorage (may have changed)
            selectedSubAdminId = localStorage.getItem("selectedSubAdminId");

            // Prepare request data with selectedSubAdminId
            // Note: For Main Branch, selectedSubAdminId will be null/empty, which is correct
            var requestData = {};
            if (selectedSubAdminId) {
                requestData.selectedSubAdminId = selectedSubAdminId;
            }
            // Even if empty, we pass it so API knows it's Main Branch

            $.ajax({
                url: "/api/product-view/" + productId,
                type: "GET",
                dataType: "json",
                data: requestData,
                headers: {
                    "Authorization": "Bearer " + authToken,
                },
            success: function(data) {
                // Function to capitalize first letter of each word
                function capitalizeWords(str) {
                    if (!str || str.trim() === '') return 'N/A';
                    return str.replace(/\b\w/g, function(char) {
                        return char.toUpperCase();
                    });
                }
                // Extract product object
                let product = data.product || {};

                // Parse images from product
                let images = JSON.parse(product.images || "[]");

                if (images.length === 0) {
                    images = ["/admin/assets/img/product/noimage.png"];
                }

                let imageHTML = `
        <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
    `;




                images.forEach((img, i) => {
                    const imagePath = "{{ env('ImagePath') }}";

                    let imgSrc = img.startsWith('/admin/assets/') || img.startsWith(
                            'admin/assets') ?
                        `${imagePath}${img}` :
                        `${imagePath}/storage/${img}`;
                    imageHTML += `
            <div class="carousel-item ${i === 0 ? 'active' : ''}">
                <img src="${imgSrc}" class="d-block w-100 product-main-img rounded mb-3"
                    onerror="this.onerror=null;this.src='/admin/assets/img/product/noimage.png';"
                >
            </div>
        `;
                });

                imageHTML += `
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    `;

                // Get currency info from root data
                let currencySymbol = data.currencySymbol || '₹';
                let currencyPosition = data.currencyPosition || 'left';

                // Format price dynamically
                let price = product.price ?? 'N/A';
                let formattedPrice = 'N/A';

                if (price !== 'N/A') {
                    formattedPrice = currencyPosition === 'left' ?
                        `${currencySymbol}${parseFloat(price).toFixed(2)}` :
                        `${parseFloat(price).toFixed(2)}${currencySymbol}`;
                }

                let html = `
            <div class="row align-items-start mt-3">
                <div class="col-md-5 mb-4">
                    <div class="bg-white p-3 rounded border product-gallery">
                        ${imageHTML}
                    </div>
                </div>
                <div class="col-md-7">
                    <h2 class="fw-bold mb-4"><i class="bi bi-box-seam me-2"></i>${capitalizeWords(product.full_name || product.name)}</h2>
                <p class="text-muted mb-2"><i class="bi bi-tags me-1"></i>Category: <strong>${capitalizeWords(product.category?.name ?? 'N/A')}</strong></p>
                <div class="d-flex align-items-center mb-3 flex-wrap">
                    <span class="h4 text-success fw-semibold me-3">${formattedPrice}</span>
                    <span class="badge bg-success mb-2"><i class="bi bi-check-circle me-1"></i>${formatAvailability(product.availablility ?? 'N/A')}</span>
                    <span class="badge bg-primary ms-2 mb-2"><i class="bi bi-lightning-fill me-1"></i>${capitalizeWords(product.status ?? 'N/A')}</span>

                </div>
                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <p class="mb-2"><i class="bi bi-boxes me-1"></i><strong>Quantity:</strong> ${product.quantity ?? 'N/A'}</p>
                        <hr class="my-2">
                        @if ($subAdminId == 1 && $role == 'admin')
                        <p class="mb-2"><i class="bi bi-boxes me-1"></i><strong>Quantity Type:</strong> ${product.quantity_type?.quantity_type ?? 'N/A'}</p>
                        <hr class="my-2">
                        @endif

                        <p class="mb-2"><i class="bi bi-upc-scan me-1"></i><strong>SKU:</strong> ${product.SKU ?? 'N/A'}</p>
                        <hr class="my-2">
                        @if ($subAdminId == 1 && $role == 'admin')
                        <p class="mb-2"><i class="bi bi-bounding-box me-1"></i><strong>Shape:</strong> ${capitalizeWords(product.shape?.shape_name ?? 'N/A')}</p>
                        <hr class="my-2">
                        @endif

                        <p class="mb-2"><i class="bi bi-arrow-repeat me-1"></i><strong>Stock:</strong> ${formatAvailability(product.availablility ?? 'N/A')}</p>
                        <hr class="my-2">
                        @if ($subAdminId == 1 && $role == 'admin')
                        <p class="mb-2"><i class="bi bi-building me-1"></i><strong>Brand:</strong> ${capitalizeWords(product.brand?.name ?? 'N/A')}</p>
                        <hr class="my-2">
                        <p class="mb-2"><i class="bi bi-thermometer-half me-1"></i><strong>Temperature:</strong> ${capitalizeWords(product.temparature?.temparature_name ?? 'N/A')}</p>
                        <hr class="my-2">
                        @endif
                        @if (($subAdminId != 1 && $role == 'admin') || $role == 'sub-admin')
                        <p class="mb-2"><i class="bi bi-tags me-1"></i><strong>Product Type:</strong> ${capitalizeWords(product.product_type?.product_type_name ?? 'N/A')}</p>
                        <hr class="my-2">
                        <p class="mb-2"><i class="bi bi-box-seam me-1"></i><strong>Material:</strong> ${capitalizeWords(product.material?.material_name ?? 'N/A')}</p>
                        <hr class="my-2">
                        <p class="mb-2"><i class="bi bi-palette me-1"></i><strong>Color:</strong> ${capitalizeWords(product.color?.color_name ?? 'N/A')}</p>
                        <hr class="my-2">
                        @endif
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-6">
                        @if ($subAdminId == 1 && $role == 'admin')
                        <p class="mb-2"><i class="bi bi-lightning-charge-fill me-1"></i><strong>Product Code:</strong> ${capitalizeWords(product.product_code ?? 'N/A')}</p>
                        <hr class="my-2">
                        <p class="mb-2"><i class="bi bi-lightning-charge-fill me-1"></i><strong>Watt:</strong> ${capitalizeWords(product.watt?.wattname ?? 'N/A')}</p>
                        <hr class="my-2">
                        <p class="mb-2"><i class="bi bi-palette-fill me-1"></i><strong>Body Color:</strong> ${capitalizeWords(product.body_color?.color_name ?? 'N/A')}</p>
                        <hr class="my-2">
                        <p class="mb-2"><i class="bi bi-plug-fill me-1"></i><strong>Power Connector:</strong> ${capitalizeWords(product.power_connector?.power_connector_name ?? 'N/A')}</p>
                        <hr class="my-2">
                        <p class="mb-2"><i class="bi bi-graph-up-arrow me-1"></i><strong>Surge:</strong> ${capitalizeWords(product.surge?.surge_name ?? 'N/A')}</p>
                        <hr class="my-2">
                        <p class="mb-2"><i class="bi bi-arrows-fullscreen me-1"></i><strong>Size:</strong> ${capitalizeWords(product.size?.size_name ?? 'N/A')}</p>
                        <hr class="my-2">
                        @endif
                        @if (($subAdminId != 1 && $role == 'admin') || $role == 'sub-admin')
                        <p class="mb-2"><i class="bi bi-arrows-fullscreen me-1"></i><strong>Size:</strong> ${capitalizeWords(product.sizeSubadmin?.size_name ?? 'N/A')}</p>
                        <hr class="my-2">
                        @endif
                        <p class="mb-2"><i class="bi bi-palette2 me-1"></i><strong>Frame Color:</strong> ${capitalizeWords(product.frame_color ?? 'N/A')}</p>
                        <hr class="my-2">
                        <p class="mb-2"><i class="bi bi-grid-3x3-gap me-1"></i><strong>Frame Material:</strong> ${capitalizeWords(product.frame_material ?? product.material?.material_name ?? 'N/A')}</p>
                        <hr class="my-2">
                        <p class="mb-2"><i class="bi bi-truck me-1"></i><strong>Status:</strong> ${capitalizeWords(product.status ?? 'N/A')}</p>
                        <hr class="my-2">
                    </div>
                </div>
                        <div class="mb-2 mt-3">
                        <div class="d-flex flex-column flex-sm-row align-items-start">
                            <strong class="me-2"><i class="bi bi-upc me-1 mt-1"></i>Barcode:</strong>
                            <div class="product-barcode ms-sm-3 mt-2 mt-sm-0">
    <div class="barcode-wrapper">
        ${data.barcode_html}
    </div>
    <div class="text-muted small text-center mt-2">${product.barcode ?? 'N/A'}</div>
</div>

                        </div>
                    </div>

                    </div>
                </div>
            </div>
        `;

                $('#product-details').html(html);

                // SlimScroll applied to wrapper
                $('.scrollable-product-content').slimScroll({
                    height: '500px',
                    color: '#007bff',
                    size: '6px',
                    alwaysVisible: true,
                });
            },

            error: function(xhr) {
                let errorMessage = 'Product not found.';
                if (xhr.status === 404) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.message) {
                            errorMessage = response.message;
                        }
                    } catch (e) {
                        // Use default message
                    }
                    // If product doesn't belong to selected branch, redirect to product list
                    setTimeout(function() {
                        window.location.href = "{{ route('product.list') }}";
                    }, 2000);
                } else if (xhr.status === 403) {
                    errorMessage = 'You do not have permission to view this product.';
                }
                $('#product-details').html('<div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i>' + errorMessage + '<br><small>Redirecting to product list...</small></div>');
            }
        });
        }

        // Load product details on page load
        loadProductDetails();

        // Listen for branch changes in localStorage (if branch changes without page reload)
        // Note: Normally branch change redirects to dashboard, but this handles edge cases
        var lastSelectedSubAdminId = selectedSubAdminId;
        var branchCheckInterval = setInterval(function() {
            try {
                var currentSelectedSubAdminId = localStorage.getItem("selectedSubAdminId");
                // Handle null/undefined comparison properly
                var currentStr = currentSelectedSubAdminId || '';
                var lastStr = lastSelectedSubAdminId || '';
                if (currentStr !== lastStr) {
                    lastSelectedSubAdminId = currentSelectedSubAdminId;
                    // Reload product details if branch changed
                    loadProductDetails();
                }
            } catch (e) {
                console.error('Error in branch change listener:', e);
                clearInterval(branchCheckInterval);
            }
        }, 1000);
    });

    function formatAvailability(str) {
        if (!str) return "";
        return str
            .split('_') // Split by underscore
            .map(word => word.charAt(0).toUpperCase() + word.slice(1)) // Capitalize each word
            .join(' '); // Join with space
    }
</script>
@endpush
