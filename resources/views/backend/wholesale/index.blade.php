@extends('backend.layout.main')

@section('content')

@php
    // Capture session messages before any component consumes them
    // Use pull() to get and remove, or get() if we want to keep it for the component
    $wholesaleSuccessMsg = session()->pull('message', null);
    $wholesaleErrorMsg = session()->pull('error', null);
@endphp

<style>
    .wholesale-marketplace {
        background: #fff;
        border-radius: 12px;
        padding: 0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    
    .wholesale-header {
        padding: 20px;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .wholesale-title {
        font-family: 'Geist', 'Geist Sans Variable', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: 500;
        font-size: 28px;
        line-height: 1.2;
        color: #000000;
        letter-spacing: -0.56px;
        margin: 0;
    }
    
    .wholesale-tabs-section {
        padding: 20px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }
    
    .wholesale-tabs {
        background: #f3f4f6;
        border-radius: 8px;
        padding: 4px;
        display: inline-flex;
        gap: 8px;
    }
    
    .wholesale-tab {
        padding: 8px 12px;
        border-radius: 6px;
        font-family: 'Geist', sans-serif;
        font-size: 14px;
        font-weight: 400;
        line-height: 1;
        color: #303030;
        background: transparent;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        opacity: 0.8;
    }
    
    .wholesale-tab.active {
        background: #fff;
        border: 1px solid #f5f5f5;
        opacity: 1;
        font-weight: 400;
    }
    
    .wholesale-tab:hover {
        opacity: 1;
    }
    
    .wholesale-search-section {
        display: flex;
        gap: 16px;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .wholesale-search-input {
        width: 320px;
        height: 40px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 8px 12px;
        font-family: 'Geist', sans-serif;
        font-size: 16px;
        color: #6a7282;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .wholesale-search-input input {
        border: none;
        outline: none;
        flex: 1;
        font-family: 'Geist', sans-serif;
        font-size: 16px;
        color: #6a7282;
        background: transparent;
    }
    
    .wholesale-search-input input::placeholder {
        color: #6a7282;
    }
    
    /* Wrapper keeps the control aligned with search input */
    .wholesale-country-select-wrapper {
        width: 240px;
        height: 40px;
        display: flex;
        align-items: center;
    }

    /*
     * IMPORTANT:
     * Bootstrap-select copies the select's class onto its wrapper:
     *   <div class="btn-group bootstrap-select wholesale-country-select ...">
     * If we style `.wholesale-country-select` broadly, we end up with a "double"
     * component (wrapper + button both styled). So we scope native styles to the
     * actual <select>.
     */
    select.wholesale-country-select {
        width: 100%;
        height: 40px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 8px 12px;
        padding-right: 12px;
        font-family: 'Geist', sans-serif;
        font-size: 14px;
        color: #000000;
        background: #fff;
        cursor: pointer;
        outline: none;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: none;
    }

    select.wholesale-country-select:hover {
        border-color: #d1d5db;
    }

    select.wholesale-country-select:focus {
        border-color: #9ca3af;
        box-shadow: 0 0 0 3px rgba(229, 231, 235, 0.5);
    }
    
    /* Override Bootstrap Select styling if it's being initialized */
    .wholesale-country-select.bootstrap-select .btn,
    .bootstrap-select.wholesale-country-select .btn {
        width: 240px;
        height: 40px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 8px 12px;
        font-family: 'Geist', sans-serif;
        font-size: 14px;
        color: #000000;
        background: #fff !important;
        box-shadow: none;
        outline: none;
    }
    
    .wholesale-country-select.bootstrap-select .btn:hover,
    .bootstrap-select.wholesale-country-select .btn:hover {
        border-color: #d1d5db;
        background: #fff !important;
    }
    
    .wholesale-country-select.bootstrap-select .btn:focus,
    .bootstrap-select.wholesale-country-select .btn:focus {
        border-color: #9ca3af;
        box-shadow: 0 0 0 3px rgba(229, 231, 235, 0.5);
        background: #fff !important;
    }
    
    .wholesale-country-select.bootstrap-select .btn.active,
    .bootstrap-select.wholesale-country-select .btn.active,
    .wholesale-country-select.bootstrap-select .btn:active,
    .bootstrap-select.wholesale-country-select .btn:active {
        background: #fff !important;
        border-color: #9ca3af;
        box-shadow: 0 0 0 3px rgba(229, 231, 235, 0.5);
    }
    
    .wholesale-country-select.bootstrap-select .dropdown-toggle::after,
    .bootstrap-select.wholesale-country-select .dropdown-toggle::after {
        display: none !important;
    }
    
    .wholesale-country-select.bootstrap-select .dropdown-menu,
    .bootstrap-select.wholesale-country-select .dropdown-menu {
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        margin-top: 4px;
        padding: 4px 0;
    }
    
    .wholesale-country-select.bootstrap-select .dropdown-menu .dropdown-item,
    .bootstrap-select.wholesale-country-select .dropdown-menu .dropdown-item {
        padding: 8px 12px;
        font-family: 'Geist', sans-serif;
        font-size: 14px;
        color: #000000;
    }
    
    .wholesale-country-select.bootstrap-select .dropdown-menu .dropdown-item:hover,
    .bootstrap-select.wholesale-country-select .dropdown-menu .dropdown-item:hover {
        background: #f3f4f6;
        color: #000000;
    }
    
    .wholesale-country-select.bootstrap-select .dropdown-menu .dropdown-item.active,
    .bootstrap-select.wholesale-country-select .dropdown-menu .dropdown-item.active {
        background: #f3f4f6;
        color: #000000;
    }
    
    /* Prevent Bootstrap Select from adding weird backgrounds */
    .wholesale-country-select.bootstrap-select,
    .bootstrap-select.wholesale-country-select {
        width: 240px !important;
    }

    .wholesale-country-select.bootstrap-select .btn-group,
    .bootstrap-select.wholesale-country-select .btn-group {
        background: transparent !important;
        border: none !important;
    }
    
    .wholesale-content {
        padding: 20px;
    }
    
    .wholesale-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(174px, 1fr));
        gap: 20px;
    }
    
    .wholesale-card {
        display: flex;
        flex-direction: column;
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .wholesale-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .wholesale-card-image {
        aspect-ratio: 174.67 / 174.67;
        background: #f5f5f5;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 16px;
    }
    
    .wholesale-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }
    
    .wholesale-card-image .placeholder-icon {
        width: 48px;
        height: 48px;
        color: #707070;
    }
    
    .wholesale-card-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
        text-align: center;
    }
    
    .wholesale-card-title {
        font-family: 'Geist', sans-serif;
        font-weight: 500;
        font-size: 18px;
        line-height: 1.2;
        color: #000000;
        letter-spacing: -0.36px;
        margin: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    .wholesale-card-count {
        font-family: 'Geist', sans-serif;
        font-size: 12px;
        line-height: 1.5;
        color: #6a7282;
        letter-spacing: -0.12px;
        margin: 0;
    }
    
    .wholesale-empty {
        text-align: center;
        padding: 60px 20px;
        color: #6a7282;
    }
    
    .wholesale-empty-icon {
        font-size: 48px;
        margin-bottom: 16px;
        opacity: 0.5;
    }
    
    .breadcrumb-section {
        background: #f3f4f6;
        padding: 4px 20px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .breadcrumb-section a {
        color: #6a7282;
        text-decoration: none;
        font-weight: 500;
    }
    
    .breadcrumb-section .active {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 4px;
        padding: 6px 8px;
        color: #000000;
        font-weight: 500;
    }
    
    .search-icon {
        width: 16px;
        height: 16px;
        color: #6a7282;
        flex-shrink: 0;
    }
    
    /* Toast Notification Styles */
    .toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 100000;
        min-width: 320px;
        max-width: 400px;
    }

    .toast-notification {
        display: none;
        padding: 16px 20px;
        margin-bottom: 12px;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        animation: slideInRight 0.3s ease-out;
        position: relative;
        backdrop-filter: blur(10px);
    }

    .toast-notification.show {
        display: flex;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    .toast-notification.success {
        background: linear-gradient(135deg, #10B981 0%, #059669 100%);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .toast-notification.error {
        background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .toast-content {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
    }

    .toast-icon {
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        font-size: 14px;
        font-weight: 600;
    }

    .toast-message {
        flex: 1;
        font-family: 'Geist', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.5;
    }

    .toast-close {
        background: transparent;
        border: none;
        color: white;
        font-size: 20px;
        cursor: pointer;
        padding: 0;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0.8;
        transition: opacity 0.2s ease;
        flex-shrink: 0;
    }

    .toast-close:hover {
        opacity: 1;
    }
    
    /* Hide default alert messages since we're using toast notifications */
    .alert {
        display: none !important;
    }
    
    /* Mobile responsive toast */
    @media (max-width: 767px) {
        .toast-container {
            top: 10px;
            right: 10px;
            left: 10px;
            min-width: auto;
            max-width: none;
        }
        
        .toast-notification {
            padding: 14px 16px;
        }
        
        .toast-message {
            font-size: 13px;
        }
    }
</style>

<!-- Breadcrumbs - Full Width -->
<div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
    <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">MENU</a>
    <span style="color: #6a7282;">›</span>
    <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">WHOLESALE</span>
</div>

<div class="container-fluid">
    <div class="wholesale-marketplace">
        <!-- Header -->
        <div class="wholesale-header">
            <h1 class="wholesale-title">Wholesale</h1>
        </div>
        
        <!-- Tabs and Search Section -->
        <div class="wholesale-tabs-section">
            <div class="wholesale-tabs">
                <button class="wholesale-tab {{ $tab === 'categories' ? 'active' : '' }}" 
                        onclick="switchTab('categories')">
                    Categories
                </button>
                <button class="wholesale-tab {{ $tab === 'brands' ? 'active' : '' }}" 
                        onclick="switchTab('brands')">
                    Brands
                </button>
                <button class="wholesale-tab {{ $tab === 'distributors' ? 'active' : '' }}" 
                        onclick="switchTab('distributors')">
                    Distributors
                </button>
            </div>
            
            <div class="wholesale-search-section">
                <form method="GET" action="{{ route('wholesale.index') }}" class="wholesale-search-form" style="display: flex; gap: 16px;">
                    <input type="hidden" name="tab" value="{{ $tab }}" id="tab-input">
                    <div class="wholesale-search-input">
                        <svg class="search-icon" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.33333 12.6667C10.2789 12.6667 12.6667 10.2789 12.6667 7.33333C12.6667 4.38781 10.2789 2 7.33333 2C4.38781 2 2 4.38781 2 7.33333C2 10.2789 4.38781 12.6667 7.33333 12.6667Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M14 14L11.1 11.1" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <input type="text" 
                               name="search" 
                               placeholder="Search categories, brands, or distributors" 
                               value="{{ $search }}"
                               onkeyup="if(event.key === 'Enter') this.form.submit()">
                    </div>
                    <div class="wholesale-country-select-wrapper">
                        <select name="country" class="wholesale-country-select">
                            <option value="jamaica" selected>Jamaica</option>
                            <!-- Add more countries as needed -->
                        </select>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Content Grid -->
        <div class="wholesale-content">
            @if($tab === 'categories')
                @if($categories->count() === 0)
                    <div class="wholesale-empty">
                        <div class="wholesale-empty-icon">
                            <i class="dripicons-store"></i>
                        </div>
                        <p>No categories found.</p>
                    </div>
                @else
                    <div class="wholesale-grid">
                        @foreach($categories as $category)
                            <a href="{{ route('wholesale.category', $category['id']) }}" class="wholesale-card" style="text-decoration: none; color: inherit; cursor: pointer;">
                                <div class="wholesale-card-image">
                                    @if($category['image'])
                                        <img src="{{ $category['image'] }}" alt="{{ $category['name'] }}">
                                    @else
                                        <svg class="placeholder-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M20 7H4C2.89543 7 2 7.89543 2 9V19C2 20.1046 2.89543 21 4 21H20C21.1046 21 22 20.1046 22 19V9C22 7.89543 21.1046 7 20 7Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M16 21V13H8V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M12 7V3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M6 3H18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="wholesale-card-info">
                                    <h3 class="wholesale-card-title">{{ $category['name'] }}</h3>
                                    <p class="wholesale-card-count">{{ $category['items_count'] }} {{ $category['items_count'] == 1 ? 'Item' : 'Items' }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            @elseif($tab === 'brands')
                @if($brands->count() === 0)
                    <div class="wholesale-empty">
                        <div class="wholesale-empty-icon">
                            <i class="dripicons-tag"></i>
                        </div>
                        <p>No brands found.</p>
                    </div>
                @else
                    <div class="wholesale-grid">
                        @foreach($brands as $brand)
                            <a href="{{ route('wholesale.brand', $brand['id']) }}" class="wholesale-card" style="text-decoration: none; color: inherit; cursor: pointer;">
                                <div class="wholesale-card-image">
                                    @if($brand['image'])
                                        <img src="{{ $brand['image'] }}" alt="{{ $brand['name'] }}">
                                    @else
                                        <svg class="placeholder-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M2 17L12 22L22 17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M2 12L12 17L22 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="wholesale-card-info">
                                    <h3 class="wholesale-card-title">{{ $brand['name'] }}</h3>
                                    <p class="wholesale-card-count">{{ $brand['items_count'] }} {{ $brand['items_count'] == 1 ? 'Item' : 'Items' }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            @elseif($tab === 'distributors')
                @if($distributors->count() === 0)
                    <div class="wholesale-empty">
                        <div class="wholesale-empty-icon">
                            <i class="dripicons-truck"></i>
                        </div>
                        <p>No distributors found.</p>
                    </div>
                @else
                    <div class="wholesale-grid">
                        @foreach($distributors as $distributor)
                            <a href="{{ route('wholesale.distributor', $distributor['id']) }}" class="wholesale-card" style="text-decoration: none; color: inherit; cursor: pointer;">
                                <div class="wholesale-card-image">
                                    @if($distributor['image'])
                                        <img src="{{ $distributor['image'] }}" alt="{{ $distributor['name'] }}">
                                    @else
                                        <svg class="placeholder-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M1 3H23L21 19H3L1 3Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M8 19H16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M6 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M18 7L17 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="wholesale-card-info">
                                    <h3 class="wholesale-card-title">{{ $distributor['name'] }}</h3>
                                    <p class="wholesale-card-count">{{ $distributor['items_count'] }} {{ $distributor['items_count'] == 1 ? 'Item' : 'Items' }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

<!-- Toast Notification Container -->
<div class="toast-container" id="toast-container"></div>

<script>
function switchTab(tab) {
    const form = document.querySelector('.wholesale-search-form');
    const tabInput = document.getElementById('tab-input');
    tabInput.value = tab;
    form.submit();
}

// Toast Notification Function
function showToast(message, type = 'success') {
    if (!message) {
        console.warn('showToast called with empty message');
        return;
    }
    
    console.log('showToast called:', message, type);
    
    var icon = type === 'success' ? '✓' : type === 'error' ? '✕' : 'ℹ';
    
    var container = document.getElementById('toast-container');
    if (!container) {
        // Create container if it doesn't exist
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container';
        document.body.appendChild(container);
        console.log('Created toast container');
    }
    
    var toast = document.createElement('div');
    toast.className = 'toast-notification ' + type;
    toast.innerHTML = '<div class="toast-content">' +
        '<span class="toast-icon">' + icon + '</span>' +
        '<span class="toast-message">' + message + '</span>' +
        '<button type="button" class="toast-close">×</button>' +
        '</div>';
    
    // Add close button handler
    var closeBtn = toast.querySelector('.toast-close');
    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            toast.classList.remove('show');
            setTimeout(function() {
                if (toast.parentNode) {
                    toast.remove();
                }
            }, 300);
        });
    }
    
    container.appendChild(toast);
    console.log('Toast appended to container');
    
    // Trigger show animation
    setTimeout(function() {
        toast.classList.add('show');
        console.log('Toast shown');
    }, 10);
    
    // Auto remove after 5 seconds
    setTimeout(function() {
        toast.classList.remove('show');
        setTimeout(function() {
            if (toast.parentNode) {
                toast.remove();
            }
        }, 300);
    }, 5000);
}

// Wait for DOM to be ready
(function() {
    function initToast() {
        var messageToShow = null;
        var messageType = 'success';
        
        // Check for success message from session
        @if($wholesaleSuccessMsg)
            messageToShow = {!! json_encode($wholesaleSuccessMsg) !!};
            messageType = 'success';
        @endif
        
        // Check for error message from session
        @if($wholesaleErrorMsg)
            messageToShow = {!! json_encode($wholesaleErrorMsg) !!};
            messageType = 'error';
        @endif
        
        // Fallback: Check URL parameters
        if (!messageToShow) {
            var urlParams = new URLSearchParams(window.location.search);
            var urlMessage = urlParams.get('message');
            var urlError = urlParams.get('error');
            
            if (urlMessage) {
                messageToShow = decodeURIComponent(urlMessage);
                messageType = 'success';
            } else if (urlError) {
                messageToShow = decodeURIComponent(urlError);
                messageType = 'error';
            }
        }
        
        // Show toast if we have a message
        if (messageToShow) {
            console.log('Showing toast:', messageToShow, messageType);
            showToast(messageToShow, messageType);
        } else {
            console.log('No message found in session or URL');
        }
    }
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initToast);
    } else {
        // DOM already loaded
        initToast();
    }
    
    // Also try with jQuery if available (for compatibility)
    if (typeof jQuery !== 'undefined') {
        jQuery(document).ready(function() {
            // Re-check in case session was set after initial load
            initToast();
        });
    }
})();
</script>
@endsection
