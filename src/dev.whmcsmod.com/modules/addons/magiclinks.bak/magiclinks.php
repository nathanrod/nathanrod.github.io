<?php

/**
 * Require any libraries needed for the module to function.
 * require_once __DIR__ . '/path/to/library/loader.php';
 *
 * Also, perform any initialization required by the service's library.
 */

use WHMCS\Database\Capsule;

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

function magiclinks_config()
{
    return [
        // Display name for your module
        'name' => 'RapidWeaver Magic Links',
        // Description displayed within the admin interface
        'description' => 'This module will generate RapidWeaver import links in the clientarea',
        // Module author name
        'author' =>  "<img width='50px' src='../modules/addons/magiclinks/logo.png'>",
        // Default language
        'language' => 'english',
        // Version number
        'version' => '1.0',
        'fields' => [
            // a text field type allows for single line text input
            'cpanel_module' => [
                'FriendlyName' => 'Cpanel module',
                'Type' => 'text',
                'Size' => '25',
                'Default' => 'cpanel',
            ],
        ]
    ];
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
 * @see https://developers.whmcs.com/advanced/db-interaction/
 *
 * @return array Optional success/failure message
 */
function magiclinks_activate()
{
    // Create custom tables and schema required by your module
    try {
        return [
            // Supported values here include: success, error or info
            'status' => 'success',
        ];
    } catch (\Exception $e) {
        return [
            // Supported values here include: success, error or info
            'status' => "error",
            'description' =>  $e->getMessage(),
        ];
    }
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
 * @see https://developers.whmcs.com/advanced/db-interaction/
 *
 * @return array Optional success/failure message
 */
function magiclinks_deactivate()
{
    // Undo any database and schema modifications made by your module here
    try {

        return [
            // Supported values here include: success, error or info
            'status' => 'success',
        ];
    } catch (\Exception $e) {
        return [
            // Supported values here include: success, error or info
            "status" => "error",
            "description" => $e->getMessage(),
        ];
    }
}

