<?php

namespace Luckymedia\Api\Models;

class Domain
{
    /**
    * @var string The request domain name.
     */

    public $name;

    /**

     * @var float The price of the domain.

     */

    public $price;


    /**
     * Domain constructor.
     *
     * @param string $domain The domain name.
     * @param float $price The price of the domain.
     */
    public function __construct(string $domain, float $price)
    {

        $this->name = $domain;

        $this->price = $price;
    }
}
