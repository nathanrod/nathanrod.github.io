<?php

namespace WHMCS\Module\Addon\Onlinenet\Admin;

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"



use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Sample Admin Area Controller
 */
class Controller {

    /**
     * Index action.
     *
     * @param array $vars Module configuration parameters
     *
     * @return string
     */
    public function index($vars)
    {
        try{
            $modulelink = $vars['modulelink'];
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../../templates/home.php';
            echo $html;
        } catch (\Exception $e) {
            $error = $e->getMessage();
            require dirname(__FILE__).'/../../templates/error.php';
            logModuleCall('onlinenet', 'Home addon', $vars, $e->getMessage());
        }
    }

    /**
     * Servers action.
     *
     * @param array $vars Module configuration parameters
     *
     * @return string
     */
    public function servers($vars)
    {
        try{
            $client = new \Onlinenet_Server($vars['onkey']);
            if (isset($_POST['page'])) {
                $page = $_POST['page'];
            } else {
                $page = '1';
            }

            $rowsPerPage = 10;
            $servers = array();
            $request = $client->getServerList();
            if (isset($request->error)) {
                echo $request->error;

                return;
            }

            $totalPages = ceil(count($request) / $rowsPerPage);
            --$page;
            $serverList = array_slice($request, ($page * $rowsPerPage), $rowsPerPage);
            foreach ($serverList as $v) {
                $serverLink = explode('/', $v);
                $server = $client->getServerInfo($serverLink[4]);
                $servers[] = $server;
            }
            $modulelink = $vars['modulelink'];
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../../templates/servers.php';
            echo $html;
        }catch ( \Exception $e){
            $error = $e->getMessage();
            require dirname(__FILE__).'/../../templates/error.php';
            logModuleCall('onlinenet', 'Home addon', $vars, $e->getMessage());
        }
    }

    /**
     * Abuse action.
     *
     * @param array $vars Module configuration parameters
     *
     * @return string
     */
    public function abuse($vars)
    {
        try{

            $abuses = [];
            $client = new \Onlinenet_Abuse($vars['onkey']);
            $success = false;
            if( isset($_POST['abuseId'] ) ){
                $client->reply($_POST['abuseId'], $_POST['answer'],$_POST['solution']);
                $success = true;
             }


            if (isset($_POST['page'])) {
                $page = $_POST['page'];
            } else {
                $page = '1';
            }

            $rowsPerPage = 5;
            $abuseList = array();
            $request = $client->getList();
            if (isset($request->error)) {
                echo $request->error;
                return;
            }
            $totalPages = ceil(count($request) / $rowsPerPage);
            --$page;
            $abuseList = array_slice($request, ($page * $rowsPerPage), $rowsPerPage);
            foreach ($abuseList as $v) {
                //$abuse  = $client->getInfo($v->id);
                $abuses[] = $v;
            }
            $modulelink = $vars['modulelink'];
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../../templates/abuse.php';
            echo $html;
        }catch ( \Exception $e){
            $error = $e->getMessage();
            require dirname(__FILE__).'/../../templates/error.php';
            logModuleCall('onlinenet', 'Home addon', $vars, $e->getMessage());
        }
    }


    public function abusereply($vars){
        try{
             $modulelink = $vars['modulelink'];
             require dirname(__FILE__).'/../../templates/navigator.php';
             require dirname(__FILE__).'/../../templates/abusereply.php';
             echo $html;

        }catch ( \Exception $e){
             $error = $e->getMessage();
             require dirname(__FILE__).'/../../templates/error.php';
             logModuleCall('onlinenet', 'Home addon', $vars, $e->getMessage());
         }

    }

    public function failover($vars)
     {
         try{
             $modulelink = $vars['modulelink'];
             require dirname(__FILE__).'/../../templates/navigator.php';
             $failovers = [];
             $client = new \Onlinenet_Server($vars['onkey']);
             $failoverList = [];
             if( isset($_GET['generatemac'] ) ){
                 $request = $client->generateFailoverMac($_GET['ip']);
                 if( isset( $request->error ) ){
                     throw new \Exception($request->error);
                 }
             }

             if( isset($_POST['updateip'] ) ){
                 $request = $client->updateFailoverIpDestination($_POST['source'],$_POST['newip']);
                 if( isset( $request->error ) ){
                     throw new \Exception($request->error);
                 }

             }
             $request = $client->getFailoverIps();
             if (isset($request->error)) {
                 echo $request->error;
                 return;
             }
             foreach ($request as $v) {
                 $failovers[] = $v;
             }
             require dirname(__FILE__).'/../../templates/failover.php';
             echo $html;
         }catch ( \Exception $e){
             $error = $e->getMessage();
             echo $html;
             require dirname(__FILE__).'/../../templates/error.php';
             logModuleCall('onlinenet', 'Home addon', $vars, $e->getMessage());
         }
     }



    /**
     * Import action.
     *
     * @param array $vars Module configuration parameters
     *
     * @return string
     */
    public function import($vars)
    {
        try{
            $modulelink = $vars['modulelink'];
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../../templates/import.php';
            echo $html;
        }catch ( \Exception $e){
            $error = $e->getMessage();
            require dirname(__FILE__).'/../../templates/error.php';
            logModuleCall('onlinenet', 'Home addon', $vars, $e->getMessage());
        }
    }

    /**
     * Import action.
     *
     * @param array $vars Module configuration parameters
     *
     * @return string
     */
    public function importservers($vars)
    {
        try{
            $serverGroup = Capsule::table('tblservergroups')->where('name','online.net')->first();
            if( !$serverGroup ){
                $serverGroupId = Capsule::table('tblservergroups')->insertGetId(['name' => 'online.net', 'filltype' => 2]);
            }else{
                $serverGroupId = $serverGroup->id;
            }
            $client = new \Onlinenet_Server($vars['onkey']);
            $serverList = $client->getServerList();
            foreach( $serverList as $serverLink ){
                $link = explode('/', $serverLink);
                $server = $client->getServerInfo($link[4]);
                if( !$server->offer ){
                    continue;
                }
                if( !$server->network->ip[0] ){
                    $ipAddress = '';
                }else{
                     $ipAddress = $server->network->ip[0];
                }
                if( !$server->hostname ){
                    $hostname = '';
                }else{
                    $hostname = $server->hostname;
                }

                $whmcsServer = Capsule::table('tblservers')->where('accesshash', $server->id)->first();
                if( !$whmcsServer ){
                    $params = [
                        'name' =>  $server->offer . "({$server->hostname})", 
                        'ipaddress' => $ipAddress ,
                        'assignedips' => $ipAddress,
                        'hostname' => $hostname, 
                        'accesshash' => $server->id, 
                        'active' => 1 ,
                        'maxaccounts' => 1,
                        'type' => 'onlinenet'
                    ];
                    $whmcsServerId = Capsule::table('tblservers')->insertGetId( $params );
                    Capsule::table('tblservergroupsrel')->insert( [ 'groupid' => $serverGroupId, 'serverid' => $whmcsServerId ] );
                }
                  
            }
            echo json_encode( ['result' => 'success', 'message' => 'import successfully'] );
            die();
        }catch ( \Exception $e){
            logModuleCall('onlinenet', 'Home addon', $vars, $e->getMessage());
            echo json_encode( ['result' => 'error', 'message' => $e->getMessage()] );
            die();
        }
    }

}
