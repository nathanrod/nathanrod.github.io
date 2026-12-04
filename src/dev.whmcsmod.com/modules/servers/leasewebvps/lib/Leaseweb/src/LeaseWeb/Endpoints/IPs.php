<?php
namespace LeaseWeb\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWeb\HttpClient;

class IPs {
    private HttpClient $client;

    public function __construct(HttpClient $client) {
        $this->client = $client;
    }

    public function listIps(string $vpsId) {
        $response =  $this->client->request('GET', "vps/$vpsId/ips");
        if( !isset($response["status"]) || !in_array($response["status"],["200","202"]) ){
             if( isset($response["body"]) ){
                  throw new \Exception($response["body"]["errorMessage"]);
             }else{
                  throw new \Exception("Unknown error: " . json_encode($response));
             }
         }
         return $response;
    }

    public function nullRouteIp(string $vpsId, string $ip) {
        $response = $this->client->request('POST', "vps/$vpsId/ips/$ip/null");
        if( !isset($response["status"]) || !in_array($response["status"],["200","202"]) ){
             if( isset($response["body"]) ){
                  throw new \Exception($response["body"]["errorMessage"]);
             }else{
                  throw new \Exception("Unknown error: " . json_encode($response));
             }
         }
         return $response;
    }

    public function unnullRouteIp(string $vpsId, string $ip) {
        $response =  $this->client->request('POST', "vps/$vpsId/ips/$ip/unnull");
        return $response;
    }

    public function updateReverseDNS(string $vpsId, string $ipAddress, string $hostname) {
        $response = $this->listIps($vpsId);

        $ips = $response["body"]["ips"];
        $allowed = false;
        foreach($ips as $ip){
            if( $ip["ip"] == $ipAddress ){
                $allowed = true;
            }
        }
        if( !$allowed ){
             throw new \Exception("Ip not allowed");
        }
        $response =  $this->client->request('PUT', "vps/$vpsId/ips/$ipAddress",["reverseLookup" => $hostname]);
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
