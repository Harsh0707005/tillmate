<?php

return [
    'environment' => env('ENVIRONMENT', 'development'),

    'development' => [
        'username' => env('DEV_PPN_API_USERNAME', ''),
        'password' => env('DEV_PPN_API_PASSWORD', ''),
        'base_url' => env('PPN_API_BASE_URL', 'https://sandbox.valuetopup.com/api/v2'),
        'endpoints' => [
            'skus' => env('PPN_ENDPOINT_SKUS', '/catalog/skus'),
            'giftcard_skus' => env('PPN_ENDPOINT_GIFTCARD_SKUS', '/catalog/skus/giftcards'),
            'giftcard_order' => env('PPN_ENDPOINT_GIFTCARD_ORDER', '/transaction/giftcard/order'),
            'products' => env('PPN_ENDPOINT_PRODUCTS', '/catalog/getproducts'),
            'topup' => env('PPN_ENDPOINT_TOPUP', '/transaction/topup'),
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
            'products' => env('PPN_ENDPOINT_PRODUCTS', '/catalog/getproducts'),
            'topup' => env('PPN_ENDPOINT_TOPUP', '/transaction/topup'),
        ],
    ],

    // Legacy override if needed (will be used only if env-specific base_url missing)
    'base_url' => env('PPN_API_BASE_URL', ''),
];


