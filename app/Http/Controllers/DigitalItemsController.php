<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PpnApiClient;
use App\Services\MobileTopupService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DigitalItemsController extends Controller
{
    protected $ppnClient;

    public function __construct(PpnApiClient $ppnClient, MobileTopupService $mobileTopupService)
    {
        $this->ppnClient = $ppnClient;
        $this->mobileTopupService = $mobileTopupService;
    }

    /**
     * Display the digital items page with gift cards and topups.
     */
    public function index(Request $request)
    {
        $activeTab = $request->get('tab', 'gift-cards');
        $page = (int) $request->get('page', 1);
        $limit = 20;
        $search = $request->get('search') ?? '';
        $countryCode = $request->get('countryCode') ?? '';

        // Initialize data
        $giftCards = [];
        $countries = [];
        $hasNextPage = false;
        $totalCards = 0;
        $error = null;
        $topupProducts = [];
        $countryNameMap = [];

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

                // Filter out Visa and MasterCard giftcards
                $allGiftCards = array_filter($allGiftCards, function ($card) {
                    $productName = strtolower($card['productName'] ?? '');
                    return stripos($productName, 'visa') === false && 
                           stripos($productName, 'mastercard') === false &&
                           stripos($productName, 'master card') === false;
                });
                $allGiftCards = array_values($allGiftCards);

                // Group by productName
                $groupedCards = [];
                foreach ($allGiftCards as $card) {
                    $productName = $card['productName'] ?? 'Unknown';
                    if (!isset($groupedCards[$productName])) {
                        $groupedCards[$productName] = [];
                    }
                    $groupedCards[$productName][] = $card;
                }
                
                // Convert to array of groups (each group has productName and variants)
                $giftCardGroups = [];
                foreach ($groupedCards as $productName => $variants) {
                    $giftCardGroups[] = [
                        'productName' => $productName,
                        'imageUrl' => $variants[0]['imageUrl'] ?? null,
                        'countryCode' => $variants[0]['countryCode'] ?? null,
                        'subCategory' => $variants[0]['subCategory'] ?? null,
                        'variants' => $variants,
                    ];
                }
                
                // Pagination
                $totalCards = count($giftCardGroups);
                $start = ($page - 1) * $limit;
                $giftCards = array_slice($giftCardGroups, $start, $limit);
                $hasNextPage = ($start + $limit) < $totalCards;

                // Load countries from PPN /catalog/countries (same as Node marketplace)
                $countries = $this->loadCountriesFromPpn();
            } elseif ($activeTab === 'topups') {
                // Load mobile topup products (similar to Node /api/topups/products)
                $topupProducts = $this->loadTopupProductsFromPpn($search, $countryCode);
                
                // Load countries from PPN for topups as well
                $countries = $this->loadCountriesFromPpn();
            }
            
            // Create country code to name mapping for topup products
            foreach ($countries as $country) {
                $countryNameMap[strtoupper($country['code'])] = $country['name'];
            }
        } catch (\Exception $e) {
            Log::error('Digital Items Controller Error', ['error' => $e->getMessage()]);
            $error = 'Unable to load digital items. Please try again later.';
        }

        return view('backend.digital_items.index', [
            'activeTab' => $activeTab,
            'giftCards' => $giftCards,
            'countries' => $countries,
            'topupProducts' => $topupProducts,
            'countryNameMap' => $countryNameMap,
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

            // Filter out Visa and MasterCard giftcards
            $allGiftCards = array_filter($allGiftCards, function ($card) {
                $productName = strtolower($card['productName'] ?? '');
                return stripos($productName, 'visa') === false && 
                       stripos($productName, 'mastercard') === false &&
                       stripos($productName, 'master card') === false;
            });
            $allGiftCards = array_values($allGiftCards);

            // Group by productName
            $groupedCards = [];
            foreach ($allGiftCards as $card) {
                $productName = $card['productName'] ?? 'Unknown';
                if (!isset($groupedCards[$productName])) {
                    $groupedCards[$productName] = [];
                }
                $groupedCards[$productName][] = $card;
            }
            
            // Convert to array of groups (each group has productName and variants)
            $giftCardGroups = [];
            foreach ($groupedCards as $productName => $variants) {
                $giftCardGroups[] = [
                    'productName' => $productName,
                    'imageUrl' => $variants[0]['imageUrl'] ?? null,
                    'countryCode' => $variants[0]['countryCode'] ?? null,
                    'subCategory' => $variants[0]['subCategory'] ?? null,
                    'variants' => $variants,
                ];
            }
            
            // Paginate
            $totalCards = count($giftCardGroups);
            $start = ($page - 1) * $limit;
            $giftCards = array_slice($giftCardGroups, $start, $limit);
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
            $countries = $this->loadCountriesFromPpn();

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
     * Load list of countries from PPN /catalog/countries (with caching).
     *
     * This mirrors the Node.js marketplace implementation in
     * `app/api/countries/route.ts`.
     *
     * @return array<int, array{code:string,name:string}>
     */
    protected function loadCountriesFromPpn(): array
    {
        $cacheKey = 'ppn_countries_all';

        return Cache::remember($cacheKey, 3600, function () {
            try {
                $response = $this->ppnClient->listCountries();
            } catch (\Throwable $e) {
                Log::error('Failed to fetch countries from PPN', ['error' => $e->getMessage()]);
                return [];
            }

            if (($response['status'] ?? 0) !== 200) {
                Log::warning('PPN countries API returned non-200 status', ['status' => $response['status'] ?? null]);
                return [];
            }

            $data = $response['data']['payLoad'] ?? $response['data']['payLoad'] ?? null;
            // Some PPN environments may return the payload directly at root level
            if (!is_array($data)) {
                $data = $response['data']['payLoad'] ?? ($response['data'] ?? []);
            }

            if (!is_array($data)) {
                return [];
            }

            $countries = [];
            foreach ($data as $country) {
                if (!is_array($country)) {
                    continue;
                }
                $code = (string) ($country['countryCode'] ?? '');
                $name = (string) ($country['countryName'] ?? $code);
                if ($code === '') {
                    continue;
                }
                $countries[] = [
                    'code' => strtoupper($code),
                    'name' => $name,
                ];
            }

            usort($countries, function ($a, $b) {
                return strcasecmp($a['name'], $b['name']);
            });

            return $countries;
        });
    }

    /**
     * Load topup products from PPN (categoryId=2), similar to Node /api/topups/products.
     *
     * @param string $search Optional search term (filtered locally)
     * @param string $countryCode Optional country code filter (passed to API)
     * @return array<int, array<string,mixed>>
     */
    protected function loadTopupProductsFromPpn(string $search = '', string $countryCode = ''): array
    {
        // Normalize parameters
        $search = $search ?? '';
        $countryCode = $countryCode ?? '';
        
        // Build cache key based on countryCode (since API supports it)
        $cacheKey = 'ppn_topup_products_' . ($countryCode ?: 'all');

        // Build API query parameters
        $queryParams = ['categoryId' => 2];
        if ($countryCode !== '') {
            $queryParams['countryCode'] = $countryCode;
        }

        $products = Cache::remember($cacheKey, 3600, function () use ($queryParams) {
            try {
                // Pass categoryId and countryCode to API
                $response = $this->ppnClient->listProducts($queryParams);
            } catch (\Throwable $e) {
                Log::error('Failed to fetch topup products from PPN', ['error' => $e->getMessage()]);
                return [];
            }

            if (($response['status'] ?? 0) !== 200) {
                Log::warning('PPN topup products API returned non-200 status', ['status' => $response['status'] ?? null]);
                return [];
            }

            $payLoad = $response['data']['payLoad'] ?? ($response['data'] ?? []);

            return is_array($payLoad) ? $payLoad : [];
        });

        // Filter by search query locally (API doesn't support search parameter)
        if ($search !== '') {
            $searchLower = mb_strtolower($search);
            $products = array_values(array_filter($products, function ($product) use ($searchLower) {
                if (!is_array($product)) {
                    return false;
                }
                $name = mb_strtolower((string) ($product['productName'] ?? ''));
                $operator = mb_strtolower((string) ($product['operatorName'] ?? ''));
                $productCountryCode = mb_strtolower((string) ($product['countryCode'] ?? ''));

                return str_contains($name, $searchLower)
                    || str_contains($operator, $searchLower)
                    || str_contains($productCountryCode, $searchLower);
            }));
        }

        return $products;
    }

    /**
     * Get SKUs for a given topup product (JSON).
     */
    public function getTopupSkus(Request $request)
    {
        $productId = (int) $request->get('productId', 0);

        if ($productId <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Product ID is required',
            ], 400);
        }

        try {
            $response = $this->ppnClient->listSkusByProduct($productId);

            if (($response['status'] ?? 0) !== 200) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to fetch SKUs',
                ], 500);
            }

            $payLoad = $response['data']['payLoad'] ?? [];

            return response()->json([
                'success' => true,
                'skus' => $payLoad,
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to get topup SKUs', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch SKUs',
            ], 500);
        }
    }

    /**
     * Send a mobile topup using wallet balance.
     */
    public function sendTopup(Request $request)
    {
        $validated = $request->validate([
            'skuId' => 'required|integer',
            'productId' => 'required|integer',
            'productName' => 'required|string',
            'mobile' => 'required|string',
            'email' => 'required|email',
            'amount' => 'required|numeric|min:0.01',
            'countryCode' => 'nullable|string|max:10',
            'minValue' => 'nullable|numeric',
            'maxValue' => 'nullable|numeric',
            'currency' => 'nullable|string|max:10',
        ]);

        $result = $this->mobileTopupService->sendTopup([
            'skuId' => $validated['skuId'],
            'productId' => $validated['productId'],
            'productName' => $validated['productName'],
            'mobile' => $validated['mobile'],
            'email' => $validated['email'],
            'amount' => (float) $validated['amount'],
            'countryCode' => $validated['countryCode'] ?? null,
            'minValue' => $validated['minValue'] ?? null,
            'maxValue' => $validated['maxValue'] ?? null,
            'currency' => $validated['currency'] ?? 'USD',
        ]);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => $result['message'] ?? 'Topup sent successfully!',
                'data' => [
                    'transaction_id' => $result['transaction_id'] ?? null,
                    'new_balance' => $result['new_balance'] ?? null,
                    'amount' => $result['amount'] ?? null,
                    'mobile' => $result['recipient_mobile'] ?? null,
                ],
            ]);
        }

        return response()->json([
            'success' => false,
            'error' => $result['error'] ?? 'Failed to send topup',
            'error_type' => $result['error_type'] ?? 'unknown',
        ], 400);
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

