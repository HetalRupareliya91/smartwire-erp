@extends('layout.app')

@section('title', 'Edit Sales')

@section('content')
    <style>
        .d-none {
            display: none !important;
        }
        .table tbody tr td {
            white-space: normal !important;
            |}
        .select2-container--default .select2-selection--single {
            height: 38px;
            padding-top: 4px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }

        .img-flag {
            vertical-align: middle;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 29px !important;
        }

        /* Ensure Select2 dropdown is visible */
        .select2-dropdown {
            z-index: 9999 !important;
        }

        .select2-container {
            width: 100% !important;
        }

        /* Hide Select2 clear button (cross icon) */
        .select2-selection__clear {
            display: none !important;
        }
        span.select2-selection__choice__remove {
    display: none !important;
}
        hr {
            border: none;
            border-top: 1px solid #e0e0e0;
        }

        /* Product name wrapping */
        .product-name-cell {
            white-space: normal;
            word-wrap: break-word;
            max-width: 200px;
        }
        .btn-loader {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

        .btn-submit:disabled {
    cursor: not-allowed;
    opacity: 0.7;
}
        .sales-edit-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px 16px;
            flex-wrap: wrap;
        }

        .sales-edit-header .page-title {
            margin-right: auto;
        }

        .gst-header,
        .gst-header-options,
        .gst-tax-type {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .custom-radio-label {
            display: inline-flex;
            align-items: flex-start;
            gap: 6px;
            margin-bottom: 0;
            white-space: normal;
        }

        .custom-radio-label input[type="radio"] {
            flex-shrink: 0;
            margin-top: 3px;
        }

        .gst-tax-type {
            display: none;
        }

        @media (max-width: 767.98px) {
            .sales-edit-header {
                /* display: block; */
            }
            .checkboxes{
                gap:15px;
            }

            .sales-edit-header .page-title {
                margin-right: 0;
                margin-bottom: 10px;
            }

            .sales-edit-header .form-check {
                margin-left: 0 !important;
                margin-bottom: 10px;
            }

            .gst-header,
            .gst-header-options,
            .gst-tax-type {
                width: 100%;
            }

            .gst-header-options,
            .gst-tax-type {
                /* display: grid; */
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px 14px;
                align-items: start;
            }

            .custom-radio-label {
                font-size: 14px;
                line-height: 1.4;
            }

            /* Product Name Select2 full width on mobile */
            .product-select + .select2-container,
            .product-select + .select2-container .select2-selection,
            .product-select + .select2-container .select2-selection--multiple,
            .card-order .select2-container {
                width: 100% !important;
                max-width: 100% !important;
            }
            .card-order .input-groupicon,
            .card-order .form-group {
                width: 100% !important;
            }
            .card-order .select2-selection--multiple {
                min-height: 80px;
                width: 100% !important;
            }
            
            /* Table Card Layout for Mobile */
            .table-responsive .table thead {
                display: none;
            }
            .table-responsive .table tbody,
            .table-responsive .table tr,
            .table-responsive .table td {
                display: block;
                width: 100%;
            }
            .table-responsive .table tr {
                margin-bottom: 15px;
                border: 1px solid #dee2e6;
                border-radius: 8px;
                padding: 15px 15px 5px 15px;
                position: relative;
                background-color: #fff;
            }
            .table-responsive .table td {
                border: none;
                padding: 10px 0;
                border-bottom: 1px solid #f1f1f1;
                display: flex;
                align-items: center;
                justify-content: space-between;
                text-align: right;
            }
            .table-responsive .table td:last-child {
                border-bottom: none;
                padding: 0;
                justify-content: flex-end;
            }
            .table-responsive .table td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #495057;
                text-align: left;
                padding-right: 15px;
            }
            .table-responsive .table td.product-name-cell {
                display: block;
                text-align: left;
                padding-bottom: 15px;
                border-bottom: 1px dashed #dee2e6;
            }
            .table-responsive .table td.product-name-cell::before {
                display: none;
            }
            .table-responsive .table td.product-name-cell .product-img {
                float: left;
                margin-right: 10px;
            }
            .table-responsive .table td input {
                width: 120px !important;
                text-align: right;
            }
            .table-responsive .table td .delete-set {
                position: absolute;
                top: 15px;
                right: 15px;
            }
            .table-responsive .table td:last-child::before {
                display: none;
            }
            .table-responsive .table td:first-child {
                display: none;
            }

            #labour-items-container .labour-item-row {
                display: flex;
                flex-wrap: wrap;
                align-items: flex-start;
                margin-bottom: 16px !important;
                row-gap: 10px;
            }

            #labour-items-container .labour-item-row > div {
                max-width: none;
                flex: 0 0 auto;
            }

            #labour-items-container .labour-select-wrap {
                width: calc(100% - 98px);
                padding-right: 8px;
            }

            #labour-items-container .labour-qty-wrap {
                width: 98px;
                padding-left: 0;
            }

            #labour-items-container .labour-price-wrap {
                width: calc(100% - 52px);
                padding-right: 8px;
            }

            #labour-items-container .labour-action {
                width: 52px;
                display: flex;
                align-items: stretch;
                justify-content: flex-end;
            }

            #labour-items-container .labour-item-row .form-control,
            #labour-items-container .labour-item-row .btn {
                height: 40px;
                border-radius: 4px;
            }

            #labour-items-container .labour-item-row .btn {
                width: 40px;
                min-width: 40px;
                padding: 0;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
        }

        #configurator-section .form-control-sm {
            height: 38px !important;
        }

    </style>
    <div class="content">
        <div class="page-header sales-edit-header">
            <div class="page-title">
                <h4 id="main-page-title">Edit Sales</h4>
                <!-- <h6>Edit your sale details</h6> -->

            </div>
                        @php
                            $user = auth()->user();
                        @endphp
                        @php
                            $subAdminId = session('selectedSubAdminId');
                            $role = Auth::user()->role;
                            $savedTaxIds = json_decode($sales->tax_id ?? '[]', true) ?? [];
                            $savedTaxNames = collect($TaxRate ?? [])
                                ->whereIn('id', $savedTaxIds)
                                ->map(function ($tax) {
                                    return strtoupper(trim((string) ($tax->tax_name ?? '')));
                                })
                                ->values()
                                ->toArray();
                            $hasIgst = in_array('IGST', $savedTaxNames, true);
                            $hasCgstOrSgst = in_array('CGST', $savedTaxNames, true) || in_array('SGST', $savedTaxNames, true);
                            $initialGstTaxMode = ($hasIgst && ! $hasCgstOrSgst) ? 'out_state' : 'in_state';
                        @endphp
                        @if ($subAdminId == 1  &&  $role == 'admin')
                            <div class="d-flex align-items-center checkboxes">
                                <div class="form-check ms-3">
                                        <input class="form-check-input" type="checkbox" id="quotationToggle" value="quotation">
                                        <label class="form-check-label" for="quotationToggle">Quotation</label>
                                </div>
                                <div class="form-check ms-3">
                                        <input class="form-check-input" type="checkbox" id="homeQuotationToggle" value="home_quotation">
                                        <label class="form-check-label" for="homeQuotationToggle">Home Automation</label>
                                </div>
                            </div>
                        @endif
            <div class="gst-header mb-2">
                <div class="gst-header-options">
                    <label class="custom-radio-label">
                        <input type="radio" name="gst_option" id="without_gst" value="without_gst"
                            {{ $sales->gst_option === 'without_gst' ? 'checked' : '' }} />
                        Without GST
                    </label>

                    <label class="custom-radio-label">
                        <input type="radio" name="gst_option" id="with_gst" value="with_gst"
                            {{ $sales->gst_option === 'with_gst' ? 'checked' : '' }} />
                        With GST
                    </label>
                    <a href="{{ route('sales.list') }}" class="btn btn-secondary btn-sm" style="margin-left: 15px; padding: 4px 12px; border-radius: 4px; text-decoration: none;">Back</a>
                </div>
            </div>
            <div id="gst-tax-type" class="gst-tax-type mb-2">
                <label class="custom-radio-label">
                    <input type="radio" name="gst_tax_mode" id="in_state_gst" value="in_state"
                        {{ $initialGstTaxMode === 'in_state' ? 'checked' : '' }} />
                    In State GST
                </label>
                <label class="custom-radio-label">
                    <input type="radio" name="gst_tax_mode" id="out_state_gst" value="out_state"
                        {{ $initialGstTaxMode === 'out_state' ? 'checked' : '' }} />
                    Out State GST
                </label>
            </div>

        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-4 col-sm-6 col-6">
                        <input type="hidden" name="update_selse_id" id="update_selse_id" value="{{ $update_id }}">
                        <div class="form-group">
                            <label>Customer</label>
                            <!-- <div class="row"> -->
                            {{-- <div class="col-lg-12 col-sm-10 col-12"> --}}
                                {{-- <select name="user_id" class="form-control">
                                    <option value="">Select Customer</option>
                                    @foreach ($usernames as $user)
                                        <option value="{{ $user->id }}"
                                            {{ $sales->user_id == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select> --}}
                                <select name="customer_id" id="customer_id" class="form-control select2">
                                    <option value="">Select Customer</option>
                                    @foreach ($usernames as $user)
                                        <option
                                            value="{{ $user->id }}"
                                            data-phone="{{ $user->phone }}"
                                            {{ $sales->user_id == $user->id ? 'selected' : '' }}
                                        >
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            {{-- </div> --}}
                            <!-- </div> -->
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Customer Number</label>
                            <div class="input-groupicon">
                                <input type="tel" id="customer_phone" class="form-control" placeholder="Customer number"
                                    name="customer_phone" value="{{ $sales->user->phone ?? '' }}" readonly>
                                <span class="error_customerphone"></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Order Date</label>
                            <div class="input-groupicon">
                                <input type="date" class="form-control" name="order_date" 
                                    value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" required>
                                    {{-- value="{{ \Carbon\Carbon::parse($sales->created_at)->format('Y-m-d') }}" required> --}}
                            </div>
                        </div>
                    </div>

                    <!-- Multi-Product Configurator Section -->
                    <div id="configurator-section" class="col-lg-12 col-sm-12 d-none">
                <div class="card card-order">
                    <div class="card-body" style="padding: 15px;">
                        <h5 class="mb-3">Multi-Product Configurator</h5>
                        
                        <!-- Quotation Name and Row 1 -->
                        <div class="row mb-2">
                            <!-- Quotation Name removed -->
                            <div class="col-md-2 col-6 mb-2">
                                <label class="form-label" style="font-size: 13px;">Series <span class="text-danger">*</span></label>
                                <select id="conf_series" class="form-control form-control-sm select2">
                                    <option value="">Select Series</option>
                                    @foreach($category as $cat)
                                        <option value="{{ $cat->id }}" data-name="{{ $cat->name }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-6 mb-2">
                                <label class="form-label" style="font-size: 13px;">Material <span class="text-danger">*</span></label>
                                <select id="conf_material" class="form-control form-control-sm select2">
                                    <option value="">Select Material</option>
                                    @foreach($materials as $material)
                                        <option value="{{ $material->name }}" data-id="{{ $material->id }}">{{ $material->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-6 mb-2">
                                <label class="form-label" style="font-size: 13px;">Module <span class="text-danger">*</span></label>
                                <select id="conf_module" class="form-control form-control-sm select2" disabled>
                                    <option value="">Select Material first</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-6 mb-2" id="child-module-container" style="display:none;">
                                <label class="form-label" style="font-size: 13px;">Child Module</label>
                                <select id="conf_child_module" class="form-control form-control-sm select2">
                                    <option value="">Select Child Module</option>
                                </select>
                            </div>
                            <!-- Socket removed -->
                            <div class="col-md-2 col-6 mb-2">
                                <label class="form-label"> Qty <span class="text-danger">*</span></label>
                                <input type="number" id="conf_qty" class="form-control form-control-sm" value="1" min="1">
                            </div>
                            <div class="col-md-2 col-6 mb-2">
                                <label class="form-label" style="font-size: 13px;">Price <span class="text-danger">*</span></label>
                                <input type="number" id="conf_price" class="form-control form-control-sm" step="1" value="0" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                            </div>
                        </div>
                        
                        <!-- Custom Configuration Fields for Order -->
                            <hr class="mt-3 mb-3">
                            <h6 class="mb-2" style="font-size: 14px; color: #1b2850;">Configuration Details</h6>
                            
                            <!-- Configuration Details Layout Styles -->
                            <style>
                                @media (min-width: 768px) {
                                    .col-md-20-percent {
                                        flex: 0 0 20%;
                                        max-width: 20%;
                                    }
                                }
                            </style>
                            <!-- Switches -->
                            <div class="row mb-2">
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">6A SW</label>
                                    <input type="number" id="conf_switches_6a" class="form-control form-control-sm" min="0" placeholder="0" value="{{ $sales->conf_switches_6a ?? '' }}">
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">Switch (16A)</label>
                                    <input type="number" id="conf_switches_16a" class="form-control form-control-sm" min="0" placeholder="0" value="{{ $sales->conf_switches_16a ?? '' }}">
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;" title="2Way Switches (HV HW Relay)">TW SW</label>
                                    <input type="number" id="conf_2way_switches" class="form-control form-control-sm" min="0" placeholder="0" value="{{ $sales->conf_switch_2way ?? '' }}">
                                </div>
                                <!-- <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;" title="Heavy (HV) Switches (HV Relay)">HV Switch</label>
                                    <input type="number" id="conf_heavy_switches" class="form-control form-control-sm" min="0" placeholder="0" value="{{ $sales->conf_switches_heavy ?? '' }}">
                                </div> -->
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">Curtain Switch</label>
                                    <input type="number" id="conf_curtain_switches" class="form-control form-control-sm" min="0" placeholder="0" value="{{ $sales->conf_switches_curtain ?? '' }}">
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">2DIM SW</label>
                                    <input type="number" id="conf_dimmer_switches" class="form-control form-control-sm" min="0" placeholder="0" value="{{ $sales->conf_switch_dimmer_2 ?? '' }}">
                                </div>
                            
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;" title="Socket (6A) (1-Socket)">Socket (6A)</label>
                                    <input type="number" id="conf_socket_6a" class="form-control form-control-sm" min="0" placeholder="0" value="{{ $sales->conf_socket_6a ?? '' }}">
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;" title="Socket (16A) (E-Socket)">Socket (16A)</label>
                                    <input type="number" id="conf_socket_16a" class="form-control form-control-sm" min="0" placeholder="0" value="{{ $sales->conf_socket_16a ?? '' }}">
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">Fan Regulator</label>
                                    <input type="number" id="conf_fan_regulator" class="form-control form-control-sm" min="0" placeholder="0" value="{{ $sales->conf_fan_reg ?? '' }}">
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">Door Bell</label>
                                    <input type="number" id="conf_door_bell" class="form-control form-control-sm" min="0" placeholder="0" value="{{ $sales->conf_door_bell ?? '' }}">
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">SC</label>
                                    <input type="number" id="conf_scene_controller" class="form-control form-control-sm" min="0" placeholder="0" value="{{ $sales->conf_scene_ctrl ?? '' }}">
                                </div>
                            
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">Panel Color</label>
                                    <select id="conf_panel_color" class="form-control form-control-sm select2">
                                        <option value="">Select Panel Color</option>
                                        <option value="Black" {{ ($sales->conf_panel_color ?? '') == 'Black' ? 'selected' : '' }}>Black</option>
                                        <option value="White" {{ ($sales->conf_panel_color ?? '') == 'White' ? 'selected' : '' }}>White</option>
                                        <option value="Gold" {{ ($sales->conf_panel_color ?? '') == 'Gold' ? 'selected' : '' }}>Gold</option>
                                        <option value="Royal Blue" {{ ($sales->conf_panel_color ?? '') == 'Royal Blue' ? 'selected' : '' }}>Royal Blue</option>
                                        <option value="Light Gray" {{ ($sales->conf_panel_color ?? '') == 'Light Gray' ? 'selected' : '' }}>Light Gray</option>
                                        <option value="Gray" {{ ($sales->conf_panel_color ?? '') == 'Gray' ? 'selected' : '' }}>Gray</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">Frame Color</label>
                                    <select id="conf_frame_color" class="form-control form-control-sm select2">
                                        <option value="">Select Frame Color</option>
                                        <option value="Chrome" {{ ($sales->conf_frame_color ?? '') == 'Chrome' ? 'selected' : '' }}>Chrome</option>
                                        <option value="Gold" {{ ($sales->conf_frame_color ?? '') == 'Gold' ? 'selected' : '' }}>Gold</option>
                                        <option value="Rose Gold" {{ ($sales->conf_frame_color ?? '') == 'Rose Gold' ? 'selected' : '' }}>Rose Gold</option>
                                        <option value="Black" {{ ($sales->conf_frame_color ?? '') == 'Black' ? 'selected' : '' }}>Black</option>
                                        <option value="Silver" {{ ($sales->conf_frame_color ?? '') == 'Silver' ? 'selected' : '' }}>Silver</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">Icon Color</label>
                                    <select id="conf_icon_color" class="form-control form-control-sm select2">
                                        <option value="DC" {{ ($sales->conf_icon_color ?? 'DC') == 'DC' ? 'selected' : '' }}>DC</option>
                                        <option value="RGB" {{ ($sales->conf_icon_color ?? '') == 'RGB' ? 'selected' : '' }}>RGB</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">Digital Door Lock</label>
                                    <select id="conf_door_lock" class="form-control form-control-sm select2">
                                        <option value="">Select Option</option>
                                        <option value="Yes" {{ ($sales->conf_door_lock ?? '') == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ ($sales->conf_door_lock ?? '') == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Fingerprint / Biometric" {{ ($sales->conf_door_lock ?? '') == 'Fingerprint / Biometric' ? 'selected' : '' }}>Fingerprint / Biometric</option>
                                        <option value="RFID / Key Card" {{ ($sales->conf_door_lock ?? '') == 'RFID / Key Card' ? 'selected' : '' }}>RFID / Key Card</option>
                                        <option value="Password / Keypad" {{ ($sales->conf_door_lock ?? '') == 'Password / Keypad' ? 'selected' : '' }}>Password / Keypad</option>
                                        <option value="Smart / App Controlled" {{ ($sales->conf_door_lock ?? '') == 'Smart / App Controlled' ? 'selected' : '' }}>Smart / App Controlled</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">Room</label>
                                    <select id="conf_room" class="form-control form-control-sm select2">
                                        <option value="">Select Room</option>
                                        <option value="Living Room" {{ ($sales->conf_room ?? '') == 'Living Room' ? 'selected' : '' }}>Living Room</option>
                                        <option value="Master Bedroom" {{ ($sales->conf_room ?? '') == 'Master Bedroom' ? 'selected' : '' }}>Master Bedroom</option>
                                        <option value="Guest Bedroom" {{ ($sales->conf_room ?? '') == 'Guest Bedroom' ? 'selected' : '' }}>Guest Bedroom</option>
                                        <option value="Kids Bedroom" {{ ($sales->conf_room ?? '') == 'Kids Bedroom' ? 'selected' : '' }}>Kids Bedroom</option>
                                        <option value="Kitchen" {{ ($sales->conf_room ?? '') == 'Kitchen' ? 'selected' : '' }}>Kitchen</option>
                                        <option value="Dining Room" {{ ($sales->conf_room ?? '') == 'Dining Room' ? 'selected' : '' }}>Dining Room</option>
                                        <option value="Bathroom" {{ ($sales->conf_room ?? '') == 'Bathroom' ? 'selected' : '' }}>Bathroom</option>
                                        <option value="Hall" {{ ($sales->conf_room ?? '') == 'Hall' ? 'selected' : '' }}>Hall</option>
                                        <option value="Balcony" {{ ($sales->conf_room ?? '') == 'Balcony' ? 'selected' : '' }}>Balcony</option>
                                        <option value="Office / Study" {{ ($sales->conf_room ?? '') == 'Office / Study' ? 'selected' : '' }}>Office / Study</option>
                                        <option value="Home Theater" {{ ($sales->conf_room ?? '') == 'Home Theater' ? 'selected' : '' }}>Home Theater</option>
                                        <option value="Garage" {{ ($sales->conf_room ?? '') == 'Garage' ? 'selected' : '' }}>Garage</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">Location</label>
                                    <input type="text" id="conf_location_room" class="form-control form-control-sm" placeholder="Location" value="{{ $sales->conf_location_in_room ?? '' }}">
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">Custom Icon Selection</label>
                                    <select id="conf_custom_icon" class="form-control form-control-sm select2">
                                        <option value="">Select Option</option>
                                        <option value="Yes" {{ ($sales->conf_custom_icon ?? '') == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ ($sales->conf_custom_icon ?? 'No') == 'No' ? 'selected' : '' }}>No</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">Technology</label>
                                    <select id="conf_technology" class="form-control form-control-sm select2">
                                        <option value="">Select Tech</option>
                                        @foreach($connectivities as $connectivity)
                                            <option value="{{ $connectivity->connectivity_name }}" {{ ($sales->conf_technology ?? '') == $connectivity->connectivity_name ? 'selected' : '' }}>{{ $connectivity->connectivity_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">Curtain Motor</label>
                                    <select id="conf_curtain_motor" class="form-control form-control-sm select2">
                                        <option value="">Select Option</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">Type</label>
                                    <select id="conf_curtain_type" class="form-control form-control-sm select2">
                                        <option value="">Select Type</option>
                                        <option value="American">American</option>
                                        <option value="Arabian">Arabian</option>
                                        <option value="Roller">Roller</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">Capacity</label>
                                    <select id="conf_curtain_capacity" class="form-control form-control-sm select2">
                                        <option value="">Select Capacity</option>
                                        <option value="1.2nm">1.2nm</option>
                                        <option value="2.5nm">2.5nm</option>
                                        <option value="3nm">3nm</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">Curtain Track Type</label>
                                    <select id="conf_curtain_track_type" class="form-control form-control-sm select2">
                                        <option value="">Select Track Type</option>
                                        <option value="Imported Track">Imported Track</option>
                                        <option value="Imported Ripple Track">Imported Ripple Track</option>
                                        <option value="Super Silent Track">Super Silent Track</option>
                                        <option value="Super Silent Ripple Track">Super Silent Ripple Track</option>
                                        <option value="Manual Hand Bending Track">Manual Hand Bending Track</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <label class="form-label" style="font-size: 12px;">Track Size (Feet)</label>
                                    <input type="text" id="conf_track_size" class="form-control form-control-sm" placeholder="Feet">
                                </div>
                                <div class="col-6 col-md-20-percent mb-2">
                                    <button type="button" id="btn-add-configured-product" class="btn btn-primary w-100" style="background-color: #1b2850; border-color: #1b2850; padding: 6px 15px; font-size: 14px; margin-top: 26px;">
                                        + Save
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                    </div>
                </div> <!-- Close previous row -->

                <div class="card card-order">
                    <div class="card-body" style="padding: 15px;">
                        <div class="row">
                            <div class="col-lg-12 col-sm-12 col-12">
                                <div class="form-group">
                                    <label>Product Name</label>
                            <div class="input-groupicon">
                                <!-- Product Select Dropdown -->

                                <select name="product_id[]" class="form-control product-select" multiple="multiple">
                                    @php
                                        $user = auth()->user();
                                        $branchIdToUse = $user->role === 'staff' ? $user->branch_id : $user->id;
                                        $settings = \DB::table('settings')->where('branch_id', $branchIdToUse)->first();
                                        $currencySymbol = $settings->currency_symbol ?? '₹';
                                        $currencyPosition = $settings->currency_position ?? 'left';
                                        // Collect selected product IDs from sales items or old input
                                        $selectedProductIds = old(
                                            'product_id',
                                            $sales->order_items->pluck('product_id')->toArray(),
                                        );
                                        $selectedProductIds = array_map('strval', $selectedProductIds); // Ensure all are strings
                                    @endphp

                                    @foreach ($products as $product)
                                        @php
                                            $images = json_decode($product->images ?? '', true);
                                            $imageUrl =
                                                !empty($images) && isset($images[0])
                                                    ? env('ImagePath') . 'storage/' . $images[0]
                                                    : env('ImagePath') . '/admin/assets/img/product/noimage.png';
                                            $priceFormatted = number_format($product->price, 2);
                                            $displayPrice =
                                                $currencyPosition === 'right'
                                                    ? $priceFormatted . ' ' . $currencySymbol
                                                    : $currencySymbol . $priceFormatted;
                                                    
                                            $prodName = $product->full_name ?? $product->name ?? 'N/A';
                                            $pConfigData = is_string(optional($product)->configuration_json) ? json_decode(optional($product)->configuration_json, true) : optional($product)->configuration_json;
                                            if (!empty($pConfigData)) {
                                                $pParts = [];
                                                if (!empty($pConfigData['quotationName']) && strcasecmp(trim($pConfigData['quotationName']), 'Custom Product') !== 0) $pParts[] = $pConfigData['quotationName'];
                                                if (!empty($pConfigData['series'])) $pParts[] = trim(preg_replace('/\s*Series\s*/i', '', $pConfigData['series']));
                                                if (!empty($pConfigData['material'])) $pParts[] = $pConfigData['material'];
                                                if (!empty($pConfigData['moduleVal'])) $pParts[] = $pConfigData['moduleVal'];
                                                if (!empty($pConfigData['childModule'])) $pParts[] = $pConfigData['childModule'];
                                                if (count($pParts) > 0) {
                                                    $prodName = implode(' ', $pParts);
                                                }
                                            }
                                        @endphp

                                        <option value="{{ $product->id }}" data-image="{{ $imageUrl }}"
                                            data-price="{{ $product->price }}" data-name="{{ $prodName }}"
                                            {{ in_array((string) $product->id, $selectedProductIds) ? 'selected' : '' }}>
                                            {{ $prodName }} - {{ $displayPrice }}
                                        </option>
                                    @endforeach
                                </select>

                                <!-- <div class="addonset">
                                    <img src="{{ env('ImagePath') . 'admin/assets/img/icons/scanner.svg' }}"
                                        alt="img">
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-sm-6 col-12 ms-auto">
                        <div class="form-group">
                            <label>Profit(%)</label>
                            <input type="number" class="form-control" id="profit-input" value="{{ $sales->sale_profit ?? 0 }}" min="0" max="100" step="0.01">
                        </div>
                    </div>
                </div>
                <div class="table-responsive mb-3">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product Name</th>
                                    <th class="wifi-col">Wifi</th>
                                    <th>QTY</th>
                                    <th>Price</th>
                                    <th>Profit Amt</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="product-table-body">
                                <!-- Existing items (if any) -->
                                @forelse ($sales->order_items as $index => $item)
                                    @php
                                        $configData = is_string(optional($item->product)->configuration_json) ? json_decode(optional($item->product)->configuration_json, true) : optional($item->product)->configuration_json;
                                        $isLegacy = false;
                                        if (empty($configData)) {
                                            $isLegacy = true;
                                            $configData = [];
                                            $legacyMap = [
                                                'switches_6a' => 'conf_switches_6a',
                                                'switches_16a' => 'conf_switches_16a',
                                                'switches_2way' => 'conf_switch_2way',
                                                'switches_heavy' => 'conf_switches_heavy',
                                                'switches_curtain' => 'conf_switches_curtain',
                                                'switch_dimmer_2' => 'conf_switch_dimmer_2',
                                                'socket_6a' => 'conf_socket_6a',
                                                'socket_16a' => 'conf_socket_16a',
                                                'fan_reg' => 'conf_fan_reg',
                                                'door_bell' => 'conf_door_bell',
                                                'scene_ctrl' => 'conf_scene_ctrl',
                                                'panel_color' => 'conf_panel_color',
                                                'frame_color' => 'conf_frame_color',
                                                'icon_color' => 'conf_icon_color',
                                                'door_lock' => 'conf_door_lock',
                                                'room' => 'conf_room',
                                                'location_in_room' => 'conf_location_in_room',
                                                'custom_icon' => 'conf_custom_icon',
                                                'technology' => 'conf_technology',
                                                'curtain_motor' => 'conf_curtain_motor',
                                                'curtain_type' => 'conf_curtain_type',
                                                'curtain_capacity' => 'conf_curtain_capacity',
                                                'curtain_track_type' => 'conf_curtain_track_type',
                                                'track_size' => 'conf_track_size'
                                            ];
                                            foreach ($legacyMap as $newKey => $oldKey) {
                                                if (isset($item->$oldKey) && $item->$oldKey !== '' && $item->$oldKey !== null) {
                                                    $configData[$newKey] = $item->$oldKey;
                                                }
                                            }
                                            
                                            // Top level config fields for legacy products
                                            if (isset($item->product)) {
                                                $configData['series_id'] = $item->product->category_id ?? null;
                                                $configData['material'] = $item->product->frame_material ?? null;
                                                $configData['moduleVal'] = $item->product->module ?? null;
                                                $configData['socket'] = $item->product->socket ?? null;
                                                $configData['color'] = $item->product->frame_color ?? null;
                                            }
                                            // clean up nulls so it behaves correctly
                                            $configData = array_filter($configData, function($v) { return $v !== null && $v !== ''; });
                                        }

                                        $configDetailsHtml = '';
                                        if (!empty($configData)) {
                                            $details = [];
                                            $map = [
                                                'color' => 'Color',
                                                'switches_6a' => '6A SW',
                                                'switches_16a' => 'Switches (16A)',
                                                'switches_2way' => 'TW SW',
                                                'switches_heavy' => 'HV Switches',
                                                'switches_curtain' => 'Curtain Switches',
                                                'switch_dimmer_2' => '2DIM SW',
                                                'socket_6a' => 'Socket (6A)',
                                                'socket_16a' => 'Socket (16A)',
                                                'fan_reg' => 'Fan Regulator',
                                                'door_bell' => 'Door Bell',
                                                'scene_ctrl' => 'SC',
                                                'panel_color' => 'Panel Color',
                                                'frame_color' => 'Frame Color',
                                                'icon_color' => 'Icon Color',
                                                'door_lock' => 'Digital Door Lock',
                                                'room' => 'Room',
                                                'location_in_room' => 'Location',
                                                'custom_icon' => 'Custom Icon',
                                                'technology' => 'Technology',
                                                'curtain_motor' => 'Curtain Motor',
                                                'curtain_type' => 'Type',
                                                'curtain_capacity' => 'Capacity',
                                                'curtain_track_type' => 'Curtain Track Type',
                                                'track_size' => 'Track Size'
                                            ];
                                            foreach ($map as $key => $label) {
                                                $val = $configData[$key] ?? null;
                                                if ($val !== null && $val !== '' && $val !== '0' && $val != 0 && $val !== 'No' && $val !== 'DC') {
                                                    $details[] = "<b>{$label}:</b> {$val}";
                                                }
                                            }
                                            if (count($details) > 0) {
                                                $configDetailsHtml = '<div class="config-details-container" style="font-size: 11px; color: #666; margin-top: 4px; line-height: 1.4; white-space: normal; word-break: break-word; text-align: left;">' . implode(' | ', $details) . '</div>';
                                            }
                                        }
                                    @endphp
                                    <tr data-product-id="{{ $item->product_id }}" data-base-name="{{ $item->product->full_name ?? $item->product->name ?? '' }}" {!! !empty($configData) ? "data-config='" . htmlspecialchars(json_encode($configData), ENT_QUOTES, 'UTF-8') . "'" : "" !!}>
                                        <td data-label="#">{{ $index + 1 }}</td>
                                        <td data-label="Product Name" class="product-name-cell">
                                            @php
                                                $images = json_decode($item->product->images ?? '', true);
                                            @endphp
                                            @if (isset($sales) && $sales->quotation_status !== 'home_quotation')
                                            <a class="product-img">
                                                @if (!empty($images) && isset($images[0]))
                                                    <img src="{{ env('ImagePath') . 'storage/' . $images[0] }}"
                                                        alt="product" width="40">
                                                @else
                                                    <img src="{{ env('ImagePath') . '/admin/assets/img/product/noimage.png' }}"
                                                        alt="No image" width="40">
                                                @endif
                                            </a>
                                            @endif
                                            @php
                                                $displayName = $item->product->full_name ?? $item->product->name ?? 'N/A';
                                                
                                                if ($isLegacy && isset($sales) && $sales->quotation_status == 'home_quotation') {
                                                    $nameIsGeneric = (strcasecmp(trim($item->product->name ?? ''), 'Custom Product') === 0);
                                                    if ($nameIsGeneric) {
                                                        $parts = [];
                                                        $seriesName = $item->product->category->name ?? '';
                                                        if (!empty($seriesName)) {
                                                            $parts[] = trim(preg_replace('/\s*Series\s*/i', '', $seriesName));
                                                        }
                                                        
                                                        if (!empty($item->product->frame_material)) $parts[] = $item->product->frame_material;
                                                        if (!empty($item->product->module)) $parts[] = $item->product->module;
                                                        if (!empty($item->product->socket)) $parts[] = $item->product->socket;
                                                        if (!empty($item->product->frame_color)) $parts[] = $item->product->frame_color;
                                                        
                                                        if (count($parts) > 0) {
                                                            $displayName = implode(' ', $parts);
                                                        }
                                                    }
                                                } elseif (!empty($configData) && !$isLegacy) {
                                                    $nameIsGeneric = (strcasecmp(trim($configData['quotationName'] ?? ''), 'Custom Product') === 0);
                                                    if ($nameIsGeneric) {
                                                        $cParts = [];
                                                        if (!empty($configData['series'])) $cParts[] = trim(preg_replace('/\s*Series\s*/i', '', $configData['series']));
                                                        if (!empty($configData['material'])) $cParts[] = $configData['material'];
                                                        if (!empty($configData['moduleVal'])) $cParts[] = $configData['moduleVal'];
                                                        if (!empty($configData['childModule'])) $cParts[] = $configData['childModule'];
                                                        if (count($cParts) > 0) {
                                                            $displayName = implode(' ', $cParts);
                                                        }
                                                    } else if (!empty($configData['quotationName'])) {
                                                        $displayName = $configData['quotationName'];
                                                    }
                                                }
                                            @endphp
                                            <a href="javascript:void(0);">{{ $displayName }}</a>
                                            {!! $configDetailsHtml !!}
                                        </td>
                                        <td data-label="Wifi" class="wifi-col">
                                            <div class="form-check form-switch mb-1">
                                                <input class="form-check-input wifi-checkbox" type="checkbox" name="is_wifi[{{ $item->product_id }}]" value="1" {{ $item->is_wifi ? 'checked' : '' }} data-product-id="{{ $item->product_id }}">
                                            </div>
                                            <input type="number" name="wifi_prices[{{ $item->product_id }}]" class="form-control wifi-price-input {{ $item->is_wifi ? '' : 'd-none' }}" value="{{ $item->is_wifi ? ($item->wifi_price > 0 ? number_format($item->wifi_price, 0, '.', '') : '1275') : '' }}" step="1" min="0" data-product-id="{{ $item->product_id }}" placeholder="Price" style="width: 80px;" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                                        </td>
                                        <td data-label="QTY">
                                            <input type="number" name="quantities[{{ $item->product_id }}]"
                                                class="form-control quantity-input"
                                                value="{{ number_format($item->quantity, 2, '.', '') }}" step="1"
                                                min="0" data-product-id="{{ $item->product_id }}" style="width: 80px;">
                                        </td>
                                        <td data-label="Price">
                                            <input type="number"
                                                   name="prices[{{ $item->product_id }}]"
                                                   class="form-control price-input"
                                                   value="{{ number_format($item->price, 0, '.', '') }}"
                                                   step="1"
                                                   min="0"
                                                   data-product-id="{{ $item->product_id }}"
                                                   style="width: 100px;" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                                        </td>
                                        <td data-label="Profit Amt">
                                            <span class="profit-amount">{{ number_format($item->profit_amt ?? 0, 2, '.', '') }}</span>
                                        </td>
                                        <td data-label="Subtotal">
                                            <span class="total-amount">{{ number_format($item->price * $item->quantity, 2) }}</span>
                                        </td>
                                        <td data-label="Action">
                                            <a href="javascript:void(0);" class="delete-set">
                                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/delete.svg' }}"
                                                    alt="svg">
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="no-products-row">
                                        <td colspan="8" class="text-center">No products selected</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <!-- <tr>
                                                <td colspan="4" class="text-end fw-bold">Subtotal:</td>
                                                <td colspan="2">
                                                    <span id="order-subtotal">{{ number_format($sales->order_items->sum('total_amount'), 2) }}</span>
                                                </td>
                                            </tr> -->
                                </tbody>
                        </table>
                    </div>
                <div class="row">
                    <div class="col-lg-3 col-sm-6 col-6" id="discount-wrapper">
                        <div class="form-group">
                            <label>Discount(%)</label>
                            <input type="number" class="form-control" name="discount" id="discount-input"
                                value="{{ $sales->discount ?? 0 }}" min="0" step="0.01">
                            <div id="discount-error" class="text-danger mt-1" style="display:none;"></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Shipping</label>
                            <input type="number" class="form-control" name="shipping" id="shipping-input"
                                value="{{ $sales->shipping ?? 0 }}" min="0" step="0.01">
                            <div id="shipping-error" class="text-danger mt-1" style="display:none;"></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Payment Method</label>
                            <select class="select form-control" name="payment_method">
                                <option value="pending" {{ $sales->payment_method == 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="cash" {{ $sales->payment_method == 'cash' ? 'selected' : '' }}>Cash
                                </option>
                                <option value="debit" {{ $sales->payment_method == 'debit' ? 'selected' : '' }}>Debit
                                </option>
                                <option value="scan" {{ $sales->payment_method == 'scan' ? 'selected' : '' }}>Scan
                                </option>
                                 <option value="cheque" {{ $sales->payment_method == 'cheque' ? 'selected' : '' }}>Cheque
                                </option>
                                <option value="cash+online" {{ $sales->payment_method == 'cash+online' ? 'selected' : '' }}>Cash+Online
                                </option>
                                <option value="online" {{ $sales->payment_method == 'online' ? 'selected' : '' }}>Online
                                </option>
                            </select>
                        </div>
                    </div>
                    {{-- <div class="col-lg-3 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Payment Method</label>
                            <select class="select form-control" name="payment_method">
                                @if($sales->payment_method)
                                    <option value="{{ $sales->payment_method }}" selected>
                                        {{ ucfirst($sales->payment_method) }}
                                    </option>
                                @endif
                            </select>
                        </div>
                    </div> --}}

                    {{-- <div class="col-lg-3 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Payment Status</label>
                            <select class="select form-control" name="status">
                                <option value="completed" {{ $sales->payment_status == 'completed' ? 'selected' : '' }}>Completed
                                </option>
                                <option value="pending" {{ $sales->payment_status == 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="failed" {{ $sales->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                            </select>
                        </div>
                    </div> --}}
                    <div class="col-lg-3 col-sm-6 col-6">
                        <div class="form-group">
                            <label>Payment Status</label>
                            <select class="select form-control" name="status">
                                <option value="pending" {{ $sales->payment_status == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="partially" {{ $sales->payment_status == 'partially' ? 'selected' : '' }}>
                                    Partially Paid
                                </option>

                                <option value="completed" {{ $sales->payment_status == 'completed' ? 'selected' : '' }}>
                                    Completed
                                </option>
                            </select>
                        </div>
                    </div>
                </div> <!-- Close the previous row -->

                <div class="row ">
                        <div class="col-lg-6 mb-3">
                        <div class="form-group">
                            <label>Remarks</label>
                            <textarea class="form-control" name="remarks" id="remarks" rows="6" placeholder="Enter any remarks">{{ old('remarks', $sales->remarks ?? '') }}</textarea>
                        </div>
                    </div>
                        <div class="col-lg-6 justify-content-end">
                            @php
                                // 1. Calculate Product Subtotal (Pre-discount sum)
                                $productsSubtotal = 0;
                                $itemDiscountTotal = 0;
                                foreach ($sales->order_items as $item) {
                                    $discountPerc = $item->discount ?? 0;
                                    $originalPrice = $item->price;
                                    
                                    $rowPreDiscountTotal = $originalPrice * $item->quantity;
                                    $rowDiscountAmt = $rowPreDiscountTotal * ($discountPerc / 100);
                                    
                                    $productsSubtotal += $rowPreDiscountTotal;
                                    $itemDiscountTotal += $rowDiscountAmt;
                                }
                                
                                // 2. Calculate Global Discount on Products only
                                $totalDiscountAmount = $sales->discount_amount ?? 0;
                                
                                // 3. After Discount (Products only)
                                $productsAfterDiscount = $productsSubtotal - $totalDiscountAmount;
                                
                                // 4. Calculate Labour Subtotal
                                $labourSubtotal = 0;
                                if (isset($sales) && $sales->labour_items) {
                                    $labourSubtotal = $sales->labour_items->sum(function($item) {
                                        return $item->qty * $item->price;
                                    });
                                }
                                
                                // 5. Calculate Shipping
                                $shippingCost = $sales->shipping ?? 0;
                                
                                // 6. Calculate Taxes on (Products After Discount) only
                                $taxRates = $TaxRate;
                                $totalTaxAmount = 0;
                                $taxDetails = [];
                                
                                foreach ($taxRates as $tax) {
                                    $taxAmount = ($productsAfterDiscount * $tax->tax_rate) / 100;
                                    $taxDetails[] = [
                                        'name' => $tax->tax_name,
                                        'rate' => $tax->tax_rate,
                                        'amount' => $taxAmount,
                                    ];
                                    $totalTaxAmount += $taxAmount;
                                }
                                
                                // 7. Grand Total
                                $grandTotal = $productsAfterDiscount + $labourSubtotal + $shippingCost + $totalTaxAmount;
                            @endphp

                            <!-- Labour Items Section -->
                            @if ($subAdminId == 1  &&  $role == 'admin')
                            <div class="col-lg-12 mb-3">
                                <div class="select-split">
                                    <div class="select-group w-100">
                                        <hr>
                                        <h5 style=" font-weight: 600; font-size: 19px; ">Labour Items</h5>
                                        <div id="labour-items-container">
                                            <!-- Existing labour items will be added here dynamically -->
                                        </div>
                                        <hr>
                                    </div>
                                </div>
                            </div>
                            @endif
                            <!-- End Labour Items Section -->

                            <div class="total-order w-100 max-widthauto m-auto mb-4">
                                <ul>
                                    <li class="subtotal">
                                        <h4>Subtotal (Products)</h4>
                                        <h5>
                                            @if ($setting->currency_position === 'right')
                                                <span
                                                    id="subtotal-display">{{ number_format($productsSubtotal, 2) }}</span>{{ $setting->currency_symbol ?? '₹' }}
                                            @else
                                                {{ $setting->currency_symbol ?? '₹' }}<span
                                                    id="subtotal-display">{{ number_format($productsSubtotal, 2) }}</span>
                                            @endif
                                        </h5>
                                    </li>

                                    <li class="discount">
                                        <h4>Discount Amount</h4>
                                        <h5>
                                            @if ($setting->currency_position === 'right')
                                                <span
                                                    id="discount-amount">{{ number_format($totalDiscountAmount, 2) }}</span>{{ $setting->currency_symbol ?? '₹' }}
                                            @else
                                                {{ $setting->currency_symbol ?? '₹' }}<span
                                                    id="discount-amount">{{ number_format($totalDiscountAmount, 2) }}</span>
                                            @endif
                                        </h5>
                                    </li>

                                    <li class="after-discount">
                                        <h4>Price After Discount</h4>
                                        <h5>
                                            @if ($setting->currency_position === 'right')
                                                <span
                                                    id="after-discount-display">{{ number_format($productsAfterDiscount, 2) }}</span>{{ $setting->currency_symbol ?? '₹' }}
                                            @else
                                                {{ $setting->currency_symbol ?? '₹' }}<span
                                                    id="after-discount-display">{{ number_format($productsAfterDiscount, 2) }}</span>
                                            @endif
                                        </h5>
                                    </li>

                                    

                                    <div class="tax-section">
                                        @foreach ($TaxRate as $tax)
                                            <li class="tax-line" data-tax-name="{{ strtoupper($tax->tax_name) }}">
                                                <h4>{{ $tax->tax_name }}</h4>
                                                <h5>{{ number_format($tax->tax_rate, 2) }}% (
                                                    @if ($setting->currency_position === 'right')
                                                        <span class="tax-amount"
                                                            data-rate="{{ $tax->tax_rate }}"
                                                            data-tax-name="{{ strtoupper($tax->tax_name) }}">0.00</span>{{ $setting->currency_symbol ?? '₹' }}
                                                    @else
                                                        {{ $setting->currency_symbol ?? '₹' }}<span class="tax-amount"
                                                            data-rate="{{ $tax->tax_rate }}"
                                                            data-tax-name="{{ strtoupper($tax->tax_name) }}">0.00</span>
                                                    @endif
                                                    )
                                                </h5>
                                            </li>
                                        @endforeach
                                    </div>
<li class="labour-cost" style="display: {{ $labourSubtotal > 0 ? 'flex' : 'none' }};">
                                        <h4>Labour Cost</h4>
                                        <h5>
                                            @if ($setting->currency_position === 'right')
                                                <span
                                                    id="labour-cost-display">{{ number_format($labourSubtotal, 2) }}</span>{{ $setting->currency_symbol ?? '₹' }}
                                            @else
                                                {{ $setting->currency_symbol ?? '₹' }}<span
                                                    id="labour-cost-display">{{ number_format($labourSubtotal, 2) }}</span>
                                            @endif
                                        </h5>
                                    </li>

                                    <li class="shipping-cost" style="display: {{ $shippingCost > 0 ? 'flex' : 'none' }};">
                                        <h4>Shipping Cost</h4>
                                        <h5>
                                            @if ($setting->currency_position === 'right')
                                                <span
                                                    id="shipping-cost-display">{{ number_format($shippingCost, 2) }}</span>{{ $setting->currency_symbol ?? '₹' }}
                                            @else
                                                {{ $setting->currency_symbol ?? '₹' }}<span
                                                    id="shipping-cost-display">{{ number_format($shippingCost, 2) }}</span>
                                            @endif
                                        </h5>
                                    </li>

                                    <li class="total">
                                        <h4>Grand Total</h4>
                                        <h5>
                                            @if ($setting->currency_position === 'right')
                                                <span id="grand-total">0.00</span>{{ $setting->currency_symbol ?? '₹' }}
                                            @else
                                                {{ $setting->currency_symbol ?? '₹' }}<span id="grand-total">0.00</span>
                                            @endif
                                        </h5>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12 mt-4 mb-4">
                        {{-- <button type="submit" class="btn btn-submit me-2">Update Order</button> --}}
                        <button type="submit" class="btn btn-submit me-2" id="updateOrderBtn">
                            <span class="btn-text">Update Order</span>
                            <span class="btn-loader d-none">
                                <i class="fas fa-spinner fa-spin"></i> Updating...
                            </span>
                        </button>
                        <a href="{{ route('sales.list') }}" class="btn btn-cancel">Cancel</a>
                    </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
    <script>

        $('#customer_id').on('change', function () {
    const phone = $(this).find(':selected').data('phone') || '';
    $('#customer_phone').val(phone);
});
$(document).ready(function () {
    const selectedCustomer = $('#customer_id').find(':selected');
    if (selectedCustomer.length) {
        $('#customer_phone').val(selectedCustomer.data('phone') || '');
    }
});

        <!-- Labour Items Data -->
        var labourItems = [
            @foreach($labourItems as $item)
                { id: {{ $item->id }}, name: "{{ $item->item_name }}", price: {{ $item->price }} },
            @endforeach
        ];

        // Debug: Log labour items data
        console.log('Labour Items Data:', labourItems);

        // Pass PHP variables to JavaScript
        var subAdminId = {{ $subAdminId ?? 0 }};
        var userRole = "{{ $role ?? '' }}";

        // Debug: Log user permissions
        console.log('Sub Admin ID:', subAdminId);
        console.log('User Role:', userRole);
        <!-- End Labour Items Data -->

        // Labour Items Functionality - only for subAdminId == 1 and userRole == 'admin'
        console.log('Checking labour items conditions:', subAdminId == 1, userRole == 'admin');
        if (subAdminId == 1 && userRole == 'admin') {
            console.log('Labour items functionality enabled');

            // function addLabourItemRow(labourItemId = null, qty = 1, price = 0) {
            //     const labourItemsContainer = $('#labour-items-container');
            //     const rowId = 'labour-item-' + Date.now();

            //     // Create options for labour items dropdown
            //     let optionsHtml = '<option value="">Select</option>';
            //     labourItems.forEach(function(item) {
            //         const selected = labourItemId && labourItemId == item.id ? 'selected' : '';
            //         optionsHtml += `<option value="${item.id}" data-price="${item.price}" ${selected}>${item.name}</option>`;
            //     });

            //     const labourItemHtml = `
            //         <div class="row mb-2 labour-item-row align-items-center" id="${rowId}">
            //             <div class="col-md-4">
            //                 <select class="form-control labour-item-select select2-labour">
            //                     ${optionsHtml}
            //                 </select>
            //             </div>
            //             <div class="col-md-3">
            //                 <input type="number" class="form-control labour-qty" value="${qty}" min="1" placeholder="Qty">
            //             </div>
            //             <div class="col-md-3">
            //                 <input type="number" class="form-control labour-price" step="0.01" placeholder="Price" value="${price}">
            //             </div>
            //             <div class="col-md-2 text-end labour-action">
            //                 <!-- icons injected here -->
            //             </div>
            //         </div>
            //     `;

            //     labourItemsContainer.append(labourItemHtml);

            //     // Initialize Select2 for the new select element
            //     setTimeout(function() {
            //         try {
            //             const selectElement = $('#' + rowId + ' .select2-labour');
            //             selectElement.select2({
            //                 placeholder: 'Select Labour Item',
            //                 allowClear: false
            //             });

            //             // Set the selected value after Select2 initialization if labourItemId is provided
            //             if (labourItemId) {
            //                 console.log('Setting selected labour item:', labourItemId);
            //                 selectElement.val(labourItemId).trigger('change');
            //             }
            //         } catch (e) {
            //             console.log('Select2 initialization error:', e);
            //         }
            //     }, 50);

            //     updateLabourIcons();

            //     // If this is an existing labour item, don't trigger the change event
            //     if (!labourItemId) {
            //         setTimeout(function() {
            //             calculateAllTotals();
            //         }, 100);
            //     }
            // }

            function addLabourItemRow(labourItemId = null, qty = 1, price = 0) {
                const labourItemsContainer = $('#labour-items-container');
                const rowId = 'labour-item-' + Date.now();

                let optionsHtml = '<option value="">Select Labour Item</option>';
                labourItems.forEach(function(item) {
                    optionsHtml += `<option value="${item.id}" data-price="${item.price}">
                        ${item.name}
                    </option>`;
                });

                const html = `
                    <div class="row mb-2 labour-item-row" id="${rowId}">
                        <div class="col-md-4 labour-select-wrap">
                            <select name="labour_item_id[]" class="form-control labour-item-select">
                                ${optionsHtml}
                            </select>
                        </div>
                        <div class="col-md-3 labour-qty-wrap">
                            <input type="number" name="labour_qty[]" class="form-control labour-qty" value="${qty}" min="1" placeholder="Qty">
                        </div>
                        <div class="col-md-3 labour-price-wrap">
                            <input type="number" name="labour_price[]" class="form-control labour-price" value="${price}" placeholder="Price">
                        </div>
                        <div class="col-md-2 labour-action"></div>
                    </div>
                `;

                labourItemsContainer.append(html);

                let select = $('#' + rowId + ' .labour-item-select');

                // 🔥 SET VALUE AFTER APPEND (IMPORTANT)
                if (labourItemId) {
                    select.val(labourItemId);
                }

                updateLabourIcons();
            }
            function updateLabourIcons() {
                const rows = $('.labour-item-row');

                rows.find('.labour-action').html(''); // clear all icons

                rows.each(function(index) {
                    const isLast = index === rows.length - 1;

                    if (isLast) {
                        $(this).find('.labour-action').html(`
                            <button type="button" class="btn btn-success add-labour-item" title="Add">
                                <i class="fas fa-plus"></i>
                            </button>
                        `);
                    } else {
                        $(this).find('.labour-action').html(`
                            <button type="button" class="btn btn-danger remove-labour-item" title="Remove">
                                <i class="fas fa-times"></i>
                            </button>
                        `);
                    }
                });
            }

            // Add row
            $(document).on('click', '.add-labour-item', function () {
                addLabourItemRow();
                calculateAllTotals();
            });

            // Remove row
            $(document).on('click', '.remove-labour-item', function () {
                $(this).closest('.labour-item-row').remove();
                updateLabourIcons();
                calculateAllTotals();
            });

            // Update labour item price when selection changes
            $(document).on('change', '.labour-item-select', function() {
                const selectedOption = $(this).find('option:selected');
                const price = selectedOption.data('price') || 0;
                $(this).closest('.labour-item-row').find('.labour-price').val(price);
                calculateAllTotals();
            });

            // Recalculate totals when labour item qty or price changes
            $(document).on('input', '.labour-qty, .labour-price', function() {
                calculateAllTotals();
            });

            // Initialize with existing labour items
            @if(isset($sales) && $sales->labour_items)
                @foreach($sales->labour_items as $labourItem)
                    addLabourItemRow({{ $labourItem->labour_item_id }}, {{ $labourItem->qty }}, {{ $labourItem->price }});
                @endforeach
            @endif

            // If no existing labour items, add one empty row
            @if(!isset($sales) || !$sales->labour_items || $sales->labour_items->isEmpty())
                addLabourItemRow();
            @endif

            // Initialize Select2 for existing labour item selects with a slight delay
            setTimeout(function() {
                try {
                    $('.select2-labour').each(function() {
                        const selectElement = $(this);
                        // Store the current value before initializing Select2
                        const currentValue = selectElement.val();

                        selectElement.select2({
                            placeholder: 'Select Labour Item',
                            allowClear: false
                        });

                        // Restore the value after Select2 initialization
                        if (currentValue) {
                            console.log('Restoring selected value for existing select:', currentValue);
                            selectElement.val(currentValue).trigger('change');
                        }
                    });
                    updateLabourIcons();
                } catch (e) {
                    console.log('Select2 initialization error for existing selects:', e);
                }
            }, 100);

            // Initialize Select2 for the first labor item select
            setTimeout(function() {
                $('.select2-labour').select2({
                    placeholder: "Select Labour Item",
                    allowClear: false
                });
            }, 100);

            // Ensure calculateAllTotals is called when page loads
            setTimeout(function() {
                calculateAllTotals();
            }, 300);

            // Also recalculate when the window is fully loaded
            $(window).on('load', function() {
                setTimeout(function() {
                    calculateAllTotals();
                }, 500);
            });
        }

        $(document).on("input", "#discount-input", function () {
            let value = parseFloat($(this).val());
            let errorDiv = $("#discount-error");

            if (value > 100) {
                $(this).val(100);
                errorDiv.text("Discount cannot be greater than 100%").show();
            } else if (value < 0) {
                $(this).val(0);
                errorDiv.text("Discount cannot be less than 0%").show();
            } else {
                errorDiv.hide(); // hide error when value is valid
            }
        });

        $(".select2").select2({
            tags: true,
        });
        $(document).ready(function() {
            // Initialize Select2 with images
            function formatProduct(product) {
                if (!product.id) return product.text;
                var $product = $(
                    '<span><img src="' + $(product.element).data('image') +
                    '" class="img-flag" style="width: 20px; margin-right: 10px;" />' + product.text + '</span>'
                );
                return $product;
            }

            $('.product-select').select2({
                templateResult: formatProduct,
                templateSelection: formatProduct,
                closeOnSelect: false,
                allowClear: false
            });

            // Handle customer selection change
            $('#customer_name').on('change', function() {
                var phone = $(this).find(':selected').data('phone');
                $('#customer_phone').val(phone || '');
            });

            // Add product to table
            function addProductToTable(productId, productName, productImage, productPrice, quantity = 1, configData = null) {
                const profitPercent = parseFloat($('#profit-input').val()) || 0;
                const basePriceInput = parseFloat(productPrice);
                const profitPerUnit = basePriceInput * (profitPercent / 100);
                const sellingPrice = basePriceInput + profitPerUnit;
                const rowCount = $('tbody tr[data-product-id]').length + 1;
                
                let configDetailsHtml = '';
                if (configData) {
                    const details = [];
                    const map = {
                        color: 'Color',
                        switches_6a: '6A SW',
                        switches_16a: 'Switches (16A)',
                        switches_2way: 'TW SW',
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
                        const val = configData[key];
                        if (val && val !== '0' && val !== 0 && val !== 'No' && val !== 'DC') {
                            details.push(`<b>${label}:</b> ${val}`);
                        }
                    }
                    if (details.length > 0) {
                        configDetailsHtml = `<div class="config-details-container" style="font-size: 11px; color: #666; margin-top: 4px; line-height: 1.4; white-space: normal; word-break: break-word; text-align: left;">${details.join(' | ')}</div>`;
                    }
                }

                const newRow = `
            <tr data-product-id="${productId}" ${configData ? `data-config='${JSON.stringify(configData).replace(/'/g, "&apos;")}'` : ''}>
                <td data-label="#">${rowCount}</td>
                <td data-label="Product Name" class="product-name-cell">
                    ${($('#homeQuotationToggle').length && $('#homeQuotationToggle').is(':checked')) || ('{{ $sales->quotation_status ?? "" }}' === 'home_quotation') ? '' : `
                    <a class="product-img">
                        <img src="${productImage}" alt="product" width="40">
                    </a>`}
                    <a href="javascript:void(0);">${productName}</a>
                    ${configDetailsHtml}
                </td>
                <td data-label="Wifi" class="wifi-col">
                    <div class="form-check form-switch mb-1">
                        <input class="form-check-input wifi-checkbox" type="checkbox" name="is_wifi[${productId}]" value="1" data-product-id="${productId}">
                    </div>
                    <input type="number" name="wifi_prices[${productId}]" class="form-control wifi-price-input d-none" value="" step="1" min="0" data-product-id="${productId}" placeholder="Price" style="width: 80px;" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                </td>
                <td data-label="QTY">
                    <input type="number"
                           name="quantities[${productId}]"
                           class="form-control quantity-input"
                           value="${quantity}"
                           step="1"
                           min="0"
                           data-product-id="${productId}"
                           style="width: 80px;">
                </td>
                <td data-label="Price">
                    <input type="number"
                           name="prices[${productId}]"
                           class="form-control price-input"
                           value="${parseInt(basePriceInput)}"
                           step="1"
                           min="0"
                           data-product-id="${productId}"
                           style="width: 100px;" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                </td>
                <td data-label="Profit Amt">
                    <span class="profit-amount">0.00</span>
                </td>
                <td data-label="Subtotal">
                    <span class="total-amount">${sellingPrice.toFixed(2)}</span>
                </td>
                <td data-label="Action">
                    <a href="javascript:void(0);" class="delete-set">
                        <img src="{{ env('ImagePath') . 'admin/assets/img/icons/delete.svg' }}" alt="svg">
                    </a>
                </td>
            </tr>
        `;

                $('#no-products-row').remove();
                $('tbody').append(newRow);

                // Add event listeners to the new row
                // (Event listeners are now handled via delegated $(document).on(...) at the bottom)
                $('tbody tr[data-product-id="' + productId + '"] .delete-set').on('click', function() {
                    $(this).closest('tr').remove();
                    updateProductSelection();
                    toggleNoProductsMessage();
                    calculateAllTotals();
                });
            }

            // Update product selection in dropdown
            function updateProductSelection() {
                const selectedProducts = $('tbody tr[data-product-id]').map(function() {
                    return $(this).data('product-id').toString();
                }).get();
                $('.product-select').val(selectedProducts).trigger('change');
            }

            // Toggle "no products" message
            function toggleNoProductsMessage() {
                if ($('tbody tr[data-product-id]').length === 0) {
                    $('tbody').append(
                        '<tr id="no-products-row"><td colspan="8" class="text-center">No products selected</td></tr>'
                    );
                }
            }

            function getGstTaxMode() {
                return $('input[name="gst_tax_mode"]:checked').val() || 'in_state';
            }

            function getApplicableTaxNames() {
                return getGstTaxMode() === 'out_state' ? ['IGST'] : ['CGST', 'SGST'];
            }

            function syncGstTaxModeUI() {
                const isWithGst = $('#with_gst').is(':checked');
                if (isWithGst) {
                    $('#gst-tax-type').css('display', 'flex');
                } else {
                    $('#gst-tax-type').hide();
                    $('#in_state_gst').prop('checked', true);
                }
            }

            function resetTaxDisplay($taxEl) {
                if ($taxEl.find('span').length) {
                    $taxEl.find('span').text('0.00');
                } else {
                    $taxEl.text('0.00');
                }
            }

            function updateVisibleTaxLines() {
                const isWithGst = $('#with_gst').is(':checked');
                const applicableTaxNames = getApplicableTaxNames();

                $('.tax-section .tax-line').each(function() {
                    const taxName = String($(this).data('tax-name') || '').trim().toUpperCase();
                    const shouldShow = isWithGst && applicableTaxNames.includes(taxName);
                    $(this).toggle(shouldShow);

                    if (!shouldShow) {
                        resetTaxDisplay($(this).find('.tax-amount'));
                    }
                });
            }

            // Calculate all totals including discount and taxes
            window.calculateAllTotals = function() {
                // 1. Calculate products subtotal
                let productsSubtotal = 0;
                let itemDiscountTotal = 0;

                $('tbody tr[data-product-id]').each(function() {
                    const $row = $(this);
                    const productId = $row.data('product-id');
                    const option = $('.product-select option[value="' + productId + '"]');
                    const basePrice = parseFloat(option.data('price')) || 0;

                    const quantity = parseFloat($row.find('.quantity-input').val()) || 0;
                    const basePriceFromInput = parseFloat($row.find('.price-input').val()) || 0;
                    
                    // Calculate Profit Amount per unit based on Profit(%)
                    const profitPercent = parseFloat($('#profit-input').val()) || 0;
                    const profitPerUnit = basePriceFromInput * (profitPercent / 100);
                    $row.find('.profit-amount').text(profitPerUnit.toFixed(2));
                    
                    const sellingPrice = basePriceFromInput + profitPerUnit;
                    
                    let wifiPrice = 0;
                    if ($row.find('.wifi-checkbox').is(':checked')) {
                        wifiPrice = parseFloat($row.find('.wifi-price-input').val()) || 0;
                    }
                    
                    const itemDiscountPerc = parseFloat($row.find('.item-discount-input').val()) || 0;
                    
                    const rowPreDiscountTotal = (quantity * sellingPrice) + wifiPrice;
                    const itemDiscountAmt = sellingPrice * (itemDiscountPerc / 100);
                    const rowDiscountAmt = quantity * itemDiscountAmt;
                    const finalSellingPrice = sellingPrice - itemDiscountAmt;
                    const rowTotal = (quantity * finalSellingPrice) + wifiPrice;

                    // Update row displays
                    $row.find('.total-amount').text(rowPreDiscountTotal.toFixed(2));
                    productsSubtotal += rowPreDiscountTotal;
                    itemDiscountTotal += rowDiscountAmt;
                });

                // 2. Calculate Global Discount on Products only
                let globalDiscountPerc = parseFloat($('#discount-input').val()) || 0;
                let totalDiscountAmount = productsSubtotal * (globalDiscountPerc / 100);
                
                // If Home Quotation, include item discounts in the total discount
                if ($('#homeQuotationToggle').is(':checked')) {
                    totalDiscountAmount += itemDiscountTotal;
                }
                
                // 3. Products after discount
                const productsAfterDiscount = productsSubtotal - totalDiscountAmount;

                // 4. Calculate labour items subtotal
                let labourSubtotal = 0;
                if (subAdminId == 1 && userRole == 'admin') {
                    const labourItemsContainer = $('#labour-items-container');
                    labourItemsContainer.find('.labour-item-row').each(function() {
                        const qty = parseInt($(this).find('.labour-qty').val()) || 0;
                        const price = parseFloat($(this).find('.labour-price').val()) || 0;
                        if (qty > 0 && price > 0) {
                            labourSubtotal += qty * price;
                        }
                    });
                } else {
                    labourSubtotal = parseFloat("{{ $labourSubtotal }}") || 0;
                }

                // 5. Update UI displays
                $('#subtotal-display').text(productsSubtotal.toFixed(2));
                $('#discount-amount').text(totalDiscountAmount.toFixed(2));
                $('#after-discount-display').text(productsAfterDiscount.toFixed(2));
                $('#labour-cost-display').text(labourSubtotal.toFixed(2));
                
                if (labourSubtotal > 0) {
                    $('.labour-cost').show();
                    $('.labour-cost').css('display', 'flex');
                } else {
                    $('.labour-cost').hide();
                }

                // 6. Shipping cost
                const shippingCost = parseFloat($('#shipping-input').val()) || 0;
                $('#shipping-cost-display').text(shippingCost.toFixed(2));
                
                if (shippingCost > 0) {
                    $('.shipping-cost').show();
                    $('.shipping-cost').css('display', 'flex');
                } else {
                    $('.shipping-cost').hide();
                }

                // 7. Taxes (calculated on products after discount)
                const gstOption = $('input[name="gst_option"]:checked').val();
                let totalTax = 0;

                if (gstOption === 'with_gst') {
                    $('.tax-section').show();
                    syncGstTaxModeUI();
                    updateVisibleTaxLines();
                    $('.tax-section .tax-line').each(function() {
                        const taxName = String($(this).data('tax-name') || '').trim().toUpperCase();
                        if (!getApplicableTaxNames().includes(taxName)) {
                            resetTaxDisplay($(this).find('.tax-amount'));
                            return;
                        }

                        const $taxAmountEl = $(this).find('.tax-amount');
                        const taxRate = parseFloat($taxAmountEl.data('rate')) || 0;
                        const taxAmount = productsAfterDiscount * (taxRate / 100);
                        $taxAmountEl.text(taxAmount.toFixed(2));
                        totalTax += taxAmount;
                    });
                } else {
                    $('.tax-section').hide();
                    syncGstTaxModeUI();
                    updateVisibleTaxLines();
                    totalTax = 0;
                }

                // 8. Grand Total
                const grandTotal = productsAfterDiscount + labourSubtotal + totalTax + shippingCost;
                $('#grand-total').text(grandTotal.toFixed(2));
            };

            // Handle per-item discount percentage change
            $(document).on('input', '.item-discount-input', function() {
                const $row = $(this).closest('tr');
                const perc = parseFloat($(this).val()) || 0;
                const price = parseFloat($row.find('.price-input').val()) || 0;
                const amt = price * (perc / 100);
                $row.find('.item-discount-amount-input').val(amt.toFixed(2));
                window.calculateAllTotals();
            });

            // Handle per-item discount amount change
            $(document).on('input', '.item-discount-amount-input', function() {
                const $row = $(this).closest('tr');
                const amt = parseFloat($(this).val()) || 0;
                const price = parseFloat($row.find('.price-input').val()) || 0;
                let perc = 0;
                if (price > 0) {
                    perc = (amt / price) * 100;
                }
                $row.find('.item-discount-input').val(perc.toFixed(2));
                window.calculateAllTotals();
            });

            // Bind events for recalculation (other inputs)
            $(document).on('input', '.quantity-input, .price-input, #shipping-input, #discount-input', function() {
                // If price changed, we should also update the discount amount based on the current percentage
                if ($(this).hasClass('price-input')) {
                    const $row = $(this).closest('tr');
                    const perc = parseFloat($row.find('.item-discount-input').val()) || 0;
                    const price = parseFloat($(this).val()) || 0;
                    const amt = price * (perc / 100);
                    $row.find('.item-discount-amount-input').val(amt.toFixed(2));
                }
                window.calculateAllTotals();
            });
            $(document).on('change', 'input[name="gst_option"]', function() {
                syncGstTaxModeUI();
                updateVisibleTaxLines();
                window.calculateAllTotals();
            });
            $(document).on('change', 'input[name="gst_tax_mode"]', function() {
                updateVisibleTaxLines();
                window.calculateAllTotals();
            });

            // Initial calculation on page load
            syncGstTaxModeUI();
            updateVisibleTaxLines();
            window.calculateAllTotals();

            // Handle shipping input change
            $('#shipping-input').on('input', window.calculateAllTotals);

            // Handle product selection changes
            $('.product-select').on('change', function() {
                const selectedProducts = $(this).val() || [];
                const existingProducts = $('tbody tr[data-product-id]').map(function() {
                    return $(this).data('product-id').toString();
                }).get();

                // Add new products
                selectedProducts.forEach(productId => {
                    if (!existingProducts.includes(productId)) {
                        const option = $(this).find('option[value="' + productId + '"]');
                        addProductToTable(
                            productId,
                            option.data('name'),
                            option.data('image'),
                            option.data('price')
                        );
                    }
                });

                // Remove unselected products
                $('tbody tr[data-product-id]').each(function() {
                    const rowProductId = $(this).data('product-id').toString();
                    if (!selectedProducts.includes(rowProductId)) {
                        $(this).remove();
                    }
                });

                toggleNoProductsMessage();
                window.calculateAllTotals();
            });

            // Initialize existing quantity input events
            $('.quantity-input').on('input', window.calculateAllTotals);

            // Initialize existing delete buttons
            $('.delete-set').on('click', function() {
                $(this).closest('tr').remove();
                updateProductSelection();
                toggleNoProductsMessage();
                window.calculateAllTotals();
            });

            // Handle quotation toggle
            const quotationCheckbox = document.getElementById('quotationToggle');
            const homeQuotationCheckbox = document.getElementById('homeQuotationToggle');
            const paymentMethodField = $('select[name="payment_method"]').closest('.col-lg-4.col-sm-6.col-6');
            const paymentStatusField = $('select[name="status"]').closest('.col-lg-4.col-sm-6.col-12');
            const submitButton = $('.btn-submit');

            // Recalculate totals when discount changes
            $('#discount-input').on('input', function() {
                let productsSubtotal = parseFloat($('#subtotal-display').text()) || 0;
                const globalDiscountPercentage = parseFloat($(this).val()) || 0;
                const globalDiscountAmount = productsSubtotal * (globalDiscountPercentage / 100);
                $('#discount-amount-input').val(globalDiscountAmount.toFixed(2));
                calculateAllTotals();
            });

            $('#discount-amount-input').on('input', function() {
                let productsSubtotal = parseFloat($('#subtotal-display').text()) || 0;
                const globalDiscountAmount = parseFloat($(this).val()) || 0;
                let perc = 0;
                if (productsSubtotal > 0) {
                    perc = (globalDiscountAmount / productsSubtotal) * 100;
                }
                $('#discount-input').val(perc.toFixed(2));
                calculateAllTotals();
            });

            // Recalculate totals when shipping changes
            $('#shipping-input').on('input', function() {
                calculateAllTotals();
            });

            // Recalculate totals when GST option changes
            $('input[name="gst_option"]').on('change', function() {
                syncGstTaxModeUI();
                updateVisibleTaxLines();
                calculateAllTotals();
            });

            // Handle profit input change
            // Handle profit input change
            $('#profit-input').on('input', function() {
                let profitPercent = parseFloat($(this).val()) || 0;
                
                if (profitPercent > 100) {
                    profitPercent = 100;
                    $(this).val(100);
                }
                
                window.calculateAllTotals();
            });

            // Function to toggle payment fields based on quotation status
            const togglePaymentFields = () => {
                const pageTitle = $('#main-page-title');
                
                if (quotationCheckbox && quotationCheckbox.checked) {
                    paymentMethodField.hide();
                    paymentStatusField.hide();
                    submitButton.text('Update Quotation');
                    $('.config-details-container').hide();
                    if (pageTitle.length) pageTitle.text('Edit Quotation');
                } else if (homeQuotationCheckbox && homeQuotationCheckbox.checked) {
                    paymentMethodField.hide();
                    paymentStatusField.hide();
                    submitButton.text('Update Quotation');
                    $('.config-details-container').show();
                    if (pageTitle.length) pageTitle.text('Edit Home Automation');
                } else {
                    // Show payment fields when quotation is deselected
                    paymentMethodField.show();
                    paymentStatusField.show();
                    submitButton.text('Update Order');
                    $('.config-details-container').show();
                    if (pageTitle.length) pageTitle.text('Edit Sales');
                }
            };

            // Set initial state based on existing quotation status
            @if(isset($sales) && $sales->quotation_status === 'quotation')
                $('#quotationToggle').prop('checked', true);
            @elseif(isset($sales) && $sales->quotation_status === 'home_quotation')
                $('#homeQuotationToggle').prop('checked', true);
            @endif

            // Apply initial toggle state
            togglePaymentFields();

            // Add event listener for quotation toggle
            $('#quotationToggle, #homeQuotationToggle').on('change', function() {
                // Ensure only one quotation type is checked at a time
                if ($(this).is(':checked')) {
                    if (this.id === 'quotationToggle') {
                        $('#homeQuotationToggle').prop('checked', false);
                    } else {
                        $('#quotationToggle').prop('checked', false);
                    }
                }
                
                if ($('#homeQuotationToggle').is(':checked')) {
                    $('.home-quotation-discount').show();
                } else {
                    $('.home-quotation-discount').hide();
                }
                
                togglePaymentFields();
                window.calculateAllTotals();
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

                // Auto-calculate Discount Amount
                function calculateConfDiscount() {
                    let price = parseFloat($('#conf_price').val()) || 0;
                }
                $('#conf_price').on('input', calculateConfDiscount);

                let editConfigProductId = null;
                let editConfigRowElement = null;
                
                $(document).on('click', '.product-name-cell a:not(.product-img)', function(e) {
                    e.preventDefault();
                    let tr = $(this).closest('tr');
                    editConfigRowElement = tr;
                    let configDataStr = tr.attr('data-config');
                    let baseName = tr.attr('data-base-name') || '';
                    
                    let configData = {};
                    if (configDataStr) {
                        try {
                            configData = JSON.parse(configDataStr);
                        } catch (err) {
                            return;
                        }
                    }
                    
                    editConfigProductId = tr.data('product-id');
                    
                    let populateName = configData.quotationName || baseName || '';
                    if (populateName.trim().toLowerCase() === 'custom product') {
                        populateName = '';
                    }
                    $('#quotation_name').val(populateName);

                    if (configData.series_id) {
                        $('#conf_series').val(configData.series_id).trigger('change');
                    } else if (configData.series) {
                        let seriesOpt = $('#conf_series option').filter(function() { return $(this).text().trim() === configData.series.trim(); });
                        if (seriesOpt.length) $('#conf_series').val(seriesOpt.val()).trigger('change');
                    }

                    $('#conf_material').val(configData.material || '').trigger('change');
                    $('#conf_module').val(configData.moduleVal || '').trigger('change');
                    if (configData.childModule) {
                        $('#conf_child_module').val(configData.childModule).trigger('change');
                    } else {
                        $('#conf_child_module').val('').trigger('change');
                    }

                    $('#conf_socket').val(configData.socket || '');
                    $('#conf_color').val(configData.color || '');

                    let qty = tr.find('.quantity-input').val();
                    $('#conf_qty').val(qty || 1);

                    $('#conf_price').val(configData.price || tr.find('.price-input').val() || 0);

                    $('#conf_switches_6a').val(configData.switches_6a !== undefined && configData.switches_6a !== '' ? configData.switches_6a : '');
                    $('#conf_switches_16a').val(configData.switches_16a !== undefined && configData.switches_16a !== '' ? configData.switches_16a : '');
                    $('#conf_2way_switches').val(configData.switches_2way !== undefined && configData.switches_2way !== '' ? configData.switches_2way : '');
                    $('#conf_heavy_switches').val(configData.switches_heavy !== undefined && configData.switches_heavy !== '' ? configData.switches_heavy : '');
                    $('#conf_curtain_switches').val(configData.switches_curtain !== undefined && configData.switches_curtain !== '' ? configData.switches_curtain : '');
                    $('#conf_dimmer_switches').val(configData.switch_dimmer_2 !== undefined && configData.switch_dimmer_2 !== '' ? configData.switch_dimmer_2 : '');
                    $('#conf_socket_6a').val(configData.socket_6a !== undefined && configData.socket_6a !== '' ? configData.socket_6a : '');
                    $('#conf_socket_16a').val(configData.socket_16a !== undefined && configData.socket_16a !== '' ? configData.socket_16a : '');
                    $('#conf_fan_regulator').val(configData.fan_reg !== undefined && configData.fan_reg !== '' ? configData.fan_reg : '');
                    $('#conf_door_bell').val(configData.door_bell !== undefined && configData.door_bell !== '' ? configData.door_bell : '');
                    $('#conf_scene_controller').val(configData.scene_ctrl !== undefined && configData.scene_ctrl !== '' ? configData.scene_ctrl : '');
                    $('#conf_panel_color').val(configData.panel_color || '').trigger('change');
                    $('#conf_frame_color').val(configData.frame_color || '').trigger('change');
                    $('#conf_icon_color').val(configData.icon_color || 'DC').trigger('change');
                    $('#conf_door_lock').val(configData.door_lock || '').trigger('change');
                    $('#conf_room').val(configData.room || '').trigger('change');
                    $('#conf_location_room').val(configData.location_in_room || '');
                    $('#conf_custom_icon').val(configData.custom_icon || 'No').trigger('change');
                    $('#conf_technology').val(configData.technology || '').trigger('change');
                    $('#conf_curtain_motor').val(configData.curtain_motor || '').trigger('change');
                    $('#conf_curtain_type').val(configData.curtain_type || '').trigger('change');
                    $('#conf_curtain_capacity').val(configData.curtain_capacity || '').trigger('change');
                    $('#conf_curtain_track_type').val(configData.curtain_track_type || '').trigger('change');
                    $('#conf_track_size').val(configData.track_size || '');

                    $('#btn-add-configured-product').text('Update');
                    if ($('#configurator-section').length) {
                        $('html, body').animate({ scrollTop: $("#configurator-section").offset().top - 100 }, 500);
                    }
                });

                // Add More logic
                $('#btn-add-configured-product').on('click', function() {
                    let seriesId = $('#conf_series').val();
                    let series = $('#conf_series option:selected').data('name') || '';
                    let material = $('#conf_material').val();
                    let moduleVal = $('#conf_module').val();
                    let childModule = $('#conf_child_module').val();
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
                    if (quotationName) parts.push(quotationName);
                    if (formattedSeries) parts.push(formattedSeries);
                    if (material) parts.push(material);
                    if (moduleVal) parts.push(moduleVal);
                    if (childModule) parts.push(childModule);

                    let productName = parts.join(' ');
                    
                    let finalPrice = price - discountAmt;
                    
                    const configData = {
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
                            switches_6a: $('#conf_switches_6a').val() || 0,
                            switches_16a: $('#conf_switches_16a').val() || 0,
                            switches_2way: $('#conf_2way_switches').val() || 0,
                            switches_heavy: $('#conf_heavy_switches').val() || 0,
                            switches_curtain: $('#conf_curtain_switches').val() || 0,
                            switch_dimmer_2: $('#conf_dimmer_switches').val() || 0,
                            socket_6a: $('#conf_socket_6a').val() || 0,
                            socket_16a: $('#conf_socket_16a').val() || 0,
                            fan_reg: $('#conf_fan_regulator').val() || 0,
                            door_bell: $('#conf_door_bell').val() || 0,
                            scene_ctrl: $('#conf_scene_controller').val() || 0,
                            panel_color: $('#conf_panel_color').val() || '',
                            frame_color: $('#conf_frame_color').val() || '',
                            icon_color: $('#conf_icon_color').val() || '',
                            door_lock: $('#conf_door_lock').val() || '',
                            room: $('#conf_room').val() || '',
                            location_in_room: $('#conf_location_room').val() || '',
                            custom_icon: $('#conf_custom_icon').val() || '',
                            technology: $('#conf_technology').val() || '',
                            curtain_motor: $('#conf_curtain_motor').val() || '',
                            curtain_type: $('#conf_curtain_type').val() || '',
                            curtain_capacity: $('#conf_curtain_capacity').val() || '',
                            curtain_track_type: $('#conf_curtain_track_type').val() || '',
                            track_size: $('#conf_track_size').val() || ''
                    };
                    
                    let btn = $(this);
                    btn.prop('disabled', true);
                    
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
                                
                                if (editConfigProductId && editConfigRowElement) {
                                    let tr = editConfigRowElement;
                                    if (tr.length) {
                                        // Update data-product-id if it changed
                                        tr.attr('data-product-id', realProductId);
                                        tr.attr('data-config', JSON.stringify(configData).replace(/'/g, "&apos;"));
                                        
                                        let configDetailsHtml = '';
                                        const details = [];
                                        const map = {
                                            color: 'Color',
                                            switches_6a: '6A SW',
                                            switches_16a: 'Switches (16A)',
                                            switches_2way: 'TW SW',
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
                                            const val = configData[key];
                                            if (val && val !== '0' && val !== 0 && val !== 'No' && val !== 'DC') {
                                                details.push(`<b>${label}:</b> ${val}`);
                                            }
                                        }
                                        if (details.length > 0) {
                                            configDetailsHtml = `<div style="font-size: 11px; color: #666; margin-top: 4px; line-height: 1.4; white-space: normal; word-break: break-word; text-align: left;">${details.join(' | ')}</div>`;
                                        }
                                        
                                        tr.find('.product-name-cell a:not(.product-img)').text(realProductName);
                                        tr.find('.product-name-cell div').remove(); 
                                        if (configDetailsHtml) {
                                            tr.find('.product-name-cell').append(configDetailsHtml);
                                        }
                                        
                                        tr.find('.quantity-input').val(qty);
                                        tr.find('.price-input').val(parseInt(price));
                                        
                                        let option = $('.product-select option[value="' + editConfigProductId + '"]');
                                        if (option.length) {
                                            if (editConfigProductId != realProductId) {
                                                // If ID changed, we should update the option value or replace it
                                                option.val(realProductId);
                                            }
                                            option.text(realProductName + ' - ' + parseInt(price));
                                            option.data('name', realProductName);
                                            option.data('price', price); 
                                            // trigger change to sync selected values
                                            $('.product-select').trigger('change.select2');
                                        }
                                        
                                        if (typeof window.calculateAllTotals === 'function') {
                                            window.calculateAllTotals();
                                        } else {
                                            $('.quantity-input').first().trigger('change');
                                        }
                                        
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Updated',
                                            text: 'Product updated successfully!',
                                            timer: 1000,
                                            showConfirmButton: false
                                        });
                                    }
                                    
                                    editConfigProductId = null;
                                    $('#btn-add-configured-product').text('+ Save');
                                    
                                } else {
                                    // Check if duplicate exists
                                    let existingTr = $('tbody tr[data-product-id="' + realProductId + '"]');
                                    if (existingTr.length > 0) {
                                        let qtyInput = existingTr.find('.quantity-input');
                                        let currentQty = parseInt(qtyInput.val()) || 0;
                                        qtyInput.val(currentQty + qty);
                                        if (typeof window.calculateAllTotals === 'function') {
                                            window.calculateAllTotals();
                                        }
                                        
                                        Swal.fire({
                                            icon: 'info',
                                            title: 'Updated',
                                            text: 'This configuration is already in the cart. Quantity has been increased.',
                                            timer: 2000,
                                            showConfirmButton: false
                                        });
                                    } else {
                                        addProductToTable(realProductId, realProductName, '{{ env("ImagePath") }}/admin/assets/img/icons/product.svg', price, qty, configData);
                                        
                                        const newOption = new Option(realProductName, realProductId, false, true);
                                        $(newOption).attr('data-price', price);
                                        $('.product-select').append(newOption).trigger('change');
                                        
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Added',
                                            text: 'Product added to cart!',
                                            timer: 1000,
                                            showConfirmButton: false
                                        });
                                    }
                                }

                                // Reset form
                                $('#quotation_name').val('');
                                $('#conf_series, #conf_material').val('').trigger('change');
                                $('#conf_socket, #conf_color').val('');
                                $('#conf_qty').val(1);
                                $('#conf_price').val('0');
                                $('#conf_switches_6a, #conf_switches_16a, #conf_2way_switches, #conf_heavy_switches, #conf_curtain_switches, #conf_dimmer_switches, #conf_socket_6a, #conf_socket_16a, #conf_fan_regulator, #conf_door_bell, #conf_scene_controller, #conf_location_room').val('');
                                $('#conf_panel_color, #conf_frame_color, #conf_icon_color, #conf_door_lock, #conf_room, #conf_custom_icon, #conf_technology, #conf_curtain_motor, #conf_curtain_type, #conf_curtain_capacity, #conf_curtain_track_type').val('').trigger('change');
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
                    $('#conf_track_size').val('');
                });
                
                // Toggle Configurator Visibility
                $('#homeQuotationToggle').on('change', function() {
                    if ($(this).is(':checked')) {
                        $('#configurator-section').removeClass('d-none');
                    } else {
                        $('#configurator-section').addClass('d-none');
                    }
                });
                
                // Initial check on load
                if ($('#homeQuotationToggle').is(':checked')) {
                    $('#configurator-section').removeClass('d-none');
                }

                // Handle Wifi checkbox change
                $(document).on('change', '.wifi-checkbox', function() {
                    const priceInput = $(this).closest('td').find('.wifi-price-input');
                    if ($(this).is(':checked')) {
                        priceInput.removeClass('d-none');
                        if (!priceInput.val()) {
                            priceInput.val('1275');
                        }
                    } else {
                        priceInput.addClass('d-none');
                    }
                    window.calculateAllTotals();
                });

                // Handle Wifi price input change
                $(document).on('input', '.wifi-price-input', function() {
                    window.calculateAllTotals();
                });

                // Form submission handler
            $(document).on("click", '.btn-submit', function(e) {
               

                e.preventDefault();

                const $btn = $('#updateOrderBtn');

    // 🔒 Disable button + show loader
    $btn.prop('disabled', true);
    $btn.find('.btn-text').addClass('d-none');
    $btn.find('.btn-loader').removeClass('d-none');

     var authToken = localStorage.getItem("authToken");
                const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
                // Collect all form data
                const formData = {
                    customer_id: $('#customer_id').val(),
                    update_id: $('#update_selse_id').val(),
                    customer_phone: $('#customer_phone').val(),
                    product_ids: $('.product-select').val(),
                    quantities: {},
                    prices: {},
                    is_wifi: {},
                    wifi_prices: {},
                    profit_amts: {},
                    item_discounts: {},
                    item_discount_amounts: {},
                    sale_profit: 0,
                    discount: $('#discount-input').val(),
                    discount_amount: $('#discount-amount-input').val() || 0,
                    shipping: $('#shipping-input').val(),
                    payment_method: $('select[name="payment_method"]').val(),
                    status: $('select[name="status"]').val(),
                    order_date: $('input[name="order_date"]').val(),
                    grand_total: $('#grand-total').text().replace('$', '').trim(),
                    gst_option: $('input[name="gst_option"]:checked').val(),
                    gst_tax_mode: $('input[name="gst_tax_mode"]:checked').val() || 'in_state',
                    selectedSubAdminId: selectedSubAdminId || null,
                    remarks: $('#remarks').val(), // Add remarks field
                    // Check if quotationToggle checkbox is checked, then set quotation_status to 'quotation', otherwise 'sales'
                    quotation_status: $('#quotationToggle').is(':checked') ? 'quotation' : ($('#homeQuotationToggle').is(':checked') ? 'home_quotation' : 'sales'),
                };
                // Prepare labour items data - only for subAdminId == 1 and userRole == 'admin'
                if (subAdminId == 1 && userRole == 'admin') {
                    let labourItemsData = [];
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
                    formData.labour_items = labourItemsData;
                }

                // Collect quantities
                $('.quantity-input').each(function() {
                    const productId = $(this).closest('tr').data('product-id');
                    formData.quantities[productId] = $(this).val();
                });

                // Collect prices
                $('.price-input').each(function() {
                    const productId = $(this).closest('tr').data('product-id');
                    formData.prices[productId] = $(this).val();
                });

                // Collect wifi data
                $('.wifi-checkbox').each(function() {
                    const productId = $(this).closest('tr').data('product-id');
                    const isChecked = $(this).is(':checked');
                    formData.is_wifi[productId] = isChecked ? 1 : 0;
                    
                    if (isChecked) {
                        const wifiPrice = $(this).closest('td').find('.wifi-price-input').val();
                        formData.wifi_prices[productId] = wifiPrice || 1275;
                    } else {
                        formData.wifi_prices[productId] = 0;
                    }
                });

                // Collect profit_amts and calculate sale_profit
                $('.profit-amount').each(function() {
                    const productId = $(this).closest('tr').data('product-id');
                    const profitPerUnit = parseFloat($(this).text()) || 0;
                    formData.profit_amts[productId] = profitPerUnit;
                });

                // Collect item_discounts
                $('.item-discount-input').each(function() {
                    const productId = $(this).closest('tr').data('product-id');
                    if ($(this).closest('td').css('display') !== 'none') {
                        formData.item_discounts[productId] = $(this).val();
                    } else {
                        formData.item_discounts[productId] = 0;
                    }
                });

                // Collect item_discount_amounts
                $('.item-discount-amount-input').each(function() {
                    const productId = $(this).closest('tr').data('product-id');
                    if ($(this).closest('td').css('display') !== 'none') {
                        formData.item_discount_amounts[productId] = $(this).val();
                    } else {
                        formData.item_discount_amounts[productId] = 0;
                    }
                });
                
                formData.sale_profit = $('#profit-input').val() || 0;
                
                // Calculate discount_amount before sending
                const productsSubtotalStr = $('#subtotal-display').text().replace(/[^0-9.-]+/g,"");
                const productsSubtotalVal = parseFloat(productsSubtotalStr) || 0;
                const globalDiscountPerc = parseFloat($('#discount-input').val()) || 0;
                formData.discount_amount = (productsSubtotalVal * (globalDiscountPerc / 100)).toFixed(2);
                
                // console.log(formData);

                // Send AJAX request to update order
                
                formData.configuration_details = {};
                $('tbody tr[data-product-id]').each(function() {
                    const productId = $(this).data('product-id');
                    const configDataStr = $(this).attr('data-config');
                    if (configDataStr) {
                        try {
                            formData.configuration_details[productId] = JSON.parse(configDataStr);
                        } catch (e) {
                            console.error('Error parsing config data for product ' + productId, e);
                        }
                    }
                });
                
                // Add Home Quotation Flag
                formData.is_home_quotation = $('#homeQuotationToggle').is(':checked') ? 1 : 0;

                formData.order_configuration_details = {
                    switches_6a: $('#conf_switches_6a').val() || 0,
                    switches_16a: $('#conf_switches_16a').val() || 0,
                    switches_2way: $('#conf_2way_switches').val() || 0,
                    switches_heavy: $('#conf_heavy_switches').val() || 0,
                    switches_curtain: $('#conf_curtain_switches').val() || 0,
                    switch_dimmer_2: $('#conf_dimmer_switches').val() || 0,
                    socket_6a: $('#conf_socket_6a').val() || 0,
                    socket_16a: $('#conf_socket_16a').val() || 0,
                    fan_reg: $('#conf_fan_regulator').val() || 0,
                    door_bell: $('#conf_door_bell').val() || 0,
                    scene_ctrl: $('#conf_scene_controller').val() || 0,
                    panel_color: $('#conf_panel_color').val() || '',
                    frame_color: $('#conf_frame_color').val() || '',
                    door_lock: $('#conf_door_lock').val() || '',
                    room: $('#conf_room').val() || '',
                    location_in_room: $('#conf_location_room').val() || '',
                    custom_icon: $('#conf_custom_icon').val() || '',
                    technology: $('#conf_technology').val() || ''
                };


                $.ajax({
                    url: `/api/update_sale`,
                    type: "POST",
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            let successText = "Order updated successfully!";
                            if ($('#homeQuotationToggle').length && $('#homeQuotationToggle').is(':checked')) {
                                successText = "Home automation updated successfully!";
                            } else if ($('#quotationToggle').length && $('#quotationToggle').is(':checked')) {
                                successText = "Quotation updated successfully!";
                            }

                            Swal.fire({
                                title: "Success!",
                                text: successText,
                                icon: "success",
                                confirmButtonText: "OK",
                                confirmButtonColor: "#2f198a"
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = "{{ route('sales.list') }}";
                                }
                            });
                        } else {
                            // ✅ SweetAlert error
                            Swal.fire({
                                title: "Error",
                                text: response.message,
                                icon: "error",
                                confirmButtonText: "OK",
                                confirmButtonColor: "#2f198a"
                            });
                        }
                    },
                    // error: function(xhr) {
                    //     let message = 'An error occurred while updating the order';
                    //     try {
                    //         const res = JSON.parse(xhr.responseText);
                    //         if (res.message) {
                    //             message = res.message;
                    //         }
                    //     } catch (e) {
                    //         console.error('Failed to parse error message:', e);
                    //     }

                    //     Swal.fire({
                    //         title: "Error",
                    //         text: message,
                    //         icon: "error",
                    //         confirmButtonText: "OK",
                    //         confirmButtonColor: "#2f198a"
                    //     });
                    // }
                    error: function(xhr) {

                            // 🔓 Re-enable button + hide loader
                            const $btn = $('#updateOrderBtn');
                            $btn.prop('disabled', false);
                            $btn.find('.btn-text').removeClass('d-none');
                            $btn.find('.btn-loader').addClass('d-none');

                            let messageHtml = '';

                            // ✅ Laravel validation error (422)
                            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {

                                messageHtml = '<ul style="text-align:left;">';

                                $.each(xhr.responseJSON.errors, function(field, messages) {
                                    messages.forEach(function(msg) {
                                        messageHtml += `<li>${msg}</li>`;
                                    });
                                });

                                messageHtml += '</ul>';

                                Swal.fire({
                                    title: "Validation Error",
                                    html: messageHtml,
                                    icon: "warning",
                                    confirmButtonText: "OK",
                                    confirmButtonColor: "#2f198a"
                                });

                            } else {
                                // ❌ Other errors (500, etc.)
                                let message = 'An error occurred while updating the order';

                                try {
                                    if (xhr.responseJSON && xhr.responseJSON.message) {
                                        message = xhr.responseJSON.message;
                                    }
                                } catch (e) {
                                    console.error(e);
                                }

                                Swal.fire({
                                    title: "Error",
                                    text: message,
                                    icon: "error",
                                    confirmButtonText: "OK",
                                    confirmButtonColor: "#2f198a"
                                });
                            }
                        }

                });
            });
        });
        // Initialize other select2 elements
        $(".select2").select2({
            tags: true,
        });

        // Handle customer name change
        $('#customer_name').on('change', function() {
            var phone = $(this).find(':selected').data('phone');
            $('#customer_phone').val(phone || '');
        });
    
        // Handle Discount visibility based on Home Quotation toggle
        function toggleDiscountVisibility() {
            var isHome = $('#homeQuotationToggle').is(':checked');
            if (isHome) {
                $('.page-title h4').text('Edit Home Automation');
            } else {
                $('.page-title h4').text('Edit Sales');
            }
        }
        
        $(document).ready(function() {
            // Run on load after other scripts might have set the checkbox
            setTimeout(function() {
                toggleDiscountVisibility();
            }, 100);
        });
        
        // Run on change
        $('#homeQuotationToggle').change(function() {
            toggleDiscountVisibility();
        });
    </script>

@endpush
