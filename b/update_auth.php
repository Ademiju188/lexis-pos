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

 	if (isset($_POST['seen_report'])) {
 		$seen = $_POST['seen_report'];

		$sql = "UPDATE auth SET ";
		$sql .=" auth_by = '".$logged_user->id."', ";
		$sql .=" received = '1', ";
		$sql .=" date_only = '".mysqli_real_escape_string($db,$date_only)."', ";
		$sql .=" time_only = '".mysqli_real_escape_string($db,$time_only)."' ";
		$sql .="WHERE id = '".mysqli_real_escape_string($db,$seen)."' ";
		// print $sql;
	    mysqli_query($db,$sql);
 	}