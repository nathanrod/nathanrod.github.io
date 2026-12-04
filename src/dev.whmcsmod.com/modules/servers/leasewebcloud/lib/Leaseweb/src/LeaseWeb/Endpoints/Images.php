<?php
namespace LeaseWebCloud\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWebCloud\HttpClient;

/**
 * Available Public Cloud OS images.
 *
 * Endpoints:
 *   GET /publicCloud/v1/images
 *   GET /publicCloud/v1/images/{imageId}
 */
class Images
{
    private HttpClient $client;

    public function __construct(HttpClient $client)
    {
        $this->client = $client;
    }

    /**
     * List all available public images.
     *
     * @param int    $limit   Max results per page
     * @param int    $offset  Pagination offset
     * @param string $flavour Optional filter: linux | windows
     */
    public function list(int $limit = 50, int $offset = 0, string $flavour = ''): array
    {
        $uri = "images?limit={$limit}&offset={$offset}";
        if ($flavour) {
            $uri .= '&flavour=' . urlencode($flavour);
        }
        $response = $this->client->request('GET', $uri);
        if ($response['status'] !== 200) {
            $msg = $response['body']['errorMessage']
                ?? $response['body']['userMessage']
                ?? ('Unexpected status ' . $response['status']);
            throw new \Exception('Leaseweb API error: ' . $msg);
        }
        return $response;
    }

    /**
     * Get details for a specific image.
     *
     * @param string $imageId  e.g. "UBUNTU_22_04_64BIT"
     */
    public function get(string $imageId): array
    {
        $response = $this->client->request('GET', "images/{$imageId}");
        if ($response['status'] !== 200) {
            $msg = $response['body']['errorMessage']
                ?? $response['body']['userMessage']
                ?? ('Unexpected status ' . $response['status']);
            throw new \Exception('Leaseweb API error: ' . $msg);
        }
        return $response;
    }
}
