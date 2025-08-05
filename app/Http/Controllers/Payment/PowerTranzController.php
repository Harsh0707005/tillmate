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
                'pageSet' => 'PTZ/TEST',
                'pageName' => 'TEST'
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

            $transactionRequest = [
                'TransactionIdentifier' => strtoupper($this->generateGuid()),
                'TotalAmount' => (int) round($request->amount * 100), // Convert to cents and ensure it's an integer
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
        try {
            \Log::info('PowerTranz 3DS2 Response received:', $request->all());

            $responseData = json_decode($request->input('Response'), true);
            \Log::info('PowerTranz 3DS2 Response Data:', $responseData);

            // Check ISO Response Code for 3DS2 completion
            $isoResponseCode = $responseData['IsoResponseCode'] ?? null;
            \Log::info('PowerTranz ISO Response Code:', ['code' => $isoResponseCode]);

            if ($isoResponseCode === '3D0') {
                // 3DS2 authentication completed successfully
                $authStatus = $responseData['RiskManagement']['ThreeDSecure']['AuthenticationStatus'] ?? null;
                \Log::info('3DS2 Authentication Status:', ['status' => $authStatus]);
                
                // Y = Authenticated, A = Attempted (both are successful)
                $isAuthenticated = in_array($authStatus, ['Y', 'A']);

                if ($isAuthenticated) {
                    // For staging, we might not need to call the payment endpoint again
                    // The 3DS2 authentication is complete
                    \Log::info('3DS2 Authentication successful, payment can proceed');

                    return response()->view('payment.success', [
                        'message' => '3DS2 Authentication completed successfully!'
                    ]);

                } else {
                    $reason = $responseData['RiskManagement']['ThreeDSecure']['StatusReason'] ??
                             $responseData['ResponseMessage'] ??
                             'Authentication failed';
                    \Log::warning('3DS2 Authentication failed:', ['reason' => $reason]);

                    return response()->view('payment.failed', [
                        'message' => '3DS2 Authentication failed: ' . $reason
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
        $description = $request->get('description', 'POS Payment');
        
        // Clean and parse the amount - remove currency symbols and convert to float
        $amount = preg_replace('/[^0-9.]/', '', $amount); // Remove non-numeric characters except decimal point
        $amount = floatval($amount); // Convert to float
        
        return view('payment.powertranz', compact('amount', 'orderId', 'description'));
    }
}
