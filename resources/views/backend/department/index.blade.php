@extends('backend.layout.main') @section('content')

<x-error-message key="name" />
<x-success-message key="message" />
<x-error-message key="not_permitted" />

<section style="padding:0; background: white; min-height: 100vh;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">MENU</a>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">DEPARTMENTS</span>
    </div>
    
    <div class="container-fluid">
        <!-- Department Page Header Container -->
        <div class="department-page-header">
            <h1 class="department-page-title" style="text-align: left;">Departments</h1>
            <button class="btn department-add-btn" id="department-add-btn">+ Add Department</button>
        </div>
        
        <!-- Department Navigation Container -->
        <div class="department-nav-container">
            <div class="department-nav-right">
                <!-- Search Input -->
                <div class="department-nav-search">
                    <span class="department-nav-search-icon">
                        <img src="/landlord/images/search_icon.svg" alt="Search">
                    </span>
                    <input type="text" class="department-nav-search-input" placeholder="Search by name or ID">
    </div>
                
                <!-- Export/Print List Dropdown -->
                <div class="department-nav-dropdown department-export-container">
                    <button class="department-nav-dropdown-btn" type="button" id="department-export-btn">
                        <span class="department-nav-dropdown-icon">
                            <img src="/landlord/images/download_icon.svg" alt="Download">
                        </span>
                        <span class="department-nav-dropdown-text">Export/Print List</span>
                        <span class="department-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                            </button>
                    
                    <!-- Export Dropdown Menu -->
                    <div class="department-export-dropdown" id="department-export-dropdown">
                        <div class="department-export-option" data-export="pdf">
                            <span class="department-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="department-export-text">Export as .PDF</span>
                        </div>
                        <div class="department-export-option" data-export="xlsx">
                            <span class="department-export-icon">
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
                            <span class="department-export-text">Export as .XLSX</span>
                        </div>
                        <div class="department-export-option" data-export="csv">
                            <span class="department-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                    <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                </svg>
                            </span>
                            <span class="department-export-text">Export as .CSV</span>
                        </div>
                        <div class="department-export-option" data-export="print">
                            <span class="department-export-icon">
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
                            <span class="department-export-text">Print Department List</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Department Cards Container -->
    <div class="department-cards-container">
        @foreach($lims_department_all as $key=>$department)
        @php
            $employee_count = \App\Models\Employee::where('department_id', $department->id)->count();
        @endphp
        <div class="department-card" data-id="{{$department->id}}">
            <div class="department-card-left" style="display: flex; flex-direction: column; justify-content: center; align-items: flex-start; gap: 4px; flex: 1 0 0;">
                <div class="department-name" style="display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; overflow: hidden; color: #030712; text-overflow: ellipsis; font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.36px;">
                    {{ $department->name }}
                </div>
                <div class="employee-count" style="display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; align-self: stretch; overflow: hidden; color: #707070; text-overflow: ellipsis; font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.14px;">
                    {{ $employee_count }} employees
                </div>
            </div>
            <div class="department-card-right" style="position: relative;">
                <div class="department-action-menu-container" style="position: relative;">
                    <button type="button" class="department-action-menu-btn" data-department-id="{{$department->id}}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <circle cx="4" cy="10" r="1.5" fill="currentColor"/>
                            <circle cx="10" cy="10" r="1.5" fill="currentColor"/>
                            <circle cx="16" cy="10" r="1.5" fill="currentColor"/>
                        </svg>
                    </button>
                    <div class="department-action-menu-dropdown">
                        <div class="department-action-menu-option department-action-edit" data-department-id="{{$department->id}}" data-department-name="{{$department->name}}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M14.0057 8.0025V10.6703C14.0057 12.512 12.5127 14.005 10.671 14.005H5.33545C3.49374 14.005 2.00073 12.512 2.00073 10.6703V5.33472C2.00073 3.49301 3.49374 2 5.33545 2H8.00323" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M11.5911 2.41368C11.8565 2.14849 12.2164 1.99967 12.5916 2C12.9668 2.00034 13.3264 2.1498 13.5913 2.41547V2.41547C13.8567 2.68077 14.0057 3.04064 14.0057 3.41588C14.0057 3.79111 13.8565 4.15095 13.5911 4.41618C13.5907 4.41575 10.8059 7.20042 9.84285 8.16338C9.63305 8.37317 9.35904 8.50667 9.06453 8.54261L8.07892 8.66433C7.87451 8.68958 7.67 8.61815 7.52575 8.47114C7.38149 8.32412 7.31396 8.1183 7.34307 7.9144L7.48889 6.89331C7.5286 6.60885 7.65992 6.34507 7.86294 6.14191C8.5369 5.46766 10.1839 3.82062 11.5911 2.41368Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Edit Department</span>
                        </div>
                        <div class="department-action-menu-option department-action-delete" data-department-id="{{$department->id}}" data-department-name="{{$department->name}}" data-employee-count="{{$employee_count}}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M2 4H14" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.5 4V2.5C6.5 2.22386 6.72386 2 7 2H9C9.27614 2 9.5 2.22386 9.5 2.5V4" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12.5 4V13.5C12.5 13.7761 12.2761 14 12 14H4C3.72386 14 3.5 13.7761 3.5 13.5V4" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.5 7.5V11.5" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M9.5 7.5V11.5" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Delete Department</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
                @endforeach
    </div>
</section>

<!-- Create Modal -->
<div id="createModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="exampleModalLabel" class="modal-title">{{__('db.Add Department')}}</h5>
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
                {!! Form::open(['route' => 'departments.store', 'method' => 'post']) !!}
                
                <!-- Form Fields Section -->
                <div class="department-form-fields-section">
                    <div class="edit-modal-form-row">
                        <div class="col-md-12 form-group">
                            <label class="department-name-label">{{__('db.name')}} *</label>
                            <input type="text" name="name" required class="form-control department-name-input" placeholder="Enter department name, e.g: Cashier">
                        </div>
                    </div>
            </div>
                
                <!-- Submit Button Section -->
                <div class="department-submit-btn-container">
                    <button type="submit" class="department-submit-btn">{{__('Add New Department')}}</button>
        </div>
        {{ Form::close() }}
            </div>
      </div>
    </div>
</div>
<!-- Edit Modal -->
<div id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
  <div role="document" class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="exampleModalLabel" class="modal-title">{{__('db.Update Department')}}</h5>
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
                {{ Form::open(['route' => ['departments.update', 1], 'method' => 'PUT'] ) }}
            <input type="hidden" name="department_id">
                
                <!-- Form Fields Section -->
                <div class="department-form-fields-section">
                    <div class="edit-modal-form-row">
                        <div class="col-md-12 form-group">
                            <label class="department-name-label">{{__('db.name')}} *</label>
                            <input type="text" name="name" required class="form-control department-name-input" placeholder="Enter department name, e.g: Cashier">
                        </div>
              </div>
            </div>
                
                <!-- Submit Button Section -->
                <div class="department-submit-btn-container">
                    <button type="submit" class="department-submit-btn">{{__('Save Changes')}}</button>
            </div>
      {{ Form::close() }}
    </div>
  </div>
</div>
</div>

<!-- Delete Department Confirmation Modal -->
<div id="deleteDepartmentModal" tabindex="-1" role="dialog" aria-labelledby="deleteDepartmentModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content delete-department-modal-content">
            <!-- Header -->
            <div class="delete-department-modal-header">
                <button type="button" class="delete-department-modal-close" data-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <!-- Bottom Content -->
            <div class="delete-department-modal-body">
                <!-- Delete Icon -->
                <div class="delete-department-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80" fill="none">
                        <path d="M47.5 4.42578C49.6415 4.42578 51.6957 5.27576 53.21 6.79004C54.7242 8.30431 55.5742 10.3585 55.5742 12.5V14.4258L67.5 14.4258C68.3154 14.4258 69.0972 14.7496 69.6738 15.3262C70.2504 15.9028 70.5742 16.6846 70.5742 17.5C70.5742 18.3154 70.2504 19.0972 69.6738 19.6738C69.0972 20.2504 68.3154 20.5742 67.5 20.5742H65.5742V65C65.5742 66.4785 64.9868 67.896 63.9414 68.9414C62.896 69.9868 61.4785 70.5742 60 70.5742H20C18.5215 70.5742 17.104 69.9868 16.0586 68.9414C15.0132 67.896 14.4258 66.4785 14.4258 65L14.4258 20.5742H12.5C11.6846 20.5742 10.9028 20.2504 10.3262 19.6738C9.74958 19.0972 9.42578 18.3154 9.42578 17.5L9.42969 17.3477C9.46737 16.5877 9.78559 15.8668 10.3262 15.3262C10.9028 14.7496 11.6846 14.4258 12.5 14.4258H24.4258V12.5C24.4258 10.3585 25.2758 8.30432 26.79 6.79004C28.3043 5.27576 30.3585 4.42578 32.5 4.42578L47.5 4.42578ZM32.5 30.5742C31.9893 30.5742 31.4998 30.7776 31.1387 31.1387C30.7776 31.4998 30.5742 31.9893 30.5742 32.5L30.5742 52.5C30.5742 53.0107 30.7776 53.5002 31.1387 53.8613C31.4998 54.2224 31.9893 54.4258 32.5 54.4258C33.0107 54.4258 33.5002 54.2224 33.8613 53.8613C34.2224 53.5002 34.4258 53.0107 34.4258 52.5V32.5C34.4258 31.9893 34.2224 31.4998 33.8613 31.1387C33.5002 30.7776 33.0107 30.5742 32.5 30.5742ZM47.5 30.5742C46.9893 30.5742 46.4998 30.7776 46.1387 31.1387C45.7776 31.4998 45.5742 31.9893 45.5742 32.5V52.5C45.5742 53.0107 45.7776 53.5002 46.1387 53.8613C46.4998 54.2224 46.9893 54.4258 47.5 54.4258C48.0107 54.4258 48.5002 54.2224 48.8613 53.8613C49.2224 53.5002 49.4258 53.0107 49.4258 52.5V32.5C49.4258 31.9893 49.2224 31.4998 48.8613 31.1387C48.5002 30.7776 48.0107 30.5742 47.5 30.5742ZM32.5 10.5742C31.9893 10.5742 31.4998 10.7776 31.1387 11.1387C30.7776 11.4998 30.5742 11.9893 30.5742 12.5V14.4258H49.4258V12.5C49.4258 11.9893 49.2224 11.4998 48.8613 11.1387C48.5002 10.7776 48.0107 10.5742 47.5 10.5742L32.5 10.5742Z" fill="#D54033" stroke="white" stroke-width="1.14914"/>
                    </svg>
                </div>
                
                <!-- Title -->
                <h3 class="delete-department-title">Delete Department</h3>
                
                <!-- Description -->
                <p class="delete-department-description">This action is irreversible.<br>Are you sure you want to delete this department?</p>
                
                <!-- Department Info Container -->
                <div class="delete-department-info-container">
                    <!-- Department Name Row -->
                    <div class="delete-department-info-row">
                        <span class="delete-department-info-label">Department Name</span>
                        <span class="delete-department-info-value-text" id="delete-department-name"></span>
</div>

                    <!-- Employee Count Row -->
                    <div class="delete-department-info-row">
                        <span class="delete-department-info-label">Number of Employees</span>
                        <span class="delete-department-info-value-text" id="delete-department-employee-count"></span>
                    </div>
                </div>
                
                <!-- Buttons Container -->
                <div class="delete-department-buttons">
                    <button type="button" class="delete-department-cancel-btn" data-dismiss="modal">Cancel</button>
                    <button type="button" class="delete-department-delete-btn" id="delete-department-confirm-btn">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Add Department Drawer -->
<div class="mobile-bottom-sheet" id="department-modal-mobile">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title">{{__('db.Add Department')}}</h3>
            <button type="button" class="mobile-bottom-sheet-close" aria-label="Close">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6L18 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-bottom-sheet-body">
            {!! Form::open(['route' => 'departments.store', 'method' => 'post']) !!}
                <div class="department-form-section">
                    <div class="department-form-group">
                        <label class="department-name-label">{{__('db.name')}} *</label>
                        <input type="text" name="name" required class="form-control department-name-input" placeholder="Enter department name, e.g: Cashier">
                    </div>
                </div>
        </div>
        <div class="mobile-bottom-sheet-footer">
            <button type="button" class="mobile-bottom-sheet-btn-secondary" id="btn-department-cancel-mobile">Cancel</button>
            <button type="submit" class="mobile-bottom-sheet-btn-primary" style="flex:3;" id="btn-department-submit-mobile">{{__('Add New Department')}}</button>
            {{ Form::close() }}
        </div>
    </div>
</div>

<!-- Mobile Edit Department Drawer -->
<div class="mobile-bottom-sheet" id="edit-department-modal-mobile">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title">{{__('db.Update Department')}}</h3>
            <button type="button" class="mobile-bottom-sheet-close" aria-label="Close">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6L18 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-bottom-sheet-body">
            {!! Form::open(['route' => ['departments.update', 1], 'method' => 'PUT']) !!}
            <input type="hidden" name="department_id">
                <div class="department-form-section">
                    <div class="department-form-group">
                        <label class="department-name-label">{{__('db.name')}} *</label>
                        <input type="text" name="name" required class="form-control department-name-input" placeholder="Enter department name, e.g: Cashier">
                    </div>
                </div>
        </div>
        <div class="mobile-bottom-sheet-footer">
            <button type="button" class="mobile-bottom-sheet-btn-secondary" id="btn-edit-department-cancel-mobile">Cancel</button>
            <button type="submit" class="mobile-bottom-sheet-btn-primary" id="btn-edit-department-submit-mobile">{{__('Save Changes')}}</button>
            {{ Form::close() }}
        </div>
    </div>
</div>

<!-- Mobile Delete Department Drawer -->
<div class="mobile-bottom-sheet" id="delete-department-modal-mobile">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title">Delete Department</h3>
            <button type="button" class="mobile-bottom-sheet-close" aria-label="Close">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6L18 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-bottom-sheet-body">
            <!-- Delete Icon -->
            <div class="delete-department-icon" style="margin: auto;">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80" fill="none">
                    <path d="M47.5 4.42578C49.6415 4.42578 51.6957 5.27576 53.21 6.79004C54.7242 8.30431 55.5742 10.3585 55.5742 12.5V14.4258L67.5 14.4258C68.3154 14.4258 69.0972 14.7496 69.6738 15.3262C70.2504 15.9028 70.5742 16.6846 70.5742 17.5C70.5742 18.3154 70.2504 19.0972 69.6738 19.6738C69.0972 20.2504 68.3154 20.5742 67.5 20.5742H65.5742V65C65.5742 66.4785 64.9868 67.896 63.9414 68.9414C62.896 69.9868 61.4785 70.5742 60 70.5742H20C18.5215 70.5742 17.104 69.9868 16.0586 68.9414C15.0132 67.896 14.4258 66.4785 14.4258 65L14.4258 20.5742H12.5C11.6846 20.5742 10.9028 20.2504 10.3262 19.6738C9.74958 19.0972 9.42578 18.3154 9.42578 17.5L9.42969 17.3477C9.46737 16.5877 9.78559 15.8668 10.3262 15.3262C10.9028 14.7496 11.6846 14.4258 12.5 14.4258H24.4258V12.5C24.4258 10.3585 25.2758 8.30432 26.79 6.79004C28.3043 5.27576 30.3585 4.42578 32.5 4.42578L47.5 4.42578ZM32.5 30.5742C31.9893 30.5742 31.4998 30.7776 31.1387 31.1387C30.7776 31.4998 30.5742 31.9893 30.5742 32.5L30.5742 52.5C30.5742 53.0107 30.7776 53.5002 31.1387 53.8613C31.4998 54.2224 31.9893 54.4258 32.5 54.4258C33.0107 54.4258 33.5002 54.2224 33.8613 53.8613C34.2224 53.5002 34.4258 53.0107 34.4258 52.5V32.5C34.4258 31.9893 34.2224 31.4998 33.8613 31.1387C33.5002 30.7776 33.0107 30.5742 32.5 30.5742ZM47.5 30.5742C46.9893 30.5742 46.4998 30.7776 46.1387 31.1387C45.7776 31.4998 45.5742 31.9893 45.5742 32.5V52.5C45.5742 53.0107 45.7776 53.5002 46.1387 53.8613C46.4998 54.2224 46.9893 54.4258 47.5 54.4258C48.0107 54.4258 48.5002 54.2224 48.8613 53.8613C49.2224 53.5002 49.4258 53.0107 49.4258 52.5V32.5C49.4258 31.9893 49.2224 31.4998 48.8613 31.1387C48.5002 30.7776 48.0107 30.5742 47.5 30.5742ZM32.5 10.5742C31.9893 10.5742 31.4998 10.7776 31.1387 11.1387C30.7776 11.4998 30.5742 11.9893 30.5742 12.5V14.4258H49.4258V12.5C49.4258 11.9893 49.2224 11.4998 48.8613 11.1387C48.5002 10.7776 48.0107 10.5742 47.5 10.5742L32.5 10.5742Z" fill="#D54033" stroke="white" stroke-width="1.14914"/>
                </svg>
            </div>

            <!-- Title -->
            <h3 class="delete-department-title">Delete Department</h3>

            <!-- Description -->
            <p class="delete-department-description">This action is irreversible.<br>Are you sure you want to delete this department?</p>

            <!-- Department Info Container -->
            <div class="delete-department-info-container">
                <!-- Department Name Row -->
                <div class="delete-department-info-row">
                    <span class="delete-department-info-label">Department Name</span>
                    <span class="delete-department-info-value-text" id="delete-department-name-mobile"></span>
                </div>

                <!-- Employee Count Row -->
                <div class="delete-department-info-row">
                    <span class="delete-department-info-label">Number of Employees</span>
                    <span class="delete-department-info-value-text" id="delete-department-employee-count-mobile"></span>
                </div>
            </div>
        </div>
        <div class="mobile-bottom-sheet-footer">
            <button type="button" class="mobile-bottom-sheet-btn-secondary" id="delete-department-cancel-mobile">Cancel</button>
            <button type="button" class="mobile-bottom-sheet-btn-primary" style="flex:3;" id="delete-department-confirm-mobile">Delete</button>
        </div>
    </div>
</div>

@push('css')
<style>
    /* Page Background */
    section {
        background: white !important;
        min-height: 100vh;
    }
    
    .container-fluid {
        background: white;
        padding: 0;
        overflow-x: hidden;
    }

    /* Mobile Container Adjustments */
    @media (max-width: 768px) {
        .container-fluid {
            padding: 0 8px;
        }
    }
    
    /* Department Page Header Container */
    .department-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
        /* margin-bottom: 20px; */
    }

    /* Mobile Page Header */
    @media (max-width: 768px) {
        .department-page-header {
            flex-direction: column;
            gap: 16px;
            padding: 16px;
            text-align: center;
        }

        .department-page-title {
            font-size: 24px;
        }

        .department-add-btn {
            width: 100%;
            max-width: 300px;
            align-self: center;
        }
    }

    /* Department Page Title */
    .department-page-title {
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

    /* Department Add Button */
    .department-add-btn {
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

    .department-add-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
    }

    .department-add-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    .department-add-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Department Navigation Container */
    .department-nav-container {
        display: flex;
        padding: 0 20px 16px 20px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
    }

    /* Department Navigation Right Side */
    .department-nav-right {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-left: auto;
    }

    /* Mobile Navigation Layout */
    @media (max-width: 768px) {
        .department-nav-container {
            flex-direction: column;
            gap: 16px;
            padding: 0 16px 16px 16px;
        }

        .department-nav-right {
            width: 100%;
            flex-direction: column;
            gap: 12px;
            margin-left: 0;
        }

        /* Stack search and export in separate rows on mobile */
        .department-nav-search {
            width: 100%;
            margin-bottom: 0;
        }

        .department-nav-search-input {
            width: 100%;
        }

        .department-export-container {
            width: 100%;
        }

        .department-nav-dropdown-btn {
            width: 100%;
            justify-content: center;
        }
    }

    /* Department Navigation Dropdown Container */
    .department-nav-dropdown {
        position: relative;
    }

    /* Department Navigation Dropdown Button */
    .department-nav-dropdown-btn {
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

    .department-nav-dropdown-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .department-nav-dropdown-btn:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Dropdown Icon */
    .department-nav-dropdown-icon {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .department-nav-dropdown-icon img {
        width: 20px;
        height: 20px;
    }

    /* Dropdown Text */
    .department-nav-dropdown-text {
        white-space: nowrap;
    }

    /* Dropdown Arrow */
    .department-nav-dropdown-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .department-nav-dropdown-arrow svg {
        width: 20px;
        height: 20px;
    }

    /* Department Navigation Search Container */
    .department-nav-search {
        display: flex;
        /* width: 200px; */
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
    .department-nav-search-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        aspect-ratio: 1/1;
    }

    .department-nav-search-icon img {
        width: 16px;
        height: 16px;
    }

    /* Search Input */
    .department-nav-search-input {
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

    .department-nav-search-input::placeholder {
        color: var(--Greyscale-300, #99A1AF);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .department-nav-search-input:focus {
        outline: none;
    }

    .department-nav-search:focus-within {
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Export Container */
    .department-export-container {
        position: relative;
    }

    /* Export Dropdown */
    .department-export-dropdown {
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

    .department-export-dropdown.show {
        display: flex;
    }

    /* Export Option */
    .department-export-option {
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

    .department-export-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Export Icon */
    .department-export-icon {
        display: flex;
        width: 16px;
        height: 16px;
        padding: 2px 2.667px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .department-export-icon svg {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
    }

    /* Specific icon sizes */
    .department-export-option[data-export="pdf"] .department-export-icon svg {
        width: 12px;
        height: 13px;
    }

    .department-export-option[data-export="xlsx"] .department-export-icon svg {
        width: 16.007px;
        height: 16.007px;
    }

    .department-export-option[data-export="csv"] .department-export-icon svg {
        width: 13px;
        height: 10px;
    }

    .department-export-option[data-export="print"] .department-export-icon svg {
        width: 12.158px;
        height: 12.159px;
    }

    /* Export Text */
    .department-export-text {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    /* Department Cards Container */
    .department-cards-container {
        display: flex;
        flex-wrap: wrap;
        gap: 24px;
        padding: 24px;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        background: white;
        min-height: 300px;
    }

    /* Department Card */
    .department-card {
        height: fit-content;
        flex: 0 0 auto; /* Fit content width */
        width: auto;
        min-width: 280px;
        max-width: 100%;
        box-sizing: border-box;
        /* Ensure consistent dimensions regardless of visibility */
        visibility: visible;
        opacity: 1;
        transform: scale(1);
        transition: opacity 0.3s ease, transform 0.3s ease;
    }

    /* Hidden state for filtered cards */
    .department-card.hidden-by-search {
        opacity: 0;
        transform: scale(0.95);
        pointer-events: none;
        position: absolute;
        visibility: hidden;
        width: 0;
        height: 0;
        margin: 0;
        padding: 0;
        border: none;
        overflow: hidden;
    }

    /* Mobile Card Layout */
    @media (max-width: 768px) {
        .department-cards-container {
            flex-direction: column;
            gap: 0px;
            padding: 0px;
            min-height: auto;
            position: relative;
            margin-left: -15px;
            margin-right: -15px;
            width: calc(100% + 30px);
            max-width: none;
        }

        .department-card {
            flex: 0 0 100%;
            width: 100%;
            min-width: 0;
            min-height: 80px;
            border-top: none;
            border-bottom: 1px solid #e5e7eb;
            border-left: none;
            border-right: none;
            border-radius: 0;
            margin-bottom: 0;
        }

        .department-card:first-child {
            border-top: 1px solid #e5e7eb;
        }

        .department-card.hidden-by-search {
            /* On mobile, completely hide filtered cards to prevent layout shifts */
            display: none !important;
            position: absolute;
            visibility: hidden;
            width: 0 !important;
            height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            overflow: hidden !important;
        }

        .container-fluid {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
    }

    @media (max-width: 480px) {
        .department-cards-container {
            gap: 12px;
            padding: 12px;
        }

        .department-card {
            width: 100%;
        }
    }

    /* Department Card Styling */
    .department-card {
        display: flex;
        padding: 16px;
        align-items: center;
        gap: 8px;
        border-radius: 8px;
        border: 1px solid #E5E7EB;
        background: #FFF;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }

    .department-card:hover {
        border-color: #D1D5DB;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .department-card.active-menu {
        z-index: 50;
        position: relative;
    }

    .department-card-left {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 4px;
        flex: 1 0 0;
        min-width: 0;
    }

    .department-card-right {
        position: relative;
        flex-shrink: 0;
    }

    /* Responsive text handling */
    @media (max-width: 768px) {
        .department-name {
            font-size: 16px;
            line-height: 120%;
        }

        .employee-count {
            font-size: 12px;
        }
    }

    @media (max-width: 480px) {
        .department-card {
            padding: 12px;
            gap: 12px;
        }

        .department-name {
            font-size: 14px;
            -webkit-line-clamp: 1;
        }

        .employee-count {
            font-size: 11px;
            -webkit-line-clamp: 1;
        }
    }

    /* Department Action Menu Container */
    .department-action-menu-container {
        position: relative;
        display: inline-block;
        z-index: 1;
    }

    /* Department Action Menu Button (Three Dots) */
    .department-action-menu-btn {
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

    .department-action-menu-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .department-action-menu-btn svg {
        width: 20px;
        height: 20px;
    }

    /* Department Action Menu Dropdown */
    .department-action-menu-dropdown {
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        margin-top: 8px;
        width: 202px;
        padding: 8px;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        z-index: 100;
    }

    .department-action-menu-dropdown.show {
        display: flex;
    }

    /* Department Action Menu Option */
    .department-action-menu-option {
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

    .department-action-menu-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .department-action-menu-option svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .department-action-menu-option span {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 400;
        line-height: 20px;
    }

    .department-action-delete span {
        color: var(--Alert-Error-100, #D54033);
    }

    /* Department Modal Backdrop Blur */
    .modal-backdrop.department-modal-backdrop {
        background: var(--Overlay, rgba(10, 10, 10, 0.40));
        backdrop-filter: blur(8px);
    }

    /* Center Department Modal Horizontally and Vertically */
    #createModal.show,
    #editModal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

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

    #createModal .modal-content,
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

    /* Department Modal Header */
    #createModal .modal-header,
    #editModal .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    /* Department Modal Title */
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

    /* Department Modal Close Button */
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

    /* Department Form Fields Section */
    .department-form-fields-section {
        padding: 24px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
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
        height: 75px;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        flex: 1 1 0;
        min-width: 0;
        width: 100%;
        margin-bottom: 0;
    }

    /* Department Name Label */
    .department-name-label {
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

    /* Department Name Input */
    .department-name-input {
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

    .department-name-input::placeholder {
        color: var(--Greyscale-400, #6A7282);
    }

    .department-name-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Department Submit Button Container */
    .department-submit-btn-container {
        display: flex;
        padding: 24px;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
        margin: 0;
    }

    /* Department Submit Button */
    .department-submit-btn {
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

    .department-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    .department-submit-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    .department-submit-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Delete Department Modal */
    #deleteDepartmentModal .modal-dialog {
        max-width: 620px;
        margin: auto;
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }

    #deleteDepartmentModal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    #deleteDepartmentModal.show .modal-dialog {
        transform: none;
    }

    .delete-department-modal-content {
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
    .delete-department-modal-header {
        display: flex;
        padding: 24px;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        align-self: stretch;
    }

    .delete-department-modal-close {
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

    .delete-department-modal-close:hover {
        opacity: 0.7;
    }

    .delete-department-modal-close svg {
        width: 20px;
        height: 20px;
    }

    /* Delete Modal Body */
    .delete-department-modal-body {
        display: flex;
        padding: 24px 32px 40px 32px;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 24px;
        align-self: stretch;
        text-align: center;
    }

    /* Delete Icon */
    .delete-department-icon {
        width: 80px;
        height: 80px;
        aspect-ratio: 1/1;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 8px;
    }

    .delete-department-icon svg {
        width: 80px;
        height: 80px;
    }

    /* Delete Title */
    .delete-department-title {
        max-width: 100%;
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 24px;
        font-style: normal;
        font-weight: 600;
        line-height: 120%;
        letter-spacing: -0.48px;
        margin: 0 0 12px 0;
        padding: 0 16px;
        box-sizing: border-box;
    }

    /* Delete Description */
    .delete-department-description {
        max-width: 100%;
        color: var(--Greyscale-600, #364153);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: -0.16px;
        margin: 0 0 16px 0;
        padding: 0 16px;
        box-sizing: border-box;
    }

    /* Department Info Container */
    .delete-department-info-container {
        display: flex;
        padding: 20px 0;
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        margin-top: 8px;
    }

    /* Department Info Row */
    .delete-department-info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
    }

    /* Department Info Label */
    .delete-department-info-label {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.16px;
    }

    /* Department Info Value Text */
    .delete-department-info-value-text {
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
    .delete-department-buttons {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    /* Cancel Button */
    .delete-department-cancel-btn {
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

    .delete-department-cancel-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .delete-department-cancel-btn:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Delete Button */
    .delete-department-delete-btn {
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

    .delete-department-delete-btn:hover {
        background: #c0392b;
        box-shadow: 0 0 0 1px #c0392b, 0 0 0 2px #a93226, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    .delete-department-delete-btn:active {
        background: #a93226;
        box-shadow: 0 0 0 1px #922b21, 0 0 0 2px #7d2419, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    .delete-department-delete-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #D54033, 0 0 0 2px #B22E23, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(213, 64, 51, 0.2);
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
        min-height: 400px;
        max-height: 85vh;
        overflow: hidden;
        transform: translateY(100%);
        transition: transform 0.3s ease;
        display: flex;
        flex-direction: column;
        box-sizing: border-box;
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
        overflow-x: hidden;
        padding: 20px;
        min-height: 0;
        word-wrap: break-word;
        word-break: break-word;
        hyphens: auto;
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

    /* Mobile Form Styles */
    .department-form-section {
        margin-bottom: 24px;
        padding: 0 4px;
    }

    .department-form-group {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        margin-bottom: 20px;
    }

    .department-form-group:last-child {
        margin-bottom: 0;
    }

    /* Mobile form inputs */
    .department-form-group .department-name-input {
        width: 100%;
        box-sizing: border-box;
    }

    /* Mobile responsive adjustments */
    @media (max-width: 480px) {
        .mobile-bottom-sheet-content {
            min-height: 350px;
            max-height: 80vh;
        }

        .mobile-bottom-sheet-body {
            padding: 16px;
        }

        .delete-department-modal-body {
            padding: 20px 24px 32px 24px;
            gap: 20px;
        }

        .delete-department-title {
            font-size: 22px;
            line-height: 120%;
            letter-spacing: -0.44px;
            margin-bottom: 8px;
        }

        .delete-department-description {
            font-size: 15px;
            line-height: 150%;
            margin-bottom: 12px;
        }
    }
</style>
@endpush

@endsection

@push('scripts')
<script type="text/javascript">
    $("ul#hrm").siblings('a').attr('aria-expanded','true');
    $("ul#hrm").addClass("show");
    $("ul#hrm #dept-menu").addClass("active");

    var department_id = [];
    var user_verified = <?php echo json_encode(env('USER_VERIFIED')) ?>;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

$(document).ready(function() {
    // Handle Add Department button click - show appropriate modal based on screen size
    $('#department-add-btn').on('click', function(e) {
        e.preventDefault();
        var isMobile = $(window).width() <= 768;

        if (isMobile) {
            // Mobile: Show bottom sheet drawer
            $('#department-modal-mobile').addClass('show');
            $('body').addClass('mobile-drawer-open');
        } else {
            // Desktop: Show Bootstrap modal
            $('#createModal').modal('show');
        }
    });

    // Mobile drawer close handlers
    $('#department-modal-mobile .mobile-bottom-sheet-close, #btn-department-cancel-mobile').on('click', function() {
        $('#department-modal-mobile').removeClass('show');
        $('body').removeClass('mobile-drawer-open');
        // Reset form
        $('#department-modal-mobile form')[0].reset();
    });

    // Close drawer when clicking overlay
    $('#department-modal-mobile .mobile-bottom-sheet-overlay').on('click', function() {
        $('#department-modal-mobile').removeClass('show');
        $('body').removeClass('mobile-drawer-open');
        // Reset form
        $('#department-modal-mobile form')[0].reset();
    });

    // Mobile drawer form submission
    $('#department-modal-mobile form').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);

        $.ajax({
            url: '{{ route("departments.store") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                // Close drawer
                $('#department-modal-mobile').removeClass('show');
                $('body').removeClass('mobile-drawer-open');
                // Reset form
                $('#department-modal-mobile form')[0].reset();
                // Refresh page to show new department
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
                    alert('An error occurred while saving the department.');
                }

                // Reset button on error
                var $submitBtn = $('#btn-department-submit-mobile');
                $submitBtn.prop('disabled', false)
                          .css('opacity', '1')
                          .css('cursor', 'pointer')
                          .html('{{__('Add New Department')}}');
            }
        });
    });

    // Edit Department Mobile Drawer Close Handlers
    $('#edit-department-modal-mobile .mobile-bottom-sheet-close, #btn-edit-department-cancel-mobile').on('click', function() {
        $('#edit-department-modal-mobile').removeClass('show');
        $('body').removeClass('mobile-drawer-open');
    });

    // Close edit drawer when clicking overlay
    $('#edit-department-modal-mobile .mobile-bottom-sheet-overlay').on('click', function() {
        $('#edit-department-modal-mobile').removeClass('show');
        $('body').removeClass('mobile-drawer-open');
    });

    // Edit Department Mobile Form Submission
    $('#edit-department-modal-mobile form').on('submit', function(e) {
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
                $('#edit-department-modal-mobile').removeClass('show');
                $('body').removeClass('mobile-drawer-open');
                // Refresh page to show updated department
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
                    alert('An error occurred while updating the department.');
                }

                // Reset button on error
                var $submitBtn = $('#btn-edit-department-submit-mobile');
                $submitBtn.prop('disabled', false)
                          .css('opacity', '1')
                          .css('cursor', 'pointer')
                          .html('{{__('Save Changes')}}');
            }
        });
    });

    // Delete Department Mobile Drawer Close Handlers
    $('#delete-department-modal-mobile .mobile-bottom-sheet-close, #delete-department-cancel-mobile').on('click', function() {
        $('#delete-department-modal-mobile').removeClass('show');
        $('body').removeClass('mobile-drawer-open');
    });

    // Close delete drawer when clicking overlay
    $('#delete-department-modal-mobile .mobile-bottom-sheet-overlay').on('click', function() {
        $('#delete-department-modal-mobile').removeClass('show');
        $('body').removeClass('mobile-drawer-open');
    });

    // Delete Department Confirmation on Mobile
    $('#delete-department-confirm-mobile').on('click', function() {
        var departmentId = $(this).data('department-id');
        if (departmentId) {
            // Close drawer
            $('#delete-department-modal-mobile').removeClass('show');
            $('body').removeClass('mobile-drawer-open');

            // Create and submit form for DELETE request
            var form = $('<form>', {
                'method': 'POST',
                'action': 'departments/' + departmentId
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

    // Add blur backdrop class when create modal is shown
    $('#createModal').on('shown.bs.modal', function() {
        $('.modal-backdrop').addClass('department-modal-backdrop');
    });

    // Remove blur backdrop class when create modal closes
    $('#createModal').on('hidden.bs.modal', function() {
        $('.modal-backdrop').removeClass('department-modal-backdrop');
    });

    // Edit Modal backdrop blur
    $('#editModal').on('shown.bs.modal', function() {
        $('.modal-backdrop').addClass('department-modal-backdrop');
    });

    $('#editModal').on('hidden.bs.modal', function() {
        $('.modal-backdrop').removeClass('department-modal-backdrop');
    });

    // Action Menu Dropdown Toggle
    $(document).on('click', '.department-action-menu-btn', function(e) {
        e.stopPropagation();
        var $btn = $(this);
        var $menu = $btn.siblings('.department-action-menu-dropdown');
        var $card = $btn.closest('.department-card');

        // Close all other menus
        $('.department-action-menu-dropdown').not($menu).removeClass('show');
        $('.department-card').not($card).removeClass('active-menu');

        // Toggle current menu
        $menu.toggleClass('show');
        
        if ($menu.hasClass('show')) {
            $card.addClass('active-menu');
        } else {
            $card.removeClass('active-menu');
        }
    });
    
    // Close action menu when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.department-action-menu-container').length) {
            $('.department-action-menu-dropdown').removeClass('show');
            $('.department-card').removeClass('active-menu');
        }
    });
    

    
    // Edit Department Action
    $(document).on('click', '.department-action-edit', function(e) {
        e.stopPropagation();
        var departmentId = $(this).data('department-id');
        var departmentName = $(this).data('department-name');

        // Close menu
        $(this).closest('.department-action-menu-dropdown').removeClass('show');
        $('.department-card').removeClass('active-menu');

        // Check if mobile view
        if ($(window).width() <= 768) {
            // Mobile: Show bottom sheet drawer
            // Populate mobile edit drawer
            $("#edit-department-modal-mobile input[name='department_id']").val(departmentId);
            $("#edit-department-modal-mobile input[name='name']").val(departmentName);

            // Update form action with correct department ID
            var form = $('#edit-department-modal-mobile form');
            var currentAction = form.attr('action');
            // Replace the ID in the route (handles both /departments/1 and /departments/123)
            var newAction = currentAction.replace(/\/departments\/\d+/, '/departments/' + departmentId);
            form.attr('action', newAction);

            $('#edit-department-modal-mobile').addClass('show');
            $('body').addClass('mobile-drawer-open');
        } else {
            // Desktop: Show Bootstrap modal
            // Populate edit modal
            $("#editModal input[name='department_id']").val(departmentId);
            $("#editModal input[name='name']").val(departmentName);

            // Update form action with correct department ID
            var form = $('#editModal form');
            var currentAction = form.attr('action');
            // Replace the ID in the route (handles both /departments/1 and /departments/123)
            var newAction = currentAction.replace(/\/departments\/\d+/, '/departments/' + departmentId);
            form.attr('action', newAction);

            $('#editModal').modal('show');
        }
    });
    
    // Delete Department Action
    $(document).on('click', '.department-action-delete', function(e) {
        e.stopPropagation();
        var departmentId = $(this).data('department-id');
        var departmentName = $(this).data('department-name');
        var employeeCount = $(this).data('employee-count') || 0;

        // Close menu
        $(this).closest('.department-action-menu-dropdown').removeClass('show');
        $('.department-card').removeClass('active-menu');

        // Check if mobile view
        if ($(window).width() <= 768) {
            // Mobile: Show bottom sheet drawer
            // Populate mobile delete drawer
            $('#delete-department-name-mobile').text(departmentName || '');
            $('#delete-department-employee-count-mobile').text(employeeCount + ' employee' + (employeeCount !== 1 ? 's' : ''));

            // Store delete URL and department ID for confirmation
            $('#delete-department-confirm-mobile').data('department-id', departmentId);

            $('#delete-department-modal-mobile').addClass('show');
            $('body').addClass('mobile-drawer-open');
        } else {
            // Desktop: Show Bootstrap modal
            // Populate delete modal
            $('#delete-department-name').text(departmentName || '');
            $('#delete-department-employee-count').text(employeeCount + ' employee' + (employeeCount !== 1 ? 's' : ''));

            // Store delete URL and department ID for confirmation
            $('#delete-department-confirm-btn').data('department-id', departmentId);

            // Show delete modal
            $('#deleteDepartmentModal').modal('show');
        }
    });
    
    // Delete Department Confirmation
    $(document).on('click', '#delete-department-confirm-btn', function(e) {
        e.preventDefault();
        var departmentId = $(this).data('department-id');
        
        // Create and submit form
        var form = $('<form>', {
            'method': 'POST',
            'action': 'departments/' + departmentId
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

    // Add Department Modal Save Button Feedback
    $('#createModal form').on('submit', function(e) {
        var $submitBtn = $(this).find('.department-submit-btn');

        // Disable button and show loading state
        $submitBtn.prop('disabled', true)
                  .css('opacity', '0.6')
                  .html('<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>Saving...');

        // Re-enable button after 5 seconds (fallback in case form doesn't submit)
        setTimeout(function() {
            $submitBtn.prop('disabled', false)
                      .css('opacity', '1')
                      .html('{{__('Add New Department')}}');
        }, 5000);
    });

    // Edit Department Modal Save Changes Button Feedback
    $('#editModal form').on('submit', function(e) {
        var $submitBtn = $(this).find('.department-submit-btn');

        // Disable button and show loading state
        $submitBtn.prop('disabled', true)
                  .css('opacity', '0.6')
                  .css('cursor', 'not-allowed')
                  .html('<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>Saving...');

        // Re-enable button after 5 seconds (fallback in case form doesn't submit)
        setTimeout(function() {
            $submitBtn.prop('disabled', false)
                      .css('opacity', '1')
                      .css('cursor', 'pointer')
                      .html('{{__('Save Changes')}}');
        }, 5000);
    });

    // Mobile Add Department Save Button Feedback
    $('#department-modal-mobile form').on('submit', function(e) {
        var $submitBtn = $('#btn-department-submit-mobile');

        // Disable button and show loading state
        $submitBtn.prop('disabled', true)
                  .css('opacity', '0.6')
                  .css('cursor', 'not-allowed')
                  .html('<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>Saving...');

        // Re-enable button after 5 seconds (fallback in case form doesn't submit)
        setTimeout(function() {
            $submitBtn.prop('disabled', false)
                      .css('opacity', '1')
                      .css('cursor', 'pointer')
                      .html('{{__('Add New Department')}}');
        }, 5000);
    });

    // Mobile Edit Department Save Changes Button Feedback
    $('#edit-department-modal-mobile form').on('submit', function(e) {
        var $submitBtn = $('#btn-edit-department-submit-mobile');

        // Disable button and show loading state
        $submitBtn.prop('disabled', true)
                  .css('opacity', '0.6')
                  .css('cursor', 'not-allowed')
                  .html('<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>Saving...');

        // Re-enable button after 5 seconds (fallback in case form doesn't submit)
        setTimeout(function() {
            $submitBtn.prop('disabled', false)
                      .css('opacity', '1')
                      .css('cursor', 'pointer')
                      .html('{{__('Save Changes')}}');
        }, 5000);
    });

    // Delete Modal backdrop blur
    $('#deleteDepartmentModal').on('shown.bs.modal', function() {
        $('.modal-backdrop').addClass('department-modal-backdrop');
    });

    $('#deleteDepartmentModal').on('hidden.bs.modal', function() {
        $('.modal-backdrop').removeClass('department-modal-backdrop');
    });
    
    // Export Dropdown Toggle
    $('#department-export-btn').on('click', function(e) {
        e.stopPropagation();
        var $dropdown = $('#department-export-dropdown');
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
        if (!$(e.target).closest('.department-export-container').length) {
            $('#department-export-dropdown').removeClass('show');
        }
    });
    
    // Export Option Click Handler
    $(document).on('click', '.department-export-option', function(e) {
        e.stopPropagation();
        var option = $(this);
        var exportType = option.data('export');
        var table = $('#department-table').DataTable();

        $('#department-export-dropdown').removeClass('show');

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
        var filename = 'departments_' + new Date().toISOString().split('T')[0];

        switch(exportType) {
            case 'pdf':
                // For PDF export, we'll use a simple approach
                var printWindow = window.open('', '_blank');
                printWindow.document.write('<html><head><title>' + filename + '</title></head><body>');
                printWindow.document.write('<h1>Departments List</h1>');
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
                printWindow.document.write('<h1>Departments List</h1>');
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

    // Live search departments by name or ID
    $('.department-nav-search-input').on('input', function() {
        var query = $(this).val().toString().toLowerCase().trim();

        $('.department-card').each(function() {
            var $card = $(this);
            var deptName = $card.find('.department-name').text().toLowerCase();
            var deptId = ($card.data('id') || '').toString().toLowerCase();

            var matches = !query || deptName.includes(query) || deptId.includes(query);

            if (matches) {
                $card.removeClass('hidden-by-search');
            } else {
                $card.addClass('hidden-by-search');
            }
        });
    });
});
</script>
@endpush
