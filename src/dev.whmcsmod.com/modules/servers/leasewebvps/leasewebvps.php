<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}


require_once 'lib/Leaseweb/src/LeaseWeb/HttpClient.php';
require_once 'lib/Leaseweb/src/LeaseWeb/VpsClient.php';
require_once 'lib/Leaseweb/src/LeaseWeb/Endpoints/Power.php';
require_once 'lib/Leaseweb/src/LeaseWeb/Endpoints/Credentials.php';
require_once 'lib/Leaseweb/src/LeaseWeb/Endpoints/Metrics.php';
require_once 'lib/Leaseweb/src/LeaseWeb/Endpoints/Servers.php';
require_once 'lib/Leaseweb/src/LeaseWeb/Endpoints/Console.php';
require_once 'lib/Leaseweb/src/LeaseWeb/Endpoints/Reinstall.php';
require_once 'lib/Leaseweb/src/LeaseWeb/Endpoints/IPs.php';


use Illuminate\Database\Capsule\Manager as Capsule;

function leasewebvps_MetaData()
{
    return array(
        'DisplayName' => 'Leaseweb VPS',
        'APIVersion' => '1.1', // Use API Version 1.1
        'RequiresServer' => true, // Set true if module requires a server to work
        'DefaultNonSSLPort' => '1111', // Default Non-SSL Connection Port
        'DefaultSSLPort' => '1112', // Default SSL Connection Port
    );
}

function leasewebvps_ConfigOptions()
{
    return array(
        'Bandwidth limit' => [
            'Type' => 'text', 
            'Size' => '15',
            'Default' => '100',
            'Description' => 'Bandwidth limit to auto suspend the service (in Terabytes)'
        ],
        'Allow remote access' => array(
            'Type' => 'yesno',
            'Description' => 'Tick to enable remote console access',
        ),
        'Allow reinstall' => array(
            'Type' => 'yesno',
            'Description' => 'Tick to allow reinstalls',
        ),
        'Allow password reset' => array(
            'Type' => 'yesno',
            'Description' => 'Tick to enable password reset',
        ),
        'SSC Region' => [
            'Type' => 'dropdown', 
            'Options' => 'lon_01,tyo_11,mtl_02,ams_01,fra_01,sfo_12,wdc_02,lax_12,sin_01', 
            'Description' => 'Leaseweb API region'
        ],
    );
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
function leasewebvps_CreateAccount(array $params)
{
    try {
        return "success";
    } catch (Exception $e) {
        // Record the error in WHMCS's module log.
        logModuleCall(
            'leasewebvps',
            __FUNCTION__,
            $params,
            $e->getMessage(),
            $e->getTraceAsString()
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
function leasewebvps_SuspendAccount(array $params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'license')->first();
        $licenseKey = htmlspecialchars_decode(trim($row->value));
        $results = leasewebvps_validate_license($licenseKey);
        if ($results != 1) {
            logModuleCall('leasewebvps', __FUNCTION__, $params, serialize($sid), serialize($results));
            return $results;
        }

        $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'lwkey_'.$params['configoption5'])->first();
        $apiKey = htmlspecialchars_decode(trim($row->value));
        $client = new \LeaseWeb\VpsClient($apiKey);
        $response = $client->power()->stop($params["serveraccesshash"]);
    } catch (Exception $e) {
        // Record the error in WHMCS's module log.
        logModuleCall(
            'leasewebvps',
            __FUNCTION__,
            $params,
            $e->getMessage(),
            $e->getTraceAsString()
        );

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
function leasewebvps_UnsuspendAccount(array $params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'license')->first();
         $licenseKey = htmlspecialchars_decode(trim($row->value));
         $results = leasewebvps_validate_license($licenseKey);
         if ($results != 1) {
             logModuleCall('leasewebvps', __FUNCTION__, $params, serialize($sid), serialize($results));
             return $results;
         }
         $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'lwkey_'.$params['configoption5'])->first();
         $apiKey = htmlspecialchars_decode(trim($row->value));
         $client = new \LeaseWeb\VpsClient($apiKey);
         $response = $client->power()->start($params["serveraccesshash"]);
     } catch (Exception $e) {
         // Record the error in WHMCS's module log.
         logModuleCall(
             'leasewebvps',
             __FUNCTION__,
             $params,
             $e->getMessage(),
             $e->getTraceAsString()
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
function leasewebvps_TerminateAccount(array $params)
{
    try{
        $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'license')->first();
         $licenseKey = htmlspecialchars_decode(trim($row->value));
         $results = leasewebvps_validate_license($licenseKey);
         if ($results != 1) {
             logModuleCall('leasewebvps', __FUNCTION__, $params, serialize($sid), serialize($results));
             return $results;
         }
         $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'lwkey_'.$params['configoption5'])->first();
         $apiKey = htmlspecialchars_decode(trim($row->value));
         $client = new \LeaseWeb\VpsClient($apiKey);
         $response = $client->power()->stop($params["serveraccesshash"]);
     } catch (Exception $e) {
         // Record the error in WHMCS's module log.
         logModuleCall(
             'leasewebvps',
             __FUNCTION__,
             $params,
             $e->getMessage(),
             $e->getTraceAsString()
         );

         return $e->getMessage();
     }

     return 'success';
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
 * @see leasewebvps_AdminServicesTabFieldsSave()
 *
 * @return array
 */
function leasewebvps_AdminServicesTabFields(array $params)
{
    try {
        if($params["status"] != "Active"){
            return;
        }
        $response = [];
        $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'license')->first();
         $licenseKey = htmlspecialchars_decode(trim($row->value));
         $results = leasewebvps_validate_license($licenseKey);
         if ($results != 1) {
             logModuleCall('leasewebvps', __FUNCTION__, $params, serialize($sid), serialize($results));
             return $results;
         }
        $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'lwkey_'.$params['configoption5'])->first(); 
        $apiKey = htmlspecialchars_decode(trim($row->value));
        $client = new \LeaseWeb\VpsClient($apiKey);
        $response = $client->servers()->getDetails($params["serveraccesshash"]);
        $result = [
            "Cpu" => $response['body']["resources"]["cpu"]["value"] . " " . $response['body']["resources"]["cpu"]["unit"],
            'Memory' => $response['body']["resources"]["memory"]["value"] . " " . $response['body']["resources"]["memory"]["unit"],
            "Operating System" => $response['body']["image"]["name"],
            "Ips" => "",
            "Hard Disk" => $response['body']["rootDiskSize"] . " " . "GB",
            "State" => $response['body']["state"],
        ];
        if( isset( $response["body"]["ips"] ) ){
            foreach( $response["body"]["ips"] as $ip ){
                $result["Ips"] .= $ip["ip"] . " ";
            }
        }
        return $result;

    } catch (Exception $e) {
        logModuleCall(
            'leasewebvps',
            __FUNCTION__,
            $params,
            $e->getMessage(),
            $e->getTraceAsString()
        );
        return [
            "Error" => $e->getMessage(),
        ];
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
function leasewebvps_ClientArea(array $params)
{
    try{
        $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'license')->first();
         $licenseKey = htmlspecialchars_decode(trim($row->value));
         $results = leasewebvps_validate_license($licenseKey);
         if ($results != 1) {
             logModuleCall('leasewebvps', __FUNCTION__, $params, serialize($sid), serialize($results));
             return $results;
         }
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
        $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'lwkey_'.$params['configoption5'])->first();
        $apiKey = htmlspecialchars_decode(trim($row->value));
        $client = new \LeaseWeb\VpsClient($apiKey);

        $success = false;
        switch($_POST["ma"]){
            case "reinstall":    
                $response = $client->reinstall()->reinstallVps($params["serveraccesshash"], $_POST["reinstallOs"]);
                $success = true;
                break;
            case "resetcredentials":
                $response = $client->credentials()->resetPassword($params["serveraccesshash"]);
                $success = true;
                break;
            case "rdns":
                if($_POST["nulled"]){
                    $client->IPs()->nullRouteIp($params["serveraccesshash"],$_POST["ipv4"]);
                }else{
                    $client->IPs()->unnullRouteIp($params["serveraccesshash"],$_POST["ipv4"]);
                }
                if($_POST["rdns"]){
                    $response = $client->IPs()->updateReverseDNS($params["serveraccesshash"], $_POST["ipv4"], $_POST["rdns"]);
                    $success = true;
                }
                break;
        }



        $response = $client->servers()->getDetails($params["serveraccesshash"]);
        $values = [];
        $values['templatefile'] = 'templates/overview';

        $values['vars']['le'] = 1;
        $values['vars']['lang'] = $_LANG;
        $values['vars']["processor"] = $response['body']["resources"]["cpu"]["value"] . " " . $response['body']["resources"]["cpu"]["unit"]; 
        $values['vars']["memory"] = $response['body']["resources"]["memory"]["value"] . " " . $response['body']["resources"]["memory"]["unit"];
        $values['vars']["hardDisk"] = $response['body']["rootDiskSize"] . " " . "GB";
        $values['vars']["os"] = $response['body']["image"]["name"];
        $values['vars']["ips"] = "";
        if( isset( $response["body"]["ips"] ) ){
             foreach( $response["body"]["ips"] as $ip ){
                 $values['vars']["ips"] .= $ip["ip"] . " ";
             }
         }

        $values['vars']["state"] = $response['body']["state"];
        $values['vars']["success"] = $success;
        $values['vars']["allowReinstall"] =  $params["configoption3"]?true:false;;
        $values['vars']["allowRemote"] =  $params["configoption2"]?true:false;;

        return $values;
    } catch (Exception $e) {
        // Record the error in WHMCS's module log.
        logModuleCall(
            'leasewebvps',
            __FUNCTION__,
            $params,
            $e->getMessage(),
            $e->getTraceAsString()
        );

        // In an error condition, display an error page.
        return array(
            'tabOverviewReplacementTemplate' => 'error.tpl',
            'templateVariables' => array(
                'usefulErrorHelper' => $e->getMessage(),
            ),
        );
    }
}

 function leasewebvps_ClientAreaCustomButtonArray($params)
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
         $allowReinstall = $params["configoption3"]?true:false;
         $allowRemote = $params["configoption2"]?true:false;
         $buttonarray = [
             $_LANG['sidebar']['credentials'] => 'credentials',
             "<span style='color:red;'>".$_LANG['sidebar']['reboot']."</span>" => 'reboot',
             "<span style='color:red;'>".$_LANG['sidebar']['stop']."</span>" => 'stop',
             "<span>".$_LANG['sidebar']['start']."</span>" => 'start',
             $_LANG['sidebar']['network'] => 'network',
             $_LANG['sidebar']['rdns'] => 'rdns',
         ];
         if ($allowReinstall) {
             $buttonarray[$_LANG['sidebar']['reinstall']] = 'reinstall';
         }
         if( $allowRemote ){
             $buttonarray[$_LANG['sidebar']['console_access']] = 'rescue';
         }
         return $buttonarray;
     } catch (Exception $e) {
         logModuleCall('leasewebvps', __FUNCTION__, $params, $e->getMessage());

         return $e->getMessage();
     }
 }

 function leasewebvps_credentials($params)
  {
      try {
          $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'license')->first();
         $licenseKey = htmlspecialchars_decode(trim($row->value));
         $results = leasewebvps_validate_license($licenseKey);
         if ($results != 1) {
             logModuleCall('leasewebvps', __FUNCTION__, $params, serialize($sid), serialize($results));
             return $results;
         }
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
          $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'lwkey_'.$params['configoption5'])->first();
          $apiKey = htmlspecialchars_decode(trim($row->value));
          $client = new \LeaseWeb\VpsClient($apiKey);
          $response = $client->credentials()->list($params["serveraccesshash"]);
          $users = [];
          foreach($response["body"]["credentials"] as $credential){
              $users[] = $credential["username"]; 
          }

          $credentials = [];
          foreach( $users as $user){
              $response = $client->credentials()->getByType($params["serveraccesshash"],"OPERATING_SYSTEM",$user);
              $credentials[] = [
                  "type" => $response["body"]["type"],
                  "username" => $response["body"]["username"],
                  "password" => $response["body"]["password"],
              ];
          }    
          $values['vars']['credentials'] = $credentials;
          $values['templatefile'] = 'templates/credentials';
          $values['vars']['lang'] = $_LANG;
          $values['vars']["allowPasswordReset"] = $params["configoption4"]?true:false;

          return $values;
      } catch (Exception $e) {
          logModuleCall('leasewebvps', __FUNCTION__, $params, $e->getMessage());
          return $e->getMessage();
      }
  }


function leasewebvps_reboot(array $params)
 {
     try {
         $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'license')->first();
         $licenseKey = htmlspecialchars_decode(trim($row->value));
         $results = leasewebvps_validate_license($licenseKey);
         if ($results != 1) {
             logModuleCall('leasewebvps', __FUNCTION__, $params, serialize($sid), serialize($results));
             return $results;
         }
         $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'lwkey_'.$params['configoption5'])->first();
         $apiKey = htmlspecialchars_decode(trim($row->value));
         $client = new \LeaseWeb\VpsClient($apiKey);
         $response = $client->power()->reboot($params["serveraccesshash"]);
      } catch (Exception $e) {
          // Record the error in WHMCS's module log.
          logModuleCall(
              'leasewebvps',
              __FUNCTION__,
              $params,
              $e->getMessage(),
              $e->getTraceAsString()
          );

          return $e->getMessage();
      }

      return 'success';

}

function leasewebvps_stop(array $params)
  {
      try {
          $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'license')->first();
         $licenseKey = htmlspecialchars_decode(trim($row->value));
         $results = leasewebvps_validate_license($licenseKey);
         if ($results != 1) {
             logModuleCall('leasewebvps', __FUNCTION__, $params, serialize($sid), serialize($results));
             return $results;
         }
         $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'lwkey_'.$params['configoption5'])->first();
         $apiKey = htmlspecialchars_decode(trim($row->value));
         $client = new \LeaseWeb\VpsClient($apiKey);
         $response = $client->power()->stop($params["serveraccesshash"]);
       } catch (Exception $e) {
           // Record the error in WHMCS's module log.
           logModuleCall(
               'leasewebvps',
               __FUNCTION__,
               $params,
               $e->getMessage(),
               $e->getTraceAsString()
           );

           return $e->getMessage();
       }

       return 'success';

 }


function leasewebvps_start(array $params)
  {
      try {
          $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'license')->first();
          $licenseKey = htmlspecialchars_decode(trim($row->value));
          $results = leasewebvps_validate_license($licenseKey);
          if ($results != 1) {
              logModuleCall('leasewebvps', __FUNCTION__, $params, serialize($sid), serialize($results));
              return $results;
          }
          $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'lwkey_'.$params['configoption5'])->first();
          $apiKey = htmlspecialchars_decode(trim($row->value));
          $client = new \LeaseWeb\VpsClient($apiKey);
          $response = $client->power()->start($params["serveraccesshash"]);
       } catch (Exception $e) {
           // Record the error in WHMCS's module log.
           logModuleCall(
               'leasewebvps',
               __FUNCTION__,
               $params,
               $e->getMessage(),
               $e->getTraceAsString()
           );

           return $e->getMessage();
       }

       return 'success';

 }


 function leasewebvps_network($params)
 {
     try {
         $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'license')->first();
         $licenseKey = htmlspecialchars_decode(trim($row->value));
         $results = leasewebvps_validate_license($licenseKey);
         if ($results != 1) {
             logModuleCall('leasewebvps', __FUNCTION__, $params, serialize($sid), serialize($results));
             return $results;
         }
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
         $from =  date("Y-m-d", strtotime(date("Y-m-01")));
         $previousMonhtDays = date("t", mktime(0,0,0, date("n") - 1));
         $to = date("Y-m-d", strtotime(date("Y-" . date('m')  . "-" . $previousMonhtDays)));

         $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'lwkey_'.$params['configoption5'])->first();
         $apiKey = htmlspecialchars_decode(trim($row->value));
         $client = new \LeaseWeb\VpsClient($apiKey);
         
         $previousMonhtDays = date("t", mktime(0,0,0, date("n") - 1));
         $lastFrom =  date("Y-m-d", strtotime(date("Y-m-01")));
         $lastTo = date("Y-m-d", strtotime(date("Y-" . date('m')  . "-" . $previousMonhtDays)));
         $oneMonthAgo = new DateTime('1 month ago');
         $lastMonthFrom = $oneMonthAgo->format("Y-m-01");
         $lastMonthTo = $oneMonthAgo->format("Y-m-t");
         $bandwidthCurentMonth = $client->metrics()->getDataTrafficMetrics($params["serveraccesshash"],$from, $to);
         $bandwidthLastMonth =  $client->metrics()->getDataTrafficMetrics($params["serveraccesshash"], $lastMonthFrom,$lastMonthTo);
         $values['vars']['bandwidthCurrentMonth'] = json_encode( $bandwidthCurentMonth );
         $values['vars']['bandwidthLastMonth'] = json_encode( $bandwidthLastMonth );
         $values['templatefile'] = 'templates/network';
         $values['vars']['lang'] = $_LANG;
         return $values;
     } catch (Exception $e) {
         logModuleCall('leasewebvps', __FUNCTION__, $params, $e->getMessage());

         return $e->getMessage();
     }
 }

 function leasewebvps_rescue(array $params)
  {
      try {
          $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'license')->first();
         $licenseKey = htmlspecialchars_decode(trim($row->value));
         $results = leasewebvps_validate_license($licenseKey);
         if ($results != 1) {
             logModuleCall('leasewebvps', __FUNCTION__, $params, serialize($sid), serialize($results));
             return $results;
         }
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
          $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'lwkey_'.$params['configoption5'])->first();
          $apiKey = htmlspecialchars_decode(trim($row->value));
          $client = new \LeaseWeb\VpsClient($apiKey);
          $response = $client->console()->getConsole($params["serveraccesshash"]);
          $values['vars']['consoleUrl'] = $response["body"]["url"];
          $values['templatefile'] = 'templates/rescue';
          $values['vars']['lang'] = $_LANG;
          return $values;
      } catch (Exception $e) {
           // Record the error in WHMCS's module log.
           logModuleCall(
               'leasewebvps',
               __FUNCTION__,
               $params,
               $e->getMessage(),
               $e->getTraceAsString()
           );

           return $e->getMessage();
       }

       return 'success';

}


  function leasewebvps_reinstall(array $params)
   {
       try {
           $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'license')->first();
         $licenseKey = htmlspecialchars_decode(trim($row->value));
         $results = leasewebvps_validate_license($licenseKey);
         if ($results != 1) {
             logModuleCall('leasewebvps', __FUNCTION__, $params, serialize($sid), serialize($results));
             return $results;
         }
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
           $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'lwkey_'.$params['configoption5'])->first();
           $apiKey = htmlspecialchars_decode(trim($row->value));
           $client = new \LeaseWeb\VpsClient($apiKey);
           $response = $client->reinstall()->listReinstallImages($params["serveraccesshash"]);
           $values['vars']['operatingSystems'] = $response["body"]["images"];
           $values['templatefile'] = 'templates/reinstall';
           $values['vars']['lang'] = $_LANG;
           return $values;
       } catch (Exception $e) {
            // Record the error in WHMCS's module log.
            logModuleCall(
                'leasewebvps',
                __FUNCTION__,
                $params,
                $e->getMessage(),
                $e->getTraceAsString()
            );

            return $e->getMessage();
        }

        return 'success';

  }

function leasewebvps_UsageUpdate($params)
{
    try {
        $sid = $params['serveraccesshash'];
        $serverid = $params['serverid'];
        $serverPackId = $params['serveraccesshash'];
        $services = Capsule::table('tblhosting')->where('server', $serverid)->where('domainstatus','Active')->get();
        $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'lwkey_'.$params['configoption5'])->first();
        $apiKey = htmlspecialchars_decode(trim($row->value));

        foreach( $services as $service ){
            $dueDate = $service->nextduedate;
            $dueDate_array = explode('-', $dueDate);
            $uid = $service->userid;
            $serviceId = $service->id;
            $row = Capsule::table('tblproducts')->where('id', $service->packageid)->first();
            $bdLimit = (int) $row->configoption1;
            $client = new \LeaseWeb\VpsClient($apiKey);
            $notification = Capsule::table('tbladdonmodules')->where('module','leasewebvps')->where('setting','enotification')->first();
            $notificationLimit = $notification->value;

            if ((int) $dueDate_array[2] < (int) date('d')) {
                $from =  date("Y-m-d", strtotime(date("Y-m-{$dueDate_array[2]}")));
                $to = date("Y-m-d", strtotime("+1 months",strtotime($from)));
            } else {
                $to =  date("Y-m-d", strtotime(date("Y-m-{$dueDate_array[2]}")));
                $from =  date("Y-m-d", strtotime("-1 months",strtotime($to)));
            }
            $response = $client->metrics()->getDataTrafficMetrics($sid, $from, $to);
            $upload = 0;
            $download = 0;
            $bandwidth = $response["body"];
            foreach($bandwidth["metrics"]["upPublic"]["values"] as $metric){
                $upload += $metric["value"];
            }

            foreach($bandwidth["metrics"]["downPublic"]["values"] as $metric){
                $download += $metric["value"];
            }
            $bdUsedMB = ( $download  ) / 1000000;
            $bdUsed = $bdUsedMB / 1000000;
            update_query('tblhosting', array(
               'bwusage' => $bdUsedMB,
                'bwlimit' => $bdLimit * 1000000,
                'lastupdate' => 'now()',
            ), array('server' => $serverid));
            if($bdLimit){
                $quota = round($bdUsed / $bdLimit);
                if ($quota >= $notificationLimit) {
                    $command = 'sendemail';
                    $values['messagename'] = 'leaseweb vps quota limit';
                    $values['id'] = $uid;
                    $results = localAPI($command, $values);
                }
                if($bdUsed > $bdLimit) {
                    $command = 'modulesuspend';
                    $values = array('accountid' => $serviceId, 'suspendreason' => 'Bandwidth overusage');
                    $apicall = localAPI($command, $values, $admin);
                }
            
            }    
        }

    }catch (Exception $e) {
        // Record the error in WHMCS's module log.
        logModuleCall(
        'leasewebvps',
        __FUNCTION__,
        $params,
        $e->getMessage(),
        $e->getTraceAsString()
        );

        return $e->getMessage();
    }

}

function leasewebvps_rdns($params)
   {
       try {
           $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'license')->first();
         $licenseKey = htmlspecialchars_decode(trim($row->value));
         $results = leasewebvps_validate_license($licenseKey);
         if ($results != 1) {
             logModuleCall('leasewebvps', __FUNCTION__, $params, serialize($sid), serialize($results));
             return $results;
         }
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
           $row = Capsule::table('tbladdonmodules')->where('module', 'leasewebvps')->where('setting', 'lwkey_'.$params['configoption5'])->first();
           $apiKey = htmlspecialchars_decode(trim($row->value));
           $client = new \LeaseWeb\VpsClient($apiKey);
           $response = $client->IPs()->listIps($params["serveraccesshash"]);
           $values['vars']['ips'] = $response["body"]["ips"];
           $values['templatefile'] = 'templates/rdns';
           $values['vars']['lang'] = $_LANG;

           return $values;
       } catch (Exception $e) {
           logModuleCall('leasewebvps', __FUNCTION__, $params, $e->getMessage());
           return $e->getMessage();
       }
   }

function leasewebvps_validate_license($licensekey, $localkey = "")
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


