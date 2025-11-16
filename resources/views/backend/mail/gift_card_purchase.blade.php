<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>You've Received a Gift Card!</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%);
            color: #ffffff;
            padding: 30px 20px;
            text-align: center;
        }
        .email-header h1 {
            font-size: 28px;
            font-weight: 600;
            margin: 0;
        }
        .email-body {
            padding: 30px 20px;
        }
        .greeting {
            font-size: 18px;
            margin-bottom: 20px;
        }
        .gift-card-details {
            background-color: #f9fafb;
            border-radius: 8px;
            padding: 25px;
            margin: 25px 0;
            border: 2px dashed #e5e7eb;
        }
        .gift-card-details h2 {
            margin-bottom: 20px;
            color: #111827;
            font-size: 20px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 600;
            color: #6b7280;
            font-size: 14px;
        }
        .detail-value {
            color: #111827;
            font-weight: 600;
            font-family: 'Courier New', monospace;
            font-size: 16px;
            letter-spacing: 1px;
        }
        .amount-value {
            color: #4F46E5;
            font-size: 24px;
            font-weight: bold;
        }
        .redemption-info {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .redemption-info p {
            margin: 5px 0;
            color: #78350f;
        }
        .instructions {
            background-color: #f0f9ff;
            border-left: 4px solid #0ea5e9;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .instructions h3 {
            color: #0c4a6e;
            font-size: 16px;
            margin-bottom: 10px;
        }
        .instructions ol {
            margin-left: 20px;
            color: #0c4a6e;
        }
        .instructions li {
            margin: 5px 0;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #6b7280;
            font-size: 14px;
            border-top: 1px solid #e5e7eb;
        }
        .footer p {
            margin: 5px 0;
        }
        @media only screen and (max-width: 600px) {
            .detail-row {
                flex-direction: column;
                align-items: flex-start;
            }
            .detail-value {
                margin-top: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>🎁 You've Received a Gift Card!</h1>
        </div>
        
        <div class="email-body">
            <p class="greeting">Hi <strong>{{ $gift_card_data['recipient_name'] ?? 'there' }}</strong>,</p>
            
            <p style="font-size: 16px; margin-bottom: 20px;">
                Great news! You've received a <strong>{{ $gift_card_data['product_name'] ?? 'Digital Gift Card' }}</strong> 
                from <strong>{{ $gift_card_data['merchant_name'] ?? 'TillMate' }}</strong>.
            </p>
            
            <div class="gift-card-details">
                <h2>🎫 Your Gift Card Details</h2>
                
                @if(!empty($gift_card_data['card_number']))
                <div class="detail-row">
                    <span class="detail-label">Card Number:</span>
                    <span class="detail-value">{{ $gift_card_data['card_number'] }}</span>
                </div>
                @endif
                
                @if(!empty($gift_card_data['pin']))
                <div class="detail-row">
                    <span class="detail-label">PIN:</span>
                    <span class="detail-value">{{ $gift_card_data['pin'] }}</span>
                </div>
                @endif
                
                <div class="detail-row">
                    <span class="detail-label">Amount:</span>
                    <span class="detail-value amount-value">{{ $gift_card_data['currency'] ?? 'USD' }} {{ number_format($gift_card_data['amount'], 2) }}</span>
                </div>
                
                @if(!empty($gift_card_data['expiration_date']))
                <div class="detail-row">
                    <span class="detail-label">Expiration Date:</span>
                    <span class="detail-value">{{ $gift_card_data['expiration_date'] }}</span>
                </div>
                @endif
                
                @if(!empty($gift_card_data['transaction_id']))
                <div class="detail-row">
                    <span class="detail-label">Transaction ID:</span>
                    <span class="detail-value" style="font-size: 12px;">{{ $gift_card_data['transaction_id'] }}</span>
                </div>
                @endif
            </div>
            
            @if(!empty($gift_card_data['card_number']) || !empty($gift_card_data['pin']))
            <div class="redemption-info">
                <p><strong>⚠️ Important:</strong> Keep this information safe and secure.</p>
                <p>This gift card information is valuable - treat it like cash!</p>
            </div>
            @endif
            
            @if(!empty($gift_card_data['redemption_instructions']))
            <div class="instructions">
                <h3>📝 How to Redeem</h3>
                {!! nl2br(e($gift_card_data['redemption_instructions'])) !!}
            </div>
            @else
            <div class="instructions">
                <h3>📝 How to Redeem</h3>
                <ol>
                    <li>Visit the {{ $gift_card_data['product_name'] ?? 'merchant' }} website or app</li>
                    <li>Add items to your cart and proceed to checkout</li>
                    <li>Select "Gift Card" or "Redeem Code" as payment method</li>
                    <li>Enter your card number and PIN when prompted</li>
                    <li>Complete your purchase - the gift card amount will be applied!</li>
                </ol>
            </div>
            @endif
            
            <p style="margin-top: 25px; font-size: 16px;">
                Enjoy your gift card! 🎉
            </p>
        </div>
        
        <div class="footer">
            <p>This gift card was sent to you by <strong>{{ $gift_card_data['merchant_name'] ?? 'TillMate' }}</strong></p>
            <p style="margin-top: 10px; font-size: 12px; color: #9ca3af;">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>

