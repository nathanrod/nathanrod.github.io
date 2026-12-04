<?php


namespace Oneprovider;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

class Europe2 extends Request
{
    public function getServerList()
    {
        $request = $this->callApi('GET', '/server/list/');
        return $request;
    }

    public function getServerInfo($serverId)
    {
        $request = $this->callApi('GET', '/server/info/' . $serverId);
        if(!$request->response->os){
            $request->response->os = 'INSTALLING';
        }
        return $request;
    }

    public function getServerActions($serverId)
    {
        $request = $this->callApi('GET', '/server/manage/' . $serverId);
        return $request;
    }

    private function sendAction($params)
    {
        $request = $this->callApi('POST', '/server/action/', [], $params);
        return $request;
    }

    public function setServerHostname($serverId, $hostname)
    {
        $request = $this->callApi('POST', '/server/hostname/', ['server_id' => $serverId,'hostname' => $hostname]);
        return $request;
    }

    public function getAssigns($serverId)
    {
        $request = $this->sendAction(['action' => 'get_assigns','server_id' => $serverId]);
        return $request;
    }

    public function getFailovers($serverId)
    {
        $request = $this->sendAction(['action' => 'get_failovers','server_id' => $serverId]);
        return $request;
    }

    public function getIps($serverId){
        $request = $this->sendAction(['action' => 'getServerIpList','server_id' => $serverId]);
        foreach($request->response as $k => $v){
            $request->response[$k]->address = $v->ip_address;
            $request->response[$k]->reverse = $v->rdns_entry;
            $request->response[$k]->id = $v->ip_address;
        }
        return $request;
    }

    public function getServerDetails($serverId)
    {
        $ips = $this->getIps($serverId);
        $request = $this->getAssigns($serverId);
        $templates = $this->getTemplates($serverId);
        $images = [];
        foreach( $templates->response as $k => $image){
            $i = new \stdClass();
            $i->versions = [];
            $i->version = $k;
            if( is_array($image->id)){
                $i->id = reset($image->id);
            }else{
                $i->id = $image->id;

            }
            $i->versions[] = $i;
            $images[] = $i;
        }

        $request->response->operating_systems = new \stdClass();
        $request->response->operating_systems->Server = $images;
        $request->response->operating_systems->Virtualization = [];
        $request->response->operating_systems->Desktop = [];
        $request->response->operating_systems->Panel = [];
        $request->response->server_info = new \stdClass();
        $request->response->server_info->boot_mode = "NOT AVAILABLE";
        $request->response->server_info->power = "NOT AVAILABLE";
        $request->response->ips = $ips->response;
        if ($request->result == 'success') {
            return $request->response;
        } else {
            return false;
        }

    }

    public function setRescueMode($serverId, $imageId)
    {
        $request = $this->sendAction(['action' => 'bootRescue','server_id' => $serverId]);
        return $request;
    }
    
    public function reboot($serverId)
    {
        $request = $this->sendAction(['action' => 'reboot','server_id' => $serverId]);
        return $request;
    }
    
    public function setNormalBoot($serverId)
    {
        $request = $this->sendAction(['action' => 'bootNormal','server_id' => $serverId]);
        return $request;
    }
    
    public function setReverseDns($serverId, $ipv4, $host)
    {
        $request = $this->sendAction(['action' => 'saveRdns','server_id' => $serverId,'ip' => $ipv4, 'rdns' => $host,'routing_type' => 'hostroute']);
        return $request;
    }
    
    public function reinstall($serverId, $osId, $username = "",$hostname= "",$password="")
    {
        $request = $this->sendAction(['action' => 'reinstall','server_id' => $serverId,'software' => $osId]);
        return $request;
    }
    
    public function createIpmiSession($serverId, $ipv4)
    {
        $request = $this->sendAction(['action' => 'createIpmiSession','server_id' => $serverId,'ip' => $ipv4, 'hours' => 1]);
        return $request;
    }
    
    public function getIpmiDetails($serverId)
    {
        $request = $this->sendAction(['action' => 'getIpmiInfo','server_id' => $serverId]);
        return $request;
    }
    
    public function deleteIpmiSession($serverId)
    {
        $request = $this->sendAction(['action' => 'deleteIpmiSession','server_id' => $serverId]);
        return $request;
    }

    public function getTemplates($serverId)
    {
        $request = $this->sendAction(['action' => 'getSoftwareList','server_id' => $serverId]);
        return $request;
    }

    public function getChart($serverId)
    {
        $request = $this->sendAction(['action' => 'getTraffic','server_id' => $serverId]);
        return $request;
    }


}
