@extends('backend.layout.main') @section('content')

<x-success-message key="create_message" />
<x-success-message key="edit_message" />
<x-success-message key="import_message" />
<x-error-message key="not_permitted" />

<section style="padding:0;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">MENU</a>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">CUSTOMERS</span>
    </div>
    
    <div class="container-fluid">
        <!-- Main Customer Container -->
        <div class="customer-main-container">
            <!-- Customer Page Header Container -->
            <div class="customer-page-header">
                <div class="customer-page-header-content">
                    <h1 class="customer-page-title">Customers</h1>
                </div>
                @if(in_array("customers-add", $all_permission))
                    <button class="btn customer-add-btn" id="customer-add-btn" data-toggle="modal" data-target="#customer-modal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M4.16663 10H15.8333" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10 4.16666V15.8333" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Add Customer</span>
                    </button>
                    <a href="#" data-toggle="modal" data-target="#importCustomer" class="btn customer-import-btn" style="color: black;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M8 2V14M2 8H14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Import Customer
                    </a>
                @endif
            </div>
        
        <!-- Customer Navigation Container -->
        <div class="customer-nav-container">
            <div class="customer-nav-right">
                <!-- Search Input -->
                <div class="customer-nav-search">
                    <span class="customer-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="customer-nav-search-input" placeholder="Search by name or ID">
                </div>
                
                <!-- Show Row Dropdown -->
                <div class="customer-nav-dropdown customer-show-row-container">
                    <button class="customer-nav-dropdown-btn customer-nav-dropdown-btn-show" type="button" id="customer-show-row-btn">
                        <span class="customer-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="customer-nav-dropdown-text">Show Row</span>
                        <span class="customer-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Show Row Dropdown Menu -->
                    <div class="customer-show-row-dropdown" id="customer-show-row-dropdown">
                        <div class="customer-show-row-option" data-column="all">
                            <span class="customer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="customer-show-row-text">Show all</span>
                        </div>
                        <div class="customer-show-row-option" data-column="customer_group">
                            <span class="customer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="customer-show-row-text">Customer Group</span>
                        </div>
                        <div class="customer-show-row-option" data-column="customer_details">
                            <span class="customer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="customer-show-row-text">Customer Details</span>
                        </div>
                        <div class="customer-show-row-option" data-column="discount_plan">
                            <span class="customer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="customer-show-row-text">Discount Plan</span>
                        </div>
                        <div class="customer-show-row-option" data-column="reward_point">
                            <span class="customer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="customer-show-row-text">Reward Points</span>
                        </div>
                        <div class="customer-show-row-option" data-column="deposited_balance">
                            <span class="customer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="customer-show-row-text">Deposited Balance</span>
                        </div>
                        <div class="customer-show-row-option" data-column="total_due">
                            <span class="customer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="customer-show-row-text">Total Due</span>
                        </div>
                        <div class="customer-show-row-option" data-column="actions">
                            <span class="customer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="customer-show-row-text">Actions</span>
                        </div>
                    </div>
                </div>
                
                <!-- Export/Print List Dropdown -->
                <div class="customer-nav-dropdown customer-export-container">
                    <button class="customer-nav-dropdown-btn" type="button" id="customer-export-btn">
                        <span class="customer-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="customer-nav-dropdown-text">Export/Print List</span>
                        <span class="customer-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Export Dropdown Menu -->
                    <div class="customer-export-dropdown" id="customer-export-dropdown">
                        <div class="customer-export-option" data-export="pdf">
                            <span class="customer-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="customer-export-text">Export as .PDF</span>
                        </div>
                        <div class="customer-export-option" data-export="xlsx">
                            <span class="customer-export-icon">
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
                            <span class="customer-export-text">Export as .XLSX</span>
                        </div>
                        <div class="customer-export-option" data-export="csv">
                            <span class="customer-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                    <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                </svg>
                            </span>
                            <span class="customer-export-text">Export as .CSV</span>
                        </div>
                        <div class="customer-export-option" data-export="print">
                            <span class="customer-export-icon">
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
                            <span class="customer-export-text">Print Customer List</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
            <!-- Customer List Content -->
            <div class="customer-content-section" id="customer-list-content">
                <div class="customer-table-wrapper">
                    <div class="table-responsive">
                        <table id="customer-table" class="table customer-list modern-table" style="width: 100%">
                            <thead>
                                <tr>
                                    <th class="not-exported"></th>
                                    <th>{{__('db.Customer Group')}}</th>
                                    <th>{{__('db.Customer Details')}}</th>
                                    <th>{{__('db.Discount Plan')}}</th>
                                    <th>{{__('db.Reward Points')}}</th>
                                    <th>{{__('db.Deposited Balance')}}</th>
                                    <th>{{__('db.Total Due')}}</th>
                                    @foreach($custom_fields as $fieldName)
                                    <th>{{$fieldName}}</th>
                                    @endforeach
                                    <th class="not-exported">{{__('db.action')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination Container -->
                    <div class="customer-pagination-container">
                        <!-- Left: Page Info -->
                        <div class="customer-pagination-left">
                            <span class="customer-pagination-info">Page 1 of 1</span>
                        </div>
                        
                        <!-- Middle: Pagination Buttons -->
                        <div class="customer-pagination-middle">
                            <button class="customer-pagination-btn customer-pagination-prev" type="button" disabled>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                            <!-- Page numbers will be dynamically generated -->
                            <button class="customer-pagination-btn customer-pagination-next" type="button">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                        
                        <!-- Right: Rows Per Page -->
                        <div class="customer-pagination-right">
                            <div class="customer-pagination-rows">
                                <span class="customer-pagination-rows-text">10 data per row</span>
                                <span class="customer-pagination-rows-arrow">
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

<div id="importCustomer" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
      <div class="modal-content">
        {!! Form::open(['route' => 'customer.import', 'method' => 'post', 'files' => true]) !!}
        <div class="modal-header customer-import-modal-header">
          <h5 id="exampleModalLabel" class="modal-title customer-import-modal-title">{{__('db.Import Customers')}}</h5>
          <button type="button" data-dismiss="modal" aria-label="Close" class="close customer-import-close-btn">
            <span aria-hidden="true">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
          </button>
        </div>
        <div class="modal-body customer-import-modal-body">
          <!-- Upload CSV File Card -->
          <div class="customer-import-upload-card">
            <div class="customer-import-upload-content">
              <div class="customer-import-upload-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                  <path d="M28 6H4C3.73478 6 3.48043 6.10536 3.29289 6.29289C3.10536 6.48043 3 6.73478 3 7V24C3 24.5304 3.21071 25.0391 3.58579 25.4142C3.96086 25.7893 4.46957 26 5 26H27C27.5304 26 28.0391 25.7893 28.4142 25.4142C28.7893 25.0391 29 24.5304 29 24V7C29 6.73478 28.8946 6.48043 28.7071 6.29289C28.5196 6.10536 28.2652 6 28 6ZM5 14H10V18H5V14ZM12 14H27V18H12V14ZM27 8V12H5V8H27ZM5 20H10V24H5V20ZM27 24H12V20H27V24Z" fill="#707070"/>
                </svg>
              </div>
              <div class="customer-import-upload-info">
                <h6 class="customer-import-upload-title">Upload CSV file</h6>
                <ul class="customer-import-upload-instructions">
                  <li>Formats allowed is .CSV</li>
                  <li>Follow instructions below</li>
                </ul>
              </div>
            </div>
            <label for="customer-csv-file-input" class="customer-import-upload-btn">
              <span class="customer-import-upload-btn-text">Upload</span>
              {{Form::file('file', array('id' => 'customer-csv-file-input', 'name' => 'file', 'class' => 'customer-import-file-input','required', 'accept' => '.csv'))}}
            </label>
          </div>

          <!-- File Formatting Instructions -->
          <div class="customer-import-instructions-section">
            <h6 class="customer-import-instructions-title">File formatting instructions</h6>
            <ul class="customer-import-instructions-list">
              <li>The correct column order is (customer_group*, name*, company_name, email, phone_number*, address*, city*, state, postal_code, country)</li>
              <li>Download and modify the sample file below to make sure the .CSV file meet the requirements</li>
            </ul>
          </div>

          <!-- Download Sample CSV Card -->
          <div class="customer-import-download-card">
            <a href="sample_file/sample_customer.csv" class="customer-import-download-btn" download>
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M9.99967 14.1667V2.5" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                
                <path d="M16.6663 17.5002H3.33301" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M14.1662 10L9.9987 14.1675L5.83203 10" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <span>Download Sample CSV</span>
            </a>
          </div>

          <!-- Hidden Submit Button -->
          <input type="submit" value="submit" class="customer-import-submit-btn" id="submit-button" style="display: none;">
        </div>
        {!! Form::close() !!}
      </div>
    </div>
</div>

<!-- Add Customer Modal -->
<div id="customer-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">Add Customer</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <span aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </button>
            </div>
            <div class="modal-body" style="width: 100%; padding: 0;">
                {!! Form::open(['route' => 'customer.store', 'method' => 'post', 'files' => true]) !!}
                
                <!-- Form Fields Section -->
                <div class="customer-form-fields-section">
                    <!-- Row 1: Customer Group and Name -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="customer-group-label">Customer Group *</label>
                            <div class="customer-group-wrapper">
                                <select class="form-control selectpicker customer-group-select" name="customer_group_id" required data-live-search="true" data-live-search-style="begins" title="Select customer group">
                                    @foreach($lims_customer_group_all as $customer_group)
                                        <option value="{{$customer_group->id}}">{{$customer_group->name}}</option>
                                    @endforeach
                                </select>
                                <span class="customer-group-arrow">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="customer-name-label">name *</label>
                            <input type="text" name="customer_name" required class="form-control customer-name-input" placeholder="Enter customer name">
                        </div>
                    </div>
                    
                    <!-- Row 2: Company Name and Email -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="customer-company-label">Company Name</label>
                            <input type="text" name="company_name" class="form-control customer-company-input" placeholder="Enter company name">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="customer-email-label">Email</label>
                            <input type="email" name="email" class="form-control customer-email-input" placeholder="example@example.com">
                        </div>
                    </div>
                    
                    <!-- Row 3: Phone Number and Tax Number -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="customer-phone-label">Phone Number *</label>
                            <input type="text" name="phone_number" required class="form-control customer-phone-input" placeholder="Enter phone number">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="customer-tax-label">Tax Number</label>
                            <input type="text" name="tax_no" class="form-control customer-tax-input" placeholder="Enter tax number">
                        </div>
                    </div>
                    
                    <!-- Row 4: Address and City -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="customer-address-label">Address</label>
                            <input type="text" name="address" class="form-control customer-address-input" placeholder="Enter address">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="customer-city-label">City</label>
                            <input type="text" name="city" class="form-control customer-city-input" placeholder="Enter city">
                        </div>
                    </div>
                    
                    <!-- Row 5: State and Postal Code -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="customer-state-label">State</label>
                            <input type="text" name="state" class="form-control customer-state-input" placeholder="Enter state">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="customer-postal-label">Postal Code</label>
                            <input type="text" name="postal_code" class="form-control customer-postal-input" placeholder="Enter postal code">
                        </div>
                    </div>
                    
                    <!-- Row 6: Country -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="customer-country-label">Country</label>
                            <input type="text" name="country" class="form-control customer-country-input" placeholder="Enter country">
                        </div>
                    </div>
                </div>

                <!-- Submit Button Section -->
                <div class="customer-submit-btn-container">
                    <input type="hidden" name="pos" value="0">
                    <button type="submit" class="customer-submit-btn">Add New Customer</button>
                </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>

<!-- Edit Customer Modal -->
<div id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">Update Customer</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <span aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </button>
            </div>
            <div class="modal-body" style="width: 100%; padding: 0;">
                {!! Form::open(['route' => ['customer.update', 1], 'method' => 'put', 'files' => true]) !!}
                <input type="hidden" name="customer_id">
                
                <!-- Form Fields Section -->
                <div class="customer-form-fields-section">
                    <!-- Row 1: Customer Group and Name -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="customer-group-label">Customer Group *</label>
                            <div class="customer-group-wrapper">
                                <select class="form-control selectpicker customer-group-select" name="customer_group_id" required data-live-search="true" data-live-search-style="begins" title="Select customer group">
                                    @foreach($lims_customer_group_all as $customer_group)
                                        <option value="{{$customer_group->id}}">{{$customer_group->name}}</option>
                                    @endforeach
                                </select>
                                <span class="customer-group-arrow">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="customer-name-label">name *</label>
                            <input type="text" name="customer_name" required class="form-control customer-name-input" placeholder="Enter customer name">
                        </div>
                    </div>
                    
                    <!-- Row 2: Company Name and Email -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="customer-company-label">Company Name</label>
                            <input type="text" name="company_name" class="form-control customer-company-input" placeholder="Enter company name">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="customer-email-label">Email</label>
                            <input type="email" name="email" class="form-control customer-email-input" placeholder="example@example.com">
                        </div>
                    </div>
                    
                    <!-- Row 3: Phone Number and Tax Number -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="customer-phone-label">Phone Number *</label>
                            <input type="text" name="phone_number" required class="form-control customer-phone-input" placeholder="Enter phone number">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="customer-tax-label">Tax Number</label>
                            <input type="text" name="tax_no" class="form-control customer-tax-input" placeholder="Enter tax number">
                        </div>
                    </div>
                    
                    <!-- Row 4: Address and City -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="customer-address-label">{{__('db.Address')}}</label>
                            <input type="text" name="address" class="form-control customer-address-input" placeholder="Enter address">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="customer-city-label">{{__('db.City')}}</label>
                            <input type="text" name="city" class="form-control customer-city-input" placeholder="Enter city">
                        </div>
                    </div>
                    
                    <!-- Row 5: State and Postal Code -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="customer-state-label">{{__('db.State')}}</label>
                            <input type="text" name="state" class="form-control customer-state-input" placeholder="Enter state">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="customer-postal-label">{{__('db.Postal Code')}}</label>
                            <input type="text" name="postal_code" class="form-control customer-postal-input" placeholder="Enter postal code">
                        </div>
                    </div>
                    
                    <!-- Row 6: Country -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="customer-country-label">{{__('db.Country')}}</label>
                            <input type="text" name="country" class="form-control customer-country-input" placeholder="Enter country">
                        </div>
                    </div>
                </div>

                <!-- Submit Button Section -->
                <div class="customer-submit-btn-container">
                    <input type="hidden" name="pos" value="0">
                    <button type="submit" class="customer-submit-btn">{{__('Save Changes')}}</button>
                </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>

<!-- Delete Customer Confirmation Modal -->
<div id="deleteCustomerModal" tabindex="-1" role="dialog" aria-labelledby="deleteCustomerModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content delete-customer-modal-content">
            <!-- Header -->
            <div class="delete-customer-modal-header">
                <button type="button" class="delete-customer-modal-close" data-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <!-- Bottom Content -->
            <div class="delete-customer-modal-body">
                <!-- Delete Icon -->
                <div class="delete-customer-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80" fill="none">
                        <path d="M47.5 4.42578C49.6415 4.42578 51.6957 5.27576 53.21 6.79004C54.7242 8.30431 55.5742 10.3585 55.5742 12.5V14.4258L67.5 14.4258C68.3154 14.4258 69.0972 14.7496 69.6738 15.3262C70.2504 15.9028 70.5742 16.6846 70.5742 17.5C70.5742 18.3154 70.2504 19.0972 69.6738 19.6738C69.0972 20.2504 68.3154 20.5742 67.5 20.5742H65.5742V65C65.5742 66.4785 64.9868 67.896 63.9414 68.9414C62.896 69.9868 61.4785 70.5742 60 70.5742H20C18.5215 70.5742 17.104 69.9868 16.0586 68.9414C15.0132 67.896 14.4258 66.4785 14.4258 65L14.4258 20.5742H12.5C11.6846 20.5742 10.9028 20.2504 10.3262 19.6738C9.74958 19.0972 9.42578 18.3154 9.42578 17.5L9.42969 17.3477C9.46737 16.5877 9.78559 15.8668 10.3262 15.3262C10.9028 14.7496 11.6846 14.4258 12.5 14.4258H24.4258V12.5C24.4258 10.3585 25.2758 8.30432 26.79 6.79004C28.3043 5.27576 30.3585 4.42578 32.5 4.42578L47.5 4.42578ZM32.5 30.5742C31.9893 30.5742 31.4998 30.7776 31.1387 31.1387C30.7776 31.4998 30.5742 31.9893 30.5742 32.5L30.5742 52.5C30.5742 53.0107 30.7776 53.5002 31.1387 53.8613C31.4998 54.2224 31.9893 54.4258 32.5 54.4258C33.0107 54.4258 33.5002 54.2224 33.8613 53.8613C34.2224 53.5002 34.4258 53.0107 34.4258 52.5V32.5C34.4258 31.9893 34.2224 31.4998 33.8613 31.1387C33.5002 30.7776 33.0107 30.5742 32.5 30.5742ZM47.5 30.5742C46.9893 30.5742 46.4998 30.7776 46.1387 31.1387C45.7776 31.4998 45.5742 31.9893 45.5742 32.5V52.5C45.5742 53.0107 45.7776 53.5002 46.1387 53.8613C46.4998 54.2224 46.9893 54.4258 47.5 54.4258C48.0107 54.4258 48.5002 54.2224 48.8613 53.8613C49.2224 53.5002 49.4258 53.0107 49.4258 52.5V32.5C49.4258 31.9893 49.2224 31.4998 48.8613 31.1387C48.5002 30.7776 48.0107 30.5742 47.5 30.5742ZM32.5 10.5742C31.9893 10.5742 31.4998 10.7776 31.1387 11.1387C30.7776 11.4998 30.5742 11.9893 30.5742 12.5V14.4258H49.4258V12.5C49.4258 11.9893 49.2224 11.4998 48.8613 11.1387C48.5002 10.7776 48.0107 10.5742 47.5 10.5742L32.5 10.5742Z" fill="#D54033" stroke="white" stroke-width="1.14914"/>
                    </svg>
                </div>
                
                <!-- Title -->
                <h3 class="delete-customer-title">Delete Customer</h3>
                
                <!-- Description -->
                <p class="delete-customer-description">This action is irreversible.<br>Are you sure you want to delete this customer?</p>
                
                <!-- Customer Info Container -->
                <div class="delete-customer-info-container">
                    <!-- Customer Name Row -->
                    <div class="delete-customer-info-row">
                        <span class="delete-customer-info-label">Customer Name</span>
                        <span class="delete-customer-info-value-text" id="delete-customer-name"></span>
                    </div>
                    
                    <!-- Phone Number Row -->
                    <div class="delete-customer-info-row">
                        <span class="delete-customer-info-label">Phone Number</span>
                        <span class="delete-customer-info-value-text" id="delete-customer-phone"></span>
                    </div>
                    
                    <!-- Email Row -->
                    <div class="delete-customer-info-row">
                        <span class="delete-customer-info-label">Email</span>
                        <span class="delete-customer-info-value-text" id="delete-customer-email"></span>
                    </div>
                </div>
                
                <!-- Buttons Container -->
                <div class="delete-customer-buttons">
                    <button type="button" class="delete-customer-cancel-btn" data-dismiss="modal">Cancel</button>
                    <button type="button" class="delete-customer-delete-btn" id="delete-customer-confirm-btn">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="clearDueModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
      <div class="modal-content">
        {!! Form::open(['route' => 'customer.clearDue', 'method' => 'post', 'class' => 'clear-due-form']) !!}
        <div class="modal-header">
          <h5 id="exampleModalLabel" class="modal-title">{{__('db.Clear Due')}}</h5>
          <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
        </div>
        <div class="modal-body">
            <p class="italic">
                <small>{{__('db.The field labels marked with * are required input fields')}}.</small>
            </p>
            <div class="row">
                <input type="hidden" name="customer_id">
                <input type="hidden" name="balance">
                <div class="col-md-6">
                    <label>{{__('db.Recieved Amount')}} *</label>
                    <input type="text" name="paying_amount" class="form-control numkey" step="any" required>
                </div>
                <div class="col-md-6">
                    <label>{{__('db.Paying Amount')}} *</label>
                    <input type="text" id="p_amount" name="amount" class="form-control"  step="any" required>
                </div>
                <div class="col-md-6 mt-1">
                    <label>{{__('db.Change')}} : </label>
                    <p class="change ml-2">{{number_format(0, $general_setting->decimal, '.', '')}}</p>
                </div>
                <div class="col-md-6 mt-1">
                    <label>{{__('db.Paid By')}}</label>
                    <select name="paid_by_id" class="form-control">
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
            <input type="submit" value="{{__('db.submit')}}" class="btn btn-primary" id="submit-button">
        </div>
        {!! Form::close() !!}
      </div>
    </div>
</div>

<div id="depositModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
      <div class="modal-content">
        {!! Form::open(['route' => 'customer.addDeposit', 'method' => 'post']) !!}
        <div class="modal-header">
          <h5 id="exampleModalLabel" class="modal-title">{{__('db.Add Deposit')}}</h5>
          <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
        </div>
        <div class="modal-body">
          <p class="italic"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
            <div class="form-group">
                <input type="hidden" name="customer_id">
                <label>{{__('db.Amount')}} *</label>
                <input type="number" name="amount" step="any" class="form-control" required>
            </div>
            <div class="form-group">
                <label>{{__('db.Note')}}</label>
                <textarea name="note" rows="4" class="form-control"></textarea>
            </div>
            <input type="submit" value="{{__('db.submit')}}" class="btn btn-primary" id="submit-button">
        </div>
        {!! Form::close() !!}
      </div>
    </div>
</div>

<div id="pointModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
      <div class="modal-content">
        {!! Form::open(['route' => 'customer.addPoint', 'method' => 'post']) !!}
        <div class="modal-header">
          <h5 id="exampleModalLabel" class="modal-title">{{__('db.Add Point')}}</h5>
          <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
        </div>
        <div class="modal-body">
          <p class="italic"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
            <div class="form-group">
                <input type="hidden" name="customer_id">
                <label>{{__('db.Points')}} *</label>
                <input type="number" name="points" step="any" class="form-control" required>
            </div>
            <input type="submit" value="{{__('db.submit')}}" class="btn btn-primary" id="submit-button">
        </div>
        {!! Form::close() !!}
      </div>
    </div>
</div>

<div id="view-deposit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.All Deposit')}}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                <table class="table table-hover deposit-list">
                    <thead>
                        <tr>
                            <th>{{__('db.date')}}</th>
                            <th>{{__('db.Amount')}}</th>
                            <th>{{__('db.Note')}}</th>
                            <th>{{__('db.Created By')}}</th>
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

<div id="edit-deposit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Update Deposit')}}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                {!! Form::open(['route' => 'customer.updateDeposit', 'method' => 'post']) !!}
                    <div class="form-group">
                        <label>{{__('db.Amount')}} *</label>
                        <input type="number" name="amount" step="any" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>{{__('db.Note')}}</label>
                        <textarea name="note" rows="4" class="form-control"></textarea>
                    </div>
                    <input type="hidden" name="deposit_id">
                    <button type="submit" class="btn btn-primary">{{__('db.update')}}</button>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>

@push('css')
<style>
    /* Main Customer Container */
    .customer-main-container {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        align-self: stretch;
        border-radius: 12px;
        background: var(--Greyscale-0, #FFF);
        width: 100%;
    }

    /* Customer Page Header Container */
    .customer-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
    }

    /* Customer Page Header Content */
    .customer-page-header-content {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 8px;
        flex: 1 0 0;
        align-self: stretch;
    }

    #customer-table_wrapper{
        margin:0 !important;
        width: 100% !important;
        padding: 0 !important;
    }
    
    #customer-table_wrapper .dataTables_scroll {
        width: 100% !important;
    }
    
    #customer-table_wrapper .dataTables_scrollBody {
        width: 100% !important;
    }

    /* Customer Page Title */
    .customer-page-title {
        align-self: stretch;
        color: var(--text-black-900, #000);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 28px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.56px;
        margin: 0;
    }

    /* Customer Add Button */
    .customer-add-btn {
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

    .customer-add-btn svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .customer-add-btn span {
        color: var(--Greyscale-0, #FFF);
        text-align: center;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .customer-add-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
    }

    /* Customer Import Button */
    .customer-import-btn {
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
        white-space: nowrap;
        text-decoration: none;
    }

    .customer-import-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
        text-decoration: none;
        color: var(--Greyscale-900, #030712);
    }

    /* Customer Import Modal Styles */
    #importCustomer.modal {
        display: none;
    }

    #importCustomer.modal.show {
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

    #importCustomer.modal.fade:not(.show) {
        display: none !important;
    }

    #importCustomer .modal-dialog {
        max-width: 656px;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
    }

    #importCustomer .modal-content {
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

    .customer-import-modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .customer-import-modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    .customer-import-close-btn {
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

    .customer-import-close-btn:hover {
        opacity: 0.7;
    }

    .customer-import-modal-body {
        display: flex;
        padding: 24px;
        flex-direction: column;
        align-items: flex-start;
        gap: 24px;
        align-self: stretch;
    }

    /* Upload CSV File Card */
    .customer-import-upload-card {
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

    .customer-import-upload-content {
        display: flex;
        align-items: center;
        gap: 16px;
        flex: 1 0 0;
    }

    .customer-import-upload-icon {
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

    .customer-import-upload-icon svg {
        width: 32px;
        height: 32px;
    }

    .customer-import-upload-info {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
        flex: 1 0 0;
    }

    .customer-import-upload-title {
        color: var(--Greyscale-800, #161924);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.16px;
        margin: 0;
    }

    .customer-import-upload-instructions {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 4px;
        width: 233px;
    }

    .customer-import-upload-instructions li {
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

    .customer-import-upload-instructions li::before {
        content: "•";
        position: absolute;
        left: 0;
        color: var(--Greyscale-600, #5A5C66);
    }

    .customer-import-upload-btn {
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

    .customer-import-upload-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-300, #9CA3AF);
        text-decoration: none;
        color: var(--Greyscale-900, #030712);
    }

    .customer-import-file-input {
        position: absolute;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        top: 0;
        left: 0;
    }

    /* File Formatting Instructions Section */
    .customer-import-instructions-section {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        align-self: stretch;
    }

    .customer-import-instructions-title {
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

    .customer-import-instructions-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
        align-self: stretch;
    }

    .customer-import-instructions-list li {
        color: var(--Greyscale-400, #6A7282);
        font-family: Inter, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        position: relative;
        padding-left: 16px;
    }

    .customer-import-instructions-list li::before {
        content: "•";
        position: absolute;
        left: 0;
        color: var(--Greyscale-400, #6A7282);
    }

    /* Download Sample CSV Card */
    .customer-import-download-card {
        display: flex;
        padding: 24px;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 24px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .customer-import-download-btn {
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

    .customer-import-download-btn:hover {
        opacity: 0.7;
        text-decoration: none;
        color: var(--Greyscale-900, #030712);
    }

    .customer-import-download-btn svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    /* Customer Navigation Container */
    .customer-nav-container {
        display: flex;
        padding: 0 20px 16px 20px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
    }

    /* Customer Navigation Right Side */
    .customer-nav-right {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-left: auto;
    }

    /* Customer Navigation Dropdown Container */
    .customer-nav-dropdown {
        position: relative;
    }

    /* Customer Navigation Dropdown Button */
    .customer-nav-dropdown-btn {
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

    .customer-nav-dropdown-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    /* Customer Navigation Search Container */
    .customer-nav-search {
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

    .customer-nav-search-input {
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

    .customer-nav-search-input::placeholder {
        color: var(--Greyscale-300, #99A1AF);
    }

    /* Show Row and Export Dropdowns - Same as employee */
    .customer-show-row-dropdown,
    .customer-export-dropdown {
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

    .customer-export-dropdown {
        width: 202px;
    }

    .customer-show-row-dropdown.show,
    .customer-export-dropdown.show {
        display: flex;
    }

    .customer-show-row-option,
    .customer-export-option {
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

    .customer-show-row-text {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        flex: 1;
    }

    .customer-show-row-option:hover,
    .customer-export-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Export Icon */
    .customer-export-icon {
        display: flex;
        width: 16px;
        height: 16px;
        padding: 2px 2.667px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .customer-export-icon svg {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
    }

    /* Export Text */
    .customer-export-text {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    .customer-show-row-checkmark {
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

    .customer-show-row-option.unchecked .customer-show-row-checkmark {
        background: var(--Greyscale-200, #D1D5DB);
    }

    .customer-show-row-option.unchecked .customer-show-row-checkmark svg {
        display: none;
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
        padding: 14px 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        font-size: 14px;
        color: #374151;
        vertical-align: middle;
    }

    .modern-table tbody tr:hover {
        background: #f9fafb;
    }

    /* Customer Action Menu - Same as employee */
    .customer-action-menu-container {
        position: relative;
        display: inline-block;
        z-index: 1;
    }

    .customer-action-menu-btn {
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

    .customer-action-menu-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .customer-action-menu-dropdown {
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

    .customer-action-menu-dropdown.show {
        display: flex;
    }

    .customer-action-menu-option {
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

    .customer-action-menu-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Customer Modal Styling - Same as employee */
    .modal-backdrop.customer-modal-backdrop {
        background: var(--Overlay, rgba(10, 10, 10, 0.40));
        backdrop-filter: blur(8px);
    }

    /* Import Customer Modal Backdrop - Only apply when import modal is open */
    body.modal-open .modal-backdrop.show {
        background: var(--Overlay, rgba(10, 10, 10, 0.20));
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
    }
    
    /* Only apply special backdrop styling when import modal is the active one */
    body:has(#importCustomer.show) .modal-backdrop.show {
        background: var(--Overlay, rgba(10, 10, 10, 0.20)) !important;
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
    }

    /* Customer and Edit Modal Centering */
    #customer-modal .modal-dialog,
    #editModal .modal-dialog {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: calc(100% - 1rem);
        margin: 0.5rem auto;
        height: auto;
    }

    #customer-modal .modal-content,
    #editModal .modal-content {
        display: flex;
        width: 656px;
        flex-direction: column;
        align-items: flex-start;
        flex-shrink: 0;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        margin: 0;
        position: relative;
    }

    #customer-modal .modal-header,
    #editModal .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    #customer-modal .modal-title,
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

    #customer-modal .modal-header .close,
    #editModal .modal-header .close {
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

    /* Customer Form Fields Section */
    .customer-form-fields-section {
        padding: 24px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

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
        flex: 1 1 0;
        min-width: 0;
        width: 50%;
        margin-bottom: 0;
    }

    /* Customer Input Labels */
    .customer-group-label,
    .customer-name-label,
    .customer-company-label,
    .customer-email-label,
    .customer-phone-label,
    .customer-tax-label,
    .customer-address-label,
    .customer-city-label,
    .customer-state-label,
    .customer-postal-label,
    .customer-country-label {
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

    /* Customer Inputs */
    .customer-name-input,
    .customer-company-input,
    .customer-email-input,
    .customer-phone-input,
    .customer-tax-input,
    .customer-address-input,
    .customer-city-input,
    .customer-state-input,
    .customer-postal-input,
    .customer-country-input {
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
        box-sizing: border-box;
    }

    .customer-name-input:focus,
    .customer-company-input:focus,
    .customer-email-input:focus,
    .customer-phone-input:focus,
    .customer-tax-input:focus,
    .customer-address-input:focus,
    .customer-city-input:focus,
    .customer-state-input:focus,
    .customer-postal-input:focus,
    .customer-country-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Customer Group Select Wrapper */
    .customer-group-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
        box-sizing: border-box;
    }

    .customer-group-wrapper .bootstrap-select {
        width: 100% !important;
        border: none !important;
    }

    .customer-group-wrapper .bootstrap-select > .dropdown-toggle {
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

    /* Hide default bootstrap-select caret/arrow */
    .customer-group-wrapper .bootstrap-select > .dropdown-toggle::after,
    .customer-group-wrapper .bootstrap-select > .dropdown-toggle .caret {
        display: none !important;
    }

    .customer-group-arrow {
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

    /* Customer Submit Button */
    .customer-submit-btn-container {
        display: flex;
        padding: 24px;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
        margin: 0;
    }

    .customer-submit-btn {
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
        cursor: pointer;
    }

    .customer-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    /* Delete Customer Modal - Same as employee */
    #deleteCustomerModal .modal-dialog {
        max-width: 620px;
        margin: auto;
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }

    .delete-customer-modal-content {
        display: flex;
        width: 620px;
        flex-direction: column;
        align-items: center;
        flex-shrink: 0;
        border-radius: 16px;
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .delete-customer-modal-header {
        display: flex;
        padding: 24px;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        align-self: stretch;
    }

    .delete-customer-modal-close {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        background: transparent;
        border: none;
        cursor: pointer;
        padding: 0;
        opacity: 1;
    }

    .delete-customer-modal-body {
        display: flex;
        padding: 0 48px 40px 48px;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 32px;
        align-self: stretch;
    }

    .delete-customer-icon {
        width: 80px;
        height: 80px;
        aspect-ratio: 1/1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .delete-customer-title {
        width: 342px;
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 28px;
        font-style: normal;
        font-weight: 600;
        line-height: 120%;
        letter-spacing: -0.56px;
        margin: 0;
    }

    .delete-customer-description {
        align-self: stretch;
        color: var(--Greyscale-600, #364153);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: -0.16px;
        margin: 0;
    }

    .delete-customer-info-container {
        display: flex;
        padding: 24px 0;
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .delete-customer-info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
    }

    .delete-customer-info-label {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.16px;
    }

    .delete-customer-info-value-text {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        overflow: hidden;
        color: var(--Greyscale-900, #030712);
        text-overflow: ellipsis;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.14px;
        text-align: right;
    }

    .delete-customer-buttons {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    .delete-customer-cancel-btn {
        display: flex;
        height: 48px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        flex: 1 0 0;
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
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .delete-customer-cancel-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .delete-customer-delete-btn {
        display: flex;
        height: 48px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        flex: 1 0 0;
        border-radius: 12px;
        border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
        background: var(--Alert-Error-100, #D54033);
        box-shadow: 0 0 0 1px #D54033, 0 0 0 2px #B22E23, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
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

    .delete-customer-delete-btn:hover {
        background: #c0392b;
        box-shadow: 0 0 0 1px #c0392b, 0 0 0 2px #a93226, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    /* Customer Content Section */
    .customer-content-section {
        display: flex;
        height: 634px;
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
        width: 100%;
        padding: 0;
    }

    /* Customer Table Wrapper */
    .customer-table-wrapper {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-self: stretch;
    }

    .customer-table-wrapper .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .customer-table-wrapper .modern-table {
        width: 100%;
        margin: 0;
        min-width: 100%;
    }

    /* Pagination - Same as employee */
    .customer-pagination-container {
        display: flex;
        padding: 16px 0;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-radius: 0 0 8px 8px;
        position: relative;
    }

    .customer-pagination-left {
        display: flex;
        width: 200px;
        align-items: flex-end;
        gap: 10px;
    }

    .customer-pagination-info {
        color: var(--Greyscale-400, #6A7282);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .customer-pagination-middle {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    .customer-pagination-btn {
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

    .customer-pagination-btn:hover:not(:disabled) {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .customer-pagination-btn:disabled {
        background: var(--Greyscale-100, #E5E7EB);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        cursor: not-allowed;
        opacity: 0.6;
    }

    .customer-pagination-page {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .customer-pagination-page.active {
        border: 1px solid var(--Primary-500---Base, #2D71F8);
        background: var(--Greyscale-0, #FFF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    .customer-pagination-right {
        display: flex;
        align-items: center;
    }

    .customer-pagination-rows {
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

    .customer-pagination-rows:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .customer-pagination-rows-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
    }

    /* Hide default DataTables elements */
    .dataTables_wrapper .dataTables_filter {
        display: none !important;
    }

    .dataTables_wrapper .dataTables_length {
        display: none !important;
    }

    .dataTables_wrapper .dataTables_info {
        display: none !important;
    }

    .dataTables_wrapper .dataTables_paginate {
        display: none !important;
    }

    .dataTables_wrapper .dt-buttons {
        display: none !important;
    }

    .dataTables_wrapper .btn-group {
        display: none !important;
    }

    .dataTables_wrapper .dt-button-collection {
        display: none !important;
    }

    /* Pagination Ellipsis */
    .customer-pagination-ellipsis {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        padding: 0 4px;
    }

    /* Rows Per Page Dropdown */
    .customer-pagination-rows-dropdown {
        position: absolute;
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 8px;
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        padding: 4px;
        min-width: 120px;
        z-index: 1000;
    }

    .customer-pagination-rows-option {
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 6px;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .customer-pagination-rows-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .customer-pagination-rows-option.active {
        background: var(--Primary-50, #EFF6FF);
        color: var(--Primary-500---Base, #2D71F8);
    }
</style>
@endpush

@endsection

@push('scripts')
<script type="text/javascript">
    $("ul#people").siblings('a').attr('aria-expanded','true');
    $("ul#people").addClass("show");
    $("ul#people #customer-list-menu").addClass("active");

    function confirmDelete() {
      if (confirm("Are you sure want to delete?")) {
          return true;
      }
      return false;
    }

    var customer_id = [];
    var user_verified = <?php echo json_encode(env('USER_VERIFIED')) ?>;
    var all_permission = <?php echo json_encode($all_permission) ?>;
    @if($lims_reward_point_setting_data)
        var reward_point_setting = <?php echo json_encode($lims_reward_point_setting_data) ?>;
    @endif

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

  $(document).on("click", ".deposit", function() {
        var id = $(this).data('id').toString();
        $("#depositModal input[name='customer_id']").val(id);
  });

  $(document).on("click", ".point", function() {
        var id = $(this).data('id').toString();
        $("#pointModal input[name='customer_id']").val(id);
  });

  $(document).on("click", ".clear-due", function() {
        var id = $(this).data('id').toString();
        // console.log(id);
        $("#clearDueModal input[name='customer_id']").val(id);
        $("#cheque").hide();
        $(".gift-card").hide();
        $(".card-element").hide();
        $('select[name="paid_by_id"]').val(1);
        $('.selectpicker').selectpicker('refresh');
        rowindex = $(this).closest('tr').index();
        // deposit = $('table.customer-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.deposit').text();
        deposit = $('table.customer-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('td:nth-child(6)').text();
        var sale_id = $(this).data('id').toString();
        var balance = $('table.customer-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('td:nth-child(7)').text();
        balance = parseFloat(balance.replace(/,/g, ''));
        $('input[name="paying_amount"]').val(balance);
        $('#clearDueModal input[name="balance"]').val(balance);
        $('#p_amount').val(balance);
        // $('input[name="sale_id"]').val(sale_id);
  });

    $('select[name="paid_by_id"]').on("change", function() {
        var id = $(this).val();

        // Hide received amount and change if paid_by_id is not 1 (Cash)
        if (id != 1) {
            $('input[name="paying_amount"]').val($('#p_amount').val());
            $('input[name="paying_amount"]').closest('.col-md-6').hide();
            $('.change').closest('.col-md-6').hide();
        } else {
            $('input[name="paying_amount"]').closest('.col-md-6').show();
            $('.change').closest('.col-md-6').show();
        }

        $('input[name="cheque_no"]').attr('required', false);
        $('#clearDueModal select[name="gift_card_id"]').attr('required', false);
        $(".clear-due-form").off("submit");
        // console.log($('select[name="paid_by_id"]').val(), id);
        if(id == 2){
            $(".gift-card").show();
            $(".card-element").hide();
            $("#cheque").hide();
            $('#clearDueModal select[name="gift_card_id"]').attr('required', true);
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
                if($('#p_amount').val() > parseFloat(deposit))
                    alert('Amount exceeds customer deposit! Customer deposit : ' + deposit);
            }
            else if(id==7) {
                pointCalculation($('#p_amount').val());
            }
        }
    });

    $(document).ready(function() {
        $('select[name="paid_by_id"]').trigger("change");

        // Function to show toast notifications
        function showToast(message, type) {
            type = type || 'success';
            var alertClass = type === 'error' ? 'alert-danger' : 'alert-success';
            var $alert = $('<div class="alert ' + alertClass + ' alert-dismissible text-center" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">' +
                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                '<span aria-hidden="true">&times;</span>' +
                '</button>' + message + '</div>');

            $('body').append($alert);

            setTimeout(function() {
                $alert.fadeOut(500, function() {
                    $(this).remove();
                });
            }, 5000);
        }

        // Function to initialize customer group selectpicker properly
        function initCustomerGroupSelectpicker($select) {
            // Destroy existing selectpicker if it exists to avoid conflicts
            if ($select.data('selectpicker')) {
                $select.selectpicker('destroy');
            }

            // Initialize selectpicker with proper options
            $select.selectpicker({
                liveSearch: true,
                liveSearchStyle: 'begins',
                title: 'Select customer group',
                style: 'btn-default',
                size: false
            });
        }
        
        // Add blur backdrop class when customer modal is shown
        $('#customer-modal').on('shown.bs.modal', function() {
            $('.modal-backdrop').addClass('customer-modal-backdrop');

            // Initialize customer group selectpicker
            var $select = $('#customer-modal .customer-group-select');
            initCustomerGroupSelectpicker($select);
        });
        
        $('#customer-modal').on('hidden.bs.modal', function() {
            $('.modal-backdrop').removeClass('customer-modal-backdrop');
            $('#customer-modal form')[0].reset();

            // Reset selectpicker value
            var $select = $('#customer-modal .customer-group-select');
            if ($select.data('selectpicker')) {
                $select.selectpicker('val', '');
                $select.selectpicker('refresh');
            }
        });

        // AJAX form submission for Add Customer modal
        $('#customer-modal form').on('submit', function(e) {
            e.preventDefault();

            var $form = $(this);
            var $submitBtn = $form.find('.customer-submit-btn');
            var formData = new FormData(this);

            // Disable submit button to prevent double submission
            $submitBtn.prop('disabled', true).text('Creating...');

            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    // Check if response is JSON (from POS) or redirect response
                    if (typeof response === 'object' && response.id) {
                        // POS response - shouldn't happen with pos=0
                        showToast('Customer created successfully!', 'success');
                        $('#customer-modal').modal('hide');
                        location.reload();
                    } else {
                        // Success - reload page to show success message
                        location.reload();
                    }
                },
                error: function(xhr) {
                    $submitBtn.prop('disabled', false).text('Add New Customer');

                    if (xhr.status === 422) {
                        // Validation errors
                        var errors = xhr.responseJSON.errors;
                        var errorMessages = [];

                        // Collect all error messages
                        $.each(errors, function(field, messages) {
                            $.each(messages, function(index, message) {
                                errorMessages.push(message);
                            });
                        });

                        // Show first error or combined errors
                        if (errorMessages.length > 0) {
                            showToast(errorMessages.join('<br>'), 'error');
                        }
                    } else if (xhr.status === 500) {
                        showToast('Server error occurred. Please try again.', 'error');
                    } else {
                        showToast('An error occurred. Please try again.', 'error');
                    }
                }
            });
        });

        // Edit Modal backdrop blur
        $('#editModal').on('shown.bs.modal', function() {
            $('.modal-backdrop').addClass('customer-modal-backdrop');
            
            // Ensure customer group selectpicker is properly initialized
            var $select = $('#editModal .customer-group-select');
            if ($select.length) {
                setTimeout(function() {
                    initCustomerGroupSelectpicker($select);
                }, 100);
            }
            
            // Initialize other selectpickers in edit modal
            $('#editModal .selectpicker').not('.customer-group-select').each(function() {
                var $thisSelect = $(this);
                if ($thisSelect.data('selectpicker')) {
                    $thisSelect.selectpicker('destroy');
                }
                setTimeout(function() {
                    $thisSelect.selectpicker({
                        style: 'btn-default',
                        size: false
                    });
                }, 100);
            });
        });
        
        $('#editModal').on('hidden.bs.modal', function() {
            $('.modal-backdrop').removeClass('customer-modal-backdrop');
            // Reset form
            $('#editModal form')[0].reset();

            // Reset selectpicker value
            var $select = $('#editModal .customer-group-select');
            if ($select.data('selectpicker')) {
                $select.selectpicker('val', '');
                $select.selectpicker('refresh');
            }
        });
        
        // Delete Modal backdrop blur
        $('#deleteCustomerModal').on('shown.bs.modal', function() {
            $('.modal-backdrop').addClass('customer-modal-backdrop');
        });
        
        $('#deleteCustomerModal').on('hidden.bs.modal', function() {
            $('.modal-backdrop').removeClass('customer-modal-backdrop');
        });
        
        // Import Customer Modal - Handle backdrop and centering
        $('#importCustomer').on('shown.bs.modal', function() {
            $('.modal-backdrop').css({
                'background': 'rgba(10, 10, 10, 0.20)',
                'backdrop-filter': 'blur(4px)',
                '-webkit-backdrop-filter': 'blur(4px)'
            });
        });
        
        // Reset backdrop when import modal is hidden
        $('#importCustomer').on('hidden.bs.modal', function() {
            $('.modal-backdrop').css({
                'background': '',
                'backdrop-filter': '',
                '-webkit-backdrop-filter': ''
            });
        });
        
        // Import Customer Modal - Handle file selection
        $('#customer-csv-file-input').on('change', function(e) {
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
                $('.customer-import-upload-btn-text').text(fileName.length > 20 ? fileName.substring(0, 20) + '...' : fileName);
                
                // Auto-submit form when file is selected
                setTimeout(function() {
                    var form = $('#importCustomer form')[0];
                    if (form.checkValidity()) {
                        form.submit();
                    } else {
                        form.reportValidity();
                    }
                }, 100);
            }
        });
        
        // Reset import modal when closed
        $('#importCustomer').on('hidden.bs.modal', function() {
            $('#customer-csv-file-input').val('');
            $('.customer-import-upload-btn-text').text("Upload");
        });
        
        // Handle form submission errors
        $('#importCustomer form').on('submit', function(e) {
            var fileInput = $('#customer-csv-file-input')[0];
            if (!fileInput.files || !fileInput.files[0]) {
                e.preventDefault();
                alert('Please select a CSV file to upload.');
                return false;
            }
        });
        
        // Connect search input to DataTables
        var searchTimeout;
        $('.customer-nav-search-input').on('keyup', function() {
            var value = $(this).val();
            var table = $('#customer-table').DataTable();
            
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                table.search(value).draw();
            }, 300);
        });
        
        // Show Row Dropdown Toggle
        $('#customer-show-row-btn').on('click', function(e) {
            e.stopPropagation();
            $('#customer-show-row-dropdown').toggleClass('show');
        });
        
        // Close show row dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.customer-show-row-container').length) {
                $('#customer-show-row-dropdown').removeClass('show');
            }
        });
        
        // Show Row Option Click Handler
        $(document).on('click', '.customer-show-row-option', function(e) {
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
                    $('.customer-show-row-option').removeClass('unchecked');
                } else {
                    $('.customer-show-row-option').addClass('unchecked');
                }
            } else {
                if (option.hasClass('unchecked')) {
                    $('.customer-show-row-option[data-column="all"]').addClass('unchecked');
                } else {
                    var allChecked = true;
                    $('.customer-show-row-option').not('[data-column="all"]').each(function() {
                        if ($(this).hasClass('unchecked')) {
                            allChecked = false;
                            return false;
                        }
                    });
                    if (allChecked) {
                        $('.customer-show-row-option[data-column="all"]').removeClass('unchecked');
                    }
                }
            }
            
            var table = $('#customer-table').DataTable();
            var columnMap = {
                'customer_group': 1,
                'customer_details': 2,
                'discount_plan': 3,
                'reward_point': 4,
                'deposited_balance': 5,
                'total_due': 6,
                'actions': $('#customer-table thead th').length - 1
            };
            
            if (column === 'all') {
                var show = !option.hasClass('unchecked');
                table.columns(':gt(0)').not(':last').visible(show);
            } else {
                var columnIndex = columnMap[column];
                if (columnIndex !== undefined) {
                    var show = !option.hasClass('unchecked');
                    table.column(columnIndex).visible(show);
                }
            }
        });
        
        // Export Dropdown Toggle
        $('#customer-export-btn').on('click', function(e) {
            e.stopPropagation();
            $('#customer-export-dropdown').toggleClass('show');
        });
        
        // Close export dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.customer-export-container').length) {
                $('#customer-export-dropdown').removeClass('show');
            }
        });
        
        // Export Option Click Handler
        $(document).on('click', '.customer-export-option', function(e) {
            e.stopPropagation();
            var option = $(this);
            var exportType = option.data('export');
            var table = $('#customer-table').DataTable();

            $('#customer-export-dropdown').removeClass('show');

            // Get current page data for export (from DOM since serverSide is true)
            var exportData = [];
            var headers = [];

            // Get visible column headers from the DOM
            $('#customer-table thead tr th:visible').each(function() {
                if (!$(this).hasClass('not-exported')) {
                    var headerText = $(this).text().trim();
                    if (headerText) {
                        headers.push(headerText);
                    }
                }
            });

            exportData.push(headers);

            // Get visible rows data from the rendered DOM
            $('#customer-table tbody tr').each(function() {
                var $row = $(this);
                var rowData = [];

                // Get visible cells in this row
                $row.find('td:visible').each(function(index) {
                    // Check if corresponding header is not-exported
                    var $header = $('#customer-table thead tr th:visible').eq(index);
                    if (!$header.hasClass('not-exported')) {
                        var cellData = $(this).clone();

                        // Remove action buttons and other elements we don't want
                        cellData.find('button, .btn, .dropdown, .action').remove();

                        // Get text content
                        var text = cellData.text().trim();

                        // Clean up whitespace
                        text = text.replace(/\s+/g, ' ').trim();

                        rowData.push(text || '');
                    }
                });

                if (rowData.length > 0) {
                    exportData.push(rowData);
                }
            });

            // Generate filename
            var filename = 'customers_' + new Date().toISOString().split('T')[0];

            switch(exportType) {
                case 'pdf':
                    // For PDF export, we'll use a simple approach
                    var printWindow = window.open('', '_blank');
                    printWindow.document.write('<html><head><title>' + filename + '</title></head><body>');
                    printWindow.document.write('<h1>Customers List</h1>');
                    printWindow.document.write('<table border="1" style="border-collapse: collapse;">');

                    exportData.forEach(function(row, index) {
                        printWindow.document.write('<tr>');
                        row.forEach(function(cell) {
                            var tag = index === 0 ? 'th' : 'td';
                            printWindow.document.write('<' + tag + ' style="padding: 5px;">' + cell + '</' + tag + '>');
                        });
                        printWindow.document.write('</tr>');
                    });

                    printWindow.document.write('</table>');
                    printWindow.document.write('</body></html>');
                    printWindow.document.close();
                    printWindow.print();
                    break;

                case 'xlsx':
                    // For Excel export, create CSV format that Excel can open
                    var csvContent = exportData.map(function(row) {
                        return row.map(function(cell) {
                            // Escape quotes and wrap in quotes if contains comma or quote
                            if (typeof cell === 'string' && (cell.indexOf(',') !== -1 || cell.indexOf('"') !== -1)) {
                                return '"' + cell.replace(/"/g, '""') + '"';
                            }
                            return cell;
                        }).join(',');
                    }).join('\n');

                    var blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
                    var link = document.createElement('a');
                    var url = URL.createObjectURL(blob);
                    link.setAttribute('href', url);
                    link.setAttribute('download', filename + '.csv');
                    link.style.visibility = 'hidden';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    break;

                case 'csv':
                    // Standard CSV export
                    var csvContent = exportData.map(function(row) {
                        return row.map(function(cell) {
                            if (typeof cell === 'string' && (cell.indexOf(',') !== -1 || cell.indexOf('"') !== -1)) {
                                return '"' + cell.replace(/"/g, '""') + '"';
                            }
                            return cell;
                        }).join(',');
                    }).join('\n');

                    var blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
                    var link = document.createElement('a');
                    var url = URL.createObjectURL(blob);
                    link.setAttribute('href', url);
                    link.setAttribute('download', filename + '.csv');
                    link.style.visibility = 'hidden';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    break;

                case 'print':
                    // Print functionality
                    var printWindow = window.open('', '_blank');
                    printWindow.document.write('<html><head><title>' + filename + '</title>');
                    printWindow.document.write('<style>table { border-collapse: collapse; width: 100%; } th, td { border: 1px solid #ddd; padding: 8px; text-align: left; } th { background-color: #f2f2f2; }</style>');
                    printWindow.document.write('</head><body>');
                    printWindow.document.write('<h1>Customers List</h1>');
                    printWindow.document.write('<table>');

                    exportData.forEach(function(row, index) {
                        printWindow.document.write('<tr>');
                        row.forEach(function(cell) {
                            var tag = index === 0 ? 'th' : 'td';
                            printWindow.document.write('<' + tag + '>' + cell + '</' + tag + '>');
                        });
                        printWindow.document.write('</tr>');
                    });

                    printWindow.document.write('</table>');
                    printWindow.document.write('</body></html>');
                    printWindow.document.close();
                    printWindow.print();
                    break;
            }
        });
        
        // Action Menu Dropdown Toggle
        $(document).on('click', '.customer-action-menu-btn', function(e) {
            e.stopPropagation();
            var $btn = $(this);
            var $menu = $btn.siblings('.customer-action-menu-dropdown');
            
            $('.customer-action-menu-dropdown').not($menu).removeClass('show');
            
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
            if (!$(e.target).closest('.customer-action-menu-container').length) {
                $('.customer-action-menu-dropdown').removeClass('show');
            }
        });
        
        // Edit Customer Action
        $(document).on('click', '.customer-action-edit', function(e) {
            e.stopPropagation();
            var $option = $(this);
            
            $option.closest('.customer-action-menu-dropdown').removeClass('show');
            
            // Populate edit modal with data from data attributes
            var customerId = $option.data('customer-id');
            var customerGroupId = $option.data('customer-group-id') || '';
            
            $("#editModal input[name='customer_id']").val(customerId);
            $("#editModal input[name='customer_name']").val($option.data('customer-name') || '');
            $("#editModal input[name='company_name']").val($option.data('company-name') || '');
            $("#editModal input[name='email']").val($option.data('email') || '');
            $("#editModal input[name='phone_number']").val($option.data('phone-number') || '');
            $("#editModal input[name='tax_no']").val($option.data('tax-no') || '');
            $("#editModal input[name='address']").val($option.data('address') || '');
            $("#editModal input[name='city']").val($option.data('city') || '');
            $("#editModal input[name='state']").val($option.data('state') || '');
            $("#editModal input[name='postal_code']").val($option.data('postal-code') || '');
            $("#editModal input[name='country']").val($option.data('country') || '');
            
            // Update form action URL
            var form = $('#editModal form');
            var actionUrl = form.attr('action').replace(/\/\d+$/, '') + '/' + customerId;
            form.attr('action', actionUrl);
            
            // Ensure customer groups are loaded; if empty, load once then set value
            var $select = $('#editModal .customer-group-select');
            var setAndShow = function() {
                // Initialize selectpicker properly
                initCustomerGroupSelectpicker($select);
                
                // Set value if provided
                if (customerGroupId) {
                    setTimeout(function() {
                        $select.selectpicker('val', customerGroupId);
                    }, 150);
                }
                
                $('#editModal').modal('show');
            };
            
            if ($select.children('option').length === 0) {
                $.get('{{route("customer_group.all")}}', function(data) {
                    $select.html(data);
                    setTimeout(function() {
                        setAndShow();
                    }, 100);
                }).fail(function() {
                    console.error('Failed to load customer groups');
                    setTimeout(function() {
                        setAndShow();
                    }, 100);
                });
            } else {
                setTimeout(function() {
                    setAndShow();
                }, 100);
            }
        });
        
        // Delete Customer Action
        $(document).on('click', '.customer-action-delete', function(e) {
            e.stopPropagation();
            var href = $(this).data('href');
            var customerId = $(this).data('customer-id');
            var customerName = $(this).data('customer-name');
            var customerPhone = $(this).data('customer-phone');
            var customerEmail = $(this).data('customer-email');
            
            $(this).closest('.customer-action-menu-dropdown').removeClass('show');
            
            $('#delete-customer-name').text(customerName || '');
            $('#delete-customer-phone').text(customerPhone || 'N/A');
            $('#delete-customer-email').text(customerEmail || 'N/A');
            
            $('#delete-customer-confirm-btn').data('href', href).data('customer-id', customerId);
            
            $('#deleteCustomerModal').modal('show');
        });
        
        // Delete Customer Confirmation
        $(document).on('click', '#delete-customer-confirm-btn', function(e) {
            e.preventDefault();
            var href = $(this).data('href');
            var customerId = $(this).data('customer-id');
            
            if (!href && customerId) {
                href = 'customer/' + customerId;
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
        });
    });

    $('input#p_amount').on("input", function () {
        var paidBy = $('select[name="paid_by_id"]').val(); // Get the selected payment method
        if (paidBy != 1) { // Check if paid_by_id is NOT 1 (Cash)
            $('input[name="paying_amount"]').val($(this).val());
        }
    });



    $('#clearDueModal select[name="gift_card_id"]').on("change", function() {
        var id = $(this).val();
        if(expired_date[id] < current_date)
            alert('This card is expired!');
        else if($('#clearDueModal input[name="amount"]').val() > balance[id]){
            alert('Amount exceeds card balance! Gift Card balance: '+ balance[id]);
        }
    });

    $('input[name="paying_amount"]').on("input", function() {
        $(".change").text(parseFloat( $(this).val() - $('input[name="amount"]').val() ).toFixed({{$general_setting->decimal}}));
    });

    $('#p_amount').on("input", function() {
        if( $(this).val() > parseFloat($('input[name="paying_amount"]').val()) ) {
            alert('Paying amount cannot be bigger than recieved amount');
            $(this).val('');
        }
        else if( $(this).val() > parseFloat($('input[name="balance"]').val()) ) {
            alert('Paying amount cannot be bigger than due amount');
            $(this).val('');
        }
        $(".change").text(parseFloat($('input[name="paying_amount"]').val() - $(this).val()).toFixed({{$general_setting->decimal}}));
        var id = $('#clearDueModal select[name="paid_by_id"]').val();
        var amount = $(this).val();
        if(id == 2){
            id = $('#clearDueModal select[name="gift_card_id"]').val();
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

    function pointCalculation(amount) {
        availablePoints = $('table.customer-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.points').val();
        required_point = Math.ceil(amount / reward_point_setting['per_point_amount']);
        if(required_point > availablePoints) {
          alert('Customer does not have sufficient points. Available points: '+availablePoints+'. Required points: '+required_point);
        }
    }

    $(document).on('submit', '.clear-due-form', function(e) {
        if( $('input[name="paying_amount"]').val() < parseFloat($('#amount').val()) ) {
            alert('Paying amount cannot be bigger than recieved amount');
            $('#p_amount').val('');
            $(".change").text(parseFloat( $('input[name="paying_amount"]').val() - $('#p_amount').val() ).toFixed({{$general_setting->decimal}}));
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

  $(document).on("click", ".getDeposit", function() {
        var id = $(this).data('id').toString();
        $.get('customer/getDeposit/' + id, function(data) {
            $(".deposit-list tbody").remove();
            var newBody = $("<tbody>");
            $.each(data[0], function(index){
                var newRow = $("<tr>");
                var cols = '';

                cols += '<td>' + data[1][index] + '</td>';
                cols += '<td>' + data[2][index] + '</td>';
                if(data[3][index])
                    cols += '<td>' + data[3][index] + '</td>';
                else
                    cols += '<td>N/A</td>';
                cols += '<td>' + data[4][index] + '<br>' + data[5][index] + '</td>';
                cols += '<td><div class="btn-group"><button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{__("db.action")}}<span class="caret"></span><span class="sr-only">Toggle Dropdown</span></button><ul class="dropdown-menu edit-options dropdown-menu-right dropdown-default" user="menu"><li><button type="button" class="btn btn-link edit-btn" data-id="' + data[0][index] +'" data-toggle="modal" data-target="#edit-deposit"><i class="dripicons-document-edit"></i> {{__("db.edit")}}</button></li><li class="divider"></li>{{ Form::open(['route' => 'customer.deleteDeposit', 'method' => 'post'] ) }}<li><input type="hidden" name="id" value="' + data[0][index] + '" /> <button type="submit" class="btn btn-link" onclick="return confirmDelete()"><i class="dripicons-trash"></i> {{__("db.delete")}}</button></li>{{ Form::close() }}</ul></div></td>'
                newRow.append(cols);
                newBody.append(newRow);
                $("table.deposit-list").append(newBody);
            });
            $("#view-deposit").modal('show');
        });
  });

  $(document).on("click", "table.deposit-list .edit-btn", function(event) {
        var id = $(this).data('id');
        var rowindex = $(this).closest('tr').index();
        var amount = $('table.deposit-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('td:nth-child(2)').text();
        var note = $('table.deposit-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('td:nth-child(3)').text();
        if(note == 'N/A')
            note = '';

        $('#edit-deposit input[name="deposit_id"]').val(id);
        $('#edit-deposit input[name="amount"]').val(amount);
        $('#edit-deposit textarea[name="note"]').val(note);
        $('#view-deposit').modal('hide');
    });

    var columns = [{"data": "key"}, {"data": "customer_group"}, {"data": "customer_details"}, {"data": "discount_plan"}, {"data": "reward_point"}, {"data": "deposited_balance"}, {"data": "total_due"}];
    var field_name = <?php echo json_encode($field_name) ?>;
    for(i = 0; i < field_name.length; i++) {
        columns.push({"data": field_name[i]});
    }
    columns.push({"data": "options"});

    $('#customer-table').DataTable( {
        "processing": true,
        "serverSide": true,
        "ajax":{
            url:"customers/customer-data",
            data:{
                all_permission: all_permission,
            },
            dataType: "json",
            type:"post"
        },
         "createdRow": function( row, data, dataIndex ) {
             $(row).attr('data-customer', data['id']);
            //  console.log(data);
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
        'columnDefs': [
            {
                "orderable": false,
                'targets': [0, 2, 3, 4, 5, 6, 7 ]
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
        dom: '<"row"lf>rtip',
        rowId: 'ObjectID',
        drawCallback: function () {
            var api = this.api();
            updateCustomPagination(api);
        },
        initComplete: function() {
            var api = this.api();
            updateCustomPagination(api);
        },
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
                        customer_id.length = 0;
                        $(':checkbox:checked').each(function(i){
                            if(i){
                                customer_id[i-1] = $(this).closest('tr').data('customer');
                            }
                        });
                        if(customer_id.length && confirm("Are you sure want to delete?")) {
                            $.ajax({
                                type:'POST',
                                url:'customer/deletebyselection',
                                data:{
                                    customerIdArray: customer_id
                                },
                                success:function(data){
                                    alert(data);
                                }
                            });
                            dt.rows({ page: 'current', selected: true }).remove().draw(false);
                        }
                        else if(!customer_id.length)
                            alert('No customer is selected!');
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
        ]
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
            $('.customer-pagination-info').text('No data available');
            $('.customer-pagination-prev').prop('disabled', true);
            $('.customer-pagination-next').prop('disabled', true);
            $('.customer-pagination-middle').find('.customer-pagination-page, .customer-pagination-ellipsis').remove();
            
            var rowsText = pageLength === -1 ? 'All' : pageLength;
            $('.customer-pagination-rows-text').text(rowsText + ' data per row');
            return;
        }

        var rowsText = pageLength === -1 ? 'All' : pageLength;

        $('.customer-pagination-info').text('Page ' + currentPage + ' of ' + totalPages);
        $('.customer-pagination-rows-text').text(rowsText + ' data per row');

        $('.customer-pagination-prev').prop('disabled', currentPage === 1);
        $('.customer-pagination-next').prop('disabled', currentPage === totalPages || totalPages === 0);

        generatePageNumbers(currentPage, totalPages, api);
    }

    function generatePageNumbers(currentPage, totalPages, api) {
        var $middle = $('.customer-pagination-middle');
        $middle.find('.customer-pagination-page, .customer-pagination-ellipsis').remove();

        var prevBtn = $middle.find('.customer-pagination-prev');
        var nextBtn = $middle.find('.customer-pagination-next');

        if (totalPages === 0) {
            return;
        }

        if (totalPages <= 7) {
            for (var i = 1; i <= totalPages; i++) {
                var $btn = $('<button>')
                    .addClass('customer-pagination-btn customer-pagination-page')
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
                .addClass('customer-pagination-btn customer-pagination-page')
                .attr('type', 'button')
                .attr('data-page', 1)
                .text('1');
            if (currentPage === 1) $first.addClass('active');
            nextBtn.before($first);

            if (currentPage > 3) {
                nextBtn.before($('<span>').addClass('customer-pagination-ellipsis').text('...'));
            }

            var startPage = Math.max(2, currentPage - 1);
            var endPage = Math.min(totalPages - 1, currentPage + 1);

            for (var i = startPage; i <= endPage; i++) {
                var $btn = $('<button>')
                    .addClass('customer-pagination-btn customer-pagination-page')
                    .attr('type', 'button')
                    .attr('data-page', i)
                    .text(i);
                if (i === currentPage) {
                    $btn.addClass('active');
                }
                nextBtn.before($btn);
            }

            if (currentPage < totalPages - 2) {
                nextBtn.before($('<span>').addClass('customer-pagination-ellipsis').text('...'));
            }

            var $last = $('<button>')
                .addClass('customer-pagination-btn customer-pagination-page')
                .attr('type', 'button')
                .attr('data-page', totalPages)
                .text(totalPages);
            if (currentPage === totalPages) $last.addClass('active');
            nextBtn.before($last);
        }
    }

    // Pagination button click handlers
    $(document).on('click', '.customer-pagination-page', function() {
        var page = parseInt($(this).data('page')) - 1;
        var table = $('#customer-table').DataTable();
        table.page(page).draw('page');
    });

    $(document).on('click', '.customer-pagination-prev', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#customer-table').DataTable();
            table.page('previous').draw('page');
        }
    });

    $(document).on('click', '.customer-pagination-next', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#customer-table').DataTable();
            table.page('next').draw('page');
        }
    });

    // Rows per page dropdown
    $(document).on('click', '.customer-pagination-rows', function(e) {
        e.stopPropagation();
        
        $('.customer-pagination-rows-dropdown').remove();
        
        var $dropdown = $('<div>').addClass('customer-pagination-rows-dropdown');
        var options = [10, 25, 50, -1];
        var labels = ['10', '25', '50', 'All'];
        
        var table = $('#customer-table').DataTable();
        var currentLength = table.page.len();
        
        options.forEach(function(opt, index) {
            var $option = $('<div>')
                .addClass('customer-pagination-rows-option')
                .text(labels[index])
                .data('value', opt);
            if (opt === currentLength) {
                $option.addClass('active');
            }
            $dropdown.append($option);
        });

        var $rows = $(this);
        var offset = $rows.offset();
        var containerOffset = $('.customer-pagination-container').offset();
        
        $dropdown.css({
            position: 'absolute',
            top: offset.top - containerOffset.top + $rows.outerHeight() + 4,
            right: containerOffset.left + $('.customer-pagination-container').outerWidth() - offset.left - $rows.outerWidth(),
            zIndex: 1000
        });

        $('.customer-pagination-container').append($dropdown);

        $dropdown.on('click', '.customer-pagination-rows-option', function(e) {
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

  $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

  if(all_permission.indexOf("customers-delete") == -1)
        $('.buttons-delete').addClass('d-none');
</script>
@endpush
