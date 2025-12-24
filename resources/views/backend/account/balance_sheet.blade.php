@extends('backend.layout.main') @section('content')

<style>
/* ==================== BALANCE SHEET MOBILE CARDS STYLES ==================== */

/* Page Header */
.balance-sheet-page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 0;
    margin-bottom: 16px;
}

.balance-sheet-page-title {
    font-size: 24px;
    font-weight: 600;
    color: #030712;
    margin: 0;
}

/* Mobile Cards */
.balance-sheet-cards-mobile {
    display: none;
    width: 100%;
    padding: 0;
    margin-top: 16px;
}

.balance-sheet-card-mobile {
    background: #fff;
    border-bottom: 1px solid #e5e7eb;
    border-left: none;
    border-right: none;
    border-radius: 0;
    margin-bottom: 0px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.balance-sheet-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    cursor: pointer;
    background-color: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
}

.balance-sheet-card-header.expanded {
    background-color: #f3f4f6;
}

.balance-sheet-card-title {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.balance-sheet-card-name {
    font-weight: 600;
    color: #030712;
    font-size: 14px;
}

.balance-sheet-card-account-no {
    font-size: 12px;
    color: #6a7282;
}

.balance-sheet-card-toggle-icon {
    transition: transform 0.3s ease;
}

.balance-sheet-card-mobile.expanded .balance-sheet-card-toggle-icon {
    transform: rotate(180deg);
}

.balance-sheet-card-body {
    display: none;
    padding: 12px 16px;
    border-top: 1px solid #f3f4f6;
    background-color: #fff;
}

.balance-sheet-card-mobile.expanded .balance-sheet-card-body {
    display: block;
}

.balance-sheet-card-detail-row {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
    border-bottom: 1px dashed #e5e7eb;
}

.balance-sheet-card-detail-row:last-of-type {
    border-bottom: none;
}

.balance-sheet-card-detail-label {
    font-weight: 500;
    color: #4b5563;
    font-size: 13px;
}

.balance-sheet-card-detail-value {
    color: #030712;
    font-size: 13px;
    text-align: right;
    font-weight: 500;
}

.balance-sheet-credit {
    color: #059669;
}

.balance-sheet-debit {
    color: #dc2626;
}

.balance-sheet-balance {
    color: #030712;
    font-weight: 600;
}

.balance-sheet-balance.positive {
    color: #059669;
}

.balance-sheet-balance.negative {
    color: #dc2626;
}

/* Total Summary for Mobile */
.balance-sheet-total-mobile {
    background: #f0f9ff;
    border: 1px solid #bae6fd;
    border-radius: 8px;
    padding: 12px 16px;
    margin: 16px;
    display: none;
}

.balance-sheet-total-row {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
}

.balance-sheet-total-label {
    font-weight: 600;
    color: #0369a1;
    font-size: 14px;
}

.balance-sheet-total-value {
    font-weight: 600;
    color: #0369a1;
    font-size: 14px;
}

/* Responsive adjustments */
@media (max-width: 767px) {
    .balance-sheet-cards-mobile {
        display: block;
    }
    .balance-sheet-total-mobile {
        display: block;
    }
    .table-responsive {
        display: none;
    }
    
    .balance-sheet-page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
        padding-left: 16px;
        padding-right: 16px;
    }
}
</style>

<section class="forms">
    <div class="container-fluid">
        <div class="balance-sheet-page-header">
            <h1 class="balance-sheet-page-title">{{__('db.Balance Sheet')}}</h1>
        </div>
        
        <!-- Mobile Cards View -->
        <div class="balance-sheet-cards-mobile">
            @php
                $totalCredit = 0;
                $totalDebit = 0;
                $totalBalance = 0;
            @endphp
            @foreach($lims_account_list as $key=>$account)
            @php
                $creditAmount = $credit[$key];
                $debitAmount = $debit[$key] * -1;
                $balanceAmount = $credit[$key] - $debit[$key];
                $totalCredit += $creditAmount;
                $totalDebit += $debitAmount;
                $totalBalance += $balanceAmount;
            @endphp
            <div class="balance-sheet-card-mobile" data-account-id="{{$account->id}}">
                <div class="balance-sheet-card-header" onclick="toggleBalanceSheetCard(this)">
                    <div class="balance-sheet-card-title">
                        <span class="balance-sheet-card-name">{{$account->name}}</span>
                        <span class="balance-sheet-card-account-no">{{$account->account_no}}</span>
                    </div>
                    <div class="balance-sheet-card-toggle-icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 9L10 13L14 9" stroke="#4B5563" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
                <div class="balance-sheet-card-body">
                    <div class="balance-sheet-card-detail-row">
                        <span class="balance-sheet-card-detail-label">Credit:</span>
                        <span class="balance-sheet-card-detail-value balance-sheet-credit">{{number_format((float)$creditAmount, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <div class="balance-sheet-card-detail-row">
                        <span class="balance-sheet-card-detail-label">Debit:</span>
                        <span class="balance-sheet-card-detail-value balance-sheet-debit">{{number_format((float)$debitAmount, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <div class="balance-sheet-card-detail-row">
                        <span class="balance-sheet-card-detail-label">Balance:</span>
                        <span class="balance-sheet-card-detail-value balance-sheet-balance {{ $balanceAmount >= 0 ? 'positive' : 'negative' }}">{{number_format((float)$balanceAmount, $general_setting->decimal, '.', '')}}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Mobile Total Summary -->
        <div class="balance-sheet-total-mobile">
            <div class="balance-sheet-total-row">
                <span class="balance-sheet-total-label">Total Credit:</span>
                <span class="balance-sheet-total-value balance-sheet-credit">{{number_format((float)array_sum($credit), $general_setting->decimal, '.', '')}}</span>
            </div>
            <div class="balance-sheet-total-row">
                <span class="balance-sheet-total-label">Total Debit:</span>
                <span class="balance-sheet-total-value balance-sheet-debit">{{number_format((float)(array_sum($debit) * -1), $general_setting->decimal, '.', '')}}</span>
            </div>
            <div class="balance-sheet-total-row">
                <span class="balance-sheet-total-label">Total Balance:</span>
                <span class="balance-sheet-total-value balance-sheet-balance {{ (array_sum($credit) - array_sum($debit)) >= 0 ? 'positive' : 'negative' }}">{{number_format((float)(array_sum($credit) - array_sum($debit)), $general_setting->decimal, '.', '')}}</span>
            </div>
        </div>
    </div>
    
    <div class="table-responsive mb-4">
        <table id="account-table" class="table table-hover">
            <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>{{__('db.name')}}</th>
                    <th>{{__('db.Account No')}}</th>
                    <th>{{__('db.Credit')}}</th>
                    <th>{{__('db.Debit')}}</th>
                    <th>{{__('db.Balance')}}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lims_account_list as $key=>$account)
                <tr>
                    <td>{{$key}}</td>
                    <td>{{$account->name}}</td>
                    <td>{{$account->account_no}}</td>
                    <td>{{number_format((float)$credit[$key], $general_setting->decimal, '.', '')}}</td>
                    <td>{{number_format((float)($debit[$key] * -1), $general_setting->decimal, '.', '')}}</td>
                    <td>{{number_format((float)($credit[$key] - $debit[$key]), $general_setting->decimal, '.', '')}}</td>
                </tr>
                @endforeach
            </tbody>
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
</section>


@endsection
@push('scripts')
<script type="text/javascript">
    // Mobile Card Toggle Function
    function toggleBalanceSheetCard(headerElement) {
        const card = headerElement.closest('.balance-sheet-card-mobile');
        card.classList.toggle('expanded');
    }

    $("ul#account").siblings('a').attr('aria-expanded','true');
    $("ul#account").addClass("show");
    $("ul#account #balance-sheet-menu").addClass("active");
    var table = $('#account-table').DataTable( {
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
                'targets': 0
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
                action: function(e, dt, button, config) {
                    datatable_sum(dt, true);
                    $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);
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
                    $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);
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
                extend: 'colvis',
                text: '<i title="column visibility" class="fa fa-eye"></i>',
                columns: ':gt(0)'
            },
        ],
        drawCallback: function () {
            var api = this.api();
            datatable_sum(api, false);
        }
    } );

    function datatable_sum(dt_selector, is_calling_first) {
        if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
            var rows = dt_selector.rows( '.selected' ).indexes();

            $( dt_selector.column( 3 ).footer() ).html(dt_selector.cells( rows, 3, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 4 ).footer() ).html(dt_selector.cells( rows, 4, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 5 ).footer() ).html(dt_selector.cells( rows, 5, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
        else {
            $( dt_selector.column( 3 ).footer() ).html(dt_selector.cells( rows, 3, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 4 ).footer() ).html(dt_selector.cells( rows, 4, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 5 ).footer() ).html(dt_selector.cells( rows, 5, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

</script>
@endpush
