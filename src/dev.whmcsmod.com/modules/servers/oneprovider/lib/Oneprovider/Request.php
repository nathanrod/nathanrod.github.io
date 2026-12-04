<?php

namespace Oneprovider;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

class Request
{
    const API_URL = 'https://api.oneprovider.com';
    const PRETTY_JSON = 1;
    private $apiKey;
    private $clientKey;

    public function __construct($apiKey, $clientKey)
    {
        $this->apiKey = $apiKey;
        $this->clientKey = $clientKey;
    }

    public function callApi($httpMethod, $endPoint, $get = [], $post = [])
    {
        if (!empty($get)) {
            $endpoint .= '?' . http_build_query($get);
        }
        $call = curl_init();
        curl_setopt($call, CURLOPT_URL, self::API_URL . $endPoint);
        curl_setopt($call, CURLOPT_HTTPHEADER, array('Api-Key: ' . $this->apiKey, 'Client-Key: ' . $this->clientKey, 'X-Pretty-JSON: ' . self::PRETTY_JSON));
        curl_setopt($call, CURLOPT_RETURNTRANSFER, true);
        //curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.2; WOW64; rv:17.0) Gecko/20100101 Firefox/17.0');


        switch ($httpMethod) {
            case 'POST':
                curl_setopt($call, CURLOPT_POST, true);
                curl_setopt($call, CURLOPT_POSTFIELDS, http_build_query($post));
                break;
            case 'DELETE':
                curl_setopt($call, CURLOPT_CUSTOMREQUEST, $httpMethod);
                break;

        }
        $result = curl_exec($call);
        curl_close($call);
        logModuleCall('oneprovider', 'request', self::API_URL . $endPoint, $result);
        //var_dump( self::API_URL . $endPoint,'Api-Key: ' . $this->apiKey, 'Client-Key: ' . $this->clientKey, 'X-Pretty-JSON: ' . self::PRETTY_JSON,$result);die();
        return json_decode($result);
    }
}
