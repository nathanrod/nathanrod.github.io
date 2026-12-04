<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

namespace SimpleTs3\Protocol;

class TCP {

    protected static $port;
    protected static $host;
    protected static $stream;
    protected static $timeout = 2;
    protected static $isConnected;
    protected static $ssh;
    protected static $tls;
    protected static $username;
    protected static $password;
    protected static $connection;
    static private $instance = null;


    public function getPort()
    {
        return self::$port;
    }
    public function setPort( $port )
    {
        self::$port = $port;
    }
    public function setHost( $host )
    {
        self::$host = $host;;
    }

    public function getHost()
    {
        return self::$host;
    }

    public function __construct() {

        self::reconnect();
    }

    public static function reconnect( $timeout = 0 ) {

        $errorNumber = 0;
        $errorMessage = '';

        if ( !$timeout ) {
            $timeout = self::$timeout;
        }
        if(self::$ssh){


            $connection = \ssh2_connect(
                self::$host, 
                self::$port,
                [
                    'kex' => 'diffie-hellman-group14-sha1',
                    'hostkey' => 'ssh-rsa,ssh-ed25519',
                ]
            );
            var_dump(self::$host, self::$port, $connection, error_get_last());die();
            if(!$connection){
                self::$isConnected = false;
                return false;
            }
            if (!\ssh2_auth_password($connection, self::$username, self::$password)){
                self::$isConnected = false;
                return false;
            }
            $stream = \ssh2_shell($connection, 'raw');
            if(!$stream){
                self::$isConnected = false;
                return false;
            }
            stream_set_blocking($stream, 1);
            stream_set_timeout($stream, $timeout);
            self::$stream = $stream;
            self::$isConnected = true;
            self::$connection = $connection;
            return true;

        }else{
            self::$stream = fsockopen( self::$host, (int)self::$port, $errorNumber, $errorMessage, $timeout );
            if ( !self::$stream || $errorNumber !== 0 ) {
                self::$isConnected = false;
                return false;
            }
        }
        self::$isConnected = true;
        return true;
    }

    private static function readline() {

        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        if ( !$conn::$isConnected ){	
            throw new \Exception( "Connection not Established" );
        }
        $data = '';
        $line = '';
        while ( !\SimpleTs3\Helpers\Strings::endsWith( $line, "\n" )) {

            $line = fgets( $conn::$stream , 4096);
            if($line === FALSE){
                $line = strval("\n");
            }
            $data .= $line;
        }
        return $data;
    }

    public static  function readAll() {
        $conn = \SimpleTs3\Protocol\Tcp::getInstance();
        if ( !$conn::$isConnected ){
            return false;
        }
        $data = '';
        $c=0;
        while ( $line = $conn::readline()) {
            $data .= $line;
          if ( ( strpos( $line, 'msg=' ) == true or strpos( $line, 'error id=' ) == true ) ) {
              $conn::disconnect();
              return $data;
          }
        }
        

    }

    public static function send( $data ) {

        $conn = \SimpleTs3\Protocol\Tcp::getInstance();

        if ( !$conn::$isConnected ){
            return false;
	    }
        $data = fwrite( self::$stream, $data . "\n" );
        return $data;
    }

    public static function getInstance()
    {
        if(self::$instance == null)
        {
            self::$instance = new \simplets3\Protocol\Tcp();
        }
        return self::$instance;
    }

    public static function init( string $host = null,  $port = null, bool $ssh = null, string $username = null, string $password = null, bool $tls = null)
    {
        self::$host = $host;
        self::$port = $port;
        self::$ssh = $ssh;
        self::$tls = $tls;
        self::$username = $username;
        self::$password = $password;
        self::reconnect();
    }

    public static function disconnect(){
        if( self::$ssh ){
            @ssh2_disconnect(self::$connection);
        }
    }

}
