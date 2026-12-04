<?php

require_once 'vendor/autoload.php';
require_once("../init.php");
require_once 'Utils.php';
require_once dirname(__FILE__) . '/../modules/servers/wmleaseweb/lib/Leaseweb/Request.php';
require_once dirname(__FILE__) . '/../modules/servers/wmleaseweb/lib/Leaseweb/OperatingSystems.php';
require_once dirname(__FILE__) . '/../modules/servers/wmleaseweb/lib/Leaseweb/RescueImages.php';
require_once dirname(__FILE__) . '/../modules/servers/wmleaseweb/lib/Leaseweb/BareMetal.php';


$magicQuotes = false;
if (function_exists("get_magic_quotes_gpc")) {
    $magicQuotes = get_magic_quotes_gpc();
}

$strip = is_null($overrideStripSlashes) ? $magicQuotes : $overrideStripSlashes;

use \Slim\Slim;

$app = new Slim();
$app->get('/version', 'version');
$app->post('/list/servers', 'listservers');
$app->post('/get/server/:sid', 'getServer');
$app->post('/get/billing/:sid', 'getBilling');
$app->post('/switch/up/:sid', 'switchUp');
$app->post('/switch/down/:sid', 'switchDown');
$app->post('/power/reboot/:sid', 'reboot');
$app->post('/installation/cancel/:sid', 'cancelInstall');
$app->post('/network/graph/:sid/:from/:to', 'getNetworkGraph');
$app->post('/installation/status/:sid', 'getInstallStatus');
$app->post('/ddecrypt/:sid/:data', 'ddecrypt');
$app->post('/installation/rescueimages/list/:sid', 'getRescueImages');
$app->post('/installation/operatingsystems/list/:sid', 'getOperatingSystems');
$app->post('/installation/rescuemode/:sid/:oid', 'setRescueMode');
$app->post('/installation/reinstall/:sid/:settings', 'reinstall');
$app->post('/ip/reverseDns/set/:sid/:ipv4/:rdns', 'setRdns');
$app->post('/switch/status/:sid', 'switchStatus');
$app->post('/network/get/:sid/:from/:to', 'getBandwidth');
$app->post('/password/get/:sid', 'getRootPassword');
$app->post('/password/rescue/:sid', 'getRescuePassword');
$app->post('/password/remote/:sid', 'getRemotePassword');
$app->post('/ips/get/:sid', 'getIps');
$app->post('/jobs/:sid', 'getJobsByServerId');

$app->run();

function version() {
    $response = array('response' => 'success', 'message' => '0.2');
    $app = Slim::getInstance();
    echo json_encode($response);
}

function getJobsByServerId($sid){

     $app = Slim::getInstance();
     $auth = \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
     if ($auth) {
         $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
         $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);

         if (in_array($sid, $allowedServers)) {
             $client = new \Leaseweb\BareMetal();
             $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
             $client->setAuth( $apiKey );
             echo json_encode(array('response' => 'success', 'message' => json_encode($client->getJobsByServerId($sid))));
         }
         else
             echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
     }
     else
         echo "{\"response\":\"error\",\"message\": \"access denied\"}";
 }



function getBandwidth( $sid, $from, $to ) {

    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);

        if (in_array($sid, $allowedServers)) {
            $client = new \Leaseweb\BareMetal();
            $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
            $client->setAuth( $apiKey );
            echo json_encode(array('response' => 'success', 'message' => json_encode($client->getBandwidth( $sid, $from, $to ))));
        }
        else
            echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function switchStatus( $sid ) {

    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);
        if (in_array($sid, $allowedServers)) {
            $client = new \Leaseweb\BareMetal();
            $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
            $client->setAuth( $apiKey );
            echo json_encode(array('response' => 'success', 'message' => json_encode($client->getSwitchPort( $sid ))));
        }
        else
            echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}


function setRdns($sid, $ipv4, $rdns) {

    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);

        if (in_array($sid, $allowedServers)) {
            $client = new \Leaseweb\BareMetal();
            $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
            $client->setAuth( $apiKey );
            $ipv4 = base64_decode($ipv4);
            echo json_encode(array('response' => 'success', 'message' => json_encode($client->setIp( $sid, $ipv4, $rdns ))));
        }
        else
            echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function reinstall($sid, $settings) {
    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);

        if (in_array($sid, $allowedServers)) {
            $client = new \Leaseweb\BareMetal();
            $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
            $client->setAuth( $apiKey );
            $settings = json_decode(base64_decode($settings),true);
            echo json_encode(array('response' => 'success', 'message' => json_encode($client->install($sid, $settings))));
        }
        else
            echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function setRescueMode($sid, $oid) {

    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);

        if (in_array($sid, $allowedServers)) {
            $client = new \Leaseweb\BareMetal();
            $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
            $client->setAuth( $apiKey );
            echo json_encode(array('response' => 'success', 'message' => json_encode($client->setRescueMode($sid, $oid))));
        }
        else
            echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function getOperatingSystems($sid) {

    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $client = new \Leaseweb\OperatingSystems();
        $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
        $client->setAuth( $apiKey );
        $templates = $client->getImagesList();
        $pattern = '/^Windows.*$/';
        
        foreach($templates->operatingSystems as $k => $v){
            if (preg_match($pattern, $v->name)) {
                unset($templates->operatingSystems[$k]);
            }    
        }
        
        echo json_encode(array('response' => 'success', 'message' => json_encode($templates)));
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function getRescueImages($sid) {

    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
        $client = new \Leaseweb\RescueImages();
        $client->setAuth( $apiKey );
        echo json_encode(array('response' => 'success', 'message' => json_encode($client->getImagesList())));
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function ddecrypt($sid, $data) {

    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);

        if (in_array($sid, $allowedServers)) {
            $client = new \Leaseweb\BareMetal();
            $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
            $client->setAuth( $apiKey );
            echo json_encode(array('response' => 'success', 'message' => json_encode($client->decrypt($data))));
        }
        else
            echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function getInstallStatus($sid) {

    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);

        if (in_array($sid, $allowedServers)) {
            $client = new \Leaseweb\BareMetal();
            $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
            $client->setAuth( $apiKey );
            echo json_encode(array('response' => 'success', 'message' => json_encode($client->getInstallStatus($sid))));
        }
        else
            echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function getNetworkGraph($sid, $from,$to) {
    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);

        if (in_array($sid, $allowedServers)) {
            $client = new \Leaseweb\BareMetal();
            $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
            $client->setAuth( $apiKey );
            echo json_encode(array('response' => 'success', 'message' =>  $client->getDataTraffic( $sid, base64_decode($from), base64_decode($to))));
        }
        else
            echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function cancelInstall($sid) {

    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);

        if (in_array($sid, $allowedServers)) {
            $client = new \Leaseweb\BareMetal();
            $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
            $client->setAuth( $apiKey );
            echo json_encode(array('response' => 'success', 'message' => json_encode($client->cancelInstall($sid))));
        }
        else
            echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function reboot($sid) {

    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);

        if (in_array($sid, $allowedServers)) {
            $client = new \Leaseweb\BareMetal();
            $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
            $client->setAuth( $apiKey );
            echo json_encode(array('response' => 'success', 'message' => json_encode($client->reboot($sid))));
        }
        else
            echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function switchDown($sid) {

    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);

        if (in_array($sid, $allowedServers)) {
            $client = new \Leaseweb\BareMetal();
            $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
            $client->setAuth( $apiKey );
            echo json_encode(array('response' => 'success', 'message' => json_encode($client->setSwitchPort($sid,false))));
        }
        else
            echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function switchUp($sid) {

    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);

        if (in_array($sid, $allowedServers)) {
            $client = new \Leaseweb\BareMetal();
            $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
            $client->setAuth( $apiKey );
            echo json_encode(array('response' => 'success', 'message' => json_encode($client->setSwitchPort($sid,true))));
        }
        else
            echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function getBilling($sid) {

    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);

        if (in_array($sid, $allowedServers)) {
            $client = new \Leaseweb\BareMetal();
            $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
            $client->setAuth( $apiKey );
            echo json_encode(array('response' => 'success', 'message' => json_encode($client->getServer($sid,1,1))));
        }
        else
            echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function listServers() {
    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allServers =  \Lrapi\Helpers\Whmcs::getServers($clientId);
        
        echo json_encode(array('response' => 'success', 'message' => json_encode($allServers)));
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function getServer($sid) {
    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);
        if (in_array($sid, $allowedServers)) {
            $client = new \Leaseweb\BareMetal();
            $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
            $client->setAuth( $apiKey );
            echo json_encode(array('response' => 'success', 'message' => json_encode($client->getServer($sid))));
        }
        else
            echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function suspendServer($sid) {
    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);

        if (in_array($sid, $allowedServers)) {
            $client = new \Leaseweb\BareMetal();
            $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
            $client->setAuth( $apiKey );
            echo json_encode(array('response' => 'success', 'message' => json_encode($client->switchOff($sid))));
        }
        else
            echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function unsuspendServer($sid) {
    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);

        if (in_array($sid, $allowedServers)) {
            $client = new \Leaseweb\BareMetal();
            $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
            $client->setAuth( $apiKey );
            echo json_encode(array('response' => 'success', 'message' => json_encode($client->switchOn($sid))));
        }
        else
            echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function getRootPassword($sid){
    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);
        if (in_array($sid, $allowedServers)) {
            $client = new \Leaseweb\BareMetal();
            $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
            $client->setAuth( $apiKey );
            echo json_encode(array('response' => 'success', 'message' => $client->getRootPassword($sid)));
        }
        else
            echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

function getRescuePassword($sid){
     $app = Slim::getInstance();
     $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
     if ($auth) {
         $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
         $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);
         if (in_array($sid, $allowedServers)) {
             $client = new \Leaseweb\BareMetal();
             $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
             $client->setAuth( $apiKey );
             echo json_encode(array('response' => 'success', 'message' => $client->getRescuePassword($sid)));
         }
         else
             echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
     }
     else
         echo "{\"response\":\"error\",\"message\": \"access denied\"}";
 }

function getRemotePassword($sid){
     $app = Slim::getInstance();
     $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
     if ($auth) {
         $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
         $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);
         if (in_array($sid, $allowedServers)) {
             $client = new \Leaseweb\BareMetal();
             $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
             $client->setAuth( $apiKey );
             echo json_encode(array('response' => 'success', 'message' => $client->getRemotePassword($sid)));
         }
         else
             echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
     }
     else
         echo "{\"response\":\"error\",\"message\": \"access denied\"}";
 }


function getIps($sid) {
    $app = Slim::getInstance();
    $auth =  \Lrapi\Helpers\Whmcs::auth($app->request()->post('username'), $app->request()->post('password'));
    if ($auth) {
        $clientId =  \Lrapi\Helpers\Whmcs::getClientByEmail($app->request()->post('username'));
        $allowedServers =  \Lrapi\Helpers\Whmcs::getAllowedServers($clientId);

        if (in_array($sid, $allowedServers)) {
            $client = new \Leaseweb\BareMetal();
            $apiKey =  \Lrapi\Helpers\Whmcs::getApiKey( $sid );
            $client->setAuth( $apiKey );
            echo json_encode(array('response' => 'success', 'message' => json_encode($client->getIps($sid))));
        }
        else
            echo "{\"response\":\"error\",\"message\": \"access to packid " . $sid . " denied\"}";
    }
    else
        echo "{\"response\":\"error\",\"message\": \"access denied\"}";
}

