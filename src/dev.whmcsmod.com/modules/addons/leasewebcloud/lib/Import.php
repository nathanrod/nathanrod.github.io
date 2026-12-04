<?php

namespace WHMCS\Module\Addon\Chartmogul;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"


use Illuminate\Database\Capsule\Manager as Capsule;

class Import
{
    public static function importInvoice($customerId, $invoice, $hook = false)
    {
        if( !in_array( $invoice['status'],  ['Paid','Refunded'] )){
            return;
        }
        $lineItems = [];
        $transactions = [];
        $currency = $invoice['currencycode'];
        $invoice = Whmcsmod\Whmcs::getInvoiceById($invoice['id']);
        if (isset($invoice['transactions']['transaction']) && count($invoice['transactions']['transaction'])) {
            foreach ($invoice['transactions']['transaction'] as $transaction) {
                $transactionDate = $transaction['date'] ? $transaction['date'] : $invoice['date'];
                if ($transactionDate == '0000-00-00 00:00:00') {
                    $transactionDate = $invoice['date'];
                }
                $transactionType = ($transaction['refundid']) ? 'refund' : 'payment';
                $transactions[] = new \ChartMogul\Transactions\Payment([
                            'external_id' => $transaction['id'],
                            'date' => $transactionDate,
                            'type' => $transactionType,
                            'result' => 'successful',
                            ]);
            }
        }
        $services = Whmcsmod\Whmcs::getServicesByClientId($invoice['userid']);
        $domains = Whmcsmod\Whmcs::getDomainsByClientId($invoice['userid']);
        foreach ($invoice['items']['item'] as $item) {
            $oneTime = false;
            $pid = '';
            $sid = $item['relid'];
            if (!$sid) {
                $status = 'Cancelled';
                $oneTime = true;
            }
            $billingCycle = false;
            if (isset($domains['domains']['domain'])) {
                foreach ($domains['domains']['domain'] as $domain) {
                    if ($domain['id'] == $sid) {
                        $status = $domain['status'];
                        switch ($domain['regperiod']) {
                            case 1:
                                $billingCycle = 'Annually';
                                break;
                            case 2:
                                $billingCycle = 'Biennially';
                                break;
                            case 3:
                                $billingCycle = 'Triennially';
                                break;
                        }
                        $pid = 'DOMAIN';
                        $serviceDueDate = $domain['nextduedate'];
                        $serviceRegDate = $domain['regdate'];
                    }
                }
            }

            if (isset($services['products']['product'])) {
                foreach ($services['products']['product'] as $sv) {
                    if ($sv['id'] == $sid) {
                        $status = $sv['status'];
                        $billingCycle = $sv['billingcycle'];
                        $pid = $sv['pid'];
                        $serviceDueDate = $sv['nextduedate'];
                        $serviceRegDate = $sv['regdate'];
                    }
                }
            }
            if (!$billingCycle) {
                $status = 'Cancelled';
            }
            switch ($billingCycle) {
                case 'Monthly':
                    $suffix = 'MONTHLY';
                    $months = 1;
                    break;
                case 'Annually':
                    $suffix = 'ANNUALLY';
                    $months= 12;
                    break;
                case 'Biennially':
                    $suffix = 'BIENNIALLY';
                    $months = 24;
                    break;
                case 'Triennially':
                    $suffix = 'TRIENNIALLY';
                    $months = 36;
                    break;
                case 'Quarterly':
                    $suffix = 'QUARTERLY';
                    $months = 3;
                    break;
                case 'Semi-Annually':
                    $suffix = 'SEMIANNUALLY';
                    $months = 6;
                    break;
                case 'One Time':
                    $suffix = 'ONETIME';
                    break;
                default:
                    $month = 1;
                    $suffix = '';
            }
        }
        $planId = "{$pid}_{$suffix}";
        $plan = \ChartMogul\Plan::all(['external_id' => $planId])[0];
        if (!$plan) {
            $plan = \ChartMogul\Plan::all(['external_id' => 'DOES_NOT_EXIST'])[0];
            //$oneTime = true;
        }
        if ($item['amount'] < 0) {
            $discount = abs($item['amount']) * 100;
            $item['amount'] = 0;
        } else {
            $discount = 0;
        }
        $itemTax = round(($item['amount'] * ($invoice['taxrate'] / 100)) * 100);
        $itemAmount = ($item['amount'] * 100) + $itemTax;
        if (($suffix == 'ONETIME') || $oneTime) {
            $data = new \ChartMogul\LineItems\OneTime([
                            'description' => (string) utf8_encode(substr($item['description'], 0, 100)),
                            'amount_in_cents' => $itemAmount,
                            'quantity' => 1,
                            'discount_amount_in_cents' => $discount,
                            'tax_amount_in_cents' => $itemTax,
                        ]);

            $lineItems[] = $data;
        } else {
            if (!isset($serviceRegDate) || !$serviceRegDate) {
                $serviceRegDate = $invoice['date'];
            }
            if ($serviceRegDate == $serviceDueDate) {
                $fixDueDate = strtotime($serviceDueDate . " +{$month} month");
                $serviceDueDate = date('Y-m-d', $fixDueDate);
            }
            if ($serviceRegDate == '0000-00-00') {
                $serviceRegDate = $invoice['date'];
            }
           
            if (!isset($serviceDueDate) || !$serviceDueDate) {
                $serviceDueDate = \date('Y-m-d', \strtotime($serviceRegDate.' +1 day'));
            }
            if (!\Whmcsmod\Helpers::validateDate($serviceDueDate)) {
                $serviceDueDate = date('Y-m-d', strtotime($serviceRegDate.' +1 day'));
            }
            if (strtotime($serviceDueDate) < strtotime($serviceRegDate)) {
                $serviceDueDate = date('Y-m-d', strtotime($serviceRegDate.' +1 day'));
            }
            $planUuid = $plan->uuid;
            $data = new \ChartMogul\LineItems\Subscription([
                         'subscription_external_id' => 'SUB_'.$sid,
                         'plan_uuid' => $planUuid,
                         'service_period_start' => $serviceRegDate,
                         'service_period_end' => $serviceDueDate,
                         'amount_in_cents' => $itemAmount,
                         'quantity' => 1,
                         'discount_amount_in_cents' => $discount,
                         'tax_amount_in_cents' => $itemTax,
                     ]);
            if ($suffix != 'ONETIME' && !$oneTime & !$hook) {
                $today = date('Y-m-d');
                if (in_array( $status, ['Terminated','Cancelled','Fraud'] )) {
                    if ($serviceDueDate < $today) {
                        $data->cancelled_at = $serviceDueDate;
                    } else {
                        // Workaround for cancelled services with duedate greater than today
                        $fixedDueDate = new \DateTime($invoice['date']);
                        $fixedDueDate->modify("+ 2 minutes");
                        $data->cancelled_at = $fixedDueDate->format('Y-m-d\TH:i:s\Z');
                    }
                }
            }
            $lineItems[] = $data;
        }

        if (count($transactions)) {
            $invoicesArray = new \ChartMogul\Invoice([
                'external_id' => $invoice['userid'].'_'.$invoice['invoiceid'],
                'date' => $invoice['date'],
                    'currency' => $currency,
                    'line_items' => $lineItems,
                    'transactions' => $transactions,
                    'due_date' => $serviceDueDate,
                ]);
        } else {
            $invoicesArray = new \ChartMogul\Invoice([
                 'external_id' => $invoice['userid'].'_'.$invoice['invoiceid'],
                 'date' => $invoice['date'],
                 'currency' => $currency,
                 'line_items' => $lineItems,
                 'transactions' => [],
                 'due_date' => $serviceDueDate,
            ]);
        }
        if (!empty($invoicesArray)) {
            try {
                \ChartMogul\CustomerInvoices::create([
                        'customer_uuid' => $customerId,
                        'invoices' => [$invoicesArray],
                    ]);
            } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
                logModuleCall('chartmogul', 'Import invoice', [$invoicesArray], $e->getMessage());
            }
        }
    }

    public static function importPlans($vars)
    {
        try {
            $imported = [];
            \ChartMogul\Configuration::getDefaultConfiguration()->setAccountToken($vars['chartmogulToken'])->setSecretKey($vars['chartmogulSecret']);
            $dataSources = \ChartMogul\DataSource::all();
            foreach ($dataSources as $dataSource) {
                if ($dataSource->name == $vars['chartmogulDataSource']) {
                    $dataSourceId = $dataSource->uuid;
                }
            }
            $whmcsProducts = Whmcsmod\Whmcs::getProducts();
            if( $whmcsProducts['result'] != 'success' ){
                throw new \Exception($whmcsProducts['message']);
            }
            logModuleCall('chartmogul', 'Get whmcs plans', $whmcsProducts);
            try {
                \ChartMogul\Plan::create([
                    'data_source_uuid' => $dataSourceId,
                    'name' => 'DOMAIN_ANNUAL',
                    'interval_count' => 1,
                    'interval_unit' => 'year',
                    'external_id' => 'DOMAIN_ANNUALLY',
                ]);

                \ChartMogul\Plan::create([
                    'data_source_uuid' => $dataSourceId,
                    'name' => 'DOMAIN_BIENNIAL',
                    'interval_count' => 2,
                    'interval_unit' => 'year',
                    'external_id' => 'DOMAIN_BIENNIALLY',
                ]);

                \ChartMogul\Plan::create([
                    'data_source_uuid' => $dataSourceId,
                    'name' => 'DOMAIN_TRIENNIAL',
                    'interval_count' => 3,
                    'interval_unit' => 'year',
                    'external_id' => 'DOMAIN_TRIENNIALLY',
                ]);

                \ChartMogul\Plan::create([
                    'data_source_uuid' => $dataSourceId,
                    'name' => 'DOES_NOT_EXIST',
                    'interval_count' => 1,
                    'interval_unit' => 'month',
                    'external_id' => 'DOES_NOT_EXIST',
                ]);
            } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
                logModuleCall('chartmogul', 'Addon plans import start', $vars, $e->getMessage());
            }
            foreach ($whmcsProducts['products']['product'] as $product) {
                try {
                    if ($product['paytype'] == 'free') {
                        $request = \ChartMogul\Plan::create([
                            'data_source_uuid' => $dataSourceId,
                            'name' => $product['name'].'_FREE',
                            'interval_count' => 1,
                            'interval_unit' => 'month',
                            'external_id' => $product['pid'].'_FREE',
                        ]);
                        continue;
                    }

                    if ($product['paytype'] == 'onetime') {
                        $request = \ChartMogul\Plan::create([
                            'data_source_uuid' => $dataSourceId,
                            'name' => $product['name'].'_ONETIME',
                            'interval_count' => 1,
                            'interval_unit' => 'month',
                            'external_id' => $product['pid'].'_ONETIME',
                        ]);
                        continue;
                    }
                    \ChartMogul\Plan::create([
                            'data_source_uuid' => $dataSourceId,
                            'name' => $product['name'].'_MONTHLY',
                            'interval_count' => 1,
                            'interval_unit' => 'month',
                            'external_id' => $product['pid'].'_MONTHLY',
                        ]);
                    \ChartMogul\Plan::create([
                            'data_source_uuid' => $dataSourceId,
                            'name' => $product['name'].'_QUARTERLY',
                            'interval_count' => 3,
                            'interval_unit' => 'month',
                            'external_id' => $product['pid'].'_QUARTERLY',
                        ]);
                    \ChartMogul\Plan::create([
                            'data_source_uuid' => $dataSourceId,
                            'name' => $product['name'].'_SEMIANNUALLY',
                            'interval_count' => 6,
                            'interval_unit' => 'month',
                            'external_id' => $product['pid'].'_SEMIANNUALLY',
                        ]);
                    \ChartMogul\Plan::create([
                            'data_source_uuid' => $dataSourceId,
                            'name' => $product['name'].'_ANNUALLY',
                            'interval_count' => 1,
                            'interval_unit' => 'year',
                            'external_id' => $product['pid'].'_ANNUALLY',
                        ]);
                    \ChartMogul\Plan::create([
                            'data_source_uuid' => $dataSourceId,
                            'name' => $product['name'].'_BIENNIALLY',
                            'interval_count' => 2,
                            'interval_unit' => 'year',
                            'external_id' => $product['pid'].'_BIENNIALLY',
                         ]);
                    \ChartMogul\Plan::create([
                            'data_source_uuid' => $dataSourceId,
                            'name' => $product['name'].'_TRIENNIALLY',
                            'interval_count' => 3,
                            'interval_unit' => 'year',
                            'external_id' => $product['pid'].'_TRIENNIALLY',
                        ]);
                    $imported[] = $product['pid'];
                } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
                    logModuleCall('chartmogul', 'Addon plans import start', $vars, $e->getMessage());
                }
            }

            return ['completed' => 1, 'plans' => $imported];
        } catch (Exception $e) {
            logModuleCall('chartmogul', 'Addon plans import start', $vars, $e->getMessage());
        }
    }

    public static function getStatus($completed = 0)
    {
        $row = Capsule::table('mod_chartmogul')->where('completed', $completed)->orderBy('id', 'DESC')->get();

        return $row;
    }
    public static function importClients($vars, $resume = 0)
    {
        \ChartMogul\Configuration::getDefaultConfiguration()->setAccountToken($vars['chartmogulToken'])->setSecretKey($vars['chartmogulSecret']);
        $dataSources = \ChartMogul\DataSource::all();
        foreach ($dataSources as $dataSource) {
            if ($dataSource->name == $vars['chartmogulDataSource']) {
                $dataSourceId = $dataSource->uuid;
            }
        }
        if ($resume) {
            $status = \WHMCS\Module\Addon\Chartmogul\Import::getStatus();
            $lastImported = count($status) ? $status[0]->last_imported : 0;
        } else {
            $lastImported = 0;
        }
        $whmcsCustomers = Whmcsmod\Whmcs::getClients($lastImported);
        $customers = array_slice($whmcsCustomers, 0, 5);
        $lastCustomer = end($whmcsCustomers);
        $now = new \Datetime();
        $imported = [];

        foreach ($customers as $whmcsCustomer) {
            $invoices = Whmcsmod\Whmcs::getInvoicesByClientId($whmcsCustomer->id);
            $email = \Whmcsmod\Helpers::isValidEmail($whmcsCustomer->email) ? $whmcsCustomer->email : $whmcsCustomer->id.'@novalidemail.com';
            $name = $whmcsCustomer->firstname ? ($whmcsCustomer->firstname.' '.$whmcsCustomer->lastname) : 'no name';
            $userData = [
                    'data_source_uuid' => $dataSourceId,
                    'external_id' => $whmcsCustomer->id,
                    'name' => $name,
                    'email' => $email,
                    'country' => $whmcsCustomer->country,
                    'city' => $whmcsCustomer->city,
                    'zip' => $whmcsCustomer->postcode,
                    'lead_created_at' => $now->format('Y-m-d'),
                ];
            if ($whmcsCustomer->companyname) {
                $userData['company'] = $whmcsCustomer->companyname;
            }
            try {
                $request = \ChartMogul\Customer::create($userData);
            } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
                $request = \ChartMogul\Customer::findByExternalId([
                    'data_source_uuid' => $dataSourceId,
                    'external_id' => $whmcsCustomer->id,
                ]);
                logModuleCall('chartmogul', 'Addon clients import start', $userData, $e->getMessage());
            }
            foreach ($invoices['invoices']['invoice'] as $invoice) {
                try {
                    self::importInvoice($request->uuid, $invoice);
                } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
                    logModuleCall('chartmogul', 'Addon clients import invoice', $userData, $e->getMessage());
                }
            }
            $imported[] = $whmcsCustomer->id;
            $completed = ($lastCustomer->id == $whmcsCustomer->id) ? 1 : 0;
            if (!$lastImported) {
                Capsule::table('mod_chartmogul')->insert(['created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'), 'last_imported' => (int) $whmcsCustomer->id, 'completed' => $completed]);
            } else {
                Capsule::table('mod_chartmogul')->where('last_imported', $lastImported)->update(['updated_at' => date('Y-m-d H:i:s'), 'last_imported' => (int) $whmcsCustomer->id, 'completed' => $completed]);
            }
            $lastImported = $whmcsCustomer->id;
        }

        return ['completed' => $completed, 'clients' => $imported, 'pending' => (count($whmcsCustomers) - 5)];
    }

    /*
    *  Import a single client in Chartmogul
    *  @params integer $clientId
    *  @return chartmogul object
    */

    public static function importClient( $vars, $clientId ){
        try{
            \ChartMogul\Configuration::getDefaultConfiguration()->setAccountToken($vars['chartmogulToken'])->setSecretKey($vars['chartmogulSecret']);
            $dataSources = \ChartMogul\DataSource::all();
            foreach ($dataSources as $dataSource) {
                if ($dataSource->name == $vars['chartmogulDataSource']) {
                    $dataSourceId = $dataSource->uuid;
                }
            }
            $whmcsCustomer = Whmcsmod\Whmcs::getClientById($clientId);
            $invoices = Whmcsmod\Whmcs::getInvoicesByClientId($whmcsCustomer->id);
            $email = \Whmcsmod\Helpers::isValidEmail($whmcsCustomer->email) ? $whmcsCustomer->email : $whmcsCustomer->id.'@novalidemail.com';
            $name = $whmcsCustomer->firstname ? ($whmcsCustomer->firstname.' '.$whmcsCustomer->lastname) : 'no name';
            $now = new \Datetime();
            $userData = [
                    'data_source_uuid' => $dataSourceId,
                    'external_id' => $whmcsCustomer->id,
                    'name' => $name,
                    'email' => $email,
                    'country' => $whmcsCustomer->country,
                    'city' => $whmcsCustomer->city,
                    'zip' => $whmcsCustomer->postcode,
                    'lead_created_at' => $now->format('Y-m-d'),
                ];
            if ($whmcsCustomer->companyname) {
                $userData['company'] = $whmcsCustomer->companyname;
            }
            try {
                $customer = \ChartMogul\Customer::findByExternalId([
                    'data_source_uuid' => $dataSourceId,
                    'external_id' => $whmcsCustomer->id,
                ]);
                if ($customer) {
                    $customer->destroy();
                }
                $request = \ChartMogul\Customer::create($userData);
            } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
                logModuleCall('chartmogul', 'Addon clients import start', $userData, $e->getMessage());
                return $e->getMessage();
            }
            foreach ($invoices['invoices']['invoice'] as $invoice) {
                try {
                    self::importInvoice($request->uuid, $invoice);
                } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
                    logModuleCall('chartmogul', 'Addon clients import invoice', $userData, $e->getMessage());
                    return $e->getMessage();
                }
            }
            return $request->toArray();

        } catch (Exception $e) {
            logModuleCall('chartmogul', 'Import client', $e->getMessage());
        }
    }


}
