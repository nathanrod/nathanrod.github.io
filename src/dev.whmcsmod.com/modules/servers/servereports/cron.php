<?php


function whmcsDecodeKey(){
    return base64_decode("X19XSE1DU01PRF9PS19f");
}


require dirname(__FILE__) ."/../../../init.php";
require_once dirname(__FILE__) . '/lib/Reports.php';
require_once dirname(__FILE__) . '/../wmleaseweb/lib/Leaseweb/Request.php';
require_once dirname(__FILE__) . '/../wmleaseweb/lib/Leaseweb/OperatingSystems.php';
require_once dirname(__FILE__) . '/../wmleaseweb/lib/Leaseweb/RescueImages.php';
require_once dirname(__FILE__) . '/../wmleaseweb/lib/Leaseweb/BareMetal.php';


try{

$client = new  \Reports\Reports();
$client->initialize();
$product = $client->getReportProduct();
$limit = $product->configoption5;
$existingReports = $client->getExistingReports();
$allReports = $client->getExistingReports(true);
$suspendedServices = $client->getSuspendedServices();


$client->purgeLastMonth();

$reportServices = $client->getReportServices($product,$existingReports);
$servers = \WHMCS\Database\Capsule::table("tblservers")
    ->where("type","wmleaseweb")->get();


foreach($reportServices as $reportService){
    $client->getReports($servers, $reportService, $existingReports, $allReports, $suspendedServices, $limit);
}

}catch(Exception $e){
    echo "Error" . $e->getMessage() ."\n";
}

