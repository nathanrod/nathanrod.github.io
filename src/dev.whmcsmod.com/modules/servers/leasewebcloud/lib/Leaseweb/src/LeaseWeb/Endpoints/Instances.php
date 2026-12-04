<?php
namespace LeaseWebCloud\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWebCloud\HttpClient;

/**
 * Public Cloud instance lifecycle operations.
 *
 * Endpoints:
 *   GET    /publicCloud/v1/instances
 *   POST   /publicCloud/v1/instances
 *   GET    /publicCloud/v1/instances/{instanceId}
 *   PUT    /publicCloud/v1/instances/{instanceId}
 *   DELETE /publicCloud/v1/instances/{instanceId}
 *   GET    /publicCloud/v1/instances/{instanceId}/instanceTypesUpdate
 *   POST   /publicCloud/v1/instances/{instanceId}/cancelTermination
 */
class Instances
{
    private HttpClient $client;

    public function __construct(HttpClient $client)
    {
        $this->client = $client;
    }

    /**
     * List instances (paginated).
     *
     * @param int    $offset Pagination offset
     * @param int    $limit  Page size (max 50)
     * @param array  $filters Optional query filters: region, state, type, imageId, etc.
     */
    public function list(int $offset = 0, int $limit = 20, array $filters = []): array
    {
        $query = array_merge($filters, ['limit' => $limit, 'offset' => $offset]);
        $response = $this->client->request('GET', 'instances', [], $query);
        $this->assertSuccess($response, [200]);
        return $response;
    }

    /**
     * Get a single instance's details.
     *
     * @param string $instanceId  UUID of the Public Cloud instance
     */
    public function getDetails(string $instanceId): array
    {
        $response = $this->client->request('GET', "instances/{$instanceId}");
        $this->assertSuccess($response, [200]);
        return $response;
    }

    /**
     * Launch a new Public Cloud instance.
     *
     * Required keys in $opts:
     *   - region            string   e.g. "eu-west-3"
     *   - type              string   e.g. "lsw.m3.large"
     *   - imageId           string   e.g. "UBUNTU_22_04_64BIT"
     *   - contractType      string   "HOURLY" | "MONTHLY"
     * Optional:
     *   - contractTerm      int      0, 1, 3, 6, 12
     *   - billingFrequency  int      1, 3, 6, 12
     *   - rootDiskSize      int      GB
     *   - rootDiskStorageType string "CENTRAL" | "LOCAL"
     *   - reference         string   Human-readable name
     *   - userData          string   cloud-init user-data
     *   - sshKeyNames       array    Registered SSH key names
     *
     * @param array $opts  Launch parameters
     * @return array        API response (instanceDetails in body)
     */
    public function launch(array $opts): array
    {
        $response = $this->client->request('POST', 'instances', $opts);
        $this->assertSuccess($response, [201, 202]);
        return $response;
    }

    /**
     * Update an instance (resize, change reference, contract type, root disk).
     *
     * @param string $instanceId UUID of the instance
     * @param array  $opts       Fields to update: type, reference, contractType, rootDiskSize, etc.
     */
    public function update(string $instanceId, array $opts): array
    {
        $response = $this->client->request('PUT', "instances/{$instanceId}", $opts);
        $this->assertSuccess($response, [200]);
        return $response;
    }

    /**
     * Terminate (delete) an instance.
     *
     * For HOURLY contracts the termination is immediate.
     * For MONTHLY contracts it is scheduled for contract end date.
     *
     * @param string $instanceId UUID
     * @param string $reasonCode Optional reason code, e.g. "CANCEL_TRIAL_PERIOD"
     */
    public function terminate(string $instanceId, string $reasonCode = ''): array
    {
        $body = $reasonCode ? ['reasonCode' => $reasonCode] : [];
        $response = $this->client->request('DELETE', "instances/{$instanceId}", $body);
        $this->assertSuccess($response, [200, 202, 204]);
        return $response;
    }

    /**
     * List eligible instance types for an in-place resize.
     *
     * @param string $instanceId UUID
     */
    public function getEligibleUpdateTypes(string $instanceId): array
    {
        $response = $this->client->request('GET', "instances/{$instanceId}/instanceTypesUpdate");
        $this->assertSuccess($response, [200]);
        return $response;
    }

    /**
     * Cancel a scheduled termination (only for MONTHLY instances).
     *
     * @param string $instanceId UUID
     */
    public function cancelTermination(string $instanceId): array
    {
        $response = $this->client->request('POST', "instances/{$instanceId}/cancelTermination");
        $this->assertSuccess($response, [200, 202]);
        return $response;
    }

    // -----------------------------------------------------------------------

    /**
     * Assert the response has one of the expected HTTP status codes.
     *
     * @throws \Exception with a human-readable message on failure
     */
    private function assertSuccess(array $response, array $allowedCodes): void
    {
        if (!in_array($response['status'], $allowedCodes, true)) {
            $msg = $response['body']['errorMessage']
                ?? $response['body']['userMessage']
                ?? ('Unexpected status ' . $response['status']);

            // Append field-level validation details when present
            $details = $response['body']['errorDetails'] ?? [];
            if (!empty($details)) {
                $parts = [];
                foreach ($details as $field => $errors) {
                    $parts[] = $field . ': ' . (is_array($errors) ? implode(', ', $errors) : $errors);
                }
                $msg .= ' (' . implode('; ', $parts) . ')';
            }

            throw new \Exception('Leaseweb API error: ' . $msg);
        }
    }
}
