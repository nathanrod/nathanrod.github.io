<?php

namespace MagicLinks\Api\Libs;

use MagicLinks\Api\Helpers;

/**
 * Class CPanel
 *
 * This class handles interactions with the cPanel API.
 *
 * @package Luckymedia\Api\Libs
 */
class CPanel
{
    private $url;
    private $serverIp;
    private $serverUsername;
    private $serverPassword;
    private $serverHostname;
    private $secure;
    private $accessHash;
    private $port;
    private $httpPrefix;

    /**
     * CPanel constructor.
     *
     * @param string $ip The server IP address.
     * @param string $hostname The server hostname.
     * @param string $username The server username.
     * @param string $password The server password.
     * @param string $accessHash The server access hash.
     * @param bool $secure Whether to use a secure connection.
     */
    public function __construct(string $ip, string $hostname, string $username, string $password, string $accessHash, bool $secure)
    {
        $this->serverUsername = $username;
        $this->serverPassword = $password;
        $this->serverHostname = $hostname;
        $this->secure = $secure;
        $this->accessHash = $accessHash;
        $this->port = $this->secure ? "2087" : "2086";
        $this->httpPrefix = $this->secure ? "https" : "http";
    }

    /**
    * Returns the account domains/subdomains/addons.
    *
    * @return mixed The response from the API request.
    */
    public function getDomainsInfo(){
        $vars = [
             "api.version" => "1",
             "service" => "cpaneld"
         ];

        return $this->apiRequest("json-api/get_domain_info", $vars);
    }

    /**
     * Filters the domain list to include only those belonging to the specified user.
     *
     * @param array $domains The CPanel domain list.
     * @param string $username The CPanel username.
     * @return array The filtered domain list.
     */
    public function filterDomainsInfo(array $domains, string $username): array {
        return array_filter($domains, fn($domain) => $domain->user === $username);
    }


    /**
    * Returns the SSO links.
    *
    * @param string $username The username for which to get SSO links.
    * @return mixed The response from the API request.
    */
    public function getSSOLinks(string $username)
    {
        $vars = [
            "api.version" => "1",
            "user" => $username,
            "service" => "cpaneld"
        ];
        return $this->apiRequest("json-api/create_user_session", $vars);
    }

    /**
    * Retrieves the account summary for a given username.
    *
    * @param string $username The username to retrieve the account summary for.
    * @return mixed The response from the API request.
    */
    public function getAccountSummary(string $username)
    {
        $vars = [
            "api.version" => "1",
            "user" => $username,
        ];
        return $this->apiRequest("/json-api/accountsummary", $vars);
    }

    /**
    * Retrieves the domain user data for a given domain.
    *
    * @param string $domain The domain to retrieve the user data for.
    * @return mixed The response from the API request.
    */
    public function getDomainUserData(string $domain)
    {
        $vars = [
            "api.version" => "1",
            "domain" => strtolower($domain),
        ];
        return $this->apiRequest("json-api/domainuserdata", $vars);
    }


    /**
     * Makes a request to the cPanel API.
     *
     * @param string $apiCommand The API command to execute.
     * @param array $postVars The POST variables to send with the request.
     * @param array $stringToMask The strings to mask in the request (optional).
     * @return mixed The response from the cPanel API.
     * @throws \Exception if authentication details are missing.
     */
    private function apiRequest(string $apiCommand, array $postVars, array $stringToMask = [])
    {
        $whmIP = $this->serverIp;
        $whmHostname = $this->serverHostname;
        $whmUsername = $this->serverUsername;
        $whmPassword = $this->serverPassword;
        $whmHttpPrefix = $this->httpPrefix;
        $whmPort = $this->port;
        $whmAccessHash = preg_replace("'(\r|\n)'", "", $this->accessHash);
        $whmSSL = $this->secure ? true : false;
        $curlTimeout = 400;
        if ($whmAccessHash) {
            $authStr = "WHM " . $whmUsername . ":" . $whmAccessHash;
        } else {
            if ($whmPassword) {
                $authStr = "Basic " . \base64_encode($whmUsername . ":" . $whmPassword);
            } else {
                throw new \Exception("You must provide either an API Token (Recommended) or Password for WHM for the selected server");
            }
        }

        if (substr($apiCommand, 0, 1) == "/") {
            $apiCommand = \substr($apiCommand, 1);
        }

        $url = $whmHttpPrefix . "://" . ($whmIP ? $whmIP : $whmHostname) . ":" . $whmPort . "/" . $apiCommand;

        if (is_array($postVars)) {
            $requestString = \build_query_string($postVars);
        } else {
            if (is_string($postVars)) {
                $requestString = $postVars;
            } else {
                $requestString = "";
            }
        }
        $curlOptions = array("CURLOPT_HTTPHEADER" => array("Authorization: " . $authStr), "CURLOPT_TIMEOUT" => $curlTimeout);
        $ch = self::curlRequest($url, $requestString, $curlOptions, true);
        $data = \curl_exec($ch);
        logModuleCall("magiclinks","API",$requestString,$data);
        return json_decode($data);


    }

    /**
    * Sends a cURL request.
    *
    * @param string $url The URL to send the request to.
    * @param mixed $postData The data to post. Can be an array or a string.
    * @param array $options An array of cURL options.
    * @param bool $returnUnexecutedHandle Whether to return the cURL handle without executing it.
    * @param bool $throwOnCurlError Whether to throw an exception on cURL error.
    * @return mixed The response from the cURL request, or the cURL handle if $returnUnexecutedHandle is true.
    */
    private function curlRequest($url, $postData, $options = array(), $returnUnexecutedHandle = false, $throwOnCurlError = false)
    {
        $isSSL = strpos($url, "https") === 0 ? true : false;
        $sanitizedOptions = array();
        foreach ($options as $curlOptName => $value) {
            if ($curlOptName == "HEADER") {
              $sanitizedOptions["CURLOPT_HTTPHEADER"] = $value;
            } else {
                if ($curlOptName == "CURLOPT_URL") {
                    continue;
                }
                if (strpos($curlOptName, "CURLOPT_") === 0 && defined($curlOptName)) {
                    if (strpos($curlOptName, "CURLOPT_SSL") === 0) {
                        if ($isSSL) {
                            $sanitizedOptions[$curlOptName] = $value;
                        }
                    } else {
                        $sanitizedOptions[$curlOptName] = $value;
                    }
                }
            }
        }
        $options = $sanitizedOptions;
        unset($sanitizedOptions);
        $defaultOptions = array("CURLOPT_HEADER" => 0, "CURLOPT_TIMEOUT" => 100, "CURLOPT_RETURNTRANSFER" => 1);
        $options = array_merge($defaultOptions, $options);
        if ($isSSL) {
            if (!array_key_exists("CURLOPT_SSL_VERIFYHOST", $options)) {
                $options["CURLOPT_SSL_VERIFYHOST"] = 0;
            }
            if (!array_key_exists("CURLOPT_SSL_VERIFYPEER", $options)) {
                $options["CURLOPT_SSL_VERIFYPEER"] = 0;
            }
        }
        if ($postData || !empty($options["CURLOPT_POST"])) {
            if (!is_string($postData)) {
                $postData = http_build_query($postData);
            }
            $options["CURLOPT_POSTFIELDS"] = (string) $postData;
            $options["CURLOPT_POST"] = 1;
        }
        $options["CURLOPT_CONNECTTIMEOUT"] = 5;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        foreach ($options as $curlOptName => $value) {
            curl_setopt($ch, constant($curlOptName), $value);
        }
        if ($returnUnexecutedHandle) {
            return $ch;
        }
        $retval = curl_exec($ch);
        curl_close($ch);
        return $retval;
    }
}
