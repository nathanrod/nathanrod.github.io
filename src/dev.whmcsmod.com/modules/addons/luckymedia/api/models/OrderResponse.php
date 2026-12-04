<?php

namespace Luckymedia\Api\Models;

/**
 * Class OrderResponse
 *
 * This class represents the response for an order.
 *
 * @package Luckymedia\Api\Models
 */
class OrderResponse
{
    /**
     * @var array The list of domains in the order.
     */
    public $domains;

    /**
     * @var array The list of products in the order.
     */
    public $products;

    /**
     * @var array The list of addons in the order.
     */
    public $addons;

    /**
     * @var float The total amount for the order.
     */
    public $total;

    /**
    * @var int Invoice id.
    */
    public $invoiceId;
}
