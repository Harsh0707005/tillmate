<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Funding Received</title>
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
            border-bottom: 2px solid #10b981;
        }
        .content {
            padding: 30px 20px;
        }
        .amount-box {
            background: #d1fae5;
            border: 1px solid #10b981;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
        }
        .amount-value {
            font-size: 32px;
            font-weight: 600;
            color: #065f46;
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
        <h1 style="color: #030712; margin: 0;">New Funding Received!</h1>
    </div>
    
    <div class="content">
        <p>Dear {{ $data['business_name'] }} Team,</p>
        
        <p>Great news! You have received a new funding contribution.</p>
        
        <div class="amount-box">
            <div style="color: #065f46; font-size: 14px; margin-bottom: 8px;">Amount Received</div>
            <div class="amount-value">{{ $data['currency'] }} {{ $data['amount'] }}</div>
        </div>
        
        <div class="details">
            <div class="detail-row">
                <span class="detail-label">From:</span>
                <span class="detail-value">{{ $data['payer_name'] }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Email:</span>
                <span class="detail-value">{{ $data['payer_email'] }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Transaction Reference:</span>
                <span class="detail-value">{{ $data['reference'] }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Date:</span>
                <span class="detail-value">{{ $data['date'] }}</span>
            </div>
        </div>
        
        <p>The funds will be added to your wallet balance once the transaction is verified. This usually takes 24-48 hours.</p>
        
        <p>Thank you for using our platform!</p>
        
        <p>Best regards,<br>
        <strong>Tillmate Team</strong></p>
    </div>
    
    <div class="footer">
        <p>This is an automated email. Please do not reply to this message.</p>
    </div>
</body>
</html>

