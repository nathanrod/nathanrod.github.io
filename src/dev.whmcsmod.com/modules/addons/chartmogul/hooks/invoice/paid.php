<?php

use WHMCS\Module\Addon\Chartmogul\Whmcsmod as Whmcsmod;
use Illuminate\Database\Capsule\Manager as Capsule;

add_hook('InvoicePaid', 1, function (array $params) {
    logModuleCall('chartmogul', 'Invoice paid hook', $params, '');
    require_once dirname(__FILE__).'/../../vendor/autoload.php';
    try {
        $addonSettings = Whmcsmod\Whmcs::getAddonSettings();
        try{
            \ChartMogul\Configuration::getDefaultConfiguration()->setAccountToken($addonSettings['chartmogulToken'])->setSecretKey($addonSettings['chartmogulSecret']);
            $invoiceId = $params['invoiceid'];
            $invoice = Whmcsmod\Whmcs::getInvoiceById($invoiceId);
            $userId = $invoice['userid'];
            $dataSourceId =  \WHMCS\Module\Addon\Chartmogul\Datasource::getById( $addonSettings['chartmogulDataSource'] );
            if( !$dataSourceId ){
                $dataSourceId = \WHMCS\Module\Addon\Chartmogul\Datasource::create( $addonSettings['chartmogulDataSource'] );
            }
            $whmcsCustomer = Whmcsmod\Whmcs::getClientById($userId);
            $email = \Whmcsmod\Helpers::isValidEmail($whmcsCustomer->email) ? $whmcsCustomer->email : $whmcsCustomer->id.'@novalidemail.com';
            if( $addonSettings['externalIdEmail'] ){ // Use email as external id is set in the addon settings
                $customer = \ChartMogul\Customer::findByExternalId([
                     'data_source_uuid' => $dataSourceId,
                     'external_id' => $userId,
                 ]);
                $externalId = $customer?$userId:$email;
            }else{
                $externalId = $whmcsCustomer->id;
            }

            // Find customer
            $customer= \WHMCS\Module\Addon\Chartmogul\Customer::getById($dataSourceId,$externalId);
            if( !$customer ){
                $trial = isset($addonSettings['trial_start'])?$addonSettings['trial_start']:false;
                $autoterminate = isset($addonSettings['trial_autoterminate'])?$addonSettings['trial_autoterminate']:false;
                $customer = \WHMCS\Module\Addon\Chartmogul\Customer::create($dataSourceId,$whmcsCustomer,$externalId,$trial,$autoterminate);
                if( !$customer ){ // If fails to create, log and stop
                    return;
                }
            }
            $currency = Whmcsmod\Whmcs::getClientCurrency($userId);
            \WHMCS\Module\Addon\Chartmogul\Import::importInvoice($dataSourceId,$customer->uuid, ['id' => $invoiceId, 'currencycode' => $currency->code, 'status' => 'Paid'], true);
        }catch (\ChartMogul\Exceptions\ChartMogulException $e) {
            logModuleCall('chartmogul', 'Invoice paid', $invoiceId,  $e->getMessage());
        }
    } catch (\Exception $e) {
        logModuleCall('chartmogul', 'Invoice paid', $invoiceId,  $e->getMessage());
    }
});
