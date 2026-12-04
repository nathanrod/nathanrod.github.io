<?php

namespace Cloudberry;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

class Licenses extends \Requests
{
    private $url = 'https://api.mspbackups.com/api/Licenses';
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

    public function getLicenses($filter = 0)
    {
        // 0 all , 1 available, 2 in use
        $url = $this->url;
        if ($filter == 1) {
            $url .= '?isAvailable=true';
        } elseif ($filter == 0) {
            $url .= '?isAvailable=false';
        }
        $request = $this::get($url, $this->headers);
        return json_decode($request->body);
    }

    public function grantLicense($userId, $licenseId)
    {
        $url = $this->url.'/Grant';
        $data = ['LicenseID' => $licenseId, 'UserID' => $userId];
        $request = $this::post($url, $this->headers, $data);
        logModuleCall('cloudberry', __FUNCTION__, $data, $request->body);

        return json_decode($request->body);
    }

    public function getLicenseByUserId($userId)
    {
        $licenses = $this->getLicenses();
        $licenseArray = [];
        foreach ($licenses as $license) {
            if ($userId && ($license->UserID == $userId)) {
                $licenseArray[] = $license;
            }
        }

        return $licenseArray;
    }

    public function releaseLicense($userId, $licenseId)
    {
        $url = $this->url.'/Release';
        $data = ['LicenseID' => $licenseId, 'UserID' => $userId];
        $request = $this::post($url, $this->headers, $data);
        logModuleCall('cloudberry', __FUNCTION__, $data, serialize($request));

        return json_decode($request->body);
    }

    public function revokeLicense($userId, $licenseId)
    {
        $url = $this->url.'/Revoke';
        $data = ['LicenseID' => $licenseId, 'UserID' => $userId];
        $request = $this::post($url, $this->headers, $data);
        logModuleCall('cloudberry', __FUNCTION__, $data, serialize($request));

        return json_decode($request->body);
    }

}
