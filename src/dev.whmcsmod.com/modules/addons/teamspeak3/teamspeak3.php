<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Teamspeak3\Admin\AdminDispatcher;
use WHMCS\Module\Addon\Teamspeak3\Client\ClientDispatcher;
use Illuminate\Database\Capsule\Manager as Capsule;


require_once dirname( __FILE__ ) . '/../../servers/teamspeak3/lib/SimpleTs3/Model/Host.php';
require_once dirname( __FILE__ ) . '/../../servers/teamspeak3/lib/SimpleTs3/Protocol/Tcp.php';
require_once dirname( __FILE__ ) . '/../../servers/teamspeak3/lib/SimpleTs3/Protocol/Query.php';
require_once dirname( __FILE__ ) . '/../../servers/teamspeak3/lib/SimpleTs3/Helpers/Strings.php';
require_once dirname( __FILE__ ) . '/../../servers/teamspeak3/lib/SimpleTs3/Model/Server.php';
require_once dirname( __FILE__ ) . '/../../servers/teamspeak3/lib/SimpleTs3/Model/Token.php';
require_once dirname( __FILE__ ) . '/../../servers/teamspeak3/lib/SimpleTs3/Model/Group.php';
require_once dirname( __FILE__ ) . '/../../servers/teamspeak3/lib/SimpleTs3/Model/Ban.php';
require_once dirname( __FILE__ ) . '/../../servers/teamspeak3/lib/SimpleTs3/Model/Update.php';
require_once dirname( __FILE__ ) . '/../../servers/teamspeak3/lib/Tsdns/Server.php';
if (!class_exists('Requests')) {
    require_once dirname( __FILE__ ) . '/../../servers/teamspeak3/vendor/Requests/library/Requests.php';
}
require_once dirname( __FILE__ ) . '/../../servers/teamspeak3/vendor/jamesryanbell/cloudflare/src/CloudFlare/Api.php';
require_once dirname( __FILE__ ) . '/../../servers/teamspeak3/vendor/jamesryanbell/cloudflare/src/CloudFlare/Zone.php';
require_once dirname( __FILE__ ) . '/../../servers/teamspeak3/vendor/jamesryanbell/cloudflare/src/CloudFlare/Zone/Dns.php';
require_once dirname( __FILE__ ) . '/../../servers/teamspeak3/vendor/jamesryanbell/cloudflare/src/CloudFlare/Exception/AuthenticationException.php';
require_once dirname( __FILE__ ) . '/../../servers/teamspeak3/vendor/jamesryanbell/cloudflare/src/CloudFlare/Exception/UnauthorizedException.php';
//require_once '../modules/servers/teamspeak3/vendor/autoload.php';

function teamspeak3_config()
{
    $configarray = [
        'name' => 'Teamspeak',
        'description' => 'Teamspeak voip provisioning module',
        'version' => '7.3',
        'author' =>  "<a href='https://whmcsmod.com'><img src='../modules/addons/teamspeak3/logo.png'></a>",
        'language' => 'english',
        'fields' => []
    ];

    return $configarray;
}

function teamspeak3_activate()
{
    try{
         \WHMCS\Database\Capsule::schema()->create(
             'mod_teamspeak3_snapshots',
             function ($table) {
                 /* @var \Illuminate\Database\Schema\Blueprint $table */
                 $table->increments('id');
                 $table->integer('sid');
                 $table->integer('port');
                 $table->text('data');
                 $table->timestamp('sdate');
             }
         );
     }catch(\Exception $e){}



    try{
        \WHMCS\Database\Capsule::schema()->create(
            'mod_teamspeak_settings',
            function ($table) {
                /* @var \Illuminate\Database\Schema\Blueprint $table */
                $table->increments('id');
                $table->string('name');
                $table->string('value');
            }
        );
    }catch(\Exception $e){}

    try{
          \WHMCS\Database\Capsule::schema()->create(
              'mod_teamspeak3_musicbot',
              function ($table) {
                  /* @var \Illuminate\Database\Schema\Blueprint $table */
                  $table->increments('id');
                  $table->integer('bot_id');
                  $table->integer('service_id');
              }
         );
    }catch(\Exception $e){}

    return array('status' => 'success', 'description' => 'success');
}

function teamspeak3_deactivate()
{
    return array('status' => 'success', 'description' => 'success');
}

function teamspeak3_upgrade($vars){
    $currentlyInstalledVersion = $vars['version'];
    if ($currentlyInstalledVersion < 6.0) {
        try{
        \WHMCS\Database\Capsule::schema()->create(
            'mod_teamspeak_settings',
            function ($table) {
                /* @var \Illuminate\Database\Schema\Blueprint $table */
                $table->increments('id');
                $table->string('name');
                $table->string('value');
            }
        );
        }catch(\Exception $e){}
        try{
        $settings = [];
        $row = \WHMCS\Database\Capsule::table('tbladdonmodules')->where('module', 'teamspeak3')->get();
        foreach ($row as $setting) {
            \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->updateOrInsert(
                [
                    'name' => $setting->setting,
                ],
                [
                    'value' =>  $setting->value
                ]
            ); 
        }
        }catch(\Exception $e){}
    }

    if ($currentlyInstalledVersion < 6.0) {
         try{
         \WHMCS\Database\Capsule::schema()->create(
             'mod_teamspeak3_musicbot',
             function ($table) {
                 /* @var \Illuminate\Database\Schema\Blueprint $table */
                 $table->increments('id');
                 $table->integer('bot_id');
                 $table->integer('service_id');
             }
         );
         }catch(\Exception $e){}
     }

}

function teamspeak3_output($vars)
{
    try {
        $action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
        $dispatcher = new AdminDispatcher();
        $response = $dispatcher->dispatch($action, $vars);
        $LANG = $vars['_lang'];
        echo $response;
        return;
        /*
        switch ($_POST['action']) {

        case 'pfix':
            $serverip = explode(':', $_GET['tsip']);
            foreach ($servers as $v) {
                if ($v['ipaddress'] == $_GET['tsip']) {
                    $sv = $v;
                }
            }
            $server = Capsule::table('tblservers')->where('ipaddress',$serverip[0])->where("type", "teamspeak3")->first();
            $queryPort = $server->port?$server->port:'10011';
            $tsconfig = array(
                'username' => $sv['username'],
                'password' => $sv['password'],
                'ipv4' => $serverip[0],
                'qport' => $queryPort,
            );
            $group = new \simpleTs3\Model\Group($_POST['sid'], $_POST['sgid']);
            \simpleTs3\Protocol\Tcp::init($serverip[0], $queryPort);
            $group->login($tsconfig['username'], $tsconfig['password']);
            $response = $group->serverGroupDelPerm($_POST['sgid'], null, $_POST['permid'], null, null, null);
            if (!$response->error->id) {
                $html .= "<div class='successbox' width='50px'><strong>Command Success</strong><br />Permission fixed</div>";
            } else {
                $html .= "<div class='errorbox' width='50px'><strong>Command Error</strong><br />".$response->error->msg.'</div>';
            }
        break;
    }

    */
    } catch (Exception $e) {
        logModuleCall('teamspeak3', __FUNCTION__, $params, $e->getMessage());
        echo "<div class='alert alert-danger'>". $e->getMessage() . "</div>";
    }
}

function teamspeak3_validate_license($licensekey, $localkey = "")
{
    $whmcsurl = "https://cp.whmcsmod.com/";
    $licensing_secret_key = "estafil0c0c0";
    $check_token = time() . md5(mt_rand(1000000000, 9999999999) . $licensekey);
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
        if ($check_token) {
            $postfields["check_token"] = $check_token;
        }
        if (function_exists("curl_exec")) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $whmcsurl . "modules/servers/licensing/verify.php");
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postfields);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $data = curl_exec($ch);
            curl_close($ch);
        } else {
            $fp = fsockopen($whmcsurl, 80, $errno, $errstr, 5);
            if ($fp) {
                $querystring = "";
                foreach ($postfields as $k => $v) {
                    $querystring .= "$k=" . urlencode($v) . "&";
                }
                $header = "POST " . $whmcsurl . "modules/servers/licensing/verify.php HTTP/1.0\r\n";
                $header.="Host: " . $whmcsurl . "\r\n";
                $header.="Content-type: application/x-www-form-urlencoded\r\n";
                $header.="Content-length: " . @strlen($querystring) . "\r\n";
                $header.="Connection: close\r\n\r\n";
                $header.=$querystring;
                $data = "";
                @stream_set_timeout($fp, 20);
                @fputs($fp, $header);
                $status = @socket_get_status($fp);
                while (!@feof($fp) && $status) {
                    $data .= @fgets($fp, 1024);
                    $status = @socket_get_status($fp);
                }
                @fclose($fp);
            }
        }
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
            if ($results["md5hash"] != md5($licensing_secret_key . $check_token)) {
                $results["status"] = "Invalid";
                $results["description"] = "MD5 Checksum Verification Failed";
                return $results;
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




    if ($results["status"] == "Invalid") {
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
        $result = 1;
    }

    return $result;
}

