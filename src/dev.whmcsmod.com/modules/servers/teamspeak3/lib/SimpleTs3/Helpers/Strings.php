<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

namespace SimpleTs3\Helpers;

class Strings {

    protected static $escapePatterns = array(
        "\\" => "\\\\", // backslash
        "/"  => "\\/",  // slash
        " "  => "\\s",  // whitespace
        "|"  => "\\p",  // pipe
        ";"  => "\\;",  // semicolon
        "\a" => "\\a",  // bell
        "\b" => "\\b",  // backspace
        "\f" => "\\f",  // formfeed
        "\n" => "\\n",  // newline
        "\r" => "\\r",  // carriage return
        "\t" => "\\t",  // horizontal tab
        "\v" => "\\v"   // vertical tab
    );

    /**
    * Returns true if the string starts with $pattern.
    *
    * @param  string  $pattern
    * @return boolean
    */
    public static function startsWith($text, $pattern)
    {
        return (substr($text, 0, strlen($pattern)) == $pattern) ? TRUE : FALSE;
    }

    public static function endsWith($text,$pattern) {
        return (substr($text, strlen($pattern) * -1) == $pattern) ? TRUE : FALSE;
    }

    public static function escape($s)
    {
        foreach(self::$escapePatterns as $search => $replace)
        {
            $s= str_replace($search, $replace, $s);
        }
        return $s;
    }

    public static function unescape($s)
    {
        foreach(self::$escapePatterns as $replace => $search)
        {
            $s= str_replace($search, $replace, $s);
        }
        return $s;
    }

    public static function split($s, $separator)
    {
        $parts = explode($separator, $s);
        foreach($parts as $key => $val)
        {
            $parts[$key] = (string)$val;
        }

        return $parts;
    }

    public static function parseData($s)
    {
        return false;

    }

    public static function hexToString($hex)
    {
        $string = '';
        foreach(str_split($hex, 2) as $chunk)
        {
            $string .= chr(hexdec($chunk));
        }
        return $string;
    }

}
