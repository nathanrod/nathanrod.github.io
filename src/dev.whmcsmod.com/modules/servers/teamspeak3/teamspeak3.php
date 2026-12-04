<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}


require_once 'lib/SimpleTs3/Model/Host.php';
require_once 'lib/SimpleTs3/Protocol/Tcp.php';
require_once 'lib/SimpleTs3/Protocol/Query.php';
require_once 'lib/SimpleTs3/Helpers/Strings.php';
require_once 'lib/SimpleTs3/Model/Server.php';
require_once 'lib/SimpleTs3/Model/Token.php';
require_once 'lib/SimpleTs3/Model/Group.php';
require_once 'lib/SimpleTs3/Model/Ban.php';
require_once 'lib/SimpleTs3/Model/Musicbot.php';
require_once 'lib/Tsdns/Server.php';
require_once 'lib/Helpers/ServerGroups.php';
require_once 'vendor/jamesryanbell/cloudflare/src/CloudFlare/Api.php';
require_once 'vendor/jamesryanbell/cloudflare/src/CloudFlare/Zone.php';
require_once 'vendor/jamesryanbell/cloudflare/src/CloudFlare/Zone/Dns.php';
require_once 'vendor/jamesryanbell/cloudflare/src/CloudFlare/Exception/AuthenticationException.php';
require_once 'vendor/jamesryanbell/cloudflare/src/CloudFlare/Exception/UnauthorizedException.php';

if (!class_exists('Requests')) {
    require_once 'vendor/Requests/library/Requests.php';
}

use Illuminate\Database\Capsule\Manager as Capsule;

function teamspeak3_MetaData()
{
    return array(
        'DisplayName' => 'Tea(m)speak',
        'APIVersion' => '1.1',
        'RequiresServer' => true,
        'DefaultNonSSLPort' => '10011',
        'DefaultSSLPort' => '10022'
    );
}

function teamspeak3_ConfigOptions()
{
    return [
        'Fixed settings' => array(
            'Type' => 'yesno',
            'Description' => 'Check to use fixed module settings instead of configurable options'
        ),
        'Server slots' => array(
            'Type' => 'text',
            'Size' => '5',
            'Default' => '10'
        ),
        'Server type' => array('Type' => 'dropdown', 'Options' => 'TeamSpeak,TeaSpeak'),
        'Music bot' => array(
             'Type' => 'yesno',
             'Description' => 'Allow your customers to enable a teamspeak music bot(License required and only available on TeaSpeak servers)'
         ),
         'Lock Host settings' => array(
             'Type' => 'yesno',
             'Description' => 'Check to reset the host settings to the provisioning default ones  on reinstall or snapshot restore'
         ),
         'Disable clientarea reinstall/reset' => array(
             'Type' => 'yesno',
             'Description' => 'Disable the reinstall and reset button on clientarea'
          ),


    ];
}

function teamspeak3_CreateAccount($params)
{
    try {
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }

        $serverGroup = \Whmcsmod\Helpers\ServerGroup::getServerGroupByServerId($params['serverid']);
        if (isset($params['customfields']['region']) && ($serverGroup != $params['customfields']['region'])) {
            $server = \Whmcsmod\Helpers\ServerGroup::getServerByGroupId($params['customfields']['region']);
            Capsule::table('tblhosting')->where('id', $params['serviceid'])->update(['server' => $server->id]);
            $params['serverusername'] = $server->username;
            $params['serverpassword'] = $server->password;
            $params['serverip'] = $server->ipaddress;
            $params['serverhostname'] = $server->hostname;
            $params['serverport'] = $server->port;
        }
        $tsdns_api_url = trim($tsdns_api_url, '/');
        if (stripos($tsdns_api_url, 'http') === false) {
            $tsdns_api_url = 'http://' . $tsdns_api_url;
        }
        // Check if fixed settings is set
        if( $params['configoption1'] == 'on' ){
            $slots = $params['configoption2'];
        }else{
            $slots = $params['configoptions']['Slots'];
        }

        $server = explode(':', $params['serverip']);
        // Refactor
        $results = teamspeak3_validate_license($tslicense);
        if ($results != 1) {
            logModuleCall('teamspeak3', __FUNCTION__, $params, serialize($sid), serialize($results));

            return $results;
        }

        $host = new \SimpleTs3\Model\Host();
         $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
         $secured = $params['serversecure']?true:false;
         $secured = false;
         if( $secured){
              \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
         }else{
              \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
         }
         $auth = $host->login($params['serverusername'], $params['serverpassword']);
         if ($auth->error->id) {
             logModuleCall('teamspeak3', __FUNCTION__, $params, serialize($sid), serialize($auth));
 
             return $auth->error->msg;
         }
         if( !$params['customfields']['Port'] ){
             $port = $host->findPort($minport, $maxport);
         }else{
             $port = $params['customfields']['Port'];
         }
         if (!$port) {
             $result = 'Error: No free ports available';
             logModuleCall('teamspeak3', __FUNCTION__, $params, 'No free ports available');
             return $result;
         }



        if ($enable_tsdns && $tsdns) {
            try {
                $params['customfields']['Subdomain'] = strtolower( $params['customfields']['Subdomain'] );
                $tsdnsClient = new \Tsdns\Server($tsdns_api_url, $tsdns_api_key);
                $request = $tsdnsClient->getZone($params['customfields']['Subdomain'].'.'.$tsdns_domain);
                $zone = json_decode($request->body);
                if (count($zone->message)) {
                    logModuleCall('teamspeak3', __FUNCTION__, $params, 'Tsdns subdomain exists');
                    return 'Tsdns subdomain exists';
                }
            } catch (Exception $e) {
                logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

                return 'Could not connect to TSDNS server '.$tsdns_api_url;
            }

            try {
                $tsdnsClient->addZone($params['customfields']['Subdomain'].'.'.$tsdns_domain, $server[0].':'.$port);
            } catch (Exception $e) {
                logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());
                return 'success';
            }

        } elseif ($enable_tsdns && $cloudflare) {
             try {
                 $zoneIdentifier = 0;
                 $cloudflare = new Cloudflare\Zone($cloudflareEmail, $cloudflareApiKey);
                 if( $params['customfields']['tsdns_domain'] ){
                     $domainArray = explode(':',$params['customfields']['tsdns_domain']);
                     $tsdnsDomain = strtolower(trim($domainArray[0]));
                 }else{
                     $tsdnsDomain = strtolower(trim($tsdns_domain));
                 }
                 $zones = $cloudflare->zones(null,null,null,200);
                 foreach ($zones->result as $zone) {
                     if ($zone->name == $tsdnsDomain) {
                         $zoneIdentifier = $zone->id;
                     }
                 }
                 $dns = new Cloudflare\Zone\Dns($cloudflareEmail, $cloudflareApiKey);
                 $subdomain = $params['customfields']['Subdomain'].'.'.$tsdnsDomain;
                 $request = $dns->create($zoneIdentifier, 'CNAME', $subdomain . ".", $params['serverhostname'] . ".", 86400, false);
                 logModuleCall("teamspeak3","create CNAME",$subdomain . ".", $params['serverhostname'] . ".",json_encode($request));
                 $data = ['weight' => 0,'priority' => 5,'target' =>$subdomain,'port' => (int)$port,'ttl' => 86400];
                 $request = $dns->create($zoneIdentifier, 'SRV', '_ts3._udp.' . $subdomain . ".", $subdomain, 86400, false, 5, $data);
                 logModuleCall("teamspeak3","create SRV",$subdomain . ".", $params['serverhostname'] . ".",json_encode($request));
             } catch (Exception $e) {
                 logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());
                 return "Cloudflare: " . $e->getMessage();;
             }
        }

        $vServer = new \SimpleTs3\Model\Server();
        $vServer->virtualserver_maxclients = $slots;
        $vServer->virtualserver_name = $defaultName;
        $vServer->virtualserver_autostart = true;
        $vServer->virtualserver_hostbanner_url = $bannerUrl;
        $vServer->virtualserver_hostbanner_gfx_url = $bannerGfxUrl;
        $vServer->virtualserver_hostbanner_mode = 2;
        $vServer->virtualserver_hostbutton_url = $tooltipUrl;
        $vServer->virtualserver_hostbutton_gfx_url = $tooltipIcon;
        $vServer->virtualserver_hostbutton_tooltip = $tooltip;
        $vServer->virtualserver_hostmessage = $hostMessage;
        $vServer->virtualserver_hostmessage_mode = $hostMessageMode;
        $vServer->virtualserver_welcomemessage = $welcomeMessage;
        $vServer->virtualserver_port = $port;
        $vServer->virtualserver_download_quota = $dquota;
        $vServer->virtualserver_upload_quota = $uquota;
        //TeaSpeak music bot permissions
        if($params['configoption4'] == 'on' ){
            $vServer->virtualserver_music_bot_limit = 1;
        }

        $sid = $host->createServer($vServer);
        if (!$sid->error) {
            logModuleCall('teamspeak3', __FUNCTION__, $params, 'Could not connect to ' . $server[0] . ':' .  $queryPort);
            return 'Could not connect to ' . $server[0] . ':' .  $queryPort ;
        }
        if ($sid->error->id) {
            logModuleCall('teamspeak3', __FUNCTION__, $params, serialize($sid), serialize($sid));

            return $sid->error->msg;
        }
        $row = Capsule::table('tblcustomfields')->where('fieldname','like', 'Token%')->where('relid', $params['pid'])->first();
        Capsule::table('tblcustomfieldsvalues')->where('fieldid', $row->id)->where('relid', $params['serviceid'])->update(['value' => $sid->data[0]['token']]);
        $row = Capsule::table('tblcustomfields')->where('fieldname', 'like', 'Port%')->where('relid', $params['pid'])->first();
        Capsule::table('tblcustomfieldsvalues')->where('fieldid', $row->id)->where('relid', $params['serviceid'])->update(['value' => $sid->data[0]['virtualserver_port']]);
        return 'success';
    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());
        return $e->getMessage();
    }
}

function teamspeak3_TerminateAccount($params)
{
    try {
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }
        $tsdns_api_url = trim($tsdns_api_url, '/');
        if (stripos($tsdns_api_url, 'http') === false) {
            $tsdns_api_url = 'http://' . $tsdns_api_url;
        }


        $results = teamspeak3_validate_license($tslicense);
        if ($results != 1) {
            logModuleCall('teamspeak3', __FUNCTION__, $params, serialize($sid), serialize($results));
            return $results;
        }


        $server = explode(':', $params['serverip']);
        $port = $params['customfields']['Port'];
        $host = new \SimpleTs3\Model\Host();
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;

        if ($enable_tsdns){
            if( $params['customfields']['tsdns_domain'] ){
                $domainArray = explode(':',$params['customfields']['tsdns_domain']);
                $tsdns_domain = strtolower(trim($domainArray[0]));
            }else{
                $tsdns_domain = strtolower(trim($tsdns_domain));
            }
        }
        if ($enable_tsdns && $tsdns) {
            $params['customfields']['Subdomain'] = strtolower($params['customfields']['Subdomain']);
            $tsdnsClient = new \Tsdns\Server($tsdns_api_url, $tsdns_api_key);
            $tsdnsClient->deleteZone($params['customfields']['Subdomain'].'.'.$tsdns_domain);
        }

        if ($enable_tsdns && $cloudflare) {
            $zoneIdentifier = 0;
            $cloudflare = new Cloudflare\Zone($cloudflareEmail, $cloudflareApiKey);
            $dns = new \Cloudflare\Zone\Dns($cloudflareEmail, $cloudflareApiKey);
            $tsdnsDomain = $tsdns_domain;
            $zones = $cloudflare->zones(null,null,null,200);
            foreach ($zones->result as $zone) {
                if ($zone->name == strtolower($tsdnsDomain)) {
                    $zoneIdentifier = $zone->id;
                }
            }

            $subdomain = $params['customfields']['Subdomain'].'.'.$tsdns_domain;
            $records = $dns->list_records($zoneIdentifier, 'SRV',  '_ts3._udp.'. strtolower($subdomain), null, null, 1, 1);
            sleep(5);
            foreach ($records->result as $record) {
                if (($record->name == strtolower($subdomain)) || ($record->name == '_ts3._udp.'. strtolower($subdomain))) {
                    $dns->delete_record($zoneIdentifier, $record->id);
                }
            }
 
            $records = $dns->list_records($zoneIdentifier, 'CNAME', strtolower($subdomain), null, null, 1, 1);
            foreach ($records->result as $record) {
                if (($record->name == strtolower($subdomain)) || ($record->name == '_ts3._udp.'. strtolower($subdomain))) {
                    $dns->delete_record($zoneIdentifier, $record->id);
                }
            }
        }


        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);
        if ($auth->error->id) {
            logModuleCall('teamspeak3', __FUNCTION__, $params, $auth->error->msg);
            return $auth->error->msg;
        }
        $sid = $host->getServerIdByPort($port);
        $response = $host->deleteServer($sid);
        if (!$response->error->id) {
            Capsule::table('mod_teamspeak3_snapshots')->where('port', $port)->where('sid', $params['serverid'])->delete();
        }

        return 'success';
    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function teamspeak3_SuspendAccount($params)
{
    try {
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }

        $results = teamspeak3_validate_license($tslicense);
        if ($results != 1) {
            logModuleCall('teamspeak3', __FUNCTION__, $params, serialize($sid), serialize($results));
            return $results;
        }


        $tsdns_api_url = trim($tsdns_api_url, '/');
        if (stripos($tsdns_api_url, 'http') === false) {
            $tsdns_api_url = 'http://' . $tsdns_api_url;
        }

        $server = explode(':', $params['serverip']);
        $port = $params['customfields']['Port'];
        if (!$port) {
            $result = 'Port not found';
            logModuleCall('teamspeak3', __FUNCTION__, $params, 'Port not found');
            return $result;
        }
        $host = new \SimpleTs3\Model\Host();
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;
        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);
        if ($auth->error->id) {
            logModuleCall('teamspeak3', __FUNCTION__, $auth->error->msg);
            return $auth->error->msg;
        }
        $vServer = $host->getServerByPort($port);
        if (!$vServer) {
            return 'Could not get server with port: '.$port;
        } else {
            $vServer->virtualserver_autostart = 0;
            if (!$vServer->virtualserver_flag_password) {
                $vServer->virtualserver_password = \SimpleTs3\Helpers\Strings::unescape('');
            }
            $vServer->update();
            $response = $vServer->stop();
        }
        if (!$response->error->id) {
            return 'success';
        } else {
            return $result = $response->error->msg;
        }
    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function teamspeak3_UnsuspendAccount($params)
{
    try {
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }

        $results = teamspeak3_validate_license($tslicense);
        if ($results != 1) {
            logModuleCall('teamspeak3', __FUNCTION__, $params, serialize($sid), serialize($results));
            return $results;
        }

        $tsdns_api_url = trim($tsdns_api_url, '/');
        if (stripos($tsdns_api_url, 'http') === false) {
            $tsdns_api_url = 'http://' . $tsdns_api_url;
        }

        $server = explode(':', $params['serverip']);
        $port = $params['customfields']['Port'];
        if (!$port) {
            $result = 'Error: Port not found';

            return $result;
        }
        $host = new \SimpleTs3\Model\Host();
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;
        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);
        if ($auth->error->id) {
            return $auth->error->msg;
        }
        $vServer = $host->getServerByPort($port);
        $vServer->virtualserver_autostart = 1;
        if (!$vServer->virtualserver_flag_password) {
            $vServer->virtualserver_password = \SimpleTs3\Helpers\Strings::unescape('');
        }
        $vServer->update();
        $response = $vServer->start();
        if (!$response->error->id) {
            return 'success';
        } else {
            return $response->error->msg;
        }
    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function teamspeak3_ChangePackage($params)
{
    try {
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }

        $tsdns_api_url = trim($tsdns_api_url, '/');
        if (stripos($tsdns_api_url, 'http') === false) {
            $tsdns_api_url = 'http://' . $tsdns_api_url;
        }

        $server = explode(':', $params['serverip']);
        // Check if fixed settings is set
        if( $params['configoption1'] == 'on' ){
            $slots = $params['configoption2'];
        }else{
            $slots = $params['configoptions']['Slots'];
        }

        $port = $params['customfields']['Port'];
        if (!$port) {
            $result = 'Error: Port not found';

            return $result;
        }
        $host = new \SimpleTs3\Model\Host();
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;
        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);
        if ($auth->error->id) {
            return $auth->error->msg;
        }
        $vServer = $host->getServerByPort($port);
        $vServer->virtualserver_maxclients = $slots;
        if (!$vServer->virtualserver_flag_password) {
            $vServer->virtualserver_password = \SimpleTs3\Helpers\Strings::unescape('');
        }
        $response = $vServer->update();
        if (!$response->error->id) {
            return 'success';
        } else {
            return $response->error->msg;
        }
    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function teamspeak3_ClientArea($params)
{
    try {
        if($params['status'] != 'Active'){
            return;
        }
        $port = $params['customfields']['Port'];
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }


        $results = teamspeak3_validate_license($tslicense);
        if ($results != 1) {
             logModuleCall('teamspeak3', __FUNCTION__, $params, serialize($sid), serialize($results));
             return $results;
        }


        if(isset($_REQUEST['subdomain'])){
            logActivity('Teamspeak 3 client area action: Update TSDNS subdomain, service id: ' . $params['serviceid'], $params["userid"]);
            if( $params['customfields']['tsdns_domain'] ){
                $domainArray = explode(':',$params['customfields']['tsdns_domain']);
                $tsdnsDomain = strtolower(trim($domainArray[0]));
            }else{
                $tsdnsDomain = strtolower(trim($tsdns_domain));
            }
            $tsdnsError = '';
            $cloudflare = new \Cloudflare\Zone($cloudflareEmail, $cloudflareApiKey);
            $zones = $cloudflare->zones(null,null,null,200);
            if( !$zones->success ){
                $tsdnsError =  $zones->errors[0]->error_chain[0]->message;
            }
            foreach ($zones->result as $zone) {
                if ($zone->name == $tsdnsDomain) {
                    $zoneIdentifier = $zone->id;
                }
            }
            $dns = new \Cloudflare\Zone\Dns($cloudflareEmail, $cloudflareApiKey);
            $records = $dns->list_records($zoneIdentifier, 'SRV','_ts3._udp.' . strtolower($_REQUEST['subdomain']) . "." . $tsdnsDomain, null, null, 1, 10);
            foreach ($records->result as $record) {
                if ( $record->name == '_ts3._udp.' . strtolower($_REQUEST['subdomain']. "." . $tsdnsDomain)) {
                    $tsdnsError =  'Subdomain already exists';
                }
            }
            if(!$tsdnsError){
                //Delete previous zone
                
                $originalSubdomain = $_REQUEST['original-subdomain'] . '.' . $tsdnsDomain;
                sleep(2);
                $records = $dns->list_records($zoneIdentifier, 'SRV',  '_ts3._udp.'. strtolower($originalSubdomain), null, null, 1, 10);
                if( !$records->success ){
                    logModuleCall("teamspeak3","Cloudflare",$originalSubdomain,json_encode($request));
                }
                foreach ($records->result as $record) {
                    if (($record->name == strtolower($originalSubdomain)) || ($record->name == '_ts3._udp.'. strtolower($originalSubdomain))) {
                        $request = $dns->delete_record($zoneIdentifier, $record->id);
                    }
                }
                sleep(2);
                $records = $dns->list_records($zoneIdentifier, 'CNAME', strtolower($originalSubdomain), null, null, 1, 10);
                if( !$records->success ){
                     logModuleCall("teamspeak3","Cloudflare",$originalSubdomain,json_encode($request));
                 }
                foreach ($records->result as $record) {
                    if (($record->name == strtolower($originalSubdomain)) || ($record->name == '_ts3._udp.'. strtolower($originalSubdomain))) {
                        $request = $dns->delete_record($zoneIdentifier, $record->id);
                    }
                }


                $request = $dns->create($zoneIdentifier, 'CNAME', $_REQUEST['subdomain'] .'.'.$tsdnsDomain . ".", $params['serverhostname'] . ".", 86400, false);
                logModuleCall("teamspeak3","create CNAME",$subdomain . ".", $params['serverhostname'] . ".",json_encode($request));
                $data = [
                    'weight' => 0,
                    'priority' => 5,
                    'target' =>$_REQUEST['subdomain'] .'.'.$tsdnsDomain . ".",
                    'port' => (int)$port,
                    'ttl' =>86400
                ];
                sleep(2);
                $request = $dns->create($zoneIdentifier, 'SRV', '_ts3._udp.' . $_REQUEST['subdomain'] .'.'.$tsdnsDomain . ".", $_REQUEST['subdomain'] .'.'.$tsdnsDomain . ".", 86400, false, 5, $data);
                logModuleCall("teamspeak3","create SRV",$subdomain . ".", $params['serverhostname'] . ".",json_encode($request));
                $row = Capsule::table('tblcustomfields')->where('fieldname', 'like', 'Subdomain%')->where('relid', $params['pid'])->first();
                Capsule::table('tblcustomfieldsvalues')->where('fieldid', $row->id)->where('relid', $params['serviceid'])->update(['value' => $_REQUEST['subdomain']]);   
                $params['customfields']['Subdomain'] = $_REQUEST['subdomain'];
            }
        }
        $tsdns_api_url = trim($tsdns_api_url, '/');
        if (stripos($tsdns_api_url, 'http') === false) {
            $tsdns_api_url = 'http://' . $tsdns_api_url;
        }
        $params['customfields']['Subdomain'] = strtolower($params['customfields']['Subdomain']);
        $tsdnsSubdomain = $params['customfields']['Subdomain'].'.'.$tsdnsSomain;

        if (isset($_POST['ma'])) {
            switch ($_POST['ma']) {
            case 'snapshot':
               $action = teamspeak3_msnapshot($params);
               if( !$action->error){
                   header("Location: clientarea.php?action=productdeails&id={$params['serviceid']}&a=snapshots&success=1");
                }else{
                   header("Location: clientarea.php?action=productdetails&id={$params['serviceid']}&a=snapshots&success=0&error={$action->error}");
                }
               die();
               break;
            case 'token':
               teamspeak3_mtoken($params);
               break;
            case 'ban':
               teamspeak3_mban($params);
               break;
            case 'settings':
                teamspeak3_msettings($params);
                break;
            }
        }

        if( isset($_REQUEST['restore-external-snapshot'] ) ){
            teamspeak3_msnapshot($params);
            header("Location: clientarea.php?action=productdetails&id={$params['serviceid']}&a=snapshots&success=1");
            die();
        }
        $values = array();
        $values['vars'] = array();
        $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];
        if ($lang == 'default' || !$lang) {
            $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
            $lang = $row->value;
        }

        $json = json_decode(file_get_contents('modules/servers/teamspeak3/lang.json'));
        if (isset($json->$lang)) {
            $values['vars']['tlang'] = $json->$lang;
        } else {
            $values['vars']['tlang'] = $json->english;
        }
        $server = explode(':', $params['serverip']);
        $port = $params['customfields']['Port'];
        $results = teamspeak3_validate_license($tslicense);
        if ($results != 1) {
            $values['vars']['le'] = $results;
            $values['templatefile'] = 'templates/clientarea';
            return $values;
        }
        $values['vars']['le'] = 1;
        $values['templatefile'] = 'templates/clientarea';
        $host = new \SimpleTs3\Model\Host();
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;
        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);
        if ($auth->error->id || $auth->error->msg != 'ok') {
            $values['vars']['tserror'] = $auth->error->msg;
            $values['templatefile'] = 'templates/error';
            if ($auth->error->msg) {
                $values['vars']['errorMessage'] = $auth->error->msg;
            } else {
                $values['vars']['errorMessage'] = 'Server ' . $server[0] . ':' . $port . ' not found';
            }
            return $values;
        }
        if( $params['customfields']['tsdns_domain'] ){
            $domainArray = explode(':',$params['customfields']['tsdns_domain']);
            $tsdnsDomain = strtolower(trim($domainArray[0]));
        }else{
            $tsdnsDomain = strtolower(trim($tsdns_domain));
        }
        $vServer = $host->getServerByPort($port);
        if ($vServer) {
            $vServer->refresh();
        }
        $values['templatefile'] = 'templates/clientarea';
        $values['vars']['ipv4'] = $server[0];
        $values['vars']['port'] = $port;
        $status = $vServer->virtualserver_status;
        $values['vars']['tstatus'] = $status;
        $values['vars']['hostname'] = \SimpleTs3\Helpers\Strings::unescape($vServer->virtualserver_name);
        $values['vars']['wmessage'] = \SimpleTs3\Helpers\Strings::unescape($vServer->virtualserver_welcomemessage);
        $values['vars']['jpassword'] = $vServer->virtualserver_flag_password;
        $values['vars']['tsdns'] = $enable_tsdns;
        $values['vars']['cloudflare'] = $cloudflare;
        $values['vars']['tsdns_domain'] = $tsdnsSubdomain;
        $values['vars']['serverId'] = $vServer->virtualserver_id;
        $values['vars']['vserver'] = $vServer;
        $values['vars']['serverVersion'] = \SimpleTs3\Helpers\Strings::unescape($vServer->virtualserver_version);
        try{
            $dtF = new \DateTime('@0');
            $dtT = new \DateTime("@{$vServer->virtualserver_uptime}");
            $uptime = $dtF->diff($dtT)->format('%a days, %h hours, %i minutes and %s seconds');
        }catch(Exception $e){
            $uptime = "";    
        }
        $values['vars']['uptime'] = $uptime;
        $isTeaSpeak = ($params['configoption3'] == 'TeaSpeak')?true:false;
        $hasMusicBot = $params['configoption4']?true:false;
        $values['vars']['isTeaSpeak'] = $isTeaSpeak;
        $values['vars']['hasMusicBot'] = $hasMusicBot;
        $values['vars']['subdomain'] = $params['customfields']['Subdomain'];
        $values['vars']['tsdnsdomain'] = $tsdnsDomain;
        $values['vars']['tsdnsError'] = $tsdnsError;
        return $values;
    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());
        $values['vars']['errorMessage'] = $e->getMessage();
    }
}

function teamspeak3_AdminCustomButtonArray(){
    $buttonarray = array(
        'Start' => 'start',
        'Stop' => 'stop',
        'Reinstall' => 'reinstall',
    );

    return $buttonarray;
}

function teamspeak3_ClientAreaCustomButtonArray($params)
{
    try{
        $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];
        if ($lang == 'default' || !$lang) {
            $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
            $lang = $row->value;
        }
        $json = json_decode(file_get_contents('modules/servers/teamspeak3/lang.json'));
        if (isset($json->$lang)) {
            $lang = $json->$lang;
        } else {
            $lang = $json->english;
        }

        $actions = [
            ucfirst( $lang->start ) => 'start',
            ucfirst( $lang->stop ) => 'stop',
            ucfirst( $lang->bans ) => 'bans',
            ucfirst( $lang->settings ) => 'settings',
            ucfirst( $lang->tokens ) => 'tokens',
            ucfirst( $lang->snapshots ) => 'snapshots',
            ucfirst( $lang->logs ) => 'logs',
            ucfirst( $lang->html_viewer ) => 'viewer'
        ];
        $isTeaSpeak = ($params['configoption3'] == 'TeaSpeak')?true:false;
        $hasMusicBot = $params['configoption4']?true:false;
        /*
        if( $isTeaSpeak  && $hasMusicBot ){
            $actions[ '' ] = 'addbot';
        }
        */
        if( $params['configoption6'] != 'on' ){
            $actions[ ucfirst( $lang->reinstall) ] = "reinstall";
            $actions[ucfirst( $lang->reset_permissions )] = "reset";
        }

        return $actions;
    }catch( \Exception $e ){
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());
        return $e->getMessage();
    }
}

function teamspeak3_mtoken($params)
{
    try {
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }
        $server = explode(':', $params['serverip']);
        $port = $params['customfields']['Port'];
        $host = new \SimpleTs3\Model\Host();
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;
        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);
        if ($auth->error->id) {
            $values['vars']['tserror'] = $auth->error->msg;

            return $values;
        }

        $vServer = $host->getServerByPort($port);
        $token = new \SimpleTs3\Model\Token($vServer->virtualserver_id);
        $auth = $token->login($params['serverusername'], $params['serverpassword']);
        if (isset($_POST['create_token'])) {
            if ($_POST['sgid'] <= 5) {
                return 'Invalid group';
            }
            logActivity('Teamspeak 3 client area action: Create token, service id: ' . $params['serviceid'], $params["userid"]);
            $response = $token->add(0, $_POST['sgid'], 0, $_POST['description']);
        } elseif (isset($_POST['delete_token'])) {
            logActivity('Teamspeak 3 client area action: Delete token, service id: ' . $params['serviceid'], $params["userid"]);
            $response = $token->delete($_POST['tokenId']);
        }
        if (!$response->error->id) {
            $result = 'success';
            header("Location: clientarea.php?action=productdetails&id={$params['serviceid']}&a=token&success=1");
            die();
        } else {
            header("Location: clientarea.php?action=productdetails&id={$params['serviceid']}&a=token&error={$response->error->msg}");
            die();
        }

    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}


function teamspeak3_msnapshot($params)
{
    try {
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }
        $server = explode(':', $params['serverip']);
        $port = $params['customfields']['Port'];
        if(!$port){
            $port = $params['service']['service']['customfields']['Port'];
        }
        $host = new \SimpleTs3\Model\Host();
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;
        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);
        if ($auth->error->id) {
            $error->error =  $response->error->msg;
             return $error;
        }
        $vServer = $host->getServerByPort($port);
        if ($vServer) {
            $vServer->refresh();
        }

        $error = new stdClass();
        if (isset($_POST['create_snapshot'])) {
            logActivity('Teamspeak 3 client area action: Create snapshot, service id: ' . $params['serviceid'], $params["userid"]);
            $snap = base64_encode($vServer->createSnapshot());
            Capsule::table('mod_teamspeak3_snapshots')->insert(['sid' => $params['serverid'], 'port' => $port, 'data' => $snap,'sdate' => date('Y-m-d H:i:s')]);
        }elseif (isset($_POST['restore-external-snapshot'])) {
            $snapshot = file_get_contents($_FILES['external-snapshot-file']['tmp_name']);
            if($snapshot){
                logActivity('Teamspeak 3 client area action: Restore file snapshot, service id: ' . $params['serviceid'], $params["userid"]);
                //Remove UTF-8-BOM
                for ($i = 0; $i < 3; $i++){
                    $bytes[$i] = ord(substr($snapshot, $i, 1));
                }
                if ($bytes[0] == 0xef && $bytes[1] == 0xbb && $bytes[2] == 0xbf){
                    $snapshot = substr($snapshot, 3);
                }

                $response = $vServer->deploySnapshot($snapshot);
                if($response && $response->error->id != 0){
                    $error->error =  $response->error->msg;
                    return $error;
                }
                $vServer = $host->getServerByPort($port);
                if ($vServer) {
                    $vServer->refresh();
                }else{
                    //Restore default
                    return teamspeak3_reinstall($params);
                }
                // Check if fixed settings is set
                if( $params['configoption1'] == 'on' ){
                    $slots = $params['configoption2'];
                }else{
                    $slots = $params['configoptions']['Slots'];
                }

                $vServer->virtualserver_maxclients = $slots;
                if (!$vServer->virtualserver_flag_password) {
                    $vServer->virtualserver_password = \SimpleTs3\Helpers\Strings::unescape('');
                }
                if( $params['configoption5'] == 'on' ){
                    $vServer->virtualserver_hostbanner_url = $bannerUrl;
                    $vServer->virtualserver_hostbanner_gfx_url = $bannerGfxUrl;
                    $vServer->virtualserver_hostbanner_mode = 2;
                    $vServer->virtualserver_hostbutton_url = $tooltipUrl;
                    $vServer->virtualserver_hostbutton_gfx_url = $tooltipIcon;
                    $vServer->virtualserver_hostbutton_tooltip = $tooltip;
                    $vServer->virtualserver_hostmessage = $hostMessage;
                    $vServer->virtualserver_hostmessage_mode = $hostMessageMode;
                }

                $response = $vServer->update();
                $vServer->resetPermissions();
            }
        }elseif (isset($_POST['restore_snapshot'])) {
            logActivity('Teamspeak 3 client area action: Restore database snapshot, service id: ' . $params['serviceid'], $params["userid"]);
            $row = Capsule::table('mod_teamspeak3_snapshots')->where('id', $_POST['snapshotId'])->where('sid', $params['serverid'])->first();
            $data = $row->data;
            $snapshot = base64_decode($data);
            $response = $vServer->deploySnapshot($snapshot);
            $vServer = $host->getServerByPort($port);
            if ($vServer) {
                $vServer->refresh();
            }
            // Check if fixed settings is set
            if( $params['configoption1'] == 'on' ){
                $slots = $params['configoption2'];
            }else{
                $slots = $params['configoptions']['Slots'];
             }

            $vServer->virtualserver_maxclients = $slots;
            if (!$vServer->virtualserver_flag_password) {
                $vServer->virtualserver_password = \SimpleTs3\Helpers\Strings::unescape('');
            }

            if( $params['configoption5'] == 'on' ){
                $vServer->virtualserver_hostbanner_url = $bannerUrl;
                $vServer->virtualserver_hostbanner_gfx_url = $bannerGfxUrl;
                $vServer->virtualserver_hostbanner_mode = 2;
                $vServer->virtualserver_hostbutton_url = $tooltipUrl;
                $vServer->virtualserver_hostbutton_gfx_url = $tooltipIcon;
                $vServer->virtualserver_hostbutton_tooltip = $tooltip;
                $vServer->virtualserver_hostmessage = $hostMessage;
                $vServer->virtualserver_hostmessage_mode = $hostMessageMode;
            }
            $response = $vServer->update();
        } elseif (isset($_POST['delete_snapshot'])) {
            logActivity('Teamspeak 3 client area action: Delete snapshot, service id: ' . $params['serviceid'], $params["userid"]);
            Capsule::table('mod_teamspeak3_snapshots')->where('id', $_POST['snapshotId'])->where('sid', $params['serverid'])->delete();
        } elseif (isset($_POST['download_snapshot'])) {
            logActivity('Teamspeak 3 client area action: Download snapshot, service id: ' . $params['serviceid'], $params["userid"]);
            header('Content-type: text/plain');
            header('Content-Disposition: attachment; filename=snapshot.txt');
            $row = Capsule::table('mod_teamspeak3_snapshots')->where('id', $_POST['snapshotId'])->where('sid', $params['serverid'])->first();
            $data = base64_decode($row->data);
            echo $data;
            die();
        }
        if (!$response->error->id) {
             header("Location: clientarea.php?action=productdetails&id={$params['serviceid']}&a=snapshot&success=1");
             die();
        } else {
             header("Location: clientarea.php?action=productdetails&id={$params['serviceid']}&a=token&error={$response->error->msg}");
             die();
        }

    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function teamspeak3_mban($params)
{
    try {
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }

        $server = explode(':', $params['serverip']);
        $port = $params['customfields']['Port'];
        $host = new \SimpleTs3\Model\Host();
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;
        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);
        if ($auth->error->id) {
            $values['vars']['tserror'] = $auth->error->msg;

            return $values;
        }
        $vServer = $host->getServerByPort($port);
        $ban = new \SimpleTs3\Model\Ban($vServer->virtualserver_id);
        $auth = $ban->login($params['serverusername'], $params['serverpassword']);

        if (isset($_POST['create_ban'])) {
             logActivity('Teamspeak 3 client area action: Create ban, service id: ' . $params['serviceid'], $params["userid"]);
            $response = $ban->add($_POST['bantype'], $_POST['bvalue'], 0, $_POST['breason']);
        } elseif (isset($_POST['delete_ban'])) {
             logActivity('Teamspeak 3 client area action: Delete ban, service id: ' . $params['serviceid'], $params["userid"]);
            $response = $ban->delete($_POST['banId']);
        }

        if (!$response->error->id) {
            header("Location: clientarea.php?action=productdetails&id={$params['serviceid']}&a=ban&success=1");
            die();
        } else {
            header("Location: clientarea.php?action=productdetails&id={$params['serviceid']}&a=token&error={$response->error->msg}");
            die();
        }

        return $result;
    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function teamspeak3_reinstall($params)
{
    try {
         logActivity('Teamspeak 3 client area action: Reinstall, service id: ' . $params['serviceid'], $params["userid"]);
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }
        $server = explode(':', $params['serverip']);

        $port = $params['customfields']['Port'];
        $host = new \SimpleTs3\Model\Host();
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;
        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);

        if ($auth->error->id) {
            return $auth->error->msg;
        }
        $sid = $host->getServerIdByPort($port);
        $vServer = $host->getServerByPort($port);
        if ($vServer) {
            $vServer->refresh();
        }
        $snap = base64_encode($vServer->createSnapshot());
        Capsule::table('mod_teamspeak3_snapshots')->insert(['sid' => $params['serverid'], 'port' => $port, 'data' => $snap,'sdate' => date('Y-m-d H:i:s')]);
        $response = $host->deleteServer($sid);

        if ($response->error->id) {
            return $response->error->msg;
        }
        // Check if fixed settings is set
        if( $params['configoption1'] == 'on' ){
            $slots = $params['configoption2'];
        }else{
            $slots = $params['configoptions']['Slots'];
        }

        $server = explode(':', $params['serverip']);
        $vServer = new \SimpleTs3\Model\Server();
        $vServer->virtualserver_maxclients = $slots;
        $vServer->virtualserver_name = $defaultName;
        $vServer->virtualserver_autostart = true;
        $vServer->virtualserver_hostbanner_url = $bannerUrl;
        $vServer->virtualserver_hostbanner_gfx_url = $bannerGfxUrl;
        $vServer->virtualserver_hostbanner_mode = 2;
        $vServer->virtualserver_hostbutton_url = $tooltipUrl;
        $vServer->virtualserver_hostbutton_gfx_url = $tooltipIcon;
        $vServer->virtualserver_hostbutton_tooltip = $tooltip;
        $vServer->virtualserver_hostmessage = $hostMessage;
        $vServer->virtualserver_hostmessage_mode = $hostMessageMode;
        $vServer->virtualserver_welcomemessage = $welcomeMessage;
        $vServer->virtualserver_port = $port;
        $vServer->virtualserver_download_quota = $dquota;
        $vServer->virtualserver_upload_quota = $uquota;
        // Teaspeak
        $vServer->virtualserver_music_bot_limit = 1;
        $sid = $host->createServer($vServer);

        if ($sid->error->id) {
            return $sid->error->msg;
        }
        $row = Capsule::table('tblcustomfields')->where('fieldname', 'Token')->where('relid', $params['pid'])->first();
        Capsule::table('tblcustomfieldsvalues')->where('fieldid', $row->id)->where('relid', $params['serviceid'])->update(['value' => $sid->data[0]['token']]);

        return 'success';
    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function teamspeak3_msettings($params)
{
    try {
         logActivity('Teamspeak 3 client area action: Update settings, service id: ' . $params['serviceid'], $params["userid"]);
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }

        $server = explode(':', $params['serverip']);
        $port = $params['customfields']['Port'];
        $host = new \SimpleTs3\Model\Host();
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;
        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);
        if ($auth->error->id) {
            $values['vars']['tserror'] = $auth->error->msg;

            return $values;
        }

        $vServer = $host->getServerByPort($port);
        $vServer->virtualserver_name = \SimpleTs3\Helpers\Strings::unescape($_POST['hostname']);
        $vServer->virtualserver_welcomemessage = \SimpleTs3\Helpers\Strings::unescape($_POST['wmessage']);
        $vServer->virtualserver_hostmessage_mode =  \SimpleTs3\Helpers\Strings::unescape($_POST['hmessagemode']);
        if ($_POST['jpassword']) {
            $vServer->virtualserver_password = \SimpleTs3\Helpers\Strings::unescape($_POST['jpassword']);
        } else {
            $vServer->virtualserver_password = \SimpleTs3\Helpers\Strings::unescape('');
        }

        $response = $vServer->update();
        if (!$response->error->id) {
            $successful = true;
        }

        if (!$response->error->id) {
            header("Location: clientarea.php?action=productdetails&id={$params['serviceid']}&a=settings&success=1");
            die();
        } else {
            header("Location: clientarea.php?action=productdetails&id={$params['serviceid']}&a=token&error={$response->error->msg}");
            die();
        }

    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function teamspeak3_start($params)
{
    try {
         logActivity('Teamspeak 3 client area action: Start, service id: ' . $params['serviceid'], $params["userid"]);
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }

        $server = explode(':', $params['serverip']);
        $port = $params['customfields']['Port'];

        $host = new \SimpleTs3\Model\Host();
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;
        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);
        if ($auth->error->id) {
            return $auth->error->msg;
        }
        $vServer = $host->getServerByPort($port);
        if (!$vServer) {
            return 'Server not found';
        }
        $response = $vServer->start();

        if (!$response->error->id) {
            $result = 'success';
        } else {
            $result = $response->error->msg;
        }

        return $result;
    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function teamspeak3_stop($params)
{
    try {
         logActivity('Teamspeak 3 client area action: Stop, service id: ' . $params['serviceid'], $params["userid"]);
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }
        $server = explode(':', $params['serverip']);
        $port = $params['customfields']['Port'];

        $host = new \SimpleTs3\Model\Host();
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;
        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);
        if ($auth->error->id) {
            return $auth->error->msg;
        }
        $vServer = $host->getServerByPort($port);
        if (!$vServer) {
            return 'Server not found';
        }

        $response = $vServer->stop();

        if (!$response->error->id) {
            $result = 'success';
        } else {
            $result = $response->error->msg;
        }

        return $result;
    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function teamspeak3_reset($params)
{
    try {
         logActivity('Teamspeak 3 client area action: Reset permissions, service id: ' . $params['serviceid'], $params["userid"]);
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }

        $server = explode(':', $params['serverip']);
        $port = $params['customfields']['Port'];

        $host = new \SimpleTs3\Model\Host();
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;
        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);
        if ($auth->error->id) {
            return $auth->error->msg;
        }
        $vServer = $host->getServerByPort($port);
        if (!$vServer) {
            return 'Server not found';
        }
        $response = $vServer->resetPermissions();
        if (!$response->error->id) {
            $result = 'success';
        } else {
            $result = $response->error->msg;
        }

        return $result;
    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function teamspeak3_tokens($params)
{
    try {
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }

        $values = array();
        $values['vars'] = array();
        $host = new \SimpleTs3\Model\Host();
        $port = $params['customfields']['Port'];
        $server = explode(':', $params['serverip']);
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;
        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);

        if ($auth->error->id || !$auth->error->msg == 'ok') {
            $values['vars']['tserror'] = $auth->error->msg;

            return $values;
        }

        $vServer = $host->getServerByPort($port);
        if ($vServer) {
            $vServer->refresh();
        }

        $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];

        if ($lang == 'default' || !$lang) {
            $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
            $lang = $row->value;
        }

        $json = json_decode(file_get_contents('modules/servers/teamspeak3/lang.json'));
        if (isset($json->$lang)) {
            $values['vars']['tlang'] = $json->$lang;
        } else {
            $values['vars']['tlang'] = $json->english;
        }
        $token = new \SimpleTs3\Model\Token($vServer->virtualserver_id);
        $auth = $token->login($params['serverusername'], $params['serverpassword']);
        $tokenList = $token->getList();
        if (!$tokenList->error->id) {
            $values['vars']['tokens'] = $tokenList->data;
        }
        $group = new \SimpleTs3\Model\Group($vServer->virtualserver_id, 0);
        $groups = $group->getGroupList($vServer->virtualserver_id);
        $values['vars']['groups'] = $groups->data;

        $values['templatefile'] = 'templates/tokens';

        return $values;
    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function teamspeak3_bans($params)
{
    try {
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }

        $values = array();
        $values['vars'] = array();
        $host = new \SimpleTs3\Model\Host();
        $port = $params['customfields']['Port'];
        $server = explode(':', $params['serverip']);
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;
        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);

        if ($auth->error->id || !$auth->error->msg == 'ok') {
            $values['vars']['tserror'] = $auth->error->msg;

            return $values;
        }

        $vServer = $host->getServerByPort($port);
        if ($vServer) {
            $vServer->refresh();
        }

        $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];

        if ($lang == 'default' || !$lang) {
            $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
            $lang = $row->value;
        }

        $json = json_decode(file_get_contents('modules/servers/teamspeak3/lang.json'));
        if (isset($json->$lang)) {
            $values['vars']['tlang'] = $json->$lang;
        } else {
            $values['vars']['tlang'] = $json->english;
        }

        $ban = new \SimpleTs3\Model\Ban($vServer->virtualserver_id);
        $bans = $ban->getList();
        $banArray = [];
        if (!$bans->error->id) {
            foreach ($bans->data as $ban) {
                $banArray[] = [
                    'id' => $ban['banid'], 
                    'ipv4' => str_replace('\\', '', $ban['ip']), 
                    'name' => $ban['name'], 
                    'uid' => $ban['uid'], 
                    'created' => date( "Y-m-d", $ban['created']) ,
                    'duration' => $ban['duration'],
                    'reason' => $ban['reason'],
                    'invokername' => $ban['invokername']
                ];
            }
        }
        $values['vars']['bans'] = $banArray;

        $values['templatefile'] = 'templates/bans';

        return $values;
    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function teamspeak3_snapshots($params)
{
    try {
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }

        $values = array();
        $values['vars'] = array();
        $host = new \SimpleTs3\Model\Host();
        $port = $params['customfields']['Port'];
        $server = explode(':', $params['serverip']);
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;
        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);

        if ($auth->error->id || !$auth->error->msg == 'ok') {
            $values['vars']['tserror'] = $auth->error->msg;

            return $values;
        }

        $vServer = $host->getServerByPort($port);
        if ($vServer) {
            $vServer->refresh();
        }

        $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];

        if ($lang == 'default' || !$lang) {
            $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
            $lang = $row->value;
        }

        $json = json_decode(file_get_contents('modules/servers/teamspeak3/lang.json'));
        if (isset($json->$lang)) {
            $values['vars']['tlang'] = $json->$lang;
        } else {
            $values['vars']['tlang'] = $json->english;
        }

        $snapshots = array();
        $rs = Capsule::table('mod_teamspeak3_snapshots')->where('port', $port)->where('sid', $params['serverid'])->get();
        foreach ($rs as $snapshot) {
            $snapshots[] = array('id' => $snapshot->id, 'date' => $snapshot->sdate);
        }
        $values['vars']['snapshots'] = $snapshots;
        $values['templatefile'] = 'templates/snapshots';

        return $values;
    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function teamspeak3_logs($params)
{
    try {
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }

        $values = array();
        $values['vars'] = array();
        $host = new \SimpleTs3\Model\Host();
        $port = $params['customfields']['Port'];
        $server = explode(':', $params['serverip']);
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;
        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);

        if ($auth->error->id || !$auth->error->msg == 'ok') {
            $values['vars']['tserror'] = $auth->error->msg;

            return $values;
        }

        $vServer = $host->getServerByPort($port);
        if ($vServer) {
            $vServer->refresh();
        }

        $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];

        if ($lang == 'default' || !$lang) {
            $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
            $lang = $row->value;
        }

        $json = json_decode(file_get_contents('modules/servers/teamspeak3/lang.json'));
        if (isset($json->$lang)) {
            $values['vars']['tlang'] = $json->$lang;
        } else {
            $values['vars']['tlang'] = $json->english;
        }

        $values['vars']['logs'] = $vServer->logView();
        $values['templatefile'] = 'templates/logs';

        return $values;
    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function teamspeak3_viewer($params)
{
    try {
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }
        $values = array();
        $values['vars'] = array();
        $host = new \SimpleTs3\Model\Host();
        $port = $params['customfields']['Port'];
        $server = explode(':', $params['serverip']);
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;
        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);

        if ($auth->error->id || !$auth->error->msg == 'ok') {
            $values['vars']['tserror'] = $auth->error->msg;

            return $values;
        }

        $vServer = $host->getServerByPort($port);
        if ($vServer) {
            $vServer->refresh();
        }

        $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];

        if ($lang == 'default' || !$lang) {
            $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
            $lang = $row->value;
        }

        $json = json_decode(file_get_contents('modules/servers/teamspeak3/lang.json'));
        if (isset($json->$lang)) {
            $values['vars']['tlang'] = $json->$lang;
        } else {
            $values['vars']['tlang'] = $json->english;
        }
        if ($_SERVER['REQUEST_SCHEME']) {
            $protocol = $_SERVER['REQUEST_SCHEME'].'://';
        } else {
            $protocol = 'http://';
        }
        $values['vars']['html_viewer_path'] = $protocol.$_SERVER['SERVER_NAME'].dirname($_SERVER['REQUEST_URI']).'/modules/servers/teamspeak3/';
        $values['vars']['html_viewer_file'] = 'viewer.php?sid='.$params['serviceid'];
        $values['templatefile'] = 'templates/viewer';

        return $values;
    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function teamspeak3_settings($params)
{
    try {
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }

        $values = array();
        $values['vars'] = array();
        $host = new \SimpleTs3\Model\Host();
        $port = $params['customfields']['Port'];
        $server = explode(':', $params['serverip']);
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $secured = $params['serversecure']?true:false;
        $secured = false;
        if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }
        $auth = $host->login($params['serverusername'], $params['serverpassword']);

        if ($auth->error->id || !$auth->error->msg == 'ok') {
            $values['vars']['tserror'] = $auth->error->msg;

            return $values;
        }

        $vServer = $host->getServerByPort($port);
        if ($vServer) {
            $vServer->refresh();
        }

        $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];

        if ($lang == 'default' || !$lang) {
            $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
            $lang = $row->value;
        }

        $json = json_decode(file_get_contents('modules/servers/teamspeak3/lang.json'));
        if (isset($json->$lang)) {
            $values['vars']['tlang'] = $json->$lang;
        } else {
            $values['vars']['tlang'] = $json->english;
        }
        $values['vars']['hostname'] = \SimpleTs3\Helpers\Strings::unescape($vServer->virtualserver_name);
        $values['vars']['wmessage'] = \SimpleTs3\Helpers\Strings::unescape($vServer->virtualserver_welcomemessage);
        $values['vars']['jpassword'] = $vServer->virtualserver_flag_password;
        $values['vars']['hmessagemode'] = \SimpleTs3\Helpers\Strings::unescape($vServer->virtualserver_hostmessage_mode);
        $values['templatefile'] = 'templates/settings';
    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }

    return $values;
}


function teamspeak3_addbot($params)
 {
     try {
        logActivity('Teamspeak 3 client area action: Add music bot, service id: ' . $params['serviceid'], $params["userid"]);
         $row = Capsule::table('mod_teamspeak_settings')->get();
         foreach ($row as $setting) {
             ${$setting->name} = $setting->value;
         }
         $values = [];
         $values['vars'] = [];
         $host = new \SimpleTs3\Model\Host();
         $port = $params['customfields']['Port'];
         $server = explode(':', $params['serverip']);
         $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
         $secured = $params['serversecure']?true:false;
         $secured = false;
         if( $secured){
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
         }else{
             \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
         }
         $auth = $host->login($params['serverusername'], $params['serverpassword']);

         if ($auth->error->id || !$auth->error->msg == 'ok') {
             $values['vars']['tserror'] = $auth->error->msg;

             return $values;
         }

         $vServer = $host->getServerByPort($port);
         if ($vServer) {
             $vServer->refresh();
         }
         $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];

         if ($lang == 'default' || !$lang) {
             $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
             $lang = $row->value;
         }

         $json = json_decode(file_get_contents('modules/servers/teamspeak3/lang.json'));
         if (isset($json->$lang)) {
             $values['vars']['tlang'] = $json->$lang;
         } else {
             $values['vars']['tlang'] = $json->english;
         }

         $musicBot = new \SimpleTs3\Model\TeaspeakMusicBot($vServer->virtualserver_id);
         $response = $musicBot->add(5);
         if ($response->error->id) {
             throw new \Exception($response->error->msg);
         }else{
             \WHMCS\Database\Capsule::table('mod_teamspeak3_musicbot')->insert(
                 [
                     'service_id' => $params['serviceid'],
                     'bot_id' => $response->data->bot_id
                 ]
             );
         }
         $values['vars']['debug'] = $response;
         $values['templatefile'] = 'templates/clientarea';

         return $values;
     } catch (Exception $e) {
         logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

         return $e->getMessage();
     }
 }

 function teamspeak3_deletebot($params)
  {
      try {
          logActivity('Teamspeak 3 client area action: Delete music bot, service id: ' . $params['serviceid'], $params["userid"]);
          $row = Capsule::table('mod_teamspeak_settings')->get();
          foreach ($row as $setting) {
              ${$setting->name} = $setting->value;
          }
          $values = array();
          $values['vars'] = array();
          $host = new \SimpleTs3\Model\Host();
          $port = $params['customfields']['Port'];
          $server = explode(':', $params['serverip']);
          $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
          $secured = $params['serversecure']?true:false;
          $secured = false;
          if( $secured){
              \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
          }else{
              \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
          }
          $auth = $host->login($params['serverusername'], $params['serverpassword']);

          if ($auth->error->id || !$auth->error->msg == 'ok') {
              $values['vars']['tserror'] = $auth->error->msg;

              return $values;
          }

          $vServer = $host->getServerByPort($port);
          if ($vServer) {
              $vServer->refresh();
          }
          $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];

          if ($lang == 'default' || !$lang) {
              $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
              $lang = $row->value;
          }

          $json = json_decode(file_get_contents('modules/servers/teamspeak3/lang.json'));
          if (isset($json->$lang)) {
              $values['vars']['tlang'] = $json->$lang;
          } else {
              $values['vars']['tlang'] = $json->english;
          }

          $musicBot = new \SimpleTs3\Model\TeaspeakMusicBot($vServer->virtualserver_id);
          $row = \WHMCS\Database\Capsule::table('mod_teamspeak3_musicbot')->where('service_id',$params['serviceid'])->first();
          $response = $musicBot->delete($row->bot_id);
          if ($response->error->id) {
              throw new \Exception($response->error->msg);
          }
          $values['templatefile'] = 'templates/clientarea';

          return $values;
      } catch (Exception $e) {
          logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());

          return $e->getMessage();
      }
}

function teamspeak3_AdminServicesTabFields(array $params)
{
    try {
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }
        if($enable_tsdns){
            if($tsdns){
                return array(
                     'TSDNS' => '<a class="btn btn-info" href="addonmodules.php?module=teamspeak3&action=listZones">Manage</a>'
                 );
            }else if($cloudflare){
                return array(
                    'TSDNS' => '<a class="btn btn-info" href="addonmodules.php?module=teamspeak3&action=listcloudflarezones">Manage</a>'
                );
            };
        }
        
        
    } catch (Exception $e) {
        logModuleCall(
            'teamspeak3',
            __FUNCTION__,
            $params,
            $e->getMessage()
        );

    }

    return array();
}


function teamspeak3_AdminServicesTabFieldsSave($params)
{
    try{
        $row = Capsule::table('mod_teamspeak_settings')->get();
        foreach ($row as $setting) {
            ${$setting->name} = $setting->value;
        }

    }catch( Exception $e){
        logModuleCall(
            'teamspeak3',
            __FUNCTION__,
            $params,
            $e->getMessage()
        );
        return array(
            'success' => false,
            'errorMsg' => $e->getMessage(),
        );
    }
}

/**
 * Test connection with the given server parameters.
 *
 * Allows an admin user to verify that an API connection can be
 * successfully made with the given configuration parameters for a
 * server.
 *
 * When defined in a module, a Test Connection button will appear
 * alongside the Server Type dropdown when adding or editing an
 * existing server.
 *
 * @param array $params common module parameters
 *
 * @see https://developers.whmcs.com/provisioning-modules/module-parameters/
 *
 * @return array
 */
function teamspeak3_TestConnection(array $params)
{
    try {
        $server = explode(':', $params['serverip']);
        $queryPort = isset($server[1]) && !$server[1]?$server[1]:$params['serverport'];
        $host = new \SimpleTs3\Model\Host();
        $secured = $params['serversecure']?true:false;
        //$secured = false;
        if( $secured){
            \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured,$params['serverusername'], $params['serverpassword']);
        }else{
            \SimpleTs3\Protocol\Tcp::init($server[0], $queryPort,$secured);
        }    
        $auth = $host->login($params['serverusername'], $params['serverpassword']);
        echo "OK";die();
        if (!$auth->data && !$auth->error) {
            $success = false;
            $errorMessage = 'Could not connect';
        } elseif ($auth->error->id) {
            $success = false;
            $errorMessage =  $auth->error->msg;
        } else {
            $errorMsg = '';
            $success = true;
        }
    } catch (Exception $e) {
        logModuleCall(
            'teamspeak3',
            __FUNCTION__,
            $params,
            $e->getMessage()
        );
        $success = false;
        $errorMessage = $e->getMessage();
    }
    return array(
        'success' => $success,
        'error' => $errorMessage,
    );
}

function teamspeak3_validate_license($licensekey, $localkey = "")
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

