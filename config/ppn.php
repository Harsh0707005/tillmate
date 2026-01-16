<?php

return [
    'environment' => env('ENVIRONMENT', 'development'),

    'development' => [
        'username' => env('DEV_PPN_API_USERNAME', ''),
        'password' => env('DEV_PPN_API_PASSWORD', ''),
        'base_url' => env('PPN_API_BASE_URL', default: 'https://sandbox.valuetopup.com/api/v2'),
        'endpoints' => [
            'skus' => env('PPN_ENDPOINT_SKUS', '/catalog/skus'),
            'giftcard_skus' => env('PPN_ENDPOINT_GIFTCARD_SKUS', '/catalog/skus/giftcards'),
            'giftcard_order' => env('PPN_ENDPOINT_GIFTCARD_ORDER', '/transaction/giftcard/order'),
            'giftcard_fetch' => env('PPN_ENDPOINT_GIFTCARD_FETCH', '/transaction/giftcard/fetch'),
            'products' => env('PPN_ENDPOINT_PRODUCTS', '/catalog/getproducts'),
            'countries' => env('PPN_ENDPOINT_COUNTRIES', '/catalog/countries'),
            'topup' => env('PPN_ENDPOINT_TOPUP', '/transaction/topup'),
            'sim_activate' => env('PPN_ENDPOINT_SIM_ACTIVATE', '/transaction/sim/activate'),
            'sim_portin' => env('PPN_ENDPOINT_SIM_PORTIN', '/transaction/sim/portin'),
        ],
    ],

    'production' => [
        'username' => env('PROD_PPN_API_USERNAME', ''),
        'password' => env('PROD_PPN_API_PASSWORD', ''),
        'base_url' => env('PPN_API_BASE_URL', 'https://www.valuetopup.com/api/v2'),
        'endpoints' => [
            'skus' => env('PPN_ENDPOINT_SKUS', '/catalog/skus'),
            'giftcard_skus' => env('PPN_ENDPOINT_GIFTCARD_SKUS', '/catalog/skus/giftcards'),
            'giftcard_order' => env('PPN_ENDPOINT_GIFTCARD_ORDER', '/transaction/giftcard/order'),
            'giftcard_fetch' => env('PPN_ENDPOINT_GIFTCARD_FETCH', '/transaction/giftcard/fetch'),
            'products' => env('PPN_ENDPOINT_PRODUCTS', '/catalog/getproducts'),
            'countries' => env('PPN_ENDPOINT_COUNTRIES', '/catalog/countries'),
            'topup' => env('PPN_ENDPOINT_TOPUP', '/transaction/topup'),
            'sim_activate' => env('PPN_ENDPOINT_SIM_ACTIVATE', '/transaction/sim/activate'),
            'sim_portin' => env('PPN_ENDPOINT_SIM_PORTIN', '/transaction/sim/portin'),
        ],
    ],

    // Legacy override if needed (will be used only if env-specific base_url missing)
    'base_url' => env('PPN_API_BASE_URL', ''),
];


