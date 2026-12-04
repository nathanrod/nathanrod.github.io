<?php

use Illuminate\Database\Capsule\Manager as Capsule;

add_hook('AfterModuleTerminate', 1, function (array $params) {
    try {
        logModuleCall('chartmogul', 'Service termination hook', $params, '');
        require_once dirname(__FILE__).'/../../vendor/autoload.php';
        $row = Capsule::table('tbladdonmodules')->where('module', 'chartmogul')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $results = \Whmcsmod\Chartmogul\License::validate( $license );
        if( $results  != 1) {
            throw new \Exception($results);
        }
        $serviceId = $params['params']['serviceid'];
        $service = Capsule::table('tblhosting')->where('id', $serviceId )->first();
        try {
            \ChartMogul\Configuration::getDefaultConfiguration()->setAccountToken($chartmogulToken)->setSecretKey($chartmogulSecret);
            $dataSources = \ChartMogul\DataSource::all();
            foreach ($dataSources as $dataSource) {
                if ($dataSource->name == $chartmogulDataSource) {
                    $dataSourceId = $dataSource->uuid;
                }
            }

            $customer = ChartMogul\Customer::findByExternalId([
                'data_source_uuid' => $dataSourceId,
                'external_id' => $params['params']['userid'],
            ]);
            if ($customer) {
                $subscriptions = $customer->subscriptions();
                foreach ($subscriptions as $subscription) {
                    $externalId = explode('_', $subscription->external_id);
                    if ($externalId[1] == $serviceId) {
                        $today = new \DateTime($service->termination_date);
                        $today->modify('+30 seconds'); // Creation and termination datetime can't be the same.
                        $subscription->cancel($today->format('Y-m-d\TH:i:s\Z'));
                    }
                }
            }else{
                logModuleCall('chartmogul', 'Service terminate', $params['params'], 'Customer not found');
            }
        } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
            logModuleCall('chartmogul', 'Service terminate', $params['params'], $e->getMessage());
        }
    } catch (\Exception $e) {
        logModuleCall('chartmogul', 'Service terminate', $e->getMessage());
    }
});
