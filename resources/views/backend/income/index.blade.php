@extends('backend.layout.main') @section('content')

<x-success-message key="message" />
<x-error-message key="not_permitted" />

<section>
    <div class="container-fluid">
        <!-- Income Page Header Container -->
        <div class="income-page-header">
            <h1 class="income-page-title">Incomes</h1>
            @if(in_array("incomes-add", $all_permission))
                <button class="btn income-add-btn" id="income-add-btn" data-toggle="modal" data-target="#income-modal">+ Add Income</button>
            @endif
            <button class="btn income-add-btn" id="income-category-add-btn" data-toggle="modal" data-target="#income-category-createModal" style="display: none;">+ Add Income Category</button>
            </div>
        
        <!-- Income Navigation Container -->
        <div class="income-nav-container">
            <div class="income-nav-tabs">
                <button class="income-nav-tab income-nav-tab-active">Income List</button>
                <button class="income-nav-tab">Income Categories</button>
            </div>
            <div class="income-nav-right">
                <!-- Search Input -->
                <div class="income-nav-search">
                    <span class="income-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="income-nav-search-input" placeholder="Search by name or ID">
                </div>
                
                <!-- Filter Button -->
                <div class="income-nav-dropdown income-filter-container">
                    <button class="income-nav-dropdown-btn income-nav-filter-btn" type="button" id="income-filter-btn">
                        <span class="income-nav-filter-icon">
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
                        <span class="income-nav-dropdown-text">Filter</span>
                    </button>
                    
                    <!-- Filter Dropdown -->
                    <div class="income-filter-dropdown" id="income-filter-dropdown">
                        {!! Form::open(['route' => 'incomes.index', 'method' => 'get', 'id' => 'income-filter-form']) !!}
                        <!-- Filter by Date Section -->
                        <div class="income-filter-section">
                            <div class="income-filter-section-header">
                                <h4 class="income-filter-section-title">Filter by Date</h4>
                            </div>
                            <div class="income-filter-date-wrapper">
                                <div class="income-filter-date-display">
                                    <input type="text" class="income-filter-daterangepicker form-control" value="{{$starting_date}} To {{$ending_date}}" required />
                                    <input type="hidden" name="starting_date" value="{{$starting_date}}" />
                                    <input type="hidden" name="ending_date" value="{{$ending_date}}" />
                                    <span class="income-filter-date-icon">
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
                        <div class="income-filter-section">
                            <div class="income-filter-section-header">
                                <h4 class="income-filter-section-title">Filter by Location</h4>
                            </div>
                            <div class="income-filter-location-wrapper">
                                <div class="income-filter-location-badges" id="income-filter-location-badges">
                                    @if($warehouse_id == 0)
                                        <span class="income-filter-location-badge" data-value="0">
                                            <span class="income-filter-badge-text">{{__('db.All Warehouse')}}</span>
                                            <span class="income-filter-badge-close">×</span>
                                        </span>
                                    @else
                                        @foreach($lims_warehouse_list as $warehouse)
                                            @if($warehouse->id == $warehouse_id)
                                                <span class="income-filter-location-badge" data-value="{{$warehouse->id}}">
                                                    <span class="income-filter-badge-text">{{$warehouse->name}}</span>
                                                    <span class="income-filter-badge-close">×</span>
                                                </span>
                                            @endif
                                        @endforeach
                                    @endif
                                </div>
                                <select id="income-filter-warehouse-id" name="warehouse_id" class="selectpicker form-control income-filter-warehouse-select" data-live-search="true" data-live-search-style="begins" style="display: none;">
                                    <option value="0" @if($warehouse_id == 0) selected @endif>{{__('db.All Warehouse')}}</option>
                                    @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}" @if($warehouse->id == $warehouse_id) selected @endif>{{$warehouse->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <!-- Filter Submit Button -->
                        <div class="income-filter-section">
                            <button type="submit" class="income-filter-submit-btn">Apply Filter</button>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
                
                <!-- Show Row Dropdown -->
                <div class="income-nav-dropdown income-show-row-container">
                    <button class="income-nav-dropdown-btn income-nav-dropdown-btn-show" type="button" id="income-show-row-btn">
                        <span class="income-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="income-nav-dropdown-text">Show Row</span>
                        <span class="income-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Show Row Dropdown Menu -->
                    <div class="income-show-row-dropdown" id="income-show-row-dropdown">
                        <div class="income-show-row-option" data-column="all">
                            <span class="income-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="income-show-row-text">Show all</span>
                        </div>
                        <div class="income-show-row-option" data-column="date">
                            <span class="income-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="income-show-row-text">Date</span>
                        </div>
                        <div class="income-show-row-option" data-column="reference">
                            <span class="income-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="income-show-row-text">Reference</span>
                        </div>
                        <div class="income-show-row-option" data-column="location">
                            <span class="income-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="income-show-row-text">Location</span>
                        </div>
                        <div class="income-show-row-option" data-column="amount">
                            <span class="income-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="income-show-row-text">Amount</span>
                        </div>
                        <div class="income-show-row-option" data-column="note">
                            <span class="income-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="income-show-row-text">Note</span>
                        </div>
                        <div class="income-show-row-option" data-column="actions">
                            <span class="income-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="income-show-row-text">Actions</span>
                        </div>
                    </div>
                </div>
                
                <!-- Export/Print List Dropdown -->
                <div class="income-nav-dropdown income-export-container">
                    <button class="income-nav-dropdown-btn" type="button" id="income-export-btn">
                        <span class="income-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="income-nav-dropdown-text">Export/Print List</span>
                        <span class="income-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Export Dropdown Menu -->
                    <div class="income-export-dropdown" id="income-export-dropdown">
                        <div class="income-export-option" data-export="pdf">
                            <span class="income-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="income-export-text">Export as .PDF</span>
                        </div>
                        <div class="income-export-option" data-export="xlsx">
                            <span class="income-export-icon">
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
                            <span class="income-export-text">Export as .XLSX</span>
                        </div>
                        <div class="income-export-option" data-export="csv">
                            <span class="income-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                    <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                </svg>
                            </span>
                            <span class="income-export-text">Export as .CSV</span>
                        </div>
                        <div class="income-export-option" data-export="print">
                            <span class="income-export-icon">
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
                            <span class="income-export-text">Print Purchase List</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Old filter card - hidden, functionality moved to filter dropdown -->
        <div class="card" style="display: none;">
            {!! Form::open(['route' => 'incomes.index', 'method' => 'get', 'id' => 'old-filter-form']) !!}
            <div class="row mb-3">
                <div class="col-md-4 offset-md-2 mt-3">
                    <div class="form-group row">
                        <label class="d-tc mt-2"><strong>{{__('db.Choose Your Date')}}</strong> &nbsp;</label>
                        <div class="d-tc">
                            <div class="input-group">
                                <input type="text" class="daterangepicker-field form-control" value="{{$starting_date}} To {{$ending_date}}" required />
                                <input type="hidden" name="starting_date" value="{{$starting_date}}" />
                                <input type="hidden" name="ending_date" value="{{$ending_date}}" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mt-3 @if(\Auth::user()->role_id > 2){{'d-none'}}@endif">
                    <div class="form-group row">
                        <label class="d-tc mt-2"><strong>{{__('db.Choose Warehouse')}}</strong> &nbsp;</label>
                        <div class="d-tc">
                            <select id="warehouse_id" name="warehouse_id" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" >
                                <option value="0">{{__('db.All Warehouse')}}</option>
                                @foreach($lims_warehouse_list as $warehouse)
                                    @if($warehouse->id == $warehouse_id)
                                        <option selected value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                    @else
                                        <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 mt-3">
                    <div class="form-group">
                        <button class="btn btn-primary" type="submit">{{__('db.submit')}}</button>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
    
    <!-- Income List Content -->
    <div class="income-content-section" id="income-list-content">
    
    <!-- Mobile Cards View -->
    <div class="income-cards-mobile">
        <!-- Cards will be dynamically populated by DataTables drawCallback -->
    </div>
    
    <div class="table-responsive">
        <table id="income-table" class="table income-list modern-table" style="width: 100%">
            <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>{{__('db.date')}}</th>
                    <th>{{__('db.reference')}} No</th>
                    <th>{{__('db.Warehouse')}}</th>
                    <th>{{__('db.category')}}</th>
                    <th>{{__('db.Amount')}}</th>
                    <th>{{__('db.Note')}}</th>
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
            </tfoot>
        </table>
    </div>
    
    <!-- Pagination Container -->
    <div class="income-pagination-container">
        <!-- Left: Page Info -->
        <div class="income-pagination-left">
            <span class="income-pagination-info">Page 1 of 1</span>
        </div>
        
        <!-- Middle: Pagination Buttons -->
        <div class="income-pagination-middle">
            <button class="income-pagination-btn income-pagination-prev" type="button" disabled>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <!-- Page numbers will be dynamically generated -->
            <button class="income-pagination-btn income-pagination-next" type="button">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        
        <!-- Right: Rows Per Page -->
        <div class="income-pagination-right">
            <div class="income-pagination-rows">
                <span class="income-pagination-rows-text">10 data per row</span>
                <span class="income-pagination-rows-arrow">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
        </div>
    </div>
    </div>
    
    <!-- Income Categories Content -->
    <div class="income-content-section" id="income-categories-content" style="display: none;">
        <div class="table-responsive">
            <table id="income-category-table" class="table income-category-list modern-table" style="width: 100%">
                <thead>
                    <tr>
                        <th class="not-exported"></th>
                        <th>{{__('db.Code')}}</th>
                        <th>{{__('db.name')}}</th>
                        <th class="not-exported">{{__('db.action')}}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lims_income_category_all as $key=>$income_category)
                    <tr data-id="{{$income_category->id}}">
                        <td>{{$key}}</td>
                        <td>{{ $income_category->code }}</td>
                        <td>{{ $income_category->name }}</td>
                        <td>
                            <div class="income-action-menu-container income-category-action-menu-container" style="position: relative;">
                                <button type="button" class="income-action-menu-btn income-category-action-btn" data-income-category-id="{{$income_category->id}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <circle cx="4" cy="10" r="1.5" fill="currentColor"/>
                                        <circle cx="10" cy="10" r="1.5" fill="currentColor"/>
                                        <circle cx="16" cy="10" r="1.5" fill="currentColor"/>
                                    </svg>
                                </button>
                                <div class="income-action-menu-dropdown income-category-action-dropdown">
                                    <div class="income-action-menu-option income-category-action-edit" data-income-category-id="{{$income_category->id}}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                            <path d="M14.0057 8.0025V10.6703C14.0057 12.512 12.5127 14.005 10.671 14.005H5.33545C3.49374 14.005 2.00073 12.512 2.00073 10.6703V5.33472C2.00073 3.49301 3.49374 2 5.33545 2H8.00323" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M11.5911 2.41368C11.8565 2.14849 12.2164 1.99967 12.5916 2C12.9668 2.00034 13.3264 2.1498 13.5913 2.41547V2.41547C13.8567 2.68077 14.0057 3.04064 14.0057 3.41588C14.0057 3.79111 13.8565 4.15095 13.5911 4.41618C13.5907 4.41575 10.8059 7.20042 9.84285 8.16338C9.63305 8.37317 9.35904 8.50667 9.06453 8.54261L8.07892 8.66433C7.87451 8.68958 7.67 8.61815 7.52575 8.47114C7.38149 8.32412 7.31396 8.1183 7.34307 7.9144L7.48889 6.89331C7.5286 6.60885 7.65992 6.34507 7.86294 6.14191C8.5369 5.46766 10.1839 3.82062 11.5911 2.41368Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <span>Edit Income Category</span>
                                    </div>
                                    <div class="income-action-menu-option income-category-action-delete" data-income-category-id="{{$income_category->id}}" data-href="{{route('income_categories.destroy', $income_category->id)}}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7585 13.9993H5.23855C4.54055 13.9993 3.96055 13.4607 3.90855 12.764L3.31055 4.66602H12.6665L12.0885 12.7607C12.0385 13.4587 11.4579 13.9993 10.7585 13.9993V13.9993Z" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M8.00008 7.33398V11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M2.66675 4.66732H13.3334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M11.3334 4.66667L10.6581 2.86533C10.4627 2.34467 9.96541 2 9.40941 2H6.59075C6.03475 2 5.53741 2.34467 5.34208 2.86533L4.66675 4.66667" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M10.2867 7.33398L10.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M5.71344 7.33398L6.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <span>Delete Income Category</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

<div id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">
                    <span>{{__('db.Update Income')}} / </span>
                    <span id="edit-modal-reference" class="edit-modal-ref-number"></span>
                </h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <span aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </button>
            </div>
            <div class="modal-body" style="width: 100%;">
                {!! Form::open(['route' => ['incomes.update', 1], 'method' => 'put']) !!}
                <?php
                    $lims_income_category_list = DB::table('income_categories')->where('is_active', true)->get();
                    if(Auth::user()->role_id > 2)
                        $lims_warehouse_list = DB::table('warehouses')->where([
                            ['is_active', true],
                            ['id', Auth::user()->warehouse_id]
                        ])->get();
                    else
                        $lims_warehouse_list = DB::table('warehouses')->where('is_active', true)->get();
                ?>
                      <input type="hidden" name="income_id">
                  <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                          <label class="income-date-label">{{__('db.date')}}</label>
                          <div class="income-date-input-wrapper">
                              <input type="text" name="created_at" class="form-control date income-date-input" placeholder="{{__('db.Choose date')}}"/>
                              <span class="income-date-icon">
                                  <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                      <path d="M6.25278 2.50195V5.00299" stroke="black" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                      <path d="M13.756 2.50195V5.00299" stroke="black" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                      <path d="M2.50122 7.92075H17.5075" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                      <rect x="2.50122" y="3.75195" width="15.0062" height="13.7557" rx="3" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                  </svg>
                              </span>
                          </div>
                        </div>
                        <div class="col-md-6 form-group">
                          <label class="income-category-label">{{__('db.Income Category')}} *</label>
                          <div class="income-category-wrapper">
                              <select name="income_category_id" class="selectpicker form-control income-category-select" required data-live-search="true" data-live-search-style="begins" title="Select category ...">
                                @foreach($lims_income_category_list as $income_category)
                                <option value="{{$income_category->id}}">{{$income_category->name . ' (' . $income_category->code. ')'}}</option>
                                @endforeach
                            </select>
                              <span class="income-category-arrow">
                                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                      <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                  </svg>
                              </span>
                        </div>
                        </div>
                  </div>
                  <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                          <label class="income-warehouse-label">{{__('db.Warehouse')}} *</label>
                          <div class="income-warehouse-wrapper">
                              <select name="warehouse_id" class="selectpicker form-control income-warehouse-select" required data-live-search="true" data-live-search-style="begins" title="Select warehouse ...">
                                @foreach($lims_warehouse_list as $warehouse)
                                <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                @endforeach
                            </select>
                              <span class="income-warehouse-arrow">
                                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                      <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                  </svg>
                              </span>
                        </div>
                        </div>
                        <div class="col-md-6 form-group">
                          <label class="income-amount-label">{{__('Income Amount')}} *</label>
                          <input type="number" name="amount" step="any" required class="form-control income-amount-input" style="width: 100%;">
                      </div>
                  </div>
                  <div class="edit-modal-form-row">
                      <div class="col-md-12 form-group">
                          <label class="income-account-label"> {{__('db.Account')}}</label>
                          <div class="income-account-wrapper">
                              <select class="form-control selectpicker income-account-select" name="account_id" title="Select account ...">
                            @foreach($lims_account_list as $account)
                                @if($account->is_default)
                                <option selected value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                                @else
                                <option value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                                @endif
                            @endforeach
                            </select>
                              <span class="income-account-arrow">
                                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                      <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                  </svg>
                              </span>
                        </div>
                    </div>
                  </div>
                  <div class="edit-modal-form-row">
                      <div class="col-md-12 form-group">
                          <label class="income-note-label">{{__('db.Note')}}</label>
                          <textarea name="note" rows="3" class="form-control income-note-input"></textarea>
                      </div>
                  </div>
                  <div class="income-submit-btn-container">
                      <button type="submit" class="income-submit-btn">{{__('Save Changes')}}</button>
                  </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>

<!-- Income Category Create Modal -->
<div id="income-category-createModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
      <div class="modal-content">
        {!! Form::open(['route' => 'income_categories.store', 'method' => 'post', 'files' => true]) !!}
        <div class="modal-header">
          <h5 id="exampleModalLabel" class="modal-title">{{__('db.Add Income Category')}}</h5>
          <button type="button" data-dismiss="modal" aria-label="Close" class="close">
              <span aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                      <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                      <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
              </span>
          </button>
        </div>
        <div class="modal-body">
            <div class="edit-modal-form-row">
                <div class="col-md-12 form-group">
                    <label class="income-category-label">{{__('db.Code')}} *</label>
                    <div class="income-code-input-wrapper">
                        {{Form::text('code',null,array('required' => 'required', 'class' => 'form-control income-code-input', 'placeholder' => __('db.Type income category code')))}}
                        <button id="genbutton" type="button" class="income-generate-btn">{{__('db.Generate')}}</button>
                    </div>
                </div>
            </div>
            <div class="edit-modal-form-row">
                <div class="col-md-12 form-group">
                    <label class="income-category-label">{{__('db.name')}} *</label>
                    {{Form::text('name',null,array('required' => 'required', 'class' => 'form-control income-name-input', 'placeholder' => __('db.Type income category name')))}}
                </div>
            </div>
            <input type="hidden" name="is_active" value="1">
            <div class="income-submit-btn-container">
              <button type="submit" class="income-submit-btn">{{__('Add New Income Category')}}</button>
            </div>
        </div>
        {{ Form::close() }}
      </div>
    </div>
</div>

<!-- Income Category Edit Modal -->
<div id="income-category-editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
  <div role="document" class="modal-dialog">
    <div class="modal-content">
        {{ Form::open(['route' => ['income_categories.update', 1], 'method' => 'PUT', 'files' => true] ) }}
      <div class="modal-header">
        <h5 id="exampleModalLabel" class="modal-title"> {{__('db.Update Income Category')}}</h5>
        <button type="button" data-dismiss="modal" aria-label="Close" class="close">
            <span aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
        </button>
      </div>
      <div class="modal-body">
            <div class="edit-modal-form-row">
                <div class="col-md-12 form-group">
                    <label class="income-category-label">{{__('db.Code')}} *</label>
                    {{Form::text('code',null,array('required' => 'required', 'class' => 'form-control income-code-input', 'placeholder' => __('db.Type income category code')))}}
                </div>
            </div>
            <div class="edit-modal-form-row">
                <div class="col-md-12 form-group">
                    <label class="income-category-label">{{__('db.name')}} *</label>
                    {{Form::text('name',null,array('required' => 'required', 'class' => 'form-control income-name-input', 'placeholder' => __('db.Type income category name')))}}
                </div>
            </div>
        <input type="hidden" name="income_category_id">
        <div class="income-submit-btn-container">
            <button type="submit" class="income-submit-btn">{{__('Save Changes')}}</button>
        </div>
        </div>
      {{ Form::close() }}
        </div>
    </div>
</div>


@endsection

@push('scripts')
<script type="text/javascript">

    // Mobile Card Toggle Function
    function toggleIncomeCard(headerElement) {
        const card = headerElement.closest('.income-card-mobile');
        card.classList.toggle('expanded');
    }

    $("ul#income").siblings('a').attr('aria-expanded','true');
    $("ul#income").addClass("show");
    $("ul#income #exp-list-menu").addClass("active");

    var income_id = [];
    var user_verified = <?php echo json_encode(env('USER_VERIFIED')) ?>;
    var all_permission = <?php echo json_encode($all_permission) ?>;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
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

    $(document).ready(function() {
        // Tab Switching Functionality
        $('.income-nav-tab').on('click', function() {
            var tabText = $(this).text().trim();
            
            // Update active tab
            $('.income-nav-tab').removeClass('income-nav-tab-active');
            $(this).addClass('income-nav-tab-active');
            
            // Close any open dropdowns
            $('#income-show-row-dropdown').removeClass('show');
            $('#income-export-dropdown').removeClass('show');
            $('#income-filter-dropdown').removeClass('show');
            
            // Show/hide content sections
            if (tabText === 'Income List') {
                $('#income-list-content').show();
                $('#income-categories-content').hide();
                $('#income-add-btn').show();
                $('#income-category-add-btn').hide();
                // Show filter button for Income List
                $('.income-filter-container').show();
            } else if (tabText === 'Income Categories') {
                $('#income-list-content').hide();
                $('#income-categories-content').show();
                $('#income-add-btn').hide();
                $('#income-category-add-btn').show();
                // Hide filter button for Income Categories
                $('.income-filter-container').hide();
            }
        });

        // Add blur backdrop class when income modal is shown (after backdrop is created)
        $('#income-modal').on('shown.bs.modal', function() {
            $('.modal-backdrop').addClass('income-modal-backdrop');
        });

        // Remove blur backdrop class when income modal closes
        $('#income-modal').on('hidden.bs.modal', function() {
            $('.modal-backdrop').removeClass('income-modal-backdrop');
        });

        // Edit Modal backdrop blur
        $('#editModal').on('shown.bs.modal', function() {
            $('.modal-backdrop').addClass('income-modal-backdrop');
        });

        $('#editModal').on('hidden.bs.modal', function() {
            $('.modal-backdrop').removeClass('income-modal-backdrop');
        });

        // Income Category Modals backdrop blur
        $('#income-category-createModal, #income-category-editModal').on('shown.bs.modal', function() {
            $('.modal-backdrop').addClass('income-modal-backdrop');
        });

        $('#income-category-createModal, #income-category-editModal').on('hidden.bs.modal', function() {
            $('.modal-backdrop').removeClass('income-modal-backdrop');
        });

        // Filter Dropdown Toggle
        $('#income-filter-btn').on('click', function(e) {
            e.stopPropagation();
            $('#income-filter-dropdown').toggleClass('show');
        });

        // Close filter dropdown when clicking outside (but not when clicking on date picker)
        $(document).on('click', function(e) {
            // Don't close if clicking inside filter container or date picker calendar
            if (!$(e.target).closest('.income-filter-container').length && 
                !$(e.target).closest('.daterangepicker').length &&
                !$(e.target).closest('.bootstrap-select').length) {
                $('#income-filter-dropdown').removeClass('show');
            }
        });

        // Initialize date range picker in filter dropdown
        $(".income-filter-daterangepicker").daterangepicker({
            callback: function(startDate, endDate, period){
                var starting_date = startDate.format('YYYY-MM-DD');
                var ending_date = endDate.format('YYYY-MM-DD');
                var title = starting_date + ' To ' + ending_date;
                $(this).val(title);
                $('#income-filter-form input[name="starting_date"]').val(starting_date);
                $('#income-filter-form input[name="ending_date"]').val(ending_date);
                // Don't close the filter dropdown when date is selected
            }
        });

        // Prevent closing filter dropdown when date picker calendar is clicked
        $(document).on('click', '.daterangepicker', function(e) {
            e.stopPropagation();
        });

        // Initialize warehouse selectpicker in filter dropdown
        $('#income-filter-warehouse-id').selectpicker({
            liveSearch: true,
            liveSearchStyle: 'begins'
        });

        // Handle warehouse selection change
        $('#income-filter-warehouse-id').on('changed.bs.select', function (e, clickedIndex, isSelected, previousValue) {
            var selectedValue = $(this).val();
            var selectedText = $(this).find('option:selected').text();
            
            // Update badges
            $('#income-filter-location-badges').empty();
            
            if (selectedValue == '0' || selectedValue == null) {
                addLocationBadge('0', '{{__('db.All Warehouse')}}');
            } else {
                addLocationBadge(selectedValue, selectedText);
            }
        });

        // Location badge removal
        $(document).on('click', '.income-filter-badge-close', function(e) {
            e.stopPropagation();
            var badge = $(this).closest('.income-filter-location-badge');
            var locationValue = badge.data('value');
            
            badge.remove();
            
            // Reset to "All Warehouse"
            $('#income-filter-warehouse-id').val('0').selectpicker('refresh');
            if ($('#income-filter-location-badges .income-filter-location-badge').length === 0) {
                addLocationBadge('0', '{{__('db.All Warehouse')}}');
            }
        });

        // Function to add location badge
        function addLocationBadge(value, text) {
            // Remove existing badges
            $('.income-filter-location-badge[data-value="' + value + '"]').remove();
            
            // Add new badge
            var badge = $('<span>')
                .addClass('income-filter-location-badge')
                .attr('data-value', value)
                .html('<span class="income-filter-badge-text">' + text + '</span><span class="income-filter-badge-close">×</span>');
            
            $('#income-filter-location-badges').append(badge);
        }

        // Open warehouse selector when clicking on badges container
        $('#income-filter-location-badges').on('click', function(e) {
            if ($(e.target).hasClass('income-filter-badge-close') || $(e.target).closest('.income-filter-badge-close').length) {
                return;
            }
            // Trigger selectpicker dropdown
            $('#income-filter-warehouse-id').selectpicker('toggle');
        });

        // Prevent closing filter dropdown when selectpicker dropdown is clicked
        $(document).on('click', '.bootstrap-select', function(e) {
            e.stopPropagation();
        });

        // Close filter dropdown only when form is submitted
        $('#income-filter-form').on('submit', function(e) {
            // Close dropdown after form submission
            setTimeout(function() {
                $('#income-filter-dropdown').removeClass('show');
            }, 100);
        });

        // Connect new search input to DataTables
        var searchTimeout;
        $('.income-nav-search-input').on('keyup', function() {
            var value = $(this).val();
            
            // Determine which table to search based on active tab
            var activeTab = $('.income-nav-tab-active').text().trim();
            var table;
            if (activeTab === 'Income List') {
                table = $('#income-table').DataTable();
            } else {
                table = $('#income-category-table').DataTable();
            }
            
            // Clear previous timeout
            clearTimeout(searchTimeout);
            
            // Add delay for better performance (debounce)
            searchTimeout = setTimeout(function() {
                table.search(value).draw();
            }, 300);
        });

        // Clear search on escape key
        $('.income-nav-search-input').on('keydown', function(e) {
            if (e.key === 'Escape') {
                $(this).val('');
                
                // Determine which table to clear based on active tab
                var activeTab = $('.income-nav-tab-active').text().trim();
                var table;
                if (activeTab === 'Income List') {
                    table = $('#income-table').DataTable();
                } else {
                    table = $('#income-category-table').DataTable();
                }
                table.search('').draw();
            }
        });

        // Show Row Dropdown Toggle
        $('#income-show-row-btn').on('click', function(e) {
            e.stopPropagation();
            
            // Update Show Row options based on active tab
            var activeTab = $('.income-nav-tab-active').text().trim();
            var $dropdown = $('#income-show-row-dropdown');
            $dropdown.empty();
            
            if (activeTab === 'Income List') {
                // Income List columns
                var incomeColumns = [
                    { column: 'all', text: 'Show all' },
                    { column: 'date', text: 'Date' },
                    { column: 'reference', text: 'Reference' },
                    { column: 'location', text: 'Location' },
                    { column: 'amount', text: 'Amount' },
                    { column: 'note', text: 'Note' },
                    { column: 'actions', text: 'Actions' }
                ];
                
                incomeColumns.forEach(function(col) {
                    var $option = $('<div>').addClass('income-show-row-option').attr('data-column', col.column);
                    $option.append('<span class="income-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>');
                    $option.append('<span class="income-show-row-text">' + col.text + '</span>');
                    $dropdown.append($option);
                });
            } else {
                // Income Categories columns
                var categoryColumns = [
                    { column: 'all', text: 'Show all' },
                    { column: 'code', text: 'Code' },
                    { column: 'name', text: 'Name' },
                    { column: 'actions', text: 'Actions' }
                ];
                
                categoryColumns.forEach(function(col) {
                    var $option = $('<div>').addClass('income-show-row-option').attr('data-column', col.column);
                    $option.append('<span class="income-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>');
                    $option.append('<span class="income-show-row-text">' + col.text + '</span>');
                    $dropdown.append($option);
                });
            }
            
            $dropdown.toggleClass('show');
        });

        // Close show row dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.income-show-row-container').length) {
                $('#income-show-row-dropdown').removeClass('show');
            }
        });

        // Show Row Option Click Handler
        $(document).on('click', '.income-show-row-option', function(e) {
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
                    // Check all options
                    $('.income-show-row-option').removeClass('unchecked');
                } else {
                    // Uncheck all options
                    $('.income-show-row-option').addClass('unchecked');
                }
            } else {
                // If any individual column is unchecked, uncheck "Show all"
                if (option.hasClass('unchecked')) {
                    $('.income-show-row-option[data-column="all"]').addClass('unchecked');
                } else {
                    // Check if all individual columns are checked
                    var allChecked = true;
                    $('.income-show-row-option').not('[data-column="all"]').each(function() {
                        if ($(this).hasClass('unchecked')) {
                            allChecked = false;
                            return false;
                        }
                    });
                    if (allChecked) {
                        $('.income-show-row-option[data-column="all"]').removeClass('unchecked');
                    }
                }
            }
            
            // Determine which table to use based on active tab
            var activeTab = $('.income-nav-tab-active').text().trim();
            var table;
            var columnMap;
            
            if (activeTab === 'Income List') {
                table = $('#income-table').DataTable();
                columnMap = {
                    'date': 1,
                    'reference': 2,
                    'location': 3,
                    'amount': 5,
                    'note': 6,
                    'actions': 7
                };
            } else {
                table = $('#income-category-table').DataTable();
                columnMap = {
                    'code': 1,
                    'name': 2,
                    'actions': 3
                };
            }
            
            var columnIndex = -1;
            
            if (column === 'all') {
                // Show/hide all columns
                var show = !option.hasClass('unchecked');
                table.columns(':gt(0)').visible(show);
            } else {
                columnIndex = columnMap[column];
                if (columnIndex !== undefined) {
                    var show = !option.hasClass('unchecked');
                    table.column(columnIndex).visible(show);
                }
            }
        });

        // Export Dropdown Toggle
        $('#income-export-btn').on('click', function(e) {
            e.stopPropagation();
            $('#income-export-dropdown').toggleClass('show');
        });

        // Close export dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.income-export-container').length) {
                $('#income-export-dropdown').removeClass('show');
            }
        });

        // Export Option Click Handler
        $(document).on('click', '.income-export-option', function(e) {
            e.stopPropagation();
            var option = $(this);
            var exportType = option.data('export');
            
            // Determine which table to use based on active tab
            var activeTab = $('.income-nav-tab-active').text().trim();
            var table;
            if (activeTab === 'Income List') {
                table = $('#income-table').DataTable();
            } else {
                table = $('#income-category-table').DataTable();
            }
            
            // Close dropdown
            $('#income-export-dropdown').removeClass('show');
            
            // Get the button instance from DataTables and trigger it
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

        // Real-time validation for income amount input - only allow numbers and decimal
        // Real-time validation for edit modal amount input
        $(document).on('keydown', '#editModal .income-amount-input', function(e) {
            var key = e.key;
            var value = $(this).val();
            
            // Allow: backspace, delete, tab, escape, enter, home, end, left, right arrow keys
            if ([8, 9, 27, 13, 46, 35, 36, 37, 38, 39, 40].indexOf(e.keyCode) !== -1) {
                return true;
            }
            
            // Allow Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
            if ((e.keyCode === 65 || e.keyCode === 67 || e.keyCode === 86 || e.keyCode === 88) && (e.ctrlKey === true || e.metaKey === true)) {
                return true;
            }
            
            // Ensure that it is a number and stop the keypress
            if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105) && e.keyCode !== 190 && e.keyCode !== 110) {
                e.preventDefault();
                return false;
            }
            
            // Only allow one decimal point
            if ((e.keyCode === 190 || e.keyCode === 110) && value.indexOf('.') !== -1) {
                e.preventDefault();
                return false;
            }
        });

        $(document).on('paste', '#editModal .income-amount-input', function(e) {
            e.preventDefault();
            var paste = (e.originalEvent || e).clipboardData.getData('text/plain');
            var currentValue = $(this).val();
            
            // Remove any non-numeric characters except decimal point
            var cleaned = paste.replace(/[^0-9.]/g, '');
            
            // Ensure only one decimal point
            var parts = cleaned.split('.');
            if (parts.length > 2) {
                cleaned = parts[0] + '.' + parts.slice(1).join('');
            }
            
            // Combine with current value
            var newValue = currentValue + cleaned;
            
            // Ensure only one decimal point in final value
            var finalParts = newValue.split('.');
            if (finalParts.length > 2) {
                newValue = finalParts[0] + '.' + finalParts.slice(1).join('');
            }
            
            $(this).val(newValue);
        });

        $(document).on('input', '#editModal .income-amount-input', function() {
            var value = $(this).val();
            // Remove any non-numeric characters except decimal point
            var cleaned = value.replace(/[^0-9.]/g, '');
            
            // Ensure only one decimal point
            var parts = cleaned.split('.');
            if (parts.length > 2) {
                cleaned = parts[0] + '.' + parts.slice(1).join('');
            }
            
            if (value !== cleaned) {
                $(this).val(cleaned);
            }
        });

        $(document).on('keydown', '#income-modal .income-amount-input', function(e) {
            var key = e.key;
            var value = $(this).val();
            
            // Allow: backspace, delete, tab, escape, enter, home, end, left, right arrow keys
            if ([8, 9, 27, 13, 46, 35, 36, 37, 38, 39, 40].indexOf(e.keyCode) !== -1) {
                return true;
            }
            
            // Allow: Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
            if ((e.ctrlKey || e.metaKey) && [65, 67, 86, 88].indexOf(e.keyCode) !== -1) {
                return true;
            }
            
            // Allow numbers (0-9) from both main keyboard and numpad
            if ((e.keyCode >= 48 && e.keyCode <= 57) || (e.keyCode >= 96 && e.keyCode <= 105)) {
                return true;
            }
            
            // Allow decimal point (.) but only one
            if ((key === '.' || key === ',') && value.indexOf('.') === -1) {
                // Convert comma to dot for consistency
                if (key === ',') {
                    e.preventDefault();
                    $(this).val(value + '.');
                    return false;
                }
                return true;
            }
            
            // Prevent all other keys
            e.preventDefault();
            return false;
        });

        // Validate on paste - only allow numbers and one decimal point
        $(document).on('paste', '#income-modal .income-amount-input', function(e) {
            e.preventDefault();
            var paste = (e.originalEvent || e).clipboardData.getData('text/plain');
            var currentValue = $(this).val();
            
            // Remove all non-numeric characters except decimal point
            var cleaned = paste.replace(/[^0-9.]/g, '');
            
            // Only allow one decimal point
            var parts = cleaned.split('.');
            if (parts.length > 2) {
                cleaned = parts[0] + '.' + parts.slice(1).join('');
            }
            
            // Combine with current value if needed
            var newValue = currentValue + cleaned;
            
            // Ensure only one decimal point in final value
            var finalParts = newValue.split('.');
            if (finalParts.length > 2) {
                newValue = finalParts[0] + '.' + finalParts.slice(1).join('');
            }
            
            $(this).val(newValue);
            return false;
        });

        // Validate on input to clean any invalid characters that might slip through
        $(document).on('input', '#income-modal .income-amount-input', function() {
            var value = $(this).val();
            // Remove any non-numeric characters except decimal point
            var cleaned = value.replace(/[^0-9.]/g, '');
            
            // Ensure only one decimal point
            var parts = cleaned.split('.');
            if (parts.length > 2) {
                cleaned = parts[0] + '.' + parts.slice(1).join('');
            }
            
            if (value !== cleaned) {
                $(this).val(cleaned);
            }
        });

        // Action Menu Dropdown Toggle
        $(document).on('click', '.income-action-menu-btn', function(e) {
            e.stopPropagation();
            var $btn = $(this);
            var $menu = $btn.siblings('.income-action-menu-dropdown');
            var $container = $btn.closest('.income-action-menu-container');
            
            // Close all other menus
            $('.income-action-menu-dropdown').not($menu).removeClass('show');
            
            // Calculate position for fixed positioning
            var btnOffset = $btn.offset();
            var btnHeight = $btn.outerHeight();
            
            // Position dropdown absolutely relative to viewport
            $menu.css({
                'position': 'fixed',
                'top': (btnOffset.top + btnHeight + 4) + 'px',
                'right': ($(window).width() - btnOffset.left - $btn.outerWidth()) + 'px',
                'left': 'auto',
                'bottom': 'auto'
            });
            
            // Toggle current menu
            $menu.toggleClass('show');
        });

        // Close action menu when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.income-action-menu-container').length) {
                $('.income-action-menu-dropdown').removeClass('show');
            }
        });

        // Edit Income Action
        $(document).on('click', '.income-action-edit', function(e) {
            e.stopPropagation();
            var incomeId = $(this).data('income-id');
            var url = "incomes/" + incomeId + "/edit";
            
            // Close menu
            $(this).closest('.income-action-menu-dropdown').removeClass('show');
            
            $.get(url, function(data) {
                // Update form action with correct income ID
                var form = $('#editModal form');
                var actionUrl = form.attr('action').replace(/\/\d+$/, '') + '/' + data['id'];
                form.attr('action', actionUrl);
                
                $('#editModal #edit-modal-reference').text(data['reference_no']);
                $("#editModal input[name='created_at']").val(data['date']);
                $("#editModal select[name='warehouse_id']").val(data['warehouse_id']);
                $("#editModal select[name='income_category_id']").val(data['income_category_id']);
                $("#editModal select[name='account_id']").val(data['account_id']);
                $("#editModal input[name='amount']").val(data['amount']);
                $("#editModal input[name='income_id']").val(data['id']);
                $("#editModal textarea[name='note']").val(data['note']);
                
                // Initialize selectpickers for edit modal
                $('#editModal .selectpicker').selectpicker('refresh');
                
                // Initialize date picker for edit modal
                if (!$("#editModal input[name='created_at']").hasClass('hasDatepicker')) {
                    $("#editModal input[name='created_at']").datepicker({
                        dateFormat: 'yy-mm-dd',
                        autoclose: true
                    });
                }
                
                $('#editModal').modal('show');
            });
        });

        // Delete Income Action
        $(document).on('click', '.income-action-delete', function(e) {
            e.stopPropagation();
            var href = $(this).data('href');
            var incomeId = $(this).data('income-id');
            
            // Close menu
            $(this).closest('.income-action-menu-dropdown').removeClass('show');
            
            if (confirmDelete()) {
                // Construct delete URL if not provided
                if (!href && incomeId) {
                    href = 'incomes/' + incomeId;
                }
                
                // Create and submit form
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
            }
        });

        // Initialize selectpickers for edit modal when it's shown
        $('#editModal').on('shown.bs.modal', function() {
            // Initialize selectpickers if not already initialized
            $('#editModal .income-category-select, #editModal .income-warehouse-select, #editModal .income-account-select').each(function() {
                if (!$(this).data('selectpicker')) {
                    $(this).selectpicker({
                        liveSearch: true,
                        liveSearchStyle: 'begins'
                    });
                }
            });
        });

        // Legacy support for old edit button (if any remain)
        $(document).on('click', 'button.open-Editincome_categoryDialog', function() {
            var url = "incomes/";
            var id = $(this).data('id').toString();
            url = url.concat(id).concat("/edit");
            $.get(url, function(data) {
                // Update form action with correct income ID
                var form = $('#editModal form');
                var actionUrl = form.attr('action').replace(/\/\d+$/, '') + '/' + data['id'];
                form.attr('action', actionUrl);
                
                $('#editModal #edit-modal-reference').text(data['reference_no']);
                $("#editModal input[name='created_at']").val(data['date']);
                $("#editModal select[name='warehouse_id']").val(data['warehouse_id']);
                $("#editModal select[name='income_category_id']").val(data['income_category_id']);
                $("#editModal select[name='account_id']").val(data['account_id']);
                $("#editModal input[name='amount']").val(data['amount']);
                $("#editModal input[name='income_id']").val(data['id']);
                $("#editModal textarea[name='note']").val(data['note']);
                $('#editModal .selectpicker').selectpicker('refresh');
            });
        });

        // Income Category Action Menu Dropdown Toggle
        $(document).on('click', '.income-category-action-btn', function(e) {
            e.stopPropagation();
            var $btn = $(this);
            var $menu = $btn.siblings('.income-category-action-dropdown');
            
            // Close all other menus
            $('.income-category-action-dropdown').not($menu).removeClass('show');
            
            // Calculate position for fixed positioning
            var btnOffset = $btn.offset();
            var btnHeight = $btn.outerHeight();
            
            // Position dropdown absolutely relative to viewport
            $menu.css({
                'position': 'fixed',
                'top': (btnOffset.top + btnHeight + 8) + 'px',
                'left': (btnOffset.left - 170) + 'px',
                'z-index': '99999'
            });
            
            // Toggle menu
            $menu.toggleClass('show');
        });

        // Close Income Category menus when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.income-category-action-menu-container').length) {
                $('.income-category-action-dropdown').removeClass('show');
            }
        });

        // Edit Income Category Action
        $(document).on('click', '.income-category-action-edit', function(e) {
            e.stopPropagation();
            var categoryId = $(this).data('income-category-id');
            var url = "income_categories/" + categoryId + "/edit";
            
            // Close menu
            $(this).closest('.income-category-action-dropdown').removeClass('show');
            
            $.get(url, function(data) {
                // Update form action with correct category ID
                var form = $('#income-category-editModal form');
                var actionUrl = form.attr('action').replace(/\/\d+$/, '') + '/' + data['id'];
                form.attr('action', actionUrl);
                
                $("#income-category-editModal input[name='code']").val(data['code']);
                $("#income-category-editModal input[name='name']").val(data['name']);
                $("#income-category-editModal input[name='income_category_id']").val(data['id']);
                
                $('#income-category-editModal').modal('show');
            });
        });

        // Delete Income Category Action
        $(document).on('click', '.income-category-action-delete', function(e) {
            e.stopPropagation();
            var href = $(this).data('href');
            var categoryId = $(this).data('income-category-id');
            
            // Close menu
            $(this).closest('.income-category-action-dropdown').removeClass('show');
            
            if (confirmDelete()) {
                // Construct delete URL if not provided
                if (!href && categoryId) {
                    href = 'income_categories/' + categoryId;
                }
                
                // Create and submit form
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
            }
        });

        // Generate Code Button for Income Category
        $('#genbutton').on("click", function(){
            $.get('income_categories/gencode', function(data){
                $("#income-category-createModal input[name='code']").val(data);
            });
        });
    });

    function confirmDelete() {
    if (confirm("Are you sure want to delete?")) {
        return true;
    }
    return false;
    }

    var starting_date = $("input[name=starting_date]").val();
    var ending_date = $("input[name=ending_date]").val();
    var warehouse_id = $("#warehouse_id").val();
    $('#income-table').DataTable( {
        "processing": true,
        "serverSide": true,
        "ajax":{
            url:"incomes/income-data",
            data:{
                all_permission: all_permission,
                starting_date: starting_date,
                ending_date: ending_date,
                warehouse_id: warehouse_id
            },
            dataType: "json",
            type:"post"
        },
        "createdRow": function( row, data, dataIndex ) {
            $(row).attr('data-income_id', data['id']);
        },
        "columns": [
            {"data": "key"},
            {"data": "date"},
            {"data": "reference_no"},
            {"data": "warehouse"},
            {"data": "incomeCategory"},
            {"data": "amount"},
            {"data": "note"},
            {
                "data": "options",
                "render": function(data, type, row, meta) {
                    if (type === 'display') {
                        // Extract edit and delete buttons from the original HTML
                        var $temp = $('<div>').html(data);
                        var editBtn = $temp.find('.open-Editincome_categoryDialog');
                        var deleteForm = $temp.find('form');
                        
                        var incomeId = editBtn.length ? editBtn.data('id') : '';
                        
                        // Try to get delete action from form, or extract from route
                        var deleteAction = '';
                        if (deleteForm.length) {
                            deleteAction = deleteForm.attr('action');
                            // If no action attribute, try to extract from route
                            if (!deleteAction && incomeId) {
                                deleteAction = 'incomes/' + incomeId;
                            }
                        } else if (incomeId) {
                            // Fallback: construct delete URL from income ID
                            deleteAction = 'incomes/' + incomeId;
                        }
                        
                        var html = '<div class="income-action-menu-container" style="position: relative;">';
                        html += '<button type="button" class="income-action-menu-btn" data-income-id="' + incomeId + '">';
                        html += '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">';
                        html += '<circle cx="4" cy="10" r="1.5" fill="currentColor"/>';
                        html += '<circle cx="10" cy="10" r="1.5" fill="currentColor"/>';
                        html += '<circle cx="16" cy="10" r="1.5" fill="currentColor"/>';
                        html += '</svg>';
                        html += '</button>';
                        html += '<div class="income-action-menu-dropdown">';
                        
                        if (editBtn.length) {
                            html += '<div class="income-action-menu-option income-action-edit" data-income-id="' + incomeId + '">';
                            html += '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">';
                            html += '<path d="M14.0057 8.0025V10.6703C14.0057 12.512 12.5127 14.005 10.671 14.005H5.33545C3.49374 14.005 2.00073 12.512 2.00073 10.6703V5.33472C2.00073 3.49301 3.49374 2 5.33545 2H8.00323" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>';
                            html += '<path fill-rule="evenodd" clip-rule="evenodd" d="M11.5911 2.41368C11.8565 2.14849 12.2164 1.99967 12.5916 2C12.9668 2.00034 13.3264 2.1498 13.5913 2.41547V2.41547C13.8567 2.68077 14.0057 3.04064 14.0057 3.41588C14.0057 3.79111 13.8565 4.15095 13.5911 4.41618C13.5907 4.41575 10.8059 7.20042 9.84285 8.16338C9.63305 8.37317 9.35904 8.50667 9.06453 8.54261L8.07892 8.66433C7.87451 8.68958 7.67 8.61815 7.52575 8.47114C7.38149 8.32412 7.31396 8.1183 7.34307 7.9144L7.48889 6.89331C7.5286 6.60885 7.65992 6.34507 7.86294 6.14191C8.5369 5.46766 10.1839 3.82062 11.5911 2.41368Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>';
                            html += '</svg>';
                            html += '<span>Edit Income</span>';
                            html += '</div>';
                        }
                        
                        // Always show delete option if we have an income ID (check permissions on server side)
                        if (incomeId || deleteAction) {
                            html += '<div class="income-action-menu-option income-action-delete" data-href="' + deleteAction + '" data-income-id="' + incomeId + '">';
                            html += '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">';
                            html += '<path fill-rule="evenodd" clip-rule="evenodd" d="M10.7585 13.9993H5.23855C4.54055 13.9993 3.96055 13.4607 3.90855 12.764L3.31055 4.66602H12.6665L12.0885 12.7607C12.0385 13.4587 11.4579 13.9993 10.7585 13.9993V13.9993Z" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>';
                            html += '<path d="M8.00008 7.33398V11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>';
                            html += '<path d="M2.66675 4.66732H13.3334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>';
                            html += '<path d="M11.3334 4.66667L10.6581 2.86533C10.4627 2.34467 9.96541 2 9.40941 2H6.59075C6.03475 2 5.53741 2.34467 5.34208 2.86533L4.66675 4.66667" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>';
                            html += '<path d="M10.2867 7.33398L10.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>';
                            html += '<path d="M5.71344 7.33398L6.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>';
                            html += '</svg>';
                            html += '<span>Delete Income</span>';
                            html += '</div>';
                        }
                        
                        html += '</div>';
                        html += '</div>';
                        
                        return html;
                    }
                    return data;
                }
            }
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
        order:[['1', 'desc']],
        'columnDefs': [
            {
                "orderable": false,
                'targets': [0, 3, 4, 6, 7]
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
        'pageLength': 10,
        'pagingType': 'simple_numbers',
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt',
        rowId: 'ObjectID',
        buttons: [
            {
                extend: 'pdf',
                text: 'PDF',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
                action: function(e, dt, button, config) {
                    datatable_sum(dt, true);
                    $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);
                    datatable_sum(dt, false);
                },
                footer: true
            },
            {
                extend: 'excel',
                text: 'Excel',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
                action: function(e, dt, button, config) {
                    datatable_sum(dt, true);
                    $.fn.dataTable.ext.buttons.excelHtml5.action.call(this, e, dt, button, config);
                    datatable_sum(dt, false);
                },
                footer: true
            },
            {
                extend: 'csv',
                text: 'CSV',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
                action: function(e, dt, button, config) {
                    datatable_sum(dt, true);
                    $.fn.dataTable.ext.buttons.csvHtml5.action.call(this, e, dt, button, config);
                    datatable_sum(dt, false);
                },
                footer: true
            },
            {
                extend: 'print',
                text: 'Print',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
                action: function(e, dt, button, config) {
                    datatable_sum(dt, true);
                    $.fn.dataTable.ext.buttons.print.action.call(this, e, dt, button, config);
                    datatable_sum(dt, false);
                },
                footer: true
            }
        ],
        drawCallback: function () {
            var api = this.api();
            datatable_sum(api, false);
            updateCustomPagination(api);
            
            // Populate mobile cards
            var mobileCardsHtml = '';
            api.rows({ page: 'current' }).every(function(rowIdx, tableLoop, rowLoop) {
                var data = this.data();
                var incomeId = data['id'] || '';
                var date = data['date'] || '';
                var referenceNo = data['reference_no'] || '';
                var warehouse = data['warehouse'] || '';
                var category = data['incomeCategory'] || '';
                var amount = data['amount'] || '';
                var note = data['note'] || '';
                
                mobileCardsHtml += `
                    <div class="income-card-mobile" data-income-id="${incomeId}">
                        <div class="income-card-header" onclick="toggleIncomeCard(this)">
                            <div class="income-card-title">
                                <span class="income-card-ref">${referenceNo}</span>
                                <span class="income-card-date">${date}</span>
                            </div>
                            <div class="income-card-toggle-icon">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6 9L10 13L14 9" stroke="#4B5563" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                        <div class="income-card-body">
                            <div class="income-card-detail-row">
                                <span class="income-card-detail-label">Warehouse:</span>
                                <span class="income-card-detail-value">${warehouse}</span>
                            </div>
                            <div class="income-card-detail-row">
                                <span class="income-card-detail-label">Category:</span>
                                <span class="income-card-detail-value">${category}</span>
                            </div>
                            <div class="income-card-detail-row">
                                <span class="income-card-detail-label">Amount:</span>
                                <span class="income-card-detail-value income-amount-value">${amount}</span>
                            </div>
                            <div class="income-card-detail-row">
                                <span class="income-card-detail-label">Note:</span>
                                <span class="income-card-detail-value">${note || '-'}</span>
                            </div>
                            <div class="income-card-actions">
                                <button class="income-card-action-btn income-action-edit" data-income-id="${incomeId}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path d="M14.0057 8.0025V10.6703C14.0057 12.512 12.5127 14.005 10.671 14.005H5.33545C3.49374 14.005 2.00073 12.512 2.00073 10.6703V5.33472C2.00073 3.49301 3.49374 2 5.33545 2H8.00323" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.5911 2.41368C11.8565 2.14849 12.2164 1.99967 12.5916 2C12.9668 2.00034 13.3264 2.1498 13.5913 2.41547V2.41547C13.8567 2.68077 14.0057 3.04064 14.0057 3.41588C14.0057 3.79111 13.8565 4.15095 13.5911 4.41618C13.5907 4.41575 10.8059 7.20042 9.84285 8.16338C9.63305 8.37317 9.35904 8.50667 9.06453 8.54261L8.07892 8.66433C7.87451 8.68958 7.67 8.61815 7.52575 8.47114C7.38149 8.32412 7.31396 8.1183 7.34307 7.9144L7.48889 6.89331C7.5286 6.60885 7.65992 6.34507 7.86294 6.14191C8.5369 5.46766 10.1839 3.82062 11.5911 2.41368Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Edit
                                </button>
                                <button class="income-card-action-btn income-card-action-delete income-action-delete" data-income-id="${incomeId}" data-href="incomes/${incomeId}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7585 13.9993H5.23855C4.54055 13.9993 3.96055 13.4607 3.90855 12.764L3.31055 4.66602H12.6665L12.0885 12.7607C12.0385 13.4587 11.4579 13.9993 10.7585 13.9993V13.9993Z" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8.00008 7.33398V11.334" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M2.66675 4.66732H13.3334" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M11.3334 4.66667L10.6581 2.86533C10.4627 2.34467 9.96541 2 9.40941 2H6.59075C6.03475 2 5.53741 2.34467 5.34208 2.86533L4.66675 4.66667" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M10.2867 7.33398L10.0001 11.334" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5.71344 7.33398L6.0001 11.334" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            $('.income-cards-mobile').html(mobileCardsHtml);
        },
        initComplete: function() {
            var api = this.api();
            updateCustomPagination(api);
        }
    } );

    // Income Categories DataTable
    var income_category_id = [];
    $('#income-category-table').DataTable( {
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
                'targets': [0, 3]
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
                        income_category_id.length = 0;
                        $(':checkbox:checked').each(function(i){
                            if(i){
                                income_category_id[i-1] = $(this).closest('tr').data('id');
                            }
                        });
                        if(income_category_id.length && confirm("Are you sure want to delete?")) {
                            $.ajax({
                                type:'POST',
                                url:'income_categories/deletebyselection',
                                data:{
                                    income_categoryIdArray: income_category_id
                                },
                                success:function(data){
                                    alert(data);
                                }
                            });
                            dt.rows({ page: 'current', selected: true }).remove().draw(false);
                        }
                        else if(!income_category_id.length)
                            alert('No income category is selected!');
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
        var currentPage = pageInfo.page + 1; // DataTables is 0-indexed
        var totalPages = pageInfo.pages;
        var pageLength = pageInfo.length;
        var start = pageInfo.start + 1;
        var end = pageInfo.end;
        var totalRecords = pageInfo.recordsTotal;

        // Update page info text
        $('.income-pagination-info').text('Page ' + currentPage + ' of ' + totalPages);

        // Update rows per page text
        var rowsText = pageLength === -1 ? 'All' : pageLength;
        $('.income-pagination-rows-text').text(rowsText + ' data per row');

        // Update previous/next buttons
        $('.income-pagination-prev').prop('disabled', currentPage === 1);
        $('.income-pagination-next').prop('disabled', currentPage === totalPages || totalPages === 0);

        // Generate page numbers
        generatePageNumbers(currentPage, totalPages, api);
    }

    function generatePageNumbers(currentPage, totalPages, api) {
        var $middle = $('.income-pagination-middle');
        // Remove existing page buttons and ellipsis, but keep prev/next
        $middle.find('.income-pagination-page, .income-pagination-ellipsis').remove();

        var prevBtn = $middle.find('.income-pagination-prev');
        var nextBtn = $middle.find('.income-pagination-next');

        if (totalPages === 0) {
            return; // No pages to show
        }

        if (totalPages <= 7) {
            // Show all pages if 7 or fewer
            for (var i = 1; i <= totalPages; i++) {
                var $btn = $('<button>')
                    .addClass('income-pagination-btn income-pagination-page')
                    .attr('type', 'button')
                    .attr('data-page', i)
                    .text(i);
                if (i === currentPage) {
                    $btn.addClass('active');
                }
                prevBtn.after($btn);
            }
        } else {
            // Show first page
            var $first = $('<button>')
                .addClass('income-pagination-btn income-pagination-page')
                .attr('type', 'button')
                .attr('data-page', 1)
                .text('1');
            if (currentPage === 1) $first.addClass('active');
            prevBtn.after($first);

            if (currentPage > 3) {
                // Add ellipsis after first page
                prevBtn.after($('<span>').addClass('income-pagination-ellipsis').text('...'));
            }

            // Show pages around current page
            var startPage = Math.max(2, currentPage - 1);
            var endPage = Math.min(totalPages - 1, currentPage + 1);

            for (var i = startPage; i <= endPage; i++) {
                var $btn = $('<button>')
                    .addClass('income-pagination-btn income-pagination-page')
                    .attr('type', 'button')
                    .attr('data-page', i)
                    .text(i);
                if (i === currentPage) {
                    $btn.addClass('active');
                }
                prevBtn.after($btn);
            }

            if (currentPage < totalPages - 2) {
                // Add ellipsis before last page
                prevBtn.after($('<span>').addClass('income-pagination-ellipsis').text('...'));
            }

            // Show last page
            var $last = $('<button>')
                .addClass('income-pagination-btn income-pagination-page')
                .attr('type', 'button')
                .attr('data-page', totalPages)
                .text(totalPages);
            if (currentPage === totalPages) $last.addClass('active');
            prevBtn.after($last);
        }
    }

    // Pagination button click handlers
    $(document).on('click', '.income-pagination-page', function() {
        var page = parseInt($(this).data('page')) - 1; // DataTables is 0-indexed
        var table = $('#income-table').DataTable();
        table.page(page).draw('page');
    });

    $(document).on('click', '.income-pagination-prev', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#income-table').DataTable();
            table.page('previous').draw('page');
        }
    });

    $(document).on('click', '.income-pagination-next', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#income-table').DataTable();
            table.page('next').draw('page');
        }
    });

    // Connect new search input to DataTables
    var searchTimeout;
    $('.income-nav-search-input').on('keyup', function() {
        var value = $(this).val();
        var table = $('#income-table').DataTable();
        
        // Clear previous timeout
        clearTimeout(searchTimeout);
        
        // Add delay for better performance (debounce)
        searchTimeout = setTimeout(function() {
            table.search(value).draw();
        }, 300);
    });

    // Clear search on escape key
    $('.income-nav-search-input').on('keydown', function(e) {
        if (e.key === 'Escape') {
            $(this).val('');
            var table = $('#income-table').DataTable();
            table.search('').draw();
        }
    });

    // Rows per page dropdown
    $(document).on('click', '.income-pagination-rows', function(e) {
        e.stopPropagation();
        
        // Remove existing dropdown if any
        $('.income-pagination-rows-dropdown').remove();
        
        // Create dropdown menu for rows per page
        var $dropdown = $('<div>').addClass('income-pagination-rows-dropdown');
        var options = [10, 25, 50, -1];
        var labels = ['10', '25', '50', 'All'];
        
        var table = $('#income-table').DataTable();
        var currentLength = table.page.len();
        
        options.forEach(function(opt, index) {
            var $option = $('<div>')
                .addClass('income-pagination-rows-option')
                .text(labels[index])
                .data('value', opt);
            if (opt === currentLength) {
                $option.addClass('active');
            }
            $dropdown.append($option);
        });

        // Position dropdown relative to the rows button
        var $rows = $(this);
        var offset = $rows.offset();
        var containerOffset = $('.income-pagination-container').offset();
        
        $dropdown.css({
            position: 'absolute',
            top: offset.top - containerOffset.top + $rows.outerHeight() + 4,
            right: containerOffset.left + $('.income-pagination-container').outerWidth() - offset.left - $rows.outerWidth(),
            zIndex: 1000
        });

        $('.income-pagination-container').append($dropdown);

        // Handle option click
        $dropdown.on('click', '.income-pagination-rows-option', function(e) {
            e.stopPropagation();
            var value = $(this).data('value');
            table.page.len(value).draw();
            $dropdown.remove();
        });

        // Close on outside click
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
        }
        else {
            $( dt_selector.column( 5 ).footer() ).html(dt_selector.cells( rows, 5, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }


</script>
@endpush

@push('css')
<style>
    /* Income Page Header Container */
    .income-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
        margin-bottom: 20px;
    }

    /* Income Page Title */
    .income-page-title {
        align-self: stretch;
        color: var(--text-black-900, #000);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 28px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%; /* 33.6px */
        letter-spacing: -0.56px;
        margin: 0;
        flex: 1;
    }

    /* Income Add Button */
    .income-add-btn {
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

    .income-add-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
    }

    .income-add-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    .income-add-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Income Navigation Container */
    .income-nav-container {
        display: flex;
        padding: 0 20px 16px 20px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
    }

    /* Income Navigation Tabs Container */
    .income-nav-tabs {
        display: flex;
        padding: 4px;
        align-items: center;
        gap: 4px;
        border-radius: 8px;
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Income Navigation Tab Button */
    .income-nav-tab {
        display: flex;
        padding: 8px 12px;
        justify-content: center;
        align-items: center;
        gap: 2px;
        border-radius: 6px;
        opacity: 0.8;
        color: #303030;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.14px;
        border: none;
        background: transparent;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    /* Active Navigation Tab */
    .income-nav-tab-active {
        border: 1px solid #F5F5F5;
        opacity: 0.8;
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.10);
        color: var(--Greyscale-900, #030712);
    }

    .income-nav-tab:hover {
        opacity: 1;
    }

    /* Income Navigation Right Side */
    .income-nav-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Income Navigation Dropdown Container */
    .income-nav-dropdown {
        position: relative;
    }

    /* Income Navigation Dropdown Button */
    .income-nav-dropdown-btn {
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

    .income-nav-dropdown-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .income-nav-dropdown-btn:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Dropdown Icon */
    .income-nav-dropdown-icon {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .income-nav-dropdown-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Dropdown Text */
    .income-nav-dropdown-text {
        white-space: nowrap;
    }

    /* Dropdown Arrow */
    .income-nav-dropdown-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .income-nav-dropdown-arrow svg {
        width: 20px;
        height: 20px;
    }

    /* Show Row Button - Different text color */
    .income-nav-dropdown-btn-show {
        color: var(--text-black-900, #000);
    }

    /* Filter Icon - Smaller size */
    .income-nav-filter-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        aspect-ratio: 1/1;
        flex-shrink: 0;
    }

    .income-nav-filter-icon svg {
        width: 16px;
        height: 16px;
    }

    /* Income Navigation Search Container */
    .income-nav-search {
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
    .income-nav-search-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        aspect-ratio: 1/1;
    }

    .income-nav-search-icon svg {
        width: 16px;
        height: 16px;
    }

    /* Search Input */
    .income-nav-search-input {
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

    .income-nav-search-input::placeholder {
        color: var(--Greyscale-300, #99A1AF);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .income-nav-search-input:focus {
        outline: none;
    }

    .income-nav-search:focus-within {
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Income Filter Container */
    .income-filter-container {
        position: relative;
    }

    /* Income Filter Dropdown */
    .income-filter-dropdown {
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

    .income-filter-dropdown.show {
        display: flex;
    }

    /* Filter Form - Full Width */
    #income-filter-form {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 0;
    }

    /* Filter Section */
    .income-filter-section {
        display: flex;
        padding: 12px;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    /* Filter Section Header */
    .income-filter-section-header {
        display: flex;
        padding: 0;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    /* Filter Section Title */
    .income-filter-section-title {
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
    .income-filter-date-wrapper {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
    }

    /* Filter Date Display */
    .income-filter-date-display {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        position: relative;
        align-self: stretch;
    }

    .income-filter-daterangepicker {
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
        line-height: 150%; /* 21px */
        letter-spacing: -0.14px;
        cursor: pointer;
        width: 100%;
        align-self: stretch;
    }

    .income-filter-daterangepicker:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .income-filter-date-icon {
        position: absolute;
        right: 12px;
        pointer-events: none;
    }

    .income-filter-date-icon {
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .income-filter-date-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Filter Location Wrapper */
    .income-filter-location-wrapper {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
        width: 100%;
    }

    /* Filter Location Badges Container */
    .income-filter-location-badges {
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
    .income-filter-location-badge {
        display: flex;
        padding: 4px 8px;
        align-items: center;
        gap: 8px;
        border-radius: 6px;
        border: 1px solid var(--Greyscale-50, #F3F4F6);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    .income-filter-badge-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%; /* 18px */
        letter-spacing: -0.12px;
    }

    .income-filter-badge-close {
        color: var(--Greyscale-600, #4B5563);
        cursor: pointer;
        font-size: 16px;
        line-height: 1;
        padding-left: 4px;
        transition: color 0.2s ease;
    }

    .income-filter-badge-close:hover {
        color: var(--Greyscale-900, #030712);
    }

    /* Filter Location Select (Hidden) */
    .income-filter-location-select {
        display: none;
    }

    /* Filter Submit Button */
    .income-filter-submit-btn {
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

    .income-filter-submit-btn:hover {
        background: #1e5fd8;
    }

    /* Show Row Container */
    .income-show-row-container {
        position: relative;
    }

    /* Show Row Dropdown */
    .income-show-row-dropdown {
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

    .income-show-row-dropdown.show {
        display: flex;
    }

    /* Show Row Option */
    .income-show-row-option {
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

    .income-show-row-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Show Row Checkmark */
    .income-show-row-checkmark {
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

    .income-show-row-checkmark svg {
        width: 10.667px;
        height: 10.667px;
    }

    /* Show Row Text */
    .income-show-row-text {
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
    .income-show-row-option.unchecked .income-show-row-checkmark {
        background: var(--Greyscale-200, #D1D5DB);
    }

    .income-show-row-option.unchecked .income-show-row-checkmark svg {
        display: none;
    }

    /* Export Container */
    .income-export-container {
        position: relative;
    }

    /* Export Dropdown */
    .income-export-dropdown {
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

    .income-export-dropdown.show {
        display: flex;
    }

    /* Export Option */
    .income-export-option {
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

    .income-export-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Export Icon */
    .income-export-icon {
        display: flex;
        width: 16px;
        height: 16px;
        padding: 2px 2.667px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .income-export-icon svg {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
    }

    /* Specific icon sizes */
    .income-export-option[data-export="pdf"] .income-export-icon svg {
        width: 12px;
        height: 13px;
    }

    .income-export-option[data-export="xlsx"] .income-export-icon svg {
        width: 16.007px;
        height: 16.007px;
    }

    .income-export-option[data-export="csv"] .income-export-icon svg {
        width: 13px;
        height: 10px;
    }

    .income-export-option[data-export="print"] .income-export-icon svg {
        width: 12.158px;
        height: 12.159px;
    }

    /* Export Text */
    .income-export-text {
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

    /* Modern Table Design - Border on table itself */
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
    
    /* Ensure action menu cells allow overflow for dropdown */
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

    /* Sort icons */
    .modern-table thead th.sorting:before,
    .modern-table thead th.sorting:after,
    .modern-table thead th.sorting_asc:before,
    .modern-table thead th.sorting_asc:after,
    .modern-table thead th.sorting_desc:before,
    .modern-table thead th.sorting_desc:after {
        opacity: 0.5;
        font-size: 10px;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
    }

    .modern-table thead th.sorting_asc:before,
    .modern-table thead th.sorting_desc:after {
        opacity: 1;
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

    /* Pagination styling */
    .dataTables_wrapper .dataTables_paginate {
        margin-top: 20px;
        text-align: center;
        float: none;
        display: inline-block;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 6px 12px;
        margin: 0 2px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 6px;
        background: #fff;
        color: #374151 !important;
        font-size: 14px;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #f8f9fa;
        border-color: var(--Greyscale-100, #E5E7EB);
        color: #030712 !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #2d71f8 !important;
        border-color: #2d71f8 !important;
        color: #fff !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #1e5fd8 !important;
        border-color: #1e5fd8 !important;
        color: #fff !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
        background: #fff;
        border-color: var(--Greyscale-100, #E5E7EB);
    }

    /* Page info styling */
    .dataTables_wrapper .dataTables_info {
        padding-top: 20px;
        font-size: 14px;
        color: #6b7280;
        float: left;
    }

    .page-info {
        font-weight: 500;
        color: #374151;
    }

    /* Length menu styling */
    .dataTables_wrapper .dataTables_length {
        margin-bottom: 20px;
        float: right;
    }

    .dataTables_wrapper .table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 20px;
        padding: 0 16px;
    }

    .dataTables_wrapper .table-footer > div {
        flex: 1;
    }

    .dataTables_wrapper .table-footer > div:first-child {
        text-align: left;
    }

    .dataTables_wrapper .table-footer > div:nth-child(2) {
        text-align: center;
    }

    .dataTables_wrapper .table-footer > div:last-child {
        text-align: right;
    }

    .dataTables_wrapper .table-footer .dataTables_length {
        margin-bottom: 0;
    }

    .dataTables_wrapper .dataTables_length label {
        font-size: 14px;
        color: #374151;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .dataTables_wrapper .dataTables_length select {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 6px;
        padding: 6px 32px 6px 12px;
        font-size: 14px;
        color: #374151;
        background: #fff;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .dataTables_wrapper .dataTables_length select:hover {
        border-color: var(--Greyscale-100, #E5E7EB);
    }

    .dataTables_wrapper .dataTables_length select:focus {
        outline: none;
        border-color: #2d71f8;
        box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Search box styling */
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 20px;
    }

    .dataTables_wrapper .dataTables_filter label {
        font-size: 14px;
        color: #374151;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 14px;
        color: #374151;
        transition: all 0.2s ease;
    }

    .dataTables_wrapper .dataTables_filter input:focus {
        outline: none;
        border-color: #2d71f8;
        box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Income Action Menu Container */
    .income-action-menu-container {
        position: relative;
        display: inline-block;
        z-index: 1;
    }

    /* Action Menu Button (Three Dots) */
    .income-action-menu-btn {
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

    .income-action-menu-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .income-action-menu-btn svg {
        width: 20px;
        height: 20px;
    }

    /* Action Menu Dropdown */
    .income-action-menu-dropdown {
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

    .income-action-menu-dropdown.show {
        display: flex;
    }

    /* Action Menu Option */
    .income-action-menu-option {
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

    .income-action-menu-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .income-action-menu-option svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .income-action-menu-option span {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    .income-action-delete span {
        color: var(--Alert-Error-100, #D54033);
    }

    /* Income Content Sections */
    .income-content-section {
        width: 100%;
    }

    /* Income Categories Action Menu - Same styles as Income Action Menu */
    .income-category-action-btn {
        display: flex;
        width: 32px;
        height: 32px;
        justify-content: center;
        align-items: center;
        border: none;
        background: transparent;
        cursor: pointer;
        border-radius: 6px;
        transition: background-color 0.2s ease;
    }

    .income-category-action-btn:hover {
        background: #f3f4f6;
    }

    .income-category-action-dropdown {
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

    .income-category-action-dropdown.show {
        display: flex;
    }

    .income-category-action-menu-container {
        position: relative;
        display: inline-block;
        z-index: 1;
    }

    /* Income Category Table Styling */
    .income-category-list {
        margin-top: 0;
    }

    .income-category-list thead th {
        background: #f8f9fa;
        font-weight: 600;
        padding: 12px 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        text-align: left;
    }

    .income-category-list tbody td {
        padding: 12px 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 400;
        line-height: normal;
        vertical-align: middle;
    }

    /* Action column ellipsis - Legacy support */
    .modern-table .dropdown-toggle {
        background: none;
        border: none;
        color: #6b7280;
        font-size: 18px;
        padding: 4px 8px;
        cursor: pointer;
        transition: color 0.2s ease;
    }

    .modern-table .dropdown-toggle:hover {
        color: #030712;
    }

    /* Buttons toolbar */
    .dataTables_wrapper .dt-buttons {
        margin-bottom: 20px;
    }

    .dataTables_wrapper .dt-buttons .btn {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 14px;
        color: #374151;
        background: #fff;
        transition: all 0.2s ease;
    }

    .dataTables_wrapper .dt-buttons .btn:hover {
        background: #f8f9fa;
        border-color: var(--Greyscale-100, #E5E7EB);
        color: #030712;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 15px;
        }

        .dataTables_wrapper .dataTables_info {
            text-align: center;
            margin-bottom: 10px;
            float: none;
        }

        .dataTables_wrapper .dataTables_paginate {
            text-align: center;
        }

        .dataTables_wrapper .table-footer {
            flex-direction: column;
            gap: 15px;
        }

        .dataTables_wrapper .table-footer > div {
            text-align: center !important;
        }
    }

    /* Dark mode support */
    .dark-mode .modern-table {
        background: #283046;
        box-shadow: 0 1px 3px rgba(0,0,0,0.2);
    }

    .dark-mode .modern-table thead {
        background: #1f2937;
        border-bottom-color: #3b4253;
    }

    .dark-mode .modern-table thead th {
        color: #d0d2d6;
    }

    .dark-mode .modern-table tbody td {
        color: #b4b7bd;
        border-bottom-color: #3b4253;
    }

    .dark-mode .modern-table tbody tr:hover {
        background: #1f2937;
    }

    .dark-mode .modern-table tfoot th {
        background: #1f2937;
        border-top-color: #3b4253;
    }

    /* Popup Blur - Income Modal Backdrop */
    .modal-backdrop.income-modal-backdrop {
        background: var(--Overlay, rgba(10, 10, 10, 0.40));
        backdrop-filter: blur(8px);
    }

    /* Income Modal Container */
    #income-modal .modal-content {
        display: flex;
        width: 656px;
        flex-direction: column;
        align-items: flex-start;
        flex-shrink: 0;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    /* Center Income Modal Horizontally and Vertically */
    #income-modal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    #income-modal .modal-dialog {
        max-width: 656px;
        margin: auto;
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }

    #income-modal.show .modal-dialog {
        transform: none;
    }

    /* Income Modal Header */
    #income-modal .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    /* Income Modal Title */
    #income-modal .modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%; /* 21.6px */
        letter-spacing: -0.36px;
        margin: 0;
    }

    /* Income Modal Close Button */
    #income-modal .modal-header .close {
        width: 20px;
        height: 20px;
        aspect-ratio: 1/1;
        padding: 0;
        margin: 0;
        border: none;
        background: transparent;
        opacity: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #income-modal .modal-header .close span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }

    #income-modal .modal-header .close svg {
        width: 20px;
        height: 20px;
    }

    #income-modal .modal-header .close:hover {
        opacity: 0.7;
    }

    /* Income Modal Date Label */
    #income-modal .income-date-label {
        display: flex;
        height: 21px;
        flex-direction: column;
        justify-content: center;
        flex-shrink: 0;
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

    /* Income Modal Date Input Wrapper */
    #income-modal .income-date-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    /* Income Modal Date Input */
    #income-modal .income-date-input {
        display: flex;
        height: 48px;
        padding: 8px 44px 8px 12px;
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

    #income-modal .income-date-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Income Modal Date Calendar Icon */
    #income-modal .income-date-icon {
        position: absolute;
        right: 12px;
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        pointer-events: none;
    }

    #income-modal .income-date-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Income Modal Category Label */
    #income-modal .income-category-label {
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

    /* Income Modal Category Wrapper */
    #income-modal .income-category-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    /* Income Modal Category Select - Bootstrap Select styling */
    #income-modal .income-category-wrapper .bootstrap-select {
        width: 100% !important;
        border: none !important;
    }

    /* Remove border from form-control class */
    #income-modal .income-category-wrapper .form-control,
    #income-modal .income-category-wrapper .bootstrap-select .form-control {
        border: none !important;
        box-shadow: none !important;
    }

    #income-modal .income-category-wrapper .bootstrap-select > .dropdown-toggle {
        display: flex;
        height: 48px;
        padding: 8px 48px 8px 12px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB) !important;
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        width: 100%;
    }

    #income-modal .income-category-wrapper .bootstrap-select > .dropdown-toggle:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Selected text inside dropdown */
    #income-modal .income-category-wrapper .bootstrap-select .filter-option {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 1;
        flex: 1 0 0;
        overflow: hidden;
        color: var(--Greyscale-400, #6A7282);
        text-overflow: ellipsis;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
        text-align: left;
    }

    /* Hide default Bootstrap Select arrow */
    #income-modal .income-category-wrapper .bootstrap-select .dropdown-toggle::after {
        display: none;
    }

    /* Custom arrow icon */
    #income-modal .income-category-arrow {
        position: absolute;
        right: 12px;
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        pointer-events: none;
        z-index: 1;
    }

    #income-modal .income-category-arrow svg {
        width: 24px;
        height: 24px;
    }

    /* Income Modal Warehouse Label */
    #income-modal .income-warehouse-label {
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

    /* Income Modal Warehouse Wrapper */
    #income-modal .income-warehouse-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    /* Income Modal Warehouse Select - Bootstrap Select styling */
    #income-modal .income-warehouse-wrapper .bootstrap-select {
        width: 100% !important;
        border: none !important;
    }

    #income-modal .income-warehouse-wrapper .form-control,
    #income-modal .income-warehouse-wrapper .bootstrap-select .form-control {
        border: none !important;
        box-shadow: none !important;
    }

    #income-modal .income-warehouse-wrapper .bootstrap-select > .dropdown-toggle {
        display: flex;
        height: 48px;
        padding: 8px 48px 8px 12px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB) !important;
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        width: 100%;
    }

    #income-modal .income-warehouse-wrapper .bootstrap-select > .dropdown-toggle:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    #income-modal .income-warehouse-wrapper .bootstrap-select .filter-option {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 1;
        flex: 1 0 0;
        overflow: hidden;
        color: var(--Greyscale-400, #6A7282);
        text-overflow: ellipsis;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
        text-align: left;
    }

    #income-modal .income-warehouse-wrapper .bootstrap-select .dropdown-toggle::after {
        display: none;
    }

    #income-modal .income-warehouse-arrow {
        position: absolute;
        right: 12px;
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        pointer-events: none;
        z-index: 1;
    }

    #income-modal .income-warehouse-arrow svg {
        width: 24px;
        height: 24px;
    }

    /* Income Modal Account Label */
    #income-modal .income-account-label {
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

    /* Income Modal Account Wrapper */
    #income-modal .income-account-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    /* Income Modal Account Select - Bootstrap Select styling */
    #income-modal .income-account-wrapper .bootstrap-select {
        width: 100% !important;
        border: none !important;
    }

    #income-modal .income-account-wrapper .form-control,
    #income-modal .income-account-wrapper .bootstrap-select .form-control {
        border: none !important;
        box-shadow: none !important;
    }

    #income-modal .income-account-wrapper .bootstrap-select > .dropdown-toggle {
        display: flex;
        height: 48px;
        padding: 8px 48px 8px 12px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB) !important;
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        width: 100%;
    }

    #income-modal .income-account-wrapper .bootstrap-select > .dropdown-toggle:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    #income-modal .income-account-wrapper .bootstrap-select .filter-option {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 1;
        flex: 1 0 0;
        overflow: hidden;
        color: var(--Greyscale-400, #6A7282);
        text-overflow: ellipsis;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
        text-align: left;
    }

    #income-modal .income-account-wrapper .bootstrap-select .dropdown-toggle::after {
        display: none;
    }

    #income-modal .income-account-arrow {
        position: absolute;
        right: 12px;
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        pointer-events: none;
        z-index: 1;
    }

    #income-modal .income-account-arrow svg {
        width: 24px;
        height: 24px;
    }

    /* Income Modal Amount Label */
    #income-modal .income-amount-label {
        display: flex;
        height: 21px;
        flex-direction: column;
        justify-content: center;
        flex-shrink: 0;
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

    /* Income Modal Amount Input */
    #income-modal .income-amount-input {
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
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
        width: 100%;
    }

    #income-modal .income-amount-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Remove number input spinner arrows */
    #income-modal .income-amount-input::-webkit-outer-spin-button,
    #income-modal .income-amount-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    #income-modal .income-amount-input[type=number] {
        -moz-appearance: textfield;
    }

    /* Income Modal Note Label */
    #income-modal .income-note-label {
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

    /* Income Modal Note Input (Textarea) */
    #income-modal .income-note-input {
        display: flex;
        padding: 8px 12px;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        width: 100%;
        min-height: 80px;
        resize: none;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        color: var(--Greyscale-900, #030712);
    }

    #income-modal .income-note-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Income Modal Submit Container */
    #income-modal .income-submit-container {
        display: flex;
        padding: 24px;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
        margin: 0;
    }

    /* Income Modal Submit Button */
    #income-modal .income-submit-btn {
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
    }

    #income-modal .income-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    #income-modal .income-submit-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    #income-modal .income-submit-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Edit Modal - Same styling as Add Income Modal */
    #editModal .modal-content {
        display: flex;
        width: 656px;
        flex-direction: column;
        align-items: flex-start;
        flex-shrink: 0;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    #editModal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    #editModal .modal-dialog {
        max-width: 656px;
        margin: auto;
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }

    #editModal.show .modal-dialog {
        transform: none;
    }

    #editModal .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    #editModal .modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
        display: flex;
        flex: 1 0 0;
        flex-direction: column;
        justify-content: center;
    }

    #editModal .edit-modal-ref-number {
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: 500;
    }

    #editModal .modal-header .close {
        width: 20px;
        height: 20px;
        aspect-ratio: 1/1;
        padding: 0;
        margin: 0;
        border: none;
        background: transparent;
        opacity: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #editModal .modal-header .close span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }

    #editModal .modal-header .close svg {
        width: 20px;
        height: 20px;
    }

    #editModal .modal-header .close:hover {
        opacity: 0.7;
    }

    /* Edit Modal Form Rows - 24px gap between rows */
    #editModal .edit-modal-form-row {
        display: flex;
        gap: 24px;
        align-items: flex-start;
        margin-bottom: 24px;
    }

    #editModal .edit-modal-form-row:last-child {
        margin-bottom: 0;
    }

    /* Edit Modal Form Group - 75px height container for row items */
    #editModal .edit-modal-form-row .form-group {
        display: flex;
        height: 75px;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        flex: 1 0 0;
        margin-bottom: 0;
    }

    /* Note field form group - no height restriction */
    #editModal .edit-modal-form-row:has(.income-note-input) .form-group {
        height: auto;
    }

    /* Edit Modal Labels */
    #editModal .income-date-label,
    #editModal .income-category-label,
    #editModal .income-warehouse-label,
    #editModal .income-amount-label,
    #editModal .income-account-label,
    #editModal .income-note-label {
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
    }

    /* Edit Modal Date Input Wrapper */
    #editModal .income-date-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }

    /* Edit Modal Date Input */
    #editModal .income-date-input {
        display: flex;
        height: 48px;
        padding: 8px 44px 8px 12px;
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

    #editModal .income-date-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Edit Modal Date Calendar Icon */
    #editModal .income-date-icon {
        position: absolute;
        right: 12px;
        display: flex;
        width: 16.667px;
        height: 16.667px;
        justify-content: center;
        align-items: center;
        pointer-events: none;
    }

    #editModal .income-date-icon svg {
        width: 16.667px;
        height: 16.667px;
    }

    /* Edit Modal Category, Warehouse, Account Wrappers */
    #editModal .income-category-wrapper,
    #editModal .income-warehouse-wrapper,
    #editModal .income-account-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }

    /* Edit Modal Amount Input */
    #editModal .income-amount-input {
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

    #editModal .income-amount-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }


    #editModal .income-note-input {
        width: 100%;
        min-height: 80px;
        padding: 8px 12px;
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
        resize: none;
    }

    #editModal .income-submit-btn-container {
        display: flex;
        padding: 24px;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
    }

    #editModal .income-submit-btn {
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
    }

    #editModal .income-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    #editModal .income-submit-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    #editModal .income-submit-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Income Category Modals - Same styling as Add Income Modal */
    #income-category-createModal .modal-content,
    #income-category-editModal .modal-content {
        display: flex;
        width: 656px;
        flex-direction: column;
        align-items: flex-start;
        flex-shrink: 0;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    #income-category-createModal.show,
    #income-category-editModal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    #income-category-createModal .modal-dialog,
    #income-category-editModal .modal-dialog {
        max-width: 656px;
        margin: auto;
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }

    #income-category-createModal.show .modal-dialog,
    #income-category-editModal.show .modal-dialog {
        transform: none;
    }

    #income-category-createModal .modal-header,
    #income-category-editModal .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    #income-category-createModal .modal-title,
    #income-category-editModal .modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    #income-category-createModal .modal-header .close,
    #income-category-editModal .modal-header .close {
        width: 20px;
        height: 20px;
        aspect-ratio: 1/1;
        padding: 0;
        margin: 0;
        border: none;
        background: transparent;
        opacity: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #income-category-createModal .modal-header .close:hover,
    #income-category-editModal .modal-header .close:hover {
        opacity: 0.7;
    }

    #income-category-createModal .modal-body,
    #income-category-editModal .modal-body {
        padding: 24px;
        width: 100%;
    }

    /* Income Category Modal Form Rows */
    #income-category-createModal .edit-modal-form-row,
    #income-category-editModal .edit-modal-form-row {
        display: flex;
        gap: 24px;
        align-items: flex-start;
        margin-bottom: 24px;
        width: 100%;
    }

    #income-category-createModal .edit-modal-form-row:last-of-type,
    #income-category-editModal .edit-modal-form-row:last-of-type {
        margin-bottom: 0;
    }

    #income-category-createModal .edit-modal-form-row .form-group,
    #income-category-editModal .edit-modal-form-row .form-group {
        display: flex;
        height: 75px;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        flex: 1 0 0;
        margin-bottom: 0;
    }

    /* Income Category Labels */
    #income-category-createModal .income-category-label,
    #income-category-editModal .income-category-label {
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
    }

    /* Income Category Code Input Wrapper */
    #income-category-createModal .income-code-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }

    /* Income Category Code Input */
    #income-category-createModal .income-code-input,
    #income-category-editModal .income-code-input {
        display: flex;
        height: 48px;
        padding: 8px 100px 8px 12px;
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

    #income-category-createModal .income-code-input:focus,
    #income-category-editModal .income-code-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Generate Button */
    #income-category-createModal .income-generate-btn {
        position: absolute;
        right: 12px;
        height: 32px;
        padding: 0 12px;
        border-radius: 6px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    #income-category-createModal .income-generate-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Income Category Name Input */
    #income-category-createModal .income-name-input,
    #income-category-editModal .income-name-input {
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

    #income-category-createModal .income-name-input:focus,
    #income-category-editModal .income-name-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Income Category Submit Button Container */
    #income-category-createModal .income-submit-btn-container,
    #income-category-editModal .income-submit-btn-container {
        display: flex;
        padding: 24px;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
    }

    /* Income Category Submit Button */
    #income-category-createModal .income-submit-btn,
    #income-category-editModal .income-submit-btn {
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
    }

    #income-category-createModal .income-submit-btn:hover,
    #income-category-editModal .income-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    #income-category-createModal .income-submit-btn:active,
    #income-category-editModal .income-submit-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    #income-category-createModal .income-submit-btn:focus,
    #income-category-editModal .income-submit-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Edit Modal Bootstrap Select styling - Match Add Income Modal */
    #editModal .income-category-wrapper .bootstrap-select,
    #editModal .income-warehouse-wrapper .bootstrap-select,
    #editModal .income-account-wrapper .bootstrap-select {
        width: 100% !important;
        border: none !important;
    }

    #editModal .income-category-wrapper .form-control,
    #editModal .income-warehouse-wrapper .form-control,
    #editModal .income-account-wrapper .form-control,
    #editModal .income-category-wrapper .bootstrap-select .form-control,
    #editModal .income-warehouse-wrapper .bootstrap-select .form-control,
    #editModal .income-account-wrapper .bootstrap-select .form-control {
        border: none !important;
        box-shadow: none !important;
    }

    #editModal .income-category-wrapper .bootstrap-select > .dropdown-toggle,
    #editModal .income-warehouse-wrapper .bootstrap-select > .dropdown-toggle,
    #editModal .income-account-wrapper .bootstrap-select > .dropdown-toggle {
        display: flex;
        height: 48px;
        padding: 8px 48px 8px 12px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB) !important;
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        width: 100%;
    }

    #editModal .income-category-wrapper .bootstrap-select > .dropdown-toggle:focus,
    #editModal .income-warehouse-wrapper .bootstrap-select > .dropdown-toggle:focus,
    #editModal .income-account-wrapper .bootstrap-select > .dropdown-toggle:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    #editModal .income-category-wrapper .bootstrap-select .filter-option,
    #editModal .income-warehouse-wrapper .bootstrap-select .filter-option,
    #editModal .income-account-wrapper .bootstrap-select .filter-option {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 1;
        flex: 1 0 0;
        overflow: hidden;
        color: var(--Greyscale-400, #6A7282);
        text-overflow: ellipsis;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
        text-align: left;
    }

    #editModal .income-category-wrapper .bootstrap-select .dropdown-toggle::after,
    #editModal .income-warehouse-wrapper .bootstrap-select .dropdown-toggle::after,
    #editModal .income-account-wrapper .bootstrap-select .dropdown-toggle::after {
        display: none;
    }

    #editModal .income-category-arrow,
    #editModal .income-warehouse-arrow,
    #editModal .income-account-arrow {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        z-index: 1;
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
    }

    #editModal .income-category-arrow svg,
    #editModal .income-warehouse-arrow svg,
    #editModal .income-account-arrow svg {
        width: 24px;
        height: 24px;
    }

    /* Remove spinner arrows for amount input in edit modal */
    #editModal .income-amount-input::-webkit-outer-spin-button,
    #editModal .income-amount-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    #editModal .income-amount-input[type=number] {
        -moz-appearance: textfield;
    }

    /* Income Pagination Container */
    .income-pagination-container {
        display: flex;
        padding: 16px 0;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-radius: 0 0 8px 8px;
        position: relative;
    }

    /* Pagination Left - Page Info */
    .income-pagination-left {
        display: flex;
        width: 200px;
        align-items: flex-end;
        gap: 10px;
    }

    .income-pagination-info {
        color: var(--Greyscale-400, #6A7282);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    /* Pagination Middle - Buttons */
    .income-pagination-middle {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    /* Pagination Button Base */
    .income-pagination-btn {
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

    .income-pagination-btn:hover:not(:disabled) {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .income-pagination-btn:disabled {
        background: var(--Greyscale-100, #E5E7EB);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        cursor: not-allowed;
        opacity: 0.6;
    }

    /* Previous/Next Buttons */
    .income-pagination-prev,
    .income-pagination-next {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .income-pagination-prev:disabled {
        background: var(--Greyscale-100, #E5E7EB);
    }

    /* Page Number Buttons */
    .income-pagination-page {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .income-pagination-page.active {
        border: 1px solid var(--Primary-500---Base, #2D71F8);
        background: var(--Greyscale-0, #FFF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    .income-pagination-page:hover:not(.active) {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Pagination Ellipsis */
    .income-pagination-ellipsis {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        padding: 0 4px;
    }

    /* Pagination Right - Rows Per Page */
    .income-pagination-right {
        display: flex;
        align-items: center;
    }

    .income-pagination-rows {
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

    .income-pagination-rows:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .income-pagination-rows-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%; /* 18px */
        letter-spacing: -0.12px;
    }

    .income-pagination-rows-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .income-pagination-rows-arrow svg {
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
    .income-pagination-rows-dropdown {
        position: absolute;
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 8px;
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        padding: 4px;
        min-width: 120px;
        z-index: 1100 !important;
    }

    .income-pagination-rows-option {
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 6px;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .income-pagination-rows-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .income-pagination-rows-option.active {
        background: var(--Primary-50, #EFF6FF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    /* ==================== MOBILE CARDS STYLES ==================== */
    
    /* Mobile Cards Container */
    .income-cards-mobile {
        display: none;
        width: 100%;
        padding: 0;
        margin-top: 16px;
    }

    /* Mobile Card Item */
    .income-card-mobile {
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        border-left: none;
        border-right: none;
        border-radius: 0;
        margin-bottom: 0;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .income-card-mobile:first-child {
        border-top: 1px solid #e5e7eb;
    }

    /* Mobile Card Header */
    .income-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 20px;
        cursor: pointer;
        background: #fff;
        transition: background 0.2s ease;
    }

    .income-card-header:hover {
        background: #f9fafb;
    }

    .income-card-title {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .income-card-ref {
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.4;
    }

    .income-card-date {
        color: var(--Greyscale-500, #6B7280);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 400;
    }

    .income-card-toggle-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        transition: transform 0.3s ease;
    }

    .income-card-mobile.expanded .income-card-toggle-icon {
        transform: rotate(180deg);
    }

    /* Mobile Card Body */
    .income-card-body {
        display: none;
        padding: 0 20px 16px 20px;
        background: #fff;
        border-top: 1px solid #f3f4f6;
    }

    .income-card-mobile.expanded .income-card-body {
        display: block;
    }

    .income-card-detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #f3f4f6;
    }

    .income-card-detail-row:last-of-type {
        border-bottom: none;
    }

    .income-card-detail-label {
        color: var(--Greyscale-500, #6B7280);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 500;
    }

    .income-card-detail-value {
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 500;
        text-align: right;
    }

    .income-amount-value {
        color: #10B981;
        font-weight: 600;
    }

    /* Mobile Card Actions */
    .income-card-actions {
        display: flex;
        gap: 12px;
        padding-top: 16px;
        margin-top: 8px;
        border-top: 1px solid #e5e7eb;
    }

    .income-card-action-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        flex: 1;
        height: 40px;
        padding: 0 16px;
        border-radius: 8px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-700, #374151);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .income-card-action-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .income-card-action-btn svg {
        width: 16px;
        height: 16px;
    }

    .income-card-action-delete {
        color: #D54033;
        border-color: #FECACA;
    }

    .income-card-action-delete:hover {
        background: #FEF2F2;
        border-color: #D54033;
    }

    /* ==================== MOBILE RESPONSIVE STYLES ==================== */
    @media (max-width: 767px) {
        /* Show mobile cards, hide table */
        .income-cards-mobile {
            display: block;
        }
        
        #income-list-content .table-responsive {
            display: none;
        }
        
        /* Full width buttons and stacked layout for header and nav */
        .income-page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            padding-left: 20px;
            padding-right: 20px;
        }
        
        .income-add-btn {
            width: 100%;
        }
        
        .income-nav-container {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            padding-left: 20px;
            padding-right: 20px;
        }
        
        .income-nav-tabs {
            width: 100%;
            overflow-x: auto;
        }
        
        .income-nav-right {
            width: 100%;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .income-nav-search {
            width: 100%;
            order: 1;
        }
        
        .income-nav-dropdown {
            flex: 1;
            min-width: calc(50% - 4px);
        }
        
        .income-nav-dropdown-btn {
            width: 100%;
            justify-content: center;
        }
        
        .income-filter-dropdown,
        .income-show-row-dropdown,
        .income-export-dropdown {
            width: calc(100vw - 40px);
            left: 50%;
            transform: translateX(-50%);
            right: auto;
        }
        
        .income-pagination-container {
            flex-direction: column;
            gap: 12px;
            padding: 16px 20px;
        }
        
        .income-pagination-left,
        .income-pagination-middle,
        .income-pagination-right {
            width: 100%;
            justify-content: center;
        }
        
        .income-pagination-rows-dropdown {
            left: 50%;
            transform: translateX(-50%);
        }
    }

    /* Ensure bootstrap-select dropdowns appear on top */
    .bootstrap-select.show .dropdown-menu {
        z-index: 1100 !important;
    }

    .bootstrap-select .dropdown-menu {
        z-index: 1100 !important;
    }

    /* Ensure autocomplete dropdown appears on top */
    .ui-autocomplete {
        z-index: 1100 !important;
    }
</style>
@endpush
