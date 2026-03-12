@extends('backend.layout.main') @section('content')

<x-success-message key="message" />
<x-error-message key="not_permitted" />

<!-- AJAX success/error banner (used by Add Purchase modal) -->
<div id="purchase-ajax-alert" class="alert" style="display:none; margin: 12px 20px 0;"></div>

<section style="padding:0;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">{{strtoupper(__('file.menu'))}}</a>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">{{strtoupper(__('file.Purchase List'))}}</span>
    </div>
    
    <div class="container-fluid">
        <!-- Purchase Page Header Container - Title Row -->
        <div class="purchase-page-header">
            <h1 class="purchase-page-title">{{ __('file.Purchase List') }}</h1>
            <div class="purchase-header-buttons">
                @if(in_array("purchases-add", $all_permission))
                    <button type="button" class="btn purchase-add-btn" data-toggle="modal" data-target="#add-purchase-modal">+ {{ __('file.Add Purchase') }}</button>
                    <button type="button" class="btn purchase-import-btn" data-toggle="modal" data-target="#import-purchase-modal">+ {{ __('file.Import Purchase') }}</button>
                @endif
            </div>
        </div>
        
        <!-- Purchase Navigation Container - Search/Filter Row -->
        <div class="purchase-nav-container">
            <!-- Left Group: Search and Filter -->
            <div class="purchase-nav-left">
                <!-- Search Input -->
                <div class="purchase-nav-search">
                    <span class="purchase-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="purchase-nav-search-input" placeholder="{{ __('file.Search by name or ID') }}">
                </div>
                
                <!-- Filter Button -->
                <div class="purchase-nav-dropdown purchase-filter-container">
                    <button class="purchase-nav-dropdown-btn purchase-nav-filter-btn" type="button" id="purchase-filter-btn">
                        <span class="purchase-nav-filter-icon">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 3.33333H14" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2 3.33333H9.33333" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.66669 7.99935H14" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2 7.99935H4" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12 12.6673H14" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2 12.6673H9.33333" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M11.6095 2.39052C12.1302 2.91122 12.1302 3.75544 11.6095 4.27614C11.0888 4.79684 10.2445 4.79684 9.72384 4.27614C9.20314 3.75545 9.20314 2.91122 9.72384 2.39052C10.2445 1.86983 11.0888 1.86983 11.6095 2.39052" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.27614 7.05654C6.79684 7.57724 6.79684 8.42146 6.27614 8.94216C5.75545 9.46286 4.91122 9.46286 4.39052 8.94216C3.86983 8.42146 3.86983 7.57724 4.39052 7.05654C4.91122 6.53584 5.75544 6.53584 6.27614 7.05654" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M11.6095 11.7245C12.1302 12.2452 12.1302 13.0894 11.6095 13.6101C11.0888 14.1308 10.2445 14.1308 9.72384 13.6101C9.20314 13.0894 9.20314 12.2452 9.72384 11.7245C10.2445 11.2038 11.0888 11.2038 11.6095 11.7245" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="purchase-nav-dropdown-text">{{ __('file.filter') }}</span>
                    </button>
                    
                    <!-- Filter Dropdown -->
                    <div class="purchase-filter-dropdown" id="purchase-filter-dropdown">
                        {!! Form::open(['route' => 'purchases.index', 'method' => 'get', 'id' => 'purchase-filter-form']) !!}
                        <!-- Filter by Date Section -->
                        <div class="purchase-filter-section">
                            <div class="purchase-filter-section-header">
                                <h4 class="purchase-filter-section-title">{{ __('file.Filter by Date') }}</h4>
                            </div>
                            <div class="purchase-filter-date-wrapper">
                                <div class="purchase-filter-date-display">
                                    <input type="text" class="purchase-filter-daterangepicker form-control" value="{{$starting_date}} To {{$ending_date}}" required />
                                    <input type="hidden" name="starting_date" value="{{$starting_date}}" />
                                    <input type="hidden" name="ending_date" value="{{$ending_date}}" />
                                    <span class="purchase-filter-date-icon">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6.25278 2.50195V5.00299" stroke="black" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M13.756 2.50195V5.00299" stroke="black" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M2.50122 7.92075H17.5075" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <rect x="2.50122" y="3.75195" width="15.0062" height="13.7557" rx="3" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Filter by Location Section -->
                        <div class="purchase-filter-section @if(\Auth::user()->role_id > 2){{'d-none'}}@endif">
                            <div class="purchase-filter-section-header">
                                <h4 class="purchase-filter-section-title">{{ __('file.Filter by Location') }}</h4>
                            </div>
                            <div class="purchase-filter-location-wrapper">
                                <div class="purchase-filter-location-badges" id="purchase-filter-location-badges">
                                    @if($warehouse_id == 0)
                                        <span class="purchase-filter-location-badge" data-value="0">
                                            <span class="purchase-filter-badge-text">{{__('db.All Warehouse')}}</span>
                                            <span class="purchase-filter-badge-close">×</span>
                                        </span>
                                    @else
                                        @foreach($lims_warehouse_list as $warehouse)
                                            @if($warehouse->id == $warehouse_id)
                                                <span class="purchase-filter-location-badge" data-value="{{$warehouse->id}}">
                                                    <span class="purchase-filter-badge-text">{{$warehouse->name}}</span>
                                                    <span class="purchase-filter-badge-close">×</span>
                                                </span>
                                            @endif
                                        @endforeach
                                    @endif
                                </div>
                                <select id="purchase-filter-warehouse-id" name="warehouse_id" class="selectpicker form-control purchase-filter-warehouse-select" data-live-search="true" data-live-search-style="begins" style="display: none;">
                                    <option value="0" @if($warehouse_id == 0) selected @endif>{{__('db.All Warehouse')}}</option>
                                    @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}" @if($warehouse->id == $warehouse_id) selected @endif>{{$warehouse->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <!-- Filter by Purchase Status Section -->
                        <div class="purchase-filter-section">
                            <div class="purchase-filter-section-header">
                                <h4 class="purchase-filter-section-title">Filter by Purchase Status</h4>
                            </div>
                            <div class="purchase-filter-status-wrapper">
                                <select id="purchase-filter-purchase-status" name="purchase_status" class="form-control purchase-filter-status-select">
                                    <option value="0" @if($purchase_status == 0) selected @endif>{{__('db.All')}}</option>
                                    <option value="1" @if($purchase_status == 1) selected @endif>{{__('db.Recieved')}}</option>
                                    <option value="2" @if($purchase_status == 2) selected @endif>{{__('db.Partial')}}</option>
                                    <option value="3" @if($purchase_status == 3) selected @endif>{{__('db.Pending')}}</option>
                                    <option value="4" @if($purchase_status == 4) selected @endif>{{__('db.Ordered')}}</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Filter by Payment Status Section -->
                        <div class="purchase-filter-section">
                            <div class="purchase-filter-section-header">
                                <h4 class="purchase-filter-section-title">Filter by Payment Status</h4>
                            </div>
                            <div class="purchase-filter-status-wrapper">
                                <select id="purchase-filter-payment-status" name="payment_status" class="form-control purchase-filter-status-select">
                                    <option value="0" @if($payment_status == 0) selected @endif>{{__('db.All')}}</option>
                                    <option value="1" @if($payment_status == 1) selected @endif>{{__('db.Due')}}</option>
                                    <option value="2" @if($payment_status == 2) selected @endif>{{__('db.Paid')}}</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Filter Submit Button -->
                        <div class="purchase-filter-section">
                            <button type="submit" class="purchase-filter-submit-btn">{{ __('file.Apply Filter') }}</button>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
            
            <!-- Right Group: Show Row and Export -->
            <div class="purchase-nav-right">
                <!-- Show Row Dropdown -->
                <div class="purchase-nav-dropdown purchase-show-row-container">
                    <button class="purchase-nav-dropdown-btn purchase-nav-dropdown-btn-show" type="button" id="purchase-show-row-btn">
                        <span class="purchase-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="purchase-nav-dropdown-text">{{ __('file.Show Row') }}</span>
                        <span class="purchase-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Show Row Dropdown Menu -->
                    <div class="purchase-show-row-dropdown" id="purchase-show-row-dropdown">
                        <div class="purchase-show-row-option" data-column="all">
                            <span class="purchase-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="purchase-show-row-text">{{ __('file.Show all') }}</span>
                        </div>
                        <div class="purchase-show-row-option" data-column="date">
                            <span class="purchase-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="purchase-show-row-text">Date</span>
                        </div>
                        <div class="purchase-show-row-option" data-column="reference">
                            <span class="purchase-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="purchase-show-row-text">Reference</span>
                        </div>
                        <div class="purchase-show-row-option" data-column="supplier">
                            <span class="purchase-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="purchase-show-row-text">Supplier</span>
                        </div>
                        <div class="purchase-show-row-option" data-column="purchase_status">
                            <span class="purchase-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="purchase-show-row-text">Purchase Status</span>
                        </div>
                        <div class="purchase-show-row-option" data-column="grand_total">
                            <span class="purchase-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="purchase-show-row-text">Grand Total</span>
                        </div>
                        <div class="purchase-show-row-option" data-column="returned">
                            <span class="purchase-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="purchase-show-row-text">Returned Amount</span>
                        </div>
                        <div class="purchase-show-row-option" data-column="paid">
                            <span class="purchase-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="purchase-show-row-text">Paid</span>
                        </div>
                        <div class="purchase-show-row-option" data-column="due">
                            <span class="purchase-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="purchase-show-row-text">Due</span>
                        </div>
                        <div class="purchase-show-row-option" data-column="payment_status">
                            <span class="purchase-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="purchase-show-row-text">Payment Status</span>
                        </div>
                        <div class="purchase-show-row-option" data-column="actions">
                            <span class="purchase-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="purchase-show-row-text">Actions</span>
                        </div>
                    </div>
                </div>
                
                <!-- Export/Print List Dropdown -->
                <div class="purchase-nav-dropdown purchase-export-container">
                    <button class="purchase-nav-dropdown-btn" type="button" id="purchase-export-btn">
                        <span class="purchase-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="purchase-nav-dropdown-text">{{ __('file.Export/Print List') }}</span>
                        <span class="purchase-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Export Dropdown Menu -->
                    <div class="purchase-export-dropdown" id="purchase-export-dropdown">
                        <div class="purchase-export-option" data-export="pdf">
                            <span class="purchase-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="purchase-export-text">Export as .PDF</span>
                        </div>
                        <div class="purchase-export-option" data-export="xlsx">
                            <span class="purchase-export-icon">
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
                            <span class="purchase-export-text">Export as .XLSX</span>
                        </div>
                        <div class="purchase-export-option" data-export="csv">
                            <span class="purchase-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                    <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                </svg>
                            </span>
                            <span class="purchase-export-text">Export as .CSV</span>
                        </div>
                        <div class="purchase-export-option" data-export="print">
                            <span class="purchase-export-icon">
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
                            <span class="purchase-export-text">Print Purchase List</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Purchase List Content -->
    <div class="purchase-content-section" id="purchase-list-content">
    
    <!-- Mobile Cards View -->
    <div class="purchase-cards-mobile" id="purchase-cards-mobile">
        <!-- Cards will be populated dynamically from DataTable -->
    </div>
    
    <!-- Mobile Pagination -->
    <div class="purchase-mobile-pagination" id="purchase-mobile-pagination">
        <div class="purchase-mobile-pagination-info"></div>
        <div class="purchase-mobile-pagination-buttons">
            <button type="button" class="purchase-mobile-pagination-btn purchase-mobile-prev" disabled>
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Previous
            </button>
            <button type="button" class="purchase-mobile-pagination-btn purchase-mobile-next">
                Next
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
        </div>
    </div>
    
    <div class="table-responsive">
        <table id="purchase-table" class="table purchase-list modern-table" style="width: 100%">
            <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>{{__('db.date')}}</th>
                    <th>{{__('db.reference')}}</th>
                    <th>{{__('db.Supplier')}}</th>
                    <th>{{__('db.Purchase Status')}}</th>
                    <th>Grand Total</th>
                    <th>{{__('db.Returned Amount')}}</th>
                    <th>{{__('db.Paid')}}</th>
                    <th>{{__('db.Due')}}</th>
                    <th>{{__('db.Payment Status')}}</th>
                    <th>{{ __('file.Added By') }}</th>
                    @foreach($custom_fields as $fieldName)
                    <th>{{$fieldName}}</th>
                    @endforeach
                    <th class="not-exported">{{__('db.action')}}</th>
                </tr>
            </thead>

            <tfoot class="tfoot active">
                <th></th>
                <th>{{__('db.Total')}}</th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                @foreach($custom_fields as $fieldName)
                <th></th>
                @endforeach
                <th></th>
            </tfoot>
        </table>
    </div>
    
    <!-- Pagination Container -->
    <div class="purchase-pagination-container">
        <!-- Left: Page Info -->
        <div class="purchase-pagination-left">
            <span class="purchase-pagination-info">Page 1 of 1</span>
        </div>
        
        <!-- Middle: Pagination Buttons -->
        <div class="purchase-pagination-middle">
            <button class="purchase-pagination-btn purchase-pagination-prev" type="button" disabled>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <!-- Page numbers will be dynamically generated -->
            <button class="purchase-pagination-btn purchase-pagination-next" type="button">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        
        <!-- Right: Rows Per Page -->
        <div class="purchase-pagination-right">
            <div class="purchase-pagination-rows">
                <span class="purchase-pagination-rows-text">10 data per row</span>
                <span class="purchase-pagination-rows-arrow">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
        </div>
    </div>
    </div>
</section>

<!-- Purchase Details Modal - Revamped UI -->
<div id="purchase-details-modal" class="purchase-details-modal-overlay" style="display: none;">
    <div class="purchase-details-modal-container">
        <div class="purchase-details-modal-content">
            <!-- Modal Header -->
            <div class="purchase-details-modal-header">
                <div class="purchase-details-modal-header-content">
                    <div class="purchase-details-modal-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 7L12 13L4 7" stroke="#2D71F8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <rect x="2" y="3" width="20" height="18" rx="4" stroke="#2D71F8" stroke-width="2"/>
                        </svg>
                    </div>
                    <div class="purchase-details-modal-title-section">
                        <h2 class="purchase-details-modal-title">{{__('db.Purchase Details')}}</h2>
                        <p class="purchase-details-modal-subtitle">{{$general_setting->site_title}}</p>
                    </div>
                </div>
                <div class="purchase-details-modal-actions">
                    <button type="button" class="purchase-details-print-btn" id="print-btn">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4.66667 10.6667H11.3333V8H4.66667V10.6667ZM12 5.33333H10.6667V4H5.33333V5.33333H4V6.66667H12V5.33333ZM11.3333 12H4.66667V14H11.3333V12ZM2.66667 2H13.3333C13.7015 2 14 2.29848 14 2.66667V13.3333C14 13.7015 13.7015 14 13.3333 14H11.3333V15.3333H4.66667V14H2.66667C2.29848 14 2 13.7015 2 13.3333V2.66667C2 2.29848 2.29848 2 2.66667 2Z" fill="currentColor"/>
                        </svg>
                        {{__('db.Print')}}
                    </button>
                    <button type="button" class="purchase-details-close-btn" id="close-btn">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15 5L5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            <path d="M5 5L15 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="purchase-details-modal-body">
                <!-- Purchase Info Cards -->
                <div class="purchase-details-info-grid" id="purchase-content">
                    <!-- Content will be populated by JavaScript -->
                </div>

                <!-- Products Section -->
                <div class="purchase-details-products-section">
                    <div class="purchase-details-section-header">
                        <h3 class="purchase-details-section-title">{{__('db.Product Details')}}</h3>
                        <div class="purchase-details-section-divider"></div>
                    </div>

                    <div class="purchase-details-products-table-container">
                        <table class="purchase-details-products-table">
                            <thead>
                                <tr>
                                    <th class="purchase-details-table-header">#</th>
                                    <th class="purchase-details-table-header">{{__('db.product')}}</th>
                                    <th class="purchase-details-table-header">{{__('db.Batch No')}}</th>
                                    <th class="purchase-details-table-header">Qty</th>
                                    <th class="purchase-details-table-header">{{__('db.Returned')}}</th>
                                    <th class="purchase-details-table-header">{{__('db.Unit Cost')}}</th>
                                    <th class="purchase-details-table-header">{{__('db.Tax')}}</th>
                                    <th class="purchase-details-table-header">{{__('db.Discount')}}</th>
                                    <th class="purchase-details-table-header">{{__('db.Subtotal')}}</th>
                                </tr>
                            </thead>
                            <tbody class="purchase-details-products-body">
                                <!-- Products will be populated by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Footer Summary -->
                <div class="purchase-details-footer" id="purchase-footer">
                    <!-- Footer content will be populated by JavaScript -->
                </div>
            </div>
        </div>
    </div>
</div>

<div id="view-payment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.All Payment')}}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                <table class="table table-hover payment-list">
                    <thead>
                        <tr>
                            <th>{{__('db.date')}}</th>
                            <th>{{__('db.Reference No')}}</th>
                            <th>{{__('db.Account')}}</th>
                            <th>{{__('db.Amount')}}</th>
                            <th>{{__('db.Paid By')}}</th>
                            <th>{{__('db.action')}}</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="add-payment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Add Payment')}}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                {!! Form::open(['route' => 'purchase.add-payment', 'method' => 'post', 'class' => 'payment-form' ]) !!}
                    <div class="row">
                        <input type="hidden" name="balance">
                        <div class="col-md-6">
                            <label>{{__('db.Recieved Amount')}} *</label>
                            <input type="text" name="paying_amount" class="form-control numkey"  step="any" required>
                        </div>
                        <div class="col-md-6">
                            <label>{{__('db.Paying Amount')}} *</label>
                            <input type="text" id="amount" name="amount" class="form-control"  step="any" required>
                        </div>
                        <div class="col-md-6 mt-1">
                            <label>{{__('db.Change')}} : </label>
                            <p class="change ml-2">{{number_format(0, $general_setting->decimal, '.', '')}}</p>
                        </div>
                        <div class="col-md-6 mt-1">
                            <label>{{__('db.Paid By')}}</label>
                            <select name="paid_by_id" class="form-control">
                                <option value="1">{{ __('db.Cash') }}</option>
                                <option value="3">{{ __('db.Credit Card') }}</option>
                                <option value="4">{{ __('db.Cheque') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group mt-2">
                        <div class="card-element" class="form-control">
                        </div>
                        <div class="card-errors" role="alert"></div>
                    </div>
                    <div id="cheque">
                        <div class="form-group">
                            <label>{{__('db.Cheque Number')}} *</label>
                            <input type="text" name="cheque_no" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label> {{__('db.Account')}}</label>
                        <select class="form-control selectpicker" name="account_id">
                        @foreach($lims_account_list as $account)
                            @if($account->is_default)
                            <option selected value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                            @else
                            <option value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                            @endif
                        @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>{{__('db.Payment Note')}}</label>
                        <textarea rows="3" class="form-control" name="payment_note"></textarea>
                    </div>

                    <input type="hidden" name="purchase_id">

                    <button type="submit" class="btn btn-primary">{{__('db.submit')}}</button>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>

<div id="edit-payment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Update Payment')}}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                {!! Form::open(['route' => 'purchase.update-payment', 'method' => 'post', 'class' => 'payment-form' ]) !!}
                    <div class="row">
                        <div class="col-md-6">
                            <label>{{__('db.Recieved Amount')}} *</label>
                            <input type="text" name="edit_paying_amount" class="form-control numkey"  step="any" required>
                        </div>
                        <div class="col-md-6">
                            <label>{{__('db.Paying Amount')}} *</label>
                            <input type="text" name="edit_amount" class="form-control"  step="any" required>
                        </div>
                        <div class="col-md-6 mt-1">
                            <label>{{__('db.Change')}} : </label>
                            <p class="change ml-2">{{number_format(0, $general_setting->decimal, '.', '')}}</p>
                        </div>
                        <div class="col-md-6 mt-1">
                            <label>{{__('db.Paid By')}}</label>
                            <select name="edit_paid_by_id" class="form-control selectpicker">
                                <option value="1">{{ __('db.Cash') }}</option>
                                <option value="3">{{ __('db.Credit Card') }}</option>
                                <option value="4">{{ __('db.Cheque') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group mt-2">
                        <div class="card-element" class="form-control">
                        </div>
                        <div class="card-errors" role="alert"></div>
                    </div>
                    <div id="edit-cheque">
                        <div class="form-group">
                            <label>{{__('db.Cheque Number')}} *</label>
                            <input type="text" name="edit_cheque_no" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label> {{__('db.Account')}}</label>
                        <select class="form-control selectpicker" name="account_id">
                        @foreach($lims_account_list as $account)
                            <option value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                        @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>{{__('db.Payment Note')}}</label>
                        <textarea rows="3" class="form-control" name="edit_payment_note"></textarea>
                    </div>

                    <input type="hidden" name="payment_id">

                    <button type="submit" class="btn btn-primary">{{__('db.update')}}</button>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>

<!-- Add Purchase Modal -->
<div id="add-purchase-modal" tabindex="-1" role="dialog" aria-labelledby="addPurchaseModalLabel" aria-hidden="true" class="modal fade text-left">
    <div class="add-purchase-modal-backdrop"></div>
    <div class="add-purchase-modal-container">
        <div class="add-purchase-modal-content">
            <!-- Modal Header -->
            <div class="add-purchase-modal-header">
                <h5 class="add-purchase-modal-title">Add New Purchase</h5>
                <button type="button" class="add-purchase-modal-close" data-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <!-- Steps Banner -->
            <div class="add-purchase-steps-banner">
                <div class="add-purchase-step-item active">
                    <span class="add-purchase-step-number">1</span>
                    <span class="add-purchase-step-text">Purchase Details</span>
                </div>
                <div class="add-purchase-step-item">
                    <span class="add-purchase-step-number">2</span>
                    <span class="add-purchase-step-text">Add Products</span>
                </div>
                <div class="add-purchase-step-item">
                    <span class="add-purchase-step-number">3</span>
                    <span class="add-purchase-step-text">Finalize Order</span>
                </div>
            </div>
            
            <!-- Step 1: Purchase Details -->
            <div class="add-purchase-step-content" id="purchase-step-1">
                <form class="add-purchase-form" id="add-purchase-form">
                    @csrf
                    <div class="add-purchase-form-group">
                        <label class="add-purchase-label">{{__('db.date')}} *</label>
                        <input type="text" name="created_at" class="add-purchase-input date purchase-date-picker" placeholder="{{__('db.Choose date')}}" required/>
                    </div>
                    
                    <div class="add-purchase-form-group">
                        <label class="add-purchase-label">{{__('db.Reference No')}}</label>
                        <input type="text" name="reference_no" class="add-purchase-input" placeholder="Leave empty for auto-generate"/>
                    </div>
                    
                    <div class="add-purchase-form-group">
                        <label class="add-purchase-label">{{__('db.Warehouse')}} *</label>
                        <select name="warehouse_id" class="add-purchase-select selectpicker" data-live-search="true" title="Select warehouse..." required>
                            @foreach($lims_warehouse_list as $warehouse)
                            <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="add-purchase-form-group">
                        <label class="add-purchase-label">{{__('db.Supplier')}}</label>
                        <select name="supplier_id" class="add-purchase-select selectpicker" data-live-search="true" title="Select supplier...">
                            @foreach($lims_supplier_list as $supplier)
                            <option value="{{$supplier->id}}">{{$supplier->name .' ('. $supplier->company_name .')'}}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="add-purchase-form-group">
                        <label class="add-purchase-label">{{__('db.Purchase Status')}} *</label>
                        <select name="status" class="add-purchase-select" required>
                            <option value="1">{{__('db.Recieved')}}</option>
                            <option value="2">{{__('db.Partial')}}</option>
                            <option value="3">{{__('db.Pending')}}</option>
                            <option value="4">{{__('db.Ordered')}}</option>
                        </select>
                    </div>
                    
                    <div class="add-purchase-form-row">
                        <div class="add-purchase-form-group add-purchase-form-half">
                            <label class="add-purchase-label">{{__('db.Currency')}} *</label>
                            <select name="currency_id" id="modal-currency-id" class="add-purchase-select selectpicker">
                                @foreach($currency_list as $currency_data)
                                <option value="{{$currency_data->id}}" data-rate="{{$currency_data->exchange_rate}}" @if($currency_data->exchange_rate == 1){{'selected'}}@endif>{{$currency_data->code}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="add-purchase-form-group add-purchase-form-half">
                            <label class="add-purchase-label">{{__('db.Exchange Rate')}} *</label>
                            <input type="text" id="modal-exchange-rate" name="exchange_rate" class="add-purchase-input" value="1" required>
                        </div>
                    </div>
                    
                    <div class="add-purchase-form-group">
                        <label class="add-purchase-label">{{__('db.Attach Document')}}</label>
                        <input type="file" name="document" class="add-purchase-input add-purchase-file-input">
                        <small class="add-purchase-hint">Only jpg, jpeg, png, gif, pdf, csv, docx, xlsx and txt file is supported</small>
                    </div>
                    
                    @foreach($modal_custom_fields as $field)
                        @if(!$field->is_admin || \Auth::user()->role_id == 1)
                        <div class="add-purchase-form-group">
                            <label class="add-purchase-label">{{$field->name}}</label>
                            @if($field->type == 'text')
                                <input type="text" name="{{str_replace(' ', '_', strtolower($field->name))}}" value="{{$field->default_value}}" class="add-purchase-input" @if($field->is_required){{'required'}}@endif>
                            @elseif($field->type == 'number')
                                <input type="number" name="{{str_replace(' ', '_', strtolower($field->name))}}" value="{{$field->default_value}}" class="add-purchase-input" @if($field->is_required){{'required'}}@endif>
                            @elseif($field->type == 'textarea')
                                <textarea rows="3" name="{{str_replace(' ', '_', strtolower($field->name))}}" class="add-purchase-textarea" @if($field->is_required){{'required'}}@endif>{{$field->default_value}}</textarea>
                            @elseif($field->type == 'select')
                                <?php $option_values = explode(",", $field->option_value); ?>
                                <select class="add-purchase-select" name="{{str_replace(' ', '_', strtolower($field->name))}}" @if($field->is_required){{'required'}}@endif>
                                    @foreach($option_values as $value)
                                        <option value="{{$value}}" @if($value == $field->default_value){{'selected'}}@endif>{{$value}}</option>
                                    @endforeach
                                </select>
                            @elseif($field->type == 'date_picker')
                                <input type="text" name="{{str_replace(' ', '_', strtolower($field->name))}}" value="{{$field->default_value}}" class="add-purchase-input date" @if($field->is_required){{'required'}}@endif>
                            @endif
                        </div>
                        @endif
                    @endforeach
                </form>
            </div>
            
            <!-- Step 2: Add Products -->
            <div class="add-purchase-step-content" id="purchase-step-2" style="display: none;">
                <form class="add-purchase-form">
                    <div class="add-purchase-form-group">
                        <label class="add-purchase-label">{{__('db.Select Product')}}</label>
                        <div class="add-purchase-search-wrapper">
                            <span class="add-purchase-search-icon">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7.33333 12.6667C10.2789 12.6667 12.6667 10.2789 12.6667 7.33333C12.6667 4.38781 10.2789 2 7.33333 2C4.38781 2 2 4.38781 2 7.33333C2 10.2789 4.38781 12.6667 7.33333 12.6667Z" stroke="#6B7280" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M14 14L11 11" stroke="#6B7280" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <input type="text" id="modal-product-search" class="add-purchase-input add-purchase-search-input" placeholder="{{__('db.Please type product code and select')}}">
                        </div>
                    </div>
                    
                    <div class="add-purchase-products-table-wrapper">
                        <table class="add-purchase-products-table" id="modal-order-table">
                            <thead>
                                <tr>
                                    <th>{{__('db.name')}}</th>
                                    <th>{{__('db.Quantity')}}</th>
                                    <th class="modal-recieved-col d-none">{{__('db.Recieved')}}</th>
                                    <th>{{__('db.Batch No')}}</th>
                                    <th>{{__('db.Expired Date')}}</th>
                                    <th>{{__('db.Net Unit Cost')}}</th>
                                    <th>{{__('db.Subtotal')}}</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="modal-order-body">
                                <!-- Products will be added dynamically -->
                            </tbody>
                            <tfoot>
                                <tr class="add-purchase-totals-row">
                                    <td><strong>{{__('db.Total')}}</strong></td>
                                    <td id="modal-total-qty">0</td>
                                    <td class="modal-recieved-col d-none"></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td id="modal-total-amount">0.00</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="add-purchase-empty-products" id="modal-empty-products">
                        <div class="add-purchase-empty-icon">
                            <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M40 14L24 4L8 14V34L24 44L40 34V14Z" stroke="#D1D5DB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M24 22V44" stroke="#D1D5DB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M40 14L24 24L8 14" stroke="#D1D5DB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <p class="add-purchase-empty-text">No products added yet. Use the search above to add products.</p>
                    </div>
                </form>
            </div>
            
            <!-- Step 3: Finalize Order -->
            <div class="add-purchase-step-content" id="purchase-step-3" style="display: none;">
                <form class="add-purchase-form">
                    <div class="add-purchase-summary-card">
                        <h6 class="add-purchase-summary-title">Order Summary</h6>
                        <div class="add-purchase-summary-row">
                            <span>Items</span>
                            <span id="modal-summary-items">0 (0)</span>
                        </div>
                        <div class="add-purchase-summary-row">
                            <span>{{__('db.Total')}}</span>
                            <span id="modal-summary-subtotal">0.00</span>
                        </div>
                    </div>
                    
                    <div class="add-purchase-form-group">
                        <label class="add-purchase-label">{{__('db.Order Tax')}}</label>
                        <select name="order_tax_rate" class="add-purchase-select" id="modal-order-tax-rate">
                            <option value="0">{{__('db.No Tax')}}</option>
                            @foreach($lims_tax_list as $tax)
                            <option value="{{$tax->rate}}">{{$tax->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="add-purchase-form-group">
                        <label class="add-purchase-label">{{__('db.Discount')}}</label>
                        <input type="number" name="order_discount" id="modal-order-discount" class="add-purchase-input" step="any" value="0" placeholder="0.00">
                    </div>
                    
                    <div class="add-purchase-form-group">
                        <label class="add-purchase-label">{{__('db.Shipping Cost')}}</label>
                        <input type="number" name="shipping_cost" id="modal-shipping-cost" class="add-purchase-input" step="any" value="0" placeholder="0.00">
                    </div>
                    
                    <div class="add-purchase-summary-card add-purchase-grand-total-card">
                        <div class="add-purchase-summary-row">
                            <span>{{__('db.Order Tax')}}</span>
                            <span id="modal-summary-tax">0.00</span>
                        </div>
                        <div class="add-purchase-summary-row">
                            <span>{{__('db.Discount')}}</span>
                            <span id="modal-summary-discount">0.00</span>
                        </div>
                        <div class="add-purchase-summary-row">
                            <span>{{__('db.Shipping Cost')}}</span>
                            <span id="modal-summary-shipping">0.00</span>
                        </div>
                        <div class="add-purchase-summary-row add-purchase-grand-total">
                            <span>{{__('db.grand total')}}</span>
                            <span id="modal-summary-grand-total">0.00</span>
                        </div>
                    </div>
                    
                    <div class="add-purchase-form-group">
                        <label class="add-purchase-label">{{__('db.Note')}}</label>
                        <textarea name="note" rows="3" class="add-purchase-textarea" placeholder="Add any notes about this purchase..."></textarea>
                    </div>
                    
                    <!-- Hidden fields for form submission -->
                    <input type="hidden" name="total_qty" id="modal-hidden-total-qty">
                    <input type="hidden" name="total_discount" id="modal-hidden-total-discount">
                    <input type="hidden" name="total_tax" id="modal-hidden-total-tax">
                    <input type="hidden" name="total_cost" id="modal-hidden-total-cost">
                    <input type="hidden" name="item" id="modal-hidden-item">
                    <input type="hidden" name="order_tax" id="modal-hidden-order-tax">
                    <input type="hidden" name="grand_total" id="modal-hidden-grand-total">
                    <input type="hidden" name="paid_amount" value="0">
                    <input type="hidden" name="payment_status" value="1">
                </form>
            </div>
            
            <!-- Modal Footer -->
            <div class="add-purchase-modal-footer">
                <button type="button" class="add-purchase-back-btn" id="add-purchase-back-btn" style="display: none;">Back</button>
                <button type="button" class="add-purchase-continue-btn" id="add-purchase-continue-btn">Continue</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Purchase Modal -->
<div id="edit-purchase-modal" class="edit-purchase-modal-overlay" style="display: none;">
    <div class="edit-purchase-modal-container">
        <div class="edit-purchase-modal-content">
            <!-- Modal Header -->
            <div class="edit-purchase-modal-header">
                <h5 class="edit-purchase-modal-title">Edit Purchase</h5>
                <button type="button" class="edit-purchase-modal-close" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <!-- Modal Body -->
            <div class="edit-purchase-modal-body" style="position: relative;">
                <div class="edit-purchase-loading-overlay" style="display: none; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.9); z-index: 10; display: flex; align-items: center; justify-content: center;">
                    <div style="text-align: center;">
                        <div class="spinner-border" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p style="margin-top: 10px;">Loading purchase data...</p>
                    </div>
                </div>
                
                {!! Form::open(['route' => ['purchases.update', ':id'], 'method' => 'put', 'files' => true, 'id' => 'edit-purchase-form']) !!}
                @csrf
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.date')}} *</label>
                    <input type="text" name="created_at" class="add-purchase-input date edit-purchase-date-picker" placeholder="{{__('db.Choose date')}}" required/>
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Reference No')}}</label>
                    <input type="text" name="reference_no" class="add-purchase-input" readonly style="background: #f3f4f6;"/>
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Warehouse')}} *</label>
                    <select name="warehouse_id" class="add-purchase-select selectpicker" data-live-search="true" title="Select warehouse..." required>
                        @foreach($lims_warehouse_list as $warehouse)
                        <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Supplier')}}</label>
                    <select name="supplier_id" class="add-purchase-select selectpicker" data-live-search="true" title="Select supplier...">
                        @foreach($lims_supplier_list as $supplier)
                        <option value="{{$supplier->id}}">{{$supplier->name .' ('. $supplier->company_name .')'}}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Purchase Status')}} *</label>
                    <select name="status" class="add-purchase-select" required>
                        <option value="1">{{__('db.Recieved')}}</option>
                        <option value="2">{{__('db.Partial')}}</option>
                        <option value="3">{{__('db.Pending')}}</option>
                        <option value="4">{{__('db.Ordered')}}</option>
                    </select>
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Attach Document')}}</label>
                    <input type="file" name="document" class="add-purchase-input add-purchase-file-input">
                    <small class="add-purchase-hint">Only jpg, jpeg, png, gif, pdf, csv, docx, xlsx and txt file is supported</small>
                    <div class="edit-purchase-document-preview" style="margin-top: 8px;"></div>
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Select Product')}}</label>
                    <div class="add-purchase-search-wrapper">
                        <span class="add-purchase-search-icon">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.33333 12.6667C10.2789 12.6667 12.6667 10.2789 12.6667 7.33333C12.6667 4.38781 10.2789 2 7.33333 2C4.38781 2 2 4.38781 2 7.33333C2 10.2789 4.38781 12.6667 7.33333 12.6667Z" stroke="#6B7280" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14 14L11 11" stroke="#6B7280" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <input type="text" id="edit-product-search" class="add-purchase-input add-purchase-search-input" placeholder="{{__('db.Please type product code and select')}}">
                    </div>
                </div>
                
                <div class="add-purchase-products-table-wrapper">
                    <table class="add-purchase-products-table" id="edit-order-table">
                        <thead>
                            <tr>
                                <th>{{__('db.name')}}</th>
                                <th>{{__('db.Quantity')}}</th>
                                <th class="edit-recieved-col d-none">{{__('db.Recieved')}}</th>
                                <th>{{__('db.Batch No')}}</th>
                                <th>{{__('db.Expired Date')}}</th>
                                <th>{{__('db.Net Unit Cost')}}</th>
                                <th>{{__('db.Subtotal')}}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="edit-order-body">
                            <!-- Products will be populated dynamically -->
                        </tbody>
                        <tfoot>
                            <tr class="add-purchase-totals-row">
                                <td><strong>{{__('db.Total')}}</strong></td>
                                <td id="edit-total-qty">0</td>
                                <td class="edit-recieved-col d-none"></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td id="edit-total-amount">0.00</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Order Tax')}}</label>
                    <select name="order_tax_rate" class="add-purchase-select" id="edit-order-tax-rate">
                        <option value="0">{{__('db.No Tax')}}</option>
                        @foreach($lims_tax_list as $tax)
                        <option value="{{$tax->rate}}">{{$tax->name}}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Discount')}}</label>
                    <input type="number" name="order_discount" id="edit-order-discount" class="add-purchase-input" step="any" value="0" placeholder="0.00">
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Shipping Cost')}}</label>
                    <input type="number" name="shipping_cost" id="edit-shipping-cost" class="add-purchase-input" step="any" value="0" placeholder="0.00">
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Note')}}</label>
                    <textarea name="note" rows="3" class="add-purchase-textarea" placeholder="Add any notes about this purchase..."></textarea>
                </div>
                
                <!-- Hidden fields for form submission -->
                <input type="hidden" name="total_qty" id="edit-hidden-total-qty">
                <input type="hidden" name="total_discount" id="edit-hidden-total-discount">
                <input type="hidden" name="total_tax" id="edit-hidden-total-tax">
                <input type="hidden" name="total_cost" id="edit-hidden-total-cost">
                <input type="hidden" name="item" id="edit-hidden-item">
                <input type="hidden" name="order_tax" id="edit-hidden-order-tax">
                <input type="hidden" name="grand_total" id="edit-hidden-grand-total">
                {!! Form::close() !!}
            </div>
            
            <!-- Modal Footer -->
            <div class="edit-purchase-modal-footer">
                <button type="button" class="add-purchase-back-btn edit-purchase-cancel-btn">Cancel</button>
                <button type="button" class="add-purchase-continue-btn" id="edit-purchase-submit-btn">Update Purchase</button>
            </div>
        </div>
    </div>
</div>

<!-- Import Purchase Modal -->
<div id="import-purchase-modal" class="import-purchase-modal-overlay" style="display: none;">
    <div class="import-purchase-modal-container">
        <div class="import-purchase-modal-content">
            <!-- Modal Header -->
            <div class="import-purchase-modal-header">
                <h5 class="import-purchase-modal-title">{{__('db.Import Purchase')}}</h5>
                <button type="button" class="import-purchase-modal-close" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <!-- Modal Body -->
            <div class="import-purchase-modal-body">
                <p class="italic" style="margin-bottom: 20px;"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
                {!! Form::open(['route' => 'purchase.import', 'method' => 'post', 'files' => true, 'id' => 'import-purchase-form']) !!}
                @csrf
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Warehouse')}} *</label>
                    <select required name="warehouse_id" class="add-purchase-select selectpicker" data-live-search="true" data-live-search-style="begins" title="Select warehouse...">
                        @foreach($lims_warehouse_list as $warehouse)
                        <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Supplier')}}</label>
                    <select name="supplier_id" class="add-purchase-select selectpicker" data-live-search="true" data-live-search-style="begins" title="Select supplier...">
                        @foreach($lims_supplier_list as $supplier)
                        <option value="{{$supplier->id}}">{{$supplier->name .' ('. $supplier->company_name .')'}}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Purchase Status')}}</label>
                    <select name="status" class="add-purchase-select">
                        <option value="1">{{__('db.Recieved')}}</option>
                        <option value="3">{{__('db.Pending')}}</option>
                        <option value="4">{{__('db.Ordered')}}</option>
                    </select>
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Attach Document')}}</label>
                    <input type="file" name="document" class="add-purchase-input add-purchase-file-input">
                    <small class="add-purchase-hint">Only jpg, jpeg, png, gif, pdf, csv, docx, xlsx and txt file is supported</small>
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Upload CSV File')}} *</label>
                    <input type="file" name="file" class="add-purchase-input add-purchase-file-input" required />
                    <small class="add-purchase-hint">{{__('db.The correct column order is')}} (product_code, quantity, purchase_unit_code, cost, discount_per_unit, tax_name) {{__('db.and you must follow this')}}. {{__('db.All columns are required')}}</small>
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Sample File')}}</label>
                    <a href="{{url('sample_file/sample_purchase_products.csv')}}" class="btn purchase-import-btn" target="_blank" style="width: 100%;">
                        <i class="dripicons-download"></i> {{__('db.Download Sample File')}}
                    </a>
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Order Tax')}}</label>
                    <select name="order_tax_rate" class="add-purchase-select">
                        <option value="0">{{__('db.No Tax')}}</option>
                        @foreach($lims_tax_list as $tax)
                        <option value="{{$tax->rate}}">{{$tax->name}}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Discount')}}</label>
                    <input type="number" name="order_discount" class="add-purchase-input" step="any" placeholder="0.00">
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Shipping Cost')}}</label>
                    <input type="number" name="shipping_cost" class="add-purchase-input" step="any" placeholder="0.00">
                </div>
                
                <div class="add-purchase-form-group">
                    <label class="add-purchase-label">{{__('db.Note')}}</label>
                    <textarea name="note" rows="3" class="add-purchase-textarea" placeholder="Add any notes about this purchase..."></textarea>
                </div>
                
                <!-- Hidden fields -->
                <input type="hidden" name="total_qty" value="0" />
                <input type="hidden" name="total_discount" value="0"/>
                <input type="hidden" name="total_tax" value="0" />
                <input type="hidden" name="total_cost" value="0" />
                <input type="hidden" name="item" value="0" />
                <input type="hidden" name="order_tax" value="0" />
                <input type="hidden" name="grand_total" value="0" />
                <input type="hidden" name="paid_amount" value="{{number_format(0, $general_setting->decimal, '.', '')}}" />
                <input type="hidden" name="payment_status" value="1" />
                
                {!! Form::close() !!}
            </div>
            
            <!-- Modal Footer -->
            <div class="import-purchase-modal-footer">
                <button type="button" class="add-purchase-back-btn import-purchase-cancel-btn">{{ __('file.Cancel') }}</button>
                <button type="submit" form="import-purchase-form" class="add-purchase-continue-btn">{{ __('file.Import Purchase') }}</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script type="text/javascript">
    // Initialize page loading system
    $(document).ready(function() {
        // Register required components for this page
        if (typeof PageLoader !== 'undefined') {
            PageLoader.requireComponents(['purchase-table']);
            PageLoader.pageReady();
        } else {
            // Fallback: show content immediately if PageLoader is not available
            $('#content').show();
        }
    });
</script>
<script type="text/javascript">

    // Mobile Card Toggle Function
    function togglePurchaseCard(headerElement) {
        const card = headerElement.closest('.purchase-card-mobile');
        const isExpanded = card.classList.contains('expanded');

        if (isExpanded) {
            card.classList.remove('expanded');
            headerElement.classList.remove('expanded');
        } else {
            card.classList.add('expanded');
            headerElement.classList.add('expanded');
        }
    }

    // Populate Mobile Cards from DataTable data
    function populatePurchaseMobileCards(data) {
        console.log('[Purchase Mobile Cards] populatePurchaseMobileCards called');
        console.log('[Purchase Mobile Cards] Data type:', typeof data);
        console.log('[Purchase Mobile Cards] Data length:', data ? data.length : 'N/A');
        console.log('[Purchase Mobile Cards] Full data:', JSON.stringify(data, null, 2));
        
        var container = $('#purchase-cards-mobile');
        container.empty();
        
        if (!data || data.length === 0) {
            console.log('[Purchase Mobile Cards] No data found');
            container.html('<div style="padding: 20px; text-align: center; color: #6A7282;">No purchases found</div>');
            return;
        }
        
        console.log('[Purchase Mobile Cards] Processing', data.length, 'rows');
        
        $.each(data, function(index, row) {
            console.log('[Purchase Mobile Cards] Row', index, ':', row);
            console.log('[Purchase Mobile Cards] Row keys:', Object.keys(row));
            console.log('[Purchase Mobile Cards] row.purchase:', row.purchase);
            console.log('[Purchase Mobile Cards] row.purchase type:', typeof row.purchase);
            console.log('[Purchase Mobile Cards] row.purchase isArray:', Array.isArray(row.purchase));
            
            // Parse purchase data - backend returns: array( '[ "date", "ref", "status", "id", ...]' )
            // When JSON encoded, this becomes: ["[ \"date\", \"ref\", ...]"]
            // DataTables might parse it automatically, or we need to parse the string
            var purchaseRaw = row.purchase || [];
            var purchase = [];
            var purchaseId = '';
            
            if (purchaseRaw && purchaseRaw.length > 0) {
                // Check if first element is a string (needs parsing) or already parsed array
                if (typeof purchaseRaw[0] === 'string') {
                    // Array with string element - parse the JSON string
                    try {
                        var purchaseString = purchaseRaw[0];
                        console.log('[Purchase Mobile Cards] Parsing purchase string:', purchaseString.substring(0, 100) + '...');
                        purchase = JSON.parse(purchaseString);
                        console.log('[Purchase Mobile Cards] Successfully parsed purchase array, length:', purchase.length);
                    } catch (e) {
                        console.error('[Purchase Mobile Cards] Failed to parse purchase string:', purchaseString, e);
                        purchase = [];
                    }
                } else if (Array.isArray(purchaseRaw[0])) {
                    // Already parsed nested array (shouldn't happen but handle it)
                    purchase = purchaseRaw[0];
                } else {
                    // Already an array of values (DataTables parsed it)
                    purchase = purchaseRaw;
                }
                
                // Get purchase ID from index 3 (as per purchaseDetails function and backend structure)
                // Backend structure: [date, reference_no, purchase_status, id, ...]
                purchaseId = purchase[3] || '';
                console.log('[Purchase Mobile Cards] Purchase ID (index 3):', purchaseId);
                console.log('[Purchase Mobile Cards] Purchase array sample:', purchase.slice(0, 5));
            } else {
                console.warn('[Purchase Mobile Cards] No purchase data found in row');
            }
            
            // Extract data from row, handling HTML content
            var reference = row.reference_no || '';
            var date = row.date || '';
            var supplier = row.supplier || '';
            
            console.log('[Purchase Mobile Cards] Extracted fields:', {
                reference: reference,
                date: date,
                supplier: supplier,
                purchaseStatus: row.purchase_status,
                paymentStatus: row.payment_status,
                grandTotal: row.grand_total,
                returnedAmount: row.returned_amount,
                paidAmount: row.paid_amount,
                due: row.due
            });
            
            // Extract text from HTML if needed
            var purchaseStatus = row.purchase_status || '';
            if (purchaseStatus && purchaseStatus.indexOf('<') !== -1) {
                var tempDiv = $('<div>').html(purchaseStatus);
                purchaseStatus = tempDiv.text().trim() || purchaseStatus;
            }
            
            var paymentStatus = row.payment_status || '';
            if (paymentStatus && paymentStatus.indexOf('<') !== -1) {
                var tempDiv2 = $('<div>').html(paymentStatus);
                paymentStatus = tempDiv2.text().trim() || paymentStatus;
            }
            
            var grandTotal = row.grand_total || '';
            var returnedAmount = row.returned_amount || '';
            var paidAmount = row.paid_amount || '';
            var due = row.due || '';
            
            var cardHtml = '<div class="purchase-card-mobile" data-purchase-id="' + purchaseId + '">';
            cardHtml += '<div class="purchase-card-header" onclick="togglePurchaseCard(this)">';
            cardHtml += '<div class="purchase-card-icon">';
            cardHtml += '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">';
            cardHtml += '<path d="M16.6667 5.83333H3.33333C2.8731 5.83333 2.5 6.20643 2.5 6.66667V15C2.5 15.4602 2.8731 15.8333 3.33333 15.8333H16.6667C17.1269 15.8333 17.5 15.4602 17.5 15V6.66667C17.5 6.20643 17.1269 5.83333 16.6667 5.83333Z" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
            cardHtml += '<path d="M13.3333 5.83333V4.16667C13.3333 3.24619 12.5871 2.5 11.6667 2.5H8.33333C7.41286 2.5 6.66667 3.24619 6.66667 4.16667V5.83333" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
            cardHtml += '</svg>';
            cardHtml += '</div>';
            cardHtml += '<span class="purchase-card-reference">' + reference + '</span>';
            cardHtml += '<div class="purchase-card-arrow">';
            cardHtml += '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">';
            cardHtml += '<path d="M6 9L12 15L18 9" stroke="#6A7282" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>';
            cardHtml += '</svg>';
            cardHtml += '</div>';
            cardHtml += '</div>';
            cardHtml += '<div class="purchase-card-content">';
            cardHtml += '<div class="purchase-card-data-row"><span class="purchase-card-label">{{__("db.date")}}</span><span class="purchase-card-data">' + date + '</span></div>';
            cardHtml += '<div class="purchase-card-data-row"><span class="purchase-card-label">{{__("db.supplier")}}</span><span class="purchase-card-data">' + supplier + '</span></div>';
            cardHtml += '<div class="purchase-card-data-row"><span class="purchase-card-label">{{__("db.Purchase Status")}}</span><span class="purchase-card-data">' + purchaseStatus + '</span></div>';
            cardHtml += '<div class="purchase-card-data-row"><span class="purchase-card-label">{{__("db.Payment Status")}}</span><span class="purchase-card-data">' + paymentStatus + '</span></div>';
            cardHtml += '<div class="purchase-card-data-row"><span class="purchase-card-label">{{__("db.grand total")}}</span><span class="purchase-card-data">' + grandTotal + '</span></div>';
            cardHtml += '<div class="purchase-card-data-row"><span class="purchase-card-label">{{__("db.Returned Amount")}}</span><span class="purchase-card-data">' + returnedAmount + '</span></div>';
            cardHtml += '<div class="purchase-card-data-row"><span class="purchase-card-label">{{__("db.Paid")}}</span><span class="purchase-card-data">' + paidAmount + '</span></div>';
            cardHtml += '<div class="purchase-card-data-row"><span class="purchase-card-label">{{__("db.Due")}}</span><span class="purchase-card-data">' + due + '</span></div>';
            cardHtml += '<div class="purchase-card-actions-row">';
            
            // Build purchase array for purchaseDetails function
            // purchaseDetails expects an array, so we need to pass it correctly
            var purchaseArrayStr = '';
            if (purchase && purchase.length > 0) {
                // Map each element, ensuring strings are properly quoted
                purchaseArrayStr = purchase.map(function(p) {
                    if (typeof p === 'string') {
                        // Remove surrounding quotes if already quoted, then re-quote properly
                        var cleaned = p.replace(/^["']|["']$/g, '');
                        return JSON.stringify(cleaned);
                    }
                    return JSON.stringify(p);
                }).join(',');
            } else {
                console.warn('[Purchase Mobile Cards] Purchase array is empty, cannot create view button');
            }
            
            cardHtml += '<button type="button" class="purchase-card-action-btn purchase-card-view-btn" onclick="purchaseDetails([' + purchaseArrayStr + '])">';
            cardHtml += '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 3.33334C4.66667 3.33334 2 8 2 8C2 8 4.66667 12.6667 8 12.6667C11.3333 12.6667 14 8 14 8C14 8 11.3333 3.33334 8 3.33334Z" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M8 10C9.10457 10 10 9.10457 10 8C10 6.89543 9.10457 6 8 6C6.89543 6 6 6.89543 6 8C6 9.10457 6.89543 10 8 10Z" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
            cardHtml += '{{__("db.View")}}';
            cardHtml += '</button>';
            cardHtml += '</div>';
            cardHtml += '</div>';
            cardHtml += '</div>';
            
            container.append(cardHtml);
        });
    }

    // Update Mobile Pagination
    function updateMobilePagination(table) {
        var info = table.page.info();
        var currentPage = info.page + 1;
        var totalPages = info.pages;
        
        $('.purchase-mobile-pagination-info').text('Page ' + currentPage + ' of ' + totalPages);
        $('.purchase-mobile-prev').prop('disabled', currentPage <= 1);
        $('.purchase-mobile-next').prop('disabled', currentPage >= totalPages);
    }

    // Mobile Pagination Handlers
    $(document).on('click', '.purchase-mobile-prev', function() {
        if (!$(this).prop('disabled')) {
            $('#purchase-table').DataTable().page('previous').draw(false);
    }
    });

    $(document).on('click', '.purchase-mobile-next', function() {
        if (!$(this).prop('disabled')) {
            $('#purchase-table').DataTable().page('next').draw(false);
        }
    });

    // Handle window resize to repopulate mobile cards
    var resizeTimeout;
    $(window).on('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            var table = $('#purchase-table').DataTable();
            if (window.innerWidth <= 767) {
                var data = table.rows({ page: 'current' }).data().toArray();
                populatePurchaseMobileCards(data);
                updateMobilePagination(table);
            }
        }, 250);
    });

    // Initialize date range picker in filter dropdown
    $(".purchase-filter-daterangepicker").daterangepicker({
      callback: function(startDate, endDate, period){
        var starting_date = startDate.format('YYYY-MM-DD');
        var ending_date = endDate.format('YYYY-MM-DD');
        var title = starting_date + ' To ' + ending_date;
        $(this).val(title);
        $('#purchase-filter-form input[name="starting_date"]').val(starting_date);
        $('#purchase-filter-form input[name="ending_date"]').val(ending_date);
      }
    });

    $("ul#purchase").siblings('a').attr('aria-expanded','true');
    $("ul#purchase").addClass("show");
    $("ul#purchase #purchase-list-menu").addClass("active");

    @if($lims_pos_setting_data)
        var public_key = <?php echo json_encode($lims_pos_setting_data->stripe_public_key) ?>;
    @endif
    var all_permission = <?php echo json_encode($all_permission) ?>;

    var purchase_id = [];
    var user_verified = <?php echo json_encode(env('USER_VERIFIED')) ?>;
    var starting_date = <?php echo json_encode($starting_date); ?>;
    var ending_date = <?php echo json_encode($ending_date); ?>;
    var warehouse_id = <?php echo json_encode($warehouse_id); ?>;
    var purchase_status = <?php echo json_encode($purchase_status); ?>;
    var payment_status = <?php echo json_encode($payment_status); ?>;

    var columns = [
        {"data": "key"},
        {"data": "date"},
        {"data": "reference_no"},
        {"data": "supplier"},
        {"data": "purchase_status"},
        {"data": "grand_total"},
        {"data": "returned_amount"},
        {"data": "paid_amount"},
        {"data": "due"},
        {"data": "payment_status"},
        {"data": "user_name"}
    ];

    var field_name = <?php echo json_encode($field_name) ?>;
    for(i = 0; i < field_name.length; i++) {
        columns.push({"data": field_name[i]});
    }
    columns.push({"data": "options"});

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $("#warehouse_id").val(warehouse_id);
    $("#purchase-status").val(purchase_status);
    $("#payment-status").val(payment_status);
    
    // Initialize warehouse selectpicker in filter dropdown
    $('#purchase-filter-warehouse-id').selectpicker({
        liveSearch: true,
        liveSearchStyle: 'begins'
    });

    $('.selectpicker').selectpicker('refresh');
    
    $(document).ready(function() {
        // Filter Dropdown Toggle
        $('#purchase-filter-btn').on('click', function(e) {
            e.stopPropagation();
            $('#purchase-filter-dropdown').toggleClass('show');
        });

        // Close filter dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.purchase-filter-container').length && 
                !$(e.target).closest('.daterangepicker').length &&
                !$(e.target).closest('.bootstrap-select').length) {
                $('#purchase-filter-dropdown').removeClass('show');
            }
        });

        // Prevent closing filter dropdown when date picker calendar is clicked
        $(document).on('click', '.daterangepicker', function(e) {
            e.stopPropagation();
        });

        // Prevent closing filter dropdown when selectpicker dropdown is clicked
        // NOTE: Scope this to the filter dropdown only; otherwise bootstrap-select won't auto-close elsewhere (e.g. Add Purchase modal)
        $(document).on('click', '#purchase-filter-dropdown .bootstrap-select', function(e) {
            e.stopPropagation();
        });

        // Handle warehouse selection change
        $('#purchase-filter-warehouse-id').on('changed.bs.select', function (e, clickedIndex, isSelected, previousValue) {
            var selectedValue = $(this).val();
            var selectedText = $(this).find('option:selected').text();
            
            $('#purchase-filter-location-badges').empty();
            
            if (selectedValue == '0' || selectedValue == null) {
                addLocationBadge('0', '{{__('db.All Warehouse')}}');
            } else {
                addLocationBadge(selectedValue, selectedText);
            }
        });

        // Location badge removal
        $(document).on('click', '.purchase-filter-badge-close', function(e) {
            e.stopPropagation();
            var badge = $(this).closest('.purchase-filter-location-badge');
            badge.remove();
            
            $('#purchase-filter-warehouse-id').val('0').selectpicker('refresh');
            if ($('#purchase-filter-location-badges .purchase-filter-location-badge').length === 0) {
                addLocationBadge('0', '{{__('db.All Warehouse')}}');
            }
        });

        // Function to add location badge
        function addLocationBadge(value, text) {
            $('.purchase-filter-location-badge[data-value="' + value + '"]').remove();
            
            var badge = $('<span>')
                .addClass('purchase-filter-location-badge')
                .attr('data-value', value)
                .html('<span class="purchase-filter-badge-text">' + text + '</span><span class="purchase-filter-badge-close">×</span>');
            
            $('#purchase-filter-location-badges').append(badge);
        }

        // Open warehouse selector when clicking on badges container
        $('#purchase-filter-location-badges').on('click', function(e) {
            if ($(e.target).hasClass('purchase-filter-badge-close') || $(e.target).closest('.purchase-filter-badge-close').length) {
                return;
            }
            $('#purchase-filter-warehouse-id').selectpicker('toggle');
        });

        // Close filter dropdown only when form is submitted
        $('#purchase-filter-form').on('submit', function(e) {
            setTimeout(function() {
                $('#purchase-filter-dropdown').removeClass('show');
            }, 100);
        });

        // Connect new search input to DataTables
        var searchTimeout;
        $('.purchase-nav-search-input').on('keyup', function() {
            var value = $(this).val();
            var table = $('#purchase-table').DataTable();
            
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                table.search(value).draw();
                // Update mobile cards after search
                if (window.innerWidth <= 767) {
                    var data = table.rows({ page: 'current' }).data().toArray();
                    populatePurchaseMobileCards(data);
                    updateMobilePagination(table);
                }
            }, 300);
        });

        // Clear search on escape key
        $('.purchase-nav-search-input').on('keydown', function(e) {
            if (e.key === 'Escape') {
                $(this).val('');
                var table = $('#purchase-table').DataTable();
                table.search('').draw();
                // Update mobile cards after clearing search
                if (window.innerWidth <= 767) {
                    var data = table.rows({ page: 'current' }).data().toArray();
                    populatePurchaseMobileCards(data);
                    updateMobilePagination(table);
                }
            }
        });

        // Show Row Dropdown Toggle
        $('#purchase-show-row-btn').on('click', function(e) {
            e.stopPropagation();
            $('#purchase-show-row-dropdown').toggleClass('show');
        });

        // Close show row dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.purchase-show-row-container').length) {
                $('#purchase-show-row-dropdown').removeClass('show');
            }
        });

        // Show Row Option Click Handler
        $(document).on('click', '.purchase-show-row-option', function(e) {
            e.stopPropagation();
            var option = $(this);
            var column = option.data('column');
            var table = $('#purchase-table').DataTable();
            
            if (option.hasClass('unchecked')) {
                option.removeClass('unchecked');
            } else {
                option.addClass('unchecked');
            }
            
            if (column === 'all') {
                if (!option.hasClass('unchecked')) {
                    $('.purchase-show-row-option').removeClass('unchecked');
                } else {
                    $('.purchase-show-row-option').addClass('unchecked');
                }
            } else {
                if (option.hasClass('unchecked')) {
                    $('.purchase-show-row-option[data-column="all"]').addClass('unchecked');
                } else {
                    var allChecked = true;
                    $('.purchase-show-row-option').not('[data-column="all"]').each(function() {
                        if ($(this).hasClass('unchecked')) {
                            allChecked = false;
                            return false;
                        }
                    });
                    if (allChecked) {
                        $('.purchase-show-row-option[data-column="all"]').removeClass('unchecked');
                    }
                }
            }
            
            var columnMap = {
                'date': 1,
                'reference': 2,
                'supplier': 3,
                'purchase_status': 4,
                'grand_total': 5,
                'returned': 6,
                'paid': 7,
                'due': 8,
                'payment_status': 9,
                'actions': -1 // Will be calculated dynamically
            };
            
            var columnIndex = -1;
            
            if (column === 'all') {
                var show = !option.hasClass('unchecked');
                table.columns(':gt(0)').visible(show);
            } else {
                columnIndex = columnMap[column];
                if (columnIndex !== undefined && columnIndex >= 0) {
                    var show = !option.hasClass('unchecked');
                    table.column(columnIndex).visible(show);
                }
            }
        });

        // Export Dropdown Toggle
        $('#purchase-export-btn').on('click', function(e) {
            e.stopPropagation();
            $('#purchase-export-dropdown').toggleClass('show');
        });

        // Close export dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.purchase-export-container').length) {
                $('#purchase-export-dropdown').removeClass('show');
            }
        });

        // Export Option Click Handler
        $(document).on('click', '.purchase-export-option', function(e) {
            e.stopPropagation();
            var option = $(this);
            var exportType = option.data('export');
            var table = $('#purchase-table').DataTable();
            
            $('#purchase-export-dropdown').removeClass('show');
            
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
                table.button(buttonIndex).trigger();
            }
        });
    });

    function confirmDelete() {
        if (confirm("Are you sure want to delete?")) {
            return true;
        }
        return false;
    }

    function confirmDeletePayment() {
        if (confirm("Are you sure want to delete? If you delete this money will be refunded")) {
            return true;
        }
        return false;
    }

    $(document).on("click", "tr.purchase-link td:not(:first-child, :last-child)", function(){
        var purchase = $(this).parent().data('purchase');
        purchaseDetails(purchase);
    });

    $(document).on("click", ".view", function(){
        var purchase = $(this).parent().parent().parent().parent().parent().data('purchase');
        purchaseDetails(purchase);
    });

    // Close purchase details modal
    $(document).on('click', '#close-btn, .purchase-details-modal-overlay', function(e) {
        if (e.target === this) {
            $('#purchase-details-modal').hide();
        }
    });

    // Prevent modal close when clicking inside modal content
    $(document).on('click', '.purchase-details-modal-content', function(e) {
        e.stopPropagation();
    });

    $("#print-btn").on("click", function(){
        var modalContent = document.querySelector('.purchase-details-modal-content');
        var divContents = modalContent.innerHTML;
        var a = window.open('');
        a.document.write('<html>');
        a.document.write('<head><title>Purchase Details</title></head>');
        a.document.write('<body><style>');
        a.document.write('body{font-family: "Geist", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; line-height: 1.5; margin: 20px;}');
        a.document.write('.purchase-details-modal-header, .purchase-details-modal-actions, .purchase-details-close-btn {display: none !important;}');
        a.document.write('.purchase-details-info-grid {display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px;}');
        a.document.write('.purchase-details-info-card {background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px;}');
        a.document.write('.purchase-details-info-card-title {font-size: 11px; color: #6c757d; text-transform: uppercase; margin-bottom: 8px;}');
        a.document.write('.purchase-details-info-card-content {font-size: 14px; color: #212529; font-weight: 500;}');
        a.document.write('.purchase-details-section-title {font-size: 18px; font-weight: 600; margin-bottom: 15px; color: #212529;}');
        a.document.write('.purchase-details-products-table {width: 100%; border-collapse: collapse; margin-top: 20px;}');
        a.document.write('.purchase-details-table-header {background: #f8f9fa; padding: 12px; border: 1px solid #dee2e6; font-size: 12px; font-weight: 600;}');
        a.document.write('.purchase-details-products-table td {padding: 12px; border: 1px solid #dee2e6;}');
        a.document.write('.purchase-details-footer {background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 20px; margin-top: 20px;}');
        a.document.write('.purchase-details-footer-row {display: flex; justify-content: space-between; margin-bottom: 8px;}');
        a.document.write('.purchase-details-footer-row:last-child {border-top: 1px solid #dee2e6; padding-top: 12px; margin-top: 8px;}');
        a.document.write('@media print {body {margin: 0;}}');
        a.document.write('</style>');
        a.document.write(divContents);
        a.document.write('</body></html>');
        a.document.close();
        setTimeout(function(){a.close();},10);
        a.print();
    });

    $(document).on("click", "table.purchase-list tbody .add-payment", function(event) {
        $("#cheque").hide();
        $(".card-element").hide();
        $('select[name="paid_by_id"]').val(1);
        rowindex = $(this).closest('tr').index();
        var purchase_id = $(this).data('id').toString();
        var balance = $('table.purchase-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('td:nth-child(9)').text();
        balance = parseFloat(balance.replace(/,/g, ''));
        $('input[name="amount"]').val(balance);
        $('input[name="balance"]').val(balance);
        $('input[name="paying_amount"]').val(balance);
        $('input[name="purchase_id"]').val(purchase_id);
    });

    $(document).on("click", "table.purchase-list tbody .get-payment", function(event) {
        var id = $(this).data('id').toString();
        $.get('purchases/getpayment/' + id, function(data) {
            $(".payment-list tbody").remove();
            var newBody = $("<tbody>");
            payment_date  = data[0];
            payment_reference = data[1];
            paid_amount = data[2];
            paying_method = data[3];
            payment_id = data[4];
            payment_note = data[5];
            cheque_no = data[6];
            change = data[7];
            paying_amount = data[8];
            account_name = data[9];
            account_id = data[10];

            $.each(payment_date, function(index){
                var newRow = $("<tr>");
                var cols = '';

                cols += '<td>' + payment_date[index] + '</td>';
                cols += '<td>' + payment_reference[index] + '</td>';
                cols += '<td>' + account_name[index] + '</td>';
                cols += '<td>' + paid_amount[index] + '</td>';
                cols += '<td>' + paying_method[index] + '</td>';
                cols += '<td><div class="btn-group"><button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action<span class="caret"></span><span class="sr-only">Toggle Dropdown</span></button><ul class="dropdown-menu edit-options dropdown-menu-right dropdown-default" user="menu">';
                if(all_permission.indexOf("purchase-payment-edit") != -1)
                    cols += '<li><button type="button" class="btn btn-link edit-btn" data-id="' + payment_id[index] +'" data-clicked=false data-toggle="modal" data-target="#edit-payment"><i class="dripicons-document-edit"></i> Edit</button></li><li class="divider"></li>';
                if(all_permission.indexOf("purchase-payment-delete") != -1)
                    cols += '{{ Form::open(['route' => 'purchase.delete-payment', 'method' => 'post'] ) }}<li><input type="hidden" name="id" value="' + payment_id[index] + '" /> <button type="submit" class="btn btn-link" onclick="return confirmDeletePayment()"><i class="dripicons-trash"></i> Delete</button></li>{{ Form::close() }}';
                cols += '</ul></div></td>';
                newRow.append(cols);
                newBody.append(newRow);
                $("table.payment-list").append(newBody);
            });
            $('#view-payment').modal('show');
        });
    });

    $(document).on("click", "table.payment-list .edit-btn", function(event) {
        $(".edit-btn").attr('data-clicked', true);
        $(".card-element").hide();
        $("#edit-cheque").hide();
        $('#edit-payment select[name="edit_paid_by_id"]').prop('disabled', false);
        var id = $(this).data('id').toString();
        $.each(payment_id, function(index){
            if(payment_id[index] == parseFloat(id)){
                $('input[name="payment_id"]').val(payment_id[index]);
                $('#edit-payment select[name="account_id"]').val(account_id[index]);
                if(paying_method[index] == 'Cash')
                    $('select[name="edit_paid_by_id"]').val(1);
                else if(paying_method[index] == 'Credit Card'){
                    $('select[name="edit_paid_by_id"]').val(3);
                    @if($lims_pos_setting_data && (strlen($lims_pos_setting_data->stripe_public_key)>0) && (strlen($lims_pos_setting_data->stripe_secret_key )>0))
                        $.getScript( "vendor/stripe/checkout.js" );
                        $(".card-element").show();
                    @endif
                    $("#edit-cheque").hide();
                    $('#edit-payment select[name="edit_paid_by_id"]').prop('disabled', true);
                }
                else{
                    $('select[name="edit_paid_by_id"]').val(4);
                    $("#edit-cheque").show();
                    $('input[name="edit_cheque_no"]').val(cheque_no[index]);
                    $('input[name="edit_cheque_no"]').attr('required', true);
                }
                $('input[name="edit_date"]').val(payment_date[index]);
                $("#payment_reference").html(payment_reference[index]);
                $('input[name="edit_amount"]').val(paid_amount[index]);
                $('input[name="edit_paying_amount"]').val(paying_amount[index]);
                $('.change').text(change[index]);
                $('textarea[name="edit_payment_note"]').val(payment_note[index]);
                return false;
            }
        });
        $('.selectpicker').selectpicker('refresh');
        $('#view-payment').modal('hide');
    });

    $('select[name="paid_by_id"]').on("change", function() {
        var id = $('select[name="paid_by_id"]').val();
        $('input[name="cheque_no"]').attr('required', false);
        $(".payment-form").off("submit");
        if (id == 3) {
            $.getScript( "vendor/stripe/checkout.js" );
            $(".card-element").show();
            $("#cheque").hide();
        } else if (id == 4) {
            $("#cheque").show();
            $(".card-element").hide();
            $('input[name="cheque_no"]').attr('required', true);
        } else {
            $(".card-element").hide();
            $("#cheque").hide();
        }
    });

    $('input[name="paying_amount"]').on("input", function() {
        $(".change").text(parseFloat( $(this).val() - $('input[name="amount"]').val() ).toFixed({{$general_setting->decimal}}));
    });

    $('input[name="amount"]').on("input", function() {
        if( $(this).val() > parseFloat($('input[name="paying_amount"]').val()) ) {
            alert('Paying amount cannot be bigger than recieved amount');
            $(this).val('');
        }
        else if( $(this).val() > parseFloat($('input[name="balance"]').val()) ) {
            alert('Paying amount cannot be bigger than due amount');
            $(this).val('');
        }
        $(".change").text(parseFloat($('input[name="paying_amount"]').val() - $(this).val()).toFixed({{$general_setting->decimal}}));
    });

    $('select[name="edit_paid_by_id"]').on("change", function() {
        var id = $('select[name="edit_paid_by_id"]').val();
        $('input[name="edit_cheque_no"]').attr('required', false);
        $(".payment-form").off("submit");
        if (id == 3) {
            $(".edit-btn").attr('data-clicked', true);
            $.getScript( "vendor/stripe/checkout.js" );
            $(".card-element").show();
            $("#edit-cheque").hide();
        } else if (id == 4) {
            $("#edit-cheque").show();
            $(".card-element").hide();
            $('input[name="edit_cheque_no"]').attr('required', true);
        } else {
            $(".card-element").hide();
            $("#edit-cheque").hide();
        }
    });

    $('input[name="edit_amount"]').on("input", function() {
        if( $(this).val() > parseFloat($('input[name="edit_paying_amount"]').val()) ) {
            alert('Paying amount cannot be bigger than recieved amount');
            $(this).val('');
        }
        $(".change").text(parseFloat($('input[name="edit_paying_amount"]').val() - $(this).val()).toFixed({{$general_setting->decimal}}));
    });

    $('input[name="edit_paying_amount"]').on("input", function() {
        $(".change").text(parseFloat( $(this).val() - $('input[name="edit_amount"]').val() ).toFixed({{$general_setting->decimal}}));
    });

    $('#purchase-table').DataTable( {
        "processing": true,
        "serverSide": true,
        "ajax":{
            url:"purchases/purchase-data",
            data:{
                all_permission: all_permission,
                starting_date: starting_date,
                ending_date: ending_date,
                warehouse_id: warehouse_id,
                purchase_status: purchase_status,
                payment_status: payment_status
            },
            dataType: "json",
            type:"post",
            /*success:function(data){
                console.log(data);
            }*/
        },
        "createdRow": function( row, data, dataIndex ) {
            $(row).addClass('purchase-link');
            $(row).attr('data-purchase', data['purchase']);
        },
        "columns": columns,
        'language': {
            'lengthMenu': '_MENU_ {{__("db.records per page")}}',
            "info":      '<span class="page-info">Page _PAGE_ of _PAGES_</span>',
            "infoEmpty": '<span class="page-info">Page 0 of 0</span>',
            "infoFiltered": '',
            "search":  '{{__("db.Search")}}',
            'paginate': {
                    'previous': '<i class="dripicons-chevron-left"></i>',
                    'next': '<i class="dripicons-chevron-right"></i>'
            }
        },
        'pageLength': 10,
        'pagingType': 'simple_numbers',
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f><"d-none"B>>rt',
        order:[['1', 'desc']],
        'columnDefs': [
            {
                "orderable": false,
                'targets': [0, 3, 4, 7, 8, 9, 10]
            },
            {
                'render': function(data, type, row, meta){
                    if(type === 'display'){
                        data = '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>';
                    }

                   return data;
                },
                'checkboxes': {
                   'selectRow': true,
                   'selectAllRender': '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>'
                },
                'targets': [0]
            }
        ],
        'select': { style: 'multi',  selector: 'td:first-child'},
        'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
        buttons: [
            {
                extend: 'pdf',
                text: '<i title="export to pdf" class="fa fa-file-pdf-o"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
                action: function(e, dt, button, config) {
                    datatable_sum(dt, true);
                    $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);
                    datatable_sum(dt, false);
                },
                footer:true
            },
            {
                extend: 'excel',
                text: '<i title="export to excel" class="dripicons-document-new"></i>',
                exportOptions: {
                    columns: ':visible:not(.not-exported)',
                    rows: ':visible'
                },
                action: function(e, dt, button, config) {
                    datatable_sum(dt, true);
                    $.fn.dataTable.ext.buttons.excelHtml5.action.call(this, e, dt, button, config);
                    datatable_sum(dt, false);
                },
                footer:true
            },
            {
                extend: 'csv',
                text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
                exportOptions: {
                    columns: ':visible:not(.not-exported)',
                    rows: ':visible'
                },
                action: function(e, dt, button, config) {
                    datatable_sum(dt, true);
                    $.fn.dataTable.ext.buttons.csvHtml5.action.call(this, e, dt, button, config);
                    datatable_sum(dt, false);
                },
                footer:true
            },
            {
                extend: 'print',
                text: '<i title="print" class="fa fa-print"></i>',
                exportOptions: {
                    columns: ':visible:not(.not-exported)',
                    rows: ':visible'
                },
                action: function(e, dt, button, config) {
                    datatable_sum(dt, true);
                    $.fn.dataTable.ext.buttons.print.action.call(this, e, dt, button, config);
                    datatable_sum(dt, false);
                },
                footer:true
            },
            {
                text: '<i title="delete" class="dripicons-cross"></i>',
                className: 'buttons-delete',
                action: function ( e, dt, node, config ) {
                    if(user_verified == '1') {
                        purchase_id.length = 0;
                        $(':checkbox:checked').each(function(i){
                            if(i){
                                var purchase = $(this).closest('tr').data('purchase');
                                if(purchase)
                                    purchase_id[i-1] = purchase[3];
                            }
                        });
                        if(purchase_id.length && confirm("Are you sure want to delete?")) {
                            $.ajax({
                                type:'POST',
                                url:'purchases/deletebyselection',
                                data:{
                                    purchaseIdArray: purchase_id
                                },
                                success:function(data) {
                                    alert(data);
                                    //dt.rows({ page: 'current', selected: true }).deselect();
                                    dt.rows({ page: 'current', selected: true }).remove().draw(false);
                                }
                            });
                        }
                        else if(!purchase_id.length)
                            alert('Nothing is selected!');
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
        drawCallback: function () {
            var api = this.api();
            datatable_sum(api, false);
            updateCustomPagination(api);
            
            console.log('[Purchase DataTable] drawCallback - Mobile view check');
            console.log('[Purchase DataTable] Window width:', window.innerWidth);
            console.log('[Purchase DataTable] Total records:', api.rows().count());
            console.log('[Purchase DataTable] Current page records:', api.rows({ page: 'current' }).count());
            
            // Populate mobile cards and update mobile pagination
            if (window.innerWidth <= 767) {
                var data = api.rows({ page: 'current' }).data().toArray();
                console.log('[Purchase DataTable] drawCallback - Mobile view');
                console.log('[Purchase DataTable] Data array:', data);
                console.log('[Purchase DataTable] Data array length:', data.length);
                if (data.length > 0) {
                    console.log('[Purchase DataTable] First row sample:', data[0]);
                    console.log('[Purchase DataTable] First row keys:', Object.keys(data[0]));
                }
                populatePurchaseMobileCards(data);
                updateMobilePagination(api);
            }
        },
        initComplete: function() {
            var api = this.api();
            updateCustomPagination(api);
            
            console.log('[Purchase DataTable] initComplete called');
            console.log('[Purchase DataTable] Window width:', window.innerWidth);
            console.log('[Purchase DataTable] Total records:', api.rows().count());
            console.log('[Purchase DataTable] Current page records:', api.rows({ page: 'current' }).count());
            
            // Populate mobile cards and update mobile pagination
            if (window.innerWidth <= 767) {
                var data = api.rows({ page: 'current' }).data().toArray();
                console.log('[Purchase DataTable] initComplete - Mobile view');
                console.log('[Purchase DataTable] Data array:', data);
                console.log('[Purchase DataTable] Data array length:', data.length);
                if (data.length > 0) {
                    console.log('[Purchase DataTable] First row sample:', data[0]);
                }
                populatePurchaseMobileCards(data);
                updateMobilePagination(api);
            }

            // Signal that DataTable is ready
            if (typeof PageLoader !== 'undefined') {
                PageLoader.componentReady('purchase-table');
            }
        }
    });

    // Custom Pagination Functions
    function updateCustomPagination(api) {
        var pageInfo = api.page.info();
        var currentPage = pageInfo.page + 1;
        var totalPages = pageInfo.pages;
        var pageLength = pageInfo.length;

        $('.purchase-pagination-info').text('Page ' + currentPage + ' of ' + totalPages);

        var rowsText = pageLength === -1 ? 'All' : pageLength;
        $('.purchase-pagination-rows-text').text(rowsText + ' {{ __("file.data per row") }}');

        $('.purchase-pagination-prev').prop('disabled', currentPage === 1);
        $('.purchase-pagination-next').prop('disabled', currentPage === totalPages || totalPages === 0);

        generatePageNumbers(currentPage, totalPages, api);
    }

    function generatePageNumbers(currentPage, totalPages, api) {
        var $middle = $('.purchase-pagination-middle');
        $middle.find('.purchase-pagination-page, .purchase-pagination-ellipsis').remove();

        var prevBtn = $middle.find('.purchase-pagination-prev');
        var nextBtn = $middle.find('.purchase-pagination-next');

        if (totalPages === 0) {
            return;
        }

        if (totalPages <= 7) {
            for (var i = 1; i <= totalPages; i++) {
                var $btn = $('<button>')
                    .addClass('purchase-pagination-btn purchase-pagination-page')
                    .attr('type', 'button')
                    .attr('data-page', i)
                    .text(i);
                if (i === currentPage) {
                    $btn.addClass('active');
                }
                prevBtn.after($btn);
            }
        } else {
            var $first = $('<button>')
                .addClass('purchase-pagination-btn purchase-pagination-page')
                .attr('type', 'button')
                .attr('data-page', 1)
                .text('1');
            if (currentPage === 1) $first.addClass('active');
            prevBtn.after($first);

            if (currentPage > 3) {
                prevBtn.after($('<span>').addClass('purchase-pagination-ellipsis').text('...'));
            }

            var startPage = Math.max(2, currentPage - 1);
            var endPage = Math.min(totalPages - 1, currentPage + 1);

            for (var i = startPage; i <= endPage; i++) {
                var $btn = $('<button>')
                    .addClass('purchase-pagination-btn purchase-pagination-page')
                    .attr('type', 'button')
                    .attr('data-page', i)
                    .text(i);
                if (i === currentPage) {
                    $btn.addClass('active');
                }
                prevBtn.after($btn);
            }

            if (currentPage < totalPages - 2) {
                prevBtn.after($('<span>').addClass('purchase-pagination-ellipsis').text('...'));
            }

            var $last = $('<button>')
                .addClass('purchase-pagination-btn purchase-pagination-page')
                .attr('type', 'button')
                .attr('data-page', totalPages)
                .text(totalPages);
            if (currentPage === totalPages) $last.addClass('active');
            prevBtn.after($last);
        }
    }

    // Pagination button click handlers
    $(document).on('click', '.purchase-pagination-page', function() {
        var page = parseInt($(this).data('page')) - 1;
        var table = $('#purchase-table').DataTable();
        table.page(page).draw('page');
    });

    $(document).on('click', '.purchase-pagination-prev', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#purchase-table').DataTable();
            table.page('previous').draw('page');
        }
    });

    $(document).on('click', '.purchase-pagination-next', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#purchase-table').DataTable();
            table.page('next').draw('page');
        }
    });

    // Rows per page dropdown
    $(document).on('click', '.purchase-pagination-rows', function(e) {
        e.stopPropagation();
        
        $('.purchase-pagination-rows-dropdown').remove();
        
        var $dropdown = $('<div>').addClass('purchase-pagination-rows-dropdown');
        var options = [10, 25, 50, -1];
        var labels = ['10', '25', '50', 'All'];
        
        var table = $('#purchase-table').DataTable();
        var currentLength = table.page.len();
        
        options.forEach(function(opt, index) {
            var $option = $('<div>')
                .addClass('purchase-pagination-rows-option')
                .text(labels[index])
                .data('value', opt);
            if (opt === currentLength) {
                $option.addClass('active');
            }
            $dropdown.append($option);
        });

        var $rows = $(this);
        var offset = $rows.offset();
        var containerOffset = $('.purchase-pagination-container').offset();
        
        $dropdown.css({
            position: 'absolute',
            top: offset.top - containerOffset.top + $rows.outerHeight() + 4,
            right: containerOffset.left + $('.purchase-pagination-container').outerWidth() - offset.left - $rows.outerWidth(),
            zIndex: 1000
        });

        $('.purchase-pagination-container').append($dropdown);

        $dropdown.on('click', '.purchase-pagination-rows-option', function(e) {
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

    function datatable_sum(dt_selector, is_calling_first) {
        if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
            var rows = dt_selector.rows( '.selected' ).indexes();

            $( dt_selector.column( 5 ).footer() ).html(dt_selector.cells( rows, 5, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 6 ).footer() ).html(dt_selector.cells( rows, 6, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 7 ).footer() ).html(dt_selector.cells( rows, 7, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 8 ).footer() ).html(dt_selector.cells( rows, 8, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
        else {
            $( dt_selector.column( 5 ).footer() ).html(dt_selector.column( 5, {page:'current'} ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 6 ).footer() ).html(dt_selector.column( 6, {page:'current'} ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 7 ).footer() ).html(dt_selector.column( 7, {page:'current'} ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 8 ).footer() ).html(dt_selector.column( 8, {page:'current'} ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

    function purchaseDetails(purchase){
        // Create info cards for the grid
        var infoCards = '';

        // Basic Info Cards
        infoCards += '<div class="purchase-details-info-card">';
        infoCards += '<h4 class="purchase-details-info-card-title">{{__("db.Date")}}</h4>';
        infoCards += '<p class="purchase-details-info-card-content">' + purchase[0] + '</p>';
        infoCards += '</div>';

        infoCards += '<div class="purchase-details-info-card">';
        infoCards += '<h4 class="purchase-details-info-card-title">{{__("db.Reference")}}</h4>';
        infoCards += '<p class="purchase-details-info-card-content">' + purchase[1] + '</p>';
        infoCards += '</div>';

        infoCards += '<div class="purchase-details-info-card">';
        infoCards += '<h4 class="purchase-details-info-card-title">{{__("db.Purchase Status")}}</h4>';
        infoCards += '<p class="purchase-details-info-card-content">' + purchase[2] + '</p>';
        infoCards += '</div>';

        infoCards += '<div class="purchase-details-info-card">';
        infoCards += '<h4 class="purchase-details-info-card-title">{{__("db.Currency")}}</h4>';
        infoCards += '<p class="purchase-details-info-card-content">' + purchase[26] + '</p>';
        infoCards += '</div>';

        if(purchase[27]) {
            infoCards += '<div class="purchase-details-info-card">';
            infoCards += '<h4 class="purchase-details-info-card-title">{{__("db.Exchange Rate")}}</h4>';
            infoCards += '<p class="purchase-details-info-card-content">' + purchase[27] + '</p>';
            infoCards += '</div>';
        }

        // Warehouse Info Card
        infoCards += '<div class="purchase-details-info-card">';
        infoCards += '<h4 class="purchase-details-info-card-title">{{__("db.Warehouse")}}</h4>';
        infoCards += '<p class="purchase-details-info-card-content">' + purchase[4] + '<br>' + purchase[5] + '<br>' + purchase[6] + '</p>';
        infoCards += '</div>';

        // Supplier Info Card
        infoCards += '<div class="purchase-details-info-card">';
        infoCards += '<h4 class="purchase-details-info-card-title">{{__("db.Supplier")}}</h4>';
        infoCards += '<p class="purchase-details-info-card-content">' + purchase[7] + '<br>' + purchase[8] + '<br>' + purchase[9] + '<br>' + purchase[10] + '<br>' + purchase[11] + '<br>' + purchase[12] + '</p>';
        infoCards += '</div>';

        // Document Link Card (if exists)
        if(purchase[25]) {
            infoCards += '<div class="purchase-details-info-card">';
            infoCards += '<h4 class="purchase-details-info-card-title">{{__("db.Attach Document")}}</h4>';
            infoCards += '<p class="purchase-details-info-card-content"><a href="documents/purchase/'+purchase[25]+'" target="_blank">Download Document</a></p>';
            infoCards += '</div>';
        }

        // Clear and populate products table
        $(".purchase-details-products-body").empty();

        $.get('purchases/product_purchase/' + purchase[3], function(data) {
            if(data == 'Something is wrong!') {
                var newRow = $("<tr>");
                var cols = '<td colspan="9" style="text-align: center; padding: 40px; color: #6B7280;">Something went wrong loading product details.</td>';
                newRow.append(cols);
                $(".purchase-details-products-body").append(newRow);
            }
            else {
                var name_code = data[0];
                var qty = data[1];
                var unit_code = data[2];
                var tax = data[3];
                var tax_rate = data[4];
                var discount = data[5];
                var subtotal = data[6];
                var batch_no = data[7];
                var returned = data[8];

                $.each(name_code, function(index) {
                    var newRow = $("<tr>");
                    var cols = '';
                    cols += '<td><strong>' + (index+1) + '</strong></td>';
                    cols += '<td>' + name_code[index] + '</td>';
                    cols += '<td>' + (batch_no[index] || '—') + '</td>';
                    cols += '<td>' + qty[index] + ' ' + unit_code[index] + '</td>';
                    cols += '<td>' + returned[index] + '</td>';
                    cols += '<td>' + (subtotal[index] / qty[index]).toFixed({{$general_setting->decimal}}) + '</td>';
                    cols += '<td>' + tax[index] + ' (' + tax_rate[index] + '%)</td>';
                    cols += '<td>' + discount[index] + '</td>';
                    cols += '<td>' + subtotal[index] + '</td>';
                    newRow.append(cols);
                    $(".purchase-details-products-body").append(newRow);
                });
            }
        });

        // Create footer summary
        var footerHtml = '';

        footerHtml += '<div class="purchase-details-footer-row">';
        footerHtml += '<span class="purchase-details-footer-label">{{__("db.Total")}}</span>';
        footerHtml += '<span class="purchase-details-footer-value">' + purchase[15] + '</span>';
        footerHtml += '</div>';

        footerHtml += '<div class="purchase-details-footer-row">';
        footerHtml += '<span class="purchase-details-footer-label">{{__("db.Order Tax")}}</span>';
        footerHtml += '<span class="purchase-details-footer-value">' + purchase[16] + ' (' + purchase[17] + '%)</span>';
        footerHtml += '</div>';

        footerHtml += '<div class="purchase-details-footer-row">';
        footerHtml += '<span class="purchase-details-footer-label">{{__("db.Order Discount")}}</span>';
        footerHtml += '<span class="purchase-details-footer-value">' + purchase[18] + '</span>';
        footerHtml += '</div>';

        footerHtml += '<div class="purchase-details-footer-row">';
        footerHtml += '<span class="purchase-details-footer-label">{{__("db.Shipping Cost")}}</span>';
        footerHtml += '<span class="purchase-details-footer-value">' + purchase[19] + '</span>';
        footerHtml += '</div>';

        footerHtml += '<div class="purchase-details-footer-row">';
        footerHtml += '<span class="purchase-details-footer-label">{{__("db.Grand Total")}}</span>';
        footerHtml += '<span class="purchase-details-footer-value">' + purchase[20] + '</span>';
        footerHtml += '</div>';

        footerHtml += '<div class="purchase-details-footer-row">';
        footerHtml += '<span class="purchase-details-footer-label">{{__("db.Paid Amount")}}</span>';
        footerHtml += '<span class="purchase-details-footer-value">' + purchase[21] + '</span>';
        footerHtml += '</div>';

        footerHtml += '<div class="purchase-details-footer-row">';
        footerHtml += '<span class="purchase-details-footer-label">{{__("db.Due")}}</span>';
        footerHtml += '<span class="purchase-details-footer-value">' + (purchase[20] - purchase[21]).toFixed({{$general_setting->decimal}}) + '</span>';
        footerHtml += '</div>';

        if(purchase[22]) {
            footerHtml += '<div class="purchase-details-footer-row" style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--Greyscale-200, #D1D5DB); flex-direction: column; align-items: flex-start;">';
            footerHtml += '<span class="purchase-details-footer-label" style="margin-bottom: 8px;">{{__("db.Note")}}</span>';
            footerHtml += '<span class="purchase-details-footer-value" style="font-weight: 400;">' + purchase[22] + '</span>';
            footerHtml += '</div>';
        }

        footerHtml += '<div class="purchase-details-footer-row" style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--Greyscale-200, #D1D5DB); flex-direction: column; align-items: flex-start;">';
        footerHtml += '<span class="purchase-details-footer-label" style="margin-bottom: 8px;">{{__("db.Created By")}}</span>';
        footerHtml += '<span class="purchase-details-footer-value" style="font-weight: 400;">' + purchase[23] + '<br>' + purchase[24] + '</span>';
        footerHtml += '</div>';

        // Populate modal content
        $('#purchase-content').html(infoCards);
        $('#purchase-footer').html(footerHtml);

        // Show modal
        $('#purchase-details-modal').show();
    }

    $(document).on('submit', '.payment-form', function(e) {
        if( $('input[name="paying_amount"]').val() < parseFloat($('#amount').val()) ) {
            alert('Paying amount cannot be bigger than recieved amount');
            $('input[name="amount"]').val('');
            $(".change").text(parseFloat( $('input[name="paying_amount"]').val() - $('#amount').val() ).toFixed({{$general_setting->decimal}}));
            e.preventDefault();
        }
        else if( $('input[name="edit_paying_amount"]').val() < parseFloat($('input[name="edit_amount"]').val()) ) {
            alert('Paying amount cannot be bigger than recieved amount');
            $('input[name="edit_amount"]').val('');
            $(".change").text(parseFloat( $('input[name="edit_paying_amount"]').val() - $('input[name="edit_amount"]').val() ).toFixed({{$general_setting->decimal}}));
            e.preventDefault();
        }

        $('#edit-payment select[name="edit_paid_by_id"]').prop('disabled', false);
    });

    if(all_permission.indexOf("purchases-delete") == -1)
        $('.buttons-delete').addClass('d-none');

    // ==================== ADD PURCHASE MODAL FUNCTIONALITY ====================
    
    // Product list for autocomplete
    <?php $productArray = []; ?>
    var modal_lims_product_code = [
        @foreach($lims_product_list_without_variant as $product)
            <?php
                $productArray[] = htmlspecialchars($product->code) . '|' . preg_replace('/[\n\r]/', "<br>", htmlspecialchars($product->name));
            ?>
        @endforeach
        @foreach($lims_product_list_with_variant as $product)
            <?php
                $productArray[] = htmlspecialchars($product->item_code) . '|' . preg_replace('/[\n\r]/', "<br>", htmlspecialchars($product->name));
            ?>
        @endforeach
        <?php
            echo  '"'.implode('","', $productArray).'"';
        ?>
    ];
    
    // Modal state variables
    var modalCurrentStep = 1;
    var modalTotalSteps = 3;
    var modalProducts = [];
    var modalProductCosts = [];
    var modalProductDiscounts = [];
    var modalTaxRates = [];
    var modalTaxNames = [];
    var modalTaxMethods = [];
    var modalUnitNames = [];
    var modalUnitOperators = [];
    var modalUnitOperationValues = [];
    var modalExchangeRate = 1;
    var modalDecimal = {{$general_setting->decimal}};
    
    // Initialize date picker in modal
    $('#add-purchase-modal .purchase-date-picker').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        todayHighlight: true
    }).datepicker('setDate', new Date());
    
    // Currency change handler
    $('#modal-currency-id').on('change', function() {
        var rate = $(this).find(':selected').data('rate');
        $('#modal-exchange-rate').val(rate);
        modalExchangeRate = rate;
        recalculateModalProducts();
    });
    
    // Product search autocomplete for add modal
    $('#modal-product-search').autocomplete({
        source: function(request, response) {
            var matcher = new RegExp(".?" + $.ui.autocomplete.escapeRegex(request.term), "i");
            response($.grep(modal_lims_product_code, function(item) {
                return matcher.test(item);
            }));
        },
        response: function(event, ui) {
            if (ui.content.length == 1) {
                var data = ui.content[0].value;
                $(this).autocomplete("close");
                addModalProduct(data);
            }
        },
        select: function(event, ui) {
            var data = ui.item.value;
            addModalProduct(data);
        }
    });
    
    // Add product to modal table
    function addModalProduct(data) {
        $.ajax({
            type: 'GET',
            url: '{{url("purchases/lims_product_search")}}',
            data: { data: data },
            success: function(response) {
                if(response) {
                    var productCode = response[1];
                    var existingRow = $('#modal-order-body tr[data-code="' + productCode + '"]');
                    
                    if(existingRow.length) {
                        // Product already exists, increase quantity
                        var qtyInput = existingRow.find('.modal-product-qty');
                        var newQty = parseFloat(qtyInput.val()) + 1;
                        qtyInput.val(newQty);
                        updateModalProductRow(existingRow);
                    } else {
                        // Add new product row
                        var rowIndex = modalProducts.length;
                        var productCost = parseFloat(response[2]) * modalExchangeRate;
                        var taxRate = parseFloat(response[3]);
                        var taxName = response[4];
                        var taxMethod = response[5];
                        var unitNames = response[6].split(',');
                        
                        modalProducts.push({
                            id: response[9],
                            code: productCode,
                            name: response[0],
                            cost: productCost,
                            taxRate: taxRate,
                            taxName: taxName,
                            taxMethod: taxMethod,
                            unitName: unitNames[0] || '',
                            qty: 1
                        });
                        
                        modalProductCosts.push(productCost);
                        modalProductDiscounts.push(0);
                        modalTaxRates.push(taxRate);
                        modalTaxNames.push(taxName);
                        modalTaxMethods.push(taxMethod);
                        modalUnitNames.push(response[6]);
                        modalUnitOperators.push(response[7]);
                        modalUnitOperationValues.push(response[8]);
                        
                        var netCost = calculateNetCost(productCost, 0, taxRate, taxMethod);
                        var subtotal = calculateSubtotal(productCost, 0, taxRate, taxMethod, 1);
                        
                        var hasBatch = !!response[10];
                        var isImei = !!response[11];

                        var batchNoCell = hasBatch
                            ? `<input type="text" class="add-purchase-input modal-batch-no" name="batch_no[]" placeholder="{{__('db.Batch No')}}" required>`
                            : `<input type="hidden" name="batch_no[]" value=""> <span style="color:#9CA3AF;">—</span>`;

                        var expiredDateCell = hasBatch
                            ? `<input type="text" class="add-purchase-input modal-expired-date date" name="expired_date[]" placeholder="{{__('db.Expired Date')}}" required>`
                            : `<input type="hidden" name="expired_date[]" value=""> <span style="color:#9CA3AF;">—</span>`;

                        var imeiHidden = `<input type="hidden" class="modal-imei-hidden" name="imei_number[]" value="">`;
                        var imeiInline = isImei
                            ? `<div style="margin-top:6px;"><input type="text" class="add-purchase-input modal-imei-input" placeholder="IMEI/Serial numbers (comma separated)"></div>`
                            : ``;

                        var newRow = `
                            <tr data-code="${productCode}" data-index="${rowIndex}">
                                <td>
                                    <div class="modal-product-name">${response[0]}</div>
                                    <div class="modal-product-code" style="font-size: 12px; color: #6B7280;">${productCode}</div>
                                    ${imeiInline}
                                </td>
                                <td>
                                    <input type="number" class="modal-product-qty add-purchase-product-qty-input" value="1" min="1" step="1">
                                    <input type="hidden" name="product_id[]" value="${response[9]}">
                                    <input type="hidden" name="product_code[]" value="${productCode}">
                                    <input type="hidden" name="qty[]" class="modal-qty-hidden" value="1">
                                    <input type="hidden" name="recieved[]" class="modal-recieved-hidden" value="1">
                                    <input type="hidden" name="purchase_unit[]" value="${unitNames[0] || ''}">
                                    <input type="hidden" name="net_unit_cost[]" class="modal-net-cost-hidden" value="${netCost.toFixed(modalDecimal)}">
                                    <input type="hidden" name="discount[]" value="0">
                                    <input type="hidden" name="tax_rate[]" value="${taxRate}">
                                    <input type="hidden" name="tax[]" class="modal-tax-hidden" value="0">
                                    <input type="hidden" name="subtotal[]" class="modal-subtotal-hidden" value="${subtotal.toFixed(modalDecimal)}">
                                    ${imeiHidden}
                                </td>
                                <td class="modal-recieved-col d-none">
                                    <input type="number" class="modal-product-recieved add-purchase-product-qty-input" value="1" min="0" step="any">
                                </td>
                                <td>${batchNoCell}</td>
                                <td>${expiredDateCell}</td>
                                <td class="modal-net-cost">${netCost.toFixed(modalDecimal)}</td>
                                <td class="modal-subtotal">${subtotal.toFixed(modalDecimal)}</td>
                                <td>
                                    <button type="button" class="add-purchase-product-remove-btn" onclick="removeModalProduct(this)">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M10.5 3.5L3.5 10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                            <path d="M3.5 3.5L10.5 10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        `;
                        
                        $('#modal-order-body').append(newRow);
                    }
                    
                    $('#modal-product-search').val('');
                    updateModalEmptyState();
                    calculateModalTotals();

                        // Init datepicker for newly added expired date fields
                        if (hasBatch) {
                            $('#modal-order-body .modal-expired-date').datepicker({
                                format: 'yyyy-mm-dd',
                                autoclose: true,
                                todayHighlight: true
                            });
                        }
                }
            }
        });
    }

    // Keep hidden imei_number[] in sync with the inline input
    $(document).on('input', '.modal-imei-input', function() {
        var row = $(this).closest('tr');
        var v = $(this).val();
        row.find('.modal-imei-hidden').val(v);
    });
    
    // Calculate net cost
    function calculateNetCost(cost, discount, taxRate, taxMethod) {
        if(taxMethod == 1) {
            return cost - discount;
        } else {
            return (100 / (100 + taxRate)) * (cost - discount);
        }
    }
    
    // Calculate subtotal
    function calculateSubtotal(cost, discount, taxRate, taxMethod, qty) {
        if(taxMethod == 1) {
            var netCost = cost - discount;
            var tax = netCost * (taxRate / 100);
            return (netCost + tax) * qty;
        } else {
            return (cost - discount) * qty;
        }
    }
    
    // Update product row calculations
    function updateModalProductRow(row) {
        var index = row.data('index');
        var qty = parseFloat(row.find('.modal-product-qty').val()) || 1;
        var cost = modalProductCosts[index] || 0;
        var discount = modalProductDiscounts[index] || 0;
        var taxRate = modalTaxRates[index] || 0;
        var taxMethod = modalTaxMethods[index] || 1;
        
        var netCost = calculateNetCost(cost, discount, taxRate, taxMethod);
        var subtotal = calculateSubtotal(cost, discount, taxRate, taxMethod, qty);
        
        row.find('.modal-net-cost').text(netCost.toFixed(modalDecimal));
        row.find('.modal-subtotal').text(subtotal.toFixed(modalDecimal));
        row.find('.modal-qty-hidden').val(qty);
        row.find('.modal-net-cost-hidden').val(netCost.toFixed(modalDecimal));
        row.find('.modal-subtotal-hidden').val(subtotal.toFixed(modalDecimal));
        
        // Update received value based on status
        var status = $('#add-purchase-form select[name="status"]').val();
        if(status == 1 || status == 2) {
            row.find('.modal-recieved-hidden').val(qty);
            row.find('.modal-product-recieved').val(qty);
        } else {
            row.find('.modal-recieved-hidden').val(0);
            row.find('.modal-product-recieved').val(0);
        }
        
        calculateModalTotals();
    }
    
    // Recalculate all products
    function recalculateModalProducts() {
        $('#modal-order-body tr').each(function() {
            var index = $(this).data('index');
            modalProductCosts[index] = modalProductCosts[index] * modalExchangeRate;
            updateModalProductRow($(this));
        });
    }
    
    // Remove product from modal
    function removeModalProduct(btn) {
        var row = $(btn).closest('tr');
        var index = row.data('index');
        row.remove();
        updateModalEmptyState();
        calculateModalTotals();
    }
    
    // Update empty state visibility
    function updateModalEmptyState() {
        if($('#modal-order-body tr').length > 0) {
            $('#modal-empty-products').hide();
            $('.add-purchase-products-table-wrapper').show();
        } else {
            $('#modal-empty-products').show();
            $('.add-purchase-products-table-wrapper').hide();
        }
    }
    
    // Calculate modal totals
    function calculateModalTotals() {
        var totalQty = 0;
        var totalAmount = 0;
        var itemCount = $('#modal-order-body tr').length;
        
        $('#modal-order-body tr').each(function() {
            var qty = parseFloat($(this).find('.modal-product-qty').val()) || 0;
            var subtotal = parseFloat($(this).find('.modal-subtotal').text()) || 0;
            totalQty += qty;
            totalAmount += subtotal;
        });
        
        $('#modal-total-qty').text(totalQty);
        $('#modal-total-amount').text(totalAmount.toFixed(modalDecimal));
        
        // Update summary on step 3
        $('#modal-summary-items').text(itemCount + ' (' + totalQty + ')');
        $('#modal-summary-subtotal').text(totalAmount.toFixed(modalDecimal));
        
        // Calculate grand total
        calculateModalGrandTotal();
    }
    
    // Calculate grand total with tax, discount, shipping
    function calculateModalGrandTotal() {
        var subtotal = parseFloat($('#modal-total-amount').text()) || 0;
        var orderTaxRate = parseFloat($('#modal-order-tax-rate').val()) || 0;
        var orderDiscount = parseFloat($('#modal-order-discount').val()) || 0;
        var shippingCost = parseFloat($('#modal-shipping-cost').val()) || 0;
        
        var orderTax = (subtotal - orderDiscount) * (orderTaxRate / 100);
        var grandTotal = subtotal + orderTax + shippingCost - orderDiscount;
        
        $('#modal-summary-tax').text(orderTax.toFixed(modalDecimal));
        $('#modal-summary-discount').text(orderDiscount.toFixed(modalDecimal));
        $('#modal-summary-shipping').text(shippingCost.toFixed(modalDecimal));
        $('#modal-summary-grand-total').text(grandTotal.toFixed(modalDecimal));
        
        // Update hidden fields
        $('#modal-hidden-total-qty').val($('#modal-total-qty').text());
        $('#modal-hidden-total-discount').val(orderDiscount.toFixed(modalDecimal));
        $('#modal-hidden-total-tax').val(orderTax.toFixed(modalDecimal));
        $('#modal-hidden-total-cost').val(subtotal.toFixed(modalDecimal));
        $('#modal-hidden-item').val($('#modal-order-body tr').length);
        $('#modal-hidden-order-tax').val(orderTax.toFixed(modalDecimal));
        $('#modal-hidden-grand-total').val(grandTotal.toFixed(modalDecimal));
    }
    
    // Quantity change handler
    $(document).on('input', '.modal-product-qty', function() {
        var row = $(this).closest('tr');
        var v = parseInt($(this).val(), 10);
        if (!Number.isFinite(v) || v < 1) {
            $(this).val(1);
        } else {
            $(this).val(v);
        }
        updateModalProductRow(row);
    });
    
    // Order details change handlers
    $('#modal-order-tax-rate, #modal-order-discount, #modal-shipping-cost').on('input change', function() {
        calculateModalGrandTotal();
    });
    
    // Status change handler for received column
    $('#add-purchase-form select[name="status"]').on('change', function() {
        var status = $(this).val();
        if(status == 2) {
            $('.modal-recieved-col').removeClass('d-none');
        } else {
            $('.modal-recieved-col').addClass('d-none');
        }
        
        // Update received values
        $('#modal-order-body tr').each(function() {
            updateModalProductRow($(this));
        });
    });
    
    // Step Navigation
    function showPurchaseStep(step) {
        // Hide all steps
        $('.add-purchase-step-content').hide();
        
        // Show current step
        $('#purchase-step-' + step).show();
        
        // Update step indicators
        $('.add-purchase-step-item').removeClass('active finished');
        
        // Mark previous steps as finished
        for(var i = 0; i < step - 1; i++) {
            $('.add-purchase-step-item').eq(i).addClass('finished');
        }
        
        // Mark current step as active
        $('.add-purchase-step-item').eq(step - 1).addClass('active');
        
        // Update buttons
        if(step === 1) {
            $('#add-purchase-back-btn').hide();
        } else {
            $('#add-purchase-back-btn').show();
        }
        
        if(step === modalTotalSteps) {
            $('#add-purchase-continue-btn').text('Save Purchase');
        } else {
            $('#add-purchase-continue-btn').text('Continue');
        }
        
        modalCurrentStep = step;
        
        // Refresh selectpickers for current step
        setTimeout(function() {
            $('#purchase-step-' + step + ' .selectpicker').selectpicker('refresh');
        }, 100);
    }
    
    // Continue button
    $('#add-purchase-continue-btn').on('click', function() {
        if(modalCurrentStep < modalTotalSteps) {
            // Validate current step
            if(modalCurrentStep === 1) {
                // Validate required fields
                var warehouseId = $('#add-purchase-form select[name="warehouse_id"]').val();
                if(!warehouseId) {
                    alert('Please select a warehouse');
                    return;
                }
            } else if(modalCurrentStep === 2) {
                // Check if at least one product is added
                if($('#modal-order-body tr').length === 0) {
                    alert('Please add at least one product');
                    return;
                }
            }
            
            showPurchaseStep(modalCurrentStep + 1);
        } else {
            // Submit form
            submitPurchaseForm();
        }
    });
    
    // Back button
    $('#add-purchase-back-btn').on('click', function() {
        if(modalCurrentStep > 1) {
            showPurchaseStep(modalCurrentStep - 1);
        }
    });
    
    // Submit purchase form
    function closeAddPurchaseModal() {
        // 1) Try Bootstrap modal API
        try {
            $('#add-purchase-modal').modal('hide');
        } catch (e) {}

        // 2) Fallback: force-close (helps when selectpicker dropdown/focus trap blocks normal hide)
        setTimeout(function() {
            // close any open bootstrap-select dropdowns
            $('.bootstrap-select.open, .bootstrap-select.show').removeClass('open show');

            var $m = $('#add-purchase-modal');
            $m.removeClass('show').css('display', 'none').attr('aria-hidden', 'true');

            $('body').removeClass('modal-open').css('padding-right', '');
            $('.modal-backdrop').remove();
        }, 50);
    }

    function submitPurchaseForm() {
        var formData = new FormData();
        
        // Collect data from step 1 form
        $('#add-purchase-form input, #add-purchase-form select, #add-purchase-form textarea').each(function() {
            var name = $(this).attr('name');
            var type = $(this).attr('type');
            
            if(!name) return;
            
            if(type === 'file') {
                if($(this)[0].files.length > 0) {
                    formData.append(name, $(this)[0].files[0]);
                }
            } else {
                formData.append(name, $(this).val());
            }
        });
        
        // Collect product data from step 2 (include batch/expired + imei hidden)
        $('#modal-order-body :input[name]').each(function() {
            var name = $(this).attr('name');
            if (name) {
                formData.append(name, $(this).val());
            }
        });
        
        // Collect data from step 3
        $('#purchase-step-3 input, #purchase-step-3 select, #purchase-step-3 textarea').each(function() {
            var name = $(this).attr('name');
            if(name) {
                formData.append(name, $(this).val());
            }
        });
        
        // Disable button and show loading
        $('#add-purchase-continue-btn').prop('disabled', true).text('Saving...');
        
        $.ajax({
            type: 'POST',
            url: '{{route("purchases.store")}}',
            data: formData,
            headers: {
                'Accept': 'application/json'
            },
            contentType: false,
            processData: false,
            success: function(response) {
                closeAddPurchaseModal();

                // Show success banner
                $('#purchase-ajax-alert')
                    .removeClass('alert-danger')
                    .addClass('alert-success')
                    .text((response && response.message) ? response.message : 'Purchase created successfully')
                    .show();

                // Refresh table without full page reload
                if ($.fn.DataTable && $.fn.DataTable.isDataTable('#purchase-table')) {
                    $('#purchase-table').DataTable().ajax.reload(null, false);
                }
            },
            error: function(response) {
                console.error(response);
                var errorMessage = 'Error saving purchase. Please check the form and try again.';
                
                if(response.responseJSON && response.responseJSON.errors) {
                    var errors = response.responseJSON.errors;
                    var errorList = [];
                    for(var field in errors) {
                        if(errors.hasOwnProperty(field)) {
                            errorList.push(field + ': ' + errors[field][0]);
                        }
                    }
                    if(errorList.length > 0) {
                        errorMessage = 'Validation errors:\n' + errorList.join('\n');
                    }
                } else if(response.responseJSON && response.responseJSON.message) {
                    errorMessage = response.responseJSON.message;
                }
                
                // Show error banner
                $('#purchase-ajax-alert')
                    .removeClass('alert-success')
                    .addClass('alert-danger')
                    .text(errorMessage)
                    .show();

                // Close modal on failure as well (user requested)
                closeAddPurchaseModal();
            }
            ,
            complete: function() {
                $('#add-purchase-continue-btn').prop('disabled', false).text('Save Purchase');
            }
        });
    }
    
    // Initialize modal on open
    $('#add-purchase-modal').on('shown.bs.modal', function() {
        showPurchaseStep(1);
        updateModalEmptyState();
        
        // Initialize selectpickers
        $('#add-purchase-modal .selectpicker').selectpicker('refresh');
    });
    
    // Reset modal on close
    $('#add-purchase-modal').on('hidden.bs.modal', function() {
        // Reset form
        $('#add-purchase-form')[0].reset();
        
        // Clear products
        $('#modal-order-body').empty();
        modalProducts = [];
        modalProductCosts = [];
        modalProductDiscounts = [];
        modalTaxRates = [];
        modalTaxNames = [];
        modalTaxMethods = [];
        modalUnitNames = [];
        modalUnitOperators = [];
        modalUnitOperationValues = [];
        
        // Reset step
        modalCurrentStep = 1;
        showPurchaseStep(1);
        
        // Reset totals
        calculateModalTotals();
        
        // Reset date picker to today
        $('#add-purchase-modal .purchase-date-picker').datepicker('setDate', new Date());
    });
    
    // Close modal button
    $('.add-purchase-modal-close').on('click', function() {
        closeAddPurchaseModal();
    });

    // ==================== EDIT PURCHASE MODAL FUNCTIONALITY ====================
    
    function closeEditPurchaseModal() {
        $('#edit-purchase-modal').hide();
        $('#edit-purchase-form')[0].reset();
        $('#edit-order-body').empty();
        $('.edit-purchase-loading-overlay').hide();
    }
    
    function openEditPurchaseModal() {
        $('#edit-purchase-modal').show();
    }
    
    // Edit purchase button click handler
    $(document).on('click', '.edit-purchase-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        var purchaseId = $(this).data('purchase-id');
        if (!purchaseId) {
            alert('Purchase ID not found');
            return;
        }
        
        // Show modal and loading overlay
        openEditPurchaseModal();
        $('.edit-purchase-loading-overlay').show();
        
        // Update form action URL
        var formAction = $('#edit-purchase-form').attr('action');
        formAction = formAction.replace(':id', purchaseId);
        $('#edit-purchase-form').attr('action', formAction);
        
        // Make AJAX call to get purchase data
        $.ajax({
            url: '{{url("purchases/get-edit-data")}}/' + purchaseId,
            method: 'GET',
            dataType: 'json',
            timeout: 30000,
            success: function(data) {
                console.log('Purchase data loaded:', data);
                populateEditPurchaseModal(data);
                $('.edit-purchase-loading-overlay').hide();
            },
            error: function(xhr, status, error) {
                console.error('Error loading purchase data:', error);
                $('.edit-purchase-loading-overlay').hide();
                alert('Error loading purchase data. Please try again.');
                closeEditPurchaseModal();
            }
        });
    });
    
    function populateEditPurchaseModal(data) {
        var purchase = data.purchase;
        
        // Populate basic fields
        if (purchase.created_at) {
            // Format date to YYYY-MM-DD for datepicker
            var dateStr = purchase.created_at;
            if (dateStr.includes(' ')) {
                dateStr = dateStr.split(' ')[0];
            }
            $('.edit-purchase-date-picker').val(dateStr);
        }
        $('input[name="reference_no"]').val(purchase.reference_no || '');
        $('select[name="warehouse_id"]').val(purchase.warehouse_id);
        $('select[name="supplier_id"]').val(purchase.supplier_id || '');
        $('select[name="status"]').val(purchase.status);
        $('textarea[name="note"]').val(purchase.note || '');
        $('#edit-order-tax-rate').val(purchase.order_tax_rate || 0);
        $('#edit-order-discount').val(purchase.order_discount || 0);
        $('#edit-shipping-cost').val(purchase.shipping_cost || 0);
        
        // Show document if exists
        if (purchase.document) {
            $('.edit-purchase-document-preview').html('<a href="{{url("documents/purchase")}}/' + purchase.document + '" target="_blank">Current Document</a>');
        }
        
        // Populate products table
        $('#edit-order-body').empty();
        var productPurchases = data.product_purchases || [];
        
        productPurchases.forEach(function(productPurchase) {
            var row = '<tr data-product-id="' + productPurchase.product_id + '" data-variant-id="' + (productPurchase.variant_id || '') + '">';
            row += '<td><div class="modal-product-name">' + productPurchase.product_name + '</div>';
            row += '<div class="modal-product-code" style="font-size: 12px; color: #6B7280;">' + productPurchase.product_code + '</div></td>';
            row += '<td><input type="number" class="edit-product-qty add-purchase-product-qty-input" value="' + productPurchase.qty + '" min="1" step="1">';
            row += '<input type="hidden" name="product_id[]" value="' + productPurchase.product_id + '">';
            row += '<input type="hidden" name="product_code[]" value="' + productPurchase.product_code + '">';
            row += '<input type="hidden" name="qty[]" class="edit-qty-hidden" value="' + productPurchase.qty + '">';
            row += '<input type="hidden" name="recieved[]" class="edit-recieved-hidden" value="' + productPurchase.recieved + '">';
            row += '<input type="hidden" name="purchase_unit[]" value="' + (productPurchase.purchase_unit_id || '') + '">';
            row += '<input type="hidden" name="net_unit_cost[]" class="edit-net-cost-hidden" value="' + productPurchase.net_unit_cost + '">';
            row += '<input type="hidden" name="discount[]" value="' + (productPurchase.discount || 0) + '">';
            row += '<input type="hidden" name="tax_rate[]" value="' + (productPurchase.tax_rate || 0) + '">';
            row += '<input type="hidden" name="tax[]" class="edit-tax-hidden" value="' + (productPurchase.tax || 0) + '">';
            row += '<input type="hidden" name="subtotal[]" class="edit-subtotal-hidden" value="' + productPurchase.total + '">';
            row += '</td>';
            row += '<td class="edit-recieved-col d-none"><input type="number" class="edit-product-recieved add-purchase-product-qty-input" value="' + productPurchase.recieved + '" min="0" step="any"></td>';
            row += '<td><input type="text" class="add-purchase-input modal-batch-no" name="batch_no[]" value="' + (productPurchase.batch_no || '') + '" placeholder="{{__('db.Batch No')}}"></td>';
            row += '<td><input type="text" class="add-purchase-input modal-expired-date date" name="expired_date[]" value="' + (productPurchase.expired_date || '') + '" placeholder="{{__('db.Expired Date')}}"></td>';
            row += '<td class="edit-net-cost">' + parseFloat(productPurchase.net_unit_cost).toFixed({{$general_setting->decimal}}) + '</td>';
            row += '<td class="edit-subtotal">' + parseFloat(productPurchase.total).toFixed({{$general_setting->decimal}}) + '</td>';
            row += '<td><button type="button" class="add-purchase-product-remove-btn" onclick="removeEditProduct(this)"><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5 3.5L3.5 10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M3.5 3.5L10.5 10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></button></td>';
            row += '</tr>';
            $('#edit-order-body').append(row);
        });
        
        // Initialize date pickers
        $('.edit-purchase-date-picker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
        
        $('.modal-expired-date').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
        
        // Initialize product search autocomplete for edit modal
        $('#edit-product-search').autocomplete({
            source: function(request, response) {
                var matcher = new RegExp(".?" + $.ui.autocomplete.escapeRegex(request.term), "i");
                response($.grep(modal_lims_product_code, function(item) {
                    return matcher.test(item);
                }));
            },
            response: function(event, ui) {
                if (ui.content.length == 1) {
                    var data = ui.content[0].value;
                    $(this).autocomplete("close");
                    addEditProduct(data);
                }
            },
            select: function(event, ui) {
                var data = ui.item.value;
                addEditProduct(data);
            }
        });
        
        // Refresh selectpickers
        $('.selectpicker').selectpicker('refresh');
        
        // Show/hide received column based on status
        if (purchase.status == 2) {
            $('.edit-recieved-col').removeClass('d-none');
        } else {
            $('.edit-recieved-col').addClass('d-none');
        }
        
        // Calculate totals
        calculateEditTotals();
    }
    
    function calculateEditTotals() {
        var totalQty = 0;
        var totalAmount = 0;
        
        $('#edit-order-body tr').each(function() {
            var qty = parseFloat($(this).find('.edit-product-qty').val()) || 0;
            var subtotal = parseFloat($(this).find('.edit-subtotal').text()) || 0;
            totalQty += qty;
            totalAmount += subtotal;
        });
        
        $('#edit-total-qty').text(totalQty);
        $('#edit-total-amount').text(totalAmount.toFixed({{$general_setting->decimal}}));
    }
    
    function removeEditProduct(btn) {
        $(btn).closest('tr').remove();
        calculateEditTotals();
    }
    
    // Add product to edit modal table
    function addEditProduct(data) {
        $.ajax({
            type: 'GET',
            url: '{{url("purchases/lims_product_search")}}',
            data: { data: data },
            success: function(response) {
                if(response) {
                    var productCode = response[1];
                    var existingRow = $('#edit-order-body tr[data-product-code="' + productCode + '"]');
                    
                    if(existingRow.length) {
                        // Product already exists, increase quantity
                        var qtyInput = existingRow.find('.edit-product-qty');
                        var newQty = parseFloat(qtyInput.val()) + 1;
                        qtyInput.val(newQty).trigger('input');
                    } else {
                        // Add new product row
                        var productCost = parseFloat(response[2]);
                        var taxRate = parseFloat(response[3]);
                        var taxName = response[4];
                        var taxMethod = response[5];
                        var unitNames = response[6].split(',');
                        
                        var netCost = productCost;
                        var subtotal = productCost;
                        
                        var hasBatch = !!response[10];
                        
                        var batchNoCell = hasBatch
                            ? `<input type="text" class="add-purchase-input modal-batch-no" name="batch_no[]" placeholder="{{__('db.Batch No')}}">`
                            : `<input type="hidden" name="batch_no[]" value=""> <span style="color:#9CA3AF;">—</span>`;

                        var expiredDateCell = hasBatch
                            ? `<input type="text" class="add-purchase-input modal-expired-date date" name="expired_date[]" placeholder="{{__('db.Expired Date')}}">`
                            : `<input type="hidden" name="expired_date[]" value=""> <span style="color:#9CA3AF;">—</span>`;

                        var newRow = `
                            <tr data-product-code="${productCode}" data-product-id="${response[9]}">
                                <td>
                                    <div class="modal-product-name">${response[0]}</div>
                                    <div class="modal-product-code" style="font-size: 12px; color: #6B7280;">${productCode}</div>
                                </td>
                                <td>
                                    <input type="number" class="edit-product-qty add-purchase-product-qty-input" value="1" min="1" step="1">
                                    <input type="hidden" name="product_id[]" value="${response[9]}">
                                    <input type="hidden" name="product_code[]" value="${productCode}">
                                    <input type="hidden" name="qty[]" class="edit-qty-hidden" value="1">
                                    <input type="hidden" name="recieved[]" class="edit-recieved-hidden" value="1">
                                    <input type="hidden" name="purchase_unit[]" value="${unitNames[0] || ''}">
                                    <input type="hidden" name="net_unit_cost[]" class="edit-net-cost-hidden" value="${netCost.toFixed({{$general_setting->decimal}})}">
                                    <input type="hidden" name="discount[]" value="0">
                                    <input type="hidden" name="tax_rate[]" value="${taxRate}">
                                    <input type="hidden" name="tax[]" class="edit-tax-hidden" value="0">
                                    <input type="hidden" name="subtotal[]" class="edit-subtotal-hidden" value="${subtotal.toFixed({{$general_setting->decimal}})}">
                                </td>
                                <td class="edit-recieved-col d-none">
                                    <input type="number" class="edit-product-recieved add-purchase-product-qty-input" value="1" min="0" step="any">
                                </td>
                                <td>${batchNoCell}</td>
                                <td>${expiredDateCell}</td>
                                <td class="edit-net-cost">${netCost.toFixed({{$general_setting->decimal}})}</td>
                                <td class="edit-subtotal">${subtotal.toFixed({{$general_setting->decimal}})}</td>
                                <td>
                                    <button type="button" class="add-purchase-product-remove-btn" onclick="removeEditProduct(this)">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M10.5 3.5L3.5 10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                            <path d="M3.5 3.5L10.5 10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        `;
                        
                        $('#edit-order-body').append(newRow);
                        
                        // Init datepicker for newly added expired date fields
                        if (hasBatch) {
                            $('#edit-order-body .modal-expired-date').datepicker({
                                format: 'yyyy-mm-dd',
                                autoclose: true,
                                todayHighlight: true
                            });
                        }
                    }
                    
                    $('#edit-product-search').val('');
                    calculateEditTotals();
                }
            }
        });
    }
    
    // Status change handler for edit modal
    $(document).on('change', '#edit-purchase-form select[name="status"]', function() {
        var status = $(this).val();
        if(status == 2) {
            $('.edit-recieved-col').removeClass('d-none');
        } else {
            $('.edit-recieved-col').addClass('d-none');
        }
    });
    
    // Quantity change handler for edit modal
    $(document).on('input', '.edit-product-qty', function() {
        var row = $(this).closest('tr');
        var qty = parseFloat($(this).val()) || 1;
        var netCost = parseFloat(row.find('.edit-net-cost').text()) || 0;
        var subtotal = netCost * qty;
        
        row.find('.edit-subtotal').text(subtotal.toFixed({{$general_setting->decimal}}));
        row.find('.edit-qty-hidden').val(qty);
        row.find('.edit-subtotal-hidden').val(subtotal.toFixed({{$general_setting->decimal}}));
        
        calculateEditTotals();
    });
    
    // Close edit modal handlers
    $('.edit-purchase-modal-close, .edit-purchase-cancel-btn').on('click', function() {
        closeEditPurchaseModal();
    });
    
    // Close edit modal when clicking outside
    $(document).on('click', '.edit-purchase-modal-overlay', function(e) {
        if ($(e.target).is('.edit-purchase-modal-overlay')) {
            closeEditPurchaseModal();
        }
    });
    
    // Prevent closing when clicking inside modal content
    $(document).on('click', '.edit-purchase-modal-content', function(e) {
        e.stopPropagation();
    });
    
    // Submit edit purchase form
    $('#edit-purchase-submit-btn').on('click', function() {
        var formData = new FormData($('#edit-purchase-form')[0]);
        
        // Collect product data
        $('#edit-order-body :input[name]').each(function() {
            var name = $(this).attr('name');
            if (name) {
                formData.append(name, $(this).val());
            }
        });
        
        // Calculate and add totals
        var totalQty = $('#edit-total-qty').text();
        var totalAmount = parseFloat($('#edit-total-amount').text()) || 0;
        var orderTaxRate = parseFloat($('#edit-order-tax-rate').val()) || 0;
        var orderDiscount = parseFloat($('#edit-order-discount').val()) || 0;
        var shippingCost = parseFloat($('#edit-shipping-cost').val()) || 0;
        var orderTax = (totalAmount - orderDiscount) * (orderTaxRate / 100);
        var grandTotal = totalAmount + orderTax + shippingCost - orderDiscount;
        
        formData.append('total_qty', totalQty);
        formData.append('total_discount', orderDiscount);
        formData.append('total_tax', orderTax);
        formData.append('total_cost', totalAmount);
        formData.append('item', $('#edit-order-body tr').length);
        formData.append('order_tax', orderTax);
        formData.append('grand_total', grandTotal);
        
        $(this).prop('disabled', true).text('Updating...');
        
        $.ajax({
            type: 'POST',
            url: $('#edit-purchase-form').attr('action'),
            data: formData,
            headers: {
                'X-HTTP-Method-Override': 'PUT'
            },
            contentType: false,
            processData: false,
            success: function(response) {
                closeEditPurchaseModal();
                $('#purchase-ajax-alert')
                    .removeClass('alert-danger')
                    .addClass('alert-success')
                    .text('Purchase updated successfully')
                    .show();
                
                if ($.fn.DataTable && $.fn.DataTable.isDataTable('#purchase-table')) {
                    $('#purchase-table').DataTable().ajax.reload(null, false);
                }
            },
            error: function(response) {
                console.error(response);
                var errorMessage = 'Error updating purchase. Please check the form and try again.';
                if(response.responseJSON && response.responseJSON.message) {
                    errorMessage = response.responseJSON.message;
                }
                $('#purchase-ajax-alert')
                    .removeClass('alert-success')
                    .addClass('alert-danger')
                    .text(errorMessage)
                    .show();
            },
            complete: function() {
                $('#edit-purchase-submit-btn').prop('disabled', false).text('Update Purchase');
            }
        });
    });
    
    // ==================== IMPORT PURCHASE MODAL FUNCTIONALITY ====================
    
    function closeImportPurchaseModal() {
        try {
            // Try to close via Bootstrap modal API if initialized as a modal
            $('#import-purchase-modal').modal('hide');
        } catch (e) {}

        // Fallback: hide the custom overlay
        $('#import-purchase-modal').hide();

        // Reset form fields
        if ($('#import-purchase-form').length) {
            $('#import-purchase-form')[0].reset();
        }

        // Ensure any open bootstrap-select dropdowns inside the import modal are closed/reset
        $('#import-purchase-modal .bootstrap-select').removeClass('open show');
        $('#import-purchase-modal .add-purchase-select.selectpicker').each(function () {
            try {
                $(this).selectpicker('refresh');
            } catch (e) {}
        });
    }
    
    // Close import modal handlers
    $('.import-purchase-modal-close, .import-purchase-cancel-btn').on('click', function() {
        closeImportPurchaseModal();
    });
    
    // Close import modal when clicking outside
    $(document).on('click', '.import-purchase-modal-overlay', function(e) {
        if ($(e.target).is('.import-purchase-modal-overlay')) {
            closeImportPurchaseModal();
        }
    });

    // Mirror import sale modal behaviour for dropdowns/backdrop
    $('#import-purchase-modal').on('shown.bs.modal', function() {
        // Match blurred backdrop style used on sale import modal
        $('.modal-backdrop').css({
            'background': 'rgba(10, 10, 10, 0.20)',
            'backdrop-filter': 'blur(4px)',
            '-webkit-backdrop-filter': 'blur(4px)'
        });

        // Initialize/refresh selectpicker instances within the import purchase modal
        $('#import-purchase-modal .add-purchase-select.selectpicker').selectpicker({
            liveSearch: true,
            liveSearchStyle: 'begins',
            style: 'btn-link',
            width: '100%'
        });
    });

    $('#import-purchase-modal').on('hidden.bs.modal', function() {
        // Reset backdrop styling
        $('.modal-backdrop').css({
            'background': '',
            'backdrop-filter': '',
            '-webkit-backdrop-filter': ''
        });

        // Reset form and dropdowns similar to sale import modal
        if ($('#import-purchase-form').length) {
            $('#import-purchase-form')[0].reset();
        }
        $('#import-purchase-modal .add-purchase-select.selectpicker').each(function () {
            try {
                $(this).selectpicker('refresh');
            } catch (e) {}
        });
    });
    
    // Submit import purchase form
    $('#import-purchase-form').on('submit', function(e) {
        e.preventDefault();
        
        var formData = new FormData(this);
        var submitBtn = $(this).find('button[type="submit"]');
        
        submitBtn.prop('disabled', true).text('Importing...');
        
        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                closeImportPurchaseModal();
                $('#purchase-ajax-alert')
                    .removeClass('alert-danger')
                    .addClass('alert-success')
                    .text('Purchase imported successfully')
                    .show();
                
                if ($.fn.DataTable && $.fn.DataTable.isDataTable('#purchase-table')) {
                    $('#purchase-table').DataTable().ajax.reload(null, false);
                }
            },
            error: function(response) {
                console.error(response);
                var errorMessage = 'Error importing purchase. Please check the file and try again.';
                if(response.responseJSON && response.responseJSON.message) {
                    errorMessage = response.responseJSON.message;
                }
                $('#purchase-ajax-alert')
                    .removeClass('alert-success')
                    .addClass('alert-danger')
                    .text(errorMessage)
                    .show();
            },
            complete: function() {
                submitBtn.prop('disabled', false).text('{{ __("file.Import Purchase") }}');
            }
        });
    });


</script>
<script type="text/javascript" src="https://js.stripe.com/v3/"></script>
@endpush

@push('css')
<style>
    /* Purchase Page Header Container */
    .purchase-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
        margin-bottom: 20px;
    }

    /* Purchase Page Title */
    .purchase-page-title {
        align-self: stretch;
        color: var(--text-black-900, #000);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 28px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.56px;
        margin: 0;
        flex: 1;
    }

    /* Purchase Header Buttons Container */
    .purchase-header-buttons {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Purchase Add Button */
    .purchase-add-btn,
    .purchase-import-btn {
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
        text-decoration: none;
    }

    .purchase-add-btn:hover,
    .purchase-import-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
        text-decoration: none;
    }

    .purchase-import-btn {
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        color: var(--Greyscale-900, #030712);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
    }

    .purchase-import-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
        color: var(--Greyscale-900, #030712);
    }

    /* Purchase Navigation Container */
    .purchase-nav-container {
        display: flex;
        padding: 0 20px 16px 20px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
    }

    /* Purchase Navigation Left Side (Search + Filter) */
    .purchase-nav-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Purchase Navigation Right Side (Show Row + Export) */
    .purchase-nav-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Purchase Navigation Dropdown Container */
    .purchase-nav-dropdown {
        position: relative;
    }

    /* Purchase Navigation Dropdown Button */
    .purchase-nav-dropdown-btn {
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
    }

    .purchase-nav-dropdown-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .purchase-nav-dropdown-btn:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Dropdown Icon */
    .purchase-nav-dropdown-icon {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .purchase-nav-dropdown-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Dropdown Text */
    .purchase-nav-dropdown-text {
        white-space: nowrap;
    }

    /* Dropdown Arrow */
    .purchase-nav-dropdown-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .purchase-nav-dropdown-arrow svg {
        width: 20px;
        height: 20px;
    }

    /* Show Row Button - Different text color */
    .purchase-nav-dropdown-btn-show {
        color: var(--text-black-900, #000);
    }

    /* Filter Icon - Smaller size */
    .purchase-nav-filter-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        aspect-ratio: 1/1;
        flex-shrink: 0;
    }

    .purchase-nav-filter-icon svg {
        width: 16px;
        height: 16px;
    }

    /* Purchase Navigation Search Container */
    .purchase-nav-search {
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

    /* Search Icon */
    .purchase-nav-search-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        aspect-ratio: 1/1;
    }

    .purchase-nav-search-icon svg {
        width: 16px;
        height: 16px;
    }

    /* Search Input */
    .purchase-nav-search-input {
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

    .purchase-nav-search-input::placeholder {
        color: var(--Greyscale-300, #99A1AF);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .purchase-nav-search-input:focus {
        outline: none;
    }

    .purchase-nav-search:focus-within {
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Purchase Filter Container */
    .purchase-filter-container {
        position: relative;
    }

    /* Purchase Filter Dropdown */
    .purchase-filter-dropdown {
        display: none;
        position: absolute;
        width: 400px;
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

    .purchase-filter-dropdown.show {
        display: flex;
    }

    /* Filter Form - Full Width */
    #purchase-filter-form {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 0;
    }

    /* Filter Section */
    .purchase-filter-section {
        display: flex;
        padding: 12px;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    /* Filter Section Header */
    .purchase-filter-section-header {
        display: flex;
        padding: 0;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    /* Filter Section Title */
    .purchase-filter-section-title {
        color: var(--text-black-900, #000);
        text-align: center;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        margin: 0;
    }

    /* Filter Date Wrapper */
    .purchase-filter-date-wrapper {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
    }

    /* Filter Date Display */
    .purchase-filter-date-display {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        position: relative;
        align-self: stretch;
    }

    .purchase-filter-daterangepicker {
        flex: 1;
        padding: 8px 40px 8px 12px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: -0.14px;
        cursor: pointer;
        width: 100%;
        align-self: stretch;
    }

    .purchase-filter-daterangepicker:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .purchase-filter-date-icon {
        position: absolute;
        right: 12px;
        pointer-events: none;
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .purchase-filter-date-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Filter Location Wrapper */
    .purchase-filter-location-wrapper {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
        width: 100%;
    }

    /* Filter Location Badges Container */
    .purchase-filter-location-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        width: 100%;
        min-height: 40px;
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        cursor: pointer;
        align-self: stretch;
    }

    /* Filter Location Badge */
    .purchase-filter-location-badge {
        display: flex;
        padding: 4px 8px;
        align-items: center;
        gap: 8px;
        border-radius: 6px;
        border: 1px solid var(--Greyscale-50, #F3F4F6);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    .purchase-filter-badge-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
    }

    .purchase-filter-badge-close {
        color: var(--Greyscale-600, #4B5563);
        cursor: pointer;
        font-size: 16px;
        line-height: 1;
        padding-left: 4px;
        transition: color 0.2s ease;
    }

    .purchase-filter-badge-close:hover {
        color: var(--Greyscale-900, #030712);
    }

    /* Filter Status Wrapper */
    .purchase-filter-status-wrapper {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
        width: 100%;
    }

    .purchase-filter-status-select {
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
    }

    .purchase-filter-status-select:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Filter Submit Button */
    .purchase-filter-submit-btn {
        display: flex;
        height: 40px;
        padding: 0 20px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        border: none;
        background: var(--Primary-500---Base, #2D71F8);
        color: var(--Greyscale-0, #FFF);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        cursor: pointer;
        transition: all 0.2s ease;
        width: 100%;
    }

    .purchase-filter-submit-btn:hover {
        background: #1e5fd8;
    }

    /* Show Row Container */
    .purchase-show-row-container {
        position: relative;
    }

    /* Show Row Dropdown */
    .purchase-show-row-dropdown {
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

    .purchase-show-row-dropdown.show {
        display: flex;
    }

    /* Show Row Option */
    .purchase-show-row-option {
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

    .purchase-show-row-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Show Row Checkmark */
    .purchase-show-row-checkmark {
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

    .purchase-show-row-checkmark svg {
        width: 10.667px;
        height: 10.667px;
    }

    /* Show Row Text */
    .purchase-show-row-text {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    /* Show Row Option - Unchecked State */
    .purchase-show-row-option.unchecked .purchase-show-row-checkmark {
        background: var(--Greyscale-200, #D1D5DB);
    }

    .purchase-show-row-option.unchecked .purchase-show-row-checkmark svg {
        display: none;
    }

    /* Export Container */
    .purchase-export-container {
        position: relative;
    }

    /* Export Dropdown */
    .purchase-export-dropdown {
        display: none;
        position: absolute;
        width: 202px;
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

    .purchase-export-dropdown.show {
        display: flex;
    }

    /* Export Option */
    .purchase-export-option {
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

    .purchase-export-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Export Icon */
    .purchase-export-icon {
        display: flex;
        width: 16px;
        height: 16px;
        padding: 2px 2.667px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .purchase-export-icon svg {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
    }

    /* Specific icon sizes */
    .purchase-export-option[data-export="pdf"] .purchase-export-icon svg {
        width: 12px;
        height: 13px;
    }

    .purchase-export-option[data-export="xlsx"] .purchase-export-icon svg {
        width: 16.007px;
        height: 16.007px;
    }

    .purchase-export-option[data-export="csv"] .purchase-export-icon svg {
        width: 13px;
        height: 10px;
    }

    .purchase-export-option[data-export="print"] .purchase-export-icon svg {
        width: 12.158px;
        height: 12.159px;
    }

    /* Export Text */
    .purchase-export-text {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    /* Table Responsive Container - No border */
    .table-responsive {
        border: none !important;
        box-shadow: none !important;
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
        position: relative;
    }
    
    .modern-table tbody td:last-child,
    .modern-table thead th:last-child {
        overflow: visible;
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

    .modern-table thead th:not(.not-exported) {
        cursor: pointer;
        position: relative;
        user-select: none;
    }

    .modern-table thead th:not(.not-exported):hover {
        background: #f1f3f5;
    }

    .modern-table tbody td {
        padding: 14px 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        font-size: 14px;
        color: #374151;
        vertical-align: middle;
    }

    .modern-table tbody tr {
        transition: background-color 0.15s ease;
    }

    .modern-table tbody tr:hover {
        background: #f9fafb;
    }

    .modern-table tbody tr.selected {
        background: #eff6ff;
    }

    .modern-table tfoot th {
        background: #f8f9fa;
        font-weight: 600;
        padding: 12px 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    /* Checkbox styling */
    .modern-table .checkbox {
        margin: 0;
    }

    .modern-table .checkbox input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: #2d71f8;
    }

    /* Purchase Content Sections */
    .purchase-content-section {
        width: 100%;
    }

    /* Purchase Pagination Container */
    .purchase-pagination-container {
        display: flex;
        padding: 16px 0;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-radius: 0 0 8px 8px;
        position: relative;
    }

    /* Pagination Left - Page Info */
    .purchase-pagination-left {
        display: flex;
        width: 200px;
        align-items: flex-end;
        gap: 10px;
    }

    .purchase-pagination-info {
        color: var(--Greyscale-400, #6A7282);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    /* Pagination Middle - Buttons */
    .purchase-pagination-middle {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    /* Pagination Button Base */
    .purchase-pagination-btn {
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

    .purchase-pagination-btn:hover:not(:disabled) {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .purchase-pagination-btn:disabled {
        background: var(--Greyscale-100, #E5E7EB);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        cursor: not-allowed;
        opacity: 0.6;
    }

    /* Previous/Next Buttons */
    .purchase-pagination-prev,
    .purchase-pagination-next {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .purchase-pagination-prev:disabled {
        background: var(--Greyscale-100, #E5E7EB);
    }

    /* Page Number Buttons */
    .purchase-pagination-page {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .purchase-pagination-page.active {
        border: 1px solid var(--Primary-500---Base, #2D71F8);
        background: var(--Greyscale-0, #FFF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    .purchase-pagination-page:hover:not(.active) {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Pagination Ellipsis */
    .purchase-pagination-ellipsis {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        padding: 0 4px;
    }

    /* Pagination Right - Rows Per Page */
    .purchase-pagination-right {
        display: flex;
        align-items: center;
    }

    .purchase-pagination-rows {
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

    .purchase-pagination-rows:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .purchase-pagination-rows-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
    }

    .purchase-pagination-rows-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .purchase-pagination-rows-arrow svg {
        width: 20px;
        height: 20px;
    }

    /* Hide default DataTables pagination */
    .dataTables_wrapper .dataTables_paginate {
        display: none !important;
    }

    .dataTables_wrapper .dataTables_info {
        display: none !important;
    }

    .dataTables_wrapper .dataTables_length {
        display: none !important;
    }

    /* Hide default DataTables buttons toolbar */
    .dataTables_wrapper .dt-buttons {
        display: none !important;
    }

    /* Hide default DataTables search box */
    .dataTables_wrapper .dataTables_filter {
        display: none !important;
    }

    /* Rows Per Page Dropdown */
    .purchase-pagination-rows-dropdown {
        position: absolute;
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 8px;
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        padding: 4px;
        min-width: 120px;
        z-index: 1000;
    }

    .purchase-pagination-rows-option {
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 6px;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .purchase-pagination-rows-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .purchase-pagination-rows-option.active {
        background: var(--Primary-50, #EFF6FF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    /* ==================== MOBILE CARDS STYLES ==================== */
    
    /* Mobile Cards Container */
    .purchase-cards-mobile {
        display: none;
        width: 100%;
        padding: 0;
        margin-top: 16px;
    }

    /* Mobile Card Item */
    .purchase-card-mobile {
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        border-left: none;
        border-right: none;
        border-radius: 0;
        margin-bottom: 0px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .purchase-card-mobile:first-child {
        border-top: 1px solid #e5e7eb;
    }

    .purchase-card-header {
        display: flex;
        height: 48px;
        min-width: 228px;
        padding: 16px;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-bottom: 1px solid #E5E7EB;
        cursor: pointer;
        user-select: none;
        background: #fff;
        transition: background 0.2s;
    }

    .purchase-card-header:hover {
        background: #f9fafb;
    }

    .purchase-card-icon {
        width: 28px;
        height: 28px;
        border-radius: 999px;
        border: 1px solid #EFEFEF;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }

    .purchase-card-icon svg {
        width: 16px;
        height: 16px;
    }

    .purchase-card-reference {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 1;
        flex: 1 0 0;
        overflow: hidden;
        color: #030712;
        text-overflow: ellipsis;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        margin: 0;
    }

    .purchase-card-arrow {
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .purchase-card-header.expanded .purchase-card-arrow {
        transform: rotate(180deg);
    }

    .purchase-card-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        background: #FFF;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        align-self: stretch;
    }

    .purchase-card-mobile.expanded .purchase-card-content {
        max-height: 1000px;
    }

    .purchase-card-data-row {
        display: flex;
        min-width: 152px;
        padding: 16px;
        justify-content: space-between;
        align-items: flex-start;
        align-self: stretch;
        border-bottom: 1px solid #E5E7EB;
    }

    .purchase-card-label {
        color: #6A7282;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
        flex-shrink: 0;
    }

    .purchase-card-data {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;
        overflow: hidden;
        color: #030712;
        text-overflow: ellipsis;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: 1.4;
        letter-spacing: -0.14px;
        text-align: right;
        flex: 1;
        margin-left: 16px;
    }

    .purchase-card-actions-row {
        display: flex;
        padding: 16px;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-bottom: 1px solid #E5E7EB;
        flex-wrap: wrap;
    }

    .purchase-card-mobile:last-child .purchase-card-actions-row {
        border-bottom: none;
    }

    .purchase-card-action-btn {
        display: flex;
        height: 36px;
        padding: 0 16px;
        justify-content: center;
        align-items: center;
        gap: 6px;
        border-radius: 8px;
        border: 1px solid #E5E7EB;
        background: #fff;
        color: #030712;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .purchase-card-action-btn:hover {
        background: #f3f4f6;
        text-decoration: none;
        color: #030712;
    }

    .purchase-card-action-btn svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .purchase-mobile-pagination {
        display: none;
        padding: 16px;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        background: #fff;
        border-top: 1px solid #e5e7eb;
    }

    .purchase-mobile-pagination-info {
        color: #6A7282;
        font-size: 13px;
        font-weight: 500;
    }

    .purchase-mobile-pagination-buttons {
        display: flex;
        gap: 12px;
        width: 100%;
    }

    .purchase-mobile-pagination-btn {
        flex: 1;
        display: flex;
        height: 40px;
        padding: 0 16px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 8px;
        border: 1px solid #E5E7EB;
        background: #fff;
        color: #030712;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .purchase-mobile-pagination-btn:hover:not(:disabled) {
        background: #f3f4f6;
    }

    .purchase-mobile-pagination-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .purchase-mobile-pagination-btn svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    /* Mobile Responsive Styles */
    @media screen and (max-width: 767px) {
        .purchase-cards-mobile {
            display: block !important; 
            margin-left: -15px;
            margin-right: -15px;
            width: calc(100% + 30px);
            max-width: none;
            margin-top: 16px;
        }

        #purchase-table_wrapper { display: none !important; }
        .purchase-content-section .table-responsive { display: none !important; }
        .purchase-pagination-container { display: none !important; }
        
        .container-fluid {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        .purchase-mobile-pagination {
            display: flex !important;
        }
    }

    @media screen and (min-width: 768px) {
        .purchase-cards-mobile { display: none !important; }
        .purchase-mobile-pagination { display: none !important; }
    }

    @media (max-width: 767px) {
        /* Show mobile cards, hide table */
        .table-responsive {
            display: none !important;
        }

        /* Full width navigation elements */
        .purchase-page-header {
            flex-direction: column;
            align-items: stretch;
            padding: 16px;
            gap: 12px;
        }

        .purchase-page-title {
            font-size: 22px;
            text-align: left;
        }

        .purchase-header-buttons {
            width: 100%;
            display: flex;
            flex-direction: row;
            gap: 8px;
        }

        .purchase-add-btn,
        .purchase-import-btn {
            flex: 1;
            width: 50%;
        }

        .purchase-nav-container {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            padding: 0 16px 16px 16px;
        }

        .purchase-nav-left {
            width: 100%;
            display: flex;
            flex-direction: row;
            gap: 8px;
        }

        .purchase-nav-search {
            flex: 3;
            width: 75%;
        }

        .purchase-filter-container {
            flex: 1;
            width: 25%;
        }

        .purchase-filter-container .purchase-nav-dropdown-btn {
            width: 100%;
            padding: 0 12px;
        }

        .purchase-nav-right {
            flex-direction: column;
            width: 100%;
            gap: 8px;
        }

        .purchase-nav-dropdown {
            width: 100%;
        }

        .purchase-nav-dropdown-btn {
            width: 100%;
            justify-content: center;
        }

        .purchase-show-row-container {
            width: 100%;
        }

        .purchase-export-container {
            width: 100%;
        }

        .purchase-filter-dropdown {
            width: calc(100vw - 32px);
            left: 0;
            right: 0;
        }

        /* Pagination mobile styles */
        .purchase-pagination-container {
            flex-direction: column;
            gap: 12px;
            padding: 16px 0;
        }

        .purchase-pagination-left {
            width: 100%;
            justify-content: center;
        }

        .purchase-pagination-middle {
            width: 100%;
            justify-content: center;
        }

        .purchase-pagination-right {
            width: 100%;
            justify-content: center;
        }

        /* Content section padding */
        .purchase-content-section {
            padding: 0 16px;
        }
    }

    /* ==================== ADD PURCHASE MODAL STYLES ==================== */
    
    /* Modal Backdrop */
    .add-purchase-modal-backdrop {
        position: absolute;
        width: 100%;
        height: 100%;
        background: var(--Overlay, rgba(10, 10, 10, 0.20));
        backdrop-filter: blur(4px);
    }

    /* Modal Container - Positioned at right end */
    .add-purchase-modal-container {
        position: absolute;
        right: 0;
        top: 0;
        width: 100%;
        height: 100%;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        padding: 12px;
        gap: 8px;
        z-index: 1051;
        animation: slideInRight 0.3s ease-out;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
        }
        to {
            transform: translateX(0);
        }
    }

    /* Modal Content */
    .add-purchase-modal-content {
        display: flex;
        width: 560px;
        flex-direction: column;
        align-items: center;
        flex-shrink: 0;
        align-self: stretch;
        border-radius: 16px;
        background: var(--Greyscale-0, #FFF);
        max-height: 100%;
        overflow: hidden;
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        height: 100%;
    }

    /* Modal Header */
    .add-purchase-modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .add-purchase-modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    .add-purchase-modal-close {
        width: 20px;
        height: 20px;
        aspect-ratio: 1/1;
        padding: 0;
        margin: 0;
        border: none;
        background: transparent;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: opacity 0.2s ease;
    }

    .add-purchase-modal-close:hover {
        opacity: 0.7;
    }

    .add-purchase-modal-close svg {
        width: 20px;
        height: 20px;
    }

    /* Steps Banner */
    .add-purchase-steps-banner {
        display: flex;
        padding: 20px 24px;
        justify-content: flex-start;
        align-items: center;
        align-self: stretch;
        background: var(--Primary-50, #EFF5FF);
        gap: 24px;
        overflow-x: auto;
    }

    .add-purchase-step-item {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        opacity: 0.5;
        transition: opacity 0.2s ease;
    }

    .add-purchase-step-item.active,
    .add-purchase-step-item.finished {
        opacity: 1;
    }

    .add-purchase-step-number {
        display: flex;
        width: 28px;
        height: 28px;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Primary-500---Base, #2D71F8);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
    }

    .add-purchase-step-item.active .add-purchase-step-number {
        background: var(--Primary-500---Base, #2D71F8);
        color: #FFF;
        border-color: var(--Primary-500---Base, #2D71F8);
    }

    .add-purchase-step-item.finished .add-purchase-step-number {
        background: #10B981;
        color: #FFF;
        border-color: #10B981;
    }

    .add-purchase-step-text {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        white-space: nowrap;
    }

    /* Step Content */
    .add-purchase-step-content {
        flex: 1 1 auto;
        align-self: stretch;
        overflow-y: auto;
        min-height: 0;
    }

    /* Form Styles */
    .add-purchase-form {
        display: flex;
        padding: 24px;
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
        flex: 1 0 0;
        align-self: stretch;
    }

    .add-purchase-form-group {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
    }

    .add-purchase-form-row {
        display: flex;
        gap: 16px;
        align-self: stretch;
    }

    .add-purchase-form-half {
        flex: 1;
    }

    .add-purchase-label {
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .add-purchase-select{
        padding: 0 !important;
    }

    .add-purchase-input,
    .add-purchase-select,
    .add-purchase-textarea {
        display: flex;
        height: 44px;
        padding: 8px 12px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.14px;
        width: 100%;
    }

    .add-purchase-input:focus,
    .add-purchase-select:focus,
    .add-purchase-textarea:focus {
        outline: none;
        border-color: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .add-purchase-textarea {
        height: auto;
        min-height: 80px;
        resize: vertical;
        padding: 12px;
    }

    .add-purchase-hint {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
    }

    .add-purchase-file-input {
        padding: 8px 12px;
        cursor: pointer;
    }

    /* Search Wrapper */
    .add-purchase-search-wrapper {
        display: flex;
        align-items: center;
        position: relative;
        width: 100%;
    }

    .add-purchase-search-icon {
        position: absolute;
        left: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }

    .add-purchase-search-input {
        padding-left: 40px;
    }

    /* Products Table */
    .add-purchase-products-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .add-purchase-products-table {
        width: 100%;
        border-collapse: collapse;
    }

    .add-purchase-products-table th,
    .add-purchase-products-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
    }

    .add-purchase-products-table th {
        background: var(--Greyscale-50, #F3F4F6);
        font-weight: 600;
        color: var(--Greyscale-700, #374151);
    }

    .add-purchase-products-table td {
        color: var(--Greyscale-900, #030712);
    }

    .add-purchase-products-table tbody tr:last-child td {
        border-bottom: none;
    }

    .add-purchase-products-table tfoot {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .add-purchase-products-table tfoot td {
        font-weight: 600;
        border-bottom: none;
    }

    .add-purchase-product-qty-input {
        width: 70px;
        height: 32px;
        padding: 4px 8px;
        border-radius: 6px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        text-align: center;
        font-size: 13px;
    }

    .add-purchase-product-remove-btn {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        border: 1px solid #FEE2E2;
        background: #FEF2F2;
        color: #DC2626;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .add-purchase-product-remove-btn:hover {
        background: #FEE2E2;
        border-color: #FECACA;
    }

    /* Empty Products State */
    .add-purchase-empty-products {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 48px 24px;
        text-align: center;
        border-radius: 10px;
        border: 2px dashed var(--Greyscale-200, #D1D5DB);
        background: var(--Greyscale-50, #F3F4F6);
    }

    .add-purchase-empty-icon {
        margin-bottom: 16px;
    }

    .add-purchase-empty-text {
        color: var(--Greyscale-500, #6B7280);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        margin: 0;
    }

    /* Summary Card */
    .add-purchase-summary-card {
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding: 16px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-50, #F3F4F6);
        width: 100%;
    }

    .add-purchase-summary-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 600;
        margin: 0 0 8px 0;
    }

    .add-purchase-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .add-purchase-summary-row span {
        color: var(--Greyscale-600, #4B5563);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
    }

    .add-purchase-summary-row span:last-child {
        color: var(--Greyscale-900, #030712);
        font-weight: 500;
    }

    .add-purchase-grand-total-card {
        background: var(--Primary-50, #EFF5FF);
        border-color: var(--Primary-100, #DBEAFE);
    }

    .add-purchase-grand-total {
        padding-top: 12px;
        border-top: 1px solid var(--Primary-100, #DBEAFE);
        margin-top: 4px;
    }

    .add-purchase-grand-total span {
        font-weight: 600 !important;
        font-size: 16px !important;
    }

    .add-purchase-grand-total span:last-child {
        color: var(--Primary-500---Base, #2D71F8) !important;
    }

    /* Modal Footer */
    .add-purchase-modal-footer {
        display: flex;
        padding: 20px 24px;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .add-purchase-back-btn {
        display: flex;
        height: 44px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .add-purchase-back-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .add-purchase-continue-btn {
        display: flex;
        height: 44px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
        background: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
        color: var(--Greyscale-0, #FFF);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        border: none;
        border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
        cursor: pointer;
        transition: all 0.2s ease;
        flex: 1;
        max-width: 200px;
    }

    .add-purchase-continue-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    .add-purchase-continue-btn:disabled {
        background: var(--Greyscale-200, #D1D5DB);
        box-shadow: none;
        cursor: not-allowed;
    }

    /* Bootstrap Select Styling for Modal */
    #add-purchase-modal .bootstrap-select {
        width: 100% !important;
    }

    /* Fix: bootstrap-select wrapper inherits `.add-purchase-select` and gets a second border/padding */
    #add-purchase-modal .bootstrap-select.add-purchase-select {
        display: block;
        height: auto;
        padding: 0;
        border: none;
        background: transparent;
        box-shadow: none;
    }

    #add-purchase-modal .bootstrap-select > .dropdown-toggle {
        display: flex;
        height: 44px;
        padding: 8px 48px 8px 12px;
        align-items: center;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB) !important;
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    #add-purchase-modal .bootstrap-select > .dropdown-toggle:focus {
        outline: none;
        border-color: var(--Primary-500---Base, #2D71F8) !important;
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    #add-purchase-modal .bootstrap-select .filter-option {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 400;
    }

    #add-purchase-modal .bootstrap-select .dropdown-toggle::after {
        display: none;
    }

    /* Hide default modal backdrop */
    #add-purchase-modal + .modal-backdrop {
        display: none !important;
    }

    /* Mobile Responsive for Modal */
    @media (max-width: 767px) {
        .add-purchase-modal-content {
            width: 100%;
            border-radius: 16px 16px 0 0;
        }

        .add-purchase-modal-container {
            padding: 0;
            align-items: flex-end;
        }

        .add-purchase-steps-banner {
            padding: 16px;
            gap: 16px;
        }

        .add-purchase-step-text {
            display: none;
        }

        .add-purchase-form {
            padding: 16px;
            gap: 16px;
        }

        .add-purchase-form-row {
            flex-direction: column;
            gap: 16px;
        }

        .add-purchase-modal-footer {
            padding: 16px;
        }

        .add-purchase-continue-btn {
            max-width: none;
        }
    }

    /* ==================== PURCHASE DETAILS MODAL STYLES ==================== */

    /* Modal Overlay */
    .purchase-details-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(10, 10, 10, 0.20);
        backdrop-filter: blur(4px);
        z-index: 1051;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        animation: fadeIn 0.3s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    /* Modal Container */
    .purchase-details-modal-container {
        width: 100%;
        max-width: 900px;
        max-height: 90vh;
        animation: slideInScale 0.3s ease-out;
    }

    @keyframes slideInScale {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* Modal Content */
    .purchase-details-modal-content {
        background: var(--Greyscale-0, #FFF);
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(149, 157, 165, 0.25);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        max-height: 90vh;
    }

    /* Modal Header */
    .purchase-details-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 24px 32px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .purchase-details-modal-header-content {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .purchase-details-modal-icon {
        display: flex;
        width: 48px;
        height: 48px;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: var(--Primary-50, #EFF5FF);
        flex-shrink: 0;
    }

    .purchase-details-modal-title-section {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .purchase-details-modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 20px;
        font-weight: 600;
        line-height: 120%;
        letter-spacing: -0.4px;
        margin: 0;
    }

    .purchase-details-modal-subtitle {
        color: var(--Greyscale-600, #4B5563);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: -0.14px;
        margin: 0;
    }

    .purchase-details-modal-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .purchase-details-print-btn {
        display: flex;
        height: 36px;
        padding: 0 16px;
        align-items: center;
        gap: 8px;
        border-radius: 8px;
        border: 1px solid var(--Greyscale-200, #D1D5DB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-700, #374151);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .purchase-details-print-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-300, #9CA3AF);
        color: var(--Greyscale-900, #030712);
    }

    .purchase-details-close-btn {
        display: flex;
        width: 36px;
        height: 36px;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: 1px solid var(--Greyscale-200, #D1D5DB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-500, #6B7280);
        cursor: pointer;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .purchase-details-close-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-300, #9CA3AF);
        color: var(--Greyscale-700, #374151);
    }

    /* Modal Body */
    .purchase-details-modal-body {
        padding: 32px;
        overflow-y: auto;
        flex: 1;
    }

    /* Info Grid */
    .purchase-details-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }

    /* Info Card */
    .purchase-details-info-card {
        background: var(--Greyscale-50, #F3F4F6);
        border-radius: 12px;
        padding: 20px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .purchase-details-info-card-title {
        color: var(--Greyscale-600, #4B5563);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin: 0 0 12px 0;
    }

    .purchase-details-info-card-content {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.16px;
        margin: 0;
    }

    /* Products Section */
    .purchase-details-products-section {
        margin-bottom: 32px;
    }

    .purchase-details-section-header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
    }

    .purchase-details-section-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-weight: 600;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    .purchase-details-section-divider {
        flex: 1;
        height: 1px;
        background: var(--Greyscale-200, #D1D5DB);
    }

    /* Products Table Container */
    .purchase-details-products-table-container {
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        overflow: hidden;
        background: var(--Greyscale-0, #FFF);
    }

    .purchase-details-products-table {
        width: 100%;
        border-collapse: collapse;
    }

    .purchase-details-table-header {
        background: var(--Greyscale-50, #F3F4F6);
        color: var(--Greyscale-700, #374151);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 600;
        line-height: 150%;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        padding: 16px 20px;
        text-align: left;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .purchase-details-products-table tbody td {
        padding: 16px 20px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: -0.14px;
    }

    .purchase-details-products-table tbody tr:last-child td {
        border-bottom: none;
    }

    .purchase-details-products-table tbody tr:hover td {
        background: var(--Greyscale-25, #FCFCFD);
    }

    /* Footer Summary */
    .purchase-details-footer {
        background: var(--Greyscale-50, #F3F4F6);
        border-radius: 12px;
        padding: 24px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .purchase-details-footer-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .purchase-details-footer-row:last-child {
        margin-bottom: 0;
        padding-top: 12px;
        border-top: 1px solid var(--Greyscale-200, #D1D5DB);
    }

    .purchase-details-footer-label {
        color: var(--Greyscale-600, #4B5563);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.14px;
    }

    .purchase-details-footer-value {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.14px;
    }

    .purchase-details-footer-row:last-child .purchase-details-footer-label,
    .purchase-details-footer-row:last-child .purchase-details-footer-value {
        font-weight: 600;
        font-size: 16px;
    }

    /* Mobile Responsive for Purchase Details Modal */
    @media (max-width: 767px) {
        .purchase-details-modal-overlay {
            padding: 0;
            align-items: flex-end;
        }

        .purchase-details-modal-container {
            max-width: 100%;
            max-height: 100vh;
        }

        .purchase-details-modal-content {
            border-radius: 16px 16px 0 0;
            max-height: 100vh;
        }

        .purchase-details-modal-header {
            padding: 20px 24px;
        }

        .purchase-details-modal-body {
            padding: 24px 20px;
        }

        .purchase-details-info-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .purchase-details-modal-actions {
            gap: 8px;
        }

        .purchase-details-print-btn {
            display: none;
        }

        .purchase-details-section-header {
            gap: 12px;
        }

        .purchase-details-section-title {
            font-size: 16px;
        }

        .purchase-details-products-table-container {
            overflow-x: auto;
        }

        .purchase-details-products-table {
            min-width: 800px;
        }

        .purchase-details-table-header,
        .purchase-details-products-table tbody td {
            padding: 12px 16px;
            font-size: 13px;
        }

        .purchase-details-footer {
            padding: 20px;
        }
    }

    /* ==================== 3 DOTS BUTTON STYLES ==================== */
    .dropdown-toggle .fa-ellipsis-h {
        font-size: 14px;
    }

    /* Remove Bootstrap dropdown caret */
    .dropdown-toggle::after {
        display: none !important;
    }

    /* ==================== EDIT PURCHASE MODAL STYLES ==================== */
    .edit-purchase-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(10, 10, 10, 0.20);
        backdrop-filter: blur(4px);
        z-index: 1051;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .edit-purchase-modal-container {
        width: 100%;
        max-width: 900px;
        max-height: 90vh;
        margin: auto;
    }

    .edit-purchase-modal-content {
        background: var(--Greyscale-0, #FFF);
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(149, 157, 165, 0.25);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        max-height: 90vh;
    }

    .edit-purchase-modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .edit-purchase-modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    .edit-purchase-modal-close {
        width: 20px;
        height: 20px;
        aspect-ratio: 1/1;
        padding: 0;
        margin: 0;
        border: none;
        background: transparent;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: opacity 0.2s ease;
    }

    .edit-purchase-modal-close:hover {
        opacity: 0.7;
    }

    .edit-purchase-modal-body {
        flex: 1 1 auto;
        align-self: stretch;
        overflow-y: auto;
        min-height: 0;
        padding: 24px;
    }

    /* Edit modal field spacing */
    .edit-purchase-modal-body .add-purchase-form-group {
        margin-bottom: 15px;
    }

    .edit-purchase-modal-body .add-purchase-form-group:last-child {
        margin-bottom: 0;
    }

    .edit-purchase-modal-footer {
        display: flex;
        padding: 20px 24px;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    /* ==================== IMPORT PURCHASE MODAL STYLES ==================== */
    .import-purchase-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(10, 10, 10, 0.20);
        backdrop-filter: blur(4px);
        z-index: 1051;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .import-purchase-modal-container {
        width: 100%;
        max-width: 700px;
        max-height: 90vh;
        margin: auto;
    }

    .import-purchase-modal-content {
        background: var(--Greyscale-0, #FFF);
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(149, 157, 165, 0.25);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        max-height: 90vh;
    }

    .import-purchase-modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .import-purchase-modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    .import-purchase-modal-close {
        width: 20px;
        height: 20px;
        aspect-ratio: 1/1;
        padding: 0;
        margin: 0;
        border: none;
        background: transparent;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: opacity 0.2s ease;
    }

    .import-purchase-modal-close:hover {
        opacity: 0.7;
    }

    .import-purchase-modal-body {
        flex: 1 1 auto;
        align-self: stretch;
        overflow-y: auto;
        min-height: 0;
        padding: 24px;
    }

    /* Import modal field spacing */
    .import-purchase-modal-body .add-purchase-form-group {
        margin-bottom: 15px;
    }

    .import-purchase-modal-body .add-purchase-form-group:last-child {
        margin-bottom: 0;
    }

    .import-purchase-modal-footer {
        display: flex;
        padding: 20px 24px;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    /* Mobile Responsive for Modals */
    @media (max-width: 767px) {
        .edit-purchase-modal-overlay,
        .import-purchase-modal-overlay {
            padding: 0;
            align-items: flex-end;
        }

        .edit-purchase-modal-container,
        .import-purchase-modal-container {
            max-width: 100%;
            max-height: 100vh;
        }

        .edit-purchase-modal-content,
        .import-purchase-modal-content {
            border-radius: 16px 16px 0 0;
            max-height: 100vh;
        }
    }
</style>
@endpush
