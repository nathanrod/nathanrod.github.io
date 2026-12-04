<?php

namespace WHMCS\Module\Addon\Leaseweb\Vps\Admin;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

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
            logModuleCall('leasewebvps', 'Home addon', $vars, $e->getMessage());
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
            logModuleCall('leasewebvps', 'Import addon', $vars, $e->getMessage());
        }
    }


    public function serverinfo($vars)
    {
        try {
            $modulelink = $vars['modulelink'];
            $lang = $vars['_lang'];
            $apiKey = Capsule::table('tbladdonmodules')->where('module','leasewebvps')->where('setting', "lwkey_" .  $_GET['region'] )->first();
            $apiKey = htmlspecialchars_decode( trim( $apiKey->value ) );
            $client = new \LeaseWeb\VpsClient($apiKey);
            $response = $client->servers()->getDetails($_GET['serverId']);
            $serverInfo = $response["body"];
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../../templates/serverdetails.php';
            echo $html;
        } catch (\Exception $e) {
            $html .= "<div class='errorbox' width='50px'><strong>Error: </strong>{$e->getMessage()}</div>";
            echo $html;
            //require dirname(__FILE__).'/../../templates/error.php';
            logModuleCall('leasewebvps', 'Server info addon', $vars, $e->getMessage());
        }
    }

    public function importservers($vars)
    {
        try{
            $serverGroupName = 'Leaseweb VPS import';
            $serverGroup = Capsule::table('tblservergroups')->where('name', $serverGroupName)->first();
            if( !$serverGroup ){
                $serverGroupId = Capsule::table('tblservergroups')->insertGetId(['name' => $serverGroupName, 'filltype' => 2]);
            }else{
                $serverGroupId = $serverGroup->id;
            }
            $apiKey = Capsule::table('tbladdonmodules')->where('module','leasewebvps')->where('setting', "lwkey_" .  $_GET['region'] )->first();
            $apiKey = htmlspecialchars_decode( trim( $apiKey->value ) );
            $client = new \LeaseWeb\VpsClient($apiKey);
            $response = $client->servers()->list(0,50);
            $servers = $response["body"];
            $totalPages = count($servers["vps"]);
            for( $offset=0;$offset <= $totalPages;$offset += 50){
                $response = $client->servers()->list($offset,50);
                $servers = $response["body"];
                foreach( $servers["vps"] as $server ){
                    $whmcsServer = Capsule::table('tblservers')->where('accesshash', $server["id"])->first();
                    $mainIp = false;
                    $ipList = '';
                    if( !$whmcsServer ){
                        foreach($server["ips"] as $ip){
                            if( $ip["mainIp"] ){
                                 $mainIp = $ip["ip"];
                             }
    
                            if( $ipList ){
                                $ipList .= PHP_EOL . $ip["ip"];
                            }else{
                                $ipList .= $ip["ip"];
                            }
                        }
                        // Fix server with no ip address set
                        if( !$mainIp ){
                            $mainIp = 'Not found';
                        }
                        if( !$ipList ){
                            $ipList = 'Not set';
                        }
                        $name =  $server["contract"]["id"];
                        if( !$name ){
                            $name = $mainIp?$mainIp:'none';
                        }
                        $params = [
                            'name' =>  $name,
                            'ipaddress' => $mainIp,
                            'assignedips' => $ipList, 
                            'accesshash' => $server["id"],
                            'active' => 1 ,
                            'maxaccounts' => 1,
                            'type' => 'leasewebvps'
                        ];
                        $whmcsServerId = Capsule::table('tblservers')->insertGetId( $params );
                        Capsule::table('tblservergroupsrel')->insert( [ 'groupid' => $serverGroupId, 'serverid' => $whmcsServerId ] );
                    }
                }
            }
            echo json_encode( ['result' => 'success', 'message' => 'import successfully'] );
            die();
        }catch ( \Exception $e){
            logModuleCall('wmleasewebvps', 'Home addon', $vars, $e->getMessage());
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
            $apiKey = Capsule::table('tbladdonmodules')->where('module','leasewebvps')->where('setting', "lwkey_" .  $_GET['region'] )->first();
            $apiKey = htmlspecialchars_decode( trim( $apiKey->value ) );
            $client = new \LeaseWeb\VpsClient($apiKey);
            if (isset($_GET['page'])){
                $page = $_GET['page'];
            }else{
                $page = 1;
            }
            $rowsPerPage = 20;
            $offset = ($page - 1) *  $rowsPerPage;
            $response = $client->servers()->list($offset,$rowsPerPage);
            $servers = $response["body"];
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../../templates/servers.php';
            echo $html;

        } catch (\Exception $e) {
            $html .= "<div class='errorbox' width='50px'><strong>Error: </strong>{$e->getMessage()}</div>";
            echo $html;
            logModuleCall('leasewebvps', 'Manage servers', $vars, $e->getMessage());
        }

    }


}
