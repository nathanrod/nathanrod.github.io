<?php

namespace WHMCS\Module\Addon\Chartmogul;

use Illuminate\Database\Capsule\Manager as Capsule;

class Import
{
    public static function importInvoices($customer, $invoices)
    {
        $whmcsUserId = $customer->external_id;
        $chartmogulUserId = $customer->uuid;
        $services = Whmcsmod\Whmcs::getServicesByClientId($whmcsUserId);
        $domains = Whmcsmod\Whmcs::getDomainsByClientId($whmcsUserId);
        $invoicesArray = [];
        foreach ($invoices['invoices']['invoice'] as $invoice) {
            if (!in_array($invoice['status'],  ['Paid', 'Refunded'])) {
                continue;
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
            }else{
                $transactions[] = new \ChartMogul\Transactions\Payment([
                    'external_id' => time(),
                    'date' => $invoice['duedate'],
                    'type' => 'payment',
                    'result' => 'successful',
                ]);
            }
            foreach ($invoice['items']['item'] as $item) {
                if( $item['type']  == 'Invoice' ){  // Ignore mass payment invoices
                     return;
                }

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
                    $months = 12;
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
                            'amount_in_cents' => (int) $itemAmount,
                            'quantity' => 1,
                            'discount_amount_in_cents' => (int) $discount,
                            'tax_amount_in_cents' => (int) $itemTax,
                        ]);

                $lineItems[] = $data;
            } else {
                if (!isset($serviceRegDate) || !$serviceRegDate) {
                    $serviceRegDate = $invoice['date'];
                }
                if ($serviceRegDate == $serviceDueDate) {
                    $fixDueDate = strtotime($serviceDueDate." +{$month} month");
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
                         'amount_in_cents' => (int)$itemAmount,
                         'quantity' => 1,
                         'discount_amount_in_cents' => (int)$discount,
                         'tax_amount_in_cents' => (int)$itemTax,
                     ]);
                if ($suffix != 'ONETIME' && !$oneTime & !$hook) {
                    $today = date('Y-m-d');
                    if (in_array($status, ['Terminated', 'Cancelled', 'Fraud'])) {
                        if ($serviceDueDate < $today) {
                            $data->cancelled_at = $serviceDueDate;
                        } else {
                            // Workaround for cancelled services with duedate greater than today
                        $fixedDueDate = new \DateTime($invoice['date']);
                            $fixedDueDate->modify('+ 2 minutes');
                            $data->cancelled_at = $fixedDueDate->format('Y-m-d\TH:i:s\Z');
                        }
                    }
                }
                $lineItems[] = $data;
            }
            }
            if (count($transactions)) {
                $invoicesArray[] = new \ChartMogul\Invoice([
                    'external_id' => $invoice['userid'].'_'.$invoice['invoiceid'],
                    'date' => $invoice['date'],
                    'currency' => $currency,
                    'line_items' => $lineItems,
                    'transactions' => $transactions,
                    'due_date' => $serviceDueDate,
                ]);
            } else {
                $invoicesArray[] = new \ChartMogul\Invoice([
                 'external_id' => $invoice['userid'].'_'.$invoice['invoiceid'],
                 'date' => $invoice['date'],
                 'currency' => $currency,
                 'line_items' => $lineItems,
                 'transactions' => [],
                 'due_date' => $serviceDueDate,
            ]);
            }
        }
        if (!empty($invoicesArray)) {
            try {
                \ChartMogul\CustomerInvoices::create([
                    'customer_uuid' => $chartmogulUserId,
                    'invoices' => $invoicesArray,
                ]);
            } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
                \WHMCS\Module\Addon\Chartmogul\Log::add( "Client id: {$invoice['userid']}, " . $e->getMessage());
                logModuleCall('chartmogul', 'Import invoice', [$invoicesArray], $e->getMessage());
            }
        }




    }

    public static function importInvoice($dataSourceId, $customerId, $invoice, $hook = false)
    {
        if (!in_array($invoice['status'],  ['Paid', 'Refunded'])) {
            return;
        }
        $lineItems = [];
        $transactions = [];
        if( isset(  $invoice['currencycode'] ) &&  $invoice['currencycode'] ){ // WHMCS 7.7.0 bug missing currency
            $currency = $invoice['currencycode'];
        }else{
            $currency = Whmcsmod\Whmcs::getClientCurrency($invoice["userid"]);
            $currency = $currency->code;
        }
        $invoice = Whmcsmod\Whmcs::getInvoiceById($invoice['id']);
        $addonSettings = Whmcsmod\Whmcs::getAddonSettings();
        $invoice['date'] .=  "T00:00:00" . $addonSettings['chartmogulTimeZone'] . ":00";
        $invoice['duedate'] .=  "T00:00:00" . $addonSettings['chartmogulTimeZone'] . ":00";
        if (isset($invoice['transactions']['transaction']) && count($invoice['transactions']['transaction'])) {
            foreach ($invoice['transactions']['transaction'] as $transaction) {
                $transaction['date'] .=  "T00:00:00" . $addonSettings['chartmogulTimeZone'] . ":00";
                $transactionDate = $transaction['date'] ? $transaction['date'] : $invoice['date'];
                if ($transactionDate == '0000-00-00 00:00:00' . "T00:00:00" . $addonSettings['chartmogulTimeZone'] . ":00") {
                    $transactionDate = $invoice['date'];
                }

                $transactionType = ($transaction['refundid']) ? 'refund' : 'payment';
                $transactionType = ( $invoice['total'] < 0 )?'refund':$transactionType; // Workaround for negative invoices
                $transactions[] = new \ChartMogul\Transactions\Payment([
                            'external_id' => $transaction['id'],
                            'date' => $transactionDate,
                            'type' => $transactionType,
                            'result' => 'successful',
                            ]);
            }
        }else{
            $transactions[] = new \ChartMogul\Transactions\Payment([
                'external_id' => time(),
                'date' => $invoice['duedate'],
                'type' => 'payment',
                'result' => 'successful',
            ]);
        }

        $services = Whmcsmod\Whmcs::getServicesByClientId($invoice['userid']);
        $domains = Whmcsmod\Whmcs::getDomainsByClientId($invoice['userid']);
        $productAddons = Whmcsmod\Whmcs::getAddonsByClientId($invoice['userid']);

        $discounts = [];
        foreach ($invoice['items']['item'] as $item) {
            if( $item['type']  == 'Invoice' ){  // Ignore mass payment invoices
                return;
            }

            if( $item['type']  == 'GroupDiscount' ){
                // Rewrite relid for group discounts
                $hasGroupDiscount = true;
            }else{
                $hasGroupDiscount = false;;
            }

            $oneTime = false;

            if( $item['type']  == 'Item' ){
                $oneTime = true;
            }
            $isConfigOptionUpgrade = false;
            $isUpgrade = ( $item['type']  == 'Upgrade' )?true:false;
            if( $isUpgrade){
                $upgradeDetails = \WHMCS\Database\Capsule::table('tblupgrades')->where('id',$item['relid'])->first();
                if( $upgradeDetails->type == 'configoptions'){
                    $isUpgrade = false; // Ignore configurable option upgrades to avoid MRR issues with product changes
                    $isConfigOptionUpgrade = true;
                }
            }
            $isTrial = false;
            $pid = '';
            $sid = $item['relid'];
            if (!$sid && !$hasGroupDiscount) {
                $status = 'Cancelled';
                $oneTime = true;
            }
            if( $isUpgrade ){
                $order = Capsule::table('tblorders')->where('invoiceid',$invoice['invoiceid'])->first();
                $upgrade = Capsule::table('tblupgrades')->where('orderid',$order->id)->first();
                $oldPid = $upgrade->originalvalue;
                $newPidArray = explode(',',$upgrade->newvalue);
                $newPid = $newPidArray[0];
                $sid = $upgrade->relid;
                $pid = $newPid;
                $product = Capsule::table('tblproducts')->where('id', $pid)->first();
                $oldProduct = Capsule::table('tblproducts')->where('id', $oldPid)->first();
                if( $oldProduct->autoterminatedays > 0 ){
                    $isTrial = true;
                }
                $pname = $product->name;
            }else{
                $order = Capsule::table('tblorders')->where('invoiceid',$invoice['invoiceid'])->first();
                $upgrade = Capsule::table('tblupgrades')->where('id',$sid)->first();
                if( $isConfigOptionUpgrade ){
                }else{
                }
                if( $upgrade && ($item['type']  == 'Upgrade') ){
                    if( $isConfigOptionUpgrade ){
                        $upgradeDetails = \WHMCS\Database\Capsule::table('tblupgrades')->where('id',$item['relid'])->first();
                        //$item['relid'] = $upgrade->relid; // Set the correct service id  rather than upgrade id
                        $item['relid'] = $upgradeDetails->relid; // Set the correct service id  rather than upgrade id
                        $sid = $item['relid'];
                        //$oneTime = true;
                        $upgrade = false; // Ignore configurable option upgrades to avoid MRR issues with product changes
                        $service = \WHMCS\Database\Capsule::table('tblhosting')->where('id',$sid)->first();
                        $pid = $service->packageid;
                    }else{
                        $pid = $upgrade->originalvalue;
                        $product = Capsule::table('tblproducts')->where('id', $pid)->first();
                        if($product->autoterminatedays == 0 ){
                            $pname = $product->name;
                        }else{  // if original is trial ignore
                            $newPidArray = explode(',',$upgrade->newvalue);
                            $pid = $newPidArray[0];
                            $product = Capsule::table('tblproducts')->where('id', $pid)->first();
                            $pname = $product->name;
                        }
                    }
                }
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
                        $serviceDueDate = $domain['nextduedate'] . "T00:00:00" . $addonSettings['chartmogulTimeZone'] . ":00";
                        $serviceRegDate = $domain['regdate'] . "T00:00:00" . $addonSettings['chartmogulTimeZone'] . ":00";
                        $serviceCancellationDate = $domain['nextduedate'] . "T00:00:00" . $addonSettings['chartmogulTimeZone'] . ":00";
                        $pname = 'DOMAIN';
                    }
                }
            }

            if( $item['type'] != 'Addon' ){
                if (isset($services['products']['product'])) {
                    foreach ($services['products']['product'] as $sv) {
                        if ($sv['id'] == $sid) {
                            $status = $sv['status'];
                            $billingCycle = $sv['billingcycle'];
                            if( $isUpgrade ){
                                $pid = $newPid;
                            }else{
                                if( !$pid ){
                                    $pid = $sv['pid'];
                                }
                                if( !$pname ){
                                    $pname = $sv['name'];
                                }
                            }
                            $serviceDueDate = $sv['nextduedate'] . "T00:00:00" . $addonSettings['chartmogulTimeZone'] . ":00";
                            $serviceRegDate = $sv['regdate'] . "T00:00:00" . $addonSettings['chartmogulTimeZone'] . ":00";
                            $serviceCancellationDate = $sv['nextduedate'] . "T00:00:00" . $addonSettings['chartmogulTimeZone'] . ":00";

                            $recurringAmount = $sv['recurringamount'] * 100;
                            $firstPaymentAmount = $sv['firstpaymentamount'] *  100;
                            $itemTax = round(($item['amount'] * ($invoice['taxrate'] / 100)) * 100);
                            $hasFirstPayment = false;
                            if( ($firstPaymentAmount != $recurringAmount) && ( ( $item['amount'] * 100 )  == $firstPaymentAmount ) ){
                                // First payment
                                $hasFirstPayment = true;
                                $tax = round( ($firstPaymentAmount - $recurringAmount) * ($invoice['taxrate'] / 100 ) );
                                $amountInCents = $firstPaymentAmount - $recurringAmount + $tax;
                                $data = new \ChartMogul\LineItems\OneTime([
                                    'description' => (string) utf8_encode(substr('First payment prorated', 0, 100)),
                                    'amount_in_cents' => (int) $amountInCents,
                                    'quantity' => 1,
                                    'discount_amount_in_cents' => 0,
                                    'tax_amount_in_cents' => (int) $tax,
                                ]);
                                $lineItems[] = $data;
                            }
                        }
                    }
                }
            }

            if( $item['type'] == 'Addon' ){
                foreach ($productAddons as $sv) {
                     if ($sv->id == $sid) {
                         $status = $sv->status;
                         $billingCycle = $sv->billingcycle;
                         if( !$pid ){
                             $pid = $sv->addonid;
                         }
                         if( !$pname ){
                             $pname = $sv->name;
                         }
                         // FIX recurring date
                       
                         $serviceDueDate = $sv->nextduedate . "T00:00:00" . $addonSettings['chartmogulTimeZone'] . ":00";
                         $serviceRegDate = $sv->regdate . "T00:00:00" . $addonSettings['chartmogulTimeZone'] . ":00";
                         $serviceCancellationDate = $sv->nextduedate . "T00:00:00" . $addonSettings['chartmogulTimeZone'] . ":00";
                         $recurringAmount = $sv->recurring * 100;
                         $firstPaymentAmount = $sv->recurring *  100;
                         $itemTax = round(($item['amount'] * ($invoice['taxrate'] / 100)) * 100);
                         $hasFirstPayment = false;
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
                    $months = 12;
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
                    $months = 1;
                    break;
                case 'onetime':
                    $suffix = 'ONETIME';
                    $months = 1;
                    break;
                default:
                    $months = 1;
                    $suffix = '';
            }
            
            // Set invoice billing cycle
            $invoiceDateArray = explode('-',$invoice['datepaid']);
            if( !$serviceRegDate){ // Recurring invoice with no product assigned
                $onetime = true;
            }else{
                $dueDate = explode('-', $serviceDueDate);
                $regDate = explode('-', $serviceRegDate);
                if( $isConfigOptionUpgrade ){
                    $serviceRegDate = "{$invoiceDateArray[0]}-{$invoiceDateArray[1]}-{$regDate[2]}"; // YYYY-MM-DD
                }else{
                     $serviceRegDate = "{$invoiceDateArray[0]}-{$invoiceDateArray[1]}-{$regDate[2]}"; // YYYY-MM-DD
                     $serviceDueDate = date('Y-m-d', strtotime("+{$months} months", strtotime($serviceRegDate)));
                 }
            }


        if( $pid && $suffix ){
            if( $item['type'] == 'Addon' ){
                $planId = "ADDON_{$pid}_{$suffix}";
            }else{
                $planId = "{$pid}_{$suffix}";
            }
        }else{
            // MAYBE ADDON
            $planId = '';
        }
        if( $planId ){
            $plan = \ChartMogul\Plan::all(['external_id' => $planId])[0];
        }else{ // Invoice has a service id that does not exist
            $plan = '';
            $oneTime = true;
        }
        if (!$plan) {
            if( $oneTime ){  // NO RELID service
                $plan = \ChartMogul\Plan::all(['external_id' => 'DOES_NOT_EXIST'])[0];
                if( !$plan->uuid ){
                    $plan = \ChartMogul\Plan::create([
                        'data_source_uuid' => $dataSourceId,
                        'name' => 'PRODUCT_DOES_NOT_EXISTS',
                        'interval_count' => 1,
                        'interval_unit' => 'month',
                        'external_id' => 'DOES_NOT_EXIST',
                    ]);
                }
            }else{ // Plan not imported
                $productToImport =  Whmcsmod\Whmcs::getProduct( $pid );
                $productDetails = [
                    'data_source_uuid' => $dataSourceId,
                    'name' => $pname . ' ' . $suffix,
                    'interval_count' => $months,
                    'interval_unit' => 'month',
                    'external_id' => $planId,
                ];
                \WHMCS\Module\Addon\Chartmogul\Log::add("Invoice id: {$invoice['invoiceid']}. Plan {$productDetails['name']} not found, creating it");
                $plan = \ChartMogul\Plan::create($productDetails);
            }

        }

        if ( ( $item['amount'] < 0 )   && ( $invoice['total'] >= 0 ) ) {
            $discounts[$item['relid']] = abs($item['amount']) * 100;
            $discount = abs($item['amount']) * 100;
            continue;
        } else {
            $item['amount'] = abs($item['amount']);
            $discount = 0;
        }

        $itemTax = round(($item['amount'] * ($invoice['taxrate'] / 100)) * 100);
        
        if($isConfigOptionUpgrade){
            $itemAmount = ( $recurringAmount ) + $itemTax;
            $prorateAmount = ($item['amount'] * 100)  + $itemTax;
        }

        if( $isUpgrade && !$isTrial){
            $itemAmount = ( $recurringAmount ) + $itemTax;
            $prorateAmount = ($item['amount'] * 100)  + $itemTax;
        }else{
            if( !$hasFirstPayment ){
                $itemAmount = ($item['amount'] * 100) + $itemTax;
            }else{
                $itemTax = round(( $recurringAmount * ($invoice['taxrate'] / 100)));
                $itemAmount = $recurringAmount + $itemTax;
            }
        }

        if (($suffix == 'ONETIME') || $oneTime) {
            $data = new \ChartMogul\LineItems\OneTime([
                            'description' => (string) utf8_encode(substr($item['description'], 0, 100)),
                            'amount_in_cents' => (int)$itemAmount,
                            'quantity' => 1,
                            'discount_amount_in_cents' => (int)$discount,
                            'tax_amount_in_cents' => (int)$itemTax,
                        ]);

            $lineItems[] = $data;
        } else {

            if (!isset($serviceRegDate) || !$serviceRegDate) {
                $serviceRegDate = $invoice['date'];
            }
            if ($serviceRegDate == $serviceDueDate) {
                $fixDueDate = strtotime($serviceDueDate." +{$month} month");
                $serviceDueDate = date('Y-m-d', $fixDueDate);
            }
            if ($serviceRegDate == '0000-00-00') {
                $serviceRegDate = $invoice['date'];
            }

            if (!isset($serviceDueDate) || !$serviceDueDate) {
                $serviceDueDate = \date('Y-m-d', \strtotime($serviceRegDate.' +1 day'));
            }
            /*
            if (!\Whmcsmod\Helpers::validateDate($serviceDueDate)) {
                $serviceDueDate = date('Y-m-d', strtotime($serviceRegDate.' +1 day'));
            }
            */
            if (strtotime($serviceDueDate) < strtotime($serviceRegDate)) {
                $serviceDueDate = date('Y-m-d', strtotime($serviceRegDate.' +1 day'));
            }
            $planUuid = $plan->uuid;


            if( ($invoice['total'] == 0)){ // 100% coupon code
                \ChartMogul\Customer::update(
                [
                    'customer_uuid' => $customerId
                ],
                [
                    'lead_created_at' => $serviceRegDate,
                    'free_trial_started_at' => $serviceRegDate
                ]);
           }

           $data = new \ChartMogul\LineItems\Subscription([
                         'subscription_external_id' => 'SUB_'.$sid,
                         'plan_uuid' => $planUuid,
                         'service_period_start' => $serviceRegDate,
                         'service_period_end' => $serviceDueDate,
                         'amount_in_cents' => (int)$itemAmount,
                         'quantity' => 1,
                         'discount_amount_in_cents' => (int)$discount,
                         'tax_amount_in_cents' => (int)$itemTax,
                     ]);
            if ($suffix != 'ONETIME' && !$oneTime & !$hook) {
                if( $isUpgrade ){
                    if( !$isTrial ){
                        $data->prorated = true;
                        $data->amount_in_cents = (int)$prorateAmount;
                    }else{
                        $data->amount_in_cents = (int)$itemAmount;
                    }
                }
                $today = date('Y-m-d');
                if (in_array($status, ['Terminated', 'Cancelled', 'Fraud'])) {
                    if ($serviceDueDate <= $today) {
                        $fixedDueDate = new \DateTime($serviceCancellationDate);
                        $fixedDueDate->modify('+ 2 minutes');
                        $data->cancelled_at = $fixedDueDate->format('Y-m-d\TH:i:s\Z');
                    } else {
                        // Workaround for cancelled services with duedate greater than today
                        $fixedDueDate = new \DateTime($invoice['date']);
                        $fixedDueDate->modify('+ 2 minutes');
                        $data->cancelled_at = $fixedDueDate->format('Y-m-d\TH:i:s\Z');
                    }
                }
            }
            if($isConfigOptionUpgrade){
                $data->prorated = true;
                $data->amount_in_cents = (int)$prorateAmount;   
            }
            $lineItems[] = $data;
            $pname = '';
        }
        }
        // Apply discounts
        foreach( $discounts as $dk => $dv ){
            if( !$dk ){
                //Workaround for client discount groups. Calculate discount % and apply to all invoice items
                if( (int)$itemAmount != 0 ){
                    $percentDiscount = $dv /(int)$itemAmount;
                    $groupDiscount = $itemAmount * $percentDiscount;
                    foreach( $lineItems as $lk => $lv ){
                        $lineItems[$lk]->discount_amount_in_cents = (int)$groupDiscount;
                        $lineItems[$lk]->amount_in_cents -= (int)$groupDiscount;
                    }
                }else{
                    foreach( $lineItems as $lk => $lv ){
                        $externalIdArray = explode( '_', $lv->subscription_external_id );
                        if( $externalIdArray[1] == $dk ){
                            $lineItems[$lk]->discount_amount_in_cents = (int)$dv;
                            $lineItems[$lk]->amount_in_cents -= (int)$dv;
                        }
                    }
                }
            }
        }

        if (count($transactions)) {
            $invoicesArray = new \ChartMogul\Invoice([
                'external_id' => $invoice['userid'].'_'.$invoice['invoiceid'],
                'date' => $invoice['date'],
                    'currency' => $currency,
                    'line_items' => $lineItems,
                    'transactions' => $transactions,
                    'due_date' => $invoice['duedate'],
                ]);
        } else {
            $invoicesArray = new \ChartMogul\Invoice([
                 'external_id' => $invoice['userid'].'_'.$invoice['invoiceid'],
                 'date' => $invoice['date'],
                 'currency' => $currency,
                 'line_items' => $lineItems,
                 'transactions' => [],
                 'due_date' => $invoice['duedate'],
            ]);
        }
        if (!empty($invoicesArray)) {
            try {
                $request = \ChartMogul\CustomerInvoices::create([
                        'customer_uuid' => $customerId,
                        'invoices' => [$invoicesArray],
                    ]);
                return $request->toArray();
            } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
                \WHMCS\Module\Addon\Chartmogul\Log::add("Invoice id: {$invoice['invoiceid']}, " .$e->getMessage());
                logModuleCall('chartmogul', 'Import invoice', [$invoicesArray], $e->getMessage());
                return $e->getMessage();
            }
        }
    }


    public static function importDefaultPlans( $vars ){
        try{
            \ChartMogul\Configuration::getDefaultConfiguration()->setAccountToken($vars['chartmogulToken'])->setSecretKey($vars['chartmogulSecret']);
            $dataSources = \ChartMogul\DataSource::all();
            foreach ($dataSources as $dataSource) {
                if ($dataSource->name == $vars['chartmogulDataSource']) {
                    $dataSourceId = $dataSource->uuid;
                }
            }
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
            \WHMCS\Module\Addon\Chartmogul\Log::add($e->getMessage());
            logModuleCall('chartmogul', 'Import default plans', $vars, $e->getMessage());
        }
    }


    public static function importPlan($vars, $product){
        try{
            \ChartMogul\Configuration::getDefaultConfiguration()->setAccountToken($vars['chartmogulToken'])->setSecretKey($vars['chartmogulSecret']);
            $dataSources = \ChartMogul\DataSource::all();
            foreach ($dataSources as $dataSource) {
                if ($dataSource->name == $vars['chartmogulDataSource']) {
                    $dataSourceId = $dataSource->uuid;
                }
            }

            if ($product['paytype'] == 'free') {
                $request = \ChartMogul\Plan::create([
                    'data_source_uuid' => $dataSourceId,
                    'name' => $product['name'].'_FREE',
                    'interval_count' => 1,
                    'interval_unit' => 'month',
                    'external_id' => $product['pid'].'_FREE',
                ]);
                return;
            }

            if ($product['paytype'] == 'onetime') {
                $request = \ChartMogul\Plan::create([
                    'data_source_uuid' => $dataSourceId,
                    'name' => $product['name'].'_ONETIME',
                    'interval_count' => 1,
                    'interval_unit' => 'month',
                    'external_id' => $product['pid'].'_ONETIME',
                ]);
                return;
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


        }catch( \ChartMogul\Exceptions\ChartMogulException $e ){
            \WHMCS\Module\Addon\Chartmogul\Log::add($e->getMessage());
            logModuleCall('chartmogul', 'Importplan', $product, $e->getMessage());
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
            if ($whmcsProducts['result'] != 'success') {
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
                \WHMCS\Module\Addon\Chartmogul\Log::add($e->getMessage());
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
                    \WHMCS\Module\Addon\Chartmogul\Log::add($e->getMessage());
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
        $whmcsCustomers = Whmcsmod\Whmcs::getClients($lastImported, 5);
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
                    'name' => utf8_encode( $name ),
                    'email' => $email,
                    'country' => $whmcsCustomer->country,
                    'city' => utf8_encode( $whmcsCustomer->city ),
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
                \WHMCS\Module\Addon\Chartmogul\Log::add("Client id: {$whmcsCustomer->id}, " .$e->getMessage());
                logModuleCall('chartmogul', 'Addon clients import start', $userData, $e->getMessage());
            }
            foreach ($invoices['invoices']['invoice'] as $invoice) {
                try {
                    self::importInvoice($request->uuid, $invoice);
                } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
                    \WHMCS\Module\Addon\Chartmogul\Log::add("Client id: {$whmcsCustomer->id}, " .$e->getMessage());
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

    public static function importClient($vars, $clientId, $noInvoices=false)
    {
        try {
            \ChartMogul\Configuration::getDefaultConfiguration()->setAccountToken($vars['chartmogulToken'])->setSecretKey($vars['chartmogulSecret']);
            $dataSources = \ChartMogul\DataSource::all();
            foreach ($dataSources as $dataSource) {
                if ($dataSource->name == $vars['chartmogulDataSource']) {
                    $dataSourceId = $dataSource->uuid;
                }
            }
            $whmcsCustomer = Whmcsmod\Whmcs::getClientById($clientId);
            $whmcsCustomer->datecreated = $whmcsCustomer->datecreated . "T00:00:00" . $vars['chartmogulTimeZone'] . ":00";
            $invoices = Whmcsmod\Whmcs::getInvoicesByClientId($whmcsCustomer->id);
            $whmcsCustomer->email = trim($whmcsCustomer->email);
            $email = \Whmcsmod\Helpers::isValidEmail($whmcsCustomer->email) ? $whmcsCustomer->email : $whmcsCustomer->id.'@novalidemail.com';
            $name = $whmcsCustomer->firstname ? ($whmcsCustomer->firstname.' '.$whmcsCustomer->lastname) : 'no name';
            $now = new \Datetime();
            if( $vars['externalIdEmail'] ){ // Use email as external id is set in the addon settings
                $customer = \ChartMogul\Customer::findByExternalId([
                     'data_source_uuid' => $dataSourceId,
                     'external_id' => $whmcsCustomer->id,
                 ]);

                $externalId = $customer?$whmcsCustomer->id:$email;
            }else{
                $externalId = $whmcsCustomer->id;
            }

            $customer = \ChartMogul\Customer::findByExternalId([
                'data_source_uuid' => $dataSourceId,
                'external_id' => $externalId,
            ]);

            if ($customer) {
                $customer->destroy();
                $customer = false;
            }
            if( !$customer ){
                $userData = [
                    'data_source_uuid' => $dataSourceId,
                    'external_id' => $externalId,
                    'name' => $name,
                    'email' => $email,
                    'country' => $whmcsCustomer->country,
                    'city' => $whmcsCustomer->city,
                    'zip' => $whmcsCustomer->postcode,
                    'lead_created_at' => $whmcsCustomer->datecreated
                ];
                // Trial settings
                $addonSettings = Whmcsmod\Whmcs::getAddonSettings();
                if( isset( $addonSettings['trial_start'] ) && $addonSettings['trial_start'] ){
                    $userData['free_trial_started_at'] = $whmcsCustomer->datecreated;
                }elseif( isset( $addonSettings['trial_autoterminate'] ) && $addonSettings['trial_autoterminate']){
                    $trials = Whmcsmod\Whmcs::getTrials( $clientId );
                    if( $trials ){
                        if( strtotime($trials[0]->regdate) < strtotime($whmcsCustomer->datecrated)){
                            $trialDate = $whmcsCustomer->datecreated;
                        }else{
                            $trialDate = $trials[0]->regdate;
                            $trialDate = $trialDate . "T00:00:00" . $vars['chartmogulTimeZone'] . ":00";
                        }
                        $userData['free_trial_started_at'] = $trialDate;
                    }
                }

                if ($whmcsCustomer->companyname) {
                    $userData['company'] = $whmcsCustomer->companyname;
                }
                try {
                    $customer = \ChartMogul\Customer::create($userData);
                    //return $request->toArray();
                } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
                    \WHMCS\Module\Addon\Chartmogul\Log::add("Client id: {$whmcsCustomer->id}, " .$e->getMessage());
                    logModuleCall('chartmogul', 'Addon clients import start', $userData, $e->getMessage());
                    return $e->getMessage();
                }
            }
            return $customer->toArray();
        } catch (Exception $e) {
            logModuleCall('chartmogul', 'Import client', $e->getMessage());
        }
    }


    public static function partialRefund( $invoice, $amount ){
        try{
            $row = Capsule::table('tbladdonmodules')->where('module', 'chartmogul')->get();
            foreach ($row as $setting) {
                ${$setting->setting} = $setting->value;
            }

            $dataSources = \ChartMogul\DataSource::all();
            foreach ($dataSources as $dataSource) {
                if ($dataSource->name == $chartmogulDataSource) {
                    $dataSourceId = $dataSource->uuid;
                }
            }
            $chartmogulInvoice = \ChartMogul\Invoice::all([
                'external_id' => $invoice['userid'] . '_' . $invoice['invoiceid'],
                'page' => 1,
                'per_page' => 1
            ]);
            $plan = \ChartMogul\Plan::all(['external_id' => 'DOES_NOT_EXIST']);
            if( !$plan->total_pages ){
                $plan = \ChartMogul\Plan::create([
                    'data_source_uuid' => $dataSourceId,
                    'name' => 'PRODUCT_DOES_NOT_EXISTS',
                    'interval_count' => 1,
                    'interval_unit' => 'month',
                    'external_id' => 'DOES_NOT_EXIST',
                ]);
            }
            $amountinCents =  $amount * 100;
            $lineItem = new \ChartMogul\LineItems\OneTime([
                "description" => "Partial refund invoice " .  $invoice['invoiceid'],
                "amount_in_cents" => (int) $amountinCents,
                "quantity" => 1,
            ]);
            $transaction = new \ChartMogul\Transactions\Refund([
                "date" => date('Y-m-d H:i:s'),
                "result" => "successful"
            ]);


            $invoice = new \ChartMogul\Invoice([
                "external_id" => "PREF-" . $invoice['invoiceid'] . '-' . time(),
                "date" => date('Y-m-d H:i:s'),
                "currency" => $chartmogulInvoice[0]->currency,
                "line_items" => [$lineItem],
                "transactions" => [$transaction]
            ]);
            \ChartMogul\CustomerInvoices::create([
                'customer_uuid' => $chartmogulInvoice[0]->customer_uuid,
                'invoices' => [$invoice]
            ]);
        }catch( \ChartMogul\Exceptions\ChartMogulException $e ){
            logModuleCall('chartmogul', 'Invoice manual refund', $invoiceId, $e->getMessage());
        }

    }

}
