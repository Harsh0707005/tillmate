<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile Topup Receipt</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #111827;
            background-color: #f3f4f6;
            padding: 20px;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }
        .email-header {
            background: linear-gradient(135deg, #0EA5E9 0%, #2563EB 100%);
            color: #ffffff;
            padding: 24px 20px;
            text-align: center;
        }
        .email-header h1 {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .email-header p {
            font-size: 14px;
            opacity: 0.9;
        }
        .email-body {
            padding: 24px 20px 16px;
        }
        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 8px;
        }
        .detail-card {
            background-color: #F9FAFB;
            border-radius: 8px;
            padding: 16px 16px 10px;
            margin-bottom: 16px;
            border: 1px solid #E5E7EB;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            font-size: 14px;
        }
        .detail-label {
            color: #6B7280;
        }
        .detail-value {
            font-weight: 500;
            color: #111827;
        }
        .amount {
            font-size: 20px;
            font-weight: 700;
            color: #2563EB;
        }
        .footer {
            padding: 16px 20px 20px;
            text-align: center;
            font-size: 12px;
            color: #9CA3AF;
            border-top: 1px solid #E5E7EB;
        }
        @media (max-width: 600px) {
            .detail-row {
                flex-direction: column;
                align-items: flex-start;
            }
            .detail-value {
                margin-top: 2px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>📱 Mobile Topup Successful</h1>
            <p>Your mobile topup has been processed successfully.</p>
        </div>

        <div class="email-body">
            <p style="margin-bottom: 12px; font-size: 14px;">
                Hello,
            </p>
            <p style="margin-bottom: 20px; font-size: 14px;">
                This is a receipt for your recent mobile topup.
            </p>

            <div class="detail-card">
                <div class="section-title">Topup Details</div>
                <div class="detail-row">
                    <span class="detail-label">Mobile Number</span>
                    <span class="detail-value">{{ $topup['mobile_number'] ?? 'N/A' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Operator</span>
                    <span class="detail-value">{{ $topup['operator_name'] ?? 'N/A' }}</span>
                </div>
                @if (!empty($topup['country_code']))
                <div class="detail-row">
                    <span class="detail-label">Country</span>
                    <span class="detail-value">{{ $topup['country_code'] }}</span>
                </div>
                @endif
            </div>

            <div class="detail-card">
                <div class="section-title">Payment</div>
                <div class="detail-row">
                    <span class="detail-label">Amount</span>
                    <span class="detail-value amount">
                        {{ $topup['currency'] ?? 'USD' }}
                        {{ number_format((float) ($topup['amount'] ?? 0), 2) }}
                    </span>
                </div>
                @if (!empty($topup['transaction_id']))
                <div class="detail-row">
                    <span class="detail-label">Transaction ID</span>
                    <span class="detail-value" style="font-size: 12px;">
                        {{ $topup['transaction_id'] }}
                    </span>
                </div>
                @endif
                @if (!empty($topup['transaction_date']))
                <div class="detail-row">
                    <span class="detail-label">Date &amp; Time</span>
                    <span class="detail-value">
                        {{ $topup['transaction_date'] }}
                    </span>
                </div>
                @endif
            </div>

            <p style="margin-top: 10px; font-size: 13px; color: #4B5563;">
                If you did not authorize this topup, please contact support immediately.
            </p>
        </div>

        <div class="footer">
            <p>This is an automated email. Please do not reply.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>


