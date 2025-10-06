<?php
/*This website was developed by Kwed.
Contact Info are as following.
Facebook kwedbh
Email: kwedng@gmail.com
Phone 09078728644 (Call and text Only)
Whatsapp 08106164751.
*/
 require '../private/initialize.php';

 Mike::require_login(); 

 Mike::is_barman();

 	if (Mike::is_post_request()) {
 		print $seen = $_POST['seen_report'];

 		// die();

		$sql = "UPDATE temp_transactions SET ";
		$sql .=" served = '1' ";
		$sql .="WHERE id = '".mysqli_real_escape_string($db,$seen)."' ";

		// print $sql;
	    $result = $db->query($sql);

	    if ($result) {

	    	$temp_transactions = TempTransaction::find_by_id($seen);

			$message = " served an order on table ".Mike::h($temp_transactions->table_no);

			Notification::postNotification($logged_user,$message); 
	    	
	    	$sql = "INSERT INTO bar_served_report (product_id,	tracking_no,	date_only,	time_only,	user_id) ";

	    	$sql .= "VALUES( ";

	    	$sql .= "'".Mike::e($temp_transactions->product_id)."', ";

	    	$sql .= "'".Mike::e($temp_transactions->tracking_no)."', ";

	    	$sql .= "'".Mike::e($date_only)."', ";

	    	$sql .= "'".Mike::e($time_only)."', ";

	    	$sql .= "'".Mike::e($logged_user->id)."' ";

	    	$sql .= ")";

	    	$db->query($sql);

	    }	    
 	}