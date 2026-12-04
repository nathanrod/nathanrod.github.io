<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

// Also, perform any initialization required by the service's library.

require_once 'lib/Oneprovider/Request.php';
require_once 'lib/Oneprovider/Server.php';
require_once 'lib/Whmcsmod/License.php';
require_once 'lib/Oneprovider/Managers/OneProvider-1.php';
require_once 'lib/Oneprovider/Managers/OneProvider-2.php';
require_once 'lib/Oneprovider/Managers/OneProvider-3.php';
require_once 'lib/Oneprovider/Managers/OneProvider-4.php';

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Define module related meta data.
 *
 * Values returned here are used to determine module related abilities and
 * settings.
 *
 * @see https://developers.whmcs.com/provisioning-modules/meta-data-params/
 *
 * @return array
 */
function oneprovider_MetaData()
{
    return array(
        'DisplayName' => 'Oneprovider',
        'APIVersion' => '1.1', // Use API Version 1.1
        'RequiresServer' => true, // Set true if module requires a server to work
        'DefaultNonSSLPort' => '1111', // Default Non-SSL Connection Port
        'DefaultSSLPort' => '1112', // Default SSL Connection Port
        'ServiceSingleSignOnLabel' => 'Login to Panel as User',
        'AdminSingleSignOnLabel' => 'Login to Panel as Admin',
    );
}

/**
 * Define product configuration options.
 *
 * The values you return here define the configuration options that are
 * presented to a user when configuring a product for use with the module. These
 * values are then made available in all module function calls with the key name
 * configoptionX - with X being the index number of the field from 1 to 24.
 *
 * You can specify up to 24 parameters, with field types:
 * * text
 * * password
 * * yesno
 * * dropdown
 * * radio
 * * textarea
 *
 * Examples of each and their possible configuration parameters are provided in
 * this sample function.
 *
 * @see https://developers.whmcs.com/provisioning-modules/config-options/
 *
 * @return array
 */
function oneprovider_ConfigOptions()
{
    $configarray = [
         "IPMI" => array("Type" => "yesno", "Description" => "IPMI (Intelligent Platform Management Interface) enabled."),
     ];
 
     return $configarray;
}

/**
 * Provision a new instance of a product/service.
 *
 * Attempt to provision a new instance of a given product/service. This is
 * called any time provisioning is requested inside of WHMCS. Depending upon the
 * configuration, this can be any of:
 * * When a new order is placed
 * * When an invoice for a new order is paid
 * * Upon manual request by an admin user
 *
 * @param array $params common module parameters
 *
 * @see https://developers.whmcs.com/provisioning-modules/module-parameters/
 *
 * @return string "success" or an error message
 */
function oneprovider_CreateAccount(array $params)
{
    try {
    } catch (Exception $e) {
        // Record the error in WHMCS's module log.
        logModuleCall(
            'oneprovider',
            __FUNCTION__,
            $params,
            $e->getMessage()
        );

        return $e->getMessage();
    }

    return 'success';
}

/**
 * Suspend an instance of a product/service.
 *
 * Called when a suspension is requested. This is invoked automatically by WHMCS
 * when a product becomes overdue on payment or can be called manually by admin
 * user.
 *
 * @param array $params common module parameters
 *
 * @see https://developers.whmcs.com/provisioning-modules/module-parameters/
 *
 * @return string "success" or an error message
 */
function oneprovider_SuspendAccount(array $params)
{
    try {
        $apiKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "apiKey")->first();
        $apiKey = htmlspecialchars_decode(trim($apiKey->value));
        $clientKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "clientKey")->first();
        $clientKey = htmlspecialchars_decode(trim($clientKey->value));
        $client = new \Oneprovider\Server($apiKey, $clientKey);
        $serverInfo = $client->getServerInfo($params['serveraccesshash']);
        $managerType = $serverInfo->response->manager_type;
        switch($managerType){
            case "OneProvider-1":
                $client = new \Oneprovider\Europe($apiKey, $clientKey);
                break;
            case "OneProvider-2":
                $client = new \Oneprovider\Canada($apiKey, $clientKey);
                break;
            case "OneProvider-3":
                $client = new \Oneprovider\Europe2($apiKey, $clientKey);
                break;
            case "OneProvider-4":
                $client = new \Oneprovider\Europe3($apiKey, $clientKey);
                 break;
            default:
                $client = new \Oneprovider\Europe($apiKey, $clientKey);
        }
        $response = $client->setRescueMode($params['serveraccesshash'], 'ubuntu-14.04_amd64');
        if (isset($response->error)) {
            return $response->error->message;
        }
        return 'success';
    } catch (Exception $e) {
        logModuleCall('oneprovider', __FUNCTION__, $params, $e->getMessage());
        return $e->getMessage();
    }

    return 'success';
}

/**
 * Un-suspend instance of a product/service.
 *
 * Called when an un-suspension is requested. This is invoked
 * automatically upon payment of an overdue invoice for a product, or
 * can be called manually by admin user.
 *
 * @param array $params common module parameters
 *
 * @see https://developers.whmcs.com/provisioning-modules/module-parameters/
 *
 * @return string "success" or an error message
 */
function oneprovider_UnsuspendAccount(array $params)
{
    try {
        oneprovider_cancelrescue($params);
    } catch (Exception $e) {
        // Record the error in WHMCS's module log.
        logModuleCall(
            'oneprovider',
            __FUNCTION__,
            $params,
            $e->getMessage()
        );

        return $e->getMessage();
    }

    return 'success';
}

/**
 * Terminate instance of a product/service.
 *
 * Called when a termination is requested. This can be invoked automatically for
 * overdue products if enabled, or requested manually by an admin user.
 *
 * @param array $params common module parameters
 *
 * @see https://developers.whmcs.com/provisioning-modules/module-parameters/
 *
 * @return string "success" or an error message
 */
function oneprovider_TerminateAccount(array $params)
{
    try {
        // Call the service's terminate function, using the values provided by
        // WHMCS in `$params`.
    } catch (Exception $e) {
        // Record the error in WHMCS's module log.
        logModuleCall(
            'oneprovider',
            __FUNCTION__,
            $params,
            $e->getMessage()
        );

        return $e->getMessage();
    }

    return 'Not supported';
}


/**
 * Additional actions an admin user can invoke.
 *
 * Define additional actions that an admin user can perform for an
 * instance of a product/service.
 *
 * @see oneprovider_buttonOneFunction()
 *
 * @return array
 */
function oneprovider_AdminCustomButtonArray()
{
    return array(
        "Reboot server" => "actionReboot",
    );
}

/**
 * Additional actions a client user can invoke.
 *
 * Define additional actions a client user can perform for an instance of a
 * product/service.
 *
 * Any actions you define here will be automatically displayed in the available
 * list of actions within the client area.
 *
 * @return array
 */
function oneprovider_ClientAreaCustomButtonArray($params)
{
    $buttonArray =  [
        "Server access credentials" => "actionCredentials",
        "Reboot server" => "actionReboot",
        "Reverse DNS" => "actionRdns",
        "Rescue mode" => "actionRescue",
        "Reinstall server" => "actionReinstall"
    ];

    if( $params['configoption1'] ){
        $buttonArray['IPMI'] = "actionIpmi";
    }
    return $buttonArray;
}





/**
 * Admin services tab additional fields.
 *
 * Define additional rows and fields to be displayed in the admin area service
 * information and management page within the clients profile.
 *
 * Supports an unlimited number of additional field labels and content of any
 * type to output.
 *
 * @param array $params common module parameters
 *
 * @see https://developers.whmcs.com/provisioning-modules/module-parameters/
 * @see oneprovider_AdminServicesTabFieldsSave()
 *
 * @return array
 */
function oneprovider_AdminServicesTabFields(array $params)
{
    try {
        $apiKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "apiKey")->first();
        $apiKey = htmlspecialchars_decode(trim($apiKey->value));
        $clientKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "clientKey")->first();
        $clientKey = htmlspecialchars_decode(trim($clientKey->value));
        $client = new \Oneprovider\Server($apiKey, $clientKey);
        $serverInfo = $client->getServerInfo($params['serveraccesshash']);
        $managerType = $serverInfo->response->manager_type;
        switch($managerType){
            case "OneProvider-1":
                $provider = new \Oneprovider\Europe($apiKey, $clientKey);
                break;
            case "OneProvider-2":
                $provider = new \Oneprovider\Canada($apiKey, $clientKey);
                break;
            case "OneProvider-3":
                $provider = new \Oneprovider\Europe2($apiKey, $clientKey);
                break;
            case "OneProvider-4":
                $provider = new \Oneprovider\Europe3($apiKey, $clientKey);
                break;
            default:
                $provider = new \Oneprovider\Europe($apiKey, $clientKey);
        }
        $serverInfo = $provider->getServerInfo($params['serveraccesshash']);
        if(!$serverInfo){
            return [
                "Module error" => "Server not found"
            ];

        }
        if(isset($serverInfo->error)){
            return [
                "Module error" => "Invalid API token"
            ];
        }else{
            if($serverInfo){
                // Return an array based on the function's response.
                $fields = [];

                if( $serverInfo->response->hostname ){
                    $fields['Hostname'] = $serverInfo->response->hostname;
                }
                if( $serverInfo->response->status ){
                    $fields['Status'] = $serverInfo->response->status;
                }
                if( $serverInfo->response->ip_addr ){
                    $fields['Ip'] = $serverInfo->response->ip_addr;
                }
                if( $serverInfo->response->hdd ){
                    $fields['HDD'] = $serverInfo->response->hdd;
                }
                if(  $serverInfo->response->ram ){
                    $fields['RAM'] = $serverInfo->response->ram;
                }
                if( $serverInfo->response->cpu ){
                    $fields['CPU'] = $serverInfo->response->cpu;
                }
                if( $serverInfo->response->os ){
                    $fields['Operating system'] = $serverInfo->response->os;
                }
                if( $serverInfo->response->ips ){
                    $fields['Ips'] = $serverInfo->response->ips;
                }
                if( $serverInfo->response->max_ip ){
                    $fields['Max ips'] =  $serverInfo->response->max_ip;
                }
                if( $serverInfo->response->root_password ){
                    $fields['Root password'] = $serverInfo->response->root_password;
                }

                return $fields;
            }
        }
    } catch (Exception $e) {
        // Record the error in WHMCS's module log.
        logModuleCall(
            'oneprovider',
            __FUNCTION__,
            $params,
            $e->getMessage()
        );
    }

    return array();
}


/**
 * Client area output logic handling.
 *
 * This function is used to define module specific client area output. It should
 * return an array consisting of a template file and optional additional
 * template variables to make available to that template.
 *
 * The template file you return can be one of two types:
 *
 * * tabOverviewModuleOutputTemplate - The output of the template provided here
 *   will be displayed as part of the default product/service client area
 *   product overview page.
 *
 * * tabOverviewReplacementTemplate - Alternatively using this option allows you
 *   to entirely take control of the product/service overview page within the
 *   client area.
 *
 * Whichever option you choose, extra template variables are defined in the same
 * way. This demonstrates the use of the full replacement.
 *
 * Please Note: Using tabOverviewReplacementTemplate means you should display
 * the standard information such as pricing and billing details in your custom
 * template or they will not be visible to the end user.
 *
 * @param array $params common module parameters
 *
 * @see https://developers.whmcs.com/provisioning-modules/module-parameters/
 *
 * @return array
 */
function oneprovider_ClientArea(array $params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', 'license')->first();
        $results = oneprovider_validate_license($row->value);
        if ($results != 1) {
             logModuleCall('oneprovider', __FUNCTION__, $params, serialize($sid), serialize($results));
             return $results;
        }


        $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];
        if ($lang == 'default' || !$lang) {
            $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
            $lang = $row->value;
        }
        $path =  dirname(__FILE__) . "/lang/{$lang}.php";
        if (file_exists($path)) {
            require $path;
        } else {
            require dirname(__FILE__) . "/lang/english.php";
        }
         
        $values = [];
        $values['vars']['lang'] = $_LANG;
        $values['templatefile'] = 'templates/general';
        if (isset($_POST['ma'])) {
            switch ($_POST['ma']) {
             case 'rdns':
                $action =oneprovider_rdnssave($params);
                if ($action != 'success') {
                    $values['templatefile'] = 'templates/error';
                    $values['vars']['customMessage'] = $action;
                    return $values;
                }
                break;
             case 'reinstall':
                $action = oneprovider_reinstallset($params);
                if ($action != 'success') {
                    $values['templatefile'] = 'templates/error';
                    $values['vars']['customMessage'] = $action;
                    return $values;
                }
                break;
             case 'rescue':
                if (isset($_POST['cancel_rescue'])) {
                    $action = oneprovider_cancelrescue($params);
                } else {
                    $action = oneprovider_rescueset($params);
                }
                if ($action != 'success') {
                    $values['templatefile'] = 'templates/error';
                    $values['vars']['customMessage'] = $action;
                    return $values;
                }
                break;
            case 'ipmi':
                if (isset($_POST['create-ipmi'])) {
                    $action = oneprovider_createipmi($params);
                } elseif (isset($_POST['delete-ipmi'])) {
                    $action = oneprovider_deleteipmi($params);
                }
                if ($action != 'success') {
                    $values['templatefile'] = 'templates/error';
                    $values['vars']['customMessage'] = $action;
                    return $values;
                }
                oneprovider_actionIpmi($params);
                break;
         }
        }




        $row = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', 'license')->first();
        $results = oneprovider_validate_license($row->value);
        if ($results != 1) {
             logModuleCall('oneprovider', __FUNCTION__, $params, serialize($sid), serialize($results));
             throw new Exception($results);
        }else{
             $values['vars']['le'] = 1;
        }

        
        if (!isset($_GET['a'])) {
            $apiKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "apiKey")->first();
            $apiKey = htmlspecialchars_decode(trim($apiKey->value));
            $clientKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "clientKey")->first();
            $clientKey = htmlspecialchars_decode(trim($clientKey->value));
            $client = new \Oneprovider\Server($apiKey, $clientKey);
            $serverInfo = $client->getServerInfo($params['serveraccesshash']);
            $managerType = $serverInfo->response->manager_type;
            switch($managerType){
                case "OneProvider-1":
                    $client = new \Oneprovider\Europe($apiKey, $clientKey);
                    break;
                case "OneProvider-2":
                    $client = new \Oneprovider\Canada($apiKey, $clientKey);
                    break;
                case "OneProvider-3":
                    $client = new \Oneprovider\Europe2($apiKey, $clientKey);
                    break;
                case "OneProvider-4":
                  $client = new \Oneprovider\Europe3($apiKey, $clientKey);
                  break;
                default:
                    $client = new \Oneprovider\Europe($apiKey, $clientKey);
            }

            $serverInfo = $client->getServerInfo($params['serveraccesshash']);
            if( isset($serverInfo->error->code) ){
                throw new Exception($serverInfo->error->message);
            }
            $assigns = $client->getServerDetails($params['serveraccesshash']);

            $values['vars']['server'] = $serverInfo->response;
            $values['vars']['assigns'] = $assigns;
            $values['vars']['ipmi'] = $params['configoption1'];
        }
 
        return $values;
    } catch (Exception $e) {
        logModuleCall('oneprovider', __FUNCTION__, $params, $e->getMessage());
 
        return $e->getMessage();
    }
}

function oneprovider_actionRescue($params)
{
    try {

        $row = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', 'license')->first();
        $results = oneprovider_validate_license($row->value);
        if ($results != 1) {
             logModuleCall('oneprovider', __FUNCTION__, $params, serialize($sid), serialize($results));
             return $results;
        }

        $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];
        if ($lang == 'default' || !$lang) {
            $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
            $lang = $row->value;
        }
 
        $path =  dirname(__FILE__) . "/lang/{$lang}.php";
        if (file_exists($path)) {
            require $path;
        } else {
            require dirname(__FILE__) . "/lang/english.php";
        }
        $apiKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "apiKey")->first();
        $apiKey = htmlspecialchars_decode(trim($apiKey->value));
        $clientKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "clientKey")->first();
        $clientKey = htmlspecialchars_decode(trim($clientKey->value));
        $client = new \Oneprovider\Server($apiKey, $clientKey);
        $serverInfo = $client->getServerInfo($params['serveraccesshash']);
        $managerType = $serverInfo->response->manager_type;
        switch($managerType){
            case "OneProvider-1":
                $client = new \Oneprovider\Europe($apiKey, $clientKey);
                break;
            case "OneProvider-2":
                $client = new \Oneprovider\Canada($apiKey, $clientKey);
                break;
            case "OneProvider-3":
                $client = new \Oneprovider\Europe2($apiKey, $clientKey);
                break;
            case "OneProvider-4":
                  $client = new \Oneprovider\Europe3($apiKey, $clientKey);
                  break;
            default:
                $client = new \Oneprovider\Europe($apiKey, $clientKey);
        }


        $serverInfo = $client->getServerInfo($params['serveraccesshash']);
        $assigns = $client->getServerDetails($params['serveraccesshash']);
        $values['vars']['server'] = $serverInfo;
        $values['vars']['serverDetails'] = $assigns;
        $values['templatefile'] = 'templates/rescue';
        $values['vars']['lang'] = $_LANG;
        return $values;
    } catch (Exception $e) {
        logModuleCall('oneprovider', __FUNCTION__, $params, $e->getMessage());
 
        return $e->getMessage();
    }
}

 
 function oneprovider_rescueset($params)
 {
     try {
         $apiKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "apiKey")->first();
         $apiKey = htmlspecialchars_decode(trim($apiKey->value));
         $clientKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "clientKey")->first();
         $clientKey = htmlspecialchars_decode(trim($clientKey->value));
         $client = new \Oneprovider\Server($apiKey, $clientKey);
         $serverInfo = $client->getServerInfo($params['serveraccesshash']);
         $managerType = $serverInfo->response->manager_type;
         switch($managerType){
             case "OneProvider-1":
                 $client = new \Oneprovider\Europe($apiKey, $clientKey);
                 break;
             case "OneProvider-2":
                 $client = new \Oneprovider\Canada($apiKey, $clientKey);
                 break;
             case "OneProvider-3":
                $client = new \Oneprovider\Europe2($apiKey, $clientKey);
                break;
             case "OneProvider-4":
                  $client = new \Oneprovider\Europe3($apiKey, $clientKey);
                  break;
             default:
                 $client = new \Oneprovider\Europe($apiKey, $clientKey);
         }

         $response = $client->setRescueMode($params['serveraccesshash'], $_POST['rescueOs']);
         if (isset($response->error)) {
             return $response->error->message;
         }
         return 'success';
     } catch (Exception $e) {
         logModuleCall('oneprovider', __FUNCTION__, $params, $e->getMessage());
         return $e->getMessage();
     }
 }

function oneprovider_actionReboot($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', 'license')->first();
        $results = oneprovider_validate_license($row->value);
        if ($results != 1) {
             logModuleCall('oneprovider', __FUNCTION__, $params, serialize($sid), serialize($results));
             return $results;
        }

        $apiKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "apiKey")->first();
        $apiKey = htmlspecialchars_decode(trim($apiKey->value));
        $clientKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "clientKey")->first();
        $clientKey = htmlspecialchars_decode(trim($clientKey->value));
        $client = new \Oneprovider\Server($apiKey, $clientKey);
        $serverInfo = $client->getServerInfo($params['serveraccesshash']);
        $managerType = $serverInfo->response->manager_type;
        switch($managerType){
            case "OneProvider-1":
                $client = new \Oneprovider\Europe($apiKey, $clientKey);
                break;
            case "OneProvider-2":
                $client = new \Oneprovider\Canada($apiKey, $clientKey);
                break;
            case "OneProvider-3":
                $client = new \Oneprovider\Europe2($apiKey, $clientKey);
                break;
            case "OneProvider-4":
                  $client = new \Oneprovider\Europe3($apiKey, $clientKey);
                  break;
            default:
                $client = new \Oneprovider\Europe($apiKey, $clientKey);
        }

        $sid = $params['serveraccesshash'];
        $response = $client->reboot($sid);
        if (isset($response->error)) {
            return $response->error->message;
        }
        return 'success';
    } catch (Exception $e) {
        logModuleCall('oneprovider', __FUNCTION__, $params, $e->getMessage());
 
        return $e->getMessage();
    }
}
 
  function oneprovider_cancelrescue($params)
  {
      try {
          $apiKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "apiKey")->first();
          $apiKey = htmlspecialchars_decode(trim($apiKey->value));
          $clientKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "clientKey")->first();
          $clientKey = htmlspecialchars_decode(trim($clientKey->value));
          $client = new \Oneprovider\Server($apiKey, $clientKey);
          $serverInfo = $client->getServerInfo($params['serveraccesshash']);
          $managerType = $serverInfo->response->manager_type;
          switch($managerType){
              case "OneProvider-1":
                  $client = new \Oneprovider\Europe($apiKey, $clientKey);
                  break;
              case "OneProvider-2":
                  $client = new \Oneprovider\Canada($apiKey, $clientKey);
                  break;
              case "OneProvider-3":
                  $client = new \Oneprovider\Europe2($apiKey, $clientKey);
                  break;
              case "OneProvider-4":
                  $client = new \Oneprovider\Europe3($apiKey, $clientKey);
                  break;
              default:
                  $client = new \Oneprovider\Europe($apiKey, $clientKey);
          }

          $response = $client->setNormalBoot($params['serveraccesshash']);
          if (isset($response->error)) {
              return $response->error->message;
          }
          return 'success';
      } catch (Exception $e) {
          logModuleCall('oneprovider', __FUNCTION__, $params, $e->getMessage());
          return $e->getMessage();
      }
  }

 function oneprovider_actionCredentials($params)
 {
     try {
         $row = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', 'license')->first();
         $results = oneprovider_validate_license($row->value);
         if ($results != 1) {
              logModuleCall('oneprovider', __FUNCTION__, $params, serialize($sid), serialize($results));
              return $results;
         }

         $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];
         if ($lang == 'default' || !$lang) {
             $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
             $lang = $row->value;
         }
         $path =  dirname(__FILE__) . "/lang/{$lang}.php";
         if (file_exists($path)) {
             require $path;
         } else {
             require dirname(__FILE__) . "/lang/english.php";
         }
         $values = array();
         $apiKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "apiKey")->first();
         $apiKey = htmlspecialchars_decode(trim($apiKey->value));
         $clientKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "clientKey")->first();
         $clientKey = htmlspecialchars_decode(trim($clientKey->value));
         $client = new \Oneprovider\Server($apiKey, $clientKey);
         $serverInfo = $client->getServerInfo($params['serveraccesshash']);
         $managerType = $serverInfo->response->manager_type;
         switch($managerType){
             case "OneProvider-1":
                 $client = new \Oneprovider\Europe($apiKey, $clientKey);
                 break;
             case "OneProvider-2":
                 $client = new \Oneprovider\Canada($apiKey, $clientKey);
                 break;
             case "OneProvider-3":
                 $client = new \Oneprovider\Europe2($apiKey, $clientKey);
                 break;
             case "OneProvider-4":
                  $client = new \Oneprovider\Europe3($apiKey, $clientKey);
                  break;
             default:
                 $client = new \Oneprovider\Europe($apiKey, $clientKey);
         }

         $serverDetails = $client->getServerDetails($params['serveraccesshash']);
         $values['vars']['serverDetails'] = $serverDetails;
         $values['vars']['serverInfo'] = $serverInfo;
         $values['templatefile'] = 'templates/credentials';
         $values['vars']['lang'] = $_LANG;
         return $values;
     } catch (Exception $e) {
         logModuleCall('oneprovider', __FUNCTION__, $params, $e->getMessage());
         return $e->getMessage();
     }
 }
  
  function oneprovider_actionRdns($params)
  {
      try {
          $row = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', 'license')->first();
          $results = oneprovider_validate_license($row->value);
          if ($results != 1) {
               logModuleCall('oneprovider', __FUNCTION__, $params, serialize($sid), serialize($results));
               return $results;
          }
 
          $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];
          if ($lang == 'default' || !$lang) {
              $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
              $lang = $row->value;
          }
 
          $path =  dirname(__FILE__) . "/lang/{$lang}.php";
          if (file_exists($path)) {
              require $path;
          } else {
              require dirname(__FILE__) . "/lang/english.php";
          }
 
          $values = array();
          $apiKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "apiKey")->first();
          $apiKey = htmlspecialchars_decode(trim($apiKey->value));
          $clientKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "clientKey")->first();
          $clientKey = htmlspecialchars_decode(trim($clientKey->value));
          $client = new \Oneprovider\Server($apiKey, $clientKey);
          $serverInfo = $client->getServerInfo($params['serveraccesshash']);
          $managerType = $serverInfo->response->manager_type;
          switch($managerType){
              case "OneProvider-1":
                  $client = new \Oneprovider\Europe($apiKey, $clientKey);
                  break;
              case "OneProvider-2":
                  $client = new \Oneprovider\Canada($apiKey, $clientKey);
                  break;
              case "OneProvider-3":
                  $client = new \Oneprovider\Europe2($apiKey, $clientKey);
                  break;
              case "OneProvider-4":
                  $client = new \Oneprovider\Europe3($apiKey, $clientKey);
                  break;
              default:
                  $client = new \Oneprovider\Europe($apiKey, $clientKey);
          }
          $serverDetails = $client->getServerDetails($params['serveraccesshash']);
          $values['vars']['serverDetails'] = $serverDetails;
          $values['templatefile'] = 'templates/rdns';
          $values['vars']['lang'] = $_LANG;
          return $values;
      } catch (Exception $e) {
          logModuleCall('oneprovider', __FUNCTION__, $params, $e->getMessage());
 
          return $e->getMessage();
      }
  }
 
  function oneprovider_rdnssave($params)
  {
      try {
          $apiKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "apiKey")->first();
          $apiKey = htmlspecialchars_decode(trim($apiKey->value));
          $clientKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "clientKey")->first();
          $clientKey = htmlspecialchars_decode(trim($clientKey->value));
          $client = new \Oneprovider\Server($apiKey, $clientKey);
          $serverInfo = $client->getServerInfo($params['serveraccesshash']);
          $managerType = $serverInfo->response->manager_type;
          switch($managerType){
              case "OneProvider-1":
                  $client = new \Oneprovider\Europe($apiKey, $clientKey);
                  break;
              case "OneProvider-2":
                  $client = new \Oneprovider\Canada($apiKey, $clientKey);
                  break;
              case "OneProvider-3":
                  $client = new \Oneprovider\Europe2($apiKey, $clientKey);
                  break;
              case "OneProvider-4":
                  $client = new \Oneprovider\Europe3($apiKey, $clientKey);
                  break;
              default:
                  $client = new \Oneprovider\Europe($apiKey, $clientKey);
          }

          $response = $client->setReverseDns($params['serveraccesshash'], $_POST['ipv4'], $_POST['rdns']);
          if (isset($response->error)) {
              return $response->error->message;
          }
          header("Location: clientarea.php?action=productdetails&modop=custom&id={$params['serviceid']}&a=actionRdns&success=1");
          die();
      } catch (\Exception $e) {
          logModuleCall('oneprovider', __FUNCTION__, $params, $e->getMessage());
          return $e->getMessage();
      }
  }

 function oneprovider_actionReinstall($params)
 {
     try {
         $row = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', 'license')->first();
         $results = oneprovider_validate_license($row->value);
         if ($results != 1) {
              logModuleCall('oneprovider', __FUNCTION__, $params, serialize($sid), serialize($results));
              return $results;
         }

         $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];
         if ($lang == 'default' || !$lang) {
             $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
             $lang = $row->value;
         }
 
         $path =  dirname(__FILE__) . "/lang/{$lang}.php";
         if (file_exists($path)) {
             require $path;
         } else {
             require dirname(__FILE__) . "/lang/english.php";
         }
 
         $serverPackId = $params['serveraccesshash'];
         $values = array();
         $apiKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "apiKey")->first();
         $apiKey = htmlspecialchars_decode(trim($apiKey->value));
         $clientKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "clientKey")->first();
         $clientKey = htmlspecialchars_decode(trim($clientKey->value));
         $client = new \Oneprovider\Server($apiKey, $clientKey);
         $serverInfo = $client->getServerInfo($params['serveraccesshash']);
         $managerType = $serverInfo->response->manager_type;
         switch($managerType){
             case "OneProvider-1":
                 $client = new \Oneprovider\Europe($apiKey, $clientKey);
                 break;
             case "OneProvider-2":
                 $client = new \Oneprovider\Canada($apiKey, $clientKey);
                 break;
             case "OneProvider-3":
                 $client = new \Oneprovider\Europe2($apiKey, $clientKey);
                 break;
             case "OneProvider-4":
                 $client = new \Oneprovider\Europe3($apiKey, $clientKey);
                 break;
             default:
                 $client = new \Oneprovider\Europe($apiKey, $clientKey);
         }
         $serverDetails = $client->getServerDetails($params['serveraccesshash']);
         $serverImages = (array) $serverDetails->operating_systems->Server;
         $virtualizationImages = (array) $serverDetails->operating_systems->Virtualization;
         $desktopImages = (array) $serverDetails->operating_systems->Desktop;
         $panelImages = (array) $serverDetails->operating_systems->Panel;
         $values['vars']['serverDetails'] = $serverDetails;
         $values['vars']['serverImages'] = $serverImages;
         $values['vars']['virtualizationImages'] = $virtualizationImages;
         $values['vars']['desktopImages'] = $desktopImages;
         $values['vars']['panelImages'] = $panelImages;
         $values['templatefile'] = 'templates/reinstall';
         $values['vars']['lang'] = $_LANG;
 
         return $values;
     } catch (Exception $e) {
         logModuleCall('oneprovider', __FUNCTION__, $params, $e->getMessage());
 
         return $e->getMessage();
     }
 }

 function oneprovider_reinstallset($params)
 {
     try {
         $apiKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "apiKey")->first();
         $apiKey = htmlspecialchars_decode(trim($apiKey->value));
         $clientKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "clientKey")->first();
         $clientKey = htmlspecialchars_decode(trim($clientKey->value));
         $client = new \Oneprovider\Server($apiKey, $clientKey);
         $serverInfo = $client->getServerInfo($params['serveraccesshash']);
         $managerType = $serverInfo->response->manager_type;
         switch($managerType){
             case "OneProvider-1":
                 $client = new \Oneprovider\Europe($apiKey, $clientKey);
                 break;
             case "OneProvider-2":
                 $client = new \Oneprovider\Canada($apiKey, $clientKey);
                 break;
             case "OneProvider-3":
                 $client = new \Oneprovider\Europe2($apiKey, $clientKey);
                 break;
             case "OneProvider-4":
                  $client = new \Oneprovider\Europe3($apiKey, $clientKey);
                  break;
             default:
                 $client = new \Oneprovider\Europe($apiKey, $clientKey);
         }
         $response = $client->reinstall($params['serveraccesshash'], $_POST['reinstallOs'], $_POST['hostname'], $_POST['username'], $_POST['password']);
         logModuleCall('oneprovider', __FUNCTION__, $params, serialize($response));
         if (isset($response->error)) {
             return $response->error->message;
         }
         return 'success';
     } catch (Exception $e) {
         logModuleCall('oneprovider', __FUNCTION__, $params, $e->getMessage());
 
         return $e->getMessage();
     }
 }

 function oneprovider_actionIpmi($params)
 {
     try {
         $row = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', 'license')->first();
         $results = oneprovider_validate_license($row->value);
         if ($results != 1) {
              logModuleCall('oneprovider', __FUNCTION__, $params, serialize($sid), serialize($results));
              return $results;
         }

         $lang = isset($_SESSION['Language']) ? $_SESSION['Language'] : $params['clientsdetails']['language'];
         if ($lang == 'default' || !$lang) {
             $row = Capsule::table('tblconfiguration')->where('setting', 'Language')->first();
             $lang = $row->value;
         }
 
         $path =  dirname(__FILE__) . "/lang/{$lang}.php";
         if (file_exists($path)) {
             require $path;
         } else {
             require dirname(__FILE__) . "/lang/english.php";
         }
 
         $vars = [];
         $apiKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "apiKey")->first();
         $apiKey = htmlspecialchars_decode(trim($apiKey->value));
         $clientKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "clientKey")->first();
         $clientKey = htmlspecialchars_decode(trim($clientKey->value));
         $client = new \Oneprovider\Server($apiKey, $clientKey);
         $serverInfo = $client->getServerInfo($params['serveraccesshash']);
         $managerType = $serverInfo->response->manager_type;
         switch($managerType){
             case "OneProvider-1":
                 $client = new \Oneprovider\Europe($apiKey, $clientKey);
                 break;
             case "OneProvider-2":
                 $client = new \Oneprovider\Canada($apiKey, $clientKey);
                 break;
             case "OneProvider-3":
                $client = new \Oneprovider\Europe2($apiKey, $clientKey);
                break;
             case "OneProvider-4":
                  $client = new \Oneprovider\Europe3($apiKey, $clientKey);
                  break;
             default:
                 $client = new \Oneprovider\Europe($apiKey, $clientKey);
         }

         $ipmiDetails = $client->getIpmiDetails($params['serveraccesshash']);
         $values['vars']['ipmiDetails'] = $ipmiDetails;
         $values['templatefile'] = 'templates/ipmi';
         $values['vars']['lang'] = $_LANG;
         return $values;
     } catch (Exception $e) {
         logModuleCall('oneprovider', __FUNCTION__, $params, $e->getMessage());
 
         return $e->getMessage();
     }
 }

 function oneprovider_createIpmi($params)
 {
     try {
         $apiKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "apiKey")->first();
         $apiKey = htmlspecialchars_decode(trim($apiKey->value));
         $clientKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "clientKey")->first();
         $clientKey = htmlspecialchars_decode(trim($clientKey->value));
         $client = new \Oneprovider\Server($apiKey, $clientKey);
         $serverInfo = $client->getServerInfo($params['serveraccesshash']);
         $managerType = $serverInfo->response->manager_type;
         switch($managerType){
             case "OneProvider-1":
                 $client = new \Oneprovider\Europe($apiKey, $clientKey);
                 break;
             case "OneProvider-2":
                 $client = new \Oneprovider\Canada($apiKey, $clientKey);
                 break;
             case "OneProvider-3":
                 $client = new \Oneprovider\Europe2($apiKey, $clientKey);
                 break;
             case "OneProvider-4":
                  $client = new \Oneprovider\Europe3($apiKey, $clientKey);
                  break;
             default:
                 $client = new \Oneprovider\Europe($apiKey, $clientKey);
         }

         $response = $client->createIpmiSession($params['serveraccesshash'], $_POST['ipv4']);
         logModuleCall('oneprovider', __FUNCTION__, $params, serialize($response));
         if (isset($response->error)) {
             return $response->error->message;
         }
 
         return 'success';
     } catch (Exception $e) {
         logModuleCall('oneprovider', __FUNCTION__, $params, $e->getMessage());
 
         return $e->getMessage();
     }
 }
 
 function oneprovider_deleteIpmi($params)
 {
     try {
         $apiKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "apiKey")->first();
         $apiKey = htmlspecialchars_decode(trim($apiKey->value));
         $clientKey = Capsule::table('tbladdonmodules')->where('module', 'oneprovider')->where('setting', "clientKey")->first();
         $clientKey = htmlspecialchars_decode(trim($clientKey->value));
         $client = new \Oneprovider\Server($apiKey, $clientKey);
         $serverInfo = $client->getServerInfo($params['serveraccesshash']);
         $managerType = $serverInfo->response->manager_type;
         switch($managerType){
             case "OneProvider-1":
                 $client = new \Oneprovider\Europe($apiKey, $clientKey);
                 break;
             case "OneProvider-2":
                 $client = new \Oneprovider\Canada($apiKey, $clientKey);
                 break;
             case "OneProvider-3":
                 $client = new \Oneprovider\Europe2($apiKey, $clientKey);
                 break;
             case "OneProvider-4":
                  $client = new \Oneprovider\Europe3($apiKey, $clientKey);
                  break;
             default:
                 $client = new \Oneprovider\Europe($apiKey, $clientKey);
         }

         $response = $client->deleteIpmiSession($params['serveraccesshash']);
         logModuleCall('oneprovider', __FUNCTION__, $params, serialize($response));
         if (isset($response->error)) {
             return $response->error->message;
         }
 
         return 'success';
     } catch (Exception $e) {
         logModuleCall('oneprovider', __FUNCTION__, $params, $e->getMessage());
 
         return $e->getMessage();
     }
 }

function oneprovider_validate_license($licensekey, $localkey = "")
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

