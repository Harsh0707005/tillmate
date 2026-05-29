@extends('backend.layout.main')
@section('content')

<x-success-message key="create_message" />
<x-success-message key="import_message" />
<x-error-message key="not_permitted" />
<x-error-message key="message" />

<section style="padding:0;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">{{ trans('file.MENU') }}</a>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">{{ trans('file.Sale List') }}</span>
    </div>

    <div class="container-fluid">
        <!-- Sale Page Header Container -->
        <div class="sale-page-header">
            <div class="sale-page-header-content">
                <h1 class="sale-page-title">{{ trans('file.Sale List') }}</h1>
            </div>
            <div class="sale-header-buttons">
        @if(in_array("sales-add", $all_permission))
                <button type="button" class="btn sale-import-btn add-sale-btn" data-toggle="modal" data-target="#importSale">+ {{ trans('file.Import Sale') }}</button>
                <button type="button" class="btn sale-add-btn add-sale-btn" data-toggle="modal" data-target="#add-sale-modal">+ {{ trans('file.Add Sale') }}</button>
            @endif
        </div>
        </div>
        <!-- Sale Navigation Container -->
        <div class="sale-nav-container">
            <div class="sale-nav-left">
            </div>
            <div class="sale-nav-right">
                <!-- Search Input -->
                <div class="sale-nav-search" style="overflow: hidden;">
                    <span class="sale-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="sale-nav-search-input" placeholder="{{ trans('file.Search by reference or customer') }}" style="overflow: hidden;">
                </div>

                <!-- Filter Button -->
                <div class="sale-nav-dropdown sale-filter-container">
                    <button class="sale-nav-dropdown-btn sale-nav-filter-btn" type="button" id="sale-filter-btn">
                        <span class="sale-nav-filter-icon">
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
                        <span class="sale-nav-dropdown-text">{{ trans('file.Filter') }}</span>
                    </button>

                    <!-- Filter Dropdown -->
                    <div class="sale-filter-dropdown" id="sale-filter-dropdown">
                        {!! Form::open(['route' => 'sales.index', 'method' => 'get', 'id' => 'sale-filter-form']) !!}
                        <!-- Filter by Date Section -->
                        <div class="sale-filter-section">
                            <div class="sale-filter-section-header">
                                <h4 class="sale-filter-section-title">{{ trans('file.Filter by Date') }}</h4>
                            </div>
                            <div class="sale-filter-date-wrapper">
                                <div class="sale-filter-date-input">
                                    <input type="text" class="daterangepicker-field form-control sale-filter-date-field" value="{{$starting_date}} To {{$ending_date}}" required />
                                    <input type="hidden" name="starting_date" value="{{$starting_date}}" />
                                    <input type="hidden" name="ending_date" value="{{$ending_date}}" />
                                </div>
                            </div>
                        </div>

                        <!-- Filter by Location Section -->
                        <div class="sale-filter-section @if(\Auth::user()->role_id > 2){{'d-none'}}@endif">
                            <div class="sale-filter-section-header">
                                <h4 class="sale-filter-section-title">{{ trans('file.Filter by Location') }}</h4>
                            </div>
                            <div class="sale-filter-location-wrapper">
                                <select id="sale-filter-warehouse-id" name="warehouse_id" class="form-control sale-filter-warehouse-select">
                                    <option value="0" @if($warehouse_id == 0) selected @endif>{{__('db.All Warehouse')}}</option>
                                    @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}" @if($warehouse->id == $warehouse_id) selected @endif>{{$warehouse->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Filter by Status Section -->
                        <div class="sale-filter-section">
                            <div class="sale-filter-section-header">
                                <h4 class="sale-filter-section-title">{{ trans('file.Filter by Status') }}</h4>
                            </div>
                            <div class="sale-filter-status-wrapper">
                                <div class="sale-filter-status-row">
                                    <label class="sale-filter-status-label">Sale Status:</label>
                                    <select id="sale-status" class="form-control sale-filter-status-select" name="sale_status">
                                        <option value="0">{{__('db.All')}}</option>
                                        <option value="1">{{__('db.Completed')}}</option>
                                        <option value="2">{{__('db.Pending')}}</option>
                                        <option value="4">{{__('db.Returned')}}</option>
                                        <option value="5">{{__('db.Processing')}}</option>
                                        @if(in_array('restaurant',explode(',',$general_setting->modules)))
                                        <option value="6">{{__('db.Cooked')}}</option>
                                        @endif
                                    </select>
                                </div>
                                <div class="sale-filter-status-row">
                                    <label class="sale-filter-status-label">Payment Status:</label>
                                    <select id="payment-status" class="form-control sale-filter-status-select" name="payment_status">
                                        <option value="0">{{__('db.All')}}</option>
                                        <option value="1">{{__('db.Pending')}}</option>
                                        <option value="2">{{__('db.Due')}}</option>
                                        <option value="3">{{__('db.Partial')}}</option>
                                        <option value="4">{{__('db.Paid')}}</option>
                                    </select>
                                </div>
                                <div class="sale-filter-status-row">
                                    <label class="sale-filter-status-label">Payment Method:</label>
                                    <select id="payment-method" class="form-control sale-filter-status-select" name="payment_method">
                                        <option value="0">All</option>
                                        <option value="Cash">Cash</option>
                                        <option value="Gift Card">Gift Card</option>
                                        <option value="Credit Card">Credit Card</option>
                                        <option value="Cheque">Cheque</option>
                                        <option value="Deposit">Deposit</option>
                                        <option value="Points">Points</option>
                                        <option value="Pesapal">Pesapal</option>
                                        @foreach($options as $option)
                                            @if($option !== 'cash' && $option !== 'card' && $option !== 'card' && $option !== 'cheque' && $option !== 'gift_card' && $option !== 'deposit' && $option !== 'paypal' && $option !== 'pesapal')
                                                <option value="{{$option}}">{{$option}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                @if(in_array('ecommerce',explode(',',$general_setting->modules)))
                                <div class="sale-filter-status-row">
                                    <label class="sale-filter-status-label">Sale Type:</label>
                                    <select id="sale-type" class="form-control sale-filter-status-select" name="sale_type">
                                        <option value="0">{{__('db.All')}}</option>
                                        <option value="pos">{{__('db.POS')}}</option>
                                        <option value="online">{{__('db.eCommerce')}}</option>
                                    </select>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Filter Submit Button -->
                        <div class="sale-filter-section">
                            <button type="submit" class="sale-filter-submit-btn">{{ trans('file.Apply Filter') }}</button>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>

                <!-- Show Row Dropdown -->
                <div class="sale-nav-dropdown sale-show-row-container">
                    <button class="sale-nav-dropdown-btn sale-nav-dropdown-btn-show" type="button" id="sale-show-row-btn">
                        <span class="sale-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="sale-nav-dropdown-text">{{ trans('file.Show Row') }}</span>
                        <span class="sale-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>

                    <!-- Show Row Dropdown Menu -->
                    <div class="sale-show-row-dropdown" id="sale-show-row-dropdown">
                        <div class="sale-show-row-option" data-column="all">
                            <span class="sale-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="sale-show-row-text">{{ trans('file.Show all') }}</span>
                    </div>
                        <div class="sale-show-row-option" data-column="date">
                            <span class="sale-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="sale-show-row-text">{{ trans('file.Date') }}</span>
                    </div>
                        <div class="sale-show-row-option" data-column="reference">
                            <span class="sale-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="sale-show-row-text">{{ trans('file.Reference') }}</span>
                    </div>
                        <div class="sale-show-row-option" data-column="biller">
                            <span class="sale-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="sale-show-row-text">{{ trans('file.Cashier') }}</span>
                        </div>
                        <div class="sale-show-row-option" data-column="customer">
                            <span class="sale-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="sale-show-row-text">{{ trans('file.Customer') }}</span>
                        </div>
                        <div class="sale-show-row-option" data-column="warehouse">
                            <span class="sale-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="sale-show-row-text">{{ trans('file.Warehouse') }}</span>
                        </div>
                        <div class="sale-show-row-option" data-column="sale_status">
                            <span class="sale-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="sale-show-row-text">{{ trans('file.Sale Status') }}</span>
                        </div>
                        <div class="sale-show-row-option" data-column="payment_status">
                            <span class="sale-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="sale-show-row-text">{{ trans('file.Payment Status') }}</span>
                        </div>
                        <div class="sale-show-row-option" data-column="payment_method">
                            <span class="sale-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="sale-show-row-text">{{ trans('file.Payment Method') }}</span>
                        </div>
                        <div class="sale-show-row-option" data-column="delivery_status">
                            <span class="sale-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="sale-show-row-text">Delivery Status</span>
                        </div>
                        <div class="sale-show-row-option" data-column="line_notes">
                            <span class="sale-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="sale-show-row-text">{{ __('db.Note') }}</span>
                        </div>
                        <div class="sale-show-row-option" data-column="grand_total">
                            <span class="sale-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="sale-show-row-text">Grand Total</span>
                        </div>
                        <div class="sale-show-row-option" data-column="returned_amount">
                            <span class="sale-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="sale-show-row-text">Returned Amount</span>
                        </div>
                        <div class="sale-show-row-option" data-column="paid_amount">
                            <span class="sale-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="sale-show-row-text">Paid</span>
                        </div>
                        <div class="sale-show-row-option" data-column="due">
                            <span class="sale-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="sale-show-row-text">Due</span>
                        </div>
                        <div class="sale-show-row-option" data-column="actions">
                            <span class="sale-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="sale-show-row-text">Actions</span>
                        </div>
                    </div>
                </div>

                <!-- Export/Print List Dropdown -->
                <div class="sale-nav-dropdown sale-export-container">
                    <button class="sale-nav-dropdown-btn" type="button" id="sale-export-btn">
                        <span class="sale-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="sale-nav-dropdown-text">{{ trans('file.Export/Print List') }}</span>
                        <span class="sale-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>

                    <!-- Export Dropdown Menu -->
                    <div class="sale-export-dropdown" id="sale-export-dropdown">
                        <div class="sale-export-option" data-export="pdf">
                            <span class="sale-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="sale-export-text">{{ trans('file.Export as .PDF') }}</span>
                        </div>
                        <div class="sale-export-option" data-export="xlsx">
                            <span class="sale-export-icon">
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
                            <span class="sale-export-text">{{ trans('file.Export as .XLSX') }}</span>
                        </div>
                        <div class="sale-export-option" data-export="csv">
                            <span class="sale-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                    <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                </svg>
                            </span>
                            <span class="sale-export-text">{{ trans('file.Export as .CSV') }}</span>
                        </div>
                        <div class="sale-export-option" data-export="print">
                            <span class="sale-export-icon">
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
                            <span class="sale-export-text">{{ trans('file.Print Sale List') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- Sale List Content -->
    <div class="sale-content-section" id="sale-list-content">
    
    <!-- Mobile Cards View -->
    <div class="sale-cards-mobile" id="sale-cards-mobile">
        <!-- Cards will be dynamically populated from DataTable data -->
    </div>
    
    <!-- Mobile Pagination -->
    <div class="sale-mobile-pagination" id="sale-mobile-pagination">
        <div class="sale-mobile-pagination-info"></div>
        <div class="sale-mobile-pagination-buttons">
            <button type="button" class="sale-mobile-pagination-btn sale-mobile-prev" disabled>
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Previous
            </button>
            <button type="button" class="sale-mobile-pagination-btn sale-mobile-next">
                Next
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
        </div>
    </div>
    
    <div class="table-responsive">
        <table id="sale-table" class="table sale-list modern-table" style="width: 100%">
            <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>{{__('db.date')}}</th>
                    <th>{{__('db.reference')}}</th>
                    <th>{{ __('file.Cashier') }}</th>
                    <th>{{__('db.customer')}}</th>
                    <th>{{__('db.Warehouse')}}</th>
                    <th>{{__('db.Sale Status')}}</th>
                    <th>{{__('db.Payment Status')}}</th>
                    <th>{{__('db.Payment Method')}}</th>
                    <th>{{__('db.Delivery Status')}}</th>
                    <th>{{__('db.Note')}}</th>
                    <th>{{__('db.grand total')}}</th>
                    <th>{{__('db.Returned Amount')}}</th>
                    <th>{{__('db.Paid')}}</th>
                    <th>{{__('db.Due')}}</th>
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
    <div class="sale-pagination-container">
        <!-- Left: Page Info -->
        <div class="sale-pagination-left">
            <span class="sale-pagination-info">Page 1 of 1</span>
        </div>

        <!-- Middle: Pagination Buttons -->
        <div class="sale-pagination-middle">
            <button class="sale-pagination-btn sale-pagination-prev" type="button" disabled>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <!-- Page numbers will be dynamically generated -->
            <button class="sale-pagination-btn sale-pagination-next" type="button">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>

        <!-- Right: Rows Per Page -->
        <div class="sale-pagination-right">
            <div class="sale-pagination-rows">
                <span class="sale-pagination-rows-text">10 data per row</span>
                <span class="sale-pagination-rows-arrow">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
        </div>
    </div>
    </div>
</section>

<!-- Sale Details Modal -->
<div id="sale-details" tabindex="-1" role="dialog" aria-labelledby="saleDetailsModalLabel" aria-hidden="true" class="modal fade text-left">
    <div class="sale-details-modal-backdrop"></div>
    <div class="sale-details-modal-container">
        <div class="sale-details-modal-content">
            <!-- Modal Header -->
            <div class="sale-details-modal-header">
                <div class="sale-details-header-left">
                    <div class="sale-details-logo">
                        <img src="{{url('logo', $general_setting->site_logo)}}" alt="Logo">
                    </div>
                    <div class="sale-details-header-info">
                        <h5 class="sale-details-modal-title">{{$general_setting->site_title}}</h5>
                        <span class="sale-details-subtitle">Sale Details</span>
                    </div>
                </div>
                <button type="button" class="sale-details-modal-close" data-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <!-- Modal Body -->
            <div class="sale-details-modal-body">
                <div id="sale-content" class="sale-details-content">
                </div>
                
                <!-- Products Table -->
                <h6 class="sale-details-products-heading">{{ __('db.product') }}</h6>
                <div class="sale-details-table-wrapper">
                    <table class="sale-details-products-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{__('db.product')}}</th>
                                <th>{{__('db.Note')}}</th>
                                <th>{{__('db.Batch No')}}</th>
                                <th>{{__('db.Qty')}}</th>
                                <th>{{__('db.Returned')}}</th>
                                <th>{{__('db.Unit Price')}}</th>
                                <th>{{__('db.Tax')}}</th>
                                <th>{{__('db.Discount')}}</th>
                                <th>{{__('db.Subtotal')}}</th>
                                <th>{{__('db.Delivered')}}</th>
                            </tr>
                        </thead>
                        <tbody id="sale-details-products-tbody">
                            <tr><td colspan="11" class="text-center text-muted">Select a sale to view products.</td></tr>
                        </tbody>
                    </table>
                </div>
                
                <!-- Footer Content -->
                <div id="sale-footer" class="sale-details-footer-content"></div>
            </div>
            
            <!-- Modal Footer with Buttons -->
            <div class="sale-details-modal-footer">
                <button type="button" id="sale-details-print-btn" class="sale-details-print-btn">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.29175 3.95833V1.29167C3.29175 0.923667 3.59041 0.625 3.95841 0.625H9.29175C9.65975 0.625 9.95841 0.923667 9.95841 1.29167V3.95833" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3.29167 9.95898H1.95833C1.22167 9.95898 0.625 9.36232 0.625 8.62565V5.29232C0.625 4.55565 1.22167 3.95898 1.95833 3.95898H11.2917C12.0283 3.95898 12.625 4.55565 12.625 5.29232V5.95898" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3.29175 5.95833H3.95841" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5.95841 12.6257H3.95841C3.59041 12.6257 3.29175 12.335 3.29175 11.9777V7.95898H5.95841" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12.4504 12.2755C12.3537 12.2755 12.2757 12.3549 12.2757 12.4509C12.2757 12.5469 12.3544 12.6255 12.4504 12.6255C12.5464 12.6255 12.625 12.5469 12.6244 12.4502C12.625 12.3542 12.547 12.2755 12.4504 12.2755" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12.6251 10.291C11.2591 10.321 10.3217 11.2583 10.2917 12.6243" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M7.95825 12.6257C7.96492 12.0357 8.06492 11.4823 8.24359 10.9763C8.70092 9.68098 9.68025 8.70232 10.9756 8.24432C11.4816 8.06565 12.0349 7.96565 12.6249 7.95898" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Print
                </button>
                <button type="button" id="sale-details-send-email-btn" class="sale-details-send-email-btn">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M14 2L7.33333 8.66667M14 2L10 14L7.33333 8.66667M14 2L2 6L7.33333 8.66667" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Send Email
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Send Email Modal for Sale Details -->
<div id="sale-details-email-modal" tabindex="-1" role="dialog" aria-labelledby="saleDetailsEmailModalLabel" aria-hidden="true" class="modal fade text-left">
    <div class="sale-details-email-modal-backdrop"></div>
    <div class="sale-details-email-modal-container">
        <div class="sale-details-email-modal-content">
            <!-- Modal Header -->
            <div class="sale-details-email-modal-header">
                <h5 class="sale-details-email-modal-title">Send Invoice Email</h5>
                <button type="button" class="sale-details-email-modal-close" data-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <!-- Modal Body -->
            <div class="sale-details-email-modal-body">
                <div class="sale-details-email-form-group">
                    <label class="sale-details-email-label">Email Recipient</label>
                    <input type="email" id="sale-details-email-input" class="sale-details-email-input" placeholder="Add email recipient (optional - will use customer email if not provided)">
                    <small class="sale-details-email-hint">Leave empty to send to customer's email address</small>
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div class="sale-details-email-modal-footer">
                <button type="button" class="sale-details-email-cancel-btn" id="sale-details-email-cancel">
                    Cancel
                </button>
                <button type="button" class="sale-details-email-send-btn" id="sale-details-email-send">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M14 2L7.33333 8.66667M14 2L10 14L7.33333 8.66667M14 2L2 6L7.33333 8.66667" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Send Email
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Packing Slip modal -->
<div id="packing-slip-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">Create Packing Slip</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true">×</span></button>
            </div>
            <div class="modal-body">
                <form action="{{route('packingSlip.store')}}" method="POST" class="packing-slip-form">
                    @csrf
                  <div class="row">
                        <input type="hidden" name="sale_id">
                        <input type="hidden" name="amount">
                        <div class="col-md-12 form-group">
                            <h5>Product List</h5>
                            <table class="table table-bordered table-hover product-list mt-3">
                                <thead>
                                    <tr>
                                        <th>{{ __('db.name') }}</th>
                                        <th>{{ __('db.Code') }}</th>
                                        <th>Qty</th>
                                        <th>{{ __('db.Unit Price') }}</th>
                                        <th>{{ __('db.Total Price') }}</th>
                                        <th>{{ __('db.Packed') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                  </div>
                  <div class="form-group">
                      <button type="submit" class="btn btn-primary packing-slip-submit-btn">Submit</button>
                  </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="view-payment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.All')}} {{__('db.Payment')}}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                <table class="table table-hover payment-list">
                    <thead>
                        <tr>
                            <th>{{__('db.date')}}</th>
                            <th>{{__('db.reference')}}</th>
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
                {!! Form::open(['route' => 'sale.add-payment', 'method' => 'post', 'files' => true, 'class' => 'payment-form' ]) !!}
                    <div class="row">
                        <input type="hidden" name="balance">
                        <div class="col-md-6">
                            <label>{{__('db.Recieved Amount')}} *</label>
                            <input type="text" name="paying_amount" class="form-control numkey" step="any" required>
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
                                @if(in_array("cash",$options))
                                <option value="1">{{ __('db.Cash') }}</option>
                                @endif
                                @if(in_array("gift_card",$options))
                                <option value="2">{{ __('db.Gift Card') }}</option>
                                @endif
                                @if(in_array("card",$options))
                                <option value="3">{{ __('db.Credit Card') }}</option>
                                @endif
                                @if(in_array("cheque",$options))
                                <option value="4">{{ __('db.Cheque') }}</option>
                                @endif
                                @if(in_array("paypal",$options) && (strlen($lims_pos_setting_data->paypal_live_api_username)>0) && (strlen($lims_pos_setting_data->paypal_live_api_password)>0) && (strlen($lims_pos_setting_data->paypal_live_api_secret)>0))
                                <option value="5">{{ __('db.Paypal') }}</option>
                                @endif
                                @if(in_array("deposit",$options))
                                <option value="6">{{ __('db.Deposit') }}</option>
                                @endif
                                @if($lims_reward_point_setting_data && $lims_reward_point_setting_data->is_active)
                                <option value="7">{{ __('db.Points') }}</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>{{__('db.Payment Receiver')}}</label>
                            <input type="text" name="payment_receiver" class="form-control">
                        </div>
                    </div>
                    <div class="gift-card form-group">
                        <label> {{__('db.Gift Card')}} *</label>
                        <select id="gift_card_id" name="gift_card_id" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" title="Select Gift Card...">
                            @php
                                $balance = [];
                                $expired_date = [];
                            @endphp
                            @foreach($lims_gift_card_list as $gift_card)
                            <?php
                                $balance[$gift_card->id] = $gift_card->amount - $gift_card->expense;
                                $expired_date[$gift_card->id] = $gift_card->expired_date;
                            ?>
                                <option value="{{$gift_card->id}}">{{$gift_card->card_no}}</option>
                            @endforeach
                        </select>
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

                    <input type="hidden" name="sale_id">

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
                {!! Form::open(['route' => 'sale.update-payment', 'method' => 'post', 'class' => 'payment-form' ]) !!}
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
                                @if(in_array("cash",$options))
                                <option value="1">Cash</option>
                                @endif
                                @if(in_array("gift_card",$options))
                                <option value="2">Gift Card</option>
                                @endif
                                @if(in_array("card",$options))
                                <option value="3">Credit Card</option>
                                @endif
                                @if(in_array("cheque",$options))
                                <option value="4">Cheque</option>
                                @endif
                                @if(in_array("paypal",$options) && (strlen($lims_pos_setting_data->paypal_live_api_username)>0) && (strlen($lims_pos_setting_data->paypal_live_api_password)>0) && (strlen($lims_pos_setting_data->paypal_live_api_secret)>0))
                                <option value="5">Paypal</option>
                                @endif
                                @if(in_array("deposit",$options))
                                <option value="6">Deposit</option>
                                @endif
                                @if($lims_reward_point_setting_data && $lims_reward_point_setting_data->is_active)
                                <option value="7">Points</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>{{__('db.Payment Receiver')}}</label>
                            <input type="text" name="payment_receiver" class="form-control">
                        </div>
                    </div>
                    <div class="gift-card form-group">
                        <label> {{__('db.Gift Card')}} *</label>
                        <select id="gift_card_id" name="gift_card_id" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" title="Select Gift Card...">
                            @foreach($lims_gift_card_list as $gift_card)
                                <option value="{{$gift_card->id}}">{{$gift_card->card_no}}</option>
                            @endforeach
                        </select>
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

<div id="add-delivery" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Add Delivery')}}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                {!! Form::open(['route' => 'delivery.store', 'method' => 'post', 'files' => true]) !!}
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>{{__('db.Delivery Reference')}}</label>
                        <p id="dr"></p>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>{{__('db.Sale Reference')}}</label>
                        <p id="sr"></p>
                    </div>
                    <div class="col-md-12 form-group">
                        <label>{{__('db.Status')}} *</label>
                        <select name="status" required class="form-control selectpicker">
                            <option value="1">{{__('db.Packing')}}</option>
                            <option value="2">{{__('db.Delivering')}}</option>
                            <option value="3">{{__('db.Delivered')}}</option>
                        </select>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>{{__('db.Courier')}}</label>
                        <select name="courier_id" id="courier_id" class="selectpicker form-control" data-live-search="true" title="Select courier...">
                            @foreach($lims_courier_list as $courier)
                            <option value="{{$courier->id}}">{{$courier->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mt-2 form-group">
                        <label>{{__('db.Delivered By')}}</label>
                        <input type="text" name="delivered_by" class="form-control">
                    </div>
                    <div class="col-md-6 mt-2 form-group">
                        <label>{{__('db.Recieved By')}} </label>
                        <input type="text" name="recieved_by" class="form-control">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>{{__('db.customer')}} *</label>
                        <p id="customer"></p>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>{{__('db.Attach File')}}</label>
                        <input type="file" name="file" class="form-control">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>{{__('db.Address')}} *</label>
                        <textarea rows="3" name="address" class="form-control" required></textarea>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>{{__('db.Note')}}</label>
                        <textarea rows="3" name="note" class="form-control"></textarea>
                    </div>
                </div>
                <input type="hidden" name="reference_no">
                <input type="hidden" name="sale_id">
                <button type="submit" class="btn btn-primary">{{__('db.submit')}}</button>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>

<div id="send-sms" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Send SMS')}}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('sale.sendsms') }}" method="post">
                    @csrf
                    <div class="row">
                        <input type="hidden" name="customer_id">
                        <input type="hidden" name="reference_no">
                        <input type="hidden" name="sale_status">
                        <input type="hidden" name="payment_status">
                        <div class="col-md-6 mt-1">
                            <label>{{__('db.SMS Template')}}</label>
                            <select name="template_id" class="form-control">
                                <option value="">Select Template</option>
                                @foreach($smsTemplates as $template)
                                <option value="{{ $template->id }}">{{ $template->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-2">{{__('db.submit')}}</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Import Sale Modal -->
<div id="importSale" tabindex="-1" role="dialog" aria-labelledby="importSaleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            {!! Form::open(['route' => 'sale.import', 'method' => 'post', 'files' => true, 'id' => 'import-sale-form']) !!}
            <div class="modal-header sale-import-modal-header">
                <h5 id="importSaleModalLabel" class="modal-title sale-import-modal-title">{{__('db.Import Sale')}}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close sale-import-close-btn">
                    <span aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </button>
            </div>
            <div class="modal-body sale-import-modal-body">
                <!-- Form Fields Section -->
                <div class="sale-import-form-section">
                    <div class="sale-import-form-row">
                        <div class="sale-import-form-group">
                            <label class="sale-import-label">{{__('db.customer')}} *</label>
                            <select required name="customer_id" class="sale-import-select selectpicker" data-live-search="true" data-live-search-style="begins" title="Select customer...">
                                @foreach($lims_customer_list as $customer)
                                <option value="{{$customer->id}}">{{$customer->name . ' (' . $customer->phone_number . ')'}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sale-import-form-group">
                            <label class="sale-import-label">{{__('db.Warehouse')}} *</label>
                            <select required name="warehouse_id" class="sale-import-select selectpicker" data-live-search="true" data-live-search-style="begins" title="Select warehouse...">
                                @foreach($lims_warehouse_list as $warehouse)
                                <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sale-import-form-group">
                            <label class="sale-import-label">{{__('db.Biller')}} *</label>
                            <select required name="biller_id" class="sale-import-select selectpicker" data-live-search="true" data-live-search-style="begins" title="Select Biller...">
                                @foreach($lims_biller_list as $biller)
                                <option value="{{$biller->id}}">{{$biller->name . ' (' . $biller->company_name . ')'}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Upload CSV File Card -->
                <div class="sale-import-upload-card">
                    <div class="sale-import-upload-content">
                        <div class="sale-import-upload-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                <path d="M28 6H4C3.73478 6 3.48043 6.10536 3.29289 6.29289C3.10536 6.48043 3 6.73478 3 7V24C3 24.5304 3.21071 25.0391 3.58579 25.4142C3.96086 25.7893 4.46957 26 5 26H27C27.5304 26 28.0391 25.7893 28.4142 25.4142C28.7893 25.0391 29 24.5304 29 24V7C29 6.73478 28.8946 6.48043 28.7071 6.29289C28.5196 6.10536 28.2652 6 28 6ZM5 14H10V18H5V14ZM12 14H27V18H12V14ZM27 8V12H5V8H27ZM5 20H10V24H5V20ZM27 24H12V20H27V24Z" fill="#707070"/>
                            </svg>
                        </div>
                        <div class="sale-import-upload-info">
                            <h6 class="sale-import-upload-title">Upload CSV file</h6>
                            <ul class="sale-import-upload-instructions">
                                <li>Formats allowed is .CSV</li>
                                <li>Follow instructions below</li>
                            </ul>
                        </div>
                    </div>
                    <label for="sale-csv-file-input" class="sale-import-upload-btn">
                        <span class="sale-import-upload-btn-text">Upload</span>
                        {{Form::file('file', array('id' => 'sale-csv-file-input', 'name' => 'file', 'class' => 'sale-import-file-input','required', 'accept' => '.csv'))}}
                    </label>
                </div>

                <!-- File Formatting Instructions -->
                <div class="sale-import-instructions-section">
                    <h6 class="sale-import-instructions-title">File formatting instructions</h6>
                    <ul class="sale-import-instructions-list">
                        <li>The correct column order is (product_code, quantity, sale_unit_code, price, discount_per_unit, tax_name) and you must follow this.</li>
                        <li>For Digital product sale_unit will be n/a. All columns are required.</li>
                        <li>Download and modify the sample file below to make sure the .CSV file meet the requirements</li>
                    </ul>
                </div>

                <!-- Additional Fields Section -->
                <div class="sale-import-form-section">
                    <div class="sale-import-form-row">
                        <div class="sale-import-form-group">
                            <label class="sale-import-label">{{__('db.Order Tax')}}</label>
                            <select class="sale-import-select" name="order_tax_rate">
                                <option value="0">No Tax</option>
                                @foreach($lims_tax_list as $tax)
                                <option value="{{$tax->rate}}">{{$tax->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sale-import-form-group">
                            <label class="sale-import-label">{{__('db.Order Discount')}}</label>
                            <input type="number" name="order_discount" class="sale-import-input" step="any" />
                        </div>
                        <div class="sale-import-form-group">
                            <label class="sale-import-label">{{__('db.Shipping Cost')}}</label>
                            <input type="number" name="shipping_cost" class="sale-import-input" step="any" />
                        </div>
                    </div>
                    <div class="sale-import-form-row">
                        <div class="sale-import-form-group">
                            <label class="sale-import-label">{{__('db.Attach Document')}}</label>
                            <input type="file" name="document" class="sale-import-input" />
                            <small style="color: #6A7282; font-size: 12px;">Only jpg, jpeg, png, gif, pdf, csv, docx, xlsx and txt file is supported</small>
                        </div>
                        <div class="sale-import-form-group">
                            <label class="sale-import-label">{{__('db.Sale Status')}} *</label>
                            <select name="sale_status" class="sale-import-select" required>
                                <option value="1">{{__('db.Completed')}}</option>
                                <option value="2">{{__('db.Pending')}}</option>
                            </select>
                        </div>
                    </div>
                    <div class="sale-import-form-row">
                        <div class="sale-import-form-group sale-import-form-group-full">
                            <label class="sale-import-label">{{__('db.Sale Note')}}</label>
                            <textarea rows="3" class="sale-import-textarea" name="sale_note"></textarea>
                        </div>
                    </div>
                    <div class="sale-import-form-row">
                        <div class="sale-import-form-group sale-import-form-group-full">
                            <label class="sale-import-label">{{__('db.Staff Note')}}</label>
                            <textarea rows="3" class="sale-import-textarea" name="staff_note"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Hidden Fields -->
                <input type="hidden" name="total_qty" value="0" />
                <input type="hidden" name="total_discount" value="0"/>
                <input type="hidden" name="total_tax" value="0" />
                <input type="hidden" name="total_price" value="0" />
                <input type="hidden" name="item" value="0" />
                <input type="hidden" name="order_tax" value="0" />
                <input type="hidden" name="grand_total" value="0" />
                <input type="hidden" name="paid_amount" value="0" />
                <input type="hidden" name="payment_status" value="2" />

                <!-- Download Sample CSV Card -->
                <div class="sale-import-download-card">
                    <a href="sample_file/sample_sale_products.csv" class="sale-import-download-btn" download>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M9.99967 14.1667V2.5" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M16.6663 17.5002H3.33301" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M14.1662 10L9.9987 14.1675L5.83203 10" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Download Sample CSV</span>
                    </a>
                </div>

                <!-- Submit Button -->
                <div class="sale-import-submit-section">
                    <button type="submit" class="sale-import-submit-btn" id="sale-import-submit-button">
                        {{__('db.submit')}}
                    </button>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>

<!-- Add Sale Modal -->
<div id="add-sale-modal" tabindex="-1" role="dialog" aria-labelledby="addSaleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div class="add-sale-modal-backdrop"></div>
    <div class="add-sale-modal-container">
        <div class="add-sale-modal-content">
            <!-- Modal Header -->
            <div class="add-sale-modal-header">
                <h5 class="add-sale-modal-title">Add New Sale</h5>
                <button type="button" class="add-sale-modal-close" data-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <!-- Steps Banner -->
            <div class="add-sale-steps-banner">
                <div class="add-sale-step-item active">
                    <span class="add-sale-step-number">1</span>
                    <span class="add-sale-step-text">Sale Details</span>
                </div>
                <div class="add-sale-step-item">
                    <span class="add-sale-step-number">2</span>
                    <span class="add-sale-step-text">Add Products</span>
                </div>
                <div class="add-sale-step-item">
                    <span class="add-sale-step-number">3</span>
                    <span class="add-sale-step-text">Finalize Order</span>
                </div>
            </div>
            
            <!-- Step 1: Sale Details -->
            <div class="add-sale-step-content" id="sale-step-1">
                <form class="add-sale-form" id="add-sale-form">
                    @csrf
                    
                    <div class="add-sale-form-group">
                        <label class="add-sale-label">{{__('db.Warehouse')}} *</label>
                        <select name="warehouse_id" class="add-sale-select selectpicker" data-live-search="true" title="Select warehouse..." required>
                            @foreach($lims_warehouse_list as $warehouse)
                                <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="add-sale-form-group">
                        <label class="add-sale-label">{{__('db.Biller')}} *</label>
                        <select name="biller_id" class="add-sale-select selectpicker" data-live-search="true" title="Select biller..." required>
                            @foreach($lims_biller_list as $biller)
                                <option value="{{$biller->id}}">{{$biller->name}} ({{$biller->company_name}})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="add-sale-form-group">
                        <label class="add-sale-label">{{__('db.customer')}} *</label>
                        <select name="customer_id" class="add-sale-select selectpicker" data-live-search="true" title="Select customer..." required>
                            @foreach($lims_customer_list as $customer)
                                <option value="{{$customer->id}}">{{$customer->name}} ({{$customer->phone_number}})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="add-sale-form-row" style="display: none;">
                        <div class="add-sale-form-half">
                            <div class="add-sale-form-group">
                                <label class="add-sale-label">{{__('db.Currency')}} *</label>
                                <select name="currency_id" id="modal-sale-currency-id" class="add-sale-select selectpicker" data-toggle="tooltip" title="Sale currency" required>
                                    @foreach($currency_list as $currency_data)
                                        <option value="{{$currency_data->id}}" data-rate="{{$currency_data->exchange_rate}}" @if($currency_data->exchange_rate == 1){{'selected'}}@endif>{{$currency_data->code}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="add-sale-form-half">
                            <div class="add-sale-form-group">
                                <label class="add-sale-label">{{__('db.Exchange Rate')}} *</label>
                                <input type="text" id="modal-sale-exchange-rate" name="exchange_rate" class="add-sale-input" value="1" required>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Step 2: Add Products -->
            <div class="add-sale-step-content" id="sale-step-2" style="display: none;">
                <div class="add-sale-form" style="padding-bottom: 0;">
                    <div class="add-sale-form-group">
                        <label class="add-sale-label">{{__('db.Select Product')}}</label>
                        <div class="add-sale-search-wrapper">
                            <span class="add-sale-search-icon">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13.3415 13.339L10.707 10.7046" stroke="#6A7282" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <input type="text" id="modal-sale-product-search" class="add-sale-input add-sale-search-input" placeholder="{{__('db.Please type product code and select')}}">
                        </div>
                    </div>
                </div>
                
                <div id="modal-sale-empty-state" class="add-sale-empty-products">
                    <div class="add-sale-empty-icon">
                        <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M40 14H33L29 8H19L15 14H8C5.8 14 4 15.8 4 18V36C4 38.2 5.8 40 8 40H40C42.2 40 44 38.2 44 36V18C44 15.8 42.2 14 40 14Z" stroke="#D1D5DB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M24 32C27.3137 32 30 29.3137 30 26C30 22.6863 27.3137 20 24 20C20.6863 20 18 22.6863 18 26C18 29.3137 20.6863 32 24 32Z" stroke="#D1D5DB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <p class="add-sale-empty-text">No products added yet. Search and add products to the order.</p>
                </div>
                
                <div class="add-sale-products-table-wrapper" id="modal-sale-table-wrapper" style="display: none;">
                    <table class="add-sale-products-table">
                        <thead>
                            <tr>
                                <th>{{__('db.product')}}</th>
                                <th>{{__('db.Price')}}</th>
                                <th>{{__('db.Quantity')}}</th>
                                <th>{{__('db.Subtotal')}}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="modal-sale-order-body">
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2"><strong>{{__('db.Total')}}</strong></td>
                                <td id="modal-sale-total-qty">0</td>
                                <td id="modal-sale-total"><span>0.00</span></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            
            <!-- Step 3: Finalize Order -->
            <div class="add-sale-step-content" id="sale-step-3" style="display: none;">
                <div class="add-sale-form">
                    <div class="add-sale-form-group">
                        <label class="add-sale-label">{{__('db.Order Tax')}}</label>
                        <select name="order_tax_rate" id="modal-sale-order-tax" class="add-sale-select selectpicker">
                            <option value="0">{{__('db.No Tax')}}</option>
                            @foreach($lims_tax_list as $tax)
                                <option value="{{$tax->rate}}">{{$tax->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="add-sale-form-group">
                        <label class="add-sale-label">{{__('db.Discount')}}</label>
                        <input type="number" name="order_discount" id="modal-sale-order-discount" class="add-sale-input" step="any" value="0" placeholder="0.00">
                    </div>
                    
                    <div class="add-sale-form-group">
                        <label class="add-sale-label">{{__('db.Shipping Cost')}}</label>
                        <input type="number" name="shipping_cost" id="modal-sale-shipping-cost" class="add-sale-input" step="any" value="0" placeholder="0.00">
                    </div>
                    
                    <div class="add-sale-form-group">
                        <label class="add-sale-label">{{__('db.Note')}}</label>
                        <textarea name="sale_note" class="add-sale-textarea" rows="3" placeholder="Type note here"></textarea>
                    </div>
                    
                    <!-- Summary Card -->
                    <div class="add-sale-summary-card add-sale-grand-total-card">
                        <h4 class="add-sale-summary-title">Order Summary</h4>
                        <div class="add-sale-summary-row">
                            <span>{{__('db.Items')}}</span>
                            <span id="modal-sale-summary-items">0 (0)</span>
                        </div>
                        <div class="add-sale-summary-row">
                            <span>{{__('db.Total')}}</span>
                            <span id="modal-sale-summary-total">0.00</span>
                        </div>
                        <div class="add-sale-summary-row">
                            <span>{{__('db.Order Tax')}}</span>
                            <span id="modal-sale-summary-tax">0.00</span>
                        </div>
                        <div class="add-sale-summary-row">
                            <span>{{__('db.Order Discount')}}</span>
                            <span id="modal-sale-summary-discount">0.00</span>
                        </div>
                        <div class="add-sale-summary-row">
                            <span>{{__('db.Shipping Cost')}}</span>
                            <span id="modal-sale-summary-shipping">0.00</span>
                        </div>
                        <div class="add-sale-summary-row add-sale-grand-total">
                            <span>{{__('db.grand total')}}</span>
                            <span id="modal-sale-summary-grand-total">0.00</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer with Navigation Buttons -->
            <div class="add-sale-modal-footer">
                <button type="button" class="add-sale-back-btn" id="add-sale-back-btn" style="display: none;">Back</button>
                <button type="button" class="add-sale-continue-btn" id="add-sale-continue-btn">Continue</button>
            </div>
        </div>
    </div>
</div>

<!-- Add AJAX Alert for Success/Error Messages -->
<div id="sale-ajax-alert" class="alert" style="display:none; margin: 12px 20px 0;"></div>

<!-- Send Invoice Modal -->
<div id="send-invoice-modal" tabindex="-1" role="dialog" aria-labelledby="sendInvoiceModalLabel" aria-hidden="true" class="modal fade text-left">
    <div class="send-invoice-modal-backdrop"></div>
    <div class="send-invoice-modal-container">
        <div class="send-invoice-modal-content">
            <!-- Modal Header -->
            <div class="send-invoice-modal-header">
                <h5 class="send-invoice-modal-title">Send Invoice</h5>
                <button type="button" class="send-invoice-modal-close" data-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <!-- Modal Body -->
            <div class="send-invoice-modal-body">
                <!-- Invoice Items Table -->
                <div class="send-invoice-table-wrapper">
                    <table class="send-invoice-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Code/ID</th>
                                <th>Quantity</th>
                                <th>Batch</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="send-invoice-items-body">
                            <!-- Items will be populated dynamically -->
                        </tbody>
                        <tfoot>
                            <tr class="send-invoice-grand-total-row">
                                <td colspan="2"><strong>Grand Total</strong></td>
                                <td id="send-invoice-total-qty">0</td>
                                <td></td>
                                <td id="send-invoice-total-amount">0.00</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <!-- Email Recipient Input -->
                <div class="send-invoice-form-group">
                    <label class="send-invoice-label">Email Recipient</label>
                    <input type="email" id="send-invoice-email" class="send-invoice-input" placeholder="Add email recipient (optional - will use customer email if not provided)">
                </div>
                
                <!-- Subscription Toggle -->
                <div class="send-invoice-form-group">
                    <div class="send-invoice-toggle-wrapper">
                        <label class="send-invoice-label">Recurring payment as subscription?</label>
                        <label class="send-invoice-toggle">
                            <input type="checkbox" id="send-invoice-subscription">
                            <span class="send-invoice-toggle-slider"></span>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div class="send-invoice-modal-footer">
                <button type="button" class="send-invoice-copy-link-btn" id="send-invoice-copy-link">
                    Copy Link
                </button>
                <button type="button" class="send-invoice-send-email-btn" id="send-invoice-send-email">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M14 2L7.33333 8.66667M14 2L10 14L7.33333 8.66667M14 2L2 6L7.33333 8.66667" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Send Email
                </button>
            </div>
        </div>
    </div>
</div>

@push('css')
<style>
    /* Sale Page Header Container */
    .sale-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
        margin-bottom: 20px;
    }

    /* Sale Page Title */
    .sale-page-title {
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

    /* Sale Header Buttons Container */
    .sale-header-buttons {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    /* Sale Add Button */
    .sale-add-btn,
    .sale-import-btn,
    .sale-secondary-btn {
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

    .sale-add-btn:hover,
    .sale-import-btn:hover,
    .sale-secondary-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
        text-decoration: none;
    }

    .sale-import-btn {
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        color: var(--Greyscale-900, #030712);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
    }

    .sale-import-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
        color: var(--Greyscale-900, #030712);
    }

    .sale-secondary-btn {
        background: var(--Greyscale-900, #030712);
        border: 1px solid var(--Greyscale-900, #030712);
        color: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.10);
    }

    .sale-secondary-btn:hover {
        background: var(--Greyscale-800, #1F2937);
        border-color: var(--Greyscale-800, #1F2937);
        color: var(--Greyscale-0, #FFF);
    }

    /* Sale Navigation Container */
    .sale-nav-container {
        display: flex;
        padding: 0 20px 16px 20px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
    }

    /* Sale Navigation Left Side */
    .sale-nav-left {
        display: flex;
        align-items: center;
    }

    .sale-nav-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.32px;
    }

    /* Sale Navigation Right Side */
    .sale-nav-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Sale Navigation Dropdown Container */
    .sale-nav-dropdown {
        position: relative;
    }

    /* Sale Navigation Dropdown Button */
    .sale-nav-dropdown-btn {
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

    .sale-nav-dropdown-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .sale-nav-dropdown-btn:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Dropdown Icon */
    .sale-nav-dropdown-icon {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .sale-nav-dropdown-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Dropdown Text */
    .sale-nav-dropdown-text {
        white-space: nowrap;
    }

    /* Dropdown Arrow */
    .sale-nav-dropdown-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .sale-nav-dropdown-arrow svg {
        width: 20px;
        height: 20px;
    }

    /* Show Row Button - Different text color */
    .sale-nav-dropdown-btn-show {
        color: var(--text-black-900, #000);
    }

    /* Filter Icon - Smaller size */
    .sale-nav-filter-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        aspect-ratio: 1/1;
        flex-shrink: 0;
    }

    .sale-nav-filter-icon svg {
        width: 16px;
        height: 16px;
    }

    /* Sale Navigation Search Container */
    .sale-nav-search {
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
    .sale-nav-search-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        aspect-ratio: 1/1;
    }

    .sale-nav-search-icon svg {
        width: 16px;
        height: 16px;
    }

    /* Search Input */
    .sale-nav-search-input {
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
        overflow: hidden;
    }

    .sale-nav-search-input::placeholder {
        color: var(--Greyscale-300, #99A1AF);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .sale-nav-search-input:focus {
        outline: none;
    }

    .sale-nav-search:focus-within {
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Sale Filter Container */
    .sale-filter-container {
        position: relative;
    }

    /* Sale Filter Dropdown */
    .sale-filter-dropdown {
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

    .sale-filter-dropdown.show {
        display: flex;
    }

    /* Filter Form - Full Width */
    #sale-filter-form {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 0;
    }

    /* Filter Section */
    .sale-filter-section {
        display: flex;
        padding: 12px;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    /* Filter Section Header */
    .sale-filter-section-header {
        display: flex;
        padding: 0;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    /* Filter Section Title */
    .sale-filter-section-title {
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
    .sale-filter-date-wrapper {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
        width: 100%;
    }

    .sale-filter-date-input {
        width: 100%;
    }

    .sale-filter-date-field {
        width: 100%;
        height: 48px;
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    /* Filter Location Wrapper */
    .sale-filter-location-wrapper {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
        width: 100%;
    }

    /* Filter Warehouse Select */
    .sale-filter-warehouse-select {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        font-size: 14px;
        font-family: Geist, sans-serif;
        color: #030712;
        background: #FFF;
        cursor: pointer;
    }
    
    .sale-filter-warehouse-select:focus {
        outline: none;
        border-color: #2D71F8;
        box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Filter Status Wrapper */
    .sale-filter-status-wrapper {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
        width: 100%;
    }

    .sale-filter-status-row {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
        width: 100%;
    }

    .sale-filter-status-label {
        color: var(--Greyscale-700, #374151);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.13px;
    }

    .sale-filter-status-select {
        width: 100%;
        height: 48px;
        padding: 8px 12px;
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
    }

    .sale-filter-status-select:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Filter Submit Button */
    .sale-filter-submit-btn {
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

    .sale-filter-submit-btn:hover {
        background: #1e5fd8;
    }

    /* Show Row Container */
    .sale-show-row-container {
        position: relative;
    }

    /* Show Row Dropdown */
    .sale-show-row-dropdown {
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

    .sale-show-row-dropdown.show {
        display: flex;
    }

    /* Show Row Option */
    .sale-show-row-option {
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

    .sale-show-row-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Show Row Checkmark */
    .sale-show-row-checkmark {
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

    .sale-show-row-checkmark svg {
        width: 10.667px;
        height: 10.667px;
    }

    /* Show Row Text */
    .sale-show-row-text {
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
    .sale-show-row-option.unchecked .sale-show-row-checkmark {
        background: var(--Greyscale-200, #D1D5DB);
    }

    .sale-show-row-option.unchecked .sale-show-row-checkmark svg {
        display: none;
    }

    /* Export Container */
    .sale-export-container {
        position: relative;
    }

    /* Export Dropdown */
    .sale-export-dropdown {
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

    .sale-export-dropdown.show {
        display: flex;
    }

    /* Export Option */
    .sale-export-option {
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

    .sale-export-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Export Icon */
    .sale-export-icon {
        display: flex;
        width: 16px;
        height: 16px;
        padding: 2px 2.667px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .sale-export-icon svg {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
    }

    /* Specific icon sizes */
    .sale-export-option[data-export="pdf"] .sale-export-icon svg {
        width: 12px;
        height: 13px;
    }

    .sale-export-option[data-export="xlsx"] .sale-export-icon svg {
        width: 16.007px;
        height: 16.007px;
    }

    .sale-export-option[data-export="csv"] .sale-export-icon svg {
        width: 13px;
        height: 10px;
    }

    .sale-export-option[data-export="print"] .sale-export-icon svg {
        width: 12.158px;
        height: 12.159px;
    }

    /* Export Text */
    .sale-export-text {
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

    /* Sale Content Sections */
    .sale-content-section {
        width: 100%;
    }

    /* Sale Pagination Container */
    .sale-pagination-container {
        display: flex;
        padding: 16px 0;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-radius: 0 0 8px 8px;
        position: relative;
    }

    /* Pagination Left - Page Info */
    .sale-pagination-left {
        display: flex;
        width: 200px;
        align-items: flex-end;
        gap: 10px;
    }

    .sale-pagination-info {
        color: var(--Greyscale-400, #6A7282);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    /* Pagination Middle - Buttons */
    .sale-pagination-middle {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    /* Pagination Button Base */
    .sale-pagination-btn {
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

    .sale-pagination-btn:hover:not(:disabled) {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .sale-pagination-btn:disabled {
        background: var(--Greyscale-100, #E5E7EB);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        cursor: not-allowed;
        opacity: 0.6;
    }

    /* Previous/Next Buttons */
    .sale-pagination-prev,
    .sale-pagination-next {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .sale-pagination-prev:disabled {
        background: var(--Greyscale-100, #E5E7EB);
    }

    /* Page Number Buttons */
    .sale-pagination-page {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .sale-pagination-page.active {
        border: 1px solid var(--Primary-500---Base, #2D71F8);
        background: var(--Greyscale-0, #FFF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    .sale-pagination-page:hover:not(.active) {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Pagination Ellipsis */
    .sale-pagination-ellipsis {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        padding: 0 4px;
    }

    /* Pagination Right - Rows Per Page */
    .sale-pagination-right {
        display: flex;
        align-items: center;
    }

    .sale-pagination-rows {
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

    .sale-pagination-rows:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .sale-pagination-rows-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
    }

    .sale-pagination-rows-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .sale-pagination-rows-arrow svg {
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
    .sale-pagination-rows-dropdown {
        position: absolute;
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 8px;
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        padding: 4px;
        min-width: 120px;
        z-index: 1000;
    }

    .sale-pagination-rows-option {
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 6px;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .sale-pagination-rows-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .sale-pagination-rows-option.active {
        background: var(--Primary-50, #EFF5FF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    /* Sale Action Menu Container */
    .sale-action-menu-container {
        position: relative;
        display: inline-block;
        z-index: 1;
    }

    /* Action Menu Button (Three Dots) */
    .sale-action-menu-btn {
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

    .sale-action-menu-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .sale-action-menu-btn svg {
        width: 20px;
        height: 20px;
    }

    /* Action Menu Dropdown */
    .sale-action-menu-dropdown {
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

    .sale-action-menu-dropdown.show {
        display: flex;
    }

    /* Action Menu Option */
    .sale-action-menu-option {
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

    .sale-action-menu-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .sale-action-menu-option svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .sale-action-menu-option span {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    .sale-action-delete span {
        color: var(--Alert-Error-100, #D54033);
    }

    /* Sale Page Header Content */
    .sale-page-header-content {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    /* Mobile Cards Styles */
    .sale-cards-mobile {
        display: none;
        width: 100%;
        padding: 0;
        margin-top: 16px;
    }

    .sale-card-mobile {
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        border-left: none;
        border-right: none;
        border-radius: 0;
        margin-bottom: 0px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .sale-card-mobile:first-child {
        border-top: 1px solid #e5e7eb;
    }

    .sale-card-header {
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

    .sale-card-header:hover {
        background: #f9fafb;
    }

    .sale-card-icon {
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

    .sale-card-icon svg {
        width: 16px;
        height: 16px;
    }

    .sale-card-reference {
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

    .sale-card-arrow {
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .sale-card-header.expanded .sale-card-arrow {
        transform: rotate(180deg);
    }

    .sale-card-content {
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

    .sale-card-mobile.expanded .sale-card-content {
        max-height: 1000px;
    }

    .sale-card-data-row {
        display: flex;
        min-width: 152px;
        padding: 16px;
        justify-content: space-between;
        align-items: flex-start;
        align-self: stretch;
        border-bottom: 1px solid #E5E7EB;
    }

    .sale-card-label {
        color: #6A7282;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
        flex-shrink: 0;
    }

    .sale-card-data {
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

    .sale-card-actions-row {
        display: flex;
        padding: 16px;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-bottom: 1px solid #E5E7EB;
        flex-wrap: wrap;
    }

    .sale-card-mobile:last-child .sale-card-actions-row {
        border-bottom: none;
    }

    .sale-card-action-btn {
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

    .sale-card-action-btn:hover {
        background: #f3f4f6;
        text-decoration: none;
        color: #030712;
    }

    .sale-card-action-btn svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .sale-card-status-badge {
        display: inline-flex;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 500;
    }

    .sale-card-status-completed {
        background: #DEF7EC;
        color: #03543F;
    }

    .sale-card-status-pending {
        background: #FEF3C7;
        color: #92400E;
    }

    .sale-card-status-paid {
        background: #DEF7EC;
        color: #03543F;
    }

    .sale-card-status-due {
        background: #FEE2E2;
        color: #B91C1C;
    }

    .sale-card-status-partial {
        background: #DBEAFE;
        color: #1D4ED8;
    }

    /* Mobile Responsive Styles */
    @media screen and (max-width: 767px) {
        .sale-cards-mobile { 
            display: block !important; 
            margin-left: -15px;
            margin-right: -15px;
            width: calc(100% + 30px);
            max-width: none;
            margin-top: 16px;
        }
        
        #sale-table_wrapper { display: none !important; }
        .sale-content-section .table-responsive { display: none !important; }
        .sale-pagination-container { display: none !important; }
        
        .container-fluid {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        /* Sale Page Header - Mobile */
        .sale-page-header {
            display: flex;
            padding: 16px;
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: flex-start;
            align-items: center;
            gap: 12px;
            align-self: stretch;
            margin-bottom: 0;
        }

        /* Sale Page Header Content - Mobile */
        .sale-page-header-content {
            width: 100%;
            flex: 0 0 100%;
            order: 1;
        }

        /* Sale Page Title - Mobile */
        .sale-page-title {
            font-size: 24px;
        }

        /* Sale Header Buttons - Mobile */
        .sale-header-buttons {
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 100%;
            order: 2;
        }

        /* Import Sale Button - Mobile */
        .sale-import-btn {
            display: flex;
            height: 40px;
            padding: 0 16px;
            justify-content: center;
            align-items: center;
            gap: 6px;
            flex: 0 0 100%;
            width: 100%;
            border-radius: 8px;
        }

        /* Add Sale Button - Mobile */
        .sale-add-btn {
            display: flex;
            height: 40px;
            padding: 0 16px;
            justify-content: center;
            align-items: center;
            gap: 6px;
            flex: 0 0 100%;
            width: 100%;
            border-radius: 8px;
        }

        /* Sale Navigation Container - Mobile */
        .sale-nav-container {
            display: flex;
            padding: 16px 20px;
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
            align-self: stretch;
        }

        /* Sale Navigation Title - Mobile */
        .sale-nav-container::before {
            content: "Sale List";
            display: block;
            color: var(--Greyscale-900, #030712);
            font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 16px;
            font-style: normal;
            font-weight: 500;
            line-height: 120%;
            letter-spacing: -0.32px;
            margin-bottom: 0;
        }

        /* Sale Nav Right - Mobile */
        .sale-nav-right {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            width: 100%;
        }

        /* Search and Filter Row - Mobile (same row, 75% and 25% width) */
        .sale-nav-search {
            flex: 0 0 calc(75% - 6px);
            width: calc(75% - 6px);
        }

        .sale-filter-container {
            flex: 0 0 calc(25% - 6px);
            width: calc(25% - 6px);
        }

        .sale-nav-filter-btn {
            width: 100%;
            padding: 0 12px;
        }

        .sale-nav-filter-btn .sale-nav-dropdown-text {
            display: none;
        }

        /* Show Row Button - Mobile (full width) */
        .sale-show-row-container {
            flex: 0 0 100%;
            width: 100%;
        }

        .sale-show-row-container .sale-nav-dropdown-btn {
            width: 100%;
        }

        /* Export/Print List Button - Mobile (full width) */
        .sale-export-container {
            flex: 0 0 100%;
            width: 100%;
        }

        .sale-export-container .sale-nav-dropdown-btn {
            width: 100%;
        }
    }

    /* Mobile Pagination Styles */
    .sale-mobile-pagination {
        display: none;
        padding: 16px;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }

    .sale-mobile-pagination-info {
        color: #6A7282;
        font-size: 13px;
        font-weight: 500;
    }

    .sale-mobile-pagination-buttons {
        display: flex;
        gap: 12px;
        width: 100%;
    }

    .sale-mobile-pagination-btn {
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

    .sale-mobile-pagination-btn:hover:not(:disabled) {
        background: #f3f4f6;
    }

    .sale-mobile-pagination-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .sale-mobile-pagination-btn svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    @media screen and (max-width: 767px) {
        .sale-mobile-pagination {
            display: flex !important;
        }
    }

    @media screen and (min-width: 768px) {
        .sale-cards-mobile { display: none !important; }
        .sale-mobile-pagination { display: none !important; }
    }

    /* Add Sale Modal Styles */
    #add-sale-modal {
        display: none;
    }

    #add-sale-modal.show {
        display: flex !important;
    }

    .add-sale-modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1040;
    }

    .add-sale-modal-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1050;
        padding: 20px;
        overflow-y: auto;
    }

    .add-sale-modal-content {
        display: flex;
        width: 100%;
        max-width: 800px;
        max-height: 90vh;
        flex-direction: column;
        align-items: flex-start;
        border-radius: 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 24px 48px 0 rgba(17, 12, 34, 0.12), 0 8px 16px 0 rgba(17, 12, 34, 0.08);
        position: relative;
    }

    /* Modal Header */
    .add-sale-modal-header {
        display: flex;
        padding: 20px 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        border-radius: 16px 16px 0 0;
    }

    .add-sale-modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 20px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        letter-spacing: -0.2px;
        margin: 0;
    }

    .add-sale-modal-close {
        display: flex;
        width: 32px;
        height: 32px;
        justify-content: center;
        align-items: center;
        border-radius: 8px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .add-sale-modal-close:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    /* Steps Banner */
    .add-sale-steps-banner {
        display: flex;
        padding: 16px 24px;
        align-items: flex-start;
        gap: 32px;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        overflow-x: auto;
        overflow-y: hidden;
        scrollbar-width: none;
    }

    .add-sale-steps-banner::-webkit-scrollbar {
        display: none;
    }

    .add-sale-step-item {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .add-sale-step-number {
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

    .add-sale-step-item.active .add-sale-step-number {
        background: var(--Primary-500---Base, #2D71F8);
        color: #FFF;
        border-color: var(--Primary-500---Base, #2D71F8);
    }

    .add-sale-step-item.finished .add-sale-step-number {
        background: #10B981;
        color: #FFF;
        border-color: #10B981;
    }

    .add-sale-step-text {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        white-space: nowrap;
    }

    /* Step Content */
    .add-sale-step-content {
        flex: 1 1 auto;
        align-self: stretch;
        overflow-y: auto;
        min-height: 0;
    }

    /* Form Styles */
    .add-sale-form {
        display: flex;
        padding: 24px;
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
        flex: 1 0 0;
        align-self: stretch;
    }

    .add-sale-form-group {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
    }

    .add-sale-form-row {
        display: flex;
        gap: 16px;
        align-self: stretch;
    }

    .add-sale-form-half {
        flex: 1;
    }

    .add-sale-label {
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .add-sale-input,
    .add-sale-select,
    .add-sale-textarea {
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

    .add-sale-input:focus,
    .add-sale-select:focus,
    .add-sale-textarea:focus {
        outline: none;
        border-color: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .add-sale-textarea {
        height: auto;
        min-height: 80px;
        resize: vertical;
        padding: 12px;
    }

    /* Search Wrapper */
    .add-sale-search-wrapper {
        display: flex;
        align-items: center;
        position: relative;
        width: 100%;
    }

    .add-sale-search-icon {
        position: absolute;
        left: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }

    .add-sale-search-input {
        padding-left: 40px;
    }

    /* Products Table */
    .add-sale-products-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        margin: 0 24px;
        max-width: calc(100% - 48px);
    }

    .add-sale-products-table {
        width: 100%;
        border-collapse: collapse;
    }

    .add-sale-products-table th,
    .add-sale-products-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
    }

    .add-sale-products-table th {
        background: var(--Greyscale-50, #F3F4F6);
        font-weight: 600;
        color: var(--Greyscale-700, #374151);
    }

    .add-sale-products-table td {
        color: var(--Greyscale-900, #030712);
    }

    .add-sale-products-table tbody tr:last-child td {
        border-bottom: none;
    }

    .add-sale-products-table tfoot {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .add-sale-products-table tfoot td {
        font-weight: 600;
        border-bottom: none;
    }

    .add-sale-product-qty-input {
        width: 70px;
        height: 32px;
        padding: 4px 8px;
        border-radius: 6px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        text-align: center;
        font-size: 13px;
    }

    .add-sale-product-remove-btn {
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

    .add-sale-product-remove-btn:hover {
        background: #FEE2E2;
        border-color: #FECACA;
    }

    /* Empty Products State */
    .add-sale-empty-products {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 48px 24px;
        text-align: center;
        border-radius: 10px;
        border: 2px dashed var(--Greyscale-200, #D1D5DB);
        background: var(--Greyscale-50, #F3F4F6);
        margin: 0 24px;
    }

    .add-sale-empty-icon {
        margin-bottom: 16px;
    }

    .add-sale-empty-text {
        color: var(--Greyscale-500, #6B7280);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        margin: 0;
    }

    /* Summary Card */
    .add-sale-summary-card {
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding: 16px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-50, #F3F4F6);
        width: 100%;
    }

    .add-sale-summary-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 600;
        margin: 0 0 8px 0;
    }

    .add-sale-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .add-sale-summary-row span {
        color: var(--Greyscale-600, #4B5563);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
    }

    .add-sale-summary-row span:last-child {
        color: var(--Greyscale-900, #030712);
        font-weight: 500;
    }

    .add-sale-grand-total-card {
        background: var(--Primary-50, #EFF5FF);
        border-color: var(--Primary-100, #DBEAFE);
    }

    .add-sale-grand-total {
        padding-top: 12px;
        border-top: 1px solid var(--Primary-100, #DBEAFE);
        margin-top: 4px;
    }

    .add-sale-grand-total span {
        font-weight: 600 !important;
        font-size: 16px !important;
    }

    .add-sale-grand-total span:last-child {
        color: var(--Primary-500---Base, #2D71F8) !important;
    }

    /* Modal Footer */
    .add-sale-modal-footer {
        display: flex;
        padding: 20px 24px;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .add-sale-back-btn {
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

    .add-sale-back-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .add-sale-continue-btn {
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

    .add-sale-continue-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    .add-sale-continue-btn:disabled {
        background: var(--Greyscale-200, #D1D5DB);
        box-shadow: none;
        cursor: not-allowed;
    }

    /* Bootstrap Select Styling for Modal */
    #add-sale-modal .bootstrap-select {
        width: 100% !important;
    }

    /* Fix: bootstrap-select wrapper inherits `.add-sale-select` and gets a second border/padding */
    #add-sale-modal .bootstrap-select.add-sale-select {
        display: block;
        height: auto;
        padding: 0;
        border: none;
        background: transparent;
        box-shadow: none;
    }

    #add-sale-modal .bootstrap-select > .dropdown-toggle {
        display: flex;
        height: 44px;
        padding: 8px 48px 8px 12px;
        align-items: center;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB) !important;
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    #add-sale-modal .bootstrap-select > .dropdown-toggle:focus {
        outline: none;
        border-color: var(--Primary-500---Base, #2D71F8) !important;
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    #add-sale-modal .bootstrap-select .filter-option {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 400;
    }

    #add-sale-modal .bootstrap-select .dropdown-toggle::after {
        display: none;
    }

    /* Hide default modal backdrop */
    #add-sale-modal + .modal-backdrop {
        display: none !important;
    }

    /* Mobile Responsive for Modal */
    @media (max-width: 767px) {
        .add-sale-modal-content {
            width: 100%;
            border-radius: 16px 16px 0 0;
        }

        .add-sale-modal-container {
            padding: 0;
            align-items: flex-end;
        }

        .add-sale-steps-banner {
            padding: 16px;
            gap: 16px;
        }

        .add-sale-step-text {
            display: none;
        }

        .add-sale-form {
            padding: 16px;
            gap: 16px;
        }

        .add-sale-form-row {
            flex-direction: column;
            gap: 16px;
        }

        .add-sale-modal-footer {
            padding: 16px;
        }

        .add-sale-continue-btn {
            max-width: none;
        }
    }

    /* Send Invoice Modal Styles */
    #send-invoice-modal {
        display: none;
    }

    #send-invoice-modal.show {
        display: flex !important;
    }

    .send-invoice-modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1040;
        backdrop-filter: blur(4px);
    }

    .send-invoice-modal-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1050;
        padding: 20px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .send-invoice-modal-content {
        display: flex;
        width: 100%;
        max-width: 800px;
        flex-direction: column;
        align-items: flex-start;
        border-radius: 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 24px 48px 0 rgba(17, 12, 34, 0.12), 0 8px 16px 0 rgba(17, 12, 34, 0.08);
        position: relative;
        overflow: visible;
        margin: auto;
    }

    .send-invoice-modal-header {
        display: flex;
        padding: 20px 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        border-radius: 16px 16px 0 0;
    }

    .send-invoice-modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 20px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        letter-spacing: -0.2px;
        margin: 0;
    }

    .send-invoice-modal-close {
        display: flex;
        width: 32px;
        height: 32px;
        justify-content: center;
        align-items: center;
        border-radius: 8px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .send-invoice-modal-close:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .send-invoice-modal-body {
        display: flex;
        padding: 24px;
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
        flex: 1 0 auto;
        align-self: stretch;
        overflow: visible;
        min-height: 0;
    }

    .send-invoice-table-wrapper {
        width: 100%;
        overflow-x: auto;
        overflow-y: visible;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .send-invoice-table {
        width: 100%;
        border-collapse: collapse;
    }

    .send-invoice-table thead {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .send-invoice-table th {
        padding: 12px 16px;
        text-align: left;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: var(--Greyscale-700, #374151);
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .send-invoice-table th:not(:last-child) {
        cursor: pointer;
        user-select: none;
        position: relative;
    }

    .send-invoice-table th:not(:last-child):hover {
        background: var(--Greyscale-100, #E5E7EB);
    }

    .send-invoice-table td {
        padding: 12px 16px;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        color: var(--Greyscale-900, #030712);
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .send-invoice-table tbody tr:last-child td {
        border-bottom: none;
    }

    .send-invoice-table tfoot {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .send-invoice-grand-total-row td {
        font-weight: 600;
        padding: 16px;
        border-bottom: none;
    }

    .send-invoice-item-remove {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        border: none;
        background: transparent;
        color: #DC2626;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        padding: 0;
    }

    .send-invoice-item-remove:hover {
        background: #FEE2E2;
    }

    .send-invoice-item-remove svg {
        width: 16px;
        height: 16px;
    }

    .send-invoice-form-group {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        align-self: stretch;
    }

    .send-invoice-label {
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .send-invoice-required {
        color: #DC2626;
        margin-left: 2px;
    }

    .send-invoice-input {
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

    .send-invoice-input:focus {
        outline: none;
        border-color: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .send-invoice-toggle-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
    }

    .send-invoice-toggle {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
        cursor: pointer;
    }

    .send-invoice-toggle input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .send-invoice-toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: var(--Greyscale-200, #D1D5DB);
        transition: 0.3s;
        border-radius: 24px;
    }

    .send-invoice-toggle-slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: 0.3s;
        border-radius: 50%;
    }

    .send-invoice-toggle input:checked + .send-invoice-toggle-slider {
        background-color: var(--Primary-500---Base, #2D71F8);
    }

    .send-invoice-toggle input:checked + .send-invoice-toggle-slider:before {
        transform: translateX(20px);
    }

    .send-invoice-modal-footer {
        display: flex;
        padding: 20px 24px;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .send-invoice-copy-link-btn {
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

    .send-invoice-copy-link-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .send-invoice-send-email-btn {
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
    }

    .send-invoice-send-email-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    .send-invoice-send-email-btn svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    /* Mobile Responsive for Send Invoice Modal */
    @media (max-width: 767px) {
        .send-invoice-modal-content {
            width: 100%;
            border-radius: 16px 16px 0 0;
        }

        .send-invoice-modal-container {
            padding: 0;
            align-items: flex-end;
        }

        .send-invoice-modal-body {
            padding: 16px;
            gap: 16px;
        }

        .send-invoice-modal-footer {
            padding: 16px;
            flex-direction: column;
        }

        .send-invoice-copy-link-btn,
        .send-invoice-send-email-btn {
            width: 100%;
        }
    }

    /* Sale Details Modal Styles */
    #sale-details {
        display: none;
    }

    #sale-details.show {
        display: flex !important;
    }

    .sale-details-modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1040;
        backdrop-filter: blur(4px);
    }

    .sale-details-modal-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1050;
        padding: 20px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .sale-details-modal-content {
        display: flex;
        width: 100%;
        max-width: 1000px;
        flex-direction: column;
        align-items: flex-start;
        border-radius: 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 24px 48px 0 rgba(17, 12, 34, 0.12), 0 8px 16px 0 rgba(17, 12, 34, 0.08);
        position: relative;
        overflow: visible;
        margin: auto;
        max-height: 95vh;
    }

    .sale-details-modal-header {
        display: flex;
        padding: 20px 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        border-radius: 16px 16px 0 0;
    }

    .sale-details-header-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .sale-details-logo img {
        width: 60px;
        height: 60px;
        object-fit: contain;
    }

    .sale-details-header-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .sale-details-modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        letter-spacing: -0.18px;
        margin: 0;
    }

    .sale-details-subtitle {
        color: var(--Greyscale-600, #4B5563);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 400;
    }

    .sale-details-modal-close {
        display: flex;
        width: 32px;
        height: 32px;
        justify-content: center;
        align-items: center;
        border-radius: 8px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .sale-details-modal-close:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .sale-details-modal-body {
        display: flex;
        padding: 24px;
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
        flex: 1 0 auto;
        align-self: stretch;
        overflow-y: auto;
        overflow-x: hidden;
        min-height: 0;
        max-height: calc(95vh - 200px);
    }

    .sale-details-content {
        width: 100%;
        color: var(--Greyscale-700, #374151);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        line-height: 1.6;
    }

    .sale-details-content strong {
        color: var(--Greyscale-900, #030712);
        font-weight: 600;
    }

    .sale-details-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
        padding-bottom: 24px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .sale-details-info-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .sale-details-info-item strong {
        color: var(--Greyscale-600, #4B5563);
        font-size: 12px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .sale-details-info-item span {
        color: var(--Greyscale-900, #030712);
        font-size: 14px;
        font-weight: 400;
    }

    .sale-details-info-item a {
        color: var(--Primary-500---Base, #2D71F8);
        text-decoration: none;
    }

    .sale-details-info-item a:hover {
        text-decoration: underline;
    }

    .sale-details-addresses {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
        margin-bottom: 24px;
        padding-bottom: 24px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .sale-details-address-block {
        color: var(--Greyscale-700, #374151);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        line-height: 1.8;
    }

    .sale-details-address-block strong {
        color: var(--Greyscale-900, #030712);
        font-weight: 600;
        display: block;
        margin-bottom: 8px;
    }

    .sale-details-footer-info {
        width: 100%;
        color: var(--Greyscale-700, #374151);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        line-height: 1.8;
    }

    .sale-details-footer-info p {
        margin-bottom: 12px;
    }

    .sale-details-footer-info strong {
        color: var(--Greyscale-900, #030712);
        font-weight: 600;
    }

    .sale-details-products-heading {
        width: 100%;
        flex-shrink: 0;
        margin: 0;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 15px;
        font-weight: 600;
    }

    .sale-details-table-wrapper {
        width: 100%;
        flex-shrink: 0;
        min-height: 120px;
        overflow-x: auto;
        overflow-y: visible;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .sale-details-content,
    .sale-details-footer-content {
        flex-shrink: 0;
    }

    .sale-details-products-table {
        width: 100%;
        border-collapse: collapse;
    }

    .sale-details-products-table thead {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .sale-details-products-table th {
        padding: 12px 16px;
        text-align: left;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: var(--Greyscale-700, #374151);
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .sale-details-products-table td {
        padding: 12px 16px;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        color: var(--Greyscale-900, #030712);
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .sale-details-products-table tbody tr:last-child td {
        border-bottom: none;
    }

    .sale-details-footer-content {
        width: 100%;
        color: var(--Greyscale-700, #374151);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        line-height: 1.6;
    }

    .sale-details-modal-footer {
        display: flex;
        padding: 20px 24px;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        border-radius: 0 0 16px 16px;
    }

    .sale-details-print-btn {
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

    .sale-details-print-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .sale-details-print-btn svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .sale-details-send-email-btn {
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
    }

    .sale-details-send-email-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    .sale-details-send-email-btn svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    /* Sale Details Email Modal Styles */
    #sale-details-email-modal {
        display: none;
    }

    #sale-details-email-modal.show {
        display: flex !important;
    }

    .sale-details-email-modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1060;
        backdrop-filter: blur(4px);
    }

    .sale-details-email-modal-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1070;
        padding: 20px;
        overflow-y: auto;
    }

    .sale-details-email-modal-content {
        display: flex;
        width: 100%;
        max-width: 500px;
        flex-direction: column;
        align-items: flex-start;
        border-radius: 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 24px 48px 0 rgba(17, 12, 34, 0.12), 0 8px 16px 0 rgba(17, 12, 34, 0.08);
        position: relative;
        overflow: visible;
    }

    .sale-details-email-modal-header {
        display: flex;
        padding: 20px 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        border-radius: 16px 16px 0 0;
    }

    .sale-details-email-modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 20px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        letter-spacing: -0.2px;
        margin: 0;
    }

    .sale-details-email-modal-close {
        display: flex;
        width: 32px;
        height: 32px;
        justify-content: center;
        align-items: center;
        border-radius: 8px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .sale-details-email-modal-close:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .sale-details-email-modal-body {
        display: flex;
        padding: 24px;
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
    }

    .sale-details-email-form-group {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        align-self: stretch;
    }

    .sale-details-email-label {
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .sale-details-email-input {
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

    .sale-details-email-input:focus {
        outline: none;
        border-color: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .sale-details-email-hint {
        color: var(--Greyscale-500, #6B7280);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 400;
        margin-top: -4px;
    }

    .sale-details-email-modal-footer {
        display: flex;
        padding: 20px 24px;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        border-radius: 0 0 16px 16px;
    }

    .sale-details-email-cancel-btn {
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

    .sale-details-email-cancel-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .sale-details-email-send-btn {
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
    }

    .sale-details-email-send-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    .sale-details-email-send-btn svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    /* Mobile Responsive for Sale Details Modal */
    @media (max-width: 767px) {
        .sale-details-modal-content {
            width: 100%;
            border-radius: 16px 16px 0 0;
            max-height: 100vh;
        }

        .sale-details-modal-container {
            padding: 0;
            align-items: flex-end;
        }

        .sale-details-modal-body {
            padding: 16px;
            gap: 16px;
            max-height: calc(100vh - 180px);
        }

        .sale-details-modal-footer {
            padding: 16px;
            flex-direction: column;
        }

        .sale-details-print-btn,
        .sale-details-send-email-btn {
            width: 100%;
        }

        .sale-details-email-modal-content {
            width: 100%;
            border-radius: 16px 16px 0 0;
        }

        .sale-details-email-modal-container {
            padding: 0;
            align-items: flex-end;
        }
    }

    /* Fix autocomplete dropdown appearing behind modal */
    .ui-autocomplete {
        z-index: 1060 !important;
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

    /* Import Sale Modal Styles */
    #importSale .modal-dialog {
        max-width: 800px;
        margin: 1.75rem auto;
        display: flex;
        align-items: center;
        min-height: calc(100% - 3.5rem);
    }

    @media (max-width: 575.98px) {
        #importSale .modal-dialog {
            margin: 0.5rem;
            min-height: calc(100% - 1rem);
        }
    }

    #importSale.show .modal-dialog {
        transform: translate(0, 0);
    }

    #importSale .modal-content {
        display: flex;
        width: 100%;
        flex-direction: column;
        align-items: flex-start;
        flex-shrink: 0;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: none;
        max-height: 90vh;
        overflow-y: auto;
    }

    .sale-import-modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        width: 100%;
    }

    .sale-import-modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    .sale-import-close-btn {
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

    .sale-import-close-btn:hover {
        opacity: 0.7;
    }

    .sale-import-modal-body {
        display: flex;
        padding: 24px;
        flex-direction: column;
        align-items: flex-start;
        gap: 24px;
        align-self: stretch;
        width: 100%;
    }

    /* Form Section */
    .sale-import-form-section {
        display: flex;
        flex-direction: column;
        gap: 16px;
        width: 100%;
    }

    .sale-import-form-row {
        display: flex;
        gap: 16px;
        width: 100%;
        flex-wrap: wrap;
    }

    .sale-import-form-group {
        flex: 1 1 0;
        min-width: 200px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .sale-import-form-group-full {
        flex: 1 1 100%;
    }

    .sale-import-label {
        color: #030712;
        font-size: 14px;
        font-family: Inter, sans-serif;
        font-weight: 500;
        line-height: 21px;
    }

    .sale-import-select,
    .sale-import-input {
        height: 48px;
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid #E5E7EB;
        background: #FFF;
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        color: #030712;
        font-size: 16px;
        font-family: Geist, sans-serif;
        font-weight: 400;
        width: 100%;
    }

    .sale-import-textarea {
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid #E5E7EB;
        background: #FFF;
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        color: #030712;
        font-size: 16px;
        font-family: Geist, sans-serif;
        font-weight: 400;
        width: 100%;
        resize: vertical;
    }

    /* Upload CSV File Card */
    .sale-import-upload-card {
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

    .sale-import-upload-content {
        display: flex;
        align-items: center;
        gap: 16px;
        flex: 1 0 0;
    }

    .sale-import-upload-icon {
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

    .sale-import-upload-icon svg {
        width: 32px;
        height: 32px;
    }

    .sale-import-upload-info {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
        flex: 1 0 0;
    }

    .sale-import-upload-title {
        color: var(--Greyscale-800, #161924);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.16px;
        margin: 0;
    }

    .sale-import-upload-instructions {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .sale-import-upload-instructions li {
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

    .sale-import-upload-instructions li::before {
        content: "•";
        position: absolute;
        left: 0;
        color: var(--Greyscale-600, #5A5C66);
    }

    .sale-import-upload-btn {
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

    .sale-import-upload-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-300, #9CA3AF);
        text-decoration: none;
        color: var(--Greyscale-900, #030712);
    }

    .sale-import-file-input {
        position: absolute;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        top: 0;
        left: 0;
    }

    /* File Formatting Instructions Section */
    .sale-import-instructions-section {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        align-self: stretch;
    }

    .sale-import-instructions-title {
        color: var(--Greyscale-70, #434343);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 600;
        line-height: 120%;
        letter-spacing: -0.32px;
        margin: 0;
    }

    .sale-import-instructions-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
        align-self: stretch;
    }

    .sale-import-instructions-list li {
        color: var(--Greyscale-400, #6A7282);
        font-family: Inter, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        position: relative;
        padding-left: 16px;
    }

    .sale-import-instructions-list li::before {
        content: "•";
        position: absolute;
        left: 0;
        color: var(--Greyscale-400, #6A7282);
    }

    /* Download Sample CSV Card */
    .sale-import-download-card {
        display: flex;
        padding: 24px;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 24px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .sale-import-download-btn {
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

    .sale-import-download-btn:hover {
        opacity: 0.7;
        text-decoration: none;
        color: var(--Greyscale-900, #030712);
    }

    .sale-import-download-btn svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    /* Submit Section */
    .sale-import-submit-section {
        display: flex;
        justify-content: flex-end;
        width: 100%;
        padding-top: 16px;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .sale-import-submit-btn {
        display: flex;
        height: 40px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        border: none;
        border-top: 1px solid rgba(255, 255, 255, 0.30);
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
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .sale-import-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    .sale-import-submit-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
</style>
@endpush

@endsection

@push('scripts')
<script type="text/javascript">

    // Toggle Sale Card Expand/Collapse
    function toggleSaleCard(headerElement) {
        const card = headerElement.closest('.sale-card-mobile');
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
    function populateSaleMobileCards(data) {
        var container = $('#sale-cards-mobile');
        container.empty();
        
        if (!data || data.length === 0) {
            container.html('<div style="padding: 20px; text-align: center; color: #6A7282;">No sales found</div>');
            return;
        }
        
        $.each(data, function(index, row) {
            var sale = row.sale || [];
            var saleId = row.id || '';
            var reference = row.reference_no || '';
            var date = row.date || '';
            var customer = row.customer || '';
            var warehouse = row.warehouse_name || '';
            var saleStatus = row.sale_status || '';
            var paymentStatus = row.payment_status || '';
            var paymentMethod = row.payment_method || '';
            var lineNotes = row.line_notes || '';
            var grandTotal = row.grand_total || '';
            var paidAmount = row.paid_amount || '';
            var due = row.due || '';
            
            var cardHtml = '<div class="sale-card-mobile" data-sale-id="' + saleId + '">';
            cardHtml += '<div class="sale-card-header" onclick="toggleSaleCard(this)">';
            cardHtml += '<div class="sale-card-icon">';
            cardHtml += '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">';
            cardHtml += '<path d="M16.6667 5.83333H3.33333C2.8731 5.83333 2.5 6.20643 2.5 6.66667V15C2.5 15.4602 2.8731 15.8333 3.33333 15.8333H16.6667C17.1269 15.8333 17.5 15.4602 17.5 15V6.66667C17.5 6.20643 17.1269 5.83333 16.6667 5.83333Z" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
            cardHtml += '<path d="M13.3333 5.83333V4.16667C13.3333 3.24619 12.5871 2.5 11.6667 2.5H8.33333C7.41286 2.5 6.66667 3.24619 6.66667 4.16667V5.83333" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
            cardHtml += '</svg>';
            cardHtml += '</div>';
            cardHtml += '<span class="sale-card-reference">' + reference + '</span>';
            cardHtml += '<div class="sale-card-arrow">';
            cardHtml += '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">';
            cardHtml += '<path d="M6 9L12 15L18 9" stroke="#6A7282" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>';
            cardHtml += '</svg>';
            cardHtml += '</div>';
            cardHtml += '</div>';
            cardHtml += '<div class="sale-card-content">';
            cardHtml += '<div class="sale-card-data-row"><span class="sale-card-label">{{__("db.date")}}</span><span class="sale-card-data">' + date + '</span></div>';
            cardHtml += '<div class="sale-card-data-row"><span class="sale-card-label">{{__("db.customer")}}</span><span class="sale-card-data">' + customer + '</span></div>';
            cardHtml += '<div class="sale-card-data-row"><span class="sale-card-label">{{__("db.Warehouse")}}</span><span class="sale-card-data">' + warehouse + '</span></div>';
            cardHtml += '<div class="sale-card-data-row"><span class="sale-card-label">{{__("db.Sale Status")}}</span><span class="sale-card-data">' + saleStatus + '</span></div>';
            cardHtml += '<div class="sale-card-data-row"><span class="sale-card-label">{{__("db.Payment Status")}}</span><span class="sale-card-data">' + paymentStatus + '</span></div>';
            cardHtml += '<div class="sale-card-data-row"><span class="sale-card-label">{{__("db.Payment Method")}}</span><span class="sale-card-data">' + paymentMethod + '</span></div>';
            if (lineNotes && lineNotes !== '—') {
                cardHtml += '<div class="sale-card-data-row"><span class="sale-card-label">{{__("db.Note")}}</span><span class="sale-card-data">' + lineNotes + '</span></div>';
            }
            cardHtml += '<div class="sale-card-data-row"><span class="sale-card-label">{{__("db.grand total")}}</span><span class="sale-card-data">' + grandTotal + '</span></div>';
            cardHtml += '<div class="sale-card-data-row"><span class="sale-card-label">{{__("db.Paid")}}</span><span class="sale-card-data">' + paidAmount + '</span></div>';
            cardHtml += '<div class="sale-card-data-row"><span class="sale-card-label">{{__("db.Due")}}</span><span class="sale-card-data">' + due + '</span></div>';
            cardHtml += '<div class="sale-card-actions-row">';
            cardHtml += '<button type="button" class="sale-card-action-btn sale-card-view-btn" onclick="openSaleDetailsById(' + saleId + ')">';
            cardHtml += '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 3.33334C4.66667 3.33334 2 8 2 8C2 8 4.66667 12.6667 8 12.6667C11.3333 12.6667 14 8 14 8C14 8 11.3333 3.33334 8 3.33334Z" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M8 10C9.10457 10 10 9.10457 10 8C10 6.89543 9.10457 6 8 6C6.89543 6 6 6.89543 6 8C6 9.10457 6.89543 10 8 10Z" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
            cardHtml += '{{__("db.View")}}';
            cardHtml += '</button>';
            cardHtml += '</div>';
            cardHtml += '</div>';
            cardHtml += '</div>';
            
            container.append(cardHtml);
        });
    }

    // Initialize warehouse selectpicker in filter dropdown
    $('#sale-filter-warehouse-id').selectpicker({
        liveSearch: true,
        liveSearchStyle: 'begins'
    });

    // Sale Navigation Dropdown Functionality
    // NOTE: This page can be re-rendered/initialized more than once in some setups.
    // Use namespaced handlers with .off() to avoid duplicate bindings that can cause
    // "needs two clicks" (toggle twice) and "stops working after first use" issues.
    $(document)
        .off('click.saleNav', '#sale-filter-btn')
        .on('click.saleNav', '#sale-filter-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $('.sale-filter-dropdown').toggleClass('show');
            $('.sale-show-row-dropdown').removeClass('show');
            $('.sale-export-dropdown').removeClass('show');
            $('#sale-filter-btn').blur();
        });

    $(document)
        .off('click.saleNav', '#sale-show-row-btn')
        .on('click.saleNav', '#sale-show-row-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $('.sale-show-row-dropdown').toggleClass('show');
            $('.sale-filter-dropdown').removeClass('show');
            $('.sale-export-dropdown').removeClass('show');
            $('#sale-show-row-btn').blur();
        });

    $(document)
        .off('click.saleNav', '#sale-export-btn')
        .on('click.saleNav', '#sale-export-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $('.sale-export-dropdown').toggleClass('show');
            $('.sale-filter-dropdown').removeClass('show');
            $('.sale-show-row-dropdown').removeClass('show');
            $('#sale-export-btn').blur();
        });

    $(document)
        .off('click.saleNavClose')
        .on('click.saleNavClose', function(e) {
            // Close dropdowns when clicking outside
            if (!$(e.target).closest('.sale-filter-container').length) {
                $('.sale-filter-dropdown').removeClass('show');
            }
            if (!$(e.target).closest('.sale-show-row-container').length) {
                $('.sale-show-row-dropdown').removeClass('show');
            }
            if (!$(e.target).closest('.sale-export-container').length) {
                $('.sale-export-dropdown').removeClass('show');
            }
        });

    // Get column index mapping function
    function getSaleColumnIndex(columnName, table) {
        var columnMap = {
            'date': 1,
            'reference': 2,
            'biller': 3,
            'customer': 4,
            'warehouse': 5,
            'sale_status': 6,
            'payment_status': 7,
            'payment_method': 8,
            'delivery_status': 9,
            'line_notes': 10,
            'grand_total': 11,
            'returned_amount': 12,
            'paid_amount': 13,
            'due': 14
        };
        
        if (columnName === 'actions') {
            // Actions column is the last column (after custom fields)
            return table.columns().count() - 1;
        }
        
        return columnMap[columnName];
    }

    // Show Row Option Click Handler
    $(document).on('click', '.sale-show-row-option', function(e) {
        e.stopPropagation();
        var option = $(this);
        var column = option.data('column');
        var table = $('#sale-table').DataTable();
        
        if (!table) return;
        
        // Toggle unchecked class
        if (option.hasClass('unchecked')) {
            option.removeClass('unchecked');
        } else {
            option.addClass('unchecked');
        }
        
        // Handle "all" option
        if (column === 'all') {
            var showAll = !option.hasClass('unchecked');
            
            if (showAll) {
                // Show all columns (except checkbox and actions which are not-exported)
                $('.sale-show-row-option').removeClass('unchecked');
                // Show all columns except first (checkbox) and last (actions)
                var totalCols = table.columns().count();
                for (var i = 1; i < totalCols - 1; i++) {
                    table.column(i).visible(true);
                }
            } else {
                // Hide all columns
                $('.sale-show-row-option').addClass('unchecked');
                var totalCols = table.columns().count();
                for (var i = 1; i < totalCols - 1; i++) {
                    table.column(i).visible(false);
                }
            }
        } else {
            // Handle individual column
            var columnIndex = getSaleColumnIndex(column, table);
            
            if (columnIndex !== undefined && columnIndex >= 0) {
                var show = !option.hasClass('unchecked');
                table.column(columnIndex).visible(show);
            }
            
            // Update "all" option state based on actual column visibility
            var allVisible = true;
            $('.sale-show-row-option').not('[data-column="all"]').each(function() {
                var colName = $(this).data('column');
                var colIdx = getSaleColumnIndex(colName, table);
                if (colIdx >= 0 && !table.column(colIdx).visible()) {
                    allVisible = false;
                    return false;
                }
            });
            
            if (allVisible) {
                $('.sale-show-row-option[data-column="all"]').removeClass('unchecked');
            } else {
                $('.sale-show-row-option[data-column="all"]').addClass('unchecked');
            }
        }
    });

    // Sync show row options when DataTables column visibility changes (e.g., via colvis button)
    $(document).on('column-visibility.dt', '#sale-table', function(e, settings, column, state) {
        var table = $('#sale-table').DataTable();
        if (!table) return;
        
        // Find the corresponding show row option and update its state
        var columnMap = {
            1: 'date',
            2: 'reference',
            3: 'biller',
            4: 'customer',
            5: 'warehouse',
            6: 'sale_status',
            7: 'payment_status',
            8: 'payment_method',
            9: 'delivery_status',
            10: 'line_notes',
            11: 'grand_total',
            12: 'returned_amount',
            13: 'paid_amount',
            14: 'due'
        };
        
        var totalCols = table.columns().count();
        if (column === totalCols - 1) {
            // Actions column
            var option = $('.sale-show-row-option[data-column="actions"]');
            if (state) {
                option.removeClass('unchecked');
            } else {
                option.addClass('unchecked');
            }
        } else if (columnMap[column]) {
            var option = $('.sale-show-row-option[data-column="' + columnMap[column] + '"]');
            if (state) {
                option.removeClass('unchecked');
            } else {
                option.addClass('unchecked');
            }
        }
        
        // Update "all" option state
        var allVisible = true;
        $('.sale-show-row-option').not('[data-column="all"]').each(function() {
            if ($(this).hasClass('unchecked')) {
                allVisible = false;
                return false;
            }
        });
        
        if (allVisible) {
            $('.sale-show-row-option[data-column="all"]').removeClass('unchecked');
        } else {
            $('.sale-show-row-option[data-column="all"]').addClass('unchecked');
        }
    });

    // Export Option Click
    $(document)
        .off('click.saleExport', '.sale-export-option')
        .on('click.saleExport', '.sale-export-option', function(e) {
            e.preventDefault();
            e.stopPropagation();

            var exportType = $(this).data('export');
            var table;
            try {
                table = $('#sale-table').DataTable();
            } catch (err) {
                table = null;
            }

            if (!table) {
                $('.sale-export-dropdown').removeClass('show');
                return;
            }

            switch (exportType) {
                case 'pdf':
                    table.button('.buttons-pdf').trigger();
                    break;
                case 'xlsx':
                    table.button('.buttons-excel').trigger();
                    break;
                case 'csv':
                    table.button('.buttons-csv').trigger();
                    break;
                case 'print':
                    table.button('.buttons-print').trigger();
                    break;
            }

            $('.sale-export-dropdown').removeClass('show');
        });

    // Pagination Functionality
    function updateSalePagination(currentPage, totalPages, totalRows) {
        $('.sale-pagination-info').text('Page ' + currentPage + ' of ' + totalPages);
        $('.sale-pagination-prev').prop('disabled', currentPage === 1);
        $('.sale-pagination-next').prop('disabled', currentPage === totalPages || totalPages === 0);

        var middleContainer = $('.sale-pagination-middle');
        middleContainer.find('.sale-pagination-page, .sale-pagination-ellipsis').remove();

        var prevBtn = middleContainer.find('.sale-pagination-prev');
        var nextBtn = middleContainer.find('.sale-pagination-next');

        // Add page numbers
        var startPage = Math.max(1, currentPage - 2);
        var endPage = Math.min(totalPages, currentPage + 2);

        // Add ellipsis if needed
        if (startPage > 1) {
            prevBtn.after('<span class="sale-pagination-ellipsis">...</span>');
        }

        for (var i = startPage; i <= endPage; i++) {
            var pageBtn = $('<button class="sale-pagination-btn sale-pagination-page" type="button">' + i + '</button>');
            if (i === currentPage) {
                pageBtn.addClass('active');
            }
            nextBtn.before(pageBtn);
        }

        if (endPage < totalPages) {
            nextBtn.before('<span class="sale-pagination-ellipsis">...</span>');
        }
    }

    $(document).on('click', '.sale-pagination-page', function() {
        var page = parseInt($(this).text());
        $('#sale-table').DataTable().page(page - 1).draw(false);
    });

    $(document).on('click', '.sale-pagination-prev', function() {
        $('#sale-table').DataTable().page('previous').draw(false);
    });

    $(document).on('click', '.sale-pagination-next', function() {
        $('#sale-table').DataTable().page('next').draw(false);
    });

    // Rows Per Page Dropdown
    $(document).on('click', '.sale-pagination-rows', function(e) {
        e.stopPropagation();

        // Remove existing dropdown
        $('.sale-pagination-rows-dropdown').remove();

        var rowsText = $(this).find('.sale-pagination-rows-text').text().split(' ')[0];
        var currentRows = parseInt(rowsText);

        var dropdown = $('<div class="sale-pagination-rows-dropdown"></div>');
        var options = [10, 25, 50, 100];

        options.forEach(function(option) {
            var optionEl = $('<div class="sale-pagination-rows-option">' + option + '</div>');
            if (option === currentRows) {
                optionEl.addClass('active');
            }
            dropdown.append(optionEl);
        });

        var containerOffset = $('.sale-pagination-container').offset();
        dropdown.css({
            top: $(this).offset().top + $(this).outerHeight() + 4,
            right: containerOffset.left + $('.sale-pagination-container').outerWidth() - $(this).offset().left - $(this).outerWidth()
        });

        $('body').append(dropdown);

        // Handle option click
        dropdown.on('click', '.sale-pagination-rows-option', function(e) {
            e.stopPropagation();
            var newRows = parseInt($(this).text());
            $('#sale-table').DataTable().page.len(newRows).draw();
            $('.sale-pagination-rows-text').text(newRows + ' data per row');
            dropdown.remove();
        });

        // Close dropdown when clicking outside
        $(document).one('click', function() {
            dropdown.remove();
        });
    });

    // Search functionality
    $('.sale-nav-search-input').on('keyup', function() {
        $('#sale-table').DataTable().search($(this).val()).draw();
    });

    $('.sale-nav-search-input').on('keydown', function(e) {
        if (e.keyCode === 13) {
            e.preventDefault();
        }
    });

    // Handle window resize to repopulate mobile cards
    var resizeTimeout;
    $(window).on('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            var table = $('#sale-table').DataTable();
            if (window.innerWidth <= 767) {
                var data = table.rows({ page: 'current' }).data().toArray();
                populateSaleMobileCards(data);
                updateMobilePagination(table);
            }
        }, 250);
    });

    // Update Mobile Pagination
    function updateMobilePagination(table) {
        var info = table.page.info();
        var currentPage = info.page + 1;
        var totalPages = info.pages;
        
        $('.sale-mobile-pagination-info').text('Page ' + currentPage + ' of ' + totalPages);
        $('.sale-mobile-prev').prop('disabled', currentPage <= 1);
        $('.sale-mobile-next').prop('disabled', currentPage >= totalPages);
    }

    // Mobile Pagination Handlers
    $(document).on('click', '.sale-mobile-prev', function() {
        if (!$(this).prop('disabled')) {
            $('#sale-table').DataTable().page('previous').draw(false);
        }
    });

    $(document).on('click', '.sale-mobile-next', function() {
        if (!$(this).prop('disabled')) {
            $('#sale-table').DataTable().page('next').draw(false);
        }
    });

    $("ul#sale").siblings('a').attr('aria-expanded','true');
    $("ul#sale").addClass("show");
    $("ul#sale #sale-list-menu").addClass("active");

    @if(config('database.connections.saleprosaas_landlord'))
        if(localStorage.getItem("message")) {
            alert(localStorage.getItem("message"));
            localStorage.removeItem("message");
        }

        numberOfInvoice = <?php echo json_encode($numberOfInvoice)?>;
        $.ajax({
            type: 'GET',
            async: false,
            url: '{{route("package.fetchData", $general_setting->package_id)}}',
            success: function(data) {
                if(data['number_of_invoice'] > 0 && data['number_of_product'] <= numberOfInvoice) {
                    $("a.add-sale-btn").addClass('d-none');
                }
            }
        });
    @endif


    var columns = [{"data": "key"}, {"data": "date"}, {"data": "reference_no"}, {"data": "biller"}, {"data": "customer"}, {"data": "warehouse_name"}, {"data": "sale_status"}, {"data": "payment_status"},{"data": "payment_method"},{"data": "delivery_status"}, {"data": "line_notes"}, {"data": "grand_total"}, {"data": "returned_amount"}, {"data": "paid_amount"}, {"data": "due"}];
    var field_name = <?php echo json_encode($field_name) ?>;
    for(i = 0; i < field_name.length; i++) {
        columns.push({"data": field_name[i]});
    }
    columns.push({"data": "options"});

    @if($lims_pos_setting_data)
        var public_key = <?php echo json_encode($lims_pos_setting_data->stripe_public_key) ?>;
    @endif
    var all_permission = <?php echo json_encode($all_permission) ?>;
    @if($lims_reward_point_setting_data)
        var reward_point_setting = <?php echo json_encode($lims_reward_point_setting_data) ?>;
    @endif
    var sale_id = [];
    var user_verified = <?php echo json_encode(env('USER_VERIFIED')) ?>;
    var starting_date = <?php echo json_encode($starting_date); ?>;
    var ending_date = <?php echo json_encode($ending_date); ?>;
    var warehouse_id = <?php echo json_encode($warehouse_id); ?>;
    var sale_status = <?php echo json_encode($sale_status); ?>;
    var payment_status = <?php echo json_encode($payment_status); ?>;
    var sale_type = <?php echo json_encode($sale_type); ?>;
    var payment_method = <?php echo json_encode($payment_method); ?>;
    var balance = <?php echo json_encode($balance) ?>;
    var expired_date = <?php echo json_encode($expired_date) ?>;
    var current_date = <?php echo json_encode(date("Y-m-d")) ?>;
    var payment_date = [];
    var payment_reference = [];
    var paid_amount = [];
    var paying_method = [];
    var payment_id = [];
    var payment_note = [];
    var account = [];
    var deposit;
    var without_stock = <?php echo json_encode($general_setting->without_stock) ?>;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $("#warehouse_id").val(warehouse_id);
    $("#sale-status").val(sale_status);
    $("#payment-status").val(payment_status);
    $("#sale-type").val(sale_type);
    $("#payment-method").val(payment_method);

    // console.log(payment_method);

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

    $(".gift-card").hide();
    $(".card-element").hide();
    $("#cheque").hide();
    $('#view-payment').modal('hide');

    $('.selectpicker').selectpicker('refresh');

    function openSaleDetailsById(saleId) {
        if (!saleId) {
            return;
        }
        $('#sale-details-products-tbody').html(
            '<tr><td colspan="11" class="text-center">Loading products...</td></tr>'
        );
        $.ajax({
            url: 'sales/get-sale/' + saleId,
            type: 'GET',
            dataType: 'json'
        }).done(function(sale) {
            saleDetails(sale, saleId);
        }).fail(function() {
            alert('Unable to load sale details.');
        });
    }

    $(document).on("click", "tr.sale-link td:not(:first-child, :last-child)", function() {
        var rowData = $('#sale-table').DataTable().row($(this).closest('tr')).data();
        if (rowData && rowData.id) {
            openSaleDetailsById(rowData.id);
        }
    });

    $(document).on("click", ".view", function(){
        var rowData = $('#sale-table').DataTable().row($(this).closest('tr')).data();
        if (rowData && rowData.id) {
            openSaleDetailsById(rowData.id);
        }
    });

    $(document).on("click", ".create-packing-slip-btn", function (e) {
        e.preventDefault();
        id = $(this).data('id');
        $("#packing-slip-modal input[name=sale_id]").val(id);
        $.get('sales/get-sold-items/'+id, function (data) {
            if(data == 'All the items of this sale has already been packed') {
                alert(data);
                $("#packing-slip-modal").modal('hide');
            }
            else {
                $("table.product-list tbody").remove();
                var newBody = $("<tbody>");
                total_amount = 0.0;
                $.each(data, function(index){
                    if(index != 'amount') {
                        var newRow = $("<tr>");
                        var cols = '';
                        cols += '<td>' + data[index]['name'] + '</td>';
                        cols += '<td>' + data[index]['code'] + '</td>';
                        cols += '<td>' + data[index]['sold_qty'] + '</td>';
                        cols += '<td>' + data[index]['unit_price'] + '</td>';
                        cols += '<td class="total-price">' + data[index]['total_price'] + '</td>';
                        if( data[index]['type'] == 'standard' && without_stock == 'no' && (data[index]['qty'] > data[index]['stock']) ) {
                            cols += '<td>In stock: '+data[index]['stock']+'</td>';
                        }
                        else if( data[index]['type'] == 'combo' && without_stock == 'no' && !data[index]['combo_in_stock'] ) {
                            cols += '<td>'+data[index]['child_info']+'</td>';
                        }
                        else if(data[index]['is_packing']) {
                            cols += '<td><input type="checkbox" class="is-packing" name="is_packing[]" value="'+data[index]['product_id']+'" checked disabled /></td>';
                        }
                        else {
                            cols += '<td><input type="checkbox" class="is-packing" name="is_packing[]" value="'+data[index]['product_id']+'" checked style="pointer-events: none;" /></td>';

                            total_amount += parseFloat(data[index]['unit_price']);
                        }

                        newRow.append(cols);
                        newBody.append(newRow);
                        $("table.product-list").append(newBody);
                    }
                });
                $("#packing-slip-modal input[name=amount]").val(total_amount);
                $("#packing-slip-modal").modal();
            }
        });
    });

    // $(document).on("change", ".is-packing", function (e) {
    //     rowindex = $(this).closest('tr').index();
    //     var total_price = $('table.product-list tbody tr:nth-child(' + (rowindex + 1) + ') .total-price').text();
    //     var amount = $("#packing-slip-modal input[name=amount]").val();
    //     if($(this).is(":checked")) {
    //         $("#packing-slip-modal input[name=amount]").val(parseFloat(amount) + parseFloat(total_price));
    //     }
    //     else {
    //         $("#packing-slip-modal input[name=amount]").val(parseFloat(amount) - parseFloat(total_price));
    //     }
    // });

    $(document).on('submit', '.packing-slip-form', function(e) {
        $(".packing-slip-submit-btn").prop("disabled", true);
    });

    $(document).on('submit', '.packing-slip-submit-btn', function(e) {
        $("input[name='is_packing[]']").prop('checked', true);
    });

    // Store current sale ID for email sending
    var currentSaleIdForEmail = null;

    // Print button handler
    $(document).on("click", "#sale-details-print-btn", function() {
        var divContents = document.getElementById("sale-details").innerHTML;
        var a = window.open('');
        a.document.write('<html>');
        a.document.write('<body>');
        a.document.write('<style>body{line-height: 1.15;-webkit-text-size-adjust: 100%;}.sale-details-modal-footer{display:none}.sale-details-modal-close{display:none}.text-left{text-align:left}.text-center{text-align:center}.text-right{text-align:right}.row{width:100%;margin-right: -15px;margin-left: -15px;}.col-md-12{width:100%;display:block;padding: 5px 15px;}.col-md-6{width: 50%;float:left;padding: 5px 15px;}table{width:100%;margin-top:30px;}th{text-aligh:left}td{padding:10px}table,th,td{border: 1px solid black; border-collapse: collapse;}</style><style>@media print {.modal-dialog { max-width: 1000px;} }</style>');
        a.document.write(divContents);
        a.document.write('</body></html>');
        a.document.close();
        a.print();
        setTimeout(function(){a.close();},10);
    });

    // Legacy print button handler (for backward compatibility)
    $(document).on("click", "#print-btn", function() {
        $("#sale-details-print-btn").click();
    });

    $(document).on("click", "table.sale-list tbody .add-payment", function() {
        $("#cheque").hide();
        $(".gift-card").hide();
        $(".card-element").hide();
        $('select[name="paid_by_id"]').val(1);
        $('.selectpicker').selectpicker('refresh');
        rowindex = $(this).closest('tr').index();
        deposit = $('table.sale-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.deposit').val();
        var sale_id = $(this).data('id').toString();
        var balance = $('table.sale-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('td:nth-child(14)').text();
        balance = parseFloat(balance.replace(/,/g, ''));
        $('input[name="paying_amount"]').val(balance);
        $('#add-payment input[name="balance"]').val(balance);
        $('input[name="amount"]').val(balance);
        $('input[name="sale_id"]').val(sale_id);
    });

    $(document).on("click", "table.sale-list tbody .get-payment", function(event) {
        rowindex = $(this).closest('tr').index();
        deposit = $('table.sale-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.deposit').val();
        var id = $(this).data('id').toString();
        $.get('sales/getpayment/' + id, function(data) {
            $(".payment-list tbody").remove();
            var newBody = $("<tbody>");
            payment_date  = data[0];
            payment_reference = data[1];
            paid_amount = data[2];
            paying_method = data[3];
            payment_id = data[4];
            payment_note = data[5];
            cheque_no = data[6];
            gift_card_id = data[7];
            change = data[8];
            paying_amount = data[9];
            account_name = data[10];
            account_id = data[11];
            payment_receiver = data[12];

            $.each(payment_date, function(index) {
                var newRow = $("<tr>");
                var cols = '';

                cols += '<td>' + payment_date[index] + '</td>';
                cols += '<td>' + payment_reference[index] + '</td>';
                cols += '<td>' + account_name[index] + '</td>';
                cols += '<td>' + paid_amount[index] + '</td>';
                cols += '<td>' + paying_method[index] + '</td>';
                cols += '<td><div class="btn-group"><button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{__("db.action")}}<span class="caret"></span><span class="sr-only">Toggle Dropdown</span></button><ul class="dropdown-menu edit-options dropdown-menu-right dropdown-default" user="menu">';
                if(paying_method[index] != 'Paypal' && all_permission.indexOf("sale-payment-edit") != -1)
                    cols += '<li><button type="button" class="btn btn-link edit-btn" data-id="' + payment_id[index] +'" data-clicked=false data-toggle="modal" data-target="#edit-payment"><i class="dripicons-document-edit"></i> {{__("db.edit")}}</button></li> ';
                if(all_permission.indexOf("sale-payment-delete") != -1)
                    cols += '{{ Form::open(['route' => 'sale.delete-payment', 'method' => 'post'] ) }}<li><input type="hidden" name="id" value="' + payment_id[index] + '" /> <button type="submit" class="btn btn-link" onclick="return confirmPaymentDelete()"><i class="dripicons-trash"></i> {{__("db.delete")}}</button></li>{{ Form::close() }}';
                cols += '</ul></div></td>';
                newRow.append(cols);
                newBody.append(newRow);
                $("table.payment-list").append(newBody);
            });
            $('#view-payment').modal('show');
        });
    });

    $("table.payment-list").on("click", ".edit-btn", function(event) {
        $(".edit-btn").attr('data-clicked', true);
        $(".card-element").hide();
        $("#edit-cheque").hide();
        $('.gift-card').hide();
        $('#edit-payment select[name="edit_paid_by_id"]').prop('disabled', false);
        var id = $(this).data('id').toString();
        $.each(payment_id, function(index){
            if(payment_id[index] == parseFloat(id)){
                $('input[name="payment_id"]').val(payment_id[index]);
                $('#edit-payment select[name="account_id"]').val(account_id[index]);
                if(paying_method[index] == 'Cash')
                    $('select[name="edit_paid_by_id"]').val(1);
                else if(paying_method[index] == 'Gift Card'){
                    $('select[name="edit_paid_by_id"]').val(2);
                    $('#edit-payment select[name="gift_card_id"]').val(gift_card_id[index]);
                    $('.gift-card').show();
                    $('#edit-payment select[name="edit_paid_by_id"]').prop('disabled', true);
                }
                else if(paying_method[index] == 'Credit Card'){
                    $('select[name="edit_paid_by_id"]').val(3);
                    @if($lims_pos_setting_data && (strlen($lims_pos_setting_data->stripe_public_key)>0) && (strlen($lims_pos_setting_data->stripe_secret_key )>0))
                        $.getScript( "vendor/stripe/checkout.js" );
                        $(".card-element").show();
                    @endif
                    $('#edit-payment select[name="edit_paid_by_id"]').prop('disabled', true);
                }
                else if(paying_method[index] == 'Cheque'){
                    $('select[name="edit_paid_by_id"]').val(4);
                    $("#edit-cheque").show();
                    $('input[name="edit_cheque_no"]').val(cheque_no[index]);
                    $('input[name="edit_cheque_no"]').attr('required', true);
                }
                else if(paying_method[index] == 'Deposit')
                    $('select[name="edit_paid_by_id"]').val(6);
                else if(paying_method[index] == 'Points'){
                    $('select[name="edit_paid_by_id"]').val(7);
                }

                $('.selectpicker').selectpicker('refresh');
                $("#payment_reference").html(payment_reference[index]);
                $('input[name="edit_paying_amount"]').val(paying_amount[index]);
                $('#edit-payment .change').text(change[index]);
                $('input[name="edit_amount"]').val(paid_amount[index]);
                $('textarea[name="edit_payment_note"]').val(payment_note[index]);
                $('input[name="payment_receiver"]').val(payment_receiver[index]);
                return false;
            }
        });
        $('#view-payment').modal('hide');
    });

    $('select[name="paid_by_id"]').on("change", function() {
        var id = $(this).val();
        $('input[name="cheque_no"]').attr('required', false);
        $('#add-payment select[name="gift_card_id"]').attr('required', false);
        $(".payment-form").off("submit");
        if(id == 2){
            $(".gift-card").show();
            $(".card-element").hide();
            $("#cheque").hide();
            $('#add-payment select[name="gift_card_id"]').attr('required', true);
        }
        else if (id == 3) {
            @if($lims_pos_setting_data && (strlen($lims_pos_setting_data->stripe_public_key)>0) && (strlen($lims_pos_setting_data->stripe_secret_key )>0))
                $.getScript( "vendor/stripe/checkout.js" );
                $(".card-element").show();
            @endif
            $(".gift-card").hide();
            $("#cheque").hide();
        } else if (id == 4) {
            $("#cheque").show();
            $(".gift-card").hide();
            $(".card-element").hide();
            $('input[name="cheque_no"]').attr('required', true);
        } else if (id == 5) {
            $(".card-element").hide();
            $(".gift-card").hide();
            $("#cheque").hide();
        } else {
            $(".card-element").hide();
            $(".gift-card").hide();
            $("#cheque").hide();
            if(id == 6){
                // console.log('paid_by_id', deposit, $('#add-payment input[name="amount"]').val());
                if($('#add-payment input[name="amount"]').val() > parseFloat(deposit))
                    alert('Amount exceeds customer deposit! Customer deposit : ' + deposit);
            }
            else if(id==7) {
                pointCalculation($('#add-payment input[name="amount"]').val());
            }
        }
    });

    $('#add-payment select[name="gift_card_id"]').on("change", function() {
        var id = $(this).val();
        if(expired_date[id] < current_date)
            alert('This card is expired!');
        else if($('#add-payment input[name="amount"]').val() > balance[id]){
            alert('Amount exceeds card balance! Gift Card balance: '+ balance[id]);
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
        var id = $('#add-payment select[name="paid_by_id"]').val();
        var amount = $(this).val();
        if(id == 2){
            id = $('#add-payment select[name="gift_card_id"]').val();
            if(amount > balance[id])
                alert('Amount exceeds card balance! Gift Card balance: '+ balance[id]);
        }
        else if(id == 6){
            if(amount > parseFloat(deposit))
                alert('Amount exceeds customer deposit! Customer deposit : ' + deposit);
        }
        else if(id==7) {
            pointCalculation(amount);
        }
    });

    $('select[name="edit_paid_by_id"]').on("change", function() {
        var id = $(this).val();
        $('input[name="edit_cheque_no"]').attr('required', false);
        $('#edit-payment select[name="gift_card_id"]').attr('required', false);
        $(".payment-form").off("submit");
        if(id == 2){
            $(".card-element").hide();
            $("#edit-cheque").hide();
            $('.gift-card').show();
            $('#edit-payment select[name="gift_card_id"]').attr('required', true);
        }
        else if (id == 3) {
            $(".edit-btn").attr('data-clicked', true);
            @if($lims_pos_setting_data && (strlen($lims_pos_setting_data->stripe_public_key)>0) && (strlen($lims_pos_setting_data->stripe_secret_key )>0))
                $.getScript( "vendor/stripe/checkout.js" );
                $(".card-element").show();
            @endif
            $("#edit-cheque").hide();
            $('.gift-card').hide();
        } else if (id == 4) {
            $("#edit-cheque").show();
            $(".card-element").hide();
            $('.gift-card').hide();
            $('input[name="edit_cheque_no"]').attr('required', true);
        } else {
            $(".card-element").hide();
            $("#edit-cheque").hide();
            $('.gift-card').hide();
            if(id == 6) {
                if($('input[name="edit_amount"]').val() > parseFloat(deposit))
                    alert('Amount exceeds customer deposit! Customer deposit : ' + deposit);
            }
            else if(id==7) {
                pointCalculation($('input[name="edit_amount"]').val());
            }
        }
    });

    $('#edit-payment select[name="gift_card_id"]').on("change", function() {
        var id = $(this).val();
        if(expired_date[id] < current_date)
            alert('This card is expired!');
        else if($('#edit-payment input[name="edit_amount"]').val() > balance[id])
            alert('Amount exceeds card balance! Gift Card balance: '+ balance[id]);
    });

    $('input[name="edit_paying_amount"]').on("input", function() {
        $(".change").text(parseFloat( $(this).val() - $('input[name="edit_amount"]').val() ).toFixed({{$general_setting->decimal}}));
    });

    $('input[name="edit_amount"]').on("input", function() {
        if( $(this).val() > parseFloat($('input[name="edit_paying_amount"]').val()) ) {
            alert('Paying amount cannot be bigger than recieved amount');
            $(this).val('');
        }
        $(".change").text(parseFloat($('input[name="edit_paying_amount"]').val() - $(this).val()).toFixed({{$general_setting->decimal}}));
        var amount = $(this).val();
        var id = $('#edit-payment select[name="gift_card_id"]').val();
        if(amount > balance[id]){
            alert('Amount exceeds card balance! Gift Card balance: '+ balance[id]);
        }
        var id = $('#edit-payment select[name="edit_paid_by_id"]').val();
        if(id == 6){
            if(amount > parseFloat(deposit))
                alert('Amount exceeds customer deposit! Customer deposit : ' + deposit);
        }
        else if(id==7) {
            pointCalculation(amount);
        }
    });

    $(document).on("click", "table.sale-list tbody .add-delivery", function(event) {
        var id = $(this).data('id').toString();
        $.get('delivery/create/'+id, function(data) {
            $('#dr').text(data[0]);
            $('#sr').text(data[1]);

            $('select[name="status"]').val(data[2]);
            $('.selectpicker').selectpicker('refresh');
            $('input[name="delivered_by"]').val(data[3]);
            $('input[name="recieved_by"]').val(data[4]);
            $('#customer').text(data[5]);
            $('textarea[name="address"]').val(data[6]);
            $('textarea[name="note"]').val(data[7]);
            $('select[name="courier_id"]').val(data[8]);
            $('.selectpicker').selectpicker('refresh');
            $('input[name="reference_no"]').val(data[0]);
            $('input[name="sale_id"]').val(id);
            $('#add-delivery').modal('show');
        });
    });

    function pointCalculation(amount) {
        availablePoints = $('table.sale-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.points').val();
        required_point = Math.ceil(amount / reward_point_setting['per_point_amount']);
        if(required_point > availablePoints) {
          alert('Customer does not have sufficient points. Available points: '+availablePoints+'. Required points: '+required_point);
        }
    }

    $('#sale-table').DataTable( {
        "processing": true,
        "serverSide": true,
        "ajax":{
            url:"sales/sale-data",
            data:{
                all_permission: all_permission,
                starting_date: starting_date,
                ending_date: ending_date,
                warehouse_id: warehouse_id,
                sale_status: sale_status,
                sale_type: sale_type,
                payment_status: payment_status,
                payment_method: payment_method,
            },
            dataType: "json",
            type:"post"
            // dataSrc: function(json) {
            //     console.log(json);
            // }
        },
        /*rowId: function(data) {
              return 'row_'+data['id'];
        },*/
        "createdRow": function( row, data, dataIndex ) {
            $(row).addClass('sale-link');
            $(row).attr('data-sale-id', data['id']);
        },
        "columns": columns,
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
        "footerCallback": function(row, data, start, end, display) {
            var api = this.api();
    
            // Calculate the total amounts grouped by payment methods
            var paymentTotals = {};
    
            data.forEach(function(row) {
                var payments = row['payment_method']; // Adjust this column key based on your data structure
                if (payments) {
                    payments.split(', ').forEach(function(payment) {
                        var match = payment.match(/(.+)\(([\d.,]+)\)/); // Extract payment method and amount
                        if (match) {
                            var method = match[1];
                            var amount = parseFloat(match[2].replace(/,/g, '')) || 0;
    
                            paymentTotals[method] = (paymentTotals[method] || 0) + amount;
                        }
                    });
                }
            });
    
            // Generate footer content
            var footerContent = '';
            Object.keys(paymentTotals).forEach(function(method) {
                footerContent += `<div>${method}: ${paymentTotals[method].toFixed(2)}</div>`;
            });
    
            // Add the content to the footer (adjust column index as needed)
            $(api.column(8).footer()).html(footerContent);
        },
        'columnDefs': [
            {
                "orderable": false,
                'targets': [0, 3, 4, 5, 6, 7, 10, 11, 12, 13, 14]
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
                        sale_id.length = 0;
                        $(':checkbox:checked').each(function(i){
                            if(i){
                                var rowData = $('#sale-table').DataTable().row($(this).closest('tr')).data();
                                if(rowData && rowData.id)
                                    sale_id[i-1] = rowData.id;
                            }
                        });
                        if(sale_id.length && confirm("Are you sure want to delete?")) {
                            $.ajax({
                                type:'POST',
                                url:'sales/deletebyselection',
                                data:{
                                    saleIdArray: sale_id
                                },
                                success:function(data){
                                    alert(data);
                                    //dt.rows({ page: 'current', selected: true }).deselect();
                                    dt.rows({ page: 'current', selected: true }).remove().draw(false);
                                }
                            });
                        }
                        else if(!sale_id.length)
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
            // Update custom pagination
            var info = api.page.info();
            updateSalePagination(info.page + 1, info.pages, info.recordsTotal);
            
            // Populate mobile cards and update mobile pagination
            if (window.innerWidth <= 767) {
                var data = api.rows({ page: 'current' }).data().toArray();
                populateSaleMobileCards(data);
                updateMobilePagination(api);
            }
        },
        initComplete: function() {
            // Initialize select pickers for filter dropdown (warehouse already initialized above)
            $('#sale-status').selectpicker();
            $('#payment-status').selectpicker();
            $('#payment-method').selectpicker();
            if ($('#sale-type').length) {
                $('#sale-type').selectpicker();
            }

            // Set initial values
            $('#sale-filter-warehouse-id').val(warehouse_id);
            $('#sale-status').val(sale_status);
            $('#payment-status').val(payment_status);
            $('#payment-method').val(payment_method);
            if ($('#sale-type').length) {
                $('#sale-type').val(sale_type);
            }

            // Refresh all select pickers
            $('.selectpicker').selectpicker('refresh');

            // Initialize show row options and sync with DataTables column visibility
            var table = $('#sale-table').DataTable();
            
            // All columns are visible by default, so remove unchecked from all
            $('.sale-show-row-option').removeClass('unchecked');
            
            // Sync the state with actual DataTables column visibility
            $('.sale-show-row-option').not('[data-column="all"]').each(function() {
                var colName = $(this).data('column');
                var colIdx = getSaleColumnIndex(colName, table);
                if (colIdx >= 0) {
                    if (!table.column(colIdx).visible()) {
                        $(this).addClass('unchecked');
                    }
                }
            });
            
            // Update "all" option based on individual column states
            var allVisible = true;
            $('.sale-show-row-option').not('[data-column="all"]').each(function() {
                if ($(this).hasClass('unchecked')) {
                    allVisible = false;
                    return false;
                }
            });
            
            if (!allVisible) {
                $('.sale-show-row-option[data-column="all"]').addClass('unchecked');
            }
        }
    } );

    function datatable_sum(dt_selector, is_calling_first) {
        if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
            var rows = dt_selector.rows( '.selected' ).indexes();

            $( dt_selector.column( 11 ).footer() ).html(dt_selector.cells( rows, 11, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 12 ).footer() ).html(dt_selector.cells( rows, 12, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 13 ).footer() ).html(dt_selector.cells( rows, 13, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 14 ).footer() ).html(dt_selector.cells( rows, 14, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
        else {
            var rows = dt_selector.rows().indexes();
            $( dt_selector.column( 11).footer() ).html(dt_selector.cells( rows, 11, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 12 ).footer() ).html(dt_selector.cells( rows, 12, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 13 ).footer() ).html(dt_selector.cells( rows, 13, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 14 ).footer() ).html(dt_selector.cells( rows, 14, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

    function asProductLineArray(value) {
        if (value == null) {
            return [];
        }
        if (Array.isArray(value)) {
            return value;
        }
        if (typeof value === 'object') {
            return Object.keys(value).sort(function(a, b) {
                return Number(a) - Number(b);
            }).map(function(key) {
                return value[key];
            });
        }
        return [];
    }

    function productLineCount(data) {
        return asProductLineArray(data && data[0]).length;
    }

    function normalizeProductSalePayload(data) {
        if (!data || typeof data !== 'object') {
            return null;
        }
        return data;
    }

    function loadSaleProductLines(saleId, sale, productLines) {
        var $tbody = $('#sale-details-products-tbody');
        var payload = normalizeProductSalePayload(productLines);

        if (payload && productLineCount(payload)) {
            renderSaleProductsIntoTable(payload, sale);
            return;
        }

        $.ajax({
            url: 'sales/product_sale/' + saleId,
            type: 'GET',
            dataType: 'json'
        }).done(function(data) {
            renderSaleProductsIntoTable(normalizeProductSalePayload(data) || data, sale);
        }).fail(function() {
            $tbody.html(
                '<tr><td colspan="11" class="text-center">Unable to load products for this sale.</td></tr>'
            );
        });
    }

    function getSaleField(sale, index) {
        if (!sale) {
            return '';
        }
        if (sale[index] !== undefined && sale[index] !== null) {
            return sale[index];
        }
        if (sale[String(index)] !== undefined && sale[String(index)] !== null) {
            return sale[String(index)];
        }
        return '';
    }

    function renderSaleProductsIntoTable(productData, sale) {
        var $tbody = $('#sale-details-products-tbody');
        var decimalPlaces = {{ (int) $general_setting->decimal }};

        if (!productLineCount(productData)) {
            $tbody.html('<tr><td colspan="11" class="text-center">No products in this sale.</td></tr>');
            return;
        }

        var name_code = asProductLineArray(productData[0]);
        var qty = asProductLineArray(productData[1]);
        var unit_code = asProductLineArray(productData[2]);
        var tax = asProductLineArray(productData[3]);
        var tax_rate = asProductLineArray(productData[4]);
        var discount = asProductLineArray(productData[5]);
        var subtotal = asProductLineArray(productData[6]);
        var batch_no = asProductLineArray(productData[7]);
        var return_qty = asProductLineArray(productData[8]);
        var is_delivered = asProductLineArray(productData[9]);
        var toppings = asProductLineArray(productData[10]);
        var line_notes = asProductLineArray(productData[11]);
        var rowsHtml = '';
        var total_qty = 0;

        for (var index = 0; index < name_code.length; index++) {
            var productLabel = name_code[index] || '';
            if (line_notes[index]) {
                productLabel += '<br><span class="text-muted"><strong>{{ __("db.Note") }}:</strong> ' + $('<div>').text(line_notes[index]).html() + '</span>';
            }
            if (toppings[index]) {
                try {
                    var toppingData = JSON.parse(toppings[index]);
                    var toppingNames = toppingData.map(function(topping) { return topping.name; }).join(', ');
                    productLabel += ' (' + toppingNames + ')';
                } catch (error) {}
            }

            var lineQty = parseFloat(qty[index]) || 0;
            var lineSubtotal = parseFloat(subtotal[index]) || 0;
            var unitPrice = lineQty > 0
                ? (lineSubtotal / lineQty).toFixed(decimalPlaces)
                : lineSubtotal.toFixed(decimalPlaces);

            var noteCell = line_notes[index]
                ? $('<div>').text(line_notes[index]).html()
                : '—';

            rowsHtml += '<tr>';
            rowsHtml += '<td><strong>' + (index + 1) + '</strong></td>';
            rowsHtml += '<td>' + productLabel + '</td>';
            rowsHtml += '<td>' + noteCell + '</td>';
            rowsHtml += '<td>' + (batch_no[index] || 'N/A') + '</td>';
            rowsHtml += '<td>' + qty[index] + ' ' + (unit_code[index] || '') + '</td>';
            rowsHtml += '<td>' + (return_qty[index] != null ? return_qty[index] : 0) + '</td>';
            rowsHtml += '<td>' + unitPrice + '</td>';
            rowsHtml += '<td>' + (tax[index] || 0) + ' (' + (tax_rate[index] || 0) + '%)</td>';
            rowsHtml += '<td>' + (discount[index] || 0) + '</td>';
            rowsHtml += '<td>' + lineSubtotal.toFixed(decimalPlaces) + '</td>';
            rowsHtml += '<td>' + (is_delivered[index] || '') + '</td>';
            rowsHtml += '</tr>';

            total_qty += lineQty;
        }

        rowsHtml += '<tr><td colspan="4"><strong>{{__("db.Total")}}:</strong></td>';
        rowsHtml += '<td>' + total_qty + '</td><td colspan="2"></td>';
        rowsHtml += '<td>' + getSaleField(sale, 14) + '</td>';
        rowsHtml += '<td>' + getSaleField(sale, 15) + '</td>';
        rowsHtml += '<td>' + getSaleField(sale, 16) + '</td><td></td></tr>';

        rowsHtml += '<tr><td colspan="10"><strong>{{__("db.Order Tax")}}:</strong></td>';
        rowsHtml += '<td>' + getSaleField(sale, 17) + ' (' + getSaleField(sale, 18) + '%)</td></tr>';

        rowsHtml += '<tr><td colspan="10"><strong>{{__("db.Order Discount")}}:</strong></td>';
        rowsHtml += '<td>' + getSaleField(sale, 19) + '</td></tr>';

        if (getSaleField(sale, 28)) {
            rowsHtml += '<tr><td colspan="10"><strong>{{__("db.Coupon Discount")}} [' + getSaleField(sale, 28) + ']:</strong></td>';
            rowsHtml += '<td>' + getSaleField(sale, 29) + '</td></tr>';
        }

        rowsHtml += '<tr><td colspan="10"><strong>{{__("db.Shipping Cost")}}:</strong></td>';
        rowsHtml += '<td>' + getSaleField(sale, 20) + '</td></tr>';

        rowsHtml += '<tr><td colspan="10"><strong>{{__("db.grand total")}}:</strong></td>';
        rowsHtml += '<td>' + getSaleField(sale, 21) + '</td></tr>';

        rowsHtml += '<tr><td colspan="10"><strong>{{__("db.Paid Amount")}}:</strong></td>';
        rowsHtml += '<td>' + getSaleField(sale, 22) + '</td></tr>';

        var grandTotal = parseFloat(getSaleField(sale, 21)) || 0;
        var paidAmount = parseFloat(getSaleField(sale, 22)) || 0;
        rowsHtml += '<tr><td colspan="10"><strong>{{__("db.Due")}}:</strong></td>';
        rowsHtml += '<td>' + (grandTotal - paidAmount).toFixed(decimalPlaces) + '</td></tr>';

        $tbody.html(rowsHtml);
    }

    function saleDetails(sale, saleId){
        saleId = saleId || sale.id || getSaleField(sale, 13);
        if (typeof saleId === 'string') {
            saleId = saleId.replace(/"/g, '').trim();
        }
        currentSaleIdForEmail = saleId;
        
        var htmltext = '<div class="sale-details-info-grid">';
        htmltext += '<div class="sale-details-info-item"><strong>{{__("db.date")}}:</strong> <span>'+getSaleField(sale, 0)+'</span></div>';
        htmltext += '<div class="sale-details-info-item"><strong>{{__("db.reference")}}:</strong> <span>'+getSaleField(sale, 1)+'</span></div>';
        htmltext += '<div class="sale-details-info-item"><strong>{{__("db.Warehouse")}}:</strong> <span>'+getSaleField(sale, 27)+'</span></div>';
        htmltext += '<div class="sale-details-info-item"><strong>{{__("db.Sale Status")}}:</strong> <span>'+getSaleField(sale, 2)+'</span></div>';
        htmltext += '<div class="sale-details-info-item"><strong>{{__("db.Currency")}}:</strong> <span>'+getSaleField(sale, 31)+'</span></div>';

        if(getSaleField(sale, 32))
            htmltext += '<div class="sale-details-info-item"><strong>{{__("db.Exchange Rate")}}:</strong> <span>'+getSaleField(sale, 32)+'</span></div>';
        else
            htmltext += '<div class="sale-details-info-item"><strong>{{__("db.Exchange Rate")}}:</strong> <span>N/A</span></div>';
        if(getSaleField(sale, 33))
            htmltext += '<div class="sale-details-info-item"><strong>{{__("db.Table")}}:</strong> <span>'+getSaleField(sale, 33)+'</span></div>';
        if(getSaleField(sale, 30))
            htmltext += '<div class="sale-details-info-item"><strong>{{__("db.Attach Document")}}:</strong> <span><a href="documents/sale/'+getSaleField(sale, 30)+'" target="_blank">Download</a></span></div>';
        
        htmltext += '</div>';
        htmltext += '<div class="sale-details-addresses">';
        htmltext += '<div class="sale-details-address-block"><strong>{{__("db.From")}}:</strong><br>'+getSaleField(sale, 3)+'<br>'+getSaleField(sale, 4)+'<br>'+getSaleField(sale, 5)+'<br>'+getSaleField(sale, 6)+'<br>'+getSaleField(sale, 7)+'<br>'+getSaleField(sale, 8)+'</div>';
        htmltext += '<div class="sale-details-address-block"><strong>{{__("db.To")}}:</strong><br>'+getSaleField(sale, 9)+'<br>'+getSaleField(sale, 10)+'<br>'+getSaleField(sale, 11)+'<br>'+getSaleField(sale, 12)+'</div>';
        htmltext += '</div>';

        loadSaleProductLines(saleId, sale, sale.product_lines || null);

        var htmlfooter = '<div class="sale-details-footer-info"><p><strong>{{__("db.Sale Note")}}:</strong> '+getSaleField(sale, 23)+'</p><p><strong>{{__("db.Staff Note")}}:</strong> '+getSaleField(sale, 24)+'</p><p><strong>{{__("db.Created By")}}:</strong> '+getSaleField(sale, 25)+'<br>'+getSaleField(sale, 26)+'</p></div>';
        $('#sale-content').html(htmltext);
        $('#sale-footer').html(htmlfooter);
        
        // Show modal with new structure
        $('#sale-details').addClass('show');
        $('body').addClass('modal-open');
    }

    // Close Sale Details Modal
    $(document).on('click', '#sale-details .sale-details-modal-close', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $('#sale-details').removeClass('show');
        $('body').removeClass('modal-open');
    });

    $(document).on('click', '.sale-details-modal-backdrop', function(e) {
        if($(e.target).hasClass('sale-details-modal-backdrop')) {
            $('#sale-details').removeClass('show');
            $('body').removeClass('modal-open');
        }
    });

    // Send Email Button Handler
    $(document).on('click', '#sale-details-send-email-btn', function() {
        if(!currentSaleIdForEmail) {
            alert('Sale ID not available');
            return;
        }
        
        // Reset email input
        $('#sale-details-email-input').val('');
        
        // Show email modal
        $('#sale-details-email-modal').addClass('show');
        $('body').addClass('modal-open');
    });

    // Close Email Modal
    $(document).on('click', '#sale-details-email-modal .sale-details-email-modal-close, #sale-details-email-cancel', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $('#sale-details-email-modal').removeClass('show');
        $('body').removeClass('modal-open');
    });

    $(document).on('click', '.sale-details-email-modal-backdrop', function(e) {
        if($(e.target).hasClass('sale-details-email-modal-backdrop')) {
            $('#sale-details-email-modal').removeClass('show');
            $('body').removeClass('modal-open');
        }
    });

    // Send Email from Email Modal
    $(document).on('click', '#sale-details-email-send', function() {
        if(!currentSaleIdForEmail) {
            alert('Sale ID not available');
            return;
        }
        
        var email = $('#sale-details-email-input').val().trim();
        
        // Disable button
        $(this).prop('disabled', true).html('<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 2L7.33333 8.66667M14 2L10 14L7.33333 8.66667M14 2L2 6L7.33333 8.66667" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg> Sending...');
        
        // Send email via AJAX (email is optional - backend will use customer email if not provided)
        $.ajax({
            type: 'POST',
            url: '{{route("sale.sendmail")}}',
            data: {
                sale_id: currentSaleIdForEmail,
                email: email || '', // Send empty string if no email provided
                subscription: 0,
                _token: '{{csrf_token()}}'
            },
            success: function(response) {
                var successMessage = 'Invoice sent successfully';
                if(email) {
                    successMessage += ' to ' + email;
                } else {
                    successMessage += ' to customer email';
                }
                
                alert(successMessage);
                
                // Close email modal
                $('#sale-details-email-modal').removeClass('show');
                $('body').removeClass('modal-open');
                
                // Show success banner
                $('#sale-ajax-alert')
                    .removeClass('alert-danger')
                    .addClass('alert-success')
                    .text('Invoice sent successfully')
                    .show();
                
                setTimeout(function() {
                    $('#sale-ajax-alert').fadeOut();
                }, 5000);
            },
            error: function(xhr) {
                var errorMessage = 'Failed to send invoice email. Please try again.';
                if(xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if(xhr.responseJSON && xhr.responseJSON.error) {
                    errorMessage = xhr.responseJSON.error;
                }
                alert(errorMessage);
            },
            complete: function() {
                $('#sale-details-email-send').prop('disabled', false).html('<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 2L7.33333 8.66667M14 2L10 14L7.33333 8.66667M14 2L2 6L7.33333 8.66667" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg> Send Email');
            }
        });
    });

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

    if(all_permission.indexOf("sales-delete") == -1)
        $('.buttons-delete').addClass('d-none');

        function confirmDelete() {
            if (confirm("Are you sure want to delete?")) {
                return true;
            }
            return false;
        }

    function confirmPaymentDelete() {
        if (confirm("Are you sure want to delete? If you delete this money will be refunded.")) {
            return true;
        }
        return false;
    }

    $(document).ready(function() {
        $(document).on('click', '.send-sms', function(){
            $("#send-sms input[name='customer_id']").val($(this).data('customer_id'));
            $("#send-sms input[name='reference_no']").val($(this).data('reference_no'));
            $("#send-sms input[name='sale_status']").val($(this).data('sale_status'));
            $("#send-sms input[name='payment_status']").val($(this).data('payment_status'));
        });
    });

    // ===== ADD SALE MODAL FUNCTIONALITY =====
    
    // Modal state variables
    var modalCurrentStep = 1;
    var modalTotalSteps = 3;
    var modalSaleProducts = [];
    var modalSaleProductPrices = [];
    var modalSaleProductCosts = [];
    var modalSaleDiscounts = [];
    var modalTaxRates = [];
    var modalTaxNames = [];
    var modalTaxMethods = [];
    var modalUnitNames = [];
    var modalUnitOperators = [];
    var modalUnitOperationValues = [];
    
    // Product arrays for search (populated when warehouse changes)
    var modal_product_code = [];
    var modal_product_name = [];
    var modal_product_qty = [];
    var modal_product_type = [];
    var modal_product_id = [];
    var modal_product_list = [];
    var modal_qty_list = [];
    var modal_product_warehouse_price = [];
    var modal_batch_no = [];
    var modal_product_batch_id = [];
    var modal_is_embeded = [];
    var modal_imei_number = [];
    var modal_lims_product_array = [];
    var modal_currency = <?php echo json_encode($currency ?? null); ?>;
    var modal_customer_group_rate = 0;

    // Function to close Add Sale modal reliably
    function closeAddSaleModal() {
        try {
            $('#add-sale-modal').modal('hide');
        } catch(e) {}
        
        $('#add-sale-modal').removeClass('show');
        $('body').removeClass('modal-open');
        $('.modal-backdrop').remove();
        $('#add-sale-modal').css('display', '');
        
        $('#add-sale-modal .bootstrap-select').each(function() {
            try {
                $(this).selectpicker('toggle');
                $(this).selectpicker('toggle');
            } catch(e) {}
        });
        
        setTimeout(function() {
            showSaleStep(1);
            $('#add-sale-form')[0].reset();
            $('#modal-sale-order-body').empty();
            modalSaleProducts = [];
            modalSaleProductPrices = [];
            modalSaleProductCosts = [];
            modalSaleDiscounts = [];
            modalTaxRates = [];
            modalTaxNames = [];
            modalTaxMethods = [];
            modalUnitNames = [];
            modalUnitOperators = [];
            modalUnitOperationValues = [];
            calculateSaleModalTotals();
        }, 100);
    }

    // Add Sale Modal Handlers
    $(document).on('click', '.sale-add-btn.add-sale-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $('#add-sale-modal').addClass('show');
        $('body').addClass('modal-open');
        $('.modal-backdrop').remove();
    });

    // Close modal when clicking close button
    $(document).on('click', '#add-sale-modal .add-sale-modal-close', function(e) {
        e.preventDefault();
        e.stopPropagation();
        closeAddSaleModal();
    });

    // Initialize selectpickers in modal
    $('#add-sale-modal').on('shown.bs.modal', function() {
        $('#add-sale-modal .selectpicker').selectpicker({
            liveSearch: true,
            style: 'btn-default',
            width: '100%'
        });
        $('.add-sale-steps-banner').scrollLeft(0);
        modalCurrentStep = 1;
        showSaleStep(1);
        
        // Load products if warehouse is already selected
        var warehouseId = $('#add-sale-form select[name="warehouse_id"]').val();
        if(warehouseId) {
            $('#add-sale-form select[name="warehouse_id"]').trigger('change');
        }
    });

    // Reset modal on close
    $('#add-sale-modal').on('hidden.bs.modal', function() {
        $('#add-sale-form')[0].reset();
        $('#modal-sale-order-body').empty();
        modalSaleProducts = [];
        modalSaleProductPrices = [];
        modalSaleProductCosts = [];
        modalSaleDiscounts = [];
        modalTaxRates = [];
        modalTaxNames = [];
        modalTaxMethods = [];
        modalUnitNames = [];
        modalUnitOperators = [];
        modalUnitOperationValues = [];
        modalCurrentStep = 1;
        showSaleStep(1);
        calculateSaleModalTotals();
    });

    // Step Navigation
    function showSaleStep(step) {
        $('.add-sale-step-content').hide();
        var $currentStep = $('#sale-step-' + step);
        $currentStep.show();
        $currentStep.scrollTop(0);

        $('.add-sale-step-item').removeClass('active finished');
        for (var i = 0; i < step - 1; i++) {
            $('.add-sale-step-item').eq(i).addClass('finished');
        }
        var $activeStepItem = $('.add-sale-step-item').eq(step - 1);
        $activeStepItem.addClass('active');

        setTimeout(function() {
            var $stepsBanner = $('.add-sale-steps-banner');
            if (step === 1) {
                $stepsBanner.animate({ scrollLeft: 0 }, 300);
            } else {
                var bannerWidth = $stepsBanner.width();
                var stepItemWidth = $activeStepItem.outerWidth(true);
                var gap = 32;
                var cumulativeWidth = 0;
                for (var i = 0; i < step - 1; i++) {
                    cumulativeWidth += $('.add-sale-step-item').eq(i).outerWidth(true);
                    cumulativeWidth += gap;
                }
                var stepCenterPosition = cumulativeWidth + (stepItemWidth / 2);
                var scrollPosition = stepCenterPosition - (bannerWidth / 2);
                scrollPosition = Math.max(0, scrollPosition);
                $stepsBanner.animate({ scrollLeft: scrollPosition }, 300);
            }
        }, 50);

        if (step === 1) {
            $('#add-sale-back-btn').hide();
        } else {
            $('#add-sale-back-btn').show();
        }

        if (step === modalTotalSteps) {
            $('#add-sale-continue-btn').text('Submit Sale');
        } else {
            $('#add-sale-continue-btn').text('Continue');
        }
        modalCurrentStep = step;
        setTimeout(function() {
            $('#sale-step-' + step + ' .selectpicker').selectpicker('refresh');
        }, 100);
    }

    $('#add-sale-continue-btn').on('click', function() {
        if (modalCurrentStep < modalTotalSteps) {
            // Validate current step
            if(modalCurrentStep === 1) {
                var warehouseId = $('#add-sale-form select[name="warehouse_id"]').val();
                var billerId = $('#add-sale-form select[name="biller_id"]').val();
                var customerId = $('#add-sale-form select[name="customer_id"]').val();
                
                if(!warehouseId) {
                    alert('Please select a warehouse');
                    return;
                }
                if(!billerId) {
                    alert('Please select a biller');
                    return;
                }
                if(!customerId) {
                    alert('Please select a customer');
                    return;
                }
            } else if(modalCurrentStep === 2) {
                var warehouseId = $('#add-sale-form select[name="warehouse_id"]').val();
                if(!warehouseId) {
                    alert('Please select a warehouse first');
                    showSaleStep(1);
                    return;
                }
                // Ensure products are loaded when entering step 2
                if(modal_lims_product_array.length === 0) {
                    $('#add-sale-form select[name="warehouse_id"]').trigger('change');
                }
            } else if(modalCurrentStep === 3) {
                // Validate step 2 before moving to step 3
                if($('#modal-sale-order-body tr').length === 0) {
                    alert('Please add at least one product');
                    showSaleStep(2);
                    return;
                }
            }
            
            showSaleStep(modalCurrentStep + 1);
        } else {
            submitSaleForm();
        }
    });

    $('#add-sale-back-btn').on('click', function() {
        if (modalCurrentStep > 1) {
            showSaleStep(modalCurrentStep - 1);
        }
    });

    // Currency change handler
    $('#modal-sale-currency-id').on('change', function() {
        var rate = $(this).find(':selected').data('rate');
        $('#modal-sale-exchange-rate').val(rate);
        if(modal_currency) {
            modal_currency.exchange_rate = rate;
        }
    });

    // Load products when warehouse changes
    $('#add-sale-form select[name="warehouse_id"]').on('change', function() {
        var warehouseId = $(this).val();
        if(warehouseId) {
            $.get('{{route("sale.getproduct", ":id")}}'.replace(':id', warehouseId), function(data) {
                modal_lims_product_array = [];
                modal_product_code = data[0];
                modal_product_name = data[1];
                modal_product_qty = data[2];
                modal_product_type = data[3];
                modal_product_id = data[4];
                modal_product_list = data[5];
                modal_qty_list = data[6];
                modal_product_warehouse_price = data[7];
                modal_batch_no = data[8];
                modal_product_batch_id = data[9];
                modal_is_embeded = data[11];
                modal_imei_number = data[12] || [];
                
                // Format: product_code|product_name|imei_number|is_embedded (matching create_sale.blade.php)
                $.each(modal_product_code, function(index) {
                    var imei = modal_imei_number[index] || 'null';
                    var embedded = modal_is_embeded[index] || 0;
                    modal_lims_product_array.push(modal_product_code[index] + '|' + modal_product_name[index] + '|' + imei + '|' + embedded);
                });
            });
        }
    });

    // Get customer group rate when customer changes
    $('#add-sale-form select[name="customer_id"]').on('change', function() {
        var customerId = $(this).val();
        if(customerId) {
            $.get('{{route("sale.getcustomergroup", ":id")}}'.replace(':id', customerId), function(data) {
                modal_customer_group_rate = (data / 100);
            });
        }
    });

    // Initialize product autocomplete
    var modal_productcodeSearch = $('#modal-sale-product-search');
    
    // Initialize autocomplete (will be populated when warehouse is selected)
    modal_productcodeSearch.autocomplete({
        source: function(request, response) {
            if(modal_lims_product_array.length === 0) {
                response([{
                    label: 'No products found',
                    value: 'NO_PRODUCTS'
                }]);
                return;
            }
            var matcher = new RegExp(".?" + $.ui.autocomplete.escapeRegex(request.term), "i");
            var filtered = $.grep(modal_lims_product_array, function(item) {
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
                modalProductSearch(data);
            }
            else if(ui.content.length == 0 && $('#modal-sale-product-search').val().length == 13) {
                // Direct barcode scan - format: barcode|barcode|null|0 to match expected format
                var barcode = $('#modal-sale-product-search').val();
                modalProductSearch(barcode + '|' + barcode + '|null|0');
            }
        },
        select: function(event, ui) {
            // Prevent selection of "No products found" message
            if(ui.item.value === 'NO_PRODUCTS') {
                event.preventDefault();
                return false;
            }
            var data = ui.item.value;
            modalProductSearch(data);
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
    modal_productcodeSearch.on('focus', function() {
        var warehouseId = $('#add-sale-form select[name="warehouse_id"]').val();
        if(!warehouseId) {
            alert('Please select a warehouse first');
            $(this).blur();
            return false;
        }
        if(modal_lims_product_array.length === 0) {
            // Products might still be loading
            var warehouseId = $('#add-sale-form select[name="warehouse_id"]').val();
            if(warehouseId) {
                $('#add-sale-form select[name="warehouse_id"]').trigger('change');
            }
        }
    });

    // Product search function
    // Expected data format: product_code|product_name|imei_number|is_embedded (from autocomplete)
    // Or: barcode|1 (from barcode scanning)
    function modalProductSearch(data) {
        var product_info = data.split("|");
        // Format: [product_code, product_name, imei_number, is_embedded]
        var item_code = product_info[0];
        
        var pre_qty = 0;
        var rowindex = -1;
        
        // Check if product already exists in order
        $('#modal-sale-order-body tr').each(function(i) {
            var productCode = $(this).find('input[name="product_code[]"]').val();
            if (productCode == item_code) {
                rowindex = i;
                pre_qty = parseFloat($(this).find('.sale-qty').val()) || 0;
            }
        });
        
        // Build search data string in the expected format: product_code|product_name|imei_number|is_embedded?customer_id?qty
        // Data is already in correct format from autocomplete, just append customer and qty
        var customerId = $('#add-sale-form select[name="customer_id"]').val();
        var searchData = data + '?' + (customerId || '') + '?' + (parseFloat(pre_qty) + 1);
        
        $.ajax({
            type: 'GET',
            async: false,
            url: '{{route("product_sale.search")}}',
            data: {
                data: searchData
            },
            success: function(response) {
                var flag = 1;
                
                // If product already exists, update quantity
                if (pre_qty > 0 && rowindex >= 0) {
                    var qty = response[15];
                    var $row = $('#modal-sale-order-body tr').eq(rowindex);
                    $row.find('.sale-qty').val(qty);
                    
                    var pos = modal_product_code.indexOf(response[1]);
                    var productPrice;
                    if(!response[11] && modal_product_warehouse_price[pos]) {
                        productPrice = parseFloat(modal_product_warehouse_price[pos] * (modal_currency ? modal_currency.exchange_rate : 1)) + parseFloat(modal_product_warehouse_price[pos] * (modal_currency ? modal_currency.exchange_rate : 1) * modal_customer_group_rate);
                    } else {
                        productPrice = parseFloat(response[2] * (modal_currency ? modal_currency.exchange_rate : 1)) + parseFloat(response[2] * (modal_currency ? modal_currency.exchange_rate : 1) * modal_customer_group_rate);
                    }
                    
                    modalSaleProductPrices[rowindex] = productPrice;
                    var subtotal = qty * productPrice;
                    $row.find('.sale-subtotal').text(subtotal.toFixed(2));
                    flag = 0;
                }
                
                $('#modal-sale-product-search').val('');
                
                if(flag) {
                    addProductToSaleOrder(response);
                }
            },
            error: function(xhr, status, error) {
                console.error('Product search error:', error);
                alert('Error searching for product. Please try again.');
            }
        });
    }

    // Function to add product to sale order
    function addProductToSaleOrder(data) {
        var rowIndex = modalSaleProducts.length;
        var pos = modal_product_code.indexOf(data[1]);
        
        // Calculate product price
        var productPrice;
        if(!data[11] && modal_product_warehouse_price[pos]) {
            productPrice = parseFloat(modal_product_warehouse_price[pos] * (modal_currency ? modal_currency.exchange_rate : 1)) + parseFloat(modal_product_warehouse_price[pos] * (modal_currency ? modal_currency.exchange_rate : 1) * modal_customer_group_rate);
        } else {
            productPrice = parseFloat(data[2] * (modal_currency ? modal_currency.exchange_rate : 1)) + parseFloat(data[2] * (modal_currency ? modal_currency.exchange_rate : 1) * modal_customer_group_rate);
        }
        
        // Store product data
        modalSaleProducts.push(data[9]); // product_id
        modalSaleProductPrices.push(productPrice);
        modalSaleProductCosts.push(data[2]);
        modalSaleDiscounts.push(0);
        modalTaxRates.push(parseFloat(data[3]));
        modalTaxNames.push(data[4]);
        modalTaxMethods.push(data[5]);
        modalUnitNames.push(data[6]);
        modalUnitOperators.push(data[7]);
        modalUnitOperationValues.push(data[8]);
        
        // Create table row
        var row = '<tr data-index="' + rowIndex + '">';
        row += '<td><strong>' + data[0] + '</strong><br><small>' + data[1] + '</small></td>';
        row += '<td class="sale-price">' + productPrice.toFixed(2) + '</td>';
        row += '<td><input type="number" class="add-sale-product-qty-input sale-qty" value="' + data[15] + '" min="1" step="1" data-index="' + rowIndex + '"></td>';
        row += '<td class="sale-subtotal">' + (productPrice * data[15]).toFixed(2) + '</td>';
        row += '<td><button type="button" class="add-sale-product-remove-btn" data-index="' + rowIndex + '">×</button></td>';
        row += '<input type="hidden" class="product-code" name="product_code[]" value="' + data[1] + '"/>';
        row += '<input type="hidden" class="product-id" name="product_id[]" value="' + data[9] + '"/>';
        row += '<input type="hidden" class="net-unit-price" name="net_unit_price[]" value="' + productPrice + '"/>';
        row += '<input type="hidden" class="sale-unit" name="sale_unit[]" value="' + data[6].split(',')[0] + '"/>';
        row += '<input type="hidden" class="discount-value" name="discount[]" value="0"/>';
        row += '<input type="hidden" class="tax-rate" name="tax_rate[]" value="' + data[3] + '"/>';
        row += '<input type="hidden" class="tax-value" name="tax[]" value="0"/>';
        row += '<input type="hidden" class="subtotal-value" name="subtotal[]" value="' + (productPrice * data[15]) + '"/>';
        row += '</tr>';
        
        $('#modal-sale-order-body').append(row);
        $('#modal-sale-empty-state').hide();
        $('#modal-sale-table-wrapper').show();
        $('#modal-sale-product-search').val('');
        
        calculateSaleModalTotals();
    }

    // Remove product from order
    $(document).on('click', '.add-sale-product-remove-btn', function() {
        var index = parseInt($(this).data('index'));
        $(this).closest('tr').remove();
        
        // Remove from arrays
        if(index >= 0 && index < modalSaleProducts.length) {
            modalSaleProducts.splice(index, 1);
            modalSaleProductPrices.splice(index, 1);
            modalSaleProductCosts.splice(index, 1);
            modalSaleDiscounts.splice(index, 1);
            modalTaxRates.splice(index, 1);
            modalTaxNames.splice(index, 1);
            modalTaxMethods.splice(index, 1);
            modalUnitNames.splice(index, 1);
            modalUnitOperators.splice(index, 1);
            modalUnitOperationValues.splice(index, 1);
        }
        
        // Rebuild arrays from remaining table rows to keep them in sync
        modalSaleProducts = [];
        modalSaleProductPrices = [];
        modalSaleProductCosts = [];
        modalSaleDiscounts = [];
        modalTaxRates = [];
        modalTaxNames = [];
        modalTaxMethods = [];
        modalUnitNames = [];
        modalUnitOperators = [];
        modalUnitOperationValues = [];
        
        $('#modal-sale-order-body tr').each(function(i) {
            $(this).attr('data-index', i);
            $(this).find('.sale-qty').attr('data-index', i);
            $(this).find('.add-sale-product-remove-btn').attr('data-index', i);
            
            // Rebuild arrays from hidden inputs
            modalSaleProducts.push($(this).find('input[name="product_id[]"]').val());
            modalSaleProductPrices.push(parseFloat($(this).find('input[name="net_unit_price[]"]').val()));
        });
        
        if($('#modal-sale-order-body tr').length === 0) {
            $('#modal-sale-empty-state').show();
            $('#modal-sale-table-wrapper').hide();
        }
        
        calculateSaleModalTotals();
    });

    // Quantity change handler
    $(document).on('input', '.sale-qty', function() {
        var index = $(this).data('index');
        var qty = parseFloat($(this).val()) || 1;
        if(qty < 1) {
            $(this).val(1);
            qty = 1;
        }
        var price = modalSaleProductPrices[index];
        var subtotal = qty * price;
        
        $(this).closest('tr').find('.sale-subtotal').text(subtotal.toFixed(2));
        $(this).closest('tr').find('.subtotal-value').val(subtotal.toFixed(2));
        calculateSaleModalTotals();
    });

    // Order inputs change handlers
    $('#modal-sale-order-tax, #modal-sale-order-discount, #modal-sale-shipping-cost').on('input', function() {
        calculateSaleModalTotals();
    });

    // Calculate sale modal totals
    function calculateSaleModalTotals() {
        var totalQty = 0;
        var totalPrice = 0;
        var itemCount = 0;
        
        $('#modal-sale-order-body tr').each(function() {
            var qty = parseFloat($(this).find('.sale-qty').val()) || 0;
            var subtotal = parseFloat($(this).find('.sale-subtotal').text()) || 0;
            totalQty += qty;
            totalPrice += subtotal;
            itemCount++;
        });
        
        var orderTaxRate = parseFloat($('#modal-sale-order-tax').val()) || 0;
        var orderDiscount = parseFloat($('#modal-sale-order-discount').val()) || 0;
        var shippingCost = parseFloat($('#modal-sale-shipping-cost').val()) || 0;
        
        var orderTax = (totalPrice - orderDiscount) * (orderTaxRate / 100);
        var grandTotal = totalPrice + orderTax + shippingCost - orderDiscount;
        
        $('#modal-sale-total-qty').text(totalQty.toFixed(0));
        $('#modal-sale-total span').text(totalPrice.toFixed(2));
        
        $('#modal-sale-summary-items').text(itemCount + ' (' + totalQty.toFixed(0) + ')');
        $('#modal-sale-summary-total').text(totalPrice.toFixed(2));
        $('#modal-sale-summary-tax').text(orderTax.toFixed(2));
        $('#modal-sale-summary-discount').text(orderDiscount.toFixed(2));
        $('#modal-sale-summary-shipping').text(shippingCost.toFixed(2));
        $('#modal-sale-summary-grand-total').text(grandTotal.toFixed(2));
    }

    // Store sale data for send invoice modal
    var lastCreatedSaleData = null;
    var lastCreatedSaleId = null;

    // Submit sale form
    function submitSaleForm() {
        var formData = new FormData();
        
        // Collect data from step 1
        formData.append('warehouse_id', $('#add-sale-form select[name="warehouse_id"]').val());
        formData.append('biller_id', $('#add-sale-form select[name="biller_id"]').val());
        formData.append('customer_id', $('#add-sale-form select[name="customer_id"]').val());
        formData.append('currency_id', $('#modal-sale-currency-id').val());
        formData.append('exchange_rate', $('#modal-sale-exchange-rate').val());
        formData.append('_token', '{{csrf_token()}}');
        
        // Store product data for send invoice modal
        var saleProducts = [];
        
        // Collect product data from step 2 (from hidden inputs in table rows)
        $('#modal-sale-order-body tr').each(function() {
            var $row = $(this);
            var productNameCell = $row.find('td:first-child');
            var productName = productNameCell.find('strong').text().trim();
            var productCode = productNameCell.find('small').text().trim();
            
            var productData = {
                product_id: $row.find('input[name="product_id[]"]').val(),
                product_code: $row.find('input[name="product_code[]"]').val() || productCode,
                product_name: productName || 'Product',
                qty: $row.find('.sale-qty').val(),
                price: $row.find('input[name="net_unit_price[]"]').val(),
                subtotal: $row.find('input[name="subtotal[]"]').val(),
                batch: '' // Batch will be empty for new sales
            };
            saleProducts.push(productData);
            
            formData.append('product_id[]', productData.product_id);
            formData.append('product_code[]', productData.product_code);
            formData.append('qty[]', productData.qty);
            formData.append('net_unit_price[]', productData.price);
            formData.append('sale_unit[]', $(this).find('input[name="sale_unit[]"]').val());
            formData.append('discount[]', $(this).find('input[name="discount[]"]').val() || 0);
            formData.append('tax_rate[]', $(this).find('input[name="tax_rate[]"]').val() || 0);
            formData.append('tax[]', $(this).find('input[name="tax[]"]').val() || 0);
            formData.append('subtotal[]', productData.subtotal);
            formData.append('imei_number[]', ''); // Empty for modal sales
            formData.append('product_batch_id[]', ''); // Empty for modal sales
        });
        
        // Collect data from step 3
        formData.append('order_tax_rate', $('#modal-sale-order-tax').val());
        formData.append('order_discount', $('#modal-sale-order-discount').val() || 0);
        formData.append('shipping_cost', $('#modal-sale-shipping-cost').val() || 0);
        formData.append('sale_note', $('textarea[name="sale_note"]').val());
        
        // Calculate totals
        var totalQty = 0;
        var totalPrice = 0;
        var totalDiscount = 0;
        var totalTax = 0;
        var itemCount = 0;
        
        $('#modal-sale-order-body tr').each(function() {
            totalQty += parseFloat($(this).find('.sale-qty').val()) || 0;
            totalPrice += parseFloat($(this).find('input[name="subtotal[]"]').val()) || 0;
            totalDiscount += parseFloat($(this).find('input[name="discount[]"]').val()) || 0;
            totalTax += parseFloat($(this).find('input[name="tax[]"]').val()) || 0;
            itemCount++;
        });
        
        var orderTaxRate = parseFloat($('#modal-sale-order-tax').val()) || 0;
        var orderDiscount = parseFloat($('#modal-sale-order-discount').val()) || 0;
        var shippingCost = parseFloat($('#modal-sale-shipping-cost').val()) || 0;
        var orderTax = (totalPrice - orderDiscount) * (orderTaxRate / 100);
        var grandTotal = totalPrice + orderTax + shippingCost - orderDiscount;
        
        formData.append('total_qty', totalQty);
        formData.append('total_discount', totalDiscount);
        formData.append('total_tax', totalTax);
        formData.append('total_price', totalPrice);
        formData.append('item', itemCount);
        formData.append('order_tax', orderTax);
        formData.append('grand_total', grandTotal);
        formData.append('sale_status', 1);
        formData.append('payment_status', 1);
        formData.append('pos', 0); // Not from POS
        formData.append('paid_amount', 0); // Unpaid sale
        formData.append('draft', 0);
        formData.append('coupon_active', 0);
        formData.append('coupon_id', '');
        formData.append('coupon_discount', 0);
        formData.append('is_recurring', 0); // Default to one-time payment, will be updated if user selects recurring in send invoice modal
        
        // Store sale data for send invoice modal
        lastCreatedSaleData = {
            products: saleProducts,
            totalQty: totalQty,
            grandTotal: grandTotal
        };
        
        // Disable button and show loading
        $('#add-sale-continue-btn').prop('disabled', true).text('Saving...');
        
        $.ajax({
            type: 'POST',
            url: '{{route("sales.store")}}',
            data: formData,
            headers: {
                'Accept': 'application/json'
            },
            contentType: false,
            processData: false,
            success: function(response) {
                closeAddSaleModal();

                // Store sale ID from response
                if(response && response.sale_id) {
                    lastCreatedSaleId = response.sale_id;
                } else if(response && response.id) {
                    lastCreatedSaleId = response.id;
                }

                // Show success banner
                $('#sale-ajax-alert')
                    .removeClass('alert-danger')
                    .addClass('alert-success')
                    .text((response && response.message) ? response.message : 'Sale created successfully')
                    .show();

                // Refresh table without full page reload
                if ($.fn.DataTable && $.fn.DataTable.isDataTable('#sale-table')) {
                    $('#sale-table').DataTable().ajax.reload(null, false);
                }
                
                // Show send invoice modal
                if(lastCreatedSaleData) {
                    showSendInvoiceModal(lastCreatedSaleData);
                }
                
                setTimeout(function() {
                    $('#sale-ajax-alert').fadeOut();
                }, 5000);
            },
            error: function(response) {
                console.error(response);
                var errorMessage = 'Error saving sale. Please check the form and try again.';
                
                if(response.responseJSON && response.responseJSON.errors) {
                    var errors = response.responseJSON.errors;
                    var errorList = [];
                    for(var field in errors) {
                        if(errors.hasOwnProperty(field)) {
                            errorList.push(errors[field][0]);
                        }
                    }
                    if(errorList.length > 0) {
                        errorMessage = errorList.join(', ');
                    }
                } else if(response.responseJSON && response.responseJSON.message) {
                    errorMessage = response.responseJSON.message;
                }
                
                // Show error banner
                $('#sale-ajax-alert')
                    .removeClass('alert-success')
                    .addClass('alert-danger')
                    .text(errorMessage)
                    .show();

                // Close modal on failure
                closeAddSaleModal();
                
                setTimeout(function() {
                    $('#sale-ajax-alert').fadeOut();
                }, 10000);
            },
            complete: function() {
                $('#add-sale-continue-btn').prop('disabled', false).text('Submit Sale');
            }
        });
    }

    // Show Send Invoice Modal
    function showSendInvoiceModal(saleData) {
        // Populate products table
        var tbody = $('#send-invoice-items-body');
        tbody.empty();
        
        var totalQty = 0;
        var totalAmount = 0;
        
        saleData.products.forEach(function(product, index) {
            totalQty += parseFloat(product.qty) || 0;
            totalAmount += parseFloat(product.subtotal) || 0;
            
            var row = '<tr>';
            row += '<td>' + product.product_name + '</td>';
            row += '<td>' + product.product_code + '</td>';
            row += '<td>' + product.qty + '</td>';
            row += '<td>' + (product.batch || '-') + '</td>';
            row += '<td>' + parseFloat(product.subtotal).toFixed(2) + '</td>';
            row += '<td><button type="button" class="send-invoice-item-remove" data-index="' + index + '">';
            row += '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">';
            row += '<path d="M2 4H14M12.6667 4V13.3333C12.6667 14 12 14.6667 11.3333 14.6667H4.66667C4 14.6667 3.33333 14 3.33333 13.3333V4M5.33333 4V2.66667C5.33333 2 6 1.33333 6.66667 1.33333H9.33333C10 1.33333 10.6667 2 10.6667 2.66667V4M6.66667 7.33333V11.3333M9.33333 7.33333V11.3333" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
            row += '</svg></button></td>';
            row += '</tr>';
            tbody.append(row);
        });
        
        // Update totals
        $('#send-invoice-total-qty').text(totalQty.toFixed(0));
        $('#send-invoice-total-amount').text(totalAmount.toFixed(2));
        
        // Reset form (email is optional - backend will use customer email if not provided)
        $('#send-invoice-email').val('');
        $('#send-invoice-subscription').prop('checked', false);
        
        // Show modal
        $('#send-invoice-modal').addClass('show');
        $('body').addClass('modal-open');
    }

    // Close Send Invoice Modal
    function closeSendInvoiceModal() {
        $('#send-invoice-modal').removeClass('show');
        $('body').removeClass('modal-open');
        $('.send-invoice-modal-backdrop').remove();
    }

    // Send Invoice Modal Event Handlers
    $(document).on('click', '#send-invoice-modal .send-invoice-modal-close', function(e) {
        e.preventDefault();
        e.stopPropagation();
        closeSendInvoiceModal();
    });

    // Remove item from invoice (optional - can be disabled if not needed)
    $(document).on('click', '.send-invoice-item-remove', function() {
        // For now, we'll keep this but it might not be needed based on requirements
        // You can remove this handler if items shouldn't be removable
    });

    // Copy Link Button
    $(document).on('click', '#send-invoice-copy-link', function() {
        if(!lastCreatedSaleId) {
            alert('Sale ID not available');
            return;
        }
        
        // Generate invoice link using the correct route
        var invoiceUrl = window.location.origin + '/sales/gen_invoice/' + lastCreatedSaleId;
        
        // Copy to clipboard
        if(navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(invoiceUrl).then(function() {
                alert('Invoice link copied to clipboard!');
            }).catch(function() {
                // Fallback for older browsers
                copyToClipboardFallback(invoiceUrl);
            });
        } else {
            copyToClipboardFallback(invoiceUrl);
        }
    });

    // Fallback copy to clipboard
    function copyToClipboardFallback(text) {
        var textArea = document.createElement('textarea');
        textArea.value = text;
        textArea.style.position = 'fixed';
        textArea.style.left = '-999999px';
        document.body.appendChild(textArea);
        textArea.select();
        try {
            document.execCommand('copy');
            alert('Invoice link copied to clipboard!');
        } catch(err) {
            alert('Failed to copy link. Please copy manually: ' + text);
        }
        document.body.removeChild(textArea);
    }

    // Send Email Button
    $(document).on('click', '#send-invoice-send-email', function() {
        var email = $('#send-invoice-email').val().trim();
        var isSubscription = $('#send-invoice-subscription').is(':checked');
        
        if(!lastCreatedSaleId) {
            alert('Sale ID not available');
            return;
        }
        
        // Disable button
        $(this).prop('disabled', true).html('<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 2L7.33333 8.66667M14 2L10 14L7.33333 8.66667M14 2L2 6L7.33333 8.66667" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg> Sending...');
        
        // Send email via AJAX (email is optional - backend will use customer email if not provided)
        $.ajax({
            type: 'POST',
            url: '{{route("sale.sendmail")}}',
            data: {
                sale_id: lastCreatedSaleId,
                email: email || '', // Send empty string if no email provided
                subscription: isSubscription ? 1 : 0, // Send as integer: 1 for recurring, 0 for one-time
                _token: '{{csrf_token()}}'
            },
            success: function(response) {
                var successMessage = 'Invoice sent successfully';
                if(email) {
                    successMessage += ' to ' + email;
                } else {
                    successMessage += ' to customer email';
                }
                
                alert(successMessage);
                closeSendInvoiceModal();
                
                // Show success banner
                $('#sale-ajax-alert')
                    .removeClass('alert-danger')
                    .addClass('alert-success')
                    .text('Invoice sent successfully')
                    .show();
                
                setTimeout(function() {
                    $('#sale-ajax-alert').fadeOut();
                }, 5000);
            },
            error: function(xhr) {
                var errorMessage = 'Failed to send invoice email. Please try again.';
                if(xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if(xhr.responseJSON && xhr.responseJSON.error) {
                    errorMessage = xhr.responseJSON.error;
                }
                alert(errorMessage);
            },
            complete: function() {
                $('#send-invoice-send-email').prop('disabled', false).html('<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 2L7.33333 8.66667M14 2L10 14L7.33333 8.66667M14 2L2 6L7.33333 8.66667" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg> Send Email');
            }
        });
    });

    // Close modal when clicking backdrop
    $(document).on('click', '.send-invoice-modal-backdrop', function(e) {
        if($(e.target).hasClass('send-invoice-modal-backdrop')) {
            closeSendInvoiceModal();
        }
    });

    // Import Sale Modal - Handle backdrop and centering
    $('#importSale').on('shown.bs.modal', function() {
        $('.modal-backdrop').css({
            'background': 'rgba(10, 10, 10, 0.20)',
            'backdrop-filter': 'blur(4px)',
            '-webkit-backdrop-filter': 'blur(4px)'
        });
        
        // Initialize selectpicker for dropdowns
        $('.sale-import-select.selectpicker').selectpicker({
            style: 'btn-link',
        });
    });
    
    // Reset backdrop when import modal is hidden
    $('#importSale').on('hidden.bs.modal', function() {
        $('.modal-backdrop').css({
            'background': '',
            'backdrop-filter': '',
            '-webkit-backdrop-filter': ''
        });
        
        // Reset form
        $('#import-sale-form')[0].reset();
        $('.sale-import-upload-btn-text').text('Upload');
        $('.sale-import-select.selectpicker').selectpicker('refresh');
    });
    
    // Import Sale Modal - Handle file selection
    $('#sale-csv-file-input').on('change', function(e) {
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
            $('.sale-import-upload-btn-text').text(fileName.length > 20 ? fileName.substring(0, 20) + '...' : fileName);
        }
    });
    
    // Handle form submission
    $('#import-sale-form').on('submit', function(e) {
        // Validate required fields
        var customerId = $('select[name="customer_id"]').val();
        var warehouseId = $('select[name="warehouse_id"]').val();
        var billerId = $('select[name="biller_id"]').val();
        var file = $('#sale-csv-file-input')[0].files[0];
        
        if (!customerId || !warehouseId || !billerId) {
            e.preventDefault();
            alert('Please fill in all required fields (Customer, Warehouse, Biller)');
            return false;
        }
        
        if (!file) {
            e.preventDefault();
            alert('Please select a CSV file to upload');
            return false;
        }
        
        // Show loading state
        $('#sale-import-submit-button').prop('disabled', true);
    });

</script>
<script type="text/javascript" src="https://js.stripe.com/v3/"></script>
@endpush
