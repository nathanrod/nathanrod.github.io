<?php

namespace Leaseweb;

if( !function_exists('Leaseweb\whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"


class RescueImages extends Request
{
    public function __construct()
    {
    }
    public function getImagesList()
    {
        $command = 'bareMetals/v2/rescueImages';

        return $this->apiCall($command);
    }
}
