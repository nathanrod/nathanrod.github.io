<?php


if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"

class Onlinenet_User extends Onlinenet_Transport
{
    public function getInfo()
    {
        $response = $this->sendCall( 'GET', '/user/info', array() );
        return json_decode( $response );
    }
}


