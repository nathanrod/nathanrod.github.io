<?php

namespace Cloudberry;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

class Packages extends \Requests
{
    private $url = 'https://api.mspbackups.com/api/Packages';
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

    public function getPackages()
    {
        $request = $this::get($this->url, $this->headers);

        return json_decode($request->body);
    }

    public function getPackagesById($pid)
    {
        $request = $this::get($this->url."/$pid", $this->headers);

        return json_decode($request->body);
    }

    public function getPackagesByUserId($oid)
    {
        $request = $this::get($this->url."?userID=$uid", $this->headers);

        return json_decode($request->body);
    }

    public function updatePackage($package)
    {
        $request = $this::put($this->url, $this->headers, $package);

        return json_decode($request->body);
    }

    public function createPackage($package)
    {
        $request = $this::post($this->url, $this->headers, $package);

        return json_decode($request->body);
    }

    public function deletePackage($pid)
    {
        $request = $this::delete($this->url."/$uid", $this->headers, $pid);

        return json_decode($request->body);
    }
}
