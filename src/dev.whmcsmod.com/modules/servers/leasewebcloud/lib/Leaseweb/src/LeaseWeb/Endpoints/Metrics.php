<?php
namespace LeaseWebCloud\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWebCloud\HttpClient;

/**
 * Instance metrics.
 *
 * Endpoints:
 *   GET /publicCloud/v1/instances/{instanceId}/metrics/datatraffic
 *   GET /publicCloud/v1/instances/{instanceId}/metrics/cpu
 */
class Metrics
{
    private HttpClient $client;

    public function __construct(HttpClient $client)
    {
        $this->client = $client;
    }

    /**
     * Retrieve data-traffic metrics (bandwidth in/out) for a date range.
     *
     * @param string $instanceId   UUID
     * @param string $from         Start date (YYYY-MM-DD)
     * @param string $to           End date (YYYY-MM-DD)
     * @param string $granularity  DAY | HOUR
     * @param string $aggregation  SUM | AVG
     */
    public function getDataTrafficMetrics(
        string $instanceId,
        string $from,
        string $to,
        string $granularity = 'DAY',
        string $aggregation = 'SUM'
    ): array {
        $uri = "instances/{$instanceId}/metrics/datatraffic"
             . "?from={$from}&to={$to}&aggregation={$aggregation}&granularity={$granularity}";
        $response = $this->client->request('GET', $uri);
        $this->assertSuccess($response, [200]);
        return $response;
    }

    /**
     * Retrieve CPU utilisation metrics for a date range.
     *
     * @param string $instanceId   UUID
     * @param string $from         Start date (YYYY-MM-DD)
     * @param string $to           End date (YYYY-MM-DD)
     * @param string $granularity  DAY | HOUR
     * @param string $aggregation  AVG | MAX
     */
    public function getCpuMetrics(
        string $instanceId,
        string $from,
        string $to,
        string $granularity = 'DAY',
        string $aggregation = 'AVG'
    ): array {
        $uri = "instances/{$instanceId}/metrics/cpu"
             . "?from={$from}&to={$to}&aggregation={$aggregation}&granularity={$granularity}";
        $response = $this->client->request('GET', $uri);
        $this->assertSuccess($response, [200]);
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
