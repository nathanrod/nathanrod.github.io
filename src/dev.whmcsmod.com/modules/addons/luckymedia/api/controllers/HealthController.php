<?php

namespace Luckymedia\Api\Controllers;

use React\Http\Message\Response;

/**
 * Class HealthController
 *
 * This controller handles the health check endpoint.
 *
 * @package Luckymedia\Api\Controllers
 */
class HealthController
{
    /**
     * Health check endpoint.
     *
     * This method returns a JSON response indicating the health status of the service.
     *
     * @return Response|string The response indicating the health status or an error message.
     */
    public function __invoke()
    {
        try {
            return Response::json(
                [
                    'message' => "ok"
                ]
            );
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
