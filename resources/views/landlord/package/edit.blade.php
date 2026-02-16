@extends('landlord.layout.main') @section('content')

@if(session()->has('message'))
  <div class="alert alert-success alert-dismissible text-center"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>{{ session()->get('message') }}</div>
@endif
@if(session()->has('not_permitted'))
  <div class="alert alert-danger alert-dismissible text-center"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>{{ session()->get('not_permitted') }}</div>
@endif
<section class="forms">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <h4>{{trans('file.Add Package')}}</h4>
                    </div>
                    <div class="card-body">
                        <p class="italic"><small>{{trans('file.The field labels marked with * are required input fields')}}.</small></p>
                        {!! Form::open(['route' => ['packages.update', $packageData->id], 'method' => 'put', 'id' => 'package-form']) !!}
                            <div class="row">
                                <div class="col-md-3 form-group">
                                	<label>{{trans('file.name')}} *</label>
                                    <input type="text" name="name" required class="form-control" value="{{$packageData->name}}">
                                </div>
                                <div class="col-md-2 mt-4">
                                    <input type="checkbox" id="is_free" name="is_free" @if($packageData->monthly_fee == 0 && $packageData->yearly_fee == 0){{'checked'}}@endif>
                                    <label>{{trans('file.Free')}}</label>
                                </div>
                                <div class="col-md-2 mt-4">
                                    <input type="checkbox" id="is_free_trial" name="is_free_trial" value="1" @if($packageData->is_free_trial){{'checked'}}@endif>
                                    <label>{{trans('file.Free Trial')}}</label>
                                </div>
                                <div class="col-md-2 form-group">
                                	<label>{{trans('file.Weekly Fee')}}</label>
                                    <input type="number" step="0.01" id="weekly_fee" name="weekly_fee" class="form-control" value="{{$packageData->weekly_fee}}" placeholder="Optional">
                                    <small class="text-muted">Leave empty to disable weekly plan</small>
                                </div>
                                <div class="col-md-3 form-group">
                                	<label>{{trans('file.Monthly Fee')}} *</label>
                                    <input type="number" step="0.01" id="monthly_fee" name="monthly_fee" required class="form-control" value="{{$packageData->monthly_fee}}">
                                </div>
                                <div class="col-md-2 form-group">
                                	<label>{{trans('file.Yearly Fee')}} *</label>
                                    <input type="number" step="0.01" id="yearly_fee" name="yearly_fee" required class="form-control" value="{{$packageData->yearly_fee}}">
                                </div>
                                <div class="col-md-12">
                                    <hr>
                                    <h5>Stripe Integration Settings</h5>
                                    <p class="text-muted small">Get these Price IDs from your Stripe Dashboard → Products. Each product should have prices for each billing period you want to offer.</p>
                                </div>
                                <div class="col-md-3 form-group">
                                	<label>Stripe Weekly Price ID</label>
                                    <input type="text" name="stripe_weekly_price_id" class="form-control" placeholder="price_xxxxxxxxxxxxx" value="{{$packageData->stripe_weekly_price_id}}">
                                    <small class="text-muted">Optional - for weekly billing</small>
                                </div>
                                <div class="col-md-3 form-group">
                                	<label>Stripe Monthly Price ID</label>
                                    <input type="text" name="stripe_monthly_price_id" class="form-control" placeholder="price_xxxxxxxxxxxxx" value="{{$packageData->stripe_monthly_price_id}}">
                                    <small class="text-muted">Example: price_1ABC2DEF3GHI4JKL</small>
                                </div>
                                <div class="col-md-3 form-group">
                                	<label>Stripe Yearly Price ID</label>
                                    <input type="text" name="stripe_yearly_price_id" class="form-control" placeholder="price_xxxxxxxxxxxxx" value="{{$packageData->stripe_yearly_price_id}}">
                                    <small class="text-muted">Example: price_1ABC2DEF3GHI4JKL</small>
                                </div>
                                <div class="col-md-3 form-group">
                                	<label>Trial Period (Days)</label>
                                    <input type="number" name="trial_days" class="form-control" value="{{$packageData->trial_days ?? 7}}" min="0">
                                    <small class="text-muted">Set to 0 for no trial period</small>
                                </div>
                                <div class="col-md-12">
                                    <hr>
                                    <h5>Package Limits (Numbered Inputs)</h5>
                                </div>
                                <div class="col-md-2 form-group">
                                	<label>Users</label>
                                    <input type="number" name="number_of_user_account" class="form-control" value="{{$packageData->number_of_user_account}}" required>
                                    <p class="text-muted small">0 = {{trans('file.Unlimited')}}</p>
                                </div>
                                <div class="col-md-2 form-group">
                                	<label>Locations</label>
                                    <input type="number" name="number_of_warehouse" class="form-control" value="{{$packageData->number_of_warehouse}}" required>
                                    <p class="text-muted small">0 = {{trans('file.Unlimited')}}</p>
                                </div>
                                <div class="col-md-2 form-group">
                                	<label>Employees</label>
                                    <input type="number" name="number_of_employee" class="form-control" value="{{$packageData->number_of_employee}}" required>
                                    <p class="text-muted small">0 = {{trans('file.Unlimited')}}</p>
                                </div>
                                <div class="col-md-2 form-group">
                                	<label>Products</label>
                                    <input type="number" name="number_of_product" class="form-control" value="{{$packageData->number_of_product}}" required>
                                    <p class="text-muted small">0 = {{trans('file.Unlimited')}}</p>
                                </div>
                                <div class="col-md-2 form-group">
                                	<label>Invoices</label>
                                    <input type="number" name="number_of_invoice" class="form-control" value="{{$packageData->number_of_invoice}}" required>
                                    <p class="text-muted small">0 = {{trans('file.Unlimited')}}</p>
                                </div>
                                <div class="col-md-12">
                                    <hr>
                                    <h5>Features (Boolean Checkmarks)</h5>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Features</label>
                                    <?php 
                                        $package_features = json_decode($packageData->features, true) ?: [];
                                        $boolean_features = ['pos', 'inventory_management', 'digital_payments', 'digital_items', 'send_invoice', 'quickbooks', 'tilly', 'marketplace', 'crm', 'staff_management_payroll', 'reports'];
                                    ?>
                                    <ul style="list-style-type: none; margin-left: -30px;">
                                        @foreach ($features as $key => $feature)
                                            @if(in_array($key, $boolean_features))
                                            <li><input type="checkbox" class="features" name="features[]" value="{{ $key }}" {{ in_array($key, $package_features) ? 'checked' : '' }}>&nbsp; {{$feature['name']}}</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Support Options</label>
                                    <?php 
                                        $support_features = ['support_email', 'support_book_meeting', 'support_live_chat', 'support_phone'];
                                    ?>
                                    <ul style="list-style-type: none; margin-left: -30px;">
                                        @foreach ($features as $key => $feature)
                                            @if(in_array($key, $support_features))
                                            <li><input type="checkbox" class="features" name="features[]" value="{{ $key }}" {{ in_array($key, $package_features) ? 'checked' : '' }}>&nbsp; {{str_replace('Support: ', '', $feature['name'])}}</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="col-md-12 form-group">
                                    <input type="checkbox" name="is_update_existing" value="1">&nbsp; <strong>{{trans('file.Update existing clients who are using this package')}}</strong>
                                </div>
                                <input type="hidden" name="permission_id">
                                <div class="col-md-12 mt-2">
                                    <button type="submit" class="btn btn-primary">{{trans('file.submit')}}</button>
                                </div>
                            </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script type="text/javascript">
    $("ul#package").siblings('a').attr('aria-expanded','true');
    $("ul#package").addClass("show");
    $("ul#package #package-create-menu").addClass("active");

    setPermission();

    $(".features").on("change", function() {
        setPermission();
    });

    function setPermission() {
        var features = @json($features);
        permission_ids = '';
        $(".features").each(function(index) {
            if ($(this).is(':checked')) {
                permission_ids += features[$(this).val()]['permission_ids'];
            }
        });
        if(permission_ids) {
            // Step 1: Remove the last comma
            permission_ids = permission_ids.substring(0, permission_ids.length - 1);
            // Step 2: Split into array
            var idsArray = permission_ids.split(',');
            // Step 3: Remove duplicates
            idsArray = [...new Set(idsArray)];
            // Step 4: Join back into string
            permission_ids = idsArray.join(',');
        }
        $("input[name=permission_id]").val(permission_ids);
    }

    $(document).on('submit', '#package-form', function(e) {
	    $(".features").prop("disabled", false);
	});

    isFreeCheckedOrNot($('#is_free'));
    $('#is_free').change(function () {
        isFreeCheckedOrNot($(this));
    });
    function isFreeCheckedOrNot(element) {
        if (element.is(':checked')) {
            $('#is_free_trial').prop('checked', false);
            $('#weekly_fee').val('');
            $('#monthly_fee').val(0);
            $('#yearly_fee').val(0);
            $('#is_free_trial, #weekly_fee, #monthly_fee, #yearly_fee').hide().siblings('label').hide();
        }
        else {
            $('#is_free_trial').prop('checked', true);
            $('#is_free_trial, #weekly_fee, #monthly_fee, #yearly_fee').show().siblings('label').show();
        }
    }
</script>
@endpush
