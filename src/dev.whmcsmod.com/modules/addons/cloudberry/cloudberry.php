<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}


require_once '../modules/servers/cloudberry/vendor/autoload.php';
require_once '../modules/servers/cloudberry/lib/Cloudberry/Provider.php';
require_once '../modules/servers/cloudberry/lib/Cloudberry/Packages.php';
require_once '../modules/servers/cloudberry/lib/Cloudberry/Users.php';
require_once '../modules/servers/cloudberry/lib/Cloudberry/Licenses.php';
require_once '../modules/servers/cloudberry/lib/Cloudberry/Destinations.php';
require_once '../modules/servers/cloudberry/lib/Cloudberry/Accounts.php';
if (!class_exists('\Whmcsmod\Cloudberry\License')) {
    require_once '../modules/servers/cloudberry/lib/Whmcsmod/License.php';
}

use Illuminate\Database\Capsule\Manager as Capsule;

function cloudberry_config()
{
    $configarray = array(
        'name' => 'MSP Backup',
        'version' => '3.3',
        'author' => "<a href='https://whmcsmod.com'><img src='../modules/addons/cloudberry/logo.png'></a>",
        'language' => 'english',
        'fields' => array(
            'cbusername' => array('FriendlyName' => 'MSP360 api username', 'Type' => 'text', 'Size' => '50'),
            'cbpassword' => array('FriendlyName' => 'MSP360 api password', 'Type' => 'password', 'Size' => '50'),
            'cbdomain' => array('FriendlyName' => 'MSP360 reseller domain', 'Type' => 'text', 'Size' => '50'),
            'cblicense' => array('FriendlyName' => 'Whmcsmod module license', 'Type' => 'text', 'Size' => '50'),
            'whmcsusername' => array('FriendlyName' => 'Use whmcs client email as username', 'Type' => 'yesno'),
            'notifications' => array('FriendlyName' => 'Enable MSP360 email notifications', 'Type' => 'yesno'),
            'downloads' => array('FriendlyName' => 'Display client software downloads in the client area', 'Type' => 'yesno'),
            'ssl' => array('FriendlyName' => 'Use SSL protocol', 'Type' => 'yesno','Default' => 'checked')
       ), );

    return $configarray;
}

function cloudberry_activate()
{
    try {
        Capsule::schema()->create(
            'mod_cloudberry',
        function ($table) {
            /** @var \Illuminate\Database\Schema\Blueprint $table */
            $table->increments('id');
            $table->char('license_id',100);
            $table->char('user_id',100);
            $table->char('destination_id',100);
            $table->integer('service_id');
        }
        );
    } catch (\Exception $e) {
        logModuleCall('cloudberry', 'Activate', null, $e->getMessage());
    }
}

function cloudberry_deactivate()
{
}

function cloudberry_upgrade($vars)
{
    try {
        Capsule::schema()->create(
            'mod_cloudberry',
        function ($table) {
            /** @var \Illuminate\Database\Schema\Blueprint $table */
            $table->increments('id');
            $table->char('license_id',100);
            $table->char('destination_id',100);
            $table->char('user_id',100);
            $table->integer('service_id');
        }
        );
    } catch (\Exception $e) {
        logModuleCall('cloudberry', 'Upgrade', null, $e->getMessage());
    }
}

function cloudberry_output($vars)
{
    try {
        $html = '';
        $modulelink = $vars['modulelink'];
        $version = $vars['version'];
        $LANG = $vars['_lang'];

        $row = Capsule::table('tbladdonmodules')->where('module', 'cloudberry')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $results = \Whmcsmod\Cloudberry\License::validate($cblicense);
        if ($results != 1) {
            echo  $results;
            return;
        }
        $secured = $ssl?true:false;
        $auth = new \Cloudberry\Provider($cbusername, $cbpassword,$secured);
        $request = $auth->getToken();
        if($request->error){
            $html .= "<div class='alert alert-danger'>{$request->error_description}</div>";
        }
        $token = $request->access_token;

        $serviceid = $params['serviceid'];

        $m1 = '';
        $m2 = '';
        $m3 = '';
        $m4 = '';

        switch ($_GET['action']) {
            case 'listUsers':
                $m1 = 'active';
                break;
                case 'listPackages':
                $m2 = 'active';
                break;
            case 'listRegions':
                $m3 = 'active';
                break;
            case 'getLicense':
                $m1 = 'active';
                break;
            default:
                $m5 = 'active';
                break;
        }

        include 'templates/navigator.html';
        switch ($_GET['action']) {
            case 'listUsers':
                $confirm = '"Do you really want to delete the client account and all the stored data?"';
                $request = new \Cloudberry\packages($token,$secured);
                $storageLimits = $request->getPackages();
                $request = new \Cloudberry\Destinations($token,$secured);
                $destinations = $request->getDestinations();
                $request = new \Cloudberry\Users($token,$secured);
                $users = $request->getUsers();
                if( isset($users->Message) ){
                    $html .= "<div class='alert alert-danger'>{$users->Message}</div>";
                }
                $request = new \Cloudberry\Accounts($token,$secured);
                $storageAccounts = $request->getAccounts();
                $html .= "<form method='GET'><TABLE class='table table-striped table-bordered table-condensed'><TR><TH>ID</TH><TH>Email</TH><TH>Storage account</TH><TH></TH></TR>";
                foreach ($users as $user) {
                    $html .= '<TR><TD>' . $user->ID . '</TD><TD>' . $user->Email . '</TD><TD>' . $user->DestinationList[0]->AccountDisplayName . "</TD><TD><input type='radio' name='cbid' value='" .  $user->ID ."' CHECKED></TD></TR>";
                }
                $html .= '</TABLE>';
                $html .= "</br>
                <input type='submit' name='action' value='Suspend' class='btn btn-warning'>
                <input type='submit' name='action' value='Unsuspend' class='btn btn-success'>
                <input type='submit' name='action' value='Delete' class='btn btn-danger' onclick='javascript: return confirm(" . $confirm . ")' >";
                $html .= "<input type='hidden' name='module' value='cloudberry'>";
                $html .= '</form>';
                break;

    case 'Delete':
        $request = new \Cloudberry\Users($token,$secured); 
        $request->deleteUser($_GET['cbid']);
        $html .= "<div class='successbox'><strong>Command Success</strong><br />User deleted</div>";
        break;
    case 'Suspend':
        $request = new \Cloudberry\Users($token,$secured);
        $user = $request->getUserById($_GET['cbid']);
        $user->Enabled = 'false';
        $request->updateUser($user);
        $html .= "<div class='successbox' width='100px'><strong>Command Success</strong><br />User suspended</div>";
        break;
    case 'Unsuspend':
        $request = new \Cloudberry\Users($token,$secured);
        $user = $request->getUserById($_GET['cbid']);
        $user->Enabled = 'true';
        $request->updateUser($user);

        $html .= "<div class='successbox'><strong>Command Success</strong><br />User unsuspended</div>";
        break;
    case 'License':
        $license = $server->getLicense($_GET['cbid']);

        $html .= "<table class='table table-striped table-bordered table-condensed' width='100%'><th>License number</th><th>Computer name</th><th>Operating system</th><th>Trial</th>";
        foreach ($license as $v) {
            $html .= '<tr><td>'.$v->number.'</td><td>'.$v->compName.'</td><td>'.$v->os.'</td><td>'.$v->trial.'</td></tr>';
        }
        $html .= '</table>';
        break;
    default:
        $html .= '<p>'.$LANG['intro'].'</p>
          <p>'.$LANG['description'].'</p>
          <p>'.$LANG['documentation'].'</p>';
        break;
    }

        echo $html;
    } catch (Exception $e) {
        logModuleCall('cloudberry', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        echo $e->getMessage();
    }
}
