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
        <!-- Filters & Controls -->
        <div class="report-nav-container">
            <div class="report-nav-left">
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

            <div class="report-nav-right">
                <!-- Search Input (own row on tablet/mobile) -->
                <div class="report-nav-search">
                    <span class="report-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="report-nav-search-input" placeholder="{{__('db.Search')}} report...">
                </div>

                <!-- Export Dropdown -->
                <div class="report-nav-dropdown report-export-container">
                    <button class="report-nav-dropdown-btn" type="button" id="report-export-btn">
                        <span class="report-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="report-nav-dropdown-text">Export/Print List</span>
                        <span class="report-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    <!-- Export Dropdown Menu -->
                    <div class="report-export-dropdown" id="report-export-dropdown">
                        <div class="report-export-option" data-export="pdf">
                            <span class="report-export-icon"><i class="fa fa-file-pdf-o"></i></span>
                            <span class="report-export-text">Export as .PDF</span>
                        </div>
                        <div class="report-export-option" data-export="csv">
                            <span class="report-export-icon"><i class="fa fa-file-text-o"></i></span>
                            <span class="report-export-text">Export as .CSV</span>
                        </div>
                        <div class="report-export-option" data-export="print">
                            <span class="report-export-icon"><i class="fa fa-print"></i></span>
                            <span class="report-export-text">Print Report</span>
                        </div>
                    </div>
                </div>
            </div>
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

        @if(count($lims_user_list))
        <!-- Pagination Container -->
        <div class="report-pagination-container">
            <div class="report-pagination-left">
                <span class="report-pagination-info"></span>
            </div>
            <div class="report-pagination-middle">
                <!-- Pagination buttons moved here by JS -->
            </div>
            <div class="report-pagination-right">
                <div class="report-pagination-rows">
                    <span class="report-pagination-rows-text">10 data per row</span>
                    <span class="report-pagination-rows-arrow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </div>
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
    .report-nav-container { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; margin-bottom: 24px; }
    .report-nav-left { flex: 1; min-width: 0; }
    .report-nav-right { display: flex; align-items: center; gap: 12px; }

    .report-filter-form { background: #fff; padding: 16px; border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 1px 2px rgba(0,0,0,0.05); width: fit-content; }
    .report-filter-group { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
    
    .report-nav-date, .report-nav-select {
        display: flex; align-items: center; background: #fff; border: 1px solid var(--border-color); border-radius: 8px; padding: 0 12px; height: 42px; width: 100%; max-width: 300px;
    }
    .report-nav-date:focus-within { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1); }
    
    .report-nav-date-input { border: none; outline: none; width: 100%; font-size: 13px; font-family: 'Inter', sans-serif; color: var(--text-dark); background: transparent; }
    .report-nav-date-icon, .report-nav-select-icon { margin-right: 10px; color: var(--text-dark); display: flex; align-items: center; }

    /* Search & Export Controls */
    .report-nav-search { position: relative; width: 240px; }
    .report-nav-search-input { width: 100%; height: 40px; padding: 0 12px 0 40px; border-radius: 8px; border: 1px solid var(--border-color); font-family: 'Inter', sans-serif; font-size: 13px; color: var(--text-dark); outline: none; transition: all 0.2s; }
    .report-nav-search-input:focus { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1); }
    .report-nav-search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-gray); pointer-events: none; }

    .report-nav-dropdown { position: relative; }
    .report-nav-dropdown-btn { display: flex; align-items: center; gap: 8px; height: 40px; padding: 0 12px; background: #fff; border: 1px solid var(--border-color); border-radius: 8px; font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 500; color: var(--text-dark); cursor: pointer; transition: all 0.2s; }
    .report-nav-dropdown-btn:hover, .report-nav-dropdown.active .report-nav-dropdown-btn { border-color: var(--primary-color); background: #F8FAFC; }
    .report-export-dropdown { position: absolute; top: 100%; right: 0; margin-top: 8px; width: 200px; background: #fff; border: 1px solid var(--border-color); border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); display: none; z-index: 10; padding: 4px; }
    .report-nav-dropdown.active .report-export-dropdown { display: block; }
    .report-export-option { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 6px; cursor: pointer; transition: all 0.2s; }
    .report-export-option:hover { background: #F3F4F6; }
    .report-export-text { font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 500; color: var(--text-dark); }

    /* Pagination */
    .report-pagination-container { display: flex; justify-content: space-between; align-items: center; padding: 24px 0; margin-top: 20px; border-top: 1px solid var(--border-color); }
    .report-pagination-info { font-family: 'Inter', sans-serif; font-size: 13px; color: var(--text-gray); font-weight: 500; }
    .report-pagination-middle { display: flex; gap: 8px; }
    .report-pagination-btn { display: flex; align-items: center; justify-content: center; width: 32px; height: 32px; border: 1px solid var(--border-color); border-radius: 8px; background: #fff; cursor: pointer; transition: all 0.2s; color: var(--text-dark); }
    .report-pagination-btn:hover:not(:disabled) { border-color: var(--primary-color); color: var(--primary-color); }
    .report-pagination-btn.active { background: var(--primary-color); border-color: var(--primary-color); color: #fff; }
    .report-pagination-rows { display: flex; align-items: center; gap: 8px; background: #fff; border: 1px solid var(--border-color); border-radius: 8px; padding: 0 12px; height: 32px; cursor: pointer; }
    .report-pagination-rows-text { font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 500; color: var(--text-dark); }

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
        justify-content: space-evenly;
        width: 100%;
    }

    .customer-report-tabs .nav-item {
        flex: 1 1 0;
        margin-bottom: 0;
        min-width: 0;
    }

    .customer-report-tabs .nav-link {
        border: none;
        border-radius: 6px;
        color: #6B7280;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 500;
        padding: 10px 8px;
        text-align: center;
        width: 100%;
        display: block;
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

    /* Hide DataTables buttons since we use custom export dropdown */
    .dt-buttons { display: none !important; }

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

    /* Tablet: 500px–800px – full-width form, search and export on new lines, no overlap */
    @media (max-width: 800px) {
        .report-nav-container {
            flex-direction: column;
            align-items: stretch;
            width: 100%;
            gap: 12px;
        }
        .report-nav-left {
            width: 100%;
            order: 1;
        }
        .report-filter-form {
            width: 100%;
            max-width: none;
            box-sizing: border-box;
        }
        .report-filter-group {
            flex-direction: column;
            align-items: stretch;
            width: 100%;
        }
        .report-nav-date,
        .report-nav-select {
            max-width: none;
            width: 100%;
            box-sizing: border-box;
        }
        .report-submit-btn {
            width: 100%;
        }
        .report-nav-right {
            flex-direction: column;
            width: 100%;
            order: 2;
            gap: 12px;
        }
        .report-nav-search {
            width: 100%;
            max-width: none;
        }
        .report-export-container {
            width: 100%;
        }
        .report-nav-dropdown-btn {
            width: 100%;
            justify-content: center;
            box-sizing: border-box;
        }
    }

    /* Mobile: tabs horizontal (scroll if needed), cards for table */
    @media (max-width: 768px) {
        .report-filter-group { flex-direction: column; align-items: stretch; }
        .report-nav-date, .report-nav-select { max-width: none; width: 100%; }
        .report-cards-mobile { display: flex; }
        .table-responsive { display: none; }
        .customer-report-tabs {
            flex-direction: row;
            flex-wrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
        }
        .customer-report-tabs .nav-item {
            flex: 0 0 auto;
            min-width: 0;
        }
        .customer-report-tabs .nav-link {
            white-space: nowrap;
            padding: 10px 12px;
            font-size: 12px;
        }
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
        // 'language': { 'lengthMenu': '_MENU_ {{__("db.records per page")}}', "info": '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>', "search": '{{__("db.Search")}}', 'paginate': { 'previous': '<i class="dripicons-chevron-left"></i>', 'next': '<i class="dripicons-chevron-right"></i>' } },
        order:[['1', 'desc']],
        "columnDefs": [ { "orderable": false, "targets": [0, 3, 4, 5, 6, 7, 8] }, { 'render': function(data, type, row, meta){ if(type === 'display'){ data = '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>'; } return data; }, 'checkboxes': { 'selectRow': true, 'selectAllRender': '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>' }, 'targets': [0] } ],
        'select': { style: 'multi',  selector: 'td:first-child'},
        'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
        dom: 'rtB',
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
        // 'language': { 'lengthMenu': '_MENU_ {{__("db.records per page")}}', "info": '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>', "search": '{{__("db.Search")}}', 'paginate': { 'previous': '<i class="dripicons-chevron-left"></i>', 'next': '<i class="dripicons-chevron-right"></i>' } },
        order:[['1', 'desc']],
        "columnDefs": [ { "orderable": false, "targets": [0, 3, 4, 5, 6, 7, 8] }, { 'render': function(data, type, row, meta){ if(type === 'display'){ data = '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>'; } return data; }, 'checkboxes': { 'selectRow': true, 'selectAllRender': '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>' }, 'targets': [0] } ],
        'select': { style: 'multi',  selector: 'td:first-child'},
        'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
        dom: 'rtB',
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
        // 'language': { 'lengthMenu': '_MENU_ {{__("db.records per page")}}', "info": '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>', "search": '{{__("db.Search")}}', 'paginate': { 'previous': '<i class="dripicons-chevron-left"></i>', 'next': '<i class="dripicons-chevron-right"></i>' } },
        order:[['1', 'desc']],
        "columnDefs": [ { "orderable": false, "targets": [0, 3, 4, 5, 6, 7] }, { 'render': function(data, type, row, meta){ if(type === 'display'){ data = '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>'; } return data; }, 'checkboxes': { 'selectRow': true, 'selectAllRender': '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>' }, 'targets': [0] } ],
        'select': { style: 'multi',  selector: 'td:first-child'},
        'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
        dom: 'rtB',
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
        // 'language': { 'lengthMenu': '_MENU_ {{__("db.records per page")}}', "info": '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>', "search": '{{__("db.Search")}}', 'paginate': { 'previous': '<i class="dripicons-chevron-left"></i>', 'next': '<i class="dripicons-chevron-right"></i>' } },
        order:[['1', 'desc']],
        "columnDefs": [ { "orderable": false, "targets": [0, 2, 3, 4] }, { 'render': function(data, type, row, meta){ if(type === 'display'){ data = '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>'; } return data; }, 'checkboxes': { 'selectRow': true, 'selectAllRender': '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>' }, 'targets': [0] } ],
        'select': { style: 'multi',  selector: 'td:first-child'},
        'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
        dom: 'rtB',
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
        // 'language': { 'lengthMenu': '_MENU_ {{__("db.records per page")}}', "info": '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>', "search": '{{__("db.Search")}}', 'paginate': { 'previous': '<i class="dripicons-chevron-left"></i>', 'next': '<i class="dripicons-chevron-right"></i>' } },
        order:[['1', 'desc']],
        "columnDefs": [ { "orderable": false, "targets": [0, 2, 3, 4] }, { 'render': function(data, type, row, meta){ if(type === 'display'){ data = '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>'; } return data; }, 'checkboxes': { 'selectRow': true, 'selectAllRender': '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>' }, 'targets': [0] } ],
        'select': { style: 'multi',  selector: 'td:first-child'},
        'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
        dom: 'rtB',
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
        // 'language': { 'lengthMenu': '_MENU_ {{__("db.records per page")}}', "info": '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>', "search": '{{__("db.Search")}}', 'paginate': { 'previous': '<i class="dripicons-chevron-left"></i>', 'next': '<i class="dripicons-chevron-right"></i>' } },
        order:[['1', 'desc']],
        "columnDefs": [ { "orderable": false, "targets": [0, 3, 4, 5, 6] }, { 'render': function(data, type, row, meta){ if(type === 'display'){ data = '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>'; } return data; }, 'checkboxes': { 'selectRow': true, 'selectAllRender': '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>' }, 'targets': [0] } ],
        'select': { style: 'multi',  selector: 'td:first-child'},
        'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
        dom: 'rtB',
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
        // 'language': { 'lengthMenu': '_MENU_ {{__("db.records per page")}}', "info": '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>', "search": '{{__("db.Search")}}', 'paginate': { 'previous': '<i class="dripicons-chevron-left"></i>', 'next': '<i class="dripicons-chevron-right"></i>' } },
        order:[['1', 'desc']],
        "columnDefs": [ { "orderable": false, "targets": [0, 3, 4, 5] }, { 'render': function(data, type, row, meta){ if(type === 'display'){ data = '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>'; } return data; }, 'checkboxes': { 'selectRow': true, 'selectAllRender': '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>' }, 'targets': [0] } ],
        'select': { style: 'multi',  selector: 'td:first-child'},
        'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
        dom: 'rtB',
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

    /* --- Shared UI Logic for Search, Export & Pagination --- */

    var tables = {
        '#user-sale': $('#sale-table').DataTable(),
        '#user-purchase': $('#purchase-table').DataTable(),
        '#user-quotation': $('#quotation-table').DataTable(),
        '#user-transfer': $('#transfer-table').DataTable(),
        '#user-payments': $('#payment-table').DataTable(),
        '#user-expense': $('#expense-table').DataTable(),
        '#user-payroll': $('#payroll-table').DataTable()
    };
    var currentTab = '#user-sale';

    // Track active tab
    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        currentTab = $(e.target).attr('href');
        var api = tables[currentTab];
        if(api) {
            // Re-draw to update pagination view for the new tab
             updatePagination(api);
             api.columns.adjust().draw('page'); // Ensure columns align
        }
        // Clear search input on tab switch? Optional.
        // $('.report-nav-search-input').val(''); 
        // api.search('').draw(); 
    });

    // Custom Search
    $('.report-nav-search-input').on('keyup', function() {
        var api = tables[currentTab];
        if(api) {
            api.search(this.value).draw();
        }
    });

    // Custom Export
    $('#report-export-btn').on('click', function(e) {
        e.stopPropagation();
        $(this).parent().toggleClass('active');
    });
    
    $(document).on('click', function() { $('.report-nav-dropdown').removeClass('active'); });

    $('.report-export-option').on('click', function() {
        var type = $(this).data('export');
        var api = tables[currentTab];
        if(api) {
            // Directly trigger the export based on type
            switch(type) {
                case 'pdf':
                    api.button(0).trigger();
                    break;
                case 'csv':
                    api.button(1).trigger();
                    break;
                case 'print':
                    api.button(2).trigger();
                    break;
            }
        }
        $('.report-nav-dropdown').removeClass('active');
    });

    // Shared Pagination Update
    function updatePagination(api) {
        var info = api.page.info();
        $('.report-pagination-info').html('Showing ' + (info.start + 1) + ' - ' + info.end + ' (' + info.recordsTotal + ')');
        
        var prevDisabled = info.page === 0 ? 'disabled' : '';
        var nextDisabled = info.page === info.pages - 1 ? 'disabled' : '';
        
        var html = '<button class="report-pagination-btn prev" ' + prevDisabled + '><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>';
        
        // Simple pagination logic (similar to product report)
        // For simplicity, just showing simple Prev/Next and current page or small range
        // If we want full numbered pagination we need complex logic.
        // Product report uses simple prev/next button style but calls internal DT?
        // Actually product report copies the buttons? 
        // Let's implement custom simple navigation first or hook into DT's pager
        
        // Better: Hook buttons to DT page actions
        $('.report-pagination-middle').html(html + '<button class="report-pagination-btn next" ' + nextDisabled + '><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>');
        
        $('.report-pagination-btn.prev').on('click', function() { api.page('previous').draw('page'); });
        $('.report-pagination-btn.next').on('click', function() { api.page('next').draw('page'); });

        // Update rows per page text
        $('.report-pagination-rows-text').text(info.length + ' data per row');
    }

    // Rows per page dropdown
    $('.report-pagination-rows').on('click', function(e) {
         // This would ideally open a dropdown to select 10, 25, 50, etc.
         // For now, let's toggle between 10, 25, 50, 100 on click
         var api = tables[currentTab];
         var currentLen = api.page.len();
         var nextLen = currentLen === 10 ? 25 : (currentLen === 25 ? 50 : (currentLen === 50 ? 100 : 10));
         api.page.len(nextLen).draw();
    });

    // Hook updatePagination into all drawCallbacks
    var originalDrawCallbackSale = $('#sale-table').DataTable().settings()[0].oInit.drawCallback;
    $('#sale-table').DataTable().on('draw', function () {
        if(currentTab === '#user-sale') updatePagination(this.api());
    });
    
    // We need to make sure updatePagination is called for other tables too. 
    // Since I cannot easy replace the drawCallback in existing initialized tables (I just defined them), 
    // I should have defined the drawCallback to call updatePagination inside the initialization.
    // I will use a helper to wrap init? No, I will just re-init or use the global listener?
    // DT fires 'draw.dt' event.
    
    // Global listener for ALL tables on this page to update pagination if they are active
    $('table.dataTable').on('draw.dt', function () {
        var api = $(this).DataTable();
        // Identify which tab satisfies this table
        var tabId = '#' + $(this).closest('.tab-pane').attr('id');
        if(tabId === currentTab) {
            updatePagination(api);
        }
    });


</script>
@endpush
