@extends('backend.layout.main')
@section('content')

<x-error-message key="not_permitted" />

<section class="sales-reports-section">
    <div class="container-fluid">
        <!-- Sales Reports Header -->
        <div class="sales-reports-header">
            <h1 class="sales-reports-title">Sales Reports</h1>
            <p class="sales-reports-subtitle">Manage your store locations, branches, and finances</p>
        </div>

        <!-- Tab Navigation -->
        <div class="sales-reports-tabs-container">
            <div class="sales-reports-tabs">
                <button class="sales-reports-tab sales-reports-tab-active" data-tab="daily-sale">
                    {{__('db.Daily Sale')}}
                </button>
                <button class="sales-reports-tab" data-tab="monthly-sale">
                    {{__('db.Monthly Sale')}}
                </button>
                <button class="sales-reports-tab" data-tab="sale-report">
                    {{__('db.Sale Report')}}
                </button>
                <button class="sales-reports-tab" data-tab="sale-report-chart">
                    {{__('db.Sale Report Chart')}}
                </button>
            </div>
        </div>

        <!-- Tab Content -->
        <div class="sales-reports-content">
            
            <!-- Daily Sale Tab -->
            <div class="sales-reports-tab-content sales-reports-tab-content-active" id="daily-sale-content">
                <div class="card">
                    <div class="card-body">
                        <!-- Daily Sale Filters -->
                        <div class="sales-reports-filters">
                            <div class="sales-reports-filter-row">
                                <div class="sales-reports-filter-item">
                                    <label class="sales-reports-filter-label">{{__('db.Warehouse')}}</label>
                                    <select class="selectpicker form-control" id="daily-warehouse-id" name="warehouse_id" data-live-search="true">
                                        <option value="0">All Locations</option>
                                        @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="sales-reports-filter-item">
                                    <label class="sales-reports-filter-label">Year</label>
                                    <select class="form-control" id="daily-year">
                                        @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                                        <option value="{{$i}}" {{ $i == $year ? 'selected' : '' }}>{{$i}}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Daily Sale Calendar Navigation -->
                        <div class="sales-reports-calendar-nav">
                            <button class="sales-reports-nav-btn" id="daily-prev-month">
                                <i class="fa fa-arrow-left"></i> {{date("F", strtotime($prev_year.'-'.$prev_month.'-01'))}}
                            </button>
                            <h3 class="sales-reports-month-title" id="daily-current-month">
                                {{date("F", strtotime($year.'-'.$month.'-01')).' '.$year}}
                            </h3>
                            <button class="sales-reports-nav-btn" id="daily-next-month">
                                {{date("F", strtotime($next_year.'-'.$next_month.'-01'))}} <i class="fa fa-arrow-right"></i>
                            </button>
                        </div>

                        <!-- Daily Sale Table -->
                        <div class="table-responsive mt-4">
                            <table class="table sales-reports-table" id="daily-sale-table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>{{__('db.Order Discount')}}</th>
                                        <th>{{__('db.Product Tax')}}</th>
                                        <th>{{__('db.Order Tax')}}</th>
                                        <th>Grand Total</th>
                                    </tr>
                                </thead>
                                <tbody id="daily-sale-tbody">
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

            <!-- Monthly Sale Tab -->
            <div class="sales-reports-tab-content" id="monthly-sale-content">
                <div class="card">
                    <div class="card-body">
                        <!-- Monthly Sale Filters -->
                        <div class="sales-reports-filters">
                            <div class="sales-reports-filter-row">
                                <div class="sales-reports-filter-item">
                                    <label class="sales-reports-filter-label">{{__('db.Warehouse')}}</label>
                                    <select class="selectpicker form-control" id="monthly-warehouse-id" name="warehouse_id" data-live-search="true">
                                        <option value="0">All Locations</option>
                                        @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Monthly Sale Year Navigation -->
                        <div class="sales-reports-calendar-nav">
                            <button class="sales-reports-nav-btn" id="monthly-prev-year">
                                <i class="fa fa-arrow-left"></i> {{$year - 1}}
                            </button>
                            <h3 class="sales-reports-month-title" id="monthly-current-year">
                                {{$year}} {{__('db.Sale')}}
                            </h3>
                            <button class="sales-reports-nav-btn" id="monthly-next-year">
                                {{$year + 1}} <i class="fa fa-arrow-right"></i>
                            </button>
                        </div>

                        <!-- Monthly Sale Table -->
                        <div class="table-responsive mt-4">
                            <table class="table sales-reports-table" id="monthly-sale-table">
                                <thead>
                                    <tr>
                                        <th>Month</th>
                                        <th>Order Discount</th>
                                        <th>Product Tax</th>
                                        <th>Order Tax</th>
                                        <th>Grand Total</th>
                                    </tr>
                                </thead>
                                <tbody id="monthly-sale-tbody">
                                    @php
                                        $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                                    @endphp
                                    @foreach($months as $index => $monthName)
                                        <tr>
                                            <td><strong>{{$monthName}}</strong></td>
                                            <td>{{ isset($monthly_order_discount[$index]) && $monthly_order_discount[$index] > 0 ? $monthly_order_discount[$index] : '-' }}</td>
                                            <td>{{ isset($monthly_total_tax[$index]) && $monthly_total_tax[$index] > 0 ? $monthly_total_tax[$index] : '-' }}</td>
                                            <td>{{ isset($monthly_order_tax[$index]) && $monthly_order_tax[$index] > 0 ? $monthly_order_tax[$index] : '-' }}</td>
                                            <td>{{ isset($monthly_total[$index]) && $monthly_total[$index] > 0 ? $monthly_total[$index] : '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sale Report Tab -->
            <div class="sales-reports-tab-content" id="sale-report-content">
                <div class="card">
                    <div class="card-body">
                        {!! Form::open(['route' => 'report.sale', 'method' => 'post', 'id' => 'sale-report-form']) !!}
                        <!-- Sale Report Filters -->
                        <div class="sales-reports-filters">
                            <div class="sales-reports-filter-row">
                                <div class="sales-reports-filter-item">
                                    <label class="sales-reports-filter-label">{{__('db.Choose Your Date')}}</label>
                                    <input type="text" class="daterangepicker-field form-control" id="sale-report-date" value="{{$start_date}} To {{$end_date}}" required />
                                    <input type="hidden" name="start_date" id="sale-report-start-date" value="{{$start_date}}" />
                                    <input type="hidden" name="end_date" id="sale-report-end-date" value="{{$end_date}}" />
                                </div>
                                <div class="sales-reports-filter-item">
                                    <label class="sales-reports-filter-label">{{__('db.Choose Warehouse')}}</label>
                                    <select name="warehouse_id" id="sale-report-warehouse" class="selectpicker form-control" data-live-search="true">
                                        <option value="0">{{__('db.All Warehouse')}}</option>
                                        @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="sales-reports-filter-item sales-reports-filter-btn-container">
                                    <button class="btn btn-primary sales-reports-submit-btn" type="button" id="sale-report-submit-btn">Submit</button>
                                </div>
                            </div>
                        </div>
                        {!! Form::close() !!}

                        <!-- Sale Report Table -->
                        <div class="table-responsive mt-4">
                            <table id="product-report-table" class="table sales-reports-table" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th class="not-exported"></th>
                                        <th>{{__('db.Product Name')}}</th>
                                        <th>{{__('db.category')}}</th>
                                        <th>{{__('db.Sold Amount')}}</th>
                                        <th>{{__('db.Sold')}} {{__('db.qty')}}</th>
                                        <th>{{__('db.In Stock')}}</th>
                                    </tr>
                                </thead>
                                <tfoot class="tfoot active">
                                    <th></th>
                                    <th>{{__('db.Total')}}</th>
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

            <!-- Sale Report Chart Tab -->
            <div class="sales-reports-tab-content" id="sale-report-chart-content">
                <div class="card">
                    <div class="card-body">
                        {!! Form::open(['route' => 'report.saleChart', 'method' => 'post', 'id' => 'sale-chart-form']) !!}
                        <!-- Sale Report Chart Filters -->
                        <div class="sales-reports-filters">
                            <div class="sales-reports-filter-row">
                                <div class="sales-reports-filter-item">
                                    <label class="sales-reports-filter-label">{{__('db.Choose Your Date')}}</label>
                                    <input type="text" class="daterangepicker-field form-control" id="chart-date-range" value="{{$start_date}} To {{$end_date}}" required />
                                    <input type="hidden" name="start_date" id="chart-start-date" value="{{$start_date}}" />
                                    <input type="hidden" name="end_date" id="chart-end-date" value="{{$end_date}}" />
                                </div>
                                <div class="sales-reports-filter-item">
                                    <label class="sales-reports-filter-label">{{__('db.Choose Warehouse')}}</label>
                                    <input type="hidden" name="warehouse_id_hidden" value="{{$warehouse_id}}" />
                                    <select id="chart-warehouse-id" name="warehouse_id" class="selectpicker form-control" data-live-search="true">
                                        <option value="0">All Locations</option>
                                        @foreach($lims_warehouse_list as $warehouse)
                                        <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="sales-reports-filter-item">
                                    <label class="sales-reports-filter-label">{{__('db.Time Period')}}</label>
                                    <select class="form-control" name="time_period" id="chart-time-period">
                                        <option value="weekly" {{ isset($time_period) && $time_period == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                        <option value="monthly" {{ isset($time_period) && $time_period == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                    </select>
                                </div>
                                <div class="sales-reports-filter-item">
                                    <label class="sales-reports-filter-label">{{__('db.product_list')}}</label>
                                    <input type="text" name="product_list" id="chart-product-list" class="form-control" placeholder="{{__('db.Type product code seperated by comma')}}">
                                </div>
                            </div>
                            <div class="sales-reports-filter-row mt-3">
                                <div class="sales-reports-filter-item sales-reports-filter-btn-container">
                                    <button class="btn btn-primary sales-reports-submit-btn" type="submit">Submit</button>
                                </div>
                            </div>
                        </div>
                        {!! Form::close() !!}

                        <!-- Chart Summary Card -->
                        <div class="sales-reports-chart-summary">
                            <div class="sales-reports-chart-summary-content">
                                <span class="sales-reports-chart-summary-label">Sales {{$year}}</span>
                                <span class="sales-reports-chart-summary-value" id="chart-total-value">
                                    ${{ number_format(array_sum($sold_qty ?? [0]), 2) }}
                                </span>
                                <span class="sales-reports-chart-summary-change positive">
                                    <i class="fa fa-arrow-up"></i> 1.3%
                                </span>
                            </div>
                        </div>

                        <!-- Chart Container -->
                        <?php 
                            $color = '#733bea';
                            $color_rgba = 'rgba(115, 59, 234, 0.2)';
                        ?>
                        <div class="sales-reports-chart-container">
                            <canvas id="sale-report-chart" 
                                data-color="{{$color}}" 
                                data-color_rgba="{{$color_rgba}}" 
                                data-soldqty="{{json_encode($sold_qty ?? [])}}" 
                                data-datepoints="{{json_encode($date_points ?? [])}}" 
                                data-label1="{{__('db.Sold Qty')}}">
                            </canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Sales Reports Page Styles */
.sales-reports-section {
    padding: 0;
}

.sales-reports-header {
    margin-bottom: 24px;
}

.sales-reports-title {
    font-size: 28px;
    font-weight: 600;
    color: #111827;
    margin-bottom: 8px;
}

.sales-reports-subtitle {
    font-size: 14px;
    color: #6B7280;
    margin: 0;
}

/* Tab Navigation */
.sales-reports-tabs-container {
    background: #F3F4F6;
    border-radius: 8px;
    padding: 4px;
    margin-bottom: 24px;
}

.sales-reports-tabs {
    display: flex;
    gap: 0;
}

.sales-reports-tab {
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

.sales-reports-tab:hover {
    color: #111827;
}

.sales-reports-tab-active {
    background: #FFFFFF;
    color: #111827;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

/* Tab Content */
.sales-reports-tab-content {
    display: none;
}

.sales-reports-tab-content-active {
    display: block;
}

/* Filters */
.sales-reports-filters {
    margin-bottom: 24px;
}

.sales-reports-filter-row {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    align-items: flex-end;
}

.sales-reports-filter-item {
    min-width: 180px;
}

.sales-reports-filter-label {
    display: block;
    font-size: 12px;
    font-weight: 500;
    color: #6B7280;
    margin-bottom: 6px;
}

.sales-reports-filter-item .form-control,
.sales-reports-filter-item .selectpicker {
    height: 48px;
    border-radius: 8px;
    border: 1px solid #E5E7EB;
    font-size: 14px;
}

.sales-reports-filter-btn-container {
    min-width: auto;
}

.sales-reports-submit-btn {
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

.sales-reports-submit-btn:hover {
    background: #1e5fd8;
    box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.1);
}

.sales-reports-submit-btn:active {
    background: #1a56c4;
    box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 2px 1px 0 rgba(16, 24, 40, 0.1);
}

/* Calendar Navigation */
.sales-reports-calendar-nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 0;
    border-bottom: 1px solid #E5E7EB;
    margin-bottom: 16px;
}

.sales-reports-nav-btn {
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

.sales-reports-nav-btn:hover {
    background: #F9FAFB;
    border-color: #D1D5DB;
}

.sales-reports-month-title {
    font-size: 20px;
    font-weight: 600;
    color: #111827;
    margin: 0;
}

/* Table Styles */
.sales-reports-table {
    border-collapse: separate;
    border-spacing: 0;
}

.sales-reports-table thead th {
    background: #F9FAFB;
    padding: 12px 16px;
    font-size: 12px;
    font-weight: 500;
    color: #6B7280;
    text-transform: uppercase;
    border-bottom: 1px solid #E5E7EB;
}

.sales-reports-table tbody td {
    padding: 12px 16px;
    font-size: 14px;
    color: #374151;
    border-bottom: 1px solid #F3F4F6;
}

.sales-reports-table tbody tr:hover {
    background: #F9FAFB;
}

.sales-reports-table tbody tr.today-row {
    background: #EFF6FF;
}

.sales-reports-table tbody tr.today-row td:first-child {
    color: #2563EB;
}

/* Chart Summary */
.sales-reports-chart-summary {
    margin-bottom: 24px;
}

.sales-reports-chart-summary-content {
    display: flex;
    align-items: baseline;
    gap: 12px;
}

.sales-reports-chart-summary-label {
    font-size: 14px;
    color: #6B7280;
}

.sales-reports-chart-summary-value {
    font-size: 32px;
    font-weight: 600;
    color: #111827;
}

.sales-reports-chart-summary-change {
    font-size: 14px;
    font-weight: 500;
    padding: 4px 8px;
    border-radius: 4px;
}

.sales-reports-chart-summary-change.positive {
    color: #059669;
    background: #D1FAE5;
}

.sales-reports-chart-summary-change.negative {
    color: #DC2626;
    background: #FEE2E2;
}

/* Chart Container */
.sales-reports-chart-container {
    background: #FFFFFF;
    border-radius: 12px;
    padding: 24px;
    min-height: 400px;
}

/* Card Styles */
.sales-reports-content .card {
    border: 1px solid #E5E7EB;
    border-radius: 12px;
    box-shadow: none;
}

.sales-reports-content .card-body {
    padding: 24px;
}

/* Responsive */
@media (max-width: 768px) {
    .sales-reports-tabs {
        flex-direction: column;
    }
    
    .sales-reports-filter-row {
        flex-direction: column;
    }
    
    .sales-reports-filter-item {
        width: 100%;
    }
    
    .sales-reports-calendar-nav {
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
    var currentYear = {{$year}};
    var currentMonth = '{{$month}}';
    var dailyWarehouseId = 0;
    var monthlyWarehouseId = 0;
    var saleReportTable;

    // Set active menu
    $("ul#report").siblings('a').attr('aria-expanded','true');
    $("ul#report").addClass("show");
    $("ul#report #sales-report-menu").addClass("active");

    // Check URL hash for initial tab
    var urlParams = new URLSearchParams(window.location.search);
    var initialTab = urlParams.get('tab');
    if(initialTab) {
        var tab = $('.sales-reports-tab[data-tab="' + initialTab + '"]');
        if(tab.length) {
            tab.click();
        }
    }

    // Tab Navigation
    $('.sales-reports-tab').on('click', function() {
        var tabId = $(this).data('tab');
        
        // Update active tab
        $('.sales-reports-tab').removeClass('sales-reports-tab-active');
        $(this).addClass('sales-reports-tab-active');
        
        // Update active content
        $('.sales-reports-tab-content').removeClass('sales-reports-tab-content-active');
        $('#' + tabId + '-content').addClass('sales-reports-tab-content-active');
        
        // Initialize tab-specific functionality
        if(tabId === 'sale-report' && !saleReportTable) {
            initSaleReportTable();
        }
        if(tabId === 'sale-report-chart') {
            initSaleReportChart();
        }
    });

    // Initialize selectpicker
    $('.selectpicker').selectpicker('refresh');

    // Daily Sale Functions
    function loadDailySaleData(year, month, warehouse_id) {
        $.ajax({
            url: "{{url('report/daily_sale_data')}}",
            type: 'POST',
            data: {
                year: year,
                month: month,
                warehouse_id: warehouse_id
            },
            success: function(response) {
                if(response.success) {
                    updateDailySaleTable(response.data);
                    updateDailySaleNavigation(response);
                }
            }
        });
    }

    function updateDailySaleTable(data) {
        var tbody = $('#daily-sale-tbody');
        tbody.empty();
        
        for(var i = 1; i <= data.number_of_day; i++) {
            var isToday = data.today_date == (currentYear + '-' + currentMonth + '-' + i);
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

    function updateDailySaleNavigation(response) {
        $('#daily-current-month').text(response.month_name + ' ' + response.year);
        $('#daily-prev-month').html('<i class="fa fa-arrow-left"></i> ' + response.prev_month_name);
        $('#daily-next-month').html(response.next_month_name + ' <i class="fa fa-arrow-right"></i>');
    }

    // Daily Sale Navigation
    $('#daily-prev-month').on('click', function() {
        var newDate = new Date(currentYear, parseInt(currentMonth) - 2, 1);
        currentYear = newDate.getFullYear();
        currentMonth = String(newDate.getMonth() + 1).padStart(2, '0');
        loadDailySaleData(currentYear, currentMonth, dailyWarehouseId);
    });

    $('#daily-next-month').on('click', function() {
        var newDate = new Date(currentYear, parseInt(currentMonth), 1);
        currentYear = newDate.getFullYear();
        currentMonth = String(newDate.getMonth() + 1).padStart(2, '0');
        loadDailySaleData(currentYear, currentMonth, dailyWarehouseId);
    });

    $('#daily-warehouse-id').on('change', function() {
        dailyWarehouseId = $(this).val();
        loadDailySaleData(currentYear, currentMonth, dailyWarehouseId);
    });

    $('#daily-year').on('change', function() {
        currentYear = $(this).val();
        loadDailySaleData(currentYear, currentMonth, dailyWarehouseId);
    });

    // Monthly Sale Functions
    var monthlyYear = {{$year}};
    
    function loadMonthlySaleData(year, warehouse_id) {
        $.ajax({
            url: "{{url('report/monthly_sale_data')}}",
            type: 'POST',
            data: {
                year: year,
                warehouse_id: warehouse_id
            },
            success: function(response) {
                if(response.success) {
                    updateMonthlySaleTable(response.data);
                    updateMonthlySaleNavigation(response);
                }
            }
        });
    }

    function updateMonthlySaleTable(data) {
        var tbody = $('#monthly-sale-tbody');
        tbody.empty();
        
        var months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        
        for(var i = 0; i < 12; i++) {
            var row = '<tr>' +
                '<td><strong>' + months[i] + '</strong></td>' +
                '<td>' + (data.order_discount[i] > 0 ? data.order_discount[i] : '-') + '</td>' +
                '<td>' + (data.total_tax[i] > 0 ? data.total_tax[i] : '-') + '</td>' +
                '<td>' + (data.order_tax[i] > 0 ? data.order_tax[i] : '-') + '</td>' +
                '<td>' + (data.total[i] > 0 ? data.total[i] : '-') + '</td>' +
            '</tr>';
            
            tbody.append(row);
        }
    }

    function updateMonthlySaleNavigation(response) {
        monthlyYear = response.year;
        $('#monthly-current-year').text(response.year + ' {{__("db.Sale")}}');
        $('#monthly-prev-year').html('<i class="fa fa-arrow-left"></i> ' + (response.year - 1));
        $('#monthly-next-year').html((parseInt(response.year) + 1) + ' <i class="fa fa-arrow-right"></i>');
    }

    $('#monthly-prev-year').on('click', function() {
        monthlyYear--;
        loadMonthlySaleData(monthlyYear, monthlyWarehouseId);
    });

    $('#monthly-next-year').on('click', function() {
        monthlyYear++;
        loadMonthlySaleData(monthlyYear, monthlyWarehouseId);
    });

    $('#monthly-warehouse-id').on('change', function() {
        monthlyWarehouseId = $(this).val();
        loadMonthlySaleData(monthlyYear, monthlyWarehouseId);
    });

    // Sale Report Date Picker
    $("#sale-report-date").daterangepicker({
        callback: function(startDate, endDate, period){
            var start_date = startDate.format('YYYY-MM-DD');
            var end_date = endDate.format('YYYY-MM-DD');
            var title = start_date + ' To ' + end_date;
            $(this).val(title);
            $("#sale-report-start-date").val(start_date);
            $("#sale-report-end-date").val(end_date);
        }
    });

    // Sale Report Table
    function initSaleReportTable() {
        var start_date = $("#sale-report-start-date").val();
        var end_date = $("#sale-report-end-date").val();
        var warehouse_id = $("#sale-report-warehouse").val();
        
        saleReportTable = $('#product-report-table').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax":{
                url: "{{url('report/sale_report_data')}}",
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
                {"data": "sold_amount"},
                {"data": "sold_qty"},
                {"data": "in_stock"}
            ],
            'language': {
                'lengthMenu': '_MENU_ {{__("db.records per page")}}',
                "info": '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>',
                "search": '{{__("db.Search")}}',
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
                datatable_sum(api, false);
            }
        });
    }

    function datatable_sum(dt_selector, is_calling_first) {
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

    // Sale Report Submit
    $('#sale-report-submit-btn').on('click', function() {
        if(saleReportTable) {
            saleReportTable.destroy();
        }
        initSaleReportTable();
    });

    // Sale Report Chart
    var saleChart = null;
    
    $("#chart-date-range").daterangepicker({
        callback: function(startDate, endDate, period){
            var start_date = startDate.format('YYYY-MM-DD');
            var end_date = endDate.format('YYYY-MM-DD');
            var title = start_date + ' To ' + end_date;
            $(this).val(title);
            $('#chart-start-date').val(start_date);
            $('#chart-end-date').val(end_date);
        }
    });

    $('#chart-warehouse-id').val($('input[name="warehouse_id_hidden"]').val());
    $('.selectpicker').selectpicker('refresh');

    function initSaleReportChart() {
        var ctx = document.getElementById('sale-report-chart');
        if(!ctx) return;
        
        var chartData = ctx.dataset;
        var soldQty = JSON.parse(chartData.soldqty || '[]');
        var datePoints = JSON.parse(chartData.datepoints || '[]');
        var color = chartData.color || '#733bea';
        var colorRgba = chartData.color_rgba || 'rgba(115, 59, 234, 0.2)';
        var label = chartData.label1 || 'Sold Qty';

        if(saleChart) {
            saleChart.destroy();
        }

        if(soldQty.length === 0) {
            return;
        }

        saleChart = new Chart(ctx.getContext('2d'), {
            type: 'line',
            data: {
                labels: datePoints,
                datasets: [{
                    label: label,
                    data: soldQty,
                    backgroundColor: colorRgba,
                    borderColor: color,
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: color,
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1F2937',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            title: function(tooltipItems) {
                                return tooltipItems[0].label;
                            },
                            label: function(context) {
                                return context.parsed.y + ' QTY';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#6B7280',
                            font: {
                                size: 12
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: '#F3F4F6',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#6B7280',
                            font: {
                                size: 12
                            },
                            callback: function(value) {
                                if(value >= 1000) {
                                    return (value / 1000) + 'k';
                                }
                                return value;
                            }
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });
    }

    // Initialize chart if on chart tab initially
    if($('#sale-report-chart-content').hasClass('sales-reports-tab-content-active')) {
        initSaleReportChart();
    }

    // URL hash handling for tabs
    if(window.location.hash) {
        var hash = window.location.hash.substring(1);
        var tab = $('.sales-reports-tab[data-tab="' + hash + '"]');
        if(tab.length) {
            tab.click();
        }
    }
</script>
@endpush

