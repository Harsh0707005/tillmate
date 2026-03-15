@extends('backend.layout.main') @section('content')

<x-success-message key="message" />
<x-error-message key="not_permitted" />

<section style="padding:0;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">MENU</a>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">PURCHASE REFUNDS</span>
    </div>
    
    <div class="container-fluid">
        <!-- Purchase Return Page Header Container -->
        <div class="purchase-page-header">
            <h1 class="purchase-page-title">Purchase Returns</h1>
            <div class="purchase-header-buttons">
                @if(in_array("purchase-return-add", $all_permission))
                    <a href="#" data-toggle="modal" data-target="#add-purchase-return" class="btn purchase-add-btn" style = "color:white;">+ Add Return</a>
                @endif
            </div>
        </div>
        
        <!-- Purchase Return Navigation Container -->
        <div class="purchase-nav-container">
            <div class="purchase-nav-right">
                <!-- Search Input -->
                <div class="purchase-nav-search">
                    <span class="purchase-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="purchase-nav-search-input" id="return-search-input" placeholder="Search by reference or ID">
                </div>
                
                <!-- Filter Button -->
                <div class="purchase-nav-dropdown purchase-filter-container">
                    <button class="purchase-nav-dropdown-btn purchase-nav-filter-btn" type="button" id="return-filter-btn">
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
                        <span class="purchase-nav-dropdown-text">Filter</span>
                    </button>
                    
                    <!-- Filter Dropdown -->
                    <div class="purchase-filter-dropdown" id="return-filter-dropdown">
                        {!! Form::open(['route' => 'return-purchase.index', 'method' => 'get', 'id' => 'return-filter-form']) !!}
                        <!-- Filter by Date Section -->
                        <div class="purchase-filter-section">
                            <div class="purchase-filter-section-header">
                                <h4 class="purchase-filter-section-title">Filter by Date</h4>
                            </div>
                            <div class="purchase-filter-date-wrapper">
                                <div class="purchase-filter-date-display">
                                    <input type="text" class="purchase-filter-daterangepicker form-control daterangepicker-field" value="{{$starting_date}} To {{$ending_date}}" required />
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
                                <h4 class="purchase-filter-section-title">Filter by Location</h4>
                            </div>
                            <div class="purchase-filter-location-wrapper">
                                <div class="purchase-filter-location-badges" id="return-filter-location-badges">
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
                                <select id="return-filter-warehouse-id" name="warehouse_id" class="selectpicker form-control purchase-filter-warehouse-select" data-live-search="true" data-live-search-style="begins" style="display: none;">
                                    <option value="0" @if($warehouse_id == 0) selected @endif>{{__('db.All Warehouse')}}</option>
                                    @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}" @if($warehouse->id == $warehouse_id) selected @endif>{{$warehouse->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <!-- Filter Submit Button -->
                        <div class="purchase-filter-section">
                            <button type="submit" class="purchase-filter-submit-btn">Apply Filter</button>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Purchase Return List Content -->
    <div class="purchase-content-section" id="return-list-content">
        
        <!-- Mobile Cards View -->
        <div class="purchase-return-cards-mobile" id="purchase-return-cards-mobile">
            <!-- Cards will be populated dynamically from DataTable -->
        </div>
        
        <div class="table-responsive">
            <table id="return-table" class="table purchase-list modern-table" style="width: 100%">
                <thead>
                    <tr>
                        <th class="not-exported"></th>
                        <th>{{__('db.date')}}</th>
                        <th>{{__('db.reference')}}</th>
                        <th>{{__('db.Purchase Reference')}}</th>
                        <th>{{__('db.Warehouse')}}</th>
                        <th>{{__('db.Supplier')}}</th>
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

<!-- Add Purchase Return Modal - Modern UI -->
<div id="add-purchase-return" class="add-return-modal-overlay" tabindex="-1" role="dialog" aria-labelledby="addReturnModalLabel" aria-hidden="true" style="display: none;">
    <div class="add-return-modal-container">
        <div class="add-return-modal-content">
            <!-- Modal Header -->
            <div class="add-return-modal-header">
                <h2 class="add-return-modal-title">Add Purchase Return</h2>
                <button type="button" class="add-return-modal-close" data-dismiss="modal" aria-label="Close">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 5L5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M5 5L15 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="add-return-modal-body">
                <p class="add-return-modal-hint">The field labels marked with * are required input fields.</p>
                {!! Form::open(['route' => 'return-purchase.create', 'method' => 'get', 'id' => 'add-return-form']) !!}
                    <div class="add-return-form-group">
                        <label class="add-return-label">{{__('db.Purchase Reference')}} *</label>
                        <input type="text" name="purchase_reference" class="add-return-input" placeholder="Enter purchase reference number" required autofocus>
                    </div>
                    <div class="add-return-form-actions">
                        <button type="button" class="add-return-cancel-btn" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="add-return-submit-btn">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Submit
                        </button>
                    </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
</div>

<!-- Edit Purchase Return Modal - Modern UI -->
<div id="edit-purchase-return" class="edit-return-modal-overlay" tabindex="-1" role="dialog" aria-labelledby="editReturnModalLabel" aria-hidden="true" style="display: none;">
    <div class="edit-return-modal-container">
        <div class="edit-return-modal-content">
            <!-- Modal Header -->
            <div class="edit-return-modal-header">
                <h2 class="edit-return-modal-title">Update Purchase Return</h2>
                <button type="button" class="edit-return-modal-close" data-dismiss="modal" aria-label="Close">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 5L5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M5 5L15 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="edit-return-modal-body">
                <p class="edit-return-modal-hint">The field labels marked with * are required input fields.</p>
                {!! Form::open(['method' => 'put', 'files' => true, 'class' => 'edit-return-form', 'id' => 'edit-return-form']) !!}
                    <input type="hidden" name="return_id" id="edit-return-id">
                    <div class="edit-return-form-row">
                        <div class="edit-return-form-group">
                            <label class="edit-return-label">Reference</label>
                            <p class="edit-return-reference-display" id="edit-return-reference"></p>
                        </div>
                        <div class="edit-return-form-group">
                            <label class="edit-return-label">Warehouse *</label>
                            <select required id="edit-warehouse-id" name="warehouse_id" class="edit-return-select selectpicker" data-live-search="true" data-live-search-style="begins" title="Select warehouse...">
                            </select>
                        </div>
                        <div class="edit-return-form-group">
                            <label class="edit-return-label">Supplier</label>
                            <select id="edit-supplier-id" name="supplier_id" class="edit-return-select selectpicker" data-live-search="true" data-live-search-style="begins" title="Select supplier...">
                            </select>
                        </div>
                        <div class="edit-return-form-group">
                            <label class="edit-return-label">Account *</label>
                            <select required id="edit-account-id" name="account_id" class="edit-return-select selectpicker" data-live-search="true" data-live-search-style="begins" title="Select account...">
                            </select>
                        </div>
                    </div>

                    <div class="edit-return-form-row">
                        <div class="edit-return-form-group-full">
                            <label class="edit-return-label">Select Product</label>
                            <div class="edit-return-search-box">
                                <button type="button" class="edit-return-search-btn">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6.37593 6.37593C8.06584 6.37593 9.43258 5.00919 9.43258 3.31928C9.43258 1.62937 8.06584 0.262634 6.37593 0.262634C4.68602 0.262634 3.31928 1.62937 3.31928 3.31928C3.31928 5.00919 4.68602 6.37593 6.37593 6.37593Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M10.5693 10.5694L8.31836 8.31836" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                                <input type="text" name="product_code_name" id="edit-lims-productcodeSearch" placeholder="Please type product code and select" class="edit-return-search-input" />
                            </div>
                        </div>
                    </div>

                    <div class="edit-return-products-section">
                        <h3 class="edit-return-section-title">Order Table *</h3>
                        <div class="edit-return-products-table-container">
                            <table id="edit-myTable" class="edit-return-products-table">
                                <thead>
                                    <tr>
                                        <th class="edit-return-table-header">Name</th>
                                        <th class="edit-return-table-header">Code</th>
                                        <th class="edit-return-table-header">Batch No</th>
                                        <th class="edit-return-table-header">Quantity</th>
                                        <th class="edit-return-table-header">Net Unit Cost</th>
                                        <th class="edit-return-table-header">Discount</th>
                                        <th class="edit-return-table-header">Tax</th>
                                        <th class="edit-return-table-header">Subtotal</th>
                                        <th class="edit-return-table-header"><i class="dripicons-trash"></i></th>
                                    </tr>
                                </thead>
                                <tbody class="edit-return-products-body">
                                    <!-- Products will be populated dynamically -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="edit-return-form-row">
                        <div class="edit-return-form-group">
                            <label class="edit-return-label">Order Tax</label>
                            <select class="edit-return-select" name="order_tax_rate" id="edit-order-tax-rate">
                                <option value="0">No Tax</option>
                            </select>
                        </div>
                        <div class="edit-return-form-group">
                            <label class="edit-return-label">Attach Document</label>
                            <i class="dripicons-question edit-return-tooltip" data-toggle="tooltip" title="Only jpg, jpeg, png, gif, pdf, csv, docx, xlsx and txt file is supported"></i>
                            <input type="file" name="document" class="edit-return-file-input" />
                        </div>
                    </div>

                    <div class="edit-return-form-row">
                        <div class="edit-return-form-group">
                            <label class="edit-return-label">Return Note</label>
                            <textarea rows="5" class="edit-return-textarea" name="return_note" id="edit-return-note"></textarea>
                        </div>
                        <div class="edit-return-form-group">
                            <label class="edit-return-label">Staff Note</label>
                            <textarea rows="5" class="edit-return-textarea" name="staff_note" id="edit-staff-note"></textarea>
                        </div>
                    </div>

                    <!-- Hidden fields for totals -->
                    <input type="hidden" name="total_qty" id="edit-total-qty" />
                    <input type="hidden" name="total_discount" id="edit-total-discount" />
                    <input type="hidden" name="total_tax" id="edit-total-tax" />
                    <input type="hidden" name="total_cost" id="edit-total-cost" />
                    <input type="hidden" name="item" id="edit-item" />
                    <input type="hidden" name="order_tax" id="edit-order-tax" />
                    <input type="hidden" name="grand_total" id="edit-grand-total" />

                    <div class="edit-return-form-actions">
                        <button type="button" class="edit-return-cancel-btn" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="edit-return-submit-btn">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Update
                        </button>
                    </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
</div>

<!-- Purchase Return Details Modal - Revamped UI -->
<div id="return-details-modal" class="return-details-modal-overlay" style="display: none;">
    <div class="return-details-modal-container">
        <div class="return-details-modal-content">
            <!-- Modal Header -->
            <div class="return-details-modal-header">
                <div class="return-details-modal-header-content">
                    <div class="return-details-modal-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5.83333 14.1667L2.5 10.8333L5.83333 7.5" stroke="#2D71F8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M2.5 10.8333H12.5C15.2614 10.8333 17.5 8.59476 17.5 5.83333V5" stroke="#2D71F8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="return-details-modal-title-section">
                        <h2 class="return-details-modal-title">{{__('db.Purchase Return Details')}}</h2>
                        <p class="return-details-modal-subtitle">{{$general_setting->site_title}}</p>
                    </div>
                </div>
                <div class="return-details-modal-actions">
                    <button type="button" class="return-details-print-btn" id="print-btn">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4.66667 10.6667H11.3333V8H4.66667V10.6667ZM12 5.33333H10.6667V4H5.33333V5.33333H4V6.66667H12V5.33333ZM11.3333 12H4.66667V14H11.3333V12ZM2.66667 2H13.3333C13.7015 2 14 2.29848 14 2.66667V13.3333C14 13.7015 13.7015 14 13.3333 14H11.3333V15.3333H4.66667V14H2.66667C2.29848 14 2 13.7015 2 13.3333V2.66667C2 2.29848 2.29848 2 2.66667 2Z" fill="currentColor"/>
                        </svg>
                        {{__('db.Print')}}
                    </button>
                    <button type="button" class="return-details-close-btn" id="close-btn">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15 5L5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            <path d="M5 5L15 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="return-details-modal-body">
                <!-- Return Info Cards -->
                <div class="return-details-info-grid" id="return-content">
                    <!-- Content will be populated by JavaScript -->
                </div>

                <!-- Products Section -->
                <div class="return-details-products-section">
                    <div class="return-details-section-header">
                        <h3 class="return-details-section-title">{{__('db.Product Details')}}</h3>
                        <div class="return-details-section-divider"></div>
                    </div>

                    <div class="return-details-products-table-container">
                        <table class="return-details-products-table">
                            <thead>
                                <tr>
                                    <th class="return-details-table-header">#</th>
                                    <th class="return-details-table-header">{{__('db.product')}}</th>
                                    <th class="return-details-table-header">{{__('db.Batch No')}}</th>
                                    <th class="return-details-table-header">{{__('db.Qty')}}</th>
                                    <th class="return-details-table-header">{{__('db.Unit Price')}}</th>
                                    <th class="return-details-table-header">{{__('db.Tax')}}</th>
                                    <th class="return-details-table-header">{{__('db.Discount')}}</th>
                                    <th class="return-details-table-header">{{__('db.Subtotal')}}</th>
                                </tr>
                            </thead>
                            <tbody class="return-details-products-body">
                                <!-- Products will be populated by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Footer Summary -->
                <div class="return-details-footer" id="return-footer">
                    <!-- Footer content will be populated by JavaScript -->
                </div>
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
            PageLoader.requireComponents(['return-table']);
            PageLoader.pageReady();
        } else {
            // Fallback: show content immediately if PageLoader is not available
            $('#content').show();
        }
    });
</script>
<script type="text/javascript">
    
    // Mobile Card Toggle Function
    function togglePurchaseReturnCard(headerElement) {
        const card = headerElement.closest('.purchase-return-card-mobile');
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
    function populatePurchaseReturnMobileCards(api) {
        var container = $('#purchase-return-cards-mobile');
        container.empty();
        
        api.rows({ page: 'current' }).every(function() {
            var data = this.data();
            var returnData = data['return'];
            
            if (!returnData) return;
            
            var card = `
                <div class="purchase-return-card-mobile" data-return='${JSON.stringify(returnData)}'>
                    <div class="purchase-return-card-header" onclick="togglePurchaseReturnCard(this)">
                        <div class="purchase-return-card-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5.83333 14.1667L2.5 10.8333L5.83333 7.5" stroke="#2D71F8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2.5 10.8333H12.5C15.2614 10.8333 17.5 8.59476 17.5 5.83333V5" stroke="#2D71F8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="purchase-return-card-title">
                            <span class="purchase-return-card-ref">${data.reference_no || 'N/A'}</span>
                            <span class="purchase-return-card-date">${data.date || ''}</span>
                        </div>
                        <div class="purchase-return-card-expand-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="#6B7280" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                    <div class="purchase-return-card-body">
                        <div class="purchase-return-card-details">
                            <div class="purchase-return-card-detail-row">
                                <span class="purchase-return-card-label">Purchase Reference</span>
                                <span class="purchase-return-card-value">${data.purchase_reference || 'N/A'}</span>
                            </div>
                            <div class="purchase-return-card-detail-row">
                                <span class="purchase-return-card-label">Warehouse</span>
                                <span class="purchase-return-card-value">${data.warehouse || 'N/A'}</span>
                            </div>
                            <div class="purchase-return-card-detail-row">
                                <span class="purchase-return-card-label">Supplier</span>
                                <span class="purchase-return-card-value">${data.supplier || 'N/A'}</span>
                            </div>
                            <div class="purchase-return-card-detail-row">
                                <span class="purchase-return-card-label">Grand Total</span>
                                <span class="purchase-return-card-value purchase-return-card-total">${data.grand_total || '0.00'}</span>
                            </div>
                        </div>
                        <div class="purchase-return-card-actions">
                            <button type="button" class="purchase-return-card-action-btn purchase-return-card-action-view" onclick="event.stopPropagation(); returnDetails(${JSON.stringify(returnData).replace(/"/g, '&quot;')});">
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
    $("ul#return #purchase-return-menu").addClass("active");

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

    // Close return details modal
    $(document).on('click', '#close-btn, .return-details-modal-overlay', function(e) {
        if (e.target === this) {
            $('#return-details-modal').hide();
        }
    });

    // Prevent modal close when clicking inside modal content
    $(document).on('click', '.return-details-modal-content', function(e) {
        e.stopPropagation();
    });

    $("#print-btn").on("click", function(){
        var modalContent = document.querySelector('.return-details-modal-content');
        var divContents = modalContent.innerHTML;
        var a = window.open('');
        a.document.write('<html>');
        a.document.write('<head><title>Purchase Return Details</title></head>');
        a.document.write('<body><style>');
        a.document.write('body{font-family: "Geist", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; line-height: 1.5; margin: 20px;}');
        a.document.write('.return-details-modal-header, .return-details-modal-actions, .return-details-close-btn {display: none !important;}');
        a.document.write('.return-details-info-grid {display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px;}');
        a.document.write('.return-details-info-card {background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px;}');
        a.document.write('.return-details-info-card-title {font-size: 11px; color: #6c757d; text-transform: uppercase; margin-bottom: 8px;}');
        a.document.write('.return-details-info-card-content {font-size: 14px; color: #212529; font-weight: 500;}');
        a.document.write('.return-details-section-title {font-size: 18px; font-weight: 600; margin-bottom: 15px; color: #212529;}');
        a.document.write('.return-details-products-table {width: 100%; border-collapse: collapse; margin-top: 20px;}');
        a.document.write('.return-details-table-header {background: #f8f9fa; padding: 12px; border: 1px solid #dee2e6; font-size: 12px; font-weight: 600;}');
        a.document.write('.return-details-products-table td {padding: 12px; border: 1px solid #dee2e6;}');
        a.document.write('.return-details-footer {background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 20px; margin-top: 20px;}');
        a.document.write('.return-details-footer-row {display: flex; justify-content: space-between; margin-bottom: 8px;}');
        a.document.write('.return-details-footer-row:last-child {border-top: 1px solid #dee2e6; padding-top: 12px; margin-top: 8px;}');
        a.document.write('@media print {body {margin: 0;}}');
        a.document.write('</style>');
        a.document.write(divContents);
        a.document.write('</body></html>');
        a.document.close();
        setTimeout(function(){a.close();},10);
        a.print();
    });

    var starting_date = $("input[name=starting_date]").val();
    var ending_date = $("input[name=ending_date]").val();
    var warehouse_id = $("#warehouse_id").val();
    var returnTable;

    returnTable = $('#return-table').DataTable( {
        "processing": true,
        "serverSide": true,
        "ajax":{
            url:"return-purchase/return-data",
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
            //alert(data);
            $(row).addClass('return-link');
            $(row).attr('data-return', data['return']);
        },
        "columns": [
            {"data": "key"},
            {"data": "date"},
            {"data": "reference_no"},
            {"data": "purchase_reference"},
            {"data": "warehouse"},
            {"data": "supplier"},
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
        'pageLength': 10,
        'pagingType': 'simple_numbers',
        rowId: 'ObjectID',
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f><"d-none"B>>rt',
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
                                var returnData = $(this).closest('tr').data('return');
                                if (returnData) {
                                    return_id[i-1] = returnData[11];
                                }
                            }
                        });
                        if(return_id.length && confirm("Are you sure want to delete?")) {
                            $.ajax({
                                type:'POST',
                                url:'return-purchase/deletebyselection',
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
            var api = this.api();
            datatable_sum(api, false);
            updatePagination();
            populatePurchaseReturnMobileCards(api);
        },
        initComplete: function() {
            var api = this.api();
            updatePagination();
            populatePurchaseReturnMobileCards(api);

            // Signal that DataTable is ready
            if (typeof PageLoader !== 'undefined') {
                PageLoader.componentReady('return-table');
            }
        }
    } );

    // Search functionality
    $('#return-search-input').on('keyup', function() {
        returnTable.search(this.value).draw();
    });

    // Add Return Modal Functionality
    $('a[data-toggle="modal"][data-target="#add-purchase-return"]').on('click', function(e) {
        e.preventDefault();
        $('#add-purchase-return').addClass('show');
        $('body').addClass('modal-open');
        $('#add-purchase-return .add-return-input').focus();
    });

    // Function to close modal
    function closeAddReturnModal() {
        var $modal = $('#add-purchase-return');
        $modal.removeClass('show');
        $('body').removeClass('modal-open');
    }

    // Close modal functionality - overlay click
    $(document).on('click', '#add-purchase-return', function(e) {
        // Close when clicking the overlay itself (not the modal content)
        if ($(e.target).is('#add-purchase-return')) {
            closeAddReturnModal();
        }
    });

    // Close modal functionality - close and cancel buttons
    // Handle clicks anywhere within the button (including SVG children)
    $(document).on('click', function(e) {
        var $target = $(e.target);
        var $closeBtn = $target.closest('.add-return-modal-close');
        var $cancelBtn = $target.closest('.add-return-cancel-btn');
        
        if ($closeBtn.length > 0) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            closeAddReturnModal();
            return false;
        }
        
        if ($cancelBtn.length > 0) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            closeAddReturnModal();
            return false;
        }
    });

    // Prevent modal close when clicking inside modal content (but allow close button)
    $(document).on('click', '.add-return-modal-content', function(e) {
        // Don't stop propagation if clicking the close button or its children
        if (!$(e.target).closest('.add-return-modal-close, .add-return-cancel-btn').length) {
            e.stopPropagation();
        }
    });

    // Handle form submission
    $('#add-return-form').on('submit', function(e) {
        var purchaseRef = $('input[name="purchase_reference"]').val().trim();
        if (!purchaseRef) {
            e.preventDefault();
            alert('Please enter a purchase reference number.');
            $('input[name="purchase_reference"]').focus();
            return false;
        }
    });

    // Close modal on Escape key
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && $('#add-purchase-return').hasClass('show')) {
            $('#add-purchase-return').removeClass('show');
            $('body').removeClass('modal-open');
        }
    });

    // Filter Dropdown Toggle
    $('#return-filter-btn').on('click', function(e) {
        e.stopPropagation();
        $('#return-filter-dropdown').toggleClass('show');
    });

    // Close dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.purchase-filter-container').length) {
            $('#return-filter-dropdown').removeClass('show');
        }
    });

    // Pagination functionality
    function updatePagination() {
        if (!returnTable) {
            return;
        }
        var info = returnTable.page.info();
        var currentPage = info.page + 1;
        var totalPages = info.pages;
        
        // Update page info
        $('.purchase-pagination-info').text('Page ' + currentPage + ' of ' + totalPages);
        
        // Update prev/next buttons
        $('.purchase-pagination-prev').prop('disabled', !info.page);
        $('.purchase-pagination-next').prop('disabled', !info.pageNext);
        
        // Update rows per page text
        var pageLength = info.length;
        var rowsText = pageLength === -1 ? 'All' : pageLength;
        $('.purchase-pagination-rows-text').text(rowsText + ' data per row');
    }

    // Pagination button handlers
    $('.purchase-pagination-prev').on('click', function() {
        if (!$(this).prop('disabled')) {
            returnTable.page('previous').draw('page');
        }
    });

    $('.purchase-pagination-next').on('click', function() {
        if (!$(this).prop('disabled')) {
            returnTable.page('next').draw('page');
        }
    });

    // Rows per page dropdown
    $('.purchase-pagination-rows').on('click', function(e) {
        e.stopPropagation();
        var $dropdown = $('<div>').addClass('purchase-pagination-rows-dropdown');
        var options = [10, 25, 50, -1];
        var labels = ['10', '25', '50', 'All'];
        
        var currentLength = returnTable.page.len();
        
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
            returnTable.page.len(value).draw();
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

            $( dt_selector.column( 6 ).footer() ).html(dt_selector.cells( rows, 6, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
        else {
            $( dt_selector.column( 6 ).footer() ).html(dt_selector.cells( rows, 6, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

    function returnDetails(returns){
        // Create info cards for the grid
        var infoCards = '';

        // Basic Info Cards
        infoCards += '<div class="return-details-info-card">';
        infoCards += '<h4 class="return-details-info-card-title">{{__("db.Date")}}</h4>';
        infoCards += '<p class="return-details-info-card-content">' + returns[0] + '</p>';
        infoCards += '</div>';

        infoCards += '<div class="return-details-info-card">';
        infoCards += '<h4 class="return-details-info-card-title">{{__("db.Reference")}}</h4>';
        infoCards += '<p class="return-details-info-card-content">' + returns[1] + '</p>';
        infoCards += '</div>';

        infoCards += '<div class="return-details-info-card">';
        infoCards += '<h4 class="return-details-info-card-title">{{__("db.Purchase Reference")}}</h4>';
        infoCards += '<p class="return-details-info-card-content">' + returns[22] + '</p>';
        infoCards += '</div>';

        infoCards += '<div class="return-details-info-card">';
        infoCards += '<h4 class="return-details-info-card-title">{{__("db.Currency")}}</h4>';
        infoCards += '<p class="return-details-info-card-content">' + returns[24] + '</p>';
        infoCards += '</div>';

        if(returns[25]) {
            infoCards += '<div class="return-details-info-card">';
            infoCards += '<h4 class="return-details-info-card-title">{{__("db.Exchange Rate")}}</h4>';
            infoCards += '<p class="return-details-info-card-content">' + returns[25] + '</p>';
            infoCards += '</div>';
        }

        // Warehouse Info Card
        infoCards += '<div class="return-details-info-card">';
        infoCards += '<h4 class="return-details-info-card-title">{{__("db.Warehouse")}}</h4>';
        infoCards += '<p class="return-details-info-card-content">' + returns[5] + '<br>' + returns[6] + '<br>' + returns[7] + '<br>' + returns[8] + '<br>' + returns[9] + ', ' + returns[10] + '</p>';
        infoCards += '</div>';

        // Supplier Info Card
        infoCards += '<div class="return-details-info-card">';
        infoCards += '<h4 class="return-details-info-card-title">{{__("db.Supplier")}}</h4>';
        infoCards += '<p class="return-details-info-card-content">' + returns[2] + '<br>' + returns[3] + '<br>' + returns[4] + '</p>';
        infoCards += '</div>';

        // Document Link Card (if exists)
        if(returns[23]) {
            infoCards += '<div class="return-details-info-card">';
            infoCards += '<h4 class="return-details-info-card-title">{{__("db.Attach Document")}}</h4>';
            infoCards += '<p class="return-details-info-card-content"><a href="documents/purchase_return/'+returns[23]+'" target="_blank">Download Document</a></p>';
            infoCards += '</div>';
        }

        // Clear and populate products table
        $(".return-details-products-body").empty();

        $.get('return-purchase/product_return/' + returns[11], function(data){
            var name_code = data[0];
            var qty = data[1];
            var unit_code = data[2];
            var tax = data[3];
            var tax_rate = data[4];
            var discount = data[5];
            var subtotal = data[6];
            var batch_no = data[7];

            $.each(name_code, function(index){
                var newRow = $("<tr>");
                var cols = '';
                cols += '<td><strong>' + (index+1) + '</strong></td>';
                cols += '<td>' + name_code[index] + '</td>';
                cols += '<td>' + (batch_no[index] || '—') + '</td>';
                cols += '<td>' + qty[index] + ' ' + unit_code[index] + '</td>';
                cols += '<td>' + (subtotal[index] / qty[index]).toFixed({{$general_setting->decimal}}) + '</td>';
                cols += '<td>' + tax[index] + ' (' + tax_rate[index] + '%)</td>';
                cols += '<td>' + discount[index] + '</td>';
                cols += '<td>' + subtotal[index] + '</td>';
                newRow.append(cols);
                $(".return-details-products-body").append(newRow);
            });
        });

        // Create footer summary
        var footerHtml = '';

        footerHtml += '<div class="return-details-footer-row">';
        footerHtml += '<span class="return-details-footer-label">{{__("db.Total")}}</span>';
        footerHtml += '<span class="return-details-footer-value">' + returns[14] + '</span>';
        footerHtml += '</div>';

        footerHtml += '<div class="return-details-footer-row">';
        footerHtml += '<span class="return-details-footer-label">{{__("db.Order Tax")}}</span>';
        footerHtml += '<span class="return-details-footer-value">' + returns[15] + ' (' + returns[16] + '%)</span>';
        footerHtml += '</div>';

        footerHtml += '<div class="return-details-footer-row">';
        footerHtml += '<span class="return-details-footer-label">{{__("db.Grand Total")}}</span>';
        footerHtml += '<span class="return-details-footer-value">' + returns[17] + '</span>';
        footerHtml += '</div>';

        if(returns[18]) {
            footerHtml += '<div class="return-details-footer-row" style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--Greyscale-200, #D1D5DB); flex-direction: column; align-items: flex-start;">';
            footerHtml += '<span class="return-details-footer-label" style="margin-bottom: 8px;">{{__("db.Return Note")}}</span>';
            footerHtml += '<span class="return-details-footer-value" style="font-weight: 400;">' + returns[18] + '</span>';
            footerHtml += '</div>';
        }

        if(returns[19]) {
            footerHtml += '<div class="return-details-footer-row" style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--Greyscale-200, #D1D5DB); flex-direction: column; align-items: flex-start;">';
            footerHtml += '<span class="return-details-footer-label" style="margin-bottom: 8px;">{{__("db.Staff Note")}}</span>';
            footerHtml += '<span class="return-details-footer-value" style="font-weight: 400;">' + returns[19] + '</span>';
            footerHtml += '</div>';
        }

        footerHtml += '<div class="return-details-footer-row" style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--Greyscale-200, #D1D5DB); flex-direction: column; align-items: flex-start;">';
        footerHtml += '<span class="return-details-footer-label" style="margin-bottom: 8px;">{{__("db.Created By")}}</span>';
        footerHtml += '<span class="return-details-footer-value" style="font-weight: 400;">' + returns[20] + '<br>' + returns[21] + '</span>';
        footerHtml += '</div>';

        // Populate modal content
        $('#return-content').html(infoCards);
        $('#return-footer').html(footerHtml);

        // Show modal
        $('#return-details-modal').show();
    }

    if(all_permission.indexOf("returns-delete") == -1)
        $('.buttons-delete').addClass('d-none');

    // ==================== EDIT PURCHASE RETURN MODAL FUNCTIONALITY ====================

    // Function to close edit modal
    function closeEditReturnModal() {
        var $modal = $('#edit-purchase-return');
        $modal.removeClass('show');
        $('body').removeClass('modal-open');
    }

    // Check if modal exists on page load
    $(document).ready(function() {
        if ($('#edit-purchase-return').length === 0) {
            console.error('Edit modal not found in DOM');
        } else {
            console.log('Edit modal found in DOM');
        }
    });

    // Edit button click handler
    $(document).on('click', '.edit-return-btn', function(e) {
        console.log('Edit button clicked');
        e.preventDefault();
        e.stopPropagation();

        var returnId = $(this).data('return-id');
        console.log('Return ID:', returnId);
        
        if (!returnId) {
            console.error('Return ID not found');
            alert('Error: Return ID not found');
            return;
        }

        console.log('Loading edit data for return ID:', returnId);

        // Show loading overlay
        var $modal = $('#edit-purchase-return');
        $modal.addClass('show');
        $('body').addClass('modal-open');
        
        // Add loading overlay
        if ($('.edit-return-loading-overlay').length === 0) {
            $('.edit-return-modal-body').prepend('<div class="edit-return-loading-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.9); display: flex; align-items: center; justify-content: center; z-index: 1000;"><div style="text-align: center;"><p>Loading...</p></div></div>');
        } else {
            $('.edit-return-loading-overlay').show();
        }

        // Build URL - try relative first
        var editUrl = 'return-purchase/get-edit-data/' + returnId;
        console.log('AJAX URL:', editUrl);

        // Load edit data via AJAX
        $.ajax({
            url: editUrl,
            method: 'GET',
            dataType: 'json',
            timeout: 30000, // 30 second timeout
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log('Edit data loaded successfully', response);
                console.log('Response type:', typeof response);
                console.log('Response keys:', Object.keys(response || {}));
                
                // Check if response is valid
                if (!response) {
                    console.error('Empty response received');
                    $('.edit-return-loading-overlay').hide();
                    alert('Error: Empty response received from server');
                    closeEditReturnModal();
                    return;
                }
                
                // Hide loading overlay
                $('.edit-return-loading-overlay').hide();
                // Populate the modal with edit data
                try {
                    populateEditModal(response);
                } catch (e) {
                    console.error('Error in populateEditModal:', e);
                    alert('Error populating form: ' + e.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading edit data:', xhr, status, error);
                console.error('Response:', xhr.responseText);
                console.error('Status Code:', xhr.status);
                console.error('Full XHR object:', xhr);
                $('.edit-return-loading-overlay').hide();
                closeEditReturnModal();
                var errorMsg = 'Error loading edit data';
                if (status === 'timeout') {
                    errorMsg = 'Request timed out. Please try again.';
                } else if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMsg = xhr.responseJSON.error;
                } else if (xhr.status === 404) {
                    errorMsg = 'Return not found. URL: ' + editUrl;
                } else if (xhr.status === 403) {
                    errorMsg = 'You do not have permission to edit this return';
                } else if (xhr.status === 500) {
                    errorMsg = 'Server error. Please check the console for details.';
                } else if (xhr.status === 0) {
                    errorMsg = 'Network error. Please check your connection and the URL: ' + editUrl;
                }
                alert(errorMsg + '\n\nStatus: ' + xhr.status + '\nError: ' + error + '\n\nCheck browser console for more details.');
            }
        });
    });

    // Function to populate edit modal with data
    function populateEditModal(data) {
        try {
            console.log('Populating modal with data:', data);
            
            if (!data || !data.lims_return_data) {
                throw new Error('Invalid data structure received');
            }

            // Clear existing data
            $('.edit-return-products-body').empty();

            // Populate basic fields
            $('#edit-return-id').val(data.lims_return_data.id);
            $('#edit-return-reference').text(data.lims_return_data.reference_no || 'N/A');

        // Populate select options
        populateWarehouseSelect(data.lims_warehouse_list, data.lims_return_data.warehouse_id);
        populateSupplierSelect(data.lims_supplier_list, data.lims_return_data.supplier_id);
        populateAccountSelect(data.lims_account_list, data.lims_return_data.account_id);
        populateTaxSelect(data.lims_tax_list, data.lims_return_data.order_tax_rate);

        // Populate hidden fields
        $('#edit-total-qty').val(data.lims_return_data.total_qty);
        $('#edit-total-discount').val(data.lims_return_data.total_discount);
        $('#edit-total-tax').val(data.lims_return_data.total_tax);
        $('#edit-total-cost').val(data.lims_return_data.total_cost);
        $('#edit-item').val(data.lims_return_data.item);
        $('#edit-order-tax').val(data.lims_return_data.order_tax);
        $('#edit-grand-total').val(data.lims_return_data.grand_total);

        // Populate text areas
        $('#edit-return-note').val(data.lims_return_data.return_note);
        $('#edit-staff-note').val(data.lims_return_data.staff_note);

        // Populate products table
        if (data.lims_product_return_data && data.lims_product_return_data.length > 0) {
            populateEditProductsTable(data.lims_product_return_data);
        }

        // Initialize selectpickers
        $('.edit-return-select').selectpicker('refresh');
        
        console.log('Modal populated successfully');
        } catch (error) {
            console.error('Error populating modal:', error);
            closeEditReturnModal();
            alert('Error populating edit form: ' + error.message);
        }
    }

    // Helper functions to populate select options
    function populateWarehouseSelect(warehouses, selectedId) {
        var $select = $('#edit-warehouse-id');
        $select.empty();
        warehouses.forEach(function(warehouse) {
            var selected = warehouse.id == selectedId ? ' selected' : '';
            $select.append('<option value="' + warehouse.id + '"' + selected + '>' + warehouse.name + '</option>');
        });
    }

    function populateSupplierSelect(suppliers, selectedId) {
        var $select = $('#edit-supplier-id');
        $select.empty();
        $select.append('<option value="">Select supplier...</option>');
        suppliers.forEach(function(supplier) {
            var selected = supplier.id == selectedId ? ' selected' : '';
            $select.append('<option value="' + supplier.id + '"' + selected + '>' + supplier.name + ' (' + supplier.company_name + ')</option>');
        });
    }

    function populateAccountSelect(accounts, selectedId) {
        var $select = $('#edit-account-id');
        $select.empty();
        accounts.forEach(function(account) {
            var selected = account.id == selectedId ? ' selected' : '';
            $select.append('<option value="' + account.id + '"' + selected + '>' + account.name + '</option>');
        });
    }

    function populateTaxSelect(taxes, selectedRate) {
        var $select = $('#edit-order-tax-rate');
        $select.empty();
        $select.append('<option value="0">No Tax</option>');
        taxes.forEach(function(tax) {
            var selected = tax.rate == selectedRate ? ' selected' : '';
            $select.append('<option value="' + tax.rate + '"' + selected + '>' + tax.name + '</option>');
        });
    }

    // Function to populate products table
    function populateEditProductsTable(products) {
        var $tbody = $('.edit-return-products-body');
        $tbody.empty();

        products.forEach(function(product, index) {
            var rowHtml = '<tr>' +
                '<td><input type="hidden" name="product_id[]" value="' + product.product_id + '">' + (index + 1) + '</td>' +
                '<td><input type="hidden" name="product_code[]" value="' + product.product_code + '">' + product.product_name + '</td>' +
                '<td><input type="hidden" name="batch_no[]" value="' + (product.batch_no || '') + '">' + (product.batch_no || '—') + '</td>' +
                '<td><input type="number" name="qty[]" class="form-control edit-qty" value="' + product.qty + '" min="0" step="0.01"></td>' +
                '<td><input type="number" name="net_unit_cost[]" class="form-control edit-net-cost" value="' + product.net_unit_cost + '" min="0" step="0.01"></td>' +
                '<td><input type="number" name="discount[]" class="form-control edit-discount" value="' + product.discount + '" min="0" step="0.01"></td>' +
                '<td>' +
                    '<select name="tax_rate[]" class="form-control edit-tax-rate">' +
                        '<option value="0">No Tax</option>' +
                        // Tax options will be populated by JavaScript
                    '</select>' +
                    '<input type="hidden" name="tax_name[]" value="' + product.tax_name + '">' +
                    '<input type="hidden" name="tax_method[]" value="' + product.tax_method + '">' +
                '</td>' +
                '<td class="edit-subtotal">' + product.subtotal + '</td>' +
                '<td><button type="button" class="btn btn-danger btn-sm remove-product"><i class="fa fa-trash"></i></button></td>' +
            '</tr>';

            $tbody.append(rowHtml);
        });
    }

    // Edit modal close handlers
    $(document).on('click', '#edit-purchase-return', function(e) {
        if ($(e.target).is('#edit-purchase-return')) {
            closeEditReturnModal();
        }
    });

    $(document).on('click', '.edit-return-modal-close, .edit-return-cancel-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        closeEditReturnModal();
        return false;
    });

    // Prevent modal close when clicking inside modal content
    $(document).on('click', '.edit-return-modal-content', function(e) {
        if (!$(e.target).closest('.edit-return-modal-close, .edit-return-cancel-btn').length) {
            e.stopPropagation();
        }
    });

    // Edit form submission
    $(document).on('submit', '#edit-return-form', function(e) {
        e.preventDefault();

        var formData = new FormData(this);

        // Disable submit button
        $('.edit-return-submit-btn').prop('disabled', true).text('Updating...');

        $.ajax({
            url: 'return-purchase/' + $('#edit-return-id').val(),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-HTTP-Method-Override': 'PUT'
            },
            success: function(response) {
                // Close modal
                closeEditReturnModal();
                // Reload the DataTable
                returnTable.ajax.reload();
                // Show success message
                alert('Purchase return updated successfully!');
            },
            error: function(xhr, status, error) {
                alert('Error updating purchase return: ' + error);
            },
            complete: function() {
                // Re-enable submit button
                $('.edit-return-submit-btn').prop('disabled', false).text('Update');
            }
        });
    });

    // Product search functionality for edit modal
    var edit_lims_product_array = [];
    var edit_product_code = [];
    var edit_product_name = [];
    var edit_product_qty = [];
    var edit_product_type = [];

    $(document).on('change', '#edit-warehouse-id', function() {
        var warehouse_id = $(this).val();
        if (warehouse_id) {
            $.get('../getproduct/' + warehouse_id, function(data) {
                edit_product_code = data[0];
                edit_product_name = data[1];
                edit_product_qty = data[2];
                edit_product_type = data[3];
                edit_lims_product_array = [];
                $.each(edit_product_code, function(index) {
                    edit_lims_product_array.push(edit_product_code[index] + ' (' + edit_product_name[index] + ')');
                });
            });
        }
    });

    // Product search input autocomplete
    $(document).on('input', '#edit-lims-productcodeSearch', function() {
        var term = $(this).val();
        if (term.length >= 2) {
            $(this).autocomplete({
                source: edit_lims_product_array,
                select: function(event, ui) {
                    var index = edit_lims_product_array.indexOf(ui.item.value);
                    addProductToEditTable(index);
                    $(this).val('');
                    return false;
                }
            });
        }
    });

    // Function to add product to edit table
    function addProductToEditTable(index) {
        var product_code = edit_product_code[index];
        var product_name = edit_product_name[index];
        var product_qty = edit_product_qty[index];
        var product_type = edit_product_type[index];

        // Check if product already exists in table
        var exists = false;
        $('.edit-return-products-body input[name="product_code[]"]').each(function() {
            if ($(this).val() === product_code) {
                exists = true;
                return false;
            }
        });

        if (exists) {
            alert('Product already added to the table!');
            return;
        }

        var rowCount = $('.edit-return-products-body tr').length;
        var rowHtml = '<tr>' +
            '<td><input type="hidden" name="product_id[]" value="' + index + '">' + (rowCount + 1) + '</td>' +
            '<td><input type="hidden" name="product_code[]" value="' + product_code + '">' + product_name + '</td>' +
            '<td><input type="text" name="batch_no[]" class="form-control" placeholder="Batch No"></td>' +
            '<td><input type="number" name="qty[]" class="form-control edit-qty" value="1" min="1" step="0.01"></td>' +
            '<td><input type="number" name="net_unit_cost[]" class="form-control edit-net-cost" value="0" min="0" step="0.01"></td>' +
            '<td><input type="number" name="discount[]" class="form-control edit-discount" value="0" min="0" step="0.01"></td>' +
            '<td>' +
                '<select name="tax_rate[]" class="form-control edit-tax-rate">' +
                    '<option value="0">No Tax</option>' +
                '</select>' +
            '</td>' +
            '<td class="edit-subtotal">0.00</td>' +
            '<td><button type="button" class="btn btn-danger btn-sm remove-product"><i class="fa fa-trash"></i></button></td>' +
        '</tr>';

        $('.edit-return-products-body').append(rowHtml);
        calculateEditTotal();
    }

    // Remove product from edit table
    $(document).on('click', '.remove-product', function() {
        $(this).closest('tr').remove();
        recalculateEditRowNumbers();
        calculateEditTotal();
    });

    // Recalculate row numbers after removing a product
    function recalculateEditRowNumbers() {
        $('.edit-return-products-body tr').each(function(index) {
            $(this).find('td:first').html((index + 1) + '<input type="hidden" name="product_id[]" value="' + $(this).find('input[name="product_id[]"]').val() + '">');
        });
    }

    // Calculate totals when inputs change
    $(document).on('input', '.edit-qty, .edit-net-cost, .edit-discount, .edit-tax-rate', function() {
        calculateEditRowTotal($(this).closest('tr'));
        calculateEditTotal();
    });

    // Calculate row total
    function calculateEditRowTotal($row) {
        var qty = parseFloat($row.find('.edit-qty').val()) || 0;
        var cost = parseFloat($row.find('.edit-net-cost').val()) || 0;
        var discount = parseFloat($row.find('.edit-discount').val()) || 0;
        var taxRate = parseFloat($row.find('.edit-tax-rate').val()) || 0;

        var subtotal = (qty * cost) - discount;
        var taxAmount = subtotal * (taxRate / 100);
        var total = subtotal + taxAmount;

        $row.find('.edit-subtotal').text(total.toFixed(2));
    }

    // Calculate overall total
    function calculateEditTotal() {
        var totalQty = 0;
        var totalDiscount = 0;
        var totalTax = 0;
        var totalCost = 0;
        var itemCount = $('.edit-return-products-body tr').length;

        $('.edit-return-products-body tr').each(function() {
            var qty = parseFloat($(this).find('.edit-qty').val()) || 0;
            var cost = parseFloat($(this).find('.edit-net-cost').val()) || 0;
            var discount = parseFloat($(this).find('.edit-discount').val()) || 0;

            totalQty += qty;
            totalDiscount += discount;
            totalCost += (qty * cost) - discount;
        });

        var orderTaxRate = parseFloat($('#edit-order-tax-rate').val()) || 0;
        var orderTaxAmount = totalCost * (orderTaxRate / 100);
        var grandTotal = totalCost + orderTaxAmount;

        $('#edit-total-qty').val(totalQty);
        $('#edit-total-discount').val(totalDiscount.toFixed(2));
        $('#edit-total-tax').val(orderTaxAmount.toFixed(2));
        $('#edit-total-cost').val(totalCost.toFixed(2));
        $('#edit-item').val(itemCount);
        $('#edit-order-tax').val(orderTaxAmount.toFixed(2));
        $('#edit-grand-total').val(grandTotal.toFixed(2));
    }

    // Order tax change handler
    $(document).on('change', '#edit-order-tax-rate', function() {
        calculateEditTotal();
    });

</script>
<script type="text/javascript" src="https://js.stripe.com/v3/"></script>
@endpush

@push('css')
<style>
    /* Purchase Page Header - Reuse from purchase list */
    .purchase-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
        margin-bottom: 20px;
    }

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

    .purchase-header-buttons {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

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

    .purchase-nav-container {
        display: flex;
        padding: 0 20px 16px 20px;
        justify-content: flex-end;
        align-items: center;
        align-self: stretch;
    }

    .purchase-nav-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .purchase-nav-dropdown {
        position: relative;
    }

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

    .purchase-nav-search:focus-within {
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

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

    .purchase-filter-section {
        display: flex;
        padding: 12px;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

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

    .purchase-filter-date-display {
        display: flex;
        align-items: center;
        position: relative;
        width: 100%;
    }

    .purchase-filter-daterangepicker {
        flex: 1;
        height: 40px;
        padding: 8px 40px 8px 12px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .purchase-filter-date-icon {
        position: absolute;
        right: 12px;
        display: flex;
        width: 20px;
        height: 20px;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }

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
    }

    .purchase-filter-location-badge {
        display: flex;
        padding: 4px 8px;
        align-items: center;
        gap: 8px;
        border-radius: 6px;
        border: 1px solid var(--Greyscale-50, #F3F4F6);
        background: var(--Greyscale-0, #FFF);
    }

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
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        width: 100%;
    }

    .purchase-filter-submit-btn:hover {
        background: #1e5fd8;
    }

    .purchase-content-section {
        padding: 0 20px 20px 20px;
    }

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

    .purchase-pagination-container {
        display: flex;
        padding: 16px 0;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        position: relative;
    }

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
        font-weight: 500;
    }

    .purchase-pagination-middle {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    .purchase-pagination-btn {
        display: flex;
        width: 32px;
        height: 32px;
        justify-content: center;
        align-items: center;
        border-radius: 6px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        cursor: pointer;
        transition: all 0.2s ease;
        color: var(--Greyscale-900, #030712);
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
        border-radius: 6px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .purchase-pagination-rows:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .purchase-pagination-rows-text {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
    }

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

    .dataTables_wrapper .dataTables_paginate,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dt-buttons,
    .dataTables_wrapper .dataTables_filter {
        display: none !important;
    }

    /* ==================== MOBILE CARDS STYLES ==================== */
    
    /* Mobile Cards Container */
    .purchase-return-cards-mobile {
        display: none;
        width: 100%;
        padding: 0;
        margin-top: 16px;
    }

    /* Mobile Card Item */
    .purchase-return-card-mobile {
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        border-left: none;
        border-right: none;
        border-radius: 0;
        margin-bottom: 0px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .purchase-return-card-mobile:first-child {
        border-top: 1px solid #e5e7eb;
    }

    /* Card Header */
    .purchase-return-card-header {
        display: flex;
        align-items: center;
        padding: 16px;
        cursor: pointer;
        background: #fff;
        transition: background 0.2s ease;
        gap: 12px;
    }

    .purchase-return-card-header:hover {
        background: #f9fafb;
    }

    .purchase-return-card-header.expanded {
        background: #f3f4f6;
        border-bottom: 1px solid #e5e7eb;
    }

    /* Card Icon */
    .purchase-return-card-icon {
        display: flex;
        width: 40px;
        height: 40px;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
        background: #EFF6FF;
        flex-shrink: 0;
    }

    .purchase-return-card-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Card Title */
    .purchase-return-card-title {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }

    .purchase-return-card-ref {
        color: #030712;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.4;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .purchase-return-card-date {
        color: #6B7280;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 400;
        line-height: 1.4;
    }

    /* Card Expand Icon */
    .purchase-return-card-expand-icon {
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .purchase-return-card-header.expanded .purchase-return-card-expand-icon {
        transform: rotate(180deg);
    }

    /* Card Body */
    .purchase-return-card-body {
        display: none;
        padding: 16px;
        background: #fafafa;
        border-top: none;
    }

    .purchase-return-card-mobile.expanded .purchase-return-card-body {
        display: block;
    }

    /* Card Details */
    .purchase-return-card-details {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 16px;
    }

    .purchase-return-card-detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .purchase-return-card-label {
        color: #6B7280;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 400;
    }

    .purchase-return-card-value {
        color: #030712;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 500;
        text-align: right;
    }

    .purchase-return-card-total {
        color: #059669;
        font-weight: 600;
        font-size: 14px;
    }

    /* Card Actions */
    .purchase-return-card-actions {
        display: flex;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px solid #e5e7eb;
    }

    .purchase-return-card-action-btn {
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

    .purchase-return-card-action-btn:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }

    .purchase-return-card-action-view {
        background: #2D71F8;
        border-color: #2D71F8;
        color: #fff;
    }

    .purchase-return-card-action-view:hover {
        background: #1e5fd8;
        border-color: #1e5fd8;
        color: #fff;
    }

    /* Mobile Responsive Styles */
    @media (max-width: 767px) {
        /* Show mobile cards, hide table */
        .purchase-return-cards-mobile {
            display: block;
        }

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
        }

        .purchase-add-btn,
        .purchase-import-btn {
            width: 100%;
        }

        .purchase-nav-container {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            padding: 0 16px 16px 16px;
        }

        .purchase-nav-right {
            flex-direction: column;
            width: 100%;
            gap: 8px;
        }

        .purchase-nav-search {
            width: 100%;
            order: 1;
        }

        .purchase-nav-dropdown {
            width: 100%;
        }

        .purchase-nav-dropdown-btn {
            width: 100%;
            justify-content: center;
        }

        .purchase-filter-container {
            order: 2;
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
            padding: 0 16px 16px 16px;
        }
    }

    /* ==================== RETURN DETAILS MODAL STYLES ==================== */

    /* Modal Overlay */
    .return-details-modal-overlay {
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
    .return-details-modal-container {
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
    .return-details-modal-content {
        background: var(--Greyscale-0, #FFF);
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(149, 157, 165, 0.25);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        max-height: 90vh;
    }

    /* Modal Header */
    .return-details-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 24px 32px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .return-details-modal-header-content {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .return-details-modal-icon {
        display: flex;
        width: 48px;
        height: 48px;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: var(--Primary-50, #EFF5FF);
        flex-shrink: 0;
    }

    .return-details-modal-title-section {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .return-details-modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 20px;
        font-weight: 600;
        line-height: 120%;
        letter-spacing: -0.4px;
        margin: 0;
    }

    .return-details-modal-subtitle {
        color: var(--Greyscale-600, #4B5563);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: -0.14px;
        margin: 0;
    }

    .return-details-modal-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .return-details-print-btn {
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

    .return-details-print-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-300, #9CA3AF);
        color: var(--Greyscale-900, #030712);
    }

    .return-details-close-btn {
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

    .return-details-close-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-300, #9CA3AF);
        color: var(--Greyscale-700, #374151);
    }

    /* Modal Body */
    .return-details-modal-body {
        padding: 32px;
        overflow-y: auto;
        flex: 1;
    }

    /* Info Grid */
    .return-details-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }

    /* Info Card */
    .return-details-info-card {
        background: var(--Greyscale-50, #F3F4F6);
        border-radius: 12px;
        padding: 20px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .return-details-info-card-title {
        color: var(--Greyscale-600, #4B5563);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin: 0 0 12px 0;
    }

    .return-details-info-card-content {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.16px;
        margin: 0;
    }

    /* Products Section */
    .return-details-products-section {
        margin-bottom: 32px;
    }

    .return-details-section-header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
    }

    .return-details-section-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-weight: 600;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    .return-details-section-divider {
        flex: 1;
        height: 1px;
        background: var(--Greyscale-200, #D1D5DB);
    }

    /* Products Table Container */
    .return-details-products-table-container {
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        overflow: hidden;
        background: var(--Greyscale-0, #FFF);
    }

    .return-details-products-table {
        width: 100%;
        border-collapse: collapse;
    }

    .return-details-table-header {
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

    .return-details-products-table tbody td {
        padding: 16px 20px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: -0.14px;
    }

    .return-details-products-table tbody tr:last-child td {
        border-bottom: none;
    }

    .return-details-products-table tbody tr:hover td {
        background: var(--Greyscale-25, #FCFCFD);
    }

    /* Footer Summary */
    .return-details-footer {
        background: var(--Greyscale-50, #F3F4F6);
        border-radius: 12px;
        padding: 24px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .return-details-footer-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .return-details-footer-row:last-child {
        margin-bottom: 0;
        padding-top: 12px;
        border-top: 1px solid var(--Greyscale-200, #D1D5DB);
    }

    .return-details-footer-label {
        color: var(--Greyscale-600, #4B5563);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.14px;
    }

    .return-details-footer-value {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.14px;
    }

    .return-details-footer-row:last-child .return-details-footer-label,
    .return-details-footer-row:last-child .return-details-footer-value {
        font-weight: 600;
        font-size: 16px;
    }

    /* Mobile Responsive for Return Details Modal */
    @media (max-width: 767px) {
        .return-details-modal-overlay {
            padding: 0;
            align-items: flex-end;
        }

        .return-details-modal-container {
            max-width: 100%;
            max-height: 100vh;
        }

        .return-details-modal-content {
            border-radius: 16px 16px 0 0;
            max-height: 100vh;
        }

        .return-details-modal-header {
            padding: 20px 24px;
        }

        .return-details-modal-body {
            padding: 24px 20px;
        }

        .return-details-info-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .return-details-modal-actions {
            gap: 8px;
        }

        .return-details-print-btn {
            display: none;
        }

        .return-details-section-header {
            gap: 12px;
        }

        .return-details-section-title {
            font-size: 16px;
        }

        .return-details-products-table-container {
            overflow-x: auto;
        }

        .return-details-products-table {
            min-width: 800px;
        }

        .return-details-table-header,
        .return-details-products-table tbody td {
            padding: 12px 16px;
            font-size: 13px;
        }

        .return-details-footer {
            padding: 20px;
        }
    }

    /* ==================== ADD PURCHASE RETURN MODAL STYLES ==================== */

    /* Modal Overlay - Centered */
    .add-return-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(10, 10, 10, 0.20);
        backdrop-filter: blur(4px);
        z-index: 1050;
        display: none !important;
        align-items: center;
        justify-content: center;
        padding: 20px;
        opacity: 0;
        transition: opacity 0.3s ease-out;
    }

    .add-return-modal-overlay.show {
        display: flex !important;
        opacity: 1;
        transition: opacity 0.3s ease-out;
        animation: fadeIn 0.3s ease-out;
    }

    .add-return-modal-overlay.fade {
        opacity: 0;
        transition: opacity 0.15s linear;
    }

    /* Modal Container - Centered */
    .add-return-modal-container {
        width: 100%;
        max-width: 480px;
        margin: auto;
        animation: slideInScale 0.3s ease-out;
    }

    /* Modal Content */
    .add-return-modal-content {
        background: var(--Greyscale-0, #FFF);
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(149, 157, 165, 0.25);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    /* Modal Header */
    .add-return-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 24px 32px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .add-return-modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 20px;
        font-weight: 600;
        line-height: 120%;
        letter-spacing: -0.4px;
        margin: 0;
    }

    .add-return-modal-close {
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
        padding: 0;
        margin: 0;
    }

    .add-return-modal-close:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-300, #9CA3AF);
        color: var(--Greyscale-700, #374151);
    }

    .add-return-modal-close svg {
        width: 20px;
        height: 20px;
    }

    /* Modal Body */
    .add-return-modal-body {
        padding: 32px;
    }

    .add-return-modal-hint {
        color: var(--Greyscale-600, #4B5563);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 400;
        line-height: 150%;
        margin: 0 0 24px 0;
        font-style: italic;
    }

    /* Form Styles */
    .add-return-form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 24px;
    }

    .add-return-label {
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .add-return-input {
        display: flex;
        height: 44px;
        padding: 8px 12px;
        align-items: center;
        gap: 8px;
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
        transition: all 0.2s ease;
    }

    .add-return-input:focus {
        outline: none;
        border-color: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .add-return-input::placeholder {
        color: var(--Greyscale-400, #6A7282);
    }

    /* Form Actions */
    .add-return-form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 8px;
    }

    .add-return-cancel-btn {
        display: flex;
        height: 44px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-200, #D1D5DB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-700, #374151);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .add-return-cancel-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-300, #9CA3AF);
        color: var(--Greyscale-900, #030712);
    }

    .add-return-submit-btn {
        display: flex;
        height: 44px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        border: none;
        border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
        background: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
        color: var(--Greyscale-0, #FFF);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .add-return-submit-btn:hover:not(:disabled) {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
    }

    .add-return-submit-btn:disabled {
        background: var(--Greyscale-200, #D1D5DB);
        box-shadow: none;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .add-return-submit-btn svg {
        width: 16px;
        height: 16px;
    }

    /* Mobile Responsive for Add Return Modal */
    @media (max-width: 767px) {
        .add-return-modal-overlay {
            padding: 20px;
            align-items: center;
        }

        .add-return-modal-container {
            max-width: 100%;
        }

        .add-return-modal-content {
            border-radius: 16px 16px 0 0;
        }

        .add-return-modal-header {
            padding: 20px 24px;
        }

        .add-return-modal-body {
            padding: 24px 20px;
        }

        .add-return-form-actions {
            flex-direction: column-reverse;
            width: 100%;
        }

        .add-return-cancel-btn,
        .add-return-submit-btn {
            width: 100%;
        }
    }

    /* ==================== ACTION DROPDOWN STYLES ==================== */

    /* Three dots action button */
    .dropdown-toggle {
        border: none !important;
        background: none !important;
        box-shadow: none !important;
        padding: 4px 8px !important;
        color: #6b7280 !important;
        font-size: 16px !important;
        line-height: 1 !important;
        min-width: auto !important;
    }

    .dropdown-toggle:hover, .dropdown-toggle:focus {
        background: rgba(0, 0, 0, 0.05) !important;
        color: #374151 !important;
        box-shadow: none !important;
    }

    .dropdown-toggle .fa-ellipsis-h {
        font-size: 14px;
    }

    /* Remove Bootstrap dropdown caret */
    .dropdown-toggle::after {
        display: none !important;
    }

    /* Dropdown menu styling */
    .dropdown-menu {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 4px 0;
        min-width: 140px;
    }

    .dropdown-menu li {
        margin: 0;
    }

    .dropdown-menu li button,
    .dropdown-menu li a {
        display: block;
        width: 100%;
        padding: 8px 16px;
        border: none;
        background: none;
        color: #374151;
        text-align: left;
        font-size: 14px;
        font-weight: 400;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .dropdown-menu li button:hover,
    .dropdown-menu li a:hover {
        background-color: #f3f4f6;
        color: #374151;
        text-decoration: none;
    }

    .dropdown-menu li button i,
    .dropdown-menu li a i {
        width: 16px;
        margin-right: 8px;
        text-align: center;
    }

    /* ==================== EDIT PURCHASE RETURN MODAL STYLES ==================== */

    /* Modal Overlay - Centered */
    .edit-return-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(10, 10, 10, 0.20);
        backdrop-filter: blur(4px);
        z-index: 1050;
        display: none !important;
        align-items: center;
        justify-content: center;
        padding: 20px;
        opacity: 0;
        transition: opacity 0.3s ease-out;
    }

    .edit-return-modal-overlay.show {
        display: flex !important;
        opacity: 1;
        transition: opacity 0.3s ease-out;
        animation: fadeIn 0.3s ease-out;
    }

    /* Modal Container - Centered */
    .edit-return-modal-container {
        width: 100%;
        max-width: 1200px;
        margin: auto;
        animation: slideInScale 0.3s ease-out;
    }

    /* Modal Content */
    .edit-return-modal-content {
        background: var(--Greyscale-0, #FFF);
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(149, 157, 165, 0.25);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        max-height: 90vh;
    }

    /* Modal Header */
    .edit-return-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 24px 32px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .edit-return-modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 20px;
        font-weight: 600;
        line-height: 120%;
        letter-spacing: -0.4px;
        margin: 0;
    }

    .edit-return-modal-close {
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
        padding: 0;
        margin: 0;
    }

    .edit-return-modal-close:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-300, #9CA3AF);
        color: var(--Greyscale-700, #374151);
    }

    .edit-return-modal-close svg {
        width: 20px;
        height: 20px;
    }

    /* Modal Body */
    .edit-return-modal-body {
        padding: 32px;
        overflow-y: auto;
        flex: 1;
        position: relative;
    }

    .edit-return-modal-hint {
        color: var(--Greyscale-600, #4B5563);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 400;
        line-height: 150%;
        margin: 0 0 24px 0;
        font-style: italic;
    }

    /* Form Styles */
    .edit-return-form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }

    .edit-return-form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .edit-return-form-group-full {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .edit-return-label {
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .edit-return-reference-display {
        color: var(--Greyscale-700, #374151);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-weight: 600;
        line-height: 150%;
        letter-spacing: -0.16px;
        margin: 0;
        padding: 12px;
        background: var(--Greyscale-50, #F3F4F6);
        border-radius: 8px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .edit-return-select {
        display: flex;
        height: 44px;
        padding: 8px 12px;
        align-items: center;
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
        transition: all 0.2s ease;
    }

    .edit-return-select:focus {
        outline: none;
        border-color: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .edit-return-search-box {
        display: flex;
        align-items: center;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        overflow: hidden;
    }

    .edit-return-search-btn {
        display: flex;
        width: 44px;
        height: 44px;
        align-items: center;
        justify-content: center;
        border: none;
        background: var(--Greyscale-50, #F3F4F6);
        color: var(--Greyscale-600, #4B5563);
        cursor: pointer;
        flex-shrink: 0;
    }

    .edit-return-search-input {
        flex: 1;
        border: none;
        outline: none;
        padding: 12px 16px;
        background: transparent;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .edit-return-search-input::placeholder {
        color: var(--Greyscale-400, #6A7282);
    }

    .edit-return-file-input {
        display: flex;
        height: 44px;
        padding: 8px 12px;
        align-items: center;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.14px;
        width: 100%;
    }

    .edit-return-textarea {
        display: flex;
        padding: 12px;
        align-items: flex-start;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.14px;
        resize: vertical;
        min-height: 120px;
        width: 100%;
    }

    .edit-return-textarea:focus {
        outline: none;
        border-color: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .edit-return-tooltip {
        color: var(--Greyscale-400, #6A7282);
        cursor: help;
        margin-left: 4px;
    }

    /* Products Section */
    .edit-return-products-section {
        margin-bottom: 32px;
    }

    .edit-return-section-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-weight: 600;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0 0 20px 0;
    }

    .edit-return-products-table-container {
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        overflow: hidden;
        background: var(--Greyscale-0, #FFF);
    }

    .edit-return-products-table {
        width: 100%;
        border-collapse: collapse;
    }

    .edit-return-table-header {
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

    .edit-return-products-table tbody td {
        padding: 16px 20px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: -0.14px;
    }

    .edit-return-products-table tbody tr:last-child td {
        border-bottom: none;
    }

    .edit-return-products-table tbody tr:hover td {
        background: var(--Greyscale-25, #FCFCFD);
    }

    /* Form Actions */
    .edit-return-form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 32px;
    }

    .edit-return-cancel-btn {
        display: flex;
        height: 44px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-200, #D1D5DB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-700, #374151);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .edit-return-cancel-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-300, #9CA3AF);
        color: var(--Greyscale-900, #030712);
    }

    .edit-return-submit-btn {
        display: flex;
        height: 44px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        border: none;
        border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
        background: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
        color: var(--Greyscale-0, #FFF);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .edit-return-submit-btn:hover:not(:disabled) {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
    }

    .edit-return-submit-btn:disabled {
        background: var(--Greyscale-200, #D1D5DB);
        box-shadow: none;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .edit-return-submit-btn svg {
        width: 16px;
        height: 16px;
    }

    /* Mobile Responsive for Edit Return Modal */
    @media (max-width: 767px) {
        .edit-return-modal-overlay {
            padding: 0;
            align-items: center;
        }

        .edit-return-modal-container {
            max-width: 100%;
        }

        .edit-return-modal-content {
            border-radius: 16px;
            max-height: 100vh;
        }

        .edit-return-modal-header {
            padding: 20px 24px;
        }

        .edit-return-modal-body {
            padding: 24px 20px;
        }

        .edit-return-form-row {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .edit-return-products-table-container {
            overflow-x: auto;
        }

        .edit-return-products-table {
            min-width: 800px;
        }

        .edit-return-table-header,
        .edit-return-products-table tbody td {
            padding: 12px 16px;
            font-size: 13px;
        }

        .edit-return-form-actions {
            flex-direction: column-reverse;
            width: 100%;
        }

        .edit-return-cancel-btn,
        .edit-return-submit-btn {
            width: 100%;
        }
    }
</style>
@endpush
