<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"


$client = new \Leaseweb\PayAsYouGo();
            $models = $client->getModels();
            var_dump($models);die();
