<?php

namespace App\Services;

use App\Models\landlord\Wallet;
use App\Models\landlord\WalletTransaction;
use App\Models\landlord\TillmateToPpnTransaction;
use App\Models\PpnTransaction;
use App\Models\MailSetting;
use App\Models\TenantStripeTransaction;
use App\Mail\TopupReceipt as TopupReceiptMail;
use App\Traits\MailInfo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;

class MobileTopupService
{
    use MailInfo;

    protected PpnApiClient $ppnClient;

    public function __construct(PpnApiClient $ppnClient)
    {
        $this->ppnClient = $ppnClient;
    }

    /**
     * Send a mobile topup using wallet balance (mirrors Node.js flow).
     *
     * @param array $data
     * @return array{success:bool,message?:string,error?:string,error_type?:string,transaction_id?:string,new_balance?:float,amount?:float,recipient_mobile?:string,topup_response?:mixed}
     */
    public function sendTopup(array $data): array
    {
        $tenantId = tenant()->id;
        $merchantId = Auth::id();

        // For setup-token/mobile POS flows there may be no authenticated user.
        // In that case, fall back to the first tenant user so merchant_id
        // remains non-null in ppn_transactions.
        if (!$merchantId) {
            $merchantId = User::query()->orderBy('id')->value('id');
        }

        // Basic validation (additional request-level validation is done in controller)
        $amount = (float) ($data['amount'] ?? 0);
        $currency = (string) ($data['currency'] ?? 'USD');
        $mobile = (string) ($data['mobile'] ?? '');
        $email = (string) ($data['email'] ?? '');

        if ($amount <= 0) {
            return ['success' => false, 'error' => 'Invalid amount.', 'error_type' => 'validation'];
        }

        if ($mobile === '') {
            return ['success' => false, 'error' => 'Mobile number is required.', 'error_type' => 'validation'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'error' => 'A valid email address is required.', 'error_type' => 'validation'];
        }

        // Optional: validate against SKU min/max sent from frontend
        $minValue = isset($data['minValue']) ? (float) $data['minValue'] : null;
        $maxValue = isset($data['maxValue']) ? (float) $data['maxValue'] : null;

        if ($minValue !== null && $amount < $minValue) {
            return [
                'success' => false,
                'error' => 'Amount must be at least ' . number_format($minValue, 2),
                'error_type' => 'validation',
            ];
        }

        if ($maxValue !== null && $maxValue > 0 && $amount > $maxValue) {
            return [
                'success' => false,
                'error' => 'Amount must not exceed ' . number_format($maxValue, 2),
                'error_type' => 'validation',
            ];
        }

        try {
            $result = DB::connection('saleprosaas_landlord')->transaction(function () use ($tenantId, $merchantId, $amount, $currency, $data, $mobile) {
                // Lock wallet row for this tenant
                $wallet = Wallet::on('saleprosaas_landlord')
                    ->where('tenant_id', $tenantId)
                    ->lockForUpdate()
                    ->first();

                if (!$wallet) {
                    return [
                        'success' => false,
                        'error' => 'Wallet not found for this merchant.',
                        'error_type' => 'wallet_missing',
                    ];
                }

                if ((float) $wallet->balance < $amount) {
                    return [
                        'success' => false,
                        'error' => 'Insufficient wallet balance.',
                        'error_type' => 'insufficient_funds',
                    ];
                }

                // Deduct from wallet
                $wallet->balance = (float) $wallet->balance - $amount;
                $wallet->save();

                // Create WalletTransaction (DEBIT)
                $walletTx = WalletTransaction::on('saleprosaas_landlord')->create([
                    'tenant_id' => $tenantId,
                    'wallet_id' => $wallet->id,
                    'amount' => $amount,
                    'currency' => $currency,
                    'status' => 'completed',
                    'type' => 'debit',
                    'reference' => 'TOP-' . strtoupper(uniqid()),
                    'description' => 'Mobile Topup: ' . ($data['productName'] ?? 'Topup'),
                    'initiated_by' => $merchantId,
                    'meta' => [
                        'sku_id' => $data['skuId'] ?? null,
                        'product_id' => $data['productId'] ?? null,
                        'product_name' => $data['productName'] ?? null,
                        'mobile' => $mobile,
                        'country_code' => $data['countryCode'] ?? null,
                    ],
                ]);

                $correlationId = $walletTx->reference;

                // Prepare PPN API payload (mirrors Node topup send route)
                $ppnPayload = [
                    'skuId' => $data['skuId'],
                    'amount' => $amount,
                    'mobile' => $mobile,
                    'correlationId' => $correlationId,
                    'senderMobile' => '',
                    'boostPin' => '',
                    'numberOfPlanMonths' => 0,
                    'transactionCurrencyCode' => $currency,
                    'additionalInfos' => [],
                ];

                // Call PPN Topup API
                $ppnResponse = $this->ppnClient->topup($ppnPayload);

                $ppnData = $ppnResponse['data'] ?? [];
                $ppnSuccess = (($ppnResponse['status'] ?? 0) === 200) && (($ppnData['responseCode'] ?? null) === '000');

                if (!$ppnSuccess) {
                    // Refund wallet and mark transaction as failed
                    $wallet->balance = (float) $wallet->balance + $amount;
                    $wallet->save();

                    $walletTx->status = 'failed';
                    $walletTx->description .= ' (PPN Topup Failed)';
                    $walletTx->save();

                    $msg = $ppnData['responseMessage'] ?? 'Topup failed due to provider error.';

                    Log::error('PPN Topup API call failed', [
                        'payload' => $ppnPayload,
                        'response' => $ppnResponse,
                    ]);

                    return [
                        'success' => false,
                        'error' => $msg,
                        'error_type' => 'ppn_api_failed',
                        'ppn_response' => $ppnData,
                    ];
                }

                $payload = $ppnData['payLoad'] ?? [];
                $topupDetail = is_array($payload) ? ($payload['topupDetail'] ?? []) : [];
                $productInfo = is_array($payload) ? ($payload['product'] ?? []) : [];

                $ppnTransactionId = $payload['transactionId'] ?? ($ppnData['transactionId'] ?? $correlationId);

                // Create PPN transaction record (tenant DB)
                $ppnTx = PpnTransaction::create([
                    'merchant_id' => $merchantId,
                    'ppn_type' => 'Topup',
                    'transaction_id' => $ppnTransactionId,
                    'product_name' => $data['productName'] ?? ($productInfo['productName'] ?? 'Mobile Topup'),
                    'product_code' => (string) ($data['skuId'] ?? ''),
                    'amount' => $amount,
                    'currency' => $currency,
                    'ppn_response' => $ppnData,
                    'topup_details' => [
                        'mobile' => $topupDetail['mobileNumber'] ?? $mobile,
                        'operator_name' => $topupDetail['operatorName'] ?? ($productInfo['productName'] ?? null),
                        'country_code' => $topupDetail['countryCode'] ?? ($data['countryCode'] ?? null),
                        'invoice_amount' => $payload['invoiceAmount'] ?? null,
                        'face_value' => $payload['faceValue'] ?? null,
                        'product' => $productInfo,
                    ],
                    'status' => 'completed',
                    'transaction_date' => now(),
                ]);

                // Create TillmateToPpnTransaction record (landlord DB)
                $tillmatePpnTx = TillmateToPpnTransaction::on('saleprosaas_landlord')->create([
                    'tenant_id' => $tenantId,
                    'wallet_id' => $wallet->id,
                    'batch_id' => null,
                    'amount' => $amount,
                    'currency' => $currency,
                    'isHoldTransaction' => false,
                    'status' => 'completed',
                ]);

                return [
                    'success' => true,
                    'wallet_transaction' => $walletTx,
                    'ppn_transaction' => $ppnTx,
                    'tillmate_ppn_transaction' => $tillmatePpnTx,
                    'ppn_response' => $ppnData,
                    'new_balance' => (float) $wallet->balance,
                    'transaction_id' => $ppnTransactionId,
                ];
            });

            if (!($result['success'] ?? false)) {
                return $result;
            }

            // Send confirmation email to customer (non-blocking for main flow)
            $this->sendTopupEmail([
                'email' => $email,
                'mobile' => $data['mobile'],
                'product_name' => $data['productName'] ?? 'Mobile Topup',
                'amount' => $amount,
                'currency' => $currency,
                'transaction_id' => $result['transaction_id'] ?? null,
                'ppn_response' => $result['ppn_response'] ?? [],
            ]);

            // After email is sent, check if this was an inwallet payment and credit merchant's wallet
            $this->creditMerchantWalletForInwalletPayment($data, $amount, $currency);

            return [
                'success' => true,
                'message' => 'Topup sent successfully!',
                'transaction_id' => $result['transaction_id'] ?? null,
                'new_balance' => $result['new_balance'] ?? null,
                'amount' => $amount,
                'recipient_mobile' => $mobile,
                'topup_response' => $result['ppn_response'] ?? [],
            ];
        } catch (\Throwable $e) {
            Log::error('MobileTopupService sendTopup failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $data,
            ]);

            return [
                'success' => false,
                'error' => 'An unexpected error occurred during topup.',
                'error_type' => 'exception',
            ];
        }
    }

    /**
     * Send topup confirmation email to customer using merchant's mail settings.
     */
    protected function sendTopupEmail(array $data): void
    {
        try {
            $recipientEmail = $data['email'] ?? null;

            if (!$recipientEmail) {
                Log::warning('Cannot send topup email: recipient email not provided');
                return;
            }

            $mailSetting = MailSetting::latest()->first();
            if (!$mailSetting) {
                Log::warning('Cannot send topup email: mail settings not configured');
                return;
            }

            $ppnResponse = $data['ppn_response'] ?? [];
            $payload = is_array($ppnResponse) ? ($ppnResponse['payLoad'] ?? []) : [];
            $topupDetail = is_array($payload) ? ($payload['topupDetail'] ?? []) : [];
            $product = is_array($payload) ? ($payload['product'] ?? []) : [];

            $mobileNumber = $topupDetail['mobileNumber'] ?? ($data['mobile'] ?? null);
            $operatorName = $topupDetail['operatorName'] ?? ($product['productName'] ?? ($data['product_name'] ?? 'Mobile Topup'));
            $countryCode = $topupDetail['countryCode'] ?? null;
            $amount = $payload['invoiceAmount'] ?? $payload['faceValue'] ?? $data['amount'] ?? 0;
            $transactionId = $payload['transactionId'] ?? ($data['transaction_id'] ?? null);
            $transactionDate = $payload['transactionDate'] ?? now()->toDateTimeString();

            $emailData = [
                'recipient_email' => $recipientEmail,
                'mobile_number' => $mobileNumber,
                'operator_name' => $operatorName,
                'country_code' => $countryCode,
                'amount' => $amount,
                'currency' => $data['currency'] ?? 'USD',
                'transaction_id' => $transactionId,
                'transaction_date' => $transactionDate,
                'product_name' => $product['productName'] ?? ($data['product_name'] ?? 'Mobile Topup'),
            ];

            // Apply merchant mail settings
            $this->setMailInfo($mailSetting);

            Mail::to($recipientEmail)->send(new TopupReceiptMail($emailData));

            Log::info('Topup confirmation email sent', [
                'recipient_email' => $recipientEmail,
                'transaction_id' => $transactionId,
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to send topup confirmation email', [
                'error' => $e->getMessage(),
                'data' => $data,
            ]);
        }
    }

    /**
     * Credit merchant's wallet for inwallet payment after topup email is sent.
     */
    protected function creditMerchantWalletForInwalletPayment(array $data, float $amount, string $currency): void
    {
        try {
            $orderId = $data['stripe_order_id'] ?? null;
            if (!$orderId) {
                // Not an inwallet payment, skip
                return;
            }

            $tenantId = tenant()->id;
            
            // Find the Stripe transaction
            $stripeTransaction = TenantStripeTransaction::where('order_id', $orderId)->first();
            if (!$stripeTransaction || $stripeTransaction->status !== 'completed') {
                Log::info('Stripe transaction not found or not completed for inwallet payment', [
                    'order_id' => $orderId,
                    'tenant_id' => $tenantId,
                ]);
                return;
            }

            // Check if wallet has already been credited for this payment
            $paymentIntentId = $stripeTransaction->payment_intent_id;
            if ($paymentIntentId) {
                $existingCredit = WalletTransaction::on('saleprosaas_landlord')
                    ->where('tenant_id', $tenantId)
                    ->where('meta->payment_intent_id', $paymentIntentId)
                    ->where('type', 'credit')
                    ->where('meta->source', 'inwallet_digital_item')
                    ->exists();

                if ($existingCredit) {
                    Log::info('Wallet already credited for this inwallet payment', [
                        'payment_intent_id' => $paymentIntentId,
                        'order_id' => $orderId,
                    ]);
                    return;
                }
            }

            // Get or create wallet
            $wallet = Wallet::on('saleprosaas_landlord')->firstOrCreate([
                'tenant_id' => $tenantId,
            ], [
                'balance' => 0,
                'currency' => $currency,
            ]);

            // Credit the wallet
            DB::connection('saleprosaas_landlord')->transaction(function () use ($tenantId, $wallet, $amount, $currency, $paymentIntentId, $orderId) {
                $walletLocked = Wallet::on('saleprosaas_landlord')
                    ->where('id', $wallet->id)
                    ->lockForUpdate()
                    ->first();

                // Create credit wallet transaction
                $reference = 'INWALLET-TOPUP-' . Str::upper(Str::random(10));
                $walletTx = WalletTransaction::on('saleprosaas_landlord')->create([
                    'tenant_id' => $tenantId,
                    'wallet_id' => $walletLocked->id,
                    'amount' => $amount,
                    'currency' => $currency,
                    'status' => 'completed',
                    'type' => 'credit',
                    'reference' => $reference,
                    'description' => 'Inwallet Payment - Mobile Topup',
                    'initiated_by' => Auth::id(),
                    'meta' => [
                        'payment_intent_id' => $paymentIntentId,
                        'stripe_order_id' => $orderId,
                        'source' => 'inwallet_digital_item',
                        'transaction_type' => 'topup',
                    ],
                ]);

                // Credit the wallet balance
                $walletLocked->balance = (float) $walletLocked->balance + $amount;
                $walletLocked->save();

                Log::info('Merchant wallet credited for inwallet topup payment', [
                    'tenant_id' => $tenantId,
                    'amount' => $amount,
                    'currency' => $currency,
                    'order_id' => $orderId,
                    'payment_intent_id' => $paymentIntentId,
                ]);
            });

        } catch (\Exception $e) {
            // Log error but don't fail the transaction
            Log::error('Failed to credit merchant wallet for inwallet payment', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'order_id' => $data['stripe_order_id'] ?? null,
            ]);
        }
    }
}


