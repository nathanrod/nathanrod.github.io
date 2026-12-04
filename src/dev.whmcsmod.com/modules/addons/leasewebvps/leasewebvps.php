<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"


if (!defined("WHMCS"))
    die("This file cannot be accessed directly");

require_once '../modules/servers/leasewebvps/lib/Leaseweb/src/LeaseWeb/HttpClient.php';
require_once '../modules/servers/leasewebvps/lib/Leaseweb/src/LeaseWeb/VpsClient.php';
require_once '../modules/servers/leasewebvps/lib/Leaseweb/src/LeaseWeb/Endpoints/Servers.php';
require_once 'lib/Admin/AdminDispatcher.php';
require_once 'lib/Admin/Controller.php';


use WHMCS\Module\Addon\Leaseweb\Vps\Admin\AdminDispatcher;


function leasewebvps_config() {
     return [
        "name" => "Leaseweb VPS",
        'description' => 'Manage your Leaseweb VPS servers in whmcs',
        "version" => "1.1.1",
        "author" => "<a href='https://whmcsmod.com'><img src='../modules/addons/leasewebvps/logo.png'></a>",
        "language" => "english",
        "fields" => [
            "lwkey_lon_01" =>  array("FriendlyName" => "Leaseweb LON-01 REGION API key", "Type" => "password", "Size" => "50"),
            "lwkey_tyo_11" =>  array("FriendlyName" => "Leaseweb TYO-11 REGION api key", "Type" => "password", "Size" => "50"),
            "lwkey_mtl_02" =>  array("FriendlyName" => "Leaseweb MTL-02 REGION api key", "Type" => "password", "Size" => "50"),
            "lwkey_ams_01" =>  array("FriendlyName" => "Leaseweb AMS-01 REGION api key", "Type" => "password", "Size" => "50"),
            "lwkey_fra_01" =>  array("FriendlyName" => "Leaseweb FRA-01 REGION api key", "Type" => "password", "Size" => "50"),
            "lwkey_sfo_12" =>  array("FriendlyName" => "Leaseweb SFO-12 REGION api key", "Type" => "password", "Size" => "50"),
            "lwkey_wdc_02" =>  array("FriendlyName" => "Leaseweb WDC-02 REGION api key", "Type" => "password", "Size" => "50"),
            "lwkey_lax_12" =>  array("FriendlyName" => "Leaseweb LAX-12 REGION api key", "Type" => "password", "Size" => "50"),
            "lwkey_sin_01" =>  array("FriendlyName" => "Leaseweb SIN-01 REGION api key", "Type" => "password", "Size" => "50"),
            "license" => array("FriendlyName" => "Whmcsmod module license", "Type" => "password", "Size" => "50"),
            "enotification" => array("FriendlyName" => "Bandwidth limit notification", "Type" => "text", "Size" => "3", "Description" => "% Send an email when the bandwidth usage is over this % quota", "Default" => "90"),
        ]
    ];
}

function leasewebvps_activate() {}

function leasewebvps_deactivate() {}

function leasewebvps_upgrade($vars) {}

function leasewebvps_output($vars) {

    $modulelink = $vars['modulelink']; // eg. addonmodules.php?module=addonmodule
    $version = $vars['version']; // eg. 1.0
    $_lang = $vars['_lang']; // an array of the currently loaded language variables

    $action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

    $results = leasewebvps_validate_license( $vars['license'] );
    if( $results  != 1) {
        $html .= "<div class='errorbox' width='50px'><strong>Error: </strong> Module license invalid</div>";
        echo $html;
        return;
    }

    $dispatcher = new AdminDispatcher();
    $response = $dispatcher->dispatch($action, $vars);
    echo $response;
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

