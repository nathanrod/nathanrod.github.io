<?php

namespace Luckymedia\Api\Controllers;

use Psr\Http\Message\ServerRequestInterface;
use React\Http\Message\Response;
use Luckymedia\Api\Helpers;
use Luckymedia\Api\Models;
use Luckymedia\Api\Libs;

class DomainsController
{
    public const DOMAIN_AVAILABLE = "Congrats! Your domain is available!";
    public const DOMAIN_TAKEN = "Unfortunately, this domain is not available! But wait! Check out this collection of suggested domains you may like, or search for a different domain name!";

    /**
     * Check domain availability and provide suggestions.
     *
     * @param ServerRequestInterface $request The server request.
     * @return Response The response with domain availability and suggestions or error message.
     */
    public static function check(ServerRequestInterface $request)
    {
        try {
            $data = json_decode((string) $request->getBody());
            if (!isset($data->name)) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "Missing domain name"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }

            $tld =  Helpers\Whmcs::getTldExtension($data->name);
            $isAllowedDomain =  Helpers\Whmcs::getDomainPrice($tld);
            if(!$isAllowedDomain) {
                return Response::json(
                    [
                         'result' => 'error',
                         'message' => "TLD extension not supported"
                     ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }
            $settings = Helpers\Whmcs::getAddonSettings();
            $testMode = $settings['testMode'] == 'on' ? true : false;
            $enomClient = new Libs\Enom($settings['resellerId'], $settings['resellerPassword'], $testMode);
            $result = $enomClient->checkDomain($data->name);
            if (isset($result->errors)) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => $result->errors
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }
            if ($result) {
                $suggestions = $enomClient->getSuggestions($data->name);
                $suggestions = (array)$suggestions->DomainSuggestions->Domain;
                unset($suggestions['@attributes']);
                $suggestedDomainsAvailable = [];
                foreach ($suggestions as $k => $v) {
                    $price = $enomClient->getDomainPrice($v);
                    if ($price) {
                        $domain = new  Models\Domain($v, $price);
                        $suggestedDomainsAvailable[] = $domain;
                    }
                }
                $response = new Models\DomainsResponse($result);
                $price = $enomClient->getDomainPrice($data->name);
                $response->name = $data->name;
                $response->suggestions = $suggestedDomainsAvailable;
                $response->price = $price;
                $response->message = $response->isAvailable ? self::DOMAIN_AVAILABLE : self::DOMAIN_TAKEN;

                return Response::json(
                    [
                        'result' => 'success',
                        'message' => $response
                    ]
                );
            } else {
                return Respone::json(
                    [
                        'result' => 'error',
                        'message' => "Unknown internal error"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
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
