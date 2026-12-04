<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}


if( !class_exists('MailCheap\MailCheap')){
    require 'lib/Transport.php';
    require 'lib/Mailcheap.php';
}

/**
 * Define module related meta data.
 *
 * Values returned here are used to determine module related abilities and
 * settings.
 *
 * @see https://developers.whmcs.com/provisioning-modules/meta-data-params/
 *
 * @return array
 */
function mailcheap_MetaData()
{
    return array(
        'DisplayName' => 'MailCheap',
        'APIVersion' => '1.1', // Use API Version 1.1
        'RequiresServer' => true, // Set true if module requires a server to work
        'DefaultNonSSLPort' => '1111', // Default Non-SSL Connection Port
        'DefaultSSLPort' => '1112', // Default SSL Connection Port
    );
}

/**
 * Define product configuration options.
 *
 * The values you return here define the configuration options that are
 * presented to a user when configuring a product for use with the module. These
 * values are then made available in all module function calls with the key name
 * configoptionX - with X being the index number of the field from 1 to 24.
 *
 * You can specify up to 24 parameters, with field types:
 * * text
 * * password
 * * yesno
 * * dropdown
 * * radio
 * * textarea
 *
 * Examples of each and their possible configuration parameters are provided in
 * this sample function.
 *
 * @see https://developers.whmcs.com/provisioning-modules/config-options/
 *
 * @return array
 */
function mailcheap_ConfigOptions()
{
    return array(
        // a text field type allows for single line text input
        'quota' => array(
            'Type' => 'text',
            'Size' => '25',
            'Default' => '500',
            'Description' => 'Storage quota',
        ),
        'quotaDomains' => array(
             'Type' => 'text',
             'Size' => '25',
             'Default' => '5',
             'Description' => 'Quota domains',
         ),
        'quotaMailboxes' => array(
             'Type' => 'text',
             'Size' => '25',
             'Default' => '5',
             'Description' => 'Quota mailboxes',
         ),
        'quotaAliases' => array(
             'Type' => 'text',
             'Size' => '25',
             'Default' => '5',
             'Description' => 'Quota aliases',
         ),
         'quotaDomainAliases' => array(
             'Type' => 'text',
             'Size' => '25',
             'Default' => '5',
             'Description' => 'Quota domain aliases',
         )
    );
}

/**
 * Provision a new instance of a product/service.
 *
 * Attempt to provision a new instance of a given product/service. This is
 * called any time provisioning is requested inside of WHMCS. Depending upon the
 * configuration, this can be any of:
 * * When a new order is placed
 * * When an invoice for a new order is paid
 * * Upon manual request by an admin user
 *
 * @param array $params common module parameters
 *
 * @see https://developers.whmcs.com/provisioning-modules/module-parameters/
 *
 * @return string "success" or an error message
 */
function mailcheap_CreateAccount(array $params)
{
	try {
	$params['domain'] = $params['customfields']['domain'];
        $client = new \MailCheap\MailCheap($params);
        $auth = $client->auth($params);
        if( ( !$auth->error) &&  $auth->auth->status == 'success' ){
	    $token = $auth->auth->auth_token;
	    $request = $client->createDomain($params,$token);
            $request = $client->createUser($params,$token);
            if( $request->error ){
                throw new Exception($request->message);
            }
        }else{
            throw new Exception(json_encode($auth));
        }

    } catch (Exception $e) {
        // Record the error in WHMCS's module log.
        logModuleCall(
            'MailCheap',
            __FUNCTION__,
            $params,
            $e->getMessage()
        );

        return $e->getMessage();
    }

    return 'success';
}

/**
 * Suspend an instance of a product/service.
 *
 * Called when a suspension is requested. This is invoked automatically by WHMCS
 * when a product becomes overdue on payment or can be called manually by admin
 * user.
 *
 * @param array $params common module parameters
 *
 * @see https://developers.whmcs.com/provisioning-modules/module-parameters/
 *
 * @return string "success" or an error message
 */
function mailcheap_SuspendAccount(array $params)
{
    try {
         $params['domain'] = $params['customfields']['domain'];
         $client = new \MailCheap\MailCheap($params);
         $auth = $client->auth($params);
         if( ( !$auth->error) &&  $auth->auth->status == 'success' ){
             $token = $auth->auth->auth_token;
             $request = $client->disableUser($params['username'],$token);
             if( $request->error ){
                 throw new Exception($request->message);
             }
         }else{
             throw new Exception(json_encode($auth));
         }

     } catch (Exception $e) {
         // Record the error in WHMCS's module log.
         logModuleCall(
             'MailCheap',
             __FUNCTION__,
             $params,
             $e->getMessage()
         );

         return $e->getMessage();
     }

     return 'success';

}

/**
 * Un-suspend instance of a product/service.
 *
 * Called when an un-suspension is requested. This is invoked
 * automatically upon payment of an overdue invoice for a product, or
 * can be called manually by admin user.
 *
 * @param array $params common module parameters
 *
 * @see https://developers.whmcs.com/provisioning-modules/module-parameters/
 *
 * @return string "success" or an error message
 */
function mailcheap_UnsuspendAccount(array $params)
{
    try {
          $params['domain'] = $params['customfields']['domain'];
          $client = new \MailCheap\MailCheap($params);
          $auth = $client->auth($params);
          if( ( !$auth->error) &&  $auth->auth->status == 'success' ){
              $token = $auth->auth->auth_token;
              $request = $client->enableUser($params['username'],$token);
              if( $request->error ){
                  throw new Exception($request->message);
              }
          }else{
              throw new Exception(json_encode($auth));
          }

      } catch (Exception $e) {
          // Record the error in WHMCS's module log.
          logModuleCall(
              'MailCheap',
              __FUNCTION__,
              $params,
              $e->getMessage()
          );

          return $e->getMessage();
      }

      return 'success';

}

/**
 * Terminate instance of a product/service.
 *
 * Called when a termination is requested. This can be invoked automatically for
 * overdue products if enabled, or requested manually by an admin user.
 *
 * @param array $params common module parameters
 *
 * @see https://developers.whmcs.com/provisioning-modules/module-parameters/
 *
 * @return string "success" or an error message
 */
function mailcheap_TerminateAccount(array $params)
{
    try {
          $params['domain'] = $params['customfields']['domain'];
          $client = new \MailCheap\MailCheap($params);
          $auth = $client->auth($params);
          if( ( !$auth->error) &&  $auth->auth->status == 'success' ){
              $token = $auth->auth->auth_token;
              if( !$params['domain'] ){
                  throw new Exception("Missing domain name");
              }
              $request = $client->deleteDomain($params['domain'],$token);
              $request = $client->deleteUser($params['username'],$token,$params['domain']);
              if( $request->error ){
                  throw new Exception($request->message);
              }
          }else{
              throw new Exception(json_encode($auth));
          }

      } catch (Exception $e) {
          // Record the error in WHMCS's module log.
          logModuleCall(
              'MailCheap',
              __FUNCTION__,
              $params,
              $e->getMessage()
          );

          return $e->getMessage();
      }

      return 'success';

}

/**
 * Test connection with the given server parameters.
 *
 * Allows an admin user to verify that an API connection can be
 * successfully made with the given configuration parameters for a
 * server.
 *
 * When defined in a module, a Test Connection button will appear
 * alongside the Server Type dropdown when adding or editing an
 * existing server.
 *
 * @param array $params common module parameters
 *
 * @see https://developers.whmcs.com/provisioning-modules/module-parameters/
 *
 * @return array
 */
function mailcheap_TestConnection(array $params)
{
    try {
        $params['domain'] = $params['customfields']['domain'];
        $client = new \MailCheap\MailCheap($params);
        $auth = $client->auth($params);
        if( $auth->auth->status == 'success' ){
            $success = true;
            $errorMsg = '';
        }else{
            $success = false;
            $errorMsg = $auth->auth->message;
        }
    } catch (Exception $e) {
        // Record the error in WHMCS's module log.
        logModuleCall(
            'mailcheap',
            __FUNCTION__,
            $params,
            $e->getMessage()
        );

        $success = false;
        $errorMsg = $e->getMessage();
    }

    return array(
        'success' => $success,
        'error' => $errorMsg,
    );
}

/**
 * Additional actions an admin user can invoke.
 *
 * Define additional actions that an admin user can perform for an
 * instance of a product/service.
 *
 * @see mailcheap_buttonOneFunction()
 *
 * @return array
 */
function mailcheap_AdminCustomButtonArray()
{
    return array(
    );
}

/**
 * Additional actions a client user can invoke.
 *
 * Define additional actions a client user can perform for an instance of a
 * product/service.
 *
 * Any actions you define here will be automatically displayed in the available
 * list of actions within the client area.
 *
 * @return array
 */
function mailcheap_ClientAreaCustomButtonArray()
{
    return array(
        'Email Accounts' => 'accounts',
        'Email Aliases' => 'emailaliases',
        'Domain Aliases' => 'domainaliases',
        'DKIM Settings' => 'dkim',
        'Block list' => 'blocklist',
        'Spam thresholds' => 'thresholds',
    );
}


/**
 * Admin services tab additional fields.
 *
 * Define additional rows and fields to be displayed in the admin area service
 * information and management page within the clients profile.
 *
 * Supports an unlimited number of additional field labels and content of any
 * type to output.
 *
 * @param array $params common module parameters
 *
 * @see https://developers.whmcs.com/provisioning-modules/module-parameters/
 * @see mailcheap_AdminServicesTabFieldsSave()
 *
 * @return array
 */
function mailcheap_AdminServicesTabFields(array $params)
{
    try {
        $client = new \MailCheap\MailCheap($params);
        $auth = $client->auth($params);
        $token = $auth->auth->auth_token;
        $domains = $client->getDomains($token);
        $verificationCode = '';
        $params['domain'] = trim($params['customfields']['domain']);
        $status = false;
        foreach($domains->domains as $d ){
            if( $d == $params['domain'] ){
                $status = "Verified";
                continue;
             }
        }

        if (!$status) {
            foreach($domains->domains_pending_verification as $d ){
                if( $d->domain == $params['domain'] ){
                    $verificationCode = $d->verification_code;
                    $status = "Pending";
                    continue;
                }
            }
        }

        $mxRecords = false;
        $mx = dns_get_record($params['domain'], DNS_MX);
        if ($mx) {
            foreach ($mx as $_) {
                $mxRecords .= $_['pri'].' '.$_['target'].', ';
            }
        }

        return [
            "TXT Verification Code" => $verificationCode,
            "Verification Status" => $status ? $status : 'Not Found',
            "MX Records" => $mxRecords ? trim($mxRecords) : 'Unknown',
        ];
    } catch (Exception $e) {
        // Record the error in WHMCS's module log.
        logModuleCall(
            'mailcheap',
            __FUNCTION__,
            $params,
            $e->getMessage(),
            $e->getTraceAsString()
        );

        // In an error condition, simply return no additional fields to display.
    }

    return array();
}

/**
 * Execute actions upon save of an instance of a product/service.
 *
 * Use to perform any required actions upon the submission of the admin area
 * product management form.
 *
 * It can also be used in conjunction with the AdminServicesTabFields function
 * to handle values submitted in any custom fields which is demonstrated here.
 *
 * @param array $params common module parameters
 *
 * @see https://developers.whmcs.com/provisioning-modules/module-parameters/
 * @see mailcheap_AdminServicesTabFields()
 */
function mailcheap_AdminServicesTabFieldsSave(array $params)
{
}

/**
 * Client area output logic handling.
 *
 * This function is used to define module specific client area output. It should
 * return an array consisting of a template file and optional additional
 * template variables to make available to that template.
 *
 * The template file you return can be one of two types:
 *
 * * tabOverviewModuleOutputTemplate - The output of the template provided here
 *   will be displayed as part of the default product/service client area
 *   product overview page.
 *
 * * tabOverviewReplacementTemplate - Alternatively using this option allows you
 *   to entirely take control of the product/service overview page within the
 *   client area.
 *
 * Whichever option you choose, extra template variables are defined in the same
 * way. This demonstrates the use of the full replacement.
 *
 * Please Note: Using tabOverviewReplacementTemplate means you should display
 * the standard information such as pricing and billing details in your custom
 * template or they will not be visible to the end user.
 *
 * @param array $params common module parameters
 *
 * @see https://developers.whmcs.com/provisioning-modules/module-parameters/
 *
 * @return array
 */



function mailcheap_ClientArea(array $params)
{
    // Determine the requested action and set service call parameters based on
    // the action.
    $requestedAction = isset($_REQUEST['customAction']) ? $_REQUEST['customAction'] : '';

    if ($requestedAction == 'manage') {
        $serviceAction = 'get_usage';
        $templateFile = 'templates/manage.tpl';
    } else {
        $serviceAction = 'get_stats';
        $templateFile = 'templates/overview.tpl';
    }

    try {
        // Call the service's function based on the request action, using the
        // values provided by WHMCS in `$params`.

        $client = new \MailCheap\MailCheap($params);
        $auth = $client->auth($params);
        $token = $auth->auth->auth_token;
        $domains = $client->getDomains($token);
        $domainExists = false;
        $verificationCode = '';
        $params['domain'] = $params['customfields']['domain'];
        foreach($domains->domains_pending_verification as $d ){
            if( $d->domain == $params['domain'] ){
                $verificationCode = $d->verification_code;
            }
        }
        foreach($domains->domains as $d ){
            if( $d == $params['domain'] ){
                $domainExists = true;
            }
        }

        $hasMxRecordSet = false;
        $dnsRecords = dns_get_record ($params['domain'],DNS_MX);
        foreach($dnsRecords as $record ){
            if($record['target'] == $params['serverhostname']){
                $hasMxRecordSet =  true;
            }
        }
        $response = array();
        return array(
            'tabOverviewReplacementTemplate' => $templateFile,
            'templateVariables' => array(
                'hostname' => $params['serverhostname'],
                'verificationCode' => $verificationCode,
                'hasMxRecordSet' => $hasMxRecordSet,
                'domainExists' => $domainExists
            ),
        );
    } catch (Exception $e) {
        // Record the error in WHMCS's module log.
        logModuleCall(
            'mailcheap',
            __FUNCTION__,
            $params,
            $e->getMessage(),
            $e->getTraceAsString()
        );

        // In an error condition, display an error page.
        return array(
            'tabOverviewReplacementTemplate' => 'templates/error.tpl',
            'templateVariables' => array(
                'usefulErrorHelper' => $e->getMessage(),
            ),
        );
    }
}

function mailcheap_accounts($params){
    try{
        $params['domain'] = $params['customfields']['domain'];
        $values = [];
        $values['templatefile'] = 'templates/accounts';
        $client = new \MailCheap\MailCheap($params);
        $auth = $client->auth($params);
        if( ( !$auth->error) &&  $auth->auth->status == 'success' ){
            $token = $auth->auth->auth_token;
            if (isset($_POST['delete']) && $_POST['delete']) {
                $request = $client->deleteMailUser( $_POST['delete'],$token);
                if( $request->error ){
                    header('Location: clientarea.php?action=productdetails&name=' . $_POST['delete']  . '&a=accounts&id=' . $params['serviceid'] . "&error=" . $request->message);
                    die();
                }
                $url = 'clientarea.php?action=productdetails&name=' . $_POST['delete']  . '&a=accounts&m=deleted&id=' . $params['serviceid'];
                header('Location: ' . $url);
                die();

            }
            $usedQuota = 0;
            $total30 = 0;
            $total100 = 0;
            $accounts = $client->getAccounts($params['domain'],$token);
            foreach( $accounts->accounts as $k => $v ){
                $usedQuota += $v->storagequota_total;
                if($v->storagequota_total == 30000){
                    $total30++;
                }
                if($v->storagequota_total == 100000){
                    $total100++;
                }

            }
            $accountsLimit = $params['configoptions']['Mail accounts'];
            if (isset($_GET['add']) && $_GET['add']) {
                if (isset($_POST['username']) && $_POST['username']) {
                    $user = [];
                    $user['username'] = $_POST['username'] . '@' . $params['domain'];
                    $user['password'] = $_POST['password'];
                    $user['quota'] = $_POST['quota'];
                    $user['email'] = $params['clientsdetails']['email'];
                    $user['domain'] = $params['domain'];
                    switch ($_POST['mailbox-type']){
                        case '30':
                            $user['quota'] = 30000;
                            break;
                        case '100':
                             $user['quota'] = 100000;
                             break;
                       default:
                             break;
                    }
                    $newUser = $client->createMailUser( $user,$token );
                    if( !isset( $newUser->error ) ){
                        $url = 'clientarea.php?action=productdetails&name=' . $user['username']  . '&id=' . $params['serviceid'] . '&a=accounts&m=create';
                        header('Location: ' . $url);
                        die();

                    }else{
                        header('Location: clientarea.php?action=productdetails&name=' . $user['username']  . '&a=accounts&id=' . $params['serviceid'] . "&error=" . $newUser->message);
                        die();
                    }
                    return 'success';
                }
                $values['vars']['total30'] = $total30;
                $values['vars']['total100'] = $total100;
                $values['vars']['limit30'] = $params['configoptions']['30_mailboxes'];
                $values['vars']['limit100'] = $params['configoptions']['100_mailboxes'];
                $values['templatefile'] = 'templates/accountsAdd';
                return $values;

            }

            if (isset($_GET['edit']) && $_GET['edit']) {
            foreach( $accounts->accounts as $account ){
                if( $account->username == $_GET['edit'] ){
                    $values['vars']['account'] = $account;

                }
            }
            $status = $client->get2faStatus($values['vars']['account']->username,$token);
            $values['vars']['accountName'] =  $_GET['edit'];
            $values['vars']['2fa'] = $status->{"2fa"};
            $values['vars']['total30'] = $total30;
            $values['vars']['total100'] = $total100;
            $values['vars']['limit30'] = $params['configoptions']['30_mailboxes'];
            $values['vars']['limit100'] = $params['configoptions']['100_mailboxes'];
            $values['templatefile'] = 'templates/accountsEdit';
            return $values;
        }

        if (isset($_GET['update']) && $_GET['update']) {
            foreach( $accounts->accounts as $account ){
                if( $account->username == $_GET['update'] ){
                    $params2 = [
                        'storagequota_total' => (int)$params['configoption1']
                    ];
                    $params2['password'] = $_GET['password'];
                    switch ($_GET['mailbox-type']){
                         case '30':
                             $params2['storagequota_total'] = 30000;
                             break;
                         case '100':
                              $params2['storagequota_total'] = 100000;
                              break;
                        default:
                              break;
                    }
                    if( $account->storagequota_total/1000 != $_GET['mailbox-type']){ 
                    //Validate mailbox size limit
                    if( $_GET['mailbox-type'] == 30 && ( ($total30) == $params['configoptions']['30_mailboxes'])){
                         header('Location: clientarea.php?action=productdetails&a=accounts&id=' . $params['serviceid'] . "&error=limit");
                         die();
                    }
                    if( $_GET['mailbox-type'] == 100 && ( ($total100) == $params['configoptions']['100_mailboxes'])){
                        header('Location: clientarea.php?action=productdetails&a=accounts&id=' . $params['serviceid'] . "&error=limit");
                        die();
                    }
                    }
                    $request = $client->updateMailUser( $_GET['update'], $params2, $token);
                    if( isset( $request->error ) ){
                        header('Location: clientarea.php?action=productdetails&name=' .  $_GET['update']  . '&a=accounts&id=' . $params['serviceid'] . "&error=" . $request->message);
                        die();
                    }
                    header('Location: clientarea.php?action=productdetails&name=' .  $_GET['update']  . '&a=accounts&m=updated&id=' . $params['serviceid']);
                    die();
                }
            }
        }
        if (isset($_GET['2fa']) && $_GET['2fa']) {
            if(isset($_GET['disable-2fa'])){
                $client->disable2fa($_GET['username'],$token);
            }
            header('Location: clientarea.php?action=productdetails&id=' . $params['serviceid'] . '&a=accounts&m=update');
            die();
        }


            $domains = $client->getDomains($token);
            $verificationCode = '';
            foreach($domains->domains_pending_verification as $d ){
                if( $d->domain == $params['domain'] ){
                    $verificationCode = $d->verification_code;
                }
            }

            $values['vars']['verificationCode'] = $verificationCode;
            $accounts = $client->getAccounts($params['domain'],$token);
            $totalQuota = 0;
            foreach($accounts->accounts as $k => $v){
                $totalQuota += $v->storagequota_total;
            }


            $numberOfAccounts = count($accounts->accounts ?? []);
            $values['vars']['accounts'] = $accounts->accounts;
            $hasLimit = $numberOfAccounts >= $accountsLimit;
            $values['vars']['hasLimit'] = $hasLimit;
            $values['vars']['limit'] = $accountsLimit;
            $values['vars']['used'] = $numberOfAccounts;
            $values['vars']['quotaUsed'] = $totalQuota;
            $values['vars']['quotaTotal'] = $params['configoptions']['Total Quota'];
            $values['vars']['total30'] = $total30;
            $values['vars']['total100'] = $total100;
            $values['vars']['limit30'] = $params['configoptions']['30_mailboxes'];
            $values['vars']['limit100'] = $params['configoptions']['100_mailboxes'];
            $hasMxRecordSet = false;
            $dnsRecords = dns_get_record ($params['domain'],DNS_MX);
            foreach($dnsRecords as $record ){
                if($record['target'] == $params['serverhostname']){
                    $hasMxRecordSet =  true;
                }
            }
            $values['vars']['hasMxRecordSet'] = $hasMxRecordSet;

            if( $request->error ){
                header('Location: clientarea.php?action=productdetails&a=accounts&id=' . $params['serviceid'] . "&error=" . $request->message);
                die();
            }
        }else{
            throw new Exception(json_encode($auth));
        }
        return $values;

    }catch(Exception $e){
        $values['templatefile'] = 'templates/error';
        $values['vars']['mailerror'] = $e->getMessage();
        return $values;
    }
}

function mailcheap_dkim($params){
    try{
        $params['domain'] = $params['customfields']['domain'];
        $values = array();
        $values['templatefile'] = 'templates/dkim';
        $client = new \MailCheap\MailCheap($params);
        $auth = $client->auth($params);
        $token = $auth->auth->auth_token;
        if (isset($_REQUEST['add']) && $_REQUEST['add']) {
            if( isset( $_REQUEST['dkim']) ){
                $request = $client->enableDkim( $params['domain'],$token );
            }else{
                $request = $client->disableDkim( $params['domain'],$token );
            }
            if( !isset( $request->error) ){
                header('Location: clientarea.php?action=productdetails&a=dkim&m=create&id=' . $params['serviceid']);
                die();
            }else{
                header('Location: clientarea.php?action=productdetails&a=accounts&id=' . $params['serviceid'] . "&error=" . $request->message);
                die();
            }
        }

        $dkim = $client->getDkimStatus($params['domain'],$token);
        $values['vars']['dkim'] = $dkim->dkim;
        $results = dns_get_record($params['domain'], DNS_TXT, $authns, $addtl);
        $values['vars']['dkim_entry'] =  false;
        if($results){
            foreach($results as $result){
                if( $result['txt'] == $dkim->dkim->dkim_key ){
                     $values['vars']['dkim_entry'] = true;
                } 
            }
        }
        return $values;
    }catch (Exception $e) {
        logModuleCall(
            'mailcheap',
            __FUNCTION__,
            $e->getMessage(),
            ''
        );
        return $e->getMessage();
    }
}

function mailcheap_blocklist($params){
     try{
         $params['domain'] = $params['customfields']['domain'];
         $values = array();
         $values['templatefile'] = 'templates/blocklist';
         $client = new \MailCheap\MailCheap($params);
         $auth = $client->auth($params);
         $token = $auth->auth->auth_token;
         if (isset($_POST['add']) && $_POST['add']) {
             $blockList = $client->getBlockList($params['domain'],$token);
             if(!$blockList){
                 $client->addFilter($params['domain'],$token, $_POST['action-type'], $_POST['account']);
             }else{
                 switch( $_POST['action-type'] ){
                     case 'whitelist':
                         if(!isset($blockList->whitelisted_sender_domains)){
                             $client->addFilter($params['domain'],$token, $_POST['action-type'], $_POST['account']);
                         }else{
                             $_REQUEST['account'] .= ',' . implode(',',$blockList->whitelisted_sender_domains);
                             $client->updateFilter($params['domain'],$token, $_POST['action-type'], $_POST['account']);
                         }
                         break;
                     case 'blacklist':
                         if(!isset($blockList->blacklisted_sender_domains)){
                             $client->addFilter($params['domain'],$token, $_POST['action-type'], $_POST['account']);
                         }else{
                             $_REQUEST['account'] .= ',' . implode(',',$blockList->blacklisted_sender_domains);
                             $client->updateFilter($params['domain'],$token, $_POST['action-type'], $_POST['account']);
                         }
                         break;
                  }
             }
             if( !isset( $request->error) ){
                 header('Location: clientarea.php?action=productdetails&a=blocklist&m=update&id=' . $params['serviceid']);
                 die();
             }else{
                 header('Location: clientarea.php?action=productdetails&a=accounts&id=' . $params['serviceid'] . "&error=" . $request->message);
                 die();
             }
         }

         if (isset($_POST['delete']) && $_POST['delete']) {
              $blockList = $client->getBlockList($params['domain'],$token);
              if( isset( $_POST['delete-whitelist'])){
                  $action = "whitelist";
                  $domains = str_replace( $_POST['delete'],'',$blockList->whitelisted_sender_domains);
              }else{
                  $action = "blacklist";
                  $domains = str_replace( $_POST['delete'],'',$blockList->blacklisted_sender_domains);
              }
              foreach($domains as $k => $v){
                  if(!$v){
                      unset($domains[$k]);
                  }
              }
              if(is_array($domains)){
                  $domains = implode(',',$domains);
                  if( $domains ){
                      $client->updateFilter($params['domain'],$token, $action, $domains);
                  }else{
                      $client->deleteFilter($params['domain'],$token, $action);
                  }
                  if( !isset( $request->error) ){
                      header('Location: clientarea.php?action=productdetails&a=blocklist&m=update&id=' . $params['serviceid']);
                      die();
                  }else{
                      header('Location: clientarea.php?action=productdetails&a=accounts&id=' . $params['serviceid'] . "&error=" . $request->message);
                      die();
                  }
              }
          }


         $blockList = $client->getBlockList($params['domain'],$token);
         $values['vars']['blockList'] = $blockList;
         return $values;
     }catch (Exception $e) {
         logModuleCall(
             'mailcheap',
             __FUNCTION__,
             $e->getMessage(),
             ''
         );
         return $e->getMessage();
     }
 }


function mailcheap_emailaliases($params){
     try{
         $params['domain'] = $params['customfields']['domain'];
         $values = array();
         $values['templatefile'] = 'templates/emailaliases';
         $client = new \MailCheap\MailCheap($params);
         $auth = $client->auth($params);
         $token = $auth->auth->auth_token;
         if (isset($_GET['add']) && $_GET['add']) {
             if (isset($_POST['username']) && $_POST['username']) {
                 $alias = $_POST['username'] . '@' . $params['domain'];
                 $request = $client->createEmailAlias( $alias,$_POST['account'],$token );
                 if( !isset( $request->error) ){
                     header('Location: clientarea.php?action=productdetails&name=' . $alias  . '&a=emailaliases&m=create&id=' . $params['serviceid']);
                     die();
                 }else{
                     header('Location: clientarea.php?action=productdetails&name=' . $alias  . '&a=emailaliases&id=' . $params['serviceid'] . "&error=" . $request->message);
                     die();
                 }
             }
         }
         $aliases = $client->getEmailAliases($token);
         if (isset($_POST['delete']) && $_POST['delete']) {
             $request = $client->deleteEmailAlias( $_POST['delete'],$token );
             $alias = $_POST['delete'];
             if( $request->error ){
                 header('Location: clientarea.php?action=productdetails&name=' . $alias  . '&a=emailaliases&id=' . $params['serviceid'] . "&error=" . $request->message);
                 die();
             }
             header('Location: clientarea.php?action=productdetails&name=' . $alias  . '&a=emailaliases&m=deleted&id=' . $params['serviceid']);
             die();
         }

         if (isset($_POST['update']) && $_POST['update']) {
             $alias = $_POST['username'];
             $request = $client->updateEmailAlias( $_POST['username'],$_POST['account'],$token );
             if( $request->error ){
                 header('Location: clientarea.php?action=productdetails&name=' . $alias  . '&a=emailaliases&id=' . $params['serviceid'] . "&error=" . $request->message);
                 die();
             }
             header('Location: clientarea.php?action=productdetails&name=' . $alias  . '&a=emailaliases&m=update&id=' . $params['serviceid']);
             die();
         };


         if (isset($_GET['edit']) && $_GET['edit']) {
             foreach( $aliases->aliases as $alias ){
                 if( $alias->alias == $_GET['edit'] ){
                     $values['vars']['aliases'] = $alias;
                 }
             }
             $recipients = explode(',',$values['vars']['aliases']->recipients);
             $accounts = $client->getAccounts($params['domain'],$token);
             $values['vars']['accounts'] = $accounts->accounts;
             $values['vars']['aliasEmail'] =  $_GET['edit'];
             $values['vars']['recipients'] = $recipients;
             $values['templatefile'] = 'templates/emailAliasEdit';
             return $values;
         }

         foreach( $aliases->aliases as $k => $v ){
              $emailArray = explode('@', $v->alias );
              if( $emailArray[1] != $params['domain'] ){
                  unset($aliases->aliases[$k]);
              }
          }
         $accounts = $client->getAccounts($params['domain'],$token);
         $values['vars']['accounts'] = $accounts->accounts;
         $values['vars']['aliases'] = $aliases->aliases;
         return $values;
     }catch (Exception $e) {
         logModuleCall(
             'mailcheap',
             __FUNCTION__,
             $e->getMessage(),
             ''
         );
         return $e->getMessage();
     }
 }


function mailcheap_domainaliases($params){
    try{
        $params['domain'] = $params['customfields']['domain'];
        $values = array();
        $values['templatefile'] = 'templates/domainaliases';
        $client = new \MailCheap\MailCheap($params);
        $auth = $client->auth($params);
        $token = $auth->auth->auth_token;
        if (isset($_POST['add']) && $_POST['add']) {
            if (isset($_POST['username']) && $_POST['username']) {
                $alias = $_POST['username'];
                $request = $client->createDomainAlias( $alias,$params['domain'],$token );
                if( !isset( $request->error) ){
                    header('Location: clientarea.php?action=productdetails&name=' . $alias  . '&a=domainaliases&m=create&id=' . $params['serviceid']);
                    die();

                }else{
                    header('Location: clientarea.php?action=productdetails&name=' . $alias  . '&a=accounts&id=' . $params['serviceid'] . "&error=" . $request->message);
                }
            }
        }
        $aliases = $client->getDomainAliases($token);
        if (isset($_GET['delete']) && $_GET['delete']) {
            $request = $client->deleteDomainAlias( $_GET['delete'],$token );
            if( $request->error ){
                header('Location: clientarea.php?action=productdetails&a=accounts&id=' . $params['serviceid'] . "&error=" . $request->message);
            }
            header('Location: clientarea.php?action=productdetails&name=' . $_GET['delete']  . '&a=domainaliases&m=deleted&id=' . $params['serviceid']);
           die();

        }

        foreach( $aliases->domain_aliases as $k => $v ){
             if( $v->rcpt_domain != $params['domain'] ){
                 unset($aliases->domain_aliases[$k]);
             }
         }

         foreach( $aliases->domain_aliases_pending_verification as $k => $v ){
             if( $v->rcpt_domain != $params['domain'] ){
                 unset($aliases->domain_aliases_pending_verification[$k]);
             }
         }


        $values['vars']['aliases'] = $aliases;
        $values['vars']['cdomain'] = $params['domain'];
        return $values;
    }catch (Exception $e) {
        logModuleCall(
            'mailcheap',
            __FUNCTION__,
            $e->getMessage(),
            ''
        );
        return $e->getMessage();
    }
}

function mailcheap_ChangePackage(array $params)
{
    try {
    } catch (Exception $e) {
        logModuleCall(
            'mailcheap',
            __FUNCTION__,
            $params,
            $e->getMessage()
        );

        return $e->getMessage();
    }

    return 'success';
}

function mailcheap_thresholds($params){
     try{
         $params['domain'] = $params['customfields']['domain'];
         $values = array();
         $values['templatefile'] = 'templates/thresholds';
         $client = new \MailCheap\MailCheap($params);
         $auth = $client->auth($params);
         $token = $auth->auth->auth_token;
         $globalThresholds = $client->getGlobalThresholds($token);
         if (isset($_POST['add']) && $_POST['add']) {
             if(isset($_POST['reset'])){
                 $client->deleteThresholds($params['domain'],$token);
                 if( !isset( $request->error) ){
                      header('Location: clientarea.php?action=productdetails&a=thresholds&m=update&id=' . $params['serviceid']);
                      die();
                  }else{
                      throw new Exception( $request->message );
                  }
             }else{
                 $thresholds = $client->getThresholds($params['domain'],$token);
                 if(!$thresholds){
                     $request = $client->createThreshold($params['domain'],$token, $_REQUEST['reject'], $_REQUEST['header'], $_REQUEST['greylist']);
                 }else{
                     $request = $client->updateThreshold($params['domain'],$token, $_REQUEST['reject'], $_REQUEST['header'], $_REQUEST['greylist']);
                 }
                 if( !isset( $request->error) ){
                     header('Location: clientarea.php?action=productdetails&a=thresholds&m=update&id=' . $params['serviceid']);
                     die();
                 }else{
                     throw new Exception( $request->message );
                 }
            }
         }


         $thresholds = $client->getThresholds($params['domain'],$token);
         $values['vars']['thresholds'] = $thresholds;
         $values['vars']['globalThresholds'] = $globalThresholds;
         return $values;
     }catch (Exception $e) {
         logModuleCall(
             'mailcheap',
             __FUNCTION__,
             $e->getMessage(),
             ''
         );
         return $e->getMessage();
     }
}

