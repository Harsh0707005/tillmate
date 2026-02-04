<?php

namespace App\Services;

use App\Models\landlord\Wallet;
use App\Models\landlord\WalletTransaction;
use App\Models\landlord\TillmateToPpnTransaction;
use App\Models\PpnTransaction;
use App\Models\MailSetting;
use App\Models\TenantStripeTransaction;
use App\Models\User;
use App\Mail\GiftCardPurchase as GiftCardPurchaseMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Traits\MailInfo;
use Illuminate\Support\Str;

class GiftCardPurchaseService
{
    use MailInfo;
    
    protected $ppnClient;

    public function __construct(PpnApiClient $ppnClient)
    {
        $this->ppnClient = $ppnClient;
    }

    /**
     * Purchase a gift card using wallet balance.
     * 
     * @param array $data Gift card purchase data
     * @return array Result with success status and data
     */
    public function purchaseGiftCard(array $data): array
    {
        $tenantId = tenant()->id;
        $merchantId = Auth::id();

        // When called from mobile/setup-token POS flows there may be no
        // authenticated user. In that case, fall back to the first tenant user
        // so that we can still satisfy the non-null merchant_id constraint.
        if (!$merchantId) {
            $merchantId = User::query()->orderBy('id')->value('id');
        }
        
        try {
            // 1. Validate gift card data
            $validation = $this->validateGiftCardData($data);
            if (!$validation['valid']) {
                return [
                    'success' => false,
                    'error' => $validation['error'],
                    'error_type' => 'validation',
                ];
            }

            // 2. Get wallet and validate balance
            $wallet = Wallet::on('saleprosaas_landlord')
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$wallet) {
                return [
                    'success' => false,
                    'error' => 'Wallet not found. Please contact support.',
                    'error_type' => 'wallet_not_found',
                ];
            }

            $amount = (float) $data['amount'];
            $currentBalance = (float) $wallet->balance;

            if ($currentBalance < $amount) {
                return [
                    'success' => false,
                    'error' => 'Insufficient wallet balance. Your balance: $' . number_format($currentBalance, 2) . ', Required: $' . number_format($amount, 2),
                    'error_type' => 'insufficient_balance',
                    'current_balance' => $currentBalance,
                    'required_amount' => $amount,
                ];
            }

            // 3. Generate correlation ID
            $correlationId = 'DGFT-' . $tenantId . '-' . time() . '-' . uniqid();

            // 4. Prepare PPN API payload
            $ppnPayload = [
                'skuId' => (int) $data['skuId'],
                'amount' => $amount,
                'correlationId' => $correlationId,
                'firstName' => $data['recipientName'] ?? '',
                'lastName' => '',
                'recipient' => $data['recipientEmail'] ?? '',
                'transactionCurrencyCode' => $data['currency'] ?? 'USD',
                'additionalInfos' => [],
            ];

            // 5. Execute transaction (wallet deduction + API call + record keeping)
            $result = DB::connection('saleprosaas_landlord')->transaction(function () use (
                $tenantId,
                $wallet,
                $amount,
                $ppnPayload,
                $correlationId,
                $data,
                $merchantId
            ) {
                // Lock wallet for update
                $walletLocked = Wallet::on('saleprosaas_landlord')
                    ->where('id', $wallet->id)
                    ->lockForUpdate()
                    ->first();

                // Double-check balance
                if ((float) $walletLocked->balance < $amount) {
                    throw new \Exception('Insufficient balance after lock');
                }

                // Deduct from wallet
                $walletLocked->balance = (float) $walletLocked->balance - $amount;
                $walletLocked->save();

                // Create debit wallet transaction record
                $walletTx = WalletTransaction::on('saleprosaas_landlord')->create([
                    'tenant_id' => $tenantId,
                    'wallet_id' => $walletLocked->id,
                    'amount' => -$amount, // Negative for debit
                    'currency' => $data['currency'] ?? 'USD',
                    'status' => 'pending',
                    'type' => 'debit',
                    'reference' => $correlationId,
                    'description' => 'Gift Card Purchase: ' . ($data['productName'] ?? 'Digital Gift Card'),
                    'meta' => [
                        'gift_card_purchase' => true,
                        'sku_id' => $data['skuId'],
                        'product_name' => $data['productName'] ?? null,
                        'recipient_email' => $data['recipientEmail'] ?? null,
                        'recipient_name' => $data['recipientName'] ?? null,
                    ],
                    'initiated_by' => $merchantId,
                ]);

                // Call PPN API
                $ppnResponse = $this->ppnClient->giftcard($ppnPayload);
                
                $apiSuccess = (($ppnResponse['status'] ?? 0) === 200) && 
                              (($ppnResponse['data']['responseCode'] ?? null) === '000');

                if (!$apiSuccess) {
                    // API call failed - rollback will happen automatically
                    $errorMsg = $ppnResponse['data']['responseMessage'] ?? 'Gift card purchase failed at provider.';
                    throw new \Exception($errorMsg);
                }

                // Update wallet transaction to completed
                $walletTx->status = 'completed';
                $walletTx->meta = array_merge($walletTx->meta ?? [], [
                    'ppn_response' => $ppnResponse['data'] ?? null,
                    'ppn_transaction_id' => $ppnResponse['data']['transactionId'] ?? null,
                ]);
                $walletTx->save();

                // Create PPN transaction record (tenant database)
                $ppnTx = PpnTransaction::create([
                    'merchant_id' => $merchantId,
                    'ppn_type' => 'Gift Card',
                    'transaction_id' => $ppnResponse['data']['transactionId'] ?? $correlationId,
                    'product_name' => $data['productName'] ?? 'Digital Gift Card',
                    'product_code' => (string) $data['skuId'],
                    'amount' => $amount,
                    'currency' => $data['currency'] ?? 'USD',
                    'ppn_response' => $ppnResponse['data'] ?? null,
                    'gift_card_details' => [
                        'sku_id' => $data['skuId'],
                        'recipient_email' => $data['recipientEmail'] ?? null,
                        'recipient_name' => $data['recipientName'] ?? null,
                        'correlation_id' => $correlationId,
                        'customer_id' => $data['customer_id'] ?? null, // Link to customer for sales tracking
                    ],
                    'status' => 'completed',
                    'transaction_date' => now(),
                ]);

                // Create TillmateToPpnTransaction record (for tracking)
                $tillmatePpnTx = TillmateToPpnTransaction::on('saleprosaas_landlord')->create([
                    'tenant_id' => $tenantId,
                    'wallet_id' => $walletLocked->id,
                    'batch_id' => null,
                    'amount' => $amount,
                    'currency' => $data['currency'] ?? 'USD',
                    'isHoldTransaction' => false,
                    'status' => 'completed',
                ]);

                return [
                    'wallet_transaction' => $walletTx,
                    'ppn_transaction' => $ppnTx,
                    'tillmate_ppn_transaction' => $tillmatePpnTx,
                    'ppn_response' => $ppnResponse['data'] ?? null,
                    'new_balance' => (float) $walletLocked->balance,
                ];
            });

            // Success! Send email notification to recipient with gift card details
            $this->sendGiftCardEmail([
                'merchant_name' => Auth::user()->name ?? 'TillMate',
                'recipient_name' => $data['recipientName'] ?? 'there',
                'recipient_email' => $data['recipientEmail'] ?? null,
                'product_name' => $data['productName'] ?? 'Digital Gift Card',
                'amount' => $amount,
                'currency' => $data['currency'] ?? 'USD',
                'transaction_id' => $result['ppn_transaction']->transaction_id,
                'ppn_response' => $result['ppn_response'],
            ]);
            
            // After email is sent, check if this was an inwallet payment and credit merchant's wallet
            $this->creditMerchantWalletForInwalletPayment($data, $amount, $data['currency'] ?? 'USD');
            
            return [
                'success' => true,
                'message' => 'Gift card purchased and sent successfully!',
                'transaction_id' => $result['ppn_transaction']->transaction_id,
                'correlation_id' => $correlationId,
                'new_balance' => $result['new_balance'],
                'amount' => $amount,
                'recipient_email' => $data['recipientEmail'] ?? null,
                'ppn_response' => $result['ppn_response'],
            ];

        } catch (\Exception $e) {
            // Log the error
            Log::error('Gift Card Purchase Failed', [
                'tenant_id' => $tenantId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $data,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'error_type' => 'exception',
            ];
        }
    }

    /**
     * Validate gift card purchase data.
     */
    protected function validateGiftCardData(array $data): array
    {
        // Check required fields
        if (empty($data['skuId'])) {
            return ['valid' => false, 'error' => 'Gift card SKU ID is required.'];
        }

        if (empty($data['amount']) || !is_numeric($data['amount']) || (float) $data['amount'] <= 0) {
            return ['valid' => false, 'error' => 'Valid amount is required.'];
        }

        if (empty($data['recipientEmail'])) {
            return ['valid' => false, 'error' => 'Recipient email is required.'];
        }

        if (!filter_var($data['recipientEmail'], FILTER_VALIDATE_EMAIL)) {
            return ['valid' => false, 'error' => 'Valid recipient email is required.'];
        }

        // Validate amount against min/max
        $minValue = (float) ($data['minValue'] ?? 0);
        $maxValue = (float) ($data['maxValue'] ?? 0);
        $amount = (float) $data['amount'];

        if ($minValue > 0 && $amount < $minValue) {
            return [
                'valid' => false,
                'error' => 'Amount must be at least $' . number_format($minValue, 2),
            ];
        }

        if ($maxValue > 0 && $amount > $maxValue) {
            return [
                'valid' => false,
                'error' => 'Amount must not exceed $' . number_format($maxValue, 2),
            ];
        }

        // Validate decimal if not allowed.
        // Important nuance:
        // - PPN may return fixed denominations that include decimals (e.g. 4.51)
        // - For those, we should still allow the decimal as long as the amount
        //   exactly matches the configured min/max (i.e. a fixed denomination).
        $allowDecimal = isset($data['allowDecimal']) && $data['allowDecimal'];
        $isFixedDenomination = ($amount === $minValue) || ($amount === $maxValue);

        if (!$allowDecimal && !$isFixedDenomination && floor($amount) != $amount) {
            return [
                'valid' => false,
                'error' => 'Decimal values are not allowed for this gift card.',
            ];
        }

        return ['valid' => true];
    }

    /**
     * Get wallet balance for current tenant.
     */
    public function getWalletBalance(): array
    {
        try {
            $tenantId = tenant()->id;
            $wallet = Wallet::on('saleprosaas_landlord')
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$wallet) {
                return [
                    'success' => false,
                    'error' => 'Wallet not found',
                ];
            }

            return [
                'success' => true,
                'balance' => (float) $wallet->balance,
                'currency' => $wallet->currency ?? 'USD',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Send gift card email to recipient with card details (PIN, number, etc.)
     */
    protected function sendGiftCardEmail(array $data): void
    {
        try {
            // Get recipient's email address
            $recipientEmail = $data['recipient_email'] ?? null;
            
            if (!$recipientEmail) {
                Log::warning('Cannot send gift card email: recipient email not found');
                return;
            }

            // Get merchant's mail settings
            $mailSetting = MailSetting::latest()->first();
            
            if (!$mailSetting) {
                Log::warning('Cannot send gift card email: mail settings not configured');
                return;
            }

            // Extract gift card details from PPN API response (mirror Node.js logic)
            // In Node:
            //   const txId = orderRes?.payLoad?.transactionId
            //   giftCardDetails = fetchRes?.payLoad || orderRes?.payLoad
            //   const giftCardDetail = giftCardDetails?.giftCardDetail || giftCardDetails || {}
            //   const cardNumber = giftCardDetail.cardNumber || null
            //   const pin = giftCardDetail.pin || (giftCardDetails?.pins?.[0]?.pinNumber || null)
            //   const expirationDate = giftCardDetail.expirationDate || null

            $ppnResponse = $data['ppn_response'] ?? [];
            $ppnData = is_array($ppnResponse) ? $ppnResponse : [];

            // Try to resolve transaction ID from PPN data or fallback to our stored transaction_id
            $txId = $ppnData['payLoad']['transactionId'] ?? $ppnData['transactionId'] ?? $data['transaction_id'] ?? null;

            $giftCardDetails = [];

            if ($txId) {
                try {
                    $fetchRes = $this->ppnClient->giftcardFetch($txId);
                    $fetchData = $fetchRes['data'] ?? [];
                    // Prefer fetched payLoad, fallback to original order payLoad
                    $giftCardDetails = $fetchData['payLoad'] ?? ($ppnData['payLoad'] ?? []);
                } catch (\Throwable $e) {
                    Log::warning('Failed to fetch gift card details, using order response', [
                        'transaction_id' => $txId,
                        'error' => $e->getMessage(),
                    ]);
                    $giftCardDetails = $ppnData['payLoad'] ?? [];
                }
            } else {
                // No transaction ID available, use original order payLoad if present
                $giftCardDetails = $ppnData['payLoad'] ?? [];
            }

            // Handle both formats: { giftCardDetail: {...} } or direct object
            $giftCardDetail = [];
            if (is_array($giftCardDetails)) {
                $giftCardDetail = $giftCardDetails['giftCardDetail'] ?? $giftCardDetails;
            }

            // Extract card number, PIN, expiration, and optional redemption instructions
            $cardNumber = is_array($giftCardDetail) ? ($giftCardDetail['cardNumber'] ?? null) : null;

            $pin = null;
            if (is_array($giftCardDetail) && isset($giftCardDetail['pin']) && $giftCardDetail['pin'] !== '') {
                $pin = $giftCardDetail['pin'];
            } elseif (is_array($giftCardDetails) && isset($giftCardDetails['pins'][0]['pinNumber'])) {
                $pin = $giftCardDetails['pins'][0]['pinNumber'];
            }

            $expirationDate = is_array($giftCardDetail) ? ($giftCardDetail['expirationDate'] ?? null) : null;

            $redemptionInstructions = null;
            if (is_array($giftCardDetail) && !empty($giftCardDetail['redemptionInstructions'])) {
                $redemptionInstructions = $giftCardDetail['redemptionInstructions'];
            } elseif (is_array($giftCardDetail) && !empty($giftCardDetail['instructions'])) {
                $redemptionInstructions = $giftCardDetail['instructions'];
            }

            // Prepare email data for recipient (customer-facing)
            $emailData = [
                'merchant_name' => $data['merchant_name'] ?? 'TillMate',
                'recipient_name' => $data['recipient_name'] ?? 'there',
                'product_name' => $data['product_name'] ?? 'Digital Gift Card',
                'amount' => $data['amount'],
                'currency' => $data['currency'] ?? 'USD',
                'card_number' => $cardNumber,
                'pin' => $pin,
                'expiration_date' => $expirationDate,
                'redemption_instructions' => $redemptionInstructions,
                'transaction_id' => $data['transaction_id'] ?? null,
            ];

            // Configure mail settings using merchant's configuration
            $this->setMailInfo($mailSetting);

            // Send email to recipient
            Mail::to($recipientEmail)->send(new GiftCardPurchaseMail($emailData));

            Log::info('Gift card email sent to recipient', [
                'recipient_email' => $recipientEmail,
                'transaction_id' => $data['transaction_id'] ?? null,
                'amount' => $data['amount'] ?? null,
                'has_card_number' => !empty($cardNumber),
                'has_pin' => !empty($pin),
            ]);

        } catch (\Exception $e) {
            // Log error but don't fail the transaction
            Log::error('Failed to send gift card email to recipient', [
                'error' => $e->getMessage(),
                'recipient_email' => $data['recipient_email'] ?? null,
                'transaction_id' => $data['transaction_id'] ?? null,
            ]);
        }
    }

    /**
     * Credit merchant's wallet for inwallet payment after gift card email is sent.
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
                $reference = 'INWALLET-GC-' . Str::upper(Str::random(10));
                $walletTx = WalletTransaction::on('saleprosaas_landlord')->create([
                    'tenant_id' => $tenantId,
                    'wallet_id' => $walletLocked->id,
                    'amount' => $amount,
                    'currency' => $currency,
                    'status' => 'completed',
                    'type' => 'credit',
                    'reference' => $reference,
                    'description' => 'Inwallet Payment - Gift Card Purchase',
                    'initiated_by' => Auth::id(),
                    'meta' => [
                        'payment_intent_id' => $paymentIntentId,
                        'stripe_order_id' => $orderId,
                        'source' => 'inwallet_digital_item',
                        'transaction_type' => 'giftcard',
                    ],
                ]);

                // Credit the wallet balance
                $walletLocked->balance = (float) $walletLocked->balance + $amount;
                $walletLocked->save();

                Log::info('Merchant wallet credited for inwallet gift card payment', [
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

