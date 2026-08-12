@extends('layout.app')

@section('title', 'Home Automation')

@section('content')
    <style>
       @media screen and (width: 425px) and (height: 554px) {
            span.select2-container.select2-container--default.select2-container--open {
                width: 333px !important;
            }
        }

        @media screen and (max-width: 767px) {
            .labour-qty{
                margin-top: 10px !important;
                margin-bottom: 10px !important;
            }
            .labour-price{
                margin-bottom: 10px !important;
            }
            /* On mobile, price input fills available space beside the action button */
            .labour-item-row .labour-price {
                flex: 1 1 auto;
                min-width: 0;
                margin-bottom: 0 !important;
            }
            .labour-item-row .labour-action.d-md-none {
                margin-left: 6px;
            }
        }
         /* li {
            width: 100% !important;
        } */
         hr {
    border: none;
    border-top: 1px solid #e0e0e0;
}
        .gst-tax-type {
            display: none;
            align-items: center;
            gap: 16px;
            justify-content: flex-end;
            margin-bottom: 10px;
        }
        .setvaluecash ul li a {
            border: 1px solid #e9ecef;
            color: #000;
            font-size: 12px;
            font-weight: 600;
            min-height: 59px;
            border-radius: 5px;
            padding: 8px 7px;
        }

        .disabled-product {
            opacity: 0.6;
            pointer-events: none;
            /* disables clicking inside */
        }

        .paymentmethod.active {
            /* background-color: #1b2850; */
            color: white;
            /* border-radius: 5px; */
        }

        .paymentmethod.active:hover {
            /* background-color: white; */
            color: white;
            /* Dark text for contrast */
            /* border: 1px solid #1b2850; */
            /* Optional: border to define shape */
        }
        
        @media (min-width: 768px) {
            .col-md-20-percent {
                flex: 0 0 20%;
                max-width: 20%;
            }
        }

        .tabs_wrapper ul.tabs {
            display: flex;
            overflow-x: auto;
            gap: 10px;
            padding: 0;
            margin: 0;
            list-style: none;
            scrollbar-width: thin;
            width: auto;
            scrollbar-color: #2f198a #f1f1f1;
        }

        .tabs_wrapper ul.tabs::-webkit-scrollbar {
            display: none;
        }

        .tabs_wrapper ul.tabs li {
            flex: 0 0 auto;
            cursor: pointer;
            white-space: nowrap;
            width: auto;
            /* ðŸ‘ˆ Prevent tab name from wrapping */
            padding: 0;
        }

        .product-details {
            background: #fff;
            padding: 10px 16px;
            box-shadow: none;
            border: none !important;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: 0.3s ease;
            min-width: max-content;
            /* ðŸ‘ˆ Ensure box width fits content */
        }

        .product-details h6 {
            font-size: 14px;
            color: #000;
            margin: 0;
            text-align: center;
            white-space: nowrap;
            /* ðŸ‘ˆ Prevent text wrap */
            overflow: hidden;
            text-overflow: ellipsis;
            /* ðŸ‘ˆ Optional: show ... if too long */
            max-width: 100%;
            /* ðŸ‘ˆ Avoid overflow outside parent */
        }

        .tabs_wrapper ul.tabs li.active .product-details {
            background: transparent;
            /* border-bottom: 2px solid #ff9f43 !important; */
        }

        .tabs_wrapper ul.tabs li.active .product-details h6 {
            color: #2f198a;
        }

        .payment_panel {
            width: 100%;
        }

        .body_space {
            /*margin-bottom: 2rem;*/
        }

        .paymentmethod.active {
            background-color: #1b2850;
            color: #ffffff;
        }

        .paymentmethod.active svg {
            fill: #ffffff;
        }

        .productsetimgin {
            height: 100px;
            object-fit: contain;
            margin: 1rem auto 0;
            display: block;
        }

        .product-table:empty {
            display: none !important;
        }

        .split-card:empty {
            display: none !important;
        }
.setvalue {
    padding: 0px 0px !important;
}
        .productsetbtn button {
            display: none;
        }

        .search_custom_product {
            width: 100%;
        }

        .payment_panel {
            z-index: 999;
        }


        /* @media screen and (max-width: 768px) {
            .payment_panel {
                position: fixed;
                bottom: 50px;
                background-color: white;
                width: 80%;
                margin-left: -6px;
            }

            .productset {
                display: flex;
            }

            .productset .productsetimg {

                width: 30%;
            }

            .productsetimgin {
                object-fit: cover;
                height: 90px;
                margin: 0;
                max-width: 110px;
            }

            .productsetcontent {
                text-align: left !important;
            }



            .productsetbtn {
                position: absolute;
                right: 10px;
                top: 43px;
            }

            .productsetbtn button {
                display: block;
                width: 100%;
                height: 33px;
                background-color: #1b2850;
                color: white !important;
                border: none;
                border-radius: 5px;
            }

            .productsetbtn button:active {
                color: white;
            }

            .product-lists {
                flex-direction: row !important;
            }

            .body_space_two {
                margin-bottom: 4rem;
            }

            a.confirm-text.remove-item {

                margin: 6px;
            }
        } */
             @media screen and (max-width: 768px) {
    .payment_panel {
        position: static;
        background-color: white;
        width: 100%;
        margin-left: 0;
    }
    .btn-totallabel {
    color: #fff;
    background: #2f198a;
    border-radius: 5px;
    margin: 0px -15px 0px !important;
    padding: 12px;
    cursor: pointer;
}

    .res{
        margin-bottom:5px;
    }
    .productset {
        display: flex;
        position: relative; /* Add this line only */
    }

    .productset .productsetimg {
        width: 30%;
    }

    .productsetimgin {
        object-fit: cover;
        height: 90px;
        margin: 0;
        max-width: 110px;
    }

    .productsetcontent {
        text-align: left !important;
        padding-right: 80px; /* Add this one line only */
    }

    .productsetbtn {
        position: absolute;
        right: 10px;
        top: 4px; /* Change from 43px to 0 */
    }

    .productsetbtn button {
        display: block;
        width: 100%;
        height: 33px;
        background-color: #1b2850;
        color: white !important;
        border: none;
        border-radius: 5px;
    }

    .productsetbtn button:active {
        color: white;
    }

    .product-lists {
        flex-direction: row !important;
        flex-wrap: wrap !important;
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
        margin-bottom: 10px;
    }

    .product-lists li:first-child {
        width: 100% !important;
        flex: 0 0 100% !important;
    }

    .product-lists li.price {
        width: 80% !important;
        flex: 0 0 80% !important;
        margin-top: 10px;
    }

    .product-lists li:last-child {
        width: 20% !important;
        flex: 0 0 20% !important;
        text-align: right;
        margin-top: 10px;
        display: flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
    }
    .product-lists li.price .price-field {
        width: 100% !important;
    }

    .product-lists .productimg {
        display: flex !important;
        align-items: center !important;
    }

    .product-lists .productimgs {
        flex: 0 0 80px !important;
        margin-right: 10px !important;
    }

    .product-lists .productcontet h4 {
        white-space: normal !important;
        font-size: 14px !important;
    }

    .body_space_two {
        margin-bottom: 4rem;
    }

    a.confirm-text.remove-item {
        margin: 6px;
    }
}

@media screen and (max-width: 764px) {
    .mobile_responsive_pos {
        width: 50% !important;
        padding-right: 5px !important;
        padding-left: 5px !important;
    }
    .mobile_responsive_pos .select2-container {
        width: 100% !important;
    }
}

@media screen and (min-width: 765px) and (max-width: 1025px) {
    .mobile_responsive_pos .select2-container {
        width: -webkit-fill-available !important;
    }

    .payment_panel {
        position: fixed;
        bottom: 50px;
        width: 80%;
        margin-left: -6px;
        background-color: white;
    }
}

@media screen and (width: 1024px) and (height: 1366px) {
    .pos-products-column {
        flex: 0 0 57%;
        max-width: 57%;
    }

    .pos-summary-column {
        flex: 0 0 43%;
        max-width: 43%;
    }

    #productsContainer > .row {
        --bs-gutter-x: 0.75rem;
    }

    #productsContainer .col-lg-3.col-sm-6 {
        flex: 0 0 50%;
        max-width: 50%;
    }

    .productset {
        min-height: 100%;
        padding: 14px !important;
    }

    .productsetimgin {
        height: 84px;
        margin-top: 0.5rem;
    }

    .productsetcontent h4 {
        min-height: auto !important;
        margin: 12px 0 !important;
        font-size: 13px !important;
        line-height: 1.35;
    }

    .productsetcontent h5 {
        min-height: 32px;
    }

    .card-order {
        height: 100%;
        border-radius: 14px;
    }

    .pos-summary-column .body_space {
        padding: 16px 16px 0;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .pos-summary-column .form-check.position-absolute {
        position: static !important;
        margin: 0 !important;
    }

    .pos-summary-column .gst-header {
        margin-bottom: 0 !important;
        justify-content: space-between !important;
        align-items: center !important;
        gap: 10px;
        flex-wrap: wrap;
    }

    .pos-summary-column .gst-header .d-flex,
    .pos-summary-column #gst-tax-type {
        gap: 12px;
        flex-wrap: wrap;
        justify-content: flex-start;
    }

    .pos-summary-column .custom-radio-label {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin: 0 !important;
        font-size: 11px;
        white-space: nowrap;
    }

    .pos-summary-column .row {
        --bs-gutter-x: 0.75rem;
    }

    .pos-summary-column .select2-container,
    .pos-summary-column .select2-container .selection,
    .pos-summary-column .search_custom_product,
    .pos-summary-column .form-control {
        width: 100% !important;
    }

    .pos-summary-column .form-control,
    .pos-summary-column .select2-container--default .select2-selection--single {
        min-height: 36px;
        font-size: 12px;
        border-radius: 8px;
    }

    .pos-summary-column .select2-container--default .select2-selection--single {
        display: flex;
        align-items: center;
        border: 1px solid #dfe5ef;
    }

    .pos-summary-column .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 34px;
        padding-left: 11px;
        padding-right: 28px;
        font-size: 12px;
    }

    .pos-summary-column .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 34px;
    }

    .pos-summary-column label {
        font-size: 11px;
        margin-bottom: 4px;
    }

    .pos-summary-column .card-body.pt-0 {
        padding-left: 0;
        padding-right: 0;
    }

    .pos-summary-column .totalitem {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        margin-bottom: 12px;
        border: 1px solid #e8edf5;
        border-radius: 10px;
        background: #fafbfd;
    }

    .pos-summary-column .totalitem h4,
    .pos-summary-column .totalitem a {
        margin: 0;
        font-size: 11px;
    }

    .pos-summary-column .product-table {
        height: auto;
        max-height: 250px;
        overflow-y: auto;
        padding-right: 4px;
    }

    .pos-summary-column .split-card {
        margin-bottom: 8px;
    }

    .pos-summary-column .product-table::-webkit-scrollbar {
        width: 6px;
    }

    .pos-summary-column .product-table::-webkit-scrollbar-thumb {
        background: #d5dceb;
        border-radius: 999px;
    }

    .pos-summary-column .product-lists {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 10px;
        align-items: center;
        margin-bottom: 10px;
        padding: 10px;
        border: 1px solid #e8edf5;
        border-radius: 12px;
        background: #fff;
    }

    .pos-summary-column .product-lists li {
        width: auto !important;
        margin: 0 !important;
    }

    .pos-summary-column .product-lists li:first-child {
        min-width: 0;
    }

    .pos-summary-column .product-lists li.price {
        grid-column: 2;
        grid-row: 1;
        align-self: start;
    }

    .pos-summary-column .product-lists li:last-child {
        grid-column: 2;
        grid-row: 2;
        justify-self: end;
        align-self: end;
    }

    .pos-summary-column .product-lists .productimg {
        display: flex;
        align-items: left;
        width: 100%;
    }

    .pos-summary-column .product-lists .productimgs {
        width: 54px;
        height: 54px;
        margin: 0;
    }

    .pos-summary-column .product-lists .productimgs img {
        width: 54px;
        height: 54px;
        object-fit: contain;
        border: 1px solid #edf1f7;
        border-radius: 10px;
        padding: 4px;
        background: #fff;
    }

    .pos-summary-column .product-lists .productcontet h4 {
        margin: 0 0 8px;
        font-size: 12px !important;
        line-height: 1.4;
        white-space: normal !important;
        word-break: break-word;
    }

    .pos-summary-column .product-lists .productcontet h4 img {
        width: 14px;
        height: 14px;
    }

    .pos-summary-column .input-groups {
        display: inline-flex;
        align-items: center;
        border: 1px solid #dfe5ef;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
    }

    .pos-summary-column .input-groups .button,
    .pos-summary-column .input-groups .quantity-field {
        height: 30px;
        border: 0;
        font-size: 12px;
    }

    .pos-summary-column .input-groups .button {
        width: 28px;
        background: #f5f7fb;
    }

    .pos-summary-column .input-groups .quantity-field {
        width: 34px;
        text-align: center;
        padding: 0;
    }

    .pos-summary-column .price-field {
        width: 86px !important;
        min-width: 86px;
        height: 34px;
        padding: 4px 8px;
        font-size: 12px;
        border-radius: 8px;
    }

    .body_space_two {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }

    .setvalue {
        margin: 14px 0 16px !important;
        padding: 12px 14px;
        border: 1px solid #e8edf5;
        border-radius: 12px;
        background: #fafbfd;
    }

    .setvalue ul {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .setvalue ul li {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid #eceff5;
    }

    .setvalue ul li:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .setvalue ul li h5,
    .setvalue ul li h6 {
        margin: 0;
        font-size: 12px;
    }

    .setvalue .error-message-container {
        display: block;
        padding-top: 10px;
        border-bottom: 0;
    }

    .pos-summary-column #labour-items-container {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 10px;
    }

    .pos-summary-column .labour-item-row {
        --bs-gutter-x: 0.5rem;
        margin-bottom: 0 !important;
        align-items: center !important;
    }

    .pos-summary-column .labour-item-row .col-md-4,
    .pos-summary-column .labour-item-row .col-md-3,
    .pos-summary-column .labour-item-row .col-md-2 {
        display: flex;
        align-items: center;
    }

    .pos-summary-column .labour-qty,
    .pos-summary-column .labour-price {
        margin: 0 !important;
        width: 100% !important;
    }

    .pos-summary-column .labour-item-row .d-flex.align-items-center.gap-2 {
        width: 100%;
        gap: 8px !important;
    }

    .pos-summary-column .labour-item-row .labour-action.d-none.d-md-flex {
        display: flex !important;
        justify-content: flex-end !important;
    }

    .pos-summary-column .labour-item-row .btn {
        width: 36px !important;
        height: 36px !important;
        min-width: 36px;
    }

    .pos-summary-column #remarks {
        min-height: 82px;
        resize: none;
    }

    .pos-summary-column .payment_panel {
        position: sticky;
        bottom: 12px;
        width: 100%;
        margin-top: 10px;
        padding: 10px;
        border: 1px solid #e8edf5;
        border-radius: 14px;
        background-color: #fff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
    }

    .pos-summary-column .payment_panel .setvaluecash {
        margin-bottom: 10px;
    }

    .pos-summary-column .payment_panel .setvaluecash ul {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .pos-summary-column .payment_panel .setvaluecash ul .row {
        --bs-gutter-x: 0.5rem;
        margin: 0;
    }

    .pos-summary-column .payment_panel .setvaluecash ul .col-4 {
        padding-left: 0.25rem;
        padding-right: 0.25rem;
    }

    .pos-summary-column .payment_panel .setvaluecash ul li {
        margin: 0;
    }

    .pos-summary-column .payment_panel .setvaluecash ul li a {
        min-height: 54px;
        padding: 8px 4px;
        font-size: 10px;
        line-height: 1.2;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        border-radius: 8px;
        background: #fff;
    }

    .pos-summary-column .payment_panel .setvaluecash ul li a svg {
        width: 14px;
        height: 14px;
    }

    .pos-summary-column .payment_panel #cashOnlineBox {
        padding: 10px;
        border: 1px solid #e8edf5;
        border-radius: 10px;
        background: #fafbfd;
    }

    .pos-summary-column .payment_panel .error_peymentmethod {
        display: block;
        margin-top: 8px;
        font-size: 12px;
    }

    .pos-summary-column .payment_panel .btn-totallabel {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 10px;
        background: #2f198a;
        color: #fff;
    }

    .pos-summary-column .payment_panel .btn-totallabel h5,
    .pos-summary-column .payment_panel .btn-totallabel h6 {
        margin: 0;
        font-size: 12px;
        color: inherit;
    }
}
.product-table {
    height: 50vh !important;
    overflow: auto;
}

/* ===== Mobile Configurator Fix ===== */
@media screen and (max-width: 767px) {
    /* Prevent horizontal overflow / white space on right side */
    html, body {
        overflow-x: hidden;
        max-width: 100%;
    }

    .content,
    .content > .row,
    .card-body {
        overflow-x: hidden;
        /* max-width: 100%; */
    }

    /* Make configurator top-row labels + selects stack properly */
    #configurator-form .row > div[class*="col-12"],
    #configurator-form .row > div[class*="col-6"] {
        display: flex;
        flex-direction: column;
    }

    #configurator-form .form-label {
        display: block;
        margin-bottom: 4px;
        font-size: 13px;
    }

    #configurator-form .select2-container,
    #configurator-form .form-control {
        width: 100% !important;
    }

    #configurator-form .select2-container .selection,
    #configurator-form .select2-container .select2-selection {
        width: 100% !important;
    }

    /* Payment panel should not be sticky/fixed on mobile — stay in document flow */
    .pos-summary-column .payment_panel,
    .payment_panel {
        position: static !important;
        bottom: auto !important;
        width: 100% !important;
        margin-left: 0 !important;
        margin-top: 12px;
    }
}
    </style>
    <div class="content">
        <div class="page-header d-flex justify-content-between align-items-center">
            <div class="page-title">
                <h4>Home Automation</h4>
            </div>
            <div>
                <a href="{{ route('sales.list') }}" class="btn btn-secondary shadow-sm" style="background-color: #2f198a; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-weight: 500;">
                    <i class="fas fa-arrow-left me-2"></i>Back
                </a>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-sm-12 tabs_wrapper pos-products-column">
                <div class="card card-order">
                    <div class="card-body" style="padding: 15px;">
                        <h5 class="mb-3">Multi-Product Configurator</h5>
                        
                        <div id="configurator-form">
                            <!-- Quotation Name & Product Selection Flow -->
                            <div class="row mb-2">
                                <!-- Quotation Name removed -->
                                <div class="col-6 col-md-2 mb-2">
                                    <label class="form-label"> Series <span class="text-danger">*</span></label>
                                    <select id="conf_series" class="form-control select2">
                                        <option value="">Select Series</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" data-name="{{ $category->name }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6 col-md-2 mb-2">
                                    <label class="form-label"> Material <span class="text-danger">*</span></label>
                                    <select id="conf_material" class="form-control select2">
                                        <option value="">Select Material</option>
                                        @foreach($materials as $material)
                                            <option value="{{ $material->name }}" data-id="{{ $material->id }}">{{ $material->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6 col-md-2 mb-2">
                                    <label class="form-label"> Module <span class="text-danger">*</span></label>
                                    <select id="conf_module" class="form-control select2" disabled>
                                        <option value="">Select Material first</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-2 mb-2" id="child-module-container" style="display:none;">
                                    <label class="form-label"> Child Module</label>
                                    <select id="conf_child_module" class="form-control select2">
                                        <option value="">Select Child Module</option>
                                    </select>
                                </div>
                                <!-- Socket removed -->
                                <div class="col-6 col-md-2 mb-2">
                                    <label class="form-label"> Qty <span class="text-danger">*</span></label>
                                    <input type="number" id="conf_qty" class="form-control" value="1" min="1">
                                </div>
                                <div class="col-6 col-md-2 mb-2">
                                    <label class="form-label"> Price <span class="text-danger">*</span></label>
                                    <input type="number" id="conf_price" class="form-control" step="1" value="0" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                                </div>
                            </div>
                            
                            <!-- Custom Configuration Fields for Order -->
                            <hr class="mt-4 mb-3">
                            <h5 class="mb-2" >Configuration Details</h5>
                            
                            <!-- Switches -->
                            <div class="row mb-2">
                                 <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">6A SW</label>
                                    <input type="number" id="conf_switches_6a" class="form-control" min="0" placeholder="0">
                                </div>
                                 <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">Switch (16A)</label>
                                    <input type="number" id="conf_switches_16a" class="form-control" min="0" placeholder="0">
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" title="2Way Switches (HV HW Relay)">TW SW</label>
                                    <input type="number" id="conf_2way_switches" class="form-control" min="0" placeholder="0">
                                </div>
                                <!-- <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" title="Heavy (HV) Switches (HV Relay)">HV Switch</label>
                                    <input type="number" id="conf_heavy_switches" class="form-control" min="0" placeholder="0">
                                </div> -->
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">Curtain Switch</label>
                                    <input type="number" id="conf_curtain_switches" class="form-control" min="0" placeholder="0">
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">2DIM SW</label>
                                    <input type="number" id="conf_dimmer_switches" class="form-control" min="0" placeholder="0">
                                </div>
                            
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" title="Socket (6A) (1-Socket)">Socket (6A)</label>
                                    <input type="number" id="conf_socket_6a" class="form-control" min="0" placeholder="0">
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" title="Socket (16A) (E-Socket)">Socket (16A)</label>
                                    <input type="number" id="conf_socket_16a" class="form-control" min="0" placeholder="0">
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">Fan Regulator</label>
                                    <input type="number" id="conf_fan_regulator" class="form-control" min="0" placeholder="0">
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">Door Bell</label>
                                    <input type="number" id="conf_door_bell" class="form-control" min="0" placeholder="0">
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">SC</label>
                                    <input type="number" id="conf_scene_controller" class="form-control" min="0" placeholder="0">
                                </div>
                            
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">Panel Color</label>
                                    <select id="conf_panel_color" class="form-control select2">
                                        <option value="">Select Panel Color</option>
                                        <option value="Black">Black</option>
                                        <option value="White">White</option>
                                        <option value="Gold">Gold</option>
                                        <option value="Royal Blue">Royal Blue</option>
                                        <option value="Light Gray">Light Gray</option>
                                        <option value="Gray">Gray</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">Frame Color</label>
                                    <select id="conf_frame_color" class="form-control select2">
                                        <option value="">Select Frame Color</option>
                                        <option value="Chrome">Chrome</option>
                                        <option value="Gold">Gold</option>
                                        <option value="Rose Gold">Rose Gold</option>
                                        <option value="Black">Black</option>
                                        <option value="Silver">Silver</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">Icon Color</label>
                                    <select id="conf_icon_color" class="form-control select2">
                                        <option value="DC" selected>DC</option>
                                        <option value="RGB">RGB</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">Digital Door Lock</label>
                                    <select id="conf_door_lock" class="form-control select2">
                                        <option value="">Select Option</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                        <option value="Fingerprint / Biometric">Fingerprint / Biometric</option>
                                        <option value="RFID / Key Card">RFID / Key Card</option>
                                        <option value="Password / Keypad">Password / Keypad</option>
                                        <option value="Smart / App Controlled">Smart / App Controlled</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">Room</label>
                                    <select id="conf_room" class="form-control select2">
                                        <option value="">Select Room</option>
                                        <option value="Living Room">Living Room</option>
                                        <option value="Master Bedroom">Master Bedroom</option>
                                        <option value="Guest Bedroom">Guest Bedroom</option>
                                        <option value="Kids Bedroom">Kids Bedroom</option>
                                        <option value="Kitchen">Kitchen</option>
                                        <option value="Dining Room">Dining Room</option>
                                        <option value="Bathroom">Bathroom</option>
                                        <option value="Hall">Hall</option>
                                        <option value="Balcony">Balcony</option>
                                        <option value="Office / Study">Office / Study</option>
                                        <option value="Home Theater">Home Theater</option>
                                        <option value="Garage">Garage</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">Location</label>
                                    <input type="text" id="conf_location_room" class="form-control" placeholder="Location">
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">Custom Icon Selection</label>
                                    <select id="conf_custom_icon" class="form-control select2">
                                        <option value="">Select Option</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No" selected>No</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">Technology</label>
                                    <select id="conf_technology" class="form-control select2">
                                        <option value="">Select Tech</option>
                                        @foreach($connectivities as $connectivity)
                                            <option value="{{ $connectivity->connectivity_name }}">{{ $connectivity->connectivity_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">Curtain Motor</label>
                                    <select id="conf_curtain_motor" class="form-control select2">
                                        <option value="">Select Option</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">Type</label>
                                    <select id="conf_curtain_type" class="form-control select2">
                                        <option value="">Select Type</option>
                                        <option value="American">American</option>
                                        <option value="Arabian">Arabian</option>
                                        <option value="Roller">Roller</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">Capacity</label>
                                    <select id="conf_curtain_capacity" class="form-control select2">
                                        <option value="">Select Capacity</option>
                                        <option value="1.2nm">1.2nm</option>
                                        <option value="2.5nm">2.5nm</option>
                                        <option value="3nm">3nm</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">Curtain Track Type</label>
                                    <select id="conf_curtain_track_type" class="form-control select2">
                                        <option value="">Select Track Type</option>
                                        <option value="Imported Track">Imported Track</option>
                                        <option value="Imported Ripple Track">Imported Ripple Track</option>
                                        <option value="Super Silent Track">Super Silent Track</option>
                                        <option value="Super Silent Ripple Track">Super Silent Ripple Track</option>
                                        <option value="Manual Hand Bending Track">Manual Hand Bending Track</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label">Track Size (Feet)</label>
                                    <input type="text" id="conf_track_size" class="form-control" placeholder="Feet">
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label  d-md-block">&nbsp;</label>
                                    <button type="button" id="btn-add-configured-product" class="btn btn-primary w-100" style="background-color: #1b2850; border-color: #1b2850; padding: 6px 15px; font-size: 14px; height: 40px;">
                                        + Save 
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-sm-12 pos-summary-column">

                <div class="card card-order">
                    <div class="card-body body_space">
                        @php
                            $user = auth()->user();
                        @endphp
                        @php
                            $subAdminId = session('selectedSubAdminId');
                            // Ensure $role is set - use from controller if available, otherwise get from auth
                            if (empty($role ?? '')) {
                                $role = Auth::user()->role ?? '';
                            }
                        @endphp

                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                           @if (($subAdminId == 1 && $role == 'admin') || $role == 'staff')
                                <div class="d-flex" style="gap: 15px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="quotationToggle" value="quotation">
                                        <label class="form-check-label" for="quotationToggle">Quotation</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="homeQuotationToggle" value="home_quotation">
                                        <label class="form-check-label" for="homeQuotationToggle">Home Automation</label>
                                    </div>
                                </div>
                            @endif
                            <div class="gst-header mt-2 mt-md-0" style="display: flex; align-items: center;">
                                <div class="d-flex align-items-center">
                                    <label class="custom-radio-label" style="margin-right: 1rem;">
                                        <input type="radio" name="gst_option" id="without_gst" value="without" checked />
                                        Without GST
                                    </label>

                                    <label class="custom-radio-label">
                                        <input type="radio" name="gst_option" id="with_gst" value="with" />
                                        With GST
                                    </label>
                                </div>
                            </div>
                        </div>                   </div>
                        <div id="gst-tax-type" class="gst-tax-type">
                            <label class="custom-radio-label" style="margin-right: 1rem;">
                                <input type="radio" name="gst_tax_mode" id="in_state_gst" value="in_state" checked />
                                In State GST
                            </label>
                            <label class="custom-radio-label">
                                <input type="radio" name="gst_tax_mode" id="out_state_gst" value="out_state" />
                                Out State GST
                            </label>
                        </div>
                        <div class="row">

                            <div class="col-lg-12">
                                <div
                                    class="header-search d-flex align-items-center position-relative me-3 mb-3 search_custom_product d-none">
                                    <!-- Search Icon -->
                                    <img src="{{ env('ImagePath') . '/admin/assets/img/icons/search.svg' }}" alt="Search"
                                        style="position: absolute; left: 12px; width: 18px; height: 18px; z-index: 10; opacity: 0.6;">

                                    <!-- Input Field -->
                                    <input type="text" id="customerSearch1"
                                        class="form-control form-control-sm rounded px-3 ps-5" placeholder="Search..."
                                        autocomplete="off" style="height: 38px; font-size: 14px;">

                                    <!-- Search Results -->
                                    <div id="searchResults1"
                                        class="list-group bg-white position-absolute rounded shadow mt-1 w-100"
                                        style="z-index: 1050; max-height: 300px; overflow-y: auto; display: none; top: 100%; left: 0;">
                                    </div>
                                </div>
                                <div class="row mb-3" style="margin:5px;">
                                    <!-- Customer Name -->
                                    <div class="col-6 col-md-6">
                                        <label class="form-label mb-1" style="font-size:13px; font-weight:500;">Customer Name</label>
                                        <select id="customer_name" name="customer_name" style="z-index:1; width:100%;"
                                            class="form-control select2">
                                            <option value="">Select Customer</option>
                                            @foreach ($customers as $username)
                                                <option value="{{ $username->id }}"
                                                    data-phone="{{ $username->phone }}">
                                                    {{ $username->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <span class="error_customername text-danger"></span>
                                    </div>

                                    <!-- Customer Phone -->
                                    <div class="col-6 col-md-6">
                                        <label class="form-label mb-1" style="font-size:13px; font-weight:500;">Customer Phone</label>
                                        <input type="tel" id="customer_phone" class="form-control"
                                            placeholder="Customer number" name="customer_phone">
                                        <span class="error_customerphone text-danger"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                            document.getElementById('customer_name').addEventListener('change', function() {
                                var phone = this.options[this.selectedIndex].getAttribute('data-phone');
                                document.getElementById('customer_phone').value = phone || '';
                            });
                        </script>

                        <!-- Labour Items Data -->
                        <script>
                            var labourItems = [
                                @foreach($labourItems as $item)
                                    { id: {{ $item->id }}, name: "{{ $item->item_name }}", price: {{ $item->price }} },
                                @endforeach
                            ];

                            // Pass PHP variables to JavaScript
                            var subAdminId = {{ $subAdminId ?? 0 }};
                            var userRole = "{{ $role ?? '' }}";
                            console.log('Global userRole initialized at line 357:', userRole);
                        </script>
                        <!-- End Labour Items Data -->

                        <div class="split-card">

                        </div>
                        <div class="card-body pt-0">
                            <div class="totalitem">
                                <h4>Total items : 4</h4>
                                <a href="javascript:void(0);" class="clear_items">Clear all</a>
                            </div>
                            <div class="product-table">

                            </div>
                        </div>
                        <div class="split-card">
                        </div>
                        <div class="card-body pt-0 pb-2 body_space_two">
                            {{-- @dd($subAdminId) --}}
                            @if ($subAdminId == 1)
                            <!-- Labour Items Section -->
                            <div class="col-lg-12 mb-3 d-none" id="labour-section-wrapper">
                                <div class="select-split">
                                    <div class="select-group w-100">
                                        <hr>
                                        <h5 style=" font-weight: 600; font-size: 19px; ">Labour Items</h5>
                                        <div id="labour-items-container">
                                            <!-- Labour items will be added here dynamically -->
                                        </div>
                                        <!-- <button type="button" class="btn btn-primary mt-2" id="add-labour-item">
                                            <i class="fas fa-plus"></i> Add Labour Item
                                        </button> -->
                                        <hr>
                                    </div>
                                </div>
                            </div>
                            <!-- End Labour Items Section -->
                            @endif
                            <div class="row">
                            <div class="col-lg-6">
                                <div class="select-split ">
                                    <div class="select-group w-100">
                                        <label for="discount">Discount (%)</label>
                                        <input type="number" class="form-control" placeholder="Discount %" name="discount"
                                            id="discount">
                                        <span class="error_discount"></span>
                                    </div>
                                </div>
                            </div> 
                            <div class="col-lg-6">
                                <div class="select-split ">
                                    <div class="select-group w-100">
                                        <div class="d-flex justify-content-between align-items-center res">
                                            <label for="shipping" class="mb-0">Shipping Cost</label>
                                            <div class="d-flex gap-3 align-items-center">
                                                @if ($subAdminId == 1)
                                                <div style="cursor: pointer;" id="add-labour-item">
                                                    <span style="color: #495057; font-size: 14px; font-weight: 500;">Labour</span> 
                                                    <span style="border: 1px solid #1b2850; border-radius: 4px; padding: 1px 6px; color: #1b2850; margin-left: 5px;">+</span>
                                                </div>
                                                @endif
                                                <div style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#remarksModal">
                                                    <span style="color: #495057; font-size: 14px; font-weight: 500;">Remarks</span> 
                                                    <span style="border: 1px solid #1b2850; border-radius: 4px; padding: 1px 6px; color: #1b2850; margin-left: 5px;">+</span>
                                                </div>
                                            </div>
                                        </div>
                                        <input type="number" class="form-control" placeholder="Shipping Cost." name="shipping"
                                            id="shipping">
                                        <span class="error_shipping"></span>
                                    </div>
                                </div>
                            </div>
                            </div>
                              <div class="col-lg-12 d-none">
                                <div class="select-split ">
                                    <div class="select-group w-100">
                                        <label for="remarks">Remarks (Optional)</label>
                                        <textarea class="form-control" name="remarks" id="remarks" rows="4" cols="50" placeholder="Enter remarks"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="setvalue" style="margin-bottom: 10px;">
                                <ul>
                                    <li>

                                        <h5>Subtotal</h5>
                                        <h6 style="color: green;">
                                            @if ($currency_position === 'right')
                                                <span class="subtotal-value">0.00</span>{{ $currency_symbol }}
                                            @else
                                                {{ $currency_symbol }}<span class="subtotal-value">0.00</span>
                                            @endif
                                        </h6>
                                        <input type="hidden" name="subtotal" value="" class="tax-hidden">
                                    </li>

                                    <li>
                                        <h5>Discount Amount</h5>
                                        <h6 class="discount-amount">
                                            @if ($currency_position === 'right')
                                                <span>0.00</span>{{ $currency_symbol }}
                                            @else
                                                {{ $currency_symbol }}<span>0.00</span>
                                            @endif
                                        </h6>
                                        <input type="hidden" name="discount_amount" value="0.00" class="tax-hidden">
                                    </li>

                                    <li>
                                        <h5>Price After Discount</h5>
                                        <h6 class="price-after-discount">
                                            @if ($currency_position === 'right')
                                                <span>0.00</span>{{ $currency_symbol }}
                                            @else
                                                {{ $currency_symbol }}<span>0.00</span>
                                            @endif
                                        </h6>
                                        <input type="hidden" name="price_after_discount" value="0.00" class="tax-hidden">
                                    </li>

                                    

                                    @foreach ($taxRates as $tax)
                                        <li class="taxList tax-line" data-tax-name="{{ strtoupper($tax->tax_name) }}">
                                            <h5>{{ $tax->tax_name }} ({{ $tax->tax_rate }}%) Tax</h5>
                                            <h6 class="tax-value" data-rate="{{ $tax->tax_rate }}"
                                                data-tax-name="{{ strtoupper($tax->tax_name) }}"
                                                data-symbol="{{ $currency_symbol }}"
                                                data-position="{{ $currency_position }}">
                                                @if ($currency_position === 'right')
                                                    <span>0.00</span>{{ $currency_symbol }}
                                                @else
                                                    {{ $currency_symbol }}<span>0.00</span>
                                                @endif
                                            </h6>
                                        </li>
                                    @endforeach
                                    <li class="labour-cost-row" style="display: none;">
                                        <h5>Labour Cost</h5>
                                        <h6 class="labour-cost-value">
                                            @if ($currency_position === 'right')
                                                <span>0.00</span>{{ $currency_symbol }}
                                            @else
                                                {{ $currency_symbol }}<span>0.00</span>
                                            @endif
                                        </h6>
                                    </li>

                                    <li class="shipping-cost">
                                        <h5>Shipping Cost</h5>
                                        <h6>
                                            @if ($currency_position === 'right')
                                                <span class="shipping-amount">0.00</span>{{ $currency_symbol }}
                                            @else
                                                {{ $currency_symbol }}<span class="shipping-amount">0.00</span>
                                            @endif
                                        </h6>
                                        <input type="hidden" name="shipping_display" value="0.00" class="tax-hidden">
                                    </li>

                                    <li class="total-value">
                                        <h5>Total</h5>
                                        <h6>
                                            @if ($currency_position === 'right')
                                                <span class="total-amount">0.00</span>{{ $currency_symbol }}
                                            @else
                                                {{ $currency_symbol }}<span class="total-amount">0.00</span>
                                            @endif
                                        </h6>
                                        <input type="hidden" name="total" value="" class="tax-hidden">
                                    </li>

                                    <li class="error-message-container">
                                        <span class="error_total" style="color:red; display:none;"></span>
                                    </li>
                                </ul>
                            </div>
                            <div class="payment_panel" id="paymentPanel">
                                <div class="setvaluecash">
                                    <ul>
                                        <div class="row">
                                            <div class="col-4 mb-2">
                                                <li class="w-100">
                                                    <a href="javascript:void(0);" class="paymentmethod w-100 text-center">
                                                        <input type="radio" name="payment_method" value="pending" hidden>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            fill="#1b2850" class="bi bi-cash" viewBox="0 0 16 16">
                                                            <path d="M8 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4" />
                                                            <path
                                                                d="M0 4a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1zm3 0a2 2 0 0 1-2 2v4a2 2 0 0 1 2 2h10a2 2 0 0 1 2-2V6a2 2 0 0 1-2-2z" />
                                                        </svg>
                                                        Pay Later
                                                    </a>
                                                </li>
                                            </div>
                                            <div class="col-4 mb-2">
                                                <li class="w-100">
                                                    <a href="javascript:void(0);" class="paymentmethod w-100 text-center">
                                                        <input type="radio" name="payment_method" value="cash" hidden>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            fill="#1b2850" class="bi bi-cash" viewBox="0 0 16 16">
                                                            <path d="M8 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4" />
                                                            <path
                                                                d="M0 4a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1zm3 0a2 2 0 0 1-2 2v4a2 2 0 0 1 2 2h10a2 2 0 0 1 2-2V6a2 2 0 0 1-2-2z" />
                                                        </svg>
                                                        Cash
                                                    </a>
                                                </li>
                                            </div>


                                            <div class="col-4 mb-2">
                                                <li class="w-100">
                                                    <a href="javascript:void(0);" class="paymentmethod w-100 text-center">
                                                        <input type="radio" name="payment_method" value="debit card" hidden>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            fill="#1b2850" class="bi bi-credit-card" viewBox="0 0 16 16">
                                                            <path
                                                                d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v1h14V4a1 1 0 0 0-1-1zm13 4H1v5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1z" />
                                                            <path
                                                                d="M2 10a1 1 0 0 1 1-1h1a1 1 0 0 1 1 1v1a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z" />
                                                        </svg>
                                                        Debit
                                                    </a>
                                                </li>
                                            </div>
                                            <div class="col-4 mb-2">
                                                <li class="w-100">
                                                    <a href="javascript:void(0);" class="paymentmethod w-100 text-center">
                                                        <input type="radio" name="payment_method" value="cash+online" hidden>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            fill="#1b2850" class="bi bi-cash" viewBox="0 0 16 16">
                                                            <path d="M8 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4" />
                                                            <path
                                                                d="M0 4a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1zm3 0a2 2 0 0 1-2 2v4a2 2 0 0 1 2 2h10a2 2 0 0 1 2-2V6a2 2 0 0 1-2-2z" />
                                                        </svg>
                                                        Cash+Online
                                                    </a>
                                                </li>
                                            </div>

                                            <div class="col-4 mb-2">
                                                <li class="w-100">
                                                    <a href="javascript:void(0);" class="paymentmethod w-100 text-center">
                                                        <input type="radio" name="payment_method" value="scan" hidden>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            fill="#1b2850" class="bi bi-qr-code-scan" viewBox="0 0 16 16">
                                                            <path
                                                                d="M0 .5A.5.5 0 0 1 .5 0h3a.5.5 0 0 1 0 1H1v2.5a.5.5 0 0 1-1 0zm12 0a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-1 0V1h-2.5a.5.5 0 0 1-.5-.5M.5 12a.5.5 0 0 1 .5.5V15h2.5a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5v-3a.5.5 0 0 1 .5-.5m15 0a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1 0-1H15v-2.5a.5.5 0 0 1 .5-.5M4 4h1v1H4z" />
                                                            <path d="M7 2H2v5h5zM3 3h3v3H3zm2 8H4v1h1z" />
                                                            <path d="M7 9H2v5h5zm-4 1h3v3H3zm8-6h1v1h-1z" />
                                                            <path
                                                                d="M9 2h5v5H9zm1 1v3h3V3zM8 8v2h1v1H8v1h2v-2h1v2h1v-1h2v-1h-3V8zm2 2H9V9h1zm4 2h-1v1h-2v1h3zm-4 2v-1H8v1z" />
                                                            <path d="M12 9h2V8h-2z" />
                                                        </svg>
                                                        Scan
                                                    </a>
                                                </li>
                                            </div>
                                            <div class="col-4 mb-2">
                                                <!-- Cheque Payment Option -->
                                                <li class="w-100">
                                                    <a href="javascript:void(0);" class="paymentmethod w-100 text-center">
                                                        <input type="radio" name="payment_method" value="cheque" hidden>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            fill="#1b2850" class="bi bi-wallet2" viewBox="0 0 16 16">
                                                            <path d="M12.136.326A1.5 1.5 0 0 1 13 1.78V3h.5A1.5 1.5 0 0 1 15 4.5v9a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 1 13.5v-9A1.5 1.5 0 0 1 2.5 3H3V1.78a1.5 1.5 0 0 1 .864-1.456.5.5 0 0 1 .27-.054.5.5 0 0 1 .27.054c.18.1 1.223.628 1.835.977a.5.5 0 0 1 .148.575c-.065.244-.1.5-.1.755 0 .255.035.51.1.755a.5.5 0 0 1-.148.575c-.612.35-.655.877-.18 1.12.184.095.4.14.62.14.22 0 .436-.045.62-.14.475-.243.432-.77.18-1.12a.5.5 0 0 1 .148-.575c.065-.244.1-.5.1-.755 0-.255-.035-.51-.1-.755a.5.5 0 0 1 .148-.575c.612-.35.655-.877.18-1.12-.184-.095-.4-.14-.62-.14-.22 0-.436.045-.62.14-.475.243-.432.77-.18 1.12a.5.5 0 0 1-.148.575c-.065.244-.1.5-.1.755 0 .255.035.51.1.755a.5.5 0 0 1-.148.575c-.612.35-.655.877-.18 1.12.184.095.4.14.62.14.22 0 .436-.045.62-.14.475-.243.432-.77.18-1.12a.5.5 0 0 1 .148-.575c.065-.244.1-.5.1-.755 0-.255-.035-.51-.1-.755a.5.5 0 0 1 .148-.575c.612-.35.655-.877.18-1.12-.184-.095-.4-.14-.62-.14-.22 0-.436.045-.62.14z"/>
                                                            <path d="M3.5 4a.5.5 0 0 0-.5.5v9a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5h-7zM4 4.5v3h6v-3H4zm0 4v3h4v-3H4z"/>
                                                        </svg>
                                                        Cheque
                                                    </a>
                                                </li>
                                            </div>
                                        </div>
                                    </ul>
                                    <div id="cashOnlineBox" style="display:none; margin-top:10px;">
                                        <div class="form-group">
                                            <label>Cash Amount</label>
                                            <input type="number" class="form-control" id="cashAmount"
                                                placeholder="Enter Cash Amount" placeholder="0">
                                        </div>
                                        <div class="form-group">
                                            <label>Online Amount</label>
                                            <input type="number" class="form-control" id="onlineAmount"
                                                placeholder="Enter Online Amount" value="0" readonly>
                                        </div>
                                    </div>
                                    <span class="error_peymentmethod"></span>
                                </div>

                                <div class="btn-totallabel">
                                    <h6 id="total-amount-label">Total Amount : ₹00.00</h6>
                                    <h5 id="pay-now-btn-text">
                                        {{-- Pay Now --}}
                                        Generate Automation
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16" style="margin-bottom: 0.1rem;">
                                            <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8" />
                                        </svg>
                                    </h5>
                                </div>
                                <script>
    // document.addEventListener('DOMContentLoaded', function () {
    //     const quotationCheckbox = document.getElementById('quotationToggle');
    //     const totalAmountLabel = document.getElementById('total-amount-label');
    //     const payBtnText = document.getElementById('pay-now-btn-text');
    //     const setvaluecash = document.querySelector('.setvaluecash');
    //     function quotationToggleUI() {
    //         if (quotationCheckbox && quotationCheckbox.checked) {
    //             // Hide only setvaluecash (payment methods)
    //             if(setvaluecash) setvaluecash.style.display = 'none';
    //             // if(totalAmountLabel) totalAmountLabel.style.display = 'none';
    //             // if(payBtnText) payBtnText.innerHTML = 'Submit';
    //         } else {
    //             if(setvaluecash) setvaluecash.style.display = '';
    //             if(totalAmountLabel) totalAmountLabel.style.display = '';
    //             if(payBtnText) payBtnText.innerHTML = 'Pay Now <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16" style="margin-bottom: 0.1rem;"><path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/></svg>';
    //         }
    //     }
    //     if(quotationCheckbox) {
    //         quotationCheckbox.addEventListener('change', quotationToggleUI);
    //         quotationToggleUI();
    //     }
    // });
</script>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Remarks Modal -->
        <div class="modal fade" id="remarksModal" tabindex="-1" aria-labelledby="remarksModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="remarksModalLabel">Add Remarks</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">x</button>
                    </div>
                    <div class="modal-body">
                        <textarea class="form-control" id="modalRemarksText" rows="4" placeholder="Enter remarks"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="saveRemarksBtn" style="background-color: #2f198a; color: white; border: none;">Save</button>
                    </div>
                </div>
            </div>
        </div>
    @endsection
    @push('js')
        <script>
            let selectedItems = new Map();
            const quotationCheckbox = document.getElementById('quotationToggle');
            const homeQuotationCheckbox = document.getElementById('homeQuotationToggle');
            const paymentPanel = document.getElementById('paymentPanel');
            const setvaluecash = document.querySelector('.setvaluecash');

            const togglePaymentPanel = () => {
                if (!paymentPanel) return;

                const isQuotation = (quotationCheckbox && quotationCheckbox.checked) || (homeQuotationCheckbox && homeQuotationCheckbox.checked);

                if (isQuotation) {
                    // Hide all payment options when quotation is selected
                     if(setvaluecash) setvaluecash.style.display = 'none';
                    $("input[name='payment_method']").prop("checked", false);
                    $(".paymentmethod").removeClass("active");
                    $("#cashOnlineBox").slideUp();
                } else {
                    if(setvaluecash) setvaluecash.style.display = 'block';
                }
            };

            if (quotationCheckbox) {
                quotationCheckbox.addEventListener('change', togglePaymentPanel);
            }
            if (homeQuotationCheckbox) {
                homeQuotationCheckbox.addEventListener('change', togglePaymentPanel);
            }
            togglePaymentPanel(); // set initial state
            document.querySelectorAll('.paymentmethod').forEach(el => {
                el.addEventListener('click', function() {
                    document.querySelectorAll('input[name="payment_method"]').forEach(radio => radio.checked =
                        false);
                    this.querySelector('input[type="radio"]').checked = true;
                    document.querySelectorAll('.paymentmethod').forEach(item => item.classList.remove(
                    'active'));
                    this.classList.add('active');
                });
            });
            $(document).ready(function() {
                $(".paymentmethod").on("click", function() {
                    let value = $(this).find("input[name='payment_method']").val();

                    $("input[name='payment_method']").prop("checked", false);
                    $(this).find("input[name='payment_method']").prop("checked", true);

                    if (value === "cash+online") {
                        $("#cashOnlineBox").slideDown(); // show textboxes
                    } else {
                        $("#cashOnlineBox").slideUp(); // hide textboxes
                    }
                });

                // Remarks Modal Logic
                $('#remarksModal').on('show.bs.modal', function () {
                    $('#modalRemarksText').val($('#remarks').val());
                });

                $('#saveRemarksBtn').on('click', function () {
                    $('#remarks').val($('#modalRemarksText').val());
                    $('#remarksModal').modal('hide');
                });
            });

            $(document).ready(function() {
                selectedItems = new Map();
                var authToken = localStorage.getItem("authToken");

                // Initialize tax rows as hidden on page load
                $(".taxList").hide();

                function formatCurrency(amount, symbol, position) {
                    return position === 'right' ? amount + symbol : symbol + amount;
                }

                function getGstTaxMode() {
                    return $("input[name='gst_tax_mode']:checked").val() || "in_state";
                }

                function getApplicableTaxNames() {
                    return getGstTaxMode() === "out_state" ? ["IGST"] : ["CGST", "SGST"];
                }

                function syncGstTaxModeUI() {
                    const isWithGst = $("#with_gst").is(":checked");

                    if (isWithGst) {
                        $("#gst-tax-type").css("display", "flex");
                    } else {
                        $("#gst-tax-type").hide();
                        $("#in_state_gst").prop("checked", true);
                    }
                }

                function resetTaxDisplay($taxEl) {
                    if ($taxEl.find("span").length) {
                        $taxEl.find("span").text("0.00");
                    } else {
                        const symbol = $taxEl.data("symbol") || '{{ $currency_symbol }}';
                        const position = $taxEl.data("position") || '{{ $currency_position }}';
                        $taxEl.text(formatCurrency("0.00", symbol, position));
                    }
                }

                function updateVisibleTaxRows() {
                    const isWithGst = $("#with_gst").is(":checked");
                    const applicableTaxNames = getApplicableTaxNames();

                    $(".taxList").each(function() {
                        const taxName = String($(this).data("tax-name") || "").trim().toUpperCase();
                        const shouldShow = isWithGst && applicableTaxNames.includes(taxName);
                        $(this).toggle(shouldShow);

                        if (!shouldShow) {
                            resetTaxDisplay($(this).find(".tax-value"));
                        }
                    });
                }

                syncGstTaxModeUI();
                updateVisibleTaxRows();

                // function calculateTotals() {
                //     const firstTaxElement = $(".tax-value").first();
                //     const currencySymbol = firstTaxElement.data("symbol") || '{{ $currency_symbol }}'; // fallback
                //     const currencyPosition = firstTaxElement.data("position") || '{{ $currency_position }}'; // fallback

                //     let subtotal = 0;

                //     // Calculate subtotal from selected items
                //     selectedItems.forEach(function (item) {
                //         const price = parseFloat(item.price.replace(/[^0-9.-]+/g, ""));
                //         subtotal += price * item.quantity;
                //     });

                //     // Update subtotal display
                //     $(".setvalue li:nth-child(1) h6").html(formatCurrency(subtotal.toFixed(2), currencySymbol, currencyPosition));
                //     $("input[name='subtotal']").val(subtotal.toFixed(2));

                //     if (subtotal > 0) {
                //         let totalTax = 0;
                //         let gstOption = $("input[name='gst_option']:checked").val();

                //         // $(".taxList").each(function () {
                //         //     const taxRate = parseFloat($(this).find(".tax-value").data("rate")) / 100;
                //         //     const taxAmount = subtotal * taxRate;

                //         //     const taxEl = $(this).find(".tax-value");
                //         //     const symbol = taxEl.data("symbol") || currencySymbol;
                //         //     const position = taxEl.data("position") || currencyPosition;

                //         //     taxEl.html(formatCurrency(taxAmount.toFixed(2), symbol, position));
                //         //     $(this).show();

                //         //     totalTax += taxAmount;
                //         // });
                //         if (gstOption === "with") {
                //             $(".taxList").each(function () {
                //                 const taxRate = parseFloat($(this).find(".tax-value").data("rate")) / 100;
                //                 const taxAmount = subtotal * taxRate;

                //                 const taxEl = $(this).find(".tax-value");
                //                 const symbol = taxEl.data("symbol") || currencySymbol;
                //                 const position = taxEl.data("position") || currencyPosition;

                //                 taxEl.html(formatCurrency(taxAmount.toFixed(2), symbol, position));
                //                 $(this).show();

                //                 totalTax += taxAmount;
                //             });
                //         } else {
                //             // Hide and reset tax values if GST = without
                //             $(".taxList").hide().find(".tax-value").html(formatCurrency("0.00", currencySymbol, currencyPosition));
                //             totalTax = 0;
                //         }

                //         const discountPercentage = parseFloat($("#discount").val()) || 0;
                //         const discountAmount = subtotal * (discountPercentage / 100);
                //         const priceAfterDiscount = subtotal - discountAmount;
                //         const total = subtotal + totalTax - discountAmount;
                //         $("#onlineAmount").val(total.toFixed(2));

                //         // $("input[name='payment_method']").on("change", function(){
                //         //     if($(this).val() === "cash+online"){
                //         //         $("#onlineAmount").prop("disabled", true).val(total.toFixed(2)); // default full total
                //         //         $("#cashAmount").val(""); // reset cash
                //         //     }else{
                //         //         $("#onlineAmount").prop("disabled", false).val("");
                //         //         $("#cashAmount").val("");
                //         //     }
                //         // });

                //         $("#cashAmount").on("input", function(){
                //             let cash = parseFloat($(this).val()) || 0;
                //             let remaining = total - cash;

                //             $("#paymentError").remove();

                //             if(remaining < 0){
                //                 $("#cashOnlineBox").append(
                //                     '<span id="paymentError" style="color:red; font-size:13px;">' +
                //                     'Cash cannot be greater than ' +
                //                     formatCurrency(total.toFixed(2), currencySymbol, currencyPosition) +
                //                     '</span>'
                //                 );
                //                 $("#onlineAmount").val(0);
                //             }else{
                //                 $("#onlineAmount").val(remaining.toFixed(2));
                //             }
                //         });

                //         $(".discount-amount").html(formatCurrency(discountAmount.toFixed(2), currencySymbol, currencyPosition));
                //         $("input[name='discount_amount']").val(discountAmount.toFixed(2));

                //         $(".price-after-discount").html(formatCurrency(priceAfterDiscount.toFixed(2), currencySymbol, currencyPosition));
                //         $("input[name='price_after_discount']").val(priceAfterDiscount.toFixed(2));

                //         $(".total-value h6").html(formatCurrency(total.toFixed(2), currencySymbol, currencyPosition));
                //         $(".btn-totallabel h6").html('Total Amount : ' + formatCurrency(total.toFixed(2), currencySymbol, currencyPosition));
                //         $("input[name='total']").val(total.toFixed(2));
                //     } else {
                //         $(".taxList").hide().find("h6").html(formatCurrency("0.00", currencySymbol, currencyPosition));
                //         $(".discount-amount").html(formatCurrency("0.00", currencySymbol, currencyPosition));
                //         $(".price-after-discount").html(formatCurrency("0.00", currencySymbol, currencyPosition));
                //         $(".total-value h6").html(formatCurrency("0.00", currencySymbol, currencyPosition));
                //         $(".btn-totallabel h6").html('Total Amount : ' + formatCurrency("0.00", currencySymbol, currencyPosition));

                //         $("input[name='discount_amount']").val("0.00");
                //         $("input[name='price_after_discount']").val("0.00");
                //         $("input[name='total']").val("0.00");
                //     }

                // }
                window.calculateTotals = function() {
                    const firstTaxElement = $(".tax-value").first();
                    const currencySymbol = firstTaxElement.data("symbol") || '{{ $currency_symbol }}'; // fallback
                    const currencyPosition = firstTaxElement.data("position") ||
                    '{{ $currency_position }}'; // fallback

                    let subtotal = 0;
                    let itemLevelDiscount = 0;

                    // Calculate subtotal from selected items
                    selectedItems.forEach(function(item) {
                        const price = parseFloat(String(item.price).replace(/[^0-9.-]+/g, ""));
                        let itemTotal = 0;
                        if (item.config && item.config.price !== undefined && item.config.discountAmt !== undefined) {
                            const originalPrice = parseFloat(item.config.price);
                            const discountAmt = parseFloat(item.config.discountAmt);
                            itemTotal = (originalPrice * item.quantity);
                            itemLevelDiscount += (discountAmt * item.quantity);
                        } else {
                            itemTotal = (price * item.quantity);
                        }
                        if (item.is_wifi) {
                            itemTotal += parseFloat(item.wifi_price || 1275);
                        }
                        subtotal += itemTotal;
                    });

                    // Add labour items to subtotal - only for subAdminId == 1 and userRole == 'admin'
                    if (subAdminId == 1) {
                        const labourItemsContainer = $('#labour-items-container');
                        let labourItemCount = 0;
                        let labourTotal = 0;
                        labourItemsContainer.find('.labour-item-row').each(function() {
                            const qty = parseInt($(this).find('.labour-qty').val()) || 0;
                            const price = parseFloat($(this).find('.labour-price').val()) || 0;
                            if (qty > 0 && price > 0) {
                                const labourCost = qty * price;
                                labourTotal += labourCost;
                                labourItemCount++;
                            }
                        });
                        subtotal += labourTotal; // Explicitly add labour total to subtotal
                    }

                    // Calculate products subtotal
                    let productsSubtotal = 0;
                    selectedItems.forEach(function(item) {
                        const price = parseFloat(String(item.price).replace(/[^0-9.-]+/g, ""));
                        let itemTotal = 0;
                        if (item.config && item.config.price !== undefined) {
                            const originalPrice = parseFloat(item.config.price);
                            itemTotal = (originalPrice * item.quantity);
                        } else {
                            itemTotal = (price * item.quantity);
                        }
                        if (item.is_wifi) {
                            itemTotal += parseFloat(item.wifi_price || 1275);
                        }
                        productsSubtotal += itemTotal;
                    });

                    // Calculate labour items subtotal - only for subAdminId == 1 and userRole == 'admin'
                    let labourSubtotal = 0;
                    if (subAdminId == 1) {
                        const labourItemsContainer = $('#labour-items-container');
                        labourItemsContainer.find('.labour-item-row').each(function() {
                            const qty = parseInt($(this).find('.labour-qty').val()) || 0;
                            const price = parseFloat($(this).find('.labour-price').val()) || 0;
                            if (qty > 0 && price > 0) {
                                const labourCost = qty * price;
                                labourSubtotal += labourCost;
                            }
                        });
                    }

                    // Update subtotal display
                    $(".setvalue li:nth-child(1) h5").text("Subtotal (Products)");
                    $(".setvalue li:nth-child(1) h6").html(formatCurrency(productsSubtotal.toFixed(2), currencySymbol, currencyPosition));
                    $("input[name='subtotal']").val(productsSubtotal.toFixed(2));

                    if (subtotal > 0) {
                        // ✅ Calculate discount & price after discount FIRST
                        const discountPercentage = parseFloat($("#discount").val()) || 0;
                        // ✅ Discount applies ONLY to products
                        const globalDiscountAmount = productsSubtotal * (discountPercentage / 100);
                        const discountAmount = itemLevelDiscount + globalDiscountAmount;
                        const productsAfterDiscount = productsSubtotal - discountAmount;

                        // "Price After Discount" label in UI will show products portion
                        const priceAfterDiscount = productsAfterDiscount;

                        // Update Labour Cost display
                        if (labourSubtotal > 0) {
                            $(".labour-cost-row").show();
                            $(".labour-cost-value span").text(labourSubtotal.toFixed(2));
                        } else {
                            $(".labour-cost-row").hide();
                        }

                        let totalTax = 0;
                        const gstOption = $("input[name='gst_option']:checked").val();

                        if (gstOption === "with") {
                            syncGstTaxModeUI();
                            updateVisibleTaxRows();
                            $(".taxList").each(function() {
                                const taxName = String($(this).data("tax-name") || "").trim().toUpperCase();
                                if (!getApplicableTaxNames().includes(taxName)) {
                                    resetTaxDisplay($(this).find(".tax-value"));
                                    return;
                                }
                                const taxRate = parseFloat($(this).find(".tax-value").data("rate")) / 100;

                                // ✅ Tax ONLY on product price after discount
                                const taxAmount = productsAfterDiscount * taxRate;

                                const taxEl = $(this).find(".tax-value");
                                const symbol = taxEl.data("symbol") || currencySymbol;
                                const position = taxEl.data("position") || currencyPosition;

                                taxEl.html(formatCurrency(taxAmount.toFixed(2), symbol, position));

                                totalTax += taxAmount;
                            });
                        } else {
                            syncGstTaxModeUI();
                            updateVisibleTaxRows();
                            totalTax = 0;
                        }

                        // ✅ Final total: (Products After Discount) + Labour + Tax + Shipping
                        const shipping = parseFloat($("#shipping").val()) || 0;
                        const total = productsAfterDiscount + labourSubtotal + totalTax + shipping;

                        // Update shipping cost display
                        $(".shipping-amount").text(shipping.toFixed(2));
                        $("input[name='shipping_display']").val(shipping.toFixed(2));

                        $("#cashAmount").on("input", function(){
                            let cash = parseFloat($(this).val()) || 0;
                            let remaining = total - cash;

                            $("#paymentError").remove();

                            if(remaining < 0){
                                $("#cashOnlineBox").append(
                                    '<span id="paymentError" style="color:red; font-size:13px;">' +
                                    'Cash cannot be greater than ' +
                                    formatCurrency(total.toFixed(2), currencySymbol, currencyPosition) +
                                    '</span>'
                                );
                                $("#onlineAmount").val(0);
                            }else{
                                $("#onlineAmount").val(remaining.toFixed(2));
                            }
                        });
                        // Update discount label with percentage
                        if (discountPercentage > 0) {
                            $(".setvalue li:nth-child(2) h5").text(`Discount (${discountPercentage}%)`);
                        } else {
                            $(".setvalue li:nth-child(2) h5").text(`Discount Amount`);
                        }

                        $(".discount-amount").html(formatCurrency(discountAmount.toFixed(2), currencySymbol,
                            currencyPosition));
                        $("input[name='discount_amount']").val(discountAmount.toFixed(2));

                        $(".price-after-discount").html(formatCurrency(priceAfterDiscount.toFixed(2), currencySymbol,
                            currencyPosition));
                        $("input[name='price_after_discount']").val(priceAfterDiscount.toFixed(2));

                        $(".total-value h6").html(formatCurrency(total.toFixed(2), currencySymbol, currencyPosition));
                        $(".btn-totallabel h6").html('Total Amount : ' + formatCurrency(total.toFixed(2),
                            currencySymbol, currencyPosition));
                        $("input[name='total']").val(total.toFixed(2));
                        $("#onlineAmount").val(total.toFixed(2));
                    } else {
                        // Reset everything if no subtotal
                        syncGstTaxModeUI();
                        updateVisibleTaxRows();
                        $(".discount-amount").html(formatCurrency("0.00", currencySymbol, currencyPosition));
                        $(".price-after-discount").html(formatCurrency("0.00", currencySymbol, currencyPosition));
                        $(".shipping-amount").text("0.00");
                        $(".total-value h6").html(formatCurrency("0.00", currencySymbol, currencyPosition));
                        $(".btn-totallabel h6").html('Total Amount : ' + formatCurrency("0.00", currencySymbol,
                            currencyPosition));

                        $("input[name='discount_amount']").val("0.00");
                        $("input[name='price_after_discount']").val("0.00");
                        $("input[name='shipping_display']").val("0.00");
                        $("input[name='total']").val("0.00");
                        $("#onlineAmount").val("0.00");
                    }
                }



                window.updateTotalItems = function() {
                    $(".totalitem h4").text("Total items : " + selectedItems.size);
                    renderSelectedItems();
                    calculateTotals();
                }

                function renderSelectedItems() {
                    var $productTable = $(".product-table");
                    var productHtml = "";

                    selectedItems.forEach(function(item) {

                                        let configDetailsHtml = '';
                                        if (item.config) {
                                            const details = [];
                                            const map = {
                                                socket: 'Socket',
                                                color: 'Color',
                                                switches_6a: '6A SW',
                                                switches_16a: 'Switches (16A)',
                                                switch_2way: 'TW SW',
                                                switches_heavy: 'HV Switches',
                                                switches_curtain: 'Curtain Switches',
                                                switch_dimmer_2: '2DIM SW',
                                                socket_6a: 'Socket (6A)',
                                                socket_16a: 'Socket (16A)',
                                                fan_reg: 'Fan Regulator',
                                                door_bell: 'Door Bell',
                                                scene_ctrl: 'SC',
                                                panel_color: 'Panel Color',
                                                frame_color: 'Frame Color',
                                                icon_color: 'Icon Color',
                                                door_lock: 'Digital Door Lock',
                                                room: 'Room',
                                                location_in_room: 'Location',
                                                custom_icon: 'Custom Icon',
                                                technology: 'Technology',
                                                curtain_motor: 'Curtain Motor',
                                                curtain_type: 'Type',
                                                curtain_capacity: 'Capacity',
                                                curtain_track_type: 'Curtain Track Type',
                                                track_size: 'Track Size'
                                            };
                                            for (const [key, label] of Object.entries(map)) {
                                                const val = item.config[key];
                                                if (val && val !== '0' && val !== 0 && val !== 'No' && val !== 'DC') {
                                                    details.push(`<b>${label}:</b> ${val}`);
                                                }
                                            }
                                            if (details.length > 0) {
                                                configDetailsHtml = `<div style="font-size: 11px; color: #666; margin-top: 4px; line-height: 1.4; white-space: normal; word-break: break-word; text-align: left;">${details.join(' | ')}</div>`;
                                            }
                                        }

                        productHtml += `
                        <ul class="product-lists">
                            <li style="flex: 1 1 auto; min-width: 0; padding-right: 15px;">
                                <div class="productimg">
                                    <div class="productcontet" style="text-align: left;">
                                        <h4 style="text-transform: capitalize; white-space: normal; line-height: 1.2; text-align: left;justify-content: left;">${item.name}</h4>
                                        ${configDetailsHtml}
                                        <div style="display: flex; align-items: center; gap: 20px; margin-top: 6px; flex-wrap: wrap;">
                                            <div class="increment-decrement">
                                                <div class="input-groups">
                                                    <input type="button" value="-" class="button-minus dec button" data-id="${item.id}">
                                                    <input type="text" name="quantity" value="${item.quantity}" class="quantity-field" data-id="${item.id}" data-stock="${item.stock}">
                                                    <input type="button" value="+" class="button-plus inc button" data-id="${item.id}">
                                                </div>
                                            </div>
                                            
                                            <!-- Wifi Section Start -->
                                            <div class="wifi-section" style="display: ${(new URLSearchParams(window.location.search).get('sale_type') === 'home_quotation' || $('#homeQuotationToggle').is(':checked')) ? 'block' : 'none'};" data-id="${item.id}">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="form-check form-switch" style="padding-left: 2.5em; margin-bottom: -5px;">
                                                        <input class="form-check-input wifi-checkbox" type="checkbox" data-id="${item.id}" id="wifi_${item.id}" ${item.is_wifi ? 'checked' : ''} style="cursor: pointer; width: 2.5em; height: 1.25em;">
                                                        <label class="form-check-label mb-0 fw-bold" for="wifi_${item.id}" style="font-size: 13px; color: #5e5873; cursor: pointer; user-select: none;">Wifi</label>
                                                    </div>
                                                    <input type="number" 
                                                           class="form-control form-control-sm wifi-price-input" 
                                                           data-id="${item.id}"
                                                           value="${item.wifi_price || 1275}"
                                                           step="1" min="0" onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                                           style="width: 100px; text-align: right; visibility: ${item.is_wifi ? 'visible' : 'hidden'};"
                                                           placeholder="Price">
                                                </div>
                                            </div>
                                            <!-- Wifi Section End -->
                                        </div>

                                    </div>
                                </div>
                            </li>
                            <li class="price">
                                <input type="number" 
                                       class="form-control price-field" 
                                       data-id="${item.id}" 
                                       value="${parseInt(String(item.price).replace(/[^0-9.-]+/g, '')) || 0}" 
                                       step="1" 
                                       min="0" 
                                       onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                       style="width: 100px; text-align: center; display: inline-block;">
                            </li>
                            <li style="display: flex; gap: 10px; align-items: center; justify-content: flex-end; flex: 0 0 60px !important; max-width: 60px !important;">
                                ${item.config ? `
                                <a class="confirm-text edit-configured-item" href="javascript:void(0);" data-id="${item.id}" title="Edit Configured Item" style="display: block; width: 20px; height: 20px; flex-shrink: 0;">
                                    <img src="{{ env('ImagePath') . '/admin/assets/img/icons/edit-5.svg' }}" alt="edit" style="width: 100%; height: 100%; object-fit: contain;">
                                </a>
                                ` : ''}
                                <a class="confirm-text remove-item" href="javascript:void(0);" data-id="${item.id}" style="display: block; width: 20px; height: 20px; flex-shrink: 0;">
                                    <img src="{{ env('ImagePath') . '/admin/assets/img/icons/delete-2.svg' }}" alt="delete" style="width: 100%; height: 100%; object-fit: contain;">
                                </a>
                            </li>
                        </ul>`;
                    });

                    $productTable.html(productHtml);
                }

                $(document).on("click", ".productset", function() {
                    var $product = $(this);
                    var productId = $product.data("id");
                    var productName = $product.find("h4").text().trim();
                    var productPrice = $product.find(".productsetcontent h6").text().trim();
                    var categoryId = $product.find(".productsetcontent h1").text().trim();
                    var productImage = $product.find("img").attr("src");
                    var productCode = "PT001";
                    var $checkIcon = $product.find(".check-product i");
                    var productStock = parseInt($product.data("stock")); // assuming data-stock is set

                    var uniqueId = productId;
                    selectedItems.set(uniqueId, {
                        id: uniqueId,
                        productId: productId,
                        categoryId: categoryId,
                        name: productName,
                        price: productPrice,
                        image: productImage,
                        code: productCode,
                        quantity: 1,
                        stock: productStock // <-- Add stock

                    });

                    $checkIcon.addClass("selected");
                    updateTotalItems();
                });

                $(document).on("click", ".button-plus", function() {
                    var itemId = $(this).data("id");
                    if (selectedItems.has(itemId)) {
                        var item = selectedItems.get(itemId);
                        const isQuotation = $("#quotationToggle").is(':checked');

                        if (isQuotation || item.quantity < item.stock) {
                            item.quantity++;
                            selectedItems.set(itemId, item);
                            updateTotalItems();
                        } else {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Stock Limit Reached',
                                text: 'Cannot exceed available stock (' + item.stock + ')',
                                confirmButtonColor: '#ff9f43',
                                confirmButtonText: 'OK'
                            });
                        }
                    }
                });

                $(document).on("change", ".quantity-field", function() {
                    var itemId = $(this).data("id");
                    var newQty = parseInt($(this).val());
                    const isQuotation = $("#quotationToggle").is(':checked');

                    if (selectedItems.has(itemId)) {
                        var item = selectedItems.get(itemId);

                        if (!isQuotation && newQty > item.stock) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Stock Quantity Exceeded',
                                text: 'Only ' + item.stock + ' quantity are available.',
                                confirmButtonColor: '#3085d6',
                                confirmButtonText: 'OK'
                            });
                            newQty = item.stock;
                        } else if (newQty < 1 || isNaN(newQty)) {
                            newQty = 1;
                        }

                        item.quantity = newQty;
                        selectedItems.set(itemId, item);
                        updateTotalItems();
                        $(this).val(newQty); // update input box with valid value
                    }
                });

                $(document).on("change", ".price-field", function() {
                    var itemId = $(this).data("id");
                    var newPrice = parseFloat($(this).val());

                    if (selectedItems.has(itemId)) {
                        var item = selectedItems.get(itemId);

                        // Validate price
                        if (isNaN(newPrice) || newPrice < 0) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Invalid Price',
                                text: 'Price must be a valid number greater than or equal to 0.',
                                confirmButtonColor: '#3085d6',
                                confirmButtonText: 'OK'
                            });
                            // Reset to original price
                            var originalPrice = parseFloat(String(item.price).replace(/[^0-9.-]+/g, ""));
                            $(this).val(originalPrice.toFixed(2));
                            return;
                        }

                        // Get currency symbol and position
                        const firstTaxElement = $(".tax-value").first();
                        const currencySymbol = firstTaxElement.data("symbol") || '{{ $currency_symbol }}';
                        const currencyPosition = firstTaxElement.data("position") || '{{ $currency_position }}';

                        // Format price with currency
                        var formattedPrice = currencyPosition === 'right'
                            ? newPrice.toFixed(2) + currencySymbol
                            : currencySymbol + newPrice.toFixed(2);

                        // Update item price
                        item.price = formattedPrice;
                        if (item.config && item.config.price !== undefined) {
                            item.config.price = newPrice;
                            if (item.config.discountPerc !== undefined) {
                                item.config.discountAmt = (newPrice * parseFloat(item.config.discountPerc)) / 100;
                            }
                        }
                        selectedItems.set(itemId, item);
                        updateTotalItems();
                    }
                });

                $(document).on("change", ".wifi-checkbox", function() {
                    var itemId = $(this).data("id");
                    var isChecked = $(this).is(":checked");
                    
                    if (selectedItems.has(itemId)) {
                        var item = selectedItems.get(itemId);
                        item.is_wifi = isChecked;
                        if (isChecked && !item.wifi_price) {
                            item.wifi_price = 1275;
                        }
                        selectedItems.set(itemId, item);
                        
                        var $section = $(this).closest('.wifi-section');
                        $section.find('.wifi-price-input').css('visibility', isChecked ? 'visible' : 'hidden');
                        if (isChecked) {
                            $section.find('.wifi-price-input').val(item.wifi_price);
                        }
                        
                        updateTotalItems();
                    }
                });

                $(document).on("change", ".wifi-price-input", function() {
                    var itemId = $(this).data("id");
                    var newPrice = parseFloat($(this).val()) || 0;
                    
                    if (selectedItems.has(itemId)) {
                        var item = selectedItems.get(itemId);
                        item.wifi_price = newPrice;
                        selectedItems.set(itemId, item);
                        updateTotalItems();
                    }
                });

                // Handle cart discount percentage change
                $(document).on("input change", ".cart-disc-perc", function() {
                    var itemId = $(this).data("id");
                    var item = selectedItems.get(itemId);
                    if (item && item.config) {
                        var newPerc = parseFloat($(this).val()) || 0;
                        var price = parseFloat(item.config.price) || 0;
                        var newAmt = (price * newPerc) / 100;
                        
                        item.config.discountPerc = newPerc;
                        item.config.discountAmt = newAmt;
                        selectedItems.set(itemId, item);
                        
                        $(this).closest("li").find(".cart-disc-amt").val(newAmt.toFixed(2));
                        calculateTotals();
                    }
                });

                // Handle cart discount amount change
                $(document).on("input change", ".cart-disc-amt", function() {
                    var itemId = $(this).data("id");
                    var item = selectedItems.get(itemId);
                    if (item && item.config) {
                        var newAmt = parseFloat($(this).val()) || 0;
                        var price = parseFloat(item.config.price) || 0;
                        var newPerc = 0;
                        if (price > 0) {
                            newPerc = (newAmt / price) * 100;
                        }
                        
                        item.config.discountPerc = newPerc;
                        item.config.discountAmt = newAmt;
                        selectedItems.set(itemId, item);
                        
                        $(this).closest("li").find(".cart-disc-perc").val(newPerc.toFixed(2));
                        calculateTotals();
                    }
                });

                $(document).on("click", ".button-minus", function() {
                    var itemId = $(this).data("id");
                    if (selectedItems.has(itemId) && selectedItems.get(itemId).quantity > 1) {
                        selectedItems.get(itemId).quantity--;
                        updateTotalItems();
                    }
                });

                $(document).on("click", ".remove-item", function() {
                    var itemId = $(this).data("id");
                    var item = selectedItems.get(itemId);
                    if (item) {
                        $(".productset[data-id='" + item.productId + "'] .check-product i").removeClass(
                            "selected");
                        selectedItems.delete(itemId);
                        updateTotalItems();
                    }
                });

                $(".clear_items").click(function() {
                    selectedItems.clear();
                    $(".check-product i").removeClass("selected");
                    updateTotalItems();
                });

                $("#discount").on("input", function() {
                    const discountValue = parseFloat($(this).val());

                    if ($(this).val() === "") {
                        // If empty, treat as 0 and remove error
                        $(".error_discount").text("");
                        $("#discount").val(""); // keep it blank for UX
                        calculateTotals(); // recalculate with 0 discount
                        return;
                    }

                    if (discountValue < 0 || discountValue > 100) {
                        $(".error_discount").text("Discount must be between 0-100%").css("color", "red");
                        $(this).val("");
                    } else if (isNaN(discountValue)) {
                        $(".error_discount").text("");
                    } else {
                        $(".error_discount").text("Discount Applied").css("color", "green");
                        calculateTotals();
                    }
                });
                $(document).on("change", "input[name='gst_option']", function() {
                    syncGstTaxModeUI();
                    updateVisibleTaxRows();
                    calculateTotals(); // recalc totals with/without tax
                });

                $(document).on("change", "input[name='gst_tax_mode']", function() {
                    updateVisibleTaxRows();
                    calculateTotals();
                });

                $(".btn-totallabel").click(function(event) {
                    event.preventDefault();
                    var $btn = $(this); // cache the button
                    var originalText = $btn.html();
                    const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
                    // Show loading text and disable the button
                    $btn.html(
                        '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Placing Order...'
                        ).prop('disabled', true);

                    // Reset errors
                    $(".error_customername, .error_customerphone, .error_peymentmethod, .error_discount").text(
                        "");
                    $(".total-value .error_total").remove();

                    // Get form values
                    // let name = $("input[name='customer_name']").val().trim();
                    let name = $("#customer_name option:selected").val();
                    let phone = $("input[name='customer_phone']").val().trim();
                    let selectedPayment = $("input[name='payment_method']:checked").val();
                    let subtotal = parseFloat($("input[name='subtotal']").val()) || 0;
                    let total = parseFloat($("input[name='total']").val()) || 0;
                    let discount = parseFloat($("#discount").val()) || 0;
                    let shipping = parseFloat($("#shipping").val()) || 0;
                    let remarks = $("textarea[name='remarks']").val() || "";
                    remarks = remarks.trim();
                    // Validation
                    let isValid = true;
                    
                    let quotationName = $("#quotation_name").val();
                    // if (!quotationName || quotationName.trim() === "") {
                    //     $(".error_quotationname").text("Quotation name is required").css("color", "red");
                    //     isValid = false;
                    // } else {
                    //     $(".error_quotationname").text("");
                    // }

                    // if (name === "") {
                    //     $(".error_customername").text("Customer name is required").css("color", "red");
                    //     isValid = false;
                    // }

                    if (phone === "") {
                        // $(".error_customerphone").text("Customer number is required").css("color", "red");
                        // isValid = false;
                    } else if (!/^\d{10}$/.test(phone)) {
                        $(".error_customerphone").text("Enter a valid 10-digit phone number").css("color",
                            "red");
                        isValid = false;
                    }

                    // Check if quotationToggle checkbox is unchecked, then set quotation_status to 'sales'
                    let quotationStatus = 'sales';
                    if ($("#quotationToggle").is(':checked')) {
                        quotationStatus = 'quotation';
                    } else if (new URLSearchParams(window.location.search).get('sale_type') === 'home_quotation' || $('#homeQuotationToggle').is(':checked')) {
                        quotationStatus = 'home_quotation';
                    }

                    if (quotationStatus === 'sales' && !selectedPayment) {
                        $(".error_peymentmethod").text("Please select a payment method").css("color", "red");
                        isValid = false;
                    }

                    // Check if at least products OR labour items are selected
                    const hasProducts = selectedItems.size > 0;
                    let hasLabourItems = false;

                    // Check labour items if subAdminId == 1
                    if (subAdminId == 1) {
                        const labourItemsContainer = $('#labour-items-container');
                        labourItemsContainer.find('.labour-item-row').each(function() {
                            const labourItemId = $(this).find('.labour-item-select').val();
                            const qty = parseInt($(this).find('.labour-qty').val()) || 0;
                            const price = parseFloat($(this).find('.labour-price').val()) || 0;

                            if (labourItemId && qty > 0 && price > 0) {
                                hasLabourItems = true;
                                return false; // break loop
                            }
                        });
                    }

                    // Validate: At least one of products OR labour items must be selected
                    if (!hasProducts && !hasLabourItems) {
                        $(".error_total")
                            .text("Please select at least one product or labour item")
                            .show();
                        isValid = false;
                    } else {
                        $(".error_total").hide().text("");
                    }

                    // Also validate subtotal if both are selected (should be > 0)
                    if (hasProducts || hasLabourItems) {
                        if (subtotal <= 0) {
                            $(".error_total")
                                .text("Subtotal must be greater than 0")
                                .show();
                            isValid = false;
                        }
                    }


                    // if (!isValid) return;
                    if (!isValid) {
                        $btn.html(originalText).prop('disabled', false); // <-- important line
                        return;
                    }

                    // Check if quotationToggle checkbox is checked (already declared above, reuse it)
                    const confirmationMessage = quotationStatus === 'quotation'
                        ? 'Are you sure to create Quotation ?'
                        : 'Are you sure to create Quotation ?';

                    // Show confirmation dialog
                    Swal.fire({
                        title: 'Confirm',
                        text: confirmationMessage,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#2f198a',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes',
                        cancelButtonText: 'No'
                    }).then((result) => {
                        if (!result.isConfirmed) {
                            // User cancelled, restore button
                            $btn.html(originalText).prop('disabled', false);
                            return;
                        }

                        // User confirmed, proceed with order submission
                        // Prepare order items data
                        let orderItems = [];
                    selectedItems.forEach(function(item) {
                        const price = parseFloat(String(item.price).replace(/[^0-9.-]+/g, ""));
                        let total = price * item.quantity;
                        if (item.is_wifi) {
                            total += parseFloat(item.wifi_price || 1275);
                        }
                        
                        orderItems.push({
                            product_id: item.productId,
                            name: item.name,
                            quantity: item.quantity,
                            categoryId: item.categoryId,
                            price: price,
                            total: total,
                            discount: item.config && item.config.discountPerc ? parseFloat(item.config.discountPerc) : 0,
                            discount_amount: item.config && item.config.discountAmt ? parseFloat(item.config.discountAmt) : 0,
                            config: item.config || null,
                            is_wifi: item.is_wifi ? 1 : 0,
                            wifi_price: item.is_wifi ? parseFloat(item.wifi_price || 1275) : 0
                        });
                    });

                    // Prepare tax data
                    // let taxes = [];
                    // $(".taxList").each(function () {

                    //     const taxName = $(this).find("h5").text().replace(" Tax", "");
                    //     const taxAmount = parseFloat($(this).find("h6").text().replace(/[^0-9.]/g, ""));


                    //     const taxRate = parseFloat($(this).find(".tax-value").data("rate"));
                    //     taxes.push({
                    //         tax_name: taxName,
                    //         rate: taxRate,
                    //         amount: taxAmount
                    //     });
                    // });
                    // Prepare tax data
                    let taxes = [];
                    let gstOption = $("input[name='gst_option']:checked").val();
                    let gstTaxMode = $("input[name='gst_tax_mode']:checked").val() || "in_state";
                    let applicableTaxNames = gstTaxMode === "out_state" ? ["IGST"] : ["CGST", "SGST"];

                    if (gstOption === "with") {
                        $(".taxList").each(function() {
                            const taxName = String($(this).data("tax-name") || "").trim().toUpperCase();
                            if (!applicableTaxNames.includes(taxName)) {
                                return;
                            }

                            const taxAmount = parseFloat($(this).find("h6").text().replace(/[^0-9.]/g,
                                "")) || 0;
                            const taxRate = parseFloat($(this).find(".tax-value").data("rate")) || 0;

                            taxes.push({
                                tax_name: taxName,
                                rate: taxRate,
                                amount: taxAmount
                            });
                        });
                    } else {
                        taxes = []; // ✅ explicitly empty when "without GST"
                    }


                    let cash = parseFloat($("#cashAmount").val()) || 0;
                    let online = parseFloat($("#onlineAmount").val()) || 0;
                    var userRole = "{{ $role ?? '' }}";
                    console.log('userRole',userRole);
                    // Prepare labour items data - only for subAdminId == 1 and userRole == 'admin'
                    let labourItemsData = [];
                    if (subAdminId == 1) {
                        const labourItemsContainer = $('#labour-items-container');
                        labourItemsContainer.find('.labour-item-row').each(function() {
                            const labourItemId = $(this).find('.labour-item-select').val();
                            const qty = parseInt($(this).find('.labour-qty').val()) || 0;
                            const price = parseFloat($(this).find('.labour-price').val()) || 0;

                            if (labourItemId && qty > 0 && price > 0) {
                                labourItemsData.push({
                                    labour_item_id: labourItemId,
                                    qty: qty,
                                    price: price,
                                    total: qty * price
                                });
                            }
                        });
                    }
                    // console.log('Labour items data being sent:', labourItemsData);
                    if (selectedPayment == null || selectedPayment === '') {
                            selectedPayment = 'pending';
                        }
                    let quotationName = $("#quotation_name").val() || "";

                    // Prepare order data
                    let orderData = {
                        selectedSubAdminId: selectedSubAdminId,
                        customer_id: name,
                        customer_phone: phone,
                        payment_method: selectedPayment,
                        subtotal: subtotal,
                        discount: discount,
                        shipping: shipping,
                        discount_amount: parseFloat($("input[name='discount_amount']").val()) || 0,
                        tax: taxes,
                        gst_option: gstOption,
                        gst_tax_mode: gstTaxMode,
                        total: total,
                        cash_amount: cash,
                        online_amount: online,
                        items: orderItems,
                        labour_items: labourItemsData,
                        quotation_status:quotationStatus,
                        quotation_name: quotationName,
                        remarks: remarks
                    };

                    // Submit order via AJAX
                    $.ajax({
                        url: "/api/order_sale",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            "Authorization": "Bearer " + authToken,
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                        },
                        data: JSON.stringify(orderData),
                        success: function(response) {
                            // Re-enable and reset the button
                            $btn.html(originalText).prop('disabled', false);
                            if (response.status) {
                                orderId = response.order_id;
                                // alert("Order placed successfully!");
                                // location.reload();
                                let successMsg = response.message;
                                if (quotationStatus === 'quotation') {
                                    successMsg = "Quotation processed successfully";
                                } else if (quotationStatus === 'home_quotation') {
                                    successMsg = "Home Automation processed successfully";
                                }

                                Swal.fire({
                                    title: "Success",
                                    text: successMsg,
                                    icon: "success",
                                    confirmButtonText: "OK",
                                    confirmButtonColor: "#2f198a" // Set custom button color
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        if(userRole == 'admin'){
                                        window.open("/sales/invoice/pdf/" + orderId,
                                            "_blank");
                                        window.location.href = "/sales-invoice/" + orderId;
                                        }else{
                                            window.location.href = "/sales";
                                        }
                                    }
                                });
                                // Reset form
                                selectedItems.clear();
                                $(".check-product i").removeClass("selected");
                                $("input[name='customer_name'], input[name='customer_phone']").val(
                                    "");
                                $("input[name='payment_method']").prop("checked", false);
                                $(".paymentmethod").removeClass("active");
                                $("#discount").val("");
                                $("#shipping").val("");
                                updateTotalItems();
                            } else {
                                alert("Error: " + response.message);
                            }
                        },
                        // error: function(xhr, status, error) {
                        //     // Re-enable and reset the button
                        //     $btn.html(originalText).prop('disabled', false);

                        //     alert("Error placing order. Please try again.");
                        // }
                        error: function(xhr, status, error) {
                            $btn.html(originalText).prop('disabled', false);

                            // Try to extract error message from response
                            let response = xhr.responseJSON;

                            if (response && response.message && response.message.includes("Duplicate entry")) {
                                // Detect duplicate phone number error
                                $(".error_customerphone").text("This phone number is already registered. Please use another one.").css("color", "red");
                            } else {
                                Swal.fire({
                                    title: "Error",
                                    text: response && response.message ? response.message : "Error placing order. Please try again.",
                                    icon: "error",
                                    confirmButtonColor: "#ff9f43"
                                });
                            }
                        }
                    });
                    }); // Close Swal.then() callback
                });

                $(".owl-carousel").owlCarousel({
                    items: 5,
                    loop: false,
                    nav: true,
                    dots: false,
                    margin: 10
                });

                // Function to load default products (12 products in descending order)
                function loadDefaultProducts() {
                    const selectedSubAdminId = localStorage.getItem("selectedSubAdminId") || '';

                    $.ajax({
                        url: "/api/searchProducts",
                        type: "GET",
                        dataType: "json",
                        data: {
                            query: '', // Empty query to get default products
                            sub_branch_id: selectedSubAdminId
                        },
                        headers: {
                            "Authorization": "Bearer " + authToken,
                        },
                        success: function(response) {
                            const currencySymbol = response.currency_symbol || '₹';
                            const currencyPosition = response.currency_position || 'left';

                            if (response.status && response.data && response.data.length > 0) {
                                renderProducts(response.data, 'default', currencySymbol, currencyPosition);
                            } else {
                                $("#productsContainer").html('<div class="col-12 text-center p-4"><p class="text-muted">No products available.</p></div>');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Load products error:', error);
                            $("#productsContainer").html('<div class="col-12 text-center p-4"><p class="text-muted">Error loading products.</p></div>');
                        }
                    });
                }

                // Product Search Handler
                let searchTimeout;
                $("#productSearch").on('input', function() {
                    const query = $(this).val().trim();
                    clearTimeout(searchTimeout);

                    // Debounce search - wait 300ms after user stops typing
                    searchTimeout = setTimeout(function() {
                        if (query.length >= 1) {
                            searchProducts(query);
                        } else {
                            // If search is empty, load default products
                            loadDefaultProducts();
                        }
                    }, 300);
                });

                const urlParams = new URLSearchParams(window.location.search);
                if(urlParams.get('sale_type') === 'home_quotation') {
                    $('#homeQuotationToggle').prop('checked', true);
                    $('#quotationToggle').prop('checked', false);
                    if (typeof togglePaymentPanel === 'function') {
                        togglePaymentPanel();
                    }
                }

                $('#homeQuotationToggle').on('change', function() {
                    if($(this).is(':checked')) {
                        window.location.href = '/add-quotation?sale_type=home_quotation';
                    } else {
                        window.location.href = '/add-quotation';
                    }
                });

                $("#quotationToggle").on('change', function() {
                    if($(this).is(':checked')) {
                        $('#homeQuotationToggle').prop('checked', false);
                        window.location.href = '/add-sales?sale_type=quotation';
                    }
                    
                    const query = $("#productSearch").val().trim();
                    if (query.length >= 1) {
                        searchProducts(query);
                    } else {
                        loadDefaultProducts();
                    }
                });

                // Function to search products
                function searchProducts(query) {
                    const selectedSubAdminId = localStorage.getItem("selectedSubAdminId") || '';

                    $.ajax({
                        url: "/api/searchProducts",
                        type: "GET",
                        dataType: "json",
                        data: {
                            query: query,
                            sub_branch_id: selectedSubAdminId
                        },
                        headers: {
                            "Authorization": "Bearer " + authToken,
                        },
                        success: function(response) {
                            const currencySymbol = response.currency_symbol || '₹';
                            const currencyPosition = response.currency_position || 'left';

                            if (response.status && response.data && response.data.length > 0) {
                                renderProducts(response.data, 'search', currencySymbol, currencyPosition);
                            } else {
                                renderProducts([], 'search', currencySymbol, currencyPosition);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Search error:', error);
                            renderProducts([], 'search');
                        }
                    });
                }

                // Function to load products by category (kept for backward compatibility if needed)
                function loadProductsByCategory(categoryId) {
                    $.ajax({
                        url: "/api/getProductsByCategory/" + categoryId,
                        type: "GET",
                        dataType: "json",
                        headers: {
                            "Authorization": "Bearer " + authToken,
                        },
                        success: function(response) {
                            const currencySymbol = response.currency_symbol || '₹';
                            const currencyPosition = response.currency_position || 'left';

                            if (response.status) {
                                renderProducts(response.data, categoryId, currencySymbol, currencyPosition);
                            } else {
                                renderProducts([], categoryId, currencySymbol, currencyPosition);
                            }
                        },
                        error: function(xhr, status, error) {
                            renderProducts([], categoryId);
                        }
                    });
                }

                // Helper function to render field only if not empty
                function renderIfNotEmpty(value, label) {
                    if (value && value !== null && value !== undefined && value !== '') {
                        return value;
                    }
                    return null;
                }

                // Function to render products
                function renderProducts(products, categoryId, currencySymbol, currencyPosition) {
                    var productsHtml = '';

                    if (products.length === 0) {
                        productsHtml = '<div class="col-12 text-center p-4"><p class="text-muted">No products found. Try a different search term.</p></div>';
                    } else {
                        products.forEach(function(product) {
                            // Default image
                            let productImage = '{{ env('ImagePath') . '/admin/assets/img/product/noimage.png' }}';

                            // Handle different image formats
                            if (product.image) {
                                try {
                                    // Clean the image string
                                    let cleanImageString = product.image.replace(/\\/g, '');
                                    cleanImageString = cleanImageString.replace(/^"(.*)"$/, '$1');

                                    let imageBasePath = '{{ env('ImagePath') }}';

                                    if (cleanImageString.startsWith('[')) {
                                        let imagesArray = JSON.parse(cleanImageString);
                                        if (Array.isArray(imagesArray) && imagesArray.length > 0) {
                                            productImage = `${imageBasePath}/storage/${imagesArray[0]}`;
                                        }
                                    } else {
                                        productImage = `${imageBasePath}/storage/${cleanImageString}`;
                                    }
                                } catch (e) {
                                    // Use default image if parsing fails
                                }
                            }

                            // Format price
                            let price = parseFloat(product.price || 0).toFixed(2);
                            let displayPrice = currencyPosition === 'right' ? `${price}${currencySymbol}` : `${currencySymbol}${price}`;

                            // Check if product is out of stock
                            let outOfStockBadge = '';
                            let disabledClass = '';
                            let addButtonDisabled = '';
                            const isQuotationMode = $("#quotationToggle").is(':checked');

                            if (!isQuotationMode && Number(product.quantity) === 0) {
                                outOfStockBadge = `<div style="
                                    position: absolute;
                                    top: 10px;
                                    left: 10px;
                                    background: rgba(255,0,0,0.85);
                                    color: white;
                                    font-weight: 700;
                                    padding: 2px 8px;
                                    border-radius: 4px;
                                    font-size: 12px;
                                    z-index: 10;
                                ">Out of Stock</div>`;

                                disabledClass = 'disabled-product';
                                addButtonDisabled = 'disabled';
                            }

                            // Use full_name if available, otherwise fallback to manual construction
                            let productDisplayName = product.full_name || product.name;

                            productsHtml += `
                                <div class="col-lg-3 col-sm-6 d-flex position-relative mb-3">
                                    <div class="productset flex-fill text-center ${disabledClass}" data-id="${product.id}" data-stock="${product.quantity}" style="position: relative; border: 1px solid #e0e0e0; border-radius: 8px; padding: 10px; background: white;">
                                        ${outOfStockBadge}
                                        <div class="productsetimg">
                                            <img src="${productImage}" alt="${product.name}" class="productsetimgin">
                                            <h6>Qty: ${product.quantity || '0'}</h6>
                                        </div>
                                        <div class="productsetcontent" style="padding: 0.5rem;">
                                            <h4 style="font-size: 14px; font-weight: 600; margin: 21px 0; min-height: 40px;">
                                                ${productDisplayName}
                                            </h4>
                                            <h1 class="d-none">${product.categoryId || 'Uncategorized'}</h1>
                                            <h5 style="text-transform: capitalize; font-size: 12px; color: #666;">${product.category_name || 'Uncategorized'}</h5>
                                            <h6 style="font-size: 16px; font-weight: 700; color: #2f198a; margin-top: 0.5rem;">${displayPrice}</h6>
                                        </div>
                                        <div class="productsetbtn">
                                            <button class="btn btn-added" ${addButtonDisabled}>+ Add</button>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                    }

                    // Update the products container
                    $("#productsContainer").html('<div class="row">' + productsHtml + '</div>');
                }

                // Initialize with empty state
                updateTotalItems();

                // Load default products (12 products in descending order) on page load
                loadDefaultProducts();
            });
            $(".select2").select2({
                tags: true,
            });
            // $(document).ready(function() {
            $('#customer_name').on('change', function() {
                var phone = $(this).find(':selected').data('phone');
                $('#customer_phone').val(phone || '');
            });
            // });
            $(document).ready(function() {
                const $searchInput = $('#customerSearch1');
                const $resultBox = $('#searchResults1');

                // Helper function to render field only if not empty
                function renderIfNotEmpty(value, label) {
                    if (value && value !== null && value !== undefined && value !== '') {
                        return value;
                    }
                    return null;
                }

                $searchInput.on('input', function() {
                    const query = $(this).val().trim();

                    if (query.length < 1) {
                        $resultBox.hide();
                        return;
                    }

                    $.ajax({
                        url: `/search-users`,
                        method: 'GET',
                        data: {
                            query: query
                        },
                        dataType: 'json',
                        success: function(data) {
                            $resultBox.empty();

                            let hasResults = false;

                            // Users section
                            // (add user search results here if needed)

                            // Products section
                            console.log(data);
                            if (data.products && data.products.length > 0) {
                                hasResults = true;
                                $resultBox.append(
                                    `<div class="list-group-item fw-bold mt-2">Products</div>`);
                                data.products.forEach(product => {
                                    // Build attributes array and join with space
                                    let attributes = [
                                        renderIfNotEmpty(product.quantity_type),
                                        renderIfNotEmpty(product.shape_name),
                                        renderIfNotEmpty(product.watt_name),
                                        renderIfNotEmpty(product.body_color_name),
                                        renderIfNotEmpty(product.power_connector_name),
                                        renderIfNotEmpty(product.surge_name),
                                        renderIfNotEmpty(product.size_name),
                                        renderIfNotEmpty(product.temparature_name),
                                        renderIfNotEmpty(product.frame_color),
                                        renderIfNotEmpty(product.frame_material)
                                    ].filter(attr => attr !== null);

                                    // Use full_name if available, otherwise construct with attributes
                                    let displayName = product.full_name || (product.name ?? 'N/A');

                                    // If full_name is not available, construct it with attributes like in the main product listing
                                    if (!product.full_name) {
                                        let attributesText = attributes.length > 0 ? ' ' + attributes.join(' ') : '';
                                        displayName = (product.name ?? 'N/A') + attributesText;
                                    }

                                    $resultBox.append(`
                                            <div class="list-group-item d-flex align-items-center justify-content-between">
                                                <div class="d-flex align-items-center">
                                                    <img src="${product.image}" alt="Product Image" class="rounded me-2" style="width:30px; height:30px; object-fit: cover;">
                                                    <div>
                                                        <strong>${displayName}</strong><br>
                                                        <small>Price: ${product.price ?? 'N/A'}</small>
                                                    </div>
                                                </div>
                                                <button class="btn btn-sm btn-primary add-product"
                                                    data-id="${product.id}"
                                                    data-name="${product.name}"
                                                    data-full-name="${product.full_name || product.name}"
                                                    data-price="${product.price}"
                                                    data-image="${product.image}"
                                                    data-stock="${product.stock ?? 10}"
                                                    data-category="${product.category_id ?? 0}"
                                                    data-quantity-type="${product.quantity_type || ''}"
                                                    data-shape-name="${product.shape_name || ''}"
                                                    data-watt-name="${product.watt_name || ''}"
                                                    data-body-color-name="${product.body_color_name || ''}"
                                                    data-power-connector-name="${product.power_connector_name || ''}"
                                                    data-surge-name="${product.surge_name || ''}"
                                                    data-size-name="${product.size_name || ''}"
                                                    data-temparature-name="${product.temparature_name || ''}"
                                                    data-frame-color="${product.frame_color || ''}"
                                                    data-frame-material="${product.frame_material || ''}">+ Add</button>
                                            </div>
                                        `);
                                });
                            }

                            // Orders section
                            // (add orders section if needed)

                            if (!hasResults) {
                                $resultBox.html(
                                    '<div class="list-group-item">No results found</div>');
                            }

                            $resultBox.show();
                        },
                        error: function(xhr, status, error) {

                            $resultBox.hide();
                        }
                    });
                });

                $(document).on("click", ".add-product", function() {
                    const $btn = $(this);
                    const productId = $btn.data("id");
                    const productName = $btn.data("name");
                    const productFullName = $btn.data("full-name");
                    const productPrice = $btn.data("price");
                    const productImage = $btn.data("image");
                    const productStock = parseInt($btn.data("stock"));
                    const categoryId = $btn.data("category");
                    const quantityType = $btn.data("quantity-type");
                    const shapeName = $btn.data("shape-name");
                    const wattName = $btn.data("watt-name");
                    const bodyColorName = $btn.data("body-color-name");
                    const powerConnectorName = $btn.data("power-connector-name");
                    const surgeName = $btn.data("surge-name");
                    const sizeName = $btn.data("size-name");
                    const temparatureName = $btn.data("temparature-name");

                    // Check if product is already selected
                    if (!selectedItems.has(productId)) {
                        selectedItems.set(productId, {
                            id: productId,
                            productId: productId,
                            categoryId: categoryId,
                            name: productFullName || productName, // Use full name if available
                            price: productPrice,
                            image: productImage,
                            code: "PT001", // Default code
                            quantity: 1,
                            stock: productStock,
                            // Include all attributes for potential future use
                            quantityType: quantityType,
                            shapeName: shapeName,
                            wattName: wattName,
                            bodyColorName: bodyColorName,
                            powerConnectorName: powerConnectorName,
                            surgeName: surgeName,
                            sizeName: sizeName,
                            temparatureName: temparatureName
                        });

                        // Optional: highlight or disable the Add button
                        $btn.prop("disabled", true).text("Added");

                        // Call existing function to update UI
                        updateTotalItems();
                    } else {
                        // Optional: Notify user
                        Swal.fire({
                            icon: 'info',
                            title: 'Already Added',
                            text: 'This product is already in the list!',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'OK'
                        });
                    }
                });

                // Optional: Hide dropdown on outside click
                $(document).on('click', function(e) {
                    if (!$(e.target).closest($searchInput).length && !$(e.target).closest($resultBox).length) {
                        $resultBox.hide();
                    }
                });

                // Labour Items Functionality - only for subAdminId == 1 and userRole == 'admin'
                if (subAdminId == 1) {
                   function addLabourItemRow() {
    const labourItemsContainer = $('#labour-items-container');
    const labourItemId = 'labour-item-' + Date.now();

    let optionsHtml = '<option value="">Select</option>';
    labourItems.forEach(function(item) {
        optionsHtml += `<option value="${item.id}" data-price="${item.price}">${item.name}</option>`;
    });

    const labourItemHtml = `
        <div class="row mb-2 labour-item-row align-items-center" id="${labourItemId}">
            <div class="col-md-4 mobile_responsive_pos">
                <select class="form-control labour-item-select select2-labour">
                    ${optionsHtml}
                </select>
            </div>

            <div class="col-md-3 mobile_responsive_pos">
                <input type="number" class="form-control labour-qty" value="1" min="1" placeholder="Qty">
            </div>

            <div class="col-md-3 col-12">
                <div class="d-flex align-items-center gap-2">
                    <input type="number" class="form-control labour-price" step="0.01" placeholder="Price">
                    <div class="labour-action d-flex d-md-none align-items-center" style="flex-shrink:0;">
                        <!-- mobile icons injected here -->
                    </div>
                </div>
            </div>

            <div class="col-md-2 text-end labour-action d-none d-md-flex justify-content-end align-items-center">
                <!-- desktop icons injected here -->
            </div>
        </div>
    `;

    labourItemsContainer.append(labourItemHtml);

    // Init select2
    $('#' + labourItemId + ' .select2-labour').select2({
        placeholder: "Select Labour Item",
        allowClear: true
    });

    updateLabourIcons();
}
function updateLabourIcons() {
    const rows = $('.labour-item-row');

    rows.find('.labour-action').html(''); // clear all icons

    rows.each(function(index) {
        const isLast = index === rows.length - 1;
        const btnHtml = isLast
            ? `<button type="button" class="btn btn-success add-labour-item" title="Add" style="height:38px; width:38px; padding:0; display:flex; align-items:center; justify-content:center;"><i class="fas fa-plus"></i></button>`
            : `<button type="button" class="btn btn-danger remove-labour-item" title="Remove" style="height:38px; width:38px; padding:0; display:flex; align-items:center; justify-content:center;"><i class="fas fa-times"></i></button>`;

        // Inject into both mobile slot (inside price col) and desktop slot
        $(this).find('.labour-action').html(btnHtml);
    });
}
// Add row
$(document).on('click', '.add-labour-item', function () {
    addLabourItemRow();
    calculateTotals();
});

// Remove row
$(document).on('click', '.remove-labour-item', function () {
    $(this).closest('.labour-item-row').remove();
    updateLabourIcons();
    calculateTotals();
});


                    // Add new labour item row
                    $('#add-labour-item').on('click', function() {
                        var $wrapper = $('#labour-section-wrapper');
                        $wrapper.toggleClass('d-none');
                        
                        // Toggle the + and - icon based on visibility
                        var $icon = $(this).find('span').eq(1);
                        if ($wrapper.hasClass('d-none')) {
                            $icon.text('+');
                        } else {
                            $icon.text('-');
                        }
                        
                        // if they show it and there are no rows, ensure there is at least one row
                        if (!$wrapper.hasClass('d-none') && $('.labour-item-row').length === 0) {
                            addLabourItemRow();
                        }
                        
                        setTimeout(function() {
                            calculateTotals();
                        }, 100); // Small delay to ensure DOM is updated
                    });

                    // Remove labour item row
                    $(document).on('click', '.remove-labour-item', function() {
                        $(this).closest('.labour-item-row').remove();
                        setTimeout(function() {
                            calculateTotals();
                        }, 100); // Small delay to ensure DOM is updated
                    });

                    // Update labour item price when selection changes
                    $(document).on('change', '.labour-item-select', function() {
                        const selectedOption = $(this).find('option:selected');
                        const price = selectedOption.data('price') || 0;
                        $(this).closest('.labour-item-row').find('.labour-price').val(price);
                        calculateTotals();
                    });

                    // Recalculate totals when labour item qty or price changes
                    $(document).on('input', '.labour-qty, .labour-price', function() {
                        calculateTotals();
                    });

                    // Initialize with one empty labour item row
                    addLabourItemRow();

                    // Initialize Select2 for the first labor item select
                    setTimeout(function() {
                        $('.select2-labour').select2({
                            placeholder: "Select Labour Item",
                            allowClear: true
                        });
                    }, 100);
                }

                // Ensure calculateTotals is called when page loads
                setTimeout(function() {
                    calculateTotals();
                }, 300);

                // Also recalculate when the window is fully loaded
                $(window).on('load', function() {
                    setTimeout(function() {
                        calculateTotals();
                    }, 500);
                });

                // Recalculate totals when discount changes
                $('#discount').on('input', function() {
                    calculateTotals();
                });

                // Recalculate totals when shipping changes
                $('#shipping').on('input', function() {
                    calculateTotals();
                });

                // Recalculate totals when GST option changes
                $('input[name="gst_option"]').on('change', function() {
                    calculateTotals();
                });

                // --- Multi-Product Configurator Logic ---
                const backendModules = @json($modules ?? []);

                $('#conf_material').on('change', function() {
                    const materialId = $(this).find(':selected').data('id');
                    const $moduleSelect = $('#conf_module');
                    const $childModuleSelect = $('#conf_child_module');
                    const $childModuleContainer = $('#child-module-container');
                    
                    $moduleSelect.empty().append('<option value="">Select Module</option>');
                    $childModuleSelect.empty().append('<option value="">Select Child Module</option>');
                    
                    if (materialId) {
                        $moduleSelect.prop('disabled', false);
                        let moduleSet = new Set();
                        let childModuleSet = new Set();

                        const filteredModules = backendModules.filter(m => m.material_id == materialId);

                        filteredModules.forEach(mod => {
                            let modNames = [];
                            try {
                                if (typeof mod.name === 'string') {
                                    try {
                                        modNames = JSON.parse(mod.name);
                                    } catch(e) {
                                        modNames = [mod.name];
                                    }
                                } else if (Array.isArray(mod.name)) {
                                    modNames = mod.name;
                                } else {
                                    modNames = [mod.name];
                                }
                            } catch(e) {
                                modNames = [mod.name];
                            }
                            
                            // Add all names to the Module dropdown set
                            modNames.forEach(optName => {
                                if (optName && String(optName).trim() !== '') {
                                    moduleSet.add(String(optName).trim());
                                }
                            });

                            // If type exists, add to Child Module dropdown set
                            if (mod.type && String(mod.type).trim() !== '') {
                                childModuleSet.add(String(mod.type).trim());
                            }
                        });
                        
                        // Populate Module Dropdown
                        moduleSet.forEach(optName => {
                            $moduleSelect.append(`<option value="${optName}">${optName}</option>`);
                        });

                        // Populate Child Module Dropdown
                        if (childModuleSet.size > 0) {
                            childModuleSet.forEach(optName => {
                                $childModuleSelect.append(`<option value="${optName}">${optName}</option>`);
                            });
                            $childModuleContainer.show();
                        } else {
                            $childModuleContainer.hide();
                            $childModuleSelect.val('').trigger('change');
                        }
                    } else {
                        $moduleSelect.prop('disabled', true).append('<option value="">Select Material first</option>');
                        $childModuleContainer.hide();
                        $childModuleSelect.val('').trigger('change');
                    }
                });

                // Add More logic
                $('#btn-add-configured-product').on('click', function() {
                    let seriesId = $('#conf_series').val();
                    let series = $('#conf_series option:selected').data('name') || '';
                    let material = $('#conf_material').val();
                    let moduleVal = $('#conf_module').val();
                    let childModule = ($('#conf_child_module').length ? $('#conf_child_module').val() : '');
                    let socket = ($('#conf_socket').length ? $('#conf_socket').val() : '').trim();
                    let color = ($('#conf_color').length ? $('#conf_color').val() : '').trim();
                    let qty = parseInt($('#conf_qty').val()) || 1;
                    let price = parseInt($('#conf_price').val()) || 0;
                    let discountPerc = 0;
                    let discountAmt = 0;

                    // Validation
                    if (!seriesId || !material || !moduleVal || qty < 1 || price <= 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Validation Error',
                            text: 'Please select Series, Material, Module, and ensure Qty >= 1 and Price > 0.'
                        });
                        return;
                    }

                    // Construct product name
                    let quotationName = ($('#quotation_name').length ? $('#quotation_name').val() : '').trim();
                    if (quotationName.toLowerCase() === 'custom product') {
                        quotationName = '';
                    }
                    let formattedSeries = series.replace(/\s*Series\s*/i, '');
                    let parts = [];
                    if (quotationName) {
                        parts.push(quotationName);
                    }
                    if (formattedSeries) parts.push(formattedSeries);
                    if (material) parts.push(material);
                    if (moduleVal) parts.push(moduleVal);
                    if (childModule) parts.push(childModule);

                    let productName = parts.join(' ');
                    let btn = $(this);
                    btn.prop('disabled', true);
                    
                    let configData = {
                        quotationName: quotationName,
                        series_id: seriesId,
                        series: series,
                        material: material,
                        moduleVal: moduleVal,
                        childModule: childModule,
                        socket: socket,
                        color: color,
                        price: price,
                        discountPerc: discountPerc,
                        discountAmt: discountAmt,
                        switches_6a: ($('#conf_switches_6a').val() || '').trim(),
                        switches_16a: ($('#conf_switches_16a').val() || '').trim(),
                        switch_2way: ($('#conf_2way_switches').val() || '').trim(),
                        switches_heavy: ($('#conf_heavy_switches').val() || '').trim(),
                        switches_curtain: ($('#conf_curtain_switches').val() || '').trim(),
                        switch_dimmer_2: ($('#conf_dimmer_switches').val() || '').trim(),
                        socket_6a: ($('#conf_socket_6a').val() || '').trim(),
                        socket_16a: ($('#conf_socket_16a').val() || '').trim(),
                        fan_reg: ($('#conf_fan_regulator').val() || '').trim(),
                        door_bell: ($('#conf_door_bell').val() || '').trim(),
                        scene_ctrl: ($('#conf_scene_controller').val() || '').trim(),
                        panel_color: ($('#conf_panel_color').val() || '').trim(),
                        frame_color: ($('#conf_frame_color').val() || '').trim(),
                        door_lock: ($('#conf_door_lock').val() || '').trim(),
                        room: ($('#conf_room').val() || '').trim(),
                        location_in_room: ($('#conf_location_room').val() || '').trim(),
                        custom_icon: $('#conf_custom_icon').val() || '',
                        icon_color: $('#conf_icon_color').val() || '',
                        technology: $('#conf_technology').val() || '',
                        curtain_motor: $('#conf_curtain_motor').val() || '',
                        curtain_type: $('#conf_curtain_type').val() || '',
                        curtain_capacity: $('#conf_curtain_capacity').val() || '',
                        curtain_track_type: $('#conf_curtain_track_type').val() || '',
                        track_size: $('#conf_track_size').val() || ''
                    };
                    
                    let authToken = localStorage.getItem("authToken");
                    
                    $.ajax({
                        url: '/api/products/create-configured',
                        type: 'POST',
                        headers: { "Authorization": "Bearer " + authToken },
                        data: {
                            _token: '{{ csrf_token() }}',
                            ...configData
                        },
                        success: function(res) {
                            btn.prop('disabled', false);
                            if (res.success) {
                                let realProductId = res.product_id;
                                let realProductName = res.name;
                                
                                if (selectedItems.has(realProductId)) {
                                    // Duplicate check
                                    let existing = selectedItems.get(realProductId);
                                    existing.quantity = parseInt(existing.quantity) + qty;
                                    selectedItems.set(realProductId, existing);
                                    
                                    Swal.fire({
                                        icon: 'info',
                                        title: 'Updated',
                                        text: 'This configuration is already in the cart. Quantity has been increased.',
                                        timer: 2000,
                                        showConfirmButton: false
                                    });
                                } else {
                                    selectedItems.set(realProductId, {
                                        id: realProductId,
                                        productId: realProductId,
                                        categoryId: seriesId || 'Configured',
                                        category_name: series || 'Custom',
                                        name: realProductName,
                                        price: price,
                                        image: '{{ asset("admin/assets/img/icons/product.svg") }}', // generic icon
                                        code: "CFG",
                                        quantity: qty,
                                        stock: 999,
                                        config: configData
                                    });
                                    
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Added',
                                        text: 'Product added to cart!',
                                        timer: 1000,
                                        showConfirmButton: false
                                    });
                                }
                                
                                // Update UI
                                updateTotalItems();
                                
                                // Reset form
                                $('#quotation_name').val('');
                                $('#conf_series, #conf_material').val('').trigger('change');
                                $('#conf_socket, #conf_color').val('');
                                $('#conf_qty').val('');
                                $('#conf_price').val('');
                                $('#conf_switches_6a, #conf_switches_16a, #conf_2way_switches, #conf_heavy_switches, #conf_curtain_switches, #conf_dimmer_switches, #conf_socket_6a, #conf_socket_16a, #conf_fan_regulator, #conf_door_bell, #conf_scene_controller').val('');
                                $('#conf_door_lock, #conf_room, #conf_location_room').val('').trigger('change');
                                $('#conf_panel_color, #conf_frame_color, #conf_icon_color, #conf_custom_icon, #conf_technology').val('').trigger('change');
                                $('#conf_curtain_motor, #conf_curtain_type, #conf_curtain_capacity, #conf_curtain_track_type').val('').trigger('change');
                                $('#conf_track_size').val('');
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: res.message || 'Failed to create configured product.'
                                });
                            }
                        },
                        error: function(xhr) {
                            btn.prop('disabled', false);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An error occurred while saving the configuration.'
                            });
                        }
                    });
                });

                // Edit Configured Item
                $(document).on('click', '.edit-configured-item', function() {
                    let id = $(this).data('id');
                    let item = selectedItems.get(id);
                    if (item && item.config) {
                        $('#quotation_name').val(item.config.quotationName);
                        $('#conf_series').val(item.config.series_id).trigger('change');
                        $('#conf_material').val(item.config.material).trigger('change');
                        
                        setTimeout(() => {
                            $('#conf_module').val(item.config.moduleVal).trigger('change');
                            $('#conf_child_module').val(item.config.childModule).trigger('change');
                        }, 200);

                        $('#conf_socket').val(item.config.socket);
                        $('#conf_color').val(item.config.color);
                        $('#conf_qty').val(item.quantity);
                        $('#conf_price').val(item.config.price);

                        // Populate config fields
                        $('#conf_switches_6a').val(item.config.switches_6a);
                        $('#conf_switches_16a').val(item.config.switches_16a);
                        $('#conf_2way_switches').val(item.config.switch_2way);
                        $('#conf_heavy_switches').val(item.config.switches_heavy);
                        $('#conf_curtain_switches').val(item.config.switches_curtain);
                        $('#conf_dimmer_switches').val(item.config.switch_dimmer_2);
                        $('#conf_socket_6a').val(item.config.socket_6a);
                        $('#conf_socket_16a').val(item.config.socket_16a);
                        $('#conf_fan_regulator').val(item.config.fan_reg);
                        $('#conf_door_bell').val(item.config.door_bell);
                        $('#conf_scene_controller').val(item.config.scene_ctrl);
                        $('#conf_panel_color').val(item.config.panel_color).trigger('change');
                        $('#conf_frame_color').val(item.config.frame_color).trigger('change');
                        $('#conf_icon_color').val(item.config.icon_color || 'DC').trigger('change');
                        $('#conf_door_lock').val(item.config.door_lock);
                        $('#conf_room').val(item.config.room);
                        $('#conf_location_room').val(item.config.location_in_room);
                        $('#conf_custom_icon').val(item.config.custom_icon).trigger('change');
                        $('#conf_technology').val(item.config.technology).trigger('change');
                        $('#conf_curtain_motor').val(item.config.curtain_motor).trigger('change');
                        $('#conf_curtain_type').val(item.config.curtain_type).trigger('change');
                        $('#conf_curtain_capacity').val(item.config.curtain_capacity).trigger('change');
                        $('#conf_curtain_track_type').val(item.config.curtain_track_type).trigger('change');
                        $('#conf_track_size').val(item.config.track_size);

                        selectedItems.delete(id);
                        updateTotalItems();

                        // Scroll up to configurator
                        $('html, body').animate({
                            scrollTop: $("#configurator-form").offset().top - 50
                        }, 500);
                    }
                });
            });
        </script>
    @endpush
