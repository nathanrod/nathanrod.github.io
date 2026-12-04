<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"

class Onlinenet_Network extends Onlinenet_Transport
{
    public function getDdos()
    {
        $response = $this->sendCall( 'GET', '/network/ddos', array() );
        return json_decode( $response );
    }

    public function getDdosInfo( $alertId )
    {
        $response = $this->sendCall( 'GET', '/network/ddos/info/' . $alertId, array() );
        return json_decode( $response );
    }


}
