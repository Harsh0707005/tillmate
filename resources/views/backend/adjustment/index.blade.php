@extends('backend.layout.main')
@section('content')

<x-success-message key="message" />
<x-error-message key="not_permitted" />

<section>
    <div class="container-fluid">
        <!-- Adjustment Page Header Container -->
        <div class="adjustment-page-header">
            <div class="adjustment-page-header-content">
                <h1 class="adjustment-page-title">Stock Adjustment</h1>
            </div>
            <a href="{{route('qty_adjustment.create')}}" class="btn adjustment-add-btn">+ Add Adjustment</a>
        </div>
        
        <!-- Adjustment Navigation Container -->
        <div class="adjustment-nav-container">
            <div class="adjustment-nav-right">
                <!-- Search Input -->
                <div class="adjustment-nav-search">
                    <span class="adjustment-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="adjustment-nav-search-input" placeholder="Search by name or ID">
                </div>
                
                <!-- Show Row Dropdown -->
                <div class="adjustment-nav-dropdown adjustment-show-row-container">
                    <button class="adjustment-nav-dropdown-btn adjustment-nav-dropdown-btn-show" type="button" id="adjustment-show-row-btn">
                        <span class="adjustment-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="adjustment-nav-dropdown-text">Show Row</span>
                        <span class="adjustment-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Show Row Dropdown Menu -->
                    <div class="adjustment-show-row-dropdown" id="adjustment-show-row-dropdown">
                        <div class="adjustment-show-row-option" data-column="all">
                            <span class="adjustment-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="adjustment-show-row-text">Show all</span>
                        </div>
                        <div class="adjustment-show-row-option" data-column="date">
                            <span class="adjustment-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="adjustment-show-row-text">Date</span>
                        </div>
                        <div class="adjustment-show-row-option" data-column="reference">
                            <span class="adjustment-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="adjustment-show-row-text">Reference</span>
                        </div>
                        <div class="adjustment-show-row-option" data-column="warehouse">
                            <span class="adjustment-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="adjustment-show-row-text">Warehouse</span>
                        </div>
                        <div class="adjustment-show-row-option" data-column="products">
                            <span class="adjustment-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="adjustment-show-row-text">Products</span>
                        </div>
                        <div class="adjustment-show-row-option" data-column="note">
                            <span class="adjustment-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="adjustment-show-row-text">Note</span>
                        </div>
                        <div class="adjustment-show-row-option" data-column="actions">
                            <span class="adjustment-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="adjustment-show-row-text">Actions</span>
                        </div>
                    </div>
                </div>
                
                <!-- Export/Print List Dropdown -->
                <div class="adjustment-nav-dropdown adjustment-export-container">
                    <button class="adjustment-nav-dropdown-btn" type="button" id="adjustment-export-btn">
                        <span class="adjustment-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="adjustment-nav-dropdown-text">Export/Print List</span>
                        <span class="adjustment-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Export Dropdown Menu -->
                    <div class="adjustment-export-dropdown" id="adjustment-export-dropdown">
                        <div class="adjustment-export-option" data-export="pdf">
                            <span class="adjustment-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="adjustment-export-text">Export as .PDF</span>
                        </div>
                        <div class="adjustment-export-option" data-export="xlsx">
                            <span class="adjustment-export-icon">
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
                            <span class="adjustment-export-text">Export as .XLSX</span>
                        </div>
                        <div class="adjustment-export-option" data-export="csv">
                            <span class="adjustment-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                    <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                </svg>
                            </span>
                            <span class="adjustment-export-text">Export as .CSV</span>
                        </div>
                        <div class="adjustment-export-option" data-export="print">
                            <span class="adjustment-export-icon">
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
                            <span class="adjustment-export-text">Print Adjustment List</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Adjustment List Content -->
    <div class="adjustment-content-section" id="adjustment-list-content">
    
    <!-- Mobile Cards View -->
    <div class="adjustment-cards-mobile">
        @foreach($lims_adjustment_all as $key=>$adjustment)
        @php
            $warehouse = DB::table('warehouses')->find($adjustment->warehouse_id);
            $product_adjustment_data = DB::table('product_adjustments')->where('adjustment_id', $adjustment->id)->get();
            $products_html = '';
            foreach ($product_adjustment_data as $pa_key => $product_adjustment) {
                if($product_adjustment->variant_id) {
                    $product = DB::table('products')
                            ->join('product_variants', 'products.id', '=', 'product_variants.product_id')
                            ->select('products.name','product_variants.item_code as code')
                            ->where([
                                ['product_id', $product_adjustment->product_id],
                                ['variant_id', $product_adjustment->variant_id]
                            ])->first();
                }
                else {
                    $product = DB::table('products')->select('name','code')->find($product_adjustment->product_id);
                }
                if($pa_key) $products_html .= '<br>';
                $products_html .= $product->name.' - '.$product_adjustment->qty.' x '.$product_adjustment->unit_cost;
            }
        @endphp
        <div class="adjustment-card-mobile" data-adjustment-id="{{$adjustment->id}}">
            <div class="adjustment-card-header" onclick="toggleAdjustmentCard(this)">
                <div class="adjustment-card-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 2.5V17.5" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2.5 10H17.5" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <span class="adjustment-card-reference">{{ $adjustment->reference_no }}</span>
                <div class="adjustment-card-arrow">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 9L12 15L18 9" stroke="#6A7282" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>
            <div class="adjustment-card-content">
                <div class="adjustment-card-data-row">
                    <span class="adjustment-card-label">{{__('db.date')}}</span>
                    <span class="adjustment-card-data">{{ date('d-m-Y', strtotime($adjustment->created_at->toDateString())) . ' '. $adjustment->created_at->toTimeString() }}</span>
                </div>
                <div class="adjustment-card-data-row">
                    <span class="adjustment-card-label">{{__('db.Warehouse')}}</span>
                    <span class="adjustment-card-data">{{ $warehouse->name }}</span>
                </div>
                <div class="adjustment-card-data-row">
                    <span class="adjustment-card-label">{{__('db.product')}}s</span>
                    <span class="adjustment-card-data">{!! $products_html !!}</span>
                </div>
                @if($adjustment->note)
                <div class="adjustment-card-data-row">
                    <span class="adjustment-card-label">{{__('db.Note')}}</span>
                    <span class="adjustment-card-data">{{ $adjustment->note }}</span>
                </div>
                @endif
                <div class="adjustment-card-actions-row">
                    <a href="{{ route('qty_adjustment.edit', $adjustment->id) }}" class="adjustment-card-action-btn adjustment-card-edit-btn">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9.16667 13.1667H14" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.5 2.5C8.94167 1.89333 9.78833 1.75667 10.395 2.19833C10.4283 2.22167 11.4 2.95167 11.4 2.95167C12.0683 3.30833 12.2683 4.16167 11.8517 4.83C11.8317 4.86167 5.5 12.8283 5.5 12.8283C5.31667 13.0617 5.04333 13.2 4.75 13.2033L2.66667 13.2317L2.195 11.2017C2.12833 10.9167 2.195 10.6167 2.37833 10.3833L8.5 2.5Z" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M7.5 3.75L10.7917 6.1" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        {{__('db.edit')}}
                    </a>
                    {{ Form::open(['route' => ['qty_adjustment.destroy', $adjustment->id], 'method' => 'DELETE', 'style' => 'display: inline;'] ) }}
                    <button type="submit" class="adjustment-card-action-btn adjustment-card-delete-btn" onclick="return confirmDelete()">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.8833 6.3125C12.8833 6.3125 12.5208 10.8025 12.3083 12.6942C12.2067 13.5975 11.6517 14.1267 10.7375 14.1433C8.99999 14.1742 7.26082 14.1759 5.52416 14.14C4.64082 14.1217 4.09582 13.5858 3.99582 12.6983C3.78249 10.79 3.42166 6.3125 3.42166 6.3125" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.8057 4.15918H2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M11.6272 4.15918C11.1039 4.15918 10.6522 3.78918 10.5505 3.27752L10.3889 2.46668C10.2889 2.09252 9.95055 1.83334 9.56472 1.83334H6.74055C6.35472 1.83334 6.01639 2.09252 5.91639 2.46668L5.75472 3.27752C5.65305 3.78918 5.20139 4.15918 4.67805 4.15918" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        {{__('db.delete')}}
                    </button>
                    {{ Form::close() }}
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="table-responsive">
        <table id="adjustment-table" class="table adjustment-list modern-table">
            <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>{{__('db.date')}}</th>
                    <th>{{__('db.reference')}}</th>
                    <th>{{__('db.Warehouse')}}</th>
                    <th>{{__('db.product')}}s</th>
                    <th>{{__('db.Note')}}</th>
                    <th class="not-exported">{{__('db.action')}}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lims_adjustment_all as $key=>$adjustment)
                <tr data-id="{{$adjustment->id}}">
                    <td>{{$key}}</td>
                    <td>{{ date('d-m-Y', strtotime($adjustment->created_at->toDateString())) . ' '. $adjustment->created_at->toTimeString() }}</td>
                    <td>{{ $adjustment->reference_no }}</td>
                    <?php $warehouse = DB::table('warehouses')->find($adjustment->warehouse_id) ?>
                    <td>{{ $warehouse->name }}</td>
                    <td>
                    <?php
                    	$product_adjustment_data = DB::table('product_adjustments')->where('adjustment_id', $adjustment->id)->get();
                    	foreach ($product_adjustment_data as $key => $product_adjustment) {
                            if($product_adjustment->variant_id) {
                                $product = DB::table('products')
                                        ->join('product_variants', 'products.id', '=', 'product_variants.product_id')
                                        ->select('products.name','product_variants.item_code as code')
                                        ->where([
                                            ['product_id', $product_adjustment->product_id],
                                            ['variant_id', $product_adjustment->variant_id]
                                        ])->first();
                            }
                            else {
                                $product = DB::table('products')->select('name','code')->find($product_adjustment->product_id);
                            }

                    	 	if($key)
                    	 		echo '<br>';
                    	 	echo $product->name.'<br>'.$product_adjustment->qty.' x '.$product_adjustment->unit_cost;
                    	 }
                    ?>
                    </td>
                    <td>{{$adjustment->note}}</td>
                    <td>
                        <div class="btn-group">
                            <button type="button" class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{__('db.action')}}<span class="caret"></span><span class="sr-only">Toggle Dropdown</span>
                            </button>
                            <ul class="dropdown-menu edit-options dropdown-menu-right dropdown-default" user="menu">
                                <li>
                                    <a href="{{ route('qty_adjustment.edit', $adjustment->id) }}" class="btn btn-link"><i class="dripicons-document-edit"></i> {{__('db.edit')}}</a>
                                </li>
                                <li class="divider"></li>
                                {{ Form::open(['route' => ['qty_adjustment.destroy', $adjustment->id], 'method' => 'DELETE'] ) }}
                                <li>
                                    <button type="submit" class="btn btn-link" onclick="return confirmDelete()"><i class="dripicons-trash"></i> {{__('db.delete')}}</button>
                                </li>
                                {{ Form::close() }}
                            </ul>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Pagination Container -->
    <div class="adjustment-pagination-container">
        <!-- Left: Page Info -->
        <div class="adjustment-pagination-left">
            <span class="adjustment-pagination-info">Page 1 of 1</span>
        </div>
        
        <!-- Middle: Pagination Buttons -->
        <div class="adjustment-pagination-middle">
            <button class="adjustment-pagination-btn adjustment-pagination-prev" type="button" disabled>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <!-- Page numbers will be dynamically generated -->
            <button class="adjustment-pagination-btn adjustment-pagination-next" type="button">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        
        <!-- Right: Rows Per Page -->
        <div class="adjustment-pagination-right">
            <div class="adjustment-pagination-rows">
                <span class="adjustment-pagination-rows-text">10 data per row</span>
                <span class="adjustment-pagination-rows-arrow">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
        </div>
    </div>
    </div>
</section>

@endsection
@push('scripts')
<script type="text/javascript">
    $("ul#product").siblings('a').attr('aria-expanded','true');
    $("ul#product").addClass("show");
    $("ul#product #adjustment-list-menu").addClass("active");

    function confirmDelete() {
        if (confirm("Are you sure want to delete?")) {
            return true;
        }
        return false;
    }

    // Toggle Adjustment Card Expand/Collapse
    function toggleAdjustmentCard(headerElement) {
        const card = headerElement.closest('.adjustment-card-mobile');
        const isExpanded = card.classList.contains('expanded');

        if (isExpanded) {
            card.classList.remove('expanded');
            headerElement.classList.remove('expanded');
        } else {
            card.classList.add('expanded');
            headerElement.classList.add('expanded');
        }
    }

    var adjustment_id = [];
    var user_verified = <?php echo json_encode(env('USER_VERIFIED')) ?>;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    var table = $('#adjustment-table').DataTable( {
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
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt',
        'columnDefs': [
            {
                "orderable": false,
                'targets': [0, 6]
            },
            {
                'checkboxes': {
                   'selectRow': true
                },
                'targets': 0
            }
        ],
        'select': { style: 'multi',  selector: 'td:first-child'},
        'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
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
                        adjustment_id.length = 0;
                        $(':checkbox:checked').each(function(i){
                            if(i){
                                adjustment_id[i-1] = $(this).closest('tr').data('id');
                            }
                        });
                        if(adjustment_id.length && confirm("Are you sure want to delete?")) {
                            $.ajax({
                                type:'POST',
                                url:'qty_adjustment/deletebyselection',
                                data:{
                                    adjustmentIdArray: adjustment_id
                                },
                                success:function(data){
                                    alert(data);
                                }
                            });
                            dt.rows({ page: 'current', selected: true }).remove().draw(false);
                        }
                        else if(!adjustment_id.length)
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
            updateCustomPagination(api);
        },
        initComplete: function() {
            var api = this.api();
            updateCustomPagination(api);
        }
    } );

    $(document).ready(function() {
        // Connect new search input to DataTables
        var searchTimeout;
        $('.adjustment-nav-search-input').on('keyup', function() {
            var value = $(this).val();
            var table = $('#adjustment-table').DataTable();
            
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                table.search(value).draw();
            }, 300);
        });

        // Clear search on escape key
        $('.adjustment-nav-search-input').on('keydown', function(e) {
            if (e.key === 'Escape') {
                $(this).val('');
                var table = $('#adjustment-table').DataTable();
                table.search('').draw();
            }
        });

        // Show Row Dropdown Toggle
        $('#adjustment-show-row-btn').on('click', function(e) {
            e.stopPropagation();
            $('#adjustment-show-row-dropdown').toggleClass('show');
        });

        // Close show row dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.adjustment-show-row-container').length) {
                $('#adjustment-show-row-dropdown').removeClass('show');
            }
        });

        // Show Row Option Click Handler
        $(document).on('click', '.adjustment-show-row-option', function(e) {
            e.stopPropagation();
            var option = $(this);
            var column = option.data('column');
            var table = $('#adjustment-table').DataTable();
            
            if (option.hasClass('unchecked')) {
                option.removeClass('unchecked');
            } else {
                option.addClass('unchecked');
            }
            
            if (column === 'all') {
                if (!option.hasClass('unchecked')) {
                    $('.adjustment-show-row-option').removeClass('unchecked');
                } else {
                    $('.adjustment-show-row-option').addClass('unchecked');
                }
            } else {
                if (option.hasClass('unchecked')) {
                    $('.adjustment-show-row-option[data-column="all"]').addClass('unchecked');
                } else {
                    var allChecked = true;
                    $('.adjustment-show-row-option').not('[data-column="all"]').each(function() {
                        if ($(this).hasClass('unchecked')) {
                            allChecked = false;
                            return false;
                        }
                    });
                    if (allChecked) {
                        $('.adjustment-show-row-option[data-column="all"]').removeClass('unchecked');
                    }
                }
            }
            
            var columnMap = {
                'date': 1,
                'reference': 2,
                'warehouse': 3,
                'products': 4,
                'note': 5,
                'actions': -1 // Will be calculated dynamically
            };
            
            var columnIndex = -1;
            
            if (column === 'all') {
                var show = !option.hasClass('unchecked');
                table.columns(':gt(0)').visible(show);
            } else {
                columnIndex = columnMap[column];
                if (columnIndex !== undefined && columnIndex >= 0) {
                    var show = !option.hasClass('unchecked');
                    table.column(columnIndex).visible(show);
                }
            }
        });

        // Export Dropdown Toggle
        $('#adjustment-export-btn').on('click', function(e) {
            e.stopPropagation();
            $('#adjustment-export-dropdown').toggleClass('show');
        });

        // Close export dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.adjustment-export-container').length) {
                $('#adjustment-export-dropdown').removeClass('show');
            }
        });

        // Export Option Click Handler
        $(document).on('click', '.adjustment-export-option', function(e) {
            e.stopPropagation();
            var option = $(this);
            var exportType = option.data('export');
            var table = $('#adjustment-table').DataTable();
            
            $('#adjustment-export-dropdown').removeClass('show');
            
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
                var button = table.button(buttonIndex);
                if (button && button[0] && button[0].action) {
                    button[0].action.call(button[0], e, table, button[0].node, button[0].conf);
                }
            }
        });
    });

    // Custom Pagination Functions
    function updateCustomPagination(api) {
        var pageInfo = api.page.info();
        var currentPage = pageInfo.page + 1;
        var totalPages = pageInfo.pages;
        var pageLength = pageInfo.length;

        $('.adjustment-pagination-info').text('Page ' + currentPage + ' of ' + totalPages);

        var rowsText = pageLength === -1 ? 'All' : pageLength;
        $('.adjustment-pagination-rows-text').text(rowsText + ' data per row');

        $('.adjustment-pagination-prev').prop('disabled', currentPage === 1);
        $('.adjustment-pagination-next').prop('disabled', currentPage === totalPages || totalPages === 0);

        generatePageNumbers(currentPage, totalPages, api);
    }

    function generatePageNumbers(currentPage, totalPages, api) {
        var $middle = $('.adjustment-pagination-middle');
        $middle.find('.adjustment-pagination-page, .adjustment-pagination-ellipsis').remove();

        var prevBtn = $middle.find('.adjustment-pagination-prev');
        var nextBtn = $middle.find('.adjustment-pagination-next');

        if (totalPages === 0) {
            return;
        }

        if (totalPages <= 7) {
            for (var i = 1; i <= totalPages; i++) {
                var $btn = $('<button>')
                    .addClass('adjustment-pagination-btn adjustment-pagination-page')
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
                .addClass('adjustment-pagination-btn adjustment-pagination-page')
                .attr('type', 'button')
                .attr('data-page', 1)
                .text('1');
            if (currentPage === 1) $first.addClass('active');
            prevBtn.after($first);

            if (currentPage > 3) {
                prevBtn.after($('<span>').addClass('adjustment-pagination-ellipsis').text('...'));
            }

            var startPage = Math.max(2, currentPage - 1);
            var endPage = Math.min(totalPages - 1, currentPage + 1);

            for (var i = startPage; i <= endPage; i++) {
                var $btn = $('<button>')
                    .addClass('adjustment-pagination-btn adjustment-pagination-page')
                    .attr('type', 'button')
                    .attr('data-page', i)
                    .text(i);
                if (i === currentPage) {
                    $btn.addClass('active');
                }
                prevBtn.after($btn);
            }

            if (currentPage < totalPages - 2) {
                prevBtn.after($('<span>').addClass('adjustment-pagination-ellipsis').text('...'));
            }

            var $last = $('<button>')
                .addClass('adjustment-pagination-btn adjustment-pagination-page')
                .attr('type', 'button')
                .attr('data-page', totalPages)
                .text(totalPages);
            if (currentPage === totalPages) $last.addClass('active');
            prevBtn.after($last);
        }
    }

    // Pagination button click handlers
    $(document).on('click', '.adjustment-pagination-page', function() {
        var page = parseInt($(this).data('page')) - 1;
        var table = $('#adjustment-table').DataTable();
        table.page(page).draw('page');
    });

    $(document).on('click', '.adjustment-pagination-prev', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#adjustment-table').DataTable();
            table.page('previous').draw('page');
        }
    });

    $(document).on('click', '.adjustment-pagination-next', function() {
        if (!$(this).prop('disabled')) {
            var table = $('#adjustment-table').DataTable();
            table.page('next').draw('page');
        }
    });

    // Rows per page dropdown
    $(document).on('click', '.adjustment-pagination-rows', function(e) {
        e.stopPropagation();
        
        $('.adjustment-pagination-rows-dropdown').remove();
        
        var $dropdown = $('<div>').addClass('adjustment-pagination-rows-dropdown');
        var options = [10, 25, 50, -1];
        var labels = ['10', '25', '50', 'All'];
        
        var table = $('#adjustment-table').DataTable();
        var currentLength = table.page.len();
        
        options.forEach(function(opt, index) {
            var $option = $('<div>')
                .addClass('adjustment-pagination-rows-option')
                .text(labels[index])
                .data('value', opt);
            if (opt === currentLength) {
                $option.addClass('active');
            }
            $dropdown.append($option);
        });

        var $rows = $(this);
        var offset = $rows.offset();
        var containerOffset = $('.adjustment-pagination-container').offset();
        
        $dropdown.css({
            position: 'absolute',
            top: offset.top - containerOffset.top + $rows.outerHeight() + 4,
            right: containerOffset.left + $('.adjustment-pagination-container').outerWidth() - offset.left - $rows.outerWidth(),
            zIndex: 1000
        });

        $('.adjustment-pagination-container').append($dropdown);

        $dropdown.on('click', '.adjustment-pagination-rows-option', function(e) {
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
    /* Adjustment Page Header Container */
    .adjustment-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
        margin-bottom: 20px;
    }

    /* Adjustment Page Header Content */
    .adjustment-page-header-content {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    /* Adjustment Page Title */
    .adjustment-page-title {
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

    /* Adjustment Add Button */
    .adjustment-add-btn {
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

    .adjustment-add-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
        text-decoration: none;
    }

    /* Adjustment Navigation Container */
    .adjustment-nav-container {
        display: flex;
        padding: 0 20px 16px 20px;
        justify-content: flex-end;
        align-items: center;
        align-self: stretch;
    }

    /* Adjustment Navigation Right Side */
    .adjustment-nav-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Adjustment Navigation Dropdown Container */
    .adjustment-nav-dropdown {
        position: relative;
    }

    /* Adjustment Navigation Dropdown Button */
    .adjustment-nav-dropdown-btn {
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

    .adjustment-nav-dropdown-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .adjustment-nav-dropdown-btn:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Dropdown Icon */
    .adjustment-nav-dropdown-icon {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .adjustment-nav-dropdown-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Dropdown Text */
    .adjustment-nav-dropdown-text {
        white-space: nowrap;
    }

    /* Dropdown Arrow */
    .adjustment-nav-dropdown-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .adjustment-nav-dropdown-arrow svg {
        width: 20px;
        height: 20px;
    }

    /* Show Row Button - Different text color */
    .adjustment-nav-dropdown-btn-show {
        color: var(--text-black-900, #000);
    }

    /* Adjustment Navigation Search Container */
    .adjustment-nav-search {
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
    .adjustment-nav-search-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        aspect-ratio: 1/1;
    }

    .adjustment-nav-search-icon svg {
        width: 16px;
        height: 16px;
    }

    /* Search Input */
    .adjustment-nav-search-input {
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

    .adjustment-nav-search-input::placeholder {
        color: var(--Greyscale-300, #99A1AF);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .adjustment-nav-search-input:focus {
        outline: none;
    }

    .adjustment-nav-search:focus-within {
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Show Row Container */
    .adjustment-show-row-container {
        position: relative;
    }

    /* Show Row Dropdown */
    .adjustment-show-row-dropdown {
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

    .adjustment-show-row-dropdown.show {
        display: flex;
    }

    /* Show Row Option */
    .adjustment-show-row-option {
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

    .adjustment-show-row-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Show Row Checkmark */
    .adjustment-show-row-checkmark {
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

    .adjustment-show-row-checkmark svg {
        width: 10.667px;
        height: 10.667px;
    }

    /* Show Row Text */
    .adjustment-show-row-text {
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
    .adjustment-show-row-option.unchecked .adjustment-show-row-checkmark {
        background: var(--Greyscale-200, #D1D5DB);
    }

    .adjustment-show-row-option.unchecked .adjustment-show-row-checkmark svg {
        display: none;
    }

    /* Export Container */
    .adjustment-export-container {
        position: relative;
    }

    /* Export Dropdown */
    .adjustment-export-dropdown {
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

    .adjustment-export-dropdown.show {
        display: flex;
    }

    /* Export Option */
    .adjustment-export-option {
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

    .adjustment-export-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Export Icon */
    .adjustment-export-icon {
        display: flex;
        width: 16px;
        height: 16px;
        padding: 2px 2.667px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .adjustment-export-icon svg {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
    }

    /* Specific icon sizes */
    .adjustment-export-option[data-export="pdf"] .adjustment-export-icon svg {
        width: 12px;
        height: 13px;
    }

    .adjustment-export-option[data-export="xlsx"] .adjustment-export-icon svg {
        width: 16.007px;
        height: 16.007px;
    }

    .adjustment-export-option[data-export="csv"] .adjustment-export-icon svg {
        width: 13px;
        height: 10px;
    }

    .adjustment-export-option[data-export="print"] .adjustment-export-icon svg {
        width: 12.158px;
        height: 12.159px;
    }

    /* Export Text */
    .adjustment-export-text {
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

    /* Adjustment Content Sections */
    .adjustment-content-section {
        width: 100%;
    }

    /* Adjustment Pagination Container */
    .adjustment-pagination-container {
        display: flex;
        padding: 16px 0;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-radius: 0 0 8px 8px;
        position: relative;
    }

    /* Pagination Left - Page Info */
    .adjustment-pagination-left {
        display: flex;
        width: 200px;
        align-items: flex-end;
        gap: 10px;
    }

    .adjustment-pagination-info {
        color: var(--Greyscale-400, #6A7282);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    /* Pagination Middle - Buttons */
    .adjustment-pagination-middle {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    /* Pagination Button Base */
    .adjustment-pagination-btn {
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

    .adjustment-pagination-btn:hover:not(:disabled) {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .adjustment-pagination-btn:disabled {
        background: var(--Greyscale-100, #E5E7EB);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        cursor: not-allowed;
        opacity: 0.6;
    }

    /* Previous/Next Buttons */
    .adjustment-pagination-prev,
    .adjustment-pagination-next {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .adjustment-pagination-prev:disabled {
        background: var(--Greyscale-100, #E5E7EB);
    }

    /* Page Number Buttons */
    .adjustment-pagination-page {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    .adjustment-pagination-page.active {
        border: 1px solid var(--Primary-500---Base, #2D71F8);
        background: var(--Greyscale-0, #FFF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    .adjustment-pagination-page:hover:not(.active) {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Pagination Ellipsis */
    .adjustment-pagination-ellipsis {
        color: var(--Greyscale-400, #6A7282);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        padding: 0 4px;
    }

    /* Pagination Right - Rows Per Page */
    .adjustment-pagination-right {
        display: flex;
        align-items: center;
    }

    .adjustment-pagination-rows {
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

    .adjustment-pagination-rows:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .adjustment-pagination-rows-text {
        color: var(--Greyscale-900, #030712);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
    }

    .adjustment-pagination-rows-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .adjustment-pagination-rows-arrow svg {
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
    .adjustment-pagination-rows-dropdown {
        position: absolute;
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 8px;
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        padding: 4px;
        min-width: 120px;
        z-index: 1000;
    }

    .adjustment-pagination-rows-option {
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 6px;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .adjustment-pagination-rows-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .adjustment-pagination-rows-option.active {
        background: var(--Primary-50, #EFF6FF);
        color: var(--Primary-500---Base, #2D71F8);
    }

    /* Mobile Cards Styles */
    .adjustment-cards-mobile {
        display: none;
        width: 100%;
        padding: 0;
        margin-top: 16px;
    }

    .adjustment-card-mobile {
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        border-left: none;
        border-right: none;
        border-radius: 0;
        margin-bottom: 0px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .adjustment-card-mobile:first-child {
        border-top: 1px solid #e5e7eb;
    }

    .adjustment-card-header {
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

    .adjustment-card-header:hover {
        background: #f9fafb;
    }

    .adjustment-card-icon {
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

    .adjustment-card-icon svg {
        width: 16px;
        height: 16px;
    }

    .adjustment-card-reference {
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

    .adjustment-card-arrow {
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .adjustment-card-header.expanded .adjustment-card-arrow {
        transform: rotate(180deg);
    }

    .adjustment-card-content {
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

    .adjustment-card-mobile.expanded .adjustment-card-content {
        max-height: 1000px;
    }

    .adjustment-card-data-row {
        display: flex;
        min-width: 152px;
        padding: 16px;
        justify-content: space-between;
        align-items: flex-start;
        align-self: stretch;
        border-bottom: 1px solid #E5E7EB;
    }

    .adjustment-card-label {
        color: #6A7282;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
        flex-shrink: 0;
    }

    .adjustment-card-data {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 5;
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

    .adjustment-card-actions-row {
        display: flex;
        padding: 16px;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-bottom: 1px solid #E5E7EB;
    }

    .adjustment-card-mobile:last-child .adjustment-card-actions-row {
        border-bottom: none;
    }

    .adjustment-card-action-btn {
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

    .adjustment-card-action-btn:hover {
        background: #f3f4f6;
        text-decoration: none;
        color: #030712;
    }

    .adjustment-card-action-btn svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .adjustment-card-delete-btn {
        border-color: #FEE2E2;
        background: #FEF2F2;
        color: #B91C1C;
    }

    .adjustment-card-delete-btn:hover {
        background: #FEE2E2;
        color: #B91C1C;
    }

    .adjustment-card-delete-btn svg path {
        stroke: #B91C1C;
    }

    /* Mobile Responsive Styles */
    @media screen and (max-width: 767px) {
        .adjustment-cards-mobile { 
            display: block !important; 
            margin-left: -15px;
            margin-right: -15px;
            width: calc(100% + 30px);
            max-width: none;
            margin-top: 16px;
        }
        
        #adjustment-table_wrapper { display: none !important; }
        .adjustment-content-section .table-responsive { display: none !important; }
        .adjustment-pagination-container { display: none !important; }
        
        .container-fluid {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        /* Adjustment Page Header - Mobile */
        .adjustment-page-header {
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

        /* Adjustment Page Header Content - Mobile */
        .adjustment-page-header-content {
            width: 100%;
            flex: 0 0 100%;
            order: 1;
        }

        /* Adjustment Page Title - Mobile */
        .adjustment-page-title {
            font-size: 24px;
        }

        /* Add Adjustment Button - Mobile */
        .adjustment-add-btn {
            display: flex;
            height: 40px;
            padding: 0 16px;
            justify-content: center;
            align-items: center;
            gap: 6px;
            flex: 0 0 100%;
            width: 100%;
            border-radius: 8px;
            order: 2;
        }

        /* Adjustment Navigation Container - Mobile */
        .adjustment-nav-container {
            display: flex;
            padding: 16px 20px;
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
            align-self: stretch;
        }

        /* Adjustment Navigation Title - Mobile */
        .adjustment-nav-container::before {
            content: "Adjustment List";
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

        /* Adjustment Nav Right - Mobile */
        .adjustment-nav-right {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            width: 100%;
        }

        /* Search Input - Mobile (full width) */
        .adjustment-nav-search {
            flex: 0 0 100%;
            width: 100%;
        }

        /* Show Row Button - Mobile (full width) */
        .adjustment-show-row-container {
            flex: 0 0 100%;
            width: 100%;
        }

        .adjustment-show-row-container .adjustment-nav-dropdown-btn {
            width: 100%;
        }

        /* Export/Print List Button - Mobile (full width) */
        .adjustment-export-container {
            flex: 0 0 100%;
            width: 100%;
        }

        .adjustment-export-container .adjustment-nav-dropdown-btn {
            width: 100%;
        }
    }

    @media screen and (min-width: 768px) {
        .adjustment-cards-mobile { display: none !important; }
    }
</style>
@endpush
