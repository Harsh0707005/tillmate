<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Fund Business - Tillmate</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/dripicons@2.0.0/webfont/webfont.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f9fafb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .fund-link-container {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            width: 100%;
            padding: 40px;
        }

        .fund-link-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .business-logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 16px;
            border-radius: 8px;
            object-fit: contain;
            background: #f9fafb;
            padding: 8px;
        }

        .business-name {
            font-size: 20px;
            font-weight: 600;
            color: #030712;
            margin-bottom: 8px;
        }

        .fund-link-title {
            font-size: 24px;
            font-weight: 600;
            color: #030712;
            margin-bottom: 8px;
        }

        .fund-link-subtitle {
            font-size: 14px;
            color: #6b7280;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 500;
            color: #030712;
            margin-bottom: 8px;
            display: block;
        }

        .form-input {
            width: 100%;
            height: 48px;
            padding: 8px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            font-size: 16px;
            color: #030712;
            background: #fff;
            transition: border-color 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: #2563eb;
        }

        .form-input::placeholder {
            color: #6a7282;
        }

        .amount-section {
            margin-bottom: 24px;
        }

        .amount-label {
            font-size: 14px;
            font-weight: 500;
            color: #030712;
            margin-bottom: 8px;
            display: block;
        }

        .amount-display {
            font-size: 32px;
            font-weight: 600;
            color: #030712;
            text-align: center;
            padding: 20px;
            background: #f9fafb;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        .amount-input {
            width: 100%;
            height: 48px;
            padding: 8px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            font-size: 16px;
            color: #030712;
            background: #fff;
            transition: border-color 0.2s;
        }

        .amount-input:focus {
            outline: none;
            border-color: #2563eb;
        }

        .amount-input::placeholder {
            color: #6a7282;
        }

        .info-banner {
            background: #f3f3f3;
            border-radius: 4px;
            padding: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            color: #434343;
            line-height: 1.5;
        }

        .stripe-card-container {
            margin-bottom: 24px;
        }

        .stripe-card-label {
            font-size: 14px;
            font-weight: 500;
            color: #030712;
            margin-bottom: 8px;
            display: block;
        }

        .stripe-card-element {
            height: 48px;
            padding: 8px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: #fff;
            transition: border-color 0.2s;
        }

        .stripe-card-element:focus-within {
            border-color: #2563eb;
            outline: none;
        }

        .error-message {
            color: #dc2626;
            font-size: 14px;
            margin-top: 8px;
            display: none;
        }

        .error-message.show {
            display: block;
        }

        .btn-pay {
            width: 100%;
            height: 48px;
            background: #2d71f8;
            border: none;
            border-radius: 12px;
            color: #fff;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-pay:hover:not(:disabled) {
            background: #2563eb;
        }

        .btn-pay:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .success-container {
            text-align: center;
            padding: 40px 20px;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 24px;
            border-radius: 50%;
            background: #d1fae5;
            color: #10b981;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
        }

        .success-title {
            font-size: 20px;
            font-weight: 600;
            color: #030712;
            margin-bottom: 12px;
        }

        .success-message {
            font-size: 16px;
            color: #6b7280;
            margin-bottom: 24px;
        }

        .success-reference {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 16px;
        }

        .success-reference-label {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .success-reference-value {
            font-size: 14px;
            font-weight: 600;
            color: #030712;
            font-family: 'Courier New', monospace;
        }

        @media (max-width: 768px) {
            .fund-link-container {
                padding: 24px;
            }

            .fund-link-title {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="fund-link-container">
        <div id="payment-form">
            <div class="fund-link-header">
                @if($businessLogo)
                    <img src="{{ url('logo', $businessLogo) }}" alt="{{ $businessName }}" class="business-logo">
                @endif
                <h2 class="business-name">{{ $businessName }}</h2>
                <h1 class="fund-link-title">Fund Business</h1>
                <p class="fund-link-subtitle">Support this business by adding funds to their wallet</p>
            </div>

            <!-- Payer Information -->
            <div class="form-group">
                <label class="form-label" for="payer-name">Your Name <span style="color: #dc2626;">*</span></label>
                <input 
                    type="text" 
                    id="payer-name" 
                    class="form-input" 
                    placeholder="Enter your full name"
                    required
                >
                <div id="payer-name-error" class="error-message"></div>
            </div>

            <div class="form-group">
                <label class="form-label" for="payer-email">Your Email <span style="color: #dc2626;">*</span></label>
                <input 
                    type="email" 
                    id="payer-email" 
                    class="form-input" 
                    placeholder="Enter your email address"
                    required
                >
                <div id="payer-email-error" class="error-message"></div>
            </div>

            @if($isFixedAmount)
                <div class="amount-section">
                    <label class="amount-label">Amount</label>
                    <div class="amount-display">{{ $currency }} {{ number_format($amount, 2) }}</div>
                </div>
            @else
                <div class="amount-section">
                    <label class="amount-label" for="amount-input">Amount</label>
                    <input 
                        type="number" 
                        id="amount-input" 
                        class="amount-input" 
                        placeholder="Enter amount (minimum 0.50)"
                        min="0.5"
                        step="0.01"
                        required
                    >
                    <div id="amount-error" class="error-message"></div>
                </div>
            @endif

            <div class="info-banner">
                Funds will be converted to Store Credit and cannot be withdrawn.
            </div>

            <div id="stripe-card-container" style="display: none;">
                <div class="stripe-card-container">
                    <label class="stripe-card-label">Card Details</label>
                    <div id="card-element" class="stripe-card-element"></div>
                    <div id="card-errors" class="error-message"></div>
                </div>
            </div>

            <button type="button" id="btn-pay" class="btn-pay">
                <span id="btn-text">Continue to Payment</span>
            </button>
        </div>

        <div id="success-container" style="display: none;">
            <div class="success-container">
                <div class="success-icon">
                    <i class="dripicons-checkmark"></i>
                </div>
                <h2 class="success-title">Payment Successful!</h2>
                <p class="success-message">Your payment has been processed successfully.</p>
                <div class="success-reference">
                    <div class="success-reference-label">Transaction Reference</div>
                    <div class="success-reference-value" id="success-reference"></div>
                </div>
                <p class="info-banner" style="margin-bottom: 0;">
                    The business owner will receive the funds once the transaction is verified. This usually takes 24-48 hours.
                </p>
            </div>
        </div>
    </div>

    <script src="https://js.stripe.com/v3/"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        (function() {
            const stripe = Stripe('{{ $stripePublicKey }}');
            const elements = stripe.elements();
            let card = null;
            let clientSecret = null;
            let currentTxRef = null;
            const tenantId = '{{ $tenantId }}';
            const isFixedAmount = {{ $isFixedAmount ? 'true' : 'false' }};
            const fixedAmount = {{ $amount ?? 'null' }};
            const currency = '{{ $currency }}';

            // Initialize Stripe card element
            function initStripeCard() {
                if (!card && document.getElementById('card-element')) {
                    card = elements.create('card');
                    card.mount('#card-element');
                    card.on('change', function(event) {
                        const displayError = document.getElementById('card-errors');
                        if (event.error) {
                            displayError.textContent = event.error.message;
                            displayError.classList.add('show');
                        } else {
                            displayError.textContent = '';
                            displayError.classList.remove('show');
                        }
                    });
                }
            }

            // Handle payment button click
            document.getElementById('btn-pay').addEventListener('click', async function() {
                const btn = this;
                const btnText = document.getElementById('btn-text');
                const amountInput = document.getElementById('amount-input');
                const amountError = document.getElementById('amount-error');
                const payerNameInput = document.getElementById('payer-name');
                const payerEmailInput = document.getElementById('payer-email');
                const payerNameError = document.getElementById('payer-name-error');
                const payerEmailError = document.getElementById('payer-email-error');
                const cardContainer = document.getElementById('stripe-card-container');
                const cardErrors = document.getElementById('card-errors');

                // Validate payer information
                const payerName = payerNameInput.value.trim();
                const payerEmail = payerEmailInput.value.trim();

                if (!payerName) {
                    payerNameError.textContent = 'Please enter your name.';
                    payerNameError.classList.add('show');
                    payerNameInput.focus();
                    return;
                }
                payerNameError.textContent = '';
                payerNameError.classList.remove('show');

                if (!payerEmail || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(payerEmail)) {
                    payerEmailError.textContent = 'Please enter a valid email address.';
                    payerEmailError.classList.add('show');
                    payerEmailInput.focus();
                    return;
                }
                payerEmailError.textContent = '';
                payerEmailError.classList.remove('show');

                if (!clientSecret) {
                    // Step 1: Validate and create payment intent
                    let amount;
                    if (isFixedAmount) {
                        amount = fixedAmount;
                    } else {
                        amount = parseFloat(amountInput.value);
                        if (isNaN(amount) || amount < 0.5) {
                            amountError.textContent = 'Please enter a valid amount (minimum 0.50).';
                            amountError.classList.add('show');
                            return;
                        }
                        amountError.textContent = '';
                        amountError.classList.remove('show');
                    }

                    btn.disabled = true;
                    btnText.textContent = 'Initializing...';

                    try {
                        const response = await fetch(`/wallet/fund/${tenantId}/create-payment-intent`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ 
                                amount: amount,
                                payer_name: payerName,
                                payer_email: payerEmail
                            })
                        });

                        if (!response.ok) {
                            const errorData = await response.json().catch(() => ({}));
                            throw new Error(errorData.message || 'Failed to create payment intent');
                        }

                        const data = await response.json();
                        clientSecret = data.client_secret;
                        currentTxRef = data.reference;

                        // Make inputs readonly
                        if (!isFixedAmount) {
                            amountInput.readOnly = true;
                            amountInput.style.backgroundColor = '#f9fafb';
                        }
                        payerNameInput.readOnly = true;
                        payerNameInput.style.backgroundColor = '#f9fafb';
                        payerEmailInput.readOnly = true;
                        payerEmailInput.style.backgroundColor = '#f9fafb';

                        // Initialize Stripe and show card fields
                        initStripeCard();
                        cardContainer.style.display = 'block';
                        btnText.textContent = 'Confirm Payment';

                        // Scroll to card fields
                        cardContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    } catch (err) {
                        amountError.textContent = 'Error: ' + err.message;
                        amountError.classList.add('show');
                        clientSecret = null;
                        currentTxRef = null;
                        if (!isFixedAmount) {
                            amountInput.readOnly = false;
                            amountInput.style.backgroundColor = '';
                        }
                    } finally {
                        btn.disabled = false;
                    }
                    return;
                }

                // Step 2: Confirm payment with card details
                btn.disabled = true;
                btnText.textContent = 'Processing...';

                // Clear previous errors
                cardErrors.textContent = '';
                cardErrors.classList.remove('show');

                try {
                    const { paymentIntent, error } = await stripe.confirmCardPayment(clientSecret, {
                        payment_method: {
                            card: card
                        }
                    });

                    if (error) {
                        cardErrors.textContent = error.message;
                        cardErrors.classList.add('show');
                        btn.disabled = false;
                        btnText.textContent = 'Confirm Payment';
                        return;
                    }

                    if (paymentIntent && paymentIntent.status === 'succeeded') {
                        // Show success message
                        document.getElementById('payment-form').style.display = 'none';
                        document.getElementById('success-container').style.display = 'block';
                        document.getElementById('success-reference').textContent = currentTxRef;
                    } else {
                        cardErrors.textContent = 'Payment could not be completed. Status: ' + (paymentIntent ? paymentIntent.status : 'Unknown');
                        cardErrors.classList.add('show');
                        btn.disabled = false;
                        btnText.textContent = 'Confirm Payment';
                    }
                } catch (err) {
                    cardErrors.textContent = 'Error processing payment: ' + err.message;
                    cardErrors.classList.add('show');
                    btn.disabled = false;
                    btnText.textContent = 'Confirm Payment';
                }
            });
        })();
    </script>
</body>
</html>

