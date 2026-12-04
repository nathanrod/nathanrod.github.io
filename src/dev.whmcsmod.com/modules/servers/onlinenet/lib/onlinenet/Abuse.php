<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"

class Onlinenet_Abuse extends Onlinenet_Transport{

    public function __construct( $apiKey ) {
        $this->apiKey = $apiKey;
    }

    public function getList()
    {
        $response = $this->sendCall( 'GET', '/abuse', array() );
        return json_decode( $response );
    }

    public function getInfo( $abuseId )
    {
        $response = $this->sendCall( 'GET', ' /abuse/info/' . $abuseId, array() );
        return json_decode( $response );
    }

    public function reply($abuseId, $answer, $solution){
        $params = [
            'abuse_id' => $abuseId,
            'answer' => $answer,
            'solution' => $solution
        ];
        $response = $this->sendCall( 'POST', "/abuse/reply", null, $params );
        return json_decode( $response );
    }

}
