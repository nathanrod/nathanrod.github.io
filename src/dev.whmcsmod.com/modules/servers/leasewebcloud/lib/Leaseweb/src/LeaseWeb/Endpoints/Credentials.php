<?php
namespace LeaseWebCloud\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWebCloud\HttpClient;

/**
 * Instance credential management.
 *
 * Endpoints:
 *   GET  /publicCloud/v1/instances/{instanceId}/credentials
 *   GET  /publicCloud/v1/instances/{instanceId}/credentials/{type}/{username}
 *   POST /publicCloud/v1/instances/{instanceId}/resetPassword
 */
class Credentials
{
    private HttpClient $client;

    public function __construct(HttpClient $client)
    {
        $this->client = $client;
    }

    /** List all stored credentials for an instance. */
    public function list(string $instanceId): array
    {
        $response = $this->client->request('GET', "instances/{$instanceId}/credentials");
        $this->assertSuccess($response, [200]);
        return $response;
    }

    /**
     * Retrieve a specific credential by type and username.
     *
     * @param string $type     e.g. "OPERATING_SYSTEM"
     * @param string $username The username
     */
    public function getByType(string $instanceId, string $type, string $username): array
    {
        $response = $this->client->request(
            'GET',
            "instances/{$instanceId}/credentials/{$type}/{$username}"
        );
        $this->assertSuccess($response, [200]);
        return $response;
    }

    /**
     * Reset the root/admin password for an instance.
     * The new credentials will be available in the credentials list after
     * the operation completes.
     */
    public function resetPassword(string $instanceId): array
    {
        $response = $this->client->request('POST', "instances/{$instanceId}/resetPassword");
        $this->assertSuccess($response, [200, 202]);
        return $response;
    }

    private function assertSuccess(array $response, array $allowed): void
    {
        if (!in_array($response['status'], $allowed, true)) {
            $msg = $response['body']['errorMessage']
                ?? $response['body']['userMessage']
                ?? ('Unexpected status ' . $response['status']);
            throw new \Exception('Leaseweb API error: ' . $msg);
        }
    }
}
