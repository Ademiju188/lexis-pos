<?php

/*


This Web Application was developed by LexisPOS With KWED ON JUNE 2019.

-----------LEXISPOS CONTATCT----------

FULLNAME:   MICHAEL MUKOLU BANWUZIA (MIKI)
FACEBOOK:   https://web.facebook.com/infolexispos/
TWITTER:    https://twitter.com/miki_20061/
EMAIL:      jomaxcomputers@outlook.com
PHONE:      +2348063908486 / +2348173948669
WEBSITE:    https://www.lexispos.com/

-----------KWED'S CONTATCT----------

FULLNAME:   WILLIAMS KINGSLEY (KWED)
FACEBOOK:   https://web.facebook.com/kwedbh/
TWITTER:    https://twitter.com/Kwedbh/
INSTAGRAM:  https://www.instagram.com/kwedbh1
EMAIL:      kwedng@gmail.com / kingsleywilliamsdaniel@gmail.com / kwedng@outlook.com
PHONE:      +2348106164751 / +2349078728644
WEBSITE:    https://www.kwed.website/


-----------WARNING----------

This Web App should not been used in any form without the prior notice written to the above contacts


*/

require_once "../private/initialize.php";

Kwed::require_login();

Role::allow('create_user');

// print_r($_POST);

// die();
if(isset($_POST["id"],$_POST['username']))
{
	$username = $_POST['username'];
 foreach($_POST["id"] as $id)
 {
  $query = "UPDATE customers_table SET assigned_to = '".$db->escape_string($username)."', ";
  $query .= " tracking_no = '".Kwed::e($username)."_".Kwed::random_number()."' ";
  $query .= " WHERE id = '".mysqli_real_escape_string($db,$id)."' ";
  // print $query;
  mysqli_query($db, $query);
 }
}
?>