<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\PowerTranzTransaction;
use App\Models\TenantPowerTranzTransaction;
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

            $orderIdentifier = 'order-' . time();
            $transactionIdentifier = strtoupper($this->generateGuid());
            
            $transactionRequest = [
                'TransactionIdentifier' => $transactionIdentifier,
                // For hosted page display, pass amount as decimal string to avoid 129999.0 rendering
                'TotalAmount' => $displayAmount,
                'CurrencyCode' => '388', // JMD currency code
                'ThreeDSecure' => true,
                'OrderIdentifier' => $orderIdentifier,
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

            // Create initial pending transaction record
            $modelClass = $this->getTransactionModel();
            $modelInstance = new $modelClass;
            $fillableFields = $modelInstance->getFillable();
            
            $createData = [
                'order_id' => $orderIdentifier,
                'amount' => $displayAmount,
                'status' => $modelClass::STATUS_PENDING
            ];
            
            // Only add description and metadata if the model supports them
            if (in_array('description', $fillableFields)) {
                $createData['description'] = 'Payment initiated - awaiting 3DS authentication';
            }
            if (in_array('metadata', $fillableFields)) {
                $createData['metadata'] = array_merge($transactionRequest, [
                    'billing_info' => [
                        'firstName' => $request->firstName,
                        'lastName' => $request->lastName,
                        'email' => $request->email,
                        'phone' => $request->phone,
                        'address' => $request->address,
                        'city' => $request->city,
                        'postalCode' => $request->postalCode
                    ]
                ]);
            }
            
            // Only add transaction_id if the model supports it
            if (in_array('transaction_id', $fillableFields)) {
                $createData['transaction_id'] = $transactionIdentifier;
            }
            
                        \Log::info('PowerTranz creating transaction with data:', $createData);
            
            $initialTransaction = $modelClass::create($createData);
            
            \Log::info('PowerTranz Initial Transaction created:', ['transaction_id' => $initialTransaction->id, 'order_id' => $initialTransaction->order_id]);

            // Use the sale endpoint for combined auth + sale authorization
            $apiUrl = 'https://staging.ptranz.com/api/spi/sale';
            
            \Log::info('PowerTranz Sale Request Headers:', [
                'PowerTranz-PowerTranzId' => $this->config['powerTranzId'],
                'PowerTranz-PowerTranzPassword' => $this->config['powerTranzPassword'],
                'endpoint' => $apiUrl
            ]);
            
            $response = Http::withHeaders([
                'PowerTranz-PowerTranzId' => $this->config['powerTranzId'],
                'PowerTranz-PowerTranzPassword' => $this->config['powerTranzPassword'],
                'Content-Type' => 'application/json'
            ])->post($apiUrl, $transactionRequest);

            \Log::info('PowerTranz Sale Request:', $transactionRequest);
            \Log::info('PowerTranz Sale Response Status:', ['status' => $response->status()]);
            \Log::info('PowerTranz Sale Response Body:', $response->json() ?? ['body' => $response->body()]);

            if ($response->failed()) {
                $errorMessage = 'Sale request failed';
                if ($response->json()) {
                    $errorMessage = $response->json()['ResponseMessage'] ?? $response->json()['Message'] ?? $errorMessage;
                }
                throw new \Exception($errorMessage . ' (Status: ' . $response->status() . ')');
            }

            $responseData = $response->json();

            // Check for 3DS2 authentication response (SP4 = 3DS2 required)
            if (isset($responseData['IsoResponseCode']) && $responseData['IsoResponseCode'] === 'SP4') {
                \Log::info('PowerTranz Sale Response: 3DS2 Authentication Required (SP4)');
                
                if (!isset($responseData['RedirectData'])) {
                    \Log::error('PowerTranz SP4 Response missing RedirectData:', $responseData);
                    throw new \Exception('3DS2 authentication required but RedirectData missing');
                }
                
                return response()->json([
                    'status' => '3ds2_required',
                    'redirectData' => $responseData['RedirectData'],
                    'spiToken' => $responseData['SpiToken'] ?? null,
                    'transactionId' => $transactionRequest['TransactionIdentifier'],
                    'orderId' => $orderIdentifier,
                    'isoResponseCode' => $responseData['IsoResponseCode']
                ]);
            }
            
            // Handle other response codes
            \Log::info('PowerTranz Sale Response Code: ' . ($responseData['IsoResponseCode'] ?? 'Unknown'));
            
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
                'orderId' => $orderIdentifier,
                'isoResponseCode' => $responseData['IsoResponseCode'] ?? null
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get the appropriate transaction model based on the current context
     */
    private function getTransactionModel()
    {
        // Check if we're in a tenant context by looking for subdomain or tenant-specific indicators
        // For now, we'll use the tenant model as it has the simpler schema
        $modelClass = TenantPowerTranzTransaction::class;
        
        $modelInstance = new $modelClass;
        
        \Log::info('PowerTranz using transaction model:', [
            'model' => $modelClass,
            'fillable_fields' => $modelInstance->getFillable(),
            'table' => $modelInstance->getTable()
        ]);
        
        return $modelClass;
    }

    /**
     * Find and update an existing transaction or create a new one
     */
    private function updateOrCreateTransaction($responseData, $status, $description, $additionalMetadata = [])
    {
        $modelClass = $this->getTransactionModel();
        $modelInstance = new $modelClass;
        $fillableFields = $modelInstance->getFillable();
        
        // For tenant model, we can only search by order_id since transaction_id doesn't exist
        $transaction = $modelClass::where('order_id', $responseData['OrderIdentifier'] ?? null)->first();
        
        if ($transaction) {
            $updateData = ['status' => $status];
            
            // Only add description and metadata if the model supports them
            if (in_array('description', $fillableFields)) {
                $updateData['description'] = $description;
            }
            if (in_array('metadata', $fillableFields)) {
                $updateData['metadata'] = array_merge($transaction->metadata ?? [], $responseData, $additionalMetadata);
            }
            
            $transaction->update($updateData);
            return $transaction;
        } else {
            // Create new transaction with only the fields the model supports
            $createData = [
                'order_id' => $responseData['OrderIdentifier'] ?? null,
                'amount' => $responseData['TotalAmount'] ?? 0,
                'status' => $status
            ];
            
            // Only add description and metadata if the model supports them
            if (in_array('description', $fillableFields)) {
                $createData['description'] = $description;
            }
            if (in_array('metadata', $fillableFields)) {
                $createData['metadata'] = array_merge($responseData, $additionalMetadata);
            }
            
            // Only add transaction_id if the model supports it
            if (in_array('transaction_id', $fillableFields)) {
                $createData['transaction_id'] = $responseData['TransactionIdentifier'] ?? null;
            }
            
            return $modelClass::create($createData);
        }
    }

    /**
     * Complete the payment by calling the PowerTranz payment endpoint with the SpiToken
     * 
     * Note: SpiToken expires in 5 minutes. If called too late, the payment will fail.
     */
    private function completePayment($spiToken)
    {
        $apiUrl = 'https://staging.ptranz.com/api/spi/payment';

        \Log::info('PowerTranz Payment Completion - Calling payment endpoint with SpiToken');

        // IMPORTANT: Body is just the raw SpiToken, not JSON
        $response = Http::withHeaders([
            'PowerTranz-PowerTranzId' => $this->config['powerTranzId'],
            'PowerTranz-PowerTranzPassword' => $this->config['powerTranzPassword'],
            'Content-Type' => 'application/json-patch+json'
        ])->post($apiUrl, $spiToken);

        \Log::info('PowerTranz Payment Completion Response Status:', ['status' => $response->status()]);
        \Log::info('PowerTranz Payment Completion Response Body:', $response->json() ?? ['body' => $response->body()]);

        if ($response->failed()) {
            throw new \Exception('Payment completion failed: ' . $response->body());
        }

        return $response->json();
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

            if ($isoResponseCode === '3D0' || $isoResponseCode === '00' || $isoResponseCode === '3D1') {
                // Authentication successful or non-3DS fallback
                \Log::info('PowerTranz 3DS2 Authentication completed successfully', [
                    'isoResponseCode' => $isoResponseCode,
                    'orderIdentifier' => $responseData['OrderIdentifier'] ?? null,
                    'transactionIdentifier' => $responseData['TransactionIdentifier'] ?? null
                ]);
                
                $spiToken = $responseData['SpiToken'] ?? null;
                
                if (!$spiToken) {
                    \Log::error('Missing SpiToken for payment completion');
                    ob_end_clean();
                    return response()->view('payment.failed', [
                        'message' => 'Payment failed: Missing authentication token',
                        'isIframe' => true
                    ]);
                }

                try {
                    // Complete the payment with the SpiToken
                    $finalPayment = $this->completePayment($spiToken);
                    
                    \Log::info('PowerTranz Final Payment Result:', $finalPayment);

                    if (!empty($finalPayment['Approved']) && $finalPayment['IsoResponseCode'] === '00') {
                        // Payment succeeded - update existing transaction
                        $modelClass = $this->getTransactionModel();
                        $transaction = $this->updateOrCreateTransaction(
                            $responseData, 
                            $modelClass::STATUS_COMPLETED, 
                            $finalPayment['ResponseMessage'] ?? 'Approved',
                            array_merge($finalPayment, ['final_payment_result' => true])
                        );

                        \Log::info('PowerTranz Transaction saved successfully:', ['transaction_id' => $transaction->id]);

                        // Clear the output buffer
                        ob_end_clean();
                        
                        return response()->view('payment.success', [
                            'message' => 'Payment processed successfully!',
                            'transactionId' => $finalPayment['TransactionIdentifier'],
                            'isIframe' => true
                        ]);
                    } else {
                        // Payment declined or failed
                        $errorMessage = $finalPayment['ResponseMessage'] ?? 'Payment declined';
                        \Log::warning('PowerTranz Payment declined:', ['response' => $finalPayment]);

                        // Update existing transaction with failure status
                        $modelClass = $this->getTransactionModel();
                        $this->updateOrCreateTransaction(
                            $responseData, 
                            $modelClass::STATUS_FAILED, 
                            $errorMessage,
                            array_merge($finalPayment, ['final_payment_result' => false])
                        );

                        ob_end_clean();
                        
                        return response()->view('payment.failed', [
                            'message' => 'Payment failed: ' . $errorMessage,
                            'isIframe' => true
                        ]);
                    }

                } catch (\Exception $e) {
                    \Log::error('PowerTranz Payment completion error:', ['error' => $e->getMessage()]);
                    
                    // Update existing transaction with failure status
                    $modelClass = $this->getTransactionModel();
                    $this->updateOrCreateTransaction(
                        $responseData, 
                        $modelClass::STATUS_FAILED, 
                        'Payment completion error: ' . $e->getMessage(),
                        ['completion_error' => $e->getMessage()]
                    );

                    ob_end_clean();
                    
                    return response()->view('payment.failed', [
                        'message' => 'Payment failed: ' . $e->getMessage(),
                        'isIframe' => true
                    ]);
                }
                
            } elseif ($isoResponseCode === '3D3') {
                // 3DS2 error
                \Log::error('3DS2 Error (3D3)');
                
                // Update existing transaction with failure status
                $modelClass = $this->getTransactionModel();
                $this->updateOrCreateTransaction(
                    $responseData, 
                    $modelClass::STATUS_FAILED, 
                    '3DS2 authentication error occurred'
                );

                ob_end_clean();
                
                return response()->view('payment.failed', [
                    'message' => '3DS2 authentication error occurred',
                    'isIframe' => true
                ]);
                
            } else {
                // Unexpected response code
                \Log::warning('Unexpected ISO Response Code:', ['code' => $isoResponseCode]);
                
                // Update existing transaction with failure status
                $modelClass = $this->getTransactionModel();
                $this->updateOrCreateTransaction(
                    $responseData, 
                    $modelClass::STATUS_FAILED, 
                    'Unexpected response from payment gateway'
                );

                ob_end_clean();
                
                return response()->view('payment.failed', [
                    'message' => 'Unexpected response from payment gateway',
                    'isIframe' => true
                ]);
            }

        } catch (\Exception $e) {
            \Log::error('Payment response processing error:', ['error' => $e->getMessage()]);

            // Save failed transaction if possible
            try {
                $responseData = $request->all();
                $modelClass = $this->getTransactionModel();
                $this->updateOrCreateTransaction(
                    $responseData, 
                    $modelClass::STATUS_FAILED, 
                    'Error processing payment response: ' . $e->getMessage(),
                    ['processing_error' => $e->getMessage()]
                );
            } catch (\Exception $saveError) {
                \Log::error('Failed to save error transaction:', ['error' => $saveError->getMessage()]);
            }

            return response()->view('payment.failed', [
                'message' => 'Error processing payment response: ' . $e->getMessage(),
                'isIframe' => true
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
