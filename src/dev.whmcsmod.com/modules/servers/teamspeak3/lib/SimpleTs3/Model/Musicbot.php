<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

namespace SimpleTs3\Model;

class TeaSpeakMusicBot {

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


    public function add( $channelId ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->sid . ' -virtual' );
	    $conn::readAll();
        //$params = ' cid=' . $channelId;
        //$conn::send( 'musicbotcreate' . $params);
        $conn::send( 'musicbotcreate');
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function delete( $botId ) {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        $conn::send( 'use sid=' . $this->sid . ' -virtual' );
        $conn::readAll();
        $params = ' bot_id=' . $botId;
        $conn::send( 'musicbotdelete' . $params);
        return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }

    public function getInfo($botId) {
         $conn = \SimpleTs3\Protocol\Tcp::getInstance();
         $conn::send( 'use sid=' . $this->sid . ' -virtual' );
         $conn::readAll();
         $params = ' bot_id=' . $botId;
         $conn::send( 'musicbotplayerinfo' . $params);
         return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
     }

     public function start( $botId ) {
         $conn = \SimpleTs3\Protocol\Tcp::getInstance();
         $conn::send( 'use sid=' . $this->sid . ' -virtual' );
         $conn::readAll();
         $params = ' bot_id=' . $botId . ' action=start';
         $conn::send( 'musicbotplayeraction' . $params);
         return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }
  
    public function stop( $botId ) {
          $conn = \SimpleTs3\Protocol\Tcp::getInstance();
          $conn::send( 'use sid=' . $this->sid . ' -virtual' );
          $conn::readAll();
          $params = ' bot_id=' . $botId . ' action=stop';
          $conn::send( 'musicbotplayeraction' . $params);
          return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
     }

    public function getQueue( $botId ) {
           $conn = \SimpleTs3\Protocol\Tcp::getInstance();
           $conn::send( 'use sid=' . $this->sid . ' -virtual' );
           $conn::readAll();
           $params = ' bot_id=' . $botId ;
           $conn::send( 'musicbotqueuelist' . $params);
           return \SimpleTs3\Protocol\Query::parse( $conn::readAll() );
    }


}
