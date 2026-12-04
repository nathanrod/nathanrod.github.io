<?php
namespace LeaseWebCloud\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWebCloud\HttpClient;

/**
 * Instance monitoring.
 *
 * Endpoints:
 *   GET  /publicCloud/v1/instance/{instanceId}/monitoring/status
 *   POST /publicCloud/v1/instance/{instanceId}/monitoring/enable
 */
class Monitoring
{
    private HttpClient $client;

    public function __construct(HttpClient $client)
    {
        $this->client = $client;
    }

    /** Get the monitoring status for an instance. */
    public function getMonitoringStatus(string $instanceId): array
    {
        return $this->client->request('GET', "instance/{$instanceId}/monitoring/status");
    }

    /** Enable monitoring for an instance. */
    public function enableMonitoring(string $instanceId): array
    {
        return $this->client->request('POST', "instance/{$instanceId}/monitoring/enable");
    }
}
