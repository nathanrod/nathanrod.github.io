<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

namespace SimpleTs3\Model;

class Host {

    protected $conn;
    protected $username;
    protected $password;

    public function __construct() {

    }

    public function login( $username, $password ) {
        $this->username = $username;
        $this->password = $password;
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'login ' . $username . ' ' . $password );
        $response = \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
        return $response;
    }

    public function logout() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'logout' );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function getVersion() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'version' );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function getHostInfo() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'hostinfo' );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function getInstanceInfo() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'instanceinfo' );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    //TODO INSTANCEEDIT

    public function getBindingList() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'bindinglist' );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function selectServerById( $sid , $virtual = true ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $cmd = 'use sid=' . $sid;
        if ( $virtual )
            $cmd .= ' -virtual';
        $conn::send( $cmd );
        $conn::readAll();
    }

    public function selectServerByPort( $port , $virtual = true ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $cmd = 'use port=' . $sid;
        if ( $virtual )
            $cmd .= ' -virtual';
        $conn::send( $cmd );
        $conn::readAll();
    }

    public function getServerById( $sid ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $server = new \SimpleTs3\Model\Server( $sid );
        $server->login( $this->username, $this->password );
        $server->refresh();
        if ( !$server->virtualserver_port )
            return false;
        else
            return $server;
    }

    public function getServerByPort( $port ) {

        $sid = $this->getServerIdByPort( $port );
        $server = new \SimpleTs3\Model\Server( $sid );
        $server->login( $this->username, $this->password );
        $server->refresh();
        if ( !$server->virtualserver_id )
            return false;
        else
            return $server;
    }


    public function getServerList( $page = null, $rows=null ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'serverlist -virtual' );
        $reply = \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
        $reply->total = count( $reply->data );
        if ( $page ) {
            $page--;
            array_splice( $reply->data, 0, $page * $rows );
        }
        return $reply;
    }

    public function getServerIdByPort( $port ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'serveridgetbyport virtualserver_port=' . $port );
        $result = \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
        return $result->data[0]['server_id'];
    }


    public function shutdown() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'serverprocessstop' );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function createServer( $server ) {

        $cmd = '';
        if ( $server->virtualserver_name )
            $cmd .= 'virtualserver_name=' . $server->virtualserver_name;
        if ( $server->virtualserver_welcomemessage )
            $cmd .= ' virtualserver_welcomemessage=' . $server->virtualserver_welcomemessage;
        if ( $server->virtualserver_maxclients )
            $cmd .= ' virtualserver_maxclients='. $server->virtualserver_maxclients;
        if ( $server->virtualserver_hostmessage )
            $cmd .= ' virtualserver_hostmessage='. $server->virtualserver_hostmessage;
        if ( $server->virtualserver_hostmessage_mode )
            $cmd .= ' virtualserver_hostmessage_mode='. $server->virtualserver_hostmessage_mode;
        if ( $server->virtualserver_hostbanner_url )
            $cmd .= ' virtualserver_hostbanner_url='. $server->virtualserver_hostbanner_url;
        if ( $server->virtualserver_hostbanner_gfx_url )
            $cmd .= ' virtualserver_hostbanner_gfx_url='. $server->virtualserver_hostbanner_gfx_url;
        $cmd .= ' virtualserver_hostbanner_mode='. $server->virtualserver_hostbanner_mode;
        if ( $server->virtualserver_hostbutton_tooltip )
            $cmd .= ' virtualserver_hostbutton_tooltip='. $server->virtualserver_hostbutton_tooltip;
        if ( $server->virtualserver_hostbutton_gfx_url )
            $cmd .= ' virtualserver_hostbutton_gfx_url='. $server->virtualserver_hostbutton_gfx_url;
        if ( $server->virtualserver_hostbutton_url )
            $cmd .= ' virtualserver_hostbutton_url='. $server->virtualserver_hostbutton_url;
        if ( $server->virtualserver_download_quota )
            $cmd .= ' virtualserver_download_quota='. $server->virtualserver_download_quota;
        if ( $server->virtualserver_upload_quota )
            $cmd .= ' virtualserver_upload_quota='. $server->virtualserver_upload_quota;
        if ( $server->virtualserver_music_bot_limit )
            $cmd .= ' virtualserver_music_bot_limit='. $server->virtualserver_music_bot_limit;
        $cmd .= ' virtualserver_port=' . $server->virtualserver_port;
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'servercreate ' . $cmd );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function deleteServer( $sid ) {
        $this->stopServer( $sid );
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'serverdelete sid=' . $sid );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }


    public function startServer( $sid ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'serverstart sid=' . $sid );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function stopServer( $sid ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'serverstop sid=' . $sid );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function findPort( $startp, $endp ) {
        $port = rand($startp, $endp);
        $retries = 0;
        while ( ($retries++ <= 100) && ( $this->getServerByPort( $port ) !== false) ){
            $port = rand($startp, $endp);
        }
        if($retries >= 100){
            return 0;
        }else{
            return $port;
        }
    }

}
