<?php

require dirname(__FILE__) ."/../../../init.php";

require_once dirname(__FILE__) . '/../wmleaseweb/lib/Leaseweb/Request.php';
require_once dirname(__FILE__) . '/../wmleaseweb/lib/Leaseweb/OperatingSystems.php';
require_once dirname(__FILE__) . '/../wmleaseweb/lib/Leaseweb/RescueImages.php';
require_once dirname(__FILE__) . '/../wmleaseweb/lib/Leaseweb/BareMetal.php';
require_once dirname(__FILE__) . '/lib/Reports.php';


$client = new  \Reports\Reports();
$client->initialize();
$reportServices = $client->getReportServices();

foreach($reportServices as $reportService){

    // Get Leaseweb services from customer with the addon assigned

    $leasewebServers = \WHMCS\Database\Capsule::table("tblservers")
    ->where("type","wmleaseweb")->get();

    $client->getReports($leasewebServers, $reportService);
}
