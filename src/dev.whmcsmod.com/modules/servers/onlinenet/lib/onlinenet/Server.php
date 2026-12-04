<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"

class Onlinenet_Server extends Onlinenet_transport{

    protected $apiKey;
    const URL = "https://api.online.net/api/v1";

    public function __construct( $apiKey ) {
        $this->apiKey = $apiKey;

    }

    public function getRaidController( $ref ){
        $ref = str_replace("/api/v1", "", $ref);
        $response = $this->sendCall( 'GET',$ref, null, array() );
        return json_decode( $response );

    }

    public function getHardDisk( $ref ){
        $ref = str_replace("/api/v1", "", $ref);
        $response = $this->sendCall( 'GET',$ref, null, array() );   
        $hardDisk =  json_decode( $response );
        return $hardDisk;
    }


    public function getOperatingSystems( $sid, $windows=false ){
        $response = $this->sendCall( 'GET', '/server/operatingSystems/' . $sid );
        $operatingSystems = json_decode( $response );
        foreach( $operatingSystems as $key => $operatingSystem ){
            if( !$windows && ( $operatingSystem->name == 'windows' )){
                unset($operatingSystems[$key]);
            }
        }
        return $operatingSystems;
    }


    public function createBmc( $sid, $ipv4 )
    {
        $post = array(
            'ip' => $ipv4
            
        );

        $sessionId = json_decode( $this->sendCall( 'POST', '/server/bmc/session/' . $sid, null, $post ) );        
        return  $sessionId;
    }

    public function getBmcInfo( $sid )
    {
        $response = $this->sendCall( 'GET', '/server/bmc/session/' . $sid, null, array() );
        return json_decode( $response );
    }


    public function getBackupInfo( $sid )
    {
        $response = $this->sendCall( 'GET', '/server/backup/' . $sid, array() );
        return json_decode( $response );
    }


    public function boot( $sid, $bt = 'normal', $image = null ) {
        $post = null;
        if ( $bt == 'rescue' ) {
            $post = array(
                'image' => $image
            );
        }

        $response = $this->sendCall( 'POST', '/server/boot/' . $bt . '/' . $sid , null, $post );
        return json_decode( $response );
    }


    public function getFailoverIps( $protected = false, $serverId = 0 ) {
        $get = array(
            'protected' => $protected,
        );

        $response = $this->sendCall( 'GET', '/server/failover', $get );
        $response = json_decode( $response );
        if( $serverId ){
            foreach( $response as $k => $server){
                $refUrl = reset($server->server);
                $refUrlArray = explode("/",$refUrl);
                if( $refUrlArray[4] != $serverId ){
                    unset($response[$k]);
                }

            }
        }
        return $response;
    }

    public function deleteFailoverMac( $address ) {
        $post = array(
            'address' => $address,
        );
        $response = $this->sendCall( 'POST', '/server/failover/deleteMac' , null, $post );
        return json_decode( $response );
    }

    public function updateFailoverIpDestination( $source, $destination ) {
        $post = array(
            'source' => $source,
            'destination' => $destination
        );
        $response = $this->sendCall( 'POST', '/server/failover/edit' , null, $post );
        return json_decode( $response );
    }

    public function generateFailoverMac( $address, $type = 'vmware' ) {
        $post = array(
            'address' => $address,
            'type' => $type
        );
        $response = $this->sendCall( 'POST', '/server/failover/generateMac' , null, $post );
        return json_decode( $response );
    }

    public function disableHardwareWatch( $sid ) {
        $response = $this->sendCall( 'GET', '/server/hardwareWatch/disable/' . $sid );
        return json_decode( $response );

    }
    public function enableHardwareWatch( $sid ) {
        $post = array(
            'phone' => true,
        );
        $response = $this->sendCall( 'POST', '/server/hardwareWatch/enable/' . $sid , null, $post );
        return json_decode( $response );
    }

    public function getServerInfo( $sid, $refresh = false ) {
        $get = array(
            'refresh' => $refresh
        );
        $response = $this->sendCall( 'GET', '/server/info/' . $sid, $get );
        return json_decode( $response );
    }

    public function getServerList() {
        $response = $this->sendCall( 'GET', '/server/list' );
        return json_decode( $response );
    }

    public function reboot( $sid, $reason = 'no reason', $email=null ) {
        $post = array(
            'reason' => $reason,
            'email' => $email
        );
        $response = $this->sendCall( 'POST', '/server/reboot/' . $sid , null, $post );
        return json_decode( $response );
    }

    public function getRescueImages( $sid ) {
        $response = $this->sendCall( 'GET', '/server/rescue_images/' . $sid );
        return json_decode( $response );
    }

    public function getUserInfo() {
        $response = $this->sendCall( 'GET', '/user/info' );
        return json_decode( $response );
    }

    public function editBackup( $sid, $password, $autologin, $acl ) {
        $post = array(
            'server_id' => $sid,
            'password' => $password,
            'autologin' => $autologin,
            'acl_enabled' => $acl
        );

        $response = $this->sendCall( 'POST', '/server/backup/edit', null, $post );
        return json_decode( $response );
    }    

    public function updateRdns( $ipv4, $rdns ) {
        $post = array(
            'address' => $ipv4,
            'reverse' => $rdns
            
        );

        $response = $this->sendCall( 'POST', '/server/ip/edit', null, $post );
        return json_decode( $response );
    } 

    public function reinstall( $serverId, $osId, $hostname, $auth, $partitions ){
        $partitionsSchema = new stdClass();
        foreach( $partitions as $k => $p ){
            $partition = new stdClass();
           for( $c=0;$c<=3;$c++){
               if( $p[2][$c] ){
                   $partition->type[] = 'P';
               }
               if( ( $p[1][$c] ) || ( $p[0][$c] == 'swap' )){
                   $partition->fstype[] = $p[0][$c];
                   $partition->mount[] = $p[1][$c];
                   $partition->size[] = $p[2][$c];
                   switch( $p[3][$c] ){
                       case '0':
                           $raid = 'non';
                           break;
                       case '1':
                           $raid = 0;
                           break;
                       case '2':
                           $raid = 1;
                           break;
                   }
                   $partition->raid[] = $raid;
               }
           }
            $partitionsSchema->{$k} = $partition;
        }
        $post = [
            'os_id' => $osId,
            'hostname' => $hostname,
            'send_mail_monitoring' => false,
            'send_mail_new_os_version' => false,
            'user_login' => $auth['username'],
            'user_password' => $auth['username_password'],
            'root_password' => $auth['root_password'],
            'panel_password' => $auth['panel_password'],
            'partitioning' => $partitionsSchema,
            'ssh_keys' => []
        ];
       $response = $this->sendCall( 'POST', '/server/install/' . $serverId, null, $post );
       return json_decode( $response );
    }

   public function setRaid( $sid, $raidLevel, $disks ) {
        $configuration = new \stdClass();
        $configuration->raid_level = $raidLevel;
        $configuration->disks = [];
        foreach($disks as $disk){
            $configuration->disks[]= ['id' => (int)$disk];
        }
        $post = array(
            'raid_configuration' => [ $configuration ]
        );
        $response = $this->sendCall( 'POST', '/server/raid/' . $sid , null, $post );
        return json_decode( $response );
    }

}
