<?php

use Illuminate\Database\Capsule\Manager as Capsule;

try{
    $version = Capsule::table("tblconfiguration")->where("setting","version")->first()->value;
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
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/functions.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/RedirectMiddleware.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/psr7/src/Stream.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/PrepareBodyMiddleware.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/RequestOptions.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/guzzle/src/Handler/EasyHandle.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/PromiseInterface.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/Promise.php';
    if( substr($version,0,3) > "7.6"){ // Cannot redeclare Whmcsmod\GuzzleHttp\Promise\queue() hotfix
        include_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/functions.php';
    }
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/TaskQueueInterface.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/TaskQueue.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/psr7/src/MessageTrait.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/psr7/src/Response.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/FulfilledPromise.php';
    require_once dirname(__FILE__) . '/vendor/guzzlehttp/psr7/src/Request.php';
    require_once dirname(__FILE__) . '/vendor/zendframework/zend-diactoros/src/MessageTrait.php';
    if (!trait_exists('Whmcsmod\Zend\Diactoros\RequestTrait')) {
        require_once dirname(__FILE__) . '/vendor/zendframework/zend-diactoros/src/RequestTrait.php';
    }
    //require_once dirname(__FILE__) . '/vendor/guzzlehttp/promises/src/functions.php';
    require_once dirname(__FILE__) . '/vendor/zendframework/zend-diactoros/src/Response/InjectContentTypeTrait.php';

    require_once dirname(__FILE__).'/lib/Logs.php';
    require_once dirname(__FILE__).'/lib/Whmcsmod/License.php';
    require_once dirname(__FILE__).'/lib/Import.php';
    require_once dirname(__FILE__).'/lib/Customer.php';
    require_once dirname(__FILE__).'/lib/Datasource.php';
    require_once dirname(__FILE__).'/lib/Whmcsmod/Whmcs.php';
    require_once dirname(__FILE__).'/lib/Whmcsmod/Helpers.php';
    require_once dirname(__FILE__).'/hooks/client/add.php';
    require_once dirname(__FILE__).'/hooks/client/delete.php';
    require_once dirname(__FILE__).'/hooks/client/edit.php';
    require_once dirname(__FILE__).'/hooks/invoice/paid.php';
    require_once dirname(__FILE__).'/hooks/invoice/cancel.php';
    require_once dirname(__FILE__).'/hooks/invoice/refund.php';
    require_once dirname(__FILE__).'/hooks/service/terminate.php';
}catch( Exception $e ){
    logModuleCall('chartmogul', 'Loading hooks', null, $e->getMessage() );
}
