@extends('backend.layout.main')
@section('content')

<x-success-message key="create_message" />
<x-success-message key="import_message" />
<x-error-message key="not_permitted" />
<x-error-message key="message" />

<section style="padding:0;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">{{strtoupper(__('file.menu'))}}</a>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">{{strtoupper(__('file.product_list'))}}</span>
    </div>
    
    <div class="container-fluid">
        <!-- Main Product Container -->
        <div class="product-main-container">
            <!-- Product Page Header Container -->
            <div class="product-page-header">
                <div class="product-page-header-content">
                    <h1 class="product-page-title">{{ __('file.product_list') }}</h1>
                </div>
                @if(in_array("products-add", $all_permission))
                    <a href="#" data-toggle="modal" data-target="#importProductPos" class="btn product-import-btn" style="color: black;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M9.99967 16.667V11.667" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M11.6663 13.3337L9.99967 11.667L8.33301 13.3337" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3333 16.6663H15.8333C16.2754 16.6665 16.6994 16.4909 17.012 16.1783C17.3246 15.8657 17.5001 15.4417 17.5 14.9997V7.44967C17.5 6.52922 16.7538 5.78305 15.8333 5.78301H10.4408C10.1648 5.783 9.90675 5.64631 9.75167 5.41801L8.58083 3.69717C8.42574 3.46941 8.16805 3.33308 7.8925 3.33301H4.16667C3.7246 3.33289 3.30061 3.50844 2.98802 3.82103C2.67543 4.13362 2.49988 4.55761 2.5 4.99967V14.9997C2.49988 15.4417 2.67543 15.8657 2.98802 16.1783C3.30061 16.4909 3.7246 16.6665 4.16667 16.6663H6.66667" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Import CSV
                    </a>
                    <button type="button" class="btn product-add-btn" data-toggle="modal" data-target="#add-product-modal" style="color: black;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M4.16663 10H15.8333" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10 4.16666V15.8333" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>{{ __('file.add_product') }}</span>
                    </button>
                @endif
            </div>
            
            <!-- Product Navigation Container -->
            <div class="product-nav-container">
                <div class="product-nav-right">
                    <!-- Search Input -->
                    <div class="product-nav-search">
                    <span class="product-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                        <input type="text" class="product-nav-search-input" placeholder="{{ __('file.Search by name or ID') }}">
                    </div>
                    
                    <!-- Filter Button -->
                    <div class="product-nav-dropdown product-filter-container">
                    <button class="product-nav-dropdown-btn product-nav-filter-btn" type="button" id="product-filter-btn">
                        <span class="product-nav-filter-icon">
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
                        <span class="product-nav-dropdown-text">{{ __('file.filter') }}</span>
                    </button>
                    
                    <!-- Filter Dropdown -->
                    <div class="product-filter-dropdown" id="product-filter-dropdown">
                        {!! Form::open(['route' => 'products.index', 'method' => 'get', 'id' => 'product-filter-form']) !!}
                        <!-- Filter by Location Section -->
                        <div class="product-filter-section @if(\Auth::user()->role_id > 2){{'d-none'}}@endif">
                            <div class="product-filter-section-header">
                                <h4 class="product-filter-section-title">Filter by Location</h4>
                            </div>
                            <div class="product-filter-location-wrapper">
                                <div class="product-filter-location-badges" id="product-filter-location-badges">
                                    @if($warehouse_id == 0)
                                        <span class="product-filter-location-badge" data-value="0">
                                            <span class="product-filter-badge-text">{{__('db.All Warehouse')}}</span>
                                            <span class="product-filter-badge-close">×</span>
                                        </span>
                                    @else
                                        @foreach($lims_warehouse_list as $warehouse)
                                            @if($warehouse->id == $warehouse_id)
                                                <span class="product-filter-location-badge" data-value="{{$warehouse->id}}">
                                                    <span class="product-filter-badge-text">{{$warehouse->name}}</span>
                                                    <span class="product-filter-badge-close">×</span>
                                                </span>
        @endif
                                        @endforeach
        @endif
                                </div>
                                <select id="product-filter-warehouse-id" name="warehouse_id" class="selectpicker form-control product-filter-warehouse-select" data-live-search="true" data-live-search-style="begins" style="display: none;">
                                    <option value="0" @if($warehouse_id == 0) selected @endif>{{__('db.All Warehouse')}}</option>
                                @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}" @if($warehouse->id == $warehouse_id) selected @endif>{{$warehouse->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                        
                        <!-- Filter Submit Button -->
                        <div class="product-filter-section">
                            <button type="submit" class="product-filter-submit-btn">{{ __('file.Apply Filter') }}</button>
                        </div>
                        {!! Form::close() !!}
                    </div>
                    </div>
                    
                    <!-- Show Row Dropdown -->
                    <div class="product-nav-dropdown product-show-row-container">
                    <button class="product-nav-dropdown-btn product-nav-dropdown-btn-show" type="button" id="product-show-row-btn">
                        <span class="product-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="product-nav-dropdown-text">{{ __('file.Show Row') }}</span>
                        <span class="product-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Show Row Dropdown Menu -->
                    <div class="product-show-row-dropdown" id="product-show-row-dropdown">
                        <div class="product-show-row-option" data-column="all">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">{{ __('file.Show all') }}</span>
            </div>
                        <div class="product-show-row-option" data-column="name">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">Product</span>
        </div>
                        <div class="product-show-row-option" data-column="code">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">Code</span>
    </div>
                        <div class="product-show-row-option" data-column="brand">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">Brand</span>
                        </div>
                        <div class="product-show-row-option" data-column="category">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">Category</span>
                        </div>
                        <div class="product-show-row-option" data-column="qty">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">Quantity</span>
                        </div>
                        <div class="product-show-row-option" data-column="unit">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">Unit</span>
                        </div>
                        <div class="product-show-row-option" data-column="price">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">Price</span>
                        </div>
                        <div class="product-show-row-option" data-column="cost">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">{{ __('db.Cost') }}</span>
                        </div>
                        <div class="product-show-row-option" data-column="stock_worth">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">{{ __('file.Stock Worth') }}</span>
                        </div>
                        <div class="product-show-row-option" data-column="user_name">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">{{ __('file.Added By') }}</span>
                        </div>
                        <div class="product-show-row-option" data-column="actions">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">{{ __('file.action') }}</span>
                        </div>
                    </div>
                    </div>
                    
                    <!-- Export/Print List Dropdown -->
                    <div class="product-nav-dropdown product-export-container">
                    <button class="product-nav-dropdown-btn" type="button" id="product-export-btn">
                        <span class="product-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="product-nav-dropdown-text">{{ __('file.Export/Print List') }}</span>
                        <span class="product-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Export Dropdown Menu -->
                    <div class="product-export-dropdown" id="product-export-dropdown">
                        <div class="product-export-option" data-export="pdf">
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
                        <div class="product-export-option" data-export="xlsx">
                            <span class="product-export-icon">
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
                            <span class="product-export-text">Export as .XLSX</span>
                        </div>
                        <div class="product-export-option" data-export="csv">
                            <span class="product-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                    <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                </svg>
                            </span>
                            <span class="product-export-text">Export as .CSV</span>
                        </div>
                        <div class="product-export-option" data-export="print">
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
                            <span class="product-export-text">Print Product List</span>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
            
            <!-- Product List Content -->
            <div class="product-content-section" id="product-list-content">
                <div class="product-table-wrapper">
                <div class="product-cards-mobile">
                    @foreach($lims_product_all as $product)
                    <div class="product-card-mobile" data-product-id="{{ $product->id }}">
                        <div class="product-card-header" onclick="toggleProductCard(this)">
                            <div class="product-card-photo">
                                @php
                                    $images = explode(",", $product->image);
                                    $product_image = $images[0];
                                @endphp
                                @if($product_image && $product_image != 'zummXD2dvAtI.png')
                                    <img src="{{ url('images/product/small', $product_image) }}" alt="{{ $product->name }}">
                                @else
                                    <img src="{{ url('images/tillmate_placeholder_v2.svg') }}" alt="Placeholder">
                                @endif
                            </div>
                            <span class="product-card-name">{{ $product->name }}</span>
                            <div class="product-card-arrow">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6 9L12 15L18 9" stroke="#6A7282" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                        <div class="product-card-content">
                            <div class="product-card-data-row">
                                <span class="product-card-label">{{ __('db.Code') }}</span>
                                <span class="product-card-data">{{ $product->code }}</span>
                            </div>
                            <div class="product-card-data-row">
                                <span class="product-card-label">{{ __('db.Brand') }}</span>
                                <span class="product-card-data">{{ optional($product->brand)->title ?? 'N/A' }}</span>
                            </div>
                            <div class="product-card-data-row">
                                <span class="product-card-label">{{ __('db.category') }}</span>
                                <span class="product-card-data">{{ optional($product->category)->name ?? 'N/A' }}</span>
                            </div>
                             <div class="product-card-data-row">
                                <span class="product-card-label">{{ __('db.Quantity') }}</span>
                                <span class="product-card-data">{{ $product->qty }}</span>
                            </div>
                            @if($product->unit)
                            <div class="product-card-data-row">
                                <span class="product-card-label">{{ __('db.Unit') }}</span>
                                <span class="product-card-data">{{ $product->unit->unit_name }}</span>
                            </div>
                            @endif
                            <div class="product-card-data-row">
                                <span class="product-card-label">{{ __('db.Price') }}</span>
                                <span class="product-card-data">{{ $product->price }}</span>
                            </div>
                            <div class="product-card-data-row">
                                <span class="product-card-label">{{ __('db.Cost') }}</span>
                                <span class="product-card-data">{{ $product->cost }}</span>
                            </div>
                            <div class="product-card-actions-row">
                                <div class="product-action-menu-container" style="position: relative;">
                                   <button class="product-card-action-btn product-card-action-menu-btn" onclick="toggleProductCardActions(this)">
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M8 8.66667C8.36819 8.66667 8.66667 8.36819 8.66667 8C8.66667 7.63181 8.36819 7.33333 8 7.33333C7.63181 7.33333 7.33333 7.63181 7.33333 8C7.33333 8.36819 7.63181 8.66667 8 8.66667Z" stroke="#030712" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M13.3333 8.66667C13.7015 8.66667 14 8.36819 14 8C14 7.63181 13.7015 7.33333 13.3333 7.33333C12.9651 7.33333 12.6667 7.63181 12.6667 8C12.6667 8.36819 12.9651 8.66667 13.3333 8.66667Z" stroke="#030712" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M2.66667 8.66667C3.03486 8.66667 3.33333 8.36819 3.33333 8C3.33333 7.63181 3.03486 7.33333 2.66667 7.33333C2.29848 7.33333 2 7.63181 2 8C2 8.36819 2.29848 8.66667 2.66667 8.66667Z" stroke="#030712" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                   </button>
                                   <div class="product-card-actions-menu" style="display: none;">
                                        @if(in_array("products-edit", $all_permission))
                                            <a href="#" class="product-card-action-item edit-product-btn" data-product-id="{{ $product->id }}" data-toggle="modal" data-target="#edit-product-modal">{{ __('db.edit') }}</a>
                                        @endif
                                        @php
                                            $jsproduct = [
                                                $product->type,
                                                $product->name,
                                                $product->code,
                                                optional($product->brand)->title ?? 'N/A',
                                                optional($product->category)->name ?? 'N/A',
                                                optional($product->unit)->unit_name ?? 'N/A',
                                                $product->cost,
                                                $product->price,
                                                optional($product->tax)->name ?? 'N/A',
                                                $product->tax_method == 1 ? __('db.Exclusive') : __('db.Inclusive'),
                                                $product->alert_quantity,
                                                $product->product_details,
                                                $product->id,
                                                $product->product_list,
                                                $product->variant_list,
                                                $product->qty_list,
                                                $product->price_list,
                                                $product->qty,
                                                $product_image ?? '',
                                                $product->is_variant ?? 0
                                            ];
                                        @endphp
                                         <div class="product-card-action-item product-action-view-mobile" data-product='@json($jsproduct)' data-image="{{ $product_image ?? '' }}">{{ __('db.View') }}</div>
                                        @if(in_array("product_history", $all_permission))
                                            <form action="{{ route('products.history') }}" method="GET" style="margin:0;">
                                                <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                                <button type="submit" class="product-card-action-item" style="width:100%; text-align:left; background:none; border:none; padding:12px 16px;">{{ __('db.Product History') }}</button>
                                            </form>
                                        @endif
                                        @if(in_array("print_barcode", $all_permission))
                                            <form action="{{ route('product.printBarcode') }}" method="GET" style="margin:0;">
                                                <input type="hidden" name="data" value="{{ $product->code . ' (' . $product->name . ')' }}" />
                                                <button type="submit" class="product-card-action-item" style="width:100%; text-align:left; background:none; border:none; padding:12px 16px;">{{ __('db.print_barcode') }}</button>
                                            </form>
                                        @endif
                                        @if(in_array("products-delete", $all_permission))
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="product-card-action-item" style="width:100%; text-align:left; background:none; border:none; padding:12px 16px;" onclick="return confirmDelete()">{{ __('db.delete') }}</button>
                                        </form>
                                        @endif
                                   </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                    <div class="table-responsive">
        <table id="product-data-table" class="table product-list modern-table" style="width: 100%">
            <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>{{__('db.product')}}</th>
                    <th>{{__('db.Code')}}</th>
                    <th>{{__('db.Brand')}}</th>
                    <th>{{__('db.category')}}</th>
                    <th>{{__('db.Quantity')}}</th>
                    <th>{{__('db.Unit')}}</th>
                    <th>{{__('db.Price')}}</th>
                    <th>{{__('db.Cost')}}</th>
                    <th>{{__('db.Stock Worth') . '(' . __('db.Price') . '/' . __('db.Cost') . ')'}}</th>
                    <th>{{ __('file.Added By') }}</th>
                    @foreach($custom_fields as $fieldName)
                        <th>{{$fieldName}}</th>
                    @endforeach
                    <th class="not-exported"></th>
                </tr>
            </thead>
        </table>
                    </div>
                    
                    <!-- Pagination Container -->
                    <div class="product-pagination-container">
                        <!-- Left: Page Info -->
                        <div class="product-pagination-left">
                            <span class="product-pagination-info">Page 1 of 1</span>
                        </div>
                        
                        <!-- Middle: Pagination Buttons -->
                        <div class="product-pagination-middle">
                            <button class="product-pagination-btn product-pagination-prev" type="button" disabled>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                            <!-- Page numbers will be dynamically generated -->
                            <button class="product-pagination-btn product-pagination-next" type="button">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                        
                        <!-- Right: Rows Per Page -->
                        <div class="product-pagination-right">
                            <div class="product-pagination-rows">
                                <span class="product-pagination-rows-text">10 {{ __('file.data per row') }}</span>
                                <span class="product-pagination-rows-arrow">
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

<!-- Mobile Bottom Sheet Modal - Actions -->
<div class="mobile-bottom-sheet" id="mobile-product-actions-drawer">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title">Product Actions</h3>
            <button type="button" class="mobile-bottom-sheet-close" onclick="closeMobileBottomSheet('mobile-product-actions-drawer')">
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

<!-- Mobile Delete Confirmation Drawer -->
<div class="mobile-bottom-sheet" id="mobile-delete-confirm-drawer">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title">Confirm Delete</h3>
            <button type="button" class="mobile-bottom-sheet-close" onclick="closeMobileBottomSheet('mobile-delete-confirm-drawer')">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6L18 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-bottom-sheet-body" style="text-align: center; padding: 24px;">
            <div style="margin-bottom: 24px;">
                <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="64" height="64" rx="32" fill="#FEE2E2"/>
                    <path d="M32 20V32M32 44H32.01M54 32C54 44.1503 44.1503 54 32 54C19.8497 54 10 44.1503 10 32C10 19.8497 19.8497 10 32 10C44.1503 10 54 19.8497 54 32Z" stroke="#D54033" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h4 style="font-size: 18px; font-weight: 600; margin-bottom: 8px;">Are you sure?</h4>
            <p style="color: #6A7282; margin-bottom: 24px;">This action cannot be undone. This product will be permanently deleted.</p>
            <div style="display: flex; gap: 12px;">
                <button type="button" class="mobile-filter-reset-btn" onclick="closeMobileBottomSheet('mobile-delete-confirm-drawer')" style="flex: 1;">Cancel</button>
                <button type="button" class="mobile-filter-apply-btn" id="confirm-delete-mobile-btn" style="flex: 1; background: #D54033; box-shadow: 0 0 0 1px #D54033, 0 0 0 2px #B22E23, 0 5px 2px 0 rgba(16, 24, 40, 0.05);">Delete</button>
            </div>
        </div>
    </div>
</div>


<!-- Mobile Bottom Sheet Modal - Show Row -->
<div class="mobile-bottom-sheet" id="mobile-show-row-modal">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title">Show Row</h3>
            <button type="button" class="mobile-bottom-sheet-close" aria-label="Close">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6L18 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-bottom-sheet-body">
            <div class="mobile-bottom-sheet-option" data-column="all">
                <span class="mobile-bottom-sheet-checkmark">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="mobile-bottom-sheet-option-text">Show all</span>
            </div>
            <div class="mobile-bottom-sheet-option" data-column="name">
                <span class="mobile-bottom-sheet-checkmark">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="mobile-bottom-sheet-option-text">Product</span>
            </div>
            <div class="mobile-bottom-sheet-option" data-column="code">
                <span class="mobile-bottom-sheet-checkmark">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="mobile-bottom-sheet-option-text">Code</span>
            </div>
            <div class="mobile-bottom-sheet-option" data-column="brand">
                <span class="mobile-bottom-sheet-checkmark">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="mobile-bottom-sheet-option-text">Brand</span>
            </div>
            <div class="mobile-bottom-sheet-option" data-column="category">
                <span class="mobile-bottom-sheet-checkmark">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="mobile-bottom-sheet-option-text">Category</span>
            </div>
            <div class="mobile-bottom-sheet-option" data-column="qty">
                <span class="mobile-bottom-sheet-checkmark">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="mobile-bottom-sheet-option-text">Quantity</span>
            </div>
            <div class="mobile-bottom-sheet-option" data-column="unit">
                <span class="mobile-bottom-sheet-checkmark">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="mobile-bottom-sheet-option-text">Unit</span>
            </div>
            <div class="mobile-bottom-sheet-option" data-column="price">
                <span class="mobile-bottom-sheet-checkmark">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="mobile-bottom-sheet-option-text">Price</span>
            </div>
            <div class="mobile-bottom-sheet-option" data-column="cost">
                <span class="mobile-bottom-sheet-checkmark">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="mobile-bottom-sheet-option-text">Cost</span>
            </div>
            <div class="mobile-bottom-sheet-option" data-column="stock_worth">
                <span class="mobile-bottom-sheet-checkmark">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="mobile-bottom-sheet-option-text">Stock Worth</span>
            </div>
            <div class="mobile-bottom-sheet-option" data-column="user_name">
                <span class="mobile-bottom-sheet-checkmark">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="mobile-bottom-sheet-option-text">Added By</span>
            </div>
            <div class="mobile-bottom-sheet-option" data-column="actions">
                <span class="mobile-bottom-sheet-checkmark">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="mobile-bottom-sheet-option-text">Actions</span>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Bottom Sheet Modal - Export/Print -->
<div class="mobile-bottom-sheet" id="mobile-export-modal">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title">Export/Print List</h3>
            <button type="button" class="mobile-bottom-sheet-close" aria-label="Close">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6L18 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-bottom-sheet-body">
            <div class="mobile-bottom-sheet-export-option" data-export="pdf">
                <span class="mobile-bottom-sheet-export-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 12 13" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="#030712" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M8.49984 9.83333H3.1665" stroke="#030712" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M8.49984 7.49935H3.1665" stroke="#030712" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5.1665 5.16732H3.1665" stroke="#030712" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="#030712" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="mobile-bottom-sheet-export-text">Export as .PDF</span>
            </div>
            <div class="mobile-bottom-sheet-export-option" data-export="xlsx">
                <span class="mobile-bottom-sheet-export-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 16 16" fill="none">
                        <path d="M4.6687 4.66778V3.33389C4.6687 2.5972 5.2659 2 6.00259 2H12.672C13.4087 2 14.0059 2.5972 14.0059 3.33389V12.6711C14.0059 13.4078 13.4087 14.005 12.672 14.005H6.00259C5.2659 14.005 4.6687 13.4078 4.6687 12.6711V11.3372" stroke="#030712" stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="2.66772" y="4.66797" width="6.66944" height="6.66944" rx="1.33333" stroke="#030712" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M14.0058 6.05613H9.33716" stroke="#030712" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M14.0058 10.0034H9.33716" stroke="#030712" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9.33713 2V14.005" stroke="#030712" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M7.04771 9.17024L5.04688 6.83594" stroke="#030712" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5.04688 9.17024L7.04771 6.83594" stroke="#030712" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="mobile-bottom-sheet-export-text">Export as .XLSX</span>
            </div>
            <div class="mobile-bottom-sheet-export-option" data-export="csv">
                <span class="mobile-bottom-sheet-export-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 13 10" fill="none">
                        <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="#030712"/>
                    </svg>
                </span>
                <span class="mobile-bottom-sheet-export-text">Export as .CSV</span>
            </div>
            <div class="mobile-bottom-sheet-export-option" data-export="print">
                <span class="mobile-bottom-sheet-export-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 14 14" fill="none">
                        <path d="M3.29175 3.95833V1.29167C3.29175 0.923667 3.59041 0.625 3.95841 0.625H9.29175C9.65975 0.625 9.95841 0.923667 9.95841 1.29167V3.95833" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3.29167 9.95898H1.95833C1.22167 9.95898 0.625 9.36232 0.625 8.62565V5.29232C0.625 4.55565 1.22167 3.95898 1.95833 3.95898H11.2917C12.0283 3.95898 12.625 4.55565 12.625 5.29232V5.95898" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3.29175 5.95833H3.95841" stroke="#030712" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5.95841 12.6257H3.95841C3.59041 12.6257 3.29175 12.335 3.29175 11.9777V7.95898H5.95841" stroke="#030712" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12.4504 12.2755C12.3537 12.2755 12.2757 12.3549 12.2757 12.4509C12.2757 12.5469 12.3544 12.6255 12.4504 12.6255C12.5464 12.6255 12.625 12.5469 12.6244 12.4502C12.625 12.3542 12.547 12.2755 12.4504 12.2755" stroke="#030712" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12.6251 10.291C11.2591 10.321 10.3217 11.2583 10.2917 12.6243" stroke="#030712" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M7.95825 12.6257C7.96492 12.0357 8.06492 11.4823 8.24359 10.9763C8.70092 9.68098 9.68025 8.70232 10.9756 8.24432C11.4816 8.06565 12.0349 7.96565 12.6249 7.95898" stroke="#030712" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="mobile-bottom-sheet-export-text">Print Product List</span>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Bottom Sheet Modal - Filter -->
<div class="mobile-bottom-sheet" id="mobile-filter-modal">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title">Filter</h3>
            <button type="button" class="mobile-bottom-sheet-close" aria-label="Close">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6L18 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-bottom-sheet-body">
            {!! Form::open(['route' => 'products.index', 'method' => 'get', 'id' => 'mobile-product-filter-form']) !!}
            <!-- Filter by Location Section -->
            <div class="mobile-filter-section @if(\Auth::user()->role_id > 2){{'d-none'}}@endif">
                <div class="mobile-filter-section-header">
                    <h4 class="mobile-filter-section-title">Filter by Location</h4>
                </div>
                <div class="mobile-filter-select-wrapper">
                    <select id="mobile-filter-warehouse-id" name="warehouse_id" class="mobile-filter-select">
                        <option value="0" @if($warehouse_id == 0) selected @endif>{{__('db.All Warehouse')}}</option>
                        @foreach($lims_warehouse_list as $warehouse)
                            <option value="{{$warehouse->id}}" @if($warehouse->id == $warehouse_id) selected @endif>{{$warehouse->name}}</option>
                        @endforeach
                    </select>
                    <span class="mobile-filter-select-arrow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M5 7.5L10 12.5L15 7.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </div>
            </div>
            
            <!-- Filter Actions -->
            <div class="mobile-filter-actions">
                <button type="button" class="mobile-filter-reset-btn" onclick="$('#mobile-filter-warehouse-id').val('0'); closeMobileBottomSheet('mobile-filter-modal');">Reset</button>
                <button type="submit" class="mobile-filter-apply-btn">Apply Filter</button>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>

<div id="importProduct" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
      <div class="modal-content">
        {!! Form::open(['route' => 'product.import', 'method' => 'post', 'files' => true]) !!}
        <div class="modal-header product-import-modal-header">
          <h5 id="exampleModalLabel" class="modal-title product-import-modal-title">Import Product</h5>
          <button type="button" data-dismiss="modal" aria-label="Close" class="close product-import-close-btn">
            <span aria-hidden="true">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
          </button>
        </div>
        <div class="modal-body product-import-modal-body">
          <!-- Upload CSV File Card -->
          <div class="product-import-upload-card">
            <div class="product-import-upload-content">
              <div class="product-import-upload-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                  <path d="M28 6H4C3.73478 6 3.48043 6.10536 3.29289 6.29289C3.10536 6.48043 3 6.73478 3 7V24C3 24.5304 3.21071 25.0391 3.58579 25.4142C3.96086 25.7893 4.46957 26 5 26H27C27.5304 26 28.0391 25.7893 28.4142 25.4142C28.7893 25.0391 29 24.5304 29 24V7C29 6.73478 28.8946 6.48043 28.7071 6.29289C28.5196 6.10536 28.2652 6 28 6ZM5 14H10V18H5V14ZM12 14H27V18H12V14ZM27 8V12H5V8H27ZM5 20H10V24H5V20ZM27 24H12V20H27V24Z" fill="#707070"/>
                </svg>
              </div>
              <div class="product-import-upload-info">
                <h6 class="product-import-upload-title">Upload CSV file</h6>
                <ul class="product-import-upload-instructions">
                  <li>Formats allowed is .CSV</li>
                  <li>Follow instructions below</li>
                </ul>
              </div>
            </div>
            <label for="product-csv-file-input" class="product-import-upload-btn">
              <span class="product-import-upload-btn-text">Upload</span>
              {{Form::file('file', array('id' => 'product-csv-file-input', 'name' => 'file', 'class' => 'product-import-file-input','required', 'accept' => '.csv'))}}
            </label>
          </div>

          <!-- File Formatting Instructions -->
          <div class="product-import-instructions-section">
            <h6 class="product-import-instructions-title">File formatting instructions</h6>
            <ul class="product-import-instructions-list">
              <li>The correct column order is (image, name*, code*, type*, brand, category*, unit_code*, cost*, price*, product_details, variant_value, variant_name, item_code, additional_cost, additional_price) {{__('db.and you must follow this')}}.</li>
              <li>{{__('db.To display Image it must be stored in')}} images/product {{__('db.directory')}}. {{__('db.Image name must be same as product name')}}</li>
              <li>Download and modify the sample file below to make sure the .CSV file meet the requirements</li>
            </ul>
          </div>

          <!-- Download Sample CSV Card -->
          <div class="product-import-download-card">
            <a href="sample_file/sample_products.csv" class="product-import-download-btn" download>
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M9.99967 14.1667V2.5" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M16.6663 17.5002H3.33301" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M14.1662 10L9.9987 14.1675L5.83203 10" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <span>Download Sample CSV</span>
            </a>
          </div>

          <!-- Hidden Submit Button -->
          <input type="submit" value="submit" class="product-import-submit-btn" id="product-submit-button" style="display: none;">
        </div>
        {!! Form::close() !!}
      </div>
    </div>
</div>

<div id="importProductPos" tabindex="-1" role="dialog" aria-labelledby="importProductPosLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
      <div class="modal-content">
        {!! Form::open(['route' => 'product.import.pos', 'method' => 'post', 'files' => true]) !!}
        <div class="modal-header product-import-modal-header">
          <h5 id="importProductPosLabel" class="modal-title product-import-modal-title">Import POS Product</h5>
          <button type="button" data-dismiss="modal" aria-label="Close" class="close product-import-close-btn">
            <span aria-hidden="true">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
          </button>
        </div>
        <div class="modal-body product-import-modal-body">
          <div class="product-import-upload-card">
            <div class="product-import-upload-content">
              <div class="product-import-upload-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                  <path d="M28 6H4C3.73478 6 3.48043 6.10536 3.29289 6.29289C3.10536 6.48043 3 6.73478 3 7V24C3 24.5304 3.21071 25.0391 3.58579 25.4142C3.96086 25.7893 4.46957 26 5 26H27C27.5304 26 28.0391 25.7893 28.4142 25.4142C28.7893 25.0391 29 24.5304 29 24V7C29 6.73478 28.8946 6.48043 28.7071 6.29289C28.5196 6.10536 28.2652 6 28 6ZM5 14H10V18H5V14ZM12 14H27V18H12V14ZM27 8V12H5V8H27ZM5 20H10V24H5V20ZM27 24H12V20H27V24Z" fill="#707070"/>
                </svg>
              </div>
              <div class="product-import-upload-info">
                <h6 class="product-import-upload-title">Upload CSV file</h6>
                <ul class="product-import-upload-instructions">
                  <li>Formats allowed is .CSV</li>
                  <li>Use POS sample header format</li>
                </ul>
              </div>
            </div>
            <label for="product-pos-csv-file-input" class="product-import-upload-btn">
              <span class="product-pos-import-upload-btn-text">Upload</span>
              {{Form::file('file', array('id' => 'product-pos-csv-file-input', 'name' => 'file', 'class' => 'product-import-file-input','required', 'accept' => '.csv'))}}
            </label>
          </div>
          <div class="product-import-instructions-section">
            <h6 class="product-import-instructions-title">POS import instructions</h6>
            <ul class="product-import-instructions-list">
              <li>Required columns: name, code, type, category, unit_code, cost, price.</li>
              <li>To ensure visibility in POS, include qty.</li>
              <li>The same qty value is applied to all active warehouses.</li>
            </ul>
          </div>
          <div class="product-import-download-card">
            <a href="sample_file/sample_products_pos.csv" class="product-import-download-btn" download>
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M9.99967 14.1667V2.5" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M16.6663 17.5002H3.33301" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M14.1662 10L9.9987 14.1675L5.83203 10" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <span>Download POS Sample CSV</span>
            </a>
          </div>
          <input type="submit" value="submit" class="product-import-submit-btn" id="product-pos-submit-button" style="display: none;">
        </div>
        {!! Form::close() !!}
      </div>
    </div>
</div>

<div id="product-details" tabindex="-1" role="dialog" aria-labelledby="productDetailsModalLabel" aria-hidden="true" class="modal fade text-left" data-backdrop="false" data-keyboard="false">
    <div role="document" class="modal-dialog product-details-modal-dialog">
      <div class="modal-content product-details-modal-content">
        <div class="modal-header product-details-modal-header">
          <h5 id="productDetailsModalLabel" class="modal-title product-details-modal-title">Product Details</h5>
          <button type="button" id="product-details-close-btn" data-dismiss="modal" aria-label="Close" class="product-details-modal-close">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
              <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
        </div>
        <div class="modal-body product-details-modal-body">
            <div class="product-details-main-content">
                <div class="product-details-images-section">
                    <div class="product-details-main-image" id="product-details-main-image"></div>
                    <div class="product-details-thumbnails" id="product-details-thumbnails"></div>
                </div>
                <div class="product-details-info-section">
                    <div class="product-details-info-content" id="product-details-info-content"></div>
                </div>
            </div>
            
            <!-- Additional sections (warehouse, variants, combo) - hidden by default -->
            @if($role_id <= 2)
            <div class="col-md-12 mt-2" id="product-warehouse-section" style="display: none;">
                <h5>{{__('db.Warehouse Quantity')}}</h5>
                <table class="table table-bordered table-hover product-warehouse-list">
                    <thead>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            @endif
            <div class="col-md-7 mt-2" id="product-variant-section" style="display: none;">
                <h5>{{__('db.Product Variant Information')}}</h5>
                <table class="table table-bordered table-hover product-variant-list">
                    <thead>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            @if($role_id <= 2)
            <div class="col-md-5 mt-2" id="product-variant-warehouse-section" style="display: none;">
                <h5>{{__('db.Warehouse quantity of product variants')}}</h5>
                <table class="table table-bordered table-hover product-variant-warehouse-list">
                    <thead>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            @endif
            <h5 id="combo-header" style="display: none;"></h5>
            <table class="table table-bordered table-hover item-list" style="display: none;">
                <thead>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
        <div class="modal-footer product-details-modal-footer">
            <button type="button" class="product-details-action-btn product-details-delete-btn" id="product-details-delete-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M13.4482 17.4997H6.54818C5.67568 17.4997 4.95068 16.8263 4.88568 15.9555L4.13818 5.83301H15.8332L15.1107 15.9513C15.0482 16.8238 14.3224 17.4997 13.4482 17.4997V17.4997Z" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M10.0002 9.16699V14.167" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M3.3335 5.83366H16.6668" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M14.1668 5.83333L13.3227 3.58167C13.0785 2.93083 12.4568 2.5 11.7618 2.5H8.2385C7.5435 2.5 6.92183 2.93083 6.67766 3.58167L5.8335 5.83333" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12.8585 9.16699L12.5002 14.167" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M7.1418 9.16699L7.50013 14.167" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Delete Product</span>
            </button>
            <button type="button" class="product-details-action-btn product-details-edit-btn" id="product-details-edit-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M17.5072 10.0041V13.3388C17.5072 15.641 15.641 17.5072 13.3388 17.5072H6.66938C4.36723 17.5072 2.50098 15.641 2.50098 13.3388V6.66938C2.50098 4.36723 4.36723 2.50098 6.66938 2.50098H10.0041" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M14.4888 3.01808C14.8205 2.68658 15.2704 2.50056 15.7394 2.50098C16.2084 2.5014 16.6579 2.68823 16.9891 3.02031V3.02031C17.3208 3.35193 17.507 3.80178 17.507 4.27082C17.507 4.73987 17.3205 5.18966 16.9887 5.5212C16.9882 5.52066 13.5072 9.0015 12.3034 10.2052C12.0412 10.4674 11.6987 10.6343 11.3305 10.6792L10.0985 10.8314C9.84301 10.8629 9.58738 10.7737 9.40706 10.5899C9.22674 10.4061 9.14233 10.1488 9.17872 9.89398L9.36099 8.61761C9.41063 8.26204 9.57477 7.93232 9.82856 7.67837C10.671 6.83555 12.7297 4.77675 14.4888 3.01808Z" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Edit Product</span>
            </button>
            <button type="button" class="product-details-action-btn product-details-history-btn" id="product-details-history-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M10.0042 6.66895V17.1802" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M5.00195 7.08676H7.50299" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M5.00195 10.0038H7.50299" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M5.00195 12.9217H7.50299" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12.5054 7.08676H15.0064" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12.5054 10.0038H15.0064" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12.5054 12.9217H15.0064" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M10.0041 17.5075C9.49287 16.4844 8.44671 15.8387 7.30298 15.8403H3.751C3.41947 15.8403 3.10152 15.7086 2.8671 15.4742C2.63267 15.2398 2.50098 14.9218 2.50098 14.5903V4.58498C2.50098 4.25345 2.63267 3.93551 2.8671 3.70108C3.10152 3.46666 3.41947 3.33496 3.751 3.33496H6.66971C7.55405 3.33496 8.40216 3.68626 9.02748 4.31158C9.6528 4.9369 10.0041 5.78501 10.0041 6.66935C10.0041 4.82782 11.497 3.33496 13.3385 3.33496H16.2572C16.5887 3.33496 16.9067 3.46666 17.1411 3.70108C17.3755 3.93551 17.5072 4.25345 17.5072 4.58498V14.5903C17.5072 15.2795 16.9494 15.8387 16.2602 15.8403H12.7052C11.5615 15.8387 10.5153 16.4844 10.0041 17.5075Z" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Purchase History</span>
            </button>
            <button type="button" class="product-details-action-btn product-details-print-btn" id="product-details-print-details-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M5.8335 6.66667V3.33333C5.8335 2.87333 6.20683 2.5 6.66683 2.5H13.3335C13.7935 2.5 14.1668 2.87333 14.1668 3.33333V6.66667" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M5.83333 14.167H4.16667C3.24583 14.167 2.5 13.4212 2.5 12.5003V8.33366C2.5 7.41283 3.24583 6.66699 4.16667 6.66699H15.8333C16.7542 6.66699 17.5 7.41283 17.5 8.33366V9.16699" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M5.8335 9.16667H6.66683" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M9.16683 17.5003H6.66683C6.20683 17.5003 5.8335 17.137 5.8335 16.6903V11.667H9.16683" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M17.2818 17.0622C17.161 17.0622 17.0635 17.1613 17.0635 17.2813C17.0635 17.4013 17.1618 17.4997 17.2818 17.4997C17.4018 17.4997 17.5002 17.4013 17.4993 17.2805C17.5002 17.1605 17.4027 17.0622 17.2818 17.0622" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M17.5002 14.583C15.7927 14.6205 14.621 15.7922 14.5835 17.4997" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M11.6665 17.5003C11.6748 16.7628 11.7998 16.0712 12.0232 15.4387C12.5948 13.8195 13.819 12.5962 15.4382 12.0237C16.0707 11.8003 16.7623 11.6753 17.4998 11.667" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Print Details</span>
            </button>
            <button type="button" class="product-details-action-btn product-details-print-barcode-btn" id="product-details-print-barcode-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M17.0836 7.89801V4.99967C17.0836 4.07884 16.3377 3.33301 15.4169 3.33301H12.5186" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M7.4815 3.33301H4.58317C3.66234 3.33301 2.9165 4.07884 2.9165 4.99967V7.89801" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2.9165 12.1016V14.9999C2.9165 15.9207 3.66234 16.6666 4.58317 16.6666H7.4815" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12.5186 16.6666H15.4169C16.3377 16.6666 17.0836 15.9207 17.0836 14.9999V12.1016" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M8.77963 13.3042C8.7959 13.3205 8.7959 13.3468 8.77963 13.3631C8.76335 13.3794 8.73697 13.3794 8.7207 13.3631C8.70443 13.3468 8.70443 13.3205 8.7207 13.3042C8.73697 13.2879 8.76335 13.2879 8.77963 13.3042" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M11.2796 13.3042C11.2959 13.3205 11.2959 13.3468 11.2796 13.3631C11.2634 13.3794 11.237 13.3794 11.2207 13.3631C11.2044 13.3468 11.2044 13.3205 11.2207 13.3042C11.237 13.2879 11.2634 13.2879 11.2796 13.3042" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M13.7502 6.66699V13.3337" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M6.25016 6.66699V13.3337" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M11.2502 6.66699V10.8337" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M8.75016 6.66699V10.8337" stroke="white" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Print Barcode</span>
            </button>
        </div>
      </div>
    </div>
</div>

<!-- Add Product Modal -->
<div id="add-product-modal" tabindex="-1" role="dialog" aria-labelledby="addProductModalLabel" aria-hidden="true" class="modal fade text-left">
    <div class="add-product-modal-backdrop"></div>
    <div class="add-product-modal-container">
        <div class="add-product-modal-content">
            <!-- Modal Header -->
            <div class="add-product-modal-header">
                <h5 class="add-product-modal-title">Add New Product</h5>
                <button type="button" class="add-product-modal-close" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <!-- Steps Banner -->
            <div class="add-product-steps-banner">
                <div class="add-product-step-item">
                    <div class="add-product-step-number">1</div>
                    <span class="add-product-step-text">About the Product</span>
                </div>
                <div class="add-product-step-item">
                    <div class="add-product-step-number">2</div>
                    <span class="add-product-step-text">Product Groupings</span>
                </div>
                <div class="add-product-step-item">
                    <div class="add-product-step-number">3</div>
                    <span class="add-product-step-text">Price And Tax</span>
                </div>
                <div class="add-product-step-item">
                    <div class="add-product-step-number">4</div>
                    <span class="add-product-step-text">Advanced Options</span>
                </div>
            </div>
            
            <!-- Step 1: About the Product -->
            <div class="add-product-step-content" id="step-1">
                <form class="add-product-form">
                    <div class="add-product-form-group">
                        <label class="add-product-label">Product Type*</label>
                        <select name="type" required class="add-product-select form-control selectpicker">
                            <option value="standard">Standard</option>
                            <option value="combo">Combo</option>
                            <option value="digital">Digital</option>
                            <option value="service">Service</option>
                        </select>
                    </div>
                    
                    <div class="add-product-form-group">
                        <label class="add-product-label">Product Name*</label>
                        <input type="text" name="name" class="add-product-input" required>
                    </div>
                    
                    <div class="add-product-form-group">
                        <label class="add-product-label">Product Code*</label>
                        <div class="add-product-code-wrapper">
                            <input type="text" name="code" class="add-product-input" required>
                            <button type="button" id="genbutton-modal" class="add-product-generate-btn" title="{{__('db.Generate')}}">
                                <i class="fa fa-refresh"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="add-product-form-group">
                        <label class="add-product-label">Barcode Symbology*</label>
                        <select name="barcode_symbology" required class="add-product-select form-control selectpicker">
                            <option value="C128">Code 128</option>
                            <option value="C39">Code 39</option>
                            <option value="UPCA">UPC-A</option>
                            <option value="UPCE">UPC-E</option>
                            <option value="EAN8">EAN-8</option>
                            <option value="EAN13">EAN-13</option>
                        </select>
                    </div>
                    
                    <div class="add-product-form-group">
                        <div class="add-product-photos-container">
                            <div class="add-product-photos-header">
                                <p class="add-product-photos-title">Product Photos</p>
                                <button type="button" class="add-product-photos-clear-all" id="clear-all-photos" style="display: none;">Clear All</button>
                            </div>
                            <div class="add-product-photos-grid" id="product-photos-grid">
                                <!-- Images will be dynamically added here -->
                                <div class="add-product-photo-placeholder" id="add-photo-placeholder">
                                    <input type="file" name="image[]" class="add-product-file-input" multiple accept="image/*" id="product-images-input">
                                    <div class="add-product-photo-placeholder-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                            <path d="M16 22V10" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round"/>
                                            <path d="M10 16H22" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round"/>
                                            <rect x="4" y="4" width="24" height="24" rx="4" stroke="#6A7282" stroke-width="1.5"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="add-product-form-group">
                        <label class="add-product-label">Product Details</label>
                        <textarea name="product_details" class="add-product-textarea" rows="4" placeholder="Enter product details..."></textarea>
                    </div>
                    
                    <!-- Product Variants Section -->
                    <div class="add-product-variant-section">
                        <div class="add-product-variant-toggle-wrapper">
                            <label class="add-product-variant-toggle-label">
                                <input type="checkbox" name="is_variant" id="is-variant-modal" value="1" class="add-product-variant-toggle-checkbox">
                                <span class="add-product-variant-toggle-slider"></span>
                            </label>
                            <div class="add-product-variant-toggle-content">
                                <div class="add-product-variant-toggle-title">Enable product variants</div>
                                <div class="add-product-variant-toggle-description">Check this if this product has choosable variations</div>
                            </div>
                        </div>
                        
                        <div class="add-product-variant-container" id="variant-container-modal" style="display: none;">
                            <div class="add-product-variant-input-section" id="variant-input-section-modal">
                                <!-- Variant items will be dynamically added here -->
                            </div>
                            <div class="add-product-variant-add-section">
                                <button type="button" class="add-product-variant-add-btn" id="add-more-variant-modal">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path d="M8 3V13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                        <path d="M3 8H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                    <span>Add More Variant</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Step 2: Product Groupings -->
            <div class="add-product-step-content" id="step-2" style="display: none;">
                <form class="add-product-form">
                    <div class="add-product-form-group">
                        <label class="add-product-label">Category*</label>
                        <div class="add-product-select-wrapper">
                            <select name="category_id" required class="add-product-select form-control selectpicker" data-live-search="true" data-live-search-style="begins" title="Select Category...">
                                @foreach($lims_category_list as $category)
                                    <option value="{{$category->id}}">{{$category->name}}</option>
                                @endforeach
                            </select>
                            <button type="button" class="add-product-add-btn category-model" data-toggle="modal" data-target="#category-modal">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M8 2V14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                    <path d="M14 8H2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <div class="add-product-form-group">
                        <label class="add-product-label">Brand</label>
                        <div class="add-product-select-wrapper">
                            <select name="brand_id" class="add-product-select form-control selectpicker" data-live-search="true" data-live-search-style="begins" title="Select Brand...">
                                @foreach($lims_brand_list as $brand)
                                    <option value="{{$brand->id}}">{{$brand->title}}</option>
                                @endforeach
                            </select>
                            <button type="button" class="add-product-add-btn" data-toggle="modal" data-target="#addBrand">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M8 2V14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                    <path d="M14 8H2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <div class="add-product-form-group" id="unit-id-section-modal">
                        <label class="add-product-label">Product Unit*</label>
                        <div class="add-product-select-wrapper">
                            <select name="unit_id" required class="add-product-select form-control selectpicker" title="Select Product Unit...">
                                <option value="" disabled selected>Select Product Unit...</option>
                                @foreach($lims_unit_list as $unit)
                                    @if($unit->base_unit==null)
                                        <option value="{{$unit->id}}">{{$unit->unit_name}}</option>
                                    @endif
                                @endforeach
                            </select>
                            <button type="button" class="add-product-add-btn" data-toggle="modal" data-target="#add-unit-modal">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M8 2V14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                    <path d="M14 8H2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <div class="add-product-form-group" id="sale-unit-section-modal" style="display: none;">
                        <label class="add-product-label">Sale Unit</label>
                        <select name="sale_unit_id" class="add-product-select form-control selectpicker" title="Select Sale Unit...">
                        </select>
                    </div>

                    <div class="add-product-form-group" id="purchase-unit-section-modal" style="display: none;">
                        <label class="add-product-label">Purchase Unit</label>
                        <select name="purchase_unit_id" class="add-product-select form-control selectpicker" title="Select Purchase Unit...">
                        </select>
                    </div>
                </form>
            </div>
            
            <!-- Step 3: Price And Tax -->
            <div class="add-product-step-content" id="step-3" style="display: none;">
                <form class="add-product-form">
                    <div class="add-product-form-group" id="cost-section-modal">
                        <label class="add-product-label">Product Cost*</label>
                        <input type="number" name="cost" class="add-product-input" step="any" required>
                    </div>
                    
                    <div class="add-product-form-group">
                        <label class="add-product-label">Product Price*</label>
                        <input type="number" name="price" class="add-product-input" step="any" required>
                    </div>
                    
                    <div class="add-product-form-group">
                        <label class="add-product-label">Wholesale Price</label>
                        <input type="number" name="wholesale_price" class="add-product-input" step="any">
                    </div>
                    
                    <div class="add-product-form-group">
                        <label class="add-product-label">Daily Sale Objective</label>
                        <input type="number" name="daily_sale_objective" class="add-product-input" step="any">
                    </div>

                    <div class="add-product-form-group" id="qty-section-modal">
                        <label class="add-product-label">{{ __('db.Quantity') }}</label>
                        <input type="number" name="qty" class="add-product-input" step="any" value="0" min="0">
                    </div>

                    <div class="add-product-form-group" id="alert-qty-section-modal">
                        <label class="add-product-label">Alert Quantity</label>
                        <input type="number" name="alert_quantity" class="add-product-input" step="any">
                    </div>

                    <div class="add-product-form-group">
                        <label class="add-product-toggle-label">
                            <input type="checkbox" name="is_diffPrice" id="is-diffPrice-modal" value="1" class="add-product-toggle">
                            <span class="add-product-toggle-slider"></span>
                            <span class="add-product-toggle-text">Warehouse pricing differentiations</span>
                        </label>
                    </div>
                    
                    <div class="add-product-form-group" id="diffPrice-section-modal" style="display: none;">
                        <div class="add-product-warehouse-pricing">
                            <table class="add-product-warehouse-table">
                                <thead>
                                    <tr>
                                        <th>Warehouse</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lims_warehouse_list as $warehouse)
                                    <tr>
                                        <td>
                                            <input type="hidden" name="warehouse_id[]" value="{{$warehouse->id}}">
                                            {{$warehouse->name}}
                                        </td>
                                        <td>
                                            <input type="number" name="diff_price[]" class="add-product-input" step="any">
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="add-product-form-group">
                        <label class="add-product-toggle-label">
                            <input type="checkbox" name="promotion" id="promotion-modal" value="1" class="add-product-toggle">
                            <span class="add-product-toggle-slider"></span>
                            <span class="add-product-toggle-text">Promotional Price</span>
                        </label>
                    </div>
                    
                    <div id="promotion-section-modal" style="display: none;">
                        <div class="add-product-form-group">
                            <label class="add-product-label">Promotional Price</label>
                            <input type="number" name="promotion_price" class="add-product-input" step="any">
                        </div>
                        
                        <div class="add-product-form-group">
                            <label class="add-product-label">Promotion Starts</label>
                            <input type="text" name="starting_date" id="starting_date-modal" class="add-product-input">
                        </div>
                        
                        <div class="add-product-form-group">
                            <label class="add-product-label">Promotion Ends</label>
                            <input type="text" name="ending_date" id="ending_date-modal" class="add-product-input">
                        </div>
                    </div>
                    
                    <div class="add-product-form-group">
                        <label class="add-product-label">Tax</label>
                        <div class="add-product-select-wrapper">
                            <select name="tax_id" class="add-product-select form-control selectpicker" title="Select Tax...">
                                <option value="">No Tax</option>
                                @foreach($lims_tax_list as $tax)
                                    <option value="{{$tax->id}}">{{$tax->name}}</option>
                                @endforeach
                            </select>
                            <button type="button" class="add-product-add-btn" data-toggle="modal" data-target="#addTax">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M8 2V14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                    <path d="M14 8H2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <div class="add-product-form-group">
                        <label class="add-product-label">Tax Method</label>
                        <div class="add-product-radio-group">
                            <label class="add-product-radio-label">
                                <input type="radio" name="tax_method" value="1" checked class="add-product-radio">
                                <span class="add-product-radio-text">Exclusive</span>
                            </label>
                            <label class="add-product-radio-label">
                                <input type="radio" name="tax_method" value="2" class="add-product-radio">
                                <span class="add-product-radio-text">Inclusive</span>
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Step 4: Advanced Options -->
            <div class="add-product-step-content" id="step-4" style="display: none;">
                <form class="add-product-form">
                    <!-- Warranty Field -->
                    <div class="add-product-form-group">
                        <label class="add-product-label">{{ __('db.Warranty') }}</label>
                        <div class="add-product-warranty-wrapper">
                            <input type="number" name="warranty" min="1" class="add-product-input add-product-warranty-amount" placeholder="Amount, eg: 1">
                            <select name="warranty_type" class="add-product-select form-control selectpicker add-product-warranty-type">
                                <option value="days">{{ __('db.Days') }}</option>
                                <option value="months" selected>{{ __('db.Months') }}</option>
                                <option value="years">{{ __('db.Years') }}</option>
                            </select>
                        </div>
                    </div>

                    <!-- Guarantee Field -->
                    <div class="add-product-form-group">
                        <label class="add-product-label">{{ __('db.Guarantee') }}</label>
                        <div class="add-product-warranty-wrapper">
                            <input type="number" name="guarantee" min="1" class="add-product-input add-product-warranty-amount" placeholder="Amount, eg: 1">
                            <select name="guarantee_type" class="add-product-select form-control selectpicker add-product-warranty-type">
                                <option value="days">{{ __('db.Days') }}</option>
                                <option value="months" selected>{{ __('db.Months') }}</option>
                                <option value="years">{{ __('db.Years') }}</option>
                            </select>
                        </div>
                    </div>

                    <!-- Feature this product Toggle -->
                    <div class="add-product-variant-toggle-wrapper">
                        <label class="add-product-variant-toggle-label">
                            <input type="checkbox" name="featured" value="1" class="add-product-variant-toggle-checkbox">
                            <span class="add-product-variant-toggle-slider"></span>
                        </label>
                        <div class="add-product-variant-toggle-content">
                            <div class="add-product-variant-toggle-title">{{ __('db.Featured') }}</div>
                            <div class="add-product-variant-toggle-description">{{ __('db.Featured product will be displayed in POS') }}</div>
                        </div>
                    </div>

                    <!-- Embedded barcode Toggle -->
                    <div class="add-product-variant-toggle-wrapper">
                        <label class="add-product-variant-toggle-label">
                            <input type="checkbox" name="is_embeded" value="1" class="add-product-variant-toggle-checkbox">
                            <span class="add-product-variant-toggle-slider"></span>
                        </label>
                        <div class="add-product-variant-toggle-content">
                            <div class="add-product-variant-toggle-title">{{ __('db.Embedded Barcode') }}</div>
                            <div class="add-product-variant-toggle-description">{{ __('db.Check this if this product will be used in weight scale machine') }}</div>
                        </div>
                    </div>

                    <!-- Initial stock Toggle -->
                    <div class="add-product-variant-toggle-wrapper" id="stock-section">
                        <label class="add-product-variant-toggle-label">
                            <input type="checkbox" name="is_initial_stock" value="1" class="add-product-variant-toggle-checkbox" id="is-initial-stock">
                            <span class="add-product-variant-toggle-slider"></span>
                        </label>
                        <div class="add-product-variant-toggle-content">
                            <div class="add-product-variant-toggle-title" style="opacity: 0.25;">{{ __('db.Initial Stock') }}</div>
                            <div class="add-product-variant-toggle-description">{{ __('db.This feature will not work for product with variants and batches') }}</div>
                        </div>
                    </div>

                    <!-- IMEI or Serial Numbers Toggle -->
                    <div class="add-product-variant-toggle-wrapper">
                        <label class="add-product-variant-toggle-label">
                            <input type="checkbox" name="is_imei" value="1" class="add-product-variant-toggle-checkbox" id="is-imei">
                            <span class="add-product-variant-toggle-slider"></span>
                        </label>
                        <div class="add-product-variant-toggle-content">
                            <div class="add-product-variant-toggle-title">{{ __('db.This product has IMEI or Serial numbers') }}</div>
                            <div class="add-product-variant-toggle-description">Check this if this product has IMEI or Serial Numbers</div>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Footer with Navigation Buttons -->
            <div class="add-product-modal-footer">
                <button type="button" class="add-product-back-btn" id="add-product-back-btn" style="display: none;">Back</button>
                <button type="button" class="add-product-continue-btn" id="add-product-continue-btn">Continue</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Product Modal -->
<div id="edit-product-modal" tabindex="-1" role="dialog" aria-labelledby="editProductModalLabel" aria-hidden="true" class="modal fade text-left">
    <div class="add-product-modal-backdrop"></div>
    <div class="add-product-modal-container">
        <div class="add-product-modal-content" id="edit-modal-content">
            <!-- Content will be loaded dynamically -->
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Brand Create Modal -->
<div id="addBrand" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form id="brand-form">
        <div class="modal-header">
          <h5 id="exampleModalLabel" class="modal-title">{{__('db.Add Brand')}}</h5>
          <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
        </div>
        <div class="modal-body">
          <p class="italic"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
            <div class="form-group">
                <label>{{__('db.Title')}} *</label>
                <input type="text" name="title" class="form-control" placeholder="{{ __('db.Type brand title') }}" required>
            </div>
            <div class="form-group">
                <label>{{__('db.Image')}}</label>
                <input type="file" name="image" class="form-control">
            </div>
            @if(in_array('ecommerce',explode(',',$general_setting->modules)) || in_array('restaurant',explode(',',$general_setting->modules)))
            <div class="row">
                <div class="col-md-12 mt-3">
                    <h6><strong>{{ __('For SEO') }}</strong></h6>
                    <hr>
                </div>
                <div class="col-md-12 form-group">
                    <label>{{ __('Meta Title') }}</label>
                    <input type="text" name="page_title" class="form-control" placeholder="{{ __('db.Meta Title') }}">
                </div>
                <div class="col-md-12 form-group">
                    <label>{{ __('Meta Description') }}</label>
                    <input type="text" name="short_description" class="form-control" placeholder="{{ __('db.Meta Description') }}">
                </div>
            </div>
            @endif
            <div class="brand-submit-btn-container">
                <input type="hidden" name="ajax" value="1">
                <button type="button" class="brand-submit-btn">Submit</button>
            </div>
        </div>
        </form>
      </div>
    </div>
</div>

<!-- Tax Create Modal -->
<div id="addTax" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            {!! Form::open(['route' => 'tax.store', 'method' => 'post', 'id' => 'tax-form']) !!}
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Add Tax')}}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                <p class="italic"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
                <form>
                    <div class="form-group">
                        <label>{{__('db.Tax Name')}} *</label>
                        {{Form::text('name',null,array('required' => 'required', 'class' => 'form-control'))}}
                    </div>
                    <div class="form-group">
                        <label>{{__('db.Rate')}}(%) *</label>
                        {{Form::number('rate',null,array('required' => 'required', 'class' => 'form-control', 'step' => 'any'))}}
                    </div>
                    <input type="hidden" name="ajax" value="1">
                    <button type="button" class="btn btn-primary tax-submit-btn">Submit</button>
                </form>
            </div>
            {{ Form::close() }}
      </div>
    </div>
</div>

<!-- Add Unit Modal -->
<div id="add-unit-modal" tabindex="-1" role="dialog" aria-labelledby="addUnitModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="unit-form" style="width: 100%;">
                <div class="modal-header">
                    <h5 id="addUnitModalLabel" class="modal-title">{{__('db.Add Unit')}}</h5>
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
                    <p class="italic" style="color: #6A7282; font-size: 12px; margin-bottom: 20px;">
                        {{__('db.The field labels marked with * are required input fields')}}.
                    </p>
                    <div class="form-group mb-3" style="width: 100%;">
                        <label class="add-unit-label" style="font-weight: 500; font-size: 14px; color: #030712; margin-bottom: 8px; display: block;">{{__('db.Code')}} *</label>
                        <input type="text" name="unit_code" class="form-control" placeholder="Type unit code" required style="border-radius: 8px; border: 1px solid #E5E7EB; padding: 10px 14px; width:100%;">
                    </div>
                    <div class="form-group mb-3" style="width: 100%;">
                        <label class="add-unit-label" style="font-weight: 500; font-size: 14px; color: #030712; margin-bottom: 8px; display: block;">{{__('db.name')}} *</label>
                        <input type="text" name="unit_name" class="form-control" placeholder="Type unit name" required style="border-radius: 8px; border: 1px solid #E5E7EB; padding: 10px 14px; width:100%;">
                    </div>
                    <div class="form-group mb-3" style="width: 100%;">
                        <label class="add-unit-label" style="font-weight: 500; font-size: 14px; color: #030712; margin-bottom: 8px; display: block;">{{__('db.Base Unit')}}</label>
                        <select class="form-control selectpicker" name="base_unit" id="base_unit_ajax" title="Select Base Unit..." style="width: 100%;">
                            <option value="">No Base Unit</option>
                            @foreach($lims_unit_list as $unit)
                                @if($unit->base_unit==null)
                                    <option value="{{$unit->id}}">{{$unit->unit_name}}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div id="operator-section-ajax" style="display: none; width: 100%;">
                        <div class="form-group mb-3" style="width: 100%;">
                            <label class="add-unit-label" style="font-weight: 500; font-size: 14px; color: #030712; margin-bottom: 8px; display: block;">{{__('db.Operator')}}</label>
                            <select name="operator" class="form-control selectpicker" style="width: 100%;">
                                <option value="*">*</option>
                                <option value="/">/</option>
                            </select>
                        </div>
                        <div class="form-group mb-3" style="width: 100%;">
                            <label class="add-unit-label" style="font-weight: 500; font-size: 14px; color: #030712; margin-bottom: 8px; display: block;">{{__('db.Operation Value')}}</label>
                            <input type="number" name="operation_value" class="form-control" placeholder="Type operation value" step="any" style="border-radius: 8px; border: 1px solid #E5E7EB; padding: 10px 14px; width:100%;">
                        </div>
                        <div class="conversion-examples" style="background: #F9FAFB; border-radius: 8px; padding: 12px; margin-top: 16px; border: 1px dashed #D1D5DB;">
                            <p style="font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 8px;">Example conversions:</p>
                            <p style="font-size: 12px; color: #6B7280; margin-bottom: 4px;">1 Dozen = 1*12 Piece</p>
                            <p style="font-size: 12px; color: #6B7280; margin: 0;">1 Gram = 1/1000 KG</p>
                        </div>
                    </div>
                    <div class="unit-submit-btn-container" style="margin-top: 24px;">
                        <button type="button" class="unit-submit-btn" style="width: 100%; height: 44px; background: #2D71F8; color: #fff; border: none; border-radius: 8px; font-weight: 500; transition: background 0.2s;">{{__('db.submit')}}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
    function toggleProductCard(headerElement) {
        const card = headerElement.closest('.product-card-mobile');
        const isExpanded = card.classList.contains('expanded');

        // Close any open action menus
        // document.querySelectorAll('.product-card-actions-menu').forEach(menu => {
        //     menu.style.display = 'none';
        // });

        if (isExpanded) {
            card.classList.remove('expanded');
            headerElement.classList.remove('expanded');
        } else {
            card.classList.add('expanded');
            headerElement.classList.add('expanded');
        }
    }

    function openMobileBottomSheet(id) {
        $(`#${id}`).addClass('show');
        $('body').css('overflow', 'hidden');
    }

    function closeMobileBottomSheet(id) {
        $(`#${id}`).removeClass('show');
        if ($('.mobile-bottom-sheet.show').length === 0) {
            $('body').css('overflow', '');
        }
    }

    $('.mobile-bottom-sheet-overlay, .mobile-bottom-sheet-close').on('click', function() {
        closeMobileBottomSheet($(this).closest('.mobile-bottom-sheet').attr('id'));
    });

    function toggleProductCardActions(buttonElement) {
        event.stopPropagation();
        
        if (window.innerWidth <= 767) {
            const actionsMenu = $(buttonElement).next('.product-card-actions-menu');
            const actionsHtml = actionsMenu.html();
            $('#mobile-actions-container').html(actionsHtml);
            
            // Re-bind click events for the items in the drawer
            $('#mobile-actions-container .product-action-view-mobile').on('click', function() {
                var product = $(this).data('product');
                var image = $(this).data('image');
                closeMobileBottomSheet('mobile-product-actions-drawer');
                productDetails(product, image);
            });

            // Handle delete confirmation in drawer
            $('#mobile-actions-container form button').filter(function() {
                return $(this).text().trim().toLowerCase() === 'delete';
            }).on('click', function(e) {
                e.preventDefault();
                const form = $(this).closest('form');
                closeMobileBottomSheet('mobile-product-actions-drawer');
                openMobileConfirmDelete(form);
            });

            openMobileBottomSheet('mobile-product-actions-drawer');
        } else {
            const menu = buttonElement.nextElementSibling;
            const isVisible = menu.style.display === 'block';

            document.querySelectorAll('.product-card-actions-menu').forEach(m => {
                m.style.display = 'none';
            });

            if (!isVisible) {
                menu.style.display = 'block';
                setTimeout(() => {
                    const closeMenu = (e) => {
                        if (!menu.contains(e.target) && !buttonElement.contains(e.target)) {
                            menu.style.display = 'none';
                            document.removeEventListener('click', closeMenu);
                        }
                    };
                    document.addEventListener('click', closeMenu);
                }, 0);
            }
        }
    }

    function openMobileConfirmDelete(form) {
        openMobileBottomSheet('mobile-delete-confirm-drawer');
        $('#confirm-delete-mobile-btn').off('click').on('click', function() {
            form.submit();
        });
    }

    $(document).on('click', '.product-action-view-mobile', function(e) {
        e.stopPropagation();
        var product = $(this).data('product');
        var image = $(this).data('image');
        $(this).closest('.product-card-actions-menu').hide();
        productDetails(product, image);
    });

    // Function to load edit product form
    function loadEditProductForm(productId) {
        // Show loading spinner
        $('#edit-modal-content').html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></div>');

        // Load the edit form content via AJAX
        $.ajax({
            type: 'GET',
            url: '/products/' + productId + '/edit',
            success: function(response) {
                // Extract the form content from the response
                var $response = $(response);
                var cardBody = $response.find('.card-body');
                var form = cardBody.find('form').first();
                
                // If form not found, try to find it differently
                if (form.length === 0) {
                    form = $response.find('form').first();
                }
                
                // If still no form, create a wrapper
                if (form.length === 0) {
                    var bodyContent = cardBody.length ? cardBody.html() : $response.html();
                    form = $('<div>').html(bodyContent);
                }

                // Organize fields into steps and apply proper styling
                var step1Fields = [];
                var step2Fields = [];
                var step3Fields = [];
                var step4Fields = [];
                
                // Function to apply styling classes to a field group
                function styleFieldGroup($group) {
                    // Apply form-group class
                    $group.addClass('add-product-form-group').removeClass('form-group');
                    
                    // Style labels
                    $group.find('label').each(function() {
                        var $label = $(this);
                        $label.addClass('add-product-label');
                    });
                    
                    // Style inputs
                    $group.find('input[type="text"], input[type="number"], input[type="email"]').each(function() {
                        var $input = $(this);
                        if (!$input.hasClass('add-product-input')) {
                            $input.addClass('add-product-input');
                        }
                    });
                    
                    // Style textareas
                    $group.find('textarea').each(function() {
                        var $textarea = $(this);
                        if (!$textarea.hasClass('add-product-textarea')) {
                            $textarea.addClass('add-product-textarea');
                        }
                    });
                    
                    // Style selects - wrap in select-wrapper if needed
                    $group.find('select').each(function() {
                        var $select = $(this);
                        var name = $select.attr('name');
                        if (!$select.hasClass('add-product-select')) {
                            $select.addClass('add-product-select');
                        }
                        // If select doesn't have a wrapper, add one
                        var $wrapper = $select.parent().hasClass('add-product-select-wrapper') ? $select.parent() : null;
                        if (!$wrapper) {
                            $wrapper = $('<div>').addClass('add-product-select-wrapper');
                            $select.wrap($wrapper);
                            $wrapper = $select.parent();
                        }
                        
                        // Add + buttons if missing for Category, Brand, and Unit
                        if (name === 'category_id' && $wrapper.find('.add-product-add-btn').length === 0) {
                            $wrapper.append('<button type="button" class="add-product-add-btn" data-toggle="modal" data-target="#category-modal"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 2V14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M14 8H2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></button>');
                        } else if (name === 'brand_id' && $wrapper.find('.add-product-add-btn').length === 0) {
                            $wrapper.append('<button type="button" class="add-product-add-btn" data-toggle="modal" data-target="#addBrand"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 2V14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M14 8H2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></button>');
                        } else if (name === 'unit_id' && $wrapper.find('.add-product-add-btn').length === 0) {
                            $wrapper.append('<button type="button" class="add-product-add-btn" data-toggle="modal" data-target="#add-unit-modal"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 2V14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M14 8H2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></button>');
                        }
                    });
                    
                    return $group;
                }
                
                // Function to categorize a field into a step
                function categorizeField($field, $group) {
                    var inputName = ($field.attr('name') || '').toLowerCase();
                    var inputId = ($field.attr('id') || '').toLowerCase();
                    var label = ($group.find('label').first().text() || '').toLowerCase();
                    var allText = (label + ' ' + inputName + ' ' + inputId).toLowerCase();
                    
                    // Step 1: About the Product (type, name, code, barcode, image, product_details, variants)
                    var step1Patterns = ['type', 'name', 'code', 'barcode', 'image', 'product_details', 'variant', 'is_variant', 
                                        'product type', 'product name', 'product code', 'photo', 'details'];
                    for (var i = 0; i < step1Patterns.length; i++) {
                        if (inputName.includes(step1Patterns[i]) || label.includes(step1Patterns[i]) || allText.includes(step1Patterns[i])) {
                            return 1;
                        }
                    }
                    
                    if (inputName.includes('sale_unit') || inputName.includes('purchase_unit') || 
                        label.includes('sale unit') || label.includes('purchase unit')) {
                        return 2; 
                    }
                    
                    var step2Patterns = ['category', 'brand'];
                    var isUnit = inputName.includes('unit') || label.includes('unit');
                    
                    for (var i = 0; i < step2Patterns.length; i++) {
                        if (inputName.includes(step2Patterns[i]) || label.includes(step2Patterns[i]) || allText.includes(step2Patterns[i])) {
                            return 2;
                        }
                    }
                    if (isUnit && !inputName.includes('sale_unit') && !inputName.includes('purchase_unit')) {
                        return 2;
                    }
                    
                    // Step 3: Price And Tax (cost, price, wholesale, daily_sale, diff_price, promotion, tax)
                    var step3Patterns = ['cost', 'price', 'daily_sale', 'diff_price', 'promotion', 'tax', 'warehouse', 
                                        'starting_date', 'ending_date', 'discount', 'shipping', 'wholesale', 'alert'];
                    for (var i = 0; i < step3Patterns.length; i++) {
                        if (inputName.includes(step3Patterns[i]) || label.includes(step3Patterns[i]) || allText.includes(step3Patterns[i])) {
                            return 3;
                        }
                    }
                    
                    // Step 4: Advanced Options (warranty, guarantee, featured, embedded, initial_stock, imei)
                    var step4Patterns = ['warranty', 'guarantee', 'featured', 'embeded', 'initial_stock', 'is_imei', 
                                       'embedded', 'initial', 'imei', 'serial'];
                    for (var i = 0; i < step4Patterns.length; i++) {
                        if (inputName.includes(step4Patterns[i]) || label.includes(step4Patterns[i]) || allText.includes(step4Patterns[i])) {
                            return 4;
                        }
                    }
                    
                    // Default to step 1 if unsure
                    return 1;
                }
                
                // Find all form groups - handle both .form-group and nested structures
                var allFormGroups = [];
                var processedFields = new Set();
                
                // First, try to find direct .form-group elements
                form.find('.form-group').each(function() {
                    var $group = $(this);
                    var $field = $group.find('input, select, textarea').not('[type="hidden"]').first();
                    if ($field.length > 0) {
                        var fieldId = $field.attr('name') || $field.attr('id') || '';
                        if (fieldId && !processedFields.has(fieldId)) {
                            allFormGroups.push($group);
                            processedFields.add(fieldId);
                        }
                    }
                });
                
                // If no .form-group found, look for rows with form fields
                if (allFormGroups.length === 0) {
                    form.find('.row').each(function() {
                        var $row = $(this);
                        $row.find('.col-md-6, .col-md-12, .col-md-4, .col-md-3, .col-md-8, .col-sm-6, .col-sm-12').each(function() {
                            var $col = $(this);
                            var $field = $col.find('input, select, textarea').not('[type="hidden"]').first();
                            if ($field.length > 0) {
                                var fieldId = $field.attr('name') || $field.attr('id') || '';
                                if (fieldId && !processedFields.has(fieldId)) {
                                    allFormGroups.push($col);
                                    processedFields.add(fieldId);
                                }
                            }
                        });
                    });
                }
                
                // If still no groups, find inputs directly and wrap them
                if (allFormGroups.length === 0) {
                    form.find('input, select, textarea').not('[type="hidden"]').not('[type="submit"]').not('[type="button"]').each(function() {
                        var $field = $(this);
                        var fieldId = $field.attr('name') || $field.attr('id') || '';
                        if (fieldId && !processedFields.has(fieldId)) {
                            // Find the closest container that might have a label
                            var $container = $field.closest('div');
                            if ($container.length && $container.find('label').length > 0) {
                                allFormGroups.push($container);
                            } else {
                                // Create a minimal container
                                allFormGroups.push($field.parent());
                            }
                            processedFields.add(fieldId);
                        }
                    });
                }
                
                // Process each form group
                allFormGroups.forEach(function($group) {
                    $group = $($group);
                    var $field = $group.find('input, select, textarea').not('[type="hidden"]').not('[type="submit"]').not('[type="button"]').first();
                    
                    if ($field.length === 0) return;
                    
                    var fieldName = $field.attr('name') || '';
                    // Skip CSRF token, method fields, and sale/purchase unit fields
                    if (fieldName === '_token' || fieldName === '_method') return;
                    if (fieldName.includes('sale_unit') || fieldName.includes('purchase_unit')) return; // Skip sale/purchase unit fields
                    
                    // Clone the group to avoid modifying the original
                    var $clonedGroup = $group.clone();
                    
                    // Style the group - make it full width
                    var $styledGroup = styleFieldGroup($clonedGroup);
                    $styledGroup.addClass('full-width'); // Add full-width class

                    // Special handling for toggle fields - restructure them
                    var $toggleWrapper = $styledGroup.find('.add-product-variant-toggle-wrapper');
                    if ($toggleWrapper.length > 0) {
                        var $toggleLabel = $toggleWrapper.find('.add-product-variant-toggle-label');
                        var $toggleContent = $toggleWrapper.find('.add-product-variant-toggle-content');

                        if ($toggleLabel.length > 0 && $toggleContent.length > 0) {
                            // Create new structure: toggle label and title on same line
                            var $toggleRow = $('<div>').addClass('add-product-variant-toggle-row');
                            $toggleRow.append($toggleLabel.clone());
                            $toggleRow.append($toggleContent.find('.add-product-variant-toggle-title').clone());

                            // Keep description separate if it exists
                            var $description = $toggleContent.find('.add-product-variant-toggle-description');
                            if ($description.length > 0) {
                                $toggleWrapper.empty();
                                $toggleWrapper.append($toggleRow);
                                $toggleWrapper.append($description.clone());
                            } else {
                                $toggleWrapper.empty();
                                $toggleWrapper.append($toggleRow);
                            }
                        }
                    }

                    // Categorize the field
                    var step = categorizeField($field, $group);
                    
                    // Skip if step is 0 (sale/purchase unit fields)
                    if (step === 0) return;
                    
                    // Get the HTML - ensure it's properly formatted
                    var html = $styledGroup[0].outerHTML;
                    if (!html || html.trim() === '') {
                        // Fallback: create a proper structure
                        var $label = $group.find('label').first();
                        var labelText = $label.length ? $label.text() : '';
                        var $newGroup = $('<div>').addClass('add-product-form-group full-width');
                        if ($label.length) {
                            $newGroup.append($label.clone().addClass('add-product-label'));
                        }
                        $newGroup.append($field.clone());
                        html = $newGroup[0].outerHTML;
                    }
                    
                    // Add to appropriate step
                    if (step === 1) {
                        step1Fields.push(html);
                    } else if (step === 2) {
                        step2Fields.push(html);
                    } else if (step === 3) {
                        step3Fields.push(html);
                    } else if (step === 4) {
                        step4Fields.push(html);
                    }
                });
                
                // If no fields found, try a different approach - parse the entire form
                if (step1Fields.length === 0 && step2Fields.length === 0 && step3Fields.length === 0 && step4Fields.length === 0) {
                    // Find all inputs directly and create groups
                    form.find('input, select, textarea').each(function() {
                        var $field = $(this);
                        var name = $field.attr('name');
                        var type = $field.attr('type');
                        
                        // Skip hidden and submit buttons
                        if (type === 'hidden' || type === 'submit' || type === 'button' || !name) {
                            return;
                        }
                        
                        // Create a form group
                        var $group = $('<div>').addClass('add-product-form-group');
                        
                        // Add label if exists
                        var $label = $field.closest('div').find('label').first();
                        if ($label.length) {
                            var $newLabel = $label.clone().addClass('add-product-label');
                            $group.append($newLabel);
                        }
                        
                        // Clone and style the field
                        var $newField = $field.clone();
                        if (type === 'text' || type === 'number' || type === 'email') {
                            $newField.addClass('add-product-input');
                        } else if ($field.is('textarea')) {
                            $newField.addClass('add-product-textarea');
                        } else if ($field.is('select')) {
                            $newField.addClass('add-product-select form-control selectpicker');
                            var $wrapper = $('<div>').addClass('add-product-select-wrapper');
                            $newField.wrap($wrapper);
                        }
                        
                        $group.append($newField.parent());
                        
                        // Categorize
                        var step = categorizeField($field, $field.closest('div'));
                        var html = $group[0].outerHTML;
                        
                        if (step === 1) {
                            step1Fields.push(html);
                        } else if (step === 2) {
                            step2Fields.push(html);
                        } else if (step === 3) {
                            step3Fields.push(html);
                        } else if (step === 4) {
                            step4Fields.push(html);
                        }
                    });
                }

                // Get form action and method - use updateProduct route
                var formAction = '/products/update'; // Use the correct route
                var formMethod = 'POST';
                var csrfToken = form.find('input[name="_token"]').val() || $('meta[name="csrf-token"]').attr('content');
                var methodField = 'POST'; // The route uses POST, not PUT

                // Build modal content with steps structure
                var modalContent = `
                    <div class="add-product-modal-header">
                        <h5 class="add-product-modal-title">Edit Product</h5>
                        <button type="button" class="add-product-modal-close" data-dismiss="modal" aria-label="Close">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Steps Banner -->
                    <div class="add-product-steps-banner">
                        <div class="add-product-step-item active" data-step="1">
                            <div class="add-product-step-number">1</div>
                            <span class="add-product-step-text">About the Product</span>
                        </div>
                        <div class="add-product-step-item" data-step="2">
                            <div class="add-product-step-number">2</div>
                            <span class="add-product-step-text">Product Groupings</span>
                        </div>
                        <div class="add-product-step-item" data-step="3">
                            <div class="add-product-step-number">3</div>
                            <span class="add-product-step-text">Price And Tax</span>
                        </div>
                        <div class="add-product-step-item" data-step="4">
                            <div class="add-product-step-number">4</div>
                            <span class="add-product-step-text">Advanced Options</span>
                        </div>
                    </div>
                    
                    <!-- Step 1: About the Product -->
                    <div class="add-product-step-content" id="edit-step-1">
                        <form class="add-product-form" id="edit-product-form">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="id" value="${productId}">
                            ${step1Fields.join('')}
                        </form>
                    </div>
                    
                    <!-- Step 2: Product Groupings -->
                    <div class="add-product-step-content" id="edit-step-2" style="display: none;">
                        <form class="add-product-form">
                            ${step2Fields.join('')}
                        </form>
                    </div>
                    
                    <!-- Step 3: Price And Tax -->
                    <div class="add-product-step-content" id="edit-step-3" style="display: none;">
                        <form class="add-product-form">
                            ${step3Fields.join('')}
                        </form>
                    </div>
                    
                    <!-- Step 4: Advanced Options -->
                    <div class="add-product-step-content" id="edit-step-4" style="display: none;">
                        <form class="add-product-form">
                            ${step4Fields.join('')}
                        </form>
                    </div>
                    
                    <!-- Footer with Navigation Buttons -->
                    <div class="add-product-modal-footer">
                        <button type="button" class="add-product-back-btn" id="edit-product-back-btn" style="display: none;">Back</button>
                        <button type="button" class="add-product-continue-btn" id="edit-product-continue-btn">Continue</button>
                    </div>
                `;

                $('#edit-modal-content').html(modalContent);

                // Update form action
                if (formAction) {
                    $('#edit-product-form').attr('action', formAction);
                }

                // Apply styling to all fields in the modal and make them full width
                setTimeout(function() {
                    // Styling applied
                    
                    // Style all form groups and make them full width
                    $('#edit-product-modal .form-group, #edit-product-modal .add-product-form-group').each(function() {
                        var $group = $(this);
                        $group.addClass('add-product-form-group full-width');
                        
                        // Remove half-width class if exists
                        $group.removeClass('half-width');
                        
                        // Style labels
                        $group.find('label').not('.add-product-label').addClass('add-product-label');
                        
                        // Style text/number inputs
                        $group.find('input[type="text"], input[type="number"], input[type="email"]').not('.add-product-input').addClass('add-product-input');
                        
                        // Style textareas
                        $group.find('textarea').not('.add-product-textarea').addClass('add-product-textarea');
                        
                        // Style selects
                        $group.find('select').each(function() {
                            var $select = $(this);
                            // Style select
                            if (!$select.hasClass('add-product-select')) {
                                $select.addClass('add-product-select');
                            }
                            // Wrap select in wrapper if needed
                            if (!$select.parent().hasClass('add-product-select-wrapper')) {
                                var $wrapper = $('<div>').addClass('add-product-select-wrapper');
                                $select.wrap($wrapper);
                            }
                        });
                    });
                    
                    // Also style fields that might not be in .form-group
                    $('#edit-product-modal input[type="text"], #edit-product-modal input[type="number"]').not('.add-product-input').each(function() {
                        var $input = $(this);
                        if (!$input.closest('.add-product-form-group').length) {
                            var $group = $('<div>').addClass('add-product-form-group full-width');
                            $input.wrap($group);
                            $input.addClass('add-product-input');
                        }
                    });
                    
                    // Make single fields in rows full width
                    $('#edit-product-modal .row, #edit-product-modal .add-product-form-row').each(function() {
                        var $row = $(this);
                        var $formGroups = $row.find('.add-product-form-group, .form-group');
                        // If only one form group in the row, make it full width
                        if ($formGroups.length === 1) {
                            $formGroups.addClass('full-width');
                            $formGroups.css({
                                'width': '100%',
                                'max-width': '100%',
                                'flex': '1 1 100%'
                            });
                        }
                    });
                    
                    // Check each form group - if it's the only child of its parent row, make it full width
                    $('#edit-product-modal .add-product-form-group, #edit-product-modal .form-group').each(function() {
                        var $group = $(this);
                        var $parent = $group.parent();
                        
                        // Check if parent is a row/column structure
                        if ($parent.hasClass('row') || $parent.hasClass('col-md-6') || $parent.hasClass('col-md-12') || 
                            $parent.hasClass('col-md-4') || $parent.hasClass('col-md-3') || $parent.hasClass('col-sm-6') ||
                            $parent.hasClass('col-sm-12')) {
                            // Count siblings that are form groups
                            var siblings = $parent.find('.add-product-form-group, .form-group');
                            if (siblings.length === 1) {
                                $group.addClass('full-width');
                                $group.css({
                                    'width': '100%',
                                    'max-width': '100%',
                                    'flex': '1 1 100%'
                                });
                            }
                        }
                        
                        // If form group is directly in the form (not in a row), make it full width
                        if ($group.parent().hasClass('add-product-form')) {
                            $group.addClass('full-width');
                            $group.css({
                                'width': '100%',
                                'max-width': '100%',
                                'flex': '1 1 100%'
                            });
                        }
                    });
                    
                    // Restyle product code field to match add-product modal (wrapper + generate button)
                    var $codeGroup = $('#edit-product-modal .add-product-form-group:has(input[name="code"])');
                    if ($codeGroup.length) {
                        var $inputGroup = $codeGroup.find('.input-group');
                        if ($inputGroup.length) {
                            $inputGroup.addClass('add-product-code-wrapper').removeClass('input-group');
                            var $codeInput = $inputGroup.find('input[name="code"]');
                            $codeInput.addClass('add-product-input');
                            var $appendDiv = $inputGroup.find('.input-group-append');
                            var $genBtn = $appendDiv.length ? $appendDiv.find('button') : $inputGroup.find('button[type="button"]');
                            if ($genBtn.length) {
                                $genBtn.addClass('add-product-generate-btn').removeClass('btn btn-sm btn-default').attr('title', <?php echo json_encode(__('db.Generate')); ?>);
                                if ($appendDiv.length) {
                                    $genBtn.unwrap();
                                }
                            }
                        }
                    }

                    // Reinitialize selectpicker
                    $('#edit-product-modal .selectpicker').selectpicker('refresh');
                    $('#edit-product-modal .selectpicker').selectpicker('render');
                }, 100);

                // Initialize step navigation
                var currentStep = 1;
                var totalSteps = 4;

                function updateStepDisplay() {
                    // Hide all steps
                    $('.add-product-step-content').hide();
                    // Show current step
                    $('#edit-step-' + currentStep).show();
                    
                    // Update step indicators
                    $('.add-product-step-item').removeClass('active');
                    $('.add-product-step-item[data-step="' + currentStep + '"]').addClass('active');
                    
                    // Update navigation buttons
                    if (currentStep === 1) {
                        $('#edit-product-back-btn').hide();
                    } else {
                        $('#edit-product-back-btn').show();
                    }
                    
                    if (currentStep === totalSteps) {
                        $('#edit-product-continue-btn').text('Update Product');
                    } else {
                        $('#edit-product-continue-btn').text('Continue');
                    }
                }

                // Continue button handler
                $('#edit-product-continue-btn').off('click').on('click', function() {
                    if (currentStep < totalSteps) {
                        currentStep++;
                        updateStepDisplay();
                    } else {
                        // Submit the form - use the main form element
                        var $mainForm = $('#edit-product-form');
                        if ($mainForm.length === 0) {
                            $mainForm = $('#edit-product-modal form').first();
                        }
                        
                        // If form has action, use standard form submission
                        if (formAction && $mainForm.length) {
                        // Collect all data from all step forms into the main form
                        $('#edit-product-modal form').each(function() {
                            var $stepForm = $(this);
                            if ($stepForm.attr('id') !== 'edit-product-form') {
                                $stepForm.find('input, select, textarea').each(function() {
                                    var $field = $(this);
                                    var name = $field.attr('name');
                                    var type = $field.attr('type');
                                    var value = $field.val();
                                    
                                    // Process all fields
                                    
                                    if (name && type !== 'button' && type !== 'submit' && type !== 'hidden') {
                                        // Check if field already exists in main form
                                        var existingField = $mainForm.find('[name="' + name + '"]');
                                        if (existingField.length === 0) {
                                            // Clone and append to main form
                                            var clonedField = $field.clone();
                                            $mainForm.append(clonedField);
                                        } else {
                                            // Update existing field value
                                            if (type === 'checkbox' || type === 'radio') {
                                                existingField.prop('checked', $field.is(':checked'));
                                            } else {
                                                existingField.val(value);
                                            }
                                        }
                                    }
                                });
                            }
                        });
                            
                            // Submit the form normally (will handle file uploads and all fields)
                            $mainForm.off('submit').on('submit', function(e) {
                                e.preventDefault();
                                
                                var formData = new FormData(this);
                                
                                $.ajax({
                                    url: $(this).attr('action') || formAction,
                                    type: 'POST',
                                    data: formData,
                                    processData: false,
                                    contentType: false,
                                    success: function(response) {
                                        $('#edit-product-modal').modal('hide');
                                        if (typeof response === 'object' && response.redirect) {
                                            window.location.href = response.redirect;
                                        } else {
                                            location.reload();
                                        }
                                    },
                                    error: function(xhr) {
                                        var errorMsg = 'Error updating product. Please try again.';
                                        if (xhr.responseJSON && xhr.responseJSON.message) {
                                            errorMsg = xhr.responseJSON.message;
                                        } else if (xhr.responseText) {
                                            try {
                                                var errorData = JSON.parse(xhr.responseText);
                                                if (errorData.message) {
                                                    errorMsg = errorData.message;
                                                }
                                            } catch(e) {
                                                // Use default message
                                            }
                                        }
                                        alert(errorMsg);
                                    }
                                });
                            });
                            
                            $mainForm.submit();
                        } else {
                            // Fallback: manual form data collection
                            var formData = new FormData();
                            
                            // Collect all form data from all steps (excluding sale/purchase unit fields)
                            $('#edit-product-modal form').each(function() {
                                var $form = $(this);
                                $form.find('input, select, textarea').each(function() {
                                    var $field = $(this);
                                    var name = $field.attr('name');
                                    var type = $field.attr('type') || '';
                                    
                                    // Process all fields
                                    
                                    if (name && type !== 'button' && type !== 'submit') {
                                        if (type === 'file') {
                                            var files = $field[0].files;
                                            for (var i = 0; i < files.length; i++) {
                                                formData.append(name + '[]', files[i]);
                                            }
                                        } else if (type === 'checkbox') {
                                            if ($field.is(':checked')) {
                                                formData.append(name, $field.val() || '1');
                                            }
                                        } else if (type === 'radio') {
                                            if ($field.is(':checked')) {
                                                formData.append(name, $field.val());
                                            }
                                        } else {
                                            formData.append(name, $field.val() || '');
                                        }
                                    }
                                });
                            });
                            
                            // Submit via AJAX
                            $.ajax({
                                url: formAction || '/products/update',
                                type: 'POST',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function(response) {
                                    $('#edit-product-modal').modal('hide');
                                    if (typeof response === 'object' && response.redirect) {
                                        window.location.href = response.redirect;
                                    } else {
                                        location.reload();
                                    }
                                },
                                error: function(xhr) {
                                    var errorMsg = 'Error updating product. Please try again.';
                                    if (xhr.responseJSON && xhr.responseJSON.message) {
                                        errorMsg = xhr.responseJSON.message;
                                    }
                                    alert(errorMsg);
                                }
                            });
                        }
                    }
                });

                // Back button handler
                $('#edit-product-back-btn').off('click').on('click', function() {
                    if (currentStep > 1) {
                        currentStep--;
                        updateStepDisplay();
                    }
                });

                // Initialize step display
                updateStepDisplay();

                // Handle modal close button
                $('#edit-product-modal .add-product-modal-close').off('click').on('click', function() {
                    $('#edit-product-modal').modal('hide');
                });
            },
            error: function(xhr) {
                $('#edit-modal-content').html('<div class="text-center py-5"><p class="text-danger">Error loading product data. Please try again.</p></div>');
            }
        });
    }

    // Handle edit product button click
    $(document).on('click', '.edit-product-btn', function(e) {
        e.preventDefault();
        var productId = $(this).data('product-id');

        // Close the actions menu if on mobile
        $(this).closest('.product-card-actions-menu').hide();

        // Load the form
        loadEditProductForm(productId);
    });

    $("ul#product").siblings('a').attr('aria-expanded','true');
    $("ul#product").addClass("show");
    $("ul#product #product-list-menu").addClass("active");

    @if(config('database.connections.saleprosaas_landlord'))
        if(localStorage.getItem("message")) {
            alert(localStorage.getItem("message"));
            localStorage.removeItem("message");
        }

        numberOfProduct = <?php echo json_encode($numberOfProduct)?>;
        $.ajax({
            type: 'GET',
            async: false,
            url: '{{route("package.fetchData", $general_setting->package_id)}}',
            success: function(data) {
                if(data['number_of_product'] > 0 && data['number_of_product'] <= numberOfProduct) {
                    $("a.add-product-btn").addClass('d-none');
                }
            }
        });
    @endif

    function confirmDelete() {
        if (confirm("Are you sure want to delete?")) {
            return true;
        }
        return false;
    }

    var columns = [{"data": "key"},{"data": "name"},{"data": "code"},{"data": "brand"},{"data": "category"},{"data": "qty"},{"data": "unit"},{"data": "price"},{"data": "cost"},{"data": "stock_worth"},{"data": "user_name"}];
    var field_name = <?php echo json_encode($field_name) ?>;
    for(i = 0; i < field_name.length; i++) {
        columns.push({"data": field_name[i]});
    }
    // Calculate last column index for columnDefs
    var lastColumnIndex = 11 + field_name.length;
    columns.push({
        "data": "options",
        "render": function(data, type, row, meta) {
            if (type === 'display') {
                // Extract product ID from row data
                var productId = row.id || '';
                var productData = row.product || [];
                var productIdFromData = productData[12] || productId;
                
                // Parse the existing HTML to extract action buttons
                var $temp = $('<div>').html(data);
                var viewBtn = $temp.find('.view');
                var editBtn = $temp.find('a[href*="products/"]').filter(function() {
                    return $(this).attr('href').indexOf('/edit') !== -1;
                });
                var deleteForm = $temp.find('form');
                
                // Get delete action URL
                var deleteAction = '';
                if (deleteForm.length) {
                    deleteAction = deleteForm.attr('action');
                } else if (productIdFromData) {
                    deleteAction = 'products/' + productIdFromData;
                }
                
                // Build 3-dot menu HTML
                var html = '<div class="product-action-menu-container" style="position: relative;">';
                html += '<button type="button" class="product-action-menu-btn" data-product-id="' + productIdFromData + '">';
                html += '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">';
                html += '<circle cx="4" cy="10" r="1.5" fill="currentColor"/>';
                html += '<circle cx="10" cy="10" r="1.5" fill="currentColor"/>';
                html += '<circle cx="16" cy="10" r="1.5" fill="currentColor"/>';
                html += '</svg>';
                html += '</button>';
                html += '<div class="product-action-menu-dropdown">';
                
                // Add View option
                if (viewBtn.length) {
                    html += '<div class="product-action-menu-option product-action-view" data-product-id="' + productIdFromData + '">';
                    html += '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">';
                    html += '<path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                    html += '<path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
                    html += '</svg>';
                    html += '<span>View Product</span>';
                    html += '</div>';
                }
                
                // Add Edit option
                if (editBtn.length) {
                    var editUrl = editBtn.attr('href');
                    html += '<div class="product-action-menu-option product-action-edit" data-product-id="' + productIdFromData + '" data-edit-url="' + editUrl + '">';
                    html += '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">';
                    html += '<path d="M14.0057 8.0025V10.6703C14.0057 12.512 12.5127 14.005 10.671 14.005H5.33545C3.49374 14.005 2.00073 12.512 2.00073 10.6703V5.33472C2.00073 3.49301 3.49374 2 5.33545 2H8.00323" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>';
                    html += '<path fill-rule="evenodd" clip-rule="evenodd" d="M11.5911 2.41368C11.8565 2.14849 12.2164 1.99967 12.5916 2C12.9668 2.00034 13.3264 2.1498 13.5913 2.41547V2.41547C13.8567 2.68077 14.0057 3.04064 14.0057 3.41588C14.0057 3.79111 13.8565 4.15095 13.5911 4.41618C13.5907 4.41575 10.8059 7.20042 9.84285 8.16338C9.63305 8.37317 9.35904 8.50667 9.06453 8.54261L8.07892 8.66433C7.87451 8.68958 7.67 8.61815 7.52575 8.47114C7.38149 8.32412 7.31396 8.1183 7.34307 7.9144L7.48889 6.89331C7.5286 6.60885 7.65992 6.34507 7.86294 6.14191C8.5369 5.46766 10.1839 3.82062 11.5911 2.41368Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>';
                    html += '</svg>';
                    html += '<span>Edit Product</span>';
                    html += '</div>';
                }
                
                // Add Delete option
                if (deleteAction || productIdFromData) {
                    html += '<div class="product-action-menu-option product-action-delete" data-href="' + deleteAction + '" data-product-id="' + productIdFromData + '">';
                    html += '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">';
                    html += '<path fill-rule="evenodd" clip-rule="evenodd" d="M10.7585 13.9993H5.23855C4.54055 13.9993 3.96055 13.4607 3.90855 12.764L3.31055 4.66602H12.6665L12.0885 12.7607C12.0385 13.4587 11.4579 13.9993 10.7585 13.9993V13.9993Z" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>';
                    html += '<path d="M8.00008 7.33398V11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>';
                    html += '<path d="M2.66675 4.66732H13.3334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>';
                    html += '<path d="M11.3334 4.66667L10.6581 2.86533C10.4627 2.34467 9.96541 2 9.40941 2H6.59075C6.03475 2 5.53741 2.34467 5.34208 2.86533L4.66675 4.66667" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>';
                    html += '<path d="M10.2867 7.33398L10.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>';
                    html += '<path d="M5.71344 7.33398L6.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>';
                    html += '</svg>';
                    html += '<span>Delete Product</span>';
                    html += '</div>';
                }
                
                html += '</div>';
                html += '</div>';
                
                return html;
            }
            return data;
        }
    });

    var warehouse = [];
    var variant = [];
    var qty = [];
    var htmltext;
    var slidertext;
    var product_id = [];
    var all_permission = <?php echo json_encode($all_permission) ?>;
    var role_id = <?php echo json_encode($role_id) ?>;
    var user_verified = <?php echo json_encode(env('USER_VERIFIED')) ?>;
    var logoUrl = <?php echo json_encode(url('logo', $general_setting->site_logo)) ?>;
    var warehouse_id = <?php echo json_encode($warehouse_id); ?>;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $("#warehouse_id").val(warehouse_id);
    
    // Initialize warehouse selectpicker in filter dropdown
    $('#product-filter-warehouse-id').selectpicker({
        liveSearch: true,
        liveSearchStyle: 'begins'
    });

    $(document).ready(function() {
        // Filter Dropdown Toggle
        $('#product-filter-btn').on('click', function(e) {
            e.stopPropagation();
            // Check if mobile view
            if (window.innerWidth <= 768) {
                openMobileBottomSheet('mobile-filter-modal');
            } else {
                $('#product-filter-dropdown').toggleClass('show');
            }
        });

        // Close filter dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.product-filter-container').length && 
                !$(e.target).closest('.bootstrap-select').length) {
                $('#product-filter-dropdown').removeClass('show');
            }
        });

        // Prevent closing filter dropdown when selectpicker dropdown is clicked
        $(document).on('click', '.bootstrap-select', function(e) {
            e.stopPropagation();
        });

        // Handle warehouse selection change
        $('#product-filter-warehouse-id').on('changed.bs.select', function (e, clickedIndex, isSelected, previousValue) {
            var selectedValue = $(this).val();
            var selectedText = $(this).find('option:selected').text();
            
            $('#product-filter-location-badges').empty();
            
            if (selectedValue == '0' || selectedValue == null) {
                addLocationBadge('0', '{{__('db.All Warehouse')}}');
            } else {
                addLocationBadge(selectedValue, selectedText);
            }
        });

        // Location badge removal
        $(document).on('click', '.product-filter-badge-close', function(e) {
            e.stopPropagation();
            var badge = $(this).closest('.product-filter-location-badge');
            badge.remove();
            
            $('#product-filter-warehouse-id').val('0').selectpicker('refresh');
            if ($('#product-filter-location-badges .product-filter-location-badge').length === 0) {
                addLocationBadge('0', '{{__('db.All Warehouse')}}');
            }
        });

        // Function to add location badge
        function addLocationBadge(value, text) {
            $('.product-filter-location-badge[data-value="' + value + '"]').remove();
            
            var badge = $('<span>')
                .addClass('product-filter-location-badge')
                .attr('data-value', value)
                .html('<span class="product-filter-badge-text">' + text + '</span><span class="product-filter-badge-close">×</span>');
            
            $('#product-filter-location-badges').append(badge);
        }

        // Open warehouse selector when clicking on badges container
        $('#product-filter-location-badges').on('click', function(e) {
            if ($(e.target).hasClass('product-filter-badge-close') || $(e.target).closest('.product-filter-badge-close').length) {
                return;
            }
            $('#product-filter-warehouse-id').selectpicker('toggle');
        });

        // Close filter dropdown only when form is submitted
        $('#product-filter-form').on('submit', function(e) {
            setTimeout(function() {
                $('#product-filter-dropdown').removeClass('show');
            }, 100);
        });

        // Connect new search input to DataTables
        var searchTimeout;
        $('.product-nav-search-input').on('keyup', function() {
            var value = $(this).val();
            var table = $('#product-data-table').DataTable();
            
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                table.search(value).draw();
            }, 300);
        });

        // Clear search on escape key
        $('.product-nav-search-input').on('keydown', function(e) {
            if (e.key === 'Escape') {
                $(this).val('');
                var table = $('#product-data-table').DataTable();
                table.search('').draw();
            }
        });

        // Show Row Dropdown Toggle
        $('#product-show-row-btn').on('click', function(e) {
            e.stopPropagation();
            // Check if mobile view
            if (window.innerWidth <= 768) {
                openMobileBottomSheet('mobile-show-row-modal');
            } else {
                $('#product-show-row-dropdown').toggleClass('show');
            }
        });

        // Close show row dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.product-show-row-container').length) {
                $('#product-show-row-dropdown').removeClass('show');
            }
        });

        // Show Row Option Click Handler
        $(document).on('click', '.product-show-row-option', function(e) {
            e.stopPropagation();
            var option = $(this);
            var column = option.data('column');
            var table = $('#product-data-table').DataTable();
            
            if (option.hasClass('unchecked')) {
                option.removeClass('unchecked');
            } else {
                option.addClass('unchecked');
            }
            
            if (column === 'all') {
                if (!option.hasClass('unchecked')) {
                    $('.product-show-row-option').removeClass('unchecked');
                } else {
                    $('.product-show-row-option').addClass('unchecked');
                }
            } else {
                if (option.hasClass('unchecked')) {
                    $('.product-show-row-option[data-column="all"]').addClass('unchecked');
                } else {
                    var allChecked = true;
                    $('.product-show-row-option').not('[data-column="all"]').each(function() {
                        if ($(this).hasClass('unchecked')) {
                            allChecked = false;
                            return false;
                        }
                    });
                    if (allChecked) {
                        $('.product-show-row-option[data-column="all"]').removeClass('unchecked');
                    }
                }
            }
            
            var columnMap = {
                'name': 1,
                'code': 2,
                'brand': 3,
                'category': 4,
                'qty': 5,
                'unit': 6,
                'price': 7,
                'cost': 8,
                'stock_worth': 9,
                'user_name': 10,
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
        $('#product-export-btn').on('click', function(e) {
            e.stopPropagation();
            // Check if mobile view
            if (window.innerWidth <= 768) {
                openMobileBottomSheet('mobile-export-modal');
            } else {
                $('#product-export-dropdown').toggleClass('show');
            }
        });

        // Close export dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.product-export-container').length) {
                $('#product-export-dropdown').removeClass('show');
            }
        });

        // Export Option Click Handler
        $(document).on('click', '.product-export-option', function(e) {
            e.stopPropagation();
            var option = $(this);
            var exportType = option.data('export');
            var table = $('#product-data-table').DataTable();
            
            $('#product-export-dropdown').removeClass('show');
            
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

        // Add Product Modal Handlers
        // Mobile: Override Add Product button click to handle modal manually
        $(document).on('click', '.product-add-btn', function(e) {
            if (window.innerWidth <= 768) {
                e.preventDefault();
                e.stopPropagation();
                // Remove any inline display styles first
                $('#add-product-modal').css('display', '');
                // Add show class for mobile animation
                $('#add-product-modal').addClass('show');
                $('body').addClass('modal-open');
                // Remove any existing backdrop
                $('.modal-backdrop').remove();
            }
        });

        $('#add-product-modal').on('show.bs.modal', function() {
            $(this).addClass('show');
            $('body').addClass('modal-open');
        });

        $('#add-product-modal').on('hide.bs.modal', function() {
            // Force remove show class and modal-open
            $(this).removeClass('show');
            $('body').removeClass('modal-open');
            // Remove any Bootstrap modal backdrop
            $('.modal-backdrop').remove();
            // Remove inline display style to allow CSS to control it
            $(this).css('display', '');
        });
        
        // Reset form when modal is fully hidden
        $('#add-product-modal').on('hidden.bs.modal', function() {
            // Reset form and step to initial state when modal is fully closed
            showStep(1);
            $('#add-product-modal form').each(function() {
                this.reset();
            });
            // Clear product photos
            if(typeof productPhotos !== 'undefined') {
                productPhotos = [];
                photoIndex = 0;
                if(typeof renderProductPhotos === 'function') {
                    renderProductPhotos();
                }
            }
            // Reset variant state
            $('#variant-container-modal').hide();
            $('#variant-input-section-modal').empty();
            $('#is-variant-modal').prop('checked', false);
        });

        // Close modal when clicking backdrop
        $(document).on('click', '#add-product-modal .add-product-modal-backdrop', function(e) {
            if ($(e.target).hasClass('add-product-modal-backdrop')) {
                // Force close the modal
                $('#add-product-modal').removeClass('show');
                $('body').removeClass('modal-open');
                $('.modal-backdrop').remove();
                // Remove inline display style to allow CSS to control it
                $('#add-product-modal').css('display', '');
                $('#add-product-modal').modal('hide');
            }
        });

        // Close modal when clicking close button - FORCE CLOSE
        $(document).on('click', '#add-product-modal .add-product-modal-close', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Force close the modal by removing show class
            $('#add-product-modal').removeClass('show');
            $('body').removeClass('modal-open');
            
            // Remove any Bootstrap modal backdrop that might exist
            $('.modal-backdrop').remove();
            
            // Remove inline display style to allow CSS to control it
            $('#add-product-modal').css('display', '');
            
            // Also try Bootstrap modal hide
            $('#add-product-modal').modal('hide');
            
            // Reset form and step to initial state AFTER closing
            setTimeout(function() {
                showStep(1);
                $('#add-product-modal form').each(function() {
                    this.reset();
                });
                // Clear product photos
                if(typeof productPhotos !== 'undefined') {
                    productPhotos = [];
                    photoIndex = 0;
                    if(typeof renderProductPhotos === 'function') {
                        renderProductPhotos();
                    }
                }
                // Reset variant state
                $('#variant-container-modal').hide();
                $('#variant-input-section-modal').empty();
                $('#is-variant-modal').prop('checked', false);
            }, 100);
        });

        // Initialize selectpickers in modal
        $('#add-product-modal').on('shown.bs.modal', function() {
            $('#add-product-modal .selectpicker').selectpicker({
                liveSearch: false,
                style: 'btn-default',
                width: '100%'
            });
            
            // Reset steps banner scroll position to start (left)
            $('.add-product-steps-banner').scrollLeft(0);
            
            // Reset to step 1 when modal opens
            currentStep = 1;
            showStep(1);
        });

        // Close dropdown when option is selected
        $(document).on('changed.bs.select', '#add-product-modal .selectpicker', function (e) {
            var $bootstrapSelect = $(this).closest('.bootstrap-select');
            // Remove open class and close the dropdown
            $bootstrapSelect.removeClass('open show');
            $bootstrapSelect.find('.dropdown-menu').removeClass('show');
            $bootstrapSelect.find('.dropdown-toggle').attr('aria-expanded', 'false').blur();
        });

        // Generate code button in add-product modal (same logic as create page)
        $('#genbutton-modal').on('click', function() {
            $.get('products/gencode', function(data) {
                $('#add-product-modal input[name="code"]').val(data);
            });
        });

        // Generate code button in edit-product modal (delegated - content loaded via AJAX)
        $(document).on('click', '#edit-product-modal .add-product-generate-btn, #edit-product-modal .add-product-code-wrapper button[type="button"], #edit-product-modal .add-product-form-group:has(input[name="code"]) button[type="button"]', function() {
            $.get('products/gencode', function(data) {
                $('#edit-product-modal input[name="code"]').val(data);
            });
        });

        // Product Photos Management
        var productPhotos = [];
        var photoIndex = 0;

        // Handle file input change (works for both empty state and placeholder)
        $(document).on('change', '#product-images-input', function(e) {
            var files = e.target.files;
            if (files.length > 0) {
                Array.from(files).forEach(function(file) {
                    if (file.type.startsWith('image/')) {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            productPhotos.push({
                                id: photoIndex++,
                                file: file,
                                url: e.target.result
                            });
                            renderProductPhotos();
                        };
                        reader.readAsDataURL(file);
                    }
                });
                // Reset input to allow selecting same file again
                $(this).val('');
            }
        });

        // Empty state upload button click
        $(document).on('click', '.add-product-photos-empty-upload-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).siblings('.add-product-file-input').click();
        });

        // Empty state container click (to trigger file input)
        $(document).on('click', '.add-product-photos-empty-state', function(e) {
            if (!$(e.target).closest('.add-product-photos-empty-upload-btn').length) {
                $(this).find('.add-product-file-input').click();
            }
        });

        // Render product photos grid
        function renderProductPhotos() {
            var $container = $('.add-product-photos-container');
            var $grid = $('#product-photos-grid');
            $grid.empty();

            if (productPhotos.length === 0) {
                // Show empty state UI (box design from Figma)
                $container.removeClass('has-content');
                $container.find('.add-product-photos-header').hide();
                $grid.html(createEmptyStateUI());
                $('#clear-all-photos').hide();
            } else {
                // Show header and grid view
                $container.addClass('has-content');
                $container.find('.add-product-photos-header').show();
                $('#clear-all-photos').show();
                
                // Organize photos into rows (3 per row)
                var photosPerRow = 3;
                var rows = [];
                for (var i = 0; i < productPhotos.length; i += photosPerRow) {
                    rows.push(productPhotos.slice(i, i + photosPerRow));
                }

                // Render rows
                rows.forEach(function(row, rowIndex) {
                    var $row = $('<div class="add-product-photos-row"></div>');
                    
                    row.forEach(function(photo, photoIndex) {
                        var isFirst = (rowIndex === 0 && photoIndex === 0);
                        var $photoItem = createPhotoItem(photo, isFirst);
                        $row.append($photoItem);
                    });

                    // Fill remaining slots in row if not last row
                    if (rowIndex < rows.length - 1) {
                        var remaining = photosPerRow - row.length;
                        for (var j = 0; j < remaining; j++) {
                            $row.append($('<div style="width: 82px; flex-shrink: 0;"></div>'));
                        }
                    }

                    $grid.append($row);
                });

                // Add placeholder in a new row
                var $placeholderRow = $('<div class="add-product-photos-row"></div>');
                $placeholderRow.append(createPhotoPlaceholder());
                $grid.append($placeholderRow);
            }
        }

        // Create empty state UI (box design)
        function createEmptyStateUI() {
            var $emptyState = $('<div class="add-product-photos-empty-state"></div>');
            
            var $content = $('<div class="add-product-photos-empty-content"></div>');
            
            // Icon area
            var $iconArea = $('<div class="add-product-photos-empty-icon-area"></div>');
            var $icon = $('<div class="add-product-photos-empty-icon"></div>');
            // Shopping bag icon (similar to Figma design - bag with smiley face)
            $icon.html('<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none"><path d="M8 10L8 26C8 27.1046 8.89543 28 10 28L22 28C23.1046 28 24 27.1046 24 26L24 10M8 10L6 10C4.89543 10 4 9.10457 4 8L4 6C4 4.89543 4.89543 4 6 4L26 4C27.1046 4 28 4.89543 28 6L28 8C28 9.10457 27.1046 10 26 10L24 10M8 10L24 10" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="18" r="1.5" fill="#6A7282"/><circle cx="20" cy="18" r="1.5" fill="#6A7282"/><path d="M12 22C12 22 14 24 16 24C18 24 20 22 20 22" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round"/></svg>');
            $iconArea.append($icon);
            
            // Text content
            var $textContent = $('<div class="add-product-photos-empty-text"></div>');
            var $title = $('<p class="add-product-photos-empty-title">Upload product photo(s)</p>');
            var $list = $('<ul class="add-product-photos-empty-list"></ul>');
            $list.append('<li>Formats allowed are .png, .jpg, .jpeg, .gif</li>');
            $list.append('<li>You can upload multiple images, and the first image will be the thumbnail</li>');
            $textContent.append($title);
            $textContent.append($list);
            
            $content.append($iconArea);
            $content.append($textContent);
            
            // Upload button
            var $uploadBtn = $('<button type="button" class="add-product-photos-empty-upload-btn">Upload</button>');
            
            // File input
            var $fileInput = $('<input type="file" name="image[]" class="add-product-file-input" multiple accept="image/*" id="product-images-input">');
            
            $emptyState.append($content);
            $emptyState.append($uploadBtn);
            $emptyState.append($fileInput);
            
            return $emptyState;
        }

        // Create photo item
        function createPhotoItem(photo, isThumbnail) {
            var $item = $('<div class="add-product-photo-item' + (isThumbnail ? ' thumbnail' : '') + '" data-photo-id="' + photo.id + '"></div>');
            var $img = $('<img src="' + photo.url + '" alt="Product photo">');
            var $remove = $('<button type="button" class="add-product-photo-remove" title="Remove">×</button>');
            
            $item.append($img);
            if (isThumbnail) {
                $item.append($('<div class="add-product-photo-thumbnail-badge">THUMBNAIL</div>'));
            }
            $item.append($remove);
            
            return $item;
        }

        // Create photo placeholder
        function createPhotoPlaceholder() {
            var $placeholder = $('<div class="add-product-photo-placeholder"></div>');
            var $input = $('<input type="file" name="image[]" class="add-product-file-input" multiple accept="image/*" id="product-images-input">');
            var $icon = $('<div class="add-product-photo-placeholder-icon"></div>');
            $icon.html('<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none"><path d="M16 22V10" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round"/><path d="M10 16H22" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round"/><rect x="4" y="4" width="24" height="24" rx="4" stroke="#6A7282" stroke-width="1.5"/></svg>');
            
            $placeholder.append($input);
            $placeholder.append($icon);
            
            return $placeholder;
        }

        // Remove photo
        $(document).on('click', '.add-product-photo-remove', function(e) {
            e.stopPropagation();
            var photoId = parseInt($(this).closest('.add-product-photo-item').data('photo-id'));
            productPhotos = productPhotos.filter(function(photo) {
                return photo.id !== photoId;
            });
            renderProductPhotos();
        });

        // Clear all photos
        $('#clear-all-photos').on('click', function() {
            if (confirm('Are you sure you want to clear all photos?')) {
                productPhotos = [];
                renderProductPhotos();
            }
        });

        // Initialize on modal open
        $('#add-product-modal').on('shown.bs.modal', function() {
            productPhotos = [];
            photoIndex = 0;
            renderProductPhotos();
            initializeVariants();
        });

        // Product Variants Management
        var variantIndex = 0;

        function initializeVariants() {
            variantIndex = 0;
            $('#variant-container-modal').hide();
            $('#variant-input-section-modal').empty();
            $('#is-variant-modal').prop('checked', false);
        }

        // Toggle variant section
        $('#is-variant-modal').on('change', function() {
            if ($(this).is(':checked')) {
                $('#variant-container-modal').show();
                if ($('#variant-input-section-modal').children().length === 0) {
                    addVariantItem();
                }
            } else {
                $('#variant-container-modal').hide();
            }
        });

        // Add variant item
        function addVariantItem() {
            var variantId = 'variant-' + variantIndex++;
            var $variantItem = $('<div class="add-product-variant-item-wrapper" data-variant-id="' + variantId + '"></div>');
            
            // Option field
            var $optionGroup = $('<div class="add-product-variant-item"></div>');
            $optionGroup.append('<label class="add-product-variant-item-label">Option*</label>');
            var $optionInput = $('<input type="text" name="variant_option[]" class="add-product-variant-option-input" placeholder="Size, Color etc..." required>');
            $optionGroup.append($optionInput);
            
            // Values field
            var $valuesGroup = $('<div class="add-product-variant-item"></div>');
            $valuesGroup.append('<label class="add-product-variant-item-label">Values*</label>');
            var $valuesContainer = $('<div class="add-product-variant-values-container" data-variant-values="' + variantId + '"></div>');
            var $valueInput = $('<input type="text" class="add-product-variant-value-input" placeholder="Enter values separated by comma">');
            $valuesContainer.append($valueInput);
            $valuesGroup.append($valuesContainer);
            
            // Remove button (only show if more than one variant)
            var $removeBtn = $('<button type="button" class="add-product-variant-remove-btn" title="Remove variant" style="display: none;">×</button>');
            
            $variantItem.append($optionGroup);
            $variantItem.append($valuesGroup);
            $variantItem.append($removeBtn);
            
            $('#variant-input-section-modal').append($variantItem);
            
            // Update remove button visibility
            updateVariantRemoveButtons();
            
            // Handle value input
            handleVariantValueInput($valueInput, variantId);
        }

        // Update remove button visibility
        function updateVariantRemoveButtons() {
            var count = $('#variant-input-section-modal').children().length;
            if (count > 1) {
                $('.add-product-variant-remove-btn').show();
            } else {
                $('.add-product-variant-remove-btn').hide();
            }
        }

        // Handle variant value input (comma-separated values)
        function handleVariantValueInput($input, variantId) {
            $input.on('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ',') {
                    e.preventDefault();
                    addVariantValue($input, variantId);
                }
            });
            
            $input.on('blur', function() {
                if ($(this).val().trim()) {
                    addVariantValue($input, variantId);
                }
            });
        }

        // Add variant value as badge
        function addVariantValue($input, variantId) {
            var value = $input.val().trim();
            if (!value) return;
            
            // Handle comma-separated values
            var values = value.split(',').map(function(v) { return v.trim(); }).filter(function(v) { return v.length > 0; });
            
            var $container = $('[data-variant-values="' + variantId + '"]');
            
            values.forEach(function(val) {
                // Check if value already exists
                var exists = false;
                $container.find('.add-product-variant-value-badge').each(function() {
                    if ($(this).find('.add-product-variant-value-text').text() === val) {
                        exists = true;
                        return false;
                    }
                });
                
                if (!exists) {
                    var $badge = $('<div class="add-product-variant-value-badge"></div>');
                    var $text = $('<span class="add-product-variant-value-text">' + val + '</span>');
                    var $remove = $('<span class="add-product-variant-value-remove" title="Remove">×</span>');
                    
                    $badge.append($text);
                    $badge.append($remove);
                    
                    // Insert before the input
                    $container.find('.add-product-variant-value-input').before($badge);
                }
            });
            
            $input.val('');
            updateVariantHiddenInputs();
        }

        // Update hidden inputs for variant values
        function updateVariantHiddenInputs() {
            // Remove all existing hidden inputs
            $('input[name="variant_value[]"]').remove();
            
            // Add hidden inputs for each variant's values
            $('#variant-input-section-modal .add-product-variant-item-wrapper').each(function() {
                var variantId = $(this).data('variant-id');
                var $container = $('[data-variant-values="' + variantId + '"]');
                var values = [];
                
                $container.find('.add-product-variant-value-text').each(function() {
                    values.push($(this).text());
                });
                
                // Create hidden input with comma-separated values
                if (values.length > 0) {
                    var $hiddenInput = $('<input type="hidden" name="variant_value[]" value="' + values.join(',') + '">');
                    $(this).append($hiddenInput);
                }
            });
        }

        // Remove variant value badge
        $(document).on('click', '.add-product-variant-value-remove', function() {
            $(this).closest('.add-product-variant-value-badge').remove();
            updateVariantHiddenInputs();
        });

        // Add more variant button
        $('#add-more-variant-modal').on('click', function() {
            addVariantItem();
        });

        // Remove variant item
        $(document).on('click', '.add-product-variant-remove-btn', function() {
            if ($('#variant-input-section-modal').children().length > 1) {
                $(this).closest('.add-product-variant-item-wrapper').remove();
                updateVariantRemoveButtons();
            } else {
                alert('At least one variant option is required.');
            }
        });

        // Step Navigation
        var currentStep = 1;
        var totalSteps = 4;

        function showStep(step) {
            // Hide all steps
            $('.add-product-step-content').hide();
            
            // Show current step
            var $currentStep = $('#step-' + step);
            $currentStep.show();
            
            // Scroll to top of step content
            $currentStep.scrollTop(0);
            
            // Update step indicators
            $('.add-product-step-item').removeClass('active finished');
            
            // Mark previous steps as finished
            for (var i = 0; i < step - 1; i++) {
                $('.add-product-step-item').eq(i).addClass('finished');
            }
            
            // Mark current step as active
            var $activeStepItem = $('.add-product-step-item').eq(step - 1);
            $activeStepItem.addClass('active');
            
            // Auto-scroll to show the current step
            setTimeout(function() {
                var $stepsBanner = $('.add-product-steps-banner');
                
                // For step 1, always scroll to start
                if (step === 1) {
                    $stepsBanner.animate({
                        scrollLeft: 0
                    }, 300);
                } else {
                    var bannerWidth = $stepsBanner.width();
                    var stepItemWidth = $activeStepItem.outerWidth(true);
                    var gap = 32; // Gap between step items from CSS
                    
                    // Calculate cumulative width of all previous step items including gaps
                    var cumulativeWidth = 0;
                    for (var i = 0; i < step - 1; i++) {
                        cumulativeWidth += $('.add-product-step-item').eq(i).outerWidth(true);
                        cumulativeWidth += gap; // Add gap after each previous item
                    }
                    
                    // Add half the width of the current step item to center it
                    var stepCenterPosition = cumulativeWidth + (stepItemWidth / 2);
                    
                    // Calculate scroll position to center the step
                    var scrollPosition = stepCenterPosition - (bannerWidth / 2);
                    
                    // Ensure scroll position is not negative
                    scrollPosition = Math.max(0, scrollPosition);
                    
                    $stepsBanner.animate({
                        scrollLeft: scrollPosition
                    }, 300);
                }
            }, 50);
            
            // Update buttons
            if (step === 1) {
                $('#add-product-back-btn').hide();
            } else {
                $('#add-product-back-btn').show();
            }
            
            if (step === totalSteps) {
                $('#add-product-continue-btn').text('Save Changes');
            } else {
                $('#add-product-continue-btn').text('Continue');
            }
            
            currentStep = step;
            
            // Refresh selectpickers for the current step
            setTimeout(function() {
                $('#step-' + step + ' .selectpicker').selectpicker('refresh');
            }, 100);
        }

        // Continue button click
        $('#add-product-continue-btn').on('click', function() {
            if (currentStep < totalSteps) {
                showStep(currentStep + 1);
            } else {
                // Submit form on last step
                submitProductForm();
            }
        });

        // Submit product form
        function submitProductForm() {
            var formData = new FormData();
            
            // Collect data from all steps
            $('#add-product-modal input, #add-product-modal select, #add-product-modal textarea').each(function() {
                var $element = $(this);
                var name = $element.attr('name');
                var type = $element.attr('type');
                
                if (!name || $element.prop('disabled')) return;
                
                // Handle checkboxes
                if (type === 'checkbox') {
                    if ($element.is(':checked')) {
                        formData.append(name, $element.val() || '1');
                    }
                }
                // Skip file inputs - we handle images separately from productPhotos array
                else if (type === 'file') {
                    // Files are stored in productPhotos array, handled below
                    return;
                }
                // Handle multiple selects
                else if ($element.is('select[multiple]')) {
                    var values = $element.val();
                    if (values && values.length) {
                        $.each(values, function(i, value) {
                            formData.append(name + '[]', value);
                        });
                    }
                }
                // Handle regular inputs
                else {
                    var value = $element.val();
                    if (value !== null && value !== '') {
                        formData.append(name, value);
                    }
                }
            });
            
            // Add product images from productPhotos array
            if (productPhotos && productPhotos.length > 0) {
                productPhotos.forEach(function(photo) {
                    if (photo.file) {
                        formData.append('image[]', photo.file);
                    }
                });
            }
            
            // Change button state
            $('#add-product-continue-btn').prop('disabled', true).text('Saving...');
            
            // Submit via AJAX
            $.ajax({
                type: 'POST',
                url: '{{route('products.store')}}',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    $('#add-product-modal').modal('hide');
                    // Reload page or update table
                    location.reload();
                },
                error: function(response) {
                    console.error(response);
                    var errorMessage = 'Error saving product. Please check the form and try again.';
                    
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
                    
                    alert(errorMessage);
                    $('#add-product-continue-btn').prop('disabled', false).text('Save Changes');
                },
                complete: function() {
                    $('#add-product-continue-btn').prop('disabled', false).text('Save Changes');
                }
            });
        }

        // Back button click
        $('#add-product-back-btn').on('click', function() {
            if (currentStep > 1) {
                showStep(currentStep - 1);
            }
        });

        // Initialize step 1 on modal open
        $('#add-product-modal').on('shown.bs.modal', function() {
            showStep(1);
        });

        // Advanced Options Toggle Handlers
        function initialStockUncheck() {
            $('#add-product-modal input[name="is_initial_stock"]').prop('checked', false);
        }

        // IMEI toggle handler
        $(document).on('change', '#add-product-modal input[name="is_imei"]', function() {
            if ($(this).is(':checked')) {
                initialStockUncheck();
            }
        });

        // Initial stock toggle handler
        $(document).on('change', '#add-product-modal input[name="is_initial_stock"]', function() {
            if ($(this).is(':checked')) {
                $('#add-product-modal input[name="is_imei"]').prop('checked', false);
            }
        });

        // Toggle Warehouse Pricing
        $('#is-diffPrice-modal').on('change', function() {
            if ($(this).is(':checked')) {
                $('#diffPrice-section-modal').show(300);
            } else {
                $('#diffPrice-section-modal').hide(300);
            }
        });

        // Toggle Promotional Price
        $('#promotion-modal').on('change', function() {
            if ($(this).is(':checked')) {
                $('#promotion-section-modal').show(300);
            } else {
                $('#promotion-section-modal').hide(300);
            }
        });

        // Unit selection change - populate sale and purchase units
        // Use delegated event to ensure it works even if selectpicker is re-initialized
        $(document).on('change', '#add-product-modal select[name="unit_id"]', function() {
            var unitID = $(this).val();
            console.log('Unit ID selected:', unitID); // Debug log

            if (unitID) {
                $.ajax({
                    url: 'saleunit/' + unitID,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        console.log('Received unit data:', data); // Debug log

                        var sale_unit = $('#add-product-modal select[name="sale_unit_id"]');
                        var purchase_unit = $('#add-product-modal select[name="purchase_unit_id"]');

                        // Destroy selectpicker before modifying
                        sale_unit.selectpicker('destroy');
                        purchase_unit.selectpicker('destroy');

                        // Clear and populate
                        sale_unit.empty();
                        purchase_unit.empty();

                        $.each(data, function(key, value) {
                            sale_unit.append('<option value="' + key + '">' + value + '</option>');
                            purchase_unit.append('<option value="' + key + '">' + value + '</option>');
                        });

                        // Show the sections
                        $('#sale-unit-section-modal').show();
                        $('#purchase-unit-section-modal').show();

                        // Reinitialize selectpicker
                        sale_unit.selectpicker({
                            liveSearch: false,
                            style: 'btn-default',
                            width: '100%'
                        });
                        purchase_unit.selectpicker({
                            liveSearch: false,
                            style: 'btn-default',
                            width: '100%'
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching units:', error); // Debug log
                    }
                });
            } else {
                var sale_unit = $('#add-product-modal select[name="sale_unit_id"]');
                var purchase_unit = $('#add-product-modal select[name="purchase_unit_id"]');

                sale_unit.selectpicker('destroy');
                purchase_unit.selectpicker('destroy');

                sale_unit.empty();
                purchase_unit.empty();

                sale_unit.selectpicker({
                    liveSearch: false,
                    style: 'btn-default',
                    width: '100%'
                });
                purchase_unit.selectpicker({
                    liveSearch: false,
                    style: 'btn-default',
                    width: '100%'
                });

                // Hide the sections
                $('#sale-unit-section-modal').hide();
                $('#purchase-unit-section-modal').hide();
            }
        });

        // Product type change handler
        $(document).on('change', '#add-product-modal select[name="type"]', function() {
            var type = $(this).val();
            if (type === 'standard') {
                $('#unit-id-section-modal').show(300);
                $('#cost-section-modal').show(300);
                $('#qty-section-modal').show(300);
                $('#alert-qty-section-modal').show(300);
                if ($('#add-product-modal select[name="unit_id"]').val()) {
                    $('#sale-unit-section-modal').show(300);
                    $('#purchase-unit-section-modal').show(300);
                }
            } else if (type === 'digital' || type === 'service') {
                $('#unit-id-section-modal').hide(300);
                $('#cost-section-modal').hide(300);
                $('#qty-section-modal').hide(300);
                $('#alert-qty-section-modal').hide(300);
                $('#sale-unit-section-modal').hide(300);
                $('#purchase-unit-section-modal').hide(300);
            } else if (type === 'combo') {
                $('#unit-id-section-modal').show(300);
                $('#cost-section-modal').hide(300);
                $('#qty-section-modal').hide(300);
                $('#alert-qty-section-modal').show(300);
                if ($('#add-product-modal select[name="unit_id"]').val()) {
                    $('#sale-unit-section-modal').show(300);
                    $('#purchase-unit-section-modal').show(300);
                }
            }
        });

        // Also listen for Bootstrap Select change event and trigger standard change
        $(document).on('changed.bs.select', '#add-product-modal select[name="unit_id"]', function() {
            $(this).trigger('change');
        });

        // Initialize date pickers for promotional dates
        $('#starting_date-modal').datepicker({
            format: "dd-mm-yyyy",
            startDate: "<?php echo date('d-m-Y'); ?>",
            autoclose: true,
            todayHighlight: true
        });

        $('#ending_date-modal').datepicker({
            format: "dd-mm-yyyy",
            startDate: "<?php echo date('d-m-Y'); ?>",
            autoclose: true,
            todayHighlight: true
        });

        // Brand create ajax
        $('.brand-submit-btn').on("click", function() {
            $.ajax({
                type:'POST',
                url:'{{route('brand.store')}}',
                data: $("#brand-form").serialize(),
                success:function(response) {
                    key = response['id'];
                    value = response['title'];
                    $('#add-product-modal select[name="brand_id"]').append('<option value="'+ key +'">'+ value +'</option>');
                    $('#add-product-modal select[name="brand_id"]').val(key);
                    $('#add-product-modal .selectpicker').selectpicker('refresh');
                    $("#addBrand").modal('hide');
                    $("#brand-form")[0].reset();
                }
            });
        });

        // Unit create ajax
        $('#base_unit_ajax').on('change', function() {
            if($(this).val()) {
                $('#operator-section-ajax').show();
            } else {
                $('#operator-section-ajax').hide();
            }
            // Manually close the dropdown menu
            $(this).closest('.dropdown').removeClass('show');
            $(this).closest('.dropdown').find('.dropdown-menu').removeClass('show');
        });

        $('.unit-submit-btn').on("click", function() {
            $.ajax({
                type:'POST',
                url:'{{route('unit.store')}}',
                data: $("#unit-form").serialize(),
                success:function(response) {
                    key = response['id'];
                    value = response['unit_name'];
                    
                    // If it's a base unit (base_unit is null), append to Product Unit selects
                    if(!response['base_unit']) {
                        $('select[name="unit_id"]').each(function() {
                            $(this).append('<option value="'+ key +'">'+ value +'</option>');
                            // Only set the value if this select is inside an active modal
                            if ($(this).closest('.modal.show').length > 0) {
                                $(this).val(key);
                            }
                        });
                        
                        // Also update base_unit dropdown in the add unit modal for future use
                        $('#base_unit_ajax').append('<option value="'+ key +'">'+ value +'</option>');
                    }
                    
                    $('.selectpicker').selectpicker('refresh');
                    
                    $("#add-unit-modal").modal('hide');
                    $("#unit-form")[0].reset();
                    $('#operator-section-ajax').hide();
                    
                    alert('Unit created successfully!');
                },
                error: function(response) {
                    alert('Failed to create unit. Please check duplicates or input values.');
                }
            });
        });

        // Ensure Unit modal appears above Add Product modal
        $('#add-unit-modal').on('show.bs.modal', function() {
            $(this).css('z-index', '100000');
            setTimeout(function() {
                $('.modal-backdrop').last().css('z-index', '99999');
            }, 10);
        });

        // When Unit modal closes, remove its backdrop and ensure Add Product modal is still visible
        $('#add-unit-modal').on('hidden.bs.modal', function() {
            // Remove extra backdrops
            if ($('.modal.show').length) {
                $('.modal-backdrop').slice(1).remove();
                $('body').addClass('modal-open');
            }

            if ($('#add-product-modal').hasClass('show')) {
                $('#add-product-modal').css('z-index', '99999');
            }
        });

        // Ensure Brand modal appears above Add Product modal
        $('#addBrand').on('show.bs.modal', function() {
            $(this).css('z-index', '100000');
            setTimeout(function() {
                $('.modal-backdrop').last().css('z-index', '99999');
            }, 10);
        });

        // When Brand modal closes, remove its backdrop and ensure Add Product modal is still visible
        $('#addBrand').on('hidden.bs.modal', function() {
            // Remove extra backdrops
            if ($('.modal.show').length) {
                $('.modal-backdrop').slice(1).remove();
                $('body').addClass('modal-open');
            }

            if ($('#add-product-modal').hasClass('show')) {
                $('#add-product-modal').css('z-index', '99999');
            }
        });

        // Category create ajax
        $('.category-model').on("click", function() {
            $('.category-submit-btn').prop('type', 'button');
            $('.category-ajax-check').val(1);
        });

        $('.category-submit-btn').on("click", function() {
            $.ajax({
                type:'POST',
                url:'{{route('category.store')}}',
                data: $("#category-form").serialize(),
                success:function(response) {
                    key = response['id'];
                    value = response['name'];
                    $('#add-product-modal select[name="category_id"]').append('<option value="'+ key +'">'+ value +'</option>');
                    $('#add-product-modal select[name="category_id"]').val(key);
                    $('#add-product-modal .selectpicker').selectpicker('refresh');
                    $("#category-modal").modal('hide');
                    $("#category-form")[0].reset();
                }
            });
        });

        // Ensure Category modal appears above Add Product modal
        $('#category-modal').on('show.bs.modal', function() {
            $(this).css('z-index', '100000');
            setTimeout(function() {
                $('.modal-backdrop').last().css('z-index', '99999');
            }, 10);
        });

        // When Category modal closes, remove its backdrop and ensure Add Product modal is still visible
        $('#category-modal').on('hidden.bs.modal', function() {
            // Remove extra backdrops
            if ($('.modal.show').length) {
                $('.modal-backdrop').slice(1).remove();
                $('body').addClass('modal-open');
            }

            if ($('#add-product-modal').hasClass('show')) {
                $('#add-product-modal').css('z-index', '99999');
            }
        });

        // Tax create ajax
        $('.tax-submit-btn').on("click", function() {
            $.ajax({
                type:'POST',
                url:'{{route('tax.store')}}',
                data: $("#tax-form").serialize(),
                success:function(response) {
                    key = response['id'];
                    value = response['name'];
                    $('#add-product-modal select[name="tax_id"]').append('<option value="'+ key +'">'+ value +'</option>');
                    $('#add-product-modal select[name="tax_id"]').val(key);
                    $('#add-product-modal .selectpicker').selectpicker('refresh');
                    $("#addTax").modal('hide');
                    $("#tax-form")[0].reset();
                }
            });
        });

        // Ensure Tax modal appears above Add Product modal
        $('#addTax').on('show.bs.modal', function() {
            $(this).css('z-index', '100000');
            if ($('#add-product-modal').hasClass('show')) {
                // Keep Add Product modal backdrop but dim it more
                $('.modal-backdrop').not('#addTax').css('z-index', '99999');
            }
        });

        // When Tax modal closes, ensure Add Product modal is still visible
        $('#addTax').on('hidden.bs.modal', function() {
            if ($('#add-product-modal').hasClass('show')) {
                // Restore Add Product modal backdrop z-index
                $('#add-product-modal').css('z-index', '99999');
            }
        });

        // ===== EDIT PRODUCT MODAL HANDLERS =====
        $('#edit-product-modal').on('show.bs.modal', function() {
            $(this).addClass('show');
            $('body').addClass('modal-open');
        });

        $('#edit-product-modal').on('hide.bs.modal', function() {
            // Force remove show class and modal-open
            $(this).removeClass('show');
            $('body').removeClass('modal-open');
            // Remove any Bootstrap modal backdrop
            $('.modal-backdrop').remove();
            // Remove inline display style to allow CSS to control it
            $(this).css('display', '');
        });

        // Close modal when clicking backdrop
        $(document).on('click', '#edit-product-modal .add-product-modal-backdrop', function(e) {
            if ($(e.target).hasClass('add-product-modal-backdrop')) {
                // Force close the modal
                $('#edit-product-modal').removeClass('show');
                $('body').removeClass('modal-open');
                $('.modal-backdrop').remove();
                // Remove inline display style to allow CSS to control it
                $('#edit-product-modal').css('display', '');
                $('#edit-product-modal').modal('hide');
            }
        });

        // Close modal when clicking close button
        $(document).on('click', '#edit-product-modal .add-product-modal-close', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Force close the modal by removing show class
            $('#edit-product-modal').removeClass('show');
            $('body').removeClass('modal-open');
            
            // Remove any Bootstrap modal backdrop that might exist
            $('.modal-backdrop').remove();
            
            // Remove inline display style to allow CSS to control it
            $('#edit-product-modal').css('display', '');
            
            // Also try Bootstrap modal hide
            $('#edit-product-modal').modal('hide');
        });

        // Initialize selectpickers in edit modal
        $('#edit-product-modal').on('shown.bs.modal', function() {
            $('#edit-product-modal .selectpicker').selectpicker({
                liveSearch: false,
                style: 'btn-default',
                width: '100%'
            });
            
            // Reset steps banner scroll position to start (left)
            $('#edit-product-modal .add-product-steps-banner').scrollLeft(0);
        });

        // Close dropdown when option is selected in edit modal
        $(document).on('changed.bs.select', '#edit-product-modal .selectpicker', function (e) {
            var $bootstrapSelect = $(this).closest('.bootstrap-select');
            // Remove open class and close the dropdown
            $bootstrapSelect.removeClass('open show');
            $bootstrapSelect.find('.dropdown-menu').removeClass('show');
            $bootstrapSelect.find('.dropdown-toggle').attr('aria-expanded', 'false').blur();
        });

        // Product Action Menu Dropdown Toggle
        $(document).on('click', '.product-action-menu-btn', function(e) {
            e.stopPropagation();
            var $btn = $(this);
            var $menu = $btn.siblings('.product-action-menu-dropdown');
            var $container = $btn.closest('.product-action-menu-container');
            
            // Close all other menus
            $('.product-action-menu-dropdown').not($menu).removeClass('show');
            
            // Calculate position for fixed positioning
            var btnOffset = $btn.offset();
            var btnHeight = $btn.outerHeight();
            var btnWidth = $btn.outerWidth();
            var menuWidth = 202; // Fixed width from CSS
            var windowWidth = $(window).width();
            var windowHeight = $(window).height();
            var scrollTop = $(window).scrollTop();
            var scrollLeft = $(window).scrollLeft();
            
            // Calculate left position - align to right edge of button
            var leftPosition = btnOffset.left + btnWidth - menuWidth - scrollLeft;
            
            // Adjust if dropdown would go off-screen to the left
            if (leftPosition < 10) {
                leftPosition = btnOffset.left - scrollLeft + 10; // 10px margin from edge
            }
            
            // Adjust if dropdown would go off-screen to the right
            if (leftPosition + menuWidth > windowWidth - 10) {
                leftPosition = windowWidth - menuWidth - 10; // 10px margin from edge
            }
            
            // Position dropdown first (temporarily) to get its height
            $menu.css({
                'position': 'fixed',
                'top': '0',
                'left': leftPosition + 'px',
                'right': 'auto',
                'bottom': 'auto',
                'visibility': 'hidden'
            }).addClass('show');
            
            // Get actual menu height after it's rendered
            var menuHeight = $menu.outerHeight();
            
            // Calculate top position (below button with 4px gap)
            var topPosition = btnOffset.top + btnHeight + 4 - scrollTop;
            
            // Adjust if dropdown would go off-screen at the bottom
            if (topPosition + menuHeight > windowHeight - scrollTop - 10) {
                // Position above button instead
                topPosition = btnOffset.top - menuHeight - 4 - scrollTop;
                // Make sure it doesn't go off-screen at the top
                if (topPosition < 10) {
                    topPosition = 10;
                }
            }
            
            // Apply final position
            $menu.css({
                'position': 'fixed',
                'top': topPosition + 'px',
                'left': leftPosition + 'px',
                'right': 'auto',
                'bottom': 'auto',
                'visibility': 'visible'
            });
        });

        // Close action menu when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.product-action-menu-container').length) {
                $('.product-action-menu-dropdown').removeClass('show');
            }
        });

        // View Product Action
        $(document).on('click', '.product-action-view', function(e) {
            e.stopPropagation();
            var productId = $(this).data('product-id');
            var $row = $(this).closest('tr');
            var product = $row.data('product');
            var imagedata = $row.data('imagedata');
            
            // Try to extract image filename from row's image element if product[18] is invalid
            if(product && product[18] && /^\d+$/.test(product[18].trim())) {
                var $rowImage = $row.find('img').first();
                if($rowImage.length) {
                    var imgSrc = $rowImage.attr('src');
                    if(imgSrc && imgSrc.indexOf('product') !== -1) {
                        // Extract filename from URL
                        var urlParts = imgSrc.split('/');
                        var filename = urlParts[urlParts.length - 1];
                        if(filename && filename !== 'zummXD2dvAtI.png') {
                            product[18] = filename;
                        }
                    }
                }
            }
            
            // Close menu
            $(this).closest('.product-action-menu-dropdown').removeClass('show');
            
            if (product && imagedata) {
                productDetails(product, imagedata);
            }
        });

        // Edit Product Action
        $(document).on('click', '.product-action-edit', function(e) {
            e.stopPropagation();
            var productId = $(this).data('product-id');

            // Close menu
            $(this).closest('.product-action-menu-dropdown').removeClass('show');

            if (productId) {
                // Trigger the edit modal
                $('.edit-product-btn[data-product-id="' + productId + '"]').first().trigger('click');
                // Or directly open modal
                $('#edit-product-modal').modal('show');
                loadEditProductForm(productId);
            }
        });

        // Delete Product Action
        $(document).on('click', '.product-action-delete', function(e) {
            e.stopPropagation();
            var href = $(this).data('href');
            var productId = $(this).data('product-id');
            
            // Close menu
            $(this).closest('.product-action-menu-dropdown').removeClass('show');
            
            if (confirmDelete()) {
                // Construct delete URL if not provided
                if (!href && productId) {
                    href = 'products/' + productId;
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
    });

    $( "#select_all" ).on( "change", function() {
        if ($(this).is(':checked')) {
            $("tbody input[type='checkbox']").prop('checked', true);
        }
        else {
            $("tbody input[type='checkbox']").prop('checked', false);
        }
    });

    $(document).on("click", "tr.product-link td:not(:first-child, :last-child)", function() {
        var $row = $(this).parent();
        var product = $row.data('product');
        var imagedata = $row.data('imagedata');
        // Try to extract image filename from row's image element if product[18] is invalid
        if(product && product[18] && /^\d+$/.test(product[18].trim())) {
            var $rowImage = $row.find('img').first();
            if($rowImage.length) {
                var imgSrc = $rowImage.attr('src');
                if(imgSrc && imgSrc.indexOf('product') !== -1) {
                    // Extract filename from URL
                    var urlParts = imgSrc.split('/');
                    var filename = urlParts[urlParts.length - 1];
                    if(filename && filename !== 'zummXD2dvAtI.png') {
                        product[18] = filename;
                    }
                }
            }
        }
        productDetails(product, imagedata);
    });

    $(document).on("click", ".view", function(){
        var $row = $(this).parent().parent().parent().parent().parent();
        var product = $row.data('product');
        var imagedata = $row.data('imagedata');
        
        // Try to extract image filename from row's image element if product[18] is invalid
        if(product && product[18] && /^\d+$/.test(product[18].trim())) {
            var $rowImage = $row.find('img').first();
            if($rowImage.length) {
                var imgSrc = $rowImage.attr('src');
                if(imgSrc && imgSrc.indexOf('product') !== -1) {
                    // Extract filename from URL
                    var urlParts = imgSrc.split('/');
                    var filename = urlParts[urlParts.length - 1];
                    if(filename && filename !== 'zummXD2dvAtI.png') {
                        product[18] = filename;
                    }
                }
            }
        }
        
        productDetails(product, imagedata);
    });

    // Product Details Modal Action Buttons
    $(document).on('click', '#product-details-delete-btn', function() {
        var productId = $(this).data('product-id');
        var href = $(this).data('href') || 'products/' + productId;
        
        if (confirmDelete()) {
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

    $(document).on('click', '#product-details-edit-btn', function() {
        var productId = $(this).data('product-id');
        if (productId) {
            $('#edit-product-modal').modal('show');
            loadEditProductForm(productId);
        }
    });

    $(document).on('click', '#product-details-history-btn', function() {
        var historyUrl = $(this).data('history-url');
        if (historyUrl) {
            window.location.href = historyUrl;
        }
    });

    $(document).on('click', '#product-details-print-details-btn', function() {
        var divToPrint = document.getElementById('product-details');
        var newWin = window.open('', 'Print-Window');
        newWin.document.open();
        newWin.document.write('<link rel="stylesheet" href="<?php echo asset('vendor/bootstrap/css/bootstrap.min.css') ?>" type="text/css"><style type="text/css">@media print {.modal-dialog { max-width: 1000px;} }</style><body onload="window.print()">' + divToPrint.innerHTML + '</body>');
        newWin.document.close();
        setTimeout(function(){newWin.close();}, 10);
    });

    $(document).on('click', '#product-details-print-barcode-btn', function() {
        var productId = $(this).data('product-id');
        if (productId) {
            window.open('products/print_barcode/' + productId, '_blank');
        }
    });

    function productDetails(product, imagedata) {
        // Parse product data if it's a string
        if (typeof product === 'string') {
            // Try to parse as JSON first
            try {
                var parsed = JSON.parse(product);
                if (Array.isArray(parsed)) {
                    product = parsed;
                } else {
                    // If not JSON array, try comma-separated string
                    product = product.split(',');
                }
            } catch (e) {
                // Not JSON, treat as comma-separated string
                product = product.split(',');
            }
        }
        // Ensure product is an array
        if (!Array.isArray(product)) {
            console.error('Product data is not in expected format:', product);
            return;
        }
        
        // Use imagedata if available, otherwise fall back to product[18]
        var imageFilename = '';
        if (imagedata && imagedata !== '' && imagedata !== 'null' && imagedata !== 'undefined') {
            imageFilename = imagedata;
        } else if (product[18] && product[18] !== '' && product[18] !== 'null' && product[18] !== 'undefined') {
            imageFilename = product[18];
        }
        
        // If imageFilename is just a number, try to extract from table row
        if(imageFilename && /^\d+$/.test(imageFilename.toString().trim())) {
            // product[18] is just a number, not a filename
            // Try to get the image from the clicked row
            var productId = product[12] || '';
            var $clickedRow = $('tr[data-product-id="' + productId + '"]');
            if($clickedRow.length) {
                var $rowImage = $clickedRow.find('img').first();
                if($rowImage.length) {
                    var imgSrc = $rowImage.attr('src');
                    if(imgSrc) {
                        // Extract filename from URL (e.g., "images/product/small/filename.png" -> "filename.png")
                        var urlParts = imgSrc.split('/');
                        var filename = urlParts[urlParts.length - 1];
                        if(filename && filename !== 'zummXD2dvAtI.png') {
                            imageFilename = filename;
                        }
                    }
                }
            }
        }
        
        // Clean up product details field
        if (product[11]) {
            product[11] = product[11].toString().replace(/@/g, '"');
        }
        
        var htmltext = '';
        var mainImageHtml = '';
        var thumbnailsHtml = '';

        // Helper function to check if value is available (not empty, null, undefined, 'N/A', or 'null')
        function hasValue(index) {
            var value = product[index];
            if (value === undefined || value === null || value === '') {
                return false;
            }
            var strValue = value.toString().trim().toUpperCase();
            return strValue !== 'N/A' && strValue !== 'NULL' && strValue !== 'UNDEFINED';
        }
        
        // Helper function to safely get array value
        function getValue(index, defaultValue) {
            if (!hasValue(index)) {
                return defaultValue || '';
            }
            return product[index].toString();
        }
        
        // Helper function to build info item HTML only if value exists
        function buildInfoItem(label, value, isFullWidth) {
            if (!value || value === '') {
                return '';
            }
            var itemClass = isFullWidth ? 'product-details-info-item product-details-full-width' : 'product-details-info-item';
            return '<div class="' + itemClass + '">' +
                '<div class="product-details-info-label">' + label + '</div>' +
                '<div class="product-details-info-value">' + value + '</div>' +
            '</div>';
        }
        
        // Build product details HTML in new format
        htmltext = '';
        
        // Product Name (always show if available)
        var productName = getValue(1, '');
        if (productName) {
            htmltext += '<div class="product-details-info-row">' +
                '<div class="product-details-info-item product-details-full-width">' +
                    '<div class="product-details-info-label">Name</div>' +
                    '<div class="product-details-info-value">' + productName + '</div>' +
                '</div>' +
            '</div>';
        }
        
        // Type and Code row
        var typeValue = getValue(0, '');
        var codeValue = getValue(2, '');
        if (typeValue || codeValue) {
            htmltext += '<div class="product-details-info-row">';
            if (typeValue) {
                htmltext += buildInfoItem('{{__("db.Type")}}', typeValue, false);
            }
            if (codeValue) {
                htmltext += buildInfoItem('{{__("db.Code")}}', codeValue, false);
            }
            htmltext += '</div>';
        }
        
        // Brand and Category row
        var brandValue = getValue(3, '');
        var categoryValue = getValue(4, '');
        if (brandValue || categoryValue) {
            htmltext += '<div class="product-details-info-row">';
            if (brandValue) {
                htmltext += buildInfoItem('{{__("db.Brand")}}', brandValue, false);
            }
            if (categoryValue) {
                htmltext += buildInfoItem('{{__("db.category")}}', categoryValue, false);
            }
            htmltext += '</div>';
        }
        
        // Quantity and Price row
        var quantityValue = getValue(17, '');
        var priceValue = getValue(7, '');
        if (quantityValue || priceValue) {
            htmltext += '<div class="product-details-info-row">';
            if (quantityValue) {
                htmltext += buildInfoItem('{{__("db.Quantity")}}', quantityValue, false);
            }
            if (priceValue) {
                htmltext += buildInfoItem('{{__("db.Price")}}', priceValue, false);
            }
            htmltext += '</div>';
        }
        
        // Alert Quantity row (only if value exists)
        var alertQuantityValue = getValue(10, '');
        if (alertQuantityValue && alertQuantityValue !== '0') {
            htmltext += '<div class="product-details-info-row">' +
                buildInfoItem('{{__("db.Alert Quantity")}}', alertQuantityValue, false) +
            '</div>';
        }
        
        // Tax and Tax Method row
        var taxValue = getValue(8, '');
        var taxMethodValue = getValue(9, '');
        if (taxValue || taxMethodValue) {
            htmltext += '<div class="product-details-info-row">';
            if (taxValue) {
                htmltext += buildInfoItem('{{__("db.Tax")}}', taxValue, false);
            }
            if (taxMethodValue) {
                htmltext += buildInfoItem('{{__("db.Tax Method")}}', taxMethodValue, false);
            }
            htmltext += '</div>';
        }
        
        // Product Details row (only if value exists)
        var productDetailsValue = getValue(11, '');
        if (productDetailsValue) {
            htmltext += '<div class="product-details-info-row">' +
                buildInfoItem('{{__("db.Product Details")}}', productDetailsValue, true) +
            '</div>';
        }

        // Build image gallery
        // Use imageFilename which may have been corrected from table row
        if(imageFilename && imageFilename !== '' && imageFilename !== 'zummXD2dvAtI.png') {
            var product_image = imageFilename.split(",");
            if(product_image.length > 0) {
                // Filter out empty strings and ensure we have valid filenames
                product_image = product_image.filter(function(img) {
                    return img && img.trim() !== '' && img.trim() !== 'zummXD2dvAtI.png';
                });
                
                if(product_image.length > 0) {
                    // Main image (first image) - use small directory for consistency
                    var firstImage = product_image[0].trim();
                    // Check if filename has extension, if not it might be invalid
                    if(firstImage.indexOf('.') === -1) {
                        // If no extension, it's likely not a valid filename, use default
                        mainImageHtml = '<img src="images/product/zummXD2dvAtI.png" alt="No image" class="product-details-main-img">';
                        thumbnailsHtml = '';
                    } else {
                        // Use small directory for main image (as per working URL format)
                        var mainImagePath = 'images/product/small/' + firstImage;
                        mainImageHtml = '<img src="' + mainImagePath + '" alt="Product image" class="product-details-main-img" onerror="this.onerror=null; this.src=\'images/product/zummXD2dvAtI.png\'">';
                        
                        // Thumbnails - only show if there's more than one image
                        // Start from index 1 (second image) since first image is already shown as main image
                        if (product_image.length > 1) {
                            thumbnailsHtml = '<div class="product-details-thumbnails-row">';
                            var thumbnailIndex = 0;
                            for (var i = 1; i < product_image.length; i++) {
                                var imgName = product_image[i].trim();
                                // Skip if no extension
                                if(imgName.indexOf('.') === -1) continue;
                                
                                // Create new row every 2 thumbnails (but not for the first thumbnail)
                                if(thumbnailIndex > 0 && thumbnailIndex % 2 === 0) {
                                    thumbnailsHtml += '</div><div class="product-details-thumbnails-row">';
                                }
                                var thumbnailPath = 'images/product/small/' + imgName;
                                thumbnailsHtml += '<div class="product-details-thumbnail" data-image-index="' + i + '">' +
                                    '<img src="' + thumbnailPath + '" alt="Product thumbnail" class="product-details-thumbnail-img" onerror="this.onerror=null; this.src=\'images/product/zummXD2dvAtI.png\'">' +
                                '</div>';
                                thumbnailIndex++;
                            }
                            thumbnailsHtml += '</div>';
                        } else {
                            // Only one image, no thumbnails needed
                            thumbnailsHtml = '';
                        }
                    }
                } else {
                    mainImageHtml = '<img src="images/product/zummXD2dvAtI.png" alt="No image" class="product-details-main-img">';
                    thumbnailsHtml = '';
                }
            } else {
                mainImageHtml = '<img src="images/product/zummXD2dvAtI.png" alt="No image" class="product-details-main-img">';
                thumbnailsHtml = '';
            }
        } else {
            mainImageHtml = '<img src="images/product/zummXD2dvAtI.png" alt="No image" class="product-details-main-img">';
            thumbnailsHtml = '';
        }
        $("#combo-header").text('');
        $("table.item-list thead").remove();
        $("table.item-list tbody").remove();
        $("table.product-warehouse-list thead").remove();
        $("table.product-warehouse-list tbody").remove();
        $(".product-variant-list thead").remove();
        $(".product-variant-list tbody").remove();
        $(".product-variant-warehouse-list thead").remove();
        $(".product-variant-warehouse-list tbody").remove();
        $("#product-warehouse-section").addClass('d-none');
        $("#product-variant-section").addClass('d-none');
        $("#product-variant-warehouse-section").addClass('d-none');
        if(getValue(0) == 'combo') {
            $("#combo-header").text('{{__("db.Combo Products")}}');
            product_list = (product[13] || '').toString().split(",");
            variant_list = (product[14] || '').toString().split(",");
            qty_list = (product[15] || '').toString().split(",");
            price_list = (product[16] || '').toString().split(",");
            $(".item-list thead").remove();
            $(".item-list tbody").remove();
            var newHead = $("<thead>");
            var newBody = $("<tbody>");
            var newRow = $("<tr>");
            newRow.append('<th>{{__("db.product")}}</th><th>{{__("db.Quantity")}}</th><th>{{__("db.Price")}}</th>');
            newHead.append(newRow);

            $(product_list).each(function(i) {
                if(!variant_list[i])
                    variant_list[i] = 0;
                $.get('products/getdata/' + product_list[i] + '/' + variant_list[i], function(data) {
                    var newRow = $("<tr>");
                    var cols = '';
                    cols += '<td>' + data['name'] +' [' + data['code'] + ']</td>';
                    cols += '<td>' + qty_list[i] + '</td>';
                    cols += '<td>' + price_list[i] + '</td>';

                    newRow.append(cols);
                    newBody.append(newRow);
                });
            });

            $("table.item-list").append(newHead);
            $("table.item-list").append(newBody);
        }
        if(product[0] == 'standard' || product[0] == 'combo') {
            if(product[19]) {
                $.get('products/variant-data/' + product[12], function(variantData) {
                    var newHead = $("<thead>");
                    var newBody = $("<tbody>");
                    var newRow = $("<tr>");
                    newRow.append('<th>{{__("db.Variant")}}</th><th>{{__("db.Item Code")}}</th><th>{{__("db.Additional Cost")}}</th><th>{{__("db.Additional Price")}}</th><th>{{__("db.Qty")}}</th>');
                    newHead.append(newRow);
                    $.each(variantData, function(i) {
                        var newRow = $("<tr>");
                        var cols = '';
                        cols += '<td>' + variantData[i]['name'] + '</td>';
                        cols += '<td>' + variantData[i]['item_code'] + '</td>';
                        if(variantData[i]['additional_cost'])
                            cols += '<td>' + variantData[i]['additional_cost'] + '</td>';
                        else
                            cols += '<td>0</td>';
                        if(variantData[i]['additional_price'])
                            cols += '<td>' + variantData[i]['additional_price'] + '</td>';
                        else
                            cols += '<td>0</td>';
                        cols += '<td>' + variantData[i]['qty'] + '</td>';

                        newRow.append(cols);
                        newBody.append(newRow);
                    });
                    $("table.product-variant-list").append(newHead);
                    $("table.product-variant-list").append(newBody);
                });
                $("#product-variant-section").removeClass('d-none');
            }
            if(role_id <= 2) {
                $.get('products/product_warehouse/' + getValue(12), function(data) {
                    // console.log(data);
                    if(data.product_warehouse[0].length != 0) {
                        warehouse = data.product_warehouse[0];
                        qty = data.product_warehouse[1];
                        batch = data.product_warehouse[2];
                        expired_date = data.product_warehouse[3];
                        imei_numbers = data.product_warehouse[4];
                        // console.log(imei_numbers, 'hi imei');
                        var newHead = $("<thead>");
                        var newBody = $("<tbody>");
                        var newRow = $("<tr>");
                        var productQty = 0;
                        newRow.append('<th>{{__("db.Warehouse")}}</th><th>{{__("db.Batch No")}}</th><th>{{__("db.Expired Date")}}</th><th>{{__("db.Quantity")}}</th><th>{{__("db.IMEI or Serial Numbers")}}</th>');
                        newHead.append(newRow);
                        $.each(warehouse, function(index) {
                            // productQty += qty[index];
                            var newRow = $("<tr>");
                            var cols = '';
                            cols += '<td>' + warehouse[index] + '</td>';
                            cols += '<td>' + batch[index] + '</td>';
                            cols += '<td>' + expired_date[index] + '</td>';
                            cols += '<td>' + qty[index] + '</td>';
                            // console.log(imei_numbers);
                            if (imei_numbers.length <= index) {
                                cols += '<td style="max-height: 100px; overflow-y: auto; word-break: break-word; white-space: normal; display: block; padding-right: 10px;">' + 'N/A' + '</td>';
                            } else {
                                cols += '<td style="max-height: 100px; overflow-y: auto; word-break: break-word; white-space: normal; display: block; padding-right: 10px;">' + imei_numbers[index].split(',').join(",<br/>") + '</td>';
                            }

                            newRow.append(cols);
                            newBody.append(newRow);
                            $("table.product-warehouse-list").append(newHead);
                            $("table.product-warehouse-list").append(newBody);
                        });
                        // console.log(productQty);
                        $("#product-warehouse-section").removeClass('d-none');
                    }
                    if(data.product_variant_warehouse[0].length != 0) {
                        warehouse = data.product_variant_warehouse[0];
                        variant = data.product_variant_warehouse[1];
                        qty = data.product_variant_warehouse[2];
                        var newHead = $("<thead>");
                        var newBody = $("<tbody>");
                        var newRow = $("<tr>");
                        newRow.append('<th>{{__("db.Warehouse")}}</th><th>{{__("db.Variant")}}</th><th>{{__("db.Quantity")}}</th>');
                        newHead.append(newRow);
                        $.each(warehouse, function(index){
                            var newRow = $("<tr>");
                            var cols = '';
                            cols += '<td>' + warehouse[index] + '</td>';
                            cols += '<td>' + variant[index] + '</td>';
                            cols += '<td>' + qty[index] + '</td>';

                            newRow.append(cols);
                            newBody.append(newRow);
                            $("table.product-variant-warehouse-list").append(newHead);
                            $("table.product-variant-warehouse-list").append(newBody);
                        });
                        $("#product-variant-warehouse-section").removeClass('d-none');
                    }
                });
            }
        }

        $('#product-details-info-content').html(htmltext);
        $('#product-details-main-image').html(mainImageHtml);
        $('#product-details-thumbnails').html(thumbnailsHtml);
        
        // Set product ID and URLs for action buttons
        var productId = getValue(12, '');
        var editUrl = 'products/' + productId + '/edit';
        var deleteUrl = 'products/' + productId;
        var historyUrl = 'products/history?product_id=' + productId;
        
        $('#product-details-delete-btn').data('product-id', productId).data('href', deleteUrl);
        $('#product-details-edit-btn').data('product-id', productId).data('edit-url', editUrl);
        $('#product-details-history-btn').data('product-id', productId).data('history-url', historyUrl);
        
        // Thumbnail click handler
        $(document).off('click', '.product-details-thumbnail').on('click', '.product-details-thumbnail', function() {
            var imgSrc = $(this).find('img').attr('src');
            // Use the same small image for main display (since both use small directory)
            var $mainImg = $('#product-details-main-image img');
            $mainImg.attr('src', imgSrc);
            $('.product-details-thumbnail').removeClass('active');
            $(this).addClass('active');
        });
        
        // Don't set any thumbnail as active initially since the main image (first image) is displayed
        // Thumbnails are only for additional images (2nd, 3rd, etc.)
        
        // Handle mobile display
        if (window.innerWidth <= 768) {
            $('#product-details').addClass('show');
            $('body').addClass('modal-open');
            // Remove any existing backdrop
            $('.modal-backdrop').remove();
            // Create backdrop behind modal content
            var backdrop = $('<div class="modal-backdrop fade show"></div>');
            backdrop.css({
                'z-index': '99998',
                'position': 'fixed',
                'top': '0',
                'left': '0',
                'width': '100%',
                'height': '100%',
                'background-color': 'rgba(0, 0, 0, 0.5)',
                'pointer-events': 'none'
            });
            $('body').append(backdrop);
        } else {
            $('#product-details').modal('show');
        }
    }

    // Product Details Modal - Mobile handlers
    $('#product-details').on('show.bs.modal', function() {
        if (window.innerWidth <= 768) {
            $(this).addClass('show');
            $('body').addClass('modal-open');
            // Remove any existing backdrop
            $('.modal-backdrop').remove();
            // Create backdrop behind modal content
            var backdrop = $('<div class="modal-backdrop fade show"></div>');
            backdrop.css({
                'z-index': '99998',
                'position': 'fixed',
                'top': '0',
                'left': '0',
                'width': '100%',
                'height': '100%',
                'background-color': 'rgba(0, 0, 0, 0.5)',
                'pointer-events': 'none'
            });
            $('body').append(backdrop);
        }
    });

    $('#product-details').on('hide.bs.modal', function() {
        if (window.innerWidth <= 768) {
            $(this).removeClass('show');
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
        }
    });

    // Close button handler for mobile
    $(document).on('click', '#product-details-close-btn', function() {
        if (window.innerWidth <= 768) {
            $('#product-details').removeClass('show');
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
        } else {
            $('#product-details').modal('hide');
        }
    });

    // Prevent backdrop clicks from closing modal on mobile - only close button should close
    $(document).on('click', '.modal-backdrop', function(e) {
        e.stopPropagation();
        // Don't close modal on backdrop click - user must use close button
    });

    $(document).ready(function() {
        var table = $('#product-data-table').DataTable( {
            responsive: false,
            fixedHeader: {
                header: true,
                footer: true
            },
            "processing": true,
            "serverSide": true,
            "ajax":{
                url:"products/product-data",
                data:{
                    all_permission: all_permission,
                    warehouse_id: warehouse_id,

                },
                dataType: "json",
                type:"post"
            },
            "createdRow": function( row, data, dataIndex ) {
                $(row).addClass('product-link');
                // Store product data as JSON string for proper parsing
                if (data['product']) {
                    if (Array.isArray(data['product'])) {
                        $(row).attr('data-product', JSON.stringify(data['product']));
                    } else {
                        $(row).attr('data-product', data['product']);
                    }
                }
                // Store imagedata
                if (data['imagedata']) {
                    $(row).attr('data-imagedata', data['imagedata']);
                }
                // store numeric product id explicitly to avoid parsing issues
                $(row).data('productId', data['id']);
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
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f><"d-none"B>>rtip',
            order:[['2', 'asc']],
            'columnDefs': [
                {
                    "orderable": false,
                    'targets': (function() {
                        var targets = [0, 9, 10];
                        if (lastColumnIndex > 10) {
                            targets.push(lastColumnIndex);
                        }
                        return targets;
                    })()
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
            'select': { style: 'multi', selector: 'td:first-child'},
            'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
            buttons: [
                {
                    extend: 'pdf',
                    text: '<i title="export to pdf" class="fa fa-file-pdf-o"></i>',
                    exportOptions: {
                        columns: ':visible:not(.not-exported)',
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
                        columns: ':visible:not(.not-exported)',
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
                    }
                },
                {
                    extend: 'csv',
                    text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
                    exportOptions: {
                        columns: ':visible:not(.not-exported)',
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
                    }
                },
                {
                    extend: 'print',
                    text: '<i title="print" class="fa fa-print"></i>',
                    exportOptions: {
                        columns: ':visible:not(.not-exported)',
                        rows: ':visible',
                    },
                },
                {
                    text: '<i title="delete" class="dripicons-cross"></i>',
                    className: 'buttons-delete',
                    action: function ( e, dt, node, config ) {
                        if(user_verified == '1') {
                            product_id.length = 0;
                            $(':checkbox:checked').each(function(i){
                                if(i){
                                    var $row = $(this).closest('tr');
                                    var explicitId = $row.data('productId');
                                    if(explicitId !== undefined && explicitId !== null) {
                                        product_id.push(parseInt(explicitId));
                                    } else {
                                        var product_data = $row.data('product');
                                        if(product_data && product_data[12] !== undefined) {
                                            var fallbackId = parseInt(product_data[12]);
                                            if(!isNaN(fallbackId)) product_id.push(fallbackId);
                                        }
                                    }
                                }
                            });
                            // ensure only valid numeric ids are sent
                            product_id = product_id.filter(function(v){ return typeof v === 'number' && !isNaN(v); });
                            console.log('Final product_id array before deletion:', product_id);
                            if(product_id.length && confirmDelete()) {
                                $.ajax({
                                    type:'POST',
                                    url:'products/deletebyselection',
                                    data:{
                                        productIdArray: product_id
                                    },
                                    success:function(data) {
                                        alert(data);
                                        //dt.rows({ page: 'current', selected: true }).deselect();
                                        dt.rows({ page: 'current', selected: true }).remove().draw(false);
                                    }
                                });
                            }
                            else if(!product_id.length)
                                alert('No product is selected!');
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
                updateCustomPagination(api);
            },
            initComplete: function() {
                var api = this.api();
                updateCustomPagination(api);
            }
        } );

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
            $('.product-pagination-info').text('No data available');
            $('.product-pagination-prev').prop('disabled', true);
            $('.product-pagination-next').prop('disabled', true);
            $('.product-pagination-middle').find('.product-pagination-page, .product-pagination-ellipsis').remove();
            
            var rowsText = pageLength === -1 ? 'All' : pageLength;
            $('.product-pagination-rows-text').text(rowsText + ' data per row');
            return;
        }

        $('.product-pagination-info').text('Page ' + currentPage + ' of ' + totalPages);

        var rowsText = pageLength === -1 ? 'All' : pageLength;
        $('.product-pagination-rows-text').text(rowsText + ' data per row');

        $('.product-pagination-prev').prop('disabled', currentPage === 1);
        $('.product-pagination-next').prop('disabled', currentPage === totalPages || totalPages === 0);

        generatePageNumbers(currentPage, totalPages, api);
    }

    function generatePageNumbers(currentPage, totalPages, api) {
        var $middle = $('.product-pagination-middle');
        $middle.find('.product-pagination-page, .product-pagination-ellipsis').remove();

        var prevBtn = $middle.find('.product-pagination-prev');
        var nextBtn = $middle.find('.product-pagination-next');

        if (totalPages === 0) {
            return;
        }

        if (totalPages <= 7) {
            for (var i = 1; i <= totalPages; i++) {
                var $btn = $('<button>')
                    .addClass('product-pagination-btn product-pagination-page')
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
                .addClass('product-pagination-btn product-pagination-page')
                .attr('type', 'button')
                .attr('data-page', 1)
                .text('1');
            if (currentPage === 1) $first.addClass('active');
            nextBtn.before($first);

            if (currentPage > 3) {
                nextBtn.before($('<span>').addClass('product-pagination-ellipsis').text('...'));
            }

            var startPage = Math.max(2, currentPage - 1);
            var endPage = Math.min(totalPages - 1, currentPage + 1);

            for (var i = startPage; i <= endPage; i++) {
                var $btn = $('<button>')
                    .addClass('product-pagination-btn product-pagination-page')
                    .attr('type', 'button')
                    .attr('data-page', i)
                    .text(i);
                if (i === currentPage) {
                    $btn.addClass('active');
                }
                nextBtn.before($btn);
            }

            if (currentPage < totalPages - 2) {
                nextBtn.before($('<span>').addClass('product-pagination-ellipsis').text('...'));
            }

            var $last = $('<button>')
                .addClass('product-pagination-btn product-pagination-page')
                .attr('type', 'button')
                .attr('data-page', totalPages)
                .text(totalPages);
            if (currentPage === totalPages) $last.addClass('active');
            nextBtn.before($last);
        }
    }

    // Pagination button click handlers
    $(document).on('click', '.product-pagination-page', function() {
        var page = parseInt($(this).data('page')) - 1;
        var table = $('#product-data-table').DataTable();
        table.page(page).draw('page');
    });

    $(document).on('click', '.product-pagination-prev', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#product-data-table').DataTable();
            table.page('previous').draw('page');
        }
    });

    $(document).on('click', '.product-pagination-next', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#product-data-table').DataTable();
            table.page('next').draw('page');
        }
    });

    // Rows per page dropdown
    $(document).on('click', '.product-pagination-rows', function(e) {
        e.stopPropagation();
        
        $('.product-pagination-rows-dropdown').remove();
        
        var $dropdown = $('<div>').addClass('product-pagination-rows-dropdown');
        var options = [10, 25, 50, -1];
        var labels = ['10', '25', '50', 'All'];
        
        var table = $('#product-data-table').DataTable();
        var currentLength = table.page.len();
        
        options.forEach(function(opt, index) {
            var $option = $('<div>')
                .addClass('product-pagination-rows-option')
                .text(labels[index])
                .data('value', opt);
            if (opt === currentLength) {
                $option.addClass('active');
            }
            $dropdown.append($option);
        });

        var $rows = $(this);
        var offset = $rows.offset();
        var containerOffset = $('.product-pagination-container').offset();
        
        $dropdown.css({
            position: 'absolute',
            top: offset.top - containerOffset.top + $rows.outerHeight() + 4,
            right: containerOffset.left + $('.product-pagination-container').outerWidth() - offset.left - $rows.outerWidth(),
            zIndex: 1000
        });

        $('.product-pagination-container').append($dropdown);

        $dropdown.on('click', '.product-pagination-rows-option', function(e) {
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

    if(all_permission.indexOf("products-delete") == -1)
        $('.buttons-delete').addClass('d-none');

    $('select').selectpicker();

    // Mobile Bottom Sheet Functions
    function openMobileBottomSheet(modalId) {
        var $modal = $('#' + modalId);
        $modal.addClass('show');
        $('body').css('overflow', 'hidden');
        
        // Sync checkmarks with desktop dropdown state
        if (modalId === 'mobile-show-row-modal') {
            syncMobileShowRowState();
        }
    }

    function closeMobileBottomSheet(modalId) {
        var $modal = $('#' + modalId);
        $modal.removeClass('show');
        $('body').css('overflow', '');
    }

    function syncMobileShowRowState() {
        $('.mobile-bottom-sheet-option').each(function() {
            var column = $(this).data('column');
            var $desktopOption = $('.product-show-row-option[data-column="' + column + '"]');
            if ($desktopOption.hasClass('unchecked')) {
                $(this).removeClass('active');
            } else {
                $(this).addClass('active');
            }
        });
    }

    // Close mobile bottom sheet when clicking overlay or close button
    $(document).on('click', '.mobile-bottom-sheet-overlay, .mobile-bottom-sheet-close', function() {
        var $modal = $(this).closest('.mobile-bottom-sheet');
        closeMobileBottomSheet($modal.attr('id'));
    });

    // Prevent closing when clicking on content
    $(document).on('click', '.mobile-bottom-sheet-content', function(e) {
        e.stopPropagation();
    });

    // Mobile Show Row Option Click Handler
    $(document).on('click', '.mobile-bottom-sheet-option', function(e) {
        e.stopPropagation();
        var option = $(this);
        var column = option.data('column');
        var table = $('#product-data-table').DataTable();
        
        // Toggle active state
        if (option.hasClass('active')) {
            option.removeClass('active');
        } else {
            option.addClass('active');
        }
        
        // Also update desktop dropdown state
        var $desktopOption = $('.product-show-row-option[data-column="' + column + '"]');
        if (option.hasClass('active')) {
            $desktopOption.removeClass('unchecked');
        } else {
            $desktopOption.addClass('unchecked');
        }
        
        if (column === 'all') {
            if (option.hasClass('active')) {
                $('.mobile-bottom-sheet-option').addClass('active');
                $('.product-show-row-option').removeClass('unchecked');
            } else {
                $('.mobile-bottom-sheet-option').removeClass('active');
                $('.product-show-row-option').addClass('unchecked');
            }
        } else {
            if (!option.hasClass('active')) {
                $('.mobile-bottom-sheet-option[data-column="all"]').removeClass('active');
                $('.product-show-row-option[data-column="all"]').addClass('unchecked');
            } else {
                var allChecked = true;
                $('.mobile-bottom-sheet-option').not('[data-column="all"]').each(function() {
                    if (!$(this).hasClass('active')) {
                        allChecked = false;
                        return false;
                    }
                });
                if (allChecked) {
                    $('.mobile-bottom-sheet-option[data-column="all"]').addClass('active');
                    $('.product-show-row-option[data-column="all"]').removeClass('unchecked');
                }
            }
        }
        
        var columnMap = {
            'name': 1,
            'code': 2,
            'brand': 3,
            'category': 4,
            'qty': 5,
            'unit': 6,
            'price': 7,
            'cost': 8,
            'stock_worth': 9,
            'user_name': 10,
            'actions': -1
        };
        
        if (column === 'all') {
            var show = option.hasClass('active');
            table.columns(':gt(0)').visible(show);
        } else {
            var columnIndex = columnMap[column];
            if (columnIndex !== undefined && columnIndex >= 0) {
                var show = option.hasClass('active');
                table.column(columnIndex).visible(show);
            }
        }
    });

    // Mobile Export Option Click Handler
    $(document).on('click', '.mobile-bottom-sheet-export-option', function(e) {
        e.stopPropagation();
        var option = $(this);
        var exportType = option.data('export');
        var table = $('#product-data-table').DataTable();
        
        closeMobileBottomSheet('mobile-export-modal');
        
        // Trigger the same export action as desktop
        if (exportType === 'pdf') {
            table.button('.buttons-pdf').trigger();
        } else if (exportType === 'xlsx') {
            table.button('.buttons-excel').trigger();
        } else if (exportType === 'csv') {
            table.button('.buttons-csv').trigger();
        } else if (exportType === 'print') {
            var divToPrint = document.getElementById("product-data-table");
            var newWin = window.open("");
            newWin.document.write('<link rel="stylesheet" href="<?php echo asset('vendor/bootstrap/css/bootstrap.min.css') ?>" type="text/css"><style type="text/css">@media print {.modal-dialog { max-width: 1000px;} }</style><body onload="window.print()">' + divToPrint.innerHTML + '</body>');
            newWin.document.close();
        }
    });

    // Initialize active state for mobile show row options
    $(document).ready(function() {
        $('.mobile-bottom-sheet-option').addClass('active');
    });

    // Import Product Modal - Handle backdrop and centering
    $('#importProduct').on('shown.bs.modal', function() {
        $('body').addClass('product-import-modal-open');
        var $modal = $(this);
        var $dialog = $modal.find('.modal-dialog');
        $dialog.css({
            'margin-top': '0',
            'margin-bottom': '0'
        });
        
        // Style backdrop
        $('.modal-backdrop').css({
            'background': 'rgba(10, 10, 10, 0.20)',
            'backdrop-filter': 'blur(4px)',
            '-webkit-backdrop-filter': 'blur(4px)'
        });
    });

    $('#importProduct').on('hidden.bs.modal', function() {
        $('body').removeClass('product-import-modal-open');
        
        // Reset backdrop
        $('.modal-backdrop').css({
            'background': '',
            'backdrop-filter': '',
            '-webkit-backdrop-filter': ''
        });
    });

    // Import Product Modal - Handle file selection
    $('#product-csv-file-input').on('change', function(e) {
        var fileInput = this;
        var fileName = fileInput.files[0]?.name;
        if (fileName) {
            // Validate file extension
            var fileExtension = fileName.split('.').pop().toLowerCase();
            if (fileExtension !== 'csv') {
                alert('Please select a CSV file. Selected file: ' + fileName);
                $(fileInput).val('');
                return;
            }
            
            // Update button text to show selected file
            $('.product-import-upload-btn-text').text(fileName.length > 20 ? fileName.substring(0, 20) + '...' : fileName);
            
            // Auto-submit form when file is selected
            setTimeout(function() {
                var form = $('#importProduct form')[0];
                if (form.checkValidity()) {
                    form.submit();
                } else {
                    form.reportValidity();
                }
            }, 100);
        }
    });
    
    // Reset import modal when closed
    $('#importProduct').on('hidden.bs.modal', function() {
        $('#product-csv-file-input').val('');
        $('.product-import-upload-btn-text').text("Upload");
    });
    
    // Handle form submission errors
    $('#importProduct form').on('submit', function(e) {
        var fileInput = $('#product-csv-file-input')[0];
        if (!fileInput.files || !fileInput.files[0]) {
            e.preventDefault();
            alert('Please select a CSV file to upload.');
            return false;
        }
    });

    // Import POS Product Modal - Handle backdrop and centering
    $('#importProductPos').on('shown.bs.modal', function() {
        $('body').addClass('product-import-modal-open');
        var $modal = $(this);
        var $dialog = $modal.find('.modal-dialog');
        $dialog.css({
            'margin-top': '0',
            'margin-bottom': '0'
        });

        $('.modal-backdrop').css({
            'background': 'rgba(10, 10, 10, 0.20)',
            'backdrop-filter': 'blur(4px)',
            '-webkit-backdrop-filter': 'blur(4px)'
        });
    });

    $('#importProductPos').on('hidden.bs.modal', function() {
        $('body').removeClass('product-import-modal-open');
        $('.modal-backdrop').css({
            'background': '',
            'backdrop-filter': '',
            '-webkit-backdrop-filter': ''
        });
    });

    $('#product-pos-csv-file-input').on('change', function() {
        var fileInput = this;
        var fileName = fileInput.files[0]?.name;
        if (fileName) {
            var fileExtension = fileName.split('.').pop().toLowerCase();
            if (fileExtension !== 'csv') {
                alert('Please select a CSV file. Selected file: ' + fileName);
                $(fileInput).val('');
                return;
            }

            $('.product-pos-import-upload-btn-text').text(fileName.length > 20 ? fileName.substring(0, 20) + '...' : fileName);

            setTimeout(function() {
                var form = $('#importProductPos form')[0];
                if (form.checkValidity()) {
                    form.submit();
                } else {
                    form.reportValidity();
                }
            }, 100);
        }
    });

    $('#importProductPos').on('hidden.bs.modal', function() {
        $('#product-pos-csv-file-input').val('');
        $('.product-pos-import-upload-btn-text').text("Upload");
    });

    $('#importProductPos form').on('submit', function(e) {
        var fileInput = $('#product-pos-csv-file-input')[0];
        if (!fileInput.files || !fileInput.files[0]) {
            e.preventDefault();
            alert('Please select a CSV file to upload.');
            return false;
        }
    });

</script>
@endpush

@push('css')
<style>
    /* Main Product Container */
    .product-main-container {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        align-self: stretch;
        border-radius: 12px;
        background: var(--Greyscale-0, #FFF);
    }

    /* Product Page Header Container */
    .product-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
    }

    /* Product Page Header Content */
    .product-page-header-content {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 8px;
        flex: 1 0 0;
        align-self: stretch;
    }


    /* Product Page Title */
    .product-page-title {
        align-self: stretch;
        color: var(--text-black-900, #000);
        font-family: "Public Sans";
        font-size: 28px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.56px;
        margin: 0;
    }

    /* Product Add Button */
    .product-add-btn {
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

    .product-add-btn svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .product-add-btn span {
        color: var(--Greyscale-0, #FFF);
        text-align: center;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .product-add-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
    }

    .product-add-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    .product-add-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    .product-import-btn {
        display: flex;
        height: 40px;
        padding: 0 20px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        text-decoration: none;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .product-import-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
        color: var(--Greyscale-900, #030712);
        text-decoration: none;
    }

    .product-import-btn svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    /* Product Navigation Container */
    .product-nav-container {
        align-self: stretch;
        padding-bottom: 16px;
        padding-left: 20px;
        padding-right: 20px;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        display: flex !important;
        width: 100%;
        visibility: visible !important;
        opacity: 1 !important;
    }

    /* Product Navigation Right Side */
    .product-nav-right {
        display: flex !important;
        justify-content: flex-start;
        align-items: center;
        gap: 12px;
        visibility: visible !important;
        opacity: 1 !important;
        width: auto;
    }

    /* Product Navigation Dropdown Container */
    .product-nav-dropdown {
        position: relative;
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
    }

    /* Product Navigation Dropdown Button */
    .product-nav-dropdown-btn {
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

    .product-nav-dropdown-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .product-nav-dropdown-btn:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Dropdown Icon */
    .product-nav-dropdown-icon {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .product-nav-dropdown-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Dropdown Text */
    .product-nav-dropdown-text {
        white-space: nowrap;
    }

    /* Dropdown Arrow */
    .product-nav-dropdown-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .product-nav-dropdown-arrow svg {
        width: 20px;
        height: 20px;
    }

    /* Show Row Button - Different text color */
    .product-nav-dropdown-btn-show {
        color: var(--text-black-900, #000);
    }

    /* Filter Icon - Smaller size */
    .product-nav-filter-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        aspect-ratio: 1/1;
        flex-shrink: 0;
    }

    .product-nav-filter-icon svg {
        width: 16px;
        height: 16px;
    }

    /* Product Navigation Search Container */
    .product-nav-search {
        display: flex !important;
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
        visibility: visible !important;
        opacity: 1 !important;
    }

    /* Search Icon */
    .product-nav-search-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        aspect-ratio: 1/1;
    }

    .product-nav-search-icon svg {
        width: 16px;
        height: 16px;
    }

    /* Search Input */
    .product-nav-search-input {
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

    .product-nav-search-input::placeholder {
        color: var(--Greyscale-300, #99A1AF);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .product-nav-search-input:focus {
        outline: none;
    }

    .product-nav-search:focus-within {
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Product Filter Container */
    .product-filter-container {
        position: relative;
    }

    /* Product Filter Dropdown */
    .product-filter-dropdown {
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

    .product-filter-dropdown.show {
        display: flex;
    }

    /* Filter Form - Full Width */
    #product-filter-form {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 0;
    }

    /* Filter Section */
    .product-filter-section {
        display: flex;
        padding: 12px;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    /* Filter Section Header */
    .product-filter-section-header {
        display: flex;
        padding: 0;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    /* Filter Section Title */
    .product-filter-section-title {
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

    /* Filter Location Wrapper */
    .product-filter-location-wrapper {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
        width: 100%;
    }

    /* Filter Location Badges Container */
    .product-filter-location-badges {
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
    .product-filter-location-badge {
        display: flex;
        padding: 4px 8px;
        align-items: center;
        gap: 8px;
        border-radius: 6px;
        border: 1px solid var(--Greyscale-50, #F3F4F6);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    .product-filter-badge-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
    }

    .product-filter-badge-close {
        color: var(--Greyscale-600, #4B5563);
        cursor: pointer;
        font-size: 16px;
        line-height: 1;
        padding-left: 4px;
        transition: color 0.2s ease;
    }

    .product-filter-badge-close:hover {
        color: var(--Greyscale-900, #030712);
    }

    /* Filter Submit Button */
    .product-filter-submit-btn {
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

    .product-filter-submit-btn:hover {
        background: #1e5fd8;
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
        font-style: normal;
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

    /* Specific icon sizes */
    .product-export-option[data-export="pdf"] .product-export-icon svg {
        width: 12px;
        height: 13px;
    }

    .product-export-option[data-export="xlsx"] .product-export-icon svg {
        width: 16.007px;
        height: 16.007px;
    }

    .product-export-option[data-export="csv"] .product-export-icon svg {
        width: 13px;
        height: 10px;
    }

    .product-export-option[data-export="print"] .product-export-icon svg {
        width: 12.158px;
        height: 12.159px;
    }

    /* Export Text */
    .product-export-text {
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

    /* Hide DataTables responsive control column (+ icon) */
    .dtr-control,
    .dtr-data,
    td.dtr-control,
    th.dtr-control,
    .dtr-control:before {
        display: none !important;
        visibility: hidden !important;
    }

    /* Hide responsive control column in table */
    #product-data-table thead th.dtr-control,
    #product-data-table tbody td.dtr-control,
    #product-data-table thead th:first-child.dtr-control,
    #product-data-table tbody td:first-child.dtr-control {
        display: none !important;
        visibility: hidden !important;
        width: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    /* Hide any plus icons in first column */
    #product-data-table tbody td:first-child:before,
    #product-data-table tbody td:first-child .dtr-control:before {
        display: none !important;
        content: none !important;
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

    /* Product Content Sections */
    .product-content-section {
        width: 100%;
        padding: 0 20px 20px 20px;
        display: flex;
        flex-direction: column;
    }

    /* Product Table Wrapper */
    .product-table-wrapper {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        flex: 1 0 0;
        align-self: stretch;
        width: 100%;
    }

    .product-table-wrapper .table-responsive {
        width: 100%;
        display: flex;
        flex-direction: column;
    }

    .product-table-wrapper .modern-table {
        width: 100% !important;
        min-width: 100%;
        margin: 0;
    }

    #product-data-table_wrapper {
        width: 100% !important;
        padding: 0 !important;
    }

    #product-data-table_wrapper .dataTables_scroll {
        width: 100% !important;
    }

    /* Product Pagination Container */
    .product-pagination-container {
        display: flex;
        padding: 16px 0;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-radius: 0 0 8px 8px;
        position: relative;
    }

    /* Pagination Left - Page Info */
    .product-pagination-left {
        display: flex;
        width: 200px;
        align-items: flex-end;
        gap: 10px;
    }

    .product-pagination-info {
        color: var(--Greyscale-400, #6A7282);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    /* Pagination Middle - Buttons */
    .product-pagination-middle {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    /* Pagination Button Base */
    .product-pagination-btn {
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

    .product-pagination-btn:hover:not(:disabled) {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .product-pagination-btn:disabled {
        background: var(--Greyscale-100, #E5E7EB);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        cursor: not-allowed;
        opacity: 0.6;
    }

    /* Previous/Next Buttons */
    .product-pagination-prev,
    .product-pagination-next {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .product-pagination-prev:disabled {
        background: var(--Greyscale-100, #E5E7EB);
    }

    /* Page Number Buttons */
    .product-pagination-page {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .product-pagination-page.active {
        border: 1px solid var(--Primary-500---Base, #2D71F8);
        background: var(--Greyscale-0, #FFF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    .product-pagination-page:hover:not(.active) {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Pagination Ellipsis */
    .product-pagination-ellipsis {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        padding: 0 4px;
    }

    /* Pagination Right - Rows Per Page */
    .product-pagination-right {
        display: flex;
        align-items: center;
    }

    .product-pagination-rows {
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

    .product-pagination-rows:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .product-pagination-rows-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
    }

    .product-pagination-rows-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .product-pagination-rows-arrow svg {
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
    .product-pagination-rows-dropdown {
        position: absolute;
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 8px;
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        padding: 4px;
        min-width: 120px;
        z-index: 1000;
    }

    .product-pagination-rows-option {
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 6px;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .product-pagination-rows-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .product-pagination-rows-option.active {
        background: var(--Primary-50, #EFF6FF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    /* Product Action Menu Container */
    .product-action-menu-container {
        position: relative;
        display: inline-block;
        z-index: 1;
    }

    /* Action Menu Button (Three Dots) */
    .product-action-menu-btn {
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

    .product-action-menu-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .product-action-menu-btn svg {
        width: 20px;
        height: 20px;
    }

    /* Action Menu Dropdown */
    .product-action-menu-dropdown {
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

    .product-action-menu-dropdown.show {
        display: flex;
    }

    /* Action Menu Option */
    .product-action-menu-option {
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

    .product-action-menu-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .product-action-menu-option svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .product-action-menu-option span {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    .product-action-delete span {
        color: var(--Alert-Error-100, #D54033);
    }

    /* Add Product Modal Styles */
    #add-product-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1050;
        overflow: hidden;
    }

    #add-product-modal.show {
        display: flex;
    }

    body.modal-open {
        overflow: hidden;
    }

    /* Modal Backdrop */
    .add-product-modal-backdrop {
        position: absolute;
        width: 100%;
        height: 100%;
        background: var(--Overlay, rgba(10, 10, 10, 0.20));
        backdrop-filter: blur(4px);
    }

    /* Modal Container - Positioned at right end */
    .add-product-modal-container {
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
    .add-product-modal-content {
        display: flex;
        width: 519px;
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
    .add-product-modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
    }

    .add-product-modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%; /* 21.6px */
        letter-spacing: -0.36px;
        margin: 0;
    }

    .add-product-modal-close {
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

    .add-product-modal-close:hover {
        opacity: 0.7;
    }

    .add-product-modal-close svg {
        width: 20px;
        height: 20px;
    }

    /* Steps Banner */
    .add-product-steps-banner {
        display: flex;
        padding: 24px 24px 24px 24px;
        justify-content: flex-start;
        align-items: center;
        align-self: stretch;
        background: var(--Primary-50, #EFF5FF);
        gap: 32px;
        overflow-x: hidden;
        overflow-y: hidden;
    }

    .add-product-step-item {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .add-product-step-number {
        display: flex;
        width: 32px;
        height: 32px;
        padding: 10px;
        justify-content: center;
        align-items: center;
        gap: 10px;
        aspect-ratio: 1/1;
        border-radius: 60px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Primary-500---Base, #2D71F8);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%; /* 19.2px */
        letter-spacing: -0.32px;
    }

    .add-product-step-text {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%; /* 24px */
        letter-spacing: -0.16px;
        white-space: nowrap;
    }

    /* Step Content */
    .add-product-step-content {
        flex: 1 1 auto;
        align-self: stretch;
        overflow-y: auto;
        min-height: 0;
    }

    /* Form Styles */
    .add-product-form {
        display: flex;
        padding: 24px;
        flex-direction: column;
        align-items: flex-start;
        gap: 24px;
        flex: 1 0 0;
        align-self: stretch;
    }

    /* Edit modal - full width form groups */
    #edit-product-modal .add-product-form-group {
        width: 100%;
        max-width: 100%;
        flex: 1 1 100%;
    }
    
    #edit-product-modal .add-product-form-group.full-width {
        width: 100%;
        max-width: 100%;
        flex: 1 1 100%;
    }
    
    /* Make single form groups in rows full width */
    #edit-product-modal .row .add-product-form-group:only-child,
    #edit-product-modal .row .form-group:only-child,
    #edit-product-modal .add-product-form-row .add-product-form-group:only-child,
    #edit-product-modal .add-product-form-row .form-group:only-child {
        width: 100%;
        max-width: 100%;
        flex: 1 1 100%;
    }
    
    /* Make form groups directly in form full width */
    #edit-product-modal .add-product-form > .add-product-form-group,
    #edit-product-modal .add-product-form > .form-group {
        width: 100%;
        max-width: 100%;
        flex: 1 1 100%;
    }
    
    /* Ensure columns with single form groups are full width */
    #edit-product-modal .col-md-6:has(.add-product-form-group:only-child),
    #edit-product-modal .col-md-12:has(.add-product-form-group:only-child),
    #edit-product-modal .col-md-4:has(.add-product-form-group:only-child),
    #edit-product-modal .col-sm-6:has(.add-product-form-group:only-child),
    #edit-product-modal .col-sm-12:has(.add-product-form-group:only-child) {
        width: 100%;
        max-width: 100%;
    }
    
    .add-product-form-group {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
    }

    .add-product-label {
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .add-product-input,
    .add-product-select,
    .add-product-textarea {
        display: flex;
        height: 48px;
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
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
        width: 100%;
    }

    .add-product-input:focus,
    .add-product-select:focus,
    .add-product-textarea:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Remove number input spinners */
    .add-product-input[type=number]::-webkit-outer-spin-button,
    .add-product-input[type=number]::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .add-product-input[type=number] {
        -moz-appearance: textfield;
    }

    .add-product-textarea {
        height: auto;
        min-height: 120px;
        resize: vertical;
        padding: 12px;
    }

    /* Code Input Wrapper */
    .add-product-code-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        position: relative;
    }

    .add-product-code-wrapper .add-product-input {
        flex: 1;
    }

    .add-product-generate-btn {
        display: flex;
        width: 48px;
        height: 48px;
        padding: 0;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        cursor: pointer;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .add-product-generate-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .add-product-generate-btn i {
        color: var(--Greyscale-900, #030712);
        font-size: 16px;
    }

    /* Product Photos Container */
    .add-product-photos-container {
        display: flex;
        flex-direction: column;
        gap: 16px;
        align-items: flex-start;
        align-self: stretch;
        padding: 0;
        border-radius: 0;
        border: none;
        box-shadow: none;
        background: transparent;
    }

    .add-product-photos-container.has-content {
        padding: 16px 24px 16px 16px;
        border-radius: 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        background: var(--Greyscale-0, #FFF);
    }

    .add-product-photos-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
    }

    .add-product-photos-title {
        color: var(--Greyscale-800, #161924);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.16px;
        margin: 0;
    }

    .add-product-photos-clear-all {
        color: #D54033;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.14px;
        background: none;
        border: none;
        cursor: pointer;
        padding: 0;
        transition: opacity 0.2s ease;
    }

    .add-product-photos-clear-all:hover {
        opacity: 0.8;
    }

    .add-product-photos-grid {
        display: flex;
        flex-direction: column;
        gap: 4px;
        width: 100%;
    }

    .add-product-photos-grid-items {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        width: 100%;
    }

    .add-product-photos-row {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 8px;
        width: 100%;
    }

    .add-product-photo-item {
        position: relative;
        width: 82px;
        height: 82px;
        border-radius: 8px;
        overflow: hidden;
        flex-shrink: 0;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .add-product-photo-item.thumbnail {
        border: 2px solid var(--Primary-500---Base, #2D71F8);
    }

    .add-product-photo-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 8px;
    }

    .add-product-photo-thumbnail-badge {
        position: absolute;
        bottom: 4px;
        left: 50%;
        transform: translateX(-50%);
        background: var(--Primary-500---Base, #2D71F8);
        color: var(--Primary-50, #EFF5FF);
        padding: 0 8px;
        border-radius: 4px;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 10px;
        font-style: normal;
        font-weight: 600;
        line-height: 150%;
        letter-spacing: -0.3px;
        white-space: nowrap;
    }

    .add-product-photo-remove {
        position: absolute;
        top: 4px;
        right: 4px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: rgba(0, 0, 0, 0.6);
        border: none;
        color: #FFF;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        transition: background 0.2s ease;
        z-index: 2;
        line-height: 1;
    }

    .add-product-photo-remove:hover {
        background: rgba(0, 0, 0, 0.8);
    }

    .add-product-photo-placeholder {
        position: relative;
        width: 82px;
        height: 82px;
        border-radius: 8px;
        background: var(--Greyscale-50, #F3F4F6);
        border: 2px solid var(--Greyscale-100, #E5E7EB);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .add-product-photo-placeholder:hover {
        background: var(--Greyscale-100, #E5E7EB);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .add-product-photo-placeholder-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .add-product-photo-placeholder-icon svg {
        width: 32px;
        height: 32px;
    }

    .add-product-file-input {
        position: absolute;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 1;
        top: 0;
        left: 0;
    }

    /* Empty State UI */
    .add-product-photos-empty-state {
        display: flex;
        gap: 16px;
        align-items: center;
        padding: 16px 24px 16px 16px;
        width: 100%;
        position: relative;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 16px;
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        background: var(--Greyscale-0, #FFF);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .add-product-photos-empty-state:hover {
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .add-product-photos-empty-content {
        display: flex;
        flex: 1 0 0;
        gap: 16px;
        align-items: center;
        min-width: 0;
    }

    .add-product-photos-empty-icon-area {
        display: flex;
        flex-direction: row;
        align-items: center;
        align-self: stretch;
        aspect-ratio: 48/48;
        background: var(--Greyscale-50, #F3F4F6);
        border-radius: 8px;
        overflow: hidden;
        flex-shrink: 0;
        height: 48px;
        width: 48px;
        justify-content: center;
    }

    .add-product-photos-empty-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .add-product-photos-empty-icon svg {
        width: 32px;
        height: 32px;
    }

    .add-product-photos-empty-text {
        display: flex;
        flex: 1 0 0;
        flex-direction: column;
        gap: 4px;
        align-items: flex-start;
        min-width: 0;
    }

    .add-product-photos-empty-title {
        color: var(--Greyscale-800, #161924);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.16px;
        margin: 0;
    }

    .add-product-photos-empty-list {
        display: block;
        color: var(--Greyscale-600, #5A5C66);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: -0.12px;
        width: 233px;
        white-space: pre-wrap;
        margin: 0;
        padding-left: 18px;
    }

    .add-product-photos-empty-list li {
        margin-bottom: 0;
        margin-left: 0;
    }

    .add-product-photos-empty-list li:last-child {
        margin-bottom: 0;
    }

    .add-product-photos-empty-upload-btn {
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        height: 36px;
        border-radius: 9px;
        display: flex;
        gap: 8px;
        align-items: center;
        justify-content: center;
        padding: 0 16px;
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
        cursor: pointer;
        transition: all 0.2s ease;
        flex-shrink: 0;
        position: relative;
        z-index: 3;
    }

    .add-product-photos-empty-state .add-product-file-input {
        position: absolute;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 1;
        top: 0;
        left: 0;
    }

    /* Product Variants Section */
    .add-product-variant-section {
        display: flex;
        flex-direction: column;
        gap: 8px;
        align-items: flex-start;
        align-self: stretch;
    }

    .add-product-variant-toggle-wrapper {
        display: flex;
        flex-direction: column;
        gap: 6px;
        width: 100%;
    }

    .add-product-variant-toggle-row {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
    }

    .add-product-variant-toggle-row .add-product-variant-toggle-title {
        margin: 0;
        flex: 1;
    }

    .add-product-variant-toggle-label {
        display: flex;
        align-items: center;
        cursor: pointer;
        flex-shrink: 0;
    }

    .add-product-variant-toggle-checkbox {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }

    .add-product-variant-toggle-slider {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
        background: var(--Greyscale-200, #D1D5DB);
        border-radius: 12px;
        transition: background 0.3s ease;
        opacity: 0.9;
    }

    .add-product-variant-toggle-slider:before {
        content: "";
        position: absolute;
        height: 20px;
        width: 20px;
        left: 2px;
        bottom: 2px;
        background: var(--Greyscale-0, #FFF);
        border-radius: 50%;
        transition: transform 0.3s ease;
    }

    .add-product-variant-toggle-checkbox:checked + .add-product-variant-toggle-slider {
        background: var(--Primary-500---Base, #2D71F8);
    }

    .add-product-variant-toggle-checkbox:checked + .add-product-variant-toggle-slider:before {
        transform: translateX(20px);
    }

    .add-product-variant-toggle-content {
        display: flex;
        flex: 1 0 0;
        flex-direction: column;
        gap: 4px;
        align-items: flex-start;
        min-width: 0;
    }

    /* When used within toggle row, content is just the title */
    .add-product-variant-toggle-row .add-product-variant-toggle-content {
        flex: 1;
        margin: 0;
    }

    /* Description when separate from title */
    .add-product-variant-toggle-wrapper > .add-product-variant-toggle-description {
        margin-left: 56px; /* Align with title (44px slider + 12px gap) */
        color: var(--Greyscale-600, #6A7282);
        font-size: 14px;
        line-height: 1.4;
    }

    .add-product-variant-toggle-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.16px;
    }

    .add-product-variant-toggle-description {
        color: #707070;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: -0.14px;
    }

    .add-product-variant-container {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        align-self: stretch;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        overflow: hidden;
    }

    .add-product-variant-input-section {
        display: flex;
        flex-direction: column;
        gap: 16px;
        padding: 16px;
        width: 100%;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .add-product-variant-item-wrapper {
        display: flex;
        flex-direction: column;
        gap: 16px;
        width: 100%;
        position: relative;
    }

    .add-product-variant-item {
        display: flex;
        flex-direction: column;
        gap: 6px;
        width: 100%;
    }

    .add-product-variant-item-label {
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .add-product-variant-option-input {
        display: flex;
        height: 48px;
        padding: 8px 12px;
        align-items: center;
        gap: 12px;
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

    .add-product-variant-option-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .add-product-variant-values-container {
        display: flex;
        min-height: 48px;
        padding: 8px 10px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        flex-wrap: wrap;
        min-height: 48px;
    }

    .add-product-variant-value-badge {
        display: flex;
        gap: 8px;
        align-items: center;
        padding: 4px 8px;
        border-radius: 6px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        flex-shrink: 0;
    }

    .add-product-variant-value-text {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.14px;
    }

    .add-product-variant-value-remove {
        width: 14px;
        height: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: var(--Greyscale-400, #6A7282);
        transition: color 0.2s ease;
        flex-shrink: 0;
    }

    .add-product-variant-value-remove:hover {
        color: var(--Greyscale-900, #030712);
    }

    .add-product-variant-value-input {
        flex: 1;
        border: none;
        outline: none;
        background: transparent;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
        min-width: 100px;
    }

    .add-product-variant-add-section {
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding: 16px;
        width: 100%;
        background: var(--Greyscale-50, #F3F4F6);
    }

    .add-product-variant-add-btn {
        display: flex;
        height: 40px;
        padding: 0 20px;
        gap: 8px;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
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
        width: 100%;
    }

    .add-product-variant-add-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .add-product-variant-add-btn svg {
        width: 16.667px;
        height: 16.667px;
        color: currentColor;
    }

    .add-product-variant-remove-btn {
        position: absolute;
        top: 16px;
        right: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-900, #030712);
        cursor: pointer;
        transition: all 0.2s ease;
        flex-shrink: 0;
        font-size: 18px;
        line-height: 1;
    }

    .add-product-variant-remove-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .add-product-photos-empty-upload-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    /* Modal Footer */
    .add-product-modal-footer {
        display: flex;
        padding: 24px;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 24px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .add-product-continue-btn {
        display: flex;
        height: 48px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        align-self: stretch;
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
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .add-product-continue-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    .add-product-continue-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    .add-product-continue-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Bootstrap Select Styling for Modal */
    #add-product-modal .bootstrap-select {
        width: 100% !important;
    }

    #add-product-modal .bootstrap-select > .dropdown-toggle {
        display: flex;
        height: 48px;
        padding: 8px 48px 8px 12px;
        align-items: center;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB) !important;
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    #add-product-modal .bootstrap-select > .dropdown-toggle:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    #add-product-modal .bootstrap-select .filter-option {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-weight: 400;
    }

    #add-product-modal .bootstrap-select .dropdown-toggle::after {
        display: none;
    }

    /* Hide default modal backdrop */
    #add-product-modal + .modal-backdrop {
        display: none !important;
    }

    /* Select Wrapper with Add Button */
    .add-product-select-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        align-self: stretch;
    }

    .add-product-select-wrapper .add-product-select {
        flex: 1;
    }

    .add-product-add-btn {
        display: flex;
        width: 48px;
        height: 48px;
        padding: 0;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        cursor: pointer;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .add-product-add-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .add-product-add-btn svg {
        width: 16px;
        height: 16px;
        color: var(--Greyscale-900, #030712);
    }

    /* Toggle Switch */
    .add-product-toggle-label {
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
    }

    .add-product-toggle {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }

    .add-product-toggle-slider {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
        background: var(--Greyscale-200, #D1D5DB);
        border-radius: 24px;
        transition: background 0.3s ease;
    }

    .add-product-toggle-slider:before {
        content: "";
        position: absolute;
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background: var(--Greyscale-0, #FFF);
        border-radius: 50%;
        transition: transform 0.3s ease;
    }

    .add-product-toggle:checked + .add-product-toggle-slider {
        background: var(--Primary-500---Base, #2D71F8);
    }

    .add-product-toggle:checked + .add-product-toggle-slider:before {
        transform: translateX(20px);
    }

    .add-product-toggle-text {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
    }

    /* Radio Buttons */
    .add-product-radio-group {
        display: flex;
        align-items: center;
        gap: 24px;
    }

    .add-product-radio-label {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
    }

    .add-product-radio {
        width: 20px;
        height: 20px;
        cursor: pointer;
        accent-color: var(--Primary-500---Base, #2D71F8);
    }

    .add-product-radio-text {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
    }

    /* Warehouse Pricing Table */
    .add-product-warehouse-pricing {
        width: 100%;
    }

    .add-product-warehouse-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .add-product-warehouse-table thead {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .add-product-warehouse-table th {
        padding: 12px 16px;
        text-align: left;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .add-product-warehouse-table td {
        padding: 12px 16px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
    }

    .add-product-warehouse-table tbody tr:last-child td {
        border-bottom: none;
    }

    .add-product-warehouse-table .add-product-input {
        height: 40px;
        margin: 0;
    }

    /* Back Button */
    .add-product-back-btn {
        display: flex;
        height: 48px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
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

    .add-product-back-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    /* Footer with two buttons */
    .add-product-modal-footer {
        display: flex;
        padding: 24px;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .add-product-modal-footer .add-product-continue-btn {
        flex: 1;
        margin-left: auto;
    }

    /* Active Step Styling */
    .add-product-step-item.active .add-product-step-number {
        background: var(--Primary-500---Base, #2D71F8);
        color: var(--Greyscale-0, #FFF);
        border-color: var(--Primary-500---Base, #2D71F8);
    }

    /* Finished Step Styling */
    .add-product-step-item.finished .add-product-step-number {
        display: flex;
        width: 32px;
        height: 32px;
        padding: 0;
        justify-content: center;
        align-items: center;
        gap: 0;
        aspect-ratio: 1/1;
        border-radius: 60px;
        background: var(--Primary-500---Base, #2D71F8);
        border-color: var(--Primary-500---Base, #2D71F8);
        color: transparent;
        font-size: 0;
        line-height: 0;
        box-sizing: border-box;
        position: relative;
        overflow: hidden;
    }

    .add-product-step-item.finished .add-product-step-number::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 20 20' fill='none'%3E%3Cpath d='M16.6663 5.41699L7.49967 14.5837L3.33301 10.417' stroke='white' stroke-width='1.25' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: center;
        background-size: contain;
    }

    /* Warranty/Guarantee Wrapper */
    .add-product-warranty-wrapper {
        display: flex;
        gap: 6px;
        align-items: flex-start;
        width: 100%;
    }

    .add-product-warranty-amount {
        width: 160px;
        flex-shrink: 0;
    }

    .add-product-warranty-type {
        flex: 1 0 0;
    }

    /* Unit Modal Modern UI */
    #add-unit-modal .modal-dialog {
        max-width: 519px;
        width: 519px;
        margin: 1.75rem auto;
    }

    #add-unit-modal .modal-content {
        display: flex;
        width: 519px;
        flex-direction: column;
        align-items: flex-start;
        flex-shrink: 0;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    #add-unit-modal .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    #add-unit-modal .modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    #add-unit-modal .close {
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

    #add-unit-modal .modal-body {
        display: flex;
        padding: 24px;
        flex-direction: column;
        align-items: flex-start;
        align-self: stretch;
    }

    #add-unit-modal .unit-submit-btn {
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
        cursor: pointer;
        transition: all 0.2s ease;
        width: 100%;
    }

    #add-unit-modal .unit-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    #add-unit-modal .unit-submit-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    #add-unit-modal .unit-submit-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Category Modal Modern UI */
    #category-modal .modal-dialog {
        max-width: 519px;
        width: 519px;
        margin: 1.75rem auto;
    }

    #category-modal .modal-content {
        display: flex;
        width: 519px;
        flex-direction: column;
        align-items: flex-start;
        flex-shrink: 0;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    #category-modal .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    #category-modal .modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    #category-modal .close {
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

    #category-modal .close:hover {
        opacity: 0.7;
    }

    #category-modal .close svg {
        width: 20px;
        height: 20px;
    }

    #category-modal .modal-body {
        padding: 24px;
        width: 100%;
    }

    #category-modal .edit-modal-form-row {
        display: flex;
        gap: 24px;
        align-items: flex-start;
        margin-bottom: 24px;
        width: 100%;
    }

    #category-modal .edit-modal-form-row:last-of-type {
        margin-bottom: 0;
    }

    #category-modal .edit-modal-form-row .form-group {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        flex: 1 0 0;
        margin-bottom: 0;
    }

    #category-modal .category-modal-label {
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

    #category-modal .category-modal-input {
        display: flex;
        height: 48px;
        padding: 8px 12px;
        align-items: center;
        gap: 12px;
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

    #category-modal .category-modal-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    #category-modal .category-modal-select {
        display: flex;
        height: 48px;
        padding: 8px 12px;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    #category-modal .category-modal-checkbox-label {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
    }

    #category-modal .category-modal-checkbox {
        width: 20px;
        height: 20px;
        cursor: pointer;
        accent-color: var(--Primary-500---Base, #2D71F8);
    }

    #category-modal .category-modal-section-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        margin: 0;
    }

    #category-modal .category-submit-btn-container {
        display: flex;
        padding: 24px 0 0 0;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
    }

    #category-modal .category-submit-btn {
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
        cursor: pointer;
        transition: all 0.2s ease;
    }

    #category-modal .category-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    #category-modal .category-submit-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    #category-modal .category-submit-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Brand Modal Modern UI */
    #addBrand .modal-dialog {
        max-width: 519px;
        width: 519px;
        margin: 1.75rem auto;
    }

    #addBrand .modal-content {
        display: flex;
        width: 519px;
        flex-direction: column;
        align-items: flex-start;
        flex-shrink: 0;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    #addBrand .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    #addBrand .modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    #addBrand .close {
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

    #addBrand .close:hover {
        opacity: 0.7;
    }

    #addBrand .close svg {
        width: 20px;
        height: 20px;
    }

    #addBrand .modal-body {
        padding: 24px;
        width: 100%;
    }

    #addBrand .brand-submit-btn-container {
        display: flex;
        padding: 24px 0 0 0;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
    }

    #addBrand .brand-submit-btn {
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
        cursor: pointer;
        transition: all 0.2s ease;
    }

    #addBrand .brand-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    #addBrand .brand-submit-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    #addBrand .brand-submit-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Product Details Modal Styles */
    .product-details-modal-dialog {
        max-width: 656px;
        margin: auto;
    }

    .product-details-modal-content {
        display: flex;
        width: 656px;
        flex-direction: column;
        align-items: flex-start;
        flex-shrink: 0;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .product-details-modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .product-details-modal-title {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    .product-details-modal-close {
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

    .product-details-modal-close:hover {
        opacity: 0.7;
    }

    .product-details-modal-close svg {
        width: 20px;
        height: 20px;
    }

    .product-details-modal-body {
        display: flex;
        padding: 24px;
        flex-direction: column;
        align-items: flex-start;
        gap: 40px;
        align-self: stretch;
        border-bottom: 1px solid var(--border-normal-100, #EFEFEF);
    }

    .product-details-main-content {
        display: flex;
        align-items: flex-start;
        gap: 24px;
        align-self: stretch;
        min-width: 0;
        width: 100%;
    }

    .product-details-images-section {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 4px;
    }

    .product-details-main-image {
        width: 180px;
        height: 180px;
        aspect-ratio: 1/1;
        border-radius: 4px;
        background: lightgray 50% / cover no-repeat;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-details-main-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 4px;
    }

    .product-details-thumbnails {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
        align-self: stretch;
    }

    .product-details-thumbnails-row {
        display: flex;
        align-items: flex-start;
        gap: 4px;
        align-self: stretch;
    }

    .product-details-thumbnail {
        height: 88px;
        flex: 1 0 0;
        aspect-ratio: 1/1;
        border-radius: 4px;
        background: lightgray 50% / cover no-repeat;
        overflow: hidden;
        cursor: pointer;
        border: 2px solid transparent;
        transition: border-color 0.2s ease;
    }

    .product-details-thumbnail:hover {
        border-color: var(--Primary-500---Base, #2D71F8);
    }

    .product-details-thumbnail.active {
        border-color: var(--Primary-500---Base, #2D71F8);
    }

    .product-details-thumbnail-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 2px;
    }

    .product-details-info-section {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
        flex: 1 0 0;
        min-width: 0;
    }

    .product-details-info-content {
        display: flex;
        flex-direction: column;
        gap: 16px;
        width: 100%;
        min-width: 0;
    }

    .product-details-info-row {
        display: flex;
        align-items: flex-start;
        gap: 24px;
        align-self: stretch;
        min-width: 0;
    }

    .product-details-info-item {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 4px;
        flex: 1 0 0;
        min-width: 0;
    }

    .product-details-info-item.product-details-full-width {
        flex: 1 0 0;
        width: 100%;
    }

    .product-details-info-label {
        align-self: stretch;
        color: var(--text-normal-600, #707070);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: -0.14px;
    }

    .product-details-info-value {
        align-self: stretch;
        color: var(--text-black-900, #000);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.16px;
        word-wrap: break-word;
        overflow-wrap: break-word;
        white-space: normal;
        overflow: visible;
        min-width: 0;
    }

    .product-details-modal-footer {
        display: flex;
        padding: 24px;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
    }

    .product-details-action-btn {
        display: flex;
        height: 108px;
        padding: 32px 16px;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 8px;
        flex: 1 0 0;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .product-details-action-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .product-details-action-btn svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .product-details-action-btn span {
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .product-details-delete-btn span {
        color: var(--Alert-Error-100, #D54033);
    }

    .product-details-print-barcode-btn {
        border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
        background: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
    }

    .product-details-print-barcode-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    .product-details-print-barcode-btn span {
        color: var(--text-white-0, #FFF);
    }

    /* Mobile View Styles */
    @media (max-width: 768px) {
        /* Main Navbar - Mobile Fixes - Single Row */
        header.container-fluid {
            height: 56px;
            min-height: 56px;
            padding: 8px 12px;
            flex-wrap: nowrap;
            overflow: hidden;
        }
        
        nav.navbar {
            width: 100%;
            flex-wrap: nowrap;
            gap: 6px;
            align-items: center;
            overflow: hidden;
        }
        
        nav.navbar > .d-flex {
            flex: 0 0 auto;
            min-width: 0;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }
        
        nav.navbar > .d-flex .menu-btn {
            flex-shrink: 0;
            width: 28px;
            height: 28px;
            padding: 0;
        }
        
        nav.navbar > .d-flex .menu-btn i {
            font-size: 14px;
        }
        
        /* Mobile Logo - appears beside hamburger */
        nav.navbar > .d-flex .navbar-logo-mobile {
            display: block !important;
            flex-shrink: 0;
            height: 32px;
            width: auto;
            max-width: 100px;
            margin-left: 0;
            text-decoration: none;
        }
        
        nav.navbar > .d-flex .navbar-logo-mobile img {
            height: 100%;
            width: auto;
            max-height: 32px;
            object-fit: contain;
            display: block;
        }
        
        nav.navbar > .d-flex .navbar-logo-mobile span {
            display: block;
            line-height: 32px;
        }
        
        nav.navbar > .d-flex .ml-3 {
            display: none !important;
        }
        
        nav.navbar .nav-menu {
            flex: 0 0 auto;
            width: auto;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 0;
            flex-wrap: nowrap;
            margin-left: auto;
            overflow: visible;
        }
        
        /* nav.navbar .nav-menu .nav-item {
            margin: 0;
            flex-shrink: 0;
        } */
        
        nav.navbar .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item) {
            width: 28px;
            height: 28px;
            flex-shrink: 0;
            padding: 0;
        }
        
        nav.navbar .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item) i {
            font-size: 13px;
        }
        
        nav.navbar .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item) svg {
            width: 14px;
            height: 14px;
        }
        
        nav.navbar .nav-menu .btn-pos {
            height: 28px;
            padding: 0 8px;
            font-size: 11px;
            flex-shrink: 0;
        }
        
        nav.navbar .nav-menu .btn-pos span {
            display: none;
        }
        
        nav.navbar .nav-menu .btn-pos svg {
            width: 14px;
            height: 14px;
        }
        
        nav.navbar .nav-menu .dropdown > a {
            height: 28px;
            padding: 0 8px;
            font-size: 11px;
            flex-shrink: 0;
            white-space: nowrap;
        }
        
        nav.navbar .nav-menu .dropdown > a svg {
            width: 12px;
            height: 12px;
            margin-left: 2px;
        }
        
        nav.navbar .nav-menu .nav-item.dropdown > a {
            padding: 0 6px;
            font-size: 11px;
            height: 28px;
            flex-shrink: 0;
            white-space: nowrap;
        }
        
        nav.navbar .nav-menu .nav-item.dropdown > a i {
            font-size: 12px;
            margin-right: 4px;
        }
        
        nav.navbar .nav-menu .nav-item.dropdown > a span {
            display: none;
        }
        
        nav.navbar .nav-menu .nav-item.dropdown > a .fa-angle-down {
            font-size: 10px;
            margin-left: 2px;
        }
        
        /* Hide "Add New" dropdown on mobile - it's a div.dropdown, not nav-item */
        nav.navbar .nav-menu > .dropdown {
            display: none !important;
        }
        
        /* Hide user profile dropdown on mobile - it's the last nav-item.dropdown */
        nav.navbar .nav-menu .nav-item.dropdown:last-child {
            display: none !important;
        }
        
        nav.navbar .dropdown-menu {
            position: absolute;
            right: 0;
            left: auto;
            margin-top: 8px;
            min-width: 180px;
            z-index: 1000;
        }
        
        /* Breadcrumb Section - Mobile */
        .breadcrumb-section {
            padding: 8px 16px !important;
            font-size: 11px !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
        }
        
        /* Ensure navbar doesn't overlap with breadcrumb */
        .page {
            padding-top: 0;
        }
        
        header.container-fluid {
            position: relative;
            z-index: 100;
        }
        
        /* Prevent any overflow issues */
        nav.navbar * {
            box-sizing: border-box;
        }
        
        /* Ensure all navbar content fits in one row */
        @media (max-width: 480px) {
            nav.navbar > .d-flex .ml-3 {
                max-width: 60px;
                font-size: 11px;
            }
            
            nav.navbar .nav-menu {
                gap: 3px;
            }
            
            nav.navbar .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item) {
                width: 26px;
                height: 26px;
            }
            
            nav.navbar .nav-menu .dropdown > a,
            nav.navbar .nav-menu .btn-pos,
            nav.navbar .nav-menu .nav-item.dropdown > a {
                height: 26px;
                padding: 0 6px;
                font-size: 10px;
            }
        }
        
        /* Product Page Header - Mobile */
        .product-page-header {
            display: flex;
            padding: 16px;
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: flex-start;
            align-items: center;
            gap: 12px;
            align-self: stretch;
        }

        /* Product Page Header Content - Mobile */
        .product-page-header-content {
            width: 100%;
            flex: 0 0 100%;
            order: 1;
        }

        /* Product Page Title - Mobile */
        .product-page-title {
            align-self: stretch;
            color: var(--text-black-900, #000);
            font-family: "Public Sans";
            font-size: 28px;
            font-style: normal;
            font-weight: 500;
            line-height: 120%; /* 33.6px */
            letter-spacing: -0.56px;
            margin: 0;
        }

        /* Import CSV Button - Mobile */
        .product-import-btn {
            display: flex;
            height: 36px;
            padding: 0 16px;
            justify-content: center;
            align-items: center;
            gap: 6px;
            flex: 1 1 calc(50% - 6px);
            min-width: 0;
            border-radius: 8px;
            border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
            background: var(--text-black-900, #000);
            box-shadow: 0 0 0 1px #000, 0 0 0 2px #000, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
            color: var(--Greyscale-0, #FFF);
            text-align: center;
            font-family: "Public Sans";
            font-size: 13px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            letter-spacing: -0.13px;
            border: none;
            border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
            order: 2;
            white-space: nowrap;
        }

        .product-import-btn svg {
            display: flex;
            width: 16px;
            height: 16px;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
        }

        /* Add Product Button - Mobile */
        .product-add-btn {
            display: flex;
            height: 36px;
            padding: 0 16px;
            justify-content: center;
            align-items: center;
            gap: 6px;
            flex: 1 1 calc(50% - 6px);
            min-width: 0;
            border-radius: 8px;
            border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
            background: var(--Primary-500---Base, #2D71F8);
            box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
            order: 3;
            white-space: nowrap;
        }

        .product-add-btn svg {
            display: flex;
            width: 16px;
            height: 16px;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
        }
        
        .product-add-btn span {
            font-size: 13px;
        }

        /* Product Navigation Container - Mobile */
        .product-nav-container {
            display: flex;
            padding: 16px 20px;
            flex-direction: column;
            align-items: flex-start;
            gap: 24px;
            align-self: stretch;
        }

        /* Product Navigation Title - Mobile */
        .product-nav-container::before {
            content: "Product List";
            display: block;
            color: var(--Greyscale-900, #030712);
            font-family: "Public Sans";
            font-size: 16px;
            font-style: normal;
            font-weight: 500;
            line-height: 120%; /* 19.2px */
            letter-spacing: -0.32px;
            margin-bottom: 0;
        }

        /* Product Nav Right - Mobile */
        .product-nav-right {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            width: 100%;
        }

        /* Search and Filter Row - Mobile (same row, 75% and 25% width) */
        .product-nav-search {
            flex: 0 0 calc(75% - 6px);
            width: calc(75% - 6px);
        }

        .product-filter-container {
            flex: 0 0 calc(25% - 6px);
            width: calc(25% - 6px);
        }

        .product-nav-filter-btn {
            width: 100%;
        }

        /* Show Row Button - Mobile (separate row) */
        .product-show-row-container {
            flex: 0 0 100%;
            width: 100%;
        }

        .product-show-row-container .product-nav-dropdown-btn {
            width: 100%;
        }

        /* Export/Print List Button - Mobile (separate row) */
        .product-export-container {
            flex: 0 0 100%;
            width: 100%;
        }

        .product-export-container .product-nav-dropdown-btn {
            width: 100%;
        }

        /* Hide desktop dropdowns on mobile */
        .product-show-row-dropdown,
        .product-export-dropdown,
        .product-filter-dropdown {
            display: none !important;
        }

        /* Add Product Modal - Mobile (Slide from bottom) */
        #add-product-modal {
            z-index: 99999;
            padding: 0 !important;
            margin: 0 !important;
        }

        #add-product-modal.show {
            display: flex !important;
        }

        #add-product-modal .add-product-modal-backdrop {
            background: rgba(0, 0, 0, 0.5);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        #add-product-modal.show .add-product-modal-backdrop {
            opacity: 1;
        }

        #add-product-modal .add-product-modal-container {
            position: absolute;
            right: 0;
            left: 0;
            top: auto;
            bottom: 0;
            width: 100% !important;
            max-width: 100% !important;
            height: auto;
            max-height: 95vh;
            margin: 0 !important;
            padding: 0 !important;
            transform: translateY(100%);
            transition: transform 0.3s ease;
            border-radius: 20px 20px 0 0;
            overflow: hidden;
        }

        #add-product-modal.show .add-product-modal-container {
            transform: translateY(0);
        }

        #add-product-modal .add-product-modal-content {
            width: 100% !important;
            max-width: 100% !important;
            max-height: 95vh;
            margin: 0 !important;
            border-radius: 20px 20px 0 0;
            overflow: hidden;
        }

        #add-product-modal .add-product-modal-header {
            padding: 20px;
            border-radius: 20px 20px 0 0;
            position: sticky;
            top: 0;
            background: #fff;
            z-index: 10;
        }

        #add-product-modal .add-product-modal-title {
            font-size: 18px;
        }

        #add-product-modal .add-product-modal-close {
            width: 40px;
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 8px;
        }

        #add-product-modal .add-product-modal-close:hover {
            background: var(--Greyscale-50, #F3F4F6);
        }

        /* Step content scrollable area for mobile */
        #add-product-modal .add-product-step-content {
            padding: 16px 20px;
            max-height: calc(95vh - 220px);
            overflow-y: auto;
        }

        #add-product-modal .add-product-steps-banner {
            padding: 24px 24px 24px 24px;
            gap: 32px;
            flex-wrap: nowrap;
            justify-content: flex-start;
            overflow-x: auto;
            overflow-y: hidden;
            /* Hide scrollbar but keep functionality */
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* IE and Edge */
        }

        /* Hide scrollbar for Chrome, Safari and Opera */
        #add-product-modal .add-product-steps-banner::-webkit-scrollbar {
            display: none;
        }

        #add-product-modal .add-product-step-item {
            flex: 0 0 auto;
        }

        #add-product-modal .add-product-step-text {
            font-size: 16px;
        }

        #add-product-modal .add-product-step-number {
            width: 32px;
            height: 32px;
            font-size: 16px;
        }

        #add-product-modal .add-product-modal-footer {
            padding: 16px 20px;
            position: sticky;
            bottom: 0;
            background: #fff;
            z-index: 10;
            border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        }

        /* Step indicator adjustments for mobile */
        #add-product-modal .add-product-step-indicator {
            padding: 0;
            margin-bottom: 16px;
        }

        /* Form field adjustments for mobile */
        #add-product-modal .add-product-form-row {
            flex-direction: column;
            gap: 16px;
        }

        #add-product-modal .add-product-form-group {
            width: 100%;
        }

        /* Full width form groups for edit modal */
        #edit-product-modal .add-product-form-group.full-width {
            width: 100%;
            max-width: 100%;
            flex: 1 1 100%;
        }

        #edit-product-modal .add-product-form-group {
            width: 100%;
            max-width: 100%;
            flex: 1 1 100%;
        }

        /* Mobile toggle adjustments */
        #add-product-modal .add-product-variant-toggle-wrapper,
        #edit-product-modal .add-product-variant-toggle-wrapper {
            gap: 12px;
        }

        #add-product-modal .add-product-variant-toggle-row,
        #edit-product-modal .add-product-variant-toggle-row {
            gap: 12px;
        }

        #add-product-modal .add-product-variant-toggle-wrapper > .add-product-variant-toggle-description,
        #edit-product-modal .add-product-variant-toggle-wrapper > .add-product-variant-toggle-description {
            margin-left: 56px;
            font-size: 13px;
        }
        
        /* Make single form groups in rows full width on mobile */
        #edit-product-modal .row .add-product-form-group:only-child,
        #edit-product-modal .row .form-group:only-child {
            width: 100%;
            max-width: 100%;
            flex: 1 1 100%;
        }
        
        /* Make form groups directly in form full width */
        #edit-product-modal .add-product-form > .add-product-form-group,
        #edit-product-modal .add-product-form > .form-group {
            width: 100%;
            max-width: 100%;
            flex: 1 1 100%;
        }

        /* Mobile toggle adjustments for edit modal */
        @media (max-width: 768px) {
            #edit-product-modal .add-product-variant-toggle-wrapper {
                gap: 12px;
            }

            #edit-product-modal .add-product-variant-toggle-row {
                gap: 12px;
            }

            #edit-product-modal .add-product-variant-toggle-wrapper > .add-product-variant-toggle-description {
                margin-left: 56px;
                font-size: 13px;
            }
        }
        
        #add-product-modal .add-product-form-group.half-width {
            width: 100%;
        }

        /* Photo upload section for mobile */
        #add-product-modal .product-photos-container {
            flex-direction: column;
        }

        #add-product-modal .product-photos-list {
            flex-wrap: wrap;
            justify-content: flex-start;
        }

        /* Adjust input heights for mobile touch */
        #add-product-modal input[type="text"],
        #add-product-modal input[type="number"],
        #add-product-modal textarea,
        #add-product-modal .bootstrap-select > .dropdown-toggle {
            min-height: 48px;
        }

        /* Advanced options section for mobile */
        #add-product-modal .add-product-advanced-section {
            padding: 16px;
        }

        #add-product-modal .add-product-advanced-toggle {
            padding: 12px 16px;
        }

        /* Footer buttons for mobile */
        #add-product-modal .add-product-back-btn,
        #add-product-modal .add-product-continue-btn {
            height: 48px;
            font-size: 16px;
        }

        /* Brand, Tax, Category Modals - Mobile (Slide from bottom, above Add Product modal) */
        #addBrand,
        #addTax,
        #category-modal {
            z-index: 100000 !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        #addBrand.show,
        #addTax.show,
        #category-modal.show {
            display: block !important;
        }

        #addBrand .modal-backdrop,
        #addTax .modal-backdrop,
        #category-modal .modal-backdrop {
            z-index: 99999 !important;
            background: rgba(0, 0, 0, 0.6);
        }

        #addBrand .modal-dialog,
        #addTax .modal-dialog,
        #category-modal .modal-dialog {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            margin: 0 !important;
            max-width: 100% !important;
            width: 100% !important;
            transform: translateY(100%);
            transition: transform 0.3s ease;
            max-height: 90vh;
        }

        #addBrand.show .modal-dialog,
        #addTax.show .modal-dialog,
        #category-modal.show .modal-dialog {
            transform: translateY(0);
        }

        #addBrand .modal-content,
        #addTax .modal-content,
        #category-modal .modal-content {
            border-radius: 20px 20px 0 0;
            margin: 0;
            max-height: 90vh;
            overflow-y: auto;
        }

        #addBrand .modal-header,
        #addTax .modal-header,
        #category-modal .modal-header {
            padding: 20px;
            border-radius: 20px 20px 0 0;
            position: sticky;
            top: 0;
            background: #fff;
            z-index: 10;
            border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        }

        #addBrand .modal-title,
        #addTax .modal-title,
        #category-modal .modal-title {
            font-size: 18px;
            font-weight: 600;
        }

        #addBrand .close,
        #addTax .close,
        #category-modal .close {
            width: 40px;
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 8px;
            padding: 0;
            margin: 0;
        }

        #addBrand .close:hover,
        #addTax .close:hover,
        #category-modal .close:hover {
            background: var(--Greyscale-50, #F3F4F6);
        }

        #addBrand .modal-body,
        #addTax .modal-body,
        #category-modal .modal-body {
            padding: 20px;
            max-height: calc(90vh - 100px);
            overflow-y: auto;
            overflow-x: hidden;
            width: 100%;
            box-sizing: border-box;
        }

        #addBrand .form-group,
        #addTax .form-group,
        #category-modal .form-group {
            margin-bottom: 20px;
            width: 100%;
            box-sizing: border-box;
        }

        #addBrand input[type="text"],
        #addBrand input[type="file"],
        #addTax input[type="text"],
        #addTax input[type="number"],
        #category-modal input[type="text"],
        #category-modal select,
        #category-modal textarea {
            min-height: 48px;
            font-size: 16px;
            width: 100%;
            box-sizing: border-box;
            max-width: 100%;
        }

        #category-modal .edit-modal-form-row {
            flex-direction: column;
            gap: 20px;
        }

        #category-modal .edit-modal-form-row .form-group {
            width: 100%;
            flex: 1 1 100%;
        }

        #addBrand .btn,
        #addTax .btn,
        #category-modal .btn {
            min-height: 48px;
            font-size: 16px;
        }

        /* Product Details Modal - Mobile Optimization */
        #product-details {
            padding: 0 !important;
            margin: 0 !important;
            z-index: 99999 !important;
        }

        #product-details.show {
            display: flex !important;
        }

        #product-details .modal-dialog.product-details-modal-dialog {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            margin: 0 !important;
            max-width: 100% !important;
            width: 100% !important;
            max-height: 90vh;
            transform: translateY(100%);
            transition: transform 0.3s ease;
            z-index: 99999 !important;
        }

        #product-details.show .modal-dialog.product-details-modal-dialog {
            transform: translateY(0);
        }

        #product-details .modal-content.product-details-modal-content {
            width: 100% !important;
            max-width: 100% !important;
            border-radius: 20px 20px 0 0;
            margin: 0;
            max-height: 90vh;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            position: relative;
            z-index: 99999 !important;
            background: #fff;
        }

        #product-details .modal-header.product-details-modal-header {
            padding: 16px 20px;
            border-radius: 20px 20px 0 0;
            position: sticky;
            top: 0;
            background: #fff !important;
            z-index: 10;
            border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        }

        #product-details .modal-title.product-details-modal-title {
            font-size: 18px;
            font-weight: 600;
        }

        #product-details .modal-body.product-details-modal-body {
            padding: 0;
            gap: 0;
            flex: 1;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            background: #fff !important;
        }

        /* Image section - centered on top */
        #product-details .product-details-main-content {
            flex-direction: column;
            gap: 0;
            width: 100%;
            padding: 20px;
            padding-bottom: 0;
            display: flex !important;
            visibility: visible !important;
        }

        #product-details .product-details-images-section {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        #product-details .product-details-main-image {
            width: 100%;
            max-width: 300px;
            height: auto;
            aspect-ratio: 1/1;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #product-details .product-details-main-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        #product-details .product-details-thumbnails {
            width: 100%;
            max-width: 300px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
        }

        #product-details .product-details-thumbnails-row {
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
        }

        #product-details .product-details-thumbnail {
            height: 60px;
            width: 60px;
            flex: 0 0 auto;
        }

        /* Details section - below image */
        #product-details .product-details-info-section {
            width: 100%;
            gap: 16px;
            padding: 0 20px 20px 20px;
            display: flex !important;
            flex-direction: column;
            visibility: visible !important;
            opacity: 1 !important;
        }

        #product-details .product-details-info-content {
            width: 100%;
            gap: 16px;
            display: flex !important;
            flex-direction: column;
            visibility: visible !important;
            opacity: 1 !important;
        }

        #product-details .product-details-info-row {
            flex-direction: column;
            gap: 12px;
            width: 100%;
        }

        #product-details .product-details-info-item {
            width: 100%;
            flex: 1 1 100%;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        #product-details .product-details-info-label {
            font-size: 13px;
            color: var(--text-normal-600, #707070);
        }

        #product-details .product-details-info-value {
            font-size: 15px;
            word-break: break-word;
            color: var(--text-black-900, #000);
        }

        #product-details .modal-footer.product-details-modal-footer {
            display: flex;
            flex-direction: row;
            justify-content: space-around;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            position: sticky;
            bottom: 0;
            background: #fff !important;
            z-index: 10;
            border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        }

        #product-details .product-details-action-btn {
            height: 48px;
            width: 48px;
            min-height: 48px;
            min-width: 48px;
            padding: 0;
            flex: 0 0 auto;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            margin: 0;
            border-radius: 8px;
        }

        #product-details .product-details-action-btn span {
            display: none !important;
        }

        #product-details .product-details-action-btn svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        /* Ensure modal backdrop is behind modal content */
        #product-details.show ~ .modal-backdrop,
        body.modal-open .modal-backdrop {
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 99998 !important;
            pointer-events: none; /* Prevent backdrop from intercepting clicks */
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        /* Ensure backdrop doesn't appear on top of modal */
        body.modal-open .modal-backdrop:not(:first-of-type) {
            display: none;
        }

        /* Prevent body scroll when modal is open on mobile */
        body.modal-open {
            overflow: hidden;
            position: fixed;
            width: 100%;
        }

        /* Smooth transitions for mobile modal */
        #product-details .modal-dialog.product-details-modal-dialog {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Ensure modal content doesn't overflow */
        #product-details .modal-content.product-details-modal-content {
            -webkit-overflow-scrolling: touch;
        }
    }

    /* Brand Modal Modern UI - Match Category Modal Style */
    #addBrand .modal-dialog {
        max-width: 519px;
        width: 519px;
        margin: 1.75rem auto;
    }

    #addBrand .modal-content {
        display: flex;
        width: fit-content;
        flex-direction: column;
        align-items: flex-start;
        flex-shrink: 0;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    #addBrand .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    #addBrand .modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    #addBrand .close {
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

    #addBrand .close:hover {
        opacity: 0.7;
    }

    #addBrand .close svg {
        width: 20px;
        height: 20px;
    }

    #addBrand .modal-body {
        padding: 24px;
        width: 100%;
    }

    #addBrand .form-group {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        margin-bottom: 24px;
    }

    #addBrand .form-group:last-child {
        margin-bottom: 0;
    }

    #addBrand label {
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    #addBrand input[type="text"],
    #addBrand input[type="file"] {
        display: flex;
        height: 48px;
        padding: 8px 12px;
        align-items: center;
        gap: 12px;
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

    #addBrand input[type="text"]:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    #addBrand .brand-submit-btn {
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
        cursor: pointer;
        transition: all 0.2s ease;
        margin-top: 8px;
    }

    #addBrand .brand-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    #addBrand .brand-submit-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    #addBrand .brand-submit-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    #addBrand .italic {
        color: var(--Greyscale-600, #4B5563);
        font-size: 14px;
        margin-bottom: 20px;
    }

    #addBrand .row {
        margin-left: 0;
        margin-right: 0;
        width: 100%;
    }

    #addBrand .col-md-12 {
        padding-left: 0;
        padding-right: 0;
        width: 100%;
    }

    #addBrand h6 {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-weight: 600;
        margin: 0 0 12px 0;
    }

    #addBrand hr {
        margin: 12px 0 20px 0;
        border-color: var(--Greyscale-100, #E5E7EB);
    }

    /* Tax Modal Modern UI - Match Category Modal Style */
    #addTax .modal-dialog {
        max-width: 519px;
        width: 519px;
        margin: 1.75rem auto;
    }

    #addTax .modal-content {
        display: flex;
        width: 519px;
        flex-direction: column;
        align-items: flex-start;
        flex-shrink: 0;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    #addTax .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    #addTax .modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    #addTax .close {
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

    #addTax .close:hover {
        opacity: 0.7;
    }

    #addTax .close svg {
        width: 20px;
        height: 20px;
    }

    #addTax .modal-body {
        padding: 24px;
        width: 100%;
    }

    #addTax .form-group {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        margin-bottom: 24px;
    }

    #addTax .form-group:last-child {
        margin-bottom: 0;
    }

    #addTax label {
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    #addTax input[type="text"],
    #addTax input[type="number"] {
        display: flex;
        height: 48px;
        padding: 8px 12px;
        align-items: center;
        gap: 12px;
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

    #addTax input[type="text"]:focus,
    #addTax input[type="number"]:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    #addTax .tax-submit-btn {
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
        cursor: pointer;
        transition: all 0.2s ease;
        margin-top: 8px;
    }

    #addTax .tax-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    #addTax .tax-submit-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    #addTax .tax-submit-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    #addTax .italic {
        color: var(--Greyscale-600, #4B5563);
        font-size: 14px;
        margin-bottom: 20px;
    }

    #addTax .row {
        margin-left: 0;
        margin-right: 0;
        width: 100%;
    }

    #addTax .col-md-6,
    #addTax .col-md-12 {
        padding-left: 0;
        padding-right: 0;
        width: 100%;
        margin-bottom: 0;
    }

    /* Ensure all form controls in Brand and Tax modals have consistent styling */
    #addBrand .form-control,
    #addTax .form-control {
        display: flex;
        height: 48px;
        padding: 8px 12px;
        align-items: center;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-weight: 400;
        width: 100%;
        box-sizing: border-box;
    }

    #addBrand .form-control:focus,
    #addTax .form-control:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Mobile Bottom Sheet Styles */
    .mobile-bottom-sheet {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 99999;
    }

    .mobile-bottom-sheet.show {
        display: block;
    }

    .mobile-bottom-sheet-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .mobile-bottom-sheet.show .mobile-bottom-sheet-overlay {
        opacity: 1;
    }

    .mobile-bottom-sheet-content {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: var(--Greyscale-0, #FFF);
        border-radius: 20px 20px 0 0;
        max-height: 80vh;
        overflow-y: auto;
        transform: translateY(100%);
        transition: transform 0.3s ease;
    }

    .mobile-bottom-sheet.show .mobile-bottom-sheet-content {
        transform: translateY(0);
    }

    .mobile-bottom-sheet-header {
        display: flex;
        padding: 20px;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        position: sticky;
        top: 0;
        background: var(--Greyscale-0, #FFF);
        border-radius: 20px 20px 0 0;
    }

    .mobile-bottom-sheet-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 600;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    .mobile-bottom-sheet-close {
        display: flex;
        width: 40px;
        height: 40px;
        justify-content: center;
        align-items: center;
        background: transparent;
        border: none;
        cursor: pointer;
        border-radius: 8px;
        transition: background 0.2s ease;
    }

    .mobile-bottom-sheet-close:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .mobile-bottom-sheet-body {
        padding: 12px 20px 32px 20px;
    }

    /* Show Row Options */
    .mobile-bottom-sheet-option {
        display: flex;
        padding: 16px 12px;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .mobile-bottom-sheet-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .mobile-bottom-sheet-checkmark {
        display: flex;
        width: 20px;
        height: 20px;
        padding: 2px;
        justify-content: center;
        align-items: center;
        border-radius: 4px;
        background: var(--Greyscale-100, #E5E7EB);
        transition: background 0.2s ease;
    }

    .mobile-bottom-sheet-option.active .mobile-bottom-sheet-checkmark {
        background: var(--Primary-500---Base, #2D71F8);
    }

    .mobile-bottom-sheet-checkmark svg {
        opacity: 0;
        transition: opacity 0.2s ease;
    }

    .mobile-bottom-sheet-option.active .mobile-bottom-sheet-checkmark svg {
        opacity: 1;
    }

    .mobile-bottom-sheet-option-text {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.16px;
    }

    /* Export Options */
    .mobile-bottom-sheet-export-option {
        display: flex;
        padding: 16px 12px;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .mobile-bottom-sheet-export-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .mobile-bottom-sheet-export-icon {
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .mobile-bottom-sheet-export-text {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.16px;
    }

    /* Mobile Filter Styles */
    .mobile-filter-section {
        margin-bottom: 24px;
    }

    .mobile-filter-section-header {
        margin-bottom: 12px;
    }

    .mobile-filter-section-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 600;
        line-height: 120%;
        letter-spacing: -0.28px;
        margin: 0;
    }

    .mobile-filter-select-wrapper {
        position: relative;
        width: 100%;
    }

    .mobile-filter-select {
        width: 100%;
        height: 48px;
        padding: 0 40px 0 16px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-200, #D1D5DB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-weight: 500;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        cursor: pointer;
        transition: border-color 0.2s ease;
    }

    .mobile-filter-select:focus {
        outline: none;
        border-color: var(--Primary-500---Base, #2D71F8);
    }

    .mobile-filter-select-arrow {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .mobile-filter-actions {
        display: flex;
        gap: 12px;
        margin-top: 24px;
    }

    .mobile-filter-reset-btn {
        flex: 1;
        height: 48px;
        padding: 0 20px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-200, #D1D5DB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .mobile-filter-reset-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .mobile-filter-apply-btn {
        flex: 1;
        height: 48px;
        padding: 0 20px;
        border-radius: 10px;
        border: none;
        border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
        background: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
        color: var(--Greyscale-0, #FFF);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .mobile-filter-apply-btn:hover {
        background: #1e5fd8;
    }

    /* Hide bottom sheets on desktop */
    @media (min-width: 769px) {
        .mobile-bottom-sheet {
            display: none !important;
        }
        
        /* Hide mobile logo on desktop */
        nav.navbar > .d-flex .navbar-logo-mobile {
            display: none !important;
        }
    }
        /* Mobile Cards Style */
        .product-cards-mobile {
            display: none;
            width: 100%;
            padding: 0;
            margin-top: 16px;
        }

        .product-card-mobile {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            border-left: none;
            border-right: none;
            border-radius: 0;
            margin-bottom: 0px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .product-card-mobile:first-child {
            border-top: 1px solid #e5e7eb;
        }

        .product-card-header {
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

        .product-card-header:hover {
            background: #f9fafb;
        }

        .product-card-photo {
            width: 28px;
            height: 28px;
            aspect-ratio: 1/1;
            border-radius: 999px;
            border: 1px solid #EFEFEF;
            background: lightgray 50% / cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .product-card-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 999px;
            display: block;
        }

        .product-card-name {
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
            font-weight: 400;
            line-height: normal;
            letter-spacing: -0.14px;
            margin: 0;
        }

        .product-card-arrow {
            display: flex;
            width: 24px;
            height: 24px;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }

        .product-card-header.expanded .product-card-arrow {
            transform: rotate(180deg);
        }

        .product-card-content {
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

        .product-card-mobile.expanded .product-card-content {
            max-height: 1000px;
        }

        .product-card-data-row {
            display: flex;
            min-width: 152px;
            padding: 16px;
            justify-content: space-between;
            align-items: center;
            align-self: stretch;
            border-bottom: 1px solid #E5E7EB;
        }

        .product-card-label {
            color: #6A7282;
            font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 12px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            letter-spacing: -0.12px;
            flex-shrink: 0;
        }

        .product-card-data {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            overflow: hidden;
            color: #030712;
            text-overflow: ellipsis;
            font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 14px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            letter-spacing: -0.14px;
            text-align: right;
            flex: 1;
            margin-left: 16px;
        }

        .product-card-actions-row {
            display: flex;
            padding: 16px;
            justify-content: flex-end;
            align-items: center;
            gap: 16px;
            align-self: stretch;
            border-bottom: 1px solid #E5E7EB;
            position: relative;
        }

        .product-card-mobile:last-child .product-card-actions-row {
            border-bottom: none;
        }

        .product-card-action-btn {
            display: flex;
            width: 16px;
            height: 16px;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
        }

        .product-card-action-btn:hover {
            opacity: 0.7;
        }

        .product-card-actions-menu {
            position: absolute;
            bottom: 100%;
            right: 0;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 1000;
            min-width: 150px;
            margin-bottom: 8px;
        }

        .product-card-action-item {
            display: block;
            padding: 12px 16px;
            color: #030712;
            text-decoration: none;
            font-size: 14px;
            border-bottom: 1px solid #e5e7eb;
            transition: background 0.2s;
        }

        .product-card-action-item:last-child {
            border-bottom: none;
        }

        .product-card-action-item:hover {
            background: #f9fafb;
        }

        @media screen and (max-width: 767px) {
            .product-card-actions-menu { display: none !important; }
            #product-data-table_wrapper { display: none !important; }
            .product-table-wrapper .table-responsive { display: none !important; }
            .product-pagination-container { display: none !important; }
            .product-cards-mobile { 
                 display: block !important; 
                 margin-left: -15px;
                 margin-right: -15px;
                 width: calc(100% + 30px);
                 max-width: none;
                 margin-top: 16px;
            }
            .container-fluid {
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
            .product-main-container {
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
        }
        @media screen and (min-width: 768px) {
            .product-cards-mobile { display: none !important; }
        }

    /* Product Import Modal Styles */
    #importProduct.modal,
    #importProductPos.modal {
        display: none;
    }

    #importProduct.modal.show,
    #importProductPos.modal.show {
        display: flex !important;
        width: 100vw;
        height: 100vh;
        padding: 12px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1050;
    }

    #importProduct.modal.fade:not(.show),
    #importProductPos.modal.fade:not(.show) {
        display: none !important;
    }

    #importProduct .modal-dialog,
    #importProductPos .modal-dialog {
        max-width: 656px;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
    }

    #importProduct .modal-content,
    #importProductPos .modal-content {
        display: flex;
        width: 656px;
        flex-direction: column;
        align-items: flex-start;
        flex-shrink: 0;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: none;
    }

    .product-import-modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .product-import-modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    .product-import-close-btn {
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
        cursor: pointer;
    }

    .product-import-close-btn:hover {
        opacity: 0.7;
    }

    .product-import-modal-body {
        display: flex;
        padding: 24px;
        flex-direction: column;
        align-items: flex-start;
        gap: 24px;
        align-self: stretch;
    }

    /* Upload CSV File Card */
    .product-import-upload-card {
        display: flex;
        padding: 16px 24px 16px 16px;
        align-items: center;
        gap: 16px;
        align-self: stretch;
        border-radius: 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    .product-import-upload-content {
        display: flex;
        align-items: center;
        gap: 16px;
        flex: 1 0 0;
    }

    .product-import-upload-icon {
        display: flex;
        width: 64px;
        padding: 16px;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        align-self: stretch;
        aspect-ratio: 1/1;
        border-radius: 8px;
        background: var(--Greyscale-50, #F3F4F6);
    }

    .product-import-upload-icon svg {
        width: 32px;
        height: 32px;
    }

    .product-import-upload-info {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
        flex: 1 0 0;
    }

    .product-import-upload-title {
        color: var(--Greyscale-800, #161924);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.16px;
        margin: 0;
    }

    .product-import-upload-instructions {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 4px;
        width: 233px;
    }

    .product-import-upload-instructions li {
        color: var(--Greyscale-600, #5A5C66);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: -0.12px;
        position: relative;
        padding-left: 16px;
    }

    .product-import-upload-instructions li::before {
        content: "•";
        position: absolute;
        left: 0;
        color: var(--Greyscale-600, #5A5C66);
    }

    .product-import-upload-btn {
        display: flex;
        height: 36px;
        padding: 0 16px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 9px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
        text-decoration: none;
        position: relative;
    }

    .product-import-upload-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-300, #9CA3AF);
        text-decoration: none;
        color: var(--Greyscale-900, #030712);
    }

    .product-import-file-input {
        position: absolute;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        top: 0;
        left: 0;
    }

    /* File Formatting Instructions Section */
    .product-import-instructions-section {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        align-self: stretch;
    }

    .product-import-instructions-title {
        display: flex;
        width: 584px;
        height: 21px;
        flex-direction: column;
        justify-content: center;
        color: var(--Greyscale-70, #434343);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 600;
        line-height: 120%;
        letter-spacing: -0.32px;
        margin: 0;
    }

    .product-import-instructions-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
        align-self: stretch;
    }

    .product-import-instructions-list li {
        color: var(--Greyscale-400, #6A7282);
        font-family: Inter, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        position: relative;
        padding-left: 16px;
    }

    .product-import-instructions-list li::before {
        content: "•";
        position: absolute;
        left: 0;
        color: var(--Greyscale-400, #6A7282);
    }

    /* Download Sample CSV Card */
    .product-import-download-card {
        display: flex;
        padding: 24px;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 24px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .product-import-download-btn {
        display: flex;
        height: 48px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        align-self: stretch;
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
        text-decoration: none;
        transition: opacity 0.2s ease;
    }

    .product-import-download-btn:hover {
        opacity: 0.7;
        text-decoration: none;
        color: var(--Greyscale-900, #030712);
    }

    .product-import-download-btn svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    /* Import Product Modal Backdrop - Only apply when import modal is open */
    body:has(#importProduct.show) .modal-backdrop.show,
    body:has(#importProductPos.show) .modal-backdrop.show {
        background: var(--Overlay, rgba(10, 10, 10, 0.20)) !important;
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
    }
</style>
@endpush
