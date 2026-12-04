<?php

namespace Luckymedia\Api\Controllers;

use Psr\Http\Message\ServerRequestInterface;
use React\Http\Message\Response;
use Luckymedia\Api\Helpers;
use Luckymedia\Api\Models;
use Luckymedia\Api\Libs;

/**
 * Class SecureNoteController
 *
 * This controller handles secure note-related actions.
 *
 * @package Luckymedia\Api\Controllers
 */
class SecureNoteController
{
    /**
     * Save a secure note for a ticket.
     *
     * @param ServerRequestInterface $request The server request.
     * @return Response The response indicating the result of the save operation.
     */
    public static function saveNote(ServerRequestInterface $request)
    {
        try {
            $data = json_decode((string) $request->getBody());
            if (!isset($data->ticket_id) || !isset($data->note) || !isset($data->user_id)) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "Missing ticket_id or note"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }
            $ticket = Helpers\Whmcs::getTicket($data->user_id, $data->ticket_id);
            if (!$ticket) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "Ticket not found"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }

            $secureNote = Libs\SecureNote::where('user_id', $data->user_id)->where('ticket_id', $data->ticket_id)->first();
            if (isset($secureNote)) {
                $secureNote->delete();
            }
            $secureNote = new Libs\SecureNote();
            $secureNote->ticket_id = $data->ticket_id;
            $secureNote->user_id = $data->user_id;
            $secureNote->note = $data->note;
            $secureNote->encrypt_note();
            $secureNote->save();
            \update_query("tbltickets", array("status" => "Customer-Reply", "clientunread" => "1", "adminunread" => "", "lastreply" => "now()"), array("id" => $data->ticket_id));

            return Response::json(
                [
                    'result' => 'success',
                    'message' => "Note added successfully"
                ]
            );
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
