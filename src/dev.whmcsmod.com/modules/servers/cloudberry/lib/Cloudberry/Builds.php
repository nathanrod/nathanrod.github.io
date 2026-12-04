<?php

namespace Cloudberry;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

class Builds extends \Requests
{
    private $url = 'https://api.mspbackups.com/api/Builds';
    private $token;
    private $headers;

    public function __construct($token,$secured=true)
    {
        $this->token = $token;
        $this->headers['Authorization'] = 'Bearer '.$this->token;
        if( !$secured ){
            $this->url = str_replace('https','http',$this->url);
        }

    }

    public function getBuilds()
    {
        $request = $this::get($this->url, $this->headers);

        return json_decode($request->body);
    }

    public function getGenericBuilds($userId)
    {
        $request = $this::get($this->url . "/{userId}", $this->headers);

        return json_decode($request->body);
    }
}
