@extends('backend.layout.main') @section('content')

@if(session()->has('message'))
  <div class="alert alert-success alert-dismissible text-center"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>{{ session()->get('message') }}</div>
@endif
@if(session()->has('not_permitted'))
  <div class="alert alert-danger alert-dismissible text-center"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>{{ session()->get('not_permitted') }}</div>
@endif

<section style="padding:0;">
    <!-- Breadcrumbs -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">MENU</a>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">{{strtoupper(__('db.User Report'))}}</span>
    </div>

    <div class="container-fluid">
        <!-- Header -->
        <div class="report-page-header">
            <h1 class="report-page-title">{{__('Staff Performance Report')}}</h1>
        </div>

        @if(count($lims_user_list))
        <!-- Filters -->
        <div class="report-nav-container">
            {!! Form::open(['route' => 'report.user', 'method' => 'post', 'id' => 'report-filter-form', 'class' => 'report-filter-form']) !!}
            <div class="report-filter-group">
                <!-- Date Range -->
                <div class="report-nav-date">
                    <span class="report-nav-date-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.6667 2.66666H3.33333C2.59695 2.66666 2 3.26361 2 4V13.3333C2 14.0697 2.59695 14.6667 3.33333 14.6667H12.6667C13.403 14.6667 14 14.0697 14 13.3333V4C14 3.26361 13.403 2.66666 12.6667 2.66666Z" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10.6667 1.33334V4" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5.33331 1.33334V4" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M2 6.66666H14" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="daterangepicker-field report-nav-date-input" value="{{$start_date}} To {{$end_date}}" required />
                    <input type="hidden" name="start_date" value="{{$start_date}}" />
                    <input type="hidden" name="end_date" value="{{$end_date}}" />
                </div>

                <!-- User Select -->
                <div class="report-nav-select">
                    <span class="report-nav-select-icon">
                        <i class="dripicons-user"></i>
                    </span>
                    <input type="hidden" name="user_id_hidden" value="{{$user_id}}" />
                    <select id="user_id" name="user_id" class="selectpicker" data-live-search="true" data-live-search-style="begins" title="{{__('db.Choose User')}}...">
                        @foreach($lims_user_list as $user)
                        <option value="{{$user->id}}">{{$user->name}} ({{$user->phone}})</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="report-submit-btn">Submit</button>
            </div>
            {!! Form::close() !!}
        </div>

        <!-- Custom Tabs -->
        <div class="customer-report-tabs-container">
            <ul class="nav nav-tabs customer-report-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" style="border-bottom: 0px;" href="#user-sale" role="tab" data-toggle="tab">{{__('db.Sale')}}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" style="border-bottom: 0px;" href="#user-purchase" role="tab" data-toggle="tab">{{__('db.Purchase')}}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" style="border-bottom: 0px;" href="#user-quotation" role="tab" data-toggle="tab">{{__('db.Quotation')}}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" style="border-bottom: 0px;" href="#user-transfer" role="tab" data-toggle="tab">{{__('db.Transfer')}}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" style="border-bottom: 0px;" href="#user-payments" role="tab" data-toggle="tab">{{__('db.Payment')}}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" style="border-bottom: 0px;" href="#user-expense" role="tab" data-toggle="tab">{{__('db.Expense')}}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" style="border-bottom: 0px;" href="#user-payroll" role="tab" data-toggle="tab">{{__('db.Payroll')}}</a>
                </li>
            </ul>
        </div>

        <div class="tab-content mt-4">
            <!-- Sale Tab -->
            <div role="tabpanel" class="tab-pane fade show active" id="user-sale">
                <div class="report-cards-mobile" id="sale-mobile-cards"></div>
                <div class="table-responsive">
                    <table id="sale-table" class="table modern-table" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="not-exported"></th>
                                <th>{{__('db.date')}}</th>
                                <th>{{__('db.reference')}}</th>
                                <th>{{__('db.customer')}}</th>
                                <th>{{__('db.Warehouse')}}</th>
                                <th>{{__('db.product')}} ({{__('db.qty')}})</th>
                                <th>{{__('db.grand total')}}</th>
                                <th>{{__('db.Paid')}}</th>
                                <th>{{__('db.Due')}}</th>
                                <th>{{__('db.Status')}}</th>
                            </tr>
                        </thead>
                        <tfoot class="tfoot active">
                            <tr>
                                <th></th>
                                <th>{{__('db.Total')}}</th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Purchase Tab -->
            <div role="tabpanel" class="tab-pane fade" id="user-purchase">
                <div class="report-cards-mobile" id="purchase-mobile-cards"></div>
                <div class="table-responsive">
                    <table id="purchase-table" class="table modern-table" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="not-exported"></th>
                                <th>{{__('db.date')}}</th>
                                <th>{{__('db.reference')}}</th>
                                <th>{{__('db.Supplier')}}</th>
                                <th>{{__('db.Warehouse')}}</th>
                                <th>{{__('db.product')}} ({{__('db.qty')}})</th>
                                <th>{{__('db.grand total')}}</th>
                                <th>{{__('db.Paid Amount')}}</th>
                                <th>{{__('db.Due')}}</th>
                                <th>{{__('db.Status')}}</th>
                            </tr>
                        </thead>
                        <tfoot class="tfoot active">
                             <tr>
                                <th></th>
                                <th>{{__('db.Total')}}</th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Quotation Tab -->
            <div role="tabpanel" class="tab-pane fade" id="user-quotation">
                 <div class="report-cards-mobile" id="quotation-mobile-cards"></div>
                <div class="table-responsive">
                    <table id="quotation-table" class="table modern-table" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="not-exported"></th>
                                <th>{{__('db.date')}}</th>
                                <th>{{__('db.reference')}}</th>
                                <th>{{__('db.customer')}}</th>
                                <th>{{__('db.Warehouse')}}</th>
                                <th>{{__('db.product')}} ({{__('db.qty')}})</th>
                                <th>{{__('db.grand total')}}</th>
                                <th>{{__('db.Status')}}</th>
                            </tr>
                        </thead>
                        <tfoot class="tfoot active">
                           <tr>
                                <th></th>
                                <th>{{__('db.Total')}}</th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

             <!-- Transfer Tab -->
            <div role="tabpanel" class="tab-pane fade" id="user-transfer">
                 <div class="report-cards-mobile" id="transfer-mobile-cards"></div>
                <div class="table-responsive">
                    <table id="transfer-table" class="table modern-table" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="not-exported"></th>
                                <th>{{__('db.date')}}</th>
                                <th>{{__('db.reference')}}</th>
                                <th>{{__('db.From')}}</th>
                                <th>{{__('db.To')}}</th>
                                <th>{{__('db.product')}} ({{__('db.qty')}})</th>
                                <th>{{__('db.grand total')}}</th>
                                <th>{{__('db.Status')}}</th>
                            </tr>
                        </thead>
                        <tfoot class="tfoot active">
                            <tr>
                                <th></th>
                                <th>{{__('db.Total')}}</th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Payment Tab -->
            <div role="tabpanel" class="tab-pane fade" id="user-payments">
                <div class="report-cards-mobile" id="payment-mobile-cards"></div>
                <div class="table-responsive">
                    <table id="payment-table" class="table modern-table" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="not-exported"></th>
                                <th>{{__('db.date')}}</th>
                                <th>{{__('db.reference')}}</th>
                                <th>{{__('db.Amount')}}</th>
                                <th>{{__('db.Paid Method')}}</th>
                            </tr>
                        </thead>
                        <tfoot class="tfoot active">
                            <tr>
                                <th></th>
                                <th>{{__('db.Total')}}</th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Expense Tab -->
            <div role="tabpanel" class="tab-pane fade" id="user-expense">
                 <div class="report-cards-mobile" id="expense-mobile-cards"></div>
                <div class="table-responsive">
                    <table id="expense-table" class="table modern-table" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="not-exported"></th>
                                <th>{{__('db.date')}}</th>
                                <th>{{__('db.reference')}}</th>
                                <th>{{__('db.Warehouse')}}</th>
                                <th>{{__('db.category')}}</th>
                                <th>{{__('db.Amount')}}</th>
                                <th>{{__('db.Note')}}</th>
                            </tr>
                        </thead>
                        <tfoot class="tfoot active">
                            <tr>
                                <th></th>
                                <th>{{__('db.Total')}}</th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            
            <!-- Payroll Tab -->
            <div role="tabpanel" class="tab-pane fade" id="user-payroll">
                 <div class="report-cards-mobile" id="payroll-mobile-cards"></div>
                <div class="table-responsive">
                    <table id="payroll-table" class="table modern-table" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="not-exported"></th>
                                <th>{{__('db.date')}}</th>
                                <th>{{__('db.reference')}}</th>
                                <th>{{__('db.Employee')}}</th>
                                <th>{{__('db.Amount')}}</th>
                                <th>{{__('db.Method')}}</th>
                            </tr>
                        </thead>
                        <tfoot class="tfoot active">
                             <tr>
                                <th></th>
                                <th>{{__('db.Total')}}</th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        @else
        <div class="container-fluid mt-5">
            <div class="alert alert-info text-center" style="background: #F3F4F6; border: 1px solid #E5E7EB; color: #374151; border-radius: 12px; padding: 40px;">
                <h3 style="font-family: 'Public Sans', sans-serif; font-weight: 700; margin-bottom: 12px;">{{__('No Users Available')}}</h3>
                <p style="font-family: 'Inter', sans-serif;">{{__('Please add users to view this report.')}}</p>
                <a href="{{route('user.create')}}" class="btn btn-primary mt-3" style="border-radius: 8px;">Add New User</a>
            </div>
        </div>
        @endif
    </div>
</section>

@endsection

@push('css')
<style>
    :root {
        --primary-color: #2D71F8;
        --text-dark: #030712;
        --text-gray: #6A7282;
        --bg-light: #F3F4F6;
        --border-color: #E5E7EB;
    }

    .report-page-header { padding: 20px 0; margin-bottom: 8px; }
    .report-page-title { font-family: 'Public Sans', sans-serif; font-size: 24px; font-weight: 700; color: var(--text-dark); margin: 0; }
    
    /* Filter Bar Styles */
    .report-filter-form { background: #fff; padding: 16px; border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
    .report-filter-group { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
    
    .report-nav-date, .report-nav-select {
        display: flex; align-items: center; background: #fff; border: 1px solid var(--border-color); border-radius: 8px; padding: 0 12px; height: 42px; width: 100%; max-width: 300px;
    }
    .report-nav-date:focus-within { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1); }
    
    .report-nav-date-input { border: none; outline: none; width: 100%; font-size: 13px; font-family: 'Inter', sans-serif; color: var(--text-dark); background: transparent; }
    .report-nav-date-icon, .report-nav-select-icon { margin-right: 10px; color: var(--text-dark); display: flex; align-items: center; }

    /* Customizing bootstrap select to match */
    .report-nav-select { padding: 0; position: relative; }
    .report-nav-select .bootstrap-select { width: 100% !important; }
    .report-nav-select .dropdown-toggle { border: none !important; background: transparent !important; height: 40px; outline: none !important; box-shadow: none !important; padding-left: 40px; }
    .report-nav-select .filter-option-inner-inner { font-size: 13px; color: var(--text-dark); font-family: 'Inter', sans-serif; padding-top: 4px; }
    .report-nav-select-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); z-index: 2; pointer-events: none; display: flex; align-items: center; justify-content: center; }

    .report-submit-btn { background: var(--primary-color); color: #fff; border: none; border-radius: 8px; padding: 0 24px; height: 42px; font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.2s; }
    .report-submit-btn:hover { background: #1e5fd8; }

    /* Tabs */
    .customer-report-tabs-container {
        background: #F3F4F6;
        border-radius: 8px;
        padding: 4px;
        margin-top: 20px;
        margin-bottom: 24px;
    }

    .customer-report-tabs {
        border-bottom: none;
        display: flex;
        gap: 0;
    }

    .customer-report-tabs .nav-item {
        flex: 1;
        margin-bottom: 0;
    }

    .customer-report-tabs .nav-link {
        border: none;
        border-radius: 6px;
        color: #6B7280;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 500;
        padding: 10px 24px;
        text-align: center;
        width: 100%;
        background: transparent;
        transition: all 0.2s ease;
    }

    .customer-report-tabs .nav-link:hover {
        color: #111827;
        background: rgba(255, 255, 255, 0.5);
    }

    .customer-report-tabs .nav-link.active {
        background: #FFFFFF;
        color: #111827;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .customer-report-tabs .nav-link.active::after {
        display: none;
    }

    /* Table */
    .modern-table { border-collapse: separate; border-spacing: 0; width: 100%; }
    .modern-table thead th { background: #F9FAFB; padding: 16px; font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-gray); border-bottom: 1px solid var(--border-color); text-align: left; }
    .modern-table tbody td { padding: 16px; font-family: 'Inter', sans-serif; font-size: 13px; color: var(--text-dark); border-bottom: 1px solid var(--border-color); vertical-align: middle; }
    .modern-table tbody tr:hover { background-color: #F9FAFB; }
    .modern-table tfoot th { background: #F9FAFB; padding: 16px; font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 700; color: var(--text-dark); border-top: 2px solid var(--border-color); }

    /* Mobile Cards */
    .report-cards-mobile { display: none; flex-direction: column; gap: 12px; margin-bottom: 24px; }
    .report-card-mobile { background: #fff; border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    .report-card-header { display: flex; align-items: center; justify-content: space-between; padding: 16px; cursor: pointer; background: #fff; }
    .report-card-info { display: flex; flex-direction: column; gap: 4px; flex: 1; }
    .report-card-ref { font-size: 14px; font-weight: 600; color: var(--text-dark); }
    .report-card-date { font-size: 12px; color: var(--text-gray); }
    .report-card-meta { font-size: 12px; color: var(--text-gray); font-style: italic; }
    .report-card-amount { font-size: 13px; font-weight: 700; color: var(--primary-color); margin: 0 12px; }
     .report-card-status { font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 12px; background: #F3F4F6; color: var(--text-gray); }
    .report-card-arrow { transition: transform 0.3s ease; }
    .report-card-mobile.active .report-card-arrow { transform: rotate(180deg); }
    .report-card-content { display: none; padding: 0 16px 16px 16px; border-top: 1px solid #F3F4F6; background: #FAFBFC; }
    .report-card-mobile.active .report-card-content { display: block; }
    .report-card-data-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #F3F4F6; }
    .report-card-label { font-size: 12px; font-weight: 600; color: var(--text-gray); }
    .report-card-data { font-size: 12px; font-weight: 500; color: var(--text-dark); text-align: right; }

    @media (max-width: 768px) {
        .report-filter-group { flex-direction: column; align-items: stretch; }
        .report-nav-date, .report-nav-select { max-width: 100%; }
        .report-cards-mobile { display: flex; }
        .table-responsive { display: none; }
        .customer-report-tabs { flex-direction: column; }
        .tab-content { padding: 0 4px; }
    }
</style>
@endpush

@push('scripts')
<script type="text/javascript">
    $("ul#report").siblings('a').attr('aria-expanded','true');
    $("ul#report").addClass("show");
    $("ul#report #user-report-menu").addClass("active");

    var start_date = <?php echo json_encode($start_date); ?>;
    var end_date = <?php echo json_encode($end_date); ?>;
    var user_id = <?php echo json_encode($user_id); ?>;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#user_id').val($('input[name="user_id_hidden"]').val());
    $('.selectpicker').selectpicker('refresh');
    
    $(".daterangepicker-field").daterangepicker({
        callback: function(startDate, endDate, period){
            var start_date = startDate.format('YYYY-MM-DD');
            var end_date = endDate.format('YYYY-MM-DD');
            var title = start_date + ' To ' + end_date;
            $(this).val(title);
            $('input[name="start_date"]').val(start_date);
            $('input[name="end_date"]').val(end_date);
        }
    });

    // Mobile Card Templates
     function getSaleCardHtml(data) {
        // columns: key, date, ref, customer, warehouse, product, grand_total, paid, due, status
        return `
            <div class="report-card-mobile">
                <div class="report-card-header" onclick="this.parentElement.classList.toggle('active')">
                    <div class="report-card-info">
                        <span class="report-card-ref">${data.reference_no}</span>
                        <span class="report-card-date">${data.date}</span>
                    </div>
                     <div class="report-card-right" style="text-align:right;">
                        <span class="report-card-amount">${data.grand_total}</span>
                        <div style="margin-top:4px;">${data.status}</div>
                    </div>
                    <div class="report-card-arrow">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M5 7.5L10 12.5L15 7.5" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                </div>
                <div class="report-card-content">
                    <div class="report-card-data-row">
                        <span class="report-card-label">Warehouse</span>
                        <span class="report-card-data">${data.warehouse}</span>
                    </div>
                    <div class="report-card-data-row">
                        <span class="report-card-label">Customer</span>
                        <span class="report-card-data">${data.customer}</span>
                    </div>
                    <div class="report-card-data-row">
                        <span class="report-card-label">Products</span>
                        <span class="report-card-data">${data.product}</span>
                    </div>
                     <div class="report-card-data-row">
                        <span class="report-card-label">Paid</span>
                        <span class="report-card-data">${data.paid}</span>
                    </div>
                     <div class="report-card-data-row">
                        <span class="report-card-label">Due</span>
                        <span class="report-card-data">${data.due}</span>
                    </div>
                </div>
            </div>
        `;
    }

    function getPurchaseCardHtml(data) {
         // columns: key, date, ref, supplier, warehouse, product, grand_total, paid, balance, status
        return `
            <div class="report-card-mobile">
                <div class="report-card-header" onclick="this.parentElement.classList.toggle('active')">
                    <div class="report-card-info">
                        <span class="report-card-ref">${data.reference_no}</span>
                        <span class="report-card-date">${data.date}</span>
                    </div>
                    <div class="report-card-right" style="text-align:right;">
                         <span class="report-card-amount">${data.grand_total}</span>
                         <div style="margin-top:4px;">${data.status}</div>
                    </div>
                    <div class="report-card-arrow">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M5 7.5L10 12.5L15 7.5" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                </div>
                <div class="report-card-content">
                    <div class="report-card-data-row">
                        <span class="report-card-label">Warehouse</span>
                        <span class="report-card-data">${data.warehouse}</span>
                    </div>
                     <div class="report-card-data-row">
                        <span class="report-card-label">Supplier</span>
                        <span class="report-card-data">${data.supplier}</span>
                    </div>
                    <div class="report-card-data-row">
                        <span class="report-card-label">Products</span>
                        <span class="report-card-data">${data.product}</span>
                    </div>
                     <div class="report-card-data-row">
                        <span class="report-card-label">Paid</span>
                        <span class="report-card-data">${data.paid}</span>
                    </div>
                     <div class="report-card-data-row">
                        <span class="report-card-label">Balance</span>
                        <span class="report-card-data">${data.balance}</span>
                    </div>
                </div>
            </div>
        `;
    }

    function getQuotationCardHtml(data) {
        // columns: key, date, ref, customer, warehouse, product, grand_total, status
         return `
            <div class="report-card-mobile">
                <div class="report-card-header" onclick="this.parentElement.classList.toggle('active')">
                    <div class="report-card-info">
                        <span class="report-card-ref">${data.reference_no}</span>
                        <span class="report-card-date">${data.date}</span>
                    </div>
                     <div class="report-card-right" style="text-align:right;">
                         <span class="report-card-amount">${data.grand_total}</span>
                         <div style="margin-top:4px;">${data.status}</div>
                    </div>
                    <div class="report-card-arrow">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M5 7.5L10 12.5L15 7.5" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                </div>
                <div class="report-card-content">
                    <div class="report-card-data-row">
                        <span class="report-card-label">Warehouse</span>
                        <span class="report-card-data">${data.warehouse}</span>
                    </div>
                    <div class="report-card-data-row">
                        <span class="report-card-label">Customer</span>
                        <span class="report-card-data">${data.customer}</span>
                    </div>
                    <div class="report-card-data-row">
                        <span class="report-card-label">Products</span>
                        <span class="report-card-data">${data.product}</span>
                    </div>
                </div>
            </div>
        `;
    }

    function getTransferCardHtml(data) {
        // columns: key, date, reference_no, fromWarehouse, toWarehouse, product, grandTotal, status
         return `
            <div class="report-card-mobile">
                <div class="report-card-header" onclick="this.parentElement.classList.toggle('active')">
                    <div class="report-card-info">
                        <span class="report-card-ref">${data.reference_no}</span>
                        <span class="report-card-date">${data.date}</span>
                    </div>
                     <div class="report-card-right" style="text-align:right;">
                         <span class="report-card-amount">${data.grandTotal}</span>
                         <div style="margin-top:4px;">${data.status}</div>
                    </div>
                    <div class="report-card-arrow">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M5 7.5L10 12.5L15 7.5" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                </div>
                <div class="report-card-content">
                    <div class="report-card-data-row">
                        <span class="report-card-label">From</span>
                        <span class="report-card-data">${data.fromWarehouse}</span>
                    </div>
                    <div class="report-card-data-row">
                        <span class="report-card-label">To</span>
                        <span class="report-card-data">${data.toWarehouse}</span>
                    </div>
                    <div class="report-card-data-row">
                        <span class="report-card-label">Products</span>
                        <span class="report-card-data">${data.product}</span>
                    </div>
                </div>
            </div>
        `;
    }

    function getPaymentCardHtml(data) {
        // columns: key, date, reference_no, amount, paying_method
        return `
            <div class="report-card-mobile">
                <div class="report-card-header" onclick="this.parentElement.classList.toggle('active')">
                    <div class="report-card-info">
                        <span class="report-card-ref">${data.reference_no}</span>
                        <span class="report-card-date">${data.date}</span>
                    </div>
                    <span class="report-card-amount">${data.amount}</span>
                    <div class="report-card-arrow">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M5 7.5L10 12.5L15 7.5" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                </div>
                <div class="report-card-content">
                    <div class="report-card-data-row">
                        <span class="report-card-label">Method</span>
                        <span class="report-card-data">${data.paying_method}</span>
                    </div>
                </div>
            </div>
        `;
    }

     function getExpenseCardHtml(data) {
        // columns: key, date, reference_no, warehouse, category, amount, note
         return `
            <div class="report-card-mobile">
                <div class="report-card-header" onclick="this.parentElement.classList.toggle('active')">
                    <div class="report-card-info">
                        <span class="report-card-ref">${data.reference_no}</span>
                        <span class="report-card-date">${data.date}</span>
                    </div>
                    <span class="report-card-amount">${data.amount}</span>
                    <div class="report-card-arrow">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M5 7.5L10 12.5L15 7.5" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                </div>
                <div class="report-card-content">
                    <div class="report-card-data-row">
                        <span class="report-card-label">Warehouse</span>
                        <span class="report-card-data">${data.warehouse}</span>
                    </div>
                    <div class="report-card-data-row">
                        <span class="report-card-label">Category</span>
                        <span class="report-card-data">${data.category}</span>
                    </div>
                     <div class="report-card-data-row">
                        <span class="report-card-label">Note</span>
                        <span class="report-card-data">${data.note}</span>
                    </div>
                </div>
            </div>
        `;
    }

     function getPayrollCardHtml(data) {
         // columns: key, date, reference_no, employee (user), amount, method
          return `
            <div class="report-card-mobile">
                <div class="report-card-header" onclick="this.parentElement.classList.toggle('active')">
                    <div class="report-card-info">
                        <span class="report-card-ref">${data.reference_no}</span>
                        <span class="report-card-date">${data.date}</span>
                    </div>
                    <span class="report-card-amount">${data.amount}</span>
                    <div class="report-card-arrow">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M5 7.5L10 12.5L15 7.5" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                </div>
                <div class="report-card-content">
                    <div class="report-card-data-row">
                        <span class="report-card-label">Employee</span>
                        <span class="report-card-data">${data.employee}</span>
                    </div>
                    <div class="report-card-data-row">
                        <span class="report-card-label">Method</span>
                        <span class="report-card-data">${data.method}</span>
                    </div>
                </div>
            </div>
        `;
     }


    var commonButtons = [
        { extend: 'pdf', text: '<i title="export to pdf" class="fa fa-file-pdf-o"></i>', exportOptions: { columns: ':visible:Not(.not-exported)', rows: ':visible' }, footer:true },
        { extend: 'csv', text: '<i title="export to csv" class="fa fa-file-text-o"></i>', exportOptions: { columns: ':visible:Not(.not-exported)', rows: ':visible' }, footer:true },
        { extend: 'print', text: '<i title="print" class="fa fa-print"></i>', exportOptions: { columns: ':visible:Not(.not-exported)', rows: ':visible' }, footer:true },
        { extend: 'colvis', text: '<i title="column visibility" class="fa fa-eye"></i>', columns: ':gt(0)' }
    ];

    $('#sale-table').DataTable({
        "processing": true, "serverSide": true,
        "ajax":{ url:"user-sale-data", data:{ start_date: start_date, end_date: end_date, user_id: user_id }, dataType: "json", type:"post" },
        "columns": [ {"data": "key"}, {"data": "date"}, {"data": "reference_no"}, {"data": "customer"}, {"data": "warehouse"}, {"data": "product"}, {"data": "grand_total"}, {"data": "paid"}, {"data": "due"}, {"data": "status"} ],
        'language': { 'lengthMenu': '_MENU_ {{__("db.records per page")}}', "info": '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>', "search": '{{__("db.Search")}}', 'paginate': { 'previous': '<i class="dripicons-chevron-left"></i>', 'next': '<i class="dripicons-chevron-right"></i>' } },
        order:[['1', 'desc']],
        "columnDefs": [ { "orderable": false, "targets": [0, 3, 4, 5, 6, 7, 8] }, { 'render': function(data, type, row, meta){ if(type === 'display'){ data = '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>'; } return data; }, 'checkboxes': { 'selectRow': true, 'selectAllRender': '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>' }, 'targets': [0] } ],
        'select': { style: 'multi',  selector: 'td:first-child'},
        'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
        dom: '<"row"lfB>rtip',
        buttons: commonButtons,
        drawCallback: function () {
            var api = this.api();
            datatable_sum_sale(api, false);
             var json = api.ajax.json();
            var $container = $('#sale-mobile-cards');
            $container.empty();
            if (json && json.data) {
                json.data.forEach(function(row) {
                    $container.append(getSaleCardHtml(row));
                });
            }
        }
    });

    $('#purchase-table').DataTable({
        "processing": true, "serverSide": true,
        "ajax":{ url:"user-purchase-data", data:{ start_date: start_date, end_date: end_date, user_id: user_id }, dataType: "json", type:"post" },
        "columns": [ {"data": "key"}, {"data": "date"}, {"data": "reference_no"}, {"data": "supplier"}, {"data": "warehouse"}, {"data": "product"}, {"data": "grand_total"}, {"data": "paid"}, {"data": "balance"}, {"data": "status"} ],
         'language': { 'lengthMenu': '_MENU_ {{__("db.records per page")}}', "info": '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>', "search": '{{__("db.Search")}}', 'paginate': { 'previous': '<i class="dripicons-chevron-left"></i>', 'next': '<i class="dripicons-chevron-right"></i>' } },
        order:[['1', 'desc']],
        "columnDefs": [ { "orderable": false, "targets": [0, 3, 4, 5, 6, 7, 8] }, { 'render': function(data, type, row, meta){ if(type === 'display'){ data = '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>'; } return data; }, 'checkboxes': { 'selectRow': true, 'selectAllRender': '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>' }, 'targets': [0] } ],
        'select': { style: 'multi',  selector: 'td:first-child'},
        'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
        dom: '<"row"lfB>rtip',
        buttons: commonButtons,
        drawCallback: function () {
            var api = this.api();
            datatable_sum_purchase(api, false);
            var json = api.ajax.json();
            var $container = $('#purchase-mobile-cards');
            $container.empty();
            if (json && json.data) {
                json.data.forEach(function(row) {
                    $container.append(getPurchaseCardHtml(row));
                });
            }
        }
    });

    $('#quotation-table').DataTable({
        "processing": true, "serverSide": true,
        "ajax":{ url:"user-quotation-data", data:{ start_date: start_date, end_date: end_date, user_id: user_id }, dataType: "json", type:"post" },
        "columns": [ {"data": "key"}, {"data": "date"}, {"data": "reference_no"}, {"data": "customer"}, {"data": "warehouse"}, {"data": "product"}, {"data": "grand_total"}, {"data": "status"} ],
         'language': { 'lengthMenu': '_MENU_ {{__("db.records per page")}}', "info": '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>', "search": '{{__("db.Search")}}', 'paginate': { 'previous': '<i class="dripicons-chevron-left"></i>', 'next': '<i class="dripicons-chevron-right"></i>' } },
        order:[['1', 'desc']],
        "columnDefs": [ { "orderable": false, "targets": [0, 3, 4, 5, 6, 7] }, { 'render': function(data, type, row, meta){ if(type === 'display'){ data = '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>'; } return data; }, 'checkboxes': { 'selectRow': true, 'selectAllRender': '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>' }, 'targets': [0] } ],
        'select': { style: 'multi',  selector: 'td:first-child'},
        'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
        dom: '<"row"lfB>rtip',
        buttons: commonButtons,
        drawCallback: function () {
            var api = this.api();
            datatable_sum_quotation(api, false);
             var json = api.ajax.json();
            var $container = $('#quotation-mobile-cards');
            $container.empty();
            if (json && json.data) {
                json.data.forEach(function(row) {
                    $container.append(getQuotationCardHtml(row));
                });
            }
        }
    });

    $('#transfer-table').DataTable({
        "processing": true, "serverSide": true,
        "ajax":{ url:"user-transfer-data", data:{ start_date: start_date, end_date: end_date, user_id: user_id }, dataType: "json", type:"post" },
        "columns": [ {"data": "key"}, {"data": "date"}, {"data": "reference_no"}, {"data": "fromWarehouse"}, {"data": "toWarehouse"}, {"data": "product"}, {"data": "grandTotal"}, {"data": "status"} ],
         'language': { 'lengthMenu': '_MENU_ {{__("db.records per page")}}', "info": '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>', "search": '{{__("db.Search")}}', 'paginate': { 'previous': '<i class="dripicons-chevron-left"></i>', 'next': '<i class="dripicons-chevron-right"></i>' } },
        order:[['1', 'desc']],
        "columnDefs": [ { "orderable": false, "targets": [0, 2, 3, 4] }, { 'render': function(data, type, row, meta){ if(type === 'display'){ data = '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>'; } return data; }, 'checkboxes': { 'selectRow': true, 'selectAllRender': '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>' }, 'targets': [0] } ],
        'select': { style: 'multi',  selector: 'td:first-child'},
        'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
        dom: '<"row"lfB>rtip',
        buttons: commonButtons,
        drawCallback: function () {
            var api = this.api();
            datatable_sum_transfer(api, false);
            var json = api.ajax.json();
            var $container = $('#transfer-mobile-cards');
            $container.empty();
            if (json && json.data) {
                json.data.forEach(function(row) {
                    $container.append(getTransferCardHtml(row));
                });
            }
        }
    });

    $('#payment-table').DataTable({
        "processing": true, "serverSide": true,
        "ajax":{ url:"user-payment-data", data:{ start_date: start_date, end_date: end_date, user_id: user_id }, dataType: "json", type:"post" },
        "columns": [ {"data": "key"}, {"data": "date"}, {"data": "reference_no"}, {"data": "amount"}, {"data": "paying_method"} ],
         'language': { 'lengthMenu': '_MENU_ {{__("db.records per page")}}', "info": '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>', "search": '{{__("db.Search")}}', 'paginate': { 'previous': '<i class="dripicons-chevron-left"></i>', 'next': '<i class="dripicons-chevron-right"></i>' } },
        order:[['1', 'desc']],
        "columnDefs": [ { "orderable": false, "targets": [0, 2, 3, 4] }, { 'render': function(data, type, row, meta){ if(type === 'display'){ data = '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>'; } return data; }, 'checkboxes': { 'selectRow': true, 'selectAllRender': '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>' }, 'targets': [0] } ],
        'select': { style: 'multi',  selector: 'td:first-child'},
        'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
        dom: '<"row"lfB>rtip',
        buttons: commonButtons,
        drawCallback: function () {
            var api = this.api();
            datatable_sum_payment(api, false);
            var json = api.ajax.json();
            var $container = $('#payment-mobile-cards');
            $container.empty();
            if (json && json.data) {
                json.data.forEach(function(row) {
                    $container.append(getPaymentCardHtml(row));
                });
            }
        }
    });

    $('#expense-table').DataTable({
        "processing": true, "serverSide": true,
        "ajax":{ url:"user-expense-data", data:{ start_date: start_date, end_date: end_date, user_id: user_id }, dataType: "json", type:"post" },
        "columns": [ {"data": "key"}, {"data": "date"}, {"data": "reference_no"}, {"data": "warehouse"}, {"data": "category"}, {"data": "amount"}, {"data": "note"} ],
         'language': { 'lengthMenu': '_MENU_ {{__("db.records per page")}}', "info": '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>', "search": '{{__("db.Search")}}', 'paginate': { 'previous': '<i class="dripicons-chevron-left"></i>', 'next': '<i class="dripicons-chevron-right"></i>' } },
        order:[['1', 'desc']],
        "columnDefs": [ { "orderable": false, "targets": [0, 3, 4, 5, 6] }, { 'render': function(data, type, row, meta){ if(type === 'display'){ data = '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>'; } return data; }, 'checkboxes': { 'selectRow': true, 'selectAllRender': '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>' }, 'targets': [0] } ],
        'select': { style: 'multi',  selector: 'td:first-child'},
        'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
        dom: '<"row"lfB>rtip',
        buttons: commonButtons,
        drawCallback: function () {
            var api = this.api();
            datatable_sum_expense(api, false);
            var json = api.ajax.json();
            var $container = $('#expense-mobile-cards');
            $container.empty();
            if (json && json.data) {
                json.data.forEach(function(row) {
                    $container.append(getExpenseCardHtml(row));
                });
            }
        }
    });

    $('#payroll-table').DataTable({
        "processing": true, "serverSide": true,
        "ajax":{ url:"user-payroll-data", data:{ start_date: start_date, end_date: end_date, user_id: user_id }, dataType: "json", type:"post" },
        "columns": [ {"data": "key"}, {"data": "date"}, {"data": "reference_no"}, {"data": "employee"}, {"data": "amount"}, {"data": "method"} ],
         'language': { 'lengthMenu': '_MENU_ {{__("db.records per page")}}', "info": '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>', "search": '{{__("db.Search")}}', 'paginate': { 'previous': '<i class="dripicons-chevron-left"></i>', 'next': '<i class="dripicons-chevron-right"></i>' } },
        order:[['1', 'desc']],
        "columnDefs": [ { "orderable": false, "targets": [0, 3, 4, 5] }, { 'render': function(data, type, row, meta){ if(type === 'display'){ data = '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>'; } return data; }, 'checkboxes': { 'selectRow': true, 'selectAllRender': '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>' }, 'targets': [0] } ],
        'select': { style: 'multi',  selector: 'td:first-child'},
        'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
        dom: '<"row"lfB>rtip',
        buttons: commonButtons,
        drawCallback: function () {
            var api = this.api();
            datatable_sum_payroll(api, false);
            var json = api.ajax.json();
            var $container = $('#payroll-mobile-cards');
            $container.empty();
            if (json && json.data) {
                json.data.forEach(function(row) {
                    $container.append(getPayrollCardHtml(row));
                });
            }
        }
    });

    function datatable_sum_sale(dt_selector, is_calling_first) {
        if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
            var rows = dt_selector.rows( '.selected' ).indexes();
            $( dt_selector.column( 6 ).footer() ).html(dt_selector.cells( rows, 6, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 7 ).footer() ).html(dt_selector.cells( rows, 7, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 8 ).footer() ).html(dt_selector.cells( rows, 8, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
        else {
            $( dt_selector.column( 6 ).footer() ).html(dt_selector.column( 6, {page:'current'} ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 7 ).footer() ).html(dt_selector.column( 7, {page:'current'} ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 8 ).footer() ).html(dt_selector.column( 8, {page:'current'} ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

    function datatable_sum_purchase(dt_selector, is_calling_first) {
        if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
            var rows = dt_selector.rows( '.selected' ).indexes();
            $( dt_selector.column( 6 ).footer() ).html(dt_selector.cells( rows, 6, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 7 ).footer() ).html(dt_selector.cells( rows, 7, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 8 ).footer() ).html(dt_selector.cells( rows, 8, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
        else {
            $( dt_selector.column( 6 ).footer() ).html(dt_selector.column( 6, {page:'current'} ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 7 ).footer() ).html(dt_selector.column( 7, {page:'current'} ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 8 ).footer() ).html(dt_selector.column( 8, {page:'current'} ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

    function datatable_sum_quotation(dt_selector, is_calling_first) {
        if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
            var rows = dt_selector.rows( '.selected' ).indexes();
            $( dt_selector.column( 6 ).footer() ).html(dt_selector.cells( rows, 6, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
        else {
            $( dt_selector.column( 6 ).footer() ).html(dt_selector.column( 6, {page:'current'} ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

    function datatable_sum_transfer(dt_selector, is_calling_first) {
        if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
            var rows = dt_selector.rows( '.selected' ).indexes();
            $( dt_selector.column( 6 ).footer() ).html(dt_selector.cells( rows, 6, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
        else {
            $( dt_selector.column( 6 ).footer() ).html(dt_selector.column( 6, {page:'current'} ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

    function datatable_sum_payment(dt_selector, is_calling_first) {
        if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
            var rows = dt_selector.rows( '.selected' ).indexes();
            $( dt_selector.column( 3 ).footer() ).html(dt_selector.cells( rows, 3, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
        else {
            $( dt_selector.column( 3 ).footer() ).html(dt_selector.column( 3, {page:'current'} ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

    function datatable_sum_expense(dt_selector, is_calling_first) {
        if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
            var rows = dt_selector.rows( '.selected' ).indexes();
            $( dt_selector.column( 5 ).footer() ).html(dt_selector.cells( rows, 5, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
        else {
            $( dt_selector.column( 5 ).footer() ).html(dt_selector.column( 5, {page:'current'} ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

    function datatable_sum_payroll(dt_selector, is_calling_first) {
        if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
            var rows = dt_selector.rows( '.selected' ).indexes();
            $( dt_selector.column( 4 ).footer() ).html(dt_selector.cells( rows, 4, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
        else {
            $( dt_selector.column( 4 ).footer() ).html(dt_selector.column( 4, {page:'current'} ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }
</script>
@endpush
