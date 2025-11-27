@extends('backend.layout.main')
@section('content')

<style>
/* Enhanced Dashboard Styling */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-gradient-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}

.bg-gradient-warning {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.bg-gradient-info {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.bg-gradient-danger {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
}

.text-purple {
    color: #19202a !important;
}

.chart-container {
    position: relative;
    margin: auto;
}

.line-chart-example {
    transition: all 0.3s ease;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: none;
}

.line-chart-example:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
}

.card-header.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    border-bottom: none;
    border-radius: 20px 20px 0 0 !important;
}

.badge.badge-light {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.3);
    border-radius: 25px;
    font-weight: 600;
}

.rounded.bg-light {
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
    border-radius: 15px;
    background: linear-gradient(145deg, #ffffff, #f8f9fa) !important;
}

.rounded.bg-light:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    border-color: #dee2e6;
}

.text-center.p-3.rounded.bg-light i {
    transition: all 0.3s ease;
}

.text-center.p-3.rounded.bg-light:hover i {
    transform: scale(1.1);
}

/* Enhanced Report Icon Styles */
.report-icon {
    font-size: 2rem;
    margin-bottom: 0.8rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    width: 4rem;
    height: 4rem;
    color: #fff;
    padding: 0;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
}

.report-icon:hover {
    transform: scale(1.1);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

.report-icon i {
    font-size: 2.5rem;
}

.icon-purchase { 
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
}
.icon-sale { 
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); 
}
.icon-sale-return { 
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); 
    color: #fff; 
}
.icon-purchase-return { 
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); 
}
.icon-profit { 
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); 
}
.icon-expense { 
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); 
}
.icon-income { 
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); 
}
.icon-payroll { 
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
}

/* Enhanced Dashboard Counts - Figma-style clean cards */
.dashboard-counts {
    margin-top: 2rem;
}

.wrapper.count-title {
    background: #ffffff;
    border-radius: 12px;
    padding: 24px 24px 22px;
    text-align: left;
    border: 1px solid #e8e8e9;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    transition: box-shadow 0.2s ease, transform 0.2s ease, border-color 0.2s ease;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
    height: 100%;
}

.wrapper.count-title:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(15, 23, 42, 0.08);
    border-color: #d4d4d8;
}

.wrapper.count-title .count-number {
    font-size: 2.1rem;
    margin-bottom: 0;
    color: #030712;
    font-weight: 500;
}

.wrapper.count-title .name {
    font-size: 0.9rem;
    font-weight: 500;
    color: #161924;
}

.wrapper.count-title img {
    display: none;
}

.metric-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
}

.metric-header .name {
    margin-bottom: 0;
}

.metric-details-btn {
    background: #ffffff;
    border-radius: 999px;
    border: 1px solid #e5e7eb;
    padding: 4px 14px;
    font-size: 0.75rem;
    font-weight: 500;
    color: #030712;
    line-height: 1.2;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.3);
    cursor: pointer;
}

.metric-details-btn:hover {
    background: #f9fafb;
}

/* Figma-inspired generic cards */
.card {
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e8e8e9;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    transition: box-shadow 0.2s ease, transform 0.2s ease, border-color 0.2s ease;
    overflow: hidden;
}

.card:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
    border-color: #d4d4d8;
}

.card-header {
    background: #ffffff;
    border-bottom: 1px solid #e8e8e9;
    padding: 20px;
    font-weight: 500;
    font-size: 16px;
    color: #161924;
}

/* Enhanced Buttons */
.btn {
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.btn-info {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    border: none;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

/* Enhanced Tables */
.table {
    border-radius: 15px;
    overflow: hidden;
}

.table thead th {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: none;
    font-weight: 600;
    color: #495057;
}

.table tbody tr {
    transition: all 0.3s ease;
}

.table tbody tr:hover {
    background: linear-gradient(145deg, #f8f9fa, #ffffff);
    transform: scale(1.01);
}

/* Enhanced Badges */
.badge {
    border-radius: 15px;
    font-weight: 600;
    padding: 0.5rem 1rem;
}

.badge-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.badge-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}

.badge-danger {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
}

.badge-warning {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

/* Enhanced Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.chart-container {
    animation: fadeInUp 0.8s ease-out;
}

.row.mt-4 > div:nth-child(1) { 
    animation: slideInLeft 0.8s ease-out; 
}
.row.mt-4 > div:nth-child(2) { 
    animation: slideInRight 0.8s ease-out; 
}

.dashboard-counts .col-sm-3:nth-child(1) { animation: fadeInUp 0.6s ease-out; }
.dashboard-counts .col-sm-3:nth-child(2) { animation: fadeInUp 0.8s ease-out; }
.dashboard-counts .col-sm-3:nth-child(3) { animation: fadeInUp 1.0s ease-out; }
.dashboard-counts .col-sm-3:nth-child(4) { animation: fadeInUp 1.2s ease-out; }
.dashboard-counts .col-sm-3:nth-child(5) { animation: fadeInUp 1.4s ease-out; }

/* Enhanced Welcome Section */
.brand-text h3 {
    color: #0D141D !important;
    background: unset !important;
    -webkit-background-clip: unset !important;
    -webkit-text-fill-color: unset !important;
    font-size: 1.3rem !important;
    font-weight: 500 !important;
}

.brand-text h3 span {
    color: #667eea;
    font-weight: 800;
}

/* Enhanced Alert */
.alert {
    border-radius: 15px;
    border: none;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.alert-warning {
    background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
    color: #856404;
}

/* Enhanced Filter Toggle */
.filter-toggle {
    background: linear-gradient(145deg, #ffffff, #f8f9fa);
    border-radius: 25px;
    padding: 0.5rem;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.filter-toggle .btn {
    border-radius: 20px;
    margin: 0 0.25rem;
}

/* Enhanced Dropdown */
.dropdown-menu {
    border-radius: 15px;
    border: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    padding: 0.5rem;
}

.dropdown-menu .btn {
    border-radius: 10px;
    margin: 0.25rem 0;
    transition: all 0.3s ease;
}

.dropdown-menu .btn:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    transform: translateX(5px);
}

/* Enhanced Nav Tabs */
.nav-tabs {
    border-bottom: 2px solid #e9ecef;
    border-radius: 15px 15px 0 0;
}

.nav-tabs .nav-link {
    border-radius: 15px 15px 0 0;
    border: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.nav-tabs .nav-link.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
}

.nav-tabs .nav-link:hover {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: none;
}

/* Enhanced Responsive Design */
@media (max-width: 768px) {
    .wrapper.count-title {
        margin-bottom: 1rem;
    }
    
    .brand-text h3 {
        font-size: 1.8rem;
    }
    
    .report-icon {
        width: 3rem;
        height: 3rem;
    }
    
    .report-icon i {
        font-size: 2rem;
    }
}

/* Glassmorphism Effect */
.glass-effect {
    background: rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.18);
}

/* Enhanced Loading States */
.loading-shimmer {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% {
        background-position: 200% 0;
    }
    100% {
        background-position: -200% 0;
    }
}

/* Fix Notification Badge Circle */
nav.navbar .badge.notification-number {
    border-radius: 50% !important;
    min-width: 20px !important;
    height: 20px !important;
    width: auto !important;
    padding: 0.25em 0.6em !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 11px !important;
    line-height: 1.2 !important;
    position: absolute !important;
    top: 7px !important;
    right: 0 !important;
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%) !important;
    color: white !important;
    font-weight: 600 !important;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15) !important;
}

/* Dashboard Numbers, Welcome User */
.count-number {
    color: #000 !important;
}
/* .dashboard-counts .col-sm-3:nth-child(1) .name strong { color: #11998e !important; }
.dashboard-counts .col-sm-3:nth-child(2) .name strong { color: #6c757d !important; }
.dashboard-counts .col-sm-3:nth-child(3) .name strong { color: #11998e !important; }
.dashboard-counts .col-sm-3:nth-child(4) .name strong { color: #fa709a !important; }
.dashboard-counts .col-sm-3:nth-child(5) .name strong { color: #fa709a !important; } */
/* Solid Icon Colors (Custom Mapping) */
.fa-shopping-cart, .fa-money-bill-wave, .fa-dollar-sign, .icon-sale, .icon-profit {
    color: #11998e !important; /* Green for Sales/Net Profit */
}
.fa-arrow-circle-down, .fa-users-cog, .icon-expense, .icon-payroll {
    color: #6c757d !important; /* Grey for Expenses/Payroll */
}
.fa-truck, .fa-boxes, .icon-purchase, .icon-stockcount {
    color: #19202a !important; /* Dark theme for Purchases/Stock Count */
}
.fa-undo, .fa-undo-alt, .dripicons-media-loop, .icon-sale-return, .icon-purchase-return {
    color: #fa709a !important; /* Red for Returns */
}
/* Remove gradients from icons */
.wrapper.count-title .icon i, .fa-shopping-cart, .fa-arrow-circle-down, .fa-money-bill-wave, .fa-undo, .fa-undo-alt, .fa-truck, .fa-box, .fa-credit-card, .fa-dollar-sign, .fa-users-cog, .fa-boxes {
    background: unset !important;
    -webkit-background-clip: unset !important;
    -webkit-text-fill-color: unset !important;
}
</style>

<x-success-message key="message" />
<x-error-message key="not_permitted" />

      @php
        if($general_setting->theme == 'default.css') {
          $color = '#19202a';
          $color_rgba = 'rgba(25, 32, 42, 0.8)';
        }
        elseif($general_setting->theme == 'green.css') {
            $color = '#2ecc71';
            $color_rgba = 'rgba(46, 204, 113, 0.8)';
        }
        elseif($general_setting->theme == 'blue.css') {
            $color = '#3498db';
            $color_rgba = 'rgba(52, 152, 219, 0.8)';
        }
        elseif($general_setting->theme == 'dark.css'){
            $color = '#34495e';
            $color_rgba = 'rgba(52, 73, 94, 0.8)';
        }
      @endphp
      <div class="row">

        <div class="container-fluid">
          @php
            $lims_warehouse_list = App\Models\Warehouse::where('is_active', true)->get();
          @endphp

          @if(!config('database.connections.saleprosaas_landlord') && \Auth::user()->role_id <= 2)
            @if(isset($versionUpgradeData['alert_version_upgrade_enable']) && $versionUpgradeData['alert_version_upgrade_enable']==true)
            <div id="alertSection" class="alert not-slide alert-primary alert-dismissible fade show" role="alert">
                <p id="announce"><strong>Announce !!!</strong> A new version {{$versionUpgradeData['demo_version']}} has been released. Please <i><b><a href="{{route('new-release')}}">Click here</a></b></i> to check upgrade details.</p>
                <button type="button" id="closeButtonUpgrade" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif
          @endif
          
          @if(isset($showQuickSetup) && $showQuickSetup)
          <!-- Quick Setup Section -->
          <div class="col-md-12 mb-4" id="quickSetupSection">
            <div style="padding: 20px; display: flex; justify-content: flex-start; align-items: center; gap: 20px; flex-wrap: wrap;">
              <div style="flex: 1 1 0; min-width: 300px; display: flex; flex-direction: column; gap: 8px;">
                <div style="color: black; font-size: 28px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 33.60px;">
                  Welcome back, {{ explode(' ', Auth::user()->name)[0] }}!
                </div>
                <div style="color: #707070; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 500;">
                  Let's take a moment to assess the current state of your business
                </div>
              </div>
              <div style="width: 300px; min-width: 250px;">
                <div style="height: 48px; padding: 8px 12px; background: white; box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); border-radius: 10px; outline: 1px #E5E7EB solid; display: flex; justify-content: flex-start; align-items: center; gap: 8px;">
                  <i class="fa fa-calendar-alt" style="width: 20px; height: 20px; color: #030712;"></i>
                  <div style="flex: 1; color: #030712; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 400;">
                    Last 7 days
                  </div>
                  <i class="fa fa-chevron-down" style="width: 24px; height: 24px; color: #030712;"></i>
                </div>
              </div>
            </div>
            
            <div id="quickSetupContent" style="padding: 20px; background: #303030; border-radius: 12px; margin-top: 20px;">
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 12px;">
                <div style="flex: 1;">
                  <div style="color: white; font-size: 36px; font-family: 'Geist', sans-serif; font-weight: 500; line-height: 43.2px; margin-bottom: 8px;">
                    Quick-start your store setup process
                  </div>
                  <div style="color: white; font-size: 16px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 24px;">
                    Follow these actionable steps to get your store up and running
                  </div>
                </div>
                <div style="display: flex; gap: 8px; align-items: center;">
                  <a href="javascript:void(0);" onclick="dontShowTutorial()" style="height: 40px; padding: 0 20px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; text-decoration: underline; cursor: pointer;">
                    Don't show me this tutorial again
                  </a>
                  <button id="toggleTutorialBtn" onclick="toggleQuickSetup()" style="height: 40px; padding: 0 20px; background: white; border: 1px solid #E5E7EB; border-radius: 10px; color: #030712; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; cursor: pointer; box-shadow: 0px 1.5px 0.5px rgba(255, 255, 255, 0.30) inset;">
                    Hide Tutorial
                  </button>
                </div>
              </div>
              
              <div id="quickSetupCards">
                <!-- Main Setup Card -->
                <div style="background: white; border: 1px solid #e8e8e9; border-radius: 12px; padding: 20px; margin-bottom: 20px;">
                  <div style="display: flex; gap: 20px; align-items: center; justify-content: space-between;">
                    <div style="display: flex; gap: 8px; align-items: center; flex: 1;">
                      <div style="width: 48px; height: 48px; background: #F3F4F6; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa fa-store" style="font-size: 24px; color: #1C38B1;"></i>
                      </div>
                      <div>
                        <div style="color: #161924; font-size: 18px; font-family: 'Geist', sans-serif; font-weight: 600; line-height: 21.6px; margin-bottom: 8px;">
                          Setup Your Store and POS
                        </div>
                        <div style="color: #707070; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 21px;">
                          You're just 3 steps away from launching your POS dashboard
                        </div>
                      </div>
                    </div>
                    <a href="{{ route('setting.general') }}" style="height: 40px; padding: 0 20px; background: #2D71F8; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; text-decoration: none; box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05);">
                      Setup Store
                    </a>
                  </div>
                </div>
                
                <!-- Action Cards -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                  <!-- Add Product Card -->
                  <div style="background: white; border: 1px solid #e8e8e9; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; gap: 20px;">
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                      <div style="width: 48px; height: 48px; background: #F3F4F6; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 8px;">
                        <i class="fa fa-shopping-bag" style="font-size: 24px; color: #1C38B1;"></i>
                      </div>
                      <div style="color: #161924; font-size: 18px; font-family: 'Geist', sans-serif; font-weight: 600; line-height: 21.6px;">
                        Add Your First Product
                      </div>
                      <div style="color: #707070; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 21px;">
                        Add the main items you sell so you can start using the POS
                      </div>
                    </div>
                    @if(isset($hasProducts) && $hasProducts)
                      <div style="height: 40px; padding: 0 20px; background: #D1D5DC; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; cursor: not-allowed; opacity: 0.6;">
                        Completed
                      </div>
                    @elseif(isset($companyNameFilled) && $companyNameFilled)
                      <a href="{{ url('products') }}" style="height: 40px; padding: 0 20px; background: #2D71F8; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; text-decoration: none; box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05);">
                        Add Product
                      </a>
                    @else
                      <div style="height: 40px; padding: 0 20px; background: #D1D5DC; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; cursor: not-allowed; opacity: 0.6;">
                        Finish Setup to Continue
                      </div>
                    @endif
                  </div>
                  
                  <!-- Add Stock Card -->
                  <div style="background: white; border: 1px solid #e8e8e9; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; gap: 20px;">
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                      <div style="width: 48px; height: 48px; background: #F3F4F6; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 8px;">
                        <i class="fa fa-box-open" style="font-size: 24px; color: #1C38B1;"></i>
                      </div>
                      <div style="color: #161924; font-size: 18px; font-family: 'Geist', sans-serif; font-weight: 600; line-height: 21.6px;">
                        Add Opening Stock
                      </div>
                      <div style="color: #707070; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 21px;">
                        Record current quantities so stock and reports stay accurate
                      </div>
                    </div>
                    @if(isset($hasStock) && $hasStock)
                      <div style="height: 40px; padding: 0 20px; background: #D1D5DC; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; cursor: not-allowed; opacity: 0.6;">
                        Completed
                      </div>
                    @elseif(isset($companyNameFilled) && $companyNameFilled)
                      <a href="{{ url('stock-count') }}" style="height: 40px; padding: 0 20px; background: #2D71F8; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; text-decoration: none; box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05);">
                        Add Stock
                      </a>
                    @else
                      <div style="height: 40px; padding: 0 20px; background: #D1D5DC; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; cursor: not-allowed; opacity: 0.6;">
                        Finish Setup to Continue
                      </div>
                    @endif
                  </div>
                  
                  <!-- Add Staff Card -->
                  <div style="background: white; border: 1px solid #e8e8e9; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; gap: 20px;">
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                      <div style="width: 48px; height: 48px; background: #F3F4F6; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 8px;">
                        <i class="fa fa-users" style="font-size: 24px; color: #1C38B1;"></i>
                      </div>
                      <div style="color: #161924; font-size: 18px; font-family: 'Geist', sans-serif; font-weight: 600; line-height: 21.6px;">
                        Add Staff Member
                      </div>
                      <div style="color: #707070; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 21px;">
                        Give each staff member their own PIN, role for security, and tracking
                      </div>
                    </div>
                    @if(isset($hasStaff) && $hasStaff)
                      <div style="height: 40px; padding: 0 20px; background: #D1D5DC; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; cursor: not-allowed; opacity: 0.6;">
                        Completed
                      </div>
                    @elseif(isset($companyNameFilled) && $companyNameFilled)
                      <a href="{{ url('user') }}" style="height: 40px; padding: 0 20px; background: #2D71F8; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; text-decoration: none; box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05);">
                        Add Staff
                      </a>
                    @else
                      <div style="height: 40px; padding: 0 20px; background: #D1D5DC; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; cursor: not-allowed; opacity: 0.6;">
                        Finish Setup to Continue
                      </div>
                    @endif
                  </div>
                  
                  <!-- Integrate Tools Card -->
                  <div style="background: white; border: 1px solid #e8e8e9; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; gap: 20px;">
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                      <div style="width: 48px; height: 48px; background: #F3F4F6; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 8px;">
                        <i class="fa fa-plug" style="font-size: 24px; color: #1C38B1;"></i>
                      </div>
                      <div style="color: #161924; font-size: 18px; font-family: 'Geist', sans-serif; font-weight: 600; line-height: 21.6px;">
                        Integrate Tools (Optional)
                      </div>
                      <div style="color: #707070; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 400; line-height: 21px;">
                        Connect payments and accounting to reduce manual work
                      </div>
                    </div>
                    @if(isset($hasIntegrations) && $hasIntegrations)
                      <div style="height: 40px; padding: 0 20px; background: #D1D5DC; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; cursor: not-allowed; opacity: 0.6;">
                        Completed
                      </div>
                    @elseif(isset($companyNameFilled) && $companyNameFilled)
                      <a href="{{ url('addon-list') }}" style="height: 40px; padding: 0 20px; background: #2D71F8; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; text-decoration: none; box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05);">
                        Add Integrations
                      </a>
                    @else
                      <div style="height: 40px; padding: 0 20px; background: #D1D5DC; border-radius: 10px; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 500; display: flex; align-items: center; justify-content: center; cursor: not-allowed; opacity: 0.6;">
                        Finish Setup to Continue
                      </div>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
          @endif
          
          <div class="col-md-12" id="welcomeSection" @if(isset($showQuickSetup) && $showQuickSetup && !isset($_COOKIE['quickSetupHidden'])) style="display: none;" @endif>
            <div class="brand-text float-left mt-4">
                <h3 style="text-transform: capitalize;">{{__('db.welcome')}}, <span style="color:#0D141D; font-weight:700;">{{Auth::user()->name}}!</span></h3>
                <p class="text-muted mb-0" style="text-transform: capitalize; font-size: 1.1rem; margin-top: 0.5rem; color:#0D141D;">
                  <!-- <i class="fa fa-calendar-alt mr-2"></i> -->
                  {{date('l, F j, Y')}}
                </p>
            </div>
            @if(in_array('restaurant',explode(',',cache()->get('general_setting')->modules)))
              @if(Auth::user()->role_id > 2 && isset(Auth::user()->service_staff))
                  @php
                    $cooked = DB::table('sales')->where('waiter_id', Auth::user()->id)->where('sale_status', 5)->orWhere('sale_status', 6)->where('sales.created_at', '>=', now()->subDay())->count();
                  @endphp
              @elseif(Auth::user()->role_id <= 2)
                  @php
                    $cooked = DB::table('sales')->where('sale_status', 6)->where('sales.created_at', '>=', now()->subDay())->count();
                  @endphp
              @endif
            @endif
            @if(in_array('restaurant',explode(',',cache()->get('general_setting')->modules)))
            <a href="{{route('kitchen.dashboard')}}">
              <div class="alert alert-warning alert-dismissible text-center mb-2">
                <i class="fa fa-bell mr-2"></i>
                <strong>{{$cooked}} {{__('db.Orders to serve')}}</strong>
              </div>
            </a>
            @endif

            @php
              $revenue_profit_summary = $role_has_permissions_list->where('name', 'revenue_profit_summary')->first();
            @endphp
            @if($revenue_profit_summary)
            <div class="filter-toggle btn-group d-inline-block">
              @if (\Auth::user()->role_id <= 2)
              <select name="warehouse_id" class="selectpicker" id="warehouse_btn" data-live-search="true" data-live-search-style="begins" style="border-radius: 20px; border: 1px solid #e9ecef; padding: 0.5rem 1rem;">
                  <option value="0">{{__('db.All Warehouse')}}</option>
                  @foreach($lims_warehouse_list as $warehouse)
                      <option value="{{$warehouse->id}}">{{$warehouse->name}}</option>
                  @endforeach
              </select>
              @endif

              <div class="dropdown d-inline">
                <button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown" style="border-radius: 20px; margin-left: 0.5rem;">
                  <i class="fa fa-calendar mr-2"></i>
                  {{__('db.Date Range')}}
                </button>
                <div class="dropdown-menu">
                  <button class="btn btn-default date-btn w-100" style="border:none; border-radius: 10px; margin: 0.25rem 0;" data-start_date="{{date('Y-m-d')}}" data-end_date="{{date('Y-m-d')}}">
                    <i class="fa fa-calendar-day mr-2"></i>{{__('db.Today')}}
                  </button>
                  <button class="btn btn-default date-btn w-100" style="border:none; border-radius: 10px; margin: 0.25rem 0;" data-start_date="{{date('Y-m-d', strtotime(' -7 day'))}}" data-end_date="{{date('Y-m-d')}}">
                    <i class="fa fa-calendar-week mr-2"></i>{{__('db.Last 7 Days')}}
                  </button>
                  <button class="btn btn-default date-btn w-100 active" style="border:none; border-radius: 10px; margin: 0.25rem 0;" data-start_date="{{date('Y').'-'.date('m').'-'.'01'}}" data-end_date="{{date('Y-m-d')}}">
                    <i class="fa fa-calendar-alt mr-2"></i>{{__('db.This Month')}}
                  </button>
                  <button class="btn btn-default date-btn w-100" style="border:none; border-radius: 10px; margin: 0.25rem 0;" data-start_date="{{date('Y').'-01'.'-01'}}" data-end_date="{{date('Y').'-12'.'-31'}}">
                    <i class="fa fa-calendar mr-2"></i>{{__('db.This Year')}}
                  </button>
                </div>
              </div>
            </div>
            @endif
          </div>
        </div>
      </div>
      <!-- Counts Section -->
      <section class="dashboard-counts">
        <div class="container-fluid">
          <div class="row">
            @if($revenue_profit_summary)
            <div class="col-md-12 form-group">
              <div class="row" style="justify-content: center;">
                <!-- Row 1 -->
                <div class="col-sm-3">
                  <div class="wrapper count-title">
                    <div class="metric-header">
                        <div class="name"><strong style="color:#11998e">Sales</strong></div>
                      <button type="button" class="metric-details-btn">See Details</button>
                    </div>
                    <div class="count-number revenue-data" style="color:#0D141D;">
                      {{number_format((float)$revenue,$general_setting->decimal, '.', '')}}
                    </div>
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="wrapper count-title">
                    <div class="metric-header">
                        <div class="name"><strong style="color:#6c757d">Expenses</strong></div>
                      <button type="button" class="metric-details-btn">See Details</button>
                    </div>
                    <div class="count-number expense-data" style="color:#0D141D;">
                      {{number_format((float)$expense,$general_setting->decimal, '.', '')}}
                    </div>
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="wrapper count-title">
                    <div class="metric-header">
                        <div class="name"><strong style="color:#6c757d">Payroll</strong></div>
                      <button type="button" class="metric-details-btn">See Details</button>
                    </div>
                    <div class="count-number payroll-data" style="color:#0D141D;">
                      {{ number_format((float)$payroll, $general_setting->decimal, '.', '') }}
                    </div>
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="wrapper count-title">
                    <div class="metric-header">
                        <div class="name"><strong style="color:#11998e">Net Profit</strong></div>
                      <button type="button" class="metric-details-btn">See Details</button>
                    </div>
                    <div class="count-number profit-data" style="color:#0D141D;">
                      {{number_format((float)$profit,$general_setting->decimal, '.', '')}}
                    </div>
                  </div>
                </div>
              </div>
              <div class="row mt-2" style="justify-content: center;">
                <div class="col-sm-3">
                  <div class="wrapper count-title">
                    <div class="metric-header">
                        <div class="name"><strong style="color:#19202a">Purchases</strong></div>
                      <button type="button" class="metric-details-btn">See Details</button>
                    </div>
                    <div class="count-number purchases-data" style="color:#0D141D;">
                      {{ number_format((float)$purchase, $general_setting->decimal, '.', '') }}
                    </div>
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="wrapper count-title">
                    <div class="metric-header">
                        <div class="name"><strong style="color:#fa709a;">Returned Stock</strong></div>
                      <button type="button" class="metric-details-btn">See Details</button>
                    </div>
                    <div class="count-number purchasereturn-data" style="color:#0D141D;">
                      {{number_format((float)$purchase_return,$general_setting->decimal, '.', '')}}
                    </div>
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="wrapper count-title">
                    <div class="metric-header">
                        <div class="name"><strong style="color:#fa709a;">Returned Sales</strong></div>
                      <button type="button" class="metric-details-btn">See Details</button>
                    </div>
                    <div class="count-number salesreturn-data" style="color:#0D141D;">
                      {{number_format((float)$return,$general_setting->decimal, '.', '')}}
                    </div>
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="wrapper count-title">
                    <div class="metric-header">
                        <div class="name"><strong style="color:#19202a">Stock Count</strong></div>
                      <button type="button" class="metric-details-btn">See Details</button>
                    </div>
                    <div class="count-number stockcount-data" style="color:#0D141D;">
                      {{ number_format((float)$stock_count, 0, '.', '') }}
                    </div>
                  </div>
                </div>
              </div>
            </div>
            @endif
            @php
              $cash_flow = $role_has_permissions_list->where('name', 'cash_flow')->first();
            @endphp
            @if($cash_flow)
            <div class="col-md-7 mt-4">
              <div class="card line-chart-example shadow-sm border-0">
                <div class="card-header d-flex align-items-center justify-content-between text-white border-0" style="background: #fff !important; color: #0d141d !important;">
                  <div class="d-flex align-items-center">
                    <i class="fa fa-chart-line mr-2" style="font-size: 1.5rem; color:#11998e;"></i>
                    <h4 class="mb-0 font-weight-bold">Cash Flow Breakdown</h4>
                  </div>
                  <div class="badge badge-light text-primary px-3 py-2">
                    <i class="fa fa-calendar mr-1"></i>
                    Last 6 Months
                  </div>
                </div>
                <div class="card-body p-4">
                  <div class="chart-container position-relative" style="height: 350px;">
                    <canvas id="cashFlow" data-color = "{{$color}}" data-color_rgba = "{{$color_rgba}}" data-recieved = "{{json_encode($payment_recieved)}}" data-sent = "{{json_encode($payment_sent)}}" data-month = "{{json_encode($month)}}" data-purchase = "{{json_encode($yearly_purchase_amount)}}" data-returns = "{{json_encode($returns_data)}}" data-label1="Sales Received" data-label2="Business Expenses" data-label3="Inventory Purchases" data-label4="Customer Refunds"></canvas>
                  </div>
                  <div class="row mt-4">
                    <!-- <div class="col-md-4">
                      <div class="text-center p-4 rounded bg-light" style="border-radius: 15px; transition: all 0.3s ease;">
                        <span class="report-icon icon-purchase" style="margin-bottom: 0.8rem;">
                          <i class="fa fa-shopping-basket"></i>
                        </span>
                        <h6 class="mt-3 mb-2 text-muted" style="font-weight: 600;">Inventory Purchases</h6>
                        <small class="text-purple font-weight-bold" style="font-size: 0.9rem;">Purple</small>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="text-center p-4 rounded bg-light" style="border-radius: 15px; transition: all 0.3s ease;">
                        <span class="report-icon icon-expense" style="margin-bottom: 0.8rem;">
                          <i class="fa fa-arrow-circle-down"></i>
                        </span>
                        <h6 class="mt-3 mb-2 text-muted" style="font-weight: 600;">Business Expenses</h6>
                        <small class="text-secondary font-weight-bold" style="font-size: 0.9rem;">Grey</small>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="text-center p-4 rounded bg-light" style="border-radius: 15px; transition: all 0.3s ease;">
                        <span class="report-icon icon-sale-return" style="margin-bottom: 0.8rem;">
                          <i class="fa fa-undo"></i>
                        </span>
                        <h6 class="mt-3 mb-2 text-muted" style="font-weight: 600;">Customer Refunds</h6>
                        <small class="text-danger font-weight-bold" style="font-size: 0.9rem;">Red</small>
                      </div>
                    </div> -->
                  </div>
                </div>
              </div>
            </div>
            @endif
            @php
              $monthly_summary = $role_has_permissions_list->where('name', 'monthly_summary')->first();
            @endphp
            @if($monthly_summary)
            <div class="col-md-5 mt-4">
              <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between text-white border-0" style="background: #fff !important; color: #0d141d !important;">
                  <div class="d-flex align-items-center">
                    <i class="fa fa-chart-pie mr-2" style="font-size: 1.5rem;"></i>
                    <h4 class="mb-0 font-weight-bold">Sales vs Expenses</h4>
                  </div>
                </div>
                <div class="pie-chart mb-2">
                    <canvas id="transactionChart" data-color = "{{$color}}" data-color_rgba = "{{$color_rgba}}" data-revenue="{{$revenue}}" data-expense="{{$expense + $payroll}}" data-purchase="{{$purchase}}" data-label2="Sales" data-label3="Business Expenses" data-label4="Purchases" width="100" height="95"> </canvas>
                </div>
              </div>
            </div>
            @endif
          </div>
        </div>

        <div class="container-fluid">
          <div class="row">
            @php
              $yearly_report = $role_has_permissions_list->where('name', 'yearly_report')->first();
            @endphp
            @if($yearly_report)
            <div class="col-md-12">
              <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between text-white border-0" style="background: #fff !important; color: #0d141d !important;">
                  <div class="d-flex align-items-center">
                    <i class="fa fa-chart-area mr-2" style="font-size: 1.5rem; color: #fff;"></i>
                    <h4 class="mb-0 font-weight-bold">{{__('db.yearly report')}}</h4>
                  </div>
                </div>
                <div class="card-body" style="padding: 2rem;">
                  <canvas id="saleChart" data-sale_chart_value = "{{json_encode($yearly_sale_amount)}}" data-purchase_chart_value = "{{json_encode($yearly_purchase_amount)}}" data-label1="Purchased" data-label2="Sold"></canvas>
                </div>
              </div>
            </div>
            @endif
            <div class="col-md-7">
              <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between text-white border-0" style="background: #fff !important; color: #0d141d !important;">
                  <div class="d-flex align-items-center">
                    <i class="fa fa-clock mr-2" style="font-size: 1.5rem;"></i>
                    <h4 class="mb-0 font-weight-bold">Recent Transactions</h4>
                  </div>
                  <div class="badge badge-light text-primary px-3 py-2">
                    <i class="fa fa-star mr-1"></i>
                    Recent 5
                  </div>
                </div>
                <ul class="nav nav-tabs" role="tablist" style="padding: 0 1.5rem; margin-top: 1rem;">
                  <li class="nav-item">
                    <a class="nav-link active" href="#sale-latest" role="tab" data-toggle="tab">
                      <i class="fa fa-shopping-cart mr-2"></i>Sales
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="#purchase-latest" role="tab" data-toggle="tab">
                      <i class="fa fa-truck mr-2"></i>Purchases
                    </a>
                  </li>
                  <!-- <li class="nav-item">
                    <a class="nav-link" href="#quotation-latest" role="tab" data-toggle="tab">
                      <i class="fa fa-file-invoice mr-2"></i>{{__('db.Quotation')}}
                    </a>
                  </li> -->
                  <li class="nav-item">
                    <a class="nav-link" href="#payment-latest" role="tab" data-toggle="tab">
                      <i class="fa fa-credit-card mr-2"></i>Payments
                    </a>
                  </li>
                </ul>

                <div class="tab-content">
                  <div role="tabpanel" class="tab-pane fade show active" id="sale-latest">
                      <div class="table-responsive">
                        <table id="recent-sale" class="table">
                          <thead>
                            <tr>
                              <th>{{__('db.date')}}</th>
                              <th>{{__('db.reference')}}</th>
                              <th>{{__('db.customer')}}</th>
                              <th>{{__('db.status')}}</th>
                              <th>Sales ($)</th>
                            </tr>
                          </thead>
                          <tbody>

                          </tbody>
                        </table>
                      </div>
                  </div>
                  <div role="tabpanel" class="tab-pane fade" id="purchase-latest">
                      <div class="table-responsive">
                        <table id="recent-purchase" class="table">
                          <thead>
                            <tr>
                              <th>{{__('db.date')}}</th>
                              <th>{{__('db.reference')}}</th>
                              <th>{{__('db.Supplier')}}</th>
                              <th>{{__('db.status')}}</th>
                              <th>Purchases ($)</th>
                            </tr>
                          </thead>
                          <tbody>

                          </tbody>
                        </table>
                      </div>
                  </div>
                  <div role="tabpanel" class="tab-pane fade" id="quotation-latest">
                      <div class="table-responsive">
                        <table id="recent-quotation" class="table">
                          <thead>
                            <tr>
                              <th>{{__('db.date')}}</th>
                              <th>{{__('db.reference')}}</th>
                              <th>{{__('db.customer')}}</th>
                              <th>{{__('db.status')}}</th>
                              <th>{{__('db.grand total')}}</th>
                            </tr>
                          </thead>
                          <tbody>
                          </tbody>
                        </table>
                      </div>
                  </div>
                  <div role="tabpanel" class="tab-pane fade" id="payment-latest">
                      <div class="table-responsive">
                        <table id="recent-payment" class="table">
                          <thead>
                            <tr>
                              <th>{{__('db.date')}}</th>
                              <th>{{__('db.reference')}}</th>
                              <th>{{__('db.Amount')}}</th>
                              <th>{{__('db.Paid By')}}</th>
                            </tr>
                          </thead>
                          <tbody>
                          </tbody>
                        </table>
                      </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-5">
              <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between text-white border-0" style="background: #fff !important; color: #0d141d !important;">
                  <div class="d-flex align-items-center">
                    <i class="fa fa-crown mr-2" style="font-size: 1.5rem; color: #ffd700;"></i>
                    <h4 class="mb-0 font-weight-bold">Top Seller - {{date('F')}}</h4>
                  </div>
                  <div class="badge badge-light text-primary px-3 py-2">
                    <i class="fa fa-trophy mr-1"></i>
                    {{__('db.top')}} 5
                  </div>
                </div>
                <div class="table-responsive">
                    <table id="monthly-best-selling-qty" class="table">
                      <thead>
                        <tr>
                          <th style="border-top: none; font-weight: 600; color: #495057;">
                            <i class="fa fa-box mr-2"></i>{{__('db.Product Details')}}
                          </th>
                          <th style="border-top: none; font-weight: 600; color: #495057; text-align: center;">
                            <i class="fa fa-sort-numeric-up mr-2"></i>{{__('db.qty')}}
                          </th>
                        </tr>
                      </thead>
                      <tbody>

                      </tbody>
                    </table>
                  </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between text-white border-0" style="background: #fff !important; color: #0d141d !important;">
                  <div class="d-flex align-items-center">
                    <i class="fa fa-chart-bar mr-2" style="font-size: 1.5rem;"></i>
                    <h4 class="mb-0 font-weight-bold">Top Products – {{date('Y')}} (by Qty)</h4>
                  </div>
                  <div class="badge badge-light text-primary px-3 py-2">
                    <i class="fa fa-medal mr-1"></i>
                    {{__('db.top')}} 5
                  </div>
                </div>
                <div class="table-responsive">
                    <table id="yearly-best-selling-qty" class="table">
                      <thead>
                        <tr>
                          <th style="border-top: none; font-weight: 600; color: #495057;">
                            <i class="fa fa-box mr-2"></i>{{__('db.Product Details')}}
                          </th>
                          <th style="border-top: none; font-weight: 600; color: #495057; text-align: center;">
                            <i class="fa fa-sort-numeric-up mr-2"></i>{{__('db.qty')}}
                          </th>
                        </tr>
                      </thead>
                      <tbody>

                      </tbody>
                    </table>
                  </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between text-white border-0" style="background: #fff !important; color: #0d141d !important;">
                  <div class="d-flex align-items-center">
                    <i class="fa fa-dollar-sign mr-2" style="font-size: 1.5rem; color: #28a745;"></i>
                    <h4 class="mb-0 font-weight-bold">Top Products – {{date('Y')}} (By Sales)</h4>
                  </div>
                  <div class="badge badge-light text-primary px-3 py-2">
                    <i class="fa fa-star mr-1"></i>
                    {{__('db.top')}} 5
                  </div>
                </div>
                <div class="table-responsive">
                    <table id="yearly-best-selling-price" class="table">
                      <thead>
                        <tr>
                          <th style="border-top: none; font-weight: 600; color: #495057;">
                            <i class="fa fa-box mr-2"></i>{{__('db.Product Details')}}
                          </th>
                          <th style="border-top: none; font-weight: 600; color: #495057; text-align: center;">
                            <i class="fa fa-dollar-sign mr-2"></i>{{__('db.grand total')}}
                          </th>
                        </tr>
                      </thead>
                      <tbody>

                      </tbody>
                    </table>
                  </div>
              </div>
            </div>
          </div>
        </div>
      </section>


@endsection

@push('scripts')
<script type="text/javascript">
    // Helper to format numbers with commas and decimals
    function formatPriceWithCommas(value, decimals, showCurrency = true) {
        if (isNaN(value) || value === null || value === undefined) return showCurrency ? '$0' : '0';
        var num = parseFloat(value);
        var absNum = Math.abs(num);
        var formatted = Number.isInteger(absNum)
            ? absNum.toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 })
            : absNum.toLocaleString('en-US', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
        return (num < 0 ? '-' : '') + (showCurrency ? '$' : '') + formatted;
    }

    $(document).ready(function(){
      $.ajax({
        url: '{{url("/yearly-best-selling-price")}}',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            var url = '{{url("/images/product")}}';
            data.forEach(function(item){
              if(item.product_images)
                var images = item.product_images.split(',');
              else
                var images = ['zummXD2dvAtI.png'];
              $('#yearly-best-selling-price').find('tbody').append('<tr><td><div class="d-flex align-items-center"><img src="'+url+'/'+images[0]+'" width="30" height="25" class="ml-3 mr-3"> '+item.product_name+' ['+item.product_code+']</div></td><td>'+formatPriceWithCommas(item.total_price, {{$general_setting->decimal}})+'</td></tr>');
            })
        }
      });
    });

    $(document).ready(function(){
      $.ajax({
        url: '{{url("/yearly-best-selling-qty")}}',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            var url = '{{url("/images/product")}}';
            data.forEach(function(item){
              if(item.product_images)
                var images = item.product_images.split(',');
              else
                var images = ['zummXD2dvAtI.png'];
              $('#yearly-best-selling-qty').find('tbody').append('<tr><td><div class="d-flex align-items-center"><img src="'+url+'/'+images[0]+'" width="30" height="25" class="ml-3 mr-3"> '+item.product_name+' ['+item.product_code+']</div></td><td>'+item.sold_qty+'</td></tr>');
            })
        }
      });
    });

    $(document).ready(function(){
      $.ajax({
        url: '{{url("/monthly-best-selling-qty")}}',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            var url = '{{url("/images/product")}}';
            data.forEach(function(item){
              if(item.product_images)
                var images = item.product_images.split(',');
              else
                var images = ['zummXD2dvAtI.png'];
              $('#monthly-best-selling-qty').find('tbody').append('<tr><td><div class="d-flex align-items-center"><img src="'+url+'/'+images[0]+'" width="30" height="25" class="ml-3 mr-3"> '+item.product_name+' ['+item.product_code+']</div></td><td>'+item.sold_qty+'</td></tr>');
            })
        }
      });
    });

    $(document).ready(function(){
      $.ajax({
        url: '{{url("/recent-sale")}}',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            if(data && Array.isArray(data)) {
              data.forEach(function(item){
                if(item && item.created_at) {
                  var sale_date = dateFormat(item.created_at.split('T')[0], '{{$general_setting->date_format}}')
                  if(item.sale_status == 1){
                    var status = '<div class="badge badge-success">{{__("db.Completed")}}</div>';
                  } else if(item.sale_status == 2) {
                    var status = '<div class="badge badge-danger">{{__("db.Pending")}}</div>';
                  } else {
                    var status = '<div class="badge badge-warning">Hold</div>';
                  }
                  $('#recent-sale').find('tbody').append('<tr><td>'+sale_date+'</td><td>'+item.reference_no+'</td><td>'+item.name+'</td><td>'+status+'</td><td>'+formatPriceWithCommas(item.grand_total, {{$general_setting->decimal}})+'</td></tr>');
                }
              })
            }
        }
      });
    });

    $(document).ready(function(){
      $.ajax({
        url: '{{url("/recent-purchase")}}',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            if(data && Array.isArray(data)) {
              data.forEach(function(item){
                if(item && item.created_at) {
                  var payment_date = dateFormat(item.created_at.split('T')[0], '{{$general_setting->date_format}}')
                  if(item.status == 1){
                    var status = '<div class="badge badge-success">{{__("db.Recieved")}}</div>';
                  }
                  else if(item.status == 2) {
                    var status = '<div class="badge badge-danger">{{__("db.Partial")}}</div>';
                  }
                  else if(item.status == 3) {
                    var status = '<div class="badge badge-danger">{{__("db.Pending")}}</div>';
                  }
                  else {
                    var status = '<div class="badge badge-warning">Hold</div>';
                  }
                  $('#recent-purchase').find('tbody').append('<tr><td>'+payment_date+'</td><td>'+item.reference_no+'</td><td>'+item.name+'</td><td>'+status+'</td><td>'+formatPriceWithCommas(item.grand_total, {{$general_setting->decimal}})+'</td></tr>');
                }
              })
            }
        }
      });
    });

    $(document).ready(function(){
      $.ajax({
        url: '{{url("/recent-quotation")}}',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            if(data && Array.isArray(data)) {
              data.forEach(function(item){
                if(item && item.created_at) {
                  var quotation_date = dateFormat(item.created_at.split('T')[0], '{{$general_setting->date_format}}')
                  if(item.quotation_status == 1){
                    var status = '<div class="badge badge-success">{{__("db.Pending")}}</div>';
                  }
                  else if(item.quotation_status == 2) {
                    var status = '<div class="badge badge-danger">{{__("db.Sent")}}</div>';
                  }
                  $('#recent-quotation').find('tbody').append('<tr><td>'+quotation_date+'</td><td>'+item.reference_no+'</td><td>'+item.name+'</td><td>'+status+'</td><td>'+formatPriceWithCommas(item.grand_total, {{$general_setting->decimal}})+'</td></tr>');
                }
              })
            }
        }
      });
    });

    $(document).ready(function(){
      $.ajax({
        url: '{{url("/recent-payment")}}',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            if(data && Array.isArray(data)) {
              data.forEach(function(item){
                if(item && item.created_at) {
                  var payment_date = dateFormat(item.created_at.split('T')[0], '{{$general_setting->date_format}}')
                  $('#recent-payment').find('tbody').append('<tr><td>'+payment_date+'</td><td>'+item.payment_reference+'</td><td>'+formatPriceWithCommas(item.amount, {{$general_setting->decimal}})+'</td><td>'+item.paying_method+'</td></tr>');
                }
              })
            }
        }
      });
    });

    function dateFormat(inputDate, format) {
        const date = new Date(inputDate);
        //extract the parts of the date
        const day = date.getDate();
        const month = date.getMonth() + 1;
        const year = date.getFullYear();
        //replace the month
        format = format.replace("m", month.toString().padStart(2,"0"));
        //replace the year
        format = format.replace("Y", year.toString());
        //replace the day
        format = format.replace("d", day.toString().padStart(2,"0"));
        return format;
    }


    $(document).ready(function(){
      $.ajax({
        url: '{{url("/")}}',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            $('#userShowModal').modal('show');
            $('#user-id').text(data.id);
            $('#user-name').text(data.name);
            $('#user-email').text(data.email);
        }
      });
    })
    // Show and hide color-switcher
    $(".color-switcher .switcher-button").on('click', function() {
        $(".color-switcher").toggleClass("show-color-switcher", "hide-color-switcher", 300);
    });

    // Color Skins
    $('a.color').on('click', function() {
        /*var title = $(this).attr('title');
        $('#style-colors').attr('href', 'css/skin-' + title + '.css');
        return false;*/
        $.get('setting/general_setting/change-theme/' + $(this).data('color'), function(data) {
        });
        var style_link= $('#custom-style').attr('href').replace(/([^-]*)$/, $(this).data('color') );
        $('#custom-style').attr('href', style_link);
    });

    $(".date-btn").on("click", function() {
        $(".date-btn").removeClass("active");
        $(this).addClass("active");
        var start_date = $(this).data('start_date');
        var end_date = $(this).data('end_date');
        var warehouse_id = $("#warehouse_btn").val();
        $.get('dashboard-filter/' + start_date + '/' + end_date + '/' + warehouse_id, function(data) {
            dashboardFilter(data);
        });
    });

    $("#warehouse_btn").on("change", function() {
        var warehouse_id = $(this).val();
        var start_date = $('.date-btn.active').data('start_date');
        var end_date = $('.date-btn.active').data('end_date');
        //console.log(start_date);
        //console.log(end_date);
        $.get('dashboard-filter/' + start_date + '/' + end_date + '/' + warehouse_id, function(data) {
            dashboardFilter(data);
        });
    });

    function dashboardFilter(data){
        $('.revenue-data').hide();
        $('.revenue-data').html(formatPriceWithCommas(parseFloat(data[0]), {{$general_setting->decimal}}));
        $('.revenue-data').show(500);

        $('.salesreturn-data').hide();
        $('.salesreturn-data').html(formatPriceWithCommas(parseFloat(data[1]), {{$general_setting->decimal}}));
        $('.salesreturn-data').show(500);

        $('.profit-data').hide();
        $('.profit-data').html(formatPriceWithCommas(parseFloat(data[2]), {{$general_setting->decimal}}));
        $('.profit-data').show(500);

        $('.purchasereturn-data').hide();
        $('.purchasereturn-data').html(formatPriceWithCommas(parseFloat(data[3]), {{$general_setting->decimal}}));
        $('.purchasereturn-data').show(500);

        $('.purchases-data').hide();
        $('.purchases-data').html(formatPriceWithCommas(parseFloat(data[4]), {{$general_setting->decimal}}));
        $('.purchases-data').show(500);

        $('.payroll-data').hide();
        $('.payroll-data').html(formatPriceWithCommas(parseFloat(data[5]), {{$general_setting->decimal}}));
        $('.payroll-data').show(500);

        $('.stockcount-data').hide();
        $('.stockcount-data').html(formatPriceWithCommas(parseFloat(data[6]), 0, false));
        $('.stockcount-data').show(500);

        $('.return-data').hide();
        $('.return-data').html(formatPriceWithCommas(parseFloat(data[1]), {{$general_setting->decimal}}));
        $('.return-data').show(500);
    }

    $(document).ready(function(){
        // Format static PHP-rendered values with commas and $ on page load
        $('.revenue-data, .profit-data, .salesreturn-data, .purchasereturn-data, .purchases-data, .payroll-data, .expense-data').each(function(){
            var val = $(this).text().replace(/,/g, '').replace('$','');
            if(!isNaN(val) && val !== '') {
                $(this).text(formatPriceWithCommas(parseFloat(val), {{$general_setting->decimal}}));
            }
        });
        $('.stockcount-data').each(function(){
            var val = $(this).text().replace(/,/g, '');
            if(!isNaN(val) && val !== '') {
                $(this).text(formatPriceWithCommas(parseFloat(val), 0, false));
            }
        });
    });
    
    var isQuickSetupCollapsed = false;
    
    function toggleQuickSetup() {
        var quickSetupContent = document.getElementById('quickSetupContent');
        var quickSetupCards = document.getElementById('quickSetupCards');
        var toggleBtn = document.getElementById('toggleTutorialBtn');
        
        if (quickSetupContent && quickSetupCards && toggleBtn) {
            if (isQuickSetupCollapsed) {
                // Expand
                quickSetupCards.style.display = 'block';
                toggleBtn.textContent = 'Hide Tutorial';
                isQuickSetupCollapsed = false;
                localStorage.removeItem('quickSetupCollapsed');
            } else {
                // Collapse
                quickSetupCards.style.display = 'none';
                toggleBtn.textContent = 'Show Tutorial';
                isQuickSetupCollapsed = true;
                localStorage.setItem('quickSetupCollapsed', 'true');
            }
        }
    }
    
    function dontShowTutorial() {
        var quickSetupSection = document.getElementById('quickSetupSection');
        if (quickSetupSection) {
            quickSetupSection.style.display = 'none';
        }
        // Show the welcome message
        var welcomeSection = document.getElementById('welcomeSection');
        if (welcomeSection) {
            welcomeSection.style.display = 'block';
        }
        // Store in localStorage to persist across page loads
        localStorage.setItem('quickSetupHidden', 'true');
    }
    
    // Check if quick setup was previously hidden or collapsed
    $(document).ready(function() {
        if (localStorage.getItem('quickSetupHidden') === 'true') {
            var quickSetupSection = document.getElementById('quickSetupSection');
            if (quickSetupSection) {
                quickSetupSection.style.display = 'none';
            }
            // Show the welcome message
            var welcomeSection = document.getElementById('welcomeSection');
            if (welcomeSection) {
                welcomeSection.style.display = 'block';
            }
        } else if (localStorage.getItem('quickSetupCollapsed') === 'true') {
            var quickSetupCards = document.getElementById('quickSetupCards');
            var toggleBtn = document.getElementById('toggleTutorialBtn');
            if (quickSetupCards && toggleBtn) {
                quickSetupCards.style.display = 'none';
                toggleBtn.textContent = 'Show Tutorial';
                isQuickSetupCollapsed = true;
            }
        }
    });
</script>
@endpush
