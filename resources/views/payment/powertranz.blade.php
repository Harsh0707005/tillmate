<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - PowerTranz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Arial', sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .payment-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .payment-header {
            background: linear-gradient(45deg, #4CAF50, #45a049);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .payment-body {
            padding: 30px;
        }
        .amount-display {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            margin-bottom: 30px;
            border-left: 5px solid #4CAF50;
        }
        .form-control {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            margin-bottom: 15px;
        }
        .form-control:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
        }
        .btn-pay {
            background: linear-gradient(45deg, #4CAF50, #45a049);
            border: none;
            border-radius: 8px;
            padding: 15px 30px;
            font-size: 18px;
            font-weight: bold;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
        }
        .btn-pay:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
        }
        .btn-pay:disabled {
            opacity: 0.6;
            transform: none;
        }
        .iframe-container {
            margin-top: 30px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .loading {
            text-align: center;
            padding: 40px;
        }
        .spinner-border {
            color: #4CAF50;
        }
        .status-message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .status-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        .status-error {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        /* Mobile enhancements */
        @media (max-width: 576px) {
            body {
                padding: 12px 0;
            }
            .payment-container {
                margin: 0 12px;
                border-radius: 12px;
                box-shadow: 0 6px 20px rgba(0,0,0,0.18);
            }
            .payment-header {
                padding: 18px;
            }
            .payment-header h2 {
                font-size: 20px;
                line-height: 1.2;
                margin-bottom: 6px;
            }
            .payment-header p {
                font-size: 12px;
                margin: 0;
            }
            .payment-body {
                padding: 18px;
            }
            .amount-display {
                padding: 14px;
                margin-bottom: 18px;
                border-left-width: 4px;
            }
            .amount-display h4 {
                font-size: 14px;
                margin-bottom: 6px;
            }
            .amount-display h2 {
                font-size: 22px;
            }
            .amount-display p {
                font-size: 12px;
            }
            .form-label {
                font-size: 12px;
                margin-bottom: 4px;
            }
            .form-control {
                font-size: 16px; /* prevent iOS zoom */
                padding: 10px 12px;
            }
            .btn-pay {
                font-size: 16px;
                padding: 12px 16px;
            }
            .status-message {
                padding: 12px;
                margin-bottom: 14px;
                font-size: 14px;
            }
            .iframe-container {
                margin-top: 18px;
            }
            #payment-iframe {
                height: 420px;
            }
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <div class="payment-header">
            <h2><i class="fas fa-credit-card"></i> Secure Payment</h2>
            <p class="mb-0">Complete your payment securely with PowerTranz</p>
        </div>
        
        <div class="payment-body">
            <div class="amount-display">
                <h4 class="mb-2">Payment Amount</h4>
                <h2 class="text-success mb-0">JMD $<span id="amount-display">{{ number_format($amount, 2) }}</span></h2>
                @if($description)
                <p class="text-muted mt-2">{{ $description }}</p>
                @endif
                @if(isset($subdomain) && $subdomain)
                <p class="text-muted mt-2"><small>Subdomain: {{ $subdomain }}</small></p>
                @endif
            </div>

            <div id="status-message"></div>

            <form id="payment-form">
                <div class="row g-2">
                    <div class="col-12 col-md-6">
                        <label for="firstName" class="form-label">First Name *</label>
                        <input type="text" class="form-control" id="firstName" name="firstName" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="lastName" class="form-label">Last Name *</label>
                        <input type="text" class="form-control" id="lastName" name="lastName" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address *</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number *</label>
                    <input type="tel" class="form-control" id="phone" name="phone" required>
                </div>
                
                <div class="mb-3">
                    <label for="address" class="form-label">Address *</label>
                    <input type="text" class="form-control" id="address" name="address" required>
                </div>
                
                <div class="row g-2">
                    <div class="col-8 col-md-8">
                        <label for="city" class="form-label">City *</label>
                        <input type="text" class="form-control" id="city" name="city" required>
                    </div>
                    <div class="col-4 col-md-4">
                        <label for="postalCode" class="form-label">Postal Code *</label>
                        <input type="text" class="form-control" id="postalCode" name="postalCode" required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-pay mt-4" id="pay-button">
                    <span id="button-text">Proceed to Payment</span>
                    <span id="button-spinner" class="spinner-border spinner-border-sm ms-2" style="display: none;"></span>
                </button>
            </form>

            <div id="iframe-container" class="iframe-container" style="display: none;">
                <div id="iframe-loading" class="loading">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3">Processing your payment...</p>
                </div>
                <iframe id="payment-iframe" src="" width="100%" height="540" frameborder="0" style="display: none; border: 0; border-radius: 10px;"></iframe>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
    <script>
        const paymentForm = document.getElementById('payment-form');
        const payButton = document.getElementById('pay-button');
        const buttonText = document.getElementById('button-text');
        const buttonSpinner = document.getElementById('button-spinner');
        const iframeContainer = document.getElementById('iframe-container');
        const iframeLoading = document.getElementById('iframe-loading');
        const paymentIframe = document.getElementById('payment-iframe');
        const statusMessage = document.getElementById('status-message');

        // const orderId = @json($orderId);
        
        // Log subdomain from query parameters
        const urlParams = new URLSearchParams(window.location.search);
        const subdomainFromUrl = urlParams.get('subdomain');
        const orderId = urlParams.get('order_id');
        console.log('Debug - Subdomain received in query parameter:', subdomainFromUrl);
        console.log('Debug - All query parameters:', Object.fromEntries(urlParams.entries()));

        function safeClose() {
            try { window.open('', '_self'); } catch (e) {}
            try { window.close(); } catch (e) {}
        }

        function showStatus(message, isError = false) {
            statusMessage.innerHTML = `<div class="status-message ${isError ? 'status-error' : 'status-success'}">${message}</div>`;
        }

        function hideStatus() {
            statusMessage.innerHTML = '';
        }

        async function notifyTenant(status, orderId, subdomain) {
            try {
                const res = await fetch(`https://${subdomain}.tillmatepos.com/powertranz-transaction-update`, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        order_id: orderId,
                        status: status
                    })
                })
                const json = await res.json();
                console.log('Tenant status update response:', json);
            } catch (e) {
                console.log('Tenant status update failed:', e);
            }
        }

        paymentForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            hideStatus();
            payButton.disabled = true;
            buttonText.textContent = 'Processing...';
            buttonSpinner.style.display = 'inline-block';

            const formData = new FormData(paymentForm);
            const data = {
                amount: {{ $amount }},
                currency: 'JMD',
                description: '{{ $description }}',
                firstName: formData.get('firstName'),
                lastName: formData.get('lastName'),
                email: formData.get('email'),
                phone: formData.get('phone'),
                address: formData.get('address'),
                city: formData.get('city'),
                postalCode: formData.get('postalCode'),
                subdomain: subdomainFromUrl || '{{ $subdomain ?? '' }}'
            };

            try {
                const response = await fetch('/powertranz/initiate-payment', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.error || 'Payment initiation failed');
                }

                console.log('PowerTranz Response:', result);

                // Handle 3DS2 authentication required (SP4)
                if (result.status === '3ds2_required' && result.isoResponseCode === 'SP4') {
                    showStatus('3DS2 Authentication Required - Loading secure payment form...');
                    
                    // Store order ID for later use
                    const powerTranzOrderId = result.orderId;
                    console.log('PowerTranz Order ID:', powerTranzOrderId);
                    
                    // Note: SpiToken expires in 5 minutes - user must complete 3DS2 quickly
                    console.log('⚠️ SpiToken expires in 5 minutes - complete 3DS2 authentication quickly');
                    
                    // Show iframe container
                    iframeContainer.style.display = 'block';
                    paymentForm.style.display = 'none';

                    // Inject RedirectData into iframe for 3DS2 authentication
                    const iframeDoc = paymentIframe.contentDocument || paymentIframe.contentWindow.document;
                    iframeDoc.open();
                    iframeDoc.write(result.redirectData);
                    iframeDoc.close();

                    // Show iframe and hide loading
                    setTimeout(() => {
                        iframeLoading.style.display = 'none';
                        paymentIframe.style.display = 'block';
                        showStatus('Complete the 3DS2 authentication in the form below');
                    }, 1000);
                    
                } else if (result.status === 'success') {
                    // Direct success (no 3DS2 required)
                    showStatus('✅ Payment processed successfully!');
                    await notifyTenant('completed', orderId, subdomainFromUrl);
                    setTimeout(() => { safeClose(); }, 5000);
                    
                } else {
                    // Unexpected response
                    throw new Error('Unexpected response from payment gateway');
                }

                // Listen for 3DS2 completion messages from iframe
                window.addEventListener('message', async (event) => {
                    console.log('Received message:', event.data);
                    
                    if (event.data === 'payment_success' || (event.data && event.data.type === 'payment_complete' && event.data.status === 'success')) {
                        showStatus('✅ 3DS2 Authentication completed successfully!');
                        const txId = event.data.transactionId || null;
                        await notifyTenant('completed', orderId, subdomainFromUrl);
                        setTimeout(() => { safeClose(); }, 5000);
                    } else if (event.data === 'payment_failed' || (event.data && event.data.type === 'payment_complete' && event.data.status === 'failed')) {
                        showStatus('❌ 3DS2 Authentication failed. Please try again.', true);
                        const txId = event.data.transactionId || null;
                        await notifyTenant('failed', orderId, subdomainFromUrl);
                    // After failure, close the payment page after 5 seconds
                    setTimeout(() => { safeClose(); }, 5000);
                    }
                });
                
                // Also listen for iframe load events to detect 3DS2 completion
                paymentIframe.addEventListener('load', function() {
                    try {
                        const iframeUrl = paymentIframe.contentWindow.location.href;
                        console.log('Iframe loaded URL:', iframeUrl);
                        
                        // Check if URL indicates completion
                        if (iframeUrl.includes('payment-response') || iframeUrl.includes('3D0')) {
                            showStatus('✅ 3DS2 Authentication completed!');
                        }
                    } catch (e) {
                        // Cross-origin restrictions - this is normal
                        console.log('Iframe cross-origin (normal for 3DS2)');
                    }
                });

            } catch (error) {
                console.error('Payment error:', error);
                await notifyTenant('failed', orderId, subdomainFromUrl);
                showStatus('❌ ' + error.message, true);
                
                payButton.disabled = false;
                buttonText.textContent = 'Proceed to Payment';
                buttonSpinner.style.display = 'none';
            }
        });
    </script>
</body>
</html>
