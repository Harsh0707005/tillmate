@extends('backend.layout.main') @section('content')

<x-error-message key="not_permitted" />

<section style="padding:0;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">MENU</a>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">{{strtoupper(__('db.Product Report'))}}</span>
    </div>

    <div class="container-fluid">
        <!-- Report Page Header Container -->
        <div class="report-page-header">
            <div class="report-page-header-content">
                <h1 class="report-page-title">{{__('db.Product Report')}}</h1>
            </div>
            <div class="report-header-buttons">
            </div>
        </div>

        <!-- Report Navigation Container -->
        <div class="report-nav-container">
            <div class="report-nav-left">
                {!! Form::open(['route' => 'report.product', 'method' => 'get', 'id' => 'report-filter-form']) !!}
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <!-- Date Selector -->
                    <div class="report-nav-date">
                        <span class="report-nav-date-icon" style="display: flex;">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12.6667 2.66666H3.33333C2.59695 2.66666 2 3.26361 2 4V13.3333C2 14.0697 2.59695 14.6667 3.33333 14.6667H12.6667C13.403 14.6667 14 14.0697 14 13.3333V4C14 3.26361 13.403 2.66666 12.6667 2.66666Z" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M10.6667 1.33334V4" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M5.33331 1.33334V4" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2 6.66666H14" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <input type="text" class="daterangepicker-field report-nav-date-input" value="{{$start_date}} To {{$end_date}}" required />
                        <input type="hidden" name="start_date" value="{{$start_date}}" />
                        <input type="hidden" name="end_date" value="{{$end_date}}" />
                    </div>

                    <!-- Warehouse Selector -->
                    <div class="report-nav-warehouse">
                        <span class="report-nav-warehouse-icon" style="display: flex;">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M14 6.5V13.5C14 13.7652 13.8946 14.0196 13.7071 14.2071C13.5196 14.3946 13.2652 14.5 13 14.5H3C2.73478 14.5 2.48043 14.3946 2.29289 14.2071C2.10536 14.0196 2 13.7652 2 13.5V6.5" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M1 6.5L8 1.5L15 6.5" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6 14.5V8.5H10V14.5" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <select name="warehouse_id" class="selectpicker report-nav-warehouse-select" data-live-search="true">
                            <option value="0">{{__('db.All Warehouse')}}</option>
                            @foreach($lims_warehouse_list as $warehouse)
                            <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="report-date-submit-btn">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.6667 7L2.33333 7" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M11.6667 7L8.16667 10.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M11.6667 7L8.16667 3.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>

            <div class="report-nav-right">
                <!-- Search Input -->
                <div class="report-nav-search">
                    <span class="report-nav-search-icon" style="display: flex;">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="report-nav-search-input" placeholder="{{__('db.Search')}} report...">
                </div>

                <!-- Show Row Dropdown -->
                <div class="report-nav-dropdown report-show-row-container">
                    <button class="report-nav-dropdown-btn report-nav-dropdown-btn-show" type="button" id="report-show-row-btn">
                        <span class="report-nav-dropdown-icon" style="display: flex;">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="report-nav-dropdown-text">Show Row</span>
                        <span class="report-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    <!-- Show Row Dropdown Menu -->
                    <div class="report-show-row-dropdown" id="report-show-row-dropdown" style="max-height: 400px; overflow-y: auto;">
                        <div class="report-show-row-option" data-column="all">
                            <span class="report-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                            <span class="report-show-row-text">Show all</span>
                        </div>
                        @php
                            $columns = [
                                'product' => __('db.product'),
                                'category' => __('db.category'),
                                'imei' => __('db.imei_numbers'),
                                'purchased-amount' => __('db.Purchased Amount'),
                                'purchased-qty' => __('db.Purchased qty'),
                                'sold-amount' => __('db.Sold Amount'),
                                'sold-qty' => __('db.Sold qty'),
                                'returned-amount' => 'Returned Amount',
                                'returned-qty' => 'Returned Qty',
                                'purchase-returned-amount' => 'P. Returned Amount',
                                'purchase-returned-qty' => 'P. Returned Qty',
                                'profit' => __('db.profit'),
                                'in-stock' => __('db.In Stock'),
                                'stock-worth' => 'Stock Worth',
                            ];
                        @endphp
                        @foreach($columns as $key => $label)
                        <div class="report-show-row-option" data-column="{{$key}}">
                            <span class="report-show-row-checkmark"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                            <span class="report-show-row-text">{{$label}}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Export Dropdown -->
                <div class="report-nav-dropdown report-export-container">
                    <button class="report-nav-dropdown-btn" type="button" id="report-export-btn">
                        <span class="report-nav-dropdown-icon" style="display: flex;">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="report-nav-dropdown-text">Export/Print List</span>
                        <span class="report-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    <!-- Export Dropdown Menu -->
                    <div class="report-export-dropdown" id="report-export-dropdown">
                        <div class="report-export-option" data-export="pdf">
                            <span class="report-export-icon"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                            <span class="report-export-text">Export as .PDF</span>
                        </div>
                        <div class="report-export-option" data-export="xlsx">
                            <span class="report-export-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4.6687 4.66778V3.33389C4.6687 2.5972 5.2659 2 6.00259 2H12.672C13.4087 2 14.0059 2.5972 14.0059 3.33389V12.6711C14.0059 13.4078 13.4087 14.005 12.672 14.005H6.00259C5.2659 14.005 4.6687 13.4078 4.6687 12.6711V11.3372" stroke="black" stroke-linecap="round" stroke-linejoin="round"/><rect x="2.66772" y="4.66797" width="6.66944" height="6.66944" rx="1.33333" stroke="black" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0058 6.05613H9.33716" stroke="black" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0058 10.0034H9.33716" stroke="black" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.33713 2V14.005" stroke="black" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.04771 9.17024L5.04688 6.83594" stroke="black" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.04688 9.17024L7.04771 6.83594" stroke="black" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                            <span class="report-export-text">Export as .XLSX</span>
                        </div>
                        <div class="report-export-option" data-export="csv">
                            <span class="report-export-icon"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none"><path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/></svg></span>
                            <span class="report-export-text">Export as .CSV</span>
                        </div>
                        <div class="report-export-option" data-export="print">
                            <span class="report-export-icon"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M3.29175 3.95833V1.29167C3.29175 0.923667 3.59041 0.625 3.95841 0.625H9.29175C9.65975 0.625 9.95841 0.923667 9.95841 1.29167V3.95833" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.29167 9.95898H1.95833C1.22167 9.95898 0.625 9.36232 0.625 8.62565V5.29232C0.625 4.55565 1.22167 3.95898 1.95833 3.95898H11.2917C12.0283 3.95898 12.625 4.55565 12.625 5.29232V5.95898" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.29175 5.95833H3.95841" stroke="black" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.95841 12.6257H3.95841C3.59041 12.6257 3.29175 12.335 3.29175 11.9777V7.95898H5.95841" stroke="black" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.4504 12.2755C12.3537 12.2755 12.2757 12.3549 12.2757 12.4509C12.2757 12.5469 12.3544 12.6255 12.4504 12.6255C12.5464 12.6255 12.625 12.5469 12.6244 12.4502C12.625 12.3542 12.547 12.2755 12.4504 12.2755" stroke="black" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.6251 10.291C11.2591 10.321 10.3217 11.2583 10.2917 12.6243" stroke="black" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.95825 12.6257C7.96492 12.0357 8.06492 11.4823 8.24359 10.9763C8.70092 9.68098 9.68025 8.70232 10.9756 8.24432C11.4816 8.06565 12.0349 7.96565 12.6249 7.95898" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                            <span class="report-export-text">Print Report</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Report Content Section -->
        <div class="report-content-section">
            <!-- Mobile Cards View -->
            <div class="report-cards-mobile">
                <!-- Populated by JS -->
            </div>

            <!-- Desktop Table View -->
            <div class="table-responsive">
                <table id="product-report-table" class="table report-list modern-table" style="width: 100%">
                    <thead>
                        <tr>
                            <th class="not-exported"></th>
                            <th>{{__('db.product')}}</th>
                            <th>{{__('db.category')}}</th>
                            <th>{{__('db.imei_numbers')}}</th>
                            <th>{{__('db.Purchased Amount')}}</th>
                            <th>{{__('db.Purchased qty')}}</th>
                            <th>{{__('db.Sold Amount')}}</th>
                            <th>{{__('db.Sold qty')}}</th>
                            <th>Returned Amount</th>
                            <th>Returned Qty</th>
                            <th>P. Returned Amount</th>
                            <th>P. Returned Qty</th>
                            <th>{{__('db.profit')}}</th>
                            <th>{{__('db.In Stock')}}</th>
                            <th>Stock Worth</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Populated by Server-side DataTables -->
                    </tbody>
                    <tfoot class="tfoot active">
                        <th></th>
                        <th></th>
                        <th>{{__('db.Total')}}:</th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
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
            <div class="report-pagination-container">
                <div class="report-pagination-left">
                    <span class="report-pagination-info"></span>
                </div>
                <div class="report-pagination-middle">
                    <!-- Pagination buttons moved here by JS -->
                </div>
                <div class="report-pagination-right">
                    <div class="report-pagination-rows">
                        <span class="report-pagination-rows-text">10 data per row</span>
                        <span class="report-pagination-rows-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('css')
<style>
    :root {
        --primary-color: #2D71F8;
        --text-dark: #030712;
        --text-gray: #6A7282;
        --bg-light: #F3F4F6;
        --border-color: #E5E7EB;
    }

    .report-page-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 0; margin-bottom: 8px; }
    .report-page-title { font-family: 'Public Sans', sans-serif; font-size: 24px; font-weight: 700; color: var(--text-dark); margin: 0; }
    
    .report-nav-container { display: flex; justify-content: space-between; align-items: center; background: #fff; padding: 12px 0; margin-bottom: 20px; flex-wrap: wrap; gap: 16px; }
    .report-nav-left, .report-nav-right { display: flex; align-items: center; gap: 12px; }

    /* Nav Item Styles */
    .report-nav-date, .report-nav-warehouse, .report-nav-search {
        position: relative; display: flex; align-items: center; background: #fff; border: 1px solid var(--border-color); border-radius: 9px; padding: 0 12px; height: 40px; transition: all 0.2s ease; box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    .report-nav-date:focus-within, .report-nav-warehouse:focus-within, .report-nav-search:focus-within { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1); }
    .report-nav-date { min-width: 250px; }
    .report-nav-warehouse { min-width: 280px; padding: 0 8px 0 12px; }
    .report-nav-search { background: #F9FAFB; min-width: 240px; }
    
    .report-nav-date-input, .report-nav-search-input { border: none; background: transparent; font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 500; color: var(--text-dark); width: 100%; outline: none; }
    .report-nav-search-input::placeholder { color: #9CA3AF; font-weight: 400; }
    
    .report-nav-date-icon, .report-nav-warehouse-icon, .report-nav-search-icon { margin-right: 10px; color: var(--text-dark); display: flex; }
    
    .report-date-submit-btn { background: var(--primary-color); border: none; border-radius: 6px; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: background 0.2s; margin-left: 8px; }
    .report-date-submit-btn:hover { background: #1e5fd8; }

    /* Bootstrap Select Overrides in Nav */
    .report-nav-warehouse .bootstrap-select { flex: 1; width: 100% !important; }
    .report-nav-warehouse .bootstrap-select > .dropdown-toggle { border: none !important; background: transparent !important; padding: 0 10px !important; font-family: 'Inter', sans-serif !important; font-size: 13px !important; font-weight: 500 !important; color: var(--text-dark) !important; box-shadow: none !important; outline: none !important; }

    /* Dropdowns */
    .report-nav-dropdown { position: relative; }
    .report-nav-dropdown-btn { display: flex; align-items: center; gap: 8px; background: #fff; border: 1px solid var(--border-color); border-radius: 9px; height: 40px; padding: 0 12px; cursor: pointer; transition: all 0.2s ease; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
    .report-nav-dropdown-btn:hover { background: #F9FAFB; border-color: #D1D5DB; }
    .report-nav-dropdown-text { font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 600; color: var(--text-dark); }
    .report-nav-dropdown-arrow { display: flex; align-items: center; transition: transform 0.2s ease; }
    .report-nav-dropdown.active .report-nav-dropdown-arrow { transform: rotate(180deg); }

    .report-show-row-dropdown, .report-export-dropdown { position: absolute; top: calc(100% + 8px); right: 0; background: #fff; border: 1px solid var(--border-color); border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); min-width: 220px; padding: 8px; z-index: 100; display: none; }
    .report-nav-dropdown.active .report-show-row-dropdown, .report-nav-dropdown.active .report-export-dropdown { display: block; }
    
    .report-show-row-option, .report-export-option { display: flex; align-items: center; padding: 10px 12px; border-radius: 8px; cursor: pointer; transition: background 0.2s; }
    .report-show-row-option:hover, .report-export-option:hover { background: #F3F4F6; }
    .report-show-row-checkmark { display: flex; align-items: center; justify-content: center; width: 20px; height: 20px; border: 1px solid #D1D5DB; border-radius: 4px; margin-right: 12px; background: #fff; }
    .report-show-row-option.selected .report-show-row-checkmark { background: var(--primary-color); border-color: var(--primary-color); }
    .report-show-row-text, .report-export-text { font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 500; color: var(--text-dark); }
    .report-export-icon { display: flex; align-items: center; margin-right: 12px; }

    /* Table */
    .modern-table { border-collapse: separate; border-spacing: 0; width: 100%; }
    .modern-table thead th { background: #F9FAFB; padding: 16px; font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-gray); border-bottom: 1px solid var(--border-color); text-align: left; }
    .modern-table tbody td { padding: 16px; font-family: 'Inter', sans-serif; font-size: 13px; color: var(--text-dark); border-bottom: 1px solid var(--border-color); vertical-align: middle; }
    .modern-table tbody tr:hover { background-color: #F9FAFB; }

    /* Pagination */
    .report-pagination-container { display: flex; justify-content: space-between; align-items: center; padding: 24px 0; margin-top: 20px; border-top: 1px solid var(--border-color); }
    .report-pagination-info { font-family: 'Inter', sans-serif; font-size: 13px; color: var(--text-gray); font-weight: 500; }
    .report-pagination-middle { display: flex; gap: 8px; }
    .report-pagination-btn { display: flex; align-items: center; justify-content: center; width: 32px; height: 32px; border: 1px solid var(--border-color); border-radius: 8px; background: #fff; cursor: pointer; transition: all 0.2s; color: var(--text-dark); }
    .report-pagination-btn:hover:not(:disabled) { border-color: var(--primary-color); color: var(--primary-color); }
    .report-pagination-btn.active { background: var(--primary-color); border-color: var(--primary-color); color: #fff; }
    .report-pagination-rows { display: flex; align-items: center; gap: 8px; background: #fff; border: 1px solid var(--border-color); border-radius: 8px; padding: 0 12px; height: 32px; cursor: pointer; }
    .report-pagination-rows-text { font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 500; color: var(--text-dark); }

    /* Mobile Cards */
    .report-cards-mobile { display: none; flex-direction: column; gap: 12px; margin-bottom: 24px; }
    .report-card-mobile { background: #fff; border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    .report-card-header { display: flex; align-items: center; justify-content: space-between; padding: 16px; cursor: pointer; background: #fff; }
    .report-card-info { display: flex; flex-direction: column; gap: 4px; flex: 1; }
    .report-card-ref { font-size: 14px; font-weight: 600; color: var(--text-dark); }
    .report-card-date { font-size: 12px; color: var(--text-gray); }
    .report-card-amount { font-size: 13px; font-weight: 700; color: var(--primary-color); margin: 0 12px; }
    .report-card-arrow { transition: transform 0.3s ease; }
    .report-card-mobile.active .report-card-arrow { transform: rotate(180deg); }
    .report-card-content { display: none; padding: 0 16px 16px 16px; border-top: 1px solid #F3F4F6; background: #FAFBFC; }
    .report-card-mobile.active .report-card-content { display: block; }
    .report-card-data-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #F3F4F6; }
    .report-card-data-row:last-child { border-bottom: none; }
    .report-card-label { font-size: 12px; font-weight: 600; color: var(--text-gray); }
    .report-card-data { font-size: 12px; font-weight: 500; color: var(--text-dark); text-align: right; word-break: break-all; }

    @media (max-width: 768px) {
        .report-page-header { padding: 12px 0; }
        .report-page-title { font-size: 20px; }
        .report-nav-container { flex-direction: column; align-items: stretch; }
        .report-nav-left, .report-nav-right { width: 100%; flex-direction: column; align-items: stretch; gap: 12px; }
        .report-nav-date, .report-nav-search, .report-nav-dropdown-btn, .report-nav-warehouse { width: 100%; min-width: 0; padding: 10px; margin-bottom: 4px; }
        .report-nav-dropdown { width: 100%; }
        .report-show-row-dropdown, .report-export-dropdown { width: 100%; right: 0; }
        .report-cards-mobile { display: flex; }
        .table-responsive { display: none; }
    }
</style>
@endpush

@push('scripts')
<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function() {
        var warehouse_id = <?php echo json_encode($warehouse_id)?>;
        $('#report-filter-form select[name="warehouse_id"]').val(warehouse_id);
        $('.selectpicker').selectpicker('refresh');

        // Toggle mobile card
        window.toggleReportCard = function(element) {
            $(element).parent().toggleClass('active');
        };

        $(".daterangepicker-field").daterangepicker({
            callback: function(startDate, endDate, period){
                var start_date = startDate.format('YYYY-MM-DD');
                var end_date = endDate.format('YYYY-MM-DD');
                var title = start_date + ' To ' + end_date;
                $(this).val(title);
                $("#report-filter-form input[name=start_date]").val(start_date);
                $("#report-filter-form input[name=end_date]").val(end_date);
            }
        });

        var start_date = $("#report-filter-form input[name=start_date]").val();
        var end_date = $("#report-filter-form input[name=end_date]").val();
        var warehouse_id = $("#report-filter-form select[name=warehouse_id]").val();

        var table = $('#product-report-table').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": {
                url: "product_report_data",
                data: {
                    start_date: start_date,
                    end_date: end_date,
                    warehouse_id: warehouse_id
                },
                dataType: "json",
                type: "post",
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            },
            "columns": [
                {"data": "key"},
                {"data": "name"},
                {"data": "category"},
                {"data": "imei_numbers"},
                {"data": "purchased_amount"},
                {"data": "purchased_qty"},
                {"data": "sold_amount"},
                {"data": "sold_qty"},
                {"data": "returned_amount"},
                {"data": "returned_qty"},
                {"data": "purchase_returned_amount"},
                {"data": "purchase_returned_qty"},
                {"data": "profit"},
                {"data": "in_stock"},
                {"data": "stock_worth"},
            ],
            'createdRow': function(row, data, dataIndex) {
                if (data.imei_numbers != 'N/A') {
                    $('td', row).eq(3).attr('style', 'max-height: 100px; overflow-y: auto; word-break: break-word; white-space: normal; display: block; padding-right: 10px; width: 130px;');
                }
            },
            'language': {
                'lengthMenu': '_MENU_ {{__("db.records per page")}}',
                "info":      'Showing _START_ - _END_ (_TOTAL_)',
                "search":  '{{__("db.Search")}}',
                'paginate': {
                    'previous': '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
                    'next': '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>'
                }
            },
            order: [[1, 'desc']],
            'columnDefs': [
                { "orderable": false, 'targets': [0, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13] },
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
            'select': { style: 'multi', selector: 'td:first-child'},
            'lengthMenu': [[10, 25, 50, 100, 500], [10, 25, 50, 100, 500]],
            dom: 'rt',
            buttons: [
                {
                    extend: 'pdf',
                    text: 'PDF',
                    exportOptions: { columns: ':visible:Not(.not-exported)', rows: ':visible' },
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
                    exportOptions: { columns: ':visible:not(.not-exported)', rows: ':visible' },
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
                        columns: ':visible:not(.not-exported)',
                        rows: ':visible',
                        format: {
                            body: function(data, row, column, node) {
                                if (column === 0 || column === 2) {
                                    data = String(data).split("<br/>").join("\n");
                                }
                                return data ?? "";
                            }
                        }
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
                    exportOptions: { columns: ':visible:not(.not-exported)', rows: ':visible' },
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
                updatePagination(api);
                populateMobileCards(api);
            }
        });

        // Custom UI Handlers
        $('.report-nav-search-input').on('keyup', function() { table.search(this.value).draw(); });

        $('#report-show-row-btn, #report-export-btn').on('click', function(e) {
            e.stopPropagation();
            $('.report-nav-dropdown').not($(this).parent()).removeClass('active');
            $(this).parent().toggleClass('active');
        });

        $(document).on('click', function() { $('.report-nav-dropdown').removeClass('active'); });

        $('.report-show-row-option').on('click', function(e) {
            e.stopPropagation();
            var column = $(this).data('column');
            var $this = $(this);
            
            if (column === 'all') {
                table.columns(':gt(0)').visible(true);
                $('.report-show-row-option').addClass('selected');
            } else {
                var colIdx;
                switch(column) {
                    case 'product': colIdx = 1; break;
                    case 'category': colIdx = 2; break;
                    case 'imei': colIdx = 3; break;
                    case 'purchased-amount': colIdx = 4; break;
                    case 'purchased-qty': colIdx = 5; break;
                    case 'sold-amount': colIdx = 6; break;
                    case 'sold-qty': colIdx = 7; break;
                    case 'returned-amount': colIdx = 8; break;
                    case 'returned-qty': colIdx = 9; break;
                    case 'purchase-returned-amount': colIdx = 10; break;
                    case 'purchase-returned-qty': colIdx = 11; break;
                    case 'profit': colIdx = 12; break;
                    case 'in-stock': colIdx = 13; break;
                    case 'stock-worth': colIdx = 14; break;
                }
                var visible = table.column(colIdx).visible();
                table.column(colIdx).visible(!visible);
                $this.toggleClass('selected');
                updateShowAllState();
            }
        });

        function updateShowAllState() {
            var total = $('.report-show-row-option[data-column!="all"]').length;
            var selected = $('.report-show-row-option[data-column!="all"].selected').length;
            $('.report-show-row-option[data-column="all"]').toggleClass('selected', total === selected);
        }

        $('.report-show-row-option').each(function() {
            var column = $(this).data('column');
            if(column !== 'all') {
                var colIdx;
                switch(column) {
                    case 'product': colIdx = 1; break;
                    case 'category': colIdx = 2; break;
                    case 'imei': colIdx = 3; break;
                    case 'purchased-amount': colIdx = 4; break;
                    case 'purchased-qty': colIdx = 5; break;
                    case 'sold-amount': colIdx = 6; break;
                    case 'sold-qty': colIdx = 7; break;
                    case 'returned-amount': colIdx = 8; break;
                    case 'returned-qty': colIdx = 9; break;
                    case 'purchase-returned-amount': colIdx = 10; break;
                    case 'purchase-returned-qty': colIdx = 11; break;
                    case 'profit': colIdx = 12; break;
                    case 'in-stock': colIdx = 13; break;
                    case 'stock-worth': colIdx = 14; break;
                }
                if(table.column(colIdx).visible()) $(this).addClass('selected');
            }
        });
        updateShowAllState();

        $('.report-export-option').on('click', function() {
            var type = $(this).data('export');
            if(type === 'pdf') table.button(0).trigger();
            else if(type === 'xlsx') table.button(1).trigger();
            else if(type === 'csv') table.button(2).trigger();
            else if(type === 'print') table.button(3).trigger();
            $('.report-nav-dropdown').removeClass('active');
        });

        function updatePagination(api) {
            var info = api.page.info();
            $('.report-pagination-info').html('Showing ' + (info.start + 1) + ' - ' + info.end + ' (' + info.recordsTotal + ')');
            var html = '<button class="report-pagination-btn prev" ' + (info.page === 0 ? 'disabled' : '') + '><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>';
            var start = Math.max(0, info.page - 2);
            var end = Math.min(info.pages - 1, start + 4);
            if (end - start < 4) start = Math.max(0, end - 4);
            for (var i = start; i <= end; i++) html += '<button class="report-pagination-btn page-num ' + (info.page === i ? 'active' : '') + '" data-page="' + i + '">' + (i + 1) + '</button>';
            html += '<button class="report-pagination-btn next" ' + (info.page === info.pages - 1 || info.pages === 0 ? 'disabled' : '') + '><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>';
            $('.report-pagination-middle').html(html);
            $('.report-pagination-rows-text').text(info.length + ' data per row');
        }

        $(document).on('click', '.report-pagination-btn.page-num', function() { table.page($(this).data('page')).draw('page'); });
        $(document).on('click', '.report-pagination-btn.prev:not(:disabled)', function() { table.page('previous').draw('page'); });
        $(document).on('click', '.report-pagination-btn.next:not(:disabled)', function() { table.page('next').draw('page'); });

        function populateMobileCards(api) {
            var data = api.rows({ page: 'current' }).data();
            var container = $('.report-cards-mobile');
            container.empty();
            if (data.length === 0) { container.html('<div class="report-card-mobile" style="text-align:center; padding: 20px;">No data available</div>'); return; }
            data.each(function(row) {
                var card = `
                    <div class="report-card-mobile">
                        <div class="report-card-header" onclick="toggleReportCard(this)">
                            <div class="report-card-info">
                                <span class="report-card-ref">${row.name}</span>
                                <span class="report-card-date">${row.category}</span>
                            </div>
                            <div class="report-card-amount">${row.in_stock} stock</div>
                            <div class="report-card-arrow"><svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M5 7.5L10 12.5L15 7.5" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                        </div>
                        <div class="report-card-content">
                            ${row.imei_numbers != 'N/A' && row.imei_numbers ? '<div class="report-card-data-row"><span class="report-card-label">{{__("db.imei_numbers")}}</span><span class="report-card-data">' + row.imei_numbers + '</span></div>' : ''}
                            <div class="report-card-data-row"><span class="report-card-label">{{__("db.Purchased")}}</span><span class="report-card-data">${row.purchased_qty} (${row.purchased_amount})</span></div>
                            <div class="report-card-data-row"><span class="report-card-label">{{__("db.Sold")}}</span><span class="report-card-data">${row.sold_qty} (${row.sold_amount})</span></div>
                            <div class="report-card-data-row"><span class="report-card-label">{{__("db.profit")}}</span><span class="report-card-data" style="font-weight: 700;">${row.profit}</span></div>
                            <div class="report-card-data-row"><span class="report-card-label">Stock Worth</span><span class="report-card-data">${row.stock_worth}</span></div>
                        </div>
                    </div>`;
                container.append(card);
            });
        }

        function stock_worth_price_cost_from_string(values) {
            var p = 0, c = 0;
            for (var i = 0; i < values.length; i++) {
                var v = values[i].split(' ');
                p += Number(v[1]); c += Number(v[4]);
            }
            return [p, c];
        }

        function datatable_sum(dt_selector, is_calling_first) {
            var rows = (dt_selector.rows('.selected').any() && is_calling_first) ? dt_selector.rows('.selected').indexes() : { page: 'current' };
            var decimal = {{$general_setting->decimal}};
            for (var i = 4; i <= 11; i++) {
                $(dt_selector.column(i).footer()).html(dt_selector.cells(rows, i, { page: 'current' }).data().sum().toFixed(decimal));
            }
            $(dt_selector.column(12).footer()).html(dt_selector.cells(rows, 12, { page: 'current' }).data().sum().toFixed(decimal));
            $(dt_selector.column(13).footer()).html(dt_selector.cells(rows, 13, { page: 'current' }).data().sum().toFixed(decimal));
            var worth = stock_worth_price_cost_from_string(dt_selector.column(14, { page: 'current' }).data());
            $(dt_selector.column(14).footer()).html(worth[0].toFixed(decimal) + ' / ' + worth[1].toFixed(decimal));
        }
    });
</script>
@endpush
@endsection
