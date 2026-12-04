<?php
namespace LeaseWebCloud\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWebCloud\HttpClient;

/**
 * Instance power operations.
 *
 * Endpoints:
 *   POST /publicCloud/v1/instances/{instanceId}/start
 *   POST /publicCloud/v1/instances/{instanceId}/stop
 *   POST /publicCloud/v1/instances/{instanceId}/reboot
 */
class Power
{
    private HttpClient $client;

    public function __construct(HttpClient $client)
    {
        $this->client = $client;
    }

    /** Start (power on) a stopped instance. */
    public function start(string $instanceId): array
    {
        $response = $this->client->request('POST', "instances/{$instanceId}/start");
        $this->assertSuccess($response);
        return $response;
    }

    /** Stop (power off) a running instance. */
    public function stop(string $instanceId): array
    {
        $response = $this->client->request('POST', "instances/{$instanceId}/stop");
        $this->assertSuccess($response);
        return $response;
    }

    /** Reboot a running instance. */
    public function reboot(string $instanceId): array
    {
        $response = $this->client->request('POST', "instances/{$instanceId}/reboot");
        $this->assertSuccess($response);
        return $response;
    }

    private function assertSuccess(array $response): void
    {
        if (!in_array($response['status'], [200, 202], true)) {
            $msg = $response['body']['errorMessage']
                ?? $response['body']['userMessage']
                ?? ('Unexpected status ' . $response['status']);
            throw new \Exception('Leaseweb API error: ' . $msg);
        }
    }
}
