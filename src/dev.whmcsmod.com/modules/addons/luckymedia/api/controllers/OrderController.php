<?php

namespace Luckymedia\Api\Controllers;

use Psr\Http\Message\ServerRequestInterface;
use React\Http\Message\Response;
use Luckymedia\Api\Helpers;
use Luckymedia\Api\Models;

class OrderController
{

    /**
     * Process an order request.
     *
     * @param ServerRequestInterface $request The server request.
     * @return Response The response indicating the result of the order processing.
     */
    public static function process(ServerRequestInterface $request)
    {
        try {
            $data = json_decode((string) $request->getBody());
            if (!isset($data->user_id)) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "Missing user_id"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }

            if (!isset($data->payment_method)) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "Missing payment_method"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }

            if (!isset($data->domains) && !isset($data->products) && !isset($data->addons)) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "At least one domain, product, or addon required"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }

            foreach( $data->domains as $d ){
                if(!in_array($d->domaintype,["register","transfer"])){
                    return Response::json(
                     [
                         'result' => 'error',
                         'message' => "Domain {$d->name} has an invalid domaintype value"
                     ]
                 )->withStatus(Response::STATUS_BAD_REQUEST);
                }
            
            }

            if (isset($data->calconly) && $data->calconly) {
                return self::calculate($request);
            } else {
                if (isset($data->payment_method_id)) {
                    $error = Helpers\Whmcs::setDefaultCreditCard($data->user_id, $data->payment_method_id);
                    if ($error) {
                        throw new \Exception($error);
                    }
                }

                $domains = [];
                $domainTypes = [];
                $domainPeriods = [];
                $products = [];
                $billingCycles = [];
                $addons = [];
                $idProtection = [];
                $eppCode = [];
                $nameservers = isset($data->nameservers) ? $data->nameservers : [];
                $applyCredits = $data->apply_credit;
                $dnsManagement = [];

                foreach ($data->domains as $domain) {
                    $domains[] = $domain->name;
                    $domainTypes[] = $domain->domaintype;
                    $domainPeriods[] = $domain->reg_period;
                    $idProtection[] = $domain->id_protect ? $domain->id_protect : false;
                    $eppCode[] = $domain->eppcode ? $domain->eppcode : '';
                    $dnsManagement[] = $domain->dnsmanagement;
                }

                foreach ($data->products as $product) {
                    $products[] = $product->id;
                    $billingCycles[] = $product->cycle;
                }

                foreach ($data->addons as $addon) {
                    $addons[] = [$addon->id, $addon->cycle];
                }
                $promoCode = $data->voucher ? $data->voucher : '';
                $response = Helpers\Whmcs::addOrder($data->user_id, $domains, $domainTypes, $domainPeriods, $idProtection, $products, $addons, $billingCycles, $data->payment_method, $promoCode, $eppCode, $nameservers, $dnsManagement, $data->affid, $data->clientip);

                if ($response['result'] == 'success') {
                    $captureResponse = Helpers\Whmcs::capturePayment($response['invoiceid'], $applyCredits);
                    if ($captureResponse['result'] == 'success') {
                        Helpers\Whmcs::acceptOrder($response['orderid']);
                        return Response::json(
                            [
                                'result' => 'success',
                                'message' => $response
                            ]
                        );
                    } else {
                        return Response::json(
                            [
                                'result' => 'error',
                                'message' => $captureResponse['message']
                            ]
                        );
                    }
                }
            }
        } catch (\Exception $e) {
            return Response::json(
                [
                    'result' => 'error',
                    'message' => $e->getMessage()
                ]
            )->withStatus(Response::STATUS_BAD_REQUEST);
        }
    }

    /**
     * Calculate the price of an order without processing it.
     *
     * @param ServerRequestInterface $request The server request.
     * @return Response The response indicating the calculated price or error message.
     */
    public static function calculate(ServerRequestInterface $request)
    {
        try {
            $data = json_decode((string) $request->getBody());

            if (!isset($data->domains) && !isset($data->products) && !isset($data->addons)) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "At least one domain, product, or addon required"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }

            $response = Helpers\Whmcs::getPromoCode($data->voucher);
            $orderResponse = new Models\OrderResponse();

            if ($response['result'] == "success" && $response['totalresults'] > 0) {
                $price = 0;
                if (isset($data->domains)) {
                    $orderResponse->domains = Helpers\Whmcs::getDomainsPrice($data->domains, $response['promotions']['promotion'][0]);
                }
                if (isset($data->products)) {
                    $orderResponse->products = Helpers\Whmcs::getProductsPrice($data->products, $response['promotions']['promotion'][0]);
                }
                if (isset($data->addons)) {
                    $orderResponse->addons = Helpers\Whmcs::getAddonsPrice($data->products, $data->addons, $response['promotions']['promotion'][0]);
                }

                foreach ($orderResponse->domains as $domain) {
                    $orderResponse->total += $domain->total;
                }

                foreach ($orderResponse->products as $product) {
                    $orderResponse->total += $product->total;
                }

                foreach ($orderResponse->addons as $addon) {
                    $orderResponse->total += $addon->total;
                }
                return Response::json(
                    [
                        'result' => 'success',
                        'message' => $orderResponse
                    ]
                );
            } else {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "Not found"
                    ]
                )->withStatus(Response::STATUS_NOT_FOUND);
            }
        } catch (\Exception $e) {
            return Response::json(
                [
                    'result' => 'error',
                    'message' => $e->getMessage()
                ]
            )->withStatus(Response::STATUS_BAD_REQUEST);
        }
    }
}
