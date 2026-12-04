<?php

use Illuminate\Database\Capsule\Manager as Capsule;
use WHMCS\Module\Addon\Chartmogul\Whmcsmod as Whmcsmod;

add_hook('ClientEdit', 1, function (array $params) {
    logModuleCall('chartmogul', 'Edit client hook', $params, '');
    require_once dirname(__FILE__).'/../../vendor/autoload.php';
    try {
        $addonSettings = Whmcsmod\Whmcs::getAddonSettings();
        try{
            ChartMogul\Configuration::getDefaultConfiguration()->setAccountToken($addonSettings['chartmogulToken'])->setSecretKey($addonSettings['chartmogulSecret']);
            $dataSourceId =  \WHMCS\Module\Addon\Chartmogul\Datasource::getById( $addonSettings['chartmogulDataSource'] );
            if( !$dataSourceId ){
                $dataSourceId = \WHMCS\Module\Addon\Chartmogul\Datasource::create( $addonSettings['chartmogulDataSource'] );
            }
            $whmcsCustomer = Whmcsmod\Whmcs::getClientById($params['userid']);
            $whmcsCustomer->email = trim($whmcsCustomer->email);
            $email = \Whmcsmod\Helpers::isValidEmail($whmcsCustomer->email) ? $whmcsCustomer->email : $whmcsCustomer->id.'@novalidemail.com';

            if( $addonSettings['externalIdEmail'] ){ // Use email as external id is set in the addon settings
                $customer = \ChartMogul\Customer::findByExternalId([
                    'data_source_uuid' => $dataSourceId,
                    'external_id' => $whmcsCustomer->id,
                ]);
                $externalId = $customer?$whmcsCustomer->id:$email;
            }else{
                $externalId = $whmcsCustomer->id;
            }


            $customer= \WHMCS\Module\Addon\Chartmogul\Customer::getById($dataSourceId,$externalId);

            if ($customer) {
                $userData = [
                'name' => $params['firstname'] . ' ' . $params['lastname'],
                'email' => $email,
                'country' => $params['country'],
                'city' => $params['city'],
                'state' => $params['country'],
                'zip' => $params['postcode'],
                ];
                if ($params['companyname']) {
                    $userData['company'] = $params['companyname'];
                }
                $request = ChartMogul\Customer::update(['customer_uuid' => $customer->uuid], $userData);
            }
        } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
            logModuleCall('chartmogul', 'Update client', [$dataSourceId, $params['userid']], $e->getMessage());
        }
    }catch( \Exception $e ){
        logModuleCall('chartmogul', 'Update client', $e->getMessage());
    }
});
