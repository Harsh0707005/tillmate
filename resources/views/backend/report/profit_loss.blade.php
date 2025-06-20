@extends('backend.layout.main')
@section('content')
<style>
    .report-section-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        letter-spacing: 1px;
        color: #4a4a4a;
        text-align: center;
    }
    .report-card {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 4px 24px rgba(44,62,80,0.08), 0 1.5px 4px rgba(44,62,80,0.03);
        transition: box-shadow 0.2s;
        margin-bottom: 2rem;
    }
    .report-card:hover {
        box-shadow: 0 8px 32px rgba(44,62,80,0.16), 0 3px 8px rgba(44,62,80,0.06);
    }
    .report-card .card-body {
        padding: 2rem 1.5rem 1.5rem 1.5rem;
    }
    .report-icon {
        font-size: 2.2rem;
        margin-bottom: 0.5rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        width: 3.5rem;
        height: 3.5rem;
        color: #fff;
        padding: 0;
    }
    .icon-purchase { background: #6c63ff; }
    .icon-sale { background: #00b894; }
    .icon-sale-return { background: #fdcb6e; color: #fff; }
    .icon-purchase-return { background: #0984e3; }
    .icon-profit { background: #00b894; }
    .icon-expense { background: #d63031; }
    .icon-income { background: #00b894; }
    .icon-payroll { background: #636e72; }
    .report-metric-label {
        font-size: 1.1rem;
        font-weight: 500;
        color: #636e72;
    }
    .report-metric-value {
        font-size: 1.4rem;
        font-weight: 700;
        color: #222f3e;
    }
    .net-profit {
        color: #00b894;
    }
    .net-loss {
        color: #d63031;
    }
    @media (max-width: 767.98px) {
        .report-card .card-body { padding: 1.2rem 0.7rem; }
        .report-section-title { font-size: 1.2rem; }
    }
</style>
<section>
    <div class="report-section-title">{{__('db.Summary Report')}}</div>
    {!! Form::open(['route' => 'report.profitLoss', 'method' => 'post']) !!}
    <div class="container-fluid mb-4">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="form-group mb-0">
                    <label class="d-tc mt-2"><strong>{{__('db.Choose Your Date')}}</strong></label>
                    <div class="d-tc">
                        <div class="input-group">
                            <input type="text" class="daterangepicker-field form-control" value="{{$start_date}} To {{$end_date}}" required />
                            <input type="hidden" name="start_date" value="{{$start_date}}" />
                            <input type="hidden" name="end_date" value="{{$end_date}}" />
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">{{__('db.submit')}}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{Form::close()}}
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6 col-lg-3">
                <div class="card report-card">
                    <div class="card-body text-center">
                        <span class="report-icon icon-purchase"><i class="fa fa-heart"></i></span>
                        <div class="report-metric-label">Purchases</div>
                        <div class="report-metric-value">{{number_format((float)$purchase[0]->grand_total, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted mt-2">{{__('db.Purchase')}}: {{$total_purchase}}</div>
                        <div class="small text-muted">{{__('db.Paid')}}: {{number_format((float)$purchase[0]->paid_amount, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted">{{__('db.Tax')}}: {{number_format((float)$purchase[0]->tax, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted">{{__('db.Discount')}}: {{number_format((float)$purchase[0]->discount, $general_setting->decimal, '.', '')}}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card report-card">
                    <div class="card-body text-center">
                        <span class="report-icon icon-sale"><i class="fa fa-shopping-cart"></i></span>
                        <div class="report-metric-label">Sales</div>
                        <div class="report-metric-value">{{number_format((float)$sale[0]->grand_total, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted mt-2">{{__('db.Sale')}}: {{$total_sale}}</div>
                        <div class="small text-muted">{{__('db.Paid')}}: {{number_format((float)$sale[0]->paid_amount, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted">{{__('db.Tax')}}: {{number_format((float)$sale[0]->tax, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted">{{__('db.Discount')}}: {{number_format((float)$sale[0]->discount, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted">{{__('db.Shipping Cost')}}: {{number_format((float)$sale[0]->shipping_cost, $general_setting->decimal, '.', '')}}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card report-card">
                    <div class="card-body text-center">
                        <span class="report-icon icon-sale-return"><i class="fa fa-undo"></i></span>
                        <div class="report-metric-label">Returned Sales</div>
                        <div class="report-metric-value">{{number_format((float)$return[0]->grand_total, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted mt-2">Returns: {{$total_return}}</div>
                        <div class="small text-muted">{{__('db.Tax')}}: {{number_format((float)$return[0]->tax, $general_setting->decimal, '.', '')}}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card report-card">
                    <div class="card-body text-center">
                        <span class="report-icon icon-purchase-return"><i class="fa fa-undo-alt dripicons-media-loop"></i></span>
                        <div class="report-metric-label">Returned Stock</div>
                        <div class="report-metric-value">{{number_format((float)$purchase_return[0]->grand_total, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted mt-2">Returns: {{$total_purchase_return}}</div>
                        <div class="small text-muted">{{__('db.Tax')}}: {{number_format((float)$purchase_return[0]->tax, $general_setting->decimal, '.', '')}}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-lg-6 mx-auto">
                <div class="card report-card">
                    <div class="card-body text-center">
                        <span class="report-icon icon-profit"><i class="fa fa-money-bill-wave fa-dollar"></i></span>
                        <div class="report-metric-label">Net Profit / Loss</div>
                        <div class="report-metric-value {{(($sale[0]->grand_total-$sale[0]->shipping_cost-$sale[0]->tax) - ($product_cost-$product_tax) - ($return[0]->grand_total-$return[0]->tax) + ($purchase_return[0]->grand_total-$purchase_return[0]->tax) - $expense + $income) >= 0 ? 'net-profit' : 'net-loss'}}">
                            {{number_format((float)(($sale[0]->grand_total-$sale[0]->shipping_cost-$sale[0]->tax) - ($product_cost-$product_tax) - ($return[0]->grand_total-$return[0]->tax) + ($purchase_return[0]->grand_total-$purchase_return[0]->tax) - $expense + $income), $general_setting->decimal, '.', '')}}
                        </div>
                        <div class="small text-muted mt-2">
                            ({{__('db.Sale')}} {{number_format((float)($sale[0]->grand_total), $general_setting->decimal, '.', '')}} - {{__('db.Shipping Cost')}} {{number_format((float)($sale[0]->shipping_cost), $general_setting->decimal, '.', '')}}) - {{__('db.Tax')}} {{number_format((float)($sale[0]->tax), $general_setting->decimal, '.', '')}}) - ({{__('db.Product Cost')}} {{number_format((float)($product_cost), $general_setting->decimal, '.', '')}} - {{__('db.Tax')}} {{number_format((float)($product_tax), $general_setting->decimal, '.', '')}}) - ("Returns" {{number_format((float)($return[0]->grand_total), $general_setting->decimal, '.', '')}} - {{__('db.Tax')}} {{number_format((float)($return[0]->tax), $general_setting->decimal, '.', '')}}) + ({{__('db.Purchase Return')}} {{number_format((float)($purchase_return[0]->grand_total), $general_setting->decimal, '.', '')}} - {{__('db.Tax')}} {{number_format((float)($purchase_return[0]->tax), $general_setting->decimal, '.', '')}}) - ({{__('db.Expense')}} {{number_format((float)($expense), $general_setting->decimal, '.', '')}}) + ({{__('db.Income')}} {{number_format((float)($income), $general_setting->decimal, '.', '')}})
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="card report-card">
                    <div class="card-body text-center">
                        <span class="report-icon icon-expense"><i class="fa fa-arrow-circle-down"></i></span>
                        <div class="report-metric-label">Expenses</div>
                        <div class="report-metric-value">{{number_format((float)$expense, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted mt-2">{{__('db.Expense')}}: {{$total_expense}}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card report-card">
                    <div class="card-body text-center">
                        <span class="report-icon icon-income"><i class="fa fa-arrow-circle-up"></i></span>
                        <div class="report-metric-label">Income</div>
                        <div class="report-metric-value">{{number_format((float)$income, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted mt-2">{{__('db.Income')}}: {{$total_income}}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card report-card">
                    <div class="card-body text-center">
                        <span class="report-icon icon-payroll"><i class="fa fa-users"></i></span>
                        <div class="report-metric-label">Payroll</div>
                        <div class="report-metric-value">{{number_format((float)$payroll, $general_setting->decimal, '.', '')}}</div>
                        <div class="small text-muted mt-2">{{__('db.Payroll')}}: {{$total_payroll}}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script type="text/javascript">
    $("ul#report").siblings('a').attr('aria-expanded','true');
    $("ul#report").addClass("show");
    $("ul#report #profit-loss-report-menu").addClass("active");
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
</script>
@endpush
