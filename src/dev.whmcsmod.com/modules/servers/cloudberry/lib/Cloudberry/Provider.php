<?php

namespace Cloudberry;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

class Provider
{
    private $url = 'https://api.mspbackups.com/api/Provider/Login';
    private $username;
    private $password;

    public function __construct($username, $password,$secured=true)
    {
        $this->username = $username;
        $this->password = $password;
        if( !$secured ){
            $this->url = str_replace('https','http',$this->url);
        }

    }

    public function getToken()
    {
        $request = \Requests::post($this->url, array(), array('UserName' => $this->username, 'Password' => $this->password));
        return json_decode($request->body);
    }
}
