<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

namespace SimpleTs3\Model;

class Update {

    const UPDATE_HOST = 'update.teamspeak.com';
    const UPDATE_PORT = 17384;
    const TIMEOUT = 2;
    protected static $conn;

    public static function getMasterVersion()
    {
        self::$conn = fsockopen( "udp://" . self::UPDATE_HOST, self::UPDATE_PORT, $errorNumber, $errorMessage, self::TIMEOUT);
        $command = \SimpleTs3\Helpers\Strings::hexToString(33);
        fwrite( self::$conn, $command );
        $data =fread( self::$conn, 96);
        preg_match_all("/,?(\d+)#([0-9a-zA-Z\._-]+),?/", $data, $matches);
        $versions = array();
        foreach ($matches[1] as $k => $v)
        {
            $versions[] = array('build' => $v , 'version' => $matches[2][$k]);
        }
        return $versions;
    }
}
