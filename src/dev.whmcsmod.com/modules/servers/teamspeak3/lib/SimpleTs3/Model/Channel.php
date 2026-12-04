<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

namespace SimpleTs3\Model;

class Channel {

    protected $channel_name;
    protected $channel_topic;
    protected $channel_description;
    protected $channel_password;
    protected $channel_flag_password;
    protected $channel_codec;
    protected $channel_quality;
    protected $channel_maxclients;
    protected $channel_maxfamilyclients;
    protected $channel_order;
    protected $channel_flag_permanent;
    protected $channel_flag_semi_permanent;
    protected $channel_flag_temporary;
    protected $channel_flag_default;
    protected $channel_flag_maxclients_unlimited;
    protected $channel_flag_maxfamilyclients_unlimited;
    protected $channel_flag_maxfamilyclients_inherited;
    protected $channel_need_talk_power;
    protected $channel_name_phonetic;
    protected $channel_filepath;
    protected $channel_forced_silence;
    protected $channel_icon_id;
    protected $channel_codec_is_unencrypted;
    protected $cpid;
    protected $cid;
    protected $virtualserver_id;


    public function __get( $property ) {
        return \SimpleTs3\Helpers\Strings::unescape( $this->$property );
    }

    public function __set( $property, $value ) {
        return \SimpleTs3\Helpers\Strings::escape( $this->$property = $value );
    }

    public function __construct( $sid, $cid ) {
        $this->virtualserver_id = $sid;
        $this->cid = $cid;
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

    public function getChannelInfo( $cid ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'channelinfo cid=' . $cid );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function findChannel( $pattern ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'channelfind pattern=' . $pattern );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function moveChannel( $cid, $cpid , $order = 0 ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'channelmove cid=' . $cid . 'cpid=' . $cpid . ' order=' . $oder );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function create() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $params = 'channel_name=' . $this->channel_name .
            ' channel_topic=' . $this->channel_topic .
            ' channel_description=' . $this->channel_description .
            ' channel_password=' .  $this->channel_password .
            ' channel_flag_password=' .  $this->channel_flag_password;

        $conn::send( 'channelcreate ' . $params );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function deleteChannel( $cid ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'channeldelete cid=' . $cid . ' force=1' );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function update() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $params = 'channel_name=' . $this->channel_name .
            ' channel_topic=' . $this->channel_topic .
            ' channel_description=' . $this->channel_description .
            ' channel_password=' .  $this->channel_password .
            ' channel_flag_password=' .  $this->channel_flag_password;

        $conn::send( 'channeledit ' . $params );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function refresh() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $reply = \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
        if ( $reply->error->id )
            return;
        $channel = $this->getChannelInfo( $this->cid );
        if(!$channel->error->id)
        {
            foreach ( $channel->data[0] as $k => $v ) {
                $this->$k = $v;
            }
        }

    }



}
