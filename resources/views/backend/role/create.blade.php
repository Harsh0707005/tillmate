@extends('backend.layout.main')
@section('content')

<validation-error fieldName="name" />
<success-message key="message" />
<error-message key="not_permitted" />

<section style="padding:0;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">MENU</a>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">ROLES</span>
    </div>
    
    <div class="container-fluid">
        <!-- Main Role Container -->
        <div class="role-main-container">
            <!-- Role Page Header Container -->
            <div class="role-page-header">
                <div class="role-page-header-content">
                    <h1 class="role-page-title">Roles</h1>
                </div>
                <button class="btn role-add-btn" data-toggle="modal" data-target="#createModal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M4.16663 10H15.8333" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M10 4.16666V15.8333" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>{{__('db.Add Role')}}</span>
                </button>
            </div>
            
            <!-- Role Navigation Container -->
            <div class="role-nav-container">
                <div class="role-nav-right">
                    <!-- Search Input -->
                    <div class="role-nav-search">
                        <span class="role-nav-search-icon">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <input type="text" class="role-nav-search-input" placeholder="Search by name">
                    </div>
                    
                    <!-- Show Row Dropdown -->
                    <div class="role-nav-dropdown role-show-row-container">
                        <button class="role-nav-dropdown-btn role-nav-dropdown-btn-show" type="button" id="role-show-row-btn">
                            <span class="role-nav-dropdown-icon">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="role-nav-dropdown-text">Show Row</span>
                            <span class="role-nav-dropdown-arrow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </button>
                        
                        <!-- Show Row Dropdown Menu -->
                        <div class="role-show-row-dropdown" id="role-show-row-dropdown">
                            <div class="role-show-row-option" data-column="all">
                                <span class="role-show-row-checkmark">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="role-show-row-text">Show all</span>
                            </div>
                            <div class="role-show-row-option" data-column="name">
                                <span class="role-show-row-checkmark">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="role-show-row-text">Name</span>
                            </div>
                            <div class="role-show-row-option" data-column="description">
                                <span class="role-show-row-checkmark">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="role-show-row-text">Description</span>
                            </div>
                            <div class="role-show-row-option" data-column="actions">
                                <span class="role-show-row-checkmark">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="role-show-row-text">Actions</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Export/Print List Dropdown -->
                    <div class="role-nav-dropdown role-export-container">
                        <button class="role-nav-dropdown-btn" type="button" id="role-export-btn">
                            <span class="role-nav-dropdown-icon">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="role-nav-dropdown-text">Export/Print List</span>
                            <span class="role-nav-dropdown-arrow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </button>
                        
                        <!-- Export Dropdown Menu -->
                        <div class="role-export-dropdown" id="role-export-dropdown">
                            <div class="role-export-option" data-export="pdf">
                                <span class="role-export-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="role-export-text">Export as .PDF</span>
                            </div>
                            <div class="role-export-option" data-export="xlsx">
                                <span class="role-export-icon">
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
                                <span class="role-export-text">Export as .XLSX</span>
                            </div>
                            <div class="role-export-option" data-export="csv">
                                <span class="role-export-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                        <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                    </svg>
                                </span>
                                <span class="role-export-text">Export as .CSV</span>
                            </div>
                            <div class="role-export-option" data-export="print">
                                <span class="role-export-icon">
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
                                <span class="role-export-text">Print Role List</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Role List Content -->
            <div class="role-content-section" id="role-list-content">
                <div class="role-table-wrapper">
                    <div class="table-responsive">
                        <table id="role-table" class="table role-list modern-table" style="width: 100%">
            <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>{{__('db.name')}}</th>
                    <th>{{__('db.Description')}}</th>
                    <th class="not-exported">{{__('db.action')}}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lims_role_all as $key=>$role)
                <tr data-id="{{$role->id}}">
                    <td>{{$key}}</td>
                    <td>{{ $role->name }}</td>
                    <td>{{ $role->description }}</td>
                    <td>
                        <div class="role-action-menu-container" style="position: relative;">
                            <button type="button" class="role-action-menu-btn" data-role-id="{{$role->id}}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <circle cx="4" cy="10" r="1.5" fill="currentColor"/>
                                    <circle cx="10" cy="10" r="1.5" fill="currentColor"/>
                                    <circle cx="16" cy="10" r="1.5" fill="currentColor"/>
                                </svg>
                            </button>
                            <div class="role-action-menu-dropdown">
                                <div class="role-action-menu-option role-action-edit" data-role-id="{{$role->id}}" >
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path d="M14.0057 8.0025V10.6703C14.0057 12.512 12.5127 14.005 10.671 14.005H5.33545C3.49374 14.005 2.00073 12.512 2.00073 10.6703V5.33472C2.00073 3.49301 3.49374 2 5.33545 2H8.00323" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.5911 2.41368C11.8565 2.14849 12.2164 1.99967 12.5916 2C12.9668 2.00034 13.3264 2.1498 13.5913 2.41547V2.41547C13.8567 2.68077 14.0057 3.04064 14.0057 3.41588C14.0057 3.79111 13.8565 4.15095 13.5911 4.41618C13.5907 4.41575 10.8059 7.20042 9.84285 8.16338C9.63305 8.37317 9.35904 8.50667 9.06453 8.54261L8.07892 8.66433C7.87451 8.68958 7.67 8.61815 7.52575 8.47114C7.38149 8.32412 7.31396 8.1183 7.34307 7.9144L7.48889 6.89331C7.5286 6.60885 7.65992 6.34507 7.86294 6.14191C8.5369 5.46766 10.1839 3.82062 11.5911 2.41368Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span>{{__('db.edit')}}</span>
                                </div>
                                <div class="role-action-menu-option role-action-permission" data-role-id="{{$role->id}}" data-role-name="{{$role->name}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path d="M8 2C6.34315 2 5 3.34315 5 5C5 6.65685 6.34315 8 8 8C9.65685 8 11 6.65685 11 5C11 3.34315 9.65685 2 8 2Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M3 14C3 11.7909 5.23858 10 8 10C10.7614 10 13 11.7909 13 14" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span>{{__('db.Change Permission')}}</span>
                                </div>
                                @if($role->id > 2 && $role->id != 5)
                                <div class="role-action-menu-option role-action-delete" data-role-id="{{$role->id}}" data-href="{{route('role.destroy', $role->id)}}" data-role-name="{{$role->name}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7585 13.9993H5.23855C4.54055 13.9993 3.96055 13.4607 3.90855 12.764L3.31055 4.66602H12.6665L12.0885 12.7607C12.0385 13.4587 11.4579 13.9993 10.7585 13.9993V13.9993Z" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8.00008 7.33398V11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M2.66675 4.66732H13.3334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M11.3334 4.66667L10.6581 2.86533C10.4627 2.34467 9.96541 2 9.40941 2H6.59075C6.03475 2 5.53741 2.34467 5.34208 2.86533L4.66675 4.66667" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M10.2867 7.33398L10.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5.71344 7.33398L6.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span>{{__('db.delete')}}</span>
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
                    <div class="role-pagination-container">
                        <!-- Left: Page Info -->
                        <div class="role-pagination-left">
                            <span class="role-pagination-info">Page 1 of 1</span>
                        </div>
                        
                        <!-- Middle: Pagination Buttons -->
                        <div class="role-pagination-middle">
                            <button class="role-pagination-btn role-pagination-prev" type="button" disabled>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                            <!-- Page numbers will be dynamically generated -->
                            <button class="role-pagination-btn role-pagination-next" type="button">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                        
                        <!-- Right: Rows Per Page -->
                        <div class="role-pagination-right">
                            <div class="role-pagination-rows">
                                <span class="role-pagination-rows-text">10 data per row</span>
                                <span class="role-pagination-rows-arrow">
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

<div id="createModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Add Role')}}</h5>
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
                {!! Form::open(['route' => 'role.store', 'method' => 'post']) !!}
                
                <!-- Form Fields Section -->
                <div class="role-form-fields-section">
                    <!-- Row 1: Name -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-12 form-group">
                            <label class="role-name-label">{{__('db.name')}} *</label>
                            <input type="text" name="name" required class="form-control role-name-input" placeholder="Enter role name">
                        </div>
                    </div>
                    
                    <!-- Row 2: Description -->
                    <div class="edit-modal-form-row">
                        <div class="col-md-12 form-group">
                            <label class="role-description-label">{{__('db.Description')}}</label>
                            <textarea name="description" rows="5" class="form-control role-description-input" placeholder="Enter role description"></textarea>
                        </div>
                    </div>
                </div>
                
                <input type="hidden" name="is_active" value="1">
                <input type="hidden" name="guard_name" value="web">
                
                <!-- Submit Button Section -->
                <div class="role-submit-btn-container">
                    <button type="submit" class="role-submit-btn">{{__('db.Add Role')}}</button>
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
		      <h5 id="exampleModalLabel" class="modal-title">{{__('db.Update Role')}}</h5>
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
		        {!! Form::open(['route' => ['role.update', 1], 'method' => 'put', 'id' => 'edit-role-form', 'data-base-url' => url('role/')]) !!}
		        
		        <!-- Form Fields Section -->
		        <div class="role-form-fields-section">
		            <!-- Row 1: Name -->
		            <div class="edit-modal-form-row">
		                <div class="col-md-12 form-group">
		                    <label class="role-name-label">{{__('db.name')}} *</label>
		                    <input type="text" name="name" required class="form-control role-name-input" placeholder="Enter role name">
		                </div>
		            </div>
		            
		            <!-- Row 2: Description -->
		            <div class="edit-modal-form-row">
		                <div class="col-md-12 form-group">
		                    <label class="role-description-label">{{__('db.Description')}}</label>
		                    <textarea name="description" rows="5" class="form-control role-description-input" placeholder="Enter role description"></textarea>
		                </div>
		            </div>
		        </div>
		        
		        <input type="hidden" name="role_id">
		        
		        <!-- Submit Button Section -->
		        <div class="role-submit-btn-container">
		            <button type="submit" class="role-submit-btn">{{__('db.Update Role')}}</button>
		        </div>
		        {{ Form::close() }}
		    </div>
		  </div>
	</div>
</div>

<!-- Permission Modal -->
<div id="permissionModal" tabindex="-1" role="dialog" aria-labelledby="permissionModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="permissionModalLabel" class="modal-title">{{__('db.Group Permission')}}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <span aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </button>
            </div>
            <div class="modal-body" id="permission-modal-content">
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer permission-modal-footer">
                <button type="button" id="permission-submit-btn" class="btn btn-primary permission-submit-btn">
                    Submit
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('css')
<style>
    /* Main Role Container */
    .role-main-container {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        align-self: stretch;
        width: 100%;
        min-height: 100vh;
        border-radius: 12px;
        background: var(--Greyscale-0, #FFF);
    }

    /* Role Page Header Container */
    .role-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
    }

    /* Role Page Header Content */
    .role-page-header-content {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 8px;
        flex: 1 0 0;
        align-self: stretch;
    }

    #role-table_wrapper{
        margin:0 !important;
    }

    /* Role Page Title */
    .role-page-title {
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

    /* Role Add Button */
    .role-add-btn {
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
        cursor: pointer;
    }

    .role-add-btn svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .role-add-btn span {
        color: var(--Greyscale-0, #FFF);
        text-align: center;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .role-add-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
    }

    .role-add-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    .role-add-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Role Navigation Container */
    .role-nav-container {
        align-self: stretch;
        padding-bottom: 16px;
        padding-left: 20px;
        padding-right: 20px;
        justify-content: flex-end;
        align-items: center;
        gap: 24px;
        display: inline-flex;
    }

    /* Role Navigation Right Side */
    .role-nav-right {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        gap: 12px;
    }

    /* Role Navigation Dropdown Container */
    .role-nav-dropdown {
        position: relative;
    }

    /* Role Navigation Dropdown Button */
    .role-nav-dropdown-btn {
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

    .role-nav-dropdown-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .role-nav-dropdown-btn:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Dropdown Icon */
    .role-nav-dropdown-icon {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .role-nav-dropdown-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Dropdown Text */
    .role-nav-dropdown-text {
        white-space: nowrap;
    }

    /* Dropdown Arrow */
    .role-nav-dropdown-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .role-nav-dropdown-arrow svg {
        width: 20px;
        height: 20px;
    }

    /* Show Row Button */
    .role-nav-dropdown-btn-show {
        color: var(--text-black-900, #000);
    }

    /* Role Navigation Search Container */
    .role-nav-search {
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
    .role-nav-search-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        aspect-ratio: 1/1;
    }

    .role-nav-search-icon svg {
        width: 16px;
        height: 16px;
    }

    /* Search Input */
    .role-nav-search-input {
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

    .role-nav-search-input::placeholder {
        color: var(--Greyscale-300, #99A1AF);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .role-nav-search-input:focus {
        outline: none;
    }

    .role-nav-search:focus-within {
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Show Row Container */
    .role-show-row-container {
        position: relative;
    }

    /* Show Row Dropdown */
    .role-show-row-dropdown {
        display: none;
        position: fixed;
        width: 163px;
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

    .role-show-row-dropdown.show {
        display: flex;
    }

    /* Show Row Option */
    .role-show-row-option {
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

    .role-show-row-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Show Row Checkmark */
    .role-show-row-checkmark {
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

    .role-show-row-checkmark svg {
        width: 10.667px;
        height: 10.667px;
    }

    /* Show Row Text */
    .role-show-row-text {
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
    .role-show-row-option.unchecked .role-show-row-checkmark {
        background: var(--Greyscale-200, #D1D5DB);
    }

    .role-show-row-option.unchecked .role-show-row-checkmark svg {
        display: none;
    }

    /* Export Container */
    .role-export-container {
        position: relative;
    }

    /* Export Dropdown */
    .role-export-dropdown {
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

    .role-export-dropdown.show {
        display: flex;
    }

    /* Export Option */
    .role-export-option {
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

    .role-export-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Export Icon */
    .role-export-icon {
        display: flex;
        width: 16px;
        height: 16px;
        padding: 2px 2.667px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .role-export-icon svg {
        max-width: 100%;
        max-height: 100%;
    }

    /* Export Text */
    .role-export-text {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    /* Role Content Section */
    .role-content-section {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        align-self: stretch;
        padding: 0 20px 20px 20px;
    }

    /* Role Table Wrapper */
    .role-table-wrapper {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        align-self: stretch;
        border-radius: 8px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        overflow: hidden;
    }

    /* Action Menu Container */
    .role-action-menu-container {
        position: relative;
    }

    /* Action Menu Button */
    .role-action-menu-btn {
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
    }

    .role-action-menu-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    /* Action Menu Dropdown */
    .role-action-menu-dropdown {
        display: none;
        position: fixed;
        width: 180px;
        padding: 4px;
        flex-direction: column;
        border-radius: 8px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        z-index: 1100;
    }

    .role-action-menu-dropdown.show {
        display: flex;
    }

    /* Action Menu Option */
    .role-action-menu-option {
        display: flex;
        height: 36px;
        padding: 8px 12px;
        align-items: center;
        gap: 8px;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.2s ease;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
    }

    .role-action-menu-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .role-action-menu-option svg {
        width: 16px;
        height: 16px;
    }

    /* Role Pagination Container */
    .role-pagination-container {
        display: flex;
        padding: 16px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-radius: 0 0 8px 8px;
        position: relative;
    }

    /* Pagination Left - Page Info */
    .role-pagination-left {
        display: flex;
        width: 200px;
        align-items: flex-end;
        gap: 10px;
    }

    .role-pagination-info {
        color: var(--Greyscale-400, #6A7282);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    /* Pagination Middle - Buttons */
    .role-pagination-middle {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    /* Pagination Button Base */
    .role-pagination-btn {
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

    .role-pagination-btn:hover:not(:disabled) {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .role-pagination-btn:disabled {
        background: var(--Greyscale-100, #E5E7EB);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        cursor: not-allowed;
        opacity: 0.6;
    }

    /* Previous/Next Buttons */
    .role-pagination-prev,
    .role-pagination-next {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .role-pagination-prev:disabled {
        background: var(--Greyscale-100, #E5E7EB);
    }

    /* Page Number Buttons */
    .role-pagination-page {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .role-pagination-page.active {
        border: 1px solid var(--Primary-500---Base, #2D71F8);
        background: var(--Greyscale-0, #FFF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    .role-pagination-page:hover:not(.active) {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Pagination Ellipsis */
    .role-pagination-ellipsis {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        padding: 0 4px;
    }

    /* Pagination Right - Rows Per Page */
    .role-pagination-right {
        display: flex;
        align-items: center;
    }

    .role-pagination-rows {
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

    .role-pagination-rows:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .role-pagination-rows-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
    }

    .role-pagination-rows-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .role-pagination-rows-arrow svg {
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

    .dataTables_wrapper .dataTables_filter {
        display: none !important;
    }

    .dataTables_wrapper .dt-buttons {
        display: none !important;
    }

    /* Rows Per Page Dropdown */
    .role-pagination-rows-dropdown {
        position: absolute;
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 8px;
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        padding: 4px;
        min-width: 120px;
        z-index: 1000;
    }

    .role-pagination-rows-option {
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 6px;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .role-pagination-rows-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .role-pagination-rows-option.active {
        background: var(--Primary-50, #EFF6FF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    /* Role Modal Styles */
    #createModal .modal-dialog,
    #editModal .modal-dialog {
        max-width: 656px;
        margin: auto;
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }

    #createModal.show .modal-dialog,
    #editModal.show .modal-dialog {
        transform: none;
    }

    /* Role Modal Header */
    #createModal .modal-header,
    #editModal .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    /* Role Modal Title */
    #createModal .modal-title,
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

    /* Role Modal Close Button */
    #createModal .modal-header .close,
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

    #createModal .modal-header .close span,
    #editModal .modal-header .close span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }

    #createModal .modal-header .close svg,
    #editModal .modal-header .close svg {
        width: 20px;
        height: 20px;
    }

    #createModal .modal-header .close:hover,
    #editModal .modal-header .close:hover {
        opacity: 0.7;
    }

    /* Edit Modal Form Rows */
    #createModal .edit-modal-form-row,
    #editModal .edit-modal-form-row {
        display: flex;
        gap: 24px;
        align-items: flex-start;
        margin-bottom: 24px;
    }

    #createModal .edit-modal-form-row:last-child,
    #editModal .edit-modal-form-row:last-child {
        margin-bottom: 0;
    }

    /* Edit Modal Form Group */
    #createModal .edit-modal-form-row .form-group,
    #editModal .edit-modal-form-row .form-group {
        display: flex;
        height: auto;
        min-height: 75px;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        flex: 1 1 0;
        min-width: 0;
        width: 100%;
        margin-bottom: 0;
    }

    /* Role Modal Labels */
    .role-name-label,
    .role-description-label {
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

    /* Role Modal Inputs */
    .role-name-input {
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

    .role-name-input::placeholder {
        color: var(--Greyscale-400, #6A7282);
    }

    .role-name-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Role Description Input */
    .role-description-input {
        display: flex;
        min-height: 120px;
        padding: 8px 12px;
        align-items: flex-start;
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
        resize: vertical;
    }

    .role-description-input::placeholder {
        color: var(--Greyscale-400, #6A7282);
    }

    .role-description-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Role Form Fields Section */
    .role-form-fields-section {
        padding: 24px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    /* Role Modal Submit Container */
    .role-submit-btn-container {
        display: flex;
        padding: 24px;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
        margin: 0;
    }

    /* Role Modal Submit Button */
    .role-submit-btn {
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

    .role-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    .role-submit-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    .role-submit-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Permission Modal Styles */
    #permissionModal .modal-dialog {
        max-width: 90%;
        margin: 1.75rem auto;
        display: flex;
        flex-direction: column;
        max-height: calc(100vh - 3.5rem);
    }

    #permissionModal .modal-content {
        display: flex;
        flex-direction: column;
        max-height: 100%;
        overflow: hidden;
    }

    #permissionModal .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    #permissionModal .modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    #permissionModal .modal-header .close {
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

    #permissionModal .permission-table {
        margin-bottom: 0;
    }

    #permissionModal .permission-table th {
        background-color: #f8f9fa;
        font-weight: 600;
        padding: 12px;
    }

    #permissionModal .permission-table td {
        padding: 10px 12px;
        vertical-align: middle;
    }

    #permissionModal .checkbox {
        display: inline-block;
        margin: 0;
    }

    #permissionModal .form-group {
        margin-top: 20px;
        padding: 0 15px;
    }

    /* Permission Modal Footer */
    #permissionModal .permission-modal-footer {
        display: flex;
        padding: 24px;
        justify-content: center;
        align-items: center;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        position: sticky;
        bottom: 0;
        z-index: 10;
        margin: 0;
        flex-shrink: 0;
    }

    #permissionModal .permission-submit-btn {
        display: flex;
        width: 100%;
        height: 48px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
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

    #permissionModal .permission-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    #permissionModal .permission-submit-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    #permissionModal .permission-submit-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Permission Modal Body - Add padding bottom to account for sticky footer */
    #permissionModal .modal-body {
        flex: 1 1 auto;
        overflow-y: auto;
        padding: 24px;
        padding-bottom: 20px;
    }
</style>
@endpush

@push('scripts')
<script type="text/javascript">

    $("ul#setting").siblings('a').attr('aria-expanded','true');
    $("ul#setting").addClass("show");
    $("ul#setting #role-menu").addClass("active");

    $(document).ready(function() {
        // Connect search input to DataTables
        $('.role-nav-search-input').on('keyup', function() {
            var table = $('#role-table').DataTable();
            table.search(this.value).draw();
        });

        // Show Row Dropdown Toggle
        $('#role-show-row-btn').on('click', function(e) {
            e.stopPropagation();
            var $dropdown = $('#role-show-row-dropdown');
            var $btn = $(this);

            if ($dropdown.hasClass('show')) {
                $dropdown.removeClass('show');
            } else {
                var btnOffset = $btn.offset();
                var btnHeight = $btn.outerHeight();

                $dropdown.css({
                    'top': (btnOffset.top + btnHeight + 8) + 'px',
                    'left': (btnOffset.left + $btn.outerWidth() - $dropdown.outerWidth()) + 'px'
                });

                $dropdown.addClass('show');
            }
        });

        // Close show row dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.role-show-row-container').length) {
                $('#role-show-row-dropdown').removeClass('show');
            }
        });

        // Show Row Option Click Handler
        $(document).on('click', '.role-show-row-option', function(e) {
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
                    $('.role-show-row-option').removeClass('unchecked');
                } else {
                    // Uncheck all options
                    $('.role-show-row-option').addClass('unchecked');
                }
            } else {
                // If any individual column is unchecked, uncheck "Show all"
                if (option.hasClass('unchecked')) {
                    $('.role-show-row-option[data-column="all"]').addClass('unchecked');
                } else {
                    // Check if all individual columns are checked
                    var allChecked = true;
                    $('.role-show-row-option').not('[data-column="all"]').each(function() {
                        if ($(this).hasClass('unchecked')) {
                            allChecked = false;
                            return false;
                        }
                    });
                    if (allChecked) {
                        $('.role-show-row-option[data-column="all"]').removeClass('unchecked');
                    }
                }
            }
            
            var table = $('#role-table').DataTable();
            var columnMap = {
                'name': 1,
                'description': 2,
                'actions': 3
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
        $('#role-export-btn').on('click', function(e) {
            e.stopPropagation();
            var $dropdown = $('#role-export-dropdown');
            var $btn = $(this);

            if ($dropdown.hasClass('show')) {
                $dropdown.removeClass('show');
            } else {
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
            if (!$(e.target).closest('.role-export-container').length) {
                $('#role-export-dropdown').removeClass('show');
            }
        });

        // Export Option Click Handler
        $(document).on('click', '.role-export-option', function(e) {
            e.stopPropagation();
            var option = $(this);
            var exportType = option.data('export');
            var table = $('#role-table').DataTable();

            $('#role-export-dropdown').removeClass('show');

            if (exportType === 'pdf') {
                table.button('.buttons-pdf').trigger();
            } else if (exportType === 'xlsx') {
                table.button('.buttons-excel').trigger();
            } else if (exportType === 'csv') {
                table.button('.buttons-csv').trigger();
            } else if (exportType === 'print') {
                table.button('.buttons-print').trigger();
            }
        });

        // Action Menu Toggle
        $(document).on('click', '.role-action-menu-btn', function(e) {
            e.stopPropagation();
            var $menu = $(this).siblings('.role-action-menu-dropdown');
            $('.role-action-menu-dropdown').not($menu).removeClass('show').css({
                'top': '',
                'left': ''
            });

            if ($menu.hasClass('show')) {
                $menu.removeClass('show');
            } else {
                // Position the dropdown relative to the button
                var $btn = $(this);
                var btnOffset = $btn.offset();
                var btnHeight = $btn.outerHeight();
                var btnWidth = $btn.outerWidth();

                $menu.css({
                    'top': (btnOffset.top + btnHeight + 4) + 'px',
                    'left': (btnOffset.left + btnWidth - $menu.outerWidth()) + 'px'
                });

                $menu.addClass('show');
            }
        });

        // Close action menu when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.role-action-menu-container').length) {
                $('.role-action-menu-dropdown').removeClass('show').css({
                    'top': '',
                    'left': ''
                });
            }
        });

        // Edit Role Handler
        $(document).on('click', '.role-action-edit', function(e) {
            e.preventDefault();
            var roleId = $(this).data('role-id');
            var url = "{{ url('role') }}/" + roleId + "/edit";

            $.get(url, function(data) {
                // Update form action URL
                var form = $('#edit-role-form');
                form.attr('action', "{{ url('role') }}/" + data['id']);
                
                // Update form fields
                $("#editModal input[name='name']").val(data['name']);
                $("#editModal textarea[name='description']").val(data['description'] || '');
                $("#editModal input[name='role_id']").val(data['id']);
                
                // Close action menu
                $('.role-action-menu-dropdown').removeClass('show').css({
                    'top': '',
                    'left': ''
                });
                
                // Open modal
                $('#editModal').modal('show');
            }).fail(function(xhr) {
                var message = 'Unable to load role details.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                alert(message);
            });
        });

        // Delete Role Handler
        $(document).on('click', '.role-action-delete', function(e) {
            e.preventDefault();
            if (confirm("Are you sure want to delete?")) {
                var href = $(this).data('href');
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

        // Change Permission Handler
        $(document).on('click', '.role-action-permission', function() {
            var roleId = $(this).data('role-id');
            var roleName = $(this).data('role-name');

            // Update modal title
            $('#permissionModalLabel').text(roleName + ' ' + '{{__("db.Group Permission")}}');

            // Show loading spinner
            $('#permission-modal-content').html('<div class="text-center"><div class="spinner-border" role="status"><span class="sr-only">Loading...</span></div></div>');

            // Hide footer button while loading
            $('.permission-modal-footer').hide();

            // Close action menu
            $('.role-action-menu-dropdown').removeClass('show').css({
                'top': '',
                'left': ''
            });

            // Open modal
            $('#permissionModal').modal('show');

            // Load permissions via AJAX
            $.get("role/permission/" + roleId, function(data) {
                $('#permission-modal-content').html(data);

                // Show footer button after content is loaded
                $('.permission-modal-footer').show();

                // Reinitialize select all checkbox
                $("#select_all").on("change", function() {
                    if ($(this).is(':checked')) {
                        $("#permission-modal-content tbody input[type='checkbox']").prop('checked', true);
                    }
                    else {
                        $("#permission-modal-content tbody input[type='checkbox']").prop('checked', false);
                    }
                });

                // Handle form submission via AJAX (from footer button or form submit)
                function submitPermissionForm() {
                    var form = $('#permission-form');
                    var submitBtn = $('#permission-submit-btn');

                    if (form.length === 0) {
                        alert('Form not found');
                        return;
                    }

                    // Disable button and show loading state
                    submitBtn.prop('disabled', true);
                    var originalText = submitBtn.html();
                    submitBtn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');

                    var formData = form.serialize();

                    $.ajax({
                        url: form.attr('action'),
                        method: 'POST',
                        data: formData,
                        success: function(response) {
                            $('#permissionModal').modal('hide');
                            if(response.success) {
                                alert(response.message || 'Permissions updated successfully');
                            }
                        },
                        error: function(xhr) {
                            var errorMsg = 'Failed to update permissions';
                            if(xhr.responseJSON && xhr.responseJSON.message) {
                                errorMsg = xhr.responseJSON.message;
                            }
                            alert(errorMsg);
                        },
                        complete: function() {
                            // Re-enable button and restore original text
                            submitBtn.prop('disabled', false);
                            submitBtn.html(originalText);
                        }
                    });
                }

                // Handle form submission from form itself
                $('#permission-form').on('submit', function(e) {
                    e.preventDefault();
                    submitPermissionForm();
                });

                // Handle footer button click
                $('#permission-submit-btn').off('click').on('click', function(e) {
                    e.preventDefault();
                    submitPermissionForm();
                });
            }).fail(function() {
                $('#permission-modal-content').html('<div class="alert alert-danger">Failed to load permissions. Please try again.</div>');
                // Hide footer button on error
                $('.permission-modal-footer').hide();
            });
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#role-table').DataTable( {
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
            'pageLength': 10,
            'pagingType': 'simple_numbers',
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f><"d-none"B>>rt',
            buttons: [
                {
                    extend: 'pdf',
                    text: '<i title="export to pdf" class="fa fa-file-pdf-o"></i>',
                    className: 'buttons-pdf',
                    exportOptions: {
                        columns: ':visible:Not(.not-exported)',
                        rows: ':visible',
                        stripHtml: false
                    },
                },
                {
                    extend: 'excel',
                    text: '<i title="export to excel" class="dripicons-document-new"></i>',
                    className: 'buttons-excel',
                    exportOptions: {
                        columns: ':visible:Not(.not-exported)',
                        rows: ':visible',
                    },
                },
                {
                    extend: 'csv',
                    text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
                    className: 'buttons-csv',
                    exportOptions: {
                        columns: ':visible:Not(.not-exported)',
                        rows: ':visible',
                    },
                },
                {
                    extend: 'print',
                    text: '<i title="print" class="fa fa-print"></i>',
                    className: 'buttons-print',
                    exportOptions: {
                        columns: ':visible:Not(.not-exported)',
                        rows: ':visible',
                    },
                },
            ],
            drawCallback: function () {
                var api = this.api();
                updateCustomPagination(api);
            },
            initComplete: function() {
                var api = this.api();
                updateCustomPagination(api);
                
                // Initialize show row checkmarks based on column visibility
                var table = $('#role-table').DataTable();
                var columnMap = {
                    'name': 1,
                    'description': 2,
                    'actions': 3
                };
                
                // Check each column's visibility and update checkmarks
                $.each(columnMap, function(columnName, columnIndex) {
                    var isVisible = table.column(columnIndex).visible();
                    var $option = $('.role-show-row-option[data-column="' + columnName + '"]');
                    if (isVisible) {
                        $option.removeClass('unchecked');
                    } else {
                        $option.addClass('unchecked');
                    }
                });
                
                // Check "Show all" state
                var allVisible = true;
                $.each(columnMap, function(columnName, columnIndex) {
                    if (!table.column(columnIndex).visible()) {
                        allVisible = false;
                        return false;
                    }
                });
                var $allOption = $('.role-show-row-option[data-column="all"]');
                if (allVisible) {
                    $allOption.removeClass('unchecked');
                } else {
                    $allOption.addClass('unchecked');
                }
            }
        } );

        // Custom Pagination Functions
        function updateCustomPagination(api) {
            var pageInfo = api.page.info();
            var currentPage = pageInfo.page + 1; // DataTables is 0-indexed
            var totalPages = pageInfo.pages;
            var pageLength = pageInfo.length;

            // Handle 0 results case
            if (totalPages === 0 || pageInfo.recordsTotal === 0) {
                $('.role-pagination-info').text('No data available');
                $('.role-pagination-prev').prop('disabled', true);
                $('.role-pagination-next').prop('disabled', true);
                $('.role-pagination-middle').find('.role-pagination-page, .role-pagination-ellipsis').remove();
                
                var rowsText = pageLength === -1 ? 'All' : pageLength;
                $('.role-pagination-rows-text').text(rowsText + ' data per row');
                return;
            }

            // Update page info text
            $('.role-pagination-info').text('Page ' + currentPage + ' of ' + totalPages);

            // Update rows per page text
            var rowsText = pageLength === -1 ? 'All' : pageLength;
            $('.role-pagination-rows-text').text(rowsText + ' data per row');

            // Update previous/next buttons
            $('.role-pagination-prev').prop('disabled', currentPage === 1);
            $('.role-pagination-next').prop('disabled', currentPage === totalPages || totalPages === 0);

            // Generate page numbers
            generatePageNumbers(currentPage, totalPages, api);
        }

        function generatePageNumbers(currentPage, totalPages, api) {
            var $middle = $('.role-pagination-middle');
            $middle.find('.role-pagination-page, .role-pagination-ellipsis').remove();

            var prevBtn = $middle.find('.role-pagination-prev');
            var nextBtn = $middle.find('.role-pagination-next');

            if (totalPages === 0) {
                return;
            }

            if (totalPages <= 7) {
                for (var i = 1; i <= totalPages; i++) {
                    var $btn = $('<button>')
                        .addClass('role-pagination-btn role-pagination-page')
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
                    .addClass('role-pagination-btn role-pagination-page')
                    .attr('type', 'button')
                    .attr('data-page', 1)
                    .text('1');
                if (currentPage === 1) $first.addClass('active');
                nextBtn.before($first);

                if (currentPage > 3) {
                    nextBtn.before($('<span>').addClass('role-pagination-ellipsis').text('...'));
                }

                var startPage = Math.max(2, currentPage - 1);
                var endPage = Math.min(totalPages - 1, currentPage + 1);

                for (var i = startPage; i <= endPage; i++) {
                    var $btn = $('<button>')
                        .addClass('role-pagination-btn role-pagination-page')
                        .attr('type', 'button')
                        .attr('data-page', i)
                        .text(i);
                    if (i === currentPage) {
                        $btn.addClass('active');
                    }
                    nextBtn.before($btn);
                }

                if (currentPage < totalPages - 2) {
                    nextBtn.before($('<span>').addClass('role-pagination-ellipsis').text('...'));
                }

                var $last = $('<button>')
                    .addClass('role-pagination-btn role-pagination-page')
                    .attr('type', 'button')
                    .attr('data-page', totalPages)
                    .text(totalPages);
                if (currentPage === totalPages) $last.addClass('active');
                nextBtn.before($last);
            }
        }

        // Pagination button click handlers
        $(document).on('click', '.role-pagination-page', function() {
            var page = parseInt($(this).data('page')) - 1;
            var table = $('#role-table').DataTable();
            table.page(page).draw('page');
        });

        $(document).on('click', '.role-pagination-prev', function() {
            if (!$(this).prop('disabled')) {
                var table = $('#role-table').DataTable();
                table.page('previous').draw('page');
            }
        });

        $(document).on('click', '.role-pagination-next', function() {
            if (!$(this).prop('disabled')) {
                var table = $('#role-table').DataTable();
                table.page('next').draw('page');
            }
        });

        // Rows per page dropdown
        $(document).on('click', '.role-pagination-rows', function(e) {
            e.stopPropagation();
            
            $('.role-pagination-rows-dropdown').remove();
            
            var $dropdown = $('<div>').addClass('role-pagination-rows-dropdown');
            var options = [10, 25, 50, -1];
            var labels = ['10', '25', '50', 'All'];
            
            var table = $('#role-table').DataTable();
            var currentLength = table.page.len();
            
            options.forEach(function(opt, index) {
                var $option = $('<div>')
                    .addClass('role-pagination-rows-option')
                    .text(labels[index])
                    .data('value', opt);
                if (opt === currentLength) {
                    $option.addClass('active');
                }
                $dropdown.append($option);
            });

            var $rows = $(this);
            var offset = $rows.offset();
            var containerOffset = $('.role-pagination-container').offset();
            
            $dropdown.css({
                position: 'absolute',
                top: offset.top - containerOffset.top + $rows.outerHeight() + 4,
                right: containerOffset.left + $('.role-pagination-container').outerWidth() - offset.left - $rows.outerWidth(),
                zIndex: 1000
            });

            $('.role-pagination-container').append($dropdown);

            $dropdown.on('click', '.role-pagination-rows-option', function(e) {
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
    });
</script>
@endpush
