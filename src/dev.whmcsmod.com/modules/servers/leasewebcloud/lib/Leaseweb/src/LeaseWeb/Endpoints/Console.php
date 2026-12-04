<?php
namespace LeaseWebCloud\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWebCloud\HttpClient;

/**
 * Instance remote console.
 *
 * Endpoint:
 *   GET /publicCloud/v1/instances/{instanceId}/console
 */
class Console
{
    private HttpClient $client;

    public function __construct(HttpClient $client)
    {
        $this->client = $client;
    }

    /**
     * Generate a time-limited console URL for the instance.
     *
     * @param string $instanceId UUID
     * @return array  Response with 'body.url' key containing the console URL
     */
    public function getConsole(string $instanceId): array
    {
        $response = $this->client->request('GET', "instances/{$instanceId}/console");
        if (!in_array($response['status'], [200, 201], true)) {
            $msg = $response['body']['errorMessage']
                ?? $response['body']['userMessage']
                ?? ('Unexpected status ' . $response['status']);
            throw new \Exception('Leaseweb API error: ' . $msg);
        }
        return $response;
    }
}
