@extends('landlord.layout.main')

@section('content')
<section>
    <div class="container-fluid">
        <h1>Data Metrics</h1>

        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Financial</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Total Revenue (MTD):</strong> JMD {{ number_format($totalRevenueMTD, 2) }}</p>
                        <p><strong>Total Revenue (YTD):</strong> JMD {{ number_format($totalRevenueYTD, 2) }}</p>
                        <p><strong>Coupons Used:</strong> {{ $couponsUsed }}</p>
                        <p><strong>Average Sale Value:</strong> JMD {{ number_format($averageSaleValue, 2) }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Revenue by Plan Tier</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            @foreach($revenueByPlan as $plan)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $plan->name }}
                                    <span class="badge badge-primary badge-pill">JMD {{ number_format($plan->total_revenue, 2) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Tenants</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Total Tenants:</strong> {{ $totalTenants }}</p>
                        <p><strong>Active Tenants:</strong> {{ $activeTenants }}</p>
                        <p><strong>Expired/Suspended Accounts:</strong> {{ $expiredTenants }}</p>
                        <p><strong>New Signups This Week:</strong> {{ $newSignupsThisWeek }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
