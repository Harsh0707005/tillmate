@extends('backend.layout.main')

@section('content')
<style>
    .wholesale-products-page {
        background: #fff;
        border-radius: 12px;
        padding: 0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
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
    
    .back-button-section {
        padding: 20px;
    }
    
    .back-button {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        height: 48px;
        padding: 0 24px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #000000;
        font-family: 'Geist', sans-serif;
        font-size: 16px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    
    .back-button:hover {
        background: #f8f9fa;
        text-decoration: none;
        color: #000000;
    }
    
    .back-button svg {
        width: 16.67px;
        height: 16.67px;
    }
    
    .page-header {
        padding: 20px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }
    
    .page-title-section {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 1;
    }
    
    .page-title-icon {
        width: 32px;
        height: 32px;
        flex-shrink: 0;
    }
    
    .page-title {
        font-family: 'Geist', sans-serif;
        font-weight: 500;
        font-size: 28px;
        line-height: 1.2;
        color: #000000;
        letter-spacing: -0.56px;
        margin: 0;
    }
    
    .search-filter-section {
        display: flex;
        gap: 16px;
        align-items: center;
    }
    
    .search-input-wrapper {
        width: 320px;
        height: 40px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 8px 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        background: #fff;
    }
    
    .search-input-wrapper input {
        border: none;
        outline: none;
        flex: 1;
        font-family: 'Geist', sans-serif;
        font-size: 16px;
        color: #6a7282;
        background: transparent;
    }
    
    .search-input-wrapper input::placeholder {
        color: #6a7282;
    }
    
    .search-icon {
        width: 16px;
        height: 16px;
        color: #6a7282;
        flex-shrink: 0;
    }
    
    .filter-button {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        height: 40px;
        padding: 0 16px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #000000;
        font-family: 'Public Sans', sans-serif;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    
    .filter-button:hover {
        background: #f8f9fa;
        text-decoration: none;
        color: #000000;
    }
    
    .cart-toggle-button {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        height: 40px;
        width: 40px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #000000;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
    }
    
    .cart-toggle-button:hover {
        background: #f8f9fa;
    }
    
    .cart-badge {
        position: absolute;
        top: -4px;
        right: -4px;
        background: #d54033;
        color: #fff;
        border-radius: 10px;
        min-width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 600;
        padding: 0 6px;
    }
    
    .filter-icon {
        width: 16px;
        height: 16px;
    }
    
    .products-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        padding: 20px;
    }
    
    .product-card {
        background: #fff;
        border: 1px solid #efefef;
        border-radius: 8px;
        padding: 16px;
        display: flex;
        gap: 8px;
        align-items: center;
        transition: all 0.2s ease;
    }
    
    .product-card.in-cart {
        background: #eff5ff;
        border-color: #eff5ff;
    }
    
    .product-image {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        object-fit: contain;
        flex-shrink: 0;
        background: #f5f5f5;
    }
    
    .product-info {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .product-name {
        font-family: 'Geist', sans-serif;
        font-weight: 500;
        font-size: 16px;
        line-height: 1.5;
        color: #000000;
        letter-spacing: -0.16px;
        margin: 0;
    }
    
    .product-details {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    
    .product-detail-row {
        display: flex;
        gap: 4px;
        font-family: 'Geist', sans-serif;
        font-size: 14px;
        line-height: 1.5;
        color: #6a7282;
    }
    
    .product-detail-label {
        font-weight: 500;
    }
    
    .product-detail-value {
        font-weight: 700;
    }
    
    .product-price {
        font-family: 'Geist', sans-serif;
        font-weight: 600;
        font-size: 24px;
        line-height: 1.2;
        color: #000000;
        letter-spacing: -0.48px;
        margin: 0;
    }
    
    .add-to-cart-button {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        height: 40px;
        padding: 0 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #000000;
        font-family: 'Public Sans', sans-serif;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
        cursor: pointer;
        white-space: nowrap;
    }
    
    .add-to-cart-button:hover {
        background: #f8f9fa;
        text-decoration: none;
        color: #000000;
    }
    
    .quantity-controls {
        display: flex;
        flex-direction: column;
        gap: 4px;
        align-items: center;
        width: 114px;
    }
    
    .quantity-selector {
        display: flex;
        align-items: center;
        gap: 4px;
        height: 32px;
    }
    
    .quantity-button {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .quantity-button:hover {
        background: #f8f9fa;
    }
    
    .quantity-button svg {
        width: 16px;
        height: 16px;
        color: #000000;
    }
    
    .quantity-display {
        font-family: 'Geist', sans-serif;
        font-weight: 500;
        font-size: 16px;
        line-height: 1;
        color: #1c1b1f;
        text-align: center;
        min-width: 32px;
    }
    
    .remove-link {
        font-family: 'Geist', sans-serif;
        font-weight: 500;
        font-size: 12px;
        line-height: 1.5;
        color: #d54033;
        text-decoration: none;
        cursor: pointer;
    }
    
    .remove-link:hover {
        text-decoration: underline;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #6a7282;
    }
    
    @media (max-width: 768px) {
        .products-grid {
            grid-template-columns: 1fr;
        }
        
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .search-filter-section {
            width: 100%;
        }
        
        .search-input-wrapper {
            width: 100%;
        }
    }
</style>

<!-- Breadcrumbs - Full Width -->
<div class="breadcrumb-section" style="width: 100%; margin: 0; margin-top: 0;">
    <a href="{{ url('/dashboard') }}">MENU</a>
    <span style="color: #6a7282;">›</span>
    <a href="{{ route('wholesale.index') }}">WHOLESALE</a>
    <span style="color: #6a7282;">›</span>
    <span class="active">
        @if($type === 'category')
            {{ strtoupper($category->name) }}
        @elseif($type === 'brand' && $brand)
            {{ strtoupper($brand->name) }}
        @elseif($type === 'distributor' && $distributor)
            {{ strtoupper($distributor->name) }}
        @endif
    </span>
</div>

<div class="container-fluid">
    <div class="wholesale-products-page">
        <!-- Back Button -->
        <div class="back-button-section">
            <a href="{{ route('wholesale.index', ['tab' => $type === 'category' ? 'categories' : ($type === 'brand' ? 'brands' : 'distributors')]) }}" class="back-button">
                <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                @if($type === 'category')
                    Back to All Categories
                @elseif($type === 'brand')
                    Back to All Brands
                @else
                    Back to All Distributors
                @endif
            </a>
        </div>
        
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title-section">
                @if($type === 'category' && $category && $category->image)
                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="page-title-icon">
                @elseif($type === 'brand' && $brand && $brand->image)
                    <img src="{{ $brand->image_url }}" alt="{{ $brand->name }}" class="page-title-icon">
                @elseif($type === 'distributor' && $distributor && $distributor->image)
                    <img src="{{ $distributor->image_url }}" alt="{{ $distributor->name }}" class="page-title-icon">
                @else
                    <svg class="page-title-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 7H4C2.89543 7 2 7.89543 2 9V19C2 20.1046 2.89543 21 4 21H20C21.1046 21 22 20.1046 22 19V9C22 7.89543 21.1046 7 20 7Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M16 21V13H8V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 7V3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M6 3H18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                @endif
                <h1 class="page-title">
                    @if($type === 'category' && $category)
                        {{ $category->name }}
                    @elseif($type === 'brand' && $brand)
                        {{ $brand->name }}
                    @elseif($type === 'distributor' && $distributor)
                        {{ $distributor->name }}
                    @endif
                </h1>
            </div>
            
            <div class="search-filter-section">
                <form method="GET" action="{{ $type === 'category' ? route('wholesale.category', $category->id) : ($type === 'brand' && $brand ? route('wholesale.brand', $brand->id) : ($type === 'distributor' && $distributor ? route('wholesale.distributor', $distributor->id) : '#')) }}" class="search-form" style="display: flex; gap: 16px; align-items: center;">
                    <div class="search-input-wrapper">
                        <svg class="search-icon" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.33333 12.6667C10.2789 12.6667 12.6667 10.2789 12.6667 7.33333C12.6667 4.38781 10.2789 2 7.33333 2C4.38781 2 2 4.38781 2 7.33333C2 10.2789 4.38781 12.6667 7.33333 12.6667Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M14 14L11.1 11.1" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <input type="text" 
                               name="search" 
                               placeholder="@if($type === 'category')Search products in {{ $category->name }}@elseif($type === 'brand' && $brand)Search products in {{ $brand->name }}@elseif($type === 'distributor' && $distributor)Search products in {{ $distributor->name }}@endif" 
                               value="{{ $search }}"
                               onkeyup="if(event.key === 'Enter') this.form.submit()">
                    </div>
                    <button type="button" class="filter-button">
                        <svg class="filter-icon" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 4H14M4 8H12M6 12H10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                        Filter
                    </button>
                    <button type="button" class="cart-toggle-button" onclick="toggleCart()" style="position: relative;" id="header-cart-button">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 24px; height: 24px;">
                            <path d="M9 22C9.55228 22 10 21.5523 10 21C10 20.4477 9.55228 20 9 20C8.44772 20 8 20.4477 8 21C8 21.5523 8.44772 22 9 22Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M20 22C20.5523 22 21 21.5523 21 21C21 20.4477 20.5523 20 20 20C19.4477 20 19 20.4477 19 21C19 21.5523 19.4477 22 20 22Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M1 1H5L7.68 14.39C7.77144 14.8504 8.02191 15.264 8.38755 15.5583C8.75318 15.8526 9.2107 16.009 9.68 16H19.4C19.8693 16.009 20.3268 15.8526 20.6925 15.5583C21.0581 15.264 21.3086 14.8504 21.4 14.39L23 6H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="cart-badge" id="header-cart-badge" style="display: none;"></span>
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Products Grid -->
        <div class="products-grid">
            @if($products->count() === 0)
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <p>No products found.</p>
                </div>
            @else
                @foreach($products as $product)
                    @php
                        // Try to extract product details from description or name
                        $description = $product->description ?? '';
                        $name = $product->name ?? '';
                        
                        // Extract size, package, case qty, SKU from name or description
                        $size = '';
                        $package = '';
                        $caseQty = '';
                        $sku = $product->id; // Use ID as SKU fallback
                        
                        // Try to extract from name (e.g., "Pepsi Can (24pk)")
                        if (preg_match('/\((\d+)pk\)/i', $name, $matches)) {
                            $caseQty = $matches[1];
                        }
                        if (preg_match('/\b(can|bottle|pack|box)\b/i', $name, $matches)) {
                            $package = ucfirst(strtolower($matches[1]));
                        }
                        if (preg_match('/\b(\d+oz|\d+l|\d+ml)\b/i', $name, $matches)) {
                            $size = $matches[1];
                        }
                    @endphp
                    <div class="product-card" data-product-id="{{ $product->id }}" data-product-name="{{ $product->name }}" data-product-price="{{ $product->price }}" data-product-image="{{ $product->image ?? '' }}">
                        <img src="{{ $product->image ?? '/images/placeholder.png' }}" 
                             alt="{{ $product->name }}" 
                             class="product-image"
                             onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'64\' height=\'64\' viewBox=\'0 0 64 64\'%3E%3Crect width=\'64\' height=\'64\' fill=\'%23f5f5f5\'/%3E%3Cpath d=\'M32 20L20 28V44L32 52L44 44V28L32 20Z\' fill=\'%23ccc\'/%3E%3C/svg%3E'">
                        
                        <div class="product-info">
                            <h3 class="product-name">{{ $product->name }}</h3>
                            
                            <div class="product-details">
                                <div class="product-detail-row">
                                    @if($size)
                                        <span class="product-detail-label">Size: </span>
                                        <span class="product-detail-value">{{ $size }}</span>
                                    @endif
                                    @if($package)
                                        <span class="product-detail-label">Package: </span>
                                        <span class="product-detail-value">{{ $package }}</span>
                                    @endif
                                </div>
                                
                                <div class="product-detail-row">
                                    @if($caseQty)
                                        <span class="product-detail-label">Case Qty: </span>
                                        <span class="product-detail-value">{{ $caseQty }}</span>
                                    @endif
                                    <span class="product-detail-label">SKU: </span>
                                    <span class="product-detail-value">{{ $sku }}</span>
                                </div>
                            </div>
                            
                            <p class="product-price">${{ number_format($product->price, 2) }}</p>
                        </div>
                        
                        <button type="button" class="add-to-cart-button" onclick="addToCart({{ $product->id }}, 1)">Add to Cart</button>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>

<!-- Floating Cart Button -->
<div id="floating-cart-button" class="floating-cart-button" onclick="toggleCart()" style="display: none;">
    <div class="floating-cart-icon-wrapper">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="floating-cart-icon">
            <path d="M9 22C9.55228 22 10 21.5523 10 21C10 20.4477 9.55228 20 9 20C8.44772 20 8 20.4477 8 21C8 21.5523 8.44772 22 9 22Z" stroke="#2d71f8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M20 22C20.5523 22 21 21.5523 21 21C21 20.4477 20.5523 20 20 20C19.4477 20 19 20.4477 19 21C19 21.5523 19.4477 22 20 22Z" stroke="#2d71f8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M1 1H5L7.68 14.39C7.77144 14.8504 8.02191 15.264 8.38755 15.5583C8.75318 15.8526 9.2107 16.009 9.68 16H19.4C19.8693 16.009 20.3268 15.8526 20.6925 15.5583C21.0581 15.264 21.3086 14.8504 21.4 14.39L23 6H6" stroke="#2d71f8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
    <div class="floating-cart-info">
        <div class="floating-cart-items">0 items</div>
        <div class="floating-cart-total">$0.00</div>
    </div>
    <div class="floating-cart-chevron">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 15L12 9L6 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
</div>

<!-- Cart Sidebar -->
<div id="cart-sidebar" class="cart-sidebar" style="display: none;">
    <div class="cart-sidebar-content">
        <!-- Cart View -->
        <div id="cart-view">
            <div class="cart-header">
                <h2 class="cart-title">Cart</h2>
                <button type="button" class="cart-minimize" onclick="toggleCart()">
                    <svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5 5L15 15M15 5L5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <div class="cart-items-header">
                <span id="cart-items-count">0 items in cart</span>
                <a href="#" class="clear-cart-link" onclick="clearCart(); return false;">Clear Cart</a>
            </div>
            
            <div class="cart-items-list" id="cart-items-list">
                <!-- Cart items will be loaded here via JS -->
            </div>
            
            <div class="cart-footer">
                <div class="cart-summary-row">
                    <span class="cart-summary-label">Subtotal</span>
                    <span class="cart-summary-value" id="cart-subtotal">$0.00</span>
                </div>
                <div class="cart-total">
                    <span class="cart-total-label">TOTAL</span>
                    <span class="cart-total-amount" id="cart-total">$0.00</span>
                </div>
                
                <div class="cart-wallet-balance">
                    <span class="wallet-label">Wallet Balance</span>
                    <span class="wallet-amount" id="wallet-balance">USD {{ number_format($walletBalance ?? 0, 2) }}</span>
                </div>
                
                <button type="button" class="checkout-button" onclick="showPaymentView()">Continue to Payment</button>
            </div>
        </div>
        
        <!-- Payment View -->
        <div id="payment-view" style="display: none;">
            <div class="cart-header">
                <h2 class="cart-title">Order Details</h2>
                <button type="button" class="cart-minimize" onclick="showCartView()">
                    <svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 5L7 10L12 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <div class="payment-content">
                <form method="POST" action="{{ route('wholesale.cart.checkout') }}" id="checkout-form">
                    @csrf
                    <input type="hidden" name="cart_data" id="cart-data-input">
                    
                    <!-- Customer Information -->
                    <div class="payment-section">
                        <div class="payment-form-group">
                            <label class="payment-form-label">Customer Name</label>
                            <div class="payment-input-wrapper">
                                <svg class="payment-input-icon" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8 8C9.65685 8 11 6.65685 11 5C11 3.34315 9.65685 2 8 2C6.34315 2 5 3.34315 5 5C5 6.65685 6.34315 8 8 8Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M2 14C2 11.2386 4.23858 9 7 9H9C11.7614 9 14 11.2386 14 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <input type="text" name="customer_name" class="payment-input" placeholder="Enter customer name" required>
                            </div>
                        </div>
                        
                        <div class="payment-form-group">
                            <label class="payment-form-label">Sales Reference Number</label>
                            <div class="payment-input-wrapper">
                                <svg class="payment-input-icon" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8 2L10 6L14 7L11 10L11.5 14L8 12L4.5 14L5 10L2 7L6 6L8 2Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <input type="text" name="sales_reference" class="payment-input" placeholder="Enter reference number">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recipient Information -->
                    <div class="payment-section">
                        <div class="payment-form-row">
                            <div class="payment-form-group payment-form-group-half">
                                <label class="payment-form-label">Recipient Name</label>
                                <div class="payment-input-wrapper">
                                    <svg class="payment-input-icon" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8 8C9.65685 8 11 6.65685 11 5C11 3.34315 9.65685 2 8 2C6.34315 2 5 3.34315 5 5C5 6.65685 6.34315 8 8 8Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M2 14C2 11.2386 4.23858 9 7 9H9C11.7614 9 14 11.2386 14 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <input type="text" name="recipient_name" class="payment-input" placeholder="Enter recipient name" required>
                                </div>
                            </div>
                            
                            <div class="payment-form-group payment-form-group-half">
                                <label class="payment-form-label">WhatsApp Number</label>
                                <div class="payment-input-wrapper">
                                    <svg class="payment-input-icon" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 2C2.44772 2 2 2.44772 2 3V13C2 13.5523 2.44772 14 3 14H13C13.5523 14 14 13.5523 14 13V3C14 2.44772 13.5523 2 13 2H3Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M6 5H10M6 8H10M6 11H8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <input type="tel" name="whatsapp_number" class="payment-input" placeholder="Enter recipient number" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Address Information -->
                    <div class="payment-section">
                        <div class="payment-form-row">
                            <div class="payment-form-group payment-form-group-half">
                                <label class="payment-form-label">Country</label>
                                <div class="payment-input-wrapper">
                                    <svg class="payment-input-icon" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8 2C5.79086 2 4 3.79086 4 6C4 8.5 8 12 8 12C8 12 12 8.5 12 6C12 3.79086 10.2091 2 8 2Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8 7.5C8.82843 7.5 9.5 6.82843 9.5 6C9.5 5.17157 8.82843 4.5 8 4.5C7.17157 4.5 6.5 5.17157 6.5 6C6.5 6.82843 7.17157 7.5 8 7.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <select name="country" class="payment-input payment-select" required>
                                        <option value="Jamaica" selected>Jamaica</option>
                                        <option value="USA">USA</option>
                                        <option value="Canada">Canada</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="payment-form-group payment-form-group-half">
                                <label class="payment-form-label">Parish/State</label>
                                <div class="payment-input-wrapper">
                                    <select name="parish_state" class="payment-input payment-select" required>
                                        <option value="Kingston" selected>Kingston</option>
                                        <option value="St. Andrew">St. Andrew</option>
                                        <option value="St. Catherine">St. Catherine</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="payment-form-row">
                            <div class="payment-form-group payment-form-group-half">
                                <label class="payment-form-label">Town/City</label>
                                <div class="payment-input-wrapper">
                                    <svg class="payment-input-icon" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8 2C5.79086 2 4 3.79086 4 6C4 8.5 8 12 8 12C8 12 12 8.5 12 6C12 3.79086 10.2091 2 8 2Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8 7.5C8.82843 7.5 9.5 6.82843 9.5 6C9.5 5.17157 8.82843 4.5 8 4.5C7.17157 4.5 6.5 5.17157 6.5 6C6.5 6.82843 7.17157 7.5 8 7.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <select name="town_city" class="payment-input payment-select" required>
                                        <option value="Kingston" selected>Kingston</option>
                                        <option value="Montego Bay">Montego Bay</option>
                                        <option value="Spanish Town">Spanish Town</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="payment-form-group payment-form-group-half">
                                <label class="payment-form-label">Detailed Address</label>
                                <div class="payment-input-wrapper">
                                    <svg class="payment-input-icon" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8 2C5.79086 2 4 3.79086 4 6C4 8.5 8 12 8 12C8 12 12 8.5 12 6C12 3.79086 10.2091 2 8 2Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8 7.5C8.82843 7.5 9.5 6.82843 9.5 6C9.5 5.17157 8.82843 4.5 8 4.5C7.17157 4.5 6.5 5.17157 6.5 6C6.5 6.82843 7.17157 7.5 8 7.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <input type="text" name="detailed_address" class="payment-input" placeholder="Enter detailed address" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Order Summary -->
                    <div class="payment-section">
                        <div class="payment-grand-total">
                            <div class="payment-grand-total-label">GRAND TOTAL</div>
                            <div class="payment-grand-total-amount" id="payment-grand-total">$0.00</div>
                        </div>
                        
                        <div class="payment-summary-details">
                            <div class="cart-summary-row">
                                <span class="cart-summary-label">Sub Totals</span>
                                <span class="cart-summary-value" id="payment-subtotal">$0.00</span>
                            </div>
                            <div class="cart-summary-row">
                                <span class="cart-summary-label">TOTAL</span>
                                <span class="cart-summary-value" id="payment-total">$0.00</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Payment Section -->
                    <div class="payment-section">
                        <div class="cart-wallet-balance">
                            <span class="wallet-label">Wallet Balance</span>
                            <span class="wallet-amount" id="payment-wallet-balance">USD {{ number_format($walletBalance ?? 0, 2) }}</span>
                        </div>
                        
                        <button type="submit" class="checkout-button" onclick="prepareCheckout(event)">Process Payment with Wallet</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .cart-sidebar {
        position: fixed;
        top: 0;
        right: 0;
        width: 519px;
        height: 100vh;
        background: #fff;
        box-shadow: -2px 0 10px rgba(0,0,0,0.1);
        z-index: 1050;
        overflow-y: auto;
    }
    
    .cart-sidebar-content {
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    
    .floating-cart-button {
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: #2d71f8;
        border: 1px solid rgba(255,255,255,0.3);
        border-radius: 999px;
        padding: 8px 16px 8px 8px;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        z-index: 1050;
        box-shadow: 0 4px 12px rgba(45, 113, 248, 0.3);
        transition: all 0.3s ease;
    }
    
    .floating-cart-button:hover {
        box-shadow: 0 6px 16px rgba(45, 113, 248, 0.4);
        transform: translateY(-2px);
    }
    
    .floating-cart-icon-wrapper {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 999px;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .floating-cart-icon {
        width: 24px;
        height: 24px;
    }
    
    .floating-cart-info {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        min-width: 96px;
        color: #ffffff;
    }
    
    .floating-cart-items {
        font-family: 'Geist', sans-serif;
        font-weight: 500;
        font-size: 14px;
        line-height: 1.5;
        opacity: 0.5;
        letter-spacing: -0.14px;
    }
    
    .floating-cart-total {
        font-family: 'Geist', sans-serif;
        font-weight: 500;
        font-size: 20px;
        line-height: 1.2;
        letter-spacing: -0.4px;
    }
    
    .floating-cart-chevron {
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        flex-shrink: 0;
    }
    
    .floating-cart-chevron svg {
        width: 24px;
        height: 24px;
    }

    /* Existing Styles */
    .cart-header {
        padding: 24px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .cart-title {
        font-family: 'Geist', sans-serif;
        font-weight: 500;
        font-size: 22px;
        line-height: 1;
        color: #000000;
        margin: 0;
    }
    
    .cart-minimize {
        background: none;
        border: none;
        width: 20px;
        height: 20px;
        cursor: pointer;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .cart-minimize svg {
        width: 20px;
        height: 20px;
        color: #000000;
    }
    
    .cart-items-header {
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .cart-items-header span {
        font-family: 'Geist', sans-serif;
        font-weight: 500;
        font-size: 16px;
        line-height: 1.5;
        color: #000000;
    }
    
    .clear-cart-link {
        font-family: 'Geist', sans-serif;
        font-weight: 500;
        font-size: 16px;
        line-height: 1.5;
        color: #d54033;
        text-decoration: none;
    }
    
    .clear-cart-link:hover {
        text-decoration: underline;
    }
    
    .cart-items-list {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
    }
    
    .cart-item {
        display: flex;
        gap: 16px;
        padding: 16px;
        border-bottom: 1px solid #efefef;
    }
    
    .cart-item-image {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        object-fit: contain;
        background: #f5f5f5;
        flex-shrink: 0;
    }
    
    .cart-item-info {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .cart-item-name {
        font-family: 'Geist', sans-serif;
        font-weight: 500;
        font-size: 16px;
        line-height: 1.5;
        color: #000000;
        margin: 0;
    }
    
    .cart-item-details {
        display: flex;
        flex-direction: column;
        gap: 4px;
        font-family: 'Geist', sans-serif;
        font-size: 14px;
        line-height: 1.5;
        color: #6a7282;
    }
    
    .cart-item-price {
        font-family: 'Geist', sans-serif;
        font-weight: 600;
        font-size: 24px;
        line-height: 1.2;
        color: #000000;
        margin: 0;
    }
    
    .cart-item-quantity {
        display: flex;
        flex-direction: column;
        gap: 4px;
        align-items: center;
        width: 96px;
    }
    
    .cart-footer {
        padding: 24px;
        border-top: 1px solid #e5e7eb;
        background: #fff;
    }
    
    .cart-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        font-family: 'Geist', sans-serif;
        font-size: 14px;
        color: #6a7282;
    }
    
    .cart-summary-value {
        font-weight: 500;
        color: #000000;
    }
    
    .cart-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 0;
        border-top: 1px solid #e5e7eb;
        border-bottom: 1px solid #e5e7eb;
        margin-top: 16px;
    }
    
    .cart-total-label {
        font-family: 'Geist', sans-serif;
        font-weight: 500;
        font-size: 16px;
        line-height: 1.5;
        color: #000000;
    }
    
    .cart-total-amount {
        font-family: 'Geist', sans-serif;
        font-weight: 600;
        font-size: 24px;
        line-height: 1;
        color: #000000;
    }
    
    .cart-wallet-balance {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 24px 0;
        font-family: 'Geist', sans-serif;
        font-size: 16px;
        line-height: 1.5;
        color: #000000;
    }
    
    .wallet-label {
        font-weight: 500;
    }
    
    .wallet-amount {
        font-weight: 500;
    }
    
    .checkout-button {
        width: 100%;
        height: 48px;
        background: #2d71f8;
        border: none;
        border-radius: 10px;
        color: #fff;
        font-family: 'Public Sans', sans-serif;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-top: 16px;
    }
    
    .checkout-button:hover {
        background: #1e5fd8;
    }
    
    .cart-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.3);
        z-index: 1049;
        display: none;
    }
    
    /* Payment View Styles */
    .payment-content {
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 24px;
        max-height: calc(100vh - 120px);
        overflow-y: auto;
    }
    
    .payment-section {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    
    .payment-section-title {
        font-family: 'Geist', sans-serif;
        font-size: 18px;
        font-weight: 500;
        color: #000000;
        margin: 0 0 12px 0;
    }
    
    .payment-item {
        padding: 16px;
        border: 1px solid #efefef;
        border-radius: 8px;
        background: #ffffff;
        margin-bottom: 12px;
    }
    
    .payment-item-content {
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }
    
    .payment-item-image {
        width: 64px;
        height: 64px;
        object-fit: cover;
        border-radius: 16px;
        flex-shrink: 0;
    }
    
    .payment-item-info {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .payment-item-name {
        font-family: 'Geist', sans-serif;
        font-size: 16px;
        font-weight: 500;
        color: #000000;
        margin: 0;
        line-height: 1.5;
    }
    
    .payment-item-details {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        font-family: 'Geist', sans-serif;
        font-size: 14px;
        color: #6a7282;
        line-height: 1.5;
    }
    
    .payment-item-details span {
        margin-right: 8px;
    }
    
    .payment-item-quantity-price {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-family: 'Geist', sans-serif;
        font-size: 14px;
        color: #6a7282;
    }
    
    .payment-item-price {
        font-weight: 600;
        color: #000000;
        font-size: 16px;
    }
    
    .wallet-after-payment {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        margin-top: 12px;
        border-top: 1px solid #e5e7eb;
        font-family: 'Geist', sans-serif;
        font-size: 14px;
    }
    
    /* Payment Form Styles */
    .payment-form-group {
        margin-bottom: 20px;
    }
    
    .payment-form-label {
        display: block;
        font-family: 'Geist', sans-serif;
        font-size: 14px;
        font-weight: 500;
        color: #000000;
        margin-bottom: 8px;
    }
    
    .payment-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }
    
    .payment-input-icon {
        position: absolute;
        left: 12px;
        width: 16px;
        height: 16px;
        color: #6a7282;
        z-index: 1;
        pointer-events: none;
    }
    
    .payment-input {
        width: 100%;
        height: 40px;
        padding: 8px 12px 8px 40px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #ffffff;
        font-family: 'Geist', sans-serif;
        font-size: 16px;
        color: #000000;
        outline: none;
        transition: border-color 0.2s;
    }
    
    .payment-input:focus {
        border-color: #2d71f8;
    }
    
    .payment-input::placeholder {
        color: #6a7282;
    }
    
    .payment-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 16 16' fill='none'%3E%3Cpath d='M4 6L8 10L12 6' stroke='%236a7282' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        padding-right: 40px;
    }
    
    .payment-add-button {
        position: absolute;
        right: 8px;
        width: 32px;
        height: 32px;
        background: #7c3aed;
        border: none;
        border-radius: 8px;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 1;
    }
    
    .payment-add-button:hover {
        background: #6d28d9;
    }
    
    .payment-grand-total {
        text-align: center;
        padding: 24px 0;
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 16px;
    }
    
    .payment-grand-total-label {
        font-family: 'Geist', sans-serif;
        font-size: 14px;
        font-weight: 500;
        color: #6a7282;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .payment-grand-total-amount {
        font-family: 'Geist', sans-serif;
        font-size: 32px;
        font-weight: 600;
        color: #2d71f8;
        line-height: 1.2;
    }
    
    .payment-summary-details {
        margin-top: 16px;
    }
    
    /* Payment Form Row Layout */
    .payment-form-row {
        display: flex;
        gap: 16px;
        margin-bottom: 20px;
    }
    
    .payment-form-group-half {
        flex: 1;
        min-width: 0;
    }
    
    .payment-form-row .payment-form-group {
        margin-bottom: 0;
    }
</style>

<script>
let cartOpen = false;
const CART_STORAGE_KEY = 'wholesale_cart';

// LocalStorage Cart Functions
function getCart() {
    const cartJson = localStorage.getItem(CART_STORAGE_KEY);
    return cartJson ? JSON.parse(cartJson) : {};
}

function saveCart(cart) {
    localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));
}

function addToCartLocal(productId, productData, quantity) {
    const cart = getCart();
    
    if (cart[productId]) {
        cart[productId].quantity += quantity;
    } else {
        cart[productId] = {
            product_id: productId,
            name: productData.name,
            image: productData.image,
            price: parseFloat(productData.price),
            quantity: quantity
        };
    }
    
    saveCart(cart);
    return cart[productId].quantity;
}

function updateCartQuantityLocal(productId, quantity) {
    const cart = getCart();
    
    if (quantity <= 0) {
        delete cart[productId];
    } else {
        if (cart[productId]) {
            cart[productId].quantity = quantity;
        }
    }
    
    saveCart(cart);
    return cart[productId] ? cart[productId].quantity : 0;
}

function removeFromCartLocal(productId) {
    const cart = getCart();
    delete cart[productId];
    saveCart(cart);
}

function clearCartLocal() {
    localStorage.removeItem(CART_STORAGE_KEY);
}

function getCartStats() {
    const cart = getCart();
    let totalItems = 0;
    let subtotal = 0;
    
    Object.values(cart).forEach(item => {
        totalItems += item.quantity;
        subtotal += item.price * item.quantity;
    });
    
    // No tax calculation
    const tax = 0;
    const total = subtotal;
    
    return {
        items: Object.values(cart),
        total_items: totalItems,
        subtotal: subtotal.toFixed(2),
        tax: tax.toFixed(2),
        total: total.toFixed(2)
    };
}

function toggleCart() {
    cartOpen = !cartOpen;
    const sidebar = document.getElementById('cart-sidebar');
    const overlay = document.querySelector('.cart-overlay');
    
    if (cartOpen) {
        sidebar.style.display = 'block';
        if (!overlay) {
            const newOverlay = document.createElement('div');
            newOverlay.className = 'cart-overlay';
            newOverlay.onclick = toggleCart;
            document.body.appendChild(newOverlay);
        }
        document.querySelector('.cart-overlay').style.display = 'block';
        loadCart();
    } else {
        sidebar.style.display = 'none';
        if (overlay) {
            overlay.style.display = 'none';
        }
    }
}

function addToCart(productId, quantity) {
    // Get product data from the page
    const productCard = document.querySelector(`[data-product-id="${productId}"]`);
    if (!productCard) return;
    
    const productName = productCard.getAttribute('data-product-name') || productCard.querySelector('.product-name')?.textContent || '';
    const productImage = productCard.getAttribute('data-product-image') || productCard.querySelector('.product-image')?.src || '';
    const productPrice = parseFloat(productCard.getAttribute('data-product-price') || '0');
    
    const productData = {
        name: productName,
        image: productImage,
        price: productPrice
    };
    
    // Add to local cart
    const newQuantity = addToCartLocal(productId, productData, quantity);
    
    // Update UI
    updateProductCardUI(productId, newQuantity);
    updateFloatingCartFromLocal();
    showFloatingCart();
}

function updateProductCardUI(productId, quantity) {
    const productCard = document.querySelector(`[data-product-id="${productId}"]`);
    if (!productCard) return;
    
    // Change card background
    productCard.classList.add('in-cart');
    
    // Replace Add to Cart button with quantity controls
    const button = productCard.querySelector('.add-to-cart-button');
    if (button) {
        button.outerHTML = `
            <div class="quantity-controls">
                <div class="quantity-selector">
                    <button type="button" class="quantity-button" onclick="decreaseQuantity(${productId})">
                        <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 8H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </button>
                    <span class="quantity-display" id="quantity-${productId}">${quantity}</span>
                    <button type="button" class="quantity-button" onclick="increaseQuantity(${productId})">
                        <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8 4V12M4 8H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>
                <a href="#" class="remove-link" onclick="removeFromCart(${productId}); return false;">Remove</a>
            </div>
        `;
    } else {
        // Update existing quantity display
        const quantityDisplay = productCard.querySelector(`#quantity-${productId}`);
        if (quantityDisplay) {
            quantityDisplay.textContent = quantity;
        }
    }
}

function decreaseQuantity(productId) {
    const cart = getCart();
    const currentQuantity = cart[productId] ? cart[productId].quantity : 0;
    updateCartQuantity(productId, currentQuantity - 1);
}

function increaseQuantity(productId) {
    const cart = getCart();
    const currentQuantity = cart[productId] ? cart[productId].quantity : 0;
    updateCartQuantity(productId, currentQuantity + 1);
}

function syncCartQuantity(productId, quantity) {
    // Update main UI product card quantity if it exists
    const quantityDisplay = document.getElementById('quantity-' + productId);
    if (quantityDisplay) {
        quantityDisplay.textContent = quantity;
    }
    
    // If product card doesn't have quantity controls yet, add them
    const productCard = document.querySelector(`[data-product-id="${productId}"]`);
    if (productCard && !productCard.querySelector('.quantity-controls')) {
        productCard.classList.add('in-cart');
        const button = productCard.querySelector('.add-to-cart-button');
        if (button) {
            button.outerHTML = `
                <div class="quantity-controls">
                    <div class="quantity-selector">
                        <button type="button" class="quantity-button" onclick="decreaseQuantity(${productId})">
                            <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4 8H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </button>
                        <span class="quantity-display" id="quantity-${productId}">${quantity}</span>
                        <button type="button" class="quantity-button" onclick="increaseQuantity(${productId})">
                            <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 4V12M4 8H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </div>
                    <a href="#" class="remove-link" onclick="removeFromCart(${productId}); return false;">Remove</a>
                </div>
            `;
        }
    }
}

function updateCartQuantity(productId, quantity) {
    if (quantity < 0) quantity = 0;
    
    const newQuantity = updateCartQuantityLocal(productId, quantity);
    
    if (quantity === 0) {
        // Remove from cart - update UI
        const productCard = document.querySelector(`[data-product-id="${productId}"]`);
        if (productCard) {
            productCard.classList.remove('in-cart');
            const quantityControls = productCard.querySelector('.quantity-controls');
            if (quantityControls) {
                quantityControls.outerHTML = '<button type="button" class="add-to-cart-button" onclick="addToCart(' + productId + ', 1)">Add to Cart</button>';
            }
        }
        
        // Update cart modal if open
        if (cartOpen) {
            loadCart();
        }
        
        // Update floating cart
        updateFloatingCartFromLocal();
        
        // Hide floating cart if empty
        const stats = getCartStats();
        if (stats.total_items === 0) {
            hideFloatingCart();
        }
    } else {
        // Update quantity display in main product card
        syncCartQuantity(productId, newQuantity);
        
        // Update quantity display in cart sidebar if open
        if (cartOpen) {
            const cartQuantityDisplay = document.getElementById('cart-quantity-' + productId);
            if (cartQuantityDisplay) {
                cartQuantityDisplay.textContent = newQuantity;
            }
            // Reload cart to update totals
            loadCart();
        }
        
        // Update floating cart button
        updateFloatingCartFromLocal();
    }
}

function removeFromCart(productId) {
    if (!confirm('Remove this item from cart?')) return;
    
    removeFromCartLocal(productId);
    
    // Update UI
    const productCard = document.querySelector(`[data-product-id="${productId}"]`);
    if (productCard) {
        productCard.classList.remove('in-cart');
        const quantityControls = productCard.querySelector('.quantity-controls');
        if (quantityControls) {
            quantityControls.outerHTML = '<button type="button" class="add-to-cart-button" onclick="addToCart(' + productId + ', 1)">Add to Cart</button>';
        }
    }
    
    // Update cart modal if open
    if (cartOpen) {
        loadCart();
    }
    
    // Update floating cart
    updateFloatingCartFromLocal();
    
    // Hide floating cart if empty
    const stats = getCartStats();
    if (stats.total_items === 0) {
        hideFloatingCart();
    }
}

function clearCart() {
    if (!confirm('Clear entire cart?')) return;
    
    clearCartLocal();
    
    // Hide floating cart button
    hideFloatingCart();
    
    // Reload to update UI
    location.reload();
}

function loadCart() {
    const stats = getCartStats();
    updateCartUI(stats);
    updateFloatingCartFromLocal();
    fetchWalletBalance();
}

function fetchWalletBalance() {
    return fetch('{{ route("wholesale.wallet.balance") }}', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.wallet_balance !== undefined) {
            const walletElement = document.getElementById('wallet-balance');
            const paymentWalletElement = document.getElementById('payment-wallet-balance');
            if (walletElement) {
                walletElement.textContent = 'USD ' + data.wallet_balance;
            }
            if (paymentWalletElement) {
                paymentWalletElement.textContent = 'USD ' + data.wallet_balance;
            }
        }
        return data;
    })
    .catch(error => {
        console.error('Error fetching wallet balance:', error);
        return { success: false };
    });
}

function updateCartUI(data) {
    // Update cart count
    document.getElementById('cart-items-count').textContent = data.total_items + ' items in cart';
    document.getElementById('cart-subtotal').textContent = '$' + data.subtotal;
    document.getElementById('cart-total').textContent = '$' + data.total;
    
    // Update cart items list
    const itemsList = document.getElementById('cart-items-list');
    itemsList.innerHTML = '';
    
    if (data.items.length === 0) {
        itemsList.innerHTML = '<div style="text-align: center; padding: 40px; color: #6a7282;">Cart is empty</div>';
        return;
    }
    
    data.items.forEach(function(item) {
        const cartItem = document.createElement('div');
        cartItem.className = 'cart-item';
        
        // Extract product details (similar to product listing)
        const name = item.name || '';
        let size = '';
        let packageType = '';
        let caseQty = '';
        let sku = item.product_id;
        
        let match = /\((\d+)pk\)/i.exec(name);
        if (match) {
            caseQty = match[1];
        }
        match = /\b(can|bottle|pack|box)\b/i.exec(name);
        if (match) {
            packageType = match[1].charAt(0).toUpperCase() + match[1].slice(1);
        }
        match = /\b(\d+oz|\d+l|\d+ml)\b/i.exec(name);
        if (match) {
            size = match[1];
        }
        
        cartItem.innerHTML = `
            <img src="${item.image || '/images/placeholder.png'}" alt="${item.name}" class="cart-item-image" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'64\' height=\'64\'%3E%3Crect width=\'64\' height=\'64\' fill=\'%23f5f5f5\'/%3E%3C/svg%3E'">
            <div class="cart-item-info">
                <h3 class="cart-item-name">${item.name}</h3>
                <div class="cart-item-details">
                    ${size ? `<div>Size: <strong>${size}</strong> | Package: <strong>${packageType}</strong></div>` : ''}
                    ${caseQty ? `<div>Case Qty: <strong>${caseQty}</strong> | SKU: <strong>${sku}</strong></div>` : `<div>SKU: <strong>${sku}</strong></div>`}
                </div>
                <p class="cart-item-price">$${parseFloat(item.price).toFixed(2)}</p>
            </div>
            <div class="cart-item-quantity">
                <div class="quantity-selector">
                    <button type="button" class="quantity-button" onclick="decreaseQuantity(${item.product_id})">
                        <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 8H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </button>
                    <span class="quantity-display" id="cart-quantity-${item.product_id}">${item.quantity}</span>
                    <button type="button" class="quantity-button" onclick="increaseQuantity(${item.product_id})">
                        <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8 4V12M4 8H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>
                <a href="#" class="remove-link" onclick="removeFromCart(${item.product_id}); return false;">Remove</a>
            </div>
        `;
        
        itemsList.appendChild(cartItem);
    });
}

// Floating cart button functions
function showFloatingCart() {
    const floatingCart = document.getElementById('floating-cart-button');
    if (floatingCart) {
        floatingCart.style.display = 'flex';
    }
}

function hideFloatingCart() {
    const floatingCart = document.getElementById('floating-cart-button');
    if (floatingCart) {
        floatingCart.style.display = 'none';
    }
}

function updateFloatingCartFromLocal() {
    const stats = getCartStats();
    const floatingCart = document.getElementById('floating-cart-button');
    if (!floatingCart) return;
    
    const itemsText = floatingCart.querySelector('.floating-cart-items');
    const totalText = floatingCart.querySelector('.floating-cart-total');
    
    if (itemsText) {
        itemsText.textContent = stats.total_items + ' items';
    }
    if (totalText) {
        totalText.textContent = '$' + stats.total;
    }
    
    // Update header cart badge
    const headerBadge = document.getElementById('header-cart-badge');
    if (headerBadge) {
        if (stats.total_items > 0) {
            headerBadge.textContent = stats.total_items;
            headerBadge.style.display = 'flex';
        } else {
            headerBadge.style.display = 'none';
        }
    }
    
    // Show if there are items, hide if empty
    if (stats.total_items > 0) {
        showFloatingCart();
    } else {
        hideFloatingCart();
    }
}

// Show payment view - Global function
window.showPaymentView = function() {
    const cartView = document.getElementById('cart-view');
    const paymentView = document.getElementById('payment-view');
    
    if (cartView && paymentView) {
        cartView.style.display = 'none';
        paymentView.style.display = 'block';
        loadPaymentView();
    }
};

// Show cart view - Global function
window.showCartView = function() {
    const cartView = document.getElementById('cart-view');
    const paymentView = document.getElementById('payment-view');
    
    if (cartView && paymentView) {
        cartView.style.display = 'block';
        paymentView.style.display = 'none';
    }
};

// Load payment view with order summary - Global function
function loadPaymentView() {
    const stats = getCartStats();
    
    // Update payment totals
    const subtotalEl = document.getElementById('payment-subtotal');
    const totalEl = document.getElementById('payment-total');
    const grandTotalEl = document.getElementById('payment-grand-total');
    
    if (subtotalEl) {
        subtotalEl.textContent = '$' + stats.subtotal;
    }
    if (totalEl) {
        totalEl.textContent = '$' + stats.total;
    }
    if (grandTotalEl) {
        grandTotalEl.textContent = '$' + stats.total;
    }
    
    // Update wallet balance
    fetchWalletBalance();
}

// Prepare checkout - send localStorage cart to server - Global function
window.prepareCheckout = function(event) {
    event.preventDefault();
    const cart = getCart();
    const cartDataInput = document.getElementById('cart-data-input');
    if (cartDataInput) {
        // Convert object to array for checkout
        const cartArray = Object.values(cart);
        cartDataInput.value = JSON.stringify(cartArray);
    }
    
    // Submit form
    const form = document.getElementById('checkout-form');
    if (form) {
        // Clear localStorage only after successful submission
        clearCartLocal();
        form.submit();
    }
};

// Auto-open cart when item is added (check URL parameter)
$(document).ready(function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('cart') === 'open') {
        toggleCart();
    }
    
    // Load cart on page load if sidebar is open
    if (cartOpen) {
        loadCart();
    }
    
    // Initialize cart from localStorage
    function initializeCartFromLocalStorage() {
        const cart = getCart();
        const stats = getCartStats();
        
        // Update product cards based on localStorage cart
        Object.keys(cart).forEach(productId => {
            const item = cart[productId];
            const productCard = document.querySelector(`[data-product-id="${productId}"]`);
            if (productCard && !productCard.querySelector('.quantity-controls')) {
                updateProductCardUI(parseInt(productId), item.quantity);
            } else if (productCard) {
                const quantityDisplay = productCard.querySelector(`#quantity-${productId}`);
                if (quantityDisplay) {
                    quantityDisplay.textContent = item.quantity;
                }
                productCard.classList.add('in-cart');
            }
        });
        
        // Update floating cart button
        if (stats.total_items > 0) {
            updateFloatingCartFromLocal();
        } else {
            hideFloatingCart();
        }
    }
    
    // Initialize on page load
    initializeCartFromLocalStorage();
    
    // Fetch wallet balance on page load (in case cart is already open)
    fetchWalletBalance();
});
</script>
@endsection

