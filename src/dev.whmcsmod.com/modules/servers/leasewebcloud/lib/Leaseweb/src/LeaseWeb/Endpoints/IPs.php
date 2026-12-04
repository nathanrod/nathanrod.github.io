<?php
namespace LeaseWebCloud\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWebCloud\HttpClient;

/**
 * Instance IP address management.
 *
 * Endpoints:
 *   GET  /publicCloud/v1/instances/{instanceId}/ips
 *   GET  /publicCloud/v1/instances/{instanceId}/ips/{ip}
 *   PUT  /publicCloud/v1/instances/{instanceId}/ips/{ip}   (update reverse DNS)
 *   POST /publicCloud/v1/instances/{instanceId}/ips/{ip}/null
 *   POST /publicCloud/v1/instances/{instanceId}/ips/{ip}/unnull
 */
class IPs
{
    private HttpClient $client;

    public function __construct(HttpClient $client)
    {
        $this->client = $client;
    }

    /** List all IP addresses assigned to an instance. */
    public function listIps(string $instanceId): array
    {
        $response = $this->client->request('GET', "instances/{$instanceId}/ips");
        $this->assertSuccess($response, [200]);
        return $response;
    }

    /** Get details for a single IP address. */
    public function getIp(string $instanceId, string $ip): array
    {
        $response = $this->client->request('GET', "instances/{$instanceId}/ips/{$ip}");
        $this->assertSuccess($response, [200]);
        return $response;
    }

    /**
     * Update the reverse DNS (PTR record) for an IP.
     *
     * @param string $ipAddress  The IP address to update
     * @param string $hostname   New PTR hostname value
     */
    public function updateReverseDNS(string $instanceId, string $ipAddress, string $hostname): array
    {
        // Verify the IP belongs to this instance before updating
        $response = $this->listIps($instanceId);
        $allowed  = array_column($response['body']['ips'] ?? [], 'ip');
        if (!in_array($ipAddress, $allowed, true)) {
            throw new \Exception('IP address does not belong to this instance.');
        }

        $response = $this->client->request(
            'PUT',
            "instances/{$instanceId}/ips/{$ipAddress}",
            ['reverseLookup' => $hostname]
        );
        $this->assertSuccess($response, [200, 202]);
        return $response;
    }

    /** Null-route (block) an IP address. */
    public function nullRouteIp(string $instanceId, string $ip): array
    {
        $response = $this->client->request('POST', "instances/{$instanceId}/ips/{$ip}/null");
        $this->assertSuccess($response, [200, 202]);
        return $response;
    }

    /** Remove a null-route from an IP address. */
    public function unnullRouteIp(string $instanceId, string $ip): array
    {
        $response = $this->client->request('POST', "instances/{$instanceId}/ips/{$ip}/unnull");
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
