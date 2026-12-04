<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

namespace SimpleTs3\Model;

class Token {

    protected $sid;

    public function __construct( $sid )
    {
        $this->sid = $sid;
    }
    public function getList() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->sid . ' -virtual' );
        $conn::readAll();
        $conn::send( 'privilegekeylist' );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }
    
    public function login( $username, $password ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'login ' . $username . ' ' . $password );
        $response = \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
        return $response->error->id?false:true;
    }

    public function add( $tType, $sgid= 0 , $cid= 0 , $description = null ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->virtualserver_id . ' -virtual' );
        $conn::readAll();
        $cmd = 'privilegekeyadd tokentype=' . $tType . ' tokenid1=' . $sgid;
        $cmd .= ' tokenid2=' . $cid ;
        if( $description )
             $cmd .=  ' tokendescription=' . \SimpleTs3\Helpers\Strings::escape($description);

        $conn::send( $cmd );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function delete( $token ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $sid . ' -virtual' );
        $conn::readAll();
        $conn::send( 'privilegekeydelete token=' . $token );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function useToken( $token ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $sid . ' -virtual' );
        $conn::readAll();
        $conn::send( 'privilegekeyuse token=' . $token );
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }
}
