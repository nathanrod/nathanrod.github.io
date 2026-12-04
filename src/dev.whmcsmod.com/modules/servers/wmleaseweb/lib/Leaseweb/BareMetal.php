<?php
namespace Leaseweb;

if( !function_exists('Leaseweb\whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"


class BareMetal extends Request
{
    public function __construct()
    {
    }

    public function getServerList($offset=0,$limit=20)
    {
        $command = "bareMetals/v2/servers?offset={$offset}&limit={$limit}";

        return $this->apiCall($command);
    }

                // TODO update server

        public function getServer($sid, $details = 0, $billing = 0)
        {
            $command = "bareMetals/v2/servers/{$sid}";

            return $this->apiCall($command);
        }

    public function getSwitchPort($sid)
    {
        $command = "bareMetals/v2/servers/{$sid}/networkInterfaces";

        return $this->apiCall($command);
    }

    public function setSwitchPort($sid, $status)
    {
        $command = "bareMetals/v2/servers/{$sid}/networkInterfaces/public/";
        $command .= $status ? 'open' : 'close';

        return $this->apiCall($command, array(), 'application/json', 'post');
    }

    public function getPowerStatus($sid)
    {
        $command = "bareMetals/v2/servers/{$sid}/powerInfo";

        return $this->apiCall($command);
    }

    public function getIps($sid)
    {
        $command = "bareMetals/v2/servers/{$sid}/ips";

        return $this->apiCall($command);
    }

    public function getIp($sid, $ip)
    {
        $command = 'bareMetals/'.$sid.'/ips/'.$ip;

        return $this->apiCall($command);
    }

    public function setIp($sid, $ip, $rdns = false)
    {
        $command = "bareMetals/v2/servers/{$sid}/ips/{$ip}";
        $nulled = $nulled?true:false;
        $params = array('reverseLookup' => $rdns, 'nullRouted' => $nulled);
        return $this->apiCall($command, $params, 'application/json', 'put');
    }

    public function nullIp($sid, $ip)
    {
        $command = "bareMetals/v2/servers/{$sid}/ips/{$ip}/null";
        $params = [];
        return $this->apiCall($command, $params, 'application/json', 'post');
    }

    public function unnullIp($sid, $ip)
     {
         $command = "bareMetals/v2/servers/{$sid}/ips/{$ip}/unnull";
         $params = [];
         return $this->apiCall($command, $params, 'application/json', 'post');
     }

    public function getNetworkUsage($sid, $from = false, $to = false)
    {
        $command = 'bareMetals/'.$sid.'/networkUsage';
        if ($from) {
            $command .= '?dateFrom='.$from.'&dateTo='.$to;
        }

        return $this->apiCall($command);
    }

    public function getNetworkUsageBandwidth($sid, $from = false, $to = false)
    {
        $command = 'bareMetals/'.$sid.'/networkUsage/bandwidth';
        if ($from) {
            $command .= '?dateFrom='.$from.'&dateTo='.$to;
        }
        return $this->apiCall($command, $params, 'image/png');
    }

    public function getNetworkUsageDataTraffic($sid, $from = false, $to = false, $image = true)
    {
        $command = 'bareMetals/'.$sid.'/networkUsage/dataTraffic';
        if ($from) {
            $command .= '?dateFrom='.$from.'&dateTo='.$to;
        }
        if ($image) {
            return $this->apiCall($command, $params, 'image/png');
        } else {
            return $this->apiCall($command, $params);
        }
    }

    public function reboot($sid)
    {
        $command = "bareMetals/v2/servers/{$sid}/powerCycle";
        return $this->apiCall($command, array(), 'application/json', 'post');
    }

    public function install($sid, $settings)
    {
        $partitions = [];
        if( $settings['partition-mode'] == 'custom' ){
            foreach($settings['mount-point'] as $k => $v ){
                if( !$settings['partition-size'][$k] ){
                    continue;
                }
                $bootable = isset($settings['bootable'][$k])?true:false;
                $partition = new \stdClass();
                $partition->filesystem =  $settings['partition-type'][$k];
                $partition->size = $settings['partition-size'][$k];
                $partition->mountpoint = $settings['mount-point'][$k];
                $partition->bootable = $bootable;
                if( $partition->filesystem != 'swap' ){
                    $partition->primary = true;
                }
                $partitions[] = $partition;
            }
        }else{
            $partition = new \stdClass();
            $partition->bootable = true;
            $partition->filesystem = "ext4";
            $partition->mountpoint = "/boot";
            $partition->primary = true;
            $partition->size = 500;
            $partitions[] = $partition;

            $partition = new \stdClass();
            $partition->filesystem = "swap";
            $partition->size = 4096;
            $partitions[] = $partition;

            $partition = new \stdClass();
            $partition->filesystem = "ext4";
            $partition->mountpoint = "/tmp";
            $partition->primary = true;
            $partition->size = 4096;
            $partitions[] = $partition;

            $partition = new \stdClass();
            $partition->filesystem = "ext4";
            $partition->mountpoint = "/";
            $partition->primary = true;
            $partition->size = "*";
            $partitions[] = $partition;

        }
        if( $settings['raidlevel'] >= 0 ){
            $raid = [
                'type' => 'SW',
                'level' => (int) $settings['raidlevel']
            ];
        }
        $command = "bareMetals/v2/servers/{$sid}/install";
        $params = [
            'operatingSystemId' => $settings['reinstallOs'],
            'timezone' => $settings['timezone'],
            'partitions' => $partitions,

        ];
        if( $settings['hostname'] ){
            $params['hostname'] = $settings['hostname'];
        }
        if( $settings['ssh-keys'] ){
            $params['sshKeys'] = $settings['ssh-keys'];
        }
        if( $settings['install-script'] ){
            $params['postInstallScript'] = $settings['install-script'];
        }
        if( $settings['raidlevel'] >= 0 ){
            $raid = [
                'type' => 'SW',
                'level' => (int) $settings['raidlevel']
            ];
            $params['raid']  = $raid;
        }
        return $this->apiCall($command,$params, 'application/json', 'post');
    }

    public function setRescueMode($sid, $oid,$sshKeys='')
    {
        $command = "bareMetals/v2/servers/{$sid}/rescueMode";
        $params = ['rescueImageId' => $oid];
        if( $sshKeys ){
            $params['sshKeys'] = $sshKeys;
        }

        return $this->apiCall($command, $params, 'application/json', 'post');
    }

    public function getRootPassword($sid, $returnType = 'image/png')
    {
        $command = "bareMetals/v2/servers/{$sid}/credentials/OPERATING_SYSTEM/root";
        $params = array();

        return $this->apiCall($command, $params, $returnType);
    }

    public function getInstallStatus($sid, $os = "")
    {
        $command = 'bareMetals/'.$sid.'/installationStatus';
        return $this->apiCall($command);
    }

    public function getLeases($sid)
    {
        $command = 'bareMetals/'.$sid.'/leases';

        return $this->apiCall($command);
    }

    public function getLeasesByMac($sid, $mac)
    {
        $command = 'bareMetals/'.$sid.'/leases/'.$mac;

        return $this->apiCall($command);
    }

    public function decrypt($data, $privateKey, $passphrase = '')
    {
        $passphrase = htmlspecialchars_decode(trim($passphrase));
        $privateKey = openssl_get_privatekey(htmlspecialchars_decode(trim($privateKey)), htmlspecialchars_decode(trim($passphrase)));
        $data = base64_decode($data);
        if (openssl_private_decrypt($data, $decrypted, $privateKey)) {
            return $decrypted;
        } else {
            return false;
        }
    }

    public function getJobsByServerId($serverId){
        $command = "bareMetals/v2/servers/{$serverId}/jobs";
        return $this->apiCall($command);

    }

    public function getCredentials($serverId){
        $command = "bareMetals/v2/servers/{$serverId}/credentials";
        $params = array();
         return $this->apiCall($command, $params, $returnType);
    }


    public function getRescuePassword($sid){
        $command = "bareMetals/v2/servers/{$sid}/credentials/RESCUE_MODE/root";
        $params = array();
        return $this->apiCall($command, $params, $returnType);
    }

    public function getRemotePassword($sid){
        $command = "bareMetals/v2/servers/{$sid}/credentials/REMOTE_MANAGEMENT/admin";
        $params = array();
        return $this->apiCall($command, $params, $returnType);
    }


    public function getDataTraffic( $serverId, $dateFrom,$dateTo,$granularity='DAY' ){
        $command = "bareMetals/v2/servers/{$serverId}/metrics/datatraffic?from={$dateFrom}&to={$dateTo}&aggregation=SUM&granularity=DAY";
        return $this->apiCall($command);
    }

    public function getBandwidthMetrics( $serverId, $dateFrom,$dateTo,$granularity='DAY',$aggregation = "95TH" ){
        if($aggregation == "95TH" ){
            $command = "bareMetals/v2/servers/{$serverId}/metrics/bandwidth?from={$dateFrom}&to={$dateTo}&aggregation={$aggregation}";
        }else{
            $command = "bareMetals/v2/servers/{$serverId}/metrics/bandwidth?from={$dateFrom}&to={$dateTo}&aggregation={$aggregation}&granularity={$granularity}";
        }
        //var_dump($command);
         return $this->apiCall($command);
    }



}
