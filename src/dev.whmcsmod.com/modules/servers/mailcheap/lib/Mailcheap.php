<?php

namespace MailCheap;

class MailCheap extends Transport{

    protected $url;
    protected $token;
    protected $username;

    /*
    *
    * Initialize connection
    * @param array $params
    */

    public function __construct(array $params){
        if( $params['serversecure'] ){
            $this->url = 'https://' . $params['serverhostname'];
        }else{
            $this->url = 'http://' . $params['serverhostname'];
        }
        parent::__construct();
    }

    /*
    *
    * Authentication POST request --> this is used to get auth_token (authorization token to be used in subsequent calls - valid for 24 hours)
    *
    */

    public function auth($params){
        $this->username = $params['serverusername'];
        $request = $this->request( 'post', '/api/v1/auth/',[ 'username' => $params['serverusername'],'password' => $params['serverpassword'] ] );
        return $request;

    }

    /*
    * Accounts POST request --> creating DomainAdmin
    *
    * @param array $params
    * @param string $token
    */

    public function createUser(array $params, string $token, $permLevel = 'DomainAdmin'){
        $this->token = $token;
        $params = [
            "username" => $params['username'],
            "password" =>  htmlspecialchars_decode($params['password']),
            "perm_level" => $permLevel,
            "api_access" => 1,
            "enabled" => 1,
            "recovery_email" => strtolower($params['clientsdetails']['email']),
            "language" => "en",
            "domains" => '',
            "storagequota_total" => (int)$params['configoption1'],
            "quota_domains" => (int)$params['configoption2'],
            "quota_mailboxes" => (int)$params['configoption3'],
            "quota_aliases" => (int)$params['configoption4'],
            "quota_domainaliases" => (int)$params['configoption5'],
        ];
        $request = $this->request( 'post', '/api/v1/accounts/',$params );
        return $request;
    }


    /*
    * Accounts POST request --> creating DomainAdmin
    *
    * @param array $params
    * @param string $token
    */

    public function createMailUser(array $user, string $token){
        $this->token = $token;
        $params = [
            "username" => $user['username'],
            "password" => $user['password'],
            "perm_level" => 'MailUser',
            "api_access" => 1, // Allow users webmail access
            "enabled" => 1,
            "recovery_email" => $user['email'],
            "language" => "en",
            "domain" => $user['domain'],
            "storagequota_total" => (int)$user['quota'],
        ];
        $request = $this->request( 'post', '/api/v1/accounts/',$params );
        return $request;
    }


    /*
    * Account DomainAdmin cascade  enable PATCH request
    *
    * @param string $username
    * @param string $token
    */

    public function enableUser(string $username, string $token){
        $this->token = $token;
        $request = $this->request( 'patch', '/api/v1/accounts/cascade/domainadmin/' . $username . '/enable/',[] );
        return $request;
    }


    /*
    * Account DomainAdmin cascade disable  PATCH request
    *
    * @param string $username
    * @param string $token
    */


    public function disableUser(string $username, string $token){
        $this->token = $token;
        $request = $this->request( 'patch', '/api/v1/accounts/cascade/domainadmin/' . $username . '/disable/',[] );
        return $request;
    }

    /*
    * Account DomainAdmin cascade delete DELETE request
    *
    * @param string $username
    * @param string $token
    */

    public function deleteUser(string $username, string $token, string $domain){
        $this->token = $token;
        $accounts = $this->getAccounts($domain,$token);
        foreach($accounts->accounts as $account){
            if($account->domain == $domain){
                $this->deleteMailUser($account->username,$token);
            }
        }
        $request = $this->request( 'delete', '/api/v1/accounts/cascade/domainadmin/' . $username . '/',[] );
        return $request;
    }

    /*
    * Account DomainAdmin cascade delete DELETE request
    *
    * @param string $username
    * @param string $token
    */

    public function deleteMailUser(string $username, string $token){
        $this->token = $token;
        $request = $this->request( 'delete', '/api/v1/accounts/' . $username . '/',[] );
        return $request;
    }


    public function getAccounts($search = '', $token){
        $this->token = $token;
        $accounts = [];
        $response = new \stdClass();
        $url =  "/api/v1/accounts/?search={$search}&perm_level=MailUser";
        $request = $this->request( 'get', $url );
        return $request;
    }

    public function getDomains( $token){
        $this->token = $token;
        $request = $this->request( 'get', '/api/v1/domains/' );
        return $request;

    }

    public function createDomain( $params,$token){
        $this->token = $token;
        $params = [
            'domain' => $params['domain']
        ];
        $request = $this->request( 'post', '/api/v1/domains/',$params );
        return $request;
    }

    public function deleteDomain( $domain,$token){
        $this->token = $token;
        $params = [
            'domain' => $domain
        ];
        $request = $this->request( 'delete', '/api/v1/domains/',$params );
        return $request;
    }


    public function updateMailUser(string $username, $params, string $token){
        $this->token = $token;
        $params['password'] = htmlspecialchars_decode( $params['password'] );
        $request = $this->request( 'patch', '/api/v1/accounts/' . $username . '/',$params );
        return $request;
    }



    public function getMailUser(string $username, $params, string $token){
         $this->token = $token;
         $request = $this->request( 'get', '/api/v1/accounts/' . $username );
         return $request;
    }

    public function getEmailAliases($token){
        $this->token = $token;
        $offset = 0;
        $request = $this->request( 'get', '/api/v1/aliases/?start=' . $offset );
        $aliases = $request->aliases;
        while( count( $request->aliases) == 50){
            $offset += 50;
            $request = $this->request( 'get', '/api/v1/aliases/?start=' . $offset );
            $aliases = array_merge($aliases,$request->aliases);
        }
        $response = new \stdClass();
        $response->aliases = $aliases;
        return $response;

    }

    public function getDomainAliases($token){
        $this->token = $token;
        $request = $this->request( 'get', '/api/v1/domainaliases/' );
        return $request;

    }

    public function createEmailAlias(string $alias, $account, string $token){
        $this->token = $token;
        $params = [
            'alias' => $alias,
            'recipients' => $account
        ];
        $request = $this->request( 'post', '/api/v1/aliases/',$params );
        return $request;
    }

    public function deleteEmailAlias(string $alias, string $token){
         $this->token = $token;
         $params = [
             'alias' => $alias
         ];
         $request = $this->request( 'delete', '/api/v1/aliases/',$params );
         return $request;
    }

    public function updateEmailAlias(string $alias, string $recipients, string $token){
        $this->token = $token;
        $params = [
            'alias' => $alias,
            'recipients' => $recipients
        ];
        $request = $this->request( 'put', '/api/v1/aliases/',$params );
        return $request;
    }


     public function createDomainAlias(string $alias, string $domain, string $token){
        $this->token = $token;
        $params = [
            'domain_alias' => $alias,
            'rcpt_domain' => $domain
        ];
        $request = $this->request( 'post', '/api/v1/domainaliases/',$params );
        return $request;
     }

    public function deleteDomainAlias(string $alias, string $token){
         $this->token = $token;
         $params = [
             'domain_alias' => $alias
         ];
         $request = $this->request( 'delete', '/api/v1/domainaliases/',$params );
         return $request;
     }

     public function getDkimStatus(string $domain, string $token){
          $this->token = $token;
          $request = $this->request( 'get', '/api/v1/domains/dkim/' . $domain . '/');
          return $request;
     }

    public function enableDkim(string $domain, string $token){
           $this->token = $token;
          $request = $this->request( 'post', '/api/v1/domains/dkim/' . $domain . '/');
          return $request;
    }

    public function disableDkim(string $domain, string $token){
           $this->token = $token;
           $request = $this->request( 'delete', '/api/v1/domains/dkim/' . $domain . '/');
           return $request;
    }

    /*
    * Fetch all whitelist & blacklist rules for the specified domain
    *
    * @param string $domain
    * @param string $token
    */

    public function getBlockList(string $domain, string $token){
        $this->token = $token;
        $request = $this->request( 'get', '/api/v1/antispam/wlbl/domain/' . $domain . '/');
        return $request;
    }

    /*
    * Allow / block sender domains at the domain (per-domain) scope
    *
    * @param string $domain
    * @param string $token
    * @param string $action
    * @param array $domains
    */

    public function addFilter(string $domain, string $token, string $action, string $domains){
        $this->token = $token;
        $params = [
            'action' => $action,
            'sender_domains' => $this->parseDomains($domains)
        ];
        $request = $this->request( 'post', '/api/v1/antispam/wlbl/domain/' . $domain . '/',$params);
       
        return $request;
    }

    /*
    * Update whitelist / blacklist rules for the specified domain
    *
    * @param string $domain
    * @param string $token
    * @param string $action
    * @param array $domains
    */

    public function updateFilter(string $domain, string $token, string $action, string $domains){
        $this->token = $token;
        $params = [
            'action' => $action,
            'sender_domains' =>  $this->parseDomains($domains)
        ];

        $request = $this->request( 'put', '/api/v1/antispam/wlbl/domain/' . $domain . '/',$params);
        return $request;
    }

    /*
     * Allow / block sender domains at the domain (per-domain) scope
     *
     * @param string $domain
     * @param string $token
     * @param string $action
     */

     public function deleteFilter(string $domain, string $token, string $action){
         $this->token = $token;
         $params = [
             'action' => $action
         ];
         $request = $this->request( 'delete', '/api/v1/antispam/wlbl/domain/' . $domain . '/',$params);
         return $request;
    }

    /*
     * Fetch spam threshold for the specified domain
     *
     * @param string $domain
     * @param string $token
     */

     public function getThresholds(string $domain, string $token){
         $this->token = $token;
         $request = $this->request( 'get', '/api/v1/antispam/thresholds/domain/' . $domain . '/');
         return $request;
     }

    /*
      * Fetch global spam threshold 
      *
      * @param string $token
      */
 
      public function getGlobalThresholds(string $token){
          $this->token = $token;
          $request = $this->request( 'get', '/api/v1/antispam/thresholds/global/');
          return $request;
      }

    /*
    * Create an antispam threshold
    *
    * @param string $domain
    * @param string $token
    * @param string $reject
    * @param string $header
    * @param string $greyList
    */

    public function createThreshold(string $domain, string $token, string $reject, string $header, string $greyList){
         $this->token = $token;
         $params = [
             'reject' => (int)$reject,
             'add_header' => (int)$header,
             'greylist' => (int)$greyList
         ];
         $request = $this->request( 'post', '/api/v1/antispam/thresholds/domain/' . $domain . '/',$params);
         return $request;
    }

  
    /*
     * Update an antispam threshold
     *
     * @param string $domain
     * @param string $token
     * @param string $reject
     * @param string $header
     * @param string $greyList
     */

     public function updateThreshold(string $domain, string $token, string $reject, string $header, string $greyList){
          $this->token = $token;

          $params = [
              'reject' => (int)$reject,
              'add_header' => (int)$header,
              'greylist' => (int)$greyList
          ];
          $request = $this->request( 'put', '/api/v1/antispam/thresholds/domain/' . $domain . '/',$params);
          return $request;
     }

    /*
    * Delete an antispam threshold
    *
    * @param string $domain
    * @param string $token
    */

    public function deleteThresholds(string $domain, string $token){
         $this->token = $token;
         $domains = explode(',',$domains);

         $params = [
         ];
         $request = $this->request( 'delete', '/api/v1/antispam/thresholds/domain/' . $domain . '/',$params);
         return $request;
    }


    /*
    * Retrieve information on authenticated account’s two-factor authentication (2FA).
    *
    * @param string $username
    */

    public function get2faStatus(string $username, string $token){
        $this->token = $token;
        $request = $this->request( 'get', '/api/v1/2fa/' . $username . "/");
        return $request;
    }


    /*
    * Enable two-factor authentication (2FA) for the authenticated account
    *
    * @param string $username
    */

    public function enable2fa(string $username, string $token){
         $this->token = $token;
         $request = $this->request( 'post', '/api/v1/2fa/' . $username . '/');
         return $request;
    }

    /*
    * Disable two-factor authentication (2FA) for the authenticated account
    *
    * @param string $username
    */

    public function disable2fa(string $username, string $token){
         $this->token = $token;
         $request = $this->request( 'delete', '/api/v1/2fa/' . $username . '/');
         return $request;
    }

    /*
    * Verify & activate two-factor authentication (2FA) for your account (authenticated account) with the derived OTP.
    *
    * @param string $username
    * @param string $otp
    */

    public function verify2fa(string $username, string $otp,string $token){
         $this->token = $token;
         $params = [
             'username' => $username,
             'otp' => $otp
         ];
         $request = $this->request( 'post', '/api/v1/2fa/verify/',$params);
         return $request;
    }

    /*
    * Create device password (app-specific password) for 2FA-enabled MailUsers (email accounts) for logging in to IMAP/POP/SMTP clients.
    *
    * @param string $friendlyName
    */

    public function createDevicePassword(string $friendlyName,string $token){
         $this->token = $token;
         $params = [
             'friendly_name' => $friendlyName,
         ];
         $request = $this->request( 'post', '/api/v1/2fa/device_password/',$params);
         return $request;
    }

    /*
    * Fetch all device passwords for authentication user’s (MailUser) account
    *
    * @param string $username
    */

    public function getDevicePasswords(string $username, string $token){
         $this->token = $token;
         $request = $this->request( 'get', '/api/v1/2fa/device_password/');
         return $request;
    }

    /*
    * Delete device password for authenticated user’s (MailUser) account
    *
    * @param string $friendlyName
    */

    public function deleteDevicePassword(string $friendlyName,string $token){
         $this->token = $token;
         $params = [
             'friendly_name' => $friendlyName,
         ];
         $request = $this->request( 'delete', '/api/v1/2fa/device_password/',$params);
         return $request;
    }

    /* Parse domain names and remove incompatible format
    *
    * @param string $domainString
    */
    public function parseDomains(string $domainsString){
        $domains = explode(',',$domainsString);
        foreach($domains as $k => $v){
             $domains[$k] = strtolower($v);
        } 
        return $domains;
    }



}
