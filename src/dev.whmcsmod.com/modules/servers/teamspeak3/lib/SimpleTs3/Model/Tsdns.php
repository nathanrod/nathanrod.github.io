<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

namespace SimpleTs3\Model;

class Tsdns {
    private $url;
    private $token;
    public function __construct($url,$token){
        $this->url = $url;
        $this->token = $token;
    }
    public function addZone( $zone, $target, $token ){
        $headers = array('Accept' => 'application/json','Authentication: ' . $this->token);
        $options = array();
        $command = $this->url . '/add/' . $zone . '/' . $target;
        $request = \Requests::get( $command, $headers, $options);
    }
    public function removeZone( $zone, $target ){
    }
    public function listZones(){
    }
}
