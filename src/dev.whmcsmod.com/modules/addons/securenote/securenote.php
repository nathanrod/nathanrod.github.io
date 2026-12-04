<?php
/*

Copyright (c) 2016, Hosting Playground Inc
All rights reserved.
*/	
	
		
	
function securenote_config() {
    $configarray = array(
    "name" => "Secure Ticket Note",
    "description" => "Allows customers to enter a note that is encrypted and automatically removed when the ticket is closed.",
    "version" => "1.02",
    "author" => "ServerPing.net",
    "language" => "english",
    "fields" => array(
        "departments" => array ("FriendlyName" => "Department Names", "Size" => 40,"Type" => "text", "Description" => "A comma separated list of department names that should see the secure note option.")
    )
    );
    
  
    return $configarray;
}

function securenote_activate() {

    $query = "CREATE TABLE `serverping_secure_notes` (`id` int NOT NULL PRIMARY KEY AUTO_INCREMENT, `ticket_id` INT, `user_id` INT, `note` TEXT, `created_at` DATETIME, `updated_at` DATETIME)";
	$result = mysql_query($query);

 
    return array('status'=>'success','description'=>'Module Activated.');

}

	
	
?>