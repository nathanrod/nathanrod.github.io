<?php
/*

Copyright (c) 2016, Hosting Playground Inc
All rights reserved.
*/	
	
	
namespace ServerPing\SecureNote;

class SecureNote extends \Illuminate\Database\Eloquent\Model {	
   protected $table = 'serverping_secure_notes';
   protected $fillable = ['user_id','ticket_id'];
   public function client() {
     return $this->belongsTo('\WHMCS\User\client','user_id');
   }

   public function decrypt_note() {
	 $this->note = \decrypt($this->note);
   }
   
   public function encrypt_note() {
	 $this->note = \encrypt($this->note);	   
   }   
   
   
}

?>