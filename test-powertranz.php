<?php
// Simple Powertranz credential test script
require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\Http;

// Test credentials
$powerTranzId = '88806118';
$powerTranzPassword = 'vqdFsvqtUFgNeqaAFzjeyYbMMrzQyOjhYXha8GoBdnWAX8MPAZU2OS';

// Minimal test request
$testRequest = [
    'TransactionIdentifier' => 'test-' . time(),
    'TotalAmount' => 1.00,
    'CurrencyCode' => '388',
    'ThreeDSecure' => true,
    'OrderIdentifier' => 'test-order-' . time(),
    'BillingAddress' => [
        'FirstName' => 'Test',
        'LastName' => 'User',
        'Line1' => 'Test Address',
        'City' => 'Test City',
        'State' => '',
        'PostalCode' => '12345',
        'CountryCode' => '388',
        'EmailAddress' => 'test@example.com',
        'PhoneNumber' => '1234567890'
    ],
    'ExtendedData' => [
        'ThreeDSecure' => [
            'ChallengeWindowSize' => 4,
            'ChallengeIndicator' => '01'
        ],
        'MerchantResponseUrl' => 'https://tillmatepos.com/test-response',
        'hostedPage' => [
            'PageSet' => 'PTZ/TEST',
            'PageName' => 'TEST'
        ]
    ]
];

echo "Testing Powertranz Credentials...\n";
echo "Merchant ID: $powerTranzId\n";
echo "Password: " . substr($powerTranzPassword, 0, 3) . "***\n\n";

// Test both endpoints
$endpoints = [
    'Staging' => 'https://staging.ptranz.com/api/spi/auth',
    'Production' => 'https://gateway.ptranz.com/api/spi/auth'
];

foreach ($endpoints as $name => $url) {
    echo "Testing $name endpoint: $url\n";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($testRequest));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Powertranz-PowertranzId: ' . $powerTranzId,
        'Powertranz-PowertranzPassword: ' . $powerTranzPassword,
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "HTTP Status: $httpCode\n";
    
    if ($response) {
        $data = json_decode($response, true);
        if ($data) {
            echo "Response: " . json_encode($data, JSON_PRETTY_PRINT) . "\n";
            
            if (isset($data['Errors'])) {
                echo "ERRORS FOUND:\n";
                foreach ($data['Errors'] as $error) {
                    echo "  - Code {$error['Code']}: {$error['Message']}\n";
                }
            }
            
            if (isset($data['RedirectData'])) {
                echo "SUCCESS: RedirectData found!\n";
            }
        } else {
            echo "Invalid JSON response: $response\n";
        }
    } else {
        echo "No response received\n";
    }
    
    echo "\n" . str_repeat("-", 50) . "\n\n";
}
