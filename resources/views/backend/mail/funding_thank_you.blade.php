<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You for Your Funding</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            padding: 20px 0;
            border-bottom: 2px solid #2563eb;
        }
        .content {
            padding: 30px 20px;
        }
        .amount-box {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
        }
        .amount-value {
            font-size: 32px;
            font-weight: 600;
            color: #030712;
        }
        .details {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 500;
            color: #6b7280;
        }
        .detail-value {
            color: #030712;
        }
        .footer {
            text-align: center;
            padding: 20px 0;
            color: #6b7280;
            font-size: 14px;
            border-top: 1px solid #e5e7eb;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="color: #030712; margin: 0;">Thank You for Your Support!</h1>
    </div>
    
    <div class="content">
        <p>Dear {{ $data['payer_name'] }},</p>
        
        <p>We are incredibly grateful for your generous contribution to <strong>{{ $data['business_name'] }}</strong>.</p>
        
        <div class="amount-box">
            <div style="color: #6b7280; font-size: 14px; margin-bottom: 8px;">Your Contribution</div>
            <div class="amount-value">{{ $data['currency'] }} {{ $data['amount'] }}</div>
        </div>
        
        <div class="details">
            <div class="detail-row">
                <span class="detail-label">Transaction Reference:</span>
                <span class="detail-value">{{ $data['reference'] }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Date:</span>
                <span class="detail-value">{{ $data['date'] }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Business:</span>
                <span class="detail-value">{{ $data['business_name'] }}</span>
            </div>
        </div>
        
        <p>Your payment has been successfully processed. The business owner will receive the funds once the transaction is verified, which usually takes 24-48 hours.</p>
        
        <p>Thank you again for your support!</p>
        
        <p>Best regards,<br>
        <strong>{{ $data['business_name'] }}</strong></p>
    </div>
    
    <div class="footer">
        <p>This is an automated email. Please do not reply to this message.</p>
    </div>
</body>
</html>

