<?php

namespace Luckymedia\Api\Models;

/**
 * Class Upgrade
 *
 * This class represents a product upgrade.
 *
 * @package Luckymedia\Api\Models
 */
class Upgrade
{
    /**
     * @var int The product ID.
     */
    public $productId;

    /**
     * @var string The name of the product.
     */
    public $name;

    /**
     * @var string The description of the product.
     */
    public $description;

    /**
     * @var Prices The prices for different billing cycles.
     */
    public $price;
}

/**
 * Class Prices
 *
 * This class represents the prices for different billing cycles.
 *
 * @package Luckymedia\Api\Models
 */
class Prices
{
    /**
     * @var float The monthly price.
     */
    public $monthly;

    /**
     * @var float The quarterly price.
     */
    public $quarterly;

    /**
     * @var float The semiannual price.
     */
    public $semiannually;

    /**
     * @var float The annual price.
     */
    public $annually;

    /**
     * @var float The biennial price.
     */
    public $biennially;

    /**
     * @var float The triennial price.
     */
    public $triennially;
}

/**
 * Class UpgradesResponse
 *
 * This class represents the response for available upgrades.
 *
 * @package Luckymedia\Api\Models
 */
class UpgradesResponse
{
    /**
     * @var array The list of available upgrades.
     */
    public $upgrades;

    /**
     * UpgradesResponse constructor.
     *
     * @param array $upgrades The list of upgrades.
     * @return array The list of upgrades.
     */
    public function __construct(array $upgrades)
    {
        foreach ($upgrades as $upgrade) {
            $productUpgrade = new Upgrade();
            $productUpgrade->productId = $upgrade->relid;
            $productUpgrade->name = $upgrade->name;
            $productUpgrade->description = $upgrade->description;
            $prices = new Prices();
            $prices->monthly = $upgrade->monthly;
            $prices->quarterly = $upgrade->quarterly;
            $prices->semiannually = $upgrade->semiannually;
            $prices->annually = $upgrade->annually;
            $prices->biennially = $upgrade->biennially;
            $prices->triennially = $upgrade->triennially;
            $productUpgrade->price = $prices;
            $this->upgrades[] = $productUpgrade;
        }
        return $this->upgrades;
    }
}
