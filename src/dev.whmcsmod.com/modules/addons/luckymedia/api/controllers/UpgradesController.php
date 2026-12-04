<?php

namespace Luckymedia\Api\Controllers;

use Psr\Http\Message\ServerRequestInterface;
use React\Http\Message\Response;
use Luckymedia\Api\Helpers;
use Luckymedia\Api\Models;

/**
 * Class UpgradesController
 *
 * This controller handles product upgrade-related actions.
 *
 * @package Luckymedia\Api\Controllers
 */
class UpgradesController
{
    /**
     * Get available upgrades for a product.
     *
     * @param ServerRequestInterface $request The server request.
     * @return Response The response containing the available upgrades or an error message.
     */
    public static function getUpgrades(ServerRequestInterface $request)
    {
        try {
            $data = json_decode((string) $request->getBody());
            $upgrades = Helpers\Whmcs::getProductUpgrades($data->pid);
            if ($upgrades) {
                $response = new Models\UpgradesResponse($upgrades);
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
                        'message' => "No upgrades found"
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

    /**
     * Upgrade a product.
     *
     * @param ServerRequestInterface $request The server request.
     * @return Response The response indicating the result of the upgrade operation.
     */
    public static function upgrade(ServerRequestInterface $request)
    {
        try {
            $data = json_decode((string) $request->getBody());
            if (!isset($data->new_product_id) || !isset($data->service_id) || !isset($data->billing_cycle)) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "Missing product_id, service_id, or billing_cycle"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }
            $upgrade = Helpers\Whmcs::upgradeProduct($data->new_product_id, $data->service_id, $data->billing_cycle);
            if ($upgrade["result"] != "error") {
                return Response::json(
                    [
                        'result' => 'success',
                        'message' => $upgrade
                    ]
                );
            } else {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => $upgrade["message"]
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
