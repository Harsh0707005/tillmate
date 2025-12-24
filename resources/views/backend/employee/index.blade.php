@extends('backend.layout.main') @section('content')

<x-error-message key="name" />
<x-error-message key="image" />
<x-error-message key="email" />
<x-success-message key="message" />
<x-error-message key="not_permitted" />

<x-success-message key="message" />
<x-error-message key="not_permitted" />

<section style="padding:0;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">MENU</a>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">EMPLOYEES</span>
    </div>
    
    <div class="container-fluid">
        <!-- Main Employee Container -->
        <div class="employee-main-container">
            <!-- Employee Page Header Container -->
            <div class="employee-page-header">
                <div class="employee-page-header-content">
                    <h1 class="employee-page-title">Employees</h1>
                </div>
                @if(in_array("employees-add", $all_permission))
                    <button class="btn employee-add-btn" id="employee-add-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M4.16663 10H15.8333" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10 4.16666V15.8333" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Add Employee</span>
                    </button>
                @endif
            </div>
            
            <!-- Employee Navigation Container -->
            <div class="employee-nav-container">
                <div class="employee-nav-right">
                    <!-- Search Input -->
                    <div class="employee-nav-search">
                        <span class="employee-nav-search-icon">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <input type="text" class="employee-nav-search-input" placeholder="Search by name or ID">
                    </div>
                    
                    <!-- Show Row Dropdown -->
                    <div class="employee-nav-dropdown employee-show-row-container">
                        <button class="employee-nav-dropdown-btn employee-nav-dropdown-btn-show" type="button" id="employee-show-row-btn">
                            <span class="employee-nav-dropdown-icon">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="employee-nav-dropdown-text">Show Row</span>
                            <span class="employee-nav-dropdown-arrow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </button>
                        
                        <!-- Show Row Dropdown Menu -->
                        <div class="employee-show-row-dropdown" id="employee-show-row-dropdown">
                            <div class="employee-show-row-option" data-column="all">
                                <span class="employee-show-row-checkmark">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="employee-show-row-text">Show all</span>
                            </div>
                            <div class="employee-show-row-option" data-column="image">
                                <span class="employee-show-row-checkmark">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="employee-show-row-text">Image</span>
                            </div>
                            <div class="employee-show-row-option" data-column="name">
                                <span class="employee-show-row-checkmark">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="employee-show-row-text">Name</span>
                            </div>
                            <div class="employee-show-row-option" data-column="email">
                                <span class="employee-show-row-checkmark">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="employee-show-row-text">Email</span>
                            </div>
                            <div class="employee-show-row-option" data-column="phone">
                                <span class="employee-show-row-checkmark">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="employee-show-row-text">Phone Number</span>
                            </div>
                            <div class="employee-show-row-option" data-column="department">
                                <span class="employee-show-row-checkmark">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="employee-show-row-text">Department</span>
                            </div>
                            <div class="employee-show-row-option" data-column="address">
                                <span class="employee-show-row-checkmark">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="employee-show-row-text">Address</span>
                            </div>
                            <div class="employee-show-row-option" data-column="staff_id">
                                <span class="employee-show-row-checkmark">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="employee-show-row-text">Staff ID</span>
                            </div>
                            <div class="employee-show-row-option" data-column="actions">
                                <span class="employee-show-row-checkmark">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="employee-show-row-text">Actions</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Export/Print List Dropdown -->
                    <div class="employee-nav-dropdown employee-export-container">
                        <button class="employee-nav-dropdown-btn" type="button" id="employee-export-btn">
                            <span class="employee-nav-dropdown-icon">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="employee-nav-dropdown-text">Export/Print List</span>
                            <span class="employee-nav-dropdown-arrow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </button>
                        
                        <!-- Export Dropdown Menu -->
                        <div class="employee-export-dropdown" id="employee-export-dropdown">
                            <div class="employee-export-option" data-export="pdf">
                                <span class="employee-export-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="employee-export-text">Export as .PDF</span>
                            </div>
                            <div class="employee-export-option" data-export="xlsx">
                                <span class="employee-export-icon">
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
                                <span class="employee-export-text">Export as .XLSX</span>
                            </div>
                            <div class="employee-export-option" data-export="csv">
                                <span class="employee-export-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                        <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                    </svg>
                                </span>
                                <span class="employee-export-text">Export as .CSV</span>
                            </div>
                            <div class="employee-export-option" data-export="print">
                                <span class="employee-export-icon">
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
                                <span class="employee-export-text">Print Employee List</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Employee List Content -->
            <div class="employee-content-section" id="employee-list-content">
                <div class="employee-table-wrapper">
                    <div class="table-responsive">
                        <table id="employee-table" class="table employee-list modern-table" style="width: 100%">
            <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>{{__('db.Image')}}</th>
                    <th>{{__('db.name')}}</th>
                    <th>{{__('db.Email')}}</th>
                    <th>{{__('db.Phone Number')}}</th>
                    <th>{{__('db.Department')}}</th>
                    <th>{{__('db.Address')}}</th>
                    <th>{{__('db.Staff Id')}}</th>
                    <th class="not-exported">{{__('db.action')}}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lims_employee_all as $key=>$employee)
                @php $department = \App\Models\Department::find($employee->department_id); @endphp
                <tr data-id="{{$employee->id}}">
                    <td>{{$key}}</td>
                    @if($employee->image)
                    <td>
                            <img src="{{url('images/employee',$employee->image)}}" height="80" width="80" style="border-radius: 8px; object-fit: cover;">
                    </td>
                    @else
                    <td>No Image</td>
                    @endif
                    <td>{{ $employee->name }}</td>
                    <td>{{ $employee->email}}</td>
                    <td>{{ $employee->phone_number}}</td>
                    <td>{{ $department->name }}</td>
                    <td>{{ $employee->address}}
                            @if($employee->city){{ ', '.$employee->city}}@endif
                            @if($employee->state){{ ', '.$employee->state}}@endif
                            @if($employee->postal_code){{ ', '.$employee->postal_code}}@endif
                            @if($employee->country){{ ', '.$employee->country}}@endif</td>
                    <td>{{ $employee->staff_id }}</td>
                    <td>
                            <div class="employee-action-menu-container" style="position: relative;">
                                <button type="button" class="employee-action-menu-btn" data-employee-id="{{$employee->id}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <circle cx="4" cy="10" r="1.5" fill="currentColor"/>
                                        <circle cx="10" cy="10" r="1.5" fill="currentColor"/>
                                        <circle cx="16" cy="10" r="1.5" fill="currentColor"/>
                                    </svg>
                            </button>
                                <div class="employee-action-menu-dropdown">
                                @if(in_array("employees-edit", $all_permission))
                                    <div class="employee-action-menu-option employee-action-edit" data-employee-id="{{$employee->id}}" data-name="{{$employee->name}}" data-email="{{$employee->email}}" data-phone_number="{{$employee->phone_number}}" data-department_id="{{$employee->department_id}}" data-address="{{$employee->address}}" data-city="{{$employee->city}}" data-state="{{$employee->state}}" data-postal_code="{{$employee->postal_code}}" data-country="{{$employee->country}}" data-staff_id="{{$employee->staff_id}}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                            <path d="M14.0057 8.0025V10.6703C14.0057 12.512 12.5127 14.005 10.671 14.005H5.33545C3.49374 14.005 2.00073 12.512 2.00073 10.6703V5.33472C2.00073 3.49301 3.49374 2 5.33545 2H8.00323" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M11.5911 2.41368C11.8565 2.14849 12.2164 1.99967 12.5916 2C12.9668 2.00034 13.3264 2.1498 13.5913 2.41547V2.41547C13.8567 2.68077 14.0057 3.04064 14.0057 3.41588C14.0057 3.79111 13.8565 4.15095 13.5911 4.41618C13.5907 4.41575 10.8059 7.20042 9.84285 8.16338C9.63305 8.37317 9.35904 8.50667 9.06453 8.54261L8.07892 8.66433C7.87451 8.68958 7.67 8.61815 7.52575 8.47114C7.38149 8.32412 7.31396 8.1183 7.34307 7.9144L7.48889 6.89331C7.5286 6.60885 7.65992 6.34507 7.86294 6.14191C8.5369 5.46766 10.1839 3.82062 11.5911 2.41368Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <span>Edit Employee</span>
                                    </div>
                                @endif
                                @if(in_array("employees-delete", $all_permission))
                                    <div class="employee-action-menu-option employee-action-delete" 
                                         data-employee-id="{{$employee->id}}" 
                                         data-href="{{route('employees.destroy', $employee->id)}}"
                                         data-employee-name="{{$employee->name}}"
                                         data-employee-staff-id="{{$employee->staff_id}}"
                                         data-employee-image="{{$employee->image ? url('images/employee',$employee->image) : ''}}"
                                         data-employee-department="{{$department->name}}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7585 13.9993H5.23855C4.54055 13.9993 3.96055 13.4607 3.90855 12.764L3.31055 4.66602H12.6665L12.0885 12.7607C12.0385 13.4587 11.4579 13.9993 10.7585 13.9993V13.9993Z" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M8.00008 7.33398V11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M2.66675 4.66732H13.3334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M11.3334 4.66667L10.6581 2.86533C10.4627 2.34467 9.96541 2 9.40941 2H6.59075C6.03475 2 5.53741 2.34467 5.34208 2.86533L4.66675 4.66667" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M10.2867 7.33398L10.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M5.71344 7.33398L6.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <span>Delete Employee</span>
                                    </div>
                                @endif
                                </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination Container -->
                    <div class="employee-pagination-container">
                        <!-- Left: Page Info -->
                        <div class="employee-pagination-left">
                            <span class="employee-pagination-info">Page 1 of 1</span>
                        </div>
                        
                        <!-- Middle: Pagination Buttons -->
                        <div class="employee-pagination-middle">
                            <button class="employee-pagination-btn employee-pagination-prev" type="button" disabled>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                            <!-- Page numbers will be dynamically generated -->
                            <button class="employee-pagination-btn employee-pagination-next" type="button">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                        
                        <!-- Right: Rows Per Page -->
                        <div class="employee-pagination-right">
                            <div class="employee-pagination-rows">
                                <span class="employee-pagination-rows-text">10 data per row</span>
                                <span class="employee-pagination-rows-arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Mobile Sort/Filter Section -->
                <div class="employee-mobile-sort-section">
                    <span class="employee-mobile-sort-label">Employee Name</span>
                    <div class="employee-mobile-sort-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M5.60059 9.59998L8.26725 12.2666L10.9339 9.59998" stroke="#6A7282" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5.60059 6.66718L8.26725 4.00051L10.9339 6.66718" stroke="#6A7282" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
                
                <!-- Mobile Card View -->
                <div class="employee-cards-mobile">
                    @foreach($lims_employee_all as $key=>$employee)
                    @php 
                        $department = \App\Models\Department::find($employee->department_id);
                        $fullAddress = $employee->address;
                        if($employee->city) $fullAddress .= ', ' . $employee->city;
                        if($employee->state) $fullAddress .= ', ' . $employee->state;
                        if($employee->postal_code) $fullAddress .= ', ' . $employee->postal_code;
                        if($employee->country) $fullAddress .= ', ' . $employee->country;
                    @endphp
                    <div class="employee-card-mobile" 
                         data-employee-id="{{$employee->id}}"
                         data-employee-name="{{$employee->name}}"
                         data-employee-email="{{$employee->email}}"
                         data-employee-phone="{{$employee->phone_number}}"
                         data-employee-department="{{$department->name}}"
                         data-employee-address="{{$fullAddress}}"
                         data-employee-staff-id="{{$employee->staff_id}}"
                         data-employee-image="{{$employee->image ? url('images/employee',$employee->image) : ''}}">
                        <div class="employee-card-header" onclick="toggleEmployeeCard(this)">
                            <div class="employee-card-photo">
                                @if($employee->image)
                                    <img src="{{url('images/employee',$employee->image)}}" alt="{{ $employee->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 999px; display: block;">
                                @else
                                    <svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16 12C18.2091 12 20 10.2091 20 8C20 5.79086 18.2091 4 16 4C13.7909 4 12 5.79086 12 8C12 10.2091 13.7909 12 16 12Z" fill="#6A7282"/>
                                        <path d="M16 14C11.5817 14 8 17.5817 8 22V24C8 25.1046 8.89543 26 10 26H22C23.1046 26 24 25.1046 24 24V22C24 17.5817 20.4183 14 16 14Z" fill="#6A7282"/>
                                    </svg>
                                @endif
                            </div>
                            <span class="employee-card-name">{{ $employee->name }}</span>
                            <svg class="employee-card-arrow" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M8 10L12 14L16 10" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="employee-card-content">
                            @if($employee->image)
                            <div class="employee-card-data-row">
                                <span class="employee-card-label">Image</span>
                                <span class="employee-card-data">
                                    <img src="{{url('images/employee',$employee->image)}}" height="60" width="60" style="border-radius: 8px; object-fit: cover;">
                                </span>
                            </div>
                            @endif
                            <div class="employee-card-data-row">
                                <span class="employee-card-label">Email</span>
                                <span class="employee-card-data">{{ $employee->email }}</span>
                            </div>
                            <div class="employee-card-data-row">
                                <span class="employee-card-label">Phone Number</span>
                                <span class="employee-card-data">{{ $employee->phone_number }}</span>
                            </div>
                            <div class="employee-card-data-row">
                                <span class="employee-card-label">Department</span>
                                <span class="employee-card-data">{{ $department->name }}</span>
                            </div>
                            <div class="employee-card-data-row">
                                <span class="employee-card-label">Address</span>
                                <span class="employee-card-data">{{ $fullAddress }}</span>
                            </div>
                            <div class="employee-card-data-row">
                                <span class="employee-card-label">Staff ID</span>
                                <span class="employee-card-data">{{ $employee->staff_id }}</span>
                            </div>
                            <div class="employee-card-actions-row">
                                <button type="button" class="employee-card-action-btn" onclick="event.stopPropagation(); toggleEmployeeCardActions(this)">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path d="M12.3378 8.00339C12.3378 8.18757 12.1885 8.33687 12.0044 8.33687C11.8202 8.33687 11.6709 8.18757 11.6709 8.00339C11.6709 7.81922 11.8202 7.66992 12.0044 7.66992C12.1885 7.66992 12.3378 7.81922 12.3378 8.00339" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8.33687 8.00339C8.33687 8.18757 8.18757 8.33687 8.00339 8.33687C7.81922 8.33687 7.66992 8.18757 7.66992 8.00339C7.66992 7.81922 7.81922 7.66992 8.00339 7.66992C8.18757 7.66992 8.33687 7.81922 8.33687 8.00339" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M4.33491 8.00339C4.33491 8.18757 4.18561 8.33687 4.00144 8.33687C3.81727 8.33687 3.66797 8.18757 3.66797 8.00339C3.66797 7.81922 3.81727 7.66992 4.00144 7.66992C4.18561 7.66992 4.33491 7.81922 4.33491 8.00339" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                                <div class="employee-card-actions-menu" style="display: none;">
                                    @if(in_array("employees-edit", $all_permission))
                                    <a href="#" class="employee-card-action-item employee-action-edit" data-employee-id="{{$employee->id}}" data-name="{{$employee->name}}" data-email="{{$employee->email}}" data-phone_number="{{$employee->phone_number}}" data-department_id="{{$employee->department_id}}" data-address="{{$employee->address}}" data-city="{{$employee->city}}" data-state="{{$employee->state}}" data-postal_code="{{$employee->postal_code}}" data-country="{{$employee->country}}" data-staff_id="{{$employee->staff_id}}">Edit Employee</a>
                                    @endif
                                    @if(in_array("employees-delete", $all_permission))
                                    <a href="#" class="employee-card-action-item employee-action-delete" data-employee-id="{{$employee->id}}" data-href="{{route('employees.destroy', $employee->id)}}" data-employee-name="{{$employee->name}}" data-employee-staff-id="{{$employee->staff_id}}" data-employee-image="{{$employee->image ? url('images/employee',$employee->image) : ''}}" data-employee-department="{{$department->name}}">Delete Employee</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Add Employee Modal -->
<div id="employee-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Add Employee')}}</h5>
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
                {!! Form::open(['route' => 'employees.store', 'method' => 'post', 'files' => true]) !!}
                
                <!-- Image Upload Section -->
                <div class="employee-image-upload-section">
                    <div class="employee-image-upload-container">
                        <div class="employee-image-upload-content">
                            <div class="employee-image-avatar">
                                <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16 12C18.2091 12 20 10.2091 20 8C20 5.79086 18.2091 4 16 4C13.7909 4 12 5.79086 12 8C12 10.2091 13.7909 12 16 12Z" fill="#6A7282"/>
                                    <path d="M16 14C11.5817 14 8 17.5817 8 22V24C8 25.1046 8.89543 26 10 26H22C23.1046 26 24 25.1046 24 24V22C24 17.5817 20.4183 14 16 14Z" fill="#6A7282"/>
                                </svg>
                            </div>
                            <div class="employee-image-upload-text">
                                <p class="employee-image-upload-title">Upload Employee's Photo</p>
                                <p class="employee-image-upload-subtitle">Formats allowed are .png, .jpg, .jpeg, .gif</p>
                            </div>
                        </div>
                        <label for="employee-image-upload" class="employee-image-upload-btn">
                            Upload
                            <input type="file" name="image" id="employee-image-upload" accept=".png,.jpg,.jpeg,.gif" style="display: none;">
                        </label>
                    </div>
                </div>
                
                <!-- Form Fields Section -->
                <div class="employee-form-fields-section">
                    <!-- Row 1: Name and Department -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="employee-name-label">{{__('db.name')}} *</label>
                            <input type="text" name="name" required class="form-control employee-name-input" placeholder="Enter employee's name">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="employee-department-label">{{__('db.Department')}} *</label>
                            <div class="employee-department-wrapper">
                                <select class="form-control selectpicker employee-department-select" name="department_id" required data-live-search="true" data-live-search-style="begins" title="Select placement department">
                                    @foreach($lims_department_list as $department)
                                    <option value="{{$department->id}}">{{$department->name}}</option>
                                    @endforeach
                                </select>
                                <span class="employee-department-arrow">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Row 2: Email and Phone Number -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="employee-email-label">{{__('db.Email')}} *</label>
                            <input type="email" name="email" required class="form-control employee-email-input" placeholder="Enter employee's email">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="employee-phone-label">{{__('db.Phone Number')}} *</label>
                            <div class="employee-phone-wrapper">
                                <div class="employee-phone-code">
                                    <span class="employee-phone-code-flag">🇯🇲</span>
                                    <span class="employee-phone-code-text">+1-876</span>
                                </div>
                                <input type="text" name="phone_number" required class="form-control employee-phone-input" placeholder="89999999999">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Row 3: Country and State -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="employee-country-label">{{__('db.Country')}}</label>
                            <div class="employee-country-wrapper">
                                <select class="form-control selectpicker employee-country-select" name="country" data-live-search="true" data-live-search-style="begins" title="Select country">
                                    <option value="Jamaica" selected>Jamaica</option>
                                    <option value="United States">United States</option>
                                    <option value="Canada">Canada</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                </select>
                                <span class="employee-country-arrow">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="employee-state-label">Parish/State</label>
                            <div class="employee-state-wrapper">
                                <select class="form-control selectpicker employee-state-select" name="state" data-live-search="true" data-live-search-style="begins" title="Select a state">
                                    <option value="">Select a state</option>
                                    <option value="Kingston">Kingston</option>
                                    <option value="St. Andrew">St. Andrew</option>
                                    <option value="St. Catherine">St. Catherine</option>
                                    <option value="Clarendon">Clarendon</option>
                                    <option value="Manchester">Manchester</option>
                                    <option value="St. Elizabeth">St. Elizabeth</option>
                                    <option value="Westmoreland">Westmoreland</option>
                                    <option value="Hanover">Hanover</option>
                                    <option value="St. James">St. James</option>
                                    <option value="Trelawny">Trelawny</option>
                                    <option value="St. Ann">St. Ann</option>
                                    <option value="St. Mary">St. Mary</option>
                                    <option value="Portland">Portland</option>
                                    <option value="St. Thomas">St. Thomas</option>
                                </select>
                                <span class="employee-state-arrow">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Row 4: City and Detailed Address -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-6 form-group">
                            <label class="employee-city-label">Town/City</label>
                            <div class="employee-city-wrapper">
                                <select class="form-control selectpicker employee-city-select" name="city" data-live-search="true" data-live-search-style="begins" title="Select a city">
                                    <option value="">Select a city</option>
                                    <option value="Kingston">Kingston</option>
                                    <option value="Montego Bay">Montego Bay</option>
                                    <option value="Spanish Town">Spanish Town</option>
                                    <option value="Portmore">Portmore</option>
                                    <option value="Mandeville">Mandeville</option>
                                    <option value="Ocho Rios">Ocho Rios</option>
                                    <option value="Negril">Negril</option>
                                    <option value="Port Antonio">Port Antonio</option>
                                </select>
                                <span class="employee-city-arrow">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="employee-address-label">Detailed Address</label>
                            <input type="text" name="address" class="form-control employee-address-input" placeholder="Enter detailed address">
                        </div>
                    </div>
                </div>
                
                <!-- Create Account Toggle Section -->
                <div class="employee-create-account-section">
                    <div class="employee-create-account-toggle-container">
                        <label class="employee-create-account-toggle">
                            <input type="checkbox" name="create_account" id="employee-create-account-checkbox" class="employee-create-account-checkbox">
                            <span class="employee-create-account-slider"></span>
                        </label>
                        <div class="employee-create-account-text">
                            <p class="employee-create-account-title">Create an account</p>
                        </div>
                    </div>
                </div>
                
                <!-- Account Creation Fields Section -->
                <div class="employee-account-fields-section" id="employee-account-fields" style="display: none;">
                    <div class="edit-modal-form-row">
                        <div class="col-md-4 form-group">
                            <label class="employee-username-label">Username *</label>
                            <input type="text" name="username" id="employee-username" class="form-control employee-username-input" placeholder="Enter username">
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="employee-password-label">Password *</label>
                            <input type="password" name="password" id="employee-password" class="form-control employee-password-input" placeholder="Enter password">
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="employee-role-label">Role *</label>
                            <div class="employee-role-wrapper">
                                <select class="form-control selectpicker employee-role-select" name="role_id" id="employee-role" data-live-search="true" data-live-search-style="begins" title="Select role">
                                    @if(isset($lims_role_list))
                                        @foreach($lims_role_list as $role)
                                        <option value="{{$role->id}}">{{$role->name}}</option>
                                        @endforeach
                                    @else
                                        <option value="3">Cashier</option>
                                        <option value="4">Manager</option>
                                        <option value="5">Staff</option>
                                    @endif
                                </select>
                                <span class="employee-role-arrow">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Submit Button Section -->
                <div class="employee-submit-btn-container">
                    <button type="submit" class="employee-submit-btn">{{__('Add New Employee')}}</button>
                </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>

<!-- Add Employee Mobile Bottom Sheet -->
<div class="mobile-bottom-sheet" id="employee-modal-mobile">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title">{{__('db.Add Employee')}}</h3>
            <button type="button" class="mobile-bottom-sheet-close" aria-label="Close">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6L18 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-bottom-sheet-body">
            {!! Form::open(['route' => 'employees.store', 'method' => 'post', 'id' => 'employee-mobile-form']) !!}
            {{ csrf_field() }}

            <!-- Employee Information Section -->
            <div class="employee-form-section">
                <div class="employee-form-section-title">Employee Information</div>
                <div class="employee-form-section-content">
                    <!-- Name Field -->
                    <div class="employee-form-group">
                        <label for="employee-name-mobile">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control employee-name-input" id="employee-name-mobile" placeholder="Enter full name" required>
                    </div>

                    <!-- Email Field -->
                    <div class="employee-form-group">
                        <label for="employee-email-mobile">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control employee-email-input" id="employee-email-mobile" placeholder="Enter email address" required>
                    </div>

                    <!-- Phone Number Field -->
                    <div class="employee-form-group employee-phone-group-mobile">
                        <label for="employee-phone-mobile">Phone Number</label>
                        <div class="employee-phone-input-container-mobile">
                            <div class="employee-phone-code-container-mobile">
                                <div class="employee-phone-code-inner-mobile">
                                    <div class="employee-phone-flag-mobile">
                                        <img src="https://flagcdn.com/w20/jm.png" alt="Jamaica" style="width: 20px; height: 20px; border-radius: 999px; object-fit: cover;">
                                    </div>
                                    <span class="employee-phone-code-text-mobile">+1-876</span>
                                </div>
                            </div>
                            <input type="text" name="phone_number" class="form-control employee-phone-input-mobile" id="employee-phone-mobile" placeholder="89999999999">
                        </div>
                    </div>

                    <!-- Department Field -->
                    <div class="employee-form-group">
                        <label for="employee-department-mobile">Department <span class="text-danger">*</span></label>
                        <select name="department_id" class="form-control employee-department-select" id="employee-department-mobile" required>
                            <option value="">Select Department</option>
                            @foreach($lims_department_list as $department)
                                <option value="{{$department->id}}">{{$department->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Role Field -->
                    <div class="employee-form-group">
                        <label for="employee-role-mobile">Role <span class="text-danger">*</span></label>
                        <select name="role_id" class="form-control employee-role-select" id="employee-role-mobile" required>
                            <option value="">Select Role</option>
                            @foreach($lims_role_list as $role)
                                <option value="{{$role->id}}">{{$role->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Staff ID Field -->
                    <div class="employee-form-group">
                        <label for="employee-staff-id-mobile">Staff ID</label>
                        <input type="text" name="staff_id" class="form-control employee-staff-id-input" id="employee-staff-id-mobile" placeholder="Enter staff ID">
                    </div>

                    <!-- Address Fields -->
                    <div class="employee-form-group">
                        <label for="employee-address-mobile">Detailed Address</label>
                        <input type="text" name="address" class="form-control employee-address-input" id="employee-address-mobile" placeholder="Enter detailed address">
                    </div>

                    <!-- Country Field -->
                    <div class="employee-form-group">
                        <label for="employee-country-mobile">Country</label>
                        <select name="country" class="form-control employee-country-select" id="employee-country-mobile">
                            <option value="">Select Country</option>
                            <option value="Jamaica">Jamaica</option>
                            <option value="United States">United States</option>
                            <option value="Canada">Canada</option>
                            <option value="United Kingdom">United Kingdom</option>
                        </select>
                    </div>

                    <!-- State Field -->
                    <div class="employee-form-group">
                        <label for="employee-state-mobile">State</label>
                        <select name="state" class="form-control employee-state-select" id="employee-state-mobile">
                            <option value="">Select State</option>
                        </select>
                    </div>

                    <!-- City Field -->
                    <div class="employee-form-group">
                        <label for="employee-city-mobile">City</label>
                        <select name="city" class="form-control employee-city-select" id="employee-city-mobile">
                            <option value="">Select City</option>
                        </select>
                    </div>

                    <!-- Postal Code Field -->
                    <div class="employee-form-group">
                        <label for="employee-postal-code-mobile">Postal Code</label>
                        <input type="text" name="postal_code" class="form-control employee-postal-code-input" id="employee-postal-code-mobile" placeholder="Enter postal code">
                    </div>
                </div>
            </div>

            <!-- Create Account Toggle Section -->
            <div class="employee-form-section employee-create-account-section-mobile">
                <div class="employee-create-account-toggle-mobile">
                    <label class="employee-create-account-switch-mobile">
                        <input type="checkbox" name="create_account" id="employee-create-account-checkbox-mobile" class="employee-create-account-checkbox">
                        <span class="employee-create-account-slider-mobile"></span>
                    </label>
                    <div class="employee-create-account-text-mobile">
                        <span class="employee-create-account-label-mobile">Create Account</span>
                        <span class="employee-create-account-desc-mobile">Allow employee to access the system</span>
                    </div>
                </div>
            </div>

            <!-- Account Fields (Hidden by default) -->
            <div id="employee-account-fields-mobile" class="employee-account-fields-mobile" style="display: none;">
                <div class="employee-form-group">
                    <label for="employee-username-mobile">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control employee-username-input" id="employee-username-mobile" placeholder="Enter username">
                </div>

                <div class="employee-form-group">
                    <label for="employee-password-mobile">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control employee-password-input" id="employee-password-mobile" placeholder="Enter password">
                </div>
            </div>
        </div>
        <div class="mobile-bottom-sheet-footer">
            <button type="button" class="mobile-bottom-sheet-btn-secondary" id="btn-employee-cancel-mobile">Cancel</button>
            <button type="submit" class="mobile-bottom-sheet-btn-primary" id="btn-employee-submit-mobile" style="flex: 3;">{{__('Add New Employee')}}</button>
        </div>
        {{ Form::close() }}
    </div>
</div>

<!-- Edit Employee Modal -->
<div id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Update Employee')}}</h5>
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
                {!! Form::open(['route' => ['employees.update', 1], 'method' => 'put', 'files' => true]) !!}
                        <input type="hidden" name="employee_id" />
                
                <!-- Image Upload Section -->
                <div class="employee-image-upload-section">
                    <div class="employee-image-upload-container">
                        <div class="employee-image-upload-content">
                            <div class="employee-image-avatar" id="edit-employee-image-preview">
                                <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16 12C18.2091 12 20 10.2091 20 8C20 5.79086 18.2091 4 16 4C13.7909 4 12 5.79086 12 8C12 10.2091 13.7909 12 16 12Z" fill="#6A7282"/>
                                    <path d="M16 14C11.5817 14 8 17.5817 8 22V24C8 25.1046 8.89543 26 10 26H22C23.1046 26 24 25.1046 24 24V22C24 17.5817 20.4183 14 16 14Z" fill="#6A7282"/>
                                </svg>
                    </div>
                            <div class="employee-image-upload-text">
                                <p class="employee-image-upload-title">Upload Employee's Photo</p>
                                <p class="employee-image-upload-subtitle">Formats allowed are .png, .jpg, .jpeg, .gif</p>
                            </div>
                        </div>
                        <label for="edit-employee-image-upload" class="employee-image-upload-btn">
                            Upload
                            <input type="file" name="image" id="edit-employee-image-upload" accept=".png,.jpg,.jpeg,.gif" style="display: none;">
                        </label>
                    </div>
                </div>
                
                <!-- Form Fields Section -->
                <div class="employee-form-fields-section">
                    <!-- Row 1: Name and Department -->
                    <div class="edit-modal-form-row">
                    <div class="col-md-6 form-group">
                            <label class="employee-name-label">{{__('db.name')}} *</label>
                            <input type="text" name="name" required class="form-control employee-name-input" placeholder="Enter employee's name">
                    </div>
                    <div class="col-md-6 form-group">
                            <label class="employee-department-label">{{__('db.Department')}} *</label>
                            <div class="employee-department-wrapper">
                                <select class="form-control selectpicker employee-department-select" name="department_id" required data-live-search="true" data-live-search-style="begins" title="Select placement department">
                            @foreach($lims_department_list as $department)
                            <option value="{{$department->id}}">{{$department->name}}</option>
                            @endforeach
                        </select>
                                <span class="employee-department-arrow">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                    </div>
                        </div>
                    </div>
                    
                    <!-- Row 2: Email and Phone Number -->
                    <div class="edit-modal-form-row">
                    <div class="col-md-6 form-group">
                            <label class="employee-email-label">{{__('db.Email')}} *</label>
                            <input type="email" name="email" required class="form-control employee-email-input" placeholder="Enter employee's email">
                    </div>
                    <div class="col-md-6 form-group">
                            <label class="employee-phone-label">{{__('db.Phone Number')}} *</label>
                            <div class="employee-phone-wrapper">
                                <div class="employee-phone-code">
                                    <span class="employee-phone-code-flag">🇯🇲</span>
                                    <span class="employee-phone-code-text">+1-876</span>
                    </div>
                                <input type="text" name="phone_number" required class="form-control employee-phone-input" placeholder="89999999999">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Row 3: Country and State -->
                    <div class="edit-modal-form-row">
                    <div class="col-md-6 form-group">
                            <label class="employee-country-label">{{__('db.Country')}}</label>
                            <div class="employee-country-wrapper">
                                <select class="form-control selectpicker employee-country-select" name="country" data-live-search="true" data-live-search-style="begins" title="Select country">
                                    <option value="Jamaica">Jamaica</option>
                                    <option value="United States">United States</option>
                                    <option value="Canada">Canada</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                </select>
                                <span class="employee-country-arrow">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                    </div>
                    <div class="col-md-6 form-group">
                            <label class="employee-state-label">Parish/State</label>
                            <div class="employee-state-wrapper">
                                <select class="form-control selectpicker employee-state-select" name="state" data-live-search="true" data-live-search-style="begins" title="Select a state">
                                    <option value="">Select a state</option>
                                    <option value="Kingston">Kingston</option>
                                    <option value="St. Andrew">St. Andrew</option>
                                    <option value="St. Catherine">St. Catherine</option>
                                    <option value="Clarendon">Clarendon</option>
                                    <option value="Manchester">Manchester</option>
                                    <option value="St. Elizabeth">St. Elizabeth</option>
                                    <option value="Westmoreland">Westmoreland</option>
                                    <option value="Hanover">Hanover</option>
                                    <option value="St. James">St. James</option>
                                    <option value="Trelawny">Trelawny</option>
                                    <option value="St. Ann">St. Ann</option>
                                    <option value="St. Mary">St. Mary</option>
                                    <option value="Portland">Portland</option>
                                    <option value="St. Thomas">St. Thomas</option>
                                </select>
                                <span class="employee-state-arrow">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                    </div>
                        </div>
                    </div>
                    
                    <!-- Row 4: City and Detailed Address -->
                    <div class="edit-modal-form-row">
                    <div class="col-md-6 form-group">
                            <label class="employee-city-label">Town/City</label>
                            <div class="employee-city-wrapper">
                                <select class="form-control selectpicker employee-city-select" name="city" data-live-search="true" data-live-search-style="begins" title="Select a city">
                                    <option value="">Select a city</option>
                                    <option value="Kingston">Kingston</option>
                                    <option value="Montego Bay">Montego Bay</option>
                                    <option value="Spanish Town">Spanish Town</option>
                                    <option value="Portmore">Portmore</option>
                                    <option value="Mandeville">Mandeville</option>
                                    <option value="Ocho Rios">Ocho Rios</option>
                                    <option value="Negril">Negril</option>
                                    <option value="Port Antonio">Port Antonio</option>
                                </select>
                                <span class="employee-city-arrow">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                    </div>
                    <div class="col-md-6 form-group">
                            <label class="employee-address-label">Detailed Address</label>
                            <input type="text" name="address" class="form-control employee-address-input" placeholder="Enter detailed address">
                    </div>
                </div>
                </div>
                
                <!-- Create Account Toggle Section -->
                <div class="employee-create-account-section">
                    <div class="employee-create-account-toggle-container">
                        <label class="employee-create-account-toggle">
                            <input type="checkbox" name="create_account" id="edit-employee-create-account-checkbox" class="employee-create-account-checkbox">
                            <span class="employee-create-account-slider"></span>
                        </label>
                        <div class="employee-create-account-text">
                            <p class="employee-create-account-title">Create an account</p>
                        </div>
                    </div>
                </div>
                
                <!-- Account Creation Fields Section -->
                <div class="employee-account-fields-section" id="edit-employee-account-fields" style="display: none;">
                    <div class="edit-modal-form-row">
                        <div class="col-md-4 form-group">
                            <label class="employee-username-label">Username *</label>
                            <input type="text" name="username" id="edit-employee-username" class="form-control employee-username-input" placeholder="Enter username">
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="employee-password-label">Password *</label>
                            <input type="password" name="password" id="edit-employee-password" class="form-control employee-password-input" placeholder="Enter password">
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="employee-role-label">Role *</label>
                            <div class="employee-role-wrapper">
                                <select class="form-control selectpicker employee-role-select" name="role_id" id="edit-employee-role" data-live-search="true" data-live-search-style="begins" title="Select role">
                                    @if(isset($lims_role_list))
                                        @foreach($lims_role_list as $role)
                                        <option value="{{$role->id}}">{{$role->name}}</option>
                                        @endforeach
                                    @else
                                        <option value="3">Cashier</option>
                                        <option value="4">Manager</option>
                                        <option value="5">Staff</option>
                                    @endif
                                </select>
                                <span class="employee-role-arrow">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 9L12 15L18 9" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Submit Button Section -->
                <div class="employee-submit-btn-container">
                    <button type="submit" class="employee-submit-btn">{{__('Save Changes')}}</button>
                </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>

<!-- Delete Employee Confirmation Modal -->
<div id="deleteEmployeeModal" tabindex="-1" role="dialog" aria-labelledby="deleteEmployeeModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content delete-employee-modal-content">
            <!-- Header -->
            <div class="delete-employee-modal-header">
                <button type="button" class="delete-employee-modal-close" data-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <!-- Bottom Content -->
            <div class="delete-employee-modal-body">
                <!-- Delete Icon -->
                <div class="delete-employee-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80" fill="none">
                        <path d="M47.5 4.42578C49.6415 4.42578 51.6957 5.27576 53.21 6.79004C54.7242 8.30431 55.5742 10.3585 55.5742 12.5V14.4258L67.5 14.4258C68.3154 14.4258 69.0972 14.7496 69.6738 15.3262C70.2504 15.9028 70.5742 16.6846 70.5742 17.5C70.5742 18.3154 70.2504 19.0972 69.6738 19.6738C69.0972 20.2504 68.3154 20.5742 67.5 20.5742H65.5742V65C65.5742 66.4785 64.9868 67.896 63.9414 68.9414C62.896 69.9868 61.4785 70.5742 60 70.5742H20C18.5215 70.5742 17.104 69.9868 16.0586 68.9414C15.0132 67.896 14.4258 66.4785 14.4258 65L14.4258 20.5742H12.5C11.6846 20.5742 10.9028 20.2504 10.3262 19.6738C9.74958 19.0972 9.42578 18.3154 9.42578 17.5L9.42969 17.3477C9.46737 16.5877 9.78559 15.8668 10.3262 15.3262C10.9028 14.7496 11.6846 14.4258 12.5 14.4258H24.4258V12.5C24.4258 10.3585 25.2758 8.30432 26.79 6.79004C28.3043 5.27576 30.3585 4.42578 32.5 4.42578L47.5 4.42578ZM32.5 30.5742C31.9893 30.5742 31.4998 30.7776 31.1387 31.1387C30.7776 31.4998 30.5742 31.9893 30.5742 32.5L30.5742 52.5C30.5742 53.0107 30.7776 53.5002 31.1387 53.8613C31.4998 54.2224 31.9893 54.4258 32.5 54.4258C33.0107 54.4258 33.5002 54.2224 33.8613 53.8613C34.2224 53.5002 34.4258 53.0107 34.4258 52.5V32.5C34.4258 31.9893 34.2224 31.4998 33.8613 31.1387C33.5002 30.7776 33.0107 30.5742 32.5 30.5742ZM47.5 30.5742C46.9893 30.5742 46.4998 30.7776 46.1387 31.1387C45.7776 31.4998 45.5742 31.9893 45.5742 32.5V52.5C45.5742 53.0107 45.7776 53.5002 46.1387 53.8613C46.4998 54.2224 46.9893 54.4258 47.5 54.4258C48.0107 54.4258 48.5002 54.2224 48.8613 53.8613C49.2224 53.5002 49.4258 53.0107 49.4258 52.5V32.5C49.4258 31.9893 49.2224 31.4998 48.8613 31.1387C48.5002 30.7776 48.0107 30.5742 47.5 30.5742ZM32.5 10.5742C31.9893 10.5742 31.4998 10.7776 31.1387 11.1387C30.7776 11.4998 30.5742 11.9893 30.5742 12.5V14.4258H49.4258V12.5C49.4258 11.9893 49.2224 11.4998 48.8613 11.1387C48.5002 10.7776 48.0107 10.5742 47.5 10.5742L32.5 10.5742Z" fill="#D54033" stroke="white" stroke-width="1.14914"/>
                    </svg>
                </div>
                
                <!-- Title -->
                <h3 class="delete-employee-title">Delete Employee</h3>
                
                <!-- Description -->
                <p class="delete-employee-description">This action is irreversible.<br>Are you sure you want to delete this employee?</p>
                
                <!-- Employee Info Container -->
                <div class="delete-employee-info-container">
                    <!-- Employee Name Row -->
                    <div class="delete-employee-info-row">
                        <span class="delete-employee-info-label">Employee Name</span>
                        <div class="delete-employee-info-value">
                            <div class="delete-employee-photo">
                                <img id="delete-employee-photo-img" src="" alt="" style="width: 100%; height: 100%; object-fit: cover; border-radius: 999px; display: none;">
                                <svg id="delete-employee-photo-placeholder" width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16 12C18.2091 12 20 10.2091 20 8C20 5.79086 18.2091 4 16 4C13.7909 4 12 5.79086 12 8C12 10.2091 13.7909 12 16 12Z" fill="#6A7282"/>
                                    <path d="M16 14C11.5817 14 8 17.5817 8 22V24C8 25.1046 8.89543 26 10 26H22C23.1046 26 24 25.1046 24 24V22C24 17.5817 20.4183 14 16 14Z" fill="#6A7282"/>
                                </svg>
                            </div>
                            <span class="delete-employee-name" id="delete-employee-name"></span>
                        </div>
                    </div>
                    
                    <!-- Staff ID Row -->
                    <div class="delete-employee-info-row">
                        <span class="delete-employee-info-label">Staff ID</span>
                        <span class="delete-employee-info-value-text" id="delete-employee-staff-id"></span>
                    </div>
                    
                    <!-- Department Row -->
                    <div class="delete-employee-info-row">
                        <span class="delete-employee-info-label">Department</span>
                        <span class="delete-employee-info-value-text" id="delete-employee-department"></span>
                    </div>
                </div>
                
                <!-- Buttons Container -->
                <div class="delete-employee-buttons">
                    <button type="button" class="delete-employee-cancel-btn" data-dismiss="modal">Cancel</button>
                    <button type="button" class="delete-employee-delete-btn" id="delete-employee-confirm-btn">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Employee Mobile Bottom Sheet -->
<div class="mobile-bottom-sheet" id="edit-employee-modal-mobile">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title">{{__('db.Update Employee')}}</h3>
            <button type="button" class="mobile-bottom-sheet-close" aria-label="Close">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6L18 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-bottom-sheet-body">
            {!! Form::open(['route' => ['employees.update', 1], 'method' => 'put', 'files' => true, 'id' => 'edit-employee-mobile-form']) !!}
            <input type="hidden" name="employee_id" id="edit-employee-id-mobile">

            <!-- Employee Information Section -->
            <div class="employee-form-section">
                <div class="employee-form-section-title">Employee Information</div>
                <div class="employee-form-section-content">
                    <!-- Name Field -->
                    <div class="employee-form-group">
                        <label for="edit-employee-name-mobile">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control employee-name-input" id="edit-employee-name-mobile" placeholder="Enter full name" required>
                    </div>

                    <!-- Email Field -->
                    <div class="employee-form-group">
                        <label for="edit-employee-email-mobile">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control employee-email-input" id="edit-employee-email-mobile" placeholder="Enter email address" required>
                    </div>

                    <!-- Phone Number Field -->
                    <div class="employee-form-group employee-phone-group-mobile">
                        <label for="edit-employee-phone-mobile">Phone Number</label>
                        <div class="employee-phone-input-container-mobile">
                            <div class="employee-phone-code-container-mobile">
                                <div class="employee-phone-code-inner-mobile">
                                    <div class="employee-phone-flag-mobile">
                                        <img src="https://flagcdn.com/w20/jm.png" alt="Jamaica" style="width: 20px; height: 20px; border-radius: 999px; object-fit: cover;">
                                    </div>
                                    <span class="employee-phone-code-text-mobile">+1-876</span>
                                </div>
                            </div>
                            <input type="text" name="phone_number" class="form-control employee-phone-input-mobile" id="edit-employee-phone-mobile" placeholder="89999999999">
                        </div>
                    </div>

                    <!-- Department Field -->
                    <div class="employee-form-group">
                        <label for="edit-employee-department-mobile">Department <span class="text-danger">*</span></label>
                        <select name="department_id" class="form-control employee-department-select" id="edit-employee-department-mobile" required>
                            <option value="">Select Department</option>
                            @foreach($lims_department_list as $department)
                                <option value="{{$department->id}}">{{$department->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Staff ID Field -->
                    <div class="employee-form-group">
                        <label for="edit-employee-staff-id-mobile">Staff ID</label>
                        <input type="text" name="staff_id" class="form-control employee-staff-id-input" id="edit-employee-staff-id-mobile" placeholder="Enter staff ID">
                    </div>

                    <!-- Address Fields -->
                    <div class="employee-form-group">
                        <label for="edit-employee-address-mobile">Detailed Address</label>
                        <input type="text" name="address" class="form-control employee-address-input" id="edit-employee-address-mobile" placeholder="Enter detailed address">
                    </div>

                    <!-- Country Field -->
                    <div class="employee-form-group">
                        <label for="edit-employee-country-mobile">Country</label>
                        <select name="country" class="form-control employee-country-select" id="edit-employee-country-mobile">
                            <option value="">Select Country</option>
                            <option value="Jamaica">Jamaica</option>
                            <option value="United States">United States</option>
                            <option value="Canada">Canada</option>
                            <option value="United Kingdom">United Kingdom</option>
                        </select>
                    </div>

                    <!-- State Field -->
                    <div class="employee-form-group">
                        <label for="edit-employee-state-mobile">State</label>
                        <select name="state" class="form-control employee-state-select" id="edit-employee-state-mobile">
                            <option value="">Select State</option>
                        </select>
                    </div>

                    <!-- City Field -->
                    <div class="employee-form-group">
                        <label for="edit-employee-city-mobile">City</label>
                        <select name="city" class="form-control employee-city-select" id="edit-employee-city-mobile">
                            <option value="">Select City</option>
                        </select>
                    </div>

                    <!-- Postal Code Field -->
                    <div class="employee-form-group">
                        <label for="edit-employee-postal-code-mobile">Postal Code</label>
                        <input type="text" name="postal_code" class="form-control employee-postal-code-input" id="edit-employee-postal-code-mobile" placeholder="Enter postal code">
                    </div>
                </div>
            </div>
        </div>
        <div class="mobile-bottom-sheet-footer">
            <button type="button" class="mobile-bottom-sheet-btn-secondary" id="btn-edit-employee-cancel-mobile">Cancel</button>
            <button type="submit" class="mobile-bottom-sheet-btn-primary" id="btn-edit-employee-submit-mobile" style="flex: 3;">{{__('Save Changes')}}</button>
        </div>
        {{ Form::close() }}
    </div>
</div>

<!-- Delete Employee Mobile Bottom Sheet -->
<div class="mobile-bottom-sheet" id="delete-employee-modal-mobile">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title">Delete Employee</h3>
            <button type="button" class="mobile-bottom-sheet-close" aria-label="Close" id="delete-employee-close-mobile">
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
            <h3 style="text-align: center; font-size: 18px; font-weight: 500; color: #030712; margin-bottom: 12px; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">Delete Employee</h3>
            
            <!-- Description -->
            <p style="text-align: center; font-size: 14px; color: #6b7280; margin-bottom: 24px; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; line-height: 1.5;">This action is irreversible.<br>Are you sure you want to delete this employee?</p>
            
            <!-- Employee Info Container -->
            <div style="background: #f9fafb; border-radius: 12px; padding: 16px; margin-bottom: 24px;">
                <!-- Employee Name Row -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #e5e7eb;">
                    <span style="font-size: 14px; color: #6b7280; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">Employee Name</span>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 28px; height: 28px; border-radius: 999px; overflow: hidden; background: #e5e7eb; display: flex; align-items: center; justify-content: center;">
                            <img id="delete-employee-photo-img-mobile" src="" alt="" style="width: 100%; height: 100%; object-fit: cover; border-radius: 999px; display: none;">
                            <svg id="delete-employee-photo-placeholder-mobile" width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M16 12C18.2091 12 20 10.2091 20 8C20 5.79086 18.2091 4 16 4C13.7909 4 12 5.79086 12 8C12 10.2091 13.7909 12 16 12Z" fill="#6A7282"/>
                                <path d="M16 14C11.5817 14 8 17.5817 8 22V24C8 25.1046 8.89543 26 10 26H22C23.1046 26 24 25.1046 24 24V22C24 17.5817 20.4183 14 16 14Z" fill="#6A7282"/>
                            </svg>
                        </div>
                        <span id="delete-employee-name-mobile" style="font-size: 14px; font-weight: 500; color: #030712; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;"></span>
                    </div>
                </div>
                
                <!-- Staff ID Row -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #e5e7eb;">
                    <span style="font-size: 14px; color: #6b7280; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">Staff ID</span>
                    <span id="delete-employee-staff-id-mobile" style="font-size: 14px; font-weight: 500; color: #030712; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;"></span>
                </div>
                
                <!-- Department Row -->
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 14px; color: #6b7280; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">Department</span>
                    <span id="delete-employee-department-mobile" style="font-size: 14px; font-weight: 500; color: #030712; font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;"></span>
                </div>
            </div>
        </div>
        <div class="mobile-bottom-sheet-footer">
            <button type="button" class="mobile-bottom-sheet-btn-secondary" id="delete-employee-cancel-mobile">Cancel</button>
            <button type="button" class="mobile-bottom-sheet-btn-primary" id="delete-employee-confirm-mobile" style="background: #D54033; flex: 3;">Delete</button>
        </div>
    </div>
</div>

@push('css')
<style>
    /* Main Employee Container */
    .employee-main-container {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        align-self: stretch;
        width: 100%;
        min-height: 100vh;
        border-radius: 12px;
        background: var(--Greyscale-0, #FFF);
    }

    /* Employee Page Header Container */
    .employee-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
    }

    /* Employee Page Header Content */
    .employee-page-header-content {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 8px;
        flex: 1 0 0;
        align-self: stretch;
    }

    #employee-table_wrapper{
        margin:0 !important;
    }

    /* Employee Page Title */
    .employee-page-title {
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

    /* Employee Add Button */
    .employee-add-btn {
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

    .employee-add-btn svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .employee-add-btn span {
        color: var(--Greyscale-0, #FFF);
        text-align: center;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .employee-add-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
    }

    .employee-add-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    .employee-add-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Employee Navigation Container */
    .employee-nav-container {
        align-self: stretch;
        padding-bottom: 16px;
        padding-left: 20px;
        padding-right: 20px;
        justify-content: flex-end;
        align-items: center;
        gap: 24px;
        display: inline-flex;
    }

    /* Employee Navigation Right Side */
    .employee-nav-right {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        gap: 12px;
    }

    /* Employee Navigation Dropdown Container */
    .employee-nav-dropdown {
        position: relative;
    }

    /* Employee Navigation Dropdown Button */
    .employee-nav-dropdown-btn {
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

    .employee-nav-dropdown-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .employee-nav-dropdown-btn:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Dropdown Icon */
    .employee-nav-dropdown-icon {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .employee-nav-dropdown-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Dropdown Text */
    .employee-nav-dropdown-text {
        white-space: nowrap;
    }

    /* Dropdown Arrow */
    .employee-nav-dropdown-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .employee-nav-dropdown-arrow svg {
        width: 20px;
        height: 20px;
    }

    /* Show Row Button - Different text color */
    .employee-nav-dropdown-btn-show {
        color: var(--text-black-900, #000);
    }

    /* Employee Navigation Search Container */
    .employee-nav-search {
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
    .employee-nav-search-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        aspect-ratio: 1/1;
    }

    .employee-nav-search-icon svg {
        width: 16px;
        height: 16px;
    }

    /* Search Input */
    .employee-nav-search-input {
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

    .employee-nav-search-input::placeholder {
        color: var(--Greyscale-300, #99A1AF);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .employee-nav-search-input:focus {
        outline: none;
    }

    .employee-nav-search:focus-within {
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Show Row Container */
    .employee-show-row-container {
        position: relative;
    }

    /* Show Row Dropdown */
    .employee-show-row-dropdown {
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

    .employee-show-row-dropdown.show {
        display: flex;
    }

    /* Show Row Option */
    .employee-show-row-option {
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

    .employee-show-row-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Show Row Checkmark */
    .employee-show-row-checkmark {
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

    .employee-show-row-checkmark svg {
        width: 10.667px;
        height: 10.667px;
    }

    /* Show Row Text */
    .employee-show-row-text {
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
    .employee-show-row-option.unchecked .employee-show-row-checkmark {
        background: var(--Greyscale-200, #D1D5DB);
    }

    .employee-show-row-option.unchecked .employee-show-row-checkmark svg {
        display: none;
    }

    /* Export Container */
    .employee-export-container {
        position: relative;
    }

    /* Export Dropdown */
    .employee-export-dropdown {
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

    .employee-export-dropdown.show {
        display: flex;
    }

    /* Export Option */
    .employee-export-option {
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

    .employee-export-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Export Icon */
    .employee-export-icon {
        display: flex;
        width: 16px;
        height: 16px;
        padding: 2px 2.667px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .employee-export-icon svg {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
    }

    /* Specific icon sizes */
    .employee-export-option[data-export="pdf"] .employee-export-icon svg {
        width: 12px;
        height: 13px;
    }

    .employee-export-option[data-export="xlsx"] .employee-export-icon svg {
        width: 16.007px;
        height: 16.007px;
    }

    .employee-export-option[data-export="csv"] .employee-export-icon svg {
        width: 13px;
        height: 10px;
    }

    .employee-export-option[data-export="print"] .employee-export-icon svg {
        width: 12.158px;
        height: 12.159px;
    }

    /* Export Text */
    .employee-export-text {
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
    .employee-table-wrapper .table-responsive {
        /* border: none !important;
        box-shadow: none !important;
        display: flex;
        flex-direction: column;
        flex: 1 0 0;
        align-self: stretch;
        overflow: auto; */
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

    /* Employee Action Menu Container */
    .employee-action-menu-container {
        position: relative;
        display: inline-block;
        z-index: 1;
    }

    /* Action Menu Button (Three Dots) */
    .employee-action-menu-btn {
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

    .employee-action-menu-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .employee-action-menu-btn svg {
        width: 20px;
        height: 20px;
    }

    /* Action Menu Dropdown */
    .employee-action-menu-dropdown {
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

    .employee-action-menu-dropdown.show {
        display: flex;
    }

    /* Action Menu Option */
    .employee-action-menu-option {
        display: flex;
        height: 36px;
        padding: 8px 12px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.2s ease;
        user-select: none;
        -webkit-user-select: none;
        pointer-events: auto;
        position: relative;
        z-index: 1;
    }

    .employee-action-menu-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .employee-action-menu-option:active {
        background: var(--Greyscale-100, #E5E7EB);
    }

    .employee-action-menu-option svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .employee-action-menu-option span {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    .employee-action-delete span {
        color: var(--Alert-Error-100, #D54033);
    }

    /* Employee Content Sections */
    .employee-content-section {
        display: flex;
        height: 634px;
        /* padding: 0 16px 16px 16px; */
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
    }

    /* Employee Table Wrapper */
    .employee-table-wrapper {
        /* display: flex;
        flex-direction: column;
        align-items: flex-start;
        flex: 1 0 0;
        align-self: stretch;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        overflow: hidden; */
    }

    .employee-table-wrapper .modern-table {
        width: 100%;
        margin: 0;
    }

    /* Popup Blur - Employee Modal Backdrop */
    .modal-backdrop.employee-modal-backdrop {
        background: var(--Overlay, rgba(10, 10, 10, 0.40));
        backdrop-filter: blur(8px);
    }

    /* Employee Modal Container */
    #employee-modal .modal-content,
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

    /* Center Employee Modal Horizontally and Vertically */
    #employee-modal.show,
    #editModal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    #employee-modal .modal-dialog,
    #editModal .modal-dialog {
        max-width: 656px;
        margin: auto;
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }

    #employee-modal.show .modal-dialog,
    #editModal.show .modal-dialog {
        transform: none;
    }

    /* Employee Modal Header */
    #employee-modal .modal-header,
    #editModal .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    /* Employee Modal Title */
    #employee-modal .modal-title,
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

    /* Employee Modal Close Button */
    #employee-modal .modal-header .close,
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

    #employee-modal .modal-header .close span,
    #editModal .modal-header .close span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }

    #employee-modal .modal-header .close svg,
    #editModal .modal-header .close svg {
        width: 20px;
        height: 20px;
    }

    #employee-modal .modal-header .close:hover,
    #editModal .modal-header .close:hover {
        opacity: 0.7;
    }

    /* Edit Modal Form Rows - 24px gap between rows */
    #employee-modal .edit-modal-form-row,
    #editModal .edit-modal-form-row {
        display: flex;
        gap: 24px;
        align-items: flex-start;
        margin-bottom: 24px;
    }

    #employee-modal .edit-modal-form-row:last-child,
    #editModal .edit-modal-form-row:last-child {
        margin-bottom: 0;
    }

    /* Edit Modal Form Group - 75px height container for row items */
    #employee-modal .edit-modal-form-row .form-group,
    #editModal .edit-modal-form-row .form-group {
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

    /* Employee Modal Labels */
    .employee-name-label,
    .employee-image-label,
    .employee-department-label,
    .employee-email-label,
    .employee-phone-label,
    .employee-staff-id-label,
    .employee-address-label,
    .employee-city-label,
    .employee-state-label,
    .employee-postal-code-label,
    .employee-country-label {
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

    /* Employee Modal Inputs */
    #employee-modal .edit-modal-form-row .form-group input,
    #editModal .edit-modal-form-row .form-group input,
    .employee-name-input,
    .employee-email-input,
    .employee-staff-id-input,
    .employee-address-input,
    .employee-image-input {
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

    .employee-name-input::placeholder,
    .employee-email-input::placeholder,
    .employee-address-input::placeholder {
        color: var(--Greyscale-400, #6A7282);
    }

    .employee-name-input:focus,
    .employee-email-input:focus,
    .employee-staff-id-input:focus,
    .employee-address-input:focus,
    .employee-image-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Employee Department Wrapper */
    .employee-department-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
        box-sizing: border-box;
    }

    /* Employee Department Select - Bootstrap Select styling */
    .employee-department-wrapper .bootstrap-select {
        width: 100% !important;
        border: none !important;
    }

    .employee-department-wrapper .form-control,
    .employee-department-wrapper .bootstrap-select .form-control {
        border: none !important;
        box-shadow: none !important;
    }

    .employee-department-wrapper .bootstrap-select > .dropdown-toggle {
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

    .employee-department-wrapper .bootstrap-select > .dropdown-toggle:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .employee-department-wrapper .bootstrap-select .filter-option {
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

    .employee-department-wrapper .bootstrap-select .dropdown-toggle::after {
        display: none;
    }

    .employee-department-arrow {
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

    .employee-department-arrow svg {
        width: 24px;
        height: 24px;
    }

    /* Employee Image Upload Section */
    .employee-image-upload-section {
        padding: 24px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .employee-image-upload-container {
        display: flex;
        gap: 16px;
        align-items: center;
        padding: 16px 24px 16px 16px;
        border-radius: 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .employee-image-upload-content {
        display: flex;
        flex: 1 0 0;
        gap: 16px;
        align-items: center;
    }

    .employee-image-avatar {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        background: var(--Greyscale-100, #F3F4F6);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
    }

    .employee-image-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .employee-image-upload-text {
        display: flex;
        flex: 1 0 0;
        flex-direction: column;
        gap: 4px;
    }

    .employee-image-upload-title {
        color: var(--Greyscale-800, #161924);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-weight: 500;
        line-height: 1.5;
        letter-spacing: -0.16px;
        margin: 0;
    }

    .employee-image-upload-subtitle {
        color: var(--Greyscale-600, #5A5C66);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 400;
        line-height: 1.5;
        letter-spacing: -0.12px;
        margin: 0;
    }

    .employee-image-upload-btn {
        display: flex;
        height: 36px;
        padding: 0 16px;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: inset 0px 1.5px 0.5px 0px rgba(255, 255, 255, 0.3);
    }

    .employee-image-upload-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Employee Form Fields Section */
    .employee-form-fields-section {
        padding: 24px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    /* Employee Phone Wrapper */
    .employee-phone-wrapper {
        display: flex;
        height: 48px;
        align-items: center;
        gap: 0;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        overflow: hidden;
        width: 100%;
        box-sizing: border-box;
    }

    .employee-phone-code {
        display: flex;
        height: 100%;
        padding: 4px;
        align-items: center;
        gap: 8px;
        background: var(--Greyscale-50, #F3F4F6);
        border-radius: 6px;
        padding: 8px 14px 8px 12px;
        flex-shrink: 0;
    }

    .employee-phone-code-flag {
        font-size: 16.667px;
        line-height: 1;
    }

    .employee-phone-code-text {
        color: var(--Greyscale-900, #030712);
        font-family: Inter, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.5;
    }

    .employee-phone-input {
        flex: 1 0 0;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: 0px 1px 1.5px 0px rgba(44, 54, 53, 0.03) !important;
        padding-left: 12px !important;
        height: 48px;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        color: var(--Greyscale-900, #030712);
    }

    .employee-phone-input::placeholder {
        color: var(--Greyscale-400, #6A7282);
    }

    .employee-phone-input:focus {
        outline: none;
        box-shadow: 0px 1px 1.5px 0px rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1) !important;
    }

    /* Employee Country/State/City Wrappers - Same as Department */
    .employee-country-wrapper,
    .employee-state-wrapper,
    .employee-city-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
        box-sizing: border-box;
    }

    .employee-country-wrapper .bootstrap-select,
    .employee-state-wrapper .bootstrap-select,
    .employee-city-wrapper .bootstrap-select {
        width: 100% !important;
        border: none !important;
    }

    .employee-country-wrapper .form-control,
    .employee-state-wrapper .form-control,
    .employee-city-wrapper .form-control,
    .employee-country-wrapper .bootstrap-select .form-control,
    .employee-state-wrapper .bootstrap-select .form-control,
    .employee-city-wrapper .bootstrap-select .form-control {
        border: none !important;
        box-shadow: none !important;
    }

    .employee-country-wrapper .bootstrap-select > .dropdown-toggle,
    .employee-state-wrapper .bootstrap-select > .dropdown-toggle,
    .employee-city-wrapper .bootstrap-select > .dropdown-toggle {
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

    .employee-country-wrapper .bootstrap-select > .dropdown-toggle:focus,
    .employee-state-wrapper .bootstrap-select > .dropdown-toggle:focus,
    .employee-city-wrapper .bootstrap-select > .dropdown-toggle:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .employee-country-wrapper .bootstrap-select .filter-option,
    .employee-state-wrapper .bootstrap-select .filter-option,
    .employee-city-wrapper .bootstrap-select .filter-option {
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

    .employee-country-wrapper .bootstrap-select .dropdown-toggle::after,
    .employee-state-wrapper .bootstrap-select .dropdown-toggle::after,
    .employee-city-wrapper .bootstrap-select .dropdown-toggle::after {
        display: none;
    }

    .employee-country-arrow,
    .employee-state-arrow,
    .employee-city-arrow {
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

    .employee-country-arrow svg,
    .employee-state-arrow svg,
    .employee-city-arrow svg {
        width: 24px;
        height: 24px;
    }

    /* Employee Create Account Section */
    .employee-create-account-section {
        padding: 24px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .employee-create-account-toggle-container {
        display: flex;
        gap: 8px;
        align-items: flex-start;
        padding: 8px;
        border-radius: 10px;
        box-shadow: 0px 1px 1.5px 0px rgba(44, 54, 53, 0.03);
    }

    .employee-create-account-toggle {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
        flex-shrink: 0;
    }

    .employee-create-account-checkbox {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .employee-create-account-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: var(--Greyscale-100, #D1D5DC);
        transition: 0.3s;
        border-radius: 12px;
    }

    .employee-create-account-slider:before {
        position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        left: 2px;
        bottom: 2px;
        background-color: white;
        transition: 0.3s;
        border-radius: 50%;
    }

    .employee-create-account-checkbox:checked + .employee-create-account-slider {
        background-color: var(--Primary-500---Base, #2D71F8);
    }

    .employee-create-account-checkbox:checked + .employee-create-account-slider:before {
        transform: translateX(20px);
    }

    .employee-create-account-text {
        display: flex;
        flex: 1 0 0;
        flex-direction: column;
        justify-content: center;
        gap: 4px;
    }

    .employee-create-account-title {
        color: var(--Greyscale-600, #707070);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-weight: 500;
        line-height: 1.5;
        letter-spacing: -0.16px;
        margin: 0;
    }

    /* Employee Account Fields Section */
    .employee-account-fields-section {
        padding: 24px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .employee-account-fields-section .edit-modal-form-row .form-group {
        width: 33.333%;
        flex: 1 1 0;
    }

    /* Employee Username/Password/Role Labels */
    .employee-username-label,
    .employee-password-label,
    .employee-role-label {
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

    /* Employee Username Input */
    .employee-username-input {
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

    .employee-username-input::placeholder {
        color: var(--Greyscale-400, #6A7282);
    }

    .employee-username-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Employee Password Input */
    .employee-password-input {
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

    .employee-password-input::placeholder {
        color: var(--Greyscale-400, #6A7282);
    }

    .employee-password-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Employee Role Wrapper */
    .employee-role-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
        box-sizing: border-box;
    }

    /* Employee Role Select - Bootstrap Select styling */
    .employee-role-wrapper .bootstrap-select {
        width: 100% !important;
        border: none !important;
    }

    .employee-role-wrapper .form-control,
    .employee-role-wrapper .bootstrap-select .form-control {
        border: none !important;
        box-shadow: none !important;
    }

    .employee-role-wrapper .bootstrap-select > .dropdown-toggle {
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

    .employee-role-wrapper .bootstrap-select > .dropdown-toggle:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .employee-role-wrapper .bootstrap-select .filter-option {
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

    .employee-role-wrapper .bootstrap-select .dropdown-toggle::after {
        display: none;
    }

    .employee-role-arrow {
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

    .employee-role-arrow svg {
        width: 24px;
        height: 24px;
    }

    /* Employee Modal Submit Container */
    .employee-submit-btn-container {
        display: flex;
        padding: 24px;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
        margin: 0;
    }

    /* Employee Modal Submit Button */
    .employee-submit-btn {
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

    .employee-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    .employee-submit-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    .employee-submit-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Delete Employee Modal */
    #deleteEmployeeModal .modal-dialog {
        max-width: 620px;
        margin: auto;
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }

    #deleteEmployeeModal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    #deleteEmployeeModal.show .modal-dialog {
        transform: none;
    }

    .delete-employee-modal-content {
        display: flex;
        width: 620px;
        flex-direction: column;
        align-items: center;
        flex-shrink: 0;
        border-radius: 16px;
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    /* Delete Modal Header */
    .delete-employee-modal-header {
        display: flex;
        padding: 24px;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        align-self: stretch;
    }

    .delete-employee-modal-close {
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

    .delete-employee-modal-close:hover {
        opacity: 0.7;
    }

    .delete-employee-modal-close svg {
        width: 20px;
        height: 20px;
    }

    /* Delete Modal Body */
    .delete-employee-modal-body {
        display: flex;
        padding: 0 48px 40px 48px;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 32px;
        align-self: stretch;
    }

    /* Delete Icon */
    .delete-employee-icon {
        width: 80px;
        height: 80px;
        aspect-ratio: 1/1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .delete-employee-icon svg {
        width: 80px;
        height: 80px;
    }

    /* Delete Title */
    .delete-employee-title {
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

    /* Delete Description */
    .delete-employee-description {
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

    /* Employee Info Container */
    .delete-employee-info-container {
        display: flex;
        padding: 24px 0;
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    /* Employee Info Row */
    .delete-employee-info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
    }

    /* Employee Info Label */
    .delete-employee-info-label {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.16px;
    }

    /* Employee Info Value (with photo) */
    .delete-employee-info-value {
        display: flex;
        align-items: center;
        gap: 8px;
        align-self: stretch;
    }

    /* Employee Photo */
    .delete-employee-photo {
        width: 28px;
        height: 28px;
        aspect-ratio: 1/1;
        border-radius: 999px;
        border: 1px solid var(--border-normal-100, #EFEFEF);
        background: lightgray 50% / cover no-repeat;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }

    .delete-employee-photo svg {
        width: 28px;
        height: 28px;
    }

    /* Employee Name */
    .delete-employee-name {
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
    }

    /* Employee Info Value Text */
    .delete-employee-info-value-text {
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

    /* Delete Buttons Container */
    .delete-employee-buttons {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    /* Cancel Button */
    .delete-employee-cancel-btn {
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

    .delete-employee-cancel-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .delete-employee-cancel-btn:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Delete Button */
    .delete-employee-delete-btn {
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

    .delete-employee-delete-btn:hover {
        background: #c0392b;
        box-shadow: 0 0 0 1px #c0392b, 0 0 0 2px #a93226, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    .delete-employee-delete-btn:active {
        background: #a93226;
        box-shadow: 0 0 0 1px #922b21, 0 0 0 2px #7d2419, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    .delete-employee-delete-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #D54033, 0 0 0 2px #B22E23, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(213, 64, 51, 0.2);
    }

    /* Hide default DataTables search and buttons */
    .dataTables_wrapper .dataTables_filter {
        display: none !important;
    }

    .dataTables_wrapper .dt-buttons {
        display: none !important;
    }

    /* Employee Pagination Container */
    .employee-pagination-container {
        display: flex;
        padding: 16px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-radius: 0 0 8px 8px;
        position: relative;
    }

    /* Pagination Left - Page Info */
    .employee-pagination-left {
        display: flex;
        width: 200px;
        align-items: flex-end;
        gap: 10px;
    }

    .employee-pagination-info {
        color: var(--Greyscale-400, #6A7282);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    /* Pagination Middle - Buttons */
    .employee-pagination-middle {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    /* Pagination Button Base */
    .employee-pagination-btn {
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

    .employee-pagination-btn:hover:not(:disabled) {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .employee-pagination-btn:disabled {
        background: var(--Greyscale-100, #E5E7EB);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        cursor: not-allowed;
        opacity: 0.6;
    }

    /* Previous/Next Buttons */
    .employee-pagination-prev,
    .employee-pagination-next {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .employee-pagination-prev:disabled {
        background: var(--Greyscale-100, #E5E7EB);
    }

    /* Page Number Buttons */
    .employee-pagination-page {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .employee-pagination-page.active {
        border: 1px solid var(--Primary-500---Base, #2D71F8);
        background: var(--Greyscale-0, #FFF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    .employee-pagination-page:hover:not(.active) {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Pagination Ellipsis */
    .employee-pagination-ellipsis {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        padding: 0 4px;
    }

    /* Pagination Right - Rows Per Page */
    .employee-pagination-right {
        display: flex;
        align-items: center;
    }

    .employee-pagination-rows {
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

    .employee-pagination-rows:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .employee-pagination-rows-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
    }

    .employee-pagination-rows-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .employee-pagination-rows-arrow svg {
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

    /* Rows Per Page Dropdown */
    .employee-pagination-rows-dropdown {
        position: absolute;
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 8px;
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        padding: 4px;
        min-width: 120px;
        z-index: 1000;
    }

    .employee-pagination-rows-option {
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 6px;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .employee-pagination-rows-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .employee-pagination-rows-option.active {
        background: var(--Primary-50, #EFF6FF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    /* Hide mobile cards on desktop */
    .employee-cards-mobile {
        display: none;
    }

    /* Hide mobile sort section on desktop */
    .employee-mobile-sort-section {
        display: none;
    }

    /* Show desktop table on desktop */
    .employee-table-wrapper {
        display: block;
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

    /* Mobile form styles */
    .employee-form-section {
        margin-bottom: 24px;
    }

    .employee-form-section:last-child {
        margin-bottom: 0;
    }

    .employee-create-account-section-mobile {
        margin-bottom: 0 !important;
    }

    .employee-form-section-title {
        font-size: 16px;
        font-weight: 600;
        color: #030712;
        margin-bottom: 16px;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .employee-form-section-content {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .employee-form-group {
        display: flex;
        flex-direction: column;
    }

    .employee-form-group label {
        font-size: 14px;
        font-weight: 500;
        color: #374151;
        margin-bottom: 8px;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .employee-form-group input,
    .employee-form-group select {
        height: 44px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 0 12px;
        font-size: 16px;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        transition: border-color 0.2s;
    }

    .employee-form-group input:focus,
    .employee-form-group select:focus {
        outline: none;
        border-color: #2d71f8;
        box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .employee-create-account-toggle {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px;
        background: #f9fafb;
        border-radius: 12px;
        margin-bottom: 16px;
    }

    .employee-create-account-switch {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
        flex-shrink: 0;
    }

    .employee-create-account-checkbox {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .employee-create-account-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 24px;
    }

    .employee-create-account-slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    .employee-create-account-checkbox:checked + .employee-create-account-slider {
        background-color: #2d71f8;
    }

    .employee-create-account-checkbox:checked + .employee-create-account-slider:before {
        transform: translateX(20px);
    }

    .employee-create-account-text {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .employee-create-account-label {
        font-size: 14px;
        font-weight: 500;
        color: #030712;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .employee-create-account-desc {
        font-size: 12px;
        color: #6b7280;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .employee-account-fields {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    /* Mobile Phone Number Field Styles */
    .employee-phone-group-mobile {
        display: flex;
        height: 75px;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
    }

    .employee-phone-group-mobile label {
        display: flex;
        flex-direction: column;
        justify-content: center;
        flex: 1 0 0;
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        margin-bottom: 0;
    }

    .employee-phone-input-container-mobile {
        display: flex;
        height: 48px;
        padding: 4px;
        align-items: center;
        flex-shrink: 0;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .employee-phone-input-container-mobile:focus-within {
        border-color: #2d71f8;
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .employee-phone-code-container-mobile {
        display: flex;
        padding: 8px 14px 8px 12px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        border-radius: 6px;
        background: var(--Greyscale-25, #F9FAFB);
    }

    .employee-phone-code-inner-mobile {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .employee-phone-flag-mobile {
        width: 20px;
        height: 20px;
        border-radius: 999px;
        overflow: hidden;
        flex-shrink: 0;
    }

    .employee-phone-code-text-mobile {
        color: var(--Greyscale-900, #030712);
        font-family: Inter, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
    }

    .employee-phone-input-mobile {
        display: flex;
        padding: 8px 12px;
        align-items: center;
        gap: 12px;
        flex: 1 0 0;
        align-self: stretch;
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        border: none;
        border-radius: 0;
        height: auto;
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
    }

    .employee-phone-input-mobile:focus {
        outline: none;
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    /* Mobile Create Account Toggle Styles */
    .employee-create-account-section-mobile {
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .employee-create-account-toggle-mobile {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px;
        background: #f9fafb;
        border-radius: 12px;
        margin-bottom: 0;
        width: 100%;
        box-sizing: border-box;
    }

    .employee-create-account-switch-mobile {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
        flex-shrink: 0;
    }

    .employee-create-account-switch-mobile .employee-create-account-checkbox {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .employee-create-account-slider-mobile {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 24px;
    }

    .employee-create-account-slider-mobile:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    .employee-create-account-checkbox:checked + .employee-create-account-slider-mobile {
        background-color: #2d71f8;
    }

    .employee-create-account-checkbox:checked + .employee-create-account-slider-mobile:before {
        transform: translateX(20px);
    }

    .employee-create-account-text-mobile {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .employee-create-account-label-mobile {
        font-size: 14px;
        font-weight: 500;
        color: #030712;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .employee-create-account-desc-mobile {
        font-size: 12px;
        color: #6b7280;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        line-height: 1.4;
    }

    /* Mobile Account Fields Styles */
    .employee-account-fields-mobile {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-top: 0;
        margin-bottom: 0;
        padding: 0 20px 20px 20px;
        padding-top: 16px;
        border-top: 1px solid #e5e7eb;
        background: #fff;
        clear: both;
        overflow: hidden;
    }

    .employee-account-fields-mobile .employee-form-group {
        margin-bottom: 0;
    }

    /* Ensure proper spacing when account fields are shown */
    .employee-create-account-section-mobile + .employee-account-fields-mobile {
        margin-top: 0;
    }

    /* Hide mobile bottom sheets on desktop */
    @media (min-width: 769px) {
        .mobile-bottom-sheet {
            display: none !important;
        }
    }

    /* Hide desktop modals on mobile */
    @media (max-width: 768px) {
        #employee-modal,
        #editModal,
        #deleteEmployeeModal {
            display: none !important;
        }

        .employee-cards-mobile {
            display: block !important;
            margin-left: -15px;
            margin-right: -15px;
            width: calc(100% + 30px);
            max-width: none;
            padding: 0; /* Ensure padding is removed as per instruction */
        }
        .container-fluid {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        .employee-main-container {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
    }

    /* Mobile drawer open body styles */
    body.mobile-drawer-open {
        overflow: hidden;
        position: fixed;
        width: 100%;
        height: 100%;
    }

    /* Mobile Responsive Styles */
    @media (max-width: 768px) {
        .employee-content-section {
            height: auto;
            min-height: auto;
        }

        .employee-nav-container {
            flex-direction: column;
            gap: 12px;
            padding: 16px;
        }

        .employee-nav-right {
            flex-direction: column;
            width: 100%;
            gap: 12px;
        }

        .employee-nav-search {
            width: 100%;
        }

        .employee-show-row-container,
        .employee-export-container {
            width: 100%;
        }

        .employee-nav-dropdown-btn {
            width: 100%;
            justify-content: space-between;
        }

        /* Hide desktop table on mobile */
        .employee-table-wrapper {
            display: none;
        }

        /* Mobile Sort/Filter Section */
        .employee-mobile-sort-section {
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

        .employee-mobile-sort-label {
            color: #6A7282;
            font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 12px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            letter-spacing: -0.12px;
        }

        .employee-mobile-sort-icon {
            display: flex;
            width: 16px;
            height: 16px;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
        }

        .employee-mobile-sort-icon svg {
            width: 16px;
            height: 16px;
        }

        /* Show mobile cards on mobile */
        .employee-cards-mobile {
            display: block;
            width: 100%;
            padding: 0;
        }

        .employee-card-mobile {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            border-left: none;
            border-right: none;
            border-radius: 0;
            margin-bottom: 0px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .employee-card-mobile:first-child {
            border-top: 1px solid #e5e7eb;
        }

        .employee-card-header {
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

        .employee-card-header:hover {
            background: #f9fafb;
        }

        .employee-card-photo {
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

        .employee-card-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 999px;
            display: block;
        }

        .employee-card-photo svg {
            width: 28px;
            height: 28px;
        }

        .employee-card-name {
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

        .employee-card-arrow {
            display: flex;
            width: 24px;
            height: 24px;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }

        .employee-card-header.expanded .employee-card-arrow {
            transform: rotate(180deg);
        }

        .employee-card-content {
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

        .employee-card-mobile.expanded .employee-card-content {
            max-height: 1000px;
        }

        .employee-card-data-row {
            display: flex;
            min-width: 152px;
            padding: 16px;
            justify-content: space-between;
            align-items: center;
            align-self: stretch;
            border-bottom: 1px solid #E5E7EB;
        }

        .employee-card-label {
            color: #6A7282;
            font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 12px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            letter-spacing: -0.12px;
            flex-shrink: 0;
        }

        .employee-card-data {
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

        .employee-card-actions-row {
            display: flex;
            padding: 16px;
            justify-content: flex-end;
            align-items: center;
            gap: 16px;
            align-self: stretch;
            border-bottom: 1px solid #E5E7EB;
            position: relative;
        }

        .employee-card-mobile:last-child .employee-card-actions-row {
            border-bottom: none;
        }

        .employee-card-action-btn {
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

        .employee-card-action-btn:hover {
            opacity: 0.7;
        }

        .employee-card-actions-menu {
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

        .employee-card-action-item {
            display: block;
            padding: 12px 16px;
            color: #030712;
            text-decoration: none;
            font-size: 14px;
            border-bottom: 1px solid #e5e7eb;
            transition: background 0.2s;
        }

        .employee-card-action-item:last-child {
            border-bottom: none;
        }

        .employee-card-action-item:hover {
            background: #f9fafb;
        }

        .employee-card-empty {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
        }

        .employee-pagination-container {
            flex-direction: column;
            gap: 16px;
            padding: 16px;
            align-items: flex-start;
        }

        .employee-pagination-left {
            width: 100%;
        }

        .employee-pagination-middle {
            width: 100%;
            justify-content: center;
            flex-wrap: wrap;
        }

        .employee-pagination-right {
            width: 100%;
            justify-content: space-between;
        }
    }
</style>
@endpush

@endsection

@push('scripts')
<script type="text/javascript">

    $("ul#hrm").siblings('a').attr('aria-expanded','true');
    $("ul#hrm").addClass("show");
    $("ul#hrm #employee-menu").addClass("active");

    @if(config('database.connections.saleprosaas_landlord'))
        if(localStorage.getItem("message")) {
            alert(localStorage.getItem("message"));
            localStorage.removeItem("message");
        }

        numberOfEmployee = <?php echo json_encode($numberOfEmployee)?>;
        $.ajax({
            type: 'GET',
            async: false,
            url: '{{route("package.fetchData", $general_setting->package_id)}}',
            success: function(data) {
                if(data['number_of_employee'] > 0 && data['number_of_product'] <= numberOfEmployee) {
                    $("a.add-employee-btn").addClass('d-none');
                }
            }
        });
    @endif

    var employee_id = [];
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

    $(document).ready(function() {
        // Handle Add Employee button click - show appropriate modal based on screen size
        $('#employee-add-btn').on('click', function(e) {
            e.preventDefault();
            if ($(window).width() <= 768) {
                // Mobile: Show bottom sheet drawer
                $('#employee-modal-mobile').addClass('show');
                $('body').addClass('mobile-drawer-open');

                // Initialize selectpickers for mobile drawer
                setTimeout(function() {
                    $('#employee-modal-mobile .employee-department-select, #employee-modal-mobile .employee-country-select, #employee-modal-mobile .employee-state-select, #employee-modal-mobile .employee-city-select, #employee-modal-mobile .employee-role-select').each(function() {
                        if (!$(this).data('selectpicker')) {
                            $(this).selectpicker({
                                liveSearch: true,
                                liveSearchStyle: 'begins'
                            });
                        }
                    });
                }, 100);
            } else {
                // Desktop: Show Bootstrap modal
                $('#employee-modal').modal('show');
            }
        });

        // Mobile drawer close handlers
        $('#employee-modal-mobile .mobile-bottom-sheet-close, #btn-employee-cancel-mobile').on('click', function() {
            $('#employee-modal-mobile').removeClass('show');
            $('body').removeClass('mobile-drawer-open');
            // Reset form
            $('#employee-mobile-form')[0].reset();
            $('#employee-create-account-checkbox-mobile').prop('checked', false);
            $('#employee-account-fields-mobile').hide();
            $('#employee-username-mobile').prop('required', false).val('');
            $('#employee-password-mobile').prop('required', false).val('');
            // Reset selectpickers
            $('#employee-modal-mobile .employee-department-select, #employee-modal-mobile .employee-country-select, #employee-modal-mobile .employee-state-select, #employee-modal-mobile .employee-city-select, #employee-modal-mobile .employee-role-select').selectpicker('val', '');
        });

        // Close drawer when clicking overlay
        $('#employee-modal-mobile .mobile-bottom-sheet-overlay').on('click', function() {
            $('#employee-modal-mobile').removeClass('show');
            $('body').removeClass('mobile-drawer-open');
            // Reset form
            $('#employee-mobile-form')[0].reset();
            $('#employee-create-account-checkbox-mobile').prop('checked', false);
            $('#employee-account-fields-mobile').hide();
            $('#employee-username-mobile').prop('required', false).val('');
            $('#employee-password-mobile').prop('required', false).val('');
            // Reset selectpickers
            $('#employee-modal-mobile .employee-department-select, #employee-modal-mobile .employee-country-select, #employee-modal-mobile .employee-state-select, #employee-modal-mobile .employee-city-select, #employee-modal-mobile .employee-role-select').selectpicker('val', '');
        });

        // Create Account Toggle functionality for Mobile Drawer
        $('#employee-create-account-checkbox-mobile').on('change', function() {
            var isChecked = $(this).is(':checked');
            var $accountFields = $('#employee-account-fields-mobile');
            var $username = $('#employee-username-mobile');
            var $password = $('#employee-password-mobile');

            if (isChecked) {
                $accountFields.slideDown(300);
                $username.prop('required', true);
                $password.prop('required', true);
            } else {
                $accountFields.slideUp(300);
                $username.prop('required', false).val('');
                $password.prop('required', false).val('');
            }
        });

        // Mobile drawer form submission
        $('#employee-mobile-form').on('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                url: '{{ route("employees.store") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        // Close drawer
                        $('#employee-modal-mobile').removeClass('show');
                        $('body').removeClass('mobile-drawer-open');
                        // Reset form
                        $('#employee-mobile-form')[0].reset();
                        $('#employee-create-account-checkbox-mobile').prop('checked', false);
                        $('#employee-account-fields-mobile').hide();
                        $('#employee-username-mobile').prop('required', false).val('');
                        $('#employee-password-mobile').prop('required', false).val('');
                        // Reset selectpickers
                        $('#employee-modal-mobile .employee-department-select, #employee-modal-mobile .employee-country-select, #employee-modal-mobile .employee-state-select, #employee-modal-mobile .employee-city-select, #employee-modal-mobile .employee-role-select').selectpicker('val', '');
                        // Refresh page to show new employee
                        location.reload();
                    }
                },
                error: function(xhr) {
                    // Handle validation errors
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        var errorMessages = [];
                        for (var field in errors) {
                            errorMessages.push(errors[field][0]);
                        }
                        alert('Validation Error:\n' + errorMessages.join('\n'));
                    } else {
                        alert('An error occurred while saving the employee.');
                    }
                }
            });
        });

        // Edit Employee Mobile Drawer Close Handlers
        $('#edit-employee-modal-mobile .mobile-bottom-sheet-close, #btn-edit-employee-cancel-mobile').on('click', function() {
            $('#edit-employee-modal-mobile').removeClass('show');
            $('body').removeClass('mobile-drawer-open');
            // Reset selectpickers
            $('#edit-employee-modal-mobile .employee-department-select, #edit-employee-modal-mobile .employee-country-select, #edit-employee-modal-mobile .employee-state-select, #edit-employee-modal-mobile .employee-city-select').selectpicker('val', '');
        });

        // Close edit drawer when clicking overlay
        $('#edit-employee-modal-mobile .mobile-bottom-sheet-overlay').on('click', function() {
            $('#edit-employee-modal-mobile').removeClass('show');
            $('body').removeClass('mobile-drawer-open');
        });

        // Edit Employee Mobile Form Submission
        $('#edit-employee-mobile-form').on('submit', function(e) {
            e.preventDefault();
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
                    $('#edit-employee-modal-mobile').removeClass('show');
                    $('body').removeClass('mobile-drawer-open');
                    // Refresh page to show updated employee
                    location.reload();
                },
                error: function(xhr) {
                    // Handle validation errors
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        var errorMessages = [];
                        for (var field in errors) {
                            errorMessages.push(errors[field][0]);
                        }
                        alert('Validation Error:\n' + errorMessages.join('\n'));
                    } else {
                        alert('An error occurred while updating the employee.');
                    }
                }
            });
        });

        // Edit Employee Modal Save Changes Button Feedback
        $('#editModal form').on('submit', function(e) {
            var $submitBtn = $(this).find('.employee-submit-btn');

            // Disable button and show loading state
            $submitBtn.prop('disabled', true)
                      .css('opacity', '0.6')
                      .html('<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>Saving...');

            // Re-enable button after 5 seconds (fallback in case form doesn't submit)
            setTimeout(function() {
                $submitBtn.prop('disabled', false)
                          .css('opacity', '1')
                          .html('{{__('Save Changes')}}');
            }, 5000);
        });

        // Edit Employee Mobile Save Changes Button Feedback
        $('#edit-employee-mobile-form').on('submit', function(e) {
            var $submitBtn = $(this).find('.mobile-bottom-sheet-btn-primary');

            // Disable button and show loading state
            $submitBtn.prop('disabled', true)
                      .css('opacity', '0.6')
                      .html('<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>Saving...');

            // Re-enable button after 5 seconds (fallback in case form doesn't submit)
            setTimeout(function() {
                $submitBtn.prop('disabled', false)
                          .css('opacity', '1')
                          .html('{{__('Save Changes')}}');
            }, 5000);
        });

        // Delete Employee Mobile Drawer Close Handlers
        $('#delete-employee-modal-mobile .mobile-bottom-sheet-close, #delete-employee-cancel-mobile').on('click', function() {
            $('#delete-employee-modal-mobile').removeClass('show');
            $('body').removeClass('mobile-drawer-open');
        });

        // Close delete drawer when clicking overlay
        $('#delete-employee-modal-mobile .mobile-bottom-sheet-overlay').on('click', function() {
            $('#delete-employee-modal-mobile').removeClass('show');
            $('body').removeClass('mobile-drawer-open');
        });

        // Delete Employee Confirmation on Mobile
        $('#delete-employee-confirm-mobile').on('click', function() {
            var href = $(this).data('href');
            if (href) {
                // Close drawer
                $('#delete-employee-modal-mobile').removeClass('show');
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

        // Add blur backdrop class when employee modal is shown
        $('#employee-modal').on('shown.bs.modal', function() {
            $('.modal-backdrop').addClass('employee-modal-backdrop');
        });

        // Remove blur backdrop class when employee modal closes
        $('#employee-modal').on('hidden.bs.modal', function() {
            $('.modal-backdrop').removeClass('employee-modal-backdrop');
            // Reset create account toggle
            $('#employee-create-account-checkbox').prop('checked', false);
            $('#employee-account-fields').hide();
            $('#employee-username').prop('required', false).val('');
            $('#employee-password').prop('required', false).val('');
            $('#employee-role').prop('required', false).val('').selectpicker('refresh');
        });

        // Edit Modal backdrop blur
        $('#editModal').on('shown.bs.modal', function() {
            $('.modal-backdrop').addClass('employee-modal-backdrop');
        });

        $('#editModal').on('hidden.bs.modal', function() {
            $('.modal-backdrop').removeClass('employee-modal-backdrop');
            // Reset create account toggle
            $('#edit-employee-create-account-checkbox').prop('checked', false);
            $('#edit-employee-account-fields').hide();
            $('#edit-employee-username').prop('required', false).val('');
            $('#edit-employee-password').prop('required', false).val('');
            $('#edit-employee-role').prop('required', false).val('').selectpicker('refresh');
        });

        // Initialize selectpickers for employee modal when it's shown
        $('#employee-modal').on('shown.bs.modal', function() {
            $('#employee-modal .employee-department-select, #employee-modal .employee-country-select, #employee-modal .employee-state-select, #employee-modal .employee-city-select, #employee-modal .employee-role-select').each(function() {
                if (!$(this).data('selectpicker')) {
                    $(this).selectpicker({
                        liveSearch: true,
                        liveSearchStyle: 'begins'
                    });
                }
            });
        });

        // Initialize selectpickers for edit modal when it's shown
        $('#editModal').on('shown.bs.modal', function() {
            $('#editModal .employee-department-select, #editModal .employee-country-select, #editModal .employee-state-select, #editModal .employee-city-select, #editModal .employee-role-select').each(function() {
                if (!$(this).data('selectpicker')) {
                    $(this).selectpicker({
                        liveSearch: true,
                        liveSearchStyle: 'begins'
                    });
                }
            });
        });

        // Image preview functionality for add modal
        $('#employee-image-upload').on('change', function(e) {
            var file = e.target.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var avatar = $('.employee-image-upload-content .employee-image-avatar');
                    avatar.html('<img src="' + e.target.result + '" style="width: 100%; height: 100%; object-fit: cover;">');
                };
                reader.readAsDataURL(file);
            }
        });

        // Image preview functionality for edit modal
        $('#edit-employee-image-upload').on('change', function(e) {
            var file = e.target.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var avatar = $('#edit-employee-image-preview');
                    avatar.html('<img src="' + e.target.result + '" style="width: 100%; height: 100%; object-fit: cover;">');
                };
                reader.readAsDataURL(file);
            }
        });

        // Create Account Toggle functionality for Add Employee Modal
        $('#employee-create-account-checkbox').on('change', function() {
            var isChecked = $(this).is(':checked');
            var $accountFields = $('#employee-account-fields');
            var $username = $('#employee-username');
            var $password = $('#employee-password');
            var $role = $('#employee-role');
            
            if (isChecked) {
                $accountFields.slideDown(300);
                $username.prop('required', true);
                $password.prop('required', true);
                $role.prop('required', true);
            } else {
                $accountFields.slideUp(300);
                $username.prop('required', false).val('');
                $password.prop('required', false).val('');
                $role.prop('required', false).val('').selectpicker('refresh');
            }
        });

        // Create Account Toggle functionality for Edit Employee Modal
        $('#edit-employee-create-account-checkbox').on('change', function() {
            var isChecked = $(this).is(':checked');
            var $accountFields = $('#edit-employee-account-fields');
            var $username = $('#edit-employee-username');
            var $password = $('#edit-employee-password');
            var $role = $('#edit-employee-role');
            
            if (isChecked) {
                $accountFields.slideDown(300);
                $username.prop('required', true);
                $password.prop('required', true);
                $role.prop('required', true);
            } else {
                $accountFields.slideUp(300);
                $username.prop('required', false).val('');
                $password.prop('required', false).val('');
                $role.prop('required', false).val('').selectpicker('refresh');
            }
        });


        // Connect search input to DataTables
        var searchTimeout;
        $('.employee-nav-search-input').on('keyup', function() {
            var value = $(this).val();
            var table = $('#employee-table').DataTable();
            
            // Clear previous timeout
            clearTimeout(searchTimeout);
            
            // Add delay for better performance (debounce)
            searchTimeout = setTimeout(function() {
                table.search(value).draw();
            }, 300);
        });

        // Clear search on escape key
        $('.employee-nav-search-input').on('keydown', function(e) {
            if (e.key === 'Escape') {
                $(this).val('');
                var table = $('#employee-table').DataTable();
                table.search('').draw();
            }
        });

        // Show Row Dropdown Toggle
        $('#employee-show-row-btn').on('click', function(e) {
            e.stopPropagation();
            $('#employee-show-row-dropdown').toggleClass('show');
        });

        // Close show row dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.employee-show-row-container').length) {
                $('#employee-show-row-dropdown').removeClass('show');
            }
        });

        // Show Row Option Click Handler
        $(document).on('click', '.employee-show-row-option', function(e) {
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
                    $('.employee-show-row-option').removeClass('unchecked');
                } else {
                    // Uncheck all options
                    $('.employee-show-row-option').addClass('unchecked');
                }
            } else {
                // If any individual column is unchecked, uncheck "Show all"
                if (option.hasClass('unchecked')) {
                    $('.employee-show-row-option[data-column="all"]').addClass('unchecked');
                } else {
                    // Check if all individual columns are checked
                    var allChecked = true;
                    $('.employee-show-row-option').not('[data-column="all"]').each(function() {
                        if ($(this).hasClass('unchecked')) {
                            allChecked = false;
                            return false;
                        }
                    });
                    if (allChecked) {
                        $('.employee-show-row-option[data-column="all"]').removeClass('unchecked');
                    }
                }
            }
            
            var table = $('#employee-table').DataTable();
            var columnMap = {
                'image': 1,
                'name': 2,
                'email': 3,
                'phone': 4,
                'department': 5,
                'address': 6,
                'staff_id': 7,
                'actions': 8
            };
            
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
        $('#employee-export-btn').on('click', function(e) {
            e.stopPropagation();
            var $dropdown = $('#employee-export-dropdown');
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
        });

        // Close export dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.employee-export-container').length) {
                $('#employee-export-dropdown').removeClass('show');
            }
        });

        // Export Option Click Handler
        $(document).on('click', '.employee-export-option', function(e) {
            e.stopPropagation();
            var option = $(this);
            var exportType = option.data('export');
            var table = $('#employee-table').DataTable();

            $('#employee-export-dropdown').removeClass('show');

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
                        if (typeof cellData === 'string' && cellData.indexOf('<img src=') !== -1) {
                            var regex = /<img.*?src=['"](.*?)['"]/;
                            var match = regex.exec(cellData);
                            cellData = match ? match[1] : '';
                        } else if (typeof cellData === 'string') {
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
            var filename = 'employees_' + new Date().toISOString().split('T')[0];

            switch(exportType) {
                case 'pdf':
                    // For PDF export, we'll use a simple approach
                    var printWindow = window.open('', '_blank');
                    printWindow.document.write('<html><head><title>' + filename + '</title></head><body>');
                    printWindow.document.write('<h1>Employees List</h1>');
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
                    printWindow.document.write('<h1>Employees List</h1>');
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
        $(document).on('click', '.employee-action-menu-btn', function(e) {
            e.stopPropagation();
            var $btn = $(this);
            var $menu = $btn.siblings('.employee-action-menu-dropdown');
            var $container = $btn.closest('.employee-action-menu-container');
            
            // Close all other menus
            $('.employee-action-menu-dropdown').not($menu).removeClass('show');
            
            // Calculate position for fixed positioning
            var btnOffset = $btn.offset();
            var btnHeight = $btn.outerHeight();
            var btnWidth = $btn.outerWidth();
            var menuWidth = 202; // Fixed width from CSS
            
            // Position dropdown below the button, aligned to the right edge
            var leftPos = btnOffset.left + btnWidth - menuWidth;
            // Ensure dropdown doesn't go off-screen
            if (leftPos < 10) {
                leftPos = 10;
            }
            
            // Position dropdown absolutely relative to viewport
            $menu.css({
                'position': 'fixed',
                'top': (btnOffset.top + btnHeight + 4) + 'px',
                'left': leftPos + 'px',
                'right': 'auto',
                'bottom': 'auto'
            });
            
            // Toggle current menu
            $menu.toggleClass('show');
        });

        // Close action menu when clicking outside
        $(document).on('click', function(e) {
            // Don't close if clicking on an option (handled by option's own click handler)
            if ($(e.target).closest('.employee-action-menu-option').length) {
                return;
            }
            // Don't close if clicking on the button (handled by button's own click handler)
            if ($(e.target).closest('.employee-action-menu-btn').length) {
                return;
            }
            // Close if clicking outside the container
            if (!$(e.target).closest('.employee-action-menu-container').length) {
                $('.employee-action-menu-dropdown').removeClass('show');
            }
        });

        // Edit Employee Action
        $(document).on('click', '.employee-action-edit', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var employeeId = $(this).data('employee-id');
            
            // Close menu
            $(this).closest('.employee-action-menu-dropdown').removeClass('show');
            
            // Check if mobile view
            if ($(window).width() <= 768) {
                // Mobile: Show bottom sheet drawer
                // Populate mobile edit modal with data
                $("#edit-employee-id-mobile").val(employeeId);
                $("#edit-employee-name-mobile").val($(this).data('name'));
                $("#edit-employee-department-mobile").val($(this).data('department_id'));
                $("#edit-employee-email-mobile").val($(this).data('email'));
                $("#edit-employee-phone-mobile").val($(this).data('phone_number'));
                $("#edit-employee-address-mobile").val($(this).data('address'));
                $("#edit-employee-city-mobile").val($(this).data('city'));
                $("#edit-employee-state-mobile").val($(this).data('state'));
                $("#edit-employee-country-mobile").val($(this).data('country'));
                $("#edit-employee-postal-code-mobile").val($(this).data('postal_code'));
                $("#edit-employee-staff-id-mobile").val($(this).data('staff_id'));
                
                // Update form action with correct employee ID
                var form = $('#edit-employee-mobile-form');
                var actionUrl = form.attr('action').replace(/\/\d+$/, '') + '/' + employeeId;
                form.attr('action', actionUrl);
                
                // Initialize selectpickers
                setTimeout(function() {
                    $('#edit-employee-modal-mobile .employee-department-select, #edit-employee-modal-mobile .employee-country-select, #edit-employee-modal-mobile .employee-state-select, #edit-employee-modal-mobile .employee-city-select').each(function() {
                        if (!$(this).data('selectpicker')) {
                            $(this).selectpicker({
                                liveSearch: true,
                                liveSearchStyle: 'begins'
                            });
                        }
                    });
                    $('#edit-employee-modal-mobile .employee-department-select, #edit-employee-modal-mobile .employee-country-select, #edit-employee-modal-mobile .employee-state-select, #edit-employee-modal-mobile .employee-city-select').selectpicker('refresh');
                }, 100);
                
                $('#edit-employee-modal-mobile').addClass('show');
                $('body').addClass('mobile-drawer-open');
            } else {
                // Desktop: Show Bootstrap modal
                // Populate edit modal with data
                $("#editModal input[name='employee_id']").val(employeeId);
                $("#editModal input[name='name']").val($(this).data('name'));
                $("#editModal select[name='department_id']").val($(this).data('department_id'));
                $("#editModal input[name='email']").val($(this).data('email'));
                $("#editModal input[name='phone_number']").val($(this).data('phone_number'));
                $("#editModal input[name='address']").val($(this).data('address'));
                $("#editModal select[name='city']").val($(this).data('city'));
                $("#editModal select[name='state']").val($(this).data('state'));
                $("#editModal select[name='country']").val($(this).data('country'));
                $("#editModal input[name='staff_id']").val($(this).data('staff_id'));
                
                // Update form action with correct employee ID
                var form = $('#editModal form');
                var actionUrl = form.attr('action').replace(/\/\d+$/, '') + '/' + employeeId;
                form.attr('action', actionUrl);
                
                // Initialize and refresh selectpickers for edit modal
                $('#editModal .selectpicker').selectpicker('refresh');
                
                $('#editModal').modal('show');
            }
        });

        // Delete Employee Action
        $(document).on('click', '.employee-action-delete', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var href = $(this).data('href');
            var employeeId = $(this).data('employee-id');
            var employeeName = $(this).data('employee-name');
            var employeeStaffId = $(this).data('employee-staff-id');
            var employeeImage = $(this).data('employee-image');
            var employeeDepartment = $(this).data('employee-department');
            
            // Close menu
            $(this).closest('.employee-action-menu-dropdown').removeClass('show');
            
            // Check if mobile view
            if ($(window).width() <= 768) {
                // Mobile: Show bottom sheet drawer
                // Populate mobile delete modal
                $('#delete-employee-name-mobile').text(employeeName || '');
                $('#delete-employee-staff-id-mobile').text(employeeStaffId || 'N/A');
                $('#delete-employee-department-mobile').text(employeeDepartment || 'N/A');
                
                // Set employee photo
                if (employeeImage) {
                    $('#delete-employee-photo-img-mobile').attr('src', employeeImage).show();
                    $('#delete-employee-photo-placeholder-mobile').hide();
                } else {
                    $('#delete-employee-photo-img-mobile').hide();
                    $('#delete-employee-photo-placeholder-mobile').show();
                }
                
                // Store delete URL and employee ID for confirmation
                $('#delete-employee-confirm-mobile').data('href', href).data('employee-id', employeeId);
                
                $('#delete-employee-modal-mobile').addClass('show');
                $('body').addClass('mobile-drawer-open');
            } else {
                // Desktop: Show Bootstrap modal
                // Populate delete modal
                $('#delete-employee-name').text(employeeName || '');
                $('#delete-employee-staff-id').text(employeeStaffId || 'N/A');
                $('#delete-employee-department').text(employeeDepartment || 'N/A');
                
                // Set employee photo
                if (employeeImage) {
                    $('#delete-employee-photo-img').attr('src', employeeImage).show();
                    $('#delete-employee-photo-placeholder').hide();
                } else {
                    $('#delete-employee-photo-img').hide();
                    $('#delete-employee-photo-placeholder').show();
                }
                
                // Store delete URL and employee ID for confirmation
                $('#delete-employee-confirm-btn').data('href', href).data('employee-id', employeeId);
                
                // Show delete modal
                $('#deleteEmployeeModal').modal('show');
            }
        });

        // Delete Employee Confirmation
        $(document).on('click', '#delete-employee-confirm-btn', function(e) {
            e.preventDefault();
            var href = $(this).data('href');
            var employeeId = $(this).data('employee-id');
            
            // Construct delete URL if not provided
            if (!href && employeeId) {
                href = 'employees/' + employeeId;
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

        // Delete Modal backdrop blur
        $('#deleteEmployeeModal').on('shown.bs.modal', function() {
            $('.modal-backdrop').addClass('employee-modal-backdrop');
        });

        $('#deleteEmployeeModal').on('hidden.bs.modal', function() {
            $('.modal-backdrop').removeClass('employee-modal-backdrop');
        });
    });

    $('#employee-table').DataTable( {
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
        'columnDefs': [
            {
                "orderable": false,
                'targets': [0, 1, 8]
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
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f><"d-none"B>>rt',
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
                            if (column === 0 && (data.indexOf('<img src=') != -1)) {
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
                            if (column === 0 && (data.indexOf('<img src=') != -1)) {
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
                text: '<i title="export for device" class="fa fa-tablet"></i>',
                className: 'export-for-device',
                exportOptions: {
                    columns: [7,2],
                    rows: ':visible',
                    format: {
                        body: function ( data, row, column, node ) {
                            return data;
                        }
                    }
                }
            },
            {
                extend: 'print',
                text: '<i title="print" class="fa fa-print"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible',
                },
            },
            {
                text: '<i title="delete" class="dripicons-cross"></i>',
                className: 'buttons-delete',
                action: function ( e, dt, node, config ) {
                    if(user_verified == '1') {
                        employee_id.length = 0;
                        $(':checkbox:checked').each(function(i){
                            if(i){
                                employee_id[i-1] = $(this).closest('tr').data('id');
                            }
                        });
                        if(employee_id.length && confirm("Are you sure want to delete?")) {
                            $.ajax({
                                type:'POST',
                                url:'employees/deletebyselection',
                                data:{
                                    employeeIdArray: employee_id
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
                            // dt.rows({ page: 'current', selected: true }).remove().draw(false);
                        }
                        else if(!employee_id.length)
                            alert('No employee is selected!');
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
        var currentPage = pageInfo.page + 1; // DataTables is 0-indexed
        var totalPages = pageInfo.pages;
        var pageLength = pageInfo.length;
        var start = pageInfo.start + 1;
        var end = pageInfo.end;
        var totalRecords = pageInfo.recordsTotal;

        // Handle 0 results case
        if (totalPages === 0 || totalRecords === 0) {
            $('.employee-pagination-info').text('No data available');
            $('.employee-pagination-prev').prop('disabled', true);
            $('.employee-pagination-next').prop('disabled', true);
            $('.employee-pagination-middle').find('.employee-pagination-page, .employee-pagination-ellipsis').remove();
            
            var rowsText = pageLength === -1 ? 'All' : pageLength;
            $('.employee-pagination-rows-text').text(rowsText + ' data per row');
            return;
        }

        // Update page info text
        $('.employee-pagination-info').text('Page ' + currentPage + ' of ' + totalPages);

        // Update rows per page text
        var rowsText = pageLength === -1 ? 'All' : pageLength;
        $('.employee-pagination-rows-text').text(rowsText + ' data per row');

        // Update previous/next buttons
        $('.employee-pagination-prev').prop('disabled', currentPage === 1);
        $('.employee-pagination-next').prop('disabled', currentPage === totalPages || totalPages === 0);

        // Generate page numbers
        generatePageNumbers(currentPage, totalPages, api);
    }

    function generatePageNumbers(currentPage, totalPages, api) {
        var $middle = $('.employee-pagination-middle');
        // Remove existing page buttons and ellipsis, but keep prev/next
        $middle.find('.employee-pagination-page, .employee-pagination-ellipsis').remove();

        var prevBtn = $middle.find('.employee-pagination-prev');
        var nextBtn = $middle.find('.employee-pagination-next');

        if (totalPages === 0) {
            return; // No pages to show
        }

        if (totalPages <= 7) {
            // Show all pages if 7 or fewer
            for (var i = 1; i <= totalPages; i++) {
                var $btn = $('<button>')
                    .addClass('employee-pagination-btn employee-pagination-page')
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
                .addClass('employee-pagination-btn employee-pagination-page')
                .attr('type', 'button')
                .attr('data-page', 1)
                .text('1');
            if (currentPage === 1) $first.addClass('active');
            nextBtn.before($first);

            if (currentPage > 3) {
                // Add ellipsis after first page
                nextBtn.before($('<span>').addClass('employee-pagination-ellipsis').text('...'));
            }

            // Show pages around current page
            var startPage = Math.max(2, currentPage - 1);
            var endPage = Math.min(totalPages - 1, currentPage + 1);

            for (var i = startPage; i <= endPage; i++) {
                var $btn = $('<button>')
                    .addClass('employee-pagination-btn employee-pagination-page')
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
                nextBtn.before($('<span>').addClass('employee-pagination-ellipsis').text('...'));
            }

            // Show last page
            var $last = $('<button>')
                .addClass('employee-pagination-btn employee-pagination-page')
                .attr('type', 'button')
                .attr('data-page', totalPages)
                .text(totalPages);
            if (currentPage === totalPages) $last.addClass('active');
            nextBtn.before($last);
        }
    }

    // Pagination button click handlers
    $(document).on('click', '.employee-pagination-page', function() {
        var page = parseInt($(this).data('page')) - 1; // DataTables is 0-indexed
        var table = $('#employee-table').DataTable();
        table.page(page).draw('page');
    });

    $(document).on('click', '.employee-pagination-prev', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#employee-table').DataTable();
            table.page('previous').draw('page');
        }
    });

    $(document).on('click', '.employee-pagination-next', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#employee-table').DataTable();
            table.page('next').draw('page');
        }
    });

    // Rows per page dropdown
    $(document).on('click', '.employee-pagination-rows', function(e) {
        e.stopPropagation();
        
        // Remove existing dropdown if any
        $('.employee-pagination-rows-dropdown').remove();
        
        // Create dropdown menu for rows per page
        var $dropdown = $('<div>').addClass('employee-pagination-rows-dropdown');
        var options = [10, 25, 50, -1];
        var labels = ['10', '25', '50', 'All'];
        
        var table = $('#employee-table').DataTable();
        var currentLength = table.page.len();
        
        options.forEach(function(opt, index) {
            var $option = $('<div>')
                .addClass('employee-pagination-rows-option')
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
        var containerOffset = $('.employee-pagination-container').offset();
        
        $dropdown.css({
            position: 'absolute',
            top: offset.top - containerOffset.top + $rows.outerHeight() + 4,
            right: containerOffset.left + $('.employee-pagination-container').outerWidth() - offset.left - $rows.outerWidth(),
            zIndex: 1000
        });

        $('.employee-pagination-container').append($dropdown);

        // Handle option click
        $dropdown.on('click', '.employee-pagination-rows-option', function(e) {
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

    // Toggle employee card expand/collapse on mobile
    function toggleEmployeeCard(headerElement) {
        const card = headerElement.closest('.employee-card-mobile');
        const isExpanded = card.classList.contains('expanded');
        
        // Close any open action menus
        document.querySelectorAll('.employee-card-actions-menu').forEach(menu => {
            menu.style.display = 'none';
        });
        
        if (isExpanded) {
            card.classList.remove('expanded');
            headerElement.classList.remove('expanded');
        } else {
            // Optional: Close other expanded cards
            // document.querySelectorAll('.employee-card-mobile.expanded').forEach(c => {
            //     c.classList.remove('expanded');
            //     c.querySelector('.employee-card-header').classList.remove('expanded');
            // });
            
            card.classList.add('expanded');
            headerElement.classList.add('expanded');
        }
    }

    // Toggle employee card actions menu
    function toggleEmployeeCardActions(buttonElement) {
        const actionsRow = buttonElement.closest('.employee-card-actions-row');
        const menu = actionsRow.querySelector('.employee-card-actions-menu');
        const isVisible = menu.style.display === 'block';
        
        // Close all other menus
        document.querySelectorAll('.employee-card-actions-menu').forEach(m => {
            if (m !== menu) {
                m.style.display = 'none';
            }
        });
        
        // Toggle current menu
        menu.style.display = isVisible ? 'none' : 'block';
    }

    // Close action menus when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.employee-card-actions-row')) {
            document.querySelectorAll('.employee-card-actions-menu').forEach(menu => {
                menu.style.display = 'none';
            });
        }
    });

    // Handle mobile card edit action
    $(document).on('click', '.employee-cards-mobile .employee-action-edit', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        // Close the action menu
        const menu = $(this).closest('.employee-card-actions-menu');
        menu.hide();
        
        // Get employee data from card
        const card = $(this).closest('.employee-card-mobile');
        const employeeId = card.data('employee-id');
        
        // Populate mobile edit modal with data attributes
        $("#edit-employee-id-mobile").val(employeeId);
        $("#edit-employee-name-mobile").val($(this).data('name'));
        $("#edit-employee-department-mobile").val($(this).data('department_id'));
        $("#edit-employee-email-mobile").val($(this).data('email'));
        $("#edit-employee-phone-mobile").val($(this).data('phone_number'));
        $("#edit-employee-address-mobile").val($(this).data('address'));
        $("#edit-employee-city-mobile").val($(this).data('city'));
        $("#edit-employee-state-mobile").val($(this).data('state'));
        $("#edit-employee-country-mobile").val($(this).data('country'));
        $("#edit-employee-postal-code-mobile").val($(this).data('postal_code'));
        $("#edit-employee-staff-id-mobile").val($(this).data('staff_id'));
        
        // Update form action with correct employee ID
        var form = $('#edit-employee-mobile-form');
        var actionUrl = form.attr('action').replace(/\/\d+$/, '') + '/' + employeeId;
        form.attr('action', actionUrl);
        
        // Initialize selectpickers
        setTimeout(function() {
            $('#edit-employee-modal-mobile .employee-department-select, #edit-employee-modal-mobile .employee-country-select, #edit-employee-modal-mobile .employee-state-select, #edit-employee-modal-mobile .employee-city-select').each(function() {
                if (!$(this).data('selectpicker')) {
                    $(this).selectpicker({
                        liveSearch: true,
                        liveSearchStyle: 'begins'
                    });
                }
            });
            $('#edit-employee-modal-mobile .employee-department-select, #edit-employee-modal-mobile .employee-country-select, #edit-employee-modal-mobile .employee-state-select, #edit-employee-modal-mobile .employee-city-select').selectpicker('refresh');
        }, 100);
        
        $('#edit-employee-modal-mobile').addClass('show');
        $('body').addClass('mobile-drawer-open');
    });

    // Handle mobile card delete action
    $(document).on('click', '.employee-cards-mobile .employee-action-delete', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        // Close the action menu
        const menu = $(this).closest('.employee-card-actions-menu');
        menu.hide();
        
        // Get employee data
        var employeeId = $(this).data('employee-id');
        var href = $(this).data('href');
        var employeeName = $(this).data('employee-name');
        var employeeStaffId = $(this).data('employee-staff-id');
        var employeeImage = $(this).data('employee-image');
        var employeeDepartment = $(this).data('employee-department');
        
        // Populate mobile delete modal
        $('#delete-employee-name-mobile').text(employeeName || '');
        $('#delete-employee-staff-id-mobile').text(employeeStaffId || 'N/A');
        $('#delete-employee-department-mobile').text(employeeDepartment || 'N/A');
        
        // Set employee photo
        if (employeeImage) {
            $('#delete-employee-photo-img-mobile').attr('src', employeeImage).show();
            $('#delete-employee-photo-placeholder-mobile').hide();
        } else {
            $('#delete-employee-photo-img-mobile').hide();
            $('#delete-employee-photo-placeholder-mobile').show();
        }
        
        // Store delete URL and employee ID for confirmation
        $('#delete-employee-confirm-mobile').data('href', href).data('employee-id', employeeId);
        
        $('#delete-employee-modal-mobile').addClass('show');
        $('body').addClass('mobile-drawer-open');
    });
</script>
@endpush
