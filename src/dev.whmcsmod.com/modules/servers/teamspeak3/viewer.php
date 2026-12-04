<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

include("../../../init.php");
include("../../../includes/functions.php");
require_once 'lib/SimpleTs3/Model/Host.php';
require_once 'lib/SimpleTs3/Protocol/Tcp.php';
require_once 'lib/SimpleTs3/Protocol/Query.php';
require_once 'lib/SimpleTs3/Helpers/Strings.php';
require_once 'lib/SimpleTs3/Model/Server.php';
require_once 'lib/SimpleTs3/Model/Token.php';
require_once 'lib/SimpleTs3/Model/Group.php';
require_once 'lib/SimpleTs3/Model/Ban.php';

use Illuminate\Database\Capsule\Manager as Capsule;

$sid = $_GET['sid'];
$service = Capsule::table('tblhosting')->where('id', $sid)->first();

if( $service ){
    $server = Capsule::table('tblservers')->where('id', $service->server)->first();
    if( !$server  || $server->type != 'teamspeak3' )
        die();
    $command = "decryptpassword";
    $values["password2"] = $server->password;
    $results = localAPI($command,$values);
    $serverUsername = $server->username;
    $serverPassword = $results['password'];
    $queryPort = ( $server->port )?$server->port:10011;
    $command = "getclientsproducts";
    $values["serviceid"] = $sid;
    $results = localAPI($command,$values,$adminuser);
    $customfields = $results['products']['product'][0]['customfields']['customfield'];
    foreach( $customfields as $v ){
        if( $v['name'] == 'Port' )
            $port = $v['value'];
    }
}else{
    die();
}

$row = Capsule::table('tbladdonmodules')->where('module', 'teamspeak3')->get();
foreach ($row as $setting) {
    ${$setting->setting} = $setting->value;
}


$host = new \SimpleTs3\Model\Host();
\SimpleTs3\Protocol\Tcp::init( $server->ipaddress, $queryPort );
$auth = $host->login( $serverUsername, $serverPassword );
if ( $auth->error->id || !$auth->error->msg) {
    if( $auth->error->msg ){
        echo $auth->error->msg;
    }else{
        echo "Could not connect to {$server->ipaddress}:{$queryPort}";
    }
    die();
}
$vServer = $host->getServerByPort( $port );
if( $vServer ){
    $vServer->refresh();
}else{
    echo "Could not find server {$server->ipaddress}:{$port}";
    die();
}
$clients = $vServer->getClientList();
$channels = $vServer->getChannelList();

foreach( $clients->data as $v ){
    if( $v['client_type'] == 0 ){
       if( !isset( $channels->data[$k]->clients ) )
           $channels->data[$k]['clients'] = array();

        foreach( $channels->data as $k => $w ){
            if( $w['cid'] == $v['cid'] )
                $channels->data[$k]['clients'][] = $v;
        }
    }
}

if( $_SERVER['REQUEST_SCHEME'] )
    $protocol = $_SERVER['REQUEST_SCHEME'] . '://';
else
    $protocol = 'http://';

$imgpath = $protocol . $_SERVER['SERVER_NAME'] . dirname($_SERVER['REQUEST_URI']);


$html = '<div>';

$html = '<img src="' . $imgpath . '/img/16x16_server_green.png" <h3>' . \SimpleTs3\Helpers\Strings::unescape( $vServer->virtualserver_name ) . '</h3>';
$html .= '<ul>';
foreach( $channels->data as $v ){
    if( !isset( $v['cid'] ) )
        continue;
    $flags = array();
    $icons = '';
    if($v["channel_flag_default"] == 1) $flags[] = '16x16_default.png';
    if($v["channel_needed_talk_power"] > 0) $flags[] = '16x16_moderated.png';
    if($v["channel_flag_password"] == 1) $flags[] = '16x16_register.png';

    foreach ($flags as $flag)
        $icons .= '<img src="' . $imgpath . '/img/' . $flag . '" />';

    $html .= '<li><img src="' . $imgpath . '/img/16x16_channel_green.png">'.  $v['channel_name'] . $icons . '</li>';
    $html .= '<ul>';
    foreach( $v['clients'] as $w ){

        $icon = "16x16_player_off.png";
        if($w["client_away"] == 1)
            $icon = "16x16_away.png";
        else if($w["client_flag_talking"] == 1)
            $icon = "16x16_player_on.png";
        else if($user["client_output_hardware"] == 0)
            $icon = "16x16_hardware_output_muted.png";
        else if($user["client_output_muted"] == 1)
            $icon = "16x16_output_muted.png";
        else if($user["client_input_hardware"] == 0)
            $icon = "16x16_hardware_input_muted.png";
        else if($user["client_input_muted"] == 1)
            $icon = "16x16_input_muted.png";
        $html .= '<li><img src="' . $imgpath . '/img/' . $icon . '">' . $w['client_nickname'] . '</li>';
    }

    $html .= '</ul>';
}
$html .= '</ul>';

$html .= $poweredby . '</div>';
echo $html;

