<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"

require_once 'lib/onlinenet/Transport.php';
require_once 'lib/onlinenet/Server.php';
require_once 'lib/onlinenet/Abuse.php';
require_once 'lib/onlinenet/Network.php';
require_once 'lib/onlinenet/Storage.php';
require_once 'lib/onlinenet/User.php';
require_once 'lib/onlinenet/Dedibox.php';

if (!class_exists('\Onlinenet\License')) {
    require_once 'lib/Whmcsmod/License.php';
}

use Illuminate\Database\Capsule\Manager as Capsule;

function onlinenet_ConfigOptions()
{
   try{
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $options = [0 => 'None'];
        $client = new Onlinenet_Dedibox($onkey);
        $request = $client->getPlans();
        foreach($request as $k => $dedicatedType){
            $dedicatedType = (array) $dedicatedType;
            foreach( $dedicatedType as $dk => $dv){
                $options[$dv->id] = $dk;
            }
        }
    }catch(Exception $e){
    }

    $configarray = [
        "IPMI" => array("Type" => "yesno", "Description" => "IPMI (Intelligent Platform Management Interface) enabled."),
        "Hardware RAID" => array("Type" => "yesno", "Description" => "Allow your customers to manage the hardware raid configuration"),
        'Plan' => [
            'Type' => 'dropdown',
            'Options' => $options,
            'Description' => 'Select a plan for automatic ordering'
        ],
        'Datacenter' => [
             'Type' => 'dropdown',
             'Options' => [
                 'FR' => 'France',
                 'NL' => 'Netherland'
             ],
         ],
    ];

    return $configarray;
}

function onlinenet_bmc($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $values = ['vars'];
        $results = \Whmcsmod\Onlinenet\License::validate($license);

        if ($results != 1) {
            $values['vars']['le'] = $results;
        } else {
            $values['vars']['le'] = 1;
        }

        $client = new Onlinenet_Server($onkey);
        $serverId = $params['serveraccesshash'];
        $values['vars']['packId'] = $serverId;
        $serverInfo = $client->getServerInfo($serverId);
        $bmcInfo = $client->getBmcInfo($serverId);
        if ( isset( $bmcInfo->status ) && ( $bmcInfo->status  != 'ACTIVE' ) ) {
            $bmcInfo = false;
        }

        $values['vars']['bmc'] = $bmcInfo;
        $values['vars']['server'] = $serverInfo;
        $values['vars']['bmc'] = $bmcInfo;
        $values['templatefile'] = '/templates/bmc';

        return $values;
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        return $e->getMessage();
    }
}

function onlinenet_network($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $results = \Whmcsmod\Onlinenet\License::validate($license);
        if ($results != 1) {
            $values['vars']['le'] = $results;
        } else {
            $values['vars']['le'] = 1;
        }
        $client = new Onlinenet_Server($onkey);
        $serverId = $params['serveraccesshash'];
        $values['vars']['packId'] = $serverId;
        $serverInfo = $client->getServerInfo($serverId);
        $ips = array();
        if (is_array($serverInfo->ip)) {
            foreach ($serverInfo->ip as $ip) {
                $ips[] = array(
                    'ipv4' => trim($ip->address."\n"),
                    'rdns' => trim($ip->reverse."\n"),
                    'mac' => trim($ip->mac."\n"),
                );
            }
        }
        $values = array();
        $values['vars']['ips'] = $ips;
        $values['templatefile'] = '/templates/network';

        return $values;
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        return $e->getMessage();
    }
}

function onlinenet_UnsuspendAccount($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }

        $request = onlinenet_unrescue($params);
        if ($request) {
            return $request;
        } else {
            return 'success';
        }
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        return $e->getMessage();
    }
}

function onlinenet_SuspendAccount($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $client = new Onlinenet_Server($onkey);
        $serverId = $params['serveraccesshash'];
        $rescueOs = $client->getRescueImages($serverId);
        $params['rescueOs'] = $rescueOs[0];
        $request = onlinenet_rescueset($params);
        if ($request) {
            return $request;
        } else {
            return 'success';
        }
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        return $e->getMessage();
    }
}

function onlinenet_ClientArea($params)
{
    try {
        $values = [];
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $backup = isset( $params['configoptions'][$backupOptionName] )?true:false;
        $error = false;
        $success = false;
        if (isset($_POST['ma'])) {
            switch ($_POST['ma']) {
                case 'editRdns':
                    $response = onlinenet_networkset($params);
                    break;
                case 'unrescue':
                    onlinenet_rescueset($params);
                    break;
                case 'rescue':
                    $response = onlinenet_rescueset($params);
                    break;
                case 'editBackup':
                    $response = onlinenet_backupset($params);
                    break;
                case 'BMC':
                    $response = onlinenet_bmcset($params);
                    break;
                case 'reinstall':
                    $response = onlinenet_reinstallset($params);
                    break;
                case 'raid':
                    $response = onlinenet_raidset($params);
                    break;
            }
            if ($response) {
                $error = $response;
            } else {
                $success = true;
            }
        }

        $results = \Whmcsmod\Onlinenet\License::validate($license);
        if ($results != 1) {
            $values['vars']['le'] = $results;
            $values['vars']['error'] = $results;
            $values['templatefile'] = '/templates/error';
            return $values;
        } else {
            $values['vars']['le'] = 1;
        }
        $client = new Onlinenet_Server($onkey);
        $serverId = $params['serveraccesshash'];
        $values['vars']['packId'] = $serverId;
        $serverInfo = $client->getServerInfo($serverId);
        if (isset($serverInfo->error)) {
            $values['vars']['error'] = $serverInfo->error;
            $values['templatefile'] = 'templates/error';
            return $values;
        }
        $values['vars']['hostname'] = $serverInfo->hostname;
        $values['vars']['os'] = $serverInfo->os->name.' '.$serverInfo->os->version;
        $values['vars']['power'] = $serverInfo->power;
        $values['vars']['mode'] = $serverInfo->boot_mode;
        $ips = array();
        if (is_array($serverInfo->ip)) {
            foreach ($serverInfo->ip as $ip) {
                $ips[] = array(
                    'ipv4' => trim($ip->address."\n"),
                    'rdns' => trim($ip->reverse."\n"),
                    'mac' => trim($ip->mac."\n"),
                );
            }
        }
        $values['vars']['ips'] = $ips;
        $values['vars']['error'] = $error;
        $values['vars']['success'] = $success;
        $values['vars']['backup'] = $backup;
        $values['vars']['ipmi'] = $params['configoption1'];
        $values['vars']['serverinfo'] = $serverInfo;
        $values['templatefile'] = '/templates/general';
        $raid = $params['configoption2']?true:false;
        $hasHardwareRaid = false;
        if( $raid ){
            $diskRaids = $serverInfo->drive_arrays;
            if( $diskRaids[0]->raid_controller ){
                $hasHardwareRaid = true;
            }
        }
        $values['vars']['raidenabled'] = $hasHardwareRaid;
        return $values;
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        return $e->getMessage();
    }
}

function onlinenet_AdminLink($params)
{
    $code = '';

    return $code;
}

function onlinenet_AdminCustomButtonArray()
{
    $buttonarray = array(
        'Reboot' => 'reboot',
    );

    return $buttonarray;
}

function onlinenet_ClientAreaCustomButtonArray( $params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }

        $backup = isset( $params['configoptions'][$backupOptionName] )?true:false;
        $remoteAccess = $params['configoption1']?true:false;
        $raid = $params['configoption2']?true:false;
        $buttonarray = array(
            'Network' => 'network',
            'Rescue' => 'rescue',
            'Disable rescue' => 'unrescue',
            'Reboot' => 'reboot',
            'Reinstall' => 'reinstall',
        );
        if(  $remoteAccess ){
            $buttonarray['Remote Access'] = 'bmc';
        }
        if( $raid ){
            $client = new Onlinenet_Server($onkey);
            $serverId = $params['serveraccesshash'];
            $serverInfo = $client->getServerInfo($serverId);
            $diskRaids = $serverInfo->drive_arrays;
            if( $diskRaids[0]->raid_controller ){
                $buttonarray['Raid Configuration'] = 'raid';
            }
        }
        if ( $backup ) {
            $buttonarray['Backup'] = 'backup';
        }

        return $buttonarray;
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        return $e->getMessage();
    }
}

function onlinenet_backup($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $values = array('vars');
        if ($results != 1) {
            $values['vars']['le'] = $results;
        } else {
            $values['vars']['le'] = 1;
        }
        $client = new Onlinenet_Server($onkey);
        $serverId = $params['serveraccesshash'];
        $values['vars']['packId'] = $serverId;
        $backupInfo = $client->getBackupInfo($serverId);
        $values['vars']['info'] = $backupInfo;
        $values['templatefile'] = '/templates/backup';

        return $values;
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        return $e->getMessage();
    }
}

function onlinenet_reinstall($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $values = array('vars');
        if ($results != 1) {
            $values['vars']['le'] = $results;
        } else {
            $values['vars']['le'] = 1;
        }
        $client = new Onlinenet_Server($onkey);
        $serverId = $params['serveraccesshash'];
        $serverInfo = $client->getServerInfo($serverId);
        $disks = $serverInfo->disks;
        $diskRaids = $serverInfo->drive_arrays;
        $hardDisk = $client->getHardDisk( $disks[0]->{'$ref'} );
        $hardDisk->capacity -= 600; 
        $ref = str_replace("/api/v1", "", $hardDisk->raid_controller->{'$ref'});
        $operatingSystems = $client->getOperatingSystems($serverId,$windows);
        $currentRaidLevel = $diskRaids[0]->raid_level;
        $allowRaid = true;
        if( $currentRaidLevel && ( $currentRaidLevel != 'NORAID' )){
            $disks = [ $disks[0] ];
            $allowRaid = false;
        }
        $values['vars']['packId'] = $serverId;
        $values['vars']['operatingSystems'] = $operatingSystems;
        $values['vars']['disks'] = $disks;
        $values['vars']['raids'] = $diskRaids;
        $values['vars']['hardDisk'] = $hardDisk;
        $values['vars']['currentRaidLevel'] = $currentRaidLevel;
        $values['vars']['allowRaid'] = $allowRaid;
        $values['templatefile'] = '/templates/install';
        return $values;
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        return $e->getMessage();
    }
}

function onlinenet_raid($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $values = array('vars');
        if ($results != 1) {
            $values['vars']['le'] = $results;
        } else {
            $values['vars']['le'] = 1;
        }
        $client = new Onlinenet_Server($onkey);
        $serverId = $params['serveraccesshash'];
        $serverInfo = $client->getServerInfo($serverId);
        $disks = $serverInfo->disks;
        foreach($disks as $k => $disk){
            $disks[$k]->info = $client->getHardDisk( $disk->{'$ref'} );
        }
        $diskRaids = $serverInfo->drive_arrays;
        $values['vars']['serverId'] = $serverId;
        $values['vars']['disks'] = $disks;
        $values['vars']['raids'] = $diskRaids;
        $values['templatefile'] = '/templates/raid';
        return $values;
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}


function onlinenet_raidset($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $client = new Onlinenet_Server($onkey);
        $serverId = $params['serveraccesshash'];
        $response = $client->setRaid($serverId, $_POST['raid-level'], $_POST['disks']);
         logModuleCall('onlinenet', __FUNCTION__, $params, $response);
        if (!$response->error) {
            return false;
        } else {
            return $response->error;
        }
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage());
        return $e->getMessage();
    }
}



function onlinenet_rescue($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $values = array('vars');
        $results = \Whmcsmod\Onlinenet\License::validate($license);
        if ($results != 1) {
            $values['vars']['le'] = $results;
        } else {
            $values['vars']['le'] = 1;
        }
        $client = new Onlinenet_Server($onkey);
        $serverId = $params['serveraccesshash'];
        $values['vars']['packId'] = $serverId;
        $serverInfo = $client->getServerInfo($serverId);
        $rescueOs = $client->getRescueImages($serverId);
        $values['vars']['server'] = $serverInfo;
        $values['vars']['rescueImages'] = $rescueOs;
        $values['templatefile'] = '/templates/rescue';

        return $values;
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        return $e->getMessage();
    }
}

function onlinenet_unrescue($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $client = new Onlinenet_Server($onkey);
        $serverId = $params['serveraccesshash'];
        $response = $client->boot($serverId, 'normal');
        if (!$response->error) {
            $result = 'success';
        } else {
            $result = $response->error;
        }

        return $result;
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        return $e->getMessage();
    }
}

function onlinenet_reboot($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $client = new Onlinenet_Server($onkey);
        $serverId = $params['serveraccesshash'];
        $response = $client->reboot($serverId);

        if (!$response->error) {
            $result = 'success';
        } else {
            $result = 'Coul not reboot server';
        }

        return $result;
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        return $e->getMessage();
    }
}

function onlinenet_networkset($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $client = new Onlinenet_Server($onkey);
        $response = $client->updateRdns($_POST['rdns_ipv4'], $_POST['rdns_value']);
        $values = array('vars');
        if (isset($response->error)) {
            return $response->error;
        } else {
            return false;
        }
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        return $e->getMessage();
    }
}

function onlinenet_rescueset($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $client = new Onlinenet_Server($onkey);
        $serverId = $params['serveraccesshash'];
        if (!isset($_POST['rescueOs'])) {
            $rescueOs = $params['rescueOs'];
        } else {
            $rescueOs = $_POST['rescueOs'];
        }
        $mode = ($_POST['ma'] == 'unrescue') ? 'normal' : 'rescue';
        $response = $client->boot($serverId, $mode, $rescueOs);

        if (!$response->error) {
            return false;
        } else {
            return $response->error;
        }
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        return $e->getMessage();
    }
}

function onlinenet_reinstallset($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $client = new Onlinenet_Server($onkey);
        $serverId = $params['serveraccesshash'];
        $auth = [
            'username' => $_POST['username'],
            'username_password' => $_POST['username_password'],
            'root_password' => $_POST['root_password'],
            'panel_password' => $_POST['panel_password'],
        ];
        $partition = [];
        $partition['A'] = [$_POST['0_fs'],$_POST['0_mp'],$_POST['0_ps'],$_POST['0_raid']];
        if( isset( $_POST['1_fs'] )){
            $partition['B'] = [$_POST['1_fs'],$_POST['1_mp'],$_POST['1_ps'],$_POST['1_raid']];
        }
        if( isset( $_POST['2_fs'] )){
            $partition['C'] = [$_POST['2_fs'],$_POST['2_mp'],$_POST['2_ps'],$_POST['2_raid']];
        }
        if( isset( $_POST['3_fs'] )){
            $partition['D'] = [$_POST['3_fs'],$_POST['3_mp'],$_POST['3_ps'],$_POST['3_raid']];
        }
        $response = $client->reinstall($serverId, $_POST['os'], $_POST['hostname'], $auth, $partition );
        if (!$response->error) {
            return false;
        } else {
            return $response->error;
        }
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        return $e->getMessage();
    }
}


function onlinenet_backupset($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $client = new Onlinenet_Server($onkey);
        $serverId = $params['serveraccesshash'];
        $response = $client->editBackup($serverId, $_POST['backup_password'], isset($_POST['backup_autologin']), isset($_POST['backup_aclenabled']));
        if (!$response->error) {
            return false;
        } else {
            return $response->error;
        }
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        return $e->getMessage();
    }
}

function onlinenet_bmcset($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'onlinenet')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $client = new Onlinenet_Server($onkey);
        $serverId = $params['serveraccesshash'];
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        $response = $client->createBmc($_POST['packId'], $ip);
        if (isset($response->error) || !$response) {
            return 'BMC session not available , try in 30 minutes or contact support.  '. $response->error;
        } else {
            return false;
        }
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        return $e->getMessage();
    }
}
