<?php
namespace LeaseWeb\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWeb\HttpClient;

class Reinstall {
    private HttpClient $client;

    public function __construct(HttpClient $client) {
        $this->client = $client;
    }

    public function listReinstallImages(string $vpsId) {
        $response =  $this->client->request('GET', "vps/$vpsId/reinstall/images");
        if( !isset($response["status"]) || $response["status"] != 200 ){
             if( isset($response["body"]) ){
                 throw new \Exception($response["body"]["errorMessage"]);
             }else{
                 throw new \Exception("Unknown error: " . json_encode($response));
             }
         }
         return $response;

    }

    public function reinstallVps(string $vpsId, string $os) {
        $response =  $this->client->request('PUT', "vps/$vpsId/reinstall", ["imageId" => $os]);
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
