@extends('backend.layout.main')
@section('content')

<x-error-message key="not_permitted" />

<section class="purchase-reports-section">
    <div class="container-fluid">
        <!-- Purchase Reports Header -->
        <div class="purchase-reports-header">
            <h1 class="purchase-reports-title">{{ __('file.Purchase Report') }}</h1>
            <p class="purchase-reports-subtitle">{{ __('file.Manage your store purchases and inventory') }}</p>
        </div>

        <!-- Tab Navigation -->
        <div class="purchase-reports-tabs-container">
            <div class="purchase-reports-tabs">
                <button class="purchase-reports-tab purchase-reports-tab-active" data-tab="daily-purchase">
                    {{ __('file.Daily Purchase') }}
                </button>
                <button class="purchase-reports-tab" data-tab="monthly-purchase">
                    {{ __('file.Monthly Purchase') }}
                </button>
                <button class="purchase-reports-tab" data-tab="purchase-report">
                    {{ __('file.Purchase Report') }}
                </button>
            </div>
        </div>

        <!-- Tab Content -->
        <div class="purchase-reports-content">
            
            <!-- Daily Purchase Tab -->
            <div class="purchase-reports-tab-content purchase-reports-tab-content-active" id="daily-purchase-content">
                <div class="card">
                    <div class="card-body">
                        <!-- Daily Purchase Filters -->
                        <div class="purchase-reports-filters">
                            <div class="purchase-reports-filter-row">
                                <div class="purchase-reports-filter-item">
                                    <label class="purchase-reports-filter-label">{{ __('file.Warehouse') }}</label>
                                    <select class="selectpicker form-control" id="daily-purchase-warehouse-id" name="warehouse_id" data-live-search="true">
                                        <option value="0">{{ __('file.All Locations') }}</option>
                                        @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="purchase-reports-filter-item">
                                    <label class="purchase-reports-filter-label">{{ __('file.Year') }}</label>
                                    <select class="form-control" id="daily-purchase-year">
                                        @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                                        <option value="{{$i}}" {{ $i == $year ? 'selected' : '' }}>{{$i}}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Daily Purchase Calendar Navigation -->
                        <div class="purchase-reports-calendar-nav">
                            <button class="purchase-reports-nav-btn" id="daily-purchase-prev-month">
                                <i class="fa fa-arrow-left"></i> {{date("F", strtotime($prev_year.'-'.$prev_month.'-01'))}}
                            </button>
                            <h3 class="purchase-reports-month-title" id="daily-purchase-current-month">
                                {{date("F", strtotime($year.'-'.$month.'-01')).' '.$year}}
                            </h3>
                            <button class="purchase-reports-nav-btn" id="daily-purchase-next-month">
                                {{date("F", strtotime($next_year.'-'.$next_month.'-01'))}} <i class="fa fa-arrow-right"></i>
                            </button>
                        </div>

                        <!-- Daily Purchase Table -->
                        <div class="table-responsive mt-4">
                            <table class="table purchase-reports-table" id="daily-purchase-table">
                                <thead>
                                    <tr>
                                        <th>{{ __('file.Date') }}</th>
                                        <th>{{ __('file.Order Discount') }}</th>
                                        <th>{{ __('file.Product Tax') }}</th>
                                        <th>{{ __('file.Order Tax') }}</th>
                                        <th>{{ __('file.grand total') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="daily-purchase-tbody">
                                    @for($i = 1; $i <= $number_of_day; $i++)
                                        <tr class="{{ $year.'-'.$month.'-'.$i == date('Y').'-'.date('m').'-'.(int)date('d') ? 'today-row' : '' }}">
                                            <td><strong>{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}</strong></td>
                                            <td>{{ $order_discount[$i] ?? '-' }}</td>
                                            <td>{{ $total_tax[$i] ?? '-' }}</td>
                                            <td>{{ $order_tax[$i] ?? '-' }}</td>
                                            <td>{{ $grand_total[$i] ?? '-' }}</td>
                                        </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monthly Purchase Tab -->
            <div class="purchase-reports-tab-content" id="monthly-purchase-content">
                <div class="card">
                    <div class="card-body">
                        <!-- Monthly Purchase Filters -->
                        <div class="purchase-reports-filters">
                            <div class="purchase-reports-filter-row">
                                <div class="purchase-reports-filter-item">
                                    <label class="purchase-reports-filter-label">{{ __('file.Warehouse') }}</label>
                                    <select class="selectpicker form-control" id="monthly-purchase-warehouse-id" name="warehouse_id" data-live-search="true">
                                        <option value="0">{{ __('file.All Locations') }}</option>
                                        @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Monthly Purchase Year Navigation -->
                        <div class="purchase-reports-calendar-nav">
                            <button class="purchase-reports-nav-btn" id="monthly-purchase-prev-year">
                                <i class="fa fa-arrow-left"></i> {{$year - 1}}
                            </button>
                            <h3 class="purchase-reports-month-title" id="monthly-purchase-current-year">
                                {{ $year }} {{ __('file.Purchase') }}
                            </h3>
                            <button class="purchase-reports-nav-btn" id="monthly-purchase-next-year">
                                {{$year + 1}} <i class="fa fa-arrow-right"></i>
                            </button>
                        </div>

                        <!-- Monthly Purchase Table -->
                        <div class="table-responsive mt-4">
                            <table class="table purchase-reports-table" id="monthly-purchase-table">
                                <thead>
                                    <tr>
                                        <th>{{ __('file.Month') }}</th>
                                        <th>{{ __('file.Order Discount') }}</th>
                                        <th>{{ __('file.Product Tax') }}</th>
                                        <th>{{ __('file.Order Tax') }}</th>
                                        <th>{{ __('file.grand total') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="monthly-purchase-tbody">
                                    @php
                                        $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                                    @endphp
                                    @foreach($months as $index => $monthName)
                                        <tr>
                                            <td><strong>{{$monthName}}</strong></td>
                                            <td>{{ isset($monthly_order_discount[$index]) && $monthly_order_discount[$index] > 0 ? $monthly_order_discount[$index] : '-' }}</td>
                                            <td>{{ isset($monthly_total_tax[$index]) && $monthly_total_tax[$index] > 0 ? $monthly_total_tax[$index] : '-' }}</td>
                                            <td>{{ isset($monthly_order_tax[$index]) && $monthly_order_tax[$index] > 0 ? $monthly_order_tax[$index] : '-' }}</td>
                                            <td>{{ isset($monthly_grand_total[$index]) && $monthly_grand_total[$index] > 0 ? $monthly_grand_total[$index] : '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Purchase Report Tab -->
            <div class="purchase-reports-tab-content" id="purchase-report-content">
                <div class="card">
                    <div class="card-body">
                        {!! Form::open(['route' => 'report.purchase', 'method' => 'post', 'id' => 'purchase-report-form']) !!}
                        <!-- Purchase Report Filters -->
                        <div class="purchase-reports-filters">
                            <div class="purchase-reports-filter-row">
                                <div class="purchase-reports-filter-item">
                                    <label class="purchase-reports-filter-label">{{ __('file.Choose Your Date') }}</label>
                                    <input type="text" class="daterangepicker-field form-control" id="purchase-report-date" value="{{$start_date}} To {{$end_date}}" required />
                                    <input type="hidden" name="start_date" id="purchase-report-start-date" value="{{$start_date}}" />
                                    <input type="hidden" name="end_date" id="purchase-report-end-date" value="{{$end_date}}" />
                                </div>
                                <div class="purchase-reports-filter-item">
                                    <label class="purchase-reports-filter-label">{{ __('file.Choose Warehouse') }}</label>
                                    <select name="warehouse_id" id="purchase-report-warehouse" class="selectpicker form-control" data-live-search="true">
                                        <option value="0">{{ __('file.All Warehouse') }}</option>
                                        @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="purchase-reports-filter-item purchase-reports-filter-btn-container">
                                    <button class="btn btn-primary purchase-reports-submit-btn" type="button" id="purchase-report-submit-btn">{{ __('file.Submit') }}</button>
                                </div>
                            </div>
                        </div>
                        {!! Form::close() !!}

                        <!-- Purchase Report Table -->
                        <div class="table-responsive mt-4">
                            <table id="product-purchase-report-table" class="table purchase-reports-table" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th class="not-exported"></th>
                                        <th>{{ __('file.Product Name') }}</th>
                                        <th>{{ __('file.category') }}</th>
                                        <th>{{ __('file.Purchased Amount') }}</th>
                                        <th>{{ __('file.Purchased') }} {{ __('file.qty') }}</th>
                                        <th>{{ __('file.In Stock') }}</th>
                                    </tr>
                                </thead>
                                <tfoot class="tfoot active">
                                    <th></th>
                                    <th>{{ __('file.Total') }}</th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Purchase Reports Page Styles */
.purchase-reports-section {
    padding: 0;
}

.purchase-reports-header {
    margin-bottom: 24px;
}

.purchase-reports-title {
    font-size: 28px;
    font-weight: 600;
    color: #111827;
    margin-bottom: 8px;
}

.purchase-reports-subtitle {
    font-size: 14px;
    color: #6B7280;
    margin: 0;
}

/* Tab Navigation */
.purchase-reports-tabs-container {
    background: #F3F4F6;
    border-radius: 8px;
    padding: 4px;
    margin-bottom: 24px;
}

.purchase-reports-tabs {
    display: flex;
    gap: 0;
}

.purchase-reports-tab {
    flex: 1;
    padding: 12px 24px;
    background: transparent;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    color: #6B7280;
    cursor: pointer;
    transition: all 0.2s ease;
}

.purchase-reports-tab:hover {
    color: #111827;
}

.purchase-reports-tab-active {
    background: #FFFFFF;
    color: #111827;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

/* Tab Content */
.purchase-reports-tab-content {
    display: none;
}

.purchase-reports-tab-content-active {
    display: block;
}

/* Filters */
.purchase-reports-filters {
    margin-bottom: 24px;
}

.purchase-reports-filter-row {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    align-items: flex-end;
}

.purchase-reports-filter-item {
    min-width: 180px;
}

.purchase-reports-filter-label {
    display: block;
    font-size: 12px;
    font-weight: 500;
    color: #6B7280;
    margin-bottom: 6px;
}

.purchase-reports-filter-item .form-control,
.purchase-reports-filter-item .selectpicker {
    height: 48px;
    border-radius: 8px;
    border: 1px solid #E5E7EB;
    font-size: 14px;
}

.purchase-reports-filter-btn-container {
    min-width: auto;
}

.purchase-reports-submit-btn {
    height: 48px;
    padding: 0 24px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    background: #2D71F8;
    border: none;
    color: #FFFFFF;
    box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
    transition: all 0.2s ease;
    cursor: pointer;
}

.purchase-reports-submit-btn:hover {
    background: #1e5fd8;
    box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.1);
}

.purchase-reports-submit-btn:active {
    background: #1a56c4;
    box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 2px 1px 0 rgba(16, 24, 40, 0.1);
}

/* Calendar Navigation */
.purchase-reports-calendar-nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 0;
    border-bottom: 1px solid #E5E7EB;
    margin-bottom: 16px;
}

.purchase-reports-nav-btn {
    background: #FFFFFF;
    border: 1px solid #E5E7EB;
    border-radius: 8px;
    padding: 8px 16px;
    font-size: 14px;
    font-weight: 500;
    color: #111827;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}

.purchase-reports-nav-btn:hover {
    background: #F9FAFB;
    border-color: #D1D5DB;
}

.purchase-reports-month-title {
    font-size: 20px;
    font-weight: 600;
    color: #111827;
    margin: 0;
}

/* Table Styles */
.purchase-reports-table {
    border-collapse: separate;
    border-spacing: 0;
}

.purchase-reports-table thead th {
    background: #F9FAFB;
    padding: 12px 16px;
    font-size: 12px;
    font-weight: 500;
    color: #6B7280;
    text-transform: uppercase;
    border-bottom: 1px solid #E5E7EB;
}

.purchase-reports-table tbody td {
    padding: 12px 16px;
    font-size: 14px;
    color: #374151;
    border-bottom: 1px solid #F3F4F6;
}

.purchase-reports-table tbody tr:hover {
    background: #F9FAFB;
}

.purchase-reports-table tbody tr.today-row {
    background: #EFF6FF;
}

.purchase-reports-table tbody tr.today-row td:first-child {
    color: #2563EB;
}

/* Card Styles */
.purchase-reports-content .card {
    border: 1px solid #E5E7EB;
    border-radius: 12px;
    box-shadow: none;
}

.purchase-reports-content .card-body {
    padding: 24px;
}

/* Responsive */
@media (max-width: 768px) {
    .purchase-reports-tabs {
        flex-direction: column;
    }
    
    .purchase-reports-filter-row {
        flex-direction: column;
    }
    
    .purchase-reports-filter-item {
        width: 100%;
    }
    
    .purchase-reports-calendar-nav {
        flex-direction: column;
        gap: 12px;
    }
}
</style>

@endsection

@push('scripts')
<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Initialize variables
    var currentPurchaseYear = {{$year}};
    var currentPurchaseMonth = '{{$month}}';
    var dailyPurchaseWarehouseId = 0;
    var monthlyPurchaseWarehouseId = 0;
    var purchaseReportTable;

    // Set active menu
    $("ul#report").siblings('a').attr('aria-expanded','true');
    $("ul#report").addClass("show");
    $("ul#report #purchase-report-menu").addClass("active");

    // Check URL params for initial tab
    var urlParams = new URLSearchParams(window.location.search);
    var initialTab = urlParams.get('tab');
    if(initialTab) {
        var tab = $('.purchase-reports-tab[data-tab="' + initialTab + '"]');
        if(tab.length) {
            tab.click();
        }
    }

    // Tab Navigation
    $('.purchase-reports-tab').on('click', function() {
        var tabId = $(this).data('tab');
        
        // Update active tab
        $('.purchase-reports-tab').removeClass('purchase-reports-tab-active');
        $(this).addClass('purchase-reports-tab-active');
        
        // Update active content
        $('.purchase-reports-tab-content').removeClass('purchase-reports-tab-content-active');
        $('#' + tabId + '-content').addClass('purchase-reports-tab-content-active');
        
        // Initialize tab-specific functionality
        if(tabId === 'purchase-report' && !purchaseReportTable) {
            initPurchaseReportTable();
        }
    });

    // Initialize selectpicker
    $('.selectpicker').selectpicker('refresh');

    // Daily Purchase Functions
    function loadDailyPurchaseData(year, month, warehouse_id) {
        $.ajax({
            url: "{{url('report/daily_purchase_data')}}",
            type: 'POST',
            data: {
                year: year,
                month: month,
                warehouse_id: warehouse_id
            },
            success: function(response) {
                if(response.success) {
                    updateDailyPurchaseTable(response.data);
                    updateDailyPurchaseNavigation(response);
                }
            }
        });
    }

    function updateDailyPurchaseTable(data) {
        var tbody = $('#daily-purchase-tbody');
        tbody.empty();
        
        for(var i = 1; i <= data.number_of_day; i++) {
            var isToday = data.today_date == (currentPurchaseYear + '-' + currentPurchaseMonth + '-' + i);
            var rowClass = isToday ? 'today-row' : '';
            
            var row = '<tr class="' + rowClass + '">' +
                '<td><strong>' + String(i).padStart(2, '0') + '</strong></td>' +
                '<td>' + (data.order_discount[i] || '-') + '</td>' +
                '<td>' + (data.total_tax[i] || '-') + '</td>' +
                '<td>' + (data.order_tax[i] || '-') + '</td>' +
                '<td>' + (data.grand_total[i] || '-') + '</td>' +
            '</tr>';
            
            tbody.append(row);
        }
    }

    function updateDailyPurchaseNavigation(response) {
        $('#daily-purchase-current-month').text(response.month_name + ' ' + response.year);
        $('#daily-purchase-prev-month').html('<i class="fa fa-arrow-left"></i> ' + response.prev_month_name);
        $('#daily-purchase-next-month').html(response.next_month_name + ' <i class="fa fa-arrow-right"></i>');
    }

    // Daily Purchase Navigation
    $('#daily-purchase-prev-month').on('click', function() {
        var newDate = new Date(currentPurchaseYear, parseInt(currentPurchaseMonth) - 2, 1);
        currentPurchaseYear = newDate.getFullYear();
        currentPurchaseMonth = String(newDate.getMonth() + 1).padStart(2, '0');
        loadDailyPurchaseData(currentPurchaseYear, currentPurchaseMonth, dailyPurchaseWarehouseId);
    });

    $('#daily-purchase-next-month').on('click', function() {
        var newDate = new Date(currentPurchaseYear, parseInt(currentPurchaseMonth), 1);
        currentPurchaseYear = newDate.getFullYear();
        currentPurchaseMonth = String(newDate.getMonth() + 1).padStart(2, '0');
        loadDailyPurchaseData(currentPurchaseYear, currentPurchaseMonth, dailyPurchaseWarehouseId);
    });

    $('#daily-purchase-warehouse-id').on('change', function() {
        dailyPurchaseWarehouseId = $(this).val();
        loadDailyPurchaseData(currentPurchaseYear, currentPurchaseMonth, dailyPurchaseWarehouseId);
    });

    $('#daily-purchase-year').on('change', function() {
        currentPurchaseYear = $(this).val();
        loadDailyPurchaseData(currentPurchaseYear, currentPurchaseMonth, dailyPurchaseWarehouseId);
    });

    // Monthly Purchase Functions
    var monthlyPurchaseYear = {{$year}};
    
    function loadMonthlyPurchaseData(year, warehouse_id) {
        $.ajax({
            url: "{{url('report/monthly_purchase_data')}}",
            type: 'POST',
            data: {
                year: year,
                warehouse_id: warehouse_id
            },
            success: function(response) {
                if(response.success) {
                    updateMonthlyPurchaseTable(response.data);
                    updateMonthlyPurchaseNavigation(response);
                }
            }
        });
    }

    function updateMonthlyPurchaseTable(data) {
        var tbody = $('#monthly-purchase-tbody');
        tbody.empty();
        
        var months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        
        for(var i = 0; i < 12; i++) {
            var row = '<tr>' +
                '<td><strong>' + months[i] + '</strong></td>' +
                '<td>' + (data.order_discount[i] > 0 ? data.order_discount[i] : '-') + '</td>' +
                '<td>' + (data.total_tax[i] > 0 ? data.total_tax[i] : '-') + '</td>' +
                '<td>' + (data.order_tax[i] > 0 ? data.order_tax[i] : '-') + '</td>' +
                '<td>' + (data.grand_total[i] > 0 ? data.grand_total[i] : '-') + '</td>' +
            '</tr>';
            
            tbody.append(row);
        }
    }

    function updateMonthlyPurchaseNavigation(response) {
        monthlyPurchaseYear = response.year;
        $('#monthly-purchase-current-year').text(response.year + ' {{ __("file.Purchase") }}');
        $('#monthly-purchase-prev-year').html('<i class="fa fa-arrow-left"></i> ' + (response.year - 1));
        $('#monthly-purchase-next-year').html((parseInt(response.year) + 1) + ' <i class="fa fa-arrow-right"></i>');
    }

    $('#monthly-purchase-prev-year').on('click', function() {
        monthlyPurchaseYear--;
        loadMonthlyPurchaseData(monthlyPurchaseYear, monthlyPurchaseWarehouseId);
    });

    $('#monthly-purchase-next-year').on('click', function() {
        monthlyPurchaseYear++;
        loadMonthlyPurchaseData(monthlyPurchaseYear, monthlyPurchaseWarehouseId);
    });

    $('#monthly-purchase-warehouse-id').on('change', function() {
        monthlyPurchaseWarehouseId = $(this).val();
        loadMonthlyPurchaseData(monthlyPurchaseYear, monthlyPurchaseWarehouseId);
    });

    // Purchase Report Date Picker
    $("#purchase-report-date").daterangepicker({
        callback: function(startDate, endDate, period){
            var start_date = startDate.format('YYYY-MM-DD');
            var end_date = endDate.format('YYYY-MM-DD');
            var title = start_date + ' To ' + end_date;
            $(this).val(title);
            $("#purchase-report-start-date").val(start_date);
            $("#purchase-report-end-date").val(end_date);
        }
    });

    // Purchase Report Table
    function initPurchaseReportTable() {
        var start_date = $("#purchase-report-start-date").val();
        var end_date = $("#purchase-report-end-date").val();
        var warehouse_id = $("#purchase-report-warehouse").val();
        
        purchaseReportTable = $('#product-purchase-report-table').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax":{
                url: "{{url('report/purchase_report_data')}}",
                data: {
                    start_date: start_date,
                    end_date: end_date,
                    warehouse_id: warehouse_id
                },
                dataType: "json",
                type: "post"
            },
            "columns": [
                {"data": "key"},
                {"data": "name"},
                {"data": "category"},
                {"data": "purchased_amount"},
                {"data": "purchased_qty"},
                {"data": "in_stock"}
            ],
            'language': {
                'lengthMenu': '_MENU_ {{ __("file.records per page") }}',
                "info": '<small>{{ __("file.Showing") }} _START_ - _END_ (_TOTAL_)</small>',
                "search": '{{ __("file.Search") }}',
                'paginate': {
                    'previous': '<i class="dripicons-chevron-left"></i>',
                    'next': '<i class="dripicons-chevron-right"></i>'
                }
            },
            order:[['1', 'desc']],
            'columnDefs': [
                {
                    "orderable": false,
                    'targets': [0]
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
            'lengthMenu': [[10, 25, 50, 100, 500], [10, 25, 50, 100, 500]],
            dom: '<"row"lfB>rtip',
            buttons: [
                {
                    extend: 'pdf',
                    text: '<i title="export to pdf" class="fa fa-file-pdf-o"></i>',
                    exportOptions: {
                        columns: ':visible:Not(.not-exported)',
                        rows: ':visible'
                    },
                    footer: true
                },
                {
                    extend: 'excel',
                    text: '<i title="export to excel" class="dripicons-document-new"></i>',
                    exportOptions: {
                        columns: ':visible:not(.not-exported)',
                        rows: ':visible'
                    },
                    footer: true
                },
                {
                    extend: 'csv',
                    text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
                    exportOptions: {
                        columns: ':visible:not(.not-exported)',
                        rows: ':visible'
                    },
                    footer: true
                },
                {
                    extend: 'print',
                    text: '<i title="print" class="fa fa-print"></i>',
                    exportOptions: {
                        columns: ':visible:not(.not-exported)',
                        rows: ':visible'
                    },
                    footer: true
                },
                {
                    extend: 'colvis',
                    text: '<i title="column visibility" class="fa fa-eye"></i>',
                    columns: ':gt(0)'
                }
            ],
            drawCallback: function () {
                var api = this.api();
                purchaseDataTableSum(api, false);
            }
        });
    }

    function purchaseDataTableSum(dt_selector, is_calling_first) {
        if (dt_selector.rows('.selected').any() && is_calling_first) {
            var rows = dt_selector.rows('.selected').indexes();
            $(dt_selector.column(3).footer()).html(dt_selector.cells(rows, 3, { page: 'current' }).data().sum().toFixed({{$general_setting->decimal}}));
            $(dt_selector.column(4).footer()).html(dt_selector.cells(rows, 4, { page: 'current' }).data().sum().toFixed({{$general_setting->decimal}}));
            $(dt_selector.column(5).footer()).html(dt_selector.cells(rows, 5, { page: 'current' }).data().sum().toFixed({{$general_setting->decimal}}));
        } else {
            $(dt_selector.column(3).footer()).html(dt_selector.column(3, {page:'current'}).data().sum().toFixed({{$general_setting->decimal}}));
            $(dt_selector.column(4).footer()).html(dt_selector.column(4, {page:'current'}).data().sum().toFixed({{$general_setting->decimal}}));
            $(dt_selector.column(5).footer()).html(dt_selector.column(5, {page:'current'}).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

    // Purchase Report Submit
    $('#purchase-report-submit-btn').on('click', function() {
        if(purchaseReportTable) {
            purchaseReportTable.destroy();
        }
        initPurchaseReportTable();
    });

    // URL hash handling for tabs
    if(window.location.hash) {
        var hash = window.location.hash.substring(1);
        var tab = $('.purchase-reports-tab[data-tab="' + hash + '"]');
        if(tab.length) {
            tab.click();
        }
    }
</script>
@endpush
