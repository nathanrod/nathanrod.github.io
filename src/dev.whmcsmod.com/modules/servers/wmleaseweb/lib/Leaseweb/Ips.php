<?php
namespace Leaseweb;

if( !function_exists('Leaseweb\whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"


class Ips extends Request
{
    public function getIps($baremetalId)
    {
        $command = "bareMetals/v2/servers/{$baremetalId}/ips";
        return $this->apiCall($command);
    }
    public function getIp($ip)
    {
        $command = 'ips/'.$ip;

        return $this->apiCall($command);
    }
    public function setIp($ip, $rdns, $nullRouted = 0)
    {
        $command = 'ips/'.$ip;
        $params = array(
                'reverseLookup' => $rdns,
                'nullRouted' => $nullRouted,
            );

        return $this->apiCall($command, $params, 'application/json', 'put');
    }
}
