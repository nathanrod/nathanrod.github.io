<?php

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

require_once dirname(__FILE__) . '/vendor/autoload.php';
require_once 'lib/Whmcsmod/Whmcs.php';
require_once 'lib/Whmcsmod/License.php';
require_once 'lib/Import.php';
require_once 'lib/Whmcsmod/Helpers.php';
require_once 'lib/Admin/AdminDispatcher.php';
require_once 'lib/Admin/Controller.php';

use Illuminate\Database\Capsule\Manager as Capsule;
use WHMCS\Module\Addon\Chartmogul\Admin\AdminDispatcher;
use WHMCS\Module\Addon\Chartmogul\Client\ClientDispatcher;

function chartmogul_config()
{
    return [
        'name' => 'Chartmogul', // Display name for your module
        'description' => 'This module syncronize whmcs with chartmogul.',
        'author' => "<a href='https://whmcsmod.com'><img src='../modules/addons/chartmogul/logo.png'></a>",
        'language' => 'english', // Default language
        'version' => '1.0', // Version number
        'fields' => [
            'whmcsAdmin' => [
                'FriendlyName' => 'Whmcs admin username',
                'Type' => 'text',
                'Size' => '100',
                'Description' => 'Whmcs admin username with whmcs API acces',
            ],

            'chartmogulDataSource' => [
                'FriendlyName' => 'Chartmogul data source',
                'Type' => 'text',
                'Size' => '100',
                'Default' => 'whmcs',
            ],
            'chartmogulToken' => [
                'FriendlyName' => 'Chartmogul account token',
                'Type' => 'password',
                'Size' => '100',
                'Default' => '',
            ],
            'chartmogulSecret' => [
                'FriendlyName' => 'Chartmogul secret key',
                'Type' => 'password',
                'Size' => '100',
                'Default' => '',
            ],
            'license' => [
                'FriendlyName' => 'Whmcsmod.com addon license', 
                'Type' => 'text', 
                'Size' => '50'
            ]
        ],
    ];
}

function chartmogul_activate()
{
    try {
        Capsule::schema()->create(
            'mod_chartmogul',
        function ($table) {
            /* @var \Illuminate\Database\Schema\Blueprint $table */
            $table->increments('id');
            $table->integer('last_imported');
            $table->timestamps('started_at');
            $table->boolean('completed');
        }
        );
    } catch (\Exception $e) {
        logModuleCall('chartmogul', 'Activate', null, $e->getMessage());
    }
}

function chartmogul_deactivate()
{
}

function chartmogul_upgrade($vars)
{
}

function chartmogul_output($vars)
{

    // Get common module parameters
    $modulelink = $vars['modulelink']; // eg. addonmodules.php?module=addonmodule
    $version = $vars['version']; // eg. 1.0
    $_lang = $vars['_lang']; // an array of the currently loaded language variables

    // Dispatch and handle request here. What follows is a demonstration of one
    // possible way of handling this using a very basic dispatcher implementation.

    $action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

    $results = \Whmcsmod\Chartmogul\License::validate( $vars['license'] );
    if( $results  != 1) {
        $html .= "<div class='errorbox' width='50px'><strong>Error: </strong> Module license invalid</div>";
        echo $html;
        return;
    }

    $dispatcher = new AdminDispatcher();
    $response = $dispatcher->dispatch($action, $vars);
    echo $response;
}

function chartmogul_clientarea($vars)
{
    // Get common module parameters
    $modulelink = $vars['modulelink']; // eg. index.php?m=addonmodule
    $version = $vars['version']; // eg. 1.0
    $_lang = $vars['_lang']; // an array of the currently loaded language variables

    // Get module configuration parameters
    $configTextField = $vars['Text Field Name'];
    $configPasswordField = $vars['Password Field Name'];
    $configCheckboxField = $vars['Checkbox Field Name'];
    $configDropdownField = $vars['Dropdown Field Name'];
    $configRadioField = $vars['Radio Field Name'];
    $configTextareaField = $vars['Textarea Field Name'];

    // Dispatch and handle request here. What follows is a demonstration of one
    // possible way of handling this using a very basic dispatcher implementation.

    $action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

    $dispatcher = new ClientDispatcher();

    return $dispatcher->dispatch($action, $vars);
}
