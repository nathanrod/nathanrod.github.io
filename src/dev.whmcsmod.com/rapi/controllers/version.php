<?php

namespace Rapi;

class VersionController
{
    /**
     * Get the version of the application.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response
     * @param array $args
     * @return \Slim\Http\Response
     */
    public static function version(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        try {
            $data = ['response' => 'success', 'message' => '0.1'];
            return $response->withJson($data);
        } catch (\Exception $e) {
            $errorData = ['response' => 'error', 'message' => $e->getMessage()];
            return $response->withJson($errorData, 500);
        }
    }
}