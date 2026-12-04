<?php

/*
 * Synchronize clients in the background
 *
 */


 include_once dirname(__FILE__) . '/../lib/Whmcsmod/Whmcs.php';
 include_once dirname(__FILE__) . '/../lib/Whmcsmod/License.php';
 include_once dirname(__FILE__) . '/../lib/Import.php';
 include_once dirname(__FILE__) . '/../lib/Whmcsmod/Helpers.php';
 include_once dirname(__FILE__) . '/../lib/Logs.php';
 require dirname(__FILE__) . '/../../../../init.php';
 require dirname(__FILE__) . '/vendor/autoload.php';

 // Missing trait bug
 if( !trait_exists('Whmcsmod\Zend\Diactoros\MessageTrait' )){
     require_once dirname(__FILE__) . '/vendor/zendframework/zend-diactoros/src/MessageTrait.php';
     require_once dirname(__FILE__) . '/vendor/zendframework/zend-diactoros/src/RequestTrait.php';
     require_once dirname(__FILE__) . '/vendor/guzzlehttp/psr7/src/MessageTrait.php';
 }

 $version = \WHMCS\Database\Capsule::table("tblconfiguration")->where("setting","version")->first()->value;
 if( substr($version,0,3) <= "8.6"){ 
     //require dirname(__FILE__) . '/vendor/zendframework/zend-diactoros/src/Uri.php';
 }

 require dirname(__FILE__) . '/vendor/zendframework/zend-diactoros/src/Request.php';
 require dirname(__FILE__) . '/vendor/zendframework/zend-diactoros/src/Stream.php';
 require dirname(__FILE__) . '/vendor/zendframework/zend-diactoros/src/HeaderSecurity.php';


 use Illuminate\Database\Capsule\Manager as Capsule;
 use \WHMCS\Module\Addon\Chartmogul\Whmcsmod as Whmcsmod;

 try{


     $pending =  Capsule::table('mod_chartmogul_cron')->where('completed','=',0)->first();
     $row = Capsule::table('tbladdonmodules')->where('module','chartmogul')->get();
     $vars = [];
     foreach( $row as $setting ){
         $vars[$setting->setting] = $setting->value;
         ${$setting->setting} = $setting->value;
     }
     if( !isset( $vars['license'] ) || !$vars['license'] ){
         echo "Chartmogul addon not activated or license not set, exiting...\n";
         die();
     }
     // Check license
     $results = \Whmcsmod\Chartmogul\License::validate( $vars['license'] );
     if( $results != 1 ){
         echo $results;
         die();
     }

     // Test datasource exists
     if( !$chartmogulDataSource ){
         echo "No datasource set, exiting...\n";
         die();
     }
     // Initialize chartmogul
     \ChartMogul\Configuration::getDefaultConfiguration()->setAccountToken($vars['chartmogulToken'])->setSecretKey($vars['chartmogulSecret']);
     $dataSources = \ChartMogul\DataSource::all();
     foreach ($dataSources as $dataSource) {
         if ($dataSource->name == $vars['chartmogulDataSource']) {
             $dataSourceId = $dataSource->uuid;
         }
     }


     if( !$dataSourceId ){
         echo "No datasource found, creating it...({$vars['chartmogulDataSource']})\n";
         $dataSource = \ChartMogul\DataSource::create([
             'name' => $vars['chartmogulDataSource'],
             'system' => 'WHMCS'
         ]);
         $dataSourceId = $dataSource->uuid;
     }


     // Import invoices to avoid timeouts

     $limit = $argv[1]?$argv[1]:5;
     $lastInvoice = 0;
     $offset = $pending?$pending->last_imported:0;
     $invoices = Whmcsmod\Whmcs::getInvoices($offset, $limit, $chartmogulMinYear, $chartmogulMinClientId, $chartmogulMaxClientId);
     if( !$invoices ){
         return;
     }
     foreach ( $invoices as $invoice ){
         try{
         $lastInvoice = $invoice->id;
         $userId = $invoice->userid;

         // If invoice exists ignore
         $invoiceExists = \ChartMogul\Invoice::all([
             'external_id' => $userId . '_' . $invoice->id,
             'page' => 1,
             'per_page' => 1
         ]);
         if( $invoiceExists->total_pages ){
             continue;
         }
         // Verify that the customer exists in chartmogul

         if( $vars['externalIdEmail'] ){ // Use email as external id is set in the addon settings
             $chartmogulCustomer = \ChartMogul\Customer::findByExternalId([
                 'data_source_uuid' => $dataSourceId,
                 'external_id' => $userId,
             ]);
             $externalId = $chartmogulCustomer?$userId:$invoice->email;
         }else{
             $externalId = $userId;
         }

         $chartmogulCustomer = \ChartMogul\Customer::findByExternalId([
             'external_id' => $externalId,
             'data_source_uuid' => $dataSourceId
         ]);

         if( !$chartmogulCustomer ){
             $chartmogulCustomer = \WHMCS\Module\Addon\Chartmogul\Import::importClient($vars, $userId, true);
         }


         $uuid = !is_array( $chartmogulCustomer )?$chartmogulCustomer->uuid:$chartmogulCustomer['uuid'];
         // Import invoice
         $currency = Whmcsmod\Whmcs::getClientCurrency($userId);
         $invoice->currencycode = $currency->code;
          \WHMCS\Module\Addon\Chartmogul\Log::add("Importing invoice {$invoice->id} for client id: {$userId}, ");
         $import =  \WHMCS\Module\Addon\Chartmogul\Import::importInvoice($dataSourceId, $uuid,(array)$invoice);
         }catch(Exception $e){
             \WHMCS\Module\Addon\Chartmogul\Log::add("Client id: {$userId}, " .$e->getMessage());
             //die();
         }
     }
     // Update cron status
     if( $pending){
         Capsule::table('mod_chartmogul_cron')->where('completed','=',0)->update( ['last_imported' => $lastInvoice,'updated_at' => date('Y-m-d H:i:s') ] );
     }else{
          Capsule::table('mod_chartmogul_cron')->insert( ['last_imported' => $lastInvoice,'updated_at' => date('Y-m-d H:i:s'),'created_at' => date('Y-m-d H:i:s'),'completed' => 0 ] );
     }
     // If no more invoices, complete.
     $row = Capsule::table('tblinvoices')->orderBy('id','ASC')->first();
     if( $lastInvoice == $row->id ){
         Capsule::table('mod_chartmogul_cron')->where('completed','=',0)->update( ['completed' => 1 ] );
     }

}catch( Exception $e ){
    echo $e->getMessage() . "\n";
}

