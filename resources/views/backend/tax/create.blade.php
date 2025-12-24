@extends('backend.layout.main') @section('content')

<x-validation-error fieldName="name" />
<x-validation-error fieldName="rate" />
<x-success-message key="message" />
<x-error-message key="not_permitted" />

<style>
/* ==================== TAX PAGE STYLES ==================== */

/* Page Header */
.tax-page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 0;
    margin-bottom: 16px;
}

.tax-page-title {
    font-size: 24px;
    font-weight: 600;
    color: #030712;
    margin: 0;
}

.tax-header-buttons {
    display: flex;
    gap: 8px;
}

.tax-add-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 16px;
    font-size: 14px;
    font-weight: 500;
    border-radius: 8px;
    background: #030712;
    color: #fff;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
}

.tax-add-btn:hover {
    background: #1f2937;
    color: #fff;
}

.tax-import-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 16px;
    font-size: 14px;
    font-weight: 500;
    border-radius: 8px;
    background: #3b82f6;
    color: #fff;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
}

.tax-import-btn:hover {
    background: #2563eb;
    color: #fff;
}

/* Mobile Cards */
.tax-cards-mobile {
    display: none;
    width: 100%;
    padding: 0;
    margin-top: 16px;
}

.tax-card-mobile {
    background: #fff;
    border-bottom: 1px solid #e5e7eb;
    border-left: none;
    border-right: none;
    border-radius: 0;
    margin-bottom: 0px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.tax-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    cursor: pointer;
    background-color: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
}

.tax-card-header.expanded {
    background-color: #f3f4f6;
}

.tax-card-title {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.tax-card-name {
    font-weight: 600;
    color: #030712;
    font-size: 14px;
}

.tax-card-rate {
    font-size: 12px;
    color: #059669;
    font-weight: 500;
}

.tax-card-toggle-icon {
    transition: transform 0.3s ease;
}

.tax-card-mobile.expanded .tax-card-toggle-icon {
    transform: rotate(180deg);
}

.tax-card-body {
    display: none;
    padding: 12px 16px;
    border-top: 1px solid #f3f4f6;
    background-color: #fff;
}

.tax-card-mobile.expanded .tax-card-body {
    display: block;
}

.tax-card-detail-row {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
    border-bottom: 1px dashed #e5e7eb;
}

.tax-card-detail-row:last-of-type {
    border-bottom: none;
}

.tax-card-detail-label {
    font-weight: 500;
    color: #4b5563;
    font-size: 13px;
}

.tax-card-detail-value {
    color: #030712;
    font-size: 13px;
    text-align: right;
}

.tax-card-actions {
    display: flex;
    gap: 8px;
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid #e5e7eb;
}

.tax-card-action-btn {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 8px 12px;
    font-size: 13px;
    font-weight: 500;
    border-radius: 6px;
    border: 1px solid #e5e7eb;
    background: #fff;
    color: #374151;
    cursor: pointer;
    transition: all 0.2s ease;
}

.tax-card-action-btn:hover {
    background: #f3f4f6;
}

.tax-card-action-delete {
    border-color: #fecaca;
    color: #dc2626;
}

.tax-card-action-delete:hover {
    background: #fef2f2;
}

/* Responsive adjustments */
@media (max-width: 767px) {
    .tax-cards-mobile {
        display: block;
    }
    .table-responsive {
        display: none;
    }
    
    .tax-page-header {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
        padding-left: 16px;
        padding-right: 16px;
    }
    
    .tax-header-buttons {
        flex-direction: column;
        width: 100%;
    }
    
    .tax-add-btn,
    .tax-import-btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<section>
    <div class="container-fluid">
        <!-- Tax Page Header -->
        <div class="tax-page-header">
            <h1 class="tax-page-title">{{__('db.Tax')}}</h1>
            <div class="tax-header-buttons">
                <button class="tax-add-btn" data-toggle="modal" data-target="#createModal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M8 3.33301V12.6663" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3.33325 8H12.6666" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    {{__('db.Add Tax')}}
                </button>
                <button class="tax-import-btn" data-toggle="modal" data-target="#importTax">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M14 10V12.6667C14 13.0203 13.8595 13.3594 13.6095 13.6095C13.3594 13.8595 13.0203 14 12.6667 14H3.33333C2.97971 14 2.64057 13.8595 2.39052 13.6095C2.14048 13.3594 2 13.0203 2 12.6667V10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M11.3333 5.33333L8 2L4.66667 5.33333" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M8 2V10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    {{__('db.Import Tax')}}
                </button>
            </div>
        </div>
        
        <!-- Mobile Cards View -->
        <div class="tax-cards-mobile">
            @foreach($lims_tax_all as $key=>$tax)
            <div class="tax-card-mobile" data-tax-id="{{$tax->id}}">
                <div class="tax-card-header" onclick="toggleTaxCard(this)">
                    <div class="tax-card-title">
                        <span class="tax-card-name">{{ $tax->name }}</span>
                        <span class="tax-card-rate">{{ $tax->rate }}%</span>
                    </div>
                    <div class="tax-card-toggle-icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 9L10 13L14 9" stroke="#4B5563" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
                <div class="tax-card-body">
                    <div class="tax-card-detail-row">
                        <span class="tax-card-detail-label">Tax Name:</span>
                        <span class="tax-card-detail-value">{{ $tax->name }}</span>
                    </div>
                    <div class="tax-card-detail-row">
                        <span class="tax-card-detail-label">Rate:</span>
                        <span class="tax-card-detail-value">{{ $tax->rate }}%</span>
                    </div>
                    <div class="tax-card-actions">
                        <button type="button" data-id="{{$tax->id}}" class="tax-card-action-btn open-EdittaxDialog" data-toggle="modal" data-target="#editModal">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M14.0057 8.0025V10.6703C14.0057 12.512 12.5127 14.005 10.671 14.005H5.33545C3.49374 14.005 2.00073 12.512 2.00073 10.6703V5.33472C2.00073 3.49301 3.49374 2 5.33545 2H8.00323" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M11.5911 2.41368C11.8565 2.14849 12.2164 1.99967 12.5916 2C12.9668 2.00034 13.3264 2.1498 13.5913 2.41547V2.41547C13.8567 2.68077 14.0057 3.04064 14.0057 3.41588C14.0057 3.79111 13.8565 4.15095 13.5911 4.41618C13.5907 4.41575 10.8059 7.20042 9.84285 8.16338C9.63305 8.37317 9.35904 8.50667 9.06453 8.54261L8.07892 8.66433C7.87451 8.68958 7.67 8.61815 7.52575 8.47114C7.38149 8.32412 7.31396 8.1183 7.34307 7.9144L7.48889 6.89331C7.5286 6.60885 7.65992 6.34507 7.86294 6.14191C8.5369 5.46766 10.1839 3.82062 11.5911 2.41368Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Edit
                        </button>
                        {{ Form::open(['route' => ['tax.destroy', $tax->id], 'method' => 'DELETE', 'style' => 'flex: 1;'] ) }}
                        <button type="submit" class="tax-card-action-btn tax-card-action-delete" onclick="return confirmDelete()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7585 13.9993H5.23855C4.54055 13.9993 3.96055 13.4607 3.90855 12.764L3.31055 4.66602H12.6665L12.0885 12.7607C12.0385 13.4587 11.4579 13.9993 10.7585 13.9993V13.9993Z" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8.00008 7.33398V11.334" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2.66675 4.66732H13.3334" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M11.3334 4.66667L10.6581 2.86533C10.4627 2.34467 9.96541 2 9.40941 2H6.59075C6.03475 2 5.53741 2.34467 5.34208 2.86533L4.66675 4.66667" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M10.2867 7.33398L10.0001 11.334" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M5.71344 7.33398L6.0001 11.334" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Delete
                        </button>
                        {{ Form::close() }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    
    <div class="table-responsive">
        <table id="tax-table" class="table">
            <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>{{__('db.name')}}</th>
                    <th>{{__('db.Rate')}}(%)</th>
                    <th class="not-exported">{{__('db.action')}}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lims_tax_all as $key=>$tax)
                <tr data-id="{{$tax->id}}">
                    <td>{{$key}}</td>
                    <td>{{ $tax->name }}</td>
                    <td>{{ $tax->rate }}</td>
                    <td>
                        <div class="btn-group">
                            <button type="button" class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{__('db.action')}}
                                <span class="caret"></span>
                                <span class="sr-only">Toggle Dropdown</span>
                            </button>
                            <ul class="dropdown-menu edit-options dropdown-menu-right dropdown-default" user="menu">
                                <li>
                                    <button type="button" data-id="{{$tax->id}}" class="open-EdittaxDialog btn btn-link" data-toggle="modal" data-target="#editModal"><i class="dripicons-document-edit"></i> {{__('db.edit')}}
                                </button>
                                </li>
                                <li class="divider"></li>
                                {{ Form::open(['route' => ['tax.destroy', $tax->id], 'method' => 'DELETE'] ) }}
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
</section>

<div id="createModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            {!! Form::open(['route' => 'tax.store', 'method' => 'post']) !!}
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Add Tax')}}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                <p class="italic"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
                <form>
                    <div class="form-group">
                    <label>{{__('db.Tax Name')}} *</label>
                    {{Form::text('name',null,array('required' => 'required', 'class' => 'form-control'))}}
                    </div>
                    <div class="form-group">
                        <label>{{__('db.Rate')}}(%) *</label>
                        {{Form::number('rate',null,array('required' => 'required', 'class' => 'form-control', 'step' => 'any'))}}
                    </div>
                    <input type="submit" value="{{__('db.submit')}}" class="btn btn-primary">
            	</form>
        	</div>
        {{ Form::close() }}
    	</div>
	</div>
</div>

<div id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
	<div role="document" class="modal-dialog">
		  <div class="modal-content">
		    {!! Form::open(['route' => ['tax.update',1], 'method' => 'put']) !!}
		    <div class="modal-header">
		      <h5 id="exampleModalLabel" class="modal-title"> {{__('db.Update Tax')}}</h5>
		      <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
		    </div>
		    <div class="modal-body">
		      <p class="italic"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
		        <form>
		            <input type="hidden" name="tax_id">
		            <div class="form-group">
		                <label>{{__('db.Tax Name')}} *</label>
		                {{Form::text('name',null,array('required' => 'required', 'class' => 'form-control'))}}
		            </div>
		            <div class="form-group">
		                <label>{{__('db.Rate')}}(%) *</label>
		                {{Form::number('rate',null,array('required' => 'required', 'class' => 'form-control', 'step' => 'any'))}}
		            </div>
		            <input type="submit" value="{{__('db.submit')}}" class="btn btn-primary">
		        </form>
		    </div>
		    {{ Form::close() }}
		  </div>
	</div>
</div>

<div id="importTax" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
      <div class="modal-content">
        {!! Form::open(['route' => 'tax.import', 'method' => 'post', 'files' => true]) !!}
        <div class="modal-header">
          <h5 id="exampleModalLabel" class="modal-title">{{__('db.Import Tax')}}</h5>
          <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
        </div>
        <div class="modal-body">
            <p class="italic"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
           <p>{{__('db.The correct column order is')}} (name*, rate*) {{__('db.and you must follow this')}}.</p>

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
                        <a href="sample_file/sample_tax.csv" class="btn btn-info btn-block btn-md"><i class="dripicons-download"></i>  {{__('db.Download')}}</a>
                    </div>
                </div>
            </div>
            <input type="submit" value="{{__('db.submit')}}" class="btn btn-primary">
        </div>
        {{ Form::close() }}
      </div>
    </div>
</div>

@endsection

@push('scripts')
<script type="text/javascript">
    // Mobile Card Toggle Function
    function toggleTaxCard(headerElement) {
        const card = headerElement.closest('.tax-card-mobile');
        card.classList.toggle('expanded');
    }

    $("ul#setting").siblings('a').attr('aria-expanded','true');
    $("ul#setting").addClass("show");
    $("ul#setting #tax-menu").addClass("active");

    var tax_id = [];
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

$(document).ready(function() {
    $(document).on('click', '.open-EdittaxDialog', function() {
        var url = "tax/"
        var id = $(this).data('id').toString();
        url = url.concat(id).concat("/edit");

        $.get(url, function(data) {
            $("#editModal input[name='name']").val(data['name']);
            $("#editModal input[name='rate']").val(data['rate']);
            $("#editModal input[name='tax_id']").val(data['id']);
        });
    });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#tax-table').DataTable( {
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
                'targets': [0, 3]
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
        'select': {
            'style': 'multi'
        },
        'select': { style: 'multi',  selector: 'td:first-child'},
        dom: '<"row"lfB>rtip',
        buttons: [
            {
                extend: 'pdf',
                text: '<i title="export to pdf" class="fa fa-file-pdf-o"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
            },
            {
                extend: 'excel',
                text: '<i title="export to excel" class="dripicons-document-new"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
            },
            {
                extend: 'csv',
                text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
            },
            {
                extend: 'print',
                text: '<i title="print" class="fa fa-print"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
            },
            {
                text: '<i title="delete" class="dripicons-cross"></i>',
                className: 'buttons-delete',
                action: function ( e, dt, node, config ) {
                    if(user_verified == '1') {
                        tax_id.length = 0;
                        $(':checkbox:checked').each(function(i){
                            if(i){
                                tax_id[i-1] = $(this).closest('tr').data('id');
                            }
                        });
                        if(tax_id.length && confirm("Are you sure want to delete?")) {
                            $.ajax({
                                type:'POST',
                                url:'tax/deletebyselection',
                                data:{
                                    taxIdArray: tax_id
                                },
                                success:function(data){
                                    alert(data);
                                }
                            });
                            dt.rows({ page: 'current', selected: true }).remove().draw(false);
                        }
                        else if(!tax_id.length)
                            alert('No tax is selected!');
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
    } );

});
</script>
@endpush
