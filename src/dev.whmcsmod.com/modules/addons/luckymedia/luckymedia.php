<?php

use WHMCS\Database\Capsule;
use WHMCS\Module\Addon\Luckymedia\Admin\AdminDispatcher;
use WHMCS\Module\Addon\Luckymedia\Client\ClientDispatcher;

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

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
function luckymedia_config()
{
    return [
        // Display name for your module
        'name' => 'Luckymedia',
        // Description displayed within the admin interface
        'description' => 'This module provides a custom API',
        // Module author name
        'author' => "<img width='50px' src='../modules/addons/luckymedia/logo.png'>",
        // Default language
        'language' => 'english',
        // Version number
        'version' => '1.0',
        'fields' => [
            'appUrl' => [
                'FriendlyName' => 'App URL',
                'Type' => 'text',
                'Size' => '25',
                'Default' => '',
            ],
            'templateVariableName' => [
                'FriendlyName' => 'Template variable name',
                'Type' => 'text',
                'Size' => '25',
                'Default' => '',
            ],
            'resellerId' => [
                 'FriendlyName' => 'ENOM Account ID',
                 'Type' => 'password',
                 'Size' => '50',
                 'Default' => '',
             ],
             'resellerPassword' => [
                  'FriendlyName' => 'ENOM API key',
                  'Type' => 'password',
                  'Size' => '50',
                  'Default' => '',
              ],
              'testMode' => [
                   'FriendlyName' => 'ENOM sandbox mode',
                   'Type' => 'yesno',
                   'Description' => 'Tick to enable'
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
function luckymedia_activate()
{
    // Create custom tables and schema required by your module
    try {

        return [
            // Supported values here include: success, error or info
            'status' => 'success',
            'description' => ''
        ];
    } catch (\Exception $e) {
        return [
            // Supported values here include: success, error or info
            'status' => "error",
            'description' => 'Unable to activate addon luckymedia: ' . $e->getMessage(),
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
function luckymedia_deactivate()
{
    // Undo any database and schema modifications made by your module here
    try {
        return [
            // Supported values here include: success, error or info
            'status' => 'success',
            'description' => ''
        ];
    } catch (\Exception $e) {
        return [
            // Supported values here include: success, error or info
            "status" => "error",
            "description" => "Unable to deactivate addon luckymedia: {$e->getMessage()}",
        ];
    }
}

/**
 * Upgrade.
 *
 * Called the first time the module is accessed following an update.
 * Use this function to perform any required database and schema modifications.
 *
 * This function is optional.
 *
 * @see https://laravel.com/docs/5.2/migrations
 *
 * @return void
 */
function luckymedia_upgrade($vars)
{
    $currentlyInstalledVersion = $vars['version'];

}
