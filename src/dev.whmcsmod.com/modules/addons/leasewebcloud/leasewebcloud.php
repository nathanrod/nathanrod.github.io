<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use Illuminate\Database\Capsule\Manager as Capsule;
use WHMCS\Module\Addon\Leaseweb\Cloud\Admin\AdminDispatcher;

// --- API client library (shared with provisioning module) ---
$_lwcLib = dirname(__DIR__, 2) . '/servers/leasewebcloud/lib/Leaseweb/src/LeaseWeb';
require_once $_lwcLib . '/HttpClient.php';
require_once $_lwcLib . '/PublicCloudClient.php';
require_once $_lwcLib . '/Endpoints/Instances.php';
require_once $_lwcLib . '/Endpoints/Servers.php';
require_once $_lwcLib . '/Endpoints/InstanceTypes.php';
require_once $_lwcLib . '/Endpoints/Regions.php';
require_once $_lwcLib . '/Endpoints/Images.php';
unset($_lwcLib);

// --- Addon service classes ---
require_once __DIR__ . '/lib/RegionService.php';
require_once __DIR__ . '/lib/View.php';
require_once __DIR__ . '/lib/Admin/AdminDispatcher.php';
require_once __DIR__ . '/lib/Admin/Controller.php';

// ---------------------------------------------------------------------------
// WHMCS module hooks
// ---------------------------------------------------------------------------

function leasewebcloud_config(): array
{
    return [
        'name'        => 'Leaseweb Public Cloud',
        'description' => 'Manage your Leaseweb Public Cloud instances in WHMCS',
        'version'     => '1.1.1',
        'author'      => "<a href='https://whmcsmod.com'><img src='../modules/addons/leasewebcloud/logo.png'></a>",
        'language'    => 'english',
        'fields'      => [
            'license'       => ['FriendlyName' => 'Whmcsmod module license',       'Type' => 'password', 'Size' => '50'],
            'enotification' => ['FriendlyName' => 'Bandwidth limit notification',  'Type' => 'text',     'Size' => '3', 'Description' => '% Send an email when bandwidth usage is over this threshold', 'Default' => '90'],
        ],
    ];
}

function leasewebcloud_activate(): array
{
    if (!Capsule::schema()->hasTable('mod_wmleasewebcloud')) {
        Capsule::schema()->create('mod_wmleasewebcloud', function ($table) {
            $table->increments('id');
            $table->string('region', 50)->unique();
            $table->string('apikey', 255)->default('');
        });
    }
    return ['status' => 'success', 'description' => 'Leaseweb Cloud module activated'];
}

function leasewebcloud_deactivate(): array
{
    Capsule::schema()->dropIfExists('mod_wmleasewebcloud');
    return ['status' => 'success', 'description' => 'Leaseweb Cloud module deactivated'];
}

function leasewebcloud_upgrade(array $vars): void {}

function leasewebcloud_output(array $vars): void
{
    $result = leasewebcloud_validate_license($vars['license']);
    if ($result !== 1) {
        echo "<div class='lwc-alert lwc-alert-danger'><strong>License Error:</strong> " . htmlspecialchars((string) $result) . "</div>";
        return;
    }

    $action     = $_REQUEST['action'] ?? '';
    $dispatcher = new AdminDispatcher();
    echo $dispatcher->dispatch($action, $vars);
    echo "</div><!-- /.lwc-wrap -->";
}

function leasewebcloud_validate_license($licensekey, $localkey = "")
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

