<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

namespace SimpleTs3\Model;

class Ban {

    CONST IPV4 = 1;
    CONST NAME = 2;
    CONST UID = 3;
    protected $sid;

    public function __construct( $sid ) {
        $this->sid = $sid;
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

    public function getList() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->sid . ' -virtual' );
        $conn::readAll();
        $conn::send( 'banlist' );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function add( $btype=1, $value="", $time = 0, $reason = 'no reason' ) {
	    $reason = \SimpleTs3\Helpers\Strings::escape($reason);
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->sid . ' -virtual' );
  	    $conn::readAll();
        switch($btype)
        {
            case 1:
                $params = ' ip=' . $value;
            break;
            case 2:
                $params = ' name=' . $value;
            break;
            case 3:
                $params = ' uid=' . $value;
            break;
        }
        $params .= ' time=' . $time .' banreason=' . $reason;
        $conn::send( 'banadd' . $params);
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function delete( $bid ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->sid . ' -virtual' );
        $conn::readAll();
        $conn::send( 'bandel banid=' . $bid );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function deleteAll() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->sid . ' -virtual' );
        $conn::readAll();
        $conn::send( 'bandelall' );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }


}
