<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"

class Onlinenet_Dedibox extends Onlinenet_Transport
{
    protected $apiKey;
    const URL = "https://api.online.net/api/v1";

    public function __construct( $apiKey ) {
        $this->apiKey = $apiKey;
    }

    public function getPlans()
    {
        $response = $this->sendCall( 'GET', '/dedibox/plans', array() );
        return json_decode( $response );
    }

    public function isAvailable($planId){
        $response = $this->sendCall( 'GET', '/dedibox/availability/' . $planId, array() );
        return json_decode( $response );
    }

    public function order($planId,$datacenter,$support='basic'){
        $params = [
            'product' => $planId,
            'datacenter' => $datacenter,
            'support' => $support
        ];
        $response = $this->sendCall( 'POST', '/dedibox/' . $planId, $params );
        return json_decode( $response );

    }
}


