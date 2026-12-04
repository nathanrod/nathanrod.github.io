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
            ->where("domainstatus", "Active")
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

        foreach ($services as $service) {
            $lastIncomingValues = $this->decodeAndSumValues($service->last_incoming);
            $lastOutgoingValues = $this->decodeAndSumValues($service->last_outgoing);
            $lastAverageInValues = $this->decodeAndSumValues($service->last_average_in);
            $lastAverageOutValues = $this->decodeAndSumValues($service->last_average_out);
            $lastPercentil95Values = $this->decodeAndSumValues($service->last_percentil95);

            $currentIncomingValues = $this->decodeAndSumValues($service->current_incoming);
            $currentOutgoingValues = $this->decodeAndSumValues($service->current_outgoing);
            $currentAverageInValues = $this->decodeAndSumValues($service->current_average_in);
            $currentAverageOutValues = $this->decodeAndSumValues($service->current_average_out);
            $currentPercentil95Values = $this->decodeAndSumValues($service->current_percentil95);

            $totalBandwidth->last_outgoing = base64_encode(json_encode($lastOutgoingValues));
            $totalBandwidth->last_incoming = base64_encode(json_encode($lastIncomingValues));
            $totalBandwidth->last_average_in = base64_encode(json_encode($lastAverageInValues));
            $totalBandwidth->last_average_out = base64_encode(json_encode($lastAverageOutValues));
            $totalBandwidth->last_percentil95 = base64_encode(json_encode($lastPercentil95Values));

            $totalBandwidth->current_outgoing = base64_encode(json_encode($currentOutgoingValues));
            $totalBandwidth->current_incoming = base64_encode(json_encode($currentIncomingValues));
            $totalBandwidth->current_average_in = base64_encode(json_encode($currentAverageInValues));
            $totalBandwidth->current_average_out = base64_encode(json_encode($currentAverageOutValues));
            $totalBandwidth->current_percentil95 = base64_encode(json_encode($currentPercentil95Values));
        }

        return $totalBandwidth;
    }

    private function decodeAndSumValues($encodedValues)
    {
        $values = json_decode(base64_decode($encodedValues));
        $summedValues = [];

        foreach ($values as $key => $value) {
            $summedValues[$key]->timestamp = $value->timestamp;
            if (!isset($summedValues[$key]->value)) {
                $summedValues[$key]->value = $value->value;
            } else {
                $summedValues[$key]->value += $value->value;
            }
        }

        return $summedValues;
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
        $lastAvgFrom = $oneMonthAgo->format("Y-m-01\TH:i:s.000\Z");
        $lastAvgTo = $oneMonthAgo->format("Y-m-t\TH:i:s.000\Z");
        return $client->getBandwidthMetrics($serverId, $lastAvgFrom, $lastAvgTo, "DAY", "AVG");
    }

    public function getLastMonth95($serverId, $region)
    {
        $client = $this->getApiClient($region);
        $oneMonthAgo = new DateTime('1 month ago');
        $last95From = $oneMonthAgo->format("Y-m-01\TH:i:s.000\Z");
        $last95To = $oneMonthAgo->format("Y-m-t\TH:i:s.000\Z");
        return $client->getBandwidthMetrics($serverId, $last95From, $last95To, "DAY");
    }

    public function getLastMonthUsage($serverId, $region)
    {
        $client = $this->getApiClient($region);
        $oneMonthAgo = new DateTime('1 month ago');
        $lastMonthFrom = $oneMonthAgo->format("Y-m-01\TH:i:s.000\Z");
        $lastMonthTo = $oneMonthAgo->format("Y-m-t\TH:i:s.000\Z");
        return $client->getDataTraffic($serverId, $lastMonthFrom, $lastMonthTo);
    }

    public function getCurrentMonthUsage($serverId, $region)
    {
        $client = $this->getApiClient($region);
        $currentMonth = new DateTime();
        $currentMonthFrom = $currentMonth->format("Y-m-01\TH:i:s.000\Z");
        $currentMonthTo = $currentMonth->format("Y-m-t\TH:i:s.000\Z");
        return $client->getDataTraffic($serverId, $currentMonthFrom, $currentMonthTo);
    }

    public function getCurrentMonthAverage($serverId, $region)
    {
        $client = $this->getApiClient($region);
        $currentMonth = new DateTime();
        $currentMonthFrom = $currentMonth->format("Y-m-01\TH:i:s.000\Z");
        $currentMonthTo = $currentMonth->format("Y-m-t\TH:i:s.000\Z");
        return $client->getBandwidthMetrics($serverId, $currentMonthFrom, $currentMonthTo, "DAY", "AVG");
    }

    public function getCurrentMonth95($serverId, $region)
    {
        $client = $this->getApiClient($region);
        $currentMonth = new DateTime();
        $currentMonthFrom = $currentMonth->format("Y-m-01\TH:i:s.000\Z");
        $currentMonthTo = $currentMonth->format("Y-m-t\TH:i:s.000\Z");
        return $client->getBandwidthMetrics($serverId, $currentMonthFrom, $currentMonthTo, "DAY");
    }

    public function getReports($leasewebServers, $reportService)
    {
        foreach ($leasewebServers as $leasewebServer) {
            $service = Capsule::table("tblhosting")
                ->where("userid", $reportService->userid)
                ->where("server", $leasewebServer->id)
                ->first();
            if ($service->id) {
                echo "Found report service with id {$service->id}\n";
                $serviceProduct = Capsule::table("tblproducts")
                    ->where("id", $service->packageid)
                    ->first();

                echo "Updating bandwidth for service {$service->id}\n";
                $client = $this->getApiClient($serviceProduct->configoption1);
                $sid = $leasewebServer->accesshash;

                if (!$this->getReportByDate($service->id, strtotime(date("Y-m-d")))) {
                    $server = $client->getServer($leasewebServer->accesshash);
                    if (isset($server->id)) {
                        $metrics = new stdClass();
                        $metrics->current->usage = $this->getCurrentMonthUsage($sid, $serviceProduct->configoption1);
                        $metrics->current->average = $this->getCurrentMonthAverage($sid, $serviceProduct->configoption1);
                        $metrics->current->percentil95 = $this->getCurrentMonth95($sid, $serviceProduct->configoption1);
                        $metrics->last->usage = $this->getLastMonthUsage($sid, $serviceProduct->configoption1);
                        $metrics->last->average = $this->getLastMonthAverage($sid, $serviceProduct->configoption1);
                        $metrics->last->percentil95 = $this->getLastMonth95($sid, $serviceProduct->configoption1);
                        $this->updateMetrics($service->id, $metrics);
                    }
                } else {
                    echo "Ignoring metrics for service {$service->id}\n";
                }
            }
        }
    }

    public function updateMetrics($serviceId, $metrics)
    {
        $dbConnection = $this->getDatabase();
        $dbConnection->table(self::TABLE_NAME)
            ->updateOrInsert(
                ["service_id" => $serviceId],
                [
                    "timestamp" => strtotime(date('Y-m-d')),
                    "last_incoming" => base64_encode(json_encode($metrics->last->usage->metrics->UP_PUBLIC->values)),
                    "last_outgoing" => base64_encode(json_encode($metrics->last->usage->metrics->UP_PUBLIC->values)),
                    "last_average_in" => base64_encode(json_encode($metrics->last->average->metrics->UP_PUBLIC->values)),
                    "last_average_out" => base64_encode(json_encode($metrics->last->average->metrics->UP_PUBLIC->values)),
                    "last_percentil95" => base64_encode(json_encode($metrics->last->percentil95->metrics->PUBLIC->values)),
                    "current_incoming" => base64_encode(json_encode($metrics->current->usage->metrics->UP_PUBLIC->values)),
                    "current_outgoing" => base64_encode(json_encode($metrics->current->usage->metrics->UP_PUBLIC->values)),
                    "current_average_in" => base64_encode(json_encode($metrics->current->average->metrics->UP_PUBLIC->values)),
                    "current_average_out" => base64_encode(json_encode($metrics->current->average->metrics->UP_PUBLIC->values)),
                    "current_percentil95" => base64_encode(json_encode($metrics->current->percentil95->metrics->PUBLIC->values)),
                ]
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

    public function getReportServices()
    {
        $product = $this->getReportProduct();
        if (!$product) {
            throw new Exception("Report product not found");
        }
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
}