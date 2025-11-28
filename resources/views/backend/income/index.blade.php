@extends('backend.layout.main') @section('content')

<x-success-message key="message" />
<x-error-message key="not_permitted" />

<section>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header mt-2">
                <h3 class="text-center">{{__('db.Income List')}}</h3>
            </div>
            {!! Form::open(['route' => 'incomes.index', 'method' => 'get']) !!}
            <div class="row mb-3">
                <div class="col-md-4 offset-md-2 mt-3">
                    <div class="form-group row">
                        <label class="d-tc mt-2"><strong>{{__('db.Choose Your Date')}}</strong> &nbsp;</label>
                        <div class="d-tc">
                            <div class="input-group">
                                <input type="text" class="daterangepicker-field form-control" value="{{$starting_date}} To {{$ending_date}}" required />
                                <input type="hidden" name="starting_date" value="{{$starting_date}}" />
                                <input type="hidden" name="ending_date" value="{{$ending_date}}" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mt-3 @if(\Auth::user()->role_id > 2){{'d-none'}}@endif">
                    <div class="form-group row">
                        <label class="d-tc mt-2"><strong>{{__('db.Choose Warehouse')}}</strong> &nbsp;</label>
                        <div class="d-tc">
                            <select id="warehouse_id" name="warehouse_id" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" >
                                <option value="0">{{__('db.All Warehouse')}}</option>
                                @foreach($lims_warehouse_list as $warehouse)
                                    @if($warehouse->id == $warehouse_id)
                                        <option selected value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                    @else
                                        <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 mt-3">
                    <div class="form-group">
                        <button class="btn btn-primary" type="submit">{{__('db.submit')}}</button>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
        @if(in_array("incomes-add", $all_permission))
            <button class="btn btn-info" data-toggle="modal" data-target="#income-modal"><i class="dripicons-plus"></i> {{__('db.Add Income')}}</button>
        @endif
    </div>
    <div class="table-responsive">
        <table id="income-table" class="table income-list modern-table" style="width: 100%">
            <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>{{__('db.date')}}</th>
                    <th>{{__('db.reference')}} No</th>
                    <th>{{__('db.Warehouse')}}</th>
                    <th>{{__('db.category')}}</th>
                    <th>{{__('db.Amount')}}</th>
                    <th>{{__('db.Note')}}</th>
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
</section>

<div id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Update Income')}}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
              <p class="italic"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
                {!! Form::open(['route' => ['incomes.update', 1], 'method' => 'put']) !!}
                <?php
                    $lims_income_category_list = DB::table('income_categories')->where('is_active', true)->get();
                    if(Auth::user()->role_id > 2)
                        $lims_warehouse_list = DB::table('warehouses')->where([
                            ['is_active', true],
                            ['id', Auth::user()->warehouse_id]
                        ])->get();
                    else
                        $lims_warehouse_list = DB::table('warehouses')->where('is_active', true)->get();
                ?>
                  <div class="form-group">
                      <input type="hidden" name="income_id">
                      <label>{{__('db.reference')}}</label>
                      <p id="reference">{{'er-' . date("Ymd") . '-'. date("his")}}</p>
                  </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>{{__('db.date')}}</label>
                            <input type="text" name="created_at" class="form-control date" placeholder="{{__('db.Choose date')}}"/>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>{{__('db.Income Category')}} *</label>
                            <select name="income_category_id" class="selectpicker form-control" required data-live-search="true" data-live-search-style="begins" title="Select Income Category...">
                                @foreach($lims_income_category_list as $income_category)
                                <option value="{{$income_category->id}}">{{$income_category->name . ' (' . $income_category->code. ')'}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>{{__('db.Warehouse')}} *</label>
                            <select name="warehouse_id" class="selectpicker form-control" required data-live-search="true" data-live-search-style="begins" title="Select Warehouse...">
                                @foreach($lims_warehouse_list as $warehouse)
                                <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>{{__('db.Amount')}} *</label>
                            <input type="number" name="amount" step="any" required class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label> {{__('db.Account')}}</label>
                            <select class="form-control selectpicker" name="account_id">
                            @foreach($lims_account_list as $account)
                                @if($account->is_default)
                                <option selected value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                                @else
                                <option value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                                @endif
                            @endforeach
                            </select>
                        </div>
                    </div>
                  <div class="form-group">
                      <label>{{__('db.Note')}}</label>
                      <textarea name="note" rows="3" class="form-control"></textarea>
                  </div>
                  <div class="form-group">
                      <button type="submit" class="btn btn-primary">{{__('db.submit')}}</button>
                  </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>


@endsection

@push('scripts')
<script type="text/javascript">

    $("ul#income").siblings('a').attr('aria-expanded','true');
    $("ul#income").addClass("show");
    $("ul#income #exp-list-menu").addClass("active");

    var income_id = [];
    var user_verified = <?php echo json_encode(env('USER_VERIFIED')) ?>;
    var all_permission = <?php echo json_encode($all_permission) ?>;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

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

    $(document).ready(function() {
        // Add blur backdrop class when income modal is shown (after backdrop is created)
        $('#income-modal').on('shown.bs.modal', function() {
            $('.modal-backdrop').addClass('income-modal-backdrop');
        });

        // Remove blur backdrop class when income modal closes
        $('#income-modal').on('hidden.bs.modal', function() {
            $('.modal-backdrop').removeClass('income-modal-backdrop');
        });

        // Real-time validation for income amount input - only allow numbers and decimal
        $(document).on('keydown', '#income-modal .income-amount-input', function(e) {
            var key = e.key;
            var value = $(this).val();
            
            // Allow: backspace, delete, tab, escape, enter, home, end, left, right arrow keys
            if ([8, 9, 27, 13, 46, 35, 36, 37, 38, 39, 40].indexOf(e.keyCode) !== -1) {
                return true;
            }
            
            // Allow: Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
            if ((e.ctrlKey || e.metaKey) && [65, 67, 86, 88].indexOf(e.keyCode) !== -1) {
                return true;
            }
            
            // Allow numbers (0-9) from both main keyboard and numpad
            if ((e.keyCode >= 48 && e.keyCode <= 57) || (e.keyCode >= 96 && e.keyCode <= 105)) {
                return true;
            }
            
            // Allow decimal point (.) but only one
            if ((key === '.' || key === ',') && value.indexOf('.') === -1) {
                // Convert comma to dot for consistency
                if (key === ',') {
                    e.preventDefault();
                    $(this).val(value + '.');
                    return false;
                }
                return true;
            }
            
            // Prevent all other keys
            e.preventDefault();
            return false;
        });

        // Validate on paste - only allow numbers and one decimal point
        $(document).on('paste', '#income-modal .income-amount-input', function(e) {
            e.preventDefault();
            var paste = (e.originalEvent || e).clipboardData.getData('text/plain');
            var currentValue = $(this).val();
            
            // Remove all non-numeric characters except decimal point
            var cleaned = paste.replace(/[^0-9.]/g, '');
            
            // Only allow one decimal point
            var parts = cleaned.split('.');
            if (parts.length > 2) {
                cleaned = parts[0] + '.' + parts.slice(1).join('');
            }
            
            // Combine with current value if needed
            var newValue = currentValue + cleaned;
            
            // Ensure only one decimal point in final value
            var finalParts = newValue.split('.');
            if (finalParts.length > 2) {
                newValue = finalParts[0] + '.' + finalParts.slice(1).join('');
            }
            
            $(this).val(newValue);
            return false;
        });

        // Validate on input to clean any invalid characters that might slip through
        $(document).on('input', '#income-modal .income-amount-input', function() {
            var value = $(this).val();
            // Remove any non-numeric characters except decimal point
            var cleaned = value.replace(/[^0-9.]/g, '');
            
            // Ensure only one decimal point
            var parts = cleaned.split('.');
            if (parts.length > 2) {
                cleaned = parts[0] + '.' + parts.slice(1).join('');
            }
            
            if (value !== cleaned) {
                $(this).val(cleaned);
            }
        });

        $(document).on('click', 'button.open-Editincome_categoryDialog', function() {
            var url = "incomes/";
            var id = $(this).data('id').toString();
            url = url.concat(id).concat("/edit");
            $.get(url, function(data) {
                $('#editModal #reference').text(data['reference_no']);
                $("#editModal input[name='created_at']").val(data['date']);
                $("#editModal select[name='warehouse_id']").val(data['warehouse_id']);
                $("#editModal select[name='income_category_id']").val(data['income_category_id']);
                $("#editModal select[name='account_id']").val(data['account_id']);
                $("#editModal input[name='amount']").val(data['amount']);
                $("#editModal input[name='income_id']").val(data['id']);
                $("#editModal textarea[name='note']").val(data['note']);
                $('.selectpicker').selectpicker('refresh');
            });
        });
    });

    function confirmDelete() {
    if (confirm("Are you sure want to delete?")) {
        return true;
    }
    return false;
    }

    var starting_date = $("input[name=starting_date]").val();
    var ending_date = $("input[name=ending_date]").val();
    var warehouse_id = $("#warehouse_id").val();
    $('#income-table').DataTable( {
        "processing": true,
        "serverSide": true,
        "ajax":{
            url:"incomes/income-data",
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
            $(row).attr('data-income_id', data['id']);
        },
        "columns": [
            {"data": "key"},
            {"data": "date"},
            {"data": "reference_no"},
            {"data": "warehouse"},
            {"data": "incomeCategory"},
            {"data": "amount"},
            {"data": "note"},
            {"data": "options"}
        ],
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
        order:[['1', 'desc']],
        'columnDefs': [
            {
                "orderable": false,
                'targets': [0, 3, 4, 6, 7]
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
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row table-footer"<"col-sm-12 col-md-4"i><"col-sm-12 col-md-4"p><"col-sm-12 col-md-4"l>>B',
        rowId: 'ObjectID',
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
                        income_id.length = 0;
                        $(':checkbox:checked').each(function(i){
                            if(i){
                                income_id[i-1] = $(this).closest('tr').data('income_id');
                            }
                        });
                        if(income_id.length && confirm("Are you sure want to delete?")) {
                            $.ajax({
                                type:'POST',
                                url:'incomes/deletebyselection',
                                data:{
                                    incomeIdArray: income_id
                                },
                                success:function(data){
                                    $(':checkbox:checked').each(function(i) {
                                            if (i) {
                                                 dt.row($(this).closest('tr')).remove().draw(false);
                                            }
                                        });
                                    alert(data);
                                }
                            });
                        }
                        else if(!income_id.length)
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
        }
    } );

    function datatable_sum(dt_selector, is_calling_first) {
        if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
            var rows = dt_selector.rows( '.selected' ).indexes();
            $( dt_selector.column( 5 ).footer() ).html(dt_selector.cells( rows, 5, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
        else {
            $( dt_selector.column( 5 ).footer() ).html(dt_selector.cells( rows, 5, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

    if(all_permission.indexOf("incomes-delete") == -1)
        $('.buttons-delete').addClass('d-none');

</script>
@endpush

@push('css')
<style>
    /* Modern Table Design */
    .modern-table {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid var(--Greyscale-100, #E5E7EB);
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
        border: none;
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

    /* Sort icons */
    .modern-table thead th.sorting:before,
    .modern-table thead th.sorting:after,
    .modern-table thead th.sorting_asc:before,
    .modern-table thead th.sorting_asc:after,
    .modern-table thead th.sorting_desc:before,
    .modern-table thead th.sorting_desc:after {
        opacity: 0.5;
        font-size: 10px;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
    }

    .modern-table thead th.sorting_asc:before,
    .modern-table thead th.sorting_desc:after {
        opacity: 1;
    }

    .modern-table tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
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

    .modern-table tfoot th {
        background: #f8f9fa;
        font-weight: 600;
        padding: 12px 16px;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        border-bottom: none;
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

    /* Pagination styling */
    .dataTables_wrapper .dataTables_paginate {
        margin-top: 20px;
        text-align: center;
        float: none;
        display: inline-block;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 6px 12px;
        margin: 0 2px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 6px;
        background: #fff;
        color: #374151 !important;
        font-size: 14px;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #f8f9fa;
        border-color: var(--Greyscale-100, #E5E7EB);
        color: #030712 !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #2d71f8 !important;
        border-color: #2d71f8 !important;
        color: #fff !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #1e5fd8 !important;
        border-color: #1e5fd8 !important;
        color: #fff !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
        background: #fff;
        border-color: var(--Greyscale-100, #E5E7EB);
    }

    /* Page info styling */
    .dataTables_wrapper .dataTables_info {
        padding-top: 20px;
        font-size: 14px;
        color: #6b7280;
        float: left;
    }

    .page-info {
        font-weight: 500;
        color: #374151;
    }

    /* Length menu styling */
    .dataTables_wrapper .dataTables_length {
        margin-bottom: 20px;
        float: right;
    }

    .dataTables_wrapper .table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 20px;
        padding: 0 16px;
    }

    .dataTables_wrapper .table-footer > div {
        flex: 1;
    }

    .dataTables_wrapper .table-footer > div:first-child {
        text-align: left;
    }

    .dataTables_wrapper .table-footer > div:nth-child(2) {
        text-align: center;
    }

    .dataTables_wrapper .table-footer > div:last-child {
        text-align: right;
    }

    .dataTables_wrapper .table-footer .dataTables_length {
        margin-bottom: 0;
    }

    .dataTables_wrapper .dataTables_length label {
        font-size: 14px;
        color: #374151;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .dataTables_wrapper .dataTables_length select {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 6px;
        padding: 6px 32px 6px 12px;
        font-size: 14px;
        color: #374151;
        background: #fff;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .dataTables_wrapper .dataTables_length select:hover {
        border-color: var(--Greyscale-100, #E5E7EB);
    }

    .dataTables_wrapper .dataTables_length select:focus {
        outline: none;
        border-color: #2d71f8;
        box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Search box styling */
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 20px;
    }

    .dataTables_wrapper .dataTables_filter label {
        font-size: 14px;
        color: #374151;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 14px;
        color: #374151;
        transition: all 0.2s ease;
    }

    .dataTables_wrapper .dataTables_filter input:focus {
        outline: none;
        border-color: #2d71f8;
        box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Action column ellipsis */
    .modern-table .dropdown-toggle {
        background: none;
        border: none;
        color: #6b7280;
        font-size: 18px;
        padding: 4px 8px;
        cursor: pointer;
        transition: color 0.2s ease;
    }

    .modern-table .dropdown-toggle:hover {
        color: #030712;
    }

    /* Buttons toolbar */
    .dataTables_wrapper .dt-buttons {
        margin-bottom: 20px;
    }

    .dataTables_wrapper .dt-buttons .btn {
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 14px;
        color: #374151;
        background: #fff;
        transition: all 0.2s ease;
    }

    .dataTables_wrapper .dt-buttons .btn:hover {
        background: #f8f9fa;
        border-color: var(--Greyscale-100, #E5E7EB);
        color: #030712;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 15px;
        }

        .dataTables_wrapper .dataTables_info {
            text-align: center;
            margin-bottom: 10px;
            float: none;
        }

        .dataTables_wrapper .dataTables_paginate {
            text-align: center;
        }

        .dataTables_wrapper .table-footer {
            flex-direction: column;
            gap: 15px;
        }

        .dataTables_wrapper .table-footer > div {
            text-align: center !important;
        }
    }

    /* Dark mode support */
    .dark-mode .modern-table {
        background: #283046;
        box-shadow: 0 1px 3px rgba(0,0,0,0.2);
    }

    .dark-mode .modern-table thead {
        background: #1f2937;
        border-bottom-color: #3b4253;
    }

    .dark-mode .modern-table thead th {
        color: #d0d2d6;
    }

    .dark-mode .modern-table tbody td {
        color: #b4b7bd;
        border-bottom-color: #3b4253;
    }

    .dark-mode .modern-table tbody tr:hover {
        background: #1f2937;
    }

    .dark-mode .modern-table tfoot th {
        background: #1f2937;
        border-top-color: #3b4253;
    }

    /* Popup Blur - Income Modal Backdrop */
    .modal-backdrop.income-modal-backdrop {
        background: var(--Overlay, rgba(10, 10, 10, 0.40));
        backdrop-filter: blur(8px);
    }

    /* Income Modal Container */
    #income-modal .modal-content {
        display: flex;
        width: 656px;
        flex-direction: column;
        align-items: flex-start;
        flex-shrink: 0;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
    }

    /* Center Income Modal Horizontally and Vertically */
    #income-modal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    #income-modal .modal-dialog {
        max-width: 656px;
        margin: auto;
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }

    #income-modal.show .modal-dialog {
        transform: none;
    }

    /* Income Modal Header */
    #income-modal .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    /* Income Modal Title */
    #income-modal .modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%; /* 21.6px */
        letter-spacing: -0.36px;
        margin: 0;
    }

    /* Income Modal Close Button */
    #income-modal .modal-header .close {
        width: 20px;
        height: 20px;
        aspect-ratio: 1/1;
        padding: 0;
        margin: 0;
        border: none;
        background: transparent;
        opacity: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #income-modal .modal-header .close span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }

    #income-modal .modal-header .close svg {
        width: 20px;
        height: 20px;
    }

    #income-modal .modal-header .close:hover {
        opacity: 0.7;
    }

    /* Income Modal Date Label */
    #income-modal .income-date-label {
        display: flex;
        height: 21px;
        flex-direction: column;
        justify-content: center;
        flex-shrink: 0;
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        margin-bottom: 8px;
    }

    /* Income Modal Date Input Wrapper */
    #income-modal .income-date-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    /* Income Modal Date Input */
    #income-modal .income-date-input {
        display: flex;
        height: 48px;
        padding: 8px 44px 8px 12px;
        align-items: center;
        gap: 12px;
        flex-shrink: 0;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
        width: 100%;
    }

    #income-modal .income-date-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Income Modal Date Calendar Icon */
    #income-modal .income-date-icon {
        position: absolute;
        right: 12px;
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        pointer-events: none;
    }

    #income-modal .income-date-icon svg {
        width: 20px;
        height: 20px;
    }

    /* Income Modal Category Label */
    #income-modal .income-category-label {
        display: flex;
        height: 21px;
        flex-direction: column;
        justify-content: center;
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        margin-bottom: 8px;
    }

    /* Income Modal Category Wrapper */
    #income-modal .income-category-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    /* Income Modal Category Select - Bootstrap Select styling */
    #income-modal .income-category-wrapper .bootstrap-select {
        width: 100% !important;
        border: none !important;
    }

    /* Remove border from form-control class */
    #income-modal .income-category-wrapper .form-control,
    #income-modal .income-category-wrapper .bootstrap-select .form-control {
        border: none !important;
        box-shadow: none !important;
    }

    #income-modal .income-category-wrapper .bootstrap-select > .dropdown-toggle {
        display: flex;
        height: 48px;
        padding: 8px 48px 8px 12px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB) !important;
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        width: 100%;
    }

    #income-modal .income-category-wrapper .bootstrap-select > .dropdown-toggle:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Selected text inside dropdown */
    #income-modal .income-category-wrapper .bootstrap-select .filter-option {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 1;
        flex: 1 0 0;
        overflow: hidden;
        color: var(--Greyscale-400, #6A7282);
        text-overflow: ellipsis;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
        text-align: left;
    }

    /* Hide default Bootstrap Select arrow */
    #income-modal .income-category-wrapper .bootstrap-select .dropdown-toggle::after {
        display: none;
    }

    /* Custom arrow icon */
    #income-modal .income-category-arrow {
        position: absolute;
        right: 12px;
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        pointer-events: none;
        z-index: 1;
    }

    #income-modal .income-category-arrow svg {
        width: 24px;
        height: 24px;
    }

    /* Income Modal Warehouse Label */
    #income-modal .income-warehouse-label {
        display: flex;
        height: 21px;
        flex-direction: column;
        justify-content: center;
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        margin-bottom: 8px;
    }

    /* Income Modal Warehouse Wrapper */
    #income-modal .income-warehouse-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    /* Income Modal Warehouse Select - Bootstrap Select styling */
    #income-modal .income-warehouse-wrapper .bootstrap-select {
        width: 100% !important;
        border: none !important;
    }

    #income-modal .income-warehouse-wrapper .form-control,
    #income-modal .income-warehouse-wrapper .bootstrap-select .form-control {
        border: none !important;
        box-shadow: none !important;
    }

    #income-modal .income-warehouse-wrapper .bootstrap-select > .dropdown-toggle {
        display: flex;
        height: 48px;
        padding: 8px 48px 8px 12px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB) !important;
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        width: 100%;
    }

    #income-modal .income-warehouse-wrapper .bootstrap-select > .dropdown-toggle:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    #income-modal .income-warehouse-wrapper .bootstrap-select .filter-option {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 1;
        flex: 1 0 0;
        overflow: hidden;
        color: var(--Greyscale-400, #6A7282);
        text-overflow: ellipsis;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
        text-align: left;
    }

    #income-modal .income-warehouse-wrapper .bootstrap-select .dropdown-toggle::after {
        display: none;
    }

    #income-modal .income-warehouse-arrow {
        position: absolute;
        right: 12px;
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        pointer-events: none;
        z-index: 1;
    }

    #income-modal .income-warehouse-arrow svg {
        width: 24px;
        height: 24px;
    }

    /* Income Modal Account Label */
    #income-modal .income-account-label {
        display: flex;
        height: 21px;
        flex-direction: column;
        justify-content: center;
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        margin-bottom: 8px;
    }

    /* Income Modal Account Wrapper */
    #income-modal .income-account-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    /* Income Modal Account Select - Bootstrap Select styling */
    #income-modal .income-account-wrapper .bootstrap-select {
        width: 100% !important;
        border: none !important;
    }

    #income-modal .income-account-wrapper .form-control,
    #income-modal .income-account-wrapper .bootstrap-select .form-control {
        border: none !important;
        box-shadow: none !important;
    }

    #income-modal .income-account-wrapper .bootstrap-select > .dropdown-toggle {
        display: flex;
        height: 48px;
        padding: 8px 48px 8px 12px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB) !important;
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        width: 100%;
    }

    #income-modal .income-account-wrapper .bootstrap-select > .dropdown-toggle:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    #income-modal .income-account-wrapper .bootstrap-select .filter-option {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 1;
        flex: 1 0 0;
        overflow: hidden;
        color: var(--Greyscale-400, #6A7282);
        text-overflow: ellipsis;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
        text-align: left;
    }

    #income-modal .income-account-wrapper .bootstrap-select .dropdown-toggle::after {
        display: none;
    }

    #income-modal .income-account-arrow {
        position: absolute;
        right: 12px;
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        pointer-events: none;
        z-index: 1;
    }

    #income-modal .income-account-arrow svg {
        width: 24px;
        height: 24px;
    }

    /* Income Modal Amount Label */
    #income-modal .income-amount-label {
        display: flex;
        height: 21px;
        flex-direction: column;
        justify-content: center;
        flex-shrink: 0;
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        margin-bottom: 8px;
    }

    /* Income Modal Amount Input */
    #income-modal .income-amount-input {
        display: flex;
        height: 48px;
        padding: 8px 12px;
        align-items: center;
        gap: 12px;
        flex-shrink: 0;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
        width: 100%;
    }

    #income-modal .income-amount-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Remove number input spinner arrows */
    #income-modal .income-amount-input::-webkit-outer-spin-button,
    #income-modal .income-amount-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    #income-modal .income-amount-input[type=number] {
        -moz-appearance: textfield;
    }

    /* Income Modal Note Label */
    #income-modal .income-note-label {
        display: flex;
        height: 21px;
        flex-direction: column;
        justify-content: center;
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        margin-bottom: 8px;
    }

    /* Income Modal Note Input (Textarea) */
    #income-modal .income-note-input {
        display: flex;
        padding: 8px 12px;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        width: 100%;
        min-height: 80px;
        resize: none;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        color: var(--Greyscale-900, #030712);
    }

    #income-modal .income-note-input:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Income Modal Submit Container */
    #income-modal .income-submit-container {
        display: flex;
        padding: 24px;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
        margin: 0;
    }

    /* Income Modal Submit Button */
    #income-modal .income-submit-btn {
        display: flex;
        height: 48px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        flex: 1 0 0;
        border-radius: 12px;
        border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
        background: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
        color: var(--Greyscale-0, #FFF);
        text-align: center;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.16px;
        border: none;
        border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
        transition: all 0.2s ease;
    }

    #income-modal .income-submit-btn:hover {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    #income-modal .income-submit-btn:active {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    #income-modal .income-submit-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }
</style>
@endpush
