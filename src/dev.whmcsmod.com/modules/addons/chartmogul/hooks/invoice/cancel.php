<?php


add_hook('InvoiceCancelled', 1, function (array $params) {
    require_once dirname(__FILE__).'/../../vendor/autoload.php';
    try {
    } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
        logModuleCall('chartmogul', 'Invoice paid', $invoice, $e->getMessage());
    }
});
