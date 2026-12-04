<?php

namespace WHMCS\Module\Addon\Oneprovider\Admin;

use Illuminate\Database\Capsule\Manager as Capsule;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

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
            $row = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', 'license')->get();
            $results = $this->validateLicense($row[0]->value);
            if ($results != 1) {
                return $results;
            }
            $modulelink = $vars['modulelink'];
            $lang = $vars['_lang'];
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../../templates/home.php';
            echo $html;
        } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
            $errorMessage = $e->getMessage();
            require dirname(__FILE__).'/../../templates/error.php';
            logModuleCall('oneprovider', 'Home addon', $vars, $e->getMessage());
        }
    }

    /**
     * import action.
     *
     * @param array $vars Module configuration parameters
     *
     * @return string
     */
    public function import($vars)
    {
        try {
            $modulelink = $vars['modulelink'];
            $lang = $vars['_lang'];
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../../templates/import.php';
            echo $html;
        } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
            $errorMessage = $e->getMessage();
            require dirname(__FILE__).'/../../templates/error.php';
            logModuleCall('oneprovider', 'Import addon', $vars, $e->getMessage());
        }
    }
    
    public function ajaxImport($vars)
    {
        try {
            $serverGroupName = 'Oneprovider import ';
            $serverGroup = Capsule::table('tblservergroups')->where('name', $serverGroupName)->first();
            if (!$serverGroup) {
                $serverGroupId = Capsule::table('tblservergroups')->insertGetId(['name' => $serverGroupName, 'filltype' => 2]);
            } else {
                $serverGroupId = $serverGroup->id;
            }
            $apiKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "apiKey")->first();
            $apiKey = htmlspecialchars_decode(trim($apiKey->value));
            $clientKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "clientKey")->first();
            $clientKey = htmlspecialchars_decode(trim($clientKey->value));
            $client = new \Oneprovider\Server($apiKey, $clientKey);
            $servers = $client->getServerList();
            if ($servers->result != 'success') {
                throw new \Exception(serialize($servers->response));
            }

            foreach ($servers->response->servers as $server) {
                $whmcsServer = Capsule::table('tblservers')->where('accesshash', $server->server_id)->first();
                if (!$whmcsServer) {
                    $ipList = $server->ip_addr;
                    $mainIp = $server->ip_addr;
                    $ips = explode(',', $server->ips);
                    foreach ($ips as $ip) {
                        if ($ipList) {
                            $ipList .= PHP_EOL . $ip;
                        } else {
                            $ipList .= $ip;
                        }
                    };
                    $isActive = ($server->status == 'Active')?1:0;
                    $params = [
                             'name' =>  $server->server_id . ' ' . $server->location,
                             'ipaddress' => $mainIp,
                             'assignedips' => trim($ipList),
                             'hostname' => $server->hostname,
                             'accesshash' => $server->server_id,
                             'active' => $isActive ,
                             'maxaccounts' => 1,
                             'type' => 'oneprovider'
                         ];
                    $whmcsServerId = Capsule::table('tblservers')->insertGetId($params);
                    Capsule::table('tblservergroupsrel')->insert([ 'groupid' => $serverGroupId, 'serverid' => $whmcsServerId ]);
                }
            }
            echo json_encode(['result' => 'success', 'message' => 'import successfully']);
            die();
        } catch (\Exception $e) {
            logModuleCall('wmleaseweb', 'Home addon', $vars, $e->getMessage());
            echo json_encode(['result' => 'error', 'message' => $e->getMessage()]);
            die();
        }
    }
     
    public function servers($vars)
    {
        try {
            $modulelink = $vars['modulelink'];
            $lang = $vars['_lang'];
            $apiKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "apiKey")->first();
            $apiKey = htmlspecialchars_decode(trim($apiKey->value));
            $clientKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "clientKey")->first();
            $clientKey = htmlspecialchars_decode(trim($clientKey->value));
            $client = new \Oneprovider\Server($apiKey, $clientKey);
            $servers = $client->getServerList();
            if (!isset($servers->result) || $servers->result != 'success') {
                throw new \Exception("Oneprovider API error: " . $servers->error->message);
            }
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../../templates/servers.php';
            echo $html;
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            require dirname(__FILE__).'/../../templates/error.php';
            logModuleCall('oneprovider', 'Manage servers', $vars, $e->getMessage());
        }
    }
     
    public function serverinfo($vars)
    {
        try {
            $modulelink = $vars['modulelink'];
            $lang = $vars['_lang'];
            $apiKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "apiKey")->first();
            $apiKey = htmlspecialchars_decode(trim($apiKey->value));
            $clientKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "clientKey")->first();
            $clientKey = htmlspecialchars_decode(trim($clientKey->value));
            $client = new \Oneprovider\Server($apiKey, $clientKey);
            $serverInfo = $client->getServerInfo($_GET['serverId']);
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../../templates/serverdetails.php';
            echo $html;
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            require dirname(__FILE__).'/../../templates/error.php';
            logModuleCall('oneprovider', 'Server info addon', $vars, $e->getMessage());
        }
    }

    function validateLicense($licensekey, $localkey = "")
    {
    $whmcsurl = "https://auth.whmcsmod.com/";
    $licensing_secret_key = "estafil0c0c0";
    $checkToken = time() . md5(mt_rand(1000000000, 9999999999) . $licensekey);
    $checkdate = date("Ymd"); // Current date
    $usersip = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : $_SERVER['LOCAL_ADDR'];
    $localkeydays = 30; // How long the local key is valid for in between remote checks
    $allowcheckfaildays = 5; // How many days to allow after local key expiry before blocking access if connection cannot be made
    $localkeyvalid = false;
    if (!$localkeyvalid) {
        $postfields["licensekey"] = $licensekey;
        $postfields["domain"] = $_SERVER['SERVER_NAME'];
        $postfields["ip"] = $usersip;
        $postfields["dir"] = dirname(__FILE__);
        if ($checkToken) {
            $postfields["check_token"] = $checkToken;
        }
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $whmcsurl . "verify.php");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postfields);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $data = curl_exec($ch);
        curl_close($ch);
        if (!$data) {
            $localexpiry = date("Ymd", mktime(0, 0, 0, date("m"), date("d") - ($localkeydays + $allowcheckfaildays), date("Y")));
            if ($originalcheckdate > $localexpiry) {
                $results = $localkeyresults;
            } else {
                $results["status"] = "Invalid";
                $results["description"] = "Remote Check Failed";
                return $results;
            }
        } else {
            preg_match_all('/<(.*?)>([^<]+)<\/\\1>/i', $data, $matches);
            $results = array();
            foreach ($matches[1] as $k => $v) {
                $results[$v] = $matches[2][$k];
            }
        }
        if ($results["md5hash"]) {
            if ($results["md5hash"] != md5($licensing_secret_key . $checkToken)) {
                $result = "ERROR: LICENSE SERVER SIGNATURE INVALID";
                return $result;
            }
        }
        if ($results["status"] == "Active") {
            $results["checkdate"] = $checkdate;
            $data_encoded = serialize($results);
            $data_encoded = base64_encode($data_encoded);
            $data_encoded = md5($checkdate . $licensing_secret_key) . $data_encoded;
            $data_encoded = strrev($data_encoded);
            $data_encoded = $data_encoded . md5($data_encoded . $licensing_secret_key);
            $data_encoded = wordwrap($data_encoded, 80, "\n", true);
            $results["localkey"] = $data_encoded;
        }
        $results["remotecheck"] = true;
    }
    unset($postfields, $data, $matches, $whmcsurl, $licensing_secret_key, $checkdate, $usersip, $localkeydays, $allowcheckfaildays, $md5hash);


    if(!isset($results["status"])){
        $result = "ERROR: INVALID MODULE CHECK";
    } elseif ($results["status"] == "Invalid") {
        // Show Invalid Message
        $result = "ERROR: INVALID MODULE LICENSE";
    } elseif ($results["status"] == "Expired") {
        // Show Expired Message
        $result = "ERROR: EXPIRED LICENSE";
    } elseif ($results["status"] == "Suspended") {
        // Show Suspended Message
        $result = "ERROR: SUSPENDED LICENSE";
    } elseif ($results["h1"] == "Not Found") {
        // Show Suspended Message
        $result = "ERROR: LICENSE SERVER CONNECTION PROBLEM";
    } else {
        if( $results["status"] == "Active" ){
            $result = 1;
        }
    }

    return $result;
}

}
