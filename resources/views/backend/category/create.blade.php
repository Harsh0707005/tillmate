@extends('backend.layout.main') @section('content')

<x-success-message key="message" />
<x-error-message key="not_permitted" />

<section style="padding:0;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">MENU</a>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">PRODUCT CATEGORIES</span>
    </div>
    
    <div class="container-fluid">
        <!-- Main Category Container -->
        <div class="category-main-container">
            <!-- Category Page Header Container -->
            <div class="category-page-header">
                <div class="category-page-header-content">
                    <h1 class="category-page-title">Product Categories</h1>
                </div>
                <div class="category-header-buttons">
                    <a href="#" data-toggle="modal" data-target="#importCategory" class="btn category-import-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M10 14.1667V2.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M16.6667 17.5007H3.33337" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Import Category</span>
                    </a>
                    <button type="button" class="btn category-add-btn" data-toggle="modal" data-target="#category-modal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M4.16663 10H15.8333" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10 4.16666V15.8333" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Add Category</span>
                    </button>
                </div>
            </div>
            
            <!-- Category Navigation Container -->
            <div class="category-nav-container">
                <div class="category-nav-right">
                <!-- Search Input -->
                <div class="category-nav-search">
                    <span class="category-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="category-nav-search-input" id="category-search-input" placeholder="Search by name or ID">
                </div>
                
                <!-- Show Row Dropdown -->
                <div class="category-nav-dropdown category-show-row-container">
                    <button class="category-nav-dropdown-btn category-nav-dropdown-btn-show" type="button" id="category-show-row-btn">
                        <span class="category-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="category-nav-dropdown-text">Show Row</span>
                        <span class="category-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Show Row Dropdown Menu -->
                    <div class="category-show-row-dropdown" id="category-show-row-dropdown">
                        <div class="category-show-row-option" data-column="all">
                            <span class="category-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="category-show-row-text">Show all</span>
                        </div>
                        <div class="category-show-row-option" data-column="name">
                            <span class="category-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="category-show-row-text">Category</span>
                        </div>
                        <div class="category-show-row-option" data-column="parent_id">
                            <span class="category-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="category-show-row-text">Parent Category</span>
                        </div>
                        <div class="category-show-row-option" data-column="number_of_product">
                            <span class="category-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="category-show-row-text">Number of Product</span>
                        </div>
                        <div class="category-show-row-option" data-column="stock_qty">
                            <span class="category-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="category-show-row-text">Stock Quantity</span>
                        </div>
                        <div class="category-show-row-option" data-column="stock_worth">
                            <span class="category-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="category-show-row-text">Stock Worth</span>
                        </div>
                        <div class="category-show-row-option" data-column="actions">
                            <span class="category-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="category-show-row-text">Actions</span>
                        </div>
                    </div>
                </div>
                
                <!-- Export/Print List Dropdown -->
                <div class="category-nav-dropdown category-export-container">
                    <button class="category-nav-dropdown-btn" type="button" id="category-export-btn">
                        <span class="category-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="category-nav-dropdown-text">Export/Print List</span>
                        <span class="category-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Export Dropdown Menu -->
                    <div class="category-export-dropdown" id="category-export-dropdown">
                        <div class="category-export-option" data-export="pdf">
                            <span class="category-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="category-export-text">Export as .PDF</span>
                        </div>
                        <div class="category-export-option" data-export="xlsx">
                            <span class="category-export-icon">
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
                            <span class="category-export-text">Export as .XLSX</span>
                        </div>
                        <div class="category-export-option" data-export="csv">
                            <span class="category-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                    <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                </svg>
                            </span>
                            <span class="category-export-text">Export as .CSV</span>
                        </div>
                        <div class="category-export-option" data-export="print">
                            <span class="category-export-icon">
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
                            <span class="category-export-text">Print Category List</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Category List Content -->
    <div class="category-content-section" id="category-list-content">
        <div class="category-table-wrapper">
            <div class="table-responsive">
                <table id="category-table" class="table category-list modern-table" style="width: 100%">
                    <thead>
                        <tr>
                            <th class="not-exported"></th>
                            <th>{{__('db.category')}}</th>
                            <th>{{__('db.Parent Category')}}</th>
                            <th>{{__('db.Number of Product')}}</th>
                            <th>{{__('db.Stock Quantity')}}</th>
                            <th>{{__('db.Stock Worth') . '(' . __('db.Price') . '/' . __('db.Cost') . ')'}}</th>
                            <th class="not-exported">{{__('db.action')}}</th>
                        </tr>
                    </thead>
                </table>
            </div>
            
            <!-- Pagination Container -->
            <div class="category-pagination-container">
                <!-- Left: Page Info -->
                <div class="category-pagination-left">
                    <span class="category-pagination-info">Page 1 of 1</span>
                </div>
                
                <!-- Middle: Pagination Buttons -->
                <div class="category-pagination-middle">
                    <button class="category-pagination-btn category-pagination-prev" type="button" disabled>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <!-- Page numbers will be dynamically generated -->
                    <button class="category-pagination-btn category-pagination-next" type="button">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
                
                <!-- Right: Rows Per Page -->
                <div class="category-pagination-right">
                    <div class="category-pagination-rows">
                        <span class="category-pagination-rows-text">10 data per row</span>
                        <span class="category-pagination-rows-arrow">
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

<!-- Edit Modal -->
<div id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
  <div role="document" class="modal-dialog">
    <div class="modal-content">
        {{ Form::open(['url' => '', 'method' => 'PUT', 'files' => true, 'id' => 'editCategoryForm']) }}
      <div class="modal-header">
        <h5 id="exampleModalLabel" class="modal-title">{{__('db.Update Category')}}</h5>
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
        <div class="edit-modal-form-row">
            <div class="col-md-12 form-group">
                <label class="category-modal-label">{{__('db.name')}} *</label>
                {{Form::text('name',null, array('required' => 'required', 'class' => 'form-control category-modal-input'))}}
                <x-validation-error fieldName="name" />
            </div>
        </div>
        <input type="hidden" name="category_id">
        <div class="edit-modal-form-row">
            <div class="col-md-12 form-group">
                <label class="category-modal-label">{{__('db.Image')}}</label>
                <input type="file" name="image" class="form-control category-modal-input">
                <x-validation-error fieldName="image" />
            </div>
        </div>
        <div class="edit-modal-form-row">
            <div class="col-md-12 form-group">
                <label class="category-modal-label">{{__('db.Parent Category')}}</label>
                <select name="parent_id" class="form-control selectpicker category-modal-select" id="parent">
                    <option value="">No {{__('db.parent')}}</option>
                    @foreach($categories_list as $category)
                    <option value="{{$category->id}}">{{$category->name}}</option>
                    @endforeach
                </select>
                <x-validation-error fieldName="parent_id" />
            </div>
        </div>
        @if (\Schema::hasColumn('categories', 'woocommerce_category_id'))
        <div class="edit-modal-form-row">
            <div class="col-md-12 form-group">
                <label class="category-modal-checkbox-label">
                    <input class="category-modal-checkbox" name="is_sync_disable" type="checkbox" id="is_sync_disable" value="1">
                    <span>{{__('db.Disable Woocommerce Sync')}}</span>
                </label>
                <x-validation-error fieldName="is_sync_disable" />
            </div>
        </div>
        @endif
        @if(in_array('restaurant',explode(',',$general_setting->modules)))
        <div class="edit-modal-form-row">
            <div class="col-md-12">
                <h6 class="category-modal-section-title">{{ __('For Website') }}</h6>
            </div>
        </div>
        <div class="edit-modal-form-row">
            <div class="col-md-12 form-group">
                <label class="category-modal-checkbox-label">
                    <input class="category-modal-checkbox" type="checkbox" name="featured" id="featured" value="1">
                    <span>{{ __('List on website') }}</span>
                </label>
            </div>
        </div>
        @endif
        @if(in_array('ecommerce',explode(',',$general_setting->modules)))
        <div class="edit-modal-form-row">
            <div class="col-md-12">
                <h6 class="category-modal-section-title">{{ __('For Website') }}</h6>
            </div>
        </div>
        <div class="edit-modal-form-row">
            <div class="col-md-12 form-group">
                <label class="category-modal-label">{{ __('Icon') }}</label>
                <input type="file" name="icon" class="form-control category-modal-input">
            </div>
        </div>
        <div class="edit-modal-form-row">
            <div class="col-md-12 form-group">
                <label class="category-modal-checkbox-label">
                    <input class="category-modal-checkbox" type="checkbox" name="featured" id="featured" value="1">
                    <span>{{ __('List on category dropdown') }}</span>
                </label>
            </div>
        </div>
        @endif
        @if(in_array('ecommerce',explode(',',$general_setting->modules)))
        <div class="edit-modal-form-row">
            <div class="col-md-12">
                <h6 class="category-modal-section-title">{{ __('For SEO') }}</h6>
            </div>
        </div>
        <div class="edit-modal-form-row">
            <div class="col-md-12 form-group">
                <label class="category-modal-label">{{ __('Meta Title') }}</label>
                {{Form::text('page_title',null,array('class' => 'form-control category-modal-input', 'placeholder' => __('db.Meta Title')))}}
            </div>
        </div>
        <div class="edit-modal-form-row">
            <div class="col-md-12 form-group">
                <label class="category-modal-label">{{ __('Meta Description') }}</label>
                {{Form::text('short_description',null,array('class' => 'form-control category-modal-input', 'placeholder' => __('db.Meta Description')))}}
            </div>
        </div>
        @endif

        <div class="category-submit-btn-container">
            <button type="submit" class="category-submit-btn">{{__('db.submit')}}</button>
        </div>
      </div>
      {{ Form::close() }}
    </div>
  </div>
</div>

<!-- Import Modal -->
<div id="importCategory" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
      <div class="modal-content">
        {!! Form::open(['route' => 'category.import', 'method' => 'post', 'files' => true]) !!}
        <div class="modal-header">
          <h5 id="exampleModalLabel" class="modal-title">{{__('db.Import Category')}}</h5>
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
            <p class="italic"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
           <p>{{__('db.The correct column order is')}} (name*, parent_category) {{__('db.and you must follow this')}}.</p>
            <div class="edit-modal-form-row">
                <div class="col-md-6 form-group">
                    <label class="category-modal-label">{{__('db.Upload CSV File')}} *</label>
                    {{Form::file('file', array('class' => 'form-control category-modal-input','required'))}}
                    <x-validation-error fieldName="file" />
                </div>
                <div class="col-md-6 form-group">
                    <label class="category-modal-label"> {{__('db.Sample File')}}</label>
                    <a href="sample_file/sample_category.csv" class="btn product-import-btn btn-block btn-md"><i class="dripicons-download"></i>  {{__('db.Download')}}</a>
                </div>
            </div>
            <div class="category-submit-btn-container">
                <button type="submit" class="category-submit-btn">{{__('db.submit')}}</button>
            </div>
        </div>
        {!! Form::close() !!}
      </div>
    </div>
</div>

@endsection
@push('scripts')
<script type="text/javascript">
    $("ul#product").siblings('a').attr('aria-expanded','true');
    $("ul#product").addClass("show");
    $("ul#product #category-menu").addClass("active");

    function confirmDelete() {
      if (confirm("If you delete category all products under this category will also be deleted. Are you sure want to delete?")) {
          return true;
      }
      return false;
    }

    var category_id = [];
    var user_verified = <?php echo json_encode(env('USER_VERIFIED')) ?>;
    var categoryTable;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
    });
    
    $(document).on("click", ".open-EditCategoryDialog", function(){
        $("#editModal input[name='is_sync_disable']").prop("checked", false);
        $("#editModal input[name='featured']").prop("checked", false);
        var url ="category/";
        var id = $(this).data('id').toString();
        url = url.concat(id).concat("/edit");
        $.get(url, function(data){
            $("#editModal input[name='name']").val(data['name']);
            $("#editModal select[name='parent_id']").val(data['parent_id']);
            $("#editModal input[name='category_id']").val(data['id']);

            var updateUrl = "category/" + data['id'];
            $("#editCategoryForm").attr('action', updateUrl);

            if (data['is_sync_disable']) {
                $("#editModal input[name='is_sync_disable']").prop("checked", true);
            }
            if (data['featured']) {
                $("#editModal input[name='featured']").prop("checked", true);
            }
            $("#editModal input[name='page_title']").val(data['page_title']);
            $("#editModal input[name='short_description']").val(data['short_description']);
            $('.selectpicker').selectpicker('refresh');
        });
    });

    // Initialize DataTable
    categoryTable = $('#category-table').DataTable( {
        "processing": true,
        "serverSide": true,
        "ajax":{
            url:"category/category-data",
            dataType: "json",
            type:"post"
        },
        "createdRow": function( row, data, dataIndex ) {
            $(row).attr('data-id', data['id']);
        },
        "columns": [
            {"data": "key"},
            {"data": "name"},
            {"data": "parent_id"},
            {"data": "number_of_product"},
            {"data": "stock_qty"},
            {"data": "stock_worth"},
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
        order:[['2', 'asc']],
        'columnDefs': [
            {
                "orderable": false,
                'targets': [0, 1, 3, 4, 5, 6]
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
                footer:true
            },
            {
                extend: 'csv',
                text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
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
                footer:true
            },
            {
                text: '<i title="delete" class="dripicons-cross"></i>',
                className: 'buttons-delete',
                action: function ( e, dt, node, config ) {
                    if(user_verified == '1') {
                        category_id.length = 0;
                        $(':checkbox:checked').each(function(i){
                            if(i){
                                category_id[i-1] = $(this).closest('tr').data('id');
                            }
                        });
                        if(category_id.length && confirm("If you delete category all products under this category will also be deleted. Are you sure want to delete?")) {
                            $.ajax({
                                type:'POST',
                                url:'category/deletebyselection',
                                data:{
                                    categoryIdArray: category_id
                                },
                                success:function(data){
                                    dt.rows({ page: 'current', selected: true }).deselect();
                                    dt.rows({ page: 'current', selected: true }).remove().draw(false);
                                }
                            });
                        }
                        else if(!category_id.length)
                            alert('No category is selected!');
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
    } );

    // Search functionality
    var searchTimeout;
    $('#category-search-input').on('keyup', function() {
        var value = $(this).val();
        var table = $('#category-table').DataTable();
        
        // Clear previous timeout
        clearTimeout(searchTimeout);
        
        // Add delay for better performance (debounce)
        searchTimeout = setTimeout(function() {
            table.search(value).draw();
        }, 300);
    });

    // Clear search on escape key
    $('#category-search-input').on('keydown', function(e) {
        if (e.key === 'Escape') {
            $(this).val('');
            var table = $('#category-table').DataTable();
            table.search('').draw();
        }
    });

    // Show Row Dropdown Toggle
    $('#category-show-row-btn').on('click', function(e) {
        e.stopPropagation();
        $('#category-show-row-dropdown').toggleClass('show');
    });

    // Close dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.category-show-row-container').length) {
            $('#category-show-row-dropdown').removeClass('show');
        }
        if (!$(e.target).closest('.category-export-container').length) {
            $('#category-export-dropdown').removeClass('show');
        }
        if (!$(e.target).closest('.category-action-menu-container').length) {
            $('.category-action-menu-dropdown').removeClass('show');
        }
    });

    // Category Action Menu Dropdown Toggle
    $(document).on('click', '.category-action-menu-btn', function(e) {
        e.stopPropagation();
        var $btn = $(this);
        var $menu = $btn.siblings('.category-action-menu-dropdown');
        var $container = $btn.closest('.category-action-menu-container');
        
        // Close all other menus
        $('.category-action-menu-dropdown').not($menu).removeClass('show');
        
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

    // Edit Category Action
    $(document).on('click', '.category-action-edit', function(e) {
        e.stopPropagation();
        var categoryId = $(this).data('category-id');
        
        // Close menu
        $(this).closest('.category-action-menu-dropdown').removeClass('show');
        
        // Trigger the existing edit dialog
        $("#editModal input[name='is_sync_disable']").prop("checked", false);
        $("#editModal input[name='featured']").prop("checked", false);
        var url = "category/";
        url = url.concat(categoryId).concat("/edit");
        $.get(url, function(data){
            $("#editModal input[name='name']").val(data['name']);
            $("#editModal select[name='parent_id']").val(data['parent_id']);
            $("#editModal input[name='category_id']").val(data['id']);

            var updateUrl = "category/" + data['id'];
            $("#editCategoryForm").attr('action', updateUrl);

            if (data['is_sync_disable']) {
                $("#editModal input[name='is_sync_disable']").prop("checked", true);
            }
            if (data['featured']) {
                $("#editModal input[name='featured']").prop("checked", true);
            }
            $("#editModal input[name='page_title']").val(data['page_title']);
            $("#editModal input[name='short_description']").val(data['short_description']);
            $('.selectpicker').selectpicker('refresh');
        });
        
        // Open the modal
        $("#editModal").modal('show');
    });

    // Delete Category Action
    $(document).on('click', '.category-action-delete', function(e) {
        e.stopPropagation();
        var deleteUrl = $(this).data('delete-url');
        var categoryId = $(this).data('category-id');
        
        // Close menu
        $(this).closest('.category-action-menu-dropdown').removeClass('show');
        
        if (confirmDelete()) {
            // Create and submit form
            var form = $('<form>', {
                'method': 'POST',
                'action': deleteUrl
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

    // Show Row Option Click
    $(document).on('click', '#category-show-row-dropdown .category-show-row-option', function(e) {
        e.stopPropagation();
        var option = $(this);
        var column = option.data('column');
        var table = categoryTable;
        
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
                $('.category-show-row-option').removeClass('unchecked');
            } else {
                // Uncheck all options
                $('.category-show-row-option').addClass('unchecked');
            }
        } else {
            // If any individual column is unchecked, uncheck "Show all"
            if (option.hasClass('unchecked')) {
                $('.category-show-row-option[data-column="all"]').addClass('unchecked');
            } else {
                // Check if all individual columns are checked
                var allChecked = true;
                $('.category-show-row-option').not('[data-column="all"]').each(function() {
                    if ($(this).hasClass('unchecked')) {
                        allChecked = false;
                        return false;
                    }
                });
                if (allChecked) {
                    $('.category-show-row-option[data-column="all"]').removeClass('unchecked');
                }
            }
        }
        
        var columnMap = {
            'name': 1,
            'parent_id': 2,
            'number_of_product': 3,
            'stock_qty': 4,
            'stock_worth': 5,
            'actions': 6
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
        
        $('#category-show-row-dropdown').removeClass('show');
    });


    // Export Dropdown Toggle
    $('#category-export-btn').on('click', function(e) {
        e.stopPropagation();
        $('#category-export-dropdown').toggleClass('show');
    });

    // Export Option Click
    $(document).on('click', '#category-export-dropdown .category-export-option', function(e) {
        e.stopPropagation();
        var exportType = $(this).data('export');
        var table = categoryTable;
        
        // Close dropdown
        $('#category-export-dropdown').removeClass('show');
        
        // Get the button instance from DataTables and trigger it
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

    // Pagination functionality
    categoryTable.on('draw', function() {
        var api = this.api();
        updateCustomPagination(api);
    });

    categoryTable.on('init', function() {
        var api = this.api();
        updateCustomPagination(api);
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
            $('.category-pagination-info').text('No data available');
            $('.category-pagination-prev').prop('disabled', true);
            $('.category-pagination-next').prop('disabled', true);
            $('.category-pagination-middle').find('.category-pagination-page, .category-pagination-ellipsis').remove();
            
            var rowsText = pageLength === -1 ? 'All' : pageLength;
            $('.category-pagination-rows-text').text(rowsText + ' data per row');
            return;
        }

        // Update page info text
        $('.category-pagination-info').text('Page ' + currentPage + ' of ' + totalPages);

        // Update rows per page text
        var rowsText = pageLength === -1 ? 'All' : pageLength;
        $('.category-pagination-rows-text').text(rowsText + ' data per row');

        // Update previous/next buttons
        $('.category-pagination-prev').prop('disabled', currentPage === 1);
        $('.category-pagination-next').prop('disabled', currentPage === totalPages || totalPages === 0);

        // Generate page numbers
        generatePageNumbers(currentPage, totalPages, api);
    }

    function generatePageNumbers(currentPage, totalPages, api) {
        var $middle = $('.category-pagination-middle');
        // Remove existing page buttons and ellipsis, but keep prev/next
        $middle.find('.category-pagination-page, .category-pagination-ellipsis').remove();

        var prevBtn = $middle.find('.category-pagination-prev');
        var nextBtn = $middle.find('.category-pagination-next');

        if (totalPages === 0) {
            return; // No pages to show
        }

        if (totalPages <= 7) {
            // Show all pages if 7 or fewer
            for (var i = 1; i <= totalPages; i++) {
                var $btn = $('<button>')
                    .addClass('category-pagination-btn category-pagination-page')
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
                .addClass('category-pagination-btn category-pagination-page')
                .attr('type', 'button')
                .attr('data-page', 1)
                .text('1');
            if (currentPage === 1) $first.addClass('active');
            nextBtn.before($first);

            if (currentPage > 3) {
                // Add ellipsis after first page
                nextBtn.before($('<span>').addClass('category-pagination-ellipsis').text('...'));
            }

            // Show pages around current page
            var startPage = Math.max(2, currentPage - 1);
            var endPage = Math.min(totalPages - 1, currentPage + 1);

            for (var i = startPage; i <= endPage; i++) {
                var $btn = $('<button>')
                    .addClass('category-pagination-btn category-pagination-page')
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
                nextBtn.before($('<span>').addClass('category-pagination-ellipsis').text('...'));
            }

            // Show last page
            var $last = $('<button>')
                .addClass('category-pagination-btn category-pagination-page')
                .attr('type', 'button')
                .attr('data-page', totalPages)
                .text(totalPages);
            if (currentPage === totalPages) $last.addClass('active');
            nextBtn.before($last);
        }
    }

    // Pagination button click handlers
    $(document).on('click', '.category-pagination-page', function() {
        var page = parseInt($(this).data('page')) - 1; // DataTables is 0-indexed
        var table = $('#category-table').DataTable();
        table.page(page).draw('page');
    });

    $(document).on('click', '.category-pagination-prev', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#category-table').DataTable();
            table.page('previous').draw('page');
        }
    });

    $(document).on('click', '.category-pagination-next', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#category-table').DataTable();
            table.page('next').draw('page');
        }
    });

    // Rows per page dropdown
    $(document).on('click', '.category-pagination-rows', function(e) {
        e.stopPropagation();
        
        // Remove existing dropdown if any
        $('.category-pagination-rows-dropdown').remove();
        
        // Create dropdown menu for rows per page
        var $dropdown = $('<div>').addClass('category-pagination-rows-dropdown');
        var options = [10, 25, 50, -1];
        var labels = ['10', '25', '50', 'All'];
        
        var table = $('#category-table').DataTable();
        var currentLength = table.page.len();
        
        options.forEach(function(opt, index) {
            var $option = $('<div>')
                .addClass('category-pagination-rows-option')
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
        var containerOffset = $('.category-pagination-container').offset();
        
        $dropdown.css({
            position: 'absolute',
            top: offset.top - containerOffset.top + $rows.outerHeight() + 4,
            right: containerOffset.left + $('.category-pagination-container').outerWidth() - offset.left - $rows.outerWidth(),
            zIndex: 1000
        });

        $('.category-pagination-container').append($dropdown);

        // Handle option click
        $dropdown.on('click', '.category-pagination-rows-option', function(e) {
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

    $('select').selectpicker();
</script>
@endpush

@push('css')
<style>
    /* Main Category Container */
    .category-main-container {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        align-self: stretch;
        border-radius: 12px;
        background: var(--Greyscale-0, #FFF);
        width: 100%;
    }


    /* Category Page Header Container */
    .category-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
    }

    /* Category Page Header Content */
    .category-page-header-content {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 8px;
        flex: 1 0 0;
        align-self: stretch;
    }

    #category-table_wrapper{
        margin:0 !important;
    }

    /* Category Page Title */
    .category-page-title {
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

    /* Category Header Buttons */
    .category-header-buttons {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    /* Category Add Button */
    .category-add-btn {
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

    .category-add-btn svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .category-add-btn span {
        color: var(--Greyscale-0, #FFF);
        text-align: center;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .category-add-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
    }

    .category-import-btn {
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
        transition: all 0.2s ease;
        white-space: nowrap;
        text-decoration: none;
    }

    .category-import-btn svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .category-import-btn span {
        color: var(--Greyscale-900, #030712);
    }

    .category-import-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
        color: var(--Greyscale-900, #030712);
        text-decoration: none;
    }

    /* Category Navigation Container */
    .category-nav-container {
        align-self: stretch;
        padding-bottom: 16px;
        padding-left: 20px;
        padding-right: 20px;
        justify-content: flex-end;
        align-items: center;
        gap: 24px;
        display: inline-flex;
    }

    /* Category Navigation Right Side */
    .category-nav-right {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        gap: 12px;
    }

    /* Category Navigation Dropdown Container */
    .category-nav-dropdown {
        position: relative;
    }

    /* Category Navigation Dropdown Button */
    .category-nav-dropdown-btn {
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

    .category-nav-dropdown-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .category-nav-dropdown-btn:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Dropdown Icon */
    .category-nav-dropdown-icon {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .category-nav-dropdown-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Dropdown Text */
    .category-nav-dropdown-text {
        white-space: nowrap;
    }

    /* Dropdown Arrow */
    .category-nav-dropdown-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .category-nav-dropdown-arrow svg {
        width: 20px;
        height: 20px;
    }

    /* Show Row Button - Different text color */
    .category-nav-dropdown-btn-show {
        color: var(--text-black-900, #000);
    }

    /* Category Navigation Search Container */
    .category-nav-search {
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
    .category-nav-search-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        aspect-ratio: 1/1;
    }

    .category-nav-search-icon svg {
        width: 16px;
        height: 16px;
    }

    /* Search Input */
    .category-nav-search-input {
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

    .category-nav-search-input::placeholder {
        color: var(--Greyscale-300, #99A1AF);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .category-nav-search-input:focus {
        outline: none;
    }

    .category-nav-search:focus-within {
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Show Row Container */
    .category-show-row-container {
        position: relative;
    }

    /* Show Row Dropdown */
    .category-show-row-dropdown {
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

    .category-show-row-dropdown.show {
        display: flex;
    }

    /* Show Row Option */
    .category-show-row-option {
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

    .category-show-row-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Show Row Checkmark */
    .category-show-row-checkmark {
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

    .category-show-row-checkmark svg {
        width: 10.667px;
        height: 10.667px;
    }

    /* Show Row Text */
    .category-show-row-text {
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
    .category-show-row-option.unchecked .category-show-row-checkmark {
        background: var(--Greyscale-200, #D1D5DB);
    }

    .category-show-row-option.unchecked .category-show-row-checkmark svg {
        display: none;
    }

    /* Export Container */
    .category-export-container {
        position: relative;
    }

    /* Export Dropdown */
    .category-export-dropdown {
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

    .category-export-dropdown.show {
        display: flex;
    }

    /* Export Option */
    .category-export-option {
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

    .category-export-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Export Icon */
    .category-export-icon {
        display: flex;
        width: 16px;
        height: 16px;
        padding: 2px 2.667px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .category-export-icon svg {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
    }

    /* Specific icon sizes */
    .category-export-option[data-export="pdf"] .category-export-icon svg {
        width: 12px;
        height: 13px;
    }

    .category-export-option[data-export="xlsx"] .category-export-icon svg {
        width: 16.007px;
        height: 16.007px;
    }

    .category-export-option[data-export="csv"] .category-export-icon svg {
        width: 13px;
        height: 10px;
    }

    .category-export-option[data-export="print"] .category-export-icon svg {
        width: 12.158px;
        height: 12.159px;
    }

    /* Export Text */
    .category-export-text {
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
    .category-table-wrapper .table-responsive {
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

    /* Category Content Sections */
    .category-content-section {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
        width: 100%;
        padding: 0 20px 20px 20px;
    }

    /* Category Table Wrapper */
    .category-table-wrapper {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        flex: 1 0 0;
        align-self: stretch;
        width: 100%;
    }

    .category-table-wrapper .table-responsive {
        width: 100% !important;
        overflow-x: auto;
    }

    .category-table-wrapper .modern-table {
        width: 100% !important;
        margin: 0;
    }

    #category-table_wrapper {
        width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    #category-table_wrapper .dataTables_scroll {
        width: 100% !important;
    }

    #category-table_wrapper .dataTables_scrollHead,
    #category-table_wrapper .dataTables_scrollBody {
        width: 100% !important;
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

    /* Hide default DataTables search and buttons */
    .dataTables_wrapper .dataTables_filter {
        display: none !important;
    }

    .dataTables_wrapper .dt-buttons {
        display: none !important;
    }

    /* Category Pagination Container */
    .category-pagination-container {
        display: flex;
        padding: 16px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-radius: 0 0 8px 8px;
        position: relative;
    }

    /* Pagination Left - Page Info */
    .category-pagination-left {
        display: flex;
        width: 200px;
        align-items: flex-end;
        gap: 10px;
    }

    .category-pagination-info {
        color: var(--Greyscale-400, #6A7282);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    /* Pagination Middle - Buttons */
    .category-pagination-middle {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    /* Pagination Button Base */
    .category-pagination-btn {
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

    .category-pagination-btn:hover:not(:disabled) {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .category-pagination-btn:disabled {
        background: var(--Greyscale-100, #E5E7EB);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        cursor: not-allowed;
        opacity: 0.6;
    }

    /* Previous/Next Buttons */
    .category-pagination-prev,
    .category-pagination-next {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .category-pagination-prev:disabled {
        background: var(--Greyscale-100, #E5E7EB);
    }

    /* Page Number Buttons */
    .category-pagination-page {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .category-pagination-page.active {
        border: 1px solid var(--Primary-500---Base, #2D71F8);
        background: var(--Greyscale-0, #FFF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    .category-pagination-page:hover:not(.active) {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Pagination Ellipsis */
    .category-pagination-ellipsis {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        padding: 0 4px;
    }

    /* Pagination Right - Rows Per Page */
    .category-pagination-right {
        display: flex;
        align-items: center;
    }

    .category-pagination-rows {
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

    .category-pagination-rows:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .category-pagination-rows-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
    }

    .category-pagination-rows-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .category-pagination-rows-arrow svg {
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
    .category-pagination-rows-dropdown {
        position: absolute;
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 8px;
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        padding: 4px;
        min-width: 120px;
        z-index: 1000;
    }

    .category-pagination-rows-option {
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 6px;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .category-pagination-rows-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .category-pagination-rows-option.active {
        background: var(--Primary-50, #EFF6FF);
        color: var(--Primary-500---Base, #2D71F8);
    }


    /* Category Action Menu Container */
    .category-action-menu-container {
        position: relative;
        display: inline-block;
        z-index: 1;
    }

    /* Action Menu Button (Three Dots) */
    .category-action-menu-btn {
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

    .category-action-menu-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .category-action-menu-btn svg {
        width: 20px;
        height: 20px;
    }

    /* Action Menu Dropdown */
    .category-action-menu-dropdown {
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

    .category-action-menu-dropdown.show {
        display: flex;
    }

    /* Action Menu Option */
    .category-action-menu-option {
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

    .category-action-menu-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .category-action-menu-option svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .category-action-menu-option span {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    .category-action-delete span {
        color: var(--Alert-Error-100, #D54033);
    }
</style>
@endpush
