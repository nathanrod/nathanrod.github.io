<?php

namespace WHMCS\Module\Addon\Chartmogul\Admin;

use \WHMCS\Module\Addon\Chartmogul\Whmcsmod as Whmcsmod;
use \WHMCS\Module\Addon\Chartmogul\Import as Import;
use \Illuminate\Database\Capsule\Manager as Capsule;

class Controller
{

    public function updateimportstatus( $vars ){
        if( $_GET['bulk'] == 1){
            echo json_encode(['result' => 'success','message'=>'status updated']);
            die();
        }
        $clientId = $_GET['cid'];
        $completed = isset( $_GET['complete'] ) && $_GET['complete']?$_GET['complete']:0;
        $lastImported = end(  Capsule::table('mod_chartmogul')->where('completed',0)->get() );
        $clientId = isset( $_GET['cid'] )?$_GET['cid']:$lastImported;
        if (!$lastImported) {
            Capsule::table('mod_chartmogul')->insert(['created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'), 'last_imported' => (int) $clientId, 'completed' => $completed]);
        } else {
            Capsule::table('mod_chartmogul')->where('id', $lastImported->id)->update(['updated_at' => date('Y-m-d H:i:s'), 'last_imported' => (int) $clientId, 'completed' => $completed]);
        }
        echo json_encode(['result' => 'success','message'=>'status updated']);
        die();
    }


    public function nextcustomer( $vars ){
         if ($_GET['resume']) {
            $status = \WHMCS\Module\Addon\Chartmogul\Import::getStatus();
            $lastImported = count($status) ? $status[0]->last_imported : 0;
        } else {
            $lastImported = 0;
        }
        $whmcsCustomers = Whmcsmod\Whmcs::getClients($lastImported, 5,$vars);
        $customers = array_slice($whmcsCustomers, 0, 2);
        if( !count($customers) ){
            $customerId = $lastImported;
        }else{
            $customerId = $customers[0]->id;
        }
        $completed = count ( $customers )?0:1;
        echo json_encode( [ 'customer' => $customerId ,'complete' => $completed ]);
        die();
    }


    public function importinvoices( $vars ){
        \ChartMogul\Configuration::getDefaultConfiguration()->setAccountToken($vars['chartmogulToken'])->setSecretKey($vars['chartmogulSecret']);
        $uuid = $_GET['uuid'];
        $clientId = $_GET['clientId'];
        $customer = \ChartMogul\Customer::retrieve($uuid);
        $invoices = Whmcsmod\Whmcs::getInvoicesByClientId( $clientId );
        $import = Import::importInvoices($customer, $invoices);
        echo json_encode( ['completed' => 1,'clientId'  => $clientId , 'clientUuid' => $uuid] );
        die();
    }


    public function importinvoice( $vars ){
        \ChartMogul\Configuration::getDefaultConfiguration()->setAccountToken($vars['chartmogulToken'])->setSecretKey($vars['chartmogulSecret']);
        $dataSources = \ChartMogul\DataSource::all();
        foreach ($dataSources as $dataSource) {
            if ($dataSource->name == $vars['chartmogulDataSource']) {
                $dataSourceId = $dataSource->uuid;
            }
        }

        $uuid = $_GET['uuid'];
        $invoiceId = $_GET['iid'];
        $clientId = $_GET['clientId'];
        $invoices = Whmcsmod\Whmcs::getInvoicesByClientId( $clientId );
        if( !$invoiceId ){
            $invoiceToImport = $invoices['invoices']['invoice'][0];
            $index = 0;
        }else{
            foreach( $invoices['invoices']['invoice'] as $k => $invoice ){
                if( $invoice['id'] > $invoiceId ){
                    $invoiceToImport = $invoice;
                    $index = $k;
                    break;
                }
            }
        }
        $completed = ( $index >= count($invoices['invoices']['invoice']) -1)?1:0; 
        $import = Import::importInvoice($dataSourceId,$uuid, $invoiceToImport);
        echo json_encode( ['completed' => $completed, 'invoiceId' => $invoiceToImport['id'], 'clientId'  => $clientId , 'clientUuid' => $uuid, 'index' => $index] );       
        die();
    }


    public function getinvoices( $vars ){
        $clientId = $_GET['cid'];
        $chartmogulId = $_GET['uuid'];
        $invoices = Whmcsmod\Whmcs::getInvoicesByClientId( $clientId );
        echo json_encode( $invoices['invoices']['invoice'] );
        die(); 
   }


    /**
     * Index action.
     *
     * @param array $vars Module configuration parameters
     *
     * @return string
     */
    public function index($vars)
    {
        try {
            \ChartMogul\Configuration::getDefaultConfiguration()->setAccountToken($vars['chartmogulToken'])->setSecretKey($vars['chartmogulSecret']);
            $dataSourceExists = false;
            $dataSources = \ChartMogul\DataSource::all();
            foreach ($dataSources as $dataSource) {
                if ($dataSource->name == $vars['chartmogulDataSource']) {
                    $dataSourceExists = true;
                    break;
                }
            }
            if (!$dataSourceExists) {
                $dataSource = \ChartMogul\DataSource::create([
                   'name' => $vars['chartmogulDataSource'],
                   'system' => 'WHMCS'
                ]);
            }
            $vars['dataSource'] = $dataSource->toArray();
            $customers = \ChartMogul\Customer::all([
                'page' => 1,
                'per_page' => 1,
                'data_source_uuid' => $dataSource->uuid,
            ]);
            $chartmogulCustomers = $customers->total_pages * $customers->per_page;
            $whmcsCustomers = Whmcsmod\Whmcs::getTotalClients(true);
            $panelClass = ($chartmogulCustomers < $whmcsCustomers) ? 'panel-danger' : 'panel-success';
            $modulelink = $vars['modulelink'];
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../../templates/home.php';
            echo $html;
        } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
            $error = $e->getMessage();
            require dirname(__FILE__).'/../..//templates/error.php';
            logModuleCall('chartmogul', 'Home addon', $vars, $e->getMessage());
        }
    }

    public function clients($vars)
    {
        try {
            $status = \WHMCS\Module\Addon\Chartmogul\Import::getStatus();
            $lastImported = count($status) ? $status : 0;
            $modulelink = $vars['modulelink'];
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../..//templates/clients.php';
            echo $html;
        } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
            logModuleCall('chartmogul', 'Addon clients import', $vars, $e->getMessage());
        }
    }

    public function plans($vars)
    {
        try {
            $modulelink = $vars['modulelink'];
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../..//templates/plans.php';
            echo $html;
        } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
            logModuleCall('chartmogul', 'Addon plans import', $vars, $e->getMessage());
        }
    }

    public function import($vars)
    {
        try {
            $import = Import::importClients($vars, $_GET['resume']);
            echo json_encode(['message' => 'Import finished', 'clients' => $import['clients'], 'completed' => $import['completed'], 'pending' => $import['pending']]);
            die();
        } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
            logModuleCall('chartmogul', 'Addon clients import start', $vars, $e->getMessage());
            echo $e->getMessage();
            die();
        }
    }

    public function importplans($vars)
    {
        try{
            try {
                Import::importDefaultPlans( $vars );
                $products = Whmcsmod\Whmcs::getProducts();
                // Take only first one to avoid json memory issues
                echo json_encode(['message' =>  $products['products']['product'][0]]);
                die();
            } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
                \WHMCS\Module\Addon\Chartmogul\Log::add($e->getMessage());
                logModuleCall('chartmogul', 'Addon clients import plan', $vars, $e->getMessage());
                echo $e->getMessage();
                die();
            }
        }catch(\Exception $e){
            logModuleCall('chartmogul', 'Addon clients import plan', $vars, $e->getMessage());
            echo $e->getMessage();
            die();
        }
    }

    public function importPlan( $vars ){
        try{
            try {
                $productId = $_GET['pid'];
                $product = Whmcsmod\Whmcs::getProduct( $productId );
                $import = Import::importPlan( $vars, $product['products']['product'][0] );
                $nextProduct = Capsule::table('tblproducts')->where('id','>',$productId)->first();
                $nextId = ( $nextProduct )?$nextProduct->id:0;
                echo json_encode(['message' => $productId,'next' => $nextId]);
                die();
            } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
                \WHMCS\Module\Addon\Chartmogul\Log::add($e->getMessage());
                logModuleCall('chartmogul', 'Addon plans import', $vars, $e->getMessage());
                echo $e->getMessage();
                die();
            }
        }catch(\Exception $e){
            logModuleCall('chartmogul', 'Addon plans import', $vars, $e->getMessage());
            echo $e->getMessage();
            die();
        }
    }


    public function ajaxclients($vars){
        try{
             $modulelink = $vars['modulelink'];
             $offset = isset($_GET['start'])?$_GET['start']:0;
             $limit = isset($_GET['length'])?$_GET['length']:10;
             if( isset($_GET['search']['value'] ) && $_GET['search']['value']){
                 $customers = Capsule::table('tblclients')->leftJoin('tblclientgroups','tblclientgroups.id','=','tblclients.groupid')->select('tblclients.*','tblclientgroups.groupname')->where('tblclients.firstname','like','%' . $_GET['search']['value'] . '%')->orWhere('tblclients.lastname','like','%' . $_GET['search']['value'] . '%')->orWhere('tblclients.email','like', '%' . $_GET['search']['value'] . '%')->orWhere('tblclientgroups.groupname','like','%' . $_GET['search']['value'] . '%')->orWhere('tblclients.datecreated','like','%' . $_GET['search']['value'] . '%')->orWhere('tblclients.id','like','%' . $_GET['search']['value'] . '%');
                 $totalCustomers = count( $customers->get() );
             }else{
                 $totalCustomers = Capsule::table('tblclients')->leftJoin('tblclientgroups','tblclientgroups.id','=','tblclients.groupid')->count();
                 $customers = Capsule::table('tblclients')->leftJoin('tblclientgroups','tblclientgroups.id','=','tblclients.groupid')->select('tblclients.*','tblclientgroups.groupname');
             }
             if( $offset ){
                 $customers->offset($offset);
             }
             if( $limit != "-1" ){
                 $customers->limit($limit);
             }

             switch( $_GET['order'][0]['column']){
                 case '1':
                      $customers->orderBy('id',$_GET['order'][0]['dir']);
                      break;
                 case '2':
                     $customers->orderBy('firstname',$_GET['order'][0]['dir']);
                     break;
                 case '3':
                      $customers->orderBy('email',$_GET['order'][0]['dir']);
                      break;
                 case '4':
                      $customers->orderBy('datecreated',$_GET['order'][0]['dir']);
                      break;
                 case '5':
                      $customers->orderBy('groupname',$_GET['order'][0]['dir']);
                      break;
                 default:
                      $customers->orderBy('id',$_GET['order'][0]['dir']);    
             }
             $customers = $customers->get();
             $response = [];
             $response["recordsTotal"] = $totalCustomers;
             $response["recordsFiltered"] = $totalCustomers;
             if(!$customers ){
                 $response["data"]= [];
             }else{
                 foreach($customers as $customer){
                     $response["data"][] =["<input type='checkbox' value='{$customer->id}' style='margin-left:8px;'>",$customer->id,$customer->firstname . " " . $customer->lastname,$customer->email,$customer->datecreated,$customer->groupname];
                 }
             }
             echo json_encode($response);
             die();

         } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
             logModuleCall('chartmogul', 'Import client', $vars, $e->getMessage());
         }

    }


     public function ajaxproducts($vars){
         try{
              $modulelink = $vars['modulelink'];
              $offset = isset($_GET['start'])?$_GET['start']:0;
              $limit = isset($_GET['length'])?$_GET['length']:10;
              if( isset($_GET['search']['value'] ) && $_GET['search']['value']){
                  $products = Capsule::table('tblproducts')->leftJoin('tblproductgroups','tblproductgroups.id','=','tblproducts.gid')->select('tblproducts.*','tblproductgroups.name AS groupname')->where('tblproducts.name','like','%' . $_GET['search']['value'] . '%');
                  $totalProducts = $products?count( $products->get() ):0;

              }else{
                  $totalProducts = Capsule::table('tblproducts')->count();
                  $products = Capsule::table('tblproducts')->leftJoin('tblproductgroups','tblproductgroups.id','=','tblproducts.gid')->select('tblproducts.*','tblproductgroups.name AS groupname');
              }
              if( $offset ){
                  $products->offset($offset);
              }
              if( $limit != "-1" ){
                  $products->limit($limit);
              }

              switch( $_GET['order'][0]['column']){
                  case '1':
                       $products->orderBy('id',$_GET['order'][0]['dir']);
                       break;
                  case '2':
                      $products->orderBy('name',$_GET['order'][0]['dir']);
                      break;
                  case '3':
                      $products->orderBy('retired',$_GET['order'][0]['dir']);
                       break;
                  case '4':
                       $products->orderBy('hidden',$_GET['order'][0]['dir']);
                       break;
                  case '5':
                        $products->orderBy('hidden',$_GET['order'][0]['dir']);
                        break;
                  default:
                        $products->orderBy('id',$_GET['order'][0]['dir']);
                        break;

              }
              $products = $products->get();
              $response = [];
              $response["recordsTotal"] = $totalProducts;
              $response["recordsFiltered"] = $totalProducts;
              if(!$products ){
                  $response["data"]= [];
              }else{
                  foreach($products as $product){
                      $retired = $product->retired?$vars['_lang']['yes']:$vars['_lang']['no'];
                      $hidden = $product->hidden?$vars['_lang']['yes']:$vars['_lang']['no'];
                      $response["data"][] =["<input type='checkbox' value='{$product->id}'  style='margin-left:8px;'>",$product->id,$product->name,$retired,$hidden,$product->groupname];
                  }
              }
              echo json_encode($response);
              die();

          } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
              logModuleCall('chartmogul', 'Sync product', $vars, $e->getMessage());
          }

     }




    public function client( $vars ){
        try{
            $modulelink = $vars['modulelink'];
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../../templates/client.php';
            echo $html;

        } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
            logModuleCall('chartmogul', 'Import client', $vars, $e->getMessage());
        }

    }

    public function importclient( $vars ){
        try{
            $client = Capsule::table('tblclients')->where('id', $_GET['cid'] )->first();
            if( $client  ){
                $clientImported = Import::importClient($vars, $client->id);
                if( isset( $clientImported['uuid'] ) ){
                    echo json_encode(['result' => 'success', 'message' => $clientImported['uuid']]);
                }else{
                    echo json_encode(['result' => 'error', 'message' => $clientImported . ' ' . date('d/m/Y H:i')]);
                }
            }else{
                echo json_encode(['result' => 'error', 'message' => 'Client not found']);
            }
            die();
        } catch (\ChartMogul\Exceptions\ChartMogulException $e) {
            logModuleCall('chartmogul', 'Import client', $vars, $e->getMessage());
            \WHMCS\Module\Addon\Chartmogul\Log::add($e->getMessage());
            echo $e->getMessage();
            die();
        }

    }


    public function logs( $vars ){
        try{
            $modulelink = $vars['modulelink'];
            if( isset( $_GET['clear'] ) && $_GET['clear'] ){
                \WHMCS\Module\Addon\Chartmogul\Log::delete();
            }
            $logs = \WHMCS\Module\Addon\Chartmogul\Log::getAll();
            require dirname(__FILE__).'/../../templates/navigator.php';
            require dirname(__FILE__).'/../..//templates/logs.php';
            echo $html;

        }catch (\Exception $e) {
            logModuleCall('chartmogul', 'Addon logs', $vars, $e->getMessage());

        }
    }

    public function cron($vars)
    {
        $crons = Capsule::table('mod_chartmogul_cron')->where('completed','=',0)->orderBy('id','DESC')->first();
        $modulelink = $vars['modulelink'];
        require dirname(__FILE__).'/../../templates/navigator.php';
        require dirname(__FILE__).'/../..//templates/cron.php';
        echo $html;
    }

    public function settings($vars)
    {
        if( isset($_REQUEST['save-settings'] )){
            $trialStart = $_REQUEST['trial_start']?1:0;
            $trialAutoTerminate = $_REQUEST['trial_autoterminate']?1:0;
            $trialCustomers = $_REQUEST['trial_customers']?1:0;
            try{
                $row = Capsule::table('mod_chartmogul_settings')->where('name','trial_start')->first();
                if( $row ){
                    Capsule::table('mod_chartmogul_settings')->where('name','trial_start')->update(['value' => $trialStart]);
                }else{
                    Capsule::table('mod_chartmogul_settings')->insert(['value' => $trialStart,'name' => 'trial_start']);
                }
                $row = Capsule::table('mod_chartmogul_settings')->where('name','trial_autoterminate')->first();
                if( $row ){
                    Capsule::table('mod_chartmogul_settings')->where('name','trial_autoterminate')->update(['value' => $trialAutoTerminate]);
                }else{
                    Capsule::table('mod_chartmogul_settings')->insert(['value' => $trialAutoTerminate,'name' => 'trial_autoterminate']);
                }
                $row = Capsule::table('mod_chartmogul_settings')->where('name','trial_customers')->first();
                if( $row ){
                    Capsule::table('mod_chartmogul_settings')->where('name','trial_customers')->update(['value' => $trialCustomers]);
                }else{
                    Capsule::table('mod_chartmogul_settings')->insert(['value' => $trialCustomers,'name' => 'trial_customers']);
                 }

                    
            }catch(Exception $e){
            }
        }

         $settings = Capsule::table('mod_chartmogul_settings')->get();
         foreach($settings as $setting){
             ${$setting->name} = $setting->value;
         }
         $modulelink = $vars['modulelink'];
         require dirname(__FILE__).'/../../templates/navigator.php';
         require dirname(__FILE__).'/../..//templates/settings.php';
         echo $html;
     }



}
