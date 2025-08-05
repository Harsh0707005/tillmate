<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Payment Successful</title>
    <style>
        body { 
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; 
            text-align: center; 
            padding: 0;
            margin: 0;
            background: #f5f7fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            max-width: 100%;
            width: 100%;
            padding: 20px;
            box-sizing: border-box;
        }
        .success-box {
            background: white;
            border-radius: 8px;
            padding: 30px 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            max-width: 400px;
            margin: 0 auto;
            border-top: 4px solid #10b981;
        }
        .success-icon {
            font-size: 48px;
            color: #10b981;
            margin-bottom: 15px;
        }
        h1 {
            color: #0f172a;
            margin: 0 0 10px;
            font-size: 22px;
            font-weight: 600;
        }
        p {
            color: #64748b;
            margin: 0 0 20px;
            line-height: 1.5;
        }
        .transaction-id {
            font-size: 13px;
            color: #94a3b8;
            margin-top: 20px;
            word-break: break-all;
        }
        @media (max-height: 400px) {
            .success-box {
                padding: 15px;
            }
            .success-icon {
                font-size: 36px;
                margin-bottom: 10px;
            }
            h1 {
                font-size: 18px;
            }
            p {
                font-size: 14px;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-box">
            <div class="success-icon">✓</div>
            <h1>Payment Successful</h1>
            <p>{{ $message ?? 'Your payment has been processed successfully.' }}</p>
            @if(!empty($transactionId))
                <div class="transaction-id">Transaction ID: {{ $transactionId }}</div>
            @endif
        </div>
    </div>
    <script>
        // Notify parent window about successful payment
        window.addEventListener('DOMContentLoaded', function() {
            try {
                // Notify parent window
                if (window.parent !== window) {
                    window.parent.postMessage({
                        type: 'payment_complete',
                        status: 'success',
                        message: '{{ $message }}',
                        transactionId: '{{ $transactionId ?? '' }}',
                        timestamp: new Date().toISOString()
                    }, '*');
                    
                    // Optional: Auto-close the iframe after a delay
                    setTimeout(function() {
                        window.parent.postMessage({ type: 'close_iframe' }, '*');
                    }, 2000);
                }
            } catch (e) {
                console.error('Error in payment success handler:', e);
            }
        });
    </script>
</body>
</html>
