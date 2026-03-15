<?php

namespace App\Services;

use GuzzleHttp\Client;

class PpnApiClient
{
    private Client $http;
    private string $username;
    private string $password;
    private string $baseUrl;

    public function __construct()
    {
        $env = config('ppn.environment', 'development');
        $creds = config("ppn.$env");
        $this->username = (string) ($creds['username'] ?? '');
        $this->password = (string) ($creds['password'] ?? '');
        $envBase = (string) ($creds['base_url'] ?? '');
        $fallbackBase = (string) config('ppn.base_url', '');
        $this->baseUrl = rtrim($envBase ?: $fallbackBase, '/');
        $this->http = new Client(['timeout' => 20]);
    }

    // removed duplicate legacy topup method

    public function giftcard(array $payload): array
    {
        $env = config('ppn.environment', 'development');
        $path = (string) (config("ppn.$env.endpoints.giftcard_order") ?? '/transaction/giftcard/order');
        return $this->postJson($path, $payload);
    }

    /**
     * Fetch gift card details by transaction ID.
     *
     * Mirrors the Node.js implementation which calls:
     *   /api/v2/transaction/giftcard/fetch/{transactionId}
     *
     * This is used to retrieve the actual gift card code/PIN details
     * after a successful order.
     */
    public function giftcardFetch(string|int $transactionId): array
    {
        $env = config('ppn.environment', 'development');
        $basePath = (string) (config("ppn.$env.endpoints.giftcard_fetch") ?? '/transaction/giftcard/fetch');
        $path = rtrim($basePath, '/') . '/' . urlencode((string) $transactionId);
        $url = $this->baseUrl . $path;

        $resp = $this->http->get($url, [
            'auth' => [$this->username, $this->password],
            'headers' => [
                'Accept' => 'application/json',
            ],
        ]);

        $status = $resp->getStatusCode();
        $data = json_decode((string) $resp->getBody(), true) ?: [];

        return [
            'status' => $status,
            'data' => $data,
        ];
    }

    public function listSkus(): array
    {
        $env = config('ppn.environment', 'development');
        $path = (string) (config("ppn.$env.endpoints.skus") ?? '/catalog/skus');
        $url = $this->baseUrl . $path;
        $resp = $this->http->get($url, [
            'auth' => [$this->username, $this->password],
            'headers' => [ 'Accept' => 'application/json' ],
        ]);
        $status = $resp->getStatusCode();
        $data = json_decode((string) $resp->getBody(), true) ?: [];
        return [ 'status' => $status, 'data' => $data ];
    }

    public function listSkusByProduct(int $productId): array
    {
        $env = config('ppn.environment', 'development');
        $path = (string) (config("ppn.$env.endpoints.skus") ?? '/catalog/skus');
        $url = $this->baseUrl . $path . '?productId=' . urlencode((string) $productId);
        $resp = $this->http->get($url, [
            'auth' => [$this->username, $this->password],
            'headers' => [ 'Accept' => 'application/json' ],
        ]);
        $status = $resp->getStatusCode();
        $data = json_decode((string) $resp->getBody(), true) ?: [];
        return [ 'status' => $status, 'data' => $data ];
    }

    public function listGiftcardSkus(): array
    {
        $env = config('ppn.environment', 'development');
        $path = (string) (config("ppn.$env.endpoints.giftcard_skus") ?? '/catalog/skus/giftcards');
        $url = $this->baseUrl . $path;
        $resp = $this->http->get($url, [
            'auth' => [$this->username, $this->password],
            'headers' => [ 'Accept' => 'application/json' ],
        ]);
        $status = $resp->getStatusCode();
        $data = json_decode((string) $resp->getBody(), true) ?: [];
        return [ 'status' => $status, 'data' => $data ];
    }

    /**
     * List all countries supported for digital products (gift cards / topups).
     *
     * Mirrors the Node.js marketplace which calls:
     *   GET /api/v2/catalog/countries
     */
    public function listCountries(): array
    {
        $env = config('ppn.environment', 'development');
        $path = (string) (config("ppn.$env.endpoints.countries") ?? '/catalog/countries');
        $url = $this->baseUrl . $path;
        $resp = $this->http->get($url, [
            'auth' => [$this->username, $this->password],
            'headers' => [ 'Accept' => 'application/json' ],
        ]);
        $status = $resp->getStatusCode();
        $data = json_decode((string) $resp->getBody(), true) ?: [];
        return [ 'status' => $status, 'data' => $data ];
    }

    private function postJson(string $path, array $payload): array
    {
        $url = $this->baseUrl ? ($this->baseUrl . $path) : $path;
        $resp = $this->http->post($url, [
            'auth' => [$this->username, $this->password],
            'headers' => [ 'Accept' => 'application/json', 'Content-Type' => 'application/json' ],
            'json' => $payload,
        ]);
        $status = $resp->getStatusCode();
        $data = json_decode((string) $resp->getBody(), true) ?: [];
        return [ 'status' => $status, 'data' => $data ];
    }

    public function listProducts(array $query = []): array
    {
        $env = config('ppn.environment', 'development');
        $path = (string) (config("ppn.$env.endpoints.products") ?? '/catalog/getproducts');
        $url = $this->baseUrl . $path;
        if (!empty($query)) {
            $url .= '?' . http_build_query($query);
        }
        $resp = $this->http->get($url, [
            'auth' => [$this->username, $this->password],
            'headers' => [ 'Accept' => 'application/json' ],
        ]);
        $status = $resp->getStatusCode();
        $data = json_decode((string) $resp->getBody(), true) ?: [];
        return [ 'status' => $status, 'data' => $data ];
    }

    public function topup(array $payload): array
    {
        $env = config('ppn.environment', 'development');
        $path = (string) (config("ppn.$env.endpoints.topup") ?? '/transaction/topup');
        return $this->postJson($path, $payload);
    }

    public function simActivate(array $payload): array
    {
        $env = config('ppn.environment', 'development');
        $path = (string) (config("ppn.$env.endpoints.sim_activate") ?? '/transaction/sim/activate');
        return $this->postJson($path, $payload);
    }

    public function simPortIn(array $payload): array
    {
        $env = config('ppn.environment', 'development');
        $path = (string) (config("ppn.$env.endpoints.sim_portin") ?? '/transaction/sim/portin');
        return $this->postJson($path, $payload);
    }
}


