<?php

use WHMCS\Module\Addon\Chartmogul\Whmcsmod as Whmcsmod;
use Illuminate\Database\Capsule\Manager as Capsule;

add_hook('AddTransaction', 1, function ($vars) {
    logModuleCall('chartmogul', 'Invoice refund hook', $params, '');
    require_once dirname(__FILE__).'/../../vendor/autoload.php';
    try {
        if (isset($vars['refundid']) && $vars['refundid']) {
            try {
                $row = Capsule::table('tbladdonmodules')->where('module', 'chartmogul')->get();
                foreach ($row as $setting) {
                    ${$setting->setting} = $setting->value;
                }
                \ChartMogul\Configuration::getDefaultConfiguration()->setAccountToken($chartmogulToken)->setSecretKey($chartmogulSecret);
                $invoiceId = $vars['invoiceid'];
                $invoice = Whmcsmod\Whmcs::getInvoiceById($invoiceId);
                $amount = $vars['amountout'];
                if ( $invoice['total'] > $amount ) {
                    // Partial refund
                    \WHMCS\Module\Addon\Chartmogul\Import::partialRefund($invoice, $amount);
                }else{
                    // Complete refund
                    $chartmogulInvoice = ChartMogul\Invoice::all([
                        'external_id' => $invoice['userid'] . '_' . $invoiceId,
                        'page' => 1,
                        'per_page' => 1
                    ]);
                    if ($chartmogulInvoice->total_pages) {
                        ChartMogul\Transactions\Refund::create([
                            "invoice_uuid" => $chartmogulInvoice[0]->uuid,
                            "date" => date("Y-m-d H:i:s"),
                            "result" => "successful"
                        ]);

                    }
                }
            } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
                logModuleCall('chartmogul', 'Invoice transaction refund', serialize($invoice), $e->getMessage());
            }
        }
    } catch (\Exception $e) {
        logModuleCall('chartmogul', 'Invoice transaction refund', $e->getMessage());
    }
});
