<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

namespace SimpleTs3\Model;

class Group  {

    protected $virtualserver_id;
    protected $sgid;

    public function __construct($sid , $sgid=0)
    {
        $this->sgid = $sgid;
        $this->virtualserver_id = $sid;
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

    public function getGroupList() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'servergrouplist' );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function createServerGroup( $name, $groupType = 1 ) {
        /*
            GROUP TYPES
            ----------------
            0: template group (used for new virtual servers)
            1: regular group (used for regular clients)
            2: global query group (used for ServerQuery clients)
        */
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'servergroupadd name=' . $name .' type=' . $groupType );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function deleteServerGroup( $sgid , $force = 1 ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'servergroupdel sgid=' . $sgid . ' force=' . $force );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function serverGroupCopy( $ssgid=0 , $tsgid = 0, $name="", $sgType = 1 ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'servergroupcopy ssgid=' . $ssgid . ' tsgid=' . $tsgid . ' name=' . $name . ' type=' . $sgType );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function serverGroupName( $sgid , $name ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $conn::send( 'servergroupname sgid=' . $sgid . ' name=' . $name );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function serverGroupPermList( $sgid , $humanReadable ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $cmd = 'servergrouppermlist sgid=' . $sgid . ' name=' . $name ;
        if ( $humanReadable )
            $cmd .= ' -permsid';
        $conn::send( $cmd );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function serverGroupAddPerm( $sgid , $permId, $permSid ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'servergroupaddperm sgid=' . $sgid . ' permid=' . $permID . ' permsid=' . $permSid );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function serverGroupDelPerm( $sgid , $permId, $permSid, $permValue, $permNegated, $permSkip ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
	$conn::send( 'use sid=' . $this->virtualserver_id );
        $res = $conn::readAll();
        $cmd = 'servergroupdelperm sgid=' . $sgid ;
	if($permID)
	    $cmd .= ' permid=' . $permID;
	else
	    $cmd .=  ' permsid=' . $permSid;
	$conn::send( $cmd );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function serverGroupAddClient( $sgid , $clbid ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conns::send( 'servergroupaddclientsgid sgid=' . $sgid . ' clbid=' . $clbid );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function serverGroupDelClient( $sgid , $clbid ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'servergroupdelclientsgid sgid=' . $sgid . ' clbid=' . $clbid );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function serverGroupgGetClientList( $cldbid ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'servergroupclientlist sgid=' . $sgid );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function serverGroupGetByClientId( $sgid ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'servergroupsbyclientid sgid=' . $sgid );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function serverGroupAutoAddPerm( $sgType, $permId, $permSid, $permValue, $permNegated, $permSkip) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'servergroupautoaddperm sgtype=' . $sgType. ' permid=' . $permID . ' permsid=' . $permSid . ' permvalue=' . $permValue . ' permnegated='. $permNegated . ' permskip=' . $PermSkip );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function serverGroupAutoDelPerm( $sgType, $permId, $permSid) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'servergroupautodelperm sgtype=' . $sgType. ' permid=' . $permID . ' permsid=' . $permSid );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function serverGroupAddPermList( $sgid , $perms ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
	$conn::send( 'use sid=' . $this->virtualserver_id );
        $res = $conn::readAll();
        $params = '';
        foreach($perms as $k => $v)
        {
	    $v['skip'] = isset($v['skip'])?$v['skip']:0;
	    $v['negated'] = isset($v['negated'])?$v['negated']:0;
            $params .= 'permsid=' . $k . ' permvalue=' . $v['value'];
            $params .= ' permskip=' . $v['skip'];
            $params .= ' permnegated=' . $v['negated'];
            $params .='|';
        }
        $cmd = 'servergroupaddperm sgid=' . $sgid . ' ' . $params; 
        $conn::send( $cmd );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }


}
