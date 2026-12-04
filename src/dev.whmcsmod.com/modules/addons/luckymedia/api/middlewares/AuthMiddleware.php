<?php

namespace Luckymedia\Api\Middlewares;

use Psr\Http\Message\ServerRequestInterface;

/**
 * Class AuthMiddleware
 *
 * This middleware handles authentication for incoming requests.
 *
 * @package Luckymedia\Api\Middlewares
 */
class AuthMiddleware
{
    /**
     * Invoke the middleware.
     *
     * @param ServerRequestInterface $request The server request.
     * @param callable $next The next middleware or request handler.
     * @return \Psr\Http\Message\ResponseInterface The response.
     */
    public function __invoke(ServerRequestInterface $request, callable $next)
    {
        /*
        if(!isset($_SESSION['uid'])) {
            return \React\Http\Message\Response::json(
                ["error" => "Forbidden"]
            )->withStatus(\React\Http\Message\Response::STATUS_FORBIDDEN);
        }
         */
        $response = $next($request);
        return $response;
    }
}
