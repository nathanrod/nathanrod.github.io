<?php

require_once 'vendor/rmccue/requests/library/Requests.php';
require_once 'vendor/rmccue/requests/library/Requests/Hooker.php';
require_once 'vendor/rmccue/requests/library/Requests/Cookie/Jar.php';
require_once 'vendor/rmccue/requests/library/Requests/Cookie.php';
require_once 'vendor/rmccue/requests/library/Requests/Hooks.php';
require_once 'vendor/rmccue/requests/library/Requests/IRI.php';
require_once 'vendor/rmccue/requests/library/Requests/IDNAEncoder.php';
require_once 'vendor/rmccue/requests/library/Requests/Exception.php';
require_once 'vendor/rmccue/requests/library/Requests/Transport.php';
require_once 'vendor/rmccue/requests/library/Requests/Transport/cURL.php';
require_once 'vendor/rmccue/requests/library/Requests/Response.php';
require_once 'vendor/rmccue/requests/library/Requests/Utility/CaseInsensitiveDictionary.php';
require_once 'vendor/rmccue/requests/library/Requests/Response/Headers.php';

$urls = [
    "https://api.mspbackups.com/api/Users",
    "https://cp.whmcsmod.com/",
    "https://self-signed.badssl.com"
];

foreach($urls as $url){
    try{
        echo "Sending request to {$url}<br>\n";
        $response = Requests::get($url);
    }catch(Exception $e){
        echo "error: " . $e->getMessage();
    }
}

