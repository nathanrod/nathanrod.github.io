<?php
namespace LeaseWeb;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

class HttpClient {
    private string $apiKey;
    private string $baseUri = 'https://api.leaseweb.com/publicCloud/v1/';

    public function __construct(string $apiKey) {
        $this->apiKey = $apiKey;
    }

    public function request(string $method, string $uri, array $options = []) {
        $url = $this->baseUri . ltrim($uri, '/');
        $ch = curl_init();

        $headers = [
            'X-LSW-Auth: ' . $this->apiKey,
            'Accept: application/json',
            'Content-Type: application/json'
        ];


        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        if (!empty($options)) {
            $jsonData = json_encode($options);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            throw new \Exception('Request Error: ' . curl_error($ch));
        }

        curl_close($ch);

        return [
            'status' => $httpCode,
            'body' => json_decode($response, true)
        ];
    }
}
