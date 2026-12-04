<?php
namespace LeaseWeb\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWeb\HttpClient;

class Monitoring {
    private HttpClient $client;

    public function __construct(HttpClient $client) {
        $this->client = $client;
    }

    public function getMonitoringStatus(string $vpsId) {
        return $this->client->request('GET', "vps/vps/$vpsId/monitoring/status");
    }

    public function getMonitoring(string $vpsId) {
        return $this->client->request('GET', "vps/vps/$vpsId/monitoring");
    }

}
