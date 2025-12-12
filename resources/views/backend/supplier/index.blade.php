@extends('backend.layout.main') @section('content')

<x-success-message key="message" />
<x-error-message key="not_permitted" />

<section style="padding:0;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">MENU</a>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">SUPPLIERS</span>
    </div>
    
    <div class="container-fluid">
        <!-- Main Supplier Container -->
        <div class="supplier-main-container">
            <!-- Supplier Page Header Container -->
            <div class="supplier-page-header">
                <div class="supplier-page-header-content">
                    <h1 class="supplier-page-title">Suppliers</h1>
                </div>
                @if(in_array("suppliers-add", $all_permission))
                    <button class="btn supplier-add-btn" id="supplier-add-btn" data-toggle="modal" data-target="#supplier-modal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M4.16663 10H15.8333" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10 4.16666V15.8333" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Add Supplier</span>
                    </button>
                    <a href="#" data-toggle="modal" data-target="#importSupplier" class="btn supplier-import-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M8 2V14M2 8H14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Import Supplier
                    </a>
                @endif
            </div>
        
        <!-- Supplier Navigation Container -->
        <div class="supplier-nav-container">
            <div class="supplier-nav-right">
                <!-- Search Input -->
                <div class="supplier-nav-search">
                    <span class="supplier-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="supplier-nav-search-input" placeholder="Search by name or ID">
                </div>
                
                <!-- Show Row Dropdown -->
                <div class="supplier-nav-dropdown supplier-show-row-container">
                    <button class="supplier-nav-dropdown-btn supplier-nav-dropdown-btn-show" type="button" id="supplier-show-row-btn">
                        <span class="supplier-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="supplier-nav-dropdown-text">Show Row</span>
                        <span class="supplier-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Show Row Dropdown Menu -->
                    <div class="supplier-show-row-dropdown" id="supplier-show-row-dropdown">
                        <div class="supplier-show-row-option" data-column="all">
                            <span class="supplier-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="supplier-show-row-text">Show all</span>
                        </div>
                        <div class="supplier-show-row-option" data-column="image">
                            <span class="supplier-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="supplier-show-row-text">Image</span>
                        </div>
                        <div class="supplier-show-row-option" data-column="supplier_details">
                            <span class="supplier-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="supplier-show-row-text">Supplier Details</span>
                        </div>
                        <div class="supplier-show-row-option" data-column="total_due">
                            <span class="supplier-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="supplier-show-row-text">Total Due</span>
                        </div>
                        <div class="supplier-show-row-option" data-column="actions">
                            <span class="supplier-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="supplier-show-row-text">Actions</span>
                        </div>
                    </div>
                </div>
                
                <!-- Export/Print List Dropdown -->
                <div class="supplier-nav-dropdown supplier-export-container">
                    <button class="supplier-nav-dropdown-btn" type="button" id="supplier-export-btn">
                        <span class="supplier-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="supplier-nav-dropdown-text">Export/Print List</span>
                        <span class="supplier-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Export Dropdown Menu -->
                    <div class="supplier-export-dropdown" id="supplier-export-dropdown">
                        <div class="supplier-export-option" data-export="pdf">
                            <span class="supplier-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="supplier-export-text">Export as .PDF</span>
                        </div>
                        <div class="supplier-export-option" data-export="xlsx">
                            <span class="supplier-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M4.6687 4.66778V3.33389C4.6687 2.5972 5.2659 2 6.00259 2H12.672C13.4087 2 14.0059 2.5972 14.0059 3.33389V12.6711C14.0059 13.4078 13.4087 14.005 12.672 14.005H6.00259C5.2659 14.005 4.6687 13.4078 4.6687 12.6711V11.3372" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <rect x="2.66772" y="4.66797" width="6.66944" height="6.66944" rx="1.33333" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M14.0058 6.05613H9.33716" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M14.0058 10.0034H9.33716" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9.33713 2V14.005" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M7.04771 9.17024L5.04688 6.83594" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.04688 9.17024L7.04771 6.83594" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="supplier-export-text">Export as .XLSX</span>
                        </div>
                        <div class="supplier-export-option" data-export="csv">
                            <span class="supplier-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                    <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                </svg>
                            </span>
                            <span class="supplier-export-text">Export as .CSV</span>
                        </div>
                        <div class="supplier-export-option" data-export="print">
                            <span class="supplier-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                    <path d="M3.29175 3.95833V1.29167C3.29175 0.923667 3.59041 0.625 3.95841 0.625H9.29175C9.65975 0.625 9.95841 0.923667 9.95841 1.29167V3.95833" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M3.29167 9.95898H1.95833C1.22167 9.95898 0.625 9.36232 0.625 8.62565V5.29232C0.625 4.55565 1.22167 3.95898 1.95833 3.95898H11.2917C12.0283 3.95898 12.625 4.55565 12.625 5.29232V5.95898" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M3.29175 5.95833H3.95841" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.95841 12.6257H3.95841C3.59041 12.6257 3.29175 12.335 3.29175 11.9777V7.95898H5.95841" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M12.4504 12.2755C12.3537 12.2755 12.2757 12.3549 12.2757 12.4509C12.2757 12.5469 12.3544 12.6255 12.4504 12.6255C12.5464 12.6255 12.625 12.5469 12.6244 12.4502C12.625 12.3542 12.547 12.2755 12.4504 12.2755" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M12.6251 10.291C11.2591 10.321 10.3217 11.2583 10.2917 12.6243" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M7.95825 12.6257C7.96492 12.0357 8.06492 11.4823 8.24359 10.9763C8.70092 9.68098 9.68025 8.70232 10.9756 8.24432C11.4816 8.06565 12.0349 7.96565 12.6249 7.95898" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="supplier-export-text">Print Supplier List</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
            <!-- Supplier List Content -->
            <div class="supplier-content-section" id="supplier-list-content">
                <div class="supplier-table-wrapper">
                    <div class="table-responsive">
                        <table id="supplier-table" class="table modern-table" style="width: 100%">
                            <thead>
                                <tr>
                                    <th class="not-exported"></th>
                                    <th>{{__('db.Image')}}</th>
                                    <th>{{__('db.Supplier Details')}}</th>
                                    <th>{{__('db.Total Due')}}</th>
                                    <th class="not-exported">{{__('db.action')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lims_supplier_all as $key => $supplier)
                <?php
                    $returned_amount = DB::table('purchases')
                                    ->join('return_purchases', 'purchases.id', '=', 'return_purchases.purchase_id')
                                    ->where([
                                        ['purchases.supplier_id', $supplier->id],
                                        ['purchases.payment_status', 1]
                                    ])
                                    ->sum('return_purchases.grand_total');
                    $purchaseData = App\Models\Purchase::where([
                                    ['supplier_id', $supplier->id],
                                    ['payment_status', 1]
                                ])
                                ->selectRaw('SUM(grand_total) as grand_total,SUM(paid_amount) as paid_amount')
                                ->first();
                ?>
                <tr data-id="{{$supplier->id}}">
                    <td>{{$key}}</td>
                    @if($supplier->image)
                    <td>
                        <img src="{{url('images/supplier',$supplier->image)}}" height="80" width="80" style="border-radius: 8px; object-fit: cover;">
                    </td>
                    @else
                    <td><img src="{{url('images/product/zummXD2dvAtI.png')}}" height="80" width="80" style="border-radius: 8px; object-fit: cover;"></td>
                    @endif
                    <td>
                        {{$supplier->name}}
                        <br>{{$supplier->company_name}}
                        @if($supplier->vat_number)
                        <br>{{$supplier->vat_number}}
                        @endif
                        <br>{{$supplier->email}}
                        <br>{{$supplier->phone_number}}
                        <br>{{$supplier->address}}, {{$supplier->city}}
                            @if($supplier->state){{','.$supplier->state}}@endif
                            @if($supplier->postal_code){{','.$supplier->postal_code}}@endif
                            @if($supplier->country){{','.$supplier->country}}@endif
                    </td>
                    <td>{{number_format($purchaseData->grand_total - $returned_amount - $purchaseData->paid_amount, 2)}}</td>
                    <td>
                        <div class="supplier-action-menu-container" style="position: relative;">
                            <button type="button" class="supplier-action-menu-btn" data-supplier-id="{{$supplier->id}}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <circle cx="4" cy="10" r="1.5" fill="currentColor"/>
                                    <circle cx="10" cy="10" r="1.5" fill="currentColor"/>
                                    <circle cx="16" cy="10" r="1.5" fill="currentColor"/>
                                </svg>
                            </button>
                            <div class="supplier-action-menu-dropdown">
                                @if(in_array("suppliers-edit", $all_permission))
                                    <div class="supplier-action-menu-option supplier-action-edit" 
                                         data-supplier-id="{{$supplier->id}}" 
                                         data-name="{{$supplier->name}}"
                                         data-company-name="{{$supplier->company_name}}"
                                         data-vat-number="{{$supplier->vat_number}}"
                                         data-email="{{$supplier->email}}"
                                         data-phone-number="{{$supplier->phone_number}}"
                                         data-address="{{$supplier->address}}"
                                         data-city="{{$supplier->city}}"
                                         data-state="{{$supplier->state}}"
                                         data-postal-code="{{$supplier->postal_code}}"
                                         data-country="{{$supplier->country}}"
                                         data-image="{{$supplier->image ? url('images/supplier',$supplier->image) : ''}}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                            <path d="M14.0057 8.0025V10.6703C14.0057 12.512 12.5127 14.005 10.671 14.005H5.33545C3.49374 14.005 2.00073 12.512 2.00073 10.6703V5.33472C2.00073 3.49301 3.49374 2 5.33545 2H8.00323" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M11.5911 2.41368C11.8565 2.14849 12.2164 1.99967 12.5916 2C12.9668 2.00034 13.3264 2.1498 13.5913 2.41547V2.41547C13.8567 2.68077 14.0057 3.04064 14.0057 3.41588C14.0057 3.79111 13.8565 4.15095 13.5911 4.41618C13.5907 4.41575 10.8059 7.20042 9.84285 8.16338C9.63305 8.37317 9.35904 8.50667 9.06453 8.54261L8.07892 8.66433C7.87451 8.68958 7.67 8.61815 7.52575 8.47114C7.38149 8.32412 7.31396 8.1183 7.34307 7.9144L7.48889 6.89331C7.5286 6.60885 7.65992 6.34507 7.86294 6.14191C8.5369 5.46766 10.1839 3.82062 11.5911 2.41368Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <span>Edit Supplier</span>
                                    </div>
                                @endif
                                @if(in_array("supplier-due-report", $all_permission))
                                    <div class="supplier-action-menu-option supplier-action-report" 
                                         data-supplier-id="{{$supplier->id}}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                            <path d="M8 2V14M2 8H14" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <span>Supplier Due Report</span>
                                    </div>
                                @endif
                                <div class="supplier-action-menu-option supplier-action-clear-due" 
                                     data-supplier-id="{{$supplier->id}}"
                                     data-toggle="modal" 
                                     data-target="#clearDueModal">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path d="M2 4H14M6 4V2C6 1.44772 6.44772 1 7 1H9C9.55228 1 10 1.44772 10 2V4M4 4L4 13C4 13.5523 4.44772 14 5 14H11C11.5523 14 12 13.5523 12 13V4" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span>Clear Due</span>
                                </div>
                                @if(in_array("suppliers-delete", $all_permission))
                                    <div class="supplier-action-menu-option supplier-action-delete" 
                                         data-supplier-id="{{$supplier->id}}" 
                                         data-href="{{route('supplier.destroy', $supplier->id)}}"
                                         data-supplier-name="{{$supplier->name}}"
                                         data-supplier-company="{{$supplier->company_name}}"
                                         data-supplier-email="{{$supplier->email}}"
                                         data-supplier-phone="{{$supplier->phone_number}}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7585 13.9993H5.23855C4.54055 13.9993 3.96055 13.4607 3.90855 12.764L3.31055 4.66602H12.6665L12.0885 12.7607C12.0385 13.4587 11.4579 13.9993 10.7585 13.9993V13.9993Z" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M8.00008 7.33398V11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M2.66675 4.66732H13.3334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M11.3334 4.66667L10.6581 2.86533C10.4627 2.34467 9.96541 2 9.40941 2H6.59075C6.03475 2 5.53741 2.34467 5.34208 2.86533L4.66675 4.66667" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M10.2867 7.33398L10.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M5.71344 7.33398L6.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <span>Delete Supplier</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </td>
                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination Container -->
                    <div class="supplier-pagination-container">
                        <!-- Left: Page Info -->
                        <div class="supplier-pagination-left">
                            <span class="supplier-pagination-info">Page 1 of 1</span>
                        </div>
                        
                        <!-- Middle: Pagination Buttons -->
                        <div class="supplier-pagination-middle">
                            <button class="supplier-pagination-btn supplier-pagination-prev" type="button" disabled>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                            <!-- Page numbers will be dynamically generated -->
                            <button class="supplier-pagination-btn supplier-pagination-next" type="button">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                        
                        <!-- Right: Rows Per Page -->
                        <div class="supplier-pagination-right">
                            <div class="supplier-pagination-rows">
                                <span class="supplier-pagination-rows-text">10 data per row</span>
                                <span class="supplier-pagination-rows-arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Add Supplier Modal -->
<div id="supplier-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Add Supplier')}}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <span aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </button>
            </div>
            <div class="modal-body" style="width: 100%; padding: 0;">
                {!! Form::open(['route' => 'supplier.store', 'method' => 'post', 'files' => true]) !!}
                
                <!-- Image Upload Section -->
                <div class="supplier-image-upload-section">
                    <div class="supplier-image-upload-container">
                        <div class="supplier-image-upload-content">
                            <div class="supplier-image-avatar">
                                <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="4" y="6" width="24" height="20" rx="2" fill="#6A7282"/>
                                    <path d="M4 12L16 18L28 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="supplier-image-upload-text">
                                <p class="supplier-image-upload-title">Upload Supplier's Photo</p>
                                <p class="supplier-image-upload-subtitle">Formats allowed are .png, .jpg, .jpeg, .gif</p>
                            </div>
                        </div>
                        <label for="supplier-image-upload" class="supplier-image-upload-btn">
                            Upload
                            <input type="file" name="image" id="supplier-image-upload" accept=".png,.jpg,.jpeg,.gif" style="display: none;">
                        </label>
                    </div>
                </div>
                
                <!-- Form Fields Section -->
                <div class="supplier-form-fields-section">
                    <!-- Row 1: Name and Company Name -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="supplier-name-label">{{__('db.name')}} *</label>
                            <input type="text" name="name" required class="form-control supplier-name-input" placeholder="Enter supplier name">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="supplier-company-label">{{__('db.Company Name')}} *</label>
                            <input type="text" name="company_name" required class="form-control supplier-company-input" placeholder="Enter company name">
                        </div>
                    </div>
                    
                    <!-- Row 2: VAT Number and Email -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="supplier-vat-label">{{__('db.VAT Number')}}</label>
                            <input type="text" name="vat_number" class="form-control supplier-vat-input" placeholder="Enter VAT number">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="supplier-email-label">{{__('db.Email')}} *</label>
                            <input type="email" name="email" required class="form-control supplier-email-input" placeholder="example@example.com">
                        </div>
                    </div>
                    
                    <!-- Row 3: Phone Number and Address -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="supplier-phone-label">{{__('db.Phone Number')}} *</label>
                            <input type="text" name="phone_number" required class="form-control supplier-phone-input" placeholder="Enter phone number">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="supplier-address-label">{{__('db.Address')}} *</label>
                            <input type="text" name="address" required class="form-control supplier-address-input" placeholder="Enter address">
                        </div>
                    </div>
                    
                    <!-- Row 4: City and State -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="supplier-city-label">{{__('db.City')}} *</label>
                            <input type="text" name="city" required class="form-control supplier-city-input" placeholder="Enter city">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="supplier-state-label">{{__('db.State')}}</label>
                            <input type="text" name="state" class="form-control supplier-state-input" placeholder="Enter state">
                        </div>
                    </div>
                    
                    <!-- Row 5: Postal Code and Country -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="supplier-postal-label">{{__('db.Postal Code')}}</label>
                            <input type="text" name="postal_code" class="form-control supplier-postal-input" placeholder="Enter postal code">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="supplier-country-label">{{__('db.Country')}}</label>
                            <input type="text" name="country" class="form-control supplier-country-input" placeholder="Enter country">
                        </div>
                    </div>
                </div>
                
                <!-- Submit Button Section -->
                <div class="supplier-submit-btn-container">
                    <button type="submit" class="supplier-submit-btn">{{__('Add New Supplier')}}</button>
                </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>

<!-- Edit Supplier Modal -->
<div id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Update Supplier')}}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <span aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </button>
            </div>
            <div class="modal-body" style="width: 100%; padding: 0;">
                {!! Form::open(['route' => ['supplier.update', 1], 'method' => 'put', 'files' => true]) !!}
                <input type="hidden" name="supplier_id">
                
                <!-- Image Upload Section -->
                <div class="supplier-image-upload-section">
                    <div class="supplier-image-upload-container">
                        <div class="supplier-image-upload-content">
                            <div class="supplier-image-avatar" id="edit-supplier-image-preview">
                                <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="4" y="6" width="24" height="20" rx="2" fill="#6A7282"/>
                                    <path d="M4 12L16 18L28 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="supplier-image-upload-text">
                                <p class="supplier-image-upload-title">Upload Supplier's Photo</p>
                                <p class="supplier-image-upload-subtitle">Formats allowed are .png, .jpg, .jpeg, .gif</p>
                            </div>
                        </div>
                        <label for="edit-supplier-image-upload" class="supplier-image-upload-btn">
                            Upload
                            <input type="file" name="image" id="edit-supplier-image-upload" accept=".png,.jpg,.jpeg,.gif" style="display: none;">
                        </label>
                    </div>
                </div>
                
                <!-- Form Fields Section -->
                <div class="supplier-form-fields-section">
                    <!-- Row 1: Name and Company Name -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="supplier-name-label">{{__('db.name')}} *</label>
                            <input type="text" name="name" required class="form-control supplier-name-input" placeholder="Enter supplier name">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="supplier-company-label">{{__('db.Company Name')}} *</label>
                            <input type="text" name="company_name" required class="form-control supplier-company-input" placeholder="Enter company name">
                        </div>
                    </div>
                    
                    <!-- Row 2: VAT Number and Email -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="supplier-vat-label">{{__('db.VAT Number')}}</label>
                            <input type="text" name="vat_number" class="form-control supplier-vat-input" placeholder="Enter VAT number">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="supplier-email-label">{{__('db.Email')}} *</label>
                            <input type="email" name="email" required class="form-control supplier-email-input" placeholder="example@example.com">
                        </div>
                    </div>
                    
                    <!-- Row 3: Phone Number and Address -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="supplier-phone-label">{{__('db.Phone Number')}} *</label>
                            <input type="text" name="phone_number" required class="form-control supplier-phone-input" placeholder="Enter phone number">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="supplier-address-label">{{__('db.Address')}} *</label>
                            <input type="text" name="address" required class="form-control supplier-address-input" placeholder="Enter address">
                        </div>
                    </div>
                    
                    <!-- Row 4: City and State -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="supplier-city-label">{{__('db.City')}} *</label>
                            <input type="text" name="city" required class="form-control supplier-city-input" placeholder="Enter city">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="supplier-state-label">{{__('db.State')}}</label>
                            <input type="text" name="state" class="form-control supplier-state-input" placeholder="Enter state">
                        </div>
                    </div>
                    
                    <!-- Row 5: Postal Code and Country -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="supplier-postal-label">{{__('db.Postal Code')}}</label>
                            <input type="text" name="postal_code" class="form-control supplier-postal-input" placeholder="Enter postal code">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="supplier-country-label">{{__('db.Country')}}</label>
                            <input type="text" name="country" class="form-control supplier-country-input" placeholder="Enter country">
                        </div>
                    </div>
                </div>
                
                <!-- Submit Button Section -->
                <div class="supplier-submit-btn-container">
                    <button type="submit" class="supplier-submit-btn">{{__('Save Changes')}}</button>
                </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>

<!-- Delete Supplier Confirmation Modal -->
<div id="deleteSupplierModal" tabindex="-1" role="dialog" aria-labelledby="deleteSupplierModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content delete-supplier-modal-content">
            <!-- Header -->
            <div class="delete-supplier-modal-header">
                <button type="button" class="delete-supplier-modal-close" data-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <!-- Bottom Content -->
            <div class="delete-supplier-modal-body">
                <!-- Delete Icon -->
                <div class="delete-supplier-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80" fill="none">
                        <path d="M47.5 4.42578C49.6415 4.42578 51.6957 5.27576 53.21 6.79004C54.7242 8.30431 55.5742 10.3585 55.5742 12.5V14.4258L67.5 14.4258C68.3154 14.4258 69.0972 14.7496 69.6738 15.3262C70.2504 15.9028 70.5742 16.6846 70.5742 17.5C70.5742 18.3154 70.2504 19.0972 69.6738 19.6738C69.0972 20.2504 68.3154 20.5742 67.5 20.5742H65.5742V65C65.5742 66.4785 64.9868 67.896 63.9414 68.9414C62.896 69.9868 61.4785 70.5742 60 70.5742H20C18.5215 70.5742 17.104 69.9868 16.0586 68.9414C15.0132 67.896 14.4258 66.4785 14.4258 65L14.4258 20.5742H12.5C11.6846 20.5742 10.9028 20.2504 10.3262 19.6738C9.74958 19.0972 9.42578 18.3154 9.42578 17.5L9.42969 17.3477C9.46737 16.5877 9.78559 15.8668 10.3262 15.3262C10.9028 14.7496 11.6846 14.4258 12.5 14.4258H24.4258V12.5C24.4258 10.3585 25.2758 8.30432 26.79 6.79004C28.3043 5.27576 30.3585 4.42578 32.5 4.42578L47.5 4.42578ZM32.5 30.5742C31.9893 30.5742 31.4998 30.7776 31.1387 31.1387C30.7776 31.4998 30.5742 31.9893 30.5742 32.5L30.5742 52.5C30.5742 53.0107 30.7776 53.5002 31.1387 53.8613C31.4998 54.2224 31.9893 54.4258 32.5 54.4258C33.0107 54.4258 33.5002 54.2224 33.8613 53.8613C34.2224 53.5002 34.4258 53.0107 34.4258 52.5V32.5C34.4258 31.9893 34.2224 31.4998 33.8613 31.1387C33.5002 30.7776 33.0107 30.5742 32.5 30.5742ZM47.5 30.5742C46.9893 30.5742 46.4998 30.7776 46.1387 31.1387C45.7776 31.4998 45.5742 31.9893 45.5742 32.5V52.5C45.5742 53.0107 45.7776 53.5002 46.1387 53.8613C46.4998 54.2224 46.9893 54.4258 47.5 54.4258C48.0107 54.4258 48.5002 54.2224 48.8613 53.8613C49.2224 53.5002 49.4258 53.0107 49.4258 52.5V32.5C49.4258 31.9893 49.2224 31.4998 48.8613 31.1387C48.5002 30.7776 48.0107 30.5742 47.5 30.5742ZM32.5 10.5742C31.9893 10.5742 31.4998 10.7776 31.1387 11.1387C30.7776 11.4998 30.5742 11.9893 30.5742 12.5V14.4258H49.4258V12.5C49.4258 11.9893 49.2224 11.4998 48.8613 11.1387C48.5002 10.7776 48.0107 10.5742 47.5 10.5742L32.5 10.5742Z" fill="#D54033" stroke="white" stroke-width="1.14914"/>
                    </svg>
                </div>
                
                <!-- Title -->
                <h3 class="delete-supplier-title">Delete Supplier</h3>
                
                <!-- Description -->
                <p class="delete-supplier-description">This action is irreversible.<br>Are you sure you want to delete this supplier?</p>
                
                <!-- Supplier Info Container -->
                <div class="delete-supplier-info-container">
                    <!-- Supplier Name Row -->
                    <div class="delete-supplier-info-row">
                        <span class="delete-supplier-info-label">Supplier Name</span>
                        <span class="delete-supplier-info-value-text" id="delete-supplier-name"></span>
                    </div>
                    
                    <!-- Company Name Row -->
                    <div class="delete-supplier-info-row">
                        <span class="delete-supplier-info-label">Company Name</span>
                        <span class="delete-supplier-info-value-text" id="delete-supplier-company"></span>
                    </div>
                    
                    <!-- Email Row -->
                    <div class="delete-supplier-info-row">
                        <span class="delete-supplier-info-label">Email</span>
                        <span class="delete-supplier-info-value-text" id="delete-supplier-email"></span>
                    </div>
                    
                    <!-- Phone Number Row -->
                    <div class="delete-supplier-info-row">
                        <span class="delete-supplier-info-label">Phone Number</span>
                        <span class="delete-supplier-info-value-text" id="delete-supplier-phone"></span>
                    </div>
                </div>
                
                <!-- Buttons Container -->
                <div class="delete-supplier-buttons">
                    <button type="button" class="delete-supplier-cancel-btn" data-dismiss="modal">Cancel</button>
                    <button type="button" class="delete-supplier-delete-btn" id="delete-supplier-confirm-btn">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="clearDueModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
      <div class="modal-content">
        {!! Form::open(['route' => 'supplier.clearDue', 'method' => 'post']) !!}
        <div class="modal-header">
          <h5 id="exampleModalLabel" class="modal-title">{{__('db.Clear Due')}}</h5>
          <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
        </div>
        <div class="modal-body">
          <p class="italic"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
            <div class="form-group">
                <input type="hidden" name="supplier_id">
                <label>{{__('db.Amount')}} *</label>
                <input type="number" name="amount" step="any" class="form-control" required>
            </div>
            <div class="form-group">
                <label>{{__('db.Note')}}</label>
                <textarea name="note" rows="4" class="form-control"></textarea>
            </div>
            <input type="submit" value="{{__('db.submit')}}" class="btn btn-primary" id="submit-button">
        </div>
        {!! Form::close() !!}
      </div>
    </div>
</div>

<div id="importSupplier" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
	<div role="document" class="modal-dialog">
	  <div class="modal-content">
	  	{!! Form::open(['route' => 'supplier.import', 'method' => 'post', 'files' => true]) !!}
	    <div class="modal-header">
	      <h5 id="exampleModalLabel" class="modal-title">{{__('db.Import Supplier')}}</h5>
	      <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
	    </div>
	    <div class="modal-body">
	      <p class="italic"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
	       <p>{{__('db.The correct column order is')}} (name*, image, company_name*, vat_number, email*, phone_number*, address*, city*,state, postal_code, country) {{__('db.and you must follow this')}}.</p>
           <p>{{__('db.To display Image it must be stored in')}} images/supplier {{__('db.directory')}}</p>
	        <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>{{__('db.Upload CSV File')}} *</label>
                        {{Form::file('file', array('class' => 'form-control','required'))}}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label> {{__('db.Sample File')}}</label>
                        <a href="sample_file/sample_supplier.csv" class="btn btn-info btn-block btn-md"><i class="dripicons-download"></i> {{__('db.Download')}}</a>
                    </div>
                </div>
            </div>
	        <input type="submit" value="{{__('db.submit')}}" class="btn btn-primary" id="submit-button">
		</div>
		{!! Form::close() !!}
	  </div>
    </div>
</div>

@push('css')
<style>
    /* Main Supplier Container */
    .supplier-main-container {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        align-self: stretch;
        border-radius: 12px;
        background: var(--Greyscale-0, #FFF);
        width: 100%;
    }

    /* Supplier Page Header Container */
    .supplier-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
    }

    /* Supplier Page Header Content */
    .supplier-page-header-content {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 8px;
        flex: 1 0 0;
        align-self: stretch;
    }

    #supplier-table_wrapper{
        margin:0 !important;
        width: 100% !important;
        padding: 0 !important;
    }
    
    #supplier-table_wrapper .dataTables_scroll {
        width: 100% !important;
    }
    
    #supplier-table_wrapper .dataTables_scrollBody {
        width: 100% !important;
    }

    /* Supplier Page Title */
    .supplier-page-title {
        align-self: stretch;
        color: var(--text-black-900, #000);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 28px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.56px;
        margin: 0;
    }

    /* Supplier Add Button */
    .supplier-add-btn {
        display: flex;
        height: 40px;
        padding: 0 20px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
        background: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
        color: var(--Greyscale-0, #FFF);
        text-align: center;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        border: none;
        border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .supplier-add-btn svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .supplier-add-btn span {
        color: var(--Greyscale-0, #FFF);
        text-align: center;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .supplier-add-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
    }

    /* Supplier Import Button */
    .supplier-import-btn {
        display: flex;
        height: 40px;
        padding: 0 20px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--bg-white-0, #FFF);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
        text-decoration: none;
    }

    .supplier-import-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
        text-decoration: none;
        color: var(--Greyscale-900, #030712);
    }

    /* Supplier Navigation Container */
    .supplier-nav-container {
        display: flex;
        padding: 0 20px 16px 20px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
    }

    /* Supplier Navigation Right Side */
    .supplier-nav-right {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-left: auto;
    }

    /* Supplier Navigation Dropdown Container */
    .supplier-nav-dropdown {
        position: relative;
    }

    /* Supplier Navigation Dropdown Button */
    .supplier-nav-dropdown-btn {
        display: flex;
        height: 40px;
        padding: 0 20px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--bg-white-0, #FFF);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .supplier-nav-dropdown-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    /* Dropdown Icon */
    .supplier-nav-dropdown-icon {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .supplier-nav-dropdown-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Dropdown Text */
    .supplier-nav-dropdown-text {
        white-space: nowrap;
    }

    /* Dropdown Arrow */
    .supplier-nav-dropdown-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .supplier-nav-dropdown-arrow svg {
        width: 20px;
        height: 20px;
    }

    /* Search Icon */
    .supplier-nav-search-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        aspect-ratio: 1/1;
    }

    .supplier-nav-search-icon svg {
        width: 16px;
        height: 16px;
    }

    .supplier-nav-search:focus-within {
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Show Row Text */
    .supplier-show-row-text {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    /* Export Icon */
    .supplier-export-icon {
        display: flex;
        width: 16px;
        height: 16px;
        padding: 2px 2.667px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .supplier-export-icon svg {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
    }

    /* Export Text */
    .supplier-export-text {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    /* Supplier Navigation Search Container */
    .supplier-nav-search {
        display: flex;
        width: 200px;
        height: 40px;
        padding: 0 12px 0 16px;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
        position: relative;
    }

    .supplier-nav-search-input {
        flex: 1;
        border: none;
        outline: none;
        background: transparent;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        padding: 0;
    }

    .supplier-nav-search-input::placeholder {
        color: var(--Greyscale-300, #99A1AF);
    }

    /* Show Row and Export Dropdowns */
    .supplier-show-row-dropdown,
    .supplier-export-dropdown {
        display: none;
        position: absolute;
        width: 163px;
        padding: 8px;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        top: calc(100% + 8px);
        right: 0;
        z-index: 1000;
    }

    .supplier-export-dropdown {
        width: 202px;
    }

    .supplier-show-row-dropdown.show,
    .supplier-export-dropdown.show {
        display: flex;
    }

    .supplier-show-row-option,
    .supplier-export-option {
        display: flex;
        height: 36px;
        padding: 12px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        border-radius: 8px;
        background: var(--Greyscale-0, #FFF);
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .supplier-show-row-option:hover,
    .supplier-export-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .supplier-show-row-checkmark {
        display: flex;
        width: 16px;
        height: 16px;
        padding: 2.667px;
        justify-content: center;
        align-items: center;
        border-radius: 5.333px;
        background: var(--Primary-500---Base, #2D71F8);
        flex-shrink: 0;
    }

    .supplier-show-row-option.unchecked .supplier-show-row-checkmark {
        background: var(--Greyscale-200, #D1D5DB);
    }

    .supplier-show-row-option.unchecked .supplier-show-row-checkmark svg {
        display: none;
    }

    /* Modern Table Design */
    .modern-table {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .modern-table thead {
        background: #f8f9fa;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .modern-table thead th {
        font-weight: 600;
        font-size: 13px;
        color: #030712;
        padding: 12px 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        text-transform: none;
        letter-spacing: 0;
        vertical-align: middle;
    }

    .modern-table tbody td {
        padding: 14px 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        font-size: 14px;
        color: #374151;
        vertical-align: middle;
    }

    .modern-table tbody tr:hover {
        background: #f9fafb;
    }

    /* Supplier Action Menu */
    .supplier-action-menu-container {
        position: relative;
        display: inline-block;
        z-index: 1;
    }

    .supplier-action-menu-btn {
        display: flex;
        width: 32px;
        height: 32px;
        justify-content: center;
        align-items: center;
        background: transparent;
        border: none;
        cursor: pointer;
        color: var(--Greyscale-900, #030712);
        padding: 0;
        border-radius: 4px;
        transition: background 0.2s ease;
    }

    .supplier-action-menu-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .supplier-action-menu-dropdown {
        display: none;
        position: fixed;
        width: 202px;
        padding: 8px;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        z-index: 99999;
    }

    .supplier-action-menu-dropdown.show {
        display: flex;
    }

    .supplier-action-menu-option {
        display: flex;
        height: 36px;
        padding: 8px 12px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .supplier-action-menu-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .supplier-action-menu-option svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .supplier-action-menu-option span {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    .supplier-action-delete span {
        color: var(--Alert-Error-100, #D54033);
    }

    /* Supplier Modal Styling */
    .modal-backdrop.supplier-modal-backdrop {
        background: var(--Overlay, rgba(10, 10, 10, 0.40));
        backdrop-filter: blur(8px);
    }

    /* Center Supplier Modal Horizontally and Vertically */
    #supplier-modal.show,
    #editModal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    #supplier-modal .modal-dialog,
    #editModal .modal-dialog {
        max-width: 656px;
        margin: auto;
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }

    #supplier-modal.show .modal-dialog,
    #editModal.show .modal-dialog {
        transform: none;
    }

    #supplier-modal .modal-content,
    #editModal .modal-content {
        display: flex;
        width: 656px;
        flex-direction: column;
        align-items: flex-start;
        flex-shrink: 0;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    #supplier-modal .modal-header,
    #editModal .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    #supplier-modal .modal-title,
    #editModal .modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    #supplier-modal .modal-header .close,
    #editModal .modal-header .close {
        width: 20px;
        height: 20px;
        padding: 0;
        margin: 0;
        border: none;
        background: transparent;
        opacity: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Supplier Image Upload Section */
    .supplier-image-upload-section {
        padding: 24px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .supplier-image-upload-container {
        display: flex;
        gap: 16px;
        align-items: center;
        padding: 16px 24px 16px 16px;
        border-radius: 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .supplier-image-upload-content {
        display: flex;
        flex: 1 0 0;
        gap: 16px;
        align-items: center;
    }

    .supplier-image-avatar {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        background: var(--Greyscale-100, #F3F4F6);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
    }

    .supplier-image-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .supplier-image-upload-text {
        display: flex;
        flex: 1 0 0;
        flex-direction: column;
        gap: 4px;
    }

    .supplier-image-upload-title {
        color: var(--Greyscale-800, #161924);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-weight: 500;
        line-height: 1.5;
        letter-spacing: -0.16px;
        margin: 0;
    }

    .supplier-image-upload-subtitle {
        color: var(--Greyscale-600, #5A5C66);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 400;
        line-height: 1.5;
        letter-spacing: -0.12px;
        margin: 0;
    }

    .supplier-image-upload-btn {
        display: flex;
        height: 36px;
        padding: 0 16px;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: inset 0px 1.5px 0.5px 0px rgba(255, 255, 255, 0.3);
    }

    .supplier-image-upload-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Supplier Form Fields Section */
    .supplier-form-fields-section {
        padding: 24px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .edit-modal-form-row {
        display: flex;
        gap: 24px;
        align-items: flex-start;
        margin-bottom: 24px;
    }

    .edit-modal-form-row:last-child {
        margin-bottom: 0;
    }

    .edit-modal-form-row .form-group {
        display: flex;
        height: 75px;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        flex: 1 1 0;
        min-width: 0;
        width: 50%;
        margin-bottom: 0;
    }

    /* Supplier Input Labels */
    .supplier-name-label,
    .supplier-company-label,
    .supplier-vat-label,
    .supplier-email-label,
    .supplier-phone-label,
    .supplier-address-label,
    .supplier-city-label,
    .supplier-state-label,
    .supplier-postal-label,
    .supplier-country-label {
        display: flex;
        height: 21px;
        flex-direction: column;
        justify-content: center;
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        margin-bottom: 8px;
    }

    /* Supplier Inputs */
    .supplier-name-input,
    .supplier-company-input,
    .supplier-vat-input,
    .supplier-email-input,
    .supplier-phone-input,
    .supplier-address-input,
    .supplier-city-input,
    .supplier-state-input,
    .supplier-postal-input,
    .supplier-country-input {
        display: flex;
        height: 48px;
        padding: 8px 12px;
        align-items: center;
        gap: 12px;
        flex-shrink: 0;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
        width: 100%;
        box-sizing: border-box;
    }

    .supplier-name-input:focus,
    .supplier-company-input:focus,
    .supplier-vat-input:focus,
    .supplier-email-input:focus,
    .supplier-phone-input:focus,
    .supplier-address-input:focus,
    .supplier-city-input:focus,
    .supplier-state-input:focus,
    .supplier-postal-input:focus,
    .supplier-country-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Supplier Submit Button */
    .supplier-submit-btn-container {
        display: flex;
        padding: 24px;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
        margin: 0;
    }

    .supplier-submit-btn {
        display: flex;
        height: 48px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        flex: 1 0 0;
        border-radius: 12px;
        border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
        background: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
        color: var(--Greyscale-0, #FFF);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.16px;
        border: none;
        border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .supplier-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    /* Delete Supplier Modal */
    #deleteSupplierModal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    #deleteSupplierModal.show .modal-dialog {
        transform: none;
    }

    #deleteSupplierModal .modal-dialog {
        max-width: 620px;
        margin: auto;
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }

    .delete-supplier-modal-content {
        display: flex;
        width: 620px;
        flex-direction: column;
        align-items: center;
        flex-shrink: 0;
        border-radius: 16px;
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .delete-supplier-modal-header {
        display: flex;
        padding: 24px;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        align-self: stretch;
    }

    .delete-supplier-modal-close {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        background: transparent;
        border: none;
        cursor: pointer;
        padding: 0;
        opacity: 1;
    }

    .delete-supplier-modal-body {
        display: flex;
        padding: 0 48px 40px 48px;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 32px;
        align-self: stretch;
    }

    .delete-supplier-icon {
        width: 80px;
        height: 80px;
        aspect-ratio: 1/1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .delete-supplier-title {
        width: 342px;
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 28px;
        font-style: normal;
        font-weight: 600;
        line-height: 120%;
        letter-spacing: -0.56px;
        margin: 0;
    }

    .delete-supplier-description {
        align-self: stretch;
        color: var(--Greyscale-600, #364153);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: -0.16px;
        margin: 0;
    }

    .delete-supplier-info-container {
        display: flex;
        padding: 24px 0;
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .delete-supplier-info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
    }

    .delete-supplier-info-label {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.16px;
    }

    .delete-supplier-info-value-text {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        overflow: hidden;
        color: var(--Greyscale-900, #030712);
        text-overflow: ellipsis;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.14px;
        text-align: right;
    }

    .delete-supplier-buttons {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    .delete-supplier-cancel-btn {
        display: flex;
        height: 48px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        flex: 1 0 0;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.16px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .delete-supplier-cancel-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .delete-supplier-delete-btn {
        display: flex;
        height: 48px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        flex: 1 0 0;
        border-radius: 12px;
        border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
        background: var(--Alert-Error-100, #D54033);
        box-shadow: 0 0 0 1px #D54033, 0 0 0 2px #B22E23, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
        color: var(--Greyscale-0, #FFF);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.16px;
        border: none;
        border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .delete-supplier-delete-btn:hover {
        background: #c0392b;
        box-shadow: 0 0 0 1px #c0392b, 0 0 0 2px #a93226, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    /* Supplier Content Section */
    .supplier-content-section {
        display: flex;
        height: 634px;
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
        width: 100%;
        padding: 0;
    }

    /* Supplier Table Wrapper */
    .supplier-table-wrapper {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-self: stretch;
    }

    .supplier-table-wrapper .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .supplier-table-wrapper .modern-table {
        width: 100%;
        margin: 0;
        min-width: 100%;
    }

    /* Pagination */
    .supplier-pagination-container {
        display: flex;
        padding: 16px 0;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-radius: 0 0 8px 8px;
        position: relative;
    }

    .supplier-pagination-left {
        display: flex;
        width: 200px;
        align-items: flex-end;
        gap: 10px;
    }

    .supplier-pagination-info {
        color: var(--Greyscale-400, #6A7282);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .supplier-pagination-middle {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    .supplier-pagination-btn {
        display: flex;
        width: 32px;
        height: 32px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 6px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 0.5px 1px 0 rgba(0, 0, 0, 0.05);
        cursor: pointer;
        transition: all 0.2s ease;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
        border: none;
    }

    .supplier-pagination-btn:hover:not(:disabled) {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .supplier-pagination-btn:disabled {
        background: var(--Greyscale-100, #E5E7EB);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        cursor: not-allowed;
        opacity: 0.6;
    }

    .supplier-pagination-page {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .supplier-pagination-page.active {
        border: 1px solid var(--Primary-500---Base, #2D71F8);
        background: var(--Greyscale-0, #FFF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    .supplier-pagination-right {
        display: flex;
        align-items: center;
    }

    .supplier-pagination-rows {
        display: flex;
        height: 32px;
        padding: 0 12px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        border-radius: 6px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 0.5px 1px 0 rgba(0, 0, 0, 0.05);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .supplier-pagination-rows:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .supplier-pagination-rows-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
    }

    .supplier-pagination-ellipsis {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        padding: 0 4px;
    }

    .supplier-pagination-rows-dropdown {
        position: absolute;
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 8px;
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        padding: 4px;
        min-width: 120px;
        z-index: 1000;
    }

    .supplier-pagination-rows-option {
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 6px;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .supplier-pagination-rows-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .supplier-pagination-rows-option.active {
        background: var(--Primary-50, #EFF6FF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    /* Hide default DataTables elements */
    .dataTables_wrapper .dataTables_filter {
        display: none !important;
    }

    .dataTables_wrapper .dataTables_length {
        display: none !important;
    }

    .dataTables_wrapper .dataTables_info {
        display: none !important;
    }

    .dataTables_wrapper .dataTables_paginate {
        display: none !important;
    }

    .dataTables_wrapper .dt-buttons {
        display: none !important;
    }

    .dataTables_wrapper .btn-group {
        display: none !important;
    }

    .dataTables_wrapper .dt-button-collection {
        display: none !important;
    }
</style>
@endpush

@endsection

@push('scripts')
<script type="text/javascript">

    $("ul#people").siblings('a').attr('aria-expanded','true');
    $("ul#people").addClass("show");
    $("ul#people #supplier-list-menu").addClass("active");

    var all_permission = <?php echo json_encode($all_permission) ?>;
    var supplier_id = [];
    var user_verified = <?php echo json_encode(env('USER_VERIFIED')) ?>;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function() {
        // Add blur backdrop class when supplier modal is shown
        $('#supplier-modal').on('shown.bs.modal', function() {
            $('.modal-backdrop').addClass('supplier-modal-backdrop');
        });
        
        $('#supplier-modal').on('hidden.bs.modal', function() {
            $('.modal-backdrop').removeClass('supplier-modal-backdrop');
            $('#supplier-modal form')[0].reset();
            $('.supplier-image-avatar').html('<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="4" y="6" width="24" height="20" rx="2" fill="#6A7282"/><path d="M4 12L16 18L28 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>');
        });
        
        // Edit Modal backdrop blur
        $('#editModal').on('shown.bs.modal', function() {
            $('.modal-backdrop').addClass('supplier-modal-backdrop');
        });
        
        $('#editModal').on('hidden.bs.modal', function() {
            $('.modal-backdrop').removeClass('supplier-modal-backdrop');
        });
        
        // Delete Modal backdrop blur
        $('#deleteSupplierModal').on('shown.bs.modal', function() {
            $('.modal-backdrop').addClass('supplier-modal-backdrop');
        });
        
        $('#deleteSupplierModal').on('hidden.bs.modal', function() {
            $('.modal-backdrop').removeClass('supplier-modal-backdrop');
        });
        
        // Image preview functionality for add modal
        $('#supplier-image-upload').on('change', function(e) {
            var file = e.target.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var avatar = $('.supplier-image-upload-content .supplier-image-avatar');
                    avatar.html('<img src="' + e.target.result + '" style="width: 100%; height: 100%; object-fit: cover;">');
                };
                reader.readAsDataURL(file);
            }
        });
        
        // Image preview functionality for edit modal
        $('#edit-supplier-image-upload').on('change', function(e) {
            var file = e.target.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var avatar = $('#edit-supplier-image-preview');
                    avatar.html('<img src="' + e.target.result + '" style="width: 100%; height: 100%; object-fit: cover;">');
                };
                reader.readAsDataURL(file);
            }
        });
        
        // Connect search input to DataTables
        var searchTimeout;
        $('.supplier-nav-search-input').on('keyup', function() {
            var value = $(this).val();
            var table = $('#supplier-table').DataTable();
            
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                table.search(value).draw();
            }, 300);
        });
        
        // Show Row Dropdown Toggle
        $('#supplier-show-row-btn').on('click', function(e) {
            e.stopPropagation();
            $('#supplier-show-row-dropdown').toggleClass('show');
        });
        
        // Close show row dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.supplier-show-row-container').length) {
                $('#supplier-show-row-dropdown').removeClass('show');
            }
        });
        
        // Show Row Option Click Handler
        $(document).on('click', '.supplier-show-row-option', function(e) {
            e.stopPropagation();
            var option = $(this);
            var column = option.data('column');
            
            // Toggle checked/unchecked state
            if (option.hasClass('unchecked')) {
                option.removeClass('unchecked');
            } else {
                option.addClass('unchecked');
            }
            
            // Handle "Show all" special case
            if (column === 'all') {
                if (!option.hasClass('unchecked')) {
                    $('.supplier-show-row-option').removeClass('unchecked');
                } else {
                    $('.supplier-show-row-option').addClass('unchecked');
                }
            } else {
                if (option.hasClass('unchecked')) {
                    $('.supplier-show-row-option[data-column="all"]').addClass('unchecked');
                } else {
                    var allChecked = true;
                    $('.supplier-show-row-option').not('[data-column="all"]').each(function() {
                        if ($(this).hasClass('unchecked')) {
                            allChecked = false;
                            return false;
                        }
                    });
                    if (allChecked) {
                        $('.supplier-show-row-option[data-column="all"]').removeClass('unchecked');
                    }
                }
            }
            
            var table = $('#supplier-table').DataTable();
            var columnMap = {
                'image': 1,
                'supplier_details': 2,
                'total_due': 3,
                'actions': 4
            };
            
            if (column === 'all') {
                var show = !option.hasClass('unchecked');
                table.columns(':gt(0)').not(':last').visible(show);
            } else {
                var columnIndex = columnMap[column];
                if (columnIndex !== undefined) {
                    var show = !option.hasClass('unchecked');
                    table.column(columnIndex).visible(show);
                }
            }
        });
        
        // Export Dropdown Toggle
        $('#supplier-export-btn').on('click', function(e) {
            e.stopPropagation();
            $('#supplier-export-dropdown').toggleClass('show');
        });
        
        // Close export dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.supplier-export-container').length) {
                $('#supplier-export-dropdown').removeClass('show');
            }
        });
        
        // Export Option Click Handler
        $(document).on('click', '.supplier-export-option', function(e) {
            e.stopPropagation();
            var option = $(this);
            var exportType = option.data('export');
            var table = $('#supplier-table').DataTable();
            
            $('#supplier-export-dropdown').removeClass('show');
            
            var buttonIndex = -1;
            switch(exportType) {
                case 'pdf':
                    buttonIndex = 0;
                    break;
                case 'xlsx':
                    buttonIndex = 1;
                    break;
                case 'csv':
                    buttonIndex = 2;
                    break;
                case 'print':
                    buttonIndex = 3;
                    break;
            }
            
            if (buttonIndex >= 0) {
                var button = table.button(buttonIndex);
                if (button && button[0] && button[0].action) {
                    button[0].action.call(button[0], e, table, button[0].node, button[0].conf);
                }
            }
        });
        
        // Action Menu Dropdown Toggle
        $(document).on('click', '.supplier-action-menu-btn', function(e) {
            e.stopPropagation();
            var $btn = $(this);
            var $menu = $btn.siblings('.supplier-action-menu-dropdown');
            
            $('.supplier-action-menu-dropdown').not($menu).removeClass('show');
            
            var btnOffset = $btn.offset();
            var btnHeight = $btn.outerHeight();
            
            $menu.css({
                'position': 'fixed',
                'top': (btnOffset.top + btnHeight + 4) + 'px',
                'right': ($(window).width() - btnOffset.left - $btn.outerWidth()) + 'px',
                'left': 'auto',
                'bottom': 'auto'
            });
            
            $menu.toggleClass('show');
        });
        
        // Close action menu when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.supplier-action-menu-container').length) {
                $('.supplier-action-menu-dropdown').removeClass('show');
            }
        });
        
        // Edit Supplier Action
        $(document).on('click', '.supplier-action-edit', function(e) {
            e.stopPropagation();
            var supplierId = $(this).data('supplier-id');
            
            $(this).closest('.supplier-action-menu-dropdown').removeClass('show');
            
            // Populate edit modal with data
            $("#editModal input[name='supplier_id']").val(supplierId);
            $("#editModal input[name='name']").val($(this).data('name'));
            $("#editModal input[name='company_name']").val($(this).data('company-name'));
            $("#editModal input[name='vat_number']").val($(this).data('vat-number') || '');
            $("#editModal input[name='email']").val($(this).data('email'));
            $("#editModal input[name='phone_number']").val($(this).data('phone-number'));
            $("#editModal input[name='address']").val($(this).data('address') || '');
            $("#editModal input[name='city']").val($(this).data('city') || '');
            $("#editModal input[name='state']").val($(this).data('state') || '');
            $("#editModal input[name='postal_code']").val($(this).data('postal-code') || '');
            $("#editModal input[name='country']").val($(this).data('country') || '');
            
            // Set image preview
            var imageUrl = $(this).data('image');
            if (imageUrl) {
                $('#edit-supplier-image-preview').html('<img src="' + imageUrl + '" style="width: 100%; height: 100%; object-fit: cover;">');
            } else {
                $('#edit-supplier-image-preview').html('<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="4" y="6" width="24" height="20" rx="2" fill="#6A7282"/><path d="M4 12L16 18L28 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>');
            }
            
            // Update form action with correct supplier ID
            var form = $('#editModal form');
            var actionUrl = form.attr('action').replace(/\/\d+$/, '') + '/' + supplierId;
            form.attr('action', actionUrl);
            
            $('#editModal').modal('show');
        });
        
        // Supplier Due Report Action
        $(document).on('click', '.supplier-action-report', function(e) {
            e.stopPropagation();
            var supplierId = $(this).data('supplier-id');
            
            $(this).closest('.supplier-action-menu-dropdown').removeClass('show');
            
            // Create and submit form for supplier due report
            var form = $('<form>', {
                'method': 'POST',
                'action': '{{route("report.supplierDueByDate")}}'
            });
            form.append($('<input>', {
                'type': 'hidden',
                'name': '_token',
                'value': $('meta[name="csrf-token"]').attr('content')
            }));
            form.append($('<input>', {
                'type': 'hidden',
                'name': 'start_date',
                'value': '{{date("Y-m-d", strtotime("-30 year"))}}'
            }));
            form.append($('<input>', {
                'type': 'hidden',
                'name': 'end_date',
                'value': '{{date("Y-m-d")}}'
            }));
            form.append($('<input>', {
                'type': 'hidden',
                'name': 'supplier_id',
                'value': supplierId
            }));
            $('body').append(form);
            form.submit();
        });
        
        // Clear Due Action
        $(document).on('click', '.supplier-action-clear-due', function(e) {
            e.stopPropagation();
            var supplierId = $(this).data('supplier-id');
            
            $(this).closest('.supplier-action-menu-dropdown').removeClass('show');
            $("#clearDueModal input[name='supplier_id']").val(supplierId);
            $('#clearDueModal').modal('show');
        });
        
        // Delete Supplier Action
        $(document).on('click', '.supplier-action-delete', function(e) {
            e.stopPropagation();
            var href = $(this).data('href');
            var supplierId = $(this).data('supplier-id');
            var supplierName = $(this).data('supplier-name');
            var supplierCompany = $(this).data('supplier-company');
            var supplierEmail = $(this).data('supplier-email');
            var supplierPhone = $(this).data('supplier-phone');
            
            $(this).closest('.supplier-action-menu-dropdown').removeClass('show');
            
            $('#delete-supplier-name').text(supplierName || '');
            $('#delete-supplier-company').text(supplierCompany || 'N/A');
            $('#delete-supplier-email').text(supplierEmail || 'N/A');
            $('#delete-supplier-phone').text(supplierPhone || 'N/A');
            
            $('#delete-supplier-confirm-btn').data('href', href).data('supplier-id', supplierId);
            
            $('#deleteSupplierModal').modal('show');
        });
        
        // Delete Supplier Confirmation
        $(document).on('click', '#delete-supplier-confirm-btn', function(e) {
            e.preventDefault();
            var href = $(this).data('href');
            var supplierId = $(this).data('supplier-id');
            
            if (!href && supplierId) {
                href = 'supplier/' + supplierId;
            }
            
            var form = $('<form>', {
                'method': 'POST',
                'action': href
            });
            form.append($('<input>', {
                'type': 'hidden',
                'name': '_method',
                'value': 'DELETE'
            }));
            form.append($('<input>', {
                'type': 'hidden',
                'name': '_token',
                'value': $('meta[name="csrf-token"]').attr('content')
            }));
            $('body').append(form);
            form.submit();
        });
    });

    $(".clear-due").on("click", function() {
        var id = $(this).data('id').toString();
        $("#clearDueModal input[name='supplier_id']").val(id);
    });

	function confirmDelete() {
	    if (confirm("Are you sure want to delete?")) {
	        return true;
	    }
	    return false;
	}

    $('#supplier-table').DataTable( {
        "order": [],
        'language': {
            'lengthMenu': '_MENU_ {{__("db.records per page")}}',
             "info":      '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>',
            "search":  '{{__("db.Search")}}',
            'paginate': {
                    'previous': '<i class="dripicons-chevron-left"></i>',
                    'next': '<i class="dripicons-chevron-right"></i>'
            }
        },
        'columnDefs': [
            {
                "orderable": false,
                'targets': [0, 1, 2, 3]
            },
            {
                'checkboxes': {
                   'selectRow': true
                },
                'targets': 0
            }
        ],
        'select': { style: 'multi',  selector: 'td:first-child'},
        'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
        'pageLength': 10,
        'pagingType': 'simple_numbers',
        dom: '<"row"lf>rtip',
        drawCallback: function () {
            var api = this.api();
            updateCustomPagination(api);
        },
        initComplete: function() {
            var api = this.api();
            updateCustomPagination(api);
        },
        buttons: [
            {
                extend: 'pdf',
                text: '<i title="export to pdf" class="fa fa-file-pdf-o"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible',
                    stripHtml: false
                },
                customize: function(doc) {
                    for (var i = 1; i < doc.content[1].table.body.length; i++) {
                        if (doc.content[1].table.body[i][0].text.indexOf('<img src=') !== -1) {
                            var imagehtml = doc.content[1].table.body[i][0].text;
                            var regex = /<img.*?src=['"](.*?)['"]/;
                            var src = regex.exec(imagehtml)[1];
                            var tempImage = new Image();
                            tempImage.src = src;
                            var canvas = document.createElement("canvas");
                            canvas.width = tempImage.width;
                            canvas.height = tempImage.height;
                            var ctx = canvas.getContext("2d");
                            ctx.drawImage(tempImage, 0, 0);
                            var imagedata = canvas.toDataURL("image/png");
                            delete doc.content[1].table.body[i][0].text;
                            doc.content[1].table.body[i][0].image = imagedata;
                            doc.content[1].table.body[i][0].fit = [30, 30];
                        }
                    }
                },
            },
            {
                extend: 'excel',
                text: '<i title="export to excel" class="dripicons-document-new"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible',
                    format: {
                        body: function ( data, row, column, node ) {
                            if (column === 0 && (data.indexOf('<img src=') !== -1)) {
                                var regex = /<img.*?src=['"](.*?)['"]/;
                                data = regex.exec(data)[1];
                            }
                            return data;
                        }
                    }
                },
            },
            {
                extend: 'csv',
                text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible',
                    format: {
                        body: function ( data, row, column, node ) {
                            if (column === 0 && (data.indexOf('<img src=') !== -1)) {
                                var regex = /<img.*?src=['"](.*?)['"]/;
                                data = regex.exec(data)[1];
                            }
                            return data;
                        }
                    }
                },
            },
            {
                extend: 'print',
                text: '<i title="print" class="fa fa-print"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible',
                    stripHtml: false
                },
            },
            {
                text: '<i title="delete" class="dripicons-cross"></i>',
                className: 'buttons-delete',
                action: function ( e, dt, node, config ) {
                    if(user_verified == '1') {
                        supplier_id.length = 0;
                        $(':checkbox:checked').each(function(i){
                            if(i){
                                supplier_id[i-1] = $(this).closest('tr').data('id');
                            }
                        });
                        if(supplier_id.length && confirm("Are you sure want to delete?")) {
                            $.ajax({
                                type:'POST',
                                url:'supplier/deletebyselection',
                                data:{
                                    supplierIdArray: supplier_id
                                },
                                success:function(data){
                                    $(':checkbox:checked').each(function(i) {
                                            if (i) {
                                                 dt.row($(this).closest('tr')).remove().draw(false);
                                            }
                                        });
                                        alert(data);
                                }
                            });
                            // dt.rows({ page: 'current', selected: true }).remove().draw(false);
                        }
                        else if(!supplier_id.length)
                            alert('No supplier is selected!');
                    }
                    else
                        alert('This feature is disable for demo!');
                }
            },
            {
                extend: 'colvis',
                text: '<i title="column visibility" class="fa fa-eye"></i>',
                columns: ':gt(0)'
            },
        ],
    } );

    // Custom Pagination Functions
    function updateCustomPagination(api) {
        var pageInfo = api.page.info();
        var currentPage = pageInfo.page + 1;
        var totalPages = pageInfo.pages;
        var pageLength = pageInfo.length;
        var totalRecords = pageInfo.recordsTotal;

        // Handle 0 results case
        if (totalPages === 0 || totalRecords === 0) {
            $('.supplier-pagination-info').text('No data available');
            $('.supplier-pagination-prev').prop('disabled', true);
            $('.supplier-pagination-next').prop('disabled', true);
            $('.supplier-pagination-middle').find('.supplier-pagination-page, .supplier-pagination-ellipsis').remove();
            
            var rowsText = pageLength === -1 ? 'All' : pageLength;
            $('.supplier-pagination-rows-text').text(rowsText + ' data per row');
            return;
        }

        var rowsText = pageLength === -1 ? 'All' : pageLength;

        $('.supplier-pagination-info').text('Page ' + currentPage + ' of ' + totalPages);
        $('.supplier-pagination-rows-text').text(rowsText + ' data per row');

        $('.supplier-pagination-prev').prop('disabled', currentPage === 1);
        $('.supplier-pagination-next').prop('disabled', currentPage === totalPages || totalPages === 0);

        generatePageNumbers(currentPage, totalPages, api);
    }

    function generatePageNumbers(currentPage, totalPages, api) {
        var $middle = $('.supplier-pagination-middle');
        $middle.find('.supplier-pagination-page, .supplier-pagination-ellipsis').remove();

        var prevBtn = $middle.find('.supplier-pagination-prev');
        var nextBtn = $middle.find('.supplier-pagination-next');

        if (totalPages === 0) {
            return;
        }

        if (totalPages <= 7) {
            for (var i = 1; i <= totalPages; i++) {
                var $btn = $('<button>')
                    .addClass('supplier-pagination-btn supplier-pagination-page')
                    .attr('type', 'button')
                    .attr('data-page', i)
                    .text(i);
                if (i === currentPage) {
                    $btn.addClass('active');
                }
                nextBtn.before($btn);
            }
        } else {
            var $first = $('<button>')
                .addClass('supplier-pagination-btn supplier-pagination-page')
                .attr('type', 'button')
                .attr('data-page', 1)
                .text('1');
            if (currentPage === 1) $first.addClass('active');
            nextBtn.before($first);

            if (currentPage > 3) {
                nextBtn.before($('<span>').addClass('supplier-pagination-ellipsis').text('...'));
            }

            var startPage = Math.max(2, currentPage - 1);
            var endPage = Math.min(totalPages - 1, currentPage + 1);

            for (var i = startPage; i <= endPage; i++) {
                var $btn = $('<button>')
                    .addClass('supplier-pagination-btn supplier-pagination-page')
                    .attr('type', 'button')
                    .attr('data-page', i)
                    .text(i);
                if (i === currentPage) {
                    $btn.addClass('active');
                }
                nextBtn.before($btn);
            }

            if (currentPage < totalPages - 2) {
                nextBtn.before($('<span>').addClass('supplier-pagination-ellipsis').text('...'));
            }

            var $last = $('<button>')
                .addClass('supplier-pagination-btn supplier-pagination-page')
                .attr('type', 'button')
                .attr('data-page', totalPages)
                .text(totalPages);
            if (currentPage === totalPages) $last.addClass('active');
            nextBtn.before($last);
        }
    }

    // Pagination button click handlers
    $(document).on('click', '.supplier-pagination-page', function() {
        var page = parseInt($(this).data('page')) - 1;
        var table = $('#supplier-table').DataTable();
        table.page(page).draw('page');
    });

    $(document).on('click', '.supplier-pagination-prev', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#supplier-table').DataTable();
            table.page('previous').draw('page');
        }
    });

    $(document).on('click', '.supplier-pagination-next', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#supplier-table').DataTable();
            table.page('next').draw('page');
        }
    });

    // Rows per page dropdown
    $(document).on('click', '.supplier-pagination-rows', function(e) {
        e.stopPropagation();
        
        $('.supplier-pagination-rows-dropdown').remove();
        
        var $dropdown = $('<div>').addClass('supplier-pagination-rows-dropdown');
        var options = [10, 25, 50, -1];
        var labels = ['10', '25', '50', 'All'];
        
        var table = $('#supplier-table').DataTable();
        var currentLength = table.page.len();
        
        options.forEach(function(opt, index) {
            var $option = $('<div>')
                .addClass('supplier-pagination-rows-option')
                .text(labels[index])
                .data('value', opt);
            if (opt === currentLength) {
                $option.addClass('active');
            }
            $dropdown.append($option);
        });

        var $rows = $(this);
        var offset = $rows.offset();
        var containerOffset = $('.supplier-pagination-container').offset();
        
        $dropdown.css({
            position: 'absolute',
            top: offset.top - containerOffset.top + $rows.outerHeight() + 4,
            right: containerOffset.left + $('.supplier-pagination-container').outerWidth() - offset.left - $rows.outerWidth(),
            zIndex: 1000
        });

        $('.supplier-pagination-container').append($dropdown);

        $dropdown.on('click', '.supplier-pagination-rows-option', function(e) {
            e.stopPropagation();
            var value = $(this).data('value');
            table.page.len(value).draw();
            $dropdown.remove();
        });

        setTimeout(function() {
            $(document).one('click', function() {
                $dropdown.remove();
            });
        }, 0);
    });

    if(all_permission.indexOf("suppliers-delete") == -1)
        $('.buttons-delete').addClass('d-none');

</script>
@endpush
