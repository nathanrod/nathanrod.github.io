<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"

if (!defined("WHMCS"))
    die("This file cannot be accessed directly");

require_once('../modules/servers/livedrive/lib/livedrive.php');
require_once('../modules/servers/livedrive/lib/license.php');

use Illuminate\Database\Capsule\Manager as Capsule;

function livedrive_config() {
    $configarray = array(
        "name" => "Livedrive.com",
        "version" => "4.3",
        "author" => "<a href='https://whmcsmod.com'><img src='../modules/addons/livedrive/logo.png'></a>",
        "language" => "english",
        "fields" => array(
            "ldkey" => array("FriendlyName" => "Livedrive api key", "Type" => "text", "Size" => "50", "Description" => "Required"),
            "ldusername" => array("FriendlyName" => "Livedrive reseller username", "Type" => "text", "Size" => "50", "Description" => "Optional, for autologin purposes only"),
            "ldpassword" => array("FriendlyName" => "Livedrive reseller password", "Type" => "password", "Size" => "50", "Description" => "Optional, for autologin purposes only"),
            "ldemail" => array("FriendlyName" => "Livedrive reseller email", "Type" => "password", "Size" => "50", "Description" => "Required"),
            "lddomain" => array("FriendlyName" => "Livedrive reseller domain", "Type" => "text", "Size" => "50"),
	        "whmcsuser" => array ("FriendlyName" => "Use whmcs username", "Type" => "yesno", "Description" => "Force to use the client whmcs email as username on all orders" ),
	        "ldterminate" => array ("FriendlyName" => "Disable account termination", "Type" => "yesno", "Description" => "The accounts will be never terminated(deleted)" ),
            "license" => array("FriendlyName" => "Module license", "Type" => "text", "Size" => "50", "Description" => "whmcsmod.com module license"),
            ));
    return $configarray;
}

function livedrive_activate() {}

function livedrive_deactivate() {}

function livedrive_upgrade($vars) {}

function livedrive_output($vars) {

    $modulelink = $vars['modulelink'];
    $version = $vars['version'];
    $LANG = $vars['_lang'];
    $client = new livedrive();
    $row = Capsule::table('tbladdonmodules')->where('module', 'livedrive')->where('setting', 'license')->get();
    if( $results = \Whmcsmod\Livedrive\License::validate( $row[0]->value ) != 1){
        $html .= "<div class='errorbox' width='50px'><strong>Error: </strong> Module license invalid</div>";
        echo $html;
        return;
    }

    $params = array();
    echo " <link href='../modules/addons/livedrive/css/style.css' rel='stylesheet' type='text/css'>";

    //Menu

    $html = '
        
    <div class="navbar">
        <div class="navbar-inner">
            <div class="container">
                <ul class="nav">
                    <li class="brand">Livedrive</li>
                    <li class="active"><a href="?module=livedrive&action=listUsers">Manage accounts</a></li>
                    <li class="active"><a href="?module=livedrive&action=listBusinessUsers">Manage Business accounts</a></li>
                    <li><a href="?module=livedrive">About</a></li>
                </ul>
            </div>
        </div>
    </div>

   
    ';

    echo $html;

    switch ($_GET['action']) {
        case "listUsers":
            if ($_GET['page'])
                $page = $_GET['page'];
            else
                $page = "1";
            $result = $client->getUsers($page);
            echo "
            <form method='GET'>
            <table class='table table-striped table-bordered table-condensed'>
            <TH>ID</TH><TH>EMAIL</TH><TH>SUBDOMAIN</TH><TH>PACKAGE</TH><TH colspan=2>STATUS</TH>
            ";

            foreach ($result['users'] as $user) {
                echo "<TR><TD>" . $user['ID'] . "</TD><TD>" . $user['Email'] . "</TD><TD>" . $user['Subdomain'] . "</TD><TD>" . $user['DisplayType'] . "</TD><TD>" . $user['DisplayStatus'] . "</TD><TD><input type='radio' name='idlivedrive' CHECKED value='" . $user['ID'] . "'></TD></TR>";
            }
            echo "</table>
            <div class='btn-group'>    
            ";
            for ($page = 1; $page <= $result['pages']; $page++) {
                echo "<a class='btn' href='?module=livedrive&action=listUsers&page=" . $page . "'>" . $page . "</a>";
            }
            echo "</div><br>
            <input type='submit' name='action' value='Suspend' class='btn btn-warning'>
            <input type='submit' name='action' value='Unsuspend' class='btn btn-success'>
            <!--<input type='submit' name='action' value='Delete'>-->
            <input type='hidden' name='module' value='livedrive'>
            <br><br>
            <span class='label label-info'>Info</span> Terminate account button is disabled  in this area because of security reasons, it is recommended to terminate them in your livedrive reseller web panel.
            
            </form>
            ";
            break;

            case "listBusinessUsers":

            //Listado de usuarios paginados
            if ($_GET['page'])
                $page = $_GET['page'];
            else
                $page = "1";
            $result = $client->getBusinessUsers($page);

            echo "
            <form method='GET'>
            <table class='table table-striped table-bordered table-condensed'>
            <TH>ID</TH><TH>EMAIL</TH><TH>SUBDOMAIN</TH><TH>PACKAGE</TH><TH colspan=2>STATUS</TH>
            ";

            foreach ($result['users'] as $user) {
                echo "<TR><TD>" . $user['ID'] . "</TD><TD>" . $user['Email'] . "</TD><TD>" . $user['Subdomain'] . "</TD><TD>" . $user['DisplayType'] . "</TD><TD>" . $user['DisplayStatus'] . "</TD><TD><input type='radio' name='idlivedrive' CHECKED value='" . $user['ID'] . "'></TD></TR>";
            }
            echo "</table>
            <div class='btn-group'>    
            ";
            for ($page = 1; $page <= $result['pages']; $page++) {
                echo "<a class='btn' href='?module=livedrive&action=listBusinessUsers&page=" . $page . "'>" . $page . "</a>";
            }
            echo "</div><br>
            <input type='submit' name='action' value='Suspend' class='btn btn-warning'>
            <input type='submit' name='action' value='Unsuspend' class='btn btn-success'>
            <!--<input type='submit' name='action' value='Delete'>-->
            <input type='hidden' name='module' value='livedrive'>
            <br><br>
            <span class='label label-info'>Info</span> Terminate account button is disabled  in this area because of security reasons, it is recommended to terminate them in your livedrive reseller web panel.
            
            </form>
            ";
            break;
            
        case "Suspend":
            $params['userId'] = $_GET['idlivedrive'];
            $client->suspendAccount($params);
            echo "<div class='successbox'><strong>Command Success</strong><br />User Suspended</div>";
            break;
        case "Unsuspend":
            $params['userId'] = $_GET['idlivedrive'];
            $client->unsuspendAccount($params);
            echo "<div class='successbox'><strong>Command Success</strong><br />User Unsuspended</div>";
            break;
        case "Delete":
            $params['userId'] = $_GET['idlivedrive'];
            $client->terminateAccount($params);
            echo "<div class='successbox'><strong>Command Success</strong><br />User Deleted</div>";
            break;
        default:
            echo '<p>' . $LANG['intro'] . '</p>
            <p>' . $LANG['description'] . '</p>
            <p>' . $LANG['documentation'] . '</p>';
            break;
    }
}

