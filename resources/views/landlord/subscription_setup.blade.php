<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Set Up Subscription - Tillmate</title>
    <link rel="icon" type="image/png" href="{{url('landlord/images/logo', $general_setting->site_logo)}}" />
    <link href="landlord/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preload" as="style" onload="this.onload=null;this.rel='stylesheet'" href="landlord/css/plugins.css">
    <link href="landlord/css/common-style.css" rel="stylesheet">
    <link rel="preload" href="<?php echo asset('vendor/font-awesome/css/font-awesome.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <script src="https://js.stripe.com/v3/"></script>
    <style>
        :root { --theme-color: #f16232; }
        .package-card {
            border: 2px solid #e8e8e9;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .package-card:hover {
            border-color: #2d71f8;
            box-shadow: 0 4px 12px rgba(45, 113, 248, 0.15);
        }
        .package-card.selected {
            border-color: #2d71f8;
            background: #f0f7ff;
        }
        .subscription-type-toggle {
            display: flex;
            gap: 12px;
            margin: 20px 0;
            justify-content: center;
        }
        .subscription-type-btn {
            padding: 12px 24px;
            border: 2px solid #e8e8e9;
            border-radius: 8px;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
        }
        .subscription-type-btn.active {
            border-color: #2d71f8;
            background: #2d71f8;
            color: white;
        }
        #payment-section {
            display: none;
            margin-top: 30px;
        }
        #stripe-card-element {
            padding: 12px;
            border: 1px solid #e8e8e9;
            border-radius: 8px;
            margin: 20px 0;
        }
        .btn-primary-custom {
            background: #2d71f8;
            color: white;
            padding: 14px 32px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
        }
        .btn-primary-custom:hover {
            background: #1e5fd8;
        }
        .btn-primary-custom:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <section class="mt-0 pt-0">
        <div class="container">
            <div class="row">
                <div class="col-md-10 offset-md-1 hero-text mt-3 mb-5">
                    <center><a href="{{url('/')}}"><img src="{{url('landlord/images/logo', $general_setting->site_logo)}}" alt="Brand logo" style="max-width: 150px; margin-bottom: 30px"></a></center>
                    
                    <h1 class="heading h2 text-center">Choose Your Plan</h1>
                    <p class="text-center mb-4">Select a package and subscription type to continue</p>
                    
                    <form id="subscription-form">
                        @csrf
                        <input type="hidden" name="tenant_id" value="{{ $subdomain }}">
                        <input type="hidden" name="email" value="{{ $tenant->email ?? '' }}">
                        
                        <!-- Subscription Type Toggle -->
                        <div class="subscription-type-toggle">
                            <button type="button" class="subscription-type-btn active" data-type="monthly">Monthly</button>
                            <button type="button" class="subscription-type-btn" data-type="yearly">Yearly</button>
                        </div>
                        <input type="hidden" name="subscription_type" value="monthly" id="subscription_type">
                        
                        <!-- Package Selection -->
                        <div class="row">
                            @foreach($packages as $package)
                            <div class="col-md-4">
                                <div class="package-card" data-package-id="{{ $package->id }}" data-monthly-price="{{ $package->monthly_fee }}" data-yearly-price="{{ $package->yearly_fee }}">
                                    <h3>{{ $package->name }}</h3>
                                    <div class="package-price">
                                        <span class="monthly-price">${{ number_format($package->monthly_fee, 2) }}/month</span>
                                        <span class="yearly-price" style="display: none;">${{ number_format($package->yearly_fee, 2) }}/year</span>
                                    </div>
                                    <input type="radio" name="package_id" value="{{ $package->id }}" id="package-{{ $package->id }}" style="display: none;">
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <!-- Payment Section -->
                        <div id="payment-section">
                            <h3 class="text-center mb-3">Payment Details</h3>
                            <div id="stripe-card-element"></div>
                            <div id="card-errors" role="alert" style="color: #dc3545; margin: 10px 0;"></div>
                            <button type="submit" class="btn-primary-custom" id="submit-btn">
                                <span id="button-text">Complete Subscription</span>
                                <span id="spinner" style="display: none;">Processing...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    
    <script>
        const stripePublicKey = '{{ env("STRIPE_PUBLIC_KEY") }}';
        if (!stripePublicKey || stripePublicKey === '') {
            alert('Stripe is not configured. Please contact support.');
        }
        
        const stripe = Stripe(stripePublicKey);
        const elements = stripe.elements();
        const cardElement = elements.create('card');
        cardElement.mount('#stripe-card-element');
        
        let selectedPackageId = null;
        let subscriptionType = 'monthly';
        let subscriptionData = null;
        
        // Subscription type toggle
        document.querySelectorAll('.subscription-type-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.subscription-type-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                subscriptionType = this.dataset.type;
                document.getElementById('subscription_type').value = subscriptionType;
                updatePackagePrices();
            });
        });
        
        // Package selection
        document.querySelectorAll('.package-card').forEach(card => {
            card.addEventListener('click', function() {
                document.querySelectorAll('.package-card').forEach(c => c.classList.remove('selected'));
                this.classList.add('selected');
                const packageId = this.dataset.packageId;
                selectedPackageId = packageId;
                document.getElementById('package-' + packageId).checked = true;
                showPaymentSection();
            });
        });
        
        function updatePackagePrices() {
            document.querySelectorAll('.package-card').forEach(card => {
                const monthlyPrice = card.dataset.monthlyPrice;
                const yearlyPrice = card.dataset.yearlyPrice;
                const priceSpan = card.querySelector('.package-price');
                
                if (subscriptionType === 'monthly') {
                    priceSpan.innerHTML = '<span class="monthly-price">$' + parseFloat(monthlyPrice).toFixed(2) + '/month</span>';
                } else {
                    priceSpan.innerHTML = '<span class="yearly-price">$' + parseFloat(yearlyPrice).toFixed(2) + '/year</span>';
                }
            });
        }
        
        function showPaymentSection() {
            if (selectedPackageId) {
                document.getElementById('payment-section').style.display = 'block';
            }
        }
        
        // Form submission
        document.getElementById('subscription-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            if (!selectedPackageId) {
                alert('Please select a package');
                return;
            }
            
            const submitBtn = document.getElementById('submit-btn');
            const buttonText = document.getElementById('button-text');
            const spinner = document.getElementById('spinner');
            
            submitBtn.disabled = true;
            buttonText.style.display = 'none';
            spinner.style.display = 'inline';
            
            try {
                // Create subscription
                const response = await fetch('{{ route("stripe.create.subscription") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        package_id: selectedPackageId,
                        subscription_type: subscriptionType,
                        email: document.querySelector('input[name="email"]').value,
                        tenant_id: document.querySelector('input[name="tenant_id"]').value
                    })
                });
                
                const data = await response.json();
                
                if (!response.ok) {
                    throw new Error(data.error || 'Failed to create subscription');
                }
                
                subscriptionData = data;
                
                // Confirm payment or setup intent
                let paymentMethodId = null;
                
                if (data.intent_type === 'payment') {
                    const { error, paymentIntent } = await stripe.confirmCardPayment(
                        data.client_secret,
                        {
                            payment_method: {
                                card: cardElement,
                            }
                        }
                    );
                    
                    if (error) {
                        throw new Error(error.message);
                    }
                    
                    paymentMethodId = paymentIntent.payment_method;
                } else if (data.intent_type === 'setup') {
                    const { error, setupIntent } = await stripe.confirmCardSetup(
                        data.client_secret,
                        {
                            payment_method: {
                                card: cardElement,
                            }
                        }
                    );
                    
                    if (error) {
                        throw new Error(error.message);
                    }
                    
                    paymentMethodId = setupIntent.payment_method;
                } else {
                    throw new Error('Unknown intent type');
                }
                
                // Set default payment method and confirm subscription
                const confirmResponse = await fetch('{{ route("stripe.confirm.subscription") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        subscription_id: data.subscription_id,
                        payment_method_id: paymentMethodId,
                        tenant_id: document.querySelector('input[name="tenant_id"]').value
                    })
                });
                
                const confirmData = await confirmResponse.json();
                
                if (!confirmResponse.ok) {
                    throw new Error(confirmData.error || 'Failed to confirm subscription');
                }
                
                // Redirect to dashboard
                window.location.href = confirmData.redirect_url;
                
            } catch (error) {
                alert('Error: ' + error.message);
                submitBtn.disabled = false;
                buttonText.style.display = 'inline';
                spinner.style.display = 'none';
            }
        });
        
        // Card element errors
        cardElement.on('change', function(event) {
            const displayError = document.getElementById('card-errors');
            if (event.error) {
                displayError.textContent = event.error.message;
            } else {
                displayError.textContent = '';
            }
        });
    </script>
</body>
</html>

