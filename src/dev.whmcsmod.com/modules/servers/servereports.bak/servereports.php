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

    );
}

function servereports_CreateAccount(array $params)
{
    try {
    } catch (Exception $e) {
        // Record the error in WHMCS's module log.
        logModuleCall(
            'provisioningmodule',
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
            'provisioningmodule',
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
            'provisioningmodule',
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
            'provisioningmodule',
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
        $success = false;
        $settings = [];
        $regions = [];
        $reports = [];
        $client = new  \Reports\Reports();
        if(isset($_POST["settings"])) {
            $templateFile = 'templates/settings.tpl';
            $settings = $client->getSettings($params["serviceid"])->toArray();
        } elseif(isset($_POST["save-settings"])) {
            $success = $client->saveSettings($_POST, $params['serviceid']);
            $settings = $client->getSettings($params["serviceid"])->toArray();
            $templateFile = 'templates/settings.tpl';
        } else {
            $templateFile = 'templates/overview.tpl';
            $regions = $client->getRegions($params["serviceid"]);
            foreach ($regions as $k => $region ){
                $reports[$k] = $client->getReportsByRegion($params["serviceid"],$k);
            }

        }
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

        // In an error condition, display an error page.
        return array(
            'tabOverviewReplacementTemplate' => 'error.tpl',
            'templateVariables' => array(
                'usefulErrorHelper' => $e->getMessage(),
            ),
        );
    }
}
