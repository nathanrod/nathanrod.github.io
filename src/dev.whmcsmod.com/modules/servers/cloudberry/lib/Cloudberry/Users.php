<?php

namespace Cloudberry;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

class Users extends \Requests
{
    private $url = 'https://api.mspbackups.com/api/Users/';
    private $token;
    private $headers;

    public function __construct($token,$secured=true)
    {
        $this->token = $token;
        $this->headers['Authorization'] = 'Bearer '.$this->token;
        $this->headers['Content-Type'] = 'application/json';
        if( !$secured ){
            $this->url = str_replace('https','http',$this->url);
        }

    }

    public function getUsers()
    {
        $request = $this::get($this->url, $this->headers);

        return json_decode($request->body);
    }

    public function getUserById($uid)
    {
        $request = $this::get($this->url."/$uid", $this->headers);

        return json_decode($request->body);
    }

    public function updateUser($user)
    {
        $request = $this::put($this->url, $this->headers, json_encode($user));
        return json_decode($request->body);
    }

    public function createUser($user)
    {
        $request = $this::post($this->url, $this->headers, json_encode($user));

        return json_decode($request->body);
    }

    public function deleteUser($uid, $deleteStorage=true)
    {
        if( !$deleteStorage ){
            $request = $this::delete($this->url."/$uid/Account", $this->headers);
        }else{
            $request = $this::delete($this->url."/$uid", $this->headers);
        }

        return json_decode($request->body);
    }

    public function getUserByEmail($email)
    {
        $users = $this->getUsers();
        foreach ($users as $user) {
            if ($user->Email == $email) {
                return $user;
            }
        }

        return false;
    }
}
