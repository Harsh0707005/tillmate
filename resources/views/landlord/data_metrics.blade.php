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
                        <canvas id="revenueByPlanChart"></canvas>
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

        <div class="row mt-4">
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
