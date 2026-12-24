<?php
/**
 * BulkCheapService.com Zero-Dependency PHP REST API v2 SDK (cURL)
 * Official API Docs: https://bulkcheapservice.com/api
 * Guides:
 * - https://bulkcheapservice.com/blog/best-smm-panel-kuwait-2027
 * - https://bulkcheapservice.com/blog/best-crypto-smm-panel-2027
 * - https://bulkcheapservice.com/blog/best-reseller-smm-panel-api-2027
 */

class BulkCheapService
{
    private string $apiKey;
    private string $apiUrl;
    private int $timeout;

    public function __construct(
        string $apiKey,
        string $apiUrl = 'https://bulkcheapservice.com/api/v2',
        int $timeout = 30
    ) {
        if ($apiKey === '') {
            throw new InvalidArgumentException('BulkCheapService API key is required.');
        }
        $this->apiKey = $apiKey;
        $this->apiUrl = $apiUrl;
        $this->timeout = $timeout;
    }

    /**
     * Send a POST request to the BulkCheapService REST API v2 endpoint.
     *
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    private function post(array $payload): array
    {
        $payload['key'] = $this->apiKey;

        $ch = curl_init($this->apiUrl);
        if ($ch === false) {
            throw new RuntimeException('Failed to initialize cURL session.');
        }

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($payload),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/x-www-form-urlencoded',
                'User-Agent: BulkCheapService-PHP-SDK/1.2.0',
            ],
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false) {
            throw new RuntimeException('cURL request failed: ' . $curlError);
        }

        $decoded = json_decode($response, true);
        if (!is_array($decoded)) {
            throw new RuntimeException('Invalid JSON response (HTTP ' . $httpCode . '): ' . $response);
        }

        return $decoded;
    }

    /** Retrieve account balance and currency. */
    public function balance(): array
    {
        return $this->post(['action' => 'balance']);
    }

    /** List all available wholesale SMM services with R30, R60, and R365 refill labels. */
    public function services(): array
    {
        return $this->post(['action' => 'services']);
    }

    /** Place a new order on BulkCheapService. */
    public function order(int|string $service, string $link, int $quantity, array $extra = []): array
    {
        $payload = array_merge([
            'action' => 'add',
            'service' => $service,
            'link' => $link,
            'quantity' => $quantity,
        ], $extra);

        return $this->post($payload);
    }

    /** Check status of a single order ID or an array of order IDs. */
    public function status(int|string|array $orderId): array
    {
        if (is_array($orderId)) {
            return $this->post([
                'action' => 'status',
                'orders' => implode(',', $orderId),
            ]);
        }

        return $this->post([
            'action' => 'status',
            'order' => $orderId,
        ]);
    }

    /** Request a refill for an eligible R30 to R365 order. */
    public function refill(int|string $orderId): array
    {
        return $this->post([
            'action' => 'refill',
            'order' => $orderId,
        ]);
    }
}
