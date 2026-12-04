<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"


if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

require_once 'lib/Leaseweb/Request.php';
require_once 'lib/Leaseweb/OperatingSystems.php';
require_once 'lib/Leaseweb/RescueImages.php';
require_once 'lib/Leaseweb/BareMetal.php';

if (!class_exists('\Whmcsmod\Leaseweb\License')) {
    require_once 'lib/Whmcsmod/License.php';
}

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Define module related meta data.
 *
 * Values returned here are used to determine module related abilities and
 * settings.
 *
 * @see http://docs.whmcs.com/Provisioning_Module_Meta_Data_Parameters
 *
 * @return array
 */
function wmleaseweb_MetaData()
{
    return array(
        'DisplayName' => 'Leaseweb',
        'APIVersion' => '1.1', // Use API Version 1.1
        'RequiresServer' => true, // Set true if module requires a server to work
        'DefaultNonSSLPort' => '1111', // Default Non-SSL Connection Port
        'DefaultSSLPort' => '1112', // Default SSL Connection Port
    );
}

function wmleaseweb_ConfigOptions()
{
    $configarray = array(
        'SSC Region' => array('Type' => 'dropdown', 'Options' => 'de,nl,us,sg,uk,hk,au,ca', 'Description' => 'Leaseweb account region'),
        'Bandwidth limit' => array('Type' => 'text', 'Size' => '15', 'Description' => 'Bandwidth limit to auto suspend the service (in Mega Bytes)'),
        'Enable IPMI' => ['Type' => 'yesno']
    );

    return $configarray;
}

function wmleaseweb_CreateAccount($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'license')->get();
        $results = \Whmcsmod\Leaseweb\License::validate($row[0]->value);
        if ($results != 1) {
            return $results;
        }

        $successful = true;
        if ($successful) {
            $RESULT = 'success';
        } else {
            $result = 'Error';
        }

        return $result;
    } catch (Exception $e) {
        logModuleCall('wmleaseweb', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function wmleaseweb_terminate($params){
    return 'success';
}


function wmleaseweb_SuspendAccount($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'license')->get();
        wmleaseweb_log('suspend', $params);
        $client = new \Leaseweb\BareMetal();
        $sid = $params['serveraccesshash'];
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwkey_'.$params['configoption1'])->first();
        $apiKey = htmlspecialchars_decode(trim($row->value));
        $client = new \Leaseweb\BareMetal();
        $client->setAuth($apiKey);
        $response = $client->setSwitchPort($sid, false);
        if (!isset($response->errorCode)) {
            $result = 'success';
        } else {
            $result = 'Error: '.$response->errorMessage;
        }

        return $result;
    } catch (Exception $e) {
        logModuleCall('wmleaseweb', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function wmleaseweb_UnsuspendAccount($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'license')->get();
        wmleaseweb_log('unsuspend', $params);
        $client = new \Leaseweb\BareMetal();
        $sid = $params['serveraccesshash'];
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwkey_'.$params['configoption1'])->first();
        $apiKey = htmlspecialchars_decode(trim($row->value));
        $client = new \Leaseweb\BareMetal();
        $client->setAuth($apiKey);
        $response = $client->setSwitchPort($sid, true);
        if (!isset($response->errorCode)) {
            $result = 'success';
        } else {
            $result = 'Error: '.$response->errorMessage;
        }

        return $result;
    } catch (Exception $e) {
        logModuleCall('wmleaseweb', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function wmleaseweb_ClientArea($params)
{
    try {
        $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];
        if ($lang == 'default' || !$lang) {
            $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
            $lang = $row->value;
        }
        $path =  dirname(__FILE__) . "/lang/{$lang}.php";
        if( file_exists( $path ) ){
            require $path;
        }else{
            require dirname(__FILE__) . "/lang/english.php";
        }

        $values = [];
        $values['templatefile'] = 'templates/general';
        if (isset($_POST['ma'])) {
            switch ($_POST['ma']) {
            case 'rdns':
               wmleaseweb_rdnssave($params);
               break;
            case 'reinstall':
               wmleaseweb_reinstallset($params);
               break;
            case 'rescue':
               wmleaseweb_rescueset($params);
               break;
        }
        }

        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'license')->get();
        $results = \Whmcsmod\Leaseweb\License::validate($row[0]->value);
        if ($results != 1) {
            $values['vars']['le'] = $results;
            return $values;
        } else {
            $values['vars']['le'] = 1;
        }
        if (!isset($_GET['a'])) {
            $client = new \Leaseweb\BareMetal();
            $sid = $params['serveraccesshash'];
            $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwkey_'.$params['configoption1'])->get();
            $apiKey = htmlspecialchars_decode(trim($row[0]->value));
            $ipmi = $params['configoption3']?true:false;
            $client = new \Leaseweb\BareMetal();
            $client->setAuth($apiKey);
            $status = $client->getInstallStatus($sid);
            $values['vars']['state'] = $status->installationStatus->description;
            $server = $client->getServer($sid);

            $request = json_decode( $client->getCredentials($sid) );
            if( $request->type == 'OPERATING_SYSTEM' ){
                $rootPassword = $request->password;
            }else{
                $rootPassword = '';
            }
            $jobs = $client->getJobsByServerId($server->id);
            $values['vars']['server'] = $server;
            $values['vars']['rootPassword'] = $rootPassword;
            $values['vars']['processor'] = $server->specs->cpu->type;
            $values['vars']['memory'] = $server->specs->ram->size . ' ' . $server->specs->ram->unit;
            $values['vars']['hardDisk'] = $server->specs->hdd[0]->size . ' ' . $server->specs->hdd[0]->unit . ' x' . $server->specs->hdd[0]->amount;
            $values['vars']['ipmi'] = $ipmi;
            $values['vars']['jobs'] = $jobs->jobs;
            $values['vars']['lang'] = $_LANG;

        }

        return $values;
    } catch (Exception $e) {
        logModuleCall('wmleaseweb', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function wmleaseweb_AdminLink($params)
{
    return '';
}

function wmleaseweb_LoginLink($params)
{
    return '';
}

function wmleaseweb_reboot($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'license')->get();
        $results = \Whmcsmod\Leaseweb\License::validate($row[0]->value);
        if ($results != 1) {
            return $results;
        }
        $client = new \Leaseweb\BareMetal();
        $sid = $params['serveraccesshash'];
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwkey_'.$params['configoption1'])->get();
        $apiKey = htmlspecialchars_decode(trim($row[0]->value));
        $client = new \Leaseweb\BareMetal();
        $client->setAuth($apiKey);
        wmleaseweb_log('reboot', $params);
        $response = $client->reboot($sid);
        if (isset($response->errorCode)) {
            throw new \Exception($response->errorMessage);
        }
        return 'success';
    } catch (Exception $e) {
        logModuleCall('wmleaseweb', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function wmleaseweb_rescueset($params)
{
    try {
        wmleaseweb_log('rescue', $params);
        $sid = $params['serveraccesshash'];
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwkey_'.$params['configoption1'])->get();
        $apiKey = htmlspecialchars_decode(trim($row[0]->value));
        $client = new \Leaseweb\BareMetal();
        $client->setAuth($apiKey);
        $sshKeys = isset( $_POST['ssh-keys'])?$_POST['ssh-keys']:'';
        $response = $client->setRescueMode($sid, $_POST['rescueOs'],$sshKeys);
        if (isset($response->errorCode)) {
            throw new \Exception($response->errorMessage);
        }
        return 'success';
    } catch (Exception $e) {
        logModuleCall('wmleaseweb', __FUNCTION__, $params, $e->getMessage());
        return $e->getMessage();
    }
}

function wmleaseweb_reinstallset($params)
{
    try {
        wmleaseweb_log('reinstall', $params);
        $client = new \Leaseweb\BareMetal();
        $sid = $params['serveraccesshash'];
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwkey_'.$params['configoption1'])->get();
        $apiKey = htmlspecialchars_decode(trim($row[0]->value));
        $client = new \Leaseweb\BareMetal();
        $client->setAuth($apiKey);
        $response = $client->install($sid, $_POST);
        logModuleCall('wmleaseweb', __FUNCTION__, $params, serialize($response));
        if (!isset($response->errorCode)) {
        } else {
            throw new \Exception( $response->errorMessage );
        }

        return 'success';
    } catch (Exception $e) {
        logModuleCall('wmleaseweb', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function wmleaseweb_ClientAreaCustomButtonArray($params)
{
    try {
        $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];
        if ($lang == 'default' || !$lang) {
            $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
            $lang = $row->value;
        }
        $path =  dirname(__FILE__) . "/lang/{$lang}.php";
        if( file_exists( $path ) ){
            require $path;
        }else{
            require dirname(__FILE__) . "/lang/english.php";
        }
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'license')->get();
        $results = \Whmcsmod\Leaseweb\License::validate($row[0]->value);
        if ($results != 1) {
            return $results;
        }

        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwreinstall')->first();
        $reinstall = ($row->value) ? false : true;
        $buttonarray = [
            $_LANG['sidebar']['credentials'] => 'credentials',
            $_LANG['sidebar']['reboot'] => 'reboot',
            $_LANG['sidebar']['network'] => 'network',
            $_LANG['sidebar']['rdns'] => 'rdns',
            $_LANG['sidebar']['rescue_mode'] => 'rescue',
        ];
        if ($reinstall) {
            $buttonarray[$_LANG['sidebar']['reinstall']] = 'reinstall';
        }
        if( $params['configoption3'] ){
            $buttonarray[$_LANG['sidebar']['ipmi']] = 'ipmi';
        }
        return $buttonarray;
    } catch (Exception $e) {
        logModuleCall('wmleaseweb', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function wmleaseweb_AdminCustomButtonArray()
{
    $buttonarray = array(
        'Reboot' => 'reboot',
    );

    return $buttonarray;
}

function wmleaseweb_ipmi( $params ){
    try{
        $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];
         if ($lang == 'default' || !$lang) {
             $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
             $lang = $row->value;
         }

         $path =  dirname(__FILE__) . "/lang/{$lang}.php";
         if( file_exists( $path ) ){
             require $path;
         }else{
             require dirname(__FILE__) . "/lang/english.php";
         }

        $vars = [];
        $client = new \Leaseweb\BareMetal();
        $sid = $params['serveraccesshash'];
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwkey_'.$params['configoption1'])->get();
        $apiKey = htmlspecialchars_decode(trim($row[0]->value));
        $client = new \Leaseweb\BareMetal();
        $client->setAuth($apiKey);
        $server = $client->getServer($sid);
        $values['vars']['server'] = $server;
        $values['templatefile'] = 'templates/ipmi';
        $values['vars']['lang'] = $_LANG;
        return $values;

    } catch (Exception $e) {
        logModuleCall('wmleaseweb', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}


function wmleaseweb_rdnssave($params)
{
    try {
        $nulled = isset( $_POST['nulled'])?1:0;
        wmleaseweb_log('rdns', $params);
        $client = new \Leaseweb\BareMetal();
        $sid = $params['serveraccesshash'];
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwkey_'.$params['configoption1'])->get();
        $apiKey = htmlspecialchars_decode(trim($row[0]->value));
        $client = new \Leaseweb\BareMetal();
        $client->setAuth($apiKey);
        $response = $client->setIp($sid, $_POST['ipv4'], $_POST['rdns']);
        if (isset($response->errorCode)) {
            throw new \Exception($response->errorMessage);
        }

        if( $nulled ){
            $response = $client->nullIp($sid, $_POST['ipv4']);
        }else{
            $response = $client->unnullIp($sid, $_POST['ipv4']);
        }

        return 'success';
    } catch (\Exception $e) {
        logModuleCall('wmleaseweb', __FUNCTION__, $params, $e->getMessage());
        return $e->getMessage();
    }
}

function wmleaseweb_AdminServicesTabFields($params)
{
    try {
        $row = Capsule::table('tblhosting')->where('id', $params['serviceid'])->first();
        $dueDate = $row->nextduedate;
        $dueDate_array = explode('-', $dueDate);
        $from =  date("Y-m-d\TH:i:s.000\Z", strtotime(date("Y-m-01")));
        $to = date("Y-m-d\TH:i:s.000\Z", strtotime(date("Y-" . date('m')  . "-t")));
        $oneMonthAgo = new DateTime('1 month ago');
        $lastMonthFrom = $oneMonthAgo->format("Y-m-01\T00:00:00\Z");
        $lastMonthTo = $oneMonthAgo->format("Y-m-t\T23:59:59\Z");
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'license')->get();
        $results = \Whmcsmod\Leaseweb\License::validate($row[0]->value);
        if ($results != 1) {
            $values['vars']['le'] = $results;
            return;
        }
        $client = new \Leaseweb\BareMetal();
        $sid = $params['serveraccesshash'];
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwkey_'.$params['configoption1'])->get();
        $apiKey = htmlspecialchars_decode(trim($row[0]->value));
        $client = new \Leaseweb\BareMetal();
        $client->setAuth($apiKey);
        // Optional fields
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'display_hardware')->get();
        $displayHardware = htmlspecialchars_decode(trim($row[0]->value));
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'display_rdns')->get();
        $displayRdns = htmlspecialchars_decode(trim($row[0]->value));
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'display_rescue')->get();
        $displayRescue = htmlspecialchars_decode(trim($row[0]->value));
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'display_switch')->get();
        $displaySwitch = htmlspecialchars_decode(trim($row[0]->value));
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'display_password')->get();
        $displayPassword = htmlspecialchars_decode(trim($row[0]->value));
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'display_bandwidth')->get();
        $displayBandwidth = htmlspecialchars_decode(trim($row[0]->value));


        $rescueImages = new \Leaseweb\RescueImages();
        $rescueImages->setAuth($apiKey);
        $operatingSystems = new \Leaseweb\OperatingSystems();
        $operatingSystems->setAuth($apiKey);
        $fieldsArray = array();
        if ($displayHardware) {
            $server = $client->getServer($sid, 1, 1);
            $fieldsArray['Hard disks'] = "{$server->specs->hdd[0]->size} {$server->specs->hdd[0]->unit} {$server->specs->hdd[0]->type} x {$server->specs->hdd[0]->amount}";
            $fieldsArray['Memory'] = "{$server->specs->ram->size} {$server->specs->ram->unit}";
            $fieldsArray['Processor type'] = $server->specs->cpu->type;
        }
        if ($displayRescue) {
            $rescueOs = $rescueImages->getImagesList();
            $rescueOsList = '';
            $reinstallOs = $operatingSystems->getImagesList();
            $reinstallOsList = '';
            foreach ($reinstallOs->operatingSystems as $v) {
                $reinstallOsList .= '<option value='.$v->id.'>'.$v->name.'</option>';
            }
            foreach ($rescueOs->rescueImages as $v) {
                $rescueOsList .= '<option value='.$v->id.'>'.$v->name.'</option>';
            }
            $fieldsArray['Rescue OS'] = '<select name="rescueOs">'.$rescueOsList.'</select> <input name="act" type="submit" value="Rescue">';
            $fieldsArray['Reinstall OS'] = '<select name="reinstallOs">'.$reinstallOsList.'</select> <input name="act" type="submit" value="Reinstall">';
        }
        if ($displaySwitch) {
            $switchStatus = $client->getSwitchPort($sid);
            $fieldsArray['Switch port status'] = $switchStatus->networkInterfaces[0]->status;
        }
        if ($displayPassword) {
            $rootPassword = '';
            $passwords =  json_decode( $client->getRootPassword($sid) );
            $rootPassword = $passwords->password;
            $passwords =  json_decode( $client->getRescuePassword($sid) );
            $rescuePassword = $passwords->password;
            $fieldsArray['Root password'] = $rootPassword;
            $fieldsArray['Rescue password'] = $rescuePassword;
            
        }
        if ($displayBandwidth) {
            $bandwidthCurrentMonth = json_encode( $client->getDataTraffic($sid, $from, $to) );
            $bandwidthLastMonth = json_encode( $client->getDataTraffic($sid, $lastMonthFrom,$lastMonthTo) );
            $fieldsArray ['Current bandwith usage'] = "
                <script type='text/javascript' src='https://www.gstatic.com/charts/loader.js'></script>
                <script type='text/javascript' src='../modules/servers/wmleaseweb/js/app.js?t=2'></script>
                <script type='text/javascript'>
                    google.charts.load('current', {'packages':['corechart']});
                    google.charts.setOnLoadCallback(drawCharts);
                    currentMonth = {$bandwidthCurrentMonth};
                    lastMonth = {$bandwidthLastMonth};
                </script>
                <div id='chart-current-month' style='width:600px;'></div>
            ";
            $fieldsArray ['Last month bandwith usage'] = "<div id='chart-last-month' style='width:600px;'></div>";
        }

        if ($displayRdns) {
            $ips = $client->getIps($sid);
            $selectbox = '';

            foreach ($ips->ips as $v) {
                if( $v->networkType == 'PUBLIC' ){
                    $nulled = $v->nullRouted?'NULLED':'';
                    $ipArray = explode('/',$v->ip);
                    $selectbox .= "<option value='{$ipArray[0]}'>{$ipArray[0]}({$v->reverseLookup}) {$nulled}</option>";
                }
            }
            $fieldsArray['Reverse DNS'] = '<select name="ipv4">'.$selectbox.'</select><input type="text" name="rdns">&nbsp;Null route<input type="checkbox" name="nulled">&nbsp;<input name="act" type="submit" value="Update">';
        }

        return $fieldsArray;
    } catch (Exception $e) {
        return [];
    }
}

function wmleaseweb_AdminServicesTabFieldsSave($params)
{
    switch ($_POST['act']) {
        case 'Rescue':
            wmleaseweb_rescueset($params);
            break;
        case 'Reinstall':
            wmleaseweb_reinstallset($params);
            break;
        case 'Update':
            wmleaseweb_rdnssave($params);
            break;
        default:
            break;
    }
}

function wmleaseweb_UsageUpdate($params)
{
    try {
        $client = new \Leaseweb\BareMetal();
        $sid = $params['serveraccesshash'];
        $serverid = $params['serverid'];
        $serverPackId = $params['serveraccesshash'];
        $services = Capsule::table('tblhosting')->where('server', $serverid)->where('domainstatus','Active')->get();

        foreach( $services as $service ){
            $dueDate = $service->nextduedate;
            $dueDate_array = explode('-', $dueDate);
            $uid = $service->userid;
            $serviceId = $service->id;
            $row = Capsule::table('tblproducts')->where('id', $service->packageid)->first();
            $bdLimit = (int) $row->configoption2;
            $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwkey_'.$row->configoption1)->first();
            $apiKey = htmlspecialchars_decode(trim($row->value));
            $client = new \Leaseweb\BareMetal();
            $client->setAuth($apiKey);
            $notification = Capsule::table('tbladdonmodules')->where('module','wmleaseweb')->where('setting','enotification')->first();
            $notificationLimit = $notification->value;

            if ((int) $dueDate_array[2] < (int) date('d')) {
                $from =  date("Y-m-d\TH:i:s.000\Z", strtotime(date("Y-m-{$dueDate_array[2]}")));
                $to = date("Y-m-d\TH:i:s.000\Z", strtotime("+1 months",strtotime($from)));
            } else {
                $to =  date("Y-m-d\TH:i:s.000\Z", strtotime(date("Y-m-{$dueDate_array[2]}")));
                $from =  date("Y-m-d\TH:i:s.000\Z", strtotime("-1 months",strtotime($to)));
            }
 
            $bandwidth = $client->getDataTraffic($sid, $from, $to);
            $upload = 0;
            $download = 0;
            foreach($bandwidth->metrics->UP_PUBLIC->values as $metric){
                $upload += $metric->value;
            }

            foreach($bandwidth->metrics->DOWN_PUBLIC->values as $metric){
                $download += $metric->value;
            }

            $bdUsed = ( $download  ) / 1000000;

            update_query('tblhosting', array(
               'bwusage' => $bdUsed,
                'bwlimit' => $bdLimit,
                'lastupdate' => 'now()',
            ), array('server' => $serverid));

            $quota = round($bdUsed / $bdLimit);
            $row = Capsule::table('tbladmins')->where('disabled', 0)->first();
            $admin = $row->username;
            if ($quota >= $notificationLimit) {
                $command = 'sendemail';
                $values['messagename'] = 'leaseweb quota limit';
                $values['id'] = $uid;
                $results = localAPI($command, $values, $admin);
            }
            if($bdUsed > $bdLimit) {
                $command = 'modulesuspend';
                $values = array('accountid' => $serviceId, 'suspendreason' => 'Bandwidth overusage');
                $apicall = localAPI($command, $values, $admin);
            }
        }
    } catch (Exception $e) {
        logModuleCall('wmleaseweb', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function wmleaseweb_log($action, $params, $response = '')
{
    try {
        $ipaddress = '';
        if ($_SERVER['HTTP_CLIENT_IP']) {
            $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
        } elseif ($_SERVER['HTTP_X_FORWARDED_FOR']) {
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif ($_SERVER['HTTP_X_FORWARDED']) {
            $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
        } elseif ($_SERVER['HTTP_FORWARDED_FOR']) {
            $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
        } elseif ($_SERVER['HTTP_FORWARDED']) {
            $ipaddress = $_SERVER['HTTP_FORWARDED'];
        } elseif ($_SERVER['REMOTE_ADDR']) {
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        } else {
            $ipaddress = 'UNKNOWN';
        }

        logModuleCall('wmleaseweb', $action, 'service id:'.$params['serviceid'].' From: '.$ipaddress, $response, '', '');
    } catch (Exception $e) {
        logModuleCall('wmleaseweb', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function wmleaseweb_network($params)
{
    try {
        $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];
        if ($lang == 'default' || !$lang) {
            $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
            $lang = $row->value;
        }

        $path =  dirname(__FILE__) . "/lang/{$lang}.php";
        if( file_exists( $path ) ){
            require $path;
        }else{
            require dirname(__FILE__) . "/lang/english.php";
        }


        $values = [];
        $row = Capsule::table('tblhosting')->where('id', $params['serviceid'])->first();
        $dueDate = $row->nextduedate;
        $dueDate_array = explode('-', $dueDate);
        $from =  date("Y-m-d\TH:i:s.000\Z", strtotime(date("Y-m-01")));
        $previousMonhtDays = date("t", mktime(0,0,0, date("n") - 1));
        $to = date("Y-m-d\TH:i:s.000\Z", strtotime(date("Y-" . date('m')  . "-" . $previousMonhtDays)));
        $client = new \Leaseweb\BareMetal();
        $sid = $params['serveraccesshash'];
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwkey_'.$params['configoption1'])->first();
        $apiKey = htmlspecialchars_decode(trim($row->value));
        $client = new \Leaseweb\BareMetal();
        $client->setAuth($apiKey);
        $previousMonhtDays = date("t", mktime(0,0,0, date("n") - 1));
        $lastFrom =  date("Y-m-d\TH:i:s.000\Z", strtotime(date("Y-m-01")));
        $lastTo = date("Y-m-d\TH:i:s.000\Z", strtotime(date("Y-" . date('m')  . "-" . $previousMonhtDays)));
        $oneMonthAgo = new DateTime('1 month ago');
        $lastMonthFrom = $oneMonthAgo->format("Y-m-01\T00:00:00\Z");
        $lastMonthTo = $oneMonthAgo->format("Y-m-t\T23:59:59\Z");

        $bandwidthCurentMonth = $client->getDataTraffic($sid, $from, $to);
        $bandwidthLastMonth = $client->getDataTraffic($sid, $lastMonthFrom,$lastMonthTo);
        $values['vars']['bandwidthCurrentMonth'] = json_encode( $bandwidthCurentMonth );
        $values['vars']['bandwidthLastMonth'] = json_encode( $bandwidthLastMonth );
        $values['templatefile'] = 'templates/network';
        $values['vars']['lang'] = $_LANG;

        return $values;
    } catch (Exception $e) {
        logModuleCall('wmleaseweb', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function wmleaseweb_rdns($params)
{
    try {
        $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];
         if ($lang == 'default' || !$lang) {
             $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
             $lang = $row->value;
         }

         $path =  dirname(__FILE__) . "/lang/{$lang}.php";
         if( file_exists( $path ) ){
             require $path;
         }else{
             require dirname(__FILE__) . "/lang/english.php";
         }

        $values = array();
        $client = new \Leaseweb\BareMetal();
        $sid = $params['serveraccesshash'];
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwkey_'.$params['configoption1'])->first();
        $apiKey = htmlspecialchars_decode(trim($row->value));
        $client = new \Leaseweb\BareMetal();
        $client->setAuth($apiKey);
        $ipsList = $client->getIps($sid);
        if( isset( $ipsList->errorCode ) && $ipsList->errorCode ){
            throw new \Exception($ipsList->errorMessage);
        }
        foreach( $ipsList->ips as $k => $v ){
            $ipArray = explode( '/',$v->ip);
            $ipsList->ips[$k]->ip = $ipArray[0];
        }
        $values['vars']['ips'] = $ipsList->ips;
        $values['templatefile'] = 'templates/rdns';
        $values['vars']['lang'] = $_LANG;

        return $values;
    } catch (Exception $e) {
        logModuleCall('wmleaseweb', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function wmleaseweb_rescue($params)
{
    try {
        $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];
         if ($lang == 'default' || !$lang) {
             $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
             $lang = $row->value;
         }

         $path =  dirname(__FILE__) . "/lang/{$lang}.php";
         if( file_exists( $path ) ){
             require $path;
         }else{
             require dirname(__FILE__) . "/lang/english.php";
         }
        $serverPackId = $params['serveraccesshash'];
        $values = array();
        $client = new \Leaseweb\BareMetal();
        $sid = $params['serveraccesshash'];
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwkey_'.$params['configoption1'])->first();
        $apiKey = htmlspecialchars_decode(trim($row->value));
        $client = new \Leaseweb\BareMetal();
        $client->setAuth($apiKey);
        $rescueImages = new \Leaseweb\RescueImages();
        $rescueImages->setAuth($apiKey);
        $passwords = json_decode( $client->getRescuePassword($sid) );
        $values['vars']['credentials'] = $passwords;
        $rimages = $rescueImages->getImagesList();
        $values['vars']['rescueImages'] = $rimages->rescueImages;
        $values['templatefile'] = 'templates/rescue';
        $values['vars']['lang'] = $_LANG;
        return $values;
    } catch (Exception $e) {
        logModuleCall('wmleaseweb', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function wmleaseweb_reinstall($params)
{
    try {
        $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];
         if ($lang == 'default' || !$lang) {
             $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
             $lang = $row->value;
         }

         $path =  dirname(__FILE__) . "/lang/{$lang}.php";
         if( file_exists( $path ) ){
             require $path;
         }else{
             require dirname(__FILE__) . "/lang/english.php";
         }

        $serverPackId = $params['serveraccesshash'];
        $values = array();
        $client = new \Leaseweb\BareMetal();
        $sid = $params['serveraccesshash'];
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwkey_'.$params['configoption1'])->first();
        $apiKey = htmlspecialchars_decode(trim($row->value));
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwwtemplate')->first();
        $useWinTemplates = ($row->value) ? false : true;
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwreinstall')->first();
        $reinstall = ($row->value) ? false : true;
        $client = new \Leaseweb\BareMetal();
        $client->setAuth($apiKey);
        $operatingSystems = new \Leaseweb\OperatingSystems();
        $operatingSystems->setAuth($apiKey);
        $oslist = $operatingSystems->getImagesList();
        $oses = [];
        foreach ($oslist->operatingSystems as $os) {
            $pattern = '/^Windows.*$/';
            if ($useWinTemplates) {
                $oses[] = array(
                'id' => $os->id,
                'name' => $os->name,
            );
            } else {
                if (!preg_match($pattern, $os->name)) {
                    $oses[] = array(
                    'id' => $os->id,
                    'name' => $os->name,
                );
                }
            }
        }
        $values['vars']['allowreinstall'] = $reinstall;
        $values['vars']['osList'] = $oses;
        $values['templatefile'] = 'templates/reinstall';
        $values['vars']['lang'] = $_LANG;

        return $values;
    } catch (Exception $e) {
        logModuleCall('wmleaseweb', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function wmleaseweb_credentials($params)
 {
     try {
         $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];
         if ($lang == 'default' || !$lang) {
             $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
             $lang = $row->value;
         }
         $path =  dirname(__FILE__) . "/lang/{$lang}.php";
         if( file_exists( $path ) ){
             require $path;
         }else{
             require dirname(__FILE__) . "/lang/english.php";
         }
         $values = array();
         $client = new \Leaseweb\BareMetal();
         $sid = $params['serveraccesshash'];
         $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwkey_'.$params['configoption1'])->first();
         $apiKey = htmlspecialchars_decode(trim($row->value));
         $client = new \Leaseweb\BareMetal();
         $client->setAuth($apiKey);
         $credentials = [];
         $root =  json_decode( $client->getRootPassword($sid) );
         if( $root->errorCode ){
             throw new \Exception($root->errorMessage);
         }
         $credentials[] = $root;
         $rescue =  json_decode( $client->getRescuePassword($sid) );
         $credentials[] = $rescue;
         $remote =  json_decode( $client->getRemotePassword($sid) );
         $credentials[] = $remote;
         $values['vars']['credentials'] = $credentials;
         $values['templatefile'] = 'templates/credentials';
         $values['vars']['lang'] = $_LANG;

         return $values;
     } catch (Exception $e) {
         logModuleCall('wmleaseweb', __FUNCTION__, $params, $e->getMessage());
         return $e->getMessage();
     }
 }

