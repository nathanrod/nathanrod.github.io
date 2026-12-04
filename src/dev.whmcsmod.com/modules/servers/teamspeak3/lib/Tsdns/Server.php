<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

namespace Tsdns;

class Server{
    private $url;
    private $apiKey;

    public function __construct( $url, $apiKey ){
        $this->url = $url;
        $this->apiKey = $apiKey;
    }
    public function getZones(){
        $command = '/list';
        return $this->sendRequest( $command );
    }
    public function addZone($zone,$target){
        $command = '/add/' . $zone . '/' . $target;
        return $this->sendRequest( $command );
    }
    public function deleteZone( $zone ){
        $command = '/del/' . $zone;
        return $this->sendRequest( $command );
    }
    public function getZone( $zone ){
        $command = '/get/' . $zone;
        return $this->sendRequest( $command );
    }
    private function sendRequest( $command ){
        $url = $this->url . $command;
        $headers = array('Accept' => 'application/json','Authorization' => $this->apiKey);
        \Requests::register_autoloader();
        $request = \Requests::get( $url, $headers, $options);
        return $request;
    }
}
