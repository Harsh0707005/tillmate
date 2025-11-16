<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PpnApiClient;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DigitalItemsController extends Controller
{
    protected $ppnClient;

    public function __construct(PpnApiClient $ppnClient)
    {
        $this->ppnClient = $ppnClient;
    }

    /**
     * Display the digital items page with gift cards and topups.
     */
    public function index(Request $request)
    {
        $activeTab = $request->get('tab', 'gift-cards');
        $page = (int) $request->get('page', 1);
        $limit = 20;
        $search = $request->get('search', '');
        $countryCode = $request->get('countryCode', '');

        // Initialize data
        $giftCards = [];
        $countries = [];
        $hasNextPage = false;
        $totalCards = 0;
        $error = null;

        try {
            // Fetch gift cards if on gift-cards tab
            if ($activeTab === 'gift-cards') {
                // Try to get gift cards from cache or API
                $cacheKey = 'ppn_giftcards_all';
                $allGiftCards = Cache::remember($cacheKey, 3600, function () {
                    try {
                        $response = $this->ppnClient->listGiftcardSkus();
                        if ($response['status'] === 200 && isset($response['data']['payLoad'])) {
                            return $response['data']['payLoad'];
                        }
                        return [];
                    } catch (\Exception $e) {
                        Log::error('Failed to fetch gift cards', ['error' => $e->getMessage()]);
                        return [];
                    }
                });

                // Filter by search query
                if ($search) {
                    $allGiftCards = array_filter($allGiftCards, function ($card) use ($search) {
                        $searchLower = strtolower($search);
                        return stripos(strtolower($card['productName'] ?? ''), $searchLower) !== false ||
                               stripos(strtolower($card['subCategory'] ?? ''), $searchLower) !== false;
                    });
                    $allGiftCards = array_values($allGiftCards);
                }

                // Filter by country code
                if ($countryCode) {
                    $allGiftCards = array_filter($allGiftCards, function ($card) use ($countryCode) {
                        return strtoupper($card['countryCode'] ?? '') === strtoupper($countryCode);
                    });
                    $allGiftCards = array_values($allGiftCards);
                }

                // Pagination
                $totalCards = count($allGiftCards);
                $start = ($page - 1) * $limit;
                $giftCards = array_slice($allGiftCards, $start, $limit);
                $hasNextPage = ($start + $limit) < $totalCards;

                // Get unique countries for dropdown
                $countriesMap = [];
                foreach ($allGiftCards as $card) {
                    $code = $card['countryCode'] ?? '';
                    $name = $card['country'] ?? $code;
                    if ($code && !isset($countriesMap[$code])) {
                        $countriesMap[$code] = ['code' => $code, 'name' => $name];
                    }
                }
                $countries = array_values($countriesMap);
                usort($countries, function ($a, $b) {
                    return strcasecmp($a['name'], $b['name']);
                });
            }
        } catch (\Exception $e) {
            Log::error('Digital Items Controller Error', ['error' => $e->getMessage()]);
            $error = 'Unable to load digital items. Please try again later.';
        }

        return view('backend.digital_items.index', [
            'activeTab' => $activeTab,
            'giftCards' => $giftCards,
            'countries' => $countries,
            'page' => $page,
            'hasNextPage' => $hasNextPage,
            'totalCards' => $totalCards,
            'search' => $search,
            'countryCode' => $countryCode,
            'error' => $error,
        ]);
    }

    /**
     * Get gift cards data as JSON for AJAX requests.
     */
    public function getGiftCards(Request $request)
    {
        $page = (int) $request->get('page', 1);
        $limit = 20;
        $search = $request->get('search', '');
        $countryCode = $request->get('countryCode', '');

        try {
            // Get cached gift cards
            $cacheKey = 'ppn_giftcards_all';
            $allGiftCards = Cache::get($cacheKey, []);

            if (empty($allGiftCards)) {
                $response = $this->ppnClient->listGiftcardSkus();
                if ($response['status'] === 200 && isset($response['data']['payLoad'])) {
                    $allGiftCards = $response['data']['payLoad'];
                    Cache::put($cacheKey, $allGiftCards, 3600);
                }
            }

            // Apply filters
            if ($search) {
                $allGiftCards = array_filter($allGiftCards, function ($card) use ($search) {
                    $searchLower = strtolower($search);
                    return stripos(strtolower($card['productName'] ?? ''), $searchLower) !== false ||
                           stripos(strtolower($card['subCategory'] ?? ''), $searchLower) !== false;
                });
                $allGiftCards = array_values($allGiftCards);
            }

            if ($countryCode) {
                $allGiftCards = array_filter($allGiftCards, function ($card) use ($countryCode) {
                    return strtoupper($card['countryCode'] ?? '') === strtoupper($countryCode);
                });
                $allGiftCards = array_values($allGiftCards);
            }

            // Paginate
            $totalCards = count($allGiftCards);
            $start = ($page - 1) * $limit;
            $giftCards = array_slice($allGiftCards, $start, $limit);
            $hasNextPage = ($start + $limit) < $totalCards;

            return response()->json([
                'success' => true,
                'giftCards' => $giftCards,
                'pagination' => [
                    'page' => $page,
                    'limit' => $limit,
                    'totalCards' => $totalCards,
                    'hasNextPage' => $hasNextPage,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get gift cards', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to load gift cards',
            ], 500);
        }
    }

    /**
     * Get countries list as JSON.
     */
    public function getCountries()
    {
        try {
            $cacheKey = 'ppn_giftcards_countries';
            $countries = Cache::remember($cacheKey, 3600, function () {
                $response = $this->ppnClient->listGiftcardSkus();
                if ($response['status'] === 200 && isset($response['data']['payLoad'])) {
                    $countriesMap = [];
                    foreach ($response['data']['payLoad'] as $card) {
                        $code = $card['countryCode'] ?? '';
                        $name = $card['country'] ?? $code;
                        if ($code && !isset($countriesMap[$code])) {
                            $countriesMap[$code] = ['code' => $code, 'name' => $name];
                        }
                    }
                    $countries = array_values($countriesMap);
                    usort($countries, function ($a, $b) {
                        return strcasecmp($a['name'], $b['name']);
                    });
                    return $countries;
                }
                return [];
            });

            return response()->json([
                'success' => true,
                'countries' => $countries,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get countries', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to load countries',
            ], 500);
        }
    }

    /**
     * Purchase a gift card using wallet balance.
     */
    public function purchaseGiftCard(Request $request)
    {
        $validated = $request->validate([
            'skuId' => 'required|integer',
            'skuName' => 'required|string',
            'amount' => 'required|numeric|min:0.01',
            'recipientName' => 'required|string|max:255',
            'recipientEmail' => 'required|email|max:255',
            'minValue' => 'required|numeric',
            'maxValue' => 'required|numeric',
            'allowDecimal' => 'required|boolean',
            'currency' => 'nullable|string|max:10',
        ]);

        $purchaseService = app(\App\Services\GiftCardPurchaseService::class);

        $result = $purchaseService->purchaseGiftCard([
            'skuId' => $validated['skuId'],
            'productName' => $validated['skuName'],
            'amount' => $validated['amount'],
            'recipientName' => $validated['recipientName'],
            'recipientEmail' => $validated['recipientEmail'],
            'minValue' => $validated['minValue'],
            'maxValue' => $validated['maxValue'],
            'allowDecimal' => $validated['allowDecimal'],
            'currency' => $validated['currency'] ?? 'USD',
        ]);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => [
                    'transaction_id' => $result['transaction_id'],
                    'new_balance' => $result['new_balance'],
                    'amount' => $result['amount'],
                    'recipient_email' => $result['recipient_email'],
                ],
            ]);
        } else {
            return response()->json([
                'success' => false,
                'error' => $result['error'],
                'error_type' => $result['error_type'] ?? 'unknown',
            ], 400);
        }
    }

    /**
     * Get wallet balance for current tenant.
     */
    public function getWalletBalance()
    {
        $purchaseService = app(\App\Services\GiftCardPurchaseService::class);
        $result = $purchaseService->getWalletBalance();

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'balance' => $result['balance'],
                'currency' => $result['currency'],
            ]);
        } else {
            return response()->json([
                'success' => false,
                'error' => $result['error'],
            ], 400);
        }
    }
}

