<?php

namespace Leaseweb;

if( !function_exists('Leaseweb\whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"


class Leaseweb extends Requests{
    public function __construct($token, $secret, $dataSource){
        $this->token = $token;
        $this->secret = $secret;
        $this->dataSource = $dataSource;
    }

    public function getBareMetal(){}
    public function getOperatingSystems(){}
    public function getRescueImages(){}
    public function getIps(){}
}
