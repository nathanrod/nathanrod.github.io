<?php
namespace LeaseWebCloud\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWebCloud\HttpClient;

/**
 * Instance OS reinstall.
 *
 * Endpoints:
 *   GET /publicCloud/v1/instances/{instanceId}/reinstall/images
 *   PUT /publicCloud/v1/instances/{instanceId}/reinstall
 */
class Reinstall
{
    private HttpClient $client;

    public function __construct(HttpClient $client)
    {
        $this->client = $client;
    }

    /** List OS images available for reinstall on this instance. */
    public function listReinstallImages(string $instanceId): array
    {
        $response = $this->client->request('GET', "instances/{$instanceId}/reinstall/images");
        $this->assertSuccess($response, [200]);
        return $response;
    }

    /**
     * Reinstall the instance with a new image.
     *
     * @param string $instanceId  UUID
     * @param string $imageId     e.g. "UBUNTU_22_04_64BIT"
     * @param array  $opts        Optional: sshKeyNames, userData, hostname
     */
    public function reinstallInstance(string $instanceId, string $imageId, array $opts = []): array
    {
        $body = array_merge(['imageId' => $imageId], $opts);
        $response = $this->client->request('PUT', "instances/{$instanceId}/reinstall", $body);
        $this->assertSuccess($response, [200, 202]);
        return $response;
    }

    /**
     * @deprecated Use reinstallInstance() instead.
     */
    public function reinstallVps(string $instanceId, string $imageId): array
    {
        return $this->reinstallInstance($instanceId, $imageId);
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
