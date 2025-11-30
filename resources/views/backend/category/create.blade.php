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
        <!-- Category Page Header Container -->
        <div class="product-page-header">
            <h1 class="product-page-title">Product Categories</h1>
            <div class="product-header-buttons">
                <a href="#" data-toggle="modal" data-target="#importCategory" class="btn product-import-btn add-product-btn">+ Import Category</a>
                <button type="button" class="btn product-add-btn add-product-btn" data-toggle="modal" data-target="#category-modal">+ Add Category</button>
            </div>
        </div>
        
        <!-- Category Navigation Container -->
        <div class="product-nav-container">
            <div class="product-nav-left">
                <span class="product-nav-title">Category List</span>
            </div>
            <div class="product-nav-right">
                <!-- Search Input -->
                <div class="product-nav-search">
                    <span class="product-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="product-nav-search-input" id="category-search-input" placeholder="Search by name">
                </div>
                
                <!-- Show Row Dropdown -->
                <div class="product-nav-dropdown product-show-row-container">
                    <button class="product-nav-dropdown-btn product-nav-dropdown-btn-show" type="button" id="category-show-row-btn">
                        <span class="product-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="product-nav-dropdown-text">Show Row</span>
                        <span class="product-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Show Row Dropdown Menu -->
                    <div class="product-show-row-dropdown" id="category-show-row-dropdown">
                        <div class="product-show-row-option" data-column="all">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">Show all</span>
                        </div>
                        <div class="product-show-row-option" data-column="name">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">Category</span>
                        </div>
                        <div class="product-show-row-option" data-column="parent_id">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">Parent Category</span>
                        </div>
                        <div class="product-show-row-option" data-column="number_of_product">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">Number of Product</span>
                        </div>
                        <div class="product-show-row-option" data-column="stock_qty">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">Stock Quantity</span>
                        </div>
                        <div class="product-show-row-option" data-column="stock_worth">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">Stock Worth</span>
                        </div>
                        <div class="product-show-row-option" data-column="actions">
                            <span class="product-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="product-show-row-text">Actions</span>
                        </div>
                    </div>
                </div>
                
                <!-- Export/Print List Dropdown -->
                <div class="product-nav-dropdown product-export-container">
                    <button class="product-nav-dropdown-btn" type="button" id="category-export-btn">
                        <span class="product-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="product-nav-dropdown-text">Export/Print List</span>
                        <span class="product-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Export Dropdown Menu -->
                    <div class="product-export-dropdown" id="category-export-dropdown">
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
                            <span class="product-export-text">Print Category List</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Category List Content -->
    <div class="product-content-section" id="category-list-content">
        <div class="table-responsive">
            <table id="category-table" class="table product-list modern-table" style="width: 100%">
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
                    <span class="product-pagination-rows-text">10 data per row</span>
                    <span class="product-pagination-rows-arrow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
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
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt',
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
    $('#category-search-input').on('keyup', function() {
        categoryTable.search(this.value).draw();
    });

    // Show Row Dropdown Toggle
    $('#category-show-row-btn').on('click', function(e) {
        e.stopPropagation();
        $('#category-show-row-dropdown').toggleClass('show');
    });

    // Close dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.product-show-row-container').length) {
            $('#category-show-row-dropdown').removeClass('show');
        }
        if (!$(e.target).closest('.product-export-container').length) {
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
    $(document).on('click', '#category-show-row-dropdown .product-show-row-option', function(e) {
        e.stopPropagation();
        var column = $(this).data('column');
        var table = categoryTable;
        
        if (column === 'all') {
            // Show all columns
            table.columns().visible(true);
            $('#category-show-row-dropdown .product-show-row-option').addClass('active');
        } else {
            // Toggle specific column
            var columnIndex = getColumnIndex(column);
            if (columnIndex !== -1) {
                var isVisible = table.column(columnIndex).visible();
                table.column(columnIndex).visible(!isVisible);
                $(this).toggleClass('active');
            }
        }
        $('#category-show-row-dropdown').removeClass('show');
    });

    function getColumnIndex(columnName) {
        var columnMap = {
            'name': 1,
            'parent_id': 2,
            'number_of_product': 3,
            'stock_qty': 4,
            'stock_worth': 5,
            'actions': 6
        };
        return columnMap[columnName] || -1;
    }

    // Export Dropdown Toggle
    $('#category-export-btn').on('click', function(e) {
        e.stopPropagation();
        $('#category-export-dropdown').toggleClass('show');
    });

    // Export Option Click
    $(document).on('click', '#category-export-dropdown .product-export-option', function(e) {
        e.stopPropagation();
        var exportType = $(this).data('export');
        var button = categoryTable.button('.buttons-' + exportType);
        if (button.length) {
            button[0].trigger();
        } else {
            // Fallback for different button configurations
            if (exportType === 'pdf') {
                categoryTable.button('.buttons-pdf').trigger();
            } else if (exportType === 'xlsx') {
                categoryTable.button('.buttons-excel').trigger();
            } else if (exportType === 'csv') {
                categoryTable.button('.buttons-csv').trigger();
            } else if (exportType === 'print') {
                categoryTable.button('.buttons-print').trigger();
            }
        }
        $('#category-export-dropdown').removeClass('show');
    });

    // Pagination functionality
    categoryTable.on('draw', function() {
        updatePagination();
    });

    function updatePagination() {
        var info = categoryTable.page.info();
        var currentPage = info.page + 1;
        var totalPages = info.pages;
        
        // Update page info
        $('.product-pagination-info').text('Page ' + currentPage + ' of ' + totalPages);
        
        // Update prev/next buttons
        $('.product-pagination-prev').prop('disabled', !info.page);
        $('.product-pagination-next').prop('disabled', !info.pageNext);
        
        // Update rows per page text
        var pageLength = info.length;
        var rowsText = pageLength === -1 ? 'All' : pageLength;
        $('.product-pagination-rows-text').text(rowsText + ' data per row');
    }

    // Pagination button handlers
    $('.product-pagination-prev').on('click', function() {
        if (!$(this).prop('disabled')) {
            categoryTable.page('previous').draw('page');
        }
    });

    $('.product-pagination-next').on('click', function() {
        if (!$(this).prop('disabled')) {
            categoryTable.page('next').draw('page');
        }
    });

    // Rows per page dropdown
    $('.product-pagination-rows').on('click', function(e) {
        e.stopPropagation();
        var $dropdown = $('<div>').addClass('product-pagination-rows-dropdown');
        var options = [10, 25, 50, -1];
        var labels = ['10', '25', '50', 'All'];
        
        var currentLength = categoryTable.page.len();
        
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
            categoryTable.page.len(value).draw();
            $dropdown.remove();
        });

        setTimeout(function() {
            $(document).one('click', function() {
                $dropdown.remove();
            });
        }, 0);
    });

    // Initial pagination update
    updatePagination();

    $('select').selectpicker();
</script>
@endpush

@push('css')
<style>
    /* Product Page Header Container */
    .product-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
        margin-bottom: 20px;
    }

    .product-page-title {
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

    .product-header-buttons {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .product-add-btn,
    .product-import-btn {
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

    .product-add-btn:hover,
    .product-import-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
        text-decoration: none;
    }

    .product-import-btn {
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        color: var(--Greyscale-900, #030712);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
    }

    .product-import-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
        color: var(--Greyscale-900, #030712);
    }

    .product-nav-container {
        display: flex;
        padding: 0 20px 16px 20px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
    }

    .product-nav-left {
        display: flex;
        align-items: center;
    }

    .product-nav-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.32px;
    }

    .product-nav-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .product-nav-dropdown {
        position: relative;
    }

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

    .product-nav-dropdown-icon,
    .product-nav-dropdown-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .product-nav-dropdown-text {
        white-space: nowrap;
    }

    .product-nav-dropdown-btn-show {
        color: var(--text-black-900, #000);
    }

    .product-nav-search {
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

    .product-nav-search-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        aspect-ratio: 1/1;
    }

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
    }

    .product-nav-search:focus-within {
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .product-show-row-container,
    .product-export-container {
        position: relative;
    }

    .product-show-row-dropdown,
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

    .product-show-row-dropdown.show,
    .product-export-dropdown.show {
        display: flex;
    }

    .product-show-row-option,
    .product-export-option {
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

    .product-show-row-option:hover,
    .product-export-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .product-show-row-checkmark {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        border-radius: 4px;
        border: 1px solid var(--Greyscale-200, #D1D5DB);
        background: var(--Greyscale-0, #FFF);
        flex-shrink: 0;
    }

    .product-show-row-checkmark svg {
        display: none;
    }

    .product-show-row-option.active .product-show-row-checkmark {
        background: var(--Primary-500---Base, #2D71F8);
    }

    .product-show-row-option.active .product-show-row-checkmark svg {
        display: block;
    }

    .product-show-row-text,
    .product-export-text {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    .product-export-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .product-content-section {
        padding: 0 20px 20px 20px;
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

    .product-pagination-container {
        display: flex;
        padding: 16px 0;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        position: relative;
    }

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
        font-weight: 500;
    }

    .product-pagination-middle {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    .product-pagination-btn {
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
        border-radius: 6px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .product-pagination-rows:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .product-pagination-rows-text {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
    }

    .product-pagination-rows-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
    }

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

    .dataTables_wrapper .dataTables_paginate,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dt-buttons,
    .dataTables_wrapper .dataTables_filter {
        display: none !important;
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
