<?php

namespace WHMCS\Module\Addon\Chartmogul;

class Customer{

    /*
    *  Find customer by external id
    * @param integer $dataSourceId Chartmogul datasource id
    * @param integer $externalId Chartmogul customer external id
    */

    public static function getById($dataSourceId,$externalId){
        $customer = \ChartMogul\Customer::findByExternalId([
            'data_source_uuid' => $dataSourceId,
            'external_id' => $externalId,
        ]);
        return $customer;
    }

    /*
     *  Export WHMCScustomer to chartmogul
     * @param string $dataSourceID Chartmogul datasource id
     * @param object $whmcsCustomer WHMCS customer
     * @param string $externalId Chartmogul customer external id
     * @param boolean trial $trial Set curstomer as trial
     * @param boolean autoterminate $autoterminate Set trial if it has a autoteminate product
    */
    public static function create($dataSourceId,$whmcsCustomer,$externalId,$trial=false,$autoterminate=false){
        $name = $whmcsCustomer->firstname ? ($whmcsCustomer->firstname.' '.$whmcsCustomer->lastname) : 'no name';
        $email = \Whmcsmod\Helpers::isValidEmail($whmcsCustomer->email) ? $whmcsCustomer->email : $whmcsCustomer->id.'@novalidemail.com';
        $now = new \Datetime();

        $userData = [
            'data_source_uuid' => $dataSourceId,
            'external_id' => $externalId,
            'name' => $name,
            'email' => $email,
            'country' => $whmcsCustomer->country,
            'city' => $whmcsCustomer->city,
            'zip' => $whmcsCustomer->postcode,
            'lead_created_at' => $whmcsCustomer->datecreated,
        ];

        if( $trial ){
            $userData['free_trial_started_at'] = $whmcsCustomer->datecreated;
        }elseif( $autoterminate ){
            $trials = Whmcsmod\Whmcs::getTrials( $whmcsCustomer->id );
            if( $trials ){
                if( isset( $trials[0]->regdate ) ){
                    $trialDate = (strtotime($trials[0]->regdate) < strtotime($whmcsCustomer->datecrated))?$whmcsCustomer->datecreated:$trials[0]->regdate;
                    $userData['free_trial_started_at'] = $trialDate;
                }
            }
        }
        try {
            $customer = \ChartMogul\Customer::create($userData);
            return $customer;
        }catch(\Exception $e){
            logModuleCall('chartmogul', 'Client created invoice paid', serialize( $customer ), $e->getMessage());
            return false;
        }
    }
}
