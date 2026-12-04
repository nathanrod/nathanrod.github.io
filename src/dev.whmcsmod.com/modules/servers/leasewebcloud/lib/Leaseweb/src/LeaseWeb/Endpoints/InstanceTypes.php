<?php
namespace LeaseWebCloud\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWebCloud\HttpClient;

/**
 * Available Public Cloud instance types (flavors).
 *
 * Endpoint:
 *   GET /publicCloud/v1/instanceTypes
 */
class InstanceTypes
{
    private HttpClient $client;

    public function __construct(HttpClient $client)
    {
        $this->client = $client;
    }

    /**
     * List all available instance types for a given region.
     *
     * @param string $region  Optional region filter, e.g. "eu-west-3"
     * @param int    $limit   Max results per page
     * @param int    $offset  Pagination offset
     *
     * @return array  Response with 'body.instanceTypes' array.
     */
    public function list(string $region = '', int $limit = 100, int $offset = 0): array
    {
        $uri = "instanceTypes?limit={$limit}&offset={$offset}";
        if ($region) {
            $uri .= '&region=' . urlencode($region);
        }
        $response = $this->client->request('GET', $uri);
        if ($response['status'] !== 200) {
            $msg = $response['body']['errorMessage']
                ?? $response['body']['userMessage']
                ?? ('Unexpected status ' . $response['status']);
            throw new \Exception('Leaseweb API error: ' . $msg);
        }
        return $response;
    }
}
