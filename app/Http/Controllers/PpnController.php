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

    public function sims(PpnApiClient $api)
    {
        $products = [];
        try {
            $respP = $api->listProducts(['categoryId' => 5]);
            if (($respP['status'] ?? 0) === 200) {
                $dataP = $respP['data'] ?? [];
                if (($dataP['responseCode'] ?? null) === '000') {
                    $products = $dataP['payLoad'] ?? [];
                }
            }
        } catch (\Throwable $e) {
            $products = [];
        }
        return view('backend.ppn.sims', compact('products'));
    }

    public function simActivateSubmit(Request $request, PpnApiClient $api)
    {
        $data = $request->validate([
            'productId' => ['required','integer','min:1'],
            'simNumber' => ['required','string','min:1'],
            'zipCode' => ['required','integer'],
            'language' => ['nullable','string','max:10'],
            'email' => ['nullable','email','max:255'],
            'numberOfPlanMonths' => ['nullable','integer','min:0'],
        ]);

        $skuId = null;
        try {
            $respSkus = $api->listSkusByProduct((int) $data['productId']);
            if (($respSkus['status'] ?? 0) === 200 && (($respSkus['data']['responseCode'] ?? null) === '000')) {
                $arr = $respSkus['data']['payLoad'] ?? [];
                if (isset($arr[0]['skuId'])) { $skuId = (int) $arr[0]['skuId']; }
            }
        } catch (\Throwable $e) {}
        if (!$skuId) {
            if ($request->ajax()) {
                return response()->json(['errors' => ['productId' => 'Unable to resolve SKU for selected product.']], 400);
            }
            return back()->withErrors(['productId' => 'Unable to resolve SKU for selected product.'])->withInput();
        }

        $payload = [
            'skuId' => $skuId,
            'simNumber' => (string) $data['simNumber'],
            'zipCode' => (int) $data['zipCode'],
            'language' => (string) ($data['language'] ?? ''),
            'email' => (string) ($data['email'] ?? ''),
            'correlationId' => 'SIM-' . uniqid(),
            'numberOfPlanMonths' => (int) ($data['numberOfPlanMonths'] ?? 0),
        ];

        $resp = $api->simActivate($payload);
        $ok = (($resp['status'] ?? 0) === 200) && (($resp['data']['responseCode'] ?? null) === '000');
        if ($ok) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'SIM activated successfully.',
                    'ppn_resp' => $resp['data'] ?? $resp
                ]);
            }
            return back()->with('message', 'SIM activated successfully.')->with('ppn_resp', $resp['data'] ?? $resp);
        }
        $msg = $resp['data']['responseMessage'] ?? 'SIM activation failed.';
        if ($request->ajax()) {
            return response()->json(['errors' => ['api' => $msg]], 400);
        }
        return back()->withErrors(['api' => $msg])->with('ppn_resp', $resp['data'] ?? $resp)->withInput();
    }

    public function simPortInSubmit(Request $request, PpnApiClient $api)
    {
        $data = $request->validate([
            'productId' => ['required','integer','min:1'],
            'skuId' => ['nullable','integer','min:1'],
            'simNumber' => ['required','string','min:1'],
            'zipCode' => ['required','integer'],
            'language' => ['nullable','string','max:10'],
            'email' => ['nullable','email','max:255'],
            'numberOfPlanMonths' => ['nullable','integer','min:0'],
            'areaCode' => ['nullable','string','max:3'],
            'imei' => ['nullable','string','max:32'],
            'operatorCode' => ['nullable','string','max:50'],
            'mobileNumber' => ['nullable','string','max:32'],
            'accountNumber' => ['nullable','string','max:100'],
            'passwordPin' => ['nullable','string','max:20'],
            'firstName' => ['nullable','string','max:100'],
            'lastName' => ['nullable','string','max:100'],
            'address' => ['nullable','string','max:255'],
            'city' => ['nullable','string','max:100'],
            'state' => ['nullable','string','max:100'],
            'accountHolderZip' => ['nullable','string','max:20'],
            'equipmentType' => ['nullable','string','max:50'],
            'streetNumber' => ['nullable','string','max:50'],
            'streetName' => ['nullable','string','max:100'],
            'contactNumber' => ['nullable','string','max:32'],
        ]);

        $skuId = $data['skuId'] ?? null;
        try {
            if (!$skuId) {
                $respSkus = $api->listSkusByProduct((int) $data['productId']);
                if (($respSkus['status'] ?? 0) === 200 && (($respSkus['data']['responseCode'] ?? null) === '000')) {
                    $arr = $respSkus['data']['payLoad'] ?? [];
                    if (isset($arr[0]['skuId'])) { $skuId = (int) $arr[0]['skuId']; }
                }
            }
        } catch (\Throwable $e) {}
        if (!$skuId) {
            if ($request->ajax()) {
                return response()->json(['errors' => ['productId' => 'Unable to resolve SKU for selected product.']], 400);
            }
            return back()->withErrors(['productId' => 'Unable to resolve SKU for selected product.'])->withInput();
        }

        $payload = [
            'skuId' => $skuId,
            'simNumber' => (string) $data['simNumber'],
            'zipCode' => (int) $data['zipCode'],
            'language' => (string) ($data['language'] ?? ''),
            'email' => (string) ($data['email'] ?? ''),
            'correlationId' => 'PORT-' . uniqid(),
            'numberOfPlanMonths' => (int) ($data['numberOfPlanMonths'] ?? 0),
            'areaCode' => (string) ($data['areaCode'] ?? ''),
            'imei' => (string) ($data['imei'] ?? ''),
            'operatorCode' => (string) ($data['operatorCode'] ?? ''),
            'mobileNumber' => (string) ($data['mobileNumber'] ?? ''),
            'accountNumber' => (string) ($data['accountNumber'] ?? ''),
            'passwordPin' => (string) ($data['passwordPin'] ?? ''),
            'firstName' => (string) ($data['firstName'] ?? ''),
            'lastName' => (string) ($data['lastName'] ?? ''),
            'address' => (string) ($data['address'] ?? ''),
            'city' => (string) ($data['city'] ?? ''),
            'state' => (string) ($data['state'] ?? ''),
            'accountHolderZip' => (string) ($data['accountHolderZip'] ?? ''),
            'equipmentType' => (string) ($data['equipmentType'] ?? ''),
            'streetNumber' => (string) ($data['streetNumber'] ?? ''),
            'streetName' => (string) ($data['streetName'] ?? ''),
            'contactNumber' => (string) ($data['contactNumber'] ?? ''),
        ];

        $resp = $api->simPortIn($payload);
        $ok = (($resp['status'] ?? 0) === 200) && (($resp['data']['responseCode'] ?? null) === '000');
        if ($ok) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'SIM port-in submitted successfully.',
                    'ppn_resp' => $resp['data'] ?? $resp
                ]);
            }
            return back()->with('message', 'SIM port-in submitted successfully.')->with('ppn_resp', $resp['data'] ?? $resp);
        }
        $msg = $resp['data']['responseMessage'] ?? 'SIM port-in failed.';
        if ($request->ajax()) {
            return response()->json(['errors' => ['api' => $msg]], 400);
        }
        return back()->withErrors(['api' => $msg])->with('ppn_resp', $resp['data'] ?? $resp)->withInput();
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
            if ($request->ajax()) {
                return response()->json(['errors' => ['amount' => 'Insufficient wallet balance.']], 400);
            }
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
            if ($request->ajax()) {
                return response()->json(['errors' => ['amount' => 'Amount must be at least ' . number_format($skuMin, 2)]], 400);
            }
            return back()->withErrors(['amount' => 'Amount must be at least ' . number_format($skuMin, 2)])->withInput();
        }
        if ($skuMax !== null && $amount > $skuMax) {
            if ($request->ajax()) {
                return response()->json(['errors' => ['amount' => 'Amount must be at most ' . number_format($skuMax, 2)]], 400);
            }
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
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Gift card order placed successfully.',
                    'ppn_resp' => $resp['data'] ?? $resp
                ]);
            }
            return back()->with('message', 'Gift card order placed successfully.')->with('ppn_resp', $resp['data'] ?? $resp);
        }

        $msg = $resp['data']['responseMessage'] ?? 'Gift card order failed.';
        if ($request->ajax()) {
            return response()->json(['errors' => ['api' => $msg]], 400);
        }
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
            if ($request->ajax()) {
                return response()->json(['errors' => ['amount' => 'Insufficient wallet balance.']], 400);
            }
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
            if ($request->ajax()) {
                return response()->json(['errors' => ['productId' => 'Unable to resolve SKU for selected product.']], 400);
            }
            return back()->withErrors(['productId' => 'Unable to resolve SKU for selected product.'])->withInput();
        }

        // Per request, do not enforce phone format constraints on server side

        // Validate amount against SKU min/max
        if (!is_null($skuMin) && $amount < (float) $skuMin) {
            if ($request->ajax()) {
                return response()->json(['errors' => ['amount' => 'Amount must be at least ' . number_format((float) $skuMin, 2)]], 400);
            }
            return back()->withErrors(['amount' => 'Amount must be at least ' . number_format((float) $skuMin, 2)])->withInput();
        }
        if (!is_null($skuMax) && $amount > (float) $skuMax) {
            if ($request->ajax()) {
                return response()->json(['errors' => ['amount' => 'Amount must be at most ' . number_format((float) $skuMax, 2)]], 400);
            }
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
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Topup placed successfully.',
                    'ppn_resp' => $resp['data'] ?? $resp
                ]);
            }
            return back()->with('message', 'Topup placed successfully.')->with('ppn_resp', $resp['data'] ?? $resp);
        }
        $msg = $resp['data']['responseMessage'] ?? 'Topup failed.';
        if ($request->ajax()) {
            return response()->json(['errors' => ['api' => $msg]], 400);
        }
        return back()->withErrors(['api' => $msg])->with('ppn_resp', $resp['data'] ?? $resp)->withInput();
    }
}


