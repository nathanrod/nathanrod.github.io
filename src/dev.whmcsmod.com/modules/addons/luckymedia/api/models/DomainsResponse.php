<?php

namespace Luckymedia\Api\Models;

/**
 * Class DomainsResponse
 *
 * This class represents the response for a domain query.
 *
 * @package Luckymedia\Api\Models
 */
class DomainsResponse
{
    /**
    * @var string The request domain name.
     */
    public $name;
    /**
     * @var bool Indicates if the domain is available.
     */
    public $isAvailable;

    /**
     * @var float The price of the domain.
     */
    public $price;

    /**
     * @var array The list of domain suggestions.
     */
    public $suggestions;

    /**
     * @var string The request domain status description.
     */
    public $description;


    /**
     * DomainsResponse constructor.
     *
     * @param object $data The data from the domain query.
     */
    public function __construct($data)
    {
        $this->isAvailable = $data->Domains->Domain->RRPCode == "211" ? false : true;
    }
}
