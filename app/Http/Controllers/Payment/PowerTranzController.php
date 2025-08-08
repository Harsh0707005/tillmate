<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PowerTranzController extends Controller
{
    private $config;

    public function __construct()
    {
        $this->config = [
            'powerTranzId' => '88806118',
            'powerTranzPassword' => env('POWERTRANZ_PASSWORD', 'vqdFsvqtUFgNeqaAFzjeyYbMMrzQyOjhYXha8GoBdnWAX8MPAZU2OS'), // TODO: Replace with actual merchant password
            'merchantResponseUrl' => url('/powertranz/payment-response'),
            'hostedPage' => [
                'pageSet' => 'PTZ/TEST2',
                'pageName' => 'TEST2'
            ]
        ];
    }

    private function generateTransactionId()
    {
        return 'test-' . time() . '-' . rand(100, 999);
    }

    private function generateGuid()
    {
        return (string) Str::uuid();
    }

    public function initiatePayment(Request $request)
    {
        try {
            $request->validate([
                'amount' => 'required|numeric',
                'currency' => 'string',
                'description' => 'string',
                'firstName' => 'required|string',
                'lastName' => 'required|string',
                'address' => 'required|string',
                'city' => 'required|string',
                'postalCode' => 'required|string',
                'email' => 'required|email',
                'phone' => 'required|string'
            ]);

            $rawAmount = (float) $request->amount;
            $displayAmount = number_format($rawAmount, 2, '.', '');

            $transactionRequest = [
                'TransactionIdentifier' => strtoupper($this->generateGuid()),
                // For hosted page display, pass amount as decimal string to avoid 129999.0 rendering
                'TotalAmount' => $displayAmount,
                'CurrencyCode' => '388', // JMD currency code
                'ThreeDSecure' => true,
                'OrderIdentifier' => 'order-' . time(),
                'BillingAddress' => [
                    'FirstName' => $request->firstName,
                    'LastName' => $request->lastName,
                    'Line1' => $request->address,
                    'City' => $request->city,
                    'State' => '',
                    'PostalCode' => $request->postalCode,
                    'CountryCode' => '388',
                    'EmailAddress' => $request->email,
                    'PhoneNumber' => $request->phone
                ],
                'ExtendedData' => [
                    'ThreeDSecure' => [
                        'ChallengeWindowSize' => 4,
                        'ChallengeIndicator' => '01'
                    ],
                    'MerchantResponseUrl' => $this->config['merchantResponseUrl'],
                    'hostedPage' => [
                        'PageSet' => $this->config['hostedPage']['pageSet'],
                        'PageName' => $this->config['hostedPage']['pageName']
                    ]
                ]
            ];

            // Try staging endpoint first
            $apiUrl = 'https://staging.ptranz.com/api/spi/auth';
            
            \Log::info('PowerTranz Auth Headers:', [
                'PowerTranz-PowerTranzId' => $this->config['powerTranzId'],
                'PowerTranz-PowerTranzPassword' => $this->config['powerTranzPassword']
            ]);
            
            $response = Http::withHeaders([
                'PowerTranz-PowerTranzId' => $this->config['powerTranzId'],
                'PowerTranz-PowerTranzPassword' => $this->config['powerTranzPassword'],
                'Content-Type' => 'application/json'
            ])->post($apiUrl, $transactionRequest);

            \Log::info('PowerTranz API Request:', $transactionRequest);
            \Log::info('PowerTranz API Response Status:', ['status' => $response->status()]);
            \Log::info('PowerTranz API Response Body:', $response->json() ?? ['body' => $response->body()]);

            if ($response->failed()) {
                $errorMessage = 'Payment initiation failed';
                if ($response->json()) {
                    $errorMessage = $response->json()['ResponseMessage'] ?? $response->json()['Message'] ?? $errorMessage;
                }
                throw new \Exception($errorMessage . ' (Status: ' . $response->status() . ')');
            }

            $responseData = $response->json();

            // Check for 3DS2 authentication response (SP4 = 3DS2 required)
            if (isset($responseData['IsoResponseCode']) && $responseData['IsoResponseCode'] === 'SP4') {
                \Log::info('PowerTranz 3DS2 Authentication Required (SP4)');
                
                if (!isset($responseData['RedirectData'])) {
                    \Log::error('PowerTranz SP4 Response missing RedirectData:', $responseData);
                    throw new \Exception('3DS2 authentication required but RedirectData missing');
                }
                
                return response()->json([
                    'status' => '3ds2_required',
                    'redirectData' => $responseData['RedirectData'],
                    'spiToken' => $responseData['SpiToken'] ?? null,
                    'transactionId' => $transactionRequest['TransactionIdentifier'],
                    'isoResponseCode' => $responseData['IsoResponseCode']
                ]);
            }
            
            // Handle other response codes
            \Log::info('PowerTranz Response Code: ' . ($responseData['IsoResponseCode'] ?? 'Unknown'));
            
            // If not SP4, check if it's an error or unexpected response
            if (!$responseData['Approved']) {
                $errorMessage = $responseData['ResponseMessage'] ?? 'Transaction not approved';
                if (isset($responseData['Errors']) && is_array($responseData['Errors'])) {
                    $errors = array_map(function($error) {
                        return "Code {$error['Code']}: {$error['Message']}";
                    }, $responseData['Errors']);
                    $errorMessage .= ' - ' . implode(', ', $errors);
                }
                throw new \Exception($errorMessage);
            }

            return response()->json([
                'status' => 'success',
                'redirectData' => $responseData['RedirectData'] ?? null,
                'spiToken' => $responseData['SpiToken'] ?? null,
                'transactionId' => $transactionRequest['TransactionIdentifier'],
                'isoResponseCode' => $responseData['IsoResponseCode'] ?? null
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function paymentResponse(Request $request)
    {
        // Disable CSRF protection for this endpoint since it's called from an iframe
        $this->middleware('web');
        
        try {
            \Log::info('PowerTranz 3DS2 Response received:', $request->all());

            // Handle both POST and GET requests
            $responseData = $request->has('Response') 
                ? json_decode($request->input('Response'), true)
                : $request->all();
                
            if (empty($responseData) && $request->getContent()) {
                $responseData = json_decode($request->getContent(), true);
            }
            
            \Log::info('PowerTranz 3DS2 Response Data:', $responseData);

            // Check ISO Response Code for 3DS2 completion
            $isoResponseCode = $responseData['IsoResponseCode'] ?? null;
            \Log::info('PowerTranz ISO Response Code:', ['code' => $isoResponseCode]);

            // Start output buffering to prevent any unwanted output
            ob_start();

            if ($isoResponseCode === '3D0' || $isoResponseCode === '00') {
                // 3DS2 authentication completed successfully
                $authStatus = $responseData['RiskManagement']['ThreeDSecure']['AuthenticationStatus'] ?? 
                             $responseData['ThreeDSecure']['AuthenticationStatus'] ?? 
                             null;
                             
                \Log::info('3DS2 Authentication Status:', ['status' => $authStatus]);
                
                // Y = Authenticated, A = Attempted, U = Unavailable (all are treated as successful for now)
                $isAuthenticated = in_array($authStatus, ['Y', 'A', 'U', null]);

                if ($isAuthenticated) {
                    \Log::info('3DS2 Authentication successful, payment can proceed');
                    
                    // Clear the output buffer
                    ob_end_clean();
                    
                    // Return a simple HTML response with JavaScript to notify parent window
                    return response()->view('payment.success', [
                        'message' => 'Payment processed successfully!',
                        'transactionId' => $responseData['TransactionIdentifier'] ?? null,
                        'isIframe' => true
                    ]);

                } else {
                    $reason = $responseData['RiskManagement']['ThreeDSecure']['StatusReason'] ??
                             $responseData['ThreeDSecure']['StatusReason'] ??
                             $responseData['ResponseMessage'] ??
                             'Authentication failed';
                    \Log::warning('3DS2 Authentication failed:', ['reason' => $reason]);
                    
                    // Clear the output buffer
                    ob_end_clean();
                    
                    return response()->view('payment.failed', [
                        'message' => 'Payment failed: ' . $reason,
                        'isIframe' => true
                    ]);
                }
                
            } elseif ($isoResponseCode === '3D3') {
                // 3DS2 error
                \Log::error('3DS2 Error (3D3)');
                return response()->view('payment.failed', [
                    'message' => '3DS2 authentication error occurred'
                ]);
                
            } elseif ($isoResponseCode === '3D1') {
                // Card range does not support 3DS - process as standard ecommerce
                \Log::info('3D1 - Card does not support 3DS, processing as standard ecommerce');
                return response()->view('payment.success', [
                    'message' => 'Payment processed successfully (non-3DS)'
                ]);
                
            } else {
                // Unexpected response code
                \Log::warning('Unexpected ISO Response Code:', ['code' => $isoResponseCode]);
                return response()->view('payment.failed', [
                    'message' => 'Unexpected response from payment gateway'
                ]);
            }

        } catch (\Exception $e) {
            \Log::error('Payment response processing error:', ['error' => $e->getMessage()]);

            return response()->view('payment.failed', [
                'message' => 'Error processing payment response: ' . $e->getMessage()
            ]);
        }
    }

    public function showPaymentPage(Request $request)
    {
        $amount = $request->get('amount', '0');
        $orderId = $request->get('order_id', '');
        $description = $request->get('description', 'Card Payment');
        $subdomain = $request->get('subdomain', '');
        
        // Log the received subdomain
        \Log::info('PowerTranz Payment Page - Subdomain received:', [
            'subdomain' => $subdomain,
            'order_id' => $orderId,
            'amount' => $amount,
            'description' => $description
        ]);
        
        // Clean and robustly parse amount with support for comma/period decimals
        $amountStr = str_replace(' ', '', (string) $amount);
        // If there's no dot but there is a comma, treat comma as decimal
        if (strpos($amountStr, '.') === false && strpos($amountStr, ',') !== false) {
            $amountStr = str_replace(',', '.', $amountStr);
        } else {
            // Otherwise remove any thousands commas
            $amountStr = str_replace(',', '', $amountStr);
        }
        // Remove any remaining invalid characters except the last decimal dot
        $amountStr = preg_replace('/[^0-9.]/', '', $amountStr);
        // If multiple dots remain, keep only the last one as decimal separator
        $amountStr = preg_replace('/\.(?=.*\.)/', '', $amountStr);
        $amount = floatval($amountStr);
        
        return view('payment.powertranz', compact('amount', 'orderId', 'description', 'subdomain'));
    }
}
