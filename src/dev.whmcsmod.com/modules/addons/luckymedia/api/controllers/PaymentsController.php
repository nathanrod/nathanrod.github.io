<?php

namespace Luckymedia\Api\Controllers;

use Psr\Http\Message\ServerRequestInterface;
use React\Http\Message\Response;
use Luckymedia\Api\Helpers;
use Luckymedia\Api\Models;

/**
 * Class PaymentsController
 *
 * This controller handles payment-related actions.
 *
 * @package Luckymedia\Api\Controllers
 */
class PaymentsController
{
    /**
     * Generate a mass payment invoice for a user.
     *
     * @param ServerRequestInterface $request The server request.
     * @return Response The response indicating the result of the mass payment generation.
     */
    public static function massPayment(ServerRequestInterface $request)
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
            $response = Helpers\Whmcs::generateMasspayInvoice($data->user_id);
            if ($response) {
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
                        'message' => "No pending invoices found"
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
