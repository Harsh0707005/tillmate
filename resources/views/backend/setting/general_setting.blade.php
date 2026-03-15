@extends('backend.layout.main') @section('content')

@push('styles')
<style>
    .integration-item > div {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border: 2px solid #e9ecef !important;
    }
    .integration-item > div:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 8px 25px rgba(33, 150, 243, 0.15) !important;
        border-color: #2196F3 !important;
    }
    .integration-item:hover .integration-glow {
        opacity: 1 !important;
    }
    .integration-item > div::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #2196F3 0%, #21CBF3 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .integration-item > div:hover::before {
        opacity: 1;
    }
</style>
@endpush

<x-success-message key="message" />
<x-error-message key="not_permitted" />

<section class="forms">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <h4>{{__('db.General Setting')}}</h4>
                    </div>
                    <div class="card-body">
                        <p class="italic"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
                        {!! Form::open(['route' => 'setting.generalStore', 'files' => true, 'method' => 'post']) !!}
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{__('db.System Title')}} *</label>
                                        <input type="text" name="site_title" class="form-control" value="@if($lims_general_setting_data){{$lims_general_setting_data->site_title}}@endif" required />
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{__('db.System Logo')}} *</label>
                                        <input type="file" name="site_logo" class="form-control" value=""/>
                                    </div>
                                    @if($errors->has('site_logo'))
                                   <span>
                                       <strong>{{ $errors->first('site_logo') }}</strong>
                                    </span>
                                    @endif
                                </div>
                                <!-- <div class="col-md-4 mt-4">
                                    <div class="form-group">
                                        @if($lims_general_setting_data->is_rtl)
                                        <input type="checkbox" name="is_rtl" value="1" checked>
                                        @else
                                        <input type="checkbox" name="is_rtl" value="1" />
                                        @endif
                                        &nbsp;
                                        <label>{{__('db.RTL Layout')}}</label>

                                    </div>
                                </div> -->
                                <!-- <input type="checkbox" name="is_rtl" value="1" hidden/>
                                @if(config('database.connections.saleprosaas_landlord'))
                                    <div class="col-md-4 mt-4">
                                        <div class="form-group">
                                            @if($lims_general_setting_data->is_zatca)
                                            <input type="checkbox" name="is_zatca" value="1" checked>
                                            @else
                                            <input type="checkbox" name="is_zatca" value="1" />
                                            @endif
                                            &nbsp;
                                            <label>{{__('db.ZATCA QrCode')}}</label>

                                        </div>
                                    </div>
                                @endif -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{__('db.Company Name')}}</label>
                                        <input type="text" name="company_name" class="form-control" value="@if($lims_general_setting_data){{$lims_general_setting_data->company_name}}@endif" />
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Tax Number</label>
                                        <input type="text" name="vat_registration_number" class="form-control" value="@if($lims_general_setting_data){{$lims_general_setting_data->vat_registration_number}}@endif" />
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{__('db.Time Zone')}}</label>
                                        @if($lims_general_setting_data)
                                        <input type="hidden" name="timezone_hidden" value="{{env('APP_TIMEZONE')}}">
                                        @endif
                                        <select name="timezone" class="selectpicker form-control" data-live-search="true" title="Select TimeZone...">
                                            @foreach($zones_array as $zone)
                                            <option value="{{$zone['zone']}}">{{$zone['diff_from_GMT'] . ' - ' . $zone['zone']}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <!-- Sale and Quotation without Stock - Hidden, always no -->
                                <input type="hidden" name="without_stock" value="no">
                                <!-- Packing Slip - Hidden, always disabled -->
                                <input type="hidden" name="is_packing_slip" value="0">
                                <div class="col-md-4" hidden>
                                    <div class="form-group">
                                        <label>{{__('db.Currency')}} *</label>
                                        <select name="currency" class="form-control" required>
                                            @foreach($lims_currency_list as $key => $currency)
                                                @if($lims_general_setting_data->currency == $currency->id)
                                                    <option value="{{$currency->id}}" selected>{{$currency->name}}</option>
                                                @else
                                                    <option value="{{$currency->id}}">{{$currency->name}}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{__('db.Currency Position')}} *</label><br>
                                        @if($lims_general_setting_data->currency_position == 'prefix')
                                        <label class="radio-inline">
                                            <input type="radio" name="currency_position" value="prefix" checked> {{__('db.Prefix')}}
                                        </label>
                                        <label class="radio-inline">
                                          <input type="radio" name="currency_position" value="suffix"> {{__('db.Suffix')}}
                                        </label>
                                        @else
                                        <label class="radio-inline">
                                            <input type="radio" name="currency_position" value="prefix"> {{__('db.Prefix')}}
                                        </label>
                                        <label class="radio-inline">
                                          <input type="radio" name="currency_position" value="suffix" checked> {{__('db.Suffix')}}
                                        </label>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Digits after decimal point*</label>
                                        <input class="form-control" type="number" name="decimal" value="@if($lims_general_setting_data){{$lims_general_setting_data->decimal}}@endif" max="6" min="0">
                                    </div>
                                </div>
                                <div class="col-md-4 d-none">
                                    <div class="form-group">
                                        <label>{{__('db.Theme')}} *</label>
                                        <div class="row ml-1">
                                            <div class="col-md-3 theme-option" data-color="default.css" style="background: #19202a; min-height: 40px; max-width: 50px;" title="Dark"></div>&nbsp;&nbsp;
                                            <div class="col-md-3 theme-option" data-color="green.css" style="background: #1abc9c; min-height: 40px;max-width: 50px;" title="Green"></div>&nbsp;&nbsp;
                                            <div class="col-md-3 theme-option" data-color="blue.css" style="background: #3498db; min-height: 40px;max-width: 50px;" title="Blue"></div>&nbsp;&nbsp;
                                            <div class="col-md-3 theme-option" data-color="dark.css" style="background: #34495e; min-height: 40px;max-width: 50px;" title="Dark"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{__('db.Staff Access')}} *</label>
                                        @if($lims_general_setting_data)
                                        <input type="hidden" name="staff_access_hidden" value="{{$lims_general_setting_data->staff_access}}">
                                        @endif
                                        <select name="staff_access" class="selectpicker form-control">
                                            <option value="all"> {{__('db.All Records')}}</option>
                                            <option value="own"> {{__('db.Own Records')}}</option>
                                            <option value="warehouse"> {{__('db.Warehouse Wise')}}</option>
                                        </select>
                                    </div>
                                </div>
                                <!-- Invoice Format - Hidden, always standard -->
                                <input type="hidden" name="invoice_format" value="standard">
                                <div id="state" class="col-md-4 d-none">
                                    <div class="form-group">
                                        <label>{{__('db.State')}} *</label>
                                        @if($lims_general_setting_data)
                                        <input type="hidden" name="state_hidden" value="{{$lims_general_setting_data->state}}">
                                        @endif
                                        <select name="state" class="selectpicker form-control">
                                            <option value="1">Home State</option>
                                            <option value="2">Buyer State</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Date Format *</label>
                                        @if($lims_general_setting_data)
                                        <input type="hidden" name="date_format_hidden" value="{{$lims_general_setting_data->date_format}}">
                                        @endif
                                        <select name="date_format" class="selectpicker form-control">
                                            <option value="d-m-Y"> dd-mm-yyy</option>
                                            <option value="d/m/Y"> dd/mm/yyy</option>
                                            <option value="d.m.Y"> dd.mm.yyy</option>
                                            <option value="m-d-Y"> mm-dd-yyy</option>
                                            <option value="m/d/Y"> mm/dd/yyy</option>
                                            <option value="m.d.Y"> mm.dd.yyy</option>
                                            <option value="Y-m-d"> yyy-mm-dd</option>
                                            <option value="Y/m/d"> yyy/mm/dd</option>
                                            <option value="Y.m.d"> yyy.mm.dd</option>
                                        </select>
                                    </div>
                                </div>
                                <!-- <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{__('db.Developed By')}}</label>
                                        <input type="text" name="developed_by" class="form-control" value="{{$lims_general_setting_data->developed_by}}">
                                    </div>
                                </div> -->
                                <input type="hidden" name="developed_by" class="form-control" value="..." readonly>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{__('db.Expiry Duration Type')}}</label>
                                        <select name="expiry_type" class="form-control">
                                                <option value="days" {{ $lims_general_setting_data->expiry_type == 'days' ? 'selected' : '' }}>Days</option>
                                                <option value="months" {{ $lims_general_setting_data->expiry_type == 'months' ? 'selected' : '' }}>Months</option>
                                                <option value="years" {{ $lims_general_setting_data->expiry_type == 'years' ? 'selected' : '' }}>Years</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{__('db.Expiry Value')}}</label>
                                        <input type="number" class="form-control" name="expiry_value" value="{{ $lims_general_setting_data->expiry_value ?? '0' }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Default Tax Rate (%)</label>
                                        <input type="number" step="0.01" class="form-control" name="default_tax_rate" value="{{ $lims_general_setting_data->default_tax_rate ?? '0' }}" placeholder="0.00">
                                        <small class="form-text text-muted">This tax will be applied to all POS transactions</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Default Discount Type</label>
                                        <select name="default_discount_type" class="form-control">
                                            <option value="Flat" {{ (isset($lims_general_setting_data->default_discount_type) && $lims_general_setting_data->default_discount_type == 'Flat') ? 'selected' : '' }}>Flat</option>
                                            <option value="Percentage" {{ (isset($lims_general_setting_data->default_discount_type) && $lims_general_setting_data->default_discount_type == 'Percentage') ? 'selected' : '' }}>Percentage</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Default Discount Value</label>
                                        <input type="number" step="0.01" class="form-control" name="default_discount_value" value="{{ $lims_general_setting_data->default_discount_value ?? '0' }}" placeholder="0.00">
                                        <small class="form-text text-muted">This discount will be applied to all POS transactions</small>
                                    </div>
                                </div>
                                <!-- <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="app_key">App Key</label>
                                        <div class="input-group">
                                            <input type="text" id="app_key" name="app_key" class="form-control" value="{{ $lims_general_setting_data->app_key }}" readonly>
                                            @if(empty($lims_general_setting_data->app_key))
                                                <button type="button" class="btn btn-primary" onclick="generateAppKey()">Generate</button>
                                            @endif
                                        </div>
                                    </div>
                                </div> -->
                                <input type="hidden" id="app_key" name="app_key" class="form-control" value="{{ $lims_general_setting_data->app_key }}" readonly>
                                <div class="col-md-6">
                                    <div id="qrcode"></div>
                                </div>
                                @if(config('database.connections.saleprosaas_landlord'))
                                    <br>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{__('db.Subscription Type')}}</label>
                                            <p>{{$lims_general_setting_data->subscription_type}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{__('db.Package Name')}}</label>
                                            <p id="package-name"></p>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{__('db.Monthly Fee')}}</label>
                                            <p id="monthly-fee"></p>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{__('db.Yearly Fee')}}</label>
                                            <p id="yearly-fee"></p>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{__('db.Number of Warehouses')}}</label>
                                            <p id="number-of-warehouse"></p>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{__('db.Number of Products')}}</label>
                                            <p id="number-of-product"></p>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{__('db.Number of Invoices')}}</label>
                                            <p id="number-of-invoice"></p>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{__('db.Number of User Account')}}</label>
                                            <p id="number-of-user-account"></p>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{__('db.Number of Employees')}}</label>
                                            <p id="number-of-employee"></p>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{__('db.Subscription Ends at')}}</label>
                                            <p>{{date($lims_general_setting_data->date_format, strtotime($lims_general_setting_data->expiry_date))}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <div class="alert alert-warning" style="border-radius: 12px; border-left: 4px solid #ffc107;">
                                            <h6 class="mb-2"><i class="fa fa-exclamation-triangle mr-2"></i>Danger Zone</h6>
                                            <p class="mb-3" style="font-size: 14px;">Cancel your subscription and permanently delete your account. This action cannot be undone.</p>
                                            <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#cancel-subscription-modal">
                                                <i class="fa fa-times-circle mr-1"></i> Cancel Subscription & Delete Account
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Integrations Section -->
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fa fa-plug mr-2"></i>Integrations</h5>
                                    <div class="d-flex align-items-center flex-wrap">
                                        <div class="integration-item mr-3 mb-3" style="cursor: pointer;" data-toggle="modal" data-target="#powertranz-integration-modal">
                                            <div class="text-center p-4 border rounded" style="
                                                border-radius: 16px !important;
                                                background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
                                                border: 2px solid #e9ecef !important;
                                                box-shadow: 0 3px 12px rgba(0,0,0,0.08);
                                                transition: all 0.3s ease;
                                                min-width: 150px;
                                                position: relative;
                                                overflow: hidden;
                                            ">
                                                <div style="position: relative; z-index: 2;">
                                                    <div style="
                                                        background: white;
                                                        border-radius: 12px;
                                                        padding: 15px;
                                                        margin-bottom: 12px;
                                                        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
                                                    ">
                                                        <img src="{{ url('/images/integrations/powertranz.png') }}" alt="Powertranz" 
                                                             style="max-width: 120px; height: auto; display: block; margin: 0 auto;">
                                                    </div>
                                                    <p class="mb-1" style="font-weight: 600; font-size: 15px; color: #2c3e50;">Powertranz</p>
                                                    <p class="mb-0" style="font-size: 11px; color: #6c757d;">Payment Gateway</p>
                                                </div>
                                                <div style="
                                                    position: absolute;
                                                    top: -50%;
                                                    right: -50%;
                                                    width: 200%;
                                                    height: 200%;
                                                    background: radial-gradient(circle, rgba(33,150,243,0.05) 0%, transparent 70%);
                                                    opacity: 0;
                                                    transition: opacity 0.3s ease;
                                                    pointer-events: none;
                                                " class="integration-glow"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <input type="submit" value="{{__('db.submit')}}" class="btn btn-primary">
                            </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cancel Subscription Modal -->
<div id="cancel-subscription-modal" tabindex="-1" role="dialog" aria-labelledby="cancelSubscriptionLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <div class="modal-header" style="background: #dc3545; color: white; border-radius: 16px 16px 0 0;">
                <h5 class="modal-title" id="cancelSubscriptionLabel">
                    <i class="fa fa-exclamation-triangle mr-2"></i> Confirm Account Deletion
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 30px;">
                <div class="text-center mb-4">
                    <i class="fa fa-exclamation-circle" style="font-size: 64px; color: #dc3545;"></i>
                </div>
                <h6 class="text-center mb-3" style="font-weight: 600;">Are you absolutely sure?</h6>
                <p class="text-center mb-4" style="color: #6c757d;">This action will:</p>
                <ul style="color: #6c757d; line-height: 2;">
                    <li>Cancel your active subscription immediately</li>
                    <li>Delete all your data permanently</li>
                    <li>Remove all users, products, and transactions</li>
                    <li>This action <strong>cannot be undone</strong></li>
                </ul>
                <div class="form-group mt-4">
                    <label style="font-weight: 600;">Type <code>DELETE</code> to confirm:</label>
                    <input type="text" id="delete-confirmation-input" class="form-control" placeholder="Type DELETE here" style="border-radius: 8px; border: 2px solid #e5e7eb;">
                    <small class="text-muted">This is case-sensitive</small>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #e5e7eb;">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px;">
                    <i class="fa fa-times mr-1"></i> Cancel
                </button>
                <button type="button" id="confirm-delete-btn" class="btn btn-danger" disabled style="border-radius: 8px;">
                    <i class="fa fa-trash mr-1"></i> Delete Account Permanently
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Powertranz Integration Modal -->
<div id="powertranz-integration-modal" tabindex="-1" role="dialog" aria-labelledby="powertranzModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="powertranzModalLabel">
                    <i class="fa fa-credit-card mr-2"></i> Powertranz Payment Gateway Configuration
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            {!! Form::open(['route' => 'setting.generalStore', 'files' => true, 'method' => 'post', 'id' => 'powertranz-form']) !!}
            <div class="modal-body">
                <p class="text-muted mb-3">Configure your Powertranz payment gateway settings below:</p>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Powertranz ID</label>
                            <input type="text" name="powertranz_id" class="form-control" value="@if($lims_general_setting_data){{$lims_general_setting_data->powertranz_id}}@endif" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Powertranz Password</label>
                            <input type="password" name="powertranz_password" class="form-control" value="@if($lims_general_setting_data){{$lims_general_setting_data->powertranz_password}}@endif" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Hosted Page PageSet</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">PTZ/</span>
                                </div>
                                <input type="text" name="powertranz_hosted_page" class="form-control" value="@if($lims_general_setting_data && $lims_general_setting_data->powertranz_hosted_page){{ str_replace('PTZ/', '', $lims_general_setting_data->powertranz_hosted_page) }}@endif" placeholder="TEST2" />
                            </div>
                            <small class="form-text text-muted">Full PageSet will be: PTZ/[your_input]</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Page Name</label>
                            <input type="text" name="powertranz_page_name" class="form-control" value="@if($lims_general_setting_data){{$lims_general_setting_data->powertranz_page_name}}@endif" />
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Powertranz Details</label>
                            <textarea name="powertranz_details" class="form-control" rows="3">@if($lims_general_setting_data){{$lims_general_setting_data->powertranz_details}}@endif</textarea>
                        </div>
                    </div>
                </div>
                <!-- Copy all other hidden fields from main form -->
                <input type="hidden" name="site_title" value="@if($lims_general_setting_data){{$lims_general_setting_data->site_title}}@endif">
                <input type="hidden" name="company_name" value="@if($lims_general_setting_data){{$lims_general_setting_data->company_name}}@endif">
                <input type="hidden" name="vat_registration_number" value="@if($lims_general_setting_data){{$lims_general_setting_data->vat_registration_number}}@endif">
                <input type="hidden" name="timezone" value="@if($lims_general_setting_data){{env('APP_TIMEZONE')}}@endif">
                <input type="hidden" name="without_stock" value="no">
                <input type="hidden" name="is_packing_slip" value="0">
                <input type="hidden" name="currency" id="modal_currency" value="@if($lims_general_setting_data){{$lims_general_setting_data->currency}}@endif">
                <input type="hidden" name="currency_position" id="modal_currency_position" value="@if($lims_general_setting_data){{$lims_general_setting_data->currency_position}}@endif">
                <input type="hidden" name="decimal" value="@if($lims_general_setting_data){{$lims_general_setting_data->decimal}}@endif">
                <input type="hidden" name="staff_access" value="@if($lims_general_setting_data){{$lims_general_setting_data->staff_access}}@endif">
                <input type="hidden" name="invoice_format" value="standard">
                <input type="hidden" name="date_format" value="@if($lims_general_setting_data){{$lims_general_setting_data->date_format}}@endif">
                <input type="hidden" name="developed_by" value="@if($lims_general_setting_data){{$lims_general_setting_data->developed_by}}@endif">
                <input type="hidden" name="expiry_type" value="@if($lims_general_setting_data){{$lims_general_setting_data->expiry_type}}@endif">
                <input type="hidden" name="expiry_value" value="@if($lims_general_setting_data){{$lims_general_setting_data->expiry_value}}@endif">
                <input type="hidden" name="app_key" value="@if($lims_general_setting_data){{$lims_general_setting_data->app_key}}@endif">
                <input type="hidden" name="default_tax_rate" id="modal_default_tax_rate" value="@if($lims_general_setting_data){{$lims_general_setting_data->default_tax_rate ?? '0'}}@endif">
                <input type="hidden" name="default_discount_type" id="modal_default_discount_type" value="@if($lims_general_setting_data){{$lims_general_setting_data->default_discount_type ?? 'Flat'}}@endif">
                <input type="hidden" name="default_discount_value" id="modal_default_discount_value" value="@if($lims_general_setting_data){{$lims_general_setting_data->default_discount_value ?? '0'}}@endif">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Settings</button>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script type="text/javascript">
    $("ul#setting").siblings('a').attr('aria-expanded','true');
    $("ul#setting").addClass("show");
    $("ul#setting #general-setting-menu").addClass("active");

    if($("input[name='timezone_hidden']").val()){
        $('select[name=timezone]').val($("input[name='timezone_hidden']").val());
        $('select[name=staff_access]').val($("input[name='staff_access_hidden']").val());
        $('select[name=date_format]').val($("input[name='date_format_hidden']").val());
        $('.selectpicker').selectpicker('refresh');
    }

    $('.theme-option').on('click', function() {
        $.get('general_setting/change-theme/' + $(this).data('color'), function(data) {
        });
        var style_link= $('#custom-style').attr('href').replace(/([^-]*)$/, $(this).data('color') );
        $('#custom-style').attr('href', style_link);
    });

    @if(config('database.connections.saleprosaas_landlord'))
        $.ajax({
            type: 'GET',
            async: false,
            url: '{{route("package.fetchData", $lims_general_setting_data->package_id)}}',
            success: function(data) {
                $("#package-name").text(data['name']);
                $("#monthly-fee").text(data['monthly_fee']);
                $("#yearly-fee").text(data['yearly_fee']);
                $("#package-name").text(data['name']);

                if(data['number_of_warehouse'])
                    $("#number-of-warehouse").text(data['number_of_warehouse']);
                else
                    $("#number-of-warehouse").text('Unlimited');

                if(data['number_of_product'])
                    $("#number-of-product").text(data['number_of_product']);
                else
                    $("#number-of-product").text('Unlimited');

                if(data['number_of_invoice'])
                    $("#number-of-invoice").text(data['number_of_invoice']);
                else
                    $("#number-of-invoice").text('Unlimited');

                if(data['number_of_user_account'])
                    $("#number-of-user-account").text(data['number_of_user_account']);
                else
                    $("#number-of-user-account").text('Unlimited');

                if(data['number_of_employee'])
                    $("#number-of-employee").text(data['number_of_employee']);
                else
                    $("#number-of-employee").text('Unlimited');
            }
        });
    @endif


    function generateAppKey() {
        let code = Math.floor(100000 + Math.random() * 900000); // generates a 6-digit number
        $("#app_key").val(code);
    }

    // Handle PTZ/ prefix for Powertranz hosted page
    $('form').on('submit', function() {
        var hostedPageInput = $('input[name="powertranz_hosted_page"]');
        var hostedPageValue = hostedPageInput.val().trim();
        
        // Only add PTZ/ prefix if there's a value and it doesn't already start with PTZ/
        if (hostedPageValue && !hostedPageValue.startsWith('PTZ/')) {
            hostedPageInput.val('PTZ/' + hostedPageValue);
        }
    });

    // Copy form values to modal form when modal is shown
    $('#powertranz-integration-modal').on('show.bs.modal', function() {
        var mainForm = $('form[route="setting.generalStore"]').first();
        var modalForm = $('#powertranz-form');
        
        // Copy select values
        if ($('select[name="timezone"]').length) {
            modalForm.find('input[name="timezone"]').val($('select[name="timezone"]').val());
        }
        if ($('select[name="staff_access"]').length) {
            modalForm.find('input[name="staff_access"]').val($('select[name="staff_access"]').val());
        }
        if ($('select[name="date_format"]').length) {
            modalForm.find('input[name="date_format"]').val($('select[name="date_format"]').val());
        }
        if ($('select[name="expiry_type"]').length) {
            modalForm.find('input[name="expiry_type"]').val($('select[name="expiry_type"]').val());
        }
        if ($('input[name="expiry_value"]').length && modalForm.find('input[name="expiry_value"]').length) {
            modalForm.find('input[name="expiry_value"]').val($('input[name="expiry_value"]').val());
        }
        
        // Copy text inputs
        if ($('input[name="site_title"]').length) {
            modalForm.find('input[name="site_title"]').val($('input[name="site_title"]').val());
        }
        if ($('input[name="company_name"]').length) {
            modalForm.find('input[name="company_name"]').val($('input[name="company_name"]').val());
        }
        if ($('input[name="vat_registration_number"]').length) {
            modalForm.find('input[name="vat_registration_number"]').val($('input[name="vat_registration_number"]').val());
        }
        if ($('input[name="decimal"]').length) {
            modalForm.find('input[name="decimal"]').val($('input[name="decimal"]').val());
        }
        
        // Copy currency select value
        if ($('select[name="currency"]').length) {
            modalForm.find('input[name="currency"]').val($('select[name="currency"]').val());
        }
        
        // Copy currency position (radio button)
        var currencyPosition = $('input[name="currency_position"]:checked').val();
        if (currencyPosition) {
            modalForm.find('input[name="currency_position"]').val(currencyPosition);
        }
        
        // Copy tax and discount values
        if ($('input[name="default_tax_rate"]').length) {
            modalForm.find('input[name="default_tax_rate"]').val($('input[name="default_tax_rate"]').val());
        }
        if ($('select[name="default_discount_type"]').length) {
            modalForm.find('input[name="default_discount_type"]').val($('select[name="default_discount_type"]').val());
        }
        if ($('input[name="default_discount_value"]').length) {
            modalForm.find('input[name="default_discount_value"]').val($('input[name="default_discount_value"]').val());
        }
    });

    // Handle modal form submission
    $('#powertranz-form').on('submit', function(e) {
        var hostedPageInput = $(this).find('input[name="powertranz_hosted_page"]');
        var hostedPageValue = hostedPageInput.val().trim();
        
        // Only add PTZ/ prefix if there's a value and it doesn't already start with PTZ/
        if (hostedPageValue && !hostedPageValue.startsWith('PTZ/')) {
            hostedPageInput.val('PTZ/' + hostedPageValue);
        }
    });

    @if(!empty($lims_general_setting_data->app_key))
    var installUrl = "{{ $installUrl }}?app_key={{ $lims_general_setting_data->app_key }}";
    var qrcode = new QRCode(document.getElementById("qrcode"), {
        text: installUrl,
        width: 256,
        height: 256,
    });
    @endif

    // Handle delete confirmation input
    $('#delete-confirmation-input').on('input', function() {
        var input = $(this).val();
        if (input === 'DELETE') {
            $('#confirm-delete-btn').prop('disabled', false);
        } else {
            $('#confirm-delete-btn').prop('disabled', true);
        }
    });

    // Reset modal when closed
    $('#cancel-subscription-modal').on('hidden.bs.modal', function() {
        $('#delete-confirmation-input').val('');
        $('#confirm-delete-btn').prop('disabled', true);
    });

    // Handle account deletion
    $('#confirm-delete-btn').on('click', function() {
        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Deleting...');
        
        $.ajax({
            url: '/tenant/cancel-subscription',
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            data: {},
            success: function(response) {
                if (response.success) {
                    // Show success message
                    $('#cancel-subscription-modal').modal('hide');
                    
                    // Create success modal
                    var successModal = $(
                        '<div class="modal fade" id="success-modal" tabindex="-1">' +
                        '<div class="modal-dialog modal-dialog-centered">' +
                        '<div class="modal-content" style="border-radius: 16px; text-align: center; padding: 30px;">' +
                        '<i class="fa fa-check-circle" style="font-size: 64px; color: #28a745; margin-bottom: 20px;"></i>' +
                        '<h5 style="font-weight: 600; margin-bottom: 15px;">Account Deleted Successfully</h5>' +
                        '<p style="color: #6c757d; margin-bottom: 25px;">Your subscription has been cancelled and all data has been deleted.</p>' +
                        '<p style="color: #6c757d;">Redirecting to homepage...</p>' +
                        '</div></div></div>'
                    );
                    
                    $('body').append(successModal);
                    $('#success-modal').modal({backdrop: 'static', keyboard: false});
                    
                    // Redirect after 3 seconds
                    setTimeout(function() {
                        window.location.href = response.redirect_url || '/';
                    }, 3000);
                } else {
                    alert('Error: ' + (response.message || 'Failed to delete account'));
                    btn.prop('disabled', false).html('<i class="fa fa-trash mr-1"></i> Delete Account Permanently');
                }
            },
            error: function(xhr) {
                var errorMsg = 'An error occurred while deleting your account.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                alert('Error: ' + errorMsg);
                btn.prop('disabled', false).html('<i class="fa fa-trash mr-1"></i> Delete Account Permanently');
            }
        });
    });
</script>
@endpush
