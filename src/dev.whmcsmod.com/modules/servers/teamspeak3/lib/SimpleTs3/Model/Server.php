<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

namespace SimpleTs3\Model;

class Server {

    protected $virtualserver_name;
    protected $virtualserver_welcomemessage;
    protected $virtualserver_maxclients;
    protected $virtualserver_password;
    protected $virtualserver_flag_password;
    protected $virtualserver_clientsonline;
    protected $virtualserver_channelsonline;
    protected $virtualserver_uptime;
    protected $virtualserver_hostmessage;
    protected $virtualserver_hostmessage_mode;
    protected $virtualserver_default_server_group;
    protected $virtualserver_default_channel_group;
    protected $virtualserver_default_channel_admin_group;
    protected $virtualserver_max_download_total_bandwidth;
    protected $virtualserver_max_upload_total_bandwidth;
    protected $virtualserver_hostbanner_url;
    protected $virtualserver_hostbanner_gfx_url;
    protected $virtualserver_hostbanner_gfx_interval;
    protected $virtualserver_hostbanner_mode;
    protected $virtualserver_hostbutton_tooltip;
    protected $virtualserver_hostbutton_gfx_url;
    protected $virtualserver_hostbutton_url;
    protected $virtualserver_download_quota;
    protected $virtualserver_upload_quota;
    protected $virtualserver_id;
    protected $virtualserver_unique_identifier;
    protected $virtualserver_machine_id;
    protected $virtualserver_port;
    protected $virtualserver_autostart;
    protected $virtualserver_status;

    public function __get( $property ) {
        return $this->$property;
    }

    public function __set( $property, $value ) {

        $this->$property = \SimpleTs3\Helpers\Strings::escape( $value );
    }

    public function __construct( $sid = null ) {
        if ( $sid )
            $this->virtualserver_id = $sid;
    }

    public function refresh() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $reply = \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
        if ( $reply->error->id )
            return;
        $conn::send( 'serverinfo' );
        $server = \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
        foreach ( $server->data[0] as $k => $v ) {
            $this->$k = \SimpleTs3\Helpers\Strings::escape( $v );
        }

    }

    public function login( $username, $password ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'login ' . $username . ' ' . $password );
        $response = \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
        return $response->error->id?false:true;
    }

    public function logout() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'logout' );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function delete() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $this->stop();
        $conn::send( 'serverdelete sid=' . $this->virtualserver_id );
    }


    public function start() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'serverstart sid=' . $this->virtualserver_id );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function stop() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'serverstop sid=' . $this->virtualserver_id );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function getServerInfo() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::end( 'serverinfo' );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function getNetworkInfo() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'serverrequestconnectioninfo' );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function update() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $cmd = '';
        if ( $this->virtualserver_name )
            $cmd .= 'virtualserver_name=' . $this->virtualserver_name;
        if ( $this->virtualserver_welcomemessage )
            $cmd .= ' virtualserver_welcomemessage=' . $this->virtualserver_welcomemessage;
        if ( $this->virtualserver_maxclients )
            $cmd .= ' virtualserver_maxclients='. $this->virtualserver_maxclients;
        if ( $this->virtualserver_hostmessage )
            $cmd .= ' virtualserver_hostmessage='. $this->virtualserver_hostmessage;
        if ( $this->virtualserver_hostmessage_mode )
            $cmd .= ' virtualserver_hostmessage_mode='. $this->virtualserver_hostmessage_mode;
        if ( $this->virtualserver_hostbanner_url )
            $cmd .= ' virtualserver_hostbanner_url='. $this->virtualserver_hostbanner_url;
        if ( $this->hostbanner_gfx_url )
            $cmd .=  ' virtualserver_hostbanner_gfx_url='. $this->hostbanner_gfx_url;
        $cmd .= ' virtualserver_hostbanner_mode=2';
        if ( $this->virtualserver_hostbutton_tooltip )
            $cmd .= ' virtualserver_hostbutton_tooltip='. $this->virtualserver_hostbutton_tooltip;
        if ( $this->virtualserver_hostbutton_gfx_url )
            $cmd .= ' virtualserver_hostbutton_gfx_url='. $this->virtualserver_hostbutton_gfx_url;
        if ( $this->virtualserver_hostbutton_url )
            $cmd .= ' virtualserver_hostbutton_url='. $this->virtualserver_hostbutton_url;
  
        if( $this->virtualserver_autostart >= 0  )
            $cmd .= ' virtualserver_autostart='. $this->virtualserver_autostart;
        else
            $cmd .= ' virtualserver_autostart=0';

        if ( $this->virtualserver_port )
            $cmd .= ' virtualserver_port=' . $this->virtualserver_port;
        if ( $this->virtualserver_password )
            $cmd .= ' virtualserver_password=' . $this->virtualserver_password;
        else
            $cmd .= ' virtualserver_password=';
//var_dump($cmd);die();
        $conn::send( 'serveredit ' . $cmd );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function createSnapshot() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'serversnapshotcreate' );
        $data = $conn::readAll();
        $data = str_replace( 'error id=0 msg=ok', '', $data );
        $data = trim( $data );
        return $data;
    }

    public function deploySnapshot( $snapshot ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'serversnapshotdeploy ' . $snapshot );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function registerNotify( $event , $cid ) {
        $this->send( 'servernotifyregister event=' . $event . ' id=' . $cid );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function unregisterNotify() {
        $this->send( 'servernotifyunregister' );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }


    public function sendMessage( $target =  'serverID', $mode="", $text="" ) {

        /*
            target = serverID, channelID, clientID
            mode=1-3
        */

        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'sendtextmessage targetmode=' . $mode . ' target=' . $target . ' text=' . $text );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function logView( $lines = 10, $reverse = 0, $instance = 0, $offset = 0 ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'logview lines=' . $lines . ' reverse=' . $reverse . ' instance=' . $instance . ' begin_pos=' . $offset );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function logAdd( $msg, $level ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'logadd loglevel' . $level . ' logmsg=' . $msg );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function sendGeneralMessage( $msg ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'gm' . $msg );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function getChannelList() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'channellist -topic -flags -voice -limits' );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function getChannelById( $cid ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $channel = new \SimpleTs3\Model\Channel( $this->virtualserver_id, $cid );
        $channel->login( $this->username, $this->password );
        $channel->refresh();
        return $channel;
    }

    public function resetPermissions(){
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'permreset');
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function getClientList() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'clientlist -uid -away -voice -groups -icon -country' );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }


}


