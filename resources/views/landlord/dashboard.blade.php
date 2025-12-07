@extends('landlord.layout.main')

@push('custom-css')
<style>
    .card {
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .card-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-bottom: none;
        border-radius: 15px 15px 0 0 !important;
        font-weight: 600;
    }
    .card-title {
        color: #495057;
    }
    .count-title .icon {
        font-size: 2.5rem;
    }
    .count-title .count-number {
        font-size: 1.5rem;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<!-- Alert Section for version upgrade-->
@if (env('USER_VERIFIED'))
    @if(isset($versionUpgradeData['alert_version_upgrade_enable']) && $versionUpgradeData['alert_version_upgrade_enable']==true)
        <div id="alertSection" class="alert not-slide alert-primary alert-dismissible fade show" role="alert">
            <p id="announce"><strong>Announce !!!</strong> A new version {{$versionUpgradeData['demo_version']}} has been released. Please <i><b><a href="{{route('saas-new-release')}}">Click here</a></b></i> to check upgrade details.</p>
            <button type="button" id="closeButtonUpgrade" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
@endif

<section class="dashboard-counts" style="margin-top:0px !important; padding:0px !important;">
    <div class="container-fluid">
        <div class="row">
            <!-- Financial -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Financial</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Total Revenue (MTD):</strong> {{$general_setting->currency}} {{ number_format($totalRevenueMTD, 2) }}</p>
                        <p><strong>Total Revenue (YTD):</strong> {{$general_setting->currency}} {{ number_format($totalRevenueYTD, 2) }}</p>
                        <p><strong>Coupons Used:</strong> {{ $couponsUsed }}</p>
                        <p><strong>Average Sale Value:</strong> {{$general_setting->currency}} {{ number_format($averageSaleValue, 2) }}</p>
                    </div>
                </div>
            </div>

            <!-- Tenants -->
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

            <!-- Revenue by Plan Tier -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Revenue by Plan Tier</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="revenueByPlanChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <!-- Sales Activity -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Sales Activity</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Total Sales Today:</strong> {{$general_setting->currency}} {{ number_format($totalSalesToday, 2) }}</p>
                        <p><strong>Total Transactions Today:</strong> {{ $totalTransactionsToday }}</p>
                        <p><strong>Average Sales per Tenant (This Week):</strong> {{$general_setting->currency}} {{ number_format($averageSalePerTenantThisWeek, 2) }}</p>
                        <hr>
                        <h6>Top 3 Performing Tenants (by Sales)</h6>
                        <ul class="list-group list-group-flush">
                            @forelse($top3Tenants as $tenant)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $tenant['name'] }}
                                    <span class="badge badge-primary badge-pill">{{$general_setting->currency}} {{ number_format($tenant['total_sales'], 2) }}</span>
                                </li>
                            @empty
                                <li class="list-group-item">No sales data available for this week.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Insights -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Insights</h5>
                    </div>
                    <div class="card-body">
                        <h6>Top 5 Product Categories (by Revenue)</h6>
                        <ul class="list-group list-group-flush">
                            @forelse($topCategories as $category => $revenue)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $category }}
                                    <span class="badge badge-primary badge-pill">{{$general_setting->currency}} {{ number_format($revenue, 2) }}</span>
                                </li>
                            @empty
                                <li class="list-group-item">No category data available.</li>
                            @endforelse
                        </ul>
                        <hr>
                        <h6>Top 5 Brands (by Revenue)</h6>
                        <ul class="list-group list-group-flush">
                            @forelse($topBrands as $brand => $revenue)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $brand }}
                                    <span class="badge badge-info badge-pill">{{$general_setting->currency}} {{ number_format($revenue, 2) }}</span>
                                </li>
                            @empty
                                <li class="list-group-item">No brand data available.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <!-- Sales Trend Chart -->
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Sales Trend (Last 7 Days)</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="salesTrendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Revenue by Plan Tier Chart
        const revenueByPlanCtx = document.getElementById('revenueByPlanChart').getContext('2d');
        const revenueByPlanData = @json($revenueByPlan);
        new Chart(revenueByPlanCtx, {
            type: 'pie',
            data: {
                labels: revenueByPlanData.map(item => item.name),
                datasets: [{
                    label: 'Revenue',
                    data: revenueByPlanData.map(item => item.total_revenue),
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)',
                        'rgba(255, 159, 64, 0.7)'
                    ],
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        // Sales Trend Chart
        const salesTrendCtx = document.getElementById('salesTrendChart').getContext('2d');
        const salesTrendData = @json($salesTrend);
        const salesLabels = Object.keys(salesTrendData).map(date => new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }));
        const salesValues = Object.values(salesTrendData);

        new Chart(salesTrendCtx, {
            type: 'line',
            data: {
                labels: salesLabels,
                datasets: [{
                    label: 'Total Sales',
                    data: salesValues,
                    borderColor: 'rgba(75, 192, 192, 1)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    fill: true,
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
</script>
@endpush

