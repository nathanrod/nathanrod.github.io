<?php
use Illuminate\Database\Capsule\Manager as Capsule;
/*

Copyright (c) 2016, Hosting Playground Inc
All rights reserved.
*/	
	
	

    add_hook("ClientAreaHeadOutput", 1, function($vars) {
        //echo var_dump($vars["deptid"]);
        $departments = Capsule::table('tbladdonmodules')->where("setting","departments")->where("module", "securenote")->first()->value;
        $departments = explode(",",$departments);
        if ($vars["filename"] == "submitticket" && in_array($vars["department"], $departments)) {
	        	 
		  $lang = secure_note_lang_file($_SESSION['uid']);
		   
		  if (isset($_REQUEST['securenote'])) {
			 $note = json_encode($_REQUEST['securenote']);		 
		  }
		  else {
			 $note = json_encode($lang["default_text"]);
		  }
     	  return '
		  <script type="text/javascript">
		  $( document ).ready(function() {
		  var note = '. $note . ';
		  $("#inputMessage").closest(".form-group").after("<div class=\"panel panel-warning\">  <div class=\"panel-heading\">    <h3 class=\"panel-title\">' . $lang["header_title"] . '</h3>  </div>  <div class=\"panel-body\"><p>' . $lang["instructions"] .'</p><textarea name=\"securenote\" id=\"securenote\" class=\"form-control\" rows=\"6\">" + note + "</textarea></div></div>");
		} );
		</script>
		';
	   }
	 });
	 
	add_hook("ClientAreaHeadOutput", 1, function($vars) {
	    $departments = Capsule::table('tbladdonmodules')->where("setting","departments")->where("module", "securenote")->first()->value;
    	$departments = explode(",",$departments);
      	if ($vars["filename"] == "viewticket" && in_array($vars["department"], $departments)) {
	   	  $lang = secure_note_lang_file($_SESSION['uid']);
	   	  require_once(dirname(__FILE__) . "/models/securenote.php");
		  $secure_note = \ServerPing\SecureNote\SecureNote::where('user_id', $_SESSION['uid'])->where('ticket_id', $vars["id"])->first();
		  
		  if (isset($secure_note)) {
  		    $secure_note->decrypt_note();	
		    $note = $secure_note->note;
		  }
		  else {
		    $note = $lang["default_text"];
		  }
	   	  if (isset($_REQUEST['securenote'])) {
     	    if ($note != $_REQUEST['securenote'] && isset($vars["errormessage"])) {
			  $alert_script = '$(".alert-danger").hide();$("#ticketReply").closest(".panel").before("<div class=\'alert alert-success\'>' . $lang['secure_note_update'] . '</div>");';
	 	      if (trim(str_replace(array("\r", "\n"), '', $_REQUEST['securenote'])) !== trim(str_replace(array("\r", "\n"), '', $lang["default_text"]))) {
  	
  	            $secure_note = \ServerPing\SecureNote\SecureNote::firstOrNew(array("user_id" => $_SESSION['uid'],"ticket_id" => $vars["id"]));
	            $secure_note->note = $_REQUEST['securenote'];
	            $secure_note->encrypt_note();
	            $secure_note->save();
                update_query( "tbltickets", array( "status" => "Customer-Reply", "clientunread" => "1", "adminunread" => "", "lastreply" => "now()" ), array( "id" => $vars["id"] ) );
                addTicketLog( $vars["id"], $lang["activity_log_update"]);
                
                $deptid = Capsule::table('tbltickets')->find($vars["id"])->did;

                $result = sendAdminMessage( "Support Ticket Change Notification", array( "ticket_id" => $vars["id"], "ticket_tid" => $vars["tid"], "client_id" => $_SESSION['uid'], "changer" => $vars["clientsdetails"]["fullname"], "client_name" => $vars["clientsdetails"]["fullname"], "ticket_department" => $vars["department"], "ticket_subject" => $vars["subject"], "ticket_priority" => $vars["urgency"], "newReply" => $lang["admin_notification_email"] ), "support", $deptid);

              }
              else {
	            $secure_note = \ServerPing\SecureNote\SecureNote::where('user_id', $_SESSION['uid'])->where('ticket_id', $vars["id"])->first();
	  	        if (isset($secure_note)) {
		          $secure_note->delete();
		          addTicketLog( $vars["id"], $lang["activity_log_deleted"]);
	  	        }     
              }
		    }  
		    $note = $_REQUEST['securenote'];  

		  }
		  
     	  return '
		  <script type="text/javascript">
		  $( document ).ready(function() {
		  var note = '.  json_encode($note) . ';
		  $("#inputMessage").closest(".form-group").after("<div class=\"panel panel-warning\">  <div class=\"panel-heading\">    <h3 class=\"panel-title\">' . $lang["header_title"] . '</h3>  </div>  <div class=\"panel-body\"><p>' . $lang["instructions"] .'</p><textarea name=\"securenote\" id=\"securenote\" class=\"form-control\" rows=\"6\">" + note + "</textarea></div></div>");
		'.$alert_script.'		
		} );
		</script>
		  ';
	    }
	 });
	
	add_hook("TicketUserReply",1,function($vars) {
	  if (isset($_REQUEST['securenote'])) {
        require_once(dirname(__FILE__) . "/models/securenote.php");
        $lang = secure_note_lang_file($_SESSION['uid']);
        if (trim(str_replace(array("\r", "\n"), '', $_REQUEST['securenote'])) !== trim(str_replace(array("\r", "\n"), '', $lang["default_text"]))) {
  		  $secure_note = \ServerPing\SecureNote\SecureNote::firstOrNew(array("user_id" => $_SESSION['uid'],"ticket_id" => $vars["ticketid"]));
	      $secure_note->note = $_REQUEST['securenote'];
	      $secure_note->encrypt_note();
	      $secure_note->save();
	    }
	    else {
		  $secure_note = \ServerPing\SecureNote\SecureNote::where('user_id', $_SESSION['uid'])->where('ticket_id', $vars["ticketid"])->first();
	  	  if (isset($secure_note)) {
		    $secure_note->delete();
		    addTicketLog( $vars["ticketid"], $lang["activity_log_deleted"]);
	  	  }   
	    }	
	  }	   	
	});
	
	add_hook("TicketOpen",1,function ($vars){
	    require_once(dirname(__FILE__) . "/models/securenote.php");
	    $lang = secure_note_lang_file($_SESSION['uid']);
	
		if (isset($_REQUEST['securenote']) && $_REQUEST['securenote'] != "" && trim(str_replace(array("\r", "\n"), '', $_REQUEST['securenote'])) !== trim(str_replace(array("\r", "\n"), '', $lang["default_text"])) ) {
			$secure_note = new \ServerPing\SecureNote\SecureNote;
			$secure_note->ticket_id = $vars["ticketid"];
			$secure_note->user_id = $_SESSION['uid'];
			$secure_note->note = $_REQUEST['securenote'];
			$secure_note->encrypt_note();
			$secure_note->save(); 
		}
	});
	
	add_hook("TicketClose", 1, function($vars) {
	    require_once(dirname(__FILE__) . "/models/securenote.php");
	  	$secure_note = \ServerPing\SecureNote\SecureNote::where('user_id', $_SESSION['uid'])->where('ticket_id', $vars["ticketid"])->first();
	  	if (isset($secure_note)) {
		   $secure_note->delete();
		   addTicketLog( $vars["id"], $lang["activity_log_deleted"]);
	  	}
	});
	
	add_hook("AdminAreaViewTicketPage",1,function($vars) {
	   require_once(dirname(__FILE__) . "/models/securenote.php");
	   $secure_note = \ServerPing\SecureNote\SecureNote::where('ticket_id', $vars["ticketid"])->first();
	   $lang = secure_note_lang_file($_SESSION['uid']);
	       
	   if (isset($secure_note)) {
  	      $secure_note->decrypt_note();	
	      $note = json_encode($secure_note->note);
	      $script = '
	       <script type="text/javascript">
	         $(document).ready(function(){
		     $(".admin-tabs").first().append("<li><a href=\"#tab7\" role=\"tab\" data-toggle=\"tab\">' . $lang["header_title"] . '</a></li>");  
		     var note = '. $note. '
		     $("#tab6").after("<div class=\"tab-pane\" id=\"tab7\"><textarea class=\"form-control bottom-margin-10\" rows=\"10\" readonly>"+ note +"</textarea></div>");
		     });
	       </script>';
	       
	       return $script;
	   }	
		
	});

	function secure_note_lang_file($user_id) {
	  $current_user = WHMCS\User\Client::find($user_id);
	  
	  $lang = $current_user->language;
	  if (!isset($lang) || $lang == "") {
	     $lang = "english";
	  }
	  $_ADDONLANG = array();

	  if ( file_exists(dirname(__FILE__) . "/lang/" . strtolower($lang.".php"))  ) {
        require(dirname(__FILE__) . "/lang/" . strtolower($lang.".php"));
      }
      else {
        require(dirname(__FILE__) . "/lang/" . "english.php");	      
      }
      
      return $_ADDONLANG;

	}
		
	   
?>