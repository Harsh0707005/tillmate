@extends('backend.layout.main')
@section('content')

<x-success-message key="message" />
<x-error-message key="not_permitted" />

<section style="padding:0;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section">
        <a href="{{ url('/dashboard') }}">MENU</a>
        <span>›</span>
        <span class="active">SALE RETURN LIST</span>
    </div>
    
    <div class="container-fluid">
        <!-- Return Page Header Container -->
        <div class="return-page-header">
            <h1 class="return-page-title">Sale Return List</h1>
            <div class="return-header-buttons">
                @if(in_array("returns-add", $all_permission))
                    <a href="#" data-toggle="modal" data-target="#add-sale-return" class="btn return-add-btn add-return-btn">+ Add Return</a>
                @endif
            </div>
        </div>
        
        <!-- Return Navigation Container -->
        <div class="return-nav-container">
            <div class="return-nav-left">
                <span class="return-nav-title">Sale Return List</span>
            </div>
            <div class="return-nav-right">
                <!-- Search Input -->
                <div class="return-nav-search">
                    <span class="return-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="return-nav-search-input" placeholder="Search by name or ID">
                </div>
                
                <!-- Filter Button -->
                <div class="return-nav-dropdown return-filter-container">
                    <button class="return-nav-dropdown-btn return-nav-filter-btn" type="button" id="return-filter-btn">
                        <span class="return-nav-filter-icon">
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
                        <span class="return-nav-dropdown-text">Filter</span>
                    </button>
                    
                    <!-- Filter Dropdown -->
                    <div class="return-filter-dropdown" id="return-filter-dropdown">
                        {!! Form::open(['route' => 'return-sale.index', 'method' => 'get', 'id' => 'return-filter-form']) !!}
                        <!-- Filter by Date Section -->
                        <div class="return-filter-section">
                            <div class="return-filter-section-header">
                                <h4 class="return-filter-section-title">Filter by Date</h4>
                            </div>
                            <div class="return-filter-date-wrapper">
                                <div class="input-group">
                                    <input type="text" class="daterangepicker-field form-control return-filter-date-input" value="{{$starting_date}} To {{$ending_date}}" required />
                                    <input type="hidden" name="starting_date" value="{{$starting_date}}" />
                                    <input type="hidden" name="ending_date" value="{{$ending_date}}" />
                                </div>
                            </div>
                        </div>
                        
                        <!-- Filter by Location Section -->
                        <div class="return-filter-section @if(\Auth::user()->role_id > 2){{'d-none'}}@endif">
                            <div class="return-filter-section-header">
                                <h4 class="return-filter-section-title">Filter by Location</h4>
                            </div>
                            <div class="return-filter-location-wrapper">
                                <div class="return-filter-location-badges" id="return-filter-location-badges">
                                    @if($warehouse_id == 0)
                                        <span class="return-filter-location-badge" data-value="0">
                                            <span class="return-filter-badge-text">{{__('db.All Warehouse')}}</span>
                                            <span class="return-filter-badge-close">×</span>
                                        </span>
                                    @else
                                        @foreach($lims_warehouse_list as $warehouse)
                                            @if($warehouse->id == $warehouse_id)
                                                <span class="return-filter-location-badge" data-value="{{$warehouse->id}}">
                                                    <span class="return-filter-badge-text">{{$warehouse->name}}</span>
                                                    <span class="return-filter-badge-close">×</span>
                                                </span>
                                            @endif
                                        @endforeach
                                    @endif
                                </div>
                                <select id="return-filter-warehouse-id" name="warehouse_id" class="selectpicker form-control return-filter-warehouse-select" data-live-search="true" data-live-search-style="begins" style="display: none;">
                                    <option value="0" @if($warehouse_id == 0) selected @endif>{{__('db.All Warehouse')}}</option>
                                    @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}" @if($warehouse->id == $warehouse_id) selected @endif>{{$warehouse->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <!-- Filter Submit Button -->
                        <div class="return-filter-section">
                            <button type="submit" class="return-filter-submit-btn">Apply Filter</button>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
                
                <!-- Show Row Dropdown -->
                <div class="return-nav-dropdown return-show-row-container">
                    <button class="return-nav-dropdown-btn return-nav-dropdown-btn-show" type="button" id="return-show-row-btn">
                        <span class="return-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="return-nav-dropdown-text">Show Row</span>
                        <span class="return-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Show Row Dropdown Menu -->
                    <div class="return-show-row-dropdown" id="return-show-row-dropdown">
                        <div class="return-show-row-option" data-column="all">
                            <span class="return-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="return-show-row-text">Show all</span>
                        </div>
                        <div class="return-show-row-option" data-column="date">
                            <span class="return-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="return-show-row-text">Date</span>
                        </div>
                        <div class="return-show-row-option" data-column="reference_no">
                            <span class="return-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="return-show-row-text">Reference</span>
                        </div>
                        <div class="return-show-row-option" data-column="sale_reference">
                            <span class="return-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="return-show-row-text">Sale Reference</span>
                        </div>
                        <div class="return-show-row-option" data-column="warehouse">
                            <span class="return-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="return-show-row-text">Warehouse</span>
                        </div>
                        <div class="return-show-row-option" data-column="biller">
                            <span class="return-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="return-show-row-text">Biller</span>
                        </div>
                        <div class="return-show-row-option" data-column="customer">
                            <span class="return-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="return-show-row-text">Customer</span>
                        </div>
                        <div class="return-show-row-option" data-column="grand_total">
                            <span class="return-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="return-show-row-text">Grand Total</span>
                        </div>
                        <div class="return-show-row-option" data-column="actions">
                            <span class="return-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="return-show-row-text">Actions</span>
                        </div>
                    </div>
                </div>
                
                <!-- Export/Print List Dropdown -->
                <div class="return-nav-dropdown return-export-container">
                    <button class="return-nav-dropdown-btn" type="button" id="return-export-btn">
                        <span class="return-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="return-nav-dropdown-text">Export/Print List</span>
                        <span class="return-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Export Dropdown Menu -->
                    <div class="return-export-dropdown" id="return-export-dropdown">
                        <div class="return-export-option" data-export="pdf">
                            <span class="return-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="return-export-text">Export as .PDF</span>
                        </div>
                        <div class="return-export-option" data-export="xlsx">
                            <span class="return-export-icon">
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
                            <span class="return-export-text">Export as .XLSX</span>
                        </div>
                        <div class="return-export-option" data-export="csv">
                            <span class="return-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                    <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                </svg>
                            </span>
                            <span class="return-export-text">Export as .CSV</span>
                        </div>
                        <div class="return-export-option" data-export="print">
                            <span class="return-export-icon">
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
                            <span class="return-export-text">Print Return List</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
    <!-- Return List Content -->
    <div class="return-content-section" id="return-list-content">
    
    <!-- Mobile Cards View -->
    <div class="return-cards-mobile" id="return-cards-mobile">
        <!-- Cards will be populated dynamically from DataTable -->
    </div>
    
    <div class="table-responsive">
        <table id="return-table" class="table return-list modern-table" style="width: 100%">
            <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>{{__('db.date')}}</th>
                    <th>{{__('db.reference')}}</th>
                    <th>{{__('db.Sale Reference')}}</th>
                    <th>{{__('db.Warehouse')}}</th>
                    <th>{{__('db.Biller')}}</th>
                    <th>{{__('db.customer')}}</th>
                    <th>{{__('db.grand total')}}</th>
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
            </tfoot>
        </table>
    </div>
    
    <!-- Pagination Container -->
    <div class="return-pagination-container">
        <!-- Left: Page Info -->
        <div class="return-pagination-left">
            <span class="return-pagination-info">Page 1 of 1</span>
        </div>
        
        <!-- Middle: Pagination Buttons -->
        <div class="return-pagination-middle">
            <button class="return-pagination-btn return-pagination-prev" type="button" disabled>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <!-- Page numbers will be dynamically generated -->
            <button class="return-pagination-btn return-pagination-next" type="button">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        
        <!-- Right: Rows Per Page -->
        <div class="return-pagination-right">
            <div class="return-pagination-rows">
                <span class="return-pagination-rows-text">10 data per row</span>
                <span class="return-pagination-rows-arrow">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
        </div>
    </div>
    </div>

    <div id="return-details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
        <div role="document" class="modal-dialog">
          <div class="modal-content">
            <div class="container mt-3 pb-2 border-bottom">
            <div class="row">
                <div class="col-md-6 d-print-none">
                    <button id="print-btn" type="button" class="btn btn-default btn-sm"><i class="dripicons-print"></i> {{__('db.Print')}}</button>
                    {{ Form::open(['route' => 'return-sale.sendmail', 'method' => 'post', 'class' => 'sendmail-form'] ) }}
                        <input type="hidden" name="return_id">
                        <button class="btn btn-default btn-sm d-print-none"><i class="dripicons-mail"></i> {{__('db.Email')}}</button>
                    {{ Form::close() }}
                </div>
                <div class="col-md-6 d-print-none">
                    <button type="button" id="close-btn" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                </div>
                <div class="col-md-12">
                    <h3 id="exampleModalLabel" class="modal-title text-center container-fluid">{{$general_setting->site_title}}</h3>
                </div>
                <div class="col-md-12 text-center">
                    <i style="font-size: 15px;">{{__('db.Return Details')}}</i>
                </div>
            </div>
        </div>
                <div id="return-content" class="modal-body">
                </div>
                <br>
                <table class="table table-bordered product-return-list">
                    <thead>
                        <th>#</th>
                        <th>{{__('db.product')}}</th>
                        <th>{{__('db.Batch No')}}</th>
                        <th>{{__('db.Qty')}}</th>
                        <th>{{__('db.Unit Price')}}</th>
                        <th>{{__('db.Tax')}}</th>
                        <th>{{__('db.Discount')}}</th>
                        <th>{{__('db.Subtotal')}}</th>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                <div id="return-footer" class="modal-body"></div>
          </div>
        </div>
    </div>
</section>

@endsection

@push('css')
<style>
    /* Breadcrumb Section */
    .breadcrumb-section {
        background: #f3f4f6;
        padding: 6px 20px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        margin: 0;
        margin-top: 0;
    }

    .breadcrumb-section a {
        color: #6a7282;
        text-decoration: none;
        font-weight: 500;
    }

    .breadcrumb-section span {
        color: #6a7282;
    }

    .breadcrumb-section .active {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 4px;
        padding: 6px 8px;
        color: #000000;
        font-weight: 500;
    }

    /* Container Fluid Spacing */
    .container-fluid {
        padding: 0 20px;
    }

    /* Return Page Header Container */
    .return-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
        margin-bottom: 20px;
    }

    /* Return Page Title */
    .return-page-title {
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

    /* Return Header Buttons Container */
    .return-header-buttons {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    /* Return Add Button */
    .return-add-btn {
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

    .return-add-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
        text-decoration: none;
    }

    /* Return Navigation Container */
    .return-nav-container {
        display: flex;
        padding: 0 20px 16px 20px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
    }

    /* Return Navigation Left Side */
    .return-nav-left {
        display: flex;
        align-items: center;
    }

    .return-nav-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.32px;
    }

    /* Return Navigation Right Side */
    .return-nav-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Return Navigation Dropdown Container */
    .return-nav-dropdown {
        position: relative;
    }

    /* Return Navigation Dropdown Button */
    .return-nav-dropdown-btn {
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

    .return-nav-dropdown-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .return-nav-dropdown-btn:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Dropdown Icon */
    .return-nav-dropdown-icon {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .return-nav-dropdown-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Dropdown Text */
    .return-nav-dropdown-text {
        white-space: nowrap;
    }

    /* Dropdown Arrow */
    .return-nav-dropdown-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .return-nav-dropdown-arrow svg {
        width: 20px;
        height: 20px;
    }

    /* Show Row Button - Different text color */
    .return-nav-dropdown-btn-show {
        color: var(--text-black-900, #000);
    }

    /* Filter Icon - Smaller size */
    .return-nav-filter-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        aspect-ratio: 1/1;
        flex-shrink: 0;
    }

    .return-nav-filter-icon svg {
        width: 16px;
        height: 16px;
    }

    /* Return Navigation Search Container */
    .return-nav-search {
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
    .return-nav-search-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        aspect-ratio: 1/1;
    }

    .return-nav-search-icon svg {
        width: 16px;
        height: 16px;
    }

    /* Search Input */
    .return-nav-search-input {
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

    .return-nav-search-input::placeholder {
        color: var(--Greyscale-300, #99A1AF);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .return-nav-search-input:focus {
        outline: none;
    }

    .return-nav-search:focus-within {
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Return Filter Container */
    .return-filter-container {
        position: relative;
    }

    /* Return Filter Dropdown */
    .return-filter-dropdown {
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

    .return-filter-dropdown.show {
        display: flex;
    }

    /* Filter Form - Full Width */
    #return-filter-form {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 0;
    }

    /* Filter Section */
    .return-filter-section {
        display: flex;
        padding: 12px;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    /* Filter Section Header */
    .return-filter-section-header {
        display: flex;
        padding: 0;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    /* Filter Section Title */
    .return-filter-section-title {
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
    .return-filter-date-wrapper {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
        width: 100%;
    }

    .return-filter-date-input {
        width: 100%;
        height: 40px;
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    /* Filter Location Wrapper */
    .return-filter-location-wrapper {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
        width: 100%;
    }

    /* Filter Location Badges Container */
    .return-filter-location-badges {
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
    .return-filter-location-badge {
        display: flex;
        padding: 4px 8px;
        align-items: center;
        gap: 8px;
        border-radius: 6px;
        border: 1px solid var(--Greyscale-50, #F3F4F6);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    .return-filter-badge-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
    }

    .return-filter-badge-close {
        color: var(--Greyscale-600, #4B5563);
        cursor: pointer;
        font-size: 16px;
        line-height: 1;
        padding-left: 4px;
        transition: color 0.2s ease;
    }

    .return-filter-badge-close:hover {
        color: var(--Greyscale-900, #030712);
    }

    /* Filter Submit Button */
    .return-filter-submit-btn {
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

    .return-filter-submit-btn:hover {
        background: #1e5fd8;
    }

    /* Show Row Container */
    .return-show-row-container {
        position: relative;
    }

    /* Show Row Dropdown */
    .return-show-row-dropdown {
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

    .return-show-row-dropdown.show {
        display: flex;
    }

    /* Show Row Option */
    .return-show-row-option {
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

    .return-show-row-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Show Row Checkmark */
    .return-show-row-checkmark {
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

    .return-show-row-checkmark svg {
        width: 10.667px;
        height: 10.667px;
    }

    /* Show Row Text */
    .return-show-row-text {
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
    .return-show-row-option.unchecked .return-show-row-checkmark {
        background: var(--Greyscale-200, #D1D5DB);
    }

    .return-show-row-option.unchecked .return-show-row-checkmark svg {
        display: none;
    }

    /* Export Container */
    .return-export-container {
        position: relative;
    }

    /* Export Dropdown */
    .return-export-dropdown {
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

    .return-export-dropdown.show {
        display: flex;
    }

    /* Export Option */
    .return-export-option {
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

    .return-export-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Export Icon */
    .return-export-icon {
        display: flex;
        width: 16px;
        height: 16px;
        padding: 2px 2.667px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .return-export-icon svg {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
    }

    /* Specific icon sizes */
    .return-export-option[data-export="pdf"] .return-export-icon svg {
        width: 12px;
        height: 13px;
    }

    .return-export-option[data-export="xlsx"] .return-export-icon svg {
        width: 16.007px;
        height: 16.007px;
    }

    .return-export-option[data-export="csv"] .return-export-icon svg {
        width: 13px;
        height: 10px;
    }

    .return-export-option[data-export="print"] .return-export-icon svg {
        width: 12.158px;
        height: 12.159px;
    }

    /* Export Text */
    .return-export-text {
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

    /* Return Content Sections */
    .return-content-section {
        width: 100%;
    }

    /* Return Pagination Container */
    .return-pagination-container {
        display: flex;
        padding: 16px 0;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-radius: 0 0 8px 8px;
        position: relative;
    }

    /* Pagination Left - Page Info */
    .return-pagination-left {
        display: flex;
        width: 200px;
        align-items: flex-end;
        gap: 10px;
    }

    .return-pagination-info {
        color: var(--Greyscale-400, #6A7282);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    /* Pagination Middle - Buttons */
    .return-pagination-middle {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    /* Pagination Button Base */
    .return-pagination-btn {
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

    .return-pagination-btn:hover:not(:disabled) {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .return-pagination-btn:disabled {
        background: var(--Greyscale-100, #E5E7EB);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        cursor: not-allowed;
        opacity: 0.6;
    }

    /* Previous/Next Buttons */
    .return-pagination-prev,
    .return-pagination-next {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .return-pagination-prev:disabled {
        background: var(--Greyscale-100, #E5E7EB);
    }

    /* Page Number Buttons */
    .return-pagination-page {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .return-pagination-page.active {
        border: 1px solid var(--Primary-500---Base, #2D71F8);
        background: var(--Greyscale-0, #FFF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    .return-pagination-page:hover:not(.active) {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Pagination Ellipsis */
    .return-pagination-ellipsis {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        padding: 0 4px;
    }

    /* Pagination Right - Rows Per Page */
    .return-pagination-right {
        display: flex;
        align-items: center;
    }

    .return-pagination-rows {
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

    .return-pagination-rows:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .return-pagination-rows-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
    }

    .return-pagination-rows-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .return-pagination-rows-arrow svg {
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
    .return-pagination-rows-dropdown {
        position: absolute;
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 8px;
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        padding: 4px;
        min-width: 120px;
        z-index: 1000;
    }

    .return-pagination-rows-option {
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 6px;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .return-pagination-rows-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .return-pagination-rows-option.active {
        background: var(--Primary-50, #EFF6FF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    /* Additional Styles for Consistency */
    .return-content-section {
        padding: 0 20px;
    }

    /* Ensure table container has proper spacing */
    #return-list-content {
        padding-bottom: 20px;
    }

    /* Modal Styles - Keep existing modal functional */
    #return-details .modal-content {
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    #return-details .modal-header {
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        padding: 20px 24px;
    }

    #return-details .modal-body {
        padding: 24px;
    }

    /* Action buttons in table */
    .return-action-menu-container {
        position: relative;
        display: inline-block;
    }

    /* Ensure DataTables doesn't override our styles */
    #return-table_wrapper {
        padding: 0;
    }

    #return-table_wrapper .dataTables_scrollHead {
        border-radius: 12px 12px 0 0;
    }

    /* Fix for selectpicker in filter */
    .return-filter-warehouse-select {
        display: none !important;
    }

    .return-filter-location-badges {
        min-height: 40px;
    }

    /* Ensure filter date input is styled */
    .return-filter-date-input {
        width: 100% !important;
        height: 40px !important;
        padding: 8px 12px !important;
        border-radius: 10px !important;
        border: 1px solid var(--Greyscale-100, #E5E7EB) !important;
        background: var(--Greyscale-0, #FFF) !important;
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03) !important;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
        font-size: 14px !important;
    }

    .return-filter-date-input:focus {
        outline: none !important;
        border-color: var(--Greyscale-200, #D1D5DB) !important;
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1) !important;
    }

    /* Input group styling in filter */
    .return-filter-date-wrapper .input-group {
        width: 100%;
    }

    .return-filter-date-wrapper .input-group .form-control {
        border-radius: 10px;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .return-nav-container {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .return-nav-right {
            width: 100%;
            flex-wrap: wrap;
        }

        .return-nav-search {
            width: 100%;
        }

        .return-page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .return-header-buttons {
            width: 100%;
        }

        .return-add-btn {
            width: 100%;
        }
    }

    /* Override any conflicting Bootstrap styles */
    .return-page-header .btn,
    .return-header-buttons .btn {
        margin: 0;
    }

    /* Ensure proper z-index for dropdowns */
    .return-filter-dropdown,
    .return-show-row-dropdown,
    .return-export-dropdown {
        z-index: 1050;
    }

    /* Fix for DataTables wrapper */
    #return-table_wrapper .dataTables_scrollBody {
        border: none;
    }

    /* Ensure table footer is styled */
    .modern-table tfoot {
        background: #f8f9fa;
        font-weight: 600;
    }

    .modern-table tfoot th {
        padding: 12px 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    /* Style for action column */
    .modern-table tbody td:last-child {
        text-align: center;
    }

    /* Ensure section has no extra padding */
    section[style*="padding:0"] {
        padding: 0 !important;
    }

    /* ==================== MOBILE CARDS STYLES ==================== */
    
    /* Mobile Cards Container */
    .return-cards-mobile {
        display: none;
        width: 100%;
        padding: 0;
        margin-top: 16px;
    }

    /* Mobile Card Item */
    .return-card-mobile {
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        border-left: none;
        border-right: none;
        border-radius: 0;
        margin-bottom: 0px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .return-card-mobile:first-child {
        border-top: 1px solid #e5e7eb;
    }

    /* Card Header */
    .return-card-header {
        display: flex;
        align-items: center;
        padding: 16px;
        cursor: pointer;
        background: #fff;
        transition: background 0.2s ease;
        gap: 12px;
    }

    .return-card-header:hover {
        background: #f9fafb;
    }

    .return-card-header.expanded {
        background: #f3f4f6;
        border-bottom: 1px solid #e5e7eb;
    }

    /* Card Icon */
    .return-card-icon {
        display: flex;
        width: 40px;
        height: 40px;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
        background: #EFF6FF;
        flex-shrink: 0;
    }

    .return-card-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Card Title */
    .return-card-title {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }

    .return-card-ref {
        color: #030712;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.4;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .return-card-date {
        color: #6B7280;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 400;
        line-height: 1.4;
    }

    /* Card Expand Icon */
    .return-card-expand-icon {
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .return-card-header.expanded .return-card-expand-icon {
        transform: rotate(180deg);
    }

    /* Card Body */
    .return-card-body {
        display: none;
        padding: 16px;
        background: #fafafa;
        border-top: none;
    }

    .return-card-mobile.expanded .return-card-body {
        display: block;
    }

    /* Card Details */
    .return-card-details {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 16px;
    }

    .return-card-detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .return-card-label {
        color: #6B7280;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 400;
    }

    .return-card-value {
        color: #030712;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 500;
        text-align: right;
    }

    .return-card-total {
        color: #059669;
        font-weight: 600;
        font-size: 14px;
    }

    /* Card Actions */
    .return-card-actions {
        display: flex;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px solid #e5e7eb;
    }

    .return-card-action-btn {
        flex: 1;
        display: flex;
        height: 36px;
        padding: 0 12px;
        justify-content: center;
        align-items: center;
        gap: 6px;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        background: #fff;
        color: #374151;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .return-card-action-btn:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }

    .return-card-action-view {
        background: #2D71F8;
        border-color: #2D71F8;
        color: #fff;
    }

    .return-card-action-view:hover {
        background: #1e5fd8;
        border-color: #1e5fd8;
        color: #fff;
    }

    /* Mobile Responsive Styles */
    @media (max-width: 767px) {
        /* Show mobile cards, hide table */
        .return-cards-mobile {
            display: block;
        }

        .table-responsive {
            display: none !important;
        }

        /* Full width navigation elements */
        .return-page-header {
            flex-direction: column;
            align-items: stretch;
            padding: 16px;
            gap: 12px;
        }

        .return-page-title {
            font-size: 22px;
            text-align: left;
        }

        .return-header-buttons {
            width: 100%;
        }

        .return-add-btn {
            width: 100%;
        }

        .return-nav-container {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            padding: 0 16px 16px 16px;
        }

        .return-nav-left {
            display: none;
        }

        .return-nav-right {
            flex-direction: column;
            width: 100%;
            gap: 8px;
        }

        .return-nav-search {
            width: 100%;
            order: 1;
        }

        .return-nav-dropdown {
            width: 100%;
        }

        .return-nav-dropdown-btn {
            width: 100%;
            justify-content: center;
        }

        .return-filter-container {
            order: 2;
        }

        .return-show-row-container {
            order: 3;
        }

        .return-export-container {
            order: 4;
        }

        .return-filter-dropdown {
            width: calc(100vw - 32px);
            left: 0;
            right: 0;
        }

        /* Pagination mobile styles */
        .return-pagination-container {
            flex-direction: column;
            gap: 12px;
            padding: 16px 0;
        }

        .return-pagination-left {
            width: 100%;
            justify-content: center;
        }

        .return-pagination-middle {
            width: 100%;
            justify-content: center;
        }

        .return-pagination-right {
            width: 100%;
            justify-content: center;
        }

        /* Content section padding */
        .return-content-section {
            padding: 0 16px;
        }
    }
</style>
@endpush

@push('scripts')
<script type="text/javascript">
    
    // Mobile Card Toggle Function
    function toggleReturnCard(headerElement) {
        const card = headerElement.closest('.return-card-mobile');
        const isExpanded = card.classList.contains('expanded');

        if (isExpanded) {
            card.classList.remove('expanded');
            headerElement.classList.remove('expanded');
        } else {
            card.classList.add('expanded');
            headerElement.classList.add('expanded');
        }
    }

    // Function to populate mobile cards from DataTable data
    function populateReturnMobileCards(api) {
        var container = $('#return-cards-mobile');
        container.empty();
        
        api.rows({ page: 'current' }).every(function() {
            var data = this.data();
            var returnData = data['return'];
            
            if (!returnData) return;
            
            var card = `
                <div class="return-card-mobile" data-return='${JSON.stringify(returnData)}'>
                    <div class="return-card-header" onclick="toggleReturnCard(this)">
                        <div class="return-card-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5.83333 14.1667L2.5 10.8333L5.83333 7.5" stroke="#2D71F8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2.5 10.8333H12.5C15.2614 10.8333 17.5 8.59476 17.5 5.83333V5" stroke="#2D71F8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="return-card-title">
                            <span class="return-card-ref">${data.reference_no || 'N/A'}</span>
                            <span class="return-card-date">${data.date || ''}</span>
                        </div>
                        <div class="return-card-expand-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="#6B7280" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                    <div class="return-card-body">
                        <div class="return-card-details">
                            <div class="return-card-detail-row">
                                <span class="return-card-label">Sale Reference</span>
                                <span class="return-card-value">${data.sale_reference || 'N/A'}</span>
                            </div>
                            <div class="return-card-detail-row">
                                <span class="return-card-label">Warehouse</span>
                                <span class="return-card-value">${data.warehouse || 'N/A'}</span>
                            </div>
                            <div class="return-card-detail-row">
                                <span class="return-card-label">Biller</span>
                                <span class="return-card-value">${data.biller || 'N/A'}</span>
                            </div>
                            <div class="return-card-detail-row">
                                <span class="return-card-label">Customer</span>
                                <span class="return-card-value">${data.customer || 'N/A'}</span>
                            </div>
                            <div class="return-card-detail-row">
                                <span class="return-card-label">Grand Total</span>
                                <span class="return-card-value return-card-total">${data.grand_total || '0.00'}</span>
                            </div>
                        </div>
                        <div class="return-card-actions">
                            <button type="button" class="return-card-action-btn return-card-action-view" onclick="event.stopPropagation(); returnDetails(${JSON.stringify(returnData).replace(/"/g, '&quot;')});">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.41421 6.58579C10.1953 7.36684 10.1953 8.63317 9.41421 9.41421C8.63317 10.1953 7.36684 10.1953 6.58579 9.41421C5.80474 8.63317 5.80474 7.36684 6.58579 6.58579C7.36684 5.80474 8.63317 5.80474 9.41421 6.58579" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2 8C2 7.56 2.10133 7.12533 2.29733 6.72467C3.30733 4.66 5.53933 3.33333 8 3.33333C10.4607 3.33333 12.6927 4.66 13.7027 6.72467C13.8987 7.12533 14 7.56 14 8C14 8.44 13.8987 8.87467 13.7027 9.27533C12.6927 11.34 10.4607 12.6667 8 12.6667C5.53933 12.6667 3.30733 11.34 2.29733 9.27533C2.10133 8.87467 2 8.44 2 8Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                View
                            </button>
                        </div>
                    </div>
                </div>
            `;
            container.append(card);
        });
    }

    $("ul#return").siblings('a').attr('aria-expanded','true');
    $("ul#return").addClass("show");
    $("ul#return #sale-return-menu").addClass("active");

    // Filter Dropdown Toggle
    $(document).on('click', '#return-filter-btn', function(e) {
        e.stopPropagation();
        $('#return-filter-dropdown').toggleClass('show');
        $('#return-show-row-dropdown').removeClass('show');
        $('#return-export-dropdown').removeClass('show');
    });

    // Show Row Dropdown Toggle
    $(document).on('click', '#return-show-row-btn', function(e) {
        e.stopPropagation();
        $('#return-show-row-dropdown').toggleClass('show');
        $('#return-filter-dropdown').removeClass('show');
        $('#return-export-dropdown').removeClass('show');
    });

    // Export Dropdown Toggle
    $(document).on('click', '#return-export-btn', function(e) {
        e.stopPropagation();
        $('#return-export-dropdown').toggleClass('show');
        $('#return-filter-dropdown').removeClass('show');
        $('#return-show-row-dropdown').removeClass('show');
    });

    // Close dropdowns when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.return-nav-dropdown').length) {
            $('#return-filter-dropdown').removeClass('show');
            $('#return-show-row-dropdown').removeClass('show');
            $('#return-export-dropdown').removeClass('show');
        }
    });

    // Export functionality
    $(document).on('click', '.return-export-option', function() {
        var exportType = $(this).data('export');
        var table = $('#return-table').DataTable();
        
        if (exportType === 'pdf') {
            table.button('.buttons-pdf').trigger();
        } else if (exportType === 'xlsx') {
            table.button('.buttons-excel').trigger();
        } else if (exportType === 'csv') {
            table.button('.buttons-csv').trigger();
        } else if (exportType === 'print') {
            table.button('.buttons-print').trigger();
        }
        
        $('#return-export-dropdown').removeClass('show');
    });

    // Show Row functionality - Column visibility
    $(document).on('click', '.return-show-row-option', function() {
        var column = $(this).data('column');
        var table = $('#return-table').DataTable();
        var option = $(this);
        
        if (column === 'all') {
            // Toggle all columns
            var allChecked = !option.hasClass('unchecked');
            $('.return-show-row-option').each(function() {
                if (allChecked) {
                    $(this).addClass('unchecked');
                } else {
                    $(this).removeClass('unchecked');
                }
            });
            
            // Show/hide all columns
            table.columns().visible(!allChecked);
        } else {
            // Toggle specific column
            option.toggleClass('unchecked');
            var columnIndex = getColumnIndex(column);
            if (columnIndex !== -1) {
                table.column(columnIndex).visible(!option.hasClass('unchecked'));
            }
        }
    });

    // Helper function to get column index
    function getColumnIndex(columnName) {
        var columnMap = {
            'date': 1,
            'reference_no': 2,
            'sale_reference': 3,
            'warehouse': 4,
            'biller': 5,
            'customer': 6,
            'grand_total': 7
        };
        return columnMap[columnName] || -1;
    }

    // Search functionality
    var searchTimeout;
    $('.return-nav-search-input').on('keyup', function() {
        var searchValue = $(this).val();
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            $('#return-table').DataTable().search(searchValue).draw();
        }, 300);
    });

    // Filter location badge removal
    $(document).on('click', '.return-filter-badge-close', function(e) {
        e.stopPropagation();
        $(this).closest('.return-filter-location-badge').remove();
        $('#return-filter-warehouse-id').val(0);
        $('#return-filter-warehouse-id').selectpicker('refresh');
    });

    // Filter location badges click to select
    $(document).on('click', '.return-filter-location-badges', function() {
        $('#return-filter-warehouse-id').selectpicker('toggle');
    });

    // Initialize selectpicker for filter warehouse
    $('#return-filter-warehouse-id').selectpicker();

    // Update filter badges when warehouse changes
    $('#return-filter-warehouse-id').on('changed.bs.select', function() {
        var selectedId = $(this).val();
        var selectedText = $(this).find('option:selected').text();
        var badgesContainer = $('#return-filter-location-badges');
        
        badgesContainer.empty();
        if (selectedId != 0) {
            var badge = $('<span>')
                .addClass('return-filter-location-badge')
                .attr('data-value', selectedId)
                .html('<span class="return-filter-badge-text">' + selectedText + '</span><span class="return-filter-badge-close">×</span>');
            badgesContainer.append(badge);
        } else {
            var badge = $('<span>')
                .addClass('return-filter-location-badge')
                .attr('data-value', '0')
                .html('<span class="return-filter-badge-text">All Warehouse</span><span class="return-filter-badge-close">×</span>');
            badgesContainer.append(badge);
        }
    });

    // Close filter dropdown after form submission
    $('#return-filter-form').on('submit', function() {
        setTimeout(function() {
            $('#return-filter-dropdown').removeClass('show');
        }, 100);
    });

    $(".daterangepicker-field").daterangepicker({
      callback: function(startDate, endDate, period){
        var starting_date = startDate.format('YYYY-MM-DD');
        var ending_date = endDate.format('YYYY-MM-DD');
        var title = starting_date + ' To ' + ending_date;
        $(this).val(title);
        $('input[name="starting_date"]').val(starting_date);
        $('input[name="ending_date"]').val(ending_date);
      }
    });

    var all_permission = <?php echo json_encode($all_permission) ?>;
    var return_id = [];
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

     $(document).on("click", "tr.return-link td:not(:first-child, :last-child)", function() {
        var returns = $(this).parent().data('return');
        returnDetails(returns);
    });

    $(document).on("click", ".view", function() {
        var returns = $(this).parent().parent().parent().parent().parent().data('return');
        returnDetails(returns);
    });

    $("#print-btn").on("click", function(){
        var divContents = document.getElementById("return-details").innerHTML;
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
    var warehouse_id = $("#warehouse_id").val();

    $('#return-table').DataTable( {
        "processing": true,
        "serverSide": true,
        "ajax":{
            url:"return-sale/return-data",
            data:{
                all_permission: all_permission,
                starting_date: starting_date,
                ending_date: ending_date,
                warehouse_id: warehouse_id
            },
            dataType: "json",
            type:"post",
            error: function(xhr, error, thrown) {
                console.error('Return data load error:', error, thrown);
                $('#return-table_processing').hide();
                $('.return-pagination-info').text('Page 0 of 0');
            }
        },
        "createdRow": function( row, data, dataIndex ) {
            //alert(data);
            $(row).addClass('return-link');
            $(row).attr('data-return', data['return']);
        },
        "columns": [
            {"data": "key"},
            {"data": "date"},
            {"data": "reference_no"},
            {"data": "sale_reference"},
            {"data": "warehouse"},
            {"data": "biller"},
            {"data": "customer"},
            {"data": "grand_total"},
            {"data": "options"},
        ],
        'language': {

            'lengthMenu': '_MENU_ {{__("db.records per page")}}',
             "info":      '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>',
            "search":  '{{__("db.Search")}}',
            'paginate': {
                    'previous': '<i class="dripicons-chevron-left"></i>',
                    'next': '<i class="dripicons-chevron-right"></i>'
            }
        },
        order:[['1', 'desc']],
        'columnDefs': [
            {
                "orderable": false,
                'targets': [0, 3, 4, 5, 6, 7, 8]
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
        dom: '<"row"lfB>rtip',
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
                        return_id.length = 0;
                        $(':checkbox:checked').each(function(i){
                            if(i){
                                var returns = $(this).closest('tr').data('return');
                                return_id[i-1] = returns[13];
                            }
                        });
                        if(return_id.length && confirm("Are you sure want to delete?")) {
                            $.ajax({
                                type:'POST',
                                url:'returns/deletebyselection',
                                data:{
                                    returnIdArray: return_id
                                },
                                success:function(data){
                                    alert(data);
                                    //dt.rows({ page: 'current', selected: true }).deselect();
                                    dt.rows({ page: 'current', selected: true }).remove().draw(false);
                                }
                            });
                        }
                        else if(!return_id.length)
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
            try {
                var api = this.api();
                datatable_sum(api, false);
                updatePaginationUI(api);
                populateReturnMobileCards(api);
            } catch(e) {
                console.error('Return table drawCallback error:', e);
            }
        }
    } );

    // Update Pagination UI
    function updatePaginationUI(api) {
        var pageInfo = api.page.info();
        var currentPage = pageInfo.page + 1;
        var totalPages = pageInfo.pages;
        
        // Update page info
        $('.return-pagination-info').text('Page ' + (totalPages > 0 ? currentPage : 0) + ' of ' + totalPages);
        
        // Update rows per page text
        $('.return-pagination-rows-text').text(pageInfo.length + ' data per row');
        
        // Update prev/next buttons
        $('.return-pagination-prev').prop('disabled', pageInfo.page <= 0);
        $('.return-pagination-next').prop('disabled', pageInfo.page >= pageInfo.pages - 1);
        
        // Generate page numbers (simplified - showing current page only)
        $('.return-pagination-middle').find('.return-pagination-page').not('.return-pagination-prev').not('.return-pagination-next').remove();
        
        // Add page number buttons (showing max 5 pages around current)
        var startPage = Math.max(1, currentPage - 2);
        var endPage = Math.min(totalPages, currentPage + 2);
        
        var prevBtn = $('.return-pagination-prev');
        for (var i = startPage; i <= endPage; i++) {
            var pageBtn = $('<button>')
                .addClass('return-pagination-btn return-pagination-page')
                .text(i)
                .data('page', i - 1);
            if (i === currentPage) {
                pageBtn.addClass('active');
            }
            prevBtn.after(pageBtn);
        }
    }

    // Pagination button clicks
    $(document).on('click', '.return-pagination-prev', function() {
        var table = $('#return-table').DataTable();
        table.page('previous').draw('page');
    });

    $(document).on('click', '.return-pagination-next', function() {
        var table = $('#return-table').DataTable();
        table.page('next').draw('page');
    });

    $(document).on('click', '.return-pagination-page', function() {
        var page = $(this).data('page');
        var table = $('#return-table').DataTable();
        table.page(page).draw('page');
    });

    // Rows per page dropdown
    var rowsDropdown = null;
    $(document).on('click', '.return-pagination-rows', function(e) {
        e.stopPropagation();
        if (rowsDropdown) {
            rowsDropdown.remove();
            rowsDropdown = null;
        } else {
            var options = [10, 25, 50, 100];
            var currentLength = $('#return-table').DataTable().page.len();
            var dropdown = $('<div>').addClass('return-pagination-rows-dropdown');
            
            options.forEach(function(option) {
                var opt = $('<div>')
                    .addClass('return-pagination-rows-option')
                    .text(option + ' data per row')
                    .data('length', option);
                if (option === currentLength) {
                    opt.addClass('active');
                }
                dropdown.append(opt);
            });
            
            $(this).parent().append(dropdown);
            rowsDropdown = dropdown;
            
            // Position dropdown
            var offset = $(this).offset();
            dropdown.css({
                top: offset.top + $(this).outerHeight() + 4,
                left: offset.left
            });
        }
    });

    $(document).on('click', '.return-pagination-rows-option', function() {
        var length = $(this).data('length');
        $('#return-table').DataTable().page.len(length).draw();
        rowsDropdown.remove();
        rowsDropdown = null;
    });

    // Close rows dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.return-pagination-right').length && rowsDropdown) {
            rowsDropdown.remove();
            rowsDropdown = null;
        }
    });


    function datatable_sum(dt_selector, is_calling_first) {
        if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
            var rows = dt_selector.rows( '.selected' ).indexes();
            $( dt_selector.column( 7 ).footer() ).html(dt_selector.cells( rows, 7, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
        else {
            $( dt_selector.column( 7 ).footer() ).html(dt_selector.column( 7, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

    function returnDetails(returns){
        $('input[name="return_id"]').val(returns[13]);
        var htmltext = '<strong>{{__("db.date")}}: </strong>'+returns[0]+'<br><strong>{{__("db.reference")}}: </strong>'+returns[1]+'<br><strong>{{__("db.Sale Reference")}}: </strong>'+returns[24]+'<br><strong>{{__("db.Warehouse")}}: </strong>'+returns[2]+'<br><strong>{{__("db.Currency")}}: </strong>'+returns[26];
        if(returns[27])
            htmltext += '<br><strong>{{__("db.Exchange Rate")}}: </strong>'+returns[27]+'<br>';
        else
            htmltext += '<br><strong>{{__("db.Exchange Rate")}}: </strong>N/A<br>';
        if(returns[25])
            htmltext += '<strong>{{__("db.Attach Document")}}: </strong><a href="documents/sale_return/'+returns[25]+'">Download</a><br>';
        htmltext += '<br><div class="row"><div class="col-md-6"><strong>{{__("db.From")}}:</strong><br>'+returns[3]+'<br>'+returns[4]+'<br>'+returns[5]+'<br>'+returns[6]+'<br>'+returns[7]+'<br>'+returns[8]+'</div><div class="col-md-6"><div class="float-right"><strong>{{__("db.To")}}:</strong><br>'+returns[9]+'<br>'+returns[10]+'<br>'+returns[11]+'<br>'+returns[12]+'</div></div></div>';
        $.get('return-sale/product_return/' + returns[13], function(data){
            $(".product-return-list tbody").remove();
            var name_code = data[0];
            var qty = data[1];
            var unit_code = data[2];
            var tax = data[3];
            var tax_rate = data[4];
            var discount = data[5];
            var subtotal = data[6];
            var batch_no = data[7];
            var newBody = $("<tbody>");
            $.each(name_code, function(index){
                var newRow = $("<tr>");
                var cols = '';
                cols += '<td><strong>' + (index+1) + '</strong></td>';
                cols += '<td>' + name_code[index] + '</td>';
                cols += '<td>' + batch_no[index] + '</td>';
                cols += '<td>' + qty[index] + ' ' + unit_code[index] + '</td>';
                cols += '<td>' + (subtotal[index] / qty[index]) + '</td>';
                cols += '<td>' + tax[index] + '(' + tax_rate[index] + '%)' + '</td>';
                cols += '<td>' + discount[index] + '</td>';
                cols += '<td>' + subtotal[index] + '</td>';
                newRow.append(cols);
                newBody.append(newRow);
            });

            var newRow = $("<tr>");
            cols = '';
            cols += '<td colspan=5><strong>{{__("db.Total")}}:</strong></td>';
            cols += '<td>' + returns[14] + '</td>';
            cols += '<td>' + returns[15] + '</td>';
            cols += '<td>' + returns[16] + '</td>';
            newRow.append(cols);
            newBody.append(newRow);

            var newRow = $("<tr>");
            cols = '';
            cols += '<td colspan=7><strong>{{__("db.Order Tax")}}:</strong></td>';
            cols += '<td>' + returns[17] + '(' + returns[18] + '%)' + '</td>';
            newRow.append(cols);
            newBody.append(newRow);

            var newRow = $("<tr>");
            cols = '';
            cols += '<td colspan=7><strong>{{__("db.grand total")}}:</strong></td>';
            cols += '<td>' + returns[19] + '</td>';
            newRow.append(cols);
            newBody.append(newRow);

            $("table.product-return-list").append(newBody);
        });
        var htmlfooter = '<p><strong>{{__("db.Return Note")}}:</strong> '+returns[20]+'</p><p><strong>{{__("db.Staff Note")}}:</strong> '+returns[21]+'</p><strong>{{__("db.Created By")}}:</strong><br>'+returns[22]+'<br>'+returns[23];
        $('#return-content').html(htmltext);
        $('#return-footer').html(htmlfooter);
        $('#return-details').modal('show');
    }

    if(all_permission.indexOf("returns-delete") == -1)
        $('.buttons-delete').addClass('d-none');

</script>
<script type="text/javascript" src="https://js.stripe.com/v3/"></script>
@endpush
