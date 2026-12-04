<?php

namespace Luckymedia\Api\Controllers;

use Psr\Http\Message\ServerRequestInterface;
use React\Http\Message\Response;
use Luckymedia\Api\Helpers;
use Luckymedia\Api\Models;
use Luckymedia\Api\Libs;

/**
 * Class TicketsController
 *
 * This controller handles ticket-related actions.
 *
 * @package Luckymedia\Api\Controllers
 */
class TicketsController
{
    /**
     * Attach a file to a ticket.
     *
     * @param ServerRequestInterface $request The server request.
     * @return Response The response indicating the result of the file attachment.
     */
    public static function attachFile(ServerRequestInterface $request)
    {
        try {
            if (!isset($_POST['ticket_id']) || !isset($_POST['user_id']) || !isset($_FILES['file'])) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "Missing ticket_id, user_id, or file"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }

            $userId = filter_var($_POST['user_id'], FILTER_SANITIZE_STRING);
            $ticketId = filter_var($_POST['ticket_id'], FILTER_SANITIZE_STRING);
            $message = filter_var($_POST['message'], FILTER_SANITIZE_STRING);
            $markdown = filter_var($_POST['markdown'], FILTER_SANITIZE_STRING);
            $markdown = filter_var($markdown, FILTER_VALIDATE_BOOLEAN);

            $ticket = Helpers\Whmcs::getTicket($userId, $ticketId);
            if (!$ticket) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "Ticket not found"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }

            $result = Helpers\Whmcs::addTicketReply($userId, $ticketId, $message, $_FILES, $markdown);
            if ($result['result'] == 'success') {
                $attachment = Helpers\Whmcs::getTicketAttachments($userId, $ticketId);
                return Response::json(
                    [
                        'result' => 'success',
                        'message' => 'Files uploaded successfully'
                    ]
                );
            } else {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => $result["message"]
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

    /**
    * Open a new ticket with an attachment.
    *
    * @param ServerRequestInterface $request The server request.
    * @return Response The response indicating the result of the file attachment.
    */
    public static function openTicket(ServerRequestInterface $request)
    {
        try {
            if (!isset($_POST['user_id']) || !isset($_FILES['file']) || !isset($_POST['department']) || !isset($_POST['subject']) || !isset($_POST['message'])) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "Missing user_id, or file"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }


            $userId = filter_var($_POST['user_id'], FILTER_SANITIZE_STRING);
            $departmentId = filter_var($_POST['department'], FILTER_SANITIZE_STRING);
            $subject = filter_var($_POST['subject'], FILTER_SANITIZE_STRING);
            $message = filter_var($_POST['message'], FILTER_SANITIZE_STRING);
            $prority = filter_var($_POST['priority'], FILTER_SANITIZE_STRING);
            $serviceId = intval(filter_var($_POST['service_id'], FILTER_SANITIZE_STRING));
            $domainId = intval(filter_var($_POST['domain_id'], FILTER_SANITIZE_STRING));
            $markdown = filter_var($_POST['markdown'], FILTER_SANITIZE_STRING);
            $markdown = filter_var($markdown, FILTER_VALIDATE_BOOLEAN);
            $result = Helpers\Whmcs::openTicketWithAttachment($userId, $departmentId, $subject, $message, $prority, $serviceId, $domainId, $markdown, $_FILES);
            if ($result['result'] == 'success') {
                return Response::json(
                    [
                        'result' => 'success',
                        'message' => 'Ticket created successfully'
                    ]
                );
            } else {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => $result["message"]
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
