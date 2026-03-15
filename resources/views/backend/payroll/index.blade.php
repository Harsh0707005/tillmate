@extends('backend.layout.main') @section('content')

<x-success-message key="message" />
<x-error-message key="not_permitted" />

<section style="padding:0; background: white; min-height: 100vh;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">MENU</a>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">PAYROLL</span>
    </div>
    
    <div class="container-fluid">
        <!-- Main Payroll Container -->
        <div class="payroll-main-container">
            <!-- Payroll Page Header Container -->
            <div class="payroll-page-header">
                <div class="payroll-page-header-content">
                    <h1 class="payroll-page-title">Payroll</h1>
                </div>
                <button class="btn payroll-add-btn" id="payroll-add-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M4.16663 10H15.8333" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M10 4.16666V15.8333" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Add Payroll</span>
                </button>
            </div>
            
            <!-- Payroll Navigation Container -->
            <div class="payroll-nav-container">
                <div class="payroll-nav-right">
                <!-- Search Input -->
                <div class="payroll-nav-search">
                    <span class="payroll-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="payroll-nav-search-input" placeholder="Search by name or ID">
                </div>
                
                <!-- Show Row Dropdown -->
                <div class="payroll-nav-dropdown payroll-show-row-container">
                    <button class="payroll-nav-dropdown-btn payroll-nav-dropdown-btn-show" type="button" id="payroll-show-row-btn">
                        <span class="payroll-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="payroll-nav-dropdown-text">Show Row</span>
                        <span class="payroll-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Show Row Dropdown Menu -->
                    <div class="payroll-show-row-dropdown" id="payroll-show-row-dropdown">
                        <div class="payroll-show-row-option" data-column="all">
                            <span class="payroll-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="payroll-show-row-text">Show all</span>
                        </div>
                        <div class="payroll-show-row-option" data-column="date">
                            <span class="payroll-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="payroll-show-row-text">Date</span>
                        </div>
                        <div class="payroll-show-row-option" data-column="reference">
                            <span class="payroll-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="payroll-show-row-text">Reference</span>
                        </div>
                        <div class="payroll-show-row-option" data-column="employee">
                            <span class="payroll-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="payroll-show-row-text">Employee</span>
                        </div>
                        <div class="payroll-show-row-option" data-column="account">
                            <span class="payroll-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="payroll-show-row-text">Account</span>
                        </div>
                        <div class="payroll-show-row-option" data-column="amount">
                            <span class="payroll-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="payroll-show-row-text">Amount</span>
                        </div>
                        <div class="payroll-show-row-option" data-column="method">
                            <span class="payroll-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="payroll-show-row-text">Method</span>
                        </div>
                        <div class="payroll-show-row-option" data-column="actions">
                            <span class="payroll-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="payroll-show-row-text">Actions</span>
                        </div>
                    </div>
                </div>
                
                <!-- Export/Print List Dropdown -->
                <div class="payroll-nav-dropdown payroll-export-container">
                    <button class="payroll-nav-dropdown-btn" type="button" id="payroll-export-btn">
                        <span class="payroll-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="payroll-nav-dropdown-text">Export/Print List</span>
                        <span class="payroll-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Export Dropdown Menu -->
                    <div class="payroll-export-dropdown" id="payroll-export-dropdown">
                        <div class="payroll-export-option" data-export="pdf">
                            <span class="payroll-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="payroll-export-text">Export as .PDF</span>
                        </div>
                        <div class="payroll-export-option" data-export="xlsx">
                            <span class="payroll-export-icon">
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
                            <span class="payroll-export-text">Export as .XLSX</span>
                        </div>
                        <div class="payroll-export-option" data-export="csv">
                            <span class="payroll-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                    <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                </svg>
                            </span>
                            <span class="payroll-export-text">Export as .CSV</span>
                        </div>
                        <div class="payroll-export-option" data-export="print">
                            <span class="payroll-export-icon">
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
                            <span class="payroll-export-text">Print Payroll List</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Payroll List Content -->
        <div class="payroll-content-section" id="payroll-list-content">
            <div class="payroll-table-wrapper">
                <div class="table-responsive">
                    <table id="payroll-table" class="table payroll-list modern-table" style="width: 100%">
                <thead>
                    <tr>
                        <th class="not-exported"></th>
                        <th>{{__('db.date')}}</th>
                        <th>{{__('db.reference')}}</th>
                        <th>{{__('db.Employee')}}</th>
                        <th>{{__('db.Account')}}</th>
                        <th>{{__('db.Amount')}}</th>
                        <th>{{__('db.Method')}}</th>
                        <th class="not-exported">{{__('db.action')}}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lims_payroll_all as $key=>$payroll)
                    @php
                        $employee = \App\Models\Employee::find($payroll->employee_id);
                        $account = \App\Models\Account::find($payroll->account_id);
                    @endphp
                    <tr data-id="{{$payroll->id}}">
                        <td>{{$key}}</td>
                        <td>{{date($general_setting->date_format, strtotime($payroll->created_at->toDateString())) }}</td>
                        <td>{{ $payroll->reference_no }}</td>
                        <td>{{ $employee->name}}</td>
                        <td>{{ $account->name}}</td>
                        <td>{{ number_format((float)$payroll->amount, $general_setting->decimal, '.', '')}}</td>
                        @if($payroll->paying_method == 0)
                            <td>Cash</td>
                        @elseif($payroll->paying_method == 1)
                            <td>Cheque</td>
                        @else
                            <td>Credit Card</td>
                        @endif
                        <td>
                            <div class="payroll-action-menu-container" style="position: relative;">
                                <button type="button" class="payroll-action-menu-btn" data-payroll-id="{{$payroll->id}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <circle cx="4" cy="10" r="1.5" fill="currentColor"/>
                                        <circle cx="10" cy="10" r="1.5" fill="currentColor"/>
                                        <circle cx="16" cy="10" r="1.5" fill="currentColor"/>
                                    </svg>
                                </button>
                                <div class="payroll-action-menu-dropdown">
                                    <div class="payroll-action-menu-option payroll-action-edit" 
                                         data-payroll-id="{{$payroll->id}}" 
                                         data-date="{{date('d-m-Y', strtotime($payroll->created_at->toDateString()))}}" 
                                         data-reference="{{$payroll->reference_no}}" 
                                         data-employee="{{$payroll->employee_id}}" 
                                         data-account="{{$payroll->account_id}}" 
                                         data-amount="{{$payroll->amount}}" 
                                         data-note="{{$payroll->note}}" 
                                         data-paying_method="{{$payroll->paying_method}}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                            <path d="M14.0057 8.0025V10.6703C14.0057 12.512 12.5127 14.005 10.671 14.005H5.33545C3.49374 14.005 2.00073 12.512 2.00073 10.6703V5.33472C2.00073 3.49301 3.49374 2 5.33545 2H8.00323" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M11.5911 2.41368C11.8565 2.14849 12.2164 1.99967 12.5916 2C12.9668 2.00034 13.3264 2.1498 13.5913 2.41547V2.41547C13.8567 2.68077 14.0057 3.04064 14.0057 3.41588C14.0057 3.79111 13.8565 4.15095 13.5911 4.41618C13.5907 4.41575 10.8059 7.20042 9.84285 8.16338C9.63305 8.37317 9.35904 8.50667 9.06453 8.54261L8.07892 8.66433C7.87451 8.68958 7.67 8.61815 7.52575 8.47114C7.38149 8.32412 7.31396 8.1183 7.34307 7.9144L7.48889 6.89331C7.5286 6.60885 7.65992 6.34507 7.86294 6.14191C8.5369 5.46766 10.1839 3.82062 11.5911 2.41368Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <span>Edit Payroll</span>
                                    </div>
                                    <div class="payroll-action-menu-option payroll-action-delete" 
                                         data-payroll-id="{{$payroll->id}}" 
                                         data-href="{{route('payroll.destroy', $payroll->id)}}"
                                         data-reference="{{$payroll->reference_no}}"
                                         data-employee-name="{{$employee->name}}"
                                         data-amount="{{number_format((float)$payroll->amount, $general_setting->decimal, '.', '')}}"
                                         data-method="{{$payroll->paying_method == 0 ? 'Cash' : ($payroll->paying_method == 1 ? 'Cheque' : 'Credit Card')}}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7585 13.9993H5.23855C4.54055 13.9993 3.96055 13.4607 3.90855 12.764L3.31055 4.66602H12.6665L12.0885 12.7607C12.0385 13.4587 11.4579 13.9993 10.7585 13.9993V13.9993Z" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M8.00008 7.33398V11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M2.66675 4.66732H13.3334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M11.3334 4.66667L10.6581 2.86533C10.4627 2.34467 9.96541 2 9.40941 2H6.59075C6.03475 2 5.53741 2.34467 5.34208 2.86533L4.66675 4.66667" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M10.2867 7.33398L10.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M5.71344 7.33398L6.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <span>Delete Payroll</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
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
                <div class="payroll-pagination-container">
            <!-- Left: Page Info -->
            <div class="payroll-pagination-left">
                <span class="payroll-pagination-info">Page 1 of 1</span>
            </div>
            
            <!-- Middle: Pagination Buttons -->
            <div class="payroll-pagination-middle">
                <button class="payroll-pagination-btn payroll-pagination-prev" type="button" disabled>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <!-- Page numbers will be dynamically generated -->
                <button class="payroll-pagination-btn payroll-pagination-next" type="button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <!-- Right: Rows Per Page -->
            <div class="payroll-pagination-right">
                <div class="payroll-pagination-rows">
                    <span class="payroll-pagination-rows-text">10 data per row</span>
                    <span class="payroll-pagination-rows-arrow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Mobile Sort/Filter Section -->
    <div class="payroll-mobile-sort-section">
        <span class="payroll-mobile-sort-label">Reference</span>
        <div class="payroll-mobile-sort-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path d="M5.60059 9.59998L8.26725 12.2666L10.9339 9.59998" stroke="#6A7282" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M5.60059 6.66718L8.26725 4.00051L10.9339 6.66718" stroke="#6A7282" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>
    
    <!-- Mobile Card View -->
    <div class="payroll-cards-mobile">
        @foreach($lims_payroll_all as $key=>$payroll)
        @php
            $employee = \App\Models\Employee::find($payroll->employee_id);
            $account = \App\Models\Account::find($payroll->account_id);
            $payingMethod = $payroll->paying_method == 0 ? 'Cash' : ($payroll->paying_method == 1 ? 'Cheque' : 'Credit Card');
        @endphp
        <div class="payroll-card-mobile" 
             data-payroll-id="{{$payroll->id}}"
             data-date="{{date($general_setting->date_format, strtotime($payroll->created_at->toDateString()))}}"
             data-reference="{{$payroll->reference_no}}"
             data-employee="{{$employee->name}}"
             data-account="{{$account->name}}"
             data-amount="{{number_format((float)$payroll->amount, $general_setting->decimal, '.', '')}}"
             data-method="{{$payingMethod}}"
             data-note="{{$payroll->note}}"
             data-employee-id="{{$payroll->employee_id}}"
             data-account-id="{{$payroll->account_id}}"
             data-paying-method="{{$payroll->paying_method}}">
            <div class="payroll-card-header" onclick="togglePayrollCard(this)">
                <span class="payroll-card-reference">{{ $payroll->reference_no }}</span>
                <svg class="payroll-card-arrow" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M8 10L12 14L16 10" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="payroll-card-content">
                <div class="payroll-card-data-row">
                    <span class="payroll-card-label">{{__('db.date')}}</span>
                    <span class="payroll-card-data">{{date($general_setting->date_format, strtotime($payroll->created_at->toDateString()))}}</span>
                </div>
                <div class="payroll-card-data-row">
                    <span class="payroll-card-label">{{__('db.Employee')}}</span>
                    <span class="payroll-card-data">{{ $employee->name }}</span>
                </div>
                <div class="payroll-card-data-row">
                    <span class="payroll-card-label">{{__('db.Account')}}</span>
                    <span class="payroll-card-data">{{ $account->name }}</span>
                </div>
                <div class="payroll-card-data-row">
                    <span class="payroll-card-label">{{__('db.Amount')}}</span>
                    <span class="payroll-card-data">{{ number_format((float)$payroll->amount, $general_setting->decimal, '.', '') }}</span>
                </div>
                <div class="payroll-card-data-row">
                    <span class="payroll-card-label">{{__('db.Method')}}</span>
                    <span class="payroll-card-data">{{ $payingMethod }}</span>
                </div>
                @if($payroll->note)
                <div class="payroll-card-data-row">
                    <span class="payroll-card-label">{{__('db.Note')}}</span>
                    <span class="payroll-card-data">{{ $payroll->note }}</span>
                </div>
                @endif
                <div class="payroll-card-actions-row">
                    <button type="button" class="payroll-card-action-btn" onclick="event.stopPropagation(); togglePayrollCardActions(this)">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M12.3378 8.00339C12.3378 8.18757 12.1885 8.33687 12.0044 8.33687C11.8202 8.33687 11.6709 8.18757 11.6709 8.00339C11.6709 7.81922 11.8202 7.66992 12.0044 7.66992C12.1885 7.66992 12.3378 7.81922 12.3378 8.00339" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M8.33687 8.00339C8.33687 8.18757 8.18757 8.33687 8.00339 8.33687C7.81922 8.33687 7.66992 8.18757 7.66992 8.00339C7.66992 7.81922 7.81922 7.66992 8.00339 7.66992C8.18757 7.66992 8.33687 7.81922 8.33687 8.00339" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M4.33491 8.00339C4.33491 8.18757 4.18561 8.33687 4.00144 8.33687C3.81727 8.33687 3.66797 8.18757 3.66797 8.00339C3.66797 7.81922 3.81727 7.66992 4.00144 7.66992C4.18561 7.66992 4.33491 7.81922 4.33491 8.00339" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <div class="payroll-card-actions-menu" style="display: none;">
                        <a href="#" class="payroll-card-action-item payroll-action-edit" 
                           data-payroll-id="{{$payroll->id}}" 
                           data-date="{{date('d-m-Y', strtotime($payroll->created_at->toDateString()))}}" 
                           data-reference="{{$payroll->reference_no}}" 
                           data-employee="{{$payroll->employee_id}}" 
                           data-account="{{$payroll->account_id}}" 
                           data-amount="{{$payroll->amount}}" 
                           data-note="{{$payroll->note}}" 
                           data-paying-method="{{$payroll->paying_method}}">Edit Payroll</a>
                        <a href="#" class="payroll-card-action-item payroll-action-delete" 
                           data-payroll-id="{{$payroll->id}}" 
                           data-href="{{route('payroll.destroy', $payroll->id)}}"
                           data-reference="{{$payroll->reference_no}}"
                           data-employee-name="{{$employee->name}}"
                           data-amount="{{number_format((float)$payroll->amount, $general_setting->decimal, '.', '')}}"
                           data-method="{{$payingMethod}}">Delete Payroll</a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    </div>
</section>

<!-- Add Payroll Modal -->
<div id="payroll-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Add Payroll')}}</h5>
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
                {!! Form::open(['route' => 'payroll.store', 'method' => 'post', 'files' => true]) !!}
                
                <!-- Form Fields Section -->
                <div class="payroll-form-fields-section">
                <div class="edit-modal-form-row">
                    <div class="col-md-6 form-group">
                        <label class="payroll-date-label">{{__('db.date')}}</label>
                        <div class="payroll-date-input-wrapper">
                            <input type="text" name="created_at" class="form-control date payroll-date-input" placeholder="{{__('db.Choose date')}}" value="{{date('d-m-Y')}}" />
                            <span class="payroll-date-icon">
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
                        <label class="payroll-employee-label">{{__('db.Employee')}} *</label>
                        <div class="payroll-employee-wrapper">
                            <select class="form-control selectpicker payroll-employee-select" name="employee_id" required data-live-search="true" data-live-search-style="begins" title="Select Employee...">
                                @foreach($lims_employee_list as $employee)
                                <option value="{{$employee->id}}">{{$employee->name}}</option>
                                @endforeach
                            </select>
                            <span class="payroll-employee-arrow">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="edit-modal-form-row">
                    <div class="col-md-6 form-group">
                        <label class="payroll-account-label">{{__('db.Account')}} *</label>
                        <div class="payroll-account-wrapper">
                            <select class="form-control selectpicker payroll-account-select" name="account_id" title="Select account ...">
                                @foreach($lims_account_list as $account)
                                    @if($account->is_default)
                                    <option selected value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                                    @else
                                    <option value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                                    @endif
                                @endforeach
                            </select>
                            <span class="payroll-account-arrow">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="payroll-amount-label">{{__('db.Amount')}} *</label>
                        <input type="number" step="any" name="amount" required class="form-control payroll-amount-input">
                    </div>
                </div>
                <div class="edit-modal-form-row">
                    <div class="col-md-6 form-group">
                        <label class="payroll-method-label">{{__('db.Method')}} *</label>
                        <div class="payroll-method-wrapper">
                            <select class="form-control selectpicker payroll-method-select" name="paying_method" required title="Select method...">
                                <option value="0">Cash</option>
                                <option value="1">Cheque</option>
                                <option value="2">Credit Card</option>
                            </select>
                            <span class="payroll-method-arrow">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="edit-modal-form-row">
                    <div class="col-md-12 form-group">
                        <label class="payroll-note-label">{{__('db.Note')}}</label>
                        <textarea name="note" rows="3" class="form-control payroll-note-input"></textarea>
                    </div>
                </div>
                </div>
                
                <!-- Submit Button Section -->
                <div class="payroll-submit-btn-container">
                    <button type="submit" class="payroll-submit-btn">{{__('Add New Payroll')}}</button>
                </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>

<!-- Edit Payroll Modal -->
<div id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Update Payroll')}}</h5>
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
                {!! Form::open(['route' => ['payroll.update', 1], 'method' => 'put', 'files' => true]) !!}
                <input type="hidden" name="payroll_id">
                
                <!-- Form Fields Section -->
                <div class="payroll-form-fields-section">
                <div class="edit-modal-form-row">
                    <div class="col-md-6 form-group">
                        <label class="payroll-date-label">{{__('db.date')}}</label>
                        <div class="payroll-date-input-wrapper">
                            <input type="text" name="created_at" class="form-control date payroll-date-input" placeholder="{{__('db.Choose date')}}" />
                            <span class="payroll-date-icon">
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
                        <label class="payroll-employee-label">{{__('db.Employee')}} *</label>
                        <div class="payroll-employee-wrapper">
                            <select class="form-control selectpicker payroll-employee-select" name="employee_id" required data-live-search="true" data-live-search-style="begins" title="Select Employee...">
                                @foreach($lims_employee_list as $employee)
                                <option value="{{$employee->id}}">{{$employee->name}}</option>
                                @endforeach
                            </select>
                            <span class="payroll-employee-arrow">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="edit-modal-form-row">
                    <div class="col-md-6 form-group">
                        <label class="payroll-account-label">{{__('db.Account')}} *</label>
                        <div class="payroll-account-wrapper">
                            <select class="form-control selectpicker payroll-account-select" name="account_id" title="Select account ...">
                                @foreach($lims_account_list as $account)
                                    @if($account->is_default)
                                    <option selected value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                                    @else
                                    <option value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                                    @endif
                                @endforeach
                            </select>
                            <span class="payroll-account-arrow">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="payroll-amount-label">{{__('db.Amount')}} *</label>
                        <input type="number" step="any" name="amount" required class="form-control payroll-amount-input">
                    </div>
                </div>
                <div class="edit-modal-form-row">
                    <div class="col-md-6 form-group">
                        <label class="payroll-method-label">{{__('db.Method')}} *</label>
                        <div class="payroll-method-wrapper">
                            <select class="form-control selectpicker payroll-method-select" name="paying_method" required title="Select method...">
                                <option value="0">Cash</option>
                                <option value="1">Cheque</option>
                                <option value="2">Credit Card</option>
                            </select>
                            <span class="payroll-method-arrow">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="edit-modal-form-row">
                    <div class="col-md-12 form-group">
                        <label class="payroll-note-label">{{__('db.Note')}}</label>
                        <textarea name="note" rows="3" class="form-control payroll-note-input"></textarea>
                    </div>
                </div>
                </div>
                
                <!-- Submit Button Section -->
                <div class="payroll-submit-btn-container">
                    <button type="submit" class="payroll-submit-btn">{{__('Save Changes')}}</button>
                </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>

<!-- Delete Payroll Confirmation Modal -->
<div id="deletePayrollModal" tabindex="-1" role="dialog" aria-labelledby="deletePayrollModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content delete-payroll-modal-content">
            <!-- Header -->
            <div class="delete-payroll-modal-header">
                <button type="button" class="delete-payroll-modal-close" data-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <!-- Bottom Content -->
            <div class="delete-payroll-modal-body">
                <!-- Delete Icon -->
                <div class="delete-payroll-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80" fill="none">
                        <path d="M47.5 4.42578C49.6415 4.42578 51.6957 5.27576 53.21 6.79004C54.7242 8.30431 55.5742 10.3585 55.5742 12.5V14.4258L67.5 14.4258C68.3154 14.4258 69.0972 14.7496 69.6738 15.3262C70.2504 15.9028 70.5742 16.6846 70.5742 17.5C70.5742 18.3154 70.2504 19.0972 69.6738 19.6738C69.0972 20.2504 68.3154 20.5742 67.5 20.5742H65.5742V65C65.5742 66.4785 64.9868 67.896 63.9414 68.9414C62.896 69.9868 61.4785 70.5742 60 70.5742H20C18.5215 70.5742 17.104 69.9868 16.0586 68.9414C15.0132 67.896 14.4258 66.4785 14.4258 65L14.4258 20.5742H12.5C11.6846 20.5742 10.9028 20.2504 10.3262 19.6738C9.74958 19.0972 9.42578 18.3154 9.42578 17.5L9.42969 17.3477C9.46737 16.5877 9.78559 15.8668 10.3262 15.3262C10.9028 14.7496 11.6846 14.4258 12.5 14.4258H24.4258V12.5C24.4258 10.3585 25.2758 8.30432 26.79 6.79004C28.3043 5.27576 30.3585 4.42578 32.5 4.42578L47.5 4.42578ZM32.5 30.5742C31.9893 30.5742 31.4998 30.7776 31.1387 31.1387C30.7776 31.4998 30.5742 31.9893 30.5742 32.5L30.5742 52.5C30.5742 53.0107 30.7776 53.5002 31.1387 53.8613C31.4998 54.2224 31.9893 54.4258 32.5 54.4258C33.0107 54.4258 33.5002 54.2224 33.8613 53.8613C34.2224 53.5002 34.4258 53.0107 34.4258 52.5V32.5C34.4258 31.9893 34.2224 31.4998 33.8613 31.1387C33.5002 30.7776 33.0107 30.5742 32.5 30.5742ZM47.5 30.5742C46.9893 30.5742 46.4998 30.7776 46.1387 31.1387C45.7776 31.4998 45.5742 31.9893 45.5742 32.5V52.5C45.5742 53.0107 45.7776 53.5002 46.1387 53.8613C46.4998 54.2224 46.9893 54.4258 47.5 54.4258C48.0107 54.4258 48.5002 54.2224 48.8613 53.8613C49.2224 53.5002 49.4258 53.0107 49.4258 52.5V32.5C49.4258 31.9893 49.2224 31.4998 48.8613 31.1387C48.5002 30.7776 48.0107 30.5742 47.5 30.5742ZM32.5 10.5742C31.9893 10.5742 31.4998 10.7776 31.1387 11.1387C30.7776 11.4998 30.5742 11.9893 30.5742 12.5V14.4258H49.4258V12.5C49.4258 11.9893 49.2224 11.4998 48.8613 11.1387C48.5002 10.7776 48.0107 10.5742 47.5 10.5742L32.5 10.5742Z" fill="#D54033" stroke="white" stroke-width="1.14914"/>
                    </svg>
                </div>
                
                <!-- Title -->
                <h3 class="delete-payroll-title">Delete Payroll</h3>
                
                <!-- Description -->
                <p class="delete-payroll-description">This action is irreversible.<br>Are you sure you want to delete this payroll?</p>
                
                <!-- Payroll Info Container -->
                <div class="delete-payroll-info-container">
                    <!-- Reference Row -->
                    <div class="delete-payroll-info-row">
                        <span class="delete-payroll-info-label">Reference</span>
                        <span class="delete-payroll-info-value-text" id="delete-payroll-reference"></span>
                    </div>
                    
                    <!-- Employee Row -->
                    <div class="delete-payroll-info-row">
                        <span class="delete-payroll-info-label">Employee</span>
                        <span class="delete-payroll-info-value-text" id="delete-payroll-employee"></span>
                    </div>
                    
                    <!-- Amount Row -->
                    <div class="delete-payroll-info-row">
                        <span class="delete-payroll-info-label">Amount</span>
                        <span class="delete-payroll-info-value-text" id="delete-payroll-amount"></span>
                    </div>
                    
                    <!-- Method Row -->
                    <div class="delete-payroll-info-row">
                        <span class="delete-payroll-info-label">Method</span>
                        <span class="delete-payroll-info-value-text" id="delete-payroll-method"></span>
                    </div>
                </div>
                
                <!-- Buttons Container -->
                <div class="delete-payroll-buttons">
                    <button type="button" class="delete-payroll-cancel-btn" data-dismiss="modal">Cancel</button>
                    <button type="button" class="delete-payroll-delete-btn" id="delete-payroll-confirm-btn">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Payroll Mobile Bottom Sheet -->
<div class="mobile-bottom-sheet" id="payroll-modal-mobile">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title">{{__('db.Add Payroll')}}</h3>
            <button type="button" class="mobile-bottom-sheet-close" aria-label="Close">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6L18 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-bottom-sheet-body">
            {!! Form::open(['route' => 'payroll.store', 'method' => 'post', 'files' => true, 'id' => 'payroll-mobile-form']) !!}
            {{ csrf_field() }}

            <!-- Form Fields Section -->
            <div class="payroll-form-section-mobile">
                <div class="payroll-form-group-mobile">
                    <label for="payroll-date-mobile">{{__('db.date')}}</label>
                    <input type="text" name="created_at" class="form-control date payroll-date-input-mobile" id="payroll-date-mobile" placeholder="{{__('db.Choose date')}}" value="{{date('d-m-Y')}}" />
                </div>

                <div class="payroll-form-group-mobile">
                    <label for="payroll-employee-mobile">{{__('db.Employee')}} <span class="text-danger">*</span></label>
                    <select class="form-control selectpicker payroll-employee-select-mobile" name="employee_id" id="payroll-employee-mobile" required data-live-search="true" data-live-search-style="begins" title="Select Employee...">
                        @foreach($lims_employee_list as $employee)
                        <option value="{{$employee->id}}">{{$employee->name}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="payroll-form-group-mobile">
                    <label for="payroll-account-mobile">{{__('db.Account')}} <span class="text-danger">*</span></label>
                    <select class="form-control selectpicker payroll-account-select-mobile" name="account_id" id="payroll-account-mobile" title="Select account ...">
                        @foreach($lims_account_list as $account)
                            @if($account->is_default)
                            <option selected value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                            @else
                            <option value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="payroll-form-group-mobile">
                    <label for="payroll-amount-mobile">{{__('db.Amount')}} <span class="text-danger">*</span></label>
                    <input type="number" step="any" name="amount" required class="form-control payroll-amount-input-mobile" id="payroll-amount-mobile" inputmode="decimal">
                </div>

                <div class="payroll-form-group-mobile">
                    <label for="payroll-method-mobile">{{__('db.Method')}} <span class="text-danger">*</span></label>
                    <select class="form-control selectpicker payroll-method-select-mobile" name="paying_method" id="payroll-method-mobile" required title="Select method...">
                        <option value="0">Cash</option>
                        <option value="1">Cheque</option>
                        <option value="2">Credit Card</option>
                    </select>
                </div>

                <div class="payroll-form-group-mobile">
                    <label for="payroll-note-mobile">{{__('db.Note')}}</label>
                    <textarea name="note" rows="3" class="form-control payroll-note-input-mobile" id="payroll-note-mobile"></textarea>
                </div>
            </div>
        </div>
        <div class="mobile-bottom-sheet-footer">
            <button type="button" class="mobile-bottom-sheet-btn-secondary" id="btn-payroll-cancel-mobile">Cancel</button>
            <button type="submit" class="mobile-bottom-sheet-btn-primary" id="btn-payroll-submit-mobile" style="flex: 3;">{{__('Add New Payroll')}}</button>
        </div>
        {{ Form::close() }}
    </div>
</div>

<!-- Edit Payroll Mobile Bottom Sheet -->
<div class="mobile-bottom-sheet" id="edit-payroll-modal-mobile">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title">{{__('db.Update Payroll')}}</h3>
            <button type="button" class="mobile-bottom-sheet-close" aria-label="Close">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6L18 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-bottom-sheet-body">
            {!! Form::open(['route' => ['payroll.update', 1], 'method' => 'put', 'files' => true, 'id' => 'edit-payroll-mobile-form']) !!}
            <input type="hidden" name="payroll_id" id="edit-payroll-id-mobile">

            <!-- Form Fields Section -->
            <div class="payroll-form-section-mobile">
                <div class="payroll-form-group-mobile">
                    <label for="edit-payroll-date-mobile">{{__('db.date')}}</label>
                    <input type="text" name="created_at" class="form-control date payroll-date-input-mobile" id="edit-payroll-date-mobile" placeholder="{{__('db.Choose date')}}" />
                </div>

                <div class="payroll-form-group-mobile">
                    <label for="edit-payroll-employee-mobile">{{__('db.Employee')}} <span class="text-danger">*</span></label>
                    <select class="form-control selectpicker payroll-employee-select-mobile" name="employee_id" id="edit-payroll-employee-mobile" required data-live-search="true" data-live-search-style="begins" title="Select Employee...">
                        @foreach($lims_employee_list as $employee)
                        <option value="{{$employee->id}}">{{$employee->name}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="payroll-form-group-mobile">
                    <label for="edit-payroll-account-mobile">{{__('db.Account')}} <span class="text-danger">*</span></label>
                    <select class="form-control selectpicker payroll-account-select-mobile" name="account_id" id="edit-payroll-account-mobile" title="Select account ...">
                        @foreach($lims_account_list as $account)
                            @if($account->is_default)
                            <option selected value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                            @else
                            <option value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="payroll-form-group-mobile">
                    <label for="edit-payroll-amount-mobile">{{__('db.Amount')}} <span class="text-danger">*</span></label>
                    <input type="number" step="any" name="amount" required class="form-control payroll-amount-input-mobile" id="edit-payroll-amount-mobile" inputmode="decimal">
                </div>

                <div class="payroll-form-group-mobile">
                    <label for="edit-payroll-method-mobile">{{__('db.Method')}} <span class="text-danger">*</span></label>
                    <select class="form-control selectpicker payroll-method-select-mobile" name="paying_method" id="edit-payroll-method-mobile" required title="Select method...">
                        <option value="0">Cash</option>
                        <option value="1">Cheque</option>
                        <option value="2">Credit Card</option>
                    </select>
                </div>

                <div class="payroll-form-group-mobile">
                    <label for="edit-payroll-note-mobile">{{__('db.Note')}}</label>
                    <textarea name="note" rows="3" class="form-control payroll-note-input-mobile" id="edit-payroll-note-mobile"></textarea>
                </div>
            </div>
        </div>
        <div class="mobile-bottom-sheet-footer">
            <button type="button" class="mobile-bottom-sheet-btn-secondary" id="btn-edit-payroll-cancel-mobile">Cancel</button>
            <button type="submit" class="mobile-bottom-sheet-btn-primary" id="btn-edit-payroll-submit-mobile" style="flex: 3;">{{__('Save Changes')}}</button>
        </div>
        {{ Form::close() }}
    </div>
</div>

<!-- Delete Payroll Mobile Bottom Sheet -->
<div class="mobile-bottom-sheet" id="delete-payroll-modal-mobile">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title">Delete Payroll</h3>
            <button type="button" class="mobile-bottom-sheet-close" aria-label="Close" id="delete-payroll-close-mobile">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6L18 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-bottom-sheet-body">
            <!-- Delete Icon -->
            <div style="display: flex; justify-content: center; margin-bottom: 20px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80" fill="none">
                    <path d="M47.5 4.42578C49.6415 4.42578 51.6957 5.27576 53.21 6.79004C54.7242 8.30431 55.5742 10.3585 55.5742 12.5V14.4258L67.5 14.4258C68.3154 14.4258 69.0972 14.7496 69.6738 15.3262C70.2504 15.9028 70.5742 16.6846 70.5742 17.5C70.5742 18.3154 70.2504 19.0972 69.6738 19.6738C69.0972 20.2504 68.3154 20.5742 67.5 20.5742H65.5742V65C65.5742 66.4785 64.9868 67.896 63.9414 68.9414C62.896 69.9868 61.4785 70.5742 60 70.5742H20C18.5215 70.5742 17.104 69.9868 16.0586 68.9414C15.0132 67.896 14.4258 66.4785 14.4258 65L14.4258 20.5742H12.5C11.6846 20.5742 10.9028 20.2504 10.3262 19.6738C9.74958 19.0972 9.42578 18.3154 9.42578 17.5L9.42969 17.3477C9.46737 16.5877 9.78559 15.8668 10.3262 15.3262C10.9028 14.7496 11.6846 14.4258 12.5 14.4258H24.4258V12.5C24.4258 10.3585 25.2758 8.30432 26.79 6.79004C28.3043 5.27576 30.3585 4.42578 32.5 4.42578L47.5 4.42578ZM32.5 30.5742C31.9893 30.5742 31.4998 30.7776 31.1387 31.1387C30.7776 31.4998 30.5742 31.9893 30.5742 32.5L30.5742 52.5C30.5742 53.0107 30.7776 53.5002 31.1387 53.8613C31.4998 54.2224 31.9893 54.4258 32.5 54.4258C33.0107 54.4258 33.5002 54.2224 33.8613 53.8613C34.2224 53.5002 34.4258 53.0107 34.4258 52.5V32.5C34.4258 31.9893 34.2224 31.4998 33.8613 31.1387C33.5002 30.7776 33.0107 30.5742 32.5 30.5742ZM47.5 30.5742C46.9893 30.5742 46.4998 30.7776 46.1387 31.1387C45.7776 31.4998 45.5742 31.9893 45.5742 32.5V52.5C45.5742 53.0107 45.7776 53.5002 46.1387 53.8613C46.4998 54.2224 46.9893 54.4258 47.5 54.4258C48.0107 54.4258 48.5002 54.2224 48.8613 53.8613C49.2224 53.5002 49.4258 53.0107 49.4258 52.5V32.5C49.4258 31.9893 49.2224 31.4998 48.8613 31.1387C48.5002 30.7776 48.0107 30.5742 47.5 30.5742ZM32.5 10.5742C31.9893 10.5742 31.4998 10.7776 31.1387 11.1387C30.7776 11.4998 30.5742 11.9893 30.5742 12.5V14.4258H49.4258V12.5C49.4258 11.9893 49.2224 11.4998 48.8613 11.1387C48.5002 10.7776 48.0107 10.5742 47.5 10.5742L32.5 10.5742Z" fill="#D54033" stroke="white" stroke-width="1.14914"/>
                </svg>
            </div>
            
            <!-- Title -->
            <h3 style="text-align: center; font-size: 18px; font-weight: 500; color: #030712; margin-bottom: 12px; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">Delete Payroll</h3>
            
            <!-- Description -->
            <p style="text-align: center; font-size: 14px; color: #6b7280; margin-bottom: 24px; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; line-height: 1.5;">This action is irreversible.<br>Are you sure you want to delete this payroll?</p>
            
            <!-- Payroll Info Container -->
            <div style="background: #f9fafb; border-radius: 12px; padding: 16px; margin-bottom: 24px;">
                <!-- Reference Row -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #e5e7eb;">
                    <span style="font-size: 14px; color: #6b7280; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">Reference</span>
                    <span id="delete-payroll-reference-mobile" style="font-size: 14px; font-weight: 500; color: #030712; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;"></span>
                </div>
                
                <!-- Employee Row -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #e5e7eb;">
                    <span style="font-size: 14px; color: #6b7280; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">Employee</span>
                    <span id="delete-payroll-employee-mobile" style="font-size: 14px; font-weight: 500; color: #030712; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;"></span>
                </div>
                
                <!-- Amount Row -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #e5e7eb;">
                    <span style="font-size: 14px; color: #6b7280; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">Amount</span>
                    <span id="delete-payroll-amount-mobile" style="font-size: 14px; font-weight: 500; color: #030712; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;"></span>
                </div>
                
                <!-- Method Row -->
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 14px; color: #6b7280; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">Method</span>
                    <span id="delete-payroll-method-mobile" style="font-size: 14px; font-weight: 500; color: #030712; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;"></span>
                </div>
            </div>
        </div>
        <div class="mobile-bottom-sheet-footer">
            <button type="button" class="mobile-bottom-sheet-btn-secondary" id="delete-payroll-cancel-mobile">Cancel</button>
            <button type="button" class="mobile-bottom-sheet-btn-primary" id="delete-payroll-confirm-mobile" style="background: #D54033; flex: 3;">Delete</button>
        </div>
    </div>
</div>

@endsection

@push('css')
<style>
    /* Page Background */
    section {
        background: white !important;
        min-height: 100vh;
    }
    
    .container-fluid {
        background: white;
    }
    
    /* Main Payroll Container */
    .payroll-main-container {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        align-self: stretch;
        width: 100%;
        border-radius: 12px;
        background: var(--Greyscale-0, #FFF);
    }

    /* Payroll Page Header Container */
    .payroll-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
    }

    /* Payroll Page Header Content */
    .payroll-page-header-content {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 8px;
        flex: 1 0 0;
        align-self: stretch;
    }

    #payroll-table_wrapper{
        margin:0 !important;
    }

    /* Payroll Page Title */
    .payroll-page-title {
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

    /* Payroll Add Button */
    .payroll-add-btn {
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

    .payroll-add-btn svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .payroll-add-btn span {
        color: var(--Greyscale-0, #FFF);
        text-align: center;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .payroll-add-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
    }

    .payroll-add-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    .payroll-add-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Payroll Navigation Container */
    .payroll-nav-container {
        align-self: stretch;
        padding-bottom: 16px;
        padding-left: 20px;
        padding-right: 20px;
        justify-content: flex-end;
        align-items: center;
        gap: 24px;
        display: inline-flex;
    }

    /* Payroll Navigation Right Side */
    .payroll-nav-right {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        gap: 12px;
    }

    /* Payroll Navigation Dropdown Container */
    .payroll-nav-dropdown {
        position: relative;
    }

    /* Payroll Navigation Dropdown Button */
    .payroll-nav-dropdown-btn {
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

    .payroll-nav-dropdown-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .payroll-nav-dropdown-btn:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Dropdown Icon */
    .payroll-nav-dropdown-icon {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
    }

    /* Dropdown Text */
    .payroll-nav-dropdown-text {
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    /* Dropdown Arrow */
    .payroll-nav-dropdown-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
    }

    /* Payroll Navigation Search */
    .payroll-nav-search {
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

    .payroll-nav-search:focus-within {
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .payroll-nav-search-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .payroll-nav-search-input {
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

    .payroll-nav-search-input::placeholder {
        color: var(--Greyscale-300, #99A1AF);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .payroll-nav-search-input:focus {
        outline: none;
    }

    /* Show Row Dropdown */
    .payroll-show-row-container {
        position: relative;
    }

    .payroll-show-row-dropdown {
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

    .payroll-show-row-dropdown.show {
        display: flex;
    }

    .payroll-show-row-option {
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

    .payroll-show-row-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .payroll-show-row-checkmark {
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

    .payroll-show-row-checkmark svg {
        width: 10.667px;
        height: 10.667px;
    }

    .payroll-show-row-text {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    /* Export Dropdown */
    .payroll-export-container {
        position: relative;
    }

    .payroll-export-dropdown {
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
        z-index: 1000;
    }

    .payroll-export-dropdown.show {
        display: flex;
    }

    .payroll-export-option {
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

    .payroll-export-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .payroll-export-icon {
        display: flex;
        width: 16px;
        height: 16px;
        padding: 2px 2.667px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .payroll-export-icon svg {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
    }

    /* Specific icon sizes */
    .payroll-export-option[data-export="pdf"] .payroll-export-icon svg {
        width: 12px;
        height: 13px;
    }

    .payroll-export-option[data-export="xlsx"] .payroll-export-icon svg {
        width: 16.007px;
        height: 16.007px;
    }

    .payroll-export-option[data-export="csv"] .payroll-export-icon svg {
        width: 13px;
        height: 10px;
    }

    .payroll-export-option[data-export="print"] .payroll-export-icon svg {
        width: 12.158px;
        height: 12.159px;
    }

    .payroll-export-text {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    /* Payroll Content Section */
    .payroll-content-section {
        display: flex;
        height: 634px;
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
        width: 100%;
        /* padding: 0 20px 20px 20px; */
        box-sizing: border-box;
    }

    /* Payroll Table Wrapper */
    .payroll-table-wrapper {
        width: 100%;
        flex: 1 0 0;
        align-self: stretch;
    }

    .payroll-table-wrapper .modern-table {
        width: 100%;
        margin: 0;
    }

    /* Table Responsive Container - No border */
    .payroll-table-wrapper .table-responsive {
        width: 100%;
        overflow-x: auto;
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

    .modern-table tfoot th {
        padding: 16px;
        text-align: left;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        letter-spacing: -0.14px;
        background: var(--Greyscale-50, #F3F4F6);
        border-top: 2px solid var(--Greyscale-200, #D1D5DB);
    }

    /* Payroll Action Menu */
    .payroll-action-menu-container {
        position: relative;
        display: inline-block;
    }

    .payroll-action-menu-btn {
        display: flex;
        width: 32px;
        height: 32px;
        justify-content: center;
        align-items: center;
        border-radius: 8px;
        border: none;
        background: transparent;
        color: var(--Greyscale-600, #364153);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .payroll-action-menu-btn:hover {
        background: var(--Greyscale-100, #E5E7EB);
        color: var(--Greyscale-900, #030712);
    }

    .payroll-action-menu-dropdown {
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

    .payroll-action-menu-dropdown.show {
        display: flex;
    }

    .payroll-action-menu-option {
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

    .payroll-action-menu-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .payroll-action-menu-option svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .payroll-action-menu-option span {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    /* Pagination Container */
    .payroll-pagination-container {
        display: flex;
        padding: 16px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-radius: 0 0 8px 8px;
        position: relative;
    }

    /* Pagination Left - Page Info */
    .payroll-pagination-left {
        display: flex;
        width: 200px;
        align-items: flex-end;
        gap: 10px;
    }

    .payroll-pagination-info {
        color: var(--Greyscale-400, #6A7282);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    /* Pagination Middle - Buttons */
    .payroll-pagination-middle {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    /* Pagination Button Base */
    .payroll-pagination-btn {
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

    .payroll-pagination-btn:hover:not(:disabled) {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .payroll-pagination-btn:disabled {
        background: var(--Greyscale-100, #E5E7EB);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        cursor: not-allowed;
        opacity: 0.6;
    }

    .payroll-pagination-prev,
    .payroll-pagination-next {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .payroll-pagination-prev:disabled {
        background: var(--Greyscale-100, #E5E7EB);
    }

    /* Page Number Buttons */
    .payroll-pagination-page {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .payroll-pagination-page.active {
        border: 1px solid var(--Primary-500---Base, #2D71F8);
        background: var(--Greyscale-0, #FFF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    .payroll-pagination-page:hover:not(.active) {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Pagination Ellipsis */
    .payroll-pagination-ellipsis {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        padding: 0 4px;
    }

    .payroll-pagination-right {
        display: flex;
        align-items: center;
    }

    .payroll-pagination-rows {
        display: flex;
        height: 32px;
        padding: 0 12px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 6px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 0.5px 1px 0 rgba(0, 0, 0, 0.05);
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
    }

    .payroll-pagination-rows:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .payroll-pagination-rows-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    .payroll-pagination-rows-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .payroll-pagination-rows-arrow svg {
        width: 20px;
        height: 20px;
    }

    /* Popup Blur - Payroll Modal Backdrop */
    .modal-backdrop.payroll-modal-backdrop {
        background: var(--Overlay, rgba(10, 10, 10, 0.40));
        backdrop-filter: blur(8px);
    }

    /* Payroll Modal Container */
    #payroll-modal .modal-content,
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

    /* Center Payroll Modal Horizontally and Vertically */
    #payroll-modal.show,
    #editModal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    #payroll-modal .modal-dialog,
    #editModal .modal-dialog {
        max-width: 656px;
        margin: auto;
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }

    #payroll-modal.show .modal-dialog,
    #editModal.show .modal-dialog {
        transform: none;
    }

    /* Payroll Modal Header */
    #payroll-modal .modal-header,
    #editModal .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    /* Payroll Modal Title */
    #payroll-modal .modal-title,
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

    /* Payroll Modal Close Button */
    #payroll-modal .modal-header .close,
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

    #payroll-modal .modal-header .close span,
    #editModal .modal-header .close span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }

    #payroll-modal .modal-header .close svg,
    #editModal .modal-header .close svg {
        width: 20px;
        height: 20px;
    }

    #payroll-modal .modal-header .close:hover,
    #editModal .modal-header .close:hover {
        opacity: 0.7;
    }

    /* Payroll Form Fields Section */
    .payroll-form-fields-section {
        padding: 24px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    /* Edit Modal Form Row */
    .edit-modal-form-row {
        display: flex;
        gap: 16px;
        margin-bottom: 20px;
    }

    .edit-modal-form-row .form-group {
        flex: 1 1 0;
        min-width: 0;
        margin-bottom: 0;
    }

    .edit-modal-form-row .col-md-6 {
        width: 50%;
        flex: 1 1 0;
        min-width: 0;
    }

    .edit-modal-form-row .col-md-12 {
        width: 100%;
        flex: 1 1 0;
    }

    /* Payroll Form Labels */
    .payroll-date-label,
    .payroll-employee-label,
    .payroll-account-label,
    .payroll-amount-label,
    .payroll-method-label,
    .payroll-note-label {
        display: block;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        margin-bottom: 8px;
    }

    /* Payroll Form Inputs */
    .payroll-date-input-wrapper {
        position: relative;
    }

    .payroll-date-input {
        width: 100%;
        height: 48px;
        padding: 12px 16px 12px 44px;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--bg-white-0, #FFF);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.14px;
        box-sizing: border-box;
    }

    .payroll-date-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        pointer-events: none;
    }

    .payroll-employee-wrapper,
    .payroll-account-wrapper,
    .payroll-method-wrapper {
        position: relative;
    }

    .payroll-employee-select,
    .payroll-account-select,
    .payroll-method-select {
        width: 100%;
        height: 48px;
        padding: 12px 44px 12px 16px;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--bg-white-0, #FFF);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.14px;
        box-sizing: border-box;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
    }

    .payroll-employee-arrow,
    .payroll-account-arrow,
    .payroll-method-arrow {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        pointer-events: none;
    }

    .payroll-amount-input {
        width: 100%;
        height: 48px;
        padding: 12px 16px;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--bg-white-0, #FFF);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.14px;
        box-sizing: border-box;
    }

    .payroll-note-input {
        width: 100%;
        min-height: 100px;
        padding: 12px 16px;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--bg-white-0, #FFF);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.14px;
        box-sizing: border-box;
        resize: vertical;
    }

    /* Payroll Submit Button Container */
    .payroll-submit-btn-container {
        display: flex;
        padding: 24px;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
        margin: 0;
    }

    /* Payroll Submit Button */
    .payroll-submit-btn {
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

    .payroll-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    .payroll-submit-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    .payroll-submit-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Delete Payroll Modal */
    #deletePayrollModal .modal-dialog {
        max-width: 620px;
        margin: auto;
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }

    #deletePayrollModal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    #deletePayrollModal.show .modal-dialog {
        transform: none;
    }

    .delete-payroll-modal-content {
        display: flex;
        width: 620px;
        flex-direction: column;
        align-items: center;
        flex-shrink: 0;
        border-radius: 16px;
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .delete-payroll-modal-header {
        display: flex;
        padding: 24px;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        align-self: stretch;
    }

    .delete-payroll-modal-close {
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

    .delete-payroll-modal-close:hover {
        opacity: 0.7;
    }

    .delete-payroll-modal-body {
        display: flex;
        padding: 0 48px 40px 48px;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 32px;
        align-self: stretch;
    }

    .delete-payroll-icon {
        width: 80px;
        height: 80px;
        aspect-ratio: 1/1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .delete-payroll-title {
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

    .delete-payroll-description {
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

    .delete-payroll-info-container {
        display: flex;
        padding: 24px 0;
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .delete-payroll-info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
    }

    .delete-payroll-info-label {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.16px;
    }

    .delete-payroll-info-value-text {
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

    .delete-payroll-buttons {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    .delete-payroll-cancel-btn {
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

    .delete-payroll-cancel-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .delete-payroll-delete-btn {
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

    .delete-payroll-delete-btn:hover {
        background: #c0392b;
        box-shadow: 0 0 0 1px #c0392b, 0 0 0 2px #a93226, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    .delete-payroll-delete-btn:active {
        background: #a93226;
        box-shadow: 0 0 0 1px #922b21, 0 0 0 2px #7d2419, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    .delete-payroll-delete-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #D54033, 0 0 0 2px #B22E23, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(213, 64, 51, 0.2);
    }

    /* Hide default DataTables elements */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        display: none !important;
    }

    .dataTables_wrapper .dataTables_processing {
        display: none !important;
    }

    /* Hide old DataTables button group */
    .dataTables_wrapper .dt-buttons,
    .dataTables_wrapper .btn-group,
    .dataTables_wrapper .dt-button-collection {
        display: none !important;
    }

    /* Ensure pagination buttons are visible */
    .payroll-pagination-btn {
        visibility: visible !important;
        display: flex !important;
    }

    .payroll-pagination-page {
        visibility: visible !important;
        display: flex !important;
    }

    /* Hide mobile cards on desktop */
    .payroll-cards-mobile {
        display: none;
    }

    /* Hide mobile sort section on desktop */
    .payroll-mobile-sort-section {
        display: none;
    }

    /* Show desktop table on desktop */
    .payroll-table-wrapper {
        display: block;
    }

    /* Mobile Responsive Styles */
    @media (max-width: 768px) {
        .payroll-cards-mobile { 
            display: block !important; 
            margin-left: -15px;
            margin-right: -15px;
            width: calc(100% + 30px);
            max-width: none;
            padding: 0;
        }
        .container-fluid {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        .payroll-main-container {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        .payroll-content-section {
            height: auto;
            min-height: auto;
        }

        .payroll-nav-container {
            flex-direction: column;
            gap: 12px;
            padding: 16px;
        }

        .payroll-nav-right {
            flex-direction: column;
            width: 100%;
            gap: 12px;
        }

        .payroll-nav-search {
            width: 100%;
        }

        .payroll-show-row-container,
        .payroll-export-container {
            width: 100%;
        }

        .payroll-nav-dropdown-btn {
            width: 100%;
            justify-content: space-between;
        }

        /* Hide desktop table on mobile */
        .payroll-table-wrapper {
            display: none;
        }

        /* Mobile Sort/Filter Section */
        .payroll-mobile-sort-section {
            display: flex;
            min-width: 228px;
            padding: 12px 16px;
            justify-content: space-between;
            align-items: center;
            align-self: stretch;
            border-bottom: 1px solid #E5E7EB;
            background: #F9FAFB;
            flex: 1 0 0;
        }

        .payroll-mobile-sort-label {
            color: #6A7282;
            font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 12px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            letter-spacing: -0.12px;
        }

        .payroll-mobile-sort-icon {
            display: flex;
            width: 16px;
            height: 16px;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
        }

        .payroll-mobile-sort-icon svg {
            width: 16px;
            height: 16px;
        }

        /* Show mobile cards on mobile */
        .payroll-cards-mobile {
            display: block;
            width: 100%;
            padding: 0;
        }

        .payroll-card-mobile {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            border-left: none;
            border-right: none;
            border-radius: 0;
            margin-bottom: 0px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .payroll-card-mobile:first-child {
            border-top: 1px solid #e5e7eb;
        }

        .payroll-card-header {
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

        .payroll-card-header:hover {
            background: #f9fafb;
        }

        .payroll-card-reference {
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

        .payroll-card-arrow {
            display: flex;
            width: 24px;
            height: 24px;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }

        .payroll-card-header.expanded .payroll-card-arrow {
            transform: rotate(180deg);
        }

        .payroll-card-content {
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

        .payroll-card-mobile.expanded .payroll-card-content {
            max-height: 1000px;
        }

        .payroll-card-data-row {
            display: flex;
            min-width: 152px;
            padding: 16px;
            justify-content: space-between;
            align-items: center;
            align-self: stretch;
            border-bottom: 1px solid #E5E7EB;
        }

        .payroll-card-label {
            color: #6A7282;
            font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 12px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            letter-spacing: -0.12px;
            flex-shrink: 0;
        }

        .payroll-card-data {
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

        .payroll-card-actions-row {
            display: flex;
            padding: 16px;
            justify-content: flex-end;
            align-items: center;
            gap: 16px;
            align-self: stretch;
            border-bottom: 1px solid #E5E7EB;
            position: relative;
        }

        .payroll-card-mobile:last-child .payroll-card-actions-row {
            border-bottom: none;
        }

        .payroll-card-action-btn {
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

        .payroll-card-action-btn:hover {
            opacity: 0.7;
        }

        .payroll-card-actions-menu {
            position: absolute;
            bottom: 100%;
            right: 16px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 1000;
            min-width: 150px;
            margin-bottom: 8px;
        }

        .payroll-card-action-item {
            display: block;
            padding: 12px 16px;
            color: #030712;
            text-decoration: none;
            font-size: 14px;
            border-bottom: 1px solid #e5e7eb;
            transition: background 0.2s;
        }

        .payroll-card-action-item:last-child {
            border-bottom: none;
        }

        .payroll-card-action-item:hover {
            background: #f9fafb;
        }

        .payroll-pagination-container {
            flex-direction: column;
            gap: 16px;
            padding: 16px;
            align-items: flex-start;
        }

        .payroll-pagination-left {
            width: 100%;
        }

        .payroll-pagination-middle {
            width: 100%;
            justify-content: center;
            flex-wrap: wrap;
        }

        .payroll-pagination-right {
            width: 100%;
            justify-content: space-between;
        }

        /* Hide desktop modals on mobile */
        #payroll-modal,
        #editModal,
        #deletePayrollModal {
            display: none !important;
        }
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
        background: #FFF;
        border-radius: 20px 20px 0 0;
        max-height: 90vh;
        overflow-y: auto;
        overflow-x: hidden;
        transform: translateY(100%);
        transition: transform 0.3s ease;
        display: flex;
        flex-direction: column;
    }

    .mobile-bottom-sheet.show .mobile-bottom-sheet-content {
        transform: translateY(0);
    }

    .mobile-bottom-sheet-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px;
        border-bottom: 1px solid #e5e7eb;
        flex-shrink: 0;
    }

    .mobile-bottom-sheet-title {
        font-size: 18px;
        font-weight: 500;
        color: #030712;
        margin: 0;
        letter-spacing: -0.36px;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .mobile-bottom-sheet-close {
        width: 24px;
        height: 24px;
        border: none;
        background: transparent;
        cursor: pointer;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #030712;
    }

    .mobile-bottom-sheet-body {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        min-height: 0;
    }

    .mobile-bottom-sheet-footer {
        display: flex;
        gap: 12px;
        padding: 20px;
        border-top: 1px solid #e5e7eb;
        flex-shrink: 0;
        position: relative;
        z-index: 1;
        background: #fff;
    }

    .mobile-bottom-sheet-btn-secondary {
        flex: 1;
        height: 48px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        color: #030712;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .mobile-bottom-sheet-btn-secondary:hover {
        background: #f9fafb;
    }

    .mobile-bottom-sheet-btn-primary {
        flex: 1;
        height: 48px;
        background: #2d71f8;
        border: none;
        border-radius: 12px;
        color: #fff;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .mobile-bottom-sheet-btn-primary:hover:not(:disabled) {
        background: #2563eb;
    }

    .mobile-bottom-sheet-btn-primary:active {
        background: #1e5ae6;
        transform: scale(0.98);
    }

    .mobile-bottom-sheet-btn-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    /* Spinner styles */
    .spinner-border-sm {
        width: 1rem;
        height: 1rem;
    }

    .mr-2 {
        margin-right: 0.5rem;
    }

    /* Mobile form styles */
    .payroll-form-section-mobile {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .payroll-form-group-mobile {
        display: flex;
        flex-direction: column;
    }

    .payroll-form-group-mobile label {
        font-size: 14px;
        font-weight: 500;
        color: #374151;
        margin-bottom: 8px;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .payroll-form-group-mobile input,
    .payroll-form-group-mobile select,
    .payroll-form-group-mobile textarea {
        height: 44px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 0 12px;
        font-size: 16px;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        transition: border-color 0.2s;
    }

    .payroll-form-group-mobile textarea {
        height: auto;
        padding: 12px;
        resize: vertical;
    }

    .payroll-form-group-mobile input:focus,
    .payroll-form-group-mobile select:focus,
    .payroll-form-group-mobile textarea:focus {
        outline: none;
        border-color: #2d71f8;
    }

    /* Mobile drawer open body styles */
    body.mobile-drawer-open {
        overflow: hidden;
        position: fixed;
        width: 100%;
        height: 100%;
    }
</style>
@endpush

@push('scripts')
<script type="text/javascript">

    $("ul#hrm").siblings('a').attr('aria-expanded','true');
    $("ul#hrm").addClass("show");
    $("ul#hrm #payroll-menu").addClass("active");

    var payroll_id = [];
    var user_verified = <?php echo json_encode(env('USER_VERIFIED')) ?>;
    var payrollTable;

    $(document).ready(function() {
        // Handle Add Payroll button click - show appropriate modal based on screen size
        $('#payroll-add-btn').on('click', function(e) {
            e.preventDefault();
            if ($(window).width() <= 768) {
                // Mobile: Show bottom sheet drawer
                $('#payroll-modal-mobile').addClass('show');
                $('body').addClass('mobile-drawer-open');

                // Initialize selectpickers and date picker for mobile drawer
                setTimeout(function() {
                    $('#payroll-modal-mobile .payroll-employee-select-mobile, #payroll-modal-mobile .payroll-account-select-mobile, #payroll-modal-mobile .payroll-method-select-mobile').each(function() {
                        if (!$(this).data('selectpicker')) {
                            $(this).selectpicker({
                                liveSearch: true,
                                liveSearchStyle: 'begins'
                            });
                        }
                    });
                    // Initialize date picker
                    if ($('#payroll-date-mobile').length && !$('#payroll-date-mobile').data('datepicker')) {
                        $('#payroll-date-mobile').datepicker({
                            format: 'dd-mm-yyyy',
                            autoclose: true
                        });
                    }
                }, 100);
            } else {
                // Desktop: Show Bootstrap modal
                $('#payroll-modal').modal('show');
            }
        });

        // Mobile drawer close handlers - Add Payroll
        $('#payroll-modal-mobile .mobile-bottom-sheet-close, #btn-payroll-cancel-mobile').on('click', function() {
            $('#payroll-modal-mobile').removeClass('show');
            $('body').removeClass('mobile-drawer-open');
            // Reset form
            $('#payroll-mobile-form')[0].reset();
            // Reset selectpickers
            $('#payroll-modal-mobile .payroll-employee-select-mobile, #payroll-modal-mobile .payroll-account-select-mobile, #payroll-modal-mobile .payroll-method-select-mobile').selectpicker('val', '');
        });

        // Close drawer when clicking overlay - Add Payroll
        $('#payroll-modal-mobile .mobile-bottom-sheet-overlay').on('click', function() {
            $('#payroll-modal-mobile').removeClass('show');
            $('body').removeClass('mobile-drawer-open');
            // Reset form
            $('#payroll-mobile-form')[0].reset();
            // Reset selectpickers
            $('#payroll-modal-mobile .payroll-employee-select-mobile, #payroll-modal-mobile .payroll-account-select-mobile, #payroll-modal-mobile .payroll-method-select-mobile').selectpicker('val', '');
        });

        // Mobile drawer form submission - Add Payroll
        $('#payroll-mobile-form').on('submit', function(e) {
            e.preventDefault();

            var $submitBtn = $('#btn-payroll-submit-mobile');

            // Disable button and show loading state
            $submitBtn.prop('disabled', true)
                      .css('opacity', '0.6')
                      .html('<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>Saving...');

            var formData = new FormData(this);

            $.ajax({
                url: '{{ route("payroll.store") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    // Close drawer
                    $('#payroll-modal-mobile').removeClass('show');
                    $('body').removeClass('mobile-drawer-open');
                    // Reset form
                    $('#payroll-mobile-form')[0].reset();
                    // Reset selectpickers
                    $('#payroll-modal-mobile .payroll-employee-select-mobile, #payroll-modal-mobile .payroll-account-select-mobile, #payroll-modal-mobile .payroll-method-select-mobile').selectpicker('val', '');
                    // Refresh page to show new payroll
                    location.reload();
                },
                error: function(xhr) {
                    // Re-enable button
                    $submitBtn.prop('disabled', false)
                              .css('opacity', '1')
                              .html('{{__('Add New Payroll')}}');

                    // Handle validation errors
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        var errorMessages = [];
                        for (var field in errors) {
                            errorMessages.push(errors[field][0]);
                        }
                        alert('Validation Error:\n' + errorMessages.join('\n'));
                    } else {
                        alert('An error occurred while saving the payroll.');
                    }
                }
            });
        });

        // Edit Payroll Mobile Drawer Close Handlers
        $('#edit-payroll-modal-mobile .mobile-bottom-sheet-close, #btn-edit-payroll-cancel-mobile').on('click', function() {
            $('#edit-payroll-modal-mobile').removeClass('show');
            $('body').removeClass('mobile-drawer-open');
            // Reset selectpickers
            $('#edit-payroll-modal-mobile .payroll-employee-select-mobile, #edit-payroll-modal-mobile .payroll-account-select-mobile, #edit-payroll-modal-mobile .payroll-method-select-mobile').selectpicker('val', '');
        });

        // Close edit drawer when clicking overlay
        $('#edit-payroll-modal-mobile .mobile-bottom-sheet-overlay').on('click', function() {
            $('#edit-payroll-modal-mobile').removeClass('show');
            $('body').removeClass('mobile-drawer-open');
        });

        // Edit Payroll Mobile Form Submission
        $('#edit-payroll-mobile-form').on('submit', function(e) {
            e.preventDefault();

            var $submitBtn = $('#btn-edit-payroll-submit-mobile');

            // Disable button and show loading state
            $submitBtn.prop('disabled', true)
                      .css('opacity', '0.6')
                      .html('<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>Saving...');

            var formData = new FormData(this);

            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    // Close drawer
                    $('#edit-payroll-modal-mobile').removeClass('show');
                    $('body').removeClass('mobile-drawer-open');
                    // Refresh page to show updated payroll
                    location.reload();
                },
                error: function(xhr) {
                    // Re-enable button
                    $submitBtn.prop('disabled', false)
                              .css('opacity', '1')
                              .html('{{__('Save Changes')}}');

                    // Handle validation errors
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        var errorMessages = [];
                        for (var field in errors) {
                            errorMessages.push(errors[field][0]);
                        }
                        alert('Validation Error:\n' + errorMessages.join('\n'));
                    } else {
                        alert('An error occurred while updating the payroll.');
                    }
                }
            });
        });

        // Delete Payroll Mobile Drawer Close Handlers
        $('#delete-payroll-modal-mobile .mobile-bottom-sheet-close, #delete-payroll-cancel-mobile').on('click', function() {
            $('#delete-payroll-modal-mobile').removeClass('show');
            $('body').removeClass('mobile-drawer-open');
        });

        // Close delete drawer when clicking overlay
        $('#delete-payroll-modal-mobile .mobile-bottom-sheet-overlay').on('click', function() {
            $('#delete-payroll-modal-mobile').removeClass('show');
            $('body').removeClass('mobile-drawer-open');
        });

        // Delete Payroll Confirmation on Mobile
        $('#delete-payroll-confirm-mobile').on('click', function() {
            var href = $(this).data('href');
            if (href) {
                // Close drawer
                $('#delete-payroll-modal-mobile').removeClass('show');
                $('body').removeClass('mobile-drawer-open');

                // Create and submit form for DELETE request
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

        // Auto-close selectpicker dropdowns when option is selected
        $(document).on('changed.bs.select', '.payroll-employee-select-mobile, .payroll-account-select-mobile, .payroll-method-select-mobile', function() {
            $(this).selectpicker('toggle');
        });
    });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Initialize DataTables
    payrollTable = $('#payroll-table').DataTable( {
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
                'targets': [0, 7]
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
        dom: '<"row"lf><"d-none"B>rtip',
        buttons: [
            {
                extend: 'pdf',
                text: '<i title="export to pdf" class="fa fa-file-pdf-o"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible',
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
                    rows: ':visible',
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
                    rows: ':visible',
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
                    rows: ':visible',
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
                        payroll_id.length = 0;
                        $(':checkbox:checked').each(function(i){
                            if(i){
                                payroll_id[i-1] = $(this).closest('tr').data('id');
                            }
                        });
                        if(payroll_id.length && confirm("Are you sure want to delete?")) {
                            $.ajax({
                                type:'POST',
                                url:'payroll/deletebyselection',
                                data:{
                                    payrollIdArray: payroll_id
                                },
                                success:function(data){
                                    $(':checkbox:checked').each(function(i) {
                                            if (i) {
                                                 dt.row($(this).closest('tr')).remove().draw(false);
                                            }
                                        });
                                        alert(data);
                                }
                            });
                        }
                        else if(!payroll_id.length)
                            alert('No payroll is selected!');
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
        }
    } );

    function datatable_sum(dt_selector, is_calling_first) {
        if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
            var rows = dt_selector.rows( '.selected' ).indexes();
            $( dt_selector.column( 5 ).footer() ).html(dt_selector.cells( rows, 5, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
        else {
            var rows = dt_selector.rows({ page: 'current' }).indexes();
            $( dt_selector.column( 5 ).footer() ).html(dt_selector.cells( rows, 5, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

    // Search functionality
    $('.payroll-nav-search-input').on('keyup', function() {
        payrollTable.search(this.value).draw();
    });

    // Show Row Dropdown
    $('#payroll-show-row-btn').on('click', function(e) {
        e.stopPropagation();
        $('#payroll-show-row-dropdown').toggleClass('show');
        $('#payroll-export-dropdown').removeClass('show');
    });

    // Show Row Options
    $('.payroll-show-row-option').on('click', function(e) {
        e.stopPropagation();
        var column = $(this).data('column');
        
        if (column === 'all') {
            payrollTable.columns().visible(true);
            $('.payroll-show-row-option').find('.payroll-show-row-checkmark').show();
        } else {
            var columnIndex = getColumnIndex(column);
            if (columnIndex !== -1) {
                var isVisible = payrollTable.column(columnIndex).visible();
                payrollTable.column(columnIndex).visible(!isVisible);
                $(this).find('.payroll-show-row-checkmark').toggle();
            }
        }
        
        $('#payroll-show-row-dropdown').removeClass('show');
    });

    function getColumnIndex(columnName) {
        var columnMap = {
            'date': 1,
            'reference': 2,
            'employee': 3,
            'account': 4,
            'amount': 5,
            'method': 6,
            'actions': 7
        };
        return columnMap[columnName] || -1;
    }

    // Export Dropdown
    $('#payroll-export-btn').on('click', function(e) {
        e.stopPropagation();
        var $dropdown = $('#payroll-export-dropdown');
        var $btn = $(this);

        if ($dropdown.hasClass('show')) {
            $dropdown.removeClass('show');
        } else {
            // Calculate position for fixed positioning
            var btnOffset = $btn.offset();
            var btnHeight = $btn.outerHeight();

            $dropdown.css({
                'top': (btnOffset.top + btnHeight + 8) + 'px',
                'left': (btnOffset.left + $btn.outerWidth() - $dropdown.outerWidth()) + 'px'
            });

            $dropdown.addClass('show');
        }
        $('#payroll-show-row-dropdown').removeClass('show');
    });

    // Export Option Click Handler
    $(document).on('click', '.payroll-export-option', function(e) {
        e.stopPropagation();
        var option = $(this);
        var exportType = option.data('export');
        var table = $('#payroll-table').DataTable();

        $('#payroll-export-dropdown').removeClass('show');

        // Get current page data for export
        var exportData = [];
        var headers = [];

        // Get visible columns
        table.columns(':visible').every(function(index) {
            if (!$(table.column(index).header()).hasClass('not-exported')) {
                var headerText = $(table.column(index).header()).text().trim();
                if (headerText) {
                    headers.push(headerText);
                }
            }
        });

        exportData.push(headers);

        // Get visible rows data
        table.rows({ search: 'applied' }).every(function(rowIdx, tableLoop, rowLoop) {
            var rowData = [];
            var row = this.data();

            table.columns(':visible').every(function(colIdx) {
                if (!$(table.column(colIdx).header()).hasClass('not-exported')) {
                    var cellData = row[colIdx];
                    // Clean HTML from cell data
                    if (typeof cellData === 'string') {
                        // Strip HTML tags
                        cellData = cellData.replace(/<[^>]*>/g, '').trim();
                    }
                    rowData.push(cellData || '');
                }
            });

            if (rowData.length > 0) {
                exportData.push(rowData);
            }
        });

        // Generate filename
        var filename = 'payroll_' + new Date().toISOString().split('T')[0];

        switch(exportType) {
            case 'pdf':
                // For PDF export, we'll use a simple approach
                var printWindow = window.open('', '_blank');
                printWindow.document.write('<html><head><title>' + filename + '</title></head><body>');
                printWindow.document.write('<h1>Payroll List</h1>');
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
                printWindow.document.write('<h1>Payroll List</h1>');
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

    // Close dropdowns when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.payroll-nav-dropdown').length) {
            $('#payroll-show-row-dropdown').removeClass('show');
            $('#payroll-export-dropdown').removeClass('show');
        }
        if (!$(e.target).closest('.payroll-action-menu-container').length) {
            $('.payroll-action-menu-dropdown').removeClass('show');
        }
    });

    // Action Menu
    $(document).on('click', '.payroll-action-menu-btn', function(e) {
        e.stopPropagation();
        var $btn = $(this);
        var $menu = $btn.siblings('.payroll-action-menu-dropdown');
        
        // Close all other menus
        $('.payroll-action-menu-dropdown').not($menu).removeClass('show');
        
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

    // Edit Payroll Action
    $(document).on('click', '.payroll-action-edit', function(e) {
        e.stopPropagation();
        var payrollId = $(this).data('payroll-id');
        var date = $(this).data('date');
        var reference = $(this).data('reference');
        var employee = $(this).data('employee');
        var account = $(this).data('account');
        var amount = $(this).data('amount');
        var note = $(this).data('note');
        var payingMethod = $(this).data('paying-method');
        
        // Close menu
        $(this).closest('.payroll-action-menu-dropdown').removeClass('show');
        
        if ($(window).width() <= 768) {
            // Mobile: Show bottom sheet drawer
            // Update form action with correct payroll ID
            var mobileForm = $("#edit-payroll-mobile-form");
            mobileForm.attr('action', mobileForm.attr('action').replace(/\/\d+$/, '') + '/' + payrollId);
            
            // Populate edit mobile form
            $("#edit-payroll-id-mobile").val(payrollId);
            $("#edit-payroll-date-mobile").val(date);
            $("#edit-payroll-employee-mobile").val(employee);
            $("#edit-payroll-account-mobile").val(account);
            $("#edit-payroll-amount-mobile").val(amount);
            $("#edit-payroll-method-mobile").val(payingMethod);
            $("#edit-payroll-note-mobile").val(note);
            
            $('#edit-payroll-modal-mobile .payroll-employee-select-mobile, #edit-payroll-modal-mobile .payroll-account-select-mobile, #edit-payroll-modal-mobile .payroll-method-select-mobile').selectpicker('refresh');
            
            // Initialize date picker if not already initialized
            setTimeout(function() {
                if ($('#edit-payroll-date-mobile').length && !$('#edit-payroll-date-mobile').data('datepicker')) {
                    $('#edit-payroll-date-mobile').datepicker({
                        format: 'dd-mm-yyyy',
                        autoclose: true
                    });
                }
            }, 100);
            
            $('#edit-payroll-modal-mobile').addClass('show');
            $('body').addClass('mobile-drawer-open');
        } else {
            // Desktop: Show Bootstrap modal
            // Update form action with correct payroll ID
            var form = $("#editModal form");
            form.attr('action', form.attr('action').replace(/\/\d+$/, '') + '/' + payrollId);
            
            // Populate edit modal
            $("#editModal input[name='payroll_id']").val(payrollId);
            $("#editModal input[name='created_at']").val(date);
            $("#editModal select[name='employee_id']").val(employee);
            $("#editModal select[name='account_id']").val(account);
            $("#editModal input[name='amount']").val(amount);
            $("#editModal select[name='paying_method']").val(payingMethod);
            $("#editModal textarea[name='note']").val(note);
            
            $('.selectpicker').selectpicker('refresh');
            
            // Show edit modal
            $('#editModal').modal('show');
        }
    });

    // Delete Payroll Action
    $(document).on('click', '.payroll-action-delete', function(e) {
        e.stopPropagation();
        var href = $(this).data('href');
        var payrollId = $(this).data('payroll-id');
        var reference = $(this).data('reference');
        var employeeName = $(this).data('employee-name');
        var amount = $(this).data('amount');
        var method = $(this).data('method');
        
        // Close menu
        $(this).closest('.payroll-action-menu-dropdown').removeClass('show');
        
        if ($(window).width() <= 768) {
            // Mobile: Show bottom sheet drawer
            // Populate delete mobile drawer
            $('#delete-payroll-reference-mobile').text(reference || 'N/A');
            $('#delete-payroll-employee-mobile').text(employeeName || 'N/A');
            $('#delete-payroll-amount-mobile').text(amount || 'N/A');
            $('#delete-payroll-method-mobile').text(method || 'N/A');
            
            // Store delete URL for confirmation
            $('#delete-payroll-confirm-mobile').data('href', href);
            
            $('#delete-payroll-modal-mobile').addClass('show');
            $('body').addClass('mobile-drawer-open');
        } else {
            // Desktop: Show Bootstrap modal
            // Populate delete modal
            $('#delete-payroll-reference').text(reference || 'N/A');
            $('#delete-payroll-employee').text(employeeName || 'N/A');
            $('#delete-payroll-amount').text(amount || 'N/A');
            $('#delete-payroll-method').text(method || 'N/A');
            
            // Store delete URL and payroll ID for confirmation
            $('#delete-payroll-confirm-btn').data('href', href).data('payroll-id', payrollId);
            
            // Show delete modal
            $('#deletePayrollModal').modal('show');
        }
    });

    // Delete Payroll Confirmation
    $(document).on('click', '#delete-payroll-confirm-btn', function(e) {
        e.preventDefault();
        var href = $(this).data('href');
        var payrollId = $(this).data('payroll-id');
        
        // Construct delete URL if not provided
        if (!href && payrollId) {
            href = 'payroll/' + payrollId;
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
    });

    // Modal backdrop blur
    $('#payroll-modal, #editModal, #deletePayrollModal').on('shown.bs.modal', function() {
        $('.modal-backdrop').addClass('payroll-modal-backdrop');
    });

    $('#payroll-modal, #editModal, #deletePayrollModal').on('hidden.bs.modal', function() {
        $('.modal-backdrop').removeClass('payroll-modal-backdrop');
    });

    // Custom Pagination Functions
    function updateCustomPagination(api) {
        var pageInfo = api.page.info();
        var currentPage = pageInfo.page + 1; // DataTables is 0-indexed
        var totalPages = pageInfo.pages;
        var pageLength = pageInfo.length;
        var start = pageInfo.start + 1;
        var end = pageInfo.end;
        var totalRecords = pageInfo.recordsTotal;

        // Handle 0 results case
        if (totalPages === 0 || totalRecords === 0) {
            $('.payroll-pagination-info').text('No data available');
            $('.payroll-pagination-prev').prop('disabled', true);
            $('.payroll-pagination-next').prop('disabled', true);
            $('.payroll-pagination-middle').find('.payroll-pagination-page, .payroll-pagination-ellipsis').remove();
            
            var rowsText = pageLength === -1 ? 'All' : pageLength;
            $('.payroll-pagination-rows-text').text(rowsText + ' data per row');
            return;
        }

        // Update page info text
        $('.payroll-pagination-info').text('Page ' + currentPage + ' of ' + totalPages);

        // Update rows per page text
        var rowsText = pageLength === -1 ? 'All' : pageLength;
        $('.payroll-pagination-rows-text').text(rowsText + ' data per row');

        // Update previous/next buttons
        $('.payroll-pagination-prev').prop('disabled', currentPage === 1);
        $('.payroll-pagination-next').prop('disabled', currentPage === totalPages || totalPages === 0);

        // Generate page numbers
        generatePageNumbers(currentPage, totalPages, api);
    }

    function generatePageNumbers(currentPage, totalPages, api) {
        var $middle = $('.payroll-pagination-middle');
        // Remove existing page buttons and ellipsis, but keep prev/next
        $middle.find('.payroll-pagination-page, .payroll-pagination-ellipsis').remove();

        var prevBtn = $middle.find('.payroll-pagination-prev');
        var nextBtn = $middle.find('.payroll-pagination-next');

        if (totalPages === 0) {
            return; // No pages to show
        }

        if (totalPages <= 7) {
            // Show all pages if 7 or fewer
            for (var i = 1; i <= totalPages; i++) {
                var $btn = $('<button>')
                    .addClass('payroll-pagination-btn payroll-pagination-page')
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
                .addClass('payroll-pagination-btn payroll-pagination-page')
                .attr('type', 'button')
                .attr('data-page', 1)
                .text('1');
            if (currentPage === 1) $first.addClass('active');
            nextBtn.before($first);

            if (currentPage > 3) {
                // Add ellipsis after first page
                nextBtn.before($('<span>').addClass('payroll-pagination-ellipsis').text('...'));
            }

            // Show pages around current page
            var startPage = Math.max(2, currentPage - 1);
            var endPage = Math.min(totalPages - 1, currentPage + 1);

            for (var i = startPage; i <= endPage; i++) {
                var $btn = $('<button>')
                    .addClass('payroll-pagination-btn payroll-pagination-page')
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
                nextBtn.before($('<span>').addClass('payroll-pagination-ellipsis').text('...'));
            }

            // Show last page
            var $last = $('<button>')
                .addClass('payroll-pagination-btn payroll-pagination-page')
                .attr('type', 'button')
                .attr('data-page', totalPages)
                .text(totalPages);
            if (currentPage === totalPages) $last.addClass('active');
            nextBtn.before($last);
        }
    }

    // Pagination button click handlers
    $(document).on('click', '.payroll-pagination-page', function() {
        var page = parseInt($(this).data('page')) - 1; // DataTables is 0-indexed
        payrollTable.page(page).draw('page');
    });

    $(document).on('click', '.payroll-pagination-prev', function() {
        if (!$(this).prop('disabled')) {
            payrollTable.page('previous').draw('page');
        }
    });

    $(document).on('click', '.payroll-pagination-next', function() {
        if (!$(this).prop('disabled')) {
            payrollTable.page('next').draw('page');
        }
    });

    // Toggle payroll card expand/collapse on mobile
    function togglePayrollCard(headerElement) {
        const card = headerElement.closest('.payroll-card-mobile');
        const isExpanded = card.classList.contains('expanded');
        
        // Close any open action menus
        document.querySelectorAll('.payroll-card-actions-menu').forEach(menu => {
            menu.style.display = 'none';
        });
        
        if (isExpanded) {
            card.classList.remove('expanded');
            headerElement.classList.remove('expanded');
        } else {
            card.classList.add('expanded');
            headerElement.classList.add('expanded');
        }
    }

    // Toggle payroll card actions menu
    function togglePayrollCardActions(buttonElement) {
        const menu = buttonElement.nextElementSibling;
        const isVisible = menu.style.display === 'block';
        
        // Close all other menus
        document.querySelectorAll('.payroll-card-actions-menu').forEach(m => {
            m.style.display = 'none';
        });
        
        if (!isVisible) {
            menu.style.display = 'block';
            
            // Close menu when clicking outside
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

    // Handle edit action from mobile card
    $(document).on('click', '.payroll-cards-mobile .payroll-card-action-item.payroll-action-edit', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        var payrollId = $(this).data('payroll-id');
        var date = $(this).data('date');
        var reference = $(this).data('reference');
        var employee = $(this).data('employee');
        var account = $(this).data('account');
        var amount = $(this).data('amount');
        var note = $(this).data('note');
        var payingMethod = $(this).data('paying-method');
        
        // Close menu
        $(this).closest('.payroll-card-actions-menu').hide();
        
        // Update form action with correct payroll ID
        var mobileForm = $("#edit-payroll-mobile-form");
        mobileForm.attr('action', mobileForm.attr('action').replace(/\/\d+$/, '') + '/' + payrollId);
        
        // Populate edit mobile form
        $("#edit-payroll-id-mobile").val(payrollId);
        $("#edit-payroll-date-mobile").val(date);
        $("#edit-payroll-employee-mobile").val(employee);
        $("#edit-payroll-account-mobile").val(account);
        $("#edit-payroll-amount-mobile").val(amount);
        $("#edit-payroll-method-mobile").val(payingMethod);
        $("#edit-payroll-note-mobile").val(note);
        
        $('#edit-payroll-modal-mobile .payroll-employee-select-mobile, #edit-payroll-modal-mobile .payroll-account-select-mobile, #edit-payroll-modal-mobile .payroll-method-select-mobile').selectpicker('refresh');
        
        // Initialize date picker if not already initialized
        setTimeout(function() {
            if ($('#edit-payroll-date-mobile').length && !$('#edit-payroll-date-mobile').data('datepicker')) {
                $('#edit-payroll-date-mobile').datepicker({
                    format: 'dd-mm-yyyy',
                    autoclose: true
                });
            }
        }, 100);
        
        $('#edit-payroll-modal-mobile').addClass('show');
        $('body').addClass('mobile-drawer-open');
    });

    // Handle delete action from mobile card
    $(document).on('click', '.payroll-cards-mobile .payroll-card-action-item.payroll-action-delete', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        var href = $(this).data('href');
        var payrollId = $(this).data('payroll-id');
        var reference = $(this).data('reference');
        var employeeName = $(this).data('employee-name');
        var amount = $(this).data('amount');
        var method = $(this).data('method');
        
        // Close menu
        $(this).closest('.payroll-card-actions-menu').hide();
        
        // Populate delete mobile drawer
        $('#delete-payroll-reference-mobile').text(reference || 'N/A');
        $('#delete-payroll-employee-mobile').text(employeeName || 'N/A');
        $('#delete-payroll-amount-mobile').text(amount || 'N/A');
        $('#delete-payroll-method-mobile').text(method || 'N/A');
        
        // Store delete URL for confirmation
        $('#delete-payroll-confirm-mobile').data('href', href);
        
        $('#delete-payroll-modal-mobile').addClass('show');
        $('body').addClass('mobile-drawer-open');
    });
</script>
@endpush
