<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"


if (!defined("WHMCS"))
    die("This file cannot be accessed directly");

require_once '../modules/servers/wmleaseweb/lib/Leaseweb/Request.php';
require_once '../modules/servers/wmleaseweb/lib/Leaseweb/OperatingSystems.php';
require_once '../modules/servers/wmleaseweb/lib/Leaseweb/RescueImages.php';
require_once '../modules/servers/wmleaseweb/lib/Leaseweb/BareMetal.php';

if( !class_exists( 'Requests' ) ){
    require_once '../modules/servers/wmleaseweb/vendor/Requests/library/Requests.php';
}
if( !class_exists( '\Whmcsmod\Leaseweb\License' ) ){
    require_once '../modules/servers/wmleaseweb/lib/Whmcsmod/License.php';
}

require_once 'lib/Admin/AdminDispatcher.php';
require_once 'lib/Admin/Controller.php';


use WHMCS\Module\Addon\Leaseweb\Admin\AdminDispatcher;
use WHMCS\Module\Addon\Leaseweb\Client\ClientDispatcher;


function wmleaseweb_config() {
     return [
        "name" => "Leaseweb",
        'description' => 'Manage your leaseweb.com dedicated servers in whmcs',
        "version" => "5.8",
        "author" => "<a href='https://whmcsmod.com'><img src='../modules/addons/wmleaseweb/logo.png'></a>",
        "language" => "english",
        "fields" => [
            "lwkey_de" => array("FriendlyName" => "Leaseweb DE REGION api key", "Type" => "text", "Size" => "50"),
            "lwkey_us" => array("FriendlyName" => "Leaseweb US REGION api key", "Type" => "text", "Size" => "50"),
            "lwkey_nl" =>  array("FriendlyName" => "Leaseweb NL REGION api key", "Type" => "text", "Size" => "50"),
            "lwkey_sg" =>  array("FriendlyName" => "Leaseweb SG REGION api key", "Type" => "text", "Size" => "50"),
            "lwkey_uk" =>  array("FriendlyName" => "Leaseweb UK REGION api key", "Type" => "text", "Size" => "50"),
            "lwkey_hk" =>  array("FriendlyName" => "Leaseweb Hong Kong REGION api key", "Type" => "text", "Size" => "50"),
            "lwkey_au" =>  array("FriendlyName" => "Leaseweb Australia REGION api key", "Type" => "text", "Size" => "50"),
            "lwkey_ca" =>  array("FriendlyName" => "Leaseweb Canada REGION api key", "Type" => "text", "Size" => "50"),
            "lwwtemplate" => array ("FriendlyName" => "Disable Windows templates", "Type" => "yesno", "Description" => "Disable Microsoft Windows templates to not be charged on reinstalls" ),
            "lwreinstall" => array ("FriendlyName" => "Disable reinstall", "Type" => "yesno", "Description" => "Disable reinstall button on client area" ),
            "license" => array("FriendlyName" => "Whmcsmod module license", "Type" => "text", "Size" => "50"),
            "enotification" => array("FriendlyName" => "Bandwidth limit notification", "Type" => "text", "Size" => "3", "Description" => "% Send an email when the bandwidth usage is over this % quota", "Default" => "90"),
            "display_hardware" => array ("FriendlyName" => "Display hardware info", "Type" => "yesno", "Description" => "Diplay hardware info in admin service settings" ),
            "display_rdns" => array ("FriendlyName" => "Display reverse dns", "Type" => "yesno", "Description" => "Enable rdns edit in admin service settings" ),
            "display_rescue" => array ("FriendlyName" => "Display rescue/reinstall", "Type" => "yesno", "Description" => "Display rescue/reinstall option in admin service settings" ),
            "display_switch" => array ("FriendlyName" => "Display switch port status", "Type" => "yesno", "Description" => "Diplay switch status in admin service settings" ),  
            "display_password" => array ("FriendlyName" => "Display root/rescue password", "Type" => "yesno", "Description" => "Diplay root/rescue password in admin service settings" ), 
            "display_bandwidth" => array ("FriendlyName" => "Display bandwidth", "Type" => "yesno", "Description" => "Diplay network bandwidth in admin service settings" ),
        ]
    ];
}

function wmleaseweb_activate() {}

function wmleaseweb_deactivate() {}

function wmleaseweb_upgrade($vars) {}

function wmleaseweb_output($vars) {

    // Get common module parameters
    $modulelink = $vars['modulelink']; // eg. addonmodules.php?module=addonmodule
    $version = $vars['version']; // eg. 1.0
    $_lang = $vars['_lang']; // an array of the currently loaded language variables

    // Dispatch and handle request here. What follows is a demonstration of one
    // possible way of handling this using a very basic dispatcher implementation.

    $action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

    $results = \Whmcsmod\Leaseweb\License::validate( $vars['license'] );
    if( $results  != 1) {
        $html .= "<div class='errorbox' width='50px'><strong>Error: </strong> Module license invalid</div>";
        echo $html;
        return;
    }

    $dispatcher = new AdminDispatcher();
    $response = $dispatcher->dispatch($action, $vars);
    echo $response;
}


