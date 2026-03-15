@extends('backend.layout.main') @section('content')

<x-error-message key="not_permitted" />

<section>
    <div class="container-fluid">
        <!-- Modern Header Card -->
        <div class="product-history-header-card">
            <div class="product-history-header-content">
                <div class="product-history-title-section">
                    <h2 class="product-history-title">{{__('db.Product History')}}</h2>
                    <p class="product-history-subtitle">{{$product_data->name.' ['.$product_data->code.']'}}</p>
                </div>
            </div>
        </div>

        <!-- Modern Filter Card -->
        <div class="product-history-filter-card">
            {!! Form::open(['route' => 'products.history', 'method' => 'get', 'id' => 'product-history-filter-form']) !!}
            <input type="hidden" name="product_id" value="{{$product_id}}">
            
            <div class="product-history-filter-content">
                <div class="product-history-filter-row">
                    <div class="product-history-filter-item">
                        <label class="product-history-filter-label">{{__('db.date')}}</label>
                        <div class="product-history-date-input-wrapper">
                            <input type="text" class="product-history-date-input daterangepicker-field" value="{{$starting_date}} To {{$ending_date}}" required />
                            <input type="hidden" name="starting_date" value="{{$starting_date}}" />
                            <input type="hidden" name="ending_date" value="{{$ending_date}}" />
                            <svg class="product-history-date-icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M15.8333 3.33301H4.16667C3.24619 3.33301 2.5 4.0792 2.5 4.99967V15.833C2.5 16.7535 3.24619 17.4997 4.16667 17.4997H15.8333C16.7538 17.4997 17.5 16.7535 17.5 15.833V4.99967C17.5 4.0792 16.7538 3.33301 15.8333 3.33301Z" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M13.3333 1.66699V5.00033" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.66667 1.66699V5.00033" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2.5 8.33301H17.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                    
                    @if(\Auth::user()->role_id <= 2)
                    <div class="product-history-filter-item">
                        <label class="product-history-filter-label">{{__('db.Warehouse')}}</label>
                        <select id="warehouse_id" name="warehouse_id" class="product-history-select selectpicker" data-live-search="true" data-live-search-style="begins">
                            <option value="0">{{__('db.All Warehouse')}}</option>
                            @foreach($lims_warehouse_list as $warehouse)
                                <option value="{{$warehouse->id}}" @if($warehouse->id == $warehouse_id) selected @endif>{{$warehouse->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    
                    <div class="product-history-filter-item product-history-filter-submit">
                        <button class="product-history-submit-btn" type="submit" id="filter-btn">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.16667 15.8333C12.8486 15.8333 15.8333 12.8486 15.8333 9.16667C15.8333 5.48477 12.8486 2.5 9.16667 2.5C5.48477 2.5 2.5 5.48477 2.5 9.16667C2.5 12.8486 5.48477 15.8333 9.16667 15.8333Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M17.5 17.5L13.875 13.875" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Submit</span>
                        </button>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>

        <!-- Modern Tabs -->
        <div class="product-history-tabs-wrapper">
            <ul class="product-history-tabs" role="tablist">
                <li class="product-history-tab-item">
                    <a class="product-history-tab-link active" href="#product-sale" role="tab" data-toggle="tab">
                        <span>{{__('db.Sale')}}</span>
                    </a>
                </li>
                <li class="product-history-tab-item">
                    <a class="product-history-tab-link" href="#product-purchase" role="tab" data-toggle="tab">
                        <span>{{__('db.Purchase')}}</span>
                    </a>
                </li>
                <li class="product-history-tab-item">
                    <a class="product-history-tab-link" href="#product-sale-return" role="tab" data-toggle="tab">
                        <span>{{__('db.Sale Return')}}</span>
                    </a>
                </li>
                <li class="product-history-tab-item">
                    <a class="product-history-tab-link" href="#product-purchase-return" role="tab" data-toggle="tab">
                        <span>{{__('db.Purchase Return')}}</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Table Content Section -->
        <div class="product-history-content-section">
            <div class="tab-content">
                <!-- Sale Table -->
                <div role="tabpanel" class="tab-pane fade show active" id="product-sale">
                    <div class="product-history-table-wrapper">
                        <div class="product-history-table-nav">
                            <div class="product-history-table-nav-left">
                                <!-- Show Row Dropdown -->
                                <div class="product-nav-dropdown product-show-row-container">
                                    <button class="product-nav-dropdown-btn product-nav-dropdown-btn-show" type="button" id="sale-show-row-btn">
                                        <span class="product-nav-dropdown-icon">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                        <span class="product-nav-dropdown-text">Show Row</span>
                                        <span class="product-nav-dropdown-arrow">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                    </button>
                                    <div class="product-show-row-dropdown" id="sale-show-row-dropdown">
                                        <div class="product-show-row-option" data-column="all" data-table="sale">
                                            <span class="product-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                            <span class="product-show-row-text">Show all</span>
                                        </div>
                                        <div class="product-show-row-option" data-column="date" data-table="sale">
                                            <span class="product-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                            <span class="product-show-row-text">{{__('db.date')}}</span>
                                        </div>
                                        <div class="product-show-row-option" data-column="reference_no" data-table="sale">
                                            <span class="product-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                            <span class="product-show-row-text">{{__('db.reference')}}</span>
                                        </div>
                                        <div class="product-show-row-option" data-column="warehouse" data-table="sale">
                                            <span class="product-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                            <span class="product-show-row-text">{{__('db.Warehouse')}}</span>
                                        </div>
                                        <div class="product-show-row-option" data-column="customer" data-table="sale">
                                            <span class="product-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                            <span class="product-show-row-text">{{__('db.customer')}}</span>
                                        </div>
                                        <div class="product-show-row-option" data-column="qty" data-table="sale">
                                            <span class="product-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                            <span class="product-show-row-text">{{__('db.qty')}}</span>
                                        </div>
                                        <div class="product-show-row-option" data-column="unit_price" data-table="sale">
                                            <span class="product-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                            <span class="product-show-row-text">{{__('db.Unit Price')}}</span>
                                        </div>
                                        <div class="product-show-row-option" data-column="sub_total" data-table="sale">
                                            <span class="product-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                            <span class="product-show-row-text">{{__('db.Subtotal')}}</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Export Dropdown -->
                                <div class="product-nav-dropdown product-export-container">
                                    <button class="product-nav-dropdown-btn" type="button" id="sale-export-btn">
                                        <span class="product-nav-dropdown-icon">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                        <span class="product-nav-dropdown-text">Export/Print</span>
                                        <span class="product-nav-dropdown-arrow">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                    </button>
                                    <div class="product-export-dropdown" id="sale-export-dropdown">
                                        <div class="product-export-option" data-export="pdf" data-table="sale">
                                            <span class="product-export-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            <span class="product-export-text">Export as .PDF</span>
                                        </div>
                                        <div class="product-export-option" data-export="csv" data-table="sale">
                                            <span class="product-export-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                                    <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                                </svg>
                                            </span>
                                            <span class="product-export-text">Export as .CSV</span>
                                        </div>
                                        <div class="product-export-option" data-export="print" data-table="sale">
                                            <span class="product-export-icon">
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
                                            <span class="product-export-text">Print</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table id="sale-table" class="table product-list modern-table" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th class="not-exported-sale"></th>
                                        <th>{{__('db.date')}}</th>
                                        <th>{{__('db.reference')}}</th>
                                        <th>{{__('db.Warehouse')}}</th>
                                        <th>{{__('db.customer')}}</th>
                                        <th>{{__('db.qty')}}</th>
                                        <th>{{__('db.Unit Price')}}</th>
                                        <th>{{__('db.Subtotal')}}</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Purchase Table -->
                <div role="tabpanel" class="tab-pane fade" id="product-purchase">
                    <div class="product-history-table-wrapper">
                        <div class="product-history-table-nav">
                            <div class="product-history-table-nav-left">
                                <!-- Show Row Dropdown -->
                                <div class="product-nav-dropdown product-show-row-container">
                                    <button class="product-nav-dropdown-btn product-nav-dropdown-btn-show" type="button" id="purchase-show-row-btn">
                                        <span class="product-nav-dropdown-icon">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                        <span class="product-nav-dropdown-text">Show Row</span>
                                        <span class="product-nav-dropdown-arrow">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                    </button>
                                    <div class="product-show-row-dropdown" id="purchase-show-row-dropdown">
                                        <div class="product-show-row-option" data-column="all" data-table="purchase">
                                            <span class="product-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                            <span class="product-show-row-text">Show all</span>
                                        </div>
                                        <div class="product-show-row-option" data-column="date" data-table="purchase">
                                            <span class="product-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                            <span class="product-show-row-text">{{__('db.date')}}</span>
                                        </div>
                                        <div class="product-show-row-option" data-column="reference_no" data-table="purchase">
                                            <span class="product-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                            <span class="product-show-row-text">{{__('db.reference')}}</span>
                                        </div>
                                        <div class="product-show-row-option" data-column="warehouse" data-table="purchase">
                                            <span class="product-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                            <span class="product-show-row-text">{{__('db.Warehouse')}}</span>
                                        </div>
                                        <div class="product-show-row-option" data-column="supplier" data-table="purchase">
                                            <span class="product-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                            <span class="product-show-row-text">{{__('db.Supplier')}}</span>
                                        </div>
                                        <div class="product-show-row-option" data-column="qty" data-table="purchase">
                                            <span class="product-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                            <span class="product-show-row-text">{{__('db.qty')}}</span>
                                        </div>
                                        <div class="product-show-row-option" data-column="unit_cost" data-table="purchase">
                                            <span class="product-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                            <span class="product-show-row-text">{{__('db.Unit Price')}}</span>
                                        </div>
                                        <div class="product-show-row-option" data-column="sub_total" data-table="purchase">
                                            <span class="product-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                            <span class="product-show-row-text">{{__('db.Subtotal')}}</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Export Dropdown -->
                                <div class="product-nav-dropdown product-export-container">
                                    <button class="product-nav-dropdown-btn" type="button" id="purchase-export-btn">
                                        <span class="product-nav-dropdown-icon">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                        <span class="product-nav-dropdown-text">Export/Print</span>
                                        <span class="product-nav-dropdown-arrow">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                    </button>
                                    <div class="product-export-dropdown" id="purchase-export-dropdown">
                                        <div class="product-export-option" data-export="pdf" data-table="purchase">
                                            <span class="product-export-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            <span class="product-export-text">Export as .PDF</span>
                                        </div>
                                        <div class="product-export-option" data-export="csv" data-table="purchase">
                                            <span class="product-export-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                                    <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                                </svg>
                                            </span>
                                            <span class="product-export-text">Export as .CSV</span>
                                        </div>
                                        <div class="product-export-option" data-export="print" data-table="purchase">
                                            <span class="product-export-icon">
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
                                            <span class="product-export-text">Print</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table id="purchase-table" class="table product-list modern-table" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th class="not-exported-purchase"></th>
                                        <th>{{__('db.date')}}</th>
                                        <th>{{__('db.reference')}}</th>
                                        <th>{{__('db.Warehouse')}}</th>
                                        <th>{{__('db.Supplier')}}</th>
                                        <th>{{__('db.qty')}}</th>
                                        <th>{{__('db.Unit Price')}}</th>
                                        <th>{{__('db.Subtotal')}}</th>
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
                    </div>
                </div>

                <!-- Sale Return Table -->
                <div role="tabpanel" class="tab-pane fade" id="product-sale-return">
                    <div class="product-history-table-wrapper">
                        <div class="table-responsive">
                            <table id="sale-return-table" class="table product-list modern-table" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th class="not-exported-sale-return"></th>
                                        <th>{{__('db.date')}}</th>
                                        <th>{{__('db.reference')}}</th>
                                        <th>{{__('db.Warehouse')}}</th>
                                        <th>{{__('db.customer')}}</th>
                                        <th>{{__('db.qty')}}</th>
                                        <th>{{__('db.Unit Price')}}</th>
                                        <th>{{__('db.Subtotal')}}</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Purchase Return Table -->
                <div role="tabpanel" class="tab-pane fade" id="product-purchase-return">
                    <div class="product-history-table-wrapper">
                        <div class="table-responsive">
                            <table id="purchase-return-table" class="table product-list modern-table" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th class="not-exported-purchase-return"></th>
                                        <th>{{__('db.date')}}</th>
                                        <th>{{__('db.reference')}}</th>
                                        <th>{{__('db.Warehouse')}}</th>
                                        <th>{{__('db.Supplier')}}</th>
                                        <th>{{__('db.qty')}}</th>
                                        <th>{{__('db.Unit Price')}}</th>
                                        <th>{{__('db.Subtotal')}}</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script type="text/javascript">

    $("ul#product").siblings('a').attr('aria-expanded','true');
    $("ul#product").addClass("show");

    var starting_date = <?php echo json_encode($starting_date); ?>;
    var ending_date = <?php echo json_encode($ending_date); ?>;
    var warehouse_id = <?php echo json_encode($warehouse_id); ?>;
    var product_id = <?php echo json_encode($product_id); ?>;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $("#warehouse_id").val(warehouse_id);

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

    // Show Row Dropdown Toggle
    $('#sale-show-row-btn, #purchase-show-row-btn').on('click', function(e) {
        e.stopPropagation();
        var tableType = $(this).attr('id').replace('-show-row-btn', '');
        $('#' + tableType + '-show-row-dropdown').toggleClass('show');
    });

    // Close show row dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.product-show-row-container').length) {
            $('.product-show-row-dropdown').removeClass('show');
        }
    });

    // Show Row Option Click Handler
    $(document).on('click', '.product-show-row-option[data-table="sale"], .product-show-row-option[data-table="purchase"]', function(e) {
        e.stopPropagation();
        var option = $(this);
        var column = option.data('column');
        var tableType = option.data('table');
        var table = $('#' + tableType + '-table').DataTable();
        
        if (option.hasClass('unchecked')) {
            option.removeClass('unchecked');
        } else {
            option.addClass('unchecked');
        }
        
        if (column === 'all') {
            if (option.hasClass('unchecked')) {
                $('.product-show-row-option[data-table="' + tableType + '"]').addClass('unchecked');
            } else {
                $('.product-show-row-option[data-table="' + tableType + '"]').removeClass('unchecked');
            }
        } else {
            if (option.hasClass('unchecked')) {
                var allChecked = true;
                $('.product-show-row-option[data-table="' + tableType + '"]:not([data-column="all"])').each(function() {
                    if ($(this).hasClass('unchecked')) {
                        allChecked = false;
                        return false;
                    }
                });
                if (allChecked) {
                    $('.product-show-row-option[data-table="' + tableType + '"][data-column="all"]').removeClass('unchecked');
                }
            }
        }
        
        var columnMap = {
            'date': 1,
            'reference_no': 2,
            'warehouse': 3,
            'customer': 4,
            'supplier': 4,
            'qty': 5,
            'unit_price': 6,
            'unit_cost': 6,
            'sub_total': 7
        };
        
        if (column === 'all') {
            var show = !option.hasClass('unchecked');
            $('.product-show-row-option[data-table="' + tableType + '"]:not([data-column="all"])').each(function() {
                var col = $(this).data('column');
                var colIndex = columnMap[col];
                if (colIndex !== undefined) {
                    table.column(colIndex).visible(show);
                }
            });
        } else {
            var columnIndex = columnMap[column];
            if (columnIndex !== undefined) {
                var show = !option.hasClass('unchecked');
                table.column(columnIndex).visible(show);
            }
        }
    });

    // Export Dropdown Toggle
    $('#sale-export-btn, #purchase-export-btn').on('click', function(e) {
        e.stopPropagation();
        var tableType = $(this).attr('id').replace('-export-btn', '');
        $('#' + tableType + '-export-dropdown').toggleClass('show');
    });

    // Close export dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.product-export-container').length) {
            $('.product-export-dropdown').removeClass('show');
        }
    });

    // Export Option Click Handler
    $(document).on('click', '.product-export-option[data-table="sale"], .product-export-option[data-table="purchase"]', function(e) {
        e.stopPropagation();
        var option = $(this);
        var exportType = option.data('export');
        var tableType = option.data('table');
        var table = $('#' + tableType + '-table').DataTable();
        
        $('#' + tableType + '-export-dropdown').removeClass('show');
        
        var buttonIndex = -1;
        switch(exportType) {
            case 'pdf':
                buttonIndex = 0;
                break;
            case 'csv':
                buttonIndex = 1;
                break;
            case 'print':
                buttonIndex = 2;
                break;
        }
        
        if (buttonIndex >= 0) {
            table.button(buttonIndex).trigger();
        }
    });

    //retreiving sale table data
    $('#sale-table').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax":{
            url:"sale-history-data",
            data:{
                product_id: product_id,
                starting_date: starting_date,
                ending_date: ending_date,
                warehouse_id: warehouse_id
            },
            dataType: "json",
            type:"post"
        },
        "columns": [
            {"data": "key"},
            {"data": "date"},
            {"data": "reference_no"},
            {"data": "warehouse"},
            {"data": "customer"},
            {"data": "qty"},
            {"data": "unit_price"},
            {"data": "sub_total"}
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
                'targets': [0, 3, 4, 5, 6, 7]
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
                    columns: ':visible:Not(.not-exported-sale)',
                    rows: ':visible'
                }
            },
            {
                extend: 'csv',
                text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported-sale)',
                    rows: ':visible'
                }
            },
            {
                extend: 'print',
                text: '<i title="print" class="fa fa-print"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported-sale)',
                    rows: ':visible'
                }
            },
            {
                extend: 'colvis',
                text: '<i title="column visibility" class="fa fa-eye"></i>',
                columns: ':gt(0)'
            },
        ]
    });
    
    //retreiving purchase table data
    $('#purchase-table').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax":{
            url:"purchase-history-data",
            data:{
                product_id: product_id,
                starting_date: starting_date,
                ending_date: ending_date,
                warehouse_id: warehouse_id
            },
            dataType: "json",
            type:"post"
        },
        "columns": [
            {"data": "key"},
            {"data": "date"},
            {"data": "reference_no"},
            {"data": "warehouse"},
            {"data": "supplier"},
            {"data": "qty"},
            {"data": "unit_cost"},
            {"data": "sub_total"}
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
                'targets': [0, 3, 4, 5, 6, 7]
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
                    columns: ':visible:Not(.not-exported-purchase)',
                    rows: ':visible'
                },
                action: function(e, dt, button, config) {
                    datatable_sum_purchase(dt, true);
                    $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);
                    datatable_sum_purchase(dt, false);
                },
                footer:true
            },
            {
                extend: 'csv',
                text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported-purchase)',
                    rows: ':visible'
                },
                action: function(e, dt, button, config) {
                    datatable_sum_purchase(dt, true);
                    $.fn.dataTable.ext.buttons.csvHtml5.action.call(this, e, dt, button, config);
                    datatable_sum_purchase(dt, false);
                },
                footer:true
            },
            {
                extend: 'print',
                text: '<i title="print" class="fa fa-print"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported-purchase)',
                    rows: ':visible'
                },
                action: function(e, dt, button, config) {
                    datatable_sum_purchase(dt, true);
                    $.fn.dataTable.ext.buttons.print.action.call(this, e, dt, button, config);
                    datatable_sum_purchase(dt, false);
                },
                footer:true
            },
            {
                extend: 'colvis',
                text: '<i title="column visibility" class="fa fa-eye"></i>',
                columns: ':gt(0)'
            },
        ],
        drawCallback: function () {
            var api = this.api();
            datatable_sum_purchase(api, false);
        }
    });
    
    function datatable_sum_purchase(dt_selector, is_calling_first) {
        if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
            var rows = dt_selector.rows( '.selected' ).indexes();
            $( dt_selector.column( 7 ).footer() ).html(dt_selector.cells( rows, 7, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
        else {
            var rows = dt_selector.rows({ page: 'current' }).indexes();
            $( dt_selector.column( 7 ).footer() ).html(dt_selector.cells( rows, 7, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

    //retreiving sale return table data
    $('#sale-return-table').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax":{
            url:"sale-return-history-data",
            data:{
                product_id: product_id,
                starting_date: starting_date,
                ending_date: ending_date,
                warehouse_id: warehouse_id
            },
            dataType: "json",
            type:"post"
        },
        "columns": [
            {"data": "key"},
            {"data": "date"},
            {"data": "reference_no"},
            {"data": "warehouse"},
            {"data": "customer"},
            {"data": "qty"},
            {"data": "unit_price"},
            {"data": "sub_total"}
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
                'targets': [0, 3, 4, 5, 6, 7]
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
                    columns: ':visible:Not(.not-exported-sale-return)',
                    rows: ':visible'
                }
            },
            {
                extend: 'csv',
                text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported-sale-return)',
                    rows: ':visible'
                }
            },
            {
                extend: 'print',
                text: '<i title="print" class="fa fa-print"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported-sale-return)',
                    rows: ':visible'
                }
            },
            {
                extend: 'colvis',
                text: '<i title="column visibility" class="fa fa-eye"></i>',
                columns: ':gt(0)'
            },
        ]
    });
    
    //retreiving purchase return table data
    $('#purchase-return-table').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax":{
            url:"purchase-return-history-data",
            data:{
                product_id: product_id,
                starting_date: starting_date,
                ending_date: ending_date,
                warehouse_id: warehouse_id
            },
            dataType: "json",
            type:"post"
        },
        "columns": [
            {"data": "key"},
            {"data": "date"},
            {"data": "reference_no"},
            {"data": "warehouse"},
            {"data": "supplier"},
            {"data": "qty"},
            {"data": "unit_cost"},
            {"data": "sub_total"}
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
                'targets': [0, 3, 4, 5, 6, 7]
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
                    columns: ':visible:Not(.not-exported-purchase-return)',
                    rows: ':visible'
                }
            },
            {
                extend: 'csv',
                text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported-purchase-return)',
                    rows: ':visible'
                }
            },
            {
                extend: 'print',
                text: '<i title="print" class="fa fa-print"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported-purchase-return)',
                    rows: ':visible'
                }
            },
            {
                extend: 'colvis',
                text: '<i title="column visibility" class="fa fa-eye"></i>',
                columns: ':gt(0)'
            },
        ]
    });

    // Hide default DataTables buttons
    $('.dataTables_wrapper .dt-buttons').hide();
    $('.dataTables_wrapper .dataTables_filter').hide();
    
    $('select').selectpicker();
</script>
@endpush

@push('css')
<style>
    /* Product History Header Card */
    .product-history-header-card {
        background: var(--Greyscale-0, #FFF);
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        padding: 24px;
        margin-bottom: 24px;
    }

    .product-history-header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .product-history-title-section {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .product-history-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 24px;
        font-weight: 600;
        line-height: 120%;
        letter-spacing: -0.48px;
        margin: 0;
    }

    .product-history-subtitle {
        color: var(--Greyscale-600, #4B5563);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-weight: 400;
        line-height: 150%;
        margin: 0;
    }

    /* Product History Filter Card */
    .product-history-filter-card {
        background: var(--Greyscale-0, #FFF);
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        padding: 24px;
        margin-bottom: 24px;
    }

    .product-history-filter-content {
        width: 100%;
    }

    .product-history-filter-row {
        display: flex;
        gap: 16px;
        align-items: flex-end;
        flex-wrap: wrap;
    }

    .product-history-filter-item {
        display: flex;
        flex-direction: column;
        gap: 8px;
        flex: 1;
        min-width: 200px;
    }

    .product-history-filter-item.product-history-filter-submit {
        flex: 0 0 auto;
        min-width: auto;
    }

    .product-history-filter-label {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        line-height: 150%;
    }

    /* Date Input */
    .product-history-date-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .product-history-date-input {
        width: 100%;
        height: 40px;
        padding: 8px 12px 8px 40px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 400;
        line-height: 150%;
        transition: all 0.2s ease;
    }

    .product-history-date-input:focus {
        outline: none;
        border-color: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .product-history-date-icon {
        position: absolute;
        left: 12px;
        pointer-events: none;
    }

    /* Select Input */
    .product-history-select {
        height: 40px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .product-history-select:focus {
        border-color: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Submit Button */
    .product-history-submit-btn {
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
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .product-history-submit-btn:hover {
        background: #1e5fd8;
    }

    .product-history-submit-btn svg {
        width: 20px;
        height: 20px;
    }

    /* Tabs */
    .product-history-tabs-wrapper {
        margin-bottom: 24px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .product-history-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        list-style: none;
        padding: 0;
        margin: 0;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        min-width: 0;
    }

    .product-history-tab-item {
        margin: 0;
        flex-shrink: 0;
    }

    .product-history-tab-link {
        display: flex;
        padding: 12px 20px;
        align-items: center;
        gap: 8px;
        border: none;
        border-bottom: 2px solid transparent;
        background: transparent;
        color: var(--Greyscale-600, #4B5563);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        line-height: 150%;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-bottom: -1px;
        white-space: nowrap;
    }

    .product-history-tab-link:hover {
        color: var(--Greyscale-900, #030712);
        background: var(--Greyscale-50, #F3F4F6);
    }

    .product-history-tab-link.active {
        color: var(--Primary-500---Base, #2D71F8);
        border-bottom-color: var(--Primary-500---Base, #2D71F8);
    }

    /* Table Content Section */
    .product-history-content-section {
        background: var(--Greyscale-0, #FFF);
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        padding: 24px;
    }

    .product-history-table-wrapper {
        width: 100%;
    }

    .product-history-table-nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .product-history-table-nav-left {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    /* Nav Dropdown Button */
    .product-nav-dropdown-btn {
        display: flex;
        height: 40px;
        padding: 8px 12px;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        line-height: normal;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .product-nav-dropdown-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .product-nav-dropdown-icon {
        display: flex;
        width: 20px;
        height: 20px;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .product-nav-dropdown-text {
        flex: 1;
        text-align: left;
    }

    .product-nav-dropdown-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Show Row Container */
    .product-show-row-container {
        position: relative;
    }

    /* Show Row Dropdown */
    .product-show-row-dropdown {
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

    .product-show-row-dropdown.show {
        display: flex;
    }

    /* Show Row Option */
    .product-show-row-option {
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

    .product-show-row-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Show Row Checkmark */
    .product-show-row-checkmark {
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

    .product-show-row-checkmark svg {
        width: 10.667px;
        height: 10.667px;
    }

    /* Show Row Text */
    .product-show-row-text {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    /* Show Row Option - Unchecked State */
    .product-show-row-option.unchecked .product-show-row-checkmark {
        background: var(--Greyscale-200, #D1D5DB);
    }

    .product-show-row-option.unchecked .product-show-row-checkmark svg {
        display: none;
    }

    /* Export Container */
    .product-export-container {
        position: relative;
    }

    /* Export Dropdown */
    .product-export-dropdown {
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

    .product-export-dropdown.show {
        display: flex;
    }

    /* Export Option */
    .product-export-option {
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

    .product-export-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Export Icon */
    .product-export-icon {
        display: flex;
        width: 16px;
        height: 16px;
        padding: 2px 2.667px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .product-export-icon svg {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
    }

    /* Export Text */
    .product-export-text {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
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
        padding: 12px 16px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        font-size: 14px;
        color: var(--Greyscale-900, #030712);
    }

    .modern-table tbody tr:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Hide default DataTables buttons */
    .dataTables_wrapper .dt-buttons {
        display: none !important;
    }

    .dataTables_wrapper .dataTables_filter {
        display: none !important;
    }
</style>
@endpush
