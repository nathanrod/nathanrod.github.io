<?php
namespace LeaseWebCloud\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWebCloud\HttpClient;

/**
 * ISO image management.
 *
 * Endpoints:
 *   GET  /publicCloud/v1/isos
 *   POST /publicCloud/v1/instances/{instanceId}/attachIso
 *   POST /publicCloud/v1/instances/{instanceId}/detachIso
 */
class ISOs
{
    private HttpClient $client;

    public function __construct(HttpClient $client)
    {
        $this->client = $client;
    }

    /** List all available ISO images. */
    public function listIsos(): array
    {
        return $this->client->request('GET', 'isos');
    }

    /** Attach an ISO to a running instance. */
    public function attachIso(string $instanceId, string $isoId): array
    {
        return $this->client->request(
            'POST',
            "instances/{$instanceId}/attachIso",
            ['isoId' => $isoId]
        );
    }

    /** Detach the currently mounted ISO from an instance. */
    public function detachIso(string $instanceId): array
    {
        return $this->client->request('POST', "instances/{$instanceId}/detachIso");
    }
}
