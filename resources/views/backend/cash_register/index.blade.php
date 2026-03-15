@extends('backend.layout.main') @section('content')

<x-success-message key="message" />
<x-error-message key="not_permitted" />

<section style="padding:0;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">MENU</a>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">CASH REGISTER</span>
    </div>
    
    <div class="container-fluid">
        <!-- Cash Register Page Header Container - Title Row -->
        <div class="cash-register-page-header">
            <h1 class="cash-register-page-title">Cash Register</h1>
        </div>
        
        <!-- Cash Register Navigation Container - Search/Filter Row -->
        <div class="cash-register-nav-container">
            <!-- Left Group: Search and Filter -->
            <div class="cash-register-nav-left">
                <!-- Search Input -->
                <div class="cash-register-nav-search">
                    <span class="cash-register-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="cash-register-nav-search-input" id="cash-register-search-input" placeholder="Search by user, warehouse or ID">
                </div>
            </div>
            
            <!-- Right Group: Show Row and Export -->
            <div class="cash-register-nav-right">
                <!-- Show Row Dropdown -->
                <div class="cash-register-nav-dropdown cash-register-show-row-container">
                    <button class="cash-register-nav-dropdown-btn" type="button" id="cash-register-show-row-btn">
                        <span class="cash-register-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="cash-register-nav-dropdown-text">Show Row</span>
                        <span class="cash-register-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Show Row Dropdown Menu -->
                    <div class="cash-register-show-row-dropdown" id="cash-register-show-row-dropdown">
                        <div class="cash-register-show-row-option">
                            <label class="cash-register-show-row-checkbox">
                                <input type="checkbox" class="cash-register-column-toggle" data-column="1" checked>
                                <span>User</span>
                            </label>
                        </div>
                        <div class="cash-register-show-row-option">
                            <label class="cash-register-show-row-checkbox">
                                <input type="checkbox" class="cash-register-column-toggle" data-column="2" checked>
                                <span>Warehouse</span>
                            </label>
                        </div>
                        <div class="cash-register-show-row-option">
                            <label class="cash-register-show-row-checkbox">
                                <input type="checkbox" class="cash-register-column-toggle" data-column="3" checked>
                                <span>Cash in Hand</span>
                            </label>
                        </div>
                        <div class="cash-register-show-row-option">
                            <label class="cash-register-show-row-checkbox">
                                <input type="checkbox" class="cash-register-column-toggle" data-column="4" checked>
                                <span>Opened at</span>
                            </label>
                        </div>
                        <div class="cash-register-show-row-option">
                            <label class="cash-register-show-row-checkbox">
                                <input type="checkbox" class="cash-register-column-toggle" data-column="5" checked>
                                <span>Closed at</span>
                            </label>
                        </div>
                        <div class="cash-register-show-row-option">
                            <label class="cash-register-show-row-checkbox">
                                <input type="checkbox" class="cash-register-column-toggle" data-column="6" checked>
                                <span>Status</span>
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Export Dropdown -->
                <div class="cash-register-nav-dropdown cash-register-export-container">
                    <button class="cash-register-nav-dropdown-btn" type="button" id="cash-register-export-btn">
                        <span class="cash-register-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="cash-register-nav-dropdown-text">Export/Print List</span>
                        <span class="cash-register-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Export Dropdown Menu -->
                    <div class="cash-register-export-dropdown" id="cash-register-export-dropdown">
                        <div class="cash-register-export-option" data-action="pdf">
                            <span class="cash-register-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="cash-register-export-text">Export as .PDF</span>
                        </div>
                        <div class="cash-register-export-option" data-action="excel">
                            <span class="cash-register-export-icon">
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
                            <span class="cash-register-export-text">Export as .XLSX</span>
                        </div>
                        <div class="cash-register-export-option" data-action="csv">
                            <span class="cash-register-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                    <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                </svg>
                            </span>
                            <span class="cash-register-export-text">Export as .CSV</span>
                        </div>
                        <div class="cash-register-export-option" data-action="print">
                            <span class="cash-register-export-icon">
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
                            <span class="cash-register-export-text">Print Cash Register List</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Cash Register List Content -->
    <div class="cash-register-content-section">
    
    <!-- Mobile Cards View -->
    <div class="cash-register-cards-mobile" id="cash-register-cards-mobile">
        <!-- Cards will be populated dynamically from DataTable -->
    </div>
    
    <div class="table-responsive">
        <table id="cash-register-table" class="table cash-register-list modern-table" style="width: 100%">
            <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>{{__('db.User')}}</th>
                    <th>{{__('db.Warehouse')}}</th>
                    <th>{{__('db.Cash in Hand')}}</th>
                    <th>{{__('db.Opened at')}}</th>
                    <th>{{__('db.Closed at')}}</th>
                    <th>{{__('db.Status')}}</th>
                    <th class="not-exported">{{__('db.action')}}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lims_cash_register_all as $key=>$cash_register)
                <tr data-id="{{$cash_register->id}}">
                    <td>{{$key}}</td>
                    <td>{{ $cash_register->user->name }}</td>
                    <td>{{ $cash_register->warehouse->name }}</td>
                    <td>{{ $cash_register->cash_in_hand }}</td>
                    <td>{{ date($general_setting->date_format . " h:i:s", strtotime($cash_register->created_at)) }}</td>
                    @if($cash_register->status)
                        <td>N/A</td>
                        <td><div class="badge badge-success">{{__('db.Active')}}</div></td>
                    @else
                        <td>{{ date($general_setting->date_format . " h:i:s", strtotime($cash_register->updated_at)) }}</td>
                        <td><div class="badge badge-danger">{{__('db.Closed')}}</div></td>
                    @endif
                    <td>
                        <div class="btn-group">
                            <button type="button" data-id="{{$cash_register->id}}" class="register-details-btn btn btn-sm btn-info" data-toggle="modal" data-target="#register-details-modal" title="{{__('db.View')}}"><i class="dripicons-preview"></i></button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    </div>
    <!-- cash register details modal -->
    <div id="register-details-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left cash-register-modal">
        <div role="document" class="modal-dialog cash-register-modal-dialog">
          <div class="modal-content cash-register-modal-content">
            <div class="cash-register-modal-header">
              <h5 id="exampleModalLabel" class="cash-register-modal-title">{{__('db.Cash Register Details')}}</h5>
              <button type="button" data-dismiss="modal" aria-label="Close" class="cash-register-modal-close">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M18 6L6 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                      <path d="M6 6L18 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
              </button>
            </div>
            <div class="cash-register-modal-body">
              <p class="cash-register-modal-description">{{__('db.Please review the transaction and payments')}}</p>
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-hover cash-register-details-table">
                            <tbody>
                                <tr>
                                  <td>{{__('db.Cash in Hand')}}:</td>
                                  <td id="cash_in_hand" class="text-right">100</td>
                                </tr>
                                <tr>
                                  <td>{{__('db.Total Sale Amount')}}:</td>
                                  <td id="total_sale_amount" class="text-right"></td>
                                </tr>
                                <tr>
                                  <td>{{__('db.Total Payment')}}:</td>
                                  <td id="total_payment" class="text-right"></td>
                                </tr>
                                <tr>
                                  <td>{{__('db.Cash Payment')}}:</td>
                                  <td id="cash_payment" class="text-right"></td>
                                </tr>
                                <tr>
                                  <td>{{__('db.Credit Card Payment')}}:</td>
                                  <td id="credit_card_payment" class="text-right"></td>
                                </tr>
                                <tr>
                                  <td>{{__('db.Cheque Payment')}}:</td>
                                  <td id="cheque_payment" class="text-right"></td>
                                </tr>
                                <tr>
                                  <td>{{__('db.Gift Card Payment')}}:</td>
                                  <td id="gift_card_payment" class="text-right"></td>
                                </tr>
                                <tr>
                                  <td>{{__('db.Paypal Payment')}}:</td>
                                  <td id="paypal_payment" class="text-right"></td>
                                </tr>
                                <tr>
                                  <td>{{__('db.Total Sale Return')}}:</td>
                                  <td id="total_sale_return" class="text-right"></td>
                                </tr>
                                <tr>
                                  <td>{{__('db.Total Expense')}}:</td>
                                  <td id="total_expense" class="text-right"></td>
                                </tr>
                                <tr>
                                  <td><strong>{{__('db.Total Cash')}}:</strong></td>
                                  <td id="total_cash" class="text-right"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6" id="closing-section">
                        <form action="{{route('cashRegister.close')}}" method="POST">
                            @csrf
                            <input type="hidden" name="cash_register_id">
                            <button type="submit" class="btn btn-primary cash-register-close-btn" onclick="return confirmClose()">{{__('db.Close Register')}}</button>
                        </form>
                    </div>
                </div>
            </div>
          </div>
        </div>
    </div>
</section>


@endsection

@push('scripts')
<script type="text/javascript">

    function confirmClose() {
      if (confirm("Are you sure want to close?")) {
          return true;
      }
      return false;
    }

  $(".register-details-btn").on("click", function (e) {
      id = $(this).data('id');
      $.ajax({
          url: 'cash-register/getDetails/'+id,
          type: "GET",
          success:function(data) {
              if(data['status'])
                $("#register-details-modal #closing-section").removeClass('d-none');
              else
                $("#register-details-modal #closing-section").addClass('d-none');

              $('#register-details-modal #cash_in_hand').text(data['cash_in_hand']);
              $('#register-details-modal #total_sale_amount').text(data['total_sale_amount']);
              $('#register-details-modal #total_payment').text(data['total_payment']);
              $('#register-details-modal #cash_payment').text(data['cash_payment']);
              $('#register-details-modal #credit_card_payment').text(data['credit_card_payment']);
              $('#register-details-modal #cheque_payment').text(data['cheque_payment']);
              $('#register-details-modal #gift_card_payment').text(data['gift_card_payment']);
              $('#register-details-modal #paypal_payment').text(data['paypal_payment']);
              $('#register-details-modal #total_sale_return').text(data['total_sale_return']);
              $('#register-details-modal #total_expense').text(data['total_expense']);
              $('#register-details-modal #total_cash').text(data['total_cash']);
              $('#register-details-modal input[name=cash_register_id]').val(id);
          }
      });
  });

    // Initialize DataTable
    var cashRegisterTable = $('#cash-register-table').DataTable( {
        "order": [],
        'language': {
            'lengthMenu': '_MENU_ {{__("db.records per page")}}',
             "info":      '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>',
            "search":  '{{__("db.Search")}}',
            'paginate': {
                    'previous': '<i class="dripicons-chevron-left"></i>',
                    'next': '<i class="dripicons-chevron-right"></i>'
            }
        },
        'columnDefs': [
            {
                "orderable": false,
                'targets': [0, 7]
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
        dom: '<"row"lfB>rtip',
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
                extend: 'colvis',
                text: '<i title="column visibility" class="fa fa-eye"></i>',
                columns: ':gt(0)'
            },
        ],
    } );

    // Hide default DataTables search and buttons
    $('.dataTables_filter').hide();
    $('.dataTables_length').hide();
    $('.dt-buttons').hide();

    // Custom Search Functionality
    $('#cash-register-search-input').on('keyup', function() {
        cashRegisterTable.search(this.value).draw();
    });

    // Show Row Dropdown Toggle
    $('#cash-register-show-row-btn').on('click', function(e) {
        e.stopPropagation();
        var dropdown = $('#cash-register-show-row-dropdown');
        var exportDropdown = $('#cash-register-export-dropdown');
        
        exportDropdown.removeClass('show');
        dropdown.toggleClass('show');
    });

    // Export Dropdown Toggle
    $('#cash-register-export-btn').on('click', function(e) {
        e.stopPropagation();
        var dropdown = $('#cash-register-export-dropdown');
        var showRowDropdown = $('#cash-register-show-row-dropdown');
        
        showRowDropdown.removeClass('show');
        dropdown.toggleClass('show');
    });

    // Close dropdowns when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.cash-register-nav-dropdown').length) {
            $('#cash-register-show-row-dropdown').removeClass('show');
            $('#cash-register-export-dropdown').removeClass('show');
        }
    });

    // Column Visibility Toggle
    $('.cash-register-column-toggle').on('change', function() {
        var column = cashRegisterTable.column($(this).data('column'));
        column.visible(this.checked);
    });

    // Export Actions
    $('.cash-register-export-option').on('click', function() {
        var action = $(this).data('action');
        $('#cash-register-export-dropdown').removeClass('show');
        
        // Trigger DataTables export
        if (action === 'pdf') {
            cashRegisterTable.button(0).trigger();
        } else if (action === 'excel') {
            cashRegisterTable.button(1).trigger();
        } else if (action === 'csv') {
            cashRegisterTable.button(2).trigger();
        } else if (action === 'print') {
            cashRegisterTable.button(3).trigger();
        }
    });

    // Mobile Card Toggle Function
    function toggleCashRegisterCard(headerElement) {
        const card = headerElement.closest('.cash-register-card-mobile');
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
    function populateCashRegisterMobileCards(api) {
        var container = $('#cash-register-cards-mobile');
        container.empty();
        
        api.rows({ page: 'current' }).every(function() {
            var data = this.data();
            var node = this.node();
            var rowData = cashRegisterTable.row(node).data();
            
            // Extract data from row
            var userId = $(node).data('id') || '';
            var user = rowData[1] || 'N/A';
            var warehouse = rowData[2] || 'N/A';
            var cashInHand = rowData[3] || '0';
            var openedAt = rowData[4] || 'N/A';
            var closedAt = rowData[5] || 'N/A';
            var status = rowData[6] || '';
            var statusText = $(status).text() || 'N/A';
            var statusClass = $(status).find('.badge').attr('class') || '';
            
            var card = `
                <div class="cash-register-card-mobile">
                    <div class="cash-register-card-header" onclick="toggleCashRegisterCard(this)">
                        <div class="cash-register-card-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M16.6667 5.83333H3.33333C2.8731 5.83333 2.5 6.20643 2.5 6.66667V15.8333C2.5 16.2936 2.8731 16.6667 3.33333 16.6667H16.6667C17.1269 16.6667 17.5 16.2936 17.5 15.8333V6.66667C17.5 6.20643 17.1269 5.83333 16.6667 5.83333Z" stroke="#2D71F8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.66667 5.83333V4.16667C6.66667 3.70643 7.03976 3.33333 7.5 3.33333H12.5C12.9602 3.33333 13.3333 3.70643 13.3333 4.16667V5.83333" stroke="#2D71F8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="cash-register-card-title">
                            <span class="cash-register-card-user">${user}</span>
                            <span class="cash-register-card-warehouse">${warehouse}</span>
                        </div>
                        <div class="cash-register-card-expand-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="#6B7280" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                    <div class="cash-register-card-body">
                        <div class="cash-register-card-details">
                            <div class="cash-register-card-detail-row">
                                <span class="cash-register-card-label">Cash in Hand</span>
                                <span class="cash-register-card-value">${cashInHand}</span>
                            </div>
                            <div class="cash-register-card-detail-row">
                                <span class="cash-register-card-label">Opened at</span>
                                <span class="cash-register-card-value">${openedAt}</span>
                            </div>
                            <div class="cash-register-card-detail-row">
                                <span class="cash-register-card-label">Closed at</span>
                                <span class="cash-register-card-value">${closedAt}</span>
                            </div>
                            <div class="cash-register-card-detail-row">
                                <span class="cash-register-card-label">Status</span>
                                <span class="cash-register-card-value">${statusText}</span>
                            </div>
                        </div>
                        <div class="cash-register-card-actions">
                            <button type="button" class="cash-register-card-action-btn cash-register-card-action-view" data-id="${userId}" data-toggle="modal" data-target="#register-details-modal">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8 2.66667C4.66667 2.66667 2 5.33333 2 8.66667C2 12 4.66667 14.6667 8 14.6667C11.3333 14.6667 14 12 14 8.66667C14 5.33333 11.3333 2.66667 8 2.66667ZM8 13.3333C5.6 13.3333 3.66667 11.4 3.66667 9C3.66667 6.6 5.6 4.66667 8 4.66667C10.4 4.66667 12.3333 6.6 12.3333 9C12.3333 11.4 10.4 13.3333 8 13.3333Z" fill="white"/>
                                    <path d="M8 6.66667C7.26362 6.66667 6.66667 7.26362 6.66667 8C6.66667 8.73638 7.26362 9.33333 8 9.33333C8.73638 9.33333 9.33333 8.73638 9.33333 8C9.33333 7.26362 8.73638 6.66667 8 6.66667Z" fill="white"/>
                                </svg>
                                View Details
                            </button>
                        </div>
                    </div>
                </div>
            `;
            
            container.append(card);
        });
    }

    // Handle mobile card view button clicks
    $(document).on('click', '.cash-register-card-action-view', function(e) {
        e.stopPropagation();
        var id = $(this).data('id');
        // Trigger the same AJAX call as the desktop view button
        $.ajax({
            url: 'cash-register/getDetails/'+id,
            type: "GET",
            success:function(data) {
                if(data['status'])
                    $("#register-details-modal #closing-section").removeClass('d-none');
                else
                    $("#register-details-modal #closing-section").addClass('d-none');

                $('#register-details-modal #cash_in_hand').text(data['cash_in_hand']);
                $('#register-details-modal #total_sale_amount').text(data['total_sale_amount']);
                $('#register-details-modal #total_payment').text(data['total_payment']);
                $('#register-details-modal #cash_payment').text(data['cash_payment']);
                $('#register-details-modal #credit_card_payment').text(data['credit_card_payment']);
                $('#register-details-modal #cheque_payment').text(data['cheque_payment']);
                $('#register-details-modal #gift_card_payment').text(data['gift_card_payment']);
                $('#register-details-modal #paypal_payment').text(data['paypal_payment']);
                $('#register-details-modal #total_sale_return').text(data['total_sale_return']);
                $('#register-details-modal #total_expense').text(data['total_expense']);
                $('#register-details-modal #total_cash').text(data['total_cash']);
                $('#register-details-modal input[name=cash_register_id]').val(id);
                
                // Show modal
                $('#register-details-modal').modal('show');
            }
        });
    });

    // Show/hide table and cards based on screen size
    function handleResponsiveView() {
        if ($(window).width() <= 767) {
            $('.cash-register-list.modern-table').closest('.table-responsive').hide();
            $('#cash-register-cards-mobile').show();
            populateCashRegisterMobileCards(cashRegisterTable);
        } else {
            $('.cash-register-list.modern-table').closest('.table-responsive').show();
            $('#cash-register-cards-mobile').hide();
        }
    }

    // Initial responsive view
    handleResponsiveView();
    $(window).on('resize', handleResponsiveView);

    // Repopulate cards when table is redrawn
    cashRegisterTable.on('draw', function() {
        if ($(window).width() <= 767) {
            populateCashRegisterMobileCards(cashRegisterTable);
        }
    });
</script>
@endpush

@push('css')
<style>
    /* Cash Register Page Header Container */
    .cash-register-page-header {
        display: flex;
        padding: 20px;
        align-items: center;
        gap: 20px;
        align-self: stretch;
        margin-bottom: 20px;
    }

    /* Cash Register Page Title */
    .cash-register-page-title {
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

    /* Cash Register Navigation Container */
    .cash-register-nav-container {
        display: flex;
        padding: 0 20px 16px 20px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
    }

    /* Cash Register Navigation Left Side (Search) */
    .cash-register-nav-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Cash Register Navigation Right Side (Show Row + Export) */
    .cash-register-nav-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Cash Register Navigation Search */
    .cash-register-nav-search {
        position: relative;
        display: flex;
        align-items: center;
        width: 320px;
        height: 40px;
        padding: 0 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 10px;
        background: var(--bg-white-0, #FFF);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
    }

    .cash-register-nav-search-icon {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        margin-right: 8px;
    }

    .cash-register-nav-search-input {
        flex: 1;
        border: none;
        outline: none;
        background: transparent;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.14px;
    }

    .cash-register-nav-search-input::placeholder {
        color: var(--Greyscale-400, #9CA3AF);
    }

    /* Cash Register Navigation Dropdown Container */
    .cash-register-nav-dropdown {
        position: relative;
    }

    /* Cash Register Navigation Dropdown Button */
    .cash-register-nav-dropdown-btn {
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

    .cash-register-nav-dropdown-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
        border-color: var(--Greyscale-200, #D1D5DB);
    }

    .cash-register-nav-dropdown-btn:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Dropdown Icon */
    .cash-register-nav-dropdown-icon {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .cash-register-nav-dropdown-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Dropdown Text */
    .cash-register-nav-dropdown-text {
        white-space: nowrap;
    }

    /* Dropdown Arrow */
    .cash-register-nav-dropdown-arrow {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .cash-register-nav-dropdown-arrow svg {
        width: 20px;
        height: 20px;
    }

    /* Show Row Dropdown */
    .cash-register-show-row-dropdown {
        display: none;
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        min-width: 200px;
        background: var(--bg-white-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        z-index: 1000;
        padding: 8px;
    }

    .cash-register-show-row-dropdown.show {
        display: block;
    }

    .cash-register-show-row-option {
        padding: 8px 12px;
        border-radius: 8px;
        transition: background 0.2s ease;
    }

    .cash-register-show-row-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .cash-register-show-row-checkbox {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 400;
        color: var(--Greyscale-900, #030712);
        margin: 0;
    }

    .cash-register-show-row-checkbox input[type="checkbox"] {
        width: 16px;
        height: 16px;
        cursor: pointer;
    }

    /* Export Dropdown */
    .cash-register-export-dropdown {
        display: none;
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        min-width: 200px;
        background: var(--bg-white-0, #FFF);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        z-index: 1000;
        padding: 8px;
    }

    .cash-register-export-dropdown.show {
        display: block;
    }

    .cash-register-export-option {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.2s ease;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 400;
        color: var(--Greyscale-900, #030712);
    }

    .cash-register-export-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .cash-register-export-option svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .cash-register-export-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .cash-register-export-icon svg {
        width: 16px;
        height: 16px;
    }

    .cash-register-export-text {
        flex: 1;
    }

    /* Cash Register Content Section */
    .cash-register-content-section {
        background: white;
        padding: 0 20px 20px 20px;
    }

    /* Modern Table Styles */
    .cash-register-list.modern-table {
        border-collapse: separate;
        border-spacing: 0;
    }

    .cash-register-list.modern-table thead th {
        background: var(--Greyscale-50, #F3F4F6);
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 16px;
        border-bottom: 1px solid var(--Greyscale-200, #D1D5DB);
        border-top: none;
    }

    .cash-register-list.modern-table tbody td {
        padding: 16px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        color: var(--Greyscale-900, #030712);
    }

    .cash-register-list.modern-table tbody tr:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Modal Styles */
    .cash-register-modal-header {
        display: flex;
        padding: 20px 24px;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--bg-white-0, #FFF);
    }

    .cash-register-modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 20px;
        font-weight: 600;
        line-height: 1.4;
        margin: 0;
    }

    .cash-register-modal-close {
        display: flex;
        width: 32px;
        height: 32px;
        align-items: center;
        justify-content: center;
        border: none;
        background: transparent;
        cursor: pointer;
        border-radius: 8px;
        transition: background 0.2s ease;
        padding: 0;
    }

    .cash-register-modal-close:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .cash-register-modal-close svg {
        width: 20px;
        height: 20px;
    }

    .cash-register-modal-body {
        padding: 24px;
    }

    .cash-register-modal-description {
        color: var(--Greyscale-600, #4B5563);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .cash-register-details-table {
        width: 100%;
    }

    .cash-register-details-table td {
        padding: 12px 0;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
    }

    .cash-register-details-table td:first-child {
        color: var(--Greyscale-600, #4B5563);
        font-weight: 400;
    }

    .cash-register-details-table td:last-child {
        color: var(--Greyscale-900, #030712);
        font-weight: 500;
        text-align: right;
    }

    .cash-register-close-btn {
        margin-top: 20px;
    }

    /* Mobile Cards Styles */
    .cash-register-cards-mobile {
        display: none;
        width: 100%;
        padding: 0;
        margin-top: 16px;
    }

    .cash-register-card-mobile {
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        border-left: none;
        border-right: none;
        border-radius: 0;
        margin-bottom: 0px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .cash-register-card-mobile:first-child {
        border-top: 1px solid #e5e7eb;
    }

    .cash-register-card-header {
        display: flex;
        align-items: center;
        padding: 16px;
        cursor: pointer;
        background: #fff;
        transition: background 0.2s ease;
        gap: 12px;
    }

    .cash-register-card-header:hover {
        background: #f9fafb;
    }

    .cash-register-card-header.expanded {
        background: #f3f4f6;
        border-bottom: 1px solid #e5e7eb;
    }

    .cash-register-card-icon {
        display: flex;
        width: 40px;
        height: 40px;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
        background: #EFF6FF;
        flex-shrink: 0;
    }

    .cash-register-card-icon svg {
        width: 20px;
        height: 20px;
    }

    .cash-register-card-title {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }

    .cash-register-card-user {
        color: #030712;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.4;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cash-register-card-warehouse {
        color: #6B7280;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 400;
        line-height: 1.4;
    }

    .cash-register-card-expand-icon {
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .cash-register-card-header.expanded .cash-register-card-expand-icon {
        transform: rotate(180deg);
    }

    .cash-register-card-body {
        display: none;
        padding: 16px;
        background: #fafafa;
        border-top: none;
    }

    .cash-register-card-mobile.expanded .cash-register-card-body {
        display: block;
    }

    .cash-register-card-details {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 16px;
    }

    .cash-register-card-detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .cash-register-card-label {
        color: #6B7280;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 400;
    }

    .cash-register-card-value {
        color: #030712;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: 500;
        text-align: right;
    }

    .cash-register-card-actions {
        display: flex;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px solid #e5e7eb;
    }

    .cash-register-card-action-btn {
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

    .cash-register-card-action-btn:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }

    .cash-register-card-action-view {
        background: #2D71F8;
        border-color: #2D71F8;
        color: #fff;
    }

    .cash-register-card-action-view:hover {
        background: #1e5fd8;
        border-color: #1e5fd8;
        color: #fff;
    }

    /* Mobile Responsive */
    @media (max-width: 767px) {
        .cash-register-page-header {
            padding: 16px;
            margin-bottom: 16px;
        }

        .cash-register-page-title {
            font-size: 24px;
        }

        .cash-register-nav-container {
            flex-direction: column;
            gap: 12px;
            padding: 0 16px 16px 16px;
            align-items: stretch;
        }

        .cash-register-nav-left {
            width: 100%;
        }

        .cash-register-nav-search {
            width: 100%;
        }

        .cash-register-nav-right {
            width: 100%;
            flex-direction: column;
            gap: 8px;
        }

        .cash-register-nav-dropdown {
            width: 100%;
        }

        .cash-register-nav-dropdown-btn {
            width: 100%;
        }

        .cash-register-show-row-dropdown,
        .cash-register-export-dropdown {
            right: auto;
            left: 0;
            width: 100%;
        }

        .cash-register-content-section {
            padding: 0 16px 16px 16px;
        }

        /* Hide desktop table on mobile */
        .cash-register-list.modern-table {
            display: none;
        }

        /* Show mobile cards on mobile */
        .cash-register-cards-mobile {
            display: block;
        }

        /* Mobile Modal Drawer */
        .cash-register-modal {
            padding: 0 !important;
        }

        .cash-register-modal-dialog {
            margin: 0;
            max-width: 100%;
            height: 100%;
        }

        .cash-register-modal-content {
            height: 100%;
            border-radius: 0;
            border: none;
            display: flex;
            flex-direction: column;
        }

        .cash-register-modal-header {
            padding: 16px;
            border-bottom: 1px solid #e5e7eb;
            flex-shrink: 0;
        }

        .cash-register-modal-body {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
        }

        .cash-register-modal-title {
            font-size: 18px;
        }
    }
</style>
@endpush
