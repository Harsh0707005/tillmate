@extends('backend.layout.main') @section('content')

<x-success-message key="message" />
<x-error-message key="not_permitted" />
<x-error-message key="coupon_no" />

<section style="padding:0;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">MENU</a>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">COUPONS</span>
    </div>
    
    <div class="container-fluid">
        <!-- Coupon Page Header Container -->
        <div class="coupon-page-header">
            <h1 class="coupon-page-title">Coupons</h1>
            <button class="btn coupon-add-btn" id="coupon-add-btn" data-toggle="modal" data-target="#create-modal">+ Add Coupon</button>
        </div>
        
        <!-- Coupon Navigation Container -->
        <div class="coupon-nav-container">
            <div class="coupon-nav-right">
                <!-- Search Input -->
                <div class="coupon-nav-search">
                    <span class="coupon-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="coupon-nav-search-input" placeholder="Search by name or ID">
                </div>
                
                <!-- Show Row Dropdown -->
                <div class="coupon-nav-dropdown coupon-show-row-container">
                    <button class="coupon-nav-dropdown-btn coupon-nav-dropdown-btn-show" type="button" id="coupon-show-row-btn">
                        <span class="coupon-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="coupon-nav-dropdown-text">Show Row</span>
                        <span class="coupon-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Show Row Dropdown Menu -->
                    <div class="coupon-show-row-dropdown" id="coupon-show-row-dropdown">
                        <div class="coupon-show-row-option" data-column="all">
                            <span class="coupon-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="coupon-show-row-text">Show all</span>
                        </div>
                        <div class="coupon-show-row-option" data-column="code">
                            <span class="coupon-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="coupon-show-row-text">Code</span>
                        </div>
                        <div class="coupon-show-row-option" data-column="type">
                            <span class="coupon-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="coupon-show-row-text">Type</span>
                        </div>
                        <div class="coupon-show-row-option" data-column="amount">
                            <span class="coupon-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="coupon-show-row-text">Amount</span>
                        </div>
                        <div class="coupon-show-row-option" data-column="minimum">
                            <span class="coupon-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="coupon-show-row-text">Minimum Amount</span>
                        </div>
                        <div class="coupon-show-row-option" data-column="qty">
                            <span class="coupon-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="coupon-show-row-text">Qty</span>
                        </div>
                        <div class="coupon-show-row-option" data-column="available">
                            <span class="coupon-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="coupon-show-row-text">Available</span>
                        </div>
                        <div class="coupon-show-row-option" data-column="expired">
                            <span class="coupon-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="coupon-show-row-text">Expired Date</span>
                        </div>
                        <div class="coupon-show-row-option" data-column="created">
                            <span class="coupon-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="coupon-show-row-text">Created By</span>
                        </div>
                        <div class="coupon-show-row-option" data-column="actions">
                            <span class="coupon-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="coupon-show-row-text">Actions</span>
                        </div>
                    </div>
                </div>
                
                <!-- Export/Print List Dropdown -->
                <div class="coupon-nav-dropdown coupon-export-container">
                    <button class="coupon-nav-dropdown-btn" type="button" id="coupon-export-btn">
                        <span class="coupon-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="coupon-nav-dropdown-text">Export/Print List</span>
                        <span class="coupon-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Export Dropdown Menu -->
                    <div class="coupon-export-dropdown" id="coupon-export-dropdown">
                        <div class="coupon-export-option" data-export="pdf">
                            <span class="coupon-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="coupon-export-text">Export as .PDF</span>
                        </div>
                        <div class="coupon-export-option" data-export="xlsx">
                            <span class="coupon-export-icon">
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
                            <span class="coupon-export-text">Export as .XLSX</span>
                        </div>
                        <div class="coupon-export-option" data-export="csv">
                            <span class="coupon-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                    <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                </svg>
                            </span>
                            <span class="coupon-export-text">Export as .CSV</span>
                        </div>
                        <div class="coupon-export-option" data-export="print">
                            <span class="coupon-export-icon">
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
                            <span class="coupon-export-text">Print Coupon List</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Coupon List Content -->
    <div class="coupon-content-section" id="coupon-list-content">
    
    <!-- Mobile Cards View -->
    <div class="coupon-cards-mobile">
        @foreach($lims_coupon_all as $key=>$coupon)
        <?php
            $created_by_mobile = DB::table('users')->find($coupon->user_id);
        ?>
        <div class="coupon-card-mobile" data-coupon-id="{{ $coupon->id }}">
            <div class="coupon-card-header" onclick="toggleCouponCard(this)">
                <div class="coupon-card-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.5 8.33333V5C17.5 4.07953 16.7538 3.33333 15.8333 3.33333H4.16667C3.24619 3.33333 2.5 4.07953 2.5 5V8.33333C3.42047 8.33333 4.16667 9.07953 4.16667 10C4.16667 10.9205 3.42047 11.6667 2.5 11.6667V15C2.5 15.9205 3.24619 16.6667 4.16667 16.6667H15.8333C16.7538 16.6667 17.5 15.9205 17.5 15V11.6667C16.5795 11.6667 15.8333 10.9205 15.8333 10C15.8333 9.07953 16.5795 8.33333 17.5 8.33333Z" stroke="#2D71F8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M8.33333 7.5L11.6667 12.5" stroke="#2D71F8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="8.33333" cy="12.5" r="0.833333" fill="#2D71F8"/>
                        <circle cx="11.6667" cy="7.5" r="0.833333" fill="#2D71F8"/>
                    </svg>
                </div>
                <span class="coupon-card-code">{{ $coupon->code }}</span>
                <div class="coupon-card-arrow">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 9L12 15L18 9" stroke="#6A7282" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>
            <div class="coupon-card-content">
                <div class="coupon-card-data-row">
                    <span class="coupon-card-label">{{__('db.Type')}}</span>
                    <span class="coupon-card-data">
                        @if($coupon->type == 'percentage')
                        <span class="coupon-card-badge badge-primary">{{ $coupon->type }}</span>
                        @else
                        <span class="coupon-card-badge badge-info">{{ $coupon->type }}</span>
                        @endif
                    </span>
                </div>
                <div class="coupon-card-data-row">
                    <span class="coupon-card-label">{{__('db.Amount')}}</span>
                    <span class="coupon-card-data">{{ $coupon->amount }}{{ $coupon->type == 'percentage' ? '%' : '' }}</span>
                </div>
                @if($coupon->minimum_amount)
                <div class="coupon-card-data-row">
                    <span class="coupon-card-label">{{__('db.Minimum Amount')}}</span>
                    <span class="coupon-card-data">{{ $coupon->minimum_amount }}</span>
                </div>
                @endif
                <div class="coupon-card-data-row">
                    <span class="coupon-card-label">Qty</span>
                    <span class="coupon-card-data">{{ $coupon->quantity }}</span>
                </div>
                <div class="coupon-card-data-row">
                    <span class="coupon-card-label">{{__('db.Available')}}</span>
                    <span class="coupon-card-data">
                        @if($coupon->quantity - $coupon->used)
                        <span class="coupon-card-badge badge-success">{{ $coupon->quantity - $coupon->used }}</span>
                        @else
                        <span class="coupon-card-badge badge-danger">{{ $coupon->quantity - $coupon->used }}</span>
                        @endif
                    </span>
                </div>
                <div class="coupon-card-data-row">
                    <span class="coupon-card-label">{{__('db.Expired Date')}}</span>
                    <span class="coupon-card-data">
                        @if($coupon->expired_date >= date("Y-m-d"))
                        <span class="coupon-card-badge badge-success">{{ date('d-m-Y', strtotime($coupon->expired_date)) }}</span>
                        @else
                        <span class="coupon-card-badge badge-danger">{{ date('d-m-Y', strtotime($coupon->expired_date)) }}</span>
                        @endif
                    </span>
                </div>
                <div class="coupon-card-data-row">
                    <span class="coupon-card-label">{{__('db.Created By')}}</span>
                    <span class="coupon-card-data">{{ $created_by_mobile->name }}</span>
                </div>
                <div class="coupon-card-actions-row">
                    <button type="button" class="coupon-card-action-btn coupon-card-action-edit" 
                        data-coupon-id="{{$coupon->id}}" 
                        data-code="{{$coupon->code}}" 
                        data-type="{{$coupon->type}}" 
                        data-amount="{{$coupon->amount}}" 
                        data-minimum_amount="{{$coupon->minimum_amount}}" 
                        data-quantity="{{$coupon->quantity}}" 
                        data-expired_date="{{$coupon->expired_date}}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M14.0057 8.0025V10.6703C14.0057 12.512 12.5127 14.005 10.671 14.005H5.33545C3.49374 14.005 2.00073 12.512 2.00073 10.6703V5.33472C2.00073 3.49301 3.49374 2 5.33545 2H8.00323" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M11.5911 2.41368C11.8565 2.14849 12.2164 1.99967 12.5916 2C12.9668 2.00034 13.3264 2.1498 13.5913 2.41547V2.41547C13.8567 2.68077 14.0057 3.04064 14.0057 3.41588C14.0057 3.79111 13.8565 4.15095 13.5911 4.41618C13.5907 4.41575 10.8059 7.20042 9.84285 8.16338C9.63305 8.37317 9.35904 8.50667 9.06453 8.54261L8.07892 8.66433C7.87451 8.68958 7.67 8.61815 7.52575 8.47114C7.38149 8.32412 7.31396 8.1183 7.34307 7.9144L7.48889 6.89331C7.5286 6.60885 7.65992 6.34507 7.86294 6.14191C8.5369 5.46766 10.1839 3.82062 11.5911 2.41368Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Edit</span>
                    </button>
                    <button type="button" class="coupon-card-action-btn coupon-card-action-delete" 
                        data-coupon-id="{{$coupon->id}}" 
                        data-href="{{route('coupons.destroy', $coupon->id)}}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7585 13.9993H5.23855C4.54055 13.9993 3.96055 13.4607 3.90855 12.764L3.31055 4.66602H12.6665L12.0885 12.7607C12.0385 13.4587 11.4579 13.9993 10.7585 13.9993V13.9993Z" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M8.00008 7.33398V11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M2.66675 4.66732H13.3334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M11.3334 4.66667L10.6581 2.86533C10.4627 2.34467 9.96541 2 9.40941 2H6.59075C6.03475 2 5.53741 2.34467 5.34208 2.86533L4.66675 4.66667" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10.2867 7.33398L10.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5.71344 7.33398L6.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Delete</span>
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="table-responsive">
        <table id="coupon-table" class="table coupon-list modern-table" style="width: 100%">
            <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>{{__('db.Coupon Code')}}</th>
                    <th>{{__('db.Type')}}</th>
                    <th>{{__('db.Amount')}}</th>
                    <th>{{__('db.Minimum Amount')}}</th>
                    <th>Qty</th>
                    <th>{{__('db.Available')}}</th>
                    <th>{{__('db.Expired Date')}}</th>
                    <th>{{__('db.Created By')}}</th>
                    <th class="not-exported">{{__('db.action')}}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lims_coupon_all as $key=>$coupon)
                <?php
                    $created_by = DB::table('users')->find($coupon->user_id);
                ?>
                <tr data-id="{{$coupon->id}}">
                    <td>{{$key}}</td>
                    <td>{{ $coupon->code }}</td>
                    @if($coupon->type == 'percentage')
                    <td><div class="badge badge-primary">{{$coupon->type}}</div></td>
                    @else
                    <td><div class="badge badge-info">{{$coupon->type}}</div></td>
                    @endif
                    <td>{{ $coupon->amount }}</td>
                    @if($coupon->minimum_amount)
                    <td>{{ $coupon->minimum_amount }}</td>
                    @else
                    <td>N/A</td>
                    @endif
                    <td>{{ $coupon->quantity }}</td>
                    @if($coupon->quantity - $coupon->used)
                    <td class="text-center"><div class="badge badge-success">{{ $coupon->quantity - $coupon->used }}</div></td>
                    @else
                    <td class="text-center"><div class="badge badge-danger">{{ $coupon->quantity - $coupon->used }}</div></td>
                    @endif
                    @if($coupon->expired_date >= date("Y-m-d"))
                      <td><div class="badge badge-success">{{date('d-m-Y', strtotime($coupon->expired_date))}}</div></td>
                    @else
                      <td><div class="badge badge-danger">{{date('d-m-Y', strtotime($coupon->expired_date))}}</div></td>
                    @endif
                    <td>{{ $created_by->name }}</td>
                    <td>
                        <div class="coupon-action-menu-container" style="position: relative;">
                            <button type="button" class="coupon-action-menu-btn" data-coupon-id="{{$coupon->id}}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <circle cx="4" cy="10" r="1.5" fill="currentColor"/>
                                    <circle cx="10" cy="10" r="1.5" fill="currentColor"/>
                                    <circle cx="16" cy="10" r="1.5" fill="currentColor"/>
                                </svg>
                            </button>
                            <div class="coupon-action-menu-dropdown">
                                <div class="coupon-action-menu-option coupon-action-edit" data-coupon-id="{{$coupon->id}}" data-code="{{$coupon->code}}" data-type="{{$coupon->type}}" data-amount="{{$coupon->amount}}" data-minimum_amount="{{$coupon->minimum_amount}}" data-quantity="{{$coupon->quantity}}" data-expired_date="{{$coupon->expired_date}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path d="M14.0057 8.0025V10.6703C14.0057 12.512 12.5127 14.005 10.671 14.005H5.33545C3.49374 14.005 2.00073 12.512 2.00073 10.6703V5.33472C2.00073 3.49301 3.49374 2 5.33545 2H8.00323" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.5911 2.41368C11.8565 2.14849 12.2164 1.99967 12.5916 2C12.9668 2.00034 13.3264 2.1498 13.5913 2.41547V2.41547C13.8567 2.68077 14.0057 3.04064 14.0057 3.41588C14.0057 3.79111 13.8565 4.15095 13.5911 4.41618C13.5907 4.41575 10.8059 7.20042 9.84285 8.16338C9.63305 8.37317 9.35904 8.50667 9.06453 8.54261L8.07892 8.66433C7.87451 8.68958 7.67 8.61815 7.52575 8.47114C7.38149 8.32412 7.31396 8.1183 7.34307 7.9144L7.48889 6.89331C7.5286 6.60885 7.65992 6.34507 7.86294 6.14191C8.5369 5.46766 10.1839 3.82062 11.5911 2.41368Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span>Edit Coupon</span>
                                </div>
                                <div class="coupon-action-menu-option coupon-action-delete" data-coupon-id="{{$coupon->id}}" data-href="{{route('coupons.destroy', $coupon->id)}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7585 13.9993H5.23855C4.54055 13.9993 3.96055 13.4607 3.90855 12.764L3.31055 4.66602H12.6665L12.0885 12.7607C12.0385 13.4587 11.4579 13.9993 10.7585 13.9993V13.9993Z" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8.00008 7.33398V11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M2.66675 4.66732H13.3334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M11.3334 4.66667L10.6581 2.86533C10.4627 2.34467 9.96541 2 9.40941 2H6.59075C6.03475 2 5.53741 2.34467 5.34208 2.86533L4.66675 4.66667" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M10.2867 7.33398L10.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5.71344 7.33398L6.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span>Delete Coupon</span>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="tfoot active">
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
    <div class="coupon-pagination-container">
        <!-- Left: Page Info -->
        <div class="coupon-pagination-left">
            <span class="coupon-pagination-info">Page 1 of 1</span>
        </div>
        
        <!-- Middle: Pagination Buttons -->
        <div class="coupon-pagination-middle">
            <button class="coupon-pagination-btn coupon-pagination-prev" type="button" disabled>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <!-- Page numbers will be dynamically generated -->
            <button class="coupon-pagination-btn coupon-pagination-next" type="button">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        
        <!-- Right: Rows Per Page -->
        <div class="coupon-pagination-right">
            <div class="coupon-pagination-rows">
                <span class="coupon-pagination-rows-text">10 data per row</span>
                <span class="coupon-pagination-rows-arrow">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
        </div>
    </div>
    </div>
</section>

<div id="create-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Add Coupon')}}</h5>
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
                {!! Form::open(['route' => 'coupons.store', 'method' => 'post']) !!}
                <div class="edit-modal-form-row">
                      <div class="col-md-6 form-group">
                        <label class="coupon-code-label">{{__('db.Coupon Code')}} *</label>
                        <div class="coupon-code-input-wrapper">
                            {{Form::text('code',null,array('required' => 'required', 'class' => 'form-control coupon-code-input'))}}
                            <button type="button" class="coupon-generate-btn genbutton">{{__('db.Generate')}}</button>
                          </div>
                      </div>
                      <div class="col-md-6 form-group">
                        <label class="coupon-type-label">{{__('db.Type')}} *</label>
                        <select class="form-control coupon-type-select" name="type">
                            <option value="percentage">Percentage</option>
                            <option value="fixed">Fixed Amount</option>
                          </select>
                      </div>
                </div>
                <div class="edit-modal-form-row">
                      <div class="col-md-6 form-group minimum-amount">
                        <label class="coupon-minimum-label">{{__('db.Minimum Amount')}} *</label>
                        <input type="number" name="minimum_amount" step="any" class="form-control coupon-minimum-input">
                      </div>
                      <div class="col-md-6 form-group">
                        <label class="coupon-amount-label">{{__('db.Amount')}} *</label>
                        <div class="coupon-amount-input-wrapper">
                            <input type="number" name="amount" step="any" required class="form-control coupon-amount-input">
                            <span class="coupon-amount-icon icon-text">%</span>
                              </div>
                          </div>
                      </div>
                <div class="edit-modal-form-row">
                      <div class="col-md-6 form-group">
                        <label class="coupon-qty-label">Qty *</label>
                        <input type="number" name="quantity" step="any" required class="form-control coupon-qty-input">
                      </div>
                      <div class="col-md-6 form-group">
                        <label class="coupon-date-label">{{__('db.Expired Date')}}</label>
                        <div class="coupon-date-input-wrapper">
                            <input type="text" name="expired_date" class="expired_date form-control coupon-date-input">
                            <span class="coupon-date-icon">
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
                <div class="coupon-submit-btn-container">
                    <button type="submit" class="coupon-submit-btn">{{__('db.submit')}}</button>
                  </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>

<div id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
  <div role="document" class="modal-dialog">
      <div class="modal-content">
          <div class="modal-header">
              <h5 id="exampleModalLabel" class="modal-title">{{__('db.Update Coupon')}}</h5>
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
              {!! Form::open(['route' => ['coupons.update', 1], 'method' => 'put']) !!}
              <input type="hidden" name="coupon_id">
              <div class="edit-modal-form-row">
                <div class="col-md-6 form-group">
                    <label class="coupon-code-label">{{__('db.Coupon')}} {{__('db.Code')}} *</label>
                    <div class="coupon-code-input-wrapper">
                        {{Form::text('code',null,array('required' => 'required', 'class' => 'form-control coupon-code-input'))}}
                        <button type="button" class="coupon-generate-btn genbutton">{{__('db.Generate')}}</button>
                    </div>
                </div>
                <div class="col-md-6 form-group">
                    <label class="coupon-type-label">{{__('db.Type')}} *</label>
                    <select class="form-control coupon-type-select" name="type">
                      <option value="percentage">Percentage</option>
                      <option value="fixed">Fixed Amount</option>
                    </select>
                </div>
              </div>
              <div class="edit-modal-form-row">
                <div class="col-md-6 form-group minimum-amount">
                    <label class="coupon-minimum-label">{{__('db.Minimum Amount')}} *</label>
                    <input type="number" name="minimum_amount" step="any" class="form-control coupon-minimum-input">
                </div>
                <div class="col-md-6 form-group">
                    <label class="coupon-amount-label">{{__('db.Amount')}} *</label>
                    <div class="coupon-amount-input-wrapper">
                        <input type="number" name="amount" step="any" required class="form-control coupon-amount-input">
                        <span class="coupon-amount-icon icon-text">%</span>
                    </div>
                </div>
              </div>
              <div class="edit-modal-form-row">
                <div class="col-md-6 form-group">
                    <label class="coupon-qty-label">Qty *</label>
                    <input type="number" name="quantity" step="any" required class="form-control coupon-qty-input">
                </div>
                <div class="col-md-6 form-group">
                    <label class="coupon-date-label">{{__('db.Expired Date')}}</label>
                    <div class="coupon-date-input-wrapper">
                        <input type="text" name="expired_date" class="expired_date form-control coupon-date-input">
                        <span class="coupon-date-icon">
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
              <div class="coupon-submit-btn-container">
                  <button type="submit" class="coupon-submit-btn">{{__('db.submit')}}</button>
              </div>
              {{ Form::close() }}
          </div>
      </div>
  </div>
</div>


@endsection

@push('scripts')
<script type="text/javascript">

    // Mobile Card Toggle Function
    function toggleCouponCard(headerElement) {
        const card = headerElement.closest('.coupon-card-mobile');
        const isExpanded = card.classList.contains('expanded');

        if (isExpanded) {
            card.classList.remove('expanded');
            headerElement.classList.remove('expanded');
        } else {
            card.classList.add('expanded');
            headerElement.classList.add('expanded');
        }
    }

    $("ul#sale").siblings('a').attr('aria-expanded','true');
    $("ul#sale").addClass("show");
    $("ul#sale #coupon-menu").addClass("active");

    var coupon_id = [];
    var user_verified = <?php echo json_encode(env('USER_VERIFIED')) ?>;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $("#create-modal .expired_date").val($.datepicker.formatDate('yy-mm-dd', new Date()));
    $(".minimum-amount").hide();

    $("#create-modal select[name='type']").on("change", function() {
      if ($(this).val() == 'fixed') {
          $("#create-modal .minimum-amount").show();
          $("#create-modal .minimum-amount").prop('required',true);
          $("#create-modal .coupon-amount-icon").text('$');
      }
      else {
          $("#create-modal .minimum-amount").hide();
          $("#create-modal .minimum-amount").prop('required',false);
          $("#create-modal .coupon-amount-icon").text('%');
      }
    });

    $(document).on("change", "#editModal select[name='type']", function() {
      if ($(this).val() == 'fixed') {
          $("#editModal .minimum-amount").show();
          $("#editModal .minimum-amount").prop('required',true);
          $("#editModal .coupon-amount-icon").text('$');
      }
      else {
          $("#editModal .minimum-amount").hide();
          $("#editModal .minimum-amount").prop('required',false);
          $("#editModal .coupon-amount-icon").text('%');
      }
    });

    $(document).on("click", '#create-modal .genbutton', function(){
      $.get('coupons/gencode', function(data){
        $("input[name='code']").val(data);
      });
    });

    $(document).on("click", '#editModal .genbutton', function(){
      $.get('coupons/gencode', function(data){
        $("#editModal input[name='code']").val(data);
      });
    });

    $(document).ready(function() {
        // Add blur backdrop class when modals are shown
        $('#create-modal, #editModal').on('shown.bs.modal', function() {
            $('.modal-backdrop').addClass('coupon-modal-backdrop');
        });

        $('#create-modal, #editModal').on('hidden.bs.modal', function() {
            $('.modal-backdrop').removeClass('coupon-modal-backdrop');
        });

        // Connect new search input to DataTables
        var searchTimeout;
        $('.coupon-nav-search-input').on('keyup', function() {
            var value = $(this).val();
            var table = $('#coupon-table').DataTable();
            
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                table.search(value).draw();
            }, 300);
        });

        // Clear search on escape key
        $('.coupon-nav-search-input').on('keydown', function(e) {
            if (e.key === 'Escape') {
                $(this).val('');
                var table = $('#coupon-table').DataTable();
                table.search('').draw();
            }
        });

        // Show Row Dropdown Toggle
        $('#coupon-show-row-btn').on('click', function(e) {
            e.stopPropagation();
            $('#coupon-show-row-dropdown').toggleClass('show');
        });

        // Close show row dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.coupon-show-row-container').length) {
                $('#coupon-show-row-dropdown').removeClass('show');
            }
        });

        // Show Row Option Click Handler
        $(document).on('click', '.coupon-show-row-option', function(e) {
            e.stopPropagation();
            var option = $(this);
            var column = option.data('column');
            var table = $('#coupon-table').DataTable();
            
            // Toggle checked/unchecked state
            if (option.hasClass('unchecked')) {
                option.removeClass('unchecked');
            } else {
                option.addClass('unchecked');
            }
            
            // Handle "Show all" special case
            if (column === 'all') {
                if (!option.hasClass('unchecked')) {
                    $('.coupon-show-row-option').removeClass('unchecked');
                } else {
                    $('.coupon-show-row-option').addClass('unchecked');
                }
            } else {
                if (option.hasClass('unchecked')) {
                    $('.coupon-show-row-option[data-column="all"]').addClass('unchecked');
                } else {
                    var allChecked = true;
                    $('.coupon-show-row-option').not('[data-column="all"]').each(function() {
                        if ($(this).hasClass('unchecked')) {
                            allChecked = false;
                            return false;
                        }
                    });
                    if (allChecked) {
                        $('.coupon-show-row-option[data-column="all"]').removeClass('unchecked');
                    }
                }
            }
            
            var columnMap = {
                'code': 1,
                'type': 2,
                'amount': 3,
                'minimum': 4,
                'qty': 5,
                'available': 6,
                'expired': 7,
                'created': 8,
                'actions': 9
            };
            
            var columnIndex = -1;
            
            if (column === 'all') {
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
        $('#coupon-export-btn').on('click', function(e) {
            e.stopPropagation();
            $('#coupon-export-dropdown').toggleClass('show');
        });

        // Close export dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.coupon-export-container').length) {
                $('#coupon-export-dropdown').removeClass('show');
            }
        });

        // Export Option Click Handler
        $(document).on('click', '.coupon-export-option', function(e) {
            e.stopPropagation();
            var option = $(this);
            var exportType = option.data('export');
            var table = $('#coupon-table').DataTable();
            
            $('#coupon-export-dropdown').removeClass('show');
            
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

        // Action Menu Dropdown Toggle
        $(document).on('click', '.coupon-action-menu-btn', function(e) {
            e.stopPropagation();
            var $btn = $(this);
            var $menu = $btn.siblings('.coupon-action-menu-dropdown');
            
            $('.coupon-action-menu-dropdown').not($menu).removeClass('show');
            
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
            if (!$(e.target).closest('.coupon-action-menu-container').length) {
                $('.coupon-action-menu-dropdown').removeClass('show');
            }
        });

        // Edit Coupon Action
        $(document).on('click', '.coupon-action-edit', function(e) {
            e.stopPropagation();
            var couponId = $(this).data('coupon-id');
            
            $(this).closest('.coupon-action-menu-dropdown').removeClass('show');
            
            $("#editModal input[name='code']").val($(this).data('code'));
            $("#editModal select[name='type']").val($(this).data('type'));
            $("#editModal input[name='amount']").val($(this).data('amount'));
            $("#editModal input[name='minimum_amount']").val($(this).data('minimum_amount'));
            $("#editModal input[name='quantity']").val($(this).data('quantity'));
            $("#editModal input[name='expired_date']").val($(this).data('expired_date'));
            $("#editModal input[name='coupon_id']").val(couponId);
            
            // Update form action
            var form = $('#editModal form');
            var actionUrl = form.attr('action').replace(/\/\d+$/, '') + '/' + couponId;
            form.attr('action', actionUrl);
            
            if($(this).data('type') == 'fixed'){
                $("#editModal .minimum-amount").show();
                $("#editModal .minimum-amount").prop('required',true);
                $("#editModal .coupon-amount-icon").text('$');
            } else {
                $("#editModal .minimum-amount").hide();
                $("#editModal .minimum-amount").prop('required',false);
                $("#editModal .coupon-amount-icon").text('%');
            }
            
            $('#editModal').modal('show');
        });

        // Delete Coupon Action
        $(document).on('click', '.coupon-action-delete', function(e) {
            e.stopPropagation();
            var href = $(this).data('href');
            var couponId = $(this).data('coupon-id');
            
            $(this).closest('.coupon-action-menu-dropdown').removeClass('show');
            
            if (confirmDelete()) {
                if (!href && couponId) {
                    href = 'coupons/' + couponId;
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
            }
        });

        // Mobile Card Edit Action
        $(document).on('click', '.coupon-card-action-edit', function(e) {
            e.stopPropagation();
            var couponId = $(this).data('coupon-id');
            
            $("#editModal input[name='code']").val($(this).data('code'));
            $("#editModal select[name='type']").val($(this).data('type'));
            $("#editModal input[name='amount']").val($(this).data('amount'));
            $("#editModal input[name='minimum_amount']").val($(this).data('minimum_amount'));
            $("#editModal input[name='quantity']").val($(this).data('quantity'));
            $("#editModal input[name='expired_date']").val($(this).data('expired_date'));
            $("#editModal input[name='coupon_id']").val(couponId);
            
            // Update form action
            var form = $('#editModal form');
            var actionUrl = form.attr('action').replace(/\/\d+$/, '') + '/' + couponId;
            form.attr('action', actionUrl);
            
            if($(this).data('type') == 'fixed'){
                $("#editModal .minimum-amount").show();
                $("#editModal .minimum-amount").prop('required',true);
                $("#editModal .coupon-amount-icon").text('$');
            } else {
                $("#editModal .minimum-amount").hide();
                $("#editModal .minimum-amount").prop('required',false);
                $("#editModal .coupon-amount-icon").text('%');
            }
            
            $('#editModal').modal('show');
        });

        // Mobile Card Delete Action
        $(document).on('click', '.coupon-card-action-delete', function(e) {
            e.stopPropagation();
            var href = $(this).data('href');
            var couponId = $(this).data('coupon-id');
            
            if (confirmDelete()) {
                if (!href && couponId) {
                    href = 'coupons/' + couponId;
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
            }
        });

        // Legacy support for old edit button
        $(document).on('click', '.edit-btn', function() {
            $("#editModal input[name='code']").val($(this).data('code'));
            $("#editModal select[name='type']").val($(this).data('type'));
            $("#editModal input[name='amount']").val($(this).data('amount'));
            $("#editModal input[name='minimum_amount']").val($(this).data('minimum_amount'));
            $("#editModal input[name='quantity']").val($(this).data('quantity'));
            $("#editModal input[name='expired_date']").val($(this).data('expired_date'));
            $("#editModal input[name='coupon_id']").val($(this).data('id'));
            
            // Update form action
            var form = $('#editModal form');
            var actionUrl = form.attr('action').replace(/\/\d+$/, '') + '/' + $(this).data('id');
            form.attr('action', actionUrl);
            
            if($(this).data('type') == 'fixed'){
                $("#editModal .minimum-amount").show();
                $("#editModal .minimum-amount").prop('required',true);
                $("#editModal .coupon-amount-icon").text('$');
            } else {
                $("#editModal .minimum-amount").hide();
                $("#editModal .minimum-amount").prop('required',false);
                $("#editModal .coupon-amount-icon").text('%');
            }
        });
    });

    var expired_date = $('.expired_date');
    expired_date.datepicker({
     format: "yyyy-mm-dd",
     startDate: "<?php echo date('Y-m-d'); ?>",
     autoclose: true,
     todayHighlight: true
     });

function confirmDelete() {
    if (confirm("Are you sure want to delete?")) {
        return true;
    }
    return false;
}

    var table = $('#coupon-table').DataTable( {
        responsive: true,
        fixedHeader: {
            header: true,
            footer: true
        },
        "order": [],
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
        'columnDefs': [
            {
                "orderable": false,
                'targets': [0, 9]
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
                    rows: ':visible'
                }
            },
            {
                extend: 'excel',
                text: '<i title="export to excel" class="dripicons-document-new"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                }
            },
            {
                extend: 'csv',
                text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                }
            },
            {
                extend: 'print',
                text: '<i title="print" class="fa fa-print"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                }
            },
            {
                text: '<i title="delete" class="dripicons-cross"></i>',
                className: 'buttons-delete',
                action: function ( e, dt, node, config ) {
                    if(user_verified == '1') {
                        coupon_id.length = 0;
                        $(':checkbox:checked').each(function(i){
                            if(i){
                                coupon_id[i-1] = $(this).closest('tr').data('id');
                            }
                        });
                        if(coupon_id.length && confirm("Are you sure want to delete?")) {
                            $.ajax({
                                type:'POST',
                                url:'coupons/deletebyselection',
                                data:{
                                    couponIdArray: coupon_id
                                },
                                success:function(data){
                                    alert(data);
                                }
                            });
                            dt.rows({ page: 'current', selected: true }).remove().draw(false);
                        }
                        else if(!coupon_id.length)
                            alert('No coupon is selected!');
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

    // Custom Pagination Functions
    function updateCustomPagination(api) {
        var pageInfo = api.page.info();
        var currentPage = pageInfo.page + 1;
        var totalPages = pageInfo.pages;
        var pageLength = pageInfo.length;

        $('.coupon-pagination-info').text('Page ' + currentPage + ' of ' + totalPages);

        var rowsText = pageLength === -1 ? 'All' : pageLength;
        $('.coupon-pagination-rows-text').text(rowsText + ' data per row');

        $('.coupon-pagination-prev').prop('disabled', currentPage === 1);
        $('.coupon-pagination-next').prop('disabled', currentPage === totalPages || totalPages === 0);

        generatePageNumbers(currentPage, totalPages, api);
    }

    function generatePageNumbers(currentPage, totalPages, api) {
        var $middle = $('.coupon-pagination-middle');
        $middle.find('.coupon-pagination-page, .coupon-pagination-ellipsis').remove();

        var prevBtn = $middle.find('.coupon-pagination-prev');
        var nextBtn = $middle.find('.coupon-pagination-next');

        if (totalPages === 0) {
            return;
        }

        if (totalPages <= 7) {
            for (var i = 1; i <= totalPages; i++) {
                var $btn = $('<button>')
                    .addClass('coupon-pagination-btn coupon-pagination-page')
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
                .addClass('coupon-pagination-btn coupon-pagination-page')
                .attr('type', 'button')
                .attr('data-page', 1)
                .text('1');
            if (currentPage === 1) $first.addClass('active');
            prevBtn.after($first);

            if (currentPage > 3) {
                prevBtn.after($('<span>').addClass('coupon-pagination-ellipsis').text('...'));
            }

            var startPage = Math.max(2, currentPage - 1);
            var endPage = Math.min(totalPages - 1, currentPage + 1);

            for (var i = startPage; i <= endPage; i++) {
                var $btn = $('<button>')
                    .addClass('coupon-pagination-btn coupon-pagination-page')
                    .attr('type', 'button')
                    .attr('data-page', i)
                    .text(i);
                if (i === currentPage) {
                    $btn.addClass('active');
                }
                prevBtn.after($btn);
            }

            if (currentPage < totalPages - 2) {
                prevBtn.after($('<span>').addClass('coupon-pagination-ellipsis').text('...'));
            }

            var $last = $('<button>')
                .addClass('coupon-pagination-btn coupon-pagination-page')
                .attr('type', 'button')
                .attr('data-page', totalPages)
                .text(totalPages);
            if (currentPage === totalPages) $last.addClass('active');
            prevBtn.after($last);
        }
    }

    // Pagination button click handlers
    $(document).on('click', '.coupon-pagination-page', function() {
        var page = parseInt($(this).data('page')) - 1;
        var table = $('#coupon-table').DataTable();
        table.page(page).draw('page');
    });

    $(document).on('click', '.coupon-pagination-prev', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#coupon-table').DataTable();
            table.page('previous').draw('page');
        }
    });

    $(document).on('click', '.coupon-pagination-next', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#coupon-table').DataTable();
            table.page('next').draw('page');
        }
    });

    // Rows per page dropdown
    $(document).on('click', '.coupon-pagination-rows', function(e) {
        e.stopPropagation();
        
        $('.coupon-pagination-rows-dropdown').remove();
        
        var $dropdown = $('<div>').addClass('coupon-pagination-rows-dropdown');
        var options = [10, 25, 50, -1];
        var labels = ['10', '25', '50', 'All'];
        
        var table = $('#coupon-table').DataTable();
        var currentLength = table.page.len();
        
        options.forEach(function(opt, index) {
            var $option = $('<div>')
                .addClass('coupon-pagination-rows-option')
                .text(labels[index])
                .data('value', opt);
            if (opt === currentLength) {
                $option.addClass('active');
            }
            $dropdown.append($option);
        });

        var $rows = $(this);
        var offset = $rows.offset();
        var containerOffset = $('.coupon-pagination-container').offset();
        
        $dropdown.css({
            position: 'absolute',
            top: offset.top - containerOffset.top + $rows.outerHeight() + 4,
            right: containerOffset.left + $('.coupon-pagination-container').outerWidth() - offset.left - $rows.outerWidth(),
            zIndex: 1000
        });

        $('.coupon-pagination-container').append($dropdown);

        $dropdown.on('click', '.coupon-pagination-rows-option', function(e) {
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

</script>
@endpush

@push('css')
<style>
    /* Coupon Page Header Container */
    .coupon-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
        margin-bottom: 20px;
    }

    /* Coupon Page Title */
    .coupon-page-title {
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

    /* Coupon Add Button */
    .coupon-add-btn {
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

    .coupon-add-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
    }

    .coupon-add-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    .coupon-add-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Coupon Navigation Container */
    .coupon-nav-container {
        display: flex;
        padding: 0 20px 16px 20px;
        justify-content: flex-end;
        align-items: center;
        align-self: stretch;
    }

    /* Coupon Navigation Right Side */
    .coupon-nav-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Coupon Navigation Dropdown Container */
    .coupon-nav-dropdown {
        position: relative;
    }

    /* Coupon Navigation Dropdown Button */
    .coupon-nav-dropdown-btn {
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

    .coupon-nav-dropdown-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .coupon-nav-dropdown-btn:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Dropdown Icon */
    .coupon-nav-dropdown-icon {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .coupon-nav-dropdown-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Dropdown Text */
    .coupon-nav-dropdown-text {
        white-space: nowrap;
    }

    /* Dropdown Arrow */
    .coupon-nav-dropdown-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .coupon-nav-dropdown-arrow svg {
        width: 20px;
        height: 20px;
    }

    /* Show Row Button - Different text color */
    .coupon-nav-dropdown-btn-show {
        color: var(--text-black-900, #000);
    }

    /* Coupon Navigation Search Container */
    .coupon-nav-search {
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
    .coupon-nav-search-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        aspect-ratio: 1/1;
    }

    .coupon-nav-search-icon svg {
        width: 16px;
        height: 16px;
    }

    /* Search Input */
    .coupon-nav-search-input {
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

    .coupon-nav-search-input::placeholder {
        color: var(--Greyscale-300, #99A1AF);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .coupon-nav-search-input:focus {
        outline: none;
    }

    .coupon-nav-search:focus-within {
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Show Row Container */
    .coupon-show-row-container {
        position: relative;
    }

    /* Show Row Dropdown */
    .coupon-show-row-dropdown {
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

    .coupon-show-row-dropdown.show {
        display: flex;
    }

    /* Show Row Option */
    .coupon-show-row-option {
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

    .coupon-show-row-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Show Row Checkmark */
    .coupon-show-row-checkmark {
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

    .coupon-show-row-checkmark svg {
        width: 10.667px;
        height: 10.667px;
    }

    /* Show Row Text */
    .coupon-show-row-text {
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
    .coupon-show-row-option.unchecked .coupon-show-row-checkmark {
        background: var(--Greyscale-200, #D1D5DB);
    }

    .coupon-show-row-option.unchecked .coupon-show-row-checkmark svg {
        display: none;
    }

    /* Export Container */
    .coupon-export-container {
        position: relative;
    }

    /* Export Dropdown */
    .coupon-export-dropdown {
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

    .coupon-export-dropdown.show {
        display: flex;
    }

    /* Export Option */
    .coupon-export-option {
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

    .coupon-export-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Export Icon */
    .coupon-export-icon {
        display: flex;
        width: 16px;
        height: 16px;
        padding: 2px 2.667px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .coupon-export-icon svg {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
    }

    /* Specific icon sizes */
    .coupon-export-option[data-export="pdf"] .coupon-export-icon svg {
        width: 12px;
        height: 13px;
    }

    .coupon-export-option[data-export="xlsx"] .coupon-export-icon svg {
        width: 16.007px;
        height: 16.007px;
    }

    .coupon-export-option[data-export="csv"] .coupon-export-icon svg {
        width: 13px;
        height: 10px;
    }

    .coupon-export-option[data-export="print"] .coupon-export-icon svg {
        width: 12.158px;
        height: 12.159px;
    }

    /* Export Text */
    .coupon-export-text {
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

    /* Coupon Action Menu Container */
    .coupon-action-menu-container {
        position: relative;
        display: inline-block;
        z-index: 1;
    }

    /* Action Menu Button (Three Dots) */
    .coupon-action-menu-btn {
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

    .coupon-action-menu-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .coupon-action-menu-btn svg {
        width: 20px;
        height: 20px;
    }

    /* Action Menu Dropdown */
    .coupon-action-menu-dropdown {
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

    .coupon-action-menu-dropdown.show {
        display: flex;
    }

    /* Action Menu Option */
    .coupon-action-menu-option {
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

    .coupon-action-menu-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .coupon-action-menu-option svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .coupon-action-menu-option span {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    .coupon-action-delete span {
        color: var(--Alert-Error-100, #D54033);
    }

    /* Coupon Content Sections */
    .coupon-content-section {
        width: 100%;
    }

    /* Modal Backdrop Blur */
    .modal-backdrop.coupon-modal-backdrop {
        background: var(--Overlay, rgba(10, 10, 10, 0.40));
        backdrop-filter: blur(8px);
    }

    /* Coupon Modal Container */
    #create-modal .modal-content,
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

    #create-modal.show,
    #editModal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    #create-modal .modal-dialog,
    #editModal .modal-dialog {
        max-width: 656px;
        margin: auto;
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }

    #create-modal.show .modal-dialog,
    #editModal.show .modal-dialog {
        transform: none;
    }

    /* Modal Header */
    #create-modal .modal-header,
    #editModal .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    /* Modal Title */
    #create-modal .modal-title,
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

    /* Modal Close Button */
    #create-modal .modal-header .close,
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

    #create-modal .modal-header .close span,
    #editModal .modal-header .close span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }

    #create-modal .modal-header .close svg,
    #editModal .modal-header .close svg {
        width: 20px;
        height: 20px;
    }

    #create-modal .modal-header .close:hover,
    #editModal .modal-header .close:hover {
        opacity: 0.7;
    }

    /* Modal Body */
    #create-modal .modal-body,
    #editModal .modal-body {
        padding: 24px;
        width: 100%;
    }

    /* Edit Modal Form Rows */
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
        flex: 1 0 0;
        margin-bottom: 0;
    }

    /* Modal Labels */
    .coupon-code-label,
    .coupon-type-label,
    .coupon-minimum-label,
    .coupon-amount-label,
    .coupon-qty-label,
    .coupon-date-label {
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

    /* Coupon Code Input Wrapper */
    .coupon-code-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }

    /* Coupon Code Input */
    .coupon-code-input {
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

    .coupon-code-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Generate Button */
    .coupon-generate-btn {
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

    .coupon-generate-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Coupon Type Select */
    .coupon-type-select {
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

    .coupon-type-select:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Coupon Amount Input Wrapper */
    .coupon-amount-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }

    /* Coupon Amount Input */
    .coupon-amount-input,
    .coupon-minimum-input,
    .coupon-qty-input {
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

    .coupon-amount-input:focus,
    .coupon-minimum-input:focus,
    .coupon-qty-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Remove number input spinner arrows */
    .coupon-amount-input::-webkit-outer-spin-button,
    .coupon-amount-input::-webkit-inner-spin-button,
    .coupon-minimum-input::-webkit-outer-spin-button,
    .coupon-minimum-input::-webkit-inner-spin-button,
    .coupon-qty-input::-webkit-outer-spin-button,
    .coupon-qty-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .coupon-amount-input[type=number],
    .coupon-minimum-input[type=number],
    .coupon-qty-input[type=number] {
        -moz-appearance: textfield;
    }

    /* Coupon Amount Icon */
    .coupon-amount-icon {
        position: absolute;
        right: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--Greyscale-600, #4B5563);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-weight: 500;
        pointer-events: none;
    }

    /* Coupon Date Input Wrapper */
    .coupon-date-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }

    /* Coupon Date Input */
    .coupon-date-input {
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

    .coupon-date-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Coupon Date Calendar Icon */
    .coupon-date-icon {
        position: absolute;
        right: 12px;
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        pointer-events: none;
    }

    .coupon-date-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Coupon Submit Button Container */
    .coupon-submit-btn-container {
        display: flex;
        padding: 24px;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
    }

    /* Coupon Submit Button */
    .coupon-submit-btn {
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

    .coupon-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    .coupon-submit-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    .coupon-submit-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Coupon Pagination Container */
    .coupon-pagination-container {
        display: flex;
        padding: 16px 0;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-radius: 0 0 8px 8px;
        position: relative;
    }

    /* Pagination Left - Page Info */
    .coupon-pagination-left {
        display: flex;
        width: 200px;
        align-items: flex-end;
        gap: 10px;
    }

    .coupon-pagination-info {
        color: var(--Greyscale-400, #6A7282);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    /* Pagination Middle - Buttons */
    .coupon-pagination-middle {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    /* Pagination Button Base */
    .coupon-pagination-btn {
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

    .coupon-pagination-btn:hover:not(:disabled) {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .coupon-pagination-btn:disabled {
        background: var(--Greyscale-100, #E5E7EB);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        cursor: not-allowed;
        opacity: 0.6;
    }

    /* Previous/Next Buttons */
    .coupon-pagination-prev,
    .coupon-pagination-next {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .coupon-pagination-prev:disabled {
        background: var(--Greyscale-100, #E5E7EB);
    }

    /* Page Number Buttons */
    .coupon-pagination-page {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .coupon-pagination-page.active {
        border: 1px solid var(--Primary-500---Base, #2D71F8);
        background: var(--Greyscale-0, #FFF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    .coupon-pagination-page:hover:not(.active) {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Pagination Ellipsis */
    .coupon-pagination-ellipsis {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        padding: 0 4px;
    }

    /* Pagination Right - Rows Per Page */
    .coupon-pagination-right {
        display: flex;
        align-items: center;
    }

    .coupon-pagination-rows {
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

    .coupon-pagination-rows:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .coupon-pagination-rows-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
    }

    .coupon-pagination-rows-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .coupon-pagination-rows-arrow svg {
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
    .coupon-pagination-rows-dropdown {
        position: absolute;
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 8px;
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        padding: 4px;
        min-width: 120px;
        z-index: 1000;
    }

    .coupon-pagination-rows-option {
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 6px;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .coupon-pagination-rows-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .coupon-pagination-rows-option.active {
        background: var(--Primary-50, #EFF6FF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    /* ==================== MOBILE CARDS STYLES ==================== */
    
    /* Mobile Cards Container */
    .coupon-cards-mobile {
        display: none;
        width: 100%;
        padding: 0;
        margin-top: 16px;
    }

    /* Mobile Card Item */
    .coupon-card-mobile {
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        border-left: none;
        border-right: none;
        border-radius: 0;
        margin-bottom: 0px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .coupon-card-mobile:first-child {
        border-top: 1px solid #e5e7eb;
    }

    /* Card Header */
    .coupon-card-header {
        display: flex;
        height: 56px;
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

    .coupon-card-header:hover {
        background: #f9fafb;
    }

    /* Coupon Icon */
    .coupon-card-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #EFF6FF;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .coupon-card-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Coupon Code in Header */
    .coupon-card-code {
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
        font-weight: 600;
        line-height: normal;
        letter-spacing: -0.14px;
        margin: 0;
    }

    /* Arrow Icon */
    .coupon-card-arrow {
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .coupon-card-header.expanded .coupon-card-arrow {
        transform: rotate(180deg);
    }

    /* Card Expandable Content */
    .coupon-card-content {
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

    .coupon-card-mobile.expanded .coupon-card-content {
        max-height: 1000px;
    }

    /* Data Row */
    .coupon-card-data-row {
        display: flex;
        min-width: 152px;
        padding: 16px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid #E5E7EB;
    }

    /* Label */
    .coupon-card-label {
        color: #6A7282;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
        flex-shrink: 0;
    }

    /* Data */
    .coupon-card-data {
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

    /* Badge Styles for Mobile Cards */
    .coupon-card-badge {
        display: inline-flex;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
    }

    .coupon-card-badge.badge-primary {
        background: #EFF6FF;
        color: #2D71F8;
    }

    .coupon-card-badge.badge-info {
        background: #E0F7FA;
        color: #00ACC1;
    }

    .coupon-card-badge.badge-success {
        background: #DCFCE7;
        color: #16A34A;
    }

    .coupon-card-badge.badge-danger {
        background: #FEE2E2;
        color: #DC2626;
    }

    /* Actions Row */
    .coupon-card-actions-row {
        display: flex;
        padding: 16px;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-bottom: 1px solid #E5E7EB;
        background: #FAFAFA;
    }

    .coupon-card-mobile:last-child .coupon-card-actions-row {
        border-bottom: none;
    }

    /* Action Button */
    .coupon-card-action-btn {
        display: flex;
        height: 36px;
        padding: 0 16px;
        justify-content: center;
        align-items: center;
        gap: 6px;
        border-radius: 8px;
        border: 1px solid #E5E7EB;
        background: #FFF;
        color: #030712;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .coupon-card-action-btn:hover {
        background: #F3F4F6;
    }

    .coupon-card-action-btn svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .coupon-card-action-edit {
        color: #030712;
    }

    .coupon-card-action-delete {
        color: #D54033;
        border-color: #FEE2E2;
    }

    .coupon-card-action-delete:hover {
        background: #FEF2F2;
    }

    /* ==================== MOBILE RESPONSIVE STYLES ==================== */
    
    @media screen and (max-width: 767px) {
        /* Show mobile cards, hide table */
        .coupon-cards-mobile { 
            display: block !important; 
            margin-left: -15px;
            margin-right: -15px;
            width: calc(100% + 30px);
            max-width: none;
            margin-top: 16px;
        }
        
        #coupon-table_wrapper { display: none !important; }
        .coupon-content-section .table-responsive { display: none !important; }
        .coupon-pagination-container { display: none !important; }
        
        .container-fluid {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        /* Page Header Mobile */
        .coupon-page-header {
            display: flex;
            padding: 16px 20px;
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }

        .coupon-page-title {
            font-size: 24px;
            margin-bottom: 4px;
        }

        .coupon-add-btn {
            width: 100%;
            height: 44px;
            border-radius: 10px;
        }

        /* Navigation Container Mobile */
        .coupon-nav-container {
            display: flex;
            padding: 0 20px 16px 20px;
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }

        .coupon-nav-right {
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 100%;
        }

        /* Search - Full Width */
        .coupon-nav-search {
            width: 100%;
            order: 1;
        }

        /* Show Row - Full Width */
        .coupon-show-row-container {
            width: 100%;
            order: 2;
        }

        .coupon-show-row-container .coupon-nav-dropdown-btn {
            width: 100%;
            justify-content: flex-start;
        }

        .coupon-show-row-container .coupon-nav-dropdown-text {
            flex: 1;
            text-align: left;
        }

        /* Export - Full Width */
        .coupon-export-container {
            width: 100%;
            order: 3;
        }

        .coupon-export-container .coupon-nav-dropdown-btn {
            width: 100%;
            justify-content: flex-start;
        }

        .coupon-export-container .coupon-nav-dropdown-text {
            flex: 1;
            text-align: left;
        }

        /* Dropdown menus on mobile - position relative to container */
        .coupon-show-row-dropdown,
        .coupon-export-dropdown {
            position: fixed;
            left: 20px;
            right: 20px;
            width: auto;
            max-height: 60vh;
            overflow-y: auto;
        }

        /* Modal adjustments for mobile */
        #create-modal .modal-dialog,
        #editModal .modal-dialog {
            margin: 10px;
            max-width: calc(100% - 20px);
        }

        #create-modal .modal-content,
        #editModal .modal-content {
            width: 100%;
        }

        .edit-modal-form-row {
            flex-direction: column;
            gap: 16px;
        }

        .edit-modal-form-row .form-group {
            height: auto;
        }
    }

    @media screen and (min-width: 768px) {
        .coupon-cards-mobile { display: none !important; }
    }
</style>
@endpush
