<?php

namespace Luckymedia\Api\Models;

/**
 * Class DiscountResponse
 *
 * This class represents the response for a discount.
 *
 * @package Luckymedia\Api\Models
 */
class DiscountResponse
{
    /**
     * @var mixed The item associated with the discount.
     */
    public $item;

    /**
     * @var float The value of the item.
     */
    public $value;

    /**
     * @var float The discount applied to the item.
     */
    public $discount;

    /**
     * @var float The total amount after applying the discount.
     */
    public $total;
}
