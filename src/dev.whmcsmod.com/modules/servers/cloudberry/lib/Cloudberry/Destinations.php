<?php

namespace Cloudberry;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

class Destinations extends \Requests
{
    private $url = 'https://api.mspbackups.com/api/Destinations';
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

    public function getDestinations()
    {
        $request = $this::get($this->url, $this->headers);

        return json_decode($request->body);
    }

    public function getDestinationsByUserEmail($email)
    {
        $request = $this::get($this->url."?userEmail=$email", $this->headers);

        return json_decode($request->body);
    }

    public function addDestination($uid, $aid, $destination, $pid)
    {
        $params = array('UserID' => $uid, 'AccountID' => $aid, 'Destination' => $destination, 'PackageID' => (int) $pid);
        $request = $this::post($this->url, $this->headers, $params);
        logModuleCall('cloudberry', __FUNCTION__, $params,  $request->body,  $request);

        return json_decode($request->body);
    }

    public function deleteDestinationFromUserById($userId, $destinationId)
    {
        $request = $this::delete($this->url . '/' . $destinationId . '?userId=' . $userId, $this->headers, []);
        logModuleCall('cloudberry', __FUNCTION__, $params,  $request->body,  $request);

        return json_decode($request->body);
    }

    public function updateDestination( $destination ){
        $request = $this::put($this->url, $this->headers, $destination);
        return json_decode($request->body);
    }

}
