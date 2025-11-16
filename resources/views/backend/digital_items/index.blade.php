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
                                        <h5 class="card-title">{{ $card['productName'] ?? 'N/A' }}</h5>
                                        <p class="card-text text-muted small">{{ $card['subCategory'] ?? '' }}</p>
                                        @php
                                            $minFace = $card['min']['faceValue'] ?? 0;
                                            $maxFace = $card['max']['faceValue'] ?? $minFace;
                                            $currency = $card['min']['faceValueCurrency'] ?? 'USD';
                                        @endphp
                                        <p class="card-text small mb-2">
                                            @if($minFace == $maxFace)
                                                <span class="badge badge-info">{{ $currency }} {{ number_format($minFace, 2) }}</span>
                                            @else
                                                <span class="badge badge-info">{{ $currency }} {{ number_format($minFace, 2) }} - {{ number_format($maxFace, 2) }}</span>
                                            @endif
                                        </p>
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
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> Mobile topups feature coming soon.
                        </div>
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

<style>
.gift-card-item {
    transition: transform 0.2s, box-shadow 0.2s;
}
.gift-card-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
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
        confirmBtn.innerHTML = '<i class="fa fa-paper-plane"></i> Send Now';
    });
});
</script>
@endsection

