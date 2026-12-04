<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

namespace Whmcsmod\Helpers;

use Illuminate\Database\Capsule\Manager as Capsule;

class ServerGroup{
    /*
    *  Returns the next available server id from a server group
    *  @params serverGroupId integer
    *  @return integer
    */


    public static function getServerByGroupId( $serverGroupId ){
        $group = Capsule::table('tblservergroups')->where( 'tblservergroups.id', $serverGroupId)->first();
        $servers = Capsule::table('tblservergroups')->join('tblservergroupsrel','tblservergroupsrel.groupid','=','tblservergroups.id')->join('tblservers','tblservers.id','=','tblservergroupsrel.serverid')->where( 'tblservergroups.id', $serverGroupId)->where('tblservers.disabled',0)->where('tblservers.type','teamspeak3')->get();
        $admin = Capsule::table('tbladmins')->first();
        switch( $group->filltype ){
            case '1':
                // Add to the least full server
                $myServer = false;
                $maxServices = 0;
                foreach( $servers as $server ){
                    $services = Capsule::table('tblhosting')->where('server',$server->id)->where('domainstatus','Active')->get();
                    if( !$maxServices || ( count( $services ) <= $maxServices )  ){
                        $command = 'DecryptPassword';
                        $postData = array(
                           'password2' => $server->password,
                        );
                        $results = localAPI($command, $postData, $admin->username);
                        $server->password = $results['password'];
                        $myServer = $server;
                    }
                }
                return $myServer;
                break;
            case '2':
                // Fill active server until full then switch to next least used
                foreach( $servers as $server ){
                    $services = Capsule::table('tblhosting')->where('server',$server->id)->where('domainstatus','Active')->get();
                    if( count( $services ) <= $server->maxaccounts ){
                        $command = 'DecryptPassword';
                        $postData = array(
                           'password2' => $server->password,
                        );

                        $results = localAPI($command, $postData, $admin->username);
                        $server->password = $results['password'];
                        return $server;
                    }
                }
                break;
        }
        return $servers;
    }

    /*
    *  Returns the server group id
    *  @params serverId integer
    *  @return integer
    */

    public static function getServerGroupByServerId( $serverId ){
        $serverGroup = Capsule::table('tblservergroupsrel')->where('serverid',$serverId)->first();
        return $serverGroup->groupid;
    }

}
