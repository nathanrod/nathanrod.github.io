<?php

use WHMCS\Database\Capsule;
use WHMCS\Module\Addon\HostDzire\Admin\AdminDispatcher;
use WHMCS\Module\Addon\HostDzire\Client\ClientDispatcher;

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

if (!class_exists('Eqservers')){
    //require_once('../modules/servers/hostdzire/libs/Hostdzire.php');
}

function hostdzire_config()
{
    return [
        'name' => 'HostDZire reseller',
        'description' => 'HostDzire reseller addon',
        'author' => "<a href='https://hostdzire.com' target='_blank'><img height='50px' width='150px' src='../modules/addons/hostdzire/logo.png'></a>",
        'language' => 'english',
        'version' => '1.0',
        'fields' => [
            'apiurl' => [
                'FriendlyName' => 'Api url',
                'Type' => 'text',
                'Size' => 100
            ],
            'username' => [
                'FriendlyName' => 'Username',
                'Type' => 'text',
                'Size' => 50
            ],
            'password' => [
                'FriendlyName' => 'Password',
                'Type' => 'password',
                'Size' => 50
            ]
        ]
    ];
}
