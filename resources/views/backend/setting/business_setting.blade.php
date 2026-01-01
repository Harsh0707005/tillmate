@extends('backend.layout.main')
@section('content')

<x-validation-error fieldName="name" />
<x-success-message key="message" />
<x-error-message key="not_permitted" />

@push('styles')
<style>
    /* Font imports (Inter available via Google Fonts; Geist as optional local fallback) */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');

    /* Global font override */
    body, button, input, select, textarea, .modal, .modal * {
        font-family: 'Geist', 'Inter', sans-serif !important;
    }

    /* Modal Z-Index Fixes */
    #createModal,
    #importWarehouse,
    #editModal,
    #editCurrencyModal,
    #addTaxModal,
    #addCurrencyModal {
        z-index: 1050 !important;
    }
    
    #createModal .modal-dialog,
    #importWarehouse .modal-dialog,
    #editModal .modal-dialog,
    #editCurrencyModal .modal-dialog,
    #addTaxModal .modal-dialog,
    #addCurrencyModal .modal-dialog {
        z-index: 1051 !important;
        position: relative;
        margin: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: calc(100% - 1rem);
    }
    
    #createModal .modal-content,
    #importWarehouse .modal-content {
        width: 100%;
    }
    
    #createModal .modal-content,
    #importWarehouse .modal-content,
    #editModal .modal-content,
    #editCurrencyModal .modal-content,
    #addTaxModal .modal-content,
    #addCurrencyModal .modal-content {
        z-index: 1052 !important;
        position: relative;
    }
    
    .modal-backdrop {
        z-index: 1040 !important;
    }
    
    /* Ensure buttons are clickable */
    #add-location-btn,
    #import-csv-btn {
        pointer-events: auto !important;
        position: relative;
        z-index: 10;
    }
</style>
@endpush

<section style="padding: 0; font-family: Geist">
    <!-- Breadcrumb -->
    <div style="align-self: stretch; height: 32px; padding-left: 20px; padding-right: 20px; padding-top: 4px; padding-bottom: 4px; background: #F3F4F6; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; display: inline-flex; width: 100%; margin: 0; margin-top: 0; border-bottom: 1px solid #e5e7eb;">
        <div style="justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex">
            <div style="justify-content: center; display: flex; flex-direction: column; color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">MENU</div>
            <div style="width: 16px; height: 16px; position: relative; display: flex; align-items: center; justify-content: center">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 4L10 8L6 12" stroke="#6A7282" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div style="justify-content: center; display: flex; flex-direction: column; color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">SETTINGS</div>
            <div style="width: 16px; height: 16px; position: relative; display: flex; align-items: center; justify-content: center">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 4L10 8L6 12" stroke="#6A7282" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div style="height: 20px; padding-left: 8px; padding-right: 8px; padding-top: 6px; padding-bottom: 6px; background: white; box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); overflow: hidden; border-radius: 4px; outline: 1px #E5E7EB solid; outline-offset: -1px; justify-content: flex-start; align-items: center; gap: 2px; display: flex">
                <div style="justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">BUSINESS SETTINGS</div>
            </div>
        </div>
    </div>

    <div class="container-fluid" style="padding: 20px;">
        <!-- Header -->
        <div style="align-self: stretch; padding: 20px; justify-content: flex-start; align-items: center; gap: 20px; display: inline-flex; width: 100%; margin-bottom: 20px;">
            <div style="flex: 1 1 0; align-self: stretch; overflow: hidden; border-radius: 12px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; display: inline-flex">
                <div style="align-self: stretch; color: black; font-size: 28px; font-family: Geist, sans-serif; font-weight: 500; line-height: 33.60px; word-wrap: break-word">Business Settings</div>
                <div style="align-self: stretch; color: var(--Text-Normal-(600), #707070); font-size: 16px; font-family: Geist, sans-serif; font-weight: 500; word-wrap: break-word">Manage your store locations, branches, and finances</div>
            </div>
            <div data-icon-only="False" data-show-left-icon="false" data-show-right-icon="false" data-size="Medium" data-states="Default" data-type="Primary" style="height: 40px; padding-left: 20px; padding-right: 20px; background: #2D71F8; box-shadow: 0px 5px 2.000000238418579px rgba(16, 24, 40, 0.05); overflow: hidden; border-radius: 10px; border-top: 1px rgba(255, 255, 255, 0.30) solid; justify-content: center; align-items: center; gap: 8px; display: flex; cursor: pointer;">
                <div style="text-align: center; color: white; font-size: 14px; font-family: Public Sans, sans-serif; font-weight: 500; word-wrap: break-word">Save Changes</div>
            </div>
        </div>

        <!-- Tab Layout -->
        <div style="align-self: stretch; padding-bottom: 20px; padding-left: 20px; padding-right: 20px; justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex; width: 100%; margin-bottom: 0;">
            <div style="flex: 1 1 0; padding: 4px; background: #F3F4F6; overflow: hidden; border-radius: 8px; justify-content: flex-start; align-items: center; gap: 4px; display: flex">
                <div id="store-info-tab" style="flex: 1 1 0; padding-left: 12px; padding-right: 12px; padding-top: 8px; padding-bottom: 8px; opacity: 0.80; background: white; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.10); overflow: hidden; border-radius: 6px; outline: 1px #F5F5F5 solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 2px; display: flex; cursor: pointer;">
                    <div style="color: #030712; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; word-wrap: break-word">Store Informations</div>
                </div>
                <div id="financial-tab" style="flex: 1 1 0; padding-left: 12px; padding-right: 12px; padding-top: 8px; padding-bottom: 8px; opacity: 0.80; overflow: hidden; border-radius: 6px; justify-content: center; align-items: center; gap: 2px; display: flex; cursor: pointer;">
                    <div style="color: #303030; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; word-wrap: break-word">Financial Settings</div>
                </div>
            </div>
        </div>
        
        <!-- Full Width Horizontal Line -->
        <div style="width: 100%; border-bottom: 1px #E5E7EB solid; margin-bottom: 20px;"></div>

        <!-- Store Informations Tab Content -->
        <div id="store-info-content" style="display: block;">
            <!-- Header Section with Title and Buttons -->
            <div style="display: flex; align-items: center; gap: 16px; align-self: stretch; margin-bottom: 20px;">
                <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 8px; flex: 1 0 0;">
                    <div style="align-self: stretch; color: var(--text-black-900, #000); font-family: Geist, sans-serif; font-size: 20px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.4px;">Store Locations</div>
                    <div style="align-self: stretch; color: var(--text-normal-600, #707070); font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.14px;">List of store locations and contacts</div>
                </div>
                <div style="display: flex; gap: 12px; align-items: center;">
                    <!-- Import CSV Button -->
                    <a href="#" id="import-csv-btn" class="import-warehouse-btn" onclick="return false;" style="display: flex; height: 40px; padding: 0 20px; justify-content: center; align-items: center; gap: 8px; border-radius: 10px; border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30)); background: var(--text-black-900, #000); box-shadow: 0 0 0 1px #000, 0 0 0 2px #000, 0 5px 2px 0 rgba(16, 24, 40, 0.05); text-decoration: none; cursor: pointer; pointer-events: auto; position: relative; z-index: 1;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px; flex-shrink: 0;">
                            <path d="M10 16.666V11.666" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M11.6667 13.3327L10 11.666L8.33337 13.3327" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3333 16.6673H15.8333C16.2754 16.6674 16.6994 16.4919 17.012 16.1793C17.3246 15.8667 17.5001 15.4427 17.5 15.0007V7.45065C17.5 6.53019 16.7538 5.78403 15.8333 5.78398H10.4408C10.1648 5.78397 9.90675 5.64729 9.75167 5.41898L8.58083 3.69815C8.42574 3.47039 8.16805 3.33405 7.8925 3.33398H4.16667C3.7246 3.33386 3.30061 3.50942 2.98802 3.82201C2.67543 4.13459 2.49988 4.55859 2.5 5.00065V15.0007C2.49988 15.4427 2.67543 15.8667 2.98802 16.1793C3.30061 16.4919 3.7246 16.6674 4.16667 16.6673H6.66667" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span style="color: var(--Greyscale-0, #FFF); text-align: center; font-family: 'Public Sans', sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">Import CSV</span>
                    </a>
                    <!-- Add Location Button -->
                    <a href="#" id="add-location-btn" class="add-warehouse-btn" onclick="return false;" style="display: flex; height: 40px; padding: 0 20px; justify-content: center; align-items: center; gap: 8px; border-radius: 10px; border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30)); background: var(--Primary-500---Base, #2D71F8); box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05); text-decoration: none; cursor: pointer; pointer-events: auto; position: relative; z-index: 1;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px; flex-shrink: 0;">
                            <path d="M4.16663 10H15.8333" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10 4.16602V15.8327" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span style="color: var(--Greyscale-0, #FFF); text-align: center; font-family: 'Public Sans', sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">Add Location</span>
                    </a>
                </div>
            </div>

            <!-- Search and Export Section -->
            <div style="display: flex; padding: 20px 0; justify-content: flex-end; align-items: center; gap: 24px; align-self: stretch; margin-bottom: 20px;">
                <div style="display: flex; align-items: center; gap: 12px; flex: 1 0 0;">
                    <div style="display: flex; height: 40px; padding: 0 12px 0 16px; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="width: 16px; height: 16px; flex-shrink: 0;">
                            <circle cx="7.37575" cy="7.37593" r="4.70796" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3389 13.3395L10.7045 10.7051" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <input type="text" id="warehouse-search" placeholder="Search by name or ID" style="flex: 1; border: none; outline: none; color: var(--Greyscale-300, #99A1AF); font-family: 'Public Sans', sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px; background: transparent;">
                    </div>
                </div>
                <div style="display: flex; gap: 12px;">
                    <button type="button" id="export-print-btn" style="display: flex; height: 40px; padding: 0 20px; justify-content: center; align-items: center; gap: 8px; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--bg-white-0, #FFF); box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset; cursor: pointer;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px; flex-shrink: 0;">
                            <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span style="color: var(--Greyscale-900, #030712); text-align: center; font-family: 'Public Sans', sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">Export/Print List</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px;">
                            <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; width: 100%;">
                @foreach($lims_warehouse_all as $key=>$warehouse)
                <?php
                    $number_of_product = App\Models\Product_Warehouse::
                    join('products', 'product_warehouse.product_id', '=', 'products.id')
                    ->where([ ['product_warehouse.warehouse_id', $warehouse->id],
                              ['products.is_active', true]
                    ])->count();

                    $stock_qty = App\Models\Product_Warehouse::
                    join('products', 'product_warehouse.product_id', '=', 'products.id')
                    ->where([ ['product_warehouse.warehouse_id', $warehouse->id],
                              ['products.is_active', true]
                    ])->sum('product_warehouse.qty');
                    
                    // Check if this is the first warehouse (could be considered default)
                    $is_default = ($key == 0);
                ?>
                <div class="warehouse-card" data-id="{{$warehouse->id}}" style="display: flex; flex-direction: column; align-items: flex-start; justify-self: stretch; border-radius: 8px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--bg-white-0, #FFF);">
                    <!-- Top Part -->
                    <div style="display: flex; padding: 16px; align-items: flex-start; gap: 8px; align-self: stretch;">
                        <!-- Left Part -->
                        <div style="display: flex; flex-direction: column; justify-content: center; align-items: flex-start; gap: 4px; flex: 1 0 0;">
                            <div style="display: flex; height: 28px; align-items: center; gap: 8px; align-self: stretch;">
                                <div class="warehouse-name" style="display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; overflow: hidden; color: var(--Greyscale-900, #030712); text-overflow: ellipsis; font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.32px; flex: 1;">{{ $warehouse->name }}</div>
                                @if($is_default)
                                <div style="display: flex; height: 18px; padding: 0 8px; justify-content: center; align-items: center; gap: 10px; border-radius: 999px; border: 1px solid var(--Primary-500---Base, #2D71F8); background: var(--Primary-100, #DBE8FE); display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; overflow: hidden; color: var(--Primary-500---Base, #2D71F8); text-overflow: ellipsis; font-family: Geist, sans-serif; font-size: 10px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.3px;">Default</div>
                                @endif
                            </div>
                            <div style="align-self: stretch; color: var(--text-normal-600, #707070); font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.14px;">{{ $warehouse->address }}</div>
                        </div>
                        <!-- Right Part (More Options) -->
                        <div class="warehouse-more-options" style="display: flex; width: 16px; height: 16px; padding: 0 3.665px; justify-content: center; align-items: center; cursor: pointer; position: relative;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="2" viewBox="0 0 10 2" fill="none">
                                <path d="M9.08699 0.749488C9.08699 0.933659 8.93769 1.08296 8.75352 1.08296C8.56934 1.08296 8.42004 0.933659 8.42004 0.749488C8.42004 0.565316 8.56934 0.416016 8.75352 0.416016C8.93769 0.416016 9.08699 0.565316 9.08699 0.749488" stroke="#707070" stroke-width="0.833333" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M5.08528 0.749488C5.08528 0.933659 4.93598 1.08296 4.75181 1.08296C4.56764 1.08296 4.41833 0.933659 4.41833 0.749488C4.41833 0.565316 4.56764 0.416016 4.75181 0.416016C4.93598 0.416016 5.08528 0.565316 5.08528 0.749488" stroke="#707070" stroke-width="0.833333" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M1.08363 0.749488C1.08363 0.933659 0.934331 1.08296 0.750159 1.08296C0.565988 1.08296 0.416687 0.933659 0.416687 0.749488C0.416687 0.565316 0.565988 0.416016 0.750159 0.416016C0.934331 0.416016 1.08363 0.565316 1.08363 0.749488" stroke="#707070" stroke-width="0.833333" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <!-- Dropdown Menu -->
                            <div class="warehouse-dropdown-menu" style="display: none; position: absolute; top: 100%; right: 0; background: white; border: 1px solid #E5E7EB; border-radius: 6px; box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); z-index: 1000; min-width: 150px; margin-top: 4px;">
                                <button type="button" data-id="{{$warehouse->id}}" class="open-EditWarehouseDialog btn btn-link" style="display: block; width: 100%; padding: 8px 12px; text-align: left; color: #030712; text-decoration: none; border: none; background: none; cursor: pointer; font-size: 14px;">
                                    <i class="dripicons-document-edit"></i> Edit
                                </button>
                                <div style="border-top: 1px solid #E5E7EB; margin: 4px 0;"></div>
                                {{ Form::open(['route' => ['warehouse.destroy', $warehouse->id], 'method' => 'DELETE', 'style' => 'margin: 0;'] ) }}
                                <button type="submit" class="btn btn-link" onclick="return confirmDelete()" style="display: block; width: 100%; padding: 8px 12px; text-align: left; color: #d54033; text-decoration: none; border: none; background: none; cursor: pointer; font-size: 14px;">
                                    <i class="dripicons-trash"></i> Delete
                                </button>
                                {{ Form::close() }}
                            </div>
                        </div>
                    </div>
                    <!-- Bottom Part -->
                    <div style="display: flex; padding: 16px; flex-direction: column; align-items: flex-start; gap: 16px; align-self: stretch; border-top: 1px solid var(--border-normal-100, #EFEFEF);">
                        <div style="align-self: stretch;">
                            <div style="align-self: stretch; color: var(--text-normal-600, #707070); font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.14px; margin-bottom: 4px;">Phone Number</div>
                            <div style="align-self: stretch; color: var(--Primary-500---Base, #2D71F8); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.16px;">{{ $warehouse->phone }}</div>
                        </div>
                        <div style="display: flex; align-items: flex-start; gap: 16px; align-self: stretch;">
                            <div style="flex: 1;">
                                <div style="align-self: stretch; color: var(--text-normal-600, #707070); font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.14px; margin-bottom: 4px;"># of Products</div>
                                <div style="align-self: stretch; color: var(--Primary-500---Base, #2D71F8); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.16px;">{{ number_format($number_of_product) }}</div>
                            </div>
                            <div style="flex: 1;">
                                <div style="align-self: stretch; color: var(--text-normal-600, #707070); font-family: Geist, sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.14px; margin-bottom: 4px;"># of Stock</div>
                                <div style="align-self: stretch; color: var(--Primary-500---Base, #2D71F8); font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 600; line-height: 150%; letter-spacing: -0.16px;">{{ number_format($stock_qty) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Financial Settings Tab Content -->
        <div id="financial-content" style="display: none; font-family: Geist, 'Inter', sans-serif !important;">
            <div style="padding: 20px;">
                <div style="display: flex; flex-direction: column; gap: 16px; align-self: stretch;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; align-self: stretch;">
                        <div style="display: flex; flex-direction: column; gap: 4px;">
                            <div style="color: #030712; font-size: 24px; font-weight: 500; line-height: 120%; font-family: Geist, 'Inter', sans-serif !important;">Currencies Used</div>
                            <div style="color: #6A7282; font-size: 14px; font-weight: 400; line-height: 150%; font-family: Geist, 'Inter', sans-serif !important;">List of currency options that you can use</div>
                        </div>
                        <div style="display: flex; gap: 12px; align-items: center;">
                            <div style="display: flex; align-items: center; gap: 8px; padding: 10px 12px; border: 1px solid #E5E7EB; border-radius: 10px; background: #FFF; box-shadow: 0 1.5px 0.5px rgba(255,255,255,0.3) inset;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="width: 16px; height: 16px;">
                                    <circle cx="7.37575" cy="7.37593" r="4.70796" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13.3389 13.3395L10.7045 10.7051" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <input type="text" placeholder="Search by name or ID" style="border: none; outline: none; font-size: 14px; color: #99A1AF; background: transparent; min-width: 220px; font-family: Geist, 'Inter', sans-serif !important;">
                            </div>
                            <button type="button" id="financial-export-print-btn" style="display: flex; align-items: center; gap: 8px; height: 40px; padding: 0 14px; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1.5px 0.5px rgba(255,255,255,0.3) inset; cursor: pointer;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px;">
                                    <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span style="font-size: 14px; font-weight: 500; color: #030712; font-family: Geist, 'Inter', sans-serif !important;">Export/Print List</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="width: 16px; height: 16px;">
                                    <path d="M4 6L8 10L12 6" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 16px; width: 100%;">
                        <div style="text-decoration: none; cursor: pointer;" data-toggle="modal" data-target="#addCurrencyModal">
                            <div style="display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 8px; height: 120px; border: 1px dashed #AAC7FF; border-radius: 12px; background: #F7FAFF; color: #2D71F8; cursor: pointer;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                    <path d="M16 6.66699V25.3337" stroke="#2D71F8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M6.66663 16H25.3333" stroke="#2D71F8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <div style="font-size: 14px; font-weight: 500; font-family: Geist, 'Inter', sans-serif !important;">Add new currency</div>
                            </div>
                        </div>

                        @foreach($currencies as $currency)
                        <div class="currency-card" data-id="{{$currency->id}}" style="display: flex; flex-direction: column; gap: 8px; padding: 16px; border: 1px solid #E5E7EB; border-radius: 12px; background: #FFF; box-shadow: 0 1px 1px rgba(16, 24, 40, 0.05); font-family: Geist, 'Inter', sans-serif !important;">
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                <div style="font-size: 16px; font-weight: 600; color: #030712; line-height: 140%; font-family: Geist, 'Inter', sans-serif !important;">{{ $currency->name }} / {{ $currency->code }}</div>
                                <div style="display: flex; align-items: center; gap: 8px; position: relative;">
                                    @if(isset($general_setting) && $general_setting->currency == $currency->id)
                                    <span style="padding: 2px 8px; border-radius: 999px; border: 1px solid #2D71F8; background: #DBE8FE; color: #2D71F8; font-size: 11px; font-weight: 600; line-height: 150%; font-family: Geist, 'Inter', sans-serif !important;">Default</span>
                                    @endif
                                    <div class="currency-more-options" style="display: flex; width: 16px; height: 16px; padding: 0 3.665px; justify-content: center; align-items: center; cursor: pointer; position: relative;">
                                        <span style="color: #707070; font-size: 20px; line-height: 20px;">•••</span>
                                        <!-- Dropdown Menu -->
                                        <div class="currency-dropdown-menu" style="display: none; position: absolute; top: 100%; right: 0; background: white; border: 1px solid #E5E7EB; border-radius: 6px; box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); z-index: 1000; min-width: 150px; margin-top: 4px; font-family: Geist, 'Inter', sans-serif !important;">
                                            <button type="button" data-id="{{$currency->id}}" data-name="{{$currency->name}}" data-code="{{$currency->code}}" data-exchange_rate="{{$currency->exchange_rate}}" class="open-EditCurrencyDialog btn btn-link" style="display: block; width: 100%; padding: 8px 12px; text-align: left; color: #030712; text-decoration: none; border: none; background: none; cursor: pointer; font-size: 14px; font-family: Geist, 'Inter', sans-serif !important;">
                                                <i class="dripicons-document-edit"></i> Edit
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div style="color: #6A7282; font-size: 14px; font-weight: 500; line-height: 150%; font-family: Geist, 'Inter', sans-serif !important;">Exchange Rate 1:{{ rtrim(rtrim(number_format($currency->exchange_rate, 4, '.', ''), '0'), '.') }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div style="padding: 20px 20px 0;">
                <div style="display: flex; flex-direction: column; gap: 16px; align-self: stretch;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; align-self: stretch;">
                        <div style="display: flex; flex-direction: column; gap: 4px;">
                            <div style="color: #030712; font-size: 24px; font-weight: 500; line-height: 120%; font-family: Geist, 'Inter', sans-serif !important;">Tax Configuration</div>
                            <div style="color: #6A7282; font-size: 14px; font-weight: 400; line-height: 150%; font-family: Geist, 'Inter', sans-serif !important;">Manage tax rates available across invoices and POS</div>
                        </div>
                        <div style="display: flex; gap: 12px; align-items: center;">
                            <button type="button" onclick="window.location='{{ route('tax.index') }}';" style="display: flex; align-items: center; gap: 8px; height: 40px; padding: 0 14px; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1.5px 0.5px rgba(255,255,255,0.3) inset; cursor: pointer; text-decoration: none;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px;">
                                    <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span style="font-size: 14px; font-weight: 500; color: #030712; font-family: Geist, 'Inter', sans-serif !important;">Manage Taxes</span>
                            </button>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 16px; width: 100%;">
                        <div style="text-decoration: none; cursor: pointer;" data-toggle="modal" data-target="#addTaxModal">
                            <div style="display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 8px; height: 120px; border: 1px dashed #AAC7FF; border-radius: 12px; background: #F7FAFF; color: #2D71F8; cursor: pointer;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                    <path d="M16 6.66699V25.3337" stroke="#2D71F8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M6.66663 16H25.3333" stroke="#2D71F8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <div style="font-size: 14px; font-weight: 500; font-family: Geist, 'Inter', sans-serif !important;">Add new tax</div>
                            </div>
                        </div>

                        @foreach($taxes as $tax)
                        <div style="display: flex; flex-direction: column; gap: 8px; padding: 16px; border: 1px solid #E5E7EB; border-radius: 12px; background: #FFF; box-shadow: 0 1px 1px rgba(16, 24, 40, 0.05); font-family: Geist, 'Inter', sans-serif !important;">
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                <div style="font-size: 16px; font-weight: 600; color: #030712; line-height: 140%; font-family: Geist, 'Inter', sans-serif !important;">{{ $tax->name }}</div>
                                <span style="color: #707070; font-size: 20px; line-height: 20px; cursor: pointer;">•••</span>
                            </div>
                            <div style="color: #6A7282; font-size: 14px; font-weight: 500; line-height: 150%; font-family: Geist, 'Inter', sans-serif !important;">Rate: {{ rtrim(rtrim(number_format($tax->rate, 2, '.', ''), '0'), '.') }}%</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Create Modal -->
<div id="createModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
  <div role="document" class="modal-dialog" style="display: flex; align-items: center; justify-content: center; min-height: calc(100% - 1rem); margin: auto;">
    <div class="modal-content" style="display: flex; width: 656px; flex-direction: column; align-items: flex-start; flex-shrink: 0; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); margin: auto; font-family: 'Geist', 'Inter', sans-serif;">
        {!! Form::open(['route' => 'warehouse.store', 'method' => 'post', 'style' => 'display: flex; flex-direction: column; width: 100%;']) !!}
      <div class="modal-header" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB); width: 100%;">
        <h5 id="exampleModalLabel" class="modal-title" style="flex: 1 0 0; color: var(--Greyscale-900, #030712); font-family: Geist; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px; margin: 0;">Add Location</h5>
        <button type="button" id="close-modal-btn" data-dismiss="modal" aria-label="Close" class="close" style="width: 20px; height: 20px; aspect-ratio: 1/1; border: none; background: none; padding: 0; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10; position: relative;">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="pointer-events: none;">
            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
      </div>
      <div class="modal-body" style="width: 100%;">
          <div class="form-group" style="display: flex; height: 75px; flex-direction: column; align-items: flex-start; gap: 6px; align-self: stretch;">
            <label style="display: flex; height: 21px; flex-direction: column; justify-content: center; flex-shrink: 0; align-self: stretch; color: var(--Greyscale-900, #030712); font-family: 'Public Sans'; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px; margin: 0;">Location Name*</label>
            <input type="text" placeholder="Enter location name" name="name" required="required" class="form-control" style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 12px; flex-shrink: 0; align-self: stretch; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); flex: 1 0 0; color: var(--Greyscale-400, #6A7282); font-family: Geist; font-size: 16px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.16px;">
          </div>
          <div class="form-group" style="display: flex; height: 75px; flex-direction: column; align-items: flex-start; gap: 6px; align-self: stretch;">
            <label style="display: flex; height: 21px; flex-direction: column; justify-content: center; flex-shrink: 0; align-self: stretch; color: var(--Greyscale-900, #030712); font-family: 'Public Sans'; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px; margin: 0;">{{__('db.Phone Number')}} *</label>
            <input type="text" name="phone" placeholder="Enter phone number" class="form-control" required style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 12px; flex-shrink: 0; align-self: stretch; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); flex: 1 0 0; color: var(--Greyscale-400, #6A7282); font-family: Geist; font-size: 16px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.16px;">
          </div>
          <div class="form-group" style="display: flex; height: 75px; flex-direction: column; align-items: flex-start; gap: 6px; align-self: stretch;">
            <label style="display: flex; height: 21px; flex-direction: column; justify-content: center; flex-shrink: 0; align-self: stretch; color: var(--Greyscale-900, #030712); font-family: 'Public Sans'; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px; margin: 0;">{{__('db.Email')}}</label>
            <input type="email" name="email" placeholder="Enter email address" class="form-control" style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 12px; flex-shrink: 0; align-self: stretch; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); flex: 1 0 0; color: var(--Greyscale-400, #6A7282); font-family: Geist; font-size: 16px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.16px;">
          </div>
          <div class="form-group" style="display: flex; flex-direction: column; align-items: flex-start; gap: 6px; align-self: stretch;">
            <label style="display: flex; height: 21px; flex-direction: column; justify-content: center; flex-shrink: 0; align-self: stretch; color: var(--Greyscale-900, #030712); font-family: 'Public Sans'; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px; margin: 0;">{{__('db.Address')}} *</label>
            <textarea required class="form-control" rows="3" name="address" placeholder="Enter address" style="display: flex; min-height: 48px; padding: 8px 12px; align-items: flex-start; gap: 12px; flex-shrink: 0; align-self: stretch; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); color: var(--Greyscale-400, #6A7282); font-family: Geist; font-size: 16px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.16px; resize: vertical;"></textarea>
          </div>
      </div>
      <div class="modal-footer" style="display: flex; padding: 24px; align-items: flex-start; gap: 16px; align-self: stretch; border-top: 1px solid var(--border-normal-100, #EFEFEF); width: 100%;">
        <button type="submit" id="submit-location-btn" style="display: flex; height: 48px; padding: 0 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30)); background: var(--Greyscale-200, #D1D5DC); box-shadow: 0 0 0 1px #D1D5DC, 0 0 0 2px #BFC3CA, 0 5px 2px 0 rgba(16, 24, 40, 0.05); color: var(--Greyscale-0, #FFF); text-align: center; font-family: Geist; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px; border: none; cursor: pointer;">Add New Location</button>
      </div>
      {{ Form::close() }}
    </div>
  </div>
</div>

<!-- Import Modal -->
<div id="importWarehouse" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left" style="z-index: 1050; font-family: Geist">
  <div role="document" class="modal-dialog" style="display: flex; align-items: center; justify-content: center; min-height: calc(100% - 1rem); margin: auto; z-index: 1051; position: relative;">
    <div class="modal-content" style="display: flex; width: 656px; flex-direction: column; align-items: flex-start; flex-shrink: 0; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); margin: auto; z-index: 1052; position: relative; font-family: 'Geist', 'Inter', sans-serif;">
        {!! Form::open(['route' => 'warehouse.import', 'method' => 'post', 'files' => true, 'style' => 'display: flex; flex-direction: column; width: 100%;']) !!}
      <div class="modal-header" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB); width: 100%;">
        <h5 id="exampleModalLabel" class="modal-title" style="flex: 1 0 0; color: var(--Greyscale-900, #030712); font-family: Geist; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px; margin: 0;">{{__('db.Import Warehouse')}}</h5>
        <button type="button" id="close-import-modal-btn" data-dismiss="modal" aria-label="Close" class="close" style="width: 20px; height: 20px; aspect-ratio: 1/1; border: none; background: none; padding: 0; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10; position: relative;">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="pointer-events: none;">
            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
      </div>
      <div class="modal-body" style="display: flex; padding: 24px; flex-direction: column; align-items: flex-start; gap: 24px; align-self: stretch;">
        <!-- Upload Section -->
        <div style="display: flex; padding: 16px 24px 16px 16px; align-items: center; gap: 16px; align-self: stretch; border-radius: 16px; border: 1px solid var(--Greyscale-100, #E5E7EB); box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);">
          <div style="display: flex; width: 64px; padding: 16px; flex-direction: column; justify-content: center; align-items: center; align-self: stretch; aspect-ratio: 1/1; border-radius: 8px; background: var(--Greyscale-50, #F3F4F6);">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
              <path d="M28 6H4C3.73478 6 3.48043 6.10536 3.29289 6.29289C3.10536 6.48043 3 6.73478 3 7V24C3 24.5304 3.21071 25.0391 3.58579 25.4142C3.96086 25.7893 4.46957 26 5 26H27C27.5304 26 28.0391 25.7893 28.4142 25.4142C28.7893 25.0391 29 24.5304 29 24V7C29 6.73478 28.8946 6.48043 28.7071 6.29289C28.5196 6.10536 28.2652 6 28 6ZM5 14H10V18H5V14ZM12 14H27V18H12V14ZM27 8V12H5V8H27ZM5 20H10V24H5V20ZM27 24H12V20H27V24Z" fill="#707070"/>
            </svg>
          </div>
          <div style="display: flex; align-items: center; gap: 16px; flex: 1 0 0;">
            <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 4px; flex: 1 0 0;">
              <div style="color: var(--Greyscale-800, #161924); font-family: Geist; font-size: 16px; font-style: normal; font-weight: 500; line-height: 150%; letter-spacing: -0.16px;" id="file-name-display">Upload CSV file</div>
              <div style="width: 233px; color: var(--Greyscale-600, #5A5C66); font-family: Geist; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">Formats allowed is .CSV</div>
            </div>
            <label for="csv-file-input" style="display: flex; height: 36px; padding: 0 16px; justify-content: center; align-items: center; gap: 8px; border-radius: 9px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset; color: var(--Greyscale-900, #030712); text-align: center; font-family: Geist; font-size: 12px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.12px; cursor: pointer;">
              Upload
              {{Form::file('file', array('id' => 'csv-file-input', 'class' => 'form-control','required', 'style' => 'display: none;', 'accept' => '.csv'))}}
            </label>
          </div>
        </div>
        
        <!-- Instructions Section -->
        <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 8px; align-self: stretch;">
          <div style="display: flex; width: 584px; height: 21px; flex-direction: column; justify-content: center; color: var(--Greyscale-70, #434343); font-family: Geist; font-size: 16px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.32px;">File formatting instructions</div>
          <ul style="align-self: stretch; color: var(--Greyscale-400, #6A7282); font-family: Inter; font-size: 14px; font-style: normal; font-weight: 400; line-height: 150%; padding-left: 20px; margin: 0;">
            <li>The correct column order is (name*, phone, email, address*, city*, state, postal_code, country)</li>
            <li>Download and modify the sample file below to make sure the .CSV file meet the requirements</li>
          </ul>
        </div>
      </div>
      <div class="modal-footer" style="display: flex; padding: 24px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 24px; align-self: stretch; border-top: 1px solid var(--Greyscale-100, #E5E7EB);">
        <div style="display: flex; gap: 16px; align-self: stretch;">
          <button type="submit" id="submit-import-btn" style="display: flex; height: 48px; padding: 0 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30)); background: var(--Primary-500---Base, #2D71F8); box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05); color: var(--Greyscale-0, #FFF); text-align: center; font-family: Geist; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px; border: none; cursor: pointer;">Import CSV</button>
          <a href="sample_file/sample_warehouse.csv" style="display: flex; height: 48px; padding: 0 24px; justify-content: center; align-items: center; gap: 8px; align-self: stretch; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset; text-decoration: none; cursor: pointer;">
            <div style="display: flex; width: 20px; height: 20px; justify-content: center; align-items: center;">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px; flex-shrink: 0;">
                <path d="M10.0002 14.1667V2.5" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M16.6668 17.5007H3.3335" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
            <span style="color: var(--Greyscale-900, #030712); text-align: center; font-family: Geist; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">Download Sample CSV</span>
          </a>
        </div>
      </div>
      {{ Form::close() }}
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true" class="modal fade text-left">
  <div role="document" class="modal-dialog" style="display: flex; align-items: center; justify-content: center; min-height: calc(100% - 1rem); margin: auto;">
    <div class="modal-content" style="display: flex; width: 656px; flex-direction: column; align-items: flex-start; flex-shrink: 0; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); margin: auto; font-family: 'Geist', 'Inter', sans-serif;">
        {!! Form::open(['route' => ['warehouse.update',1], 'method' => 'put', 'style' => 'display: flex; flex-direction: column; width: 100%;']) !!}
      <div class="modal-header" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB); width: 100%;">
        <h5 id="editModalLabel" class="modal-title" style="flex: 1 0 0; color: var(--Greyscale-900, #030712); font-family: Geist; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px; margin: 0;">Update Location</h5>
        <button type="button" id="close-edit-modal-btn" data-dismiss="modal" aria-label="Close" class="close" style="width: 20px; height: 20px; aspect-ratio: 1/1; border: none; background: none; padding: 0; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10; position: relative;">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="pointer-events: none;">
            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
      </div>
      <div class="modal-body" style="width: 100%;">
          <input type="hidden" name="warehouse_id">
          <div class="form-group" style="display: flex; height: 75px; flex-direction: column; align-items: flex-start; gap: 6px; align-self: stretch;">
            <label style="display: flex; height: 21px; flex-direction: column; justify-content: center; flex-shrink: 0; align-self: stretch; color: var(--Greyscale-900, #030712); font-family: 'Public Sans'; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px; margin: 0;">Location Name*</label>
            <input type="text" placeholder="Enter location name" name="name" required="required" class="form-control" style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 12px; flex-shrink: 0; align-self: stretch; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); flex: 1 0 0; color: var(--Greyscale-400, #6A7282); font-family: Geist; font-size: 16px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.16px;">
          </div>
          <div class="form-group" style="display: flex; height: 75px; flex-direction: column; align-items: flex-start; gap: 6px; align-self: stretch;">
            <label style="display: flex; height: 21px; flex-direction: column; justify-content: center; flex-shrink: 0; align-self: stretch; color: var(--Greyscale-900, #030712); font-family: 'Public Sans'; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px; margin: 0;">{{__('db.Phone Number')}} *</label>
            <input type="text" name="phone" placeholder="Enter phone number" class="form-control" required style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 12px; flex-shrink: 0; align-self: stretch; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); flex: 1 0 0; color: var(--Greyscale-400, #6A7282); font-family: Geist; font-size: 16px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.16px;">
          </div>
          <div class="form-group" style="display: flex; height: 75px; flex-direction: column; align-items: flex-start; gap: 6px; align-self: stretch;">
            <label style="display: flex; height: 21px; flex-direction: column; justify-content: center; flex-shrink: 0; align-self: stretch; color: var(--Greyscale-900, #030712); font-family: 'Public Sans'; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px; margin: 0;">{{__('db.Email')}}</label>
            <input type="email" name="email" placeholder="Enter email address" class="form-control" style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 12px; flex-shrink: 0; align-self: stretch; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); flex: 1 0 0; color: var(--Greyscale-400, #6A7282); font-family: Geist; font-size: 16px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.16px;">
          </div>
          <div class="form-group" style="display: flex; flex-direction: column; align-items: flex-start; gap: 6px; align-self: stretch;">
            <label style="display: flex; height: 21px; flex-direction: column; justify-content: center; flex-shrink: 0; align-self: stretch; color: var(--Greyscale-900, #030712); font-family: 'Public Sans'; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px; margin: 0;">{{__('db.Address')}} *</label>
            <textarea required class="form-control" rows="3" name="address" placeholder="Enter address" style="display: flex; min-height: 48px; padding: 8px 12px; align-items: flex-start; gap: 12px; flex-shrink: 0; align-self: stretch; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); color: var(--Greyscale-400, #6A7282); font-family: Geist; font-size: 16px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.16px; resize: vertical;"></textarea>
          </div>
      </div>
      <div class="modal-footer" style="display: flex; padding: 24px; align-items: flex-start; gap: 16px; align-self: stretch; border-top: 1px solid var(--border-normal-100, #EFEFEF); width: 100%;">
        <button type="submit" id="submit-edit-btn" style="display: flex; height: 48px; padding: 0 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30)); background: var(--Primary-500---Base, #2D71F8); box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05); color: var(--Greyscale-0, #FFF); text-align: center; font-family: Geist; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px; border: none; cursor: pointer;">Update Location</button>
      </div>
      {{ Form::close() }}
    </div>
  </div>
</div>

<!-- Currency Edit Modal -->
<div id="editCurrencyModal" tabindex="-1" role="dialog" aria-labelledby="editCurrencyModalLabel" aria-hidden="true" class="modal fade text-left">
  <div role="document" class="modal-dialog" style="display: flex; align-items: center; justify-content: center; min-height: calc(100% - 1rem); margin: auto;">
    <div class="modal-content" style="display: flex; width: 656px; flex-direction: column; align-items: flex-start; flex-shrink: 0; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); margin: auto; font-family: 'Geist', 'Inter', sans-serif;">
        {!! Form::open(['route' => ['currency.update',1], 'method' => 'put', 'style' => 'display: flex; flex-direction: column; width: 100%;']) !!}
      <div class="modal-header" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB); width: 100%;">
        <h5 id="editCurrencyModalLabel" class="modal-title" style="flex: 1 0 0; color: var(--Greyscale-900, #030712); font-family: Geist; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px; margin: 0;">Update Currency</h5>
        <button type="button" id="close-edit-currency-modal-btn" data-dismiss="modal" aria-label="Close" class="close" style="width: 20px; height: 20px; aspect-ratio: 1/1; border: none; background: none; padding: 0; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10; position: relative;">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="pointer-events: none;">
            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
      </div>
      <div class="modal-body" style="width: 100%;">
          <input type="hidden" name="currency_id">
          <div class="form-group" style="display: flex; height: 75px; flex-direction: column; align-items: flex-start; gap: 6px; align-self: stretch;">
            <label style="display: flex; height: 21px; flex-direction: column; justify-content: center; flex-shrink: 0; align-self: stretch; color: var(--Greyscale-900, #030712); font-family: 'Public Sans'; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px; margin: 0;">{{__('db.name')}} *</label>
            <input type="text" placeholder="Type currency name" name="name" required="required" class="form-control" style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 12px; flex-shrink: 0; align-self: stretch; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); flex: 1 0 0; color: var(--Greyscale-400, #6A7282); font-family: Geist; font-size: 16px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.16px;">
          </div>
          <div class="form-group" style="display: flex; height: 75px; flex-direction: column; align-items: flex-start; gap: 6px; align-self: stretch;">
            <label style="display: flex; height: 21px; flex-direction: column; justify-content: center; flex-shrink: 0; align-self: stretch; color: var(--Greyscale-900, #030712); font-family: 'Public Sans'; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px; margin: 0;">{{__('db.Code')}} *</label>
            <input type="text" name="code" placeholder="Type currency code" class="form-control" required style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 12px; flex-shrink: 0; align-self: stretch; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); flex: 1 0 0; color: var(--Greyscale-400, #6A7282); font-family: Geist; font-size: 16px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.16px;">
          </div>
          <div class="form-group" style="display: flex; height: 75px; flex-direction: column; align-items: flex-start; gap: 6px; align-self: stretch;">
            <label style="display: flex; flex-direction: row; align-items: center; gap: 4px; flex-shrink: 0; align-self: stretch; overflow: hidden; color: var(--Greyscale-900, #030712); text-overflow: ellipsis; font-family: Geist; font-size: 16px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.32px; margin: 0;">{{__('db.Exchange Rate')}} * <i class="dripicons-question" data-toggle="tooltip" title="{{__('db.If this is your default currency, the exchange rate must be 1')}}" style="cursor: help; flex-shrink: 0;"></i></label>
            <input type="text" name="exchange_rate" id="edit_currency_exchange_rate" placeholder="Type exchange rate" class="form-control" required style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 12px; flex-shrink: 0; align-self: stretch; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); flex: 1 0 0; color: var(--Greyscale-400, #6A7282); font-family: Geist; font-size: 16px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.16px;">
          </div>
      </div>
      <div class="modal-footer" style="display: flex; padding: 24px; align-items: flex-start; gap: 16px; align-self: stretch; border-top: 1px solid var(--border-normal-100, #EFEFEF); width: 100%;">
        <button type="submit" id="submit-edit-currency-btn" style="display: flex; height: 48px; padding: 0 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30)); background: var(--Primary-500---Base, #2D71F8); box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05); color: var(--Greyscale-0, #FFF); text-align: center; font-family: Geist; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px; border: none; cursor: pointer;">Update Currency</button>
      </div>
      {{ Form::close() }}
    </div>
  </div>
</div>

<!-- Add Tax Modal -->
<div id="addTaxModal" tabindex="-1" role="dialog" aria-labelledby="addTaxModalLabel" aria-hidden="true" class="modal fade text-left">
  <div role="document" class="modal-dialog" style="display: flex; align-items: center; justify-content: center; min-height: calc(100% - 1rem); margin: auto;">
    <div class="modal-content" style="display: flex; width: 656px; flex-direction: column; align-items: flex-start; flex-shrink: 0; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); margin: auto; font-family: 'Geist', 'Inter', sans-serif;">
        {!! Form::open(['route' => 'tax.store', 'method' => 'post', 'id' => 'add-tax-form', 'style' => 'display: flex; flex-direction: column; width: 100%;']) !!}
      <div class="modal-header" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB); width: 100%;">
        <h5 id="addTaxModalLabel" class="modal-title" style="flex: 1 0 0; color: var(--Greyscale-900, #030712); font-family: Geist; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px; margin: 0;">{{__('db.Add Tax')}}</h5>
        <button type="button" id="close-tax-modal-btn" data-dismiss="modal" aria-label="Close" class="close" style="width: 20px; height: 20px; aspect-ratio: 1/1; border: none; background: none; padding: 0; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10; position: relative;">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="pointer-events: none;">
            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
      </div>
      <div class="modal-body" style="width: 100%; padding: 24px;">
          <p class="italic" style="color: #6A7282; font-size: 12px; margin-bottom: 20px; font-family: Geist, 'Inter', sans-serif;"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
          <div class="form-group" style="display: flex; height: 75px; flex-direction: column; align-items: flex-start; gap: 6px; align-self: stretch; margin-bottom: 20px;">
            <label style="display: flex; height: 21px; flex-direction: column; justify-content: center; flex-shrink: 0; align-self: stretch; color: var(--Greyscale-900, #030712); font-family: 'Public Sans'; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px; margin: 0;">{{__('db.Tax Name')}} *</label>
            {{Form::text('name',null,array('required' => 'required', 'class' => 'form-control', 'placeholder' => __('db.Type tax name'), 'style' => 'display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 12px; flex-shrink: 0; align-self: stretch; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); flex: 1 0 0; color: var(--Greyscale-400, #6A7282); font-family: Geist; font-size: 16px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.16px;'))}}
          </div>
          <div class="form-group" style="display: flex; height: 75px; flex-direction: column; align-items: flex-start; gap: 6px; align-self: stretch; margin-bottom: 20px;">
            <label style="display: flex; height: 21px; flex-direction: column; justify-content: center; flex-shrink: 0; align-self: stretch; color: var(--Greyscale-900, #030712); font-family: 'Public Sans'; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px; margin: 0;">{{__('db.Rate')}}(%) *</label>
            {{Form::number('rate',null,array('required' => 'required', 'class' => 'form-control', 'step' => 'any', 'placeholder' => __('db.Type tax rate'), 'style' => 'display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 12px; flex-shrink: 0; align-self: stretch; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); flex: 1 0 0; color: var(--Greyscale-400, #6A7282); font-family: Geist; font-size: 16px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.16px;'))}}
          </div>
      </div>
      <div class="modal-footer" style="display: flex; padding: 24px; align-items: flex-start; gap: 16px; align-self: stretch; border-top: 1px solid var(--border-normal-100, #EFEFEF); width: 100%;">
        <button type="submit" id="submit-tax-btn" style="display: flex; height: 48px; padding: 0 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30)); background: var(--Greyscale-200, #D1D5DC); box-shadow: 0 0 0 1px #D1D5DC, 0 0 0 2px #BFC3CA, 0 5px 2px 0 rgba(16, 24, 40, 0.05); color: var(--Greyscale-0, #FFF); text-align: center; font-family: Geist; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px; border: none; cursor: pointer;">Submit</button>
      </div>
      {{ Form::close() }}
    </div>
  </div>
</div>

<!-- Add Currency Modal -->
<div id="addCurrencyModal" tabindex="-1" role="dialog" aria-labelledby="addCurrencyModalLabel" aria-hidden="true" class="modal fade text-left">
  <div role="document" class="modal-dialog" style="display: flex; align-items: center; justify-content: center; min-height: calc(100% - 1rem); margin: auto;">
    <div class="modal-content" style="display: flex; width: 656px; flex-direction: column; align-items: flex-start; flex-shrink: 0; border-radius: 12px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); margin: auto; font-family: 'Geist', 'Inter', sans-serif;">
        {!! Form::open(['route' => 'currency.store', 'method' => 'post', 'id' => 'add-currency-form', 'style' => 'display: flex; flex-direction: column; width: 100%;']) !!}
      <div class="modal-header" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid var(--Greyscale-100, #E5E7EB); width: 100%;">
        <h5 id="addCurrencyModalLabel" class="modal-title" style="flex: 1 0 0; color: var(--Greyscale-900, #030712); font-family: Geist; font-size: 18px; font-style: normal; font-weight: 500; line-height: 120%; letter-spacing: -0.36px; margin: 0;">{{__('db.Add Currency')}}</h5>
        <button type="button" id="close-currency-modal-btn" data-dismiss="modal" aria-label="Close" class="close" style="width: 20px; height: 20px; aspect-ratio: 1/1; border: none; background: none; padding: 0; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10; position: relative;">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="pointer-events: none;">
            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
      </div>
      <div class="modal-body" style="width: 100%; padding: 24px;">
          <p class="italic" style="color: #6A7282; font-size: 12px; margin-bottom: 20px; font-family: Geist, 'Inter', sans-serif;"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
          <div class="form-group" style="display: flex; height: 75px; flex-direction: column; align-items: flex-start; gap: 6px; align-self: stretch; margin-bottom: 20px;">
            <label style="display: flex; height: 21px; flex-direction: column; justify-content: center; flex-shrink: 0; align-self: stretch; color: var(--Greyscale-900, #030712); font-family: 'Public Sans'; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px; margin: 0;">{{__('db.name')}} *</label>
            <input type="text" placeholder="Type currency name" name="name" required="required" class="form-control" style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 12px; flex-shrink: 0; align-self: stretch; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); flex: 1 0 0; color: var(--Greyscale-400, #6A7282); font-family: Geist; font-size: 16px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.16px;">
          </div>
          <div class="form-group" style="display: flex; height: 75px; flex-direction: column; align-items: flex-start; gap: 6px; align-self: stretch; margin-bottom: 20px;">
            <label style="display: flex; height: 21px; flex-direction: column; justify-content: center; flex-shrink: 0; align-self: stretch; color: var(--Greyscale-900, #030712); font-family: 'Public Sans'; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px; margin: 0;">{{__('db.Code')}} *</label>
            <input type="text" name="code" placeholder="Type currency code" class="form-control" required style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 12px; flex-shrink: 0; align-self: stretch; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); flex: 1 0 0; color: var(--Greyscale-400, #6A7282); font-family: Geist; font-size: 16px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.16px;">
          </div>
          <div class="form-group" style="display: flex; height: 75px; flex-direction: column; align-items: flex-start; gap: 6px; align-self: stretch; margin-bottom: 20px;">
            <label style="display: flex; flex-direction: row; align-items: center; gap: 4px; flex-shrink: 0; align-self: stretch; overflow: hidden; color: var(--Greyscale-900, #030712); text-overflow: ellipsis; font-family: 'Public Sans'; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px; margin: 0;">{{__('db.Exchange Rate')}} * <i class="dripicons-question" data-toggle="tooltip" title="{{__('db.If this is your default currency, the exchange rate must be 1')}}" style="cursor: help; flex-shrink: 0;"></i></label>
            <input type="text" name="exchange_rate" placeholder="Type exchange rate" class="form-control" required style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 12px; flex-shrink: 0; align-self: stretch; border-radius: 10px; border: 1px solid var(--Greyscale-100, #E5E7EB); background: var(--Greyscale-0, #FFF); box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); flex: 1 0 0; color: var(--Greyscale-400, #6A7282); font-family: Geist; font-size: 16px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.16px;">
          </div>
      </div>
      <div class="modal-footer" style="display: flex; padding: 24px; align-items: flex-start; gap: 16px; align-self: stretch; border-top: 1px solid var(--border-normal-100, #EFEFEF); width: 100%;">
        <button type="submit" id="submit-currency-btn" style="display: flex; height: 48px; padding: 0 24px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 12px; border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30)); background: var(--Greyscale-200, #D1D5DC); box-shadow: 0 0 0 1px #D1D5DC, 0 0 0 2px #BFC3CA, 0 5px 2px 0 rgba(16, 24, 40, 0.05); color: var(--Greyscale-0, #FFF); text-align: center; font-family: Geist; font-size: 16px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.16px; border: none; cursor: pointer;">Submikey: t</button>
      </div>
      {{ Form::close() }}
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script type="text/javascript">
    $(document).ready(function() {
        console.log('Business settings page loaded');
        console.log('jQuery version:', $.fn.jquery);
        console.log('Edit buttons found:', $('.open-EditWarehouseDialog').length);
        console.log('Dropdown menus found:', $('.warehouse-dropdown-menu').length);
        console.log('More options buttons found:', $('.warehouse-more-options').length);
        
        $("ul#setting").siblings('a').attr('aria-expanded','true');
        $("ul#setting").addClass("show");
        $("ul#setting #business-setting-menu").addClass("active");
        
        // Initialize modal with backdrop click enabled
        $('#createModal').modal({
            backdrop: true,
            keyboard: true,
            show: false
        });
        
        // Handle close button click - ensure it works
        $(document).on('click', '#close-modal-btn', function(e) {
            console.log('Close button clicked');
            $('#createModal').modal('hide');
        });
        
        // Fallback handler for direct clicks
        $('#close-modal-btn').click(function(e) {
            console.log('Close button clicked (fallback)');
            $('#createModal').modal('hide');
        });
        
        // Also handle when modal is shown - reattach handlers
        $('#createModal').on('shown.bs.modal', function() {
            $('#close-modal-btn').off('click').on('click', function(e) {
                console.log('Close button clicked (after modal shown)');
                $('#createModal').modal('hide');
            });
        });
        
        // Handle backdrop click to close modal
        $('#createModal').on('click', function(e) {
            if ($(e.target).hasClass('modal') || $(e.target).hasClass('modal-dialog')) {
                $('#createModal').modal('hide');
            }
        });
        
        // Prevent modal content clicks from closing the modal
        $('#createModal .modal-content').on('click', function(e) {
            e.stopPropagation();
        });
        
        // Initialize import modal with backdrop click enabled
        $('#importWarehouse').modal({
            backdrop: true,
            keyboard: true,
            show: false
        });
        
        // Handle import modal close button click
        $(document).on('click', '#close-import-modal-btn', function(e) {
            console.log('Import close button clicked');
            $('#importWarehouse').modal('hide');
        });
        
        // Fallback handler for direct clicks
        $('#close-import-modal-btn').click(function(e) {
            console.log('Import close button clicked (fallback)');
            $('#importWarehouse').modal('hide');
        });
        
        // Also handle when import modal is shown - reattach handlers
        $('#importWarehouse').on('shown.bs.modal', function() {
            $('#close-import-modal-btn').off('click').on('click', function(e) {
                console.log('Import close button clicked (after modal shown)');
                $('#importWarehouse').modal('hide');
            });
        });
        
        // Handle backdrop click to close import modal
        $('#importWarehouse').on('click', function(e) {
            if ($(e.target).hasClass('modal') || $(e.target).hasClass('modal-dialog')) {
                $('#importWarehouse').modal('hide');
            }
        });
        
        // Prevent import modal content clicks from closing the modal
        $('#importWarehouse .modal-content').on('click', function(e) {
            e.stopPropagation();
        });
        
        // Handle file input change to update display
        $(document).on('change', '#csv-file-input', function(e) {
            var fileName = this.files[0] ? this.files[0].name : 'Upload CSV file';
            $('#file-name-display').text(fileName);
        });
        
        // Reset file display when import modal is closed
        $('#importWarehouse').on('hidden.bs.modal', function () {
            $('#file-name-display').text('Upload CSV file');
            $('#csv-file-input').val('');
        });
        
        // Handle Add Location button click - multiple event handlers for reliability
        $(document).on('click', '#add-location-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Add Location button clicked');
            $('#createModal').modal('show');
            return false;
        });
        
        // Also handle with direct click
        $('#add-location-btn').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Add Location button clicked (direct)');
            $('#createModal').modal('show');
            return false;
        });
        
        // Handle Import CSV button click - multiple event handlers for reliability
        $(document).on('click', '#import-csv-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Import CSV button clicked');
            $('#importWarehouse').modal('show');
            return false;
        });
        
        // Also handle with direct click
        $('#import-csv-btn').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Import CSV button clicked (direct)');
            $('#importWarehouse').modal('show');
            return false;
        });
        
        // Debug: Check if modals exist
        console.log('createModal exists:', $('#createModal').length > 0);
        console.log('importWarehouse exists:', $('#importWarehouse').length > 0);
        console.log('add-location-btn exists:', $('#add-location-btn').length > 0);
        console.log('import-csv-btn exists:', $('#import-csv-btn').length > 0);
        
        // Ensure Bootstrap modal is available
        if (typeof $.fn.modal === 'undefined') {
            console.error('Bootstrap modal plugin not loaded!');
        } else {
            console.log('Bootstrap modal plugin is loaded');
        }
        
        // Test modal opening directly
        window.testOpenCreateModal = function() {
            console.log('Testing createModal.open()');
            $('#createModal').modal('show');
        };
        
        window.testOpenImportModal = function() {
            console.log('Testing importWarehouse.open()');
            $('#importWarehouse').modal('show');
        };
        
        // Tab switching
        $('#store-info-tab').on('click', function() {
            $('#store-info-tab').css({
                'background': 'white',
                'box-shadow': '0px 1px 2px rgba(0, 0, 0, 0.10)',
                'outline': '1px #F5F5F5 solid',
                'color': '#030712'
            });
            $('#financial-tab').css({
                'background': 'transparent',
                'box-shadow': 'none',
                'outline': 'none',
                'color': '#303030'
            });
            $('#store-info-content').show();
            $('#financial-content').hide();
        });

        $('#financial-tab').on('click', function() {
            $('#financial-tab').css({
                'background': 'white',
                'box-shadow': '0px 1px 2px rgba(0, 0, 0, 0.10)',
                'outline': '1px #F5F5F5 solid',
                'color': '#030712'
            });
            $('#store-info-tab').css({
                'background': 'transparent',
                'box-shadow': 'none',
                'outline': 'none',
                'color': '#303030'
            });
            $('#store-info-content').hide();
            $('#financial-content').show();
        });

        // Dropdown menu toggle - more specific selector
        $(document).on('click', '.warehouse-dropdown-menu', function(e) {
            e.stopPropagation();
        });

        // Close dropdown when clicking outside
        $(document).on('click', function(e) {
            var $target = $(e.target);
            var $dropdownMenu = $target.closest('.warehouse-dropdown-menu');
            var $threeDotsContainer = $target.closest('.warehouse-card').find('> div > div:last-child');
            var $threeDotsSvg = $threeDotsContainer.find('svg');
            
            // If click is not on dropdown menu or three dots container, close all dropdowns
            if (!$dropdownMenu.length && !$threeDotsSvg.length && !$target.closest($threeDotsContainer).length) {
                $('.warehouse-dropdown-menu').hide();
            }
            // Also close currency dropdowns if not clicking on them
            var $currencyDropdown = $target.closest('.currency-dropdown-menu');
            var $currencyMoreOptions = $target.closest('.currency-more-options');
            if (!$currencyDropdown.length && !$currencyMoreOptions.length) {
                $('.currency-dropdown-menu').hide();
            }
        });

        // Toggle dropdown when clicking on three dots (more specific)
        $(document).on('click', '.warehouse-more-options', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Three dots clicked');
            
            var $container = $(this);
            var $menu = $container.find('.warehouse-dropdown-menu');
            
            console.log('Found dropdown menu:', $menu.length > 0);
            
            // Close all other dropdowns (warehouse and currency)
            $('.warehouse-dropdown-menu').not($menu).hide();
            $('.currency-dropdown-menu').hide();
            
            // Toggle this dropdown
            if ($menu.length) {
                var isVisible = $menu.is(':visible');
                console.log('Toggling dropdown, currently visible:', isVisible);
                $menu.toggle();
                console.log('Dropdown visible after toggle:', $menu.is(':visible'));
            } else {
                console.error('Dropdown menu not found in container');
            }
        });
        
        // Toggle currency dropdown when clicking on three dots
        $(document).on('click', '.currency-more-options', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Currency three dots clicked');
            
            var $container = $(this);
            var $menu = $container.find('.currency-dropdown-menu');
            
            console.log('Found currency dropdown menu:', $menu.length > 0);
            
            // Close all other dropdowns (warehouse and currency)
            $('.warehouse-dropdown-menu').hide();
            $('.currency-dropdown-menu').not($menu).hide();
            
            // Toggle this dropdown
            if ($menu.length) {
                var isVisible = $menu.is(':visible');
                console.log('Toggling currency dropdown, currently visible:', isVisible);
                $menu.toggle();
                console.log('Currency dropdown visible after toggle:', $menu.is(':visible'));
            } else {
                console.error('Currency dropdown menu not found in container');
            }
        });
        
        // Close currency dropdown when clicking outside
        $(document).on('click', function(e) {
            var $target = $(e.target);
            var $dropdownMenu = $target.closest('.currency-dropdown-menu');
            var $moreOptions = $target.closest('.currency-more-options');
            
            // If click is not on dropdown menu or more options button, close all currency dropdowns
            if (!$dropdownMenu.length && !$moreOptions.length) {
                $('.currency-dropdown-menu').hide();
            }
        });

        // Check if Bootstrap modal is available
        if (typeof $.fn.modal === 'undefined') {
            console.error('Bootstrap modal plugin not loaded!');
        } else {
            console.log('Bootstrap modal plugin is loaded');
        }
        
        // Initialize edit modal with backdrop click enabled
        $('#editModal').modal({
            backdrop: true,
            keyboard: true,
            show: false
        });
        
        // Test function to manually show modal (for debugging)
        window.testEditModal = function() {
            console.log('Testing edit modal...');
            $('#editModal').modal('show');
        };
        
        // Handle edit modal close button click
        $(document).on('click', '#close-edit-modal-btn', function(e) {
            console.log('Edit close button clicked');
            $('#editModal').modal('hide');
        });
        
        // Handle backdrop click to close edit modal
        $('#editModal').on('click', function(e) {
            if ($(e.target).hasClass('modal') || $(e.target).hasClass('modal-dialog')) {
                $('#editModal').modal('hide');
            }
        });
        
        // Prevent edit modal content clicks from closing the modal
        $('#editModal .modal-content').on('click', function(e) {
            e.stopPropagation();
        });
        
        // Handle edit warehouse dialog
        $(document).on('click', '.open-EditWarehouseDialog', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            console.log('=== EDIT BUTTON CLICKED ===');
            console.log('Button element:', this);
            console.log('Warehouse ID:', $(this).data('id'));
            
            // Check if modal exists
            if ($('#editModal').length === 0) {
                console.error('Edit modal not found!');
                alert('Edit modal not found. Please refresh the page.');
                return;
            }
            
            // Close the dropdown menu
            $(this).closest('.warehouse-dropdown-menu').hide();
            
            // Use absolute path to avoid relative URL issues
            var id = $(this).data('id').toString();
            var url = "/warehouse/" + id + "/edit";
            
            console.log('Loading warehouse data from:', url);
            console.log('Warehouse ID:', id);

            // Clear form fields first
            $("#editModal input[name='name']").val('');
            $("#editModal input[name='phone']").val('');
            $("#editModal input[name='email']").val('');
            $("#editModal textarea[name='address']").val('');
            $("#editModal input[name='warehouse_id']").val('');

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log('Warehouse data loaded:', data);
                    
                    // Update form action with correct warehouse ID
                    var form = $('#editModal form');
                    var baseUrl = form.attr('action').replace(/\/\d+$/, '');
                    var actionUrl = baseUrl + '/' + data['id'];
                    form.attr('action', actionUrl);
                    
                    console.log('Form action updated to:', actionUrl);
                    
                    // Populate form fields
                    $("#editModal input[name='name']").val(data['name'] || '');
                    $("#editModal input[name='phone']").val(data['phone'] || '');
                    $("#editModal input[name='email']").val(data['email'] || '');
                    $("#editModal textarea[name='address']").val(data['address'] || '');
                    $("#editModal input[name='warehouse_id']").val(data['id'] || '');
                    
                    // Show the modal after data is loaded
                    console.log('Showing edit modal...');
                    
                    // Ensure modal is properly initialized
                    var $modal = $('#editModal');
                    
                    if ($modal.length === 0) {
                        console.error('Modal element not found!');
                        return;
                    }
                    
                    // Remove any existing backdrop
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open');
                    
                    // Show the modal using Bootstrap
                    try {
                        $modal.modal('show');
                        console.log('Modal show called');
                    } catch (e) {
                        console.error('Error showing modal:', e);
                        // Fallback: manually show modal
                        $modal.addClass('show').css('display', 'block');
                        $('body').addClass('modal-open');
                        $('<div class="modal-backdrop fade show"></div>').appendTo('body');
                    }
                    
                    // Verify modal is showing after a short delay
                    setTimeout(function() {
                        var isVisible = $modal.hasClass('show') && $modal.is(':visible');
                        console.log('Modal visible check:', isVisible);
                        console.log('Modal classes:', $modal.attr('class'));
                        console.log('Modal display:', $modal.css('display'));
                        
                        if (!isVisible) {
                            console.log('Modal not visible, applying manual show...');
                            $modal.addClass('show').css('display', 'block');
                            $('body').addClass('modal-open');
                            if ($('.modal-backdrop').length === 0) {
                                $('<div class="modal-backdrop fade show"></div>').appendTo('body');
                            }
                        }
                    }, 300);
                },
                error: function(xhr, status, error) {
                    console.error('Failed to load warehouse data');
                    console.error('Error:', error);
                    console.error('Status:', status);
                    console.error('Response:', xhr.responseText);
                    console.error('Status Code:', xhr.status);
                    alert('Failed to load warehouse data. Error: ' + error + '. Please check the console for details.');
                }
            });
        });
        
        // Function to check if all required fields are filled and update button color
        function checkFormFields() {
            var name = $('#createModal input[name="name"]').val().trim();
            var phone = $('#createModal input[name="phone"]').val().trim();
            var address = $('#createModal textarea[name="address"]').val().trim();
            var submitBtn = $('#submit-location-btn');
            
            if (name && phone && address) {
                // All fields filled - make button blue
                submitBtn.css({
                    'background': 'var(--Primary-500---Base, #2D71F8)',
                    'box-shadow': '0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05)'
                });
            } else {
                // Not all fields filled - make button grey
                submitBtn.css({
                    'background': 'var(--Greyscale-200, #D1D5DC)',
                    'box-shadow': '0 0 0 1px #D1D5DC, 0 0 0 2px #BFC3CA, 0 5px 2px 0 rgba(16, 24, 40, 0.05)'
                });
            }
        }
        
        // Add event listeners to form fields in create modal
        $(document).on('input', '#createModal input[name="name"], #createModal input[name="phone"], #createModal textarea[name="address"]', function() {
            checkFormFields();
        });
        
        // Check form fields when modal is shown
        $('#createModal').on('shown.bs.modal', function () {
            checkFormFields();
        });
        
        // Clear form when create modal is closed
        $('#createModal').on('hidden.bs.modal', function () {
            $(this).find('form')[0].reset();
            // Reset button to grey when modal is closed
            $('#submit-location-btn').css({
                'background': 'var(--Greyscale-200, #D1D5DC)',
                'box-shadow': '0 0 0 1px #D1D5DC, 0 0 0 2px #BFC3CA, 0 5px 2px 0 rgba(16, 24, 40, 0.05)'
            });
        });
        
        // Clear form when import modal is closed
        $('#importWarehouse').on('hidden.bs.modal', function () {
            $(this).find('form')[0].reset();
        });
        
        // Clear form when edit modal is closed
        $('#editModal').on('hidden.bs.modal', function () {
            $(this).find('form')[0].reset();
        });
        
        // Handle edit form submission via AJAX to prevent redirect
        $('#editModal form').on('submit', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            console.log('Edit form submitted');
            
            var $form = $(this);
            var formData = $form.serialize();
            var actionUrl = $form.attr('action');
            var submitBtn = $('#submit-edit-btn');
            
            // Ensure _method field is included for PUT request
            if (formData.indexOf('_method') === -1) {
                formData += '&_method=PUT';
            }
            
            // Disable submit button to prevent double submission
            submitBtn.prop('disabled', true).text('Updating...');
            
            $.ajax({
                url: actionUrl,
                type: 'POST',
                data: formData,
                success: function(response) {
                    console.log('Warehouse updated successfully');
                    
                    // Close the modal
                    $('#editModal').modal('hide');
                    
                    // Show success message (you can customize this)
                    alert('Location updated successfully!');
                    
                    // Reload the page to show updated data
                    window.location.reload();
                },
                error: function(xhr, status, error) {
                    console.error('Failed to update warehouse:', error);
                    console.error('Response:', xhr.responseText);
                    console.error('Status Code:', xhr.status);
                    
                    // Re-enable submit button
                    submitBtn.prop('disabled', false).text('Update Location');
                    
                    // Show error message
                    var errorMsg = 'Failed to update location. ';
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.message) {
                            errorMsg += xhr.responseJSON.message;
                        } else if (xhr.responseJSON.errors) {
                            var errors = [];
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errors.push(value[0]);
                            });
                            errorMsg += errors.join(', ');
                        }
                    } else if (xhr.responseText) {
                        try {
                            var response = JSON.parse(xhr.responseText);
                            if (response.message) {
                                errorMsg += response.message;
                            }
                        } catch(e) {
                            errorMsg += error;
                        }
                    } else {
                        errorMsg += error;
                    }
                    alert(errorMsg);
                }
            });
            
            return false;
        });
        
        // Initialize currency edit modal
        $('#editCurrencyModal').modal({
            backdrop: true,
            keyboard: true,
            show: false
        });
        
        // Handle currency edit modal close button click
        $(document).on('click', '#close-edit-currency-modal-btn', function(e) {
            console.log('Currency edit close button clicked');
            $('#editCurrencyModal').modal('hide');
        });
        
        // Handle backdrop click to close currency edit modal
        $('#editCurrencyModal').on('click', function(e) {
            if ($(e.target).hasClass('modal') || $(e.target).hasClass('modal-dialog')) {
                $('#editCurrencyModal').modal('hide');
            }
        });
        
        // Prevent currency edit modal content clicks from closing the modal
        $('#editCurrencyModal .modal-content').on('click', function(e) {
            e.stopPropagation();
        });
        
        // Handle edit currency dialog
        $(document).on('click', '.open-EditCurrencyDialog', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            console.log('=== CURRENCY EDIT BUTTON CLICKED ===');
            console.log('Button element:', this);
            console.log('Currency ID:', $(this).data('id'));
            
            // Close the dropdown menu
            $(this).closest('.currency-dropdown-menu').hide();
            
            // Populate form fields from data attributes
            var currencyId = $(this).data('id');
            var currencyName = $(this).data('name');
            var currencyCode = $(this).data('code');
            var exchangeRate = $(this).data('exchange_rate');
            
            console.log('Currency data:', {
                id: currencyId,
                name: currencyName,
                code: currencyCode,
                exchange_rate: exchangeRate
            });
            
            // Update form action with correct currency ID
            var form = $('#editCurrencyModal form');
            var baseUrl = form.attr('action').replace(/\/\d+$/, '');
            var actionUrl = baseUrl + '/' + currencyId;
            form.attr('action', actionUrl);
            
            console.log('Form action updated to:', actionUrl);
            
            // Populate form fields
            $("#editCurrencyModal input[name='currency_id']").val(currencyId);
            $("#editCurrencyModal input[name='name']").val(currencyName);
            $("#editCurrencyModal input[name='code']").val(currencyCode);
            $("#editCurrencyModal input[name='exchange_rate']").val(exchangeRate);
            
            // Show the modal
            console.log('Showing currency edit modal...');
            $('#editCurrencyModal').modal('show');
        });
        
        // Handle currency edit form submission via AJAX to prevent redirect
        $('#editCurrencyModal form').on('submit', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            console.log('Currency edit form submitted');
            
            var $form = $(this);
            var formData = $form.serialize();
            var actionUrl = $form.attr('action');
            var submitBtn = $('#submit-edit-currency-btn');
            
            // Ensure _method field is included for PUT request
            if (formData.indexOf('_method') === -1) {
                formData += '&_method=PUT';
            }
            
            // Disable submit button to prevent double submission
            submitBtn.prop('disabled', true).text('Updating...');
            
            $.ajax({
                url: actionUrl,
                type: 'POST',
                data: formData,
                success: function(response) {
                    console.log('Currency updated successfully');
                    
                    // Close the modal
                    $('#editCurrencyModal').modal('hide');
                    
                    // Show success message
                    alert('Currency updated successfully!');
                    
                    // Reload the page to show updated data
                    window.location.reload();
                },
                error: function(xhr, status, error) {
                    console.error('Failed to update currency:', error);
                    console.error('Response:', xhr.responseText);
                    console.error('Status Code:', xhr.status);
                    
                    // Re-enable submit button
                    submitBtn.prop('disabled', false).text('Update Currency');
                    
                    // Show error message
                    var errorMsg = 'Failed to update currency. ';
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.message) {
                            errorMsg += xhr.responseJSON.message;
                        } else if (xhr.responseJSON.errors) {
                            var errors = [];
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errors.push(value[0]);
                            });
                            errorMsg += errors.join(', ');
                        }
                    } else if (xhr.responseText) {
                        try {
                            var response = JSON.parse(xhr.responseText);
                            if (response.message) {
                                errorMsg += response.message;
                            }
                        } catch(e) {
                            errorMsg += error;
                        }
                    } else {
                        errorMsg += error;
                    }
                    alert(errorMsg);
                }
            });
            
            return false;
        });
        
        function confirmDelete() {
            if (confirm("Are you sure want to delete?")) {
                return true;
            }
            return false;
        }

        // Search functionality
        $('#warehouse-search').on('keyup', function() {
            var searchTerm = $(this).val().toLowerCase();
            $('.warehouse-card').each(function() {
                var warehouseName = $(this).find('.warehouse-name').text().toLowerCase();
                var warehouseId = $(this).data('id').toString();
                if (warehouseName.indexOf(searchTerm) !== -1 || warehouseId.indexOf(searchTerm) !== -1) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // Export/Print functionality for Store Informations
        var exportDropdownVisible = false;
        $('#export-print-btn').on('click', function(e) {
            e.stopPropagation();

            // Remove existing dropdown if any
            if (exportDropdownVisible) {
                $('.export-dropdown').remove();
                exportDropdownVisible = false;
                return;
            }

            // Create a dropdown menu for export options
            var dropdown = $('<div class="export-dropdown" style="position: absolute; background: white; border: 1px solid #E5E7EB; border-radius: 6px; box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); z-index: 1000; min-width: 180px; padding: 4px 0;"></div>');
            dropdown.append('<button type="button" class="export-option" data-type="pdf" style="display: block; width: 100%; padding: 8px 16px; text-align: left; color: #030712; text-decoration: none; border: none; background: none; cursor: pointer; font-size: 14px; font-family: \'Public Sans\', sans-serif;">Export as PDF</button>');
            dropdown.append('<button type="button" class="export-option" data-type="excel" style="display: block; width: 100%; padding: 8px 16px; text-align: left; color: #030712; text-decoration: none; border: none; background: none; cursor: pointer; font-size: 14px; font-family: \'Public Sans\', sans-serif;">Export as Excel</button>');
            dropdown.append('<button type="button" class="export-option" data-type="csv" style="display: block; width: 100%; padding: 8px 16px; text-align: left; color: #030712; text-decoration: none; border: none; background: none; cursor: pointer; font-size: 14px; font-family: \'Public Sans\', sans-serif;">Export as CSV</button>');
            dropdown.append('<div style="border-top: 1px solid #E5E7EB; margin: 4px 0;"></div>');
            dropdown.append('<button type="button" class="export-option" data-type="print" style="display: block; width: 100%; padding: 8px 16px; text-align: left; color: #030712; text-decoration: none; border: none; background: none; cursor: pointer; font-size: 14px; font-family: \'Public Sans\', sans-serif;">Print</button>');

            // Position and show dropdown
            var btnOffset = $(this).offset();
            var btnHeight = $(this).outerHeight();
            dropdown.css({
                'position': 'absolute',
                'top': btnOffset.top + btnHeight + 4,
                'left': btnOffset.left
            });
            $('body').append(dropdown);
            exportDropdownVisible = true;

            // Handle export options
            $(document).off('click.export').on('click.export', '.export-option', function(e) {
                e.stopPropagation();
                var exportType = $(this).data('type');

                // Create table data for export
                var tableData = createWarehouseExportData();

                if (exportType === 'print') {
                    printWarehouseData(tableData);
                } else if (exportType === 'pdf') {
                    exportWarehouseAsPDF(tableData);
                } else if (exportType === 'excel') {
                    exportWarehouseAsExcel(tableData);
                } else if (exportType === 'csv') {
                    exportWarehouseAsCSV(tableData);
                }

                $('.export-dropdown').remove();
                exportDropdownVisible = false;
            });

            // Close dropdown when clicking outside
            $(document).off('click.exportClose').on('click.exportClose', function(e) {
                if (!$(e.target).closest('#export-print-btn, .export-dropdown').length) {
                    $('.export-dropdown').remove();
                    exportDropdownVisible = false;
                }
            });
        });

        // Export/Print functionality for Financial Settings
        var financialExportDropdownVisible = false;
        $('#financial-export-print-btn').on('click', function(e) {
            e.stopPropagation();

            // Remove existing dropdown if any
            if (financialExportDropdownVisible) {
                $('.financial-export-dropdown').remove();
                financialExportDropdownVisible = false;
                return;
            }

            // Create a dropdown menu for export options
            var dropdown = $('<div class="financial-export-dropdown" style="position: absolute; background: white; border: 1px solid #E5E7EB; border-radius: 6px; box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); z-index: 1000; min-width: 180px; padding: 4px 0;"></div>');
            dropdown.append('<button type="button" class="financial-export-option" data-type="pdf" style="display: block; width: 100%; padding: 8px 16px; text-align: left; color: #030712; text-decoration: none; border: none; background: none; cursor: pointer; font-size: 14px; font-family: \'Public Sans\', sans-serif;">Export as PDF</button>');
            dropdown.append('<button type="button" class="financial-export-option" data-type="excel" style="display: block; width: 100%; padding: 8px 16px; text-align: left; color: #030712; text-decoration: none; border: none; background: none; cursor: pointer; font-size: 14px; font-family: \'Public Sans\', sans-serif;">Export as Excel</button>');
            dropdown.append('<button type="button" class="financial-export-option" data-type="csv" style="display: block; width: 100%; padding: 8px 16px; text-align: left; color: #030712; text-decoration: none; border: none; background: none; cursor: pointer; font-size: 14px; font-family: \'Public Sans\', sans-serif;">Export as CSV</button>');
            dropdown.append('<div style="border-top: 1px solid #E5E7EB; margin: 4px 0;"></div>');
            dropdown.append('<button type="button" class="financial-export-option" data-type="print" style="display: block; width: 100%; padding: 8px 16px; text-align: left; color: #030712; text-decoration: none; border: none; background: none; cursor: pointer; font-size: 14px; font-family: \'Public Sans\', sans-serif;">Print</button>');

            // Position and show dropdown
            var btnOffset = $(this).offset();
            var btnHeight = $(this).outerHeight();
            dropdown.css({
                'position': 'absolute',
                'top': btnOffset.top + btnHeight + 4,
                'left': btnOffset.left
            });
            $('body').append(dropdown);
            financialExportDropdownVisible = true;

            // Handle export options
            $(document).off('click.financialExport').on('click.financialExport', '.financial-export-option', function(e) {
                e.stopPropagation();
                var exportType = $(this).data('type');

                // Create financial data for export
                var financialData = createFinancialExportData();

                if (exportType === 'print') {
                    printFinancialData(financialData);
                } else if (exportType === 'pdf') {
                    exportFinancialAsPDF(financialData);
                } else if (exportType === 'excel') {
                    exportFinancialAsExcel(financialData);
                } else if (exportType === 'csv') {
                    exportFinancialAsCSV(financialData);
                }

                $('.financial-export-dropdown').remove();
                financialExportDropdownVisible = false;
            });

            // Close dropdown when clicking outside
            $(document).off('click.financialExportClose').on('click.financialExportClose', function(e) {
                if (!$(e.target).closest('#financial-export-print-btn, .financial-export-dropdown').length) {
                    $('.financial-export-dropdown').remove();
                    financialExportDropdownVisible = false;
                }
            });
        });

        // Function to create warehouse data for export
        function createWarehouseExportData() {
            var data = [];
            $('.warehouse-card').each(function() {
                var card = $(this);
                var warehouseData = {
                    id: card.data('id'),
                    name: card.find('.warehouse-name').text().trim(),
                    address: card.find('.warehouse-card-body .warehouse-card-detail-value').eq(0).text().trim(),
                    phone: card.find('.warehouse-card-body .warehouse-card-detail-value').eq(1).text().trim(),
                    products: card.find('.warehouse-card-body .warehouse-card-detail-value').eq(2).text().trim(),
                    stock: card.find('.warehouse-card-body .warehouse-card-detail-value').eq(3).text().trim()
                };
                data.push(warehouseData);
            });
            return data;
        }

        // Print functionality
        function printWarehouseData(data) {
            var printContent = '<html><head><title>Warehouse List</title><style>table {width: 100%; border-collapse: collapse;} th, td {border: 1px solid #ddd; padding: 8px; text-align: left;} th {background-color: #f2f2f2;}</style></head><body>';
            printContent += '<h2>Warehouse List</h2>';
            printContent += '<table><thead><tr><th>ID</th><th>Name</th><th>Address</th><th>Phone</th><th>Products</th><th>Stock</th></tr></thead><tbody>';

            data.forEach(function(item) {
                printContent += '<tr>';
                printContent += '<td>' + item.id + '</td>';
                printContent += '<td>' + item.name + '</td>';
                printContent += '<td>' + item.address + '</td>';
                printContent += '<td>' + item.phone + '</td>';
                printContent += '<td>' + item.products + '</td>';
                printContent += '<td>' + item.stock + '</td>';
                printContent += '</tr>';
            });

            printContent += '</tbody></table></body></html>';

            var printWindow = window.open('', '_blank');
            printWindow.document.open();
            printWindow.document.write(printContent);
            printWindow.document.close();
            printWindow.print();
        }

        // PDF Export functionality
        function exportWarehouseAsPDF(data) {
            // Create a hidden table for PDF export
            var tableHtml = '<table border="1" style="border-collapse: collapse; width: 100%;"><thead><tr>';
            tableHtml += '<th style="padding: 8px; background-color: #f5f5f5;">ID</th>';
            tableHtml += '<th style="padding: 8px; background-color: #f5f5f5;">Name</th>';
            tableHtml += '<th style="padding: 8px; background-color: #f5f5f5;">Address</th>';
            tableHtml += '<th style="padding: 8px; background-color: #f5f5f5;">Phone</th>';
            tableHtml += '<th style="padding: 8px; background-color: #f5f5f5;">Products</th>';
            tableHtml += '<th style="padding: 8px; background-color: #f5f5f5;">Stock</th>';
            tableHtml += '</tr></thead><tbody>';

            data.forEach(function(item) {
                tableHtml += '<tr>';
                tableHtml += '<td style="padding: 8px;">' + item.id + '</td>';
                tableHtml += '<td style="padding: 8px;">' + item.name + '</td>';
                tableHtml += '<td style="padding: 8px;">' + item.address + '</td>';
                tableHtml += '<td style="padding: 8px;">' + item.phone + '</td>';
                tableHtml += '<td style="padding: 8px;">' + item.products + '</td>';
                tableHtml += '<td style="padding: 8px;">' + item.stock + '</td>';
                tableHtml += '</tr>';
            });

            tableHtml += '</tbody></table>';

            // Create PDF content
            var pdfContent = '<html><head><title>Warehouse List</title></head><body>';
            pdfContent += '<h2 style="text-align: center;">Warehouse List</h2>';
            pdfContent += '<p style="text-align: center;">Generated on ' + new Date().toLocaleDateString() + '</p>';
            pdfContent += tableHtml;
            pdfContent += '</body></html>';

            // Open print dialog (basic PDF-like functionality)
            var printWindow = window.open('', '_blank');
            printWindow.document.open();
            printWindow.document.write(pdfContent);
            printWindow.document.close();
            printWindow.print();
        }

        // Excel Export functionality
        function exportWarehouseAsExcel(data) {
            var csvContent = 'ID,Name,Address,Phone,Products,Stock\n';
            data.forEach(function(item) {
                // Escape quotes and wrap fields containing commas or quotes
                var escapeField = function(field) {
                    if (field.indexOf(',') !== -1 || field.indexOf('"') !== -1 || field.indexOf('\n') !== -1) {
                        return '"' + field.replace(/"/g, '""') + '"';
                    }
                    return field;
                };
                csvContent += escapeField(item.id.toString()) + ',' +
                             escapeField(item.name) + ',' +
                             escapeField(item.address) + ',' +
                             escapeField(item.phone) + ',' +
                             escapeField(item.products) + ',' +
                             escapeField(item.stock) + '\n';
            });

            // Create and download Excel file (CSV format that Excel can open)
            var blob = new Blob([csvContent], { type: 'application/vnd.ms-excel;charset=utf-8;' });
            var link = document.createElement('a');
            var url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', 'warehouse_list.xls');
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // CSV Export functionality
        function exportWarehouseAsCSV(data) {
            var csvContent = 'ID,Name,Address,Phone,Products,Stock\n';
            data.forEach(function(item) {
                csvContent += item.id + ',' + '"' + item.name + '"' + ',' + '"' + item.address + '"' + ',' + item.phone + ',' + item.products + ',' + item.stock + '\n';
            });

            var blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            var link = document.createElement('a');
            var url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', 'warehouse_list.csv');
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // Financial Data Export Functions
        // Function to create financial data for export
        function createFinancialExportData() {
            var data = { currencies: [], taxes: [] };

            // Extract currencies data
            $('.currency-card').each(function() {
                var card = $(this);
                var currencyData = {
                    id: card.data('id'),
                    name: card.find('.currency-card div').eq(0).text().split(' / ')[0],
                    code: card.find('.currency-card div').eq(0).text().split(' / ')[1],
                    exchangeRate: card.find('.currency-card div').eq(1).text().replace('Exchange Rate 1:', '').trim(),
                    isDefault: card.find('.currency-card span:contains("Default")').length > 0
                };
                data.currencies.push(currencyData);
            });

            // Extract taxes data
            $('.tax-card, [style*="display: flex; flex-direction: column; gap: 8px; padding: 16px; border: 1px solid #E5E7EB"]').each(function() {
                var card = $(this);
                if (card.find('div:contains("Rate:")').length > 0) {
                    var taxData = {
                        name: card.find('div').eq(0).text().trim(),
                        rate: card.find('div').eq(1).text().replace('Rate: ', '').replace('%', '').trim()
                    };
                    data.taxes.push(taxData);
                }
            });

            return data;
        }

        // Print functionality for financial data
        function printFinancialData(data) {
            var printContent = '<html><head><title>Financial Settings</title><style>table {width: 100%; border-collapse: collapse; margin-bottom: 20px;} th, td {border: 1px solid #ddd; padding: 8px; text-align: left;} th {background-color: #f5f5f5;} h2 {margin-top: 30px;}</style></head><body>';
            printContent += '<h2>Financial Settings</h2>';
            printContent += '<p style="text-align: center;">Generated on ' + new Date().toLocaleDateString() + '</p>';

            // Currencies table
            if (data.currencies.length > 0) {
                printContent += '<h3>Currencies</h3>';
                printContent += '<table><thead><tr><th>ID</th><th>Name</th><th>Code</th><th>Exchange Rate</th><th>Default</th></tr></thead><tbody>';
                data.currencies.forEach(function(item) {
                    printContent += '<tr>';
                    printContent += '<td>' + item.id + '</td>';
                    printContent += '<td>' + item.name + '</td>';
                    printContent += '<td>' + item.code + '</td>';
                    printContent += '<td>' + item.exchangeRate + '</td>';
                    printContent += '<td>' + (item.isDefault ? 'Yes' : 'No') + '</td>';
                    printContent += '</tr>';
                });
                printContent += '</tbody></table>';
            }

            // Taxes table
            if (data.taxes.length > 0) {
                printContent += '<h3>Tax Rates</h3>';
                printContent += '<table><thead><tr><th>Name</th><th>Rate (%)</th></tr></thead><tbody>';
                data.taxes.forEach(function(item) {
                    printContent += '<tr>';
                    printContent += '<td>' + item.name + '</td>';
                    printContent += '<td>' + item.rate + '</td>';
                    printContent += '</tr>';
                });
                printContent += '</tbody></table>';
            }

            printContent += '</body></html>';

            var printWindow = window.open('', '_blank');
            printWindow.document.open();
            printWindow.document.write(printContent);
            printWindow.document.close();
            printWindow.print();
        }

        // PDF Export functionality for financial data
        function exportFinancialAsPDF(data) {
            var pdfContent = '<html><head><title>Financial Settings</title></head><body>';
            pdfContent += '<h2 style="text-align: center;">Financial Settings</h2>';
            pdfContent += '<p style="text-align: center;">Generated on ' + new Date().toLocaleDateString() + '</p>';

            // Currencies table
            if (data.currencies.length > 0) {
                pdfContent += '<h3>Currencies</h3>';
                pdfContent += '<table border="1" style="border-collapse: collapse; width: 100%; margin-bottom: 20px;"><thead><tr>';
                pdfContent += '<th style="padding: 8px; background-color: #f5f5f5;">Name</th>';
                pdfContent += '<th style="padding: 8px; background-color: #f5f5f5;">Code</th>';
                pdfContent += '<th style="padding: 8px; background-color: #f5f5f5;">Exchange Rate</th>';
                pdfContent += '<th style="padding: 8px; background-color: #f5f5f5;">Default</th>';
                pdfContent += '</tr></thead><tbody>';
                data.currencies.forEach(function(item) {
                    pdfContent += '<tr>';
                    pdfContent += '<td style="padding: 8px;">' + item.name + '</td>';
                    pdfContent += '<td style="padding: 8px;">' + item.code + '</td>';
                    pdfContent += '<td style="padding: 8px;">' + item.exchangeRate + '</td>';
                    pdfContent += '<td style="padding: 8px;">' + (item.isDefault ? 'Yes' : 'No') + '</td>';
                    pdfContent += '</tr>';
                });
                pdfContent += '</tbody></table>';
            }

            // Taxes table
            if (data.taxes.length > 0) {
                pdfContent += '<h3>Tax Rates</h3>';
                pdfContent += '<table border="1" style="border-collapse: collapse; width: 100%;"><thead><tr>';
                pdfContent += '<th style="padding: 8px; background-color: #f5f5f5;">Name</th>';
                pdfContent += '<th style="padding: 8px; background-color: #f5f5f5;">Rate (%)</th>';
                pdfContent += '</tr></thead><tbody>';
                data.taxes.forEach(function(item) {
                    pdfContent += '<tr>';
                    pdfContent += '<td style="padding: 8px;">' + item.name + '</td>';
                    pdfContent += '<td style="padding: 8px;">' + item.rate + '</td>';
                    pdfContent += '</tr>';
                });
                pdfContent += '</tbody></table>';
            }

            pdfContent += '</body></html>';

            // Open print dialog (basic PDF-like functionality)
            var printWindow = window.open('', '_blank');
            printWindow.document.open();
            printWindow.document.write(pdfContent);
            printWindow.document.close();
            printWindow.print();
        }

        // Excel Export functionality for financial data
        function exportFinancialAsExcel(data) {
            var csvContent = '';

            // Currencies section
            if (data.currencies.length > 0) {
                csvContent += 'Currencies\n';
                csvContent += 'ID,Name,Code,Exchange Rate,Default\n';
                data.currencies.forEach(function(item) {
                    csvContent += item.id + ',' + '"' + item.name + '"' + ',' + item.code + ',' + item.exchangeRate + ',' + (item.isDefault ? 'Yes' : 'No') + '\n';
                });
                csvContent += '\n';
            }

            // Taxes section
            if (data.taxes.length > 0) {
                csvContent += 'Tax Rates\n';
                csvContent += 'Name,Rate (%)\n';
                data.taxes.forEach(function(item) {
                    csvContent += '"' + item.name + '"' + ',' + item.rate + '\n';
                });
            }

            // Create and download Excel file
            var blob = new Blob([csvContent], { type: 'application/vnd.ms-excel;charset=utf-8;' });
            var link = document.createElement('a');
            var url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', 'financial_settings.xls');
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // CSV Export functionality for financial data
        function exportFinancialAsCSV(data) {
            var csvContent = '';

            // Currencies section
            if (data.currencies.length > 0) {
                csvContent += 'Currencies\n';
                csvContent += 'ID,Name,Code,Exchange Rate,Default\n';
                data.currencies.forEach(function(item) {
                    csvContent += item.id + ',' + '"' + item.name + '"' + ',' + item.code + ',' + item.exchangeRate + ',' + (item.isDefault ? 'Yes' : 'No') + '\n';
                });
                csvContent += '\n';
            }

            // Taxes section
            if (data.taxes.length > 0) {
                csvContent += 'Tax Rates\n';
                csvContent += 'Name,Rate (%)\n';
                data.taxes.forEach(function(item) {
                    csvContent += '"' + item.name + '"' + ',' + item.rate + '\n';
                });
            }

            var blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            var link = document.createElement('a');
            var url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', 'financial_settings.csv');
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        @if(config('database.connections.saleprosaas_landlord') && isset($general_setting->package_id))
            numberOfWarehouse = <?php echo json_encode(count($lims_warehouse_all))?>;
            $.ajax({
                type: 'GET',
                async: false,
                url: '{{route("package.fetchData", $general_setting->package_id)}}',
                success: function(data) {
                    if(data['number_of_warehouse'] > 0 && data['number_of_warehouse'] <= numberOfWarehouse) {
                        $("a.add-warehouse-btn").addClass('d-none');
                    }
                }
            });
        @endif
        
        // Final verification
        console.log('=== ALL HANDLERS REGISTERED ===');
        console.log('Edit button handler registered:', $(document).data('events') !== undefined || true);
        console.log('Ready to test. Click the three dots, then click Edit.');
    });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Tax Modal Handling
    $(document).ready(function() {
        // Initialize tax modal
        $('#addTaxModal').modal({
            backdrop: true,
            keyboard: true,
            show: false
        });

        // Handle tax modal close button - multiple handlers for reliability
        $(document).on('click', '#close-tax-modal-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $('#addTaxModal').modal('hide');
        });

        // Fallback handler for direct clicks
        $('#close-tax-modal-btn').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $('#addTaxModal').modal('hide');
        });

        // Also handle when tax modal is shown - reattach handlers
        $('#addTaxModal').on('shown.bs.modal', function() {
            $('#close-tax-modal-btn').off('click').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $('#addTaxModal').modal('hide');
            });
        });

        // Handle backdrop click to close tax modal
        $('#addTaxModal').on('click', function(e) {
            if ($(e.target).hasClass('modal') || $(e.target).hasClass('modal-dialog')) {
                $('#addTaxModal').modal('hide');
            }
        });

        // Prevent tax modal content clicks from closing the modal
        $('#addTaxModal .modal-content').on('click', function(e) {
            e.stopPropagation();
        });

        // Function to check if all required tax fields are filled and update button color
        function checkTaxFormFields() {
            var name = $('#addTaxModal input[name="name"]').val().trim();
            var rate = $('#addTaxModal input[name="rate"]').val().trim();
            var submitBtn = $('#submit-tax-btn');
            
            if (name && rate) {
                // All fields filled - make button blue
                submitBtn.css({
                    'background': 'var(--Primary-500---Base, #2D71F8)',
                    'box-shadow': '0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05)'
                });
            } else {
                // Not all fields filled - make button grey
                submitBtn.css({
                    'background': 'var(--Greyscale-200, #D1D5DC)',
                    'box-shadow': '0 0 0 1px #D1D5DC, 0 0 0 2px #BFC3CA, 0 5px 2px 0 rgba(16, 24, 40, 0.05)'
                });
            }
        }

        // Add event listeners to tax form fields
        $(document).on('input', '#addTaxModal input[name="name"], #addTaxModal input[name="rate"]', function() {
            checkTaxFormFields();
        });

        // Check form fields when tax modal is shown
        $('#addTaxModal').on('shown.bs.modal', function () {
            checkTaxFormFields();
        });

        // Clear form when tax modal is closed
        $('#addTaxModal').on('hidden.bs.modal', function () {
            $(this).find('form')[0].reset();
            // Reset button to grey when modal is closed
            $('#submit-tax-btn').css({
                'background': 'var(--Greyscale-200, #D1D5DC)',
                'box-shadow': '0 0 0 1px #D1D5DC, 0 0 0 2px #BFC3CA, 0 5px 2px 0 rgba(16, 24, 40, 0.05)'
            });
        });

        // Handle tax form submission via AJAX to prevent redirect
        $('#add-tax-form').on('submit', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            var $form = $(this);
            var formData = $form.serialize();
            var actionUrl = $form.attr('action');
            var submitBtn = $('#submit-tax-btn');
            
            // Disable submit button to prevent double submission
            submitBtn.prop('disabled', true).text('Adding...');
            
            $.ajax({
                url: actionUrl,
                type: 'POST',
                data: formData,
                success: function(response) {
                    console.log('Tax added successfully');
                    
                    // Close the modal
                    $('#addTaxModal').modal('hide');
                    
                    // Show success message
                    alert('Tax added successfully!');
                    
                    // Reload the page to show updated data
                    window.location.reload();
                },
                error: function(xhr, status, error) {
                    console.error('Failed to add tax:', error);
                    console.error('Response:', xhr.responseText);
                    console.error('Status Code:', xhr.status);
                    
                    // Re-enable submit button
                    submitBtn.prop('disabled', false).text('Submit');
                    
                    // Show error message
                    var errorMsg = 'Failed to add tax. ';
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.message) {
                            errorMsg += xhr.responseJSON.message;
                        } else if (xhr.responseJSON.errors) {
                            var errors = [];
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errors.push(value[0]);
                            });
                            errorMsg += errors.join(', ');
                        }
                    } else if (xhr.responseText) {
                        try {
                            var response = JSON.parse(xhr.responseText);
                            if (response.message) {
                                errorMsg += response.message;
                            }
                        } catch(e) {
                            errorMsg += error;
                        }
                    } else {
                        errorMsg += error;
                    }
                    alert(errorMsg);
                }
            });
            
            return false;
        });

        // Currency Modal Handling
        // Initialize currency modal
        $('#addCurrencyModal').modal({
            backdrop: true,
            keyboard: true,
            show: false
        });

        // Handle currency modal close button - multiple handlers for reliability
        $(document).on('click', '#close-currency-modal-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $('#addCurrencyModal').modal('hide');
        });

        // Fallback handler for direct clicks
        $('#close-currency-modal-btn').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $('#addCurrencyModal').modal('hide');
        });

        // Also handle when currency modal is shown - reattach handlers
        $('#addCurrencyModal').on('shown.bs.modal', function() {
            $('#close-currency-modal-btn').off('click').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $('#addCurrencyModal').modal('hide');
            });
        });

        // Handle backdrop click to close currency modal
        $('#addCurrencyModal').on('click', function(e) {
            if ($(e.target).hasClass('modal') || $(e.target).hasClass('modal-dialog')) {
                $('#addCurrencyModal').modal('hide');
            }
        });

        // Prevent currency modal content clicks from closing the modal
        $('#addCurrencyModal .modal-content').on('click', function(e) {
            e.stopPropagation();
        });

        // Function to check if all required currency fields are filled and update button color
        function checkCurrencyFormFields() {
            var name = $('#addCurrencyModal input[name="name"]').val().trim();
            var code = $('#addCurrencyModal input[name="code"]').val().trim();
            var exchangeRate = $('#addCurrencyModal input[name="exchange_rate"]').val().trim();
            var submitBtn = $('#submit-currency-btn');
            
            if (name && code && exchangeRate) {
                // All fields filled - make button blue
                submitBtn.css({
                    'background': 'var(--Primary-500---Base, #2D71F8)',
                    'box-shadow': '0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05)'
                });
            } else {
                // Not all fields filled - make button grey
                submitBtn.css({
                    'background': 'var(--Greyscale-200, #D1D5DC)',
                    'box-shadow': '0 0 0 1px #D1D5DC, 0 0 0 2px #BFC3CA, 0 5px 2px 0 rgba(16, 24, 40, 0.05)'
                });
            }
        }

        // Add event listeners to currency form fields
        $(document).on('input', '#addCurrencyModal input[name="name"], #addCurrencyModal input[name="code"], #addCurrencyModal input[name="exchange_rate"]', function() {
            checkCurrencyFormFields();
        });

        // Check form fields when currency modal is shown
        $('#addCurrencyModal').on('shown.bs.modal', function () {
            checkCurrencyFormFields();
        });

        // Clear form when currency modal is closed
        $('#addCurrencyModal').on('hidden.bs.modal', function () {
            $(this).find('form')[0].reset();
            // Reset button to grey when modal is closed
            $('#submit-currency-btn').css({
                'background': 'var(--Greyscale-200, #D1D5DC)',
                'box-shadow': '0 0 0 1px #D1D5DC, 0 0 0 2px #BFC3CA, 0 5px 2px 0 rgba(16, 24, 40, 0.05)'
            });
        });

        // Handle currency form submission via AJAX to prevent redirect
        $('#add-currency-form').on('submit', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            var $form = $(this);
            var formData = $form.serialize();
            var actionUrl = $form.attr('action');
            var submitBtn = $('#submit-currency-btn');
            
            // Disable submit button to prevent double submission
            submitBtn.prop('disabled', true).text('Adding...');
            
            $.ajax({
                url: actionUrl,
                type: 'POST',
                data: formData,
                success: function(response) {
                    console.log('Currency added successfully');
                    
                    // Close the modal
                    $('#addCurrencyModal').modal('hide');
                    
                    // Show success message
                    alert('Currency added successfully!');
                    
                    // Reload the page to show updated data
                    window.location.reload();
                },
                error: function(xhr, status, error) {
                    console.error('Failed to add currency:', error);
                    console.error('Response:', xhr.responseText);
                    console.error('Status Code:', xhr.status);
                    
                    // Re-enable submit button
                    submitBtn.prop('disabled', false).text('Submit');
                    
                    // Show error message
                    var errorMsg = 'Failed to add currency. ';
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.message) {
                            errorMsg += xhr.responseJSON.message;
                        } else if (xhr.responseJSON.errors) {
                            var errors = [];
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errors.push(value[0]);
                            });
                            errorMsg += errors.join(', ');
                        }
                    } else if (xhr.responseText) {
                        try {
                            var response = JSON.parse(xhr.responseText);
                            if (response.message) {
                                errorMsg += response.message;
                            }
                        } catch(e) {
                            errorMsg += error;
                        }
                    } else {
                        errorMsg += error;
                    }
                    alert(errorMsg);
                }
            });
            
            return false;
        });
    });
</script>
@endpush
