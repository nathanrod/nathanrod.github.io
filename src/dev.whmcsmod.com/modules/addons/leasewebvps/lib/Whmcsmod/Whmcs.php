<?php

namespace WHMCS\Module\Addon\Chartmogul\Whmcsmod;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use Illuminate\Database\Capsule\Manager as Capsule;

class Whmcs
{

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
        $row = Capsule::table('tblclients')->join('tblcurrencies', 'tblcurrencies.id', '=', 'tblclients.currency')->where('tblclients.id', '=', $clientId)->get();

        return reset($row);
    }

    public static function getClients($offset = 0, $limit = 99999)
    {
        $row = Capsule::table('tblclients')->where('id', '>', $offset)->orderBy('id', 'asc')->limit($limit)->get();

        return $row;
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

        return localAPI($command, $values, $whmcsAdmin);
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

        return localAPI($command, $values, $whmcsAdmin);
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
}
