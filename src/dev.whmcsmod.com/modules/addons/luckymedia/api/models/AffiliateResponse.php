<?php

namespace Luckymedia\Api\Models;

use Luckymedia\Api\Helpers;

/**
 * Class Referral
 *
 * This class represents a referral.
 *
 * @package Luckymedia\Api\Models
 */
class Referral
{
    public $referrer;
    public $createdAt;

    /**
     * Referral constructor.
     *
     * @param string $referrer The referrer.
     * @param string $createdAt The creation date.
     */
    public function __construct(string $referrer, string $createdAt)
    {
        $this->referrer = $referrer;
        $this->createdAt = $createdAt;
    }
}

/**
 * Class Signup
 *
 * This class represents a signup.
 *
 * @package Luckymedia\Api\Models
 */
class Signup
{
    public $createdAt;
    public $name;
    public $amount;
    public $commission;
    public $status;

    /**
     * Signup constructor.
     *
     * @param string $createdAt The creation date.
     * @param string $name The name.
     * @param string $amount The amount.
     * @param string $commission The commission.
     * @param string $status The status.
     */
    public function __construct(string $createdAt, string $name, string $amount, string $commission, string $status)
    {
        $this->createdAt = $createdAt;
        $this->name = $name;
        $this->amount = "$" . $amount;
        $commission = number_format((float)$commission, 2, '.', '');
        $this->commission = "$" . $commission . " USD";
        $this->status = $status;
    }
}

/**
 * Class AffiliateResponse
 *
 * This class represents the response for an affiliate.
 *
 * @package Luckymedia\Api\Models
 */
class AffiliateResponse
{
    public $clicks;
    public $referrals;
    public $link;
    public $signups;
    public $conversionPercent;
    public $availableComissions;
    public $pendingCommissions;
    public $totalWithdrawn;

    /**
     * AffiliateResponse constructor.
     *
     * @param string $clicks The number of clicks.
     * @param array $signups The signups.
     * @param array $referrals The referrals.
     * @param string $widthDrawals The total withdrawals.
     * @param string $availableComissions The available commissions.
     * @param string $percentCommission The commission percentage.
     */
    public function __construct(string $link, string $clicks, $signups, $referrals, $widthDrawals, $availableComissions, $percentCommission)
    {
        $this->link = $link;
        $this->clicks = $clicks;
        $this->totalWithdrawn = floatval($widthDrawals);
        $this->availableComissions = floatval($availableComissions);
        $this->signups = count($signups);
        $this->pendingCommissions = 0;
        $this->referrals = [];

        foreach ($signups as $signup) {
            $service = Helpers\Whmcs::getService($signup->relid);
            $this->referrals[] = new Signup($service->regdate, $service->name, $service->amount . ' ' . $service->billingcycle, $service->amount * ($percentCommission / 100), $service->domainstatus);

            if ($signup->amount) {
                $this->pendingCommissions += $signup->amount;
            }
        }
        if($this->clicks > 0) {
            $this->conversionPercent = round((count($this->signups) / $this->clicks) * 100, 2);
        } else {
            $this->conversionPercent = 0;
        }

        $this->pendingCommissions = number_format((float)$this->pendingCommissions, 2, '.', '');
        $this->availableComissions = number_format((float)$this->availableComissions, 2, '.', '');
        $this->totalWithdrawn = number_format((float)$this->totalWithdrawn, 2, '.', '');
    }
}
