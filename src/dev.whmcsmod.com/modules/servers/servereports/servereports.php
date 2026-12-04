<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}


require_once dirname(__FILE__) . '/lib/Reports.php';

function servereports_MetaData()
{
    return array(
        'DisplayName' => 'Server bandwidth reports',
        'APIVersion' => '1.1', // Use API Version 1.1
        'RequiresServer' => true, // Set true if module requires a server to work
        'DefaultNonSSLPort' => '1111', // Default Non-SSL Connection Port
        'DefaultSSLPort' => '1112', // Default SSL Connection Port
    );
}

function servereports_ConfigOptions()
{
    return array(
        'Database Hostname' => array(
            'Type' => 'text',
        ),
        'Database Name' => array(
             'Type' => 'text',
        ),
        'Database Username' => array(
            'Type' => 'password',
        ),
        'Database Password' => array(
             'Type' => 'password',
        ),
        'Cron limit' => array(
              'Type' => 'text',
        ),

    );
}

function servereports_CreateAccount(array $params)
{
    try {
    } catch (Exception $e) {
        // Record the error in WHMCS's module log.
        logModuleCall(
            'servereports',
            __FUNCTION__,
            $params,
            $e->getMessage(),
            $e->getTraceAsString()
        );

        return $e->getMessage();
    }

    return 'success';
}

function servereports_SuspendAccount(array $params)
{
    try {
        // Call the service's suspend function, using the values provided by
        // WHMCS in `$params`.
    } catch (Exception $e) {
        // Record the error in WHMCS's module log.
        logModuleCall(
            'servereports',
            __FUNCTION__,
            $params,
            $e->getMessage(),
            $e->getTraceAsString()
        );

        return $e->getMessage();
    }

    return 'success';
}

function servereports_UnsuspendAccount(array $params)
{
    try {
        // Call the service's unsuspend function, using the values provided by
        // WHMCS in `$params`.
    } catch (Exception $e) {
        // Record the error in WHMCS's module log.
        logModuleCall(
            'servereports',
            __FUNCTION__,
            $params,
            $e->getMessage(),
            $e->getTraceAsString()
        );

        return $e->getMessage();
    }

    return 'success';
}

function servereports_TerminateAccount(array $params)
{
    try {
        // Call the service's terminate function, using the values provided by
        // WHMCS in `$params`.
    } catch (Exception $e) {
        // Record the error in WHMCS's module log.
        logModuleCall(
            'servereports',
            __FUNCTION__,
            $params,
            $e->getMessage(),
            $e->getTraceAsString()
        );

        return $e->getMessage();
    }

    return 'success';
}


function servereports_ClientArea(array $params)
{
    try {
        $client = new \Reports\Reports();
        $regions = $client->getRegions($params["serviceid"]);
        $settings = [];
        $reports = [];
        $templateFile = 'templates/overview.tpl';
        $success = false;

        if (isset($_POST["settings"])) {
            $templateFile = 'templates/settings.tpl';
            $settings = servereports_filterSettings($client->getSettings($params["serviceid"])->toArray(), $regions);
        } elseif (isset($_POST["save-settings"])) {
            $success = $client->saveSettings($_POST, $params['serviceid']);
            $settings = $client->getSettings($params["serviceid"])->toArray();
            $templateFile = 'templates/settings.tpl';
        } else {
            $reports = servereports_generateReports($client, $params["serviceid"], $regions);
        }

        $regions["all"] = "All regions";

        return array(
            'tabOverviewReplacementTemplate' => $templateFile,
            'templateVariables' => array(
                'success' => $success,
                'settings' => $settings,
                'regions' => $regions,
                'reports' => $reports
            ),
        );
    } catch (Exception $e) {
        logModuleCall(
            'servereports',
            __FUNCTION__,
            $params,
            $e->getMessage(),
            $e->getTraceAsString()
        );

        return array(
            'tabOverviewReplacementTemplate' => 'error.tpl',
            'templateVariables' => array(
                'usefulErrorHelper' => $e->getMessage(),
            ),
        );
    }
}

function servereports_filterSettings(array $settings, array $regions)
{
	foreach ($settings as $k => $setting) {
		$setting = (array)$setting;
	    if (!in_array($setting["region"], array_keys($regions))) {
            unset($settings[$k]);
        }
    }
    return $settings;
}

function servereports_generateReports($client, $serviceId, $regions)
{
    $reports = [];
    foreach ($regions as $k => $region) {
        $reports[$k] = $client->getReportsByRegion($serviceId, $k);
    }
    $reports["all"] = $client->getAllReports($serviceId);
    return $reports;
}

