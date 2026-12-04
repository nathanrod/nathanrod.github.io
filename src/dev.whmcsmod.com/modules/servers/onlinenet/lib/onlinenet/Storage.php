<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"

class Onlinenet_Storage extends Onlinenet_Transport
{
    public function getBackupList()
    {
        $response = $this->sendCall( 'GET', '/storage/rpn/rsync', array() );
        return json_decode( $response );
    }
    
    public function getSanList()
    {
        $response = $this->sendCall( 'GET', '/storage/rpn/san', array() );
        return json_decode( $response );
    }


}


