<?php

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

require_once 'lib/Admin/AdminDispatcher.php';
require_once 'lib/Admin/Controller.php';


// Moved import to avoid guzzle version incompatibilities on daily cron

     require_once dirname(__FILE__) . '/vendor/autoload.php';

//TESTING
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/HandlerStack.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Handler/Proxy.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Handler/CurlMultiHandler.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Handler/CurlFactoryInterface.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Handler/CurlFactory.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Handler/CurlHandler.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Handler/StreamHandler.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Middleware.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/ClientInterface.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Client.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/RedirectMiddleware.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/psr7/src/Stream.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/PrepareBodyMiddleware.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/RequestOptions.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Handler/EasyHandle.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/PromiseInterface.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/Promise.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/TaskQueueInterface.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/TaskQueue.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/psr7/src/MessageTrait.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/psr7/src/Response.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/FulfilledPromise.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/psr7/src/Request.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/functions.php';
     require_once dirname(__FILE__) . '/vendor/zendframework/zend-diactoros/src/MessageTrait.php';
     require_once dirname(__FILE__) . '/vendor/zendframework/zend-diactoros/src/RequestTrait.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/functions.php';

     require_once 'autoload.php';
     spl_autoload_register('ChartmogulAutoLoad');



use Illuminate\Database\Capsule\Manager as Capsule;
use WHMCS\Module\Addon\Chartmogul\Admin\AdminDispatcher;
use WHMCS\Module\Addon\Chartmogul\Client\ClientDispatcher;

$version = Capsule::table("tblconfiguration")->where("setting","version")->first()->value;
if( substr($version,0,3) > "7.6"){ // Cannot redeclare Whmcsmod\GuzzleHttp\Promise\queue() hotfix
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/functions.php';
}
if( substr($version,0,3) < "9.0"){
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/psr7/src/functions.php';
}



function chartmogul_config(){

    return [
        'name' => 'Chartmogul', // Display name for your module
        'description' => 'This module syncronize whmcs with chartmogul.',
        'author' => "<a href='https://whmcsmod.com'><img src='../modules/addons/chartmogul/logo.png'></a>",
        'language' => 'english', // Default language
        'version' => '3.7', // Version number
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
            'chartmogulMinYear' => [
                 'FriendlyName' => 'Ignore clients created before',
                 'Type' => 'dropdown',
                 'Options' => array(
                    '1999' => '1999',
                    '2000' => '2000',
                    '2001' => '2001',
                    '2002' => '2002',
                    '2003' => '2003',
                    '2004' => '2004',
                    '2005' => '2005',
                    '2006' => '2006',
                    '2007' => '2007',
                    '2008' => '2008',
                    '2009' => '2009',
                    '2010' => '2010',
                    '2011' => '2011',
                    '2012' => '2012',
                    '2013' => '2013',
                    '2014' => '2014',
                    '2015' => '2015',
                    '2016' => '2016',
                    '2017' => '2017',
                    '2018' => '2018',
                    '2019' => '2019'
                ),
                'Default' => '1999',
                'Description' => 'Transactions made before 1999 are not supported by Chartmogul'
             ],

             'chartmogulMinClientId' => [
                 'FriendlyName' => 'Export starting from client id',
                 'Type' => 'text',
                 'Size' => '10',
                 'Default' => '1',
             ],
             'chartmogulMaxClientId' => [
                  'FriendlyName' => 'Export until client id',
                  'Type' => 'text',
                  'Size' => '10',
                  'Default' => '0',
                  'Description' => 'Set to 0 to ignore this parameter'
              ],

             'externalIdEmail' => [
                'FriendlyName' => 'Use customer email as external id',
                'Type' => 'yesno',
                'Description' => 'Tick to use the customer email as external email in Chartmogul instead of the customer id. NOT RECOMMENDED unless the client email field is locked',
            ],

            'chartmogulTimeZone' => [
                  'FriendlyName' => 'Timezone',
                  'Type' => 'dropdown',
                  'Options' => array(
                     '-12' => '(GMT -12:00) Eniwetok, Kwajalein',
                     '-11' => '(GMT -11:00) Midway Island, Samoa',
                     '-10' => '(GMT -10:00) Hawaii',
                     '-09' => '(GMT -9:00) Alaska',
                     '-08' => '(GMT -8:00) Pacific Time (US & Canada)',
                     '-07' => '(GMT -7:00) Mountain Time (US & Canada)',
                     '-06' => '(GMT -6:00) Central Time (US & Canada), Mexico City',
                     '-05' => '(GMT -5:00) Eastern Time (US & Canada), Bogota, Lima',
                     '-04' => '(GMT -4:00) (GMT -4:00) Atlantic Time (Canada), Caracas, La Paz',
                     '-03' => '(GMT -3:00) Brazil, Buenos Aires, Georgetown',
                     '-02' => '(GMT -2:00) Mid-Atlantic',
                     '-01' => '(GMT -1:00) Azores, Cape Verde Islands',
                     '+00' => '(GMT) Western Europe Time, London, Lisbon, Casablanca',
                     '+01' => '(GMT +1:00) Brussels, Copenhagen, Madrid, Paris',
                     '+02' => '(GMT +2:00) Kaliningrad, South Africa',
                     '+03' => '(GMT +3:00) Baghdad, Riyadh, Moscow, St. Petersburg',
                     '+04' => '(GMT +4:00) Abu Dhabi, Muscat, Baku, Tbilisi',
                     '+05' => '(GMT +5:00) Ekaterinburg, Islamabad, Karachi, Tashkent',
                     '+06' => '(GMT +6:00) Almaty, Dhaka, Colombo',
                     '+07' => '(GMT +7:00) Bangkok, Hanoi, Jakarta',
                     '+08' => '(GMT +8:00) Beijing, Perth, Singapore, Hong Kong',
                     '+09' => '(GMT +9:00) Tokyo, Seoul, Osaka, Sapporo, Yakutsk',
                     '+10' => '(GMT +10:00) Eastern Australia, Guam, Vladivostok',
                     '+11' => '(GMT +11:00) Magadan, Solomon Islands, New Caledonia',
                     '+12' => '(GMT +12:00) Auckland, Wellington, Fiji, Kamchatka',
                     '+13' => '(GMT +13:00) Apia, Nukualofa',
                     '+14' => '(GMT +14:00) Line Islands, Tokelau',
                 ),
                 'Description' => 'Your server timezone'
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

        try{
        Capsule::schema()->create(
             'mod_chartmogul_settings',
             function ($table) {
                 /* @var \Illuminate\Database\Schema\Blueprint $table */
                 $table->increments('id');
                 $table->string('name');
                 $table->string('value');
             }
        );
        }catch(\Exception $e){}

        try{
        Capsule::schema()->create(
              'mod_chartmogul_upgrades',
              function ($table) {
                  /* @var \Illuminate\Database\Schema\Blueprint $table */
                  $table->increments('id');
                  $table->integer('serviceid');
                  $table->string('oldbillingcycle');
                  $table->string('newbillingcycle');
                  $table->integer('oldpid');
                  $table->integer('newpid');
                  $table->timestamps();
              }
         );
         }catch(\Exception $e){}

        try{
        Capsule::schema()->create(
            'mod_chartmogul',
            function ($table) {
                /* @var \Illuminate\Database\Schema\Blueprint $table */
                $table->increments('id');
                $table->integer('last_imported');
                $table->timestamps();
                $table->boolean('completed');
            }
        );
        }catch(\Exception $e){}


        try{
        Capsule::schema()->create(
            'mod_chartmogul_logs',
            function ($table) {
                /* @var \Illuminate\Database\Schema\Blueprint $table */
                $table->increments('id');
                $table->string('data',500);
                $table->timestamps();
            }
        );
        }catch(\Exception $e){}

        try{    
        Capsule::schema()->create(
            'mod_chartmogul_cron',
            function ($table) {
                /* @var \Illuminate\Database\Schema\Blueprint $table */
                $table->increments('id');
                $table->integer('last_imported');
                $table->timestamps();
                $table->boolean('completed');
            }
        );
        }catch(\Exception $e){}

        try{
        Capsule::schema()->create(
            'mod_chartmogul_upgrades',
            function ($table) {
                /* @var \Illuminate\Database\Schema\Blueprint $table */
                $table->increments('id');
                $table->integer('serviceid');
                $table->string('oldbillingcycle');
                $table->string('newbillingcycle');
                $table->integer('oldpid');
                $table->integer('newpid');
                $table->timestamps();
            }

        );
        }catch(\Exception $e){}

    } catch (\Exception $e) {
        logModuleCall('chartmogul', 'Activate', null, $e->getMessage());
    }
}

function chartmogul_deactivate()
{
}

function chartmogul_upgrade($vars)
{
    try{
        $currentlyInstalledVersion = $vars['version'];
        if ($currentlyInstalledVersion < 2.0) {
            try{
            Capsule::schema()->create(
                'mod_chartmogul_logs',
                function ($table) {
                    /* @var \Illuminate\Database\Schema\Blueprint $table */
                   $table->increments('id');
                   $table->string('data',500);
                   $table->timestamps();
                }
            );
            }catch(Exception $e){
                 logModuleCall('chartmogul', 'upgrade addon', null, $e->getMessage());
            }
            try{
            Capsule::schema()->create(
                'mod_chartmogul_cron',
                function ($table) {
                    /* @var \Illuminate\Database\Schema\Blueprint $table */
                    $table->increments('id');
                    $table->integer('last_imported');
                    $table->timestamps();
                    $table->boolean('completed');
                }
            );
            }catch(Exception $e){
                 logModuleCall('chartmogul', 'upgrade addon', null, $e->getMessage());
            }

        }

        if ($currentlyInstalledVersion < 3.0) {
            Capsule::schema()->create(
              'mod_chartmogul_settings',
              function ($table) {
                  /* @var \Illuminate\Database\Schema\Blueprint $table */
                  $table->increments('id');
                  $table->string('name');
                  $table->string('value');
              }
          );

        }
        if( $currentlyInstalledVersion < 3.0 ){
           Capsule::schema()->create(
               'mod_chartmogul_upgrades',
               function ($table) {
                   /* @var \Illuminate\Database\Schema\Blueprint $table */
                   $table->increments('id');
                   $table->integer('serviceid');
                   $table->string('oldbillingcycle');
                   $table->string('newbillingcycle');
                   $table->integer('oldpid');
                   $table->integer('newpid');
                   $table->timestamps();
               }
          );

        }

        if( $currentlyInstalledVersion < 3.2 ){
            full_query("delete from mod_chartmogul_cron");
        }
    } catch (\Exception $e) {
        logModuleCall('chartmogul', 'upgrade addon', null, $e->getMessage());
    }


}

function chartmogul_output($vars)
{

    // Moved import to avoid guzzle version incompatibilities on daily cron

    require_once dirname(__FILE__) . '/vendor/autoload.php';

    //TESTING
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/HandlerStack.php'; 
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Handler/Proxy.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Handler/CurlMultiHandler.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Handler/CurlFactoryInterface.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Handler/CurlFactory.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Handler/CurlHandler.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Handler/StreamHandler.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Middleware.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/ClientInterface.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Client.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/psr7/src/functions.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/RedirectMiddleware.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/psr7/src/Stream.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/PrepareBodyMiddleware.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/RequestOptions.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Handler/EasyHandle.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/PromiseInterface.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/Promise.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/TaskQueueInterface.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/TaskQueue.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/psr7/src/MessageTrait.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/psr7/src/Response.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/FulfilledPromise.php';


    //TESTING

    require_once dirname(__FILE__) . '/lib/Whmcsmod/Whmcs.php';
    require_once dirname(__FILE__) . '/lib/Whmcsmod/License.php';
    require_once dirname(__FILE__) . '/lib/Import.php';
    require_once dirname(__FILE__) . '/lib/Logs.php';
    require_once dirname(__FILE__) . '/lib/Whmcsmod/Helpers.php';

    // Get common module parameters
    $modulelink = $vars['modulelink']; // eg. addonmodules.php?module=addonmodule
    $version = $vars['version']; // eg. 1.0
    $_lang = $vars['_lang']; // an array of the currently loaded language variables

    // Dispatch and handle request here. What follows is a demonstration of one
    // possible way of handling this using a very basic dispatcher implementation.

    $action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

    $results = \Whmcsmod\Chartmogul\License::validate( $vars['license'] );
    if( $results  != 1) {
        $html .= "<div class='errorbox' width='50px'><strong>" .  $results . "</div>";
        echo $html;
        return;
    }

    $dispatcher = new AdminDispatcher();
    $response = $dispatcher->dispatch($action, $vars);
    echo $response;
}

