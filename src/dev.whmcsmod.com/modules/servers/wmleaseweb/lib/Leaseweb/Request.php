<?php
namespace Leaseweb;

if( !function_exists('Leaseweb\whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"


class Request
{
    protected $apiUrl = 'https://api.leaseweb.com/';
    protected $apiKey;
    protected function apiCall($command, $params = array(), $format = 'application/json', $method = 'get')
    {
        $url = $this->apiUrl.'/'.$command;
        $this->ch = curl_init($url);
        curl_setopt($this->ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($this->ch, CURLOPT_TIMEOUT, 120);
        curl_setopt($this->ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($this->ch, CURLOPT_ENCODING, '');
        curl_setopt($this->ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        $headers = array();
        switch ($method) {
            case 'post':
                curl_setopt($this->ch, CURLOPT_POST, 1);
                $headers[] = "content-type: application/json";
                curl_setopt($this->ch, CURLOPT_CUSTOMREQUEST, 'POST');
                curl_setopt($this->ch, CURLOPT_POSTFIELDS, json_encode($params));
                break;
            case 'put':
                curl_setopt($this->ch, CURLOPT_CUSTOMREQUEST, 'PUT');
                curl_setopt($this->ch, CURLOPT_POSTFIELDS, http_build_query($params));
                break;
        }
        $headers[] = 'Accept: '.$format;
        $headers[] = 'X-Lsw-Auth: '.$this->apiKey;
        curl_setopt($this->ch, CURLOPT_HTTPHEADER, $headers);
        $request = curl_exec($this->ch);
                if ($format == 'application/json') {
                    return json_decode($request);
                } else {
                    return $request;
                }
    }

    public function setAuth($apiKey)
    {
        $this->apiKey = $apiKey;
    }
}
