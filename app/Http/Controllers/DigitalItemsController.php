<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PpnApiClient;
use App\Services\MobileTopupService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Models\Customer;
use App\Models\CustomerGroup;

class DigitalItemsController extends Controller
{
    protected $ppnClient;
    protected $mobileTopupService;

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

                // Filter out Visa and MasterCard giftcards (same as API)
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
                $originalImageUrl = $variants[0]['imageUrl'] ?? null;
                // Apply image URL transformation (same as web)
                $transformedImageUrl = $this->transformGiftCardImageUrl($productName, $originalImageUrl);
                
                // Transform variants to match mobile app structure
                $transformedVariants = array_map(function ($variant) {
                    return $this->transformGiftCardVariant($variant);
                }, $variants);
                
                $giftCardGroups[] = [
                    'productName' => $productName,
                    'imageUrl' => $transformedImageUrl,
                    'countryCode' => $variants[0]['countryCode'] ?? null,
                    'subCategory' => $variants[0]['subCategory'] ?? null,
                    'variants' => $transformedVariants,
                ];
            }

            // Sort gift cards by priority order (same as web)
            $giftCardGroups = $this->sortGiftCardsByPriority($giftCardGroups);

                // Return all gift cards (no pagination)
                $totalCards = count($giftCardGroups);
                $giftCards = $giftCardGroups;
                $hasNextPage = false;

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

        // Load customers for recipient autocomplete (same as POS)
        $lims_customer_list = Customer::where('is_active', true)->get();
        $lims_customer_group_all = \App\Models\CustomerGroup::where('is_active', true)->get();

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
            'lims_customer_list' => $lims_customer_list,
            'lims_customer_group_all' => $lims_customer_group_all,
        ]);
    }

    /**
     * Get gift cards data as JSON for AJAX requests.
     */
    public function getGiftCards(Request $request)
    {
        $search = $request->get('search', '');
        $countryCode = $request->get('countryCode', '');

        Log::info('[DigitalItems] getGiftCards called', [
            'search' => $search,
            'countryCode' => $countryCode,
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'has_auth' => $request->hasHeader('Authorization'),
        ]);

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
                $originalImageUrl = $variants[0]['imageUrl'] ?? null;
                // Apply image URL transformation (same as web)
                $transformedImageUrl = $this->transformGiftCardImageUrl($productName, $originalImageUrl);
                
                // Transform variants to match mobile app structure
                $transformedVariants = array_map(function ($variant) {
                    return $this->transformGiftCardVariant($variant);
                }, $variants);
                
                $giftCardGroups[] = [
                    'productName' => $productName,
                    'imageUrl' => $transformedImageUrl,
                    'countryCode' => $variants[0]['countryCode'] ?? null,
                    'subCategory' => $variants[0]['subCategory'] ?? null,
                    'variants' => $transformedVariants,
                ];
            }

            // Sort gift cards by priority order (same as web)
            $giftCardGroups = $this->sortGiftCardsByPriority($giftCardGroups);

            // Return all gift cards (no pagination)
            $giftCards = $giftCardGroups;
            $totalCards = count($giftCards);

            Log::info('[DigitalItems] getGiftCards success', [
                'count' => $totalCards,
            ]);

            return response()->json([
                'success' => true,
                'giftCards' => $giftCards,
                'pagination' => [
                    'totalCards' => $totalCards,
                    'hasNextPage' => false,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('[DigitalItems] Failed to get gift cards', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to load gift cards',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get countries list as JSON.
     */
    public function getCountries()
    {
        Log::info('[DigitalItems] getCountries called');
        
        try {
            $countries = $this->loadCountriesFromPpn();

            Log::info('[DigitalItems] getCountries success', [
                'count' => count($countries),
            ]);

            return response()->json([
                'success' => true,
                'countries' => $countries,
            ]);
        } catch (\Exception $e) {
            Log::error('[DigitalItems] Failed to get countries', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to load countries',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get topup products as JSON for mobile app.
     * Supports pagination (page, limit) and search.
     */
    public function getTopupProducts(Request $request)
    {
        $search = $request->get('search', '');
        $countryCode = $request->get('countryCode', '');
        $page = max(1, (int) $request->get('page', 1));
        $limit = max(1, min(100, (int) $request->get('limit', 20)));

        Log::info('[DigitalItems] getTopupProducts called', [
            'search' => $search,
            'countryCode' => $countryCode,
            'page' => $page,
            'limit' => $limit,
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'has_auth' => $request->hasHeader('Authorization'),
        ]);

        try {
            $all = $this->loadTopupProductsFromPpn($search, $countryCode);
            $offset = ($page - 1) * $limit;
            $topupProducts = array_values(array_slice($all, $offset, $limit));

            Log::info('[DigitalItems] getTopupProducts success', [
                'count' => count($topupProducts),
                'total' => count($all),
            ]);

            return response()->json([
                'success' => true,
                'topupProducts' => $topupProducts,
            ]);
        } catch (\Exception $e) {
            Log::error('[DigitalItems] Failed to get topup products', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to load topup products',
                'error' => $e->getMessage(),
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

        // Enrich products with SKU price data
        $products = $this->enrichTopupProductsWithPrices($products);

        return $products;
    }

    /**
     * Enrich topup products with price ranges from SKU data.
     *
     * @param array<int, array<string,mixed>> $products
     * @return array<int, array<string,mixed>>
     */
    protected function enrichTopupProductsWithPrices(array $products): array
    {
        if (empty($products)) {
            return $products;
        }

        // Limit enrichment to first 100 products to avoid performance issues
        // Remaining products will use default/fallback values
        $maxEnrichment = 100;
        $enrichedProducts = [];
        $enrichmentCount = 0;

        foreach ($products as $product) {
            if (!is_array($product) || empty($product['productId'])) {
                $enrichedProducts[] = $product;
                continue;
            }

            $productId = (int) $product['productId'];
            $shouldEnrich = $enrichmentCount < $maxEnrichment;

            if ($shouldEnrich) {
                // Try to get SKU data from cache first
                $cacheKey = 'ppn_topup_sku_' . $productId;
                $skuData = Cache::remember($cacheKey, 3600, function () use ($productId) {
                    try {
                        $response = $this->ppnClient->listSkusByProduct($productId);

                        if (($response['status'] ?? 0) !== 200) {
                            return null;
                        }

                        $payLoad = $response['data']['payLoad'] ?? [];

                        // Return first SKU if available
                        return is_array($payLoad) && !empty($payLoad) ? $payLoad[0] : null;
                    } catch (\Throwable $e) {
                        Log::warning('Failed to fetch SKU for topup product', [
                            'productId' => $productId,
                            'error' => $e->getMessage(),
                        ]);
                        return null;
                    }
                });

                // Extract min/max prices from SKU data
                if ($skuData && is_array($skuData)) {
                    $minPrice = null;
                    $maxPrice = null;

                    // Try to get from faceValueInWalletCurrency first (preferred)
                    if (isset($skuData['min']['faceValueInWalletCurrency'])) {
                        $minPrice = (float) $skuData['min']['faceValueInWalletCurrency'];
                    } elseif (isset($skuData['min']['faceValue'])) {
                        $minPrice = (float) $skuData['min']['faceValue'];
                    }

                    if (isset($skuData['max']['faceValueInWalletCurrency'])) {
                        $maxPrice = (float) $skuData['max']['faceValueInWalletCurrency'];
                    } elseif (isset($skuData['max']['faceValue'])) {
                        $maxPrice = (float) $skuData['max']['faceValue'];
                    }

                    // Add price data to product
                    if ($minPrice !== null) {
                        $product['minAmount'] = $minPrice;
                    }
                    if ($maxPrice !== null) {
                        $product['maxAmount'] = $maxPrice;
                    }
                }

                $enrichmentCount++;
            }

            $enrichedProducts[] = $product;
        }

        return $enrichedProducts;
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

            // Normalize raw PPN SKU payload into a flat structure tailored
            // for the mobile app (mirrors web logic in ppn/topups.blade.php)
            $normalizedSkus = [];

            foreach ($payLoad as $rawSku) {
                if (!is_array($rawSku)) {
                    continue;
                }

                $min = isset($rawSku['min']) && is_array($rawSku['min']) ? $rawSku['min'] : [];
                $max = isset($rawSku['max']) && is_array($rawSku['max']) ? $rawSku['max'] : [];

                // Helper for safe double parsing
                $toFloat = function ($value) {
                    if ($value === null) {
                        return null;
                    }
                    if (is_float($value) || is_int($value)) {
                        return (float) $value;
                    }
                    if (is_string($value) && $value !== '') {
                        return is_numeric($value) ? (float) $value : null;
                    }
                    return null;
                };

                // Prefer wallet currency amounts first (what user pays), then face value
                $minFace = $toFloat($min['faceValueInWalletCurrency'] ?? $min['faceValue'] ?? null);
                $maxFace = $toFloat($max['faceValueInWalletCurrency'] ?? $max['faceValue'] ?? null);

                // Determine if this is a fixed amount SKU (min == max > 0)
                $isFixedAmount = $minFace !== null && $maxFace !== null && $minFace > 0 && $maxFace > 0 && $minFace === $maxFace;

                // Sales tax – web reads it from min / max or top level
                $salesTax = $toFloat($min['salesTax'] ?? $max['salesTax'] ?? $rawSku['salesTax'] ?? 0);

                // Delivered amount and currency (what the recipient gets)
                $minDelivered = $toFloat($min['deliveredAmount'] ?? null);
                $maxDelivered = $toFloat($max['deliveredAmount'] ?? null);
                $deliveryCurrencyCode = $min['deliveryCurrencyCode']
                    ?? $max['deliveryCurrencyCode']
                    ?? $min['faceValueCurrency']
                    ?? $max['faceValueCurrency']
                    ?? ($rawSku['deliveryCurrencyCode'] ?? null);

                // Currency charged from wallet
                $currencyCode = $min['faceValueCurrency']
                    ?? $max['faceValueCurrency']
                    ?? ($rawSku['currencyCode'] ?? $rawSku['currency_code'] ?? 'USD');

                $normalizedSkus[] = [
                    'skuId' => $rawSku['skuId'] ?? $rawSku['sku_id'] ?? null,
                    // Amounts the wallet is charged (used by app for amount UI)
                    'minAmount' => $minFace,
                    'maxAmount' => $maxFace,
                    // Fixed denomination face value if applicable
                    'faceValue' => $isFixedAmount ? $minFace : null,
                    'currencyCode' => $currencyCode,
                    'isFixedDenomination' => $isFixedAmount,
                    // Extra pricing details for UI
                    'salesTax' => $salesTax ?? 0.0,
                    'minDeliveredAmount' => $minDelivered,
                    'maxDeliveredAmount' => $maxDelivered,
                    'deliveryCurrencyCode' => $deliveryCurrencyCode,
                ];
            }

            return response()->json([
                'success' => true,
                'skus' => $normalizedSkus,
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
            'stripe_order_id' => $request->input('stripe_order_id'), // For inwallet payments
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
            // Provide a generic message field for mobile clients expecting "message"
            'message' => $result['error'] ?? 'Failed to send topup',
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
            'customer_id' => 'nullable|integer|exists:customers,id',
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
            'stripe_order_id' => $request->input('stripe_order_id'), // For inwallet payments
            'customer_id' => $validated['customer_id'] ?? null, // Link to customer for sales tracking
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
                    'customer_id' => $validated['customer_id'] ?? null,
                ],
            ]);
        } else {
            return response()->json([
                'success' => false,
                'error' => $result['error'],
                // Provide a generic message field for mobile clients expecting "message"
                'message' => $result['error'] ?? 'Failed to purchase gift card',
                'error_type' => $result['error_type'] ?? 'unknown',
            ], 400);
        }
    }

    /**
     * Get wallet balance for current tenant.
     */
    public function getWalletBalance()
    {
        Log::info('[DigitalItems] getWalletBalance called');
        
        $purchaseService = app(\App\Services\GiftCardPurchaseService::class);
        $result = $purchaseService->getWalletBalance();

        if ($result['success']) {
            Log::info('[DigitalItems] getWalletBalance success', [
                'balance' => $result['balance'],
                'currency' => $result['currency'],
            ]);
            return response()->json([
                'success' => true,
                'balance' => $result['balance'],
                'currency' => $result['currency'],
            ]);
        } else {
            Log::error('[DigitalItems] getWalletBalance failed', [
                'error' => $result['error'] ?? 'Unknown error',
            ]);
            return response()->json([
                'success' => false,
                'error' => $result['error'],
            ], 400);
        }
    }

    /**
     * Sort gift cards by priority order.
     * 
     * @param array $giftCardGroups
     * @return array
     */
    protected function sortGiftCardsByPriority(array $giftCardGroups): array
    {
        // Define priority order (lower number = higher priority)
        // Each entry maps keywords to a priority number
        $priorityMap = [
            // Priority 1: Amazon (US) - must check first for exact match
            ['keywords' => ['amazon (us)', 'amazon us', 'prepaid virtual mastercard europe', 'virtual visa card'], 'priority' => 1],
            // Priority 2: Apple / iTunes
            ['keywords' => ['apple', 'itunes', 'apple / itunes', 'apple/itunes'], 'priority' => 2],
            // Priority 3: Google Play
            ['keywords' => ['google play', 'googleplay'], 'priority' => 3],
            // Priority 4: PlayStation
            ['keywords' => ['playstation', 'play station', 'psn'], 'priority' => 4],
            // Priority 5: Xbox
            ['keywords' => ['xbox'], 'priority' => 5],
            // Priority 6: Netflix
            ['keywords' => ['netflix'], 'priority' => 6],
            // Priority 7: Steam
            ['keywords' => ['steam'], 'priority' => 7],
            // Priority 8: Spotify
            ['keywords' => ['spotify'], 'priority' => 8],
            // Priority 9: Hulu
            ['keywords' => ['hulu'], 'priority' => 9],
            // Priority 10: Disney+
            ['keywords' => ['disney+', 'disney plus', 'disney'], 'priority' => 10],
            // Priority 11: Uber (but not Uber Eats)
            ['keywords' => ['uber'], 'priority' => 11, 'exclude' => ['uber eats', 'ubereats']],
            // Priority 12: Uber Eats
            ['keywords' => ['uber eats', 'ubereats'], 'priority' => 12],
            // Priority 13: Walmart
            ['keywords' => ['walmart'], 'priority' => 13],
            // Priority 14: DoorDash
            ['keywords' => ['doordash', 'door dash'], 'priority' => 14],
            // Priority 15: Roblox
            ['keywords' => ['roblox'], 'priority' => 15],
            // Priority 16: PUBG / Mobile
            ['keywords' => ['pubg', 'pubg mobile', 'pubg / mobile'], 'priority' => 16],
            // Priority 17: Nintendo eShop
            ['keywords' => ['nintendo eshop', 'nintendo e-shop', 'nintendo'], 'priority' => 17],
        ];

        // Helper function to get priority for a product name
        $getPriority = function ($productName, $countryCode = null) use ($priorityMap) {
            $nameLower = strtolower(trim($productName));
            $countryCodeUpper = $countryCode ? strtoupper(trim($countryCode)) : null;

            // Special case: Amazon (US) - check for exact match or US country code
            if (stripos($nameLower, 'amazon') !== false) {
                if (
                    stripos($nameLower, '(us)') !== false ||
                    stripos($nameLower, ' us') !== false ||
                    $countryCodeUpper === 'US'
                ) {
                    return 1; // Amazon (US)
                }
            }

            // Check each priority entry in order (priority 1, 2, 3...)
            foreach ($priorityMap as $entry) {
                $keywords = $entry['keywords'];
                $priority = $entry['priority'];
                $exclude = $entry['exclude'] ?? [];

                // Sort keywords by length (longer/more specific first) within this entry
                $sortedKeywords = $keywords;
                usort($sortedKeywords, function ($a, $b) {
                    return strlen($b) <=> strlen($a);
                });

                // Check if product name matches any keyword (check longer keywords first)
                foreach ($sortedKeywords as $keyword) {
                    if (stripos($nameLower, $keyword) !== false) {
                        // Check if it should be excluded (e.g., "Uber" should not match "Uber Eats")
                        $shouldExclude = false;
                        if (!empty($exclude)) {
                            foreach ($exclude as $excludeKeyword) {
                                if (stripos($nameLower, $excludeKeyword) !== false) {
                                    $shouldExclude = true;
                                    break;
                                }
                            }
                        }

                        if (!$shouldExclude) {
                            return $priority;
                        }
                    }
                }
            }

            // No match - assign high priority number (appears after all prioritized items)
            return 999;
        };

        // Sort the groups
        usort($giftCardGroups, function ($a, $b) use ($getPriority) {
            $priorityA = $getPriority($a['productName'] ?? '', $a['countryCode'] ?? null);
            $priorityB = $getPriority($b['productName'] ?? '', $b['countryCode'] ?? null);

            // If same priority, sort alphabetically
            if ($priorityA === $priorityB) {
                return strcasecmp($a['productName'] ?? '', $b['productName'] ?? '');
            }

            return $priorityA <=> $priorityB;
        });

        return $giftCardGroups;
    }

    /**
     * Transform gift card image URL based on product name (same logic as web).
     * Uses local images from /landlord/images/digital items images/ if available,
     * otherwise falls back to API imageUrl if it's valid.
     *
     * @param string $productName
     * @param string|null $originalImageUrl
     * @return string|null
     */
    protected function transformGiftCardImageUrl(string $productName, ?string $originalImageUrl): ?string
    {
        // First, try to get local image path based on product name
        $localImagePath = $this->getGiftCardImagePath($productName);
        if ($localImagePath) {
            // Convert to full URL
            $transformedUrl = url($localImagePath);
            Log::debug('[DigitalItems] Image transformed to local path', [
                'productName' => $productName,
                'localPath' => $localImagePath,
                'fullUrl' => $transformedUrl,
            ]);
            return $transformedUrl;
        }

        // If no local image, check if original imageUrl is valid
        if ($this->isValidImageUrl($originalImageUrl)) {
            Log::debug('[DigitalItems] Using original imageUrl', [
                'productName' => $productName,
                'imageUrl' => $originalImageUrl,
            ]);
            return $originalImageUrl;
        }

        // Return null if no valid image
        Log::debug('[DigitalItems] No valid image found', [
            'productName' => $productName,
            'originalImageUrl' => $originalImageUrl,
        ]);
        return null;
    }

    /**
     * Get local image path based on gift card product name (same logic as web).
     *
     * @param string $productName
     * @return string|null
     */
    protected function getGiftCardImagePath(string $productName): ?string
    {
        if (empty($productName)) {
            return null;
        }

        $name = strtolower(trim($productName));
        $imageMap = [
            // Longer/more specific matches first
            'amazon prime' => 'prime_image.png',
            'app store' => 'apple_image.png',
            'disney+' => 'disney_image.png',
            'disney plus' => 'disney_image.png',
            'google play' => 'google_play_image.png',
            'play station' => 'playstation_image.png',
            'uber eats' => 'uber_image.png',
            'playerunknown' => 'pubg_image.png',
            // Then shorter matches
            'amazon' => 'amazon_image.png',
            'apple' => 'apple_image.png',
            'itunes' => 'apple_image.png',
            'binance' => 'binance_image.png',
            'disney' => 'disney_image.png',
            'fortnite' => 'fortnite_image.png',
            'google' => 'google_play_image.png',
            'hotels' => 'hotels_image.png',
            'hulu' => 'hulu_image.png',
            'mastercard' => 'mastercard_image.png',
            'minecraft' => 'minecraft_image.png',
            'netflix' => 'netflix_image.png',
            'nintendo' => 'ninetendo_image.png',
            'ninetendo' => 'ninetendo_image.png',
            'playstation' => 'playstation_image.png',
            'psn' => 'playstation_image.png',
            'prime' => 'prime_image.png',
            'pubg' => 'pubg_image.png',
            'roblox' => 'roblox_image.png',
            'sephora' => 'sephora_image.png',
            'spotify' => 'spotify_image.png',
            'uber' => 'uber_image.png',
            'visa' => 'visa_image.png',
            'walmart' => 'wallmart_image.png',
            'wallmart' => 'wallmart_image.png',
            'xbox' => 'xbox_image.png',
            'microsoft' => 'xbox_image.png',
        ];

        // Sort by key length (longest first) to match more specific terms first
        uksort($imageMap, function ($a, $b) {
            return strlen($b) - strlen($a);
        });

        // Try to find a match - check if key appears in the product name
        foreach ($imageMap as $key => $image) {
            // Use word boundary or check if key is at word boundary
            // This ensures "xbox" matches "xbox us" but "uber" doesn't match "uber eats" when we want "uber eats"
            if (preg_match('/\b' . preg_quote($key, '/') . '\b/i', $name) ||
                strpos($name, $key) !== false) {
                return '/landlord/images/digital items images/' . $image;
            }
        }

        return null;
    }

    /**
     * Check if imageUrl is valid (not ending with /index/ without additional IDs).
     * Same logic as web implementation.
     *
     * @param string|null $imageUrl
     * @return bool
     */
    protected function isValidImageUrl(?string $imageUrl): bool
    {
        if (empty($imageUrl)) {
            return false;
        }

        // Check if URL ends with /index/ or /index (without additional path segments or query params that indicate a valid image)
        $url = trim($imageUrl);

        // Remove query parameters and fragments for checking
        $parsedUrl = parse_url($url);
        $path = $parsedUrl['path'] ?? '';

        // Check if path ends with /index/ or /index
        if (preg_match('#/index/?$#', $path)) {
            // If it ends with /index/ or /index, it's likely invalid
            return false;
        }

        // Also check if the full URL (without query) ends with /index/
        if (preg_match('#/index/?$#', rtrim($url, '/?&'))) {
            return false;
        }

        return true;
    }

    /**
     * Transform gift card variant from PPN API structure to mobile app structure.
     * PPN API has: { skuId, min: {faceValue, faceValueCurrency}, max: {faceValue}, allowDecimal }
     * Mobile app expects: { skuId, minFaceValue, maxFaceValue, faceValue, currencyCode, ... }
     *
     * @param array $variant Raw variant from PPN API
     * @return array Transformed variant for mobile app
     */
    protected function transformGiftCardVariant(array $variant): array
    {
        // Extract min/max face values
        $minFaceValue = isset($variant['min']['faceValue']) ? (float) $variant['min']['faceValue'] : null;
        $maxFaceValue = isset($variant['max']['faceValue']) ? (float) $variant['max']['faceValue'] : null;
        
        // If min/max are not set, try alternative paths
        if ($minFaceValue === null && isset($variant['minFaceValue'])) {
            $minFaceValue = (float) $variant['minFaceValue'];
        }
        if ($maxFaceValue === null && isset($variant['maxFaceValue'])) {
            $maxFaceValue = (float) $variant['maxFaceValue'];
        }
        
        // Default to 0 if still null
        $minFaceValue = $minFaceValue ?? 0;
        $maxFaceValue = $maxFaceValue ?? $minFaceValue;
        
        // Extract currency
        $currencyCode = $variant['min']['faceValueCurrency'] ?? 
                      $variant['max']['faceValueCurrency'] ?? 
                      $variant['currencyCode'] ?? 
                      'USD';
        
        // Calculate faceValue: if min === max, use that value; otherwise null (indicates range)
        $faceValue = ($minFaceValue === $maxFaceValue) ? $minFaceValue : null;
        
        // Extract other fields
        $skuId = $variant['skuId'] ?? $variant['sku_id'] ?? null;
        $productName = $variant['productName'] ?? null;
        $countryCode = $variant['countryCode'] ?? $variant['country_code'] ?? null;
        $imageUrl = $variant['imageUrl'] ?? $variant['image_url'] ?? null;
        $allowDecimal = $variant['allowDecimal'] ?? $variant['allow_decimal'] ?? true;
        
        // Build transformed variant
        $transformed = [
            'skuId' => $skuId,
            'productName' => $productName,
            'minFaceValue' => $minFaceValue,
            'maxFaceValue' => $maxFaceValue,
            'currencyCode' => $currencyCode,
            'countryCode' => $countryCode,
            'imageUrl' => $imageUrl,
            'isFixedDenomination' => $minFaceValue === $maxFaceValue,
        ];
        
        // Only include faceValue if it's a fixed denomination
        if ($faceValue !== null) {
            $transformed['faceValue'] = $faceValue;
        }
        
        // Include allowDecimal for validation
        $transformed['allowDecimal'] = $allowDecimal;
        
        // Also include original min/max objects for backward compatibility if needed
        if (isset($variant['min']) || isset($variant['max'])) {
            $transformed['min'] = $variant['min'] ?? null;
            $transformed['max'] = $variant['max'] ?? null;
        }
        
        Log::debug('[DigitalItems] Transformed variant', [
            'skuId' => $skuId,
            'productName' => $productName,
            'minFaceValue' => $minFaceValue,
            'maxFaceValue' => $maxFaceValue,
            'faceValue' => $faceValue,
            'currencyCode' => $currencyCode,
        ]);

        return $transformed;
    }

    /**
     * Search customers by name or phone number (for mobile app autocomplete)
     */
    public function searchCustomers(Request $request)
    {
        $search = $request->get('search', '');

        Log::info('[DigitalItems] searchCustomers', ['search' => $search]);

        if (strlen($search) < 2) {
            return response()->json([
                'success' => true,
                'customers' => [],
            ]);
        }

        try {
            $customers = Customer::where('is_active', true)
                ->where(function ($query) use ($search) {
                    $query->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('phone_number', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%");
                })
                ->limit(10)
                ->get(['id', 'name', 'email', 'phone_number', 'customer_group_id']);

            return response()->json([
                'success' => true,
                'customers' => $customers,
            ]);
        } catch (\Exception $e) {
            Log::error('[DigitalItems] searchCustomers error', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to search customers',
                'customers' => [],
            ], 500);
        }
    }

    /**
     * Get customer groups (for mobile app customer creation)
     */
    public function getCustomerGroups(Request $request)
    {
        Log::info('[DigitalItems] getCustomerGroups');

        try {
            $groups = CustomerGroup::where('is_active', true)
                ->get(['id', 'name']);

            return response()->json([
                'success' => true,
                'customerGroups' => $groups,
            ]);
        } catch (\Exception $e) {
            Log::error('[DigitalItems] getCustomerGroups error', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to load customer groups',
                'customerGroups' => [],
            ], 500);
        }
    }

    /**
     * Create a new customer (for mobile app)
     */
    public function createCustomer(Request $request)
    {
        Log::info('[DigitalItems] createCustomer', $request->all());

        try {
            // Validate request
            $request->validate([
                'customer_name' => 'required|string|max:255',
                'phone_number' => 'required|string|max:255',
                'customer_group_id' => 'required|integer|exists:customer_groups,id',
                'email' => 'nullable|email|max:255',
                'address' => 'nullable|string|max:500',
                'city' => 'nullable|string|max:255',
            ]);

            // Check if phone number already exists
            $existingCustomer = Customer::where('phone_number', $request->phone_number)
                ->where('is_active', true)
                ->first();

            if ($existingCustomer) {
                return response()->json([
                    'success' => false,
                    'message' => 'A customer with this phone number already exists',
                ], 422);
            }

            // Create customer
            $customer = Customer::create([
                'name' => $request->customer_name,
                'phone_number' => $request->phone_number,
                'customer_group_id' => $request->customer_group_id,
                'email' => $request->email,
                'address' => $request->address,
                'city' => $request->city,
                'is_active' => true,
            ]);

            Log::info('[DigitalItems] Customer created', ['id' => $customer->id, 'name' => $customer->name]);

            return response()->json([
                'success' => true,
                'id' => $customer->id,
                'customer_id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'phone_number' => $customer->phone_number,
                'customer_group_id' => $customer->customer_group_id,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('[DigitalItems] createCustomer error', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to create customer: ' . $e->getMessage(),
            ], 500);
        }
    }
}

