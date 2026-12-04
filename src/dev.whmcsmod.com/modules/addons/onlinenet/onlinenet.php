<?php

if (!function_exists('whmcsDecodeKey')) {
    function whmcsDecodeKey()
    {
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}
if (!class_exists('Onlinenet_Server')) {
    require_once '../modules/servers/onlinenet/lib/onlinenet/Transport.php';
    require_once '../modules/servers/onlinenet/lib/onlinenet/Server.php';
    require_once '../modules/servers/onlinenet/lib/onlinenet/Abuse.php';
    require_once '../modules/servers/onlinenet/lib/onlinenet/Network.php';
    require_once '../modules/servers/onlinenet/lib/onlinenet/Storage.php';
    require_once '../modules/servers/onlinenet/lib/onlinenet/User.php';
}

if (!class_exists('\Onlinenet\License')) {
    require_once '../modules/servers/onlinenet/lib/Whmcsmod/License.php';
}

use Illuminate\Database\Capsule\Manager as Capsule;
use WHMCS\Module\Addon\Onlinenet\Admin\AdminDispatcher;

function onlinenet_config()
{
    $configarray = [
        'name' => 'Online.net',
        'version' => '1.9',
        'author' => "<a href='https://whmcsmod.com'><img src='../modules/addons/onlinenet/logo.png'></a>",
        'language' => 'english',
        'description' => "Manage online.net dedicated servers. For more info visit our <a style='color:#4169E1;' href='https://docs.whmcsmod.com/index.php?title=Onlinenet'>Wiki</a>",
        'fields' => [
            'onkey' => ['FriendlyName' => 'Online.net api key', 'Type' => 'password', 'Size' => '50'],
            'license' => ['FriendlyName' => 'Whmcsmod module license', 'Type' => 'text', 'Size' => '50'],
            'backupOptionName' => ['FriendlyName' => 'Backup configurable option name',  'Type' => 'text', 'Size' => '50','Default' => 'Backup'],
            'windows' => ['FriendlyName' => 'Enable windows install template', 'Type' => 'yesno', 'Description' => 'Enable windows install in the client area. <strong>WARNING!</strong>, your account will be charged.'],
        ],
    ];

    return $configarray;
}

function onlinenet_activate()
{
    try {
        Capsule::schema()
            ->create(
                'mod_onlinenet_orders',
                function ($table) {
                    /** @var \Illuminate\Database\Schema\Blueprint $table */
                    $table->increments('id');
                    $table->string('order_id');
                    $table->integer('service_id');
                }
            );
        return [
            // Supported values here include: success, error or info
            'status' => 'success',
        ];
    } catch (\Exception $e) {
        return [
            // Supported values here include: success, error or info
            'status' => "error",
            'description' => 'Unable to create: ' . $e->getMessage(),
        ];
    }
}

function onlinenet_deactivate()
{
}

function onlinenet_upgrade($vars)
{
    $currentlyInstalledVersion = $vars['version'];
    if ($currentlyInstalledVersion < 1.8) {
        try {
            Capsule::schema()
             ->create(
                 'mod_onlinenet_orders',
                 function ($table) {
                     /** @var \Illuminate\Database\Schema\Blueprint $table */
                     $table->increments('id');
                     $table->string('order_id');
                     $table->integer('service_id');
                 }
             );
        } catch (\Exception $e) {
        }
    }
}

function onlinenet_output($vars)
{
    try {
        // Get common module parameters
        $modulelink = $vars['modulelink']; // eg. addonmodules.php?module=addonmodule
        $version = $vars['version']; // eg. 1.0
        $_lang = $vars['_lang']; // an array of the currently loaded language variables

        // Dispatch and handle request here. What follows is a demonstration of one
        // possible way of handling this using a very basic dispatcher implementation.

        $action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
        $results = \Whmcsmod\Onlinenet\License::validate($vars['license']);
        if ($results  != 1) {
            $html .= "<div class='errorbox' width='50px'><strong>Error: </strong> Module license invalid</div>";
            echo $html;
            return;
        }

        $dispatcher = new AdminDispatcher();
        $response = $dispatcher->dispatch($action, $vars);
        echo $response;
        return;
    } catch (\Exception $e) {
        logModuleCall('onlinenet', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        return $e->getMessage();
    }
}
