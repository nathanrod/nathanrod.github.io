<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

require_once '../modules/servers/oneprovider/lib/Oneprovider/Request.php';
require_once '../modules/servers/oneprovider/lib/Oneprovider/Server.php';

use WHMCS\Module\Addon\OneProvider\Admin\AdminDispatcher;

/**
 * Define addon module configuration parameters.
 *
 * Includes a number of required system fields including name, description,
 * author, language and version.
 *
 * Also allows you to define any configuration parameters that should be
 * presented to the user when activating and configuring the module. These
 * values are then made available in all module function calls.
 *
 * Examples of each and their possible configuration parameters are provided in
 * the fields parameter below.
 *
 * @return array
 */
function oneprovider_config()
{
    return array(
        'name' => 'Oneprovider', // Display name for your module
        'description' => 'Oneprovider.com server management.', // Description displayed within the admin interface
        'author' => "<a href='https://whmcsmod.com'><img src='../modules/addons/oneprovider/logo.png'></a>",
        'language' => 'english', // Default language
        'version' => '1.10', // Version number
        'fields' => array(
            // a text field type allows for single line text input
            'apiKey' => array(
                'FriendlyName' => 'API key',
                'Type' => 'password',
                'Size' => '100',
            ),
            // a password field type allows for masked text input
            'clientKey' => array(
                'FriendlyName' => 'Client key',
                'Type' => 'password',
                'Size' => '100'
            ),
            "license" => array("FriendlyName" => "Whmcsmod module license", "Type" => "text", "Size" => "50"),
        )
    );
}

/**
 * Activate.
 *
 * Called upon activation of the module for the first time.
 * Use this function to perform any database and schema modifications
 * required by your module.
 *
 * This function is optional.
 *
 * @return array Optional success/failure message
 */
function oneprovider_activate()
{
    return array(
        'status' => 'success', // Supported values here include: success, error or info
        'description' => 'Oneprovider addon activated.',
    );
}

/**
 * Deactivate.
 *
 * Called upon deactivation of the module.
 * Use this function to undo any database and schema modifications
 * performed by your module.
 *
 * This function is optional.
 *
 * @return array Optional success/failure message
 */
function oneprovider_deactivate()
{
    return array(
        'status' => 'success', // Supported values here include: success, error or info
        'description' => 'Oneprovider addon disabled',
    );
}

/**
 * Upgrade.
 *
 * Called the first time the module is accessed following an update.
 * Use this function to perform any required database and schema modifications.
 *
 * This function is optional.
 *
 * @return void
 */
function oneprovider_upgrade($vars)
{
}

/**
 * Admin Area Output.
 *
 * Called when the addon module is accessed via the admin area.
 * Should return HTML output for display to the admin user.
 *
 * This function is optional.
 *
 * @see AddonModule\Admin\Controller@index
 *
 * @return string
 */
function oneprovider_output($vars)
{
    // Get common module parameters
    $modulelink = $vars['modulelink']; // eg. addonmodules.php?module=addonmodule
    $version = $vars['version']; // eg. 1.0
    $_lang = $vars['_lang']; // an array of the currently loaded language variables

    // possible way of handling this using a very basic dispatcher implementation.

    $action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

    $dispatcher = new AdminDispatcher();
    $response = $dispatcher->dispatch($action, $vars);
    echo $response;
}


/**
 * Client Area Output.
 *
 * Called when the addon module is accessed via the client area.
 * Should return an array of output parameters.
 *
 * This function is optional.
 *
 * @see AddonModule\Client\Controller@index
 *
 * @return array
 */
function oneprovider_clientarea($vars)
{
    // Get common module parameters
    $modulelink = $vars['modulelink']; // eg. index.php?m=addonmodule
    $version = $vars['version']; // eg. 1.0
    $_lang = $vars['_lang']; // an array of the currently loaded language variables

    // Dispatch and handle request here. What follows is a demonstration of one
    // possible way of handling this using a very basic dispatcher implementation.

    $action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

    $dispatcher = new ClientDispatcher();
    return $dispatcher->dispatch($action, $vars);
}
