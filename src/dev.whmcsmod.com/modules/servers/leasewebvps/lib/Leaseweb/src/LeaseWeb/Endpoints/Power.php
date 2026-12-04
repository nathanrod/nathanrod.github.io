<?php
namespace LeaseWeb\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWeb\HttpClient;

class Power {
    private HttpClient $client;

    public function __construct(HttpClient $client) {
        $this->client = $client;
    }

    public function start(string $vpsId) {
        $response =  $this->client->request('POST', "vps/{$vpsId}/start");
        if( !isset($response["status"]) || !in_array($response["status"],["200","202"]) ){
            if( isset($response["body"]) ){
                throw new \Exception($response["body"]["errorMessage"]);
            }else{
                throw new \Exception("Unknown error: " . json_encode($response));
            }
        }
        return $response;

    }

    public function stop(string $vpsId) {
        $response =  $this->client->request('POST', "vps/{$vpsId}/stop");
        if( !isset($response["status"]) || !in_array($response["status"],["200","202"]) ){
            if( isset($response["body"]) ){
                throw new \Exception($response["body"]["errorMessage"]);
            }else{
                throw new \Exception("Unknown error: " . json_encode($response));
            }
        }
        return $response;

    }

    public function reboot(string $vpsId) {
        $response =  $this->client->request('POST', "vps/{$vpsId}/reboot");
        if( !isset($response["status"]) || !in_array($response["status"],["200","202"]) ){
            if( isset($response["body"]) ){
                throw new \Exception($response["body"]["errorMessage"]);
            }else{
                throw new \Exception("Unknown error: " . json_encode($response));
            }
        }
        return $response;

    }
}
