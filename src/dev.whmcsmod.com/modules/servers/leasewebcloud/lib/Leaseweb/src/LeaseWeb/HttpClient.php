<?php
namespace LeaseWebCloud;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

/**
 * HTTP client for the Leaseweb Public Cloud API.
 *
 * Handles authentication via X-LSW-Auth header, JSON encoding of request
 * bodies, and returns a normalized [status, body] response array.
 *
 * Base URL: https://api.leaseweb.com/publicCloud/v1/
 */
class HttpClient
{
    private string $apiKey;
    private string $baseUri = 'https://api.leaseweb.com/publicCloud/v1/';

    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    /**
     * Execute an HTTP request against the Public Cloud API.
     *
     * @param string $method  HTTP verb (GET, POST, PUT, DELETE, PATCH)
     * @param string $uri     Path relative to the base URI
     * @param array  $body    Request body (will be JSON-encoded for non-GET requests)
     * @param array  $query   Extra query-string parameters to append
     *
     * @return array{status: int, body: array|null}
     * @throws \Exception on cURL transport error
     */
    public function request(string $method, string $uri, array $body = [], array $query = []): array
    {
        $url = $this->baseUri . ltrim($uri, '/');

        // Append any extra query parameters
        if (!empty($query)) {
            $url .= (strpos($url, '?') === false ? '?' : '&') . http_build_query($query);
        }

        $ch = curl_init();

        $headers = [
            'X-LSW-Auth: ' . $this->apiKey,
            'Accept: application/json',
            'Content-Type: application/json',
        ];

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        // Attach a JSON body for mutating requests
        if (strtoupper($method) !== 'GET' && !empty($body)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            throw new \Exception('Leaseweb API transport error: ' . $curlError);
        }

        return [
            'status' => $httpCode,
            'body'   => $response ? json_decode($response, true) : null,
        ];
    }
}
