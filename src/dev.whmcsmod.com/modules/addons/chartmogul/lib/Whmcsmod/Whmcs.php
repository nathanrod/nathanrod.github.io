<?php

namespace WHMCS\Module\Addon\Chartmogul\Whmcsmod;

use Illuminate\Database\Capsule\Manager as Capsule;

class Whmcs
{

    private static function sortInvoices($a, $b){
        return ( $a['id'] < $b['id'] )?-1:1;
    }

    /*
    * Get the client data
    * @params integer $clientId
    * @return row
    */

    public static function getClientById( $clientId ){
        $client = Capsule::table('tblclients')->where('id',$clientId)->first();
        return $client;
    }

    public static function getClientCurrency($clientId)
    {
        $row = Capsule::table('tblclients')->join('tblcurrencies', 'tblcurrencies.id', '=', 'tblclients.currency')->where('tblclients.id', '=', $clientId)->first();
        return $row;
    }

    public static function getClients($offset = 0, $limit = 9999, $vars = [])
    {
        $year = $vars['chartmogulMinYear'] . '-01-01';
        if( $vars['chartmogulMaxClientId'] ){
            $row = Capsule::table('tblclients')->where('id', '>', $offset)->whereIn('id',[ $vars['chartmogulMinClientId'], $vars['chartmogulMaxClientId']] )->where('datecreated','>=',$year)->orderBy('id', 'asc')->limit($limit)->get();
        }else{
            $row = Capsule::table('tblclients')->where('id', '>', $offset)->where('id','>=', $vars['chartmogulMinClientId'])->where('datecreated','>=',$year)->orderBy('id', 'asc')->limit($limit)->get();
        }
        return $row;
    }
    public static function getTotalClients($active)
    {
        $total = Capsule::table('tblclients')->join('tblinvoices','tblinvoices.userid','=','tblclients.id')->whereIn('tblinvoices.status',['Paid','Refunded'])->groupBy('tblclients.id')->select('tblclients.id')->get();
        return count($total);
    }
    public static function getInvoicesByClientId($clientId, $status = 'Paid')
    {
        $row = Capsule::table('tbladdonmodules')->where('module', 'chartmogul')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }

        $command = 'GetInvoices';
        $values = [
            'userid' => $clientId,
    //      'status' => $status,
            'limitnum' => 999
        ];
        $request = localAPI($command, $values, $whmcsAdmin);
        usort($request['invoices']['invoice'], ['\WHMCS\Module\Addon\Chartmogul\Whmcsmod\Whmcs','sortInvoices']);

        return $request;
    }

    public static function getServicesByClientId($clientId)
    {
        $row = Capsule::table('tbladdonmodules')->where('module', 'chartmogul')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }

        $command = 'GetClientsProducts';
        $values = [
            'clientid' => $clientId,
            'limitnum' => 999,
        ];

        return localAPI($command, $values, $whmcsAdmin);
    }


    public static function getAddonsByClientId($clientId){
        $row = Capsule::table('tblhostingaddons')->join('tbladdons','tbladdons.id','=' ,'tblhostingaddons.addonid')->where('userid',$clientId)->select('tblhostingaddons.*','tbladdons.name')->get();
        return $row;
    }


    public static function getDomainsByClientId($clientId)
    {
        $row = Capsule::table('tbladdonmodules')->where('module', 'chartmogul')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }

        $command = 'GetClientsDomains';
        $values = [
            'clientid' => $clientId,
            'limitnum' => 999,
        ];

        return localAPI($command, $values, $whmcsAdmin);
    }

    public static function getProducts()
    {
        $row = Capsule::table('tbladdonmodules')->where('module', 'chartmogul')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }

        $command = 'GetProducts';
        $values = [];
        return localAPI($command, $values);
    }


    public static function getProduct($productId)
    {
        $row = Capsule::table('tbladdonmodules')->where('module', 'chartmogul')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }

        $command = 'GetProducts';
        $values = ['pid' => $productId];
        return localAPI($command, $values);
    }


    public static function getInvoiceById($invoiceId)
    {
        $row = Capsule::table('tbladdonmodules')->where('module', 'chartmogul')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }

        $command = 'GetInvoice';
        $values = [
            'invoiceid' => $invoiceId,
        ];

        return localAPI($command, $values, $whmcsAdmin);
    }

    public static function getInvoices($offset, $limit,$year = '1999',$minClientId=1,$maxClientId=0){
        $year .= '-01-01';
        if( $maxClientId ){
            if($offset){
                $row = Capsule::table('tblinvoices')->where('tblinvoices.id','<',$offset)->join('tblclients','tblclients.id','=','tblinvoices.userid')->whereBetween('tblclients.id',[$minClientId,$maxClientId])->whereIn('tblinvoices.status',['Paid','Refunded'])->where('tblclients.datecreated','>=', $year)->orderBy('tblinvoices.id','DESC')->limit($limit)->select('tblinvoices.*','tblclients.email')->get();
            }else{
                $row = Capsule::table('tblinvoices')->join('tblclients','tblclients.id','=','tblinvoices.userid')->whereBetween('tblclients.id',[$minClientId,$maxClientId])->whereIn('tblinvoices.     status',['Paid','Refunded'])->where('tblclients.datecreated','>=', $year)->orderBy('tblinvoices.id','DESC')->limit($limit)->select('tblinvoices.*','tblclients.email')->get();

            }
        }else{
            if( $offset ){
                $row = Capsule::table('tblinvoices')->where('tblinvoices.id','<',$offset)->join('tblclients','tblclients.id','=','tblinvoices.userid')->where('tblclients.id','>=',$minClientId)->whereIn('tblinvoices.status',['Paid','Refunded'])->where('tblclients.datecreated','>=', $year)->orderBy('tblinvoices.id','DESC')->limit($limit)->select('tblinvoices.*','tblclients.email')->get();
            }else{
                $row = Capsule::table('tblinvoices')->join('tblclients','tblclients.id','=','tblinvoices.userid')->where('tblclients.id','>=',$minClientId)->whereIn('tblinvoices.status',['Paid',      'Refunded'])->where('tblclients.datecreated','>=', $year)->orderBy('tblinvoices.id','DESC')->limit($limit)->select('tblinvoices.*','tblclients.email')->get();
            }
        }
        return $row;
    }

    public static function getTrials($userId){
        // Check if there was a trial upgrade
        $row = Capsule::table('tblhosting')->join('tblupgrades','tblupgrades.relid','=','tblhosting.id')->where('tblhosting.userid',$userId)->select('tblupgrades.*')->first();
        if( $row ){
            $originalProductIsTrial = Capsule::table('tblproducts')->where('id',$row->originalvalue)->where('tblproducts.autoterminatedays','>',0)->get();
            if( $originalProductIsTrial ){
                $rows = Capsule::table('tblhosting')->where('tblhosting.id',$row->relid)->get();
            }
        }else{
            $rows = Capsule::table('tblhosting')->where('tblhosting.userid',$userId)->where('tblhosting.billingcycle','Free Account')->join('tblproducts','tblproducts.id','=','tblhosting.packageid')->where('tblproducts.autoterminatedays','>',0)->get();
        }
        return $rows;
    }

    public static function getAddonSettings(){
        $settings = [];
        // Custom addon settings
        $row = Capsule::table('mod_chartmogul_settings')->get();
        foreach ($row as $setting) {
            $settings[$setting->name] = $setting->value;
        }
        // WHMCS addon settings
        $row = Capsule::table('tbladdonmodules')->where('module', 'chartmogul')->get();
        foreach ($row as $setting) {
            $settings[$setting->setting] = $setting->value;
        }

        return $settings;
    }

}
