<?php


namespace Oneprovider;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

class Canada extends Request
{
    public function getServerList()
    {
        $request = $this->callApi('GET', '/server/list/');
        return $request;
    }

    public function getServerInfo($serverId)
    {
        $request = $this->callApi('GET', '/server/info/' . $serverId);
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


    public function getServerDetails($serverId)
    {
        $request = $this->getAssigns($serverId);
        if ($request->result == 'success') {
            $templates = $this->getTemplates($serverId);
            $request->response->operating_systems = new \stdClass();
            $request->response->operating_systems->Server = [];
            foreach($templates->response as $k => $v){
                $data = new \stdClass();
                $data->versions = [];
                $data->versions = [];
                $item = new \stdClass();
                $item->id = $v->id;
                $item->version =  $v->distro .  ' ' . $v->version;
                $data->versions[] = $item;
                $request->response->operating_systems->Server[] = $data;
            }
            $rescueImages = $this->getNetBoots($serverId);
            $request->response->rescue_images_2 = $rescueImages->response; 
            return $request->response;
        } else {
            return false;
        }
    }

    public function setRescueMode($serverId, $imageId)
    {
        $request = $this->sendAction(['action' => 'boot_rescue','server_id' => $serverId,'image' => $imageId]);
        return $request;
    }
    
    public function reboot($serverId)
    {
        $request = $this->sendAction(['action' => 'rebootServer','server_id' => $serverId,'reason' => 'WHMCS client area reboot action']);
        return $request;
    }
    
    public function setNormalBoot($serverId)
    {
        $request = $this->sendAction(['action' => 'boot_normal','server_id' => $serverId]);
        return $request;
    }
    
    public function setReverseDns($serverId, $ipv4, $host)
    {
        $request = $this->sendAction(['action' => 'modifyIpReverse','server_id' => $serverId,'ip' => $ipv4, 'reverse' => $host]);
        return $request;
    }
    
    public function reinstall($serverId, $osId, $hostname, $username, $password)
    {
        $request = $this->sendAction(['action' => 'installServer','server_id' => $serverId,'templateName' => $osId, 'customHostname' => $hostname, 'username' => $username, 'newPassword' => $password]);
        return $request;
    }
    
    public function createIpmiSession($serverId, $ipv4)
    {
        $request = $this->sendAction(['action' => 'createIpmiSession','server_id' => $serverId,'ip' => $ipv4]);
        return $request;
    }
    
    public function getIpmiDetails($serverId)
    {
        $request = $this->sendAction(['action' => 'ipmi_auth','server_id' => $serverId]);
        return $request;
    }
    
    public function deleteIpmiSession($serverId)
    {
        $request = $this->sendAction(['action' => 'ipmi_delete','server_id' => $serverId]);
        return $request;
    }

    public function getTemplates($serverId)
    {
        $request = $this->sendAction(['action' => 'getActiveTemplates','server_id' => $serverId]);
        return $request;
    }

    public function getChart($serverId)
    {
        $request = $this->sendAction(['action' => 'getChart','server_id' => $serverId]);
        return $request;
    }

    public function getNetBoots($serverId)
    {
         $request = $this->sendAction(['action' => 'getNetboots','server_id' => $serverId]);
         return $request;
    }


}
