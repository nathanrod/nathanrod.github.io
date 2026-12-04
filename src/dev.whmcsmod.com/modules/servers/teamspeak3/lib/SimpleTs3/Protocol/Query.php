<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

namespace SimpleTs3\Protocol;

class Query extends \SimpleTs3\Protocol\Tcp{

    const SEPARATOR_LINE = "\n"; //!< protocol line separator
    const SEPARATOR_LIST = "|";  //!< protocol list separator
    const SEPARATOR_CELL = " ";  //!< protocol cell separator
    const SEPARATOR_PAIR = "=";  //!< protocol pair separator
    const READY = "TS3";
    const GREET = "Welcome";
    const ERROR = "error";
    const EVENT = "notify";
    const SCHID = "selected";

    public static function parse( $data ) {
        $data = \SimpleTs3\Helpers\Strings::split( $data, self::SEPARATOR_LINE );
        $dataObject = null;
        foreach ( $data as $k => $v ) {
            
            $v = trim( $v );
            if ( !$v )
                unset( $data[$k] );
            elseif ( \SimpleTs3\Helpers\Strings::startsWith( $v, self::READY ) )
                unset( $data[$k] );
            elseif ( \SimpleTs3\Helpers\Strings::startsWith( $v, self::GREET ) )
                unset( $data[$k] );
            elseif ( \SimpleTs3\Helpers\Strings::startsWith( $v, self::ERROR ) ) {
                $errorArray = explode( self::SEPARATOR_CELL , trim( str_replace( self::ERROR, '', $v ) ) );
                $error = new \stdClass();
                foreach ( $errorArray as $ek => $ev ) {
                    $lineArray = explode( self::SEPARATOR_PAIR, $ev );
                    $error->{$lineArray[0]} = \SimpleTs3\Helpers\Strings::unescape($lineArray[1]);
                }
            }
            else {
                $dataArrayList = explode( self::SEPARATOR_LIST , $v );
                $dataObject = array();
                foreach ( $dataArrayList as $dalk => $dalv ) {

                    $dataArray = explode( self::SEPARATOR_CELL , $dalv );
                    $tDataObject = array();
                    foreach ( $dataArray as $dk => $dv ) {
                        $lineArray = explode( self::SEPARATOR_PAIR, $dv, 2 );
                        $lineArray[1] = (!isset($lineArray[1]))?'': $lineArray[1];
                        $tDataObject[$lineArray[0]] = \SimpleTs3\Helpers\Strings::unescape( $lineArray[1] );
                    }
                    $dataObject[] = $tDataObject;
                }
            }

        }

        $response = new \stdClass();
        $response->data = $dataObject;
        $response->error = $error;
        return $response;

    }

}
