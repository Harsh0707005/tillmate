<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Payment Failed</title>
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
        .error-box {
            background: white;
            border-radius: 8px;
            padding: 30px 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            max-width: 400px;
            margin: 0 auto;
            border-top: 4px solid #ef4444;
        }
        .error-icon {
            font-size: 48px;
            color: #ef4444;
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
        .action-buttons {
            margin-top: 20px;
        }
        .btn {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-retry {
            background: #3b82f6;
            color: white;
            border: 1px solid #3b82f6;
        }
        .btn-close {
            background: white;
            color: #64748b;
            border: 1px solid #e2e8f0;
            margin-left: 10px;
        }
        @media (max-height: 400px) {
            .error-box {
                padding: 15px;
            }
            .error-icon {
                font-size: 36px;
                margin-bottom: 10px;
            }
            h1 {
                font-size: 18px;
            }
            p {
                font-size: 14px;
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-box">
            <div class="error-icon">✕</div>
            <h1>Payment Failed</h1>
            <p>{{ $message ?? 'There was an issue processing your payment. Please try again.' }}</p>
            <div class="action-buttons">
                <button onclick="window.parent.postMessage({ type: 'retry_payment' }, '*');" class="btn btn-retry">
                    Try Again
                </button>
                <button onclick="window.parent.postMessage({ type: 'close_iframe' }, '*');" class="btn btn-close">
                    Close
                </button>
            </div>
        </div>
    </div>
    <script>
        // Notify parent window about payment failure
        window.addEventListener('DOMContentLoaded', function() {
            try {
                // Notify parent window
                if (window.parent !== window) {
                    window.parent.postMessage({
                        type: 'payment_complete',
                        status: 'failed',
                        message: '{{ $message }}',
                        timestamp: new Date().toISOString()
                    }, '*');
                }
            } catch (e) {
                console.error('Error in payment failure handler:', e);
            }
        });
    </script>
</body>
</html>
