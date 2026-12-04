<?php
namespace Leaseweb;

if( !function_exists('Leaseweb\whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"


class OperatingSystems extends Request
{
    public function __construct()
    {
    }
    public function getImagesList()
    {
        $command = 'bareMetals/v2/operatingSystems';

        return $this->apiCall($command);
    }
    public function getOs($oid)
    {
        $command = 'bareMetals/v2/operatingSystems/'.$oid;

        return $this->apiCall($command);
    }
    public function getControlPanels($oid)
    {
        $command = "bareMetals/v2/operatingSystems//{$oid}/controlPanels";

        return $this->apiCall($command);
    }
    public function getPartitionSchema($sid, $oid)
    {
        $command = "operatingSystems/{$oid}/partitionSchema?serverPackId={$sid}";

        return $this->apiCall($command);
    }
}
