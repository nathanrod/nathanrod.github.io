<?php
namespace LeaseWebCloud\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWebCloud\HttpClient;

/**
 * Security group (firewall) management.
 *
 * Endpoints:
 *   GET  /publicCloud/v1/securityGroups
 *   GET  /publicCloud/v1/securityGroups/{securityGroupId}
 *   GET  /publicCloud/v1/instances/{instanceId}/securityGroups
 *   POST /publicCloud/v1/instances/{instanceId}/attachSecurityGroups
 *   POST /publicCloud/v1/instances/{instanceId}/detachSecurityGroups
 *   GET  /publicCloud/v1/securityGroups/{securityGroupId}/firewallRules
 *   POST /publicCloud/v1/securityGroups/{securityGroupId}/authorizeFirewallRules
 *   POST /publicCloud/v1/securityGroups/{securityGroupId}/revokeFirewallRules
 */
class SecurityGroups
{
    private HttpClient $client;

    public function __construct(HttpClient $client)
    {
        $this->client = $client;
    }

    /** List all security groups in the account. */
    public function list(int $limit = 20, int $offset = 0): array
    {
        $response = $this->client->request('GET', "securityGroups?limit={$limit}&offset={$offset}");
        $this->assertSuccess($response, [200]);
        return $response;
    }

    /** Get details for a security group. */
    public function get(string $securityGroupId): array
    {
        $response = $this->client->request('GET', "securityGroups/{$securityGroupId}");
        $this->assertSuccess($response, [200]);
        return $response;
    }

    /** List security groups attached to an instance. */
    public function listForInstance(string $instanceId): array
    {
        $response = $this->client->request('GET', "instances/{$instanceId}/securityGroups");
        $this->assertSuccess($response, [200]);
        return $response;
    }

    /**
     * Attach security groups to an instance.
     *
     * @param string $instanceId       UUID
     * @param array  $securityGroupIds Array of security group UUIDs
     */
    public function attach(string $instanceId, array $securityGroupIds): array
    {
        $response = $this->client->request(
            'POST',
            "instances/{$instanceId}/attachSecurityGroups",
            ['securityGroupIds' => $securityGroupIds]
        );
        $this->assertSuccess($response, [200, 202]);
        return $response;
    }

    /**
     * Detach security groups from an instance.
     *
     * @param string $instanceId       UUID
     * @param array  $securityGroupIds Array of security group UUIDs
     */
    public function detach(string $instanceId, array $securityGroupIds): array
    {
        $response = $this->client->request(
            'POST',
            "instances/{$instanceId}/detachSecurityGroups",
            ['securityGroupIds' => $securityGroupIds]
        );
        $this->assertSuccess($response, [200, 202]);
        return $response;
    }

    /** List firewall rules for a security group. */
    public function listFirewallRules(string $securityGroupId): array
    {
        $response = $this->client->request('GET', "securityGroups/{$securityGroupId}/firewallRules");
        $this->assertSuccess($response, [200]);
        return $response;
    }

    /**
     * Authorize (add) firewall rules on a security group.
     *
     * @param string $securityGroupId UUID
     * @param array  $rules           Array of rule objects
     */
    public function authorizeFirewallRules(string $securityGroupId, array $rules): array
    {
        $response = $this->client->request(
            'POST',
            "securityGroups/{$securityGroupId}/authorizeFirewallRules",
            ['rules' => $rules]
        );
        $this->assertSuccess($response, [200, 202]);
        return $response;
    }

    /**
     * Revoke (remove) firewall rules from a security group.
     *
     * @param string $securityGroupId UUID
     * @param array  $rules           Array of rule objects
     */
    public function revokeFirewallRules(string $securityGroupId, array $rules): array
    {
        $response = $this->client->request(
            'POST',
            "securityGroups/{$securityGroupId}/revokeFirewallRules",
            ['rules' => $rules]
        );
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
