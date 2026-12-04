<?php

use Illuminate\Database\Capsule\Manager as Capsule;

add_hook('ClientAdd', 1, function (array $params) {
    logModuleCall('chartmogul', 'Add client hook', $params, '');
    require_once dirname(__FILE__).'/../../vendor/autoload.php';
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'chartmogul')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $addonSettings = \WHMCS\Module\Addon\Chartmogul\Whmcsmod\Whmcs::getAddonSettings();
        $results = \Whmcsmod\Chartmogul\License::validate( $license );
        if( $results  != 1) {
            throw new \Exception($results);
        }
        try{
            if( !isset($addonSettings['trial_customers']) || !$addonSettings['trial_customers'] ){
                return;
            }
            ChartMogul\Configuration::getDefaultConfiguration()->setAccountToken($chartmogulToken)->setSecretKey($chartmogulSecret);
            $now = new Datetime();
            $dataSources = \ChartMogul\DataSource::all();
            foreach ($dataSources as $dataSource) {
                if ($dataSource->name == $chartmogulDataSource) {
                    $dataSourceId = $dataSource->uuid;
                }
            }

            $customer = \ChartMogul\Customer::findByExternalId([
                 'data_source_uuid' => $dataSourceId,
                 'external_id' => $params['email'],
             ]);
             if( $customer ){
                 return;
             }

            $userData = [
                'data_source_uuid' => $dataSourceId,
                'external_id' => $params['userid'],
                'name' => $params['firstname'].' '.$params['lastname'],
                'email' => $params['email'],
                'company' => $params['companyname'],
                'country' => $params['country'],
                'city' => $params['city'],
                'zip' => $params['postcode'],
                'lead_created_at' => $now->format('Y-m-d'),
            ];
            if ($params['companyname']) {
                $userData['company'] = $params['companyname'];
            }

            // Trial settings

            if( isset( $addonSettings['trial_start'] ) && $addonSettings['trial_start'] ){
                $userData['free_trial_started_at'] = $now->format('Y-m-d');
            }

            \ChartMogul\Customer::create($userData);
        } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
            logModuleCall('chartmogul', 'Add client', $userData, $e->getMessage());
        }
    }catch( \Exception $e ){
        logModuleCall('chartmogul', 'Add client', "error", $e->getMessage());
    }
});
