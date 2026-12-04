<?php

namespace Luckymedia\Api\Controllers;

use Psr\Http\Message\ServerRequestInterface;
use React\Http\Message\Response;
use Luckymedia\Api\Helpers;
use Luckymedia\Api\Models;

class AffiliatesController
{
    public function __invoke(ServerRequestInterface $request)
    {

    }

    public static function getAffiliate(ServerRequestInterface $request)
    {
        try {
            $data = json_decode((string) $request->getBody());
            if(!isset($data->user_id)) {
                return Response::json(
                    [
                           'result' => 'error',
                           'message' => "Missing user_id"
                       ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }
            $affiliate = Helpers\Whmcs::getAffiliate($data->user_id);
            if($affiliate) {
                return Response::json(
                    [
                        'result' => 'success',
                        'message' => $affiliate
                    ]
                );
            } else {
                return Response::json(
                    [
                          'result' => 'error',
                          'message' => "Affiliate not found"
                      ]
                )->withStatus(Response::STATUS_NOT_FOUND);

            }
        } catch(\Exception $e) {
            return Response::json(
                [
                            'result' => 'error',
                            'message' => $e->getMessage()
                        ]
            )->withStatus(Response::STATUS_BAD_REQUEST);

        }

    }

    public static function withdraw(ServerRequestInterface $request)
    {
        try {
            $data = json_decode((string) $request->getBody());
            if(!isset($data->user_id)) {
                return Response::json(
                    [
                           'result' => 'error',
                           'message' => "Missing user_id"
                       ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }
            $response = Helpers\Whmcs::requestWithdrawal($data->user_id);
            if($response) {
                return Response::json(
                    [
                        'result' => "success",
                        'message' => "Withdrawal request completed successfully"
                    ]
                );
            } else {
                return Response::json(
                    [
                          'result' => 'error',
                          'message' => "Affiliate not found"
                      ]
                )->withStatus(Response::STATUS_NOT_FOUND);

            }
        } catch(\Exception $e) {
            return Response::json(
                [
                            'result' => 'error',
                            'message' => $e->getMessage()
                        ]
            )->withStatus(Response::STATUS_BAD_REQUEST);

        }

    }


}
