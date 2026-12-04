<?php

namespace WHMCS\Module\Addon\Leaseweb\Admin;

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"


use Illuminate\Database\Capsule\Manager as Capsule;

class Controller
{
    /**
     * Index action.
     *
     * @param array $vars Module configuration parameters
     *
     * @return string
     */
    public function index($vars)
    {
        try {
            $modulelink = $vars['modulelink'];
            $lang = $vars['_lang'];
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../../templates/home.php';
            echo $html;
        } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
            $error = $e->getMessage();
            require dirname(__FILE__).'/../../templates/error.php';
            logModuleCall('leaseweb', 'Home addon', $vars, $e->getMessage());
        }
    }

    public function import($vars)
    {
        try {
            $modulelink = $vars['modulelink'];
            $lang = $vars['_lang'];
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../../templates/import.php';
            echo $html;
        } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
            $error = $e->getMessage();
            require dirname(__FILE__).'/../../templates/error.php';
            logModuleCall('leaseweb', 'Import addon', $vars, $e->getMessage());
        }
    }


    public function serverinfo($vars)
    {
        try {
            $modulelink = $vars['modulelink'];
            $lang = $vars['_lang'];
            $apiKey = Capsule::table('tbladdonmodules')->where('module','wmleaseweb')->where('setting', "lwkey_" .  $_GET['region'] )->first();
            $apiKey = htmlspecialchars_decode( trim( $apiKey->value ) );
            $client = new \Leaseweb\BareMetal();
            $client->setAuth( $apiKey );
            $serverInfo = $client->getServer($_GET['serverId']);
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../../templates/serverdetails.php';
            echo $html;
        } catch (\Exception $e) {
            $error = $e->getMessage();
            require dirname(__FILE__).'/../../templates/error.php';
            logModuleCall('leaseweb', 'Server info addon', $vars, $e->getMessage());
        }
    }

    public function importservers($vars)
    {
        try{
            $serverGroupName = 'Leaseweb import ' . strtoupper( $_GET['region'] );
            $serverGroup = Capsule::table('tblservergroups')->where('name', $serverGroupName)->first();
            if( !$serverGroup ){
                $serverGroupId = Capsule::table('tblservergroups')->insertGetId(['name' => $serverGroupName, 'filltype' => 2]);
            }else{
                $serverGroupId = $serverGroup->id;
            }
            $apiKey = Capsule::table('tbladdonmodules')->where('module','wmleaseweb')->where('setting', "lwkey_" .  $_GET['region'] )->first();
            $apiKey = htmlspecialchars_decode( trim( $apiKey->value ) );
            $client = new \Leaseweb\BareMetal();
            $client->setAuth( $apiKey );
            $servers = $client->getServerList(0,50);
            if( isset( $servers->errorCode ) ){
                throw new \Exception( $servers->errorMessage );
            }

            $totalPages = $servers->_metadata->totalCount;
            for( $offset=0;$offset <= $totalPages;$offset += 50){
                $servers = $client->getServerList($offset,50);
                foreach( $servers->servers as $server ){
                    $whmcsServer = Capsule::table('tblservers')->where('accesshash', $server->id)->first();
                    if( !$whmcsServer ){
                        $ipList = '';
                        $ips = $client->getIps( $server->id );
                        foreach( $ips->ips as $ip ){
                            if( $ip->mainIp ){
                                $mainIp = $ip->ip;
                            }
                            if( $ipList ){
                                $ipList .= PHP_EOL . $ip->ip;
                            }else{
                                $ipList .= $ip->ip;
                            }
                        }
                        $hostname = isset( $server->contract->internalReference );
                        // Fix server with no ip address set
                        if( !$mainIp ){
                            $mainIp = 'Not found';
                        }
                        if( $hostname ){
                            $hostname = 'Not set';
                        }
                        if( !$ipList ){
                            $ipList = 'Not set';
                        }
                        $name =  $server->contract->internalReference?$server->contract->internalReference:$server->contract->reference;
                        if( !$name ){
                            $name = $mainIp?$mainIp:'none';
                        }
                        $params = [
                            'name' =>  $name,
                            'ipaddress' => $mainIp,
                            'assignedips' => $ipList, 
                            'hostname' => $hostname,
                            'accesshash' => $server->id,
                            'active' => 1 ,
                            'maxaccounts' => 1,
                            'type' => 'wmleaseweb'
                        ];
                        $whmcsServerId = Capsule::table('tblservers')->insertGetId( $params );
                        Capsule::table('tblservergroupsrel')->insert( [ 'groupid' => $serverGroupId, 'serverid' => $whmcsServerId ] );
                    }
                }
            }
            echo json_encode( ['result' => 'success', 'message' => 'import successfully'] );
            die();
        }catch ( \Exception $e){
            logModuleCall('wmleaseweb', 'Home addon', $vars, $e->getMessage());
            echo json_encode( ['result' => 'error', 'message' => $e->getMessage()] );
            die();
        }

    }

    public function servers( $vars ){
        try{
            if (!isset($_GET['page']) && $_GET['serverId']){
                $this->serverinfo( $vars );
                return;
            }
            $modulelink = $vars['modulelink'];
            $lang = $vars['_lang'];
            $apiKey = Capsule::table('tbladdonmodules')->where('module','wmleaseweb')->where('setting', "lwkey_" .  $_GET['region'] )->first();
            $apiKey = htmlspecialchars_decode( trim( $apiKey->value ) );
            $client = new \Leaseweb\BareMetal();
            $client->setAuth( $apiKey );
            if (isset($_GET['page'])){
                $page = $_GET['page'];
            }else{
                $page = 1;
            }
            $rowsPerPage = 20;
            $offset = ($page - 1) *  $rowsPerPage;
            $servers = $client->getServerList($offset,$rowsPerPage);
            if( isset( $servers->errorCode ) ){
                throw new \Exception( $servers->errorMessage );
            }
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../../templates/servers.php';
            echo $html;

        } catch (\Exception $e) {
            logModuleCall('wmleaseweb', 'Manage servers', $vars, $e->getMessage());
        }

    }


}
