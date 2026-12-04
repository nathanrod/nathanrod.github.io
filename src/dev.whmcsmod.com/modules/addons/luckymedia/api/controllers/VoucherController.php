<?php

namespace Luckymedia\Api\Controllers;

use Psr\Http\Message\ServerRequestInterface;
use React\Http\Message\Response;
use Luckymedia\Api\Helpers;
use Luckymedia\Api\Models;

/**
 * Class VoucherController
 *
 * This controller handles voucher-related actions.
 *
 * @package Luckymedia\Api\Controllers
 */
class VoucherController
{
    /**
     * Handle the voucher validation and price calculation.
     *
     * @param ServerRequestInterface $request The server request.
     * @return Response The response indicating the result of the voucher validation and price calculation.
     */
    public function __invoke(ServerRequestInterface $request)
    {
        try {
            $data = json_decode((string) $request->getBody());
            if (!isset($data->voucher)) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "Missing voucher code"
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

            $response = Helpers\Whmcs::getPromoCode($data->voucher);

            $voucherResponse = new Models\VoucherResponse();

            if ($response['result'] == "success" && $response['totalresults'] > 0) {
                $price = 0;
                if (isset($data->domains)) {
                    $voucherResponse->domains = Helpers\Whmcs::getDomainsPrice($data->domains, $response['promotions']['promotion'][0]);
                }
                if (isset($data->products)) {
                    $voucherResponse->products = Helpers\Whmcs::getProductsPrice($data->products, $response['promotions']['promotion'][0]);
                }
                if (isset($data->addons)) {
                    $voucherResponse->addons = Helpers\Whmcs::getAddonsPrice($data->products, $data->addons, $response['promotions']['promotion'][0]);
                }

                foreach ($voucherResponse->domains as $domain) {
                    $voucherResponse->total += $domain->total;
                }

                foreach ($voucherResponse->products as $product) {
                    $voucherResponse->total += $product->total;
                }

                foreach ($voucherResponse->addons as $addon) {
                    $voucherResponse->total += $addon->total;
                }

                return Response::json(
                    [
                        'result' => 'success',
                        'message' => $voucherResponse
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
