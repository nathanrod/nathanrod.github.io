<?php

namespace Luckymedia\Api\Helpers;

use Luckymedia\Api\Models;

/**
 * Class Whmcs
 *
 * This helper class provides various methods to interact with the WHMCS API.
 *
 * @package Luckymedia\Api\Helpers
 */
class Whmcs
{
    /**
     * Extracts the TLD extension from a given domain string.
     *
     * @param string $domain The domain string.
     * @return string The TLD extension.
     */
    public function getTldExtension(string $domain)
    {
        $parts = explode('.', $domain);
        return array_pop($parts);
    }


    /**
     * Return the promo code details.
     *
     * @param string $promoCode The promo code to look up.
     * @return array|string The promo code details or an error message.
     */
    public static function getPromoCode(string $promoCode)
    {
        try {
            $command = 'GetPromotions';
            $postData = [
                'code' => $promoCode
            ];
            return localAPI($command, $postData);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Returns the TLD price.
     *
     * @param string $tld The top-level domain.
     * @param string $type The type of domain action (default: 'domainregister').
     * @param string $period The registration period (default: '1').
     * @param string $idProtect The domain id protection value
     * @return int|string The TLD price or an error message.
     */
    public static function getDomainPrice(string $tld, string $type = 'domainregister', string $period = '1', string $idProtect = "")
    {
        try {
            $price = 0;
            switch ($period) {
                case '1':
                    $periodPrefix = 'msetupfee';
                    break;
                case '2':
                    $periodPrefix = 'qsetupfee';
                    break;
                case '3':
                    $periodPrefix = 'ssetupfee';
                    break;
                case '4':
                    $periodPrefix = 'asetupfee';
                    break;
                case '5':
                    $periodPrefix = 'bsetupfee';
                    break;
                case '6':
                    $periodPrefix = 'monthly';
                    break;
                case '7':
                    $periodPrefix = 'quarterly';
                    break;
                case '8':
                    $periodPrefix = 'semiannually';
                    break;
                case '9':
                    $periodPrefix = 'annually';
                    break;
                case '10':
                    $periodPrefix = 'biennially';
                    break;
                default:
                    $periodPrefix = 'msetupfee';
            }
            $pricing = \WHMCS\Database\Capsule::table("tbldomainpricing")->join("tblpricing", "tblpricing.relid", "=", "tbldomainpricing.id")
                ->where('extension', '.' . $tld)
                ->where('type', $type)
                ->where('currency', 1)
                ->first();
            if ($pricing) {
                $price = $pricing->{$periodPrefix};
            }
            if ($idProtect){
                $idProtectPrice =  \WHMCS\Database\Capsule::table("tblconfiguration")->where("setting","DomainIDProtection")->first();
                $price += $idProtectPrice->value;
            }
            return $price;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Return the product price details.
     *
     * @param string $productId The product ID.
     * @param string $cycle The billing cycle.
     * @return int|string The product price or an error message.
     */
    public static function getProductPrice(string $productId, string $cycle)
    {
        try {
            $price = 0;
            $pricing = \WHMCS\Database\Capsule::table("tblproducts")->join("tblpricing", "tblpricing.relid", "=", "tblproducts.id")
                ->where('tblpricing.type', 'product')
                ->where('tblproducts.id', $productId)
                ->where('currency', 1)
                ->first();
            if ($pricing) {
                $price = $pricing->{$cycle};
            }
            return $price;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Return the addon price details.
     *
     * @param string $addonId The addon ID.
     * @param string $cycle The billing cycle.
     * @return int|string The addon price or an error message.
     */
    public static function getAddonPrice(string $addonId, string $cycle)
    {
        try {
            $price = 0;
            $pricing = \WHMCS\Database\Capsule::table("tbladdons")->join("tblpricing", "tblpricing.relid", "=", "tbladdons.id")
                ->where('tblpricing.type', 'addon')
                ->where('tbladdons.id', $addonId)
                ->where('currency', 1)
                ->first();
            if ($pricing) {
                $price = $pricing->{$cycle};
            }
            return $price;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Calculate the total price of the domains based on the promo code discount.
     *
     * @param array $domains The list of domains.
     * @param array $promoCode The promo code details.
     * @return array|string The calculated prices or an error message.
     */
    public static function getDomainsPrice(array $domains, array $promoCode)
    {
        try {
            $response = [];
            $appliesTo = explode(',', $promoCode['appliesto']);
            foreach ($domains as $domain) {
                $discount = 0;
                $price = 0;
                $discountResponse = new Models\DiscountResponse();
                $discountResponse->item = $domain->name;
                $parsedDomain = explode('.', $domain->name);
                $tld = $parsedDomain[1];
                $price += self::getDomainPrice($tld, $domain->domaintype, $domain->reg_period, $domain->id_protect);
                foreach ($appliesTo as $apply) {
                    if ($apply == 'D.' . $tld) {
                        switch ($promoCode['type']) {
                            case "Percentage":
                                $discount = $price * ($promoCode["value"] / 100);
                                break;
                            case "Fixed Amount":
                                $discount = $promoCode["value"];
                                break;
                            case "Price Override":
                                $discount = $promoCode["value"];
                                break;
                        }
                    }
                    $discountResponse->value = $price;
                    $discountResponse->discount = $discount;
                    $discountResponse->total = $price - $discount;
                }
                $response[] = $discountResponse;
            }
            return $response;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Calculate the total price of the products based on the promo code discount.
     *
     * @param array $products The list of products.
     * @param array $promoCode The promo code details.
     * @return array|string The calculated prices or an error message.
     */
    public static function getProductsPrice(array $products, array $promoCode)
    {
        try {
            $response = [];
            $appliesTo = explode(',', $promoCode['appliesto']);
            foreach ($products as $product) {
                $discount = 0;
                $price = 0;
                $discountResponse = new Models\DiscountResponse();
                $discountResponse->item = $product->id;
                $price += self::getProductPrice($product->id, $product->cycle);
                foreach ($appliesTo as $apply) {
                    if ($apply == $product->id) {
                        switch ($promoCode['type']) {
                            case "Percentage":
                                $discount = $price * ($promoCode["value"] / 100);
                                break;
                            case "Fixed Amount":
                                $discount = $promoCode["value"];
                                break;
                            case "Price Override":
                                $discount = $promoCode["value"];
                                break;
                        }
                    }
                    $discountResponse->value = $price;
                    $discountResponse->discount = $discount;
                    $discountResponse->total = $price - $discount;
                }
                $response[] = $discountResponse;
            }

            return $response;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Calculate the total price of the addons based on the promo code discount.
     *
     * @param array $products The list of products.
     * @param array $addons The list of addons.
     * @param array $promoCode The promo code details.
     * @return array|string The calculated prices or an error message.
     */
    public static function getAddonsPrice(array $products, array $addons, array $promoCode)
    {
        try {
            $response = [];
            $appliesTo = explode(',', $promoCode['appliesto']);
            foreach ($addons as $k => $addon) {
                foreach ($addon->id as $kk => $v) {
                    $discount = 0;
                    $price = 0;
                    $discountResponse = new Models\DiscountResponse();
                    $discountResponse->item = $v;
                    $price += self::getAddonPrice($v, $products[$k]->cycle);
                    foreach ($appliesTo as $apply) {
                        if ($apply == 'A' . $v) {
                            switch ($promoCode['type']) {
                                case "Percentage":
                                    $discount = $price * ($promoCode["value"] / 100);
                                    break;
                                case "Fixed Amount":
                                    $discount = $promoCode["value"];
                                    break;
                                case "Price Override":
                                    $discount = $promoCode["value"];
                                    break;
                            }
                        }
                        $discountResponse->value = $price;
                        $discountResponse->discount = $discount;
                        $discountResponse->total = $price - $discount;
                    }
                    $response[] = $discountResponse;
                }
            }

            return $response;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Return the list of available product upgrades.
     *
     * @param string $productId The product ID.
     * @return array|string The list of available upgrades or an error message.
     */
    public static function getProductUpgrades(string $productId)
    {
        try {
            $products = [];
            $upgrades = \WHMCS\Database\Capsule::table("tblproduct_upgrade_products")
                ->join("tblproducts", "tblproducts.id", "=", "tblproduct_upgrade_products.product_id")
                ->where('product_id', $productId)
                ->select("tblproduct_upgrade_products.*")
                ->get();
            foreach ($upgrades as $upgrade) {
                $product = \WHMCS\Database\Capsule::table("tblproducts")
                    ->leftjoin("tblpricing", "tblpricing.relid", "=", "tblproducts.id")
                    ->where("tblproducts.id", $upgrade->upgrade_product_id)
                    ->select("tblproducts.*", "tblpricing.*")
                    ->first();
                $products[] = $product;
            }
            return $products;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }


    /**
     * Upgrade a service.
     *
     * @param string $productId The new product ID.
     * @param string $serviceId The service ID.
     * @param string $billingCycle The billing cycle.
     * @return array The result of the upgrade operation.
     */
    public static function upgradeProduct(string $productId, string $serviceId, string $billingCycle)
    {
        try {
            $command = 'UpgradeProduct';
            $postData = [
                'serviceid' => $serviceId,
                'newproductbillingcycle' => $billingCycle,
                'type' => "product",
                'newproductid' => $productId,
                'paymentmethod' => self::getDefaultPaymentGateway($serviceId)
            ];
            $results = localAPI($command, $postData);
            return $results;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Return the service default payment gateway details.
     *
     * @param string $serviceId The service ID.
     * @return string The default payment gateway.
     */
    public static function getDefaultPaymentGateway(string $serviceId)
    {
        try {
            $service = \WHMCS\Database\Capsule::table("tblhosting")->where("id", $serviceId)->first();
            $client = \WHMCS\Database\Capsule::table("tblclients")->where("id", $service->userid)->first();
            return $client->defaultgateway;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Return the user default payment gateway details.
     *
     * @param string $userId The user ID.
     * @return string The default payment gateway.
     */
    public static function getDefaultPaymentGatewayByUser(string $userId)
    {
        try {
            $client = \WHMCS\Database\Capsule::table("tblclients")->where("id", $userId)->first();
            return $client->defaultgateway;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Return the affiliate details.
     *
     * @param string $userId The user ID.
     * @return Models\AffiliateResponse|null The affiliate details or null if not found.
     */
    public static function getAffiliate(string $userId)
    {
        try {
            $affiliate = \WHMCS\Database\Capsule::table("tblaffiliates")->where("clientid", $userId)->first();
            if (!$affiliate) {
                return null;
            }
            $settings = \WHMCS\Database\Capsule::table("tblconfiguration")->where("setting", "SystemURL")->first();
            $clicks = \WHMCS\Database\Capsule::table("tblaffiliates_hits")->where("affiliate_id", $affiliate->id)->count();
            $signups = \WHMCS\Database\Capsule::table("tblaffiliatesaccounts")
                ->leftjoin("tblaffiliatespending", "tblaffiliatespending.affaccid", "tblaffiliatesaccounts.id")
                ->where("affiliateid", $affiliate->id)
                ->select("tblaffiliatesaccounts.*", "tblaffiliatespending.amount")
                ->get();
            $referrals = \WHMCS\Database\Capsule::table("tblaffiliates_referrers")
                ->where("affiliate_id", $affiliate->id)
                ->where('referrer', "!=", "")->get();
            $percentCommision = \WHMCS\Database\Capsule::table("tblconfiguration")->where("setting", "AffiliateEarningPercent")->first();
            $affiliateLink = $settings->value . "aff.php?aff=" . $affiliate->id;
            return new Models\AffiliateResponse($affiliateLink, $clicks, $signups, $referrals, $affiliate->withdrawn, $affiliate->balance, $percentCommision->value);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Return the service details.
     *
     * @param string $serviceId The service ID.
     * @return object The service details.
     */
    public static function getService(string $serviceId)
    {
        try {
            return \WHMCS\Database\Capsule::table("tblhosting")
                ->join("tblproducts", "tblproducts.id", "=", "tblhosting.packageid")
                ->where("tblhosting.id", $serviceId)
                ->select("tblhosting.*", "tblproducts.name")->first();
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Create an affiliate withdrawal request.
     *
     * @param string $userId The user ID.
     * @return object|null The affiliate details or null if not found.
     */
    public static function requestWithdrawal(string $userId)
    {
        try {
            $affiliate = \WHMCS\Database\Capsule::table("tblaffiliates")->where("clientid", $userId)->first();
            if (!$affiliate) {
                return null;
            }
            $settings = \WHMCS\Database\Capsule::table("tblconfiguration")->where("setting", "AffiliateDepartment")->first();
            $subject = "Affiliate Withdrawal Request";
            $body = "Affiliate Account Withdrawal Request.  Details below:\n\nClient ID: " . $userId . "\nAffiliate ID: " . $affiliate->id . "\nBalance: " . $affiliate->balance;
            self::openTicket($userId, $settings->value, $subject, $body);
            $response = run_hook("AffiliateWithdrawalRequest", array("affiliateId" => $affiliate->id, "userId" => $userId, "contactId" => $userId, "balance" => $affiliate->balance));
            return $affiliate;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Open a WHMCS ticket.
     *
     * @param string $userId The user ID.
     * @param string $deptId The department ID.
     * @param string $subject The ticket subject.
     * @param string $message The ticket message.
     * @return array The result of the ticket creation.
     */
    public static function openTicket(string $userId, string $deptId, string $subject, string $message)
    {
        try {
            $command = 'OpenTicket';
            $postData = [
                'deptid' => $deptId,
                'subject' => $subject,
                'message' => $message,
                'clientid' => $userId,
                'priority' => 'Medium',
                'markdown' => true,
            ];
            return localAPI($command, $postData);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Return the list of mass invoices.
     *
     * @param string $userId The user ID.
     * @return array The list of mass invoices.
     */
    public static function getMasspayInvoices(string $userId)
    {
        return \WHMCS\Database\Capsule::table("tblinvoiceitems")->where('type', 'Invoice')->where('userid', $userId)->get();
    }

    /**
     * Return the list of user invoices.
     *
     * @param string $userId The user ID.
     * @return array The list of user invoices.
     */
    public static function getInvoicesByUserId(string $userId)
    {
        return \WHMCS\Database\Capsule::table("tblinvoices")->where('userid', $userId)->where('status', 'Unpaid')->get();
    }

    public static function deleteMasspayInvoicesByUserId(string $userId)
    {
        try {
            $invoices = self::getMasspayInvoices($userId);
            foreach($invoices as $invoice) {
                \WHMCS\Database\Capsule::table("tblinvoiceitems")->where('invoiceid', $invoice->id)->where('userid', $userId)->delete();
                \WHMCS\Database\Capsule::table("tblinvoices")->where('id', $invoice->invoiceid)->where('userid', $userId)->delete();
            }
        } catch(\Exception $e) {
            return $e->getMessage();
        }

    }

    /**
        * Create a WHMCS invoice
        *
        * @param
        * string $userId
        *
        * @return array
        */
    public static function createInvoice($userId)
    {
        try {

            $command = 'CreateInvoice';
            $postData = [
                'userid' => $userId,
                'sendinvoice' => false,
                'paymentmethod' => self::getDefaultPaymentGatewayByUser($userId)
            ];
            return  localAPI($command, $postData);
        } catch(\Exception $e) {
            return $e->getMessage();
        }

    }

    /**
        * Create a masspay invoice
        *
        * @param
        * string $userId
        *
        * @return array
        */
    public static function generateMasspayInvoice(string $userId)
    {
        try {
            self::deleteMasspayInvoicesByUserId($userId);
            $invoices = self::getInvoicesByUserId($userId);
            if(!$invoices) {
                return null;
            }
            $newInvoice = self::createInvoice($userId);
            $amount = 0;
            if($newInvoice['result'] == 'success') {
                $invoiceId = $newInvoice['invoiceid'];
                foreach($invoices as $invoice) {
                    \WHMCS\Database\Capsule::table("tblinvoiceitems")->insertGetId([
                        "invoiceid" => $invoiceId,
                        "userid" => $userId,
                        "type" => "Invoice",
                        "relid" => $invoice->id,
                        "description" => "Invoice #" . $invoice->id,
                        "amount" => $invoice->total,
                        "paymentmethod" => $invoice->paymentmethod
                    ]);
                    $amount +=  $invoice->total;
                }
            }
            \WHMCS\Database\Capsule::table("tblinvoices")->where('id', $invoiceId)->update(['total' => $amount]);
            $newInvoice->total = $amount;
            return $newInvoice;
        } catch(\Exception $e) {
            return $e->getMessage();
        }

    }

    /**
        * Add an order
        *
        * @param
        * string $userId
        * array $domains
        * array $domainTypes
        * array $domainPeriods
        * array $idProtection
        * array $products
        * array $addons
        * array $billingCycles
        * string $paymentMethod
        * string $promoCode
        * array $eppCode
        * array $nameservers
        * array $dnsManagement
        * string $affiliateID
        * string $clientIp
        * @return array
     */

    public static function addOrder(string $userId, array $domains, array $domainTypes, array $domainPeriods, array $idProtection, array $products, array $addons, array $billingCycles, string $paymentMethod, string $promoCode = '', array $eppCode = [], array $nameservers = [], array $dnsManagement = [], string $affiliateID = "", string $clientIp = "")
    {
        try {
            $addonList = [];
            foreach($addons as $addon) {
                $addonList[] = implode(",", $addon[0]);
            }
            $command = 'AddOrder';
            $postData = [
                'clientid' => $userId,
                'pid' => $products,
                'domain' => $domains,
                'idprotection' => $idProtection,
                'billingcycle' => $billingCycles,
                'addons' => $addonList,
                'domaintype' => $domainTypes,
                'regperiod' => $domainPeriods,
                'eppcode' => $eppCode,
                'paymentmethod' =>  $paymentMethod,
                'dnsmanagement' => $dnsManagement,
                'promocode' => $promoCode
            ];
            if( $affiliateID ){
                $postData["affid"] = $affiliateID;
            }

            if( $clientIp ){
                $postData["clientip"] =  $clientIp;
            }

            foreach($nameservers as $k => $nameserver) {
                $postData["nameserver" . ($k + 1)] = $nameserver;

            }
            return localAPI($command, $postData);
        } catch(\Exception $e) {
            return $e->getMessage();
        }

    }

    /**
         * Capture a credit card payment
         *
         * @param
         * string $invoiceId
         *
         * @return array
         */

    public static function capturePayment(string $invoiceId, bool $applyCredits)
    {
        try {
            if($applyCredits) {
                self::applyInvoiceCredit($invoiceId);
            }
            $command = 'CapturePayment';
            $postData = [
                'invoiceid' => $invoiceId,
            ];
            return localAPI($command, $postData);
        } catch(\Exception $e) {
            return $e->getMessage();
        }

    }

    /**
         * Accept an order
         *
         * @param
         * string $orderId
         *
         * @return array
         */

    public static function acceptOrder($orderId)
    {
        try {
            $command = 'AcceptOrder';
            $postData = [
                'orderid' => $orderId,
                'autosetup' => true,
                'sendemail' => true,
            ];
            return  localAPI($command, $postData);
        } catch(\Exception $e) {
            return $e->getMessage();
        }

    }


    /**
         * Return the addon settings
         *
         *
         * @return array
         */

    public static function getAddonSettings()
    {
        try {
            $settings = \WHMCS\Database\Capsule::table('tbladdonmodules')->where('module', 'luckymedia')->get();
            $vars = [];
            foreach($settings as $setting) {
                $vars[$setting->setting] = $setting->value;
                ${$setting->setting} = $setting->value;
            }
            return $vars;
        } catch(\Exception $e) {
            return $e->getMessage();
        }

    }

    /**
         * Return the ticket details
         *
         * @param
         * string $userId
         * string $ticketId
         *
         * @return array
         */


    public static function getTicket(string $userId, string $ticketId)
    {
        return \WHMCS\Database\Capsule::table('tbltickets')->where('userid', $userId)->where('id', $ticketId)->first();
    }

    /**
          * Add a reply to a ticket
          *
          * @param
          * string $clientId
          * string $ticketId
          * array $attachment
          *
          * @return array
          */


    public static function addTicketReply(string $clientId, string $ticketId, string $message, array $attachment, bool $markdown = true)
    {
        try {
            $data = [];
            foreach($_FILES as $attachment) {
                $data[] = [
                    "name" => $attachment["name"],
                    "data" => base64_encode(file_get_contents($attachment["tmp_name"]))
                ];
            }
            $command = 'AddTicketReply';
            $postData = [
                'ticketid' => $ticketId,
                'message' => 'API attachment',
                'clientid' => $clientId,
                'message' => $message,
                'markdown' => $markdown,
                'attachments' => base64_encode(json_encode($data)),
            ];
            return localAPI($command, $postData);

        } catch(\Exception $e) {
            return $e->getMessage();
        }

    }

    /**
    * Open a ticket
    *
    * @param
    * string $clientId
    * string $departmentId
    * string $subject
    * string $message
    * string $priority
    * string $serviceId
    * string $domainId
    * string $markdown
    * array $attachment
    *
    * @return array
    */


    public static function openTicketWithAttachment(string $clientId, string $departmentId, string $subject, string $message, string $priority = 'Low', int $serviceId = 0, int $domainId = 0, bool $markdown = true, array $attachment = [])
    {
        try {
            $data = [];
            foreach($_FILES as $attachment) {
                $data[] = [
                    "name" => $attachment["name"],
                    "data" => base64_encode(file_get_contents($attachment["tmp_name"]))
                ];
            }
            $command = "OpenTicket";
            $postData = [
                'deptid' => $departmentId,
                'subject' => $subject,
                'message' => $message,
                'priority' => $priority,
                'clientid' => $clientId,
                'markdown' => $markdown,
                'attachments' => base64_encode(json_encode($data)),
            ];
            if( $serviceId ){
                $postData["serviceid"] = $serviceId;
            }

            if( $domainId ){
                $postData["domainid"] = $domainId;
            }

            return localAPI($command, $postData);

        } catch(\Exception $e) {
            return $e->getMessage();
        }

    }



    /**
          * Return a ticket attachment
          *
          * @param
          * string $clientId
          * string $ticketId
          *
          * @return array
          */


    public static function getTicketAttachments(string $clientId, string $ticketId)
    {
        try {
            $reply =  \WHMCS\Database\Capsule::table('tblticketreplies')->where('userid', $clientId)->where('tid', $ticketId)->orderBy('id', 'desc')->first();
            if($reply) {
                $command = 'GetTicketAttachment';
                $postData = [
                    'relatedid' => $reply->id,
                    'type' => 'reply',
                    'index' => '0',
                ];
                return localAPI($command, $postData);
            }
        } catch(\Exception $e) {
            return $e->getMessage();
        }

    }

    /**
          * Return the customer services
          *
          * @param
          * string $userId
          * string $status
          *
          * @return array
          */

    public static function getServices(string $userId, string $status = 'Active')
    {
        return  \WHMCS\Database\Capsule::table('tblhosting')->where('userid', $userId)->where('domainstatus', $status)->get();
    }

    /**
          * Run a custom module action
          *
          * @param
          * string $serviceId
          * string $funcName
          *
          * @return array
          */

    public static function runModuleCustom(string $serviceId, string $funcName)
    {
        try {
            $command = 'ModuleCustom';
            $postData = [
                'serviceid' => $serviceId,
                'func_name' => $funcName,
            ];
            $results = localAPI($command, $postData);
            return $results;
        } catch(\Exception $e) {
            return $e->getMessage();
        }

    }

    /**
          * Return the server details
          *
          * @param
          * string $serverId
          *
          * @return array
          */

    public static function getServer(string $serverId)
    {
        return  \WHMCS\Database\Capsule::table('tblservers')->where("id", $serverId)->first();
    }

    /**
          * Set the default credit card
          *
          * @param
          * string $userId
          * string $ticketId
          *
          * @return array
          */

    public static function setDefaultCreditCard(string $userId, string $paymentMethodId)
    {
        try {
            $creditCard = \WHMCS\Database\Capsule::table("tblcreditcards")
            ->where("pay_method_id", $paymentMethodId)->first();
            $paymentMethod =  \WHMCS\Database\Capsule::table('tblpaymethods')
            ->where("userid", $userId)->where("payment_id", $creditCard->id)->first();
            if(!$paymentMethod) {
                throw new  \Exception("Payment method for customer id not found");
            }
            \WHMCS\Database\Capsule::table('tblpaymethods')->where("userid", $userId)->update(
                [
                    "order_preference" => 0
                ]
            );
            \WHMCS\Database\Capsule::table('tblpaymethods')->where("userid", $userId)
            ->where("payment_id", $creditCard->id)
            ->update(
                [
                     "order_preference" => 1
                 ]
            );

        } catch(\Exception $e) {
            return $e->getMessage();
        }

    }

    /**
    * Apply credit to invoice
    *
    * @param
    * string $invoiceId
    *
    * @return array
    */


    public static function applyInvoiceCredit(string $invoiceId)
    {
        try {

            $invoice = \WHMCS\Database\Capsule::table("tblinvoices")
            ->where("id", $invoiceId)->first();
            if($invoice) {
                $user = \WHMCS\Database\Capsule::table("tblclients")
                ->where("id", $invoice->userid)->first();
                $command = 'ApplyCredit';
                $postData = [
                'invoiceid' => $invoiceId,
                'amount' => $user->credit,
             ];

                $results = localAPI($command, $postData);
                return $results;
            }
        } catch(\Exception $e) {
            return $e->getMessage();
        }

    }

}
