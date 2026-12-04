<?php
namespace LeaseWebCloud\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWebCloud\HttpClient;

/**
 * Instance snapshot management.
 *
 * Important: Only one snapshot is allowed per instance.
 * The instance must be RUNNING when creating a snapshot.
 *
 * Endpoints:
 *   GET    /publicCloud/v1/instances/{instanceId}/snapshots
 *   POST   /publicCloud/v1/instances/{instanceId}/snapshots
 *   GET    /publicCloud/v1/instances/{instanceId}/snapshots/{snapshotId}
 *   PUT    /publicCloud/v1/instances/{instanceId}/snapshots/{snapshotId}  (restore)
 *   DELETE /publicCloud/v1/instances/{instanceId}/snapshots/{snapshotId}
 */
class Snapshots
{
    private HttpClient $client;

    public function __construct(HttpClient $client)
    {
        $this->client = $client;
    }

    /**
     * List all snapshots for an instance.
     *
     * @param string $instanceId UUID
     * @param int    $limit      Max results per page
     * @param int    $offset     Pagination offset
     */
    public function listSnapshots(string $instanceId, int $limit = 20, int $offset = 0): array
    {
        $uri = "instances/{$instanceId}/snapshots?limit={$limit}&offset={$offset}";
        $response = $this->client->request('GET', $uri);
        $this->assertSuccess($response, [200]);
        return $response;
    }

    /**
     * Create a snapshot of a running instance.
     *
     * @param string $instanceId UUID
     * @param string $name       Display name for the snapshot
     */
    public function createSnapshot(string $instanceId, string $name = ''): array
    {
        $body = $name ? ['name' => $name] : [];
        $response = $this->client->request('POST', "instances/{$instanceId}/snapshots", $body);
        $this->assertSuccess($response, [202]);
        return $response;
    }

    /**
     * Get details of a specific snapshot.
     *
     * @param string $instanceId UUID
     * @param string $snapshotId UUID
     */
    public function getSnapshot(string $instanceId, string $snapshotId): array
    {
        $response = $this->client->request('GET', "instances/{$instanceId}/snapshots/{$snapshotId}");
        $this->assertSuccess($response, [200]);
        return $response;
    }

    /**
     * Restore an instance from a snapshot.
     * The restore is asynchronous — poll the instance state to confirm completion.
     *
     * @param string $instanceId UUID
     * @param string $snapshotId UUID
     */
    public function restoreSnapshot(string $instanceId, string $snapshotId): array
    {
        $response = $this->client->request('PUT', "instances/{$instanceId}/snapshots/{$snapshotId}");
        $this->assertSuccess($response, [202]);
        return $response;
    }

    /**
     * Delete a snapshot.
     *
     * @param string $instanceId UUID
     * @param string $snapshotId UUID
     */
    public function deleteSnapshot(string $instanceId, string $snapshotId): array
    {
        $response = $this->client->request('DELETE', "instances/{$instanceId}/snapshots/{$snapshotId}");
        $this->assertSuccess($response, [202, 204]);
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
