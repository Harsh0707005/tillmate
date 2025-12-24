@extends('backend.layout.main') @section('content')

<x-success-message key="message" />
<x-error-message key="not_permitted" />

<section style="padding:0;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">MENU</a>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">PURCHASE REFUNDS</span>
    </div>
    
    <div class="container-fluid">
        <!-- Purchase Return Page Header Container -->
        <div class="purchase-page-header">
            <h1 class="purchase-page-title">Purchase Returns</h1>
            <div class="purchase-header-buttons">
                @if(in_array("purchase-return-add", $all_permission))
                    <a href="#" data-toggle="modal" data-target="#add-purchase-return" class="btn purchase-add-btn">+ Add Return</a>
                @endif
            </div>
        </div>
        
        <!-- Purchase Return Navigation Container -->
        <div class="purchase-nav-container">
            <div class="purchase-nav-right">
                <!-- Search Input -->
                <div class="purchase-nav-search">
                    <span class="purchase-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="purchase-nav-search-input" id="return-search-input" placeholder="Search by reference or ID">
                </div>
                
                <!-- Filter Button -->
                <div class="purchase-nav-dropdown purchase-filter-container">
                    <button class="purchase-nav-dropdown-btn purchase-nav-filter-btn" type="button" id="return-filter-btn">
                        <span class="purchase-nav-filter-icon">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 3.33333H14" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2 3.33333H9.33333" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.66669 7.99935H14" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2 7.99935H4" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12 12.6673H14" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2 12.6673H9.33333" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M11.6095 2.39052C12.1302 2.91122 12.1302 3.75544 11.6095 4.27614C11.0888 4.79684 10.2445 4.79684 9.72384 4.27614C9.20314 3.75545 9.20314 2.91122 9.72384 2.39052C10.2445 1.86983 11.0888 1.86983 11.6095 2.39052" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.27614 7.05654C6.79684 7.57724 6.79684 8.42146 6.27614 8.94216C5.75545 9.46286 4.91122 9.46286 4.39052 8.94216C3.86983 8.42146 3.86983 7.57724 4.39052 7.05654C4.91122 6.53584 5.75544 6.53584 6.27614 7.05654" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M11.6095 11.7245C12.1302 12.2452 12.1302 13.0894 11.6095 13.6101C11.0888 14.1308 10.2445 14.1308 9.72384 13.6101C9.20314 13.0894 9.20314 12.2452 9.72384 11.7245C10.2445 11.2038 11.0888 11.2038 11.6095 11.7245" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="purchase-nav-dropdown-text">Filter</span>
                    </button>
                    
                    <!-- Filter Dropdown -->
                    <div class="purchase-filter-dropdown" id="return-filter-dropdown">
                        {!! Form::open(['route' => 'return-purchase.index', 'method' => 'get', 'id' => 'return-filter-form']) !!}
                        <!-- Filter by Date Section -->
                        <div class="purchase-filter-section">
                            <div class="purchase-filter-section-header">
                                <h4 class="purchase-filter-section-title">Filter by Date</h4>
                            </div>
                            <div class="purchase-filter-date-wrapper">
                                <div class="purchase-filter-date-display">
                                    <input type="text" class="purchase-filter-daterangepicker form-control daterangepicker-field" value="{{$starting_date}} To {{$ending_date}}" required />
                                    <input type="hidden" name="starting_date" value="{{$starting_date}}" />
                                    <input type="hidden" name="ending_date" value="{{$ending_date}}" />
                                    <span class="purchase-filter-date-icon">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6.25278 2.50195V5.00299" stroke="black" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M13.756 2.50195V5.00299" stroke="black" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M2.50122 7.92075H17.5075" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <rect x="2.50122" y="3.75195" width="15.0062" height="13.7557" rx="3" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Filter by Location Section -->
                        <div class="purchase-filter-section @if(\Auth::user()->role_id > 2){{'d-none'}}@endif">
                            <div class="purchase-filter-section-header">
                                <h4 class="purchase-filter-section-title">Filter by Location</h4>
                            </div>
                            <div class="purchase-filter-location-wrapper">
                                <div class="purchase-filter-location-badges" id="return-filter-location-badges">
                                    @if($warehouse_id == 0)
                                        <span class="purchase-filter-location-badge" data-value="0">
                                            <span class="purchase-filter-badge-text">{{__('db.All Warehouse')}}</span>
                                            <span class="purchase-filter-badge-close">×</span>
                                        </span>
                                    @else
                                        @foreach($lims_warehouse_list as $warehouse)
                                            @if($warehouse->id == $warehouse_id)
                                                <span class="purchase-filter-location-badge" data-value="{{$warehouse->id}}">
                                                    <span class="purchase-filter-badge-text">{{$warehouse->name}}</span>
                                                    <span class="purchase-filter-badge-close">×</span>
                                                </span>
                                            @endif
                                        @endforeach
                                    @endif
                                </div>
                                <select id="return-filter-warehouse-id" name="warehouse_id" class="selectpicker form-control purchase-filter-warehouse-select" data-live-search="true" data-live-search-style="begins" style="display: none;">
                                    <option value="0" @if($warehouse_id == 0) selected @endif>{{__('db.All Warehouse')}}</option>
                                    @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}" @if($warehouse->id == $warehouse_id) selected @endif>{{$warehouse->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <!-- Filter Submit Button -->
                        <div class="purchase-filter-section">
                            <button type="submit" class="purchase-filter-submit-btn">Apply Filter</button>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Purchase Return List Content -->
    <div class="purchase-content-section" id="return-list-content">
        
        <!-- Mobile Cards View -->
        <div class="purchase-return-cards-mobile" id="purchase-return-cards-mobile">
            <!-- Cards will be populated dynamically from DataTable -->
        </div>
        
        <div class="table-responsive">
            <table id="return-table" class="table purchase-list modern-table" style="width: 100%">
                <thead>
                    <tr>
                        <th class="not-exported"></th>
                        <th>{{__('db.date')}}</th>
                        <th>{{__('db.reference')}}</th>
                        <th>{{__('db.Purchase Reference')}}</th>
                        <th>{{__('db.Warehouse')}}</th>
                        <th>{{__('db.Supplier')}}</th>
                        <th>{{__('db.grand total')}}</th>
                        <th class="not-exported">{{__('db.action')}}</th>
                    </tr>
                </thead>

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
        <div class="purchase-pagination-container">
            <!-- Left: Page Info -->
            <div class="purchase-pagination-left">
                <span class="purchase-pagination-info">Page 1 of 1</span>
            </div>
            
            <!-- Middle: Pagination Buttons -->
            <div class="purchase-pagination-middle">
                <button class="purchase-pagination-btn purchase-pagination-prev" type="button" disabled>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <!-- Page numbers will be dynamically generated -->
                <button class="purchase-pagination-btn purchase-pagination-next" type="button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <!-- Right: Rows Per Page -->
            <div class="purchase-pagination-right">
                <div class="purchase-pagination-rows">
                    <span class="purchase-pagination-rows-text">10 data per row</span>
                    <span class="purchase-pagination-rows-arrow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<div id="return-details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
      <div class="modal-content">
        <div class="container mt-3 pb-2 border-bottom">
        <div class="row">
            <div class="col-md-6 d-print-none">
                <button id="print-btn" type="button" class="btn btn-default btn-sm"><i class="dripicons-print"></i> {{__('db.Print')}}</button>
            </div>
            <div class="col-md-6 d-print-none">
                <button type="button" id="close-btn" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="col-md-12">
                <h3 id="exampleModalLabel" class="modal-title text-center container-fluid">{{$general_setting->site_title}}</h3>
            </div>
            <div class="col-md-12 text-center">
                <i style="font-size: 15px;">{{__('db.Purchase Return Details')}}</i>
            </div>
        </div>
    </div>
            <div id="return-content" class="modal-body">
            </div>
            <br>
            <table class="table table-bordered product-return-list">
                <thead>
                    <th>#</th>
                    <th>{{__('db.product')}}</th>
                    <th>{{__('db.Batch No')}}</th>
                    <th>{{__('db.Qty')}}</th>
                    <th>{{__('db.Unit Price')}}</th>
                    <th>{{__('db.Tax')}}</th>
                    <th>{{__('db.Discount')}}</th>
                    <th>{{__('db.Subtotal')}}</th>
                </thead>
                <tbody>
                </tbody>
            </table>
            <div id="return-footer" class="modal-body"></div>
      </div>
    </div>
</div>

@endsection

@push('scripts')
<script type="text/javascript">
    
    // Mobile Card Toggle Function
    function togglePurchaseReturnCard(headerElement) {
        const card = headerElement.closest('.purchase-return-card-mobile');
        const isExpanded = card.classList.contains('expanded');

        if (isExpanded) {
            card.classList.remove('expanded');
            headerElement.classList.remove('expanded');
        } else {
            card.classList.add('expanded');
            headerElement.classList.add('expanded');
        }
    }

    // Function to populate mobile cards from DataTable data
    function populatePurchaseReturnMobileCards(api) {
        var container = $('#purchase-return-cards-mobile');
        container.empty();
        
        api.rows({ page: 'current' }).every(function() {
            var data = this.data();
            var returnData = data['return'];
            
            if (!returnData) return;
            
            var card = `
                <div class="purchase-return-card-mobile" data-return='${JSON.stringify(returnData)}'>
                    <div class="purchase-return-card-header" onclick="togglePurchaseReturnCard(this)">
                        <div class="purchase-return-card-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5.83333 14.1667L2.5 10.8333L5.83333 7.5" stroke="#2D71F8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2.5 10.8333H12.5C15.2614 10.8333 17.5 8.59476 17.5 5.83333V5" stroke="#2D71F8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="purchase-return-card-title">
                            <span class="purchase-return-card-ref">${data.reference_no || 'N/A'}</span>
                            <span class="purchase-return-card-date">${data.date || ''}</span>
                        </div>
                        <div class="purchase-return-card-expand-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="#6B7280" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                    <div class="purchase-return-card-body">
                        <div class="purchase-return-card-details">
                            <div class="purchase-return-card-detail-row">
                                <span class="purchase-return-card-label">Purchase Reference</span>
                                <span class="purchase-return-card-value">${data.purchase_reference || 'N/A'}</span>
                            </div>
                            <div class="purchase-return-card-detail-row">
                                <span class="purchase-return-card-label">Warehouse</span>
                                <span class="purchase-return-card-value">${data.warehouse || 'N/A'}</span>
                            </div>
                            <div class="purchase-return-card-detail-row">
                                <span class="purchase-return-card-label">Supplier</span>
                                <span class="purchase-return-card-value">${data.supplier || 'N/A'}</span>
                            </div>
                            <div class="purchase-return-card-detail-row">
                                <span class="purchase-return-card-label">Grand Total</span>
                                <span class="purchase-return-card-value purchase-return-card-total">${data.grand_total || '0.00'}</span>
                            </div>
                        </div>
                        <div class="purchase-return-card-actions">
                            <button type="button" class="purchase-return-card-action-btn purchase-return-card-action-view" onclick="event.stopPropagation(); returnDetails(${JSON.stringify(returnData).replace(/"/g, '&quot;')});">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.41421 6.58579C10.1953 7.36684 10.1953 8.63317 9.41421 9.41421C8.63317 10.1953 7.36684 10.1953 6.58579 9.41421C5.80474 8.63317 5.80474 7.36684 6.58579 6.58579C7.36684 5.80474 8.63317 5.80474 9.41421 6.58579" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2 8C2 7.56 2.10133 7.12533 2.29733 6.72467C3.30733 4.66 5.53933 3.33333 8 3.33333C10.4607 3.33333 12.6927 4.66 13.7027 6.72467C13.8987 7.12533 14 7.56 14 8C14 8.44 13.8987 8.87467 13.7027 9.27533C12.6927 11.34 10.4607 12.6667 8 12.6667C5.53933 12.6667 3.30733 11.34 2.29733 9.27533C2.10133 8.87467 2 8.44 2 8Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                View
                            </button>
                        </div>
                    </div>
                </div>
            `;
            container.append(card);
        });
    }

    $("ul#return").siblings('a').attr('aria-expanded','true');
    $("ul#return").addClass("show");
    $("ul#return #purchase-return-menu").addClass("active");

    $(".daterangepicker-field").daterangepicker({
      callback: function(startDate, endDate, period){
        var starting_date = startDate.format('YYYY-MM-DD');
        var ending_date = endDate.format('YYYY-MM-DD');
        var title = starting_date + ' To ' + ending_date;
        $(this).val(title);
        $('input[name="starting_date"]').val(starting_date);
        $('input[name="ending_date"]').val(ending_date);
      }
    });

    var all_permission = <?php echo json_encode($all_permission) ?>;
    var return_id = [];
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

    $(document).on("click", "tr.return-link td:not(:first-child, :last-child)", function() {
        var returns = $(this).parent().data('return');
        returnDetails(returns);
    });

    $(document).on("click", ".view", function() {
        var returns = $(this).parent().parent().parent().parent().parent().data('return');
        returnDetails(returns);
    });

    $("#print-btn").on("click", function(){
        var divContents = document.getElementById("return-details").innerHTML;
        var a = window.open('');
        a.document.write('<html>');
        a.document.write('<body>');
        a.document.write('<style>body{font-family: sans-serif;line-height: 1.15;-webkit-text-size-adjust: 100%;}.d-print-none{display:none}.text-center{text-align:center}.row{width:100%;margin-right: -15px;margin-left: -15px;}.col-md-12{width:100%;display:block;padding: 5px 15px;}.col-md-6{width: 50%;float:left;padding: 5px 15px;}table{width:100%;margin-top:30px;}th{text-aligh:left}td{padding:10px}table,th,td{border: 1px solid black; border-collapse: collapse;}</style><style>@media print {.modal-dialog { max-width: 1000px;} }</style>');
        a.document.write(divContents);
        a.document.write('</body></html>');
        a.document.close();
        setTimeout(function(){a.close();},10);
        a.print();
    });

    var starting_date = $("input[name=starting_date]").val();
    var ending_date = $("input[name=ending_date]").val();
    var warehouse_id = $("#warehouse_id").val();
    var returnTable;

    returnTable = $('#return-table').DataTable( {
        "processing": true,
        "serverSide": true,
        "ajax":{
            url:"return-purchase/return-data",
            data:{
                all_permission: all_permission,
                starting_date: starting_date,
                ending_date: ending_date,
                warehouse_id: warehouse_id
            },
            dataType: "json",
            type:"post"
        },
        "createdRow": function( row, data, dataIndex ) {
            //alert(data);
            $(row).addClass('return-link');
            $(row).attr('data-return', data['return']);
        },
        "columns": [
            {"data": "key"},
            {"data": "date"},
            {"data": "reference_no"},
            {"data": "purchase_reference"},
            {"data": "warehouse"},
            {"data": "supplier"},
            {"data": "grand_total"},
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
        order:[['1', 'desc']],
        'columnDefs': [
            {
                "orderable": false,
                'targets': [0, 3, 4, 5, 6, 7]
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
        rowId: 'ObjectID',
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f><"d-none"B>>rt',
        buttons: [
            {
                extend: 'pdf',
                text: '<i title="export to pdf" class="fa fa-file-pdf-o"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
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
                    rows: ':visible'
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
                    rows: ':visible'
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
                    rows: ':visible'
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
                        return_id.length = 0;
                        $(':checkbox:checked').each(function(i){
                            if(i){
                                var returnData = $(this).closest('tr').data('return');
                                if (returnData) {
                                    return_id[i-1] = returnData[11];
                                }
                            }
                        });
                        if(return_id.length && confirm("Are you sure want to delete?")) {
                            $.ajax({
                                type:'POST',
                                url:'return-purchase/deletebyselection',
                                data:{
                                    returnIdArray: return_id
                                },
                                success:function(data){
                                    alert(data);
                                    //dt.rows({ page: 'current', selected: true }).deselect();
                                    dt.rows({ page: 'current', selected: true }).remove().draw(false);
                                }
                            });
                        }
                        else if(!return_id.length)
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
            datatable_sum(api, false);
            updatePagination();
            populatePurchaseReturnMobileCards(api);
        }
    } );

    // Search functionality
    $('#return-search-input').on('keyup', function() {
        returnTable.search(this.value).draw();
    });

    // Filter Dropdown Toggle
    $('#return-filter-btn').on('click', function(e) {
        e.stopPropagation();
        $('#return-filter-dropdown').toggleClass('show');
    });

    // Close dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.purchase-filter-container').length) {
            $('#return-filter-dropdown').removeClass('show');
        }
    });

    // Pagination functionality
    function updatePagination() {
        if (!returnTable) {
            return;
        }
        var info = returnTable.page.info();
        var currentPage = info.page + 1;
        var totalPages = info.pages;
        
        // Update page info
        $('.purchase-pagination-info').text('Page ' + currentPage + ' of ' + totalPages);
        
        // Update prev/next buttons
        $('.purchase-pagination-prev').prop('disabled', !info.page);
        $('.purchase-pagination-next').prop('disabled', !info.pageNext);
        
        // Update rows per page text
        var pageLength = info.length;
        var rowsText = pageLength === -1 ? 'All' : pageLength;
        $('.purchase-pagination-rows-text').text(rowsText + ' data per row');
    }

    // Pagination button handlers
    $('.purchase-pagination-prev').on('click', function() {
        if (!$(this).prop('disabled')) {
            returnTable.page('previous').draw('page');
        }
    });

    $('.purchase-pagination-next').on('click', function() {
        if (!$(this).prop('disabled')) {
            returnTable.page('next').draw('page');
        }
    });

    // Rows per page dropdown
    $('.purchase-pagination-rows').on('click', function(e) {
        e.stopPropagation();
        var $dropdown = $('<div>').addClass('purchase-pagination-rows-dropdown');
        var options = [10, 25, 50, -1];
        var labels = ['10', '25', '50', 'All'];
        
        var currentLength = returnTable.page.len();
        
        options.forEach(function(opt, index) {
            var $option = $('<div>')
                .addClass('purchase-pagination-rows-option')
                .text(labels[index])
                .data('value', opt);
            if (opt === currentLength) {
                $option.addClass('active');
            }
            $dropdown.append($option);
        });

        var $rows = $(this);
        var offset = $rows.offset();
        var containerOffset = $('.purchase-pagination-container').offset();
        
        $dropdown.css({
            position: 'absolute',
            top: offset.top - containerOffset.top + $rows.outerHeight() + 4,
            right: containerOffset.left + $('.purchase-pagination-container').outerWidth() - offset.left - $rows.outerWidth(),
            zIndex: 1000
        });

        $('.purchase-pagination-container').append($dropdown);

        $dropdown.on('click', '.purchase-pagination-rows-option', function(e) {
            e.stopPropagation();
            var value = $(this).data('value');
            returnTable.page.len(value).draw();
            $dropdown.remove();
        });

        setTimeout(function() {
            $(document).one('click', function() {
                $dropdown.remove();
            });
        }, 0);
    });

    function datatable_sum(dt_selector, is_calling_first) {
        if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
            var rows = dt_selector.rows( '.selected' ).indexes();

            $( dt_selector.column( 6 ).footer() ).html(dt_selector.cells( rows, 6, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
        else {
            $( dt_selector.column( 6 ).footer() ).html(dt_selector.cells( rows, 6, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

    function returnDetails(returns){
        $('input[name="return_id"]').val(returns[11]);
        var htmltext = '<strong>{{__("db.date")}}: </strong>'+returns[0]+'<br><strong>{{__("db.reference")}}: </strong>'+returns[1]+'<br><strong>{{__("db.Purchase Reference")}}: </strong>'+returns[22]+'<br><strong>{{__("db.Currency")}}: </strong>'+returns[24];
        if(returns[25])
            htmltext += '<br><strong>{{__("db.Exchange Rate")}}: </strong>'+returns[25]+'<br>';
        else
            htmltext += '<br><strong>{{__("db.Exchange Rate")}}: </strong>N/A<br>';
        if(returns[23])
            htmltext += '<strong>{{__("db.Attach Document")}}: </strong><a href="documents/purchase_return/'+returns[23]+'">Download</a><br>';
        htmltext += '<br><div class="row"><div class="col-md-6"><strong>{{__("db.From")}}:</strong><br>'+returns[2]+'<br>'+returns[3]+'<br>'+returns[4]+'</div><div class="col-md-6"><div class="float-right"><strong>{{__("db.To")}}:</strong><br>'+returns[5]+'<br>'+returns[6]+'<br>'+returns[7]+'<br>'+returns[8]+'<br>'+returns[9]+', '+returns[10]+'</div></div></div>';
        $.get('return-purchase/product_return/' + returns[11], function(data){
            $(".product-return-list tbody").remove();
            var name_code = data[0];
            var qty = data[1];
            var unit_code = data[2];
            var tax = data[3];
            var tax_rate = data[4];
            var discount = data[5];
            var subtotal = data[6];
            var batch_no = data[7];
            var newBody = $("<tbody>");
            $.each(name_code, function(index){
                var newRow = $("<tr>");
                var cols = '';
                cols += '<td><strong>' + (index+1) + '</strong></td>';
                cols += '<td>' + name_code[index] + '</td>';
                cols += '<td>' + batch_no[index] + '</td>';
                cols += '<td>' + qty[index] + ' ' + unit_code[index] + '</td>';
                cols += '<td>' + (subtotal[index] / qty[index]) + '</td>';
                cols += '<td>' + tax[index] + '(' + tax_rate[index] + '%)' + '</td>';
                cols += '<td>' + discount[index] + '</td>';
                cols += '<td>' + subtotal[index] + '</td>';
                newRow.append(cols);
                newBody.append(newRow);
            });

            var newRow = $("<tr>");
            cols = '';
            cols += '<td colspan=5><strong>{{__("db.Total")}}:</strong></td>';
            cols += '<td>' + returns[12] + '</td>';
            cols += '<td>' + returns[13] + '</td>';
            cols += '<td>' + returns[14] + '</td>';
            newRow.append(cols);
            newBody.append(newRow);

            var newRow = $("<tr>");
            cols = '';
            cols += '<td colspan=7><strong>{{__("db.Order Tax")}}:</strong></td>';
            cols += '<td>' + returns[15] + '(' + returns[16] + '%)' + '</td>';
            newRow.append(cols);
            newBody.append(newRow);

            var newRow = $("<tr>");
            cols = '';
            cols += '<td colspan=7><strong>{{__("db.grand total")}}:</strong></td>';
            cols += '<td>' + returns[17] + '</td>';
            newRow.append(cols);
            newBody.append(newRow);

            $("table.product-return-list").append(newBody);
        });
        var htmlfooter = '<p><strong>{{__("db.Return Note")}}:</strong> '+returns[18]+'</p><p><strong>{{__("db.Staff Note")}}:</strong> '+returns[19]+'</p><strong>{{__("db.Created By")}}:</strong><br>'+returns[20]+'<br>'+returns[21];
        $('#return-content').html(htmltext);
        $('#return-footer').html(htmlfooter);
        $('#return-details').modal('show');
    }

    if(all_permission.indexOf("returns-delete") == -1)
        $('.buttons-delete').addClass('d-none');

</script>
<script type="text/javascript" src="https://js.stripe.com/v3/"></script>
@endpush

@push('css')
<style>
    /* Purchase Page Header - Reuse from purchase list */
    .purchase-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
        margin-bottom: 20px;
    }

    .purchase-page-title {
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

    .purchase-header-buttons {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .purchase-add-btn,
    .purchase-import-btn {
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

    .purchase-add-btn:hover,
    .purchase-import-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
        color: var(--Greyscale-0, #FFF);
        text-decoration: none;
    }

    .purchase-nav-container {
        display: flex;
        padding: 0 20px 16px 20px;
        justify-content: flex-end;
        align-items: center;
        align-self: stretch;
    }

    .purchase-nav-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .purchase-nav-dropdown {
        position: relative;
    }

    .purchase-nav-dropdown-btn {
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

    .purchase-nav-dropdown-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .purchase-nav-search {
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

    .purchase-nav-search-input {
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

    .purchase-nav-search:focus-within {
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .purchase-filter-dropdown {
        display: none;
        position: absolute;
        width: 400px;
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

    .purchase-filter-dropdown.show {
        display: flex;
    }

    .purchase-filter-section {
        display: flex;
        padding: 12px;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    .purchase-filter-section-title {
        color: var(--text-black-900, #000);
        text-align: center;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        margin: 0;
    }

    .purchase-filter-date-display {
        display: flex;
        align-items: center;
        position: relative;
        width: 100%;
    }

    .purchase-filter-daterangepicker {
        flex: 1;
        height: 40px;
        padding: 8px 40px 8px 12px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    .purchase-filter-date-icon {
        position: absolute;
        right: 12px;
        display: flex;
        width: 20px;
        height: 20px;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }

    .purchase-filter-location-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        width: 100%;
        min-height: 40px;
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        cursor: pointer;
    }

    .purchase-filter-location-badge {
        display: flex;
        padding: 4px 8px;
        align-items: center;
        gap: 8px;
        border-radius: 6px;
        border: 1px solid var(--Greyscale-50, #F3F4F6);
        background: var(--Greyscale-0, #FFF);
    }

    .purchase-filter-submit-btn {
        display: flex;
        height: 40px;
        padding: 0 20px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        border: none;
        background: var(--Primary-500---Base, #2D71F8);
        color: var(--Greyscale-0, #FFF);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        width: 100%;
    }

    .purchase-filter-submit-btn:hover {
        background: #1e5fd8;
    }

    .purchase-content-section {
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

    .purchase-pagination-container {
        display: flex;
        padding: 16px 0;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        position: relative;
    }

    .purchase-pagination-left {
        display: flex;
        width: 200px;
        align-items: flex-end;
        gap: 10px;
    }

    .purchase-pagination-info {
        color: var(--Greyscale-400, #6A7282);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
    }

    .purchase-pagination-middle {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    .purchase-pagination-btn {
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

    .purchase-pagination-btn:hover:not(:disabled) {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .purchase-pagination-btn:disabled {
        background: var(--Greyscale-100, #E5E7EB);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        cursor: not-allowed;
        opacity: 0.6;
    }

    .purchase-pagination-right {
        display: flex;
        align-items: center;
    }

    .purchase-pagination-rows {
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

    .purchase-pagination-rows:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .purchase-pagination-rows-text {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
    }

    .purchase-pagination-rows-dropdown {
        position: absolute;
        background: var(--Greyscale-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 8px;
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        padding: 4px;
        min-width: 120px;
        z-index: 1000;
    }

    .purchase-pagination-rows-option {
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 6px;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .purchase-pagination-rows-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .purchase-pagination-rows-option.active {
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

    /* ==================== MOBILE CARDS STYLES ==================== */
    
    /* Mobile Cards Container */
    .purchase-return-cards-mobile {
        display: none;
        width: 100%;
        padding: 0;
        margin-top: 16px;
    }

    /* Mobile Card Item */
    .purchase-return-card-mobile {
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        border-left: none;
        border-right: none;
        border-radius: 0;
        margin-bottom: 0px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .purchase-return-card-mobile:first-child {
        border-top: 1px solid #e5e7eb;
    }

    /* Card Header */
    .purchase-return-card-header {
        display: flex;
        align-items: center;
        padding: 16px;
        cursor: pointer;
        background: #fff;
        transition: background 0.2s ease;
        gap: 12px;
    }

    .purchase-return-card-header:hover {
        background: #f9fafb;
    }

    .purchase-return-card-header.expanded {
        background: #f3f4f6;
        border-bottom: 1px solid #e5e7eb;
    }

    /* Card Icon */
    .purchase-return-card-icon {
        display: flex;
        width: 40px;
        height: 40px;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
        background: #EFF6FF;
        flex-shrink: 0;
    }

    .purchase-return-card-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Card Title */
    .purchase-return-card-title {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }

    .purchase-return-card-ref {
        color: #030712;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.4;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .purchase-return-card-date {
        color: #6B7280;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 400;
        line-height: 1.4;
    }

    /* Card Expand Icon */
    .purchase-return-card-expand-icon {
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .purchase-return-card-header.expanded .purchase-return-card-expand-icon {
        transform: rotate(180deg);
    }

    /* Card Body */
    .purchase-return-card-body {
        display: none;
        padding: 16px;
        background: #fafafa;
        border-top: none;
    }

    .purchase-return-card-mobile.expanded .purchase-return-card-body {
        display: block;
    }

    /* Card Details */
    .purchase-return-card-details {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 16px;
    }

    .purchase-return-card-detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .purchase-return-card-label {
        color: #6B7280;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 400;
    }

    .purchase-return-card-value {
        color: #030712;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 500;
        text-align: right;
    }

    .purchase-return-card-total {
        color: #059669;
        font-weight: 600;
        font-size: 14px;
    }

    /* Card Actions */
    .purchase-return-card-actions {
        display: flex;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px solid #e5e7eb;
    }

    .purchase-return-card-action-btn {
        flex: 1;
        display: flex;
        height: 36px;
        padding: 0 12px;
        justify-content: center;
        align-items: center;
        gap: 6px;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        background: #fff;
        color: #374151;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .purchase-return-card-action-btn:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }

    .purchase-return-card-action-view {
        background: #2D71F8;
        border-color: #2D71F8;
        color: #fff;
    }

    .purchase-return-card-action-view:hover {
        background: #1e5fd8;
        border-color: #1e5fd8;
        color: #fff;
    }

    /* Mobile Responsive Styles */
    @media (max-width: 767px) {
        /* Show mobile cards, hide table */
        .purchase-return-cards-mobile {
            display: block;
        }

        .table-responsive {
            display: none !important;
        }

        /* Full width navigation elements */
        .purchase-page-header {
            flex-direction: column;
            align-items: stretch;
            padding: 16px;
            gap: 12px;
        }

        .purchase-page-title {
            font-size: 22px;
            text-align: left;
        }

        .purchase-header-buttons {
            width: 100%;
        }

        .purchase-add-btn,
        .purchase-import-btn {
            width: 100%;
        }

        .purchase-nav-container {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            padding: 0 16px 16px 16px;
        }

        .purchase-nav-right {
            flex-direction: column;
            width: 100%;
            gap: 8px;
        }

        .purchase-nav-search {
            width: 100%;
            order: 1;
        }

        .purchase-nav-dropdown {
            width: 100%;
        }

        .purchase-nav-dropdown-btn {
            width: 100%;
            justify-content: center;
        }

        .purchase-filter-container {
            order: 2;
        }

        .purchase-filter-dropdown {
            width: calc(100vw - 32px);
            left: 0;
            right: 0;
        }

        /* Pagination mobile styles */
        .purchase-pagination-container {
            flex-direction: column;
            gap: 12px;
            padding: 16px 0;
        }

        .purchase-pagination-left {
            width: 100%;
            justify-content: center;
        }

        .purchase-pagination-middle {
            width: 100%;
            justify-content: center;
        }

        .purchase-pagination-right {
            width: 100%;
            justify-content: center;
        }

        /* Content section padding */
        .purchase-content-section {
            padding: 0 16px 16px 16px;
        }
    }
</style>
@endpush
