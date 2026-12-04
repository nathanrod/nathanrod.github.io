<?php

namespace Reports;

require_once dirname(__FILE__) . '/../../wmleaseweb/lib/Leaseweb/Request.php';
require_once dirname(__FILE__) . '/../../wmleaseweb/lib/Leaseweb/BareMetal.php';

use WHMCS\Database\Capsule;
use Leaseweb\BareMetal;
use DateTime;
use Exception;
use stdClass;

class Reports
{
    public const TABLE_NAME = "mod_servereports";
    public const SETTINGS_TABLE_NAME = "mod_servereports_settings";
    public const ADDON = "servereports";
    public const ALLOWED_REGIONS = ["de", "us", "nl", "sg", "uk", "hk", "au", "ca"];
    public const REGIONS_ENUM = [
        "de" => "Germany",
        "us" => "United States",
        "nl" => "Netherlands",
        "sg" => "Singapore",
        "uk" => "United Kingdom",
        "hk" => "Hong Kong",
        "au" => "Australia",
        "ca" => "Canada",
        "all" => "All regions",
    ];

    private function getDatabaseConnection($product)
    {
        $capsule = new Capsule();
        $config = [
            'driver'    => 'mysql',
            'host'      => $product->configoption1,
            'database'  => $product->configoption2,
            'username'  => $product->configoption3,
            'password'  => $product->configoption4,
            'charset'   => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix'    => '',
        ];
        $capsule->addConnection($config, $product->configoption2);
        return $capsule->getConnection($product->configoption2);
    }

    public function getDatabase()
    {
        $product = $this->getReportProduct();
        if (!$product) {
            throw new Exception("Report product not found");
        }
        return $this->getDatabaseConnection($product);
    }

    public function getLeasewebProducts()
    {
        return Capsule::table("tblproducts")->where("servertype", "wmleaseweb")->get();
    }

    public function getLeasewebProductsByRegion($region)
    {
        return Capsule::table("tblproducts")
            ->where("configoption1", $region)
            ->where("servertype", "wmleaseweb")
            ->get();
    }

    public function parseProductIds($product)
    {
        return $product->id;
    }

    public function getRegions($serviceId)
    {
        $regions = [];
        $service = Capsule::table("tblhosting")->where("id", $serviceId)->first();
        $products = $this->getLeasewebProducts()->toArray();
        $productIds = array_map([$this, 'parseProductIds'], $products);
        $leasewebServices = Capsule::table("tblhosting")
            ->where("userid", $service->userid)
            ->whereIn("packageid", $productIds)
            ->whereIn("domainstatus", ["Active","Suspended"])
            ->get();
        foreach ($leasewebServices as $leasewebService) {
            $product = Capsule::table("tblproducts")->where("id", $leasewebService->packageid)->first();
            $regions[$product->configoption1] = self::REGIONS_ENUM[$product->configoption1];
        }
        return array_unique($regions);
    }

    public function getReportByDate($serviceId, $date)
    {
        $client = $this->getDatabase();
        return $client->table(self::TABLE_NAME)
            ->where("timestamp", $date)
            ->where("service_id", $serviceId)
            ->first();
    }

    public function getReportsByRegion($serviceId, $region)
    {
        $service = Capsule::table("tblhosting")->where("id", $serviceId)->first();
        $products = $this->getLeasewebProductsByRegion($region)->toArray();
        $productIds = array_map([$this, 'parseProductIds'], $products);
        $customerActiveServices = Capsule::table("tblhosting")
            ->where("userid", $service->userid)
            ->whereIn("domainstatus",  ["Active","Suspended"])
            ->whereIn("packageid", $productIds)
            ->select("id")
            ->get();

        $reportServices = array_map(function ($service) {
            return $service->id;
        }, $customerActiveServices->toArray());
        $client = $this->getDatabase();
        $services = $client->table(self::TABLE_NAME)->whereIn("service_id", $reportServices)->get();

        return $this->calculateTotalBandwidth($services);
    }

    public function getAllReports($serviceId)
    {
        $service = Capsule::table("tblhosting")->where("id", $serviceId)->first();
        $products = $this->getLeasewebProducts()->toArray();
        $productIds = array_map([$this, 'parseProductIds'], $products);

        $customerActiveServices = Capsule::table("tblhosting")
            ->where("userid", $service->userid)
            ->whereIn("domainstatus",  ["Active","Suspended"])
            ->whereIn("packageid", $productIds)
            ->select("id")
            ->get();

        $reportServices = array_map(function ($service) {
            return $service->id;
        }, $customerActiveServices->toArray());
        $client = $this->getDatabase();
        $services = $client->table(self::TABLE_NAME)->whereIn("service_id", $reportServices)->get();
        return $this->calculateTotalBandwidth($services);
    }

    private function calculateTotalBandwidth($services)
    {
        $totalBandwidth = new stdClass();
        $totalCurrentIn = [];
        $totalCurrentOut = [];
        $totalLastIn = [];
        $totalLastOut = [];
        foreach ($services as $service) {
            $lastOutgoingValues = json_decode(base64_decode($service->last_incoming));
            $lastIncomingValues = json_decode(base64_decode($service->last_outgoing));

            $currentOutgoingValues = json_decode(base64_decode($service->current_incoming));
            $currentIncomingValues = json_decode(base64_decode($service->current_outgoing));

            $this->aggregateValues($lastIncomingValues, $totalLastIn);
            $this->aggregateValues($lastOutgoingValues, $totalLastOut);
            $this->aggregateValues($currentIncomingValues, $totalCurrentIn);
            $this->aggregateValues($currentOutgoingValues, $totalCurrentOut);
        }

        $totalBandwidth->last_outgoing = base64_encode(json_encode($totalLastOut));
        $totalBandwidth->last_incoming = base64_encode(json_encode($totalLastIn));
        $totalBandwidth->current_outgoing = base64_encode(json_encode($totalCurrentOut));
        $totalBandwidth->current_incoming = base64_encode(json_encode($totalCurrentIn));

        return $totalBandwidth;
    }

    private function aggregateValues($values, &$total)
    {
        foreach ($values as $k => $v) {
            if (!isset($total[$k])) {
                $total[$k] = (object) ['timestamp' => $v->timestamp, 'value' => 0];
            }
            $total[$k]->value += $v->value;
        }
    }

    public function getApiClient($region)
    {
        $client = new BareMetal();
        $row = Capsule::table('tbladdonmodules')->where('module', 'wmleaseweb')->where('setting', 'lwkey_' . $region)->first();
        $apiKey = htmlspecialchars_decode(trim($row->value));
        $client->setAuth($apiKey);
        return $client;
    }

    public function getLastMonthAverage($serverId, $region)
    {
        $client = $this->getApiClient($region);
        $oneMonthAgo = new DateTime('1 month ago');
        $lastAvgFrom = $oneMonthAgo->format("Y-m-01\T00:00:00\Z");
        $lastAvgTo = $oneMonthAgo->format("Y-m-t\T23:59:59\Z");
        return $client->getBandwidthMetrics($serverId, $lastAvgFrom, $lastAvgTo, "DAY", "AVG");
    }

    public function getLastMonth95($serverId, $region)
    {
        $client = $this->getApiClient($region);
        $oneMonthAgo = new DateTime('1 month ago');
        $last95From = $oneMonthAgo->format("Y-m-01\T00:00:00\Z");
        $last95To = $oneMonthAgo->format("Y-m-t\T23:59:59\Z");
        return $client->getBandwidthMetrics($serverId, $last95From, $last95To, "DAY");
    }

    public function getLastMonthUsage($serverId, $region)
    {
        $client = $this->getApiClient($region);
        $oneMonthAgo = new DateTime('1 month ago');
        $lastMonthFrom = $oneMonthAgo->format("Y-m-01\T00:00:00\Z");
        $lastMonthTo = $oneMonthAgo->format("Y-m-t\T23:59:59\Z");
        return $client->getDataTraffic($serverId, $lastMonthFrom, $lastMonthTo);
    }

    public function getCurrentMonthUsage($serverId, $region)
    {
        $client = $this->getApiClient($region);
        $currentMonth = new DateTime();
        $currentMonthFrom = $currentMonth->format("Y-m-01\T00:00:00\Z");
        $currentMonthTo = $currentMonth->format("Y-m-t\T23:59:59\Z");
        return $client->getDataTraffic($serverId, $currentMonthFrom, $currentMonthTo);
    }

    public function getCurrentMonthAverage($serverId, $region)
    {
        $client = $this->getApiClient($region);
        $currentMonth = new DateTime();
        $currentMonthFrom = $currentMonth->format("Y-m-01\T00:00:00\Z");
        $currentMonthTo = $currentMonth->format("Y-m-t\T23:59:59\Z");
        return $client->getBandwidthMetrics($serverId, $currentMonthFrom, $currentMonthTo, "DAY", "AVG");
    }

    public function getCurrentMonth95($serverId, $region)
    {
        $client = $this->getApiClient($region);
        $currentMonth = new DateTime();
        $currentMonthFrom = $currentMonth->format("Y-m-01\T00:00:00\Z");
        $currentMonthTo = $currentMonth->format("Y-m-t\T23:59:59\Z");
        return $client->getBandwidthMetrics($serverId, $currentMonthFrom, $currentMonthTo, "DAY");
    }

    public function getReports($leasewebServers, $reportService, $existingReports, $allReports, $suspendedServices, $limit)
    {
        $userId = $reportService->userid;
        $serverIds = array_map(function ($server) {
            return $server->id;
        }, $leasewebServers->toArray());
        $existingServiceIds = array_map(function ($report) {
            return $report->service_id;
        }, $existingReports);
        $suspendedServiceIds = array_map(function ($service) {
            return $service->id;
        }, $suspendedServices);

        // Fetch all services in one query
        $services = Capsule::table("tblhosting")
            ->where("userid", $userId)
            ->whereIn("server", $serverIds)
	    ->whereNotIn("id", $existingServiceIds)
            ->whereNotIn("id", $suspendedServiceIds)
            ->whereIn("domainstatus", ["Active","Suspended"])
            ->limit($limit)
            ->get();

        // Fetch all products in one query
        $productIds = $services->pluck('packageid')->toArray();
        $serviceProducts = Capsule::table("tblproducts")
            ->whereIn("id", $productIds)
            ->get()
            ->keyBy('id');

        // Fetch all reports in one query
        $serviceIds = $services->pluck('id')->toArray();

        foreach ($services as $service) {
            if (!isset($serviceProducts[$service->packageid])) {
                continue;
            }

            echo "Found report service with id {$service->id}\n";
            $serviceProduct = $serviceProducts[$service->packageid];

            echo "Updating bandwidth for service {$service->id}\n";
            $client = $this->getApiClient($serviceProduct->configoption1);
            $sid = $leasewebServers->firstWhere('id', $service->server)->accesshash;
            $server = $client->getServer($sid);
            if (isset($server->errorMessage)) {
                // Issue trying to get API details
            }
            if (isset($server->id)) {
                $metrics = new stdClass();
                $metrics->current = new stdClass();
                $metrics->last = new stdClass();
                $hasLast = false;
                if ( isset($allReports[$service->id]) && ($allReports[$service->id]->last_incoming == NULL)  ) {
                    $metricsLast = $this->getLastMonthUsage($sid, $serviceProduct->configoption1);
                    $metrics->last->usage = $metricsLast;
                } else {
                    $hasLast = true;
                }
                $metrics->current->usage = $this->getCurrentMonthUsage($sid, $serviceProduct->configoption1);
                $this->updateMetrics($service->id, $metrics, $hasLast);
            }
        }
    }

    public function updateMetrics($serviceId, $metrics, $hasLast)
    {
        $params = [
            "timestamp" => strtotime(date('Y-m-d')),
            "last_percentil95" => 0,
            "current_incoming" => base64_encode(json_encode($metrics->current->usage->metrics->DOWN_PUBLIC->values)),
            "current_outgoing" => base64_encode(json_encode($metrics->current->usage->metrics->UP_PUBLIC->values)),
            "current_percentil95" => 0,
            "last_average_in" => 0,
            "last_average_out" => 0,
            "current_average_in" => 0,
            "current_average_out" => 0,
        ];
        if (!$hasLast){
            $params["last_incoming"] = base64_encode(json_encode($metrics->last->usage->metrics->DOWN_PUBLIC->values));
            $params["last_outgoing"] = base64_encode(json_encode($metrics->last->usage->metrics->UP_PUBLIC->values));
        }
        $dbConnection = $this->getDatabase();
        $dbConnection->table(self::TABLE_NAME)
        ->updateOrInsert(
            ["service_id" => $serviceId],
            $params
        );
    }

    public function initialize($serviceId = 0)
    {
        $dbConnection = $this->getDatabase();
        if (!$dbConnection->getSchemaBuilder()->hasTable(self::TABLE_NAME)) {
            echo "Table " . self::TABLE_NAME . " not found, creating it...";
            $dbConnection->getSchemaBuilder()
                ->create(
                    self::TABLE_NAME,
                    function ($table) {
                        /** @var \Illuminate\Database\Schema\Blueprint $table */
                        $table->increments('id');
                        $table->integer('service_id');
                        $table->integer('timestamp');
                        $table->text('last_incoming');
                        $table->text('last_outgoing');
                        $table->text('last_average_in');
                        $table->text('last_average_out');
                        $table->text('last_percentil95');
                        $table->text('current_incoming');
                        $table->text('current_outgoing');
                        $table->text('current_average_in');
                        $table->text('current_average_out');
                        $table->text('current_percentil95');
                    }
                );
        }

        if ($serviceId && !$dbConnection->getSchemaBuilder()->hasTable(self::SETTINGS_TABLE_NAME)) {
            echo "Table mod_servereports_settings not found, creating it...";
            $dbConnection->getSchemaBuilder()
                ->create(
                    self::SETTINGS_TABLE_NAME,
                    function ($table) {
                        /** @var \Illuminate\Database\Schema\Blueprint $table */
                        $table->increments('id');
                        $table->integer('service_id');
                        $table->float('threshold');
                        $table->string('region');
                    }
                );

            foreach (self::ALLOWED_REGIONS as $region) {
                $dbConnection->table(self::SETTINGS_TABLE_NAME)
                    ->updateOrInsert(
                        ["region" => $region, "service_id" => $serviceId],
                        ["threshold" => 0]
                    );
            }
        }
    }

    public function getReportProduct()
    {
        return Capsule::table("tblproducts")
            ->where("servertype", self::ADDON)
            ->first();
    }

    public function getReportServices($product)
    {
        return Capsule::table("tblhosting")
            ->where("packageid", $product->id)
            ->get();
    }

    public function saveSettings(array $regions, $serviceId)
    {
        foreach ($regions as $region => $threshold) {
            if (in_array($region, self::ALLOWED_REGIONS)) {
                $this->initialize($serviceId);
                $dbConnection = $this->getDatabase();
                $dbConnection->table(self::SETTINGS_TABLE_NAME)
                    ->updateOrInsert(
                        ["region" => $region, "service_id" => $serviceId],
                        ["threshold" => $threshold]
                    );
            }
        }
        return true;
    }

    public function getSettings($serviceId)
    {
        $this->initialize($serviceId);
        $dbConnection = $this->getDatabase();
        return $dbConnection->table(self::SETTINGS_TABLE_NAME)->get();
    }

    public function getExistingReports($all = false)
    {
        $client = $this->getDatabase();
        if ($all) {
            return $client->table(self::TABLE_NAME)
                ->get()
                ->keyBy('service_id')->toArray();
        } else {
            return $client->table(self::TABLE_NAME)
                ->where("timestamp", strtotime(date("Y-m-d")))
                ->get()
                ->keyBy('service_id')->toArray();
        }
    }

    public function getSuspendedServices(){
        return Capsule::table("tblhosting")
	    ->where("domainstatus", "Suspended")
	    ->where("suspendreason","Due to Bandwidth Overage")
            ->get()->toArray();    
    }

    public function purgeLastMonth(){
        $purgeDate = strtotime(date("Y-m-01"));
        $client = $this->getDatabase();
        $results = $client->table(self::TABLE_NAME)
        ->where("timestamp","<",$purgeDate)
        ->update(
            [
                "last_incoming" => NULL,
                "last_outgoing" => NULL,
                "last_average_in" => NULL,
                "last_average_out" => NULL,
                "last_percentil95" => NULL,                
            ]
        );
    }
}

