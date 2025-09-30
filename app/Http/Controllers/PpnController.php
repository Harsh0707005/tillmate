<?php

namespace App\Http\Controllers;

use App\Models\landlord\Wallet;
use App\Services\PpnApiClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PpnController extends Controller
{
    public function index()
    {
        return redirect()->route('ppn.giftcards');
    }

    public function giftcards(PpnApiClient $api)
    {
        $skus = [];
        try {
            $resp = $api->listGiftcardSkus();
            if (($resp['status'] ?? 0) === 200) {
                $data = $resp['data'] ?? [];
                if (($data['responseCode'] ?? null) === '000') {
                    $skus = $data['payLoad'] ?? [];
                }
            }
        } catch (\Throwable $e) {
            $skus = [];
        }
        return view('backend.ppn.giftcards', compact('skus'));
    }

    public function topups(PpnApiClient $api)
    {
        $products = [];
        try {
            $respP = $api->listProducts(['categoryId' => 2]);
            if (($respP['status'] ?? 0) === 200) {
                $dataP = $respP['data'] ?? [];
                if (($dataP['responseCode'] ?? null) === '000') {
                    $products = $dataP['payLoad'] ?? [];
                }
            }
        } catch (\Throwable $e) {
            $products = [];
        }
        return view('backend.ppn.topups', compact('products'));
    }

    public function giftcard(Request $request, PpnApiClient $api)
    {
        $data = $request->validate([
            'skuId' => ['required','integer','min:1'],
            'amount' => ['required','numeric','min:0.01'],
            'firstName' => ['nullable','string','max:100'],
            'lastName' => ['nullable','string','max:100'],
            'recipient' => ['nullable','string','max:255'],
            'transactionCurrencyCode' => ['nullable','string','max:10'],
        ]);

        $tenantId = tenant()->id;
        $wallet = Wallet::where('tenant_id', $tenantId)->firstOrFail();
        $amount = (float) $data['amount'];

        if ((float) $wallet->balance < $amount) {
            return back()->withErrors(['amount' => 'Insufficient wallet balance.'])->withInput();
        }

        // Validate amount against SKU min/max from catalog (wallet currency if provided)
        $skuMin = null; $skuMax = null;
        try {
            $respSkus = $api->listGiftcardSkus();
            if (($respSkus['status'] ?? 0) === 200) {
                $skusData = $respSkus['data'] ?? [];
                if (($skusData['responseCode'] ?? null) === '000') {
                    foreach (($skusData['payLoad'] ?? []) as $it) {
                        if ((int) ($it['skuId'] ?? 0) === (int) $data['skuId']) {
                            $skuMin = (float) (data_get($it, 'min.faceValueInWalletCurrency', data_get($it, 'min.faceValue')));
                            $skuMax = (float) (data_get($it, 'max.faceValueInWalletCurrency', data_get($it, 'max.faceValue')));
                            break;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            // ignore and fallback to API-side validation
        }
        if ($skuMin !== null && $amount < $skuMin) {
            return back()->withErrors(['amount' => 'Amount must be at least ' . number_format($skuMin, 2)])->withInput();
        }
        if ($skuMax !== null && $amount > $skuMax) {
            return back()->withErrors(['amount' => 'Amount must be at most ' . number_format($skuMax, 2)])->withInput();
        }

        $payload = [
            'skuId' => (int) $data['skuId'],
            'amount' => $amount,
            'correlationId' => 'GFT-' . uniqid(),
            'firstName' => (string) ($data['firstName'] ?? ''),
            'lastName' => (string) ($data['lastName'] ?? ''),
            'recipient' => (string) ($data['recipient'] ?? ''),
            'transactionCurrencyCode' => (string) ($data['transactionCurrencyCode'] ?? ''),
            'additionalInfos' => [],
        ];

        $resp = $api->giftcard($payload);
        $ok = (($resp['status'] ?? 0) === 200) && (($resp['data']['responseCode'] ?? null) === '000');
        if ($ok) {
            DB::connection('saleprosaas_landlord')->transaction(function () use ($wallet, $amount) {
                $wallet->refresh();
                if ((float) $wallet->balance < $amount) {
                    abort(400, 'Insufficient wallet balance.');
                }
                $wallet->balance = round(((float) $wallet->balance) - $amount, 2);
                $wallet->save();
            });
            return back()->with('message', 'Gift card order placed successfully.')->with('ppn_resp', $resp['data'] ?? $resp);
        }

        $msg = $resp['data']['responseMessage'] ?? 'Gift card order failed.';
        return back()->withErrors(['api' => $msg])->with('ppn_resp', $resp['data'] ?? $resp)->withInput();
    }

    public function topup() { abort(404); }

    public function topupSubmit(Request $request, PpnApiClient $api)
    {
        $data = $request->validate([
            'productId' => ['required','integer','min:1'],
            'skuId' => ['nullable','integer','min:1'],
            'amount' => ['required','numeric','min:0.01'],
            'mobile' => ['required','string','max:32'],
            'transactionCurrencyCode' => ['nullable','string','max:10'],
        ]);

        $tenantId = tenant()->id;
        $wallet = Wallet::where('tenant_id', $tenantId)->firstOrFail();
        $amount = (float) $data['amount'];
        if ((float) $wallet->balance < $amount) {
            return back()->withErrors(['amount' => 'Insufficient wallet balance.'])->withInput();
        }

        // Fetch SKUs for selected product; use provided skuId if valid, else take first
        $skuId = $data['skuId'] ?? null; $skuCodes = []; $skuLocalLen = null; $skuMin = null; $skuMax = null;
        try {
            $respSkus = $api->listSkusByProduct((int) $data['productId']);
            if (($respSkus['status'] ?? 0) === 200) {
                $dataS = $respSkus['data'] ?? [];
                if (($dataS['responseCode'] ?? null) === '000') {
                    $arr = $dataS['payLoad'] ?? [];
                    if (!$skuId && isset($arr[0]['skuId'])) { $skuId = (int) $arr[0]['skuId']; }
                    foreach ($arr as $s) {
                        if ((int) ($s['skuId'] ?? 0) === (int) $skuId) {
                            $skuLocalLen = is_null(data_get($s, 'localPhoneNumberLength')) ? null : (int) data_get($s, 'localPhoneNumberLength');
                            $skuMin = data_get($s, 'min.faceValueInWalletCurrency', data_get($s, 'min.faceValue'));
                            $skuMax = data_get($s, 'max.faceValueInWalletCurrency', data_get($s, 'max.faceValue'));
                            $codes = data_get($s, 'internationalCountryCode', []);
                            if (is_array($codes)) { $skuCodes = $codes; }
                            break;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {}
        if (!$skuId) {
            return back()->withErrors(['productId' => 'Unable to resolve SKU for selected product.'])->withInput();
        }

        // Per request, do not enforce phone format constraints on server side

        // Validate amount against SKU min/max
        if (!is_null($skuMin) && $amount < (float) $skuMin) {
            return back()->withErrors(['amount' => 'Amount must be at least ' . number_format((float) $skuMin, 2)])->withInput();
        }
        if (!is_null($skuMax) && $amount > (float) $skuMax) {
            return back()->withErrors(['amount' => 'Amount must be at most ' . number_format((float) $skuMax, 2)])->withInput();
        }

        $payload = [
            'skuId' => $skuId,
            'amount' => $amount,
            'mobile' => (string) $data['mobile'],
            'correlationId' => 'TOP-' . uniqid(),
            'senderMobile' => '',
            'boostPin' => '',
            'numberOfPlanMonths' => 0,
            'transactionCurrencyCode' => (string) ($data['transactionCurrencyCode'] ?? ''),
            'additionalInfos' => [],
        ];

        $resp = $api->topup($payload);
        $ok = (($resp['status'] ?? 0) === 200) && (($resp['data']['responseCode'] ?? null) === '000');
        if ($ok) {
            DB::connection('saleprosaas_landlord')->transaction(function () use ($wallet, $amount) {
                $wallet->refresh();
                if ((float) $wallet->balance < $amount) {
                    abort(400, 'Insufficient wallet balance.');
                }
                $wallet->balance = round(((float) $wallet->balance) - $amount, 2);
                $wallet->save();
            });
            return back()->with('message', 'Topup placed successfully.')->with('ppn_resp', $resp['data'] ?? $resp);
        }
        $msg = $resp['data']['responseMessage'] ?? 'Topup failed.';
        return back()->withErrors(['api' => $msg])->with('ppn_resp', $resp['data'] ?? $resp)->withInput();
    }
}


