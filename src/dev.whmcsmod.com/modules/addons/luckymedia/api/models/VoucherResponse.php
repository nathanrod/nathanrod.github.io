<?php

namespace Luckymedia\Api\Models;

/**
 * Class VoucherResponse
 *
 * This class represents the response for a voucher.
 *
 * @package Luckymedia\Api\Models
 */
class VoucherResponse
{
    /**
     * @var array The list of domains associated with the voucher.
     */
    public $domains;

    /**
     * @var array The list of products associated with the voucher.
     */
    public $products;

    /**
     * @var array The list of addons associated with the voucher.
     */
    public $addons;

    /**
     * @var float The total amount after applying the voucher.
     */
    public $total;
}
