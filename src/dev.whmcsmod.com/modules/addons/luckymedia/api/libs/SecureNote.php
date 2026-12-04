<?php

namespace Luckymedia\Api\Libs;

/**
 * Class SecureNote
 *
 * This class represents a secure note associated with a ticket.
 *
 * @package Luckymedia\Api\Libs
 */
class SecureNote extends \Illuminate\Database\Eloquent\Model
{
    protected $table = 'serverping_secure_notes';
    protected $fillable = ['user_id', 'ticket_id'];

    /**
     * Get the client associated with the secure note.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo The client relationship.
     */
    public function client()
    {
        return $this->belongsTo('\WHMCS\User\Client', 'user_id');
    }

    /**
     * Decrypt the note.
     *
     * @return void
     */
    public function decrypt_note()
    {
        $this->note = \decrypt($this->note);
    }

    /**
     * Encrypt the note.
     *
     * @return void
     */
    public function encrypt_note()
    {
        $this->note = \encrypt($this->note);
    }
}
