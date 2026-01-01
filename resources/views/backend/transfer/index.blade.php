@extends('backend.layout.main') @section('content')

<x-success-message key="message" />
<x-error-message key="not_permitted" />


<!-- AJAX success/error banner (used by Add Transfer modal) -->
<div id="transfer-ajax-alert" class="alert" style="display:none; margin: 12px 20px 0;"></div>

<section style="padding:0;">

    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">MENU</a>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">STOCK TRANSFER</span>
    </div>
    
    <div class="container-fluid">
        <!-- Main Transfer Container -->
        <div class="transfer-main-container">
            <!-- Transfer Page Header Container -->
            <div class="transfer-page-header">
                <div class="transfer-page-header-content">
                    <h1 class="transfer-page-title">Stock Transfer</h1>
                </div>
                @if(in_array("transfers-add", $all_permission))
                    <button type="button" class="btn transfer-add-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M4.16663 10H15.8333" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10 4.16666V15.8333" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Add Transfer</span>
                    </button>
                @endif
            </div>
        
            <!-- Transfer Navigation Container -->
            <div class="transfer-nav-container">
                <div class="transfer-nav-right">
                <!-- Search Input -->
                <div class="transfer-nav-search">
                    <span class="transfer-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="transfer-nav-search-input" placeholder="Search by name or ID">
                </div>
                
                <!-- Filter Button -->
                <div class="transfer-nav-dropdown transfer-filter-container">
                    <button class="transfer-nav-dropdown-btn transfer-nav-filter-btn" type="button" id="transfer-filter-btn">
                        <span class="transfer-nav-filter-icon">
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
                        <span class="transfer-nav-dropdown-text">Filter</span>
                    </button>
                    
                    <!-- Filter Dropdown -->
                    <div class="transfer-filter-dropdown" id="transfer-filter-dropdown">
                        {!! Form::open(['route' => 'transfers.index', 'method' => 'get', 'id' => 'transfer-filter-form']) !!}
                        <!-- Filter by Date Section -->
                        <div class="transfer-filter-section">
                            <div class="transfer-filter-section-header">
                                <h4 class="transfer-filter-section-title">Filter by Date</h4>
            </div>
                            <div class="transfer-filter-date-wrapper">
                                <div class="transfer-filter-date-display">
                                    <input type="text" class="transfer-filter-daterangepicker form-control" value="{{$starting_date}} To {{$ending_date}}" required />
                                <input type="hidden" name="starting_date" value="{{$starting_date}}" />
                                <input type="hidden" name="ending_date" value="{{$ending_date}}" />
                                    <span class="transfer-filter-date-icon">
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
                        
                        <!-- Filter by From Warehouse Section -->
                        <div class="transfer-filter-section @if(\Auth::user()->role_id > 2){{'d-none'}}@endif">
                            <div class="transfer-filter-section-header">
                                <h4 class="transfer-filter-section-title">Filter by From Warehouse</h4>
                </div>
                            <div class="transfer-filter-location-wrapper">
                                <div class="transfer-filter-location-badges" id="transfer-filter-from-badges">
                                    @if($from_warehouse_id == 0)
                                        <span class="transfer-filter-location-badge" data-value="0">
                                            <span class="transfer-filter-badge-text">{{__('db.All Warehouse')}}</span>
                                            <span class="transfer-filter-badge-close">×</span>
                                        </span>
                                    @else
                                @foreach($lims_warehouse_list as $warehouse)
                                    @if($warehouse->id == $from_warehouse_id)
                                                <span class="transfer-filter-location-badge" data-value="{{$warehouse->id}}">
                                                    <span class="transfer-filter-badge-text">{{$warehouse->name}}</span>
                                                    <span class="transfer-filter-badge-close">×</span>
                                                </span>
                                    @endif
                                        @endforeach
                                    @endif
                                </div>
                                <select id="transfer-filter-from-warehouse-id" name="from_warehouse_id" class="selectpicker form-control transfer-filter-warehouse-select" data-live-search="true" data-live-search-style="begins" style="display: none;">
                                    <option value="0" @if($from_warehouse_id == 0) selected @endif>{{__('db.All Warehouse')}}</option>
                                    @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}" @if($warehouse->id == $from_warehouse_id) selected @endif>{{$warehouse->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                        
                        <!-- Filter by To Warehouse Section -->
                        <div class="transfer-filter-section @if(\Auth::user()->role_id > 2){{'d-none'}}@endif">
                            <div class="transfer-filter-section-header">
                                <h4 class="transfer-filter-section-title">Filter by To Warehouse</h4>
                </div>
                            <div class="transfer-filter-location-wrapper">
                                <div class="transfer-filter-location-badges" id="transfer-filter-to-badges">
                                    @if($to_warehouse_id == 0)
                                        <span class="transfer-filter-location-badge" data-value="0">
                                            <span class="transfer-filter-badge-text">{{__('db.All Warehouse')}}</span>
                                            <span class="transfer-filter-badge-close">×</span>
                                        </span>
                                    @else
                                @foreach($lims_warehouse_list as $warehouse)
                                    @if($warehouse->id == $to_warehouse_id)
                                                <span class="transfer-filter-location-badge" data-value="{{$warehouse->id}}">
                                                    <span class="transfer-filter-badge-text">{{$warehouse->name}}</span>
                                                    <span class="transfer-filter-badge-close">×</span>
                                                </span>
                                    @endif
                                        @endforeach
                                    @endif
                                </div>
                                <select id="transfer-filter-to-warehouse-id" name="to_warehouse_id" class="selectpicker form-control transfer-filter-warehouse-select" data-live-search="true" data-live-search-style="begins" style="display: none;">
                                    <option value="0" @if($to_warehouse_id == 0) selected @endif>{{__('db.All Warehouse')}}</option>
                                    @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}" @if($warehouse->id == $to_warehouse_id) selected @endif>{{$warehouse->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                        
                        <!-- Filter Submit Button -->
                        <div class="transfer-filter-section">
                            <button type="submit" class="transfer-filter-submit-btn">Apply Filter</button>
                </div>
                        {!! Form::close() !!}
                    </div>
                </div>
                
                <!-- Show Row Dropdown -->
                <div class="transfer-nav-dropdown transfer-show-row-container">
                    <button class="transfer-nav-dropdown-btn transfer-nav-dropdown-btn-show" type="button" id="transfer-show-row-btn" style="width:100%">
                        <span class="transfer-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="transfer-nav-dropdown-text">Show Row</span>
                        <span class="transfer-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Show Row Dropdown Menu -->
                    <div class="transfer-show-row-dropdown" id="transfer-show-row-dropdown">
                        <div class="transfer-show-row-option" data-column="all">
                            <span class="transfer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="transfer-show-row-text">Show all</span>
            </div>
                        <div class="transfer-show-row-option" data-column="date">
                            <span class="transfer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="transfer-show-row-text">Date</span>
        </div>
                        <div class="transfer-show-row-option" data-column="reference">
                            <span class="transfer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="transfer-show-row-text">Reference</span>
    </div>
                        <div class="transfer-show-row-option" data-column="from_warehouse">
                            <span class="transfer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="transfer-show-row-text">From Warehouse</span>
                        </div>
                        <div class="transfer-show-row-option" data-column="to_warehouse">
                            <span class="transfer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="transfer-show-row-text">To Warehouse</span>
                        </div>
                        <div class="transfer-show-row-option" data-column="total_cost">
                            <span class="transfer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="transfer-show-row-text">Product Cost</span>
                        </div>
                        <div class="transfer-show-row-option" data-column="total_tax">
                            <span class="transfer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="transfer-show-row-text">Product Tax</span>
                        </div>
                        <div class="transfer-show-row-option" data-column="grand_total">
                            <span class="transfer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="transfer-show-row-text">Grand Total</span>
                        </div>
                        <div class="transfer-show-row-option" data-column="status">
                            <span class="transfer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="transfer-show-row-text">Status</span>
                        </div>
                        <div class="transfer-show-row-option" data-column="is_sent">
                            <span class="transfer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="transfer-show-row-text">Email Sent</span>
                        </div>
                        <div class="transfer-show-row-option" data-column="actions">
                            <span class="transfer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="transfer-show-row-text">Actions</span>
                        </div>
                    </div>
                </div>
                
                <!-- Export/Print List Dropdown -->
                <div class="transfer-nav-dropdown transfer-export-container">
                    <button class="transfer-nav-dropdown-btn" type="button" id="transfer-export-btn" style="width:100%">
                        <span class="transfer-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="transfer-nav-dropdown-text">Export/Print List</span>
                        <span class="transfer-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Export Dropdown Menu -->
                    <div class="transfer-export-dropdown" id="transfer-export-dropdown">
                        <div class="transfer-export-option" data-export="pdf">
                            <span class="transfer-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="transfer-export-text">Export as .PDF</span>
                        </div>
                        <div class="transfer-export-option" data-export="xlsx">
                            <span class="transfer-export-icon">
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
                            <span class="transfer-export-text">Export as .XLSX</span>
                        </div>
                        <div class="transfer-export-option" data-export="csv">
                            <span class="transfer-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                    <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                </svg>
                            </span>
                            <span class="transfer-export-text">Export as .CSV</span>
                        </div>
                        <div class="transfer-export-option" data-export="print">
                            <span class="transfer-export-icon">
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
                            <span class="transfer-export-text">Print Transfer List</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
            </div>
            
            <!-- Transfer List Content -->
            <div class="transfer-content-section" id="transfer-list-content">
                    <div class="transfer-cards-mobile">
                        <!-- Dynamic cards will be injected here -->
                    </div>
                    <div class="table-responsive desktop-only">
                        <table id="transfer-table" class="table transfer-list modern-table" style="width: 100%">
            <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>{{__('db.date')}}</th>
                    <th>{{__('db.reference')}} No</th>
                    <th>{{__('db.Warehouse')}}({{__('db.From')}})</th>
                    <th>{{__('db.Warehouse')}}({{__('db.To')}})</th>
                    <th>{{__('db.product')}} {{__('db.Cost')}}</th>
                    <th>{{__('db.product')}} {{__('db.Tax')}}</th>
                    <th>{{__('db.grand total')}}</th>
                    <th>{{__("db.Status")}}</th>
                    <th>{{__('db.Email Sent')}}</th>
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
            </tfoot>
                        </table>
                    </div>
                    
                    <!-- Pagination Container -->
                    <div class="transfer-pagination-container">
                        <!-- Left: Page Info -->
                        <div class="transfer-pagination-left">
                            <span class="transfer-pagination-info">Page 1 of 1</span>
                        </div>
                        
                        <!-- Middle: Pagination Buttons -->
                        <div class="transfer-pagination-middle">
                            <button class="transfer-pagination-btn transfer-pagination-prev" type="button" disabled>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                            <!-- Page numbers will be dynamically generated -->
                            <button class="transfer-pagination-btn transfer-pagination-next" type="button">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                        
                        <!-- Right: Rows Per Page -->
                        <div class="transfer-pagination-right">
                            <div class="transfer-pagination-rows">
                                <span class="transfer-pagination-rows-text">10 data per row</span>
                                <span class="transfer-pagination-rows-arrow">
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

<div id="transfer-details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
      <div class="modal-content">
        <div class="container mt-3 pb-2 border-bottom">
            <div class="row">
                <div class="col-md-6 d-print-none">
                    <button id="print-btn" type="button" class="btn btn-default btn-sm"><i class="dripicons-print"></i> {{__('db.Print')}}</button>
                </div>
                <div class="col-md-6 d-print-none">
                    <button type="button" id="close-btn" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                </div>
                <div class="col-md-12">
                    <h3 id="exampleModalLabel" class="modal-title text-center container-fluid">{{$general_setting->site_title}}</h3>
                </div>
                <div class="col-md-12 text-center">
                    <i style="font-size: 15px;">{{__('db.Transfer Details')}}</i>
                </div>
            </div>
        </div>
            <div id="transfer-content" class="modal-body">
            </div>
            <br>
            <table class="table table-bordered product-transfer-list">
                <thead>
                    <th>#</th>
                    <th>{{__('db.product')}}</th>
                    <th>{{__('db.Batch No')}}</th>
                    <th>Qty</th>
                    <th>{{__('db.Unit Cost')}}</th>
                    <th>{{__('db.Tax')}}</th>
                    <th>{{__('db.Subtotal')}}</th>
                </thead>
                <tbody>
                </tbody>
            </table>
            <div id="transfer-footer" class="modal-body"></div>
      </div>
    </div>
</div>

<!-- Mobile Bottom Sheet Modal - Actions -->
<div class="mobile-bottom-sheet" id="mobile-transfer-actions-drawer">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title">Transfer Actions</h3>
            <button type="button" class="mobile-bottom-sheet-close" onclick="closeMobileBottomSheet('mobile-transfer-actions-drawer')">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6L18 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-bottom-sheet-body">
            <div id="mobile-actions-container">
                <!-- Actions will be dynamically injected here -->
            </div>
        </div>
    </div>
</div>

<!-- Add Transfer Modal -->
<div id="add-transfer-modal" tabindex="-1" role="dialog" aria-labelledby="addTransferModalLabel" aria-hidden="true" class="modal fade text-left">
    <div class="add-transfer-modal-backdrop"></div>
    <div class="add-transfer-modal-container">
        <div class="add-transfer-modal-content">
            <!-- Modal Header -->
            <div class="add-transfer-modal-header">
                <h5 class="add-transfer-modal-title">Add New Transfer</h5>
                <button type="button" class="add-transfer-modal-close" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <!-- Steps Banner -->
            <div class="add-transfer-steps-banner">
                <div class="add-transfer-step-item active">
                    <span class="add-transfer-step-number">1</span>
                    <span class="add-transfer-step-text">Transfer Details</span>
                </div>
                <div class="add-transfer-step-item">
                    <span class="add-transfer-step-number">2</span>
                    <span class="add-transfer-step-text">Add Products</span>
                </div>
                <div class="add-transfer-step-item">
                    <span class="add-transfer-step-number">3</span>
                    <span class="add-transfer-step-text">Finalize</span>
                </div>
            </div>
            
            <!-- Step 1: Transfer Details -->
            <div class="add-transfer-step-content" id="transfer-step-1">
                <form class="add-transfer-form" id="add-transfer-form">
                    @csrf
                    <div class="add-transfer-form-group">
                        <label class="add-transfer-label">{{__('db.date')}}</label>
                        <input type="text" name="created_at" class="add-transfer-input date transfer-date-picker" placeholder="{{__('db.Choose date')}}"/>
                    </div>
                    
                    <div class="add-transfer-form-group">
                        <label class="add-transfer-label">{{__('db.From Warehouse')}} *</label>
                        <select required name="from_warehouse_id" class="add-transfer-select selectpicker" data-live-search="true" data-live-search-placeholder="Search warehouses..." data-selected-text-format="count > 3" data-size="10" id="modal-from-warehouse-id" title="Select from warehouse...">
                            <option value="">Select From Warehouse</option>
                            @foreach($lims_warehouse_list as $warehouse)
                            <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="add-transfer-form-group">
                        <label class="add-transfer-label">{{__('db.To Warehouse')}} *</label>
                        <select required name="to_warehouse_id" class="add-transfer-select selectpicker" data-live-search="true" data-live-search-placeholder="Search warehouses..." data-selected-text-format="count > 3" data-size="10" id="modal-to-warehouse-id" title="Select to warehouse...">
                            <option value="">Select To Warehouse</option>
                            @foreach($lims_warehouse_list as $warehouse)
                            <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="add-transfer-form-group">
                        <label class="add-transfer-label">Status</label>
                        <select name="status" class="add-transfer-select selectpicker" data-size="5">
                            <option value="1" data-icon="fa fa-check-circle" style="color: #10B981;">{{__('db.Completed')}}</option>
                            <option value="2" data-icon="fa fa-clock-o" style="color: #F59E0B;">{{__('db.Pending')}}</option>
                            <option value="3" data-icon="fa fa-paper-plane" style="color: #3B82F6;">{{__('db.Sent')}}</option>
                        </select>
                    </div>
                    
                    <div class="add-transfer-form-group">
                        <label class="add-transfer-label">{{__('db.Attach Document')}}</label>
                        <input type="file" name="document" class="add-transfer-input add-transfer-file-input">
                        <small class="add-transfer-hint">Only jpg, jpeg, png, gif, pdf, csv, docx, xlsx and txt file is supported</small>
                    </div>
                </form>
            </div>
            
            <!-- Step 2: Add Products -->
            <div class="add-transfer-step-content" id="transfer-step-2" style="display: none;">
                <div class="add-transfer-form">
                    <div class="add-transfer-form-group">
                        <label class="add-transfer-label">{{__('db.Select Product')}}</label>
                        <div class="add-transfer-search-wrapper">
                            <span class="add-transfer-search-icon">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7.33333 12.6667C10.2789 12.6667 12.6667 10.2789 12.6667 7.33333C12.6667 4.38781 10.2789 2 7.33333 2C4.38781 2 2 4.38781 2 7.33333C2 10.2789 4.38781 12.6667 7.33333 12.6667Z" stroke="#6B7280" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M14 14L11 11" stroke="#6B7280" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <input type="text" id="modal-transfer-product-search" class="add-transfer-input add-transfer-search-input" placeholder="{{__('db.Please type product code and select')}}">
                        </div>
                    </div>
                    
                    <div class="add-transfer-products-table-wrapper">
                        <table class="add-transfer-products-table" id="modal-transfer-order-table">
                            <thead>
                                <tr>
                                    <th>{{__('db.name')}}</th>
                                    <th>{{__('db.Quantity')}}</th>
                                    <th>{{__('db.Batch No')}}</th>
                                    <th>{{__('db.Net Unit Cost')}}</th>
                                    <th>{{__('db.Subtotal')}}</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="modal-transfer-order-body">
                                <!-- Products will be added dynamically -->
                            </tbody>
                            <tfoot>
                                <tr class="add-transfer-totals-row">
                                    <td><strong>{{__('db.Total')}}</strong></td>
                                    <td id="modal-transfer-total-qty">0</td>
                                    <td></td>
                                    <td></td>
                                    <td id="modal-transfer-total-amount">0.00</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="add-transfer-empty-products" id="modal-transfer-empty-products">
                        <div class="add-transfer-empty-icon">
                            <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M40 20V14C40 12.8954 39.1046 12 38 12H10C8.89543 12 8 12.8954 8 14V34C8 35.1046 8.89543 36 10 36H20" stroke="#D1D5DB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8 18H40" stroke="#D1D5DB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="34" cy="34" r="8" stroke="#D1D5DB" stroke-width="2"/>
                                <path d="M34 30V38" stroke="#D1D5DB" stroke-width="2" stroke-linecap="round"/>
                                <path d="M30 34H38" stroke="#D1D5DB" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <p class="add-transfer-empty-text">No products added yet. Use the search bar above to add products.</p>
                    </div>
                </div>
            </div>
            
            <!-- Step 3: Finalize -->
            <div class="add-transfer-step-content" id="transfer-step-3" style="display: none;">
                <div class="add-transfer-form">
                    <div class="add-transfer-form-group">
                        <label class="add-transfer-label">{{__('db.Shipping Cost')}}</label>
                        <input type="number" name="shipping_cost" id="modal-transfer-shipping-cost" class="add-transfer-input" step="any" placeholder="0.00"/>
                    </div>
                    
                    <div class="add-transfer-form-group">
                        <label class="add-transfer-label">{{__('db.Note')}}</label>
                        <textarea rows="5" class="add-transfer-textarea" name="note" id="modal-transfer-note" placeholder="Any additional notes..."></textarea>
                    </div>
                    
                    <!-- Summary Table -->
                    <div class="add-transfer-summary-card">
                        <h4 class="add-transfer-summary-title">Transfer Summary</h4>
                        <div class="add-transfer-summary-row">
                            <span>Total Items</span>
                            <span id="modal-transfer-summary-items">0 (0)</span>
                        </div>
                        <div class="add-transfer-summary-row">
                            <span>Product Cost</span>
                            <span id="modal-transfer-summary-subtotal">0.00</span>
                        </div>
                        <div class="add-transfer-summary-row">
                            <span>Shipping Cost</span>
                            <span id="modal-transfer-summary-shipping">0.00</span>
                        </div>
                        <div class="add-transfer-summary-row add-transfer-grand-total">
                            <span>Grand Total</span>
                            <span id="modal-transfer-summary-grand-total">0.00</span>
                        </div>
                    </div>
                </div>
                
                <!-- Hidden fields for submission -->
                <input type="hidden" name="total_qty" id="modal-transfer-hidden-total-qty">
                <input type="hidden" name="total_tax" id="modal-transfer-hidden-total-tax" value="0">
                <input type="hidden" name="total_cost" id="modal-transfer-hidden-total-cost">
                <input type="hidden" name="item" id="modal-transfer-hidden-item">
                <input type="hidden" name="grand_total" id="modal-transfer-hidden-grand-total">
            </div>
            
            <!-- Modal Footer -->
            <div class="add-transfer-modal-footer">
                <button type="button" class="add-transfer-back-btn" id="add-transfer-back-btn" style="display: none;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Back
                </button>
                <button type="button" class="add-transfer-continue-btn" id="add-transfer-continue-btn">
                    Continue
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script type="text/javascript">
    $("ul#transfer").siblings('a').attr('aria-expanded','true');
    $("ul#transfer").addClass("show");
    $("ul#transfer #transfer-list-menu").addClass("active");

    // Initialize date range picker in filter dropdown
    $(".transfer-filter-daterangepicker").daterangepicker({
      callback: function(startDate, endDate, period){
        var starting_date = startDate.format('YYYY-MM-DD');
        var ending_date = endDate.format('YYYY-MM-DD');
        var title = starting_date + ' To ' + ending_date;
        $(this).val(title);
        $('#transfer-filter-form input[name="starting_date"]').val(starting_date);
        $('#transfer-filter-form input[name="ending_date"]').val(ending_date);
      }
    });

    var all_permission = <?php echo json_encode($all_permission) ?>;
    var transfer_id = [];
    var user_verified = <?php echo json_encode(env('USER_VERIFIED')) ?>;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function confirmDelete() {
        if (confirm("Are you sure want to delete?")) {
            return true;
        }
        return false;
    }

     $(document).on("click", "tr.transfer-link td:not(:first-child, :last-child)", function() {
        var transfers = $(this).parent().data('transfer');
        transferDetails(transfers);
    });

    $(document).on("click", ".view", function() {
        var transfers = $(this).parent().parent().parent().parent().parent().data('transfer');
        transferDetails(transfers);
    });

    $("#print-btn").on("click", function(){
        var divContents = document.getElementById("transfer-details").innerHTML;
        var a = window.open('');
        a.document.write('<html>');
        a.document.write('<body>');
        a.document.write('<style>body{font-family: sans-serif;line-height: 1.15;-webkit-text-size-adjust: 100%;}.d-print-none{display:none}.text-center{text-align:center}.row{width:100%;margin-right: -15px;margin-left: -15px;}.col-md-12{width:100%;display:block;padding: 5px 15px;}.col-md-6{width: 50%;float:left;padding: 5px 15px;}table{width:100%;margin-top:30px;}th{text-aligh:left}td{padding:10px}table,th,td{border: 1px solid black; border-collapse: collapse;}</style><style>@media print {.modal-dialog { max-width: 1000px;} }</style>');
        a.document.write(divContents);
        a.document.write('</body></html>');
        a.document.close();
        setTimeout(function(){a.close();},10);
        a.print();
    });

    var starting_date = $("input[name=starting_date]").val();
    var ending_date = $("input[name=ending_date]").val();
    var from_warehouse_id = $("#from_warehouse_id").val();
    var to_warehouse_id = $("#to_warehouse_id").val();
    
    // Initialize warehouse selectpickers in filter dropdown
    $('#transfer-filter-from-warehouse-id, #transfer-filter-to-warehouse-id').selectpicker({
        liveSearch: true,
        liveSearchStyle: 'begins'
    });
    
    $(document).ready(function() {
        // Filter Dropdown Toggle
        $('#transfer-filter-btn').on('click', function(e) {
            e.stopPropagation();
            $('#transfer-filter-dropdown').toggleClass('show');
        });

        // Close filter dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.transfer-filter-container').length && 
                !$(e.target).closest('.daterangepicker').length &&
                !$(e.target).closest('.bootstrap-select').length) {
                $('#transfer-filter-dropdown').removeClass('show');
            }
        });

        // Prevent closing filter dropdown when date picker calendar is clicked
        $(document).on('click', '.daterangepicker', function(e) {
            e.stopPropagation();
        });

        // Prevent closing filter dropdown when selectpicker dropdown is clicked
        $(document).on('click', '.bootstrap-select', function(e) {
            e.stopPropagation();
        });

        // Handle from warehouse selection change
        $('#transfer-filter-from-warehouse-id').on('changed.bs.select', function (e, clickedIndex, isSelected, previousValue) {
            var selectedValue = $(this).val();
            var selectedText = $(this).find('option:selected').text();
            
            $('#transfer-filter-from-badges').empty();
            
            if (selectedValue == '0' || selectedValue == null) {
                addLocationBadge('transfer-filter-from-badges', '0', '{{__('db.All Warehouse')}}');
            } else {
                addLocationBadge('transfer-filter-from-badges', selectedValue, selectedText);
            }
        });

        // Handle to warehouse selection change
        $('#transfer-filter-to-warehouse-id').on('changed.bs.select', function (e, clickedIndex, isSelected, previousValue) {
            var selectedValue = $(this).val();
            var selectedText = $(this).find('option:selected').text();
            
            $('#transfer-filter-to-badges').empty();
            
            if (selectedValue == '0' || selectedValue == null) {
                addLocationBadge('transfer-filter-to-badges', '0', '{{__('db.All Warehouse')}}');
            } else {
                addLocationBadge('transfer-filter-to-badges', selectedValue, selectedText);
            }
        });

        // Location badge removal
        $(document).on('click', '.transfer-filter-badge-close', function(e) {
            e.stopPropagation();
            var badge = $(this).closest('.transfer-filter-location-badge');
            var containerId = badge.closest('.transfer-filter-location-badges').attr('id');
            badge.remove();
            
            if (containerId === 'transfer-filter-from-badges') {
                $('#transfer-filter-from-warehouse-id').val('0').selectpicker('refresh');
                if ($('#transfer-filter-from-badges .transfer-filter-location-badge').length === 0) {
                    addLocationBadge('transfer-filter-from-badges', '0', '{{__('db.All Warehouse')}}');
                }
            } else {
                $('#transfer-filter-to-warehouse-id').val('0').selectpicker('refresh');
                if ($('#transfer-filter-to-badges .transfer-filter-location-badge').length === 0) {
                    addLocationBadge('transfer-filter-to-badges', '0', '{{__('db.All Warehouse')}}');
                }
            }
        });

        // Function to add location badge
        function addLocationBadge(containerId, value, text) {
            $('#' + containerId + ' .transfer-filter-location-badge[data-value="' + value + '"]').remove();
            
            var badge = $('<span>')
                .addClass('transfer-filter-location-badge')
                .attr('data-value', value)
                .html('<span class="transfer-filter-badge-text">' + text + '</span><span class="transfer-filter-badge-close">×</span>');
            
            $('#' + containerId).append(badge);
        }

        // Open warehouse selector when clicking on badges container
        $('#transfer-filter-from-badges, #transfer-filter-to-badges').on('click', function(e) {
            if ($(e.target).hasClass('transfer-filter-badge-close') || $(e.target).closest('.transfer-filter-badge-close').length) {
                return;
            }
            var containerId = $(this).attr('id');
            if (containerId === 'transfer-filter-from-badges') {
                $('#transfer-filter-from-warehouse-id').selectpicker('toggle');
            } else {
                $('#transfer-filter-to-warehouse-id').selectpicker('toggle');
            }
        });

        // Close filter dropdown only when form is submitted
        $('#transfer-filter-form').on('submit', function(e) {
            setTimeout(function() {
                $('#transfer-filter-dropdown').removeClass('show');
            }, 100);
        });

        // Connect new search input to DataTables
        var searchTimeout;
        $('.transfer-nav-search-input').on('keyup', function() {
            var value = $(this).val();
            var table = $('#transfer-table').DataTable();
            
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                table.search(value).draw();
            }, 300);
        });

        // Clear search on escape key
        $('.transfer-nav-search-input').on('keydown', function(e) {
            if (e.key === 'Escape') {
                $(this).val('');
                var table = $('#transfer-table').DataTable();
                table.search('').draw();
            }
        });

        // Show Row Dropdown Toggle
        $('#transfer-show-row-btn').on('click', function(e) {
            e.stopPropagation();
            $('#transfer-show-row-dropdown').toggleClass('show');
        });

        // Close show row dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.transfer-show-row-container').length) {
                $('#transfer-show-row-dropdown').removeClass('show');
            }
        });

        // Show Row Option Click Handler
        $(document).on('click', '.transfer-show-row-option', function(e) {
            e.stopPropagation();
            var option = $(this);
            var column = option.data('column');
            var table = $('#transfer-table').DataTable();
            
            if (option.hasClass('unchecked')) {
                option.removeClass('unchecked');
            } else {
                option.addClass('unchecked');
            }
            
            if (column === 'all') {
                if (!option.hasClass('unchecked')) {
                    $('.transfer-show-row-option').removeClass('unchecked');
                } else {
                    $('.transfer-show-row-option').addClass('unchecked');
                }
            } else {
                if (option.hasClass('unchecked')) {
                    $('.transfer-show-row-option[data-column="all"]').addClass('unchecked');
                } else {
                    var allChecked = true;
                    $('.transfer-show-row-option').not('[data-column="all"]').each(function() {
                        if ($(this).hasClass('unchecked')) {
                            allChecked = false;
                            return false;
                        }
                    });
                    if (allChecked) {
                        $('.transfer-show-row-option[data-column="all"]').removeClass('unchecked');
                    }
                }
            }
            
            var columnMap = {
                'date': 1,
                'reference': 2,
                'from_warehouse': 3,
                'to_warehouse': 4,
                'total_cost': 5,
                'total_tax': 6,
                'grand_total': 7,
                'status': 8,
                'is_sent': 9,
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
        $('#transfer-export-btn').on('click', function(e) {
            e.stopPropagation();
            $('#transfer-export-dropdown').toggleClass('show');
        });

        // Close export dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.transfer-export-container').length) {
                $('#transfer-export-dropdown').removeClass('show');
            }
        });

        // Export Option Click Handler
        $(document).on('click', '.transfer-export-option', function(e) {
            e.stopPropagation();
            var option = $(this);
            var exportType = option.data('export');
            var table = $('#transfer-table').DataTable();
            
            $('#transfer-export-dropdown').removeClass('show');
            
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
    });

    $('#transfer-table').DataTable( {
        "processing": true,
        "serverSide": true,
        "ajax":{
            url:"transfers/transfer-data",
            data:{
                all_permission: all_permission,
                starting_date: starting_date,
                ending_date: ending_date,
                from_warehouse_id: from_warehouse_id,
                to_warehouse_id: to_warehouse_id
            },
            dataType: "json",
            type:"post"
        },
        "createdRow": function( row, data, dataIndex ) {
            $(row).addClass('transfer-link');
            $(row).attr('data-transfer', data['transfer']);
        },
        "columns": [
            {"data": "key"},
            {"data": "date"},
            {"data": "reference_no"},
            {"data": "from_warehouse"},
            {"data": "to_warehouse"},
            {"data": "total_cost"},
            {"data": "total_tax"},
            {"data": "grand_total"},
            {"data": "status"},
            {"data": "is_sent"},
            {"data": "options"}
        ],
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
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt',
        order:[['1', 'desc']],
        'columnDefs': [
            {
                "orderable": false,
                'targets': [0, 2, 3, 4, 5, 6, 7, 8, 9, 10]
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
        rowId: 'ObjectID',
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
                    columns: ':visible:Not(.not-exported)',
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
                    columns: ':visible:Not(.not-exported)',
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
                    columns: ':visible:Not(.not-exported)',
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
                        transfer_id.length = 0;
                        $(':checkbox:checked').each(function(i){
                            if(i){
                                var transfer = $(this).closest('tr').data('transfer');
                                if(transfer)
                                    transfer_id[i-1] = transfer[3];
                            }
                        });
                        if(transfer_id.length && confirm("Are you sure want to delete?")) {
                            $.ajax({
                                type:'POST',
                                url:'transfers/deletebyselection',
                                data:{
                                    transferIdArray: transfer_id
                                },
                                success:function(data){
                                    alert(data);
                                    //dt.rows({ page: 'current', selected: true }).deselect();
                                    dt.rows({ page: 'current', selected: true }).remove().draw(false);
                                }
                            });
                        }
                        else if(!transfer_id.length)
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
            updateMobileCards(api);
        },
        initComplete: function() {
            var api = this.api();
            updateCustomPagination(api);
            updateMobileCards(api);
        }
    } );

    function updateMobileCards(api) {
        if ($(window).width() > 768) return;
        
        var $container = $('.transfer-cards-mobile');
        $container.empty();
        
        api.rows({page: 'current'}).every(function() {
            var data = this.data();
            var transfer = data['transfer'];
            
            var cardHtml = `
                <div class="transfer-card-mobile" data-transfer-id="${data['ObjectID']}" data-transfer='${JSON.stringify(transfer)}'>
                    <div class="transfer-card-header" onclick="toggleTransferCard(this)">
                        <span class="transfer-card-reference">${data['reference_no']}</span>
                        <svg class="transfer-card-arrow" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M8 10L12 14L16 10" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="transfer-card-content">
                        <div class="transfer-card-data-row">
                            <span class="transfer-card-label">{{__('db.date')}}</span>
                            <span class="transfer-card-data">${data['date']}</span>
                        </div>
                        <div class="transfer-card-data-row">
                            <span class="transfer-card-label">{{__('db.Warehouse')}}({{__('db.From')}})</span>
                            <span class="transfer-card-data">${data['from_warehouse']}</span>
                        </div>
                        <div class="transfer-card-data-row">
                            <span class="transfer-card-label">{{__('db.Warehouse')}}({{__('db.To')}})</span>
                            <span class="transfer-card-data">${data['to_warehouse']}</span>
                        </div>
                        <div class="transfer-card-data-row">
                            <span class="transfer-card-label">{{__('db.grand total')}}</span>
                            <span class="transfer-card-data">${data['grand_total']}</span>
                        </div>
                        <div class="transfer-card-data-row">
                            <span class="transfer-card-label">{{__('db.Status')}}</span>
                            <span class="transfer-card-data">${data['status']}</span>
                        </div>
                        <div class="transfer-card-actions-row">
                            <button type="button" class="transfer-card-action-btn" onclick="openTransferActions(this, event)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <circle cx="2" cy="8" r="1.5" fill="#030712"/>
                                    <circle cx="8" cy="8" r="1.5" fill="#030712"/>
                                    <circle cx="14" cy="8" r="1.5" fill="#030712"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            $container.append(cardHtml);
        });
    }

    window.toggleTransferCard = function(element) {
        var card = $(element).closest('.transfer-card-mobile');
        $('.transfer-card-mobile').not(card).removeClass('expanded');
        card.toggleClass('expanded');
    };

    window.openTransferActions = function(element, event) {
        event.stopPropagation();
        var card = $(element).closest('.transfer-card-mobile');
        var transferId = card.data('transfer-id');
        var transfer = card.data('transfer');
        
        // Find the original options from the table and clone them
        var tableRow = $('#transfer-table').DataTable().row('#' + transferId).node();
        var optionsHtml = $(tableRow).find('td:last-child').html();
        
        var $options = $('<div>').html(optionsHtml);
        
        // Convert Bootstrap dropdown items to drawer items
        var drawerHtml = '';
        $options.find('a, button').each(function() {
            var $item = $(this);
            var text = $item.text().trim();
            var onclick = $item.attr('onclick') || '';
            var href = $item.attr('href') || '#';
            var className = $item.attr('class') || '';
            
            // Handle specific view action
            if (className.includes('view')) {
                drawerHtml += `<div class="mobile-action-item" onclick="closeMobileBottomSheet('mobile-transfer-actions-drawer'); transferDetails(${JSON.stringify(transfer)})">
                    <span>${text || 'View Details'}</span>
                </div>`;
            } else if (className.includes('buttons-delete')) {
                // Skip batch delete from individual card actions if needed, or handle it
            } else {
                drawerHtml += `<a href="${href}" class="mobile-action-item" onclick="${onclick}">
                    <span>${text}</span>
                </a>`;
            }
        });

        $('#mobile-actions-container').html(drawerHtml);
        $('#mobile-transfer-actions-drawer').addClass('show');
    };

    window.closeMobileBottomSheet = function(id) {
        $('#' + id).removeClass('show');
    };

    $(document).on('click', '.mobile-bottom-sheet-overlay', function() {
        $(this).closest('.mobile-bottom-sheet').removeClass('show');
    });

    // Custom Pagination Functions
    function updateCustomPagination(api) {
        var pageInfo = api.page.info();
        var currentPage = pageInfo.page + 1;
        var totalPages = pageInfo.pages;
        var pageLength = pageInfo.length;
        var totalRecords = pageInfo.recordsTotal;

        // Handle 0 results case
        if (totalPages === 0 || totalRecords === 0) {
            $('.transfer-pagination-info').text('No data available');
            $('.transfer-pagination-prev').prop('disabled', true);
            $('.transfer-pagination-next').prop('disabled', true);
            $('.transfer-pagination-middle').find('.transfer-pagination-page, .transfer-pagination-ellipsis').remove();
            
            var rowsText = pageLength === -1 ? 'All' : pageLength;
            $('.transfer-pagination-rows-text').text(rowsText + ' data per row');
            return;
        }

        $('.transfer-pagination-info').text('Page ' + currentPage + ' of ' + totalPages);

        var rowsText = pageLength === -1 ? 'All' : pageLength;
        $('.transfer-pagination-rows-text').text(rowsText + ' data per row');

        $('.transfer-pagination-prev').prop('disabled', currentPage === 1);
        $('.transfer-pagination-next').prop('disabled', currentPage === totalPages || totalPages === 0);

        generatePageNumbers(currentPage, totalPages, api);
    }

    function generatePageNumbers(currentPage, totalPages, api) {
        var $middle = $('.transfer-pagination-middle');
        $middle.find('.transfer-pagination-page, .transfer-pagination-ellipsis').remove();

        var prevBtn = $middle.find('.transfer-pagination-prev');
        var nextBtn = $middle.find('.transfer-pagination-next');

        if (totalPages === 0) {
            return;
        }

        if (totalPages <= 7) {
            // Show all pages if 7 or fewer
            for (var i = 1; i <= totalPages; i++) {
                var $btn = $('<button>')
                    .addClass('transfer-pagination-btn transfer-pagination-page')
                    .attr('type', 'button')
                    .attr('data-page', i)
                    .text(i);
                if (i === currentPage) {
                    $btn.addClass('active');
                }
                nextBtn.before($btn);
            }
        } else {
            // Show first page
            var $first = $('<button>')
                .addClass('transfer-pagination-btn transfer-pagination-page')
                .attr('type', 'button')
                .attr('data-page', 1)
                .text('1');
            if (currentPage === 1) $first.addClass('active');
            nextBtn.before($first);

            if (currentPage > 3) {
                // Add ellipsis after first page
                nextBtn.before($('<span>').addClass('transfer-pagination-ellipsis').text('...'));
            }

            // Show pages around current page
            var startPage = Math.max(2, currentPage - 1);
            var endPage = Math.min(totalPages - 1, currentPage + 1);

            for (var i = startPage; i <= endPage; i++) {
                var $btn = $('<button>')
                    .addClass('transfer-pagination-btn transfer-pagination-page')
                    .attr('type', 'button')
                    .attr('data-page', i)
                    .text(i);
                if (i === currentPage) {
                    $btn.addClass('active');
                }
                nextBtn.before($btn);
            }

            if (currentPage < totalPages - 2) {
                // Add ellipsis before last page
                nextBtn.before($('<span>').addClass('transfer-pagination-ellipsis').text('...'));
            }

            // Show last page
            var $last = $('<button>')
                .addClass('transfer-pagination-btn transfer-pagination-page')
                .attr('type', 'button')
                .attr('data-page', totalPages)
                .text(totalPages);
            if (currentPage === totalPages) $last.addClass('active');
            nextBtn.before($last);
        }
    }

    // Pagination button click handlers
    $(document).on('click', '.transfer-pagination-page', function() {
        var page = parseInt($(this).data('page')) - 1;
        var table = $('#transfer-table').DataTable();
        table.page(page).draw('page');
    });

    $(document).on('click', '.transfer-pagination-prev', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#transfer-table').DataTable();
            table.page('previous').draw('page');
        }
    });

    $(document).on('click', '.transfer-pagination-next', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#transfer-table').DataTable();
            table.page('next').draw('page');
        }
    });

    // Rows per page dropdown
    $(document).on('click', '.transfer-pagination-rows', function(e) {
        e.stopPropagation();
        
        $('.transfer-pagination-rows-dropdown').remove();
        
        var $dropdown = $('<div>').addClass('transfer-pagination-rows-dropdown');
        var options = [10, 25, 50, -1];
        var labels = ['10', '25', '50', 'All'];
        
        var table = $('#transfer-table').DataTable();
        var currentLength = table.page.len();
        
        options.forEach(function(opt, index) {
            var $option = $('<div>')
                .addClass('transfer-pagination-rows-option')
                .text(labels[index])
                .data('value', opt);
            if (opt === currentLength) {
                $option.addClass('active');
            }
            $dropdown.append($option);
        });

        var $rows = $(this);
        var offset = $rows.offset();
        var containerOffset = $('.transfer-pagination-container').offset();
        
        $dropdown.css({
            position: 'absolute',
            top: offset.top - containerOffset.top + $rows.outerHeight() + 4,
            right: containerOffset.left + $('.transfer-pagination-container').outerWidth() - offset.left - $rows.outerWidth(),
            zIndex: 1100
        });

        $('.transfer-pagination-container').append($dropdown);

        $dropdown.on('click', '.transfer-pagination-rows-option', function(e) {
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
        }
        else {
            $( dt_selector.column( 5 ).footer() ).html(dt_selector.cells( rows, 5, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 6 ).footer() ).html(dt_selector.cells( rows, 6, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 7 ).footer() ).html(dt_selector.cells( rows, 7, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

    function transferDetails(transfer) {
        var htmltext = '<strong>{{__("db.date")}}: </strong>'+transfer[0]+'<br><strong>{{__("db.reference")}}: </strong>'+transfer[1]+'<br><strong> {{__("db.Transfer")}} {{__("db.Status")}}: </strong>'+transfer[2]+'<br><br><div class="row"><div class="col-md-6"><strong>{{__("db.From")}}:</strong><br>'+transfer[4]+'<br>'+transfer[5]+'<br>'+transfer[6]+'</div><div class="col-md-6"><div class="float-right"><strong>{{__("db.To")}}:</strong><br>'+transfer[7]+'<br>'+transfer[8]+'<br>'+transfer[9]+'</div></div></div>';

        $.get('transfers/product_transfer/' + transfer[3], function(data) {
            $(".product-transfer-list tbody").remove();
            var name_code = data[0];
            var qty = data[1];
            var unit_code = data[2];
            var tax = data[3];
            var tax_rate = data[4];
            var subtotal = data[5];
            var batch_no = data[6];
            var newBody = $("<tbody>");
            $.each(name_code, function(index) {
                var newRow = $("<tr>");
                var cols = '';
                cols += '<td><strong>' + (index+1) + '</strong></td>';
                cols += '<td>' + name_code[index] + '</td>';
                cols += '<td>' + batch_no[index] + '</td>';
                cols += '<td>' + qty[index] + ' ' + unit_code[index] + '</td>';
                cols += '<td>' + (subtotal[index] / qty[index]) + '</td>';
                cols += '<td>' + tax[index] + '(' + tax_rate[index] + '%)' + '</td>';
                cols += '<td>' + subtotal[index] + '</td>';
                newRow.append(cols);
                newBody.append(newRow);
            });

            var newRow = $("<tr>");
            cols = '';
            cols += '<td colspan=5><strong>{{__("db.Total")}}:</strong></td>';
            cols += '<td>' + transfer[10] + '</td>';
            cols += '<td>' + transfer[11] + '</td>';
            newRow.append(cols);
            newBody.append(newRow);

            var newRow = $("<tr>");
            cols = '';
            cols += '<td colspan=6><strong>{{__("db.Shipping Cost")}}:</strong></td>';
            cols += '<td>' + transfer[12] + '</td>';
            newRow.append(cols);
            newBody.append(newRow);

            var newRow = $("<tr>");
            cols = '';
            cols += '<td colspan=6><strong>{{__("db.grand total")}}:</strong></td>';
            cols += '<td>' + transfer[13] + '</td>';
            newRow.append(cols);
            newBody.append(newRow);

             $("table.product-transfer-list").append(newBody);
        });

        var htmlfooter = '<p><strong>{{__("db.Note")}}:</strong> '+transfer[14]+'</p><strong>{{__("db.Created By")}}:</strong><br>'+transfer[15]+'<br>'+transfer[16];

        $('#transfer-content').html(htmltext);
        $('#transfer-footer').html(htmlfooter);
        $('#transfer-details').modal('show');
    }

    if(all_permission.indexOf("transfers-delete") == -1)
        $('.buttons-delete').addClass('d-none');

    // --- ADD TRANSFER MODAL LOGIC ---
    var modalTransferCurrentStep = 1;
    var modalTransferTotalSteps = 3;
    var modalTransferProducts = [];
    var modalTransferProductCosts = [];
    var modalTransferTaxRates = [];
    var modalTransferTaxMethods = [];
    var modalTransferUnitNames = [];
    var modalTransferUnitOperators = [];
    var modalTransferUnitOperationValues = [];
    var modalTransferDecimal = {{ $general_setting->decimal }};
    var modalTransferProductArray = [];
    var modalTransferProductCodeMain = [];
    var modalTransferProductQtyMain = [];
    
    // Product arrays for search (populated when warehouse changes)
    var modal_transfer_product_code = [];
    var modal_transfer_product_name = [];
    var modal_transfer_product_qty = [];
    var modal_transfer_product_warehouse_price = [];
    var modal_transfer_is_embeded = [];
    var modal_transfer_imei_number = [];
    var modal_transfer_lims_product_array = [];

    // Step Navigation Function
    function showTransferStep(step) {
        // Hide all steps
        $('.add-transfer-step-content').hide();
        
        // Show current step
        $('#transfer-step-' + step).show();
        
        // Update step indicators
        $('.add-transfer-step-item').removeClass('active finished');
        
        // Mark previous steps as finished
        for(var i = 0; i < step - 1; i++) {
            $('.add-transfer-step-item').eq(i).addClass('finished');
        }
        
        // Mark current step as active
        $('.add-transfer-step-item').eq(step - 1).addClass('active');
        
        // Update buttons
        if(step === 1) {
            $('#add-transfer-back-btn').hide();
        } else {
            $('#add-transfer-back-btn').show();
        }
        
        if(step === modalTransferTotalSteps) {
            $('#add-transfer-continue-btn').html('Save Transfer <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>');
        } else {
            $('#add-transfer-continue-btn').html('Continue <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>');
        }
        
        modalTransferCurrentStep = step;
        
        // Refresh selectpickers for current step
        setTimeout(function() {
            $('#transfer-step-' + step + ' .selectpicker').selectpicker('refresh');
        }, 100);
    }

    // Clear products function
    function clearModalTransferProducts() {
        $('#modal-transfer-order-body').empty();
        modalTransferProducts = [];
        modalTransferProductCosts = [];
        modalTransferTaxRates = [];
        modalTransferTaxMethods = [];
        modalTransferUnitNames = [];
        modalTransferUnitOperators = [];
        modalTransferUnitOperationValues = [];
        updateModalTransferEmptyState();
        calculateModalTransferTotals();
    }

    // Update empty state
    function updateModalTransferEmptyState() {
        if($('#modal-transfer-order-body tr').length > 0) {
            $('#modal-transfer-empty-products').hide();
            $('.add-transfer-products-table-wrapper').show();
        } else {
            $('#modal-transfer-empty-products').show();
            $('.add-transfer-products-table-wrapper').hide();
        }
    }

    // Calculate totals
    function calculateModalTransferTotals() {
        var totalQty = 0;
        var totalAmount = 0;
        var totalTax = 0;
        var itemCount = $('#modal-transfer-order-body tr').length;
        
        $('#modal-transfer-order-body tr').each(function() {
            var qty = parseFloat($(this).find('.modal-transfer-product-qty').val()) || 0;
            var subtotal = parseFloat($(this).find('.modal-transfer-subtotal').text()) || 0;
            var taxValue = parseFloat($(this).find('.modal-transfer-tax-hidden').val()) || 0;
            totalQty += qty;
            totalAmount += subtotal;
            totalTax += taxValue;
        });
        
        $('#modal-transfer-total-qty').text(totalQty);
        $('#modal-transfer-total-amount').text(totalAmount.toFixed(modalTransferDecimal));
        
        // Update summary on step 3
        $('#modal-transfer-summary-items').text(itemCount + ' (' + totalQty + ')');
        $('#modal-transfer-summary-subtotal').text(totalAmount.toFixed(modalTransferDecimal));
        
        $('#modal-transfer-hidden-total-qty').val(totalQty);
        $('#modal-transfer-hidden-total-tax').val(totalTax.toFixed(modalTransferDecimal));
        $('#modal-transfer-hidden-total-cost').val(totalAmount.toFixed(modalTransferDecimal));
        $('#modal-transfer-hidden-item').val(itemCount);

        calculateModalTransferGrandTotal();
    }

    function calculateModalTransferGrandTotal() {
        var subtotal = parseFloat($('#modal-transfer-hidden-total-cost').val()) || 0;
        var shippingCost = parseFloat($('#modal-transfer-shipping-cost').val()) || 0;
        var grandTotal = subtotal + shippingCost;
        
        $('#modal-transfer-summary-shipping').text(shippingCost.toFixed(modalTransferDecimal));
        $('#modal-transfer-summary-grand-total').text(grandTotal.toFixed(modalTransferDecimal));
        $('#modal-transfer-hidden-grand-total').val(grandTotal.toFixed(modalTransferDecimal));
    }

    // Handle modal opening via button click
    $('.transfer-add-btn').on('click', function(e) {
        e.preventDefault();
        $('#add-transfer-modal').addClass('show').css('display', 'block');
        $('body').addClass('modal-open');
        
        // Initialize selectpickers
        $('#add-transfer-modal .selectpicker').selectpicker({
            liveSearch: true,
            style: 'btn-default',
            width: '100%',
            noneSelectedText: 'Please select an option',
            size: 10,
            showIcon: true,
            showContent: true,
            hideDisabled: true,
            mobile: true
        });

        // Auto-close dropdowns on selection
        $('#add-transfer-modal .selectpicker').on('changed.bs.select', function() {
            $(this).selectpicker('toggle');
        });
        
        // Initialize datepicker
        $('.transfer-date-picker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        }).datepicker('setDate', new Date());
        
        // Reset to first step
        modalTransferCurrentStep = 1;
        showTransferStep(1);
        updateModalTransferEmptyState();
    });

    // Handle modal closing
    function closeAddTransferModal() {
        $('#add-transfer-modal').removeClass('show').css('display', 'none');
        $('body').removeClass('modal-open');
        
        // Close any open bootstrap-select dropdowns
        $('.bootstrap-select.show').removeClass('show');
        
        // Reset form and state
        $('#add-transfer-form')[0].reset();
        clearModalTransferProducts();
        $('#modal-transfer-shipping-cost').val('');
        $('#modal-transfer-note').val('');
        showTransferStep(1);
        $('.selectpicker').selectpicker('refresh');
    }

    // Close modal handlers
    $('#add-transfer-modal .add-transfer-modal-close').on('click', closeAddTransferModal);
    $('.add-transfer-modal-backdrop').on('click', closeAddTransferModal);

    // Continue button handler
    $('#add-transfer-continue-btn').on('click', function() {
        if(modalTransferCurrentStep < modalTransferTotalSteps) {
            // Validate current step
            if(modalTransferCurrentStep === 1) {
                if(!$('#modal-from-warehouse-id').val() || !$('#modal-to-warehouse-id').val()) {
                    alert('Please select both warehouses');
                    return;
                }
                if($('#modal-from-warehouse-id').val() == $('#modal-to-warehouse-id').val()) {
                    alert('From and To warehouse cannot be same');
                    return;
                }
            } else if(modalTransferCurrentStep === 2) {
                if($('#modal-transfer-order-body tr').length === 0) {
                    alert('Please add at least one product');
                    return;
                }
            }
            showTransferStep(modalTransferCurrentStep + 1);
        } else {
            submitTransferForm();
        }
    });

    // Back button handler
    $('#add-transfer-back-btn').on('click', function() {
        if(modalTransferCurrentStep > 1) {
            showTransferStep(modalTransferCurrentStep - 1);
        }
    });

    // Initialize when modal is shown (if using Bootstrap modal events)
    $('#add-transfer-modal').on('shown.bs.modal', function() {
        $('#add-transfer-modal .selectpicker').selectpicker({
            liveSearch: true,
            style: 'btn-default',
            width: '100%',
            noneSelectedText: 'Please select an option',
            size: 10,
            showIcon: true,
            showContent: true,
            hideDisabled: true,
            mobile: true
        });

        // Auto-close dropdowns on selection
        $('#add-transfer-modal .selectpicker').on('changed.bs.select', function() {
            $(this).selectpicker('toggle');
        });
        $('.add-transfer-steps-banner').scrollLeft(0);
        modalTransferCurrentStep = 1;
        showTransferStep(1);
        
        // Load products if warehouse is already selected
        var warehouseId = $('#modal-from-warehouse-id').val();
        if(warehouseId) {
            $('#modal-from-warehouse-id').trigger('change');
        }
    });

    // Load products when from warehouse changes
    $('#modal-from-warehouse-id').on('change', function() {
        var warehouseId = $(this).val();
        if(warehouseId) {
            $.get('{{route("transfer.getproduct", ":id")}}'.replace(':id', warehouseId), function(data) {
                modal_transfer_lims_product_array = [];
                modal_transfer_product_code = data[0];
                modal_transfer_product_name = data[1];
                modal_transfer_product_qty = data[2];
                modal_transfer_product_warehouse_price = data[7];
                modal_transfer_is_embeded = data[11];
                modal_transfer_imei_number = data[12] || [];
                
                // Format: product_code|product_name|imei_number|is_embedded|product_qty|
                $.each(modal_transfer_product_code, function(index) {
                    var imei = modal_transfer_imei_number[index] || 'null';
                    var embedded = modal_transfer_is_embeded[index] || 0;
                    var qty = modal_transfer_product_qty[index] || 0;
                    modal_transfer_lims_product_array.push(modal_transfer_product_code[index] + '|' + modal_transfer_product_name[index] + '|' + imei + '|' + embedded + '|' + qty + '|');
                });
            });
        }
    });

    // Initialize product autocomplete
    var modal_transfer_productcodeSearch = $('#modal-transfer-product-search');
    
    // Initialize autocomplete (will be populated when warehouse is selected)
    modal_transfer_productcodeSearch.autocomplete({
        source: function(request, response) {
            if(modal_transfer_lims_product_array.length === 0) {
                response([{
                    label: 'No products found',
                    value: 'NO_PRODUCTS'
                }]);
                return;
            }
            var matcher = new RegExp(".?" + $.ui.autocomplete.escapeRegex(request.term), "i");
            var filtered = $.grep(modal_transfer_lims_product_array, function(item) {
                return matcher.test(item);
            });
            
            // If no products found, show "No products found" message
            if(filtered.length === 0 && request.term.length > 0) {
                response([{
                    label: 'No products found',
                    value: 'NO_PRODUCTS'
                }]);
            } else {
                // Format filtered results for autocomplete
                var formattedResults = $.map(filtered, function(item) {
                    return {
                        label: item,
                        value: item
                    };
                });
                response(formattedResults);
            }
        },
        response: function(event, ui) {
            // Don't auto-select if it's the "No products found" message
            if (ui.content.length == 1 && ui.content[0].value !== 'NO_PRODUCTS') {
                var data = ui.content[0].value;
                $(this).autocomplete("close");
                modalTransferProductSearch(data);
            }
            else if(ui.content.length == 0 && $('#modal-transfer-product-search').val().length == 13) {
                // Direct barcode scan - format: barcode|barcode|null|0|0|
                var barcode = $('#modal-transfer-product-search').val();
                modalTransferProductSearch(barcode + '|' + barcode + '|null|0|0|');
            }
        },
        select: function(event, ui) {
            // Prevent selection of "No products found" message
            if(ui.item.value === 'NO_PRODUCTS') {
                event.preventDefault();
                return false;
            }
            var data = ui.item.value;
            modalTransferProductSearch(data);
        },
        _renderItem: function(ul, item) {
            if(item.value === 'NO_PRODUCTS') {
                return $("<li>")
                    .addClass("ui-autocomplete-no-results")
                    .append($("<div>").text(item.label))
                    .appendTo(ul);
            }
            return $("<li>")
                .append($("<div>").text(item.label))
                .appendTo(ul);
        },
        minLength: 0
    });
    
    // Show message if trying to search without selecting warehouse
    modal_transfer_productcodeSearch.on('focus', function() {
        var warehouseId = $('#modal-from-warehouse-id').val();
        if(!warehouseId) {
            alert('Please select a warehouse first');
            $(this).blur();
            return false;
        }
        if(modal_transfer_lims_product_array.length === 0) {
            // Products might still be loading
            var warehouseId = $('#modal-from-warehouse-id').val();
            if(warehouseId) {
                $('#modal-from-warehouse-id').trigger('change');
            }
        }
    });

    // Product search function
    // Expected data format: product_code|product_name|imei_number|is_embedded|product_qty| (from autocomplete)
    function modalTransferProductSearch(data) {
        var product_info = data.split("|");
        // Format: [product_code, product_name, imei_number, is_embedded, product_qty]
        var item_code = product_info[0];
        
        var pre_qty = 0;
        var rowindex = -1;
        
        // Check if product already exists in order
        $('#modal-transfer-order-body tr').each(function(i) {
            var productCode = $(this).find('input[name="product_code[]"]').val();
            if (productCode == item_code) {
                rowindex = i;
                pre_qty = parseFloat($(this).find('.modal-transfer-product-qty').val()) || 0;
            }
        });
        
        // Build search data string matching old create page format
        // Format: product_code|product_name|imei_number|is_embedded|product_qty|?customer_id?qty
        // For transfers, customer_id is empty, so we append ?qty
        var searchData = data + '?' + '' + '?' + (parseFloat(pre_qty) + 1);
        
        $.ajax({
            type: 'GET',
            async: false,
            url: '{{route("product_transfer.search")}}',
            data: {
                data: searchData
            },
            success: function(response) {
                var flag = 1;
                
                // If product already exists, update quantity
                if (pre_qty > 0 && rowindex >= 0) {
                    var qty = parseFloat(pre_qty) + 1;
                    var $row = $('#modal-transfer-order-body tr').eq(rowindex);
                    $row.find('.modal-transfer-product-qty').val(qty);
                    
                    var pos = modal_transfer_product_code.indexOf(response[1]);
                    var productCost;
                    if(!response[11] && modal_transfer_product_warehouse_price[pos]) {
                        productCost = parseFloat(modal_transfer_product_warehouse_price[pos]);
                    } else {
                        productCost = parseFloat(response[2]);
                    }
                    
                    modalTransferProductCosts[rowindex] = productCost;
                    var taxRate = parseFloat(response[3]) || 0;
                    var taxMethod = response[5];
                    var subtotal = qty * productCost;
                    var tax = 0;
                    if(taxMethod == 1) {
                        tax = subtotal * (taxRate / 100);
                    } else if(taxMethod == 2) {
                        tax = qty * (productCost * (taxRate / (100 + taxRate)));
                    }
                    var finalSubtotal = subtotal + tax;
                    
                    $row.find('.modal-transfer-subtotal').text(finalSubtotal.toFixed(modalTransferDecimal));
                    $row.find('.modal-transfer-tax-hidden').val(tax.toFixed(modalTransferDecimal));
                    flag = 0;
                }
                
                $('#modal-transfer-product-search').val('');
                
                if(flag) {
                    addProductToTransferOrder(response);
                } else {
                    calculateModalTransferTotals();
                }
            },
            error: function(xhr, status, error) {
                console.error('Product search error:', error);
                alert('Error searching for product. Please try again.');
            }
        });
    }

    // Function to add product to transfer order
    function addProductToTransferOrder(data) {
        var rowIndex = modalTransferProducts.length;
        var pos = modal_transfer_product_code.indexOf(data[1]);
        
        // Calculate product cost
        var productCost;
        if(!data[11] && modal_transfer_product_warehouse_price[pos]) {
            productCost = parseFloat(modal_transfer_product_warehouse_price[pos]);
        } else {
            productCost = parseFloat(data[2]);
        }
        
        // Store product data
        modalTransferProducts.push(data[9]); // product_id
        modalTransferProductCosts.push(productCost);
        modalTransferTaxRates.push(parseFloat(data[3]) || 0);
        modalTransferTaxMethods.push(data[5]);
        
        var unitNames = data[6].split(',');
        var unitOperators = data[7].split(',');
        var unitOperationValues = data[8].split(',');
        modalTransferUnitNames.push(unitNames);
        modalTransferUnitOperators.push(unitOperators);
        modalTransferUnitOperationValues.push(unitOperationValues);
        
        // Calculate tax
        var qty = parseFloat(data[15]) || 1;
        var subtotal = qty * productCost;
        var taxRate = parseFloat(data[3]) || 0;
        var taxMethod = data[5];
        var tax = 0;
        if(taxMethod == 1) {
            tax = subtotal * (taxRate / 100);
        } else if(taxMethod == 2) {
            tax = qty * (productCost * (taxRate / (100 + taxRate)));
        }
        var finalSubtotal = subtotal + tax;
        
        // Create table row
        var row = '<tr data-index="' + rowIndex + '">';
        row += '<td><strong>' + data[0] + '</strong><br><small>' + data[1] + '</small></td>';
        row += '<td><input type="number" class="add-transfer-product-qty-input modal-transfer-product-qty" value="' + qty + '" min="1" step="1" data-index="' + rowIndex + '"></td>';
        row += '<td><input type="text" class="add-transfer-batch-input modal-transfer-batch-no" placeholder="Batch No" /></td>';
        row += '<td class="modal-transfer-net-unit-cost">' + productCost.toFixed(modalTransferDecimal) + '</td>';
        row += '<td class="modal-transfer-subtotal">' + finalSubtotal.toFixed(modalTransferDecimal) + '</td>';
        row += '<td><button type="button" class="add-transfer-product-remove-btn" data-index="' + rowIndex + '">×</button></td>';
        row += '<input type="hidden" class="product-code" name="product_code[]" value="' + data[1] + '"/>';
        row += '<input type="hidden" class="product-id" name="product_id[]" value="' + data[9] + '"/>';
        row += '<input type="hidden" class="purchase-unit" name="purchase_unit[]" value="' + (unitNames[0] || '') + '"/>';
        row += '<input type="hidden" class="net-unit-cost" name="net_unit_cost[]" value="' + productCost + '"/>';
        row += '<input type="hidden" class="tax-rate" name="tax_rate[]" value="' + (data[3] || 0) + '"/>';
        row += '<input type="hidden" class="tax-value" name="tax[]" value="' + tax.toFixed(modalTransferDecimal) + '"/>';
        row += '<input type="hidden" class="subtotal-value" name="subtotal[]" value="' + finalSubtotal.toFixed(modalTransferDecimal) + '"/>';
        row += '<input type="hidden" class="modal-transfer-tax-hidden" value="' + tax.toFixed(modalTransferDecimal) + '"/>';
        row += '<input type="hidden" class="product-batch-id" name="product_batch_id[]" value=""/>';
        row += '<input type="hidden" class="imei-number" name="imei_number[]" value=""/>';
        row += '</tr>';
        
        $('#modal-transfer-order-body').append(row);
        updateModalTransferEmptyState();
        $('#modal-transfer-product-search').val('');
        
        calculateModalTransferTotals();
    }

    // Remove product from order
    $(document).on('click', '.add-transfer-product-remove-btn', function() {
        var index = parseInt($(this).data('index'));
        $(this).closest('tr').remove();
        
        // Remove from arrays
        if(index >= 0 && index < modalTransferProducts.length) {
            modalTransferProducts.splice(index, 1);
            modalTransferProductCosts.splice(index, 1);
            modalTransferTaxRates.splice(index, 1);
            modalTransferTaxMethods.splice(index, 1);
            modalTransferUnitNames.splice(index, 1);
            modalTransferUnitOperators.splice(index, 1);
            modalTransferUnitOperationValues.splice(index, 1);
        }
        
        // Rebuild arrays from remaining table rows to keep them in sync
        modalTransferProducts = [];
        modalTransferProductCosts = [];
        modalTransferTaxRates = [];
        modalTransferTaxMethods = [];
        modalTransferUnitNames = [];
        modalTransferUnitOperators = [];
        modalTransferUnitOperationValues = [];
        
        $('#modal-transfer-order-body tr').each(function(i) {
            $(this).attr('data-index', i);
            $(this).find('.modal-transfer-product-qty').attr('data-index', i);
            $(this).find('.add-transfer-product-remove-btn').attr('data-index', i);
            
            // Rebuild arrays from hidden inputs
            modalTransferProducts.push($(this).find('input[name="product_id[]"]').val());
            modalTransferProductCosts.push(parseFloat($(this).find('input[name="net_unit_cost[]"]').val()));
        });
        
        updateModalTransferEmptyState();
        calculateModalTransferTotals();
    });

    // Quantity change handler
    $(document).on('input', '.modal-transfer-product-qty', function() {
        var index = $(this).data('index');
        var qty = parseFloat($(this).val()) || 1;
        if(qty < 1) {
            $(this).val(1);
            qty = 1;
        }
        
        var cost = modalTransferProductCosts[index];
        var taxRate = modalTransferTaxRates[index] || 0;
        var taxMethod = modalTransferTaxMethods[index];
        var subtotal = qty * cost;
        var tax = 0;
        if(taxMethod == 1) {
            tax = subtotal * (taxRate / 100);
        } else if(taxMethod == 2) {
            tax = qty * (cost * (taxRate / (100 + taxRate)));
        }
        var finalSubtotal = subtotal + tax;
        
        $(this).closest('tr').find('.modal-transfer-subtotal').text(finalSubtotal.toFixed(modalTransferDecimal));
        $(this).closest('tr').find('.subtotal-value').val(finalSubtotal.toFixed(modalTransferDecimal));
        $(this).closest('tr').find('.tax-value').val(tax.toFixed(modalTransferDecimal));
        $(this).closest('tr').find('.modal-transfer-tax-hidden').val(tax.toFixed(modalTransferDecimal));
        calculateModalTransferTotals();
    });

    // Shipping cost change handler
    $('#modal-transfer-shipping-cost').on('input', function() {
        calculateModalTransferGrandTotal();
    });

    // Submit transfer form
    function submitTransferForm() {
        var formData = new FormData();
        
        // Get form data from step 1
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
        formData.append('created_at', $('#add-transfer-form input[name="created_at"]').val());
        formData.append('from_warehouse_id', $('#modal-from-warehouse-id').val());
        formData.append('to_warehouse_id', $('#modal-to-warehouse-id').val());
        formData.append('status', $('#add-transfer-form select[name="status"]').val());
        formData.append('shipping_cost', $('#modal-transfer-shipping-cost').val() || 0);
        formData.append('note', $('#modal-transfer-note').val() || '');
        
        // Get product data
        var productIds = [];
        var productCodes = [];
        var qtys = [];
        var purchaseUnits = [];
        var netUnitCosts = [];
        var taxRates = [];
        var taxes = [];
        var subtotals = [];
        var productBatchIds = [];
        var imeiNumbers = [];
        
        $('#modal-transfer-order-body tr').each(function() {
            productIds.push($(this).find('input[name="product_id[]"]').val());
            productCodes.push($(this).find('input[name="product_code[]"]').val());
            qtys.push($(this).find('.modal-transfer-product-qty').val());
            purchaseUnits.push($(this).find('input[name="purchase_unit[]"]').val());
            netUnitCosts.push($(this).find('input[name="net_unit_cost[]"]').val());
            taxRates.push($(this).find('input[name="tax_rate[]"]').val());
            taxes.push($(this).find('input[name="tax[]"]').val());
            subtotals.push($(this).find('input[name="subtotal[]"]').val());
            productBatchIds.push($(this).find('input[name="product_batch_id[]"]').val() || '');
            imeiNumbers.push($(this).find('input[name="imei_number[]"]').val() || '');
        });
        
        formData.append('product_id', productIds);
        formData.append('product_code', productCodes);
        formData.append('qty', qtys);
        formData.append('purchase_unit', purchaseUnits);
        formData.append('net_unit_cost', netUnitCosts);
        formData.append('tax_rate', taxRates);
        formData.append('tax', taxes);
        formData.append('subtotal', subtotals);
        formData.append('product_batch_id', productBatchIds);
        formData.append('imei_number', imeiNumbers);
        formData.append('total_qty', $('#modal-transfer-hidden-total-qty').val());
        formData.append('total_tax', $('#modal-transfer-hidden-total-tax').val());
        formData.append('total_cost', $('#modal-transfer-hidden-total-cost').val());
        formData.append('grand_total', $('#modal-transfer-hidden-grand-total').val());
        
        // Handle document upload if exists
        var documentInput = $('#add-transfer-form input[name="document"]')[0];
        if(documentInput && documentInput.files.length > 0) {
            formData.append('document', documentInput.files[0]);
        }
        
        $.ajax({
            type: 'POST',
            url: '{{route("transfers.store")}}',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if(response.error) {
                    alert(response.error);
                } else {
                    alert('Transfer added successfully!');
                    closeAddTransferModal();
                    location.reload();
                }
            },
            error: function(xhr) {
                var errorMsg = 'Error saving transfer.';
                if(xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if(xhr.responseText) {
                    try {
                        var errorData = JSON.parse(xhr.responseText);
                        if(errorData.message) {
                            errorMsg = errorData.message;
                        }
                    } catch(e) {
                        errorMsg = xhr.responseText;
                    }
                }
                alert(errorMsg);
            }
        });
    }

</script>
<script type="text/javascript" src="https://js.stripe.com/v3/"></script>
@endpush

@push('css')
<style>
    /* Main Transfer Container */
    .transfer-main-container {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        align-self: stretch;
        border-radius: 12px;
        background: var(--Greyscale-0, #FFF);
    }

    /* Transfer Page Header Container */
    .transfer-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
    }

    /* Transfer Page Header Content */
    .transfer-page-header-content {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 8px;
        flex: 1 0 0;
        align-self: stretch;
    }

    #transfer-table_wrapper {
        margin: 0 !important;
    }

    /* Transfer Page Title */
    .transfer-page-title {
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

    /* Transfer Add Button */
    .transfer-add-btn {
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

    .transfer-add-btn svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .transfer-add-btn span {
        color: var(--Greyscale-0, #FFF);
        text-align: center;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .transfer-add-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
        text-decoration: none;
    }

    /* Transfer Navigation Container */
    .transfer-nav-container {
        align-self: stretch;
        padding-bottom: 16px;
        padding-left: 20px;
        padding-right: 20px;
        justify-content: flex-end;
        align-items: center;
        gap: 24px;
        display: inline-flex;
        width: 100%;
    }

    /* Transfer Navigation Right Side */
    .transfer-nav-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Transfer Navigation Dropdown Container */
    .transfer-nav-dropdown {
        position: relative;
    }

    /* Transfer Navigation Dropdown Button */
    .transfer-nav-dropdown-btn {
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

    .transfer-nav-dropdown-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .transfer-nav-dropdown-btn:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Dropdown Icon */
    .transfer-nav-dropdown-icon {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .transfer-nav-dropdown-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Dropdown Text */
    .transfer-nav-dropdown-text {
        white-space: nowrap;
    }

    /* Dropdown Arrow */
    .transfer-nav-dropdown-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .transfer-nav-dropdown-arrow svg {
        width: 20px;
        height: 20px;
    }

    /* Show Row Button - Different text color */
    .transfer-nav-dropdown-btn-show {
        color: var(--text-black-900, #000);
    }

    /* Filter Icon - Smaller size */
    .transfer-nav-filter-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        aspect-ratio: 1/1;
        flex-shrink: 0;
    }

    .transfer-nav-filter-icon svg {
        width: 16px;
        height: 16px;
    }

    /* Transfer Navigation Search Container */
    .transfer-nav-search {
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
    .transfer-nav-search-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        aspect-ratio: 1/1;
    }

    .transfer-nav-search-icon svg {
        width: 16px;
        height: 16px;
    }

    /* Search Input */
    .transfer-nav-search-input {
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

    .transfer-nav-search-input::placeholder {
        color: var(--Greyscale-300, #99A1AF);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .transfer-nav-search-input:focus {
        outline: none;
    }

    .transfer-nav-search:focus-within {
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Transfer Filter Container */
    .transfer-filter-container {
        position: relative;
    }

    /* Transfer Filter Dropdown */
    .transfer-filter-dropdown {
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
        z-index: 1100 !important;
    }

    .transfer-filter-dropdown.show {
        display: flex;
    }

    /* Filter Form - Full Width */
    #transfer-filter-form {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 0;
    }

    /* Filter Section */
    .transfer-filter-section {
        display: flex;
        padding: 12px;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    /* Filter Section Header */
    .transfer-filter-section-header {
        display: flex;
        padding: 0;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    /* Filter Section Title */
    .transfer-filter-section-title {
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
    .transfer-filter-date-wrapper {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
    }

    /* Filter Date Display */
    .transfer-filter-date-display {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        position: relative;
        align-self: stretch;
    }

    .transfer-filter-daterangepicker {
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

    .transfer-filter-daterangepicker:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .transfer-filter-date-icon {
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

    .transfer-filter-date-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Filter Location Wrapper */
    .transfer-filter-location-wrapper {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
        width: 100%;
    }

    /* Filter Location Badges Container */
    .transfer-filter-location-badges {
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
    .transfer-filter-location-badge {
        display: flex;
        padding: 4px 8px;
        align-items: center;
        gap: 8px;
        border-radius: 6px;
        border: 1px solid var(--Greyscale-50, #F3F4F6);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    .transfer-filter-badge-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
    }

    .transfer-filter-badge-close {
        color: var(--Greyscale-600, #4B5563);
        cursor: pointer;
        font-size: 16px;
        line-height: 1;
        padding-left: 4px;
        transition: color 0.2s ease;
    }

    .transfer-filter-badge-close:hover {
        color: var(--Greyscale-900, #030712);
    }

    /* Filter Submit Button */
    .transfer-filter-submit-btn {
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

    .transfer-filter-submit-btn:hover {
        background: #1e5fd8;
    }

    /* Show Row Container */
    .transfer-show-row-container {
        position: relative;
    }

    /* Show Row Dropdown */
    .transfer-show-row-dropdown {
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
        z-index: 1100 !important;
    }

    .transfer-show-row-dropdown.show {
        display: flex;
    }

    /* Show Row Option */
    .transfer-show-row-option {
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

    .transfer-show-row-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Show Row Checkmark */
    .transfer-show-row-checkmark {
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

    .transfer-show-row-checkmark svg {
        width: 10.667px;
        height: 10.667px;
    }

    /* Show Row Text */
    .transfer-show-row-text {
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
    .transfer-show-row-option.unchecked .transfer-show-row-checkmark {
        background: var(--Greyscale-200, #D1D5DB);
    }

    .transfer-show-row-option.unchecked .transfer-show-row-checkmark svg {
        display: none;
    }

    /* Export Container */
    .transfer-export-container {
        position: relative;
    }

    /* Export Dropdown */
    .transfer-export-dropdown {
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
        z-index: 1100 !important;
    }

    .transfer-export-dropdown.show {
        display: flex;
    }

    /* Export Option */
    .transfer-export-option {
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

    .transfer-export-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Export Icon */
    .transfer-export-icon {
        display: flex;
        width: 16px;
        height: 16px;
        padding: 2px 2.667px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .transfer-export-icon svg {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
    }

    /* Specific icon sizes */
    .transfer-export-option[data-export="pdf"] .transfer-export-icon svg {
        width: 12px;
        height: 13px;
    }

    .transfer-export-option[data-export="xlsx"] .transfer-export-icon svg {
        width: 16.007px;
        height: 16.007px;
    }

    .transfer-export-option[data-export="csv"] .transfer-export-icon svg {
        width: 13px;
        height: 10px;
    }

    .transfer-export-option[data-export="print"] .transfer-export-icon svg {
        width: 12.158px;
        height: 12.159px;
    }

    /* Export Text */
    .transfer-export-text {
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
    .transfer-table-wrapper .table-responsive {
        width: 100% !important;
        overflow-x: auto;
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

    /* Transfer Content Sections */
    .transfer-content-section {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
        width: 100%;
        padding: 0 20px 20px 20px;
    }

    /* Transfer Table Wrapper */
    .transfer-table-wrapper {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        flex: 1 0 0;
        align-self: stretch;
        width: 100%;
    }

    .transfer-table-wrapper .table-responsive {
        width: 100% !important;
        overflow-x: auto;
    }

    .transfer-table-wrapper .modern-table {
        width: 100% !important;
        margin: 0;
    }

    #transfer-table_wrapper {
        width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    #transfer-table_wrapper .dataTables_scroll {
        width: 100% !important;
    }

    #transfer-table_wrapper .dataTables_scrollHead,
    #transfer-table_wrapper .dataTables_scrollBody {
        width: 100% !important;
    }

    /* Transfer Pagination Container */
    .transfer-pagination-container {
        display: flex;
        padding: 16px 0;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-radius: 0 0 8px 8px;
        position: relative;
    }

    /* Pagination Left - Page Info */
    .transfer-pagination-left {
        display: flex;
        width: 200px;
        align-items: flex-end;
        gap: 10px;
    }

    .transfer-pagination-info {
        color: var(--Greyscale-400, #6A7282);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    /* Pagination Middle - Buttons */
    .transfer-pagination-middle {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    /* Pagination Button Base */
    .transfer-pagination-btn {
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

    .transfer-pagination-btn:hover:not(:disabled) {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .transfer-pagination-btn:disabled {
        background: var(--Greyscale-100, #E5E7EB);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        cursor: not-allowed;
        opacity: 0.6;
    }

    /* Previous/Next Buttons */
    .transfer-pagination-prev,
    .transfer-pagination-next {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .transfer-pagination-prev:disabled {
        background: var(--Greyscale-100, #E5E7EB);
    }

    /* Page Number Buttons */
    .transfer-pagination-page {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .transfer-pagination-page.active {
        border: 1px solid var(--Primary-500---Base, #2D71F8);
        background: var(--Greyscale-0, #FFF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    .transfer-pagination-page:hover:not(.active) {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Pagination Ellipsis */
    .transfer-pagination-ellipsis {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        padding: 0 4px;
    }

    /* Pagination Right - Rows Per Page */
    .transfer-pagination-right {
        display: flex;
        align-items: center;
    }

    .transfer-pagination-rows {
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

    .transfer-pagination-rows:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .transfer-pagination-rows-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
    }

    .transfer-pagination-rows-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .transfer-pagination-rows-arrow svg {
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
    .transfer-pagination-rows-dropdown {
        position: absolute;
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 8px;
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        padding: 4px;
        min-width: 120px;
        z-index: 1100 !important;
    }

    .transfer-pagination-rows-option {
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 6px;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .transfer-pagination-rows-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .transfer-pagination-rows-option.active {
        background: var(--Primary-50, #EFF6FF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    /* Mobile Expandable Cards CSS */
    .transfer-cards-mobile {
        display: none;
        width: 100%;
        gap: 12px;
        flex-direction: column;
        padding: 0;
    }

    .transfer-card-mobile {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .transfer-card-header {
        padding: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        background: #fff;
    }

    .transfer-card-reference {
        font-weight: 600;
        color: #030712;
        font-size: 14px;
    }

    .transfer-card-arrow {
        transition: transform 0.3s ease;
    }

    .transfer-card-mobile.expanded .transfer-card-arrow {
        transform: rotate(180deg);
    }

    .transfer-card-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        background: #fcfcfd;
    }

    .transfer-card-mobile.expanded .transfer-card-content {
        max-height: 500px;
        padding-bottom: 16px;
        border-top: 1px solid #f3f4f6;
    }

    .transfer-card-data-row {
        padding: 8px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #f3f4f6;
    }

    .transfer-card-data-row:last-of-type {
        border-bottom: none;
    }

    .transfer-card-label {
        font-size: 13px;
        color: #6b7280;
    }

    .transfer-card-data {
        font-size: 13px;
        color: #030712;
        font-weight: 500;
        text-align: right;
    }

    .transfer-card-actions-row {
        padding: 12px 16px 0;
        display: flex;
        justify-content: flex-end;
    }

    .transfer-card-action-btn {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    /* Mobile Bottom Sheet Drawer */
    .mobile-bottom-sheet {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: none;
        z-index: 10000;
        align-items: flex-end;
    }

    .mobile-bottom-sheet.show {
        display: flex;
    }

    .mobile-bottom-sheet-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(2px);
    }

    .mobile-bottom-sheet-content {
        position: relative;
        width: 100%;
        background: #fff;
        border-radius: 16px 16px 0 0;
        padding-bottom: env(safe-area-inset-bottom);
        transform: translateY(100%);
        transition: transform 0.3s ease-out;
    }

    .mobile-bottom-sheet.show .mobile-bottom-sheet-content {
        transform: translateY(0);
    }

    .mobile-bottom-sheet-header {
        padding: 16px;
        border-bottom: 1px solid #f3f4f6;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .mobile-bottom-sheet-title {
        font-size: 16px;
        font-weight: 600;
        margin: 0;
    }

    .mobile-bottom-sheet-close {
        background: none;
        border: none;
        padding: 4px;
        cursor: pointer;
    }

    .mobile-bottom-sheet-body {
        padding: 8px;
    }

    .mobile-action-item {
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        color: #030712;
        text-decoration: none;
        font-weight: 500;
        border-radius: 12px;
        margin-bottom: 4px;
    }

    .mobile-action-item:hover {
        background: #f9fafb;
        text-decoration: none;
        color: #030712;
    }

    @media (max-width: 768px) {
        .desktop-only {
            display: none !important;
        }
        .transfer-cards-mobile {
            display: flex;
        }
        .transfer-content-section {
            padding: 0 16px 16px 16px;
        }

        .transfer-nav-container {
            flex-direction: column;
            gap: 12px;
            padding: 16px;
            align-items: stretch;
            display: flex;
        }

        .transfer-nav-right {
            flex-direction: row !important;
            flex-wrap: wrap !important;
            width: 100% !important;
            gap: 8px !important;
            display: flex !important;
        }

        .transfer-nav-search {
            width: calc(75% - 4px) !important;
            margin: 0 !important;
        }

        .transfer-filter-container {
            width: calc(25% - 4px) !important;
            margin: 0 !important;
        }

        .transfer-filter-container .transfer-nav-dropdown-btn {
            width: 100% !important;
            justify-content: center !important;
            padding: 0 !important;
        }
        
        .transfer-filter-container .transfer-nav-dropdown-text {
            display: none !important;
        }

        .transfer-show-row-container,
        .transfer-export-container {
            width: 100% !important;
            margin: 0 !important;
        }
    }

    /* ==================== ADD TRANSFER MODAL STYLES ==================== */
    
    /* Modal Backdrop */
    .add-transfer-modal-backdrop {
        position: absolute;
        width: 100%;
        height: 100%;
        background: var(--Overlay, rgba(10, 10, 10, 0.20));
        backdrop-filter: blur(4px);
    }

    /* Modal Container - Positioned at right end */
    .add-transfer-modal-container {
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
    .add-transfer-modal-content {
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
    .add-transfer-modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .add-transfer-modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 20px;
        font-weight: 600;
        margin: 0;
    }

    .add-transfer-modal-close {
        background: none;
        border: none;
        padding: 4px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .add-transfer-modal-close:hover {
        opacity: 0.7;
    }

    /* Steps Banner */
    .add-transfer-steps-banner {
        display: flex;
        padding: 16px 24px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        overflow-x: auto;
    }

    .add-transfer-step-item {
        display: flex;
        align-items: center;
        gap: 8px;
        opacity: 0.5;
        transition: opacity 0.2s ease;
    }

    .add-transfer-step-item.active,
    .add-transfer-step-item.finished {
        opacity: 1;
    }

    .add-transfer-step-number {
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

    .add-transfer-step-item.active .add-transfer-step-number {
        background: var(--Primary-500---Base, #2D71F8);
        color: #FFF;
        border-color: var(--Primary-500---Base, #2D71F8);
    }

    .add-transfer-step-item.finished .add-transfer-step-number {
        background: #10B981;
        color: #FFF;
        border-color: #10B981;
    }

    .add-transfer-step-text {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        white-space: nowrap;
    }

    /* Step Content */
    .add-transfer-step-content {
        flex: 1 1 auto;
        align-self: stretch;
        overflow-y: auto;
        min-height: 0;
    }

    /* Form Styles */
    .add-transfer-form {
        display: flex;
        padding: 24px;
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
        flex: 1 0 0;
        align-self: stretch;
    }

    .add-transfer-form-group {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
    }

    .add-transfer-label {
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .add-transfer-input,
    .add-transfer-select,
    .add-transfer-textarea {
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
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.14px;
        width: 100%;
    }

    .add-transfer-input:focus,
    .add-transfer-select:focus,
    .add-transfer-textarea:focus {
        outline: none;
        border-color: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .add-transfer-textarea {
        height: auto;
        min-height: 80px;
        resize: vertical;
        padding: 12px;
    }

    .add-transfer-hint {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 400;
        line-height: 150%;
    }

    .add-transfer-file-input {
        padding: 8px 12px;
        cursor: pointer;
    }

    /* Search Wrapper */
    .add-transfer-search-wrapper {
        display: flex;
        align-items: center;
        position: relative;
        width: 100%;
    }

    .add-transfer-search-icon {
        position: absolute;
        left: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }

    .add-transfer-search-input {
        padding-left: 40px;
    }

    /* Products Table */
    .add-transfer-products-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .add-transfer-products-table {
        width: 100%;
        border-collapse: collapse;
    }

    .add-transfer-products-table th,
    .add-transfer-products-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
    }

    .add-transfer-products-table th {
        background: var(--Greyscale-50, #F3F4F6);
        font-weight: 600;
        color: var(--Greyscale-700, #374151);
    }

    .add-transfer-products-table td {
        color: var(--Greyscale-900, #030712);
    }

    .add-transfer-products-table tbody tr:last-child td {
        border-bottom: none;
    }

    .add-transfer-product-qty-input {
        width: 80px;
        padding: 6px 8px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 6px;
    }

    .add-transfer-batch-input {
        width: 120px;
        padding: 6px 8px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 6px;
        font-size: 13px;
    }

    .add-transfer-product-remove-btn {
        background: none;
        border: none;
        padding: 4px;
        cursor: pointer;
        color: var(--Greyscale-500, #6B7280);
    }

    .add-transfer-product-remove-btn:hover {
        color: #EF4444;
    }

    .add-transfer-totals-row {
        background: var(--Greyscale-50, #F3F4F6);
        font-weight: 600;
    }

    .add-transfer-empty-products {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 48px 24px;
        gap: 16px;
        text-align: center;
    }

    .add-transfer-empty-icon {
        opacity: 0.5;
    }

    .add-transfer-empty-text {
        color: var(--Greyscale-500, #6B7280);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
    }

    /* Summary Card */
    .add-transfer-summary-card {
        display: flex;
        padding: 20px;
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-50, #F3F4F6);
    }

    .add-transfer-summary-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-weight: 600;
        margin: 0 0 8px 0;
    }

    .add-transfer-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        color: var(--Greyscale-700, #374151);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
    }

    .add-transfer-grand-total {
        padding-top: 12px;
        border-top: 1px solid var(--Greyscale-200, #D1D5DB);
        color: var(--Greyscale-900, #030712);
        font-weight: 600;
        font-size: 16px;
    }

    /* Modal Footer */
    .add-transfer-modal-footer {
        display: flex;
        padding: 20px 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .add-transfer-back-btn,
    .add-transfer-continue-btn {
        display: flex;
        height: 40px;
        padding: 0 20px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .add-transfer-continue-btn {
        background: var(--Primary-500---Base, #2D71F8);
        color: #FFF;
        border: none;
    }

    .add-transfer-continue-btn:hover {
        background: #1e5fd8;
    }

    .add-transfer-back-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Fix: bootstrap-select wrapper inherits styles */
    #add-transfer-modal .bootstrap-select.add-transfer-select {
        display: block;
        height: auto;
        padding: 0;
        border: none;
        background: transparent;
        box-shadow: none;
    }

    #add-transfer-modal .bootstrap-select > .dropdown-toggle {
        display: flex;
        height: 48px;
        padding: 12px 48px 12px 16px;
        align-items: center;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB) !important;
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 2px 0 rgba(44, 54, 53, 0.05);
        font-size: 14px;
        font-weight: 500;
        color: var(--Greyscale-900, #030712);
        transition: all 0.2s ease;
    }

    #add-transfer-modal .bootstrap-select > .dropdown-toggle:hover {
        border-color: var(--Greyscale-200, #D1D5DB) !important;
        box-shadow: 0 1px 3px 0 rgba(44, 54, 53, 0.1);
    }

    #add-transfer-modal .bootstrap-select > .dropdown-toggle:focus {
        outline: none;
        border-color: var(--Primary-500---Base, #2D71F8) !important;
        box-shadow: 0 1px 2px 0 rgba(44, 54, 53, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.15);
    }

    #add-transfer-modal .bootstrap-select.open > .dropdown-toggle {
        border-color: var(--Primary-500---Base, #2D71F8) !important;
        box-shadow: 0 1px 3px 0 rgba(44, 54, 53, 0.1), 0 0 0 3px rgba(45, 113, 248, 0.15);
    }

    #add-transfer-modal .bootstrap-select .filter-option {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        letter-spacing: -0.14px;
    }

    #add-transfer-modal .bootstrap-select .filter-option-inner-inner {
        font-weight: 500;
    }

    #add-transfer-modal .bootstrap-select .dropdown-toggle::after {
        display: none;
    }

    /* Custom dropdown menu styling */
    #add-transfer-modal .bootstrap-select .dropdown-menu {
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        padding: 8px 0;
        max-height: 300px;
        overflow-y: auto;
    }

    #add-transfer-modal .bootstrap-select .dropdown-menu.inner {
        border-radius: 8px;
        border: none;
        box-shadow: none;
        padding: 0;
    }

    #add-transfer-modal .bootstrap-select .dropdown-menu > li > a {
        padding: 12px 16px;
        font-size: 14px;
        font-weight: 500;
        color: var(--Greyscale-900, #030712);
        border-radius: 0;
        transition: all 0.15s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    #add-transfer-modal .bootstrap-select .dropdown-menu > li > a:hover {
        background-color: var(--Greyscale-50, #F3F4F6);
        color: var(--Greyscale-900, #030712);
    }

    #add-transfer-modal .bootstrap-select .dropdown-menu > li.selected > a {
        background-color: var(--Primary-50, #EFF6FF);
        color: var(--Primary-500---Base, #2D71F8);
        font-weight: 600;
    }

    /* Live search styling */
    #add-transfer-modal .bootstrap-select .bs-searchbox {
        padding: 8px 12px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    #add-transfer-modal .bootstrap-select .bs-searchbox .form-control {
        border-radius: 8px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        padding: 8px 12px;
        font-size: 14px;
    }

    #add-transfer-modal .bootstrap-select .bs-searchbox .form-control:focus {
        border-color: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Status icons styling */
    #add-transfer-modal .bootstrap-select .dropdown-menu > li > a i.fa {
        width: 16px;
        text-align: center;
        opacity: 0.8;
    }

    #add-transfer-modal .bootstrap-select .dropdown-menu > li.selected > a i.fa {
        opacity: 1;
    }

    /* Hide default modal backdrop */
    #add-transfer-modal + .modal-backdrop {
        display: none !important;
    }

    /* Modal show/hide */
    #add-transfer-modal {
        display: none;
    }

    #add-transfer-modal.show {
        display: block;
    }

    #add-transfer-modal.show .add-transfer-modal-container {
        display: flex;
    }

    @media (max-width: 768px) {
        .add-transfer-modal-container {
            width: 100%;
            padding: 0;
        }

        .add-transfer-modal-content {
            width: 100%;
            border-radius: 16px 16px 0 0;
            max-height: 90vh;
        }
    }

    /* Ensure bootstrap-select dropdowns appear on top */
    .bootstrap-select.show .dropdown-menu {
        z-index: 1100 !important;
    }

    .bootstrap-select .dropdown-menu {
        z-index: 1100 !important;
    }

    /* Ensure datepicker appears on top */
    .daterangepicker {
        z-index: 1100 !important;
    }

    /* Ensure autocomplete dropdown appears on top */
    .ui-autocomplete {
        z-index: 1100 !important;
    }

    /* Style for "No products found" message in autocomplete */
    .ui-autocomplete .ui-menu-item.ui-autocomplete-no-results {
        cursor: default !important;
        opacity: 0.6;
        font-style: italic;
        color: #6B7280;
        pointer-events: none;
    }

    .ui-autocomplete .ui-menu-item.ui-autocomplete-no-results:hover {
        background: transparent !important;
        border: none !important;
    }
</style>
@endpush
