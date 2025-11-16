@extends('backend.layout.main')

@section('title', 'Digital Items')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">
                        <i class="dripicons-cart"></i> Digital Products
                    </h3>
                    <div class="wallet-balance-display">
                        <small class="text-muted">Wallet Balance:</small>
                        <strong id="wallet-balance-amount" class="text-primary ml-2">
                            <i class="fa fa-spinner fa-spin"></i> Loading...
                        </strong>
                    </div>
                </div>
                <div class="card-body">
                    @if($error)
                    <div class="alert alert-danger">
                        <i class="fa fa-exclamation-circle"></i> {{ $error }}
                    </div>
                    @endif

                    <!-- Tab Switcher -->
                    <div class="mb-4 border-bottom">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'gift-cards' ? 'active' : '' }}" 
                                   href="{{ route('digital-items.index', ['tab' => 'gift-cards']) }}">
                                    <i class="fa fa-gift"></i> Gift Cards
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'topups' ? 'active' : '' }}" 
                                   href="{{ route('digital-items.index', ['tab' => 'topups']) }}">
                                    <i class="fa fa-mobile"></i> Mobile Topups
                                </a>
                            </li>
                        </ul>
                    </div>

                    @if($activeTab === 'gift-cards')
                    <!-- Gift Cards Tab -->
                    <div class="gift-cards-section">
                        <!-- Search and Filter -->
                        <form method="GET" action="{{ route('digital-items.index') }}" class="mb-4">
                            <input type="hidden" name="tab" value="gift-cards">
                            <div class="row">
                                <div class="col-md-6 col-lg-8 mb-3">
                                    <div class="input-group">
                                        <input type="text" 
                                               name="search" 
                                               class="form-control" 
                                               placeholder="Search gift cards..." 
                                               value="{{ $search }}">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="submit">
                                                <i class="fa fa-search"></i> Search
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-4 mb-3">
                                    <select name="countryCode" class="form-control selectpicker" data-live-search="true" onchange="this.form.submit()">
                                        <option value="">All Countries</option>
                                        @foreach($countries as $country)
                                        <option value="{{ $country['code'] }}" {{ $countryCode === $country['code'] ? 'selected' : '' }}>
                                            {{ $country['name'] }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </form>

                        @if(count($giftCards) > 0)
                        <!-- Gift Cards Grid -->
                        <div class="row" id="gift-cards-grid">
                            @foreach($giftCards as $card)
                            <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                                <div class="card h-100 gift-card-item">
                                    @if(isset($card['imageUrl']) && $card['imageUrl'])
                                    <img src="{{ $card['imageUrl'] }}" 
                                         class="card-img-top" 
                                         alt="{{ $card['productName'] ?? 'Gift Card' }}"
                                         style="height: 160px; object-fit: cover;">
                                    @else
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 160px;">
                                        <i class="fa fa-gift fa-4x text-muted"></i>
                                    </div>
                                    @endif
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title mb-1">{{ $card['productName'] ?? 'N/A' }}</h5>
                                        @if(!empty($card['subCategory']))
                                        <p class="card-text text-muted small mb-3">{{ $card['subCategory'] }}</p>
                                        @endif
                                        <div class="mt-auto">
                                            <button class="btn btn-primary btn-block btn-send-gift-card" 
                                                    data-card='@json($card)'>
                                                <i class="fa fa-paper-plane"></i> Send
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($hasNextPage || $page > 1)
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div>
                                <p class="text-muted mb-0">
                                    Showing {{ ($page - 1) * 20 + 1 }} - {{ min($page * 20, $totalCards) }} of {{ $totalCards }} gift cards
                                </p>
                            </div>
                            <div>
                                @if($page > 1)
                                <a href="{{ route('digital-items.index', array_merge(request()->query(), ['page' => $page - 1])) }}" 
                                   class="btn btn-secondary">
                                    <i class="fa fa-chevron-left"></i> Previous
                                </a>
                                @endif
                                @if($hasNextPage)
                                <a href="{{ route('digital-items.index', array_merge(request()->query(), ['page' => $page + 1])) }}" 
                                   class="btn btn-secondary ml-2">
                                    Next <i class="fa fa-chevron-right"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                        @endif
                        @else
                        <div class="text-center py-5">
                            <i class="fa fa-gift fa-4x text-muted mb-3"></i>
                            <p class="text-muted">No gift cards found.</p>
                        </div>
                        @endif
                    </div>
                    @elseif($activeTab === 'topups')
                    <!-- Mobile Topups Tab -->
                    <div class="topups-section">
                        <!-- Search -->
                        <form method="GET" action="{{ route('digital-items.index') }}" class="mb-4">
                            <input type="hidden" name="tab" value="topups">
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <div class="input-group">
                                        <input type="text"
                                               name="search"
                                               class="form-control"
                                               placeholder="Search by operator, country..."
                                               value="{{ $search }}">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="submit">
                                                <i class="fa fa-search"></i> Search
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>

                        @if(!empty($topupProducts) && count($topupProducts) > 0)
                        <div class="row" id="topups-grid">
                            @foreach($topupProducts as $product)
                            <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                                <div class="card h-100 topup-product-item">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div class="flex-grow-1 pr-2">
                                                <h5 class="card-title mb-1">
                                                    {{ $product['productName'] ?? 'Topup Product' }}
                                                </h5>
                                                @if(!empty($product['operatorName']))
                                                <p class="card-text text-muted small mb-0">
                                                    {{ $product['operatorName'] }}
                                                </p>
                                                @endif
                                            </div>
                                            @if(!empty($product['countryCode']))
                                            <span class="badge badge-primary">
                                                {{ $product['countryCode'] }}
                                            </span>
                                            @endif
                                        </div>
                                        <div class="mt-auto">
                                            <button class="btn btn-primary btn-block btn-send-topup"
                                                    data-product='@json($product)'>
                                                <i class="fa fa-paper-plane"></i> Send Topup
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-5">
                            <i class="fa fa-mobile fa-4x text-muted mb-3"></i>
                            <p class="text-muted">
                                {{ $search ? 'No topup products found matching your search.' : 'No topup products available.' }}
                            </p>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Send Gift Card Modal -->
<div class="modal fade" id="sendGiftCardModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa fa-paper-plane"></i> Send Gift Card
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <img id="modal-card-image" src="" class="img-fluid rounded mb-3" alt="Gift Card">
                    </div>
                    <div class="col-md-8">
                        <h5 id="modal-card-name"></h5>
                        <p class="text-muted" id="modal-card-category"></p>
                        
                        <div class="alert alert-info" id="modal-card-range-info" style="display:none;">
                            <small>
                                <strong>Amount Range:</strong> 
                                <span id="modal-range-text"></span>
                            </small>
                        </div>
                        
                        <form id="send-gift-card-form">
                            <div class="form-group">
                                <label>Recipient Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="recipient_name" id="recipient-name" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Recipient Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="recipient_email" id="recipient-email" required>
                            </div>
                            
                            <div class="form-group">
                                <label>
                                    Amount <span class="text-danger">*</span>
                                    <span class="text-muted small" id="modal-amount-range"></span>
                                </label>
                                <input type="number" 
                                       class="form-control" 
                                       name="amount" 
                                       id="modal-card-amount-input" 
                                       step="0.01"
                                       required>
                                <small class="form-text text-muted" id="modal-decimal-warning" style="display:none;">
                                    Only whole numbers allowed.
                                </small>
                            </div>
                            
                            <div class="alert alert-danger" id="modal-amount-error" style="display:none;"></div>
                            
                            <input type="hidden" name="sku_id" id="modal-card-sku-id">
                            <input type="hidden" name="product_name" id="modal-card-product-name">
                            <input type="hidden" name="min_value" id="modal-min-value">
                            <input type="hidden" name="max_value" id="modal-max-value">
                            <input type="hidden" name="allow_decimal" id="modal-allow-decimal">
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="btn-confirm-send">
                    <i class="fa fa-paper-plane"></i> Send Gift Card
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Send Topup Modal -->
<div class="modal fade" id="sendTopupModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa fa-mobile"></i> Send Mobile Topup
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="send-topup-form">
                    <div class="form-group">
                        <label>Product</label>
                        <p class="mb-1 font-weight-bold" id="topup-product-name"></p>
                        <p class="text-muted small mb-0" id="topup-operator-info"></p>
                    </div>

                    <div class="form-group">
                        <label>Mobile Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="topup-mobile" placeholder="e.g. 447123456789" required>
                        <small class="form-text text-muted" id="topup-mobile-format"></small>
                    </div>

                    <div class="form-group">
                        <label>Recipient Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="topup-email" required>
                    </div>

                    <div class="form-group">
                        <label>
                            Amount <span class="text-danger">*</span>
                            <span class="text-muted small" id="topup-amount-range"></span>
                        </label>
                        <input type="number"
                               class="form-control"
                               id="topup-amount"
                               step="0.01"
                               required>
                    </div>

                    <div class="alert alert-danger" id="topup-error" style="display:none;"></div>
                    <div class="alert alert-success" id="topup-success" style="display:none;"></div>

                    <input type="hidden" id="topup-product-id">
                    <input type="hidden" id="topup-sku-id">
                    <input type="hidden" id="topup-country-code">
                    <input type="hidden" id="topup-min-value">
                    <input type="hidden" id="topup-max-value">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="btn-confirm-topup">
                    <i class="fa fa-paper-plane"></i> Send Topup
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.gift-card-item {
    transition: transform 0.2s, box-shadow 0.2s;
    border: 1px solid #e5e7eb;
}
.gift-card-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.gift-card-item .card-title {
    font-size: 1rem;
    font-weight: 600;
    color: #111827;
    line-height: 1.3;
}
.gift-card-item .card-img-top {
    border-bottom: 1px solid #e5e7eb;
}
.topup-product-item {
    transition: transform 0.2s, box-shadow 0.2s;
    border: 1px solid #e5e7eb;
}
.topup-product-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.topup-product-item .card-title {
    font-size: 1rem;
    font-weight: 600;
    color: #111827;
    line-height: 1.3;
}
.nav-tabs .nav-link {
    color: #666;
}
.nav-tabs .nav-link.active {
    color: #667eea;
    border-bottom-color: #667eea;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentCardData = null;
    let currentTopupProduct = null;
    let currentTopupSku = null;
    
    // Load wallet balance
    function loadWalletBalance() {
        fetch('{{ route("digital-items.wallet-balance") }}')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('wallet-balance-amount').innerHTML = 
                        data.currency + ' ' + parseFloat(data.balance).toFixed(2);
                } else {
                    document.getElementById('wallet-balance-amount').innerHTML = 
                        '<span class="text-danger">Error loading balance</span>';
                }
            })
            .catch(error => {
                console.error('Failed to load wallet balance:', error);
                document.getElementById('wallet-balance-amount').innerHTML = 
                    '<span class="text-danger">N/A</span>';
            });
    }
    
    // Load balance on page load
    loadWalletBalance();
    
    // Handle gift card send button clicks
    document.querySelectorAll('.btn-send-gift-card').forEach(function(btn) {
        btn.addEventListener('click', function() {
            currentCardData = JSON.parse(this.getAttribute('data-card'));
            
            // Extract face value data
            const minFace = currentCardData.min?.faceValue || 0;
            const maxFace = currentCardData.max?.faceValue || minFace;
            const currency = currentCardData.min?.faceValueCurrency || 'USD';
            const allowDecimal = currentCardData.allowDecimal !== false; // Default to true
            const isFixed = (minFace === maxFace);
            
            // Populate modal basic info
            document.getElementById('modal-card-name').textContent = currentCardData.productName || 'N/A';
            document.getElementById('modal-card-category').textContent = currentCardData.subCategory || '';
            document.getElementById('modal-card-sku-id').value = currentCardData.skuId || '';
            document.getElementById('modal-card-product-name').value = currentCardData.productName || '';
            
            // Store validation data
            document.getElementById('modal-min-value').value = minFace;
            document.getElementById('modal-max-value').value = maxFace;
            document.getElementById('modal-allow-decimal').value = allowDecimal ? '1' : '0';
            
            // Set image
            const imgEl = document.getElementById('modal-card-image');
            if (currentCardData.imageUrl) {
                imgEl.src = currentCardData.imageUrl;
                imgEl.style.display = 'block';
            } else {
                imgEl.style.display = 'none';
            }
            
            // Setup amount input
            const amountInput = document.getElementById('modal-card-amount-input');
            const amountRange = document.getElementById('modal-amount-range');
            const rangeInfo = document.getElementById('modal-card-range-info');
            const rangeText = document.getElementById('modal-range-text');
            const decimalWarning = document.getElementById('modal-decimal-warning');
            
            // Set amount range text
            if (isFixed) {
                amountRange.textContent = '(' + currency + ' ' + minFace.toFixed(2) + ')';
                amountInput.value = minFace;
                amountInput.readOnly = true;
                amountInput.classList.add('bg-light');
                rangeInfo.style.display = 'none';
            } else {
                amountRange.textContent = '(' + currency + ' ' + minFace.toFixed(2) + ' - ' + maxFace.toFixed(2) + ')';
                amountInput.value = '';
                amountInput.readOnly = false;
                amountInput.classList.remove('bg-light');
                rangeText.textContent = currency + ' ' + minFace.toFixed(2) + ' - ' + maxFace.toFixed(2);
                rangeInfo.style.display = 'block';
            }
            
            // Set step for decimal handling
            amountInput.step = allowDecimal ? '0.01' : '1';
            decimalWarning.style.display = allowDecimal ? 'none' : 'block';
            
            // Set min/max attributes
            amountInput.min = minFace;
            amountInput.max = maxFace;
            
            // Clear form
            document.getElementById('recipient-name').value = '';
            document.getElementById('recipient-email').value = '';
            document.getElementById('modal-amount-error').style.display = 'none';
            
            // Show modal
            $('#sendGiftCardModal').modal('show');
        });
    });
    
    // Validate amount on input
    document.getElementById('modal-card-amount-input').addEventListener('input', function() {
        validateAmount();
    });
    
    function validateAmount() {
        const amountInput = document.getElementById('modal-card-amount-input');
        const errorDiv = document.getElementById('modal-amount-error');
        const minValue = parseFloat(document.getElementById('modal-min-value').value);
        const maxValue = parseFloat(document.getElementById('modal-max-value').value);
        const allowDecimal = document.getElementById('modal-allow-decimal').value === '1';
        const amount = parseFloat(amountInput.value);
        
        errorDiv.style.display = 'none';
        
        if (!amountInput.value || isNaN(amount)) {
            return false;
        }
        
        // Check decimal
        if (!allowDecimal && !Number.isInteger(amount)) {
            errorDiv.textContent = 'Decimal values are not allowed for this gift card.';
            errorDiv.style.display = 'block';
            return false;
        }
        
        // Check minimum
        if (amount < minValue) {
            errorDiv.textContent = 'Minimum amount is $' + minValue.toFixed(2);
            errorDiv.style.display = 'block';
            return false;
        }
        
        // Check maximum
        if (amount > maxValue) {
            errorDiv.textContent = 'Maximum amount is $' + maxValue.toFixed(2);
            errorDiv.style.display = 'block';
            return false;
        }
        
        return true;
    }
    
    // Handle confirm send button
    document.getElementById('btn-confirm-send').addEventListener('click', function() {
        const form = document.getElementById('send-gift-card-form');
        const recipientName = document.getElementById('recipient-name').value.trim();
        const recipientEmail = document.getElementById('recipient-email').value.trim();
        const errorDiv = document.getElementById('modal-amount-error');
        const confirmBtn = document.getElementById('btn-confirm-send');
        
        // Reset error
        errorDiv.style.display = 'none';
        
        // Validate recipient name
        if (!recipientName) {
            errorDiv.textContent = 'Recipient name is required.';
            errorDiv.style.display = 'block';
            document.getElementById('recipient-name').focus();
            return;
        }
        
        // Validate recipient email
        if (!recipientEmail || !recipientEmail.includes('@')) {
            errorDiv.textContent = 'Valid recipient email is required.';
            errorDiv.style.display = 'block';
            document.getElementById('recipient-email').focus();
            return;
        }
        
        // Validate amount
        if (!validateAmount()) {
            return;
        }
        
        // All validations passed
        if (form.checkValidity()) {
            const formData = {
                skuId: parseInt(document.getElementById('modal-card-sku-id').value),
                skuName: document.getElementById('modal-card-product-name').value,
                amount: parseFloat(document.getElementById('modal-card-amount-input').value),
                recipientName: recipientName,
                recipientEmail: recipientEmail,
                minValue: parseFloat(document.getElementById('modal-min-value').value),
                maxValue: parseFloat(document.getElementById('modal-max-value').value),
                allowDecimal: document.getElementById('modal-allow-decimal').value === '1',
                currency: currentCardData?.min?.faceValueCurrency || 'USD',
            };
            
            // Disable button and show loading
            confirmBtn.disabled = true;
            const originalText = confirmBtn.innerHTML;
            confirmBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing...';
            
            // Send purchase request
            fetch('{{ route("digital-items.purchase-gift-card") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Success!
                    errorDiv.className = 'alert alert-success';
                    errorDiv.innerHTML = '<i class="fa fa-check-circle"></i> ' + data.message;
                    errorDiv.style.display = 'block';
                    
                    // Clear form
                    form.reset();
                    
                    // Show success for 2 seconds then close
                    setTimeout(function() {
                        $('#sendGiftCardModal').modal('hide');
                        
                        // Reload wallet balance
                        loadWalletBalance();
                        
                        // Show success notification on main page
                        if (typeof toastr !== 'undefined') {
                            toastr.success('Gift card sent successfully to ' + formData.recipientEmail);
                        } else {
                            alert('Gift card sent successfully to ' + formData.recipientEmail + '!\nNew balance: $' + (data.data.new_balance || 0).toFixed(2));
                        }
                        
                        // Reset for next use
                        errorDiv.className = 'alert alert-danger';
                        errorDiv.style.display = 'none';
                    }, 2000);
                } else {
                    // Error from server
                    errorDiv.className = 'alert alert-danger';
                    errorDiv.textContent = data.error || 'Failed to purchase gift card. Please try again.';
                    errorDiv.style.display = 'block';
                    
                    // Re-enable button
                    confirmBtn.disabled = false;
                    confirmBtn.innerHTML = originalText;
                }
            })
            .catch(error => {
                console.error('Purchase error:', error);
                errorDiv.className = 'alert alert-danger';
                errorDiv.textContent = 'Network error. Please check your connection and try again.';
                errorDiv.style.display = 'block';
                
                // Re-enable button
                confirmBtn.disabled = false;
                confirmBtn.innerHTML = originalText;
            });
        } else {
            form.reportValidity();
        }
    });
    
    // Reset button state when modal closes
    $('#sendGiftCardModal').on('hidden.bs.modal', function() {
        const confirmBtn = document.getElementById('btn-confirm-send');
        confirmBtn.disabled = false;
        confirmBtn.innerHTML = '<i class="fa fa-paper-plane"></i> Send Gift Card';
    });

    // =========================
    // Mobile Topups Integration
    // =========================

    // Handle topup send button clicks
    document.querySelectorAll('.btn-send-topup').forEach(function(btn) {
        btn.addEventListener('click', function() {
            currentTopupProduct = JSON.parse(this.getAttribute('data-product'));

            // Reset state
            currentTopupSku = null;
            document.getElementById('topup-mobile').value = '';
            document.getElementById('topup-email').value = '';
            document.getElementById('topup-amount').value = '';
            document.getElementById('topup-error').style.display = 'none';
            document.getElementById('topup-success').style.display = 'none';

            // Populate product info
            document.getElementById('topup-product-name').textContent = currentTopupProduct.productName || 'Topup Product';
            document.getElementById('topup-operator-info').textContent =
                (currentTopupProduct.operatorName || '') +
                (currentTopupProduct.countryCode ? ' (' + currentTopupProduct.countryCode + ')' : '');

            document.getElementById('topup-product-id').value = currentTopupProduct.productId || '';
            document.getElementById('topup-country-code').value = currentTopupProduct.countryCode || '';

            // Load SKU for this product from backend (mirrors Node /api/topups/skus)
            const skuUrl = '{{ route("digital-items.topups-skus") }}' + '?productId=' + encodeURIComponent(currentTopupProduct.productId);
            document.getElementById('topup-mobile-format').textContent = '';
            document.getElementById('topup-amount-range').textContent = '';

            fetch(skuUrl)
                .then(response => response.json())
                .then(data => {
                    if (!data.success || !data.skus || !data.skus.length) {
                        throw new Error(data.message || 'Could not load topup details');
                    }

                    currentTopupSku = data.skus[0];

                    // Use faceValueInWalletCurrency for wallet charge amount
                    const minFace = currentTopupSku.min?.faceValueInWalletCurrency || 0;
                    const maxFace = currentTopupSku.max?.faceValueInWalletCurrency || 0;

                    document.getElementById('topup-min-value').value = minFace || '';
                    document.getElementById('topup-max-value').value = maxFace || '';

                    const amountRangeEl = document.getElementById('topup-amount-range');
                    if (minFace && maxFace && maxFace > 0 && minFace !== maxFace) {
                        amountRangeEl.textContent = '(' + minFace.toFixed(2) + ' - ' + maxFace.toFixed(2) + ')';
                    } else if (minFace && (!maxFace || maxFace === minFace)) {
                        amountRangeEl.textContent = '(' + minFace.toFixed(2) + ')';
                        document.getElementById('topup-amount').value = minFace.toFixed(2);
                    }

                    // Phone format helper
                    const formatEl = document.getElementById('topup-mobile-format');
                    const localLen = currentTopupSku.localPhoneNumberLength;
                    const prefixes = currentTopupSku.internationalCountryCode || [];
                    if (localLen && prefixes && prefixes.length) {
                        const example = prefixes[0] + 'X'.repeat(localLen);
                        const prefixText = prefixes.join(', ');
                        formatEl.textContent = 'Format: ' + prefixText + ' + ' + localLen + ' digits. Example: ' + example;
                    } else {
                        formatEl.textContent = 'Enter in international format without + prefix (digits only).';
                    }
                })
                .catch(error => {
                    console.error('Topup SKU load error:', error);
                    const errDiv = document.getElementById('topup-error');
                    errDiv.textContent = 'We cannot display this at the moment, please try again later.';
                    errDiv.style.display = 'block';
                });

            // Show modal
            $('#sendTopupModal').modal('show');
        });
    });

    function validateTopupForm() {
        const mobile = document.getElementById('topup-mobile').value.trim();
        const email = document.getElementById('topup-email').value.trim();
        const amountStr = document.getElementById('topup-amount').value.trim();
        const errorDiv = document.getElementById('topup-error');

        errorDiv.style.display = 'none';
        errorDiv.className = 'alert alert-danger';

        if (!mobile) {
            errorDiv.textContent = 'Mobile number is required.';
            errorDiv.style.display = 'block';
            return false;
        }

        if (!/^[0-9]+$/.test(mobile)) {
            errorDiv.textContent = 'Mobile number should contain only digits (no + or spaces).';
            errorDiv.style.display = 'block';
            return false;
        }

        if (!email || !email.includes('@')) {
            errorDiv.textContent = 'A valid email address is required.';
            errorDiv.style.display = 'block';
            return false;
        }

        const amount = parseFloat(amountStr);
        if (!amountStr || isNaN(amount) || amount <= 0) {
            errorDiv.textContent = 'Valid amount is required.';
            errorDiv.style.display = 'block';
            return false;
        }

        const minValue = parseFloat(document.getElementById('topup-min-value').value || '0');
        const maxValue = parseFloat(document.getElementById('topup-max-value').value || '0');

        if (minValue && amount < minValue) {
            errorDiv.textContent = 'Amount must be at least ' + minValue.toFixed(2) + '.';
            errorDiv.style.display = 'block';
            return false;
        }
        if (maxValue && maxValue > 0 && amount > maxValue) {
            errorDiv.textContent = 'Amount must not exceed ' + maxValue.toFixed(2) + '.';
            errorDiv.style.display = 'block';
            return false;
        }

        // Phone format validation if SKU metadata available
        if (currentTopupSku && currentTopupSku.localPhoneNumberLength && currentTopupSku.internationalCountryCode && currentTopupSku.internationalCountryCode.length > 0) {
            const allowedPrefixes = currentTopupSku.internationalCountryCode;
            const localLength = currentTopupSku.localPhoneNumberLength;

            const matchesAnyPrefix = allowedPrefixes.some(function(prefix) {
                if (!mobile.startsWith(prefix)) return false;
                const localPartLength = mobile.length - prefix.length;
                return localPartLength === localLength;
            });

            if (!matchesAnyPrefix) {
                const prefixesText = allowedPrefixes.join(', ');
                errorDiv.textContent =
                    'Mobile number format is invalid for this operator. It must start with one of: ' +
                    prefixesText + ' and have exactly ' + localLength + ' digits after the prefix.';
                errorDiv.style.display = 'block';
                return false;
            }
        }

        return true;
    }

    // Handle confirm topup button
    document.getElementById('btn-confirm-topup').addEventListener('click', function() {
        const errorDiv = document.getElementById('topup-error');
        const successDiv = document.getElementById('topup-success');
        const confirmBtn = document.getElementById('btn-confirm-topup');

        errorDiv.style.display = 'none';
        successDiv.style.display = 'none';

        if (!currentTopupProduct || !currentTopupSku) {
            errorDiv.textContent = 'Topup details are not loaded yet. Please try again.';
            errorDiv.style.display = 'block';
            return;
        }

        if (!validateTopupForm()) {
            return;
        }

        const payload = {
            skuId: parseInt(document.getElementById('topup-sku-id').value || currentTopupSku.skuId),
            productId: currentTopupProduct.productId,
            productName: currentTopupProduct.productName,
            mobile: document.getElementById('topup-mobile').value.trim(),
            email: document.getElementById('topup-email').value.trim(),
            amount: parseFloat(document.getElementById('topup-amount').value.trim()),
            countryCode: currentTopupProduct.countryCode || null,
            minValue: parseFloat(document.getElementById('topup-min-value').value || '0') || null,
            maxValue: parseFloat(document.getElementById('topup-max-value').value || '0') || null,
            currency: 'USD',
        };

        // Set SKU id hidden for completeness
        document.getElementById('topup-sku-id').value = payload.skuId;

        confirmBtn.disabled = true;
        const originalText = confirmBtn.innerHTML;
        confirmBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing...';

        fetch('{{ route("digital-items.topups-send") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify(payload),
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                successDiv.textContent = data.message || 'Topup sent successfully!';
                successDiv.style.display = 'block';

                // Refresh wallet balance
                loadWalletBalance();

                setTimeout(function() {
                    $('#sendTopupModal').modal('hide');
                    successDiv.style.display = 'none';
                }, 2000);
            } else {
                errorDiv.textContent = data.error || 'Failed to send topup. Please try again.';
                errorDiv.style.display = 'block';
            }
        })
        .catch(function(error) {
            console.error('Topup send error:', error);
            errorDiv.textContent = 'Network error. Please check your connection and try again.';
            errorDiv.style.display = 'block';
        })
        .finally(function() {
            confirmBtn.disabled = false;
            confirmBtn.innerHTML = originalText;
        });
    });
});
</script>
@endsection

