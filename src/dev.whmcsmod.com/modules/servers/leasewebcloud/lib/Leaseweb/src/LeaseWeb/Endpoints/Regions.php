<?php
namespace LeaseWebCloud\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWebCloud\HttpClient;

/**
 * Available Public Cloud regions.
 *
 * Endpoint:
 *   GET /publicCloud/v1/regions
 */
class Regions
{
    private HttpClient $client;

    public function __construct(HttpClient $client)
    {
        $this->client = $client;
    }

    /**
     * List all regions where Public Cloud instances can be launched.
     *
     * @return array  Response with 'body.regions' array, each entry having
     *                'name' and 'location' fields.
     */
    public function list(): array
    {
        $response = $this->client->request('GET', 'regions');
        if ($response['status'] !== 200) {
            $msg = $response['body']['errorMessage']
                ?? $response['body']['userMessage']
                ?? ('Unexpected status ' . $response['status']);
            throw new \Exception('Leaseweb API error: ' . $msg);
        }
        return $response;
    }
}
