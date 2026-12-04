<?php

namespace Luckymedia\Api\Libs;

use Luckymedia\Api\Helpers;

/**
 * Class Enom
 *
 * This class handles interactions with the Enom API.
 *
 * @package Luckymedia\Api\Libs
 */
class Enom
{
    public const SANDBOX_URL = "https://resellertest.enom.com/";
    public const PRODUCTION_URL = "https://reseller.enom.com/";

    private $url;
    private $resellerId;
    private $resellerPassword;

    /**
     * Enom constructor.
     *
     * @param string $resellerId The reseller ID.
     * @param string $resellerPassword The reseller password.
     * @param bool $testMode Whether to use test mode (default is true).
     */
    public function __construct(string $resellerId, string $resellerPassword, bool $testMode = true)
    {
        $this->resellerId = $resellerId;
        $this->resellerPassword = $resellerPassword;
        $this->url = $testMode ? self::SANDBOX_URL : self::PRODUCTION_URL;
    }

    /**
     * Returns the domain details.
     *
     * @param string $domain The domain name.
     * @return array The domain details.
     */
    public function checkDomain(string $domain)
    {
        $domain = explode(".", $domain);
        $url = $this->url . "interface.asp?UID=" . $this->resellerId;
        $url .= "&PW=" . $this->resellerPassword . "&SLD=" . $domain[0] . "&TLD=" . $domain[1];
        $url .= "&Command=check&responsetype=xml&version=2&includeprice=0&includeproperties=1&includeeap=0";
        $xml = \simplexml_load_file($url);
        return $xml;
    }

    /**
     * Check if a domain is available.
     *
     * @param string $domain The domain name.
     * @return bool True if the domain is available, false otherwise.
     */
    public function isAvailable(string $domain)
    {
        $response = $this->checkDomain($domain);
        if ($response->RRPCode == 210) {
            return true;
        }
        return false;
    }

    /**
     * Returns the list of domain suggestions.
     *
     * @param string $domain The domain name.
     * @return array The domain suggestions.
     */
    public function getSuggestions(string $domain)
    {
        $domain = explode(".", $domain);
        $url = $this->url . "interface.asp?command=GetNameSuggestions&uid={$this->resellerId}&pw={$this->resellerPassword}&searchTerm=$domain[0]&responsetype=xml";
        $xml = \simplexml_load_file($url);
        return $xml;
    }

    /**
     * Returns the WHMCS domain price.
     *
     * @param string $domain The domain name.
     * @return array The domain price.
     */
    public function getDomainPrice(string $domain)
    {
        $domain = explode(".", $domain);
        return Helpers\Whmcs::getDomainPrice($domain[1]);
    }
}
