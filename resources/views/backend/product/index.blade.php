@extends('backend.layout.main')
@section('content')

<x-success-message key="create_message" />
<x-success-message key="import_message" />
<x-error-message key="not_permitted" />
<x-error-message key="message" />

<section class="product-page-section">
    <!-- Modern Page Header -->
    <div class="product-page-header">
        <h1 class="product-page-title">{{__('db.product')}}</h1>
        <div class="product-header-actions">
            @if(in_array("products-add", $all_permission))
                <a href="{{route('products.create')}}" class="btn product-add-btn">
                    <i class="dripicons-plus"></i> {{__('db.add_product')}}
                </a>
                <button class="btn product-import-btn" data-toggle="modal" data-target="#importProduct">
                    <i class="dripicons-copy"></i> {{__('db.import_product')}}
                </button>
            @endif
            @if( in_array("products-edit", $all_permission) && in_array('ecommerce',explode(',',$general_setting->modules)) )
                <a href="{{route('product.allProductInStock')}}" class="btn product-stock-btn">
                    <i class="dripicons-stack"></i> {{__('db.All Product In Stock')}}
                </a>
                <a href="{{route('product.showAllProductOnline')}}" class="btn product-online-btn">
                    <i class="dripicons-wifi"></i> {{__('db.Show All Product Online')}}
                </a>
            @endif
        </div>
    </div>

    <!-- Warehouse Filter Card -->
    <div class="product-filter-card @if(\Auth::user()->role_id > 2){{'d-none'}}@endif">
        <h3 class="product-filter-title">{{__('db.Filter Products')}}</h3>
        <div class="product-filter-body">
            {!! Form::open(['route' => 'products.index', 'method' => 'get', 'class' => 'product-filter-form']) !!}
            <div class="product-filter-row">
                <div class="product-filter-group">
                    <label class="product-filter-label"><strong>{{__('db.Warehouse')}}</strong></label>
                    <select id="warehouse_id" name="warehouse_id" class="selectpicker form-control product-filter-select" data-live-search="true" data-live-search-style="begins">
                        <option value="0">{{__('db.All Warehouse')}}</option>
                        @foreach($lims_warehouse_list as $warehouse)
                            <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="product-filter-submit">
                    <button class="btn btn-primary product-filter-btn" type="submit">{{__('db.submit')}}</button>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>

    <!-- Modern Navigation Container -->
    <div class="product-nav-container">
        <!-- Search Bar -->
        <div class="product-nav-search">
            <i class="dripicons-search product-nav-search-icon"></i>
            <input type="text" id="product-nav-search-input" class="product-nav-search-input" placeholder="{{__('db.Search')}}">
        </div>

        <!-- Show Row Dropdown -->
        <div class="product-show-row-container">
            <button class="product-show-row-btn" id="product-show-row-btn">
                <i class="dripicons-view-list"></i>
                <span>Show Row</span>
                <i class="dripicons-chevron-down"></i>
            </button>
            <div class="product-show-row-dropdown" id="product-show-row-dropdown">
                <label class="product-show-row-item">
                    <input type="checkbox" class="column-toggle" data-column="1" checked> {{__('db.product')}}
                </label>
                <label class="product-show-row-item">
                    <input type="checkbox" class="column-toggle" data-column="2" checked> {{__('db.Code')}}
                </label>
                <label class="product-show-row-item">
                    <input type="checkbox" class="column-toggle" data-column="3" checked> {{__('db.Brand')}}
                </label>
                <label class="product-show-row-item">
                    <input type="checkbox" class="column-toggle" data-column="4" checked> {{__('db.category')}}
                </label>
                <label class="product-show-row-item">
                    <input type="checkbox" class="column-toggle" data-column="5" checked> {{__('db.Quantity')}}
                </label>
                <label class="product-show-row-item">
                    <input type="checkbox" class="column-toggle" data-column="6" checked> {{__('db.Unit')}}
                </label>
                <label class="product-show-row-item">
                    <input type="checkbox" class="column-toggle" data-column="7" checked> {{__('db.Price')}}
                </label>
                <label class="product-show-row-item">
                    <input type="checkbox" class="column-toggle" data-column="8" checked> {{__('db.Cost')}}
                </label>
                <label class="product-show-row-item">
                    <input type="checkbox" class="column-toggle" data-column="9" checked> {{__('db.Stock Worth')}}
                </label>
                @php $col = 10; @endphp
                @foreach($custom_fields as $fieldName)
                    <label class="product-show-row-item">
                        <input type="checkbox" class="column-toggle" data-column="{{$col}}" checked> {{$fieldName}}
                    </label>
                    @php $col++; @endphp
                @endforeach
            </div>
        </div>

        <!-- Export Dropdown -->
        <div class="product-export-container">
            <button class="product-export-btn" id="product-export-btn">
                <i class="dripicons-download"></i>
                <span>Export/Print List</span>
                <i class="dripicons-chevron-down"></i>
            </button>
            <div class="product-export-dropdown" id="product-export-dropdown">
                <button class="product-export-item" id="export-pdf">
                    <i class="fa fa-file-pdf-o"></i>
                    <span>Export as PDF</span>
                </button>
                <button class="product-export-item" id="export-excel">
                    <i class="dripicons-document-new"></i>
                    <span>Export as XLSX</span>
                </button>
                <button class="product-export-item" id="export-csv">
                    <i class="fa fa-file-text-o"></i>
                    <span>Export as CSV</span>
                </button>
                <button class="product-export-item" id="export-print">
                    <i class="fa fa-print"></i>
                    <span>Print</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Modern Table -->
    <div class="product-table-container">
        <table id="product-data-table" class="table product-list modern-table">
            <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>{{__('db.product')}}</th>
                    <th>{{__('db.Code')}}</th>
                    <th>{{__('db.Brand')}}</th>
                    <th>{{__('db.category')}}</th>
                    <th>{{__('db.Quantity')}}</th>
                    <th>{{__('db.Unit')}}</th>
                    <th>{{__('db.Price')}}</th>
                    <th>{{__('db.Cost')}}</th>
                    <th>{{__('db.Stock Worth') . '(' . __('db.Price') . '/' . __('db.Cost') . ')'}}</th>
                    @foreach($custom_fields as $fieldName)
                        <th>{{$fieldName}}</th>
                    @endforeach
                    <th class="not-exported">{{__('db.action')}}</th>
                </tr>
            </thead>
        </table>
    </div>

    <!-- Custom Pagination -->
    <div class="product-custom-pagination" id="product-custom-pagination">
        <div class="product-pagination-info" id="product-pagination-info"></div>
        <div class="product-pagination-controls" id="product-pagination-controls"></div>
    </div>
</section>

<!-- Import Product Modal -->
<div id="importProduct" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left product-modal">
    <div role="document" class="modal-dialog">
        <div class="modal-content product-modal-content">
            {!! Form::open(['route' => 'product.import', 'method' => 'post', 'files' => true]) !!}
            <div class="modal-header product-modal-header">
                <h5 id="exampleModalLabel" class="modal-title">Import Product</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <span aria-hidden="true"><i class="dripicons-cross"></i></span>
                </button>
            </div>
            <div class="modal-body product-modal-body">
                <p class="italic"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
                <p>{{__('db.The correct column order is')}} (image, name*, code*, type*, brand, category*, unit_code*, cost*, price*, product_details, variant_name, item_code, additional_price) {{__('db.and you must follow this')}}.</p>
                <p>{{__('db.To display Image it must be stored in')}} images/product {{__('db.directory')}}. {{__('db.Image name must be same as product name')}}</p>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>{{__('db.Upload CSV File')}} *</label>
                            {{Form::file('file', array('class' => 'form-control','required'))}}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label> {{__('db.Sample File')}}</label>
                            <a href="sample_file/sample_products.csv" class="btn btn-info btn-block btn-md">
                                <i class="dripicons-download"></i>  {{__('db.Download')}}
                            </a>
                        </div>
                    </div>
                </div>
                {{Form::submit('Submit', ['class' => 'btn btn-primary'])}}
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>

<!-- Product Details Modal -->
<div id="product-details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left product-modal">
    <div role="document" class="modal-dialog modal-lg">
        <div class="modal-content product-modal-content">
            <div class="modal-header product-modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{trans('Product Details')}}</h5>
                <div class="product-modal-header-actions">
                    <button id="print-btn" type="button" class="btn btn-default btn-sm">
                        <i class="dripicons-print"></i> {{__('db.Print')}}
                    </button>
                    <button type="button" id="close-btn" data-dismiss="modal" aria-label="Close" class="close">
                        <span aria-hidden="true"><i class="dripicons-cross"></i></span>
                    </button>
                </div>
            </div>
            <div class="modal-body product-modal-body">
                <div class="row">
                    <div class="col-md-5" id="slider-content"></div>
                    <div class="col-md-5 offset-1" id="product-content"></div>
                    @if($role_id <= 2)
                    <div class="col-md-12 mt-2" id="product-warehouse-section">
                        <h5>{{__('db.Warehouse Quantity')}}</h5>
                        <table class="table table-bordered table-hover product-warehouse-list">
                            <thead></thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    @endif
                    <div class="col-md-7 mt-2" id="product-variant-section">
                        <h5>{{__('db.Product Variant Information')}}</h5>
                        <table class="table table-bordered table-hover product-variant-list">
                            <thead></thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    @if($role_id <= 2)
                    <div class="col-md-5 mt-2" id="product-variant-warehouse-section">
                        <h5>{{__('db.Warehouse quantity of product variants')}}</h5>
                        <table class="table table-bordered table-hover product-variant-warehouse-list">
                            <thead></thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    @endif
                </div>

                <h5 id="combo-header"></h5>
                <table class="table table-bordered table-hover item-list">
                    <thead></thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@push('css')
<style>
    /* Product Page Section */
    .product-page-section {
        padding: 20px;
        background-color: #f8f9fa;
    }

    /* Modern Page Header */
    .product-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding: 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .product-page-title {
        font-size: 28px;
        font-weight: 600;
        color: #2c3e50;
        margin: 0;
    }

    .product-header-actions {
        display: flex;
        gap: 10px;
    }

    .product-add-btn,
    .product-import-btn,
    .product-stock-btn,
    .product-online-btn {
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .product-add-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .product-add-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .product-import-btn {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }

    .product-import-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(245, 87, 108, 0.4);
        color: white;
    }

    .product-stock-btn,
    .product-online-btn {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }

    .product-stock-btn:hover,
    .product-online-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(79, 172, 254, 0.4);
        color: white;
    }

    /* Filter Card */
    .product-filter-card {
        background: white;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .product-filter-title {
        font-size: 20px;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 20px;
        text-align: center;
    }

    .product-filter-row {
        display: flex;
        justify-content: center;
        align-items: flex-end;
        gap: 20px;
        flex-wrap: wrap;
    }

    .product-filter-group {
        flex: 0 0 300px;
    }

    .product-filter-label {
        display: block;
        margin-bottom: 8px;
        color: #2c3e50;
    }

    .product-filter-select {
        width: 100%;
    }

    .product-filter-btn {
        padding: 10px 30px;
        border-radius: 6px;
        font-weight: 500;
    }

    /* Navigation Container */
    .product-nav-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding: 15px 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        gap: 15px;
        flex-wrap: wrap;
    }

    .product-nav-search {
        position: relative;
        flex: 1;
        min-width: 250px;
        max-width: 400px;
    }

    .product-nav-search-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #95a5a6;
        font-size: 18px;
    }

    .product-nav-search-input {
        width: 100%;
        padding: 10px 15px 10px 45px;
        border: 2px solid #e0e0e0;
        border-radius: 6px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .product-nav-search-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .product-show-row-container,
    .product-export-container {
        position: relative;
    }

    .product-show-row-btn,
    .product-export-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        background: white;
        border: 2px solid #e0e0e0;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 14px;
        color: #2c3e50;
        font-weight: 500;
    }

    .product-show-row-btn:hover,
    .product-export-btn:hover {
        border-color: #667eea;
        color: #667eea;
        background: #f8f9ff;
    }

    .product-show-row-dropdown,
    .product-export-dropdown {
        position: absolute;
        top: calc(100% + 5px);
        right: 0;
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        padding: 10px;
        min-width: 200px;
        z-index: 1000;
        display: none;
    }

    .product-show-row-dropdown.show,
    .product-export-dropdown.show {
        display: block;
    }

    .product-show-row-item {
        display: flex;
        align-items: center;
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 4px;
        transition: background 0.2s ease;
        margin-bottom: 5px;
        user-select: none;
    }

    .product-show-row-item:hover {
        background: #f8f9fa;
    }

    .product-show-row-item input[type="checkbox"] {
        margin-right: 10px;
        cursor: pointer;
    }

    .product-export-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 15px;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
        cursor: pointer;
        border-radius: 4px;
        transition: background 0.2s ease;
        color: #2c3e50;
        font-size: 14px;
    }

    .product-export-item:hover {
        background: #f8f9fa;
    }

    .product-export-item i {
        font-size: 16px;
        width: 20px;
        text-align: center;
    }

    /* Modern Table */
    .product-table-container {
        background: white;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        overflow-x: auto;
    }

    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .modern-table thead th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 15px 12px;
        font-weight: 600;
        text-align: left;
        border: none;
        white-space: nowrap;
    }

    .modern-table thead th:first-child {
        border-top-left-radius: 8px;
    }

    .modern-table thead th:last-child {
        border-top-right-radius: 8px;
    }

    .modern-table tbody tr {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .modern-table tbody tr:hover {
        background-color: #f8f9ff;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .modern-table tbody td {
        padding: 12px;
        border-bottom: 1px solid #e0e0e0;
        color: #2c3e50;
    }

    .modern-table tbody tr:last-child td:first-child {
        border-bottom-left-radius: 8px;
    }

    .modern-table tbody tr:last-child td:last-child {
        border-bottom-right-radius: 8px;
    }

    /* Action Menu */
    .product-action-menu-container {
        position: relative;
        display: inline-block;
    }

    .product-action-menu-btn {
        background: none;
        border: none;
        cursor: pointer;
        padding: 5px 10px;
        font-size: 20px;
        color: #2c3e50;
        transition: all 0.3s ease;
        border-radius: 4px;
    }

    .product-action-menu-btn:hover {
        background: #f8f9fa;
        color: #667eea;
    }

    .product-action-menu-dropdown {
        position: absolute;
        top: 100%;
        right: 0;
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        min-width: 150px;
        z-index: 1000;
        display: none;
        overflow: hidden;
    }

    .product-action-menu-dropdown.show {
        display: block;
    }

    .product-action-menu-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 15px;
        color: #2c3e50;
        text-decoration: none;
        transition: all 0.2s ease;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
        cursor: pointer;
    }

    .product-action-menu-item:hover {
        background: #f8f9fa;
        color: #667eea;
    }

    .product-action-menu-item i {
        font-size: 16px;
    }

    /* Custom Pagination */
    .product-custom-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        padding: 15px 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        flex-wrap: wrap;
        gap: 15px;
    }

    .product-pagination-info {
        color: #6c757d;
        font-size: 14px;
    }

    .product-pagination-controls {
        display: flex;
        gap: 5px;
        align-items: center;
    }

    .product-pagination-btn {
        padding: 8px 12px;
        border: 1px solid #e0e0e0;
        background: white;
        color: #2c3e50;
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 14px;
        min-width: 40px;
        text-align: center;
    }

    .product-pagination-btn:hover:not(:disabled) {
        border-color: #667eea;
        color: #667eea;
        background: #f8f9ff;
    }

    .product-pagination-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .product-pagination-btn.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: transparent;
    }

    /* Modal Styling */
    .product-modal .modal-dialog {
        margin-top: 50px;
    }

    .product-modal-content {
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }

    .product-modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 12px 12px 0 0;
        padding: 20px 25px;
        border-bottom: none;
    }

    .product-modal-header .modal-title {
        font-size: 20px;
        font-weight: 600;
    }

    .product-modal-header .close {
        color: white;
        opacity: 1;
        text-shadow: none;
    }

    .product-modal-header .close:hover {
        opacity: 0.8;
    }

    .product-modal-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .product-modal-body {
        padding: 25px;
    }

    /* Hide DataTables Default Elements */
    .dataTables_length,
    .dataTables_filter,
    .dataTables_info,
    .dataTables_paginate,
    .dt-buttons {
        display: none !important;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .product-page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .product-header-actions {
            flex-wrap: wrap;
            width: 100%;
        }

        .product-header-actions .btn {
            flex: 1;
            min-width: 150px;
        }

        .product-nav-container {
            flex-direction: column;
            align-items: stretch;
        }

        .product-nav-search {
            max-width: 100%;
        }

        .product-custom-pagination {
            flex-direction: column;
            align-items: stretch;
        }

        .product-pagination-controls {
            justify-content: center;
        }
    }

    @media (max-width: 576px) {
        .product-filter-row {
            flex-direction: column;
            align-items: stretch;
        }

        .product-filter-group {
            flex: 1;
        }
    }
</style>
@endpush

@push('scripts')
<script>

    $("ul#product").siblings('a').attr('aria-expanded','true');
    $("ul#product").addClass("show");
    $("ul#product #product-list-menu").addClass("active");

    @if(config('database.connections.saleprosaas_landlord'))
        if(localStorage.getItem("message")) {
            alert(localStorage.getItem("message"));
            localStorage.removeItem("message");
        }

        numberOfProduct = <?php echo json_encode($numberOfProduct)?>;
        $.ajax({
            type: 'GET',
            async: false,
            url: '{{route("package.fetchData", $general_setting->package_id)}}',
            success: function(data) {
                if(data['number_of_product'] > 0 && data['number_of_product'] <= numberOfProduct) {
                    $("a.product-add-btn").addClass('d-none');
                }
            }
        });
    @endif

    function confirmDelete() {
        if (confirm("Are you sure want to delete?")) {
            return true;
        }
        return false;
    }

    var columns = [{"data": "key"},{"data": "name"},{"data": "code"},{"data": "brand"},{"data": "category"},{"data": "qty"},{"data": "unit"},{"data": "price"},{"data": "cost"},{"data": "stock_worth"}];
    var field_name = <?php echo json_encode($field_name) ?>;
    for(i = 0; i < field_name.length; i++) {
        columns.push({"data": field_name[i]});
    }
    columns.push({"data": "options"});

    var warehouse = [];
    var variant = [];
    var qty = [];
    var htmltext;
    var slidertext;
    var product_id = [];
    var all_permission = <?php echo json_encode($all_permission) ?>;
    var role_id = <?php echo json_encode($role_id) ?>;
    var user_verified = <?php echo json_encode(env('USER_VERIFIED')) ?>;
    var logoUrl = <?php echo json_encode(url('logo', $general_setting->site_logo)) ?>;
    var warehouse_id = <?php echo json_encode($warehouse_id); ?>;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $("#warehouse_id").val(warehouse_id);

    $( "#select_all" ).on( "change", function() {
        if ($(this).is(':checked')) {
            $("tbody input[type='checkbox']").prop('checked', true);
        }
        else {
            $("tbody input[type='checkbox']").prop('checked', false);
        }
    });

    $(document).on("click", "tr.product-link td:not(:first-child, :last-child)", function() {
        productDetails( $(this).parent().data('product'), $(this).parent().data('imagedata') );
    });

    $(document).on("click", ".view", function(){
        var product = $(this).parent().parent().parent().parent().parent().data('product');
        var imagedata = $(this).parent().parent().parent().parent().parent().data('imagedata');
        productDetails(product, imagedata);
    });

    $("#print-btn").on("click", function() {
          var divToPrint=document.getElementById('product-details');
          var newWin=window.open('','Print-Window');
          newWin.document.open();
          newWin.document.write('<link rel="stylesheet" href="<?php echo asset('vendor/bootstrap/css/bootstrap.min.css') ?>" type="text/css"><style type="text/css">@media print {.modal-dialog { max-width: 1000px;} }</style><body onload="window.print()">'+divToPrint.innerHTML+'</body>');
          newWin.document.close();
          setTimeout(function(){newWin.close();},10);
    });

    function productDetails(product, imagedata) {
        product[11] = product[11].replace(/@/g, '"');
        htmltext = slidertext = '';

        htmltext = '<p><strong>{{__("db.Type")}}: </strong>'+product[0]+
            '</p><p><strong>{{__("db.name")}}: </strong>'+product[1]+
            '</p><p><strong>{{__("db.Code")}}: </strong>'+product[2]+
            '</p><p><strong>{{__("db.Brand")}}: </strong>'+product[3]+
            '</p><p><strong>{{__("db.category")}}: </strong>'+product[4]+
            '</p><p><strong>{{__("db.Quantity")}}: </strong>'+product[17]+
            '</p><p><strong>{{__("db.Unit")}}: </strong>'+product[5]+
            '</p><p><strong>{{__("db.Cost")}}: </strong>'+product[6]+
            '</p><p><strong>{{__("db.Price")}}: </strong>'+product[7]+
            '</p><p><strong>{{__("db.Tax")}}: </strong>'+product[8]+
            '</p><p><strong>{{__("db.Tax Method")}} : </strong>'+product[9]+
            '</p><p><strong>{{__("db.Alert Quantity")}} : </strong>'+product[10]+
            '</p><p><strong>{{__("db.Product Details")}}: </strong></p>'+product[11];

        if(product[18]) {
            var product_image = product[18].split(",");
            if(product_image.length > 1) {
                slidertext = '<div id="product-img-slider" class="carousel slide" data-ride="carousel"><div class="carousel-inner">';
                for (var i = 0; i < product_image.length; i++) {
                    if(!i)
                        slidertext += '<div class="carousel-item active"><img src="images/product/'+product_image[i]+'" height="300" width="100%"></div>';
                    else
                        slidertext += '<div class="carousel-item"><img src="images/product/'+product_image[i]+'" height="300" width="100%"></div>';
                }
                slidertext += '</div><a class="carousel-control-prev" href="#product-img-slider" data-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="sr-only">Previous</span></a><a class="carousel-control-next" href="#product-img-slider" data-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="sr-only">Next</span></a></div>';
            }
            else {
                slidertext = '<img src="images/product/'+product[18]+'" height="300" width="100%">';
            }
        }
        else {
            slidertext = '<img src="images/product/zummXD2dvAtI.png" height="300" width="100%">';
        }
        $("#combo-header").text('');
        $("table.item-list thead").remove();
        $("table.item-list tbody").remove();
        $("table.product-warehouse-list thead").remove();
        $("table.product-warehouse-list tbody").remove();
        $(".product-variant-list thead").remove();
        $(".product-variant-list tbody").remove();
        $(".product-variant-warehouse-list thead").remove();
        $(".product-variant-warehouse-list tbody").remove();
        $("#product-warehouse-section").addClass('d-none');
        $("#product-variant-section").addClass('d-none');
        $("#product-variant-warehouse-section").addClass('d-none');
        if(product[0] == 'combo') {
            $("#combo-header").text('{{__("db.Combo Products")}}');
            product_list = product[13].split(",");
            variant_list = product[14].split(",");
            qty_list = product[15].split(",");
            price_list = product[16].split(",");
            $(".item-list thead").remove();
            $(".item-list tbody").remove();
            var newHead = $("<thead>");
            var newBody = $("<tbody>");
            var newRow = $("<tr>");
            newRow.append('<th>{{__("db.product")}}</th><th>{{__("db.Quantity")}}</th><th>{{__("db.Price")}}</th>');
            newHead.append(newRow);

            $(product_list).each(function(i) {
                if(!variant_list[i])
                    variant_list[i] = 0;
                $.get('products/getdata/' + product_list[i] + '/' + variant_list[i], function(data) {
                    var newRow = $("<tr>");
                    var cols = '';
                    cols += '<td>' + data['name'] +' [' + data['code'] + ']</td>';
                    cols += '<td>' + qty_list[i] + '</td>';
                    cols += '<td>' + price_list[i] + '</td>';

                    newRow.append(cols);
                    newBody.append(newRow);
                });
            });

            $("table.item-list").append(newHead);
            $("table.item-list").append(newBody);
        }
        if(product[0] == 'standard' || product[0] == 'combo') {
            if(product[19]) {
                $.get('products/variant-data/' + product[12], function(variantData) {
                    var newHead = $("<thead>");
                    var newBody = $("<tbody>");
                    var newRow = $("<tr>");
                    newRow.append('<th>{{__("db.Variant")}}</th><th>{{__("db.Item Code")}}</th><th>{{__("db.Additional Cost")}}</th><th>{{__("db.Additional Price")}}</th><th>{{__("db.Qty")}}</th>');
                    newHead.append(newRow);
                    $.each(variantData, function(i) {
                        var newRow = $("<tr>");
                        var cols = '';
                        cols += '<td>' + variantData[i]['name'] + '</td>';
                        cols += '<td>' + variantData[i]['item_code'] + '</td>';
                        if(variantData[i]['additional_cost'])
                            cols += '<td>' + variantData[i]['additional_cost'] + '</td>';
                        else
                            cols += '<td>0</td>';
                        if(variantData[i]['additional_price'])
                            cols += '<td>' + variantData[i]['additional_price'] + '</td>';
                        else
                            cols += '<td>0</td>';
                        cols += '<td>' + variantData[i]['qty'] + '</td>';

                        newRow.append(cols);
                        newBody.append(newRow);
                    });
                    $("table.product-variant-list").append(newHead);
                    $("table.product-variant-list").append(newBody);
                });
                $("#product-variant-section").removeClass('d-none');
            }
            if(role_id <= 2) {
                $.get('products/product_warehouse/' + product[12], function(data) {
                    if(data.product_warehouse[0].length != 0) {
                        warehouse = data.product_warehouse[0];
                        qty = data.product_warehouse[1];
                        batch = data.product_warehouse[2];
                        expired_date = data.product_warehouse[3];
                        imei_numbers = data.product_warehouse[4];
                        var newHead = $("<thead>");
                        var newBody = $("<tbody>");
                        var newRow = $("<tr>");
                        var productQty = 0;
                        newRow.append('<th>{{__("db.Warehouse")}}</th><th>{{__("db.Batch No")}}</th><th>{{__("db.Expired Date")}}</th><th>{{__("db.Quantity")}}</th><th>{{__("db.IMEI or Serial Numbers")}}</th>');
                        newHead.append(newRow);
                        $.each(warehouse, function(index) {
                            var newRow = $("<tr>");
                            var cols = '';
                            cols += '<td>' + warehouse[index] + '</td>';
                            cols += '<td>' + batch[index] + '</td>';
                            cols += '<td>' + expired_date[index] + '</td>';
                            cols += '<td>' + qty[index] + '</td>';
                            if (imei_numbers.length <= index) {
                                cols += '<td style="max-height: 100px; overflow-y: auto; word-break: break-word; white-space: normal; display: block; padding-right: 10px;">' + 'N/A' + '</td>';
                            } else {
                                cols += '<td style="max-height: 100px; overflow-y: auto; word-break: break-word; white-space: normal; display: block; padding-right: 10px;">' + imei_numbers[index].split(',').join(",<br/>") + '</td>';
                            }

                            newRow.append(cols);
                            newBody.append(newRow);
                            $("table.product-warehouse-list").append(newHead);
                            $("table.product-warehouse-list").append(newBody);
                        });
                        $("#product-warehouse-section").removeClass('d-none');
                    }
                    if(data.product_variant_warehouse[0].length != 0) {
                        warehouse = data.product_variant_warehouse[0];
                        variant = data.product_variant_warehouse[1];
                        qty = data.product_variant_warehouse[2];
                        var newHead = $("<thead>");
                        var newBody = $("<tbody>");
                        var newRow = $("<tr>");
                        newRow.append('<th>{{__("db.Warehouse")}}</th><th>{{__("db.Variant")}}</th><th>{{__("db.Quantity")}}</th>');
                        newHead.append(newRow);
                        $.each(warehouse, function(index){
                            var newRow = $("<tr>");
                            var cols = '';
                            cols += '<td>' + warehouse[index] + '</td>';
                            cols += '<td>' + variant[index] + '</td>';
                            cols += '<td>' + qty[index] + '</td>';

                            newRow.append(cols);
                            newBody.append(newRow);
                            $("table.product-variant-warehouse-list").append(newHead);
                            $("table.product-variant-warehouse-list").append(newBody);
                        });
                        $("#product-variant-warehouse-section").removeClass('d-none');
                    }
                });
            }
        }

        $('#product-content').html(htmltext);
        $('#slider-content').html(slidertext);
        $('#product-details').modal('show');
        $('#product-img-slider').carousel(0);
    }

    var table;
    $(document).ready(function() {
        table = $('#product-data-table').DataTable({
            responsive: true,
            fixedHeader: {
                header: true,
                footer: true
            },
            "processing": true,
            "serverSide": true,
            "ajax":{
                url:"products/product-data",
                data:{
                    all_permission: all_permission,
                    warehouse_id: warehouse_id,
                },
                dataType: "json",
                type:"post"
            },
            "createdRow": function( row, data, dataIndex ) {
                $(row).addClass('product-link');
                $(row).attr('data-product', data['product']);
                $(row).attr('data-imagedata', data['imagedata']);
                $(row).data('productId', data['id']);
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
            order:[['2', 'asc']],
            'columnDefs': [
                {
                    "orderable": false,
                    'targets': [0, 9, 10]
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
            'select': { style: 'multi', selector: 'td:first-child'},
            'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
            dom: '<"row"lfB>rtip',
            buttons: [
                {
                    extend: 'pdf',
                    text: '<i title="export to pdf" class="fa fa-file-pdf-o"></i>',
                    exportOptions: {
                        columns: ':visible:not(.not-exported)',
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
                        columns: ':visible:not(.not-exported)',
                        rows: ':visible',
                        format: {
                            body: function ( data, row, column, node ) {
                                if (column === 0 && (data.indexOf('<img src=') !== -1)) {
                                    var regex = /<img.*?src=['"](.*?)['"]/;
                                    data = regex.exec(data)[1];
                                }
                                return data;
                            }
                        }
                    }
                },
                {
                    extend: 'csv',
                    text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
                    exportOptions: {
                        columns: ':visible:not(.not-exported)',
                        rows: ':visible',
                        format: {
                            body: function ( data, row, column, node ) {
                                if (column === 0 && (data.indexOf('<img src=') !== -1)) {
                                    var regex = /<img.*?src=['"](.*?)['"]/;
                                    data = regex.exec(data)[1];
                                }
                                return data;
                            }
                        }
                    }
                },
                {
                    extend: 'print',
                    title: '',
                    text: '<i title="print" class="fa fa-print"></i>',
                    exportOptions: {
                        columns: ':visible:not(.not-exported)',
                        rows: ':visible',
                        stripHtml: false
                    },
                    repeatingHead: {
                        logo: logoUrl,
                        logoPosition: 'left',
                        logoStyle: '',
                        title: '<h3>Product List</h3>'
                    }
                },
                {
                    text: '<i title="delete" class="dripicons-cross"></i>',
                    className: 'buttons-delete',
                    action: function ( e, dt, node, config ) {
                        if(user_verified == '1') {
                            product_id.length = 0;
                            $(':checkbox:checked').each(function(i){
                                if(i){
                                    var $row = $(this).closest('tr');
                                    var explicitId = $row.data('productId');
                                    if(explicitId !== undefined && explicitId !== null) {
                                        product_id.push(parseInt(explicitId));
                                    } else {
                                        var product_data = $row.data('product');
                                        if(product_data && product_data[12] !== undefined) {
                                            var fallbackId = parseInt(product_data[12]);
                                            if(!isNaN(fallbackId)) product_id.push(fallbackId);
                                        }
                                    }
                                }
                            });
                            product_id = product_id.filter(function(v){ return typeof v === 'number' && !isNaN(v); });
                            console.log('Final product_id array before deletion:', product_id);
                            if(product_id.length && confirmDelete()) {
                                $.ajax({
                                    type:'POST',
                                    url:'products/deletebyselection',
                                    data:{
                                        productIdArray: product_id
                                    },
                                    success:function(data) {
                                        alert(data);
                                        dt.rows({ page: 'current', selected: true }).remove().draw(false);
                                    }
                                });
                            }
                            else if(!product_id.length)
                                alert('No product is selected!');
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
            "drawCallback": function(settings) {
                updateCustomPagination();
            }
        });

        // Custom search functionality
        $('#product-nav-search-input').on('keyup', function() {
            table.search(this.value).draw();
        });

        // Show Row dropdown toggle
        $('#product-show-row-btn').on('click', function(e) {
            e.stopPropagation();
            $('#product-show-row-dropdown').toggleClass('show');
            $('#product-export-dropdown').removeClass('show');
        });

        // Export dropdown toggle
        $('#product-export-btn').on('click', function(e) {
            e.stopPropagation();
            $('#product-export-dropdown').toggleClass('show');
            $('#product-show-row-dropdown').removeClass('show');
        });

        // Close dropdowns when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.product-show-row-container').length) {
                $('#product-show-row-dropdown').removeClass('show');
            }
            if (!$(e.target).closest('.product-export-container').length) {
                $('#product-export-dropdown').removeClass('show');
            }
            // Close action menus
            $('.product-action-menu-dropdown').removeClass('show');
        });

        // Column visibility toggle
        $('.column-toggle').on('change', function() {
            var column = table.column($(this).data('column'));
            column.visible(!column.visible());
        });

        // Export button handlers
        $('#export-pdf').on('click', function() {
            table.button('.buttons-pdf').trigger();
            $('#product-export-dropdown').removeClass('show');
        });

        $('#export-excel').on('click', function() {
            table.button('.buttons-excel').trigger();
            $('#product-export-dropdown').removeClass('show');
        });

        $('#export-csv').on('click', function() {
            table.button('.buttons-csv').trigger();
            $('#product-export-dropdown').removeClass('show');
        });

        $('#export-print').on('click', function() {
            table.button('.buttons-print').trigger();
            $('#product-export-dropdown').removeClass('show');
        });

        // Action menu toggle
        $(document).on('click', '.product-action-menu-btn', function(e) {
            e.stopPropagation();
            var dropdown = $(this).next('.product-action-menu-dropdown');
            $('.product-action-menu-dropdown').not(dropdown).removeClass('show');
            dropdown.toggleClass('show');
        });
    });

    // Custom pagination function
    function updateCustomPagination() {
        var info = table.page.info();
        
        // Update info text
        $('#product-pagination-info').html(
            'Showing ' + (info.start + 1) + ' to ' + info.end + ' of ' + info.recordsDisplay + ' entries'
        );
        
        // Generate pagination controls
        var controls = '';
        
        // Previous button
        controls += '<button class="product-pagination-btn" id="product-prev-btn" ' + 
                    (info.page === 0 ? 'disabled' : '') + '>Previous</button>';
        
        // Page numbers
        var pages = generatePageNumbers(info.page, info.pages);
        pages.forEach(function(page) {
            if (page === '...') {
                controls += '<span class="product-pagination-btn" disabled>...</span>';
            } else {
                controls += '<button class="product-pagination-btn ' + 
                           (page === info.page ? 'active' : '') + 
                           '" data-page="' + page + '">' + (page + 1) + '</button>';
            }
        });
        
        // Next button
        controls += '<button class="product-pagination-btn" id="product-next-btn" ' + 
                    (info.page >= info.pages - 1 ? 'disabled' : '') + '>Next</button>';
        
        $('#product-pagination-controls').html(controls);
        
        // Bind click events
        $('#product-prev-btn').on('click', function() {
            table.page('previous').draw('page');
        });
        
        $('#product-next-btn').on('click', function() {
            table.page('next').draw('page');
        });
        
        $('.product-pagination-btn[data-page]').on('click', function() {
            table.page(parseInt($(this).data('page'))).draw('page');
        });
    }

    function generatePageNumbers(current, total) {
        var pages = [];
        var delta = 2;
        
        if (total <= 7) {
            for (var i = 0; i < total; i++) {
                pages.push(i);
            }
        } else {
            if (current <= delta + 1) {
                for (var i = 0; i < delta + 3; i++) {
                    pages.push(i);
                }
                pages.push('...');
                pages.push(total - 1);
            } else if (current >= total - delta - 2) {
                pages.push(0);
                pages.push('...');
                for (var i = total - (delta + 3); i < total; i++) {
                    pages.push(i);
                }
            } else {
                pages.push(0);
                pages.push('...');
                for (var i = current - delta; i <= current + delta; i++) {
                    pages.push(i);
                }
                pages.push('...');
                pages.push(total - 1);
            }
        }
        
        return pages;
    }

    if(all_permission.indexOf("products-delete") == -1)
        $('.buttons-delete').addClass('d-none');

    $('select').selectpicker();

</script>
@endpush
