<?php
/**
 * Leaseweb Public Cloud – WHMCS Provisioning Module
 *
 * Manages the full lifecycle of Leaseweb Public Cloud instances:
 * create, suspend (stop), unsuspend (start), terminate, resize, and
 * exposes a full client-area UI with power management, credentials,
 * networking, rDNS, snapshots, reinstall, and remote console.
 *
 * API documentation: https://developer.leaseweb.com/docs/#tag/Public-Clouds
 * Base URL:          https://api.leaseweb.com/publicCloud/v1/
 *
 * Configuration (stored in the leasewebcloud addon module):
 *   apikey  – single Leaseweb API key (replaces old per-region keys)
 *
 * @package  leasewebcloud
 * @version  2.0.0
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

// -------------------------------------------------------------------------
// Autoload the Public Cloud API client and all endpoint classes
// -------------------------------------------------------------------------
require_once __DIR__ . "/lib/Leaseweb/src/LeaseWeb/HttpClient.php";
require_once __DIR__ . "/lib/Leaseweb/src/LeaseWeb/PublicCloudClient.php";
require_once __DIR__ . "/lib/Leaseweb/src/LeaseWeb/Endpoints/Instances.php";
require_once __DIR__ . "/lib/Leaseweb/src/LeaseWeb/Endpoints/Servers.php";
require_once __DIR__ . "/lib/Leaseweb/src/LeaseWeb/Endpoints/Power.php";
require_once __DIR__ . "/lib/Leaseweb/src/LeaseWeb/Endpoints/Credentials.php";
require_once __DIR__ . "/lib/Leaseweb/src/LeaseWeb/Endpoints/IPs.php";
require_once __DIR__ . "/lib/Leaseweb/src/LeaseWeb/Endpoints/Metrics.php";
require_once __DIR__ . "/lib/Leaseweb/src/LeaseWeb/Endpoints/Console.php";
require_once __DIR__ . "/lib/Leaseweb/src/LeaseWeb/Endpoints/Reinstall.php";
require_once __DIR__ . "/lib/Leaseweb/src/LeaseWeb/Endpoints/Snapshots.php";
require_once __DIR__ . "/lib/Leaseweb/src/LeaseWeb/Endpoints/ISOs.php";
require_once __DIR__ . "/lib/Leaseweb/src/LeaseWeb/Endpoints/NotificationSettings.php";
require_once __DIR__ . "/lib/Leaseweb/src/LeaseWeb/Endpoints/Monitoring.php";
require_once __DIR__ . "/lib/Leaseweb/src/LeaseWeb/Endpoints/Regions.php";
require_once __DIR__ . "/lib/Leaseweb/src/LeaseWeb/Endpoints/Images.php";
require_once __DIR__ . "/lib/Leaseweb/src/LeaseWeb/Endpoints/InstanceTypes.php";
require_once __DIR__ . "/lib/Leaseweb/src/LeaseWeb/Endpoints/SecurityGroups.php";

use Illuminate\Database\Capsule\Manager as Capsule;

// -------------------------------------------------------------------------
// Module metadata
// -------------------------------------------------------------------------

function leasewebcloud_MetaData(): array
{
    return [
        "DisplayName"       => "Leaseweb Public Cloud",
        "APIVersion"        => "1.1",
        "RequiresServer"    => true,
        "DefaultNonSSLPort" => "1111",
        "DefaultSSLPort"    => "1112",
    ];
}

// -------------------------------------------------------------------------
// Product configuration options
// -------------------------------------------------------------------------

/**
 * These configoptions appear on the WHMCS product configuration page.
 *
 *  1  Bandwidth limit (TB)          – auto-suspend threshold
 *  2  Allow remote access           – show/hide remote console button
 *  3  Allow reinstall               – show/hide reinstall button
 *  4  Allow password reset          – show/hide reset password button
 *  5  Allow snapshots               – show/hide snapshots button
 *  6  Region                        – instance region at provisioning time
 *  7  Instance Type                 – e.g. lsw.m3.large
 *  8  Image ID                      – e.g. UBUNTU_22_04_64BIT
 *  9  Contract Type                 – HOURLY | MONTHLY
 * 10  Contract Term                 – 0 | 1 | 3 | 6 | 12
 * 11  Root Disk Size (GB)           – integer
 * 12  Root Disk Storage Type        – CENTRAL | LOCAL
 */
function leasewebcloud_ConfigOptions(): array
{
    return [
        "Bandwidth limit" => [
            "Type"        => "text",
            "Size"        => "15",
            "Default"     => "100",
            "Description" => "Bandwidth limit to auto-suspend the service (in TB)",
        ],
        "Allow remote access" => [
            "Type"        => "yesno",
            "Description" => "Tick to enable remote console access",
        ],
        "Allow reinstall" => [
            "Type"        => "yesno",
            "Description" => "Tick to allow OS reinstalls",
        ],
        "Allow password reset" => [
            "Type"        => "yesno",
            "Description" => "Tick to enable password reset",
        ],
        "Allow snapshots" => [
            "Type"        => "yesno",
            "Description" => "Tick to allow snapshot management",
        ],
        "Region" => [
            "Type"        => "dropdown",
            "Options"     => (function () {
                try {
                    // Use the first configured API key to fetch live regions from the API
                    $row = Capsule::table('mod_wmleasewebcloud')
                        ->whereNotNull('apikey')
                        ->where('apikey', '!=', '')
                        ->first();
                    if ($row) {
                        $client   = new \LeaseWebCloud\PublicCloudClient(
                            htmlspecialchars_decode(trim($row->apikey))
                        );
                        $response = $client->regions()->list();
                        $names    = array_column($response['body']['regions'] ?? [], 'name');
                        if (!empty($names)) {
                            return implode(',', $names);
                        }
                    }
                } catch (\Exception $e) {}
                // Fallback: return any configured DB slugs, or known defaults
                try {
                    $rows = Capsule::table('mod_wmleasewebcloud')
                        ->whereNotNull('apikey')
                        ->where('apikey', '!=', '')
                        ->orderBy('region')
                        ->pluck('region')
                        ->toArray();
                    if (!empty($rows)) {
                        return implode(',', $rows);
                    }
                } catch (\Exception $e) {}
                return 'eu-west-3,us-east-1,ap-southeast-1';
            })(),
            "Description" => "Region (fetched live from the Leaseweb API)",
        ],
        "Instance Type" => [
            "Type"        => "dropdown",
            "Options"     => (function () {
                try {
                    $row = Capsule::table('mod_wmleasewebcloud')
                        ->whereNotNull('apikey')
                        ->where('apikey', '!=', '')
                        ->first();
                    if ($row) {
                        $client = new \LeaseWebCloud\PublicCloudClient(
                            htmlspecialchars_decode(trim($row->apikey))
                        );

                        // instanceTypes endpoint requires a region parameter —
                        // resolve the first available region from the API.
                        $regResponse = $client->regions()->list();
                        $regionName  = $regResponse['body']['regions'][0]['name'] ?? '';
                        if (empty($regionName)) {
                            throw new \Exception('No regions returned by API.');
                        }

                        // Paginate through all instance types for that region
                        $names      = [];
                        $totalCount = null;
                        $pageSize   = 50;
                        $offset     = 0;
                        do {
                            $response   = $client->instanceTypes()->list($regionName, $pageSize, $offset);
                            $page       = $response['body']['instanceTypes'] ?? [];
                            $totalCount = $totalCount ?? ($response['body']['_metadata']['totalCount'] ?? count($page));
                            $names      = array_merge($names, array_column($page, 'name'));
                            $offset    += $pageSize;
                        } while ($offset < $totalCount);

                        $names = array_values(array_filter(array_unique($names)));
                        sort($names);

                        logModuleCall(
                            'leasewebcloud',
                            'ConfigOptions:InstanceType',
                            ['region' => $regionName, 'totalCount' => $totalCount, 'fetched' => count($names)],
                            $response['body']
                        );

                        if (!empty($names)) {
                            return implode(',', $names);
                        }
                    }
                } catch (\Exception $e) {
                    logModuleCall('leasewebcloud', 'ConfigOptions:InstanceType:error', [], $e->getMessage());
                }
                return 'lsw.m3.large,lsw.m3.xlarge,lsw.m3.2xlarge';
            })(),
            "Description" => "Instance type (updated dynamically when Region changes)",
        ],
        "Image ID" => [
            "Type"        => "dropdown",
            "Options"     => (function () {
                try {
                    $row = Capsule::table('mod_wmleasewebcloud')
                        ->whereNotNull('apikey')
                        ->where('apikey', '!=', '')
                        ->first();
                    if ($row) {
                        $client   = new \LeaseWebCloud\PublicCloudClient(
                            htmlspecialchars_decode(trim($row->apikey))
                        );
                        $response = $client->images()->list(200);
                        $ids = array_values(array_filter(array_column(
                            $response['body']['images'] ?? [],
                            'id'
                        )));
                        sort($ids);
                        if (!empty($ids)) {
                            return implode(',', $ids);
                        }
                    }
                } catch (\Exception $e) {}
                return 'UBUNTU_22_04_64BIT,DEBIAN_11_64BIT,CENTOS_7_64BIT';
            })(),
            "Description" => "OS image (updated dynamically when Region changes)",
        ],
        "Contract Type" => [
            "Type"        => "dropdown",
            "Options"     => "HOURLY,MONTHLY",
            "Description" => "Billing contract type",
        ],
        "Contract Term" => [
            "Type"        => "dropdown",
            "Options"     => "0,1,3,6,12",
            "Description" => "Contract term in months ( select 0 if contract type is HOURLY )",
        ],
        "Root Disk Size" => [
            "Type"        => "text",
            "Size"        => "5",
            "Default"     => "5",
            "Description" => "Root disk size in GB",
        ],
        "Root Disk Storage Type" => [
            "Type"        => "dropdown",
            "Options"     => "LOCAL,CENTRAL",
            "Description" => "Central (network) or Local (NVMe) storage",
        ],
    ];
}

// -------------------------------------------------------------------------
// Internal helpers
// -------------------------------------------------------------------------

/**
 * Retrieve the Leaseweb API key for the given region from the addon module's
 * per-region keys table (mod_wmleasewebcloud).
 *
 * If $region is empty, falls back to the first configured region.
 */
function leasewebcloud_getApiKey(string $region = ''): string
{
    $query = Capsule::table('mod_wmleasewebcloud')
        ->whereNotNull('apikey')
        ->where('apikey', '!=', '');

    if (!empty($region)) {
        $query->where('region', $region);
    }

    $row = $query->first();

    if (!$row || empty(trim($row->apikey ?? ''))) {
        $label = $region ? "region '{$region}'" : 'any configured region';
        throw new \RuntimeException(
            "No Leaseweb API key configured for {$label}. " .
            "Please configure keys in Addons -> Leaseweb Public Cloud -> Settings."
        );
    }

    return htmlspecialchars_decode(trim($row->apikey));
}

/**
 * Build a PublicCloudClient for a specific region slug.
 * If $region is empty the first configured region's key is used.
 */
function leasewebcloud_buildClient(string $region = ''): \LeaseWebCloud\PublicCloudClient
{
    return new \LeaseWebCloud\PublicCloudClient(leasewebcloud_getApiKey($region));
}

/**
 * Build a PublicCloudClient using the region selected in configoption6 of
 * the service's product. This is the standard helper for all provisioning
 * and client-area functions that receive a $params array.
 */
function leasewebcloud_buildClientForService(array $params): \LeaseWebCloud\PublicCloudClient
{
    $region = trim($params['configoption6'] ?? '');
    return leasewebcloud_buildClient($region);
}

/**
 * Load the correct language file and return the $_LANG array.
 */
function leasewebcloud_getLang(array $params): array
{
    $lang = $_SESSION["Language"] ?? $params["clientsdetails"]["language"] ?? "";
    if (!$lang || $lang === "default") {
        $row  = Capsule::table("tblconfiguration")->where("setting", "Language")->first();
        $lang = $row->value ?? "english";
    }

    $langFile = __DIR__ . "/lang/{$lang}.php";
    $langFile = file_exists($langFile) ? $langFile : __DIR__ . "/lang/english.php";

    require $langFile;
    return $_LANG ?? [];
}

// -------------------------------------------------------------------------
// WHMCS provisioning functions
// -------------------------------------------------------------------------

/**
 * Provision a new Public Cloud instance when an order is activated.
 */
function leasewebcloud_CreateAccount(array $params): string
{
    try {
        $client = leasewebcloud_buildClientForService($params);

        $region              = $params["configoption6"]  ?? "eu-west-3";
        $instanceType        = $params["configoption7"]  ?? "lsw.m3.large";
        $imageId             = $params["configoption8"]  ?? "UBUNTU_22_04_64BIT";
        $contractType        = $params["configoption9"]  ?? "HOURLY";
        $contractTerm        = (int) ($params["configoption10"] ?? 1);
        $rootDiskSize        = (int) ($params["configoption11"] ?? 20);
        $rootDiskStorageType = $params["configoption12"] ?? "CENTRAL";

        $reference = sprintf(
            "whmcs-%s-%s",
            $params["userid"]    ?? "u",
            $params["serviceid"] ?? "s"
        );

        $launchOpts = [
            "region"              => $region,
            "type"                => $instanceType,
            "imageId"             => $imageId,
            "contractType"        => $contractType,
            "billingFrequency"    => 1,
            "reference"           => $reference,
            "rootDiskSize"        => $rootDiskSize,
            "rootDiskStorageType" => $rootDiskStorageType,
        ];

        // contractTerm is required by the API for all contract types.
        // For HOURLY the value is 0 (no minimum); for MONTHLY it is 1/3/6/12.
        $launchOpts["contractTerm"] = $contractTerm;



        $response   = $client->instances()->launch($launchOpts);
        $instanceId = $response["body"]["id"] ?? null;

        if (!$instanceId) {
            throw new \Exception("Launch succeeded but no instance ID was returned.");
        }

        Capsule::table("tblhosting")
            ->where("id", $params["serviceid"])
            ->update(["serveraccesshash" => $instanceId]);

        logModuleCall("leasewebcloud", __FUNCTION__, $params, $response["body"]);
        return "success";

    } catch (\Exception $e) {
        logModuleCall("leasewebcloud", __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

/**
 * Suspend an active service by stopping (powering off) the instance.
 */
function leasewebcloud_SuspendAccount(array $params): string
{
    try {
        leasewebcloud_buildClientForService($params)->power()->stop($params["serveraccesshash"]);
        logModuleCall("leasewebcloud", __FUNCTION__, $params, "stopped");
        return "success";
    } catch (\Exception $e) {
        logModuleCall("leasewebcloud", __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

/**
 * Unsuspend a suspended service by starting (powering on) the instance.
 */
function leasewebcloud_UnsuspendAccount(array $params): string
{
    try {
        leasewebcloud_buildClientForService($params)->power()->start($params["serveraccesshash"]);
        logModuleCall("leasewebcloud", __FUNCTION__, $params, "started");
        return "success";
    } catch (\Exception $e) {
        logModuleCall("leasewebcloud", __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

/**
 * Terminate a service by deleting the Public Cloud instance.
 */
function leasewebcloud_TerminateAccount(array $params): string
{
    try {
        $instanceId = $params["serveraccesshash"];
        if (empty($instanceId)) {
            return "No instance ID associated with this service.";
        }

        leasewebcloud_buildClientForService($params)->instances()->terminate($instanceId);
        logModuleCall("leasewebcloud", __FUNCTION__, $params, "terminated");
        return "success";

    } catch (\Exception $e) {
        logModuleCall("leasewebcloud", __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

/**
 * Resize the instance to a new type (called on package change).
 */
function leasewebcloud_ChangePackage(array $params): string
{
    try {
        $instanceId = $params["serveraccesshash"];
        $newType    = $params["configoption7"] ?? "";

        if (empty($newType)) {
            return "No instance type specified in product configuration.";
        }

        leasewebcloud_buildClientForService($params)->instances()->update($instanceId, ["type" => $newType]);
        logModuleCall("leasewebcloud", __FUNCTION__, $params, "resized to {$newType}");
        return "success";

    } catch (\Exception $e) {
        logModuleCall("leasewebcloud", __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

// -------------------------------------------------------------------------
// Admin area – service tab fields
// -------------------------------------------------------------------------

function leasewebcloud_AdminServicesTabFields(array $params): array
{
    try {
        if ($params["status"] !== "Active") {
            return [];
        }

        $client     = leasewebcloud_buildClientForService($params);
        $instanceId = $params["serveraccesshash"];
        $response   = $client->instances()->getDetails($instanceId);
        $info       = $response["body"];

        $ips = implode(", ", array_column($info["ips"] ?? [], "ip"));

        $eligibleTypes = [];
        try {
            $typeRes       = $client->instances()->getEligibleUpdateTypes($instanceId);
            $eligibleTypes = array_column($typeRes["body"]["instanceTypes"] ?? [], "name");
        } catch (\Exception $ignored) {}

        return [
            "Region"           => $info["region"] ?? "—",
            "Instance Type"    => $info["type"]   ?? "—",
            "State"            => $info["state"]  ?? "—",
            "vCPU"             => ($info["resources"]["cpu"]["value"] ?? "—") . " " . ($info["resources"]["cpu"]["unit"] ?? ""),
            "Memory"           => ($info["resources"]["memory"]["value"] ?? "—") . " " . ($info["resources"]["memory"]["unit"] ?? ""),
            "Root Disk"        => ($info["rootDiskSize"] ?? "—") . " GB (" . ($info["rootDiskStorageType"] ?? "—") . ")",
            "Operating System" => $info["image"]["name"] ?? "—",
            "IPs"              => $ips ?: "—",
            "Contract Type"    => $info["contract"]["type"] ?? "—",
            "Eligible Resizes" => implode(", ", $eligibleTypes) ?: "—",
        ];

    } catch (\Exception $e) {
        logModuleCall("leasewebcloud", __FUNCTION__, $params, $e->getMessage());
        return ["Error" => $e->getMessage()];
    }
}

// -------------------------------------------------------------------------
// Client area – overview page
// -------------------------------------------------------------------------

function leasewebcloud_ClientArea(array $params): array
{
    try {
        $_LANG      = leasewebcloud_getLang($params);
        $client     = leasewebcloud_buildClientForService($params);
        $instanceId = $params["serveraccesshash"];
        $success    = false;

        switch ($_POST["ma"] ?? "") {
            case "resetcredentials":
                $client->credentials()->resetPassword($instanceId);
                $success = true;
                break;
            case "rdns":
                $nowNulled = !empty($_POST["nulled"]);
                $wasNulled = ($_POST["nulled_was"] ?? "0") === "1";
                if ($nowNulled && !$wasNulled) {
                    $client->ips()->nullRouteIp($instanceId, $_POST["ipv4"] ?? "");
                } elseif (!$nowNulled && $wasNulled) {
                    $client->ips()->unnullRouteIp($instanceId, $_POST["ipv4"] ?? "");
                }
                if (!empty($_POST["rdns"])) {
                    $client->ips()->updateReverseDNS($instanceId, $_POST["ipv4"] ?? "", $_POST["rdns"]);
                }
                $success = true;
                break;
        }

        $response = $client->instances()->getDetails($instanceId);
        $info     = $response["body"];
        $ipList   = array_column($info["ips"] ?? [], "ip");

        return [
            "templatefile" => "templates/overview",
            "vars"         => [
                "le"             => 1,
                "lang"           => $_LANG,
                "region"         => $info["region"]  ?? "—",
                "instanceType"   => $info["type"]    ?? "—",
                "processor"      => ($info["resources"]["cpu"]["value"] ?? "—") . " " . ($info["resources"]["cpu"]["unit"] ?? ""),
                "memory"         => ($info["resources"]["memory"]["value"] ?? "—") . " " . ($info["resources"]["memory"]["unit"] ?? ""),
                "hardDisk"       => ($info["rootDiskSize"] ?? "—") . " GB (" . ($info["rootDiskStorageType"] ?? "—") . ")",
                "os"             => $info["image"]["name"] ?? "—",
                "ips"            => implode(" ", $ipList),
                "state"          => $info["state"]   ?? "—",
                "success"        => $success,
                "allowReinstall" => (bool) ($params["configoption3"] ?? false),
                "allowRemote"    => (bool) ($params["configoption2"] ?? false),
                "allowSnapshots" => (bool) ($params["configoption5"] ?? false),
            ],
        ];

    } catch (\Exception $e) {
        logModuleCall("leasewebcloud", __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return [
            "tabOverviewReplacementTemplate" => "error.tpl",
            "templateVariables"              => ["usefulErrorHelper" => $e->getMessage()],
        ];
    }
}

// -------------------------------------------------------------------------
// Client area – button array (sidebar links)
// -------------------------------------------------------------------------

function leasewebcloud_ClientAreaCustomButtonArray(array $params): array
{
    try {
        $_LANG          = leasewebcloud_getLang($params);
        $allowReinstall = (bool) ($params["configoption3"] ?? false);
        $allowRemote    = (bool) ($params["configoption2"] ?? false);
        $allowSnapshots = (bool) ($params["configoption5"] ?? false);

        $buttons = [
            $_LANG["sidebar"]["credentials"]                                        => "credentials",
            "<span style='color:red;'>" . $_LANG["sidebar"]["reboot"] . "</span>"  => "reboot",
            "<span style='color:red;'>" . $_LANG["sidebar"]["stop"]   . "</span>"  => "stop",
            "<span>" . $_LANG["sidebar"]["start"] . "</span>"                      => "start",
            $_LANG["sidebar"]["network"]                                            => "network",
            $_LANG["sidebar"]["rdns"]                                               => "rdns",
        ];

        if ($allowReinstall) {
            $buttons[$_LANG["sidebar"]["reinstall"]] = "reinstall";
        }
        if ($allowRemote) {
            $buttons[$_LANG["sidebar"]["console_access"]] = "rescue";
        }
        if ($allowSnapshots) {
            $label = $_LANG["sidebar"]["snapshots"] ?? "Snapshots";
            $buttons[$label] = "snapshots";
        }

        return $buttons;

    } catch (\Exception $e) {
        logModuleCall("leasewebcloud", __FUNCTION__, $params, $e->getMessage());
        return [];
    }
}

// -------------------------------------------------------------------------
// Client area – individual custom action pages
// -------------------------------------------------------------------------

function leasewebcloud_credentials(array $params)
{
    try {
        $_LANG      = leasewebcloud_getLang($params);
        $client     = leasewebcloud_buildClientForService($params);
        $instanceId = $params["serveraccesshash"];

        $listResponse = $client->credentials()->list($instanceId);
        $credentials  = [];

        foreach ($listResponse["body"]["credentials"] ?? [] as $cred) {
            $detail = $client->credentials()->getByType(
                $instanceId,
                "OPERATING_SYSTEM",
                $cred["username"]
            );
            $credentials[] = [
                "type"     => $detail["body"]["type"]     ?? "—",
                "username" => $detail["body"]["username"] ?? "—",
                "password" => $detail["body"]["password"] ?? "—",
            ];
        }

        return [
            "templatefile" => "templates/credentials",
            "vars"         => [
                "lang"               => $_LANG,
                "credentials"        => $credentials,
                "allowPasswordReset" => (bool) ($params["configoption4"] ?? false),
            ],
        ];

    } catch (\Exception $e) {
        logModuleCall("leasewebcloud", __FUNCTION__, $params, $e->getMessage());
        return $e->getMessage();
    }
}

function leasewebcloud_reboot(array $params): string
{
    try {
        leasewebcloud_buildClientForService($params)->power()->reboot($params["serveraccesshash"]);
        return "success";
    } catch (\Exception $e) {
        logModuleCall("leasewebcloud", __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

function leasewebcloud_stop(array $params): string
{
    try {
        leasewebcloud_buildClientForService($params)->power()->stop($params["serveraccesshash"]);
        return "success";
    } catch (\Exception $e) {
        logModuleCall("leasewebcloud", __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

function leasewebcloud_start(array $params): string
{
    try {
        leasewebcloud_buildClientForService($params)->power()->start($params["serveraccesshash"]);
        return "success";
    } catch (\Exception $e) {
        logModuleCall("leasewebcloud", __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

function leasewebcloud_network(array $params)
{
    try {
        $_LANG         = leasewebcloud_getLang($params);
        $client        = leasewebcloud_buildClientForService($params);
        $instanceId    = $params["serveraccesshash"];
        $from          = date("Y-m-01");
        $to            = date("Y-m-d");
        $oneMonthAgo   = new \DateTime("1 month ago");
        $lastMonthFrom = $oneMonthAgo->format("Y-m-01");
        $lastMonthTo   = $oneMonthAgo->format("Y-m-t");

        $currentMetrics = $client->metrics()->getDataTrafficMetrics($instanceId, $from, $to);
        $lastMetrics    = $client->metrics()->getDataTrafficMetrics($instanceId, $lastMonthFrom, $lastMonthTo);

        return [
            "templatefile" => "templates/network",
            "vars"         => [
                "lang"                  => $_LANG,
                "bandwidthCurrentMonth" => json_encode($currentMetrics),
                "bandwidthLastMonth"    => json_encode($lastMetrics),
            ],
        ];

    } catch (\Exception $e) {
        logModuleCall("leasewebcloud", __FUNCTION__, $params, $e->getMessage());
        return $e->getMessage();
    }
}

function leasewebcloud_rescue(array $params)
{
    try {
        $_LANG      = leasewebcloud_getLang($params);
        $client     = leasewebcloud_buildClientForService($params);
        $instanceId = $params["serveraccesshash"];
        $response   = $client->console()->getConsole($instanceId);

        return [
            "templatefile" => "templates/rescue",
            "vars"         => [
                "lang"       => $_LANG,
                "consoleUrl" => $response["body"]["url"] ?? "#",
            ],
        ];

    } catch (\Exception $e) {
        logModuleCall("leasewebcloud", __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

function leasewebcloud_reinstall(array $params)
{
    try {
        $_LANG      = leasewebcloud_getLang($params);
        $client     = leasewebcloud_buildClientForService($params);
        $instanceId = $params["serveraccesshash"];
        $success    = false;
        $error      = '';

        // Handle form submission posted back to this page
        if (!empty($_POST['ma']) && $_POST['ma'] === 'reinstall') {
            $imageId = trim($_POST['reinstallOs'] ?? '');
            if (empty($imageId)) {
                $error = 'Please select an operating system.';
            } else {
                try {
                    $client->reinstall()->reinstallInstance($instanceId, $imageId);
                    $success = true;
                } catch (\Exception $apiEx) {
                    $error = $apiEx->getMessage();
                    logModuleCall('leasewebcloud', __FUNCTION__, $params, $apiEx->getMessage());
                }
            }
        }

        $response = $client->reinstall()->listReinstallImages($instanceId);

        return [
            'templatefile' => 'templates/reinstall',
            'vars'         => [
                'lang'             => $_LANG,
                'operatingSystems' => $response['body']['images'] ?? [],
                'success'          => $success,
                'reinstallError'   => $error,
            ],
        ];

    } catch (\Exception $e) {
        logModuleCall('leasewebcloud', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

function leasewebcloud_rdns(array $params)
{
    try {
        $_LANG      = leasewebcloud_getLang($params);
        $client     = leasewebcloud_buildClientForService($params);
        $instanceId = $params["serveraccesshash"];
        $response   = $client->ips()->listIps($instanceId);

        return [
            "templatefile" => "templates/rdns",
            "vars"         => [
                "lang" => $_LANG,
                "ips"  => $response["body"]["ips"] ?? [],
            ],
        ];

    } catch (\Exception $e) {
        logModuleCall("leasewebcloud", __FUNCTION__, $params, $e->getMessage());
        return $e->getMessage();
    }
}

/**
 * Snapshot management page.
 *
 * POST actions: createSnapshot, restoreSnapshot, deleteSnapshot
 *
 * Note: The Public Cloud API allows only ONE snapshot per instance at a time.
 * The instance must be in RUNNING state to create a snapshot.
 */
function leasewebcloud_snapshots(array $params)
{
    try {
        $_LANG      = leasewebcloud_getLang($params);
        $client     = leasewebcloud_buildClientForService($params);
        $instanceId = $params["serveraccesshash"];
        $success    = false;

        switch ($_POST["ma"] ?? "") {
            case "createSnapshot":
                $client->snapshots()->createSnapshot($instanceId, trim($_POST["snapshotName"] ?? ""));
                $success = true;
                break;
            case "restoreSnapshot":
                if (!empty($_POST["snapshotId"])) {
                    $client->snapshots()->restoreSnapshot($instanceId, $_POST["snapshotId"]);
                    $success = true;
                }
                break;
            case "deleteSnapshot":
                if (!empty($_POST["snapshotId"])) {
                    $client->snapshots()->deleteSnapshot($instanceId, $_POST["snapshotId"]);
                    $success = true;
                }
                break;
        }

        $response  = $client->snapshots()->listSnapshots($instanceId);
        $snapshots = $response["body"]["snapshots"] ?? [];

        return [
            "templatefile" => "templates/snapshots",
            "vars"         => [
                "lang"      => $_LANG,
                "snapshots" => $snapshots,
                "success"   => $success,
            ],
        ];

    } catch (\Exception $e) {
        logModuleCall("leasewebcloud", __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

// -------------------------------------------------------------------------
// Usage update (automated bandwidth monitoring)
// -------------------------------------------------------------------------

function leasewebcloud_UsageUpdate(array $params): void
{
    try {
        $notificationRow   = Capsule::table("tbladdonmodules")
            ->where("module", "leasewebcloud")
            ->where("setting", "enotification")
            ->first();
        $notificationLimit = (int) ($notificationRow->value ?? 90);

        $serverId = $params["serverid"];
        $services = Capsule::table("tblhosting")
            ->where("server", $serverId)
            ->where("domainstatus", "Active")
            ->get();

        foreach ($services as $service) {
            try {
                $instanceId = $service->serveraccesshash;
                if (empty($instanceId)) {
                    continue;
                }

                $product   = Capsule::table("tblproducts")->where("id", $service->packageid)->first();
                $bdLimitTB = (int) ($product->configoption1 ?? 0);

                // Look up the region configured for this specific service (configoption6)
                $regionRow = Capsule::table('tblhostingconfigoptions as hco')
                    ->join('tblproductconfigoptionssub as pcos', 'pcos.id', '=', 'hco.optionid')
                    ->join('tblproductconfigoptions as pco', 'pco.id', '=', 'pcos.configid')
                    ->where('hco.relid', $service->id)
                    ->where('pco.optionname', 'Region')
                    ->select('pcos.optionname as region_slug')
                    ->first();
                $region = $regionRow->region_slug ?? '';

                $client   = leasewebcloud_buildClient($region);
                $dueDate  = $service->nextduedate;
                $dueParts = explode("-", $dueDate);
                $dueDay   = (int) $dueParts[2];

                if ($dueDay < (int) date("d")) {
                    $from = date("Y-m-{$dueDay}");
                    $to   = date("Y-m-d", strtotime("+1 month", strtotime($from)));
                } else {
                    $to   = date("Y-m-{$dueDay}");
                    $from = date("Y-m-d", strtotime("-1 month", strtotime($to)));
                }

                $bwResponse    = $client->metrics()->getDataTrafficMetrics($instanceId, $from, $to);
                $metrics       = $bwResponse["body"]["metrics"] ?? [];
                $downloadBytes = 0;

                foreach ($metrics["downPublic"]["values"] ?? [] as $v) {
                    $downloadBytes += (float) $v["value"];
                }

                $bdUsedMB = $downloadBytes / 1_000_000;
                $bdUsedTB = $bdUsedMB    / 1_000_000;

                Capsule::table("tblhosting")
                    ->where("id", $service->id)
                    ->update([
                        "bwusage"    => round($bdUsedMB, 2),
                        "bwlimit"    => $bdLimitTB * 1_000_000,
                        "lastupdate" => date("Y-m-d H:i:s"),
                    ]);

                if ($bdLimitTB > 0) {
                    $quotaPct = ($bdUsedTB / $bdLimitTB) * 100;

                    if ($quotaPct >= $notificationLimit) {
                        localAPI("sendemail", [
                            "messagename" => "leaseweb bandwidth quota limit",
                            "id"          => $service->userid,
                        ]);
                    }

                    if ($bdUsedTB > $bdLimitTB) {
                        localAPI("modulesuspend", [
                            "accountid"     => $service->id,
                            "suspendreason" => "Bandwidth overusage",
                        ]);
                    }
                }

            } catch (\Exception $serviceEx) {
                logModuleCall("leasewebcloud", "UsageUpdate:service", $service->id, $serviceEx->getMessage());
            }
        }

    } catch (\Exception $e) {
        logModuleCall("leasewebcloud", __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
    }
}

// -------------------------------------------------------------------------
// License validation (unchanged from original)
// -------------------------------------------------------------------------

function leasewebcloud_validate_license(string $licensekey, string $localkey = ""): mixed
{
    $whmcsurl             = "https://auth.whmcsmod.com/";
    $licensing_secret_key = "estafil0c0c0";
    $checkToken           = time() . md5(mt_rand(1_000_000_000, 9_999_999_999) . $licensekey);

    $postfields = [
        "licensekey"  => $licensekey,
        "domain"      => $_SERVER["SERVER_NAME"] ?? "",
        "ip"          => $_SERVER["SERVER_ADDR"] ?? $_SERVER["LOCAL_ADDR"] ?? "127.0.0.1",
        "dir"         => __DIR__,
        "check_token" => $checkToken,
    ];

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $whmcsurl . "verify.php",
        CURLOPT_POST           => 1,
        CURLOPT_POSTFIELDS     => $postfields,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_RETURNTRANSFER => 1,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);
    $data = curl_exec($ch);
    curl_close($ch);

    $results = [];
    if (!$data) {
        $results["status"] = "Invalid";
    } else {
        preg_match_all("/<(.*?)>([^<]+)<\/\1>/i", $data, $matches);
        foreach ($matches[1] as $k => $v) {
            $results[$v] = $matches[2][$k];
        }
    }

    if (!empty($results["md5hash"])) {
        if ($results["md5hash"] !== md5($licensing_secret_key . $checkToken)) {
            return "ERROR: LICENSE SERVER SIGNATURE INVALID";
        }
    }

    if (!isset($results["status"])) {
        return "ERROR: INVALID MODULE CHECK";
    }

    switch ($results["status"]) {
        case "Active":    return 1;
        case "Invalid":   return "ERROR: INVALID MODULE LICENSE";
        case "Expired":   return "ERROR: EXPIRED LICENSE";
        case "Suspended": return "ERROR: SUSPENDED LICENSE";
        default:
            return isset($results["h1"]) && $results["h1"] === "Not Found"
                ? "ERROR: LICENSE SERVER CONNECTION PROBLEM"
                : "ERROR: UNKNOWN LICENSE STATUS";
    }
}
